<?php
/**
 * Heart Beat Tracker API - Save BPM Data
 * Menerima data dari ESP32 DAN mengirim balik status monitoring
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

session_start();
require_once '../config.php';

try {
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $input = json_decode(file_get_contents('php://input'), true);
        $bpm = intval($input['bpm'] ?? 0);
        $user_id = intval($input['user_id'] ?? ($_SESSION['user_id'] ?? 0));
        
        // --- 1. SIMPAN DATA KE DATABASE (Tetap Sama) ---
        if (!USE_SESSION_STORAGE) {
            $stmt = $mysqli->prepare('INSERT INTO sensor_data (bpm, timestamp) VALUES (?, NOW())');
            $stmt->bind_param('i', $bpm);
            $stmt->execute();
        } else {
            if (!isset($_SESSION['bpm_data'])) $_SESSION['bpm_data'] = [];
            $_SESSION['bpm_data'][] = ['bpm' => $bpm, 'timestamp' => date('Y-m-d H:i:s')];
        }
        
        // --- 2. [BARU] CEK STATUS MONITORING ---
        // Baca file yang dibuat oleh status.php
        $statusFile = 'monitoring_state.json';
        $monitorActive = false;
        
        if (file_exists($statusFile)) {
            $state = json_decode(file_get_contents($statusFile), true);
            $monitorActive = $state['active'] ?? false;
        }

        // --- 3. KIRIM RESPON KE ESP32 ---
        http_response_code(201);
        echo json_encode([
            'status' => 'success',
            'message' => 'Data saved',
            'monitor_active' => $monitorActive, // ESP32 akan membaca ini!
            'bpm' => $bpm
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