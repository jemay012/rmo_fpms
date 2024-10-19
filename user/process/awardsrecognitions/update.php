<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
    $editTitleOfAward = htmlspecialchars(trim($_POST['editTitleOfAward']));
    $editAwardType = htmlspecialchars(trim($_POST['editAwardType']));
    $editOrganizer = htmlspecialchars(trim($_POST['editOrganizer']));
    $yearReceived = filter_input(INPUT_POST, 'editYearReceived', FILTER_SANITIZE_NUMBER_INT);

    // Basic validation (server-side)
    if (!empty($hiddenId) && !empty($editTitleOfAward) && !empty($editAwardType) && !empty($editOrganizer) && !empty($yearReceived)) {
        // Prepare an update statement
        $sql = "UPDATE faculty_awardsrecognitions
                SET award_title = :editTitleOfAward,
                    award_type = :editAwardType,
                    organizerConferringBody = :editOrganizer,
                    year_received = :yearReceived
                WHERE id = :hiddenId AND faculty_uid = :faculty_uid";

        $stmt = $conn->prepare($sql);

        // Bind the values safely
        $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
        $stmt->bindParam(':editTitleOfAward', $editTitleOfAward, PDO::PARAM_STR);
        $stmt->bindParam(':editAwardType', $editAwardType, PDO::PARAM_STR);
        $stmt->bindParam(':editOrganizer', $editOrganizer, PDO::PARAM_STR);
        $stmt->bindParam(':yearReceived', $yearReceived, PDO::PARAM_INT);
        $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);

        // Execute the query
        if ($stmt->execute()) {
            ?>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Updated",
                    text: "The award has been successfully updated."
                }).then(function() {
                    window.location.replace("../../awards_recognition.php");
                });
            </script>
            <?php
        } else {
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Error...",
                    text: "Please contact your administrator.",
                }).then(function() {
                    window.location.replace("../../awards_recognition.php");
                });
            </script>
            <?php
        }
    } else {
        ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Error...",
                text: "Please provide all required fields.",
            }).then(function() {
                window.location.replace("../../awards_recognition.php");
            });
        </script>
        <?php
    }
}

$conn = null;
?>
