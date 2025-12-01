<?php
session_start();
require_once 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM kasir_admin WHERE Username = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $admin = $result->fetch_assoc();
        // Verifikasi password
        if (password_verify($password, $admin['Password'])) {
            // Password benar, buat session
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $admin['Username'];
            header('Location: ../pages/kasir.php');
            exit;
        }
    }

    // Jika username salah atau password tidak cocok
    header('Location: ../login.php?error=1');
    exit;
}

 $conn->close();
?>