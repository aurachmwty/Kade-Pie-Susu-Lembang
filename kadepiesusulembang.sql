-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 28, 2026 at 08:26 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `kadepiesusulembang`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('manajer','owner') NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `nama_lengkap` varchar(100) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `role`, `email`, `nama_lengkap`, `created_at`, `updated_at`) VALUES
(1, 'kania_admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'manajer', 'kania_putri@kade.com', 'Kania Putri Utami', '2026-04-16 19:34:14', '2026-06-15 10:21:01'),
(2, 'lina_owner', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'owner', 'lina@kade.com', 'Lina', '2026-05-22 16:14:03', '2026-06-13 09:04:56');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pelanggan_id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `rating` tinyint(1) NOT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `pelanggan_id`, `pesanan_id`, `nama`, `rating`, `subjek`, `pesan`, `created_at`) VALUES
(13, 18, 107, 'Aura Rachmawaty', 5, 'kualitas produk', 'sangat enak', '2026-07-22 05:04:59');

-- --------------------------------------------------------

--
-- Table structure for table `feedback_mitra`
--

CREATE TABLE `feedback_mitra` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mitra_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `pesanan_mitra_id` bigint(20) UNSIGNED DEFAULT NULL,
  `rating` tinyint(1) NOT NULL,
  `subjek` varchar(150) NOT NULL,
  `pesan` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback_mitra`
--

INSERT INTO `feedback_mitra` (`id`, `mitra_id`, `pesanan_mitra_id`, `rating`, `subjek`, `pesan`, `created_at`) VALUES
(12, 'MITRA01', 75, 5, 'pelayanan', 'sangat ramah adminnya', '2026-07-22 05:13:38');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_stok`
--

CREATE TABLE `laporan_stok` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mitra_id` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `catatan` text DEFAULT NULL,
  `status` enum('Menunggu Penjemputan','Selesai Diambil') DEFAULT 'Menunggu Penjemputan',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_stok`
--

INSERT INTO `laporan_stok` (`id`, `mitra_id`, `catatan`, `status`, `created_at`, `updated_at`) VALUES
(20, 'MITRA01', 'box sudah di packing', 'Menunggu Penjemputan', '2026-07-22 04:50:06', '2026-07-22 04:50:06');

-- --------------------------------------------------------

--
-- Table structure for table `laporan_stok_detail`
--

CREATE TABLE `laporan_stok_detail` (
  `id` bigint(20) NOT NULL,
  `laporan_stok_id` bigint(20) UNSIGNED NOT NULL,
  `produk_mitra_id` int(11) UNSIGNED NOT NULL,
  `jumlah` int(11) DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `laporan_stok_detail`
--

INSERT INTO `laporan_stok_detail` (`id`, `laporan_stok_id`, `produk_mitra_id`, `jumlah`, `created_at`, `updated_at`) VALUES
(36, 20, 4, 32, '2026-07-22 04:50:06', '2026-07-22 04:50:06'),
(37, 20, 5, 21, '2026-07-22 04:50:06', '2026-07-22 04:50:06');

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '2014_10_12_000000_create_users_table', 1),
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2019_08_19_000000_create_failed_jobs_table', 1),
(4, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(5, '2026_04_14_201524_create_pelanggans_table', 1),
(6, '2026_04_14_212529_create_mitras_table', 2),
(7, '2026_04_20_085147_add_bukti_transfer_to_pesanan_table', 3),
(8, '2026_04_21_044151_update_tabel_pesanan', 4),
(9, '2026_04_21_054840_tambah_kode_pelanggan', 5),
(10, '2026_04_21_074010_hapus_kode_pelanggan_dari_tabel', 6),
(11, '2026_04_21_085849_buat_tabel_pesanan_mitra', 7),
(12, '2026_04_21_090258_rename_id_mitra_in_pesanan_mitra', 8),
(13, '2026_05_04_171645_add_poin_to_pelanggan_table', 9);

-- --------------------------------------------------------

--
-- Table structure for table `mitra`
--

CREATE TABLE `mitra` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mitra_id` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama_toko` varchar(100) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `whatsapp` varchar(15) NOT NULL,
  `poin` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'SILVER',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mitra`
--

INSERT INTO `mitra` (`id`, `mitra_id`, `password`, `nama_toko`, `nama_pemilik`, `alamat`, `whatsapp`, `poin`, `status`, `created_at`, `updated_at`) VALUES
(18, 'MITRA01', '$2y$10$vfPg57jFTOAIElxrDJPhFeUBoXV/2aVQc90zI3O2hf9lXUpCgqP/i', 'toko oleh oleh berkah', 'Pak Budi Santoso', 'jalan antapani no 100', '081245238789', 258, 'SILVER', '2026-07-22 04:47:15', '2026-07-22 04:47:15');

-- --------------------------------------------------------

--
-- Table structure for table `pelanggan`
--

CREATE TABLE `pelanggan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nama` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `email` varchar(100) NOT NULL,
  `whatsapp` varchar(15) NOT NULL,
  `poin` int(11) NOT NULL DEFAULT 0,
  `status` varchar(20) NOT NULL DEFAULT 'SILVER',
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pelanggan`
--

INSERT INTO `pelanggan` (`id`, `nama`, `alamat`, `email`, `whatsapp`, `poin`, `status`, `password`, `created_at`, `updated_at`) VALUES
(18, 'Aura Rachmawaty', 'Jl. Lembang Blok D5/12', 'aura.rachmawaty03@gmail.com', '081234267878', 95, 'SILVER', '$2y$10$G.hAYLWfqZm3SOxplAYjcu2eeap0miRghGjfNRvjISE14NY4pRbee', '2026-07-22 04:37:16', '2026-07-22 04:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan`
--

CREATE TABLE `pesanan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `no_order` varchar(20) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `whatsapp` varchar(15) NOT NULL,
  `alamat` text NOT NULL,
  `id_pelanggan` bigint(20) UNSIGNED NOT NULL,
  `produk` text NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `status` enum('Menunggu Pembayaran','Konfirmasi','Siap Kirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `kode_voucher` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan`
--

INSERT INTO `pesanan` (`id`, `no_order`, `nama`, `whatsapp`, `alamat`, `id_pelanggan`, `produk`, `total`, `status`, `bukti_transfer`, `kode_voucher`, `created_at`, `updated_at`) VALUES
(107, 'KADE-9XZXL', 'Aura Rachmawaty', '081234267878', 'Jl. Lembang Blok D5/12', 18, 'Mix(2), Original(3)', 94500.00, 'Selesai', 'BUKTI_KADE-9XZXL_1784695522.png', 'KADENEW10', '2026-07-22 04:45:10', '2026-07-22 04:46:23'),
(108, 'KADE-LRJPS', 'Aura Rachmawaty', '081234267878', 'Jl. Lembang Blok D5/12', 18, 'Keju(2), Coklat(1), Mix(2)', 105000.00, 'Menunggu Pembayaran', NULL, NULL, '2026-07-22 04:45:51', '2026-07-22 04:45:51');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_detail`
--

CREATE TABLE `pesanan_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_id` bigint(20) UNSIGNED NOT NULL,
  `produk_id` int(11) NOT NULL,
  `harga_satuan` decimal(12,2) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_detail`
--

INSERT INTO `pesanan_detail` (`id`, `pesanan_id`, `produk_id`, `harga_satuan`, `jumlah`, `subtotal`, `created_at`, `updated_at`) VALUES
(56, 107, 5, 21000.00, 2, 42000.00, '2026-07-22 04:45:10', '2026-07-22 04:45:10'),
(57, 107, 7, 21000.00, 3, 63000.00, '2026-07-22 04:45:10', '2026-07-22 04:45:10'),
(58, 108, 2, 21000.00, 2, 42000.00, '2026-07-22 04:45:51', '2026-07-22 04:45:51'),
(59, 108, 3, 21000.00, 1, 21000.00, '2026-07-22 04:45:51', '2026-07-22 04:45:51'),
(60, 108, 5, 21000.00, 2, 42000.00, '2026-07-22 04:45:51', '2026-07-22 04:45:51');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_mitra`
--

CREATE TABLE `pesanan_mitra` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `id_mitra` varchar(20) NOT NULL,
  `no_order` varchar(20) NOT NULL,
  `nama_pemilik` varchar(100) NOT NULL,
  `alamat` text NOT NULL,
  `whatsapp` varchar(15) NOT NULL,
  `produk` text NOT NULL,
  `total` decimal(15,2) NOT NULL,
  `bukti_transfer` varchar(255) DEFAULT NULL,
  `status` enum('Menunggu Pembayaran','Konfirmasi','Sedang Dimasak','Siap Kirim','Selesai','Dibatalkan') NOT NULL DEFAULT 'Menunggu Pembayaran',
  `kode_voucher_mitra` varchar(30) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pesanan_mitra`
--

INSERT INTO `pesanan_mitra` (`id`, `id_mitra`, `no_order`, `nama_pemilik`, `alamat`, `whatsapp`, `produk`, `total`, `bukti_transfer`, `status`, `kode_voucher_mitra`, `created_at`, `updated_at`) VALUES
(75, 'MITRA01', 'GROSIR-R8DXH', 'Pak Budi Santoso', 'jalan antapani no 100', '081245238789', 'Pie Susu Keju (24), Pie Susu Matcha (100)', 1884000.00, 'BUKTI_MITRA_1784695708.png', 'Selesai', NULL, '2026-07-22 04:48:16', '2026-07-22 05:10:12'),
(76, 'MITRA01', 'GROSIR-RZRZS', 'Pak Budi Santoso', 'jalan antapani no 100', '081245238789', 'Pie Susu Keju (24), Pie Susu Coklat (24), Pie Susu Matcha (55), Pie Susu Mix (30), Pie Susu Original (75)', 3161600.00, NULL, 'Menunggu Pembayaran', 'KADECERIA10', '2026-07-22 04:49:24', '2026-07-22 04:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `pesanan_mitra_detail`
--

CREATE TABLE `pesanan_mitra_detail` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `pesanan_mitra_id` bigint(20) UNSIGNED NOT NULL,
  `produk_mitra_id` int(11) UNSIGNED NOT NULL,
  `harga_satuan` decimal(15,2) NOT NULL,
  `jumlah` int(11) NOT NULL,
  `subtotal` decimal(15,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `pesanan_mitra_detail`
--

INSERT INTO `pesanan_mitra_detail` (`id`, `pesanan_mitra_id`, `produk_mitra_id`, `harga_satuan`, `jumlah`, `subtotal`, `created_at`, `updated_at`) VALUES
(75, 75, 2, 16000.00, 24, 384000.00, '2026-07-22 04:48:16', '2026-07-22 04:48:16'),
(76, 75, 4, 15000.00, 100, 1500000.00, '2026-07-22 04:48:16', '2026-07-22 04:48:16'),
(77, 76, 2, 16000.00, 24, 384000.00, '2026-07-22 04:49:24', '2026-07-22 04:49:24'),
(78, 76, 3, 16000.00, 24, 384000.00, '2026-07-22 04:49:24', '2026-07-22 04:49:24'),
(79, 76, 4, 16000.00, 55, 880000.00, '2026-07-22 04:49:24', '2026-07-22 04:49:24'),
(80, 76, 5, 16000.00, 30, 480000.00, '2026-07-22 04:49:24', '2026-07-22 04:49:24'),
(81, 76, 7, 16000.00, 75, 1200000.00, '2026-07-22 04:49:24', '2026-07-22 04:49:24');

-- --------------------------------------------------------

--
-- Table structure for table `produk`
--

CREATE TABLE `produk` (
  `id` int(11) NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `harga` decimal(12,2) NOT NULL,
  `stok` int(11) DEFAULT 0,
  `isi` varchar(20) DEFAULT '7 pcs',
  `gambar` varchar(255) DEFAULT NULL,
  `status` enum('Tersedia','Habis Terjual') DEFAULT 'Tersedia',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `produk`
--

INSERT INTO `produk` (`id`, `nama_produk`, `deskripsi`, `harga`, `stok`, `isi`, `gambar`, `status`, `created_at`, `updated_at`) VALUES
(2, 'Pie Susu Keju', 'Perpaduan manisnya susu Lembang dengan gurihnya keju pilihan di atasnya.', 21000.00, 77, '7 pcs', 'keju.png', 'Tersedia', '2026-04-24 15:50:54', '2026-06-27 18:41:58'),
(3, 'Pie Susu Coklat', 'Lumeran coklat premium yang menyatu sempurna dengan fla susu khas.', 21000.00, 41, '7 pcs', 'coklat.png', 'Tersedia', '2026-04-24 15:50:54', '2026-06-20 18:48:13'),
(4, 'Pie Susu Matcha', 'Varian matcha dengan aroma teh hijau yang menenangkan dan rasa yang unik.', 21000.00, 50, '7 pcs', 'matcha.png', 'Tersedia', '2026-04-24 15:50:54', '2026-05-29 08:38:54'),
(5, 'Pie Susu Mix', 'Varian campur (Mix) bagi kamu yang ingin menikmati semua rasa dalam satu box.', 21000.00, 40, '7 pcs', 'mix.png', 'Tersedia', '2026-04-24 15:50:54', '2026-05-29 08:38:47'),
(7, 'Pie Susu Original', 'Rasa klasik dengan fla susu murni yang lumer dan kulit pie super crunchy.', 21000.00, 22, '7 pcs', '1779461578.png', 'Tersedia', '2026-05-22 14:52:58', '2026-05-22 14:52:58');

-- --------------------------------------------------------

--
-- Table structure for table `produk_mitra`
--

CREATE TABLE `produk_mitra` (
  `id` int(11) UNSIGNED NOT NULL,
  `nama_produk` varchar(100) NOT NULL,
  `harga_grosir_1` decimal(12,2) NOT NULL DEFAULT 0.00,
  `harga_grosir_2` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(20) NOT NULL DEFAULT 'Tersedia',
  `gambar` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `produk_mitra`
--

INSERT INTO `produk_mitra` (`id`, `nama_produk`, `harga_grosir_1`, `harga_grosir_2`, `status`, `gambar`, `created_at`, `updated_at`) VALUES
(2, 'Pie Susu Keju', 16000.00, 15000.00, 'Tersedia', 'keju.png', '2026-04-24 15:50:54', '2026-06-27 18:48:32'),
(3, 'Pie Susu Coklat', 16000.00, 15000.00, 'Tersedia', 'coklat.png', '2026-04-24 15:50:54', '2026-05-10 11:23:58'),
(4, 'Pie Susu Matcha', 16000.00, 15000.00, 'Tersedia', 'matcha.png', '2026-04-24 15:50:54', '2026-05-10 11:24:02'),
(5, 'Pie Susu Mix', 16000.00, 15000.00, 'Tersedia', 'mix.png', '2026-04-24 15:50:54', '2026-05-22 15:39:25'),
(7, 'Pie Susu Original', 16000.00, 15000.00, 'Tersedia', '1779461578.png', '2026-05-22 14:52:58', '2026-05-22 15:14:17');

-- --------------------------------------------------------

--
-- Table structure for table `promo_diskon`
--

CREATE TABLE `promo_diskon` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deskripsi` text DEFAULT NULL,
  `kode_voucher` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `besar_diskon` varchar(10) DEFAULT NULL,
  `min_belanja` decimal(12,2) DEFAULT 0.00,
  `status` enum('Aktif','Non-aktif') NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo_diskon`
--

INSERT INTO `promo_diskon` (`id`, `judul`, `deskripsi`, `kode_voucher`, `besar_diskon`, `min_belanja`, `status`, `updated_at`) VALUES
(1, 'Promo Diskon KADENEW10', 'Gunakan kode KADENEW10 untuk mendapatkan diskon sebesar 10.00%.', 'KADENEW10', '10.00%', 0.00, 'Aktif', '2026-06-27 18:40:27'),
(17, 'Promo Diskon KADECINTA12', 'Gunakan kode KADECINTA12 untuk mendapatkan diskon sebesar Rp 15.000.', 'KADECINTA12', 'Rp 15.000', 500000.00, 'Non-aktif', '2026-06-27 18:40:59');

-- --------------------------------------------------------

--
-- Table structure for table `promo_diskonmitra`
--

CREATE TABLE `promo_diskonmitra` (
  `id` int(11) NOT NULL,
  `judul` varchar(150) NOT NULL,
  `deskripsi` text DEFAULT NULL,
  `kode_voucher_mitra` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `besar_diskon` varchar(10) DEFAULT NULL,
  `min_box` int(11) DEFAULT 0,
  `status` enum('Aktif','Non-aktif') NOT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `promo_diskonmitra`
--

INSERT INTO `promo_diskonmitra` (`id`, `judul`, `deskripsi`, `kode_voucher_mitra`, `besar_diskon`, `min_box`, `status`, `updated_at`) VALUES
(2, 'Promo Diskon KADECERIA10', 'Gunakan kode KADECERIA10 untuk mendapatkan diskon sebesar 5.00%.', 'KADECERIA10', '5.00%', 200, 'Aktif', '2026-06-27 18:47:19'),
(13, 'Promo Diskon KADEHEMAT23', 'Gunakan kode KADEHEMAT23 untuk mendapatkan diskon sebesar 2.00%.', 'KADEHEMAT23', '2.00%', 150, 'Non-aktif', '2026-06-27 18:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `vouchers`
--

CREATE TABLE `vouchers` (
  `id` int(11) NOT NULL,
  `kode_voucher` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipe_potongan` enum('persen','nominal') DEFAULT NULL,
  `jumlah_potongan` decimal(12,2) DEFAULT NULL,
  `min_belanja` decimal(12,2) DEFAULT 0.00,
  `berlaku_hingga` date DEFAULT NULL,
  `status` enum('Aktif','Non-aktif') DEFAULT 'Aktif',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `khusus_pengguna_baru` enum('Ya','Tidak') NOT NULL DEFAULT 'Tidak'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers`
--

INSERT INTO `vouchers` (`id`, `kode_voucher`, `tipe_potongan`, `jumlah_potongan`, `min_belanja`, `berlaku_hingga`, `status`, `created_at`, `khusus_pengguna_baru`) VALUES
(1, 'KADENEW10', 'persen', 10.00, 0.00, '2026-12-30', 'Aktif', '2026-04-24 07:13:06', 'Ya'),
(13, 'KADECINTA12', 'nominal', 15000.00, 500000.00, '2026-04-30', 'Non-aktif', '2026-06-23 18:41:57', 'Tidak');

--
-- Triggers `vouchers`
--
DELIMITER $$
CREATE TRIGGER `update_status_promo_diskon` AFTER UPDATE ON `vouchers` FOR EACH ROW BEGIN
    IF NEW.status != OLD.status THEN
        UPDATE promo_diskon
        SET status = NEW.status 
        WHERE kode_voucher = NEW.kode_voucher;
    END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `vouchers_mitra`
--

CREATE TABLE `vouchers_mitra` (
  `id` int(11) UNSIGNED NOT NULL,
  `kode_voucher_mitra` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tipe_potongan` enum('persen','nominal') NOT NULL DEFAULT 'persen',
  `jumlah_potongan` decimal(12,2) NOT NULL DEFAULT 0.00,
  `min_box` int(11) NOT NULL DEFAULT 50,
  `berlaku_hingga` date NOT NULL,
  `status` enum('Aktif','Non-aktif') NOT NULL DEFAULT 'Aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `vouchers_mitra`
--

INSERT INTO `vouchers_mitra` (`id`, `kode_voucher_mitra`, `tipe_potongan`, `jumlah_potongan`, `min_box`, `berlaku_hingga`, `status`, `created_at`, `updated_at`) VALUES
(1, 'KADECERIA10', 'persen', 5.00, 200, '2026-12-12', 'Aktif', '2026-05-10 10:24:47', '2026-05-10 10:24:47'),
(9, 'KADEHEMAT23', 'persen', 2.00, 150, '2026-03-31', 'Non-aktif', '2026-06-23 18:42:46', NULL);

--
-- Triggers `vouchers_mitra`
--
DELIMITER $$
CREATE TRIGGER `update_status_promo_diskon_mitra` AFTER UPDATE ON `vouchers_mitra` FOR EACH ROW BEGIN
    IF NEW.status != OLD.status THEN
        UPDATE promo_diskonmitra
        SET status = NEW.status 
        WHERE kode_voucher_mitra = NEW.kode_voucher_mitra;
    END IF;
END
$$
DELIMITER ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_feedback_pesanan` (`pesanan_id`),
  ADD KEY `fk_feedback_pelanggan` (`pelanggan_id`);

--
-- Indexes for table `feedback_mitra`
--
ALTER TABLE `feedback_mitra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_feedback_mitra_pesanan` (`pesanan_mitra_id`),
  ADD KEY `mitra_id` (`mitra_id`);

--
-- Indexes for table `laporan_stok`
--
ALTER TABLE `laporan_stok`
  ADD PRIMARY KEY (`id`),
  ADD KEY `mitra_id` (`mitra_id`);

--
-- Indexes for table `laporan_stok_detail`
--
ALTER TABLE `laporan_stok_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `laporan_stok_id` (`laporan_stok_id`),
  ADD KEY `produk_mitra_id` (`produk_mitra_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mitra`
--
ALTER TABLE `mitra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `mitra_mitra_id_unique` (`mitra_id`);

--
-- Indexes for table `pelanggan`
--
ALTER TABLE `pelanggan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pelanggan_email_unique` (`email`);

--
-- Indexes for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `no_order` (`no_order`),
  ADD KEY `id_pelanggan` (`id_pelanggan`),
  ADD KEY `kode_voucher` (`kode_voucher`);

--
-- Indexes for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_id` (`pesanan_id`),
  ADD KEY `produk_id` (`produk_id`);

--
-- Indexes for table `pesanan_mitra`
--
ALTER TABLE `pesanan_mitra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pesanan_mitra_no_order_unique` (`no_order`),
  ADD KEY `id_mitra` (`id_mitra`),
  ADD KEY `kode_voucher_mitra` (`kode_voucher_mitra`);

--
-- Indexes for table `pesanan_mitra_detail`
--
ALTER TABLE `pesanan_mitra_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pesanan_mitra_id` (`pesanan_mitra_id`),
  ADD KEY `produk_mitra_id` (`produk_mitra_id`);

--
-- Indexes for table `produk`
--
ALTER TABLE `produk`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `produk_mitra`
--
ALTER TABLE `produk_mitra`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `promo_diskon`
--
ALTER TABLE `promo_diskon`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kode_voucher` (`kode_voucher`);

--
-- Indexes for table `promo_diskonmitra`
--
ALTER TABLE `promo_diskonmitra`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kode_voucher_mitra` (`kode_voucher_mitra`);

--
-- Indexes for table `vouchers`
--
ALTER TABLE `vouchers`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_voucher` (`kode_voucher`);

--
-- Indexes for table `vouchers_mitra`
--
ALTER TABLE `vouchers_mitra`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kode_voucher` (`kode_voucher_mitra`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `feedback_mitra`
--
ALTER TABLE `feedback_mitra`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `laporan_stok`
--
ALTER TABLE `laporan_stok`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `laporan_stok_detail`
--
ALTER TABLE `laporan_stok_detail`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `mitra`
--
ALTER TABLE `mitra`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pelanggan`
--
ALTER TABLE `pelanggan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `pesanan`
--
ALTER TABLE `pesanan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=109;

--
-- AUTO_INCREMENT for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=61;

--
-- AUTO_INCREMENT for table `pesanan_mitra`
--
ALTER TABLE `pesanan_mitra`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=77;

--
-- AUTO_INCREMENT for table `pesanan_mitra_detail`
--
ALTER TABLE `pesanan_mitra_detail`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=82;

--
-- AUTO_INCREMENT for table `produk`
--
ALTER TABLE `produk`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `produk_mitra`
--
ALTER TABLE `produk_mitra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `promo_diskon`
--
ALTER TABLE `promo_diskon`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `promo_diskonmitra`
--
ALTER TABLE `promo_diskonmitra`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vouchers`
--
ALTER TABLE `vouchers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `vouchers_mitra`
--
ALTER TABLE `vouchers_mitra`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `fk_feedback_pelanggan` FOREIGN KEY (`pelanggan_id`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_feedback_pesanan` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback_mitra`
--
ALTER TABLE `feedback_mitra`
  ADD CONSTRAINT `feedback_mitra_ibfk_1` FOREIGN KEY (`mitra_id`) REFERENCES `mitra` (`mitra_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_feedback_mitra_pesanan` FOREIGN KEY (`pesanan_mitra_id`) REFERENCES `pesanan_mitra` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `laporan_stok`
--
ALTER TABLE `laporan_stok`
  ADD CONSTRAINT `laporan_stok_ibfk_1` FOREIGN KEY (`mitra_id`) REFERENCES `mitra` (`mitra_id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `laporan_stok_detail`
--
ALTER TABLE `laporan_stok_detail`
  ADD CONSTRAINT `laporan_stok_detail_ibfk_1` FOREIGN KEY (`laporan_stok_id`) REFERENCES `laporan_stok` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `laporan_stok_detail_ibfk_2` FOREIGN KEY (`produk_mitra_id`) REFERENCES `produk_mitra` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan`
--
ALTER TABLE `pesanan`
  ADD CONSTRAINT `pesanan_ibfk_1` FOREIGN KEY (`id_pelanggan`) REFERENCES `pelanggan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pesanan_ibfk_2` FOREIGN KEY (`kode_voucher`) REFERENCES `vouchers` (`kode_voucher`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan_detail`
--
ALTER TABLE `pesanan_detail`
  ADD CONSTRAINT `pesanan_detail_ibfk_1` FOREIGN KEY (`pesanan_id`) REFERENCES `pesanan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pesanan_detail_ibfk_2` FOREIGN KEY (`produk_id`) REFERENCES `produk` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan_mitra`
--
ALTER TABLE `pesanan_mitra`
  ADD CONSTRAINT `pesanan_mitra_ibfk_1` FOREIGN KEY (`id_mitra`) REFERENCES `mitra` (`mitra_id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pesanan_mitra_ibfk_2` FOREIGN KEY (`kode_voucher_mitra`) REFERENCES `vouchers_mitra` (`kode_voucher_mitra`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `pesanan_mitra_detail`
--
ALTER TABLE `pesanan_mitra_detail`
  ADD CONSTRAINT `pesanan_mitra_detail_ibfk_1` FOREIGN KEY (`pesanan_mitra_id`) REFERENCES `pesanan_mitra` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `pesanan_mitra_detail_ibfk_2` FOREIGN KEY (`produk_mitra_id`) REFERENCES `produk_mitra` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `promo_diskon`
--
ALTER TABLE `promo_diskon`
  ADD CONSTRAINT `promo_diskon_ibfk_1` FOREIGN KEY (`kode_voucher`) REFERENCES `vouchers` (`kode_voucher`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `promo_diskonmitra`
--
ALTER TABLE `promo_diskonmitra`
  ADD CONSTRAINT `promo_diskonmitra_ibfk_1` FOREIGN KEY (`kode_voucher_mitra`) REFERENCES `vouchers_mitra` (`kode_voucher_mitra`) ON DELETE CASCADE ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
