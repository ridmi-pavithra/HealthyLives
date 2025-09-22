

<?php
// Including database connection file
include_once '../config.php';

//Check connection
if ($conn->connect_error) {
    die ("Connection failed: ". $conn->connect_error);
}
?>

<?php 
    /////// For Reminder Table

// Check if ID is set int he URL
if(isset($_GET['RemID'])) {
    $RemID = $_GET['RemID'];

    // Query to select item details based on ID
    $sql = "SELECT RemID, rem_title, rem_date, rem_time FROM reminder WHERE RemID = '$RemID'";
    
    $result = $conn->query($sql);
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display the form with reminder details
?>      
<br><br>
        <div class="updt-forms">
            <h2>Edit Reminder Record</h2>
            <form action="edit-reminder-record.php" method="post">
                <label>Record ID:</label><br>
                <input type="number" name="RemID" value="<?php echo $row['RemID']; ?>" readonly><br><br>
                <label>Reminder Title: </label><br>
                <input type="text" name="rem_title" value="<?php echo $row['rem_title']; ?>"><br><br>
                <label>Reminder Date: </label><br>
                <input type="date" name="rem_date" value="<?php echo $row['rem_date']; ?>"><br><br>
                <label>Reminder Time: </label><br>
                <input type="time" name="rem_time" value="<?php echo $row['rem_time']; ?>"><br><br>
                <input type="submit" name="update" value="Update">
            </form>
        </div>
<?php        
    } else {
        echo "No record found with ID: ". $RemID;
    }
} else {
    echo "ID not provided in the URL";
}

if (isset($_POST['update'])) {
    // retrieve the data
    $RemID = $_POST['RemID'];
    $title = $_POST['rem_title'];
    $date = $_POST['rem_date'];
    $time = $_POST['rem_time'];

    // update the db

    $sql = "update reminder set
            rem_title = '$title',
            rem_date = '$date',
            rem_time = '$time'
            where RemID = '$RemID'";

    if($conn->query($sql) === TRUE) {
        echo "records updated successfully!";
    }else {
        echo "Error updating record!". $conn->error;
    }
    header("Location: ../profile.php");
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

