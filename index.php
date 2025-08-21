<?php 
session_start();
error_reporting(0);
include('include/config.php');
?>
<?php include("header.php")?>
		<!--Start Section-->
		<section>
			<div class="banner-1 cover-image sptb-2 sptb-tab bg-background2" data-image-src="assets/images/banners/banner1.jpg">
				<div class="header-text mb-0">
					<div class="container">
						<div class="text-center text-white mb-7">
							<h1 class="mb-1">Learn Without Limits</h1>
							<p>It is a long established fact that a reader will be distracted by the readable.</p>
						</div>
					</div>
				</div><!-- /header-text -->
			</div>
		</section>
		<!--/Section-->

		

		

		<!--Section-->
		<section class="sptb bg-white">
			<div class="container">
				<div class="section-title center-block text-center">
					<h2>Top Courses opted by Doctors</h2>
					<p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
				</div>
				<div id="myCarousel1" class="owl-carousel owl-carousel-icons2">
					<?php $query=mysqli_query($con,"select * from cources where status='active'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
					<div class="item">
						<div class="card overflow-hidden">
												<div class="item-card9-img">
													<div class="arrow-ribbon bg-secondary"><i class="fa fa-rupee"></i> <?php echo htmlentities($row['fees']);?></div>
													<div class="item-card9-imgs">
														<a href="course-details.php?id=<?php echo $row['id']?>"></a>
														<img src="admin/cource_cover/<?php echo htmlentities($row['cource_cover']);?>" alt="img" class="cover-image">
													</div>
												</div>
												<div class="card-body">
													<div class="item-card9">
														<a href="course-details.php?id=<?php echo $row['id']?>" class="text-dark mt-2"><h4 class="font-weight-bold mt-1">
														<?php echo mb_strimwidth($row['cource_name'], 0, 40, "..."); ?> </h4></a>
														
														<div class="clearfix"></div>
														<p class="mb-0 mt-3"><?php echo mb_strimwidth($row['description'], 0, 150, "..."); ?></p>
													</div>
												</div>
												<div class="card-footer">
													<div class="item-card9-footer d-flex">
														
							<div class="ml-auto">
                                     <a href="course-details.php?id=<?php echo $row['id']?>" class="btn btn-primary icons btn-sm"><i class="fa fa-info mr-1"></i> Read More</a>
															</a>
														</div>
													</div>
												</div>
											</div>
					                    </div>
					            <?php } ?>
					</div>
			</div>
		</section>
		<!--/Section-->

		
<!--section-->
		<section class="sptb ">
			<div class="container">
				<div class="section-title center-block text-center">
					<h2>THE THREE STEPS TO SUCCESS</h2>
					<p>Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua</p>
				</div>
				<div class="row ">
					<div class="col-md-6 col-lg-4 features">
						<div class="card">
							<div class="card-body text-center">
								<div class="feature">
									<div class="fa-stack fa-lg  fea-icon bg-success  mb-3">
										<i class="fa fa-pencil-square-o  text-white"></i>
									</div>
									<h3>Register</h3>
									<p>our being able to do what we like best, every pleasure is to be welcomed and every pain.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 features">
						<div class="card">
							<div class="card-body text-center">
								<div class="feature">
									<div class="fa-stack fa-lg  fea-icon bg-primary mb-3">
										
										<i class="fa fa-university  text-white"></i>
									</div>
									<h3>Learn Without Limits</h3>
									<p>our being able to do what we like best, every pleasure is to be welcomed and every pain.</p>
								</div>
							</div>
						</div>
					</div>
					<div class="col-md-6 col-lg-4 features">
						<div class="card">
							<div class="card-body text-center">
								<div class="feature">
									<div class="fa-stack fa-lg  fea-icon bg-secondary mb-3">
										<i class="fa fa-handshake-o  text-white"></i>
									</div>
									<h3>Practise</h3>
									<p>our being able to do what we like best, every pleasure is to be welcomed and every pain.</p>
								</div>
							</div>
						</div>
					</div>
					
					
					
				</div>
			</div>
		</section>
		<!--/section-->

<!--Login-Section-->
		<section class="sptb bg-white">
			<div class="container">
				
				<div class="row">
					<div class="col-lg-7 col-md-6 col-sm-6">
				
				<div class="text-justify">
					<h2 class="mb-4">Welcome to Tangent Fitness</h2>
					<h4 class="leading-normal">Majority have suffered alteration in some form, by injected humor</h4>
					<p class="leading-normal">There are many variations of passages of Lorem Ipsum available, but the majority have suffered  by injected humour, or randomised words which don't look even slightly believable.
					If you are going to use a passage of Lorem Ipsum, you need to as necessary All the Lorem Ipsum generators on the Internet tend to repeat</p>
					<p class="leading-normal">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
					<p class="leading-normal mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillumdolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				</div>
						
						</div>
					<div class="col-lg-5 col-md-6 col-sm-6">
				
				<div class="text-justify">
					
					<p class="leading-normal">There are many variations of passages of Lorem Ipsum available, but the majority have suffered  by injected humour, or randomised words which don't look even slightly believable.
					If you are going to use a passage of Lorem Ipsum, you need to as necessary All the Lorem Ipsum generators on the Internet tend to repeat</p>
					<p class="leading-normal">It is a long established fact that a reader will be distracted by the readable content of a page when looking at its layout. The point of using Lorem Ipsum is that it has a more-or-less normal distribution of letters, as opposed to using 'Content here, content here', making it look like readable English.</p>
					<p class="leading-normal mb-0">Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. Duis aute irure dolor in reprehenderit in voluptate velit esse cillumdolore eu fugiat nulla pariatur. Excepteur sint occaecat cupidatat non proident, sunt in culpa qui officia deserunt mollit anim id est laborum.</p>
				</div>
						
						</div>
					</div>
			</div>
		</section>
		<!--/Login-Section-->
		
<?php include("footer.php")?>