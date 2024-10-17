<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>'
<?php
session_start();


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$partnerAgency = htmlspecialchars(trim($_POST['partneragency_name']));
$natureOfLinkage = htmlspecialchars(trim($_POST['research_natureoflinkages']));
$scope = htmlspecialchars(trim($_POST['scope']));
$fromYear = filter_var(trim($_POST['yearPublished']), FILTER_SANITIZE_NUMBER_INT);
$toYear = filter_var(trim($_POST['yearPublished2']), FILTER_SANITIZE_NUMBER_INT);


 $faculty_uid = $_SESSION['faculty_uid'];


 echo "Form successfully submitted!";
    $sql = "INSERT INTO faculty_researchgrants (faculty_uid, partneragency_name, research_natureoflinkages, research_scope, research_duration_start, research_duration_end) 
    VALUES (?, ?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);

    // Bind parameters to the SQL query using positional indices
    $stmt->bindParam(1, $faculty_uid);
    $stmt->bindParam(2, $partnerAgency);
    $stmt->bindParam(3, $natureOfLinkage);
    $stmt->bindParam(4, $scope);
    $stmt->bindParam(5, $fromYear);
    $stmt->bindParam(6, $toYear);

    // Execute the statement
    if ($stmt->execute()) {
        header("Location: ../../research_grants.php"); // Redirect to the main page after successful insertion
    } else {
        echo "Error: " . $sql;
        header("Location:  ../../research_grants.php.php"); // Redirect to the main page after successful insertion
    }
}
else {

include $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/user/error/400.php'; // For file operations

  
}
$conn = null;
?>

