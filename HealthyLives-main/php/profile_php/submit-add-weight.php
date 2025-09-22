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
	
	$weight = $_POST ["prof-weight"];
	$date = $_POST ["updt-date"];
    $username = $_SESSION['Username'];

	// Attempt insert query execution with prepared statement
	$sql = "INSERT INTO weight (u_date, w_value, username) VALUES ('$date', '$weight', '$username')";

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