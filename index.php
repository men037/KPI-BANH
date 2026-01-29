<?php include 'config.php'; ?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>KPI Dashboard</title>
    <style>
        body { font-family: 'Segoe UI', sans-serif; margin: 0; display: flex; background: #f0f2f5; }
        /* Sidebar Tone: Deep Blue */
        .sidebar { width: 250px; height: 100vh; background: #1a237e; color: white; padding: 20px; position: fixed; }
        .sidebar h2 { border-bottom: 2px solid #3f51b5; padding-bottom: 10px; }
        .sidebar a { color: white; text-decoration: none; display: block; padding: 10px 0; transition: 0.3s; }
        .sidebar a:hover { color: #8c9eff; }
        
        /* Main Content Tone: White & Light Blue */
        .main-content { margin-left: 290px; padding: 40px; width: 100%; }
        table { width: 100%; border-collapse: collapse; background: white; border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.1); }
        th { background: #3f51b5; color: white; padding: 15px; text-align: left; }
        td { padding: 15px; border-bottom: 1px solid #ddd; }
        tr:hover { background: #e8eaf6; }
        .badge { padding: 5px 10px; border-radius: 4px; font-weight: bold; background: #3f51b5; color: white; }
    </style>
</head>
<body>

<div class="sidebar">
    <h2>KPI System</h2>
    <a href="index.php">📊 Dashboard</a>
    <a href="manage_kpi.php">⚙️ ตั้งค่า KPI / Query</a>
</div>

<div class="main-content">
    <h1 style="color: #1a237e;">สรุปผลงานตามตัวชี้วัด</h1>
    <table>
        <thead>
            <tr>
                <th>ชื่อตัวชี้วัด</th>
                <th>เป้าหมาย</th>
                <th>ผลงาน</th>
                <th>ร้อยละ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            // ดึงรายชื่อ KPI จากฐานที่ 1
            $stmt = $conn_sys->query("SELECT * FROM kpi_settings");
            while ($row = $stmt->fetch()) {
                
                // นำ Query จากฐานที่ 1 ไปประมวลผลในฐานที่ 2
                $query_stmt = $conn_data->query($row['sql_query']);
                $result_data = $query_stmt->fetch(PDO::FETCH_ASSOC);
                $actual_value = $result_data['result'] ?? 0; // สมมติว่าใน Query ตั้งชื่อ AS result
                
                $percentage = ($actual_value / $row['target_value']) * 100;
                
                echo "<tr>
                        <td>{$row['kpi_name']}</td>
                        <td>" . number_format($row['target_value'], 2) . "</td>
                        <td>" . number_format($actual_value, 2) . "</td>
                        <td><span class='badge'>" . number_format($percentage, 2) . "%</span></td>
                      </tr>";
            }
            ?>
        </tbody>
    </table>
</div>

</body>
</html>