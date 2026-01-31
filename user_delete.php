<?php
session_start();
include_once 'config.php';
include_once 'auth_check.php';
include_once 'admin_check.php'; // ป้องกันไม่ให้คนทั่วไปแอบลบผ่าน URL
include_once 'functions.php';
write_log($conn_sys, "Delete User", "ลบผู้ใช้งาน ID: " . $id);

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // ป้องกันการลบตัวเอง (ตัวอย่าง: Admin ไม่ควรลบ account ที่ตัวเองกำลังใช้งานอยู่)
    if ($id == $_SESSION['user_id']) {
        echo "<script>
                alert('ไม่สามารถลบชื่อผู้ใช้งานที่กำลังล็อกอินอยู่ได้');
                window.location.href = 'user_list.php';
              </script>";
        exit();
    }

    try {
        $stmt = $conn_sys->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$id]);

        // ลบสำเร็จ ให้กลับไปหน้าเดิม
        header("Location: user_list.php?status=deleted");
        exit();
    } catch (PDOException $e) {
        echo "เกิดข้อผิดพลาดในการลบ: " . $e->getMessage();
    }
} else {
    header("Location: user_list.php");
    exit();
}