<?php
session_start();
error_reporting(0);
include('include/config.php');

if(!isset($_SESSION['login'])) {
    header("location:login.php");
    exit();
}

// Handle course removal
if(isset($_GET['del']) && isset($_GET['id'])) {
    $purchase_id = intval($_GET['id']);
    $user_id = $_SESSION['id'];
    
    // Verify the purchase belongs to the user before deleting
    $check_ownership = mysqli_query($con, "SELECT * FROM purchase_cource WHERE id='$purchase_id' AND u_id='$user_id'");
    if(mysqli_num_rows($check_ownership) > 0) {
        mysqli_query($con, "DELETE FROM purchase_cource WHERE id='$purchase_id'");
        $_SESSION['success'] = "Course removed successfully";
    } else {
        $_SESSION['error'] = "Invalid request";
    }
    header("location:my-courses.php");
    exit();
}

// Update expired courses status
$user_id = $_SESSION['id'];
mysqli_query($con, "UPDATE purchase_cource SET payment_status='expired' 
                   WHERE u_id='$user_id' AND expire_date < NOW() AND payment_status='paid'");
?>
<?php include("header.php")?>
<!--Section-->
<section class="sptb mt-8">
    <div class="container">
        <div class="row">
            <div class="col-xl-3 col-lg-12 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">My Dashboard</h3>
                    </div>
                    <div class="card-body text-center item-user border-bottom">
                        <div class="profile-pic">
                            <?php 
                            $profile_pic = '';
                            $query = mysqli_query($con, "SELECT * FROM users WHERE id='".$_SESSION['id']."'");
                            while($row = mysqli_fetch_assoc($query)) {
                                $profile_pic = $row['profile_pic'];
                            }
                            if($profile_pic) { ?>              
                                <img src="profile/<?php echo $profile_pic; ?>" class="brround" alt="user" height="100px" width="100px">
                            <?php } else { ?>
                                <img src="assets/images/faces/male/25.jpg" class="brround" alt="user">
                            <?php } ?>
                            <?php 
                            $query = mysqli_query($con, "SELECT * FROM users WHERE id='".$_SESSION['id']."'");
                            while($row = mysqli_fetch_assoc($query)) {
                                $name = $row['name'];
                                $last_name = $row['last_name'];
                            } ?>
                            <span class="text-dark"><h4 class="mt-3 mb-0 font-weight-semibold"><?php echo $name; ?> <?php echo $last_name; ?></h4></span>
                        </div>
                    </div>
                    <div class="item1-links mb-0">
                        <a href="mydash.php" class="d-flex border-bottom">
                            <span class="icon1 mr-3"><i class="icon icon-user"></i></span> Edit Profile
                        </a>
                        <a href="my-courses.php" class="active d-flex border-bottom">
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
            <div class="col-xl-9 col-lg-12 col-md-12">
                <div class="card mb-0">
                    <div class="card-header">
                        <h3 class="card-title">My Enrolled Courses</h3>
                    </div>
                    <div class="card-body">
                        <?php if(isset($_SESSION['error'])): ?>
                            <div class="alert alert-danger"><?php echo $_SESSION['error']; unset($_SESSION['error']); ?></div>
                        <?php endif; ?>
                        <?php if(isset($_SESSION['success'])): ?>
                            <div class="alert alert-success"><?php echo $_SESSION['success']; unset($_SESSION['success']); ?></div>
                        <?php endif; ?>
                        
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Course Image</th>
                                        <th>Course Name</th>
                                        <th>Enrollment Date</th>
                                        <th>Expiry Date</th>
                                        <th>Fee Paid</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    $user_id = $_SESSION['id'];
                                    $query = mysqli_query($con, "SELECT c.*, pc.id as purchase_id, pc.purchase_date, 
                                                               pc.expire_date, pc.payment, pc.payment_status
                                                          FROM cources c 
                                                          JOIN purchase_cource pc ON c.id = pc.cource_id 
                                                          WHERE pc.u_id = '$user_id' 
                                                          ORDER BY pc.purchase_date DESC");
                                        
                                    $cnt = 1;
                                    if(mysqli_num_rows($query) > 0) {
                                        while($row = mysqli_fetch_array($query)) {
                                            // Determine status
                                            $is_expired = (strtotime($row['expire_date']) < time()) || ($row['payment_status'] == 'expired');
                                            $status = $is_expired ? 'Expired' : 'Active';
                                            $status_class = $is_expired ? 'badge-danger' : 'badge-success';
                                            ?>
                                            <tr>
                                                <td><?php echo $cnt; ?></td>
                                                <td><img src="admin/cource_cover/<?php echo htmlentities($row['cource_cover']); ?>" width="60"></td>
                                                <td><?php echo htmlentities($row['cource_name']); ?></td>
                                                <td><?php echo date('d M Y H:i', strtotime($row['purchase_date'])); ?></td>
                                                <td><?php echo date('d M Y H:i', strtotime($row['expire_date'])); ?></td>
                                                <td><i class="fa fa-rupee"></i> <?php echo htmlentities($row['payment']); ?></td>
                                                <td>
                                                    <span class="badge <?php echo $status_class; ?>">
                                                        <?php echo $status; ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <?php if(!$is_expired): ?>
                                                        <a href="course-lectures.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-primary">
                                                            <i class="fa fa-play"></i> Access
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="purchase_cource.php?id=<?php echo $row['id']; ?>" class="btn btn-sm btn-warning">
                                                            <i class="fa fa-refresh"></i> Renew
                                                        </a>
                                                    <?php endif; ?>
                                                    <a href="my-courses.php?del=1&id=<?php echo $row['purchase_id']; ?>" 
                                                       onclick="return confirm('Are you sure you want to unenroll from this course?')" 
                                                       class="btn btn-sm btn-danger">
                                                        <i class="fa fa-trash"></i> Remove
                                                    </a>
                                                </td>
                                            </tr>
                                            <?php
                                            $cnt++;
                                        }
                                    } else {
                                        echo '<tr><td colspan="8" class="text-center">You haven\'t enrolled in any courses yet.</td></tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/Section-->
<?php include("footer.php")?>