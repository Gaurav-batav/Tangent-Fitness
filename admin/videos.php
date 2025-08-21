<?php include'header.php'; ?>
 <link href="../assets/plugins/fileuploads/css/dropify.css" rel="stylesheet" type="text/css" />
<?php include'sidebar.php'; ?>
<?php
if(strlen($_SESSION['alogin'])==0)
  { 
header('location:index.php');
}
else{
date_default_timezone_set('Asia/Kolkata');// change according timezone
$currentTime = date( 'd-m-Y h:i:s A', time () );


if(isset($_POST['submit']))
{
  $cource_name=$_POST['cource_name'];
  $cource_duration=$_POST['cource_duration'];
  $fees=$_POST['fees'];
  $discount=$_POST['discount'];
  $description=$_POST['description'];
  $id = mt_rand(10000,99999);
$sql=mysqli_query($con,"insert into cources(id,cource_name,cource_duration,fees,description,status) values('$id','$cource_name','$cource_duration','$fees','$description','active')");
$_SESSION['msg']="Cource Created Successfully !!";

}

if(isset($_POST['submit1']))
{
  $cource_id=$_POST['cource_id'];
  $video_name=$_POST['video_name'];
  $video_type=$_POST['video_type'];
  $youtube_link=$_POST['youtube_link'];
  $vimeo_link=$_POST['vimeo_link'];
  $video_file=$_FILES["video_file"]["name"];
  $description=$_POST['description'];

$query=mysqli_query($con,"select max(id) as id from videos");
  $result=mysqli_fetch_array($query);
   $productid=$result['id']+1;
  $dir="videos/";
if(!is_dir($dir)){
    mkdir("videos/");
  }


    move_uploaded_file($_FILES["video_file"]["tmp_name"],"videos/".$_FILES["video_file"]["name"]);

  $id = mt_rand(100000,999999);
$sql=mysqli_query($con,"insert into videos(id,cource_id,video_name,video_type,youtube_link,vimeo_link,video_file,description,status) values('$id','$cource_id','$video_name','$video_type','$youtube_link','$vimeo_link','$video_file','$description','active')");
$_SESSION['msg']="Video Created Successfully !!";

}
if(isset($_GET['del']))
          {
                  mysqli_query($con,"delete from videos where id = '".$_GET['id']."'");
                  $_SESSION['delmsg']=" Video Deleted Successfully !!";
          }
}
?>


				<!-- Sidebar menu-->
			<!--App-Content-->
				<div class="app-content my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Lecture</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
								<li class="breadcrumb-item active" aria-current="page">Lecture</li>
							</ol>
						</div>
						<!--/Page-Header-->

						<div class="row">
							<div class="col-md-12 col-lg-12">
								 <?php if(isset($_POST['submit']))
{?>
 <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button> <strong>Well done!</strong> 
   <?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></div>
<?php } ?>
	 <?php if(isset($_POST['submit1']))
{?>
 <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button> <strong>Well done!</strong> 
   <?php echo htmlentities($_SESSION['msg']);?><?php echo htmlentities($_SESSION['msg']="");?></div>
<?php } ?>

 <?php if(isset($_GET['del']))
{?>
 <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button><strong>Oh snap!</strong> <?php echo htmlentities($_SESSION['delmsg']);?><?php echo htmlentities($_SESSION['delmsg']="");?></div>
<?php } ?>
								<div class="card">
									 
									<div class="card-header">
										<div class="card-title">Lecture</div>
									</div>
									
									
									<div class="card-body">
										<div class="table-responsive">
											<table id="example" class="table table-striped table-bordered" >
												<thead>
													<tr>
														<th class="wd-15p">Cource Id</th>
														<th class="wd-20p">Cource Name</th>
														<th class="wd-25p">Action</th>
													</tr>
												</thead>
												<tbody>

 <?php $sql=mysqli_query($con,"select id,cource_name  from cources");
while($row=mysqli_fetch_array($sql))
{
    ?>
													<tr>
														<td> <?php echo htmlentities($row['id']);?></td>
														<td> <?php echo htmlentities($row['cource_name']);?></td>
														<td>
												<center><div class="btn-list">
													<a href="cource_details.php?cid=<?php echo $row['id']?>"><button type="button" class="btn btn-icon btn-primary btn-danger"  data-toggle="modal" data-target="#exampleModal3<?php echo $row['id'] ?>">View Lecture</button></a>
												</div></center>
		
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
<div class="modal fade" id="exampleModal4" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Add Lecture </h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
	<div class="modal-body">
							<form method="post">
								
									<div class="form-group">
									<label for="recipient-name" class="form-control-label">Video Name :</label>
									<input type="text" class="form-control" name="video_name" placeholder="Video Name" id="recipient-name">
								</div>
								<div class="row">
								<div class="form-group col-md-6">
									<label for="recipient-name" class="form-control-label">Cource Name:</label>
									<select class="form-control" name="cource_id" required="">
			 <?php $query=mysqli_query($con,"select * from cources where status='active' order by id desc"); while($row=mysqli_fetch_array($query))
{?>
			<option value="<?php echo $row['id'];?>"><?php echo $row['cource_name'];?></option>
           <?php
                        }
                        ?>
                    </select>
				</div>
								
								<div class="form-group col-md-6">
									<label for="recipient-name" class="form-control-label">Video Type:</label>
									<select class="form-control"  name="video_type" required="">
									 <option >Choose Option</option>
                                     <option value="Youtube">Youtube</option>
                                     <option value="Vimeo">Vimeo</option>
                                      <option value="Brower">Brower</option>
									</select>
								</div>
							</div>
							<div class="form-group Youtube box">
									<label for="recipient-name" class="form-control-label">youtube:</label>
									<input type="text" class="form-control" name="youtube_link" placeholder="Youtube Link" id="recipient-name">
								</div>
								<div class="form-group Vimeo box">
									<label for="recipient-name" class="form-control-label">vimeo:</label>
									<input type="text" class="form-control" name="vimeo_link" placeholder="Vimeo Link" id="recipient-name">
								</div>
								<div class="form-group Brower box">
										<label for="recipient-name" class="form-control-label">Brower:</label>
												<input type="file" class="dropify" name="video_file" data-height="180" accept=" .mp4 , .mov , .3gp , .m4a " />
											</div>
							<div class="form-group">
									<label for="recipient-name" class="form-control-label">Description:</label>
									<textarea class="form-control" name="description"></textarea>
								</div>
								<div class="form-group select1">
									<label  class="form-control-label">Status:</label>
									<select class="form-control" name="status" required="">
										<option value="active">active</option>
										<option value="deactive">deactive</option>
									</select>
								</div>
							</div>
						<div class="modal-footer">
							<button type="reset" class="btn btn-secondary">Reset</button>
							<button type="submit" name="submit1" class="btn btn-primary">Create</button>
						</div>
						</form>
					</div>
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
		 <script src="../assets/plugins/fileuploads/js/dropify.js"></script>
		 <script src="../assets/js/select2.js"></script>
		<script src="../assets/js/formelements.js"></script>

  <script>
$(document).ready(function(){
    $("select").change(function(){
        $(this).find("option:selected").each(function(){
            var optionValue = $(this).attr("value");
            if(optionValue){
                $(".box").not("." + optionValue).hide();
                $("." + optionValue).show();
            } else{
                $(".box").hide();
            }
        });
    }).change();
});
</script>
	</body>
</html>