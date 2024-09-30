<?php
session_start();

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = htmlspecialchars(filter_input(INPUT_POST, 'title', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $type = htmlspecialchars(filter_input(INPUT_POST, 'type', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $faculty_uid = $_SESSION['faculty_uid'];



    // Prepare the SQL statement using PDO to prevent SQL injection
    $sql = "INSERT INTO faculty_licenseCertification(faculty_uid, certificationLicense, type) VALUES (:faculty_id, :title, :type)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to the SQL query
    $stmt->bindParam(':faculty_id', $faculty_uid);
    $stmt->bindParam(':title', $title);
    $stmt->bindParam(':type', $type);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../popup-edit-add_licenseCertifications.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
?>