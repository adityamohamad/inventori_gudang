<?php
include '../config/koneksi.php';

// Ambil ID dari URL
$id = $_GET['id'];

// Hapus data dari database
$query = mysqli_query($conn, "DELETE FROM barang WHERE id = $id");

if ($query) {
    // Jika berhasil, kembali ke halaman daftar barang
    header("Location: data_barang.php");
    exit();
} else {
    echo "Gagal menghapus data: " . mysqli_error($conn);
}
?>
