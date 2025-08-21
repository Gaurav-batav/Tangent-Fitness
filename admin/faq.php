<?php include'header.php'?>
<?php
if(strlen($_SESSION['vishal'])==0)
  { 
header('location:login.php');
}
else{
date_default_timezone_set('Asia/Kolkata');// change according timezone
$currentTime = date( 'd-m-Y h:i:s A', time () );

if(isset($_POST['submit']))
{
  $title=$_POST['title'];
  $description=$_POST['description'];
  $status=$_POST['status'];

$query=mysqli_query($con,"select max(id) as id from books");
  $result=mysqli_fetch_array($query);
   $productid=$result['id']+1;
  $dir="books/";
/*if(!is_dir($dir)){
    mkdir("books/");
  }*/

  $id = mt_rand(100000,999999);
$sql=mysqli_query($con,"insert into faq(id,title,description,status) values('$id','$title','$description','$status')");
$_SESSION['msg']="FAQ Added Successfully !!";

}

if(isset($_POST['submit1']))
{
  $title=$_POST['title'];
  $description=$_POST['description'];
  $status=$_POST['status'];
   $id=intval($_GET['id']);
$sql=mysqli_query($con,"update faq set title='$title',description='$description',status='$status',updationDate='$currentTime' where id='$id'");
$_SESSION['msg']="FAQ Updated Successfully !!";

}
if(isset($_GET['del']))
          {
                  mysqli_query($con,"delete from faq where id = '".$_GET['id']."'");
                  $_SESSION['delmsg']=" FAQ Deleted Successfully !!";
          }
}
?>
<?php include'sidebar.php'?>
				<!--App-Content-->
				<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!--Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Faq</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">faq</li>
							</ol>
						</div>
						<!--Page-Header-->
 <?php if(isset($_POST['submit']))
{?>
 <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button> <strong>Well done!</strong> 
   <?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></div>
<?php } ?>
 <?php if(isset($_GET['del']))
{?>
 <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><strong>Oh snap!</strong> <?php echo htmlentities($_SESSION['delmsg']);?><?php echo htmlentities($_SESSION['delmsg']="");?></div>
<?php } ?>
						<div class="row">

							<div class="col-md-12">
<button class="btn btn-primary text-right" data-toggle="modal" data-target="#exampleModal3" style="float:right;margin-right: 10px;margin-top: 10px" >Add FAQ</button>
<?php $query=mysqli_query($con,"select * from faq");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
								<div class="card">
								<div class="card-body">
										<h4 class="font-weight-semibold"><?php echo htmlentities($row['title']);?></h4>
										<p><?php echo htmlentities($row['description']);?></p>
									</div>
									<div class="btn-list text-right" style="margin-right: 6px;margin-bottom: 3px">
													
												<button type="button" class="btn btn-icon btn-primary btn-warning" data-toggle="modal" data-target="#exampleModal5<?php echo $row['id']?>"><i class="fe fe-edit"></i></button>
													<a href="faq.php?id=<?php echo $row['id']?>&del=delete"onClick="return confirm('Are you sure you want to delete?')" ><button type="button" class="btn btn-icon btn-primary btn-danger"><i class="fe fe-trash"></i></button></a>
													
				<div class="modal fade" id="exampleModal5<?php echo $row['id'] ?>" tabindex="-1" role="dialog" aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Update </h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
	
						<div class="modal-body">
							<form method="post">

							<div class="form-group col-md-12">
									<label for="recipient-name" class="form-control-label">Title Name:</label>
									<input type="text" class="form-control" value="<?php echo htmlentities($row['title']);?>" name="title" placeholder="Title Name">
								</div>
								<div class="form-group col-md-12">
									<label for="recipient-name" class="form-control-label">Description:</label>
									<textarea class="form-control" name="description" placeholder="Description"><?php echo htmlentities($row['description']);?></textarea>
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Status:</label>
									<select class="form-control" name="status" required="">
										<option value="<?php echo htmlentities($row['status']);?>"><?php echo htmlentities($row['status']);?></option>
										<option value="active">active</option>
										<option value="deactive">deactive</option>
									</select>
								</div>
							</div>
						<div class="modal-footer">
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
							<button type="submit" name="submit1" class="btn btn-primary">Save</button>
						</div>
						</form>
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

			<!--Footer-->
			<?php include'footer.php';?>
			<!--/Footer-->

		</div>

		<!-- Back to top -->
		<a href="#top" id="back-to-top" ><i class="fa fa-rocket"></i></a>
	<div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Add FAQ </h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
	
						<div class="modal-body">
							<form method="post">
							<div class="form-group col-md-12">
									<label for="recipient-name" class="form-control-label">Title Name:</label>
									<input type="text" class="form-control" name="title" placeholder="Title Name">
								</div>
								<div class="form-group col-md-12">
									<label for="recipient-name" class="form-control-label">Description:</label>
									<textarea class="form-control" name="description" placeholder="Description"></textarea>
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Status:</label>
									<select class="form-control" name="status" required="">
										<option>Choose Status</option>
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