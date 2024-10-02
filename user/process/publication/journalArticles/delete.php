<?php
session_start();

// delete_research.php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
     $id = $_GET['id'];

    // Prepare and execute the SQL statement
    $sql = "DELETE FROM faculty_publications_journalarticles WHERE id = :id AND faculty_uid =:faculty_uid";
    $stmt = $conn->prepare($sql);

    // Bind the values safely
    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid'], PDO::PARAM_STR);


    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
 Swal.fire({ icon: 'success', title: 'Deleted!', text: 'Please fill in all fields before submitting.'}).then(function() {
     window.location.href='../../publications_journalArticles.php';
    });
 </script>";
    } else {
        // Failure
        echo "<script>
 Swal.fire({
     icon: 'error',
     title: 'Failed to update records',
     text: ''
 }).then(function() {
     window.location.href='../../publications_journalArticles.php?';
 });
 </script>";
    }
}
else{
    echo "invalid";
}
$conn = null;