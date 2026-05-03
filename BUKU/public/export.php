<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

// Cek Login
if (!isset($_SESSION['admin_id'])) {
    exit("Akses ditolak");
}

// Ambil parameter type dan format
$type = $_GET['type'] ?? 'tamu'; 
$format = $_GET['format'] ?? 'excel';

// Ambil filter yang ada dari URL
$search = $_GET['search'] ?? '';
$tgl_awal = $_GET['tgl_awal'] ?? '';
$tgl_akhir = $_GET['tgl_akhir'] ?? '';

// === HANDLE statistics EXPORT ===
if ($type == 'Statistics') {
    if ($format == 'pdf') {
        // PDF Export untuk statistics
        header('Content-Type: text/html; charset=utf-8');
        ?>
        <!DOCTYPE html>
        <html lang="id">
        <head>
            <meta charset="UTF-8">
            <meta name="viewport" content="width=device-width, initial-scale=1.0">
            <title>Laporan statistics Pengunjung</title>
            <style>
                body { font-family: Arial, sans-serif; margin: 20px; color: #333; }
                .header { text-align: center; margin-bottom: 30px; border-bottom: 2px solid #333; padding-bottom: 15px; }
                .header h1 { margin: 5px 0; }
                .header p { margin: 3px 0; font-size: 12px; color: #666; }
                table { width: 100%; border-collapse: collapse; margin-bottom: 30px; }
                th, td { border: 1px solid #999; padding: 10px; text-align: left; }
                th { background-color: #0056b3; color: white; font-weight: bold; }
                tr:nth-child(even) { background-color: #f9f9f9; }
                .section-title { background-color: #e7f1ff; color: #0056b3; font-weight: bold; padding: 12px; margin-top: 20px; margin-bottom: 10px; border-radius: 5px; }
                .stat-row { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 15px; margin-bottom: 20px; }
                .stat-box { border: 1px solid #ddd; padding: 12px; border-radius: 5px; text-align: center; }
                .stat-label { font-size: 12px; color: #666; text-transform: uppercase; }
                .stat-value { font-size: 24px; font-weight: bold; color: #0056b3; }
                .stat-sub { font-size: 11px; color: #999; margin-top: 5px; }
                @media print { body { margin: 0; } }
            </style>
        </head>
        <body>
            <div class="header">
                <h1>LAPORAN statistics PENGUNJUNG</h1>
                <h3>Dinas Kearsipan Dan Perpustakaan Kota Bengkulu</h3>
                <p>Tanggal Laporan: <?= date('d-m-Y H:i:s') ?></p>
            </div>

            <?php
            // statistics DASAR
            $q_total = $conn->query("SELECT COUNT(*) as jml FROM tamu");
            $total_semua = $q_total ? $q_total->fetch_assoc()['jml'] : 0;
            
            $q_bulan = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())");
            $bulan_ini = $q_bulan ? $q_bulan->fetch_assoc()['jml'] : 0;
            
            $q_rata = $conn->query("SELECT AVG(daily_count) as rata FROM (SELECT COUNT(*) as daily_count FROM tamu WHERE DATE(tanggal) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(tanggal)) as t");
            $rata_30 = $q_rata ? ceil($q_rata->fetch_assoc()['rata'] ?? 0) : 0;
            ?>

            <div class="stat-row">
                <div class="stat-box">
                    <div class="stat-label">Total Pengunjung</div>
                    <div class="stat-value"><?= number_format($total_semua) ?></div>
                    <div class="stat-sub">Seluruh Data</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Bulan <?= date('F Y') ?></div>
                    <div class="stat-value"><?= $bulan_ini ?></div>
                    <div class="stat-sub">Pengunjung</div>
                </div>
                <div class="stat-box">
                    <div class="stat-label">Rata-rata Per Hari</div>
                    <div class="stat-value"><?= $rata_30 ?></div>
                    <div class="stat-sub">30 Hari Terakhir</div>
                </div>
            </div>

            <!-- TUJUAN KUNJUNGAN -->
            <div class="section-title">Distribusi Tujuan Kunjungan</div>
            <table>
                <tr>
                    <th>Tujuan Kunjungan</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 20%;">Persentase</th>
                </tr>
                <?php
                $q_tujuan = $conn->query("SELECT tujuan, COUNT(*) as jml FROM tamu GROUP BY tujuan ORDER BY jml DESC");
                if ($q_tujuan && $q_tujuan->num_rows > 0) {
                    while ($row = $q_tujuan->fetch_assoc()) {
                        $persen = ($total_semua > 0) ? round(($row['jml'] / $total_semua) * 100, 2) : 0;
                        echo "<tr><td>{$row['tujuan']}</td><td>{$row['jml']}</td><td>{$persen}%</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada data</td></tr>";
                }
                ?>
            </table>

            <!-- JENIS KELAMIN -->
            <div class="section-title">Distribusi Jenis Kelamin</div>
            <table>
                <tr>
                    <th>Jenis Kelamin</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 20%;">Persentase</th>
                </tr>
                <?php
                $q_jk = $conn->query("SELECT jenis_kelamin, COUNT(*) as jml FROM tamu WHERE jenis_kelamin != '' GROUP BY jenis_kelamin");
                $total_jk = 0;
                $data_jk = [];
                if ($q_jk && $q_jk->num_rows > 0) {
                    while ($row = $q_jk->fetch_assoc()) {
                        $total_jk += $row['jml'];
                        $data_jk[] = $row;
                    }
                    foreach ($data_jk as $row) {
                        $persen = ($total_jk > 0) ? round(($row['jml'] / $total_jk) * 100, 2) : 0;
                        echo "<tr><td>{$row['jenis_kelamin']}</td><td>{$row['jml']}</td><td>{$persen}%</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada data</td></tr>";
                }
                ?>
            </table>

            <!-- PEKERJAAN -->
            <div class="section-title">Distribusi Pekerjaan Pengunjung</div>
            <table>
                <tr>
                    <th>Pekerjaan</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 20%;">Persentase</th>
                </tr>
                <?php
                $q_pkj = $conn->query("SELECT pekerjaan, COUNT(*) as jml FROM tamu WHERE pekerjaan != '' GROUP BY pekerjaan ORDER BY jml DESC LIMIT 10");
                $total_pkj = 0;
                $data_pkj = [];
                if ($q_pkj && $q_pkj->num_rows > 0) {
                    while ($row = $q_pkj->fetch_assoc()) {
                        $total_pkj += $row['jml'];
                        $data_pkj[] = $row;
                    }
                    foreach ($data_pkj as $row) {
                        $persen = ($total_semua > 0) ? round(($row['jml'] / $total_semua) * 100, 2) : 0;
                        echo "<tr><td>{$row['pekerjaan']}</td><td>{$row['jml']}</td><td>{$persen}%</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada data</td></tr>";
                }
                ?>
            </table>

            <!-- PENDIDIKAN -->
            <div class="section-title">Distribusi Pendidikan Terakhir</div>
            <table>
                <tr>
                    <th>Pendidikan Terakhir</th>
                    <th style="width: 15%;">Jumlah</th>
                    <th style="width: 20%;">Persentase</th>
                </tr>
                <?php
                $q_pdd = $conn->query("SELECT pendidikan, COUNT(*) as jml FROM tamu WHERE pendidikan != '' GROUP BY pendidikan ORDER BY FIELD(pendidikan,'SD','SMP','SMA/SMK','D1','D2','D3','S1','S2','S3')");
                $total_pdd = 0;
                $data_pdd = [];
                if ($q_pdd && $q_pdd->num_rows > 0) {
                    while ($row = $q_pdd->fetch_assoc()) {
                        $total_pdd += $row['jml'];
                        $data_pdd[] = $row;
                    }
                    foreach ($data_pdd as $row) {
                        $persen = ($total_semua > 0) ? round(($row['jml'] / $total_semua) * 100, 2) : 0;
                        echo "<tr><td>{$row['pendidikan']}</td><td>{$row['jml']}</td><td>{$persen}%</td></tr>";
                    }
                } else {
                    echo "<tr><td colspan='3' style='text-align:center;'>Tidak ada data</td></tr>";
                }
                ?>
            </table>

            <div style="margin-top: 30px; text-align: right; font-size: 12px; color: #666;">
                <p>Dihasilkan oleh Sistem Buku Tamu pada <?= date('d-m-Y H:i:s') ?></p>
            </div>

            <script>
                window.addEventListener('load', function() {
                    window.print();
                });
            </script>
        </body>
        </html>
        <?php
        exit;
    } else {
        // EXCEL Export untuk statistics
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Statistics_Pengunjung_".date('Ymd_His').".xls");
        ?>
        <table border="1">
            <tr>
                <th colspan="3" style="font-weight:bold; font-size: 16px; text-align: center;">
                    LAPORAN Statistics PENGUNJUNG
                </th>
            </tr>
            <tr>
                <th colspan="3" style="text-align: center; font-size: 12px;">
                    Dinas Kearsipan Dan Perpustakaan Kota Bengkulu
                </th>
            </tr>
            <tr>
                <th colspan="3" style="text-align: center; font-size: 11px;">
                    Tanggal Laporan: <?= date('d-m-Y H:i:s') ?>
                </th>
            </tr>
            <tr></tr>
            <?php
            // statistics DASAR
            $q_total = $conn->query("SELECT COUNT(*) as jml FROM tamu");
            $total_semua = $q_total ? $q_total->fetch_assoc()['jml'] : 0;
            
            $q_bulan = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())");
            $bulan_ini = $q_bulan ? $q_bulan->fetch_assoc()['jml'] : 0;
            
            $q_rata = $conn->query("SELECT AVG(daily_count) as rata FROM (SELECT COUNT(*) as daily_count FROM tamu WHERE DATE(tanggal) >= DATE_SUB(CURDATE(), INTERVAL 30 DAY) GROUP BY DATE(tanggal)) as t");
            $rata_30 = $q_rata ? ceil($q_rata->fetch_assoc()['rata'] ?? 0) : 0;
            ?>
            <tr style="background-color: #f2f2f2; font-weight:bold;">
                <th>Metrik</th>
                <th>Nilai</th>
                <th>Keterangan</th>
            </tr>
            <tr>
                <td>Total Pengunjung</td>
                <td><?= $total_semua ?></td>
                <td>Seluruh Data</td>
            </tr>
            <tr>
                <td>Pengunjung Bulan Ini</td>
                <td><?= $bulan_ini ?></td>
                <td><?= date('F Y') ?></td>
            </tr>
            <tr>
                <td>Rata-rata Per Hari</td>
                <td><?= $rata_30 ?></td>
                <td>30 Hari Terakhir</td>
            </tr>
            <tr></tr>

            <!-- TUJUAN KUNJUNGAN -->
            <tr style="background-color: #e7f1ff; font-weight:bold;">
                <th colspan="3">Distribusi Tujuan Kunjungan</th>
            </tr>
            <tr style="background-color: #f2f2f2; font-weight:bold;">
                <th>Tujuan</th>
                <th>Jumlah</th>
                <th>Persentase</th>
            </tr>
            <?php
            $q_tujuan = $conn->query("SELECT tujuan, COUNT(*) as jml FROM tamu GROUP BY tujuan ORDER BY jml DESC");
            if ($q_tujuan && $q_tujuan->num_rows > 0) {
                while ($row = $q_tujuan->fetch_assoc()) {
                    $persen = ($total_semua > 0) ? round(($row['jml'] / $total_semua) * 100, 2) : 0;
                    echo "<tr><td>{$row['tujuan']}</td><td>{$row['jml']}</td><td>{$persen}%</td></tr>";
                }
            }
            ?>
        </table>
        <?php
        exit;
    }
}

// === HANDLE TAMU & PINJAM EXPORT ===
// Pengaturan Nama File berdasarkan tipe
$filename = ($type == 'pinjam') ? "Laporan_Peminjaman_" : "Laporan_BukuTamu_";
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=".$filename.date('Ymd_His').".xls");

if ($type == 'pinjam') {
    // --- LOGIKA UNTUK PEMINJAMAN BUKU ---
    $query = "SELECT * FROM peminjaman WHERE 1=1 ";
    if ($search) {
        $query .= "AND (nama_peminjam LIKE '%$search%' OR judul_buku LIKE '%$search%' OR pengarang LIKE '%$search%') ";
    }
    if ($tgl_awal && $tgl_akhir) {
        $query .= "AND DATE(tanggal_pinjam) BETWEEN '$tgl_awal' AND '$tgl_akhir' ";
    }
    $query .= "ORDER BY tanggal_pinjam DESC";
    
    // Header Kolom: Menambahkan Tanggal Kembali
    $headers = ["No", "Nama Peminjam", "No HP", "Judul Buku", "Pengarang", "Tanggal Pinjam", "Tanggal Kembali", "Status"];
} else {
    // --- LOGIKA UNTUK BUKU TAMU ---
    $query = "SELECT * FROM tamu WHERE 1=1 ";
    if ($search) {
        $query .= "AND (nama LIKE '%$search%' OR asal LIKE '%$search%' OR tujuan LIKE '%$search%') ";
    }
    if ($tgl_awal && $tgl_akhir) {
        $query .= "AND DATE(tanggal) BETWEEN '$tgl_awal' AND '$tgl_akhir' ";
    }
    $query .= "ORDER BY tanggal DESC";
    
    // Header Kolom: Menghapus No HP
    $headers = ["No", "Nama Tamu", "Asal/Instansi", "Keperluan", "Waktu Kunjungan"];
}

$result = $conn->query($query);
?>

<table border="1">
    <tr>
        <th colspan="<?= count($headers) ?>" style="font-weight:bold; font-size: 16px; text-align: center;">
            <?= ($type == 'pinjam') ? "LAPORAN DATA PEMINJAMAN BUKU" : "LAPORAN DATA KUNJUNGAN TAMU" ?>
        </th>
    </tr>
    <tr style="background-color: #f2f2f2; font-weight:bold;">
        <?php foreach($headers as $h): ?>
            <th><?= $h ?></th>
        <?php endforeach; ?>
    </tr>

    <?php 
    $no=1; 
    if($result && $result->num_rows > 0):
        while($r = $result->fetch_assoc()): 
    ?>
    <tr>
        <td><?= $no++ ?></td>
        <?php if ($type == 'pinjam'): ?>
            <td><?= htmlspecialchars($r['nama_peminjam']) ?></td>
            <td>'<?= htmlspecialchars($r['no_hp']) ?></td> <!-- Tanda petik agar angka 0 tidak hilang di Excel -->
            <td><?= htmlspecialchars($r['judul_buku']) ?></td>
            <td><?= htmlspecialchars($r['pengarang']) ?></td>
            <td><?= $r['tanggal_pinjam'] ?></td>
            <td><?= ($r['tanggal_kembali'] != NULL) ? $r['tanggal_kembali'] : '-' ?></td> <!-- Kolom Tanggal Kembali -->
            <td><?= $r['status'] ?></td>
        <?php else: ?>
            <td><?= htmlspecialchars($r['nama']) ?></td>
            <td><?= htmlspecialchars($r['asal']) ?></td>
            <td><?= htmlspecialchars($r['tujuan']) ?></td>
            <td><?= $r['tanggal'] ?></td>
            <!-- Kolom No HP dihapus dari sini -->
        <?php endif; ?>
    </tr>
    <?php 
        endwhile; 
    else: 
    ?>
    <tr>
        <td colspan="<?= count($headers) ?>" style="text-align:center;">Tidak ada data ditemukan</td>
    </tr>
    <?php endif; ?>
</table>