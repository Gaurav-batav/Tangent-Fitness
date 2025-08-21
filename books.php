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
										<?php $query=mysqli_query($con,"select books.id,cources.cource_name,books.book_name,books.book_cover,books.file,books.price,books.discounted_price,books.description,books.status,books.create_date from books join cources on cources.id=books.cource_id where books.status='active'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
										<div class="col-lg-6 col-md-12 col-xl-4">
											<div class="card overflow-hidden">
												<div class="item-card9-img">
													<div class="arrow-ribbon bg-secondary"><i class="fa fa-rupee"></i> <?php echo htmlentities($row['discounted_price']);?></div>
													<div class="item-card9-imgs">
														<a href="book_details.php?id=<?php echo $row['id']?>"></a>
														<img src="admin/books/<?php echo htmlentities($row['book_cover']);?>" alt="img" class="cover-image" style="height: 450px">
													</div>
												</div>
												<div class="card-body">
													<div class="item-card9">
														<a href="book_details.php?id=<?php echo $row['id']?>" class="text-dark mt-2"><h4 class="font-weight-bold mt-1">
														<?php echo mb_strimwidth($row['book_name'], 0, 40, "..."); ?> </h4></a>
														
														<div class="clearfix"></div>
														<p class="mb-0 mt-3"><?php echo mb_strimwidth($row['description'], 0, 90, "..."); ?></p>
													</div>
												</div>
												<div class="card-footer">
													<div class="item-card9-footer d-flex">
														
														<div class="ml-auto">
                                                            <a href="book_details.php?id=<?php echo $row['id']?>" class="btn btn-primary icons btn-sm"><i class="fa fa-paper-info mr-1"></i> Read More</a>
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