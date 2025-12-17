$(document).ready(function() {
    $('#registrationForm').on('submit', function(e) {
        let phone = $('#phone').val();
        
        // Basic Validation: Check if phone is numeric
        if (isNaN(phone)) {
            alert("Please enter a valid phone number.");
            e.preventDefault(); // Stop form submission
        }
    });
});