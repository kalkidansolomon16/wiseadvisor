<?php
include_once '../include/db_connect.php';
include_once '../include/functions.php';
include_once '../_m.class/cl_queries.php';
sec_session_start();
$q = new CL_QUERIES();
?>
<?php if (login_check($mysqli) == true) : ?>
<!DOCTYPE html>
<html lang="en">
<head>
<!-- Meta -->
	<meta charset="utf-8">
	<meta http-equiv="X-UA-Compatible" content="IE=edge">
	<meta name="author" content="DexignLab">
	<meta name="robots" content="">
	
	<meta name="format-detection" content="telephone=no">
	
	<!-- Mobile Specific -->
	<meta name="viewport" content="width=device-width, initial-scale=1">
	
	<!-- PAGE TITLE HERE -->
	<title>Wise Advisor Dashboard</title>
	
	<!-- FAVICONS ICON -->
	<link rel="shortcut icon" type="image/png" href="images/favicon.png">
	
    <link href="vendor/jqvmap/css/jqvmap.min.css" rel="stylesheet">
	<link rel="stylesheet" href="vendor/chartist/css/chartist.min.css">
    <link href="vendor/bootstrap-select/dist/css/bootstrap-select.min.css" rel="stylesheet">
   <link href="css/style.css" rel="stylesheet">
	<link href="https://cdn.lineicons.com/2.0/LineIcons.css" rel="stylesheet">

</head>
<body>

    <!--*******************
        Preloader start
    ********************-->
    <div id="preloader">
        <div class="sk-three-bounce">
            <div class="sk-child sk-bounce1"></div>
            <div class="sk-child sk-bounce2"></div>
            <div class="sk-child sk-bounce3"></div>
        </div>
    </div>
    <div id="main-wrapper">

        
        <?php
        include('includes/nav-header.php');
        ?>
       
       	<?php
        include('includes/header.php');
        ?>
        
        <?php
        include('includes/sidebar.php');
        ?>
        
       <div class="content-body">
            <div class="container-fluid">
				 <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Hi, welcome back!</h4>
                            <span><?php echo $_SESSION['username'];?></span>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="new_org.php">Add Organization</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->
               <div class="row">
					<div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
						<div class="widget-stat card">
							<div class="card-body p-4">
								<div class="media ai-icon">
									<span class="me-3 bgl-primary text-primary">
										<!-- <i class="ti-user"></i> -->
										<svg id="icon-customers" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-user">
											<path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
											<circle cx="12" cy="7" r="4"></circle>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Oranizations</p>
										<h4 class="mb-0">0</h4>
										<span class="badge badge-primary">+0%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
                        <div class="widget-stat card">
							<div class="card-body p-4">
								<div class="media ai-icon">
									<span class="me-3 bgl-warning text-warning">
										<svg id="icon-orders" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-file-text">
											<path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
											<polyline points="14 2 14 8 20 8"></polyline>
											<line x1="16" y1="13" x2="8" y2="13"></line>
											<line x1="16" y1="17" x2="8" y2="17"></line>
											<polyline points="10 9 9 9 8 9"></polyline>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Visitors</p>
										<h4 class="mb-0">0</h4>
										<span class="badge badge-warning">+0%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
                        <div class="widget-stat card">
							<div class="card-body  p-4">
								<div class="media ai-icon">
									<span class="me-3 bgl-danger text-danger">
										<svg id="icon-revenue" xmlns="http://www.w3.org/2000/svg" width="30" height="30" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-dollar-sign">
											<line x1="12" y1="1" x2="12" y2="23"></line>
											<path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"></path>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">Ratings</p>
										<h4 class="mb-0">0</h4>
										<span class="badge badge-danger">-0%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <div class="col-xl-3 col-xxl-6 col-lg-6 col-sm-6">
                        <div class="widget-stat card">
							<div class="card-body p-4">
								<div class="media ai-icon">
									<span class="me-3 bgl-success text-success">
										<svg id="icon-database-widget" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="feather feather-database">
											<ellipse cx="12" cy="5" rx="9" ry="3"></ellipse>
											<path d="M21 12c0 1.66-4 3-9 3s-9-1.34-9-3"></path>
											<path d="M3 5v14c0 1.66 4 3 9 3s9-1.34 9-3V5"></path>
										</svg>
									</span>
									<div class="media-body">
										<p class="mb-1">And Something</p>
										<h4 class="mb-0">0</h4>
										<span class="badge badge-success">-0%</span>
									</div>
								</div>
							</div>
						</div>
                    </div>
                    <?php
					$myOrganizations = $q->get_organizations_by_owner($_SESSION['user_id']);
					for($i=0;$i<count($myOrganizations);$i++)
					{
						?>
						<div class="col-xl-4 col-lg-12 col-sm-12">
							<div class="card overflow-hidden">
								<div class="text-center p-5 overlay-box" style="background-image: url(../_m.class/<?php echo $myOrganizations[$i]['cover_image'];?>);background-size: cover;background-position: center;background-repeat: no-repeat;">
									<h3 class="mt-3 mb-0 text-white"><?php echo $myOrganizations[$i]['name'];?></h3>
								</div>
	                            <div class="card-body">
									<div class="row text-center">
										<div class="col-6 pt-3 pb-3 border-end">
											<h3 class="mb-1">150</h3><span>Visitos</span>
										</div>
										<div class="col-6 pt-3 pb-3 border-end">
											<h3 class="mb-1">140</h3><span>Revies</span>
										</div>
										
	                                </div>
	                            </div>
								<div class="card-footer mt-0">								
									<a class="btn btn-primary btn-lg btn-block" href="">View Profile</a>		
	                            </div>
	                        </div>
						</div>
						<?php
					}
					?>
				</div>
            </div>
        </div>


    </div>
    
    <script src="vendor/global/global.min.js"></script>
		<script src="vendor/bootstrap-select/dist/js/bootstrap-select.min.js"></script>
    <script src="vendor/chart-js/chart.bundle.min.js"></script>
    <script src="js/custom.min.js"></script>
	<script src="js/deznav-init.js"></script>
	<!-- Apex Chart -->
		<script src="vendor/apexchart/apexchart.js"></script>
	
    <!-- Vectormap -->
	<!-- Chart piety plugin files -->
    <script src="vendor/peity/jquery.peity.min.js"></script>
	
    <!-- Chartist -->
    <script src="vendor/chartist/js/chartist.min.js"></script>
	
	<!-- Dashboard 1 -->
		<script src="js/dashboard/dashboard-1.js"></script>
	<!-- Svganimation scripts -->
	     <script src="vendor/svganimation/vivus.min.js"></script>
    <script src="vendor/svganimation/svg.animation.js"></script>
    
</body>
</html>
<?php else : ?>
<?php header("location:login.php"); ?>
<?php endif; ?>