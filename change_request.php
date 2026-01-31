<?php 
include_once 'auth_check.php'; 
include_once 'config.php';
?>
<form action="change_request_process.php" method="POST">
    <div class="mb-3">
        <label>รหัสผ่านใหม่ที่ต้องการใช้</label>
        <input type="password" name="new_password" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">ส่งคำขอเปลี่ยนรหัสผ่าน</button>
</form>