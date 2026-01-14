<?php 
include './../PHP/dbConnection.php';
include './../PHP/common_funtion.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" integrity="sha512-DTOQO9RWCH3ppGqcWaEA1BIZOC6xxalwEsw9c2QQeAIftl+Vegovlnee1c9QX4TctnWMn13TZye+giMm8e2LwA==" crossorigin="anonymous" referrerpolicy="no-referrer" />

	<!-- <link rel="stylesheet" type="text/css" href="../assets/css/styles.css"> -->
    <link rel="stylesheet" href="https://unpkg.com/boxicons@latest/css/boxicons.min.css">
	<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet"> -->
        
	<!-- bootstrap link -->
	<link href="./../assets/bootstrap/bootstrap-css/css/bootstrap.min.css" rel="stylesheet">

</head>
<body>
    <!-- header -->
<header class="header_wrapper">
		<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <a class="navbar-brand " href="#home"><img height= 100 width=200 src = "./../assets/img/logo.png" alt = "site icon" class="img-fluid"></a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <!-- <span class="navbar-toggler-icon"></span> -->
	  <i class="fa-duotone fa-bars navbar-toggler-icon" style="--fa-primary-color: #236ae7; --fa-secondary-color: #236ae7;"></i>
    </button>
    <div class="collapse navbar-collapse justify-content-end" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0 nav-underline">
        <li class="nav-item">
          <a class="nav-link  " aria-current="page" href="#home">Home</a>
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
			echo "<li><a class='dropdown-item' href='header.php?category=$category_id'> $category_title</a></li>";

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
    <li><a class="dropdown-item">profile</a></li>
    <!-- <li><a class="dropdown-item" href="#">Something else here</a></li> -->
  </ul>
</div>
    </div>
  </div>
</nav>
</header>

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