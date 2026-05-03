<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

if (!isset($_SESSION['admin_id'])) { 
    header("Location: login.php"); 
    exit; 
}

// --- DEFINISI PALET WARNA GLOBAL ---
$palette = ['#2563eb','#10b981','#f59e0b','#ef4444','#8b5cf6','#ec4899','#06b6d4','#84cc16','#f97316'];

// --- GRAFIK: BUKU TERPOPULER (Top 10) ---
$labels_buku = []; $data_buku = []; $colors_buku = [];
$q_buku = $conn->query("SELECT judul_buku, COUNT(*) as jml FROM peminjaman GROUP BY judul_buku ORDER BY jml DESC LIMIT 10");
$ci5 = 0;
if ($q_buku) {
    while ($row = $q_buku->fetch_assoc()) {
        $judul_singkat = strlen($row['judul_buku']) > 25 ? substr($row['judul_buku'], 0, 25) . '...' : $row['judul_buku'];
        $labels_buku[] = $judul_singkat;
        $data_buku[]   = (int)$row['jml'];
        $colors_buku[] = $palette[$ci5 % count($palette)];
        $ci5++;
    }
}
if (empty($labels_buku)) { $labels_buku = ['Belum ada data']; $data_buku = [0]; $colors_buku = ['#94a3b8']; }
$j_labels_buku = json_encode($labels_buku); $j_data_buku = json_encode($data_buku); $j_colors_buku = json_encode($colors_buku);

// --- STAT CARDS ---
$q_total     = $conn->query("SELECT COUNT(*) as jml FROM tamu");
$total_semua = $q_total ? $q_total->fetch_assoc()['jml'] : 0;
$q_hari_ini  = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE DATE(tanggal) = CURDATE()");
$hari_ini    = $q_hari_ini ? $q_hari_ini->fetch_assoc()['jml'] : 0;
$q_bulan_ini = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE MONTH(tanggal)=MONTH(CURDATE()) AND YEAR(tanggal)=YEAR(CURDATE())");
$bulan_ini   = $q_bulan_ini ? $q_bulan_ini->fetch_assoc()['jml'] : 0;
$q_tahun_ini = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE YEAR(tanggal) = YEAR(CURDATE())");
$tahun_ini   = $q_tahun_ini ? $q_tahun_ini->fetch_assoc()['jml'] : 0;

// --- GRAFIK: 7 HARI ---
$labels_7h = []; $data_7h = [];
for ($i = 6; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $r = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE DATE(tanggal)='$tgl'");
    $labels_7h[] = date('d/m', strtotime("-$i days"));
    $data_7h[]   = (int)($r ? $r->fetch_assoc()['jml'] : 0);
}

// --- GRAFIK: 30 HARI ---
$labels_30h = []; $data_30h = [];
for ($i = 29; $i >= 0; $i--) {
    $tgl = date('Y-m-d', strtotime("-$i days"));
    $r = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE DATE(tanggal)='$tgl'");
    $labels_30h[] = date('d/m', strtotime("-$i days"));
    $data_30h[]   = (int)($r ? $r->fetch_assoc()['jml'] : 0);
}

// --- GRAFIK: 12 BULAN ---
$labels_12b = []; $data_12b = [];
$nama_bulan = ['','Jan','Feb','Mar','Apr','Mei','Jun','Jul','Agu','Sep','Okt','Nov','Des'];
for ($i = 11; $i >= 0; $i--) {
    $thn = date('Y', strtotime("-$i months"));
    $bln = date('m', strtotime("-$i months"));
    $r = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE YEAR(tanggal)='$thn' AND MONTH(tanggal)='$bln'");
    $labels_12b[] = $nama_bulan[(int)$bln] . ' ' . substr($thn, 2);
    $data_12b[]   = (int)($r ? $r->fetch_assoc()['jml'] : 0);
}

// --- GRAFIK: PER TAHUN ---
$labels_thn = []; $data_thn = [];
$q_thn = $conn->query("SELECT YEAR(tanggal) as thn, COUNT(*) as jml FROM tamu GROUP BY YEAR(tanggal) ORDER BY thn ASC");
if ($q_thn) {
    while ($row = $q_thn->fetch_assoc()) { $labels_thn[] = (string)$row['thn']; $data_thn[] = (int)$row['jml']; }
}
if (empty($labels_thn)) { $labels_thn = [date('Y')]; $data_thn = [0]; }

// --- GRAFIK: HARI DALAM SEMINGGU ---
$hari_minggu = ['Minggu','Senin','Selasa','Rabu','Kamis','Jumat','Sabtu'];
$labels_hari = []; $data_hari = [];
for ($d = 0; $d < 7; $d++) {
    $r = $conn->query("SELECT COUNT(*) as jml FROM tamu WHERE DAYOFWEEK(tanggal) = " . ($d + 1));
    $labels_hari[] = $hari_minggu[$d];
    $data_hari[] = (int)($r ? $r->fetch_assoc()['jml'] : 0);
}

// --- GRAFIK: TUJUAN KUNJUNGAN ---
$labels_tujuan = []; $data_tujuan = []; $colors_tujuan = [];
$q_tujuan = $conn->query("SELECT tujuan, COUNT(*) as jml FROM tamu GROUP BY tujuan ORDER BY jml DESC");
$ccard_count = 0; $ci = 0;
if ($q_tujuan) {
    while ($row = $q_tujuan->fetch_assoc()) {
        $tujuan = $row['tujuan']; $jml = (int)$row['jml'];
        if (stripos($tujuan, 'CCARD') !== false) { $ccard_count += $jml; }
        else { $labels_tujuan[] = $tujuan; $data_tujuan[] = $jml; $colors_tujuan[] = $palette[$ci % count($palette)]; $ci++; }
    }
}
if ($ccard_count > 0) { $labels_tujuan[] = 'CCARD'; $data_tujuan[] = $ccard_count; $colors_tujuan[] = $palette[$ci % count($palette)]; }

// --- GRAFIK: JENIS KELAMIN ---
$labels_jk = []; $data_jk = []; $colors_jk = ['#2563eb','#ec4899'];
$q_jk = $conn->query("SELECT jenis_kelamin, COUNT(*) as jml FROM tamu WHERE jenis_kelamin != '' GROUP BY jenis_kelamin");
if ($q_jk) { while ($row = $q_jk->fetch_assoc()) { $labels_jk[] = $row['jenis_kelamin']; $data_jk[] = (int)$row['jml']; } }

// --- GRAFIK: PEKERJAAN ---
$labels_pkj = []; $data_pkj = []; $colors_pkj = [];
$q_pkj = $conn->query("SELECT pekerjaan, COUNT(*) as jml FROM tamu WHERE pekerjaan != '' GROUP BY pekerjaan ORDER BY jml DESC");
$ci2 = 0;
if ($q_pkj) { while ($row = $q_pkj->fetch_assoc()) { $labels_pkj[] = $row['pekerjaan']; $data_pkj[] = (int)$row['jml']; $colors_pkj[] = $palette[$ci2 % count($palette)]; $ci2++; } }

// --- GRAFIK: PENDIDIKAN ---
$labels_pdd = []; $data_pdd = []; $colors_pdd = [];
$q_pdd = $conn->query("SELECT pendidikan, COUNT(*) as jml FROM tamu WHERE pendidikan != '' GROUP BY pendidikan ORDER BY FIELD(pendidikan,'SD','SMP','SMA/SMK','D1','D2','D3','S1','S2','S3')");
$ci3 = 0;
if ($q_pdd) { while ($row = $q_pdd->fetch_assoc()) { $labels_pdd[] = $row['pendidikan']; $data_pdd[] = (int)$row['jml']; $colors_pdd[] = $palette[$ci3 % count($palette)]; $ci3++; } }

// --- GRAFIK: ASAL / INSTANSI ---
$labels_asal = []; $data_asal = []; $colors_asal = [];
$q_asal = $conn->query("SELECT asal, COUNT(*) as jml FROM tamu WHERE asal != '' GROUP BY asal ORDER BY jml DESC LIMIT 10");
$ci4 = 0;
if ($q_asal) {
    while ($row = $q_asal->fetch_assoc()) {
        $labels_asal[] = strlen($row['asal']) > 20 ? substr($row['asal'], 0, 20) . '...' : $row['asal'];
        $data_asal[] = (int)$row['jml'];
        $colors_asal[] = $palette[$ci4 % count($palette)]; $ci4++;
    }
}

// JSON ENCODE
$j_labels_7h = json_encode($labels_7h);     $j_data_7h  = json_encode($data_7h);
$j_labels_30h = json_encode($labels_30h);   $j_data_30h = json_encode($data_30h);
$j_labels_12b = json_encode($labels_12b);   $j_data_12b = json_encode($data_12b);
$j_labels_thn = json_encode($labels_thn);   $j_data_thn = json_encode($data_thn);
$j_labels_hari = json_encode($labels_hari); $j_data_hari = json_encode($data_hari);
$j_labels_tujuan = json_encode($labels_tujuan); $j_data_tujuan = json_encode($data_tujuan); $j_colors_tujuan = json_encode($colors_tujuan);
$j_labels_jk = json_encode($labels_jk);     $j_data_jk  = json_encode($data_jk);           $j_colors_jk = json_encode($colors_jk);
$j_labels_pkj = json_encode($labels_pkj);   $j_data_pkj = json_encode($data_pkj);           $j_colors_pkj = json_encode($colors_pkj);
$j_labels_pdd = json_encode($labels_pdd);   $j_data_pdd = json_encode($data_pdd);           $j_colors_pdd = json_encode($colors_pdd);
$j_labels_asal = json_encode($labels_asal); $j_data_asal = json_encode($data_asal);         $j_colors_asal = json_encode($colors_asal);

$sum_7h  = array_sum($data_7h);
$sum_30h = array_sum($data_30h);
$sum_12b = array_sum($data_12b);
$sum_thn = array_sum($data_thn);

// Variabel untuk Navigasi
$halaman_aktif = 'statistics';
$judul_mobile  = 'DKP <br> Statistics';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Statistics | DKP Kota Bengkulu</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/BUKU/assets/css/style.css">
</head>
<body>

<?php require_once __DIR__ . '/../includes/Navigasi.php'; ?>

<div class="main">
    <header class="mb-4 d-flex justify-content-between align-items-start">
        <div>
            <h2 class="fw-bold m-0 text-dark">Statistics Pengunjung</h2>
            <p class="text-muted small m-0 mt-1">Analisis data kunjungan tamu perpustakaan.</p>
        </div>
        <button class="btn btn-primary" onclick="window.print()"><i class="bi bi-printer"></i> Print</button>
    </header>

    <!-- STAT CARDS -->
    <div class="row g-3 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card stat-card-primary">
                <i class="bi bi-people stat-icon-bg"></i>
                <div class="stat-label">Total Tamu</div>
                <div class="stat-value"><?= number_format($total_semua) ?></div>
                <div class="stat-indicator" style="color: rgba(255,255,255,0.8);">
                    <i class="bi bi-graph-up"></i> Seluruh Database
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-calendar-event stat-icon-bg" style="color: var(--primary);"></i>
                <div class="stat-label text-muted">Hari Ini</div>
                <div class="stat-value" style="color: var(--primary);"><?= $hari_ini ?></div>
                <div class="stat-indicator text-primary">
                    <i class="bi bi-clock-history"></i> Real-time
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-calendar-check stat-icon-bg" style="color: #10b981;"></i>
                <div class="stat-label text-muted">Bulan Ini</div>
                <div class="stat-value" style="color: #10b981;"><?= $bulan_ini ?></div>
                <div class="stat-indicator" style="color: #10b981;">
                    <i class="bi bi-arrow-up-short"></i> Akumulasi Bulan
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <i class="bi bi-award stat-icon-bg" style="color: #ef4444;"></i>
                <div class="stat-label text-muted">Tahun Ini</div>
                <div class="stat-value" style="color: #ef4444;"><?= number_format($tahun_ini) ?></div>
                <div class="stat-indicator" style="color: #ef4444;">
                    <i class="bi bi-calendar-range"></i> Periode <?= date('Y') ?>
                </div>
            </div>
        </div>
    </div>

    <!-- TREN UTAMA -->
    <div class="row g-4 mb-4">
        <div class="col-12">
            <div class="chart-card">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <h6 class="fw-bold m-0">Tren Kunjungan</h6>
                    <div class="period-tabs">
                        <button class="period-tab active" onclick="switchPeriod('7h', this)">7 Hari</button>
                        <button class="period-tab" onclick="switchPeriod('30h', this)">30 Hari</button>
                        <button class="period-tab" onclick="switchPeriod('12b', this)">12 Bulan</button>
                        <button class="period-tab" onclick="switchPeriod('thn', this)">Tahun</button>
                    </div>
                </div>
                <div class="d-flex gap-3 mb-3">
                    <div class="mini-stat">
                        <div class="stat-label" style="font-size:9px">Total Periode</div>
                        <div class="fw-bold" id="statTotal"><?= $sum_7h ?></div>
                    </div>
                </div>
                <div class="chart-wrapper chart-wrapper-line">
                    <canvas id="chartTren"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- DATA KATEGORI -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Tujuan Kunjungan</h6>
                <div class="chart-wrapper chart-wrapper-pie"><canvas id="chartTujuan"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Jenis Kelamin</h6>
                <div class="chart-wrapper chart-wrapper-pie"><canvas id="chartJK"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Pengunjung per Hari</h6>
                <div class="chart-wrapper chart-wrapper-bar"><canvas id="chartHari"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Pekerjaan</h6>
                <div class="chart-wrapper chart-wrapper-bar"><canvas id="chartPekerjaan"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Pendidikan</h6>
                <div class="chart-wrapper chart-wrapper-bar"><canvas id="chartPendidikan"></canvas></div>
            </div>
        </div>
    </div>

    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Asal / Instansi</h6>
                <div class="chart-wrapper chart-wrapper-bar"><canvas id="chartAsal"></canvas></div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="chart-card">
                <h6 class="fw-bold mb-3">Buku Terpopuler</h6>
                <div class="chart-wrapper chart-wrapper-bar"><canvas id="chartBukuPopuler"></canvas></div>
            </div>
        </div>
    </div>

    <footer class="mt-auto py-4 text-center">
        <p class="text-muted small m-0">&copy; <?= date('Y') ?> <strong>Dinas Kearsipan Dan Perpustakaan Kota Bengkulu</strong>.</p>
    </footer>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const chartDatasets = {
    '7h':  { labels: <?= $j_labels_7h ?>,  data: <?= $j_data_7h ?>,  total: <?= $sum_7h ?>  },
    '30h': { labels: <?= $j_labels_30h ?>, data: <?= $j_data_30h ?>, total: <?= $sum_30h ?> },
    '12b': { labels: <?= $j_labels_12b ?>, data: <?= $j_data_12b ?>, total: <?= $sum_12b ?> },
    'thn': { labels: <?= $j_labels_thn ?>, data: <?= $j_data_thn ?>, total: <?= $sum_thn ?>  }
};

let chartTren = new Chart(document.getElementById('chartTren'), {
    type: 'line',
    data: {
        labels: chartDatasets['7h'].labels,
        datasets: [{ label: 'Tamu', data: chartDatasets['7h'].data, borderColor: '#0056b3', fill: true, tension: 0.4 }]
    },
    options: { responsive: true, maintainAspectRatio: false }
});

function switchPeriod(key, btn) {
    const d = chartDatasets[key];
    chartTren.data.labels = d.labels;
    chartTren.data.datasets[0].data = d.data;
    chartTren.update();
    document.getElementById('statTotal').textContent = d.total;
    document.querySelectorAll('.period-tab').forEach(t => t.classList.remove('active'));
    btn.classList.add('active');
}

new Chart(document.getElementById('chartTujuan'),     { type: 'doughnut', data: { labels: <?= $j_labels_tujuan ?>, datasets: [{ data: <?= $j_data_tujuan ?>, backgroundColor: <?= $j_colors_tujuan ?> }] }, options: { responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartJK'),         { type: 'pie',      data: { labels: <?= $j_labels_jk ?>,     datasets: [{ data: <?= $j_data_jk ?>,     backgroundColor: <?= $j_colors_jk ?>     }] }, options: { responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartHari'),       { type: 'bar',      data: { labels: <?= $j_labels_hari ?>,   datasets: [{ label: 'Tamu', data: <?= $j_data_hari ?>, backgroundColor: '#3b82f6' }]       }, options: { responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartPekerjaan'),  { type: 'bar',      data: { labels: <?= $j_labels_pkj ?>,   datasets: [{ data: <?= $j_data_pkj ?>,   backgroundColor: <?= $j_colors_pkj ?>   }] }, options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartPendidikan'), { type: 'bar',      data: { labels: <?= $j_labels_pdd ?>,   datasets: [{ data: <?= $j_data_pdd ?>,   backgroundColor: <?= $j_colors_pdd ?>   }] }, options: { responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartAsal'),       { type: 'bar',      data: { labels: <?= $j_labels_asal ?>,  datasets: [{ data: <?= $j_data_asal ?>,  backgroundColor: <?= $j_colors_asal ?>  }] }, options: { indexAxis: 'y', responsive: true, maintainAspectRatio: false } });
new Chart(document.getElementById('chartBukuPopuler'),{ type: 'bar',      data: { labels: <?= $j_labels_buku ?>,  datasets: [{ data: <?= $j_data_buku ?>,  backgroundColor: <?= $j_colors_buku ?>  }] }, options: { responsive: true, maintainAspectRatio: false } });

window.addEventListener('DOMContentLoaded', () => { setTimeout(() => document.body.classList.add('show-animate'), 100); });
</script>
</body>
</html>
