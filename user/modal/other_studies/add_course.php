<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_title = filter_input(INPUT_POST, 'course_title', FILTER_SANITIZE_STRING);
    $university_name = filter_input(INPUT_POST, 'university_name', FILTER_SANITIZE_STRING);
$faculty_uid = 'user_6e5d2232';



    // Prepare the SQL statement using PDO to prevent SQL injection
    $sql = "INSERT INTO faculty_academicBackground_otherStudies(faculty_uid, title_of_degree_course, university_name) VALUES (:faculty_id, :course_title, :university_name)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to the SQL query
    $stmt->bindParam(':faculty_id', $faculty_uid);
    $stmt->bindParam(':course_title', $course_title);
    $stmt->bindParam(':university_name', $university_name);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../test3.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
    }
}
?>