<?php ob_start(); session_start(); error_reporting(0); ini_set('display_errors', 0);

if (!isset($_SESSION['user_id'])) { header('Location: index.php'); exit; }

$page = $_GET['page'] ?? 'home';
$valid_pages = ['home', 'realtime', 'weekly', 'report', 'export'];
if (!in_array($page, $valid_pages)) { $page = 'home'; }
?><!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Heart Beat Tracker Dashboard</title>
    <link rel="stylesheet" href="css/style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>

    <style>
        /* Default (Desktop) - Tidak merubah tampilan asli */
        
        /* MEDIA QUERY UNTUK HP (Max Width 768px) */
        @media (max-width: 768px) {
            /* 1. Header */
            .header {
                padding: 0 15px;
                justify-content: space-between;
            }
            .header-title { font-size: 18px; margin-left: 10px; }
            .user-status, .desktop-only { display: none !important; } /* Sembunyikan info detail user */
            #mobile-toggle { display: block !important; } /* Munculkan tombol burger */

            /* 2. Sidebar (Hidden by default) */
            .sidebar {
                position: fixed;
                top: 0; left: 0; bottom: 0;
                width: 260px;
                z-index: 1000;
                transform: translateX(-100%); /* Sembunyikan ke kiri */
                transition: transform 0.3s ease;
            }
            .sidebar.active { transform: translateX(0); } /* Munculkan saat aktif */
            .mobile-close-btn { display: block !important; }
            .mobile-logout { display: flex !important; }

            /* 3. Main Content */
            .main-content {
                margin-left: 0 !important; /* Hilangkan margin kiri sidebar */
                padding-top: 80px; /* Beri jarak dari header */
                width: 100%;
            }
            .page-container { padding: 15px; }

            /* 4. Grid System (Agar kotak tidak gepeng) */
            /* Paksa semua grid menjadi 1 kolom ke bawah */
            .grid, .grid-cols-4, .grid-cols-3, .grid-cols-2 {
                display: grid !important;
                grid-template-columns: 1fr !important;
                gap: 15px !important;
            }

            /* 5. Chart / Grafik */
            .chart-wrapper canvas {
                min-height: 250px;
            }
            
            /* 6. Table (Agar bisa scroll samping jika tabel lebar) */
            .table-container {
                overflow-x: auto;
            }
        }
    </style>
</head>
<body>
    <div class="dashboard-wrapper">
        <?php include 'includes/sidebar.php'; ?>
        <main class="main-content">
            <?php include 'includes/header.php'; ?>
            <div class="page-container">
                <?php
                    switch ($page) {
                        case 'realtime':
                            include 'pages/realtime-monitor.php';
                            break;
                        case 'weekly':
                            include 'pages/weekly-data.php';
                            break;
                        case 'report':
                            include 'pages/medical-report.php';
                            break;
                        case 'export':
                            include 'pages/export.php';
                            break;
                        default:
                            include 'pages/home.php';
                    }
                ?>
            </div>
        </main>
    </div>

    <script>
        // Fungsi Toggle Sidebar untuk Mobile
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            // Toggle class 'active'
            if (sidebar.classList.contains('active')) {
                sidebar.classList.remove('active');
                overlay.style.display = 'none';
            } else {
                sidebar.classList.add('active');
                overlay.style.display = 'block';
            }
        }

        // Fungsi Logout
        function logout() {
            if(confirm('Apakah Anda yakin ingin keluar?')) {
                window.location.href = 'logout.php';
            }
        }
    </script>
    
    <script src="js/main.js"></script>
</body>
</html>