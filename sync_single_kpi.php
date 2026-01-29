<?php
include 'config.php';
$id = $_GET['id'] ?? 0;
$start = '2025-10-01';
$end = date('Y-m-d');

if ($id > 0) {
    $stmt = $conn_sys->prepare("SELECT id, sql_query FROM kpi_settings WHERE id = ?");
    $stmt->execute([$id]);
    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {
        $final_query = str_replace([':start_date', ':end_date'], ["'$start'", "'$end'"], $row['sql_query']);
        try {
            $query_stmt = $conn_data->query($final_query);
            $result_data = $query_stmt->fetch(PDO::FETCH_ASSOC);
            $actual = (float)($result_data['result'] ?? 0);

            $update = $conn_sys->prepare("UPDATE kpi_settings SET last_result = ?, last_updated = NOW() WHERE id = ?");
            $update->execute([$actual, $id]);
            echo json_encode(['status' => 'success']);
        } catch (Exception $e) {
            echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
        }
    }
}
?>