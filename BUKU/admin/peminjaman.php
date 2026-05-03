<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

// Cek Login
if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- LOGIKA FILTER & PENCARIAN ---
$search = $_GET['search'] ?? '';
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

// --- PROSES TAMBAH PEMINJAMAN ---
if (isset($_POST['tambah_pinjam'])) {
    $nama = $conn->real_escape_string($_POST['nama_peminjam']);
    $nohp = $conn->real_escape_string($_POST['no_hp']);
    $juduls = $_POST['judul_buku'];
    $pengarangs = $_POST['pengarang'];

    $sukses = 0;
    foreach ($juduls as $key => $j) {
        $judul = $conn->real_escape_string($j);
        $pengarang = $conn->real_escape_string($pengarangs[$key]);
        if (!empty($judul)) {
            $q_insert = "INSERT INTO peminjaman (nama_peminjam, no_hp, judul_buku, pengarang, status) 
                         VALUES ('$nama', '$nohp', '$judul', '$pengarang', 'Dipinjam')";
            if ($conn->query($q_insert)) { $sukses++; }
        }
    }
    if ($sukses > 0) {
        $_SESSION['msg'] = ['type' => 'success', 'title' => 'Berhasil!', 'text' => "$sukses data buku berhasil ditambahkan."];
        header("Location: peminjaman.php"); exit;
    }
}

// --- PROSES UPDATE DATA (EDIT) ---
if (isset($_POST['update_pinjam'])) {
    $id_edit = $_POST['id'];
    $nama = $conn->real_escape_string($_POST['nama_peminjam']);
    $nohp = $conn->real_escape_string($_POST['no_hp']);
    $judul = $conn->real_escape_string($_POST['judul_buku']);
    $pengarang = $conn->real_escape_string($_POST['pengarang']);

    $q_update = "UPDATE peminjaman SET nama_peminjam='$nama', no_hp='$nohp', judul_buku='$judul', pengarang='$pengarang' WHERE id='$id_edit'";
    if ($conn->query($q_update)) {
        $_SESSION['msg'] = ['type' => 'success', 'title' => 'Updated!', 'text' => 'Data peminjaman berhasil diperbarui.'];
        header("Location: peminjaman.php"); exit;
    }
}

// --- PROSES PENGEMBALIAN BUKU ---
if (isset($_GET['kembali'])) {
    $id_kembali = $_GET['kembali'];
    if($conn->query("UPDATE peminjaman SET status='Dikembalikan', tanggal_kembali=NOW() WHERE id='$id_kembali'")) {
        $_SESSION['msg'] = ['type' => 'success', 'title' => 'Berhasil!', 'text' => 'Buku telah dikembalikan ke perpustakaan.'];
    }
    header("Location: peminjaman.php"); exit;
}

// --- QUERY DATA ---
$query = "SELECT * FROM peminjaman WHERE 1=1 ";
if ($search) {
    $query .= "AND (nama_peminjam LIKE '%$search%' OR judul_buku LIKE '%$search%') ";
}
if ($tgl_awal && $tgl_akhir) {
    $query .= "AND DATE(tanggal_pinjam) BETWEEN '$tgl_awal' AND '$tgl_akhir' ";
}
$query .= "ORDER BY tanggal_pinjam DESC";
$result = $conn->query($query);

// --- Statistics ---
$total_semua    = $conn->query("SELECT COUNT(*) as jml FROM peminjaman")->fetch_assoc()['jml'];
$total_dipinjam = $conn->query("SELECT COUNT(*) as jml FROM peminjaman WHERE status='Dipinjam'")->fetch_assoc()['jml'];
$total_kembali  = $conn->query("SELECT COUNT(*) as jml FROM peminjaman WHERE status='Dikembalikan'")->fetch_assoc()['jml'];

// Variabel untuk Navigasi
$halaman_aktif = 'peminjaman';
$judul_mobile  = 'Peminjaman <br> Buku';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Peminjaman Buku | Dinas Kearsipan Dan Perpustakaan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="/BUKU/assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/Navigasi.php'; ?>

<div class="main">
    <header class="mb-4">
        <h2 class="fw-bold m-0 text-dark" style="letter-spacing:-.02em;">Data Peminjaman</h2>
        <p class="text-muted small m-0 mt-1">Kelola daftar buku yang sedang dipinjam dan riwayat pengembalian.</p>
    </header>

    <!-- STATISTIC CARDS SECTION -->
    <div class="row g-4 mb-4">
        <!-- Total Transaksi -->
        <div class="col-12 col-md-4">
            <div class="stat-card h-100" style="border-left: 5px solid var(--primary) !important;">
                <i class="bi bi-journal-text stat-icon-bg" style="color: var(--primary);"></i>
                <div class="stat-content">
                    <div>
                        <div class="stat-label text-muted">Total Transaksi</div>
                        <div class="stat-value" style="color: var(--primary);"><?= number_format($total_semua) ?></div>
                    </div>
                </div>
                <div class="stat-trend text-primary">
                    <i class="bi bi-database-fill"></i> Data Keseluruhan
                </div>
            </div>
        </div>

        <!-- Sedang Dipinjam -->
        <div class="col-12 col-md-4">
            <div class="stat-card h-100" style="border-left: 5px solid #fb8c00 !important;">
                <i class="bi bi-clock-history stat-icon-bg" style="color: #fb8c00;"></i>
                <div class="stat-content">
                    <div>
                        <div class="stat-label text-muted">Sedang Dipinjam</div>
                        <div class="stat-value" style="color: #fb8c00;"><?= number_format($total_dipinjam) ?></div>
                    </div>
                </div>
                <div class="stat-trend" style="color: #e65100;">
                    <i class="bi bi-arrow-repeat"></i> Status Aktif
                </div>
            </div>
        </div>

        <!-- Sudah Kembali -->
        <div class="col-12 col-md-4">
            <div class="stat-card h-100" style="border-left: 5px solid #43a047 !important;">
                <i class="bi bi-check2-all stat-icon-bg" style="color: #43a047;"></i>
                <div class="stat-content">
                    <div>
                        <div class="stat-label text-muted">Sudah Kembali</div>
                        <div class="stat-value" style="color: #43a047;"><?= number_format($total_kembali) ?></div>
                    </div>
                </div>
                <div class="stat-trend" style="color: #2e7d32;">
                    <i class="bi bi-shield-fill-check"></i> Selesai Diproses
                </div>
            </div>
        </div>
    </div>

    <div class="bento mb-4">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-12 col-md-3">
                <label class="small fw-bold text-muted mb-2">Cari Data</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control bg-light border-0" style="border-radius:0 12px 12px 0;" placeholder="Nama / Judul..." value="<?= htmlspecialchars($search) ?>">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-2">Mulai</label>
                <input type="date" name="tgl_awal" class="form-control" style="border-radius:12px;" value="<?= $tgl_awal ?>">
            </div>
            <div class="col-6 col-md-2">
                <label class="small fw-bold text-muted mb-2">Selesai</label>
                <input type="date" name="tgl_akhir" class="form-control" style="border-radius:12px;" value="<?= $tgl_akhir ?>">
            </div>
            <div class="col-12 col-md-5">
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-3 shadow-sm" style="border-radius:12px; height:42px;" title="Filter">
                        <i class="bi bi-filter"></i>
                    </button>
                    <a href="peminjaman.php" class="btn btn-light px-3 shadow-sm border" style="border-radius:12px; height:42px; display:flex; align-items:center;" title="Reset Filter">
                        <i class="bi bi-arrow-clockwise"></i>
                    </a>
                    <a href="/BUKU/public/export.php?type=pinjam&search=<?= urlencode($search) ?>&tgl_awal=<?= urlencode($tgl_awal) ?>&tgl_akhir=<?= urlencode($tgl_akhir) ?>"
                       class="btn btn-success fw-bold flex-grow-1 shadow-sm d-flex align-items-center justify-content-center" style="border-radius:12px; height:42px;">
                        <i class="bi bi-file-earmark-excel me-2"></i> Export
                    </a>
                    <button type="button" class="btn btn-primary fw-bold flex-grow-1 shadow-sm" style="border-radius:12px; height:42px;" data-bs-toggle="modal" data-bs-target="#modalPinjam">
                        <i class="bi bi-plus-lg me-1"></i> Tambah
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="table-res">
        <div class="table-responsive">
            <table class="table table-hover align-middle m-0">
                <thead>
                    <tr>
                        <th class="ps-4" style="width:50px;">No</th>
                        <th>Peminjam</th>
                        <th>Buku & Pengarang</th>
                        <th>Tgl Pinjam</th>
                        <th>Status</th>
                        <th class="text-center pe-4">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    if($result->num_rows > 0): 
                        while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td class="ps-4 py-3 text-muted fw-bold"><?= $no++; ?></td>
                        <td class="py-3">
                            <div class="fw-bold text-dark"><?= htmlspecialchars($row['nama_peminjam']) ?></div>
                            <div class="small text-muted"><i class="bi bi-whatsapp me-1"></i><?= htmlspecialchars($row['no_hp']) ?></div>
                        </td>
                        <td class="py-3">
                            <div class="fw-bold text-primary" style="font-size:13px;"><?= htmlspecialchars($row['judul_buku']) ?></div>
                            <div class="small text-muted"><?= htmlspecialchars($row['pengarang']) ?></div>
                        </td>
                        <td class="py-3">
                            <div class="fw-bold" style="font-size:13px;"><?= date('d/m/Y', strtotime($row['tanggal_pinjam'])) ?></div>
                        </td>
                        <td class="py-3">
                            <?php if($row['status'] == 'Dipinjam'): ?>
                                <span class="badge rounded-pill bg-warning text-dark px-3">Dipinjam</span>
                            <?php else: ?>
                                <span class="badge rounded-pill bg-success px-3">Dikembalikan</span>
                                <div class="mt-1" style="font-size:10px; font-weight:700; color:#43a047;">
                                    <i class="bi bi-calendar-check me-1"></i><?= date('d/m/y H:i', strtotime($row['tanggal_kembali'])) ?>
                                </div>
                            <?php endif; ?>
                        </td>
                        <td class="text-center pe-4 py-3">
                            <div class="d-flex justify-content-center gap-2">
                                <button type="button" class="btn-action-edit"
                                    onclick="editData('<?= $row['id'] ?>', '<?= addslashes($row['nama_peminjam']) ?>', '<?= $row['no_hp'] ?>', '<?= addslashes($row['judul_buku']) ?>', '<?= addslashes($row['pengarang']) ?>')">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </button>
                                <?php if($row['status'] == 'Dipinjam'): ?>
                                    <button type="button" class="btn-action-done" onclick="konfirmasiKembali('<?= $row['id'] ?>')">
                                        <i class="bi bi-check-circle me-1"></i> Kembali
                                    </button>
                                <?php endif; ?>
                            </div>
                        </td>
                    </tr>
                    <?php endwhile; else: ?>
                        <tr><td colspan="6" class="text-center py-5 text-muted">Belum ada data peminjaman.</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <footer class="mt-auto py-4 text-center">
        <p class="text-muted small m-0">&copy; <?= date('Y') ?> <strong>Dinas Kearsipan Dan Perpustakaan Kota Bengkulu</strong>.</p>
    </footer>
</div>

<!-- MODAL TAMBAH -->
<div class="modal fade" id="modalPinjam" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <form action="" method="POST" class="modal-content border-0 shadow">
            <div class="modal-header border-0 shadow-sm p-4">
                <h5 class="fw-bold m-0">Tambah Peminjaman Buku</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-2">Nama Peminjam</label>
                        <input type="text" name="nama_peminjam" class="form-control" style="border-radius:10px;" placeholder="Nama Lengkap" required>
                    </div>
                    <div class="col-md-6">
                        <label class="small fw-bold text-muted mb-2">No HP / WhatsApp</label>
                        <input type="text" name="no_hp" class="form-control" style="border-radius:10px;" placeholder="08..." required>
                    </div>
                </div>
                <div id="container-buku">
                    <div class="item-buku p-3 border rounded-4 mb-3 bg-light">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted mb-1">Judul Buku</label>
                                <input type="text" name="judul_buku[]" class="form-control border-0" style="border-radius:8px;" placeholder="Masukkan Judul" required>
                            </div>
                            <div class="col-md-6">
                                <label class="small fw-bold text-muted mb-1">Pengarang</label>
                                <input type="text" name="pengarang[]" class="form-control border-0" style="border-radius:8px;" placeholder="Nama Pengarang" required>
                            </div>
                        </div>
                    </div>
                </div>
                <button type="button" class="btn btn-outline-primary btn-sm fw-bold border-2" style="border-radius:8px;" onclick="tambahBarisBuku()">
                    <i class="bi bi-plus-circle me-1"></i> Tambah Buku Lain
                </button>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" name="tambah_pinjam" class="btn btn-primary w-100 fw-bold py-3 shadow" style="border-radius:12px;">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL EDIT -->
<div class="modal fade" id="modalEdit" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="" method="POST" class="modal-content border-0 shadow">
            <div class="modal-header border-0 shadow-sm p-4">
                <h5 class="fw-bold m-0">Edit Data Peminjaman</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <input type="hidden" name="id" id="edit_id">
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">Nama Peminjam</label>
                    <input type="text" name="nama_peminjam" id="edit_nama" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">No HP / WhatsApp</label>
                    <input type="text" name="no_hp" id="edit_nohp" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">Judul Buku</label>
                    <input type="text" name="judul_buku" id="edit_judul" class="form-control" style="border-radius:10px;" required>
                </div>
                <div class="mb-3">
                    <label class="small fw-bold text-muted mb-2">Pengarang</label>
                    <input type="text" name="pengarang" id="edit_pengarang" class="form-control" style="border-radius:10px;" required>
                </div>
            </div>
            <div class="modal-footer border-0 p-4 pt-0">
                <button type="submit" name="update_pinjam" class="btn btn-primary w-100 fw-bold py-3 shadow" style="border-radius:12px;">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
<?php if (isset($_SESSION['msg'])): ?>
    Swal.fire({
        icon: '<?= $_SESSION['msg']['type'] ?>',
        title: '<?= $_SESSION['msg']['title'] ?>',
        text: '<?= $_SESSION['msg']['text'] ?>',
        timer: 3000,
        showConfirmButton: false,
        timerProgressBar: true,
        background: '#fff',
        iconColor: '<?= $_SESSION['msg']['type'] == "success" ? "#2e7d32" : "#d33" ?>'
    });
    <?php unset($_SESSION['msg']); ?>
<?php endif; ?>

function editData(id, nama, nohp, judul, pengarang) {
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_nama').value = nama;
    document.getElementById('edit_nohp').value = nohp;
    document.getElementById('edit_judul').value = judul;
    document.getElementById('edit_pengarang').value = pengarang;
    var myModal = new bootstrap.Modal(document.getElementById('modalEdit'));
    myModal.show();
}

function konfirmasiKembali(id) {
    Swal.fire({
        title: 'Konfirmasi Pengembalian',
        text: "Apakah buku ini sudah benar-benar dikembalikan?",
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#2e7d32',
        cancelButtonColor: '#6e707e',
        confirmButtonText: 'Ya, Kembalikan!',
        cancelButtonText: 'Batal'
    }).then((result) => {
        if (result.isConfirmed) {
            window.location.href = 'peminjaman.php?kembali=' + id;
        }
    });
}

function tambahBarisBuku() {
    const container = document.getElementById('container-buku');
    const html = `
        <div class="item-buku p-3 border rounded-4 mb-3 bg-light">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="small fw-bold text-muted mb-1">Judul Buku</label>
                    <input type="text" name="judul_buku[]" class="form-control border-0 shadow-sm" style="border-radius:8px;" required>
                </div>
                <div class="col-md-5">
                    <label class="small fw-bold text-muted mb-1">Pengarang</label>
                    <input type="text" name="pengarang[]" class="form-control border-0 shadow-sm" style="border-radius:8px;" required>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="button" class="btn btn-danger btn-sm w-100 mb-1" style="border-radius:8px; height:38px;" onclick="this.parentElement.parentElement.parentElement.remove()">
                        <i class="bi bi-trash"></i>
                    </button>
                </div>
            </div>
        </div>
    `;
    container.insertAdjacentHTML('beforeend', html);
}

window.addEventListener('DOMContentLoaded', function() {
    setTimeout(() => { document.body.classList.add('show-animate'); }, 100);
});
</script>
</body>
</html>
