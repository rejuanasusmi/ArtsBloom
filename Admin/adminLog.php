<?php
     //include '../PHP/dbConnection.php';
//     $msg="";
    if(isset($_POST['submit'])){
        header('location:AdminDash/adminDash.php');
    }
//         $email=mysqli_real_escape_string($conn,$_POST['email']);
//         $password=mysqli_real_escape_string($conn,$_POST['password']);
//         $check_email = mysqli_query($conn, "SELECT Email FROM pageAdmin") or die('query failed');
//         $check_password = mysqli_query($conn, "SELECT Password FROM pageAdmin") or die('query failed');
//         if($email===$check_email ){
//             if($email===$check_email){
//                 $msg ="<div class='alert alert=info'>Successfully</div>";
//                 header('location:admin_product.php');
//             }
//         }
//         else{
//                $msg ="<div class='alert alert=info'>Wrong Password or email</div>";
//         //     if($password===$confirm_password){
//         //         $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
//         //         $query = "INSERT INTO pageAdmin (Id, Name, Email, Phone, Password,Code) VALUES ('', '$name', '$email', '$phone', '$hashedPassword','$code')";
//         //         }    
//             }
//    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/adminLogNew.css">
</head>
<body>
    <div class="wrapper">
        <form method="post">
            <h1>Login</h1>
            <div class="input-box">
                <input type="text"name="email" placeholder="Email" required>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="remember-forgot">
                <label><input type="checkbox">Remember Me</label>
                <a href="#">Forgot Password?</a>
            </div>
            <button type="submit" name="submit" class="btn">Login</button>
            <div class="register-link">
                <p>Don't have any account
                <a href="adminReg.php">Register</a></p>
            </div>
            <!-- <input type="submit" value="Login"> -->
       </form>
    </div>
    <script src="./index.js"></script>
</body>
</html>