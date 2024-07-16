<?php

$authorsInput = $_POST['name'];

       
        $authorsArray = explode(',', $authorsInput); //this will split commas

   
        $authorsArray = array_map('trim', $authorsArray);      // Trim whitespace from each element in the array

       
        print_r($authorsArray);
 
echo count($authorsArray);

?>