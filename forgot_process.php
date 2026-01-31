<?php
session_start();
include_once 'config.php';

if (isset($_POST['btn_request'])) {
    $user = $_POST['username'];
    $new_pass = $_POST['new_password'];

    // 1. ตรวจสอบว่ามี User นี้จริงไหม
    $stmt = $conn_sys->prepare("SELECT id, full_name FROM users WHERE username = ?");
    $stmt->execute([$user]);
    $row = $stmt->fetch();

    if ($row) {
        // 2. Hash รหัสผ่านใหม่รอไว้ในช่อง pending_password
        $hashed_pending = password_hash($new_pass, PASSWORD_DEFAULT);
        
        $update = $conn_sys->prepare("UPDATE users SET pending_password = ?, change_request_date = NOW() WHERE id = ?");
        $update->execute([$hashed_pending, $row['id']]);

        $_SESSION['msg'] = "ส่งคำขอเปลี่ยนรหัสผ่านของคุณ <b>" . $row['full_name'] . "</b> แล้ว <br>กรุณารอ Admin อนุมัติการใช้งาน";
    } else {
        $_SESSION['msg'] = "ไม่พบชื่อผู้ใช้งานนี้ในระบบ";
    }
    header("Location: forgot_password.php");
    exit();
}