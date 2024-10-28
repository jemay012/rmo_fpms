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
<html>
	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>FPMS</title>
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
		<!-- Site favicon -->
		<link
			rel="apple-touch-icon"
			sizes="180x180"
			href="/rmo_fpms/vendors/images/apple-touch-icon.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="32x32"
			href="/rmo_fpms/vendors/images/favicon-32x32.png"
		/>
		<link
			rel="icon"
			type="image/png"
			sizes="16x16"
			href="/rmo_fpms/vendors/images/favicon-16x16.png"
		/>

		<!-- Mobile Specific Metas -->
		<meta
			name="viewport"
			content="width=device-width, initial-scale=1, maximum-scale=1"
		/>

		<!-- Google Font -->
		<link
			href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap"
			rel="stylesheet"
		/>
		<!-- CSS -->
		<link rel="stylesheet" type="text/css" href="/rmo_fpms/vendors/styles/core.css" />
		<link
			rel="stylesheet"
			type="text/css"
			href="/rmo_fpms/vendors/styles/icon-font.min.css"
		/>
		<link
			rel="stylesheet"
			type="text/css"
			href="/rmo_fpms/src/plugins/datatables/css/dataTables.bootstrap4.min.css"
		/>
		<link
			rel="stylesheet"
			type="text/css"
			href="/rmo_fpms/src/plugins/datatables/css/responsive.bootstrap4.min.css"
		/>
		<link rel="stylesheet" type="text/css" href="/rmo_fpms/vendors/styles/style.css" />

		<!-- Global site tag (gtag.js) - Google Analytics -->
		<script
			async
			src="https://www.googletagmanager.com/gtag/js?id=G-GBZ3SGGX85"
		></script>
		<script
			async
			src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-2973766580778258"
			crossorigin="anonymous"
		></script>

	</head>
	<body>
		<div class="pre-loader">
			<div class="pre-loader-box">
				<div class="loader-logo">
					<img src="/rmo_fpms/vendors/images/bfms-logo.svg" alt="" />
				</div>
				<div class="loader-progress" id="progress_div">
					<div class="bar" id="bar1"></div>
				</div>
				<div class="percent" id="percent1">0%</div>
				<div class="loading-text">Loading...</div>
			</div>
		</div>

 		<!-- header -->
		 <?php 
    $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/rmo_fpms/'; 
    $basePath = $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/';
    include $basePath . 'includes/header.php';
		?>
		<!-- end header -->

		<?php require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/includes/sidebar_u.php"; ?>
		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
							<!--  Datatable start -->
							<div class="card-box mb-30 p-3">
								<div class="row">
									<div class="pd-20 col-6">
										<h4 class="text-black h4">Consulting and Advisory Roles</h4>
										
									</div>
									<div class="pd-20 col-6 d-flex justify-content-end">
										<!-- Button trigger modal -->
										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal">
										Add
										</button>
									</div>
								</div>

								<div class="pb-20">
									<table
										class="data-table table stripe hover nowrap  "
									>
								
										<thead>
										<tr>
												<th class="table-plus datatable-nosort">Name of Institution/Industry/Partner 1
												</th>
												<th class="no-sort">Action</th>		
											</tr>
										</thead>
										<tbody>
										<?php 
											require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
											try {

											$stmt = $conn->prepare("SELECT * FROM faculty_professionalactivities_advisoryroles WHERE faculty_uid = :faculty_uid");
											$stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
											$stmt->execute();
											$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

											if ($results) {

											foreach ($results as $row) {
												echo '
												<tr>
													<td>'.htmlspecialchars($row["nameofpartner"], ENT_QUOTES, 'UTF-8').'</td>
													<td>
													
														<div class="table-actions">
															<!-- Edit Button -->
															<a data-toggle="modal" data-target="#editModal" href="#" 
															   data-id="'.htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8').'" 
															   data-nameofpartner="'.htmlspecialchars($row["nameofpartner"], ENT_QUOTES, 'UTF-8').'" 
															   class="edit-btn2">
															   <i class="icon-copy dw dw-edit2"></i>
															</a>
															<a href="#" data-id="'.$row['id'].'" class="delete-btn" data-color="#e95959">
																<i class="icon-copy dw dw-delete-3"></i>
															</a>
														</div>
													</td>
												</tr>';
											}
											} else {
											// No results found for the current faculty_uid
			
											}
											} catch (PDOException $e) {
											// Display error message if something goes wrong
											echo "Error: " . $e->getMessage();
											}
											?>		
									
										</tbody>
									</table>


								</div>
							</div>
														<!--  Datatable start -->
														<div class="card-box mb-30 p-3">
								<div class="row">
									<div class="pd-20 col-6">
										<h4 class="text-black h4">Journal Publication Roles</h4>
										
									</div>
									<div class="pd-20 col-6 d-flex justify-content-end">
										<!-- Button trigger modal -->
										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#addModal2">
										Add
										</button>
									</div>
								</div>
	
					


								<div class="pb-20">
									<table
										class="data-table table stripe hover   ">
								
										<thead>
										<tr>
												<th class="table-plus datatable-nosort">Name of Journal Publication </th>
												<th>Type of Journal Publication</th>
												<th>Role</th>
												<th class="no-sort">Action</th>		
											</tr>
										</thead>
										<tbody>
										<?php 
										
											try {

											$stmt = $conn->prepare("SELECT * FROM faculty_professionalactivities_publicationroles WHERE faculty_uid = :faculty_uid");
											$stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
											$stmt->execute();
											$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

											if ($results) {
											// Loop through and display each row in the table
											foreach ($results as $row) {
												echo '
												<tr>
													<td>'.htmlspecialchars($row["journalPublications_title"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["journalPublications_type"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["journalPublications_role"], ENT_QUOTES, 'UTF-8').'</td>
													<td>
													
														<div class="table-actions">
															<!-- Edit Button -->
															<a data-toggle="modal" data-target="#editModal2" href="#" 
															   data-id="'.htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8').'" 
															   data-journalPublications_title="'.htmlspecialchars($row["journalPublications_title"], ENT_QUOTES, 'UTF-8').'" 
															   data-journalPublications_type="'.htmlspecialchars($row['journalPublications_type'], ENT_QUOTES, 'UTF-8').'"
															   data-journalPublications_role="'.htmlspecialchars($row["journalPublications_role"], ENT_QUOTES, 'UTF-8').'"
															   class="edit-btn">
															   <i class="icon-copy dw dw-edit2"></i>
															</a>
															<a href="#" data-id="'.$row['id'].'" class="delete-btn2" data-color="#e95959">
																<i class="icon-copy dw dw-delete-3"></i>
															</a>
														</div>
													</td>
												</tr>';
											}
											} else {
											// No results found for the current faculty_uid
			
											}
											} catch (PDOException $e) {
											// Display error message if something goes wrong
											echo "Error: " . $e->getMessage();
											}
											?>		
								
										</tbody>
									</table>


								</div>
							</div>
							<!-- Export Datatable End -->
			
			
			
				</div>
				<div class="footer-wrap pd-20 mb-20 card-box">
Faculty Profile Management System 2024
				</div>
			</div>
			<style>
        .form-container {
            max-width: 800px;
            margin: 0 auto;
            padding: 20px;
        }
        .division-label {
            font-weight: bold;
            margin-top: 10px;
            margin-bottom: 5px;
        }
        .subcategory {
            margin-left: 20px;
        }
    </style>
	<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Consulting and Advisory Roles </h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
      </div>
      <div class="modal-body">
        <!-- Form starts here -->
		<form id="addForm" action="process/professional_activities/toAdd.php?process=1" method="POST">
          <div class="mb-3">
            <label for="input1" class="form-label">Name of Institution/Industry/Partner</label>
            <input type="text" class="form-control" id="input1" name="input1" placeholder="...." required>
          </div>

        </form>
        <!-- Form ends here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="addForm">Submit</button>
      </div>
    </div>
  </div>
</div>
<!-- end modal -->

<!-- Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" role="dialog" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="editModalLabel">Edit Advisory Role</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form action="process/professional_activities/updateAdvisory.php" method="POST">
                    <input type="hidden" name="hiddenId" id="hiddenId">
                    <div class="form-group">
                        <label for="editNameOfPartner">Name of Partner</label>
                        <input type="text" class="form-control" name="editNameOfPartner" id="editNameOfPartner" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Update</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- delete modal-->

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this record?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>
<!-- end modal -->









<div class="modal fade" id="addModal2" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Journal </h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
      </div>
      <div class="modal-body">
        <!-- Form starts here -->
		<form id="addForm2" action="process/professional_activities/toAdd.php?process=2" method="POST">
                 <!-- Name of Journal Publication -->
        <div class="form-group">
            <label for="journalName">Name of Journal Publication</label>
            <input type="text" class="form-control" id="journalName" name="journalName" required>
        </div>

        <!-- Type of Journal Publication (Radio buttons) -->
        <div class="form-group">
            <label>Type of Journal Publication</label>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="journalType" id="local" value="Local/Regional" required>
                <label class="form-check-label" for="local">
                    Local/Regional
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="journalType" id="national" value="National" required>
                <label class="form-check-label" for="national">
                    National
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="radio" name="journalType" id="international" value="International" required>
                <label class="form-check-label" for="international">
                    International
                </label>
            </div>
        </div>

        <!-- Role (Checkboxes) -->
        <div class="form-group">
            <label>Role</label>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="editorInChief" value="Editor-in-Chief">
                <label class="form-check-label" for="editorInChief">
                    Editor-in-Chief
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="editorialBoardMember" value="Editorial Board Member">
                <label class="form-check-label" for="editorialBoardMember">
                    Editorial Board Member
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="associateEditor" value="Associate Editor">
                <label class="form-check-label" for="associateEditor">
                    Associate Editor
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="managingEditor" value="Managing Editor">
                <label class="form-check-label" for="managingEditor">
                    Managing Editor
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="editor" value="Editor">
                <label class="form-check-label" for="editor">
                    Editor
                </label>
            </div>
            <div class="form-check">
                <input class="form-check-input" type="checkbox" name="roles[]" id="reviewer" value="Reviewer">
                <label class="form-check-label" for="reviewer">
                    Reviewer
                </label>
            </div>
        </div>

        <!-- Submit Button 
        <button type="submit" class="btn btn-primary"  form="addForm">Submit</button>-->
     
        <!-- Form ends here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="addForm2">Submit</button>
        </form>
      </div>
    </div>
  </div>
</div>
<!-- end modal -->

<!-- Edit Modal -->
<div class="modal fade" id="editModal2" tabindex="-1" role="dialog" aria-labelledby="editModalLabel2" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="editModalLabel2">Edit Journal Publication</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <form id="editForm" method="POST" action="process/professional_activities/update.php">
        <div class="modal-body">
          <input type="hidden" name="id" id="edit-id">

          <div class="form-group">
            <label for="edit-journalPublications_title">Journal Publication Title</label>
            <input type="text" class="form-control" id="edit-journalPublications_title" name="journalPublications_title" required>
          </div>

          <div class="form-group">
            <label for="edit-journalPublications_type">Journal Publication Type</label>
            <select class="form-control" id="edit-journalPublications_type" name="journalPublications_type" required>
              <option value="Local/Regional">Local/Regional</option>
              <option value="National">National</option>
              <option value="International">International</option>
            </select>
          </div>

          <!-- Role (Checkboxes) -->
          <div class="form-group">
            <label>Role</label>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="editorInChief" value="Editor-in-Chief">
              <label class="form-check-label" for="editorInChief">Editor-in-Chief</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="editorialBoardMember" value="Editorial Board Member">
              <label class="form-check-label" for="editorialBoardMember">Editorial Board Member</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="associateEditor" value="Associate Editor">
              <label class="form-check-label" for="associateEditor">Associate Editor</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="managingEditor" value="Managing Editor">
              <label class="form-check-label" for="managingEditor">Managing Editor</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="editor" value="Editor">
              <label class="form-check-label" for="editor">Editor</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" name="roles[]" id="reviewer" value="Reviewer">
              <label class="form-check-label" for="reviewer">Reviewer</label>
            </div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
          <button type="submit" class="btn btn-primary" form="editForm">Save changes</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- delete modal-->

<!-- Confirmation Modal -->
<div class="modal fade" id="confirmDeleteModal" tabindex="-1" aria-labelledby="confirmDeleteModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmDeleteModalLabel">Confirm Delete</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete this record?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
        <a href="#" id="confirmDeleteBtn" class="btn btn-danger">Delete</a>
      </div>
    </div>
  </div>
</div>
<!-- end modal -->




    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

		</div>


		<!-- js -->
		<script src="/rmo_fpms/vendors/scripts/core.js"></script>
		<script src="/rmo_fpms/vendors/scripts/script.min.js"></script>
		<script src="/rmo_fpms/vendors/scripts/process.js"></script>
		<script src="/rmo_fpms/vendors/scripts/layout-settings.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
		<!-- buttons for Export datatable -->
		<script src="/rmo_fpms/src/plugins/datatables/js/dataTables.buttons.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/buttons.bootstrap4.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/buttons.print.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/buttons.html5.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/buttons.flash.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/pdfmake.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/vfs_fonts.js"></script>
		<!-- Datatable Setting js -->
		<script src="/rmo_fpms/vendors/scripts/datatable-setting.js"></script>
		<!-- Google Tag Manager (noscript) -->
		<noscript
			><iframe
				src="https://www.googletagmanager.com/ns.html?id=GTM-NXZMQSS"
				height="0"
				width="0"
				style="display: none; visibility: hidden"
			></iframe
		></noscript>
		<!-- End Google Tag Manager (noscript) -->
	</body>
</html>

<script>
$(document).on('click', '.edit-btn', function () {
    var id = $(this).data('id');
    var title = $(this).data('journalpublications_title');
    var type = $(this).data('journalpublications_type');
    var roles = $(this).data('journalpublications_role').split(", ");

    // Populate the modal fields
    $('#edit-id').val(id);
    $('#edit-journalPublications_title').val(title);
    $('#edit-journalPublications_type').val(type);

    // Uncheck all checkboxes first
    $('#editModal2 input[type="checkbox"]').prop('checked', false);

    // Loop through roles and check the corresponding checkboxes
    roles.forEach(function(role) {
        $('#editModal2 input[type="checkbox"][value="' + role + '"]').prop('checked', true);
    });
});

  
    $(document).on('click', '.edit-btn2', function() {
        var id = $(this).data('id');
        var nameofpartner = $(this).data('nameofpartner');

        $('#hiddenId').val(id); 
        $('#editNameOfPartner').val(nameofpartner);

        // Show the modal
        $('#editModal').modal('show');
    });



$(document).ready(function() {
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/professional_activities/delete.php?id=' + id +"&process=1";
        $('#confirmDeleteModal').modal('show');
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});

$(document).ready(function() {
    $('.delete-btn2').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/professional_activities/delete.php?id=' + id+"&process=2";
        $('#confirmDeleteModal').modal('show');
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});





</script>
