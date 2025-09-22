function calculateBMI() {
    var weight = parseFloat(document.getElementById('weight').value);
    var height = parseFloat(document.getElementById('height').value) / 100.00; 
    var bmi = weight / (height * height);
    var bmiStatus = getBMIStatus(bmi);
    alert("Your BMI is: " + bmi.toFixed(2) + ". Your BMI status is: " + bmiStatus+".Your diet plain is send your email");
}

function getBMIStatus(bmi) {
    if (bmi < 18.5) {
        return "Underweight";
    } else if (bmi >= 18.5 && bmi < 25) {
        return "Normal weight";
    } else if (bmi >= 25 && bmi < 30) {
        return "Overweight";
    } else {
        return "Obese";
    }
}