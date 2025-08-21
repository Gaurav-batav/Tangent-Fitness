<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php
if(strlen($_SESSION['vishal'])==0) { 
    header('location:login.php');
} else {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    // Handle Add Course
    if(isset($_POST['submit'])) {
        $cource_name = $_POST['cource_name'];
        $cource_duration = $_POST['cource_duration'];
        $fees = $_POST['fees'];
        $discount = $_POST['discount'];
        $cource_cover = $_FILES["cource_cover"]["name"];
        $description = $_POST['description'];
        $status = $_POST['status'];

        $query = mysqli_query($con,"select max(id) as id from cources");
        $result = mysqli_fetch_array($query);
        $productid = $result['id']+1;
        $dir = "cource_cover/";
        
        if(!is_dir($dir)) {
            mkdir("cource_cover/");
        }

        move_uploaded_file($_FILES["cource_cover"]["tmp_name"],"cource_cover/".$_FILES["cource_cover"]["name"]);
        $id = mt_rand(10000,99999);
        $sql = mysqli_query($con,"insert into cources(id,cource_name,cource_duration,fees,description,cource_cover,status) values('$id','$cource_name','$cource_duration','$fees','$description','$cource_cover','$status')");
        $_SESSION['msg'] = "Course Created Successfully !!";
        echo "<script>window.location.href='cource.php'</script>";
        exit();
    }

    // Handle Delete Course
    if(isset($_GET['del'])) {
        mysqli_query($con,"delete from cources where id = '".$_GET['id']."'");
        $_SESSION['delmsg'] = "Course Deleted Successfully !!";
        echo "<script>window.location.href='cource.php'</script>";
        exit();
    }

    // Handle Update Course
    if(isset($_POST['update'])) {
        $id = $_POST['course_id'];
        $cource_name = $_POST['cource_name'];
        $cource_duration = $_POST['cource_duration'];
        $fees = $_POST['fees'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        
        // Handle file upload
        if($_FILES['cource_cover']['name'] != '') {
            // Delete old file if exists
            $old_file = $_POST['old_cource_cover'];
            if(file_exists("cource_cover/".$old_file) && $old_file != 'avatar.png') {
                unlink("cource_cover/".$old_file);
            }
            
            // Upload new file
            $file_name = rand().'_'.$_FILES['cource_cover']['name'];
            move_uploaded_file($_FILES['cource_cover']['tmp_name'],"cource_cover/".$file_name);
            $cource_cover = $file_name;
        } else {
            $cource_cover = $_POST['old_cource_cover'];
        }
        
        $sql = mysqli_query($con,"update cources set cource_name='$cource_name', cource_duration='$cource_duration', fees='$fees', description='$description', cource_cover='$cource_cover', status='$status' where id='$id'");
        $_SESSION['msg'] = "Course Updated Successfully !!";
        echo "<script>window.location.href='cource.php'</script>";
        exit();
    }
}
?>


				<!-- Sidebar menu-->
			<!--App-Content-->
				<div class="app-content my-3 my-md-5">
					<div class="side-app">

						<!-- Page-Header-->
						<div class="page-header">
							<h4 class="page-title">Active Cource</h4>
							<ol class="breadcrumb">
								<li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
								<li class="breadcrumb-item active" aria-current="page">Active Cource</li>
							</ol>
						</div>
						<!--/Page-Header-->

						<div class="row">
							<div class="col-md-12 col-lg-12">
                                <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg'])) { ?>
                                 <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button> <strong>Well done!</strong> 
                                   <?php echo htmlentities($_SESSION['msg']);?><?php $_SESSION['msg'] = ""; ?></div>
                                <?php } ?>
                                
                                
                                <?php if(isset($_SESSION['delmsg']) && !empty($_SESSION['delmsg'])) { ?>
                                 <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><strong>Oh snap!</strong> <?php echo htmlentities($_SESSION['delmsg']);?><?php $_SESSION['delmsg'] = ""; ?></div>
                                <?php } ?>
								<div class="card">
									 <div class="btn-list" style="padding: 10px">
                        <button type="button" style="float:right" class="btn btn-dark" data-toggle="modal" data-target="#exampleModal4">
                            <i class="fe fe-plus mr-2"></i>Add Course
                        </button>
                    </div>
									<div class="card-header">
										<div class="card-title">Active Cources</div>
									</div>
									
									
									<div class="card-body">
										<div class="table-responsive">
											<table id="example" class="table table-striped table-bordered" >
												<thead>
													<tr>
														<th class="wd-15p">Cource Id</th>
														<th class="wd-15p">Cource name</th>
														<th class="wd-20p">Cource Duration</th>
														<th class="wd-15p">Fees</th>
														<th class="wd-10p">Status</th>
														<th class="wd-25p">Action</th>
													</tr>
												</thead>
												<tbody>
                                                <?php $query=mysqli_query($con,"select * from cources where status='active'");
                                                $cnt=1;
                                                while($row=mysqli_fetch_array($query))
                                                {
                                                ?> 
											 <tr>
                                        <td><?php echo htmlentities($row['id']); ?></td>
                                        <td><?php echo htmlentities($row['cource_name']); ?></td>
                                        <td><?php echo htmlentities($row['cource_duration']); ?></td>
                                        <td><?php echo htmlentities($row['fees']); ?></td>
                                        <td><?php echo htmlentities($row['status']); ?></td>
                                        <td>
                                            <div class="btn-list">
                                                <button type="button" class="btn btn-icon btn-primary btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($row['cource_name']); ?>"
                                                    data-duration="<?php echo $row['cource_duration']; ?>"
                                                    data-fees="<?php echo $row['fees']; ?>"
                                                    data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                                    data-cover="<?php echo $row['cource_cover']; ?>"
                                                    data-status="<?php echo $row['status']; ?>">
                                                    <i class="fe fe-edit"></i>
                                                </button>

                                                <a href="cource.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')">
                                                    <button type="button" class="btn btn-icon btn-primary btn-danger" style="margin-top: -08px">
                                                        <i class="fe fe-trash"></i>
                                                    </button>
                                                </a>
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
		<?php include 'footer.php';?>
			<!--/Footer-->

		</div>
		<!-- Edit Course Modal -->
<div class="modal fade" id="editCourseModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Course</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    <input type="hidden" name="course_id" id="edit_course_id">
                    <input type="hidden" name="old_cource_cover" id="edit_old_cource_cover">
                    <div class="form-group">
                        <label class="form-control-label">Course Name:</label>
                        <input type="text" class="form-control" name="cource_name" id="edit_cource_name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Course Duration (In Month):</label>
                        <input type="number" class="form-control" name="cource_duration" id="edit_cource_duration" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Course Fees:</label>
                        <input type="number" class="form-control" name="fees" id="edit_fees" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Course Cover:</label>
                        <div class="custom-file">
                            <input type="file" class="custom-file-input" name="cource_cover" id="edit_imgInp" accept=".jpg,.jpeg,.png" required >
                            <label class="custom-file-label">Choose file</label>
                        </div>
                        <br><br>
                        <center><img id="edit_blah" src="" height="100px"></center>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Description:</label>
                        <textarea class="form-control" name="description" id="edit_description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Status:</label>
                        <select class="form-control" name="status" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="deactive">Deactive</option>
                        </select>
                    </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" name="update" class="btn btn-primary">Update</button>
            </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="exampleModal4" tabindex="-1" role="dialog"  aria-hidden="true">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<div class="modal-header">
							<h5 class="modal-title" id="example-Modal3">Add Cource </h5>
							<button type="button" class="close" data-dismiss="modal" aria-label="Close">
								<span aria-hidden="true">&times;</span>
							</button>
						</div>
	<div class="modal-body">
							<form method="post" enctype="multipart/form-data">
								<div class="form-group ">
									<label for="recipient-name" class="form-control-label">Cource Name:</label>
									<input type="text" class="form-control" name="cource_name" placeholder="Cource Name" id="recipient-name" required>
								</div>
								<div class="form-group ">
									<label for="recipient-name" class="form-control-label">Cource Duration ( In Month ) :</label>
									<input type="number" class="form-control" name="cource_duration" placeholder="Cource Duration" id="recipient-name" required>
								</div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Cource Fees:</label>
									<input type="number" class="form-control" name="fees" placeholder="Cource Fees" id="recipient-name" required>
								</div>
					            <div class="form-group">
                                    <label for="recipient-name" class="form-control-label">Course Cover:</label>
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input" name="cource_cover" id="imgInp" accept=".jpg,.jpeg,.png" required>
                                        <label class="custom-file-label">Choose file</label>
                                    </div>
                                    <br><br>
                                    <center><img id="blah" src="cource_cover/avatar.png" height="100px"></center>
                                </div>
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Description:</label>
									<textarea class="form-control" name="description" placeholder="Description" required></textarea>
									
								</div> 
								<div class="form-group">
									<label for="recipient-name" class="form-control-label">Status:</label>
									<select class="form-control" name="status" required>
										<option value="active">Active</option>
										<option value="deactive">Deactive</option>
									</select>
								</div>
							</div>
						<div class="modal-footer">
							<button type="reset" class="btn btn-secondary">Reset</button>
							<button type="submit" name="submit" class="btn btn-primary">Create</button>
						</div>
						</form>
					</div>
				</div>
		<!-- Back to top -->
		<a href="#top" id="back-to-top"><i class="fa fa-rocket"></i></a>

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

<script>
// Properly define the image preview variables
document.addEventListener('DOMContentLoaded', function() {
    // Add course form image preview
    const addImgInp = document.getElementById('imgInp');
    const addBlah = document.getElementById('blah');
    
    if(addImgInp && addBlah) {
        addImgInp.onchange = evt => {
            const [file] = addImgInp.files;
            if (file) {
                addBlah.src = URL.createObjectURL(file);
                // Update the file input label
                document.querySelector('#exampleModal4 .custom-file-label').textContent = file.name;
            }
        };
    }

    // Edit course form image preview
    const editImgInp = document.getElementById('edit_imgInp');
    const editBlah = document.getElementById('edit_blah');
    
    if(editImgInp && editBlah) {
        editImgInp.onchange = evt => {
            const [file] = editImgInp.files;
            if (file) {
                editBlah.src = URL.createObjectURL(file);
                // Update the file input label
                document.querySelector('#editCourseModal .custom-file-label').textContent = file.name;
            }
        };
    }

    // Handle edit button click
    $(document).ready(function() {
        $('.edit-btn').click(function() {
            var courseId = $(this).data('id');
            var courseName = $(this).data('name');
            var courseDuration = $(this).data('duration');
            var fees = $(this).data('fees');
            var description = $(this).data('description');
            var cover = $(this).data('cover');
            var status = $(this).data('status');
            
            // Populate the edit form
            $('#edit_course_id').val(courseId);
            $('#edit_cource_name').val(courseName);
            $('#edit_cource_duration').val(courseDuration);
            $('#edit_fees').val(fees);
            $('#edit_description').val(description);
            $('#edit_status').val(status);
            $('#edit_old_cource_cover').val(cover);
            
            // Set the image preview
            if(cover) {
                $('#edit_blah').attr('src', 'cource_cover/' + cover);
            } else {
                $('#edit_blah').attr('src', 'cource_cover/avatar.png');
            }
            
            // Update file input label
            $('.custom-file-label').text(cover || 'Choose file');
            
            // Show the modal
            $('#editCourseModal').modal('show');
        }).on('shown.bs.modal', '#editCourseModal', function () {
            // Bring modal to front when shown
            $(this).css('z-index', 99999);
        });
    });
    
    // Clear form data when modal is closed
    $('#exampleModal4').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $('#blah').attr('src', 'cource_cover/avatar.png');
        $('.custom-file-label').text('Choose file');
    });
});
</script>
</body>
</html>