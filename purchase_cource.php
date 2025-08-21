<?php
session_start();
error_reporting(0);
include 'include/config.php';

if(!isset($_SESSION['login'])) {
    $_SESSION['course_redirect'] = "purchase_cource.php?id=".$_GET['id'];
    header("location:register.php");
    exit();
}

$course_id = intval($_GET['id']);
$user_id = $_SESSION['id'];

// Check if already purchased and not expired
$check_purchase = mysqli_query($con, "SELECT * FROM purchase_cource 
                                     WHERE u_id='$user_id' 
                                     AND cource_id='$course_id' 
                                     AND payment_status='paid'
                                     AND expire_date >= NOW()");
                                     
if(mysqli_num_rows($check_purchase) > 0) {
    header("location:course-lectures.php?id=".$course_id);
    exit();
}

// Check if expired course exists
$check_expired = mysqli_query($con, "SELECT * FROM purchase_cource 
                                   WHERE u_id='$user_id' 
                                   AND cource_id='$course_id' 
                                   AND (expire_date < NOW() OR payment_status='expired')");
$is_expired = mysqli_num_rows($check_expired) > 0;

if(isset($_POST['submit'])) {
    $fees = $_POST['payment'];
    date_default_timezone_set('Asia/Kolkata');
    
    // Get course duration from cources table (in months)
    $course_query = mysqli_query($con, "SELECT cource_duration FROM cources WHERE id='$course_id'");
    $course_data = mysqli_fetch_assoc($course_query);
    $duration_months = $course_data['cource_duration']; // This should be 3, 6, or 12 months
    
    if($is_expired) {
        // Renew existing course - extend from current expiration date
        $existing = mysqli_fetch_assoc($check_expired);
        $current_expire = strtotime($existing['expire_date']);
        
        // If current expiration is in the past, renew from now
        if($current_expire < time()) {
            $new_expire = strtotime("+$duration_months months");
        } else {
            // Extend from existing expiration date
            $new_expire = strtotime("+$duration_months months", $current_expire);
        }
        
        $expire_date = date('Y-m-d H:i:s', $new_expire);
        $renewal_date = date('Y-m-d H:i:s'); // Current datetime as renewal date
        
        mysqli_query($con, "UPDATE purchase_cource 
                          SET payment='$fees', 
                              purchase_date=NOW(), 
                              expire_date='$expire_date', 
                              renewal_date='$renewal_date',
                              payment_status='paid',
                              cource_duration='$duration_months' 
                          WHERE u_id='$user_id' AND cource_id='$course_id'");
    } else {
        // New purchase - set expiration based on course duration in months
        $expire_date = date('Y-m-d H:i:s', strtotime("+$duration_months months"));
        
        mysqli_query($con, "INSERT INTO purchase_cource(u_id, cource_id, payment, purchase_date, expire_date, renewal_date, payment_status, cource_duration) 
                          VALUES('$user_id', '$course_id', '$fees', NOW(), '$expire_date', NULL, 'paid', '$duration_months')");
    }
    
    header("location:course-lectures.php?id=".$course_id);
    exit();
}

// Get course details including duration
$course_query = mysqli_query($con, "SELECT * FROM cources WHERE id='$course_id'");
$course = mysqli_fetch_array($course_query);

// Format duration display text
$duration_text = $course['cource_duration'] . " Month" . ($course['cource_duration'] > 1 ? "s" : "");
?>
<?php include("header.php")?>
<!--Section-->
<section class="sptb mt-8">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <div class="card overflow-hidden">
                    <div class="card-body">
                        <div class="product-slider">
                            <div id="carousel" class="carousel slide" data-ride="carousel">
                                <div class="item-card9-imgs">
                                    <div class="carousel-item active"> 
                                        <img src="admin/cource_cover/<?php echo htmlentities($course['cource_cover']); ?>" alt="img" style="width:100%"> 
                                    </div>
                                </div>
                            </div>
                            <div class="item-det mb-4 mt-6">
                                <h2 class="text-dark2 font-weight-bold"><?php echo htmlentities($course['cource_name']); ?></h2>
                                <div class="arrow-ribbon bg-secondary"> 
                                    <i class="fa fa-rupee"></i> <?php echo htmlentities($course['fees']); ?>
                                </div>
                                <p class="text-muted mt-2"><i class="fa fa-calendar"></i> <?php echo $duration_text; ?> Access from purchase date</p>
                                <?php if($is_expired): 
                                    $expired_data = mysqli_fetch_assoc($check_expired);
                                    $expired_date = date('d M Y H:i', strtotime($expired_data['expire_date']));
                                ?>
                                    <div class="alert alert-danger mt-2">
                                        <i class="fa fa-exclamation-triangle"></i> 
                                        Your access to this course expired on <?php echo $expired_date; ?>
                                        <?php if($expired_data['renewal_date']): ?>
                                            <br>Last renewed on: <?php echo date('d M Y H:i', strtotime($expired_data['renewal_date'])); ?>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            </div>
                            
                            <form method="post">
                                <div class="form-group">
                                    <label>Full Name</label>
                                    <input type="text" class="form-control" value="<?php echo htmlentities($_SESSION['username']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Email</label>
                                    <input type="email" class="form-control" value="<?php echo htmlentities($_SESSION['login']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <label>Course Fee</label>
                                    <input type="text" class="form-control" name="payment" value="<?php echo htmlentities($course['fees']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="btn btn-primary btn-block">
                                        <?php echo $is_expired ? 'Renew Course Access' : 'Enroll Now'; ?>
                                    </button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            <!--Right Side Content-->
            <div class="col-xl-4 col-lg-4 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">My Courses</h3>
                    </div>
                    <div class="card-body pb-3">
                        <ul class="vertical-scroll">
                            <?php 
                            // First update any expired courses
                            mysqli_query($con, "UPDATE purchase_cource SET payment_status='expired' 
                                              WHERE u_id='$user_id' AND expire_date < NOW() AND payment_status='paid'");
                            
                            $my_courses = mysqli_query($con, "SELECT c.*, pc.expire_date, pc.renewal_date, pc.payment_status, pc.cource_duration 
                                FROM cources c 
                                JOIN purchase_cource pc ON c.id = pc.cource_id 
                                WHERE pc.u_id = '$user_id'
                                ORDER BY pc.purchase_date DESC");
                                
                            if(mysqli_num_rows($my_courses) > 0) {
                                while($course = mysqli_fetch_array($my_courses)) {
                                    // Use the same precise datetime check as the main content
                                    $is_expired = (strtotime($course['expire_date']) < time()) || ($course['payment_status'] == 'expired');
                                    $status_class = $is_expired ? 'text-danger' : 'text-success';
                                    $course_duration_text = $course['cource_duration'] . " Month" . ($course['cource_duration'] > 1 ? "s" : "");
                                    ?>
                                    <li class="news-item">
                                        <table>
                                            <tr>
                                                <td><img src="admin/cource_cover/<?php echo htmlentities($course['cource_cover']); ?>" alt="img" class="w-9"/></td>
                                                <td class="pl-4">
                                                    <h6 class="about"><?php echo mb_strimwidth($course['cource_name'], 0, 25, "..."); ?></h6>
                                                    <small class="<?php echo $status_class; ?>">
                                                        <?php echo $is_expired ? 'Expired' : 'Active'; ?>
                                                        <br>Expires: <?php echo date('d M Y H:i', strtotime($course['expire_date'])); ?>
                                                        <br>Duration: <?php echo $course_duration_text; ?>
                                                        <?php if($course['renewal_date']): ?>
                                                            <br>Renewed: <?php echo date('d M Y H:i', strtotime($course['renewal_date'])); ?>
                                                        <?php endif; ?>
                                                    </small><br>
                                                    <?php if(!$is_expired): ?>
                                                        <a href="course-lectures.php?id=<?php echo $course['id']?>" class="btn-link">Access Course</a>
                                                    <?php else: ?>
                                                        <a href="purchase_cource.php?id=<?php echo $course['id']?>" class="btn-link">Renew Access</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </li>
                                    <?php
                                }
                            } else {
                                echo "<li>You haven't enrolled in any courses yet.</li>";
                            }
                            ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/Section-->
<?php include("footer.php")?>