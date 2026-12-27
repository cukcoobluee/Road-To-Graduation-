-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 27, 2026 at 07:57 AM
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
-- Table structure for table `action_cards`
--

CREATE TABLE `action_cards` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `effect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `stars` tinyint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `action_cards`
--

INSERT INTO `action_cards` (`id`, `name`, `value`, `effect`, `stars`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Jalan Pintas', 'Maju 2 Petak', 'Bergerak Maju 2 Petak setelah lemparan baru', 3, 'cards/xlZ5EpcPFrcvhtU6pOiCYdEQ8EPSAxPm3bDDr2Rc.png', '2026-12-26 19:03:45', '2026-12-26 19:03:45');

-- --------------------------------------------------------

--
-- Table structure for table `character_cards`
--

CREATE TABLE `character_cards` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `faculty` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nickname` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `buff` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `skill` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `stars` tinyint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `character_cards`
--

INSERT INTO `character_cards` (`id`, `name`, `faculty`, `nickname`, `buff`, `skill`, `stars`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Gilang Prayoga', 'FTE', 'Tegangan Tinggi | Asisten Lab Elektro', 'Dapat +2 skor lomba di lomba pertama yang ia ikuti tiap ronde', 'Dapat +2 skor lomba di lomba pertama yang ia ikuti tiap ronde', 4, 'cards/BJKK3VClDB4w5ABBgB0CY0OR2Y3PUxeLeFvbxMjx.png', '2026-12-26 19:23:21', '2026-12-26 19:25:06');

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

-- --------------------------------------------------------

--
-- Table structure for table `item_cards`
--

CREATE TABLE `item_cards` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `effect` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `stars` tinyint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `item_cards`
--

INSERT INTO `item_cards` (`id`, `name`, `effect`, `price`, `stars`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Minuman Energi', '+2 skor untuk satu duel', 3, 3, 'cards/Kw57q62kLemBwWW1AZmDu4APVEcjGtqvJZKGp4Lw.png', '2026-12-26 22:25:47', '2026-12-26 22:26:20');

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
(1, '2026_12_23_085021_create_guides_table', 1),
(2, '2026_12_23_160000_create_users_table', 2),
(3, '2026_12_23_160035_add_role_to_users_table', 2),
(4, '2026_12_23_170050_add_faculty_to_users_table', 2),
(5, '2026_12_26_115757_create_character_cards_table', 2),
(6, '2026_12_26_115758_create_action_cards_table', 2),
(7, '2026_12_26_115759_create_mission_cards_table', 2),
(9, '2026_12_26_115800_create_item_cards_table', 3);

-- --------------------------------------------------------

--
-- Table structure for table `mission_cards`
--

CREATE TABLE `mission_cards` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reward_type` enum('PP','Koin') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reward_amount` int UNSIGNED NOT NULL,
  `task` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `stars` tinyint UNSIGNED NOT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mission_cards`
--

INSERT INTO `mission_cards` (`id`, `name`, `reward_type`, `reward_amount`, `task`, `stars`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Acara Sukses', 'PP', 2, 'Menang Duel Tanpa menggunakan Item', 3, 'cards/at27vJROKhvK2txdd4HDGNI5CJg3VxlKxNXONC36.png', '2026-12-26 19:41:25', '2026-12-26 19:41:25');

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
(1, 'Admin', 'admin@example.com', NULL, '2026-12-27 01:56:00', '$2y$12$MqW46cejETJYe0XP1MuyXeAvEsJI5EzLpMXdcSzfsKQMZ7cJvj37S', NULL, '2026-12-27 01:56:00', '2026-12-27 01:56:00', 'admin'),
(2, 'Super Admin', 'superadmin@example.com', NULL, '2026-12-27 01:56:00', '$2y$12$2DuCTfJ5S9DUNrAS6T3/2O7b8squKEsqYas1H9Nl7inPus.F6JmM.', NULL, '2026-12-27 01:56:00', '2026-12-27 01:56:00', 'superadmin');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `action_cards`
--
ALTER TABLE `action_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `character_cards`
--
ALTER TABLE `character_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `guides`
--
ALTER TABLE `guides`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `item_cards`
--
ALTER TABLE `item_cards`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mission_cards`
--
ALTER TABLE `mission_cards`
  ADD PRIMARY KEY (`id`);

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
-- AUTO_INCREMENT for table `action_cards`
--
ALTER TABLE `action_cards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `character_cards`
--
ALTER TABLE `character_cards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `guides`
--
ALTER TABLE `guides`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `item_cards`
--
ALTER TABLE `item_cards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `mission_cards`
--
ALTER TABLE `mission_cards`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
