<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$id = filter_input(INPUT_GET, 'id', FILTER_SANITIZE_STRING);
$osid = filter_input(INPUT_GET, 'osid', FILTER_VALIDATE_INT);

$sql = "DELETE FROM faculty_academic_background WHERE faculty_uid = :id AND other_studies_id = :osid";
$stmt = $conn->prepare($sql);

// Bind the ID parameter to the query
$stmt->bindParam(':id', $id, PDO::PARAM_STR);
$stmt->bindParam(':other_studies_id', $osid, PDO::PARAM_INT);

if ($stmt->execute()) {
    header("Location: index.php"); // Redirect after deletion
} else {
    echo "Error deleting record.";
}
?>