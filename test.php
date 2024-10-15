<?php

session_start();

if(!isset($_GET['id'])){
    $faculty_uid = $_SESSION['faculty_uid'];
}
else{
   
    $faculty_uid = $_GET['id'];
}


require 'vendor/autoload.php';
use PhpOffice\PhpWord\TemplateProcessor;

$templateProcessor = new TemplateProcessor('template.docx');

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
/*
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
}*/
function fetchData($conn, $query, $faculty_uid, $errorMessage) {
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':faculty_uid', $faculty_uid);
        $stmt->execute();
        $result = $stmt->fetch(PDO::FETCH_ASSOC);
        
        return $result ?: []; // Return an empty array if no result found
    } catch (PDOException $e) {
        // Log the error message for debugging
        error_log('Database error: ' . $e->getMessage());
        return []; // Return an empty array on error
    }
}

function fetchAll($conn, $query, $faculty_uid, $errorMessage) {
    try {
        $stmt = $conn->prepare($query);
        $stmt->bindParam(':faculty_uid', $faculty_uid);
        $stmt->execute();
        $result = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all results
        
        return $result ?: []; // Return an empty array if no results found
    } catch (PDOException $e) {
        // Log the error message for debugging
        error_log('Database error: ' . $e->getMessage());
        return []; // Return an empty array on error
    }
}
//-------------------------------------------------------------------------------------------------------------------------------------//
// Define your queries and error messages
$facultyPersonalInformation = "SELECT faculty_first_name, faculty_middle_name, faculty_last_name, faculty_academic_rank, faculty_college, faculty_campus FROM faculty_users WHERE faculty_uid = :faculty_uid";
//
$faculty_full_name ='';
$faculty_academic_rank='';
$faculty_college='';
$faculty_campus='';

$facultyPersonalInformationResult = fetchData($conn, $facultyPersonalInformation, $faculty_uid, '------');
if ($facultyPersonalInformationResult) {
 echo "Full Name: ". $faculty_full_name = htmlspecialchars($facultyPersonalInformationResult['faculty_first_name'] ." ".$facultyPersonalInformationResult['faculty_middle_name']." ".$facultyPersonalInformationResult['faculty_last_name']); echo "<br>";
 echo "Academic Rank: ".$faculty_academic_rank = $facultyPersonalInformationResult['faculty_academic_rank'];
  echo "College: ". $faculty_college = $facultyPersonalInformationResult['faculty_campus'];
  echo "Campus: ".$faculty_campus = $facultyPersonalInformationResult['faculty_college'];
}
//----------------------------------------CERTIFICATION/LICENSE---------------------------------------------------------------------------------//
$licenseCertification = "SELECT certificationLicense FROM faculty_licensecertification WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$licenseCertificationResult = fetchAll($conn, $licenseCertification, $faculty_uid, '------');
$certificationsList = [];

// Check if the result is an array and contains elements
if (is_array($licenseCertificationResult) && !empty($licenseCertificationResult)) {
    // Prepare the $results array in the desired format
    $results = [];
    foreach ($licenseCertificationResult as $row) {
        // Add each certification license to the results array
        $results[] = ['certificationLicense' => htmlspecialchars($row['certificationLicense'])];
    }
    
    // Output the results array
    foreach ($results as $row) {
        $certificationsList[] = "• " . htmlspecialchars($row['certificationLicense']); // Output each certification license with bullet points
    }
}

// Set the value in the template processor
if (!empty($certificationsList)) {
    $templateProcessor->setValue('certifications', implode("\n", $certificationsList));
} else {
    // Optionally set a placeholder or leave it blank
    $templateProcessor->setValue('certifications', '-----'); // Leave it blank or set a safe placeholder
}
//-------------------------------------------------------------------------------------------------------------------------------------//
$doctorateQuery = "SELECT title_of_degree_course, university_name FROM faculty_academicbackground_doctorate WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$doctorateResult = fetchAll($conn, $doctorateQuery, $faculty_uid, '------');

// Initialize the doctorate degrees variable
$doctorateDegrees = '';

// Check if the result is an array and contains elements
if (is_array($doctorateResult) && !empty($doctorateResult)) {
    $doctorateList = []; // Initialize the list
    foreach ($doctorateResult as $row) {
        // Create a formatted string for each degree-university pair
        $doctorateList[] = htmlspecialchars($row['title_of_degree_course']) . "\n" . htmlspecialchars($row['university_name']);
    }
    
    // Join the entries with new lines
    $doctorateDegrees = implode("\n\n", $doctorateList);
} else {
    // Set a default message or leave it blank
    $doctorateDegrees = '-----'; // Or simply ''
}

// Set the value in the template processor
$templateProcessor->setValue('doctorate_degree', $doctorateDegrees);
//-------------------------------------------------------------------------------------------------------------------------------------//

//----------------------------------------RESEARCH DIVISION---------------------------------------------------------------------------------//
$researchDivision = "SELECT sub_category FROM faculty_research_division WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$researchDivisionResult = fetchAll($conn, $researchDivision, $faculty_uid, '------');
// Check if the result is an array and contains elements
if (is_array($researchDivisionResult) && !empty($researchDivisionResult)) {
    $results = [];
    foreach ($researchDivisionResult as $row) {
        $results[] = ['sub_category' => htmlspecialchars($row['sub_category'])];
    }
    
    // Output the results array
    foreach ($results as $row) {
      $researchDivisionList[] = "• " . htmlspecialchars($row['sub_category']); // Output each certification license with bullet points
    }
}

// Set the value in the template processor
if (!empty($researchDivisionList)) {
    $templateProcessor->setValue('researchDivision', implode("\n", $researchDivisionList));
} else {
    // Optionally set a placeholder or leave it blank
    $templateProcessor->setValue('researchDivision', '-----'); // Leave it blank or set a safe placeholder
}
//-------------------------------------------------------------------------------------------------------------------------------------//
//----------------------------------------RESEARCH SPECIALIZATION/SUBJECT AREA----------------------------------------------------------------//
$researchDivision = "SELECT sub_category FROM faculty_research_specialization WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$researchDivisionResult = fetchAll($conn, $researchDivision, $faculty_uid, '------');
// Check if the result is an array and contains elements
if (is_array($researchDivisionResult) && !empty($researchDivisionResult)) {
    $results = [];
    foreach ($researchDivisionResult as $row) {
        $results[] = ['sub_category' => htmlspecialchars($row['sub_category'])];
    }
    
    // Output the results array
    foreach ($results as $row) {
      $researchSpecializationList[] = "• " . htmlspecialchars($row['sub_category']); // Output each certification license with bullet points
    }
}

// Set the value in the template processor
if (!empty($researchSpecializationList)) {
    $templateProcessor->setValue('researchSpecialization', implode("\n", $researchSpecializationList));
} else {
    // Optionally set a placeholder or leave it blank
    $templateProcessor->setValue('researchSpecialization', '-----'); // Leave it blank or set a safe placeholder
}
//-------------------------------------------------------------------------------------------------------------------------------------//
//-------------------------------------------------------------------------------------------------------------------------------------//
$journalArticlesQuery = "SELECT research_title, year_published FROM faculty_publications_journalarticles WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$journalArticlesResult = fetchAll($conn, $journalArticlesQuery, $faculty_uid, '------');

// Initialize the doctorate degrees variable
$journalArticles = '';

// Check if the result is an array and contains elements
if (is_array($journalArticlesResult) && !empty($journalArticlesResult)) {
    $journalArticlesList = []; // Initialize the list
    foreach ($journalArticlesResult as $row) {
        // Create a formatted string for each degree-university pair
        $journalArticlesList[] = htmlspecialchars($row['research_title']) . "\nYear published:" . htmlspecialchars($row['year_published']);
    }
    
    // Join the entries with new lines
    $journalArticles = implode("\n\n", $journalArticlesList);
} else {
    // Set a default message or leave it blank
    $journalArticles = '-----'; // Or simply ''
}

// Set the value in the template processor
$templateProcessor->setValue('journalArticles', $journalArticles);
//-------------------------------------------------------------------------------------------------------------------------------------//


// Set faculty full name, or blank if not available
$templateProcessor->setValue('faculty_full_name', !empty($faculty_full_name) ? $faculty_full_name : '');
// Set faculty academic rank, or blank if not available
$templateProcessor->setValue('faculty_academic_rank', !empty($faculty_academic_rank) ? $faculty_academic_rank : '');
// Set faculty college, or blank if not available
$templateProcessor->setValue('faculty_college', !empty($faculty_college) ? $faculty_college : '');
// Set faculty campus, or blank if not available
$templateProcessor->setValue('faculty_campus', !empty($faculty_campus) ? $faculty_campus : '');
// Set certifications, or blank if the list is empty
$templateProcessor->setValue('certifications', !empty($certificationsList) ? implode("\n", $certificationsList) : '');

// Normalize spaces in the faculty full name
$faculty_full_name = preg_replace('/\s+/', ' ', trim($faculty_full_name));

// Sanitize the faculty name to create a valid filename
$sanitizedFacultyName = preg_replace('/[^a-zA-Z0-9-_\. ]/', '_', $faculty_full_name);

// Remove spaces to prevent double spaces in the filename
$sanitizedFacultyName = str_replace(' ', '_', $sanitizedFacultyName);

// Set the filename
$filename = "{$sanitizedFacultyName}-RMO_FPMS.docx";
// Save the document
$templateProcessor->saveAs($filename);
exit;
// Send the generated file to the browser as a download
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
header('Content-Length: ' . filesize($filename)); // Include content length for better handling
readfile($filename);
$conn = null;
exit();
?>
