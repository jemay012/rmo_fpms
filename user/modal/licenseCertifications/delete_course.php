<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$id = htmlspecialchars(filter_input(INPUT_GET, 'id', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
$osid = filter_input(INPUT_GET, 'osid', FILTER_VALIDATE_INT);

$sql = "DELETE FROM faculty_licenseCertification WHERE faculty_uid = :id AND id = :osid";
$stmt = $conn->prepare($sql);

// Bind the ID parameter to the query
$stmt->bindParam(':id', $id, PDO::PARAM_STR);
$stmt->bindParam(':osid', $osid, PDO::PARAM_INT);

if ($stmt->execute()) {
    header("Location: ../../popup-edit-add_licenseCertifications.php"); // Redirect after deletion
} else {
    echo "Error deleting record.";
}
?>