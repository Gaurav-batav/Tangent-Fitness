<?php
session_start();
error_reporting(0);
include'include/config.php';?>
<?php include("header.php")?>

<section class="sptb mt-8">
	<div class="container-fluid2">
		<div class="row">
			<div class="col-xl-8 col-lg-8 col-md-12">
				

				<!--Classified Description-->
				<div class="card overflow-hidden">

	  <?php
$sid=intval($_GET['sid']);
$query=mysqli_query($con,"select videos.*,cources.cource_name as cource_name,cources.id as cource_id from videos join cources on cources.id=videos.cource_id where videos.id='$sid' limit 1");
while($row=mysqli_fetch_array($query))
{
?>
					<div class="card-body">

						<div class="product-slider">
							<div id="carousel" class="carousel slide" data-ride="carousel">
<div class="arrow-ribbon bg-secondary">Tangent Fitness</div>
								<div class="carousel-inner">
									<div class="carousel-item active"> 
		<?php
$sid=intval($_GET['sid']);
$query=mysqli_query($con,"select videos.*,cources.cource_name as cource_name,cources.id as cource_id from videos join cources on cources.id=videos.cource_id where videos.id='$sid' limit 1");
$result=mysqli_fetch_array($query); $video_type = $result['video_type'];
?>
	 <?php  if($video_type=='Youtube') {?>

 <iframe width="100%" height="410" src="<?php echo htmlentities($row['youtube_link']);?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
   
<?php } ?>
       <?php  if($video_type=='Vimeo') {?>

  	<iframe width="100%" height="410" src="<?php echo htmlentities($row['vimeo_link']);?>" title="YouTube video player" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
<?php } ?>
</div>




								</div>

							</div>
							<div class="item-det mb-3 mt-5">
								<ul class="d-flex">
									<li><a href="#" class="icons text-dark mr-4"><i class="fa fa-video-camera text-muted mr-1"></i> Video: <?php echo htmlentities($row['id']);?> </a>
									</li>
									
									<li><a href="#" class="icons text-dark"><i class="fa fa-video-camera text-muted mr-1"></i> Course: <?php echo htmlentities($row['cource_name']);?>  </a>
									</li>

								</ul>
								<h2 class="text-dark2 font-weight-bold mt-2"><?php echo htmlentities($row['video_name']);?></h2>
								
							</div>

							<div class="mb-4">
								<p><?php echo htmlentities($row['description']);?></p>
							</div>

							
						</div>


					</div>
				</div>
				<?php $cid=$row['cource_id'];
			 } ?>

			</div>
			<!--Right Side Content-->
			<div class="col-xl-4 col-lg-4 col-md-12">
		

				<div class="card-header">
							<h3 class="card-title">
							More Videos </h3>
						</div>
				
	
  <?php
                      
                     

                        $sql = "select * from videos where cource_id='$cid'";

                        $result = mysqli_query($con, $sql) or die("Query Failed.");
                        if(mysqli_num_rows($result) > 0){
                          while($row = mysqli_fetch_assoc($result)) {
                      ?>
                     				<div class="card card-aside">
						<div class="card-body2">
							<div class="card-item d-flex">
							<video  class="w-50 h-9" width="100%" height="" style="background-color: #111">
  <source src="admin/videos/<?php echo htmlentities($row['video_file']);?>" type="video/mp4">
  <source src="mov_bbb.ogg" type="video/ogg">
</video>
							
								<div class="ml-4">
									<ul class="d-flex">
									<li><a href="more_lectures.php?sid=<?php echo $row['id']?>" class="icons text-dark mr-4"><i class="fa fa-video-camera text-muted mr-1"></i> Video: <?php echo htmlentities($row['id']);?> </a>
									</li>
																	
								</ul>
									<a href="more_lectures.php?sid=<?php echo $row['id']?>"><h5 class="font-weight-bold mt-2"><?php echo mb_strimwidth($row['video_name'], 0, 25, "..."); ?></h5></a>
									<p><?php echo mb_strimwidth($row['description'], 0, 15, "..."); ?></p>
								</div>
							</div>
						</div>
					</div>
				<?php } } ?>
			</div>
			<!--/Right Side Content-->
		</div>
	</div>
</section>
<!--/Section-->

<?php include("footer.php")?>