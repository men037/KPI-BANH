<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ขอเปลี่ยนรหัสผ่าน | BANNA KPI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include_once 'common_css.php'; ?>
    <style>
        body { background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%); height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 100%; max-width: 400px; border-radius: 20px; box-shadow: 0 15px 35px rgba(0,0,0,0.2); }
        .btn-navy { background-color: #1a237e; color: white; border: none; }
        .btn-navy:hover { background-color: #0d1642; color: white; }
    </style>
</head>
<body>

<div class="login-card bg-white p-4">
    <div class="text-center mb-4">
        <i class="fas fa-user-lock fa-3x text-navy mb-3"></i>
        <h4 class="fw-bold text-navy">ขอเปลี่ยนรหัสผ่าน</h4>
        <p class="text-muted small">กรอกข้อมูลเพื่อส่งคำขอเปลี่ยนรหัสผ่านใหม่ <br>คำขอของคุณจะต้องได้รับการอนุมัติจาก Admin ก่อนจึงจะใช้งานได้</p>
    </div>

    <?php if(isset($_SESSION['msg'])): ?>
        <div class="alert alert-info py-2 small text-center">
            <?php echo $_SESSION['msg']; unset($_SESSION['msg']); ?>
        </div>
    <?php endif; ?>

    <form action="forgot_process.php" method="POST">
        <div class="mb-3">
            <label class="form-label small fw-bold">ชื่อผู้ใช้งาน (Username)</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                <input type="text" name="username" class="form-control border-start-0 bg-light" placeholder="ระบุ Username ของคุณ" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="form-label small fw-bold">รหัสผ่านใหม่ที่ต้องการ (New Password)</label>
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0"><i class="fas fa-key text-muted"></i></span>
                <input type="password" name="new_password" class="form-control border-start-0 bg-light" placeholder="ระบุรหัสใหม่ที่ต้องการใช้" required>
            </div>
            <div class="form-text" style="font-size: 0.7rem;">รหัสผ่านเดิมจะยังใช้งานได้จนกว่า Admin จะอนุมัติ</div>
        </div>

        <button type="submit" name="btn_request" class="btn btn-navy w-100 mb-3 shadow">
            <i class="fas fa-paper-plane me-2"></i>ส่งคำขอเปลี่ยนรหัสผ่าน
        </button>
        
        <div class="text-center">
            <a href="login.php" class="text-decoration-none small text-muted"><i class="fas fa-arrow-left me-1"></i> กลับไปหน้า Login</a>
        </div>
    </form>
</div>

</body>
</html>