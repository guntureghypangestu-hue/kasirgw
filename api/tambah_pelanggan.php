<?php
header('Content-Type: application/json');
require_once 'db.php';

 $namaPelanggan = $_POST['NamaPelanggan'];
 $alamat = $_POST['Alamat'];
 $nomorTelepon = $_POST['NomorTelepon'];

if (empty($namaPelanggan)) {
    echo json_encode(['success' => false, 'message' => 'Nama pelanggan harus diisi.']);
    exit;
}

 $sql = "INSERT INTO kasir_pelanggan (NamaPelanggan, Alamat, NomorTelepon) VALUES (?, ?, ?)";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("sss", $namaPelanggan, $alamat, $nomorTelepon);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Pelanggan berhasil ditambahkan.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan pelanggan.']);
}

 $stmt->close();
 $conn->close();
?>