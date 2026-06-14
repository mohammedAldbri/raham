<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$page_title = 'إدارة الأطباء';

// إضافة طبيب
if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'add') {
    $name      = clean($conn, $_POST['full_name']);
    $username  = clean($conn, $_POST['username']);
    $password  = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $specialty = clean($conn, $_POST['specialty']);
    $phone     = clean($conn, $_POST['phone']);
    $email     = clean($conn, $_POST['email']);
    $hid       = $_SESSION['hospital_id'];

    $stmt = $conn->prepare("INSERT INTO users (hospital_id,full_name,username,password,role,specialty,phone,email) VALUES (?,?,?,?,'doctor',?,?,?)");
    $stmt->bind_param("issssss", $hid, $name, $username, $password, $specialty, $phone, $email);
    if ($stmt->execute()) {
        logActivity($conn, $_SESSION['user_id'], 'إضافة طبيب', "إضافة د. $name");
        $success = 'تم إضافة الطبيب بنجاح';
    } else {
        $error = 'حدث خطأ أو اسم المستخدم مكرر';
    }
}

// حذف طبيب
if (isset($_GET['delete'])) {
    $did = (int)$_GET['delete'];
    $conn->query("UPDATE users SET is_active=0 WHERE id=$did AND role='doctor'");
    logActivity($conn, $_SESSION['user_id'], 'حذف طبيب', "معرف: $did");
    header('Location: doctors.php?msg=deleted'); exit;
}

$doctors = $conn->query("SELECT u.*, h.name AS hospital_name FROM users u JOIN hospitals h ON u.hospital_id=h.id WHERE u.role='doctor' ORDER BY u.created_at DESC");

require_once '../includes/header.php';
?>

<?php if (isset($success)): ?><div class="alert alert-success"><i class="fas fa-check-circle"></i> <?= $success ?></div><?php endif; ?>
<?php if (isset($error)): ?><div class="alert alert-danger"><i class="fas fa-times-circle"></i> <?= $error ?></div><?php endif; ?>
<?php if (isset($_GET['msg']) && $_GET['msg']==='deleted'): ?><div class="alert alert-info"><i class="fas fa-info-circle"></i> تم تعطيل حساب الطبيب</div><?php endif; ?>

<div class="page-header">
    <div><h1><i class="fas fa-user-md" style="color:var(--primary)"></i> إدارة الأطباء</h1></div>
    <button class="btn btn-primary" onclick="openModal('addDoctorModal')">
        <i class="fas fa-plus"></i> إضافة طبيب جديد
    </button>
</div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> قائمة الأطباء</h3>
        <div class="search-bar" style="width:260px">
            <i class="fas fa-search"></i>
            <input type="text" id="searchInput" placeholder="بحث...">
        </div>
    </div>
    <div class="table-wrap">
        <table id="doctorsTable">
            <thead>
                <tr>
                    <th>#</th>
                    <th>الاسم الكامل</th>
                    <th>اسم المستخدم</th>
                    <th>التخصص</th>
                    <th>الهاتف</th>
                    <th>الحالة</th>
                    <th>الإجراءات</th>
                </tr>
            </thead>
            <tbody>
            <?php $i=1; while($d = $doctors->fetch_assoc()): ?>
            <tr>
                <td><?= $i++ ?></td>
                <td><strong><?= htmlspecialchars($d['full_name']) ?></strong></td>
                <td><span class="badge badge-gray"><?= htmlspecialchars($d['username']) ?></span></td>
                <td><?= htmlspecialchars($d['specialty'] ?? '—') ?></td>
                <td><?= htmlspecialchars($d['phone'] ?? '—') ?></td>
                <td><?= $d['is_active'] ? '<span class="badge badge-green"><i class="fas fa-circle" style="font-size:8px"></i> نشط</span>' : '<span class="badge badge-red">معطل</span>' ?></td>
                <td>
                    <a href="?delete=<?= $d['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('تعطيل هذا الطبيب؟')">
                        <i class="fas fa-ban"></i> تعطيل
                    </a>
                </td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- Modal إضافة طبيب -->
<div class="modal-backdrop" id="addDoctorModal">
    <div class="modal">
        <div class="modal-header">
            <h3><i class="fas fa-user-md"></i> إضافة طبيب جديد</h3>
            <button class="modal-close" onclick="closeModal('addDoctorModal')">×</button>
        </div>
        <div class="modal-body">
            <form method="POST">
                <input type="hidden" name="action" value="add">
                <div class="form-grid">
                    <div class="form-group">
                        <label>الاسم الكامل <span class="req">*</span></label>
                        <input type="text" name="full_name" class="form-control" required placeholder="د. اسم الطبيب">
                    </div>
                    <div class="form-group">
                        <label>التخصص</label>
                        <input type="text" name="specialty" class="form-control" placeholder="مثال: طب عام">
                    </div>
                    <div class="form-group">
                        <label>اسم المستخدم <span class="req">*</span></label>
                        <input type="text" name="username" class="form-control" required placeholder="dr.name">
                    </div>
                    <div class="form-group">
                        <label>كلمة المرور <span class="req">*</span></label>
                        <input type="password" name="password" class="form-control" required placeholder="••••••••">
                    </div>
                    <div class="form-group">
                        <label>الهاتف</label>
                        <input type="text" name="phone" class="form-control" placeholder="09xxxxxxxx">
                    </div>
                    <div class="form-group">
                        <label>البريد الإلكتروني</label>
                        <input type="email" name="email" class="form-control" placeholder="doctor@hospital.ly">
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-light" onclick="closeModal('addDoctorModal')">إلغاء</button>
                    <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> حفظ الطبيب</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>searchTable('searchInput','doctorsTable');</script>
<?php require_once '../includes/footer.php'; ?>
