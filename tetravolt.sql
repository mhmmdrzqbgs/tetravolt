-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 05 Sep 2025 pada 11.36
-- Versi server: 8.0.30
-- Versi PHP: 8.3.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tetravolt`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail` int NOT NULL,
  `id_penjualan` int DEFAULT NULL,
  `id_produk` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `harga_jual` decimal(10,2) DEFAULT NULL,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `total_modal_produk` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail`, `id_penjualan`, `id_produk`, `jumlah`, `harga_jual`, `harga_beli`, `subtotal`, `total_modal_produk`) VALUES
(1, 2, 5, 5, 1500.00, 900.00, 7500.00, 4500.00),
(2, 3, 5, 10, 1500.00, 900.00, 15000.00, 9000.00),
(3, 4, 6, 135, 3000.00, 2000.00, 405000.00, 270000.00),
(4, 5, 94, 1, 12717.94, 9067.49, 12717.94, 9067.49),
(5, 5, 42, 1, 6682.50, 5949.13, 6682.50, 5949.13),
(6, 5, 75, 3, 7276.44, 5178.92, 21829.32, 15536.76),
(7, 6, 43, 1, 1295.39, 1082.57, 1295.39, 1082.57),
(8, 6, 23, 3, 5309.44, 4681.03, 15928.32, 14043.09),
(9, 7, 101, 3, 8279.70, 7111.78, 24839.10, 21335.34),
(10, 7, 14, 10, 9727.24, 7119.65, 97272.40, 71196.50),
(11, 8, 87, 2, 8541.99, 6659.80, 17083.98, 13319.60),
(12, 9, 87, 5, 8541.99, 6659.80, 42709.95, 33299.00),
(13, 9, 74, 4, 6529.37, 4653.56, 26117.48, 18614.24),
(14, 10, 108, 3, 68000.00, 50000.00, 204000.00, 150000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_restok`
--

CREATE TABLE `detail_restok` (
  `id_detail` int NOT NULL,
  `id_restok` int DEFAULT NULL,
  `id_produk` int DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `subtotal` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `detail_restok`
--

INSERT INTO `detail_restok` (`id_detail`, `id_restok`, `id_produk`, `jumlah`, `harga_beli`, `subtotal`) VALUES
(1, 1, 1, 200, 100.00, 20000.00),
(2, 2, 6, 100, 500.00, 50000.00),
(3, 3, 52, 150, 2000.00, 300000.00),
(4, 4, 108, 30, 50000.00, 1500000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `kategori`
--

CREATE TABLE `kategori` (
  `id_kategori` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `kategori`
--

INSERT INTO `kategori` (`id_kategori`, `nama`) VALUES
(1, 'Resistor'),
(2, 'Kapasitor'),
(3, 'Transistor'),
(4, 'IC'),
(5, 'Kabel'),
(6, 'LED'),
(7, 'Dioda'),
(8, 'Induktor'),
(9, 'Switch / Saklar'),
(10, 'Mikrokontroler'),
(11, 'Sensor Suhu'),
(12, 'Sensor Cahaya'),
(13, 'Sensor Jarak'),
(14, 'Sensor Gerak'),
(15, 'Motor DC'),
(16, 'Motor Servo'),
(17, 'Motor Stepper'),
(18, 'LCD'),
(19, 'Modul Display'),
(20, 'Buzzer'),
(21, 'Relay'),
(22, 'Potensiometer'),
(23, 'Modul Bluetooth'),
(24, 'Modul WiFi'),
(25, 'Modul GSM'),
(26, 'Modul GPS'),
(27, 'Breadboard'),
(28, 'Power Supply'),
(29, 'Heatsink'),
(30, 'Socket IC'),
(31, 'Antena'),
(32, 'Crystal Oscillator'),
(33, 'Varistor'),
(34, 'Termistor'),
(35, 'Konverter DC-DC'),
(36, 'Inverter'),
(37, 'Papan PCB'),
(38, 'Display 7-Segment'),
(39, 'Konektor'),
(40, 'Jumper Wire'),
(41, 'Modul RFID / NFC'),
(42, 'Modul LoRa'),
(43, 'Modul IR Receiver'),
(44, 'Modul Kamera'),
(45, 'Fan Pendingin'),
(46, 'Fuse / Sekering'),
(47, 'Terminal Block'),
(48, 'Enclosure / Box Project');

-- --------------------------------------------------------

--
-- Struktur dari tabel `log_stok`
--

CREATE TABLE `log_stok` (
  `id_log` int NOT NULL,
  `id_produk` int DEFAULT NULL,
  `jenis` enum('masuk','keluar','penyesuaian') DEFAULT NULL,
  `jumlah` int DEFAULT NULL,
  `sumber` varchar(100) DEFAULT NULL,
  `keterangan` text,
  `id_pengguna` int DEFAULT NULL,
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `log_stok`
--

INSERT INTO `log_stok` (`id_log`, `id_produk`, `jenis`, `jumlah`, `sumber`, `keterangan`, `id_pengguna`, `dibuat_pada`) VALUES
(1, 1, 'masuk', 200, 'Restok', 'Restok dari CV. Tembaga Pura', 1, '2025-04-26 09:34:42'),
(2, 5, 'keluar', 5, 'penjualan', 'Penjualan ID: 2', 1, '2025-04-26 19:56:04'),
(3, 5, 'keluar', 10, 'penjualan', 'Penjualan ID: 3', 1, '2025-04-28 19:02:57'),
(4, 6, 'keluar', 135, 'penjualan', 'Penjualan ID: 4', 1, '2025-04-28 19:04:11'),
(5, 94, 'keluar', 1, 'penjualan', 'Penjualan ID: 5', 1, '2025-04-29 01:20:25'),
(6, 42, 'keluar', 1, 'penjualan', 'Penjualan ID: 5', 1, '2025-04-29 01:20:25'),
(7, 75, 'keluar', 3, 'penjualan', 'Penjualan ID: 5', 1, '2025-04-29 01:20:25'),
(8, 43, 'keluar', 1, 'penjualan', 'Penjualan ID: 6', 1, '2025-05-09 04:12:46'),
(9, 23, 'keluar', 3, 'penjualan', 'Penjualan ID: 6', 1, '2025-05-09 04:12:46'),
(10, 6, 'masuk', 100, 'Restok', 'Restok dari CV. Mitra Persada Elektronika', 1, '2025-05-11 06:37:36'),
(11, 52, 'masuk', 150, 'Restok', 'Restok dari PT. Elektronika Bhina Sejahtera', 1, '2025-05-14 04:03:37'),
(12, 101, 'keluar', 3, 'penjualan', 'Penjualan ID: 7', 2, '2025-05-19 13:51:03'),
(13, 14, 'keluar', 10, 'penjualan', 'Penjualan ID: 7', 2, '2025-05-19 13:51:03'),
(14, 87, 'keluar', 2, 'penjualan', 'Penjualan ID: 8', 2, '2025-05-19 13:51:31'),
(15, 87, 'keluar', 5, 'penjualan', 'Penjualan ID: 9', 2, '2025-05-19 14:06:47'),
(16, 74, 'keluar', 4, 'penjualan', 'Penjualan ID: 9', 2, '2025-05-19 14:06:47'),
(17, 108, 'masuk', 30, 'Restok', 'Restok dari PT. Infinity Cipta Elektronika', 3, '2025-05-19 14:12:37'),
(18, 108, 'keluar', 3, 'penjualan', 'Penjualan ID: 10', 2, '2025-05-19 14:22:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengguna`
--

CREATE TABLE `pengguna` (
  `id_pengguna` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `kata_sandi` varchar(255) DEFAULT NULL,
  `peran` enum('admin','kasir','gudang') DEFAULT 'kasir',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pengguna`
--

INSERT INTO `pengguna` (`id_pengguna`, `nama`, `email`, `kata_sandi`, `peran`, `dibuat_pada`) VALUES
(1, 'Dany Oktavian Wardana', 'admin@tetravolt.com', '0192023a7bbd73250516f069df18b500', 'admin', '2025-04-15 07:25:27'),
(2, 'Aditya Nur Yulistianto', 'kasir@tetravolt.com', 'de28f8f7998f23ab4194b51a6029416f', 'kasir', '2025-04-15 07:25:27'),
(3, 'Rafi Izzulhaq', 'gudang@tetravolt.com', 'cbb7449d78314665f9e7c7dd0a18a68a', 'gudang', '2025-04-15 07:25:27'),
(5, 'Muhammad Rizqi Bagus Trianto', 'owner@tetravolt.com', '0192023a7bbd73250516f069df18b500', 'admin', '2025-05-14 03:56:04');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int NOT NULL,
  `id_pengguna` int DEFAULT NULL,
  `tanggal_penjualan` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_harga` decimal(10,2) DEFAULT NULL,
  `total_modal` decimal(10,2) DEFAULT NULL,
  `keuntungan` decimal(10,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `id_pengguna`, `tanggal_penjualan`, `total_harga`, `total_modal`, `keuntungan`) VALUES
(2, 1, '2025-04-27 02:56:04', 7500.00, 4500.00, 3000.00),
(3, 1, '2025-04-29 02:02:57', 15000.00, 9000.00, 6000.00),
(4, 1, '2025-04-29 02:04:11', 405000.00, 270000.00, 135000.00),
(5, 1, '2025-04-29 08:20:25', 41229.76, 30553.38, 10676.38),
(6, 1, '2025-05-09 11:12:46', 17223.71, 15125.66, 2098.05),
(7, 2, '2025-05-19 20:51:03', 122111.50, 92531.84, 29579.66),
(8, 2, '2025-05-19 20:51:31', 17083.98, 13319.60, 3764.38),
(9, 2, '2025-05-19 21:06:47', 68827.43, 51913.24, 16914.19),
(10, 2, '2025-05-19 21:22:23', 204000.00, 150000.00, 54000.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `produk`
--

CREATE TABLE `produk` (
  `id_produk` int NOT NULL,
  `nama` varchar(100) DEFAULT NULL,
  `id_kategori` int DEFAULT NULL,
  `harga_jual` decimal(10,2) DEFAULT NULL,
  `harga_beli` decimal(10,2) DEFAULT NULL,
  `stok` int DEFAULT NULL,
  `satuan` varchar(20) DEFAULT NULL,
  `stok_minimum` int DEFAULT '5',
  `dibuat_pada` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `produk`
--

INSERT INTO `produk` (`id_produk`, `nama`, `id_kategori`, `harga_jual`, `harga_beli`, `stok`, `satuan`, `stok_minimum`, `dibuat_pada`) VALUES
(1, 'Resistor 1K Ohm', 1, 200.00, 100.00, 290, 'pcs', 100, '2025-04-15 07:25:27'),
(2, 'Resistor 10K Ohm', 1, 250.00, 120.00, 800, 'pcs', 100, '2025-04-15 07:25:27'),
(3, 'Kapasitor 100uF', 2, 500.00, 300.00, 300, 'pcs', 50, '2025-04-15 07:25:27'),
(4, 'Transistor BC547', 3, 750.00, 400.00, 500, 'pcs', 50, '2025-04-15 07:25:27'),
(5, 'IC NE555 Timer', 4, 1500.00, 900.00, 185, 'pcs', 30, '2025-04-15 07:25:27'),
(6, 'Kabel Jumper Male to Male', 5, 3000.00, 2000.00, 115, 'pack', 20, '2025-04-15 07:25:27'),
(7, 'LED Merah 5mm', 6, 350.00, 200.00, 1000, 'pcs', 100, '2025-04-15 07:25:27'),
(8, 'Resistor Toshiba Model 272', 1, 4949.68, 3641.61, 713, 'unit', 28, '2025-04-29 01:17:08'),
(9, 'Kapasitor Fujitsu Seri 251', 2, 6310.73, 5479.54, 942, 'pcs', 66, '2025-04-29 01:17:08'),
(10, 'Transistor Toshiba Model 537', 3, 10253.78, 8165.04, 235, 'pcs', 66, '2025-04-29 01:17:08'),
(11, 'IC Panasonic Seri 827', 4, 1221.50, 973.04, 249, 'pack', 20, '2025-04-29 01:17:08'),
(12, 'Kabel Sony Model 158', 5, 10364.81, 7560.05, 248, 'pack', 48, '2025-04-29 01:17:08'),
(13, 'LED Intel Tipe 821', 6, 12260.84, 8754.01, 799, 'unit', 62, '2025-04-29 01:17:08'),
(14, 'Dioda Fujitsu Tipe 747', 7, 9727.24, 7119.65, 664, 'pack', 65, '2025-04-29 01:17:08'),
(15, 'Relay Intel Model 601', 21, 3767.76, 2920.15, 355, 'unit', 15, '2025-04-29 01:17:08'),
(16, 'Konektor Samsung Tipe 266', 39, 4648.62, 3823.12, 17, 'pcs', 18, '2025-04-29 01:17:08'),
(17, 'Saklar Sharp Seri 327', 9, 12235.44, 9721.42, 953, 'pcs', 68, '2025-04-29 01:17:08'),
(18, 'Potensiometer Panasonic Model 722', 22, 2139.33, 1472.22, 823, 'unit', 51, '2025-04-29 01:17:08'),
(19, 'Kristal Hitachi Model 432', 32, 3831.17, 2927.25, 204, 'unit', 20, '2025-04-29 01:17:08'),
(20, 'Motor Panasonic Seri 454', 15, 2696.55, 2283.96, 698, 'pack', 48, '2025-04-29 01:17:08'),
(21, 'Sensor Philips Seri 980', 14, 5370.92, 4154.38, 902, 'pack', 40, '2025-04-29 01:17:08'),
(22, 'Heatsink Samsung Model 665', 29, 1524.82, 1187.21, 751, 'unit', 16, '2025-04-29 01:17:08'),
(23, 'Fuse Sharp Model 571', 46, 5309.44, 4681.03, 253, 'pcs', 29, '2025-04-29 01:17:08'),
(24, 'Induktor Sharp Tipe 551', 8, 9021.62, 6321.19, 582, 'unit', 15, '2025-04-29 01:17:08'),
(25, 'PCB Sony Tipe 601', 37, 3720.40, 2590.48, 295, 'unit', 50, '2025-04-29 01:17:08'),
(26, 'Kipas Sharp Tipe 670', 45, 12158.71, 9046.44, 817, 'pcs', 47, '2025-04-29 01:17:08'),
(27, 'Buzzer Fujitsu Seri 719', 20, 6619.45, 4889.74, 289, 'pcs', 12, '2025-04-29 01:17:08'),
(28, 'Resistor LG Seri 902', 1, 8490.80, 7263.11, 434, 'pcs', 37, '2025-04-29 01:17:08'),
(29, 'Kapasitor Philips Seri 775', 2, 737.50, 561.17, 448, 'pcs', 25, '2025-04-29 01:17:08'),
(30, 'Transistor Sharp Seri 379', 3, 2264.39, 1623.32, 377, 'pcs', 96, '2025-04-29 01:17:08'),
(31, 'IC Hitachi Seri 388', 4, 3731.95, 2604.80, 255, 'pcs', 76, '2025-04-29 01:17:08'),
(32, 'Kabel Philips Seri 435', 5, 3674.78, 2719.23, 303, 'pack', 31, '2025-04-29 01:17:08'),
(33, 'LED Sony Tipe 666', 6, 6603.11, 5296.07, 660, 'pcs', 26, '2025-04-29 01:17:08'),
(34, 'Dioda Sharp Tipe 281', 7, 6048.06, 5349.51, 793, 'pcs', 73, '2025-04-29 01:17:08'),
(35, 'Relay Intel Seri 318', 21, 3153.63, 2735.50, 249, 'unit', 55, '2025-04-29 01:17:08'),
(36, 'Konektor Intel Seri 235', 39, 9456.18, 6475.40, 120, 'pack', 13, '2025-04-29 01:17:08'),
(37, 'Saklar Hitachi Seri 467', 9, 6297.73, 5147.39, 991, 'pcs', 81, '2025-04-29 01:17:08'),
(38, 'Potensiometer Sony Seri 606', 22, 11421.49, 8187.75, 569, 'unit', 100, '2025-04-29 01:17:08'),
(39, 'Kristal LG Model 240', 32, 8620.99, 6240.91, 851, 'unit', 47, '2025-04-29 01:17:08'),
(40, 'Motor Sharp Tipe 313', 15, 1201.09, 863.73, 994, 'pcs', 53, '2025-04-29 01:17:08'),
(41, 'Sensor Fujitsu Seri 843', 14, 8056.18, 6767.81, 362, 'pack', 30, '2025-04-29 01:17:08'),
(42, 'Heatsink Philips Tipe 464', 29, 6682.50, 5949.13, 654, 'pcs', 55, '2025-04-29 01:17:08'),
(43, 'Fuse Samsung Model 742', 46, 1295.39, 1082.57, 21, 'pcs', 93, '2025-04-29 01:17:08'),
(44, 'Induktor Toshiba Tipe 940', 8, 1627.08, 1092.85, 442, 'pcs', 37, '2025-04-29 01:17:08'),
(45, 'PCB Fujitsu Model 245', 37, 4567.58, 3901.33, 346, 'pack', 62, '2025-04-29 01:17:08'),
(46, 'Kipas Sharp Tipe 519', 45, 11773.77, 8963.78, 833, 'pack', 97, '2025-04-29 01:17:08'),
(47, 'Buzzer Fujitsu Tipe 678', 20, 11693.51, 9254.32, 409, 'pcs', 10, '2025-04-29 01:17:08'),
(48, 'Resistor Hitachi Tipe 736', 1, 11429.14, 8754.11, 760, 'pack', 28, '2025-04-29 01:17:08'),
(49, 'Kapasitor LG Model 343', 2, 12113.53, 8481.30, 262, 'pcs', 31, '2025-04-29 01:17:08'),
(50, 'Transistor Hitachi Tipe 835', 3, 1832.41, 1245.64, 622, 'pcs', 89, '2025-04-29 01:17:08'),
(51, 'IC Fujitsu Seri 253', 4, 7077.68, 6341.90, 358, 'pack', 58, '2025-04-29 01:17:08'),
(52, 'Kabel Samsung Seri 137', 5, 6484.40, 5215.28, 847, 'pcs', 68, '2025-04-29 01:17:08'),
(53, 'LED Panasonic Seri 464', 6, 2860.83, 2041.71, 355, 'unit', 73, '2025-04-29 01:17:08'),
(54, 'Dioda Sharp Tipe 418', 7, 6730.59, 5538.25, 490, 'pcs', 78, '2025-04-29 01:17:08'),
(55, 'Relay Intel Seri 368', 21, 10454.85, 9373.85, 414, 'pack', 25, '2025-04-29 01:17:08'),
(56, 'Konektor Sharp Model 607', 39, 1192.23, 985.95, 45, 'unit', 97, '2025-04-29 01:17:08'),
(57, 'Saklar Intel Seri 894', 9, 13971.13, 9326.67, 790, 'pcs', 77, '2025-04-29 01:17:08'),
(58, 'Potensiometer Hitachi Model 495', 22, 14582.75, 9795.32, 223, 'pcs', 82, '2025-04-29 01:17:08'),
(59, 'Kristal Toshiba Tipe 700', 32, 9062.72, 6901.71, 906, 'unit', 30, '2025-04-29 01:17:08'),
(60, 'Motor Sony Model 966', 15, 8387.92, 7600.25, 845, 'pcs', 82, '2025-04-29 01:17:08'),
(61, 'Sensor Sony Model 471', 14, 3976.31, 3266.31, 516, 'unit', 86, '2025-04-29 01:17:08'),
(62, 'Heatsink Sharp Tipe 101', 29, 10605.23, 7989.23, 462, 'pcs', 53, '2025-04-29 01:17:08'),
(63, 'Fuse Samsung Seri 591', 46, 12487.96, 9144.11, 688, 'unit', 88, '2025-04-29 01:17:08'),
(64, 'Induktor Panasonic Tipe 662', 8, 11379.14, 9392.74, 860, 'pcs', 77, '2025-04-29 01:17:08'),
(65, 'PCB Sony Tipe 774', 37, 8756.02, 6574.21, 974, 'pack', 90, '2025-04-29 01:17:08'),
(66, 'Kipas Hitachi Seri 493', 45, 9252.54, 7670.16, 301, 'pcs', 64, '2025-04-29 01:17:08'),
(67, 'Buzzer Philips Model 650', 20, 6760.52, 5509.02, 360, 'pcs', 100, '2025-04-29 01:17:08'),
(68, 'Resistor Sharp Tipe 965', 1, 725.73, 556.31, 813, 'pack', 99, '2025-04-29 01:17:08'),
(69, 'Kapasitor Intel Model 469', 2, 5471.58, 4909.24, 944, 'unit', 91, '2025-04-29 01:17:08'),
(70, 'Transistor Intel Tipe 116', 3, 5882.58, 3941.11, 172, 'pack', 34, '2025-04-29 01:17:08'),
(71, 'IC Toshiba Seri 816', 4, 7270.11, 5221.40, 265, 'pack', 40, '2025-04-29 01:17:08'),
(72, 'Kabel Philips Tipe 876', 5, 10521.82, 9301.72, 468, 'pcs', 67, '2025-04-29 01:17:08'),
(73, 'LED Hitachi Seri 202', 6, 11192.84, 9601.04, 955, 'pcs', 64, '2025-04-29 01:17:08'),
(74, 'Dioda Sharp Model 358', 7, 6529.37, 4653.56, 370, 'pack', 51, '2025-04-29 01:17:08'),
(75, 'Relay LG Model 130', 21, 7276.44, 5178.92, 214, 'unit', 59, '2025-04-29 01:17:08'),
(76, 'Konektor Sharp Seri 740', 39, 9506.04, 6894.23, 852, 'pcs', 84, '2025-04-29 01:17:08'),
(77, 'Saklar Fujitsu Model 949', 9, 7826.65, 5903.49, 295, 'unit', 13, '2025-04-29 01:17:08'),
(78, 'Potensiometer Sharp Model 634', 22, 2022.50, 1785.73, 895, 'unit', 56, '2025-04-29 01:17:08'),
(79, 'Kristal Samsung Tipe 295', 32, 10009.95, 7314.23, 492, 'pcs', 50, '2025-04-29 01:17:08'),
(80, 'Motor Samsung Model 502', 15, 13592.96, 9100.04, 793, 'pack', 45, '2025-04-29 01:17:08'),
(81, 'Sensor Sharp Seri 245', 14, 7770.44, 6158.80, 323, 'pack', 17, '2025-04-29 01:17:08'),
(82, 'Heatsink Sony Tipe 237', 29, 12647.69, 9150.90, 743, 'pack', 15, '2025-04-29 01:17:08'),
(83, 'Fuse Hitachi Tipe 943', 46, 8067.27, 5771.99, 656, 'unit', 33, '2025-04-29 01:17:08'),
(84, 'Induktor Toshiba Seri 932', 8, 1703.34, 1286.59, 842, 'unit', 35, '2025-04-29 01:17:08'),
(85, 'PCB Philips Model 817', 37, 10218.87, 7232.39, 539, 'unit', 29, '2025-04-29 01:17:08'),
(86, 'Kipas Fujitsu Seri 256', 45, 1156.37, 866.71, 666, 'pack', 14, '2025-04-29 01:17:08'),
(87, 'Buzzer Toshiba Tipe 297', 20, 8541.99, 6659.80, 247, 'unit', 76, '2025-04-29 01:17:08'),
(88, 'Resistor Sony Seri 441', 1, 10582.13, 9170.35, 800, 'pack', 17, '2025-04-29 01:17:08'),
(89, 'Kapasitor Hitachi Tipe 940', 2, 5964.99, 5417.87, 803, 'pcs', 23, '2025-04-29 01:17:08'),
(90, 'Transistor Sharp Seri 460', 3, 7304.23, 5917.60, 397, 'pack', 56, '2025-04-29 01:17:08'),
(91, 'IC LG Tipe 424', 4, 10900.38, 9292.42, 138, 'pcs', 53, '2025-04-29 01:17:08'),
(92, 'Kabel Intel Tipe 145', 5, 4984.55, 4431.44, 328, 'unit', 16, '2025-04-29 01:17:08'),
(93, 'LED Intel Seri 272', 6, 5592.74, 3899.89, 89, 'unit', 16, '2025-04-29 01:17:08'),
(94, 'Dioda Fujitsu Model 718', 7, 12717.94, 9067.49, 697, 'unit', 82, '2025-04-29 01:17:08'),
(95, 'Relay Fujitsu Model 285', 21, 1124.75, 791.54, 205, 'unit', 18, '2025-04-29 01:17:08'),
(96, 'Konektor Toshiba Tipe 226', 39, 830.04, 748.77, 423, 'pack', 98, '2025-04-29 01:17:08'),
(97, 'Saklar Samsung Model 567', 9, 11204.27, 8012.18, 721, 'unit', 70, '2025-04-29 01:17:08'),
(98, 'Potensiometer LG Tipe 648', 22, 12307.63, 8690.04, 889, 'unit', 13, '2025-04-29 01:17:08'),
(99, 'Kristal Hitachi Tipe 956', 32, 10302.28, 8352.44, 988, 'pcs', 70, '2025-04-29 01:17:08'),
(100, 'Motor Samsung Tipe 628', 15, 7826.63, 6442.56, 47, 'pcs', 58, '2025-04-29 01:17:08'),
(101, 'Sensor Toshiba Tipe 661', 14, 8279.70, 7111.78, 805, 'pcs', 91, '2025-04-29 01:17:08'),
(102, 'Heatsink Panasonic Seri 436', 29, 12263.35, 9483.19, 919, 'pack', 96, '2025-04-29 01:17:08'),
(103, 'Fuse Sharp Tipe 331', 46, 3374.46, 2782.76, 184, 'pcs', 55, '2025-04-29 01:17:08'),
(104, 'Induktor Panasonic Tipe 999', 8, 5600.30, 4497.10, 588, 'pcs', 59, '2025-04-29 01:17:08'),
(105, 'PCB Intel Tipe 266', 37, 10292.70, 9337.86, 409, 'pack', 32, '2025-04-29 01:17:08'),
(106, 'Kipas Sony Tipe 125', 45, 10861.06, 8328.81, 49, 'pcs', 24, '2025-04-29 01:17:08'),
(107, 'Buzzer Intel Seri 251', 20, 10810.45, 7894.09, 398, 'pcs', 63, '2025-04-29 01:17:08'),
(108, 'ESP32 8266', 10, 68000.00, 50000.00, 47, 'unit', 5, '2025-05-19 14:10:53');

-- --------------------------------------------------------

--
-- Struktur dari tabel `restok`
--

CREATE TABLE `restok` (
  `id_restok` int NOT NULL,
  `nama_supplier` varchar(100) DEFAULT NULL,
  `tanggal_restok` datetime DEFAULT CURRENT_TIMESTAMP,
  `total_pengeluaran` decimal(10,2) DEFAULT NULL,
  `id_pengguna` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `restok`
--

INSERT INTO `restok` (`id_restok`, `nama_supplier`, `tanggal_restok`, `total_pengeluaran`, `id_pengguna`) VALUES
(1, 'CV. Tembaga Pura', '2025-04-26 16:34:42', 20000.00, 1),
(2, 'CV. Mitra Persada Elektronika', '2025-05-11 13:37:36', 50000.00, 1),
(3, 'PT. Elektronika Bhina Sejahtera', '2025-05-14 11:03:37', 300000.00, 1),
(4, 'PT. Infinity Cipta Elektronika', '2025-05-19 21:12:37', 1500000.00, 3);

--
-- Indexes for dumped tables
--

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `detail_restok`
--
ALTER TABLE `detail_restok`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_restok` (`id_restok`),
  ADD KEY `id_produk` (`id_produk`);

--
-- Indeks untuk tabel `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id_kategori`);

--
-- Indeks untuk tabel `log_stok`
--
ALTER TABLE `log_stok`
  ADD PRIMARY KEY (`id_log`),
  ADD KEY `id_produk` (`id_produk`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  ADD PRIMARY KEY (`id_pengguna`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- Indeks untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id_produk`),
  ADD KEY `id_kategori` (`id_kategori`);

--
-- Indeks untuk tabel `restok`
--
ALTER TABLE `restok`
  ADD PRIMARY KEY (`id_restok`),
  ADD KEY `id_pengguna` (`id_pengguna`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT untuk tabel `detail_restok`
--
ALTER TABLE `detail_restok`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT untuk tabel `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id_kategori` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT untuk tabel `log_stok`
--
ALTER TABLE `log_stok`
  MODIFY `id_log` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `pengguna`
--
ALTER TABLE `pengguna`
  MODIFY `id_pengguna` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT untuk tabel `produk`
--
ALTER TABLE `produk`
  MODIFY `id_produk` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT untuk tabel `restok`
--
ALTER TABLE `restok`
  MODIFY `id_restok` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`),
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `detail_restok`
--
ALTER TABLE `detail_restok`
  ADD CONSTRAINT `detail_restok_ibfk_1` FOREIGN KEY (`id_restok`) REFERENCES `restok` (`id_restok`),
  ADD CONSTRAINT `detail_restok_ibfk_2` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`);

--
-- Ketidakleluasaan untuk tabel `log_stok`
--
ALTER TABLE `log_stok`
  ADD CONSTRAINT `log_stok_ibfk_1` FOREIGN KEY (`id_produk`) REFERENCES `produk` (`id_produk`),
  ADD CONSTRAINT `log_stok_ibfk_2` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD CONSTRAINT `penjualan_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);

--
-- Ketidakleluasaan untuk tabel `produk`
--
ALTER TABLE `produk`
  ADD CONSTRAINT `produk_ibfk_1` FOREIGN KEY (`id_kategori`) REFERENCES `kategori` (`id_kategori`);

--
-- Ketidakleluasaan untuk tabel `restok`
--
ALTER TABLE `restok`
  ADD CONSTRAINT `restok_ibfk_1` FOREIGN KEY (`id_pengguna`) REFERENCES `pengguna` (`id_pengguna`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
