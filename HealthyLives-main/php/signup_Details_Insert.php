<?php

require 'config.php';//connect

$Uname=$_POST["username"];
$Fname=$_POST["fullname"];
$Email=$_POST["email"];
$Password=$_POST["password"];
$encrptPassword=password_hash($Password, PASSWORD_BCRYPT);
$cnfmPassword=$_POST["confpassword"];

//check is there any empty fields.
if(empty($Uname)||empty($Fname)||empty($Email)||empty($Password)||empty($cnfmPassword))
{
    echo "<script>alert ('All the fields are required')</script>";
}
else{
    $sql="SELECT * FROM accounts WHERE username='$Uname' or email='$Email'"; //read data from account table

    $result=$conn->query($sql);

    if($result -> num_rows > 0)
    {
        echo "<script>alert ('This username or email has already taken.')</script>";

        header("location: ../php/Signup.php");
    }
    else{
        $sql="INSERT INTO accounts (username, fullname, email, password) VALUE ('$Uname','$Fname','$Email','$encrptPassword')";

          if($conn->query($sql))
          {
                echo "<script>alert ('successfully created the account')</script>";
                echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 1000);</script>";//redirect to login page after 1 second.
          }
          else{
                echo "Error".$conn->error;
          }
    }
}

$conn->close();

?>