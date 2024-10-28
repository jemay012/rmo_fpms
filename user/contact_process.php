<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {
session_start();
    $faculty_uid = $_SESSION['faculty_uid'];
     $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);
    $message_status = 'New';

    // Initialize error array
    $errors = [];

    // Validate full name (letters and spaces only)
    if (empty($name) || !preg_match("/^[A-Za-z\s]+$/", $name)) {
        $errors['name'] = "Please enter a valid name (letters only).";
    }

    // Validate email
    $allowedDomains = ['gmail.com', 'yahoo.com', 'bulsu.edu.ph'];
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL) || !in_array(explode('@', $email)[1], $allowedDomains)) {
        $errors['email'] = "Please enter a valid email (only @gmail.com, @yahoo.com, @bulsu.edu.ph).";
    }

    // Validate subject
    if (empty($subject)) {
        $errors['subject'] = "Please enter a subject.";
    }

    // Validate message
    if (empty($message)) {
        $errors['message'] = "Please enter a message.";
    }

    // If no errors, process the form (e.g., send email)
    if (empty($errors)) {

        try {
            require $_SERVER['DOCUMENT_ROOT'] . "/rmo_fpms/database/connection.php";
        
            $sql = "INSERT INTO faculty_messages (faculty_uid, faculty_message, message_status, faculty_subject) VALUES (:faculty_uid, :faculty_message, :message_status, :faculty_subject)";
            
            $stmt = $conn->prepare($sql);
            
            // Bind parameters to the SQL query
            $stmt->bindParam(':faculty_uid', $faculty_uid);
            $stmt->bindParam(':faculty_message', $message);
            $stmt->bindParam(':message_status', $message_status);
            $stmt->bindParam(':faculty_subject', $subject);
        echo "twe'";
            // Execute the statement
            if ($stmt->execute()) {
                header("Location: contactUs.php"); // Redirect to the main page after successful insertion
                echo "Your message has been sent successfully!";
            } else {
                echo "Error executing query.";
            }
        } catch (PDOException $e) {
            // Display a user-friendly error message
            echo "An error occurred while sending your message. Please try again later.";
            
            // Log the error details for debugging (optional)
            error_log("Database error: " . $e->getMessage());
        }
        
    } else {
        // Handle errors (you can modify this to display on the form page)
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}
else {

    include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations
    
      
    }

?>