<?php
session_start();
error_reporting(0);
include('include/config.php');

if(!isset($_SESSION['login'])) {
    $_SESSION['book_redirect'] = "purchase_book.php?id=".$_GET['id'];
    header("location:register.php");
    exit();
}

$book_id = intval($_GET['id']);
$user_id = $_SESSION['id'];

// Check if already purchased and not expired
$check_purchase = mysqli_query($con, "SELECT pb.*, b.book_duration as original_duration 
                                     FROM purchase_books pb
                                     LEFT JOIN books b ON pb.book_id = b.id
                                     WHERE pb.u_id='$user_id' 
                                     AND pb.book_id='$book_id' 
                                     AND pb.payment_status='paid'
                                     AND pb.expire_date >= NOW()");
                                     
if(mysqli_num_rows($check_purchase) > 0) {
    header("location:book-content.php?id=".$book_id);
    exit();
}

// Check if expired purchase exists
$check_expired = mysqli_query($con, "SELECT pb.*, b.book_duration as original_duration 
                                   FROM purchase_books pb
                                   LEFT JOIN books b ON pb.book_id = b.id
                                   WHERE pb.u_id='$user_id' 
                                   AND pb.book_id='$book_id' 
                                   AND (pb.expire_date < NOW() OR pb.payment_status='expired')");
$is_expired = mysqli_num_rows($check_expired) > 0;

if(isset($_POST['submit'])) {
    $price = $_POST['payment'];
    date_default_timezone_set('Asia/Kolkata');
    
    // Get current book duration from books table (in months)
    $book_query = mysqli_query($con, "SELECT book_duration FROM books WHERE id='$book_id'");
    $book_data = mysqli_fetch_assoc($book_query);
    $current_duration = $book_data['book_duration'];
    
    if($is_expired) {
        // Renew existing book - extend from current expiration date
        $existing = mysqli_fetch_assoc($check_expired);
        $current_expire = strtotime($existing['expire_date']);
        
        // Use the original purchase duration if available, otherwise use current book duration
        $renewal_duration = !empty($existing['book_duration']) ? $existing['book_duration'] : $current_duration;
        
        // If current expiration is in the past, renew from now
        if($current_expire < time()) {
            $new_expire = strtotime("+$renewal_duration months");
        } else {
            // Extend from existing expiration date
            $new_expire = strtotime("+$renewal_duration months", $current_expire);
        }
        
        $expire_date = date('Y-m-d H:i:s', $new_expire);
        $renewal_date = date('Y-m-d H:i:s');
        
        mysqli_query($con, "UPDATE purchase_books 
                          SET payment='$price', 
                              purchase_date=NOW(), 
                              expire_date='$expire_date', 
                              renewal_date='$renewal_date',
                              payment_status='paid',
                              book_duration='$renewal_duration' 
                          WHERE u_id='$user_id' AND book_id='$book_id'");
    } else {
        // New purchase
        $expire_date = date('Y-m-d H:i:s', strtotime("+$current_duration months"));
        
        mysqli_query($con, "INSERT INTO purchase_books(u_id, book_id, payment, purchase_date, 
                              expire_date, renewal_date, payment_status, book_duration) 
                          VALUES('$user_id', '$book_id', '$price', NOW(), '$expire_date', 
                              NULL, 'paid', '$current_duration')");
    }
    
    header("location:book-content.php?id=".$book_id);
    exit();
}

// Get book details including duration
$book_query = mysqli_query($con, "SELECT b.*, 
                                (SELECT pb.book_duration 
                                 FROM purchase_books pb 
                                 WHERE pb.book_id = b.id AND pb.u_id = '$user_id'
                                 ORDER BY pb.purchase_date DESC LIMIT 1) as purchased_duration
                                FROM books b 
                                WHERE b.id='$book_id'");
$book = mysqli_fetch_array($book_query);

// Format duration display - use purchased duration if available, otherwise use current duration
$display_duration = !empty($book['purchased_duration']) ? $book['purchased_duration'] : $book['book_duration'];
$duration_text = $display_duration . " Month" . ($display_duration > 1 ? "s" : "");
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
                                        <img src="admin/books/<?php echo htmlentities($book['book_cover']); ?>" alt="img" style="width:100%"> 
                                    </div>
                                </div>
                            </div>
                            <div class="item-det mb-4 mt-6">
                                <h2 class="text-dark2 font-weight-bold"><?php echo htmlentities($book['book_name']); ?></h2>
                                <div class="arrow-ribbon bg-secondary"> 
                                    <i class="fa fa-rupee"></i> <?php echo htmlentities($book['discounted_price']); ?>
                                    <del style="font-size: 15px"><i class="fa fa-rupee"></i> <?php echo htmlentities($book['price']); ?></del>
                                </div>
                                <p class="text-muted mt-2"><i class="fa fa-calendar"></i> <?php echo $duration_text; ?> Access from purchase date</p>
                                <?php if($is_expired): 
                                    $expired_data = mysqli_fetch_assoc($check_expired);
                                ?>
                                    <div class="alert alert-danger mt-2">
                                        <i class="fa fa-exclamation-triangle"></i> 
                                        Your access to this book expired on <?php echo date('d M Y H:i', strtotime($expired_data['expire_date'])); ?>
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
                                    <label>Book Price</label>
                                    <input type="text" class="form-control" name="payment" value="<?php echo htmlentities($book['discounted_price']); ?>" readonly>
                                </div>
                                <div class="form-group">
                                    <button type="submit" name="submit" class="btn btn-primary btn-block">
                                        <?php echo $is_expired ? 'Renew Book Access' : 'Purchase Now'; ?>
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
                        <h3 class="card-title">My Books</h3>
                    </div>
                    <div class="card-body pb-3">
                        <ul class="vertical-scroll">
                            <?php 
                            // First update any expired books
                            mysqli_query($con, "UPDATE purchase_books SET payment_status='expired' 
                                              WHERE u_id='$user_id' AND expire_date < NOW() AND payment_status='paid'");
                            
                            $my_books = mysqli_query($con, "SELECT b.*, pb.expire_date, pb.renewal_date, pb.payment_status, pb.book_duration 
                                FROM books b 
                                JOIN purchase_books pb ON b.id = pb.book_id 
                                WHERE pb.u_id = '$user_id'
                                ORDER BY pb.purchase_date DESC");
                                
                            if(mysqli_num_rows($my_books) > 0) {
                                while($my_book = mysqli_fetch_array($my_books)) {
                                    // Use the same precise datetime check as the main content
                                    $is_expired = (strtotime($my_book['expire_date']) < time()) || ($my_book['payment_status'] == 'expired');
                                    $status_class = $is_expired ? 'text-danger' : 'text-success';
                                    $book_duration_text = $my_book['book_duration'] . " Month" . ($my_book['book_duration'] > 1 ? "s" : "");
                                    ?>
                                    <li class="news-item">
                                        <table>
                                            <tr>
                                                <td><img src="admin/books/<?php echo htmlentities($my_book['book_cover']); ?>" alt="img" class="w-9"/></td>
                                                <td class="pl-4">
                                                    <h6 class="about"><?php echo mb_strimwidth($my_book['book_name'], 0, 25, "..."); ?></h6>
                                                    <small class="<?php echo $status_class; ?>">
                                                        <?php echo $is_expired ? 'Expired' : 'Active'; ?>
                                                        <br>Expires: <?php echo date('d M Y H:i', strtotime($my_book['expire_date'])); ?>
                                                        <br>Duration: <?php echo $book_duration_text; ?>
                                                        <?php if($my_book['renewal_date']): ?>
                                                            <br>Renewed: <?php echo date('d M Y H:i', strtotime($my_book['renewal_date'])); ?>
                                                        <?php endif; ?>
                                                    </small><br>
                                                    <?php if(!$is_expired): ?>
                                                        <a href="book-content.php?id=<?php echo $my_book['id']?>" class="btn-link">Read Now</a>
                                                    <?php else: ?>
                                                        <a href="purchase_book.php?id=<?php echo $my_book['id']?>" class="btn-link">Renew Access</a>
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        </table>
                                    </li>
                                    <?php
                                }
                            } else {
                                echo "<li>You haven't purchased any books yet.</li>";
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