<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$titleOfBook = htmlspecialchars(trim($_POST['titleOfbook']));
$titleOfChapter = htmlspecialchars(trim($_POST['titleOfChapter']));
$publisherName = htmlspecialchars(trim($_POST['publisherName']));
$yearPublished = filter_var(trim($_POST['yearPublished']), FILTER_SANITIZE_NUMBER_INT);

 $faculty_uid = $_SESSION['faculty_uid'];


 echo "Form successfully submitted!";
    $sql = "INSERT INTO faculty_publications_bookChapter (faculty_uid, book_title, publisher_name, chapter_title, year_published) 
    VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Bind parameters to the SQL query using positional indices
    $stmt->bindParam(1, $faculty_uid);
    $stmt->bindParam(2, $titleOfBook);
    $stmt->bindParam(3, $publisherName);
    $stmt->bindParam(4, $titleOfChapter);
    $stmt->bindParam(5, $yearPublished);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../../publications_bookChapters.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
        header("Location: ../../../publications_bookChapters.php"); // Redirect to the main page after successful insertion
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
$conn = null;
?>

