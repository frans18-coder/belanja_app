<?php
require 'koneksi.php';
session_start();

// cek apakah tombol simpan ditekan
if (isset($_POST['simpan'])) {
    $nama_item = mysqli_real_escape_string($koneksi, $_POST['nama_item']);
    $jumlah = (int) $_POST['jumlah'];
    $harga = (int) $_POST['harga'];
    $status = mysqli_real_escape_string($koneksi, $_POST['status']);

    $query = "INSERT INTO belanja (nama_item, jumlah, harga, status) 
              VALUES ('$nama_item', '$jumlah', '$harga', '$status')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        header("Location: belanja.php");
        exit;
    } else {
        echo "Gagal menambah data: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Item Belanja</title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>
<div class="container">
    <h2>Tambah Item Belanja</h2>
    <form method="post">
        <input type="text" name="nama_item" placeholder="Nama Item" required>
        <input type="number" name="jumlah" placeholder="Jumlah" required>
        <input type="number" name="harga" placeholder="Harga" required>
        <select name="status" required>
            <option value="aktif">Aktif</option>
            <option value="selesai">Selesai</option>
        </select>
        <button type="submit" name="simpan">Simpan</button>
    </form>
</div>
</body>
</html>