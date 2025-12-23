-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 23, 2025 at 05:03 PM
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
-- Database: `tugasakhir`
--

-- --------------------------------------------------------

--
-- Table structure for table `auth_groups_users`
--

CREATE TABLE `auth_groups_users` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `group` varchar(255) NOT NULL,
  `created_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_groups_users`
--

INSERT INTO `auth_groups_users` (`id`, `user_id`, `group`, `created_at`) VALUES
(4, 4, 'hrd', '2025-11-15 16:52:28'),
(5, 4, 'employee', '2025-11-15 16:52:28'),
(6, 11, 'employee', '2025-11-15 17:00:09'),
(15, 21, 'employee', '2025-12-12 03:14:32'),
(18, 24, 'employee', '2025-12-22 14:45:04'),
(19, 25, 'employee', '2025-12-22 15:31:14'),
(21, 27, 'employee', '2025-12-23 05:49:58'),
(22, 28, 'employee', '2025-12-23 14:50:47'),
(23, 29, 'hrd', '2025-12-23 15:09:21'),
(24, 29, 'employee', '2025-12-23 15:09:21');

-- --------------------------------------------------------

--
-- Table structure for table `auth_identities`
--

CREATE TABLE `auth_identities` (
  `id` int(11) UNSIGNED NOT NULL,
  `user_id` int(11) UNSIGNED NOT NULL,
  `type` varchar(255) NOT NULL,
  `secret` varchar(255) NOT NULL,
  `secret2` varchar(255) DEFAULT NULL,
  `force_reset` tinyint(1) NOT NULL DEFAULT 0,
  `last_used_at` datetime DEFAULT NULL,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_identities`
--

INSERT INTO `auth_identities` (`id`, `user_id`, `type`, `secret`, `secret2`, `force_reset`, `last_used_at`, `created_at`, `updated_at`) VALUES
(4, 4, 'email_password', 'whitney@gmail.com', '$2y$12$GQo3b2z3syL2GY13loJwiejQZhrpY0HUjF/yZDhsKxsM0DG/D5ivu', 0, '2025-12-23 15:05:26', '2025-11-15 16:52:28', '2025-12-23 15:05:26'),
(5, 11, 'email_password', 'jay@gmail.com', '$2y$12$aMvfueeKU5.ZRmCROZZHEOwiKj4c4SH.uhaGMbCOKxcQQZS07MPvu', 0, '2025-12-12 03:28:06', '2025-11-15 17:00:09', '2025-12-12 03:28:06'),
(15, 21, 'email_password', 'crystal@gmail.com', '$2y$12$q/En2Ng8.MAvjdHLNY/76eaERWRqEm1Dvu0hjWFdP5bjSreqOMoLG', 1, NULL, '2025-12-12 03:14:32', '2025-12-12 03:14:32'),
(18, 24, 'email_password', 'whitney1@gmail.com', '$2y$12$YU9aACPT95AkFdEfW.aYge8AADVx5bpEbfpfFACKkMkpeEqTpqG3m', 1, '2025-12-22 15:34:00', '2025-12-22 14:45:04', '2025-12-22 17:02:09'),
(19, 25, 'email_password', 'andi.pratama@gmail.com', '$2y$12$LMqVcxDbOZvh69wZAn37EuryLF9CQ9WkaTV0x.luAbYZJ3RdPEwfO', 1, NULL, '2025-12-22 15:31:14', '2025-12-22 15:31:14'),
(21, 27, 'email_password', 'sultan@gmail.com', '$2y$12$LQaNeBwBdXfzg65LxvJe3.EWwbyVj9J5RBE5G5qHpk1AfsE5TdYUO', 0, '2025-12-23 15:04:21', '2025-12-23 05:49:58', '2025-12-23 15:04:34'),
(22, 28, 'email_password', 'Nathasa@gmail.com', '$2y$12$fQYfQA76N0bZHWVfiJmFnOV7Zy5GZ/ZKDpIYgyYSfPpqaoYP94Zba', 1, NULL, '2025-12-23 14:50:47', '2025-12-23 14:50:47'),
(23, 29, 'email_password', 'valenyuki@gmail.com', '$2y$12$7y8J1lIZttVBDr6Fh.mx5uqHVcuaoFSykG2hqgV12AEX3aTOgDhm2', 0, '2025-12-23 15:09:50', '2025-12-23 15:09:21', '2025-12-23 15:10:06');

-- --------------------------------------------------------

--
-- Table structure for table `auth_logins`
--

CREATE TABLE `auth_logins` (
  `id` int(11) UNSIGNED NOT NULL,
  `ip_address` varchar(255) NOT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `id_type` varchar(255) NOT NULL,
  `identifier` varchar(255) NOT NULL,
  `user_id` int(11) UNSIGNED DEFAULT NULL,
  `date` datetime NOT NULL,
  `success` tinyint(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `auth_logins`
--

INSERT INTO `auth_logins` (`id`, `ip_address`, `user_agent`, `id_type`, `identifier`, `user_id`, `date`, `success`) VALUES
(1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-26 17:32:59', 1),
(2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'admin@example.com', 1, '2025-10-27 04:16:49', 1),
(3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'admin@example.com', 1, '2025-10-27 15:05:07', 1),
(4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-28 09:10:42', 1),
(5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-28 11:00:13', 1),
(6, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-28 11:16:35', 1),
(7, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-28 14:47:03', 1),
(8, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-10-28 14:57:06', 1),
(9, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-28 15:02:56', 1),
(10, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-28 16:46:28', 1),
(11, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-29 05:03:52', 1),
(12, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-29 07:06:31', 1),
(13, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-29 07:11:13', 1),
(14, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-29 07:34:45', 1),
(15, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-29 09:28:28', 1),
(16, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-29 09:32:12', 1),
(17, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-29 13:52:53', 1),
(18, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-10-29 13:54:41', 1),
(19, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-29 16:18:10', 1),
(20, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-31 03:30:02', 1),
(21, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-10-31 06:30:34', 1),
(22, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-02 06:19:42', 1),
(23, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-02 07:06:48', 1),
(24, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-02 07:07:36', 1),
(25, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-02 14:20:14', 1),
(26, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-02 14:22:13', 1),
(27, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-04 08:55:51', 1),
(28, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-04 08:56:18', 1),
(29, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-04 17:55:15', 1),
(30, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-05 16:57:33', 1),
(31, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-08 10:47:20', 1),
(32, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-08 12:41:38', 1),
(33, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-08 12:49:07', 1),
(34, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-08 15:11:20', 0),
(35, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-08 15:11:27', 1),
(36, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-08 15:12:17', 1),
(37, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-08 15:16:36', 1),
(38, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', 5, '2025-11-08 16:31:00', 1),
(39, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-08 16:34:58', 1),
(40, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-09 16:16:50', 1),
(41, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-09 20:07:29', 0),
(42, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-09 20:07:44', 0),
(43, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-09 20:07:53', 1),
(44, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-09 20:08:25', 0),
(45, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-09 20:11:25', 1),
(46, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-09 20:53:44', 1),
(47, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'employee@example.com', 4, '2025-11-10 12:49:06', 1),
(48, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-10 12:50:36', 0),
(49, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'email_password', 'nathasya@gmail.com', NULL, '2025-11-10 12:51:09', 0),
(50, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-10 12:54:36', 1),
(51, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36 Edg/142.0.0.0', 'email_password', 'valencia@gmail.com', NULL, '2025-11-10 12:55:20', 1),
(52, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-11 04:46:16', 1),
(53, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-11 05:07:21', 1),
(54, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@gmail.com', NULL, '2025-11-11 16:36:27', 0),
(55, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-11 16:36:38', 1),
(56, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'nathania@gmail.com', 5, '2025-11-12 09:31:48', 1),
(57, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-12 09:32:39', 1),
(58, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-12 09:44:56', 1),
(59, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'bhoki@gmail.com', 8, '2025-11-12 09:47:32', 1),
(60, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-12 09:51:13', 1),
(61, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'bhoki@gmail.com', 8, '2025-11-12 09:54:25', 1),
(62, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-12 10:50:52', 1),
(63, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-12 11:30:05', 1),
(64, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-12 11:30:32', 1),
(65, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-12 13:53:05', 1),
(66, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jeno@gmail.com', 10, '2025-11-12 15:06:40', 1),
(67, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jaehyun@gmail.com', 9, '2025-11-12 15:10:13', 1),
(68, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jeno@gmail.com', 10, '2025-11-12 15:15:10', 1),
(69, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'iqbal@gmail.com', 11, '2025-11-12 15:31:17', 1),
(70, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-12 16:06:06', 1),
(71, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-13 02:38:26', 0),
(72, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 02:38:34', 1),
(73, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 03:02:14', 1),
(74, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 07:50:42', 1),
(75, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney26@gmail.com', NULL, '2025-11-13 09:44:26', 0),
(76, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 10:13:17', 1),
(77, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'iqbal@gmail.com', 11, '2025-11-13 10:39:13', 1),
(78, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'iqbal@gmail.com', 11, '2025-11-13 10:43:55', 1),
(79, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'iqbal@gmail.com', NULL, '2025-11-13 10:52:13', 0),
(80, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'iqbal@gmail.com', 11, '2025-11-13 10:52:18', 1),
(81, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 10:53:06', 1),
(82, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney27@gmail.com', 13, '2025-11-13 10:53:38', 1),
(83, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 10:54:03', 1),
(84, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'asa@gmail.com', 14, '2025-11-13 10:55:22', 1),
(85, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 10:55:55', 1),
(86, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'asa@gmail.com', 14, '2025-11-13 10:56:24', 1),
(87, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 10:56:35', 1),
(88, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitneylol@gmail.com', 15, '2025-11-13 10:57:52', 1),
(89, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'putri@gmail.com', 7, '2025-11-13 13:20:39', 1),
(90, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 13:53:35', 1),
(91, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-13 14:15:36', 1),
(92, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-14 03:12:48', 1),
(93, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-15 10:03:58', 1),
(94, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', 2, '2025-11-15 14:45:55', 1),
(95, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-15 15:54:22', 1),
(96, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-15 16:01:23', 0),
(97, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-15 16:01:33', 0),
(98, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-15 16:01:49', 0),
(99, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'tenwhitney@gmail.com', NULL, '2025-11-15 16:02:01', 0),
(100, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-15 16:02:11', 1),
(101, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'NathasyaKF@gmail.com', NULL, '2025-11-15 16:02:29', 0),
(102, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', 2, '2025-11-15 16:04:11', 1),
(103, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'hrd@example.com', NULL, '2025-11-15 16:05:12', 0),
(104, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', NULL, '2025-11-15 16:05:27', 0),
(105, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jeno@gmail.com', 2, '2025-11-15 16:28:08', 1),
(106, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 10, '2025-11-15 16:52:44', 1),
(107, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-15 16:54:17', 1),
(108, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jay@gmail.com', NULL, '2025-11-15 18:11:41', 0),
(109, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jay@gmail.com', 11, '2025-11-15 18:12:13', 1),
(110, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-15 18:26:51', 1),
(111, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jay@gmail.com', 11, '2025-11-15 18:30:01', 1),
(112, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-15 18:33:02', 1),
(113, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-16 06:23:45', 1),
(114, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jeno@gmail.com', 2, '2025-11-16 08:49:23', 1),
(115, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jay@gmail.com', 11, '2025-11-16 08:49:46', 1),
(116, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-16 14:47:26', 1),
(117, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-17 06:56:28', 1),
(118, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'jeno@gmail.com', 2, '2025-11-17 06:57:08', 1),
(119, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-18 02:55:39', 1),
(120, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-19 16:13:56', 1),
(121, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 12:26:12', 1),
(122, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 12:33:12', 1),
(123, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'valenciadesiana@gmail.com', 15, '2025-11-20 12:55:24', 1),
(124, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 12:57:18', 1),
(125, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'valenciadesiana@gmail.com', 15, '2025-11-20 12:58:28', 1),
(126, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 12:59:10', 1),
(127, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'valenciadesiana@gmail.com', NULL, '2025-11-20 13:02:10', 0),
(128, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'valenciadesiana@gmail.com', NULL, '2025-11-20 13:02:16', 0),
(129, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'valenciadesiana@gmail.com', 15, '2025-11-20 13:02:24', 1),
(130, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 13:07:41', 1),
(131, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 13:10:53', 1),
(132, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 13:16:36', 1),
(133, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 13:28:09', 1),
(134, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'mei@gmail.com', 17, '2025-11-20 13:35:20', 1),
(135, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-11-20 13:36:16', 1),
(136, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'mei@gmail.com', NULL, '2025-11-20 13:39:31', 0),
(137, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'mei@gmail.com', 17, '2025-11-20 13:39:35', 1),
(138, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-06 13:56:18', 1),
(139, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-10 07:38:17', 1),
(140, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-10 08:17:18', 1),
(141, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 10:27:14', 1),
(142, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', 20, '2025-12-11 13:57:24', 1),
(143, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 14:01:30', 1),
(144, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', 20, '2025-12-11 14:07:27', 1),
(145, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', NULL, '2025-12-11 14:07:56', 0),
(146, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', NULL, '2025-12-11 14:08:01', 0),
(147, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', NULL, '2025-12-11 14:08:10', 0),
(148, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 14:08:21', 1),
(149, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', NULL, '2025-12-11 14:08:48', 0),
(150, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 14:11:57', 1),
(151, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', 20, '2025-12-11 14:34:39', 1),
(152, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 14:43:46', 1),
(153, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', NULL, '2025-12-11 15:07:27', 0),
(154, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-11 15:12:50', 1),
(155, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-12 02:12:58', 1),
(156, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-12 03:04:09', 1),
(157, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-12 03:20:18', 1),
(158, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'jay@gmail.com', 11, '2025-12-12 03:28:06', 1),
(159, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-12 03:45:22', 1),
(160, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'mirza@gmail.com', 20, '2025-12-12 04:20:02', 1),
(161, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-12 04:27:09', 1),
(162, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-21 15:48:41', 1),
(163, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-22 04:31:27', 1),
(164, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-22 14:36:55', 1),
(165, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney1@gmail.com', 24, '2025-12-22 15:34:01', 1),
(166, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'tenwhitney@gmail.com', NULL, '2025-12-22 15:36:59', 0),
(167, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-22 15:37:07', 1),
(168, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-23 04:26:31', 1),
(169, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-23 08:15:06', 1),
(170, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-23 14:07:25', 1),
(171, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-23 14:34:32', 1),
(172, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'valenyuki@gmail.com', NULL, '2025-12-23 15:03:24', 0),
(173, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'valenyuki@gmail.com', NULL, '2025-12-23 15:03:33', 0),
(174, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'sultan@gmail.com', 27, '2025-12-23 15:04:21', 1),
(175, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'whitney@gmail.com', 4, '2025-12-23 15:05:26', 1),
(176, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Safari/537.36', 'email_password', 'valenyuki@gmail.com', 29, '2025-12-23 15:09:50', 1);

-- --------------------------------------------------------

--
-- Table structure for table `catatan_keluar`
--

CREATE TABLE `catatan_keluar` (
  `id_keluar` int(10) UNSIGNED NOT NULL,
  `id_karyawan` int(11) UNSIGNED NOT NULL,
  `tanggal_keluar` date DEFAULT NULL,
  `status_keluar` enum('RESIGN','PHK','PENSIUN') NOT NULL DEFAULT 'RESIGN',
  `alasan_keluar` varchar(500) DEFAULT NULL,
  `surat` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `catatan_keluar`
--

INSERT INTO `catatan_keluar` (`id_keluar`, `id_karyawan`, `tanggal_keluar`, `status_keluar`, `alasan_keluar`, `surat`) VALUES
(7, 25, '2025-12-22', 'RESIGN', 'Ingin mencoba hal baru diluar', '1766417566_1766417566_6cf179c81b650f5ad7cb.pdf'),
(8, 28, '2025-12-23', 'PHK', 'Bekerja dengan tidak serius', '1766501725_1766501725_cfaf4e15d006847018ec.pdf');

-- --------------------------------------------------------

--
-- Table structure for table `cuti`
--

CREATE TABLE `cuti` (
  `id_cuti` int(11) NOT NULL,
  `id_karyawan` int(11) UNSIGNED NOT NULL,
  `jenis_cuti` enum('Cuti Tahunan','Cuti Sakit','Izin Sakit','Cuti Melahirkan','Cuti Ayah','Cuti Karena Alasan Penting','Cuti Ibadah','Cuti Studi','Cuti Tidak Dibayar','Cuti Besar','lainnya') NOT NULL,
  `tanggal_cuti` date NOT NULL,
  `durasi_cuti` int(11) NOT NULL COMMENT 'Durasi dalam hari',
  `alasan_cuti` varchar(500) NOT NULL,
  `status_persetujuanCuti` enum('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  `tanggal_persetujuanCuti` date DEFAULT NULL,
  `id_approver` int(11) UNSIGNED DEFAULT NULL,
  `alasan_penolakanCuti` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cuti`
--

INSERT INTO `cuti` (`id_cuti`, `id_karyawan`, `jenis_cuti`, `tanggal_cuti`, `durasi_cuti`, `alasan_cuti`, `status_persetujuanCuti`, `tanggal_persetujuanCuti`, `id_approver`, `alasan_penolakanCuti`) VALUES
(1, 4, 'Cuti Tahunan', '2025-11-15', 3, 'Saya akan pulang kampung untuk merayakan ulang tahun Ibu', 'PENDING', NULL, NULL, NULL),
(2, 11, 'Cuti Tahunan', '2025-12-23', 3, 'Menghadiri pernikahan saudara', 'APPROVED', '2025-11-15', 4, NULL),
(5, 27, 'Cuti Sakit', '2025-12-23', 1, 'Sakit demam berdarah', 'APPROVED', '2025-12-23', 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `izin`
--

CREATE TABLE `izin` (
  `id_izin` int(11) NOT NULL,
  `id_karyawan` int(11) UNSIGNED NOT NULL,
  `jenis_izin` enum('Sakit','Keperluan Pribadi','Keperluan Keluarga','Lainnya') NOT NULL,
  `tanggal_izin` date NOT NULL,
  `durasi_izin` int(11) NOT NULL COMMENT 'Durasi dalam hari',
  `alasan_izin` varchar(500) NOT NULL,
  `bukti_izin` varchar(255) DEFAULT NULL,
  `status_persetujuanIzin` enum('PENDING','APPROVED','REJECTED') DEFAULT 'PENDING',
  `tanggal_persetujuanIzin` date DEFAULT NULL,
  `id_approver` int(11) UNSIGNED DEFAULT NULL,
  `alasan_penolakanIzin` varchar(500) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `izin`
--

INSERT INTO `izin` (`id_izin`, `id_karyawan`, `jenis_izin`, `tanggal_izin`, `durasi_izin`, `alasan_izin`, `bukti_izin`, `status_persetujuanIzin`, `tanggal_persetujuanIzin`, `id_approver`, `alasan_penolakanIzin`) VALUES
(1, 4, 'Sakit', '2025-11-15', 1, 'Saya sedang sakit kepala, mual dan masuk angin.', '1763222201_1763222201_07669ff9def8a3c9dc50.png', 'PENDING', NULL, NULL, NULL),
(2, 11, 'Sakit', '2025-11-15', 1, 'Sakit Meriang sejak Malam', '1763230402_1763230402_47c05e1fec3e289a989e.png', 'APPROVED', '2025-11-15', 4, NULL),
(3, 11, 'Keperluan Pribadi', '2025-11-05', 1, 'Menjaga Adik yang sedang di Rumah Sakit', NULL, 'APPROVED', '2025-11-15', 4, NULL),
(4, 4, 'Sakit', '2025-11-21', 1, 'Karena sedang demam', NULL, 'REJECTED', '2025-12-23', 29, 'Sedang urgent'),
(10, 24, 'Keperluan Pribadi', '2025-05-26', 1, 'Pergi Ke Tempat Nikah Saudara', NULL, 'APPROVED', '2025-12-22', 4, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `kandidat`
--

CREATE TABLE `kandidat` (
  `id_kandidat` int(11) NOT NULL,
  `namadepan` varchar(100) NOT NULL,
  `namabelakang` varchar(100) NOT NULL,
  `jenis_kelamin` enum('Laki-laki','Perempuan') NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `domisili` varchar(255) DEFAULT NULL,
  `email` varchar(100) NOT NULL,
  `telepon` varchar(20) NOT NULL,
  `sumber_rekrutmen` varchar(100) NOT NULL,
  `dokumen_cv` varchar(255) DEFAULT NULL,
  `pendidikan_terakhir` varchar(100) NOT NULL,
  `keahlian` varchar(255) NOT NULL,
  `pengalaman_kerja` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `kandidat`
--

INSERT INTO `kandidat` (`id_kandidat`, `namadepan`, `namabelakang`, `jenis_kelamin`, `tanggal_lahir`, `domisili`, `email`, `telepon`, `sumber_rekrutmen`, `dokumen_cv`, `pendidikan_terakhir`, `keahlian`, `pengalaman_kerja`) VALUES
(2, 'Nathasya', 'Ferdiansyah', 'Perempuan', '2004-12-28', 'Bekasi Utara', 'NathasyaKF@gmail.com', '081213811010', 'Referensi', '1761663128_f880d9fe427c843a06b2.pdf', 'S1 Psikologi', 'Psikologi Kerja', 'HRD di Kalbe (2020-2024)'),
(3, 'Valencia', 'Wang', 'Perempuan', '2004-02-20', 'Citra 3 Ext Blok A1 No 23', 'valencia@gmail.com', '081232354612', 'LinkedIn', '1762287947_dee05e029d9136200c35.pdf', 'S1 Komunikasi', 'Public Relations (Hubungan Masyarakat), Broadcasting dan Produksi Media', 'Marketing di PT Sismedixa (2020-2025)'),
(5, 'Jung', 'Jaehyun', 'Laki-laki', '1997-02-14', 'Jalan Fajar Baru Selatan', 'jaehyun@gmail.com', '081213818900', 'LinkedIn', '1763221838_1763221838_317e53058bec5ec17a7f.pdf', 'S1 Ilmu Komunikasi', 'Presentasi, Negosiasi', 'Admin di PT ABC (2020-2023) | Marketing di PT XYZ (2018-2020)'),
(6, 'Jay', 'Idzez', 'Laki-laki', '1997-02-02', 'Jalan Jati Pik no 1', 'jay@gmail.com', '081213817020', 'LinkedIn', '1763225301_1763225301_73d4e8d47a932ee44354.pdf', 'S1 Ilmu Komunikasi', 'Negosiasi, Public Speaking', 'Admin Sales di PT ABC (2020-2025)'),
(7, 'Kevin', 'Diks', 'Laki-laki', '1997-06-10', 'Jalan Pegangsaan Timur', 'kevin@gmail.com', '081213818121', 'LinkedIn', '1763642739_1763642739_364da8be226a5cc08205.pdf', 'S1 Manajemen', 'Komunikasi , negosiasi', 'Admin Sales di PT Sismedika (2024-2025)'),
(8, 'Whitney', 'Ten', 'Perempuan', '1996-11-20', 'Jl jati 1 no 33 RT 003', 'whitney@gmail.com', '081213818929', 'Referensi', '1763644786_1763644786_ac434ea21d0edfba3c1d.pdf', 'S1 Bahasa Mandarin', 'HSK 5', 'Translator Mandarin di PT ABC (2023-2025)'),
(9, 'Melati', 'Yu', 'Perempuan', '1997-05-20', 'Jalan Jati 1 no 33, RT 004', 'mei@gmail.com', '081213818929', 'Referensi', '1763645446_1763645446_d5956e2dc21da516d934.pdf', 'S1 Sastra Cina', 'HSK 5', 'Mandarin Translator di PT ABC (2020-2024)'),
(10, 'Crystal', 'Isyah', 'Perempuan', '2004-12-02', 'Jalan Harapan Indah Bekasi', 'crystal@gmail.com', '0812121381920', 'Referensi', '1765461948_1765461948_3325ce2f01cdd4a668fb.pdf', 'S1 Sistem Informasi', 'Excel', 'Tidak ada'),
(11, 'Whitney', 'Bub', 'Perempuan', '2005-05-05', 'Pekanbaru', 'whitney1@gmail.com', '081213207090', 'Referensi', '1766378521_1766378521_3cd061f46bfd863fd523.pdf', 'S1 Sastra Cina', 'Bahasa Mandarin', 'Pengajar di PT ABC (2020-2023)'),
(12, 'Andi', 'Pratama', 'Laki-laki', '1999-05-12', 'Jakarta', 'andi.pratama@gmail.com', '081234567801', 'LinkedIn', NULL, 'S1 Sistem Informasi', 'PHP, MySQL', 'Memiliki pengalaman kerja selama 2 tahun sebagai Web Developer, bertanggung jawab dalam pengembangan dan pemeliharaan aplikasi berbasis web, melakukan integrasi database, serta berkolaborasi dengan tim untuk meningkatkan performa sistem.'),
(17, 'Sultan', 'Fredrik', 'Laki-laki', '2004-05-28', 'Jakarta Timur', 'sultan@gmail.com', '081213810921', 'Lainnya', '1766468852_1766468852_6e393137e8014c4c8df0.pdf', 'S1 Sistem Informasi', 'PHP, MySQL, JavaScript, dll', '2 tahun sebagai Web Developer di PT ABC'),
(18, 'Nathasa', 'Fredy', 'Perempuan', '2001-05-26', 'Bekasi', 'Nathasa@gmail.com', '081213810432', 'Lainnya', '1766501373_1766501373_8dfc04b36b05b6678dea.pdf', 'S1 Sistem Informasi', 'PHP, MySQL, JavaScript, dll', '2 tahun sebagai Web Developer di PT ABC'),
(19, 'Valencia', 'Yukii', 'Perempuan', '2004-04-20', 'Jakarta', 'valenyuki@gmail.com', '081213818010', 'Lainnya', '1766501977_1766501977_94ddd214fc5b35b3cf0e.pdf', 'S1 Sistem Informasi', 'Software Developer di PT ABC (2020-2023)', 'Web Developer di PT XYZ (2018-2020)');

-- --------------------------------------------------------

--
-- Table structure for table `karyawan`
--

CREATE TABLE `karyawan` (
  `id` int(11) UNSIGNED NOT NULL,
  `username` varchar(225) NOT NULL,
  `id_kandidat` int(11) DEFAULT NULL,
  `id_posisi` int(11) UNSIGNED NOT NULL,
  `NIK` varchar(50) NOT NULL,
  `nomor_karyawan` varchar(50) DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  `deleted_at` datetime DEFAULT NULL,
  `alamat` text NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `agama` varchar(50) NOT NULL,
  `status_pernikahan` varchar(50) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  `status` varchar(50) NOT NULL DEFAULT 'Aktif',
  `nomor_rekening` varchar(100) DEFAULT NULL,
  `dokumen_KTP` varchar(255) DEFAULT NULL,
  `dokumen_KK` varchar(255) DEFAULT NULL,
  `dokumen_NPWP` varchar(255) DEFAULT NULL,
  `dokumen_ijazah` varchar(255) DEFAULT NULL,
  `dokumen_kontrak` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `karyawan`
--

INSERT INTO `karyawan` (`id`, `username`, `id_kandidat`, `id_posisi`, `NIK`, `nomor_karyawan`, `active`, `created_at`, `updated_at`, `deleted_at`, `alamat`, `tanggal_lahir`, `agama`, `status_pernikahan`, `tanggal_masuk`, `status`, `nomor_rekening`, `dokumen_KTP`, `dokumen_KK`, `dokumen_NPWP`, `dokumen_ijazah`, `dokumen_kontrak`) VALUES
(4, 'whitney@gmail.com', 8, 1, '3173012345678923', '6', 1, '2025-11-15 16:52:28', '2025-11-15 16:52:28', NULL, 'Jalan Jati 8 no 88', '2004-05-26', 'Buddha', 'Belum Menikah', '2025-11-08', 'Aktif', '891820480000', '1766469437_1766469437_2bdc3c3c93191e1b9190.png', NULL, NULL, NULL, NULL),
(11, 'jay@gmail.com', 6, 2, '1234567890123454', '3', 1, '2025-11-15 17:00:09', '2025-11-15 17:00:09', NULL, 'Jalan Jati Pik no 1', '1997-02-02', 'Katolik', 'Belum Menikah', '2025-11-15', 'Aktif', '8918204827390', '1766469410_1766469410_2efaceab3d7ba4e1bedb.png', '1766469410_1766469410_ae13ea961784d835e941.jpg', '1766469410_1766469410_96388e2b753d4cca61c7.jpg', NULL, NULL),
(21, 'crystal@gmail.com', 10, 2, '3173016602040005', NULL, 1, '2025-12-12 03:14:32', '2025-12-12 03:14:32', NULL, 'Jalan Harapan Indah Bekasi', '2004-12-02', 'Islam', 'Belum Menikah', '2025-12-12', 'Aktif', '9280101232', NULL, NULL, NULL, NULL, NULL),
(24, 'whitney1@gmail.com', 11, 4, '1234567890123121', NULL, 1, '2025-12-22 14:45:03', '2025-12-22 14:45:03', NULL, 'Jalan jati 1 no 33', '0000-00-00', 'Islam', 'Belum Menikah', '2025-12-22', 'Aktif', '2410161005586', NULL, NULL, NULL, NULL, NULL),
(25, 'andi.pratama@gmail.com', 12, 11, '1234567420123454', NULL, 1, '2025-12-22 15:31:14', '2025-12-22 15:31:14', NULL, 'Jalan Madagaskar 2', '0000-00-00', 'Katolik', 'Belum Menikah', '2025-12-22', 'Non-aktif', '891820480000', NULL, NULL, NULL, NULL, NULL),
(27, 'sultan@gmail.com', 17, 8, '1234567890123100', NULL, 1, '2025-12-23 05:49:57', '2025-12-23 05:49:57', NULL, 'Jl Pajajaran 10', '0000-00-00', 'Islam', 'Belum Menikah', '2025-12-23', 'Aktif', '9280101231', '1766468997_1766468997_2a01884d726e6b6bd272.png', NULL, NULL, NULL, NULL),
(28, 'Nathasa@gmail.com', 18, 8, '12345678901453454', NULL, 1, '2025-12-23 14:50:47', '2025-12-23 14:50:47', NULL, 'Jalan pegangsaan', '0000-00-00', 'Kristen', 'Belum Menikah', '2025-12-23', 'Non-aktif', '891820480000', NULL, NULL, NULL, NULL, NULL),
(29, 'valenyuki@gmail.com', 19, 1, '1234567890023454', NULL, 1, '2025-12-23 15:09:21', '2025-12-23 15:09:21', NULL, 'Cengkareng Timur', '0000-00-00', 'Buddha', 'Belum Menikah', '2025-12-23', 'Aktif', '891820470000', NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lamaran`
--

CREATE TABLE `lamaran` (
  `id_lamaran` int(11) NOT NULL,
  `id_kandidat` int(11) NOT NULL,
  `id_lowongan` int(11) UNSIGNED NOT NULL,
  `tanggal_lamaran` date NOT NULL,
  `statusLamaran` varchar(50) DEFAULT 'pending',
  `tanggal_screening` date DEFAULT NULL,
  `hasil_screening` varchar(50) DEFAULT NULL,
  `tanggal_wawancara` date DEFAULT NULL,
  `hasil_wawancara` varchar(50) DEFAULT NULL,
  `tanggal_mulaiPercobaan` date DEFAULT NULL,
  `tanggal_selesaiPercobaan` date DEFAULT NULL,
  `hasilPercobaan` varchar(50) DEFAULT NULL,
  `catatanPercobaan` text DEFAULT NULL,
  `catatan_penolakan` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lamaran`
--

INSERT INTO `lamaran` (`id_lamaran`, `id_kandidat`, `id_lowongan`, `tanggal_lamaran`, `statusLamaran`, `tanggal_screening`, `hasil_screening`, `tanggal_wawancara`, `hasil_wawancara`, `tanggal_mulaiPercobaan`, `tanggal_selesaiPercobaan`, `hasilPercobaan`, `catatanPercobaan`, `catatan_penolakan`) VALUES
(1, 2, 1, '2025-10-28', 'Selesai', '2025-10-28', 'lulus', '2025-10-28', 'lulus', '2025-10-28', '2025-10-31', 'lulus', 'Baik', NULL),
(3, 5, 2, '2025-11-15', 'Selesai', '2025-11-15', 'lulus', '2025-11-17', 'lulus', '2025-11-15', '2025-11-19', 'lulus', 'Baik', NULL),
(5, 7, 5, '2025-11-20', 'Selesai', '2025-11-20', 'lulus', '2025-11-21', 'lulus', '2025-11-24', '2025-11-19', 'lulus', 'Komunikasi sangat baik', NULL),
(6, 8, 6, '2025-11-20', 'Selesai', '2025-11-20', 'lulus', '2025-11-20', 'lulus', '2025-11-20', '2025-11-27', 'lulus', 'Baik', NULL),
(7, 9, 6, '2025-11-20', 'Selesai', '2025-11-20', 'lulus', '2025-11-24', 'lulus', '2025-11-20', '2025-11-24', 'lulus', 'baik', NULL),
(8, 10, 5, '2025-12-11', 'pending', '2025-12-11', 'lulus', NULL, NULL, NULL, NULL, NULL, NULL, NULL),
(9, 11, 6, '2025-12-22', 'Selesai', '2025-12-23', 'lulus', '2025-12-23', 'lulus', '2025-12-23', '2025-12-23', 'lulus', 'Lulus', NULL),
(10, 19, 7, '2025-12-23', 'pending', '2025-12-23', 'lulus', NULL, NULL, NULL, NULL, NULL, NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `lowongan`
--

CREATE TABLE `lowongan` (
  `id_lowongan` int(11) UNSIGNED NOT NULL,
  `id_posisi` int(11) UNSIGNED NOT NULL,
  `judul_lowongan` varchar(200) NOT NULL,
  `lokasi_kerja` varchar(200) NOT NULL,
  `kualifikasi` text NOT NULL,
  `tanggal_dibuka` date NOT NULL,
  `tanggal_ditutup` date NOT NULL,
  `status_lowongan` varchar(50) NOT NULL DEFAULT 'aktif'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `lowongan`
--

INSERT INTO `lowongan` (`id_lowongan`, `id_posisi`, `judul_lowongan`, `lokasi_kerja`, `kualifikasi`, `tanggal_dibuka`, `tanggal_ditutup`, `status_lowongan`) VALUES
(1, 1, 'Lowongan Staff HRD', 'Jakarta Selatan', 'Lulusan S1 Psikologi', '2025-10-28', '2025-10-31', 'ditutup'),
(2, 2, 'Lowongan Host Live Streaming', 'Kalideres, Jakarta Barat', '1. Tanggung Jawab Utama\r\n- Memandu sesi livestreaming yang menarik dan energik, menciptakan pengalaman yang menyenangkan bagi penonton.\r\n- Berinteraksi secara langsung dengan penonton, menanggapi pertanyaan, dan membangun hubungan dengan komunitas.\r\n- Mengembangkan konten livestreaming yang kreatif dan menarik, termasuk demonstrasi produk, tutorial, dan diskusi yang relevan.\r\n- Bekerja dengan tim pemasaran untuk mempromosikan dan mengoptimalkan sesi livestreaming, meningkatkan jangkauan dan keterlibatan penonton.\r\n- Mengumpulkan umpan balik dari penonton dan menganalisis data untuk terus meningkatkan kualitas konten dan pengalaman livestreaming.\r\n- Mematuhi pedoman dan praktik terbaik untuk siaran langsung, memastikan kepatuhan terhadap kebijakan perusahaan.\r\n\r\n2. Kualifikasi yang Dibutuhkan\r\n- Pengalaman yang terbukti sebagai Host Livestreaming atau MC dalam industri e-commerce, ritel, atau bidang terkait.\r\n- Kemampuan komunikasi lisan yang unggul, dengan keterampilan presentasi yang kuat dan kepribadian yang energik.\r\n- Pemahaman tentang tren dan alat livestreaming, serta kemampuan untuk mengembangkan konten yang menarik dan melibatkan penonton.\r\n- Kreativitas, daya improvisasi, dan kemampuan beradaptasi dalam situasi yang cepat berubah.\r\n- Kemampuan untuk bekerja dalam tim dan berkolaborasi dengan berbagai pemangku kepentingan.\r\n- Pengetahuan dasar tentang e-commerce, pemasaran digital, dan tren industri terkini.', '2025-10-08', '2025-11-19', 'ditutup'),
(4, 4, 'Rekrutmen Translator Mandarin', 'Jakarta Barat', '- Pendidikan Minimal S1 (Jurusan bahasa mandarin diutamakan)\r\n- Fresh Graduate is Welcome\r\n- Minimal HSK 5', '2025-11-15', '2025-12-02', 'ditutup'),
(5, 5, 'Rekrutmen Staff Admin E-Commerce', 'Jakarta Barat', 'Memiliki pengalaman selama minimal 6 bulan', '2025-11-20', '2025-12-18', 'ditutup'),
(6, 4, 'Lowongan Translator Mandarin Batch 3', 'Jakarta Timur', 'Minimal S1 jurusan mandarin', '2025-11-20', '2025-12-31', 'dibuka'),
(7, 9, 'Lowongan Operator Buymore', 'Jakarta Barat', 'Membantu mengatur jalannya live di Tiktok', '2025-12-23', '2025-12-28', 'dibuka');

-- --------------------------------------------------------

--
-- Table structure for table `posisi`
--

CREATE TABLE `posisi` (
  `id_posisi` int(11) UNSIGNED NOT NULL,
  `nama_posisi` varchar(100) NOT NULL,
  `level_posisi` varchar(50) NOT NULL,
  `deskripsi_posisi` text NOT NULL,
  `jumlah_karyawan_ideal` int(11) NOT NULL,
  `gaji_awal` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posisi`
--

INSERT INTO `posisi` (`id_posisi`, `nama_posisi`, `level_posisi`, `deskripsi_posisi`, `jumlah_karyawan_ideal`, `gaji_awal`) VALUES
(1, 'HRD', 'Staff', 'Mengelola Karyawan', 2, 5500000),
(2, 'Host', 'Staff', '1. Tanggung Jawab Utama\r\n- Memandu sesi livestreaming yang menarik dan energik, menciptakan pengalaman yang menyenangkan bagi penonton.\r\n- Berinteraksi secara langsung dengan penonton, menanggapi pertanyaan, dan membangun hubungan dengan komunitas.\r\n- Mengembangkan konten livestreaming yang kreatif dan menarik, termasuk demonstrasi produk, tutorial, dan diskusi yang relevan.\r\n- Bekerja dengan tim pemasaran untuk mempromosikan dan mengoptimalkan sesi livestreaming, meningkatkan jangkauan dan keterlibatan penonton.\r\n- Mengumpulkan umpan balik dari penonton dan menganalisis data untuk terus meningkatkan kualitas konten dan pengalaman livestreaming.\r\n- Mematuhi pedoman dan praktik terbaik untuk siaran langsung, memastikan kepatuhan terhadap kebijakan perusahaan.\r\n\r\n2. Kualifikasi yang Dibutuhkan\r\n- Pengalaman yang terbukti sebagai Host Livestreaming atau MC dalam industri e-commerce, ritel, atau bidang terkait.\r\n- Kemampuan komunikasi lisan yang unggul, dengan keterampilan presentasi yang kuat dan kepribadian yang energik.\r\n- Pemahaman tentang tren dan alat livestreaming, serta kemampuan untuk mengembangkan konten yang menarik dan melibatkan penonton.\r\n- Kreativitas, daya improvisasi, dan kemampuan beradaptasi dalam situasi yang cepat berubah.\r\n- Kemampuan untuk bekerja dalam tim dan berkolaborasi dengan berbagai pemangku kepentingan.\r\n- Pengetahuan dasar tentang e-commerce, pemasaran digital, dan tren industri terkini.', 5, 5000000),
(4, 'Translator Mandarin', 'Staff', 'Membantu menerjemahkan dokumen dari Bahasa Mandarin ke Bahasa Indonesia', 1, 8000000),
(5, 'Admin E-Commerce', 'Staff', 'Membantu untuk melayani berdasarkan e-commerce (Shopee, Tiktok, Tokopedia)', 2, 4500000),
(6, 'Sales Mantap', 'Manager', 'Membantu memasarkan produk-produk dr Pt Buymore Indonesia', 2, 5200000),
(7, 'Admin Service', 'Staff', '1. Pengelolaan Administrasi dan Data\r\n2. Layanan kepada User / Customer Service Internal\r\n3. Monitoring dan Penyusunan Laporan', 1, 5000000),
(8, 'Editor', 'Staff', 'Edit Produk dan desain', 1, 4500000),
(9, 'Operator', 'Staff', '1. Pengelolaan Barang\r\n2. Administrasi Stok\r\n3. Operasional Gudangg', 5, 4500000),
(10, 'Packer', 'Staff', 'Membantu untuk melakukan Packing di Gudang', 8, 4500000),
(11, 'Videographer', 'Staff', 'Membuat video untuk katalog produk', 1, 4600000),
(12, 'Admin Tokopedia', 'Staff', 'Memiliki kemampuan komunikasi yang baik', 1, 3000000);

-- --------------------------------------------------------

--
-- Table structure for table `presensi`
--

CREATE TABLE `presensi` (
  `id_presensi` int(11) NOT NULL,
  `id_karyawan` int(11) UNSIGNED NOT NULL,
  `tanggal` date NOT NULL,
  `jam_masuk` time DEFAULT NULL,
  `jam_keluar` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `presensi`
--

INSERT INTO `presensi` (`id_presensi`, `id_karyawan`, `tanggal`, `jam_masuk`, `jam_keluar`) VALUES
(1, 11, '2025-07-01', '05:13:00', '17:01:00'),
(2, 11, '2025-07-02', '17:02:00', NULL),
(3, 11, '2025-07-03', '05:36:00', '17:16:00'),
(4, 11, '2025-07-04', '05:28:00', '17:05:00'),
(5, 11, '2025-07-05', '05:56:00', '17:00:00'),
(6, 11, '2025-07-07', '05:42:00', '17:00:00'),
(7, 11, '2025-07-08', '17:01:00', NULL),
(8, 11, '2025-07-09', '05:29:00', '17:00:00'),
(9, 11, '2025-07-10', '05:28:00', '17:01:00'),
(10, 11, '2025-07-11', '06:36:00', '17:00:00'),
(11, 11, '2025-07-12', '05:47:00', '17:02:00'),
(12, 11, '2025-07-14', '05:07:00', '17:04:00'),
(13, 11, '2025-07-15', '04:56:00', '17:02:00'),
(14, 11, '2025-07-16', '05:34:00', '17:04:00'),
(15, 11, '2025-07-17', '05:55:00', '17:02:00'),
(16, 11, '2025-07-18', '05:02:00', '17:02:00'),
(17, 11, '2025-07-19', '05:00:00', '17:17:00'),
(18, 11, '2025-07-21', '07:21:00', '17:02:00'),
(19, 11, '2025-07-22', '05:10:00', '17:03:00'),
(20, 11, '2025-07-23', '04:59:00', '17:03:00'),
(21, 11, '2025-07-24', '05:09:00', '17:02:00'),
(22, 11, '2025-07-25', '05:34:00', '17:04:00'),
(23, 11, '2025-07-26', '05:28:00', '17:08:00'),
(24, 11, '2025-07-28', '05:34:00', '17:02:00'),
(25, 11, '2025-07-29', '05:17:00', '17:08:00'),
(26, 11, '2025-07-30', '05:10:00', '17:02:00'),
(27, 11, '2025-07-31', '05:24:00', '17:12:00'),
(28, 4, '2025-07-01', '09:57:00', '19:04:00'),
(29, 4, '2025-07-02', '10:01:00', '19:04:00'),
(30, 4, '2025-07-03', '10:01:00', '19:02:00'),
(31, 4, '2025-07-04', '10:17:00', '19:06:00'),
(32, 4, '2025-07-05', '10:05:00', '19:25:00'),
(33, 4, '2025-07-07', '10:03:00', NULL),
(34, 4, '2025-07-08', '10:07:00', '19:06:00'),
(35, 4, '2025-07-09', '09:57:00', '19:08:00'),
(36, 4, '2025-07-10', '10:07:00', '19:05:00'),
(37, 4, '2025-07-11', '10:08:00', '19:13:00'),
(38, 4, '2025-07-12', '09:55:00', '19:05:00'),
(39, 4, '2025-07-14', '10:03:00', '19:03:00'),
(40, 4, '2025-07-15', '10:02:00', '19:15:00'),
(41, 4, '2025-07-16', '10:00:00', NULL),
(42, 4, '2025-07-17', '09:59:00', '19:04:00'),
(43, 4, '2025-07-18', '09:59:00', '19:04:00'),
(44, 4, '2025-07-19', '09:57:00', '19:08:00'),
(45, 4, '2025-07-21', '10:02:00', '19:07:00'),
(46, 4, '2025-07-22', '10:06:00', NULL),
(47, 4, '2025-07-23', '10:06:00', '19:06:00'),
(48, 4, '2025-07-24', '10:03:00', '21:01:00'),
(49, 4, '2025-07-25', '10:01:00', '19:23:00'),
(50, 4, '2025-07-26', '10:02:00', '19:12:00'),
(51, 4, '2025-07-28', '10:03:00', '19:05:00'),
(52, 4, '2025-07-29', '09:57:00', '19:12:00'),
(53, 4, '2025-07-30', '10:00:00', '19:06:00'),
(54, 4, '2025-07-31', '10:00:00', '20:16:00'),
(55, 24, '2025-07-01', '09:57:00', '19:04:00'),
(56, 24, '2025-07-02', '10:01:00', '19:04:00'),
(57, 24, '2025-07-03', '10:01:00', '19:02:00'),
(58, 24, '2025-07-04', '10:17:00', '19:07:00'),
(59, 24, '2025-07-05', '10:05:00', '19:25:00'),
(60, 24, '2025-07-07', '10:03:00', NULL),
(61, 24, '2025-07-08', '10:07:00', '19:07:00'),
(62, 24, '2025-07-09', '09:57:00', '19:08:00'),
(63, 24, '2025-07-10', '10:07:00', '19:05:00'),
(64, 24, '2025-07-11', '10:08:00', '19:13:00'),
(65, 24, '2025-07-12', '09:55:00', '19:05:00'),
(66, 24, '2025-07-14', '10:03:00', '19:03:00'),
(67, 24, '2025-07-15', '10:02:00', '19:15:00'),
(68, 24, '2025-07-17', '10:00:00', NULL),
(69, 24, '2025-07-18', '09:59:00', '19:04:00'),
(70, 24, '2025-07-19', '09:57:00', '19:08:00'),
(71, 24, '2025-07-21', '10:02:00', '19:07:00'),
(72, 24, '2025-07-22', '10:07:00', NULL),
(73, 24, '2025-07-23', '10:07:00', '19:07:00'),
(74, 24, '2025-07-24', '10:03:00', '21:01:00'),
(75, 24, '2025-07-25', '10:01:00', '19:23:00'),
(76, 24, '2025-07-27', '10:02:00', '19:12:00'),
(77, 24, '2025-07-28', '10:03:00', '19:05:00'),
(78, 24, '2025-07-29', '09:57:00', '19:12:00'),
(79, 24, '2025-07-30', '10:00:00', '19:07:00'),
(80, 24, '2025-07-31', '10:00:00', '20:17:00'),
(81, 11, '2025-08-01', '05:13:00', '18:01:00'),
(82, 11, '2025-08-02', '18:02:00', NULL),
(83, 11, '2025-08-03', '05:36:00', '18:16:00'),
(84, 11, '2025-08-04', '05:28:00', '18:05:00'),
(85, 11, '2025-08-05', '05:56:00', '18:00:00'),
(86, 11, '2025-08-08', '05:42:00', '18:00:00'),
(87, 11, '2025-08-09', '05:29:00', '18:00:00'),
(88, 11, '2025-08-10', '05:28:00', '18:01:00'),
(89, 11, '2025-08-11', '06:36:00', '18:00:00'),
(90, 11, '2025-08-12', '05:48:00', '18:02:00'),
(91, 11, '2025-08-14', '05:08:00', '18:04:00'),
(92, 11, '2025-08-15', '04:56:00', '18:02:00'),
(93, 11, '2025-08-16', '05:34:00', '18:04:00'),
(94, 11, '2025-08-18', '05:55:00', '18:02:00'),
(95, 11, '2025-08-19', '05:00:00', '18:18:00'),
(96, 11, '2025-08-21', '08:21:00', '18:02:00'),
(97, 11, '2025-08-22', '05:10:00', '18:03:00'),
(98, 11, '2025-08-23', '04:59:00', '18:03:00'),
(99, 11, '2025-08-24', '05:09:00', '18:02:00'),
(100, 11, '2025-08-25', '05:34:00', '18:04:00'),
(101, 11, '2025-08-26', '05:28:00', '18:08:00'),
(102, 11, '2025-08-28', '05:34:00', '18:02:00'),
(103, 11, '2025-08-29', '05:18:00', '18:08:00'),
(104, 11, '2025-08-30', '05:10:00', '18:02:00'),
(105, 11, '2025-08-31', '05:24:00', '18:12:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD PRIMARY KEY (`id`),
  ADD KEY `auth_groups_users_user_id_foreign` (`user_id`);

--
-- Indexes for table `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `type_secret` (`type`,`secret`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `auth_logins`
--
ALTER TABLE `auth_logins`
  ADD PRIMARY KEY (`id`),
  ADD KEY `id_type_identifier` (`id_type`,`identifier`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `catatan_keluar`
--
ALTER TABLE `catatan_keluar`
  ADD PRIMARY KEY (`id_keluar`),
  ADD KEY `idx_ck_id_karyawan` (`id_karyawan`);

--
-- Indexes for table `cuti`
--
ALTER TABLE `cuti`
  ADD PRIMARY KEY (`id_cuti`),
  ADD KEY `fk_cuti_karyawan` (`id_karyawan`),
  ADD KEY `idx_id_approver` (`id_approver`);

--
-- Indexes for table `izin`
--
ALTER TABLE `izin`
  ADD PRIMARY KEY (`id_izin`),
  ADD KEY `fk_izin_karyawan` (`id_karyawan`),
  ADD KEY `idx_id_approver` (`id_approver`);

--
-- Indexes for table `kandidat`
--
ALTER TABLE `kandidat`
  ADD PRIMARY KEY (`id_kandidat`);

--
-- Indexes for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `NIK` (`NIK`),
  ADD UNIQUE KEY `nomor_karyawan` (`nomor_karyawan`),
  ADD UNIQUE KEY `username` (`username`),
  ADD KEY `idx_nomor_karyawan` (`nomor_karyawan`),
  ADD KEY `fk_karyawan_kandidat` (`id_kandidat`),
  ADD KEY `fk_karyawan_posisi` (`id_posisi`);

--
-- Indexes for table `lamaran`
--
ALTER TABLE `lamaran`
  ADD PRIMARY KEY (`id_lamaran`),
  ADD KEY `fk_lamaran_kandidat` (`id_kandidat`),
  ADD KEY `fk_lamaran_lowongan` (`id_lowongan`);

--
-- Indexes for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD PRIMARY KEY (`id_lowongan`),
  ADD KEY `fk_lowongan_posisi` (`id_posisi`);

--
-- Indexes for table `posisi`
--
ALTER TABLE `posisi`
  ADD PRIMARY KEY (`id_posisi`);

--
-- Indexes for table `presensi`
--
ALTER TABLE `presensi`
  ADD PRIMARY KEY (`id_presensi`),
  ADD UNIQUE KEY `unique_karyawan_tanggal` (`id_karyawan`,`tanggal`),
  ADD KEY `idx_tanggal` (`tanggal`),
  ADD KEY `idx_id_karyawan` (`id_karyawan`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `auth_identities`
--
ALTER TABLE `auth_identities`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `auth_logins`
--
ALTER TABLE `auth_logins`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=177;

--
-- AUTO_INCREMENT for table `catatan_keluar`
--
ALTER TABLE `catatan_keluar`
  MODIFY `id_keluar` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `cuti`
--
ALTER TABLE `cuti`
  MODIFY `id_cuti` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `izin`
--
ALTER TABLE `izin`
  MODIFY `id_izin` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `kandidat`
--
ALTER TABLE `kandidat`
  MODIFY `id_kandidat` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `karyawan`
--
ALTER TABLE `karyawan`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `lamaran`
--
ALTER TABLE `lamaran`
  MODIFY `id_lamaran` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `lowongan`
--
ALTER TABLE `lowongan`
  MODIFY `id_lowongan` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `posisi`
--
ALTER TABLE `posisi`
  MODIFY `id_posisi` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `presensi`
--
ALTER TABLE `presensi`
  MODIFY `id_presensi` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=152;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `auth_groups_users`
--
ALTER TABLE `auth_groups_users`
  ADD CONSTRAINT `auth_groups_users_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `auth_identities`
--
ALTER TABLE `auth_identities`
  ADD CONSTRAINT `auth_identities_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `karyawan` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `catatan_keluar`
--
ALTER TABLE `catatan_keluar`
  ADD CONSTRAINT `fk_catatan_keluar_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `cuti`
--
ALTER TABLE `cuti`
  ADD CONSTRAINT `fk_cuti_approver` FOREIGN KEY (`id_approver`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `izin`
--
ALTER TABLE `izin`
  ADD CONSTRAINT `fk_izin_approver` FOREIGN KEY (`id_approver`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE;

--
-- Constraints for table `karyawan`
--
ALTER TABLE `karyawan`
  ADD CONSTRAINT `fk_karyawan_kandidat` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat` (`id_kandidat`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_karyawan_posisi` FOREIGN KEY (`id_posisi`) REFERENCES `posisi` (`id_posisi`) ON UPDATE CASCADE;

--
-- Constraints for table `lamaran`
--
ALTER TABLE `lamaran`
  ADD CONSTRAINT `fk_lamaran_kandidat` FOREIGN KEY (`id_kandidat`) REFERENCES `kandidat` (`id_kandidat`) ON UPDATE CASCADE,
  ADD CONSTRAINT `fk_lamaran_lowongan` FOREIGN KEY (`id_lowongan`) REFERENCES `lowongan` (`id_lowongan`) ON UPDATE CASCADE;

--
-- Constraints for table `lowongan`
--
ALTER TABLE `lowongan`
  ADD CONSTRAINT `fk_lowongan_posisi` FOREIGN KEY (`id_posisi`) REFERENCES `posisi` (`id_posisi`) ON UPDATE CASCADE;

--
-- Constraints for table `presensi`
--
ALTER TABLE `presensi`
  ADD CONSTRAINT `fk_presensi_karyawan` FOREIGN KEY (`id_karyawan`) REFERENCES `karyawan` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
