 <style>
.modal-custom{
}

</style>
 
 <!-- Modal -->
    <div class="modal fade" id="test3modal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">asdasdas
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>


                <div class="container mt-5">
  <!-- Button to trigger modal for adding a new course -->
  <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#courseModal">
    Add New Course
  </button>
  

  <!-- Modal for Adding New Course -->
  <div class="modal fade" id="courseModal" tabindex="-1" aria-labelledby="courseModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-custom">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title" id="courseModalLabel">Add New Course and University</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <!-- Form for adding new course and university -->
          <form action="modal/other_studies/add_course.php" method="POST">
            <div class="mb-3">
              <label for="courseTitle" class="form-label">Course Title</label>
              <input type="text" class="form-control" id="courseTitle" name="course_title" required>
            </div>
            <div class="mb-3">
              <label for="universityName" class="form-label">University Name</label>
              <input type="text" class="form-control" id="universityName" name="university_name" required>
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

  <!-- Table to display data from the database -->
  <h6 class="mt-4">Existing Courses and Universities</h6>
  <table class="table table-bordered">
    <thead>
      <tr>
        <th>Faculty ID</th>
        <th>Course Title</th>
        <th>University Name</th>
        <th>Action</th>
      </tr>
    </thead>
    <tbody>
      <?php
      
      // PHP to fetch data from the database
      require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php"; // Your database connection
      $sql = "SELECT * FROM faculty_academicBackground_otherStudies";
      $stmt = $conn->prepare($sql); // Prepare the SQL statement
      $stmt->execute(); // Execute the statement
      
      // Fetch the results
      $results = $stmt->fetchAll(PDO::FETCH_ASSOC); // Fetch all results as an associative array
      	


      if (count($results) > 0) {
          foreach ($results as $row) {
              echo "<tr>
                      <td>{$row['faculty_uid']}</td>
                      <td>{$row['title_of_degree_course']}</td>
                      <td>{$row['university_name']}</td>
                      <td>
                          <a href='modal/other_studies/edit_course.php?id={$row['faculty_uid']}&osid={$row['other_studies_id']}' class='btn btn-sm btn-warning'>Edit</a>
                          <a href='modal/other_studies/delete_course.php?id={$row['faculty_uid']}&osid={$row['other_studies_id']}' class='btn btn-sm btn-danger' onclick=\"return confirm('Are you sure you want to delete this course?');\">Delete</a>
                      </td>
                    </tr>";
          }
      } else {
          echo "<tr><td colspan='4'>No courses available</td></tr>";
      }
      ?>
    </tbody>
  </table>
  <div style="background-color: #f9f9f9; border: 1px solid #ccc; padding: 5px; font-size: 12px; margin-top: 5px; display: inline-block;">
    Note: Close this window and refresh the page to take effect.
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
            </div>
        </div>
    </div>
<!-- end modal -->