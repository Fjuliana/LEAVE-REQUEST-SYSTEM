<?php
require_once 'php/functions.php';

// Redirect to dashboard if logged in
if (isLoggedIn()) {
    if (isAdmin()) {
        header('Location: admin-dashboard.php');
    } else {
        header('Location: dashboard.php');
    }
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/user.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <span class="navbar-title">Leave Request Portal</span>
                <span class="navbar-tagline">Official leave management system</span>
            </div>
            <div class="nav-links">
                <a href="login.php">Sign in</a>
                <a href="signup.php">Register</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
        <div class="container">
            <div class="hero">
                <span class="hero-eyebrow">Human resources</span>
                <h2>Request and track leave online</h2>
                <p>Submit leave applications, monitor approval status, and maintain your records through a secure, centralized portal designed for staff and administrators.</p>
                <div class="hero-buttons">
                    <a href="login.php" class="btn btn-primary"><i class="fas fa-sign-in-alt"></i> Sign in</a>
                    <a href="signup.php" class="btn btn-secondary"><i class="fas fa-user-plus"></i> Create account</a>
                </div>
            </div>

            <div class="features">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-calendar-check"></i></div>
                    <h3>Structured leave requests</h3>
                    <p>Standardized forms and clear workflows help ensure every request is documented and routed consistently.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <h3>Secure processing</h3>
                    <p>Personal and employment data are handled with appropriate safeguards for confidentiality and integrity.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-user-tie"></i></div>
                    <h3>Administrative oversight</h3>
                    <p>Designated administrators may review pending requests, record decisions, and consult audit history as required.</p>
                </div>
            </div>
        </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
