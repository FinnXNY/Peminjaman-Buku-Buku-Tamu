<?php
session_start();
require_once __DIR__ . '/../includes/koneksi.php';
require_once 'log.php';

if (isset($_SESSION['admin_id']) && isset($_GET['id'])) {
    // Memastikan ID adalah angka untuk mencegah SQL Injection
    $id = (int)$_GET['id']; 
    
    // Mengeksekusi query hapus
    if ($conn->query("DELETE FROM tamu WHERE id = $id")) {
        // Mencatat aktivitas ke log
     
        
        // INI BAGIAN PENTINGNYA: Menyimpan pesan sukses ke dalam session
        $_SESSION['sukses_hapus'] = "Data tamu berhasil dihapus!";
    }
}

// Mengembalikan user ke halaman admin
header("Location: /BUKU/admin/dashboard.php");
exit; // Menghentikan eksekusi script setelah berpindah halaman
?>