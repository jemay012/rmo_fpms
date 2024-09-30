<?php 
session_start();
$faculty_uid = $_SESSION['faculty_uid'];


 
if (isset($_GET['edit']) && $_GET['edit'] === "true") {
    // Do something when edit is exactly "true"
    echo "Edit is true";
	$edit = 1;
} else {
    // Do nothing
    $edit = 0;
}
$baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/rmo_fpms/'; 

?>
<!DOCTYPE html>
<html>
	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>Faculty Profile</title>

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
				<!-- bootstrap-tagsinput css -->
				<link
				rel="stylesheet"
				type="text/css"
				href="/rmo_fpms/src/plugins/bootstrap-tagsinput/bootstrap-tagsinput.css"
			/>
		<link
			rel="stylesheet"
			type="text/css"
			href="/rmo_fpms/src/plugins/cropperjs/dist/cropper.css"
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

		<!-- Bootstrap JS (include this if not already present in your project) -->
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.7/dist/umd/popper.min.js"></script> <!--modal -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.min.js"></script>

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

		<div class="header">
			<div class="header-left">
				<div class="menu-icon bi bi-list"></div>
				<div
					class="search-toggle-icon bi bi-search"
					data-toggle="header_search"
				></div>
				<div class="header-search">
					<form>
						<div class="form-group mb-0 d-none">
							<i class="dw dw-search2 search-icon"></i>
							<input
								type="text"
								class="form-control search-input"
								placeholder="Search Here"
							/>
							<div class="dropdown">
								<a
									class="dropdown-toggle no-arrow"
									href="#"
									role="button"
									data-toggle="dropdown"
								>
									<i class="ion-arrow-down-c"></i>
								</a>
								<div class="dropdown-menu dropdown-menu-right">
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label"
											>From</label
										>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label">To</label>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="form-group row">
										<label class="col-sm-12 col-md-2 col-form-label"
											>Subject</label
										>
										<div class="col-sm-12 col-md-10">
											<input
												class="form-control form-control-sm form-control-line"
												type="text"
											/>
										</div>
									</div>
									<div class="text-right">
										<button class="btn btn-primary">Search</button>
									</div>
								</div>
							</div>
						</div>
					</form>
				</div>
			</div>
			<div class="header-right">
				<div class="dashboard-setting user-notification">
					<div class="dropdown">
						<a
							class="dropdown-toggle no-arrow"
							href="javascript:;"
							data-toggle="right-sidebar"
						>
							<i class="dw dw-settings2"></i>
						</a>
					</div>
				</div>
				<div class="user-notification">
					<div class="dropdown">
						<a
							class="dropdown-toggle no-arrow"
							href="#"
							role="button"
							data-toggle="dropdown"
						>
							<i class="icon-copy dw dw-notification"></i>
							<span class="badge notification-active"></span>
						</a>
						<div class="dropdown-menu dropdown-menu-right">
							<div class="notification-list mx-h-350 customscroll">
								<ul>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/img.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/photo1.jpg" alt="" />
											<h3>Lea R. Frith</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/photo2.jpg" alt="" />
											<h3>Erik L. Richards</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/photo3.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/photo4.jpg" alt="" />
											<h3>Renee I. Hansen</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="/rmo_fpms/vendors/images/img.jpg" alt="" />
											<h3>Vicki M. Coleman</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
								</ul>
							</div>
						</div>
					</div>
				</div>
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
							<span class="user-name">Juan Dela Cruz</span>
						</a>
						<div
							class="dropdown-menu dropdown-menu-right dropdown-menu-icon-list"
						>
							<a class="dropdown-item" href="profile.html"
								><i class="dw dw-user1"></i> Profile</a
							>
							<a class="dropdown-item" href="profile.html"
								><i class="dw dw-settings2"></i> Setting</a
							>
							<a class="dropdown-item" href="faq.html"
								><i class="dw dw-help"></i> Help</a
							>
							
							<a class="dropdown-item" href="<?php echo htmlspecialchars($baseUrl . 'login/toLogout.php'); ?>"
								><i class="dw dw-logout"></i> Log Out</a
							>
						</div>
					</div>
				</div>

			</div>
		</div>

		<div class="right-sidebar">
			<div class="sidebar-title">
				<h3 class="weight-600 font-16 text-blue">
					Layout Settings
					<span class="btn-block font-weight-400 font-12"
						>User Interface Settings</span
					>
				</h3>
				<div class="close-sidebar" data-toggle="right-sidebar-close">
					<i class="icon-copy ion-close-round"></i>
				</div>
			</div>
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
						<a
							href="javascript:void(0);"
							class="btn btn-outline-primary header-dark"
							>Alab BulSU</a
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
							>Alab BulSU</a
						>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu Dropdown Icon</h4>
					<div class="sidebar-radio-group pb-10 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-1"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-1"
								checked=""
							/>
							<label class="custom-control-label" for="sidebaricon-1"
								><i class="fa fa-angle-down"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-2"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-2"
							/>
							<label class="custom-control-label" for="sidebaricon-2"
								><i class="ion-plus-round"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebaricon-3"
								name="menu-dropdown-icon"
								class="custom-control-input"
								value="icon-style-3"
							/>
							<label class="custom-control-label" for="sidebaricon-3"
								><i class="fa fa-angle-double-right"></i
							></label>
						</div>
					</div>

					<h4 class="weight-600 font-18 pb-10">Menu List Icon</h4>
					<div class="sidebar-radio-group pb-30 mb-10">
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-1"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-1"
								checked=""
							/>
							<label class="custom-control-label" for="sidebariconlist-1"
								><i class="ion-minus-round"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-2"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-2"
							/>
							<label class="custom-control-label" for="sidebariconlist-2"
								><i class="fa fa-circle-o" aria-hidden="true"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-3"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-3"
							/>
							<label class="custom-control-label" for="sidebariconlist-3"
								><i class="dw dw-check"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-4"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-4"
								checked=""
							/>
							<label class="custom-control-label" for="sidebariconlist-4"
								><i class="icon-copy dw dw-next-2"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-5"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-5"
							/>
							<label class="custom-control-label" for="sidebariconlist-5"
								><i class="dw dw-fast-forward-1"></i
							></label>
						</div>
						<div class="custom-control custom-radio custom-control-inline">
							<input
								type="radio"
								id="sidebariconlist-6"
								name="menu-list-icon"
								class="custom-control-input"
								value="icon-list-style-6"
							/>
							<label class="custom-control-label" for="sidebariconlist-6"
								><i class="dw dw-next"></i
							></label>
						</div>
					</div>

					<div class="reset-options pt-30 text-center">
						<button class="btn btn-danger" id="reset-settings">
							Reset Settings
						</button>
					</div>
				</div>
			</div>
		</div>
<!-- sidebar -->

<?php require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/includes/sidebar_u.php"; ?>
<!-- end sidebar-->
<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
					<div class="card-box pd-20  mb-30">
						<div class="row align-items-center">
							<div class="col-md-4">
								<img src="/rmo_fpms/vendors/images/banner-img.png" alt="" />
							</div>
							<div class="col-md-8">

								<h4 class="font-20 weight-500 mb-10 ">
									Welcome!
									<div class="weight-600 font-30 text-blue"><?php echo $_SESSION['name'] . $faculty_uid ?></div>
								</h4>
								<p class="font-18 max-width-600">
									Dummy text, also known as filler text, is a sequence of Latin words that are used as a placeholder in graphic and typographic design. It is often used to demonstrate the look and feel of a design, such as a website, brochure, or book, without having to worry about the actual content.
								</p>
							</div>
						</div>
					</div>
					<div class="row">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12 mb-30">
							<div class="pd-20 card-box height-100-p">
								<div class="profile-photo d-none">
									<a
										href="modal"
										data-toggle="modal"
										data-target="#modal"
										class="edit-avatar"
										><i class="fa fa-pencil"></i
									></a>
									<img
										src="/rmo_fpms/vendors/images/photo1.jpg"
										alt=""
										class="avatar-photo"
									/>
									<div
										class="modal fade"
										id="modal"
										tabindex="-1"
										role="dialog"
										aria-labelledby="modalLabel"
										aria-hidden="true"
									>
										<div
											class="modal-dialog modal-dialog-centered"
											role="document"
										>
											<div class="modal-content">
												<div class="modal-body pd-5">
													<div class="img-container">
														<img
															id="image"
															src="/rmo_fpms/vendors/images/photo2.jpg"
															alt="Picture"
														/>
													</div>
												</div>
												<div class="modal-footer">
													<input
														type="submit"
														value="Update"
														class="btn btn-primary"
													/>
													<button
														type="button"
														class="btn btn-default"
														data-dismiss="modal"
													>
														Close
													</button>
												</div>
											</div>
										</div>
									</div>
								</div>
								<h5 class="text-center h5 mb-0">Personal Information</h5>
							
								<div class="profile-info" id="profile-info">	
									<div class="row">
									<div class="col-12 d-flex justify-content-end">
										<span class="input-group-btn">
										<?php if($edit===0){
											echo '
											<a href="?edit=true#profile-info" class="btn btn-info custom-btn" style="line-height:0px;" id="editButton">
										<i class="bi bi-pencil-square"></i> Edit Details
										</a>
											';
										}
										else if($edit===1){
											echo '
											<a href="index.php#profile-info" class="btn btn-primary custom-btn" style="line-height:0px;" id="editButton">
											<i class="bi bi-pencil-square"></i> Done
											</a>
											';
										}
										?>
									</span>
										</div>
										<div class="col-12 d-none">
											<h5 class="mb-20 h5 text-black">My Information</h5> 
										</div>
										
									</div>
									<div class="row">
										
									<div class="col-lg-4 col-sm-12">
									<ul>
								
										<li>
											<span >Academic Rank:</span>
											<?php 
													require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT faculty_academic_rank FROM faculty_users WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {
																echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['faculty_academic_rank']) . "</div>";
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													?>
											<?php if ($edit === 1){
												echo '<a href="#" data-toggle="modal" data-target="#academicModal">'. "Edit Academic Rank".' </a>';
																		} 
											?>
										</li>
										<li>
										<span >College</span>
										<?php 
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT faculty_college FROM faculty_users WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {
																echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['faculty_college']) . "</div>";
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													?>

											<?php if ($edit === 1){
												echo '<a href="#" data-toggle="modal" data-target="#collegeModal">'. "Edit College".' </a>';
																		} ?>
										</li>
										<li>
										<span >Campus</span>
										<?php 
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT faculty_campus FROM faculty_users WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {
															// Loop through and display each row in the table
															foreach ($results as $row) {
																echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['faculty_campus']) . "</div>";
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													?>
											<?php if ($edit === 1){
												echo '<a href="#" data-toggle="modal" data-target="#campusModal">'. "Edit Campus".' </a>';
																		} ?>
										</li>
										<h5 class="mb-20 h5 text-black">Academic Background</h5>
										<li>
										<span >Doctorate Degree:</span>
										<?php 
												$faculty_uid = $_SESSION['faculty_uid'];
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT * FROM faculty_academicbackground_doctorate WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {

																echo '
																<span style="font-weight:500; font-size:14px;">' . htmlspecialchars($row["title_of_degree_course"]) . '</span>
																<span style="font-weight:500; font-size:12px;">' . htmlspecialchars($row["university_name"]) . '</span>
																  <hr style="width: 50%; ">
															';
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													
										
													?>
											<?php if ($edit === 1){
													
												echo '<a href="#" onclick="openCenteredPopup(\'popup-edit-add_doctorate.php\', \'PopupWindow\', 1000, 500); return false;">Add/Edit Doctorate</a>';
												}
											?>
																		
										</li>
										<li>
										<span >Master's Degree:</span>
										<?php 
												$faculty_uid = $_SESSION['faculty_uid'];
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT * FROM faculty_academicbackground_masters WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {

																echo '
																<span style="font-weight:500; font-size:14px;">' . htmlspecialchars($row["title_of_degree_course"]) . '</span>
																<span style="font-weight:500; font-size:12px;">' . htmlspecialchars($row["university_name"]) . '</span>
																  <hr style="width: 50%; ">
															';
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													
										
													?>
											<?php if ($edit === 1){
													
												echo '<a href="#" onclick="openCenteredPopup(\'popup-edit-add_masters.php\', \'PopupWindow\', 1000, 500); return false;">Add/Edit Master\'s</a>';
												}
											?>
										</li>
									</ul>
										</div>
										<div class="col-lg-4 col-sm-12" >
									<ul>
										<li>
										<span >Other post-graduate studies:</span>

										<?php 
												$faculty_uid = $_SESSION['faculty_uid'];
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT * FROM faculty_academicbackground_otherstudies WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {

																echo '
																<span style="font-weight:500; font-size:14px;">' . htmlspecialchars($row["title_of_degree_course"]) . '</span>
																<span style="font-weight:500; font-size:12px;">' . htmlspecialchars($row["university_name"]) . '</span>
																  <hr style="width: 50%; ">
															';
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													
										
													?>

											<?php 
											if ($edit === 1) {
												echo '<a href="#" onclick="openCenteredPopup(\'postGraduate_studies.php\', \'PopupWindow\', 1000, 500); return false;">Add/Edit Post-Graduate Studies</a>';
											}
											?>
												<script>
													function openCenteredPopup(url, title, width, height) {
														const left = (screen.width / 2) - (width / 2);
														const top = (screen.height / 2) - (height / 2);
														const popup = window.open(url, title, `width=${width},height=${height},top=${top},left=${left},scrollbars=yes,resizable=yes`);

														// Refresh the parent window when the popup is closed
														const refreshParent = setInterval(function() {
															if (popup.closed) {
																clearInterval(refreshParent);
																window.location.reload(); // Refresh the parent window
															}
														}, 500);

														// Refresh parent on popup blur (minimize)
														popup.addEventListener('blur', function() {
															window.location.reload(); // Refresh the parent window
														});
													}
												</script>
										</li>
										<li>
										<span >Professional Certification/License:</span>
													<?php 

																	//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
																	try {
																		// Create a PDO instance (connect to the database)
																		// Prepare a SQL query to fetch rows based on logged-in faculty_uid
																		$stmt = $conn->prepare("SELECT * FROM faculty_licenseCertification WHERE faculty_uid = :faculty_uid");
																		// Bind the logged-in faculty UID to the SQL query
																		$stmt->bindParam(':faculty_uid', $faculty_uid);
																		// Execute the query
																		$stmt->execute();
																		// Fetch all the results as an associative array
																		$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

																		// Check if any results were returned
																		if ($results) {
																			// Loop through and display each row in the table
																			foreach ($results as $row) {
																				echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['certificationLicense']) . "</div>";
																			}
																		} else {
																			// No results found for the current faculty_uid
																			if ($edit === 1){
																			}
																			else{
																				echo "----------";
																			}
																				
																		}
																	} catch (PDOException $e) {
																		// Display error message if something goes wrong
																		echo "Error: " . $e->getMessage();
																	}
																	?>
																	<?php if ($edit === 1){
																			
																			echo '<a href="#" onclick="openCenteredPopup(\'popup-edit-add_licenseCertifications.php\', \'PopupWindow\', 1000, 500); return false;">Add/Edit License/Certification\'s</a>';
																			}
																		?>
															</li>

					
										</li>
										
										</ul>
										</div>

										<div class="col-lg-4 col-sm-12" >
									<ul>
									<li>
									<span >Expertise:</span>

													<?php 
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT division, sub_category FROM faculty_research_division WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {
																echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['sub_category']) . "</div>";
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													try {// Fetch divisions and subcategories from the database
														$query = $conn->query("SELECT division, subcategories FROM category_research_division ORDER BY division, subcategories");
														$results = $query->fetchAll(PDO::FETCH_ASSOC);
														
														// Initialize the array to hold divisions and their subcategories
														$divisions2 = [];
														
														// Populate the array with data from the database
														foreach ($results as $row) {
															$division2 = $row['division'];
															$subcategory2 = $row['subcategories'];
														
															// If the division key doesn't exist, create it
															if (!isset($divisions2[$division2])) {
																$divisions2[$division2] = [];
															}
														
															// Add the subcategory to the division
															$divisions2[$division2][] = $subcategory2;
														}
														
														// Get faculty UID (for demonstration, hardcoded here; you may want to get this from session or input)
														$faculty_uid = $_SESSION['faculty_uid']; // Replace with actual UID retrieval
														
														// Retrieve existing selections from the database
														$existing_subcategories2 = [];
														$sql = "SELECT division, sub_category FROM faculty_research_division WHERE faculty_uid = :faculty_uid";
														$stmt = $conn->prepare($sql);
														$stmt->bindParam(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
														$stmt->execute();
														$results2 = $stmt->fetchAll(PDO::FETCH_ASSOC);
														
														foreach ($results2 as $row) {
															$division2 = $row['division'];
															$subcategory2 = $row['sub_category'];
															if (!isset($existing_subcategories2[$division2])) {
																$existing_subcategories2[$division2] = [];
															}
															$existing_subcategories2[$division2][] = $subcategory2;
														}
														
														// Close the connection
														//$conn = null;

																
														
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}

													// Close the database connection
													//$conn = null;
													?>
											
											<?php 
											if ($edit === 1){
												echo '<a href="#" data-toggle="modal" data-target="#exampleModal">'. "Add Expertise".' </a>';
											}

											?>
												
										</li>
										<li>
										<span >Research Specialization/Subject Area:</span>
				
											<?php 
													//require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
													try {
														// Create a PDO instance (connect to the database)
														// Prepare a SQL query to fetch rows based on logged-in faculty_uid
														$stmt = $conn->prepare("SELECT division, sub_category FROM faculty_research_specialization WHERE faculty_uid = :faculty_uid");
														// Bind the logged-in faculty UID to the SQL query
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														// Execute the query
														$stmt->execute();
														// Fetch all the results as an associative array
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														// Check if any results were returned
														if ($results) {

															// Loop through and display each row in the table
															foreach ($results as $row) {
																echo "<div style='margin-bottom: 5px;'>" . htmlspecialchars($row['sub_category']) . "</div>";
															}
														} else {
															// No results found for the current faculty_uid
															if ($edit === 1){
															}
															else{
																echo "----------";
															}
																
														}
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													try {// Fetch divisions and subcategories from the database
														$query = $conn->query("SELECT category, subcategories FROM category_research_specialization ORDER BY category, subcategories");
														$results = $query->fetchAll(PDO::FETCH_ASSOC);
														
														// Initialize the array to hold divisions and their subcategories
														$divisions = [];
														
														// Populate the array with data from the database
														foreach ($results as $row) {
															$division = $row['category'];
															$subcategory = $row['subcategories'];
														
															// If the division key doesn't exist, create it
															if (!isset($divisions[$division])) {
																$divisions[$division] = [];
															}
														
															// Add the subcategory to the division
															$divisions[$division][] = $subcategory;
														}
														
													
														$faculty_uid = $_SESSION['faculty_uid']; // Replace with actual UID retrieval
														
														// Retrieve existing selections from the database
														$existing_subcategories = [];
														$sql = "SELECT division, sub_category FROM faculty_research_specialization WHERE faculty_uid = :faculty_uid";
														$stmt = $conn->prepare($sql);
														$stmt->bindValue(':faculty_uid', $faculty_uid, PDO::PARAM_STR);
														$stmt->execute();
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
														
														foreach ($results as $row) {
															$division = $row['division'];
															$subcategory = $row['sub_category'];
															if (!isset($existing_subcategories[$division])) {
																$existing_subcategories[$division] = [];
															}
															$existing_subcategories[$division][] = $subcategory;
														}
														
														// Close the connection
														//$conn = null;

																
														
													} catch (PDOException $e) {
														// Display error message if something goes wrong
														echo "Error: " . $e->getMessage();
													}
													?>

											<?php 
											if ($edit === 1){
												echo '<a href="#" data-toggle="modal" data-target="#exampleModal2">'. "Add Specialization".' </a>';
											}

											?>
										</li>
										</ul>
										</div>
										

								
									</div>
								</div>

								     
								     <div class="input-group justify-content-end">
								     </div>
								<div class="profile-social d-none" >
									<h5 class="mb-20 h5 text-blue">Social Links</h5>
									<ul class="clearfix">
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#3b5998"
												data-color="#ffffff"
												><i class="fa fa-facebook"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#1da1f2"
												data-color="#ffffff"
												><i class="fa fa-twitter"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#007bb5"
												data-color="#ffffff"
												><i class="fa fa-linkedin"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#f46f30"
												data-color="#ffffff"
												><i class="fa fa-instagram"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#c32361"
												data-color="#ffffff"
												><i class="fa fa-dribbble"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#3d464d"
												data-color="#ffffff"
												><i class="fa fa-dropbox"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#db4437"
												data-color="#ffffff"
												><i class="fa fa-google-plus"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#bd081c"
												data-color="#ffffff"
												><i class="fa fa-pinterest-p"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#00aff0"
												data-color="#ffffff"
												><i class="fa fa-skype"></i
											></a>
										</li>
										<li>
											<a
												href="#"
												class="btn"
												data-bgcolor="#00b489"
												data-color="#ffffff"
												><i class="fa fa-vine"></i
											></a>
										</li>
									</ul>
								</div>
								<div class="profile-skills d-none">
									<h5 class="mb-20 h5 text-blue">Key Skills</h5>
									<h6 class="mb-5 font-14">HTML</h6>
									<div class="progress mb-20" style="height: 6px">
										<div
											class="progress-bar"
											role="progressbar"
											style="width: 90%"
											aria-valuenow="0"
											aria-valuemin="0"
											aria-valuemax="100"
										></div>
									</div>
									<h6 class="mb-5 font-14">Css</h6>
									<div class="progress mb-20" style="height: 6px">
										<div
											class="progress-bar"
											role="progressbar"
											style="width: 70%"
											aria-valuenow="0"
											aria-valuemin="0"
											aria-valuemax="100"
										></div>
									</div>
									<h6 class="mb-5 font-14">jQuery</h6>
									<div class="progress mb-20" style="height: 6px">
										<div
											class="progress-bar"
											role="progressbar"
											style="width: 60%"
											aria-valuenow="0"
											aria-valuemin="0"
											aria-valuemax="100"
										></div>
									</div>
									<h6 class="mb-5 font-14">Bootstrap</h6>
									<div class="progress mb-20" style="height: 6px">
										<div
											class="progress-bar"
											role="progressbar"
											style="width: 80%"
											aria-valuenow="0"
											aria-valuemin="0"
											aria-valuemax="100"
										></div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-xl-8 col-lg-8 col-md-8 col-sm-12 mb-30 d-none">
							<div class="card-box height-100-p overflow-hidden">
								<div class="profile-tab height-100-p">
									<div class="tab height-100-p">
										<ul class="nav nav-tabs customtab" role="tablist">
											<li class="nav-item">
												<a
													class="nav-link active"
													data-toggle="tab"
													href="#timeline"
													role="tab"
													>Published Article</a
												>
											</li>
											<li class="nav-item d-none">
												<a
													class="nav-link"
													data-toggle="tab"
													href="#tasks"
													role="tab"
													>Tasks</a
												>
											</li>
											<li class="nav-item">
												<a
													class="nav-link"
													data-toggle="tab"
													href="#setting"
													role="tab"
													>Update Personal Information</a
												>
											</li>
										</ul>
										<div class="tab-content">
											<!-- Timeline Tab start -->
											<div
												class="tab-pane fade show active"
												id="timeline"
												role="tabpanel"
											>
											
												<div class="pd-0">

																	<!-- add task popup start -->
																	<div
																	class="modal fade customscroll"
																	id="task-add"
																	tabindex="-1"
																	role="dialog"
																	>
																	<div
																		class="modal-dialog modal-dialog-centered"
																		role="document"
																	>
																		<div class="modal-content">
																			<div class="modal-header">
																				<h5
																					class="modal-title"
																					id="exampleModalLongTitle"
																				>
																					Add Research/Article
																				</h5>
																				<button
																					type="button"
																					class="close"
																					data-dismiss="modal"
																					aria-label="Close"
																					data-toggle="tooltip"
																					data-placement="bottom"
																					title=""
																					data-original-title="Close Modal"
																				>
																					<span aria-hidden="true">&times;</span>
																				</button>
																			</div>
																			<div class="modal-body pd-0">
																				<div class="task-list-form">
																					<ul>
																						<li>
																							<form action="processAddResearch.php " method="post">
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Title: </label
																									>
																									<div class="col-md-8">
																										<input
																											type="text"
																											class="form-control"
																										/>
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Co-Authors: </label
																									>
																								
																									<div class="col-md-8">
																										<input
																										style="width:100%; font-size:0.5em"
																										type="text"
																										class="form-control date-picker"
																										data-role="tagsinput"
																										placeholder="Use comma (,) as separator if multiple authors"
																										value="Sample N. Name"
																										name="name"
																									/>
																									
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Publication date: </label
																									>
																									<div class="col-md-8">
																										<input
																											type="text"
																											class="form-control date-picker"
																										/>
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Volume: </label
																									>
																									<div class="col-md-8">
																										<input
																											type="text"
																											class="form-control"
																										/>
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Issue: </label
																									>
																									<div class="col-md-8">
																										<input
																											type="text"
																											class="form-control"
																										/>
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>Abstract: </label
																									>
																									<div class="col-md-8">
																										<textarea
																											type="text"
																											class="form-control"
																										></textarea>
																									</div>
																								</div>
																								<div class="form-group row">
																									<label class="col-md-4"
																										>PDF Attachment: </label
																									>
																									<div class="col-md-8">
																										<input
																											type="file"
																											class="form-control"
																										/>
																									</div>
																								</div>

																								<div class="form-group row d-none">
																									<label class="col-md-4"
																										>Assigned to</label
																									>
																									<div class="col-md-8">
																										<select
																											class="selectpicker form-control"
																											data-style="btn-outline-primary"
																											title="Not Chosen"
																											multiple=""
																											data-selected-text-format="count"
																											data-count-selected-text="{0} people selected"
																										>
																											<option>Ferdinand M.</option>
																											<option>Don H. Rabon</option>
																											<option>Ann P. Harris</option>
																											<option>
																												Katie D. Verdin
																											</option>
																											<option>
																												Christopher S. Fulghum
																											</option>
																											<option>
																												Matthew C. Porter
																											</option>
																										</select>
																									</div>
																								</div>
																								<div class="form-group row mb-0 d-none">
																									<label class="col-md-4"
																										>Due Date</label
																									>
																									<div class="col-md-8">
																										<input
																											type="text"
																											class="form-control date-picker"
																										/>
																									</div>
																								</div>
																								<div class="modal-footer">
																				<button
																					type="submit"
																					class="btn btn-primary"
																				>
																					Add
																				</button>
																				<button
																					type="button"
																					class="btn btn-secondary"
																					data-dismiss="modal"
																				>
																					Close
																				</button>
																			</div>
																							</form>
																						</li>
																					</ul>
																				</div>

																			</div>

																		</div>
																	</div>
																	</div>
																	<!-- add task popup End -->
													<div class="profile-timeline">
														<div class="row">
															<div class="col-md-4 ml-auto">
															  <a href="task-add" data-toggle="modal" data-target="#task-add" class="pull-right bg-light-blue btn text-blue weight-500">
															    <i class="ion-plus-round"></i> Add article/research
															  </a>
															</div>
														     </div>
														     <div class="row">
															<div class="pd-10 height-100-p">
																<div class="list-group">
																	<div class="list-group-item list-group-item-action flex-column align-items-start">
																		<h5 class="mb-1 h5 color-black"><a href="#">Sample Research Title</a></h5>
																		<div class="pb-1">
																			<small class="weight-500 " style="color:#006621">Co-Authors: Juan Dela Cruz, FH Alhosani, SZ Ahmad</small>
																			<small class="weight-500 " style="color:#006621"> | West Science Business and Management </small>
																		</div>
																		<p class="mb-1 font-14">
																			Dummy text, also known as filler text, is a sequence of Latin words that are used as a placeholder in graphic and typographic design. It is often used to demonstrate the look and feel of a design, such as a website, brochure, or book, without having to worry about the actual content.
																		</p>
																		<small class="d-none">Date Published: January 01, 2024</small>
																	</div>	
																											
																</div>
															</div>
															<div class="pd-10 height-100-p">
																<div class="list-group">
																	<div class="list-group-item list-group-item-action flex-column align-items-start">
																		<h5 class="mb-1 h5 color-black"><a href="#">Sample Research Title</a></h5>
																		<div class="pb-1">
																			<small class="weight-500 " style="color:#006621">Authors: Juan Dela Cruz, FH Alhosani, SZ Ahmad</small>
																			<small class="weight-500 " style="color:#006621"> | West Science Business and Management </small>
																		</div>
																		<p class="mb-1 font-14">
																			Dummy text, also known as filler text, is a sequence of Latin words that are used as a placeholder in graphic and typographic design. It is often used to demonstrate the look and feel of a design, such as a website, brochure, or book, without having to worry about the actual content.
																		</p>
																		<small class="d-none">Date Published: January 01, 2024</small>
																	</div>	
																											
																</div>
															</div>
													  </div>
													  


													</div>
												</div>
											</div>
											<!-- Timeline Tab End -->
											<!-- Tasks Tab start -->
											<div class="tab-pane fade d-none" id="tasks" role="tabpanel">
												<div class="pd-20 profile-task-wrap">
													<div class="container pd-0">
														<!-- Open Task start -->
														<div class="task-title row align-items-center">
															<div class="col-md-8 col-sm-12">
																<h5>Open Tasks (4 Left)</h5>
															</div>
															<div class="col-md-4 col-sm-12 text-right">
																<a
																	href="task-add"
																	data-toggle="modal"
																	data-target="#task-add"
																	class="bg-light-blue btn text-blue weight-500"
																	><i class="ion-plus-round"></i> Add</a
																>
															</div>
														</div>
														<div class="profile-task-list pb-30">
															<ul>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-1"
																		/>
																		<label
																			class="custom-control-label"
																			for="task-1"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet, consectetur
																	adipisicing elit. Id ea earum.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2019</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-2"
																		/>
																		<label
																			class="custom-control-label"
																			for="task-2"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2019</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-3"
																		/>
																		<label
																			class="custom-control-label"
																			for="task-3"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet, consectetur
																	adipisicing elit.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2019</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-4"
																		/>
																		<label
																			class="custom-control-label"
																			for="task-4"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet. Id ea earum.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2019</span>
																		</div>
																	</div>
																</li>
															</ul>
														</div>
														<!-- Open Task End -->
														<!-- Close Task start -->
														<div class="task-title row align-items-center">
															<div class="col-md-12 col-sm-12">
																<h5>Closed Tasks</h5>
															</div>
														</div>
														<div class="profile-task-list close-tasks">
															<ul>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-close-1"
																			checked=""
																			disabled=""
																		/>
																		<label
																			class="custom-control-label"
																			for="task-close-1"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet, consectetur
																	adipisicing elit. Id ea earum.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2018</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-close-2"
																			checked=""
																			disabled=""
																		/>
																		<label
																			class="custom-control-label"
																			for="task-close-2"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2018</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-close-3"
																			checked=""
																			disabled=""
																		/>
																		<label
																			class="custom-control-label"
																			for="task-close-3"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet, consectetur
																	adipisicing elit.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2018</span>
																		</div>
																	</div>
																</li>
																<li>
																	<div
																		class="custom-control custom-checkbox mb-5"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="task-close-4"
																			checked=""
																			disabled=""
																		/>
																		<label
																			class="custom-control-label"
																			for="task-close-4"
																		></label>
																	</div>
																	<div class="task-type">Email</div>
																	Lorem ipsum dolor sit amet. Id ea earum.
																	<div class="task-assign">
																		Assigned to Ferdinand M.
																		<div class="due-date">
																			due date <span>22 February 2018</span>
																		</div>
																	</div>
																</li>
															</ul>
														</div>
														<!-- Close Task start -->
														
													</div>
												</div>
											</div>
											<!-- Tasks Tab End -->
											<!-- Setting Tab start -->
											<div
												class="tab-pane fade height-100-p"
												id="setting"
												role="tabpanel"
											>
												<div class="profile-setting">
													<form>
														<ul class="profile-edit-list row">
															<li class="weight-500 col-md-12">
																<h4 class="text-blue h5 mb-20">
																	Edit Your Personal Setting
																</h4>
																<div class="form-group">
																	<label>Full Name</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		value="Juan Dela Cruz"
																	/>
																</div>
																<div class="form-group">
																	<label>Academic Rank</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		value="Professor I"
																	/>
																</div>
																<div class="form-group">
																	<label>College/Campus</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		value="College of Science"
																	/>
																</div>
																<div class="form-group">
																	<label>Affiliation	</label> <small>(Separate Using "," e.g. Affiliation1, Affiliation2)</small>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		value="Professor of Physics, Princeton University"
																	/>
																</div>
																<div class="form-group">
																	<label>Area of Interest	</label> <small>(Separate Using "," e.g. Area of interest1, Area of interest2)</small>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		value="General relativity, unified field theory"
																	/>
																</div>
																<div class="form-group">
																	<label>Email</label>
																	<input
																		class="form-control form-control-lg"
																		type="email"
																		value="juandelacruz@bulsu.edu.ph"
																	/>
																</div>
																<div class="form-group d-none">
																	<label>Date of birth</label>
																	<input
																		class="form-control form-control-lg date-picker"
																		type="text"
																	/>
																</div>
																<div class="form-group d-none">
																	<label>Gender</label>
																	<div class="d-flex">
																		<div
																			class="custom-control custom-radio mb-5 mr-20"
																		>
																			<input
																				type="radio"
																				id="customRadio4"
																				name="customRadio"
																				class="custom-control-input"
																			/>
																			<label
																				class="custom-control-label weight-400"
																				for="customRadio4"
																				>Male</label
																			>
																		</div>
																		<div
																			class="custom-control custom-radio mb-5"
																		>
																			<input
																				type="radio"
																				id="customRadio5"
																				name="customRadio"
																				class="custom-control-input"
																			/>
																			<label
																				class="custom-control-label weight-400"
																				for="customRadio5"
																				>Female</label
																			>
																		</div>
																	</div>
																</div>
																<div class="form-group d-none">
																	<label>Country</label>
																	<select
																		class="selectpicker form-control form-control-lg"
																		data-style="btn-outline-secondary btn-lg"
																		title="Not Chosen"
																	>
																		<option>United States</option>
																		<option>India</option>
																		<option>United Kingdom</option>
																	</select>
																</div>
																<div class="form-group">
																	<label>Highest Education Attainment</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																	/>
																</div>
																

																<div class="form-group">
																	<div
																		class="custom-control custom-checkbox mb-5 d-none"
																	>
																		<input
																			type="checkbox"
																			class="custom-control-input"
																			id="customCheck1-1"
																		/>
																		<label
																			class="custom-control-label weight-400"
																			for="customCheck1-1"
																			>I agree to receive notification
																			emails</label
																		>
																	</div>
																</div>
																<div class="form-group mb-0">
																	<input
																		type="submit"
																		class="btn btn-primary"
																		value="Update Information"
																	/>
																</div>
															</li>
															<li class="weight-500 col-md-6 d-none">
																<h4 class="text-blue h5 mb-20">
																	Edit Social Media links
																</h4>
																<div class="form-group">
																	<label>Facebook URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Twitter URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Linkedin URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Instagram URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Dribbble URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Dropbox URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Google-plus URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Pinterest URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Skype URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group">
																	<label>Vine URL:</label>
																	<input
																		class="form-control form-control-lg"
																		type="text"
																		placeholder="Paste your link here"
																	/>
																</div>
																<div class="form-group mb-0">
																	<input
																		type="submit"
																		class="btn btn-primary"
																		value="Save & Update"
																	/>
																</div>
															</li>
														</ul>
													</form>
												</div>
											</div>
											<!-- Setting Tab End -->
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
				
				<div class="card-box pd-20 mb-30">
				<div class="card-box pb-10">
				<div class="col-md-12 col-sm-12 text-right pt-2">
								<div class="dropdown">
									<a
										class="btn btn-primary dropdown-toggle"
										href="#"
										role="button"
										data-toggle="dropdown"
									>
										Research Areas of Expertise
									</a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="#">Research Specialization/Subject Area</a>
										<a class="dropdown-item" href="#">My Publications</a>
										<a class="dropdown-item" href="#">Research Grants</a>
										<a class="dropdown-item" href="#">Intellectual Property</a>
										<a class="dropdown-item" href="#">Creative Works</a>
									</div>
								</div>
							</div>
					<div class="h5 pd-20 mb-0">Research Areas of Expertise</div>

					<table class="	data-table table stripe hover">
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
						</tbody>
					</table>
				</div>
			
					</div>
				<div class="footer-wrap pd-20 mb-20 card-box">
Faculty Profile Management System 2024
				</div>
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
    <?php require 'modal/Expertise.php'; ?>

	<?php require 'modal/specialization.php'; ?>

	<?php require 'modal/academicRank.php'; ?>
	
	<?php require 'modal/campus.php'; ?>

	<?php require 'modal/college.php'; ?>


<!-- end modal -->


		<!-- js -->
		<script src="/rmo_fpms/vendors/scripts/core.js"></script>
		<script src="/rmo_fpms/vendors/scripts/script.min.js"></script>
		<script src="/rmo_fpms/vendors/scripts/process.js"></script>
		<script src="/rmo_fpms/vendors/scripts/layout-settings.js"></script>
		<script src="/rmo_fpms/src/plugins/cropperjs/dist/cropper.js"></script>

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
		
		

		<!-- bootstrap-tagsinput js -->
		<script src="/rmo_fpms/src/plugins/bootstrap-tagsinput/bootstrap-tagsinput.js"></script>
		<script>
			window.addEventListener("DOMContentLoaded", function () {
				var image = document.getElementById("image");
				var cropBoxData;
				var canvasData;
				var cropper;

				$("#modal")
					.on("shown.bs.modal", function () {
						cropper = new Cropper(image, {
							autoCropArea: 0.5,
							dragMode: "move",
							aspectRatio: 3 / 3,
							restore: false,
							guides: false,
							center: false,
							highlight: false,
							cropBoxMovable: false,
							cropBoxResizable: false,
							toggleDragModeOnDblclick: false,
							ready: function () {
								cropper.setCropBoxData(cropBoxData).setCanvasData(canvasData);
							},
						});
					})
					.on("hidden.bs.modal", function () {
						cropBoxData = cropper.getCropBoxData();
						canvasData = cropper.getCanvasData();
						cropper.destroy();
					});
			});
		</script>

	</body>
</html>

<?php
$conn = null;
?>