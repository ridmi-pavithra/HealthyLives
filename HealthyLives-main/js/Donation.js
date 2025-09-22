
function validateDonateAmount() {
    var amount = document.getElementById("amount").value;
    // Perform validation
    if (amount < 100) {
        document.getElementById("message").innerText = "Please enter a donation amount of at least 100.";
    } else {
        document.getElementById("message").innerText = "Please enter your details.";
    }
}
