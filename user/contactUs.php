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
		<div class="header">
			<div class="header-left">
				<div class="menu-icon bi bi-list"></div>
			</div>
			<div class="header-right">


				<div class="user-info-dropdown">
					<div class="dropdown">
						<a
							class="dropdown-toggle"
							href="#"
							role="button"
							data-toggle="dropdown"
						>
							<span class="user-icon">
								<img src="/rmo_fpms/vendors/images/photo1.jpg" alt="" />
							</span>
							<span class="user-name"><?php echo $_SESSION['name']; ?></span>
						</a>
						<div
							class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"
						>
							<a class="dropdown-item" href="profile.html"
								><i class="dw dw-user1"></i> Profile Summary</a
							>
							<a class="dropdown-item" href="login.html"
								><i class="dw dw-logout"></i> Log Out</a
							>
						</div>
					</div>
				</div>

			</div>
		</div>

		<div class="right-sidebar">
			<div class="right-sidebar-body customscroll">
				<div class="right-sidebar-body-content">
					<h4 class="weight-600 font-18 pb-10">Header Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary header-white active"
							>White</a
						>
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary header-dark"
							>Dark</a
						>
					</div>

					<h4 class="weight-600 font-18 pb-10">Sidebar Background</h4>
					<div class="sidebar-btn-group pb-30 mb-10">
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary sidebar-light"
							>White</a
						>
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary sidebar-dark active"
							>Dark</a
						>
					</div>
					<div class="reset-options pt-30 text-center">
						<button class="btn btn-danger" id="reset-settings">
							Reset Settings
						</button>
					</div>
				</div>
			</div>
		</div>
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
								<div class="pb-20">
					<div class="pd-20 bg-white border-radius-4 box-shadow mb-30">
						<h5 class="mb-20">Get in Touch</h5>
						<form action="contact_process.php" method="POST" class="needs-validation" novalidate>
							<div class="form-row">
								<div class="form-group col-md-6">
									<label for="name">Full Name</label>
									<input type="text" class="form-control form-control-lg" id="name" name="name" placeholder="Enter your full name" required pattern="[A-Za-z\s]+" title="Please use letters only.">
									<div class="invalid-feedback">Please provide your name (letters only).</div>
								</div>
								<div class="form-group col-md-6">
									<label for="email">Email Address</label>
									<input type="email" class="form-control form-control-lg" id="email" name="email" placeholder="Enter your email address" required 
									pattern="^[a-zA-Z0-9._%+-]+@(gmail\.com|yahoo\.com|bulsu\.edu\.ph)$" 
									title="Please enter a valid email address (only @gmail.com, @yahoo.com, @bulsu.edu.ph).">
									<div class="invalid-feedback">Please provide a valid email address (only @gmail.com, @yahoo.com, @bulsu.edu.ph).</div>
								</div>
							</div>
							<div class="form-group">
								<label for="subject">Subject</label>
								<input type="text" class="form-control form-control-lg" id="subject" name="subject" placeholder="Enter the subject" required>
								<div class="invalid-feedback">Please provide a subject.</div>
							</div>
							<div class="form-group">
								<label for="message">Message</label>
								<textarea class="form-control form-control-lg" id="message" name="message" rows="6" placeholder="Enter your message" required></textarea>
								<div class="invalid-feedback">Please enter a message.</div>
							</div>
							<button type="submit" class="btn btn-primary btn-lg btn-block">Send Message</button>
						</form>

					</div>
					<!-- End of Interactive Contact Us Form -->


								</div>
							</div>
							<!-- Export Datatable End -->
			
			
			
				</div>
				<div class="footer-wrap pd-20 mb-20 card-box">
Faculty Profile Management System 2024
				</div>
			</div>
								<!-- Add some custom CSS for enhanced design -->
								<style>
						.form-control-lg {
							border-radius: 10px;
							padding: 20px;
							transition: border-color 0.3s, box-shadow 0.3s;
						}
					
						.form-control-lg:focus {
							border-color: #5b9bd5;
							box-shadow: 0 0 10px rgba(91, 155, 213, 0.3);
						}
					
						button[type="submit"] {
							background-color: #5b9bd5;
							transition: background-color 0.3s, box-shadow 0.3s;
							border-radius: 10px;
							box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
						}
					
						button[type="submit"]:hover {
							background-color: #487eb0;
							box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
						}
					
						.form-group label {
							font-weight: bold;
							color: #333;
						}
					
						.form-group input::placeholder, .form-group textarea::placeholder {
							color: #999;
						}
					
						.pd-20 {
							padding: 30px;
						}
					
						.breadcrumb {
							background-color: transparent;
							padding: 0;
							margin-bottom: 20px;
						}
					
						.box-shadow {
							box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
						}
					
						.card-box {
							background-color: #f7f9fc;
						}
					</style>
		
		<!-- Add Bootstrap validation JS for form -->
		<script>
			// Bootstrap validation example
			(function() {
				'use strict';
				window.addEventListener('load', function() {
					var forms = document.getElementsByClassName('needs-validation');
					Array.prototype.filter.call(forms, function(form) {
						form.addEventListener('submit', function(event) {
							if (form.checkValidity() === false) {
								event.preventDefault();
								event.stopPropagation();
							}
							form.classList.add('was-validated');
						}, false);
					});
				}, false);
			})();
		</script>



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
        var title = $(this).data('title');
        var url = $(this).data('url');
        var year = $(this).data('year');
        
        // Set the values in the modal
        $('#researchId').val(id);         // Set the ID
        $('#editTitle').val(title); // Set the title
        $('#editUrl').val(url);          // Set the URL
        $('#edityearPublished').val(year);   // Set the year
    });
});

$(document).ready(function() {
    // Handle delete button click
    $('.delete-btn').on('click', function(e) {
        e.preventDefault();
        var id = $(this).data('id');
        var deleteUrl = 'process/publication/journalArticles/delete.php?id=' + id;
        
        // Show the confirmation modal
        $('#confirmDeleteModal').modal('show');
        
        // Update the confirm delete button's URL
        $('#confirmDeleteBtn').attr('href', deleteUrl);
    });
});
</script>

