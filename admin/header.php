<?php 
session_start();
error_reporting(0);
include('include/config.php');
if(strlen($_SESSION['vishal'])==0)
    {   
header('location:login.php');
}
?>
<html lang="en">

	<head>

		<!-- Meta data -->
		<meta charset="UTF-8">
		<meta name='viewport' content='width=device-width, initial-scale=1.0, user-scalable=0'>
		<!-- Title -->
		<title>Dashboard</title>

		<!-- Sidemenu Css -->
		<link href="../assets/plugins/toggle-sidebar/sidemenu.css" rel="stylesheet" />

		<!-- Bootstrap Css -->
		<link href="../assets/plugins/bootstrap-4.3.1-dist/css/bootstrap.min.css" rel="stylesheet" />

		<!-- Dashboard Css -->
		<link href="../assets/css/style.css" rel="stylesheet" />
		<link href="../assets/css/admin-custom.css" rel="stylesheet" />

		<!-- JQVMap -->
		<link href="../assets/plugins/jqvmap/jqvmap.min.css" rel="stylesheet"/>

		<!-- Morris.js Charts Plugin -->
		<link href="../assets/plugins/morris/morris.css" rel="stylesheet" />

		<!-- Custom scroll bar css-->
		<link href="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.css" rel="stylesheet" />

		<!---Font icons-->
		<link href="../assets/css/icons.css" rel="stylesheet"/>
		<link rel="stylesheet" href="../assets/fonts/fonts/font-awesome.min.css">

		<!-- Data table css -->
		<link href="../assets/plugins/datatable/dataTables.bootstrap4.min.css" rel="stylesheet" />
		<link href="../assets/plugins/datatable/jquery.dataTables.min.css" rel="stylesheet" />

	</head>

	<body class="app sidebar-mini">

		<!--Loader-->
		<div id="global-loader">
			<img src="../assets/images/loader.svg" class="loader-img" alt="">
		</div>
		<!--/Loader-->

		<!--Page-->
		<div class="page">
			<div class="page-main">

				<!--App-header-->
				<div class="app-header1 header py-1 d-flex">
					<div class="container-fluid">
						<div class="d-flex">
							<a class="header-brand" href="index.php">
								<img src="../assets/images/brand/logo.png" class="header-brand-img" style="width:180px;height:auto" alt="Reallist logo">
							</a>
							<a aria-label="Hide Sidebar" class="app-sidebar__toggle" data-toggle="sidebar" href="#"></a>
							<div class="d-flex order-lg-2 ml-auto">
								<a class="nav-link icon full-screen-link">
										<i class="fe fe-maximize-2" id="fullscreen-button"></i>
									</a>
								<!-- <div class="dropdown d-none d-md-flex">
									<a class="nav-link icon" data-toggle="dropdown">
										<i class="fa fa-bell-o"></i>
										<span class=" nav-unread badge badge-danger  badge-pill">4</span>
									</a>
									<div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
										<a href="#" class="dropdown-item text-center">You have 2 notification</a>
										<div class="dropdown-divider"></div>
										<a href="#" class="dropdown-item d-flex pb-3">
											<div class="notifyimg">
												<i class="fa fa-envelope-o"></i>
											</div>
											<div>
												<strong>2 new Messages</strong>
												<div class="small text-muted">17:50 Pm</div>
											</div>
										</a>
										<div class="dropdown-divider"></div>
										<a href="#" class="dropdown-item text-center">See all Notification</a>
									</div>
								</div> -->
								<div class="dropdown">
    <?php
    $query = mysqli_query($con, "SELECT * FROM admin WHERE id='" . $_SESSION['id'] . "'");
    while ($row = mysqli_fetch_array($query)) {
        $img = htmlentities($row['profile_pic']);
        $imgPath = (!empty($img)) ? "../profile/$img" : "../assets/images/faces/male/25.jpg";
    ?>
        <a href="#" class="nav-link pr-0 leading-none user-img" data-toggle="dropdown">
            <img src="<?php echo $imgPath; ?>" alt="profile-img" class="avatar avatar-md brround" style="object-fit: cover;">
        </a>
        <div class="dropdown-menu dropdown-menu-right dropdown-menu-arrow">
            <a class="dropdown-item" href="profile.php">
                <i class="dropdown-icon icon icon-user"></i> My Profile
            </a>
            <a class="dropdown-item" href="logout.php">
                <i class="dropdown-icon icon icon-power"></i> Log out
            </a>
        </div>
    <?php } ?>
</div>

							</div>
						</div>
					</div>
				</div>
				<!--/App-header-->