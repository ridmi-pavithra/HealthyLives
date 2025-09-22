<?php
// Include the database connection file
require_once("../config.php");

if (isset($_POST['update'])) {
    // Escape special characters in strings for use in SQL statement
    $id =  $_POST['id'];
    $name = $_POST['name'];
    $email =  $_POST['email'];
    $mobile =  $_POST['mobile'];
    $description =  $_POST['description'];
    $consultation_date =  $_POST['consultation_date'];
    $consultation_time =  $_POST['consultation_time'];

    // Check for empty fields
    if (empty($name) || empty($email) || empty($mobile) || empty($description) || empty($consultation_date) || empty($consultation_time)) {
        echo "<font color='red'>Please fill in all fields.</font><br/>";
        echo "<br/><a href='javascript:self.history.back();'>Go Back</a>";
    } else {
        // Update the database table
        $sql="UPDATE consultation SET 
                                          `name` = '$name',
                                          `email` = '$email',
                                          `mobile` = '$mobile',
                                          `description` = '$description',
                                          `consultation_date` = '$consultation_date',
                                          `consultation_time` = '$consultation_time'
                                          WHERE `id` = $id";

        $result = $conn->query($sql);


        // Display success message
        if ($result) {
            echo "<p><font color='green'>Consultation updated successfully!</font></p>";
            echo "<a href='../telemedicine.php'>View Consultations</a>";
        } else {
            echo "<p><font color='red'>Error occurred while updating consultation.</font></p>";
            echo "<br/><a href='javascript:self.history.back();'>Go Back</a>";
        }
    }
}
?>
