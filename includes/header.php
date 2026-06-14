<?php
$user = getCurrentUser();
$page_title = $page_title ?? SITE_NAME;
?>
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($page_title) ?> — <?= SITE_NAME ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="<?= SITE_URL ?>/assets/css/style.css">
</head>
<body>

<div class="app-wrapper">
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand">
            <div class="brand-icon"><i class="fas fa-heartbeat"></i></div>
            <div class="brand-text">
                <span class="brand-title">الكتيب الصحي</span>
                <span class="brand-hospital"><?= htmlspecialchars($user['hospital']) ?></span>
            </div>
        </div>

        <nav class="sidebar-nav">
            <?php if ($user['role'] === 'admin'): ?>
            <div class="nav-section-label">لوحة التحكم</div>
            <a href="<?= SITE_URL ?>/admin/dashboard.php" class="nav-item <?= (basename($_SERVER['PHP_SELF'])=='dashboard.php' && strpos($_SERVER['PHP_SELF'],'admin')!==false) ? 'active':'' ?>">
                <i class="fas fa-chart-pie"></i><span>الرئيسية</span>
            </a>
            <a href="<?= SITE_URL ?>/admin/doctors.php" class="nav-item <?= (basename($_SERVER['PHP_SELF'])=='doctors.php') ? 'active':'' ?>">
                <i class="fas fa-user-md"></i><span>الأطباء</span>
            </a>
            <a href="<?= SITE_URL ?>/admin/patients.php" class="nav-item <?= (basename($_SERVER['PHP_SELF'])=='patients.php') ? 'active':'' ?>">
                <i class="fas fa-users"></i><span>المرضى</span>
            </a>
            <div class="nav-section-label">التقارير</div>
            <a href="<?= SITE_URL ?>/admin/reports.php" class="nav-item">
                <i class="fas fa-file-medical-alt"></i><span>التقارير</span>
            </a>
            <a href="<?= SITE_URL ?>/admin/activity.php" class="nav-item">
                <i class="fas fa-history"></i><span>سجل النشاطات</span>
            </a>
            <?php else: ?>
            <div class="nav-section-label">القائمة الرئيسية</div>
            <a href="<?= SITE_URL ?>/doctor/dashboard.php" class="nav-item <?= (basename($_SERVER['PHP_SELF'])=='dashboard.php') ? 'active':'' ?>">
                <i class="fas fa-home"></i><span>الرئيسية</span>
            </a>
            <a href="<?= SITE_URL ?>/doctor/patients.php" class="nav-item <?= (basename($_SERVER['PHP_SELF'])=='patients.php') ? 'active':'' ?>">
                <i class="fas fa-users"></i><span>مرضاي</span>
            </a>
            <a href="<?= SITE_URL ?>/doctor/new_patient.php" class="nav-item">
                <i class="fas fa-user-plus"></i><span>مريض جديد</span>
            </a>
            <div class="nav-section-label">الزيارات</div>
            <a href="<?= SITE_URL ?>/doctor/visits.php" class="nav-item">
                <i class="fas fa-stethoscope"></i><span>الزيارات</span>
            </a>
            <?php endif; ?>
        </nav>

        <div class="sidebar-footer">
            <div class="user-info">
                <div class="user-avatar"><i class="fas fa-user-circle"></i></div>
                <div>
                    <div class="user-name"><?= htmlspecialchars($user['name']) ?></div>
                    <div class="user-role"><?= $user['role']==='admin' ? 'مدير النظام' : 'طبيب' ?></div>
                </div>
            </div>
            <a href="<?= SITE_URL ?>/logout.php" class="logout-btn" title="تسجيل الخروج">
                <i class="fas fa-sign-out-alt"></i>
            </a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-content">
        <header class="top-bar">
            <button class="sidebar-toggle" onclick="toggleSidebar()">
                <i class="fas fa-bars"></i>
            </button>
            <div class="topbar-title"><?= htmlspecialchars($page_title) ?></div>
            <div class="topbar-right">
                <span class="badge-role <?= $user['role'] ?>">
                    <?= $user['role']==='admin' ? '<i class="fas fa-shield-alt"></i> مدير' : '<i class="fas fa-user-md"></i> طبيب' ?>
                </span>
            </div>
        </header>

        <div class="page-content">
