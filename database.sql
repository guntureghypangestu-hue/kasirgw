CREATE DATABASE IF NOT EXISTS db_pos_umkm;
USE db_pos_umkm;

-- Tabel Pelanggan
CREATE TABLE `kasir_pelanggan` (
  `PelangganID` int(11) NOT NULL AUTO_INCREMENT,
  `NamaPelanggan` varchar(255) NOT NULL,
  `Alamat` text DEFAULT NULL,
  `NomorTelepon` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`PelangganID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Produk
CREATE TABLE `kasir_produk` (
  `ProdukID` int(11) NOT NULL AUTO_INCREMENT,
  `NamaProduk` varchar(255) NOT NULL,
  `Harga` decimal(10,2) NOT NULL,
  `Stok` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`ProdukID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Tabel Penjualan
CREATE TABLE `kasir_penjualan` (
  `PenjualanID` int(11) NOT NULL AUTO_INCREMENT,
  `PelangganID` int(11) DEFAULT NULL,
  `TanggalPenjualan` date NOT NULL,
  `TotalHarga` decimal(10,2) NOT NULL,
  PRIMARY KEY (`PenjualanID`),
  KEY `PelangganID` (`PelangganID`),
  CONSTRAINT `kasir_penjualan_ibfk_1` FOREIGN KEY (`PelangganID`) REFERENCES `kasir_pelanggan` (`PelangganID`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;


-- Tabel untuk Admin
CREATE TABLE `kasir_admin` (
  `AdminID` int(11) NOT NULL AUTO_INCREMENT,
  `Username` varchar(50) NOT NULL UNIQUE,
  `Password` varchar(255) NOT NULL,
  PRIMARY KEY (`AdminID`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Masukkan user admin default (username: admin, password: admin123)
-- Password di-hash menggunakan password_hash()
INSERT INTO `kasir_admin` (`Username`, `Password`) VALUES
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');

-- Tabel Detail Penjualan
CREATE TABLE `kasir_detailpenjualan` (
  `DetailID` int(11) NOT NULL AUTO_INCREMENT,
  `PenjualanID` int(11) NOT NULL,
  `ProdukID` int(11) NOT NULL,
  `JumlahProduk` int(11) NOT NULL,
  `Subtotal` decimal(10,2) NOT NULL,
  PRIMARY KEY (`DetailID`),
  KEY `PenjualanID` (`PenjualanID`),
  KEY `ProdukID` (`ProdukID`),
  CONSTRAINT `kasir_detailpenjualan_ibfk_1` FOREIGN KEY (`PenjualanID`) REFERENCES `kasir_penjualan` (`PenjualanID`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `kasir_detailpenjualan_ibfk_2` FOREIGN KEY (`ProdukID`) REFERENCES `kasir_produk` (`ProdukID`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- Masukkan Data Contoh
INSERT INTO `kasir_pelanggan` (`NamaPelanggan`, `Alamat`, `NomorTelepon`) VALUES
('Budi Santoso', 'Jl. Merdeka No. 10', '08123456789'),
('Siti Aminah', 'Jl. Sudirman No. 25', '08987654321');

INSERT INTO `kasir_produk` (`NamaProduk`, `Harga`, `Stok`) VALUES
('Air Mineral', 5000.00, 100),
('Kentang Goreng', 15000.00, 50),
('Nasi Goreng', 20000.00, 30),
('Es Teh Manis', 7000.00, 80);