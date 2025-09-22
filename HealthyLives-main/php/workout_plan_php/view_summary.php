<?php
    require '../config.php';
?>

<!DOCTYPE html>
<html>
<head>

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
        background-color:green;
        border-color:white;
        color:white;
       }
</style>

</head>


<body>
<fieldset>
    <form method="POST" action="view_summary.php">

      <h3>TO VIEW SUBMITTED FORM ENTER:</h3><br>
      <!--get Workout plan ID from user-->
      Your Workout Plan ID:<br>
      <input type="text" name="ID"><br> 
      <br>

      <input id="B" type="submit" value="Submit" name="submit_view">

    </form>
</feildset>

</body>

<html>





<?php
if(isset($_POST['submit_view']))
{
   $workoutID=$_POST['ID'];//retrive ID from submitted form.

   $sql = "SELECT * FROM Workout_Plan_form WHERE workoutplanID ='$workoutID' LIMIT 1";//fetch data from database


    $result=$conn->query($sql);

    if($result -> num_rows > 0)
    {
        $row=mysqli_fetch_assoc($result);

        //display summary of workout olan form.

        echo "<h3>Submitted Workout Plan Form Summary</h3>";

        echo "<br>";

        echo "<b>Workout plan ID :</b>{$row['workoutplanID']} <br>";

        echo "<b>Name :</b>{$row['name']} <br>";

        echo "<b>Age :</b>{$row['age']} <br>";

        echo "<b>Gender :</b>{$row['gender']} <br>";

        echo "<b>Weight :</b>{$row['weight']}kg <br>";

        echo "<b>Email :</b>{$row['email']} <br>";

        echo "<b>medical conditions :</b>{$row['medical']} <br>";

        echo "<b>Timeframe for acheiving fitness goals :</b>{$row['timeframe']} <br>";

        echo "<b>Duration :</b>{$row['duration']} <br>";

     
        echo "<br>";

        echo "If you want to cancel customized workout plan genarate request<br>";

        //echo "<br><br><a href='cancel.php?workoutplan=".$row["workoutplanID"]."'><button>CANCEL</button></a>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;";

        //cancel button.
        echo " <button style='background-color:red; width:500px; height:30px; border-color:white; color:white; margin:6px ' onclick=window.location.href='cancel.php'>CANCEL<a>";

        
    }
    else{
        //if there is no submitted form on user entered ID
        echo "<div style='color:red'>";
        echo "Invalid ID or You are not submit form.";
        echo "</div>";
    }
}

//close connection.
$conn->close();
?>    