    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content p-4">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">BulSU Research Division
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>

         
				<form action="toUpdate_form.php" method="post">
				<input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
        <?php foreach ($divisions2 as $division2 => $subcategories2): ?>
            <div class="form-group">
                <label class="division-label"><?= $division2 ?></label>
                <?php foreach ($subcategories2 as $subcategory2): ?>
                    <div class="form-check subcategory">
                        <input class="form-check-input" type="checkbox" name="subcategories[]" value="<?= htmlspecialchars($subcategory2) ?>" id="<?= htmlspecialchars($subcategory2) ?>"
                            <?php
                            // Check if this subcategory is already selected
                            if (isset($existing_subcategories2[$division2]) && in_array($subcategory2, $existing_subcategories2[$division2])) {
                                echo 'checked';
                            }
                            ?>
                        >
                        <label class="form-check-label" for="<?= htmlspecialchars($subcategory2) ?>">
                            <?= htmlspecialchars($subcategory2) ?>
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