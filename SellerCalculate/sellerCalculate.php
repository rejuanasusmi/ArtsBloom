<?php
include '../PHP/dbConnection.php';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtsBloom</title>
    <link rel="stylesheet" href="SellerCalculate.css" />
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Roboto:ital@1&display=swap');

* {
    margin: 20;
    padding: 20;
    box-sizing: border-box;
}

body {
    width: 100%;
    display: flex;
    justify-content: center;
    font-family: 'Roboto', sans-serif;
    background-color: #adacac;
    /* overflow:hidden; */
}

table {
    width: 100%;
    border-collapse: collapse;
}
.table1{
    width: 100%;
}
.table_header{
    display:flex;
    width: 100%;
    justify-content:space-between;
    align-items: center;
    padding:20px;
    background-color: rgb(240,240,240);
}
.table_header p{
    color:black;
}
input{
    padding:10px 20px;
    margin:0 10px;
    outline: none;
    border:1px solid #0298cf;
    border-radius:6px;
    color:#0298cf;

}

.header_fixed {
    max-height: 100vh;
    width: 100%;
    overflow: auto;
    border: 1px solid #dddddd;
}
::placeholder{
    color:#0298cf;
}
.header_fixed thead th {
    position: sticky;
    top: 0;
    background-color: black;
    color: #e6e7e8;
    font-size: 15px;
}

th,
td {
    border-bottom: 1px solid #dddddd;
    padding: 20px 100px;
    font-size: 14px;
    align-items: center;

}

td img {
    height: 60px;
    width: 60px;
    border-radius: 100%;
    border: 5px solid #e6e7e8;
}

tr:nth-child(even) {
    background-color: #dddddd;
}

tr:nth-child(odd) {
    background-color: #edeef1;
}

tr:hover td {
    color: #44b478;
    cursor: pointer;
    background-color: #ffffff;
}

td button {
    border: none;
    padding: 7px 20px;
    border-radius: 20px;
    background-color: black;
    color: #e6e7e8;
}

::-webkit-scrollbar {
    width: 6px;
}

::-webkit-scrollbar-track {
    -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
}

::-webkit-scrollbar-thumb {
    -webkit-box-shadow: inset 0 0 6px rgba(0, 0, 0, 0.3);
}
 


    </style>
</head>

<body>
    <div class="table1">
        <div class="table_header">
            <h3>Seller Calculate Table</h3>
          <div>
             <input placeholder="search product"/>

          </div>        
        </div>
    
    <div class="header_fixed">
        <table>
            <thead>
                <tr>
                    <th>Product ID.</th>
                    <!-- <th>Image</th> -->
                    <th>Product Name</th>
                    <th>No. of Sale</th>
                    <th>Price</th>
                    <th>Total Income</th>
                    <!-- <th>Action</th> -->
                </tr>
            </thead>
            <tbody>
          <!-- SELECT seller.no_of_product_sell, product.Product_name, product.Price,product.Product_id FROM seller
            INNER JOIN product
            ON seller.seller_id = product.Product_id; -->
        <?php
            $query="  SELECT seller.no_of_product_sell, product.Product_name, product.Price,product.Product_id FROM seller
            INNER JOIN product
            ON seller.seller_id = product.Product_id;";
                 $result=mysqli_query($conn,$query) or die('query failed' .mysqli_error($conn));
                 if(mysqli_num_rows($result)>0){
                 while($row=mysqli_fetch_assoc($result)){
                     ?> 
            
                     <tr>
                    <td><?php echo $row['Product_id']?></td>
                    <!-- <td><img src=https://drive.google.com/thumbnail?id=1qw3KUJnYgvnJHQP-yY13u_rXrJO8ZbL_ /></td> -->
                    <td><?php echo $row['Product_name']?></td>
                    <td><?php echo $row['no_of_product_sell']?></td>
                    <td><?php echo $row['Price']?></td>  
                    <td><?php echo $row['no_of_product_sell'] * $row['Price'] ?></td>

                    <!-- <td><button>View</button></td> -->
                </tr>
                
                <?php
                }
            }
    ?>
             
            </tbody>
        </table>
    </div>
   
    </div>
    
</body>

</html>