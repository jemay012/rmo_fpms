<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
    $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

    // Prepare and execute the SQL statement
    $sql = "DELETE FROM faculty_awardsrecognitions WHERE id = :id AND faculty_uid = :faculty_uid";
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid'], PDO::PARAM_STR);

    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
            Swal.fire({
                icon: 'success',
                title: 'Deleted!',
                text: 'The award has been successfully deleted.'
            }).then(function() {
                window.location.replace('../../awards_recognition.php');
            });
        </script>";
    } else {
        // Failure
        echo "<script>
            Swal.fire({
                icon: 'error',
                title: 'Deletion Error',
                text: 'There was a problem deleting the award. Please try again.'
            }).then(function() {
                window.location.replace('../../awards_recognition.php');
            });
        </script>";
    }
} else {
    // Redirect if the request method is not GET
    echo "<script>
        window.location.replace('../../awards_recognition.php');
    </script>";
}

$conn = null;
?>
