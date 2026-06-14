<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

if (isLoggedIn()) {
    logActivity($conn, $_SESSION['user_id'], 'تسجيل خروج', '');
}
session_destroy();
header('Location: ' . SITE_URL . '/index.php');
exit;
?>
