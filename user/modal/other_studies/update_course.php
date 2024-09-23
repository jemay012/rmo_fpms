<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $faculty_id = filter_input(INPUT_POST, 'faculty_id', FILTER_SANITIZE_STRING);
    $osid = filter_input(INPUT_POST, 'osid', FILTER_VALIDATE_INT);
    $course_title = filter_input(INPUT_POST, 'course_title', FILTER_SANITIZE_STRING);
    $university_name = filter_input(INPUT_POST, 'university_name', FILTER_SANITIZE_STRING);

    // Prepare SQL statement with placeholders
    $sql = "UPDATE faculty_academicBackground_otherStudies SET title_of_degree_course = :title_of_degree_course, university_name = :university_name WHERE faculty_uid = :faculty_id AND other_studies_id = :osid";
    $stmt = $conn->prepare($sql);

    // Bind parameters to prevent SQL injection
    $stmt->bindParam(':faculty_id', $faculty_id, PDO::PARAM_STR);
    $stmt->bindParam(':title_of_degree_course', $course_title, PDO::PARAM_STR);
    $stmt->bindParam(':university_name', $university_name, PDO::PARAM_STR);
    $stmt->bindParam(':osid', $osid, PDO::PARAM_INT);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: index.php"); // Redirect back to main page
    } else {
        echo "Error updating record.";
    }
}