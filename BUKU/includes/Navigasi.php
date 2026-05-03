<?php
/**
 * Navigasi.php - Komponen Navigasi Admin
 * Dinas Kearsipan Dan Perpustakaan Kota Bengkulu
 *
 * Cara penggunaan:
 *   $halaman_aktif = 'dashboard'; // atau 'statistics' atau 'peminjaman'
 *   $judul_mobile  = 'DKP <br> Buku Tamu'; // judul yang tampil di mobile navbar
 *   require_once __DIR__ . '/../includes/Navigasi.php';
 */
?>

<!-- Overlay (untuk menutup sidebar di mobile) -->
<div class="sidebar-overlay" id="overlay" onclick="toggleSidebar()"></div>

<!-- Mobile Navbar -->
<div class="mobile-nav">
    <div class="d-flex align-items-center">
        <div class="p-2 rounded-2 me-2 shadow-sm"
             style="background:var(--gradient);width:35px;height:35px;display:flex;align-items:center;justify-content:center;">
            <img src="/BUKU/assets/img/logo.png" style="height:28px;">
        </div>
        <h5 class="fw-bold m-0" style="color:var(--primary);">
            <?= isset($judul_mobile) ? $judul_mobile : 'DKP <br> Buku Tamu' ?>
        </h5>
    </div>
    <button class="btn btn-white border shadow-sm" onclick="toggleSidebar()">
        <i class="bi bi-list"></i>
    </button>
</div>

<!-- Sidebar -->
<div class="sidebar" id="sidebar">
    <div class="d-flex align-items-center mb-5 px-2">
        <div class="p-2 rounded-3 me-2 shadow-sm" style="background:var(--gradient)">
            <img src="/BUKU/assets/img/logo.png" style="height:40px;">
        </div>
        <h4 class="fw-bold m-0" style="color:var(--primary);">
            <?= isset($judul_mobile) ? $judul_mobile : 'DKP <br> Buku Tamu' ?>
        </h4>
    </div>

    <nav>
        <a href="/BUKU/admin/dashboard.php"
           class="nav-link <?= (isset($halaman_aktif) && $halaman_aktif === 'dashboard') ? 'active' : '' ?>">
            <i class="bi bi-speedometer2 me-2"></i> Dashboard
        </a>

        <a href="/BUKU/admin/statistics.php"
           class="nav-link <?= (isset($halaman_aktif) && $halaman_aktif === 'statistics') ? 'active' : '' ?>">
            <i class="bi bi-bar-chart-line-fill me-2"></i> Statistics
        </a>

        <a href="/BUKU/admin/peminjaman.php"
           class="nav-link <?= (isset($halaman_aktif) && $halaman_aktif === 'peminjaman') ? 'active' : '' ?>">
            <i class="bi bi-journal-bookmark-fill me-2"></i> Peminjaman Buku
        </a>

        <a href="/BUKU/admin/logout.php" class="nav-link text-danger">
            <i class="bi bi-box-arrow-left me-2"></i> Logout
        </a>
    </nav>
</div>

<!-- Script Toggle Sidebar -->
<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('active');
    document.getElementById('overlay').classList.toggle('active');
}
</script>
