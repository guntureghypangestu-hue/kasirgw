<?php
session_start();
// Cek apakah admin sudah login, jika tidak redirect ke halaman login
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header('Location: ../login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Tambahkan library Chart.js dan Font Awesome -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <h1>Dashboard</h1>
        <nav>
            <a href="dashboard.php" class="active">Dashboard</a>
            <a href="kasir.php">Kasir</a>
            
            <a href="stok.php">Manajemen Stok</a>
            <a href="pelanggan.php">Manajemen Pelanggan</a>
            <a href="riwayat.php">Riwayat</a>
            <a href="../api/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a>
        </nav>
    </header>

    <main class="dashboard-container">
        <!-- KPI Cards -->
        <section class="kpi-cards">
            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-cash-register"></i>
                </div>
                <div class="kpi-info">
                    <h3>Total Penjualan Hari Ini</h3>
                    <p class="kpi-value" id="today-sales">Rp 0</p>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <div class="kpi-info">
                    <h3>Total Transaksi Bulan Ini</h3>
                    <p class="kpi-value" id="month-transactions">0</p>
                </div>
            </div>
            <div class="kpi-card">
                <div class="kpi-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="kpi-info">
                    <h3>Produk Terlaris</h3>
                    <p class="kpi-value" id="best-seller">-</p>
                </div>
            </div>
        </section>

        <!-- Grafik Penjualan -->
        <section class="chart-container">
            <h2>Grafik Penjualan 6 Bulan Terakhir</h2>
            <canvas id="salesChart"></canvas>
        </section>
    </main>

    <div id="notification" class="notification"></div>
    
    <script src="../assets/js/dashboard.js"></script>
</body>
</html>