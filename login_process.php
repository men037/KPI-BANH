<?php
session_start();
include_once 'config.php';
include_once 'functions.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // 1. รับค่าจากฟอร์ม login
    $user = $_POST['username'] ?? '';
    $pass = $_POST['password'] ?? '';

    if (!empty($user) && !empty($pass)) {
        // 2. ค้นหาชื่อผู้ใช้ในฐานข้อมูล (ใช้ตัวแปร $conn_sys ตามที่คุณตั้งไว้)
        $stmt = $conn_sys->prepare("SELECT * FROM users WHERE username = :user AND is_active = 1 LIMIT 1");
        $stmt->execute(['user' => $user]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        // 3. ตรวจสอบรหัสผ่านด้วย password_verify
        if ($row && password_verify($pass, $row['password'])) {
            // LOGIN สำเร็จ!
            $_SESSION['user_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role'] = $row['role']; // admin หรือ user
            
            // 2. แล้วค่อยเรียกใช้ write_log ข้อมูลชื่อผู้ใช้ถึงจะถูกบันทึกแทนคำว่า Guest
            write_log($conn_sys, "Login Success", "ผู้ใช้เข้าสู่ระบบสำเร็จ");

            // ส่งไปหน้าหลัก
            header("Location: index.php");
            exit();
        } else {
            // LOGIN ล้มเหลว (รหัสผิด หรือไม่มี user นี้)
            $_SESSION['error'] = "ชื่อผู้ใช้หรือรหัสผ่านไม่ถูกต้อง";
            header("Location: login.php");
            exit();
        }
    } else {
        $_SESSION['error'] = "กรุณากรอกข้อมูลให้ครบถ้วน";
        header("Location: login.php");
        exit();
    }
}