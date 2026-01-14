<?php
   include '../../PHP/dbConnection.php';

  if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $select_delete_image = mysqli_query($conn, "SELECT sel_image FROM seller WHERE Seller_id='$id'") or
        die('query_failed');
    $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
    unlink('../img/' . $fetch_delete_image['sel_image']);

    mysqli_query($conn, "DELETE FROM seller WHERE Seller_id='$id' ") or die('query failed');
   
    header('location:sellertable.php');
  }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <?php
    include 'AdminSideMenu.php'
    ?>
    <div class="container">
        <?php
            include 'AdminHeader.php';
        ?>
        <div class="content">
        <div class="content-2">
            <div class="recent-payments">
                <div class="title">
                    <h2>Seller Table</h2>
                </div>
            <table>
                <thead>
                    <tr>
                        <th>Seller ID</th>
                        <th>Name</th>
                        <th>Shop Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Image</th>
                        <th>Address</th>
                        <th>Product Purchase</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $sql = "SELECT * FROM seller";
                        $result = $conn->query($sql);  
            
                        while($row = $result->fetch_assoc()) {
                         
                       ?> 
                    <tr>
                        <td><?php echo $row['Seller_id'];?></td>
                        <td><?php echo $row['seller_name'];?></td>
                        <td><?php echo $row['shop_name'];?></td>
                        <td><?php echo $row['phone_number'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['sel_image'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['no_of_product_sell'];?></td>
                        <td>
                            <a href ="sellertable.php?delete= <?php echo $row['Seller_id']; ?>" class="btn_trash"onclick="
                        return confirm('want to delete this Seller');">delete</a>
                        </td>
                        <td>
                            
                        </td>
                    </tr>
                    <?php
                      }
                    ?>
                </tbody>
            </table>
            </div>
            
        </div>
        </div>
    </div>    
</body>
</html>