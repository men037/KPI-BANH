<div class="d-flex flex-column flex-shrink-0 p-3 text-white bg-dark-blue" style="width: 280px; min-height: 100vh;">
    <a href="index.php" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-white text-decoration-none">
        <i class="fas fa-chart-line me-2 fs-4"></i>
        <span class="fs-4 fw-bold">BANNA KPI</span>
    </a>
    <hr>
    <div class="px-3">
    <form method="GET" action="">
        <label class="small text-uppercase opacity-75 mb-2 d-block">ช่วงเวลาประมวลผล</label>
        <input type="date" name="start_date" class="form-control form-control-sm mb-2 bg-light" 
                value="<?php echo $_GET['start_date'] ?? '2025-10-01'; ?>">
        <input type="date" name="end_date" class="form-control form-control-sm mb-2 bg-light" 
                value="<?php echo $_GET['end_date'] ?? date('Y-m-d'); ?>">
        <button type="submit" class="btn btn-primary btn-sm w-100">
            <i class="fas fa-sync-alt me-1"></i> อัปเดตช่วงเวลา
        </button>
    </form>
</br>
</div>
    <ul class="nav nav-pills flex-column mb-auto">
        <li class="nav-item">
            <a href="index.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                <i class="fas fa-home me-2"></i> หน้าหลัก
            </a>
        </li>
        <li>
            <a href="manage_kpi.php" class="nav-link text-white <?php echo basename($_SERVER['PHP_SELF']) == 'manage_kpi.php' ? 'active' : ''; ?>">
                <i class="fas fa-cog me-2"></i> ตั้งค่าตัวชี้วัด
            </a>
        </li>
    </ul>
    <hr>
    <div class="small opacity-75">
        <p>&copy; 2026 KPI System V.29012026 </p>
    </div>
</div>

<style>
    /* โทนสีน้ำเงินขาวที่กำหนดเอง */
    .bg-dark-blue { background-color: #0a192f !important; }
    .nav-pills .nav-link.active { background-color: #0d6efd; box-shadow: 0 4px 10px rgba(13, 110, 253, 0.3); }
    .nav-link { transition: 0.3s; margin-bottom: 5px; }
    .nav-link:hover { background-color: rgba(255, 255, 255, 0.1); }
</style>