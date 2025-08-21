<?php
session_start();
error_reporting(0);
include 'include/config.php';

// Check if user is logged in
if(!isset($_SESSION['login'])) {
    $_SESSION['error'] = "Please login to access this book";
    header("location:login.php");
    exit();
}

// Validate book ID
$book_id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if($book_id <= 0) {
    $_SESSION['error'] = "Invalid book ID";
    header("location:my_books.php");
    exit();
}

$user_id = $_SESSION['id'];

// Check if book is purchased and not expired
$check_access = mysqli_query($con, "SELECT * FROM purchase_books 
                                  WHERE u_id='$user_id' 
                                  AND book_id='$book_id' 
                                  AND payment_status='paid'
                                  AND expire_date >= NOW()");
                                  
if(mysqli_num_rows($check_access) == 0) {
    $_SESSION['error'] = "Your access to this book has expired or you haven't purchased it yet";
    header("location:purchase_book.php?id=".$book_id);
    exit();
}

// Display countdown timer for testing (2 minute expiration)
$expiry_data = mysqli_fetch_assoc($check_access);
$expiry_time = strtotime($expiry_data['expire_date']);
$current_time = time();
$time_left = $expiry_time - $current_time;

// Get book details
$book_query = mysqli_query($con, "SELECT * FROM books WHERE id='$book_id'");
$book = mysqli_fetch_array($book_query);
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
<section class="sptb">
    <div class="container">
        <div class="row">
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div class="card mb-0">
                    <div class="card-header">
                        <h3 class="card-title"><?php echo htmlentities($book['book_name']);?></h3>
                        <div class="card-options">
                            <span class="badge badge-<?php echo ($time_left > 0) ? 'success' : 'danger'; ?>">
                                <?php echo ($time_left > 0) ? 'Active' : 'Expired'; ?>
                                <?php if($time_left > 0): ?>
                                    <small>(Expires: <?php echo date('d M Y H:i', $expiry_time); ?>)</small>
                                <?php endif; ?>
                            </span>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <img src="admin/books/<?php echo htmlentities($book['book_cover']);?>" alt="Book Cover" class="img-fluid">
                            </div>
                            <div class="col-md-8">
                                <h4>Book Description</h4>
                                <p><?php echo htmlentities($book['description']);?></p>
                                
                                <?php if($time_left > 0): ?>
                                    <div class="mt-4">
                                        <h4>Access Your Book</h4>
                                        <?php if(!empty($book['file'])): ?>
                                            <a href="admin/books/<?php echo htmlentities($book['file']);?>" class="btn btn-primary" download>
                                                <i class="fa fa-download"></i> Download Book
                                            </a>
                                            <a href="admin/books/<?php echo htmlentities($book['file']);?>" class="btn btn-success" target="_blank">
                                                <i class="fa fa-book"></i> Read Online
                                            </a>
                                        <?php else: ?>
                                            <div class="alert alert-warning">
                                                Book content not available yet. Please check back later.
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php else: ?>
                                    <div class="alert alert-danger mt-4">
                                        <i class="fa fa-exclamation-triangle"></i> Your access to this book has expired
                                        <a href="purchase_book.php?id=<?php echo $book_id; ?>" class="btn btn-warning btn-sm float-right">
                                            <i class="fa fa-refresh"></i> Renew Access
                                        </a>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/Section-->
<?php include("footer.php")?>