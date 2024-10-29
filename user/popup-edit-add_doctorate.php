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
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">Academic Background / Doctorate Degree</a>
  </div>
</nav>

<div class="container mt-4">
  <div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="fw-bold mb-0">Doctorate Degree Records</h5>
      <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">
        <i class="bi bi-plus-lg"></i> Add Doctorate Degree
      </button>
    </div>

    <div class="card-body">
      <!-- Modal -->
      <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg">
          <div class="modal-content">
            <div class="modal-header">
              <h5 class="modal-title" id="courseModalLabel">Add Doctorate Degree and University</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
              <form action="modal/doctorate/add_course.php" method="POST">
                <div class="mb-3">
                  <label for="courseTitle" class="form-label">Course Title</label>
                  <input type="text" class="form-control" id="courseTitle" name="course_title" required placeholder="Enter course title">
                </div>
                <div class="mb-3">
                  <label for="universityName" class="form-label">University Name</label>
                  <input type="text" class="form-control" id="universityName" name="university_name" required placeholder="Enter university name">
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

      <!-- Degree Table -->
      <?php
      require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
      $sql = "SELECT * FROM faculty_academicbackground_doctorate WHERE faculty_uid = :faculty_uid";
      $stmt = $conn->prepare($sql);
      $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
      $stmt->execute();
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      if (count($results) > 0) {
          echo '<div class="table-responsive">';
          echo '<table class="table table-hover align-middle">';
          echo '<thead class="table-light">
                  <tr>
                    <th>Course Title</th>
                    <th>University Name</th>
                    <th class="text-center">Actions</th>
                  </tr>
                </thead>';
          echo '<tbody>';
          foreach ($results as $row) {
              echo '<tr>
                      <td>' . htmlspecialchars($row['title_of_degree_course']) . '</td>
                      <td>' . htmlspecialchars($row['university_name']) . '</td>
                      <td class="text-center">
                        <a href="modal/doctorate/edit_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-warning btn-sm"><i class="bi bi-pencil-square"></i> Edit</a>
                        <a href="modal/doctorate/delete_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['id']) . '" class="btn btn-danger btn-sm"><i class="bi bi-trash"></i> Delete</a>
                      </td>
                    </tr>';
          }
          echo '</tbody></table>';
          echo '</div>';
      } else {
          echo '<div class="alert alert-info text-center mb-0">No doctorate degree records available.</div>';
      }
      ?>
    </div>

    <div class="card-footer text-center">
      <small>Note: Close this window to refresh the page and take effect.</small>
    </div>
  </div>
</div>

<script>
  document.getElementById('closeButton').addEventListener('click', function() {
      window.close(); // Attempt to close the current window
  });
</script>

<!-- Bootstrap Icons -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-icons/1.5.0/font/bootstrap-icons.min.css" rel="stylesheet">


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

<?php $conn = null; ?>