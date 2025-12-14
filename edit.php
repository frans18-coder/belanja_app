<?php
require 'koneksi.php';
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ambil id dari query string
if (!isset($_GET['id'])) {
    header("Location: belanja.php");
    exit;
}
$id = (int)$_GET['id'];

// ambil data item
$res = mysqli_query($koneksi, "SELECT * FROM belanja WHERE id = $id");
$item = mysqli_fetch_assoc($res);
if (!$item) {
    die("Item tidak ditemukan.");
}

// proses update
if (isset($_POST['update'])) {
    $nama = mysqli_real_escape_string($koneksi, $_POST['nama_item']);
    $jumlah = (int)$_POST['jumlah'];
    $harga = (int)$_POST['harga'];

    $sql = "UPDATE belanja SET nama_item = '$nama', jumlah = $jumlah, harga = $harga WHERE id = $id";
    if (mysqli_query($koneksi, $sql)) {
        header("Location: belanja.php");
        exit;
    } else {
        echo "Gagal update: " . mysqli_error($koneksi);
    }
}
?>
<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><title>Edit</title></head>
<link rel="stylesheet" href="assets/style.css?v=3">
<body>
    <h2>Edit Item</h2>

    <!-- debug cepat (hapus kalau sudah ok) -->
    <!-- <?php // var_dump($item); ?> -->

    <form method="post" action="">
        <label>Nama</label><br>
        <input type="text" name="nama_item" value="<?= htmlspecialchars($item['nama_item'] ?? '') ?>" required><br>

        <label>Jumlah</label><br>
        <input type="number" name="jumlah" min="0" step="1" value="<?= isset($item['jumlah']) ? (int)$item['jumlah'] : '' ?>" required><br>

        <label>Harga</label><br>
        <input type="number" name="harga" min="0" step="1" value="<?= isset($item['harga']) ? (int)$item['harga'] : '' ?>" required><br><br>

        <button type="submit" name="update">Update</button>
    </form>
</body>
</html>