<?php
session_start();
error_reporting(0);
include('include/config.php');

// Code for User login
if(isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    $query = mysqli_query($con, "SELECT * FROM users WHERE email='$email' and password='$password'");
    $num = mysqli_fetch_array($query);
    
    if($num > 0) {
        $_SESSION['login'] = $email;
        $_SESSION['id'] = $num['id'];
        $_SESSION['username'] = $num['name'];
        
        // Check if there's a course redirect URL in session
        if(isset($_SESSION['course_redirect'])) {
            $redirect_url = $_SESSION['course_redirect'];
            unset($_SESSION['course_redirect']);
            header("location:".$redirect_url);
            exit();
        } else {
            // Default redirect
            header("location:index.php");
            exit();
        }
    } else {
        $_SESSION['errmsg'] = "Invalid email id or Password";
        header("location:login.php");
        exit();
    }
}
?>
<?php include("header.php")?>
<!--Login-Section-->
<section class="sptb mt-9">
    <div class="container customerpage">
        <div class="row">
            <div class="single-page">
                <div class="col-lg-5 col-xl-6 col-md-6 d-block mx-auto">
                    <div class="wrapper wrapper2">
                        <form id="login" method="post" class="card-body" tabindex="500">
                            <p style="color:red"><?php
                            echo htmlentities($_SESSION['errmsg']);
                            ?>
                            <?php
                            echo htmlentities($_SESSION['errmsg']="");
                            ?></p>
                            <h3>Login</h3>
                            <div class="mail">
                                <input type="email" name="email" placeholder="Ex. xyz@gmail.com" required>
                                <label>Enter your Email</label>
                            </div>
                            <div class="passwd">
                                <input type="password" name="password" placeholder="***********" required>
                                <label>Password</label>
                            </div>
                            <div class="submit">
                                <input type="submit" value="Login" class="btn btn-primary btn-block" name="login">
                            </div>
                            <p class="mb-2"><a href="forgot.html">Forgot Password</a></p>
                            <p class="text-dark mb-0">Don't have account?<a href="register.php" class="text-primary ml-1">Sign UP</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<!--/Login-Section-->
<?php include("footer.php")?>