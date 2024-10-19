<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";

// Check if the 'process' parameter is set
if (isset($_GET['process']) && $_GET['process'] == '1') {

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // Sanitize and get the 'id' parameter from the URL
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

        // Prepare and execute the SQL DELETE statement for process 1
        $sql = "DELETE FROM faculty_professionalactivities_advisoryroles WHERE id = :id AND faculty_uid = :faculty_uid";
        $stmt = $conn->prepare($sql);

        // Bind the parameters
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid'], PDO::PARAM_STR);

        // Execute the query
        if ($stmt->execute()) {
            // Success: Record was deleted
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'The advisory role has been successfully deleted.'
                }).then(function() {
                    window.location.replace('../../professional_activities.php');
                });
            </script>";
        } else {
            // Failure: Record could not be deleted
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Deletion Error',
                    text: 'There was an error while attempting to delete the advisory role.'
                }).then(function() {
                    window.location.replace('../../professional_activities.php');
                });
            </script>";
        }
    } else {
        // If the request method is not GET, redirect to the main page
        echo "<script>
            window.location.replace('../../professional_activities.php');
        </script>";
    }

}
if (isset($_GET['process']) && $_GET['process'] == '2') {

    if ($_SERVER['REQUEST_METHOD'] == 'GET') {
        // Sanitize and get the 'id' parameter from the URL
        $id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_NUMBER_INT);

        // Prepare and execute the SQL DELETE statement for process 1
        $sql = "DELETE FROM faculty_professionalactivities_publicationroles WHERE id = :id AND faculty_uid = :faculty_uid";
        $stmt = $conn->prepare($sql);

        // Bind the parameters
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid'], PDO::PARAM_STR);

        // Execute the query
        if ($stmt->execute()) {
            // Success: Record was deleted
            echo "<script>
                Swal.fire({
                    icon: 'success',
                    title: 'Deleted!',
                    text: 'The Publication Role has been successfully deleted.'
                }).then(function() {
                    window.location.replace('../../professional_activities.php');
                });
            </script>";
        } else {
            // Failure: Record could not be deleted
            echo "<script>
                Swal.fire({
                    icon: 'error',
                    title: 'Deletion Error',
                    text: 'There was an error while attempting to delete the publication Roles.'
                }).then(function() {
                    window.location.replace('../../professional_activities.php');
                });
            </script>";
        }
    } else {
        // If the request method is not GET, redirect to the main page
        echo "<script>
            window.location.replace('../../professional_activities.php');
        </script>";
    }

} else {
    // If the 'process' is not 1, handle other processes here
    echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Process',
            text: 'The process is not valid.'
        }).then(function() {
            window.location.replace('../../professional_activities.php');
        });
    </script>";
}

// Close the database connection
$conn = null;
?>
