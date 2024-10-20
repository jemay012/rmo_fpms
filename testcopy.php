<?php
//-------------------------------------------------------------------------------------------------------------------------------------//
$awardsrecognitionsQuery = "SELECT award_title, award_type, organizerConferringBody, year_received FROM faculty_awardsrecognitions WHERE faculty_uid = :faculty_uid";
$awardsrecognitionsResult = fetchAll($conn, $awardsrecognitionsQuery, $faculty_uid, '------');
$awardsrecognitions = '';
$awardsrecognitionsList = []; 
$htmlawardsrecognitionsList = []; 

if (is_array($awardsrecognitionsResult) && !empty($awardsrecognitionsResult)) {
    foreach ($awardsrecognitionsResult as $row) {
        $awardsrecognitionsList[] = htmlspecialchars($row['award_title']) ."\n" . htmlspecialchars($row['award_type']) . "\n". htmlspecialchars($row['organizerConferringBody']) . "\n". htmlspecialchars($row['year_received']);
        $htmlawardsrecognitionsList[] =  htmlspecialchars($row['award_title']) ."<br>" . htmlspecialchars($row['award_type']) . "<br>". htmlspecialchars($row['organizerConferringBody']) . "<br>". htmlspecialchars($row['year_received']);
    }

    // Join the entries with new lines
    $awardsrecognitions = implode("\n\n", $awardsrecognitionsList);
} else {
    $awardsrecognitions = '-----'; 
}
$templateProcessor->setValue('awardsrecognitions', $awardsrecognitions);

//-------------------------------------------------------------------------------------------------------------------------------------//

?>