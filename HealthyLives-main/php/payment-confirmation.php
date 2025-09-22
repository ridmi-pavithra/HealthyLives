<?php 
    
    session_start();

    require_once 'config.php';
    
    // Retrieve information from URL parameters
    $payID = $_GET['payID'];
?>

<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment Confirmation</title>

    <link rel="icon" type="image/x-icon" href="../images/logo2.png">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../styles/payment.css">

</head>

<body class="receipt">
    
    <div class="receipt-container" style="font-size: larger;">
        
        <h1>Payment Confirmation</h1>
        <?php
        $sql = "SELECT * FROM  payment WHERE payID = '$payID'";
        
        $result = $conn->query($sql);
        
        if ($result->num_rows > 0) {
            //Output table data of each row
            while ($row=$result->fetch_assoc()) {
                echo "<p>Thank you for your payment,&nbsp; <b>".$row['name']."</b>,</p>";
                echo "<p>Your payment for &nbsp;<b>".$row['paying_for']." </b>has been confirmed.</p>";
                echo "<p>Amount paid:<b> LKR &nbsp;".$row['pay_amount']."</b></p>";
                echo "<p>Payment time: &nbsp;<b>".$row['paymentDateTime']."</b></p>";
                echo "<p>A receipt will be sent to &nbsp;<b>".$row['email']."</b>&nbsp shortly.</p><br>";
            }
        } 

        else {
            echo "No data ";
        }
        ?>
        <a href="../index.php"><button class="button">Go Back to Home</button></a>
    </div>
    
</body>
