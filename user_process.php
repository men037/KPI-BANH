<?php
session_start();
include_once 'config.php';
include_once 'admin_check.php';

if (isset($_POST['btn_add'])) {
    $full_name = $_POST['full_name'];
    $username  = $_POST['username'];
    $password  = $_POST['password'];
    $role      = $_POST['role'];

    // 1. เข้ารหัสผ่านด้วยฟังก์ชัน password_hash (ความปลอดภัยสูงสุด)
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    try {
        $stmt = $conn_sys->prepare("INSERT INTO users (full_name, username, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $username, $hashed_password, $role]);
        
        header("Location: user_list.php?status=success");
    } catch (PDOException $e) {
        header("Location: user_list.php?status=error");
    }
}