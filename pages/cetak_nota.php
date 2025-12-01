<?php
// Cek apakah ini adalah pencetakan ulang berdasarkan PenjualanID
if (isset($_GET['penjualanID']) && !isset($_GET['items'])) {
    require_once '../api/db.php';

    $penjualanID = $_GET['penjualanID'];

    // Ambil data penjualan utama
    $sql_penjualan = "
        SELECT p.TanggalPenjualan, p.TotalHarga, p.MetodePembayaran, pel.NamaPelanggan 
        FROM kasir_penjualan p
        LEFT JOIN kasir_pelanggan pel ON p.PelangganID = pel.PelangganID
        WHERE p.PenjualanID = ?
    ";
    $stmt_penjualan = $conn->prepare($sql_penjualan);
    $stmt_penjualan->bind_param("i", $penjualanID);
    $stmt_penjualan->execute();
    $result_penjualan = $stmt_penjualan->get_result();
    $penjualan = $result_penjualan->fetch_assoc();

    if ($penjualan) {
        // Ambil detail item penjualan
        $sql_detail = "
            SELECT pr.NamaProduk, dp.JumlahProduk, dp.Subtotal
            FROM kasir_detailpenjualan dp
            JOIN kasir_produk pr ON dp.ProdukID = pr.ProdukID
            WHERE dp.PenjualanID = ?
        ";
        $stmt_detail = $conn->prepare($sql_detail);
        $stmt_detail->bind_param("i", $penjualanID);
        $stmt_detail->execute();
        $result_detail = $stmt_detail->get_result();
        
        $items = [];
        while($row = $result_detail->fetch_assoc()){
            // Perbaiki: Pastikan nama kunci sama dengan yang di-loop di HTML
            $items[] = [
                'nama' => $row['NamaProduk'],
                'jumlah' => $row['JumlahProduk'],
                'subtotal' => $row['Subtotal']
            ];
        }

        // Isi variabel GET untuk digunakan di HTML
        $_GET['penjualanID'] = $penjualanID;
        $_GET['TanggalPenjualan'] = $penjualan['TanggalPenjualan']; // Tambahkan ini
        $_GET['namaPelanggan'] = $penjualan['NamaPelanggan'] ?: 'Pelanggan Umum';
        $_GET['items'] = json_encode($items);
        $_GET['totalHarga'] = $penjualan['TotalHarga'];
        $_GET['uangBayar'] = $penjualan['TotalHarga']; // Untuk riwayat, uang bayar sama dengan total
        $_GET['kembalian'] = 0;
        $_GET['metodePembayaran'] = $penjualan['MetodePembayaran'];
    }
    $conn->close();
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Cetak Nota</title>
    <style>
        /* Gaya untuk tampilan di layar (pratinjau) */
        body {
            font-family: 'Courier New', Courier, monospace;
            margin: 20px auto;
            padding: 20px;
            width: 350px; /* Lebar sedikit lebih besar dari kertas 80mm */
            border: 1px solid #ccc;
            background-color: #fff;
        }
        .no-print {
            text-align: center;
            margin-top: 20px;
        }
        .no-print button {
            padding: 10px 20px;
            cursor: pointer;
        }

        /* ======================================================== */
        /* Gaya KHUSUS untuk printer (ini yang paling penting) */
        /* ======================================================== */
        @media print {
            /* Atur ukuran kertas dan margin. 80mm adalah ukuran umum */
            @page {
                size: 80mm auto;
                margin: 5mm; /* Margin kecil di setiap sisi */
            }

            /* Reset gaya body untuk cetak */
            body {
                width: auto; /* Biarkan mengikuti ukuran kertas */
                margin: 0;
                padding: 0;
                font-size: 10px; /* Font lebih kecil agar muat banyak */
                line-height: 1.2;
            }

            /* Sembunyikan elemen yang tidak perlu dicetak (tombol) */
            .no-print {
                display: none !important;
            }

            /* Gaya untuk setiap bagian agar rapat */
            .header, .info, .total, .footer {
                margin-bottom: 10px;
                text-align: center;
            }
            
            .info, .total {
                text-align: left;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-bottom: 10px;
                font-size: 10px;
            }

            table th, table td {
                padding: 2px 0; /* Padding minimal */
                border: none; /* Hapus border tabel */
            }

            table th {
                text-align: left;
                border-bottom: 1px dashed #000; /* Garis putus-putus untuk pemisah */
            }

            .total {
                border-top: 1px dashed #000;
                padding-top: 5px;
            }

            .footer {
                margin-top: 15px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1 style="margin: 0;">NOTA PEMBAYARAN</h1>
        <p style="margin: 2px 0;">POS UMKM</p>
        <p style="margin: 2px 0;">Jl. Contoh No. 123, Kota</p>
        <p style="margin: 2px 0;">Telp: 081-2345-6789</p>
    </div>

    <div class="info">
        <p style="margin: 2px 0;"><strong>No. Nota:</strong> <?php echo htmlspecialchars($_GET['penjualanID']); ?></p>
        <!-- Perbaikan: Gunakan variabel TanggalPenjualan yang sudah di-set -->
        <p style="margin: 2px 0;"><strong>Tanggal:</strong> <?php echo date('d M Y H:i:s', strtotime($_GET['TanggalPenjualan'])); ?></p>
        <p style="margin: 2px 0;"><strong>Pelanggan:</strong> <?php echo htmlspecialchars($_GET['namaPelanggan']); ?></p>
        <p style="margin: 2px 0;"><strong>Metode Pembayaran:</strong> <?php echo htmlspecialchars($_GET['metodePembayaran']); ?></p>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width: 50%;">Item</th>
                <th style="width: 15%; text-align: center;">Qty</th>
                <th style="width: 35%; text-align: right;">Subtotal</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $items = json_decode($_GET['items'], true);
            foreach ($items as $item) {
                echo "<tr>";
                // Perbaiki: Pastikan nama kunci sama dengan yang dibuat di PHP
                echo "<td>" . htmlspecialchars($item['nama']) . "</td>";
                echo "<td style='text-align: center;'>" . htmlspecialchars($item['jumlah']) . "</td>";
                echo "<td style='text-align: right;'>" . number_format($item['subtotal'], 0, ',', '.') . "</td>";
                echo "</tr>";
            }
            ?>
        </tbody>
    </table>

    <div class="total">
        <p style="margin: 2px 0; text-align: right;"><strong>Total Belanja:</strong> <?php echo number_format($_GET['totalHarga'], 0, ',', '.'); ?></p>
        <?php if ($_GET['metodePembayaran'] === 'Cash'): ?>
            <p style="margin: 2px 0; text-align: right;"><strong>Uang Bayar:</strong> <?php echo number_format($_GET['uangBayar'], 0, ',', '.'); ?></p>
            <p style="margin: 2px 0; text-align: right;"><strong>Kembalian:</strong> <?php echo number_format($_GET['kembalian'], 0, ',', '.'); ?></p>
        <?php endif; ?>
    </div>

    <div class="footer">
        <p style="margin: 2px 0;">--- TERIMA KASIH ---</p>
        <p style="margin: 2px 0;">Barang yang sudah dibeli</p>
        <p style="margin: 2px 0;">tidak dapat dikembalikan</p>
    </div>

    <div class="no-print">
        <button onclick="window.print()">Cetak Nota</button>
        <button onclick="window.close()">Tutup</button>
    </div>

    <script>
        // Otomatis membuka dialog cetak saat halaman dimuat
        window.onload = function() {
            window.print();
        };
    </script>
</body>
</html>