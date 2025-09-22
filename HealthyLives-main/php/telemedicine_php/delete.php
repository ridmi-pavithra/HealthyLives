<?php
// Include the database connection file
require_once("../config.php");

// Get id parameter value from URL
$id = $_GET['id'];

// Delete row from the database table
$sql="DELETE FROM consultation WHERE id = $id";

$result = $conn->query($sql);

// Check if deletion was successful
if ($result) {
    // Redirect to the main display page (index.php in our case)
    header("Location:../telemedicine.php");
} else {
    // Display an error message if deletion fails
    echo "<p><font color='red'>Error occurred while deleting consultation.</font></p>";
    echo "<br/><a href='../telemedicine.php'>Go Back</a>";
}
?>
