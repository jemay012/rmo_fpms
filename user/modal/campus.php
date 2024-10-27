<!-- Modal -->
<div class="modal fade" id="campusModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Campus</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="process/toUpdate_campus.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="editCampus" class="form-label">Campus</label>
                        <input type="text" class="form-control" id="editCampus" name="editCampus" value='<?php echo $_SESSION['faculty_campus'] ?>'required placeholder="Enter Campus" list="campusSuggestions">
                        <datalist id="campusSuggestions">
                        <option value="Main Campus">
                        <option value="Bustos Campus">
                            <option value="Meneses Campus">
                            <option value="Sarmiento Campus">
                            <option value="Hagonoy Campus">
                            <option value="San Rafael Campus">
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
