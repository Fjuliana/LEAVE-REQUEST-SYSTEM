<?php
require_once 'php/functions.php';

if (isLoggedIn()) {
    header('Location: ' . (isAdmin() ? 'admin-dashboard.php' : 'dashboard.php'));
    exit();
}

if (!isset($_SESSION['password_reset_user_id'])) {
    header('Location: forgot-password.php');
    exit();
}

$userId = (int) $_SESSION['password_reset_user_id'];
$resetEmail = $_SESSION['password_reset_email'] ?? '';

$stmt = $conn->prepare("SELECT id, security_question, security_answer FROM users WHERE id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();
$userRow = $result->fetch_assoc();
$stmt->close();

if (!$userRow || empty($userRow['security_question']) || empty($userRow['security_answer'])) {
    unset($_SESSION['password_reset_user_id'], $_SESSION['password_reset_email']);
    header('Location: forgot-password.php');
    exit();
}

$securityQuestion = $userRow['security_question'];
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['reset_password'])) {
    $securityAnswer = sanitizeInput($_POST['security_answer'] ?? '');
    $newPassword = $_POST['new_password'] ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (empty($securityAnswer)) {
        $error = 'Security answer is required';
    } elseif (!verifyPassword($securityAnswer, $userRow['security_answer'])) {
        $error = 'The security answer does not match our records.';
        createAuditLog($conn, $userId, $resetEmail, 'password_reset', 'failed', 'Invalid security answer');
    } elseif (strlen($newPassword) < 8) {
        $error = 'New password must be at least 8 characters';
    } elseif ($newPassword !== $confirmPassword) {
        $error = 'Passwords do not match';
    } else {
        $hashed = hashPassword($newPassword);
        $upd = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $upd->bind_param("si", $hashed, $userId);
        if ($upd->execute()) {
            createAuditLog($conn, $userId, $resetEmail, 'password_reset', 'success', 'Password changed via forgot password');
            unset($_SESSION['password_reset_user_id'], $_SESSION['password_reset_email']);
            $upd->close();
            header('Location: login.php?reset=1');
            exit();
        }
        $error = 'Unable to update password. Please try again.';
        $upd->close();
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Choose new password — Leave Request Portal</title>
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
                <a href="login.php">Sign in</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <div class="form-container">
            <h2>New password</h2>
            <p style="text-align: center; color: var(--text-muted); font-size: 0.9375rem; margin: -0.5rem 0 1.25rem; line-height: 1.55;">
                Answer your security question, then enter a new password.
            </p>
            <?php if ($error): ?>
                <div class="message error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
            <?php endif; ?>

            <form method="POST" action="">
                <div class="form-group">
                    <label>Security question</label>
                    <p style="background: var(--input-bg); border: 1px solid var(--border-color); border-radius: var(--radius-sm); padding: 0.75rem 0.875rem; font-size: 0.9375rem; color: var(--text-body); margin: 0;">
                        <?php echo htmlspecialchars($securityQuestion); ?>
                    </p>
                </div>
                <div class="form-group">
                    <label for="security_answer">Your answer *</label>
                    <input type="text" id="security_answer" name="security_answer" autocomplete="off" required placeholder="Answer as provided at registration">
                </div>
                <div class="form-group">
                    <label for="new_password">New password *</label>
                    <input type="password" id="new_password" name="new_password" minlength="8" required placeholder="At least 8 characters">
                </div>
                <div class="form-group">
                    <label for="confirm_password">Confirm new password *</label>
                    <input type="password" id="confirm_password" name="confirm_password" minlength="8" required placeholder="Re-enter password">
                </div>
                <button type="submit" name="reset_password" class="btn btn-primary" style="width: 100%;">Update password</button>
                <p class="form-footer">
                    <a href="forgot-password.php">Start over</a> · <a href="login.php">Sign in</a>
                </p>
            </form>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
