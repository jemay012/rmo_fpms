<?php 
session_start();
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
		<title>BulSU Faculty Profile Management System</title>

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
					<img src="/rmo_fpms/vendors/images/bfms-logo-black.png" alt="" />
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

<?php require 'includes/sidebar.php' ?>

		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="xs-pd-20-10 pd-ltr-20">
				<div class="title pb-20">
					<h2 class="h3 mb-0">Overview</h2>
				</div>


				<div class="row pb-10">
				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php

									class DashboardData {
										private $conn;

										public function __construct($dbConnection) {
											$this->conn = $dbConnection;
										}

										public function getTotalCount($tableName) {
											try {
												$stmt = $this->conn->prepare("SELECT COUNT(*) as total FROM $tableName");
												$stmt->execute();
												$result = $stmt->fetch(PDO::FETCH_ASSOC);
												return $result['total'];
											} catch (PDOException $e) {
												// Return error message
												return "Error: " . $e->getMessage();
											}
										}
									}

								//	require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

									$dashboardData = new DashboardData($conn);
									echo $dashboardData->getTotalCount('faculty_users');

									?>


								</div>
								<div class="font-14 text-secondary weight-500">Total Faculty</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-person"></i> <!-- Updated icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
									<?php echo $dashboardData->getTotalCount('faculty_publications_journalarticles');?>
								</div>
								<div class="font-14 text-secondary weight-500">Journal Articles</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-file-earmark-text"></i> <!-- Updated icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php echo $dashboardData->getTotalCount('faculty_publications_bookchapter');?>
								</div>
								<div class="font-14 text-secondary weight-500">Book Chapters</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-book"></i> <!-- Book icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php echo $dashboardData->getTotalCount('faculty_publications_book');?>
								</div>
								<div class="font-14 text-secondary weight-500">Books</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-book"></i> <!-- Book icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php echo $dashboardData->getTotalCount('faculty_intellectualproperty');?>
								</div>
								<div class="font-14 text-secondary weight-500">Intellectual Property</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-shield-lock"></i> <!-- Intellectual property icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php echo $dashboardData->getTotalCount('faculty_creativeworks');?>
								</div>
								<div class="font-14 text-secondary weight-500">Creative Works</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-palette"></i> <!-- Creative works icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark"   style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"> 
								<?php echo $dashboardData->getTotalCount('faculty_awardsrecognitions');?>
								</div>
								<div class="font-14 text-secondary weight-500" 
									style="white-space: normal; overflow: hidden; text-overflow: ellipsis; font-size: clamp(10px, 1.5vw, 14px);">
									Awards/Recognitions
								</div>

							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon"  data-color="#f5ab29">
									<i class="icon-copy bi bi-journal-check"></i> <!-- Inactive research icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="col-xl-3 col-lg-3 col-md-6 mb-20">
					<div class="card-box height-100-p-remove widget-style3" style="max-height: 100px;">
						<div class="d-flex flex-wrap">
							<div class="widget-data">
								<div class="weight-700 font-24 text-dark">
								<?php echo $dashboardData->getTotalCount('faculty_professionalactivities_publicationroles');?>
								</div>
								<div class="font-14 text-secondary weight-500">Journal Publication</div>
							</div>
							<div class="widget-icon"  style="background-color: #a60212;">
								<div class="icon" data-color="#f5ab29">
									<i class="icon-copy bi bi-journal-check"></i> <!-- Published research icon -->
								</div>
							</div>
						</div>
					</div>
				</div>

				</div>
				

				<div class="title pb-20 pt-20 ">
					<h2 class="h3 mb-0">Quick Start</h2>
				</div>

				<div class="row">
				<div class="col-md-4 mb-20">
				<a href="#" class="card-box d-block mx-auto pd-20 text-secondary">
					<div class="img pb-30">
						<img src="../vendors/images/1.jpg" alt="" />
					</div>
					<div class="content">
						<h3 class="h4">Pending Registration</h3>
						<p class="">
						Manage user registrations that are awaiting confirmation. Review and approve pending accounts as needed.
						</p>
					</div>
				</a>
			</div>
			<div class="col-md-4 mb-20">
				<a href="adm_table_faculty.php" class="card-box d-block mx-auto pd-20 text-secondary">
					<div class="img pb-30">
						<img src="../vendors/images/3.jpg" alt="" />
					</div>
					<div class="content">
						<h3 class="h4">View Faculty List</h3>
						<p class="">
						Access and manage the complete list of faculty members, including their roles and contact information..
						</p>
					</div>
				</a>
			</div>
			<div class="col-md-4 mb-20">
				<a href="adm_table_publications_journalArticles.php" class="card-box d-block mx-auto pd-20 text-secondary">
					<div class="img pb-30">
						<img src="../vendors/images/32.jpg" alt="" />
					</div>
					<div class="content">
						<h3 class="h4">View Publications</h3>
						<p class="">
						Browse and manage all publications associated with the faculty, including articles, papers, and research findings.
						</p>
					</div>
				</a>
			</div>
				</div>

				<div class="row pb-10 ">
					<div class="col-md-8 mb-20">
						<div class="card-box height-100-p pd-20">
							<div
								class="d-flex flex-wrap justify-content-between align-items-center pb-0 pb-md-3"
							>
								<div class="h5 mb-md-0">Activities</div>
								<div class="form-group mb-md-0 d-none">
									<select class="form-control form-control-sm selectpicker">
										<option value="">Last Week</option>
										<option value="">Last Month</option>
										<option value="">Last 6 Month</option>
										<option value="">Last 1 year</option>
									</select>
								</div>
							</div>
							<div id="activities-chart"></div>
						</div>
					</div>
					<div class="col-md-4 mb-20">
						<div
							class="card-box min-height-200px pd-20 mb-20"
							data-bgcolor="#a60212"
						>
							<div class="d-flex justify-content-between pb-20 text-white">
								<div class="icon h1 text-white">
									<i class="fa fa-calendar" aria-hidden="true"></i>
									<!-- <i class="icon-copy fa fa-stethoscope" aria-hidden="true"></i> -->
								</div>
								<div class="font-14 text-right">
									<div><i class="icon-copy ion-arrow-up-c"></i> 55</div>
									<div class="font-12">Since last month</div>
								</div>
							</div>
							<div class="d-flex justify-content-between align-items-end">
								<div class="text-white">
									<div class="font-14">Pending Registration</div>
									<div class="font-24 weight-500">23</div>
								</div>
								<div class="max-width-150">
									<div id="appointment-chart"></div>
								</div>
							</div>
						</div>
						<div class="card-box min-height-200px pd-20" data-bgcolor="#f5ab29">
							<div class="d-flex justify-content-between pb-20 text-white">
								<div class="icon h1 text-white">
								<div class="widget-icon">
									<div class="icon" data-color="#a60212">
									<i class="icon-copy bi bi-book"></i>
									</div>
								</div>
								</div>
								<div class="font-14 text-right">
									<div><i class="icon-copy ion-arrow-down-c"></i> 77</div>
									<div class="font-12">Since last month</div>
								</div>
							</div>
							<div class="d-flex justify-content-between align-items-end">
								<div class="text-white">
									<div class="font-14">Newly Inserted Research</div>
									<div class="font-24 weight-500">250</div>
								</div>
								<div class="max-width-150">
									<div id="surgery-chart"></div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="row d-none">
					<div class="col-lg-4 col-md-6 mb-20">
						<div class="card-box height-100-p-remove pd-20 min-height-200px">
							<div class="d-flex justify-content-between pb-10">
								<div class="h5 mb-0">Top Doctors</div>
								<div class="dropdown">
									<a
										class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
										data-color="#1b3133"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
										<i class="dw dw-more"></i>
									</a>
									<div
										class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"
									>
										<a class="dropdown-item" href="#"
											><i class="dw dw-eye"></i> View</a
										>
										<a class="dropdown-item" href="#"
											><i class="dw dw-edit2"></i> Edit</a
										>
										<a class="dropdown-item" href="#"
											><i class="dw dw-delete-3"></i> Delete</a
										>
									</div>
								</div>
							</div>
							<div class="user-list">
								<ul>
									<li class="d-flex align-items-center justify-content-between">
										<div class="name-avatar d-flex align-items-center pr-2">
											<div class="avatar mr-2 flex-shrink-0">
												<img
													src="/rmo_fpms/vendors/images/photo1.jpg"
													class="border-radius-100 box-shadow"
													width="50"
													height="50"
													alt=""
												/>
											</div>
											<div class="txt">
												<span
													class="badge badge-pill badge-sm"
													data-bgcolor="#e7ebf5"
													data-color="#265ed7"
													>4.9</span
												>
												<div class="font-14 weight-600">Dr. Neil Wagner</div>
												<div class="font-12 weight-500" data-color="#b2b1b6">
													Pediatrician
												</div>
											</div>
										</div>
										<div class="cta flex-shrink-0">
											<a href="#" class="btn btn-sm btn-outline-primary"
												>Schedule</a
											>
										</div>
									</li>
									<li class="d-flex align-items-center justify-content-between">
										<div class="name-avatar d-flex align-items-center pr-2">
											<div class="avatar mr-2 flex-shrink-0">
												<img
													src="/rmo_fpms/vendors/images/photo2.jpg"
													class="border-radius-100 box-shadow"
													width="50"
													height="50"
													alt=""
												/>
											</div>
											<div class="txt">
												<span
													class="badge badge-pill badge-sm"
													data-bgcolor="#e7ebf5"
													data-color="#265ed7"
													>4.9</span
												>
												<div class="font-14 weight-600">Dr. Ren Delan</div>
												<div class="font-12 weight-500" data-color="#b2b1b6">
													Pediatrician
												</div>
											</div>
										</div>
										<div class="cta flex-shrink-0">
											<a href="#" class="btn btn-sm btn-outline-primary"
												>Schedule</a
											>
										</div>
									</li>
									<li class="d-flex align-items-center justify-content-between">
										<div class="name-avatar d-flex align-items-center pr-2">
											<div class="avatar mr-2 flex-shrink-0">
												<img
													src="/rmo_fpms/vendors/images/photo3.jpg"
													class="border-radius-100 box-shadow"
													width="50"
													height="50"
													alt=""
												/>
											</div>
											<div class="txt">
												<span
													class="badge badge-pill badge-sm"
													data-bgcolor="#e7ebf5"
													data-color="#265ed7"
													>4.9</span
												>
												<div class="font-14 weight-600">Dr. Garrett Kincy</div>
												<div class="font-12 weight-500" data-color="#b2b1b6">
													Pediatrician
												</div>
											</div>
										</div>
										<div class="cta flex-shrink-0">
											<a href="#" class="btn btn-sm btn-outline-primary"
												>Schedule</a
											>
										</div>
									</li>
									<li class="d-flex align-items-center justify-content-between">
										<div class="name-avatar d-flex align-items-center pr-2">
											<div class="avatar mr-2 flex-shrink-0">
												<img
													src="/rmo_fpms/vendors/images/photo4.jpg"
													class="border-radius-100 box-shadow"
													width="50"
													height="50"
													alt=""
												/>
											</div>
											<div class="txt">
												<span
													class="badge badge-pill badge-sm"
													data-bgcolor="#e7ebf5"
													data-color="#265ed7"
													>4.9</span
												>
												<div class="font-14 weight-600">Dr. Callie Reed</div>
												<div class="font-12 weight-500" data-color="#b2b1b6">
													Pediatrician
												</div>
											</div>
										</div>
										<div class="cta flex-shrink-0">
											<a href="#" class="btn btn-sm btn-outline-primary"
												>Schedule</a
											>
										</div>
									</li>
								</ul>
							</div>
						</div>
					</div>
					<div class="col-lg-4 col-md-6 mb-20">
						<div class="card-box height-100-p-remove pd-20 min-height-200px">
							<div class="d-flex justify-content-between">
								<div class="h5 mb-0">Diseases Report</div>
								<div class="dropdown">
									<a
										class="btn btn-link font-24 p-0 line-height-1 no-arrow dropdown-toggle"
										data-color="#1b3133"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
										<i class="dw dw-more"></i>
									</a>
									<div
										class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"
									>
										<a class="dropdown-item" href="#"
											><i class="dw dw-eye"></i> View</a
										>
										<a class="dropdown-item" href="#"
											><i class="dw dw-edit2"></i> Edit</a
										>
										<a class="dropdown-item" href="#"
											><i class="dw dw-delete-3"></i> Delete</a
										>
									</div>
								</div>
							</div>

							<div id="diseases-chart"></div>
						</div>
					</div>
					<div class="col-lg-4 col-md-12 mb-20">
						<div class="card-box height-100-p-remove pd-20 min-height-200px">
							<div class="max-width-300 mx-auto">
								<img src="/rmo_fpms/vendors/images/upgrade.svg" alt="" />
							</div>
							<div class="text-center">
								<div class="h5 mb-1">Upgrade to Pro</div>
								<div
									class="font-14 weight-500 max-width-200 mx-auto pb-20"
									data-color="#a6a6a7"
								>
									You can enjoy all our features by upgrading to pro.
								</div>
								<a href="#" class="btn btn-primary btn-lg">Upgrade</a>
							</div>
						</div>
					</div>
				</div>

				<div class="card-box pb-10 mb-10 d-none">
					<div class="h5 pd-20 mb-0">List of Faculty</div>
					<table class="	data-table table stripe hover nowrap">
						<thead>
							<tr>
								<th class="table-plus">Name</th>
								<th>Total Published Article</th>
								<th>Education</th>
								<th>Expertise</th>
								<th>Account Created</th>
								<th>Verified(?)</th>
								<th class="datatable-nosort">Actions</th>
							</tr>
						</thead>
						<tbody>
						<tr>
								<td class="table-plus">
									<div class="name-avatar d-flex align-items-center">
										<div class="avatar mr-2 flex-shrink-0">
											<img
												src="/rmo_fpms/vendors/images/photo1.jpg"
												class="border-radius-100 shadow"
												width="40"
												height="40"
												alt=""
											/>
										</div>
										<div class="txt">
											<div class="weight-600">Jennifer O. Oster</div>
										</div>
									</div>
								</td>
								<td>23</td>
								<td>Professional Degree</td>
								<td>PHP, Python</td>
								<td>19 Oct 2020</td>
								<td>
									<span
										class="badge badge-pill"
										data-bgcolor="#e7ebf5"
										data-color="#265ed7"
										>Account Verified</span
									>
								</td>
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
								<td class="table-plus">
									<div class="name-avatar d-flex align-items-center">
										<div class="avatar mr-2 flex-shrink-0">
											<img
												src="/rmo_fpms/vendors/images/photo1.jpg"
												class="border-radius-100 shadow"
												width="40"
												height="40"
												alt=""
											/>
										</div>
										<div class="txt">
											<div class="weight-600">Jennifer O. Oster</div>
										</div>
									</div>
								</td>
								<td>23</td>
								<td>Professional Degree</td>
								<td>PHP, Python</td>
								<td>19 Oct 2020</td>
								<td>
									<span
										class="badge badge-pill"
										data-bgcolor="#e7ebf5"
										data-color="#265ed7"
										>Account Verified</span
									>
								</td>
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
								<td class="table-plus">
									<div class="name-avatar d-flex align-items-center">
										<div class="avatar mr-2 flex-shrink-0">
											<img
												src="vendors/images/photo1.jpg"
												class="border-radius-100 shadow"
												width="40"
												height="40"
												alt=""
											/>
										</div>
										<div class="txt">
											<div class="weight-600">Jennifer O. Oster</div>
										</div>
									</div>
								</td>
								<td>23</td>
								<td>Professional Degree</td>
								<td>PHP, Python</td>
								<td>19 Oct 2020</td>
								<td>
									<span
										class="badge badge-pill"
										data-bgcolor="#e7ebf5"
										data-color="#265ed7"
										>Account Verified</span
									>
								</td>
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



				<div class="footer-wrap pd-20 mb-20 mt-15 card-box ">
						Faculty Profile Management System 2024
				</div>

				<div class="row mt-2 d-none">
					<div class="col-12 text-center" style="font-weight:100; font-size:0.8em">BulSU Faculty Profile Management System 2024</div>
					
				</div>
			</div>
		</div>


		<!-- js -->
		<script src="/rmo_fpms/vendors/scripts/core.js"></script>
		<script src="/rmo_fpms/vendors/scripts/script.min.js"></script>
		<script src="/rmo_fpms/vendors/scripts/process.js"></script>
		<script src="/rmo_fpms/vendors/scripts/layout-settings.js"></script>
		<script src="/rmo_fpms/src/plugins/apexcharts/apexcharts.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/jquery.dataTables.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/dataTables.bootstrap4.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/dataTables.responsive.min.js"></script>
		<script src="/rmo_fpms/src/plugins/datatables/js/responsive.bootstrap4.min.js"></script>
		<script src="/rmo_fpms/vendors/scripts/dashboard3.js"></script>

	</body>
</html>
