<?php
// admin_check.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบค่า role โดยตัดช่องว่างและทำให้เป็นตัวพิมพ์เล็กทั้งหมด
$current_role = isset($_SESSION['role']) ? strtolower(trim($_SESSION['role'])) : '';

if ($current_role !== 'admin') {
    echo "<script>
            alert('คุณไม่มีสิทธิเข้าถึงหน้านี้ เฉพาะผู้ดูแลระบบเท่านั้น');
            window.location.href = 'index.php';
          </script>";
    exit();
}
?>