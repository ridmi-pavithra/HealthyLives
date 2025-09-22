<?php
// Start session to access session variables
session_start();

// Check if the user is logged in
if (!isset($_SESSION['Username'])) {
    // Redirect to login page or display an error message
    header('Location: ../login.php');
    exit();
}

include_once '../config.php';
?>

<?php
	
	$title = $_POST ["rem-title"];
	$date = $_POST ["rem-date"];
    $time = $_POST ["rem-time"];
    $username = $_SESSION['Username'];


	//attempt insert query execution
	$sql = "INSERT INTO reminder(rem_title, rem_date, rem_time, username) VALUES('$title', '$date', '$time', '$username')";

	//executes the sql query
	if (mysqli_query($conn,$sql)) {
		echo "<script>alert ('Records added successfully!!!')</script>";
		header("Location: ../profile.php");
	 	exit();
	}
	else {
		echo "<script>alert ('Error: could not ableto execute $sql')</script>";
	}

	
	$conn->close();

?>