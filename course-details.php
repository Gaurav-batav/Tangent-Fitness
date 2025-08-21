<?php
session_start();
error_reporting(0);
include 'include/config.php';

// Check if user is logged in and has purchased the course
if(strlen($_SESSION['login'])) {
    $user_id = $_SESSION['id'];
    $course_id = intval($_GET['id']);
    $check_purchase = mysqli_query($con, "SELECT * FROM purchase_cource WHERE u_id='$user_id' AND cource_id='$course_id'");
    
    if(mysqli_num_rows($check_purchase) > 0) {
        // User already purchased - redirect directly to course content
        header("location:course-lectures.php?id=".$course_id);
        exit();
    }
}
?>
<?php include("header.php")?>
<!--Section-->
<section class="sptb mt-8">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <!--Classified Description-->
                <div class="card overflow-hidden">
                    <?php
                    $id = intval($_GET['id']);
                    $ret = mysqli_query($con, "SELECT * FROM cources WHERE id='$id'");
                    $num = mysqli_num_rows($ret);
                    if($num > 0) {
                        while ($row = mysqli_fetch_array($ret)) {?>    
                            <div class="card-body">
                                <div class="product-slider">
                                    <div id="carousel" class="carousel slide" data-ride="carousel">
                                        <div class="arrow-ribbon bg-secondary"> <i class="fa fa-rupee"></i> <?php echo htmlentities($row['fees']);?></div>
                                        <div class="item-card9-imgs" style="height:500px">
                                            <div class="carousel-item active"> <img src="admin/cource_cover/<?php echo htmlentities($row['cource_cover']);?>" alt="img"> </div>
                                        </div>
                                    </div>
                                    <p class="text-bold mt-2">
                                        <i class="fa fa-calendar"></i>
                                        <?php echo htmlentities($row['cource_duration']); ?> Month Access from purchase date
                                    </p>
                                    <div class="item-det mb-4 mt-6">
                                        <h2 class="text-dark2 font-weight-bold"><?php echo htmlentities($row['cource_name']);?> </h2>
                                        <ul class="d-flex">
                                            <li>
                                                <?php
                                                $user = mysqli_query($con, "SELECT * FROM videos WHERE cource_id='$id'") or die(mysqli_error($con)); 
                                                $total = mysqli_num_rows($user);
                                                ?><span class="icons text-muted"><i class="fa fa-video-camera text-muted mr-1"></i> <?php echo $total; ?> Video Lectures</span>
                                            </li>
                                        </ul>
                                    </div>
                                    <div class="mb-4">
                                        <p><?php echo htmlentities($row['description']);?></p>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="item-card9-footer d-flex">
                                        <div class="ml-auto">
                                            <?php 
                                            if(strlen($_SESSION['login'])) {
                                                // This check is redundant now but kept for other cases
                                                echo '<a href="purchase_cource.php?id='.$row['id'].'" class="btn btn-primary icons"><i class="fa fa-paper-plane-o mr-1"></i> Enroll Now!</a>';
                                            } else {
                                                // Not logged in - store course URL and redirect to register
                                                $_SESSION['course_redirect'] = "purchase_cource.php?id=".$id;
                                                echo '<a href="register.php" class="btn btn-primary icons"><i class="fa fa-paper-plane-o mr-1"></i> Enroll Now!</a>';
                                            }
                                            ?>                                                        
                                        </div>
                                    </div>
                                </div>
                            <?php } 
                        } ?>
                    </div>
                </div>
            </div>
            <!--Right Side Content-->
            <div class="col-xl-4 col-lg-4 col-md-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Top Courses opted by Doctors</h3>
                    </div>
                    <div class="card-body pb-3">
                        <ul class="vertical-scroll">
                            <li class="news-item">
                                <table>
                                    <?php $query = mysqli_query($con, "SELECT * FROM cources WHERE status='active'");
                                    $cnt = 1;
                                    while($row = mysqli_fetch_array($query)) {?> 
                                        <tr>
                                            <td><img src="admin/cource_cover/<?php echo htmlentities($row['cource_cover']);?>" alt="img" class="w-9"/></td>
                                            <td class="pl-4"><h6 class="about"><?php echo mb_strimwidth($row['cource_name'], 0, 25, "..."); ?> </h6><a href="course-details.php?id=<?php echo $row['id']?>" class="btn-link">Read More</a><span class="float-right font-weight-bold text-dark2"><i class="fa fa-rupee"></i><?php echo htmlentities($row['fees']);?></span></td>
                                        </tr>
                                    <?php } ?>
                                </table>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
            <!--/Right Side Content-->
        </div>
    </div>
</section>
<!--/Section-->
<?php include("footer.php")?>