<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

// Database connection
require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
    $editNameOfPartner = htmlspecialchars(trim($_POST['editNameOfPartner']), ENT_QUOTES, 'UTF-8');

    // Basic validation (server-side)
    if (!empty($hiddenId) && !empty($editNameOfPartner)) {
        try {
            // Prepare an update statement
            $sql = "UPDATE faculty_professionalactivities_advisoryroles
                    SET nameofpartner = :editNameOfPartner
                    WHERE id = :hiddenId AND faculty_uid = :faculty_uid";

            $stmt = $conn->prepare($sql);

            // Bind the values safely
            $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
            $stmt->bindParam(':editNameOfPartner', $editNameOfPartner, PDO::PARAM_STR);
            $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);

            // Execute the query
            if ($stmt->execute()) {
                ?>
                <script>
                    Swal.fire({
                        icon: "success",
                        title: "Updated",
                        text: "Advisory role updated successfully."
                    }).then(function() {
                        window.location.replace("../../professional_activities.php");
                    });
                </script>
                <?php
            } else {
                throw new Exception("Failed to execute SQL statement.");
            }
        } catch (Exception $e) {
            // Handle any errors that occurred
            error_log($e->getMessage(), 3, $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/logs/error.log"); // Log error to a file
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Error...",
                    text: "Please contact your administrator.",
                }).then(function() {
                    window.location.replace("../../professional_activities.php");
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
                window.location.replace("../../professional_activities.php");
            });
        </script>
        <?php
    }
}
// Close the database connection
$conn = null;
?>