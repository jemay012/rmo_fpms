<?php
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);
$_SESSION['csrf_token'] = bin2hex(random_bytes(32));

$folderLevel ='one';
$setDirectory='';
if ($folderLevel === 'one'){
	$setDirectory ='../';
}


?>

<!DOCTYPE html>
<html>
	<head>
		<!-- Basic Page Info -->
		<meta charset="utf-8" />
		<title>Login</title>

		<?php 
		require ''.$setDirectory.'includes/headlinks.php';
		?>

<style>
input::placeholder {
    font: 0.7rem/3 sans-serif;
}
	</style>

	</head>
	<body class="login-page">
		<div class="login-header box-shadow">
			<div
				class="container-fluid d-flex justify-content-between align-items-center"
			>
				<div class="brand-logo">
					<a href="#">
						<img src="../vendors/images/bfms-logo.svg" alt="" />
					</a>
				</div>
				<div class="login-menu">
					<ul>
						<li><a href="index.php">Login</a></li>
					</ul>
				</div>
			</div>
		</div>
		<div
			class="login-wrap d-flex align-items-center flex-wrap justify-content-center"
		>
			<div class="container">
				<div class="row align-items-center">
					<div class="col-md-6 col-lg-7">
						<img src="../vendors/images/login-page-img.png" alt="" />
					</div>
					<div class="col-md-6 col-lg-5">
						<div class="login-box bg-white box-shadow border-radius-10" style="max-width:1000px;">
							<div class="login-title">
								<h2 class="text-center text-warning">Registration</h2>
							</div>
							<form id="registrationForm" action="toRegister.php" method="POST">
								<div class="row">

								<div class="input-group custom col-6">
									
									<input
										id='fname'
										required
										type="text"
										class="form-control form-control-lg"
										name="fname"
										placeholder="First Name"
										
									
									/>
				
								</div>

								<div class="input-group custom col-6">
									<input
										required
										type="text"
										name="lname"
										class="form-control form-control-lg"
										placeholder="Last Name"
									/>
					

									
								</div>
								<div class="input-group custom col-4 d-none">
									<input
										
										type="text"
										name="suffix"
										class="form-control form-control-lg"
										placeholder="Suffix / N/A "
										data-toggle="tooltip" 
										title=" Jr. Sr., 'II', 'III', 'IV', 'V', 'PhD', 'MD', 'DDS' etc"
									/>
					
								</div>
			
								</div>
								<div class="input-group custom">
									<input
										required
										type="email"
										name="email"
										class="form-control form-control-lg"
										placeholder="Email"
										
									/>
									<div class="input-group-append custom">
										<span class="input-group-text"
											><i class="icon-copy dw dw-user1"></i
										></span>
									</div>
								</div>
								<div class="input-group custom">
									<input
										required
										type="password"
										name="password"
										class="form-control form-control-lg"
										placeholder="Password"
									/>
									<div class="input-group-append custom">
										<span class="input-group-text"
											><i class="dw dw-padlock1"></i
										></span>
									</div>
								</div>
								<div class="input-group custom">
									<input
										required
										type="password"
										name="cpassword"
										class="form-control form-control-lg"
										placeholder="Confirm Password"
									/>
									<div class="input-group-append custom">
										<span class="input-group-text"
											><i class="dw dw-padlock1"></i
										></span>
									</div>
								</div>
								<div class="row pb-30">

								<div class="col-12 text-right">
										<div class="forgot-password">
											<a href="forgot-password.html">I already have an account</a>
										</div>
									</div>
								</div>
								<div class="row">
									<div class="col-sm-12">
										<div class="input-group mb-0">
											<!--
											use code for form submit	-->
											<input class="btn btn-primary btn-lg btn-block" type="submit" value="Register">
									
									
										</div>
									</div>
								</div>
							</form>
						</div>
					</div>
				</div>
			</div>
		</div>

		<script>
function validateForm() {
    var fname = document.getElementById('fname').value.trim();
 //   var mname = document.getElementsByName('mname')[0].value.trim();
    var lname = document.getElementsByName('lname')[0].value.trim();
    var email = document.getElementsByName('email')[0].value.trim();
    var password = document.getElementsByName('password')[0].value.trim();
    var cpassword = document.getElementsByName('cpassword')[0].value.trim();

    // Function to validate email using regular expression
    function validateEmail(email) {
        const re = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
	 
        return re.test(email);
    }
console.log(email);
    // Basic validation checks
    if (fname === '') {
        alert('Please enter your First Name.');
        return false;
    }
  /*  if (mname === '') {
        alert('Please enter your Middle Name.');
        return false;
    } */

  if (lname === '') {
        alert('Please enter your Last Name.');
        return false;
    } 

    if (email === '') {
        alert('Please enter your Email.');
        return false;
    }

    if (!validateEmail(email)) {
        alert('Please enter a valid Email.');
        return false;
    }

    if (password === '') {
        alert('Please enter a Password.');
        return false;
    }

    if (cpassword === '') {
        alert('Please confirm your Password.');
        return false;
    }

    if (password !== cpassword) {
        alert('Passwords do not match.');
        return false;
    }

    // Additional checks as needed

    // If all checks pass, return true to submit the form
    return true;
}

// Assign the validation function to the form's onsubmit event
document.getElementById('registrationForm').onsubmit = function() {
    return validateForm();
};

			</script>

		<!-- js -->
		<script src="../vendors/scripts/core.js"></script>
		<script src="../vendors/scripts/script.min.js"></script>
		<script src="../vendors/scripts/process.js"></script>
		<script src="../vendors/scripts/layout-settings.js"></script>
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
		<input type="hidden" name="csrf_token" value="<?php echo $_SESSION['csrf_token']; ?>">
	</body>
</html>


<?php $conn = null ?>