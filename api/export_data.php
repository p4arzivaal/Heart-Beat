<?php
/**
 * Heart Beat Tracker API - Export Data
 * Endpoint untuk export data BPM ke CSV atau JSON
 * 
 * Usage: GET http://localhost/heartbeat/api/export_data.php?format=csv
 * Supported formats: csv, json, pdf
 */

header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config.php';

try {
    $format = $_GET['format'] ?? 'csv';
    $start_date = $_GET['start_date'] ?? date('Y-m-d', strtotime('-7 days'));
    $end_date = $_GET['end_date'] ?? date('Y-m-d');
    
    if (!USE_SESSION_STORAGE) {
        // Query data dari database
        $query = "SELECT bpm, timestamp FROM sensor_data WHERE DATE(timestamp) BETWEEN ? AND ? ORDER BY timestamp ASC";
        $stmt = $mysqli->prepare($query);
        $stmt->bind_param('ss', $start_date, $end_date);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $data = [];
        while ($row = $result->fetch_assoc()) {
            $data[] = $row;
        }
    } else {
        // Gunakan session data jika database tidak tersedia
        $data = $_SESSION['bpm_data'] ?? [];
    }
    
    if ($format === 'csv') {
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="heartbeat_data_' . date('Y-m-d_H-i-s') . '.csv"');
        
        $output = fopen('php://output', 'w');
        fputcsv($output, ['BPM', 'Timestamp']);
        
        foreach ($data as $row) {
            fputcsv($output, [$row['bpm'], $row['timestamp']]);
        }
        
        fclose($output);
        
    } elseif ($format === 'json') {
        header('Content-Type: application/json; charset=utf-8');
        header('Content-Disposition: attachment; filename="heartbeat_data_' . date('Y-m-d_H-i-s') . '.json"');
        
        echo json_encode([
            'status' => 'success',
            'export_date' => date('Y-m-d H:i:s'),
            'total_records' => count($data),
            'date_range' => "$start_date to $end_date",
            'data' => $data
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        
    } else {
        http_response_code(400);
        echo json_encode(['status' => 'error', 'message' => 'Invalid format. Supported: csv, json']);
    }
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
