<?php
require '../config.php';
?>
<fieldset>
    <form action="readDoctor.php" method="POST">
    ENTER YOUR NAME:
    <input type="text" name="name"><br><br>
    ENTER YOUR MOBILE NUMBER:
    <input type="text" name="mobile"><br><br>
    <input type="submit" name="submit" value="Submit"><br>
    </form>
</fieldset>

<?php

if(isset($_POST['submit']))
{
$name=$_POST['name'];
$mobile=$_POST['mobile'];

$sql = "SELECT * FROM appointment WHERE patient_name='$name' && mobile='$mobile'";

$result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        
        while ($row=$result->fetch_assoc()) {
            echo "<br>Doctor Name: {$row["docName"]} <br>";
            echo "Appointment ID :{$row["apptID"]}<br>";
            echo "Patient Name :{$row["patient_name"]}<br>";
            echo "Age :{$row["age"]}<br>"; 
            echo "Hopital Name :{$row["hospital"]}<br>"; 
            echo "Mobile :{$row["mobile"]}<br>"; 
            echo "Appointment Date :{$row["apptDate"]}<br>";
            echo "Appointment Time :{$row["apptTime"]}<br>";

            echo "<br><br><a href='UpdatePatientDetail1.php?apptID=".$row["apptID"]."'><button>Update Details</button></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";
            echo "<a href='DeletePatientDetail.php?apptID=".$row["apptID"]."'><button>Cancel Appointment</button></a><br><br>";
            


        }
            
    } else {
        echo "No result found. Please try again.";
    }
} 
$conn->close();
?>
<br><br>
<a href="../payment.php"><button>Confirm and Proceed to Payment</button></a>










