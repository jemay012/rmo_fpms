<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
 $editcreativeWork_title = htmlspecialchars(trim($_POST['editcreativeWork_title']));
 $editcreativeWork_type = htmlspecialchars(trim($_POST['edittypeOfCreativeWork']));
 $edityear_completed = filter_input(INPUT_POST, 'edityear_completed', FILTER_SANITIZE_NUMBER_INT);



  // Basic validation (server-side)
  if (!empty($hiddenId) && !empty($editcreativeWork_title) &&  !empty($editcreativeWork_type) && !empty($edityear_completed)) {
      // Prepare an update statement
      $sql = "UPDATE faculty_creativeworks
              SET creativeWork_title = :editcreativeWork_title,
               creativeWork_type = :editcreativeWork_type,
                year_completed = :edityear_completed
              WHERE id = :hiddenId AND faculty_uid =:faculty_uid";

      $stmt = $conn->prepare($sql);

      // Bind the values safely
      $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
      $stmt->bindParam(':editcreativeWork_title', $editcreativeWork_title, PDO::PARAM_STR);
      $stmt->bindParam(':editcreativeWork_type', $editcreativeWork_type, PDO::PARAM_STR);
      $stmt->bindParam(':edityear_completed', $edityear_completed, PDO::PARAM_STR);
      $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR); 

      // Execute the query
      if ($stmt->execute()) {
        ?>
        <script>
            Swal.fire({
                icon: "success",
                title: "Updated",
             //   text: "Please contact your administrator",
            }).then(function() {
                window.location.replace("../../creative_works.php");
            });
        </script>
        <?php
      } else {
        ?>
        <script>
            Swal.fire({
                icon: "error",
                title: "Error...",
                text: "Please contact your administrator",
            }).then(function() {
                window.location.replace("../../creative_works.php");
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
                text: "Please contact your administrator",
            }).then(function() {
                window.location.replace("../../creative_works.php");
            });
        </script>
        <?php
    }
}

$conn = null;
