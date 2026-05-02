<?php
require_once 'php/functions.php';
requireLogin();

// Get user profile
$stmt = $conn->prepare("SELECT * FROM users WHERE id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

// Check if user exists
if (!$user) {
    header('Location: login.php');
    exit();
}

// Decrypt sensitive data
$user['contact_number'] = decryptData($user['contact_number'] ?? '');
$user['address'] = decryptData($user['address'] ?? '');
$user['birthdate'] = decryptData($user['birthdate'] ?? '');

$error = '';
$success = '';

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $fullName = sanitizeInput($_POST['fullName']);
    $contactNumber = sanitizeInput($_POST['contactNumber']);
    $address = sanitizeInput($_POST['address']);
    $birthdate = sanitizeInput($_POST['birthdate']);
    $verifyPassword = $_POST['verifyPassword'];
    
    if (empty($fullName) || empty($contactNumber) || empty($address) || empty($birthdate)) {
        $error = 'All fields are required';
    } elseif (empty($verifyPassword)) {
        $error = 'Password verification is required';
    } else {
        // Verify user's current password before allowing update
        if (!verifyPassword($verifyPassword, $user['password'])) {
            $error = 'Incorrect password. Please enter your current password to verify.';
            createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'update', 'failed', 'Profile update failed - incorrect password');
        } else {
            // Encrypt sensitive data
            $encryptedContact = encryptData($contactNumber);
            $encryptedAddress = encryptData($address);
            $encryptedBirthdate = encryptData($birthdate);
            
            $stmt = $conn->prepare("UPDATE users SET full_name = ?, contact_number = ?, address = ?, birthdate = ? WHERE id = ?");
            $stmt->bind_param("ssssi", $fullName, $encryptedContact, $encryptedAddress, $encryptedBirthdate, $_SESSION['user_id']);
            
            if ($stmt->execute()) {
                $success = 'Profile updated successfully!';
                createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'update', 'success', 'Profile updated');
                
                // Refresh data
                $_SESSION['user_name'] = $fullName;
                header("refresh:1");
            } else {
                $error = 'Failed to update profile';
            }
            $stmt->close();
        }
    }
}

// Handle account deletion
if (isset($_POST['delete_account'])) {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'deletion', 'success', 'User account deleted');
        session_destroy();
        header('Location: index.php');
        exit();
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profile — Leave Request Portal</title>
    <?php if (isAdmin()): ?>
    <link rel="stylesheet" href="public/css/admin.css">
    <?php else: ?>
    <link rel="stylesheet" href="public/css/user.css">
    <?php endif; ?>
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <?php if (isAdmin()): ?>
            <div class="navbar-brand">
                <a href="admin-dashboard.php" class="navbar-title-link"><span class="navbar-title">Administration</span></a>
                <span class="navbar-tagline">Leave Request Portal</span>
            </div>
            <div class="nav-links">
                <span class="nav-greeting"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="admin-dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-dashboard.php' ? 'active' : ''; ?>">Overview</a>
            <?php else: ?>
            <div class="navbar-brand">
                <a href="dashboard.php" class="navbar-title-link"><span class="navbar-title">Leave Request Portal</span></a>
                <span class="navbar-tagline">My profile</span>
            </div>
            <div class="nav-links">
                <span class="nav-greeting">Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">My leave</a>
            <?php endif; ?>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a>
                <a href="logout.php">Sign out</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <div class="card">
            <h2>Profile</h2>
            
            <?php if ($error): ?>
                <div class="message error"><?php echo $error; ?></div>
            <?php endif; ?>
            <?php if ($success): ?>
                <div class="message success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" action="">
                <div class="form-group">
                    <label for="fullName">Full Name</label>
                    <input type="text" id="fullName" name="fullName" required value="<?php echo htmlspecialchars($user['full_name'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input type="email" id="email" value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" disabled>
                </div>

                <div class="form-group">
                    <label for="contactNumber">Contact Number</label>
                    <input type="tel" id="contactNumber" name="contactNumber" required value="<?php echo htmlspecialchars($user['contact_number'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" required><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                </div>

                <div class="form-group">
                    <label for="birthdate">Birthdate</label>
                    <input type="date" id="birthdate" name="birthdate" required value="<?php echo htmlspecialchars($user['birthdate'] ?? ''); ?>">
                </div>

                <div class="form-group">
                    <label for="verifyPassword"><i class="fas fa-lock"></i> Current Password (Required for verification) *</label>
                    <input type="password" id="verifyPassword" name="verifyPassword" placeholder="Enter your current password to verify changes" required>
                    <small><i class="fas fa-info-circle"></i> You must enter your password to update your profile</small>
                </div>

                <div class="form-group">
                    <label>Security Question</label>
                    <input type="text" value="<?php echo htmlspecialchars($user['security_question'] ?? ''); ?>" disabled>
                </div>

                <button type="submit" name="update_profile" class="btn btn-primary">Update Profile</button>
            </form>
            
            <hr>
            
            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete your account? This cannot be undone.');">
                <button type="submit" name="delete_account" class="btn btn-danger">Delete Account</button>
            </form>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
