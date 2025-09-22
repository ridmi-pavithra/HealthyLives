

<?php
// Including database connection file
include_once '../config.php';

//Check connection
if ($conn->connect_error) {
    die ("Connection failed: ". $conn->connect_error);
}

?>


<?php 
// For Weight log Table

    // Check if ID is set int he URL
    if(isset($_GET['WID'])) {
        $WID = $_GET['WID'];

   

   // Query to select item details based on ID
   $sql = "SELECT WID, u_date, w_value FROM weight WHERE WID = '$WID'";

   $result = $conn->query($sql);


    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        // Display the form with weight details
?>
<br><br>

        <div class="updt-forms">
            <h2>Edit Weight Record</h2>
            <form method="post" action="edit-weight-record.php">
                <label>Record ID:</label><br>
                <input type="number" name="WID" value="<?php echo $row['WID']; ?>" readonly><br>
                <label>Date: </label><br>
                <input type="date" name="u_date" value="<?php echo $row['u_date']; ?>"><br><br>
                <label>Weight(kg): </label><br>
                <input type="text" name="w_value" value="<?php echo $row['w_value']; ?>">
                <br><br>
                <input type="submit" name="update" value="Update">
            </form>
        </div>
<?php        
    } else {
        echo "No record found with ID: ". $WID;
    }
} 

if (isset($_POST['update'])) {
    // retrieve the data
    $WID = $_POST['WID'];
    $weight = $_POST['w_value'];
    $date = $_POST['u_date'];

    // update the db

    $sql = "UPDATE weight SET
            w_value = '$weight',
            u_date = '$date'
            WHERE WID = '$WID'";

    if($conn->query($sql) === TRUE) {
        echo "Record updated successfully!";
        header("Location: ../profile.php");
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
