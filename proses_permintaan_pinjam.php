<?php
include 'config/koneksi.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = $_POST['nama'];
    $tanggal = $_POST['tanggal'];
    $deskripsi = $_POST['deskripsi'];

    $stmt = $conn->prepare("INSERT INTO permintaan_barang (nama_event, tanggal, deskripsi) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $nama, $tanggal, $deskripsi);
    $stmt->execute();
    $stmt->close();

    if ($stmt) {
        $_SESSION['success'] = "Permintaan barang berhasil dikirim.";
    } else {
        $_SESSION['error'] = "Gagal menyimpan data! " . mysqli_error($conn);
    }

    // Redirect kembali ke halaman form
    header("Location: permintaan_pinjam.php");
    exit();
}
