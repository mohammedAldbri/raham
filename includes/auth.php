<?php
session_start();

function isLoggedIn() {
    return isset($_SESSION['user_id']);
}

function requireLogin() {
    if (!isLoggedIn()) {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

function requireAdmin() {
    requireLogin();
    if ($_SESSION['user_role'] !== 'admin') {
        header('Location: ' . SITE_URL . '/doctor/dashboard.php');
        exit;
    }
}

function requireDoctor() {
    requireLogin();
    if (!in_array($_SESSION['user_role'], ['admin', 'doctor'])) {
        header('Location: ' . SITE_URL . '/index.php');
        exit;
    }
}

function getCurrentUser() {
    return [
        'id'       => $_SESSION['user_id'] ?? null,
        'name'     => $_SESSION['user_name'] ?? '',
        'role'     => $_SESSION['user_role'] ?? '',
        'hospital' => $_SESSION['hospital_name'] ?? '',
        'hospital_id' => $_SESSION['hospital_id'] ?? null,
    ];
}
?>
