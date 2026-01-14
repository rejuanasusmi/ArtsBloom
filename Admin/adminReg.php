<?php
   //Import PHPMailer classes into the global namespace
   //These must be at the top of your script, not inside a function
    use PHPMailer\PHPMailer\PHPMailer;
    use PHPMailer\PHPMailer\SMTP;
    use PHPMailer\PHPMailer\Exception;

    //Load Composer's autoloader
   require '../vendor/autoload.php';
   include '../PHP/dbConnection.php';
   $msg="";
   if(isset($_POST['submit'])){
        $name=mysqli_real_escape_string($conn,$_POST['name']);
        $email=mysqli_real_escape_string($conn,$_POST['email']);
        $phone=mysqli_real_escape_string($conn,$_POST['phone']);
        $password=mysqli_real_escape_string($conn,md5($_POST['password']));
        $confirm_password=mysqli_real_escape_string($conn,md5($_POST['confirm-pass']));
        $code=mysqli_real_escape_string($conn,rand());

        
        if(mysqli_num_rows(mysqli_query($conn,"SELECT * FROM admin WHERE Email='{$email}'"))>0){
            $msg ="<div class='alert alert=danger'>{$email} - this email already exits</div>";
        }else{
            if($password===$confirm_password){
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $query = "INSERT INTO pageAdmin (Id, Name, Email, Phone, Password,Code) VALUES ('', '$name', '$email', '$phone', '$hashedPassword','$code')";
                
                if(mysqli_query($conn,$query)){
                    echo"<div style='display:none;'>";
                    //Create an instance; passing `true` enables exceptions
                    header('location:AdminDash/adminDash.php');
                    $mail = new PHPMailer(true);

                    try {
                    //Server settings
                    $mail->SMTPDebug = SMTP::DEBUG_SERVER;                      //Enable verbose debug output
                    $mail->isSMTP();                                            //Send using SMTP
                    $mail->Host       = 'smtp.gmail.com';                     //Set the SMTP server to send through
                    $mail->SMTPAuth   = true;                                   //Enable SMTP authentication
                    $mail->Username   = 'rejuanasusmi02@example.com';                     //SMTP username
                    $mail->Password   = 'susmi2@@1';                               //SMTP password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;            //Enable implicit TLS encryption
                    $mail->Port       = 465;                                    //TCP port to connect to; use 587 if you have set `SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS`

                    //Recipients
                    $mail->setFrom('rejuanasusmi02@gmail.com');
                    $mail->addAddress($email); 

                     //Content
                    $mail->isHTML(true);                                  //Set email format to HTML
                    $mail->Subject = 'no reply';
                    $mail->Body    = 'Here is the varification link <b><a href="http://localhost/ArtsBlooms/Admin/?verification='.$code.'">http://localhost/ArtsBlooms/Admin/?verification='.$code.'</a></b>';
                    $mail->AltBody = 'This is the body in plain text for non-HTML mail clients';

                    $mail->send();
                    echo 'Message has been sent';
                    } catch (Exception $e) {
                       echo "Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
                    }
                    echo"</div>";
                    $msg="<div class='alert alert-info'>We've sent a varification link on your email</div>";
                }else{
                    $msg="<div class='alert alert-danger'>something went wrong</div>";
                }
            }else{
                $msg="<div class='alert alert-danger'>Password and Confirm Password do not match</div>";
            }
        }
        
    }
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="../CSS/adminRegNew.css">
</head>
<body>
    <div class="wrapper">
        <?php echo $msg;?>
        <form action="" method="post">
            <h1>Register</h1>
            <div class="input-box">
                <input type="text" name="name" placeholder="Name" value="<?php if(isset($_POST['submit'])){echo $name;}?>"required>
            </div>
            <div class="input-box">
                <input type="text" name="email" placeholder="Email" value="<?php if(isset($_POST['submit'])){echo $email;}?>" required>
            </div>
            <div class="input-box">
                <input type="phone" name="phone" placeholder="Phone" value="<?php if(isset($_POST['submit'])){echo $phone;}?>" required>
            </div>
            <div class="input-box">
                <input type="password" name="password" placeholder="Password" required>
            </div>
            <div class="input-box">
                <input type="password" name="confirm-pass" placeholder="Confirm-Password" required>
            </div>
            <!-- <div class="remember-forgot">
                <label><input type="checkbox">I agree with all terms</label>
                <a href="#">Already Have an Account</a>
            </div> -->
            <button type="submit" name="submit" class="btn">Sign Up</button>
            <div class="register-link">
                <p>Already have an account?
                <a href="#">Login</a></p>
            </div>
            <!-- <input type="submit" value="Login"> -->
       </form>
    </div>
</body>
</html>