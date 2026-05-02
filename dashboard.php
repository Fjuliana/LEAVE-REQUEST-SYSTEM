<?php
require_once 'php/functions.php';
requireLogin();

// Get user's leave requests
$stmt = $conn->prepare("SELECT * FROM leave_requests WHERE user_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$leaves = $stmt->get_result();
$stmt->close();

// Handle leave request submission
$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_leave'])) {
    $leaveType = sanitizeInput($_POST['leaveType']);
    $startDate = sanitizeInput($_POST['startDate']);
    $endDate = sanitizeInput($_POST['endDate']);
    $reason = sanitizeInput($_POST['reason']);
    
    if (empty($leaveType) || empty($startDate) || empty($endDate) || empty($reason)) {
        $error = 'All fields are required';
    } elseif (strtotime($endDate) < strtotime($startDate)) {
        $error = 'End date must be after start date';
    } else {
        $stmt = $conn->prepare("INSERT INTO leave_requests (user_id, leave_type, start_date, end_date, reason) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("issss", $_SESSION['user_id'], $leaveType, $startDate, $endDate, $reason);
        
        if ($stmt->execute()) {
            $success = 'Leave request submitted successfully!';
            createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'leave_create', 'success', 'Leave request created');
            header("refresh:1");
        } else {
            $error = 'Failed to submit request';
        }
        $stmt->close();
    }
}

// Handle leave deletion
if (isset($_GET['delete'])) {
    $leaveId = intval($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM leave_requests WHERE id = ? AND user_id = ? AND status = 'pending'");
    $stmt->bind_param("ii", $leaveId, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'leave_delete', 'success', 'Leave request deleted');
    }
    $stmt->close();
    header('Location: dashboard.php');
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My leave — Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/user.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="dashboard.php" class="navbar-title-link"><span class="navbar-title">Leave Request Portal</span></a>
                <span class="navbar-tagline">Employee self-service</span>
            </div>
            <div class="nav-links">
                <span class="nav-greeting">Welcome, <strong><?php echo htmlspecialchars($_SESSION['user_name']); ?></strong></span>
                <a href="dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'active' : ''; ?>">My leave</a>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a>
                <a href="logout.php">Sign out</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <?php if ($error): ?>
            <div class="message error"><i class="fas fa-exclamation-circle"></i> <?php echo $error; ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><i class="fas fa-check-circle"></i> <?php echo $success; ?></div>
        <?php endif; ?>
        
        <div class="card">
            <h3>New leave request</h3>
            <form method="POST" action="">
                <div class="form-group">
                    <label for="leaveType"><i class="fas fa-tag"></i> Leave Type</label>
                    <select id="leaveType" name="leaveType" required>
                        <option value="">Select leave type</option>
                        <option value="sick">Sick Leave</option>
                        <option value="vacation">Vacation Leave</option>
                        <option value="personal">Personal Leave</option>
                        <option value="emergency">Emergency Leave</option>
                        <option value="other">Other</option>
                    </select>
                </div>

                <div class="form-group">
                    <label for="startDate"><i class="fas fa-calendar-day"></i> Start Date</label>
                    <input type="date" id="startDate" name="startDate" required>
                </div>

                <div class="form-group">
                    <label for="endDate"><i class="fas fa-calendar-day"></i> End Date</label>
                    <input type="date" id="endDate" name="endDate" required>
                </div>

                <div class="form-group">
                    <label for="reason"><i class="fas fa-comment-dots"></i> Reason</label>
                    <textarea id="reason" name="reason" rows="4" placeholder="Provide a detailed reason for your leave request" required></textarea>
                </div>

                <button type="submit" name="submit_leave" class="btn btn-primary">
                    Submit Request
                </button>
            </form>
        </div>

        <div class="card">
            <h3><i class="fas fa-history"></i> Leave history</h3>
            <table>
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Reason</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($leave = $leaves->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo ucfirst($leave['leave_type']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($leave['start_date'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($leave['end_date'])); ?></td>
                            <td><?php echo htmlspecialchars($leave['reason']); ?></td>
                            <td><span class="status-<?php echo $leave['status']; ?>"><?php echo ucfirst($leave['status']); ?></span></td>
                            <td>
                                <?php if ($leave['status'] === 'pending'): ?>
                                    <a href="?delete=<?php echo $leave['id']; ?>" class="btn btn-small btn-danger" onclick="return confirm('Are you sure?')">
                                        <i class="fas fa-trash"></i> Delete
                                    </a>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>
</body>
</html>
