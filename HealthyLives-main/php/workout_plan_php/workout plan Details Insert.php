
<?php
session_start();

require '../config.php';


if(isset($_POST['submitBtn']))
{

    $name = $_POST['name'];
    $age = $_POST['age'];
    $gender ="";
    if (isset($_POST['gender']) && !empty($_POST['gender'])) {
        $gender = $_POST['gender'];
    } else {
        $gender = ""; // Assign a default value or handle the error accordingly
    }
    $weight = $_POST['weight'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];

    $medi= "";//Initialize the variable
    if(!empty($_POST['medical'])){

        foreach($_POST['medical'] as $medicalList){
            $medi.= " ".$medicalList;
        }
    }
    else{
        $medi.="";//initialize 
    }
    $surgeries = $_POST['surgeries'];
    $loss_or_gain = $_POST['lossOrGain'];
    $percentage = $_POST['percentage'];
    $timeframe = $_POST['timeframe'];
    $frequency = $_POST['Freqency']; 
    $duration = $_POST['Duration'];
    
    //check if all fields are filled
    if(empty($name)||empty($age)||empty($gender)||empty($weight)||empty($email)||empty($phone)||empty($surgeries)||empty($loss_or_gain)||empty($percentage)||empty($percentage)||empty($frequency))
    {
               echo "<script>alert ('Incomplete form !!!')</script>";

               echo "<script>setTimeout(function(){window.location.href = '../workout_plan.php';}, 1);</script>";//redirect to workout plan.
    }
    else{
    // insert workout plan details into workout_plan_form table
    $sql = "INSERT INTO Workout_Plan_form (workoutplanID, name, age, gender, weight, email, phone, medical, surgeries, weight_gain_or_loss, percentage_of_weight, timeframe, frequency, duration)
    VALUES ('','$name', '$age', '$gender', '$weight', '$email', '$phone', '$medi', '$surgeries', '$loss_or_gain', '$percentage', '$timeframe', '$frequency', '$duration')";



         if($conn->query($sql))
          {


            $planID = $conn->insert_id; //last inserted ID

            $read_sql = "SELECT * FROM Workout_Plan_form WHERE workoutplanID = '$planID'"; //fetch last inserted data from workout_plan_form table.
            
            $result = $conn->query($read_sql);


            if($result->num_rows == 1) {
                $row = $result->fetch_assoc();
                
                $getID = $row['workoutplanID'];
            }
                
                echo "<script>alert ('successfully form submitted')</script>";

                echo "<script>alert ('View Your Workout Plan ID')</script>";

                echo "your workout plan ID : $getID ";

                echo "<script>setTimeout(function(){window.location.href = '../workout.php';}, 3000);</script>";

          }
          else{
                echo "Error".$conn->error;
          }
    }

    
}

$conn->close();//close connection.

?>





