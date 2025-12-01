<?php
header('Content-Type: application/json');
require_once 'db.php';

 $produkID = $_POST['ProdukID'];
 $namaProduk = $_POST['NamaProduk'];
 $harga = $_POST['Harga'];
 $stok = $_POST['Stok'];

if (empty($namaProduk) || !is_numeric($harga) || !is_numeric($stok) || !is_numeric($produkID)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
    exit;
}

 $sql = "UPDATE kasir_produk SET NamaProduk = ?, Harga = ?, Stok = ? WHERE ProdukID = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("sdii", $namaProduk, $harga, $stok, $produkID);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil diperbarui.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal memperbarui produk.']);
}

 $stmt->close();
 $conn->close();
?>