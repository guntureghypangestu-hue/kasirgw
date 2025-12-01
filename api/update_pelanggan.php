<?php
header('Content-Type: application/json');
require_once 'db.php';

 $pelangganID = $_POST['PelangganID'];
 $namaPelanggan = $_POST['NamaPelanggan'];
 $alamat = $_POST['Alamat'];
 $nomorTelepon = $_POST['NomorTelepon'];

if (empty($namaPelanggan) || !is_numeric($pelangganID)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
    exit;
}

 $sql = "UPDATE kasir_pelanggan SET NamaPelanggan = ?, Alamat = ?, NomorTelepon = ? WHERE PelangganID = ?";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("sssi", $namaPelanggan, $alamat, $nomorTelepon, $pelangganID);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Pelanggan berhasil diperbarui.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal memperbarui pelanggan.']);
}

 $stmt->close();
 $conn->close();
?>