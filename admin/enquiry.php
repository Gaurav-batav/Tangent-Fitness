<?php include'header.php'; ?>
<?php include'sidebar.php'; ?>
<?php
if(strlen($_SESSION['vishal'])==0)
  { 
header('location:index.php');
}
else{
date_default_timezone_set('Asia/Kolkata');// change according timezone
$currentTime = date( 'd-m-Y h:i:s A', time () );


if(isset($_GET['del']))
          {
                  mysqli_query($con,"delete from contact where id = '".$_GET['id']."'");
                  $_SESSION['delmsg']=" Inquiry Deleted Successfully !!";
          }
}
?>


				<!-- Sidebar menu-->
			<!--App-Content-->
				<div class="app-content my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Inquiries</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
								<li class="breadcrumb-item active" aria-current="page">Inquiries</li>
							</ol>
						</div>
						<!--/Page-Header-->

						<div class="row">
							<div class="col-md-12 col-lg-12">
								 <?php if(isset($_POST['submit']))
{?>
 <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button> <strong>Well done!</strong> 
   <?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></div>
<?php } ?>


                  <?php if(isset($_GET['del']))
{?>
 <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><strong>Oh snap!</strong> <?php echo htmlentities($_SESSION['delmsg']);?><?php echo htmlentities($_SESSION['delmsg']="");?></div>
<?php } ?>
								<div class="card">
									 
									<div class="card-header">
										<div class="card-title">Inquiries</div>
									</div>
									
									
									<div class="card-body">
										<div class="table-responsive">
											<table id="example" class="table table-striped table-bordered" >
												<thead>
													<tr>
														<th class="wd-15p">Full name</th>
														<th class="wd-20p">Phone Number</th>
														<th class="wd-15p">E-mail</th>
														<th class="wd-10p">Status</th>
														<th class="wd-25p">Action</th>
													</tr>
												</thead>
												<tbody>

<?php $query=mysqli_query($con,"select * from contact");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
													<tr>
														<td> <?php echo htmlentities($row['name']);?></td>
														<td> <?php echo htmlentities($row['contactno']);?></td>
														<td> <?php echo htmlentities($row['email']);?></td>
														<td> <?php echo htmlentities($row['description']);?></td>
														<td>
												<div class="btn-list">
													
													<a href="enquiry.php?id=<?php echo $row['id']?>&del=delete"onClick="return confirm('Are you sure you want to delete?')" ><button type="button" class="btn btn-icon btn-primary btn-danger" style="margin-top: -08px"><i class="fe fe-trash"></i></button></a>
												</div>
		<div class="modal fade" id="exampleModal3<?php echo $row['id'] ?>" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Update </h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
	<?php 

	$abc=mysqli_query($con,"select * from admin where id='".$row['id']."'") or die(mysqli_error($con));
	$row=mysqli_fetch_array($abc);
?>
						<div class="modal-body">
							<form method="post">
								<div class="row">
								<div class="form-group col-md-6">
									<label for="recipient-name" class="form-control-label">First Name:</label>
									<input type="text" class="form-control" name="first_name" value="<?php echo htmlentities($row['first_name']);?>" placeholder="First Name" id="recipient-name">
								</div>
								<div class="form-group col-md-6">
									<label for="recipient-name" class="form-control-label">Last Name:</label>
									<input type="text" class="form-control"  name="last_name" value="<?php echo htmlentities($row['last_name']);?>" placeholder="Last Name" id="recipient-name">
								</div>
							</div>
								<div class="form-group ">
									<label for="recipient-name" class="form-control-label">Phone Number:</label>
									<input type="text" class="form-control" name="phone_number" value="<?php echo htmlentities($row['phone_number']);?>" placeholder="Phone Number" id="recipient-name">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">E-mail:</label>
									<input type="text" class="form-control" name="email" value="<?php echo htmlentities($row['email']);?>" placeholder="E-mail" id="recipient-name">
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Status:</label>
									<select class="form-control" name="status" required="">
										<option value="active">active</option>
										<option value="deactive">deactive</option>
									</select>
								</div>
							</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" name="submit" class="btn btn-primary">Save</button>
						</div>
						</form>
					</div>
				</div>
											</td>
													</tr>
													   <?php
   }
   ?>  
													</tbody>
											</table>
										</div>
									</div>
									<!-- table-wrapper -->
								</div>
								<!-- section-wrapper -->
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
		<a href="#top" id="back-to-top"><i class="fa fa-rocket"></i></a>

		<!-- JQuery js-->
		<script src="../assets/js/vendors/jquery-3.2.1.min.js"></script>

		<!-- Bootstrap js -->

			</div>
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

		<!-- Data tables -->
		<script src="../assets/plugins/datatable/jquery.dataTables.min.js"></script>
		<script src="../assets/plugins/datatable/dataTables.bootstrap4.min.js"></script>
		<script src="../assets/js/datatable.js"></script>

		<!-- Select2 js -->
		<script src="../assets/plugins/select2/select2.full.min.js"></script>

		<!-- Custom scroll bar Js-->
		<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

		<!--Counters -->
		<script src="../assets/plugins/counters/counterup.min.js"></script>
		<script src="../assets/plugins/counters/waypoints.min.js"></script>

		<!-- Custom Js-->
		<script src="../assets/js/admin-custom.js"></script>

	</body>
</html>