<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
 $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
 $partnerAgency = htmlspecialchars(trim($_POST['editpartneragency_name']));
 $natureOfLinkage = htmlspecialchars(trim($_POST['editresearch_natureoflinkages']));
 $scope = htmlspecialchars(trim($_POST['editscope']));
 $fromYear = filter_var(trim($_POST['edityearPublished']), FILTER_SANITIZE_NUMBER_INT);
 $toYear = filter_var(trim($_POST['edityearPublished2']), FILTER_SANITIZE_NUMBER_INT);

  // Basic validation (server-side)
  if (!empty($hiddenId) && !empty($partnerAgency) &&  !empty($natureOfLinkage) && !empty($scope)&& !empty($fromYear) && !empty($toYear)) {
      // Prepare an update statement
      $sql = "UPDATE faculty_researchgrants
              SET partneragency_name = :partnerAgency,
               research_natureoflinkages = :natureOfLinkage,
                research_scope = :scope,
                 research_duration_start = :fromYear,
                  research_duration_end = :toYear 
              WHERE id = :hiddenId AND faculty_uid =:faculty_uid";

      $stmt = $conn->prepare($sql);

      // Bind the values safely
      $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
      $stmt->bindParam(':partnerAgency', $partnerAgency, PDO::PARAM_STR);
      $stmt->bindParam(':natureOfLinkage', $natureOfLinkage, PDO::PARAM_STR);
      $stmt->bindParam(':scope', $scope, PDO::PARAM_STR);
      $stmt->bindParam(':fromYear', $fromYear, PDO::PARAM_INT);
      $stmt->bindParam(':toYear', $toYear, PDO::PARAM_INT);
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
                window.location.replace("../../research_grants.php");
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
                window.location.replace("../../research_grants.php");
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
                window.location.replace("../../research_grants.php");
            });
        </script>
        <?php
    }
}

$conn = null;
