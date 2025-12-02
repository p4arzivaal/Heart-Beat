<?php
/**
 * Heart Beat Tracker API - Save Medical Report
 * Endpoint untuk menyimpan medical report
 * 
 * Usage: POST http://localhost/heartbeat/api/save_report.php
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once '../config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        
        $nama = trim($input['nama'] ?? '');
        $gender = trim($input['gender'] ?? '');
        $umur = intval($input['umur'] ?? 0);
        $avg_bpm = floatval($input['avg_bpm'] ?? 0);
        $predicted_activity = trim($input['predicted_activity'] ?? 'Unknown');
        
        // Validate input
        if (empty($nama) || empty($gender) || $umur < 1) {
            throw new Exception('Invalid user data');
        }
        
        // Save user if not exists
        $stmt = $mysqli->prepare('INSERT IGNORE INTO users (nama, gender, umur) VALUES (?, ?, ?)');
        $stmt->bind_param('ssi', $nama, $gender, $umur);
        $stmt->execute();
        
        // Get user ID
        $stmt = $mysqli->prepare('SELECT id FROM users WHERE nama = ? LIMIT 1');
        $stmt->bind_param('s', $nama);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $user_id = $user['id'] ?? 0;
        
        if ($user_id === 0) {
            throw new Exception('Failed to save user');
        }
        
        // Save medical report
        $stmt = $mysqli->prepare('INSERT INTO medical_reports (user_id, avg_bpm, predicted_activity, report_date) VALUES (?, ?, ?, NOW())');
        $stmt->bind_param('ids', $user_id, $avg_bpm, $predicted_activity);
        
        if (!$stmt->execute()) {
            throw new Exception('Failed to save report');
        }
        
        $report_id = $mysqli->insert_id;
        
        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Report saved successfully',
            'report_id' => $report_id,
            'user_id' => $user_id
        ]);
        
    } else {
        http_response_code(405);
        echo json_encode(['status' => 'error', 'message' => 'Method not allowed']);
    }
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
