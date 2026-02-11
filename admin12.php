<?php
session_start();
include 'koneksi.php';
if(!isset($_SESSION['status'])) header("location:login.php");

// Proses Update Database
if(isset($_POST['update'])){
    $b = $_POST['bahaya'];
    $s = $_POST['siaga'];
    mysqli_query($conn, "UPDATE pengaturan SET batas_bahaya='$b', batas_siaga='$s' WHERE id=1");
    $msg = "Pengaturan batas sensor berhasil diperbarui.";
}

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
        /* === SYSTEM TEMA (SAMA DENGAN INDEX) === */
        :root {
            /* DARK MODE (DEFAULT) */
            --bg-image: url('bg-malam.jpg'); /* Gambar Offline */
            
            /* Overlay dibuat lebih bening (40%) agar gambar terlihat jelas */
            --bg-overlay: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.7));
            
            --bg-base: #0f172a;
            --glass-bg: rgba(30, 41, 59, 0.7);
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
            --bg-image: url('bg-siang.jpg'); /* Gambar Offline */
            
            /* Overlay terang 40% */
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
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            color: var(--text-main);
            min-height: 100vh;
            transition: all 0.5s ease;
        }
        
        /* Navbar Admin */
        .navbar-admin {
            background: var(--navbar-bg);
            backdrop-filter: blur(15px);
            border-bottom: var(--glass-border);
            padding: 15px 0;
            transition: all 0.5s ease;
        }

        /* Container Settings */
        .settings-card {
            background: var(--glass-bg);
            backdrop-filter: blur(20px);
            border: var(--glass-border);
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.3);
            transition: all 0.5s ease;
        }

        /* Form Styling yang Dinamis */
        .input-group-text {
            background: var(--input-bg); 
            border-color: var(--input-border); 
            color: var(--text-sec);
        }
        .form-control {
            background: var(--input-bg); 
            border-color: var(--input-border); 
            color: var(--input-text); 
            padding: 12px;
        }
        .form-control:focus {
            background: var(--input-bg); 
            color: var(--input-text);
            border-color: #3b82f6; 
            box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2);
        }
        
        /* Tombol Simpan */
        .btn-save {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border: none; padding: 12px; font-weight: 600; border-radius: 10px;
            width: 100%; transition: all 0.3s; color: white;
        }
        .btn-save:hover {
            transform: translateY(-2px); box-shadow: 0 10px 20px -5px rgba(59, 130, 246, 0.4);
        }

        .section-title {
            border-left: 4px solid #3b82f6; padding-left: 15px; margin-bottom: 25px;
        }

        /* Tombol Toggle Theme */
        .btn-toggle {
            background: var(--toggle-btn); 
            border: var(--glass-border);
            color: var(--toggle-icon); 
            width: 38px; height: 38px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; 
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
            <button class="btn-toggle" onclick="toggleTheme()" title="Ubah Tema">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>

            <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill px-4 fw-bold">
                <i class="fas fa-sign-out-alt me-1"></i> Logout
            </a>
        </div>
    </div>
</nav>

<div style="height: 100px;"></div> 

<div class="container pb-5">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            
            <?php if(isset($msg)) echo "
            <div class='alert alert-success border-0 shadow-sm d-flex align-items-center mb-4' style='background: rgba(34, 197, 94, 0.2); color: #166534;'>
                <i class='fas fa-check-circle me-2 fs-4'></i> <strong>Berhasil!</strong> &nbsp; $msg
            </div>"; ?>

            <div class="settings-card">
                <div class="section-title">
                    <h4 class="fw-bold mb-1" style="color: var(--text-main);">Kalibrasi Sensor</h4>
                    <small style="color: var(--text-sec);">Atur batas ketinggian air untuk memicu alarm.</small>
                </div>

                <form method="POST">
                    
                    <div class="mb-4">
                        <label class="fw-bold text-danger mb-2">BATAS BAHAYA (cm)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-radiation-alt text-danger"></i></span>
                            <input type="number" name="bahaya" class="form-control" value="<?php echo $set['batas_bahaya']; ?>" placeholder="Contoh: 100">
                            <span class="input-group-text">cm</span>
                        </div>
                        <div class="form-text small mt-2" style="color: var(--text-sec);"><i class="fas fa-info-circle me-1"></i>Jika air <= nilai ini, Sirine berbunyi.</div>
                    </div>

                    <div class="mb-5">
                        <label class="fw-bold text-warning mb-2">BATAS SIAGA (cm)</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="fas fa-exclamation-triangle text-warning"></i></span>
                            <input type="number" name="siaga" class="form-control" value="<?php echo $set['batas_siaga']; ?>" placeholder="Contoh: 200">
                            <span class="input-group-text">cm</span>
                        </div>
                        <div class="form-text small mt-2" style="color: var(--text-sec);"><i class="fas fa-info-circle me-1"></i>Jika air <= nilai ini, Lampu Kuning nyala.</div>
                    </div>

                    <button type="submit" name="update" class="btn btn-save shadow">
                        <i class="fas fa-save me-2"></i>SIMPAN PERUBAHAN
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