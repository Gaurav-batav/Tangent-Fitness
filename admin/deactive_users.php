<?php include 'header.php'; ?>
<?php include 'sidebar.php'; ?>
<?php
if(strlen($_SESSION['vishal'])==0) { 
    header('location:index.php');
} else {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    // Handle Add User
    if(isset($_POST['add_user'])) {
        $name = $_POST['name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $password = md5($_POST['password']);
        $status = $_POST['status'];
        
        // Check if email already exists
        $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email'");
        if(mysqli_num_rows($check) > 0) {
            $_SESSION['msg'] = "Email already exists!";
        } else {
            $id = mt_rand(100000, 999999);
            $sql = mysqli_query($con, "INSERT INTO users(id, name, contactno, email, password, status, regDate) VALUES('$id', '$name', '$phone_number', '$email', '$password', '$status', '$currentTime')");
            $_SESSION['msg'] = "User added successfully!";
        }
         echo "<script>window.location.href='deactive_users.php'</script>";
        exit();
    }

    // Handle Update User
    if(isset($_POST['update_user'])) {
        $id = intval($_GET['id']);
        $name = $_POST['name'];
        $phone_number = $_POST['phone_number'];
        $email = $_POST['email'];
        $status = $_POST['status'];
        
        // Check if email belongs to another user
        $check = mysqli_query($con, "SELECT id FROM users WHERE email='$email' AND id!='$id'");
        if(mysqli_num_rows($check) > 0) {
            $_SESSION['msg'] = "Email already exists for another user!";
        } else {
            $sql = mysqli_query($con, "UPDATE users SET name='$name', contactno='$phone_number', email='$email', status='$status' WHERE id='$id'");
            $_SESSION['msg'] = "User updated successfully!";
        }
         echo "<script>window.location.href='deactive_users.php'</script>";
        exit();
    }

    // Handle Delete User
    if(isset($_GET['del'])) {
        mysqli_query($con, "DELETE FROM users WHERE id = '".$_GET['id']."'");
        $_SESSION['delmsg'] = "User deleted successfully!";
        echo "<script>window.location.href='active_users.php'</script>";
        exit();
    }
}
?>

<!-- Sidebar menu-->
<!--App-Content-->
<div class="app-content my-3 my-md-5">
    <div class="side-app">
        <!-- Page-Header-->
        <div class="page-header">
            <h4 class="page-title">Dective Users</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Deactive Users</li>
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
                        <button type="button" style="float:right" class="btn btn-dark" data-toggle="modal" data-target="#addUserModal">
                            <i class="fe fe-plus mr-2"></i>Add User
                        </button>
                    </div>
                    
                    <div class="card-header">
                        <div class="card-title">Deactive Users</div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Name</th>
                                        <th class="wd-20p">Phone Number</th>
                                        <th class="wd-15p">E-mail</th>
                                        <th class="wd-10p">Status</th>
                                        <th class="wd-25p">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    $query = mysqli_query($con, "SELECT * FROM users WHERE status='deactive'");
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>   
                                    <tr>
                                        <td><?php echo htmlentities($row['name']); ?></td>
                                        <td><?php echo htmlentities($row['contactno']); ?></td>
                                        <td><?php echo htmlentities($row['email']); ?></td>
                                        <td><?php echo htmlentities($row['status']); ?></td>
                                        <td>
                                            <div class="btn-list" style="display: flex; gap: 5px;">
                                                <button type="button" class="btn btn-icon btn-primary btn-success view-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                    data-phone="<?php echo $row['contactno']; ?>"
                                                    data-email="<?php echo $row['email']; ?>"
                                                    data-status="<?php echo $row['status']; ?>"
                                                    data-regdate="<?php echo $row['regDate']; ?>">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-icon btn-primary btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-name="<?php echo htmlspecialchars($row['name']); ?>"
                                                    data-phone="<?php echo $row['contactno']; ?>"
                                                    data-email="<?php echo $row['email']; ?>"
                                                    data-status="<?php echo $row['status']; ?>">
                                                    <i class="fe fe-edit"></i>
                                                </button>
                                            
                                                <a href="deactive_users.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')" class="btn btn-icon btn-primary btn-danger">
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

<!-- Add User Modal -->
<div class="modal fade" id="addUserModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Add New User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="addUserForm">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Full Name:</label>
                        <input type="text" class="form-control" name="name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Phone Number:</label>
                        <input type="text" class="form-control" name="phone_number" placeholder="Phone Number" minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required >
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Email:</label>
                        <input type="email" class="form-control" name="email" placeholder="Email" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Password:</label>
                        <input type="password" class="form-control" name="password" placeholder="Password" required>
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
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="add_user" class="btn btn-primary">Add User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" id="editUserForm">
                <input type="hidden" name="update_user" value="1">
                <div class="modal-body">
                    <div class="form-group">
                        <label class="form-control-label">Full Name:</label>
                        <input type="text" class="form-control" name="name" id="edit_name" placeholder="Full Name" required>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Phone Number:</label>
                        <input type="text" class="form-control" name="phone_number" id="edit_phone" placeholder="Phone Number" minlength="10" maxlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required >
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Email:</label>
                        <input type="email" class="form-control" name="email" id="edit_email" placeholder="Email" required>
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
                    <button type="submit" class="btn btn-primary">Update User</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- View User Modal -->
<div class="modal fade" id="viewUserModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">User Details</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Name:</strong>
                        <div id="view_name"></div>
                    </div>
                    <div class="col-md-6">
                        <strong>Phone Number:</strong>
                        <div id="view_phone"></div>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong>Email:</strong>
                        <div id="view_email"></div>
                    </div>
                    <div class="col-md-6">
                        <strong>Status:</strong>
                        <div id="view_status"></div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-12">
                        <strong>Registration Date:</strong>
                        <div id="view_regdate"></div>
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
        var name = $(this).data('name');
        var phone = $(this).data('phone');
        var email = $(this).data('email');
        var status = $(this).data('status');
        var regdate = $(this).data('regdate');
        
        // Populate the view modal
        $('#view_name').text(name);
        $('#view_phone').text(phone);
        $('#view_email').text(email);
        $('#view_status').text(status);
        $('#view_regdate').text(regdate);
        
        // Show the modal
        $('#viewUserModal').modal('show');
    });
    
    // Handle edit button click
    $('.edit-btn').click(function() {
        var id = $(this).data('id');
        var name = $(this).data('name');
        var phone = $(this).data('phone');
        var email = $(this).data('email');
        var status = $(this).data('status');
        
        // Set the form action URL with the user ID
        $('#editUserForm').attr('action', 'deactive_users.php?id=' + id);
        
        // Populate the form fields
        $('#edit_name').val(name);
        $('#edit_phone').val(phone);
        $('#edit_email').val(email);
        $('#edit_status').val(status);
        
        // Show the modal
        $('#editUserModal').modal('show');
    });
    
    // Clear form when add modal is closed
    $('#addUserModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });
    
    // Clear form when edit modal is closed
    $('#editUserModal').on('hidden.bs.modal', function () {
        $(this).find('form')[0].reset();
    });
});
</script>
</body>
</html>