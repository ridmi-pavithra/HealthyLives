<?php
// Including database connection file
include_once '../config.php';

//Check connection
if ($conn->connect_error) {
    die ("Connection failed: ". $conn->connect_error);
}
?>

<?php 

// Check if ID is set int he URL
if(isset($_GET['userID'])) {
    $userID = $_GET['userID'];

    // Query to select account details based on ID
    $sql = "SELECT * FROM accounts WHERE userID = '$userID'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
?> 
     
        <div class="updt-forms">
            <h2>Update Account Details</h2>
            <form action="update-about-details.php" method="post">
                <label>userID: </label><br>
                <input type="number" name="userID" value="<?php echo $row['userID']; ?>" readonly><br>
                <label>Name: </label><br>
                <input type="text" name="fullname" value="<?php echo $row['fullname']; ?>"><br>
                <label>Gender: </label><br>
                <input type="text" name="gender" value="<?php echo $row['gender']; ?>"><br>
                <label>Date of Birth: </label><br>
                <input type="text" name="DoB" value="<?php echo $row['DoB']; ?>"><br>
                <label>Email: </label><br>
                <input type="text" name="email" value="<?php echo $row['email']; ?>"><br>
                <label>Bio: </label><br>
                <textarea name="bio" cols="50" rows="7"><?php echo $row['bio']; ?></textarea><br><br>
                <label>Height(cm): </label><br>
                <input type="text" name="height" value="<?php echo $row['height']; ?>"><br>
                <label>BMI: </label><br>
                <input type="text" name="bmi" value="<?php echo $row['bmi']; ?>"><br><br>
                <input type="submit" name="update" value="Update" >
            </form>
        </div>
<?php        
    } else {
        echo "No record found with ID: ". $userID;
    }
} else {
    echo "ID not provided in the URL";
}

// Retrieve updated data from the database

if (isset($_POST['update'])) {

    $userID = $_POST['userID'];
    $fullname = $_POST['fullname'];
    $gender = $_POST['gender'];
    $DoB = $_POST['DoB'];
    $email = $_POST['email'];
    $bio = $_POST['bio'];
    $height = $_POST['height'];
    $bmi = $_POST['bmi'];

// Update the accounts table in the database

    $sql = "UPDATE accounts SET
            fullname = '$fullname',
            gender = '$gender',
            DoB = '$DoB',
            email = '$email',
            bio = '$bio',
            height = '$height',
            bmi = '$bmi'
            WHERE userID = '$userID'";

    if($conn->query($sql) === TRUE) {
        header("Location: ../profile.php");
        exit();

    }else {
        echo "Error updating record!". $conn->error;
    }
    
}

$conn->close();

?>

<style>
    h2 {
        text-align: center;
        font-family: Arial, Helvetica, sans-serif;
    }

    .updt-forms {
        display:block; 
        margin:auto; 
        width:40%; 
        background-color: #35bbca; 
        padding:30px;
        border-radius: 10px;
    }

    .updt-forms label {
        font-family: Arial, Helvetica, sans-serif;
    }

    input{
        width: 50%;
        padding: 5px 10px;
        margin: 8px 0;
        display: inline-block;
        border: 1px solid #ccc;
        border-radius: 4px;
        box-sizing: border-box;
    }

    input[type="submit"] {
        width: 100%;
        padding:5px 20px; 
        background-color: white;
        border: 2px solid black;
        border-radius: 6px;
        font-size: larger;
    }

    input[type="submit"]:hover {
        background-color: #217f8a;
        color: whitesmoke;
    }
</style>

