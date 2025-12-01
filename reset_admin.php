<?php
require_once 'api/db.php';

$username = 'admin';
$password = 'admin123'; // Password yang Anda inginkan

// Hapus user admin lama jika ada
$conn->query("DELETE FROM kasir_admin WHERE Username = '$username'");

// Buat password hash yang aman
$passwordHash = password_hash($password, PASSWORD_DEFAULT);

// Insert user admin baru
$sql = "INSERT INTO kasir_admin (Username, Password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $username, $passwordHash);

if ($stmt->execute()) {
    echo "User admin berhasil dibuat/diperbarui!<br>";
    echo "Username: <strong>$username</strong><br>";
    echo "Password: <strong>$password</strong><br><br>";
    echo "<strong>PENTING:</strong> Hapus file 'reset_admin.php' ini sekarang untuk alasan keamanan.";
} else {
    echo "Gagal membuat user admin.";
}

$conn->close();
?>