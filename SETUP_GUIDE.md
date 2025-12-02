# Heart Beat Tracker Dashboard - Panduan Setup Lengkap

## 📋 Daftar Isi
1. [Persyaratan Sistem](#persyaratan-sistem)
2. [Struktur Folder](#struktur-folder)
3. [Setup Database](#setup-database)
4. [Setup File Konfigurasi](#setup-file-konfigurasi)
5. [Menjalankan di Localhost](#menjalankan-di-localhost)
6. [Integrasi dengan ESP32](#integrasi-dengan-esp32)
7. [Testing & Troubleshooting](#testing--troubleshooting)

---

## Persyaratan Sistem

- **PHP** >= 7.4
- **MySQL / MariaDB** 5.7+
- **Web Server** (Apache, Nginx, atau PHP Built-in)
- **Browser** Modern (Chrome, Firefox, Safari, Edge)
- **ESP32** (untuk hardware integration)

---

## Struktur Folder

\`\`\`
heartbeat/
├── api/
│   ├── save_data.php              # POST - Terima BPM dari ESP32
│   ├── get_data.php               # GET - Ambil data dari database
│   ├── get-realtime-data.php      # GET - Data simulasi real-time
│   └── save_report.php            # POST - Simpan medical report
├── pages/
│   ├── home.php                   # Dashboard utama
│   ├── realtime-monitor.php       # Monitoring real-time
│   ├── weekly-data.php            # Data mingguan
│   └── medical-report.php         # Laporan medis
├── includes/
│   ├── sidebar.php                # Navigation sidebar
│   └── header.php                 # Header dengan user info
├── css/
│   └── style.css                  # Dark theme styling
├── js/
│   └── main.js                    # AJAX polling & charts
├── esp32/
│   └── heartbeat.ino              # Kode ESP32
├── config.php                     # Database configuration
├── index.php                      # Login page
├── dashboard.php                  # Dashboard container
├── report.php                     # Report container
├── logout.php                     # Logout handler
└── README.md                      # Dokumentasi
\`\`\`

---

## Setup Database

### Step 1: Buat Database

Gunakan MySQL Client atau phpMyAdmin:

\`\`\`sql
CREATE DATABASE heartbeat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE heartbeat_db;
\`\`\`

### Step 2: Buat Tabel-tabel

\`\`\`sql
-- Tabel sensor data (real-time dari ESP32)
CREATE TABLE sensor_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bpm INT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel user data
CREATE TABLE users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL UNIQUE,
    gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    umur INT NOT NULL,
    pekerjaan VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel medical reports
CREATE TABLE medical_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    avg_bpm FLOAT,
    predicted_activity VARCHAR(50),
    report_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel BPM data per report
CREATE TABLE report_bpm_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    bpm INT NOT NULL,
    timestamp TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES medical_reports(id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
\`\`\`

---

## Setup File Konfigurasi

### Edit config.php

Buka file `config.php` dan sesuaikan dengan database Anda:

\`\`\`php
define('DB_HOST', 'localhost');    // Host database (biasanya localhost)
define('DB_USER', 'root');         // Username MySQL
define('DB_PASS', '');             // Password MySQL (kosong jika tidak ada)
define('DB_NAME', 'heartbeat_db'); // Nama database
\`\`\`

**Contoh jika ada password:**
\`\`\`php
define('DB_PASS', 'your_password_here');
\`\`\`

---

## Menjalankan di Localhost

### Option 1: XAMPP (Windows) - Recommended

1. **Download & Install XAMPP**
   - Download dari https://www.apachefriends.org/
   - Install di drive C: (default)

2. **Copy Folder Project**
   \`\`\`
   C:\xampp\htdocs\heartbeat\
   \`\`\`
   (Paste semua file project di folder ini)

3. **Start Apache & MySQL**
   - Buka XAMPP Control Panel
   - Klik "Start" button di samping Apache
   - Klik "Start" button di samping MySQL

4. **Akses Dashboard**
   - Buka browser
   - Ketik: `http://localhost/heartbeat/`
   - Halaman login akan muncul

5. **Login**
   - Isi form dengan data Anda (Nama, Gender, Umur, Pekerjaan)
   - Klik "Mulai Monitoring"

---

### Option 2: WAMP (Windows)

1. **Copy Folder Project**
   \`\`\`
   C:\wamp64\www\heartbeat\
   \`\`\`

2. **Start WAMP Services**
   - Klik ikon WAMP di system tray
   - Pilih "Start All Services"

3. **Akses Dashboard**
   - http://localhost/heartbeat/

---

### Option 3: PHP Built-in Server

1. **Buka Terminal / Command Prompt**

2. **Navigate ke folder project**
   \`\`\`bash
   cd C:\xampp\htdocs\heartbeat
   \`\`\`
   atau
   \`\`\`bash
   cd /path/to/heartbeat
   \`\`\`

3. **Start server**
   \`\`\`bash
   php -S localhost:8000
   \`\`\`

4. **Akses Browser**
   - http://localhost:8000/

---

### Option 4: Linux / Mac (Apache)

1. **Copy folder ke Apache root**
   \`\`\`bash
   sudo cp -r heartbeat /var/www/html/
   sudo chown -R www-data:www-data /var/www/html/heartbeat
   sudo chmod -R 755 /var/www/html/heartbeat
   \`\`\`

2. **Akses**
   - http://localhost/heartbeat/

---

## Integrasi dengan ESP32

### Step 1: Update ESP32 Code

Edit file `esp32/heartbeat.ino`:

\`\`\`cpp
const char* ssid = "YOUR_WIFI_SSID";           // SSID WiFi Anda
const char* password = "YOUR_WIFI_PASSWORD";   // Password WiFi
const char* serverUrl = "http://192.168.1.X/heartbeat/api/save_data.php";
// Ganti 192.168.1.X dengan IP lokal komputer Anda
\`\`\`

### Step 2: Cari IP Komputer Anda

**Windows:**
\`\`\`bash
ipconfig
# Cari "IPv4 Address" (contoh: 192.168.1.100)
\`\`\`

**Linux/Mac:**
\`\`\`bash
ifconfig
# atau
ip addr show
\`\`\`

### Step 3: Update URL dengan IP Anda

\`\`\`cpp
const char* serverUrl = "http://192.168.1.100/heartbeat/api/save_data.php";
// Ganti 192.168.1.100 dengan IP Anda
\`\`\`

### Step 4: Upload ke ESP32

- Buka Arduino IDE
- Select Board: "ESP32 Dev Module"
- Select Port: COM port ESP32 Anda
- Klik Upload

---

## Testing & Troubleshooting

### Test API dengan curl

**Test save_data.php:**
\`\`\`bash
curl -X POST http://localhost/heartbeat/api/save_data.php \
  -H "Content-Type: application/json" \
  -d '{"bpm": 75}'
\`\`\`

**Expected Response:**
\`\`\`json
{
  "status": "success",
  "message": "Data saved successfully",
  "bpm": 75,
  "timestamp": "2024-01-15 10:30:45"
}
\`\`\`

**Test get_data.php:**
\`\`\`bash
curl http://localhost/heartbeat/api/get_data.php
\`\`\`

---

### Troubleshooting

#### ❌ Error: "Connection refused"
**Solusi:**
- Pastikan MySQL sudah running
- Cek port 3306 tidak diblokir firewall
- Verifikasi konfigurasi di config.php

#### ❌ Error: "Table doesn't exist"
**Solusi:**
- Pastikan database sudah dibuat
- Jalankan SQL queries untuk membuat tabel
- Cek nama database di config.php

#### ❌ Dashboard tidak update data
**Solusi:**
- Buka Browser Console (F12)
- Cek apakah ada JavaScript error
- Verifikasi API endpoint di js/main.js

#### ❌ ESP32 tidak terkoneksi
**Solusi:**
- Cek WiFi credentials di sketch ESP32
- Verifikasi IP address benar
- Test dengan ping: `ping 192.168.1.X`
- Cek firewall mengizinkan port 80

#### ❌ Database connection failed
**Solusi:**
- Pastikan MySQL running
- Verifikasi username & password di config.php
- Cek database privileges

---

## Features Overview

✅ **Real-time Monitoring**
- Live BPM display dengan refresh 2 detik
- ECG graph visualization
- Activity prediction otomatis

✅ **Data Management**
- Session-based user data
- Historical data storage
- Weekly statistics

✅ **Reports**
- Medical report generation
- Heart health assessment
- Data export ready

✅ **Security**
- Session management
- Input validation
- CORS headers

---

## Support

Jika ada pertanyaan, cek:
1. File config.php sudah update dengan benar
2. Database sudah dibuat dan tabel tersedia
3. Apache & MySQL sudah berjalan
4. Folder permissions sudah correct

Happy monitoring! ❤️
