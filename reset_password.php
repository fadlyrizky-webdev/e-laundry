<?php
include 'koneksi.php';
// Jalankan file ini sekali saja jika lupa password
$pass_baru = password_hash('admin123', PASSWORD_DEFAULT);
mysqli_query($koneksi, "UPDATE users SET password='$pass_baru' WHERE username='admin'");
echo "Password user 'admin' berhasil direset menjadi 'admin123'. <a href='login.php'>Login Disini</a>";
?>