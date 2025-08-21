<?php
session_start();
error_reporting(0);
include 'include/config.php';

// Check if user is logged in
if(!isset($_SESSION['login'])) {
    $_SESSION['error'] = "Please login to access this course";
    header("location:login.php");
    exit();
}

// Validate course ID
$course_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($course_id <= 0) {
    $_SESSION['error'] = "Invalid course ID";
    header("location:my-courses.php");
    exit();
}

$user_id = $_SESSION['id'];

// Check if course is purchased and not expired
$check_access = mysqli_query($con, "SELECT * FROM purchase_cource 
                                  WHERE u_id='$user_id' 
                                  AND cource_id='$course_id' 
                                  AND payment_status='paid'
                                  AND expire_date >= NOW()");
                                  
if(mysqli_num_rows($check_access) == 0) {
    $_SESSION['error'] = "Your access to this course has expired or you haven't purchased it yet";
    header("location:purchase_cource.php?id=".$course_id);
    exit();
}

// Display countdown timer for testing (2 minute expiration)
$expiry_data = mysqli_fetch_assoc($check_access);
$expiry_time = strtotime($expiry_data['expire_date']);
$current_time = time();
$time_left = $expiry_time - $current_time;
?>
<?php include("header.php")?>

<!-- Display expiration warning for testing -->
<div class="container mt-3">
    <?php if($time_left > 0 && $time_left <= 120): ?>
        <div class="alert alert-warning">
            <i class="fa fa-clock-o"></i> Testing: Your access expires in <span id="countdown"></span>
        </div>
        <script>
            // Countdown timer for testing
            var timeLeft = <?php echo $time_left; ?>;
            function countdown() {
                timeLeft--;
                var minutes = Math.floor(timeLeft / 60);
                var seconds = timeLeft % 60;
                document.getElementById('countdown').innerHTML = minutes + "m " + seconds + "s";
                if(timeLeft <= 0) {
                    clearInterval(timer);
                    location.reload(); // Will redirect to purchase page due to expired access
                }
            }
            countdown();
            var timer = setInterval(countdown, 1000);
        </script>
    <?php endif; ?>
</div>

<!--Section-->
<section class="sptb mt-8">
    <div class="container-fluid2">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <!--Classified Description-->
                <div class="card overflow-hidden">
                    <?php
                    $query = mysqli_query($con, "SELECT videos.*, cources.cource_name as cource_name, cources.id as cource_id 
                                               FROM videos 
                                               JOIN cources ON cources.id = videos.cource_id 
                                               WHERE cource_id='$course_id' 
                                               LIMIT 1");
                    while($row = mysqli_fetch_array($query)): 
                    ?>
                    <div class="card-body">
                        <div class="product-slider">
                            <div id="carousel" class="carousel slide" data-ride="carousel">
                                <div class="arrow-ribbon bg-secondary">Tangent Fitness</div>
                                <div class="carousel-inner">
                                    <div class="carousel-item active"> 
                                        <?php
                                        $video_type = $row['video_type'];
                                        if($video_type == 'Youtube'): ?>
                                            <iframe width="100%" height="410" src="<?php echo htmlentities($row['youtube_link']); ?>" 
                                                    title="YouTube video player" frameborder="0" 
                                                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                                    allowfullscreen></iframe>
                                        <?php elseif($video_type == 'Vimeo'): ?>
                                            <iframe width="100%" height="410" src="<?php echo htmlentities($row['vimeo_link']); ?>" 
                                                    title="Vimeo video player" frameborder="0" 
                                                    allow="autoplay; fullscreen; picture-in-picture" 
                                                    allowfullscreen></iframe>
                                        <?php else: ?>
                                            <video width="100%" height="410" controls>
                                                <source src="admin/videos/<?php echo htmlentities($row['video_file']); ?>" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                            <div class="item-det mb-3 mt-5">
                                <ul class="d-flex">
                                    <li>
                                        <a href="#" class="icons text-dark mr-4">
                                            <i class="fa fa-video-camera text-muted mr-1"></i> 
                                            Video: <?php echo htmlentities($row['id']); ?>
                                        </a>
                                    </li>
                                    <li>
                                        <a href="#" class="icons text-dark">
                                            <i class="fa fa-video-camera text-muted mr-1"></i> 
                                            Course: <?php echo htmlentities($row['cource_name']); ?>
                                        </a>
                                    </li>
                                </ul>
                                <h2 class="text-dark2 font-weight-bold mt-2"><?php echo htmlentities($row['video_name']); ?></h2>
                            </div>
                            <div class="mb-4">
                                <p><?php echo htmlentities($row['description']); ?></p>
                            </div>
                        </div>
                    </div>
                    <?php 
                    $cid = $row['cource_id'];
                    endwhile; 
                    ?>
                </div>
            </div>
            
            <!--Right Side Content-->
            <div class="col-xl-4 col-lg-4 col-md-12">
                <?php
                $query = mysqli_query($con, "SELECT videos.*, cources.cource_name as cource_name 
                                           FROM videos 
                                           JOIN cources ON cources.id = videos.cource_id 
                                           WHERE cource_id='$course_id' 
                                           LIMIT 1");
                while($row = mysqli_fetch_array($query)):
                ?>
                <div class="card-header">
                    <h3 class="card-title">
                        <?php echo mb_strimwidth(htmlentities($row['cource_name']), 0, 40, "..."); ?>
                    </h3>
                </div>
                <?php endwhile; ?>
                
                <?php
                $sql = "SELECT * FROM videos WHERE cource_id='$cid'";
                $result = mysqli_query($con, $sql);
                if(mysqli_num_rows($result) > 0):
                    while($row = mysqli_fetch_assoc($result)):
                ?>
                <div class="card card-aside">
                    <div class="card-body2">
                        <div class="card-item d-flex">
                            <?php if(!empty($row['video_file'])): ?>
                                <video class="w-50 h-9" width="100%" height="" style="background-color: #111" controls>
                                    <source src="admin/videos/<?php echo htmlentities($row['video_file']); ?>" type="video/mp4">
                                    Your browser does not support the video tag.
                                </video>
                            <?php else: ?>
                                <div class="w-50 h-9 bg-dark d-flex align-items-center justify-content-center">
                                    <i class="fa fa-video-camera fa-3x text-muted"></i>
                                </div>
                            <?php endif; ?>
                            
                            <div class="ml-4">
                                <ul class="d-flex">
                                    <li>
                                        <a href="course-lectures.php?id=<?php echo $course_id; ?>&vid=<?php echo $row['id']; ?>" 
                                           class="icons text-dark mr-4">
                                            <i class="fa fa-video-camera text-muted mr-1"></i> 
                                            Video: <?php echo htmlentities($row['id']); ?>
                                        </a>
                                    </li>
                                </ul>
                                <a href="course-lectures.php?id=<?php echo $course_id; ?>&vid=<?php echo $row['id']; ?>">
                                    <h5 class="font-weight-bold mt-2">
                                        <?php echo mb_strimwidth(htmlentities($row['video_name']), 0, 25, "..."); ?>
                                    </h5>
                                </a>
                                <p><?php echo mb_strimwidth(htmlentities($row['description']), 0, 20, "..."); ?></p>
                            </div>
                        </div>
                    </div>
                </div>
                <?php 
                    endwhile;
                endif;
                ?>
            </div>
            <!--/Right Side Content-->
        </div>
    </div>
</section>
<!--/Section-->

<?php include("footer.php")?>