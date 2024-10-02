<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
  // Sanitize the input values
  $researchId = filter_input(INPUT_POST, 'researchId', FILTER_SANITIZE_NUMBER_INT);
  $editTitle = filter_input(INPUT_POST, 'editTitle', FILTER_SANITIZE_STRING);
  $editUrl = filter_input(INPUT_POST, 'editUrl', FILTER_SANITIZE_URL);
  $edityearPublished = filter_input(INPUT_POST, 'edityearPublished', FILTER_SANITIZE_NUMBER_INT);

  // Basic validation (server-side)
  if (!empty($researchId) && !empty($editTitle) && !empty($editUrl) && !empty($edityearPublished)) {
      // Prepare an update statement
      $sql = "UPDATE faculty_publications_journalarticles
              SET research_title = :editTitle, journal_publication_link = :editUrl, year_published = :edityearPublished 
              WHERE id = :researchId AND faculty_uid =:faculty_uid";

      $stmt = $conn->prepare($sql);

      // Bind the values safely
      $stmt->bindParam(':researchId', $researchId, PDO::PARAM_INT);
      $stmt->bindParam(':editTitle', $editTitle, PDO::PARAM_STR);
      $stmt->bindParam(':editUrl', $editUrl, PDO::PARAM_STR);
      $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
      $stmt->bindParam(':edityearPublished', $edityearPublished, PDO::PARAM_INT);

      // Execute the query
      if ($stmt->execute()) {
          // Success
          header("Location: ../../../publications_journalArticles.php"); // Redirect to a success page
      } else {
          // Failure
          header("Location: ../../../publications_journalArticles.php"); // Redirect to a success page
      }
    } else {
        echo "Some input cannot be empty.";
    }
}

$conn = null;
