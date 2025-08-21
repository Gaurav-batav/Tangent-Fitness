<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php
if(strlen($_SESSION['vishal'])==0) { 
    header('location:index.php');
} else {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    // Handle Add Admin
    if(isset($_POST['submit'])) {
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $status = $_POST['status'];
        
        // Check if email already exists
        $check = mysqli_query($con, "SELECT id FROM admin WHERE email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $_SESSION['msg'] = "Email already exists!";
        } else {
            $id = mt_rand(100000, 999999);
            $sql = mysqli_query($con, "INSERT INTO admin(id, first_name, last_name, phone_number, email, password, status) VALUES('$id', '$first_name', '$last_name', '$phone_number', '$email', '$password', '$status')");
            $_SESSION['msg'] = "Admin added successfully!";
        }
        echo "<script>window.location.href='admin_users.php'</script>";
        exit();
    }

    // Handle Update Admin
    if(isset($_POST['update'])) {
        $id = intval($_GET['id']);
        $first_name = $_POST['first_name'];
        $last_name = $_POST['last_name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $status = $_POST['status'];
        
        // Check if email belongs to another admin
        $check = mysqli_query($con, "SELECT id FROM admin WHERE email='$email' AND id!='$id'");
        if(mysqli_num_rows($check) > 0) {
            $_SESSION['msg'] = "Email already exists for another admin!";
        } else {
            // Check if password was updated
            if(!empty($_POST['password'])) {
                if($_POST['password'] != $_POST['confirmpassword']) {
                    $_SESSION['msg'] = "Password and Confirm Password do not match!";
                    echo "<script>window.location.href='admin_users.php'</script>";
                    exit();
                }
                $password = md5($_POST['password']);
                $sql = mysqli_query($con, "UPDATE admin SET first_name='$first_name', last_name='$last_name', phone_number='$phone_number', email='$email', password='$password', status='$status' WHERE id='$id'");
            } else {
                $sql = mysqli_query($con, "UPDATE admin SET first_name='$first_name', last_name='$last_name', phone_number='$phone_number', email='$email', status='$status' WHERE id='$id'");
            }
            $_SESSION['msg'] = "Admin updated successfully!";
            echo "<script>window.location.href='admin_users.php'</script>";
            exit();
        }

    }

    // Handle Delete Admin
    if(isset($_GET['del'])) {
        mysqli_query($con, "DELETE FROM admin WHERE id = '".$_GET['id']."'");
        $_SESSION['delmsg'] = "Admin deleted successfully!";
         echo "<script>window.location.href='admin_users.php'</script>";
        exit();
    }
}
?>

<script type="text/javascript">
function validatePassword() {
    var password = document.getElementById("password").value;
    var confirmpassword = document.getElementById("confirmpassword").value;
    
    if(password != confirmpassword) {
        alert("Password and Confirm Password do not match!");
        return false;
    }
    return true;
}

function validateEditPassword() {
    var password = document.getElementById("edit_password").value;
    var confirmpassword = document.getElementById("edit_confirmpassword").value;
    
    if(password != confirmpassword) {
        alert("Password and Confirm Password do not match!");
        return false;
    }
    return true;
}

function userAvailability() {
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "check_availibility.php",
        data:'email='+$("#email").val(),
        type: "POST",
        success:function(data){
            $("#user-availability-status1").html(data);
            $("#loaderIcon").hide();
        },
        error:function (){}
    });
}

function userAvailability2() {
    $("#loaderIcon").show();
    jQuery.ajax({
        url: "mobile_avalibility.php",
        data:'phone_number='+$("#phone_number").val(),
        type: "POST",
        success:function(data){
            $("#user-availability-status2").html(data);
            $("#loaderIcon").hide();
        },
        error:function (){}
    });
}
</script>

<!-- Sidebar menu-->
<!--App-Content-->
<div class="app-content my-3 my-md-5">
    <div class="side-app">
        <!-- Page-Header-->
        <div class="page-header">
            <h4 class="page-title">Admin Users</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Admin Users</li>
            </ol>
        </div>
        <!--/Page-Header-->

        <div class="row">
            <div class="col-md-12 col-lg-12">
                <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg'])) { ?>
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <?php echo htmlentities($_SESSION['msg']); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php $_SESSION['msg'] = ""; ?>
                <?php } ?>

                <?php if(isset($_SESSION['delmsg']) && !empty($_SESSION['delmsg'])) { ?>
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <?php echo htmlentities($_SESSION['delmsg']); ?>
                        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <?php $_SESSION['delmsg'] = ""; ?>
                <?php } ?>
                
                <div class="card">
                    <div class="btn-list" style="padding: 10px">
                        <button type="button" style="float:right" class="btn btn-dark" data-toggle="modal" data-target="#addAdminModal">
                            <i class="fe fe-plus mr-2"></i>Add Admin
                        </button>
                    </div>
                    
                    <div class="card-header">
                        <div class="card-title">Admin Users</div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">First Name</th>
                                        <th class="wd-15p">Last Name</th>
                                        <th class="wd-20p">Phone Number</th>
                                        <th class="wd-15p">E-mail</th>
                                        <th class="wd-10p">Status</th>
                                        <th class="wd-25p">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query = mysqli_query($con, "SELECT * FROM admin");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>   
                                    <tr>
                                        <td><?php echo htmlentities($row['first_name']); ?></td>
                                        <td><?php echo htmlentities($row['last_name']); ?></td>
                                        <td><?php echo htmlentities($row['phone_number']); ?></td>
                                        <td><?php echo htmlentities($row['email']); ?></td>
                                        <td><?php echo htmlentities($row['status']); ?></td>
                                        <td>
                                            <div class="btn-list" style="display: flex; gap: 5px;">
                                                <button type="button" class="btn btn-icon btn-primary btn-success view-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-first_name="<?php echo htmlspecialchars($row['first_name']); ?>"
                                                    data-last_name="<?php echo htmlspecialchars($row['last_name']); ?>"
                                                    data-phone="<?php echo $row['phone_number']; ?>"
                                                    data-email="<?php echo $row['email']; ?>"
                                                    data-status="<?php echo $row['status']; ?>">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-icon btn-primary btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-first_name="<?php echo htmlspecialchars($row['first_name']); ?>"
                                                    data-last_name="<?php echo htmlspecialchars($row['last_name']); ?>"
                                                    data-phone="<?php echo $row['phone_number']; ?>"
                                                    data-email="<?php echo $row['email']; ?>"
                                                    data-status="<?php echo $row['status']; ?>">
                                                    <i class="fe fe-edit"></i>
                                                </button>

                                                <a href="admin_users.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')" class="btn btn-icon btn-primary btn-danger">
                                                    <i class="fe fe-trash"></i>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    <?php } ?>  
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Admin Modal -->
<div class="modal fade" id="addAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" name="register" onsubmit="return validatePassword()">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">First Name:</label>
                            <input type="text" class="form-control" name="first_name" placeholder="First Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Last Name:</label>
                            <input type="text" class="form-control" name="last_name" placeholder="Last Name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Phone Number:</label>
                            <input type="text" class="form-control" id="phone_number" onBlur="userAvailability2()" name="phone_number" placeholder="Phone Number" minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            <span id="user-availability-status2" style="font-size:12px;color:red;"></span>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Email:</label>
                            <input type="email" class="form-control" id="email" onBlur="userAvailability()" name="email" placeholder="Email" required>
                            <span id="user-availability-status1" style="font-size:12px;color:red;"></span>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Password:</label>
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" minlength="6" maxlength="6" pattern="\d{6}" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Confirm Password:</label>
                            <input type="password" class="form-control" id="confirmpassword" name="confirmpassword" placeholder="Confirm Password" minlength="6" maxlength="6" pattern="\d{6}" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Status:</label>
                        <select class="form-control" name="status" required>
                            <option value="Active">Active</option>
                            <option value="Deactive">Deactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="reset" class="btn btn-secondary">Reset</button>
                    <button type="submit" name="submit" class="btn btn-primary">Create</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit Admin Modal -->
<div class="modal fade" id="editAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Admin</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" onsubmit="return validateEditPassword()">
                <input type="hidden" name="update" value="1">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">First Name:</label>
                            <input type="text" class="form-control" name="first_name" id="edit_first_name" placeholder="First Name" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Last Name:</label>
                            <input type="text" class="form-control" name="last_name" id="edit_last_name" placeholder="Last Name" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Phone Number:</label>
                        <input type="text" class="form-control" name="phone_number" id="edit_phone" placeholder="Phone Number" minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Email:</label>
                        <input type="email" class="form-control" name="email" id="edit_email" placeholder="Email" required>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">New Password:</label>
                            <input type="password" class="form-control" id="edit_password" name="password" placeholder="Leave blank to keep current" minlength="6" maxlength="6" pattern="\d{6}">
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Confirm Password:</label>
                            <input type="password" class="form-control" id="edit_confirmpassword" name="confirmpassword" placeholder="Confirm Password" minlength="6" maxlength="6" pattern="\d{6}">
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Status:</label>
                        <select class="form-control" name="status" id="edit_status" required>
                            <option value="Active">Active</option>
                            <option value="Deactive">Deactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View Admin Modal -->
<div class="modal fade" id="viewAdminModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Admin Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>First Name:</strong>
                        <div id="view_first_name"></div>
                    </div>
                    <div class="col-md-6">
                        <strong>Last Name:</strong>
                        <div id="view_last_name"></div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Phone Number:</strong>
                        <div id="view_phone"></div>
                    </div>
                    <div class="col-md-6">
                        <strong>Email:</strong>
                        <div id="view_email"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <div id="view_status"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!--Footer-->
<?php include'footer.php';?>
<!--/Footer-->

<!-- Back to top -->
<a href="#top" id="back-to-top"><i class="fa fa-rocket"></i></a>

<!-- JQuery js-->
<script src="../assets/js/vendors/jquery-3.2.1.min.js"></script>

<!-- Bootstrap js -->
<script src="../assets/plugins/bootstrap-4.3.1-dist/js/popper.min.js"></script>
<script src="../assets/plugins/bootstrap-4.3.1-dist/js/bootstrap.min.js"></script>

<!--JQuery Sparkline Js-->
<script src="../assets/js/vendors/jquery.sparkline.min.js"></script>

<!-- Circle Progress Js-->
<script src="../assets/js/vendors/circle-progress.min.js"></script>

<!-- Star Rating Js-->
<script src="../assets/plugins/rating/jquery.rating-stars.js"></script>

<!-- Fullside-menu Js-->
<script src="../assets/plugins/toggle-sidebar/sidemenu.js"></script>

<!-- Data tables -->
<script src="../assets/plugins/datatable/jquery.dataTables.min.js"></script>
<script src="../assets/plugins/datatable/dataTables.bootstrap4.min.js"></script>
<script src="../assets/js/datatable.js"></script>

<!-- Select2 js -->
<script src="../assets/plugins/select2/select2.full.min.js"></script>

<!-- Custom scroll bar Js-->
<script src="../assets/plugins/scroll-bar/jquery.mCustomScrollbar.concat.min.js"></script>

<!--Counters -->
<script src="../assets/plugins/counters/counterup.min.js"></script>
<script src="../assets/plugins/counters/waypoints.min.js"></script>

<!-- Custom Js-->
<script src="../assets/js/admin-custom.js"></script>

<script>
$(document).ready(function() {
    // Handle view button click
    $('.view-btn').click(function() {
        var first_name = $(this).data('first_name');
        var last_name = $(this).data('last_name');
        var phone = $(this).data('phone');
        var email = $(this).data('email');
        var status = $(this).data('status');
        
        // Populate the view modal
        $('#view_first_name').text(first_name);
        $('#view_last_name').text(last_name);
        $('#view_phone').text(phone);
        $('#view_email').text(email);
        $('#view_status').text(status);
        
        // Show the modal
        $('#viewAdminModal').modal('show');
    });
    
    // Handle edit button click
    $('.edit-btn').click(function() {
        var id = $(this).data('id');
        var first_name = $(this).data('first_name');
        var last_name = $(this).data('last_name');
        var phone = $(this).data('phone');
        var email = $(this).data('email');
        var status = $(this).data('status');
        
        // Set the form action URL with the admin ID
        $('#editAdminModal form').attr('action', 'admin_users.php?id=' + id);
        
        // Populate the form fields
        $('#edit_first_name').val(first_name);
        $('#edit_last_name').val(last_name);
        $('#edit_phone').val(phone);
        $('#edit_email').val(email);
        $('#edit_status').val(status);
        
        // Show the modal
        $('#editAdminModal').modal('show');
    });
    
    // Clear form when add modal is closed
    $('#addAdminModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
        $('#user-availability-status1').text('');
        $('#user-availability-status2').text('');
    });
    
    // Clear form when edit modal is closed
    $('#editAdminModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });
});
</script>
</body>
</html>