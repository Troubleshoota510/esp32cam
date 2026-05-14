-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 14, 2026 at 02:05 PM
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
-- Database: `iot_distance_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `camera_events`
--

CREATE TABLE `camera_events` (
  `id` int(11) NOT NULL,
  `distance_cm` decimal(10,2) NOT NULL,
  `action_taken` varchar(60) NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `camera_events`
--

INSERT INTO `camera_events` (`id`, `distance_cm`, `action_taken`, `image_path`, `created_at`) VALUES
(1, 0.02, 'photo_taken', 'uploads/captures/capture_20260514_104358_640ecdc5.jpg', '2026-05-14 08:43:58'),
(2, 27.05, 'photo_taken', 'uploads/captures/capture_20260514_105626_701b4e01.jpg', '2026-05-14 08:56:26'),
(3, 4.70, 'photo_taken', 'uploads/captures/capture_20260514_105652_6ab7b32a.jpg', '2026-05-14 08:56:52'),
(4, 13.82, 'photo_taken', 'uploads/captures/capture_20260514_105720_837ca6c6.jpg', '2026-05-14 08:57:20'),
(5, 3.07, 'photo_taken', 'uploads/captures/capture_20260514_105721_a6ad9dab.jpg', '2026-05-14 08:57:21'),
(6, 5.97, 'photo_taken', 'uploads/captures/capture_20260514_105731_ba6092d7.jpg', '2026-05-14 08:57:31'),
(7, 9.98, 'photo_taken', 'uploads/captures/capture_20260514_105745_6408f92d.jpg', '2026-05-14 08:57:45'),
(8, 3.70, 'photo_taken', 'uploads/captures/capture_20260514_105753_37634c0a.jpg', '2026-05-14 08:57:53'),
(9, 11.75, 'photo_taken', 'uploads/captures/capture_20260514_105807_6d2c36c8.jpg', '2026-05-14 08:58:07'),
(10, 22.96, 'photo_taken', 'uploads/captures/capture_20260514_105818_875ac15b.jpg', '2026-05-14 08:58:18'),
(11, 10.68, 'photo_taken', 'uploads/captures/capture_20260514_105831_2b7f7723.jpg', '2026-05-14 08:58:31'),
(12, 12.42, 'photo_taken', 'uploads/captures/capture_20260514_105914_68a529f2.jpg', '2026-05-14 08:59:14'),
(13, 7.29, 'photo_taken', 'uploads/captures/capture_20260514_105933_2a1f3a7e.jpg', '2026-05-14 08:59:33'),
(14, 6.31, 'photo_taken', 'uploads/captures/capture_20260514_110000_a5c52b6e.jpg', '2026-05-14 09:00:00'),
(15, 5.66, 'photo_taken', 'uploads/captures/capture_20260514_110241_c2886e5b.jpg', '2026-05-14 09:02:41'),
(16, 3.05, 'photo_taken', 'uploads/captures/capture_20260514_110254_00edd8d5.jpg', '2026-05-14 09:02:54'),
(17, 8.25, 'photo_taken', 'uploads/captures/capture_20260514_110321_d25c0134.jpg', '2026-05-14 09:03:21'),
(18, 3.05, 'photo_taken', 'uploads/captures/capture_20260514_110323_bffcd66f.jpg', '2026-05-14 09:03:23'),
(19, 12.97, 'photo_taken', 'uploads/captures/capture_20260514_110431_43c55fab.jpg', '2026-05-14 09:04:31'),
(20, 0.17, 'photo_taken', 'uploads/captures/capture_20260514_110627_612a2da2.jpg', '2026-05-14 09:06:27'),
(21, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_110633_2583735b.jpg', '2026-05-14 09:06:33'),
(22, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_110643_79deba35.jpg', '2026-05-14 09:06:43'),
(23, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_110703_509a0448.jpg', '2026-05-14 09:07:03'),
(24, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_110820_7fdf88a9.jpg', '2026-05-14 09:08:20'),
(25, 0.12, 'photo_taken', 'uploads/captures/capture_20260514_110829_a61be9cb.jpg', '2026-05-14 09:08:29'),
(26, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_110840_f1eb96fe.jpg', '2026-05-14 09:08:40'),
(27, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_110912_dbc77304.jpg', '2026-05-14 09:09:12'),
(28, 0.12, 'photo_taken', 'uploads/captures/capture_20260514_111109_9267c506.jpg', '2026-05-14 09:11:09'),
(29, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111119_71e4ff59.jpg', '2026-05-14 09:11:19'),
(30, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_111130_35d8545b.jpg', '2026-05-14 09:11:30'),
(31, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111137_76664f8e.jpg', '2026-05-14 09:11:37'),
(32, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111148_8ce4a7d4.jpg', '2026-05-14 09:11:48'),
(33, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_111202_fedb26f6.jpg', '2026-05-14 09:12:02'),
(34, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111214_c53b32ad.jpg', '2026-05-14 09:12:14'),
(35, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111330_8623a7a2.jpg', '2026-05-14 09:13:30'),
(36, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111343_7b5452dc.jpg', '2026-05-14 09:13:43'),
(37, 0.10, 'photo_taken', 'uploads/captures/capture_20260514_111351_682f36b7.jpg', '2026-05-14 09:13:51'),
(38, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_111416_198d66a9.jpg', '2026-05-14 09:14:16'),
(39, 0.10, 'photo_taken', 'uploads/captures/capture_20260514_111419_eee1c9bf.jpg', '2026-05-14 09:14:19'),
(40, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_111444_427ef1ed.jpg', '2026-05-14 09:14:44'),
(41, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_111458_d1dbff25.jpg', '2026-05-14 09:14:58'),
(42, 0.03, 'photo_taken', 'uploads/captures/capture_20260514_111832_942b26ce.jpg', '2026-05-14 09:18:32'),
(43, 0.05, 'photo_taken', 'uploads/captures/capture_20260514_111836_1b7519ed.jpg', '2026-05-14 09:18:36'),
(44, 0.19, 'photo_taken', 'uploads/captures/capture_20260514_112152_fba79a80.jpg', '2026-05-14 09:21:52'),
(45, 0.09, 'photo_taken', 'uploads/captures/capture_20260514_112258_133a385a.jpg', '2026-05-14 09:22:58'),
(46, 0.02, 'photo_taken', 'uploads/captures/capture_20260514_112305_9928365a.jpg', '2026-05-14 09:23:05'),
(47, 0.02, 'photo_taken', 'uploads/captures/capture_20260514_114033_ca8f1657.jpg', '2026-05-14 09:40:33'),
(48, 0.02, 'photo_taken', 'uploads/captures/capture_20260514_114045_e3c407cc.jpg', '2026-05-14 09:40:45');

-- --------------------------------------------------------

--
-- Table structure for table `distances`
--

CREATE TABLE `distances` (
  `id` int(11) NOT NULL,
  `distance_cm` decimal(10,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `distances`
--

INSERT INTO `distances` (`id`, `distance_cm`, `created_at`) VALUES
(1, 2.00, '2026-05-11 12:35:29');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `camera_events`
--
ALTER TABLE `camera_events`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `distances`
--
ALTER TABLE `distances`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `camera_events`
--
ALTER TABLE `camera_events`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `distances`
--
ALTER TABLE `distances`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
