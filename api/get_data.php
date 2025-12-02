<?php
/**
 * Heart Beat Tracker API - Get Real-time Data
 * Endpoint untuk mengambil data real-time untuk dashboard
 * 
 * Usage: GET http://localhost/heartbeat/api/get_data.php?limit=60
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config.php';

try {
    $limit = intval($_GET['limit'] ?? 60);
    
    if ($limit < 1 || $limit > 1000) {
        $limit = 60;
    }
    
    // Get latest BPM data
    $query = "SELECT id, bpm, timestamp 
              FROM sensor_data 
              ORDER BY timestamp DESC 
              LIMIT ?";
    
    $stmt = $mysqli->prepare($query);
    $stmt->bind_param('i', $limit);
    $stmt->execute();
    $result = $stmt->get_result();
    
    $data = [];
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'id' => (int)$row['id'],
            'bpm' => (int)$row['bpm'],
            'timestamp' => $row['timestamp']
        ];
    }
    
    // Reverse to get chronological order
    $data = array_reverse($data);
    
    // Calculate statistics
    $bpm_values = array_column($data, 'bpm');
    $avg_bpm = count($bpm_values) > 0 ? round(array_sum($bpm_values) / count($bpm_values), 2) : 0;
    $min_bpm = count($bpm_values) > 0 ? min($bpm_values) : 0;
    $max_bpm = count($bpm_values) > 0 ? max($bpm_values) : 0;
    
    http_response_code(200);
    echo json_encode([
        'status' => 'success',
        'data' => $data,
        'statistics' => [
            'count' => count($data),
            'average_bpm' => $avg_bpm,
            'min_bpm' => $min_bpm,
            'max_bpm' => $max_bpm
        ]
    ]);
    
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
