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
  $faculty_full_name = htmlspecialchars($facultyPersonalInformationResult['faculty_first_name'] ." ".$facultyPersonalInformationResult['faculty_middle_name']." ".$facultyPersonalInformationResult['faculty_last_name']);
  $faculty_academic_rank = $facultyPersonalInformationResult['faculty_academic_rank'];
  $faculty_college = $facultyPersonalInformationResult['faculty_campus'];
  $faculty_campus = $facultyPersonalInformationResult['faculty_college'];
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

$doctorateDegrees = '';
$doctorateList = []; 
$htmldoctorateList = []; 
// Check if the result is an array and contains elements
if (is_array($doctorateResult) && !empty($doctorateResult)) {

    foreach ($doctorateResult as $row) {
        // Create a formatted string for each degree-university pair
        $doctorateList[] = htmlspecialchars($row['title_of_degree_course']) . "\n" . htmlspecialchars($row['university_name']);
        $htmldoctorateList[] = htmlspecialchars($row['title_of_degree_course']) . "<br>" . htmlspecialchars($row['university_name']);
    }
    
    // Join the entries with new lines
    $doctorateDegrees = implode("\n\n", $doctorateList);
} else {
    // Set a default message or leave it blank
    $doctorateDegrees = '-----'; // Or simply ''
}

// Set the value in the template processor
$templateProcessor->setValue('doctorate_degree', $doctorateDegrees);

//-----------------------------------------------MASTERS-----------------------------------------------------------//
$mastersQuery = "SELECT title_of_degree_course, university_name FROM faculty_academicbackground_masters WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$mastersResult = fetchAll($conn, $mastersQuery, $faculty_uid, '------');

// Initialize the doctorate degrees variable
$mastersDegrees = '';
$mastersList = []; 
$htmlmastersList = []; 
// Check if the result is an array and contains elements
if (is_array($mastersResult) && !empty($mastersResult)) {

    foreach ($mastersResult as $row) {
        // Create a formatted string for each degree-university pair
        $mastersList[] = htmlspecialchars($row['title_of_degree_course']) . "\n" . htmlspecialchars($row['university_name']);
        $htmlmastersList[] = htmlspecialchars($row['title_of_degree_course']) . "<br>" . htmlspecialchars($row['university_name']);
    }
    
    // Join the entries with new lines
    $mastersDegrees = implode("\n\n", $mastersList);
} else {
    // Set a default message or leave it blank
    $mastersDegrees = '-----'; // Or simply ''
}

// Set the value in the template processor
$templateProcessor->setValue('masters_degree', $mastersDegrees);
//-------------------------------------------------------------------------------------------------------------------------------------//
//-----------------------------------------------MASTERS-----------------------------------------------------------//
$otherstudiesQuery = "SELECT title_of_degree_course, university_name FROM faculty_academicbackground_otherstudies WHERE faculty_uid = :faculty_uid";
// Fetch all results using the fetchData function
$otherstudiesResult = fetchAll($conn, $otherstudiesQuery, $faculty_uid, '------');

// Initialize the doctorate degrees variable
$otherstudiesDegrees = '';
$otherstudiesList = []; 
$htmlotherstudiesList = []; 
// Check if the result is an array and contains elements
if (is_array($otherstudiesResult) && !empty($otherstudiesResult)) {

    foreach ($otherstudiesResult as $row) {
        // Create a formatted string for each degree-university pair
        $otherstudiesList[] = htmlspecialchars($row['title_of_degree_course']) . "\n" . htmlspecialchars($row['university_name']);
        $htmlotherstudiesList[] = htmlspecialchars($row['title_of_degree_course']) . "<br>" . htmlspecialchars($row['university_name']);
    }
    
    // Join the entries with new lines
    $otherstudiesDegrees = implode("\n\n", $otherstudiesList);
} else {
    // Set a default message or leave it blank
    $otherstudiesDegrees = '-----'; // Or simply ''
}

// Set the value in the template processor
$templateProcessor->setValue('otherstudies_degree', $otherstudiesDegrees);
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
$journalArticlesList = []; // Initialize the list
$htmljournalArticlesList = []; // Initialize the list
// Check if the result is an array and contains elements
if (is_array($journalArticlesResult) && !empty($journalArticlesResult)) {

    foreach ($journalArticlesResult as $row) {
        // Create a formatted string for each degree-university pair
        $journalArticlesList[] = htmlspecialchars($row['research_title']) . "\nYear published - " . htmlspecialchars($row['year_published']);
        $htmljournalArticlesList[] = htmlspecialchars($row['research_title']) . "<br>Year published - " . htmlspecialchars($row['year_published']);
        
        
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



if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['download_docx'])) {
    // Sanitize and generate the filename

    $filename = "{$sanitizedFacultyName}-RMO_FPMS.docx";

    // Generate and save the DOCX file
    $templateProcessor->saveAs($filename);

    // Send the generated file to the browser as a download
    header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
    header('Content-Disposition: attachment; filename="' . $filename . '"');
    header('Content-Length: ' . filesize($filename));
    readfile($filename);

    // Optionally delete the file after download
    unlink($filename);

    // Exit to prevent any further output
    exit;
}





?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Preview - Faculty Profile</title>
    <style>

        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            color: #333;
        }
        .profile-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ccc;
            background-color: #f9f9f9;
        }
        h1 {
            color: #870000;
        }
        .faculty-info {
            margin-top: 20px;
        }
        .faculty-info p {
            font-size: 18px;
            margin: 5px 0;
        }
        .buttons {
            margin-top: 20px;
        }
        button {
            padding: 10px 20px;
            margin-right: 10px;
            border: none;
            cursor: pointer;
            background-color: #a60212;
            color: white;
            font-size: 16px;
        }
        button:hover {
            background-color: #870000;
        }
        @media print {
            .buttons {
                display: none;
            }
        }
        .faculty-info p {
    font-size: 15px;
    margin: 5px 0;
}
    </style>
</head>
<body>

<div class="profile-container" style="position:relative">
<div class="buttons" style="position: absolute; right: 0; top: 0;">
       <!-- <button onclick="window.print()">Print Preview</button> -->

        <!-- Form to trigger DOCX download -->
        <form method="post" style="display:inline; ">
            <input type="hidden" name="download_docx" value="1">
            <button type="submit">Download as DOCX</button>
        </form>
    </div>
    <h1>FACULTY MANAGEMENT PROFILE</h1>

    <h2>Personal Information</h2>

    <div class="faculty-info">
    <p><strong>Faculty Name:</strong> <?php echo htmlspecialchars($faculty_full_name); ?></p>
    <p><strong>Academic Rank:</strong> <?php echo $faculty_academic_rank; ?></p>
    <p><strong>College:</strong> <?php echo $faculty_college; ?></p>

<h2>Academic Background</h2>
    <strong>Master's Degree: </strong><br>
    <?php foreach ($htmldoctorateList as $list): ?>
        <p><?php echo $list; ?></p>
    <?php endforeach; ?>
        <br>

    <strong>Doctorate Degree: </strong><br>
    <?php foreach ($htmlmastersList as $list): ?>
        <p><?php echo $list; ?></p>
    <?php endforeach; ?>
        <br>

    <strong>Other Studies: </strong><br>
    <?php foreach ($htmlotherstudiesList as $list): ?>
        <p><?php echo $list; ?></p>
    <?php endforeach; ?>
        <br>

        <strong>Certifications</strong><br>
    <?php foreach ($certificationsList as $certification): ?>
        <p><?php echo htmlspecialchars($certification); ?></p>
    <?php endforeach; ?>

    <h2>Research Areas of Expertise</h2>
    <strong>BulSU Research Division: </strong><br>
    <?php foreach ($researchDivisionList as $list): ?>
        <p><?php echo htmlspecialchars($list); ?></p>
    <?php endforeach; ?>
    <strong>Research Specialization/Subject Area: </strong><br>
    <?php foreach ($researchSpecializationList as $list): ?>
        <p><?php echo htmlspecialchars($list); ?></p>
    <?php endforeach; ?>
    
<h2>Publications</h2>
    <strong>Journal Articles: </strong><br>
    <?php foreach ($htmljournalArticlesList as $list): ?>
        <p><?php echo $list; ?></p>
    <?php endforeach; ?>
    </div>


</div>

</body>
</html>
<?php 
$conn = null;
exit();

?>