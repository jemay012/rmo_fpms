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
							<tr>
								<td>Title of Research Output/Product/Creative work 2</td>
								<td>Industrial Design</td>
								<td>2021</td>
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
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">Add Intellectual Property</h5>
		<button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
      </div>
      <div class="modal-body">
        <!-- Form starts here -->
        <form id="researchForm" action="submit_url_here" method="POST">
          <div class="mb-3">
            <label for="titleOfResearch" class="form-label">Title of Research Output/Product/Creative work</label>
            <input type="text" class="form-control" id="titleOfResearch" name="titleOfResearch" placeholder="Enter title of Research Output/Product/Creative work" required>
          </div>
		  <div class="mb-3">
    <label for="typeOfJournal" class="form-label">Type of Journal Publication</label>
    <select class="form-control" id="typeOfJournal" name="typeOfJournal" required>
        <option value="" disabled selected>Select Type of Intellectual Property</option>
        <option value=">Patent (Invention)">Patent (Invention)</option>
        <option value="Utility Model">Utility Model</option>
        <option value="Industrial Design">Industrial Design</option>
		<option value="Copyright">Copyright</option>
    </select>
</div>
          <div class="mb-3">
            <label for="yearPublished" class="form-label">Year of Issuance</label>
            <input type="number" class="form-control" id="yearPublished" name="yearPublished" placeholder="Enter year issuance" required>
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
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>

		</div>

<!-- Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-labelledby="addModal" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
	<div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Add Research Grant 
</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
      <div class="modal-body">
        <!-- Form starts here -->
        <form id="addForm" action="process/research_grant/toAdd.php" method="POST">

		<div class="mb-3">
            <label for="partneragency_name" class="form-label">Title of Research Output/Product/Creative work</label>
            <input type="text" class="form-control" id="partneragency_name" name="partneragency_name" placeholder="Enter Partner Agency" required>
          </div>

		  <div class="form-group">
		<label for="scope">Scope</label>
		<select class="form-control" id="scope" name="scope" required>
        <option value="" disabled selected>Select Type of Intellectual Property</option>
        <option value=">Patent (Invention)">Patent (Invention)</option>
        <option value="Utility Model">Utility Model</option>
        <option value="Industrial Design">Industrial Design</option>
		<option value="Copyright">Copyright</option>
    </select>
		</div>
		<div class="mb-3">
            <label for="research_natureoflinkages" class="form-label">Year of Issuance</label>
            <input type="text" class="form-control" id="research_natureoflinkages" name="research_natureoflinkages" placeholder="Enter Nature of Linkage" required>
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
        var partneragency_name = $(this).data('partneragency_name');
		var research_natureoflinkages =  $(this).data('research_natureoflinkages');
		var research_scope =  $(this).data('research_scope');
        var research_duration_start = $(this).data('research_duration_start');
		var research_duration_end = $(this).data('research_duration_end');
        

        $('#hiddenId').val(id);         // Set the ID
        $('#editpartneragency_name').val(partneragency_name); 
        $('#editresearch_natureoflinkages').val(research_natureoflinkages);         
	$('#editscope').val(research_scope);
        $('#edityearPublished').val(research_duration_start);   
		$('#edityearPublished2').val(research_duration_end);   
		
    });
});

$(document).ready(function() {
    // Handle delete button click
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/research_grants/delete.php?id=' + id;
        
        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');
        
        // Update the confirm delete button's URL
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});


$(document).ready(function() {
    $('#yearPublished, #yearPublished2').on('change', function() {
        // Get the values of both select elements
        var startYear = parseInt($('#yearPublished').val());
        var endYear = parseInt($('#yearPublished2').val());

        // Check if both values are selected
        if (startYear && endYear) {
            if (startYear > endYear) {
                alert("The end year must be greater than or equal to the start year.");
                $('#yearPublished2').val(""); // Clear the end year selection
            }
        }
    });

});

$(document).ready(function() {
    $('#edityearPublished, #edityearPublished2').on('change', function() {
        // Get the values of both select elements
        var startYear = parseInt($('#edityearPublished').val());
        var endYear = parseInt($('#edityearPublished2').val());

        // Check if both values are selected
        if (startYear && endYear) {
            if (startYear > endYear) {
                alert("The end year must be greater than or equal to the start year.");
                $('#yearPublished2').val(""); // Clear the end year selection
            }
        }
    });

});
</script>

<?php $conn = null; ?>