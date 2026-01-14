<?php
    /*$hostname = 'localhost';
    $username = 'root';
    $dbpass = '';
    $dbname = 'maisha';
    $db_connect = mysqli_connect($hostname,$username,$dbpass,$dbname);*/

    $servername = "127.0.0.1:3307"; // Change to your database server
    $username = "root";
    $password = "";
    $dbname = "demoprac";

    // Create connection
    $conn = new mysqli($servername, $username, $password, $dbname);

    // Check connection
    if ($conn->connect_error) {
     die("Connection failed: " . $conn->connect_error);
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
   <table border = 1 cellspacing =0 cellpadding=10>
    <tr>
        <td>#</td>
        <td>Name</td>
        <td>Image</td>
    </tr>
    <?php
    $i=2;
    $rows = mysqli_query($conn,"SELECT * FROM newtable ORDER BY id DESC");
    ?>
    <?php foreach($rows as $row) : ?>
    <tr>
        <td><?php echo $i++; ?></td>
        <td><?php echo $row["name"];?></td>
        <td><img src="../img/<?php echo $row['image'];?>" alt=""></td>
    </tr> 
    <?php endforeach; ?>
   </table>
</body>
</html>