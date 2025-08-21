<?php
session_start();
error_reporting(0);
require_once("include/config.php");

// Validate and sanitize inputs
$name = mysqli_real_escape_string($con, $_POST['name'] ?? '');
$last_name = mysqli_real_escape_string($con, $_POST['last_name'] ?? '');
$contactno = mysqli_real_escape_string($con, $_POST['contactno'] ?? '');
$email = mysqli_real_escape_string($con, $_POST['email'] ?? '');
$Address = mysqli_real_escape_string($con, $_POST['Address'] ?? '');
$city = mysqli_real_escape_string($con, $_POST['city'] ?? '');
$postal_code = mysqli_real_escape_string($con, $_POST['postal_code'] ?? '');
$country = mysqli_real_escape_string($con, $_POST['country'] ?? '');

// Update query
$query = mysqli_query($con, "UPDATE users SET 
    name='$name',
    last_name='$last_name',
    contactno='$contactno',
    email='$email',
    Address='$Address',
    city='$city',
    postal_code='$postal_code',
    country='$country'
    WHERE id='".$_SESSION['id']."'");

if($query) {
    echo'<script type="text/javascript">';
    echo'alert("Information updated successfully");';
    echo'window.location.href="mydash.php";';
    echo'</script>';
} else {
    echo'<script type="text/javascript">';
    echo'alert("Error updating information. Please try again.");';
    echo'window.location.href="mydash.php";';
    echo'</script>';
}
?>