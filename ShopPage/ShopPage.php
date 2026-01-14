<?php
	include '../PHP/dbConnection.php';

    session_start();
    if (!isset($_SESSION['c_id'])) {
        header('Location:../dash2.php');
         exit();
     }
     $cus_id=$_SESSION['c_id'];

    if (isset($_GET['details'])) {
        $product_details = $_GET['details'];
        $_SESSION['product_id'] = $product_details;
        $_SESSION['custo_id'] =   $cus_id;
        header('location:singleProduct.php');
    }
   
    if(isset($_GET['search_data_product'])){
        $search_data_value = $_GET['search_data'];
        $search_query="SELECT * FROM product WHERE Product_name LIKE '%$search_data_value%'";
        $result_query=mysqli_query($conn,$search_query);
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link
      rel="stylesheet"
      href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
      integrity="sha512-1ycn6IcaQQ40/MKBW2W4Rhis/DbILU74C1vSrLJxCq57o941Ym01SwNsOMqvEBFlcgUa6xLiPY/NS5R+E6ztJQ=="
      crossorigin="anonymous"
      referrerpolicy="no-referrer"/>
      <link rel="stylesheet" href="../CSS/shopPageStyle.css" />

    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js" integrity="sha512-894YE6QWD5I59HgZOGReFYm4dnWc1Qt5NtvYSaNcOP+u1T9qYdvdihz0PPSiiqn/+/3e7Jo4EaG7TubfWGUrMQ==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

</head>
<body>
<section class="header">
    <?php 
        include './../PHP/header.php';
        //include 'PHP/common_funtion.php';
    ?> 
</section>
<!-- Product -->
<section class="shop">
    <h2>Products</h2>
    <div class="product">
    <?php
            if (isset($result_query) && mysqli_num_rows($result_query) > 0) {
                while ($fetch_products = mysqli_fetch_assoc($result_query)) {
            ?>
                    <div class="card">
                        <div class="img"><img src="../img/<?php echo htmlspecialchars($fetch_products['image']); ?>"></div>
                        <div class="title"><?php echo htmlspecialchars($fetch_products['Product_name']); ?></div>
                        <div class="desc"><?php echo htmlspecialchars($fetch_products['Type']); ?></div>
                        <div class="box">
                            <div class="price">$<?php echo htmlspecialchars($fetch_products['Price']); ?></div>
                            <a href="ShopPage.php?details=<?php echo $fetch_products['Product_id']; ?>" class="btn">Details</a>
                        </div>
                    </div>
            <?php
                }
            } else {
                // Display all products if no search query is submitted or no products found
                $select_products = mysqli_query($conn, "SELECT Product_id, Product_name, Price, Type, image FROM product") or die('query failed');
                if (mysqli_num_rows($select_products) > 0) {
                    while ($fetch_products = mysqli_fetch_assoc($select_products)) {
            ?>
                        <div class="card">
                            <div class="img"><img src="../img/<?php echo htmlspecialchars($fetch_products['image']); ?>"></div>
                            <div class="title"><?php echo htmlspecialchars($fetch_products['Product_name']); ?></div>
                            <div class="desc"><?php echo htmlspecialchars($fetch_products['Type']); ?></div>
                            <div class="box">
                                <div class="price">$<?php echo htmlspecialchars($fetch_products['Price']); ?></div>
                                <a href="ShopPage.php?details=<?php echo $fetch_products['Product_id']; ?>" class="btn">Details</a>
                            </div>
                        </div>
            <?php
                    }
                } else {
                    // Display a message when no products are found
                    echo "<p>No products found.</p>";
                }
            }
        ?>

        <!-- <div class="card">
            <div class="img"><img src="../Images/1.jpeg"></div>
            <div class="title">Juta</div>
              <div class="desc">Women sdjgdf sdmfhiuwe</div>
              <div class="box">
                 <div class="price">$50</div>
                 <button class="btn">Buy Now</button>
             </div>
        </div> -->
    </div>
</section>
<!-- Product Exit -->
    
</body>
</html>
