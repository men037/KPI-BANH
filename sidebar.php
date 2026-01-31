<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark-blue" style="width: 280px; min-height: 100vh;">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-chart-line me-2 fs-4 text-info"></i>
        <span class="fs-4 fw-bold">BANNA KPI</span>
    </a>
    <hr>

    <div class="d-flex align-items-center mb-3 px-2">
        <div class="flex-shrink-0">
            <i class="fas fa-user-circle fs-2 text-light"></i>
        </div>
        <div class="flex-grow-1 ms-3 overflow-hidden">
            <div class="fw-bold text-truncate" style="font-size: 0.9rem;">
                <?php echo $_SESSION['full_name'] ?? 'Guest'; ?>
            </div>
            <div class="small opacity-75 text-uppercase" style="font-size: 0.7rem; letter-spacing: 1px;">
                <i class="fas fa-shield-alt me-1"></i>
                <?php echo $_SESSION['role'] ?? 'UNKNOWN'; ?>
            </div>
        </div>
    </div>
    <hr class="mt-1 mb-2 opacity-25">

    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home me-2"></i> หน้าหลัก
            </a>
        </li>

        <?php if (isset($_SESSION['role']) && $_SESSION['role'] == 'admin'): ?>
            <li class="mt-3">
                <div class="text-uppercase small ps-3 mb-2 opacity-50" style="font-size: 0.7rem; font-weight: 700;">Admin Tools</div>
            </li>
            <li>
                <a href="manage_kpi.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage_kpi.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tasks me-2"></i> ตั้งค่าตัวชี้วัด
                </a>
            </li>
            <li>
                <a href="filter_bar.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'filter_bar.php' ? 'active' : ''; ?>">
                    <i class="fas fa-tools me-2"></i> ตั้งค่าระบบ
                </a>
            </li>
            <li>
                <a href="user_list.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'user_list.php' ? 'active' : ''; ?>">
                    <i class="fas fa-users-cog me-2"></i> จัดการผู้ใช้งาน
                </a>
            </li>
              <li>
                <a href="view_logs.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'view_logs.php' ? 'active' : ''; ?>">
                    <i class="fas fa-history me-2"></i> ประวัติการใช้งานระบบ
                </a>
            </li>
        <?php endif; ?>
    </ul>
    
    <div class="mb-2">
        <a href="logout.php" class="nav-link text-warning fw-bold" onclick="return confirm('ยืนยันการออกจากระบบ?')">
            <i class="fas fa-sign-out-alt me-2"></i> ออกจากระบบ</a>
    </div>
    <hr>
   <div class="small opacity-50 px-2 text-center">
        <p class="mb-0" style="font-size: 0.7rem;">BANNA KPI V.2.0 @20260131</p>
        <p class="mb-0" style="font-size: 0.7rem;">&copy; 2026 โรงพยาบาลบ้านนา สงวนลิขสิทธิ์</p>
    </div>
</div>

<style>
    .bg-dark-blue { background-color: #0a192f !important; }
    .nav-pills .nav-link.active { background-color: #0d6efd; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3); }
    .nav-link { transition: 0.3s; margin-bottom: 5px; border-radius: 8px; }
    .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); color: #fff; }
    .text-warning:hover { color: #ffc107 !important; background-color: rgba(255, 193, 7, 0.1) !important; }
</style>