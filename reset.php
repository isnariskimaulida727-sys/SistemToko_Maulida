<?php
// Pintu Darurat Reset Admin
require 'config/koneksi.php';

// Menghapus semua data admin yang mungkin error/salah format
mysqli_query($koneksi, "TRUNCATE TABLE admin");

// Memasukkan akun admin baru dengan password MD5 yang sudah pasti benar
$user = "admin";
$email = "admin@gmail.com";
$pass_asli = "admin123";
$pass_md5 = md5($pass_asli);

$query = "INSERT INTO admin (username, email, password) VALUES ('$user', '$email', '$pass_md5')";

if (mysqli_query($koneksi, $query)) {
    echo "<h1>RESET BERHASIL!</h1>";
    echo "<p>Sistem telah diperbaiki. Silakan kembali ke halaman login.</p>";
    echo "<p>Gunakan <b>Username: admin</b> dan <b>Password: admin123</b></p>";
    echo "<a href='index.php?aksi=login'>Klik di sini untuk ke halaman Login</a>";
} else {
    echo "Gagal mereset: " . mysqli_error($koneksi);
}
?>