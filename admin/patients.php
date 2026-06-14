<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$page_title = 'إدارة المرضى';

$patients = $conn->query("SELECT p.*, u.full_name AS doctor_name FROM patients p LEFT JOIN users u ON p.created_by=u.id ORDER BY p.created_at DESC");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="fas fa-users" style="color:var(--accent)"></i> إدارة المرضى</h1></div>
    <a href="../doctor/new_patient.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> مريض جديد</a>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> قائمة المرضى الكاملة</h3>
        <div class="search-bar" style="width:280px">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="بحث بالاسم أو رقم الملف...">
        </div>
    </div>
    <div class="table-wrap">
        <table id="patientsTable">
            <thead>
                <tr>
                    <th>رقم الملف</th>
                    <th>اسم المريض</th>
                    <th>الجنس</th>
                    <th>فصيلة الدم</th>
                    <th>الهاتف</th>
                    <th>أضافه</th>
                    <th>تاريخ الإضافة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php while($p = $patients->fetch_assoc()): ?>
            <tr>
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['file_number']) ?></span></td>
                <td><strong><?= htmlspecialchars($p['full_name']) ?></strong></td>
                <td><?= $p['gender']==='male' ? '<span class="badge badge-blue">ذكر</span>' : '<span class="badge badge-orange">أنثى</span>' ?></td>
                <td><span class="badge badge-red"><?= $p['blood_type'] ?></span></td>
                <td><?= htmlspecialchars($p['phone'] ?? '—') ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($p['doctor_name'] ?? '—') ?></td>
                <td style="font-size:12px;color:var(--gray-700)"><?= formatDate($p['created_at']) ?></td>
                <td>
                    <a href="../doctor/patient_profile.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary">
                        <i class="fas fa-eye"></i> عرض
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<script>searchTable('searchInput','patientsTable');</script>
<?php require_once '../includes/footer.php'; ?>
