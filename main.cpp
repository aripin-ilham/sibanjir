#include <WiFi.h>
#include <HTTPClient.h>
#include <ArduinoJson.h>
#include <Wire.h> 
#include <LiquidCrystal_I2C.h>

// --- 1. KONFIGURASI WIFI & SERVER ---
const char* ssid = "NAMA_WIFI";
const char* password = "PASS_WIFI";
String serverIP = "192.168.1.10"; // IP Laptop Anda

// --- 2. PIN SENSOR GANDA ---
#define TRIG1 5   
#define ECHO1 18
#define TRIG2 33   
#define ECHO2 32

// --- 3. PIN OUTPUT ---
#define LED_MERAH 25
#define LED_KUNING 26
#define LED_HIJAU 27
#define BUZZER 13

// Setup LCD (Alamat I2C biasanya 0x27)
LiquidCrystal_I2C lcd(0x27, 16, 2);

// Variabel Global
int dist1, dist2, batas_bahaya = 100, batas_siaga = 200;

void setup() {
  Serial.begin(115200);
  
  // Inisialisasi LCD
  lcd.init();
  lcd.backlight();
  lcd.setCursor(0,0);
  lcd.print("SiBanjir Booting");
  
  pinMode(TRIG1, OUTPUT); pinMode(ECHO1, INPUT);
  pinMode(TRIG2, OUTPUT); pinMode(ECHO2, INPUT);
  pinMode(LED_MERAH, OUTPUT); pinMode(LED_KUNING, OUTPUT);
  pinMode(LED_HIJAU, OUTPUT); pinMode(BUZZER, OUTPUT);

  WiFi.begin(ssid, password);
  while (WiFi.status() != WL_CONNECTED) { 
    delay(500); 
    Serial.print("."); 
  }
  lcd.clear();
  lcd.print("WiFi Connected!");
  delay(2000);
}

void loop() {
  // 1. Baca kedua sensor
  dist1 = bacaSensor(TRIG1, ECHO1);
  delay(50); 
  dist2 = bacaSensor(TRIG2, ECHO2);

  // 2. Hitung Selisih
  int selisih = abs(dist1 - dist2);
  
  lcd.clear();
  
  // 3. LOGIKA VALIDASI KETAT (Toleransi 3cm)
  if (selisih <= 3 && dist1 > 0 && dist2 > 0) {
    int final_dist = (dist1 + dist2) / 2;
    String status_air = "";

    if (final_dist <= batas_bahaya) {
      status_air = "BAHAYA";
      alertBahaya();
    } else if (final_dist <= batas_siaga) {
      status_air = "SIAGA";
      alertSiaga();
    } else {
      status_air = "AMAN";
      alertAman();
    }

    // Tampilan LCD
    lcd.setCursor(0,0);
    lcd.print("Tinggi: "); lcd.print(final_dist); lcd.print(" cm");
    lcd.setCursor(0,1);
    lcd.print("Status: "); lcd.print(status_air);

    // Kirim ke Server PHP
    kirimKeServer(final_dist, status_air);

  } else {
    // JIKA DATA TIDAK VALID
    Serial.println("⚠️ DATA TIDAK VALID!");
    lcd.setCursor(0,0);
    lcd.print("SENSOR ERROR!");
    lcd.setCursor(0,1);
    lcd.print("S1:"); lcd.print(dist1); lcd.print(" S2:"); lcd.print(dist2);
    digitalWrite(BUZZER, LOW); 
  }

  delay(2000); 
}

int bacaSensor(int trig, int echo) {
  digitalWrite(trig, LOW); delayMicroseconds(2);
  digitalWrite(trig, HIGH); delayMicroseconds(10);
  digitalWrite(trig, LOW);
  long dur = pulseIn(echo, HIGH, 30000);
  if(dur == 0) return 0;
  return dur * 0.034 / 2;
}

void kirimKeServer(int tinggi, String st) {
  if (WiFi.status() == WL_CONNECTED) {
    HTTPClient http;
    String url = "http://" + serverIP + "/banjir/api.php?tinggi=" + String(tinggi) + "&status=" + st;
    http.begin(url);
    int httpCode = http.GET();
    if (httpCode > 0) {
      String payload = http.getString();
      DynamicJsonDocument doc(512);
      deserializeJson(doc, payload);
      // Sinkronisasi otomatis dengan settingan Admin di Web
      if(doc["config"]["batas_bahaya"]) batas_bahaya = doc["config"]["batas_bahaya"];
      if(doc["config"]["batas_siaga"]) batas_siaga = doc["config"]["batas_siaga"];
    }
    http.end();
  }
}

void alertBahaya() { 
  digitalWrite(LED_MERAH, HIGH); digitalWrite(LED_KUNING, LOW); digitalWrite(LED_HIJAU, LOW); 
  digitalWrite(BUZZER, HIGH); delay(100); digitalWrite(BUZZER, LOW); 
}
void alertSiaga() { 
  digitalWrite(LED_MERAH, LOW); digitalWrite(LED_KUNING, HIGH); digitalWrite(LED_HIJAU, LOW); 
  digitalWrite(BUZZER, LOW); 
}
void alertAman() { 
  digitalWrite(LED_MERAH, LOW); digitalWrite(LED_KUNING, LOW); digitalWrite(LED_HIJAU, HIGH); 
  digitalWrite(BUZZER, LOW); 
}