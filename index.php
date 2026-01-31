<?php
session_start(); // ต้องอยู่บรรทัดแรกสุดเสมอ
include_once 'config.php';
include_once 'auth_check.php';
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPI Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include_once 'common_css.php'; ?>
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-0">KPI Monitoring</h2>
                   <p class="text-muted mb-0">ระบบติดตามตัวชี้วัด</p>
                        <div class="text-secondary opacity-75" style="font-size: 0.85rem;">
                            <i class="fas fa-clock me-1" style="font-size: 0.75rem;"></i>
                            อัปเดตล่าสุด: 
                            <?php 
                                // ดึงเวลาล่าสุดจากตาราง kpi_settings
                                $time_check = $conn_sys->query("SELECT MAX(last_updated) as last FROM kpi_settings")->fetch();
                                echo ($time_check && $time_check['last']) 
                                    ? date('d/m/Y H:i', strtotime($time_check['last'])) . " น." 
                                    : 'ยังไม่มีการซิงค์ข้อมูล';
                            ?>
                        </div>
                </div>
                <div class="text-end">
                    <button class="btn btn-outline-primary btn-sm" onclick="location.reload();">
                        <i class="fas fa-sync-alt"></i> รีเฟรชข้อมูล
                    </button>
                </div>
            </div>
              
            <?php include 'kpi_table.php'; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>