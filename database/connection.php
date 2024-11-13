<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "fpms";


/*
$servername = "127.0.0.1:3306";
$username = "u362019225_root";
$password = "Profile@2024";
$dbname = "u362019225_fpms";
*/
try {
  $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
  // set the PDO error mode to exception
  $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
  //connected
} 


catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
?>