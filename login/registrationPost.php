<?php
	require '.././database/db.php';
    $msg="";

   if(isset($_POST['submit'])){
    $name=mysqli_real_escape_string($db_connect,$POST_['name']);
    $email=mysqli_real_escape_string($db_connect,$POST_['email']);
    $phone=mysqli_real_escape_string($db_connect,$POST_['phone']);
    $password=mysqli_real_escape_string($db_connect,md5($POST_['password']));
    $con_pass=mysqli_real_escape_string($db_connect,md5($POST_['confirm_password']));
   }

   if(mysqli_num_rows(mysqli_query($db_connect,"SELECT * FROM signup WHERE email='{$email}'"))>>0){
    $mag=
   }

?>