<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();
$page_title = 'لوحة الطبيب';
$uid = $_SESSION['user_id'];

$my_patients = $conn->query("SELECT COUNT(*) FROM patients WHERE created_by=$uid")->fetch_row()[0];
$my_visits   = $conn->query("SELECT COUNT(*) FROM visits WHERE doctor_id=$uid")->fetch_row()[0];
$today_visits = $conn->query("SELECT COUNT(*) FROM visits WHERE doctor_id=$uid AND DATE(visit_date)=CURDATE()")->fetch_row()[0];

$recent = $conn->query("SELECT p.*, v.visit_date, v.diagnosis FROM patients p LEFT JOIN visits v ON v.id=(SELECT id FROM visits WHERE patient_id=p.id ORDER BY visit_date DESC LIMIT 1) WHERE p.created_by=$uid ORDER BY p.created_at DESC LIMIT 8");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-home" style="color:var(--primary)"></i> مرحباً <?= htmlspecialchars($user['name']) ?></h1>
        <p><?= date('l، d F Y') ?> — <?= htmlspecialchars($user['hospital']) ?></p>
    </div>
    <a href="new_patient.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> مريض جديد</a>
</div>

<div class="stats-grid">
    <div class="stat-card blue">
        <div class="stat-icon"><i class="fas fa-users"></i></div>
        <div><div class="stat-number"><?= $my_patients ?></div><div class="stat-label">مرضاي</div></div>
    </div>
    <div class="stat-card green">
        <div class="stat-icon"><i class="fas fa-stethoscope"></i></div>
        <div><div class="stat-number"><?= $my_visits ?></div><div class="stat-label">إجمالي الزيارات</div></div>
    </div>
    <div class="stat-card orange">
        <div class="stat-icon"><i class="fas fa-calendar-day"></i></div>
        <div><div class="stat-number"><?= $today_visits ?></div><div class="stat-label">زيارات اليوم</div></div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-users" style="color:var(--accent)"></i> آخر المرضى</h3>
        <a href="patients.php" class="btn btn-sm btn-light">عرض الكل</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>رقم الملف</th><th>اسم المريض</th><th>فصيلة الدم</th><th>آخر زيارة</th><th>التشخيص الأخير</th><th></th></tr></thead>
            <tbody>
            <?php while($p = $recent->fetch_assoc()): ?>
            <tr>
                <td><span class="badge badge-blue"><?= $p['file_number'] ?></span></td>
                <td><strong><?= htmlspecialchars($p['full_name']) ?></strong></td>
                <td><span class="badge badge-red"><?= $p['blood_type'] ?></span></td>
                <td style="font-size:12px;color:var(--gray-700)"><?= $p['visit_date'] ? formatDate($p['visit_date']) : '—' ?></td>
                <td style="font-size:13px;max-width:200px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(substr($p['diagnosis'] ?? '—', 0, 60)) ?></td>
                <td><a href="patient_profile.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-folder-open"></i> فتح الملف</a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
