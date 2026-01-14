<?php
	include '../PHP/dbConnection.php';
    session_start();
    if (!isset($_SESSION['p_id'])) {
        header('Location: singleProduct.php');
        exit();
     }
     
     $id1 = $_SESSION['p_id'];
     $sql1="SELECT Product_id,image,Product_name,Price,Type,quantity,seller_id FROM product WHERE Product_id='$id1'";
     $check1=mysqli_query($conn,$sql1);
     $result1=mysqli_fetch_assoc($check1);
     $p_image=$result1['image'];

     if (!isset($_SESSION['cusId'])) {
        header('Location: singleProduct.php');
        exit();
     }
     
     $c_id = $_SESSION['cusId'];

    // $sql2="SELECT shop_name from seller where seller_id='$sel_id'";
    // $check2=mysqli_query($conn,$sql2);
    // $result2=mysqli_fetch_assoc($check2);
    // $sh_name = $result2['shop_name'];
    if(isset($_POST["select"]) && isset($_POST["selectId"])){
        foreach($_POST["selectId"] as $selectId){
            $select = "SELECT product_id,customer_id,quantity,name,price FROM cart where cart_id=$selectId";
            $result111=mysqli_query($conn,$select);
            while($row = $result111->fetch_assoc()) {
                $product_name=    $row['name'];
                $product_id=    $row['product_id'];
                $product_price=    $row['price'];
                $product_quatity=    $row['quantity'];
                $customer_id=$row['customer_id'];
                $select1 = "INSERT INTO ordre (Product_id,Customer_id,Quantity,Shop_Name) VALUES('$product_id','$customer_id','$product_quatity','hello')";
                mysqli_query($conn,$select1);
            }
            
            
        }
        foreach($_POST["selectId"] as $deleteId){
            $delete= "DELETE from cart where cart_id=$deleteId";
            mysqli_query($conn,$delete);
        }
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.1.1/css/all.min.css" integrity="sha512-KfkfwYDsLkIlwQp6LFnl8zNdLGxu9YAA1QvwINks4PhcElQSvqcyVLLD9aMhXd13uQjoXtEKNosOWaZqXgel0g==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <Link rel="stylesheet" href="../CSS/cart.css">
</head>
<body>
    <div class="table_section">
        <table>
            <form class="" action="" method="post">
            <thead>
                <tr>
                    <th>Product ID</th>
                    <th>Image</th>
                    <th>Product Name</th>
                    <th>Price</th>
                    <th>Quatity</th>
                    <th><button type="submit" name="select">Select</button></th>
                </tr>
            </thead>
            <?php
                
                $sql = "SELECT cart_id,product_id,image,name,price,quantity,customer_id FROM cart where customer_id=$c_id";
                $result = $conn->query($sql);       
                while($row = $result->fetch_assoc()) {
                    $product_name=    $row['name'];
                    $product_id=    $row['product_id'];
                    $product_price=    $row['price'];
                    $product_quatity=    $row['quantity'];
                    $customer_id=$row['customer_id'];
            ?> 
            <tbody>
                <tr>
                    <td><?php echo $row['product_id'];?></td>
                    <td><img src="../img/<?php echo $p_image ?>"></td>
                    <td><?php echo $row['name'];?></td>
                    <td><?php echo $row['price'];?></td>
                    <td><?php echo $row['quantity'];?></td>
                    <td text-align=center><input type="checkbox" name="selectId[]" value="<?php echo $row['cart_id'];?>"></td>

                </tr>
            </tbody>
            <?php
               }
            ?>
            </form>
        </table>
    </div>
</body>
</html>