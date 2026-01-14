<?php
include '../PHP/dbConnection.php';
session_start();



//DELETING PRODUCTS TO DATABASE
if (isset($_GET['delete'])) {
    $delete_id = $_GET['delete'];

    mysqli_query($conn, "DELETE FROM ordre WHERE Order_id='$delete_id'") or die('query failed');
$message[]='order removed succecfuly';
    header('location:admin_order.php');
}


?>

<style type='text/css'>
    <?php
    include 'aura.css';
    ?>
</style>
<!DOCTYPE htmL>
<html lang='en'>

<head>
    <meta charset='UTF-8'>
    <meta name='viewport' content='width=device-width, initial-scale=1.θ'>
    <link rel='stylesheet' href='https://cdn.jsdelivr.net/npm/bootstrap-icons@1.9.1/font/bootstrap-icons.css'>
    <link rel='stylesheet' type='text/css' href='./../CSS/aura2.css'>
    <title>Customer order</title>
</head>

<body>
    <?php
    if (isset($orders)) {
        foreach ($orders as $orders) {
            echo

                '<div class="users">
                <span>' . $orders . '</span>
                <i class="bi bi-x-circle" onclick="this.parentElement.remove()"></i>
                </div> ';
        }
    }
    ?>
   
    <section class='order-container'>
        <h1 class='title'>total orders</h1>
        <div class='box-container'>
            <?php
            $select_orders = mysqli_query($conn, "SELECT * FROM ordre") or die('query failed');
            if (mysqli_num_rows($select_orders) > 0) {
                while ($fetch_orders = mysqli_fetch_assoc($select_orders)) {
                    ?>
                    <div class='box'>
                        
                        <p>Order id:<span>
                                <?php echo $fetch_orders['Order_id'];
                                ?>
                            </span></p>
                            <p>Product id:<span>
                                <?php echo $fetch_orders['Product_id'];
                                ?>
                            </span></p>
                            <p>Customer id:<span>
                                <?php echo $fetch_orders['Customer_id'];
                                ?>
                            </span></p>
                            <p>Quantity:<span>
                                <?php echo $fetch_orders['Quantity'];
                                ?>
                            </span></p>
                            <p>Shop Name:<span>
                                <?php echo $fetch_orders['Shop_Name'];
                                ?>
                            </span></p>
                           
                           
               
                            
                            
                           
                          
                           
                            <form method="post">
                                <input type="hidden" name="order_id" value="<?php echo $fetch_orders['Order_id'];?>">
                              
                               <a href="admin_order.php?delete=<?php echo $fetch_orders['Order_id']; ?>;" onclick="return confirm
                        ('delete this message');" class="delete">delete</a>
                            </form>
                            
                        
                    </div>
                    <?php
                }
            } else {
                echo '
<div class="empty">
<p>no products added yet!</p>
</div>
';
            }
            ?>
    </section>
    
    <script type='text/javascript' src='script.js'></script>
</body>

</html>