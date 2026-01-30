<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>กำลังประมวลผลข้อมูล...</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f8f9fa; font-family: 'Sarabun', sans-serif; }
        .sync-container { max-width: 600px; margin-top: 100px; }
    </style>
</head>
<body>
<div class="container sync-container text-center">
    <div class="card shadow border-0 p-5">
        <h4 class="mb-4 fw-bold text-navy">กำลังประมวลผลข้อมูล KPI</h4>
        
        <div class="progress mb-3" style="height: 25px;">
            <div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated bg-primary" 
                 role="progressbar" style="width: 0%;">0%</div>
        </div>
        
        <p id="statusText" class="text-muted small">เตรียมตัวดึงข้อมูล...</p>
    </div>
</div>

<?php
// ดึงรายชื่อ ID ของ KPI ทั้งหมดที่เปิดใช้งาน
$stmt = $conn_sys->query("SELECT id FROM kpi_settings WHERE is_active = 1");
$ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
?>

<script>
    const kpiIds = <?php echo json_encode($ids); ?>;
    const total = kpiIds.length;
    let current = 0;

    async function startSync() {
        for (let id of kpiIds) {
            current++;
            let percent = Math.round((current / total) * 100);
            
            // อัปเดตหน้าจอ
            document.getElementById('progressBar').style.width = percent + '%';
            document.getElementById('progressBar').innerText = percent + '%';
            document.getElementById('statusText').innerText = `กำลังประมวลผลตัวที่ ${current} จาก ${total}...`;

            // สั่งรัน Sync ทีละตัว
            await fetch(`sync_single_kpi.php?id=${id}`);
        }
        
        // เมื่อเสร็จแล้ว
        document.getElementById('statusText').innerText = 'ประมวลผลเสร็จสมบูรณ์! กำลังพากลับหน้าหลัก...';
        setTimeout(() => {
            window.location.href = 'filter_bar.php?sync_done=1';
        }, 1500);
    }

    // เริ่มทำงานเมื่อโหลดหน้าเสร็จ
    window.onload = startSync;
</script>
</body>
</html>