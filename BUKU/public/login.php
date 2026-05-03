<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

// Cek jika sudah login
if (isset($_SESSION['admin_id'])) {
    header("Location: /BUKU/admin/dashboard.php");
    exit;
}

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM admin WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            session_regenerate_id(true); 
            $_SESSION['admin_id'] = $row['id'];
            $_SESSION['username'] = $row['username'];
            header("Location: /BUKU/admin/dashboard.php");
            exit;
        } else {
            $error = "Password salah!";
        }
    } else {
        $error = "Username tidak ditemukan!";
    }
    $stmt->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Portal | Dinas Kearsipan & Perpustakaan</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #2563eb;
            --primary-dark: #1e40af;
            --gradient-asli: linear-gradient(135deg, #1e3a8a 0%, #2563eb 50%, #3b82f6 100%);
            --bg-body: #f8fafc;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            background: var(--bg-body);
            display: flex;
            align-items: stretch;
        }

        /* ---- LEFT PANEL ---- */
        .left-panel {
            width: 45%;
            background: var(--gradient-asli);
            position: fixed;
            left: 0; top: 0; bottom: 0;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 3.5rem;
            overflow: hidden;
            z-index: 10;
        }

        .left-panel::before {
            content: ''; position: absolute; width: 500px; height: 500px;
            border-radius: 50%; background: rgba(255,255,255,0.06);
            top: -150px; right: -150px; z-index: 1;
        }

        /* Container Logo Sampingan */
        .brand-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 2;
            opacity: 0;
            transform: translateY(20px);
        }

        .brand-icon {
            width: 60px; height: 60px; 
            background: rgba(255,255,255,0.15);
            border-radius: 16px; 
            display: flex; align-items: center; justify-content: center;
            border: 1px solid rgba(255,255,255,0.25);
            backdrop-filter: blur(8px);
            flex-shrink: 0;
        }

        .brand-icon img {
            width: 75%;
            height: auto;
            object-fit: contain;
        }
        
        .brand-text h5 { 
            font-size: 11px; 
            font-weight: 800; 
            color: rgba(255,255,255,0.85); 
            letter-spacing: 0.5px; 
            text-transform: uppercase; 
            margin: 0; 
            line-height: 1.2;
        }
        .brand-text p { 
            font-size: 18px; 
            font-weight: 700; 
            color: #fff; 
            margin: 0; 
            line-height: 1.2;
        }

        .left-hero, .left-footer { position: relative; z-index: 2; }
        .left-hero h1 { font-size: clamp(2.2rem, 3.5vw, 3.2rem); font-weight: 800; color: #fff; line-height: 1.15; margin-bottom: 1.5rem; }
        .left-hero p { color: rgba(255,255,255,0.85); font-size: 16px; max-width: 420px; line-height: 1.6; }

        .stat-pills { display: grid; grid-template-columns: 1fr; gap: 16px; margin-top: 2.5rem; }
        .stat-pill {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px; padding: 16px; color: #fff; display: flex; align-items: flex-start; gap: 14px;
            backdrop-filter: blur(10px);
        }
        .stat-pill i { font-size: 20px; color: #93c5fd; }
        .stat-pill strong { display: block; font-size: 14px; color: #fff; margin-bottom: 2px; }
        .stat-pill span { font-size: 12px; color: rgba(255,255,255,0.7); }

        /* ---- RIGHT PANEL ---- */
        .right-panel {
            margin-left: 45%; 
            width: 55%;
            display: flex; 
            align-items: center;
            justify-content: center;
            padding: 3rem 2rem;
            min-height: 100vh; 
            position: relative;
        }

        .form-container { width: 100%; max-width: 420px; }
        .form-header { margin-bottom: 2.5rem; }
        .form-header .eyebrow {
            font-size: 12px; font-weight: 800; letter-spacing: 0.1em; text-transform: uppercase;
            color: var(--primary); background: #eff6ff; display: inline-block;
            padding: 6px 14px; border-radius: 8px; margin-bottom: 16px;
        }
        .form-header h2 { font-size: 2.2rem; font-weight: 800; color: #0f172a; margin-bottom: 10px; }
        .form-header p { color: #64748b; font-size: 15px; }

        .alert-error {
            background: #fef2f2; border: 1px solid #fecaca; border-radius: 14px;
            padding: 14px 18px; display: flex; align-items: center; gap: 12px;
            margin-bottom: 1.5rem; color: #b91c1c; font-size: 14px; font-weight: 600;
        }

        .field-group { margin-bottom: 1.5rem; }
        .field-label { font-size: 13px; font-weight: 700; color: #475569; margin-bottom: 10px; display: block; text-transform: uppercase; letter-spacing: 0.5px; }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 18px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 18px; transition: 0.3s; }
        .field-input {
            width: 100%; border: 1.5px solid #e2e8f0; border-radius: 16px;
            padding: 16px 16px 16px 50px; font-size: 15px; transition: 0.3s; outline: none;
            background: #fff; color: #0f172a;
        }
        .field-input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .field-input:focus + .field-icon { color: var(--primary); }

        .toggle-btn { position: absolute; right: 16px; top: 50%; transform: translateY(-50%); background: none; border: none; cursor: pointer; color: #94a3b8; font-size: 18px; z-index: 3; }

        .btn-submit {
            width: 100%; background: var(--primary); border: none; border-radius: 16px;
            padding: 18px; font-size: 16px; font-weight: 700; color: #fff;
            transition: 0.3s; box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-top: 1rem;
        }
        .btn-submit:hover { transform: translateY(-3px); background: var(--primary-dark); }

        .back-link {
            display: inline-flex; align-items: center; justify-content: center; width: 100%;
            margin-top: 1.5rem; text-decoration: none; color: #64748b; font-size: 14px; font-weight: 600; gap: 8px; transition: color 0.2s;
        }
        .back-link:hover { color: var(--primary); }

        @media (max-width: 992px) {
            body { flex-direction: column; }
            .left-panel {
                width: 100%; position: relative; height: auto;
                padding: 3.5rem 1.5rem 2.5rem 1.5rem;
                border-bottom-left-radius: 30px; border-bottom-right-radius: 30px;
            }
            .right-panel { width: 100%; margin-left: 0; padding: 3rem 1.5rem; }
            .left-footer { display: none; }
        }

        /* Animasi */
        .left-panel, .form-container { opacity: 0; transform: translateY(30px); }
        .show-animate .left-panel { animation: fadeSlideUp 0.8s ease forwards; }
        .show-animate .form-container { animation: fadeSlideUp 0.8s ease forwards; animation-delay: 0.2s; }
        .show-animate .brand-logo { animation: fadeSlideUp 0.8s ease forwards; animation-delay: 0.1s; }

        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
    </style>
</head>
<body>

<div class="left-panel">
    <div class="brand-logo">
        <div class="brand-icon">
            <img src=/BUKU/assets/img/logo.png alt="Logo">
        </div>
        <div class="brand-text">
            <h5>Dinas Kearsipan dan Perpustakaan</h5>
            <p>Kota Bengkulu</p>
        </div>
    </div>

    <div class="left-hero">
        <h1>Keamanan<br>Sistem Terpadu</h1>
        <p>Gunakan akun administrator Anda untuk mengakses dashboard manajemen data dan laporan statistics.</p>
        
        <div class="stat-pills">
            <div class="stat-pill">
                <i class="bi bi-shield-check"></i>
                <div>
                    <strong>Akses Terenkripsi</strong>
                    <span>Sistem dilindungi enkripsi data standar tinggi.</span>
                </div>
            </div>
            <div class="stat-pill">
                <i class="bi bi-clock-history"></i>
                <div>
                    <strong>Jam Operasional Admin</strong>
                    <span>Senin - Jumat | 08:00 - 16:00</span>
                </div>
            </div>
        </div>
    </div>

    <div class="left-footer text-white-50">
        <small>&copy; <?= date('Y') ?> Pemerintah Kota Bengkulu</small>
    </div>
</div>

<div class="right-panel">
    <div class="form-container">
        <div class="form-header">
            <span class="eyebrow">Autentikasi Terpusat</span>
            <h2>Selamat Datang</h2>
            <p>Silakan masuk dengan kredensial administrator Anda.</p>
        </div>

        <?php if($error): ?>
        <div class="alert-error">
            <i class="bi bi-exclamation-triangle-fill fs-5"></i>
            <span><?= htmlspecialchars($error) ?></span>
        </div>
        <?php endif; ?>

        <form method="POST">
            <div class="field-group">
                <label class="field-label">Username</label>
                <div class="field-wrap">
                    <input type="text" name="username" class="field-input" placeholder="Masukkan username" required autofocus>
                    <i class="bi bi-person field-icon"></i>
                </div>
            </div>

            <div class="field-group">
                <label class="field-label">Password</label>
                <div class="field-wrap">
                    <input type="password" name="password" id="passwordInput" class="field-input" placeholder="••••••••" required>
                    <i class="bi bi-key field-icon"></i>
                    <button type="button" class="toggle-btn" id="togglePassword">
                        <i class="bi bi-eye-slash" id="eyeIcon"></i>
                    </button>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Masuk Dashboard <i class="bi bi-arrow-right-short fs-4"></i>
            </button>
        </form>

        <a href="index.php" class="back-link">
            <i class="bi bi-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>

<script>
    const togglePassword = document.getElementById('togglePassword');
    const passwordInput  = document.getElementById('passwordInput');
    const eyeIcon        = document.getElementById('eyeIcon');

    togglePassword.addEventListener('click', function() {
        const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
        passwordInput.setAttribute('type', type);
        eyeIcon.classList.toggle('bi-eye');
        eyeIcon.classList.toggle('bi-eye-slash');
    });

    window.addEventListener('DOMContentLoaded', function() {
        setTimeout(() => {
            document.body.classList.add('show-animate');
        }, 100);
    });
</script>
</body>
</html>