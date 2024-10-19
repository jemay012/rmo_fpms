<?php session_start(); ?>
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

		<?php require "includes/sidebar.php"; ?>
		<div class="mobile-menu-overlay"></div>

		<div class="main-container">
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
							<!-- Export Datatable start -->
							<div class="card-box mb-30 p-3">
								<div class="row">
								<div class="h5 col-lg-6 col-md-6 col-sm-12 text-blue">List of Journal Articles 
											
										</div>
								<div class="text-right col-lg-6 col-md-6 col-sm-12 pb-2 " style="position:relative;">
								<button class="print-btn btn-primary btn"  onclick="printTable()">
									<i class="bi bi-printer"></i> 
								</button>
							</div>
							<style>
									/* CSS to hide the 3rd column (Header 3 and its data cells) when printing */
									@media print {
										.no-print { 
											display: none; 
										}
									}
								</style>
								<script>
									function printTable() {
										// Create an iframe for printing
										var printFrame = document.createElement('iframe');
										printFrame.style.position = 'absolute';
										printFrame.style.width = '0';
										printFrame.style.height = '0';
										printFrame.style.border = 'none';

										document.body.appendChild(printFrame);

										var printDoc = printFrame.contentWindow || printFrame.contentDocument.document || printFrame.contentDocument;
										printDoc.document.open();
										printDoc.document.write(`
											<html>
												<head>
													<title>Print Table</title>
													<style>
														body {
															font-family: Arial, sans-serif;
															margin: 20px;
															padding: 0;
															background-color: #f4f4f4;
														}
														h1 {
															text-align: center;
															color: #870000;
															font-size: 24px;
															margin-bottom: 20px;
														}
														table {
															width: 100%;
															border-collapse: collapse;
															margin-bottom: 20px;
														}
														th, td {
															border: 1px solid #333;
															padding: 10px;
															text-align: left;
														}
														th {
															background-color: #a60212;
															color: white;
														}
														td {
															background-color: #f5f5f5;
														}
														/* Hide the 3rd column when printing */
														@media print {
															.no-print { display: none; }
														}
													</style>
												</head>
												<body>
													<h1>Report Title</h1> <!-- Add your heading title here -->
													${document.getElementById('reportgrid').outerHTML}
												</body>
											</html>
										`);
										printDoc.document.close();
										printFrame.contentWindow.focus();
										printFrame.contentWindow.print();

										// Remove the iframe after printing
										document.body.removeChild(printFrame);
									}
								</script>	
																


								</div>

									<table class="data-table table stripe hover nowrap  " id="reportgrid">
							
										<thead>
											<tr>
												<th>ID</th>
												<th>Faculty UID</th>
												<th>Faculty Name</th>
												<th >Title of Research</th>
												<th>Link</th>
												<th>Year Published</th>
												<th class="no-sort no-print">Action</th>		
											</tr>
										</thead>
										<tbody>
										<?php
											require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";

											class FacultyPublications {
												private $conn;

												public function __construct($dbConnection) {
													$this->conn = $dbConnection;
												}

												public function fetchPublications() {
													try {
														// SQL JOIN to fetch faculty name along with the publications
														$stmt = $this->conn->prepare("
															SELECT j.*, u.faculty_first_name, u.faculty_middle_name, u.faculty_last_name
															FROM faculty_publications_journalarticles AS j
															JOIN faculty_users AS u ON j.faculty_uid = u.faculty_uid
														");
														$stmt->execute();
														return $stmt->fetchAll(PDO::FETCH_ASSOC);
													} catch (PDOException $e) {
														// Handle any errors during the fetch
														echo "Error: " . $e->getMessage();
														return [];
													}
												}

												public function displayPublications() {
													$results = $this->fetchPublications();
													
													if ($results) {
														foreach ($results as $row) {
															echo '
															<tr>
																<td>' . htmlspecialchars($row["id"], ENT_QUOTES, 'UTF-8') . '</td>
																<td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
																<td>' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] ." ".$row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</td>
																<td>' . htmlspecialchars($row["research_title"], ENT_QUOTES, 'UTF-8') . '</td>
																<td>
																	<a target="_blank" rel="noopener noreferrer" href="' . htmlspecialchars($row["journal_publication_link"], ENT_QUOTES, 'UTF-8') . '">Link</a>
																</td>
																<td>' . htmlspecialchars($row["year_published"], ENT_QUOTES, 'UTF-8') . '</td>
																<td class="no-print">
																	<div class="table-actions">
																		<a data-toggle="modal" data-target="#editModal" href="#" 
																		data-id="' . htmlspecialchars($row['id'], ENT_QUOTES, 'UTF-8') . '" 
																		data-title="' . htmlspecialchars($row['research_title'], ENT_QUOTES, 'UTF-8') . '" 
																		data-url="' . htmlspecialchars($row['journal_publication_link'], ENT_QUOTES, 'UTF-8') . '" 
																		data-year="' . htmlspecialchars($row['year_published'], ENT_QUOTES, 'UTF-8') . '"
																		class="edit-btn">
																		<i class="icon-copy dw dw-edit2"></i>
																		</a>
																		<a href="#" data-id="' . $row['id'] . '" class="delete-btn" data-color="#e95959">
																			<i class="icon-copy dw dw-delete-3"></i>
																		</a>
																	</div>
																</td>
															</tr>';
														}
													} else {
														// No results found for the current faculty_uid
														echo '<tr><td colspan="6">No publications found.</td></tr>';
													}
												}
											}

											// Usage example
											$publications = new FacultyPublications($conn); // Create an instance of FacultyPublications
											$publications->displayPublications(); // Display the publications
											?>
											
										</tbody>
									</table>

								<div class="pb-20 d-none">
									<?php 
										if (!isset($_GET['c']) || $_GET['c']==='p'){
											echo '
												<table class="data-table table stripe hover ">
								
								<thead>
									<tr>
										<th class="table-plus datatable-nosort">Faculty name</th>
										<th>Academic Rank</th>
										<th>College/Campus</th>
										<th>Email</th>
										<th>Account Created</th>

										<th>Actions</th>
										
									</tr>
								</thead>
								<tbody>
								<tr>
						<td>Jeremy C. Dela Cruz</td>
						<td>Associate Professor</td>
						<td>College of Information & Communication Technology</td>
						<td>jemay01272dc@gmail.com</td>
						<td>
							01-07-2024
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
											
											';
										}
								else if($_GET['c']==='a'){
									echo '
								<table class="data-table table stripe hover wrap ">
								
								<thead>
									<tr>
										<th class="table-plus datatable-nosort">Faculty name</th>
										<th>College/Campus</th>
										<th>Doctorate Degree</th>
										<th>Master\'s Degree</th>
										<th>Other post-graduate studies</th>

										<th>Actions</th>
										
									</tr>
								</thead>
								<tbody>
								<tr>
						<td>Dela Cruz, Jeremy C.</td>
						<td> 
							<ul class="custom-list">
								<li>Bachelor of Science in Information Technology
									<ul>
										<li style="list-style: inside;">Bulacan State University</li>
									</ul>
								</li>
							</ul>
						</td>
						<td>

						<ul class="custom-list">
								<li>Doctor of Architecture
									<ul>
										<li style="list-style: inside;">University of the Philippines</li>
									</ul>
								</li>
							</ul>
						</td>
						<td>
							
						<ul class="custom-list">
								<li>Master of Architecture
									<ul>
										<li style="list-style: inside;">University of Manitoba</li>
									</ul>
								</li>
							</ul>
						</td>
						<td>
						<ul class="custom-list">
						<li>Doctor of Philosophy
									<ul>
										<li style="list-style: inside;">University of the Philippines</li>
									</ul>
								</li>
								<hr>
								<li>Doctor of Engineering
									<ul>
										<li style="list-style: inside;">University of the Philippines</li>
									</ul>
								</li>
							</ul>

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
									';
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
