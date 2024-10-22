<?php
if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // Sanitize input
    $name = filter_input(INPUT_POST, 'name', FILTER_SANITIZE_STRING);
    $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
    $subject = filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_STRING);
    $message = filter_input(INPUT_POST, 'message', FILTER_SANITIZE_STRING);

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
        // Here you can add mail functionality or database storage

        // Example:
        // mail($email, $subject, $message);
        
        echo "Your message has been sent successfully!";
    } else {
        // Handle errors (you can modify this to display on the form page)
        foreach ($errors as $error) {
            echo "<p>$error</p>";
        }
    }
}
?>