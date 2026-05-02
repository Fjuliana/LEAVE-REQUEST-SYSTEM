<?php
require_once 'php/functions.php';
requireAdmin();

// Handle leave status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $leaveId = intval($_POST['leave_id']);
    $status = sanitizeInput($_POST['status']);
    $adminComment = isset($_POST['admin_comment']) ? sanitizeInput($_POST['admin_comment']) : '';
    
    if (in_array($status, ['approved', 'rejected'])) {
        $stmt = $conn->prepare("UPDATE leave_requests SET status = ?, admin_comment = ? WHERE id = ?");
        $stmt->bind_param("ssi", $status, $adminComment, $leaveId);
        $stmt->execute();
        $stmt->close();
    }
}

// Get all leave requests
$leaves = $conn->query("SELECT lr.*, u.full_name, u.email FROM leave_requests lr JOIN users u ON lr.user_id = u.id ORDER BY lr.created_at DESC");

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Get audit logs
$logs = $conn->query("SELECT * FROM audit_logs ORDER BY timestamp DESC LIMIT 100");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration — Leave Request Portal</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/admin.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body>
    <nav class="navbar">
        <div class="container navbar-inner">
            <div class="navbar-brand">
                <a href="admin-dashboard.php" class="navbar-title-link"><span class="navbar-title">Administration</span></a>
                <span class="navbar-tagline">Leave Request Portal</span>
            </div>
            <div class="nav-links">
                <span class="nav-greeting"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
                <a href="admin-dashboard.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'admin-dashboard.php' ? 'active' : ''; ?>">Overview</a>
                <a href="profile.php" class="<?php echo basename($_SERVER['PHP_SELF']) == 'profile.php' ? 'active' : ''; ?>">Profile</a>
                <a href="logout.php">Sign out</a>
            </div>
        </div>
    </nav>

    <main class="main-content">
    <div class="container">
        <div class="tabs">
            <button class="tab-btn active" onclick="showTab('leaves')">Leave Requests</button>
            <button class="tab-btn" onclick="showTab('users')">Users</button>
            <button class="tab-btn" onclick="showTab('logs')">Audit Logs</button>
        </div>

        <!-- Leave Requests Tab -->
        <div id="leavesTab" class="tab-content active">
            <div class="search-header">
                <h2>All Leave Requests</h2>
                <div class="search-field">
                    <label for="leaveSearch">Search:</label>
                    <input type="text" id="leaveSearch" placeholder="Enter full name..." onkeyup="searchTable('leavesTable', 'leaveSearch', 0)">
                </div>
            </div>
            <table id="leavesTable">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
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
                            <td><?php echo htmlspecialchars($leave['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($leave['email']); ?></td>
                            <td><?php echo ucfirst($leave['leave_type']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($leave['start_date'])); ?></td>
                            <td><?php echo date('M d, Y', strtotime($leave['end_date'])); ?></td>
                            <td><?php echo htmlspecialchars($leave['reason']); ?></td>
                            <td><span class="status-<?php echo $leave['status']; ?>"><?php echo ucfirst($leave['status']); ?></span></td>
                            <td>
                                <?php if ($leave['status'] === 'pending'): ?>
                                    <div class="action-buttons">
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="leave_id" value="<?php echo $leave['id']; ?>">
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit" name="update_status" class="btn btn-small btn-success">Approve</button>
                                        </form>
                                        <form method="POST" style="display: inline;">
                                            <input type="hidden" name="leave_id" value="<?php echo $leave['id']; ?>">
                                            <input type="hidden" name="status" value="rejected">
                                            <button type="submit" name="update_status" class="btn btn-small btn-danger">Reject</button>
                                        </form>
                                    </div>
                                <?php else: ?>
                                    -
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Users Tab -->
        <div id="usersTab" class="tab-content">
            <div class="search-header">
                <h2>All Users</h2>
                <div class="search-field">
                    <label for="userSearch">Search:</label>
                    <input type="text" id="userSearch" placeholder="Enter full name or email..." onkeyup="searchTable('usersTable', 'userSearch', 0, 1)">
                </div>
            </div>
            <table id="usersTable">
                <thead>
                    <tr>
                        <th>Full Name</th>
                        <th>Email</th>
                        <th>Role</th>
                        <th>Registered</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($user = $users->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($user['full_name']); ?></td>
                            <td><?php echo htmlspecialchars($user['email']); ?></td>
                            <td><?php echo ucfirst($user['role']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($user['created_at'])); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <!-- Audit Logs Tab -->
        <div id="logsTab" class="tab-content">
            <div class="search-header">
                <h2>Audit Logs</h2>
                <div class="search-field">
                    <label for="logSearch">Search:</label>
                    <input type="text" id="logSearch" placeholder="Email, action, or status..." onkeyup="searchTable('logsTable', 'logSearch', 1, 2, 3)">
                </div>
            </div>
            <table id="logsTable">
                <thead>
                    <tr>
                        <th>Timestamp</th>
                        <th>User</th>
                        <th>Action</th>
                        <th>Status</th>
                        <th>Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($log = $logs->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo date('M d, Y H:i:s', strtotime($log['timestamp'])); ?></td>
                            <td><?php echo htmlspecialchars($log['user_email'] ?? 'System'); ?></td>
                            <td><?php echo htmlspecialchars($log['action']); ?></td>
                            <td><span class="status-<?php echo $log['status']; ?>"><?php echo ucfirst($log['status']); ?></span></td>
                            <td><?php echo htmlspecialchars($log['details'] ?? '-'); ?></td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    </main>
    <?php require_once 'php/site_footer.php'; ?>

    <script>
        function showTab(tabName) {
            document.querySelectorAll('.tab-content').forEach(tab => tab.classList.remove('active'));
            document.querySelectorAll('.tab-btn').forEach(btn => btn.classList.remove('active'));
            
            document.getElementById(tabName + 'Tab').classList.add('active');
            event.target.classList.add('active');
        }

        function searchTable(tableId, inputId, ...columnIndexes) {
            const input = document.getElementById(inputId);
            const filter = input.value.toLowerCase();
            const table = document.getElementById(tableId);
            const tr = table.getElementsByTagName('tr');

            for (let i = 1; i < tr.length; i++) {
                let showRow = false;
                const tds = tr[i].getElementsByTagName('td');
                
                for (let colIndex of columnIndexes) {
                    if (colIndex < tds.length) {
                        const cellText = tds[colIndex].textContent || tds[colIndex].innerText;
                        if (cellText.toLowerCase().indexOf(filter) > -1) {
                            showRow = true;
                            break;
                        }
                    }
                }
                
                tr[i].style.display = showRow ? '' : 'none';
            }
        }
    </script>
</body>
</html>
