<?php
// expire_courses.php
include 'include/config.php';
mysqli_query($con, "UPDATE purchase_cource SET payment_status='expired' WHERE expire_date < CURDATE()");
?>