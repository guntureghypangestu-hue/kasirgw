<?php
 $host = 'localhost';
 $user = 'root'; // Sesuaikan dengan konfigurasi Anda
 $pass = '';     // Sesuaikan dengan konfigurasi Anda
 $db   = 'db_pos_umkm';

 $conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Koneksi gagal: " . $conn->connect_error);
}
?>