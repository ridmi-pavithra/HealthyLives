
<?php
require '../config.php';
?>

<!DOCTYPE html>
<html>
<head>
    <title>edit</title>
    <style>
       body{
        background-color:pink;
       } 
       fieldset{
        background-color:white;
        border-radius:10px;
        border-color:white;
        margin:auto;
        width: 600px;
        padding:15px;
        padding-left:110px;
       }

       input{
        width: 500px;
        height:30px;
        margin:6px;
       }
       #B{
        background-color:red;
        border-color:white;
        color:white;
       }
</style>
</head>
<body>
<fieldset>
    <form method="POST" action="cancel.php">
        <h3>CANCEL CUSTOMIZED WORKOUT PLAN REQUEST</h3><br>

        <!--get workout plan ID from user-->
        <b>Enter Workout Plan ID :</b><br>
        <input type="text" name="ID"><br>
        <br>
    
        <input id="B" type="submit" value="CONFIRM CANCEL" name="submit_delete">
    </form>
</fieldset> 
</body>
</html>


<?php
if(isset($_POST['submit_delete'])) //check form submitted.
{
    echo "<script>alert ('Do you want to cancel?')</script>"; //get confirmation from an alert.
   
    $ID = $_POST['ID']; //retrive ID from submitted form.

    $sql = "DELETE FROM Workout_Plan_form WHERE workoutplanID ='$ID'";//delete data from workout plan form table.

    $result = $conn->query($sql);

    if($result)
    {
        echo "<script>alert ('Successfully deleted the form')</script>";//display successfully submitted massage

        echo "<script>setTimeout(function(){window.location.href = '../workout.php';}, 1);</script>";//redirect to workout plan page.
    }
    else{
        echo "Error: " . $conn->error; 
    }
}

$conn->close();

?>
   