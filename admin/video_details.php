<?php include'header.php'; ?>
<?php include'sidebar.php'; ?>

				<!-- App-Content-->
				<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!--Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Video Detail</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Video Detail</li>
							</ol>
						</div>
						<!--/Page-Header-->

						<div class="row">
							<div class="col-lg-7 col-xl-8">
								<div class="card">
												
	    <?php
$sid=intval($_GET['sid']);
$query=mysqli_query($con,"select videos.*,cources.cource_name as cource_name,cources.id as cource_id from videos join cources on cources.id=videos.cource_id where videos.id='$sid'");
while($row=mysqli_fetch_array($query))
{
?>
						<?php
$sid=intval($_GET['sid']);
$query=mysqli_query($con,"select videos.*,cources.cource_name as cource_name,cources.id as cource_id from videos join cources on cources.id=videos.cource_id where videos.id='$sid'");
$result=mysqli_fetch_array($query); $video_type = $result['video_type'];
?>
	 <?php  if($video_type=='Youtube') {?>

 <iframe width="100%" height="410" src="<?php echo htmlentities($row['youtube_link']);?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
   
<?php } ?>
       <?php  if($video_type=='Vimeo') {?>

  	<iframe width="100%" height="410" src="<?php echo htmlentities($row['vimeo_link']);?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
<?php } ?>




									<div class="card-body">
										<div id="profile-log-switch">
											<div class="fade show active " >

												<div class="table-responsive border ">
													<table class="table row table-borderless w-100 m-0 ">

														<tbody class="col-lg-12 col-xl-12 p-0">
															<tr>
																<td><strong>Video Name :</strong> <?php echo htmlentities($row['video_name']);?></td>
															</tr>
															
														</tbody>
														<tbody class="col-lg-12 col-xl-6 p-0">
															<tr>
																<td><strong>Cource Name :</strong><?php echo htmlentities($row['cource_name']);?></td>
															</tr>

															<tr>
																<td><strong>Status :</strong> <?php echo htmlentities($row['status']);?></td>
															</tr>
														</tbody>
															<tbody class="col-lg-12 col-xl-6 p-0">
															<tr>
																<td><strong>Published Date :</strong><?php echo htmlentities($row['create_date']);?> </td>
															</tr>
														</tbody>
													</table>

												</div>
												<div class="row mt-5 profie-img">
													<div class="col-md-12">
														<div class="media-heading">
														<h5><strong>Description</strong></h5>
													</div>
													<p>
														<?php echo htmlentities($row['description']);?></p>
													</div>
													
												</div>
											</div>
										</div>
									</div>
								</div>
						
								
							</div>
						<?php $cid=$row['cource_id'];
			 } ?>
							<div class="col-lg-5 col-xl-4">
								
								<div class="card p-5 ">
									<div class="card-title">
										more Videos
									</div>

									<div class="media-list">

	<?php
                      
                $sql = "select * from videos where cource_id='$cid'";

                        $result = mysqli_query($con, $sql) or die("Query Failed.");
                        if(mysqli_num_rows($result) > 0){
                          while($row = mysqli_fetch_assoc($result)) {
                      ?>


										<div class="media mt-1 pb-2">
											<div class="">
												
												 <video  style="width:80px;height:50px;background-color: #111"  >
  <source src="videos/<?php echo htmlentities($row['video_file']);?>" type="video/mp4">
  <source src="mov_bbb.ogg" type="video/ogg">
</video>
											</div>
											<div class="card-body ml-5 p-1">
												<a href="video_details.php?sid=<?php echo $row['id']?>"><h6 class="mediafont text-dark"> <?php echo mb_strimwidth($row['video_name'], 0, 35, "..."); ?></h6></a>
											</div>
											<!-- media-body -->
										</div>
										<!-- media -->
<?php } }?>
										<!-- media -->
										
										<!-- media -->
										
									</div>
									<!-- media-list -->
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

		<!-- Custom scroll bar Js-->
		<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

		<!--Counters -->
		<script src="../assets/plugins/counters/counterup.min.js"></script>
		<script src="../assets/plugins/counters/waypoints.min.js"></script>

		<!-- Custom Js-->
		<script src="../assets/js/admin-custom.js"></script>

	</body>
</html>