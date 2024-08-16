<?php



function generateShortUniqueId($prefix = '') {
        return $prefix . substr(uniqid(), -8); // Use the last 8 characters of the unique ID
    }
    
    $unique_id = generateShortUniqueId('user_'); // Example output: "user_*******" 
 
    echo $unique_id;

    ?>