<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php

  require_once '../database/connection.php';

// Check if the 'id' is passed in the URL
if (isset($_GET['id'])) {
    // Get the unique token from the URL
    $token = $_GET['id'];

    // Prepare the SQL query to select the user by token
    $sql = "SELECT * FROM faculty_users WHERE unique_token = :token";
    
    try {
        // Create a PDO instance and prepare the query
        $stmt = $conn->prepare($sql);
        $stmt->bindParam(':token', $token, PDO::PARAM_STR);
        $stmt->execute();

        
        // Check if the token exists
        if ($stmt->rowCount() > 0) {
            // User found, now update the account verification status
            $row = $stmt->fetch(PDO::FETCH_ASSOC); // fetch a single row as an associative array
            if($row['isAccount_verified'] == 'Yes'){
                echo '
            
                <script>
                Swal.fire({
                    title: "Error!",
                    text: "Your account already verified!",
                    icon: "error",
                    confirmButtonText: "Click here to login",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showCancelButton: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "<a href=\'https://gold-armadillo-984630.hostingersite.com/rmo_fpms/login/\' target=\'_blank\'>Click here to login</a>",
                    didOpen: () => {
                        Swal.getConfirmButton().onclick = () => {
                            window.location.href = "https://gold-armadillo-984630.hostingersite.com/rmo_fpms/login/"; // Redirect to login page
                        };
                    }
                });
                </script>';
                exit;

            }
            else
            $updateSql = "UPDATE faculty_users SET isAccount_verified = 'Yes' WHERE unique_token = :token";

            // Prepare the update query
            $updateStmt = $conn->prepare($updateSql);

            // Bind the token again
            $updateStmt->bindParam(':token', $token, PDO::PARAM_STR);

            // Execute the update query
            if ($updateStmt->execute()) {
                echo '
            
                <script>
                Swal.fire({
                    title: "Success!",
                    text: "Your account has been successfully verified!",
                    icon: "success",
                    confirmButtonText: "Click here to login",
                    allowOutsideClick: false,
                    allowEscapeKey: false,
                    showCancelButton: false,
                    confirmButtonColor: "#3085d6",
                    cancelButtonColor: "#d33",
                    confirmButtonText: "<a href=\'https://gold-armadillo-984630.hostingersite.com/rmo_fpms/login/\' target=\'_blank\'>Click here to login</a>",
                    didOpen: () => {
                        Swal.getConfirmButton().onclick = () => {
                            window.location.href = "https://gold-armadillo-984630.hostingersite.com/rmo_fpms/login/"; // Redirect to login page
                        };
                    }
                });
                </script>';
            } else {
                echo "There was an error updating your verification status, please contact fpms.research@bulsu.edu.ph";
            }
        } else {
            // Token not found
            echo "Invalid verification link, please contact fpms.research@bulsu.edu.ph for further assistance";
        }
    } catch (PDOException $e) {
        // Handle any PDO exceptions
        echo "Error: " . $e->getMessage();
    }
} else {
    // No token provided in the URL
    echo "Invalid request. No token provided.";
}
?>
