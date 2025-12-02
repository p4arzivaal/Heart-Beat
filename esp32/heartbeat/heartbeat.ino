#include <WiFi.h>
#include <HTTPClient.h>
#include <WiFiClientSecure.h> // [WAJIB] Untuk HTTPS Ngrok
#include <Wire.h>
#include <Adafruit_GFX.h>
#include <Adafruit_SSD1306.h>

// ==========================================
// KONFIGURASI
// ==========================================

// 1. Konfigurasi Layar OLED
#define SCREEN_WIDTH 128
#define SCREEN_HEIGHT 64
#define OLED_ADDR 0x3C 
Adafruit_SSD1306 display(SCREEN_WIDTH, SCREEN_HEIGHT, &Wire, -1);

// 2. Konfigurasi WiFi (Sesuai kode Anda)
const char* ssid = "rioo";
const char* password = "12345678";

// 3. Konfigurasi Server (PASTIKAN INI LINK NGROK ANDA)
const char* serverUrl = "https://fervidly-uninfatuated-alberto.ngrok-free.dev/code2311/api/save_data.php";

// 4. Pin Pulse Sensor
const int PulseSensorPin = 36; 

// ==========================================
// SETUP
// ==========================================
void setup() {
  Serial.begin(115200);

  // Inisialisasi OLED
  if(!display.begin(SSD1306_SWITCHCAPVCC, OLED_ADDR)) { 
    Serial.println(F("OLED Gagal"));
    for(;;);
  }
  
  display.clearDisplay();
  display.setTextColor(WHITE);
  display.setTextSize(1);
  display.setCursor(0,0);
  display.println("System Booting...");
  display.setCursor(0,15);
  display.println("Mode: ONLINE (Ngrok)");
  display.display();
  delay(1000);

  // Koneksi WiFi
  WiFi.begin(ssid, password);
  Serial.print("Menghubungkan ke WiFi");
  
  int bar = 0;
  while(WiFi.status() != WL_CONNECTED) {
    delay(500);
    Serial.print(".");
    
    display.clearDisplay();
    display.setCursor(0, 0);
    display.println("Connecting WiFi...");
    display.setCursor(0, 15);
    display.println(ssid);
    display.drawRect(0, 30, 100, 10, WHITE);
    display.fillRect(0, 30, bar, 10, WHITE);
    bar += 5;
    if(bar > 100) bar = 0;
    display.display();
  }
  
  Serial.println("\nWiFi Connected!");
  Serial.println(WiFi.localIP());

  display.clearDisplay();
  display.setCursor(0,0);
  display.println("WiFi Connected!");
  display.setCursor(0,15);
  display.println("Server: Ngrok");
  display.display();
  delay(2000);
}

// ==========================================
// LOOP (MODIFIKASI KHUSUS NGROK)
// ==========================================
void loop() {
  int myBPM = random(60, 110); // Simulasi Sensor
  bool isMonitoringActive = false;
  String serverMessage = "";

  if(WiFi.status() == WL_CONNECTED){
    
    // 1. Gunakan Client Secure untuk HTTPS
    WiFiClientSecure client;
    client.setInsecure(); // PENTING: Bypass sertifikat SSL
    
    HTTPClient http;
    http.setTimeout(5000); // Waktu tunggu agak lama sedikit
    
    // 2. Mulai Koneksi
    if (http.begin(client, serverUrl)) { 
      
      http.addHeader("Content-Type", "application/json");
      
      // [BARU] HEADER SAKTI UNTUK TEMBUS NGROK WARNING
      // Header ini memberitahu Ngrok: "Saya bukan browser biasa, izinkan lewat!"
      http.addHeader("ngrok-skip-browser-warning", "true");
      // ---------------------------------------------------

      String jsonPayload = "{\"bpm\":" + String(myBPM) + ", \"user_id\":1}";
      
      Serial.print("Kirim ke Ngrok: ");
      Serial.println(jsonPayload);
      
      int httpResponseCode = http.POST(jsonPayload);
      
      if(httpResponseCode == 200 || httpResponseCode == 201){
        String response = http.getString();
        Serial.println("Response: " + response);
        
        // Cek apakah monitoring aktif
        if(response.indexOf("\"monitor_active\":true") > 0) {
          isMonitoringActive = true;
        }
        serverMessage = "Sent: OK";
      }
      else {
        Serial.print("Error Code: ");
        Serial.println(httpResponseCode);
        serverMessage = "Err: " + String(httpResponseCode);
      }
      http.end();
      
    } else {
      Serial.println("Gagal konek ke server Ngrok");
      serverMessage = "Conn Fail";
    }
  }
  else {
    Serial.println("WiFi Terputus!");
    serverMessage = "WiFi Lost";
    WiFi.reconnect();
  }

  // Tampilan OLED (Sama seperti sebelumnya)
  display.clearDisplay();
  
  if (isMonitoringActive) {
    // Mode Live
    display.setTextColor(WHITE);
    display.setTextSize(1);
    display.setCursor(0, 0);
    display.print("LIVE (PUBLIC)"); 
    display.drawLine(0, 10, 128, 10, WHITE);
    
    display.setTextSize(4); 
    display.setCursor(10, 20);
    if(myBPM < 100) display.setCursor(30, 20);
    display.print(myBPM);
    
    display.setTextSize(1);
    display.setCursor(90, 45);
    display.print("BPM");
    
    display.setCursor(0, 56);
    display.print(serverMessage);
    display.fillCircle(120, 5, 3, WHITE); 
  } 
  else {
    // Mode Standby
    display.drawRect(0, 0, 128, 64, WHITE);
    display.setTextSize(2);
    display.setCursor(28, 15);
    display.print("PKE II");
    display.setTextSize(1);
    display.setCursor(35, 35);
    display.print("El-Semar");
    display.setCursor(15, 50);
    display.print("System Ready");
  }
  
  display.display();
  delay(2000); 
}