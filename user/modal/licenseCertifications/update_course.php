<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $faculty_id = htmlspecialchars(filter_input(INPUT_POST, 'faculty_id', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $title = htmlspecialchars(filter_input(INPUT_POST, 'title', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
    $osid = filter_input(INPUT_POST, 'osid', FILTER_VALIDATE_INT);
    $type = htmlspecialchars(filter_input(INPUT_POST, 'type', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');

    // Prepare SQL statement with placeholders
    $sql = "UPDATE faculty_licensecertification SET certificationLicense = :title, type = :type WHERE faculty_uid = :faculty_id AND id = :osid";
    $stmt = $conn->prepare($sql);

    // Bind parameters to prevent SQL injection
    $stmt->bindParam(':faculty_id', $faculty_id, PDO::PARAM_STR);
    $stmt->bindParam(':title', $title, PDO::PARAM_STR);
    $stmt->bindParam(':type', $type, PDO::PARAM_STR);
    $stmt->bindParam(':osid', $osid, PDO::PARAM_INT);

    // Execute the query
    if ($stmt->execute()) {
        header("Location: ../../popup-edit-add_licenseCertifications.php"); // Redirect back to main page
    } else {
        echo "Error updating record.";
    }
}