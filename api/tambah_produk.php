<?php
header('Content-Type: application/json');
require_once 'db.php';

// Mendapatkan data dari POST request
 $namaProduk = $_POST['NamaProduk'];
 $harga = $_POST['Harga'];
 $stok = $_POST['Stok'];

// Validasi sederhana
if (empty($namaProduk) || !is_numeric($harga) || !is_numeric($stok)) {
    echo json_encode(['success' => false, 'message' => 'Data tidak valid.']);
    exit;
}

// Prepared statement untuk mencegah SQL Injection
 $sql = "INSERT INTO kasir_produk (NamaProduk, Harga, Stok) VALUES (?, ?, ?)";
 $stmt = $conn->prepare($sql);
 $stmt->bind_param("sdi", $namaProduk, $harga, $stok);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Produk berhasil ditambahkan.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Gagal menambahkan produk.']);
}

 $stmt->close();
 $conn->close();
?>