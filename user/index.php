<?php 
session_start();

// Check if the user is already logged in by checking a session variable
if (!isset($_SESSION['faculty_uid'])) {
    // Redirect the user to the dashboard or another page
    header("Location: /rmo_fpms/login/");
    exit; // Ensure the script stops after redirection
}

if (isset($_SESSION['admin'])) {
    header("Location: /rmo_fpms/admin_dashboard/");
    exit; 
}
 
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

		<!-- header -->
		<?php 
    $baseUrl = 'http://' . $_SERVER['HTTP_HOST'] . '/rmo_fpms/'; 
    $basePath = $_SERVER['DOCUMENT_ROOT'] . '/rmo_fpms/';
    include $basePath . 'includes/header.php';
		?>
		<!-- end header -->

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

									<div class="weight-600 font-30" style="color:#a60212"><?php echo $_SESSION['name'] ?></div>
								</h4>
								<p class="font-18 max-width-600">
									Welcome to the Research Management Office! We encourage you to input and update your research works, publications, and projects. Your contributions enhance our academic community and help showcase your expertise. Let's work together to elevate your profile and impact in the field!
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
											<a href="?edit=true#profile-info" style="background-color:#a60212; color:#fff" class="btn custom-btn" style="line-height:0px;" id="editButton">
										<i class="bi bi-pencil-square"></i> Edit Details
										</a>
											';
										}
										else if($edit===1){
											echo '
											<a href="index.php#profile-info" style="background-color:#f5ab29; color:#fff" class="btn custom-btn" style="line-height:0px;" id="editButton">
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
											<span>Academic Rank: 
												<span style="font-size: 0.8em; display: inline; font-weight: 600">
													<?php if ($edit === 1): ?>
														<a href="#" data-toggle="modal" data-target="#academicModal" style="display: inline;">
															<i class="bi bi-pencil"></i> Edit Academic Rank
														</a>
													<?php endif; ?>
												</span>
											</span>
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
																if($row['faculty_academic_rank']==null){
																	if($edit === 1){
																	}
																	else{
																		echo "----------";
																	}
																}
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

										</li>
										<li>

										<span>College:
												<span style="font-size: 0.8em; display: inline;">
													<?php if ($edit === 1): ?>
														<a href="#" data-toggle="modal" data-target="#collegeModal" style="display: inline; font-weight: 600">
															<i class="bi bi-pencil"></i> Edit College
														</a>
													<?php endif; ?>
												</span>
											</span>
	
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
																if($row['faculty_college']==null){
																	if($edit === 1){
																	}
																	else{
																		echo "----------";
																	}
																}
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


										</li>
										<li>
										<span>Campus:
												<span style="font-size: 0.8em; display: inline;">
													<?php if ($edit === 1): ?>
														<a href="#" data-toggle="modal" data-target="#campusModal" style="display: inline; font-weight: 600">
															<i class="bi bi-pencil"></i> Edit Campus
														</a>
													<?php endif; ?>
												</span>
											</span>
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
																if($row['faculty_campus']==null){
																	if($edit === 1){
																	}
																	else{
																		echo "----------";
																	}
																}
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

										</li>
										<h5 class="mb-20 h5 text-black">Academic Background</h5>
										<li>
										<span>Doctorate Degree: 
											<?php if ($edit === 1): ?>
												<a href="#" onclick="openCenteredPopup('popup-edit-add_doctorate.php', 'PopupWindow', 1000, 500); return false;" style="font-size: 0.8em; display: inline;">
													<i class="bi bi-pencil"></i> Edit Doctorate Degree
												</a>
											<?php endif; ?>
											</span>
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

																		
										</li>
										<li>
										<span>Master's Degree: 
											<?php if ($edit === 1): ?>
												<a href="#" onclick="openCenteredPopup('popup-edit-add_masters.php', 'PopupWindow', 1000, 500); return false;" style="font-size: 0.8em; display: inline;">
													<i class="bi bi-pencil"></i> Edit Master's Degree
												</a>
											<?php endif; ?>
										</span>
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
										</li>
									</ul>
										</div>
										<div class="col-lg-4 col-sm-12" >
									<ul>
										<li>
										<span>Other post-graduate studies: 
											<?php if ($edit === 1): ?>
												<a href="#" onclick="openCenteredPopup('postGraduate_studies.php', 'PopupWindow', 1000, 500); return false;" style="font-size: 0.8em; display: inline;">
													<i class="bi bi-pencil"></i> Edit post-graduate studies
												</a>
											<?php endif; ?>
										</span>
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
											<span>Professional Certification/License: 
												<?php if ($edit === 1): ?>
													<a href="#" onclick="openCenteredPopup('popup-edit-add_licenseCertifications.php', 'PopupWindow', 1000, 500); return false;" style="font-size: 0.8em; display: inline;">
														<i class="bi bi-pencil"></i> Add/Edit License/Certification
													</a>
												<?php endif; ?>
											</span>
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
															</li>

					
										</li>
										
										</ul>
										</div>

										<div class="col-lg-4 col-sm-12" >
									<ul>
									<li>
									<span >Expertise:
										<span style="font-size: 0.8em; display: inline;">
											<?php if ($edit === 1): ?>
											<a href="#" data-toggle="modal" data-target="#exampleModal" style="display: inline; font-weight: 600">
											<i class="bi bi-pencil"></i> Edit expertise
											</a>
											<?php endif; ?>
										</span>
									</span>
											
													<?php 
													try {
														$stmt = $conn->prepare("SELECT division, sub_category FROM faculty_research_division WHERE faculty_uid = :faculty_uid");
														$stmt->bindParam(':faculty_uid', $faculty_uid);
														$stmt->execute();
														$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

														if ($results) {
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


											?>
												
										</li>
										<li>
										<span >Research Specialization/Subject Area:
										<span style="font-size: 0.8em; display: inline; font-weight: 600">
											<?php if ($edit === 1): ?>
											<a href="#" data-toggle="modal" data-target="#exampleModal2">
											<i class="bi bi-pencil"></i> Edit Specialization/Subject
											</a>
											<?php endif; ?>
										</span>
									</span>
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
				<div class="pd-ltr-20 xs-pd-20-10 d-none">
				<div class="min-height-200px">
				<div class="card-box pd-20 mb-30 ">
				<div class="card-box pb-10">
				<div class="col-md-12 col-sm-12 text-right pt-4">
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