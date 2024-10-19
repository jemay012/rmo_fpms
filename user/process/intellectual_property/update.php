<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
 $editresearch_output_title = htmlspecialchars(trim($_POST['editresearch_output_title']));
 $editintellectualProperty_type = htmlspecialchars(trim($_POST['editintellectualProperty_type']));
 $year = filter_input(INPUT_POST, 'editissuance_year', FILTER_SANITIZE_NUMBER_INT);



  // Basic validation (server-side)
  if (!empty($hiddenId) && !empty($editresearch_output_title) &&  !empty($editintellectualProperty_type) && !empty($year)) {
      // Prepare an update statement
      $sql = "UPDATE faculty_intellectualproperty
              SET research_output_title = :editresearch_output_title,
               intellectualProperty_type = :intellectualProperty_type,
                issuance_year = :issuance_year
              WHERE id = :hiddenId AND faculty_uid =:faculty_uid";

      $stmt = $conn->prepare($sql);

      // Bind the values safely
      $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
      $stmt->bindParam(':editresearch_output_title', $editresearch_output_title, PDO::PARAM_STR);
      $stmt->bindParam(':intellectualProperty_type', $editintellectualProperty_type, PDO::PARAM_STR);
      $stmt->bindParam(':issuance_year', $year, PDO::PARAM_STR);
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
                window.location.replace("../../intellectual_property.php");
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
                window.location.replace("../../intellectual_property.php");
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
                window.location.replace("../../intellectual_property.php");
            });
        </script>
        <?php
    }
}

$conn = null;
