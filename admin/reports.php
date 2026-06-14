<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$page_title = 'التقارير';

$patients_by_gender = $conn->query("SELECT gender, COUNT(*) AS cnt FROM patients GROUP BY gender")->fetch_all(MYSQLI_ASSOC);
$visits_by_month    = $conn->query("SELECT DATE_FORMAT(visit_date,'%Y-%m') AS m, COUNT(*) AS cnt FROM visits WHERE visit_date >= DATE_SUB(NOW(), INTERVAL 6 MONTH) GROUP BY m ORDER BY m");
$top_doctors        = $conn->query("SELECT u.full_name, COUNT(v.id) AS cnt FROM visits v JOIN users u ON v.doctor_id=u.id GROUP BY v.doctor_id ORDER BY cnt DESC LIMIT 5");
$blood_types        = $conn->query("SELECT blood_type, COUNT(*) AS cnt FROM patients GROUP BY blood_type ORDER BY cnt DESC");

require_once '../includes/header.php';
?>

<div class="page-header"><div><h1><i class="fas fa-chart-bar" style="color:var(--primary)"></i> التقارير والإحصائيات</h1></div></div>

<div style="display:grid;grid-template-columns:1fr 1fr;gap:22px">

<div class="card">
    <div class="card-header"><h3><i class="fas fa-venus-mars"></i> توزيع المرضى حسب الجنس</h3></div>
    <div class="card-body">
        <?php foreach($patients_by_gender as $r): ?>
        <div style="margin-bottom:14px">
            <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                <span><?= $r['gender']==='male' ? 'ذكور' : 'إناث' ?></span>
                <strong><?= $r['cnt'] ?></strong>
            </div>
            <div style="background:var(--gray-200);border-radius:6px;height:10px">
                <div style="background:<?= $r['gender']==='male' ? 'var(--primary)' : '#e91e8c' ?>;height:100%;border-radius:6px;width:<?= min(100, $r['cnt']*10) ?>%"></div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-tint"></i> فصائل الدم</h3></div>
    <div class="card-body">
    <div class="table-wrap"><table>
        <thead><tr><th>فصيلة الدم</th><th>العدد</th></tr></thead>
        <tbody>
        <?php while($b = $blood_types->fetch_assoc()): ?>
        <tr><td><span class="badge badge-red"><?= $b['blood_type'] ?></span></td><td><strong><?= $b['cnt'] ?></strong></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-user-md"></i> أكثر الأطباء نشاطاً</h3></div>
    <div class="card-body">
    <div class="table-wrap"><table>
        <thead><tr><th>الطبيب</th><th>عدد الزيارات</th></tr></thead>
        <tbody>
        <?php while($d = $top_doctors->fetch_assoc()): ?>
        <tr><td><?= htmlspecialchars($d['full_name']) ?></td><td><span class="badge badge-blue"><?= $d['cnt'] ?></span></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
    </div>
</div>

<div class="card">
    <div class="card-header"><h3><i class="fas fa-calendar-alt"></i> الزيارات آخر 6 أشهر</h3></div>
    <div class="card-body">
    <div class="table-wrap"><table>
        <thead><tr><th>الشهر</th><th>عدد الزيارات</th></tr></thead>
        <tbody>
        <?php while($m = $visits_by_month->fetch_assoc()): ?>
        <tr><td><?= $m['m'] ?></td><td><span class="badge badge-green"><?= $m['cnt'] ?></span></td></tr>
        <?php endwhile; ?>
        </tbody>
    </table></div>
    </div>
</div>

</div>

<?php require_once '../includes/footer.php'; ?>
