<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Update Patient Details</title>
    
</head>
<body>

<?php
include_once '../config.php';
if ($conn->connect_error) {
    die ("Connection failed: ". $conn->connect_error);
}
?>

<?php 


 if(isset($_GET['apptID'])) {   
     $userID = $_GET['apptID']; 

    $sql = "DELETE FROM `appointment` WHERE apptID =  $userID";  

    if ($conn->query($sql) === TRUE) {
        echo "<script>alert('Record Deleted Succefully.');</script>";
        echo "<script>setTimeout(function(){window.location.href = '/src_htdocs/index.php';}, 0);</script>";

    } else {
        echo "Error deleting record: ". $conn->error;
    }

}

else {
    echo "ID not provided in the URL";
}



$conn->close();

?>

</body>
</html>
