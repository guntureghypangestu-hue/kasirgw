<?php
header('Content-Type: application/json');
require_once 'db.php';

 $data = json_decode(file_get_contents("php://input"));
 $pelangganID = $data->pelangganID;

if (!is_numeric($pelangganID)) {
    echo json_encode(['success' => false, 'message' => 'ID Pelanggan tidak valid.']);
    exit;
}

 $sql = "DELETE FROM kasir_pelanggan WHERE PelangganID = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("i", $pelangganID);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Pelanggan berhasil dihapus.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menghapus pelanggan.']);
}

 $stmt->close();
 $conn->close();
?>