<?php
include 'config/koneksi.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $result = mysqli_query($conn, "SELECT * FROM permintaan_barang WHERE id = $id");
    $data = mysqli_fetch_assoc($result);

    if ($data) {
        $filename = 'Bukti_' . preg_replace('/[^a-zA-Z0-9]/', '_', $data['nama_event']) . '.txt';

        header('Content-Type: text/plain');
        header("Content-Disposition: attachment; filename=\"$filename\"");

        echo "BUKTI PERMINTAAN\n";
        echo "=======================\n";
        echo "Nama Event   : " . $data['nama_event'] . "\n";
        echo "Tanggal      : " . $data['tanggal'] . "\n";
        echo "Deskripsi    : " . $data['deskripsi'] . "\n";
        echo "Status       : " . $data['status'] . "\n";
    } else {
        echo "Data tidak ditemukan.";
    }
} else {
    echo "ID tidak valid.";
}
