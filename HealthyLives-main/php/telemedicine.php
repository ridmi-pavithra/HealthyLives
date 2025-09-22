<?php 
session_start();

// Check if the user is logged in
if (isset($_SESSION['login']) !== true) {
    // Redirect to login page 
    echo "<script>alert('Please Login before viewing this page');</script>";
    echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";


}
?>

<?php
// Include the database connection file
require_once("config.php");

// Fetch data in descending order (latest entry first)
$sql = "SELECT * FROM consultation ORDER BY id DESC";

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Telemedicine</title>
    <link rel="icon" type="image/x-icon" href="images/logo2.png">


    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Nunito:ital,wght@0,200..1000;1,200..1000&display=swap" rel="stylesheet">
    
     <!--<link rel="stylesheet" href="../styles/telemedicine.css">-->

    <style>

    body {
        background-image: url('../images/tele-bg.jpg');
        background-size: cover;
        background-position: center;
    }
         
         
/* Style for container */
  
  .container {
    text-align: center;
  }
  
  /* Style for h2 */
  h2 {
    margin-top: 50px;
    font-size: 36px;
  }
  
  /* Style for add button */
  .add-button {
    text-decoration: none;
    color: #fff;
    background-color: #6dbad8;
    padding: 10px 20px;
    border-radius: 5px;
    transition: background-color 0.3s;
    font-size: 22px;
  }
  
  .add-button:hover {
    background-color: #478da6;
  }
  
  /* Style for card container */
  .card-container {
    display: flex;
    flex-wrap: wrap;
    justify-content: center;
  }
  
  /* Style for card */
  .card {
    border: 1px solid #ccc;
    border-radius: 5px;
    padding: 10px;
    margin: 10px;
    width: 500px;
    height: 500px;
    background-color: #fff;
    box-shadow: 0px 0px 10px 0px rgba(0, 0, 0, 0.1);
    transition: transform 0.3s, box-shadow 0.3s;
  }
  
  .card:hover {
    transform: translateY(-5px);
    box-shadow: 0px 5px 15px 0px rgba(0, 0, 0, 0.2);
  }
  .card h3 {
    margin-top: 10;
    font-size: 24px;
  }
  
  .card p {
    margin-bottom: 5px;
    font-size: 20px;
  }
  
  /* Style for edit button */
  .edit-button {
    text-decoration: none;
    color: #fff;
    background-color: #6dbad8;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background-color 0.3s;
    margin-top: 200%;
    margin-right: 10%;
    width: 120%;
    font-size: 18px;
  }
  
  .edit-button:hover {
    background-color: #478da6;
  }
  
  /* Style for delete button */
  .delete-button {
    text-decoration: none;
    color: #fff;
    background-color: #e74c3c;
    padding: 5px 10px;
    border-radius: 5px;
    transition: background-color 0.3s;
    margin-top: 200%;
    width: 120%;
    font-size: 18px;
  }
  
  .delete-button:hover {
    background-color: #c0392b;
  }
  
     </style>

</head>
<body>
    <?php include 'header.php'; ?>
	
    <br><br><br><br><br>
    <div class="container">
        <h2>TELEMEDICINE</h2>
        <p>
            <a href="telemedicine_php/add.php" class="add-button">Add New Booking</a>
        </p>
        
        <div class="card-container">
            <?php

        if ($result->num_rows > 0) {

            while ($row=$result->fetch_assoc()) {
                echo "<div class='card'>";
                echo "<h3>Name: ".$row['name']."</h3>";
                echo "<p>Email: ".$row['email']."</p>";
                echo "<p>Mobile: ".$row['mobile']."</p>";
                echo "<p>Description: ".$row['description']."</p>";
                echo "<p>Consultation Date: ".$row['consultation_date']."</p>";
                echo "<p>Consultation Time: ".$row['consultation_time']."</p>";
                echo "<div class='actions'>";
                echo "<a href='telemedicine_php/edit.php?id=".$row['id']."' class='edit-button'>Edit</a>";
                echo "<a href='telemedicine_php/delete.php?id=".$row['id']."' onClick=\"return confirm('Are you sure you want to delete?')\" class='delete-button'>Delete</a>";
                echo "</div>";
                echo "</div>";
            }
        }
            ?>
        </div>
    </div>


    
    
<?php include 'footer.php'; ?>

    
</body>
</html>
