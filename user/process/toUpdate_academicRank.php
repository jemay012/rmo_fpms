<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the academic rank from the form submission and Sanitize the academic rank input
$academicRank = isset($_POST['academic_rank']) ? filter_var(trim($_POST['academic_rank']), FILTER_SANITIZE_STRING) : '';


    // Validate the input
    if (!empty($academicRank)) {
        try {
            // Prepare an SQL statement to update the academic rank
            $sql = "UPDATE faculty_users SET faculty_academic_rank = :academic_rank WHERE faculty_uid = :faculty_uid"; // Adjust the SQL as needed

            $stmt = $conn->prepare($sql);

            // Bind the parameter
            $stmt->bindParam(':academic_rank', $academicRank, PDO::PARAM_STR);
            $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
        

            // Execute the statement
            if ($stmt->execute()) {
                // Redirect or show a success message
                header("Location: ../profile.php?edit=true#profile-info"); // Redirect to a success page
                $_SESSION['faculty_academic_rank'] = $academicRank;
                exit;
            } else {
                echo "Error updating record.";
            }
        } catch (PDOException $e) {
            echo "Error: " . $e->getMessage();
        }
    } else {
        echo "Academic rank cannot be empty.";
    }
}