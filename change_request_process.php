<?php
session_start();
include_once 'config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $new_pass = $_POST['new_password'];
    $hashed_pending = password_hash($new_pass, PASSWORD_DEFAULT); // เข้ารหัสรอไว้
    $user_id = $_SESSION['user_id'];

    $stmt = $conn_sys->prepare("UPDATE users SET pending_password = ?, change_request_date = NOW() WHERE id = ?");
    $stmt->execute([$hashed_pending, $user_id]);

    echo "<script>alert('ส่งคำขอแล้ว กรุณารอ Admin อนุมัติ'); window.location.href='index.php';</script>";
}