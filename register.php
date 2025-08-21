<?php
session_start();
error_reporting(0);
include('include/config.php');

// Enhanced email validation function
function isValidEmail($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) && 
           preg_match('/^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/', $email);
}

// Code user Registration
if(isset($_POST['submit'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $contactno = $_POST['contactno'];
    $password = $_POST['password'];
    $confirmpassword = $_POST['confirmpassword'];
    
    // Server-side validation
    $errors = [];
    
    // Validate name
    if(empty($name)) {
        $errors[] = "Full name is required";
    }
    
    // Validate email format
    if(!isValidEmail($email)) {
        $errors[] = "Please enter a valid email address (e.g., example@domain.com)";
    } else {
        // Check if email already exists
        $check_email = mysqli_query($con, "SELECT email FROM users WHERE email='$email'");
        if(mysqli_num_rows($check_email) > 0) {
            $errors[] = "Email already exists";
        }
    }
    
    // Validate mobile number
    if(!preg_match('/^[0-9]{10}$/', $contactno)) {
        $errors[] = "Mobile number must be 10 digits";
    } else {
        // Check if mobile already exists
        $check_mobile = mysqli_query($con, "SELECT contactno FROM users WHERE contactno='$contactno'");
        if(mysqli_num_rows($check_mobile) > 0) {
            $errors[] = "Mobile number already registered";
        }
    }
    
    // Validate password
    if(strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters";
    }
    
    // Validate password match
    if($password != $confirmpassword) {
        $errors[] = "Passwords do not match";
    }
    
    // If no errors, proceed with registration
    if(empty($errors)) {
        $query = mysqli_query($con, "INSERT INTO users(name,email,contactno,password,status) VALUES('$name','$email','$contactno','$password','Active')");
        
        if($query) {
            // Get the newly registered user
            $query = mysqli_query($con, "SELECT * FROM users WHERE email='$email' and password='$password'");
            $num = mysqli_fetch_array($query);
            
            if($num > 0) {
                $_SESSION['login'] = $email;
                $_SESSION['id'] = $num['id'];
                $_SESSION['username'] = $num['name'];
                
                // Check redirect URLs
                if(isset($_SESSION['course_redirect'])) {
                    $redirect_url = $_SESSION['course_redirect'];
                    unset($_SESSION['course_redirect']);
                    header("location:".$redirect_url);
                    exit();
                }
                if(isset($_SESSION['book_redirect'])) {
                    $redirect_url = $_SESSION['book_redirect'];
                    unset($_SESSION['book_redirect']);
                    header("Location: ".$redirect_url);
                    exit();
                } else {
                    header("location:index.php");
                    exit();
                }
            }
        } else {
            $errors[] = "Registration failed. Please try again.";
        }
    }
    
    // Display errors if any
    if(!empty($errors)) {
        echo "<script>alert('" . implode("\\n", $errors) . "');</script>";
    }
}
?>
<?php include("header.php")?>

<section class="sptb mt-9">
    <div class="container customerpage">
        <div class="row">
            <div class="single-page">
                <div class="col-lg-5 col-xl-6 col-md-6 d-block mx-auto">
                    <div class="wrapper wrapper2">
                        <form class="card-body" method="post" role="form" name="register" onSubmit="return validateForm();" tabindex="500">
                            <h3>Register</h3>
                            <div class="name">
                                <input type="text" id="name" name="name" placeholder="John Doe" required>
                                <label>Enter Your Full Name</label>
                            </div>
                            <div class="name">
                                <input type="text" name="contactno" id="contactno" onBlur="userAvailability2()" 
                                       placeholder="1234567890" pattern="\d{10}" maxlength="10" 
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                <label>Enter Your Mobile Number</label>
                                <span id="user-availability-status2" style="font-size:12px;float:right"></span>
                            </div>
                            <div class="mail">
                                <input type="email" name="email" id="email-field" onBlur="userAvailability()" 
                                       placeholder="example@domain.com" 
                                       pattern="[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$"
                                       title="Please enter a valid email address (e.g., example@domain.com)" required>
                                <label>Email Address</label>
                                <span id="user-availability-status1" style="font-size:12px;float:right"></span>
                                <div class="invalid-feedback">Please enter a valid email address (e.g., example@domain.com)</div>
                            </div>
                            <div class="passwd">
                                <input type="password" id="password" name="password" placeholder="********" 
                                       minlength="6" required>
                                <label>Password (minimum 6 characters)</label>
                            </div>
                            <div class="passwd">
                                <input type="password" id="confirmpassword" name="confirmpassword" 
                                       placeholder="********" minlength="6" required>
                                <label>Confirm Password</label>
                            </div> 
                            <div class="name">
                                <button type="submit" name="submit" class="btn btn-primary btn-block">Register</button>
                            </div>
                            <p class="text-dark mb-0">Already have an account?<a href="login.php" class="text-primary ml-1">Sign In</a></p>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<script type="text/javascript">
function validateForm() {
    // Get form values
    const name = document.register.name.value.trim();
    const email = document.getElementById('email-field').value.trim();
    const contactno = document.register.contactno.value.trim();
    const password = document.register.password.value;
    const confirmpassword = document.register.confirmpassword.value;
    const errors = [];

    // Validate name
    if(name === "") {
        errors.push("Please enter your full name");
        document.register.name.classList.add('is-invalid');
    } else {
        document.register.name.classList.remove('is-invalid');
    }

    // Validate mobile number
    if(!/^\d{10}$/.test(contactno)) {
        errors.push("Mobile number must be exactly 10 digits");
        document.register.contactno.classList.add('is-invalid');
    } else {
        document.register.contactno.classList.remove('is-invalid');
    }

    // Validate email format
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if(!emailRegex.test(email)) {
        errors.push("Please enter a valid email address (e.g., example@domain.com)");
        document.getElementById('email-field').classList.add('is-invalid');
    } else {
        document.getElementById('email-field').classList.remove('is-invalid');
    }

    // Validate password length
    if(password.length < 6) {
        errors.push("Password must be at least 6 characters long");
        document.register.password.classList.add('is-invalid');
    } else {
        document.register.password.classList.remove('is-invalid');
    }

    // Validate password match
    if(password !== confirmpassword) {
        errors.push("Password and Confirm Password do not match");
        document.register.confirmpassword.classList.add('is-invalid');
    } else {
        document.register.confirmpassword.classList.remove('is-invalid');
    }

    // Show errors if any
    if(errors.length > 0) {
        // Focus on first invalid field
        const firstInvalid = document.querySelector('.is-invalid');
        if(firstInvalid) {
            firstInvalid.focus();
        }
        
        alert(errors.join("\n"));
        return false;
    }

    return true;
}

function userAvailability() {
    const email = document.getElementById('email-field').value.trim();
    if(email === "") return;
    
    // Validate email format first
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    if(!emailRegex.test(email)) {
        $("#user-availability-status1").html("<span style='color:red'>Invalid email format</span>");
        return;
    }
    
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "check_availibility.php",
        data:'email='+email,
        type: "POST",
        success:function(data){
            $("#user-availability-status1").html(data);
            $("#loaderIcon").hide();
        },
        error:function (){
            $("#loaderIcon").hide();
        }
    });
}

function userAvailability2() {
    const contactno = document.getElementById("contactno").value.trim();
    if(contactno === "") return;
    
    // Validate mobile number format first
    if(!/^\d{10}$/.test(contactno)) {
        $("#user-availability-status2").html("<span style='color:red'>Must be 10 digits</span>");
        return;
    }
    
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "mobile_availibility.php",
        data:'contactno='+contactno,
        type: "POST",
        success:function(data){
            $("#user-availability-status2").html(data);
            $("#loaderIcon").hide();
        },
        error:function (){
            $("#loaderIcon").hide();
        }
    });
}

// Real-time email validation
document.getElementById('email-field').addEventListener('input', function() {
    const email = this.value.trim();
    const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;
    
    if(email && !emailRegex.test(email)) {
        this.classList.add('is-invalid');
    } else {
        this.classList.remove('is-invalid');
    }
});
</script>

<?php include("footer.php")?>