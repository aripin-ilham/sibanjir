<?php include 'koneksi.php'; ?>
<!DOCTYPE html>
<html lang="id" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SiBanjir - Monitoring Realtime</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&display=swap" rel="stylesheet">

    <meta http-equiv="refresh" content="5">

    <style>
        /* === KONFIGURASI TEMA === */
        :root {
            /* TEMA GELAP (DEFAULT) */
            --bg-image: url('bg-malam.jpg'); 
            --bg-overlay: linear-gradient(rgba(15, 23, 42, 0.85), rgba(15, 23, 42, 0.95));
            --bg-base: #0f172a; 
            
            --text-main: #f8fafc; /* Putih Terang */
            --text-sec: #94a3b8;  /* Abu-abu Muda */
            --card-bg: rgba(30, 41, 59, 0.7);
            --card-border: 1px solid rgba(255, 255, 255, 0.1);
            --navbar-bg: rgba(15, 23, 42, 0.85);
            
            --liquid-border: 4px solid rgba(255,255,255,0.1);
            --toggle-bg: rgba(255,255,255,0.1);
            --toggle-icon: #fbbf24; /* Kuning */
            
            /* Warna Tabel Dark Mode */
            --table-text: #f8fafc;
            --table-border: rgba(255, 255, 255, 0.1);
        }

        [data-theme="light"] {
            /* TEMA TERANG */
            --bg-image: url('bg-siang.jpg');
            --bg-overlay: linear-gradient(rgba(241, 245, 249, 0.6), rgba(248, 250, 252, 0.8));
            --bg-base: #f8fafc;

            --text-main: #1e293b; /* Biru Gelap (Hampir Hitam) */
            --text-sec: #475569;  /* Abu-abu Tua */
            --card-bg: rgba(255, 255, 255, 0.8);
            --card-border: 1px solid rgba(255, 255, 255, 0.6);
            --navbar-bg: rgba(255, 255, 255, 0.9);
            
            --liquid-border: 4px solid rgba(0,0,0,0.1);
            --toggle-bg: rgba(0,0,0,0.05);
            --toggle-icon: #3b82f6; /* Biru */

            /* Warna Tabel Light Mode */
            --table-text: #334155;
            --table-border: rgba(0, 0, 0, 0.1);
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

        /* Navbar Glass */
        .navbar-custom {
            background: var(--navbar-bg);
            backdrop-filter: blur(15px);
            border-bottom: var(--card-border);
            padding: 15px 0;
            transition: all 0.5s ease;
        }

        /* Card Glassmorphism */
        .card-custom {
            background: var(--card-bg);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: var(--card-border);
            border-radius: 24px;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden;
            transition: all 0.5s ease;
        }

        /* --- PERBAIKAN TABEL --- */
        .table-fix {
            --bs-table-bg: transparent !important;
            --bs-table-color: var(--table-text) !important;
            color: var(--table-text) !important;
        }
        .table-fix th {
            color: var(--text-sec) !important;
            border-bottom: 1px solid var(--table-border) !important;
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.85rem;
        }
        .table-fix td {
            color: var(--table-text) !important;
            border-bottom: 1px solid var(--table-border) !important;
            padding: 15px 10px;
            vertical-align: middle;
        }
        /* Override Bootstrap Table Colors */
        .table > :not(caption) > * > * {
            background-color: transparent !important;
            color: var(--table-text) !important;
            border-bottom-color: var(--table-border) !important;
        }

        /* Animasi Air (Liquid) */
        .liquid-container {
            position: relative;
            width: 220px; height: 220px;
            background: rgba(0,0,0,0.2);
            border-radius: 50%;
            border: var(--liquid-border);
            overflow: hidden;
            margin: 0 auto;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.2);
        }
        .liquid {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            width: 200%; height: 200%;
            background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 40%;
            animation: wave 8s infinite linear;
            top: var(--water-level, 110%);
            transition: top 1s cubic-bezier(0.4, 0, 0.2, 1);
        }
        .liquid::after {
            content: ''; position: absolute;
            width: 100%; height: 100%;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 35%;
            animation: wave 12s infinite linear;
        }
        @keyframes wave {
            0% { transform: translate(-50%, -50%) rotate(0deg); }
            100% { transform: translate(-50%, -50%) rotate(360deg); }
        }

        .level-text {
            position: absolute; top: 50%; left: 50%;
            transform: translate(-50%, -50%);
            z-index: 10; font-size: 3.5rem; font-weight: 800;
            color: #ffffff !important; 
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }

        /* Status Badge */
        .status-badge {
            font-size: 0.9rem; letter-spacing: 1px;
            padding: 10px 25px; border-radius: 50px;
            text-transform: uppercase; font-weight: 700;
            display: inline-block;
        }
        .st-aman { background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e; }
        .st-siaga { background: rgba(234, 179, 8, 0.2); color: #eab308; border: 1px solid #eab308; }
        .st-bahaya { 
            background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; 
            animation: pulse 1.5s infinite; 
        }
        @keyframes pulse { 
            0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 
            70% { box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); } 
            100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } 
        }

        /* Toggle Button */
        .btn-toggle {
            background: var(--toggle-bg);
            border: 1px solid var(--card-border);
            color: var(--toggle-icon);
            width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.3s ease;
        }
        .btn-toggle:hover { transform: rotate(15deg) scale(1.1); }

    </style>
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" style="color: var(--text-main);" href="#">
            <div class="bg-primary rounded-circle p-2 me-2 d-flex justify-content-center align-items-center shadow" style="width:38px; height:38px;">
                <i class="fas fa-water text-white" style="font-size: 0.9rem;"></i>
            </div>
            <span>SiBanjir<span class="text-primary">.</span></span>
        </a>
        
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle" onclick="toggleTheme()" title="Ganti Mode Siang/Malam">
                <i class="fas fa-moon" id="themeIcon"></i>
            </button>

            <a href="login.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-user-shield me-2"></i>Admin
            </a>
        </div>
    </div>
</nav>

<div style="height: 100px;"></div>

<div class="container pb-5">

    <?php
    $q = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC LIMIT 1");
    $d = mysqli_fetch_assoc($q);
    
    // Default Values
    $st = $d ? $d['status'] : "OFFLINE";
    $tg = $d ? $d['ketinggian'] : 0;
    $wk = $d ? date('H:i', strtotime($d['waktu'])) : "--:--";
    $tgl = $d ? date('d M Y', strtotime($d['waktu'])) : "-";

    // Logic Tampilan
    $badgeClass = "bg-secondary";
    $waterTop = "110%"; 
    $pesan = "Tidak ada data sensor.";

    if($st == 'AMAN') { 
        $badgeClass = "st-aman"; $waterTop = "60%"; $pesan = "KONDISI AMAN TERKENDALI";
    } elseif($st == 'SIAGA') { 
        $badgeClass = "st-siaga"; $waterTop = "30%"; $pesan = "WASPADA! AIR MULAI NAIK";
    } elseif($st == 'BAHAYA') { 
        $badgeClass = "st-bahaya"; $waterTop = "-10%"; $pesan = "BAHAYA! SEGERA EVAKUASI";
    }
    ?>

    <div class="row justify-content-center mb-5">
        <div class="col-lg-5 col-md-8">
            <div class="card card-custom text-center p-4">
                
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid var(--card-border);">
                    <div class="d-flex align-items-center">
                        <i class="fas fa-map-marker-alt text-danger fs-4 me-2"></i>
                        <div class="text-start">
                            <small class="d-block fw-bold" style="color: var(--text-sec); font-size: 0.7rem; letter-spacing: 1px;">LOKASI</small>
                            <span class="fw-bold fs-5" style="color: var(--text-main);">SITUDAM</span>
                        </div>
                    </div>
                    <div class="text-end">
                        <small class="d-block fw-bold" style="color: var(--text-sec); font-size: 0.7rem; letter-spacing: 1px;">TANGGAL</small>
                        <span class="small" style="color: var(--text-main);"><?php echo $tgl; ?></span>
                    </div>
                </div>

                <div class="liquid-container mb-4">
                    <div class="liquid" style="--water-level: <?php echo $waterTop; ?>;"></div>
                    <div class="level-text"><?php echo $tg; ?><span class="fs-4 fw-light">cm</span></div>
                </div>

                <h2 class="fw-bold mb-2" style="color: var(--text-main);"><?php echo $st; ?></h2>
                <div class="mb-4">
                    <span class="status-badge <?php echo $badgeClass; ?>">
                        <?php echo $pesan; ?>
                    </span>
                </div>

                <div class="p-3 rounded-3" style="background: rgba(0,0,0,0.05);">
                    <div class="d-flex justify-content-center align-items-center" style="color: var(--text-sec);">
                        <i class="fas fa-sync-alt fa-spin me-2 small"></i>
                        <small>Update Terakhir: <span class="fw-bold ms-1" style="color: var(--text-main);"><?php echo $wk; ?> WIB</span></small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card card-custom p-0">
                <div class="card-header bg-transparent p-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--card-border);">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-main);"><i class="fas fa-history me-2 text-primary"></i>Riwayat Data</h6>
                    <a href="export.php" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm">
                        <i class="fas fa-file-excel me-1"></i> Excel
                    </a>
                </div>
                <div class="table-responsive">
                    <table class="table table-fix mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">Waktu</th>
                                <th class="py-3">Ketinggian</th>
                                <th class="py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $log = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC LIMIT 5");
                            while($r = mysqli_fetch_assoc($log)){
                                $dotColor = "bg-secondary";
                                if($r['status'] == 'AMAN') $dotColor = "bg-success";
                                if($r['status'] == 'SIAGA') $dotColor = "bg-warning";
                                if($r['status'] == 'BAHAYA') $dotColor = "bg-danger";
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle <?php echo $dotColor; ?>" style="width:8px; height:8px; margin-right:10px;"></div>
                                        <div class="fw-bold"><?php echo date('H:i:s', strtotime($r['waktu'])); ?></div>
                                    </div>
                                </td>
                                <td class="fw-bold fs-5">
                                    <?php echo $r['ketinggian']; ?> <span class="fs-6 fw-light" style="opacity: 0.7;">cm</span>
                                </td>
                                <td>
                                    <?php 
                                    if($r['status']=='AMAN') echo '<span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 rounded-pill px-3">AMAN</span>';
                                    elseif($r['status']=='SIAGA') echo '<span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 rounded-pill px-3">SIAGA</span>';
                                    else echo '<span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 rounded-pill px-3">BAHAYA</span>';
                                    ?>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            <div class="text-center mt-4 small opacity-50" style="color: var(--text-sec);">
                &copy; 2026 Sistem Monitoring Banjir Desa Situdam.
            </div>
        </div>
    </div>

</div>

<script>
    const savedTheme = localStorage.getItem('theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateIcon(savedTheme);

    function toggleTheme() {
        const html = document.documentElement;
        const current = html.getAttribute('data-theme');
        const next = current === 'dark' ? 'light' : 'dark';
        
        html.setAttribute('data-theme', next);
        localStorage.setItem('theme', next);
        updateIcon(next);
    }

    function updateIcon(theme) {
        const icon = document.getElementById('themeIcon');
        if (theme === 'dark') {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        } else {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        }
    }
</script>

</body>
</html>