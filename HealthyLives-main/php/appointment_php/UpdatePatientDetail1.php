<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient Details</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .container {
            max-width: 400px;
            margin: 20px auto;
            padding: 20px;
            border: 1px solid #ccc;
            border-radius: 5px;
            background-color: #f0f8ff; /* Light blue */
        }
        input[type="text"],
        input[type="number"],
        input[type="email"],
        input[type="tel"],
        input[type="date"],
        input[type="time"],
        textarea,
        select {
            width: 100%;
            padding: 10px;
            margin-bottom: 10px;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-sizing: border-box;
        }
        input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #45a049;
        }
    </style>
</head>
<body>

<?php
include_once '../config.php';
if ($conn->connect_error) {
    die ("Connection failed: ". $conn->connect_error);
}
?>

<?php 

// Check if ID is set int he URL
if(isset($_GET['apptID'])) {
    $apptID = $_GET['apptID'];

    
    $sql = "SELECT * FROM appointment WHERE apptID = '$apptID'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
?> 

<div class="container">
    <form action="UpdatePatientDetail1.php" method="post">
        <label>Appointment ID:</label>
        <input type="text" id="ID" name="apptID" value="<?php echo $row['apptID']; ?>" readonly><br><br>
        <label>Doctor Name:</label>
        <input type="text" id="Doctor name" name="sDoctorname" value="<?php echo $row['docName']; ?>" required><br><br>
        <label>Patient Name:</label>
        <input type="text" id="name" name="sname" value="<?php echo $row['patient_name']; ?>" required><br><br>
        <label>Age:</label>
        <input type="number" id="age" name="sage" value="<?php echo $row['age']; ?>" required><br><br>
        <label>Hospital:</label>
        <input type="text" id="Hospital" name="sHospital" value="<?php echo $row['hospital']; ?>" required><br><br>  
        <label>Mobile Number:</label>
        <input type="tel" id="phone" name="sphone" value="<?php echo $row['mobile']; ?>" required><br><br>
        <label>Preferred Date:</label>
        <input type="date" id="date" name="sdate" value="<?php echo $row['apptDate']; ?>" required><br><br>
        <label>Preferred Time:</label>
        <input type="time" id="time" name="stime" value="<?php echo $row['apptTime']; ?>" required><br><br>
        <label>Reason for Appointment:</label>
        <textarea id="reason" name="sreason"><?php echo $row['apptReason']; ?></textarea><br><br>
        <input type="submit" value="Update" name="update">
    </form>
</div>
<?php        
    } else {
        echo "No record found for the specified appointment ID.";
    }
 }

if (isset($_POST['update'])) {

    $apptID = $_POST["apptID"];
    $DOCN = $_POST["sDoctorname"];
    $DOCNA = $_POST["sname"];
    $DOCA = $_POST["sage"];
    $DOCH = $_POST["sHospital"];
    $DOCP = $_POST["sphone"];
    $DOCDA = $_POST["sdate"];
    $DOCTI = $_POST["stime"];
    $DOCRE= $_POST["sreason"];
    

// Update the appointment table in the datbase

    $sql = "UPDATE `appointment` SET `patient_name`='$DOCNA',`age`='$DOCA',`mobile`='$DOCP',
    `docName`='$DOCN',`hospital`='$DOCH',`apptDate`='$DOCDA',
    `apptTime`='$DOCTI',`apptReason`='$DOCRE' WHERE apptID = '$apptID'";  

    if($conn->query($sql) === TRUE) {
       header("Location: readDoctor.php");
        exit();

    }else {
        echo "Error updating record!". $conn->error;
    }
    
}


$conn->close();

?>

</body>
</html>
