<?php
session_start();
if (!isset($_SESSION['faculty_uid'])) {
    header("Location: /rmo_fpms/login/");
    exit; 
}

if (isset($_SESSION['admin'])) {
    header("Location: /rmo_fpms/admin_dashboard/");
    exit; 
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Management</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <style>
        body {
            background-color: #f4f7fa;
        }
        .modal-footer {
            justify-content: space-between;
        }
        .toast {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 1050;
        }
    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
    <div class="container">
        <a class="navbar-brand" href="#">Academic Background / License/Certification</a>
    </div>
</nav>

<div class="container mt-1">
    <button type="button" class="btn btn-primary mb-4" data-toggle="modal" data-target="#courseModal">
        <i class="fas fa-plus"></i> Add License/Certification
    </button>

    <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="courseModalLabel"><i class="fas fa-plus-circle"></i> Add License/Certification</h5>
                    <button type="button" class="btn-close" data-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form action="modal/licenseCertifications/add_course.php" method="POST">
                        <div class="mb-3">
                            <label for="courseTitle" class="form-label">Title</label>
                            <input type="text" class="form-control" id="courseTitle" name="title" required placeholder="Enter course title">
                        </div>
                        <div class="mb-3">
                            <label for="certificationType" class="form-label">Type</label>
                            <select class="form-select" id="certificationType" name="type" required>
                                <option value="" disabled selected>Select type</option>
                                <option value="Certification">Certification</option>
                                <option value="License">License</option>
                            </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Licenses/Certifications</h5>
            <div class="row">
                <?php
                require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
                $sql = "SELECT * FROM faculty_licensecertification WHERE faculty_uid = :faculty_uid";
                $stmt = $conn->prepare($sql);
                $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
                $stmt->execute();
                $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

                if (count($results) > 0) {
                    foreach ($results as $row) {
                        echo '<div class="col-md-4 mb-3">
                                <div class="border rounded p-3">
                                    <h6 class="card-subtitle mb-2 text-muted">' . htmlspecialchars($row['certificationLicense']) . '</h6>
                                    <p class="card-text">Type: ' . htmlspecialchars($row['type']) . '</p>
                                    <a href="modal/licenseCertifications/edit_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <a href="modal/licenseCertifications/delete_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-danger btn-sm">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                </div>
                            </div>';
                    }
                } else {
                    echo '<div class="col-12 alert alert-info" style="margin: 0; padding: 10px;">No courses available.</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <div class="alert alert-info mt-4 p-1" role="alert">
        Note: Close this window to refresh the page and take effect.
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="closeButton">Done</button>
    </div>
</div>

<script>
    document.getElementById('closeButton').addEventListener('click', function() {
        window.close(); // Attempt to close the current window
    });
</script>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
