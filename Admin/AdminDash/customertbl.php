<?php
   include '../../PHP/dbConnection.php';

//    $sql="SELECT * FROM Customer";
//    $result = $conn->query($sql);
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $select_delete_image = mysqli_query($conn, "SELECT sel_image FROM customer WHERE customer_id='$id'") or
        die('query_failed');
    $fetch_delete_image = mysqli_fetch_assoc($select_delete_image);
    unlink('../img/' . $fetch_delete_image['cus_image']);

    mysqli_query($conn, "DELETE FROM customer WHERE customer_id='$id' ") or die('query failed');
   
    header('location:customertbl.php');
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
                    <h2>Customer Table</h2>
                </div>
            <table>
                <thead>
                    <tr>
                        <th>Customer ID</th>
                        <th>Name</th>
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
                        $sql = "SELECT * FROM customer";
                        $result = $conn->query($sql);  
            
                        while($row = $result->fetch_assoc()) {
                         
                       ?> 
                    <tr>
                        <td><?php echo $row['customer_id'];?></td>
                        <td><?php echo $row['name'];?></td>
                        <td><?php echo $row['phone_number'];?></td>
                        <td><?php echo $row['email'];?></td>
                        <td><?php echo $row['cus_image'];?></td>
                        <td><?php echo $row['address'];?></td>
                        <td><?php echo $row['product_purchase'];?></td>
                        <td>
                        <a href ="customertbl.php?delete= <?php echo $row['customer_id']; ?>" class="btn_trash"onclick="
                        return confirm('want to delete this Customer');">delete</a>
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