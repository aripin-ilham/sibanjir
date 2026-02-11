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
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <meta http-equiv="refresh" content="30">

    <style>
        /* === TEMA CONFIG === */
        :root {
            /* DARK MODE */
            --bg-image: url('bg-malam.jpg'); 
            --bg-overlay: linear-gradient(rgba(15, 23, 42, 0.4), rgba(15, 23, 42, 0.8));
            --bg-base: #0f172a; 
            
            --text-main: #f8fafc;
            --text-sec: #cbd5e1;
            
            --glass-bg: rgba(30, 41, 59, 0.6); 
            --glass-border: 1px solid rgba(255, 255, 255, 0.15);
            --navbar-bg: rgba(15, 23, 42, 0.7);
            
            --ticker-bg: rgba(15, 23, 42, 0.95);
            --ticker-badge: #dc2626; 
            
            --table-text: #f8fafc;
            --table-border: rgba(255, 255, 255, 0.15);
        }

        [data-theme="light"] {
            /* LIGHT MODE */
            --bg-image: url('bg-siang.jpg');
            --bg-overlay: linear-gradient(rgba(241, 245, 249, 0.4), rgba(248, 250, 252, 0.8));
            --bg-base: #f8fafc;

            --text-main: #1e293b; 
            --text-sec: #475569;  
            --glass-bg: rgba(255, 255, 255, 0.65);
            --glass-border: 1px solid rgba(255, 255, 255, 0.6);
            --navbar-bg: rgba(255, 255, 255, 0.7);
            
            --ticker-bg: rgba(255, 255, 255, 0.9);
            --ticker-badge: #2563eb; 

            --table-text: #334155;
            --table-border: rgba(0, 0, 0, 0.1);
        }

        body {
            font-family: 'Outfit', sans-serif;
            background-color: var(--bg-base);
            background-image: var(--bg-overlay), var(--bg-image);
            background-size: cover; background-position: center; background-attachment: fixed;
            color: var(--text-main); min-height: 100vh; transition: all 0.5s ease;
        }

        /* === MODERN NEWS TICKER === */
        .ticker-wrap {
            position: fixed; top: 0; width: 100%; z-index: 9999;
            height: 40px; background: var(--ticker-bg);
            border-bottom: var(--glass-border);
            backdrop-filter: blur(10px);
            display: flex; align-items: center;
            box-shadow: 0 4px 12px rgba(0,0,0,0.2);
        }
        .ticker-badge {
            background: var(--ticker-badge); color: white;
            padding: 0 20px; height: 100%;
            display: flex; align-items: center; justify-content: center;
            font-weight: 800; font-size: 0.8rem; letter-spacing: 1px;
            text-transform: uppercase; z-index: 2;
            box-shadow: 4px 0 10px rgba(0,0,0,0.2); position: relative;
        }
        .ticker-badge::after {
            content: ''; position: absolute; right: -10px; top: 0;
            border-top: 40px solid var(--ticker-badge);
            border-right: 10px solid transparent;
        }
        .ticker-content { flex-grow: 1; overflow: hidden; white-space: nowrap; position: relative; }
        .ticker-move {
            display: inline-block; padding-left: 100%;
            animation: ticker 25s linear infinite;
            font-weight: 500; font-size: 0.9rem; color: var(--text-main);
        }
        .ticker-wrap:hover .ticker-move { animation-play-state: paused; }
        @keyframes ticker { 0% { transform: translate3d(0, 0, 0); } 100% { transform: translate3d(-100%, 0, 0); } }

        /* Navbar & Cards */
        .navbar-custom {
            top: 40px; background: var(--navbar-bg); backdrop-filter: blur(15px);
            border-bottom: var(--glass-border); padding: 10px 0; transition: all 0.5s ease;
        }
        .card-custom {
            background: var(--glass-bg); backdrop-filter: blur(20px); -webkit-backdrop-filter: blur(20px);
            border: var(--glass-border); border-radius: 24px; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
            overflow: hidden; transition: all 0.5s ease;
        }

        /* Liquid Animation */
        .liquid-container {
            position: relative; width: 220px; height: 220px; background: rgba(0,0,0,0.2);
            border-radius: 50%; border: 4px solid rgba(255,255,255,0.2); overflow: hidden; margin: 0 auto;
            box-shadow: inset 0 0 20px rgba(0,0,0,0.2);
        }
        .liquid {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            width: 200%; height: 200%; background: linear-gradient(180deg, #3b82f6 0%, #2563eb 100%);
            border-radius: 40%; animation: wave 8s infinite linear; top: var(--water-level, 110%);
            transition: top 1s cubic-bezier(0.4, 0, 0.2, 1);
        }
        @keyframes wave { 0% { transform: translate(-50%, -50%) rotate(0deg); } 100% { transform: translate(-50%, -50%) rotate(360deg); } }
        .level-text {
            position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%);
            z-index: 10; font-size: 3.5rem; font-weight: 800; color: white !important;
            text-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }

        /* BADGE WARNA DI TABEL RIWAYAT */
        .badge-aman {
            background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e;
            padding: 8px 16px; border-radius: 50px; font-weight: 700; letter-spacing: 1px;
        }
        .badge-siaga {
            background: rgba(234, 179, 8, 0.2); color: #eab308; border: 1px solid #eab308;
            padding: 8px 16px; border-radius: 50px; font-weight: 700; letter-spacing: 1px;
        }
        .badge-bahaya {
            background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444;
            padding: 8px 16px; border-radius: 50px; font-weight: 700; letter-spacing: 1px;
            animation: pulse 1.5s infinite;
        }

        /* Status Badge Utama */
        .status-badge {
            font-size: 0.9rem; letter-spacing: 1px; padding: 10px 25px; border-radius: 50px;
            text-transform: uppercase; font-weight: 700; display: inline-block;
        }
        .st-aman { background: rgba(34, 197, 94, 0.2); color: #22c55e; border: 1px solid #22c55e; }
        .st-siaga { background: rgba(234, 179, 8, 0.2); color: #eab308; border: 1px solid #eab308; }
        .st-bahaya { background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid #ef4444; animation: pulse 1.5s infinite; }
        @keyframes pulse { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.4); } 70% { box-shadow: 0 0 0 20px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }

        .table-fix { --bs-table-bg: transparent !important; color: var(--table-text) !important; }
        .table-fix th { color: var(--text-sec) !important; border-bottom: 1px solid var(--table-border) !important; }
        .table-fix td { color: var(--table-text) !important; border-bottom: 1px solid var(--table-border) !important; vertical-align: middle; }
        
        .btn-toggle {
            background: rgba(255,255,255,0.1); border: 1px solid var(--glass-border);
            color: #fbbf24; width: 40px; height: 40px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center; cursor: pointer;
        }
    </style>
</head>
<body>

<?php
$querySet = mysqli_query($conn, "SELECT pengumuman FROM pengaturan LIMIT 1");
$dataSet = mysqli_fetch_assoc($querySet);
$pesanRunning = $dataSet['pengumuman'];
if(empty($pesanRunning)) $pesanRunning = "Selamat Datang di Sistem Monitoring Banjir Situdam.";
?>

<div class="ticker-wrap">
    <div class="ticker-badge"><i class="fas fa-bullhorn me-2"></i> PENGUMUMAN</div>
    <div class="ticker-content">
        <div class="ticker-move">
            <?php echo $pesanRunning; ?> &nbsp;&nbsp; • &nbsp;&nbsp; Selalu waspada perubahan cuaca &nbsp;&nbsp; • &nbsp;&nbsp; Hubungi petugas saat darurat.
        </div>
    </div>
</div>

<nav class="navbar navbar-expand-lg navbar-custom fixed-top">
    <div class="container">
        <a class="navbar-brand fw-bold d-flex align-items-center" style="color: var(--text-main);" href="#">
            <div class="bg-primary rounded-circle p-2 me-2 shadow d-flex justify-content-center align-items-center" style="width:38px; height:38px;">
                <i class="fas fa-water text-white"></i>
            </div>
            <span>SiBanjir<span class="text-primary">.</span></span>
        </a>
        <div class="d-flex align-items-center gap-3">
            <button class="btn-toggle" onclick="toggleTheme()"><i class="fas fa-moon" id="themeIcon"></i></button>
            <a href="login.php" class="btn btn-primary btn-sm rounded-pill px-4 fw-bold shadow-sm">
                <i class="fas fa-user-shield me-2"></i>Admin
            </a>
        </div>
    </div>
</nav>

<div style="height: 140px;"></div>

<div class="container pb-5">
    <?php
    $q = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC LIMIT 1");
    $d = mysqli_fetch_assoc($q);
    $st = $d ? $d['status'] : "OFFLINE";
    $tg = $d ? $d['ketinggian'] : 0;
    $wk = $d ? date('H:i', strtotime($d['waktu'])) : "--:--";
    $tgl = $d ? date('d M Y', strtotime($d['waktu'])) : "-";

    $badgeClass = "bg-secondary"; $waterTop = "110%"; $pesan = "Tidak ada data sensor.";
    if($st == 'AMAN') { $badgeClass = "st-aman"; $waterTop = "60%"; $pesan = "KONDISI AMAN"; }
    elseif($st == 'SIAGA') { $badgeClass = "st-siaga"; $waterTop = "30%"; $pesan = "WASPADA AIR NAIK"; }
    elseif($st == 'BAHAYA') { $badgeClass = "st-bahaya"; $waterTop = "-10%"; $pesan = "BAHAYA! EVAKUASI"; }
    ?>

    <div class="row justify-content-center mb-4">
        <div class="col-lg-5 col-md-12 mb-4">
            <div class="card card-custom text-center p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-4 pb-3" style="border-bottom: 1px solid var(--glass-border);">
                    <div class="text-start">
                        <small class="d-block fw-bold" style="color: var(--text-sec); font-size: 0.7rem;">LOKASI</small>
                        <span class="fw-bold fs-5" style="color: var(--text-main);">SITUDAM</span>
                    </div>
                    <div class="text-end">
                        <small class="d-block fw-bold" style="color: var(--text-sec); font-size: 0.7rem;">TANGGAL</small>
                        <span class="small" style="color: var(--text-main);"><?php echo $tgl; ?></span>
                    </div>
                </div>

                <div class="liquid-container mb-4">
                    <div class="liquid" style="--water-level: <?php echo $waterTop; ?>;"></div>
                    <div class="level-text"><?php echo $tg; ?><span class="fs-4 fw-light">cm</span></div>
                </div>

                <h2 class="fw-bold mb-2" style="color: var(--text-main);"><?php echo $st; ?></h2>
                <div class="mb-4"><span class="status-badge <?php echo $badgeClass; ?>"><?php echo $pesan; ?></span></div>

                <div class="p-2 rounded-3" style="background: rgba(0,0,0,0.05);">
                    <small style="color: var(--text-sec);">Update: <span class="fw-bold" style="color: var(--text-main);"><?php echo $wk; ?> WIB</span></small>
                </div>
            </div>
        </div>

        <div class="col-lg-7 col-md-12 mb-4">
            <div class="card card-custom p-4 h-100">
                <h6 class="fw-bold mb-4" style="color: var(--text-main);"><i class="fas fa-chart-line me-2 text-primary"></i>Tren Kenaikan Air (20 Data Terakhir)</h6>
                <div style="height: 300px;">
                    <canvas id="myChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card card-custom p-0">
                <div class="card-header bg-transparent p-3 d-flex justify-content-between align-items-center" style="border-bottom: 1px solid var(--glass-border);">
                    <h6 class="mb-0 fw-bold" style="color: var(--text-main);"><i class="fas fa-history me-2 text-primary"></i>Riwayat Data</h6>
                    <a href="export.php" class="btn btn-sm btn-success rounded-pill px-3 fw-bold shadow-sm">Excel</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-fix mb-0">
                        <thead><tr><th class="ps-4 py-3">Waktu</th><th class="py-3">Ketinggian</th><th class="py-3">Status</th></tr></thead>
                        <tbody>
                            <?php
                            $log = mysqli_query($conn, "SELECT * FROM monitoring ORDER BY id DESC LIMIT 5");
                            while($r = mysqli_fetch_assoc($log)){
                                // LOGIKA PEWARNAAN BARU
                                $badgeColor = "";
                                if($r['status'] == 'AMAN') $badgeColor = "badge-aman";
                                elseif($r['status'] == 'SIAGA') $badgeColor = "badge-siaga";
                                elseif($r['status'] == 'BAHAYA') $badgeColor = "badge-bahaya";
                            ?>
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold"><?php echo date('H:i:s', strtotime($r['waktu'])); ?></div>
                                    <small style="color: var(--text-sec); font-size: 0.75rem;"><?php echo date('d/m/Y', strtotime($r['waktu'])); ?></small>
                                </td>
                                <td class="fw-bold fs-5"><?php echo $r['ketinggian']; ?> <small style="font-size: 0.8rem; font-weight: normal; opacity: 0.7;">cm</small></td>
                                <td>
                                    <span class="<?php echo $badgeColor; ?>">
                                        <?php echo $r['status']; ?>
                                    </span>
                                </td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="text-center mt-4 small opacity-50" style="color: var(--text-sec);">&copy; 2026 Sistem Monitoring Banjir.</div>
        </div>
    </div>
</div>

<?php
$queryChart = mysqli_query($conn, "SELECT waktu, ketinggian FROM monitoring ORDER BY id DESC LIMIT 20");
$labels = []; $dataValues = [];
while ($rc = mysqli_fetch_assoc($queryChart)) {
    $labels[] = date('H:i', strtotime($rc['waktu']));
    $dataValues[] = $rc['ketinggian'];
}
$labels = array_reverse($labels); $dataValues = array_reverse($dataValues);
?>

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
        location.reload(); 
    }

    const ctx = document.getElementById('myChart').getContext('2d');
    const isDark = savedTheme === 'dark';
    const textColor = isDark ? '#cbd5e1' : '#475569';
    const gridColor = isDark ? 'rgba(255,255,255,0.1)' : 'rgba(0,0,0,0.1)';

    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($labels); ?>,
            datasets: [{
                label: 'Jarak ke Air (cm)',
                data: <?php echo json_encode($dataValues); ?>,
                borderColor: '#3b82f6', backgroundColor: 'rgba(59, 130, 246, 0.2)',
                borderWidth: 3, pointBackgroundColor: '#ffffff', fill: true, tension: 0.4
            }]
        },
        options: {
            responsive: true, maintainAspectRatio: false,
            plugins: { legend: { labels: { color: textColor } } },
            scales: {
                x: { ticks: { color: textColor }, grid: { color: gridColor } },
                y: { 
                    reverse: true, 
                    beginAtZero: true,
                    ticks: { color: textColor }, 
                    grid: { color: gridColor } 
                }
            }
        }
    });
</script>

</body>
</html>