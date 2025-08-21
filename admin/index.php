<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<br>
						<div class="page-header">

							<h4 class="page-title">Dashboard</h4>
							<ol class="breadcrumb">
								
								
							</ol>
						</div>
						<!--/Page-Header-->

						<div class="row">
							<div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 ">
								<div class="card overflow-hidden">
									<div class="card-header">
										<h3 class="card-title">Total Revanue</h3>
										<!-- <div class="card-options"> <a class="btn btn-sm btn-primary" href="#">View</a> </div> -->
									</div>
									<div class="card-body ">
								        <?php
                                        $user=mysqli_query($con,"select * from users") or die(mysqli_error($con)); 
                                        $total=mysqli_num_rows($user);
                                         ?>
											<h2 class="counter mt-0 font-weight-bold text-dark"><?php echo $total; ?></h2>
										<!-- <div class="progress progress-sm mt-0 mb-2">
											<div class="progress-bar bg-primary w-75" role="progressbar"></div>
										</div> -->
										<!-- <div class=""><i class="fa fa-caret-up text-green"></i>10% than last year</div> -->
									</div>
								</div>
							</div>
							<div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 ">
								<div class="card overflow-hidden">
									<div class="card-header">
										<h3 class="card-title">Total Users</h3>
										<!-- <div class="card-options"> <a class="btn btn-sm btn-primary" href="#">View</a> </div> -->
									</div>
									<div class="card-body ">
										 <?php
                                         $user=mysqli_query($con,"select * from users") or die(mysqli_error($con)); 
                                         $total=mysqli_num_rows($user);
                                          ?>
											<h2 class="counter mt-0 font-weight-bold text-dark"><?php echo $total; ?></h2>
										<!-- <div class="progress progress-sm mt-0 mb-2">
											<div class="progress-bar bg-primary w-75" role="progressbar"></div>
										</div>
										<div class=""><i class="fa fa-caret-up text-green"></i>10% than last year</div> -->
									</div>
								</div>
							</div>
							<div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 ">
								<div class="card overflow-hidden">
									<div class="card-header">
										<h3 class="card-title">Total Cources</h3>
										<!-- <div class="card-options"> <a class="btn btn-sm btn-primary" href="#">View</a> </div> -->
									</div>
									<div class="card-body ">
										<?php
                                        $user=mysqli_query($con,"select * from cources") or die(mysqli_error($con)); 
                                        $total=mysqli_num_rows($user);
                                         ?>
											<h2 class="counter text-dark  mt-0 font-weight-bold"><?php echo $total; ?></h2>
											<!-- <div class="progress progress-sm mt-0 mb-2">
											<div class="progress-bar bg-primary w-75" role="progressbar"></div>
										</div>
										<div class=""><i class="fa fa-caret-up text-green"></i>10% than last year</div> -->
									</div>
								</div>
							</div>
							<div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 ">
								<div class="card overflow-hidden">
									<div class="card-header">
										<h3 class="card-title"> Lacture Videos</h3>
										<!-- <div class="card-options"> <a class="btn btn-sm btn-primary" href="#">View</a> </div> -->
									</div>
									<div class="card-body ">
										<?php
                                $user=mysqli_query($con,"select * from videos") or die(mysqli_error($con)); 
                                $total=mysqli_num_rows($user);
                                 ?>
											<h2 class="counter text-dark  mt-0 font-weight-bold"><?php echo $total; ?></h2>
										
										<!-- <div class="progress progress-sm mt-0 mb-2">
											<div class="progress-bar bg-primary w-75" role="progressbar"></div>
										</div>
										<div class=""><i class="fa fa-caret-up text-green"></i>10% than last year</div> -->
									</div>
								</div>
							</div>
							<div class="col-sm-12 col-md-6 col-lg-6 col-xl-3 ">
								<div class="card overflow-hidden">
									<div class="card-header">
										<h3 class="card-title"> Total Books</h3>
										<!-- <div class="card-options"> <a class="btn btn-sm btn-primary" href="#">View</a> </div> -->
									</div>
									<div class="card-body ">
										<?php
                                        $user=mysqli_query($con,"select * from books") or die(mysqli_error($con)); 
                                        $total=mysqli_num_rows($user);
                                        ?>
											<h2 class="counter text-dark  mt-0 font-weight-bold"><?php echo $total; ?></h2>
										
										<!-- <div class="progress progress-sm mt-0 mb-2">
											<div class="progress-bar bg-primary w-75" role="progressbar"></div>
										</div>
										<div class=""><i class="fa fa-caret-up text-green"></i>10% than last year</div> -->
									</div>
								</div>
							</div>
						
						
							
							
						</div>
						
					
						<div class="row">
							<div class="col-lg-6">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Recent Users</h3>
									</div>
									<div class="card-body">
										<div class="table-responsive border-top mb-0 ">
											<table class="table table-bordered table-hover text-nowrap mb-0">
												<thead>
													<tr>
														<th>User ID</th>
														<th>Full Name</th>
														<th>Mobile Number</th>
														<th>Date</th>
														<th>Status</th>
													</tr>
												</thead>
												<tbody>
                                                    <?php 
                                                    $query = mysqli_query($con, "SELECT * FROM users ORDER BY regDate DESC LIMIT 10");
                                                    while($row=mysqli_fetch_array($query))
                                                    {
                                                    ?>	
													<tr>
														<td><?php echo htmlentities($row['id']);?></td>
														<td><?php echo htmlentities($row['name']);?><?php echo htmlentities($row['last_name']);?></td>
														<td><?php echo htmlentities($row['contactno']);?></td>
														<td class="font-weight-semibold fs-16"><?php echo htmlentities($row['regDate']);?></td>
														<td>
															<a href="#" class="badge badge-danger"><?php echo htmlentities($row['status']);?></a>
														</td>
													</tr>
												<?php } ?>
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
							<div class="col-lg-6">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Recent Payment</h3>
									</div>
									<div class="card-body">
										<div class="table-responsive border-top mb-0 ">
											<table class="table table-bordered table-hover text-nowrap mb-0">
												<thead>
													<tr>
														<th>Order ID</th>
														<th>Category</th>
														<th>Date</th>
														<th>Price</th>
														<th>Status</th>
													</tr>
												</thead>
												<tbody>
													
													<tr>
														<td>#92481</td>
														<td>2BHK Houses</td>
														<td>07-11-2019</td>
														<td class="font-weight-semibold fs-16">$392</td>
														<td>
															<a href="#" class="badge badge-primary">Activated</a>
														</td>
													</tr>
												
												</tbody>
											</table>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!--Footer-->
		<?php include'footer.php';?>
			<!--/Footer-->

		</div>

		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fa fa-rocket"></i></a>

		<!-- JQuery js-->
		<script src="../assets/js/vendors/jquery-3.2.1.min.js"></script>

		<!-- Bootstrap js -->
		<script src="../assets/plugins/bootstrap-4.3.1-dist/js/popper.min.js"></script>
		<script src="../assets/plugins/bootstrap-4.3.1-dist/js/bootstrap.min.js"></script>

		<!--JQuery Sparkline Js-->
		<script src="../assets/js/vendors/jquery.sparkline.min.js"></script>

		<!-- Circle Progress Js-->
		<script src="../assets/js/vendors/circle-progress.min.js"></script>

		<!-- Star Rating Js-->
		<script src="../assets/plugins/rating/jquery.rating-stars.js"></script>

		<!-- Fullside-menu Js-->
		<script src="../assets/plugins/toggle-sidebar/sidemenu.js"></script>

		<!-- Input Mask Plugin -->
		<script src="../assets/plugins/input-mask/jquery.mask.min.js"></script>

		<!-- JQVMap -->
		<script src="../assets/plugins/jqvmap/jquery.vmap.js"></script>
		<script src="../assets/plugins/jqvmap/maps/jquery.vmap.world.js"></script>
		<script src="../assets/plugins/jqvmap/jquery.vmap.sampledata.js"></script>

		<!-- ECharts Plugin -->
		<script src="../assets/plugins/echarts/echarts.js"></script>

		<!-- jQuery Sparklines -->
		<script src="../assets/plugins/jquery-sparkline/jquery.sparkline.min.js"></script>

		<!-- Flot Chart -->
		<script src="../assets/plugins/flot/jquery.flot.js"></script>
		<script src="../assets/plugins/flot/jquery.flot.fillbetween.js"></script>
		<script src="../assets/plugins/flot/jquery.flot.pie.js"></script>

		<!--Counters -->
		<script src="../assets/plugins/counters/counterup.min.js"></script>
		<script src="../assets/plugins/counters/waypoints.min.js"></script>

		<!-- Custom scroll bar Js-->
		<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

		<!-- CHARTJS CHART -->
		<script src="../assets/plugins/chart/Chart.bundle.js"></script>
		<script src="../assets/plugins/chart/utils.js"></script>

		<!-- Custom Js-->
		<script src="../assets/js/admin-custom.js"></script>
		<script src="../assets/js/index3.js"></script>

	</body>
</html>