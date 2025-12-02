# Heart Beat Tracker - Wiring Diagram & Connection Guide

## Overview

Dokumentasi ini menjelaskan koneksi hardware antara ESP32, Pulse Sensor, dan OLED Display.

---

## 1. PULSE SENSOR Connection

### Kabel Pulse Sensor (3 kabel):
- **Merah (VCC)** → ESP32 3.3V
- **Hitam (GND)** → ESP32 GND
- **Kuning (Signal)** → ESP32 GPIO 34 (ADC1_CH6)

### Fungsi Pin:
| Pin | Nama | Tipe | Deskripsi |
|-----|------|------|-----------|
| Red | VCC | Power | Supply 3.3V |
| Black | GND | Ground | Ground |
| Yellow | Out | Analog | Pulse signal (0-4095 ADC) |

### Notes:
- Sensor ini membaca aliran darah di jari dengan cahaya inframerah
- Signal output adalah analog, range 0-4095 (12-bit ADC)
- Threshold untuk beat detection: ~2000

---

## 2. OLED SSD1306 Connection (I2C)

### Kabel OLED:
- **GND (Hitam)** → ESP32 GND
- **VCC (Merah)** → ESP32 3.3V
- **SCL (Kuning)** → ESP32 GPIO 22 (I2C Clock)
- **SDA (Hijau)** → ESP32 GPIO 21 (I2C Data)

### I2C Address: 0x3C (default)

### Fungsi Pin:
| Pin | Nama | Fungsi | I2C Role |
|-----|------|--------|----------|
| GND | Ground | Power return | - |
| VCC | Power 3.3V | Supply power | - |
| SCL | Serial Clock | I2C timing | Clock |
| SDA | Serial Data | I2C data | Data |

---

## 3. Complete Wiring Table

| ESP32 Pin | GPIO | Koneksi | Komponen | Kabel |
|-----------|------|---------|----------|-------|
| 3.3V | Power | ├─ Pulse Sensor VCC | Pulse Sensor | Merah |
| | | └─ OLED VCC | OLED | Merah |
| GND | Ground | ├─ Pulse Sensor GND | Pulse Sensor | Hitam |
| | | └─ OLED GND | OLED | Hitam |
| D34 | GPIO34 | └─ Pulse Sensor Out | Pulse Sensor | Kuning |
| D21 | GPIO21 | └─ OLED SDA | OLED | Hijau |
| D22 | GPIO22 | └─ OLED SCL | OLED | Kuning |

---

## 4. Breadboard Layout

\`\`\`
┌─────────────────────────────────────────────┐
│  BREADBOARD LAYOUT (TOP VIEW)               │
├─────────────────────────────────────────────┤
│                                             │
│  Power Rail (+3.3V):                        │
│  ├─ Pulse Sensor VCC                        │
│  └─ OLED VCC                                │
│                                             │
│  Ground Rail (GND):                         │
│  ├─ Pulse Sensor GND                        │
│  └─ OLED GND                                │
│                                             │
│  Signal Lines:                              │
│  ├─ Pulse Sensor Out → GPIO34               │
│  ├─ OLED SDA → GPIO21                       │
│  └─ OLED SCL → GPIO22                       │
│                                             │
└─────────────────────────────────────────────┘
\`\`\`

---

## 5. ESP32 Pinout Reference

\`\`\`
ESP32 DevKit Pinout:
┌─────────────────────────────────────────────┐
│  EN  GND  D23  D22  TX   RX   D21  3V3      │  ← Top
│  D32 D33  D25  D26  D27  D14  D12  D4       │
│  D35 D34  D39  D36  D4   D2   D15  D13  GND │  ← Bottom
│  GND 3V3  D1   D3   D21  D22  D23  D5   GND │
└─────────────────────────────────────────────┘

Key Pins Used:
- GPIO34 (D34) : Pulse Sensor Analog Input
- GPIO21 (D21) : OLED SDA (I2C Data)
- GPIO22 (D22) : OLED SCL (I2C Clock)
- 3.3V         : Power for Pulse Sensor + OLED
- GND          : Common Ground
\`\`\`

---

## 6. Cable Requirements

### Recommended Gauges:
- **Power cables (3.3V)**: 22 AWG or thicker
- **Ground cables**: 22 AWG or thicker
- **Signal cables**: 24 AWG (I2C, Analog)

### Cable Lengths:
- Pulse Sensor: 5-10 cm (minimal, sensor dilekatkan di jari)
- OLED: 10-20 cm (dilekatkan di casing)
- Power/Ground: 5-10 cm each

---

## 7. Common Mistakes & How to Avoid

❌ **Kesalahan** | ✅ **Solusi**
---|---
Menghubung Pulse VCC ke 5V | Gunakan 3.3V saja! ESP32 GPIO tidak toleran 5V
SCL dan SDA tertukar | SCL ke D22, SDA ke D21
Tidak ada common ground | Pastikan semua GND terhubung ke ESP32 GND
Kabel terlalu panjang | Gunakan kabel pendek untuk signal quality
Pulse sensor tidak terbaca | Cek threshold di code, mungkin perlu adjustment

---

## 8. Testing Connection

### Step 1: Visual Check
- [ ] Semua kabel terhubung dengan kuat
- [ ] Tidak ada kabel yang terjepit atau terlipat
- [ ] Warna kabel sesuai (merah=3.3V, hitam=GND)

### Step 2: Multimeter Test
\`\`\`
1. Set multimeter ke DC Voltage
2. Test 3.3V: Probe merah ke 3.3V pin, probe hitam ke GND → harus 3.3V
3. Test Pulse sensor: Ketika jari dekat, voltase harus berubah 0-3.3V
\`\`\`

### Step 3: Serial Monitor Check
\`\`\`
Upload sketch dan buka Serial Monitor:
- Lihat WiFi connection status
- Lihat nilai Signal dari Pulse Sensor
- Lihat OLED menampilkan data
\`\`\`

---

## 9. Troubleshooting by Symptom

### OLED tidak menyala
- Cek koneksi SDA/SCL
- Cek address OLED (0x3C atau 0x3D)
- Cek power supply (3.3V)

### Pulse Sensor tidak mendeteksi
- Cek GPIO34 terhubung
- Cek threshold value (2000)
- Dekatkan jari dengan tekanan
- Lihat nilai Signal di Serial Monitor

### I2C tidak ditemukan
- Cek SCL/SDA pin correct
- Lihat pull-up resistor (sudah ada di modul OLED)
- Scan I2C address dengan i2c scanner sketch

---

## 10. Quick Reference Card

\`\`\`
QUICK WIRING CHECKLIST:

Pulse Sensor:
  ☐ Red (VCC) → 3.3V
  ☐ Black (GND) → GND
  ☐ Yellow (Out) → GPIO34

OLED Display:
  ☐ Red (VCC) → 3.3V
  ☐ Black (GND) → GND
  ☐ Yellow (SCL) → GPIO22
  ☐ Green (SDA) → GPIO21

Power:
  ☐ All grounds connected together
  ☐ All 3.3V connected together
  ☐ No 5V connected directly to ESP32
\`\`\`

---

**Selamat wiring! Jika ada pertanyaan, lihat section Troubleshooting.**
