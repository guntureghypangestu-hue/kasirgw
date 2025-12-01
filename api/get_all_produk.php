<?php
header('Content-Type: application/json');
require_once 'db.php';

// Siapkan respons default
 $response = [
    'success' => false,
    'data' => [],
    'message' => ''
];

try {
    // Query untuk mengambil semua produk
    $sql = "SELECT ProdukID, NamaProduk, Harga, Stok FROM kasir_produk ORDER BY NamaProduk ASC";
    $result = $conn->query($sql);

    if ($result) {
        $products = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
        }
        // Jika berhasil, isi respons dengan data
        $response['success'] = true;
        $response['data'] = $products;
    } else {
        // Jika query gagal
        $response['message'] = 'Query database gagal dieksekusi.';
    }
} catch (Exception $e) {
    // Tangkap error koneksi atau error fatal lainnya
    $response['message'] = 'Terjadi kesalahan server: ' . $e->getMessage();
}

 $conn->close();

// Cetak respons dalam format JSON
echo json_encode($response);
?>