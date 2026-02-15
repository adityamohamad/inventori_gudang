<?php
session_start();
include '../config/koneksi.php';

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = md5($_POST['password']); // atau gunakan password_hash()

$query = mysqli_query($conn, "SELECT * FROM petugas WHERE username='$username' AND password='$password'");
$data = mysqli_fetch_assoc($query);

if ($data) {
    $_SESSION['login'] = true;
    $_SESSION['nama_petugas'] = $data['nama_petugas'];
    header("Location: home.php");
} else {
    $_SESSION['error'] = "Username atau password salah!";
    header("Location: login.php");
}
