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
					<div class="page-header d-none">
						<div class="row">
							<div class="col-md-6 col-sm-12">
								<div class="title">
									<h4>DataTable</h4>
								</div>
								<nav aria-label="breadcrumb" role="navigation">
									<ol class="breadcrumb">
										<li class="breadcrumb-item">
											<a href="profile.html">Home</a>
										</li>
										<li class="breadcrumb-item active" aria-current="page">
											DataTable
										</li>
									</ol>
								</nav>
							</div>
							<div class="col-md-6 col-sm-12 text-right">
								<div class="dropdown">
									<a
										class="btn btn-primary dropdown-toggle"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
										January 2018
									</a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="#">Export List</a>
										<a class="dropdown-item" href="#">Policies</a>
										<a class="dropdown-item" href="#">View Assets</a>
									</div>
								</div>
							</div>
						</div>
					</div>
							<!--  Datatable start -->
							<div class="card-box mb-30 p-3">
								
								<div class="row">
									<div class="pd-20 col-6">
										<h4 class="text-black h4">Book Chapters</h4>
										
									</div>
									<div class="pd-20 col-6 d-flex justify-content-end">
										<!-- Button trigger modal -->
										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
										Add
										</button>
									</div>
								</div>
	



								<div class="pb-20">
									
									<table class="data-table table stripe hover nowrap  " id="reportgrid">
							
										<thead>
											<tr>
											<th class="table-plus">Title of Book 1</th>
												<th>Title of Chapter</th>
												<th>Year Published</th>
												<th>Name of Publisher</th>
												<th class="no-sort">Action</th>	
											</tr>
										</thead>
										<tbody>
								<?php 
								require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
								try {
								// Create a PDO instance (connect to the database)
								// Prepare a SQL query to fetch rows based on logged-in faculty_uid
					
								$stmt = $conn->prepare("SELECT * FROM faculty_publications_bookchapter WHERE faculty_uid = :faculty_uid");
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
										<td>'.htmlspecialchars($row["book_title"], ENT_QUOTES, 'UTF-8').'</td>
										<td>'.htmlspecialchars($row["chapter_title"], ENT_QUOTES, 'UTF-8').'</td>
										<td>'.htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8').'</td>
										<td>'.htmlspecialchars($row["publisher_name"], ENT_QUOTES, 'UTF-8').'</td>
										<td>
										
											<div class="table-actions">
												<!-- Edit Button -->
												<a data-toggle="modal" data-target="#editModal" href="#" 
												   data-id="'.htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8').'" 
												   data-booktitle="'.htmlspecialchars($row["book_title"], ENT_QUOTES, 'UTF-8').'" 
												   data-chaptertitle="'.htmlspecialchars($row["chapter_title"], ENT_QUOTES, 'UTF-8').'" 
												   data-year="'.htmlspecialchars($row['year_published'], ENT_QUOTES, 'UTF-8').'"
												   data-publisher="'.htmlspecialchars($row["publisher_name"], ENT_QUOTES, 'UTF-8').'"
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
	<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Book Title
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
      <div class="modal-body">
        <!-- Form starts here -->
        <form id="researchForm" action="process/publication/bookChapter/toAdd_bookChapter.php" method="POST">

		<div class="mb-3">
            <label for="titleOfbook" class="form-label">Title of Book</label>
            <input type="text" class="form-control" id="titleOfbook" name="titleOfbook" placeholder="Enter book title" required>
          </div>
		  <div class="mb-3">
            <label for="titleOfChapter" class="form-label">Title of Chapter</label>
            <input type="text" class="form-control" id="titleOfChapter" name="titleOfChapter" placeholder="Enter Chapter title" required>
          </div>
		  <div class="mb-3">
            <label for="publisherName" class="form-label">Publisher name</label>
            <input type="text" class="form-control" id="publisherName" name="publisherName" placeholder="Enter book title" required>
          </div>
          <div class="mb-3">
            <label for="yearPublished" class="form-label">Year Published</label>
			<!-- <input type="number" class="form-control" id="yearPublished" name="yearPublished" placeholder="Enter year published" required min="1900" max="2024"> -->
				<select class="form-control" id="yearPublished" name="yearPublished" required>
					<option value="">Select year published</option>
					<!-- Loop through years from 2024 down to 1900 -->
					<?php
					for ($year = 2024; $year >= 1900; $year--) {
					echo "<option value='$year'>$year</option>";
					}
					?>
				</select>
          </div>
        </form>
        <!-- Form ends here -->
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
        <button type="submit" class="btn btn-primary" form="researchForm">Submit</button>
      </div>
    </div>
  </div>
</div>
<!-- end modal -->


	<!--Edit Modal -->
	<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Edit Book Chapter
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
      <div class="modal-body">
        <!-- Form starts here -->
		<form id="edit" action="process/publication/bookChapter/update.php" method="POST">
    <input type="hidden" id="hiddenId" name="hiddenId" value="">
		<div class="mb-3">
            <label for="edittitleOfbook" class="form-label">Title of Book</label>
            <input type="text" class="form-control" id="edittitleOfbook" name="edittitleOfbook" placeholder="Enter book title" required>
          </div>
		  <div class="mb-3">
            <label for="edittitleOfChapter" class="form-label">Title of Chapter</label>
            <input type="text" class="form-control" id="edittitleOfChapter" name="edittitleOfChapter" placeholder="Enter Chapter title" required>
          </div>
		  <div class="mb-3">
            <label for="editpublisherName" class="form-label">Publisher name</label>
            <input type="text" class="form-control" id="editpublisherName" name="editpublisherName" placeholder="Enter book title" required>
          </div>
          <div class="mb-3">
            <label for="edityearPublished" class="form-label">Year Published</label>
			<!-- <input type="number" class="form-control" id="yearPublished" name="yearPublished" placeholder="Enter year published" required min="1900" max="2024"> -->
				<select class="form-control" id="edityearPublished" name="edityearPublished" required>
					<option value="">Select year published</option>
					<!-- Loop through years from 2024 down to 1900 -->
					<?php
					for ($year = 2024; $year >= 1900; $year--) {
					echo "<option value='$year'>$year</option>";
					}
					?>
				</select>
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
<!-- end modal -->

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
$(document).ready(function() {
    $('.edit-btn').on('click', function() {
        // Get data attributes
        var id = $(this).data('id');
        var booktitle = $(this).data('booktitle');
		var chaptertitle = $(this).data('chaptertitle');
		var pushlishername =  $(this).data('publisher');
        var year = $(this).data('year');
        

        $('#hiddenId').val(id);         // Set the ID
        $('#edittitleOfbook').val(booktitle); 
		$('#edittitleOfChapter').val(chaptertitle);
        $('#editpublisherName').val(pushlishername);         
        $('#edityearPublished').val(year);   
    });
});

$(document).ready(function() {
    // Handle delete button click
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/publication/bookChapter/delete.php?id=' + id;
        
        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');
        
        // Update the confirm delete button's URL
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});
</script>

<?php $conn = null; ?>