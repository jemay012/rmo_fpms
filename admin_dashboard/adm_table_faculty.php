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

		<div class="header">
			<div class="header-left">
				<div class="menu-icon bi bi-list"></div>
				<div
					class="search-toggle-icon bi bi-search"
					data-toggle="header_search"
				></div>
				<div class="header-search">
					<form>
						<div class="form-group mb-0">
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
				<div class="dashboard-setting user-notification d-none">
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
				<div class="user-notification d-none">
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
											<img src="vendors/images/img.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="vendors/images/photo1.jpg" alt="" />
											<h3>Lea R. Frith</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="vendors/images/photo2.jpg" alt="" />
											<h3>Erik L. Richards</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="vendors/images/photo3.jpg" alt="" />
											<h3>John Doe</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="vendors/images/photo4.jpg" alt="" />
											<h3>Renee I. Hansen</h3>
											<p>
												Lorem ipsum dolor sit amet, consectetur adipisicing
												elit, sed...
											</p>
										</a>
									</li>
									<li>
										<a href="#">
											<img src="vendors/images/img.jpg" alt="" />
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
								<img src="vendors/images/photo1.jpg" alt="" />
							</span>
							<span class="user-name">Adminstrator</span>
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
							<a class="dropdown-item" href="login.html"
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

		<?php require "includes/sidebar.php"; ?>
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
										Information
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
												<table class="data-table-export	 table stripe hover ">

													<thead>
														<tr>
															<th class="table-plus ">Faculty ID</th>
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
														<td><a href="printable.php" target="_blank">'.htmlspecialchars($row['faculty_first_name']." ".$row['faculty_middle_name']." ".$row['faculty_last_name']).'</a></td>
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
															<th class="table-plus datatable-nosort">Faculty ID</th>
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
														<td>'.htmlspecialchars($row['faculty_first_name']).'</td>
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
																			<li>'.$row2['title_of_degree_course'].'
																			<ul>
																			<li style="list-style: inside;">'.$row2['university_name'].'</li>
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

															'</td>
														<td>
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
													echo '<table class="data-table table stripe hover ">
												
												<thead>
													<tr>
														<th class="table-plus datatable-nosort">Faculty name</th>
														
														<th>Expertise</th>
														<th>Actions</th>
													</tr>
												</thead>
												<tbody>
												<tr>
										<td>Dela Cruz, Jeremy C.</td>
										<td> 
				
										Expertise 1
										Expertise 2
				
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
											</table>';
												}
												else if($_GET['c']==='s'){
													echo '<table class="data-table table stripe hover ">
												
												<thead>
													<tr>
														<th class="table-plus datatable-nosort">Faculty name</th>
														
														<th>Expertise</th>
														<th>Actions</th>
													</tr>
												</thead>
												<tbody>
												<tr>
										<td>Dela Cruz, Jeremy C.</td>
										<td> 
				
										Expertise 1
										Expertise 2
				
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
											</table>';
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

    <!-- Modal -->
    <div class="modal fade" id="exampleModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">Modal Form</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <form>
                    <div class="modal-body">
                        <!-- Text Input -->
                        <div class="form-group">
                            <label for="textInput">Text Input</label>
                            <input type="text" class="form-control" id="textInput" placeholder="Enter text">
                        </div>

                        <!-- Password Input -->
                        <div class="form-group">
                            <label for="passwordInput">Password Input</label>
                            <input type="password" class="form-control" id="passwordInput" placeholder="Password">
                        </div>

                        <!-- Email Input -->
                        <div class="form-group">
                            <label for="emailInput">Email Input</label>
                            <input type="email" class="form-control" id="emailInput" placeholder="Enter email">
                        </div>

                        <!-- Select Input -->
                        <div class="form-group">
                            <label for="selectInput">Select Input</label>
                            <select class="form-control" id="selectInput">
                                <option value="" disabled selected>Select an option</option>
                                <option value="option1">Option 1</option>
                                <option value="option2">Option 2</option>
                                <option value="option3">Option 3</option>
                            </select>
                        </div>

                        <!-- Checkbox Input -->
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="checkboxInput">
                            <label class="form-check-label" for="checkboxInput">
                                Checkbox Option
                            </label>
                        </div>

                        <!-- Radio Buttons -->
                        <div class="form-group">
                            <label>Radio Buttons</label>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="radioOptions" id="radio1" value="option1">
                                <label class="form-check-label" for="radio1">
                                    Radio Option 1
                                </label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="radioOptions" id="radio2" value="option2">
                                <label class="form-check-label" for="radio2">
                                    Radio Option 2
                                </label>
                            </div>
                        </div>

                        <!-- Date Input -->
                        <div class="form-group">
                            <label for="dateInput">Date Input</label>
                            <input type="date" class="form-control" id="dateInput">
                        </div>

                        <!-- File Input -->
                        <div class="form-group">
                            <label for="fileInput">File Input</label>
                            <input type="file" class="form-control-file" id="fileInput">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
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


