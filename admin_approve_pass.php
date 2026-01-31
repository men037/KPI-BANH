<?php
include_once 'auth_check.php';
include_once 'admin_check.php';
include_once 'config.php';
include_once 'functions.php';
write_log($conn_sys, "Approve Password", "อนุมัติการเปลี่ยนรหัสผ่านให้ ID: " . $id);

$id = $_GET['id'] ?? null;
$action = $_GET['action'] ?? null;

if ($id && $action) {
    try {
        if ($action === 'approve') {
            // อนุมัติ: ย้ายรหัสจาก pending ไปเป็น password จริง
            $stmt = $conn_sys->prepare("UPDATE users SET password = pending_password, pending_password = NULL WHERE id = ?");
            $stmt->execute([$id]);
        } elseif ($action === 'reject') {
            // ปฏิเสธ: ล้างค่าที่รออยู่ออก
            $stmt = $conn_sys->prepare("UPDATE users SET pending_password = NULL WHERE id = ?");
            $stmt->execute([$id]);
        }
        
        // เมื่อเสร็จแล้วให้เด้งกลับหน้าจัดการ
        header("Location: user_list.php?status=success");
        exit();
    } catch (PDOException $e) {
        die("เกิดข้อผิดพลาด: " . $e->getMessage());
    }
}
?>