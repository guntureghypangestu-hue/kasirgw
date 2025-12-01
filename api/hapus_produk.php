<?php
header('Content-Type: application/json');
require_once 'db.php';

 $data = json_decode(file_get_contents("php://input"));
 $produkID = $data->produkID;

if (!is_numeric($produkID)) {
    echo json_encode(['success' => false, 'message' => 'ID Produk tidak valid.']);
    exit;
}

 $sql = "DELETE FROM kasir_produk WHERE ProdukID = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $produkID);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil dihapus.']);
} else {
    // Jika gagal, mungkin karena ada constraint foreign key
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus produk. Mungkin produk sudah terjual.']);
}

 $stmt->close();
 $conn->close();
?>