<?php
// Database connection credentials
session_start();

require $_SERVER["DOCUMENT_ROOT"].'/RMO_FPMS/database/connection.php';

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

// Get faculty UID (for demonstration, hardcoded here; you may want to get this from session or input)
$faculty_uid = $_SESSION['faculty_uid']; // Replace with actual UID retrieval

// Process form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Retrieve and sanitize selected subcategories
    $selected_subcategories = isset($_POST['subcategories']) ? array_map('htmlspecialchars', $_POST['subcategories']) : [];

    // Remove existing records
    $delete_sql = "DELETE FROM faculty_research_division WHERE faculty_uid = :faculty_uid";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bindValue(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
    $stmt->execute();

    // Prepare and execute the SQL insert statements
    $insert_sql = "INSERT INTO faculty_research_division (faculty_uid, division, sub_category) VALUES (:faculty_uid, :division, :subcategory)";
    $stmt = $conn->prepare($insert_sql);

    foreach ($divisions as $division => $subcategories) {
        foreach ($subcategories as $subcategory) {
            if (in_array($subcategory, $selected_subcategories)) {
                $stmt->bindValue(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
                $stmt->bindValue(':division', $division, PDO::PARAM_STR);
                $stmt->bindValue(':subcategory', $subcategory, PDO::PARAM_STR);
                $stmt->execute();
            }
        }
    }
}

// Close the connection
$conn = null;

// Redirect or display a success message
header("Location: update.php"); // Redirect to avoid form resubmission
exit();
?>