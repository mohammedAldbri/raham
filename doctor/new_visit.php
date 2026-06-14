<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();

$patient_id = (int)($_GET['patient_id'] ?? $_POST['patient_id'] ?? 0);
if (!$patient_id) { header('Location: patients.php'); exit; }

$stmt = $conn->prepare("SELECT * FROM patients WHERE id=?");
$stmt->bind_param("i", $patient_id);
$stmt->execute();
$patient = $stmt->get_result()->fetch_assoc();
if (!$patient) { header('Location: patients.php'); exit; }

$page_title = 'زيارة جديدة — ' . $patient['full_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $uid = $_SESSION['user_id'];
    $visit_date    = clean($conn, $_POST['visit_date']);
    $complaint     = clean($conn, $_POST['chief_complaint']);
    $diagnosis     = clean($conn, $_POST['diagnosis']);
    $treatment     = clean($conn, $_POST['treatment_plan']);
    $notes         = clean($conn, $_POST['notes']);
    $follow_up     = clean($conn, $_POST['follow_up_date']) ?: null;

    $stmt = $conn->prepare("INSERT INTO visits (patient_id,doctor_id,visit_date,chief_complaint,diagnosis,treatment_plan,notes,follow_up_date) VALUES (?,?,?,?,?,?,?,?)");
    $stmt->bind_param("iisssss" . ($follow_up ? "s" : "s"), $patient_id, $uid, $visit_date, $complaint, $diagnosis, $treatment, $notes, $follow_up);
    $stmt->execute();
    $visit_id = $conn->insert_id;

    // حفظ الوصفات
    $meds = $_POST['med_name'] ?? [];
    foreach ($meds as $i => $med_name) {
        if (trim($med_name) === '') continue;
        $mn = clean($conn, $med_name);
        $md = clean($conn, $_POST['med_dose'][$i] ?? '');
        $mf = clean($conn, $_POST['med_freq'][$i] ?? '');
        $mdu= clean($conn, $_POST['med_duration'][$i] ?? '');
        $mi = clean($conn, $_POST['med_instructions'][$i] ?? '');
        $st2 = $conn->prepare("INSERT INTO prescriptions (visit_id,patient_id,doctor_id,medication_name,dosage,frequency,duration,instructions) VALUES (?,?,?,?,?,?,?,?)");
        $st2->bind_param("iiisssss", $visit_id, $patient_id, $uid, $mn, $md, $mf, $mdu, $mi);
        $st2->execute();
    }

    // حفظ التحاليل
    $tests = $_POST['lab_name'] ?? [];
    foreach ($tests as $i => $lab_name) {
        if (trim($lab_name) === '') continue;
        $ln = clean($conn, $lab_name);
        $lr = clean($conn, $_POST['lab_result'][$i] ?? '');
        $ll = clean($conn, $_POST['lab_range'][$i] ?? '');
        $ld = clean($conn, $_POST['lab_date'][$i] ?? date('Y-m-d'));
        $lno= clean($conn, $_POST['lab_notes'][$i] ?? '');
        $st3 = $conn->prepare("INSERT INTO lab_results (visit_id,patient_id,doctor_id,test_name,result_value,normal_range,result_date,notes) VALUES (?,?,?,?,?,?,?,?)");
        $st3->bind_param("iiisssss", $visit_id, $patient_id, $uid, $ln, $lr, $ll, $ld, $lno);
        $st3->execute();
    }

    // حفظ الأشعة
    $rays = $_POST['ray_type'] ?? [];
    foreach ($rays as $i => $ray_type) {
        if (trim($ray_type) === '') continue;
        $rt = clean($conn, $ray_type);
        $rb = clean($conn, $_POST['ray_body'][$i] ?? '');
        $rr = clean($conn, $_POST['ray_result'][$i] ?? '');
        $rd = clean($conn, $_POST['ray_date'][$i] ?? date('Y-m-d'));
        $st4 = $conn->prepare("INSERT INTO radiology (visit_id,patient_id,doctor_id,type,body_part,result,result_date) VALUES (?,?,?,?,?,?,?)");
        $st4->bind_param("iiissss", $visit_id, $patient_id, $uid, $rt, $rb, $rr, $rd);
        $st4->execute();
    }

    logActivity($conn, $uid, 'إضافة زيارة', "زيارة للمريض $patient_id");
    header("Location: patient_profile.php?id=$patient_id&tab=visits&saved=1"); exit;
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div>
        <h1><i class="fas fa-stethoscope" style="color:var(--accent)"></i> زيارة جديدة</h1>
        <p>المريض: <strong><?= htmlspecialchars($patient['full_name']) ?></strong> — رقم الملف: <?= $patient['file_number'] ?></p>
    </div>
    <a href="patient_profile.php?id=<?= $patient_id ?>" class="btn btn-light"><i class="fas fa-arrow-right"></i> رجوع</a>
</div>

<!-- معلومات سريعة -->
<div style="display:flex;gap:12px;flex-wrap:wrap;margin-bottom:22px">
    <span class="badge badge-red" style="font-size:13px;padding:6px 14px"><i class="fas fa-tint"></i> <?= $patient['blood_type'] ?></span>
    <?php if ($patient['allergies']): ?>
    <span class="badge badge-orange" style="font-size:13px;padding:6px 14px"><i class="fas fa-allergies"></i> <?= htmlspecialchars(substr($patient['allergies'],0,40)) ?></span>
    <?php endif; ?>
    <?php if ($patient['chronic_diseases']): ?>
    <span class="badge badge-red" style="font-size:13px;padding:6px 14px"><i class="fas fa-heartbeat"></i> <?= htmlspecialchars(substr($patient['chronic_diseases'],0,60)) ?></span>
    <?php endif; ?>
</div>

<form method="POST">
    <input type="hidden" name="patient_id" value="<?= $patient_id ?>">

    <!-- بيانات الزيارة -->
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-notes-medical" style="color:var(--primary)"></i> بيانات الزيارة</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group form-full">
                    <label>تاريخ ووقت الزيارة <span class="req">*</span></label>
                    <input type="datetime-local" name="visit_date" class="form-control" required value="<?= date('Y-m-d\TH:i') ?>">
                </div>
                <div class="form-group form-full">
                    <label>الشكوى الرئيسية</label>
                    <textarea name="chief_complaint" class="form-control" rows="3" placeholder="ما يشكو منه المريض..."></textarea>
                </div>
                <div class="form-group form-full">
                    <label>التشخيص</label>
                    <textarea name="diagnosis" class="form-control" rows="3" placeholder="التشخيص الطبي..."></textarea>
                </div>
                <div class="form-group form-full">
                    <label>خطة العلاج / الإجراءات</label>
                    <textarea name="treatment_plan" class="form-control" rows="3" placeholder="خطة العلاج المقترحة..."></textarea>
                </div>
                <div class="form-group">
                    <label>ملاحظات</label>
                    <textarea name="notes" class="form-control" placeholder="ملاحظات إضافية..."></textarea>
                </div>
                <div class="form-group">
                    <label>موعد المتابعة</label>
                    <input type="date" name="follow_up_date" class="form-control">
                </div>
            </div>
        </div>
    </div>

    <!-- الوصفات الطبية -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-prescription-bottle-alt" style="color:var(--accent)"></i> الوصفة الطبية</h3>
            <button type="button" class="btn btn-sm btn-success" onclick="addMed()"><i class="fas fa-plus"></i> إضافة دواء</button>
        </div>
        <div class="card-body">
            <div id="medsContainer">
                <div class="med-row" style="background:var(--gray-100);border-radius:8px;padding:14px;margin-bottom:12px">
                    <div class="form-grid form-grid-3" style="gap:12px">
                        <div class="form-group"><label>اسم الدواء</label><input type="text" name="med_name[]" class="form-control" placeholder="مثال: أموكسيسيلين"></div>
                        <div class="form-group"><label>الجرعة</label><input type="text" name="med_dose[]" class="form-control" placeholder="مثال: 500mg"></div>
                        <div class="form-group"><label>التكرار</label><input type="text" name="med_freq[]" class="form-control" placeholder="مثال: 3 مرات يومياً"></div>
                        <div class="form-group"><label>المدة</label><input type="text" name="med_duration[]" class="form-control" placeholder="مثال: 7 أيام"></div>
                        <div class="form-group" style="grid-column:2/-1"><label>تعليمات</label><input type="text" name="med_instructions[]" class="form-control" placeholder="مثال: بعد الأكل"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- التحاليل -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-flask" style="color:var(--warning)"></i> نتائج التحاليل</h3>
            <button type="button" class="btn btn-sm btn-warning" onclick="addLab()"><i class="fas fa-plus"></i> إضافة تحليل</button>
        </div>
        <div class="card-body">
            <div id="labsContainer">
                <p style="color:var(--gray-500);text-align:center;padding:20px">اضغط "إضافة تحليل" لإضافة نتيجة تحليل</p>
            </div>
        </div>
    </div>

    <!-- الأشعة -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-x-ray"></i> الأشعة</h3>
            <button type="button" class="btn btn-sm btn-light" onclick="addRay()"><i class="fas fa-plus"></i> إضافة أشعة</button>
        </div>
        <div class="card-body">
            <div id="raysContainer">
                <p style="color:var(--gray-500);text-align:center;padding:20px">اضغط "إضافة أشعة" لإضافة نتيجة أشعة</p>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <a href="patient_profile.php?id=<?= $patient_id ?>" class="btn btn-light">إلغاء</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الزيارة كاملةً</button>
    </div>
</form>

<script>
function addMed() {
    const html = `<div class="med-row" style="background:var(--gray-100);border-radius:8px;padding:14px;margin-bottom:12px;position:relative">
        <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:8px;left:8px;background:var(--danger);color:#fff;border:none;border-radius:6px;width:24px;height:24px;cursor:pointer;font-size:14px">×</button>
        <div class="form-grid form-grid-3" style="gap:12px">
            <div class="form-group"><label>اسم الدواء</label><input type="text" name="med_name[]" class="form-control" placeholder="مثال: باراسيتامول"></div>
            <div class="form-group"><label>الجرعة</label><input type="text" name="med_dose[]" class="form-control" placeholder="500mg"></div>
            <div class="form-group"><label>التكرار</label><input type="text" name="med_freq[]" class="form-control" placeholder="مرتين يومياً"></div>
            <div class="form-group"><label>المدة</label><input type="text" name="med_duration[]" class="form-control" placeholder="5 أيام"></div>
            <div class="form-group" style="grid-column:2/-1"><label>تعليمات</label><input type="text" name="med_instructions[]" class="form-control" placeholder="قبل الأكل"></div>
        </div>
    </div>`;
    document.getElementById('medsContainer').insertAdjacentHTML('beforeend', html);
}

function addLab() {
    document.getElementById('labsContainer').querySelectorAll('p').forEach(e=>e.remove());
    const html = `<div style="background:var(--gray-100);border-radius:8px;padding:14px;margin-bottom:12px;position:relative">
        <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:8px;left:8px;background:var(--danger);color:#fff;border:none;border-radius:6px;width:24px;height:24px;cursor:pointer">×</button>
        <div class="form-grid form-grid-3" style="gap:12px">
            <div class="form-group"><label>اسم التحليل</label><input type="text" name="lab_name[]" class="form-control" placeholder="CBC، السكر..."></div>
            <div class="form-group"><label>النتيجة</label><input type="text" name="lab_result[]" class="form-control" placeholder="القيمة"></div>
            <div class="form-group"><label>النطاق الطبيعي</label><input type="text" name="lab_range[]" class="form-control" placeholder="مثال: 4-11"></div>
            <div class="form-group"><label>التاريخ</label><input type="date" name="lab_date[]" class="form-control" value="${new Date().toISOString().split('T')[0]}"></div>
            <div class="form-group" style="grid-column:2/-1"><label>ملاحظات</label><input type="text" name="lab_notes[]" class="form-control"></div>
        </div>
    </div>`;
    document.getElementById('labsContainer').insertAdjacentHTML('beforeend', html);
}

function addRay() {
    document.getElementById('raysContainer').querySelectorAll('p').forEach(e=>e.remove());
    const html = `<div style="background:var(--gray-100);border-radius:8px;padding:14px;margin-bottom:12px;position:relative">
        <button type="button" onclick="this.parentElement.remove()" style="position:absolute;top:8px;left:8px;background:var(--danger);color:#fff;border:none;border-radius:6px;width:24px;height:24px;cursor:pointer">×</button>
        <div class="form-grid" style="gap:12px">
            <div class="form-group"><label>نوع الأشعة</label><input type="text" name="ray_type[]" class="form-control" placeholder="أشعة X، CT، MRI..."></div>
            <div class="form-group"><label>المنطقة</label><input type="text" name="ray_body[]" class="form-control" placeholder="الصدر، البطن..."></div>
            <div class="form-group form-full"><label>النتيجة</label><textarea name="ray_result[]" class="form-control" rows="2" placeholder="وصف نتيجة الأشعة..."></textarea></div>
            <div class="form-group"><label>التاريخ</label><input type="date" name="ray_date[]" class="form-control" value="${new Date().toISOString().split('T')[0]}"></div>
        </div>
    </div>`;
    document.getElementById('raysContainer').insertAdjacentHTML('beforeend', html);
}
</script>

<?php require_once '../includes/footer.php'; ?>
