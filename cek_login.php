<?php
session_start();
include 'koneksi.php';
$u = $_POST['username']; $p = $_POST['password'];
$q = mysqli_query($koneksi, "SELECT * FROM users WHERE username='$u'");
if(mysqli_num_rows($q) > 0){
    $d = mysqli_fetch_assoc($q);
    if(password_verify($p, $d['password'])){
        $_SESSION['username'] = $u; $_SESSION['status'] = "login";
        header("location:dashboard.php");
    } else { echo "<script>alert('Password Salah!'); location='login.php';</script>"; }
} else { echo "<script>alert('User Tidak Ada!'); location='login.php';</script>"; }
?>