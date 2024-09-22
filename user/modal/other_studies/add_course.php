<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $course_title = $_POST['course_title'];
    $university_name = $_POST['university_name'];
$faculty_uid = 'user_6e5d2232';
    // Prepare the SQL statement using PDO to prevent SQL injection
    $sql = "INSERT INTO faculty_academic_background (faculty_uid, title_of_degree_course, university_name) VALUES (:faculty_id, :course_title, :university_name)";
    
    $stmt = $conn->prepare($sql);
    
    // Bind parameters to the SQL query
    $stmt->bindParam(':faculty_id', $faculty_uid);
    $stmt->bindParam(':course_title', $course_title);
    $stmt->bindParam(':university_name', $university_name);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: index.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
    }
}
?>