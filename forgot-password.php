<?php
require_once 'php/functions.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin-dashboard.php' : 'dashboard.php'));
    exit();
}

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request_reset'])) {
    $email = sanitizeInput($_POST['email'] ?? '');

    if (empty($email)) {
        $error = 'Email is required';
    } elseif (!validateEmail($email)) {
        $error = 'Invalid email format';
    } else {
        $stmt = $conn->prepare("SELECT id, email FROM users WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows !== 1) {
            $error = 'No account was found for that email address.';
            createAuditLog($conn, null, $email, 'password_reset', 'failed', 'Forgot password: email not found');
        } else {
            $user = $result->fetch_assoc();
            $_SESSION['password_reset_user_id'] = (int) $user['id'];
            $_SESSION['password_reset_email'] = $user['email'];
            $stmt->close();
            createAuditLog($conn, $user['id'], $email, 'password_reset', 'success', 'Forgot password: verification step started');
            header('Location: reset-password.php');
            exit();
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
    <title>Forgot password — Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/user.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="index.php" class="navbar-title-link"><span class="navbar-title">Leave Request Portal</span></a>
                <span class="navbar-tagline">Account recovery</span>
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
            <h2>Reset password</h2>
            <p style="text-align: center; color: var(--text-muted); font-size: 0.9375rem; margin: -0.5rem 0 1.25rem; line-height: 1.55;">
                Enter the email address associated with your account. You will be asked to verify your security question before choosing a new password.
            </p>
            <?php if ($error): ?>
                <div class="message error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label for="email">Email address *</label>
                    <input type="email" id="email" name="email" placeholder="Registered email" required value="<?php echo isset($_POST['email']) ? htmlspecialchars($_POST['email']) : ''; ?>">
                </div>
                <button type="submit" name="request_reset" class="btn btn-primary" style="width: 100%;">Continue</button>
                <p class="form-footer">
                    <a href="login.php">Return to sign in</a>
                </p>
            </form>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
