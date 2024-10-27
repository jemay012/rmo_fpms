<?php
session_start();
// Dynamically build the absolute URL
 $protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off' || $_SERVER['SERVER_PORT'] == 443) ? "https://" : "http://";
  $host = $_SERVER['HTTP_HOST'];
 $path = '/folder/dashboard.php'; // Change this to your actual path

 if (isset($_SESSION['email'])) {
     header("Location: ../"); // 
     exit();
 }


header("Location: dashboard.php"); // Redirect to login if not authenticated
    exit();


?>