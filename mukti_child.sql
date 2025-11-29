-- phpMyAdmin SQL Dump
-- version 5.0.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2025 at 02:59 AM
-- Server version: 10.4.11-MariaDB
-- PHP Version: 7.4.1

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `mukti_child`
--

-- --------------------------------------------------------

--
-- Table structure for table `academic_sessions`
--

CREATE TABLE `academic_sessions` (
  `id` int(11) NOT NULL,
  `session_name` varchar(20) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `is_active` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `academic_sessions`
--

INSERT INTO `academic_sessions` (`id`, `session_name`, `start_date`, `end_date`, `is_active`, `created_at`) VALUES
(1, '2025-2026', '2025-04-01', '2026-01-31', 1, '2025-11-19 16:59:03'),
(2, '2024-2025', '2024-04-01', '2025-01-31', 0, '2025-11-19 16:59:03'),
(3, '2026-2027', '2026-04-01', '2027-01-31', 0, '2025-11-19 16:59:03');

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `activity` text NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `user_id`, `activity`, `ip_address`, `created_at`) VALUES
(1, 1, 'OTP sent to superadmin', '::1', '2025-11-19 17:24:27'),
(2, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-19 17:25:17'),
(3, 1, 'Changed session to 2024-2025', '::1', '2025-11-19 17:26:57'),
(4, 1, 'Changed session to 2026-2027', '::1', '2025-11-19 17:27:04'),
(5, 1, 'Changed session to 2025-2026', '::1', '2025-11-19 17:27:08'),
(6, 1, 'User logged out', '::1', '2025-11-19 18:37:00'),
(7, NULL, 'OTP sent to superadmin', '::1', '2025-11-20 01:37:09'),
(8, NULL, 'OTP sent to superadmin', '::1', '2025-11-20 01:37:16'),
(9, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-20 01:37:39'),
(10, 1, 'User logged out', '::1', '2025-11-20 01:37:42'),
(11, NULL, 'OTP sent to superadmin', '::1', '2025-11-20 01:37:55'),
(12, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-20 01:38:23'),
(13, 1, 'User logged out', '::1', '2025-11-21 18:36:46'),
(14, NULL, 'OTP sent to superadmin', '::1', '2025-11-22 12:13:35'),
(15, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-22 12:14:02'),
(16, 1, 'User logged out', '::1', '2025-11-23 14:37:32'),
(17, NULL, 'OTP sent to superadmin', '::1', '2025-11-23 14:39:22'),
(18, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-23 14:39:54'),
(19, 1, 'User logged out', '::1', '2025-11-23 14:39:57'),
(20, NULL, 'OTP sent to superadmin', '::1', '2025-11-23 14:40:18'),
(21, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-23 14:43:11'),
(22, 1, 'Changed session to 2024-2025', '::1', '2025-11-23 14:43:29'),
(23, 1, 'Changed session to 2026-2027', '::1', '2025-11-23 14:43:32'),
(24, 1, 'User logged out', '::1', '2025-11-23 14:47:54'),
(25, NULL, 'OTP sent to superadmin', '::1', '2025-11-27 02:09:52'),
(26, NULL, 'OTP sent to superadmin', '::1', '2025-11-27 02:10:07'),
(27, NULL, 'OTP sent to superadmin', '::1', '2025-11-27 02:10:16'),
(28, NULL, 'OTP sent to superadmin', '::1', '2025-11-27 02:10:23'),
(29, NULL, 'OTP sent to superadmin', '::1', '2025-11-27 02:11:40'),
(30, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-27 02:11:51'),
(31, 1, 'User logged out', '::1', '2025-11-27 02:12:17'),
(32, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:10:02'),
(33, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:10:08'),
(34, NULL, 'OTP sent to superadmin (Resend)', '::1', '2025-11-28 02:11:07'),
(35, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:11:12'),
(36, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-28 02:11:45'),
(37, 1, 'User logged out manually', '::1', '2025-11-28 02:12:50'),
(38, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:13:49'),
(39, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:13:54'),
(40, NULL, 'OTP sent to superadmin (Resend)', '::1', '2025-11-28 02:14:51'),
(41, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:14:56'),
(42, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-28 02:15:18'),
(43, 1, 'Changed session to 2025-2026', '::1', '2025-11-28 02:15:36'),
(44, 1, 'Changed session to 2026-2027', '::1', '2025-11-28 02:15:41'),
(45, 1, 'Changed session to 2024-2025', '::1', '2025-11-28 02:15:44'),
(46, 1, 'Changed session to 2025-2026', '::1', '2025-11-28 02:15:47'),
(47, 1, 'User logged out manually', '::1', '2025-11-28 02:18:51'),
(48, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:18:58'),
(49, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:19:03'),
(50, NULL, 'OTP sent to superadmin (Resend)', '::1', '2025-11-28 02:19:38'),
(51, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:19:43'),
(52, NULL, 'OTP sent to superadmin (Resend)', '::1', '2025-11-28 02:21:25'),
(53, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 02:21:30'),
(54, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-28 02:22:06'),
(55, 1, 'Auto logout due to inactivity', '::1', '2025-11-28 21:36:14'),
(56, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 21:36:26'),
(57, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 21:36:34'),
(58, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-28 21:36:55'),
(59, 1, 'User logged out manually', '::1', '2025-11-28 21:54:15'),
(60, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 21:54:20'),
(61, NULL, 'OTP sent to superadmin', '::1', '2025-11-28 21:54:28'),
(62, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-28 21:54:43'),
(63, 1, 'User logged out manually', '::1', '2025-11-29 00:59:00'),
(64, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 00:59:16'),
(65, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 00:59:22'),
(66, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-29 00:59:43'),
(67, 1, 'Auto logout due to inactivity', '::1', '2025-11-29 02:18:31'),
(68, NULL, 'Unauthorized access attempt to list.php', '::1', '2025-11-29 02:18:43'),
(69, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 02:19:08'),
(70, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 02:19:16'),
(71, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 02:19:16'),
(72, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 02:19:22'),
(73, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-29 02:19:51'),
(74, 1, 'Auto logout due to inactivity', '::1', '2025-11-29 16:33:04'),
(75, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:35:42'),
(76, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:35:50'),
(77, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:35:50'),
(78, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:35:56'),
(79, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:35:56'),
(80, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:03'),
(81, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:04'),
(82, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:09'),
(83, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:09'),
(84, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:15'),
(85, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:15'),
(86, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:21'),
(87, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:21'),
(88, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:28'),
(89, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:28'),
(90, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:34'),
(91, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:34'),
(92, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:36:40'),
(93, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-29 16:37:01'),
(94, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:41:24'),
(95, NULL, 'OTP sent to superadmin', '::1', '2025-11-29 16:41:30'),
(96, 1, 'Login successful for superadmin via OTP', '::1', '2025-11-29 16:41:49'),
(97, 1, 'Auto logout due to inactivity', '::1', '2025-11-30 01:42:11'),
(98, 1, 'Auto logout due to inactivity', '::1', '2025-11-30 01:46:06');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` bigint(20) NOT NULL,
  `username` varchar(50) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `attempts` int(11) DEFAULT 0,
  `last_attempt` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `otp_logs`
--

CREATE TABLE `otp_logs` (
  `id` bigint(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `otp_code` varchar(6) NOT NULL,
  `expires_at` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `otp_logs`
--

INSERT INTO `otp_logs` (`id`, `username`, `otp_code`, `expires_at`, `used`, `created_at`) VALUES
(1, 'superadmin', '223079', '2025-11-19 17:29:22', 1, '2025-11-19 17:24:22'),
(3, 'superadmin', '933031', '2025-11-20 01:42:09', 1, '2025-11-20 01:37:09'),
(4, 'superadmin', '637106', '2025-11-20 01:42:49', 1, '2025-11-20 01:37:49'),
(5, 'superadmin', '093338', '2025-11-22 12:18:29', 1, '2025-11-22 12:13:29'),
(6, 'superadmin', '770230', '2025-11-23 14:44:14', 1, '2025-11-23 14:39:14'),
(7, 'superadmin', '702790', '2025-11-23 14:45:11', 1, '2025-11-23 14:40:11'),
(13, 'superadmin', '753777', '2025-11-27 02:15:16', 1, '2025-11-27 02:10:16'),
(16, 'superadmin', '178175', '2025-11-28 02:16:07', 1, '2025-11-28 02:11:07'),
(18, 'superadmin', '636579', '2025-11-28 02:19:51', 1, '2025-11-28 02:14:51'),
(21, 'superadmin', '184404', '2025-11-28 02:26:25', 1, '2025-11-28 02:21:25'),
(22, 'superadmin', '239900', '2025-11-28 21:41:26', 1, '2025-11-28 21:36:26'),
(23, 'superadmin', '921130', '2025-11-28 21:59:20', 1, '2025-11-28 21:54:20'),
(24, 'superadmin', '357019', '2025-11-29 01:04:16', 1, '2025-11-29 00:59:16'),
(26, 'superadmin', '008484', '2025-11-29 02:24:16', 1, '2025-11-29 02:19:16'),
(35, 'superadmin', '343005', '2025-11-29 16:41:34', 1, '2025-11-29 16:36:34'),
(36, 'superadmin', '954276', '2025-11-29 16:46:24', 1, '2025-11-29 16:41:24');

-- --------------------------------------------------------

--
-- Table structure for table `otp_requests`
--

CREATE TABLE `otp_requests` (
  `id` bigint(20) NOT NULL,
  `username` varchar(50) NOT NULL,
  `ip_address` varchar(45) NOT NULL,
  `request_count` int(11) DEFAULT 1,
  `first_request` datetime DEFAULT current_timestamp(),
  `last_request` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `role` enum('super_admin','project_coordinator','field_supervisor','session_facilitator') NOT NULL,
  `zone_id` int(11) DEFAULT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `username`, `email`, `role`, `zone_id`, `status`, `created_at`) VALUES
(1, 'Super Admin', 'superadmin', 'tapan.das@muktiweb.org', 'super_admin', NULL, 'active', '2025-11-19 16:59:03');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_attempt` (`username`,`ip_address`);

--
-- Indexes for table `otp_logs`
--
ALTER TABLE `otp_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_username` (`username`);

--
-- Indexes for table `otp_requests`
--
ALTER TABLE `otp_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uniq_user_ip` (`username`,`ip_address`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `academic_sessions`
--
ALTER TABLE `academic_sessions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=99;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `otp_logs`
--
ALTER TABLE `otp_logs`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `otp_requests`
--
ALTER TABLE `otp_requests`
  MODIFY `id` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
