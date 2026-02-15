<?php
include '../config/koneksi.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $kode = $_POST['kode_barang'];
    $nama = $_POST['nama_barang'];
    $satuan = $_POST['satuan'];
    $stok = $_POST['stok'];

    $query = mysqli_query($conn, "INSERT INTO barang (kode_barang, nama_barang, satuan, stok) 
                                  VALUES ('$kode', '$nama', '$satuan', '$stok')");

    if ($query) {
        // Jika berhasil, redirect ke halaman daftar_barang.php
        header("Location: data_barang.php");
        exit(); // Penting agar proses berhenti setelah redirect
    } else {
        // Jika gagal, tampilkan pesan error
        echo "Gagal menyimpan data! " . mysqli_error($conn);
    }
}
