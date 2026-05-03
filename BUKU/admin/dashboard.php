<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

// Cek Login
if (!isset($_SESSION['admin_id'])) { 
    header("Location: ../login.php"); 
    exit; 
}

// --- LOGIKA PROSES EDIT ---
if (isset($_POST['update_tamu'])) {
    $id_edit = $_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama']);
    $asal = $conn->real_escape_string($_POST['asal']);
    $jenis_kelamin = $conn->real_escape_string($_POST['jenis_kelamin']);
    $pekerjaan = $conn->real_escape_string($_POST['pekerjaan']);
    $pendidikan = $conn->real_escape_string($_POST['pendidikan']);
    
    $tujuan = $_POST['tujuan'];
    if ($tujuan == "Lainnya" && !empty($_POST['tujuan_manual'])) {
        $tujuan = $conn->real_escape_string($_POST['tujuan_manual']);
    } else {
        $tujuan = $conn->real_escape_string($tujuan);
    }

    $q_update = "UPDATE tamu SET nama='$nama', asal='$asal', tujuan='$tujuan', jenis_kelamin='$jenis_kelamin', pekerjaan='$pekerjaan', pendidikan='$pendidikan' WHERE id='$id_edit'";
    if ($conn->query($q_update)) {
        $_SESSION['sukses_edit'] = "Data tamu berhasil diperbarui!";
        header("Location: /BUKU/admin/dashboard.php");
        exit;
    }
}

// --- LOGIKA FILTER & PENCARIAN ---
$search = $_GET['search'] ?? '';
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

$query = "SELECT * FROM tamu WHERE 1=1 ";
if ($search) {
    $query .= "AND (nama LIKE '%$search%' OR asal LIKE '%$search%' OR tujuan LIKE '%$search%') ";
}
if ($tgl_awal && $tgl_akhir) {
    $query .= "AND DATE(tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir' ";
} elseif ($tgl_awal) {
    $query .= "AND DATE(tanggal) >= '$tgl_awal' ";
} elseif ($tgl_akhir) {
    $query .= "AND DATE(tanggal) <= '$tgl_akhir' ";
}
$query .= "ORDER BY tanggal DESC";
$result = $conn->query($query);

// --- Statistics ---
$total_tampil = $result ? $result->num_rows : 0;
$q_hari_ini   = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE DATE(tanggal) = CURDATE()");
$hari_ini     = $q_hari_ini ? ($q_hari_ini->fetch_assoc()['jml'] ?? 0) : 0;
$q_total      = $conn->query("SELECT COUNT(*) as jml FROM tamu");
$total_semua  = $q_total ? ($q_total->fetch_assoc()['jml'] ?? 0) : 0;
$q_populer    = $conn->query("SELECT tujuan, COUNT(*) as jml FROM tamu GROUP BY tujuan ORDER BY jml DESC LIMIT 1");
$populer      = ($q_populer && $q_populer->num_rows > 0) ? $q_populer->fetch_assoc()['tujuan'] : "-";

// Variabel untuk Navigasi
$halaman_aktif = 'dashboard';
$judul_mobile  = 'DKP <br> Buku Tamu';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | Dinas Kearsipan Dan Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/BUKU/assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/Navigasi.php'; ?>

<div class="main">
    <header class="mb-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h2 class="fw-bold m-0 text-dark" style="letter-spacing:-.02em;">Dashboard Admin</h2>
            <p class="text-muted small m-0 mt-1">Ringkasan data kunjungan tamu Dinas Kearsipan Dan Perpustakaan Kota Bengkulu.</p>
        </div>
    </header>

    <!-- STATISTIC CARDS SECTION -->
    <div class="row g-3 mb-4">
        <!-- Card: Data Terfilter -->
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-card-primary h-100">
                <i class="bi bi-funnel stat-icon-bg"></i>
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div>
                        <div class="stat-label text-white-50">Data Terfilter</div>
                        <div class="stat-value text-white"><?= number_format($total_tampil) ?></div>
                    </div>
                </div>
                <div class="stat-trend text-white-50">
                    <i class="bi bi-info-circle"></i> Berdasarkan pencarian
                </div>
            </div>
        </div>

        <!-- Card: Hari Ini -->
        <div class="col-6 col-lg-3">
            <div class="stat-card h-100" style="border-left: 5px solid var(--primary-light) !important;">
                <i class="bi bi-calendar3 stat-icon-bg" style="color: var(--primary);"></i>
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div>
                        <div class="stat-label text-muted">Hari Ini</div>
                        <div class="stat-value" style="color:var(--primary);"><?= number_format($hari_ini) ?></div>
                    </div>
                </div>
                <div class="stat-trend text-primary">
                    <i class="bi bi-graph-up"></i> Real-time hari ini
                </div>
            </div>
        </div>

        <!-- Card: Total Tamu -->
        <div class="col-6 col-lg-3">
            <div class="stat-card h-100" style="border-left: 5px solid #2e7d32 !important;">
                <i class="bi bi-people stat-icon-bg" style="color: #2e7d32;"></i>
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div>
                        <div class="stat-label text-muted">Total Tamu</div>
                        <div class="stat-value" style="color:#2e7d32;"><?= number_format($total_semua) ?></div>
                    </div>
                </div>
                <div class="stat-trend" style="color: #2e7d32;">
                    <i class="bi bi-check-all"></i> Seluruh database
                </div>
            </div>
        </div>

        <!-- Card: Terpopuler -->
        <div class="col-6 col-lg-3">
            <div class="stat-card h-100" style="border-left: 5px solid #e65100 !important;">
                <i class="bi bi-trophy stat-icon-bg" style="color: #e65100;"></i>
                <div class="d-flex justify-content-between align-items-start position-relative">
                    <div style="overflow:hidden; flex:1;">
                        <div class="stat-label text-muted">Tujuan Terpopuler</div>
                        <div class="stat-value-sm text-truncate" style="color:#e65100;" title="<?= htmlspecialchars($populer) ?>">
                            <?= htmlspecialchars($populer) ?>
                        </div>
                    </div>
                </div>
                <div class="stat-trend" style="color: #e65100;">
                    <i class="bi bi-star-fill"></i> Paling sering dipilih
                </div>
            </div>
        </div>
    </div>

    <!-- DIV BENTO (SEARCH, FILTER & EXPORT) -->
    <div class="bento mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="small fw-bold text-muted mb-2">Pencarian Cepat</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control form-custom bg-light border-0" placeholder="Cari Nama/Asal/Tujuan..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-2">Dari Tanggal</label>
                <input type="date" name="tgl_awal" class="form-control form-custom" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-2">Sampai Tanggal</label>
                <input type="date" name="tgl_akhir" class="form-control form-custom" value="<?= $tgl_akhir ?>">
            </div>
            <div class="col-12 col-md-5">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 shadow-sm" style="border-radius:12px; height:42px;">
                        <i class="bi bi-filter"></i>
                    </button>
                    <a href="dashboard.php" class="btn btn-light border shadow-sm px-3 d-flex align-items-center" style="border-radius:12px; height:42px;">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    <a href="/BUKU/public/export.php?type=tamu&search=<?= urlencode($search) ?>&tgl_awal=<?= urlencode($tgl_awal) ?>&tgl_akhir=<?= urlencode($tgl_akhir) ?>"
                       class="btn btn-success fw-bold px-4 shadow-sm d-flex align-items-center flex-grow-1 justify-content-center" style="border-radius:12px; height:42px;">
                        <i class="bi bi-file-earmark-excel me-2"></i> Export Excel
                    </a>
                </div>
            </div>
        </form>
    </div>

    <div class="table-res">
        <div class="table-responsive">
            <table class="table table-hover m-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px;">No</th>
                        <th>Nama Tamu</th>
                        <th>JK</th>
                        <th>Pekerjaan</th>
                        <th>Pendidikan</th>
                        <th>Asal / Instansi</th>
                        <th>Keperluan</th>
                        <th>Waktu Kunjungan</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if($result && $result->num_rows > 0): $no = 1; while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="ps-4 py-3 text-muted fw-bold"><?= $no++ ?>.</td>
                        <td class="py-3"><div class="fw-bold text-dark"><?= htmlspecialchars($row['nama']) ?></div></td>
                        <td class="py-3 small text-muted"><?= htmlspecialchars($row['jenis_kelamin'] ?? '-') ?></td>
                        <td class="py-3 small text-muted"><?= htmlspecialchars($row['pekerjaan'] ?? '-') ?></td>
                        <td class="py-3 small text-muted"><?= htmlspecialchars($row['pendidikan'] ?? '-') ?></td>
                        <td class="py-3 text-muted"><?= htmlspecialchars($row['asal']) ?></td>
                        <td class="py-3"><span class="badge-pill"><?= htmlspecialchars($row['tujuan']) ?></span></td>
                        <td class="py-3 small">
                            <div class="fw-bold"><?= date('d/m/Y', strtotime($row['tanggal'])) ?></div>
                            <div class="text-muted"><?= date('H:i', strtotime($row['tanggal'])) ?> WIB</div>
                        </td>
                        <td class="text-center pe-4 py-3">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button"
                                    class="btn-edit d-flex align-items-center justify-content-center gap-1 px-2"
                                    data-bs-toggle="modal" data-bs-target="#modalEdit"
                                    data-id="<?= $row['id'] ?>"
                                    data-nama="<?= $row['nama'] ?>"
                                    data-asal="<?= $row['asal'] ?>"
                                    data-tujuan="<?= $row['tujuan'] ?>"
                                    data-jenis_kelamin="<?= $row['jenis_kelamin'] ?>"
                                    data-pekerjaan="<?= $row['pekerjaan'] ?>"
                                    data-pendidikan="<?= $row['pendidikan'] ?>">
                                    <i class="bi bi-pencil-square"></i>
                                    <span style="font-size:12px;">Edit</span>
                                </button>
                                <a href="/BUKU/includes/hapus.php?id=<?= $row['id'] ?>"
                                    class="btn-del d-inline-flex align-items-center justify-content-center gap-1 px-2"
                                    onclick="konfirmasiHapus(event, this.href)">
                                    <i class="bi bi-trash"></i>
                                    <span style="font-size:12px;">Hapus</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted">Tidak ada data untuk ditampilkan.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="footer-admin">
        <p class="text-muted small m-0">&copy; <?= date('Y') ?> <strong>Dinas Kearsipan Dan Perpustakaan Kota Bengkulu</strong>.</p>
    </footer>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow">
            <div class="modal-header border-0 shadow-sm p-4">
                <h5 class="fw-bold m-0">Edit Data Tamu</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="" method="POST">
                <div class="modal-body p-4 pt-0">
                    <input type="hidden" name="id" id="edit-id">
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Nama Lengkap</label>
                        <input type="text" name="nama" id="edit-nama" class="form-control form-custom bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Jenis Kelamin</label>
                        <select name="jenis_kelamin" id="edit-jenis_kelamin" class="form-select form-custom bg-light" required>
                            <option value="">Pilih...</option>
                            <option value="Laki-Laki">Laki-Laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Pekerjaan</label>
                        <input type="text" name="pekerjaan" id="edit-pekerjaan" class="form-control form-custom bg-light">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Pendidikan</label>
                        <input type="text" name="pendidikan" id="edit-pendidikan" class="form-control form-custom bg-light">
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Asal / Instansi</label>
                        <input type="text" name="asal" id="edit-asal" class="form-control form-custom bg-light" required>
                    </div>
                    <div class="mb-3">
                        <label class="small fw-bold text-muted mb-2">Keperluan</label>
                        <select name="tujuan" id="editTujuanSelect"
                            class="form-select form-custom bg-light tujuan-default"
                            required onchange="updateClassTujuan(); checkLainnyaEdit()">
                            <option value="Membaca Buku">Membaca Buku</option>
                            <option value="Penelitian Arsip">Penelitian Arsip</option>
                            <option value="Peminjaman">Peminjaman</option>
                            <option value="Studi Banding">Studi Banding</option>
                            <option value="Kunjungan Kerja">Kunjungan Kerja</option>
                            <option value="Konsultasi">Konsultasi</option>
                            <option value="Donasi Buku">Donasi Buku</option>
                            <option value="Tugas Sekolah">Tugas Sekolah</option>
                            <option value="Lainnya">Lainnya</option>
                        </select>
                    </div>
                    <div class="mb-3" id="inputLainnyaContainerEdit" style="display:none;">
                        <input type="text" name="tujuan_manual" id="editTujuanLainnya" class="form-control form-custom" placeholder="Tujuan lainnya...">
                    </div>
                </div>
                <div class="modal-footer border-0 p-4 pt-0">
                    <button type="submit" name="update_tamu" class="btn btn-primary w-100 fw-bold py-3 shadow" style="border-radius:12px;">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
function updateClassTujuan() {
    const select = document.getElementById('editTujuanSelect');
    select.classList.remove('tujuan-buku', 'tujuan-arsip', 'tujuan-pinjam', 'tujuan-studi', 'tujuan-lain');
    switch (select.value) {
        case 'Membaca Buku': select.classList.add('tujuan-buku'); break;
        case 'Penelitian Arsip': select.classList.add('tujuan-arsip'); break;
        case 'Peminjaman/Pengembalian': select.classList.add('tujuan-pinjam'); break;
        case 'Studi Banding': select.classList.add('tujuan-studi'); break;
        default: select.classList.add('tujuan-lain');
    }
}

function checkLainnyaEdit() {
    const select = document.getElementById('editTujuanSelect');
    const container = document.getElementById('inputLainnyaContainerEdit');
    container.style.display = (select.value === 'Lainnya') ? 'block' : 'none';
}

const modalEdit = document.getElementById('modalEdit');
modalEdit.addEventListener('show.bs.modal', function(event) {
    const btn = event.relatedTarget;
    document.getElementById('edit-id').value = btn.getAttribute('data-id');
    document.getElementById('edit-nama').value = btn.getAttribute('data-nama');
    document.getElementById('edit-asal').value = btn.getAttribute('data-asal');
    document.getElementById('edit-jenis_kelamin').value = btn.getAttribute('data-jenis_kelamin') || '';
    document.getElementById('edit-pekerjaan').value = btn.getAttribute('data-pekerjaan') || '';
    document.getElementById('edit-pendidikan').value = btn.getAttribute('data-pendidikan') || '';

    const tujuan = btn.getAttribute('data-tujuan');
    const select = document.getElementById('editTujuanSelect');
    select.value = tujuan;

    if (select.selectedIndex === -1) {
        select.value = 'Lainnya';
        document.getElementById('editTujuanLainnya').value = tujuan;
        document.getElementById('inputLainnyaContainerEdit').style.display = 'block';
    } else {
        document.getElementById('inputLainnyaContainerEdit').style.display = 'none';
    }
    updateClassTujuan();
});

function konfirmasiHapus(event, url) {
    event.preventDefault();
    Swal.fire({
        title: 'Hapus Data?',
        text: "Data tidak bisa dikembalikan!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#d33',
        confirmButtonText: 'Ya, Hapus!'
    }).then((result) => { if (result.isConfirmed) window.location.href = url; });
}
</script>

<?php if(isset($_SESSION['sukses_edit'])): ?>
<script>Swal.fire({ icon:'success', title:'Berhasil!', text:'<?= $_SESSION['sukses_edit'] ?>', timer:2000, showConfirmButton:false });</script>
<?php unset($_SESSION['sukses_edit']); endif; ?>

<script>
window.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => { document.body.classList.add('show-animate'); }, 100);
});
</script>
</body>
</html>
