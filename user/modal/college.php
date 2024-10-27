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
            <option value="College of Architecture and Fine Arts (CAFA)">
            <option value="College of Arts and Letters (CAL)">
            <option value="College of Business Education and Accountancy (CBEA)">
            <option value="College of Criminal Justice Education (CCJE)">
            <option value="College of Hospitality and Tourism Management (CHTM)">
            <option value="College of Information and Communications Technology (CICT)">
            <option value="College of Industrial Technology (CIT)">
            <option value="College of Law (CLaw)">
            <option value="College of Nursing (CN)">
            <option value="College of Science (CS)">
            <option value="College of Sports, Exercise and Recreation (CSER)">
            <option value="College of Social Sciences and Philosophy (CSSP)">
            <option value="Graduate School (GS)">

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
