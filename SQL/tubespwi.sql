-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 24, 2026 at 10:06 AM
-- Server version: 8.4.3
-- PHP Version: 8.3.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `tubespwi`
--

-- --------------------------------------------------------

--
-- Table structure for table `cards`
--

CREATE TABLE `cards` (
  `id` bigint UNSIGNED NOT NULL,
  `category` enum('Action Card','Item Card','Mission Card','Character Card') COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `faculty` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `buff` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `effect` text COLLATE utf8mb4_unicode_ci,
  `task` text COLLATE utf8mb4_unicode_ci,
  `price` int DEFAULT NULL,
  `reward_type` enum('PP','Koin') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reward_amount` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cards`
--

INSERT INTO `cards` (`id`, `category`, `name`, `faculty`, `buff`, `effect`, `task`, `price`, `reward_type`, `reward_amount`, `description`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Action Card', 'WIFI Mati', NULL, NULL, 'Pilih Lawan ; ia tidak boleh memaikan Action pada giliran berikutnya', NULL, NULL, NULL, NULL, NULL, 'cards/z8F0WaW78sLbvPYUJdw7dOniq4b8E0rirximbCJQ.png', '2026-12-14 20:50:20', '2026-12-14 20:53:09'),
(2, 'Character Card', 'Citra Maharani', 'FEB', 'Hemat cermat | Akuntan', 'Diskon Satu koin saat membeli Item di kantin (Harga akhir minimal 1 koin )', NULL, NULL, NULL, NULL, NULL, 'cards/72HLRXwUpyg7kdvqRAaIK5hhOJlFOKRxAqJGD1th.png', '2026-12-14 21:13:59', '2026-12-14 21:13:59'),
(3, 'Character Card', 'Gilang Prayoga', 'FTE', 'Teggangan Tinggi | Asisten Lab Elektro', '+ 2 Skor Lomba di Lomba Pertama yang ia ikuti tiap ronde', NULL, NULL, NULL, NULL, NULL, 'cards/RFGP9iYQut0x8aMJC36XFy4mpggWmyfC59tAN7Po.png', '2026-12-14 21:22:46', '2026-12-14 21:22:46'),
(4, 'Character Card', 'Kevin Wiratama', 'FEB', 'Dividen | Investor Kampus', 'Setiap kali lawan membayar  sewa fakultasnya, Dapat + 1 koin tambahan dari bank', NULL, NULL, NULL, NULL, NULL, 'cards/jwvcvJREtpt3r7chogNun6hbUBOinq7BECih3Csy.png', '2026-12-14 21:25:01', '2026-12-14 21:25:01'),
(6, 'Character Card', 'Farrel Satria', 'FKS', 'Negosiasi | Juru Debat', 'Sebelum Lomba, Boleh Menawarkan Damai; Jika Keduanya Setuju Membatalkan Lomba, Masing-masing dapat + 1 Koin', NULL, NULL, NULL, NULL, NULL, 'cards/THKEE09BJIRnzPaglDBvUXj3l1iPh4xAoIo8I0RZ.png', '2026-12-14 21:27:14', '2026-12-14 21:27:14'),
(7, 'Character Card', 'Nadia Putri', 'FKS', 'Patch Update | Asisten Lab Pemrograman', 'Sekali PerRonde, Boleh Mengabaikan Seluruh efek Satu Petak Nerf', NULL, NULL, NULL, NULL, NULL, 'cards/xS6GVhPGeySDFNffr7YBFKdzNgN1HGNUqWJfKhaH.png', '2026-12-14 21:31:13', '2026-12-18 04:39:02'),
(8, 'Character Card', 'Arya Pratama', 'FIT', 'Algoritma Juara | Juara coding', 'Ganteng Rupawan', NULL, NULL, NULL, NULL, NULL, 'cards/CQF8OD1EVcYsWjeYZovJJ9k69QiqN7plKmM8v9XB.png', '2026-12-18 04:42:20', '2026-12-18 04:42:20'),
(9, 'Action Card', 'Jalan Pintas', NULL, NULL, 'Bergerak Maju 2 Petak setelah Lemparan Dadu', NULL, NULL, NULL, NULL, NULL, 'cards/Yf7NrBUmHZDN6zrzMu7bEoaylK9ropvD835sjKp5.png', '2026-12-23 07:46:41', '2026-12-23 07:46:41'),
(10, 'Action Card', 'Jalan Menuju Wisuda', NULL, NULL, 'Jika Memiliki Minimal 12 PP, Dapat +1 poin PP ; Syarat kembali ke Rektorat Tetap Berlaku', NULL, NULL, NULL, NULL, NULL, 'cards/P02XaiXExABUhZemt3bMhYPhbnVNRUPRvEHOi3VI.png', '2026-12-23 07:48:15', '2026-12-23 07:48:15'),
(11, 'Action Card', 'Kesempatan Kedua', NULL, NULL, 'Jika Gagal Menyelesaikan Misi Giliran Ini, Dapat Satu Kesempatan Tambahan Pada Giliran Berikutnya', NULL, NULL, NULL, NULL, NULL, 'cards/uSpPkddnHk9C8QoPSbeXU2dwKR4nLJ3t9qnEnxEe.png', '2026-12-23 07:49:21', '2026-12-23 07:49:21'),
(12, 'Action Card', 'Pinjaman Buku', NULL, NULL, 'Ambil 1 Kartu Mission Tambahan; Jika Penuh Buang 1 Kartu Mission Di tangan', NULL, NULL, NULL, NULL, NULL, 'cards/Bmv4nngryo8cRzbKHE1RCUU133JauFFLeWCKxaaR.png', '2026-12-23 07:59:17', '2026-12-23 07:59:17'),
(13, 'Action Card', 'Rezeki Anak Kos', NULL, NULL, 'Lempar Dadu; 1-3 Mendapat +2 koin; 4-8 Mendapat +4', NULL, NULL, NULL, NULL, NULL, 'cards/bWZmBiMxhHODOsV0RTiSo5v4gqmYZ6nevnZehzKC.png', '2026-12-23 08:01:30', '2026-12-23 08:01:30'),
(14, 'Item Card', 'Stabilo Ajaib', NULL, NULL, '+1 Skor setelah dadu Duel di Lempar', NULL, 2, NULL, NULL, NULL, 'cards/dFRXrBtdCSnITMOvbgkwVtzAWdwEx4WMuT5Klzm7.png', '2026-12-23 08:09:07', '2026-12-23 08:09:07'),
(15, 'Item Card', 'Laptop Gaming', NULL, NULL, '+2 Skor Pada Duel; Maksimal Satu kali Tiap Ronde', NULL, 5, NULL, NULL, NULL, 'cards/O3DuDk8eBiacEQxpoC3U7PbjKmF8Tiy2LWBjF5Dd.png', '2026-12-23 08:11:49', '2026-12-23 08:11:49'),
(16, 'Item Card', 'Kalkulator Ilmiah', NULL, NULL, '+1 Skor untuk Duel di Petak Fakultas', NULL, 4, NULL, NULL, NULL, 'cards/BxJOMTiF6Hn7hdvZHDCnyJxXIwE6ASaidHS85v4w.png', '2026-12-23 08:13:57', '2026-12-23 08:13:57'),
(17, 'Item Card', 'PowerBank', NULL, NULL, 'Batalkan satu efek Nerf yang menargetkan pemilik', NULL, 2, NULL, NULL, NULL, 'cards/ae6CEjOk10NozsBRrbNsaI6zSYvRWGOceOObzZ9F.png', '2026-12-23 08:16:12', '2026-12-23 08:16:12'),
(18, 'Item Card', 'Payung Kampus', NULL, NULL, 'Abaikan Satu efek yang mengurangi pergerakan', NULL, 2, NULL, NULL, NULL, 'cards/AcR6NI2IvcmDuqBqFxhqAe61gOECOEMWyNDVvB0V.png', '2026-12-23 08:18:08', '2026-12-23 08:18:08'),
(19, 'Item Card', 'Jaket Himpunan', NULL, NULL, '+1 Skor Duel di Fakultas Asal', NULL, 5, NULL, NULL, NULL, 'cards/32hicBMq3cKhx8QeW0FXue31Q3xrYOe9tOtJMiNm.png', '2026-12-23 08:19:12', '2026-12-23 08:19:12');

-- --------------------------------------------------------

--
-- Table structure for table `guides`
--

CREATE TABLE `guides` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `guides`
--

INSERT INTO `guides` (`id`, `title`, `content`, `sort_order`, `created_at`, `updated_at`) VALUES
(2, 'Cara Scan Kartu AR di Aplikasi', 'Tekan PLAY GAME lalu arahkan kamera HP ke kartu fisik (Character, Item, atau Mission). Model 3D akan muncul di atas kartu—geser 1 jari pada model untuk memutar dan cubit 2 jari untuk zoom. Ketuk model 3D atau tekan tombol INFO untuk melihat detail kartu.', 1, '2026-12-23 03:02:16', '2026-12-23 03:09:39'),
(3, 'Cara Pakai Duel Dadu di Aplikasi', 'Saat terjadi duel di permainan, tekan tombol DUEL. Pilih kartu Item atau Action fisik yang dikeluarkan tiap pemain (1 kartu hanya bisa dipakai oleh 1 pemain), lalu masing-masing menekan LEMPAR. Skor tertinggi menang, dan hadiah/penalti mengikuti babak semester serta kartu di meja (seri = tidak ada koin berpindah).', 2, '2026-12-23 03:09:59', '2026-12-23 03:10:28'),
(4, 'Tujuan & Cara Menang', 'Kumpulkan minimal 15 Poin Prestasi (PP) lalu kembali ke Gedung Rektorat untuk menghadapi Sidang Akhir dan meraih Beasiswa Wisuda Emas. Jika hingga Ronde ke-10 belum ada yang memenuhi syarat, pemenang ditentukan dari PP terbanyak (jika seri: Koin terbanyak, lalu jumlah aset terbanyak).', 3, '2026-12-23 03:10:20', '2026-12-23 03:10:35'),
(5, 'Persiapan & Modal Awal', 'Dimainkan 2–4 pemain di papan 40 petak (mulai dari Gedung Rektorat). Setiap pemain memilih 1 Character Card dan mendapat 6 Jatah Absen, 10 Koin, serta 0 PP. Batas kartu di tangan maksimal 5 kartu (khusus Manajer Produksi: 6 kartu), dan maksimal 2 Mission Card aktif (berlaku 2 ronde).', 4, '2026-12-23 03:10:58', '2026-12-23 03:10:58'),
(6, '3 Babak Semester (10 Ronde)', 'OSPEK (Ronde 1–3): Bangun strategi dan kumpulkan modal awal. • UTS (Ronde 4–7): Persaingan meningkat, selesaikan berbagai misi. • UAS (Ronde 8–10): Tahap akhir mempertahankan pencapaian dan meraih kelulusan. Aturan hadiah kompetisi berubah di setiap pergantian semester.', 5, '2026-12-23 03:11:21', '2026-12-23 03:11:21'),
(7, 'Urutan Giliran Bermain', 'Cek dan gunakan Buff Karakter (maksimal 1x per putaran).\r\nLempar 2 dadu (2d6) untuk menentukan langkah.\r\nBergerak sesuai angka dadu dan jalankan efek petak tempat berhenti (Fakultas, Mission, Action, Kantin, Spot Bonus, atau Nerf).', 6, '2026-12-23 03:11:49', '2026-12-23 03:11:49'),
(8, '4 Pojok Spesial & Efek Petak', 'Gedung Rektorat: Titik awal & tempat Sidang Akhir. • Open Library: Istirahat dan memulihkan jatah absen. • Ruang Remedial: Lewatkan giliran atau bayar 3 Koin. • Petak Duel: Duel dengan semua pemain. Di Petak Fakultas, pemain dapat menjadi Dekan (bayar 8 Koin), membayar 2 Koin ke Dekan lawan, atau mendapat +1/+2 PP di fakultas sendiri.', 7, '2026-12-23 03:12:09', '2026-12-23 03:12:21'),
(9, 'Kompetisi, Hadiah & SP 3', 'Kompetisi atau Duel terjadi di Petak Lomba, awal Pergantian Semester, atau lewat Action Card: • OSPEK: Dapat/hilang Koin sesuai nominal kartu. • UTS: x2 Koin sesuai nominal kartu. • UAS: Dapat/hilang Poin Prestasi (PP) sesuai nominal kartu. Jika tidak punya Koin, ganti dengan Jatah Absen. Jika Jatah Absen mencapai 0, pemain terkena SP3 dan langsung kalah.', 8, '2026-12-23 03:12:46', '2026-12-23 03:12:46');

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
(1, '2026_12_15_025307_create_characters_table', 1),
(2, '2026_12_18_102218_create_personal_access_tokens_table', 2),
(3, '2026_12_23_085021_create_guides_table', 3),
(4, '2026_12_23_160213_create_users_table', 4),
(5, '2026_12_24_000000_add_role_to_users_table', 4),
(6, '2026_12_23_170050_add_faculty_to_users_table', 5);

-- --------------------------------------------------------

--
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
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
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `faculty` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `faculty`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`, `role`) VALUES
(3, 'awaaa', 'njajiw@gmail.com', 'FIT', NULL, '$2y$12$Tt36kekPgYALrzTlkNEhbOdts2G8dJD6FgflgDnhO5eVhLkYYgxWe', 'mOSIwe33mAh42e3d5YTRd8POkTnf62CQGPpDeeNLEo91v66RmJYZJukl4sOC', '2026-12-23 10:48:28', '2026-12-23 10:48:28', 'admin'),
(4, 'njajiw', 'admin@gmail.com', 'FK', NULL, '$2y$12$DXUR1d0COvkXfi3lD744LeLf.W7sqTSbh1a3wgaGdroTNGdaZvmw2', NULL, '2026-12-23 11:06:36', '2026-12-23 11:06:36', 'super_admin'),
(5, 'helenn', 'Helenn.A@gmail.com', 'FIT', NULL, '$2y$12$6SeT6NhYL3tsfsgpCUKBHuMnkHScKzdTWrRvr8hYBEJm.nP942c9O', NULL, NULL, NULL, 'admin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cards`
--
ALTER TABLE `cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`),
  ADD KEY `personal_access_tokens_expires_at_index` (`expires_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cards`
--
ALTER TABLE `cards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
