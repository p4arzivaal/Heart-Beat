<?php
// =========================================
// Heart Beat Tracker - Database Setup
// =========================================
// File ini digunakan untuk setup database secara otomatis dari browser

error_reporting(E_ALL);
ini_set('display_errors', 1);

// Koneksi ke MySQL tanpa database terlebih dahulu
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';

try {
    $conn = new mysqli($db_host, $db_user, $db_pass);
    
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // Baca file main.sql
    $sql_file = file_get_contents('main.sql');
    
    if ($sql_file === false) {
        die("Error: File main.sql tidak ditemukan!");
    }

    // Jalankan SQL queries
    $queries = explode(';', $sql_file);
    $success_count = 0;
    $error_count = 0;
    $errors = [];

    foreach ($queries as $query) {
        $query = trim($query);
        
        // Skip empty queries dan comments
        if (empty($query) || strpos($query, '--') === 0) {
            continue;
        }

        if (!$conn->query($query)) {
            $error_count++;
            $errors[] = $conn->error;
        } else {
            $success_count++;
        }
    }

    $conn->close();

    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Database Setup - Heart Beat Tracker</title>
        <style>
            * {
                margin: 0;
                padding: 0;
                box-sizing: border-box;
            }
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                padding: 40px;
                max-width: 600px;
                width: 100%;
            }
            h1 {
                color: #333;
                margin-bottom: 10px;
                text-align: center;
                font-size: 28px;
            }
            .subtitle {
                text-align: center;
                color: #666;
                margin-bottom: 30px;
                font-size: 14px;
            }
            .status-box {
                padding: 20px;
                border-radius: 10px;
                margin-bottom: 20px;
                border-left: 4px solid;
            }
            .status-success {
                background-color: #d4edda;
                border-left-color: #28a745;
                color: #155724;
            }
            .status-error {
                background-color: #f8d7da;
                border-left-color: #dc3545;
                color: #721c24;
            }
            .status-title {
                font-weight: bold;
                font-size: 16px;
                margin-bottom: 10px;
            }
            .status-detail {
                font-size: 14px;
                line-height: 1.6;
            }
            .error-list {
                background: white;
                padding: 15px;
                border-radius: 5px;
                margin-top: 10px;
                max-height: 200px;
                overflow-y: auto;
                border: 1px solid #ddd;
            }
            .error-item {
                color: #721c24;
                font-size: 12px;
                padding: 5px 0;
                border-bottom: 1px solid #f5c6cb;
            }
            .error-item:last-child {
                border-bottom: none;
            }
            .button-group {
                display: flex;
                gap: 10px;
                margin-top: 20px;
                justify-content: center;
            }
            a, button {
                padding: 12px 30px;
                border: none;
                border-radius: 8px;
                text-decoration: none;
                font-size: 14px;
                font-weight: 600;
                cursor: pointer;
                transition: all 0.3s ease;
            }
            .btn-success {
                background-color: #28a745;
                color: white;
            }
            .btn-success:hover {
                background-color: #218838;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
            }
            .btn-secondary {
                background-color: #6c757d;
                color: white;
            }
            .btn-secondary:hover {
                background-color: #5a6268;
                transform: translateY(-2px);
                box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
            }
            .icon {
                font-size: 24px;
                margin-right: 10px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>💾 Database Setup</h1>
            <p class="subtitle">Heart Beat Tracker - MySQL Database Initialization</p>

            <?php if ($error_count === 0): ?>
                <div class="status-box status-success">
                    <div class="status-title">✓ Setup Berhasil!</div>
                    <div class="status-detail">
                        Database dan semua tabel telah berhasil dibuat.<br>
                        <strong><?php echo $success_count; ?> queries</strong> berhasil dijalankan.
                    </div>
                </div>
                <div class="button-group">
                    <a href="index.php" class="btn-success">Lanjut ke Dashboard</a>
                </div>
            <?php else: ?>
                <div class="status-box status-error">
                    <div class="status-title">⚠ Ada Beberapa Error</div>
                    <div class="status-detail">
                        <strong><?php echo $success_count; ?></strong> queries berhasil<br>
                        <strong><?php echo $error_count; ?></strong> queries gagal
                    </div>
                    <?php if (!empty($errors)): ?>
                        <div class="error-list">
                            <?php foreach ($errors as $error): ?>
                                <div class="error-item">• <?php echo htmlspecialchars($error); ?></div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
                <div class="button-group">
                    <button onclick="location.reload()" class="btn-secondary">Coba Lagi</button>
                </div>
            <?php endif; ?>
        </div>
    </body>
    </html>
    <?php

} catch (Exception $e) {
    ?>
    <!DOCTYPE html>
    <html lang="id">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Error - Database Setup</title>
        <style>
            body {
                font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                min-height: 100vh;
                display: flex;
                align-items: center;
                justify-content: center;
                padding: 20px;
            }
            .container {
                background: white;
                border-radius: 15px;
                box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3);
                padding: 40px;
                max-width: 600px;
                text-align: center;
            }
            h1 {
                color: #dc3545;
                margin-bottom: 20px;
            }
            p {
                color: #666;
                line-height: 1.6;
                margin-bottom: 20px;
            }
            .error-message {
                background: #f8d7da;
                color: #721c24;
                padding: 15px;
                border-radius: 8px;
                border-left: 4px solid #dc3545;
                text-align: left;
                margin-bottom: 20px;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <h1>❌ Error Koneksi Database</h1>
            <p>Tidak dapat terhubung ke MySQL server.</p>
            <div class="error-message">
                <?php echo htmlspecialchars($e->getMessage()); ?>
            </div>
            <p><strong>Tips:</strong></p>
            <ul style="text-align: left; display: inline-block; color: #666;">
                <li>Pastikan MySQL/XAMPP sudah berjalan</li>
                <li>Cek kredensial database di file ini</li>
                <li>Default: user=<strong>root</strong>, password=<strong>kosong</strong></li>
            </ul>
        </div>
    </body>
    </html>
    <?php
}
?>
