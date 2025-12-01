<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Stok - POS UMKM</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>Manajemen Stok</h1>
        <nav>
             <a href="dashboard.php">Dashboard</a>
            <a href="kasir.php">kasir</a>
            <a href="stok.php" class="active">Manajemen Stok</a>
            <a href="pelanggan.php">Manajemen Pelanggan</a>
                <a href="riwayat.php">Riwayat</a>
                
        </nav>
    </header>

    <main class="management-container">
        <section>
            <h2>Manajemen Stok Produk</h2>
            <button id="btn-tambah-produk">Tambah Produk Baru</button>
            
            <!-- Form untuk Tambah/Edit Produk (Awalnya Tersembunyi) -->
            <div id="form-produk-container" class="form-container" style="display: none;">
                <h3 id="form-title">Tambah Produk Baru</h3>
                <form id="form-produk">
                    <input type="hidden" id="produk-id">
                    <div class="form-group">
                        <label for="nama-produk">Nama Produk</label>
                        <input type="text" id="nama-produk" required>
                    </div>
                    <div class="form-group">
                        <label for="harga">Harga</label>
                        <input type="number" id="harga" step="0.01" required>
                    </div>
                    <div class="form-group">
                        <label for="stok">Stok</label>
                        <input type="number" id="stok" required>
                    </div>
                    <div class="form-actions">
                        <button type="submit">Simpan</button>
                        <button type="button" id="btn-batal">Batal</button>
                    </div>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Produk</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="produk-tbody">
                    <!-- Data produk akan dimuat di sini -->
                </tbody>
            </table>
        </section>
    </main>

    <div id="notification" class="notification"></div>
    
   <script src="../assets/js/stok_public.js"></script>
</body>
</html>