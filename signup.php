<?php
require_once 'php/functions.php';

// If already logged in, redirect
if (isLoggedIn()) {
    header('Location: dashboard.php');
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = sanitizeInput($_POST['fullName']);
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    $contactNumber = sanitizeInput($_POST['contactNumber']);
    $address = sanitizeInput($_POST['address']);
    $birthdate = sanitizeInput($_POST['birthdate']);
    $securityQuestion = sanitizeInput($_POST['securityQuestion']);
    $securityAnswer = sanitizeInput($_POST['securityAnswer']);
    
    // Validation
    if (empty($fullName)) {
        $error = 'Full name is required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } elseif (strlen($password) < 8) {
        $error = 'Password must be at least 8 characters';
    } elseif (empty($contactNumber)) {
        $error = 'Contact number is required';
    } elseif (empty($address)) {
        $error = 'Address is required';
    } elseif (empty($birthdate)) {
        $error = 'Birthdate is required';
    } elseif (empty($securityQuestion)) {
        $error = 'Security question is required';
    } elseif (empty($securityAnswer)) {
        $error = 'Security answer is required';
    } else {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $error = 'Email already exists';
            createAuditLog($conn, null, $email, 'registration', 'failed', 'User already exists');
        } else {
            // Hash password and security answer
            $hashedPassword = hashPassword($password);
            $hashedAnswer = hashPassword($securityAnswer);
            
            // Encrypt sensitive data
            $encryptedContact = encryptData($contactNumber);
            $encryptedAddress = encryptData($address);
            $encryptedBirthdate = encryptData($birthdate);
            
            // Insert user
            $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, contact_number, address, birthdate, security_question, security_answer) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssssss", $fullName, $email, $hashedPassword, $encryptedContact, $encryptedAddress, $encryptedBirthdate, $securityQuestion, $hashedAnswer);
            
            if ($stmt->execute()) {
                $userId = $stmt->insert_id;
                $success = 'Registration successful! Redirecting to login...';
                createAuditLog($conn, $userId, $email, 'registration', 'success', 'New user registered');
                
                // Redirect after 2 seconds
                header("refresh:2;url=login.php");
            } else {
                $error = 'Registration failed. Please try again.';
            }
        }
        
        $stmt->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/user.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="index.php" class="navbar-title-link"><span class="navbar-title">Leave Request Portal</span></a>
                <span class="navbar-tagline">New user registration</span>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="login.php">Sign in</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <div class="form-container">
            <h2>Register</h2>
            <?php if ($error): ?>
                <div class="message error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="message success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="fullName"><i class="fas fa-user"></i> Full Name *</label>
                    <input type="text" id="fullName" name="fullName" placeholder="Enter your full name" required value="<?php echo isset($_POST['fullName']) ? htmlspecialchars($_POST['fullName']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="email"><i class="fas fa-envelope"></i> Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password"><i class="fas fa-lock"></i> Password *</label>
                    <input type="password" id="password" name="password" minlength="8" placeholder="Create a password (min 8 characters)" required>
                    <small><i class="fas fa-info-circle"></i> Password must be at least 8 characters</small>
                </div>

                <div class="form-group">
                    <label for="contactNumber"><i class="fas fa-phone"></i> Contact Number *</label>
                    <input type="tel" id="contactNumber" name="contactNumber" placeholder="Enter your contact number" required value="<?php echo isset($_POST['contactNumber']) ? htmlspecialchars($_POST['contactNumber']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="address"><i class="fas fa-map-marker-alt"></i> Address *</label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter your address" required><?php echo isset($_POST['address']) ? htmlspecialchars($_POST['address']) : ''; ?></textarea>
                </div>

                <div class="form-group">
                    <label for="birthdate"><i class="fas fa-calendar"></i> Birthdate *</label>
                    <input type="date" id="birthdate" name="birthdate" required value="<?php echo isset($_POST['birthdate']) ? htmlspecialchars($_POST['birthdate']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="securityQuestion"><i class="fas fa-question-circle"></i> Security Question *</label>
                    <select id="securityQuestion" name="securityQuestion" required>
                        <option value="">Select a security question</option>
                        <option value="What is your mother's maiden name?" <?php echo (isset($_POST['securityQuestion']) && $_POST['securityQuestion'] == "What is your mother's maiden name?") ? 'selected' : ''; ?>>What is your mother's maiden name?</option>
                        <option value="What was your first pet's name?" <?php echo (isset($_POST['securityQuestion']) && $_POST['securityQuestion'] == "What was your first pet's name?") ? 'selected' : ''; ?>>What was your first pet's name?</option>
                        <option value="What is your favorite book?" <?php echo (isset($_POST['securityQuestion']) && $_POST['securityQuestion'] == "What is your favorite book?") ? 'selected' : ''; ?>>What is your favorite book?</option>
                        <option value="What city were you born in?" <?php echo (isset($_POST['securityQuestion']) && $_POST['securityQuestion'] == "What city were you born in?") ? 'selected' : ''; ?>>What city were you born in?</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="securityAnswer"><i class="fas fa-key"></i> Security Answer *</label>
                    <input type="text" id="securityAnswer" name="securityAnswer" placeholder="Enter your answer" required value="<?php echo isset($_POST['securityAnswer']) ? htmlspecialchars($_POST['securityAnswer']) : ''; ?>">
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Create Account
                </button>

                <p class="form-footer">
                    Already registered? <a href="login.php">Sign in</a>
                </p>
            </form>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
