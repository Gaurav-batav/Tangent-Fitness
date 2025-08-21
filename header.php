<?php 
session_start();
	$base_url = ( isset($_SERVER['HTTPS']) && $_SERVER['HTTPS']=='on' ? 'https' : 'http' ) . '://' .  $_SERVER['HTTP_HOST'];
 $url = $base_url . $_SERVER["REQUEST_URI"];
if (preg_match('(index.php|login.php)', $url) !== 1) {
 	$_SESSION['previos_url'] = $url;
}
if (!isset($_SESSION['login'])) {
    $_SESSION['login'] = "";
}
?>
<!doctype html>
<html lang="en">

	<head>

		<!-- Meta data -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<meta http-equiv="X-UA-Compatible" content="IE=edge">

		<!-- Favicon 
		<link rel="icon" href="favicon.ico" type="image/x-icon"/>
		<link rel="shortcut icon" type="image/x-icon" href="favicon.ico" />-->

		<!-- Title -->
		<title>Welcome to Tangent Fitness</title>

		<!-- Bootstrap Css -->
		<link href="assets/plugins/bootstrap-4.3.1-dist/css/bootstrap.min.css" rel="stylesheet" />

		<!-- Style css -->
		<link href="assets/css/style.css" rel="stylesheet" />

		<!-- Font-awesome  Css -->
		<link href="assets/css/icons.css" rel="stylesheet"/>

		<!--Horizontal Menu-->
		<link href="assets/plugins/horizontal-menu/horizontal.css" rel="stylesheet" />

		<!--Select2 Plugin -->
		<link href="assets/plugins/select2/select2.min.css" rel="stylesheet" />

		<!-- Cookie css -->
		<link href="assets/plugins/cookie/cookie.css" rel="stylesheet">

		<!-- Owl Theme css-->
		<link href="assets/plugins/owl-carousel/owl.carousel.css" rel="stylesheet" />

		<!-- Custom scroll bar css-->
		<link href="assets/plugins/scroll-bar/jquery.mCustomScrollbar.css" rel="stylesheet" />

		<!-- Color skin-->
		<link id="theme" rel="stylesheet" type="text/css" media="all" href="assets/skins/color-skins/color15.css" />

	</head>

	<body>

		<!--Loader-->
		<div id="global-loader">
			<img src="assets/images/loader.svg" class="loader-img" alt="">
		</div>

		<!--Topbar-->
		<div class="header-main">
			<div class="top-bar">
				<div class="container">
					<div class="row">
						<div class="col-xl-8 col-lg-8 col-sm-4 col-7">
							<div class="top-bar-left d-flex">
								<div class="clearfix">
									<ul class="socials">
										<li>
											<a class="social-icon text-dark" href="#"><i class="fa fa-facebook"></i></a>
										</li>
										<li>
											<a class="social-icon text-dark" href="#"><i class="fa fa-twitter"></i></a>
										</li>
										<li>
											<a class="social-icon text-dark" href="#"><i class="fa fa-linkedin"></i></a>
										</li>
										<li>
											<a class="social-icon text-dark" href="#"><i class="fa fa-google-plus"></i></a>
										</li>
									</ul>
								</div>
								
							</div>
						</div>
						<div class="col-xl-4 col-lg-4 col-sm-8 col-5">
							<div class="top-bar-right">
								<ul class="custom">
                                <?php
								if (!isset($_SESSION['login']) || strlen($_SESSION['login']) == 0) 
                                {   ?>
									<li>
										<a href="register.php" class="text-light"><i class="fa fa-user mr-1"></i> <span>Register</span></a>
									</li>
									<li>
										<a href="login.php" class="text-light"><i class="fa fa-sign-in mr-1"></i> <span>Login</span></a>
									</li>
								<?php } ?>
									<?php if(strlen($_SESSION['login']))
                                {   ?>
									<li class="dropdown">
										<a href="#" class="text-light" data-toggle="dropdown"><i class="fa fa-home mr-1"></i><span> My Dashboard</span></a>
										<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
											<a href="mydash.php" class="dropdown-item" >
												<i class="dropdown-icon icon icon-user"></i> My Profile
											</a>
											<a class="dropdown-item" href="my-courses.php">
												<i class="dropdown-icon icon icon-speech"></i> My Cources
											</a>
											<a class="dropdown-item" href="my_books.php">
												<i class="dropdown-icon icon icon-book-open"></i> My Books
											</a>
											<a class="dropdown-item" href="logout.php">
												<i class="dropdown-icon icon icon-power"></i> Log out
											</a>
										</div>
									</li>
								<?php } ?>
								</ul>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!--/Topbar-->

			<!-- Header -->
			<div class="horizontal-header clearfix ">
				<div class="container">
					<a id="horizontal-navtoggle" class="animated-arrow"><span></span></a>
					<span class="smllogo"><img src="assets/images/brand/logo.png" width="150" alt=""/></span>
					<a href="tel:245-6325-3256" class="callusbtn"><i class="fa fa-phone" aria-hidden="true"></i></a>
				</div>
			</div>
			<!--/Header -->

			<!--Start Horizontal-main -->
			<div class="horizontal-main bg-dark-transparent clearfix">
				<div class="horizontal-mainwrapper container clearfix">
					<div class="desktoplogo">
						<a href="index.php"><img src="assets/images/brand/logo1.png" alt=""></a>
					</div>
					<div class="desktoplogo-1">
						<a href="index.php"><img src="assets/images/brand/logo1.png" alt=""></a>
					</div>
					<!--Nav-->
					<nav class="horizontalMenu clearfix d-md-flex">
						<ul class="horizontalMenu-list">
							
							<li aria-haspopup="true"><a href="index.php">Home </a></li>
							<li aria-haspopup="true"><a href="about.php">About Us </a></li>
							<li aria-haspopup="true"><a href="course-listing.php">Store </a></li>
							<li aria-haspopup="true"><a href="books.php">Books </a></li>
							<li aria-haspopup="true"><a href="faq.php">Faq's </a></li>
							<li aria-haspopup="true"><a href="#">Blog</a></li>
							<li aria-haspopup="true"><a href="contact.php"> Contact Us <span class="hmarrow"></span></a></li>
						</ul>
						
					</nav>
					<!--Nav-->
				</div>
			</div>
		</div>
		<!--/Horizontal-main -->