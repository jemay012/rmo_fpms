<?php 
session_start();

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
		<script>
			window.dataLayer = window.dataLayer || [];
			function gtag() {
				dataLayer.push(arguments);
			}
			gtag("js", new Date());

			gtag("config", "G-GBZ3SGGX85");
		</script>
		<!-- Google Tag Manager -->
		<script>
			(function (w, d, s, l, i) {
				w[l] = w[l] || [];
				w[l].push({ "gtm.start": new Date().getTime(), event: "gtm.js" });
				var f = d.getElementsByTagName(s)[0],
					j = d.createElement(s),
					dl = l != "dataLayer" ? "&l=" + l : "";
				j.async = true;
				j.src = "https://www.googletagmanager.com/gtm.js?id=" + i + dl;
				f.parentNode.insertBefore(j, f);
			})(window, document, "script", "dataLayer", "GTM-NXZMQSS");
		</script>
		<!-- End Google Tag Manager -->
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
										<h4 class="text-black h4">Intellectual Property</h4>
										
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
												<th class="table-plus datatable-nosort">Title of Research Output/Product/Creative work</th>
												<th>Type of Intellectual Property</th>
												<th>Year of Issuance</th>
												<th class="no-sort">Action</th>		
											</tr>
										</thead>
										<tbody>
											<?php 
											require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
											try {
											// Create a PDO instance (connect to the database)
											// Prepare a SQL query to fetch rows based on logged-in faculty_uid
								
											$stmt = $conn->prepare("SELECT * FROM faculty_intellectualproperty WHERE faculty_uid = :faculty_uid");
											// Bind the logged-in faculty UID to the SQL query
											$stmt->bindParam(':faculty_uid', $_SESSION['faculty_uid']);
											// Execute the query
											$stmt->execute();
											// Fetch all the results as an associative array
											$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
			
											// Check if any results were returned
											if ($results) {
											// Loop through and display each row in the table
											foreach ($results as $row) {
												echo '
												<tr>
													<td>'.htmlspecialchars($row["research_output_title"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["intellectualProperty_type"], ENT_QUOTES, 'UTF-8').'</td>
													<td>'.htmlspecialchars($row["issuance_year"], ENT_QUOTES, 'UTF-8').'</td>
													<td>
													
														<div class="table-actions">
															<!-- Edit Button -->
															<a data-toggle="modal" data-target="#editModal" href="#" 
															   data-id="'.htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8').'" 
															   data-research_output_title="'.htmlspecialchars($row["research_output_title"], ENT_QUOTES, 'UTF-8').'" 
															   data-intellectualProperty_type="'.htmlspecialchars($row['intellectualProperty_type'], ENT_QUOTES, 'UTF-8').'"
															   data-issuance_year="'.htmlspecialchars($row["issuance_year"], ENT_QUOTES, 'UTF-8').'"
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
									


										<tr>
								<td>Title of Research Output/Product/Creative work 1</td>
								<td>Utility Model</td>
								<td>2023</td>
								<td>
									<div class="table-actions">
										<a href="#" data-color="#265ed7"
											><i class="icon-copy dw dw-edit2"></i
										></a>
										<a href="#" data-color="#e95959"
											><i class="icon-copy dw dw-delete-3"></i
										></a>
									</div>
								</td>
							</tr>	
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
        <h5 class="modal-title" id="addModalLabel">Add Intellectual Property</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
      </div>
      <div class="modal-body">
        <!-- Form starts here -->
        <form id="addForm" action="process/intellectual_property/toAdd.php" method="POST">
          <div class="mb-3">
            <label for="research_output_title" class="form-label">Title of Research Output/Product/Creative work</label>
            <input type="text" class="form-control" id="research_output_title" name="research_output_title" placeholder="Enter title of Research Output/Product/Creative work" required>
          </div>
		  <div class="mb-3">
    <label for="intellectualProperty_type" class="form-label">Type of Journal Publication</label>
    <select class="form-control" id="intellectualProperty_type" name="intellectualProperty_type" required>
        <option value="" disabled selected>Select Type of Intellectual Property</option>
        <option value=">Patent (Invention)">Patent (Invention)</option>
        <option value="Utility Model">Utility Model</option>
        <option value="Industrial Design">Industrial Design</option>
		<option value="Copyright">Copyright</option>
    </select>
</div>
          <div class="mb-3">
            <label for="issuance_year" class="form-label">Year of Issuance</label>
            <input type="number" class="form-control" id="issuance_year" name="issuance_year" placeholder="Enter year issuance" required>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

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
                <form id="edit" action="process/intellect_property/update.php" method="POST">
                    <input type="hidden" id="hiddenId" name="hiddenId" value="">
					<div class="mb-3">
					<label for="editresearch_output_title" class="form-label">Title of Research Output/Product/Creative work</label>
					<input type="text" class="form-control" id="editresearch_output_title" name="editresearch_output_title" placeholder="Enter title of Research Output/Product/Creative work" required>
				</div>
				<div class="mb-3">
			<label for="editintellectualProperty_type" class="form-label">Type of Journal Publication</label>
			<select class="form-control" id="editintellectualProperty_type" name="editintellectualProperty_type" required>
				<option value="" disabled selected>Select Type of Intellectual Property</option>
				<option value=">Patent (Invention)">Patent (Invention)</option>
				<option value="Utility Model">Utility Model</option>
				<option value="Industrial Design">Industrial Design</option>
				<option value="Copyright">Copyright</option>
			</select>
		</div>
				<div class="mb-3">
					<label for="editissuance_year" class="form-label">Year of Issuance</label>
					<input type="number" class="form-control" id="editissuance_year" name="editissuance_year" placeholder="Enter year issuance" required>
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


<!-- end modal -->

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
        // Get data attributes
        var id = $(this).data('id');
        var research_output_title = $(this).data('research_output_title');
		var intellectualProperty_type =  $(this).data('intellectualProperty_type');
		var issuance_year =  $(this).data('issuance_year');

        

        $('#hiddenId').val(id);         // Set the ID
        $('#editresearch_output_title').val(research_output_title); 
        $('#editintellectualProperty_type').val(intellectualProperty_type);         
        $('#editissuance_year').val(issuance_year);   
		
    });
});

$(document).ready(function() {
    // Handle delete button click
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/intellectual_property/delete.php?id=' + id;
        
        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');
        
        // Update the confirm delete button's URL
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});



</script>

<?php $conn = null; ?>