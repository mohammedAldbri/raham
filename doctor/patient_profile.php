<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header('Location: patients.php'); exit; }

$stmt = $conn->prepare("SELECT p.*, u.full_name AS doctor_name, h.name AS hospital_name FROM patients p LEFT JOIN users u ON p.created_by=u.id LEFT JOIN hospitals h ON p.hospital_id=h.id WHERE p.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header('Location: patients.php'); exit; }

$page_title = 'ملف: ' . $p['full_name'];

// جلب الزيارات
$visits = $conn->query("SELECT v.*, u.full_name AS dname, u.specialty FROM visits v JOIN users u ON v.doctor_id=u.id WHERE v.patient_id=$id ORDER BY v.visit_date DESC");

// جلب الوصفات
$prescriptions = $conn->query("SELECT pr.*, u.full_name AS dname FROM prescriptions pr JOIN users u ON pr.doctor_id=u.id WHERE pr.patient_id=$id ORDER BY pr.created_at DESC LIMIT 20");

// جلب التحاليل
$labs = $conn->query("SELECT l.*, u.full_name AS dname FROM lab_results l JOIN users u ON l.doctor_id=u.id WHERE l.patient_id=$id ORDER BY l.created_at DESC");

// جلب الأشعة
$radios = $conn->query("SELECT r.*, u.full_name AS dname FROM radiology r JOIN users u ON r.doctor_id=u.id WHERE r.patient_id=$id ORDER BY r.created_at DESC");

require_once '../includes/header.php';
?>

<?php if (isset($_GET['new'])): ?>
<div class="alert alert-success"><i class="fas fa-check-circle"></i> تم إضافة المريض بنجاح! رقم الملف: <strong><?= $p['file_number'] ?></strong></div>
<?php endif; ?>

<!-- رأس الملف -->
<div class="card" style="margin-bottom:24px">
    <div class="patient-profile-header">
        <div class="patient-avatar-large">
            <i class="fas fa-<?= $p['gender']==='male' ? 'male' : 'female' ?>"></i>
        </div>
        <div class="patient-meta" style="flex:1">
            <h2><?= htmlspecialchars($p['full_name']) ?></h2>
            <p><?= htmlspecialchars($p['hospital_name']) ?> — <?= date('Y') ?></p>
            <div class="patient-tags">
                <span class="patient-tag"><i class="fas fa-folder"></i> <?= $p['file_number'] ?></span>
                <span class="patient-tag"><i class="fas fa-tint"></i> <?= $p['blood_type'] ?></span>
                <span class="patient-tag"><i class="fas fa-birthday-cake"></i> <?= calcAge($p['dob']) ?></span>
                <?php if ($p['chronic_diseases']): ?>
                <span class="patient-tag" style="background:rgba(231,76,60,.3)"><i class="fas fa-exclamation-triangle"></i> أمراض مزمنة</span>
                <?php endif; ?>
                <?php if ($p['allergies']): ?>
                <span class="patient-tag" style="background:rgba(243,156,18,.3)"><i class="fas fa-allergies"></i> حساسية</span>
                <?php endif; ?>
            </div>
        </div>
        <div class="no-print" style="display:flex;flex-direction:column;gap:8px">
            <button onclick="printBooklet()" class="btn btn-light btn-sm"><i class="fas fa-print"></i> طباعة الكتيب</button>
            <a href="new_visit.php?patient_id=<?= $id ?>" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> زيارة جديدة</a>
            <a href="edit_patient.php?id=<?= $id ?>" class="btn btn-warning btn-sm"><i class="fas fa-edit"></i> تعديل البيانات</a>
        </div>
    </div>

    <!-- البيانات التفصيلية -->
    <div class="card-body">
        <div class="info-grid">
            <div class="info-item">
                <label><i class="fas fa-id-card"></i> الرقم الوطني</label>
                <span><?= htmlspecialchars($p['national_id'] ?? '—') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-birthday-cake"></i> تاريخ الميلاد</label>
                <span><?= formatDate($p['dob']) ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-venus-mars"></i> الجنس</label>
                <span><?= $p['gender']==='male' ? 'ذكر' : 'أنثى' ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-tint"></i> فصيلة الدم</label>
                <span style="color:var(--danger);font-weight:800"><?= $p['blood_type'] ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-phone"></i> الهاتف</label>
                <span><?= htmlspecialchars($p['phone'] ?? '—') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-phone-alt"></i> هاتف الطوارئ</label>
                <span><?= htmlspecialchars($p['emergency_phone'] ?? '—') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-map-marker-alt"></i> العنوان</label>
                <span><?= htmlspecialchars($p['address'] ?? '—') ?></span>
            </div>
            <div class="info-item">
                <label><i class="fas fa-user-md"></i> الطبيب المعالج</label>
                <span><?= htmlspecialchars($p['doctor_name'] ?? '—') ?></span>
            </div>
        </div>

        <?php if ($p['allergies'] || $p['chronic_diseases']): ?>
        <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-top:20px">
            <?php if ($p['allergies']): ?>
            <div style="background:#fef9e7;border:1px solid #f9e79f;border-radius:8px;padding:14px">
                <div style="font-weight:700;color:var(--warning);margin-bottom:6px"><i class="fas fa-allergies"></i> الحساسية</div>
                <div style="font-size:14px"><?= nl2br(htmlspecialchars($p['allergies'])) ?></div>
            </div>
            <?php endif; ?>
            <?php if ($p['chronic_diseases']): ?>
            <div style="background:#fdf2f0;border:1px solid #f1948a;border-radius:8px;padding:14px">
                <div style="font-weight:700;color:var(--danger);margin-bottom:6px"><i class="fas fa-exclamation-triangle"></i> الأمراض المزمنة</div>
                <div style="font-size:14px"><?= nl2br(htmlspecialchars($p['chronic_diseases'])) ?></div>
            </div>
            <?php endif; ?>
        </div>
        <?php endif; ?>

        <?php if ($p['notes']): ?>
        <div style="margin-top:16px;background:var(--primary-lt);border:1px solid #aed6f1;border-radius:8px;padding:14px">
            <div style="font-weight:700;color:var(--primary);margin-bottom:6px"><i class="fas fa-sticky-note"></i> ملاحظات</div>
            <div style="font-size:14px"><?= nl2br(htmlspecialchars($p['notes'])) ?></div>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Tabs -->
<div style="display:flex;gap:0;margin-bottom:20px;border-bottom:2px solid var(--gray-200);flex-wrap:wrap" class="no-print">
    <?php
    $tabs = [
        'visits'    => ['label'=>'الزيارات', 'icon'=>'stethoscope', 'count'=>$visits->num_rows],
        'rx'        => ['label'=>'الوصفات', 'icon'=>'prescription-bottle-alt', 'count'=>$prescriptions->num_rows],
        'lab'       => ['label'=>'التحاليل', 'icon'=>'flask', 'count'=>$labs->num_rows],
        'radio'     => ['label'=>'الأشعة', 'icon'=>'x-ray', 'count'=>$radios->num_rows],
    ];
    $active_tab = $_GET['tab'] ?? 'visits';
    foreach ($tabs as $key => $t):
    ?>
    <a href="?id=<?= $id ?>&tab=<?= $key ?>" style="padding:12px 22px;font-size:14px;font-weight:600;text-decoration:none;border-bottom:3px solid <?= $active_tab===$key ? 'var(--primary)' : 'transparent' ?>;color:<?= $active_tab===$key ? 'var(--primary)' : 'var(--gray-700)' ?>;display:flex;align-items:center;gap:7px">
        <i class="fas fa-<?= $t['icon'] ?>"></i> <?= $t['label'] ?>
        <span style="background:<?= $active_tab===$key ? 'var(--primary)' : 'var(--gray-300)' ?>;color:<?= $active_tab===$key ? '#fff' : 'var(--gray-700)' ?>;padding:1px 8px;border-radius:10px;font-size:11px"><?= $t['count'] ?></span>
    </a>
    <?php endforeach; ?>
</div>

<!-- Tab: الزيارات -->
<?php if ($active_tab === 'visits'): ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px" class="no-print">
    <strong style="font-size:15px"><i class="fas fa-stethoscope" style="color:var(--primary)"></i> سجل الزيارات</strong>
    <a href="new_visit.php?patient_id=<?= $id ?>" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> زيارة جديدة</a>
</div>
<?php if ($visits->num_rows === 0): ?>
<div class="card"><div class="card-body" style="text-align:center;color:var(--gray-500);padding:40px"><i class="fas fa-stethoscope" style="font-size:36px;margin-bottom:12px;display:block"></i>لا توجد زيارات مسجلة</div></div>
<?php endif; ?>
<div class="timeline">
<?php while($v = $visits->fetch_assoc()): ?>
<div class="timeline-item">
    <div class="timeline-dot"></div>
    <div class="timeline-card">
        <div class="timeline-header">
            <div>
                <div class="timeline-doctor"><i class="fas fa-user-md"></i> <?= htmlspecialchars($v['dname']) ?> <?= $v['specialty'] ? "($v[specialty])" : '' ?></div>
                <div class="timeline-date"><i class="fas fa-calendar"></i> <?= formatDateTime($v['visit_date']) ?></div>
            </div>
            <div style="display:flex;gap:6px">
                <a href="edit_visit.php?id=<?= $v['id'] ?>&patient_id=<?= $id ?>" class="btn btn-sm btn-warning no-print"><i class="fas fa-edit"></i></a>
            </div>
        </div>
        <?php if ($v['chief_complaint']): ?>
        <div style="margin-bottom:10px"><span style="font-weight:700;font-size:12px;color:var(--gray-500)">الشكوى الرئيسية</span><br><?= nl2br(htmlspecialchars($v['chief_complaint'])) ?></div>
        <?php endif; ?>
        <?php if ($v['diagnosis']): ?>
        <div style="margin-bottom:10px;background:var(--primary-lt);padding:10px;border-radius:6px"><span style="font-weight:700;font-size:12px;color:var(--primary)"><i class="fas fa-diagnoses"></i> التشخيص</span><br><?= nl2br(htmlspecialchars($v['diagnosis'])) ?></div>
        <?php endif; ?>
        <?php if ($v['treatment_plan']): ?>
        <div style="margin-bottom:8px"><span style="font-weight:700;font-size:12px;color:var(--accent)"><i class="fas fa-pills"></i> خطة العلاج</span><br><?= nl2br(htmlspecialchars($v['treatment_plan'])) ?></div>
        <?php endif; ?>
        <?php if ($v['follow_up_date']): ?>
        <div style="margin-top:8px"><span class="badge badge-orange"><i class="fas fa-calendar-check"></i> موعد المتابعة: <?= formatDate($v['follow_up_date']) ?></span></div>
        <?php endif; ?>
    </div>
</div>
<?php endwhile; ?>
</div>

<!-- Tab: الوصفات -->
<?php elseif ($active_tab === 'rx'): ?>
<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px" class="no-print">
    <strong style="font-size:15px"><i class="fas fa-prescription-bottle-alt" style="color:var(--primary)"></i> الوصفات الطبية</strong>
    <a href="new_visit.php?patient_id=<?= $id ?>" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> إضافة عبر زيارة جديدة</a>
</div>
<?php if ($prescriptions->num_rows === 0): ?>
<div class="card"><div class="card-body" style="text-align:center;color:var(--gray-500);padding:40px"><i class="fas fa-prescription-bottle" style="font-size:36px;margin-bottom:12px;display:block"></i>لا توجد وصفات</div></div>
<?php endif; ?>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>اسم الدواء</th><th>الجرعة</th><th>التكرار</th><th>المدة</th><th>التعليمات</th><th>الطبيب</th><th>التاريخ</th></tr></thead>
            <tbody>
            <?php while($rx = $prescriptions->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($rx['medication_name']) ?></strong></td>
                <td><?= htmlspecialchars($rx['dosage'] ?? '—') ?></td>
                <td><?= htmlspecialchars($rx['frequency'] ?? '—') ?></td>
                <td><?= htmlspecialchars($rx['duration'] ?? '—') ?></td>
                <td style="font-size:12px"><?= htmlspecialchars(substr($rx['instructions'] ?? '—', 0, 60)) ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($rx['dname']) ?></td>
                <td style="font-size:12px;color:var(--gray-500)"><?= formatDate($rx['created_at']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tab: التحاليل -->
<?php elseif ($active_tab === 'lab'): ?>
<div style="margin-bottom:16px" class="no-print">
    <strong style="font-size:15px"><i class="fas fa-flask" style="color:var(--warning)"></i> نتائج التحاليل</strong>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>اسم التحليل</th><th>النتيجة</th><th>النطاق الطبيعي</th><th>التاريخ</th><th>ملاحظات</th><th>الطبيب</th></tr></thead>
            <tbody>
            <?php if ($labs->num_rows === 0): ?>
            <tr><td colspan="6" style="text-align:center;padding:30px;color:var(--gray-500)">لا توجد تحاليل</td></tr>
            <?php endif; ?>
            <?php while($l = $labs->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($l['test_name']) ?></strong></td>
                <td style="font-weight:700;color:var(--primary)"><?= htmlspecialchars($l['result_value'] ?? '—') ?></td>
                <td style="font-size:12px;color:var(--gray-500)"><?= htmlspecialchars($l['normal_range'] ?? '—') ?></td>
                <td style="font-size:12px"><?= formatDate($l['result_date']) ?></td>
                <td style="font-size:12px"><?= htmlspecialchars(substr($l['notes'] ?? '—', 0, 50)) ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($l['dname']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Tab: الأشعة -->
<?php elseif ($active_tab === 'radio'): ?>
<div style="margin-bottom:16px" class="no-print">
    <strong style="font-size:15px"><i class="fas fa-x-ray" style="color:var(--gray-700)"></i> نتائج الأشعة</strong>
</div>
<div class="card">
    <div class="table-wrap">
        <table>
            <thead><tr><th>نوع الأشعة</th><th>العضو/المنطقة</th><th>النتيجة</th><th>التاريخ</th><th>الطبيب</th></tr></thead>
            <tbody>
            <?php if ($radios->num_rows === 0): ?>
            <tr><td colspan="5" style="text-align:center;padding:30px;color:var(--gray-500)">لا توجد أشعة</td></tr>
            <?php endif; ?>
            <?php while($r = $radios->fetch_assoc()): ?>
            <tr>
                <td><strong><?= htmlspecialchars($r['type'] ?? '—') ?></strong></td>
                <td><?= htmlspecialchars($r['body_part'] ?? '—') ?></td>
                <td><?= nl2br(htmlspecialchars(substr($r['result'] ?? '—', 0, 100))) ?></td>
                <td style="font-size:12px"><?= formatDate($r['result_date']) ?></td>
                <td style="font-size:12px"><?= htmlspecialchars($r['dname']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<?php endif; ?>

<?php require_once '../includes/footer.php'; ?>
