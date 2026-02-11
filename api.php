<?php
// FILE: api.php
include 'koneksi.php';
header('Content-Type: application/json');
date_default_timezone_set('Asia/Jakarta');

$response = array();
$delay_detik = 120; // Delay WA untuk status Bahaya/Siaga (2 menit)

// 1. TERIMA DATA DARI ESP32
if (isset($_GET['tinggi']) && isset($_GET['status'])) {
    $lokasi = "Situdam";
    $tinggi = $_GET['tinggi'];
    $status = $_GET['status'];
    $waktu  = date("Y-m-d H:i:s");

    // A. Simpan ke Database
    $sql = "INSERT INTO monitoring (lokasi, ketinggian, status, waktu) VALUES ('$lokasi', '$tinggi', '$status', '$waktu')";
    if(mysqli_query($conn, $sql)) {
        $response['db'] = "success";
    } else {
        $response['db'] = "error";
    }

    // B. Logika WA Cerdas (Anti-Spam)
    $fileLog = 'wa_history.json';
    if(file_exists($fileLog)) {
        $history = json_decode(file_get_contents($fileLog), true);
    } else {
        $history = ['last_status' => 'UNKNOWN', 'last_sent_time' => 0];
    }

    $kirimWA = false;
    $now = time();

    // Cek Perubahan Status
    if($status != $history['last_status']) {
        $kirimWA = true; // Status berubah -> Kirim
    } else {
        // Status SAMA
        if($status == "AMAN") {
            $kirimWA = false; // Aman & sama -> Jangan kirim
        } else {
            // Bahaya/Siaga & sama -> Cek Delay
            if(($now - $history['last_sent_time']) >= $delay_detik) {
                $kirimWA = true;
            }
        }
    }

    if($kirimWA) {
        // URL N8N ANDA
        $webhookUrl = "https://demobanjirr.app.n8n.cloud/webhook/banjir1"; 
        
        $dataKirim = array(
            "lokasi" => $lokasi,
            "ketinggian" => (int)$tinggi,
            "status" => $status,
            "waktu" => $waktu,
            "pesan" => ($status=="AMAN") ? "Air Surut." : "Waspada Banjir!"
        );

        $ch = curl_init($webhookUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dataKirim));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_exec($ch);
        curl_close($ch);

        $history['last_status'] = $status;
        $history['last_sent_time'] = $now;
        file_put_contents($fileLog, json_encode($history));
        $response['wa'] = "sent";
    } else {
        $history['last_status'] = $status; // Update status saja
        file_put_contents($fileLog, json_encode($history));
        $response['wa'] = "skipped";
    }
}

// 2. KIRIM CONFIG KE ESP32
$q = mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1");
$set = mysqli_fetch_assoc($q);
$response['config'] = array(
    'batas_bahaya' => $set ? (int)$set['batas_bahaya'] : 100,
    'batas_siaga'  => $set ? (int)$set['batas_siaga'] : 200
);

echo json_encode($response);
?>