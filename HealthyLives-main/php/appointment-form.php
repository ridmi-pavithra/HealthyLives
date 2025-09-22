
<?php
    session_start();

    require 'config.php';

    // Check if the user is logged in
    if (isset($_SESSION['login']) !== true) {
        // Redirect to login page 
        echo "<script>alert('Please Login before viewing this page');</script>";
        echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";

    }   else  {
        $_SESSION['pay_amount'] = "2500";
        $_SESSION['paying_for'] = "Doctor Appointment";
    }

        
?>
<!DOCTYPE html>

<html>
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Doctor Appointment</title>
    <link rel="stylesheet" href="../styles/styles.css">
    <link rel="stylesheet" href="../styles/appointment-form.css">
</head>
    
    
<body id="appt-form-body">
    <?php include 'header.php'; ?>

    <br><br><br> <br> <br><br><br> <br>
    <h1>Doctor appointment</h1>
<fieldset style="background-color:orange;">
    <div class="container">
        <form action="appointment_php/insertDoctor.php" method="post">
            <label>Doctor Name:</label>
            <input type="text" id="Doctor name" name="sDoctorname" required><br><br>
            <br><br><label>Patient Name:</label>
            <input type="text" id="name" name="sname" required><br><br>
            <label>Age:</label>
            <input type="number" id="age" name="sage" required><br><br>
            <label>Gender:</label>
            <select id="gender" name="sgender" required>
                <option value="">Select Gender</option>
                <option value="male">Male</option>
                <option value="female">Female</option>
                <option value="other">Other</option>
                </select>
            <br><br><br><label>Hospital:</label>
            <input type="text" id="Hospital" name="sHospital" required><br><br>
            <label >Mobile Number:</label>
            <input type="tel" id="phone" name="sphone" required><br><br><br><br>
            <label >Preferred Date:</label>
            <input type="date" id="date" name="sdate" required><br><br><br><br>
            <label >Preferred Time:</label>
            <input type="time" id="time" name="stime" required><br><br><br><br>
            <label >Reason for Appointment:</label>
            <textarea id="reason" name="sreason"></textarea><br><br><br><br>
            <button type="submit">Submit Appointment</button><br><br>

        </form>
    </div>
</fieldset>

<a href="appointment_php/readDoctor.php"><button>View form data</button></a>


<!--doctor appointment end-->
<br><br><br><br><br><br>
<?php include 'footer.php'; ?>



</body>
</html>