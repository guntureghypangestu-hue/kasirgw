<?php
header('Content-Type: application/json');
require_once 'db.php';

 $response = [
    'success' => false,
    'data' => [],
    'pagination' => [],
    'message' => ''
];

try {
    // Ambil parameter pagination
    $page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
    $limit = 10; // Jumlah transaksi per halaman
    $offset = ($page - 1) * $limit;

    // Query untuk mengambil data riwayat dengan JOIN ke tabel pelanggan
    $sql = "
        SELECT 
            p.PenjualanID, 
            p.TanggalPenjualan, 
            pel.NamaPelanggan, 
            p.TotalHarga 
        FROM kasir_penjualan p
        LEFT JOIN kasir_pelanggan pel ON p.PelangganID = pel.PelangganID
        ORDER BY p.PenjualanID DESC 
        LIMIT ? OFFSET ?
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $limit, $offset);
    $stmt->execute();
    $result = $stmt->get_result();

    $transactions = [];
    if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            $transactions[] = $row;
        }
    }

    // Query untuk menghitung total transaksi (untuk keperluan pagination)
    $sql_count = "SELECT COUNT(*) as total FROM kasir_penjualan";
    $result_count = $conn->query($sql_count);
    $total_records = $result_count->fetch_assoc()['total'];
    $total_pages = ceil($total_records / $limit);

    $response['success'] = true;
    $response['data'] = $transactions;
    $response['pagination'] = [
        'current_page' => $page,
        'total_pages' => $total_pages,
        'total_records' => $total_records
    ];

} catch (Exception $e) {
    $response['message'] = 'Terjadi kesalahan server: ' . $e->getMessage();
}

 $conn->close();
echo json_encode($response);
?>