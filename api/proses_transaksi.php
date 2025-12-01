<?php
header('Content-Type: application/json');
require_once 'db.php';

 $json_data = file_get_contents('php://input');
 $data = json_decode($json_data, true);

if (!isset($data['items']) || !is_array($data['items']) || empty($data['items'])) {
    echo json_encode(['success' => false, 'message' => 'Data item tidak valid atau kosong.']);
    exit;
}

 $conn->begin_transaction();

try {
    $pelangganID = $data['pelangganID'] ?? null;
    $totalHarga = $data['totalHarga'];
    $uangBayar = $data['uangBayar'];
    $metodePembayaran = $data['metodePembayaran']; // Ambil metode pembayaran
    $tanggalPenjualan = date('Y-m-d H:i:s');

    // 1. Insert ke tabel kasir_penjualan
    // PERBAIKAN: Tambahkan MetodePembayaran ke query
    $sql_penjualan = "INSERT INTO kasir_penjualan (PelangganID, TanggalPenjualan, TotalHarga, MetodePembayaran) VALUES (?, ?, ?, ?)";
    $stmt_penjualan = $conn->prepare($sql_penjualan);
    $stmt_penjualan->bind_param("isds", $pelangganID, $tanggalPenjualan, $totalHarga, $metodePembayaran);
    $stmt_penjualan->execute();
    $penjualanID = $conn->insert_id;

    // 2. Loop untuk setiap item di keranjang
    $notaItems = [];
    foreach ($data['items'] as $item) {
        $produkID = $item['produkID'];
        $jumlahProduk = $item['jumlah'];

        $sql_stok = "SELECT Stok, Harga, NamaProduk FROM kasir_produk WHERE ProdukID = ? FOR UPDATE";
        $stmt_stok = $conn->prepare($sql_stok);
        $stmt_stok->bind_param("i", $produkID);
        $stmt_stok->execute();
        $result_stok = $stmt_stok->get_result();
        $produk = $result_stok->fetch_assoc();

        if (!$produk || $produk['Stok'] < $jumlahProduk) {
            throw new Exception("Stok untuk produk ID $produkID tidak mencukupi.");
        }

        $subtotal = $produk['Harga'] * $jumlahProduk;
        
        $notaItems[] = [
            'nama' => $produk['NamaProduk'],
            'jumlah' => $jumlahProduk,
            'subtotal' => $subtotal
        ];

        $sql_detail = "INSERT INTO kasir_detailpenjualan (PenjualanID, ProdukID, JumlahProduk, Subtotal) VALUES (?, ?, ?, ?)";
        $stmt_detail = $conn->prepare($sql_detail);
        $stmt_detail->bind_param("iiid", $penjualanID, $produkID, $jumlahProduk, $subtotal);
        $stmt_detail->execute();

        $stokBaru = $produk['Stok'] - $jumlahProduk;
        $sql_update_stok = "UPDATE kasir_produk SET Stok = ? WHERE ProdukID = ?";
        $stmt_update_stok = $conn->prepare($sql_update_stok);
        $stmt_update_stok->bind_param("ii", $stokBaru, $produkID);
        $stmt_update_stok->execute();
    }

    // Ambil nama pelanggan untuk nota
    $namaPelanggan = 'Pelanggan Umum';
    if ($pelangganID) {
        $sql_cust = "SELECT NamaPelanggan FROM kasir_pelanggan WHERE PelangganID = ?";
        $stmt_cust = $conn->prepare($sql_cust);
        $stmt_cust->bind_param("i", $pelangganID);
        $stmt_cust->execute();
        $result_cust = $stmt_cust->get_result();
        if ($customer = $result_cust->fetch_assoc()) {
            $namaPelanggan = $customer['NamaPelanggan'];
        }
    }

    $conn->commit();

    $kembalian = $uangBayar - $totalHarga;
    $notaData = [
        'penjualanID' => $penjualanID,
        'tanggal' => $tanggalPenjualan,
        'namaPelanggan' => $namaPelanggan,
        'items' => $notaItems,
        'totalHarga' => $totalHarga,
        'uangBayar' => $uangBayar,
        'kembalian' => $kembalian,
        'metodePembayaran' => $metodePembayaran
    ];

    echo json_encode(['success' => true, 'message' => 'Transaksi berhasil.', 'nota' => $notaData]);

} catch (Exception $e) {
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Transaksi gagal: ' . $e->getMessage()]);
}

 $conn->close();
?>