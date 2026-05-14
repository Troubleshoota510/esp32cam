/*
  ESP32-CAM + ultrasonic automatic photo capture

  Board:
  - AI Thinker ESP32-CAM

  Ultrasonic wiring:
  - TRIG -> GPIO 13
  - ECHO -> GPIO 14 through a voltage divider or level shifter
  - VCC  -> 5V
  - GND  -> GND

  Important:
  HC-SR04 ECHO is usually 5V. ESP32 GPIO is 3.3V only.
  Use a voltage divider on ECHO before connecting it to GPIO 14.
*/

#include "esp_camera.h"
#include <WiFi.h>
#include <WiFiClient.h>
#include <WebServer.h>

const char* WIFI_SSID = "STARLINK V3";
const char* WIFI_PASSWORD = "Kivuhills@2025";

// Change this if your PC/XAMPP IPv4 address changes.
const char* API_HOST = "192.168.1.82";
const uint16_t API_PORT = 80;
const char* API_PATH = "/anotherone/save_data.php";

const uint8_t TRIG_PIN = 13;
const uint8_t ECHO_PIN = 14;
const uint8_t FLASH_LED_PIN = 4;

const float CAPTURE_DISTANCE_CM = 30.0;
const unsigned long SENSOR_INTERVAL_MS = 700;
const unsigned long CAPTURE_COOLDOWN_MS = 10000;
const unsigned long PULSE_TIMEOUT_US = 30000;
const unsigned long WIFI_CONNECT_TIMEOUT_MS = 20000;

unsigned long lastSensorRead = 0;
unsigned long lastCaptureTime = 0;
float lastDistanceCm = -1.0;

WebServer server(80);

// AI Thinker ESP32-CAM pin map.
#define PWDN_GPIO_NUM     32
#define RESET_GPIO_NUM    -1
#define XCLK_GPIO_NUM      0
#define SIOD_GPIO_NUM     26
#define SIOC_GPIO_NUM     27
#define Y9_GPIO_NUM       35
#define Y8_GPIO_NUM       34
#define Y7_GPIO_NUM       39
#define Y6_GPIO_NUM       36
#define Y5_GPIO_NUM       21
#define Y4_GPIO_NUM       19
#define Y3_GPIO_NUM       18
#define Y2_GPIO_NUM        5
#define VSYNC_GPIO_NUM    25
#define HREF_GPIO_NUM     23
#define PCLK_GPIO_NUM     22

bool connectToWiFi() {
  if (WiFi.status() == WL_CONNECTED) {
    return true;
  }

  Serial.print("Connecting to Wi-Fi: ");
  Serial.println(WIFI_SSID);

  WiFi.mode(WIFI_STA);
  WiFi.begin(WIFI_SSID, WIFI_PASSWORD);

  unsigned long startedAt = millis();
  while (WiFi.status() != WL_CONNECTED && millis() - startedAt < WIFI_CONNECT_TIMEOUT_MS) {
    delay(500);
    Serial.print(".");
  }

  Serial.println();

  if (WiFi.status() != WL_CONNECTED) {
    Serial.println("Wi-Fi connection failed. Check SSID, password, and 2.4 GHz Wi-Fi.");
    return false;
  }

  Serial.print("Connected. ESP32-CAM IP address: ");
  Serial.println(WiFi.localIP());
  return true;
}

bool setupCamera() {
  camera_config_t config;
  config.ledc_channel = LEDC_CHANNEL_0;
  config.ledc_timer = LEDC_TIMER_0;
  config.pin_d0 = Y2_GPIO_NUM;
  config.pin_d1 = Y3_GPIO_NUM;
  config.pin_d2 = Y4_GPIO_NUM;
  config.pin_d3 = Y5_GPIO_NUM;
  config.pin_d4 = Y6_GPIO_NUM;
  config.pin_d5 = Y7_GPIO_NUM;
  config.pin_d6 = Y8_GPIO_NUM;
  config.pin_d7 = Y9_GPIO_NUM;
  config.pin_xclk = XCLK_GPIO_NUM;
  config.pin_pclk = PCLK_GPIO_NUM;
  config.pin_vsync = VSYNC_GPIO_NUM;
  config.pin_href = HREF_GPIO_NUM;
  config.pin_sccb_sda = SIOD_GPIO_NUM;
  config.pin_sccb_scl = SIOC_GPIO_NUM;
  config.pin_pwdn = PWDN_GPIO_NUM;
  config.pin_reset = RESET_GPIO_NUM;
  config.xclk_freq_hz = 20000000;
  config.pixel_format = PIXFORMAT_JPEG;
  config.grab_mode = CAMERA_GRAB_LATEST;

  if (psramFound()) {
    config.frame_size = FRAMESIZE_SVGA;
    config.jpeg_quality = 10;
    config.fb_count = 2;
    config.fb_location = CAMERA_FB_IN_PSRAM;
  } else {
    config.frame_size = FRAMESIZE_VGA;
    config.jpeg_quality = 12;
    config.fb_count = 1;
    config.fb_location = CAMERA_FB_IN_DRAM;
  }

  esp_err_t error = esp_camera_init(&config);
  if (error != ESP_OK) {
    Serial.printf("Camera init failed with error 0x%x\n", error);
    return false;
  }

  sensor_t* sensor = esp_camera_sensor_get();
  if (sensor) {
    sensor->set_framesize(sensor, psramFound() ? FRAMESIZE_SVGA : FRAMESIZE_VGA);
  }

  return true;
}

float readDistanceCm() {
  digitalWrite(TRIG_PIN, LOW);
  delayMicroseconds(2);
  digitalWrite(TRIG_PIN, HIGH);
  delayMicroseconds(10);
  digitalWrite(TRIG_PIN, LOW);

  unsigned long duration = pulseIn(ECHO_PIN, HIGH, PULSE_TIMEOUT_US);
  if (duration == 0) {
    return -1.0;
  }

  return (duration * 0.0343) / 2.0;
}

bool sendPhotoToApi(float distanceCm, camera_fb_t* frame) {
  if (!connectToWiFi()) {
    return false;
  }

  WiFiClient client;
  if (!client.connect(API_HOST, API_PORT)) {
    Serial.println("Could not connect to API server.");
    return false;
  }

  const String boundary = "----ESP32CAMBoundary";
  const String distanceText = String(distanceCm, 2);
  const String actionText = "photo_taken";

  String bodyStart;
  bodyStart += "--" + boundary + "\r\n";
  bodyStart += "Content-Disposition: form-data; name=\"distance\"\r\n\r\n";
  bodyStart += distanceText + "\r\n";
  bodyStart += "--" + boundary + "\r\n";
  bodyStart += "Content-Disposition: form-data; name=\"action\"\r\n\r\n";
  bodyStart += actionText + "\r\n";
  bodyStart += "--" + boundary + "\r\n";
  bodyStart += "Content-Disposition: form-data; name=\"photo\"; filename=\"capture.jpg\"\r\n";
  bodyStart += "Content-Type: image/jpeg\r\n\r\n";

  String bodyEnd = "\r\n--" + boundary + "--\r\n";
  uint32_t contentLength = bodyStart.length() + frame->len + bodyEnd.length();

  client.print("POST ");
  client.print(API_PATH);
  client.println(" HTTP/1.1");
  client.print("Host: ");
  client.println(API_HOST);
  client.println("Connection: close");
  client.print("Content-Type: multipart/form-data; boundary=");
  client.println(boundary);
  client.print("Content-Length: ");
  client.println(contentLength);
  client.println();
  client.print(bodyStart);

  const size_t chunkSize = 1024;
  for (size_t offset = 0; offset < frame->len; offset += chunkSize) {
    size_t bytesToWrite = min(chunkSize, frame->len - offset);
    client.write(frame->buf + offset, bytesToWrite);
  }

  client.print(bodyEnd);

  unsigned long timeoutAt = millis() + 8000;
  while (client.connected() && !client.available() && millis() < timeoutAt) {
    delay(10);
  }

  String statusLine = client.readStringUntil('\n');
  statusLine.trim();
  Serial.print("API response: ");
  Serial.println(statusLine);

  client.stop();
  return statusLine.indexOf("200") > 0 || statusLine.indexOf("201") > 0;
}

bool captureAndUpload(float distanceCm, const char* reason) {
  Serial.print("Capturing photo. Reason: ");
  Serial.println(reason);

  digitalWrite(FLASH_LED_PIN, HIGH);
  delay(120);
  camera_fb_t* frame = esp_camera_fb_get();
  digitalWrite(FLASH_LED_PIN, LOW);

  if (!frame) {
    Serial.println("Camera capture failed.");
    return false;
  }

  Serial.printf("Captured %u bytes at %.2f cm\n", frame->len, distanceCm);

  bool uploaded = sendPhotoToApi(distanceCm, frame);
  if (uploaded) {
    Serial.println("Photo and distance saved successfully.");
  } else {
    Serial.println("Upload failed.");
  }

  esp_camera_fb_return(frame);
  return uploaded;
}

void handleRoot() {
  String html =
    "<!doctype html><html><head>"
    "<meta name='viewport' content='width=device-width,initial-scale=1'>"
    "<title>ESP32-CAM Control</title>"
    "<style>"
    "body{font-family:Arial,sans-serif;margin:24px;background:#f5f7fb;color:#172126}"
    "main{max-width:760px;margin:auto}"
    ".bar{display:flex;gap:10px;flex-wrap:wrap;margin:18px 0}"
    "button{min-height:42px;padding:0 16px;border:0;border-radius:6px;background:#0f8b8d;color:white;font-weight:700;cursor:pointer}"
    "button.secondary{background:#60717a}"
    "img{display:block;width:100%;max-width:640px;margin-top:18px;border:1px solid #d6e1e5;border-radius:6px;background:#111820}"
    "#status{font-weight:700;color:#096c6e}"
    "</style></head><body><main>"
    "<h1>ESP32-CAM Control</h1>"
    "<p>Automatic ultrasonic capture is still running.</p>"
    "<p>Last distance: <span id='distance'>--</span> cm</p>"
    "<p id='status'>Ready</p>"
    "<div class='bar'>"
    "<button onclick='previewPhoto()'>Preview Photo</button>"
    "<button class='secondary' onclick='savePhoto()'>Capture + Save</button>"
    "</div>"
    "<img id='photo' alt='ESP32-CAM preview'>"
    "<script>"
    "async function refreshStatus(){const r=await fetch('/status',{cache:'no-store'});const j=await r.json();document.getElementById('distance').textContent=j.distance_cm;}"
    "function previewPhoto(){document.getElementById('status').textContent='Preview captured';document.getElementById('photo').src='/photo?t='+Date.now();}"
    "async function savePhoto(){document.getElementById('status').textContent='Saving...';const r=await fetch('/manual-capture',{cache:'no-store'});const t=await r.text();document.getElementById('status').textContent=t;document.getElementById('photo').src='/photo?t='+Date.now();refreshStatus();}"
    "refreshStatus();setInterval(refreshStatus,2000);"
    "</script></main></body></html>";

  server.send(200, "text/html", html);
}

void handleStatus() {
  String distance = lastDistanceCm >= 0 ? String(lastDistanceCm, 2) : "--";
  String json = "{\"distance_cm\":\"" + distance + "\",\"ip\":\"" + WiFi.localIP().toString() + "\"}";
  server.send(200, "application/json", json);
}

void handlePhoto() {
  digitalWrite(FLASH_LED_PIN, HIGH);
  delay(120);
  camera_fb_t* frame = esp_camera_fb_get();
  digitalWrite(FLASH_LED_PIN, LOW);

  if (!frame) {
    server.send(500, "text/plain", "Camera capture failed.");
    return;
  }

  server.sendHeader("Content-Disposition", "inline; filename=preview.jpg");
  server.setContentLength(frame->len);
  server.send(200, "image/jpeg", "");
  server.client().write(frame->buf, frame->len);
  esp_camera_fb_return(frame);
}

void handleManualCapture() {
  float distanceCm = lastDistanceCm >= 0 ? lastDistanceCm : readDistanceCm();
  if (distanceCm < 0) {
    distanceCm = 0.0;
  }

  if (captureAndUpload(distanceCm, "manual_webpage")) {
    server.send(200, "text/plain", "Saved photo at " + String(distanceCm, 2) + " cm");
  } else {
    server.send(500, "text/plain", "Capture failed or upload failed");
  }
}

void startWebServer() {
  server.on("/", HTTP_GET, handleRoot);
  server.on("/status", HTTP_GET, handleStatus);
  server.on("/photo", HTTP_GET, handlePhoto);
  server.on("/manual-capture", HTTP_GET, handleManualCapture);
  server.begin();
  Serial.println("Manual capture webpage started.");
  Serial.print("Open: http://");
  Serial.println(WiFi.localIP());
}

void setup() {
  Serial.begin(115200);
  Serial.setDebugOutput(false);
  delay(300);

  pinMode(TRIG_PIN, OUTPUT);
  pinMode(ECHO_PIN, INPUT);
  pinMode(FLASH_LED_PIN, OUTPUT);
  digitalWrite(TRIG_PIN, LOW);
  digitalWrite(FLASH_LED_PIN, LOW);

  if (!setupCamera()) {
    Serial.println("Restarting in 5 seconds...");
    delay(5000);
    ESP.restart();
  }

  if (connectToWiFi()) {
    startWebServer();
  }

  Serial.println("Automatic capture started.");
  Serial.print("Capture threshold: ");
  Serial.print(CAPTURE_DISTANCE_CM, 2);
  Serial.println(" cm");
}

void loop() {
  if (WiFi.status() == WL_CONNECTED) {
    server.handleClient();
  } else {
    connectToWiFi();
    if (WiFi.status() == WL_CONNECTED) {
      startWebServer();
    }
  }

  unsigned long now = millis();
  if (now - lastSensorRead < SENSOR_INTERVAL_MS) {
    return;
  }

  lastSensorRead = now;

  float distanceCm = readDistanceCm();
  if (distanceCm < 0) {
    Serial.println("No ultrasonic echo received.");
    return;
  }

  lastDistanceCm = distanceCm;

  Serial.print("Distance: ");
  Serial.print(distanceCm, 2);
  Serial.println(" cm");

  bool objectIsClose = distanceCm <= CAPTURE_DISTANCE_CM;
  bool cooldownFinished = now - lastCaptureTime >= CAPTURE_COOLDOWN_MS;

  if (objectIsClose && cooldownFinished) {
    lastCaptureTime = now;
    captureAndUpload(distanceCm, "automatic_ultrasonic");
  }
}
