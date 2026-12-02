-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3307
-- Generation Time: Dec 02, 2026 at 11:00 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.1.25

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `moneymate`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `admin_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(80) NOT NULL,
  `target_type` varchar(40) DEFAULT NULL,
  `target_id` int(10) UNSIGNED DEFAULT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `admin_id`, `action`, `target_type`, `target_id`, `ip`, `user_agent`, `created_at`) VALUES
(1, NULL, NULL, 'user.register', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:18:55'),
(2, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:15'),
(3, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:25'),
(4, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:35'),
(5, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:38'),
(6, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:44'),
(7, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:21:58'),
(8, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:22:04'),
(9, NULL, NULL, 'user.logout', 'user', 0, '::1', 'Mozilla/5.0 (iPhone; CPU iPhone OS 18_5 like Mac OS X) AppleWebKit/605.1.15 (KHTML, like Gecko) Version/18.5 Mobile/15E148 Safari/604.1', '2026-11-23 11:23:39'),
(10, NULL, NULL, 'user.register', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:24:47'),
(11, 2, NULL, 'user.logout', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:24:53'),
(12, NULL, NULL, 'user.login', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:25:05'),
(13, 2, NULL, 'user.logout', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:25:09'),
(14, NULL, NULL, 'user.login', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 11:25:30'),
(15, 2, NULL, 'user.logout', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:03:40'),
(16, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:03:46'),
(17, 1, NULL, 'income.create', 'income', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:08:12'),
(18, 1, NULL, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:08:44'),
(19, 1, NULL, 'income.update', 'income', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:10:16'),
(20, 1, NULL, 'income.update', 'income', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:10:53'),
(21, 1, NULL, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:11:23'),
(22, 1, NULL, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:12:22'),
(23, 1, NULL, 'expense.delete', 'expense', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:13:00'),
(24, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:14:42'),
(25, NULL, NULL, 'user.login', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:14:51'),
(26, 2, NULL, 'income.create', 'income', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:15:17'),
(27, 2, NULL, 'user.logout', 'user', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:16:00'),
(28, NULL, NULL, 'user.logout', 'user', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:16:00'),
(29, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:16:03'),
(30, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:37:07'),
(31, NULL, NULL, 'user.register', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:37:21'),
(32, 4, NULL, 'user.avatar_change', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 12:37:39'),
(33, 4, NULL, 'user.password_change', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:43:46'),
(34, 4, NULL, 'user.logout', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:43:53'),
(35, NULL, NULL, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:43:56'),
(36, 4, NULL, 'income.create', 'income', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:54:29'),
(37, 4, NULL, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:57:03'),
(38, 4, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:57:29'),
(39, 4, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:58:10'),
(40, 4, NULL, 'post.update', 'post', 2, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:59:33'),
(41, 4, NULL, 'post.delete', 'post', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 13:59:37'),
(42, 4, NULL, 'user.logout', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:00:12'),
(43, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:00:20'),
(44, 1, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:00:44'),
(45, 1, NULL, 'comment.create', 'comment', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:00:54'),
(46, 1, NULL, 'post.update', 'post', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:01:16'),
(47, 1, NULL, 'post.delete', 'post', 3, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 14:29:20'),
(48, 1, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:32:55'),
(49, 1, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:36:41'),
(50, 1, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:43:11'),
(51, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:46:54'),
(52, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:46:54'),
(53, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:49:31'),
(54, 5, 5, 'post.report', 'report', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:50:23'),
(55, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:51:05'),
(56, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:51:11'),
(57, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 15:52:22'),
(58, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:46:34'),
(59, 1, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:47:16'),
(60, 1, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:47:27'),
(61, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:51:24'),
(62, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:51:24'),
(63, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:52:18'),
(64, NULL, NULL, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:52:24'),
(65, 4, NULL, 'user.logout', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:52:37'),
(66, NULL, NULL, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:52:40'),
(67, 4, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:52:58'),
(68, 4, NULL, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:53:34'),
(69, 4, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:53:40'),
(70, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:53:40'),
(71, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:53:59'),
(72, NULL, NULL, 'user.logout', 'user', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:05'),
(73, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:17'),
(74, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:17'),
(75, 5, 5, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:25'),
(76, 4, NULL, 'user.logout', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:40'),
(77, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:54:47'),
(78, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:57:27'),
(79, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:57:31'),
(80, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:58:26'),
(81, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:58:26'),
(82, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 17:58:37'),
(83, 5, 5, 'admin.user_suspended', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:00:29'),
(84, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:00:38'),
(85, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:00:53'),
(86, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:00:53'),
(87, 5, 5, 'admin.user_active', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:01:00'),
(88, 5, 5, 'admin.user_suspended', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:01:04'),
(89, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:01:07'),
(90, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:01:36'),
(91, 5, 5, 'admin.export_users', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:01:53'),
(92, 5, 5, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:14'),
(93, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:19'),
(94, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:31'),
(95, 5, 5, 'admin.user_active', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:46'),
(96, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:49'),
(97, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:08:54'),
(98, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:09:17'),
(99, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:10:12'),
(100, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:10'),
(101, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:10'),
(102, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:11'),
(103, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:11'),
(104, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:27'),
(105, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:35'),
(106, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:51'),
(107, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:51'),
(108, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:11:59'),
(109, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:12:02'),
(110, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:12:26'),
(111, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:12:31'),
(112, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:13:43'),
(113, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:13:43'),
(114, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:14:11'),
(115, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:14:33'),
(116, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:15:10'),
(117, NULL, NULL, 'user.logout', 'user', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:15:33'),
(118, NULL, NULL, 'user.login', 'user', 4, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-23 18:16:22'),
(119, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:02:49'),
(120, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:02:49'),
(121, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:11:52'),
(122, 5, 5, 'admin.common_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:12:26'),
(123, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:24:55'),
(124, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:25:04'),
(125, 1, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:41:13'),
(126, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:42:01'),
(127, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:42:01'),
(128, 5, 5, 'admin.feed_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:52:46'),
(129, 5, 5, 'admin.feed_settings_update', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:53:07'),
(130, 5, 5, 'admin.report_resolved', 'report', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:53:24'),
(131, 5, 5, 'admin.category_create', 'category', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:54:46'),
(132, 5, 5, 'income.create', 'income', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:59:01'),
(133, 5, 5, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:59:18'),
(134, 5, 5, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:59:37'),
(135, 5, 5, 'income.create', 'income', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 16:59:56'),
(136, 5, 5, 'expense.create', 'expense', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 17:00:57'),
(137, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 17:41:45'),
(138, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 17:41:47'),
(139, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 17:41:47'),
(140, 5, 5, 'admin.field_toggle', 'form_field', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:21:45'),
(141, 5, 5, 'admin.field_toggle', 'form_field', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:21:47'),
(142, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:25:19'),
(143, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:25:39'),
(144, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:30:59'),
(145, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:31:09'),
(146, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:31:43'),
(147, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:34:30'),
(148, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-24 18:34:40'),
(149, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:13:07'),
(150, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:15:32'),
(151, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:15:32'),
(152, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:30:03'),
(153, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:30:30'),
(154, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:30:54'),
(155, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:31:22'),
(156, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:32:47'),
(157, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:47:24'),
(158, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:49:37'),
(159, NULL, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:54:16'),
(160, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:54:16'),
(161, 5, 5, 'admin.logout', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:54:57'),
(162, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:55:16'),
(163, 1, NULL, 'user.logout', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:56:04'),
(164, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:57:05'),
(165, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:58:55'),
(166, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:58:55'),
(167, 5, 5, 'admin.ui_dashboard_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:59:16'),
(168, 5, 5, 'admin.ui_feed_save', NULL, NULL, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 18:59:33'),
(169, 5, 5, 'user.logout', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 19:00:34'),
(170, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 19:00:45'),
(171, 1, NULL, 'post.create', 'post', 0, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 19:03:24'),
(172, 1, NULL, 'user.login', 'user', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 19:06:09'),
(173, 5, 5, 'admin.login', 'admin', 5, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-25 19:06:09'),
(174, NULL, NULL, 'user.login', 'user', 1, '::1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/154.0.0.0 Safari/537.36', '2026-11-26 09:29:18');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `name` varchar(60) NOT NULL,
  `type` enum('income','expense') NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `user_id`, `name`, `type`, `created_at`) VALUES
(1, NULL, 'Salary', 'income', '2026-11-23 11:02:56'),
(2, NULL, 'Business', 'income', '2026-11-23 11:02:56'),
(3, NULL, 'Freelance', 'income', '2026-11-23 11:02:56'),
(4, NULL, 'Investment', 'income', '2026-11-23 11:02:56'),
(5, NULL, 'Gift', 'income', '2026-11-23 11:02:56'),
(6, NULL, 'Food', 'expense', '2026-11-23 11:02:56'),
(7, NULL, 'Transport', 'expense', '2026-11-23 11:02:56'),
(8, NULL, 'Rent', 'expense', '2026-11-23 11:02:56'),
(9, NULL, 'Utilities', 'expense', '2026-11-23 11:02:56'),
(10, NULL, 'Shopping', 'expense', '2026-11-23 11:02:56'),
(11, NULL, 'Health', 'expense', '2026-11-23 11:02:56'),
(12, NULL, 'Entertainment', 'expense', '2026-11-23 11:02:56'),
(13, NULL, 'Education', 'expense', '2026-11-23 11:02:56'),
(14, NULL, 'Other', 'expense', '2026-11-23 11:02:56'),
(15, NULL, 'abc', 'expense', '2026-11-24 16:54:46');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(10) UNSIGNED NOT NULL,
  `post_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `post_id`, `user_id`, `content`, `created_at`) VALUES
(1, 2, 1, 'ok good', '2026-11-23 14:00:54');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `title` varchar(120) NOT NULL,
  `date` date NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `custom_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_data`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `user_id`, `category_id`, `amount`, `title`, `date`, `note`, `created_at`, `custom_data`) VALUES
(1, 1, 8, 10000.00, 'House Rent', '2026-11-23', '', '2026-11-23 12:08:44', NULL),
(3, 1, 13, 30000.00, 'Fees', '2026-11-23', '', '2026-11-23 12:12:22', NULL),
(4, 4, 6, 1000.00, 'food', '2026-11-23', '', '2026-11-23 13:57:03', NULL),
(5, 5, 7, 1324.00, 'gr', '2026-11-24', '', '2026-11-24 16:59:18', NULL),
(6, 5, 7, 35.00, '5g', '2026-11-24', '', '2026-11-24 16:59:37', NULL),
(7, 5, 10, 439.00, 'egr', '2026-11-24', '', '2026-11-24 17:00:57', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `form_fields`
--

CREATE TABLE `form_fields` (
  `id` int(11) NOT NULL,
  `module` enum('income','expense') NOT NULL,
  `field_key` varchar(50) NOT NULL,
  `field_label` varchar(100) NOT NULL,
  `field_type` enum('text','number','date','textarea','image','select') NOT NULL,
  `is_required` tinyint(1) DEFAULT 1,
  `is_core` tinyint(1) DEFAULT 0,
  `placeholder` varchar(255) DEFAULT NULL,
  `select_options` text DEFAULT NULL,
  `display_order` int(11) DEFAULT 0,
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `form_fields`
--

INSERT INTO `form_fields` (`id`, `module`, `field_key`, `field_label`, `field_type`, `is_required`, `is_core`, `placeholder`, `select_options`, `display_order`, `is_active`) VALUES
(1, 'income', 'amount', 'Amount (₹)', 'number', 1, 1, '0.00', NULL, 1, 1),
(2, 'income', 'source', 'Source', 'text', 1, 1, 'e.g. Monthly salary', NULL, 2, 1),
(3, 'income', 'category_id', 'Category', 'select', 0, 0, '— None —', NULL, 3, 1),
(4, 'income', 'date', 'Date', 'date', 1, 1, NULL, NULL, 4, 1),
(5, 'income', 'note', 'Note (optional)', 'textarea', 0, 0, NULL, NULL, 5, 1),
(6, 'expense', 'amount', 'Amount (₹)', 'number', 1, 1, '0.00', NULL, 1, 1),
(7, 'expense', 'title', 'Title', 'text', 1, 1, 'e.g. Groceries', NULL, 2, 1),
(8, 'expense', 'category_id', 'Category', 'select', 0, 0, '— None —', NULL, 3, 1),
(9, 'expense', 'date', 'Date', 'date', 1, 1, NULL, NULL, 4, 1),
(10, 'expense', 'note', 'Note (optional)', 'textarea', 0, 0, NULL, NULL, 5, 1);

-- --------------------------------------------------------

--
-- Table structure for table `incomes`
--

CREATE TABLE `incomes` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `source` varchar(120) NOT NULL,
  `date` date NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `custom_data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`custom_data`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `incomes`
--

INSERT INTO `incomes` (`id`, `user_id`, `category_id`, `amount`, `source`, `date`, `note`, `created_at`, `custom_data`) VALUES
(1, 1, 1, 50000.00, 'Monthly Salary', '2026-11-23', '', '2026-11-23 12:08:12', NULL),
(2, 2, 1, 10000.00, 'Monthly Salary', '2026-11-23', '', '2026-11-23 12:15:17', NULL),
(3, 4, 1, 100000.00, 'Monthly Salary', '2026-11-23', '', '2026-11-23 13:54:29', NULL),
(4, 5, 5, 12224.00, 'dvd', '2026-11-24', '', '2026-11-24 16:59:01', NULL),
(5, 5, 2, 190.00, 'dvd', '2026-11-24', '', '2026-11-24 16:59:56', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `likes`
--

CREATE TABLE `likes` (
  `id` int(10) UNSIGNED NOT NULL,
  `post_id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `likes`
--

INSERT INTO `likes` (`id`, `post_id`, `user_id`, `created_at`) VALUES
(1, 2, 1, '2026-11-23 14:00:53'),
(2, 3, 1, '2026-11-23 14:01:09');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(120) NOT NULL,
  `ip` varchar(45) NOT NULL,
  `attempted_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `ip`, `attempted_at`) VALUES
(13, 'admin@gmail.comp', '::1', '2026-11-23 17:57:38'),
(10, 'admin@local.test', '::1', '2026-11-23 15:38:47'),
(6, 'test@gmail.com', '::1', '2026-11-23 15:33:05'),
(7, 'test@gmail.com', '::1', '2026-11-23 15:34:09');

-- --------------------------------------------------------

--
-- Table structure for table `otp_codes`
--

CREATE TABLE `otp_codes` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `purpose` enum('change_pwd','reset','2fa') NOT NULL,
  `code_hash` varchar(255) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `otp_codes`
--

INSERT INTO `otp_codes` (`id`, `user_id`, `purpose`, `code_hash`, `expires_at`, `used`, `created_at`) VALUES
(1, 4, 'change_pwd', '$2y$10$MUBCjGoJVtvet563CCBRaeD8QCjQsGh8k4ifrbBYf1RxlEZgo.9VK', '2026-11-23 12:47:47', 1, '2026-11-23 12:37:47'),
(2, 4, 'change_pwd', '$2y$10$N9K5WwURz1B5ED9nDTC/XekYqlhPes8NBJ42M75qNacR4pG2YncIK', '2026-11-23 13:52:59', 1, '2026-11-23 13:42:59');

-- --------------------------------------------------------

--
-- Table structure for table `posts`
--

CREATE TABLE `posts` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `content` text NOT NULL,
  `type` enum('income','expense','manual') NOT NULL DEFAULT 'manual',
  `linked_income_id` int(10) UNSIGNED DEFAULT NULL,
  `linked_expense_id` int(10) UNSIGNED DEFAULT NULL,
  `visibility` enum('public','private') NOT NULL DEFAULT 'public',
  `is_deleted` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `image_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `posts`
--

INSERT INTO `posts` (`id`, `user_id`, `content`, `type`, `linked_income_id`, `linked_expense_id`, `visibility`, `is_deleted`, `created_at`, `updated_at`, `image_path`) VALUES
(1, 4, 'I spent ₹0.00 on', 'expense', NULL, NULL, 'public', 1, '2026-11-23 13:57:29', '2026-11-23 13:59:37', NULL),
(2, 4, 'I earned0.00 today 🎉', 'income', NULL, NULL, 'public', 0, '2026-11-23 13:58:10', '2026-11-23 13:59:33', NULL),
(3, 1, 'I earned ₹0.00 today', 'income', NULL, NULL, 'public', 1, '2026-11-23 14:00:44', '2026-11-23 14:29:20', NULL),
(4, 1, 'I earned ₹50,000.00 today 🎉', 'income', NULL, NULL, 'public', 0, '2026-11-23 17:47:16', '2026-11-23 17:47:16', NULL),
(5, 1, 'I spent ₹40,000.00 on General', 'expense', NULL, NULL, 'public', 0, '2026-11-23 17:47:27', '2026-11-23 17:47:27', NULL),
(6, 4, 'I earned ₹100,000.00 today 🎉', 'income', NULL, NULL, 'private', 0, '2026-11-23 17:52:58', '2026-11-23 17:52:58', NULL),
(7, 1, 'I spent ₹40,000.00 on Education', 'expense', NULL, NULL, 'public', 0, '2026-11-24 16:41:13', '2026-11-24 16:41:13', NULL),
(8, 1, 'I earned ₹50,000.00 today 🎉', 'income', NULL, NULL, 'public', 0, '2026-11-25 19:03:24', '2026-11-25 19:03:24', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `reports`
--

CREATE TABLE `reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `post_id` int(10) UNSIGNED NOT NULL,
  `reported_by` int(10) UNSIGNED NOT NULL,
  `reason` varchar(255) NOT NULL,
  `status` enum('pending','resolved','dismissed') NOT NULL DEFAULT 'pending',
  `resolved_by` int(10) UNSIGNED DEFAULT NULL,
  `resolved_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reports`
--

INSERT INTO `reports` (`id`, `post_id`, `reported_by`, `reason`, `status`, `resolved_by`, `resolved_at`, `created_at`) VALUES
(1, 2, 5, 'good', 'resolved', 5, '2026-11-24 16:53:24', '2026-11-23 15:50:23');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` char(64) NOT NULL,
  `user_id` int(10) UNSIGNED NOT NULL,
  `ip` varchar(45) DEFAULT NULL,
  `user_agent` varchar(255) DEFAULT NULL,
  `expires_at` datetime NOT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `settings`
--

CREATE TABLE `settings` (
  `id` int(10) UNSIGNED NOT NULL,
  `key` varchar(80) NOT NULL,
  `value` text NOT NULL,
  `updated_by` int(10) UNSIGNED DEFAULT NULL,
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `settings`
--

INSERT INTO `settings` (`id`, `key`, `value`, `updated_by`, `updated_at`) VALUES
(1, 'site_name', 'FinCircle', 5, '2026-11-24 16:12:26'),
(2, 'site_tagline', 'Track. Save. Share.', 5, '2026-11-23 15:49:31'),
(3, 'currency_symbol', '₹', NULL, '2026-11-23 11:02:56'),
(4, 'currency_code', 'INR', NULL, '2026-11-23 11:02:56'),
(5, 'default_feed_income_text', 'I earned {amount} today 🎉', 5, '2026-11-24 16:53:07'),
(6, 'default_feed_expense_text', 'I spent {amount} on {category}', 5, '2026-11-24 16:52:46'),
(7, 'feed_max_length', '500', 5, '2026-11-23 15:49:31'),
(8, 'feed_public_enabled', '1', NULL, '2026-11-23 11:02:56'),
(9, 'otp_expiry_minutes', '10', 5, '2026-11-23 15:49:31'),
(10, 'login_max_attempts', '5', 5, '2026-11-23 18:14:11'),
(11, 'login_lockout_minutes', '15', 5, '2026-11-23 15:49:31'),
(12, 'session_lifetime_minutes', '120', NULL, '2026-11-23 11:02:56');

-- --------------------------------------------------------

--
-- Table structure for table `ui_settings`
--

CREATE TABLE `ui_settings` (
  `id` int(11) NOT NULL,
  `setting_key` varchar(80) NOT NULL,
  `setting_value` text NOT NULL,
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `ui_settings`
--

INSERT INTO `ui_settings` (`id`, `setting_key`, `setting_value`, `updated_at`) VALUES
(1, 'dash_show_trend', '1', '2026-11-24 18:25:39'),
(2, 'dash_trend_months', '6', '2026-11-24 17:24:47'),
(3, 'dash_show_category', '1', '2026-11-24 18:31:09'),
(4, 'dash_show_recent', '1', '2026-11-24 18:31:09'),
(5, 'dash_recent_count', '8', '2026-11-24 17:24:47'),
(6, 'feed_posts_per_page', '20', '2026-11-24 17:24:47'),
(7, 'module_feed_enabled', '1', '2026-11-25 18:59:33'),
(8, 'module_dashboard_enabled', '1', '2026-11-25 18:59:33'),
(38, 'dash_card_order', 'income,expense,balance,savings', '2026-11-25 18:17:48'),
(39, 'dash_hidden_cards', '', '2026-11-25 18:17:48'),
(40, 'dash_chart_type', 'bar', '2026-11-25 18:31:22'),
(41, 'dash_show_actions', '1', '2026-11-25 18:17:48'),
(42, 'dash_exclude_cats', '', '2026-11-25 18:17:48'),
(43, 'feed_pinned_announcement', '', '2026-11-25 18:47:24'),
(44, 'feed_allowed_types', 'income,expense,manual', '2026-11-25 18:17:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(80) NOT NULL,
  `email` varchar(120) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `avatar_path` varchar(255) DEFAULT NULL,
  `role` enum('user','admin') NOT NULL DEFAULT 'user',
  `status` enum('active','suspended') NOT NULL DEFAULT 'active',
  `theme_pref` enum('light','dark') NOT NULL DEFAULT 'light',
  `last_login_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password_hash`, `avatar_path`, `role`, `status`, `theme_pref`, `last_login_at`, `created_at`, `updated_at`) VALUES
(1, 'Test User', 'test@local.test', '$2y$12$HqGW/G9qbGE.bTnwp3PjVeuVlK6S/VYB2CbKhil3l4e9pROI9MMgu', NULL, 'user', 'active', 'dark', '2026-11-26 09:29:18', '2026-11-23 11:18:55', '2026-11-26 09:29:18'),
(2, 'abc', 'abc@gmail.com', '$2y$12$/VxYwgSzERBv4n4rLvoEp.a4PDT1oF9PttoHgoysi2XZzp8rdPOyO', NULL, 'user', 'active', 'light', '2026-11-23 12:14:51', '2026-11-23 11:24:47', '2026-11-23 12:15:28'),
(4, 'Pradesha', 'pradesha3112@gmail.com', '$2y$12$xgq2HIUth80z0Jyp2OrcgOStNNJ02HvCFxawFumnzgpPBkn2FA206', 'avatars/u4_a0f54e2d3b39a85a.jpg', 'user', 'active', 'dark', '2026-11-23 18:16:22', '2026-11-23 12:37:21', '2026-11-23 18:16:22'),
(5, 'System Admin', 'admin@gmail.com', '$2y$10$gAKpC6IAlPZhYYHy.T3IG.9snb4HU58y70q/yrOM6XH5c5c4HG9p2', NULL, 'admin', 'active', 'dark', '2026-11-25 19:06:09', '2026-11-23 15:42:45', '2026-11-25 19:06:09');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_log_user` (`user_id`),
  ADD KEY `idx_log_action` (`action`),
  ADD KEY `idx_log_created` (`created_at`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_cat_type` (`type`),
  ADD KEY `idx_cat_user` (`user_id`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_com_user` (`user_id`),
  ADD KEY `idx_com_post` (`post_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_exp_cat` (`category_id`),
  ADD KEY `idx_exp_user_date` (`user_id`,`date`),
  ADD KEY `idx_exp_date` (`date`);

--
-- Indexes for table `form_fields`
--
ALTER TABLE `form_fields`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_module_key` (`module`,`field_key`);

--
-- Indexes for table `incomes`
--
ALTER TABLE `incomes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_inc_cat` (`category_id`),
  ADD KEY `idx_inc_user_date` (`user_id`,`date`),
  ADD KEY `idx_inc_date` (`date`);

--
-- Indexes for table `likes`
--
ALTER TABLE `likes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_like` (`post_id`,`user_id`),
  ADD KEY `fk_like_user` (`user_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_attempt_email_ip` (`email`,`ip`,`attempted_at`);

--
-- Indexes for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_otp_user_purpose` (`user_id`,`purpose`,`used`);

--
-- Indexes for table `posts`
--
ALTER TABLE `posts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_post_user` (`user_id`),
  ADD KEY `idx_post_vis` (`visibility`,`is_deleted`),
  ADD KEY `idx_post_created` (`created_at`);

--
-- Indexes for table `reports`
--
ALTER TABLE `reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_rep_post` (`post_id`),
  ADD KEY `fk_rep_user` (`reported_by`),
  ADD KEY `idx_rep_status` (`status`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_sess_user` (`user_id`);

--
-- Indexes for table `settings`
--
ALTER TABLE `settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `key` (`key`);

--
-- Indexes for table `ui_settings`
--
ALTER TABLE `ui_settings`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `setting_key` (`setting_key`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `idx_email` (`email`),
  ADD KEY `idx_role` (`role`),
  ADD KEY `idx_status` (`status`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=175;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `form_fields`
--
ALTER TABLE `form_fields`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `incomes`
--
ALTER TABLE `incomes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `likes`
--
ALTER TABLE `likes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `otp_codes`
--
ALTER TABLE `otp_codes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `posts`
--
ALTER TABLE `posts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `reports`
--
ALTER TABLE `reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `settings`
--
ALTER TABLE `settings`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=71;

--
-- AUTO_INCREMENT for table `ui_settings`
--
ALTER TABLE `ui_settings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=110;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `categories`
--
ALTER TABLE `categories`
  ADD CONSTRAINT `fk_cat_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `fk_com_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_com_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `expenses`
--
ALTER TABLE `expenses`
  ADD CONSTRAINT `fk_exp_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_exp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `incomes`
--
ALTER TABLE `incomes`
  ADD CONSTRAINT `fk_inc_cat` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `fk_inc_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `likes`
--
ALTER TABLE `likes`
  ADD CONSTRAINT `fk_like_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_like_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `otp_codes`
--
ALTER TABLE `otp_codes`
  ADD CONSTRAINT `fk_otp_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `posts`
--
ALTER TABLE `posts`
  ADD CONSTRAINT `fk_post_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `reports`
--
ALTER TABLE `reports`
  ADD CONSTRAINT `fk_rep_post` FOREIGN KEY (`post_id`) REFERENCES `posts` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `fk_rep_user` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `fk_sess_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
