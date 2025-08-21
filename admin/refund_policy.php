<?php include'header.php'?>
<?php

if(isset($_POST['submit']))
{
  $policy=$_POST['policy'];
 
$sql=mysqli_query($con,"update privacy_policy set policy='$policy',updationDate='$currentTime' where id='1'");
$_SESSION['msg']="Privacy Policy Create Successfully !!";

}

?>
<link href="../assets/plugins/wysiwyag/richtext.css" rel="stylesheet" />
				<!--/App-Header-->
<?php include'sidebar.php'?>

				<!-- App-Content-->
				<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Privacy Policy</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Privacy Policy</li>
							</ol>
						</div>
						<!-- Page-Header-->
 <?php if(isset($_POST['submit']))
{?>
 <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button> <strong>Well done!</strong> 
   <?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></div>
<?php } ?>
						<div class="row row-cards">
							<div class="col-md-12">
								<div class="card">

									<div style="float:right">
									<button class="btn btn-primary text-right" data-toggle="modal" data-target="#largeModal" style="float:right;margin-right: 10px;margin-top: 10px" >Update</button>
								</div>
									<hr style="margin-top: 08px">
									
								
									<div class="card-body">
										<!-- <textarea class="content" name="example"></textarea> -->
<?php
 $id=intval($_GET['1']);
 $query=mysqli_query($con,"select * from privacy_policy where id='1'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
										<p style="color:#111"><?php echo mb_strimwidth($row['policy'], 0, 35, "..."); ?></p>
									<?php } ?>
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

												<div id="largeModal" class="modal fade">
				<div class="modal-dialog modal-lg" role="document">
					<div class="modal-content ">
						<div class="modal-header pd-x-20">
							<h6 class="modal-title">Add Policy</h6>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
						 <form method="post" enctype="multipart/form-data">
	<div class="modal-body">
					<div class="row">
						<?php
						 $id=intval($_GET['1']);
						  $query=mysqli_query($con,"select * from privacy_policy where privacy_policy.id='1'");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
							<div class="form-group">
									<div class="card-body">
										<textarea class="content" name="policy"><?php echo htmlentities($row['policy']);?></textarea>
									</div>
								</div>
							<?php } ?>
							</div>
					
					</div>
					
						<div class="modal-footer">
						<button type="submit" class="btn btn-secondary" name="submit" value="Update">Update</button>
						</div>
						</form>
					</div>
				</div><!-- modal-dialog -->
			</div><!-- modal -->
			
	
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

		<!-- WYSIWYG Editor js -->
		<script src="../assets/plugins/wysiwyag/jquery.richtext.js"></script>
		<script src="../assets/js/formeditor.js"></script>

		<!-- Custom scroll bar Js-->
		<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

		<!--Counters -->
		<script src="../assets/plugins/counters/counterup.min.js"></script>
		<script src="../assets/plugins/counters/waypoints.min.js"></script>

		<!-- Custom Js-->
		<script src="../assets/js/admin-custom.js"></script>

	</body>
</html>