<?php
include 'config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id_barang = $_POST['id_barang'];
    $jumlah = $_POST['jumlah'];
    $tanggal = $_POST['tanggal'];

    // Pastikan barang ada
    $cek_barang = mysqli_query($conn, "SELECT * FROM barang WHERE id = '$id_barang'");
    if (mysqli_num_rows($cek_barang) == 0) {
        die("Barang tidak ditemukan. <a href='tambah_stok_masuk.php'>Kembali</a>");
    }

    // Simpan stok masuk
    $query = mysqli_query($conn, "INSERT INTO stok_masuk (id_barang, jumlah, tanggal) 
                                  VALUES ('$id_barang', '$jumlah', '$tanggal')");

    // Update stok barang
    $update = mysqli_query($conn, "UPDATE barang SET stok = stok + $jumlah WHERE id = '$id_barang'");

    if ($query && $update) {
        $_SESSION['success'] = "Pengembalian Barang Berhasil.";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data! " . mysqli_error($conn);
    }

    // Redirect kembali ke halaman form
    header("Location: form_barang.php");
    exit();
}
