<?php
session_start();
error_reporting(0);
include('include/config.php');
$cid=intval($_GET['cid']);
// COde for Wishlist
if(isset($_GET['id']) && $_GET['action']=="wishlist" ){
	if(strlen($_SESSION['login'])==0)
    {   
header('location:login.php');
}
else
{
mysqli_query($con,"insert into wishlist(userId,book_id,status) values('".$_SESSION['id']."','".$_GET['pid'].",'unpaid')");
echo "<script>alert('Product Purchase Successfully');</script>";
header('location:index.php');

}
}
?>
<?php include("header.php")?>
<!--Section-->
<section class="sptb mt-8">
	<div class="container">
		<div class="row">
			<div class="col-xl-8 col-lg-8 col-md-12">

				<!--Classified Description-->
				<div class="card overflow-hidden">
						<?php
				$id=intval($_GET['id']);
$ret=mysqli_query($con,"select * from books where id='$id'");
$num=mysqli_num_rows($ret);
if($num>0)
{
while ($row=mysqli_fetch_array($ret)) 
{?>	
		<iframe src="admin/books/<?php echo htmlentities($row['file']);?>#toolbar=0&navpanes=0&scrollbar=0" style="width:100%;height:1000px"></iframe>
                       <div class="card-body">

			
<?php } } ?>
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
													<?php $query=mysqli_query($con,"select books.id,cources.cource_name,books.book_name,books.book_cover,books.file,books.price,books.discounted_price,books.description,books.status,books.create_date from books join cources on cources.id=books.cource_id where books.status='active' limit 10");
$cnt=1;
while($row=mysqli_fetch_array($query))
{
?> 
										<tr>
											<td><img src="admin/books/<?php echo htmlentities($row['book_cover']);?>" style="height:80px" alt="img" class="w-9"/></td>
											<td class="pl-4"><h6 class="about"><?php echo mb_strimwidth($row['book_name'], 0, 25, "..."); ?> </h6><a href="book_details.php?id=<?php echo $row['id']?>" class="btn-link">Read More</a><span class="float-right font-weight-bold text-dark2"><i class="fa fa-rupee"></i> <?php echo htmlentities($row['discounted_price']);?></span></td>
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