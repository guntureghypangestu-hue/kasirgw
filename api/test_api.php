<?php
// Matikan semua tampilan error untuk memastikan output JSON bersih
error_reporting(0);
ini_set('display_errors', 0);

header('Content-Type: application/json');

// Kirim respons JSON yang sudah pasti benar
echo json_encode([
    'success' => true,
    'message' => 'API Diagnosis Berhasil!',
    'data' => [
        ['ProdukID' => 1, 'NamaProduk' => 'Test Produk 1', 'Harga' => 10000, 'Stok' => 50],
        ['ProdukID' => 2, 'NamaProduk' => 'Test Produk 2', 'Harga' => 20000, 'Stok' => 30]
    ]
]);
?>