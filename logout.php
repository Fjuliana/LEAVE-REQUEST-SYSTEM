<?php
require_once 'php/functions.php';

if (isLoggedIn()) {
    createAuditLog($conn, $_SESSION['user_id'], $_SESSION['user_email'], 'logout', 'success', 'User logged out');
}

session_destroy();
header('Location: login.php');
exit();
?>
