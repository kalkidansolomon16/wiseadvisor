<?php
include_once '../_m.class/cl_queries.php';
$q = new CL_QUERIES();
if ($_SERVER["REQUEST_METHOD"] === "POST")
{
	$email = filter_var(trim($_POST['email'] ?? ''), FILTER_SANITIZE_EMAIL);
    $password = trim($_POST['password1'] ?? '');
    if (filter_var($email, FILTER_VALIDATE_EMAIL) && !empty($password))
    {
    	$role = "p_admin";
    	$name = substr($email, 0, strpos($email, '@'));
    	if($q->register_user($name, $email, $password, $role))
    	{
    		include_once '../include/db_connect.php';
			include_once '../include/functions.php';
			sec_session_start();
			if (login($email, hash('sha512',$password), $mysqli,$role) == true) 
		    {
		    	if($role=="p_admin")
		        {
		            header("location:index.php");
		        }
		    } 
    	}
    }
    else
    {
        echo "Invalid input!";
    }
}
?>
<!DOCTYPE html>
<html lang="en" class="h-100">
<head>

     <!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignLab">
	<meta name="robots" content="">
	<meta name="keywords" content="">
	<meta name="description" content="">
	<meta property="og:title" content="">
	<meta property="og:description" content="">
	<meta property="og:image" content="">
	<meta name="format-detection" content="telephone=no">
	 <link rel="stylesheet" href="vendor/toastr/css/toastr.min.css">
	
	<!-- Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- PAGE TITLE HERE -->
	<title>Register</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
	
   <link href="css/style.css" rel="stylesheet">
	
</head>
<body class="h-100">
    
	<div class="login-account">
		<div class="row h-100">
			<div class="col-lg-6 align-self-start">
				<div class="account-info-area" style="background-image: url(images/rainbow.gif)">
					<div class="login-content">
						<p class="sub-title">Log in to your admin dashboard with your credentials</p>
						<h1 class="title">The Evolution of <span>MotaAdmin</span></h1>
						<p class="text">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt</p>
					</div>
				</div>
			</div>
			<div class="col-lg-6 col-md-7 col-sm-12 mx-auto align-self-center">
				<div class="login-form">
					<div class="login-head">
						<h3 class="title">Welcome Back</h3>
						<p>Login page allows users to enter login credentials for authentication and access to secure content.</p>
					</div>
					<h6 class="login-title"><span>Register</span></h6>
					
					<form method="post">
						<div class="mb-4">
							<label class="mb-1 text-dark">Email</label>
							<input type="email" name="email" class="form-control form-control-lg" >
						</div>
						<div class="mb-4">
							<label class="mb-1 text-dark">Password</label>
							<input type="password" name="password1" class="form-control form-control-lg" >
						</div>
						<div class="mb-4">
							<label class="mb-1 text-dark">Confirm Password</label>
							<input type="password" name="password2" class="form-control form-control-lg" >
						</div>
						<div class="text-center mb-4">
							<button type="submit" class="btn btn-primary btn-block" id="toastr-danger-top-right">Sign Me Up</button>
						</div>
						<p class="text-center">Have an account? 
							<a class="btn-link text-primary" href="login.php">Login</a>
						</p>
					</form>
				</div>
			</div>
		</div>
	</div>


    <!--**********************************
        Scripts
    ***********************************-->
    <!-- Required vendors -->
    <script src="vendor/global/global.min.js"></script>
	<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="js/custom.min.js"></script>
    <script src="js/deznav-init.js"></script>


        <script src="vendor/global/global.min.js"></script>
		<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="vendor/chart-js/chart.bundle.min.js"></script>
    <script src="js/custom.min.js"></script>
		<script src="js/deznav-init.js"></script>
	<!-- Apex Chart -->
		<script src="vendor/apexchart/apexchart.js"></script>



    <script src="vendor/toastr/js/toastr.min.js"></script>
    <script>
    	(function ($) {
    		"use strict"
    		$("#toastr-danger-top-right").on("click", function () {
                toastr.error("This Is error Message", "Top Right", {
                    positionClass: "toast-top-right",
                    timeOut: 5e3,
                    closeButton: !0,
                    debug: !1,
                    newestOnTop: !0,
                    progressBar: !0,
                    preventDuplicates: !0,
                    onclick: null,
                    showDuration: "300",
                    hideDuration: "1000",
                    extendedTimeOut: "1000",
                    showEasing: "swing",
                    hideEasing: "linear",
                    showMethod: "fadeIn",
                    hideMethod: "fadeOut",
                    tapToDismiss: !1
                })
            }

        )
    })(jQuery);
    </script>

</body>

</html>