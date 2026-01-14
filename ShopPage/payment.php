<?php
include './../PHP/dbConnection.php';
include './../PHP/common_funtion.php';
session_start();

if (!isset($_SESSION['pro_id'])) {
    header('Location: buynow.php');
    exit();
 }
 $pay_id = $_SESSION['pro_id'];

?>
<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>ArtsBlooms</title>
	<link rel="stylesheet" type="text/css" href="payment.css">
	<style>
		*{
	padding:0;
	margin:0;
    box-sizing: border-box;
    font-family:sans-serif;
	}
header{
	width: 100vw;
	min-height: 100vh;
	background: white;
	font-size: 1.2rem;
	display: flex;
	justify-content: center;
	align-items: center;
}
.container{
	
	justify-content:space-between;
	align-items: flex-start;
	padding: 0.5rem 1.5rem;
    width: 750px;
    height: 500px;
    background-color: white;
    display: flex;
    border: 2px solid #1946ce;
}
.left{
	flex-basis: 50%;
}
.right{
	flex-basis: 50%;
}
form{
	padding: 1rem;
}

h3{
	margin-top: 1rem;
	color:#1946ce;
	}

form input[type="text"]{
	width: 100%;
	padding: 0.5rem 0.7rem;
	margin: 0.5rem 0;
	outline: none;
}

#zip{
	display: flex;
	margin-top: 0.5rem;
}
#zip select{
	padding: 0.5rem 0.7rem;
}


.selection{
    display: flex;
    justify-content: space-between;
    align-items: center;
}

.selection select{
    padding: 10px 20px;
}
input[type="submit"]{
	
	width: 100%;
	padding: 0.7rem 1.5rem;
	background: #1946ce;
	color: white;
	border: none;
	outline: none;
	margin-top: 1rem;
	cursor: pointer;
}

input[type="submit"]:hover{
	background: #1946ce;
}
button {
    font-size: 18px;
    font-weight: 400;
    color: #ffffff;
    padding: 14px 22px;
    border: none;
    background: #1946ce;
    border-radius: 6px;
    cursor: pointer;
    box-shadow: 0 5px 10px rgba(0, 0, 0, 0.1);
  }




	</style>
</head>
<body>
<header>
	<div class="container">
		<div class="left">
			<h3>BILLING ADDRESS</h3>
			<form>
				<!-- user_name -->
                <div class="form-group">
		            <label for="product_name" class="form-label">Product Name</label>
						<div class="form-control"><?php echo $p_name; ?></div>
				</div>
                
				<div class="form-group mt-3">
		            <label for="product_name" class="form-label">Product Name</label>
						<div class="form-control"><?php echo $p_name; ?></div>
				</div>

				<div class="form-group mt-3">
		            <label for="product_name" class="form-label">Product Name</label>
						<div class="form-control"><?php echo $p_name; ?></div>
				</div>
				
				City
				<input type="text" name="" placeholder="Enter City">
				<div id="zip">
					
					<label>
						State
						<select>
							<option>Choose State..</option>
							<option>Rajasthan</option>
							<option>Hariyana</option>
							<option>Uttar Pradesh</option>
							<option>Madhya Pradesh</option>
						</select>
					</label>
						
				</div>
			</form>
		</div>
		<div class="right">
			<h3>PAYMENT</h3>
			<form>
				Accepted Card <br>
				<a class=" " href="https://bd.visa.com/pay-with-visa/click-to-pay-with-visa.html"><img src="../img/card1.png" width="100"></a>
				<a class=" " href="https://bd.visa.com/pay-with-visa/click-to-pay-with-visa.html"><img src="../img/card2.png" width="50"></a>
				<br><br>
				<button><a class="" href="https://www.bkash.com/products-services/payment">Pay By bKash</a></button>
				<br><br>

				Credit card number
			<input type="text" name="" placeholder="Enter card number">
			<div class="third-row">
				<p>Date of Purchase</p>
				<div class="selection">
					<div class="date">
						<select name="months" id="months">
							<option value="Jan">Jan</option>
							<option value="Feb">Feb</option>
							<option value="Mar">Mar</option>
							<option value="Apr">Apr</option>
							<option value="May">May</option>
							<option value="Jun">Jun</option>
							<option value="Jul">Jul</option>
							<option value="Aug">Aug</option>
							<option value="Sep">Sep</option>
							<option value="Oct">Oct</option>
							<option value="Nov">Nov</option>
							<option value="Dec">Dec</option>
						  </select>
						  <select name="years" id="years">
							<option value="2024">2024</option>
							<option value="2025">2025</option>
							<option value="2026">2026</option>
							<option value="2027">2027</option>
							<option value="2028">2028</option>
							<option value="2029">2028</option>
						  </select>
					</div>
				</div>    
			</div>
			
			</form>
			<input type="submit" name="" value="Proceed to Checkout">
		</div>
	</div>
</header>
</body>
</html>