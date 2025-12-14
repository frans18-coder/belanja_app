<?php
session_start();
require 'koneksi.php';

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit();
}

$result = mysqli_query($koneksi, "SELECT * FROM riwayat ORDER BY created_at DESC");
if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Belanja</title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
    <div class="container">
        <h1 style="color: white;">🛒 Riwayat Belanja</h1>
        <a href="dashboard.php" class="btn-kembali" style="color: white;">⬅ Kembali</a>

        <table class="tabel-riwayat">
            <tr>
                <th>No</th>
                <th>Nama Barang</th>
                <th>Jumlah</th>
                <th>Harga</th>
                <th>Total</th>
                <th>Tanggal</th>
            </tr>

            <?php
            if (mysqli_num_rows($result) === 0) {
                echo '<tr><td colspan="6" class="kosong">Belum ada riwayat belanja</td></tr>';
            } else {
                $no = 1;
                while ($row = mysqli_fetch_assoc($result)) {
                    $nama = $row['nama'] ?? $row['nama_item'] ?? '';
                    $jumlah = $row['jumlah'] ?? 0;
                    $harga = $row['harga'] ?? 0;
                    $total = $row['total'] ?? ($harga * $jumlah);
                    $tanggal = $row['tanggal'] ?? $row['created_at'] ?? '';

                    echo "
                    <tr>
                        <td>{$no}</td>
                        <td>" . htmlspecialchars($nama) . "</td>
                        <td>{$jumlah}</td>
                        <td>Rp " . number_format($harga, 0, ',', '.') . "</td>
                        <td>Rp " . number_format($total, 0, ',', '.') . "</td>
                        <td>{$tanggal}</td>
                    </tr>";
                    $no++;
                }
            }
            ?>
        </table>
    </div>
</body>
</html>