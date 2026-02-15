<?php
include '../config/koneksi.php';

// Tangkap data dari form
$id = $_POST['id'];
$kode_barang = $_POST['kode_barang'];
$nama_barang = $_POST['nama_barang'];
$satuan = $_POST['satuan'];
$stok = $_POST['stok'];

// Update data ke database
$query = "UPDATE barang SET 
            kode_barang = '$kode_barang',
            nama_barang = '$nama_barang',
            satuan = '$satuan',
            stok = '$stok'
          WHERE id = $id";

if (mysqli_query($conn, $query)) {
    // Redirect kembali ke halaman daftar barang setelah berhasil update
    header("Location: data_barang.php");
    exit();
} else {
    echo "Gagal mengupdate data: " . mysqli_error($conn);
}
?>
