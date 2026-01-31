<?php
header("Cache-Control: no-store, no-cache, must-revalidate, max-age=0");
header("Cache-Control: post-check=0, pre-check=0", false);
header("Pragma: no-cache");
// ตรวจสอบว่าถ้ายังไม่มี Session เริ่มต้น ให้สั่งเริ่ม Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบว่าถ้าไม่มี user_id ใน session แสดงว่ายังไม่ได้เข้าสู่ระบบ
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>