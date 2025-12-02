<?php 
// 1. AKTIFKAN ERROR REPORTING
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

ob_start(); 

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['user_id'])) { 
    header('Location: dashboard.php'); 
    exit; 
}

$error = '';

// --- LOGIKA FORM SUBMIT (TIDAK BERUBAH) ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $gender = trim($_POST['gender'] ?? '');
    $umur = trim($_POST['umur'] ?? '');
    $pekerjaan = trim($_POST['pekerjaan'] ?? '');
    
    if (empty($nama) || empty($gender) || empty($umur) || empty($pekerjaan)) {
        $error = 'Semua field harus diisi!';
    } elseif (!is_numeric($umur) || $umur < 1 || $umur > 120) {
        $error = 'Umur harus berupa angka antara 1-120!';
    } else {
        $user_id = null;
        $db_connected = false; 

        if (file_exists('config.php')) {
            include_once 'config.php';
            if (isset($mysqli) && $mysqli instanceof mysqli && !$mysqli->connect_errno) {
                $db_connected = true;
            }
        }
        
        $use_session = defined('USE_SESSION_STORAGE') ? USE_SESSION_STORAGE : false;

        if (!$use_session && $db_connected) {
            try {
                $mysqli->query("SET SESSION wait_timeout=5"); 
                $stmt = $mysqli->prepare('INSERT INTO users (nama, gender, umur, pekerjaan) VALUES (?, ?, ?, ?) ON DUPLICATE KEY UPDATE pekerjaan = ?');
                if ($stmt) {
                    $stmt->bind_param('ssiss', $nama, $gender, $umur, $pekerjaan, $pekerjaan);
                    if ($stmt->execute()) {
                        $stmt2 = $mysqli->prepare('SELECT id FROM users WHERE nama = ? LIMIT 1');
                        if ($stmt2) {
                            $stmt2->bind_param('s', $nama);
                            $stmt2->execute();
                            $res = $stmt2->get_result();
                            if ($row = $res->fetch_assoc()) $user_id = $row['id'];
                        }
                    }
                    $stmt->close();
                }
            } catch (Throwable $e) { error_log("DB Error: " . $e->getMessage()); }
        }

        if (!$user_id) $user_id = time(); 
        
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_name'] = $nama;
        $_SESSION['user_gender'] = $gender;
        $_SESSION['user_umur'] = $umur;
        $_SESSION['user_pekerjaan'] = $pekerjaan;
        $_SESSION['session_start'] = date('Y-m-d H:i:s');
        
        session_write_close();
        header('Location: dashboard.php');
        exit;
    }
}

$view = $_GET['view'] ?? 'landing';
if ($_SERVER['REQUEST_METHOD'] === 'POST') $view = 'login';
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Heart Beat Tracker - Proyek Kreatif Elektro II</title>
    <style>
        /* --- RESET & GLOBAL --- */
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Segoe UI', Roboto, Helvetica, Arial, sans-serif; }
        body { overflow-x: hidden; width: 100%; }
        html { scroll-behavior: smooth; }

        /* --- COMPONENTS --- */
        
        /* Logos */
        .logo-row {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 30px;
            margin-bottom: 25px;
            flex-wrap: wrap; /* Mencegah overflow jika layar sangat sempit */
        }
        
        .logo-img {
            height: 120px; 
            width: auto;
            object-fit: contain;
            transition: transform 0.3s ease;
            filter: drop-shadow(0 4px 6px rgba(0,0,0,0.1));
        }
        .logo-img:hover { transform: scale(1.1); }

        /* Glass Button */
        .glass-btn {
            display: inline-block;
            padding: 15px 40px;
            font-size: 1.1rem;
            font-weight: bold;
            text-decoration: none;
            color: #1e3a8a;
            border-radius: 50px;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.6);
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            cursor: pointer;
            text-align: center;
        }
        .glass-btn:hover { background: rgba(255, 255, 255, 0.7); transform: translateY(-3px); }

        /* --- 1. TAMPILAN LANDING PAGE --- */
        <?php if ($view === 'landing'): ?>
        
        /* Hero Section */
        .hero {
            min-height: 100vh; /* Ganti height jadi min-height agar konten tidak terpotong */
            width: 100%;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            color: #1a202c;
            padding: 20px; /* Tambah padding agar tidak mentok tepi di HP */
        }
        
        .hero::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: rgba(255, 255, 255, 0.3); z-index: 1;
        }
        
        .hero-content { z-index: 2; width: 100%; max-width: 800px; }
        
        .hero h1 { 
            font-size: 3.5rem; 
            font-weight: 800; 
            margin-bottom: 10px; 
            color: #1e3a8a; 
            text-shadow: 0 2px 4px rgba(255,255,255,0.8);
            line-height: 1.2;
        }
        .hero h2 { 
            font-size: 2rem; 
            margin-bottom: 40px; 
            color: #334155; 
            font-weight: 600; 
        }
        
        .btn-container { display: flex; gap: 20px; justify-content: center; flex-wrap: wrap; }
        
        /* Content Section */
        .content-section {
            background-color: #ffb3c6; 
            min-height: 100vh;
            color: #1e293b;
            padding: 80px 20px;
            display: flex;
            flex-direction: column;
            align-items: center;
        }

        /* About Section */
        #about { scroll-margin-top: 50px; }
        .about-container {
            width: 100%; /* Full width container */
            max-width: 1200px;
            display: flex;
            align-items: center; /* Center vertical */
            padding: 40px;
            margin-bottom: 100px;
            background: rgba(255, 255, 255, 0.4); 
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 30px;
            backdrop-filter: blur(12px);
            gap: 40px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
        }
        
        .about-img { flex: 1; }
        .about-img img { 
            width: 100%; 
            height: auto; /* Responsive image */
            border-radius: 15px; 
            box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
        }
        
        .about-text { flex: 2; }
        .about-text h2 { font-size: 2.5rem; margin-bottom: 20px; color: #be185d; } 
        .about-text p { font-size: 1.1rem; line-height: 1.8; color: #334155; text-align: justify; }

        /* Team Section */
        .team-title { font-size: 3rem; margin-bottom: 50px; text-align: center; color: #9d174d; }
        .team-grid {
            display: flex;
            justify-content: center;
            gap: 30px;
            flex-wrap: wrap;
            width: 100%;
            max-width: 1200px;
        }
        
        .member-card {
            flex: 1;
            min-width: 280px; /* Agar tidak terlalu gepeng di HP */
            max-width: 320px;
            padding: 30px;
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            background: rgba(255, 255, 255, 0.4);
            border: 1px solid rgba(255, 255, 255, 0.6);
            border-radius: 25px;
            transition: transform 0.3s;
            backdrop-filter: blur(12px);
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            margin-bottom: 20px; /* Jarak antar card jika wrap */
        }
        .member-card:hover { transform: translateY(-10px); background: rgba(255, 255, 255, 0.6); }
        
        .member-img {
            width: 120px; height: 120px;
            border-radius: 50%; overflow: hidden; margin-bottom: 20px;
            border: 3px solid #f472b6; 
            box-shadow: 0 0 20px rgba(244, 114, 182, 0.4);
        }
        .member-img img { width: 100%; height: 100%; object-fit: cover; }
        .member-name { font-size: 1.3rem; font-weight: bold; margin-bottom: 5px; color: #1e293b; }
        .member-prodi { color: #be185d; font-size: 0.85rem; margin-bottom: 5px; text-transform: uppercase; letter-spacing: 1px; }
        .member-nim { color: #475569; font-size: 0.85rem; }

        /* --- RESPONSIVE BREAKPOINTS (LANDING) --- */
        
        /* Tablet & Small Laptop */
        @media (max-width: 992px) {
            .about-container { flex-direction: column; text-align: center; }
            .about-text p { text-align: center; }
            .about-img { width: 80%; max-width: 400px; margin-bottom: 20px; }
        }

        /* Mobile */
        @media (max-width: 768px) {
            .logo-img { height: 70px; gap: 15px; } /* Logo lebih kecil di HP */
            
            .hero h1 { font-size: 2.2rem; }
            .hero h2 { font-size: 1.2rem; margin-bottom: 30px; }
            
            .glass-btn { width: 100%; padding: 12px; font-size: 1rem; } /* Tombol Full Width */
            
            .content-section { padding: 40px 15px; }
            
            .about-container { padding: 25px; gap: 20px; }
            .about-text h2 { font-size: 1.8rem; }
            .about-text p { font-size: 1rem; }
            
            .team-title { font-size: 2rem; margin-bottom: 30px; }
            .member-card { min-width: 100%; } /* Card Full Width di HP */
        }

        <?php endif; ?>

        /* --- 2. TAMPILAN LOGIN / REGISTRASI --- */
        <?php if ($view === 'login'): ?>
        
        .split-container {
            display: flex;
            min-height: 100vh; /* Gunakan min-height */
            width: 100vw;
            /* Overflow hidden dihapus agar bisa scroll di mobile */
        }
        
        .left-panel {
            flex: 1;
            background: linear-gradient(135deg, #e0f2fe 0%, #bae6fd 100%);
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 40px;
            color: #0f172a;
        }
        
        .left-panel h1 { font-size: 2.5rem; font-weight: 800; margin-bottom: 10px; text-align: center; color: #0284c7; }
        .left-panel h2 { font-size: 1.5rem; font-weight: 600; color: #334155; text-align: center; }
        .back-link { margin-top: 30px; color: #0284c7; text-decoration: none; font-size: 0.9rem; }
        
        .right-panel {
            flex: 1;
            background-color: #ffb3c6;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 40px;
        }
        
        .form-box {
            width: 100%;
            max-width: 450px;
            background: #1e293b;
            padding: 40px;
            border-radius: 16px;
            border: 1px solid #334155;
            box-shadow: 0 20px 50px rgba(0,0,0,0.2);
        }
        
        .form-title { color: white; font-size: 1.8rem; margin-bottom: 30px; border-bottom: 2px solid #f472b6; padding-bottom: 10px; display: inline-block; }
        
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; color: #cbd5e1; margin-bottom: 8px; font-size: 0.9rem; font-weight: 600; }
        .form-group input, .form-group select {
            width: 100%; padding: 12px; background: #0f172a; border: 1px solid #334155;
            border-radius: 8px; color: white; outline: none; font-size: 14px;
        }
        .form-group input:focus, .form-group select:focus { border-color: #f472b6; box-shadow: 0 0 8px rgba(244, 114, 182, 0.3); }
        
        .btn-submit {
            width: 100%; padding: 14px; background: linear-gradient(to right, #ec4899, #db2777);
            border: none; border-radius: 8px; color: white; font-weight: bold; font-size: 1rem;
            cursor: pointer; transition: 0.3s; margin-top: 10px;
            display: flex; align-items: center; justify-content: center; gap: 10px;
        }
        .btn-submit:hover { transform: translateY(-2px); box-shadow: 0 0 15px rgba(236, 72, 153, 0.4); }
        .error-msg { color: #fca5a5; background: rgba(239, 68, 68, 0.1); padding: 12px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; border: 1px solid rgba(239, 68, 68, 0.3); }
        .spinner { border: 3px solid rgba(255,255,255,0.3); border-top: 3px solid #ffffff; border-radius: 50%; width: 18px; height: 18px; animation: spin 1s linear infinite; display: none; }
        @keyframes spin { 0% { transform: rotate(0deg); } 100% { transform: rotate(360deg); } }

        /* --- RESPONSIVE BREAKPOINTS (LOGIN) --- */
        
        @media (max-width: 900px) {
            .split-container { flex-direction: column; }
            
            /* Panel Kiri (Atas) jadi lebih pendek di HP */
            .left-panel { 
                flex: none; 
                width: 100%; 
                padding: 30px 20px;
                /* Opsional: beri background pattern atau tinggi fix */
            }
            
            .left-panel .logo-img { height: 60px; }
            .left-panel h1 { font-size: 1.8rem; }
            .left-panel h2 { font-size: 1.1rem; }
            .back-link { margin-top: 15px; }

            /* Panel Kanan (Bawah/Form) */
            .right-panel { 
                flex: none; 
                width: 100%; 
                padding: 30px 20px;
                /* Sisa layar */
                flex-grow: 1; 
            }
            
            .form-box { padding: 25px; }
        }
        <?php endif; ?>
    </style>
</head>
<body>

    <?php if ($view === 'landing'): ?>
    
    <section class="hero">
        <div class="hero-content">
            <div class="logo-row">
                <img src="images/uns.png" alt="Logo UNS" class="logo-img" title="Universitas Sebelas Maret">
                <img src="images/logo-hmte.png" alt="Logo HMTE" class="logo-img" title="HMTE UNS">
                <img src="images/elsemar.png" alt="Logo Elsemar" class="logo-img" title="El-Semar">
            </div>
            
            <h1>Heart Beat Tracker</h1>
            <h2>Proyek Kreatif Elektro II - El-Semar #13</h2>
            <div class="btn-container">
                <a href="?view=login" class="glass-btn">Registrasi</a>
                <a href="#about" class="glass-btn">Tentang Kami</a>
            </div>
        </div>
    </section>

    <div class="content-section">
        <div id="about" class="about-container">
            <div class="about-img">
                <img src="images/alat-heartbeat.jpg" alt="Alat Heart Beat Tracker" onerror="this.src='https://via.placeholder.com/400x300?text=Alat+Heartbeat+Tracker'">
            </div>
            <div class="about-text">
                <h2>Tentang Proyek</h2>
                <p>Heart Beat Tracker adalah inovasi perangkat medis portabel yang dirancang untuk memantau detak jantung secara real-time dengan akurasi tinggi. Menggunakan teknologi ESP32, pulse sensor PPG, dan display OLED, alat ini dapat mendeteksi pola detak jantung dan aktivitas kesehatan pengguna. Data dikirimkan langsung ke dashboard web untuk analisis lebih lanjut dan monitoring kesehatan yang komprehensif.</p>
            </div>
        </div>

        <h2 class="team-title">Anggota Proyek Kreatif</h2>
        <div class="team-grid">
            <div class="member-card">
                <div class="member-img"><img src="images/suci.jpeg" alt="Anggota 1" onerror="this.src='https://via.placeholder.com/120'"></div>
                <div class="member-name">Ameilia Suci Trianita</div>
                <div class="member-prodi">Teknik Elektro</div>
                <div class="member-nim">I0723011</div>
            </div>
            <div class="member-card">
                <div class="member-img"><img src="images/rio.JPG" alt="Anggota 2" onerror="this.src='https://via.placeholder.com/120'"></div>
                <div class="member-name">Caessario Abu Farhan</div>
                <div class="member-prodi">Teknik Elektro</div>
                <div class="member-nim">I0723019</div>
            </div>
            <div class="member-card">
                <div class="member-img"><img src="images/geda.jpeg" alt="Anggota 3" onerror="this.src='https://via.placeholder.com/120'"></div>
                <div class="member-name">Ghayda Zahirah Defannastia</div>
                <div class="member-prodi">Teknik Elektro</div>
                <div class="member-nim">I0723035</div>
            </div>
        </div>
        
        <div style="margin-top: 80px; color: #475569; text-align: center;">&copy; <?php echo date('Y'); ?> Proyek Kreatif Elektro II</div>
    </div>

    <?php elseif ($view === 'login'): ?>
    
    <div class="split-container">
        <div class="left-panel">
            <div class="logo-row">
                <img src="images/uns.png" alt="Logo UNS" class="logo-img" title="Universitas Sebelas Maret">
                <img src="images/logo-hmte.png" alt="Logo HMTE" class="logo-img" title="HMTE UNS">
                <img src="images/elsemar.png" alt="Logo Elsemar" class="logo-img" title="El-Semar">
            </div>

            <h1>Heart Beat Tracker</h1>
            <h2>Mulai Monitoring Kesehatan Anda</h2>
            <a href="?view=landing" class="back-link">← Kembali ke Beranda</a>
        </div>

        <div class="right-panel">
            <div class="form-box">
                <h3 class="form-title">Registrasi Data</h3>
                <?php if ($error): ?>
                    <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>
                <form id="loginForm" method="POST" action="">
                    <div class="form-group">
                        <label for="nama">Nama Lengkap</label>
                        <input type="text" id="nama" name="nama" placeholder="Masukkan nama Anda" required>
                    </div>
                    <div class="form-group">
                        <label for="gender">Jenis Kelamin</label>
                        <select id="gender" name="gender" required>
                            <option value="">Pilih jenis kelamin</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="umur">Umur</label>
                        <input type="number" id="umur" name="umur" placeholder="Contoh: 21" min="1" max="120" required>
                    </div>
                    <div class="form-group">
                        <label for="pekerjaan">Pekerjaan</label>
                        <input type="text" id="pekerjaan" name="pekerjaan" placeholder="Mahasiswa / Dosen / Umum" required>
                    </div>
                    <button type="submit" class="btn-submit" id="submitBtn">
                        <span class="btn-text">MULAI MONITORING</span>
                        <div class="spinner"></div>
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('submitBtn');
            const btnText = btn.querySelector('.btn-text');
            const spinner = btn.querySelector('.spinner');
            btnText.textContent = 'Memproses...';
            spinner.style.display = 'block';
            btn.style.opacity = '0.7';
            btn.style.pointerEvents = 'none';
        });
    </script>
    <?php endif; ?>

</body>
</html>