<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
if ($_SERVER["REQUEST_METHOD"] != "POST") {
    // Redirect to another page
    header("Location: index.php");
    exit; // Ensure that script execution stops after redirection
}
//header("Content-Security-Policy: script-src 'self'");



if ($_SERVER["REQUEST_METHOD"] == "POST") {

/*
       $fname = ucwords(strtolower(htmlspecialchars($_POST['fname'], ENT_QUOTES, 'UTF-8')));
       $mname = ucwords(strtolower(htmlspecialchars($_POST['mname'], ENT_QUOTES, 'UTF-8')));
       $lname = ucwords(strtolower(htmlspecialchars($_POST['lname'], ENT_QUOTES, 'UTF-8')));
       $suffix = ucwords(strtolower(htmlspecialchars($_POST['suffix'], ENT_QUOTES, 'UTF-8')));
*/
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
/* ///////////////                   LNAME                                     /////////////// */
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
  exit;
       $email = filter_var($_POST['email'], FILTER_VALIDATE_EMAIL);
       if (!$email) {
        // Handle invalid email format
        ?>
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>';
        <script>
            Swal.fire({
                icon: "error",
                title: "Oops...",
                text: "Invalid email address",
                }).then(function() {
                  history.go(-1);
                });
        </script>
         <?php
        // Generate verification token (you can use a library for this)
        $verification_token = md5(uniqid(rand(), true));
        exit;
    }
        $hashed_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $password_verify = password_verify($_POST['cpassword'], $hashed_password); // usage is password (password_verify(confirmpassword,hashpassword) to database)

      if($password_verify==true){
        echo "password is true";
      }
      else{
        ?>
        <script>
        Swal.fire({
        icon: "error",
        title: "Oops...",
        text: "The password is not the same.",
        }).then(function() {
          history.go(-1);
        });
        </script>
        <?php
        }
       
       require_once '../database/connection.php';
       
// Prepare SQL statement using a prepared statement to prevent SQL injection
$stmt = $conn->prepare("INSERT INTO faculty_users (faculty_fname,faculty_lname) VALUES (:fname, :lname)"); //this is to insert 
//$stmt = $conn->prepare("UPDATE faculty_users SET faculty_fname = :fname WHERE id =:id"); // this is to 
$stmt->bindParam(':fname', $fname);
$stmt->bindParam(':id', $id);
// Execute the prepared statement
try {
    $stmt->execute();
    ?>
        <script>
        Swal.fire({
        icon: "success",
        title: "Success",
        text: "An email has been sent to your email for verification",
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
    icon: "success",
    title: "Success",
    text: "An email has been sent to your email for verification",
    }).then(function() {
        // go to login or blank page
    });
    </script>
    <?php
}
       
       $conn = null;

}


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
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Example usage of SweetAlert2
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: 'Something went wrong!',
            });
        });
    </script>
</head>
<body>
    
    <!-- Your HTML content -->
</body>
</html>