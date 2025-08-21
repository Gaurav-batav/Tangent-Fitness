<?php include 'header.php'; ?>
<link href="../assets/plugins/fileuploads/css/dropify.css" rel="stylesheet" type="text/css" />
<link href="../assets/plugins/gallery/gallery.css" rel="stylesheet">
<?php include 'sidebar.php'; ?>
<?php
if(strlen($_SESSION['vishal'])==0) { 
    header('location:login.php');
} else {
    date_default_timezone_set('Asia/Kolkata');
    $currentTime = date('d-m-Y h:i:s A', time());

    // Handle Add Book
    if(isset($_POST['submit'])) {
        $cource_id = $_POST['cource_id'];
        $book_name = $_POST['book_name'];
        $book_cover = $_FILES["book_cover"]["name"];
        $file = $_FILES["file"]["name"];
        $price = $_POST['price'];
        $discounted_price = $_POST['discounted_price'];
        $book_duration = $_POST['book_duration'];
        $description = $_POST['description'];
        $status = $_POST['status'];

        $query = mysqli_query($con,"select max(id) as id from books");
        $result = mysqli_fetch_array($query);
        $productid = $result['id']+1;
        $dir = "books/";
        
        if(!is_dir($dir)) {
            mkdir("books/");
        }

        move_uploaded_file($_FILES["book_cover"]["tmp_name"],"books/".$_FILES["book_cover"]["name"]);
        move_uploaded_file($_FILES["file"]["tmp_name"],"books/".$_FILES["file"]["name"]);
        
        $id = mt_rand(100000,999999);
        $sql = mysqli_query($con,"insert into books(id,cource_id,book_name,book_cover,file,price,discounted_price,book_duration,description,status) values('$id','$cource_id','$book_name','$book_cover','$file','$price','$discounted_price','$book_duration','$description','$status')");
        $_SESSION['msg'] = "Book Created Successfully !!";
        echo "<script>window.location.href='deactice_book.php'</script>";
        exit();
    }

    // Handle Delete Book
    if(isset($_GET['del'])) {
        mysqli_query($con,"delete from books where id = '".$_GET['id']."'");
        $_SESSION['delmsg'] = "Book Deleted Successfully !!";
        echo "<script>window.location.href='deactice_book.php'</script>";
        exit();
    }

    // Handle Update Book
    if(isset($_POST['update'])) {
        $id = $_POST['book_id'];
        $cource_id = $_POST['cource_id'];
        $book_name = $_POST['book_name'];
        $price = $_POST['price'];
        $discounted_price = $_POST['discounted_price'];
        $book_duration = $_POST['book_duration'];
        $description = $_POST['description'];
        $status = $_POST['status'];
        
        // Handle book cover upload
        if($_FILES['book_cover']['name'] != '') {
            // Delete old file if exists
            $old_cover = $_POST['old_book_cover'];
            if(file_exists("books/".$old_cover) && $old_cover != 'avatar.png') {
                unlink("books/".$old_cover);
            }
            
            // Upload new file
            $file_name = rand().'_'.$_FILES['book_cover']['name'];
            move_uploaded_file($_FILES['book_cover']['tmp_name'],"books/".$file_name);
            $book_cover = $file_name;
        } else {
            $book_cover = $_POST['old_book_cover'];
        }
        
        // Handle book file upload
        if($_FILES['file']['name'] != '') {
            // Delete old file if exists
            $old_file = $_POST['old_file'];
            if(file_exists("books/".$old_file)) {
                unlink("books/".$old_file);
            }
            
            // Upload new file
            $file_name = rand().'_'.$_FILES['file']['name'];
            move_uploaded_file($_FILES['file']['tmp_name'],"books/".$file_name);
            $file = $file_name;
        } else {
            $file = $_POST['old_file'];
        }
        
        $sql = mysqli_query($con,"update books set cource_id='$cource_id', book_name='$book_name', book_cover='$book_cover', file='$file', price='$price', discounted_price='$discounted_price', book_duration='$book_duration', description='$description', status='$status' where id='$id'");
        $_SESSION['msg'] = "Book Updated Successfully !!";
        echo "<script>window.location.href='deactive_book.php'</script>";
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
            <h4 class="page-title">Dective Books</h4>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="index.php">Dashboard</a></li>
                <li class="breadcrumb-item active" aria-current="page">Dective Books</li>
            </ol>
        </div>
        <!--/Page-Header-->

        <div class="row">
            <div class="col-md-12 col-lg-12">
                <?php if(isset($_SESSION['msg']) && !empty($_SESSION['msg'])) { ?>
                    <div class="alert alert-warning" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button> <strong>Well done!</strong> 
                        <?php echo htmlentities($_SESSION['msg']);?><?php $_SESSION['msg'] = ""; ?>
                    </div>
                <?php } ?>

                <?php if(isset($_SESSION['delmsg']) && !empty($_SESSION['delmsg'])) { ?>
                    <div class="alert alert-danger" role="alert"><button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button><strong>Oh snap!</strong> <?php echo htmlentities($_SESSION['delmsg']);?><?php $_SESSION['delmsg'] = ""; ?></div>
                <?php } ?>
                
                <div class="card">
                    <div class="btn-list" style="padding: 10px">
                        <button type="button" style="float:right;" class="btn btn-dark" data-toggle="modal" data-target="#exampleModal4">
                            <i class="fe fe-plus mr-2"></i>Add Book
                        </button>
                    </div>
                    
                    <div class="card-header">
                        <div class="card-title">Dective Books</div>
                    </div>
                    
                    <div class="card-body">
                        <div class="table-responsive">
                            <table id="example" class="table table-striped table-bordered">
                                <thead>
                                    <tr>
                                        <th class="wd-15p">Book Id</th>
                                        <th class="wd-15p">Course name</th>
                                        <th class="wd-20p">Book Name</th>
                                        <th class="wd-15p">Book Cover</th>
                                        <th class="wd-10p">Status</th>
                                        <th class="wd-25p">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php 
                                    // Update the query to include book_duration
                                    $query = mysqli_query($con,"select books.id, books.cource_id, cources.cource_name, books.book_name, books.book_cover, books.file, books.price, books.discounted_price, books.book_duration, books.description, books.status, books.create_date from books join cources on cources.id=books.cource_id where books.status='deactive'");
                                    $cnt = 1;
                                    while($row = mysqli_fetch_array($query)) {
                                    ?>   
                                    <tr>
                                        <td><?php echo htmlentities($row['id']); ?></td>
                                        <td><?php echo htmlentities($row['cource_name']); ?></td>
                                        <td><?php echo mb_strimwidth($row['book_name'], 0, 35, "..."); ?></td>
                                        <td>
                                            <ul id="lightgallery" class="list-unstyled">
                                                <li class="col-xs-6 col-sm-6 col-md-6" data-responsive="books/<?php echo htmlentities($row['book_cover']); ?>" data-src="books/<?php echo htmlentities($row['book_cover']); ?>" data-sub-html="<h4><?php echo htmlentities($row['book_name']); ?></h4>">
                                                    <img class="img-responsive" src="books/<?php echo htmlentities($row['book_cover']); ?>" alt="Thumb-1" style="width: 80px;height: 50px">
                                                </li>
                                            </ul>
                                        </td>
                                        <td><?php echo htmlentities($row['status']); ?></td>
                                        <td>
                                            <div class="btn-list">
                                                <button type="button" class="btn btn-icon btn-primary btn-success" data-toggle="modal" data-target="#largeModal<?php echo $row['id'] ?>">
                                                    <i class="fe fe-eye"></i>
                                                </button>
                                                
                                                <button type="button" class="btn btn-icon btn-primary btn-warning edit-btn" 
                                                    data-id="<?php echo $row['id']; ?>"
                                                    data-cource-id="<?php echo $row['cource_id']; ?>"
                                                    data-book-name="<?php echo htmlspecialchars($row['book_name']); ?>"
                                                    data-price="<?php echo $row['price']; ?>"
                                                    data-discounted-price="<?php echo $row['discounted_price']; ?>"
                                                    data-book-duration="<?php echo $row['book_duration']; ?>"
                                                    data-description="<?php echo htmlspecialchars($row['description']); ?>"
                                                    data-book-cover="<?php echo $row['book_cover']; ?>"
                                                    data-file="<?php echo $row['file']; ?>"
                                                    data-status="<?php echo $row['status']; ?>">
                                                    <i class="fe fe-edit"></i>
                                                </button>
                                
                                                <a href="deactice_book.php?id=<?php echo $row['id']?>&del=delete" onClick="return confirm('Are you sure you want to delete?')">
                                                    <button type="button" class="btn btn-icon btn-primary btn-danger">
                                                        <i class="fe fe-trash"></i>
                                                    </button>
                                                </a>
                                            </div>
                                        </td>
                                    </tr>
                                    
                                    <!-- View Modal -->
                                    <div id="largeModal<?php echo $row['id']?>" class="modal fade">
                                        <div class="modal-dialog modal-lg" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header pd-x-20">
                                                    <h6 class="modal-title">View Book</h6>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                </div>
                                                <div class="modal-body pd-20">
                                                    <div class="row">
                                                        <div class="col-md-3">
                                                            <center>
                                                                <strong>Book Cover: </strong>
                                                                <br>
                                                                <img src="books/<?php echo htmlentities($row['book_cover']); ?>" alt="thumb1" style="height: 250px;width: 150px" class="thumbimg">
                                                            </center>
                                                            <br>
                                                            <p><strong>Price :</strong><?php echo htmlentities($row['price']); ?> Rs</p>
                                                            <p><strong>Discounted Price :</strong><?php echo htmlentities($row['discounted_price']); ?> Rs</p>
                                                        </div>
                                                        <div class="col-md-9">
                                                            <center><strong>Book File: </strong></center>
                                                            <iframe src="books/<?php echo htmlentities($row['file']); ?>#toolbar=0&navpanes=0&scrollbar=0" style="width:100%;height:300px"></iframe>
                                                        </div>
                                                    </div>

                                                    <br>
                                                    <h5 class="lh-3 mg-b-20"><a href="" class="font-weight-bold">Book Name :</a></h5>
                                                    <p class=""><?php echo htmlentities($row['book_name']); ?> </p>
                                                    <h5 class="lh-3 mg-b-20"><a href="" class="font-weight-bold">Duration :</a></h5>
                                                    <p class=""><?php echo htmlentities($row['book_duration']); ?> </p>
                                                    <h5 class="lh-3 mg-b-20"><a href="" class="font-weight-bold">Description :</a></h5>
                                                    <p class=""><?php echo htmlentities($row['description']); ?> </p>
                                                </div><!-- modal-body -->
                                                
                                                <div class="modal-footer">
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                </div>
                                            </div>
                                        </div><!-- modal-dialog -->
                                    </div><!-- modal -->
                                    <?php } ?>  
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- table-wrapper -->
                </div>
                <!-- section-wrapper -->
            </div>
        </div>
    </div>
</div>

<!-- Add Book Modal -->
<div class="modal fade" id="exampleModal4" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="example-Modal3">Add Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Course Name:</label>
                            <select class="form-control" name="cource_id" required>
                                <option value="">Choose Course</option>
                                <?php 
                                $query = mysqli_query($con,"select * from cources where status='active' order by id desc"); 
                                while($row = mysqli_fetch_array($query)) {
                                ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['cource_name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Book Name:</label>
                            <input type="text" class="form-control" name="book_name" placeholder="Book Name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Book Cover:</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="book_cover" id="imgInp" accept=".jpg,.png,.jpeg" required>
                                <label class="custom-file-label">Choose file</label>
                            </div>
                            <br><br>
                            <center> 
                                <img id="blah" src="cource_cover/avatar.png" height="100px">
                            </center>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Book File:</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="file" id="imgInp2" accept=".pdf" required>
                                <label class="custom-file-label">Choose file</label>
                            </div>
                            <br><br>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Book Price:</label>
                            <input type="number" class="form-control" name="price" placeholder="Book Price" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Discounted Price:</label>
                            <input type="number" class="form-control" name="discounted_price" placeholder="Discounted Price" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label for="recipient-name" class="form-control-label">Book Duration:</label>
                            <input type="number" class="form-control" name="book_duration" placeholder="Book Duration" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="recipient-name" class="form-control-label">Description:</label>
                        <textarea class="form-control" name="description" placeholder="Description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label for="recipient-name" class="form-control-label">Status:</label>
                        <select class="form-control" name="status" required>
                            <option value="active">Active</option>
                            <option value="deactive">Deactive</option>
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

<!-- Edit Book Modal -->
<div class="modal fade" id="editBookModal" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Book</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <form method="post" enctype="multipart/form-data">
                <input type="hidden" name="book_id" id="edit_book_id">
                <input type="hidden" name="old_book_cover" id="edit_old_book_cover">
                <input type="hidden" name="old_file" id="edit_old_file">
                
                <div class="modal-body">
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Course Name:</label>
                            <select class="form-control" name="cource_id" id="edit_cource_id" required>
                                <option value="">Choose Course</option>
                                <?php 
                                $query = mysqli_query($con,"select * from cources where status='active' order by id desc"); 
                                while($row = mysqli_fetch_array($query)) {
                                ?>
                                <option value="<?php echo $row['id']; ?>"><?php echo $row['cource_name']; ?></option>
                                <?php } ?>
                            </select>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Book Name:</label>
                            <input type="text" class="form-control" name="book_name" id="edit_book_name" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Book Cover:</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="book_cover" id="edit_imgInp" accept=".jpg,.png,.jpeg">
                                <label class="custom-file-label" id="edit_book_cover_label">Choose file</label>
                            </div>
                            <br><br>
                            <center> 
                                <img id="edit_blah" src="" height="100px">
                            </center>
                        </div>
                        
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Book File:</label>
                            <div class="custom-file">
                                <input type="file" class="custom-file-input" name="file" id="edit_imgInp2" accept=".pdf">
                                <label class="custom-file-label" id="edit_file_label">Choose file</label>
                            </div>
                            <br><br>
                        </div>
                    </div>
                    <div class="row">
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Book Price:</label>
                            <input type="number" class="form-control" name="price" id="edit_price" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Discounted Price:</label>
                            <input type="number" class="form-control" name="discounted_price" id="edit_discounted_price" required>
                        </div>
                        <div class="form-group col-md-6">
                            <label class="form-control-label">Book Duration:</label>
                            <input type="number" class="form-control" name="book_duration" id="edit_book_duration" required>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Description:</label>
                        <textarea class="form-control" name="description" id="edit_description" required></textarea>
                    </div>
                    <div class="form-group">
                        <label class="form-control-label">Status:</label>
                        <select class="form-control" name="status" id="edit_status" required>
                            <option value="active">Active</option>
                            <option value="deactive">Deactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                    <button type="submit" name="update" class="btn btn-primary">Update</button>
                </div>
            </form>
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
<script src="../assets/plugins/fileuploads/js/dropify.js"></script>
<script src="../assets/js/select2.js"></script>
<script src="../assets/js/formelements.js"></script>
<script src="../assets/plugins/counters/counterup.min.js"></script>
<script src="../assets/plugins/counters/waypoints.min.js"></script>

<script src="../assets/plugins/gallery/picturefill.js"></script>
<script src="../assets/plugins/gallery/lightgallery.js"></script>
<script src="../assets/plugins/gallery/lg-pager.js"></script>
<script src="../assets/plugins/gallery/lg-autoplay.js"></script>
<script src="../assets/plugins/gallery/lg-fullscreen.js"></script>
<script src="../assets/plugins/gallery/lg-zoom.js"></script>
<script src="../assets/plugins/gallery/lg-hash.js"></script>
<script src="../assets/plugins/gallery/lg-share.js"></script>
<script src="../assets/js/gallery.js"></script>

<script>
// Document ready function
$(document).ready(function() {
    // Image preview for add modal
    $("#imgInp").change(function() {
        readURL(this, "#blah");
        $(this).siblings(".custom-file-label").text($(this).val().split('\\').pop());
    });
    
    // Image preview for edit modal
    $("#edit_imgInp").change(function() {
        readURL(this, "#edit_blah");
        $(this).siblings(".custom-file-label").text($(this).val().split('\\').pop());
    });
    
    // File input label update for add modal
    $("#imgInp2").change(function() {
        $(this).siblings(".custom-file-label").text($(this).val().split('\\').pop());
    });
    
    // File input label update for edit modal
    $("#edit_imgInp2").change(function() {
        $(this).siblings(".custom-file-label").text($(this).val().split('\\').pop());
    });
    
    // Function to read URL for image preview
    function readURL(input, target) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            
            reader.onload = function(e) {
                $(target).attr('src', e.target.result);
            }
            
            reader.readAsDataURL(input.files[0]);
        }
    }
    
    // Handle edit button click
    $('.edit-btn').click(function() {
        var bookId = $(this).data('id');
        var courceId = $(this).data('cource-id');
        var bookName = $(this).data('book-name');
        var price = $(this).data('price');
        var discountedPrice = $(this).data('discounted-price');
        var bookDuration = $(this).data('book-duration');
        var description = $(this).data('description');
        var bookCover = $(this).data('book-cover');
        var file = $(this).data('file');
        var status = $(this).data('status');
        
        // Populate the edit form
        $('#edit_book_id').val(bookId);
        $('#edit_cource_id').val(courceId);
        $('#edit_book_name').val(bookName);
        $('#edit_price').val(price);
        $('#edit_discounted_price').val(discountedPrice);
        $('#edit_book_duration').val(bookDuration);
        $('#edit_description').val(description);
        $('#edit_status').val(status);
        $('#edit_old_book_cover').val(bookCover);
        $('#edit_old_file').val(file);
        
        // Set the image preview
        if(bookCover) {
            $('#edit_blah').attr('src', 'books/' + bookCover);
            $('#edit_book_cover_label').text(bookCover);
        } else {
            $('#edit_blah').attr('src', 'cource_cover/avatar.png');
            $('#edit_book_cover_label').text('Choose file');
        }
        
        // Set the file label
        if(file) {
            $('#edit_file_label').text(file);
        } else {
            $('#edit_file_label').text('Choose file');
        }
        
        // Show the modal
        $('#editBookModal').modal('show');
    });
    
    // Clear form data when add modal is closed
    $('#exampleModal4').on('hidden.bs.modal', function() {
        $(this).find('form')[0].reset();
        $('#blah').attr('src', 'cource_cover/avatar.png');
        $('.custom-file-label').text('Choose file');
    });
});
</script>
</body>
</html>