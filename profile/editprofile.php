<?php
include '../PHP/dbConnection.php';
session_start();

if (!isset($_SESSION['sell_id'])) {
    header('Location: seller.php');
    exit();
 }
 
 $id = $_SESSION['sell_id'];

//         update product

if (isset($_POST['DONE'])) {
    // $update_id = $_POST['update_seller_id'];
    $update_seller_name = $_POST['update_seller_name'];
    $update_shop_name = $_POST['update_shop_name'];
    $update_email = $_POST['update_email'];
    $update_address=$_POST['update_address'];
    $update_phone_number=$_POST['update_phone_number'];
    

    
   
   $update_query = mysqli_query($conn, "UPDATE seller SET seller_id ='$id', seller_name ='$update_seller_name',
     shop_name ='$update_shop_name',address='$update_address',phone_number='$update_phone_number' WHERE seller_id = '$id'") or 
     die('query failed');
     
    if ($update_query) {
       header('location:seller.php');
    }else {
        echo "Error updating record: " . mysqli_error($conn);
    }
}



?>

<html lang="en"><head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Artsbloom</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
    <style>
        body{
            background-color:#ffffff;
        }
        *:focus{
           outline:none;          
        }
        .box{
            box-sizing:border-box;
            width: 360px;
            height:600px;
            border:2px solid #3498db;
            box-shadow: -3px -3px 7px #ffffff73,
                          3px 3px 5px rgba(94,104,121,0.288);
            border-radius:5px;
            background-color:black;
            margin-top:50px;
            overflow:hidden;    
            transition:all 1s;
        }
        img{
              box-sizing: border-box;
              width:149px;
              height: 149px;
              border-radius:50%;
              margin:0;
              boder:5px solid #0082e6;
              padding:3px;
              background-color:white;
              transition:all 1s;
        }
        input[type="text"],
        input[type="email"]{
            display:block;
            box-sizing:border-box;
            background:none;
            color:#3498db;
            margin-bottom:30px;
            padding:4px;
            width:220px;
            height:42px;
            border:none;
            border-bottom:1px solid #0082e6;
            font-family:'Roboto',sans-serif;
            font-weight:400;
            font-size:15px;
            transition:0.2s ease;
        }
        input[type="text"]{
            margin-top:25px;
        }
        input[type="text"]:focus,
        input[type="email"]:focus{
            border-bottom:2px solid #3498db;
            border-bottom-right-radius:20px;
            color:#3498db;
            transition:0.2 ease;

        }
        button{
            border:1px solid #3498db;
            background-color:black;
            color:white;
            height:30px;
            width:100px;
            border-radius:5px;
            margin:0px;
            transition:all 0.3s;
        }
        button:hover{
            transform:scale(1.1);
        }
        input[type="file"]{
            display:none;
        }
        label{
            box-sizing:border-box;
            font-size:20px;
            background-color:black;
            color:white;
            border:1px solid #3498db;
            padding:2px 15px;
            border-radius:5px;
            transition:all 0.3s;

        }
        label:hover{
            background-color:#3498db;
            color:black;
        }
       
        </style>
</head>
<body>
 <?php
        // if (isset($_GET['edit'])) {
            // $id = $_GET['edit'];
            $sql="SELECT seller_name,shop_name,address,phone_number,email FROM seller WHERE seller_id='$id'";
            $check=mysqli_query($conn,$sql);
            $result=mysqli_fetch_assoc($check);
            $Address=$result['address'];
            $Email=$result['email'];
            $Name=$result['seller_name'];
            $Shop=$result['shop_name'];
            $Phone=$result['phone_number'];


            // $edit_query = mysqli_query($conn, "SELECT * FROM sellers WHERE id = '$edit_id' ") or 
            // die('query failed');
            // if (mysqli_num_rows($edit_query) >0) {
            //     while ($fetch_edit = mysqli_fetch_assoc($edit_query)) {

                    ?> 
<center> 
<form method="POST">
    <div class="box">
        <img src="profile pic.jpg"></image>
        <input type="file" name =" " id="file" accept="image/*">
        <label for="file">EDIT PIC</label>
        <input type="text" name="update_seller_name" placeholder="User Name"value="<?php echo $Name; ?>" >
        <input type="text" name="update_shop_name" placeholder="shop name"value="<?php echo $Shop; ?> ">
        <input type="text" name="update_phone_number" placeholder="Phone number"  value="<?php echo $Phone ; ?>">
        <input type="text" name="update_address" placeholder="Address" value="<?php echo $Address; ?>">
        <button style="float:left;margin:10px 0 0 18.2%">CANCEL</button>
        <button style="float:right;margin:10px 18.2% 0 0"  type="submit" name="DONE">DONE</button>
    </div>
            </form>
    </center> 
    



</body></html>