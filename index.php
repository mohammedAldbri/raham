<?php
require_once 'includes/config.php';
require_once 'includes/auth.php';

// إذا مسجل دخوله ابعته لداشبورده
if (isLoggedIn()) {
    if ($_SESSION['user_role'] === 'admin') header('Location: admin/dashboard.php');
    else header('Location: doctor/dashboard.php');
    exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = clean($conn, $_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username && $password) {
        $stmt = $conn->prepare("SELECT u.*, h.name AS hospital_name FROM users u JOIN hospitals h ON u.hospital_id = h.id WHERE u.username = ? AND u.is_active = 1");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $user = $stmt->get_result()->fetch_assoc();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['user_id']       = $user['id'];
            $_SESSION['user_name']     = $user['full_name'];
            $_SESSION['user_role']     = $user['role'];
            $_SESSION['hospital_id']   = $user['hospital_id'];
            $_SESSION['hospital_name'] = $user['hospital_name'];

            logActivity($conn, $user['id'], 'تسجيل دخول', 'تسجيل دخول ناجح');

            if ($user['role'] === 'admin') header('Location: admin/dashboard.php');
            else header('Location: doctor/dashboard.php');
            exit;
        } else {
            $error = 'اسم المستخدم أو كلمة المرور غير صحيحة';
        }
    } else {
        $error = 'يرجى إدخال جميع البيانات';
    }
}
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>تسجيل الدخول — الكتيب الصحي الإلكتروني</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<div class="login-page">
    <div class="login-card">
        <div class="login-logo">
            <div class="logo-circle"><i class="fas fa-heartbeat"></i></div>
            <h1>الكتيب الصحي الإلكتروني</h1>
            <p>نظام إدارة الملفات الطبية للأطباء</p>
        </div>

        <?php if ($error): ?>
        <div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
        <?php endif; ?>

        <form method="POST">
            <div class="form-group" style="margin-bottom:16px">
                <label>اسم المستخدم</label>
                <div class="search-bar">
                    <i class="fas fa-user"></i>
                    <input type="text" name="username" placeholder="أدخل اسم المستخدم" value="<?= htmlspecialchars($_POST['username'] ?? '') ?>">
                </div>
            </div>
            <div class="form-group" style="margin-bottom:22px">
                <label>كلمة المرور</label>
                <div class="search-bar">
                    <i class="fas fa-lock"></i>
                    <input type="password" name="password" placeholder="أدخل كلمة المرور">
                </div>
            </div>
            <button type="submit" class="btn btn-primary" style="width:100%;justify-content:center;padding:12px">
                <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
            </button>
        </form>

        <div style="margin-top:24px; padding:16px; background:#f8f9fa; border-radius:8px; font-size:13px; color:#666;">
            <strong style="color:#1a6b9a;">بيانات التجربة:</strong><br>
            <b>أدمن:</b> admin / Admin@1234<br>
            <b>طبيب:</b> dr.ahmed / Doctor@1234
        </div>
    </div>
</div>
</body>
</html>
