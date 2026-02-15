<?php
include '../config/koneksi.php';

$filename = "laporan_stok_" . date('Ymd_His') . ".txt";

header("Content-Type: text/plain");
header("Content-Disposition: attachment; filename=$filename");

$where = '';
if (!empty($_GET['periode'])) {
    $periode = $_GET['periode']; // Format YYYY-MM
    $where = "WHERE DATE_FORMAT(sk.tanggal, '%Y-%m') = '$periode'";
}

$query = mysqli_query($conn, "SELECT sk.*, b.nama_barang 
    FROM stok_keluar sk 
    JOIN barang b ON sk.id_barang = b.id 
    $where 
    ORDER BY sk.tanggal DESC");

echo "LAPORAN STOK MASUK\n";
echo "Tanggal Cetak : " . date('d-m-Y H:i:s') . "\n";
if (!empty($_GET['periode'])) {
    echo "Periode      : " . $_GET['periode'] . "\n";
}
echo str_repeat("=", 50) . "\n";
echo str_pad("No", 5) . str_pad("Nama Barang", 20) . str_pad("Jumlah", 10) . "Tanggal\n";
echo str_repeat("-", 50) . "\n";

$no = 1;
while ($row = mysqli_fetch_assoc($query)) {
    echo str_pad($no, 5);
    echo str_pad($row['nama_barang'], 20);
    echo str_pad($row['jumlah'], 10);
    echo $row['tanggal'] . "\n";
    $no++;
}

echo str_repeat("=", 50) . "\n";
echo "Total Data: " . ($no - 1) . "\n";
?>
