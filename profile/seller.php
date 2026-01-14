<?php
include '../PHP/dbConnection.php';
session_start();
if (!isset($_SESSION['s_id'])) {
	header('Location:../dash.php');
	 exit();
 }
 $e_id=$_SESSION['s_id'];

?>


<!DOCTYPE html>
<html lang="zxx">
<head>
		<meta charset="utf-8" />
		<meta name="author" content="Themezhub" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
        <title>ArtsBloom</title>
		 
	    <link href="bootstrap-4.5.3-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"> 
    </head>
	
    <body>
		<section class="header">
		<?php 
                include './../PHP/header.php';
                //include 'PHP/common_funtion.php';
        ?>
		</section>
	     <section class="pro-profile">
		 <div class="container">
				<div class="main mt-3 mb-3">
					<div class="row">
						<div class="col-lg-4">
							<div class="card">
								<div class="card-header" style="justify-content: center;display: flex;">
									<img src="profile pic.jpg" class="rounded-circle" width="150">
								</div>
								<div class="card-body" style="justify-content: center;display: flex;">
									<div class="mt-3">
								      <h3>Seller ID-01</h3>
									  <ul style="padding: 0;justify-content: center;">
										<li><a href="#">Home</a></li>
										<li><a href="./../UploadProduct/uploadProduct.php">Products
										     <?php 
												$_SESSION['sell_id'] = $e_id;
											  ?>
										</a></li>
										<li><a href="./../Sellercalculate/sellerCalculate.php">calculation </a></li>
										<li><a href="home.php?logout=<?php echo $user_id;?>" class="delete-btn">logout</a></li>
									  </ul>
							       </div>
								</div>
							</div>
						</div>
						<div class="col-lg-8">
							<?php
                              $select_products = mysqli_query($conn, "SELECT seller_name,shop_name,phone_number,email,no_of_product_sell,address FROM seller where seller_id=$e_id") or die('query failed');
                             if (mysqli_num_rows($select_products) > 0) {
                             while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                             ?>
							
							  <div class="card">
							  <div class="card-header">
								  <h3 class="m-3 pt-3">About</h3>
							  </div>
							  <div class="card-body">
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>Name</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['seller_name']; ?>
										  
									  </div>
								  </div>
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>Email</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['email']; ?>
									  </div>
								  </div>
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>Phone</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['phone_number']; ?>
									  </div>
								  </div>
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>Shop Name</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['shop_name']; ?>
									  </div>
								  </div>
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>No. of sale</h6>
									  </div>
									  <div class="col-lg-8">
										  <?php echo $fetch_products['no_of_product_sell']; ?>
									  </div>
								  </div>
								  <div class="row">
									  <div class="col-lg-4">
										  <h6>Address</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['address']; ?>

										  
									  </div>
								  </div>
								  <div class="text-right mt-3">
											<button type="button" class="btn btn-primary"><a href="editprofile.php">Edit Profile
											<?php 
												$_SESSION['sell_id'] = $e_id;
												?>
											</a></button>
		 
								  </div>
							  </div>
						  </div>
						  <?php
						  
							 }
							}
							?>
							
						</div>						
						<!-- <div class="col-lg-4">
							<div class="card">
								<div class="card-header"><h3 class="m-3">Verifications</h3></div>
						        <div class="card-body">
                                    <div class="row">
									<ul style="padding: 0;">
										<li><a href="#"><i class='bx bxs-envelope'></i>Email</a></li>
										<li><a href="#">Phone</a></li>
									  </ul>
								    </div>
						        </div>
							</div>
							
						</div> -->
					</div>
				</div>
			</div>
		 </section>
		 
	</body>
</html>