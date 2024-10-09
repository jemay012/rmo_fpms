<?php
session_start();
require 'vendor/autoload.php';

use PhpOffice\PhpWord\TemplateProcessor;

// Load the Word template
$templateProcessor = new TemplateProcessor('template.docx');

// Replace other placeholders
$templateProcessor->setValue('title', 'Research Report Title');
$templateProcessor->setValue('name', 'John Doe');
$templateProcessor->setValue('date', date('F j, Y'));

// Sample data (this would come from your results)
$results = [
    ['certificationLicense' => 'Certification/License 1'],
    ['certificationLicense' => 'Certification/License 2'],
    ['certificationLicense' => 'Certification/License 3'],
];

// Initialize a string for certifications
$certificationsList = "";

// Loop through the results to create a list of certifications
foreach ($results as $row) {
    // Add bullet character and spaces for indentation
      $certificationsList .= "\t\t• " . htmlspecialchars($row['certificationLicense']) . "\n"; // Add bullet point with two tabs
}

// Replace the placeholder for certifications in the template
$templateProcessor->setValue('certifications', $certificationsList);

// Save as a new .docx file
$filename = 'generated-document-with-certifications.docx';
$templateProcessor->saveAs($filename);

// Send the generated file to the browser as a download
header('Content-Type: application/vnd.openxmlformats-officedocument.wordprocessingml.document');
header('Content-Disposition: attachment; filename="' . $filename . '"');
readfile($filename);
exit();
?>