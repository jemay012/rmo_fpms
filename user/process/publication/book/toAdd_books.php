<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

 // Input sanitization and validation
 $title = filter_var(trim($_POST['title']), FILTER_SANITIZE_STRING);
 $publisherName = filter_var(trim($_POST['publisherName']), FILTER_SANITIZE_STRING);
 $yearPublished = filter_var(trim($_POST['yearPublished']), FILTER_SANITIZE_NUMBER_INT);
 $faculty_uid = $_SESSION['faculty_uid'];
 echo "<script>
 Swal.fire({ icon: 'success', title: 'All fields are required!', text: 'Please fill in all fields before submitting.'}).then(function() {
     window.location.replace('../../../publications_books.php');});</script>";
exit;
 // Check if all fields are filled
    // Check if all fields are filled
    if (empty($title) || empty($publisherName) || empty($yearPublished)) {
        echo "<script>
        Swal.fire({
            icon: 'error',
            title: 'All fields are required!',
            text: 'Please fill in all fields before submitting.'
        }).then(function() {
            window.location.href='../../publications_journalArticles.php?eid=er1';
        });
        </script>";
        exit;
    }

    // Validate year (since it's selected, it's already a number in the range 1900-2024)
    if ($yearPublished < 1900 || $yearPublished > 2024) {
        echo "<script>alert('Invalid year selected.'); window.location.href='../../publications_journalArticles.php?eid=er3';</script>";
        exit;
    }   

 // If validation passes, proceed with further processing, e.g., database insertion
 echo "Form successfully submitted!";

 // Code to handle form data (like database insertion) can be added here.

    // Prepare the SQL statement using PDO to prevent SQL injection
    $sql = "INSERT INTO faculty_publications_journalarticles(faculty_uid, research_title, journal_publication_link, year_published) VALUES (:faculty_id, :title, :link, :year_published)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to the SQL query
    $stmt->bindParam(':faculty_id', $faculty_uid);
    $stmt->bindParam(':title', $titleOfJournal);
    $stmt->bindParam(':link', $urllink);
    $stmt->bindParam(':year_published', $yearPublished);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../../publications_journalArticles.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
$conn = null;
?>

