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
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    body {
      background-color: #f4f7fa;
    }
    .card {
      margin-bottom: 20px;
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
  <button type="button" class="btn btn-primary mb-4" data-bs-toggle="modal" data-bs-target="#courseModal">
    Add License/Certification
  </button>

  <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="courseModalLabel">Add License/Certification</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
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
              <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary">Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>

  <!-- <h6 class="mt-2">Doctorate Degree</h6> -->

  <div class="row">
    <?php
    require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
    $sql = "SELECT * FROM faculty_licenseCertification WHERE faculty_uid = :faculty_uid";
    $stmt = $conn->prepare($sql);
    $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
    $stmt->execute();
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    if (count($results) > 0) {
      echo '<table class="table table-striped">';
      echo '<thead>
              <tr>
                <th>Title</th>
                <th>Type</th>
                <th>Actions</th>
              </tr>
            </thead>';
      echo '<tbody>';
      foreach ($results as $row) {
          echo '<tr>
                  <td>' . htmlspecialchars($row['certificationLicense']) . '</td>
                  <td>' . htmlspecialchars($row['type']) . '</td>
                  <td>
                    <a href="modal/licenseCertifications/edit_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-warning btn-sm">Edit</a>
                    <a href="modal/licenseCertifications/delete_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-danger btn-sm");">Delete</a>
                  </td>
                </tr>';
      }
      echo '</tbody></table>';
  } else {
      echo '<div class="col-6 alert alert-info" style="display: inline-block; max-width: 300px; margin: 0; padding: 10px;">No courses available.</div>';
  }
    ?>
  </div>
  <div class="alert alert-info mt-4 p-1" role="alert">
    Note: Close this window to refresh the page and take effect.
  </div>
      <div class="modal-footer">
      <button type="submit" class="btn btn-primary" id="closeButton">Done</button>
<script>
    document.getElementById('closeButton').addEventListener('click', function() {
        window.close(); // Attempt to close the current window
    });
</script>
            </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>