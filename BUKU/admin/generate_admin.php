<?php

if (file_exists("used.txt")) {
    die("Script sudah pernah digunakan!");
}
file_put_contents("used.txt", "done");
// ==============================
// STEP 1: KONEKSI DATABASE
// ==============================
require_once __DIR__ . '/../includes/koneksi.php';


// ==============================
// STEP 2: ISI DATA ADMIN BARU
// ==============================
// 👉 GANTI SESUAI YANG KAMU MAU
$username = "";
$password = "";


// ==============================
// STEP 3: CEK USERNAME SUDAH ADA ATAU BELUM
// ==============================
$cek = $conn->query("SELECT * FROM admin WHERE username='$username'");

if ($cek->num_rows > 0) {
    die("❌ Username sudah ada, gunakan username lain!");
}


// ==============================
// STEP 4: HASH PASSWORD (WAJIB!)
// ==============================
// 🔒 Password tidak boleh disimpan langsung
$hash = password_hash($password, PASSWORD_DEFAULT);


// ==============================
// STEP 5: INSERT KE DATABASE
// ==============================
$query = "INSERT INTO admin (username, password) VALUES ('$username', '$hash')";


// ==============================
// STEP 6: EKSEKUSI & HASIL HAPUS   ""USED>txt jika mau menggunakanlagi""
// ==============================
if ($conn->query($query)) {

    echo "<h2 style='color:green;'>✅ Admin berhasil dibuat!</h2>";
    echo "<b>Username:</b> $username <br>";
    echo "<b>Password:</b> $password <br><br>";

    echo "<hr>";
    echo "<b>⚠️ PENTING:</b> Hapus file <code>generate_admin.php</code> sekarang juga demi keamanan!";

} else {

    echo "<h2 style='color:red;'>❌ Gagal membuat admin!</h2>";
    echo "Error: " . $conn->error;

}
?>