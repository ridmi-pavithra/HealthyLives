<?php
require_once "../config.php";


// Deleting a record in WEIGHT TABLE

if (isset($_GET['WID'])) {
    $WID = $_GET['WID'];

    // Delete record from the database
    $sql = "DELETE FROM weight WHERE WID = $WID";

    if ($conn->query($sql) === TRUE) {
        echo "Record deleted successfully";
        
    } else {
        echo "Error deleting record: ". $conn->error;
        
    }

} else {
    echo "ID not provided in the URL";
}

header("Location: ../profile.php");


$conn->close();

?>