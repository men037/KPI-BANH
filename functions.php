<?php
// functions.php

function write_log($conn, $action, $details = "") {
    // ตรวจสอบว่ามี session หรือยัง
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $user_id = $_SESSION['user_id'] ?? null;
    $username = $_SESSION['username'] ?? 'Guest';
    $ip = $_SERVER['REMOTE_ADDR'];

    try {
        $stmt = $conn->prepare("INSERT INTO system_logs (user_id, username, action, details, ip_address) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $username, $action, $details, $ip]);
    } catch (PDOException $e) {
        // กรณีบันทึก log ไม่สำเร็จ ให้ข้ามไปก่อนเพื่อไม่ให้ระบบหลักหยุดทำงาน
    }
}
?>