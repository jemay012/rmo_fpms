<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

// Database connection
require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize the POST data
    $id = filter_input(INPUT_POST, 'id', FILTER_SANITIZE_NUMBER_INT);
    $journalPublications_title = htmlspecialchars(trim($_POST['journalPublications_title']), ENT_QUOTES, 'UTF-8');
    $journalPublications_type = htmlspecialchars(trim($_POST['journalPublications_type']), ENT_QUOTES, 'UTF-8');
    $roles = isset($_POST['roles']) ? $_POST['roles'] : [];
    
    // Convert roles array to a comma-separated string
    $journalPublications_role = htmlspecialchars(implode(', ', $roles), ENT_QUOTES, 'UTF-8');

    // Basic validation
    if (!empty($id) && !empty($journalPublications_title) && !empty($journalPublications_type) && !empty($journalPublications_role)) {
        // Prepare the update query
        $sql = "UPDATE faculty_professionalactivities_publicationroles
                SET journalPublications_title = :journalPublications_title,
                    journalPublications_type = :journalPublications_type,
                    journalPublications_role = :journalPublications_role
                WHERE id = :id AND faculty_uid = :faculty_uid";

        $stmt = $conn->prepare($sql);

        // Bind the values safely
        $stmt->bindParam(':id', $id, PDO::PARAM_INT);
        $stmt->bindParam(':journalPublications_title', $journalPublications_title, PDO::PARAM_STR);
        $stmt->bindParam(':journalPublications_type', $journalPublications_type, PDO::PARAM_STR);
        $stmt->bindParam(':journalPublications_role', $journalPublications_role, PDO::PARAM_STR);
        $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);

        // Execute the query
        if ($stmt->execute()) {
            // Success
            ?>
            <script>
                Swal.fire({
                    icon: "success",
                    title: "Updated",
                }).then(function() {
                    window.location.replace("../../professional_activities.php");
                });
            </script>
            <?php
        } else {
            // Error executing query
            ?>
            <script>
                Swal.fire({
                    icon: "error",
                    title: "Error...",
                    text: "An error occurred while updating. Please contact your administrator.",
                }).then(function() {
                    window.location.replace("../../professional_activities.php");
                });
            </script>
            <?php
        }
    } else {
        // Validation failed
        ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Error...",
                text: "All fields are required.",
            }).then(function() {
                window.location.replace("../../professional_activities.php");
            });
        </script>
        <?php
    }
}

$conn = null;
?>
