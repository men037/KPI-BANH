<?php
// บังคับใช้การเชื่อมต่อฐานข้อมูล
include_once 'config.php'; 

$start = $_GET['start_date'] ?? '2025-10-01';
$end = $_GET['end_date'] ?? date('Y-m-d');
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ตั้งค่าระบบ | KPI System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        :root { 
            --navy-main: #1a237e; 
            --navy-hover: #0d47a1;
            --bg-light: #f8f9fa;
        }

        /* กำหนดฟอนต์หลักและฟอนต์สำหรับตัวเลข/ข้อมูล Technical */
        body {
            background-color: var(--bg-light);
            margin: 0;
            padding: 0;
            overflow-x: hidden;
            font-family: 'Sarabun', sans-serif;
        }

        /* คลาสสำหรับ Courier New (ตัวเลขและวันที่) */
        .courier-font {
            font-family: 'Courier New', Courier, monospace !important;
            font-weight: bold;
        }

        .wrapper {
            display: flex;
            width: 100%;
            align-items: stretch;
        }

        .main-content {
            flex-grow: 1;
            min-height: 100vh;
            padding: 25px;
        }

        /* หัวข้อหน้าจอ */
        .page-header {
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .filter-section {
            background: #ffffff;
            border-radius: 15px;
            border: none;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }

        .text-navy { color: var(--navy-main); }
        
        .btn-navy { 
            background-color: var(--navy-main); 
            color: #ffffff; 
            border: none; 
            transition: all 0.3s ease;
            font-weight: 500;
            border-radius: 8px;
        }

        .btn-navy:hover { 
            background-color: var(--navy-hover); 
            color: #ffffff; 
            transform: translateY(-1px);
        }

        .btn-sync {
            border: 2px solid var(--navy-main);
            color: var(--navy-main);
            font-weight: 600;
            border-radius: 50px;
            text-decoration: none;
        }

        .btn-sync:hover {
            background-color: var(--navy-main);
            color: #ffffff;
        }

        .input-group-custom {
            border-radius: 8px;
            overflow: hidden;
            border: 1px solid #dee2e6;
        }

        .input-group-custom .input-group-text {
            background-color: var(--bg-light);
            border: none;
            color: var(--navy-main);
        }

        .input-group-custom .form-control {
            border: none;
            padding: 0.5rem 0.75rem;
        }

        .divider-vertical {
            border-left: 2px solid #eeeeee;
            padding-left: 25px;
        }
    </style>
</head>
<body>

<div class="wrapper">
    <?php include 'sidebar.php'; ?>

    <div class="main-content">
        <div class="container-fluid">
            
            <div class="page-header mb-4">
                <h2 class="text-navy fw-bold mb-0"><i class="fas fa-tools me-2"></i> ตั้งค่าระบบ</h2>
                <div class="text-muted small courier-font">SYSTEM BACKEND</div>
            </div>

            <div class="card filter-section mb-4">
                <div class="card-body py-3 px-4">
                    <form method="GET" action="" class="row g-3 align-items-center">
                        
                        <div class="col-lg-7">
                            <div class="row g-3">
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-secondary mb-1">
                                        <i class="fas fa-calendar-alt me-1 text-navy"></i> ช่วงเวลาเริ่มต้น
                                    </label>
                                    <div class="input-group input-group-sm input-group-custom">
                                        <span class="input-group-text"><i class="fas fa-calendar-day"></i></span>
                                        <input type="date" name="start_date" class="form-control courier-font" value="<?php echo $start; ?>">
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label small fw-bold text-secondary mb-1">
                                        <i class="fas fa-calendar-check me-1 text-navy"></i> ช่วงเวลาสิ้นสุด
                                    </label>
                                    <div class="input-group input-group-sm input-group-custom">
                                        <span class="input-group-text"><i class="fas fa-calendar-check"></i></span>
                                        <input type="date" name="end_date" class="form-control courier-font" value="<?php echo $end; ?>">
                                    </div>
                                </div>
                                <div class="col-md-2 d-flex align-items-end">
                                    <button type="submit" class="btn btn-navy btn-sm w-100 shadow-sm" style="height: 38px;">
                                        <i class="fas fa-filter"></i> ตกลง
                                    </button>
                                </div>
                            </div>
                        </div>

                        <div class="col-lg-5">
                            <div class="divider-vertical">
                                <div class="d-flex align-items-center justify-content-between">
                                    <div class="text-start">
                                        <div class="text-muted mb-1" style="font-size: 0.65rem; font-weight: 700; text-transform: uppercase;">
                                            Last Update Status
                                        </div>
                                        <div class="text-navy courier-font" style="font-size: 1.1rem;">
                                            <i class="fas fa-clock me-1 small"></i>
                                            <?php 
                                                $time_check = $conn_sys->query("SELECT MAX(last_updated) as last FROM kpi_settings")->fetch();
                                                echo ($time_check && $time_check['last']) ? date('d/m/Y H:i', strtotime($time_check['last'])) : 'No data synced';
                                            ?>
                                        </div>
                                    </div>
                                    <a href="sync_process.php" class="btn btn-sync btn-sm px-4 shadow-sm">
                                        <i class="fas fa-rotate me-2"></i>ประมวลผล
                                    </a>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>