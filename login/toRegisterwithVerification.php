<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require '../vendor/autoload.php'; // Load Composer's autoloader

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Redirect to another page
    header("Location: index.php");
    exit; // Ensure that script execution stops after redirection
}
//header("Content-Security-Policy: script-src 'self'");



if ($_SERVER["REQUEST_METHOD"] == "POST") {


       function sanitizeInput($input) {
        // Remove leading and trailing whitespace
        $input = trim($input);
        // Remove HTML tags and encode special characters
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }

      // Sanitize and validate First Name
   // Validate First Name
   /* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                   fNAME                                     /////////////// */
/* ////////////////                                                          ////////////// */
/* ///////////////                                                            ////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
    if (empty($_POST["fname"])) {
        echo $fnameErr = "First Name is required";
        ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "First Name is required.",
                    }).then(function() {
                      history.go(-1);
                    });
                    <?php exit; ?>
            </script>

        <?php
    } 
    else {
        $fname = sanitizeInput($_POST["fname"]);
        // Check if name contains special characters
        if (!preg_match("/^[a-zA-Z ]*$/", $fname)) {
        ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Only letters are allowed in First Name.",
                    }).then(function() {
                      history.go(-1);
                    });
                  
            </script>
            
        <?php
  exit;   } 
  
        else {
        // Capitalize first letter of each word
             $fname = ucwords(strtolower($fname));
        }
       
    }
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                   LNAME                                     /////////////// */
/* ////////////////                                                          ////////////// */
/* ///////////////                                                            ////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
if (empty($_POST["lname"])) {
      $lnameErr = "Last Name is required";
    ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Last Name is required.",
                }).then(function() {
                    window.location.replace("register.php");
                });
             
        </script>

    <?php
} 
else {
    $lname = sanitizeInput($_POST["lname"]);
    $lname = ucwords($lname);
    // Check if name contains special characters
    if (!preg_match("/^[a-zA-Z ]*$/", $lname)) {
    ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Only letters are allowed in last name.",
                }).then(function() {
                    window.location.replace("register.php");
                });
        </script>
    <?php
    exit;
    } 
    else {
    // Capitalize first letter of each word
         $lname = ucwords(strtolower($lname));
    }
    
}
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                   suffx                                    /////////////// */
/* ////////////////                                                          ////////////// */
/* ///////////////                                                            ////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
       /*
         // Define valid suffixes
       $valid_suffixes = array(
              'Jr.', 'Sr.', 'II', 'III', 'IV', 'V', 'PhD', 'MD', 'DDS'
              // Add more suffixes as needed
          );
          
          // Example POST data
          $suffix = $_POST['suffix'];
          
          // Sanitize input
          $suffix = trim($_POST['suffix']);
          
          // Validate suffix
          if (in_array($suffix, $valid_suffixes)) {
              echo "Suffix '$suffix' is valid.";
          } else {
              echo "Invalid suffix.";
          }
       */ 
//email
    // Sanitize email input
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate sanitized email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        ?>
        <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Format",
        }).then(function() { window.location.replace("register.php"); });
        </script>
        <?php
        exit;
    } else {
        // Check if email ends with allowed domains add if applicable
        $allowed_domains = ['gmail.com', 'ymail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'me.com', 'mac.com', 'zoho.com', 'fastmail.com', 'mail.com', 'gmx.com', 'bulsu.edu.ph'];
        
        $domain = substr($email, strpos($email, '@') + 1);
        if (!in_array(strtolower($domain), $allowed_domains)) {
         //   echo "Please enter an email ending with one of these domains: " . implode(', ', $allowed_domains);
         ?>
         <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Domain",
         }).then(function() { window.location.replace("register.php"); });
         </script>
         <?php
          exit;
        } else {
            //valid email
            $account_status = 'Active';
          $verification_token = md5(uniqid(rand(), true));
        }
    }


//passwordw

     $faculty_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_verify = password_verify($_POST['cpassword'], $faculty_password); // usage is password (password_verifye(confirmpassword,hashpassword) to database)

      if($password_verify==true){
        //yep
      }

      else{
        ?>
        <script>
        Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "The password is not the same, please try again",
        }).then(function() {
            window.location.replace("register.php");;
        });
        </script>
        <?php
        exit;
        }

  
       require_once '../database/connection.php';
      
//check if the user already exist
$sql = "SELECT * FROM faculty_users WHERE faculty_email = :email";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':email', $email);
$stmt->execute();
$exists = $stmt->fetch();
if (!$exists) {

    function generateShortUniqueId($prefix = '') {
        return $prefix . substr(uniqid(), -8); // Use the last 8 characters of the unique ID
    }
    
    $unique_id = generateShortUniqueId('user_'); // Example output: "user_*******" 
  

$no = 'No';
   $verificationToken = bin2hex(random_bytes(16));


try {
    // Prepare SQL statement using a prepared statement to prevent SQL injection
    $stmt2 = $conn->prepare("INSERT INTO faculty_users (faculty_first_name,faculty_last_name, faculty_email, faculty_password, account_status, isAccount_verified, faculty_uid, unique_token) VALUES (:fname, :lname, :femail, :fpassword, :account_status, :isAccount_verified, :faculty_uid, :unique_token)"); //this is to insert 
    //$stmt = $conn->prepare("UPDATE faculty_users SET faculty_fname = :fname WHERE id =:id"); // this is query for updating
    $stmt2->bindParam(':fname', $fname);
    $stmt2->bindParam(':lname', $lname);
    $stmt2->bindParam(':femail', $email);
    $stmt2->bindParam(':fpassword', $faculty_password);
    $stmt2->bindParam(':account_status', $account_status);
    $stmt2->bindParam(':isAccount_verified', $no);
    $stmt2->bindParam(':faculty_uid', $unique_id);
    $stmt2->bindParam(':unique_token', $verificationToken);


    $stmt2->execute();
// Create the verification link with the token as a query parameter 'id'
$verificationLink = "https://gold-armadillo-984630.hostingersite.com/rmo_fpms/login/verify.php?id=$verificationToken";

    $mail = new PHPMailer(true);
    try {
        //Server settings
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com'; // Set your SMTP server
        $mail->SMTPAuth   = true;
        $mail->Username   = 'fpms.research@bulsu.edu.ph'; // SMTP username
        $mail->Password   = 'payi lqqv hiux sbuv'; // SMTP password
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = 587;
        $mail->addReplyTo('fpms.research@bulsu.edu.ph', 'No Reply');
        // Recipients
        $mail->setFrom('fpms.research@bulsu.edu.ph', 'Faculty Profile Management System');
        $mail->addAddress($email); // Add the recipient

        // Content
        $mail->isHTML(true); // Email format is HTML
        $mail->Subject = 'Email Verification';
        $mail->Body    = "Please click the following link to verify your email: <a href=\"$verificationLink\">Verify Email</a><br><br>Your verification token (for reference): $verificationToken";
        $mail->AltBody = "Please click the following link to verify your email: $verificationLink\n\nYour verification token (for reference): $verificationToken";
             

        $mail->send();
        ?>
                    <script>
            Swal.fire({
            icon: "success",
            title: "Success",
            text: "Registration successful! Please check your email to verify your account. If you don\'t see the email in your inbox, please check your spam folder.",
            }).then(function() {
                window.location.replace("index.php");
            });
            </script>
        <?php
        
       // echo '<script>alert("Registration successful! Please check your email to verify your account. If you don\'t see the email in your inbox, please check your spam folder.");</script>';
    } catch (Exception $e) {
        echo '<script>alert("Failed to send verification email. Mailer Error: ' . $mail->ErrorInfo . '");</script>';
    }

?>

            <?php

        } catch(PDOException $e) {
        echo "Error: " . $e->getMessage();

        ?>
        <script>
            Swal.fire({
            icon: "error",
            title: "Oops...",
            text: "Something went wrong",
            }).then(function() {
            window.location.replace("register.php");
            });
        </script>
        <?php
        }
   
}
else {
    ?>
<script>
    Swal.fire({
    icon: "error",
    title: "Oops...",
    text: "Email already exist",
    }).then(function() {
        window.location.replace("register.php");
    });
</script>
<?php
}

       
       $conn = null;

} // end of request post


else{
    // Invalid entry, not thru POST form
    header("Location:index.php");
      exit; // Ensure that script execution stops after redirection
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>
    
  
</body>
</html>