


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    
    <!--Link Style sheet-->
    <link rel="stylesheet" href="../styles/Login&Signup.css">

</head>
<body>
    <!--Include Header-->
    <?php include 'header.php'?>
    
<div class="Login&SignupContent">
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <fieldset class="fieldset1">

            <h4>Welcome Back...</h4>
            <h2>Log in to your account</h2>
            <br />
            
            <form method="POST" action="Login_Details.php">
                <div id="inputDiv">
                    <b class="textQ">-------UserName-------</b><br>
                    <input class="txt" type="text" placeholder="   username" name="checkusername" required><br>
                    <br>
                    <b class="textQ">-------Password-------</b><br>
                    <input class="txt" type="password" placeholder="   password" name="checkpassword" required><br>
                     
                    <div id="RememberAndForgot">
                    <input type="checkbox" name="RememberMe">
                    <label for="RememberMe">Remember Me</label>
                    &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
                    <a href="">Forgot password?</a><br>
                    </div>
                    <br>
                    <br />
            
                    <input id="submit" type="submit" value="LOG IN"><br>
                </div>
            </form>
            
            </fieldset>
            <div class="loginOrsignup">
                Don't have an account?
                <a href="Signup.php" >Sign up</a>
            </div>
    <br>
    <br>
</div>
    <footer>
        <!-- include Footer -->
        <?php include 'footer.php'?>
    </footer>
</body>
</html>
