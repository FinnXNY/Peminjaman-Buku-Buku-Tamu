# 📚 Sistem Buku Tamu Digital
### Dinas Kearsipan & Perpustakaan 

![PHP](https://img.shields.io/badge/PHP-8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-MariaDB_10.4-4479A1?style=flat-square&logo=mysql&logoColor=white)
![Bootstrap](https://img.shields.io/badge/Bootstrap-5.3-7952B3?style=flat-square&logo=bootstrap&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green?style=flat-square)

Aplikasi web berbasis PHP untuk mengelola data kunjungan tamu, peminjaman buku, dan statistik pengunjung secara digital di lingkungan Dinas Kearsipan & Perpustakaan

---

## 🖥️ Tampilan Aplikasi

> Halaman utama menampilkan form buku tamu digital dengan desain modern menggunakan Bootstrap 5 dan animasi UI yang responsif.

---

## ✨ Fitur Utama

- **Buku Tamu Digital** — Pengunjung dapat mengisi data kunjungan secara mandiri melalui form digital
- **Manajemen Data Tamu** — Admin dapat melihat, mencari, memfilter, mengedit, dan menghapus data tamu
- **Peminjaman Buku** — Pencatatan peminjaman buku oleh pengunjung beserta status pengembalian
- **Dashboard Statistik** — Visualisasi data kunjungan: total tamu, tamu hari ini, tujuan kunjungan terpopuler
- **Export Data** — Export data tamu dan peminjaman dalam format Excel
- **Autentikasi Admin** — Sistem login dengan password terenkripsi (bcrypt)
- **Navigasi Responsif** — Tampilan optimal di desktop maupun perangkat mobile

---

## 🗂️ Struktur Direktori

```
BUKU/
├── index.php                  # Entry point (redirect ke public/)
├── bukutamu_db.sql            # File database (import ke phpMyAdmin)
│
├── public/                    # Halaman yang dapat diakses publik
│   ├── index.php              # Halaman utama / landing page
│   ├── buku_tamu.php          # Form isi buku tamu
│   ├── login.php              # Halaman login admin
│   └── export.php             # Export data ke Excel
│
├── admin/                     # Halaman khusus admin (butuh login)
│   ├── dashboard.php          # Dashboard utama & manajemen data tamu
│   ├── peminjaman.php         # Manajemen peminjaman buku
│   ├── statistics.php         # Halaman statistik & grafik
│   ├── generate_admin.php     # Generator akun admin (sekali pakai)
│   └── logout.php             # Proses logout
│
├── includes/                  # Komponen/modul backend
│   ├── koneksi.php            # Konfigurasi koneksi database
│   ├── Navigasi.php           # Komponen navigasi sidebar
│   ├── simpan.php             # Proses simpan data tamu
│   └── hapus.php              # Proses hapus data tamu
│
└── assets/                    # Aset statis
    ├── css/
    │   ├── style.css          # Stylesheet utama
    │   ├── index.css
    │   ├── buku_tamu.css
    │   ├── login.css
    │   ├── peminjaman.css
    │   ├── dasboard.css
    │   └── statistic.css
    └── img/
        └── logo.png           # Logo instansi
```

---

## ⚙️ Teknologi

| Komponen | Detail |
|---|---|
| Backend | PHP 8.2 |
| Database | MariaDB 10.4 / MySQL |
| Frontend | Bootstrap 5.3, Bootstrap Icons |
| Font | Plus Jakarta Sans (Google Fonts) |
| Server Lokal | XAMPP / Laragon |

---

## 🚀 Cara Instalasi

### Prasyarat
- XAMPP / Laragon / sejenisnya (PHP 8.x + MySQL/MariaDB)
- Browser modern

### Langkah-langkah

**1. Clone atau download repositori ini**
```bash
git clone https://github.com/username/buku-tamu-diskerpus.git](https://github.com/FinnXNY/Peminjaman-Buku-Buku-Tamu.git
```
Atau ekstrak file ZIP ke folder `htdocs` (XAMPP) atau `www` (Laragon).

**2. Letakkan folder di direktori server**
```
C:/xampp/htdocs/BUKU/
```

**3. Import database**
- Buka `http://localhost/phpmyadmin`
- Buat database baru bernama `BUKU`
- Klik **Import** → pilih file `bukutamu_db.sql` → klik **Go**

**4. Sesuaikan konfigurasi koneksi** (jika perlu)

Edit file `includes/koneksi.php`:
```php
$host = "localhost";
$user = "root";
$pass = "";        // Sesuaikan password MySQL Anda
$db   = "BUKU";
```

**5. Jalankan aplikasi**

Buka browser dan akses:
```
http://localhost/BUKU/
```

---

## 🔐 Akun Default

| Role | Username | Password |
|---|---|---|
| Admin | `admin` | `admin123` |

> ⚠️ **Penting:** Segera ganti password default setelah login pertama kali demi keamanan sistem.

---

## 📊 Struktur Database

### Tabel `tamu`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT (PK, Auto) | ID unik tamu |
| `nama` | VARCHAR | Nama pengunjung |
| `jenis_kelamin` | VARCHAR | Laki-laki / Perempuan |
| `pekerjaan` | VARCHAR | Pekerjaan pengunjung |
| `pendidikan` | VARCHAR | Tingkat pendidikan |
| `instansi` | VARCHAR | Asal instansi/sekolah |
| `alamat` | VARCHAR | Alamat pengunjung |
| `tujuan` | VARCHAR | Tujuan kunjungan |
| `tanggal` | DATETIME | Waktu kunjungan |

### Tabel `peminjaman`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT (PK, Auto) | ID peminjaman |
| `nama_peminjam` | VARCHAR | Nama peminjam |
| `no_hp` | VARCHAR | Nomor HP |
| `judul_buku` | VARCHAR | Judul buku yang dipinjam |
| `pengarang` | VARCHAR | Nama pengarang |
| `status` | VARCHAR | Dipinjam / Dikembalikan |

### Tabel `admin`
| Kolom | Tipe | Keterangan |
|---|---|---|
| `id` | INT (PK, Auto) | ID admin |
| `username` | VARCHAR (Unique) | Username login |
| `password` | VARCHAR | Password (hash bcrypt) |

---

## 📌 Catatan Pengembangan

- Pastikan file `generate_admin.php` dihapus atau dinonaktifkan setelah akun admin dibuat
- Aplikasi ini ditujukan untuk penggunaan di jaringan lokal (intranet) instansi
- Untuk deployment ke server publik, disarankan menambahkan proteksi CSRF dan validasi input yang lebih ketat

---

## 📄 Lisensi

Proyek ini dibuat untuk keperluan internal **Dinas Kearsipan & Perpustakaan Kota Bengkulu**.  
Bebas digunakan dan dimodifikasi untuk kebutuhan instansi pemerintah.

---

> Dibuat dengan ❤️ untuk digitalisasi layanan perpustakaan publik Kota Bengkulu.
