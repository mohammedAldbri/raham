<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();

$id = (int)($_GET['id'] ?? 0);
$stmt = $conn->prepare("SELECT * FROM patients WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header('Location: patients.php'); exit; }

$page_title = 'تعديل بيانات: ' . $p['full_name'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = clean($conn, $_POST['full_name']);
    $nid     = clean($conn, $_POST['national_id']);
    $dob     = clean($conn, $_POST['dob']);
    $gender  = clean($conn, $_POST['gender']);
    $blood   = clean($conn, $_POST['blood_type']);
    $phone   = clean($conn, $_POST['phone']);
    $ephone  = clean($conn, $_POST['emergency_phone']);
    $address = clean($conn, $_POST['address']);
    $allergies = clean($conn, $_POST['allergies']);
    $chronic   = clean($conn, $_POST['chronic_diseases']);
    $notes     = clean($conn, $_POST['notes']);

    $stmt2 = $conn->prepare("UPDATE patients SET full_name=?,national_id=?,dob=?,gender=?,blood_type=?,phone=?,emergency_phone=?,address=?,allergies=?,chronic_diseases=?,notes=? WHERE id=?");
    $stmt2->bind_param("sssssssssssi", $name,$nid,$dob,$gender,$blood,$phone,$ephone,$address,$allergies,$chronic,$notes,$id);
    if ($stmt2->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'تعديل مريض', "تعديل بيانات $name");
        header("Location: patient_profile.php?id=$id&updated=1"); exit;
    } else {
        $error = 'حدث خطأ أثناء الحفظ';
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="fas fa-user-edit" style="color:var(--warning)"></i> تعديل بيانات المريض</h1></div>
    <a href="patient_profile.php?id=<?= $id ?>" class="btn btn-light"><i class="fas fa-arrow-right"></i> رجوع</a>
</div>

<?php if (isset($error)): ?><div class="alert alert-danger"><?= $error ?></div><?php endif; ?>

<form method="POST">
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-id-card"></i> البيانات الأساسية</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group"><label>الاسم الكامل <span class="req">*</span></label><input type="text" name="full_name" class="form-control" required value="<?= htmlspecialchars($p['full_name']) ?>"></div>
                <div class="form-group"><label>الرقم الوطني</label><input type="text" name="national_id" class="form-control" value="<?= htmlspecialchars($p['national_id'] ?? '') ?>"></div>
                <div class="form-group"><label>تاريخ الميلاد</label><input type="date" name="dob" class="form-control" value="<?= $p['dob'] ?>"></div>
                <div class="form-group"><label>الجنس</label>
                    <select name="gender" class="form-control">
                        <option value="male" <?= $p['gender']==='male' ? 'selected':'' ?>>ذكر</option>
                        <option value="female" <?= $p['gender']==='female' ? 'selected':'' ?>>أنثى</option>
                    </select>
                </div>
                <div class="form-group"><label>فصيلة الدم</label>
                    <select name="blood_type" class="form-control">
                        <?php foreach(['unknown','A+','A-','B+','B-','AB+','AB-','O+','O-'] as $bt): ?>
                        <option value="<?= $bt ?>" <?= $p['blood_type']===$bt ? 'selected':'' ?>><?= $bt ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="form-group"><label>الهاتف</label><input type="text" name="phone" class="form-control" value="<?= htmlspecialchars($p['phone'] ?? '') ?>"></div>
                <div class="form-group"><label>هاتف الطوارئ</label><input type="text" name="emergency_phone" class="form-control" value="<?= htmlspecialchars($p['emergency_phone'] ?? '') ?>"></div>
                <div class="form-group"><label>العنوان</label><input type="text" name="address" class="form-control" value="<?= htmlspecialchars($p['address'] ?? '') ?>"></div>
            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3><i class="fas fa-notes-medical"></i> السجل الطبي</h3></div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group"><label>الحساسية</label><textarea name="allergies" class="form-control"><?= htmlspecialchars($p['allergies'] ?? '') ?></textarea></div>
                <div class="form-group"><label>الأمراض المزمنة</label><textarea name="chronic_diseases" class="form-control"><?= htmlspecialchars($p['chronic_diseases'] ?? '') ?></textarea></div>
                <div class="form-group form-full"><label>ملاحظات</label><textarea name="notes" class="form-control"><?= htmlspecialchars($p['notes'] ?? '') ?></textarea></div>
            </div>
        </div>
    </div>
    <div class="form-actions">
        <a href="patient_profile.php?id=<?= $id ?>" class="btn btn-light">إلغاء</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ التعديلات</button>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>
