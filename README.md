# Heart Beat Tracker Dashboard - Setup Guide

Panduan lengkap untuk menjalankan Heart Beat Tracker Dashboard di localhost.

## Persyaratan Sistem

- PHP >= 7.4
- MySQL / MariaDB
- Web Server (Apache, Nginx, atau PHP Built-in Server)
- Browser modern (Chrome, Firefox, Safari, Edge)

## Struktur Folder

\`\`\`
heartbeat/
├── api/                    # API endpoints untuk ESP32 & dashboard
│   ├── save_data.php      # Terima data BPM dari ESP32
│   ├── get_data.php       # Ambil data real-time
│   └── save_report.php    # Simpan medical report
├── pages/                  # Halaman dashboard
│   ├── home.php           # Dashboard utama
│   ├── realtime-monitor.php
│   ├── weekly-data.php
│   └── medical-report.php
├── includes/              # Komponen template
│   ├── sidebar.php
│   └── header.php
├── css/                   # Styling
│   └── style.css
├── js/                    # JavaScript (AJAX polling)
│   └── main.js
├── esp32/                 # Kode ESP32
│   └── heartbeat.ino
├── config.php            # Konfigurasi database
├── index.php             # Login page
├── dashboard.php         # Main dashboard container
├── report.php            # Medical report container
├── logout.php            # Logout handler
└── README.md             # Panduan setup
\`\`\`

## Setup Database

### 1. Buat Database
\`\`\`sql
CREATE DATABASE heartbeat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE heartbeat_db;
\`\`\`

### 2. Buat Tabel-tabel

\`\`\`sql
-- Tabel untuk menyimpan data sensor real-time
CREATE TABLE sensor_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bpm INT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk menyimpan data user
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL UNIQUE,
    gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    umur INT NOT NULL,
    pekerjaan VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk menyimpan medical report metadata
CREATE TABLE medical_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    avg_bpm FLOAT,
    predicted_activity VARCHAR(50),
    report_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel untuk menyimpan data BPM per report
CREATE TABLE report_bpm_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    bpm INT NOT NULL,
    timestamp TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES medical_reports(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
\`\`\`

## Setup File

### 1. Update config.php
Edit file `config.php` dan sesuaikan konfigurasi database:

\`\`\`php
define('DB_HOST', 'localhost');   // Host database
define('DB_USER', 'root');        // Username database
define('DB_PASS', '');            // Password database
define('DB_NAME', 'heartbeat_db'); // Nama database
\`\`\`

### 2. Copy Folder ke Web Root

**Windows (XAMPP):**
\`\`\`
C:\xampp\htdocs\heartbeat\
\`\`\`

**Windows (WAMP):**
\`\`\`
C:\wamp64\www\heartbeat\
\`\`\`

**Linux/Mac:**
\`\`\`
/var/www/html/heartbeat/
\`\`\`

## Cara Menjalankan di Localhost

### Option 1: Menggunakan XAMPP/WAMP (Recommended)

1. **Start Apache & MySQL**
   - Buka XAMPP Control Panel
   - Klik "Start" pada Apache dan MySQL

2. **Akses Dashboard**
   - Buka browser
   - Ketik: `http://localhost/heartbeat/`
   - Akan muncul halaman login

3. **Login**
   - Isi form dengan data user
   - Klik "Mulai Monitoring"
   - Akan masuk ke dashboard

### Option 2: Menggunakan PHP Built-in Server

1. **Buka Terminal/Command Prompt**

2. **Masuk ke folder project**
   \`\`\`bash
   cd C:\xampp\htdocs\heartbeat
   \`\`\`
   atau
   \`\`\`bash
   cd /path/to/heartbeat
   \`\`\`

3. **Start PHP Server**
   \`\`\`bash
   php -S localhost:8000
   \`\`\`

4. **Akses Browser**
   - Buka browser
   - Ketik: `http://localhost:8000/`

## Integrasi dengan ESP32

### 1. Setup ESP32 Code

Edit file `esp32/heartbeat.ino` dan sesuaikan:

\`\`\`cpp
const char* ssid = "YOUR_WIFI_SSID";
const char* password = "YOUR_WIFI_PASSWORD";
const char* serverUrl = "http://192.168.x.x:80/heartbeat/api/save_data.php";
// Ganti IP dengan IP lokal komputer Anda
\`\`\`

### 2. Get IP Address Komputer Anda

**Windows:**
\`\`\`bash
ipconfig
# Cari IPv4 Address (misal: 192.168.1.100)
\`\`\`

**Linux/Mac:**
\`\`\`bash
ifconfig
# atau
ip addr show
\`\`\`

### 3. Upload Code ke ESP32

- Gunakan Arduino IDE
- Select Board: "ESP32 Dev Module"
- Select Port: COM port ESP32
- Klik "Upload"

## Testing

### 1. Test API Manually

**Test save_data.php:**
\`\`\`bash
curl -X POST http://localhost/heartbeat/api/save_data.php \
  -H "Content-Type: application/json" \
  -d '{"bpm": 75}'
\`\`\`

**Test get_data.php:**
\`\`\`bash
curl http://localhost/heartbeat/api/get_data.php
\`\`\`

### 2. Test Dashboard

1. Login dengan data user
2. Buka halaman "Real-time Monitor"
3. Harus muncul live BPM data (jika ESP32 mengirim)
4. Grafik akan update setiap 2 detik

## Troubleshooting

### Error: "Connection refused"
- Pastikan MySQL sudah running
- Cek konfigurasi di `config.php`

### Error: "Table doesn't exist"
- Pastikan SQL queries sudah dijalankan
- Cek database sudah dibuat

### Dashboard tidak update
- Buka browser console (F12)
- Cek apakah ada JavaScript error
- Pastikan file `js/main.js` ter-load

### ESP32 tidak bisa connect
- Cek WIFI credentials
- Pastikan IP address benar
- Test connection dengan ping

## Features

- ✅ Real-time BPM monitoring
- ✅ Live ECG graph visualization
- ✅ Moving averages calculation
- ✅ Activity prediction
- ✅ Weekly statistics
- ✅ Medical report generation
- ✅ Responsive dark theme design
- ✅ Session management

## Support

Jika ada masalah, cek:
1. PHP version (minimal 7.4)
2. MySQL connection
3. Folder permissions
4. CORS settings di API files

Happy monitoring! ❤️
