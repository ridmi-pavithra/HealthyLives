<?php 
session_start();

require_once 'config.php';

// Check if the user is logged in
if (isset($_SESSION['login']) !== true) {
    // Redirect to login page 
    echo "<script>alert('Please Login before viewing this page');</script>";
    echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";


}

// Retrieve username from session
$username = $_SESSION['Username'];
?>


<!DOCTYPE html>

<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Profile</title>

    <link rel="icon" type="image/x-icon" href="../images/logo2.png">

    <script src="../js/myScript.js"></script>
    

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../styles/profile-styles.css">

    <style>
        .about-list li button{
            padding: 5px 20px;
            color:white;
            border-radius: 6px;
            border: 2px solid white;
            background-color: transparent;
        }

        .about-list li button:hover{
            color:orange;
            background-color: white;
        }
        
    </style>

</head>
<body>
    <?php include "header.php" ?>
    <div class="background-image">
        <div class="container">
            <br><br><br><br><br>
            <div class="profile-container">
                <?php 
                    echo "<h1>Hello ".$username." !</h1>"; 
                ?>
                <div class=profile-des>
                    <div class="profile-img">
                        <img src="../images/profile.png" alt="profile" width="200px">
                    </div>
                    <div class="profile-description">
                    <?php 
                        $sql = "SELECT userID, fullname, email, gender, DoB, bio, height, bmi  FROM  accounts WHERE username = '$username'";
                        $result1 = $conn->query($sql);
                        $profileData = array(); // Store fetched data in an array
                        if ($result1->num_rows > 0) {
                            while ($row=$result1->fetch_assoc()) {
                                $profileData[] = $row; // Store each row in the array
                                echo "<h2>Bio</h2>";
                                echo "<p> ".$row['bio']."</p>";
                            }
                        }

                        else {
                            echo "No data ";
                        } 
                    ?>
                    </div>
                </div>
                <hr>
                
                <div class="profile-about">
                    <h1>About</h1>
                    <ul class="about-list">
                    <?php 
                        foreach ($profileData as $row) {
                            echo "<li><b>Name</b>: ".$row['fullname']."</li>";
                            echo "<li><b>Gender</b>: ".$row['gender']."</li>";
                            echo "<li><b>Date of Birth</b>: ".$row['DoB']."</li>";
                            echo "<li><b>Email</b>: ".$row['email']."</li>";
                            echo "<li><b>Height(cm)</b>: ".$row['height']."</li>";
                            echo "<li><b>BMI</b>: ".$row['bmi']."</li><br><br>";
                            
                            echo "<li><a href= 'profile_php/update-about-details.php?userID=".$row["userID"]."'><button>Update Account Details</button></a></li><br>";
                            echo "<li><a href= '../php/change_password.php?userID=".$row["userID"]."'><button>Update Password</button></a></li>";
                        }

                        
                    ?> 
                    </ul>   
                
                    <br>
                
                    <h3>Weight Log</h3>

                    <table class="profile-table" id="weight-table">
                        <tr>
                            <th>Date</th>
                            <th>Value (kg)</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>
                        
                    <?php include 'profile_php/view-weight-table.php' ?>

                    </table> 
                
                    <br>
                    <div class="profile-form" id="weight-form">
                        <form action="profile_php/submit-add-weight.php" method="post">
                            <label for="prof-weight">Weight:&nbsp;&nbsp;</label>
                            <input type="number" name="prof-weight" id="prof-weight"><br>
                            <label for="updt-date">Date:&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</label>
                            <input type="date" name="updt-date" id="updt-date"><br>
                            <input type="submit" value="Add Data" id="weight-submit">
                        </form>
                    </div>

                </div>
                <hr>
                <div class="reminder-container">
                    
                    <h1>Reminders</h1>
                    
                    <table class="profile-table" id="reminder-table">
                        <tr>
                            <th>Title</th>
                            <th>Date</th>
                            <th>Time</th>
                            <th>Edit</th>
                            <th>Delete</th>
                        </tr>

                        <?php require 'profile_php/view-reminder-table.php' ?>
                       
                    </table> 
                    
                    <br>
                    <div class="profile-form" id="rem-form">
                        <form action="profile_php/submit-add-reminder.php" method="post">
                            <label for="rem-title">Title:&nbsp;&nbsp;</label>
                            <input type="text" name="rem-title" id="rem-title"><br>
                            <label for="rem-date">Date:&nbsp;&nbsp;</label>
                            <input type="date" name="rem-date" id="rem-date"><br>
                            <label for="rem-time">Time:&nbsp;</label>
                            <input type="time" name="rem-time" id="rem-time"><br>
                            &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                            <input type="submit" value="Add Reminder" id="rem-submit">
                        </form>
                    </div>
                </div>
                <br><br>
                &nbsp;&nbsp;<a href='logout.php'><button class="button" id="logout">Logout</button></a>
            </div>
            <br>
            <?php include "footer.php" ?>
        </div>
    </div>
</body>
</html>