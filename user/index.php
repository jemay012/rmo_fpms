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
								><i class="dw dw-user1"></i> Profile Summary</a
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
								<h5 class="text-center h5 mb-0">Information</h5>
							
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
										href="?table=publications"
										role="button"
										data-toggle="dropdown"
									>
										Publications
									</a>
									<div class="dropdown-menu dropdown-menu-right">
										<a class="dropdown-item" href="?table=publications">My Publications</a>
										<a class="dropdown-item" href="#">Research Grants</a>
										<a class="dropdown-item" href="#">Intellectual Property</a>
										<a class="dropdown-item" href="#">Creative Works</a>
										<a class="dropdown-item" href="#">Professional Activities</a>
										<a class="dropdown-item" href="#">Awards</a>
									</div>
								</div>
							</div>
					<div class="h5 pd-20 mb-0">Publications</div>

					<table class="data-table table stripe hover nowrap  " id="reportgrid">
							
										<thead>
											<tr>
												<th class="table-plus">Title of Research</th>
												<th>Link</th>
												<th>Year Published</th>
											
											</tr>
										</thead>
										<tbody>
								<?php 
							
								try {
								// Create a PDO instance (connect to the database)
								// Prepare a SQL query to fetch rows based on logged-in faculty_uid
								$stmt = $conn->prepare("SELECT * FROM faculty_publications_journalarticles WHERE faculty_uid = :faculty_uid");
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
										<td>'.htmlspecialchars($row["research_title"], ENT_QUOTES, 'UTF-8').'</td>
										
										<td><a target="_blank" rel="noopener noreferrer" href="'.htmlspecialchars($row["journal_publication_link"], ENT_QUOTES, 'UTF-8').'">Link</a></td>
										<td>'.htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8').'</td>
		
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