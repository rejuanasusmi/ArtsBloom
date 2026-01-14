<?php
include '../PHP/dbConnection.php';
session_start();
if (!isset($_SESSION['c_id'])) {
	header('Location:../dash2.php');
	 exit();
 }
 $f_id=$_SESSION['c_id'];
?>


<!DOCTYPE html>
<html lang="zxx">
<head>
		<meta charset="utf-8" />
		<meta name="author" content="Themezhub" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
        <title>ArtsBloom</title>
		 
        <!-- Custom CSS -->
        <link href="./css/plugins/animation.css" rel="stylesheet">
        <link href="./css/plugins/bootstrap.min.css" rel="stylesheet">
        <link href="./css/plugins/flaticon.css" rel="stylesheet">
        <link href="./css/plugins/font-awesome.css" rel="stylesheet">
        <link href="./css/plugins/iconfont.css" rel="stylesheet">
        <link href="./css/plugins/ion.rangeSlider.min.css" rel="stylesheet">
        <link href="./css/plugins/light-box.css" rel="stylesheet">
        <link href="./css/plugins/line-icons.css" rel="stylesheet">
        <link href="./css/plugins/slick-theme.css" rel="stylesheet">
        <link href="./css/plugins/slick.css" rel="stylesheet">
        <link href="./css/plugins/snackbar.min.css" rel="stylesheet">
        <link href="./css/plugins/themify.css" rel="stylesheet">
        <link href="./css/styles.css" rel="stylesheet">
		<!-- <link href="../assets/frontend/css/styles_seller.css" rel="stylesheet"> -->
	    <link href="bootstrap-4.5.3-dist/css/bootstrap.min.css" rel="stylesheet" type="text/css"> 
    </head>
	
    <body>
	
		 
			
			<!-- ======================= profile======================== -->
			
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
								      <h4>CUSTOMER ID-01</h4>
									  <ul style="padding: 0;justify-content: center;">
									  <center>
										<li><a href="customerorder.php">Home</a></li>
										<li><a href="home.php?logout=<?php echo $user_id;?>" class="delete-btn">logout</a></li>
                                      </center>
									  </ul>
							       </div>
								   <br><br>
								</div>
							</div>
						</div>
						<div class="col-lg-8">
							<?php
                              $select_products = mysqli_query($conn, "SELECT name,phone_number,email,address FROM customer where customer_id=$f_id ") or die('query failed');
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
									  <?php echo $fetch_products['name']; ?>
										  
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
										  <h6>Address</h6>
									  </div>
									  <div class="col-lg-8">
									  <?php echo $fetch_products['address']; ?>

										  
									  </div>
								  </div>
								  <div class="text-right mt-3">
											<button type="button" class="btn btn-primary"><a href="editcustomerprofile.php">Edit Profile
                                            <?php 
												$_SESSION['lala_id'] = $f_id;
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

						
				
					</div>
				</div>
			</div>

			
			
		<!-- ============================================================== -->
		<!-- End Wrapper -->
	
	</body>

</html>