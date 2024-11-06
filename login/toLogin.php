<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {


    function sanitizeInput($input) {
        // Remove leading and trailing whitespace
        $input = trim($input);
        // Remove HTML tags and encode special characters
        $input = htmlspecialchars($input, ENT_QUOTES, 'UTF-8');
        return $input;
    }

    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);

    // Validate sanitized email format
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        ?>
        <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Format",
        }).then(function() { window.location.replace("index.php"); });
        </script>
        <?php
        exit;
    } else {
        // Check if email ends with allowed domains add if applicable
        $allowed_domains = ['gmail.com', 'yahoo.com', 'outlook.com', 'hotmail.com', 'icloud.com', 'me.com', 'mac.com', 'zoho.com', 'fastmail.com', 'mail.com', 'gmx.com', 'bulsu.edu.ph'];
        
        $domain = substr($email, strpos($email, '@') + 1);
        if (!in_array(strtolower($domain), $allowed_domains)) {
         //   echo "Please enter an email ending with one of these domains: " . implode(', ', $allowed_domains);
         ?>
         <script> Swal.fire({ icon: "error", title: "Oops...", text: "Invalid Email Domain",
         }).then(function() {  window.location.replace("index.php"); });
         </script>
         <?php
          exit;
        } else {
            //the email is valid
            $faculty_password = password_hash($_POST['password'], PASSWORD_DEFAULT);
            require_once '../database/connection.php';
            $query = "SELECT * FROM faculty_users WHERE faculty_email = :email";
            $stmt = $conn->prepare($query);
            $stmt->bindParam(':email', $email);  // Bind the sanitized email parameter
            $stmt->execute();
            
            $row = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch the hashed password from the database

            if ($row && password_verify($_POST['password'], $row['faculty_password'])) {
                if($row['isAccount_verified']=='No'){
                  ?>
                  <script>
                  Swal.fire({
                  icon: "error",
                  title: "Please Verified your account or contact fpms.research@bulsu.edu.ph",
                 
                  }).then(function() {
                      window.location.replace("index.php");
                  });
                  </script>
                  <?php
                  exit;
                }
                session_start(); 
                session_regenerate_id(true); 
                $_SESSION['email'] = $email; 
               $_SESSION['faculty_academic_rank'] = $row['faculty_academic_rank'];
                   $_SESSION['faculty_uid'] = $row['faculty_uid'];
               $_SESSION['faculty_college'] = $row['faculty_college'];
               $_SESSION['faculty_campus'] = $row['faculty_campus'];
                 $_SESSION['name'] = $row['faculty_first_name'] .' '.$row['faculty_middle_name'].' '. $row['faculty_last_name'];
           
                ?>
                <script>
                Swal.fire({
                icon: "success",
                title: "Login Success",
               
                }).then(function() {
                    window.location.replace("../user/index.php");
                });
                </script>
                <?php
                $conn =null;
                exit();
            } else {

              $conn =null;
                ?>
                <script> Swal.fire({ icon: "error", title: "Oops...", text: "Incorrect Email/Password",
                }).then(function() { window.location.replace("index.php"); });
                </script>
                <?php
              
                exit();
            }

   /* 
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
    */
      
          
        $conn =null;
        }
    }





    
}
else{
    // Invalid entry, not thru POST form
    header("Location:index.php");
      exit; // Ensure that script execution stops after redirection
}



