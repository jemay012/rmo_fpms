    <!-- Modal -->
    <div class="modal fade" id="exampleModal2" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Research Specialization/Subject Area
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

         
				<form action="process/toUpdate_specialization.php" method="post">
				<input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
        <?php foreach ($divisions as $division => $subcategories): ?>
            <div class="form-group">
                <label class="division-label"><?= $division ?></label>
                <?php foreach ($subcategories as $subcategory): ?>
                    <div class="form-check subcategory">
                        <input class="form-check-input" type="checkbox" name="subcategories[]" value="<?= htmlspecialchars($subcategory) ?>" id="<?= htmlspecialchars($subcategory) ?>"
                            <?php
                            // Check if this subcategory is already selected
                            if (isset($existing_subcategories[$division]) && in_array($subcategory, $existing_subcategories[$division])) {
                                echo 'checked';
                            }
                            ?>
                        >
                        <label class="form-check-label" for="<?= htmlspecialchars($subcategory) ?>">
                            <?= htmlspecialchars($subcategory) ?>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>

        <button type="submit" class="btn btn-primary">Update</button>
    </form>
            </div>
        </div>
    </div>
<!-- end modal -->