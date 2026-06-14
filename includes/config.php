<?php
// =============================================
// إعدادات قاعدة البيانات
// =============================================
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'health_booklet');

define('SITE_NAME', 'الكتيب الصحي الإلكتروني');
define('SITE_URL', 'http://localhost/health_booklet');

// الاتصال بقاعدة البيانات
$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
$conn->set_charset("utf8mb4");

if ($conn->connect_error) {
    die('<div style="font-family:Arial;direction:rtl;padding:20px;color:red;">خطأ في الاتصال بقاعدة البيانات: ' . $conn->connect_error . '</div>');
}

// دالة تنظيف المدخلات
function clean($conn, $data) {
    return $conn->real_escape_string(htmlspecialchars(trim($data)));
}

// دالة تسجيل النشاط
function logActivity($conn, $user_id, $action, $details = '') {
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $stmt = $conn->prepare("INSERT INTO activity_log (user_id, action, details, ip_address) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $user_id, $action, $details, $ip);
    $stmt->execute();
}

// دالة تنسيق التاريخ
function formatDate($date) {
    if (!$date) return '—';
    return date('d/m/Y', strtotime($date));
}

function formatDateTime($dt) {
    if (!$dt) return '—';
    return date('d/m/Y h:i A', strtotime($dt));
}

// حساب العمر
function calcAge($dob) {
    if (!$dob) return '—';
    $birth = new DateTime($dob);
    $today = new DateTime();
    return $birth->diff($today)->y . ' سنة';
}
?>
