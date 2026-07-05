-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Feb 25, 2026 at 09:56 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `sistem_penjoki`
--

-- --------------------------------------------------------

--
-- Table structure for table `notifikasi`
--

CREATE TABLE `notifikasi` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `pesan` text NOT NULL,
  `jenis` enum('info','success','warning','danger') NOT NULL DEFAULT 'info',
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `notifikasi`
--

INSERT INTO `notifikasi` (`id`, `user_id`, `pesan`, `jenis`, `is_read`, `created_at`) VALUES
(1, 1, 'Pesanan baru dari johndoe untuk Mobile Legends', 'info', 1, '2026-01-26 09:42:25'),
(5, 1, 'Pesanan baru #3 dari user untuk game Mobile Legends:bang bang', 'info', 1, '2026-01-26 14:58:30'),
(6, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #3', 'info', 1, '2026-01-26 15:05:18'),
(8, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: PROSES', 'info', 1, '2026-01-26 15:14:53'),
(9, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: PROSES', 'info', 1, '2026-01-26 15:16:59'),
(10, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: SELESAI', 'info', 1, '2026-01-26 15:18:26'),
(11, 1, 'Pesanan baru #4 dari user untuk game Honkai star rail', 'info', 1, '2026-01-26 15:21:03'),
(12, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #4', 'info', 1, '2026-01-26 15:22:05'),
(13, 2, 'Pembayaran pesanan #4 untuk Honkai star rail telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 1, '2026-01-26 15:22:53'),
(14, 2, 'Status pesanan #4 (Honkai star rail) diubah menjadi: PROSES', 'info', 1, '2026-01-26 15:23:08'),
(15, 2, 'Pesanan #4 (Honkai star rail) telah selesai! Silakan download hasilnya.', 'success', 1, '2026-01-26 15:23:33'),
(16, 1, 'user memberikan rating 5/5 untuk pesanan #3', 'info', 1, '2026-01-26 15:29:34'),
(17, 1, 'Pesanan baru #5 dari user untuk game Roblox', 'info', 1, '2026-01-27 01:02:37'),
(18, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #5', 'info', 1, '2026-01-27 01:03:10'),
(19, 2, 'Pembayaran pesanan #5 untuk Roblox telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 1, '2026-01-27 01:04:37'),
(22, 1, 'user memberikan rating 5/5 untuk pesanan #5', 'info', 1, '2026-01-27 01:09:21'),
(23, 1, 'Pesanan baru #6 dari user5 untuk game Valo', 'info', 1, '2026-01-27 06:40:06'),
(24, 1, 'User user5 telah mengupload bukti pembayaran untuk pesanan #6', 'info', 1, '2026-01-27 06:40:41'),
(25, 4, 'Pembayaran pesanan #6 untuk Valo telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 0, '2026-01-27 06:42:50'),
(26, 4, 'Status pesanan #6 (Valo) diubah menjadi: PROSES', 'info', 0, '2026-01-27 06:43:27'),
(27, 4, 'Pesanan #6 (Valo) telah selesai! Silakan download hasilnya.', 'success', 0, '2026-01-27 06:43:42'),
(28, 1, 'user5 memberikan rating 5/5 untuk pesanan #6', 'info', 1, '2026-01-27 06:45:11'),
(29, 1, 'Pesanan baru #7 dari user5 untuk game Roblox', 'info', 1, '2026-01-27 07:22:00'),
(30, 1, 'User user5 telah mengupload bukti pembayaran untuk pesanan #7', 'info', 1, '2026-01-27 07:22:30'),
(31, 4, 'Pembayaran pesanan #7 untuk Roblox telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 0, '2026-01-27 07:23:17'),
(32, 4, 'Pesanan #7 (Roblox) telah selesai! Silakan download hasilnya.', 'success', 0, '2026-01-27 07:23:49'),
(33, 1, 'user5 memberikan rating 1/5 untuk pesanan #7', 'info', 1, '2026-01-27 07:24:32'),
(36, 2, 'Pembayaran pesanan #8 ditolak. Alasan: estimasi pengerjaan tidak masuk akal. Silakan upload ulang bukti pembayaran yang valid.', 'danger', 1, '2026-01-27 07:59:48'),
(37, 1, 'Pesanan baru #9 dari user untuk game Valorant', 'info', 1, '2026-01-27 17:10:40'),
(38, 1, 'Pesanan baru #10 dari user untuk game Valorant. Silakan hubungi customer untuk diskusi harga via WhatsApp.', 'info', 1, '2026-01-27 17:16:07'),
(39, 2, '📋 PENAWARAN PESANAN #10\n\nGame: Valorant\nPenjoki: MLBBKing\nHarga: Rp 900.000\nEstimasi: 2 hari kerja\n\nCatatan: Bayar dp dulu aja gapapa\n\nKlik \'Lihat Detail\' untuk melanjutkan pembayaran.|10', 'success', 1, '2026-01-27 17:20:27'),
(40, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #10', 'info', 1, '2026-01-27 17:20:59'),
(41, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #10', 'info', 1, '2026-01-27 17:21:21'),
(42, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #10', 'info', 1, '2026-01-27 17:21:42'),
(43, 2, 'Pembayaran pesanan #10 untuk Valorant telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 1, '2026-01-27 17:22:16'),
(44, 2, 'Status pesanan #10 (Valorant) diubah menjadi: PROSES', 'info', 1, '2026-01-27 17:22:24'),
(45, 1, 'Pesanan baru #11 dari user untuk game PUBG. Silakan hubungi customer untuk diskusi harga via WhatsApp.', 'info', 1, '2026-01-28 06:39:50'),
(46, 2, '📋 PENAWARAN PESANAN #11\n\nGame: PUBG\nPenjoki: MLBBKing\nHarga: Rp 500.000\nEstimasi: 5 hari kerja\n\nCatatan: bayar full diawal\n\nKlik \'Lihat Detail\' untuk melanjutkan pembayaran.|11', 'success', 1, '2026-01-28 06:41:14'),
(47, 1, 'Pesanan baru #12 dari user untuk game PUBG. Silakan hubungi customer untuk diskusi harga via WhatsApp.', 'info', 1, '2026-01-28 07:20:31'),
(48, 2, '📋 PENAWARAN PESANAN #12\n\nGame: PUBG\nPenjoki: EliteBooster\nHarga: Rp 500.000\nEstimasi: 3 hari kerja\n\nCatatan: 50%dp\n\nKlik \'Lihat Detail\' untuk melanjutkan pembayaran.|12', 'success', 1, '2026-01-28 07:22:17'),
(49, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #12', 'info', 1, '2026-01-28 07:22:50'),
(50, 2, 'Pembayaran pesanan #12 untuk PUBG telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 1, '2026-01-28 07:23:46'),
(51, 2, 'Status pesanan #12 (PUBG) diubah menjadi: PROSES', 'info', 1, '2026-01-28 07:24:14'),
(52, 2, 'Pesanan #12 (PUBG) telah selesai! Silakan download hasilnya.', 'success', 1, '2026-01-28 07:25:21'),
(53, 1, 'user memberikan rating 4/5 untuk pesanan #12', 'info', 1, '2026-01-28 07:27:46'),
(54, 1, 'Pesanan baru #13 dari user untuk game PUBG. Silakan hubungi customer untuk diskusi harga via WhatsApp.', 'info', 1, '2026-02-14 06:43:19'),
(55, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #11', 'info', 1, '2026-02-14 06:45:07');

-- --------------------------------------------------------

--
-- Table structure for table `pemesanan`
--

CREATE TABLE `pemesanan` (
  `id` int NOT NULL,
  `user_id` int NOT NULL,
  `penjoki_id` int NOT NULL,
  `game` varchar(100) NOT NULL,
  `detail_tugas` text NOT NULL,
  `kontak` varchar(100) NOT NULL,
  `nominal` decimal(10,2) NOT NULL,
  `status_pembayaran` enum('MENUNGGU','DEAL','BATAL') NOT NULL DEFAULT 'MENUNGGU',
  `status_pengerjaan` enum('MENUNGGU','PROSES','SELESAI','BATAL') NOT NULL DEFAULT 'MENUNGGU',
  `bukti_bayar` varchar(255) DEFAULT NULL,
  `bukti_hasil` varchar(255) DEFAULT NULL,
  `rating` tinyint(1) DEFAULT NULL,
  `review` text,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `pemesanan`
--

INSERT INTO `pemesanan` (`id`, `user_id`, `penjoki_id`, `game`, `detail_tugas`, `kontak`, `nominal`, `status_pembayaran`, `status_pengerjaan`, `bukti_bayar`, `bukti_hasil`, `rating`, `review`, `created_at`, `updated_at`) VALUES
(3, 2, 5, 'Mobile Legends:bang bang', 'push rank solo pakai estes jungler, harus bisa savage 5x', '088812213', '1200000.00', 'DEAL', 'SELESAI', '697782ae4ed18_1769439918.png', NULL, 5, 'gg banget mas ojan, solo lord pake estes dan dapat savage', '2026-01-26 14:58:30', '2026-01-26 15:29:34'),
(4, 2, 2, 'Honkai star rail', 'griding material, sterllar jade 100000, fokus story', '08133313322', '3600000.00', 'DEAL', 'SELESAI', '6977869d5c840_1769440925.jpg', '697786f5a2c72_1769441013.png', NULL, NULL, '2026-01-26 15:21:03', '2026-01-26 15:23:33'),
(5, 2, 5, 'Roblox', 'Sampe puncak', 'willy@gmail.com', '100000.00', 'DEAL', 'SELESAI', '69780ece77065_1769475790.jpeg', '69780fa4ea776_1769476004.jpeg', 5, 'Keren mas ojan', '2026-01-27 01:02:37', '2026-01-27 01:09:21'),
(7, 4, 5, 'Roblox', 'Grind game', '081231234', '250000.00', 'DEAL', 'SELESAI', '697867b6b17fb_1769498550.png', '6978680509eee_1769498629.jpeg', 1, 'aduuhh adminn', '2026-01-27 07:22:00', '2026-01-27 07:24:32'),
(10, 2, 3, 'Valorant', 'Naikin ranked', '087736281', '900000.00', 'DEAL', 'PROSES', '6978f426bddcc_1769534502.png', NULL, NULL, NULL, '2026-01-27 17:16:07', '2026-01-27 17:22:24'),
(11, 2, 3, 'PUBG', 'main custom', '08837464984', '500000.00', 'MENUNGGU', 'MENUNGGU', '699019f3d1cda_1771051507.jpg', NULL, NULL, NULL, '2026-01-28 06:39:50', '2026-02-14 06:45:07'),
(12, 2, 2, 'PUBG', 'naikan akun level', '081234567891', '500000.00', 'DEAL', 'SELESAI', '6979b94a09d40_1769584970.png', '6979b9e1190d3_1769585121.jpg', 4, 'sudah bagus', '2026-01-28 07:20:31', '2026-01-28 07:27:46'),
(13, 2, 2, 'PUBG', 'Naikin Rank dan top 1', '0896514324', '0.00', 'MENUNGGU', 'MENUNGGU', NULL, NULL, NULL, NULL, '2026-02-14 06:43:19', '2026-02-14 06:43:19');

--
-- Triggers `pemesanan`
--
DELIMITER $$
CREATE TRIGGER `update_rating_penjoki` AFTER UPDATE ON `pemesanan` FOR EACH ROW BEGIN
  IF NEW.rating IS NOT NULL AND OLD.rating IS NULL THEN
    UPDATE `penjoki` 
    SET `rating_avg` = (
      SELECT AVG(rating) 
      FROM `pemesanan` 
      WHERE `penjoki_id` = NEW.penjoki_id AND `rating` IS NOT NULL
    )
    WHERE `id` = NEW.penjoki_id;
  END IF;
END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Table structure for table `penjoki`
--

CREATE TABLE `penjoki` (
  `id` int NOT NULL,
  `user_id` int DEFAULT NULL,
  `nama` varchar(100) NOT NULL,
  `spesialisasi_game` varchar(255) NOT NULL,
  `rating_avg` decimal(3,2) DEFAULT '0.00',
  `sosmed` varchar(255) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `deskripsi` text,
  `harga_per_jam` decimal(10,2) NOT NULL,
  `status_aktif` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `penjoki`
--

INSERT INTO `penjoki` (`id`, `user_id`, `nama`, `spesialisasi_game`, `rating_avg`, `sosmed`, `foto`, `deskripsi`, `harga_per_jam`, `status_aktif`) VALUES
(2, NULL, 'EliteBooster', 'Valorant, CS:GO, PUBG', '4.00', '@elitebooster', '6977794e485df_1769437518.jpg', 'Rank boost Immortal &amp;amp;amp;amp; Global Elite, fast &amp;amp;amp;amp; secure', '75000.00', 1),
(3, NULL, 'MLBBKing', 'Mobile Legends', '4.75', '@mlbbking', '6979b68a53d0a_1769584266.png', 'Spesialis push rank Mythic &amp; Mythical Glory', '45000.00', 1),
(4, NULL, 'GenshinPro', 'Genshin Impact', '4.85', '@genshinpro', NULL, 'Abyss clear, character build, domain farm', '60000.00', 0),
(5, NULL, 'rizqi noor', 'Free Fire, ML, Roblox', '3.67', '@zann', '69777e42779ca_1769438786.png', 'tob global losari', '50000.00', 1);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `no_wa` varchar(20) DEFAULT NULL,
  `role` enum('admin','user') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `no_wa`, `role`, `is_active`, `created_at`) VALUES
(1, 'admin', '$2a$12$jZIeX0Nec0XZ0j7pMH4/t..yqHnLytQsgwcwXjCEJgQ85WGLQfk2C', 'admin@penjoki.com', '081234567890', 'admin', 1, '2026-01-26 09:42:25'),
(2, 'user', '$2a$12$EOhUuft1eU288njz5Xu8hunu8mLGgfNHkn/DPtXef.E3m6kWRnZkm', 'johndoe@gmail.com', '081234567891', 'user', 1, '2026-01-26 09:42:25'),
(4, 'user5', '$2y$10$zPIzcjq9E.GSxUqAJ/7kyO2wZkPAQLXDn7JryzHwvTssDZDMPQ8HK', 'user5@gmail.com', '081231234', 'user', 1, '2026-01-27 06:37:52');

-- --------------------------------------------------------

--
-- Stand-in structure for view `v_dashboard_stats`
-- (See below for the actual view)
--
CREATE TABLE `v_dashboard_stats` (
`pesanan_menunggu` bigint
,`pesanan_proses` bigint
,`pesanan_selesai` bigint
,`total_penjoki` bigint
,`total_revenue` decimal(32,2)
,`total_users` bigint
);

-- --------------------------------------------------------

--
-- Structure for view `v_dashboard_stats`
--
DROP TABLE IF EXISTS `v_dashboard_stats`;

CREATE ALGORITHM=UNDEFINED DEFINER=`root`@`localhost` SQL SECURITY DEFINER VIEW `v_dashboard_stats`  AS SELECT (select count(0) from `users` where (`users`.`role` = 'user')) AS `total_users`, (select count(0) from `penjoki` where (`penjoki`.`status_aktif` = 1)) AS `total_penjoki`, (select count(0) from `pemesanan` where (`pemesanan`.`status_pembayaran` = 'MENUNGGU')) AS `pesanan_menunggu`, (select count(0) from `pemesanan` where (`pemesanan`.`status_pengerjaan` = 'PROSES')) AS `pesanan_proses`, (select count(0) from `pemesanan` where (`pemesanan`.`status_pengerjaan` = 'SELESAI')) AS `pesanan_selesai`, (select coalesce(sum(`pemesanan`.`nominal`),0) from `pemesanan` where (`pemesanan`.`status_pembayaran` = 'DEAL')) AS `total_revenue``total_revenue`  ;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user_notif` (`user_id`,`is_read`);

--
-- Indexes for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_user` (`user_id`),
  ADD KEY `idx_penjoki` (`penjoki_id`),
  ADD KEY `idx_status_bayar` (`status_pembayaran`),
  ADD KEY `idx_status_kerja` (`status_pengerjaan`);

--
-- Indexes for table `penjoki`
--
ALTER TABLE `penjoki`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_status` (`status_aktif`),
  ADD KEY `idx_rating` (`rating_avg`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_username` (`username`),
  ADD KEY `idx_role` (`role`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `notifikasi`
--
ALTER TABLE `notifikasi`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- AUTO_INCREMENT for table `pemesanan`
--
ALTER TABLE `pemesanan`
  MODIFY `id` int NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `penjoki`
--
ALTER TABLE `penjoki`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `notifikasi`
--
ALTER TABLE `notifikasi`
  ADD CONSTRAINT `notifikasi_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `pemesanan`
--
ALTER TABLE `pemesanan`
  ADD CONSTRAINT `pemesanan_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `pemesanan_ibfk_2` FOREIGN KEY (`penjoki_id`) REFERENCES `penjoki` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `penjoki`
--
ALTER TABLE `penjoki`
  ADD CONSTRAINT `penjoki_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
