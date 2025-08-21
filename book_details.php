<?php 
session_start();
error_reporting(0);
include('include/config.php');

// Check if user is logged in and has purchased the book
if(strlen($_SESSION['login'])) {
    $user_id = $_SESSION['id'];
    $book_id = intval($_GET['id']);
    $check_purchase = mysqli_query($con, "SELECT * FROM purchase_books WHERE u_id='$user_id' AND book_id='$book_id' AND (expire_date IS NULL OR expire_date >= CURDATE())");
    
    if(mysqli_num_rows($check_purchase) > 0) {
        header("location:book-content.php?id=".$book_id);
        exit();
    }
}

// Store the current book URL in session for redirect after registration
if(!isset($_SESSION['login']) && isset($_GET['id'])) {
    $_SESSION['book_redirect'] = "purchase_book.php?id=".intval($_GET['id']);
}
?>
<?php include("header.php")?>
<!--Section-->
<section class="sptb mt-8">
    <div class="container">
        <div class="row">
            <div class="col-xl-8 col-lg-8 col-md-12">
                <!--Book Description-->
                <div class="card overflow-hidden">
                    <?php
                    $book_id = intval($_GET['id']);
                    $ret = mysqli_query($con, "SELECT * FROM books WHERE id='$book_id'");
                    $num = mysqli_num_rows($ret);
                    if($num > 0) {
                        while ($row = mysqli_fetch_array($ret)) {?>    
                            <div class="card-body">
                                <div class="product-slider">
                                    <div class="carousel slide">
                                        <div class="arrow-ribbon bg-secondary"> 
                                            <i class="fa fa-rupee"></i> <?php echo htmlentities($row['discounted_price']);?>/
                                            <del style="font-size: 15px"><i class="fa fa-rupee"></i> <?php echo htmlentities($row['price']);?></del>
                                        </div>
                                        <div class="">
                                            <div class="row">
                                                <div class="col-lg-4 col-md-6 col-sm-6">
                                                    <div class="text-justify">
                                                        <img src="admin/books/<?php echo htmlentities($row['book_cover']);?>" alt="Book Cover" style="max-height: 300px;">
                                                    </div>
                                                </div>
                                                <div class="col-lg-8 col-md-6 col-sm-6">
                                                    <div class="text-justify">
                                                        <h2 class="leading-normal text-bold"><?php echo htmlentities($row['book_name']);?></h2>
                                                        <p class="text-bold">
                                                          <i class="fa fa-calendar"></i> 
                                                          <?php echo $row['book_duration']; ?> Month Access from purchase date
                                                        </p>

                                                        <?php 
                                                        if(strlen($_SESSION['login'])) {
                                                            $check_expired = mysqli_query($con, "SELECT * FROM purchase_books WHERE u_id='$user_id' AND book_id='$book_id' AND expire_date < CURDATE()");
                                                            if(mysqli_num_rows($check_expired) > 0) {
                                                                echo '<div class="alert alert-danger mt-2">
                                                                        <i class="fa fa-exclamation-triangle"></i> Your access to this book has expired
                                                                    </div>';
                                                            }
                                                        }
                                                        ?>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="item-det mb-4 mt-6">
                                        <h4>Description:</h4>
                                        <p><?php echo htmlentities($row['description']);?></p>
                                    </div>
                                </div>
                                <div class="card-footer">
                                    <div class="item-card9-footer d-flex">
                                        <div class="ml-auto">
                                            <?php 
                                            if(strlen($_SESSION['login'])) {
                                                // Check if user has an expired purchase
                                                $check_expired = mysqli_query($con, "SELECT * FROM purchase_books WHERE u_id='$user_id' AND book_id='$book_id' AND expire_date < CURDATE()");
                                                $has_expired = mysqli_num_rows($check_expired) > 0;
                                                
                                                echo '<a href="purchase_book.php?id='.$row['id'].'" class="btn btn-primary btn-block">
                                                        <i class="fa fa-shopping-cart mr-1"></i> '. ($has_expired ? 'Renew Access' : 'Enroll Now') .'
                                                      </a>';
                                            } else {
                                                echo '<a href="register.php" class="btn btn-primary btn-block">
                                                        <i class="fa fa-shopping-cart mr-1"></i> Purchase Now
                                                      </a>';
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
                        <h3 class="card-title">Recommended Books</h3>
                    </div>
                    <div class="card-body pb-3">
                        <ul class="vertical-scroll">
                            <li class="news-item">
                                <table>
                                    <?php 
                                    $query = mysqli_query($con, "SELECT * FROM books WHERE status = 'active' LIMIT 5");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?> 
                                        <tr>
                                            <td><img src="admin/books/<?php echo htmlentities($row['book_cover']);?>" style="height:80px" alt="img" class="w-9"/></td>
                                            <td class="pl-4">
                                                <h6 class="about"><?php echo mb_strimwidth($row['book_name'], 0, 25, "..."); ?> </h6>
                                                <a href="book_details.php?id=<?php echo $row['id']?>" class="btn-link">Details</a>
                                                <span class="float-right font-weight-bold text-dark2">
                                                    <i class="fa fa-rupee"></i> <?php echo htmlentities($row['discounted_price']);?>
                                                </span>
                                            </td>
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