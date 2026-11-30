-- BFC Academy Management System Database Dump
-- Generated for Cloud / Vercel Hosting Migration

SET FOREIGN_KEY_CHECKS=0;

DROP TABLE IF EXISTS `coaches`;
CREATE TABLE `coaches` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `spesialisasi` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `coaches` (`id`, `nama`, `no_telepon`, `email`, `spesialisasi`, `foto`, `status`, `created_at`, `updated_at`) VALUES ('1', 'Hendra Kurniawan', '081234567801', 'hendra@bfc-academy.com', 'Head Coach & Taktik Formasi', NULL, 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `coaches` (`id`, `nama`, `no_telepon`, `email`, `spesialisasi`, `foto`, `status`, `created_at`, `updated_at`) VALUES ('3', 'Rizky Ramadhan', '081234567803', 'rizky@bfc-academy.com', 'Fisik & Agility Pemain Muda', NULL, 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `coaches` (`id`, `nama`, `no_telepon`, `email`, `spesialisasi`, `foto`, `status`, `created_at`, `updated_at`) VALUES ('4', 'Muhammad Ihsanul Arifin', '085751506492', 'ihsanul.arifin890@gmail.com', 'Goalkeeper', 'coaches/Yht0LCbaEh7mibOa0UM8qzpMvZZ5CPhYFoXNyhGs.jpg', 'aktif', '2026-11-21 00:34:20', '2026-11-21 00:52:23');

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('1', '2014_10_12_000000_create_users_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('2', '2014_10_12_100000_create_password_reset_tokens_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('3', '2019_08_19_000000_create_failed_jobs_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('4', '2019_12_14_000001_create_personal_access_tokens_table', '1');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('5', '2024_01_01_000000_add_role_to_users_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('6', '2024_01_01_000001_create_players_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('7', '2024_01_01_000002_create_coaches_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('8', '2024_01_01_000003_create_programs_table', '2');
INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES ('9', '2024_01_01_000004_create_payments_table', '2');

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `payments`;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `player_id` bigint unsigned NOT NULL,
  `program_id` bigint unsigned NOT NULL,
  `jumlah` decimal(12,2) NOT NULL,
  `tanggal_bayar` date NOT NULL,
  `metode_pembayaran` enum('tunai','transfer') COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('lunas','belum_lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum_lunas',
  `keterangan` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_player_id_foreign` (`player_id`),
  KEY `payments_program_id_foreign` (`program_id`),
  CONSTRAINT `payments_player_id_foreign` FOREIGN KEY (`player_id`) REFERENCES `players` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_program_id_foreign` FOREIGN KEY (`program_id`) REFERENCES `programs` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `payments` (`id`, `player_id`, `program_id`, `jumlah`, `tanggal_bayar`, `metode_pembayaran`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES ('1', '1', '1', '250000.00', '2026-11-15', 'transfer', 'lunas', 'Iuran bulanan akademi futsal BFC', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `payments` (`id`, `player_id`, `program_id`, `jumlah`, `tanggal_bayar`, `metode_pembayaran`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES ('2', '2', '2', '300000.00', '2026-11-18', 'tunai', 'lunas', 'Iuran latihan U-16 via kasir lapangan', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `payments` (`id`, `player_id`, `program_id`, `jumlah`, `tanggal_bayar`, `metode_pembayaran`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES ('3', '3', '3', '200000.00', '2026-11-19', 'transfer', 'lunas', 'Registrasi Goalkeeper Clinic', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `payments` (`id`, `player_id`, `program_id`, `jumlah`, `tanggal_bayar`, `metode_pembayaran`, `status`, `keterangan`, `created_at`, `updated_at`) VALUES ('4', '4', '1', '250000.00', '2026-11-20', 'tunai', 'belum_lunas', 'Menunggu konfirmasi pembayaran', '2026-11-20 08:36:52', '2026-11-20 08:36:52');

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE `personal_access_tokens` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;


DROP TABLE IF EXISTS `players`;
CREATE TABLE `players` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `jenis_kelamin` enum('L','P') COLLATE utf8mb4_unicode_ci NOT NULL,
  `no_telepon` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `alamat` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `foto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tanggal_bergabung` date NOT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `players` (`id`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_telepon`, `alamat`, `foto`, `tanggal_bergabung`, `status`, `created_at`, `updated_at`) VALUES ('1', 'Muhammad Fathan', '2012-05-14', 'L', '082198765401', 'Jl. Merdeka No. 12, Bandung', NULL, '2024-01-10', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `players` (`id`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_telepon`, `alamat`, `foto`, `tanggal_bergabung`, `status`, `created_at`, `updated_at`) VALUES ('2', 'Aditya Pratama', '2010-08-20', 'L', '082198765402', 'Komplek Permata Indah Blok C3, Bandung', NULL, '2024-01-15', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `players` (`id`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_telepon`, `alamat`, `foto`, `tanggal_bergabung`, `status`, `created_at`, `updated_at`) VALUES ('3', 'Kevin Sanjaya', '2009-11-03', 'L', '082198765403', 'Jl. Cibaduyut Raya No. 45, Bandung', NULL, '2024-02-01', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `players` (`id`, `nama`, `tanggal_lahir`, `jenis_kelamin`, `no_telepon`, `alamat`, `foto`, `tanggal_bergabung`, `status`, `created_at`, `updated_at`) VALUES ('4', 'Siti Aisyah', '2011-03-25', 'P', '082198765404', 'Jl. Buah Batu No. 88, Bandung', NULL, '2024-02-15', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');

DROP TABLE IF EXISTS `programs`;
CREATE TABLE `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `nama_program` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `deskripsi` text COLLATE utf8mb4_unicode_ci,
  `jadwal` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `biaya` decimal(12,2) NOT NULL,
  `coach_id` bigint unsigned DEFAULT NULL,
  `status` enum('aktif','nonaktif') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'aktif',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `programs_coach_id_foreign` (`coach_id`),
  CONSTRAINT `programs_coach_id_foreign` FOREIGN KEY (`coach_id`) REFERENCES `coaches` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `programs` (`id`, `nama_program`, `deskripsi`, `jadwal`, `biaya`, `coach_id`, `status`, `created_at`, `updated_at`) VALUES ('1', 'Kelompok Usia U-12 (Junior)', 'Pengembangan teknik dasar futsal, passing, dribbling, shooting, serta pembentukan karakter sportivitas anak usia 8-12 tahun.', 'Sabtu & Minggu, 08:00 - 10:00 WIB', '250000.00', '3', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `programs` (`id`, `nama_program`, `deskripsi`, `jadwal`, `biaya`, `coach_id`, `status`, `created_at`, `updated_at`) VALUES ('2', 'Kelompok Usia U-16 (Reguler)', 'Pendalaman taktik bermain rotasi 3-1 dan 4-0, transisi bertahan ke menyerang, dan persiapan turnamen regional.', 'Selasa & Kamis, 16:00 - 18:00 WIB', '300000.00', '1', 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');
INSERT INTO `programs` (`id`, `nama_program`, `deskripsi`, `jadwal`, `biaya`, `coach_id`, `status`, `created_at`, `updated_at`) VALUES ('3', 'Special Class: Goalkeeper Clinic', 'Program pelatihan intensif posisi kiper futsal: blocking split, positioning sudut sempit, dan lemparan akurat.', 'Jumat, 16:00 - 18:00 WIB', '200000.00', NULL, 'aktif', '2026-11-20 08:36:52', '2026-11-20 08:36:52');

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','staff') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'staff',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `remember_token`, `created_at`, `updated_at`) VALUES ('2', 'Admin BFC', 'admin@bfcacademy.com', NULL, '$2y$12$iyQdVtLLg0kVt0VvONjfGeBAIh5DtexXMTPF6AUEayt2oEDSV5lX.', 'admin', NULL, '2026-11-30 01:59:31', '2026-11-30 01:59:31');

SET FOREIGN_KEY_CHECKS=1;
