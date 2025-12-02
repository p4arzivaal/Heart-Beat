-- =========================================
-- Heart Beat Tracker - Database Schema
-- =========================================
-- Script untuk membuat database dan semua tabel

CREATE DATABASE IF NOT EXISTS heartbeat_db CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE heartbeat_db;

-- =========================================
-- Table 1: sensor_data (Data Real-time dari ESP32)
-- =========================================
CREATE TABLE IF NOT EXISTS sensor_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    bpm INT NOT NULL,
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_timestamp (timestamp),
    INDEX idx_bpm (bpm)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- Table 2: users (Data Pengguna)
-- =========================================
CREATE TABLE IF NOT EXISTS users (
    id INT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(100) NOT NULL UNIQUE,
    gender ENUM('Laki-laki', 'Perempuan') NOT NULL,
    umur INT NOT NULL,
    pekerjaan VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    INDEX idx_nama (nama)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- Table 3: medical_reports (Laporan Medis)
-- =========================================
CREATE TABLE IF NOT EXISTS medical_reports (
    id INT PRIMARY KEY AUTO_INCREMENT,
    user_id INT NOT NULL,
    avg_bpm FLOAT,
    min_bpm INT,
    max_bpm INT,
    predicted_activity VARCHAR(50),
    report_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX idx_user_id (user_id),
    INDEX idx_report_date (report_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- Table 4: report_bpm_data (Data BPM per Report)
-- =========================================
CREATE TABLE IF NOT EXISTS report_bpm_data (
    id INT PRIMARY KEY AUTO_INCREMENT,
    report_id INT NOT NULL,
    bpm INT NOT NULL,
    timestamp TIMESTAMP,
    FOREIGN KEY (report_id) REFERENCES medical_reports(id) ON DELETE CASCADE,
    INDEX idx_report_id (report_id),
    INDEX idx_timestamp (timestamp)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- Table 5: daily_summary (Ringkasan Harian)
-- =========================================
CREATE TABLE IF NOT EXISTS daily_summary (
    id INT PRIMARY KEY AUTO_INCREMENT,
    summary_date DATE NOT NULL UNIQUE,
    total_readings INT DEFAULT 0,
    avg_bpm FLOAT,
    min_bpm INT,
    max_bpm INT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_summary_date (summary_date)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- =========================================
-- Seeding Sample Data (Optional)
-- =========================================
-- INSERT INTO users (nama, gender, umur, pekerjaan) VALUES 
-- ('John Doe', 'Laki-laki', 28, 'Software Engineer'),
-- ('Jane Smith', 'Perempuan', 32, 'Doctor');
