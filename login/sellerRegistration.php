<?php 
include './../PHP/dbConnection.php';
include './../PHP/common_funtion.php';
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
		<!-- header -->
		<header class="header_wrapper">
		<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand" href="../frontend/index.php"><img height= 100 width=200 src = "../assets/img/logo.png" alt = "site icon" class="img-fluid"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <!-- <span class="navbar-toggler-icon"></span> -->
	  <i class="fa-duotone fa-bars navbar-toggler-icon" style="--fa-primary-color: #236ae7; --fa-secondary-color: #236ae7;"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 nav-underline">
        <li class="nav-item">
          <a class="nav-link" aria-current="page" href="#home">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#popular">Popular</a>
        </li>
		<li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#categories" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Categories
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#clothes"><i class="fa-solid fa-shirt"></i> Clothes</a></li>
            <li><a class="dropdown-item" href="#jewellery"><i class="fa-solid fa-gem"></i> Jewellery</a></li>
			<li><a class="dropdown-item" href="#gifts"><i class="fa-solid fa-gift"></i> Gifts & Cards</a></li>
			<li><a class="dropdown-item" href="#homedecoration"><i class="fa-solid fa-leaf"></i> Home Decoration</a></li>
			<li><a class="dropdown-item" href="#soap"><i class="fa-solid fa-soap"></i> Soap</a></li>
			<li><a class="dropdown-item" href="#stationay"><i class="fa-solid fa-book"></i> Stationary</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#donate">Donate</a></li>
          </ul>
        </li>
		<li class="nav-item">
          <a class="nav-link" href="#shop">Shop</a>
        </li>
		<li class="nav-item">
          <a class="nav-link" href="#about">About Us</a>
        </li>
		<li class="nav-item">
          <a class="nav-link" href="#contact">Contact</a>
        </li>
        
        <!-- <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li> -->
		<!-- <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown link
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
      </ul> -->
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search Products" aria-label="Search">
        <button class="btn btn-outline-primary" type="submit">Search</button>
      </form>

	  <button type = "button" class = "btn position-relative">
		<i class = "fa fa-heart"></i>
			<span class= "position-absolute top-0 start-100 translate-middle badge bg-primary">5</span>
      </button>
						
		<button type = "button" class = "btn position-relative">
			<i class = "fa fa-shopping-cart"></i>
				<span class= "position-absolute top-0 start-100 translate-middle badge bg-primary">5</span>
        </button>
		<div class="dropdown position-relative">
  <button class="btn btn-light dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
  <i class="fa-regular fa-user"></i>
  </button>
  <ul class="dropdown-menu">
    <li><a class="dropdown-item" href="sellerlogin.php">Login</a></li>
    <li><a class="dropdown-item" href="sellerRegister.php">Register</a></li>
    <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
  </ul>
</div>
    </div>
  </div>
</nav>
</header>

<!-- customer register -->
<section class="middle">
				   
						<div class="container col-lg-6 mt-5 bg-light d-flex align-items-center justify-content-center">
                  
							
							<form class="border p-3 rounded" action="" enctype="multipart/form-data" method="POST">
								<div class="row">
                        <div class="row d-flex align-items-center justify-content-center">
                     <h3>Seller Register</h3>
							</div class="form-outline">
							<!-- user_name -->
									<div class="form-group">
										<label for="user_name" class="form-label">Full Name *</label>
										<input type="text" id="user_name" class="form-control" placeholder="Full Name" autocomplete="off" name="user_name" required/>
									</div>
								</div>
								
								<!-- email -->
								    <div class="form-group mt-3">
										<label for="user_email" class="form-label">Email *</label>
										<input type="email" id="user_email" class="form-control" placeholder="Email" autocomplete="off" name="user_email" required/>
									</div>

								<!-- image -->
								    <div class="form-group mt-3">
										<label for="user_image" class="form-label">Image </label>
										<input type="file" id="user_image" class="form-control"  name="user_image" required/>
									</div>
								
								<!-- password -->
								    <div class="form-group mt-3">
										<label for="user_password" class="form-label">Password *</label>
										<input type="password" id="user_password" class="form-control" placeholder="Password" autocomplete="off" name="user_password" required/>
									</div>
									
									<!--confirm password -->
								    <div class="form-group mt-3">
										<label for="conf_user_password" class="form-label">Confirm Password *</label>
										<input type="password" id="conf_user_password" class="form-control" placeholder="Confirm Password" autocomplete="off" name="conf_user_password" required/>
									</div>

                                    <!-- shop name -->
                                    <div class="form-group">
										<label for="user_shopname" class="form-label">Shop Name *</label>
										<input type="text" id="user_shopname" class="form-control" placeholder="Shop Name" autocomplete="off" name="user_shopname" required/>
									</div>

									<!-- address -->
									<div class="form-group">
										<label for="user_address" class="form-label">Address</label>
										<input type="text" id="user_address" class="form-control" placeholder="Full Address" autocomplete="off" name="user_address" required/>
									</div>

									<!-- phone -->
									<div class="form-group">
										<label for="user_phone" class="form-label">Phone Number *</label>
										<input type="text" id="user_phone" class="form-control" placeholder="Phone Number" autocomplete="off" name="user_phone" required/>
									</div>
								</div>
								<center>
								<div class="form-group">
									<button type="submit" name="user_register" class="btn btn-md full-width bg-primary text-light fs-md ft-medium">Create An Account</button>
								</div>
                                </center>
								<div class="text-center">
								<p mt-2 pt-1 class="small" fw-bold >Already have an account ?<a href="sellerlogin.php"> Login</a></p>
                                </div>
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

<!-- php code -->
<?php
 if(isset($_POST['user_register'])){
	$user_name=$_POST['user_name'];
	$user_email=$_POST['user_email'];
	$user_password=$_POST['user_password'];
	$hash_password=password_hash($user_password,PASSWORD_DEFAULT);
	$conf_user_password=$_POST['conf_user_password'];
    $user_shopname=$_POST['user_shopname'];
	$user_address=$_POST['user_address'];
	$user_phone=$_POST['user_phone'];
	$user_image=$_FILES['user_image']['name'];
	$user_image_tmp=$_FILES['user_image']['tmp_name'];
	//$ip_address=getIPAddress();


	//select_query
	$select_query="select * from seller where seller_name='$user_name' or email='$user_email'";
	$result=mysqli_query($conn,$select_query);
	$rows_count=mysqli_num_rows($result);
	if($rows_count>0){
		echo "<script>alert('user already exist')</script>";
	}else if($user_password != $conf_user_password){
		echo "<script>alert('passwords do not match')</script>";
	}
	else{
       //insert_query
	move_uploaded_file($user_image_tmp,"../img/$user_image");
	$insert_query="insert into seller (identity,seller_name,shop_name,phone_number,sel_password,sel_image,email,address) values ('seller','$user_name','$user_shopname','$user_phone','$hash_password','$user_image','$user_email','$user_address')";
	$sql_execute=mysqli_query($conn,$insert_query);
	if($sql_execute){
		echo "<script>alert('Data inserted successfully')</script>";
	}
	else{
		die("Connection failed: " . $conn->connect_error);
	}
	}

	//selecting cart items
	//$select_cart_items="select * from cart_details where ip_adderss"

	
 }
?>