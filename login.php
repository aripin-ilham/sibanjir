<?php
session_start();
include 'koneksi.php';

if(isset($_POST['login'])){
    $u = $_POST['username'];
    $p = md5($_POST['password']); 
    
    $cek = mysqli_query($conn, "SELECT * FROM admin WHERE username='$u' AND password='$p'");
    if(mysqli_num_rows($cek) > 0){
        $_SESSION['status'] = "login";
        header("location:admin.php");
    } else {
        $err = "Username atau Password salah!";
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - SiBanjir</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background: #0f172a; height: 100vh; overflow: hidden; }
        
        /* Layout Split Screen */
        .login-container { display: flex; height: 100vh; }
        
        /* Bagian Kiri (Gambar) */
        .left-side {
            flex: 1;
            background: url('https://images.unsplash.com/photo-1518837695005-2083093ee35b?q=80&w=2070&auto=format&fit=crop') center center no-repeat;
            background-size: cover;
            position: relative;
            display: flex;
            align-items: flex-end;
            padding: 50px;
        }
        .left-side::before {
            content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(to top, rgba(15, 23, 42, 0.9), rgba(15, 23, 42, 0.2));
        }
        .left-content { position: relative; z-index: 2; color: white; }
        
        /* Bagian Kanan (Form) */
        .right-side {
            flex: 0.8;
            background: #1e293b;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }
        
        .form-box { width: 100%; max-width: 400px; }
        .form-control {
            background: #334155; border: 1px solid #475569; color: white;
            padding: 15px; border-radius: 10px; margin-bottom: 20px;
        }
        .form-control:focus { background: #334155; color: white; border-color: #3b82f6; box-shadow: 0 0 0 4px rgba(59, 130, 246, 0.2); }
        .btn-login {
            background: linear-gradient(135deg, #3b82f6, #2563eb);
            border: none; padding: 15px; border-radius: 10px;
            font-weight: 600; width: 100%; transition: all 0.3s;
        }
        .btn-login:hover { transform: translateY(-2px); box-shadow: 0 10px 20px -10px rgba(59, 130, 246, 0.5); }
        
        /* Hide Image on Mobile */
        @media (max-width: 768px) { .left-side { display: none; } .right-side { flex: 1; } }
    </style>
</head>
<body>

<div class="login-container">
    <div class="left-side">
        <div class="left-content">
            <h1 class="fw-bold display-4">SiBanjir<span class="text-primary">.</span></h1>
            <p class="fs-5 opacity-75">Sistem Monitoring Debit Air & Peringatan Dini Bencana Berbasis IoT.</p>
        </div>
    </div>

    <div class="right-side">
        <div class="form-box">
            <div class="mb-5">
                <h2 class="fw-bold text-white">Selamat Datang</h2>
                <p class="text-secondary">Silakan login untuk mengakses panel admin.</p>
            </div>

            <?php if(isset($err)) echo "<div class='alert alert-danger bg-danger bg-opacity-10 border-danger text-danger border-0'>$err</div>"; ?>

            <form method="POST">
                <label class="text-secondary small fw-bold mb-2">USERNAME</label>
                <div class="input-group mb-3">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-user"></i></span>
                    <input type="text" name="username" class="form-control mb-0" placeholder="Masukkan username" required>
                </div>

                <label class="text-secondary small fw-bold mb-2">PASSWORD</label>
                <div class="input-group mb-4">
                    <span class="input-group-text bg-dark border-secondary text-secondary"><i class="fas fa-lock"></i></span>
                    <input type="password" name="password" class="form-control mb-0" placeholder="Masukkan password" required>
                </div>

                <button type="submit" name="login" class="btn btn-primary btn-login text-white">
                    MASUK DASHBOARD <i class="fas fa-arrow-right ms-2"></i>
                </button>

                <div class="text-center mt-4">
                    <a href="index.php" class="text-decoration-none text-secondary small">
                        <i class="fas fa-arrow-left me-1"></i> Kembali ke Halaman Warga
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>

</body>
</html>