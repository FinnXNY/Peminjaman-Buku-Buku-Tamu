<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama          = $conn->real_escape_string($_POST['nama']);
    $jenis_kelamin = $conn->real_escape_string($_POST['jenis_kelamin'] ?? '');
    $pekerjaan     = $conn->real_escape_string($_POST['pekerjaan'] ?? '');
    $pendidikan    = $conn->real_escape_string($_POST['pendidikan'] ?? '');
    $asal          = $conn->real_escape_string($_POST['asal']);
    $alamat        = $conn->real_escape_string($_POST['alamat'] ?? '');
    $tujuan        = $conn->real_escape_string($_POST['tujuan']);

    // Jika pilih 'Lainnya', ambil teks dari input manual
    if ($tujuan === 'Lainnya' && !empty($_POST['tujuan_lainnya'])) {
        $tujuan = $conn->real_escape_string($_POST['tujuan_lainnya']);
    }

// Contoh logika di simpan.php
$pekerjaan = $_POST['pekerjaan'];
if ($pekerjaan == "Lainnya") {
    $pekerjaan = $_POST['pekerjaan_lainnya']; // Mengambil nilai dari input teks
}

$tujuan = $_POST['tujuan'];
if ($tujuan == "Lainnya") {
    $tujuan = $_POST['tujuan_lainnya']; // Mengambil nilai dari input teks
}

// Gunakan variabel $pekerjaan dan $tujuan yang sudah difilter untuk query INSERT

    $query = "INSERT INTO tamu (nama, jenis_kelamin, pekerjaan, pendidikan, asal, alamat, tujuan, tanggal) 
              VALUES ('$nama', '$jenis_kelamin', '$pekerjaan', '$pendidikan', '$asal', '$alamat', '$tujuan', NOW())";

    if ($conn->query($query)) {
        $_SESSION['pesan'] = "Data kunjungan Anda telah berhasil disimpan.";
        header("Location: /BUKU/public/buku_tamu.php");
        exit;
    } else {
        echo "Error: " . $conn->error;
    }
}
?>