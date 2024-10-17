<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Sanitize the input values
 echo $hiddenId = filter_input(INPUT_POST, 'hiddenId', FILTER_SANITIZE_NUMBER_INT);
  $titleOfBook = htmlspecialchars(trim($_POST['edittitleOfbook']));
  $titleOfChapter = htmlspecialchars(trim($_POST['edittitleOfChapter']));
  $publisherName = htmlspecialchars(trim($_POST['editpublisherName']));
  $yearPublished = filter_var(trim($_POST['edityearPublished']), FILTER_SANITIZE_NUMBER_INT);

  // Basic validation (server-side)
  if (!empty($hiddenId) && !empty($titleOfBook) && !empty($titleOfChapter) && !empty($publisherName) && !empty($yearPublished)) {
      // Prepare an update statement
      $sql = "UPDATE faculty_publications_bookchapter
              SET book_title = :book_title, chapter_title = :chapter_title, year_published = :year_published, publisher_name = :publisherName
              WHERE id = :hiddenId AND faculty_uid =:faculty_uid";

      $stmt = $conn->prepare($sql);

      // Bind the values safely
      $stmt->bindParam(':hiddenId', $hiddenId, PDO::PARAM_INT);
      $stmt->bindParam(':book_title', $titleOfBook, PDO::PARAM_STR);
      $stmt->bindParam(':chapter_title', $titleOfChapter, PDO::PARAM_STR);
      $stmt->bindParam(':publisherName', $publisherName, PDO::PARAM_STR);
      $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
      $stmt->bindParam(':year_published', $yearPublished, PDO::PARAM_INT);

      // Execute the query
      if ($stmt->execute()) {
        ?>
        <script>
            Swal.fire({
                icon: "success",
                title: "Updated",
             //   text: "Please contact your administrator",
            }).then(function() {
                window.location.replace("../../../publications_bookChapters.php");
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
                window.location.replace("../../../publications_bookChapters.php");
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
                window.location.replace("../../../publications_bookChapters.php");
            });
        </script>
        <?php
    }
}

$conn = null;
