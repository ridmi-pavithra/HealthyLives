<?php 
session_start();

$_SESSION['paying_for'] = "Health Checkup Package";


// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Check if the user is logged in
    if (isset($_SESSION['login']) !== true) {
        // Redirect to login page 
        echo "<script>alert('Please Login before purchasing packages');</script>";
        echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";
    }

    else {
        if(isset($_POST["pack-select"]) && !empty($_POST["pack-select"])) {
            // Retrieve the selected radio input value
            $price = $_POST["pack-select"];

            // Store the selected option in a session variable
            $_SESSION["pay_amount"] = $price;

            // Redirect the user to the payment page
            header("Location: payment.php");
            exit();
        } else {
            echo "<script>alert ('Please select an option before submitting.');</script>";
        }
        
    }
    

}


?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Health Checkup Packages</title>

    <link rel="icon" type="image/x-icon" href="../images/logo2.png">

    <script src="../js/myScript.js"></script>
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../styles/pack-styles.css">

</head>
<body>
    <?php include "header.php" ?>
    <div class="background-image">
        <div class="container">
            <br><br><br><br><br><br><br>
           <section class="packages-container">
                <div class="pack-intro">
                    <h1>Health Checkup Packages</h1>
                    
                    <div class="pack-description">
                        <p>The Health Checkup Packages service offered by Healthy Lives provides individuals with comprehensive assessments of their overall health status. These packages include a range of diagnostic tests, screenings, and consultations tailored to detect potential health issues early on and prevent future complications. Regular health checkups are crucial for maintaining optimal well-being as they enable individuals to monitor key health indicators, identify any underlying conditions, and take proactive steps towards better health. By availing these packages, users can gain valuable insights into their health status, empowering them to make informed decisions and prioritize their well-being. With the convenience and accessibility of Health Checkup Packages, individuals can take proactive measures to safeguard their health and lead fulfilling lives.</p>
                    </div>
                    <hr>
                    <div class="howto-pack">
                        <h2>Here's how to use it...</h2>
                        <p>After purchasing the health checkup packages, individuals can present the online receipt at designated branches of affiliated hospitals to undergo the scheduled checkups.</p>
                        <p>The hospitals are  the hospitals we work with: </p>
                        <ul style="list-style-type:disc;">
                            <li>Asiri Surgical Hospital </li>
                            <li>Lanka Hospitals </li>
                            <li>Nawaloka Hospitals</li>
                            <li>Durdans Hospital</li>
                            <li>Apollo Hospitals </li>
                        </ul>
                    </div>
                </div>
               
                <div>
                    <h2>Select a Package</h2>
                </div>
                <div class="pack-boxes">
                    <div class="pack-box" id="pack-box1">
                        <div><h3>Primary Health Check</h3></div>
                        <ul>
                            <li>Fasting Blood Sugar</li>
                            <li>Lipid Profile</li>
                            <li>Full Blood Count</li>
                            <li>E S R</li>
                            <li>S G P T</li>
                            <li>Urine Full Report</li>
                            <li>E C G</li>
                            <li>Vision Test</li>
                        </ul>
                        <li>Medical History, Examination & Review by a Medical Officer</li><br>

                        Price:<span id= "price-data"> LKR 5650</span><br>
                    </div>
                    <div class="pack-box" id="pack-box2">
                    <div><h3>Standard Health Check</h3></div>
                        <ul>
                            <li>Fasting Blood Sugar</li>
                            <li>Lipid Profile</li>
                            <li>Full Blood Count</li>
                            <li>E S R</li>
                            <li>S G P T</li>
                            <li>Urine Full Report</li>
                            <li>E C G</li>
                            <li>Vision Test</li>
                        </ul>
                        <li>Medical History, Examination & Review by a Medical Officer</li><br>

                        Price: <span id= "price-data">LKR 12950</span><br>
                    </div>
                    <div class="pack-box" id="pack-box3">
                    <div><h3>Whole Body Check</h3></div>
                        <ul>
                            <li>Fasting Blood Sugar</li>
                            <li>Lipid Profile</li>
                            <li>Full Blood Count</li>
                            <li>E S R</li>
                            <li>S G P T</li>
                            <li>Urine Full Report</li>
                            <li>E C G</li>
                            <li>Vision Test</li>
                        </ul>
                        <li>Medical History, Examination & Review by a Medical Officer</li><br>

                        Price: <span id= "price-data">LKR 24750</span><br>
                    </div><br>
                    <form action="packages.php" method="post" class="package-select" style="font-size:larger; font-weight:bolder;">
                        <input type="radio" name="pack-select" value="5650"><label for="pack-price" >Primary Health Check&nbsp;&nbsp;&nbsp&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="radio" name="pack-select" value="12950"><label for="pack-price" >Standard Health Check&nbsp;&nbsp;&nbsp&nbsp;&nbsp;&nbsp;&nbsp;</label>
                        <input type="radio" name="pack-select" value="24750"><label for="pack-price" >Whole Body Check</label><br><br>
                        <input type="submit" value="Buy Now" style="color:aliceblue; background-color:#013042; width:100%; border: 2px solid white; border-radius:10px; padding:10px 0; font-size:larger;">
                    </form>
                </div>
                <br><br>
		   </section>
            <br>
            <?php include "footer.php" ?>
        </div>
    </div>
</body>