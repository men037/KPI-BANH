<?php
include 'config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['kpi_name'];
    $target = $_POST['target'];
    $query = $_POST['sql_query'];

    // ใช้ Real Escape String เพื่อความปลอดภัย (MySQLi)
    $name = $conn_sys->real_escape_string($name);
    $target = (float)$target;
    $query = $conn_sys->real_escape_string($query);

    $sql = "INSERT INTO kpi_settings (kpi_name, target_value, sql_query) 
            VALUES ('$name', $target, '$query')";

    if ($conn_sys->query($sql)) {
        header("Location: index.php"); // บันทึกเสร็จกลับหน้าแรก
    } else {
        echo "Error: " . $conn_sys->error;
    }
}
?>