<?php include'header.php'; ?>
<?php include'sidebar.php'; ?>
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
  $cource_id=$_POST['cource_id'];
  $video_name=$_POST['video_name'];
  $video_type=$_POST['video_type'];
  $youtube_link=$_POST['youtube_link'];
  $vimeo_link=$_POST['vimeo_link'];
  $video_file=$_FILES["video_file"]["name"];
  $description=$_POST['description'];
   $status=$_POST['status'];

$query=mysqli_query($con,"select max(id) as id from videos");
  $result=mysqli_fetch_array($query);
   $productid=$result['id']+1;
  $dir="videos/";
if(!is_dir($dir)){
    mkdir("videos/");
  }


    move_uploaded_file($_FILES["video_file"]["tmp_name"],"videos/".$_FILES["video_file"]["name"]);


$sql=mysqli_query($con,"insert into videos(id,cource_id,video_name,video_type,youtube_link,vimeo_link,video_file,description,status) values('$id','$cource_id','$video_name','$video_type','$youtube_link','$vimeo_link','$video_file','$description','$status')");
$_SESSION['msg']="Video Created Successfully !!";

}

if(isset($_GET['del']))
      {
              mysqli_query($con,"delete from cources where id = '".$_GET['id']."'");
                  $_SESSION['delmsg']=" Cource deleted !!";
      }
}
?>
 <link href="../assets/plugins/fileuploads/css/dropify.css" rel="stylesheet" type="text/css" />
				<!--App-Content-->
				<div class="app-content  my-3 my-md-5">
					<div class="side-app">

						<!--Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Upload Video </h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Home</a></li>
								<li class="breadcrumb-item active" aria-current="page">Upload Video</li>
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
						<div class="row ">
							<div class="col-lg-4">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Upload Video</h3>
									</div>
	                          
							<div class="card-body">
								  <form method="post" enctype="multipart/form-data">
										<div class="form-group col-md-12">
									<label for="recipient-name" class="form-control-label">Video Type:</label>
									<select class="form-control" name="video_type" id="video_type" required="">
									 <option >Choose Option</option>
                                     <option value="Youtube">Youtube</option>
                                     <option value="Vimeo">Vimeo</option>
                                    <!--   <option value="Brower">Brower</option> -->
									</select>
								</div>			
                             <div class="form-group Youtube box">
									<label for="recipient-name" class="form-control-label">youtube:</label>
									<input type="text" class="form-control" name="youtube_link" placeholder="Youtube Link" id="youtube_link">
								</div>
								<div class="form-group Vimeo box">
									<label for="recipient-name" class="form-control-label">vimeo:</label>
									<input type="text" class="form-control" name="vimeo_link" placeholder="Vimeo Link" id="vimeo_link">
								</div>
								<!-- <div class="form-group Brower box">
								 	<label for="recipient-name" class="form-control-label">Cource Cover:</label>
                                 <div class="custom-file">
									<input type="file" class="custom-file-input" name="video_file" id="imgInp"  accept=" .mp4 , .MOV " >
									<label class="custom-file-label">Choose file</label>
									</div>
									<br><br>
									<center> 
										<video id="blah" src="cource_cover/avatar.png" height="100px"></video></center>
								 </div> -->
								
								</div>
								</div>
							</div>
							<div class="col-lg-8">
								<div class="card">
									<div class="card-header">
										<h3 class="card-title">Video Details</h3>
									</div>
									<div class="card-body">
										<div class="row">
											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Cource Name</label>
													<select class="form-control" name="cource_id" id="cource_id" required="">
														<option>Choose Cource</option>
			 <?php $query=mysqli_query($con,"select * from cources where status='active' order by id desc"); while($row=mysqli_fetch_array($query))
{?>
			<option value="<?php echo $row['id'];?>"><?php echo $row['cource_name'];?></option>
           <?php
                        }
                        ?>
                    </select>
												</div>
											</div>
											<div class="col-sm-6 col-md-6">
												<div class="form-group">
													<label class="form-label">Video Name</label>
													<input type="text" class="form-control" placeholder="Video Name" name="video_name" >
												</div>
											</div>
											
											<div class="col-md-12">
												<div class="form-group mb-0">
													<label class="form-label">About Me</label>
													<textarea rows="5" name="description" class="form-control" placeholder="Enter About your description"></textarea>
												</div>
											</div>

											<div class="col-md-5">
												<div class="form-group">
													<label class="form-label">Status</label>
													<select class="form-control custom-select" name="status">
														<option>--Select--</option>
														<option value="active">Active</option>
														<option value="deactive">Deactive</option>
													</select>
												</div>
											</div>
										</div>
									</div>
									<div class="card-footer text-right">
										
										<button type="submit" name="submit" class="btn btn-primary">Upload</button>
									</div>
								</div>
								</form>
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
<script>
imgInp.onchange = evt => {
  const [file] = imgInp.files
  if (file) {
    blah.src = URL.createObjectURL(file)
  }
}
</script>
    </body>
</html>