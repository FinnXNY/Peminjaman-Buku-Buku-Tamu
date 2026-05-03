<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Buku Tamu Digital | Diskerpus Kota Bengkulu</title>
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    
    <style>
        :root {
            --primary: #0056b3;
            --gradient: linear-gradient(135deg, #0056b3 0%, #3a86ff 100%);
            --text-main: #1a2540;
            --text-sub: #64748b;
            --bg-soft: #f0f4fc;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: var(--bg-soft);
            color: var(--text-main);
            margin: 0; padding: 0;
            overflow-x: hidden;
        }

        .bg-canvas {
            position: fixed;
            top: 0; left: 0; width: 100%; height: 100%;
            z-index: -1;
            background: radial-gradient(at 0% 0%, rgba(0, 86, 179, 0.05) 0px, transparent 50%),
                        radial-gradient(at 100% 100%, rgba(58, 134, 255, 0.05) 0px, transparent 50%);
        }

        .blob {
            position: absolute;
            width: 500px; height: 500px;
            background: linear-gradient(135deg, rgba(0, 86, 179, 0.08), rgba(58, 134, 255, 0.08));
            filter: blur(80px);
            border-radius: 50%;
            z-index: -1;
        }

        /* Branding - Dibuat lebih fleksibel */
        .top-brand {
            position: absolute;
            top: 2.5rem; left: 5%;
            display: flex; align-items: center; gap: 14px;
            text-decoration: none;
            animation: fadeInDown 0.8s ease-out;
            z-index: 10;
        }
        .brand-icon {
            width: 45px; height: 45px;
            background: var(--gradient);
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            color: white; font-size: 1.4rem;
            box-shadow: 0 10px 20px rgba(0, 86, 179, 0.2);
        }
        .brand-name { 
            font-weight: 800; 
            color: var(--primary); 
            letter-spacing: -0.02em; 
            font-size: 1.2rem;
            line-height: 1.1;
        }

        /* Hero Section */
        .hero-section {
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding: 8rem 5% 4rem 5%; /* Padding ditambah agar tidak tabrakan dengan brand */
        }

        .hero-content { max-width: 900px; margin: 0 auto; text-align: center; }

        .hero-badge {
            display: inline-flex; align-items: center; gap: 8px;
            background: white; padding: 8px 20px; border-radius: 100px;
            border: 1px solid rgba(0, 86, 179, 0.1);
            color: var(--primary); font-weight: 700; font-size: 0.85rem;
            margin-bottom: 2rem; box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            animation: fadeInUp 0.8s ease-out;
        }

        .hero-content h1 {
            font-size: clamp(2.2rem, 6vw, 4.2rem);
            font-weight: 800; line-height: 1.1; margin-bottom: 1.5rem;
            letter-spacing: -0.03em; color: var(--text-main);
            animation: fadeInUp 0.8s ease-out 0.1s both;
        }

        .hero-content h1 span {
            background: var(--gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .hero-content p {
            font-size: clamp(1rem, 2vw, 1.2rem); 
            color: var(--text-sub);
            margin-bottom: 3rem; max-width: 700px; margin-left: auto; margin-right: auto;
            line-height: 1.6; animation: fadeInUp 0.8s ease-out 0.2s both;
        }

        .btn-main {
            padding: 18px 35px;
            background: var(--gradient);
            color: white; border-radius: 18px;
            font-weight: 700; text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center; gap: 12px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: 0 15px 30px rgba(0, 86, 179, 0.25);
            font-size: 1.05rem;
            animation: fadeInUp 0.8s ease-out 0.3s both;
            border: none;
        }

        .btn-main:hover {
            transform: translateY(-5px);
            color: white;
            box-shadow: 0 20px 40px rgba(0, 86, 179, 0.4);
        }

        /* Feature Card */
        .feature-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); /* Responsif otomatis */
            gap: 25px;
            margin-top: 5rem;
            animation: fadeInUp 0.8s ease-out 0.4s both;
        }

        .feature-card {
            background: rgba(255, 255, 255, 0.7);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            padding: 35px 30px;
            border-radius: 24px;
            text-align: left;
            transition: 0.3s;
            box-shadow: 0 10px 30px rgba(0,0,0,0.02);
            height: 100%;
        }
        
        .feature-card:hover { 
            background: white; 
            transform: translateY(-10px); 
            box-shadow: 0 20px 40px rgba(0, 86, 179, 0.08); 
        }

        .feature-card i {
            width: 50px; height: 50px;
            background: #e7f1ff; color: var(--primary);
            display: flex; align-items: center; justify-content: center;
            border-radius: 14px; font-size: 1.5rem; margin-bottom: 22px;
        }
        
        .feature-card h4 { font-size: 1.15rem; font-weight: 700; margin-bottom: 12px; color: var(--text-main); }
        .feature-card p { font-size: 0.95rem; color: var(--text-sub); margin: 0; line-height: 1.6; }

        @keyframes fadeInUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes fadeInDown {
            from { opacity: 0; transform: translateY(-20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Responsive Fixes */
        @media (max-width: 768px) {
            .top-brand { 
                position: relative; 
                top: 2rem; 
                left: 0; 
                justify-content: center; 
                margin-bottom: -2rem; 
            }
            .hero-section { 
                padding-top: 4rem; 
                text-align: center; 
            }
            .btn-main, .btn-outline-primary {
                width: 100%; /* Tombol full width di HP agar mudah diklik */
            }
            .feature-grid {
                margin-top: 3rem;
                gap: 15px;
            }
            .blob {
                width: 300px; height: 300px; /* Ukuran blob lebih kecil di HP */
            }
        }
        .bg-img {
    position: fixed;
    width: 220px;
    opacity: 0.10; /* transparan biar elegan */
    z-index: -1;
    pointer-events: none;
    animation: floatImg 6s ease-in-out infinite;
}

/* kiri */
.left-img {
    top: 20%;
    left: 2%;
    animation-delay: 0s;
}

/* kanan */
.right-img {
    bottom: 15%;
    right: 2%;
    animation-delay: 2s;
}

/* animasi naik turun */
@keyframes floatImg {
    0% { transform: translateY(0px) rotate(0deg); }
    50% { transform: translateY(-20px) rotate(3deg); }
    100% { transform: translateY(0px) rotate(0deg); }
}
/* SHAPE BULAT BLUR */
.floating-shape {
    position: fixed;
    border-radius: 50%;
    filter: blur(80px);
    z-index: -1;
    opacity: 0.15;
    animation: floatShape 10s ease-in-out infinite;
}

/* variasi shape */
.shape1 {
    width: 300px;
    height: 300px;
    background: #3a86ff;
    top: 10%;
    left: 20%;
}

.shape2 {
    width: 250px;
    height: 250px;
    background: #0056b3;
    bottom: 10%;
    right: 20%;
    animation-delay: 2s;
}

.shape3 {
    width: 200px;
    height: 200px;
    background: #60a5fa;
    top: 50%;
    left: 60%;
    animation-delay: 4s;
}

/* tambahan icon gambar */
.extra-img1 {
    top: 70%;
    left: 10%;
    width: 120px;
    opacity: 0.10;
    animation-delay: 1s;
}

.extra-img2 {
    top: 15%;
    right: 12%;
    width: 140px;
    opacity: 0.10;
    animation-delay: 3s;
}
.top-brand {
    position: absolute;
    top: 15px;
    left: 20px;
    display: flex;
    align-items: center;
    gap: 10px;
    z-index: 9999;
}

.logo-img {
    height: 80px;
    object-fit: contain;
}

.logo-text {
    font-size: 20px;
    line-height: 1.2;
    color: #64748b;
    font-weight: 600;
}

.logo-text strong {
    font-size: 20px;
}

@media (max-width: 768px) {
    .top-brand {
        position: left; /* dari absolute jadi normal flow */
        top: 0;
        left: 0;
        padding: 15px 15px 0 15px;
        gap: 10px;
    }

    .logo-img {
        height: 50px; /* diperkecil biar proporsional */
    }

    .instansi-atas {
        font-size: 10px;
    }

    .instansi-bawah {
        font-size: 16px;
    }
}

/* animasi float halus */
@keyframes floatShape {
    0% { transform: translateY(0px) scale(1); }
    50% { transform: translateY(-30px) scale(1.05); }
    100% { transform: translateY(0px) scale(1); }
}
    </style>
</head>
<body>

<div class="top-brand">
    <img src="/BUKU/assets/img/logo.png" class="logo-img">

    <div class="logo-text">
        <div class="instansi-atas">Dinas Kearsipan dan Perpustakaan</div>
        <div class="instansi-bawah">Kota Bengkulu</div>
    </div>
</div>

    <div class="bg-canvas"></div>
    <div class="blob" style="top: -50px; right: -50px;"></div>
    <div class="blob" style="bottom: -50px; left: -50px;"></div>
    
    <img src="https://cdn-icons-png.flaticon.com/512/3135/3135755.png" class="bg-img left-img">
    <img src="https://cdn-icons-png.flaticon.com/512/2232/2232688.png" class="bg-img right-img">
    <!-- tambahan elemen background -->
    <div class="floating-shape shape1"></div>
    <div class="floating-shape shape2"></div>
    <div class="floating-shape shape3"></div>

    <img src="https://cdn-icons-png.flaticon.com/512/29/29302.png" class="bg-img extra-img1">
    <img src="https://cdn-icons-png.flaticon.com/512/1040/1040230.png" class="bg-img extra-img2">


        <section class="hero-section">
            <div class="hero-content">
         
                
                <h1>Pencatatan Kunjungan <span>Digital & Modern</span>.</h1>
                
                <p>Selamat datang di sistem manajemen tamu dan sirkulasi buku digital. Memudahkan pengelolaan data secara real-time, aman, dan efisien.</p>
                
                <div class="d-flex flex-column flex-md-row justify-content-center gap-3">
                    <a href="buku_tamu.php" class="btn-main">
                        Isi Buku Tamu
                        <i class="bi bi-pencil-square"></i>
                    </a>
                    <a href="login.php" 
                        class="btn btn-outline-primary py-3 px-4 fw-bold" 
                        style="border-radius:18px; border-width: 2px; animation: fadeInUp 0.8s ease-out 0.3s both;">
                            Login Admin <i class="bi bi-person-lock ms-2"></i>
                    </a>
                </div>

                <div class="feature-grid">
                    <div class="feature-card">
                        <i class="bi bi-lightning-charge-fill"></i>
                        <h4>Efisiensi Tinggi</h4>
                        <p>Proses pengisian data tamu yang cepat, intuitif, dan bebas hambatan.</p>
                    </div>
                    <div class="feature-card">
                        <i class="bi bi-journal-check"></i>
                        <h4>Sirkulasi Buku</h4>
                        <p>Pantau data peminjaman dan pengembalian buku dalam satu sistem.</p>
                    </div>
                    <div class="feature-card">
                        <i class="bi bi-pie-chart-fill"></i>
                        <h4>Data Akurat</h4>
                        <p>Laporan kunjungan dan statistics buku yang selalu terupdate otomatis.</p>
                    </div>
                </div>
            </div>
        </section>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>


</html>