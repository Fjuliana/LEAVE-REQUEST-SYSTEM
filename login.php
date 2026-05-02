<?php
require_once 'php/functions.php';

// If already logged in, redirect
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin-dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}

$error = '';
$success = '';

if (isset($_GET['reset']) && $_GET['reset'] === '1') {
    $success = 'Your password has been updated. You may sign in below.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $success = '';
    $email = sanitizeInput($_POST['email']);
    $password = $_POST['password'];
    
    // Validation
    if (empty($email)) {
        $error = 'Email is required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } elseif (empty($password)) {
        $error = 'Password is required';
    } else {
        // Check if user exists in users table
        $stmt = $conn->prepare("SELECT id, full_name, email, password, role FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            
            // Verify password
            if (verifyPassword($password, $user['password'])) {
                // Set session variables
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_email'] = $user['email'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['role'] = $user['role'] ?? 'user';
                
                // Create audit log
                createAuditLog($conn, $user['id'], $user['email'], 'login', 'success', 'User logged in successfully');
                
                // Redirect based on role
                if ($_SESSION['role'] === 'admin') {
                    header('Location: admin-dashboard.php');
                } else {
                    header('Location: dashboard.php');
                }
                exit();
            } else {
                $error = 'Invalid email or password';
                createAuditLog($conn, null, $email, 'login', 'failed', 'Invalid password');
            }
        } else {
            $error = 'Invalid email or password';
            createAuditLog($conn, null, $email, 'login', 'failed', 'User not found');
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
    <title>Sign in — Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/user.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="index.php" class="navbar-title-link"><span class="navbar-title">Leave Request Portal</span></a>
                <span class="navbar-tagline">Secure sign in</span>
            </div>
            <div class="nav-links">
                <a href="index.php">Home</a>
                <a href="signup.php">Register</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <div class="form-container">
            <h2>Sign in</h2>
            <?php if ($error): ?>
                <div class="message error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="message success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email Address *</label>
                    <input type="email" id="email" name="email" placeholder="Enter your email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>

                <div class="form-group">
                    <label for="password">Password *</label>
                    <input type="password" id="password" name="password" placeholder="Enter your password" required>
                </div>

                <p style="text-align: right; margin: -0.5rem 0 1rem;">
                    <a href="forgot-password.php" style="font-size: 0.875rem; font-weight: 600; color: var(--primary); text-decoration: none;">Forgot password?</a>
                </p>

                <button type="submit" class="btn btn-primary" style="width: 100%;">
                    Sign in
                </button>

                <p class="form-footer">
                    No account? <a href="signup.php">Register for access</a>
                </p>
            </form>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
