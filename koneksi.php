<?php
// FILE: koneksi.php

// 1. SET ZONA WAKTU KE WIB (JAKARTA)
date_default_timezone_set('Asia/Jakarta');

// 2. KONFIGURASI DATABASE
$host = "127.0.0.1"; // Gunakan IP agar lebih cepat daripada 'localhost'
$user = "root";
$pass = "";
$db   = "db_banjir";

$conn = mysqli_connect($host, $user, $pass, $db);

if (!$conn) {
    die("Koneksi Error: " . mysqli_connect_error());
}
?>