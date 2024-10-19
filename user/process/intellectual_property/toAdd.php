<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$research_output_title = htmlspecialchars(trim($_POST['research_output_title']));
$intellectualProperty_type = htmlspecialchars(trim($_POST['intellectualProperty_type']));
$issuance_year = htmlspecialchars(trim($_POST['issuance_year']));



 $faculty_uid = $_SESSION['faculty_uid'];


 echo "Form successfully submitted!";
    $sql = "INSERT INTO faculty_intellectualProperty (faculty_uid, research_output_title, intellectualProperty_type, issuance_year) 
    VALUES (?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Bind parameters to the SQL query using positional indices
    $stmt->bindParam(1, $faculty_uid);
    $stmt->bindParam(2, $research_output_title);
    $stmt->bindParam(3, $intellectualProperty_type);
    $stmt->bindParam(4, $issuance_year);


    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../intellectual_property.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
        header("Location:  ../../intellectual_property.php"); // Redirect to the main page after successful insertion
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
$conn = null;
?>

