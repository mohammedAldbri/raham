<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();

$page_title = 'لوحة التحكم';

// إحصائيات
$stats = [];
$stats['doctors']  = $conn->query("SELECT COUNT(*) FROM users WHERE role='doctor' AND is_active=1")->fetch_row()[0];
$stats['patients'] = $conn->query("SELECT COUNT(*) FROM patients")->fetch_row()[0];
$stats['visits']   = $conn->query("SELECT COUNT(*) FROM visits")->fetch_row()[0];
$stats['today']    = $conn->query("SELECT COUNT(*) FROM visits WHERE DATE(visit_date)=CURDATE()")->fetch_row()[0];

// آخر المرضى
$recent_patients = $conn->query("SELECT p.*, u.full_name AS doctor_name FROM patients p LEFT JOIN users u ON p.created_by = u.id ORDER BY p.created_at DESC LIMIT 8");

// آخر الزيارات
$recent_visits = $conn->query("SELECT v.*, p.full_name AS patient_name, u.full_name AS doctor_name FROM visits v JOIN patients p ON v.patient_id=p.id JOIN users u ON v.doctor_id=u.id ORDER BY v.visit_date DESC LIMIT 6");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-chart-pie" style="color:var(--primary)"></i> لوحة التحكم</h1>
        <p>مرحباً <?= htmlspecialchars($user['name']) ?> — <?= date('l، d F Y') ?></p>
    </div>
</div>

<!-- Stats -->
<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-user-md"></i></div>
        <div><div class="stat-number"><?= $stats['doctors'] ?></div><div class="stat-label">الأطباء النشطون</div></div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div><div class="stat-number"><?= $stats['patients'] ?></div><div class="stat-label">إجمالي المرضى</div></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-stethoscope"></i></div>
        <div><div class="stat-number"><?= $stats['visits'] ?></div><div class="stat-label">إجمالي الزيارات</div></div>
    </div>
    <div class="stat-card red">
        <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
        <div><div class="stat-number"><?= $stats['today'] ?></div><div class="stat-label">زيارات اليوم</div></div>
    </div>
</div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px;flex-wrap:wrap">

<!-- آخر المرضى -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users" style="color:var(--accent)"></i> آخر المرضى المضافين</h3>
        <a href="patients.php" class="btn btn-sm btn-light">عرض الكل</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>اسم المريض</th><th>رقم الملف</th><th>الجنس</th><th>أضافه</th></tr></thead>
            <tbody>
            <?php while($r = $recent_patients->fetch_assoc()): ?>
            <tr>
                <td><a href="../doctor/patient_profile.php?id=<?= $r['id'] ?>" style="color:var(--primary);font-weight:600"><?= htmlspecialchars($r['full_name']) ?></a></td>
                <td><span class="badge badge-blue"><?= $r['file_number'] ?></span></td>
                <td><?= $r['gender']==='male' ? '<span class="badge badge-blue">ذكر</span>' : '<span class="badge badge-orange">أنثى</span>' ?></td>
                <td style="font-size:12px;color:var(--gray-700)"><?= htmlspecialchars($r['doctor_name'] ?? '—') ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- آخر الزيارات -->
<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-stethoscope" style="color:var(--primary)"></i> آخر الزيارات</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>المريض</th><th>الطبيب</th><th>التاريخ</th></tr></thead>
            <tbody>
            <?php while($v = $recent_visits->fetch_assoc()): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($v['patient_name']) ?></td>
                <td style="color:var(--primary);font-size:13px"><?= htmlspecialchars($v['doctor_name']) ?></td>
                <td style="font-size:12px;color:var(--gray-700)"><?= formatDate($v['visit_date']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

</div>

<?php require_once '../includes/footer.php'; ?>
