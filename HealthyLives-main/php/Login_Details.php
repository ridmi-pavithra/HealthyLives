<?php 
session_start();

require 'config.php';

$CheckUname=$_POST["checkusername"];
$CheckPword=$_POST["checkpassword"];



if(empty($CheckUname)||empty($CheckPword))
{
    echo "<script>alert ('Username and password are required')</script>";
}
else{
    $sql="SELECT * FROM accounts WHERE username='$CheckUname'";//  from database.

    $result=$conn->query($sql);  //$result=mysqli_query($con,$sql);

    if($result -> num_rows > 0)
    {
        $row=mysqli_fetch_assoc($result);//fatch single row
        
        $encrptPwordFromDB=$row['password'];

        if (!$result) {
            // Check for errors
            echo "Error: " . $conn->error;
        }  else 
        {
            if(password_verify($CheckPword, $encrptPwordFromDB)) {

                echo "<script>alert ('Login Successfully.')</script>";

                if(isset($_POST['RememberMe'])) {
                    setcookie('username', $_POST['checkusername'], time() + (24*3600*30), "/");
                    setcookie('password', $_POST['checkpassword'], time() + (24*3600*30), "/");
                }
                
                $_SESSION["login"] = true;
                $_SESSION["Username"]=$_POST["checkusername"];

                if($_SESSION["Username"] == "Admin"){
                    echo "<script>setTimeout(function(){window.location.href = 'admin_dashboard_php/manage_diseases.php';}, 1000);</script>";//redirect to admin page after 1 second.
                } else {
                    echo "<script>setTimeout(function(){window.location.href = 'profile.php';}, 1000);</script>";//redirect to profile page after 1 second.

                }

            }
            else{
                echo "<script>alert ('Password is invalid!!!.')</script>";
                echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 1000);</script>";
            }
        }
    }
    else{
        echo "<script>alert ('Username is invalid!!!.')</script>";
        echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 1000);</script>";
    }



}

$conn->close();
?>
