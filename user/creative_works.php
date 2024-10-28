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
										<h4 class="text-black h4">Creative Works</h4>
										
									</div>
									<div class="pd-20 col-6 d-flex justify-content-end">
										<!-- Button trigger modal -->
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
												<th class="table-plus datatable-nosort">Title of Output/Product/Creative work </th>
												<th>Type of Creative Work</th>
												<th>Year Completed/Exhibited</th>
												<th class="no-sort">Action</th>		
											</tr>
										</thead>
										<tbody>
										<?php 
											require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
											try {

											$stmt = $conn->prepare("SELECT * FROM faculty_creativeworks WHERE faculty_uid = :faculty_uid");
											$stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
											$stmt->execute();
											$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

											if ($results) {
											// Loop through and display each row in the table
											foreach ($results as $row) {
												echo '
												<tr>
													<td>'.htmlspecialchars($row["creativeWork_title"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["creativeWork_type"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["year_completed"], ENT_QUOTES, 'UTF-8').'</td>
													<td>
													
														<div class="table-actions">
															<!-- Edit Button -->
															<a data-toggle="modal" data-target="#editModal" href="#" 
															   data-id="'.htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8').'" 
															   data-creativeWork_title="'.htmlspecialchars($row["creativeWork_title"], ENT_QUOTES, 'UTF-8').'" 
															   data-creativeWork_type="'.htmlspecialchars($row['creativeWork_type'], ENT_QUOTES, 'UTF-8').'"
															   data-year_completed="'.htmlspecialchars($row["year_completed"], ENT_QUOTES, 'UTF-8').'"
															   class="edit-btn">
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
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Research Information</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
      </div>

	  
      <div class="modal-body">
        <!-- Form starts here -->
		<form id="addForm" action="process/creative_works/toAdd.php" method="POST">
                        <div class="form-group">
                            <label for="creativeWork_title">Title of Output/Product/Creative Work</label>
                            <input type="text" class="form-control" id="creativeWork_title" name="creativeWork_title" placeholder="Enter title" required>
                        </div>
						<div class="form-group">
							<label>Type of Creative Work (check one only)</label>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="typeOfCreativeWork" id="visualArts" value="	Visual Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="visualArts">
									Visual Arts (painting, drawing, and sculpture)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="typeOfCreativeWork" id="performingArts" value="Performing Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="performingArts">
									Performing Arts (theater/drama, dance, and music)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="typeOfCreativeWork" id="literaryArts" value="	Literary Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="literaryArts">
									Literary Arts (fiction/nonfiction writing, literary publications, and poetry)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="typeOfCreativeWork" id="designs" value="	Architectural, Industrial, and Engineering Designs" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="designs">
									Architectural, Industrial, and Engineering Designs
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="typeOfCreativeWork" id="digitalMediaArts" value="Digital and Media Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="digitalMediaArts">
									Digital and Media Arts (digital illustration/graphics, photography, film/video production, software applications)
								</label>
							</div>
						</div>

						<script>
						function checkOnlyOne(checkbox) {
							var checkboxes = document.getElementsByName('typeOfCreativeWork');
							checkboxes.forEach((item) => {
								if (item !== checkbox) item.checked = false;
							});
						}
						</script>
                        <div class="form-group">
                            <label for="yearCompleted">Year Completed/Exhibited</label>
                            <input type="number" class="form-control" id="yearCompleted" name="yearCompleted" placeholder="Enter year" min="1970" required>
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



<!--Edit Modal -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="exampleModalLabel">Edit Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <!-- Form starts here -->
				<form id="edit" action="process/creative_works/update.php"  method="POST">
				<input type="hidden" id="hiddenId" name="hiddenId" value="">
                        <div class="form-group">
                            <label for="editcreativeWork_title">Title of Output/Product/Creative Work</label>
                            <input type="text" class="form-control" id="editcreativeWork_title" name="editcreativeWork_title" placeholder="Enter title" required>
                        </div>
						<div class="form-group">
							<label>Type of Creative Work (check one only)</label>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="edittypeOfCreativeWork" id="editvisualArts" value="Visual Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="editvisualArts">
									Visual Arts (painting, drawing, and sculpture)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="edittypeOfCreativeWork" id="editperformingArts" value="Performing Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="editperformingArts">
									Performing Arts (theater/drama, dance, and music)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="edittypeOfCreativeWork" id="editliteraryArts" value="	Literary Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="editliteraryArts">
									Literary Arts (fiction/nonfiction writing, literary publications, and poetry)
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="edittypeOfCreativeWork" id="editdesigns" value="Architectural, Industrial, and Engineering Designs" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="editdesigns">
									Architectural, Industrial, and Engineering Designs
								</label>
							</div>
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="edittypeOfCreativeWork" id="editdigitalMediaArts" value="Digital and Media Arts" onclick="checkOnlyOne(this)">
								<label class="form-check-label" for="editdigitalMediaArts">
									Digital and Media Arts (digital illustration/graphics, photography, film/video production, software applications)
								</label>
							</div>
						</div>

						<script>
						function checkOnlyOne(checkbox) {
							var checkboxes = document.getElementsByName('edittypeOfCreativeWork');
							checkboxes.forEach((item) => {
								if (item !== checkbox) item.checked = false;
							});
						}
						</script>
                        <div class="form-group">
                            <label for="yearCompleted">Year Completed/Exhibited</label>
                            <input type="number" class="form-control" id="edityear_completed" name="edityear_completed" placeholder="Enter year" min="1970" required>
                        </div>
                    </form>
                <!-- Form ends here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" class="btn btn-primary" form="edit">Submit</button>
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


<script>
        document.addEventListener('DOMContentLoaded', function () {
            var currentYear = new Date().getFullYear();
            // Set the max attribute of the yearCompleted input to the current year
            document.getElementById('yearCompleted').setAttribute('max', currentYear);
        });
    </script>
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
$(document).ready(function() {
    $('.edit-btn').on('click', function() {
        var id = $(this).data('id');
	    var creativeWork_title = $(this).data('creativework_title');
		var creativeWork_type =  $(this).data('creativework_type');
		var year_completed =  $(this).data('year_completed');

console.log("wew"+year_completed);

        $('#hiddenId').val(id);         // Set the ID
        $('#editcreativeWork_title').val(creativeWork_title); 
        $('#editcreativeWork_type').val(creativeWork_type);         
        $('#edityear_completed').val(year_completed);   

		        // Uncheck
				$('input[name="edittypeOfCreativeWork"]').prop('checked', false);					
					$('input[name="edittypeOfCreativeWork"]').each(function() {
						if ($(this).val().trim() === creativeWork_type.trim()) {
							$(this).prop('checked', true);
						}
					});
		
    });
});

$(document).ready(function() {
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/creative_works/delete.php?id=' + id;
        $('#confirmDeleteModal').modal('show');
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});



</script>

<?php $conn = null; ?>