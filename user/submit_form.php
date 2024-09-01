<?php
session_start();

// Database connection credentials

// Define the divisions and their subcategories
$divisions = [
    "Division I" => ["Culture", "Heritage", "Architecture", "Arts", "Design", "Tourism"],
    "Division II" => ["Pure Science", "Applied Science", "Environment", "Agriculture"],
    "Division III" => ["Education", "Language", "Social Science", "Humanities"],
    "Division IV" => ["Health Science", "Wellness"],
    "Division V" => ["Business", "Public Governance"],
    "Division VI" => ["Artificial Intelligence", "Digital Technology", "Innovation"],
    "Division VII" => ["Engineering", "Industrial Technology"],
];

// Initialize an array to store the selected subcategories by division
$selected_subcategories_by_division = [];

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    require $_SERVER["DOCUMENT_ROOT"].'/RMO_FPMS/database/connection.php';
    // Check if any subcategories were selected
    if (isset($_POST['subcategories']) && is_array($_POST['subcategories'])) {
        // Sanitize and store the selected subcategories
        $selected_subcategories = array_map('htmlspecialchars', $_POST['subcategories']);
        
        // Organize the selected subcategories by division
        foreach ($divisions as $division => $subcategories) {
            foreach ($subcategories as $subcategory) {
                if (in_array($subcategory, $selected_subcategories)) {
                    if (!isset($selected_subcategories_by_division[$division])) {
                        $selected_subcategories_by_division[$division] = [];
                    }
                    $selected_subcategories_by_division[$division][] = $subcategory;
                }
            }
        }

        // Get faculty UID (for demonstration, hardcoded here; you may want to get this from session or input)
        $faculty_uid =  $_SESSION['faculty_uid']; // Change this to get the actual faculty UID

        // Prepare the SQL insert statement
        $sql = "INSERT INTO faculty_research_division (faculty_uid, division, sub_category) VALUES (:faculty_uid, :division, :subcategory)";
        $stmt = $conn->prepare($sql);

        // Bind parameters and execute the statement in a loop
        foreach ($selected_subcategories_by_division as $division => $subcategories) {
            foreach ($subcategories as $subcategory) {
                $stmt->bindValue(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
                $stmt->bindValue(':division', $division, PDO::PARAM_STR);
                $stmt->bindValue(':subcategory', $subcategory, PDO::PARAM_STR);
                $stmt->execute();
            }
        }
    }
    // Close the connection (optional for PDO, as it will be closed automatically at the end of the script)
$conn = null;
}
else{
    exit;
}


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Form Submission Result</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .division { margin-bottom: 20px; }
        .division h2 { margin: 0; }
        .subcategory-list { list-style-type: none; padding-left: 0; }
    </style>
</head>
<body>
    <h1>Selected Subcategories by Division</h1>
    <?php
    if (!empty($selected_subcategories_by_division)) {
        foreach ($selected_subcategories_by_division as $division => $subcategories) {
            echo "<div class='division'>";
            echo "<h2>$division</h2>";
            echo "<ul class='subcategory-list'>";
            foreach ($subcategories as $subcategory) {
                echo "<li>$subcategory</li>";
            }
            echo "</ul>";
            echo "</div>";
        }
    } else {
        echo "<p>No subcategories were selected.</p>";
    }
    ?>
</body>
</html>