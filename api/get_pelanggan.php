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
    // Query untuk mengambil SEMUA data pelanggan
    $sql = "SELECT PelangganID, NamaPelanggan, Alamat, NomorTelepon FROM kasir_pelanggan ORDER BY NamaPelanggan ASC";
    $result = $conn->query($sql);

    if ($result) {
        $customers = [];
        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                $customers[] = $row;
            }
        }
        // Jika berhasil, isi respons dengan data
        $response['success'] = true;
        $response['data'] = $customers;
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