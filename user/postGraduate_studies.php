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
  <!-- Bootstrap 4 CSS -->
  <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet">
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
  </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-light bg-light">
  <div class="container">
    <a class="navbar-brand" href="#"><i class="fas fa-book"></i> Academic Background / Post-Graduate Studies</a>
  </div>
</nav>

<div class="container mt-3">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5><i class="fas fa-graduation-cap"></i> Post-Graduate Studies</h5>
      <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#courseModal">
        <i class="fas fa-plus"></i> Add Post-Graduate Studies
      </button>
    </div>
    <div class="card-body">
      <h6>Other Post-Graduate Studies</h6>
      <?php
      require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
      $sql = "SELECT * FROM faculty_academicbackground_otherstudies WHERE faculty_uid = :faculty_uid";
      $stmt = $conn->prepare($sql);
      $stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
      $stmt->execute();
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

      if (count($results) > 0) {
        echo '<table class="table table-striped">';
        echo '<thead>
                <tr>
                  <th>Course Title</th>
                  <th>University Name</th>
                  <th>Actions</th>
                </tr>
              </thead>';
        echo '<tbody>';
        foreach ($results as $row) {
            echo '<tr>
                    <td>' . htmlspecialchars($row['title_of_degree_course']) . '</td>
                    <td>' . htmlspecialchars($row['university_name']) . '</td>
                    <td>
                      <a href="modal/other_studies/edit_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['other_studies_id']) . '" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> Edit</a>
                      <a href="modal/other_studies/delete_course.php?id=' . htmlspecialchars($row['faculty_uid']) . '&osid=' . htmlspecialchars($row['other_studies_id']) . '" class="btn btn-danger btn-sm"><i class="fas fa-trash-alt"></i> Delete</a>
                    </td>
                  </tr>';
        }
        echo '</tbody></table>';
      } else {
          echo '<div class="alert alert-info">No courses available.</div>';
      }
      ?>
    </div>
    <div class="card-footer text-center">
      <small>Note: Close this window to refresh the page and take effect.</small>
    </div>
  </div>

  <!-- Modal Structure -->
  <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="courseModalLabel"><i class="fas fa-plus-circle"></i> Add New Course and University</h5>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <form action="modal/other_studies/add_course.php" method="POST">
            <div class="form-group">
              <label for="courseTitle">Course Title</label>
              <input type="text" class="form-control" id="courseTitle" name="course_title" required placeholder="Enter course title">
            </div>
            <div class="form-group">
              <label for="universityName">University Name</label>
              <input type="text" class="form-control" id="universityName" name="university_name" required placeholder="Enter university name">
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Save</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Bootstrap 4 and jQuery JS -->
<script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.1/dist/umd/popper.min.js"></script>
<script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>

</body>
</html>
