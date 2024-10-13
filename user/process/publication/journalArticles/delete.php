<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER['REQUEST_METHOD'] == 'GET') {
     $id = $_GET['id'];

    // Prepare and execute the SQL statement
    $sql = "DELETE FROM faculty_publications_journalarticles WHERE id = :id AND faculty_uid =:faculty_uid";
    $stmt = $conn->prepare($sql);

    $stmt->bindParam(':id', $id, PDO::PARAM_INT);
    $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid'], PDO::PARAM_STR);


    // Execute the query
    if ($stmt->execute()) {
        echo "<script>
 Swal.fire({ icon: 'success', title: 'Deleted!',}).then(function() {
   window.location.replace('../../../publications_journalArticles.php');
    });
 </script>";
    } else {
        // Failure
        echo "<script>
 Swal.fire({
     icon: 'Deletion Error',
     title: '',
     text: ''
 }).then(function() {
      window.location.replace('../../../publications_journalArticles.php');
 });
 </script>";
    }
}
else{
    echo "<script>
    window.location.replace('../../../publications_journalArticles.php');
</script>";
}
$conn = null;