<?php session_start();
if (!isset($_SESSION['admin'])) {
    header("Location:../login/"); // Redirect to login if not authenticated
    exit();
}

require $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
include $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/admin_dashboard/class/class.php";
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
			<div class="pd-ltr-20 xs-pd-20-10">
				<div class="min-height-200px">
							<!-- Export Datatable start -->
							<div class="card-box mb-30 p-3">
								<div class="row">
								<div class="h5 col-lg-6 col-md-6 col-sm-12 text-blue">Manage Users
											
										</div>
								<div class="text-right col-lg-6 col-md-6 col-sm-12 pb-2 ">

							</div>

								</div>

									<table id="nosorttable" class="data-table table stripe hover">
									<thead>
									<tr>
									<th > ID</th>
									<th > UID</th>
									<th > Name</th>
									<th>Email Address</th>
									
									<th>Registration Date</th>
									<th>Status</th>
									<th>Change Status</th>
									</tr>
									</thead>
									<tbody>

									<?php


									try {
										$table = new FacultyTable($conn);
										$results = $table->getApprovedAccounts();
										if ($results) {
											foreach ($results as $row) {
												echo '
                                                <tr>
                                                    <td>' . htmlspecialchars($row["faculty_id"], ENT_QUOTES, 'UTF-8') . '</td>
                                                    <td>' . htmlspecialchars($row["faculty_uid"], ENT_QUOTES, 'UTF-8') . '</td>
                                                    <td><a href="../test.php?id='.$row['faculty_uid'].'" target="_blank">' . htmlspecialchars($row["faculty_first_name"] . " " . $row['faculty_middle_name'] . " " . $row['faculty_last_name'], ENT_QUOTES, 'UTF-8') . '</a></td>
                                                    <td>' . htmlspecialchars($row["faculty_email"], ENT_QUOTES, 'UTF-8') . '</td>
                                                    <td>' . htmlspecialchars($row["account_created"], ENT_QUOTES, 'UTF-8') . '</td>
                                                    <td>' . htmlspecialchars($row["account_status"], ENT_QUOTES, 'UTF-8') . '</td>
                                                    <td class="no-print">
                                                        <div class="table-actions">
                                                            <form action="process/approve_deny.php?loc=info" method="post" style="display: inline;">
                                                                <input type="hidden" name="faculty_id" value="' . htmlspecialchars($row["faculty_id"], ENT_QUOTES, 'UTF-8') . '">
                                                                <input type="hidden" name="action" value="approve">
                                                                <button type="submit" class="approve-btn" style="background-color: #265ed7; color: white; border: none; padding: 8px 12px; border-radius: 4px;" title="Approve">
                                                                    Approve
                                                                </button>
                                                            </form>
                                                            <form action="process/approve_deny.php?loc=info" method="post" style="display: inline; margin-left: 5px;">
                                                                <input type="hidden" name="faculty_id" value="' . htmlspecialchars($row["faculty_id"], ENT_QUOTES, 'UTF-8') . '">
                                                                <input type="hidden" name="action" value="deny">
                                                                <button type="submit" class="deny-btn" style="background-color: #e95959; color: white; border: none; padding: 8px 12px; border-radius: 4px;" title="Deny">
                                                                    Deny
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </td>
                                                </tr>';
											}
										}else {
												// No results found for the current faculty_uid
												echo '<tr><td colspan="6">No Results found.</td></tr>';
											}
										
										
										if ($results === false) {
											echo "An error occurred while fetching data.";
										} else {
											// Process $results
										}
									} catch (PDOException $e) {
										echo "Error: " . $e->getMessage();
									}
									?>
								
									</tbody>
									</table>
			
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
		<script>
        $(document).ready(function() {
            $('#nosorttable').DataTable({
				"order": [[5, "asc"]] // Sort by column index 5, which is 'Status'
				"ordering": false // Disable DataTables ordering
            });
        });
    </script>

	</body>
</html>


<?php

$conn = null; 
?>
