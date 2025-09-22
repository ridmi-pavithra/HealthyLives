<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    
    <!--Link style sheet-->
    <link rel="stylesheet" href="../styles/Login&Signup.css">

    <!--js function to check passwork-->
    <script>

    //check passwords
    function checkPassword(event){

     //get values of password field and confrim password field.   
	let password=document.getElementById("pwd1").value;
	let cnfrmpassword=document.getElementById("pwd2").value;


	if(password !== cnfrmpassword)
	{
		document.getElementById('PWmatch').innerHTML = "Passwords are not match";//display error message.
        
        // Prevent the form from submitting
        event.preventDefault();
	}
	else{
		//Clear error message if password is match.
		document.getElementById('PWmatch').innerHTML = "";

	}
}
    </script>

</head>

<body>

    <!--Include Header-->
    <?php include 'header.php';?>
    <!--?php require 'signup_Details_Insert.php'; ?-->
    
<div class="Login&SignupContent">
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />
        <br />

<fieldset class="fieldset1">

    <!--Signin Form-->      
    <form id="yourFormSubmit" method="POST" action="signup_Details_Insert.php">
        <h2>Create an account</h2>

        <div id="inputDiv">
            <b class="textQ" >-------UserName-------</b><br>
            <input class="txt" type="text" name="username" placeholder="  Enter Username" required><br>
            <b class="textQ">-------Full Name-------</b><br>
            <input class="txt" type="text" name="fullname" placeholder="  Enter Full Name" required><br>
            <b class="textQ" >-------Email-------</b><br>
            <input class="txt" type="email" name="email" placeholder="  Enter Email" required><br>
            <b class="textQ">-------Password-------</b><br>
            <input class="txt" type="password" name="password" placeholder="  Enter Password (8 digit number)" required id="pwd1" pattern="[0-9]{8}" title="password is not strong . password should at least 8 digits"><br>
            <b class="textQ" >-------Confrim Password-------</b><br>
            <input class="txt" type="password" name="confpassword" placeholder="  Confirm password" required id="pwd2"><br>
            <p id="PWmatch" style="color:red"></P>
            <input id="submit" type="submit" name="createBtn" value="CREATE ACCOUNT" onclick="checkPassword(event)"><br>
        </div>
    </form>



    <div id="condition">
        By clicking create account button, you agree to our <a href="../html/terms.html">Terms and conditions</a> and have read and acknowledge the <a href="../html/privacy.html">Privacy and cookies policy</a>
    </div>


</fieldset>

<div class="loginOrsignup">
    already have an account?
    <a href="login.php">Log in</a>
</div>

</div>
    <br>
    <br>
    <footer>
        <!-- Footer content goes here -->
        <?php include 'footer.php' ?>
    </footer>
</body>
</html>
