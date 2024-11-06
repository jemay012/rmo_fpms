<?php
session_start();

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_title = htmlspecialchars(filter_input(INPUT_POST, 'course_title', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $university_name = htmlspecialchars(filter_input(INPUT_POST, 'university_name', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $faculty_uid = $_SESSION['faculty_uid'];



    // Prepare the SQL statement using PDO to prevent SQL injection
    $sql = "INSERT INTO faculty_academicbackground_doctorate(faculty_uid, title_of_degree_course, university_name) VALUES (:faculty_id, :course_title, :university_name)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to the SQL query
    $stmt->bindParam(':faculty_id', $faculty_uid);
    $stmt->bindParam(':course_title', $course_title);
    $stmt->bindParam(':university_name', $university_name);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../popup-edit-add_doctorate.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
?>