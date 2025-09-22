<!DOCTYPE html>
<html>
<head>
    <title>Add Data</title>
</head>
<body>
<?php
// Include the database connection file
require_once("../config.php");

if (isset($_POST['submit'])) {
    // Escape special characters in strings for use in SQL statement
    $name = $_POST['name'];
    $email = $_POST['email'];
    $mobile =  $_POST['mobile'];
    $description =  $_POST['description'];
    $consultation_date =  $_POST['consultation_date'];
    $consultation_time = $_POST['consultation_time'];
    
    // Check for empty fields
    if (empty($name) || empty($email) || empty($mobile) || empty($description) || empty($consultation_date) || empty($consultation_time)) {
        echo "<font color='red'>Please fill in all fields.</font><br/>";
        echo "<br/><a href='javascript:self.history.back();'>Go Back</a>";
    } else { 
        // If all the fields are filled (not empty) 

        // Insert data into the database
        $sql= "INSERT INTO consultation (`name`, `email`, `mobile`, `description`, `consultation_date`, `consultation_time`) 
                                         VALUES ('$name', '$email', '$mobile', '$description', '$consultation_date', '$consultation_time')";
        
        $result = $conn->query($sql);

        // Display success message
        if ($result) {
            echo "<p><font color='green'>Consultation booked successfully!</font></p>";
            echo "<a href='../telemedicine.php'>View Consultations</a>";
        } else {
            echo "<p><font color='red'>Error occurred while booking consultation.</font></p>";
            echo "<br/><a href='javascript:self.history.back();'>Go Back</a>";
        }
    }
}
?>
</body>
</html>
