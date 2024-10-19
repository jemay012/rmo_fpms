<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";

// Check the request method
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Handle process 1
    if (isset($_GET['process']) && $_GET['process'] == '1') {

        try {
            $nameofpartner = htmlspecialchars(trim($_POST['input1']), ENT_QUOTES, 'UTF-8');
            $faculty_uid = $_SESSION['faculty_uid'];

            // SQL query to insert data for process 1
            $sql = "INSERT INTO faculty_professionalactivities_advisoryroles (faculty_uid, nameofpartner) 
                    VALUES (?, ?)";
            $stmt = $conn->prepare($sql);

            // Bind parameters
            $stmt->bindParam(1, $faculty_uid);
            $stmt->bindParam(2, $nameofpartner);

            // Execute the statement
            if ($stmt->execute()) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Form successfully submitted!',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = '../../professional_activities.php';
                    });
                </script>";
            } else {
                throw new Exception("Error: Could not submit process 1 form.");
            }
        } catch (Exception $e) {
            error_log($e->getMessage(), 3, $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/logs/error.log");
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'There was an issue submitting the form.',
                    showConfirmButton: true
                });
            </script>";
        }
    }

    // Handle process 2
    else if (isset($_GET['process']) && $_GET['process'] == '2') {
        try {
            $faculty_uid = $_SESSION['faculty_uid'];
            $journalName = htmlspecialchars($_POST['journalName'], ENT_QUOTES, 'UTF-8');
            $journalType = htmlspecialchars($_POST['journalType'], ENT_QUOTES, 'UTF-8');
            $roles = isset($_POST['roles']) ? $_POST['roles'] : [];
            $journalRoles = htmlspecialchars(implode(', ', $roles), ENT_QUOTES, 'UTF-8');

            // SQL query to insert data for process 2
            $sql = "INSERT INTO faculty_professionalactivities_publicationroles(faculty_uid, journalPublications_title, journalPublications_type, journalPublications_role) 
                    VALUES (?, ?, ?, ?)";
            $stmt = $conn->prepare($sql);

            // Bind parameters
            $stmt->bindParam(1, $faculty_uid);
            $stmt->bindParam(2, $journalName);
            $stmt->bindParam(3, $journalType);
            $stmt->bindParam(4, $journalRoles);

            // Execute the statement
            if ($stmt->execute()) {
                echo "<script>
                    Swal.fire({
                        icon: 'success',
                        title: 'Form successfully submitted!',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = '../../professional_activities.php';
                    });
                </script>";
            } else {
                throw new Exception("Error: Could not submit process 2 form.");
            }
        } catch (Exception $e) {
            error_log($e->getMessage(), 3, $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/logs/error.log");
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Error!',
                    text: 'There was an issue submitting the form.',
                    showConfirmButton: true
                });
            </script>";
        }
    }

    // Invalid process or no process provided
    else {
        include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // Return 400 error page
    }
} else {
    include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // Return 400 error page
}

// Close the database connection
$conn = null;

?>
