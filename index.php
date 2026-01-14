<?php 
include 'PHP/dbConnection.php';
include 'PHP/common_funtion.php';
 session_start();

    //if (!isset($_SESSION['cus_email'])) {
       //header('Location:login/login.php');
        //exit();}
     
    
     //$user_email = $_SESSION['cus_email'];
// error_reporting(E_ALL);
// ini_set('display_errors', 1);

// if (isset($_SESSION['cus_email'])) { // Check if the user is logged in
//     // If logged in, fetch the username from the database using the email stored in the session
     //$logged_in_username = 'name'; // Initialize variable to store the username
//     // Assuming $conn is your database connection object
//     $user_email = $_SESSION['cus_email'];
    // $select_query = "SELECT name FROM customer WHERE email = '$user_email'";
    // $result = mysqli_query($conn, $select_query);
    // if ($result && mysqli_num_rows($result) > 0) {
    //     $row = mysqli_fetch_assoc($result);
    //     $logged_in_username = $row['name'];
    // }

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

		<!-- <link rel="stylesheet" type="text/css" href="assets/css/styles.css"> -->
		<link rel="stylesheet" type="text/css" href="CSS/css_random.css">
        <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
		<link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
        
		<!-- bootstrap link -->
		<link href="assets/bootstrap/bootstrap-css/css/bootstrap.min.css" rel="stylesheet">
	</head>
	<body>
		<!-- header -->
		<header class="header_wrapper">
		<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand " href="#home"><img height= 100 width=200 src = "assets/img/logo.png" alt = "site icon" class="img-fluid"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <!-- <span class="navbar-toggler-icon"></span> -->
	  <i class="fa-duotone fa-bars navbar-toggler-icon" style="--fa-primary-color: #236ae7; --fa-secondary-color: #236ae7;"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 nav-underline">
        <li class="nav-item">
          <a class="nav-link  " aria-current="page" href="index.php">Home</a>
        </li>
        <li class="nav-item">
          <a class="nav-link " href="#popular">Popular</a>
        </li>
		<li class="nav-item dropdown">
          <a class="nav-link  dropdown-toggle" href="#categories" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Categories
          </a>
		  
		  
          <ul class="dropdown-menu">
		  <?php
		  $select_category="select * from category";
		  $result_category=mysqli_query($conn,$select_category);
		  while($row_data=mysqli_fetch_assoc($result_category)){
			$category_title=$row_data['category_title'];
			$category_id=$row_data['category_id'];
			echo "<li><a class='dropdown-item' href='index.php?category=$category_id'> $category_title</a></li>";

		  }
		  ?>
		  
		 
            <!-- <li><a class="dropdown-item" href="#clothes"><i class="fa-solid fa-shirt"></i> Clothes</a></li>
            <li><a class="dropdown-item" href="#jewellery"><i class="fa-solid fa-gem"></i> Jewellery</a></li>
			<li><a class="dropdown-item" href="#gifts"><i class="fa-solid fa-gift"></i> Gifts & Cards</a></li>
			<li><a class="dropdown-item" href="#homedecoration"><i class="fa-solid fa-leaf"></i> Home Decoration</a></li>
			<li><a class="dropdown-item" href="#soap"><i class="fa-solid fa-soap"></i> Soap</a></li>
			<li><a class="dropdown-item" href="#stationay"><i class="fa-solid fa-book"></i> Stationary</a></li>
            <li><hr class="dropdown-divider"></li> -->
            <li><a class="dropdown-item" href="#donate">Donate</a></li>
          </ul>
        </li>
		<li class="nav-item">
          <a class="nav-link " href="#shop">Shop</a>
        </li>
		<li class="nav-item">
          <a class="nav-link " href="#about">About Us</a>
        </li>
		<li class="nav-item">
          <a class="nav-link " href="#contact">Contact</a>
        </li>
        
        
      <form class="d-flex" role="search">
        <input class="form-control me-2" type="search" placeholder="Search Products" aria-label="Search" name="search_data">
        <!-- <button class="btn btn-outline-primary" type="submit">Search</button> -->
		<input type="submit" value="Search" class="btn btn-outline-dark" name="search_data_product">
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
    <li><a class="dropdown-item1" >Login</a></li>
    <li><button class="dropdown-item2" >Register</button></li>
    <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
	<!-- href="login/register.php" -->
  <!-- <ul class="dropdown-menu">
  <?php //if (!isset($_SESSION['cus_email'])){
	
		// echo "<li><a class='dropdown-item' href='#'>$logged_in_username</a></li>
        // <li><a class='dropdown-item' href='logout.php'>Logout</a></li>";
        
 // }else{
	// echo "<li><a class='dropdown-item1' >Login</a></li>
    // <li><button class='dropdown-item2' >Register</button></li>";
    
	//} ?> -->
    <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
	<!-- href="login/register.php" -->
  </ul>
</div>
    </div>
  </div>
</nav>
</header>

<!--  -->
<div id="carouselExampleAutoplaying" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-inner">
  <!-- <section class="middle"> -->
	
	
    <div class="carousel-item active">
      <img src="assets/img/banner1.png" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="assets/img/jewellery.jpg" class="d-block w-100" alt="...">
    </div>
    <div class="carousel-item">
      <img src="assets/img/candles.jpg" class="d-block w-100" alt="...">
    </div>
    <section>
	<span class="overlay "></span>
	<center>
	<div class="modal-box">
		<h2>Registration As:</h2>
		<div class="buttons">
			<a class="customer-btn" href="login/register.php">Customer</a>
			<a class="seller-btn"href="login/sellerRegistration.php" >Seller</button>
		</div>
	</div>
   </center>
   </section>
   <script>
	const section = document.querySelector("section"),
	overlay = document.querySelector(".overlay"),
	regBtn = document.querySelector(".dropdown-item2"),
	cusBtn = document.querySelector(".customer-btn"),
	sellerBtn = document.querySelector(".seller-btn");

	regBtn.addEventListener("click", () => section.classList.add("active"));
	// cusBtn.addEventListener("click", () => section.classList.add("./login/register.php"));
	// Event listener for overlay click to hide modal box
    section.addEventListener("click", () => {
        section.classList.remove("active");
    });

    // Prevent clicks inside the modal box from closing the modal
    modalBox.addEventListener("click", (event) => {
        event.stopPropagation();
    });

   </script>
	<!-- </section> -->
  </div>
  <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="prev">
    <span class="carousel-control-prev-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Previous</span>
  </button>
  <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleAutoplaying" data-bs-slide="next">
    <span class="carousel-control-next-icon" aria-hidden="true"></span>
    <span class="visually-hidden">Next</span>
  </button>
</div>


<!-- ======================= Product List ======================== -->
<div class="container d-flex justify-content-between mx-8 my-8 pt-10 mb-10">
				<div class="container row justify-content-center">
				
					<div class="row justify-content-center ">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="sec_title position-relative text-center">
								<h2 class="off_title">New Arrival</h2>
								<h3 class="ft-bold pt-3">New Arrival Products</h3>
							</div>
						</div>
					</div>
					
					<div class="row align-items-center rows-products">			
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-info text-white position-absolute ft-regular ab-left text-upper">Sale</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/9.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small">Products</span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html">earrings</a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$99 - $129</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-info text-white position-absolute ft-regular ab-left text-upper">Sale</div>
								<div class="badge bg-danger text-white position-absolute ft-regular ab-right text-upper">-40%</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/10.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small">Home Decor</span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html">Candles</a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$129</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-success text-white position-absolute ft-regular ab-left text-upper">Sale</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/11.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small">Cloths</span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html">Sweater</a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$99 - $129</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-info text-white position-absolute ft-regular ab-left text-upper">New</div>
								<div class="badge bg-danger text-white position-absolute ft-regular ab-right text-upper">-55%</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/4.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small">Products</span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html">Jewellery</a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$50 - $149</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-success text-white position-absolute ft-regular ab-left text-upper">Sale</div>
								<div class="badge bg-danger text-white position-absolute ft-regular ab-right text-upper">-30%</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/5.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small"></span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html"></a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$199</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-info text-white position-absolute ft-regular ab-left text-upper">New</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/6.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small"></span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html"></a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$110 - $600</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-success text-white position-absolute ft-regular ab-left text-upper">Sale</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/7.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small"></span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html"></a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$99 - $110</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
						<!-- Single -->
						<div class="col-xl-3 col-lg-4 col-md-6 col-6">
							<div class="product_grid card b-0">
								<div class="badge bg-info text-white position-absolute ft-regular ab-left text-upper">New</div>
								<div class="badge bg-danger text-white position-absolute ft-regular ab-right text-upper">-60%</div>
								<div class="card-body p-0">
									<div class="shop_thumb position-relative">
										<a class="card-img-top d-block overflow-hidden" href="shop-single-v1.html"><img class="card-img-top" src="assets/img/shop/8.png" alt="..."></a>
									</div>
								</div>
								<div class="card-footer b-0 p-0 pt-2 bg-white d-flex align-items-start justify-content-between">
									<div class="text-left">
										<div class="text-left">
											<div class="elso_titl"><span class="small"></span></div>
											<h5 class="fs-md mb-0 lh-1 mb-1"><a href="shop-single-v1.html"></a></h5>
											<div class="star-rating align-items-center d-flex justify-content-left mb-2 p-0">
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star filled"></i>
												<i class="fas fa-star"></i>
											</div>
											<div class="elis_rty"><span class="ft-bold text-dark fs-sm">$119</span></div>
										</div>
									</div>
								</div>
							</div>
						</div>
						
					</div>
					
					<div class="row justify-content-center">
						<div class="col-xl-12 col-lg-12 col-md-12 col-sm-12">
							<div class="position-relative text-center">
								<a href="login/login.php" class="btn stretched-link borders">Explore More<i class="lni lni-arrow-right ml-2"></i></a>
							</div>
						</div>
					</div>
					
				</div>
            </div>
			<?php
			//echo $user_email;
			?>
			<!-- ======================= Product List ======================== -->
		
			<!-- ======================= Brand Start ============================ -->
			<!-- <section class="py-3 br-top">
				<div class="container-fluid">
					<div class="row">
						<div class="col-xl-12 col-lg-12 col-md-12">
							<div class="smart-brand">
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-1.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-2.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-3.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-4.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-5.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-6.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-1.png" class="img-fluid" alt="" />
								</div>
								
								<div class="single-brnads">
									<img src="../assets/img/shop-logo-2.png" class="img-fluid" alt="" />
								</div>
								
							</div>
						</div>
					</div>
				</div>
			</section> -->
			<!-- ======================= Brand Start ============================ -->
			

<!-- ============================ Footer Start ================================== -->
<footer class="dark-footer skin-dark-footer style-2 mt-8">
				<div class="footer-middle bg-light">
					<div class="container mt-8">
						<div class="row">
							
							<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
								<div class="footer_widget">
									<img src="../assets/img/logo-light.png" class="img-footer small mb-2" alt="" />
									
									<div class="address mt-3">
										 Eastern Housing,Mirpur<br>Bangladesh	
									</div>
									<div class="address mt-3">
										1-202-555-0106<br>help@shopper.com
									</div>
									<div class="address mt-3">
										<ul class="list-inline">
											<li class="list-inline-item"><a href="#"><i class="lni lni-facebook-filled"></i></a></li>
											<li class="list-inline-item"><a href="#"><i class="lni lni-twitter-filled"></i></a></li>
											<li class="list-inline-item"><a href="#"><i class="lni lni-youtube"></i></a></li>
											<li class="list-inline-item"><a href="#"><i class="lni lni-instagram-filled"></i></a></li>
											<li class="list-inline-item"><a href="#"><i class="lni lni-linkedin-original"></i></a></li>
										</ul>
									</div>
								</div>
							</div>
							
							<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
								<div class="footer_widget">
									<h4 class="widget_title">Supports</h4>
									<ul class="footer-menu">
										<li><a href="#">Contact Us</a></li>
										<li><a href="#">About Page</a></li>
										<li><a href="#">Size Guide</a></li>
										<li><a href="#">FAQ's Page</a></li>
										<li><a href="#">Privacy</a></li>
									</ul>
								</div>
							</div>
									
							<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
								<div class="footer_widget">
									<h4 class="widget_title">Shop</h4>
									<ul class="footer-menu">
										<li><a href="#">Men's Shopping</a></li>
										<li><a href="#">Women's Shopping</a></li>
										<li><a href="#">Kids's Shopping</a></li>
										<li><a href="#">Home Decor</a></li>
										<li><a href="#">Discounts</a></li>
									</ul>
								</div>
							</div>
					
							<div class="col-xl-2 col-lg-2 col-md-2 col-sm-12">
								<div class="footer_widget">
									<h4 class="widget_title">Company</h4>
									<ul class="footer-menu">
										<li><a href="Admin/adminLogold.php">Admin</a></li>
										<li><a href="#">Blog</a></li>
										<li><a href="#">Affiliate</a></li>
										<li><a href="../login/login.php">Login</a></li>
									</ul>
								</div>
							</div>
							
							<div class="col-xl-3 col-lg-3 col-md-3 col-sm-12">
								<div class="footer_widget">
									<h4 class="widget_title">Subscribe</h4>
									<p>Receive updates, hot deals, discounts sent straignt in your inbox daily</p>
									<div class="foot-news-last">
										<div class="input-group">
										  <input type="text" class="form-control" placeholder="Email Address">
											<div class="input-group-append">
												<button type="button" class="input-group-text b-0 text-light"><i class="lni lni-arrow-right"></i></button>
											</div>
										</div>
									</div>
									<div class="address mt-3">
										<h5 class="fs-sm text-light">Secure Payments</h5>
										<div class="scr_payment"><img src="../assets/img/card.png" class="img-fluid" alt="" /></div>
									</div>
								</div>
							</div>
								
						</div>
					</div>
				</div>
				
				<div class="footer-bottom">
					<div class="container">
						<div class="row align-items-center">
							<div class="col-lg-12 col-md-12 text-center">
								<p class="mb-0"> </p>
							</div>
						</div>
					</div>
				</div>
			</footer>
			<!-- ============================ Footer End ================================== -->

		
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