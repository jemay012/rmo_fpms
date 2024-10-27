<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $faculty_id = $_POST['faculty_id'];
    $action = $_POST['action'];
    $new_status = $action === 'approve' ? 'Approved' : 'Denied';

    try {
        $stmt = $conn->prepare("UPDATE faculty_users SET account_status = :new_status WHERE faculty_id = :faculty_id");
        $stmt->execute(['new_status' => $new_status, 'faculty_id' => $faculty_id]);

        // Redirect back to the page with a success message
        header("Location:../adm_table_pendingRegistration.php?status=success");
        exit;
    } catch (PDOException $e) {
        // Redirect with an error message
        header("Location: ../adm_table_pendingRegistration.php?status=error");
        exit;
    }
}
