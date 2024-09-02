<?php
// Database connection credentials
session_start();

require $_SERVER['DOCUMENT_ROOT'].'/RMO_FPMS/database/connection.php';

/* Define the divisions and their subcategories
$divisions = [
    "Division I" => ["Culture", "Heritage", "Architecture", "Arts", "Design", "Tourism"],
    "Division II" => ["Pure Science", "Applied Science", "Environment", "Agriculture"],
    "Division III" => ["Education", "Language", "Social Science", "Humanities"],
    "Division IV" => ["Health Science", "Wellness"],
    "Division V" => ["Business", "Public Governance"],
    "Division VI" => ["Artificial Intelligence", "Digital Technology", "Innovation"],
    "Division VII" => ["Engineering", "Industrial Technology"],
];

*/

// Fetch divisions and subcategories from the database
$query = $conn->query("SELECT division, subcategories FROM category_research_division ORDER BY division, subcategories");
$results = $query->fetchAll(PDO::FETCH_ASSOC);

// Initialize the array to hold divisions and their subcategories
$divisions = [];

// Populate the array with data from the database
foreach ($results as $row) {
    $division = $row['division'];
    $subcategory = $row['subcategories'];

    // If the division key doesn't exist, create it
    if (!isset($divisions[$division])) {
        $divisions[$division] = [];
    }

    // Add the subcategory to the division
    $divisions[$division][] = $subcategory;
}

// Get faculty UID (for demonstration, hardcoded here; you may want to get this from session or input)
$faculty_uid = $_SESSION['faculty_uid']; // Replace with actual UID retrieval

// Retrieve existing selections from the database
$existing_subcategories = [];
$sql = "SELECT division, sub_category FROM faculty_research_division WHERE faculty_uid = :faculty_uid";
$stmt = $conn->prepare($sql);
$stmt->bindValue(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
$stmt->execute();
$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

foreach ($results as $row) {
    $division = $row['division'];
    $subcategory = $row['sub_category'];
    if (!isset($existing_subcategories[$division])) {
        $existing_subcategories[$division] = [];
    }
    $existing_subcategories[$division][] = $subcategory;
}

// Close the connection
$conn = null;
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Form</title>
    <style>
        body { font-family: Arial, sans-serif; }
        .division { margin-bottom: 20px; }
        .division h2 { margin: 0; }
        .subcategory-list { list-style-type: none; padding-left: 0; }
    </style>
</head>
<body>
    <?php echo $_SESSION['faculty_uid']; ?>
    <h1>Update Your Selections</h1>
    <form action="toUpdate_form.php" method="post">
        <?php foreach ($divisions as $division => $subcategories): ?>
            <div class="form-group">
                <label class="division-label"><?= $division ?></label>
                <?php foreach ($subcategories as $subcategory): ?>
                    <div class="form-check subcategory">
                        <input class="form-check-input" type="checkbox" name="subcategories[]" value="<?= htmlspecialchars($subcategory) ?>" id="<?= htmlspecialchars($subcategory) ?>"
                            <?php
                            // Check if this subcategory is already selected
                            if (isset($existing_subcategories[$division]) && in_array($subcategory, $existing_subcategories[$division])) {
                                echo 'checked';
                            }
                            ?>
                        >
                        <label class="form-check-label" for="<?= htmlspecialchars($subcategory) ?>">
                            <?= htmlspecialchars($subcategory) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
</body>
</html>