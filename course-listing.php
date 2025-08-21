<?php 
session_start();
error_reporting(0);
include('include/config.php');
?>
<?php include("header.php")?>


<!--Section-->
<div>
	<div class="cover-image sptb-1 bg-background" data-image-src="assets/images/banners/banner1.jpg">
		<div class="header-text1 mb-0">
			<div class="container">
				<div class="row">
					<div class="col-xl-8 col-lg-12 col-md-12 d-block mx-auto">
						<div class="text-center text-white text-property">
							<h1 class="">Top Courses opted by Doctors </h1>
						</div>

					</div>
				</div>
			</div>
		</div>
		<!-- /header-text -->
	</div>
</div>
<!--/Section-->



<!--Section-->
<section class="sptb">
	<div class="container">
		<div class="row">
			<div class="col-xl-12 col-lg-12 col-md-12">
				<!--Add lists-->
				<div class=" mb-lg-0">
					<div class="">
						<div class="item2-gl ">

							<div class="tab-content">

								<div class="tab-pane active" id="tab-12">
									<div class="row">
													<?php $query=mysqli_query($con,"select * from cources where status='active'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
										<div class="col-lg-6 col-md-12 col-xl-4">
											<div class="card overflow-hidden">
												<div class="item-card9-img">
													<div class="arrow-ribbon bg-secondary"><i class="fa fa-rupee"></i><?php echo htmlentities($row['fees']);?></div>
													<div class="item-card9-imgs">
														<a href="#"></a>
														<img src="assets/images/products/h4.jpg" alt="img" class="cover-image">
													</div>
												</div>
												<div class="card-body">
													<div class="item-card9">
														<a href="course-details.php?id=<?php echo $row['id']?>" class="text-dark mt-2"><h4 class="font-weight-bold mt-1"><?php echo mb_strimwidth($row['cource_name'], 0, 40, "..."); ?> </h4></a>
														<ul class="item-card2-list">
															<li><a href="#" class="icons text-muted"><i class="fa fa-video-camera text-muted mr-1"></i> 20 Video Lectures</a>
															</li>
														</ul>
														<div class="clearfix"></div>
														<p class="mb-0 mt-3"><?php echo mb_strimwidth($row['description'], 0, 150, "..."); ?></p>
													</div>
												</div>
												<div class="card-footer">
													<div class="item-card9-footer d-flex">
														<div class="item-card9-cost">
															<a href="course-details.php?id=<?php echo $row['id']?>" class="mr-4"><span class=""><i class="fa fa-info text-muted mr-1"></i> Read More</span></a>
														</div>
														<div class="ml-auto">
<a href="#" class="btn btn-primary icons btn-sm"><i class="fa fa-paper-plane-o mr-1"></i> Enroll Now!</a>
															</a>
														</div>
													</div>
												</div>
											</div>
										</div>
									<?php } ?>
				
									</div>
								</div>
							</div>
						</div>
						
					</div>
				</div>
				<!--/Add lists-->
			</div>
			<!--Right Side Content-->

		</div>
	</div>
</section>
<!--/Section-->

<?php include("footer.php")?>