-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 09:51 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `efaskes_desa`
--

-- --------------------------------------------------------

--
-- Table structure for table `alat_kesehatan`
--

CREATE TABLE `alat_kesehatan` (
  `id` bigint UNSIGNED NOT NULL,
  `kategori_id` bigint UNSIGNED NOT NULL,
  `nama_alat` varchar(128) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stok` int UNSIGNED NOT NULL DEFAULT '0',
  `dibooking` int UNSIGNED NOT NULL DEFAULT '0',
  `dipinjam` int UNSIGNED NOT NULL DEFAULT '0',
  `ditahan` int UNSIGNED NOT NULL DEFAULT '0',
  `tarif_denda_harian` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `alat_kesehatan`
--

INSERT INTO `alat_kesehatan` (`id`, `kategori_id`, `nama_alat`, `deskripsi`, `foto`, `stok`, `dibooking`, `dipinjam`, `ditahan`, `tarif_denda_harian`, `created_at`, `updated_at`) VALUES
(1, 1, 'Kursi Roda', 'Kursi roda lipat standar untuk dewasa.', 'alat/JDDwGKPcXRWEPhGW0H475Gma30EeIdEH6dbGQhPv.jpg', 5, 0, 0, 0, 2000, '2026-12-07 21:45:04', '2026-12-12 22:40:28'),
(2, 1, 'Kruk Tongkat', 'Sepasang kruk ketiak dengan tinggi yang dapat diatur.', 'alat/m6eHEgJSdUYCdm77tBntlFwbJ0dvQTubgkM7kkFM.jpg', 8, 0, 0, 0, 1000, '2026-12-07 21:45:04', '2026-12-13 00:14:15'),
(3, 2, 'Tabung Oksigen', 'Tabung oksigen portabel beserta regulator.', 'alat/8iOhEGXgNBJg0IA9TEAC5n2e0d0dSYk3QgtaQfEZ.jpg', 4, 0, 0, 0, 5000, '2026-12-07 21:45:04', '2026-12-12 22:40:44'),
(4, 3, 'Penyangga Leher', 'Penyangga leher (cervical collar) untuk cedera ringan.', 'alat/mVBmOHitTim2beAhJfOoMVQJRPREqBqQevlQS9Vr.jpg', 6, 0, 0, 0, 1000, '2026-12-07 21:45:04', '2026-12-12 22:41:11');

-- --------------------------------------------------------

--
-- Table structure for table `booking`
--

CREATE TABLE `booking` (
  `id` bigint UNSIGNED NOT NULL,
  `no_booking` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `tgl_booking` datetime NOT NULL,
  `batas_ambil` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `booking_detail`
--

CREATE TABLE `booking_detail` (
  `id` bigint UNSIGNED NOT NULL,
  `booking_id` bigint UNSIGNED NOT NULL,
  `alat_id` bigint UNSIGNED NOT NULL,
  `jumlah` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `kategori`
--

CREATE TABLE `kategori` (
  `id` bigint UNSIGNED NOT NULL,
  `nama_kategori` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kategori`
--

INSERT INTO `kategori` (`id`, `nama_kategori`, `created_at`, `updated_at`) VALUES
(1, 'Alat Bantu Jalan', '2026-12-07 21:45:04', '2026-12-07 21:45:04'),
(2, 'Alat Pernapasan', '2026-12-07 21:45:04', '2026-12-07 21:45:04'),
(3, 'Perawatan Medis', '2026-12-07 21:45:04', '2026-12-07 21:45:04');

-- --------------------------------------------------------

--
-- Table structure for table `log_aktivitas`
--

CREATE TABLE `log_aktivitas` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `pelaku` varchar(160) COLLATE utf8mb4_unicode_ci NOT NULL,
  `aksi` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `subjek_tipe` varchar(40) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subjek_id` bigint UNSIGNED DEFAULT NULL,
  `data` json DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `log_aktivitas`
--

INSERT INTO `log_aktivitas` (`id`, `user_id`, `pelaku`, `aksi`, `deskripsi`, `subjek_tipe`, `subjek_id`, `data`, `ip_address`, `created_at`) VALUES
(1, 3, 'Budi Santoso (Warga)', 'pemesanan.dibuat', 'Pemesanan B261208001 dibuat untuk Budi Santoso (Kruk Tongkat x1).', 'Booking', 1, '{\"warga_id\": 3, \"no_booking\": \"B261208001\"}', '127.0.0.1', '2026-12-07 21:46:04'),
(2, 3, 'Muhammad Djikstra (Warga)', 'pemesanan.batal', 'Pemesanan B261208001 milik Muhammad Djikstra dibatalkan (Kruk Tongkat x1). Stok dikembalikan.', 'Booking', 1, '{\"warga_id\": 3, \"no_booking\": \"B261208001\"}', '127.0.0.1', '2026-12-13 00:02:58'),
(3, 3, 'Muhammad Djikstra (Warga)', 'pemesanan.dibuat', 'Pemesanan B261213001 dibuat untuk Muhammad Djikstra (Kruk Tongkat x1).', 'Booking', 2, '{\"warga_id\": 3, \"no_booking\": \"B261213001\"}', '127.0.0.1', '2026-12-13 00:03:45'),
(4, 3, 'Muhammad Djikstra (Warga)', 'pemesanan.batal', 'Pemesanan B261213001 milik Muhammad Djikstra dibatalkan (Kruk Tongkat x1). Stok dikembalikan.', 'Booking', 2, '{\"warga_id\": 3, \"no_booking\": \"B261213001\"}', '127.0.0.1', '2026-12-13 00:14:15'),
(5, 1, 'Admin Puskesmas (Admin)', 'akun.ubah', 'Akun Siti Nuh diubah. Nama: Siti Petugas → Siti Nuh.', 'User', 2, NULL, '127.0.0.1', '2026-12-13 02:28:46');

-- --------------------------------------------------------

--
-- Table structure for table `masukan`
--

CREATE TABLE `masukan` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `alat_id` bigint UNSIGNED NOT NULL,
  `pinjam_detail_id` bigint UNSIGNED DEFAULT NULL,
  `jenis` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sentimen` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kategori` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pesan` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Baru',
  `catatan_internal` text COLLATE utf8mb4_unicode_ci,
  `ditangani_oleh_id` bigint UNSIGNED DEFAULT NULL,
  `ditangani_pada` datetime DEFAULT NULL,
  `jumlah_ditahan` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_11_26_063402_create_kategoris_table', 1),
(5, '2026_11_26_063406_create_alat_kesehatans_table', 1),
(6, '2026_11_30_045103_add_verifikasi_to_users_table', 1),
(7, '2026_12_01_042617_add_kontak_to_users_table', 1),
(8, '2026_12_02_043145_create_settings_table', 1),
(9, '2026_12_02_043150_create_temp_table', 1),
(10, '2026_12_02_043153_create_booking_tables', 1),
(11, '2026_12_02_133359_create_pinjam_tables', 1),
(12, '2026_12_03_005353_make_email_nullable_on_users_table', 1),
(13, '2026_12_03_045958_create_masukan_table', 1),
(14, '2026_12_03_150000_create_log_aktivitas_table', 1),
(15, '2026_12_07_090000_rename_sumbangan_in_activity_log', 1);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pinjam`
--

CREATE TABLE `pinjam` (
  `id` bigint UNSIGNED NOT NULL,
  `no_pinjam` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `petugas_pinjam_id` bigint UNSIGNED DEFAULT NULL,
  `tgl_pinjam` datetime NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `pinjam_detail`
--

CREATE TABLE `pinjam_detail` (
  `id` bigint UNSIGNED NOT NULL,
  `pinjam_id` bigint UNSIGNED NOT NULL,
  `alat_id` bigint UNSIGNED NOT NULL,
  `no_seri` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `kondisi_pinjam` varchar(16) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'baik',
  `catatan_pinjam` text COLLATE utf8mb4_unicode_ci,
  `durasi_hari` int UNSIGNED NOT NULL,
  `jatuh_tempo` datetime NOT NULL,
  `tarif_harian` int UNSIGNED NOT NULL DEFAULT '0',
  `status` varchar(10) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Pinjam',
  `tgl_kembali` datetime DEFAULT NULL,
  `petugas_kembali_id` bigint UNSIGNED DEFAULT NULL,
  `kondisi_kembali` varchar(16) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `catatan_kembali` text COLLATE utf8mb4_unicode_ci,
  `hari_terlambat` int UNSIGNED NOT NULL DEFAULT '0',
  `denda` int UNSIGNED NOT NULL DEFAULT '0',
  `status_denda` varchar(12) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'tidak_ada',
  `diterima_oleh_id` bigint UNSIGNED DEFAULT NULL,
  `tgl_diterima` datetime DEFAULT NULL,
  `perpanjangan_hari` int UNSIGNED NOT NULL DEFAULT '0',
  `perpanjangan_alasan` text COLLATE utf8mb4_unicode_ci,
  `perpanjangan_status` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `perpanjangan_oleh_id` bigint UNSIGNED DEFAULT NULL,
  `perpanjangan_tgl_putusan` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('avndauaZAqUCXmbf5eegGn6FDT8Jcvw0XbXBXaMd', 3, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'eyJfdG9rZW4iOiJMRUpRVG5lNkIyY0RQaUF3dGd2MFlzd0RCMVJoTTRpQ0xSRThNNzQ5IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDAiLCJyb3V0ZSI6ImthdGFsb2cifSwibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiOjMsInBhc3N3b3JkX2hhc2hfd2ViIjoiNTA2MzQxZWQ5MWMxYjg5YjA3NWZhMGFmMjk5ZGUzOTU4ZDNkYjNkNjM3ZmRmMTkxZDQ4ZDBiMDM3ZmNjMDIyNSJ9', 1797154259);

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `key` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`key`, `value`, `created_at`, `updated_at`) VALUES
('batas_pemesanan', '3', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('durasi_default_hari', '7', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('jatuh_tempo_segera_hari', '2', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_alamat', 'Jl. Mawar No. 12, Desa Sukamaju, Kecamatan Contoh, Kabupaten Fiktif', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_catatan_pengambilan', 'Bawa bukti pemesanan ini dan kartu identitas asli saat mengambil alat.', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_email', 'kesehatan@sukamaju.example', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_jam_layanan', 'Senin sampai Jumat 08.00-15.00, Sabtu 08.00-12.00', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_nama', 'Pos Kesehatan Desa Sukamaju', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('klinik_telepon', '0812-3456-7890', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('masa_ambil_jam', '24', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('masa_tenggang_jam', '24', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('perpanjangan_maks_hari', '7', '2026-12-07 21:45:03', '2026-12-07 21:45:03'),
('tarif_default', '2000', '2026-12-07 21:45:03', '2026-12-07 21:45:03');

-- --------------------------------------------------------

--
-- Table structure for table `temp`
--

CREATE TABLE `temp` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `alat_id` bigint UNSIGNED NOT NULL,
  `jumlah` int UNSIGNED NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci,
  `telepon` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rt` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rw` varchar(3) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role_id` tinyint UNSIGNED NOT NULL DEFAULT '2',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `terverifikasi_pada` timestamp NULL DEFAULT NULL,
  `diverifikasi_oleh` bigint UNSIGNED DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `alamat`, `telepon`, `rt`, `rw`, `foto`, `role_id`, `is_active`, `terverifikasi_pada`, `diverifikasi_oleh`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Puskesmas', 'admin@efaskes.test', '$2y$12$PIkfHLh1x0p3p2W.G.fu8ed1Vl5xDcLdL8IXLwuJ5z.cj51de74g6', 'Kantor Puskesmas Desa', NULL, NULL, NULL, NULL, 1, 1, NULL, NULL, NULL, '2026-12-07 21:45:04', '2026-12-07 21:45:04'),
(2, 'Siti Nuh', 'petugas@efaskes.test', '$2y$12$3uP4r9zyTZ28t72LsQbJPeCh7wMHnUej1TeXPZ7tcpj8N2xiVYxEu', 'Posyandu Desa Contoh', NULL, NULL, NULL, NULL, 3, 1, NULL, NULL, NULL, '2026-12-07 21:45:04', '2026-12-13 02:28:46'),
(3, 'Muhammad Djikstra', 'warga@efaskes.test', '$2y$12$VcUZyef6q5Pxx5yVzBNz0eA5N3TLKOjGl0MCCUp8mYEIbQRzza7Mq', 'RT 02 RW 01, Desa Contoh', '08774718554', '15', '15', 'foto_profil/TR6dsGfRNTPxUCHqb6vc8d2tTwiODIsXVYclcPam.png', 2, 1, '2026-12-12 18:53:24', 1, NULL, '2026-12-07 21:45:04', '2026-12-13 00:02:43');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `alat_kesehatan`
--
ALTER TABLE `alat_kesehatan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `alat_kesehatan_nama_alat_unique` (`nama_alat`),
  ADD KEY `alat_kesehatan_kategori_id_foreign` (`kategori_id`);

--
-- Indexes for table `booking`
--
ALTER TABLE `booking`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_no_booking_unique` (`no_booking`),
  ADD KEY `booking_user_id_foreign` (`user_id`),
  ADD KEY `booking_batas_ambil_index` (`batas_ambil`);

--
-- Indexes for table `booking_detail`
--
ALTER TABLE `booking_detail`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `booking_detail_booking_id_alat_id_unique` (`booking_id`,`alat_id`),
  ADD KEY `booking_detail_alat_id_foreign` (`alat_id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `kategori`
--
ALTER TABLE `kategori`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `kategori_nama_kategori_unique` (`nama_kategori`);

--
-- Indexes for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD PRIMARY KEY (`id`),
  ADD KEY `log_aktivitas_user_id_foreign` (`user_id`),
  ADD KEY `log_aktivitas_aksi_index` (`aksi`),
  ADD KEY `log_aktivitas_created_at_index` (`created_at`);

--
-- Indexes for table `masukan`
--
ALTER TABLE `masukan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `masukan_pinjam_detail_id_unique` (`pinjam_detail_id`),
  ADD KEY `masukan_user_id_foreign` (`user_id`),
  ADD KEY `masukan_ditangani_oleh_id_foreign` (`ditangani_oleh_id`),
  ADD KEY `masukan_status_index` (`status`),
  ADD KEY `masukan_alat_id_jenis_index` (`alat_id`,`jenis`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `pinjam`
--
ALTER TABLE `pinjam`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `pinjam_no_pinjam_unique` (`no_pinjam`),
  ADD KEY `pinjam_user_id_foreign` (`user_id`),
  ADD KEY `pinjam_petugas_pinjam_id_foreign` (`petugas_pinjam_id`),
  ADD KEY `pinjam_tgl_pinjam_index` (`tgl_pinjam`);

--
-- Indexes for table `pinjam_detail`
--
ALTER TABLE `pinjam_detail`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pinjam_detail_pinjam_id_foreign` (`pinjam_id`),
  ADD KEY `pinjam_detail_alat_id_foreign` (`alat_id`),
  ADD KEY `pinjam_detail_petugas_kembali_id_foreign` (`petugas_kembali_id`),
  ADD KEY `pinjam_detail_diterima_oleh_id_foreign` (`diterima_oleh_id`),
  ADD KEY `pinjam_detail_perpanjangan_oleh_id_foreign` (`perpanjangan_oleh_id`),
  ADD KEY `pinjam_detail_jatuh_tempo_index` (`jatuh_tempo`),
  ADD KEY `pinjam_detail_status_index` (`status`),
  ADD KEY `pinjam_detail_tgl_kembali_index` (`tgl_kembali`),
  ADD KEY `pinjam_detail_status_denda_index` (`status_denda`),
  ADD KEY `pinjam_detail_perpanjangan_status_index` (`perpanjangan_status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `temp`
--
ALTER TABLE `temp`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `temp_user_id_alat_id_unique` (`user_id`,`alat_id`),
  ADD KEY `temp_alat_id_foreign` (`alat_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD KEY `users_role_id_index` (`role_id`),
  ADD KEY `users_diverifikasi_oleh_foreign` (`diverifikasi_oleh`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `alat_kesehatan`
--
ALTER TABLE `alat_kesehatan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `booking`
--
ALTER TABLE `booking`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `booking_detail`
--
ALTER TABLE `booking_detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kategori`
--
ALTER TABLE `kategori`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `masukan`
--
ALTER TABLE `masukan`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `pinjam`
--
ALTER TABLE `pinjam`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `pinjam_detail`
--
ALTER TABLE `pinjam_detail`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `temp`
--
ALTER TABLE `temp`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `alat_kesehatan`
--
ALTER TABLE `alat_kesehatan`
  ADD CONSTRAINT `alat_kesehatan_kategori_id_foreign` FOREIGN KEY (`kategori_id`) REFERENCES `kategori` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `booking`
--
ALTER TABLE `booking`
  ADD CONSTRAINT `booking_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `booking_detail`
--
ALTER TABLE `booking_detail`
  ADD CONSTRAINT `booking_detail_alat_id_foreign` FOREIGN KEY (`alat_id`) REFERENCES `alat_kesehatan` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `booking_detail_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `booking` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `log_aktivitas`
--
ALTER TABLE `log_aktivitas`
  ADD CONSTRAINT `log_aktivitas_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `masukan`
--
ALTER TABLE `masukan`
  ADD CONSTRAINT `masukan_alat_id_foreign` FOREIGN KEY (`alat_id`) REFERENCES `alat_kesehatan` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `masukan_ditangani_oleh_id_foreign` FOREIGN KEY (`ditangani_oleh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `masukan_pinjam_detail_id_foreign` FOREIGN KEY (`pinjam_detail_id`) REFERENCES `pinjam_detail` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `masukan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `pinjam`
--
ALTER TABLE `pinjam`
  ADD CONSTRAINT `pinjam_petugas_pinjam_id_foreign` FOREIGN KEY (`petugas_pinjam_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pinjam_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE RESTRICT;

--
-- Constraints for table `pinjam_detail`
--
ALTER TABLE `pinjam_detail`
  ADD CONSTRAINT `pinjam_detail_alat_id_foreign` FOREIGN KEY (`alat_id`) REFERENCES `alat_kesehatan` (`id`) ON DELETE RESTRICT,
  ADD CONSTRAINT `pinjam_detail_diterima_oleh_id_foreign` FOREIGN KEY (`diterima_oleh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pinjam_detail_perpanjangan_oleh_id_foreign` FOREIGN KEY (`perpanjangan_oleh_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pinjam_detail_petugas_kembali_id_foreign` FOREIGN KEY (`petugas_kembali_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `pinjam_detail_pinjam_id_foreign` FOREIGN KEY (`pinjam_id`) REFERENCES `pinjam` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `temp`
--
ALTER TABLE `temp`
  ADD CONSTRAINT `temp_alat_id_foreign` FOREIGN KEY (`alat_id`) REFERENCES `alat_kesehatan` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `temp_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_diverifikasi_oleh_foreign` FOREIGN KEY (`diverifikasi_oleh`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
