<?php
session_start();
include 'koneksi.php';

// Cek Login
if(!isset($_SESSION['status'])) {
    header("location:login.php");
    exit;
}

$msg = "";
$msg_type = "";

// 1. PROSES UPDATE PENGATURAN (Threshold & Running Text)
if(isset($_POST['update_settings'])){
    $b = $_POST['bahaya'];
    $s = $_POST['siaga'];
    $p = mysqli_real_escape_string($conn, $_POST['pengumuman']); 
    
    $update = mysqli_query($conn, "UPDATE pengaturan SET batas_bahaya='$b', batas_siaga='$s', pengumuman='$p' WHERE id=1");
    
    if($update) {
        $msg = "Pengaturan sistem & pengumuman berhasil disimpan.";
        $msg_type = "success";
    } else {
        $msg = "Gagal menyimpan pengaturan.";
        $msg_type = "danger";
    }
}

// 2. PROSES INPUT MANUAL + KIRIM WA (Fix Baru)
if(isset($_POST['input_manual'])){
    $tinggi = $_POST['manual_tinggi'];
    $status = $_POST['manual_status'];
    $lokasi = "Situdam (Manual Admin)"; // Penanda bahwa ini inputan admin
    $waktu  = date("Y-m-d H:i:s");
    
    // A. Simpan ke Database
    $insert = mysqli_query($conn, "INSERT INTO monitoring (lokasi, ketinggian, status, waktu) VALUES ('$lokasi', '$tinggi', '$status', '$waktu')");
    
    if($insert) {
        // B. KIRIM KE WHATSAPP (Via n8n) - KODE BARU DISINI
        $webhookUrl = "https://demobanjirr.app.n8n.cloud/webhook/banjir1"; // URL N8N ANDA

        $dataKirim = array(
            "lokasi" => $lokasi,
            "ketinggian" => (int)$tinggi,
            "status" => $status,
            "waktu" => $waktu,
            "pesan" => "⚠️ PERINGATAN MANUAL ADMIN: Status diubah menjadi " . $status
        );

        $ch = curl_init($webhookUrl);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($dataKirim));
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Content-Type: application/json'));
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        
        $hasilWA = curl_exec($ch);
        curl_close($ch);

        $msg = "Data Manual tersimpan & Notifikasi WA dikirim!";
        $msg_type = "success";
    } else {
        $msg = "Gagal input manual.";
        $msg_type = "danger";
    }
}

// Ambil Data Pengaturan Saat Ini
$set = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM pengaturan LIMIT 1"));
?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <title>Admin Control Center - SiBanjir</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700&display=swap" rel="stylesheet">
    
    <style>
        /* === SYSTEM TEMA (KONSISTEN DENGAN INDEX) === */
        :root {
            /* DARK MODE (DEFAULT) */
            --bg-image: url('bg-malam.jpg'); 
            --bg-overlay: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.7));
            --bg-base: #0f172a;
            
            --glass-bg: rgba(30, 41, 59, 0.75);
            --glass-border: 1px solid rgba(255, 255, 255, 0.1);
            --text-main: #f1f5f9;
            --text-sec: #94a3b8;
            
            /* Form Elements Dark */
            --input-bg: #1e293b;
            --input-border: #334155;
            --input-text: #ffffff;
            --navbar-bg: rgba(15, 23, 42, 0.9);
            --toggle-btn: rgba(255,255,255,0.1);
            --toggle-icon: #fbbf24;
        }

        [data-theme="light"] {
            /* LIGHT MODE */
            --bg-image: url('bg-siang.jpg');
            --bg-overlay: linear-gradient(rgba(241, 245, 249, 0.4), rgba(248, 250, 252, 0.7));
            --bg-base: #f8fafc;
            
            --glass-bg: rgba(255, 255, 255, 0.85);
            --glass-border: 1px solid rgba(0, 0, 0, 0.1);
            --text-main: #1e293b;
            --text-sec: #64748b;
            
            /* Form Elements Light */
            --input-bg: #ffffff;
            --input-border: #cbd5e1;
            --input-text: #0f172a;
            --navbar-bg: rgba(255, 255, 255, 0.8);
            --toggle-btn: rgba(0,0,0,0.05);
            --toggle-icon: #3b82f6;
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            background-image: var(--bg-overlay), var(--bg-image);
            background-size: cover; background-position: center; background-attachment: fixed;
            color: var(--text-main); min-height: 100vh; transition: all 0.5s ease;
        }
        
        .navbar-admin {
            background: var(--navbar-bg); backdrop-filter: blur(15px);
            border-bottom: var(--glass-border); padding: 15px 0; transition: all 0.5s ease;
        }

        .settings-card {
            background: var(--glass-bg); backdrop-filter: blur(20px);
            border: var(--glass-border); border-radius: 20px; padding: 30px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3); transition: all 0.5s ease;
            margin-bottom: 30px;
        }

        /* Form Styling */
        .input-group-text { background: var(--input-bg); border-color: var(--input-border); color: var(--text-sec); }
        .form-control, .form-select {
            background: var(--input-bg); border-color: var(--input-border); color: var(--input-text); padding: 12px;
        }
        .form-control:focus, .form-select:focus {
            background: var(--input-bg); color: var(--input-text); border-color: #3b82f6; 
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }
        
        .btn-save {
            background: linear-gradient(135deg, #3b82f6, #2563eb); border: none; padding: 12px;
            font-weight: 600; border-radius: 10px; width: 100%; transition: all 0.3s; color: white;
        }
        .btn-save:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4); }

        .btn-manual {
            background: linear-gradient(135deg, #10b981, #059669); border: none; padding: 12px;
            font-weight: 600; border-radius: 10px; width: 100%; transition: all 0.3s; color: white;
        }
        .btn-manual:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -5px rgba(16, 185, 129, 0.4); }

        .section-title { border-left: 4px solid #3b82f6; padding-left: 15px; margin-bottom: 25px; }
        .section-title-manual { border-left: 4px solid #10b981; padding-left: 15px; margin-bottom: 25px; }

        .btn-toggle {
            background: var(--toggle-btn); border: var(--glass-border); color: var(--toggle-icon); 
            width: 38px; height: 38px; border-radius: 50%; display: flex; align-items: center; justify-content: center; 
            cursor: pointer; transition: all 0.3s;
        }
        .btn-toggle:hover { transform: rotate(15deg); }
    </style>
</head>
<body>

<nav class="navbar navbar-admin navbar-expand fixed-top">
    <div class="container">
        <span class="navbar-brand fw-bold d-flex align-items-center" style="color: var(--text-main);">
            <i class="fas fa-cogs text-primary me-2"></i>Control Center
        </span>
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle" onclick="toggleTheme()" title="Ubah Tema"><i class="fas fa-moon" id="themeIcon"></i></button>
            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold"><i class="fas fa-sign-out-alt me-1"></i> Logout</a>
        </div>
    </div>
</nav>

<div style="height: 100px;"></div> 

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            
            <?php if(!empty($msg)) echo "
            <div class='alert alert-$msg_type border-0 shadow-sm d-flex align-items-center mb-4'>
                <i class='fas fa-info-circle me-2 fs-4'></i> <strong>Info:</strong> &nbsp; $msg
            </div>"; ?>

            <div class="settings-card">
                <div class="section-title">
                    <h4 class="fw-bold mb-1" style="color: var(--text-main);">📡 Kalibrasi & Pengumuman</h4>
                    <small style="color: var(--text-sec);">Atur batas sensor dan teks berjalan.</small>
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold text-danger mb-2 small">BATAS BAHAYA (cm)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-radiation-alt text-danger"></i></span>
                                <input type="number" name="bahaya" class="form-control" value="<?php echo $set['batas_bahaya']; ?>" required>
                            </div>
                        </div>
                        <div class="col-md-6 mb-4">
                            <label class="fw-bold text-warning mb-2 small">BATAS SIAGA (cm)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-exclamation-triangle text-warning"></i></span>
                                <input type="number" name="siaga" class="form-control" value="<?php echo $set['batas_siaga']; ?>" required>
                            </div>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label class="fw-bold text-info mb-2 small">TEKS RUNNING TEXT</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-bullhorn text-info"></i></span>
                            <textarea name="pengumuman" class="form-control" rows="2" placeholder="Masukkan pengumuman..."><?php echo $set['pengumuman']; ?></textarea>
                        </div>
                    </div>

                    <button type="submit" name="update_settings" class="btn btn-save shadow">
                        <i class="fas fa-save me-2"></i>SIMPAN PENGATURAN
                    </button>
                </form>
            </div>

            <div class="settings-card" style="border-top: 4px solid #10b981;">
                <div class="section-title-manual">
                    <h4 class="fw-bold mb-1" style="color: var(--text-main);">📝 Input Data Manual</h4>
                    <small style="color: var(--text-sec);">Masukkan data manual, Notifikasi WA akan otomatis terkirim.</small>
                </div>

                <form method="POST">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold mb-2" style="color: var(--text-sec);">KETINGGIAN AIR (cm)</label>
                            <input type="number" name="manual_tinggi" class="form-control" placeholder="0" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="small fw-bold mb-2" style="color: var(--text-sec);">STATUS SAAT INI</label>
                            <select name="manual_status" class="form-select">
                                <option value="AMAN">🟢 AMAN</option>
                                <option value="SIAGA">🟡 SIAGA</option>
                                <option value="BAHAYA">🔴 BAHAYA</option>
                            </select>
                        </div>
                    </div>
                    <button type="submit" name="input_manual" class="btn btn-manual shadow">
                        <i class="fas fa-plus-circle me-2"></i>TAMBAH DATA & KIRIM WA
                    </button>
                </form>
            </div>

            <div class="text-center mt-4">
                <a href="index.php" class="text-decoration-none small fw-bold" style="color: var(--text-sec);">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard Utama
                </a>
            </div>

        </div>
    </div>
</div>

<script>
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    const icon = document.getElementById('themeIcon');
    icon.className = savedTheme === 'dark' ? 'fas fa-moon' : 'fas fa-sun';

    function toggleTheme() {
        const current = document.documentElement.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        document.documentElement.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        icon.className = next === 'dark' ? 'fas fa-moon' : 'fas fa-sun';
    }
</script>

</body>
</html>