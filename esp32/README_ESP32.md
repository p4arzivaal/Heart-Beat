# ESP32 Heart Rate Monitor - Setup Guide

## Hardware Required
- ESP32 Development Board
- Pulse Sensor (Sparkfun PulseSensor or similar)
- OLED Display (SSD1306, 128x64)
- Breadboard & Jumper wires

## Pin Connection

### Pulse Sensor
- VCC → 5V (atau 3.3V)
- GND → GND
- Signal → GPIO 34 (Analog Input)

### OLED Display
- VCC → 3.3V
- GND → GND
- SCL → GPIO 22 (I2C Clock)
- SDA → GPIO 21 (I2C Data)

## Software Setup

### 1. Install Arduino IDE
- Download dari: https://www.arduino.cc/en/software

### 2. Install ESP32 Board Package
1. Buka Arduino IDE
2. Klik **File → Preferences**
3. Di bagian "Additional Boards Manager URLs", tambahkan:
   \`\`\`
   https://dl.espressif.com/dl/package_esp32_index.json
   \`\`\`
4. Klik **Tools → Board → Boards Manager**
5. Cari "ESP32" dan install (pilih versi terbaru)

### 3. Install Libraries
Klik **Sketch → Include Library → Manage Libraries**

Cari dan install:
- Adafruit GFX Library
- Adafruit SSD1306
- (HTTPClient dan WiFi sudah built-in)

### 4. Upload Sketch

1. Buka file `heartbeat.ino` di Arduino IDE
2. Edit konfigurasi WiFi:
   \`\`\`cpp
   const char* ssid = "YOUR_WIFI_SSID";           // Ganti nama WiFi Anda
   const char* password = "YOUR_WIFI_PASSWORD";   // Ganti password WiFi Anda
   const char* serverURL = "http://192.168.1.100/heartbeat/api/save_data.php"; // Ganti IP komputer
   \`\`\`

3. Klik **Tools → Board** dan pilih: `ESP32 Dev Module`
4. Klik **Tools → Port** dan pilih port ESP32 (COM3, COM4, dst)
5. Klik **Upload** (Sketch → Upload atau Ctrl+U)

## Mencari IP Komputer

### Windows
1. Buka Command Prompt
2. Ketik: `ipconfig`
3. Cari baris "IPv4 Address" (contoh: 192.168.1.100)

### Linux/Mac
1. Buka Terminal
2. Ketik: `ifconfig` atau `ip addr show`
3. Cari IP yang dimulai dengan 192.168 atau 10.x.x.x

## Testing

1. Pastikan XAMPP sudah running (Apache + MySQL)
2. Upload sketch ke ESP32
3. Buka Serial Monitor (Tools → Serial Monitor)
4. Lihat log koneksi WiFi dan pengiriman data
5. Buka dashboard: `http://localhost/heartbeat/`
6. Login dan lihat data BPM real-time di Real-time Monitor

## Troubleshooting

### WiFi tidak connect
- Pastikan SSID dan password benar
- Pastikan ESP32 support 2.4GHz WiFi (bukan 5GHz)
- Cek jarak dari router WiFi

### Data tidak masuk ke dashboard
- Pastikan IP komputer benar di `serverURL`
- Cek firewall - pastikan port 80 tidak diblok
- Lihat log XAMPP di Apache Access Log

### Sensor tidak mendeteksi
- Pastikan pulse sensor di jari dengan baik
- Cek pin connection
- Buka Serial Monitor dan lihat nilai Signal

## Fitur

✅ Real-time BPM display di OLED
✅ WiFi connectivity status
✅ Automatic data sending ke dashboard
✅ Beat detection dengan debouncing
✅ BPM smoothing untuk stability
✅ Error handling & reconnection
