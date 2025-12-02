<?php
/**
 * Heart Beat Tracker - Database Configuration
 * Konfigurasi koneksi database MySQL
 */

// Database Configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'heartbeat_db');

// API Configuration
define('API_BASE_URL', 'http://localhost/heartbeat/api/');
define('TIMEZONE', 'Asia/Jakarta');

// Set timezone
date_default_timezone_set(TIMEZONE);

error_reporting(E_ALL);
ini_set('display_errors', 0);
ini_set('log_errors', 1);

// Database connection with error suppression
$mysqli = @new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);

if ($mysqli->connect_error) {
    // Connection failed - use session-based storage instead
    define('USE_SESSION_STORAGE', true);
} else {
    // Connection successful
    $mysqli->set_charset('utf8mb4');
    define('USE_SESSION_STORAGE', false);
}

// If database is not available, store data in session
if (!isset($mysqli) || USE_SESSION_STORAGE) {
    // Initialize session data storage
    if (!isset($_SESSION)) {
        session_start();
    }

    if (!isset($_SESSION['bpm_data'])) {
        $_SESSION['bpm_data'] = [];
    }
}
?>
