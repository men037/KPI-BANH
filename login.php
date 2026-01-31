<?php session_start(); ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>เข้าสู่ระบบ | KPI System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include_once 'common_css.php'; ?>
    
    <style>
        body {
            background: linear-gradient(135deg, #1a237e 0%, #0d47a1 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .login-card {
            width: 100%;
            max-width: 400px;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 15px 35px rgba(0,0,0,0.2);
        }
        .login-header {
            background: white;
            padding: 30px;
            text-align: center;
        }
        .login-header i {
            font-size: 3rem;
            color: var(--navy-main);
            margin-bottom: 10px;
        }
        .form-control-lg {
            border-radius: 10px;
            font-size: 1rem;
        }
        .btn-login {
            background: var(--navy-main);
            border: none;
            border-radius: 10px;
            padding: 12px;
            font-weight: bold;
            transition: 0.3s;
        }
        .btn-login:hover {
            background: #000051;
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

<div class="login-card bg-white">
    <div class="login-header">
        <i class="fas fa-user-circle"></i>
        <h4 class="fw-bold text-navy">BANNA KPI</h4>
        <p class="text-muted small">กรุณาเข้าสู่ระบบเพื่อใช้งาน</p>
    </div>
    
    <div class="card-body p-4 pt-0">
        <?php if(isset($_SESSION['error'])): ?>
            <div class="alert alert-danger py-2 small text-center">
                <i class="fas fa-exclamation-triangle me-2"></i><?php echo $_SESSION['error']; unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <form action="login_process.php" method="POST">
            <div class="mb-3">
                <label class="form-label small fw-bold">ชื่อผู้ใช้งาน (Username)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-user text-muted"></i></span>
                    <input type="text" name="username" class="form-control form-control-lg border-start-0 bg-light" placeholder="Username" required>
                </div>
            </div>
            
            <div class="mb-4">
                <label class="form-label small fw-bold">รหัสผ่าน (Password)</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0"><i class="fas fa-lock text-muted"></i></span>
                    <input type="password" name="password" class="form-control form-control-lg border-start-0 bg-light" placeholder="Password" required>
                </div>
            </div>

            <button type="submit" class="btn btn-primary btn-login w-100 mb-3 shadow">
                <i class="fas fa-sign-in-alt me-2"></i> เข้าสู่ระบบ
            </button>
            
           <div class="text-center">
            <a href="forgot_password.php" class="text-decoration-none small text-muted">ลืมรหัสผ่าน?</a>
        </div>

        <div class="text-center mt-4">
            <hr class="mx-5 opacity-25"> <p class="text-muted mb-0" style="font-size: 0.75rem;">
                © 2026 โรงพยาบาลบ้านนา สงวนลิขสิทธิ์
            </p>
        </div>
            
        </form>
    </div>
</div>

</body>
</html>