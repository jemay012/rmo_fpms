<?php session_start();
if (!isset($_SESSION['admin'])) {
    header("Location:../login/"); // Redirect to login if not authenticated
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>FPMS</title>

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
					<img src="vendors/images/bfms-logo.svg" alt="" />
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

		<?php require "includes/sidebar.php"; ?>
		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-10 xs-pd-20-10">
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
							<!-- Export Datatable start -->
							<div class="card-box mb-30 p-3">
								<div class="row">
								<div class="h5 col-lg-6 col-md-6 col-sm-12 text-blue">List of Faculty <?php if (!isset($_GET['c']) || $_GET['c']==='p'){
											echo '
											<small>(Personal Information)</small>
											'; }
											else if($_GET['c']==='a'){
												echo '<small>(Academic Background)</small>';
											}
											else if($_GET['c']==='e'){
												echo '<small>(Areas of Expertise)</small>';
											}
											else if($_GET['c']==='s'){
												echo '<small>(Research Specialization/Subject Area)</small>';
											}
											?>
											
										</div>
								<div class="text-right col-lg-6 col-md-6 col-sm-12 pb-2 ">
								<div class="dropdown">
									<a
										class="btn btn-primary dropdown-toggle"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
									<?php if (!isset($_GET['c']) || $_GET['c']==='p'){
											echo '
											Personal Information
											'; }
											else if($_GET['c']==='a'){
												echo 'Academic Background';
											}
											else if($_GET['c']==='e'){
												echo 'Areas of Expertise';
											}
											else if($_GET['c']==='s'){
												echo 'Research Specialization/Subject Area';
											}
											?>
									</a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="?c=p">Personal Information</a>
										<a class="dropdown-item" href="?c=a">Academic Background</a>
										<a class="dropdown-item" href="?c=e"> Areas of Expertise</a>
										<a class="dropdown-item" href="?c=s">Research Specialization/Subject Area</a>
									</div>
								</div>
							</div>

					
									

								<!--	<div class="pd-20 col-6 d-flex justify-content-end">
									
										<button type="button" class="btn btn-primary" data-toggle="modal" data-target="#exampleModal">
										Open Form
										</button>
									</div> -->
								</div>
	
		

								<div class="pb-20">
									<?php 

									require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
									if (!isset($_GET['c'])){
										$_GET['c'] = 'p';
									}
									try {
									// Create a PDO instance (connect to the database)
									// Prepare a SQL query to fetch rows based on logged-in faculty_uid
									$stmt = $conn->prepare("SELECT * FROM faculty_users ");
									// Bind the logged-in faculty UID to the SQL query
									//$stmt->bindParam(':faculty_uid', $faculty_uid);
									// Exeche query
									$stmt->execute();
									// Fetch all the results as an associative array
									$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

									// Check if any results were returned
									if ($results) {

									// Loop through and display each row in the table
									
										if (!isset($_GET['c']) || $_GET['c']==='p'){
												echo '
												<table class="data-table table stripe hover ">

													<thead>
														<tr>
															<th ">Faculty ID</th>
															<th>Faculty UID</th>
															<th>Faculty name</th>
															<th>Academic Rank</th>
															<th>College</th>
															<th>Campus</th>
															<th>Email</th>
															<th>Account Created</th>
															<th datatable-nosort>Actions</th>
														</tr>
													</thead>
												<tbody> ';
											foreach ($results as $row) {										

												echo '
													<tr>
														<td>'.htmlspecialchars($row['faculty_id']).'</td>
														<td>'.htmlspecialchars($row['faculty_uid']).'</td>
														<td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">'.htmlspecialchars($row['faculty_first_name']." ".$row['faculty_middle_name']." ".$row['faculty_last_name']).'</a></td>
														<td>'.htmlspecialchars($row['faculty_academic_rank']).'</td>
														<td>'.htmlspecialchars($row['faculty_campus']).'</td>
														<td>'.htmlspecialchars($row['faculty_college']).'</td>
														<td>'.htmlspecialchars($row['faculty_email']).'</td>
														<td>'.htmlspecialchars($row['account_created']).'</td>
														<td>
															<div class="table-actions">
																<a href="#" data-color="#265ed7"><i class="icon-copy dw dw-edit2"></i></a>
																<a href="#" data-color="#e95959"><i class="icon-copy dw dw-delete-3"></i></a>
																 <a href="#" class="action-eye" data-color="gray"><i class="icon-copy dw dw-eye"></i></a>
															</div>
														</td>
													</tr>';
											}
												echo '</tbody></table>';
											}
			


											if($_GET['c']==='a'){
								
												echo '
												<table class="data-table table stripe hover ">

													<thead>
														<tr>
															<th class="table-plus">Faculty ID</th>
															<th>Faculty UID</th>
															<th>Faculty name</th>
															<th>Doctorate Degree</th>
															<th>Master\'s Degree</th>
															<th>Other post-graduate studies</th>
															<th>Actions</th>
														</tr>
													</thead>
												<tbody> ';
											foreach ($results as $row) {										

												echo '
													<tr>
														<td>'.htmlspecialchars($row['faculty_id']).'</td>
														<td>'.htmlspecialchars($row['faculty_uid']).'</td>
														<td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">'.htmlspecialchars($row['faculty_first_name']." ".$row['faculty_middle_name']." ".$row['faculty_last_name']).'</a></td>
														<td>';
															try {
																$stmt2 = $conn->prepare("SELECT * FROM faculty_academicbackground_doctorate WHERE faculty_uid =:id");
																// Bind the logged-in faculty UID to the SQL query
																$stmt2->bindParam(':id', $row['faculty_uid']);
																// Exeche query
																$stmt2->execute();
																// Fetch all the results as an associative array
																$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
														
																// Check if any results were returned
																if ($results2) {

																	foreach ($results2 as $row2) {
																		echo '
																		<ul class="custom-list">
																			<li>'.htmlspecialchars($row2['title_of_degree_course']).'
																			<ul>
																			<li style="list-style: inside;">'.htmlspecialchars($row2['university_name']).'</li>
																			</ul>
																			</li>
																		</ul><hr>';

																	}	
																}
														}
															catch (PDOException $e) {
																// Display error message if something goes wrong
																echo "Error: " . $e->getMessage();
																}

														echo '</td>
														<td>';
															try {
																$stmt2 = $conn->prepare("SELECT * FROM faculty_academicbackground_masters WHERE faculty_uid =:id");
																// Bind the logged-in faculty UID to the SQL query
																$stmt2->bindParam(':id', $row['faculty_uid']);
																// Exeche query
																$stmt2->execute();
																// Fetch all the results as an associative array
																$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
														
																// Check if any results were returned
																if ($results2) {

																	foreach ($results2 as $row2) {
																		echo '
																		<ul class="custom-list">
																			<li>'.htmlspecialchars($row2['title_of_degree_course']).'
																			<ul>
																			<li style="list-style: inside;">'.htmlspecialchars($row2['university_name']).'</li>
																			</ul>
																			</li>
																		</ul><hr>';

																	}	
																}
														}
															catch (PDOException $e) {
																// Display error message if something goes wrong
																echo "Error: " . $e->getMessage();
																}

														echo '</td>
																												<td>';
															try {
																$stmt2 = $conn->prepare("SELECT * FROM faculty_academicbackground_otherstudies WHERE faculty_uid =:id");
																// Bind the logged-in faculty UID to the SQL query
																$stmt2->bindParam(':id', $row['faculty_uid']);
																// Exeche query
																$stmt2->execute();
																// Fetch all the results as an associative array
																$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
														
																// Check if any results were returned
																if ($results2) {

																	foreach ($results2 as $row2) {
																		echo '
																		<ul class="custom-list">
																			<li>'.htmlspecialchars($row2['title_of_degree_course']).'
																			<ul>
																			<li style="list-style: inside;">'.htmlspecialchars($row2['university_name']).'</li>
																			</ul>
																			</li>
																		</ul><hr>';

																	}	
																}
														}
															catch (PDOException $e) {
																// Display error message if something goes wrong
																echo "Error: " . $e->getMessage();
																}

														echo '</td>
														<td>
															<div class="table-actions">
																<a href="#" data-color="#265ed7"><i class="icon-copy dw dw-edit2"></i></a>
																<a href="#" data-color="#e95959"><i class="icon-copy dw dw-delete-3"></i></a>
															</div>
														</td>
													</tr>';
											}
												echo '</tbody></table>';
												}
												

												else if($_GET['c']==='e'){
													
								
												echo '
												<table class="data-table table stripe hover ">

													<thead>
														<tr>
														<th>Faculty ID</th>
														<th>Faculty UID</th>
														<th class="table-plus datatable-nosort">Faculty name</th>
														<th>Expertise</th>
														<th>Actions</th>
														</tr>
													</thead>
												<tbody> ';
											foreach ($results as $row) {										

												echo '
													<tr>
														<td>'.htmlspecialchars($row['faculty_id']).'</td>
														<td>'.htmlspecialchars($row['faculty_uid']).'</td>
														<td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">'.htmlspecialchars($row['faculty_first_name']." ".$row['faculty_middle_name']." ".$row['faculty_last_name']).'</a></td>
														<td>';
															try {
																$stmt2 = $conn->prepare("SELECT * FROM faculty_research_division WHERE faculty_uid =:id");
																// Bind the logged-in faculty UID to the SQL query
																$stmt2->bindParam(':id', $row['faculty_uid']);
																// Exeche query
																$stmt2->execute();
																// Fetch all the results as an associative array
																$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
														
																// Check if any results were returned
																if ($results2) {

																	foreach ($results2 as $row2) {
																		echo '
																		<ul class="custom-list">
																			<li>'.htmlspecialchars($row2['sub_category']).'
																			</li>
																		</ul>';

																	}	
																}
														}
															catch (PDOException $e) {
																// Display error message if something goes wrong
																echo "Error: " . $e->getMessage();
																}

													echo '	<td>
															<div class="table-actions">
																<a href="#" data-color="#265ed7"><i class="icon-copy dw dw-edit2"></i></a>
																<a href="#" data-color="#e95959"><i class="icon-copy dw dw-delete-3"></i></a>
															</div>
														</td>
													</tr>';
											}
												echo '</tbody></table>';

												}
												else if($_GET['c']==='s'){
													
								
													echo '
													<table class="data-table table stripe hover ">
	
														<thead>
															<tr>
															<th>Faculty ID</th>
															<th>Faculty UID</th>
															<th class="table-plus datatable-nosort">Faculty name</th>
															<th>Expertise</th>
															<th>Actions</th>
															</tr>
														</thead>
													<tbody> ';
												foreach ($results as $row) {										
	
													echo '
														<tr>
															<td>'.htmlspecialchars($row['faculty_id']).'</td>
															<td>'.htmlspecialchars($row['faculty_uid']).'</td>
															<td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">'.htmlspecialchars($row['faculty_first_name']." ".$row['faculty_middle_name']." ".$row['faculty_last_name']).'</a></td>
															<td>';
																try {
																	$stmt2 = $conn->prepare("SELECT * FROM faculty_research_specialization WHERE faculty_uid =:id");
																	// Bind the logged-in faculty UID to the SQL query
																	$stmt2->bindParam(':id', $row['faculty_uid']);
																	// Exeche query
																	$stmt2->execute();
																	// Fetch all the results as an associative array
																	$results2 = $stmt2->fetchAll(PDO::FETCH_ASSOC);
															
																	// Check if any results were returned
																	if ($results2) {
	
																		foreach ($results2 as $row2) {
																			echo '
																			<ul class="custom-list">
																				<li>'.htmlspecialchars($row2['sub_category']).'
																				</li>
																			</ul>';
	
																		}	
																	}
															}
																catch (PDOException $e) {
																	// Display error message if something goes wrong
																	echo "Error: " . $e->getMessage();
																	}
	
														echo '	<td>
																<div class="table-actions">
																	<a href="#" data-color="#265ed7"><i class="icon-copy dw dw-edit2"></i></a>
																	<a href="#" data-color="#e95959"><i class="icon-copy dw dw-delete-3"></i></a>
																</div>
															</td>
														</tr>';
												}
													echo '</tbody></table>';
	
												}

										} // end of if(result)
										} catch (PDOException $e) {
											// Display error message if something goes wrong
											echo "Error: " . $e->getMessage();
											}
									?>
		

										
										<style>
										.custom-list li {
										font-size: 0.9rem;
										}

										.custom-list li ul li {
										font-size: 0.85rem;
										}

										/* Responsive adjustments */
										@media (max-width: 768px) {
										.custom-list li {
										font-size: 0.85rem;
										}

										.custom-list li ul li {
										font-size: 0.75rem;
										}
										}
										</style>




								</div>
							</div>
							<!-- Export Datatable End -->
			
			
			
				</div>
				<div class="footer-wrap pd-20 mb-20 card-box">
Faculty Profile Management System 2024
				</div>
			</div>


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

	</body>
</html>
<script>

$(document).ready(function() {
    // Hide the row when the eye icon is clicked
    $('.table-actions').on('click', '.action-eye', function(e) {
        e.preventDefault(); // Prevent the default anchor click behavior
        $(this).closest('tr').hide(); // Hide the closest <tr> to the clicked icon
    });
});




</script>


