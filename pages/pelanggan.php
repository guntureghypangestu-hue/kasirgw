
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Pelanggan</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <header>
        <h1>VIP</h1>
        <nav>
             <a href="dashboard.php">Dashboard</a>
           <a href="kasir.php">kasir</a>
            <a href="stok.php">Manajemen Stok</a>
            <a href="pelanggan.php" class="active">Manajemen Pelanggan</a>
               <a href="riwayat.php">Riwayat</a>
               
        </nav>
    </header>

    <main class="management-container">
        <section>
            <h2>Manajemen Pelanggan</h2>
            <button id="btn-tambah-pelanggan">Tambah Pelanggan Baru</button>
            
            <div id="form-pelanggan-container" class="form-container" style="display: none;">
                <h3 id="form-title-pelanggan">Tambah Pelanggan Baru</h3>
                <form id="form-pelanggan">
                    <input type="hidden" id="pelanggan-id">
                    <div class="form-group">
                        <label for="nama-pelanggan">Nama Pelanggan</label>
                        <input type="text" id="nama-pelanggan" required>
                    </div>
                    <div class="form-group">
                        <label for="alamat">Alamat</label>
                        <textarea id="alamat"></textarea>
                    </div>
                    <div class="form-group">
                        <label for="nomor-telepon">Nomor Telepon</label>
                        <input type="text" id="nomor-telepon">
                    </div>
                    <div class="form-actions">
                        <button type="submit">Simpan</button>
                        <button type="button" id="btn-batal-pelanggan">Batal</button>
                    </div>
                </form>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Nama Pelanggan</th>
                        <th>Alamat</th>
                        <th>Nomor Telepon</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody id="pelanggan-tbody">
                    <!-- Data pelanggan akan dimuat di sini -->
                </tbody>
            </table>
        </section>
    </main>

    <div id="notification" class="notification"></div>

   <script src="../assets/js/pelanggan_public.js"></script>
</body>
</html>

