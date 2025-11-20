<?php
// Start session
session_start();

// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Sanitize and collect form data
    $fullName = htmlspecialchars(trim($_POST['fullName']));
    $email = htmlspecialchars(trim($_POST['email']));
    $phone = htmlspecialchars(trim($_POST['phone']));
    $dob = htmlspecialchars(trim($_POST['dob']));
    $gender = htmlspecialchars(trim($_POST['gender']));
    $course = htmlspecialchars(trim($_POST['course']));
    $address = htmlspecialchars(trim($_POST['address']));
    
    // Handle interests (array)
    $interests = isset($_POST['interests']) ? $_POST['interests'] : array();
    $interestsStr = !empty($interests) ? implode(', ', $interests) : 'None selected';
    
    // Validate required fields
    if (empty($fullName) || empty($email) || empty($phone) || empty($dob) || empty($gender) || empty($course)) {
        die("Error: All required fields must be filled out.");
    }
    
    // Validate email
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        die("Error: Invalid email format.");
    }
    
    // Format date
    $dobFormatted = date("F d, Y", strtotime($dob));
    
    // Store in session (optional - for demonstration)
    $_SESSION['registration_data'] = array(
        'fullName' => $fullName,
        'email' => $email,
        'phone' => $phone,
        'dob' => $dobFormatted,
        'gender' => $gender,
        'course' => $course,
        'address' => !empty($address) ? $address : 'Not provided',
        'interests' => $interestsStr
    );
    
} else {
    // If accessed directly without POST, check for session data
    if (!isset($_SESSION['registration_data'])) {
        header("Location: index.html");
        exit();
    }
    
    // Get data from session
    $fullName = $_SESSION['registration_data']['fullName'];
    $email = $_SESSION['registration_data']['email'];
    $phone = $_SESSION['registration_data']['phone'];
    $dobFormatted = $_SESSION['registration_data']['dob'];
    $gender = $_SESSION['registration_data']['gender'];
    $course = $_SESSION['registration_data']['course'];
    $address = $_SESSION['registration_data']['address'];
    $interestsStr = $_SESSION['registration_data']['interests'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration Successful</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <div class="container">
        <div class="display-section" style="display: block;">
            <div class="success-header">
                <div class="success-icon">✓</div>
                <h2>Registration Successful!</h2>
                <p>Your application has been submitted successfully</p>
            </div>

            <div class="info-card">
                <h3>Personal Information</h3>
                <div class="info-row">
                    <div class="info-label">Full Name:</div>
                    <div class="info-value"><?php echo $fullName; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Email:</div>
                    <div class="info-value"><?php echo $email; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Phone:</div>
                    <div class="info-value"><?php echo $phone; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Date of Birth:</div>
                    <div class="info-value"><?php echo $dobFormatted; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Gender:</div>
                    <div class="info-value"><?php echo $gender; ?></div>
                </div>
            </div>

            <div class="info-card">
                <h3>Academic Information</h3>
                <div class="info-row">
                    <div class="info-label">Course:</div>
                    <div class="info-value"><?php echo $course; ?></div>
                </div>
            </div>

            <div class="info-card">
                <h3>Additional Information</h3>
                <div class="info-row">
                    <div class="info-label">Address:</div>
                    <div class="info-value"><?php echo $address; ?></div>
                </div>
                <div class="info-row">
                    <div class="info-label">Interests:</div>
                    <div class="info-value"><?php echo $interestsStr; ?></div>
                </div>
            </div>

            <a href="index.html">
                <button class="btn-back">Submit Another Registration</button>
            </a>
        </div>
    </div>
</body>
</html>

<?php
// Clear session data after display (optional)
// unset($_SESSION['registration_data']);
//http://localhost/registration-form/index.html
?>