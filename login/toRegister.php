<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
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
            echo $fname = ucwords(strtolower($fname));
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
    echo  $lnameErr = "Last Name is required";
    ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Last Name is required.",
                }).then(function() {
                  history.go(-1);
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
                  history.go(-1);
                });
        </script>
    <?php
    exit;
    } 
    else {
    // Capitalize first letter of each word
        echo $lname = ucwords(strtolower($lname));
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
      /* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                   email                                    /////////////// */
/* ////////////////                                                          ////////////// */
/* ///////////////                                                            ////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
    // Sanitize email input
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate sanitized email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        ?>
        <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Format",
        }).then(function() { history.go(-1); });
        </script>
        <?php
        exit;
    } else {
        // Check if email ends with allowed domains
        $allowed_domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'me.com', 'mac.com', 'zoho.com', 'fastmail.com', 'mail.com', 'gmx.com', 'bulsu.edu.ph'];
        
        $domain = substr($email, strpos($email, '@') + 1);
        if (!in_array(strtolower($domain), $allowed_domains)) {
         //   echo "Please enter an email ending with one of these domains: " . implode(', ', $allowed_domains);
         ?>
         <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Domain",
         }).then(function() { history.go(-1); });
         </script>
         <?php
          exit;
        } else {
            //valid email
            $account_status = 'not verified';
          $verification_token = md5(uniqid(rand(), true));
        }
    }


      /* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                                                            /////////////// */
/* ///////////////                   password                                    /////////////// */
/* ////////////////                                                          ////////////// */
/* ///////////////                                                            ////////////// */
/* ////////////////////////////////////////////////////////////////////////////////////////// */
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
          history.go(-1);
        });
        </script>
        <?php
        exit;
        }

  
       require_once '../database/connection.php';
      
  
// Prepare SQL statement using a prepared statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO faculty_users (faculty_first_name,faculty_last_name, faculty_email, faculty_password, account_status) VALUES (:fname, :lname, :femail, :fpassword, :account_status )"); //this is to insert 
//$stmt = $conn->prepare("UPDATE faculty_users SET faculty_fname = :fname WHERE id =:id"); // this is to 
$stmt->bindParam(':fname', $fname);
$stmt->bindParam(':lname', $lname);
$stmt->bindParam(':femail', $email);
$stmt->bindParam(':fpassword', $faculty_password);
$stmt->bindParam(':account_status', $account_status);

// Execute the prepared statement
try {
    $stmt->execute();
    ?>
        <script>
        Swal.fire({
        icon: "success",
        title: "Success",
        text: "Account Created!",
        }).then(function() {
            // go to login or blank page
        });
        </script>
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
          history.go(-1);
        });
    </script>
    <?php
}
       
       $conn = null;

} // end of request post


else{
    echo "invalid";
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