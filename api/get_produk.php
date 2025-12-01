<?php
header('Content-Type: application/json');
require_once 'db.php';

 $sql = "SELECT ProdukID, NamaProduk, Harga, Stok FROM kasir_produk WHERE Stok > 0";
 $result = $conn->query($sql);

 $products = [];
if ($result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

echo json_encode($products);

 $conn->close();
?>