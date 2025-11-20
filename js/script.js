$(document).ready(function() {
    // Form submission handler
    $('#registrationForm').on('submit', function(e) {
        e.preventDefault();
        
        // Clear previous errors
        $('.error-message').hide();
        
        // Validate form
        let isValid = true;
        
        // Validate full name
        if ($('#fullName').val().trim() === '') {
            $('#fullNameError').show();
            isValid = false;
        }
        
        // Validate email
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test($('#email').val())) {
            $('#emailError').show();
            isValid = false;
        }
        
        // Validate phone
        const phonePattern = /^[0-9]{10,}$/;
        if (!phonePattern.test($('#phone').val().replace(/[-\s]/g, ''))) {
            $('#phoneError').show();
            isValid = false;
        }
        
        // Validate date of birth
        if ($('#dob').val() === '') {
            $('#dobError').show();
            isValid = false;
        }
        
        // Validate gender
        if (!$('input[name="gender"]:checked').val()) {
            $('#genderError').show();
            isValid = false;
        }
        
        // Validate course
        if ($('#course').val() === '') {
            $('#courseError').show();
            isValid = false;
        }
        
        if (isValid) {
            // Collect form data
            const formData = {
                fullName: $('#fullName').val(),
                email: $('#email').val(),
                phone: $('#phone').val(),
                dob: $('#dob').val(),
                gender: $('input[name="gender"]:checked').val(),
                course: $('#course').val(),
                address: $('#address').val() || 'Not provided',
                interests: []
            };
            
            // Collect interests
            $('input[name="interests[]"]:checked').each(function() {
                formData.interests.push($(this).val());
            });
            
            if (formData.interests.length === 0) {
                formData.interests.push('None selected');
            }
            
            // For client-side display (without PHP)
            displayFormData(formData);
            
            // Uncomment below to use PHP processing
            // submitToServer(this);
        }
    });
});

// Function to display form data on the same page
function displayFormData(data) {
    // Populate display section
    $('#displayName').text(data.fullName);
    $('#displayEmail').text(data.email);
    $('#displayPhone').text(data.phone);
    $('#displayDob').text(formatDate(data.dob));
    $('#displayGender').text(data.gender);
    $('#displayCourse').text(data.course);
    $('#displayAddress').text(data.address);
    $('#displayInterests').text(data.interests.join(', '));
    
    // Hide form and show display section
    $('#formSection').hide();
    $('#displaySection').show();
    
    // Scroll to top
    window.scrollTo(0, 0);
}

// Function to submit form to PHP (Alternative method)
function submitToServer(form) {
    $.ajax({
        url: 'process.php',
        type: 'POST',
        data: $(form).serialize(),
        success: function(response) {
            // Redirect to the PHP page or display response
            window.location.href = 'process.php?' + $(form).serialize();
        },
        error: function() {
            alert('Error submitting form. Please try again.');
        }
    });
}

// Format date function
function formatDate(dateString) {
    const date = new Date(dateString);
    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    return date.toLocaleDateString('en-US', options);
}

// Go back function
function goBack() {
    // Reset form
    $('#registrationForm')[0].reset();
    $('.error-message').hide();
    
    // Show form and hide display section
    $('#displaySection').hide();
    $('#formSection').show();
    
    // Scroll to top
    window.scrollTo(0, 0);
}