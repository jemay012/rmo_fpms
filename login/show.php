<?php
require_once '../database/connection.php';
try {
    $stmt = $conn->prepare("SELECT * FROM faculty_users");
    $stmt->execute();
    
    // Fetch all rows as an associative array
    $result = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    // Check if there are any rows
    if ($stmt->rowCount() > 0) {
        // Display the table header
        echo "<table border='1'>";
        echo "<tr><th>ID</th><th>First Name</th><th>Last Name</th><th>Email</th><th>Account Status</th></tr>";
        
        // Display each row
        foreach ($result as $row) {
            echo "<tr>";
            echo "<td>".$row['id']."</td>";
            echo "<td>".$row['faculty_first_name']."</td>";
            echo "<td>".$row['faculty_last_name']."</td>";
            echo "<td>".$row['faculty_email']."</td>";
            echo "<td>".$row['faculty_password']."</td>";
            echo "<td>".$row['account_status']."</td>";
            echo "</tr>";
        }
        
        echo "</table>";
    } else {
        echo "No records found";
    }
} catch(PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>