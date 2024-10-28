<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start(); // Start the session

// Simulated database check for username and password
require_once '../../database/connection.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Sanitize inputs
    function sanitizeInput($input) {
        return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
    }
    $username = sanitizeInput($username);
    $password = sanitizeInput($password);

    // Validate input
    if (empty($username) || empty($password)) {
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "Username and password are required.",
            }).then(function() {
                window.location.replace("../login.php");
            });
        </script>';
        exit();
    }

    try {
        $query = "SELECT * FROM admin_users WHERE username = :username";
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':username', $username);
        $stmt->execute();
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($row) {
            // Verify password
            if (password_verify($password, $row['password'])) {
                // Successful login
                session_regenerate_id(true); // Regenerate session ID
                $_SESSION['admin'] = $row['username']; 
                $_SESSION['name'] = $row['username'];

                // Redirect or display success message
                echo '<script>
                    Swal.fire({
                        icon: "success",
                        title: "Login Success",
                    }).then(function() {
                        window.location.replace("../dashboard.php");
                    });
                </script>';
            } else {
                // Generic error message
                echo '<script>
                    Swal.fire({
                        icon: "error",
                        title: "Incorrect username/password",
                    }).then(function() {
                        window.location.replace("../login/");
                    });
                </script>';
            }
        } else {
            // Generic error message for invalid username
            echo '<script>
                Swal.fire({
                    icon: "error",
                    title: "Incorrect username/password",
                }).then(function() {
                    window.location.replace("../login/");
                });
            </script>';
        }
    } catch (PDOException $e) {
        // Log the error and show a generic message
        error_log($e->getMessage()); // Log error message for admin review
        echo '<script>
            Swal.fire({
                icon: "error",
                title: "An error occurred. Please try again later.",
            }).then(function() {
                    window.location.replace("../login/");
                });
        </script>';
    }
}
?>
