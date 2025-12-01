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
    <title>Halaman Kasir </title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <!-- Tambahkan Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header>
        <h1>kasir</h1>
        <nav>
            <a href="dashboard.php">Dashboard</a>
            <a href="kasir.php" class="active">Kasir</a>
            <a href="stok.php">Manajemen Stok</a>
            <a href="pelanggan.php">Manajemen Pelanggan</a>
              <a href="riwayat.php">Riwayat</a>
            <a href="../api/logout.php">Logout (<?php echo htmlspecialchars($_SESSION['admin_username']); ?>)</a>
        </nav>
    </header>

    <main class="kasir-container">
        <section class="produk-section">
            <div class="section-header">
                <h2>Daftar Produk</h2>
                <div class="search-bar">
                    <i class="fas fa-search"></i>
                    <input type="text" id="search-input" placeholder="Cari produk...">
                </div>
            </div>
            <div id="product-grid">
                <!-- Produk akan dimuat di sini oleh JavaScript -->
            </div>
        </section>

        <section class="transaksi-section">
            <div class="section-header">
                <h2>Detail Transaksi</h2>
            </div>
            <div class="transaksi-info">
                <label for="pelanggan-select">Pilih Pelanggan:</label>
                <select id="pelanggan-select">
                    <option value="">-- Pelanggan Umum --</option>
                    <!-- Pelanggan akan dimuat di sini oleh JavaScript -->
                </select>
            </div>
            <div class="cart-container">
                <table>
                    <thead>
                        <tr>
                            <th>Produk</th>
                            <th>Harga</th>
                            <th>Jumlah</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="cart-body">
                        <!-- Item keranjang akan dimuat di sini -->
                    </tbody>
                </table>
                <button id="btn-clear-cart" class="btn-clear-cart">
                    <i class="fas fa-trash"></i> Kosongkan Keranjang
                </button>
            </div>
            <div class="total-bayar">
                <h3>Total: Rp <span id="total-harga">0</span></h3>
            </div>
            <button id="btn-lanjut-bayar" class="btn-primary">
                <i class="fas fa-credit-card"></i> Lanjut ke Pembayaran
            </button>
        </section>
    </main>

    <!-- Modal Pembayaran -->
    <div id="payment-modal" class="modal">
        <div class="modal-content">
            <span class="close-btn" onclick="hidePaymentModal()">&times;</span>
            <h2>Detail Pembayaran</h2>
            
            <div class="payment-method">
                <label><strong>Pilih Metode Pembayaran:</strong></label>
                <div>
                    <input type="radio" id="payment-cash" name="payment-method" value="Cash" checked>
                    <label for="payment-cash">Cash</label>
                    <input type="radio" id="payment-qris" name="payment-method" value="QRIS">
                    <label for="payment-qris">QRIS</label>
                </div>
            </div>

            <div id="cash-payment-details" class="payment-details-container active">
                <div class="detail-row">
                    <label>Total Belanja:</label>
                    <span>Rp <span id="modal-total-harga">0</span></span>
                </div>
                <div class="detail-row">
                    <label for="uang-bayar">Uang Bayar:</label>
                    <input type="number" id="uang-bayar" placeholder="Masukkan jumlah uang" autocomplete="off">
                </div>
                <div class="detail-row">
                    <label>Kembalian:</label>
                    <span>Rp <span id="kembalian">0</span></span>
                </div>
            </div>

            <div id="qris-payment-details" class="payment-details-container">
                <div class="detail-row">
                    <label>Total Belanja:</label>
                    <span>Rp <span id="modal-total-harga-qris">0</span></span>
                </div>
                <div class="qris-box">
                    <img src="../assets/images/qris-placeholder.png" alt="QRIS Code">
                    <p>Silakan scan QR Code di atas untuk melakukan pembayaran.</p>
                </div>
            </div>

            <div class="modal-actions">
                <button id="btn-konfirmasi-cetak">Konfirmasi & Cetak Nota</button>
                <button type="button" class="btn-cancel" onclick="hidePaymentModal()">Batal</button>
            </div>
        </div>
    </div>

    <div id="notification" class="notification"></div>
    
    <script src="../assets/js/main.js"></script>
</body>
</html>