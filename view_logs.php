<?php
include_once 'auth_check.php';
include_once 'admin_check.php';
include_once 'config.php';

// ดึงข้อมูล Log 100 รายการล่าสุด
$logs = $conn_sys->query("SELECT * FROM system_logs ORDER BY created_at DESC LIMIT 100")->fetchAll(PDO::FETCH_ASSOC);

// ฟังก์ชันสำหรับกำหนดสี Badge ตามกิจกรรม
function getActionBadge($action) {
    $action = strtolower($action);
    if (strpos($action, 'login') !== false) return 'bg-success';
    if (strpos($action, 'delete') !== false) return 'bg-danger';
    if (strpos($action, 'update') !== false || strpos($action, 'edit') !== false) return 'bg-warning text-dark';
    if (strpos($action, 'approve') !== false) return 'bg-info text-dark';
    return 'bg-secondary';
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ประวัติการใช้งานระบบ | BANNA KPI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include_once 'common_css.php'; ?>
</head>
<body>

<div class="wrapper d-flex">
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h2 class="text-navy fw-bold mb-0">
                    <i class="fas fa-history me-2"></i> ประวัติการใช้งานระบบ
                </h2>
                <p class="text-muted mb-0 small">ตรวจสอบกิจกรรมย้อนหลัง 100 รายการล่าสุด</p>
            </div>
            <button onclick="window.location.reload()" class="btn btn-outline-navy btn-sm">
                <i class="fas fa-sync-alt me-1"></i> รีเฟรชข้อมูล
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size: 0.9rem;">
                        <thead class="bg-navy text-white">
                            <tr>
                                <th class="ps-4" style="width: 180px;">วันที่ / เวลา</th>
                                <th style="width: 150px;">ผู้ใช้งาน</th>
                                <th style="width: 150px;">กิจกรรม</th>
                                <th>รายละเอียดเพิ่มเติม</th>
                                <th class="text-center" style="width: 150px;">IP Address</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">ไม่พบประวัติการใช้งานในขณะนี้</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($logs as $l): ?>
                                <tr>
                                    <td class="ps-4 text-secondary">
                                        <i class="far fa-clock me-1 small"></i>
                                        <?= date('d/m/Y H:i:s', strtotime($l['created_at'])); ?>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px;">
                                                <i class="fas fa-user text-muted" style="font-size: 0.8rem;"></i>
                                            </div>
                                            <span class="fw-bold text-dark"><?= htmlspecialchars($l['username']); ?></span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge <?= getActionBadge($l['action']); ?> rounded-pill px-3 py-2 w-100">
                                            <?= htmlspecialchars($l['action']); ?>
                                        </span>
                                    </td>
                                    <td class="text-muted">
                                        <?= htmlspecialchars($l['details']); ?>
                                    </td>
                                    <td class="text-center">
                                        <code class="bg-light px-2 py-1 rounded text-secondary small">
                                            <i class="fas fa-desktop me-1"></i><?= $l['ip_address']; ?>
                                        </code>
                                    </td>
                                </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        
        <!-- <div class="text-center mt-4">
            <p class="text-muted small">© 2026 โรงพยาบาลบ้านนา สงวนลิขสิทธิ์</p>
        </div> -->
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>