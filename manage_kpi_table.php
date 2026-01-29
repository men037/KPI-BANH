<div class="card shadow-sm border-0">
    <div class="card-header bg-secondary py-3 text-white fw-bold">
        <i class="fas fa-list me-1"></i> รายการตัวชี้วัดทั้งหมด
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr class="table-light">
                        <th class="ps-4" style="width: 120px;">รหัส</th>
                        <th>ชื่อตัวชี้วัด</th>
                        <th class="text-center" style="width: 150px;">สถานะ</th>
                        <th class="text-center" style="width: 150px;">จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $stmt = $conn_sys->query("SELECT * FROM kpi_settings ORDER BY kpi_code DESC");
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        $isActive = $row['is_active'] == 1;
                    ?>
                        <tr class="<?php echo !$isActive ? 'status-off' : ''; ?> align-middle">
                            <td class="ps-4 fw-bold text-primary"><?php echo $row['kpi_code']; ?></td>
                            <td>
                                <div class="fw-bold text-navy"><?php echo htmlspecialchars($row['kpi_name']); ?></div>
                                <code class="small text-muted" style="font-size: 0.7rem;"><?php echo htmlspecialchars(substr($row['sql_query'], 0, 80)); ?>...</code>
                            </td>
                            <td class="text-center">
                                <a href="?toggle_id=<?php echo $row['id']; ?>&current_status=<?php echo $row['is_active']; ?>" 
                                   class="btn btn-sm <?php echo $isActive ? 'btn-success' : 'btn-outline-secondary'; ?> rounded-pill shadow-sm" 
                                   style="min-width: 110px;">
                                    <?php echo $isActive ? '<i class="fas fa-check-circle"></i> เปิดใช้งาน' : '<i class="fas fa-times-circle"></i> ปิดใช้งาน'; ?>
                                </a>
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-outline-primary btn-sm rounded-circle me-2" 
                                        onclick='editKPI(<?php echo htmlspecialchars(json_encode($row), ENT_QUOTES, "UTF-8"); ?>)' 
                                        title="แก้ไข">
                                    <i class="fas fa-edit"></i>
                                </button>
                                
                                <a href="?delete=<?php echo $row['id']; ?>" 
                                class="btn btn-outline-danger btn-sm rounded-circle" 
                                onclick="return confirm('ยืนยันการลบตัวชี้วัดนี้?')" 
                                title="ลบ">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="editModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg border-0">
        <div class="modal-content shadow-lg border-0">
            <div class="modal-header bg-navy text-white">
                <h5 class="modal-title">
                    <i class="fas fa-edit me-2"></i>แก้ไขตัวชี้วัด 
                    <span id="display_code" class="badge bg-light text-navy ms-2"></span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST">
                <div class="modal-body p-4">
                    <input type="hidden" name="id" id="edit_id">
                    <div class="row">
                        <div class="col-md-8 mb-3">
                            <label class="form-label fw-bold">ชื่อตัวชี้วัด</label>
                            <input type="text" name="name" id="edit_name" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-md-4 mb-3">
                            <label class="form-label fw-bold">เป้าหมาย (Target)</label>
                            <input type="number" step="0.01" name="target" id="edit_target" class="form-control shadow-sm" required>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold text-primary">SQL Query (ประมวลผลที่ฐานข้อมูลที่ 2)</label>
                            <textarea name="query" id="edit_query" class="form-control font-monospace shadow-sm" rows="8" required></textarea>
                            <div class="form-text mt-2">ใช้<code> result </code> แทนผลลัพธ์ ใช้ <code>:start_date</code> และ <code>:end_date</code> แทนช่วงวันที่</div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-0">
                    <button type="button" class="btn btn-secondary px-4" data-bs-dismiss="modal">ยกเลิก</button>
                    <button type="submit" name="edit_kpi" class="btn btn-navy px-5 shadow">
                        <i class="fas fa-save me-1"></i> บันทึกการแก้ไข
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>