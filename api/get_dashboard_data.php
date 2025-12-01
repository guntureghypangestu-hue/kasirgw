<?php
header('Content-Type: application/json');
require_once 'db.php';

 $response = [
    'success' => false,
    'data' => [],
    'message' => ''
];

try {
    // 1. Total Penjualan Hari Ini
    $today = date('Y-m-d');
    $sql_today = "SELECT SUM(TotalHarga) as total FROM kasir_penjualan WHERE DATE(TanggalPenjualan) = ?";
    $stmt_today = $conn->prepare($sql_today);
    $stmt_today->bind_param("s", $today);
    $stmt_today->execute();
    $result_today = $stmt_today->get_result();
    // PERBAIKAN: Lakukan casting ke float untuk memastikan tipe datanya angka
    $today_sales = (float) ($result_today->fetch_assoc()['total'] ?? 0);

    // 2. Total Transaksi Bulan Ini
    $this_month = date('Y-m');
    $sql_month = "SELECT COUNT(PenjualanID) as total FROM kasir_penjualan WHERE DATE_FORMAT(TanggalPenjualan, '%Y-%m') = ?";
    $stmt_month = $conn->prepare($sql_month);
    $stmt_month->bind_param("s", $this_month);
    $stmt_month->execute();
    $result_month = $stmt_month->get_result();
    // PERBAIKAN: Lakukan casting ke integer
    $month_transactions = (int) ($result_month->fetch_assoc()['total'] ?? 0);
    
    // 3. Produk Terlaris (berdasarkan jumlah terjual)
    $sql_best_seller = "
        SELECT p.NamaProduk, SUM(dp.JumlahProduk) as total_sold
        FROM kasir_detailpenjualan dp
        JOIN kasir_produk p ON dp.ProdukID = p.ProdukID
        GROUP BY dp.ProdukID
        ORDER BY total_sold DESC
        LIMIT 1
    ";
    $result_best_seller = $conn->query($sql_best_seller);
    $best_seller = $result_best_seller->fetch_assoc()['NamaProduk'] ?? 'Belum ada data';

    // 4. Data Grafik Penjualan 6 Bulan Terakhir
    $sql_chart = "
        SELECT DATE_FORMAT(TanggalPenjualan, '%Y-%m') as month, SUM(TotalHarga) as total
        FROM kasir_penjualan
        WHERE TanggalPenjualan >= DATE_SUB(CURDATE(), INTERVAL 6 MONTH)
        GROUP BY month
        ORDER BY month ASC
    ";
    $result_chart = $conn->query($sql_chart);
    $chart_data = [];
    while($row = $result_chart->fetch_assoc()) {
        // PERBAIKAN: Bangun array secara manual dan casting 'total' ke float
        $chart_data[] = [
            'month' => $row['month'],
            'total' => (float) $row['total']
        ];
    }

    $response['success'] = true;
    $response['data'] = [
        'today_sales' => $today_sales,
        'month_transactions' => $month_transactions,
        'best_seller' => $best_seller,
        'chart_data' => $chart_data
    ];

} catch (Exception $e) {
    $response['message'] = 'Terjadi kesalahan server: ' . $e->getMessage();
}

 $conn->close();
echo json_encode($response);
?>