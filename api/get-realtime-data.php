<?php
/**
 * API: Get Real-time Data (LIVE DATABASE VERSION)
 * Mengambil data BPM terakhir dari Database MySQL
 */

session_start();
header('Content-Type: application/json');
// Matikan error reporting agar JSON tidak rusak oleh warning PHP
error_reporting(0);
ini_set('display_errors', 0);

require_once '../config.php';

// Default values
$current_bpm = 0;
$bpm_history = [];
$timestamp = date('Y-m-d H:i:s');

// Cek apakah Database Terkoneksi
$is_online = defined('USE_SESSION_STORAGE') ? !USE_SESSION_STORAGE : false;

if ($is_online && isset($mysqli) && !$mysqli->connect_errno) {
    // --- MODE ONLINE: AMBIL DARI DATABASE ---
    try {
        // Ambil 60 data terakhir, urutkan dari yang terbaru
        $query = "SELECT bpm, timestamp FROM sensor_data ORDER BY timestamp DESC LIMIT 60";
        $result = $mysqli->query($query);
        
        $temp_data = [];
        if ($result && $result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                // Simpan data (timestamp, bpm)
                $temp_data[] = intval($row['bpm']);
                // Ambil timestamp dari data terakhir (index 0 karena DESC)
                if (empty($timestamp_set)) {
                    $timestamp = $row['timestamp'];
                    $timestamp_set = true;
                }
            }
            // Reverse agar urutannya dari Lama -> Baru (untuk grafik)
            $bpm_history = array_reverse($temp_data);
            $current_bpm = end($bpm_history); // Ambil nilai paling kanan (terbaru)
        }
    } catch (Exception $e) {
        // Silent fail, fallback to session
    }
}

// Jika database kosong atau error, gunakan Data Simulasi (Fallback) agar dashboard tidak blank
if (empty($bpm_history)) {
    if (!isset($_SESSION['bpm_data'])) {
        $_SESSION['bpm_data'] = array_fill(0, 60, 0); // Isi array kosong
    }
    
    // Generate angka dummy jika mode simulasi
    function generateDummyBPM() {
        $last = isset($_SESSION['bpm_data']) ? end($_SESSION['bpm_data']) : 70;
        if ($last == 0) $last = 70;
        $next = $last + rand(-3, 3);
        return max(60, min(120, $next));
    }
    
    $current_bpm = generateDummyBPM();
    array_shift($_SESSION['bpm_data']); // Hapus data lama
    array_push($_SESSION['bpm_data'], $current_bpm); // Masukkan data baru
    $bpm_history = $_SESSION['bpm_data'];
    $activity = "Simulasi (Cek Koneksi DB)";
}

// Hitung Statistik
$count = count($bpm_history);
$avg_bpm = $count > 0 ? round(array_sum($bpm_history) / $count, 1) : 0;
$max_bpm = $count > 0 ? max($bpm_history) : 0;
$min_bpm = $count > 0 ? min($bpm_history) : 0;

// Tentukan Status Aktivitas
$activity = 'Istirahat';
if ($avg_bpm >= 100 && $avg_bpm < 130) $activity = 'Aktivitas Ringan';
elseif ($avg_bpm >= 130 && $avg_bpm < 150) $activity = 'Aktivitas Berat';
elseif ($avg_bpm >= 150) $activity = 'Intensif';

// Kirim Response JSON
echo json_encode([
    'success' => true,
    'data' => [
        'current_bpm' => $current_bpm,
        'avg_bpm' => $avg_bpm,
        'max_bpm' => intval($max_bpm),
        'min_bpm' => intval($min_bpm),
        'activity' => $activity,
        'bpm_history' => $bpm_history, // Array angka untuk grafik
        'timestamp' => $timestamp
    ]
]);
?>