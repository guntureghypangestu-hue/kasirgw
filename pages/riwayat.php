<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Riwayat Pembelian</h1>
        <nav>
             <a href="dashboard.php">Dashboard</a>
            <a href="kasir.php">Kasir</a>
             <a href="stok.php">Manajemen Stok</a>
            <a href="pelanggan.php" class="active">Manajemen Pelanggan</a>
            <a href="riwayat.php" class="active">Riwayat</a>
            
        </nav>
    </header>

    <main class="riwayat-container">
        <section>
            <h2>Riwayat Transaksi Penjualan</h2>
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No. Nota</th>
                            <th>Tanggal</th>
                            <th>Pelanggan</th>
                            <th>Total</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="riwayat-tbody">
                        <tr>
                            <td colspan="5" style="text-align: center;">Memuat data...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="pagination-controls" id="pagination-controls">
                <!-- Tombol pagination akan dimuat di sini oleh JavaScript -->
            </div>
        </section>
    </main>

    <div id="notification" class="notification"></div>
    
    <script src="../assets/js/riwayat.js"></script>
</body>
</html>