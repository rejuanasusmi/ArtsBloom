<?php
include './../PHP/dbConnection.php';
include './../PHP/common_funtion.php';
session_start();

if (!isset($_SESSION['p_id'])) {
    header('Location: singleProduct.php');
    exit();
 }
 
 $id = $_SESSION['p_id'];

    $sql="SELECT Product_id,image,Product_name,Price,Type,quantity,seller_id FROM product WHERE Product_id='$id'";
    $check=mysqli_query($conn,$sql);
    $result=mysqli_fetch_assoc($check);
    $img=$result['image'];
    $p_name=$result['Product_name'];
    $p_price=$result['Price'];
    $p_type=$result['Type'];
    $p_quantity=$result['quantity'];
    $sel_id=$result['seller_id'];

    $sql2="SELECT shop_name from seller where seller_id='$sel_id'";
    $check1=mysqli_query($conn,$sql2);
    $result1=mysqli_fetch_assoc($check1);
    $sh_name = $result1['shop_name'];
    
    if (isset($_POST['buy_now'])) {
        //$product_details = $_SESSION['product_id'];
        
        header('location:payment.php');
        session_start();
        $_SESSION['pro_id'] = $id;
    }
?>

<!DOCTYPE html>
<html lang="en">
	<head>
		<meta charset="UTF-8">
		<meta name="author" content="Maisha" />
		<meta name="viewport" content="width=device-width, initial-scale=1">
		
        <title>ArtsBloom</title>

		<!-- font awesome cdn -->
		<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

		<link rel="stylesheet" type="text/css" href="../assets/css/styles.css">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
		<link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
		<!-- bootstrap link -->
		<link href="../assets/bootstrap/bootstrap-css/css/bootstrap.min.css" rel="stylesheet">
	</head>
	<body>
		

<!-- buy now -->
<section class="middle">
				   
						<div class="container col-lg-6 mt-5 bg-light d-flex align-items-center justify-content-center">
                  
							
							<form class="border p-3 rounded" action="" enctype="multipart/form-data" method="POST">
								<div class="row">
                        <div class="row d-flex align-items-center justify-content-center">
                     <h3>Products</h3>
							</div class="form-outline">
							<!-- user_name -->
									<div class="form-group">
										<label for="product_name" class="form-label">Product Name</label>
										<div class="form-control"><?php echo $p_name; ?></div>
									</div>
								</div>
								
								<!-- price -->
								    <div class="form-group mt-3">
										<label for="product_price" class="form-label">Price</label>
										<div class="form-control"><?php echo $p_price; ?></div>
									</div>

								<!-- image -->
								    
                                    <div class="form-group mt-3">
                                    <label for="product_image" class="form-label">Image </label>
                                       <img height=300 width=500 class="form-control" src="../img/<?php echo $img; ?>">
                                    </div>
                                    <!-- </div> -->
								
								<!-- quantity -->
								    <div class="form-group mt-3">
										<label for="product_quantity" class="form-label">Quantity</label>
										<div class="form-control"><?php echo $p_quantity; ?></div>
									</div>
									
									

                                    <!-- shop name -->
                                    <div class="form-group">
										<label for="user_shopname" class="form-label">Shop Name *</label>
										<div class="form-control"><?php echo $sh_name; ?></div>
									</div>

									
									
								</div>
								<center>
								<div class="form-group">
									<button type="submit" name="buy_now" class="btn btn-md full-width bg-primary text-light fs-md ft-medium">Go To Payment</button>
                                    <div class="form-control"><?php echo $p_quantity; ?></div>
								</div>
                                </center>
								
							</form>
						</div>
						
					</div>
				</div>
			</section>

		
    <!-- jquery -->
	<!-- <script src="../assets/bootstrap/bootstrap-css/jquery/jquery-3.7.1.js" rel="stylesheet"></script> -->

	<!-- <script src="https://code.jquery.com/jquery-3.4.1.slim.min.js" integrity="sha384-J6qa4849blE2+poT4WnyKhv5vZF5SrPo0iEjwBvKU7imGFAV0wwj1yYfoRSJoZ+n" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.4.1/dist/js/bootstrap.min.js" integrity="sha384-wfSDF2E50Y2D1uUdj0O3uMBJnjuUD4Ih7YwaYd1iqfktj0Uod8GCExl3Og8ifwB6" crossorigin="anonymous"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
<!-- bootstrap link js -->
	<!-- <script src="../assets/bootstrap/bootstrap-css/js/bootstrap.min.js" rel="stylesheet"></script> -->
	<!-- custom js -->
	<!-- <script src="../assets/js/scripts.js"></script> -->
	<!-- bootstrap 5 js cdn links  -->
	<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/2.9.2/umd/popper.min.js"></script>
	<script src="https://cdnjs.cloudflare.com/ajax/libs/libs/twitter-bootstrap/5.1.0/js/bootstrap.min.js"></script>
	</body>
</html>