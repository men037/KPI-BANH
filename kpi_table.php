<style>
    @import url('https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;500;700&display=swap');

    .kpi-container {
        font-family: 'Sarabun', sans-serif;
    }

    .text-navy { color: #1a237e; }
    
    /* ฟอนต์ตัวเลขให้ดูทันสมัยและอ่านง่าย */
    .num-font {
        font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
    }

    /* หัวตารางคุมโทน Navy */
    .table thead th { 
        background-color: #1a237e !important; 
        color: white;
        border: none; 
        font-weight: 500; 
        font-size: 0.9rem; 
        padding: 15px;
    }

    /* ปรับแต่งช่องร้อยละ */
    .pct-label {
        padding: 6px 12px;
        border-radius: 5px;
        font-weight: 700;
        display: inline-block;
        min-width: 85px;
        text-align: right; /* ตัวเลขในบล็อกชิดขวา */
    }

    .table tbody tr:hover { background-color: #f1f4ff; transition: 0.2s; }
</style>

<div class="kpi-container card shadow-sm border-0">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4 text-start" style="width: 120px;">รหัส KPI</th>
                        <th class="text-start">ชื่อตัวชี้วัด</th>
                        <th class="text-end" style="width: 150px;">เป้าหมาย</th>
                        <th class="text-end" style="width: 150px;">ผลงาน</th>
                        <th class="text-end pe-4" style="width: 130px;">ร้อยละ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    // 1. ดึงข้อมูลจากฐานที่ 1 อย่างเดียว (is_active = 1)
                    // เราจะใช้ last_result ที่เรา "พัก" ข้อมูลไว้มาแสดงแทนการคำนวณใหม่
                    $stmt = $conn_sys->query("SELECT * FROM kpi_settings WHERE is_active = 1 ORDER BY kpi_code ASC");
                    
                    while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                        
                        // 2. ดึงค่าจากคอลัมน์ที่เราทำ Cache ไว้ (ไม่ต้องวิ่งไปฐานที่ 2 แล้ว)
                        $actual_value = (float)($row['last_result'] ?? 0);
                        $target = (float)$row['target_value'];
                        
                        // 3. คำนวณร้อยละ
                        $percentage = ($target > 0) ? ($actual_value / $target) * 100 : 0;
                        
                        // 4. เลือกสีตามเกณฑ์
                        if ($percentage >= 100) { $bg = '#e8f5e9'; $txt = '#2e7d32'; }
                        elseif ($percentage >= 80) { $bg = '#fffde7'; $txt = '#f57f17'; }
                        else { $bg = '#ffebee'; $txt = '#c62828'; }
                    ?>
                        <tr class="align-middle">
                            <td class="ps-4 num-font fw-bold text-muted small"><?php echo $row['kpi_code']; ?></td>
                            <td class="text-start fw-medium text-navy"><?php echo htmlspecialchars($row['kpi_name']); ?></td>
                            
                            <td class="text-end num-font"><?php echo number_format($target, 2); ?></td>
                            <td class="text-end num-font fw-bold"><?php echo number_format($actual_value, 2); ?></td>
                            <td class="text-end pe-4">
                                <span class="pct-label num-font" style="background-color: <?php echo $bg; ?>; color: <?php echo $txt; ?>;">
                                    <?php echo number_format($percentage, 2); ?>%
                                </span>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </div>
</div>