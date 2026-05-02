-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 02, 2026 at 11:48 AM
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
-- Database: `database`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_credentials`
--

CREATE TABLE `admin_credentials` (
  `id` int(11) NOT NULL,
  `admin_email` varchar(100) NOT NULL,
  `admin_password` varchar(255) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_credentials`
--

INSERT INTO `admin_credentials` (`id`, `admin_email`, `admin_password`, `full_name`, `created_at`, `updated_at`) VALUES
(1, 'admin@company.com', 'Admin@123456', 'Administrator', '2026-04-22 12:42:37', '2026-04-22 12:42:37');

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `user_email` varchar(100) DEFAULT NULL,
  `action` varchar(50) NOT NULL,
  `timestamp` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('success','failed') NOT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `details` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `user_email`, `action`, `timestamp`, `status`, `ip_address`, `details`) VALUES
(1, 1, 'faithjuliana44@gmail.com', 'registration', '2026-04-22 11:27:58', 'success', '::1', 'New user registered'),
(2, 1, 'faithjuliana44@gmail.com', 'login_success', '2026-04-22 11:28:53', 'success', '::1', 'User logged in successfully'),
(3, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-22 11:29:08', 'success', '::1', 'User logged out'),
(4, 1, 'faithjuliana44@gmail.com', 'login_success', '2026-04-22 11:34:51', 'success', '::1', 'User logged in successfully'),
(5, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-22 11:41:37', 'success', '::1', 'User logged out'),
(6, 1, 'faithjuliana44@gmail.com', 'login_success', '2026-04-22 12:22:59', 'success', '::1', 'User logged in successfully as user'),
(7, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-22 12:23:24', 'success', '::1', 'User logged out'),
(8, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:36:47', 'failed', '::1', 'Admin not found'),
(9, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:43:48', 'failed', '::1', 'Invalid admin password'),
(10, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:43:58', 'failed', '::1', 'Invalid admin password'),
(11, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:44:28', 'failed', '::1', 'Invalid admin password'),
(12, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:46:28', 'failed', '::1', 'Invalid admin password'),
(13, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:46:33', 'failed', '::1', 'Invalid admin password'),
(14, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:47:15', 'failed', '::1', 'Invalid admin password'),
(15, NULL, 'dmin@company.com', 'login_failed', '2026-04-22 12:49:30', 'failed', '::1', 'Admin not found'),
(16, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:49:55', 'failed', '::1', 'Invalid admin password'),
(17, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:52:43', 'failed', '::1', 'Invalid admin password'),
(18, NULL, 'admin@company.com', 'login_failed', '2026-04-22 12:52:51', 'failed', '::1', 'Invalid admin password'),
(19, NULL, 'admin@gmail.com', 'login', '2026-04-24 08:22:16', 'failed', '::1', 'User not found'),
(20, NULL, 'admin@gmail.com', 'login', '2026-04-24 08:22:37', 'failed', '::1', 'User not found'),
(21, 2, 'admin@company.com', 'login', '2026-04-24 08:23:14', 'success', '::1', 'User logged in successfully'),
(22, 2, NULL, 'logout', '2026-04-24 08:25:45', 'success', '::1', 'User logged out'),
(23, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-24 08:25:57', 'success', '::1', 'User logged in successfully'),
(24, 1, 'faithjuliana44@gmail.com', 'update', '2026-04-24 08:26:38', 'success', '::1', 'Profile updated'),
(25, 1, 'faithjuliana44@gmail.com', 'leave_create', '2026-04-24 08:27:41', 'success', '::1', 'Leave request created'),
(26, 1, NULL, 'logout', '2026-04-24 08:27:48', 'success', '::1', 'User logged out'),
(27, NULL, 'admin@company.com', 'login', '2026-04-24 08:28:30', 'failed', '::1', 'Invalid password'),
(28, 2, 'admin@company.com', 'login', '2026-04-24 08:28:55', 'success', '::1', 'User logged in successfully'),
(29, 2, NULL, 'logout', '2026-04-24 08:29:19', 'success', '::1', 'User logged out'),
(30, NULL, 'cera@gmail.com', 'registration', '2026-04-24 08:52:39', 'success', '::1', 'New user registered'),
(31, NULL, 'cera@gmail.com', 'login', '2026-04-24 08:52:54', 'success', '::1', 'User logged in successfully'),
(32, NULL, 'cera@gmail.com', 'leave_create', '2026-04-24 08:53:33', 'success', '::1', 'Leave request created'),
(33, NULL, NULL, 'logout', '2026-04-24 08:53:42', 'success', '::1', 'User logged out'),
(34, 2, 'admin@company.com', 'login', '2026-04-24 08:54:01', 'success', '::1', 'User logged in successfully'),
(35, 2, NULL, 'logout', '2026-04-24 08:54:11', 'success', '::1', 'User logged out'),
(36, NULL, 'cera@gmail.com', 'login', '2026-04-24 08:54:22', 'success', '::1', 'User logged in successfully'),
(37, NULL, 'cera@gmail.com', 'leave_delete', '2026-04-24 08:54:27', 'success', '::1', 'Leave request deleted'),
(38, NULL, NULL, 'logout', '2026-04-24 08:54:31', 'success', '::1', 'User logged out'),
(39, 2, 'admin@company.com', 'login', '2026-04-24 08:54:44', 'success', '::1', 'User logged in successfully'),
(40, 2, NULL, 'logout', '2026-04-24 08:55:22', 'success', '::1', 'User logged out'),
(41, NULL, 'testing@gmail.com', 'login', '2026-04-24 08:55:37', 'failed', '::1', 'User not found'),
(42, 2, 'admin@company.com', 'login', '2026-04-24 08:56:10', 'success', '::1', 'User logged in successfully'),
(43, 2, 'admin@company.com', 'logout', '2026-04-24 09:09:34', 'success', '::1', 'User logged out'),
(44, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-24 09:09:51', 'success', '::1', 'User logged in successfully'),
(45, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-24 09:10:10', 'success', '::1', 'User logged out'),
(46, NULL, 'cera@gmail.com', 'login', '2026-04-24 09:10:21', 'success', '::1', 'User logged in successfully'),
(47, NULL, 'cera@gmail.com', 'logout', '2026-04-24 09:10:27', 'success', '::1', 'User logged out'),
(48, NULL, 'cera@gmail.com', 'login', '2026-04-24 09:10:42', 'success', '::1', 'User logged in successfully'),
(106, 3, 'cera@gmail.com', 'logout', '2026-04-24 09:33:24', 'success', '::1', 'User logged out'),
(107, 2, 'admin@company.com', 'login', '2026-04-24 09:33:43', 'success', '::1', 'User logged in successfully'),
(108, 2, 'admin@company.com', 'logout', '2026-04-24 09:35:43', 'success', '::1', 'User logged out'),
(109, NULL, 'cera@gmail.com', 'login', '2026-04-24 09:36:13', 'failed', '::1', 'User not found'),
(110, NULL, 'admin@company.com', 'login', '2026-04-24 09:36:36', 'failed', '::1', 'Invalid password'),
(111, 2, 'admin@company.com', 'login', '2026-04-24 09:36:44', 'success', '::1', 'User logged in successfully'),
(112, 2, 'admin@company.com', 'logout', '2026-04-24 09:39:21', 'success', '::1', 'User logged out'),
(113, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-24 09:39:36', 'success', '::1', 'User logged in successfully'),
(114, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-24 09:39:54', 'success', '::1', 'User logged out'),
(115, 4, 'cera@gmail.com', 'registration', '2026-04-24 09:45:31', 'success', '::1', 'New user registered'),
(116, 4, 'cera@gmail.com', 'login', '2026-04-24 09:45:41', 'success', '::1', 'User logged in successfully'),
(117, 4, 'cera@gmail.com', 'deletion', '2026-04-24 09:45:55', 'success', '::1', 'User account deleted'),
(118, 2, 'admin@company.com', 'login', '2026-04-24 09:46:24', 'success', '::1', 'User logged in successfully'),
(119, 2, 'admin@company.com', 'logout', '2026-04-24 09:49:19', 'success', '::1', 'User logged out'),
(120, 2, 'admin@company.com', 'login', '2026-04-24 09:49:38', 'success', '::1', 'User logged in successfully'),
(121, 2, 'admin@company.com', 'logout', '2026-04-24 09:56:26', 'success', '::1', 'User logged out'),
(122, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-24 09:56:40', 'success', '::1', 'User logged in successfully'),
(123, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-24 09:57:59', 'success', '::1', 'User logged out'),
(124, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-24 10:24:51', 'success', '::1', 'User logged in successfully'),
(125, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-25 07:54:20', 'success', '::1', 'User logged in successfully'),
(126, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-25 08:00:14', 'success', '::1', 'User logged out'),
(127, 2, 'admin@company.com', 'login', '2026-04-25 08:00:32', 'success', '::1', 'User logged in successfully'),
(128, 2, 'admin@company.com', 'logout', '2026-04-25 08:24:49', 'success', '::1', 'User logged out'),
(129, 1, 'faithjuliana44@gmail.com', 'login', '2026-04-25 08:24:59', 'success', '::1', 'User logged in successfully'),
(130, 1, 'faithjuliana44@gmail.com', 'leave_create', '2026-04-25 08:25:26', 'success', '::1', 'Leave request created'),
(131, 1, 'faithjuliana44@gmail.com', 'logout', '2026-04-25 08:25:37', 'success', '::1', 'User logged out'),
(132, 2, 'admin@company.com', 'login', '2026-04-25 08:25:58', 'success', '::1', 'User logged in successfully'),
(133, 2, 'admin@company.com', 'logout', '2026-04-25 08:43:36', 'success', '::1', 'User logged out'),
(134, 5, 'cera@gmail.com', 'registration', '2026-04-25 08:44:10', 'success', '::1', 'New user registered'),
(135, 5, 'cera@gmail.com', 'login', '2026-04-25 08:44:21', 'success', '::1', 'User logged in successfully'),
(136, 5, 'cera@gmail.com', 'leave_create', '2026-04-25 08:44:58', 'success', '::1', 'Leave request created'),
(137, 5, 'cera@gmail.com', 'logout', '2026-04-25 08:45:13', 'success', '::1', 'User logged out'),
(138, 2, 'admin@company.com', 'login', '2026-04-25 08:45:30', 'success', '::1', 'User logged in successfully'),
(139, 2, 'admin@company.com', 'logout', '2026-04-25 08:51:10', 'success', '::1', 'User logged out'),
(140, 5, 'cera@gmail.com', 'login', '2026-04-25 08:52:10', 'success', '::1', 'User logged in successfully'),
(141, 5, 'cera@gmail.com', 'logout', '2026-04-25 08:52:19', 'success', '::1', 'User logged out'),
(142, 6, 'jhad@gmail.com', 'registration', '2026-04-25 08:57:27', 'success', '::1', 'New user registered'),
(143, 7, 'avila@gmail.com', 'registration', '2026-04-25 08:58:59', 'success', '::1', 'New user registered'),
(144, 8, 'kevin@gmail.com', 'registration', '2026-04-25 09:01:01', 'success', '::1', 'New user registered'),
(145, 9, 'estoy@gmail.com', 'registration', '2026-04-25 09:02:17', 'success', '::1', 'New user registered'),
(146, 2, 'admin@company.com', 'login', '2026-04-25 09:02:40', 'success', '::1', 'User logged in successfully'),
(147, 2, 'admin@company.com', 'update', '2026-04-25 09:04:40', 'success', '::1', 'Profile updated'),
(148, 2, 'admin@company.com', 'login', '2026-05-02 08:24:03', 'success', '::1', 'User logged in successfully'),
(149, 2, 'admin@company.com', 'update', '2026-05-02 08:24:55', 'success', '::1', 'Profile updated'),
(150, 2, 'admin@company.com', 'logout', '2026-05-02 08:25:32', 'success', '::1', 'User logged out'),
(151, NULL, 'faithjuliana44@gmail.com', 'login', '2026-05-02 08:26:10', 'failed', '::1', 'Invalid password'),
(152, NULL, 'faithjuliana44@gmail.com', 'login', '2026-05-02 08:26:20', 'failed', '::1', 'Invalid password'),
(153, 2, 'admin@company.com', 'login', '2026-05-02 08:44:41', 'success', '::1', 'User logged in successfully'),
(154, 2, 'admin@company.com', 'logout', '2026-05-02 08:46:11', 'success', '::1', 'User logged out'),
(155, NULL, 'avila@gmail.com', 'login', '2026-05-02 08:46:27', 'failed', '::1', 'Invalid password'),
(156, 7, 'avila@gmail.com', 'login', '2026-05-02 08:46:38', 'success', '::1', 'User logged in successfully'),
(157, 7, 'avila@gmail.com', 'logout', '2026-05-02 08:47:05', 'success', '::1', 'User logged out'),
(158, NULL, 'faithjuliana44@gmail.com', 'login', '2026-05-02 09:01:17', 'failed', '::1', 'Invalid password'),
(159, 1, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:01:26', 'success', '::1', 'Forgot password: verification step started'),
(160, 1, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:02:05', 'failed', '::1', 'Invalid security answer'),
(161, 1, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:02:42', 'failed', '::1', 'Invalid security answer'),
(162, 1, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:03:49', 'failed', '::1', 'Invalid security answer'),
(163, 1, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:04:57', 'failed', '::1', 'Invalid security answer'),
(164, NULL, 'faithjuliana44@gmail.com', 'registration', '2026-05-02 09:08:11', 'failed', '::1', 'User already exists'),
(165, 10, 'faithjuliana44@gmail.com', 'registration', '2026-05-02 09:10:47', 'success', '::1', 'New user registered'),
(166, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:11:07', 'success', '::1', 'Forgot password: verification step started'),
(167, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:11:30', 'success', '::1', 'Password changed via forgot password'),
(168, NULL, 'faithjuliana44@gmail.com', 'login', '2026-05-02 09:18:49', 'failed', '::1', 'Invalid password'),
(169, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:19:13', 'failed', '::1', 'Email send failed'),
(170, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:19:21', 'failed', '::1', 'Email send failed'),
(171, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:19:28', 'failed', '::1', 'Email send failed'),
(172, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:19:34', 'failed', '::1', 'Email send failed'),
(173, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:23:22', 'success', '::1', 'Reset link delivered via log'),
(174, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:26:33', 'success', '::1', 'Forgot password: verification step started'),
(175, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:32:22', 'success', '::1', 'Verification sent via log'),
(176, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:35:16', 'success', '::1', 'Verification sent via fallback'),
(177, 10, 'faithjuliana44@gmail.com', 'password_reset', '2026-05-02 09:36:42', 'success', '::1', 'Forgot password: verification step started'),
(178, 10, 'faithjuliana44@gmail.com', 'login', '2026-05-02 09:37:13', 'success', '::1', 'User logged in successfully'),
(179, 10, 'faithjuliana44@gmail.com', 'logout', '2026-05-02 09:37:40', 'success', '::1', 'User logged out'),
(180, NULL, 'avila@gmail.com', 'login', '2026-05-02 09:38:24', 'failed', '::1', 'Invalid password'),
(181, 7, 'avila@gmail.com', 'login', '2026-05-02 09:38:30', 'success', '::1', 'User logged in successfully'),
(182, 7, 'avila@gmail.com', 'update', '2026-05-02 09:38:50', 'success', '::1', 'Profile updated'),
(183, 7, 'avila@gmail.com', 'logout', '2026-05-02 09:39:03', 'success', '::1', 'User logged out'),
(184, 2, 'admin@company.com', 'login', '2026-05-02 09:39:22', 'success', '::1', 'User logged in successfully'),
(185, 2, 'admin@company.com', 'logout', '2026-05-02 09:44:54', 'success', '::1', 'User logged out'),
(186, 10, 'faithjuliana44@gmail.com', 'login', '2026-05-02 09:45:09', 'success', '::1', 'User logged in successfully'),
(187, 10, 'faithjuliana44@gmail.com', 'leave_create', '2026-05-02 09:45:40', 'success', '::1', 'Leave request created'),
(188, 10, 'faithjuliana44@gmail.com', 'logout', '2026-05-02 09:45:49', 'success', '::1', 'User logged out'),
(189, 7, 'avila@gmail.com', 'login', '2026-05-02 09:46:04', 'success', '::1', 'User logged in successfully'),
(190, 7, 'avila@gmail.com', 'leave_create', '2026-05-02 09:46:31', 'success', '::1', 'Leave request created'),
(191, 7, 'avila@gmail.com', 'logout', '2026-05-02 09:46:42', 'success', '::1', 'User logged out'),
(192, 7, 'avila@gmail.com', 'password_reset', '2026-05-02 09:47:10', 'success', '::1', 'Forgot password: verification step started');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `leave_type` enum('sick','vacation','personal','emergency','other') NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `admin_comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `user_id`, `leave_type`, `start_date`, `end_date`, `reason`, `status`, `admin_comment`, `created_at`, `updated_at`) VALUES
(4, 5, 'personal', '2026-05-01', '2026-05-09', 'dhkehfiwej ohohljo', 'approved', '', '2026-04-25 08:44:58', '2026-04-25 08:45:44'),
(5, 10, 'vacation', '2026-05-02', '2026-05-30', 'drhyjry  tjeuedhg', 'pending', NULL, '2026-05-02 09:45:40', '2026-05-02 09:45:40'),
(6, 7, 'sick', '2026-05-08', '2026-05-31', 'ereybuyin jkukt', 'pending', NULL, '2026-05-02 09:46:31', '2026-05-02 09:46:31');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact_number` text NOT NULL,
  `address` text NOT NULL,
  `birthdate` text NOT NULL,
  `security_question` varchar(255) NOT NULL,
  `security_answer` varchar(255) NOT NULL,
  `role` enum('user','admin') DEFAULT 'user',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `password_reset_token` varchar(64) DEFAULT NULL,
  `password_reset_expires` datetime DEFAULT NULL,
  `password_reset_otp_hash` varchar(64) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `email`, `password`, `contact_number`, `address`, `birthdate`, `security_question`, `security_answer`, `role`, `created_at`, `updated_at`, `password_reset_token`, `password_reset_expires`, `password_reset_otp_hash`) VALUES
(2, 'Administrator', 'admin@company.com', '$2y$10$kuUds2XSjaGNkwPwiA6Xtu9VrwV8fL8rY7pOo/g/EYJY5tASJsGce', '0e38bb83d33b59bb77d91595adca52ef:4wygyE1Cn/KkJqeE6Wr3rg==', '188577243521bbc1127bf5b7caa1c07f:webuKPk+LRYPUwo4c0/Ugw==', 'fcb6852a11b903c128a4d9a42a0402bf:a8gHkOIEkNF8R2iOA9twdA==', '', '', 'admin', '2026-04-24 08:21:48', '2026-05-02 08:24:55', NULL, NULL, NULL),
(5, 'Sofia Cera', 'cera@gmail.com', '$2y$10$TTEMu3267.3s0n8LUGcNJ.7fJy6lMIlTz/CENX4QbWmcRbEQsv3di', 'abd237c16960f6b9befa3e5cc509fe5e:gl5aikX8Z40pRjJFJ2ljdw==', 'bf2a7dbd0b0318be0939962eb982eb2a:ciEr+drKRHMeqBfRs/YU2Q==', '1a311de76d2f885747112055414d85d7:qC6LmMuePD0+SIx7KkbFQA==', 'What was your first pet&#039;s name?', '$2y$10$pBEYEMm8R0pzE1mwse30ReROskZlxGvUOyYi4ND397sVWrc6ppHtO', 'user', '2026-04-25 08:44:10', '2026-04-25 08:44:10', NULL, NULL, NULL),
(6, 'Jhad Magbojos', 'jhad@gmail.com', '$2y$10$jrcl0UapXkJOrwHvfIOT0.DAX1IeqUWUySO5j69DQC4TPdKwX.5by', 'f0f18bea8c1eca97b9574db6b5d42fcc:mFcHjuzRMUa05kHwrRRfMg==', 'fe47317c715e5c68c35f988496583f46:icccVndzAXMO8g9CoJ7k0A==', '0bf924695434a203f156d0ce1590d4ad:DQVvHedLzxWc7gdK4p5NFg==', 'What was your first pet&#039;s name?', '$2y$10$hf4jTMmAk517r0F5sTwT9eduq/rccglnTpQ/y1NPMVMN.fsarDNl.', 'user', '2026-04-25 08:57:27', '2026-04-25 08:57:27', NULL, NULL, NULL),
(7, 'Anjeleca Avila', 'avila@gmail.com', '$2y$10$Z7dSyok0psfHwryk..2Ko.KVq.AyuFJQvTHruI9yLFik59UVaN7q6', 'f1a0e1b62d3498c6616e355e6b286cd1:NERRUK3qC7MzPf6mfHmBRw==', '8e518c57085ddb61a18e3c23972da78f:35c4IoLwPypF3xZrc3LPzQ==', '31e4543f824da9437e8b5b26d59281db:I3p4WUaISzo/MWkkfON30w==', 'What was your first pet&#039;s name?', '$2y$10$vtyfub0kE1G7iZeJkd7fx.DnJuFGaNFEbWVeOf3bb9OlzJ3rC/.fa', 'user', '2026-04-25 08:58:59', '2026-05-02 09:38:50', NULL, NULL, NULL),
(8, 'Kevin Balquin', 'kevin@gmail.com', '$2y$10$o8cJn6ERK6g9pB71yGc3Sucok0dZjjwbOCFHfsprZfPY/K9xaBZZC', 'e8769b233be54169cbf7ce74de434a08:8XnGHq8S+IYn2Va5v04Xfg==', '4399b8dd6a2f5e79429a849c0b874b68:blMznGbQmTvAjtt4VRWBjA==', '7e515451a223e3685bdd07ed4f03f967:+m5xvyXfvjzt7X/ywYXTaA==', 'What was your first pet&#039;s name?', '$2y$10$uVDQRM/DbcG8uRrcY1VNReYdo0CpQPEGagJQM2236WurXtWHtu83G', 'user', '2026-04-25 09:01:01', '2026-04-25 09:01:01', NULL, NULL, NULL),
(9, 'John Carlo Estoy', 'estoy@gmail.com', '$2y$10$nBlXu/GvMVSoUpDrTxhhl.XCe79REPLN6L6K/C021QfN6SWHz4iWi', '1af062afb13154e3033306f1e08a11ec:WtrHap3gNIjkmuAXlCNWHg==', '043d3dad09a4a4ae1127d67c06fe95ba:PB3hLcY2sQ16oeFzbTZ1ZQ==', 'f0d7216f2800fc45da3e90a42f3c7d14:ICU5grSOFadgLdK/BoyS4Q==', 'What was your first pet&#039;s name?', '$2y$10$EiI9vA6lGX1k06uhYGoUC.fRPMArfjborzfb8cwODBhpEL0O/AUya', 'user', '2026-04-25 09:02:17', '2026-04-25 09:02:17', NULL, NULL, NULL),
(10, 'Faith Juliana Lema', 'faithjuliana44@gmail.com', '$2y$10$hdL2xwBOr4CYuXetuW6En.UPRfrVUE1vK4GYq/RidaFO8Tth20i72', 'c9e0ab7d8740c7385ee64a3bafa6ac17:qQe3y9mnOy9m0JX3Nwr3eQ==', 'e2dcfb0bcd3df3d2caa72a2315614590:B18M3SV3q1lWkfHLzKIxsA==', '1e76f265fab67aaee8219eefa358745b:qKysXZnA4S65yBXQfiwSaw==', 'What was your first pet&#039;s name?', '$2y$10$I8LjfUgQgfxHVQQPu7x4QeAtNghM8vLtO2v7GaqlSGczMZnnVLwn6', 'user', '2026-05-02 09:10:47', '2026-05-02 09:35:14', '5162bf11426057d63b146c07e3021a1dc9a62c7047673a2dbd1686d3d0a81e77', '2026-05-02 18:35:14', '454a620d83b0914af37578656a7db5c5b729ab248da10cefdff5495351bed007');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `admin_email` (`admin_email`);

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_credentials`
--
ALTER TABLE `admin_credentials`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=193;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD CONSTRAINT `leave_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
