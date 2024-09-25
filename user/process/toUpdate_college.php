<?php
session_start();
// Database connection
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
$faculty_uid = $_SESSION['faculty_uid'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve the academic rank from the form submission and Sanitize the academic rank input
$college = isset($_POST['editCollege']) ? filter_var(trim($_POST['editCollege']), FILTER_SANITIZE_STRING) : '';


    // Validate the input
    if (!empty($college)) {
        try {
            // Prepare an SQL statement to update the academic rank
            $sql = "UPDATE faculty_users SET faculty_college = :college WHERE faculty_uid = :faculty_uid"; 

            $stmt = $conn->prepare($sql);

            // Bind the parameter
            $stmt->bindParam(':college', $college, PDO::PARAM_STR);
            $stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
        

            // Execute the statement
            if ($stmt->execute()) {
                // Redirect or show a success message
                header("Location: ../profile.php?edit=true#profile-info"); // Redirect to a success page
                $_SESSION['faculty_college'] = $college;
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