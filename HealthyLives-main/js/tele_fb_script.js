/*Feedback*/
document.addEventListener("DOMContentLoaded", function() {
    const feedbackForm = document.querySelector('form');
    
    feedbackForm.addEventListener('submit', function(event) {
        let isValid = true;
        const inputs = this.querySelectorAll('input[type="text"], input[type="email"], textarea');
        const ratingInputs = this.querySelectorAll('input[name="rating"]:checked');

        inputs.forEach(input => {
            if (input.value.trim() === '') {
                alert('Please fill out all fields.');
                isValid = false;
                input.focus();
                return false;
            }
        });

        if (ratingInputs.length === 0) {
            alert('Please select a rating.');
            isValid = false;
            return false;
        }

        if (!isValid) {
            event.preventDefault(); // Prevent form submission
        }
    });
});


