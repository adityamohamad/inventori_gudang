<?php
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // Cek apakah barang tersedia dan stok mencukupi
    $cek = mysqli_query($conn, "SELECT stok FROM barang WHERE id = '$id_barang'");
    $barang = mysqli_fetch_assoc($cek);

    if (!$barang) {
        die("Barang tidak ditemukan. <a href='tambah_stok_keluar.php'>Kembali</a>");
    }

    if ($barang['stok'] < $jumlah) {
        die("Stok tidak mencukupi! Stok saat ini: {$barang['stok']}. <a href='tambah_stok_keluar.php'>Kembali</a>");
    }

    // Simpan ke stok_keluar
    $query = mysqli_query($conn, "INSERT INTO stok_keluar (id_barang, jumlah, tanggal)
                                  VALUES ('$id_barang', '$jumlah', '$tanggal')");

    // Kurangi stok di tabel barang
    $update = mysqli_query($conn, "UPDATE barang SET stok = stok - $jumlah WHERE id = '$id_barang'");

    if ($query && $update) {
        $_SESSION['success'] = "Pengambilan Barang Berhasil.";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data! " . mysqli_error($conn);
    }

    // Redirect kembali ke halaman form
    header("Location: form_barang.php");
    exit();
}
