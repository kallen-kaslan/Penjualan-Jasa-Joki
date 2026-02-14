-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 27, 2026 at 06:39 AM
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
(2, 2, 'Pembayaran Anda telah divalidasi. Penjoki akan segera memproses', 'success', 0, '2026-01-26 09:42:25'),
(3, 2, 'Status pesanan #1 (Mobile Legends) diubah menjadi: PROSES', 'info', 0, '2026-01-26 14:21:53'),
(4, 2, 'Status pesanan #1 (Mobile Legends) diubah menjadi: PROSES', 'info', 0, '2026-01-26 14:21:56'),
(5, 1, 'Pesanan baru #3 dari user untuk game Mobile Legends:bang bang', 'info', 1, '2026-01-26 14:58:30'),
(6, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #3', 'info', 1, '2026-01-26 15:05:18'),
(7, 2, 'Pembayaran pesanan #3 untuk Mobile Legends:bang bang telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 0, '2026-01-26 15:12:59'),
(8, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: PROSES', 'info', 0, '2026-01-26 15:14:53'),
(9, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: PROSES', 'info', 0, '2026-01-26 15:16:59'),
(10, 2, 'Status pesanan #3 (Mobile Legends:bang bang) diubah menjadi: SELESAI', 'info', 0, '2026-01-26 15:18:26'),
(11, 1, 'Pesanan baru #4 dari user untuk game Honkai star rail', 'info', 1, '2026-01-26 15:21:03'),
(12, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #4', 'info', 1, '2026-01-26 15:22:05'),
(13, 2, 'Pembayaran pesanan #4 untuk Honkai star rail telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 0, '2026-01-26 15:22:53'),
(14, 2, 'Status pesanan #4 (Honkai star rail) diubah menjadi: PROSES', 'info', 0, '2026-01-26 15:23:08'),
(15, 2, 'Pesanan #4 (Honkai star rail) telah selesai! Silakan download hasilnya.', 'success', 0, '2026-01-26 15:23:33'),
(16, 1, 'user memberikan rating 5/5 untuk pesanan #3', 'info', 1, '2026-01-26 15:29:34'),
(17, 1, 'Pesanan baru #5 dari user untuk game Roblox', 'info', 1, '2026-01-27 01:02:37'),
(18, 1, 'User user telah mengupload bukti pembayaran untuk pesanan #5', 'info', 1, '2026-01-27 01:03:10'),
(19, 2, 'Pembayaran pesanan #5 untuk Roblox telah divalidasi. Penjoki akan segera memproses pesanan Anda.', 'success', 0, '2026-01-27 01:04:37'),
(20, 2, 'Status pesanan #5 (Roblox) diubah menjadi: PROSES', 'info', 0, '2026-01-27 01:05:16'),
(21, 2, 'Pesanan #5 (Roblox) telah selesai! Silakan download hasilnya.', 'success', 0, '2026-01-27 01:06:44'),
(22, 1, 'user memberikan rating 5/5 untuk pesanan #5', 'info', 1, '2026-01-27 01:09:21');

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
(5, 2, 5, 'Roblox', 'Sampe puncak', 'willy@gmail.com', '100000.00', 'DEAL', 'SELESAI', '69780ece77065_1769475790.jpeg', '69780fa4ea776_1769476004.jpeg', 5, 'Keren mas ojan', '2026-01-27 01:02:37', '2026-01-27 01:09:21');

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
(2, NULL, 'EliteBooster', 'Valorant, CS:GO, PUBG', '4.90', '@elitebooster', '6977794e485df_1769437518.jpg', 'Rank boost Immortal &amp;amp;amp;amp; Global Elite, fast &amp;amp;amp;amp; secure', '75000.00', 1),
(3, NULL, 'MLBBKing', 'Mobile Legends', '4.75', '@mlbbking', NULL, 'Spesialis push rank Mythic & Mythical Glory', '45000.00', 1),
(4, NULL, 'GenshinPro', 'Genshin Impact', '4.85', '@genshinpro', NULL, 'Abyss clear, character build, domain farm', '60000.00', 0),
(5, NULL, 'rizqi noor', 'Free Fire, ML, Roblox', '5.00', '@zann', '69777e42779ca_1769438786.png', 'tob global losari', '50000.00', 1);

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
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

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
