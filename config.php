<?php
function loadEnv($path) {
    if (!file_exists($path)) {
        die(".env file not found! Please create it from .env.example");
    }
    
    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($lines as $line) {
        // ข้ามบรรทัดที่เป็น Comment หรือไม่มีเครื่องหมาย =
        if (strpos(trim($line), '#') === 0 || strpos($line, '=') === false) continue;
        
        list($name, $value) = explode('=', $line, 2);
        $_ENV[trim($name)] = trim($value);
    }
}

loadEnv(__DIR__ . '/.env');

try {
    // ฐานข้อมูลระบบ
    $dsn_sys = "mysql:host=" . ($_ENV['DB_SYS_HOST'] ?? 'localhost') . ";dbname=" . ($_ENV['DB_SYS_NAME'] ?? '') . ";charset=utf8";
    $conn_sys = new PDO($dsn_sys, $_ENV['DB_SYS_USER'] ?? 'root', $_ENV['DB_SYS_PASS'] ?? '');
    $conn_sys->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn_sys->exec("set names utf8");

    // ฐานข้อมูลดิบ (แก้ไขจุดขึ้นบรรทัดใหม่)
    $dsn_data = "mysql:host=" . ($_ENV['DB_DATA_HOST'] ?? 'localhost') . ";dbname=" . ($_ENV['DB_DATA_NAME'] ?? '') . ";charset=utf8";
    $conn_data = new PDO($dsn_data, $_ENV['DB_DATA_USER'] ?? 'root', $_ENV['DB_DATA_PASS'] ?? '');
    $conn_data->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $conn_data->exec("set names utf8");

} catch (PDOException $e) {
    // แสดงข้อความ Error แบบที่ไม่อันตราย (ไม่หลุดรหัสผ่าน)
    error_log($e->getMessage()); // บันทึกลง Log
    die("ขออภัย: ไม่สามารถเชื่อมต่อฐานข้อมูลได้ กรุณาตรวจสอบการตั้งค่า");
}
?>