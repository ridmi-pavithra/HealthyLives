// Function for BMI Calculations
function bmi() {

    var h = document.getElementById("h").value;
    var w = document.getElementById("w").value;

    var bmi = (w / (h * h)) * 10000;
    bmi = bmi.toFixed(2);

    var status = "";

    if (h <= 0 || w <= 0) {
        // Display an error message 
        alert("Please enter valid height and weight values.");
        return; // Exit the function early
    }

    if (bmi < 18.5) {
        status = "<b>Underweight</span></b> (BMI < 18.50)<br><br>Your BMI indicates that you are underweight. It's important to ensure you're getting enough nutrients for optimal health.";
    } else if (bmi < 25.0) {
        status = "<b>Normal</span></b> (BMI 18.50 - 24.99)<br><br>Congratulations! Your BMI falls within the normal range. Keep up the good work with your healthy lifestyle.";
    } else if (bmi < 30.0) {
        status = "<b>Overweight</span></b> (BMI 25.00 - 29.99)<br><br>Your BMI suggests that you are overweight. Consider making small, sustainable changes to your diet and exercise routine to improve your health.";
    } else if (bmi < 35.0) {
        status = "<b>Obesity-Class 1 </span></b>(BMI 30.00 - 34.99)<br><br>Your BMI indicates that you are in the Class 1 obesity category. It's essential to focus on lifestyle changes to reduce health risks associated with obesity.";
    } else if (bmi < 40.0) {
        status = "<b>Obesity-Class 2</span></b> (BMI 35.00 - 39.99)<br><br>Your BMI suggests that you are in the Class 2 obesity category. It's important to seek support from healthcare professionals to manage your weight and improve your health.";
    } else if (bmi > 40.0 ) {
        status = "<b>Obesity-Class 3 </span></b>(40.00 < BMI)<br><br>Your BMI falls into the Class 3 obesity category, also known as severe or morbid obesity. It's crucial to prioritize your health and work with healthcare providers to develop a comprehensive weight management plan.";
    } else {
        status = "Invalid";
    }

    document.getElementById("bmi").innerHTML = "Your BMI is: <b><span>" + bmi + "</b> kg/m<sup>2</sup></span><br>";
    document.getElementById("status").innerHTML = "Your status is: <span>" + status + "<br><br>";

    var minWeight = h * h * 18.5 * 0.0001;
    minWeight = minWeight.toFixed(2);
    var maxWeight = h* h * 24.99 * 0.0001;
    maxWeight = maxWeight.toFixed(2);

    document.getElementById("weight-range").innerHTML = "Healthy weight for height: " + minWeight + "kg - " + maxWeight + "kg";
}


// BMI Description accordian
document.addEventListener('DOMContentLoaded', function() {
    const accordionItems = document.querySelectorAll('.accordion-item');
  
    accordionItems.forEach(item => {
      const header = item.querySelector('.accordion-header');
      const content = item.querySelector('.accordion-content');
  
      header.addEventListener('click', () => {
        item.classList.toggle('accordion-open');
      });
    });
  });
// Got resources from https://freefrontend.com/css-accordions/


  // Function for Blog

function loadData(data) {
    
    var divElement = document.getElementById('blog-content');

    if(data == 'btn1') {
        divElement.innerHTML = "<h2>Nutrition and Diet</h2><hr><h3><u>The Power of Plant-Based Eating: Benefits and Tips</u></h3><b>By <u>Jane Doe</u> on August 2024</b><br><p>Introduction: Learn about the numerous health benefits of incorporating more plant-based foods into your diet. From improved heart health to weight management, discover how plant-based eating can enhance your overall well-being.</p><p></p><br><hr><h3><u>Navigating the World of Macros: A Beginner's Guide</u></h3><b>By <u>John Smith</u> on September 2024</b><br><p>Introduction: Confused about macronutrients? This comprehensive guide breaks down the basics of carbs, proteins, and fats, helping you understand their roles in your diet and how to balance them for optimal health and performance.</p><br><hr><h3><u>Mindful Eating: How to Cultivate a Healthy Relationship with Food</u></h3><b>By <u>Emily Johnson</u> on October 2024</b><br><p>Introduction: Discover the concept of mindful eating and its benefits for both physical and mental well-being. Learn practical tips and techniques to develop a more mindful approach to eating, promoting greater satisfaction and enjoyment of your meals.</p><hr>"; 
    } 
    else if (data == 'btn2') {
        divElement.innerHTML = "<h2>Fitness and Exercise</h2><hr><h3><u>5 Fun Ways to Stay Active Without Going to the Gym</u></h3><b>By <u>Sarah Thompson</u> on August 2024</b><br><p>Introduction: Not a fan of the gym? No problem! Explore five enjoyable activities that can help you stay active and fit without setting foot in a gym. From hiking to dancing, discover exciting ways to incorporate movement into your daily routine.</p><br><hr><h3><u>Strength Training 101: Building Muscles for Beginners</u></h3><b>By <u>Michael Brown</u> on September 2024</b><br><p>Introduction: New to strength training? This beginner's guide covers everything you need to know to start building muscle effectively and safely. Learn essential exercises, proper form, and practical tips to kickstart your strength training journey.</p><br><hr><h3><u>Yoga for Stress Relief: Calm Your Mind and Body with These Poses</u></h3><b>By <u>Laura Davis</u> on October 2024</b><br><p>Introduction: Discover the soothing power of yoga for stress relief. Explore a selection of gentle yoga poses and relaxation techniques designed to promote relaxation, reduce tension, and restore balance to your mind and body.</p><hr>";
    }
    else if (data == 'btn3') {
        divElement.innerHTML = "<h2>Mental Health and Well-being</h2><hr><h3><u>The Power of Plant-Based Eating: Benefits and Tips</u></h3><b>By <u>Jane Doe</u> on August 2024</b><br><p>Introduction: Learn about the numerous health benefits of incorporating more plant-based foods into your diet. From improved heart health to weight management, discover how plant-based eating can enhance your overall well-being.</p><p></p><br><hr><h3><u>Navigating the World of Macros: A Beginner's Guide</u></h3><b>By <u>John Smith</u> on September 2024</b><br><p>Introduction: Confused about macronutrients? This comprehensive guide breaks down the basics of carbs, proteins, and fats, helping you understand their roles in your diet and how to balance them for optimal health and performance.</p><br><hr><h3><u>Mindful Eating: How to Cultivate a Healthy Relationship with Food</u></h3><b>By <u>Emily Johnson</u> on October 2024</b><br><p>Introduction: Discover the concept of mindful eating and its benefits for both physical and mental well-being. Learn practical tips and techniques to develop a more mindful approach to eating, promoting greater satisfaction and enjoyment of your meals.</p><hr>"; 
    }
    else {
        divElement.innerHTML = "<h2>Lifestyle and Wellness</h2><hr><h3><u>5 Fun Ways to Stay Active Without Going to the Gym</u></h3><b>By <u>Sarah Thompson</u> on August 2024</b><br><p>Introduction: Not a fan of the gym? No problem! Explore five enjoyable activities that can help you stay active and fit without setting foot in a gym. From hiking to dancing, discover exciting ways to incorporate movement into your daily routine.</p><br><hr><h3><u>Strength Training 101: Building Muscles for Beginners</u></h3><b>By <u>Michael Brown</u> on September 2024</b><br><p>Introduction: New to strength training? This beginner's guide covers everything you need to know to start building muscle effectively and safely. Learn essential exercises, proper form, and practical tips to kickstart your strength training journey.</p><br><hr><h3><u>Yoga for Stress Relief: Calm Your Mind and Body with These Poses</u></h3><b>By <u>Laura Davis</u> on October 2024</b><br><p>Introduction: Discover the soothing power of yoga for stress relief. Explore a selection of gentle yoga poses and relaxation techniques designed to promote relaxation, reduce tension, and restore balance to your mind and body.</p><hr>";
    }
} 



