<?php
	include '../PHP/dbConnection.php';

    session_start();

   if (!isset($_SESSION['product_id'])) {
       header('Location: ShopPage.php');
       exit();
    }
    if (!isset($_SESSION['custo_id'])) {
        header('Location:ShopPage.php');
         exit();
     }
     $cus_id=$_SESSION['custo_id'];
    
    $product_details = $_SESSION['product_id'];
    $sql="SELECT Product_id,image,Product_name,Price,Type FROM product WHERE Product_id='$product_details'";
    $check=mysqli_query($conn,$sql);
    $result=mysqli_fetch_assoc($check);
    $img=$result['image'];
    $p_name=$result['Product_name'];
    $p_price=$result['Price'];
    $p_type=$result['Type'];
    

    if (isset($_POST['buy'])) {
        //$product_details = $_SESSION['product_id'];
        $product_quantity=$_POST['product_quantity'];
        $update_query = "UPDATE product SET quantity = '$product_quantity' WHERE Product_id = '$product_details'";
        $sql_execute=mysqli_query($conn,$update_query);
        header('location:buynow.php');
        session_start();
        $_SESSION['p_id'] = $product_details;
    }

  
    if (isset($_POST['add_cart'])) {  
        $product_quantity=$_POST['product_quantity'];     
        $sql5 = "INSERT INTO cart ( customer_id , product_id , name , price, quantity)
        VALUES ('$cus_id','$product_details', '$p_name','$p_price','$product_quantity')" or die('query failed'); 
        mysqli_query($conn,$sql5);
        session_start();
        $_SESSION['cusId'] = $cus_id;
        header('location:cart.php');
    }                      
                        
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css" integrity="sha512-iBBXm8fW90+nuLcSKlbmrPcLa0OT92xO1BIsZ+ywDWZCvqsWgccV3gFoRBv0z+8dLJgyAHIhR35VZc2oM/gI1w==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <Link rel="stylesheet" href="../CSS/singleProduct.css">
</head>
<body>
    <section class="header">
    <?php 
            include './../PHP/header.php';
            //include 'PHP/common_funtion.php';
        ?>
    </section>
    <section class="Sinale-product"> 
        <!-- <h1>Single Product</h1> -->
        <div class="flex-box">
            <div class="left">
                <div class="big-img">
                    <img src="../img/<?php echo $img; ?>">
                </div>
                <div class="images">
                <?php
                    $select_products = mysqli_query($conn, "SELECT Product_id,image1,image2,image3,image4 FROM moreimage WHERE Product_id= $product_details") or die('query failed');
                    if (mysqli_num_rows($select_products) > 0) {
                        while ($fetch_products = mysqli_fetch_assoc($select_products)) {
                ?>
                        <div class="small-img">
                            <img src="../img/<?php echo htmlspecialchars($fetch_products['image1']); ?>" onclick="showImg(this.src)">
                        </div>

                        <div class="small-img">
                            <img src="../img/<?php echo htmlspecialchars($fetch_products['image2']); ?>" onclick="showImg(this.src)">
                        </div>

                        <div class="small-img">
                            <img src="../img/<?php echo htmlspecialchars($fetch_products['image3']); ?>" onclick="showImg(this.src)">
                        </div>

                        <div class="small-img">
                            <img src="../img/<?php echo htmlspecialchars($fetch_products['image4']); ?>" onclick="showImg(this.src)">
                        </div>

                        <?php
                    }
               }
            ?>
            </div>
            </div>
            <div class="right">
                <div class="url">Product Details</div>
                <div class="pname"><?php echo $p_name; ?></div>
                <div class=ratings>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star"></i>
                    <i class="fas fa-star-half-alt"></i>
                </div>
                <div class="price"><?php echo $p_price; ?></div>
                <div class="details">
                     <p>
                       <?php echo $p_type; ?>
                    </p>
                </div>
                <form method="post">
                <div class="quantity">
                    <p>Quantity: </p>
                    <input name="product_quantity" type="number" min="1" max="5" value="1">
                </div>
                <div class="btn-box">
                    <button name="add_cart" class="cart-btn">Add to Cart
                    </button>
                    <button name="buy" class="buy-btn">Buy Now</button>
                </div>
                </form>
            </div>
        </div>
    </section>
    <script>
        let bigImg=document.querySelector('.big-img img');
        function showImg(pic){
            bigImg.src=pic;
        }
    </script>
</body>
</html>