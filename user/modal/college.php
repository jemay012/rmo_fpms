<!-- Modal -->
<div class="modal fade" id="collegeModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit College</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="process/toUpdate_college.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
        <label for="editCollege" class="form-label">College:</label>
        <input type="text" class="form-control" id="editCollege" name="editCollege" 
               value='<?php echo htmlspecialchars($_SESSION['faculty_college'], ENT_QUOTES); ?>' 
               required placeholder="Enter College" list="collegeSuggestions">
        <datalist id="collegeSuggestions">
            <option value="College of Sample and Sample">
            <option value="College of Sample and Sample2">
            <option value="College of Sample and Sample3">
            <option value="College of Sample and Sample4">
            <option value="College of Sample and Sample5">
            <option value="College of Sample and Sample6">
            <option value="College of Sample and Sample7">
            <!-- Add more suggestions as needed -->
        </datalist>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
<!-- end modal -->
