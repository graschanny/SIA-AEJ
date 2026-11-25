-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Waktu pembuatan: 25 Nov 2026 pada 15.12
-- Versi server: 8.0.30
-- Versi PHP: 8.3.15

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Basis data: `sia`
--

-- --------------------------------------------------------

--
-- Struktur dari tabel `barang`
--

CREATE TABLE `barang` (
  `id_barang` int NOT NULL,
  `kode_barang` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `barcode` varchar(100) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `nama_barang` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `harga_beli` int DEFAULT NULL,
  `harga_jual` int DEFAULT NULL,
  `harga_diskon` int DEFAULT '0',
  `stok` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `barang`
--

INSERT INTO `barang` (`id_barang`, `kode_barang`, `barcode`, `nama_barang`, `foto`, `harga_beli`, `harga_jual`, `harga_diskon`, `stok`) VALUES
(1, 'BRG001', '8992761131102', 'Kertas HVS A5', NULL, 40365, 50000, 45000, 133),
(2, 'BRG002', NULL, 'Tinta Printer Hitam', NULL, 70000, 85000, 0, 47),
(7, 'BRG003', NULL, 'Setrika Maspion', NULL, 1000, 1500, 1199, 16),
(8, 'BRG008', NULL, 'Binder B5', NULL, 8000, 10000, 0, 20),
(10, 'BRG010', NULL, 'Pulpen', NULL, 1000, 1500, 0, 3),
(11, 'BRG011', NULL, 'bolpoin', NULL, 2125, 2500, 0, 0),
(12, 'BRG012', NULL, 'pensil', NULL, 2833, 2500, 0, 6),
(13, 'BRG013', NULL, 'penghapus', NULL, 4000, 5000, 0, 11),
(14, 'BRG014', NULL, 'buku', NULL, 7500, 9000, 0, 10),
(15, 'BRG015', NULL, 'raket', NULL, 4833, 5000, 0, 6),
(16, 'BRG016', NULL, 'Senter SWAT', 'brg_1792129138_325.png', 45000, 60000, 0, 2),
(17, 'BRG0017', NULL, 'Raket Luby', 'brg_1792129168_757.png', 53000, 65000, 0, 0),
(18, 'BRG0018', NULL, 'Cosmos CRJ-3307', 'brg_1792129196_291.png', 260000, 325000, 0, 2),
(19, 'BRG0019', '8719514286429', 'Philips lampu 9W', 'brg_1792654855_740.jpeg', 30000, 40000, 0, 3),
(21, 'BRG0020', '888 6022 882013', 'Alkaline Lampu Lipat 2 in 1', 'brg_1792655489_660.jpeg', 19000, 25000, 0, 0);

-- --------------------------------------------------------

--
-- Struktur dari tabel `bukti_nota_penerimaan`
--

CREATE TABLE `bukti_nota_penerimaan` (
  `id_bukti` int NOT NULL,
  `id_penerimaan` int NOT NULL,
  `nama_file` varchar(255) COLLATE utf8mb4_general_ci NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `bukti_nota_penerimaan`
--

INSERT INTO `bukti_nota_penerimaan` (`id_bukti`, `id_penerimaan`, `nama_file`) VALUES
(1, 4, 'NOTA_1785391485_206.jpeg'),
(2, 4, 'NOTA_1785391485_770.jpeg'),
(3, 5, 'NOTA_1785392382_760.jpeg'),
(4, 6, 'NOTA_1785392458_193.png'),
(5, 7, 'NOTA_1785392721_680.jpeg'),
(6, 8, 'NOTA_1785392747_195.jpeg'),
(7, 15, 'NOTA_1791284386_106.jpg');

-- --------------------------------------------------------

--
-- Struktur dari tabel `coa`
--

CREATE TABLE `coa` (
  `kode_akun` varchar(20) NOT NULL,
  `nama_akun` varchar(150) NOT NULL,
  `kelompok_akun` enum('Aset','Kewajiban','Ekuitas','Pendapatan','HPP','Beban') NOT NULL,
  `saldo_normal` enum('Debet','Kredit') NOT NULL,
  `saldo_awal` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `coa`
--

INSERT INTO `coa` (`kode_akun`, `nama_akun`, `kelompok_akun`, `saldo_normal`, `saldo_awal`, `keterangan`, `created_at`, `updated_at`) VALUES
('101', 'Kas', 'Aset', 'Debet', 0.00, 'Aset Lancar', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('102', 'Bank', 'Aset', 'Debet', 0.00, 'Aset Lancar', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('103', 'Piutang Dagang', 'Aset', 'Debet', 0.00, 'Aset Lancar', '2026-10-29 06:22:16', '2026-11-20 07:25:42'),
('104', 'Persediaan Barang Dagang', 'Aset', 'Debet', 10004626.00, 'Aset Lancar', '2026-10-29 06:22:16', '2026-11-20 07:36:19'),
('122', 'Akumulasi Penyusutan Peralatan', 'Aset', 'Kredit', 0.00, 'Kontra Aset', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('201', 'Utang Dagang', 'Kewajiban', 'Kredit', 1500000.00, 'Kewajiban Lancar', '2026-10-29 06:22:16', '2026-11-22 06:34:29'),
('202', 'Utang Beban', 'Kewajiban', 'Kredit', 0.00, 'Kewajiban Lancar (misal: gaji yang belum dibayar)', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('301', 'Modal Pemilik', 'Ekuitas', 'Kredit', 0.00, 'Modal Pemilik', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('302', 'Prive Pemilik', 'Ekuitas', 'Debet', 0.00, 'Penarikan modal untuk kepentingan pribadi', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('401', 'Pendapatan Penjualan', 'Pendapatan', 'Kredit', 0.00, 'Pendapatan Penjualan', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('402', 'Potongan Penjualan', 'Pendapatan', 'Debet', 0.00, 'Kontra Pendapatan', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('403', 'Retur Penjualan', 'Pendapatan', 'Debet', 0.00, 'Kontra Pendapatan', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('501', 'Harga Pokok Penjualan (HPP)', 'HPP', 'Debet', 0.00, 'Beban Pokok Penjualan', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('601', 'Beban Listrik, Air & Internet', 'Beban', 'Debet', 0.00, 'Beban Operasional', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('602', 'Beban Penyusutan Peralatan', 'Beban', 'Debet', 0.00, 'Beban Operasional', '2026-10-29 06:22:16', '2026-10-29 06:22:16'),
('603', 'Beban Lain-Lain / Operasional', 'Beban', 'Debet', 0.00, 'Beban Operasional', '2026-10-29 06:22:16', '2026-10-29 06:22:16');

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penerimaan`
--

CREATE TABLE `detail_penerimaan` (
  `id_detail` int NOT NULL,
  `id_penerimaan` int NOT NULL,
  `id_barang` int NOT NULL,
  `harga_beli` int NOT NULL,
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penerimaan`
--

INSERT INTO `detail_penerimaan` (`id_detail`, `id_penerimaan`, `id_barang`, `harga_beli`, `jumlah`, `subtotal`) VALUES
(1, 4, 9, 5000, 20, 100000),
(2, 4, 7, 7000, 5, 35000),
(3, 5, 10, 1000, 1, 1000),
(4, 6, 10, 1250, 2, 2500),
(5, 7, 11, 2000, 1, 2000),
(6, 8, 11, 2250, 1, 2250),
(7, 9, 12, 2000, 2, 4000),
(8, 10, 13, 4000, 11, 44000),
(9, 11, 14, 7500, 10, 75000),
(10, 12, 12, 3000, 5, 15000),
(11, 13, 15, 4000, 1, 4000),
(12, 14, 15, 5000, 5, 25000),
(13, 15, 16, 45000, 5, 225000),
(14, 16, 1, 41000, 50, 2050000),
(17, 19, 21, 20000, 2, 40000),
(18, 20, 21, 21000, 3, 63000);

-- --------------------------------------------------------

--
-- Struktur dari tabel `detail_penjualan`
--

CREATE TABLE `detail_penjualan` (
  `id_detail` int NOT NULL,
  `id_penjualan` int NOT NULL,
  `id_barang` int NOT NULL,
  `harga_satuan` int NOT NULL,
  `diskon` int NOT NULL DEFAULT '0',
  `jumlah` int NOT NULL,
  `subtotal` int NOT NULL,
  `harga_beli` decimal(15,2) DEFAULT '0.00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `detail_penjualan`
--

INSERT INTO `detail_penjualan` (`id_detail`, `id_penjualan`, `id_barang`, `harga_satuan`, `diskon`, `jumlah`, `subtotal`, `harga_beli`) VALUES
(1, 1, 1, 50000, 0, 1, 50000, 40365.00),
(2, 2, 2, 85000, 0, 1, 85000, 70000.00),
(3, 3, 7, 1500, 0, 1, 1500, 1000.00),
(4, 4, 1, 50000, 0, 1, 50000, 40365.00),
(5, 5, 1, 50000, 0, 1, 50000, 40365.00),
(6, 6, 1, 50000, 0, 1, 50000, 40365.00),
(7, 7, 2, 85000, 0, 1, 85000, 70000.00),
(8, 8, 1, 50000, 0, 1, 50000, 40365.00),
(9, 9, 1, 50000, 0, 1, 50000, 40365.00),
(10, 10, 1, 45000, 0, 1, 45000, 40365.00),
(11, 10, 2, 85000, 0, 1, 85000, 70000.00),
(12, 11, 11, 2500, 0, 1, 2500, 2125.00),
(13, 12, 1, 45000, 0, 1, 45000, 40365.00),
(14, 13, 1, 45000, 0, 1, 45000, 40365.00),
(15, 14, 1, 50000, 0, 1, 50000, 40365.00),
(16, 15, 1, 50000, 0, 1, 50000, 40365.00),
(17, 16, 1, 50000, 0, 1, 50000, 40365.00),
(18, 17, 1, 50000, 0, 1, 50000, 40365.00),
(19, 18, 16, 50000, 0, 1, 50000, 45000.00),
(20, 19, 19, 35000, 0, 1, 35000, 30000.00),
(21, 19, 21, 25000, 0, 1, 25000, 15000.00),
(22, 20, 21, 25000, 5000, 1, 20000, 15000.00),
(25, 23, 21, 25000, 0, 1, 25000, 15000.00),
(26, 24, 19, 40000, 0, 1, 40000, 30000.00),
(27, 25, 1, 50000, 0, 1, 50000, 40365.00),
(28, 26, 1, 50000, 0, 1, 50000, 40365.00),
(29, 27, 1, 50000, 0, 1, 50000, 40365.00),
(30, 28, 21, 25000, 0, 7, 175000, 19000.00),
(31, 29, 1, 50000, 0, 1, 50000, 40365.00);

-- --------------------------------------------------------

--
-- Struktur dari tabel `jenis_kode_barang`
--

CREATE TABLE `jenis_kode_barang` (
  `id_jenis` int NOT NULL,
  `kode_prefix` varchar(10) NOT NULL,
  `keterangan` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `jenis_kode_barang`
--

INSERT INTO `jenis_kode_barang` (`id_jenis`, `kode_prefix`, `keterangan`, `created_at`) VALUES
(1, 'BRG', 'Barang Umum', '2026-09-24 12:48:32'),
(2, 'ELK', 'Elektronik', '2026-09-24 12:48:32');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_piutang`
--

CREATE TABLE `pembayaran_piutang` (
  `id_pembayaran` int NOT NULL,
  `id_penjualan` int DEFAULT NULL,
  `id_saldo_awal_piutang` int DEFAULT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `metode_bayar` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Tunai / Cash',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bukti_bayar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran_piutang`
--

INSERT INTO `pembayaran_piutang` (`id_pembayaran`, `id_penjualan`, `id_saldo_awal_piutang`, `tanggal_bayar`, `jumlah_bayar`, `metode_bayar`, `keterangan`, `bukti_bayar`, `created_at`) VALUES
(1, 25, NULL, '2026-11-23', 25000.00, 'Tunai / Cash', 'Uang Muka (DP) Penjualan', NULL, '2026-11-23 01:26:25'),
(2, 25, NULL, '2026-11-23', 25000.00, 'Tunai / Cash', '', NULL, '2026-11-23 01:27:10'),
(3, 26, NULL, '2026-11-23', 30000.00, 'Tunai / Cash', 'Uang Muka (DP) Penjualan', NULL, '2026-11-23 01:28:26'),
(4, 27, NULL, '2026-11-23', 50000.00, 'Tunai / Cash', 'Pelunasan', NULL, '2026-11-23 01:34:57'),
(5, 26, NULL, '2026-11-23', 20000.00, 'Tunai / Cash', '', NULL, '2026-11-23 01:35:47'),
(6, 29, NULL, '2026-11-23', 10000.00, 'Tunai / Cash', 'Uang Muka (DP) Penjualan', NULL, '2026-11-23 10:20:20'),
(7, 29, NULL, '2026-11-25', 20000.00, 'Tunai / Cash', '', NULL, '2026-11-25 01:32:43');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pembayaran_supplier`
--

CREATE TABLE `pembayaran_supplier` (
  `id_pembayaran` int NOT NULL,
  `id_penerimaan` int NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `jumlah_bayar` decimal(15,2) NOT NULL,
  `metode_bayar` varchar(50) COLLATE utf8mb4_general_ci DEFAULT 'Transfer Bank',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `bukti_bayar` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `pembayaran_supplier`
--

INSERT INTO `pembayaran_supplier` (`id_pembayaran`, `id_penerimaan`, `tanggal_bayar`, `jumlah_bayar`, `metode_bayar`, `keterangan`, `bukti_bayar`) VALUES
(1, 8, '2026-07-30', 2250.00, 'Transfer Bank', '', NULL),
(2, 7, '2026-07-30', 2000.00, 'Tunai / Cash', 'sudah dp 50%', NULL),
(3, 6, '2026-07-30', 2500.00, 'Transfer Bank', '', 'BAYAR_1785394532_125.jpeg'),
(4, 14, '2026-10-06', 25000.00, 'Transfer Bank', '', 'BAYAR_1791287580_356.png'),
(5, 20, '2026-11-25', 33000.00, 'Tunai / Cash', '', NULL),
(6, 20, '2026-11-25', 15000.00, 'Transfer Bank', '', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penerimaan`
--

CREATE TABLE `penerimaan` (
  `id_penerimaan` int NOT NULL,
  `no_faktur` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `nama_supplier` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `total_biaya` int DEFAULT '0',
  `total_dibayar` decimal(15,2) DEFAULT '0.00',
  `status_bayar` enum('Belum Lunas','Sebagian','Lunas') COLLATE utf8mb4_general_ci DEFAULT 'Belum Lunas',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penerimaan`
--

INSERT INTO `penerimaan` (`id_penerimaan`, `no_faktur`, `tanggal`, `jatuh_tempo`, `nama_supplier`, `total_biaya`, `total_dibayar`, `status_bayar`, `keterangan`) VALUES
(4, 'nota 1', '2026-07-30', '2026-07-30', 'A', 135000, 0.00, 'Belum Lunas', ''),
(5, 'nota 2', '2026-07-30', '2026-07-30', 'B', 1000, 0.00, 'Belum Lunas', ''),
(6, 'nota 3', '2026-07-30', '2026-07-30', 'C', 2500, 2500.00, 'Lunas', ''),
(7, 'nota 4', '2026-07-30', '2026-07-30', 'A', 2000, 2000.00, 'Lunas', ''),
(8, 'nota 5', '2026-07-30', '2026-07-30', 'B', 2250, 2250.00, 'Lunas', ''),
(9, 'nota 6', '2026-09-07', '2026-07-30', 'D', 4000, 0.00, 'Belum Lunas', ''),
(10, 'nota 7', '2026-09-07', '2026-07-30', 'C', 44000, 0.00, 'Belum Lunas', ''),
(11, 'nota 8', '2026-09-07', '2026-07-30', 'B', 75000, 0.00, 'Belum Lunas', ''),
(12, 'nota 10', '2026-09-22', '2026-07-30', 'E', 15000, 0.00, 'Belum Lunas', ''),
(13, 'nota 9', '2026-09-23', '2026-07-30', 'F', 4000, 0.00, 'Belum Lunas', ''),
(14, '', '2026-09-23', '2026-09-30', 'A', 25000, 25000.00, 'Lunas', ''),
(15, 'F12567B', '2026-10-06', '2026-12-11', 'Sinar Jaya', 225000, 0.00, 'Belum Lunas', ''),
(16, '', '2026-10-29', '2026-10-29', 'A', 2050000, 0.00, 'Belum Lunas', ''),
(19, 'RCV-261123-0019', '2026-11-23', '2026-12-23', 'PT Asia Sejahtera', 40000, 0.00, 'Belum Lunas', ''),
(20, 'RCV-261123-0020', '2026-11-23', '2026-12-23', 'PT Surya Mas', 63000, 48000.00, 'Sebagian', '');

-- --------------------------------------------------------

--
-- Struktur dari tabel `pengaturan`
--

CREATE TABLE `pengaturan` (
  `kunci` varchar(50) NOT NULL,
  `nilai` text,
  `keterangan` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `pengaturan`
--

INSERT INTO `pengaturan` (`kunci`, `nilai`, `keterangan`) VALUES
('kas_bank_awal', '2601504', 'Saldo Awal Kas Bank / QRIS'),
('kas_laci_awal', '3000000', 'Saldo Awal Kas di Laci Toko'),
('modal_awal_inisial', '10000000', 'Modal Awal Inisial Pendirian Toko'),
('tgl_mulai_operasional', '2026-07-01', 'Tanggal Awal Pembukuan Transaksi');

-- --------------------------------------------------------

--
-- Struktur dari tabel `penjualan`
--

CREATE TABLE `penjualan` (
  `id_penjualan` int NOT NULL,
  `no_nota` varchar(50) COLLATE utf8mb4_general_ci NOT NULL,
  `tanggal` datetime DEFAULT NULL,
  `total_harga` int NOT NULL DEFAULT '0',
  `metode_pembayaran` varchar(50) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Tunai',
  `nama_pelanggan` varchar(150) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `no_telp` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `total_dibayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status_piutang` varchar(30) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Belum Lunas',
  `keterangan_piutang` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penjualan`
--

INSERT INTO `penjualan` (`id_penjualan`, `no_nota`, `tanggal`, `total_harga`, `metode_pembayaran`, `nama_pelanggan`, `no_telp`, `jatuh_tempo`, `total_dibayar`, `status_piutang`, `keterangan_piutang`) VALUES
(1, 'INV-20260718092037', '2026-07-18 00:00:00', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(2, 'INV-20260718092305', '2026-07-18 00:00:00', 85000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(3, 'INV-20260718093806', '2026-07-18 00:00:00', 1500, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(4, 'INV-20260718093923', '2026-07-18 00:00:00', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(5, 'INV-20260718093938', '2026-07-18 00:00:00', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(6, 'INV-20260718094647', '2026-07-18 00:00:00', 50000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(7, 'INV-20260718094753', '2026-07-18 09:47:53', 85000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(8, 'INV-20260718144910', '2026-07-18 14:49:10', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(9, 'INV-20260719095901', '2026-07-19 09:59:01', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(10, 'INV-20260719101839', '2026-07-19 10:18:39', 130000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(11, 'INV-20260730132608', '2026-07-30 13:26:08', 2500, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(12, 'INV-20260804192901', '2026-08-04 19:29:01', 45000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(13, 'INV-20260907090705', '2026-09-07 09:07:05', 45000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(14, 'INV-20260922161453', '2026-09-22 16:14:53', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(15, 'INV-20260922185610', '2026-09-22 18:56:10', 50000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(16, 'INV-20261006111544', '2026-10-06 11:15:44', 50000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(17, 'INV-20261006112647', '2026-10-06 11:26:47', 50000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(18, 'INV-20261006184523', '2026-10-06 18:45:23', 50000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(19, 'INV-20261022151346', '2026-10-22 15:13:46', 60000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(20, 'INV-20261022152327', '2026-10-22 15:23:27', 20000, 'Tunai', NULL, NULL, NULL, 0.00, 'Belum Lunas', NULL),
(23, 'INV-20261123082405', '2026-11-23 08:24:05', 25000, 'Tunai', NULL, NULL, NULL, 0.00, 'Lunas', NULL),
(24, 'INV-20261123082535', '2026-11-23 08:25:35', 40000, 'Midtrans', NULL, NULL, NULL, 0.00, 'Lunas', NULL),
(25, 'INV-20261123082625', '2026-11-23 08:26:25', 50000, 'Piutang', 'Virgin', '081234567890', NULL, 50000.00, 'Lunas', NULL),
(26, 'INV-20261123082826', '2026-11-23 08:28:26', 50000, 'Piutang', 'SMA 1', '081234567898', NULL, 50000.00, 'Lunas', NULL),
(27, 'INV-20261123082913', '2026-11-23 08:29:13', 50000, 'Piutang', 'SMA 1', '081234567898', NULL, 50000.00, 'Lunas', NULL),
(28, 'INV-20261123085511', '2026-11-23 08:55:11', 175000, 'Tunai', NULL, NULL, NULL, 0.00, 'Lunas', NULL),
(29, 'INV-20261123172020', '2026-11-23 17:20:20', 50000, 'Piutang', 'SMA 2', '081234567897', NULL, 30000.00, 'Sebagian', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `penyesuaian_stok`
--

CREATE TABLE `penyesuaian_stok` (
  `id_penyesuaian` int NOT NULL,
  `no_bukti` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `tanggal` datetime DEFAULT CURRENT_TIMESTAMP,
  `id_barang` int NOT NULL,
  `stok_sistem` int NOT NULL,
  `stok_fisik` int NOT NULL,
  `selisih` int NOT NULL,
  `harga_hpp` decimal(15,2) NOT NULL,
  `nominal_selisih` decimal(15,2) NOT NULL,
  `jenis_penyesuaian` enum('Rusak','Hilang','Koreksi Lebih','Penggunaan Internal','Lainnya') COLLATE utf8mb4_general_ci NOT NULL,
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `penyesuaian_stok`
--

INSERT INTO `penyesuaian_stok` (`id_penyesuaian`, `no_bukti`, `tanggal`, `id_barang`, `stok_sistem`, `stok_fisik`, `selisih`, `harga_hpp`, `nominal_selisih`, `jenis_penyesuaian`, `keterangan`) VALUES
(1, 'ADJ-260730-0001', '2026-07-30 13:59:23', 11, 1, 0, -1, 2125.00, -2125.00, 'Rusak', 'patah'),
(2, 'ADJ-260907-0002', '2026-09-07 09:12:11', 12, 2, 1, -1, 2000.00, -2000.00, 'Rusak', ''),
(3, 'ADJ-261006-0003', '2026-10-06 18:17:56', 16, 5, 3, -2, 45000.00, -90000.00, 'Rusak', 'bolep nya ilang 1 cuy\r\n');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saldo_awal_barang`
--

CREATE TABLE `saldo_awal_barang` (
  `id` int NOT NULL,
  `id_barang` int NOT NULL,
  `stok_awal` int NOT NULL DEFAULT '0',
  `harga_pokok` decimal(15,2) NOT NULL DEFAULT '0.00',
  `total_nilai` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saldo_awal_barang`
--

INSERT INTO `saldo_awal_barang` (`id`, `id_barang`, `stok_awal`, `harga_pokok`, `total_nilai`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 1, 137, 40365.00, 5530005.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(2, 2, 47, 70000.00, 3290000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(3, 7, 16, 1000.00, 16000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(4, 8, 20, 8000.00, 160000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(5, 10, 5, 1000.00, 5000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(6, 11, 5, 2125.00, 10625.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-19 08:44:01', '2026-11-20 07:54:23'),
(7, 12, 6, 2833.00, 16998.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(8, 13, 11, 4000.00, 44000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(9, 14, 10, 7500.00, 75000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(10, 15, 6, 4833.00, 28998.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(11, 16, 2, 45000.00, 90000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(12, 17, 1, 53000.00, 53000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(13, 18, 2, 260000.00, 520000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(14, 19, 4, 30000.00, 120000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23'),
(15, 21, 3, 15000.00, 45000.00, 'Saldo Awal per 30 Oktober 2026', '2026-11-20 07:36:19', '2026-11-20 07:54:23');

-- --------------------------------------------------------

--
-- Struktur dari tabel `saldo_awal_piutang`
--

CREATE TABLE `saldo_awal_piutang` (
  `id` int NOT NULL,
  `nama_konsumen` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `no_faktur` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_faktur` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `jumlah_piutang` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `no_telp` varchar(50) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `total_dibayar` decimal(15,2) NOT NULL DEFAULT '0.00',
  `status_piutang` varchar(30) COLLATE utf8mb4_general_ci NOT NULL DEFAULT 'Belum Lunas'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Struktur dari tabel `saldo_awal_utang`
--

CREATE TABLE `saldo_awal_utang` (
  `id` int NOT NULL,
  `id_supplier` int DEFAULT NULL,
  `nama_supplier` varchar(150) COLLATE utf8mb4_general_ci NOT NULL,
  `no_faktur` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `tgl_faktur` date NOT NULL,
  `jatuh_tempo` date DEFAULT NULL,
  `jumlah_utang` decimal(15,2) NOT NULL DEFAULT '0.00',
  `keterangan` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `saldo_awal_utang`
--

INSERT INTO `saldo_awal_utang` (`id`, `id_supplier`, `nama_supplier`, `no_faktur`, `tgl_faktur`, `jatuh_tempo`, `jumlah_utang`, `keterangan`, `created_at`, `updated_at`) VALUES
(1, 5, 'PT Surya Mas', 'FU-01', '2026-11-01', '2026-12-30', 1000000.00, 'Utang Lamp LED', '2026-11-20 07:31:00', '2026-11-22 06:34:29'),
(2, 4, 'APK Electronic', 'FU-02', '2026-11-05', '2026-12-25', 500000.00, 'Utang raket listrik Luby', '2026-11-20 07:31:55', '2026-11-20 07:31:55');

-- --------------------------------------------------------

--
-- Struktur dari tabel `supplier`
--

CREATE TABLE `supplier` (
  `id_supplier` int NOT NULL,
  `nama_supplier` varchar(100) COLLATE utf8mb4_general_ci NOT NULL,
  `no_telp` varchar(20) COLLATE utf8mb4_general_ci DEFAULT NULL,
  `alamat` text COLLATE utf8mb4_general_ci
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `supplier`
--

INSERT INTO `supplier` (`id_supplier`, `nama_supplier`, `no_telp`, `alamat`) VALUES
(1, 'A', '081234567890', NULL),
(2, 'PT Test Supplier Indonesia', '081234567890', NULL),
(3, 'PT Asia Sejahtera', '', NULL),
(4, 'APK Electronic', '', NULL),
(5, 'PT Surya Mas', '', NULL);

-- --------------------------------------------------------

--
-- Struktur dari tabel `tabel_jurnal`
--

CREATE TABLE `tabel_jurnal` (
  `id_jurnal` int NOT NULL,
  `no_bukti` varchar(50) NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `tgl_posting` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `kode_akun` varchar(20) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `debet` decimal(15,2) NOT NULL DEFAULT '0.00',
  `kredit` decimal(15,2) NOT NULL DEFAULT '0.00',
  `cabang` varchar(50) DEFAULT 'D01LP',
  `bisnis` varchar(50) DEFAULT 'PUF',
  `divisi` varchar(50) DEFAULT 'PUF',
  `grup` varchar(50) DEFAULT 'PUF',
  `user_id` varchar(50) DEFAULT '00583',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `tabel_jurnal`
--

INSERT INTO `tabel_jurnal` (`id_jurnal`, `no_bukti`, `tgl_transaksi`, `tgl_posting`, `kode_akun`, `keterangan`, `debet`, `kredit`, `cabang`, `bisnis`, `divisi`, `grup`, `user_id`, `created_at`) VALUES
(20, 'BOP-2610-0001', '2026-10-29', '2026-10-29 07:01:58', '601', 'Biaya Operasional Toko', 10000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-29 07:01:58'),
(21, 'BOP-2610-0001', '2026-10-29', '2026-10-29 07:01:58', '101', 'Biaya Operasional Toko', 0.00, 10000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-29 07:01:58'),
(71, 'nota 1', '2026-07-30', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari A - nota 1', 135000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(72, 'nota 1', '2026-07-30', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari A - nota 1', 0.00, 135000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(73, 'nota 2', '2026-07-30', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari B - nota 2', 1000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(74, 'nota 2', '2026-07-30', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari B - nota 2', 0.00, 1000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(75, 'nota 3', '2026-07-30', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari C - nota 3', 2500.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(76, 'nota 3', '2026-07-30', '2026-10-30 05:41:44', '101', 'Penerimaan barang dari C - nota 3', 0.00, 2500.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(77, 'nota 4', '2026-07-30', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari A - nota 4', 2000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(78, 'nota 4', '2026-07-30', '2026-10-30 05:41:44', '101', 'Penerimaan barang dari A - nota 4', 0.00, 2000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(79, 'nota 5', '2026-07-30', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari B - nota 5', 2250.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(80, 'nota 5', '2026-07-30', '2026-10-30 05:41:44', '101', 'Penerimaan barang dari B - nota 5', 0.00, 2250.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(81, 'nota 6', '2026-09-07', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari D - nota 6', 4000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(82, 'nota 6', '2026-09-07', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari D - nota 6', 0.00, 4000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(83, 'nota 7', '2026-09-07', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari C - nota 7', 44000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(84, 'nota 7', '2026-09-07', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari C - nota 7', 0.00, 44000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(85, 'nota 8', '2026-09-07', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari B - nota 8', 75000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(86, 'nota 8', '2026-09-07', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari B - nota 8', 0.00, 75000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(87, 'nota 10', '2026-09-22', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari E - nota 10', 15000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(88, 'nota 10', '2026-09-22', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari E - nota 10', 0.00, 15000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(89, 'nota 9', '2026-09-23', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari F - nota 9', 4000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(90, 'nota 9', '2026-09-23', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari F - nota 9', 0.00, 4000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(91, 'RCV-260923-0014', '2026-09-23', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari A - RCV-260923-0014', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(92, 'RCV-260923-0014', '2026-09-23', '2026-10-30 05:41:44', '101', 'Penerimaan barang dari A - RCV-260923-0014', 0.00, 25000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(93, 'F12567B', '2026-10-06', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari Sinar Jaya - F12567B', 225000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(94, 'F12567B', '2026-10-06', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari Sinar Jaya - F12567B', 0.00, 225000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(95, 'RCV-261029-0016', '2026-10-29', '2026-10-30 05:41:44', '104', 'Penerimaan barang dari A - RCV-261029-0016', 2050000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(96, 'RCV-261029-0016', '2026-10-29', '2026-10-30 05:41:44', '201', 'Penerimaan barang dari A - RCV-261029-0016', 0.00, 2050000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(97, 'PAY-nota 5-20260730-001', '2026-07-30', '2026-10-30 05:41:44', '201', 'Bayar utang ke B - nota 5', 2250.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(98, 'PAY-nota 5-20260730-001', '2026-07-30', '2026-10-30 05:41:44', '102', 'Bayar utang ke B - nota 5', 0.00, 2250.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(99, 'PAY-nota 4-20260730-002', '2026-07-30', '2026-10-30 05:41:44', '201', 'Bayar utang ke A - nota 4', 2000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(100, 'PAY-nota 4-20260730-002', '2026-07-30', '2026-10-30 05:41:44', '101', 'Bayar utang ke A - nota 4', 0.00, 2000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(101, 'PAY-nota 3-20260730-003', '2026-07-30', '2026-10-30 05:41:44', '201', 'Bayar utang ke C - nota 3', 2500.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(102, 'PAY-nota 3-20260730-003', '2026-07-30', '2026-10-30 05:41:44', '102', 'Bayar utang ke C - nota 3', 0.00, 2500.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(103, 'PAY-RCV-261006-0014-20261006-004', '2026-10-06', '2026-10-30 05:41:44', '201', 'Bayar utang ke A - RCV-261006-0014', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(104, 'PAY-RCV-261006-0014-20261006-004', '2026-10-06', '2026-10-30 05:41:44', '102', 'Bayar utang ke A - RCV-261006-0014', 0.00, 25000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:41:44'),
(105, 'ADJ-260730-0001', '2026-07-30', '2026-10-30 05:51:03', '603', 'Penyesuaian Stok (Rusak) - bolpoin (patah)', 2125.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(106, 'ADJ-260730-0001', '2026-07-30', '2026-10-30 05:51:03', '104', 'Penyesuaian Stok (Rusak) - bolpoin (patah)', 0.00, 2125.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(107, 'ADJ-260907-0002', '2026-09-07', '2026-10-30 05:51:03', '603', 'Penyesuaian Stok (Rusak) - pensil', 2000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(108, 'ADJ-260907-0002', '2026-09-07', '2026-10-30 05:51:03', '104', 'Penyesuaian Stok (Rusak) - pensil', 0.00, 2000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(109, 'ADJ-261006-0003', '2026-10-06', '2026-10-30 05:51:03', '603', 'Penyesuaian Stok (Rusak) - Senter SWAT (bolep nya ilang 1 cuy)', 90000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(110, 'ADJ-261006-0003', '2026-10-06', '2026-10-30 05:51:03', '104', 'Penyesuaian Stok (Rusak) - Senter SWAT (bolep nya ilang 1 cuy)', 0.00, 90000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-10-30 05:51:03'),
(203, 'INV-20260718092037', '2026-07-18', '2026-11-19 08:13:43', '101', 'Penjualan INV-20260718092037 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(204, 'INV-20260718092037', '2026-07-18', '2026-11-19 08:13:43', '401', 'Penjualan INV-20260718092037 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(205, 'INV-20260718092037', '2026-07-18', '2026-11-19 08:13:43', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718092037', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(206, 'INV-20260718092037', '2026-07-18', '2026-11-19 08:13:43', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718092037', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(207, 'INV-20260718092305', '2026-07-18', '2026-11-19 08:13:43', '102', 'Penjualan INV-20260718092305 - Tinta Printer Hitam (1x)', 85000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(208, 'INV-20260718092305', '2026-07-18', '2026-11-19 08:13:43', '401', 'Penjualan INV-20260718092305 - Tinta Printer Hitam (1x)', 0.00, 85000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(209, 'INV-20260718092305', '2026-07-18', '2026-11-19 08:13:43', '501', 'HPP Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260718092305', 70000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(210, 'INV-20260718092305', '2026-07-18', '2026-11-19 08:13:43', '104', 'Persediaan Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260718092305', 0.00, 70000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(211, 'INV-20260718093806', '2026-07-18', '2026-11-19 08:13:43', '101', 'Penjualan INV-20260718093806 - Setrika Maspion (1x)', 1500.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(212, 'INV-20260718093806', '2026-07-18', '2026-11-19 08:13:43', '401', 'Penjualan INV-20260718093806 - Setrika Maspion (1x)', 0.00, 1500.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(213, 'INV-20260718093806', '2026-07-18', '2026-11-19 08:13:43', '501', 'HPP Setrika Maspion (1 pcs @ Rp 1.000) - INV-20260718093806', 1000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(214, 'INV-20260718093806', '2026-07-18', '2026-11-19 08:13:43', '104', 'Persediaan Setrika Maspion (1 pcs @ Rp 1.000) - INV-20260718093806', 0.00, 1000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(215, 'INV-20260718093923', '2026-07-18', '2026-11-19 08:13:43', '101', 'Penjualan INV-20260718093923 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(216, 'INV-20260718093923', '2026-07-18', '2026-11-19 08:13:43', '401', 'Penjualan INV-20260718093923 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(217, 'INV-20260718093923', '2026-07-18', '2026-11-19 08:13:43', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718093923', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(218, 'INV-20260718093923', '2026-07-18', '2026-11-19 08:13:43', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718093923', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(219, 'INV-20260718093938', '2026-07-18', '2026-11-19 08:13:43', '101', 'Penjualan INV-20260718093938 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(220, 'INV-20260718093938', '2026-07-18', '2026-11-19 08:13:43', '401', 'Penjualan INV-20260718093938 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(221, 'INV-20260718093938', '2026-07-18', '2026-11-19 08:13:43', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718093938', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(222, 'INV-20260718093938', '2026-07-18', '2026-11-19 08:13:43', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718093938', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:43'),
(223, 'INV-20260718094647', '2026-07-18', '2026-11-19 08:13:44', '102', 'Penjualan INV-20260718094647 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(224, 'INV-20260718094647', '2026-07-18', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260718094647 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(225, 'INV-20260718094647', '2026-07-18', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718094647', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(226, 'INV-20260718094647', '2026-07-18', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718094647', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(227, 'INV-20260718094753', '2026-07-18', '2026-11-19 08:13:44', '102', 'Penjualan INV-20260718094753 - Tinta Printer Hitam (1x)', 85000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(228, 'INV-20260718094753', '2026-07-18', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260718094753 - Tinta Printer Hitam (1x)', 0.00, 85000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(229, 'INV-20260718094753', '2026-07-18', '2026-11-19 08:13:44', '501', 'HPP Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260718094753', 70000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(230, 'INV-20260718094753', '2026-07-18', '2026-11-19 08:13:44', '104', 'Persediaan Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260718094753', 0.00, 70000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(231, 'INV-20260718144910', '2026-07-18', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260718144910 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(232, 'INV-20260718144910', '2026-07-18', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260718144910 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(233, 'INV-20260718144910', '2026-07-18', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718144910', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(234, 'INV-20260718144910', '2026-07-18', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260718144910', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(235, 'INV-20260719095901', '2026-07-19', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260719095901 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(236, 'INV-20260719095901', '2026-07-19', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260719095901 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(237, 'INV-20260719095901', '2026-07-19', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260719095901', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(238, 'INV-20260719095901', '2026-07-19', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260719095901', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(239, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260719101839 - Kertas HVS A5 (1x), Tinta Printer Hitam (1x)', 130000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(240, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260719101839 - Kertas HVS A5 (1x), Tinta Printer Hitam (1x)', 0.00, 130000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(241, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260719101839', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(242, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260719101839', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(243, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '501', 'HPP Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260719101839', 70000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(244, 'INV-20260719101839', '2026-07-19', '2026-11-19 08:13:44', '104', 'Persediaan Tinta Printer Hitam (1 pcs @ Rp 70.000) - INV-20260719101839', 0.00, 70000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(245, 'INV-20260730132608', '2026-07-30', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260730132608 - bolpoin (1x)', 2500.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(246, 'INV-20260730132608', '2026-07-30', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260730132608 - bolpoin (1x)', 0.00, 2500.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(247, 'INV-20260730132608', '2026-07-30', '2026-11-19 08:13:44', '501', 'HPP bolpoin (1 pcs @ Rp 2.125) - INV-20260730132608', 2125.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(248, 'INV-20260730132608', '2026-07-30', '2026-11-19 08:13:44', '104', 'Persediaan bolpoin (1 pcs @ Rp 2.125) - INV-20260730132608', 0.00, 2125.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(249, 'INV-20260804192901', '2026-08-04', '2026-11-19 08:13:44', '102', 'Penjualan INV-20260804192901 - Kertas HVS A5 (1x)', 45000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(250, 'INV-20260804192901', '2026-08-04', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260804192901 - Kertas HVS A5 (1x)', 0.00, 45000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(251, 'INV-20260804192901', '2026-08-04', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260804192901', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(252, 'INV-20260804192901', '2026-08-04', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260804192901', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(253, 'INV-20260907090705', '2026-09-07', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260907090705 - Kertas HVS A5 (1x)', 45000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(254, 'INV-20260907090705', '2026-09-07', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260907090705 - Kertas HVS A5 (1x)', 0.00, 45000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(255, 'INV-20260907090705', '2026-09-07', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260907090705', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(256, 'INV-20260907090705', '2026-09-07', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260907090705', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(257, 'INV-20260922161453', '2026-09-22', '2026-11-19 08:13:44', '101', 'Penjualan INV-20260922161453 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(258, 'INV-20260922161453', '2026-09-22', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260922161453 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(259, 'INV-20260922161453', '2026-09-22', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260922161453', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(260, 'INV-20260922161453', '2026-09-22', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260922161453', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(261, 'INV-20260922185610', '2026-09-22', '2026-11-19 08:13:44', '102', 'Penjualan INV-20260922185610 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(262, 'INV-20260922185610', '2026-09-22', '2026-11-19 08:13:44', '401', 'Penjualan INV-20260922185610 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(263, 'INV-20260922185610', '2026-09-22', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260922185610', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(264, 'INV-20260922185610', '2026-09-22', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20260922185610', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(265, 'INV-20261006111544', '2026-10-06', '2026-11-19 08:13:44', '101', 'Penjualan INV-20261006111544 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(266, 'INV-20261006111544', '2026-10-06', '2026-11-19 08:13:44', '401', 'Penjualan INV-20261006111544 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(267, 'INV-20261006111544', '2026-10-06', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261006111544', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(268, 'INV-20261006111544', '2026-10-06', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261006111544', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(269, 'INV-20261006112647', '2026-10-06', '2026-11-19 08:13:44', '102', 'Penjualan INV-20261006112647 - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(270, 'INV-20261006112647', '2026-10-06', '2026-11-19 08:13:44', '401', 'Penjualan INV-20261006112647 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(271, 'INV-20261006112647', '2026-10-06', '2026-11-19 08:13:44', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261006112647', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(272, 'INV-20261006112647', '2026-10-06', '2026-11-19 08:13:44', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261006112647', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(273, 'INV-20261006184523', '2026-10-06', '2026-11-19 08:13:44', '102', 'Penjualan INV-20261006184523 - Senter SWAT (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(274, 'INV-20261006184523', '2026-10-06', '2026-11-19 08:13:44', '401', 'Penjualan INV-20261006184523 - Senter SWAT (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(275, 'INV-20261006184523', '2026-10-06', '2026-11-19 08:13:44', '501', 'HPP Senter SWAT (1 pcs @ Rp 45.000) - INV-20261006184523', 45000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(276, 'INV-20261006184523', '2026-10-06', '2026-11-19 08:13:44', '104', 'Persediaan Senter SWAT (1 pcs @ Rp 45.000) - INV-20261006184523', 0.00, 45000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(277, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '102', 'Penjualan INV-20261022151346 - Philips lampu 9W (1x), Alkaline Lampu Lipat 2 in 1 (1x)', 60000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(278, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '401', 'Penjualan INV-20261022151346 - Philips lampu 9W (1x), Alkaline Lampu Lipat 2 in 1 (1x)', 0.00, 60000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(279, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '501', 'HPP Philips lampu 9W (1 pcs @ Rp 30.000) - INV-20261022151346', 30000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(280, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '104', 'Persediaan Philips lampu 9W (1 pcs @ Rp 30.000) - INV-20261022151346', 0.00, 30000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(281, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '501', 'HPP Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261022151346', 15000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(282, 'INV-20261022151346', '2026-10-22', '2026-11-19 08:13:44', '104', 'Persediaan Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261022151346', 0.00, 15000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:13:44'),
(288, 'INV-20261022152327', '2026-10-22', '2026-11-19 08:19:26', '101', 'Penjualan INV-20261022152327 - Alkaline Lampu Lipat 2 in 1 (1x)', 20000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:19:26'),
(289, 'INV-20261022152327', '2026-10-22', '2026-11-19 08:19:26', '402', 'Potongan Penjualan INV-20261022152327 - Alkaline Lampu Lipat 2 in 1 (1x)', 5000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:19:26'),
(290, 'INV-20261022152327', '2026-10-22', '2026-11-19 08:19:26', '401', 'Penjualan INV-20261022152327 - Alkaline Lampu Lipat 2 in 1 (1x)', 0.00, 25000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:19:26'),
(291, 'INV-20261022152327', '2026-10-22', '2026-11-19 08:19:26', '501', 'HPP Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261022152327', 15000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:19:26'),
(292, 'INV-20261022152327', '2026-10-22', '2026-11-19 08:19:26', '104', 'Persediaan Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261022152327', 0.00, 15000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-19 08:19:26'),
(293, 'INV-20261123082405', '2026-11-23', '2026-11-23 01:24:05', '101', 'Penjualan INV-20261123082405 - Alkaline Lampu Lipat 2 in 1 (1x)', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:24:05'),
(294, 'INV-20261123082405', '2026-11-23', '2026-11-23 01:24:05', '401', 'Penjualan INV-20261123082405 - Alkaline Lampu Lipat 2 in 1 (1x)', 0.00, 25000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:24:05'),
(295, 'INV-20261123082405', '2026-11-23', '2026-11-23 01:24:05', '501', 'HPP Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261123082405', 15000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:24:05'),
(296, 'INV-20261123082405', '2026-11-23', '2026-11-23 01:24:05', '104', 'Persediaan Alkaline Lampu Lipat 2 in 1 (1 pcs @ Rp 15.000) - INV-20261123082405', 0.00, 15000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:24:05'),
(297, 'INV-20261123082535', '2026-11-23', '2026-11-23 01:25:35', '102', 'Penjualan INV-20261123082535 - Philips lampu 9W (1x)', 40000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:25:35'),
(298, 'INV-20261123082535', '2026-11-23', '2026-11-23 01:25:35', '401', 'Penjualan INV-20261123082535 - Philips lampu 9W (1x)', 0.00, 40000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:25:35'),
(299, 'INV-20261123082535', '2026-11-23', '2026-11-23 01:25:35', '501', 'HPP Philips lampu 9W (1 pcs @ Rp 30.000) - INV-20261123082535', 30000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:25:35'),
(300, 'INV-20261123082535', '2026-11-23', '2026-11-23 01:25:35', '104', 'Persediaan Philips lampu 9W (1 pcs @ Rp 30.000) - INV-20261123082535', 0.00, 30000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:25:35'),
(301, 'INV-20261123082625', '2026-11-23', '2026-11-23 01:26:25', '101', 'DP Penjualan INV-20261123082625 [Virgin]', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:26:25'),
(302, 'INV-20261123082625', '2026-11-23', '2026-11-23 01:26:25', '103', 'Piutang Penjualan INV-20261123082625 [Virgin] - Kertas HVS A5 (1x)', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:26:25'),
(303, 'INV-20261123082625', '2026-11-23', '2026-11-23 01:26:25', '401', 'Penjualan INV-20261123082625 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:26:25'),
(304, 'INV-20261123082625', '2026-11-23', '2026-11-23 01:26:25', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082625', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:26:25'),
(305, 'INV-20261123082625', '2026-11-23', '2026-11-23 01:26:25', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082625', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:26:25'),
(306, 'RCV-20261123082710', '2026-11-23', '2026-11-23 01:27:10', '101', 'Penerimaan Piutang INV-20261123082625 (Virgin) via Tunai / Cash', 25000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:27:10'),
(307, 'RCV-20261123082710', '2026-11-23', '2026-11-23 01:27:10', '103', 'Pelunasan Piutang INV-20261123082625 (Virgin)', 0.00, 25000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:27:10'),
(308, 'INV-20261123082826', '2026-11-23', '2026-11-23 01:28:26', '101', 'DP Penjualan INV-20261123082826 [SMA 1]', 30000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:28:26'),
(309, 'INV-20261123082826', '2026-11-23', '2026-11-23 01:28:26', '103', 'Piutang Penjualan INV-20261123082826 [SMA 1] - Kertas HVS A5 (1x)', 20000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:28:26'),
(310, 'INV-20261123082826', '2026-11-23', '2026-11-23 01:28:26', '401', 'Penjualan INV-20261123082826 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:28:26'),
(311, 'INV-20261123082826', '2026-11-23', '2026-11-23 01:28:26', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082826', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:28:26'),
(312, 'INV-20261123082826', '2026-11-23', '2026-11-23 01:28:26', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082826', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:28:26'),
(313, 'INV-20261123082913', '2026-11-23', '2026-11-23 01:29:13', '103', 'Piutang Penjualan INV-20261123082913 [SMA 1] - Kertas HVS A5 (1x)', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:29:13'),
(314, 'INV-20261123082913', '2026-11-23', '2026-11-23 01:29:13', '401', 'Penjualan INV-20261123082913 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:29:13'),
(315, 'INV-20261123082913', '2026-11-23', '2026-11-23 01:29:13', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082913', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:29:13'),
(316, 'INV-20261123082913', '2026-11-23', '2026-11-23 01:29:13', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123082913', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:29:13'),
(317, 'RCV-20261123083457', '2026-11-23', '2026-11-23 01:34:57', '101', 'Penerimaan Piutang INV-20261123082913 (SMA 1) via Tunai / Cash', 50000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:34:57'),
(318, 'RCV-20261123083457', '2026-11-23', '2026-11-23 01:34:57', '103', 'Pelunasan Piutang INV-20261123082913 (SMA 1)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:34:57'),
(319, 'RCV-20261123083547', '2026-11-23', '2026-11-23 01:35:47', '101', 'Penerimaan Piutang INV-20261123082826 (SMA 1) via Tunai / Cash', 20000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:35:47'),
(320, 'RCV-20261123083547', '2026-11-23', '2026-11-23 01:35:47', '103', 'Pelunasan Piutang INV-20261123082826 (SMA 1)', 0.00, 20000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:35:47'),
(321, 'RCV-261123-0019', '2026-11-23', '2026-11-23 01:48:44', '104', 'Persediaan barang masuk dari PT Asia Sejahtera (RCV-261123-0019)', 40000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:48:44'),
(322, 'RCV-261123-0019', '2026-11-23', '2026-11-23 01:48:44', '201', 'Pembelian barang (Utang Dagang) - PT Asia Sejahtera', 0.00, 40000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:48:44'),
(323, 'RCV-261123-0020', '2026-11-23', '2026-11-23 01:51:12', '104', 'Persediaan barang masuk dari PT Surya Mas (RCV-261123-0020)', 63000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:51:12'),
(324, 'RCV-261123-0020', '2026-11-23', '2026-11-23 01:51:12', '201', 'Pembelian barang (Utang Dagang) - PT Surya Mas', 0.00, 63000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:51:12'),
(325, 'INV-20261123085511', '2026-11-23', '2026-11-23 01:55:11', '101', 'Penjualan INV-20261123085511 - Alkaline Lampu Lipat 2 in 1 (7x)', 175000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:55:11'),
(326, 'INV-20261123085511', '2026-11-23', '2026-11-23 01:55:11', '401', 'Penjualan INV-20261123085511 - Alkaline Lampu Lipat 2 in 1 (7x)', 0.00, 175000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:55:11'),
(327, 'INV-20261123085511', '2026-11-23', '2026-11-23 01:55:11', '501', 'HPP Alkaline Lampu Lipat 2 in 1 (7 pcs @ Rp 19.000) - INV-20261123085511', 133000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:55:11'),
(328, 'INV-20261123085511', '2026-11-23', '2026-11-23 01:55:11', '104', 'Persediaan Alkaline Lampu Lipat 2 in 1 (7 pcs @ Rp 19.000) - INV-20261123085511', 0.00, 133000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 01:55:11'),
(329, 'INV-20261123172020', '2026-11-23', '2026-11-23 10:20:20', '101', 'DP Penjualan INV-20261123172020 [SMA 2]', 10000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 10:20:20'),
(330, 'INV-20261123172020', '2026-11-23', '2026-11-23 10:20:20', '103', 'Piutang Penjualan INV-20261123172020 [SMA 2] - Kertas HVS A5 (1x)', 40000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 10:20:20'),
(331, 'INV-20261123172020', '2026-11-23', '2026-11-23 10:20:20', '401', 'Penjualan INV-20261123172020 - Kertas HVS A5 (1x)', 0.00, 50000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 10:20:20'),
(332, 'INV-20261123172020', '2026-11-23', '2026-11-23 10:20:20', '501', 'HPP Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123172020', 40365.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 10:20:20'),
(333, 'INV-20261123172020', '2026-11-23', '2026-11-23 10:20:20', '104', 'Persediaan Kertas HVS A5 (1 pcs @ Rp 40.365) - INV-20261123172020', 0.00, 40365.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-23 10:20:20'),
(334, 'RCV-20261125083243', '2026-11-25', '2026-11-25 01:32:43', '101', 'Penerimaan Piutang INV-20261123172020 (SMA 2) via Tunai / Cash', 20000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:32:43'),
(335, 'RCV-20261125083243', '2026-11-25', '2026-11-25 01:32:43', '103', 'Pelunasan Piutang INV-20261123172020 (SMA 2)', 0.00, 20000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:32:43'),
(336, 'PAY-FAK-20-261125083940', '2026-11-25', '2026-11-25 01:39:40', '201', 'Pelunasan Utang FAK-20 ()', 33000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:39:40'),
(337, 'PAY-FAK-20-261125083940', '2026-11-25', '2026-11-25 01:39:40', '101', 'Pembayaran ke Supplier via Tunai / Cash', 0.00, 33000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:39:40'),
(338, 'PAY-FAK-20-261125083959', '2026-11-25', '2026-11-25 01:39:59', '201', 'Pelunasan Utang FAK-20 ()', 15000.00, 0.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:39:59'),
(339, 'PAY-FAK-20-261125083959', '2026-11-25', '2026-11-25 01:39:59', '102', 'Pembayaran ke Supplier via Transfer Bank', 0.00, 15000.00, 'D01LP', 'PUF', 'PUF', 'PUF', '00583', '2026-11-25 01:39:59');

-- --------------------------------------------------------

--
-- Struktur dari tabel `transaksi_biaya`
--

CREATE TABLE `transaksi_biaya` (
  `id_biaya` int NOT NULL,
  `no_bukti` varchar(50) NOT NULL,
  `tgl_transaksi` date NOT NULL,
  `kode_akun_beban` varchar(20) NOT NULL,
  `kode_akun_kas` varchar(20) NOT NULL,
  `nominal` decimal(15,2) NOT NULL,
  `keterangan` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `transaksi_biaya`
--

INSERT INTO `transaksi_biaya` (`id_biaya`, `no_bukti`, `tgl_transaksi`, `kode_akun_beban`, `kode_akun_kas`, `nominal`, `keterangan`, `created_at`) VALUES
(3, 'BOP-2610-0001', '2026-10-29', '601', '101', 10000.00, 'Biaya Operasional Toko', '2026-10-29 07:01:58');

-- --------------------------------------------------------

--
-- Struktur dari tabel `tutup_kas`
--

CREATE TABLE `tutup_kas` (
  `id_tutup` int NOT NULL,
  `tanggal` date NOT NULL,
  `total_sistem` int NOT NULL,
  `uang_fisik` int NOT NULL,
  `selisih` int NOT NULL,
  `waktu_tutup` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data untuk tabel `tutup_kas`
--

INSERT INTO `tutup_kas` (`id_tutup`, `tanggal`, `total_sistem`, `uang_fisik`, `selisih`, `waktu_tutup`) VALUES
(1, '2026-07-19', 50000, 50000, 0, '2026-07-19 10:02:18'),
(2, '2026-07-19', 180000, 180000, 0, '2026-07-19 10:19:04'),
(3, '2026-09-07', 45000, 45000, 0, '2026-09-07 10:06:40');

-- --------------------------------------------------------

--
-- Struktur dari tabel `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','kasir','gudang') NOT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data untuk tabel `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `role`, `created_at`) VALUES
(1, 'admin', '$2y$10$OvvnqhTAGUxOp0YE4U7M4eTOAY2dV0n5W3r8H3z7sZk4EP8YlBRiG', 'admin', '2026-09-23 08:45:47'),
(2, 'kasir', '$2y$10$tT0TF1GoVO4IXjxXXJdMHev.ZximTW4nodPBz70Ctqq8e3cABi4EW', 'kasir', '2026-09-23 08:45:47'),
(3, 'gudang', '$2y$10$fCiIs.9eVJuuIJeaF2BcVeIAFvlW7ve3Cpp7PX89RsfTjpmNMcth2', 'gudang', '2026-09-23 08:45:47');

--
-- Indeks untuk tabel yang dibuang
--

--
-- Indeks untuk tabel `barang`
--
ALTER TABLE `barang`
  ADD PRIMARY KEY (`id_barang`),
  ADD KEY `idx_barcode` (`barcode`);

--
-- Indeks untuk tabel `bukti_nota_penerimaan`
--
ALTER TABLE `bukti_nota_penerimaan`
  ADD PRIMARY KEY (`id_bukti`),
  ADD KEY `id_penerimaan` (`id_penerimaan`);

--
-- Indeks untuk tabel `coa`
--
ALTER TABLE `coa`
  ADD PRIMARY KEY (`kode_akun`);

--
-- Indeks untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_penerimaan` (`id_penerimaan`);

--
-- Indeks untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD PRIMARY KEY (`id_detail`),
  ADD KEY `id_penjualan` (`id_penjualan`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `jenis_kode_barang`
--
ALTER TABLE `jenis_kode_barang`
  ADD PRIMARY KEY (`id_jenis`),
  ADD UNIQUE KEY `kode_prefix` (`kode_prefix`);

--
-- Indeks untuk tabel `pembayaran_piutang`
--
ALTER TABLE `pembayaran_piutang`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `idx_penjualan` (`id_penjualan`),
  ADD KEY `idx_saldo_awal` (`id_saldo_awal_piutang`);

--
-- Indeks untuk tabel `pembayaran_supplier`
--
ALTER TABLE `pembayaran_supplier`
  ADD PRIMARY KEY (`id_pembayaran`),
  ADD KEY `id_penerimaan` (`id_penerimaan`);

--
-- Indeks untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  ADD PRIMARY KEY (`id_penerimaan`),
  ADD KEY `id_supplier` (`nama_supplier`);

--
-- Indeks untuk tabel `pengaturan`
--
ALTER TABLE `pengaturan`
  ADD PRIMARY KEY (`kunci`);

--
-- Indeks untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  ADD PRIMARY KEY (`id_penjualan`),
  ADD UNIQUE KEY `no_nota` (`no_nota`);

--
-- Indeks untuk tabel `penyesuaian_stok`
--
ALTER TABLE `penyesuaian_stok`
  ADD PRIMARY KEY (`id_penyesuaian`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `saldo_awal_barang`
--
ALTER TABLE `saldo_awal_barang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_barang` (`id_barang`);

--
-- Indeks untuk tabel `saldo_awal_piutang`
--
ALTER TABLE `saldo_awal_piutang`
  ADD PRIMARY KEY (`id`);

--
-- Indeks untuk tabel `saldo_awal_utang`
--
ALTER TABLE `saldo_awal_utang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_saldo_awal_utang_id_supplier` (`id_supplier`);

--
-- Indeks untuk tabel `supplier`
--
ALTER TABLE `supplier`
  ADD PRIMARY KEY (`id_supplier`);

--
-- Indeks untuk tabel `tabel_jurnal`
--
ALTER TABLE `tabel_jurnal`
  ADD PRIMARY KEY (`id_jurnal`),
  ADD KEY `idx_no_bukti` (`no_bukti`),
  ADD KEY `idx_tgl_transaksi` (`tgl_transaksi`),
  ADD KEY `idx_kode_akun` (`kode_akun`);

--
-- Indeks untuk tabel `transaksi_biaya`
--
ALTER TABLE `transaksi_biaya`
  ADD PRIMARY KEY (`id_biaya`),
  ADD UNIQUE KEY `no_bukti` (`no_bukti`),
  ADD KEY `fk_biaya_beban` (`kode_akun_beban`),
  ADD KEY `fk_biaya_kas` (`kode_akun_kas`);

--
-- Indeks untuk tabel `tutup_kas`
--
ALTER TABLE `tutup_kas`
  ADD PRIMARY KEY (`id_tutup`);

--
-- Indeks untuk tabel `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT untuk tabel yang dibuang
--

--
-- AUTO_INCREMENT untuk tabel `barang`
--
ALTER TABLE `barang`
  MODIFY `id_barang` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT untuk tabel `bukti_nota_penerimaan`
--
ALTER TABLE `bukti_nota_penerimaan`
  MODIFY `id_bukti` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  MODIFY `id_detail` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=32;

--
-- AUTO_INCREMENT untuk tabel `jenis_kode_barang`
--
ALTER TABLE `jenis_kode_barang`
  MODIFY `id_jenis` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_piutang`
--
ALTER TABLE `pembayaran_piutang`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT untuk tabel `pembayaran_supplier`
--
ALTER TABLE `pembayaran_supplier`
  MODIFY `id_pembayaran` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT untuk tabel `penerimaan`
--
ALTER TABLE `penerimaan`
  MODIFY `id_penerimaan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT untuk tabel `penjualan`
--
ALTER TABLE `penjualan`
  MODIFY `id_penjualan` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT untuk tabel `penyesuaian_stok`
--
ALTER TABLE `penyesuaian_stok`
  MODIFY `id_penyesuaian` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_barang`
--
ALTER TABLE `saldo_awal_barang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_piutang`
--
ALTER TABLE `saldo_awal_piutang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT untuk tabel `saldo_awal_utang`
--
ALTER TABLE `saldo_awal_utang`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT untuk tabel `supplier`
--
ALTER TABLE `supplier`
  MODIFY `id_supplier` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT untuk tabel `tabel_jurnal`
--
ALTER TABLE `tabel_jurnal`
  MODIFY `id_jurnal` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=340;

--
-- AUTO_INCREMENT untuk tabel `transaksi_biaya`
--
ALTER TABLE `transaksi_biaya`
  MODIFY `id_biaya` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `tutup_kas`
--
ALTER TABLE `tutup_kas`
  MODIFY `id_tutup` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT untuk tabel `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Ketidakleluasaan untuk tabel pelimpahan (Dumped Tables)
--

--
-- Ketidakleluasaan untuk tabel `bukti_nota_penerimaan`
--
ALTER TABLE `bukti_nota_penerimaan`
  ADD CONSTRAINT `bukti_nota_penerimaan_ibfk_1` FOREIGN KEY (`id_penerimaan`) REFERENCES `penerimaan` (`id_penerimaan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penerimaan`
--
ALTER TABLE `detail_penerimaan`
  ADD CONSTRAINT `detail_penerimaan_ibfk_1` FOREIGN KEY (`id_penerimaan`) REFERENCES `penerimaan` (`id_penerimaan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `detail_penjualan`
--
ALTER TABLE `detail_penjualan`
  ADD CONSTRAINT `detail_penjualan_ibfk_1` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE CASCADE,
  ADD CONSTRAINT `detail_penjualan_ibfk_2` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `pembayaran_piutang`
--
ALTER TABLE `pembayaran_piutang`
  ADD CONSTRAINT `fk_pembayaran_piutang_penjualan` FOREIGN KEY (`id_penjualan`) REFERENCES `penjualan` (`id_penjualan`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_pembayaran_piutang_saldo_awal` FOREIGN KEY (`id_saldo_awal_piutang`) REFERENCES `saldo_awal_piutang` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `pembayaran_supplier`
--
ALTER TABLE `pembayaran_supplier`
  ADD CONSTRAINT `pembayaran_supplier_ibfk_1` FOREIGN KEY (`id_penerimaan`) REFERENCES `penerimaan` (`id_penerimaan`) ON DELETE CASCADE;

--
-- Ketidakleluasaan untuk tabel `penyesuaian_stok`
--
ALTER TABLE `penyesuaian_stok`
  ADD CONSTRAINT `penyesuaian_stok_ibfk_1` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`);

--
-- Ketidakleluasaan untuk tabel `saldo_awal_barang`
--
ALTER TABLE `saldo_awal_barang`
  ADD CONSTRAINT `fk_saldo_awal_barang_barang` FOREIGN KEY (`id_barang`) REFERENCES `barang` (`id_barang`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `saldo_awal_utang`
--
ALTER TABLE `saldo_awal_utang`
  ADD CONSTRAINT `fk_saldo_awal_utang_supplier` FOREIGN KEY (`id_supplier`) REFERENCES `supplier` (`id_supplier`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `tabel_jurnal`
--
ALTER TABLE `tabel_jurnal`
  ADD CONSTRAINT `fk_jurnal_coa` FOREIGN KEY (`kode_akun`) REFERENCES `coa` (`kode_akun`) ON DELETE RESTRICT ON UPDATE CASCADE;

--
-- Ketidakleluasaan untuk tabel `transaksi_biaya`
--
ALTER TABLE `transaksi_biaya`
  ADD CONSTRAINT `fk_biaya_beban` FOREIGN KEY (`kode_akun_beban`) REFERENCES `coa` (`kode_akun`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_biaya_kas` FOREIGN KEY (`kode_akun_kas`) REFERENCES `coa` (`kode_akun`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
