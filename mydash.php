<?php 
session_start();
error_reporting(0);
include('include/config.php');
?>
<?php include("header.php")?>
<section class="sptb mt-8">
	<div class="container">
		<div class="row">
			<!-- Sidebar -->
			<div class="col-xl-3 col-lg-12 col-md-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title">My Dashboard</h3>
					</div>
					<div class="card-body border-bottom text-center">
                            <?php 
                                $query = mysqli_query($con, "SELECT * FROM users WHERE id='".$_SESSION['id']."'");
                                $user = mysqli_fetch_assoc($query);
                                $profile_pic = $user['profile_pic'];
                                $name = $user['name'];
                                $last_name = $user['last_name'];
                            ?>

                            <!-- Profile Picture Form (in sidebar) -->
                            <form id="profilePicForm" method="post" enctype="multipart/form-data">
                                <!-- Profile Picture + Camera Icon Overlay -->
                                <div class="profile-user position-relative d-inline-block mb-3" style="width: 150px; height: 150px;">
                                    <!-- Profile Image -->
                                    <img src="<?php echo $profile_pic ? 'profile/' . $profile_pic : 'assets/images/faces/male/25.jpg'; ?>" 
                                         alt="Profile" 
                                         class="rounded-circle img-thumbnail user-profile-image" 
                                         id="blah"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                
                                    <!-- Camera Icon -->
                                    <div class="position-absolute" style="bottom: 5px; right: 5px;">
                                        <label for="imgInp" style="cursor: pointer; background: #fff; border-radius: 50%; padding: 6px; display: inline-block; box-shadow: 0 0 5px rgba(0,0,0,0.2);">
                                            <i class="ri-camera-fill" style="font-size: 1rem;"></i>
                                        </label>
                                    </div>
                                
                                    <!-- Hidden File Input -->
                                    <input type="file" name="profile_pic" id="imgInp" accept=".jpg,.jpeg,.png" style="display: none;">
                                </div>

                                <div class="mt-2">
                                    <input type="hidden" name="old_profile_image" value="<?php echo $profile_pic; ?>">
                                    <button type="button" id="updateProfileBtn" class="btn btn-sm btn-primary">Update Profile Picture</button>
                                </div>
                            </form>
                        <!-- Name -->
                        <div class="text-center mt-3">
                            <h4 class="font-weight-semibold"><?php echo $name . ' ' . $last_name; ?></h4>
                        </div>
                    </div>

					<div class="item1-links mb-0">
						<a href="mydash.php" class="active d-flex border-bottom">
							<span class="icon1 mr-3"><i class="icon icon-user"></i></span> Edit Profile
						</a>
						<a href="my-courses.php" class="d-flex border-bottom">
							<span class="icon1 mr-3"><i class="icon icon-diamond"></i></span> My Courses
						</a>
						<a href="my_books.php" class="d-flex border-bottom">
							<span class="icon1 mr-3"><i class="fa fa-book"></i></span> My Books
						</a>
						<a href="logout.php" class="d-flex">
							<span class="icon1 mr-3"><i class="icon icon-power"></i></span> Logout
						</a>
					</div>
				</div>
			</div>

			<!-- Main Profile Edit -->
			<div class="col-xl-9 col-lg-12 col-md-12">
				<div class="card mb-0">
					<div class="card-header">
						<h3 class="card-title">Edit Profile</h3>
					</div>
					<div class="card-body">
						<form method="post" action="edit_profile.php" enctype="multipart/form-data">
							<?php 
								$query = mysqli_query($con, "SELECT * FROM users WHERE id='".$_SESSION['id']."'");
								$user = mysqli_fetch_assoc($query);
							?>
							<div class="row">
								<div class="col-sm-6 col-md-6">
									<div class="form-group">
										<label class="form-label">Name</label>
										<input type="text" name="name" class="form-control" value="<?php echo $user['name']; ?>" placeholder="First Name">
									</div>
								</div>
								<div class="col-sm-6 col-md-6">
									<div class="form-group">
										<label class="form-label">Phone Number</label>
										<input type="text" name="contactno" class="form-control" value="<?php echo $user['contactno']; ?>" placeholder="Phone Number">
									</div>
								</div>
								<div class="col-sm-6 col-md-6">
									<div class="form-group">
										<label class="form-label">Email</label>
										<input type="text" name="email" class="form-control" value="<?php echo $user['email']; ?>" placeholder="Email">
									</div>
								</div>
								<div class="col-md-6">
									<div class="form-group">
										<label class="form-label">Address</label>
										<textarea class="form-control" name="Address" rows="1" placeholder="Home Address"><?php echo $user['Address']; ?></textarea>
									</div>
								</div>
								<div class="col-sm-6 col-md-4">
									<div class="form-group">
										<label class="form-label">City</label>
										<input type="text" name="city" class="form-control" value="<?php echo $user['city']; ?>" placeholder="City">
									</div>
								</div>
								<div class="col-sm-6 col-md-3">
									<div class="form-group">
										<label class="form-label">Postal Code</label>
										<input type="number" name="postal_code" value="<?php echo $user['postal_code']; ?>" class="form-control" placeholder="ZIP Code">
									</div>
								</div>
								<div class="col-md-5">
									<div class="form-group">
										<label class="form-label">Country</label>
										<select name="country" class="form-control select2-show-search">
											<option value="<?php echo $user['country']; ?>"><?php echo $user['country']; ?></option>
											<option value="India">India</option>
											<option value="Germany">Germany</option>
											<option value="USA">USA</option>
											<option value="Canada">Canada</option>
											<option value="Afghanistan">Afghanistan</option>
										</select>
									</div>
								</div>
							</div>
							<div class="card-footer">
								<button type="submit" name="submit" class="btn btn-primary">Update Information</button>
							</div>
						</form>
					</div>
				</div>
			</div>
			<!-- End Main -->
		</div>
	</div>
</section>

<script>
document.getElementById('imgInp').onchange = function (evt) {
    const [file] = this.files;
    if (file) {
        document.getElementById('blah').src = URL.createObjectURL(file);
    }
}
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Profile picture preview
    document.getElementById('imgInp').onchange = function(evt) {
        const [file] = this.files;
        if (file) {
            document.getElementById('blah').src = URL.createObjectURL(file);
        }
    };

    // AJAX form submission for profile picture
    document.getElementById('updateProfileBtn').addEventListener('click', function() {
        const formData = new FormData(document.getElementById('profilePicForm'));
        
        fetch('update_profile_pic_user.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert('Profile picture updated successfully');
                // Update the image src to show the new picture (with cache busting)
                document.getElementById('blah').src = data.filePath + '?t=' + new Date().getTime();
            } else {
                alert('Error: ' + data.message);
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the profile picture');
        });
    });
});
</script>
<link href="https://cdn.jsdelivr.net/npm/remixicon@2.5.0/fonts/remixicon.css" rel="stylesheet">
<?php include("footer.php")?>
