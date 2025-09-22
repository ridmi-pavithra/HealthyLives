<?php
//Start session
session_start();

//Unset all session variables
$_SESSION = array();

// Destroy the session
session_destroy();

// Redirect to login page
echo "<script>alert ('Successfully Logged out');</script>";
//header("Location: login.php");
echo "<script>setTimeout(function(){window.location.href = 'profile.php';}, 1000);</script>";

exit();

?>