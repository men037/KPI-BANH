<?php
include_once 'auth_check.php'; // ตรวจสอบว่า Login หรือยัง
include_once 'admin_check.php'; // ตรวจสอบว่าเป็น Admin หรือไม่
include_once 'config.php';

// ดึงข้อมูลผู้ใช้งาน
$stmt = $conn_sys->query("SELECT * FROM users ORDER BY id DESC");
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>จัดการผู้ใช้งาน | KPI System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <?php include_once 'common_css.php'; ?>
</head>
<body>

<div class="wrapper d-flex">
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h2 class="text-navy fw-bold mb-0"><i class="fas fa-users-cog me-2"></i> จัดการผู้ใช้งาน</h2>
            <button class="btn btn-navy shadow-sm" data-bs-toggle="modal" data-bs-target="#addUserModal">
                <i class="fas fa-plus-circle me-1"></i> เพิ่มผู้ใช้ใหม่
            </button>
        </div>

        <div class="card border-0 shadow-sm rounded-4 overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-navy text-white">
                            <tr>
                                <th class="ps-4">ชื่อ-นามสกุล</th>
                                <th>Username</th>
                                <th>สิทธิการเข้าถึง</th>
                                <th>สถานะ</th>
                                <th class="text-center">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($users as $u): ?>
                            <tr>
                                <td class="ps-4 fw-medium"><?php echo htmlspecialchars($u['full_name']); ?></td>
                                <td><code class="text-primary"><?php echo htmlspecialchars($u['username']); ?></code></td>
                                <td>
                                    <span class="badge <?php echo $u['role'] == 'admin' ? 'bg-danger' : 'bg-info'; ?> rounded-pill px-3">
                                        <?php echo strtoupper($u['role']); ?>
                                    </span>
                                </td>
                               <td>
    <?php if ($u['is_active']): ?>
        <span class="text-success small"><i class="fas fa-check-circle me-1"></i>ใช้งานอยู่</span>
    <?php else: ?>
        <span class="text-muted small"><i class="fas fa-times-circle me-1"></i>ระงับการใช้</span>
    <?php endif; ?>

    <?php if (!empty($u['pending_password'])): ?>
        <div class="mt-2 p-2 bg-light rounded border">
            <div class="badge bg-warning text-dark mb-2 shadow-sm">
                <i class="fas fa-clock me-1"></i> รออนุมัติรหัสใหม่
            </div>
            <div class="d-flex gap-1">
                <a href="admin_approve_pass.php?id=<?= $u['id']; ?>&action=approve" 
                   class="btn btn-success btn-sm w-100" 
                   onclick="return confirm('ยืนยันการอนุมัติรหัสผ่านใหม่?')">อนุมัติ</a>
                <a href="admin_approve_pass.php?id=<?= $u['id']; ?>&action=reject" 
                   class="btn btn-danger btn-sm w-100" 
                   onclick="return confirm('ปฏิเสธคำขอนี้?')">ปฏิเสธ</a>
            </div>
        </div>
    <?php endif; ?>
</td>
                                <td class="text-center">
                                    <button class="btn btn-light btn-sm rounded-3 me-1 text-navy border" 
                                            onclick="openResetModal(<?= $u['id']; ?>, '<?= htmlspecialchars($u['full_name']); ?>')"
                                            title="เปลี่ยนรหัสผ่าน">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <button class="btn btn-light btn-sm rounded-3 text-danger border" 
                                            onclick="deleteUser(<?= $u['id']; ?>)"
                                            title="ลบผู้ใช้">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </td>
                                
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="addUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-navy"><i class="fas fa-user-plus me-2"></i>เพิ่มสมาชิกใหม่</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="user_process.php" method="POST">
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">ชื่อ-นามสกุล</label>
                        <input type="text" name="full_name" class="form-control" placeholder="ระบุชื่อจริง-นามสกุล" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Username</label>
                        <input type="text" name="username" class="form-control" placeholder="สำหรับใช้ Login" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Password</label>
                        <input type="password" name="password" class="form-control" placeholder="กำหนดรหัสผ่านเบื้องต้น" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label small fw-bold">สิทธิการเข้าถึง</label>
                        <select name="role" class="form-select">
                            <option value="user">User (ดูรายงาน)</option>
                            <option value="admin">Admin (จัดการระบบ)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="btn_add" class="btn btn-navy px-4 shadow-sm">บันทึกข้อมูล</button>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal fade" id="resetPassModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow rounded-4">
            <div class="modal-header border-0 pb-0">
                <h5 class="modal-title fw-bold text-navy"><i class="fas fa-unlock-alt me-2"></i>เปลี่ยนรหัสผ่าน</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formResetPass">
                <div class="modal-body text-start">
                    <p class="text-muted small">ผู้ใช้งาน: <b id="display_name" class="text-dark"></b></p>
                    <input type="hidden" id="reset_user_id" name="user_id">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">รหัสผ่านใหม่</label>
                        <input type="password" name="new_password" class="form-control" placeholder="ระบุรหัสผ่านใหม่อย่างน้อย 6 ตัวอักษร" required>
                    </div>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" class="btn btn-navy shadow-sm">บันทึกรหัสผ่านใหม่</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
// ฟังก์ชันเปิด Modal เปลี่ยนรหัสผ่าน
function openResetModal(id, name) {
    document.getElementById('reset_user_id').value = id;
    document.getElementById('display_name').innerText = name;
    var myModal = new bootstrap.Modal(document.getElementById('resetPassModal'));
    myModal.show();
}

// ฟังก์ชันส่งข้อมูลเปลี่ยนรหัสผ่าน (AJAX)
document.getElementById('formResetPass').onsubmit = function(e) {
    e.preventDefault();
    const formData = new FormData(this);

    fetch('user_reset_password.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if(data.status === 'success') {
            Swal.fire({
                icon: 'success',
                title: 'สำเร็จ!',
                text: 'เปลี่ยนรหัสผ่านเรียบร้อยแล้ว',
                confirmButtonColor: '#1a237e'
            }).then(() => location.reload());
        } else {
            Swal.fire('เกิดข้อผิดพลาด', data.message, 'error');
        }
    })
    .catch(error => {
        Swal.fire('ข้อผิดพลาด', 'ไม่สามารถเชื่อมต่อเซิร์ฟเวอร์ได้', 'error');
    });
};

// ฟังก์ชันลบผู้ใช้ (ตัวอย่าง)
function deleteUser(id) {
    Swal.fire({
        title: 'ยืนยันการลบ?',
        text: "คุณต้องการลบผู้ใช้งานนี้ใช่หรือไม่?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        cancelButtonColor: '#3085d6',
        confirmButtonText: 'ใช่, ลบเลย!',
        cancelButtonText: 'ยกเลิก'
    }).then((result) => {
        if (result.isConfirmed) {
            // ส่งค่าไปลบ (คุณต้องสร้างไฟล์ user_delete.php ต่อ)
            window.location.href = 'user_delete.php?id=' + id;
        }
    })
}
</script>

</body>
</html>