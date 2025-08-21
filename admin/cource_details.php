<?php
session_start();
error_reporting(0);
include 'header.php';?>
<?php include 'sidebar.php';?>
<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<div class="page-header">
							<h1 class="page-title">Cource Details</h1>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Cource Details</li>
							</ol>
						</div>
						<!-- /Page-Header-->
                     <div class="row">
						<div class="col-md-12">
								<div class="card">
									<div class="card-body">
										<div class="item2-gl ">
											<div class="item2-gl-nav d-flex">
												
								
								 <div class="btn-list ml-auto" style="float: right">
										<a href="upload_video.php"> <button type="button" class="btn btn-dark"><i class="fe fe-plus mr-2"></i>Add Videos</button></a>
									</div>
											</div>
                                             <div class="tab-content">
												<div class="tab-pane active" id="tab-11">
	<?php
    $cid=intval($_GET['cid']);
$ret=mysqli_query($con,"select * from videos where cource_id='$cid'");
$num=mysqli_num_rows($ret);
if($num>0)
{
while ($row=mysqli_fetch_array($ret)) 
{?>	
	     <div class="card">
					<div class="d-md-flex">
						<div class="item-card9-img">
						<div class="item-card9-imgs" style="width:100%;height:150px;background-color: #111" >
							<?php
$cid=intval($_GET['cid']);
$query=mysqli_query($con,"select * from videos where cource_id='$cid'");
$result=mysqli_fetch_array($query); $video_type = $result['video_type'];
?>

	 <?php  if($video_type=='Youtube') {?>
						 <center>
<iframe width="100%" src="<?php echo htmlentities($row['youtube_link']);?>" title="YouTube video player" controls='off'></iframe></center>
   
<?php } ?>
       <?php  if($video_type=='Vimeo') {?>
  <center>
  	<iframe src="<?php echo htmlentities($row['vimeo_link']);?>" width="100%" frameborder="0" allow="autoplay; fullscreen; picture-in-picture" allowfullscreen></iframe>
</center>
<?php } ?>
 
 </div>
		</div>
				<div class="card border-0 mb-0">
									<div class="card-body ">
																	<div class="item-card9">
														<a href="video_details.php?sid=<?php echo $row['id']?>" class="text-dark"><h4 class="font-weight-semibold mt-1"><?php echo mb_strimwidth($row['video_name'], 0, 90, "..."); ?> </h4></a>
													<p class="mb-0 leading-tight">
														<?php echo mb_strimwidth($row['description'], 0, 80, "..."); ?>
													</p>
																	</div>
																</div>
													<div class="card-footer pt-4 pb-4">
													<div class="item-card9-footer d-flex">
								<div class="item-card9-cost">
							<p class="rating-star sm font-weight-semibold mb-0 mt-0">published date :<?php echo htmlentities($row['create_date']);?></p>
								</div>
							<div class="ml-auto">
								<div class="rating-stars block">
									
									<div class="rating-stars-container">
									<div class="rating-star sm">
								
								
								<a href="video_details.php?sid=<?php echo $row['id']?>"><button class="btn btn-primary btn-success"><i class="fa fa-eye"></i></button></a>
								<a href="edit_videos.php?sid=<?php echo $row['id']?>"><button class="btn btn-primary btn-warning"><i class="fa fa-edit"></i></button></a>
								<button class="btn btn-primary btn-danger"><i class="fa fa-trash"></i></button>
								
								</div>
									
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>
													</div>
												</div>
<?php } } else {?>
												<center><h4>No Lecture Found</h4></center>
											<?php } ?>
										</div>

												</div>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>

						
						<!--Statistics-->
					
					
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

		<!-- Gallery-image-Zoom -->
		<script src="../assets/plugins/gallery-image-zoom/RV-gallery.js"></script>
		<script src="../assets/plugins/gallery-image-zoom/main.js"></script>

		<!--Counters -->
		<script src="../assets/plugins/counters/counterup.min.js"></script>
		<script src="../assets/plugins/counters/waypoints.min.js"></script>

		<!--owl-carousel-->
		<script src="../assets/plugins/owl-carousel/owl.carousel.js"></script>

		<!--Select2 js -->
		<script src="../assets/plugins/select2/select2.full.min.js"></script>

		<!-- Count Down-->
		<script src="../assets/plugins/count-down/jquery.lwtCountdown-1.0.js"></script>

		<!-- Google Maps Plugin -->
		<script src="https://maps.google.com/maps/api/js?key=AIzaSyAykAdIIsNMu0V2wyGOMQcguo8zKngWlyM"></script>
		<script src="../assets/plugins/maps-google/jquery.googlemap.js"></script>
		<script src="../assets/plugins/maps-google/map.js"></script>

        <!-- Custom scroll bar Js-->
		<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

		<!-- Custom Js-->
		<script src="../assets/js/admin-custom.js"></script>
		<script src="../assets/js/owl-carousel.js"></script>

	</body>
</html>