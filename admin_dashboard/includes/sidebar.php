
<div class="left-side-bar">
			<div class="brand-logo">
				<a href="dashboard.php">
					<img src="/rmo_fpms/vendors/images/bfms-logo.svg" alt="" class="dark-logo" />
					<img
						src="/rmo_fpms/vendors/images/bfms-logo-white.svg"
						alt=""
						class="light-logo"
					/>
				</a>
				<div class="close-sidebar" data-toggle="left-sidebar-close">
					<i class="ion-close-round"></i>
				</div>
			</div>
			<div class="menu-block customscroll">
				<div class="sidebar-menu">
					<ul id="accordion-menu">
					<li>
							<a href="dashboard.php" class="dropdown-toggle no-arrow">
								<span class="micon bi bi-house"></span
								><span class="mtext">Home</span>
							</a>
						</li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle">
								<span class="micon bi bi-table"></span
								><span class="mtext">Tables</span>
							</a>
							<ul class="submenu">
								<li><a href="adm_table_faculty.php">List of Faculty</a></li>
								<li><a href="adm_table_publications_journalArticles.php">Journal Articles</a></li>
								<li><a href="adm_table_publications_books.php">Books</a></li>
								<li><a href="adm_table_publications_bookchapters.php">Book Chapters</a></li>
								<li><a href="adm_table_intellectualProperty.php">List of Intellectual Properties</a></li>
								<li><a href="adm_table_creativeWorks.php">List of Creative Works</a></li>
								<li><a href="adm_table_professionalactivities.php">List of Professional Activities</a></li>
								<li><a href="adm_table_awardsrecognitions.php">List of Awards & Recognitions</a></li>
							</ul>
						</li>
						<li class="dropdown">
							<a href="#" class="dropdown-toggle">
								<span class="micon bi bi-diagram-3"></span
								><span class="mtext">Manage Users</span>
							</a>
							<style>
    /* Styles for the notification bubble */
    .notification-bubble {
        position: absolute;
        top: -5px;
        right: -10px;
        background-color: #f44336; /* Red bubble background */
        color: white; /* White text */
        padding: 2px 6px;
        border-radius: 50%;
        font-size: 12px;
        font-weight: bold;
    }
</style>
							<ul class="submenu">
							<li style="position: relative;">
    <a href="adm_table_infoRegistration.php">Users </a>

</li>

<?php
	require_once $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/database/connection.php";
	include_once $_SERVER['DOCUMENT_ROOT']."/rmo_fpms/admin_dashboard/class/class.php";


	$table2 = new FacultyTable($conn);
	$bubbleresult = $table2->bubbleCounter(); // Calling the method
	 $bubblecount = count($bubbleresult)

?>
<li style="position: relative;">
    <a href="adm_table_pendingRegistration.php">Pending Registration</a>
    <span class="notification-bubble <?php if ($bubblecount==0){echo 'd-none';} ?>">
<?php echo $bubblecount; ?>
	</span>
</li>
<li style="position: relative;">
    <a href="adm_table_deniedRegistration.php">Denied </a>

</li>

							<!-- <li><a href="adm_table_faculty.php">View Users List</a></li> -->
								
							</ul>
						</li>

		
					
						

			
						<li>
							<div class="dropdown-divider"></div>
						</li>

						<li class="dropdown">
							<a href="#" class="dropdown-toggle">
								<span class="micon bi bi-chat-right-dots"></span
								><span class="mtext">Query</span>
							</a>
							<ul class="submenu">
								<li><a href="#">New</a></li>
								<li><a href="#">In Review</a></li>
								<li><a href="#">Resolved</a></li>
	
							</ul>
						</li>
						
			
					</ul>
				</div>
			</div>
		</div>