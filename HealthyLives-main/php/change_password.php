

<?php
session_start();


require 'config.php';

if(isset($_POST['change_password'])) {
    
    $username = $_SESSION['Username']; 

    // Fetch the current password of the user from the database
    $sql = "SELECT password FROM accounts WHERE username = '$username'";

    $result = $conn->query($sql);

    if($result->num_rows == 1) {

        $row = $result->fetch_assoc();

        $currentpassword = $row['password'];//read

        $getcurrentpassword= $_POST['current_password'];

        $newpassword = $_POST['new_password'];

        $confirm_password = $_POST['confirm_new_password'];

        
        if(password_verify($getcurrentpassword, $currentpassword)) {
           
            if($newpassword === $confirm_password) {
                // Hash the new password
                $new_hashed_password = password_hash($newpassword, PASSWORD_DEFAULT);

                // Update the password in the database
                $change_sql = "UPDATE accounts SET password = '$new_hashed_password' WHERE username = '$username'";

                if($conn->query($change_sql)) {

                    echo"<script>alert ('Password updated successfully.')</script>";
                    echo "<script>setTimeout(function(){window.location.href = 'login.php';}, 0);</script>";
                    

                } else {

                    echo "changing password error: " . $conn->error;
                }

            } 
            else 
            {
                echo "<script>alert ('ypur new password and confirm password do not match')</script>";
            }
        } 
        else
        {
            
            echo "<script>alert ('you entered incorrect current password')</script>";   
        }
    } 

    $conn->close();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Change Password</title>
</head>
<body>
    <h2>Change Password</h2>
    <form method="POST" action="change_password.php">
        <label for="current_password">Current Password:</label><br>
        <input type="password" id="current_password" name="current_password" required><br><br>

        <label for="new_password">New Password:</label><br>
        <input type="password" id="new_password" name="new_password" required><br><br>

        <label for="confirm_new_password">Confirm New Password:</label><br>
        <input type="password" id="confirm_new_password" name="confirm_new_password" required><br><br>

        <input type="submit" name="change_password" value="Change Password">
    </form>
</body>
</html>
