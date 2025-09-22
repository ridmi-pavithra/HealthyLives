<?php 
session_start();

require_once 'config.php';


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    $amount = $_POST["amount"];
	
	$_SESSION['paying_for'] = "Donation";

    $_SESSION["pay_amount"] = $amount;

    header("Location: payment.php");
    exit(); 
}

?>

<!DOCTYPE html>
<html>

<head>
	<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Donation</title>

    <link rel="icon" type="image/x-icon" href="../images/logo2.png">

    <script src="../js/Donation.js"></script>
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../styles/Donation.css">

</head>

<body id="donation-body">


    <?php include 'header.php' ?>
	
	<br><br><br><br><br>
    
	
	<!--donation-->
	
	<img src="../images/D4.jpg" alt="This is a image of donation">
	
	
	<h1>Donate and Save Other Valuable Life..!</h1>
	<p><h3>Support Our Mission: Donate Today!!!</h3></p>

	<p>At Diet Planning and Health Check-up System, we are committed to providing exceptional care to every patient, 
		advancing medical research, and improving the health and well-being of our community. Your generous support helps us 
		continue this vital work and make a difference in the lives of those we serve.</p>

	<p><h4>Why Donate?</h4></p>

	<p>Your donation enables us to:</p>
	<ol>
		<li>Provide state-of-the-art medical treatment and compassionate care to patients in need.</li>
		<li>Support groundbreaking research that leads to medical breakthroughs and improves treatment options.</li>
		<li>Invest in cutting-edge technology and equipment to enhance patient outcomes and safety.</li>
		<li>Expand access to healthcare services and community outreach programs for underserved populations.</li>
		<li>Train the next generation of healthcare professionals through education and mentorship programs.</li>

	</ol>

		
	<p><h4>Your donation is secure. Please fill out the form below to make your contribution.</h4></p>
		
		
	<div class="don-container">
		<p>Select gift frequency</p>
		<div class="time">
			<span>Monthly</span>
			<span>One-Time</span>
		</div>
		
		<p>Select amount</p>
		<div class="value">
			<span class="money">Rs.100</span>
			<span class="money">Rs.500</span>
			<span class="money">Rs.1000</span>
		</div>
		
			<form action="donation.php" method="post">
                <label for="amount">Enter donate amount</label>
                <input type="number" id="amount" min="1" name="amount" placeholder="Enter amount" required><br>
				<input type="submit" id="submit" value="Submit">
            </form>
            <button id="donateBtn" onclick="validateDonateAmount()">Enter</button>
            <div id="message"></div>
	
	
	<div class="confirm">
		<input type="checkbox" name="" id="">
		<span>Yes'll generously add Rs.100 each month to cover the transtraction</span>
	</div>

	
	<div class="input">
		<div class="input-box">
			<span class="details">First Name</span>
			<input type="text" placeholder="First Name" name="fname" required><br><br>
		</div>
					
		<div class="input-box">
			<span class="details">Last Name</span>
			<input type="text" placeholder="Last Name" name="lname" required><br><br>
		</div>
					
		<div class="input-box">
			<span class="details">Email</span>
			<input type="text" placeholder="Email" name="email" required><br><br>
		</div>
					
		<div class="input-box">
			<span class="details">Telephone Number</span>
			<input type="text" placeholder="Telephone Number" name="phone" required><br><br>
		</div>
		
	</div>
	
	<p>Give in honor to another person</p>
	
	<a href="payment.php"><button>Donate Now</button></a>
	
	</div>
	
	<br><br><br>

    <?php include 'footer.php' ?>
   


	</body>
	
</html>