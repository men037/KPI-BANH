<?php 
include 'config.php'; 
if(isset($_POST['add_kpi'])) {
    $sql = "INSERT INTO kpi_settings (kpi_name, target_value, sql_query) VALUES (?, ?, ?)";
    $conn_sys->prepare($sql)->execute([$_POST['name'], $_POST['target'], $_POST['query']]);
}
?>
<div class="main-content">
    <h2>เพิ่มตัวชี้วัดใหม่</h2>
    <form method="POST" style="background: white; padding: 20px; border-radius: 8px;">
        <input type="text" name="name" placeholder="ชื่อ KPI" required style="width: 100%; margin-bottom: 10px; padding: 8px;">
        <input type="number" name="target" placeholder="เป้าหมาย" required style="width: 100%; margin-bottom: 10px; padding: 8px;">
        <textarea name="query" placeholder="SQL Query (เช่น SELECT COUNT(*) as result FROM orders)" required style="width: 100%; height: 100px; margin-bottom: 10px; padding: 8px;"></textarea>
        <button type="submit" name="add_kpi" style="background: #1a237e; color: white; padding: 10px 20px; border: none; cursor: pointer;">บันทึก</button>
    </form>
</div>