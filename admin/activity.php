<?php
require_once '../includes/config.php';
require_once '../includes/auth.php';
requireAdmin();
$page_title = 'سجل النشاطات';

$logs = $conn->query("SELECT al.*, u.full_name FROM activity_log al LEFT JOIN users u ON al.user_id=u.id ORDER BY al.created_at DESC LIMIT 200");

require_once '../includes/header.php';
?>

<div class="page-header"><div><h1><i class="fas fa-history" style="color:var(--primary)"></i> سجل النشاطات</h1></div></div>

<div class="card">
    <div class="card-header">
        <h3><i class="fas fa-list"></i> آخر 200 نشاط</h3>
        <div class="search-bar" style="width:260px"><i class="fas fa-search"></i><input type="text" id="si" placeholder="بحث..."></div>
    </div>
    <div class="table-wrap">
        <table id="lt">
            <thead><tr><th>المستخدم</th><th>الإجراء</th><th>التفاصيل</th><th>IP</th><th>التاريخ</th></tr></thead>
            <tbody>
            <?php while($l = $logs->fetch_assoc()): ?>
            <tr>
                <td style="font-weight:600"><?= htmlspecialchars($l['full_name'] ?? 'غير معروف') ?></td>
                <td><span class="badge badge-blue"><?= htmlspecialchars($l['action']) ?></span></td>
                <td style="font-size:12px"><?= htmlspecialchars($l['details']) ?></td>
                <td style="font-size:12px;color:var(--gray-500)"><?= $l['ip_address'] ?></td>
                <td style="font-size:12px"><?= formatDateTime($l['created_at']) ?></td>
            </tr>
            <?php endwhile; ?>
            </tbody>
        </table>
    </div>
</div>
<script>searchTable('si','lt');</script>
<?php require_once '../includes/footer.php'; ?>
