<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KPI Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="bg-light">

    <div class="d-flex">
        <?php include 'sidebar.php'; ?>

        <div class="container-fluid p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h2 class="fw-bold text-dark mb-0">KPI Monitoring</h2>
                    <p class="text-muted mb-0">ระบบติดตามตัวชี้วัดผลงานแบบ Real-time</p>
                </div>
                <div class="text-end">
                    <button class="btn btn-outline-primary btn-sm" onclick="location.reload();">
                        <i class="fas fa-sync-alt"></i> รีเฟรชข้อมูล
                    </button>
                </div>
            </div>
                <div class="mb-3 text-end">
                    <a href="sync_process.php" class="btn btn-navy btn-sm shadow-sm">
                     <i class="fas fa-sync-alt me-1"></i> ประมวลผลข้อมูลใหม่
                    </a>
                </div>
            <?php include 'kpi_table.php'; ?>

        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>