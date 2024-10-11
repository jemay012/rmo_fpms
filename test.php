<?php
session_start();
$faculty_uid = $_SESSION['faculty_uid'];
require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Load the Word template
$templateProcessor = new TemplateProcessor('template.docx');

// Replace other placeholders

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
function fetchData($conn, $query, $faculty_uid, $errorMessage) {
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':faculty_uid', $faculty_uid);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if ($result) {
            return $result;
        } else {
            echo $errorMessage;
            return null; // Return null if no result found
        }
    } catch (PDOException $e) {
        // Log the error message for debugging
        error_log('Database error: ' . $e->getMessage());
        echo 'An error occurred while retrieving data. Please try again later.';
        return null; // Return null on error
    }
}

function fetchAll($conn, $query, $faculty_uid, $errorMessage) {
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':faculty_uid', $faculty_uid);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all results
        
        if ($result) {
            return $result; // Return the array of results
        } else {
            echo $errorMessage;
            return null; // Return null if no result found
        }
    } catch (PDOException $e) {
        // Log the error message for debugging
        error_log('Database error: ' . $e->getMessage());
        echo 'An error occurred while retrieving data. Please try again later.';
        return null; // Return null on error
    }
}

// Define your queries and error messages
$facultyPersonalInformation = "SELECT faculty_first_name, faculty_middle_name, faculty_last_name, faculty_academic_rank, faculty_college, faculty_campus FROM faculty_users WHERE faculty_uid = :faculty_uid";
//
$facultyPersonalInformationResult = fetchData($conn, $facultyPersonalInformation, $faculty_uid, 'No academic rank found for this faculty.');
if ($facultyPersonalInformationResult) {
  $faculty_full_name = htmlspecialchars($facultyPersonalInformationResult['faculty_first_name'] ." ".$facultyPersonalInformationResult['faculty_middle_name']." ".$facultyPersonalInformationResult['faculty_last_name']);
  $faculty_academic_rank = $facultyPersonalInformationResult['faculty_academic_rank'];
  $faculty_college = $facultyPersonalInformationResult['faculty_campus'];
  $faculty_campus = $facultyPersonalInformationResult['faculty_college'];
}

$licenseCertification = "SELECT certificationLicense FROM faculty_licensecertification WHERE faculty_uid = :faculty_uid";

// Fetch all results using the fetchData function
$licenseCertificationResult = fetchAll($conn, $licenseCertification, $faculty_uid, 'No certifications found for this faculty.');

// Check if the result is an array and contains elements
if (is_array($licenseCertificationResult) && !empty($licenseCertificationResult)) {
    // Prepare the $results array in the desired format
    $results = [];
    foreach ($licenseCertificationResult as $row) {
        // Add each certification license to the results array
        $results[] = ['certificationLicense' => htmlspecialchars($row['certificationLicense'])];
    }
    
    // Output the results array
    foreach ($results as $result) {
        echo $result['certificationLicense'] . '<br>'; // Output each certification license with line breaks
    }
} else {
    echo 'No certifications found for this faculty.'; // Optional fallback message
}
  
exit;

$templateProcessor->setValue('faculty_full_name', $faculty_full_name);
$templateProcessor->setValue('faculty_academic_rank', $faculty_academic_rank);
$templateProcessor->setValue('faculty_college', $faculty_college);
$templateProcessor->setValue('faculty_campus', $faculty_campus);


// Sample data (this would come from your results)
$results = [
    ['certificationLicense' => 'Certification/License 1'],
    ['certificationLicense' => 'Certification/License 2'],
    ['certificationLicense' => 'Certification/License 3'],
];

// Initialize an empty array for certifications
$certificationsList = [];

// Loop through the results to create a list of certifications
foreach ($results as $row) {
    // Add bullet character with proper indentation
    $certificationsList[] = "• " . htmlspecialchars($row['certificationLicense']);
}

// Replace the placeholder for certifications in the template with formatted list
$templateProcessor->setValue('certifications', implode("\n", $certificationsList)); // Join with new lines

// Save as a new .docx file
$filename = 'generated-document-with-certifications.docx';
$templateProcessor->saveAs($filename);

// Send the generated file to the browser as a download
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename)); // Include content length for better handling
readfile($filename);
exit();
?>