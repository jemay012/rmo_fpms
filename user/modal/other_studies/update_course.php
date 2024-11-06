<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $faculty_id = htmlspecialchars(filter_input(INPUT_POST, 'faculty_id', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $course_title = htmlspecialchars(filter_input(INPUT_POST, 'course_title', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $osid = filter_input(INPUT_POST, 'osid', FILTER_VALIDATE_INT);
    $university_name = htmlspecialchars(filter_input(INPUT_POST, 'university_name', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');

    // Prepare SQL statement with placeholders
    $sql = "UPDATE faculty_academicbackground_otherstudies SET title_of_degree_course = :title_of_degree_course, university_name = :university_name WHERE faculty_uid = :faculty_id AND other_studies_id = :osid";
    $stmt = $conn->prepare($sql);

    // Bind parameters to prevent SQL injection
    $stmt->bindParam(':faculty_id', $faculty_id, PDO::PARAM_STR);
    $stmt->bindParam(':title_of_degree_course', $course_title, PDO::PARAM_STR);
    $stmt->bindParam(':university_name', $university_name, PDO::PARAM_STR);
    $stmt->bindParam(':osid', $osid, PDO::PARAM_INT);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: ../../postGraduate_studies.php"); // Redirect back to main page
    } else {
        echo "Error updating record.";
    }
}