<!-- Button to trigger the modal -->
<button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#postGraduateModal">
  Add Post-Graduate Studies
</button>

<!-- Modal -->
<div class="modal fade" id="postGraduateModal" tabindex="-1" aria-labelledby="postGraduateModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="postGraduateModalLabel">Enter Post-Graduate Studies</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <form id="postGraduateForm">
          <div id="postGraduateFields">
            <div class="mb-3">
              <label for="degree1" class="form-label">Degree</label>
              <input type="text" class="form-control" id="degree1" name="degree1" placeholder="e.g., Bachelor of Science (B.S.) in Biology">
            </div>
            <div class="mb-3">
              <label for="institution1" class="form-label">Institution</label>
              <input type="text" class="form-control" id="institution1" name="institution1" placeholder="e.g., Bulacan State University">
            </div>
            <div class="mb-3">
              <label for="concentration1" class="form-label">Concentration</label>
              <input type="text" class="form-control" id="concentration1" name="concentration1" placeholder="e.g., Molecular Genetics-Cell Concentration">
            </div>
          </div>
          <button type="button" class="btn btn-secondary" id="addMore">Add Another Study</button>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" id="savePostGraduate">Save</button>
      </div>
    </div>
  </div>
</div>



<!-- Custom Script to Add More Fields -->
<script>
  let fieldCount = 1;

  document.getElementById('addMore').addEventListener('click', function() {
    fieldCount++;

    const newField = `
      <div class="mb-3">
        <label for="degree${fieldCount}" class="form-label">Degree</label>
        <input type="text" class="form-control" id="degree${fieldCount}" name="degree${fieldCount}" placeholder="e.g., Bachelor of Science (B.S.) in Biology">
      </div>
      <div class="mb-3">
        <label for="institution${fieldCount}" class="form-label">Institution</label>
        <input type="text" class="form-control" id="institution${fieldCount}" name="institution${fieldCount}" placeholder="e.g., Bulacan State University">
      </div>
      <div class="mb-3">
        <label for="concentration${fieldCount}" class="form-label">Concentration</label>
        <input type="text" class="form-control" id="concentration${fieldCount}" name="concentration${fieldCount}" placeholder="e.g., Molecular Genetics-Cell Concentration">
      </div>`;

    document.getElementById('postGraduateFields').insertAdjacentHTML('beforeend', newField);
  });

  document.getElementById('savePostGraduate').addEventListener('click', function() {
    const form = document.getElementById('postGraduateForm');
    const formData = new FormData(form);

    formData.forEach((value, key) => {
      console.log(key, value);
    });

    // Additional code to handle form submission goes here (AJAX or form action)
  });
</script>