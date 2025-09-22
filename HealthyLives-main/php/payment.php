<?php
session_start();
require_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    if (isset($_SESSION['Username'])) {
        $name = $_SESSION['Username'];
    } else {
        $name = $_POST['pay-name'];
    }


    // Other session varibles
    $paymentDateTime = date("Y-m-d H:i:s");
    $paying_for = $_SESSION['paying_for'];
    $pay_amount = $_SESSION['pay_amount'];

    $sql = "INSERT INTO payment (name, paying_for, pay_amount, email, paymentDateTime) VALUES ('$name', '$paying_for', '$pay_amount', '$email', '$paymentDateTime')";


    if ($conn->query($sql) === TRUE) {
        // Retrieve the ID of the last inserted record
        $payID = $conn->insert_id;

        $conn->close();

        header("location: payment-confirmation.php?payID=$payID");
        exit();

    } else {
        echo "<script>alert('Payment Unsuccessful')</script>";
    }

}  

?>


<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Payment</title>

    <link rel="icon" type="image/x-icon" href="../images/logo2.png">

    <script src="../js/myScript.js"></script>
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../styles/payment.css">

</head>

<body>

    <?php include "header.php" ?>

    <div class="payment-bg">
        <div class="payment-container">
            <form action="payment.php" method="post">
                <h1>Payment</h1>
                <div class="payment-form">
                    <div class="form-group">
                        <label for="pay-method">Payment methods allowed</label><br>
                        <div id=pay-methods>
                            <button class="pay-btn"><img src="../images/visa.png" alt="visa card"></button>
                            <button class="pay-btn"><img src="../images/master.png" alt="mastercard card"></button>
                            <button class="pay-btn"><img src="../images/paypal.png" alt="paypal card"></button>
                        </div>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="pay-name">Card holder name</label><br>
                        <input type="text" name="pay-name" id="pay-name" placeholder="eg. M G John" required><br>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="card-number">Card number</label><br>
                        <input type="text" name="card-number" id="card-number" placeholder="XXXX XXXX XXXX XXXX" required>
                    </div>
                    <br>
                    <div class="form-group" id="exp-cvv">
                        <label for="exp-date">Exp date</label><br>
                        <input type="text" name="exp-date" id="exp-date" placeholder="eg. 08/25" required>
                        <label for="cvv">CVV</label><br>
                        <input type="number" name="cvv" id="cvv" placeholder="eg. 123" required>
                    </div>
                    <br>
                    <div class="form-group">
                        <label for="email">Email</label><br>
                        <input type="email" name="email" id="email" placeholder="eg. john34@hotmail.com" required>
                    </div><br>
                    <div class="form-group">
                        <button type="submit" class="button">Submit</button>
                    </div>
                </div>
            </form>

            
        </div>
    </div>
    

    <?php include "footer.php" ?>

</body>       

</html>
