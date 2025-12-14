<?php
session_start();
if (!isset($_SESSION['login'])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <link rel="stylesheet" href="assets/style.css?v=3">
</head>
<body>

    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="brand" style="font-style: italic;">BELANJADONGS</div>
        <nav>
            <a href="dashboard.php" class="active">🏠 Dashboard</a>
            <a href="belanja.php">🛒 Daftar Belanja</a>
            <a href="riwayat.php">📑 Riwayat</a>
            <a href="logout.php" class="logout">🚪 Logout</a>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="content">
        <header class="topbar">
            <h1>Dashboard</h1>
            <div class="profile">
                <img src="assets/img/frans8.jpg" alt="Profil" class="profile-pic">
                <div class="profile-info">
                    <h3>Frans Aditiya</h3>
                    <p>Administrator</p>
                </div>
            </div>
        </header>
    </main>

    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
    const ctx = document.getElementById('iritChart').getContext('2d');

    const iritChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: ['Irit (65%)', 'Tidak Irit (35%)'],
            datasets: [{
                data: [65, 35],
                backgroundColor: ['#00ffff', '#1a1a2e'],
                borderColor: '#0f1d40',
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    labels: { color: '#fff' },
                    position: 'bottom'
                }
            },
            cutout: '70%' // ukuran lingkaran tengah
        }
    });
    </script>

</body>
</html>