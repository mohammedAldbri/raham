<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireDoctor();
$page_title = 'إضافة مريض جديد';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $hid      = $_SESSION['hospital_id'];
    $uid      = $_SESSION['user_id'];
    $name     = clean($conn, $_POST['full_name']);
    $nid      = clean($conn, $_POST['national_id']);
    $dob      = clean($conn, $_POST['dob']);
    $gender   = clean($conn, $_POST['gender']);
    $blood    = clean($conn, $_POST['blood_type']);
    $phone    = clean($conn, $_POST['phone']);
    $ephone   = clean($conn, $_POST['emergency_phone']);
    $address  = clean($conn, $_POST['address']);
    $allergies= clean($conn, $_POST['allergies']);
    $chronic  = clean($conn, $_POST['chronic_diseases']);
    $notes    = clean($conn, $_POST['notes']);

    // توليد رقم ملف تلقائي
    $count = $conn->query("SELECT COUNT(*) FROM patients WHERE hospital_id=$hid")->fetch_row()[0] + 1;
    $file_number = 'BEN-' . date('Y') . '-' . str_pad($count, 3, '0', STR_PAD_LEFT);

    $stmt = $conn->prepare("INSERT INTO patients (hospital_id,file_number,full_name,national_id,dob,gender,blood_type,phone,emergency_phone,address,allergies,chronic_diseases,notes,created_by) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?)");
    $stmt->bind_param("issssssssssssi", $hid,$file_number,$name,$nid,$dob,$gender,$blood,$phone,$ephone,$address,$allergies,$chronic,$notes,$uid);

    if ($stmt->execute()) {
        $new_id = $conn->insert_id;
        logActivity($conn, $uid, 'إضافة مريض', "إضافة $name رقم ملف $file_number");
        header("Location: patient_profile.php?id=$new_id&new=1"); exit;
    } else {
        $error = 'حدث خطأ أثناء الحفظ. تأكد من الرقم الوطني غير مكرر.';
    }
}

require_once '../includes/header.php';
?>

<div class="page-header">
    <div><h1><i class="fas fa-user-plus" style="color:var(--accent)"></i> إضافة مريض جديد</h1></div>
    <a href="patients.php" class="btn btn-light"><i class="fas fa-arrow-right"></i> رجوع</a>
</div>

<?php if (isset($error)): ?>
<div class="alert alert-danger"><i class="fas fa-exclamation-circle"></i> <?= $error ?></div>
<?php endif; ?>

<form method="POST">
    <!-- البيانات الأساسية -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-id-card" style="color:var(--primary)"></i> البيانات الأساسية</h3>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>الاسم الكامل <span class="req">*</span></label>
                    <input type="text" name="full_name" class="form-control" required placeholder="الاسم الرباعي للمريض">
                </div>
                <div class="form-group">
                    <label>الرقم الوطني</label>
                    <input type="text" name="national_id" class="form-control" placeholder="الرقم الوطني الليبي">
                </div>
                <div class="form-group">
                    <label>تاريخ الميلاد</label>
                    <input type="date" name="dob" class="form-control">
                </div>
                <div class="form-group">
                    <label>الجنس <span class="req">*</span></label>
                    <select name="gender" class="form-control" required>
                        <option value="">-- اختر --</option>
                        <option value="male">ذكر</option>
                        <option value="female">أنثى</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>فصيلة الدم</label>
                    <select name="blood_type" class="form-control">
                        <option value="unknown">غير معروف</option>
                        <option value="A+">A+</option>
                        <option value="A-">A-</option>
                        <option value="B+">B+</option>
                        <option value="B-">B-</option>
                        <option value="AB+">AB+</option>
                        <option value="AB-">AB-</option>
                        <option value="O+">O+</option>
                        <option value="O-">O-</option>
                    </select>
                </div>
                <div class="form-group">
                    <label>رقم الهاتف</label>
                    <input type="text" name="phone" class="form-control" placeholder="09xxxxxxxx">
                </div>
                <div class="form-group">
                    <label>هاتف الطوارئ</label>
                    <input type="text" name="emergency_phone" class="form-control" placeholder="رقم ولي الأمر / قريب">
                </div>
                <div class="form-group">
                    <label>العنوان</label>
                    <input type="text" name="address" class="form-control" placeholder="المدينة — الحي">
                </div>
            </div>
        </div>
    </div>

    <!-- السجل الطبي -->
    <div class="card">
        <div class="card-header">
            <h3><i class="fas fa-notes-medical" style="color:var(--danger)"></i> السجل الطبي</h3>
        </div>
        <div class="card-body">
            <div class="form-grid">
                <div class="form-group">
                    <label>الحساسية (Allergies)</label>
                    <textarea name="allergies" class="form-control" placeholder="مثال: حساسية من البنسلين، الغبار..."></textarea>
                </div>
                <div class="form-group">
                    <label>الأمراض المزمنة</label>
                    <textarea name="chronic_diseases" class="form-control" placeholder="مثال: ضغط دم مرتفع، سكري النوع الثاني..."></textarea>
                </div>
                <div class="form-group form-full">
                    <label>ملاحظات إضافية</label>
                    <textarea name="notes" class="form-control" placeholder="أي معلومات طبية أخرى مهمة..."></textarea>
                </div>
            </div>
        </div>
    </div>

    <div class="form-actions">
        <a href="patients.php" class="btn btn-light">إلغاء</a>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ بيانات المريض</button>
    </div>
</form>

<?php require_once '../includes/footer.php'; ?>
