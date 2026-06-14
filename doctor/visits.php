<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();
$page_title = 'الزيارات';
$uid = $_SESSION['user_id'];

$visits = $conn->query("SELECT v.*, p.full_name AS pname, p.file_number, u.full_name AS dname FROM visits v JOIN patients p ON v.patient_id=p.id JOIN users u ON v.doctor_id=u.id " . ($_SESSION['user_role']==='doctor' ? "WHERE v.doctor_id=$uid" : "") . " ORDER BY v.visit_date DESC LIMIT 100");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="fas fa-stethoscope" style="color:var(--primary)"></i> الزيارات الطبية</h1></div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> آخر 100 زيارة</h3>
        <div class="search-bar" style="width:260px"><i class="fas fa-search"></i><input type="text" id="si" placeholder="بحث..."></div>
    </div>
    <div class="table-wrap">
        <table id="vt">
            <thead><tr><th>المريض</th><th>رقم الملف</th><th>الطبيب</th><th>التاريخ</th><th>الشكوى</th><th>التشخيص</th><th>متابعة</th><th></th></tr></thead>
            <tbody>
            <?php while($v = $visits->fetch_assoc()): ?>
            <tr>
                <td><a href="patient_profile.php?id=<?= $v['patient_id'] ?>" style="color:var(--primary);font-weight:600"><?= htmlspecialchars($v['pname']) ?></a></td>
                <td><span class="badge badge-blue"><?= $v['file_number'] ?></span></td>
                <td style="font-size:13px"><?= htmlspecialchars($v['dname']) ?></td>
                <td style="font-size:13px"><?= formatDateTime($v['visit_date']) ?></td>
                <td style="font-size:12px;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(substr($v['chief_complaint'] ?? '—',0,50)) ?></td>
                <td style="font-size:12px;max-width:150px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap"><?= htmlspecialchars(substr($v['diagnosis'] ?? '—',0,50)) ?></td>
                <td><?= $v['follow_up_date'] ? '<span class="badge badge-orange">'.formatDate($v['follow_up_date']).'</span>' : '—' ?></td>
                <td><a href="patient_profile.php?id=<?= $v['patient_id'] ?>&tab=visits" class="btn btn-sm btn-primary"><i class="fas fa-eye"></i></a></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<script>searchTable('si','vt');</script>
<?php require_once '../includes/footer.php'; ?>
