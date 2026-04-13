<?php
include 'koneksi.php';

$id_barang = $_POST['barang'];
$jumlah = $_POST['jumlah'];
$bayar = $_POST['bayar'];

$data = mysqli_query($conn, "SELECT * FROM barang WHERE id='$id_barang'");
$d = mysqli_fetch_array($data);

$total = $d['harga'] * $jumlah;
$kembalian = $bayar - $total;

echo "<h2>STRUK</h2>";
echo "Barang: " . $d['nama_barang'] . "<br>";
echo "Harga: Rp" . $d['harga'] . "<br>";
echo "Jumlah: " . $jumlah . "<br>";
echo "Total: Rp" . $total . "<br>";
echo "Bayar: Rp" . $bayar . "<br>";
echo "Kembalian: Rp" . $kembalian . "<br>";
?>