<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();
$page_title = 'قائمة المرضى';
$uid = $_SESSION['user_id'];

$search = clean($conn, $_GET['q'] ?? '');
$where = "WHERE p.hospital_id = {$_SESSION['hospital_id']}";
if ($_SESSION['user_role'] === 'doctor') $where .= " AND p.created_by = $uid";
if ($search) $where .= " AND (p.full_name LIKE '%$search%' OR p.file_number LIKE '%$search%' OR p.national_id LIKE '%$search%')";

$patients = $conn->query("SELECT p.*, u.full_name AS doctor_name, (SELECT COUNT(*) FROM visits WHERE patient_id=p.id) AS visit_count FROM patients p LEFT JOIN users u ON p.created_by=u.id $where ORDER BY p.created_at DESC");

require_once '../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="fas fa-users" style="color:var(--accent)"></i> قائمة المرضى</h1></div>
    <a href="new_patient.php" class="btn btn-primary"><i class="fas fa-user-plus"></i> مريض جديد</a>
</div>

<div class="card" style="margin-bottom:18px">
    <div class="card-body" style="padding:16px 22px">
        <form method="GET" style="display:flex;gap:12px;align-items:center">
            <div class="search-bar" style="flex:1">
                <i class="fas fa-search"></i>
                <input type="text" name="q" placeholder="بحث بالاسم، رقم الملف، أو الرقم الوطني..." value="<?= htmlspecialchars($search) ?>">
            </div>
            <button type="submit" class="btn btn-primary"><i class="fas fa-search"></i> بحث</button>
            <?php if ($search): ?><a href="patients.php" class="btn btn-light"><i class="fas fa-times"></i> مسح</a><?php endif; ?>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> النتائج (<?= $patients->num_rows ?> مريض)</h3>
    </div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>رقم الملف</th>
                    <th>اسم المريض</th>
                    <th>الجنس</th>
                    <th>تاريخ الميلاد</th>
                    <th>فصيلة الدم</th>
                    <th>الهاتف</th>
                    <th>عدد الزيارات</th>
                    <th>الأمراض المزمنة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php if ($patients->num_rows === 0): ?>
            <tr><td colspan="9" style="text-align:center;padding:40px;color:var(--gray-500)">
                <i class="fas fa-search" style="font-size:32px;margin-bottom:10px;display:block"></i>
                لا توجد نتائج
            </td></tr>
            <?php endif; ?>
            <?php while($p = $patients->fetch_assoc()): ?>
            <tr>
                <td><span class="badge badge-blue"><?= htmlspecialchars($p['file_number']) ?></span></td>
                <td>
                    <a href="patient_profile.php?id=<?= $p['id'] ?>" style="color:var(--primary);font-weight:700;text-decoration:none">
                        <?= htmlspecialchars($p['full_name']) ?>
                    </a>
                </td>
                <td><?= $p['gender']==='male' ? '<span class="badge badge-blue"><i class="fas fa-mars"></i> ذكر</span>' : '<span class="badge badge-orange"><i class="fas fa-venus"></i> أنثى</span>' ?></td>
                <td style="font-size:13px"><?= formatDate($p['dob']) ?> <span style="color:var(--gray-500)">(<?= calcAge($p['dob']) ?>)</span></td>
                <td><span class="badge badge-red"><?= $p['blood_type'] ?></span></td>
                <td style="font-size:13px"><?= htmlspecialchars($p['phone'] ?? '—') ?></td>
                <td><span class="badge badge-gray"><i class="fas fa-stethoscope"></i> <?= $p['visit_count'] ?></span></td>
                <td style="font-size:12px;max-width:160px;overflow:hidden;text-overflow:ellipsis;white-space:nowrap;color:var(--danger)">
                    <?= htmlspecialchars(substr($p['chronic_diseases'] ?? '—', 0, 50)) ?>
                </td>
                <td>
                    <a href="patient_profile.php?id=<?= $p['id'] ?>" class="btn btn-sm btn-primary"><i class="fas fa-folder-open"></i> الملف</a>
                    <a href="new_visit.php?patient_id=<?= $p['id'] ?>" class="btn btn-sm btn-success"><i class="fas fa-plus"></i> زيارة</a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once '../includes/footer.php'; ?>
