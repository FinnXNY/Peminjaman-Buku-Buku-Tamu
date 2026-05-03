<?php session_start(); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Tamu Digital | Dinas Kearsipan & Perpustakaan</title>
    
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

        .left-panel {
            width: 40%;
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

        .brand-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            position: relative;
            z-index: 2;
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
        .left-hero h1 { font-size: clamp(2rem, 3vw, 2.8rem); font-weight: 800; color: #fff; line-height: 1.15; margin-bottom: 1.5rem; }
        .left-hero p { color: rgba(255,255,255,0.85); font-size: 15px; max-width: 420px; line-height: 1.6; }

        .stat-pills { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-top: 2rem; }
        .stat-pill {
            background: rgba(255,255,255,0.1); border: 1px solid rgba(255,255,255,0.15);
            border-radius: 20px; padding: 14px; color: #fff; display: flex; align-items: flex-start; gap: 12px;
            backdrop-filter: blur(10px);
        }
        .stat-pill i { font-size: 18px; color: #93c5fd; }
        .stat-pill strong { display: block; font-size: 13px; color: #fff; margin-bottom: 2px; }
        .stat-pill span { font-size: 11px; color: rgba(255,255,255,0.7); }

        .right-panel {
            margin-left: 40%; width: 60%;
            display: flex; align-items: flex-start; justify-content: center;
            padding: 2.5rem 2rem; min-height: 100vh; position: relative;
        }

        .form-container { width: 100%; max-width: 540px; padding: 1rem 0; }
        .form-header h2 { font-size: 1.8rem; font-weight: 800; color: #0f172a; letter-spacing: -0.02em; }
        .form-header p { color: #64748b; font-size: 14px; margin-bottom: 1.5rem; }

        .field-group { margin-bottom: 1.25rem; }
        .field-label { font-size: 12px; font-weight: 700; color: #475569; margin-bottom: 8px; display: block; text-transform: uppercase; letter-spacing: 0.5px; }
        .field-wrap { position: relative; }
        .field-icon { position: absolute; left: 16px; top: 50%; transform: translateY(-50%); color: #94a3b8; font-size: 17px; transition: 0.3s; pointer-events: none; }
        .field-input {
            width: 100%; border: 1.5px solid #e2e8f0; border-radius: 14px;
            padding: 14px 14px 14px 46px; font-size: 14px; transition: 0.3s; outline: none;
            background: #fff; color: #0f172a; font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .field-input:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }
        .field-select {
            width: 100%; border: 1.5px solid #e2e8f0; border-radius: 14px;
            padding: 14px 14px 14px 46px; font-size: 14px; transition: 0.3s; outline: none;
            background: #fff; color: #0f172a; font-family: 'Plus Jakarta Sans', sans-serif;
            appearance: none; cursor: pointer;
        }
        .field-select:focus { border-color: var(--primary); box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.1); }

        /* Jenis Kelamin Radio */
        .gender-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 12px; }
        .gender-item input { display: none; }
        .gender-item label {
            display: flex; align-items: center; justify-content: center; gap: 8px;
            padding: 13px; background: #fff; border: 1.5px solid #e2e8f0;
            border-radius: 14px; cursor: pointer; transition: 0.3s; 
            font-size: 13px; font-weight: 700; color: #64748b; text-align: center;
        }
        .gender-item label i { font-size: 18px; }
        .gender-item input:checked + label {
            border-color: var(--primary); background: #eff6ff; color: var(--primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.08);
        }

        /* Tujuan Grid */
        .tujuan-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 10px; }
        .tujuan-item input { display: none; }
        .tujuan-item label {
            display: flex; flex-direction: column; align-items: center; gap: 6px;
            padding: 12px 8px; background: #fff; border: 1.5px solid #e2e8f0;
            border-radius: 14px; cursor: pointer; transition: 0.3s; 
            font-size: 12px; font-weight: 700; color: #64748b; text-align: center;
            min-height: 70px; justify-content: center;
        }
        .tujuan-item label i { font-size: 18px; }
        .tujuan-item input:checked + label {
            border-color: var(--primary); background: #eff6ff; color: var(--primary);
            box-shadow: 0 4px 10px rgba(37, 99, 235, 0.08);
        }

        .btn-submit {
            width: 100%; background: var(--primary); border: none; border-radius: 14px;
            padding: 16px; font-size: 15px; font-weight: 700; color: #fff;
            transition: 0.3s; box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
            display: flex; align-items: center; justify-content: center; gap: 10px;
            margin-top: 1rem; font-family: 'Plus Jakarta Sans', sans-serif; cursor: pointer;
        }
        .btn-submit:hover { transform: translateY(-2px); background: var(--primary-dark); }

        .btn-home {
            width: 100%; text-decoration: none; display: flex; align-items: center; justify-content: center;
            padding: 13px; border-radius: 14px; border: 1.5px solid #e2e8f0;
            color: #64748b; font-weight: 700; font-size: 14px; transition: 0.3s; margin-top: 10px;
        }
        .btn-home:hover { background: #fff; border-color: var(--primary); color: var(--primary); }

        .section-divider {
            display: flex; align-items: center; gap: 10px; margin: 0.5rem 0 1.25rem;
        }
        .section-divider span {
            font-size: 11px; font-weight: 800; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.8px; white-space: nowrap;
        }
        .section-divider::before, .section-divider::after {
            content: ''; flex: 1; height: 1px; background: #e2e8f0;
        }

        @media (max-width: 992px) {
            body { flex-direction: column; }
            .left-panel {
                width: 100%; position: relative; height: auto;
                padding: 2.5rem 1.5rem 2rem 1.5rem;
                border-bottom-left-radius: 28px; border-bottom-right-radius: 28px;
            }
            .right-panel { width: 100%; margin-left: 0; padding: 2rem 1.2rem; }
            .stat-pills { grid-template-columns: 1fr 1fr; }
            .left-footer { display: none; }
            .tujuan-grid { grid-template-columns: repeat(2, 1fr); }
        }

        @media (max-width: 480px) {
            .tujuan-grid { grid-template-columns: repeat(2, 1fr); }
            .stat-pills { grid-template-columns: 1fr; }
        }

        .left-panel, .form-container { opacity: 0; transform: translateY(30px); }
        .show-animate .left-panel { animation: fadeSlideUp 0.8s ease forwards; }
        .show-animate .form-container { animation: fadeSlideUp 0.8s ease forwards; animation-delay: 0.2s; }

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
           <img src="/BUKU/assets/img/logo.png" alt="Logo">
        </div>
        <div class="brand-text">
            <h5>Dinas Kearsipan & Perpustakaan</h5>
            <p>Kota Bengkulu</p>
        </div>
    </div>

    <div class="left-hero">
        <h1>Selamat Datang,<br>Tamu Kami</h1>
        <p>Silakan isi buku tamu digital kami sebelum memulai kunjungan Anda hari ini.</p>
        
        <div class="stat-pills">
            <div class="stat-pill">
                <i class="bi bi-geo-alt-fill"></i>
                <div>
                    <strong>Lokasi</strong>
                    <span>Jl. Kuala Lempuing, Kota Bengkulu</span>
                </div>
            </div>
            <div class="stat-pill">
                <i class="bi bi-clock-history"></i>
                <div>
                    <strong>Jam Operasional</strong>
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
            <h2>Isi Data Kunjungan</h2>
            <p>Lengkapi formulir di bawah untuk mencatat kehadiran Anda.</p>
        </div>

        <form action="/BUKU/includes/simpan.php" method="POST">

            <!-- IDENTITAS DIRI -->
            <div class="section-divider"><span>Identitas Diri</span></div>

            <div class="field-group">
                <label class="field-label">Nama Lengkap</label>
                <div class="field-wrap">
                    <input type="text" name="nama" class="field-input" placeholder="Masukkan nama Anda" required>
                    <i class="bi bi-person field-icon"></i>
                </div>
            </div>

            <!-- Jenis Kelamin -->
            <div class="field-group">
                <label class="field-label">Jenis Kelamin</label>
                <div class="gender-grid">
                    <div class="gender-item">
                        <input type="radio" name="jenis_kelamin" id="jk1" value="Laki-laki" required>
                        <label for="jk1"><i class="bi bi-gender-male"></i> Laki-laki</label>
                    </div>
                    <div class="gender-item">
                        <input type="radio" name="jenis_kelamin" id="jk2" value="Perempuan">
                        <label for="jk2"><i class="bi bi-gender-female"></i> Perempuan</label>
                    </div>
                </div>
            </div>

   <!-- Pekerjaan -->
<div class="field-group">
    <label class="field-label">Pekerjaan</label>
    <div class="field-wrap">
        <select name="pekerjaan" id="selectPekerjaan" class="field-select" required>
            <option value="" disabled selected>-- Pilih Pekerjaan --</option>
            <option value="Pegawai Negeri">Pegawai Negeri</option>
            <option value="Pegawai Swasta">Pegawai Swasta</option>
            <option value="Peneliti">Peneliti</option>
            <option value="Mahasiswa">Mahasiswa</option>
            <option value="Pelajar">Pelajar</option>
            <option value="Guru">Guru</option>
            <option value="Dosen">Dosen</option>
            <option value="Wirausaha">Wirausaha</option>
            <option value="Pensiunan">Pensiunan</option>
            <option value="TNI/POLRI">TNI/POLRI</option>
            <option value="Lainnya">Lainnya</option> <!-- Tambahkan Opsi Ini -->
        </select>
        <i class="bi bi-briefcase field-icon"></i>
    </div>
    
    <!-- Input tambahan untuk pekerjaan lainnya -->
    <div id="pekerjaanLainnyaContainer" class="mt-3" style="display:none;">
        <div class="field-wrap">
            <input type="text" name="pekerjaan_lainnya" id="inputPekerjaanLainnya" class="field-input" style="padding-left: 20px;" placeholder="Tuliskan pekerjaan Anda...">
        </div>
    </div>
</div>
            <!-- Pendidikan Terakhir -->
            <div class="field-group">
                <label class="field-label">Pendidikan Terakhir</label>
                <div class="field-wrap">
                    <select name="pendidikan" class="field-select" required>
                        <option value="" disabled selected>-- Pilih Pendidikan --</option>
                        <option value="SD">SD</option>
                        <option value="SMP">SMP</option>
                        <option value="SMA/SMK">SMA/SMK</option>
                        <option value="D1">D1</option>
                        <option value="D2">D2</option>
                        <option value="D3">D3</option>
                        <option value="S1">S1</option>
                        <option value="S2">S2</option>
                        <option value="S3">S3</option>
                    </select>
                    <i class="bi bi-mortarboard field-icon"></i>
                </div>
            </div>

            <!-- ASAL & ALAMAT -->
            <div class="section-divider"><span>Asal & Alamat</span></div>

            <div class="field-group">
                <label class="field-label">Asal Instansi / Lembaga</label>
                <div class="field-wrap">
                    <input type="text" name="asal" class="field-input" placeholder="Tulis Instansi / Lembaga Anda" required>
                    <i class="bi bi-building field-icon"></i>
                </div>
            </div>

            <div class="field-group">
                <label class="field-label">Alamat</label>
                <div class="field-wrap">
                    <input type="text" name="alamat" class="field-input" placeholder="Jalan, Kelurahan, Kota" required>
                    <i class="bi bi-map field-icon"></i>
                </div>
            </div>

            <!-- TUJUAN KUNJUNGAN -->
            <div class="section-divider"><span>Tujuan Kunjungan</span></div>

            <div class="field-group">
                <label class="field-label">Tujuan Kunjungan</label>
                <div class="tujuan-grid">
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t1" value="Membaca Buku" required>
                        <label for="t1"><i class="bi bi-book"></i> Membaca</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t2" value="Penelitian Arsip">
                        <label for="t2"><i class="bi bi-search"></i> Penelitian</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t3" value="Peminjaman">
                        <label for="t3"><i class="bi bi-arrow-repeat"></i> Pinjam/Kembali</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t4" value="Studi Banding">
                        <label for="t4"><i class="bi bi-people"></i> Studi Banding</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t5" value="Kunjungan Kerja">
                        <label for="t5"><i class="bi bi-briefcase"></i> Kunjungan Kerja</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t6" value="Konsultasi">
                        <label for="t6"><i class="bi bi-chat-dots"></i> Konsultasi</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t7" value="Donasi Buku">
                        <label for="t7"><i class="bi bi-gift"></i> Donasi Buku</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t8" value="Tugas Sekolah">
                        <label for="t8"><i class="bi bi-pencil"></i> Tugas Sekolah</label>
                    </div>
                    <div class="tujuan-item">
                        <input type="radio" name="tujuan" id="t9" value="Lainnya">
                        <label for="t9"><i class="bi bi-three-dots"></i> Lainnya</label>
                    </div>
                </div>

                <div id="lainnyaContainer" class="mt-3" style="display:none;">
                    <div class="field-wrap">
                        <input type="text" name="tujuan_lainnya" id="inputLainnya" class="field-input" style="padding-left: 20px;" placeholder="Tuliskan tujuan lainnya...">
                    </div>
                </div>
            </div>

            <button type="submit" class="btn-submit">
                Konfirmasi Kehadiran <i class="bi bi-send-fill"></i>
            </button>

            <a href="index.php" class="btn-home">
                <i class="bi bi-house-door me-2"></i> Kembali ke Beranda
            </a>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>


<script>
    // --- LOGIKA TUJUAN (YANG SUDAH ADA) ---
    const radios = document.querySelectorAll('input[name="tujuan"]');
    const containerLainnya = document.getElementById('lainnyaContainer');
    const inputLainnya = document.getElementById('inputLainnya');

    radios.forEach(radio => {
        radio.addEventListener('change', () => {
            if (radio.id === 't9') {
                containerLainnya.style.display = 'block';
                inputLainnya.required = true;
            } else {
                containerLainnya.style.display = 'none';
                inputLainnya.required = false;
                inputLainnya.value = '';
            }
        });
    });
    
    // --- TAMBAHAN LOGIKA PEKERJAAN (BARU) ---
    const selectPekerjaan = document.getElementById('selectPekerjaan');
    const containerPekerjaanLainnya = document.getElementById('pekerjaanLainnyaContainer');
    const inputPekerjaanLainnya = document.getElementById('inputPekerjaanLainnya');

    if (selectPekerjaan) {
        selectPekerjaan.addEventListener('change', function() {
            if (this.value === 'Lainnya') {
                containerPekerjaanLainnya.style.display = 'block';
                inputPekerjaanLainnya.required = true;
                inputPekerjaanLainnya.focus();
            } else {
                containerPekerjaanLainnya.style.display = 'none';
                inputPekerjaanLainnya.required = false;
                inputPekerjaanLainnya.value = '';
            }
        });
    }

    // --- ANIMASI LOADING ---
    window.addEventListener('load', function() {
        document.body.classList.add('show-animate');
    });
</script>


<?php if(isset($_SESSION['pesan'])): ?>
<script>
    Swal.fire({ icon: 'success', title: 'Berhasil!', text: '<?= $_SESSION['pesan'] ?>', confirmButtonColor: '#2563eb' });
</script>
<?php unset($_SESSION['pesan']); endif; ?>
</body>
</html>