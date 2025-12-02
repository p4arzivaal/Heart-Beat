<?php
/**
 * API: System Status Control
 * Mengatur status Start/Stop monitoring agar sinkron antara Web & ESP32
 */
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// File JSON untuk menyimpan status sementara
$statusFile = 'monitoring_state.json';

// Ambil Input
$input = json_decode(file_get_contents('php://input'), true);
$action = $input['action'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if ($action === 'start') {
        // Simpan status AKTIF
        $data = ['active' => true, 'start_time' => time()];
        file_put_contents($statusFile, json_encode($data));
        echo json_encode(['status' => 'started', 'active' => true]);
    } elseif ($action === 'stop') {
        // Simpan status NON-AKTIF
        $data = ['active' => false, 'start_time' => null];
        file_put_contents($statusFile, json_encode($data));
        echo json_encode(['status' => 'stopped', 'active' => false]);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Invalid action']);
    }
} else {
    // GET: Cek status saat ini
    if (file_exists($statusFile)) {
        echo file_get_contents($statusFile);
    } else {
        echo json_encode(['active' => false]);
    }
}
?>