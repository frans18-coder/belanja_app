<?php
require 'koneksi.php';
session_start();

// cek login
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}

// ambil data belanja aktif
$query = "SELECT * FROM belanja WHERE status='aktif'";
$result = mysqli_query($koneksi, $query);

if (!$result) {
    die("Query Error: " . mysqli_error($koneksi));
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title style="color: white;">Daftar Belanja</title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand">Mybelanja</div>
        <nav>
            <a href="dashboard.php">🏠 Dashboard</a>
            <a href="belanja.php" class="active">🛒 Daftar Belanja</a>
            <a href="riwayat.php">📑 Riwayat</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Content -->
    <main class="content">
        <header>
            <h1>Daftar Belanja</h1>
            <a href="tambah.php" class="btn-tambah">+ Tambah Item</a>
        </header>

        <table class="tabel-belanja">
            <tr>
                <th>No</th>
                <th>Nama Item</th>
                <th>Harga</th>
                <th>Jumlah</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
            <?php 
            $no = 1; 
            while ($row = mysqli_fetch_assoc($result)) { ?>
            <tr>
                <td><?= $no++; ?></td>
                <td><?= htmlspecialchars($row['nama_item']); ?></td>
                <td>Rp<?= number_format($row['harga'], 0, ',', '.'); ?></td>
                <td><?= $row['jumlah']; ?></td>
                <td><?= $row['status']; ?></td>
                <td>
                    <a class="btn-edit" href="edit.php?id=<?= $row['id']; ?>">Edit</a>
                    <a class="btn-hapus" href="hapus.php?id=<?= $row['id']; ?>" onclick="return confirm('Yakin hapus item ini?')">Hapus</a>
                </td>
            </tr>
            <?php } ?>
        </table>
    </main>

</body>
</html>