<?php
require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

$id = htmlspecialchars(filter_input(INPUT_GET, 'id', FILTER_DEFAULT), ENT_QUOTES, 'UTF-8');
$osid = filter_input(INPUT_GET, 'osid', FILTER_VALIDATE_INT);

$sql = "SELECT * FROM faculty_licenseCertification WHERE faculty_uid = :id AND id = :osid";
$stmt = $conn->prepare($sql);
$stmt->bindParam(':id', $id, PDO::PARAM_INT);
$stmt->bindParam(':osid', $osid, PDO::PARAM_INT);
$stmt->execute();

$row = $stmt->fetch(PDO::FETCH_ASSOC); // Fetch the single row data
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Course</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container mt-5">
    <div class="card">
        <div class="card-body">
            <h3 class="card-title">Edit Course</h3>
            <form action="update_course.php" method="POST">
                <input type="hidden" name="faculty_id" value="<?php echo $row['faculty_uid']; ?>">
                <input type="hidden" name="osid" value="<?php echo $row['id']; ?>">
                <div class="mb-3">
                    <label for="courseTitle" class="form-label">Title</label>
                    <input type="text" class="form-control" id="courseTitle" name="title" value="<?php echo htmlspecialchars($row['certificationLicense'], ENT_QUOTES, 'UTF-8'); ?>" required>
                </div>
                <div class="mb-3">
                    <label for="certificationType" class="form-label">Type</label>
                    <select class="form-select" id="certificationType" name="type" required>
                        <option <?php if ($row['type'] === 'Certification') { echo 'selected'; } ?> value="Certification">Certification</option>
                        <option <?php if ($row['type'] === 'License') { echo 'selected'; } ?> value="License">License</option>
                    </select>
                </div>
                <div class="d-flex justify-content-between">
                    <button type="button" class="btn btn-secondary" onclick="history.back()">Cancel</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
