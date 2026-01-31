<?php 
include 'config.php'; 
include_once 'auth_check.php';  // เช็คว่า Login หรือยัง
include_once 'admin_check.php'; // เช็คว่าเป็น Admin หรือไม่

// --- ส่วนประมวลผล PHP (คงเดิม) ---
$res_max = $conn_sys->query("SELECT MAX(id) as max_id FROM kpi_settings");
$row_max = $res_max->fetch(PDO::FETCH_ASSOC);
$next_id = ($row_max['max_id'] ?? 0) + 1;
$auto_kpi_code = "KPI" . str_pad($next_id, 5, "0", STR_PAD_LEFT);

if(isset($_POST['add_kpi'])) {
    $sql = "INSERT INTO kpi_settings (kpi_code, kpi_name, target_value, sql_query, is_active) VALUES (?, ?, ?, ?, 1)";
    $conn_sys->prepare($sql)->execute([$auto_kpi_code, $_POST['name'], $_POST['target'], $_POST['query']]);
    header("Location: manage_kpi.php?success=1"); exit();
}

if(isset($_GET['toggle_id'])) {
    $new_status = ($_GET['current_status'] == 1) ? 0 : 1;
    $conn_sys->prepare("UPDATE kpi_settings SET is_active = ? WHERE id = ?")->execute([$new_status, $_GET['toggle_id']]);
    header("Location: manage_kpi.php"); exit();
}

if(isset($_GET['delete'])) {
    $conn_sys->prepare("DELETE FROM kpi_settings WHERE id = ?")->execute([$_GET['delete']]);
    header("Location: manage_kpi.php"); exit();
}

if(isset($_POST['edit_kpi'])) {
    $sql = "UPDATE kpi_settings SET kpi_name = ?, target_value = ?, sql_query = ? WHERE id = ?";
    $conn_sys->prepare($sql)->execute([$_POST['name'], $_POST['target'], $_POST['query'], $_POST['id']]);
    header("Location: manage_kpi.php?updated=1"); exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการตัวชี้วัด - KPI System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap');
        :root { --navy: #1a237e; --light-blue: #f8f9fa; }
        body { background-color: var(--light-blue); font-family: 'Sarabun', sans-serif; }
        .text-navy { color: var(--navy); }
        .bg-navy { background-color: var(--navy); }
        .card-header { background-color: var(--navy); color: white; font-weight: bold; }
        .btn-navy { background-color: var(--navy); color: white; transition: 0.3s; border: none; }
        .btn-navy:hover { background-color: #0d47a1; color: white; transform: translateY(-1px); }
        .font-monospace { font-family: 'Courier New', monospace; font-size: 0.85rem; }
        .status-off { opacity: 0.5; background-color: #f1f1f1; filter: grayscale(1); }
    </style>
    <?php include_once 'common_css.php'; ?>
</head>
<body>

<div class="d-flex">
    <?php include 'sidebar.php'; ?>

    <div class="container-fluid p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-navy fw-bold mb-0"><i class="fas fa-tasks me-2"></i> ตั้งค่าตัวชี้วัด</h2>
            <div class="text-muted small">#</div>
        </div>

        <div class="card shadow-sm mb-4 border-0">
            <div class="card-header py-3">
                <i class="fas fa-plus-circle me-1"></i> เพิ่มตัวชี้วัดใหม่ (รหัสอัตโนมัติ: <?php echo $auto_kpi_code; ?>)
            </div>
            <div class="card-body p-4">
                <form method="POST">
                    <div class="row">
                        <div class="col-md-2 mb-3">
                            <label class="form-label fw-bold">รหัส KPI</label>
                            <input type="text" class="form-control bg-light fw-bold text-center text-primary" value="<?php echo $auto_kpi_code; ?>" readonly>
                        </div>
                        <div class="col-md-7 mb-3">
                            <label class="form-label fw-bold">ชื่อตัวชี้วัด</label>
                            <input type="text" name="name" class="form-control shadow-sm" placeholder="ระบุชื่อภาษาไทยที่ชัดเจน" required>
                        </div>
                        <div class="col-md-3 mb-2">
                            <label class="form-label fw-bold">เป้าหมาย (Target)</label>
                            <input type="number" step="0.01" name="target" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label fw-bold text-navy">SQL Query</label>
                            <textarea name="query" class="form-control font-monospace shadow-sm" rows="3" placeholder="SELECT COUNT(*) as result FROM ..." required></textarea>
                            <div class="form-text mt-2">ใช้<code> result </code> แทนผลลัพธ์ ใช้ <code>:start_date</code> และ <code>:end_date</code> แทนช่วงวันที่</div>
                        </div>
                    </div>
                    <button type="submit" name="add_kpi" class="btn btn-navy px-4 shadow-sm">
                        <i class="fas fa-save me-1"></i> บันทึกข้อมูลใหม่
                    </button>
                </form>
            </div>
        </div>

        <?php include 'manage_kpi_table.php'; ?>

    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function editKPI(data) {
    // กำหนดค่าให้ Input ต่างๆ
    document.getElementById('edit_id').value = data.id;
    document.getElementById('display_code').innerText = data.kpi_code;
    document.getElementById('edit_name').value = data.kpi_name;
    document.getElementById('edit_target').value = data.target_value;
    
    // สำหรับ SQL Query ที่อาจมีขึ้นบรรทัดใหม่ (\r\n) 
    // .value จะจัดการแสดงผลใน textarea ให้เองโดยอัตโนมัติ
    document.getElementById('edit_query').value = data.sql_query;
    
    // สั่งเปิด Modal
    var myEditModal = new bootstrap.Modal(document.getElementById('editModal'));
    myEditModal.show();
}
</script>
</body>
</html>