<?php include 'koneksi.php'; ?>

<h2>KASIR SEDERHANA</h2>

<form action="proses.php" method="POST">
    <label>Pilih Barang:</label>
    <select name="barang">
        <?php
        $data = mysqli_query($conn, "SELECT * FROM barang");
        while ($d = mysqli_fetch_array($data)) {
            echo "<option value='{$d['id']}'>{$d['nama_barang']} - Rp{$d['harga']}</option>";
        }
        ?>
    </select><br><br>

    <label>Jumlah:</label>
    <input type="number" name="jumlah"><br><br>

    <label>Bayar:</label>
    <input type="number" name="bayar"><br><br>

    <button type="submit">Proses</button>
</form>