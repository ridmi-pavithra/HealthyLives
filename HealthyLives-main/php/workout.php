<!DOCTYPE html>
<html>
    <head>
        <title>Workout Plan</title>

        <meta charset="UTF-8">
         <meta name="viewport" content="width=device-width, initial-scale=1.0">
         <title>login</title>
    
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&display=swap" rel="stylesheet">
    

         <!--Link style sheet-->
         <link rel="stylesheet" href="../styles/workout.css">


         <script>

            function Display(id)
            {
            var content=document.getElementById(id);

            if (content.style.display === "block") {
		          content.style.display = "none"; 
	        }
	        else {
		          content.style.display = "block"; 
	        }
            }  

         </script>


    </head>

    <body>
    <!--Include Header-->
    <?php include 'header.php'?>

        <br>
        <br>
        <div id="Top">
            <br>
            <br>
            <img id="image" src="../images/workoutBg4.jpg" alt="image">
            <div id="topic">
              <h2 style="font-size: 50px;">Achieve Your Fitness Goals</h2>
              <p style="font-size: 25px;">&nbsp;&nbsp;&nbsp;Get Started with Your Custom Workout Plan Today!</p>
            </div>
        </div>

        <div id="div2">
            <p id="text1"><span id="double">"</span> customized workout plans are tailored to your unique fitness goals, preferences, and lifestyle. Whether you're looking to lose weight, build muscle, tone up, or improve overall fitness, our personalized plans are designed to help you achieve results efficiently and effectively. With exercises selected specifically for you and your fitness level, along with guidance on sets, reps, and rest intervals, our plans provide a structured and effective approach to reaching your fitness goals. Start your journey towards a healthier, stronger you with our customized workout plans today!<span id="double">   "</span></p>
        </div>

        
            <button id="Btn1" class="btn" onclick="Display('Veiw_worlout_plan')">Veiw sample workout plans</button><br>
        
               <div id="Veiw_worlout_plan">
                <fieldset>

                 <fieldset class="menwomen">
                    <legend><b>Workout Plans for Men</b></legend><br>
                    <div class="imageList">
                    <img class="samplePlan" src="../images/Men_1.jpg" alt="">
                    <img class="samplePlan" src="../images/Men_1.jpg" alt="">
                    <img class="samplePlan" src="../images/Men_1.jpg" alt="">
                    <img class="samplePlan" src="../images/Men_1.jpg" alt="">
                    <img class="samplePlan" src="../images/Men_1.jpg" alt="">
                    </div>
                 </fieldset>
                 
                 <fieldset class="menwomen">
                    <legend><b> Workout Plans for Women</b></legend><br>
                    <div class="imageList">
                    <img class="samplePlan"  src="../images/women (1).jpg" alt="">
                    <img class="samplePlan"  src="../images/women (1).jpg" alt="">
                    <img class="samplePlan"  src="../images/women (1).jpg" alt="">
                    <img class="samplePlan"  src="../images/women (1).jpg" alt="">
                    <img class="samplePlan"  src="../images/women (1).jpg" alt="">
                    </div>
                 </fieldset>

                </fieldset>
               </div>
    
            <button id="Btn2" class="btn" onclick="Display('workout_plan_form')">Get customized Workout Plans</button><br>
        
            <div id="workout_plan_form">
                <Fieldset id="workout_plan_form_fieldset">
                    <h2>Customised Workout Plan</h2>
                    <form action="workout_plan_php/workout plan Details Insert.php" method="POST">
                     <div id="formLeft">
                        <b>Personal Information</b><br>
                        Name:<br> <input id="inputText" type="text" name="name"><br>
                        <br>
        
                        Age:<br> <input id="inputText" type="text" name="age"><br>
        
                        Gender:<br>
                        <input type="radio" name="gender" value="Male">Male<br>
                        <input type="radio" name="gender" value="Female">female<br>
        
                        Weight:<br><input id="inputText" type="text" name="weight"><br>
        
                        <b>Contact Information</b><br>
        
                        Email:<br> <input id="inputText" type="email" name="email"><br>
                        <br>
        
                        Phone Number:<br> <input id="inputText" type="tel" name="phone"><br>
        
                        <b>Health History</b><br>
        
                        Existing medical condition:<br>
                        <input type="checkbox" value="Hypertension" name="medical[]">Hypertension<br>
                        <input type="checkbox" value="Diabetes" name="medical[]">Diabetes<br>
                        <input type="checkbox" value="Heart disease"name="medical[]" >Heart disease<br>
                        <input type="checkbox" value="Arthritis" name="medical[]">Aththritis<br>
        
                     </div>

                     <div id="formRight">

                        Previous injuries or surgeries:<br>
                        <input type="radio" name="surgeries" value="Yes">Yes<br>
                        <input type="radio" name="surgeries" value="No">No<br>
                        <br>
                     
                        <b>Fitness goals</b><br>
        
                        Weight loss/gain goal:<br>
                        <input type="radio" name="lossOrGain" value="Weight loss">Loss<br>
                        <input type="radio" name="lossOrGain" value="Weight gain">Gain<br>
        
                        Percentage of loss/gain:<br>
                        <input id="inputText" name="percentage" type="number" min="10" max="30">%<br>
        
                        Timeframe for acheiving fitness goals:<br>
                        <input type="radio" name="timeframe" value="Within 1 week">Within 1 week<br>
                        <input type="radio" name="timeframe" value="Within 2 weeks">Within 2 weeks<br>
                        <input type="radio" name="timeframe" value="Within 1 month">Within 1 month<br>
                        <input type="radio" name="timeframe" value="Above 1 month">Above 1 month<br>
        
                        <b>Exercise Habits</b><br>
        
                        Freqency:<br>
                        <select id="inputText" name="Freqency">
                        <option  value="Daily">Daily</option><br>
                        <option  value="3-4 time per week">3-4 time per week</option><br>
                        <option  value="1-2 time per week" >1-2 time per week</option><br>
                        <option  value="Occasionally">Occasionally</option><br>
                        </select><br>

                        Duration:<br>
                        <input type="radio" name="Duration" value="30 minutes">30 minutes<br>
                    <input type="radio" name="Duration" value="1 hour">1 hour<br>
                        <input type="radio" name="Duration" value="2 hours or more">2 hours or more<br>
        
                    </div>
                     
                        When do you need Workout plan:<br><input id="inputText" type="date"><br>
                        <br>
        
                        <b>Additional Notes:</b><br>
                        <textarea id="inputOther" rows="5" cols="50"></textarea><br>
                    
                        <br>
                        <br>
                     <div>
                        <input id="bs" type="submit" value="submit" name="submitBtn">
                        <a href="workout_plan_php/view_summary.php" class="viewBtn" id="bs" name="view">view Submitted Details</a>
                     <div>
                    </form>
                </Fieldset>
          </div>



          <!--<script>
             document.addEventListener("DOMContentLoaded", function() {
             // Prevent form submission on button click
             document.getElementByclassName("viewBtn").addEventListener("click", function(event) {
             event.preventDefault();
             // You can perform any action here, such as showing a modal, displaying a message, etc.
             console.log("View button clicked. Form not submitted.");
             });
         });
       </script>-->

        <div class="purpose">
            <h3><b>Purposes of Workout</b></h3>
            <div id="purposeLeft">
            <ul>
                <li>Goal Achievement: Workout plans help individuals work towards specific fitness goals such as weight loss, muscle gain, or improved endurance.</li>
                <li>Structure and Organization: A well-designed workout plan provides structure and organization to a fitness routine, ensuring that individuals know what exercises to do, when to do them, and how many sets and reps to perform.</li>
                <li>Adaptability: A good workout plan can be adapted to accommodate changes in goals, fitness level, or circumstances, ensuring that individuals can continue to progress and achieve results over time.</li>
                
            </ul>
        </div>

        <div id="purposeRight">
            <ul>
                <li>Efficiency: Following a workout plan can make workouts more efficient by targeting specific muscle groups and energy systems, maximizing the effectiveness of each session.</li>
                <li>Progress Tracking: Workout plans allow individuals to track their progress over time by recording workout data such as weights lifted, distances run, or times completed. This helps individuals see their improvements and stay motivated.</li>
                <li>Injury Prevention: Properly designed workout plans include warm-ups, cool-downs, and exercises that address muscular imbalances, helping to reduce the risk of injury during exercise.</li>
                           
            </ul>
         </div>    

        </div>

        <footer>
        <!-- include Footer -->
        <?php include 'footer.php'?>
        </footer>
    </body>
</html>