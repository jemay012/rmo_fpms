<!-- Modal -->
<div class="modal fade" id="academicModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content p-4">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">BulSU Research Division</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form action="process/toUpdate_academicRank.php" method="post">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="academicRank" class="form-label">Academic Rank</label>
                        <input type="text" class="form-control" id="academicRank" name="academic_rank" value='<?php echo $_SESSION['faculty_academic_rank'] ?>'required placeholder="Enter your academic rank">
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
