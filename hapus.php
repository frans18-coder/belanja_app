<?php
require 'koneksi.php';
session_start();

if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

if (isset($_GET['id'])) {
    $id = (int) $_GET['id'];

    // ambil data dari belanja
    $result = mysqli_query($koneksi, "SELECT * FROM belanja WHERE id = $id");
    if ($row = mysqli_fetch_assoc($result)) {
        // masukkan ke riwayat
        $nama_item = $row['nama_item'];
        $jumlah = $row['jumlah'];
        $harga = $row['harga'];
        $status = 'selesai';

        mysqli_query($koneksi, "INSERT INTO riwayat (nama_item, jumlah, harga, status, created_at) 
                                VALUES ('$nama_item', $jumlah, $harga, '$status', NOW())");

        // hapus dari belanja
        mysqli_query($koneksi, "DELETE FROM belanja WHERE id = $id");
    }

    header("Location: belanja.php");
    exit;
} else {
    header("Location: belanja.php");
    exit;
}
?>