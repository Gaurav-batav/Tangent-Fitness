<?php include 'header.php'; ?>
<?php
if (strlen($_SESSION['vishal']) == 0) {
    header('location:login.php');
} else {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    if (isset($_POST['submit'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $profile_pic = '';

        if (!empty($_FILES["profile_pic"]["name"])) {
            $file_name = $_FILES["profile_pic"]["name"];
            $file_tmp = $_FILES["profile_pic"]["tmp_name"];
            $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
            $allowed_ext = array("jpg", "jpeg", "png", "gif");

            if (in_array($file_ext, $allowed_ext)) {
                $new_name = uniqid() . "." . $file_ext;
                $upload_path = "../profile/" . $new_name;
                move_uploaded_file($file_tmp, $upload_path);
                $profile_pic = $new_name;

                $sql = mysqli_query($con, "UPDATE admin SET 
                    first_name='$first_name',
                    last_name='$last_name',
                    phone_number='$phone_number',
                    email='$email',
                    profile_pic='$profile_pic',
                    updationDate='$currentTime' 
                    WHERE id='" . $_SESSION['id'] . "'");
            } else {
                $_SESSION['msg'] = "Invalid file type for profile picture.";
            }
        } else {
            $sql = mysqli_query($con, "UPDATE admin SET 
                first_name='$first_name',
                last_name='$last_name',
                phone_number='$phone_number',
                email='$email',
                updationDate='$currentTime' 
                WHERE id='" . $_SESSION['id'] . "'"); 
        } 

        if ($sql) {
            $_SESSION['msg'] = "Profile Updated !!";
             echo "<script>window.location.href='profile.php'</script>";
             exit();
        }
    }
}
?>
<?php include 'sidebar.php'; ?>
<!-- App-Content-->
<div class="app-content  my-3 my-md-5">
    <div class="side-app">

        <!--Page-Header-->
        <div class="page-header">
            <h4 class="page-title">Profile</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Home</a></li>
                <li class="breadcrumb-item active" aria-current="page">Profile</li>
            </ol>
        </div>

        <?php if (isset($_POST['submit'])) { ?>
            <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">x</button>
                <strong>Well done!</strong> <?php echo htmlentities($_SESSION['msg']);
                                            echo htmlentities($_SESSION['msg'] = ""); ?>
            </div>
        <?php } ?>

        <div class="row">
            <div class="col-lg-5 col-xl-4">
                <div class="card card-profile cover-image" data-image-src="../assets/images/photos/gradient3.jpg">
                    <div class="card-body text-center">
                        <?php
                        $query = mysqli_query($con, "SELECT * FROM admin WHERE id='" . $_SESSION['id'] . "'");
                        while ($row = mysqli_fetch_array($query)) {
                            $img = htmlentities($row['profile_pic']);
                            $imgPath = (!empty($img)) ? "../profile/$img" : "../assets/images/faces/male/25.jpg";
                        ?>
                            <img class="rounded-circle shadow" src="<?php echo $imgPath; ?>" alt="Profile Picture" style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #fff;">
                            <h3 class="mb-1 text-white mt-3"><?php echo htmlentities($row['first_name']) . " " . htmlentities($row['last_name']); ?></h3>
                        <?php } ?>
                        <a href="#" class="btn btn-success btn-sm mt-2" data-toggle="modal" data-target="#exampleModal3"><i class="fa fa-pencil" aria-hidden="true"></i> Edit profile</a>
                    </div>
                </div>
            </div>

            <div class="col-lg-7 col-xl-8">
                <div class="card">
                    <div class="card-body">
                        <div id="profile-log-switch">
                            <div class="fade show active">
                                <div class="table-responsive border ">
                                    <table class="table row table-borderless w-100 m-0 ">
                                        <?php
                                        $query = mysqli_query($con, "SELECT * FROM admin WHERE id='" . $_SESSION['id'] . "'");
                                        while ($row = mysqli_fetch_array($query)) {
                                        ?>
                                            <tbody class="col-lg-12 col-xl-6 p-0">
                                                <tr>
                                                    <td><strong>First Name :</strong> <?php echo htmlentities($row['first_name']); ?> </td>
                                                </tr>
                                                <tr>
                                                    <td><strong>E-mail :</strong> <?php echo htmlentities($row['email']); ?></td>
                                                </tr>
                                            </tbody>
                                            <tbody class="col-lg-12 col-xl-6 p-0">
                                                <tr>
                                                    <td><strong>Last Name :</strong> <?php echo htmlentities($row['last_name']); ?></td>
                                                </tr>
                                                <tr>
                                                    <td><strong>Phone :</strong> <?php echo htmlentities($row['phone_number']); ?> </td>
                                                </tr>
                                            </tbody>
                                        <?php } ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<!--Footer-->
<?php include 'footer.php'; ?>
<!--/Footer-->

</div>

<!-- Back to top -->
<a href="#top" id="back-to-top"><i class="fa fa-rocket"></i></a>

<!-- Edit Profile Modal -->
<div class="modal fade" id="exampleModal3" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Profile </h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <form method="post" enctype="multipart/form-data">
                    <?php
                    $query = mysqli_query($con, "SELECT * FROM admin WHERE id='" . $_SESSION['id'] . "'");
                    while ($row = mysqli_fetch_array($query)) {
                    ?>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-control-label">First Name:</label>
                                <input type="text" class="form-control" name="first_name" value="<?php echo htmlentities($row['first_name']); ?>">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-control-label">Last Name:</label>
                                <input type="text" class="form-control" name="last_name" value="<?php echo htmlentities($row['last_name']); ?>">
                            </div>
                        </div>
                        <div class="row">
                            <div class="form-group col-md-6">
                                <label class="form-control-label">E-mail :</label>
                                <input type="email" class="form-control" name="email" value="<?php echo htmlentities($row['email']); ?>">
                            </div>
                            <div class="form-group col-md-6">
                                <label class="form-control-label">Mobile Number:</label>
                                <input type="text" class="form-control" name="phone_number" value="<?php echo htmlentities($row['phone_number']); ?>">
                            </div>
                        </div>
                        <div class="form-group">
                            <label class="form-control-label">Profile Picture:</label>
                            <input type="file" class="form-control" name="profile_pic">
                        </div>
                    <?php } ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                <button type="submit" name="submit" class="btn btn-primary">Save</button>
            </div>
            </form>
        </div>
    </div>
</div>

<!-- JS Files -->
<script src="../assets/js/vendors/jquery-3.2.1.min.js"></script>
<script src="../assets/plugins/bootstrap-4.3.1-dist/js/popper.min.js"></script>
<script src="../assets/plugins/bootstrap-4.3.1-dist/js/bootstrap.min.js"></script>
<script src="../assets/js/vendors/jquery.sparkline.min.js"></script>
<script src="../assets/js/vendors/circle-progress.min.js"></script>
<script src="../assets/plugins/rating/jquery.rating-stars.js"></script>
<script src="../assets/plugins/toggle-sidebar/sidemenu.js"></script>
<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>
<script src="../assets/plugins/counters/counterup.min.js"></script>
<script src="../assets/plugins/counters/waypoints.min.js"></script>
<script src="../assets/js/admin-custom.js"></script>

</body>
</html>
