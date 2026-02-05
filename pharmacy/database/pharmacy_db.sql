-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 27, 2026 at 07:37 PM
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
-- Database: `pharmacy_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_logs`
--

CREATE TABLE `audit_logs` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `action` varchar(255) NOT NULL,
  `module` varchar(100) NOT NULL,
  `description` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `user_id`, `action`, `module`, `description`, `ip_address`, `created_at`) VALUES
(1, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 09:58:22'),
(2, 3, 'CREATE', 'USER', 'Created user: mohamedcabdu2@gmail.com', '::1', '2026-01-19 10:12:04'),
(3, 3, 'CREATE', 'CATEGORY', 'Created category: Antibiotics', '::1', '2026-01-19 10:12:59'),
(4, 3, 'CREATE', 'MEDICINE', 'Added new medicine: Amoxicillin', '::1', '2026-01-19 10:14:36'),
(5, 3, 'CREATE', 'SUPPLIER', 'Registered new supplier: kulan', '::1', '2026-01-19 10:16:10'),
(6, 3, 'UPDATE', 'CATEGORY', 'Updated category ID: 1 to Antibiotics', '::1', '2026-01-19 10:16:24'),
(7, 3, 'ADD_STOCK', 'INVENTORY', 'Added 15 units to Medicine ID: 1', '::1', '2026-01-19 10:17:11'),
(8, 3, 'UPDATE', 'SUPPLIER', 'Updated supplier ID: 1', '::1', '2026-01-19 10:19:41'),
(9, 3, 'CREATE', 'SUPPLIER', 'Registered new supplier: kulan', '::1', '2026-01-19 10:19:54'),
(10, 3, 'DELETE', 'SUPPLIER', 'Deleted supplier ID: 2', '::1', '2026-01-19 10:20:53'),
(11, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:23:34'),
(12, 4, 'CREATE', 'USER', 'Created user: mustaf@gmail.com', '::1', '2026-01-19 10:25:01'),
(13, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 10:25:07'),
(14, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:25:12'),
(15, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 10:25:58'),
(16, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:26:01'),
(17, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-83DC, Total: $40.00', '::1', '2026-01-19 10:29:40'),
(18, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-DD0A, Total: $9.80', '::1', '2026-01-19 10:30:24'),
(19, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 10:31:03'),
(20, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:31:21'),
(21, 3, 'CREATE', 'MEDICINE', 'Added new medicine: kulan', '::1', '2026-01-19 10:33:30'),
(22, 3, 'DELETE', 'MEDICINE', 'Deleted medicine ID: 2', '::1', '2026-01-19 10:33:38'),
(23, 3, 'CREATE', 'USER', 'Created user: mohamed@gmail.com', '::1', '2026-01-19 10:34:49'),
(24, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 10:34:53'),
(25, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:35:03'),
(26, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 10:35:49'),
(27, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 10:35:57'),
(28, 4, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 1', '::1', '2026-01-19 10:37:37'),
(29, 3, 'DELETE', 'CATEGORY', 'Deleted category ID: 3', '::1', '2026-01-19 10:46:37'),
(30, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-637C, Total: $20.00', '::1', '2026-01-19 12:20:22'),
(31, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:22:31'),
(32, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:22:35'),
(33, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:23:12'),
(34, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:23:26'),
(35, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:24:18'),
(36, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:24:19'),
(37, 3, 'ADD_STOCK', 'INVENTORY', 'Added 100 units to Medicine ID: 20', '::1', '2026-01-19 12:36:03'),
(38, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:36:41'),
(39, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:36:56'),
(40, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:37:23'),
(41, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:37:25'),
(42, 3, 'ADD_STOCK', 'INVENTORY', 'Added 10 units to Medicine ID: 21', '::1', '2026-01-19 12:38:29'),
(43, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-321B, Total: $4.50', '::1', '2026-01-19 12:38:46'),
(44, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 20 (Stock set to: 250)', '::1', '2026-01-19 12:44:47'),
(45, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 20 (Stock set to: 12)', '::1', '2026-01-19 12:45:56'),
(46, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-2BE3, Total: $3.20', '::1', '2026-01-19 12:49:11'),
(47, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 12:49:54'),
(48, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 12:58:18'),
(49, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:00:06'),
(50, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 13:00:14'),
(51, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:00:26'),
(52, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 13:00:30'),
(53, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:00:35'),
(54, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:00:37'),
(55, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:00:37'),
(56, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 13:11:49'),
(57, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260119-960C, Total: $1.50', '::1', '2026-01-19 13:12:50'),
(58, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260119-E629, Total: $15.70', '::1', '2026-01-19 13:13:50'),
(59, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 13:15:02'),
(60, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 15:08:55'),
(61, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 15:09:14'),
(62, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 15:09:18'),
(63, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 15:12:29'),
(64, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 15:12:40'),
(65, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-9994, Total: $49.50', '::1', '2026-01-19 15:12:54'),
(66, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-B8C1, Total: $9.00', '::1', '2026-01-19 15:13:24'),
(67, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 15:13:33'),
(68, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 15:13:35'),
(69, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-142A, Total: $31.50', '::1', '2026-01-19 15:46:17'),
(70, 3, 'CREATE', 'MEDICINE', 'Added new medicine: pandol with stock: 14', '::1', '2026-01-19 15:57:50'),
(71, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-0D66, Total: $280.00', '::1', '2026-01-19 15:58:23'),
(72, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 27 (Stock set to: 21)', '::1', '2026-01-19 16:06:28'),
(73, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 1 (Stock set to: 33)', '::1', '2026-01-19 16:11:07'),
(74, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-7A8C, Total: $32.00', '::1', '2026-01-19 16:11:39'),
(75, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 20 (Stock set to: 23)', '::1', '2026-01-19 16:12:18'),
(76, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 16:14:20'),
(77, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 16:14:50'),
(78, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:25:49'),
(79, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:25:59'),
(80, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:26:13'),
(81, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-D333, Total: $88.70', '::1', '2026-01-19 17:26:49'),
(82, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-294B, Total: $380.00', '::1', '2026-01-19 17:28:52'),
(83, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-5129, Total: $281.70', '::1', '2026-01-19 17:29:57'),
(84, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:30:21'),
(85, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:30:23'),
(86, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 25 (Stock set to: 37)', '::1', '2026-01-19 17:30:42'),
(87, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:32:35'),
(88, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:32:37'),
(89, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:32:50'),
(90, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 27 (Stock set to: 46)', '::1', '2026-01-19 17:33:11'),
(91, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 24 (Stock set to: 139)', '::1', '2026-01-19 17:33:25'),
(92, 3, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 23 (Stock set to: 298)', '::1', '2026-01-19 17:33:39'),
(93, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:33:50'),
(94, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:34:02'),
(95, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:34:53'),
(96, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:34:55'),
(97, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:35:40'),
(98, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:35:46'),
(99, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-4E08, Total: $12,200.00', '::1', '2026-01-19 17:36:28'),
(100, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-0E32, Total: $17,300.00', '::1', '2026-01-19 17:37:29'),
(101, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:37:35'),
(102, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:37:55'),
(103, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 17:38:20'),
(104, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 17:38:22'),
(105, 3, 'CREATE', 'SUPPLIER', 'Registered new supplier: Abuubakarsadiiq Pharmaceutical', '::1', '2026-01-19 17:46:49'),
(106, 3, 'ADD_STOCK', 'INVENTORY', 'Added 8 units to Medicine ID: 20', '::1', '2026-01-19 17:53:19'),
(107, 3, 'DELETE', 'MEDICINE', 'Archived (soft-deleted) medicine ID: 1', '::1', '2026-01-19 17:55:47'),
(108, 3, 'DELETE', 'MEDICINE', 'Archived (soft-deleted) medicine ID: 23', '::1', '2026-01-19 17:56:01'),
(109, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:05:46'),
(110, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:06:11'),
(111, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:12:04'),
(112, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:12:21'),
(113, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:13:41'),
(114, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:13:43'),
(115, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:22:47'),
(116, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:22:53'),
(117, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-C4C7, Total: $3.20', '::1', '2026-01-19 18:23:13'),
(118, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:23:38'),
(119, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:23:40'),
(120, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:28:19'),
(121, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:28:27'),
(122, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-3DE3, Total: $3.20', '::1', '2026-01-19 18:29:00'),
(123, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:29:23'),
(124, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:29:32'),
(125, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:33:30'),
(126, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:33:33'),
(127, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:56:31'),
(128, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:56:35'),
(129, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 18:56:48'),
(130, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 18:56:50'),
(131, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:07:06'),
(132, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:07:08'),
(133, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:07:14'),
(134, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:07:22'),
(135, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:15:19'),
(136, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:15:21'),
(137, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-D0D9, Total: $20.00', '::1', '2026-01-19 19:29:47'),
(138, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:39:51'),
(139, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:39:56'),
(140, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260119-7204, Total: $20.00', '::1', '2026-01-19 19:43:26'),
(141, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:43:59'),
(142, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:44:06'),
(143, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 19:44:19'),
(144, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:44:21'),
(145, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-B6B6, Total: $50.00', '::1', '2026-01-19 19:46:27'),
(146, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-7F3B, Total: $137.00', '::1', '2026-01-19 19:47:41'),
(147, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 19:51:55'),
(148, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-07D7, Total: $53.20', '::1', '2026-01-19 19:53:39'),
(149, 3, 'STATUS', 'USER', 'Changed status of user ID: 5 to inactive', '::1', '2026-01-19 20:03:10'),
(150, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 20:03:17'),
(151, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 20:03:37'),
(152, 3, 'STATUS', 'USER', 'Changed status of user ID: 5 to active', '::1', '2026-01-19 20:03:44'),
(153, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 20:03:48'),
(154, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 20:03:55'),
(155, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 20:04:21'),
(156, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 20:04:23'),
(157, 3, 'UPDATE', 'USER', 'Updated user ID: 3', '::1', '2026-01-19 20:09:08'),
(158, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-19 20:09:21'),
(159, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-19 20:09:30'),
(160, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260119-DFDD, Total: $50.00', '::1', '2026-01-19 20:17:07'),
(161, 3, 'UPDATE', 'PROFILE', 'Updated own profile', '::1', '2026-01-19 20:21:22'),
(162, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 10:23:36'),
(163, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 10:44:57'),
(164, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 10:45:10'),
(165, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 10:45:30'),
(166, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 10:45:38'),
(167, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 15 (Qty change: 10)', '::1', '2026-01-20 10:46:07'),
(168, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 15 (Qty change: 0)', '::1', '2026-01-20 10:46:21'),
(169, 4, 'DELETE', 'BATCH', 'Deleted batch ID: 14 (DEFAULT-BATCH)', '::1', '2026-01-20 10:46:51'),
(170, 4, 'DELETE', 'BATCH', 'Deleted batch ID: 15 (DEFAULT-BATCH)', '::1', '2026-01-20 10:46:59'),
(171, 4, 'DELETE', 'BATCH', 'Deleted batch ID: 13 (DEFAULT-BATCH)', '::1', '2026-01-20 10:47:03'),
(172, 4, 'DELETE', 'BATCH', 'Deleted batch ID: 2 (12)', '::1', '2026-01-20 10:47:10'),
(173, 4, 'UPDATE', 'MEDICINE', 'Updated medicine ID: 20 (Stock set to: 70)', '::1', '2026-01-20 10:47:26'),
(174, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-86F5, Total: $51.80', '::1', '2026-01-20 10:47:56'),
(175, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 10:50:07'),
(176, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 10:50:18'),
(177, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260120-404B, Total: $89.30', '::1', '2026-01-20 10:50:48'),
(178, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 10:53:01'),
(179, 3, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 10:56:23'),
(180, 3, 'SALE', 'SALES', 'Processed Sale #INV-20260120-0B9C, Total: $218.00', '::1', '2026-01-20 11:03:19'),
(181, 3, 'CREATE', 'USER', 'Created user: sakisahal42@gmail.com', '::1', '2026-01-20 11:05:33'),
(182, 3, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:05:40'),
(183, NULL, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:06:01'),
(184, NULL, 'SALE', 'SALES', 'Processed Sale #INV-20260120-487E, Total: $304.30', '::1', '2026-01-20 11:06:29'),
(185, NULL, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:06:49'),
(186, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:06:58'),
(187, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:22:05'),
(188, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:23:23'),
(189, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:41:17'),
(190, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:45:13'),
(191, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:45:16'),
(192, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:46:08'),
(193, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 11:46:14'),
(194, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 11:47:06'),
(195, 4, 'STATUS', 'USER', 'Changed status of user ID: 8 to inactive', '::1', '2026-01-20 11:56:43'),
(196, 4, 'STATUS', 'USER', 'Changed status of user ID: 8 to active', '::1', '2026-01-20 11:56:57'),
(197, 4, 'STATUS', 'USER', 'Changed status of user ID: 8 to inactive', '::1', '2026-01-20 11:57:00'),
(198, 4, 'STATUS', 'USER', 'Changed status of user ID: 8 to active', '::1', '2026-01-20 11:59:30'),
(199, 4, 'DELETE', 'USER', 'Deleted user ID: 8', '::1', '2026-01-20 11:59:33'),
(200, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 12:28:54'),
(201, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 12:29:02'),
(202, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260120-CDDF, Total: $50.00', '::1', '2026-01-20 12:29:30'),
(203, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 12:30:00'),
(204, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 12:30:07'),
(205, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 12:30:54'),
(206, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 12:31:11'),
(207, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 14:04:50'),
(208, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 14:08:13'),
(209, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-1385, Total: $622.40', '::1', '2026-01-20 14:12:48'),
(210, 4, 'CREATE', 'MEDICINE', 'Added new medicine: pandol with stock: 10', '::1', '2026-01-20 14:13:54'),
(211, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 35 (Qty change: 5)', '::1', '2026-01-20 14:15:02'),
(212, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 35 (Qty change: 0)', '::1', '2026-01-20 14:15:46'),
(213, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 35 (Qty change: 0)', '::1', '2026-01-20 14:16:09'),
(214, 4, 'UPDATE', 'BATCH', 'Updated batch ID: 35 (Qty change: 0)', '::1', '2026-01-20 14:16:36'),
(215, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-06D5, Total: $20.00', '::1', '2026-01-20 14:17:05'),
(216, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-2CCF, Total: $160.00', '::1', '2026-01-20 14:17:24'),
(217, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-E358, Total: $100.00', '::1', '2026-01-20 14:18:25'),
(218, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 14:18:31'),
(219, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:13:28'),
(220, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:14:45'),
(221, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:14:50'),
(222, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:15:51'),
(223, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:18:12'),
(224, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-2C99, Total: $5.60', '::1', '2026-01-20 15:18:56'),
(225, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260120-02F0, Total: $1.80', '::1', '2026-01-20 15:19:36'),
(226, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:22:26'),
(227, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:22:36'),
(228, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:22:55'),
(229, 5, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:23:04'),
(230, 5, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:23:19'),
(231, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-20 15:23:26'),
(232, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-20 15:23:46'),
(233, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-23 16:34:30'),
(234, 4, 'SALE', 'SALES', 'Processed Sale #INV-20260123-1943, Total: $204.50', '::1', '2026-01-23 16:35:13'),
(235, 4, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-23 17:00:49'),
(236, 6, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-23 17:01:15'),
(237, 6, 'SALE', 'SALES', 'Processed Sale #INV-20260123-8EAE, Total: $1,600.00', '::1', '2026-01-23 17:01:33'),
(238, 6, 'LOGOUT', 'AUTH', 'User logged out', '::1', '2026-01-23 17:56:43'),
(239, 4, 'LOGIN', 'AUTH', 'User logged in from ::1', '::1', '2026-01-27 18:32:42');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(11) NOT NULL,
  `category_name` varchar(100) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `description`) VALUES
(1, 'Analgesics', 'Pain relief medicines such as paracetamol and ibuprofen'),
(2, 'Antibiotics', 'Medicines used to treat bacterial infections'),
(3, 'Vitamins & Supplements', 'Vitamins, minerals, and supplements'),
(4, 'Cough & Cold', 'Medicines for cough, cold, and flu'),
(5, 'Diabetes Care', 'Insulin and diabetes management products'),
(6, 'Antiseptics', 'Disinfectants and wound care products'),
(7, 'Skin Care', 'Creams and ointments for skin conditions'),
(8, 'Medical Equipment', 'Medical devices and equipment');

-- --------------------------------------------------------

--
-- Table structure for table `customer_debts`
--

CREATE TABLE `customer_debts` (
  `id` int(11) NOT NULL,
  `customer_name` varchar(150) NOT NULL,
  `customer_phone` varchar(20) DEFAULT NULL,
  `total_debt` decimal(10,2) NOT NULL DEFAULT 0.00,
  `last_payment_date` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `customer_debts`
--

INSERT INTO `customer_debts` (`id`, `customer_name`, `customer_phone`, `total_debt`, `last_payment_date`, `created_at`) VALUES
(1, '', NULL, 0.00, '2026-01-19 21:23:35', '2026-01-19 18:23:13'),
(2, 'mohamed Abdullahi', '0617286400', 0.00, '2026-01-19 23:17:42', '2026-01-19 18:56:22'),
(3, 'Azmar', '0617286400', 11.80, '2026-01-20 18:21:02', '2026-01-19 19:22:29');

-- --------------------------------------------------------

--
-- Table structure for table `debt_history`
--

CREATE TABLE `debt_history` (
  `id` int(11) NOT NULL,
  `debt_id` int(11) NOT NULL,
  `sale_id` int(11) DEFAULT NULL,
  `type` enum('addition','payment') NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `note` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `debt_history`
--

INSERT INTO `debt_history` (`id`, `debt_id`, `sale_id`, `type`, `amount`, `note`, `created_at`) VALUES
(1, 1, 40, 'addition', 3.20, 'Credit Purchase', '2026-01-19 18:23:13'),
(2, 1, NULL, 'payment', 3.20, '', '2026-01-19 18:23:35'),
(3, 2, 44, 'addition', 20.00, 'Credit Purchase', '2026-01-19 19:29:47'),
(4, 2, NULL, 'payment', 20.00, 'cash', '2026-01-19 19:30:30'),
(5, 2, 45, 'addition', 20.00, 'Credit Purchase', '2026-01-19 19:43:26'),
(6, 2, NULL, 'payment', 20.00, 'cash', '2026-01-19 19:43:50'),
(7, 3, 48, 'addition', 53.20, 'Credit Purchase', '2026-01-19 19:53:39'),
(8, 3, NULL, 'payment', 10.00, 'cash', '2026-01-19 19:54:46'),
(9, 3, NULL, 'payment', 45.00, 'cash', '2026-01-19 19:55:45'),
(10, 2, 49, 'addition', 50.00, 'Credit Purchase', '2026-01-19 20:17:07'),
(11, 2, NULL, 'payment', 50.00, 'cash', '2026-01-19 20:17:42'),
(12, 3, 50, 'addition', 51.80, 'Credit Purchase', '2026-01-20 10:47:56'),
(13, 3, 51, 'addition', 89.30, 'Credit Purchase', '2026-01-20 10:50:48'),
(14, 3, NULL, 'payment', 139.30, 'cash', '2026-01-20 10:51:01'),
(15, 3, 54, 'addition', 50.00, 'Credit Purchase', '2026-01-20 12:29:30'),
(16, 3, NULL, 'payment', 20.00, 'CASH', '2026-01-20 12:29:54'),
(17, 3, 60, 'addition', 1.80, 'Credit Purchase', '2026-01-20 15:19:36'),
(18, 3, NULL, 'payment', 20.00, 'cash', '2026-01-20 15:21:02');

-- --------------------------------------------------------

--
-- Table structure for table `expenses`
--

CREATE TABLE `expenses` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `description` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `expenses`
--

INSERT INTO `expenses` (`id`, `title`, `category`, `amount`, `expense_date`, `description`, `created_at`) VALUES
(1, 'Rent', 'Rent', 10.00, '2026-01-19', '', '2026-01-19 18:36:01'),
(2, 'salary', 'Salary', 10.00, '2026-01-19', '', '2026-01-19 18:36:50'),
(3, 'procurment', 'Procurement', 10.00, '2026-01-19', '', '2026-01-19 18:37:40'),
(4, 'salary', 'Salary', 100.00, '2026-01-19', '', '2026-01-19 18:50:16'),
(5, 'Rent', 'Rent', 1000.00, '2026-01-19', '', '2026-01-19 18:58:36'),
(6, 'salary', 'Salary', 1000.00, '2026-01-19', '', '2026-01-19 18:59:51'),
(7, 'salary', 'Salary', 100.00, '2026-01-19', 'salary', '2026-01-19 20:00:21'),
(8, 'salary', 'Salary', 740.22, '2026-01-20', 'salary', '2026-01-20 11:10:49'),
(9, 'MARKETING', 'Marketing', 100.00, '2026-01-20', 'MARKETING', '2026-01-20 12:27:16');

-- --------------------------------------------------------

--
-- Table structure for table `medicines`
--

CREATE TABLE `medicines` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `barcode` varchar(100) DEFAULT NULL,
  `name` varchar(150) NOT NULL,
  `generic_name` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `selling_price` decimal(10,2) NOT NULL,
  `min_stock_level` int(11) DEFAULT 10,
  `total_quantity` int(11) DEFAULT 0,
  `status` enum('active','archived') DEFAULT 'active',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicines`
--

INSERT INTO `medicines` (`id`, `category_id`, `barcode`, `name`, `generic_name`, `description`, `selling_price`, `min_stock_level`, `total_quantity`, `status`, `created_at`) VALUES
(1, 2, NULL, 'Amoxicillin', 'Amoxicillin', '', 10.00, 21, 30, 'archived', '2026-01-19 10:14:36'),
(17, 1, NULL, 'Panadol Extra', 'Paracetamol', 'Pain and fever relief tablets', 1.50, 20, 194, 'active', '2026-01-19 12:16:48'),
(18, 1, NULL, 'Calpol Syrup', 'Paracetamol', 'Fever and pain relief syrup for children', 1.80, 15, 113, 'active', '2026-01-19 12:16:48'),
(19, 1, NULL, 'Brufen', 'Ibuprofen', 'Anti-inflammatory and pain relief tablets', 2.00, 15, 147, 'active', '2026-01-19 12:16:48'),
(20, 2, '', 'Amoxil', 'Amoxicillin', '', 3.20, 10, 40, 'active', '2026-01-19 12:16:48'),
(21, 2, NULL, 'Azithral', 'Azithromycin', 'Broad-spectrum antibiotic tablets', 4.50, 10, 101, 'active', '2026-01-19 12:16:48'),
(22, 2, NULL, 'Ciplox', 'Ciprofloxacin', 'Antibiotic for urinary and respiratory infections', 3.80, 10, 97, 'active', '2026-01-19 12:16:48'),
(23, 3, NULL, 'Vitamin C Tablets', 'Ascorbic Acid', '', 100.00, 30, 3, 'archived', '2026-01-19 12:16:48'),
(24, 3, NULL, 'Multivitamin Syrup', 'Multivitamins', '', 50.00, 20, 92, 'active', '2026-01-19 12:16:48'),
(25, 4, NULL, 'Benylin Syrup', 'Diphenhydramine', '', 2.80, 20, 33, 'active', '2026-01-19 12:16:48'),
(26, 4, NULL, 'Vicks Inhaler', 'Camphor + Menthol', 'Nasal congestion relief', 1.20, 25, 85, 'active', '2026-01-19 12:16:48'),
(27, 2, NULL, 'pandol', 'paracetomal', '', 20.00, 19, 0, 'active', '2026-01-19 15:57:50'),
(28, 2, '12', 'pandol', 'Amoxicillin', '', 10.00, 20, 0, 'active', '2026-01-20 14:13:54');

-- --------------------------------------------------------

--
-- Table structure for table `medicine_batches`
--

CREATE TABLE `medicine_batches` (
  `id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `supplier_id` int(11) DEFAULT NULL,
  `batch_number` varchar(50) NOT NULL,
  `expiry_date` date NOT NULL,
  `quantity` int(11) NOT NULL,
  `initial_quantity` int(11) NOT NULL,
  `cost_price` decimal(10,2) NOT NULL,
  `added_date` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `medicine_batches`
--

INSERT INTO `medicine_batches` (`id`, `medicine_id`, `supplier_id`, `batch_number`, `expiry_date`, `quantity`, `initial_quantity`, `cost_price`, `added_date`, `created_at`) VALUES
(1, 1, 1, '1', '2028-10-19', 8, 15, 12.00, '2026-01-19', '2026-01-19 10:17:11'),
(3, 21, 1, '21', '2027-12-01', 3, 10, 10.00, '2026-01-19', '2026-01-19 12:38:29'),
(4, 20, 3, '12', '2026-07-29', 0, 8, 0.16, '2026-01-19', '2026-01-19 17:53:19'),
(5, 27, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:29:47'),
(6, 27, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:43:26'),
(7, 24, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:46:27'),
(8, 24, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:47:41'),
(9, 25, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:47:41'),
(10, 22, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:47:41'),
(11, 27, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:47:41'),
(12, 17, 1, 'DEFAULT-BATCH', '2036-01-19', 0, 0, 0.00, '0000-00-00', '2026-01-19 19:47:41'),
(16, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:47:56'),
(17, 24, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:47:56'),
(18, 17, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:50:48'),
(19, 27, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:50:48'),
(20, 22, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:50:48'),
(21, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:50:48'),
(22, 24, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 10:50:48'),
(23, 24, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:03:19'),
(24, 19, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:03:19'),
(25, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:03:19'),
(26, 25, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:03:19'),
(27, 24, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(28, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(29, 19, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(30, 20, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(31, 25, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(32, 27, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 11:06:29'),
(33, 24, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 12:29:29'),
(34, 26, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 14:12:48'),
(35, 27, 1, 'DEFAULT-BATCH', '2026-01-13', 5, 5, 10.00, '2026-01-19', '2026-01-20 14:12:48'),
(36, 27, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 14:17:05'),
(37, 27, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 14:17:24'),
(38, 28, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 14:18:25'),
(39, 22, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 15:18:56'),
(40, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 15:18:56'),
(41, 18, 1, 'DEFAULT-BATCH', '2036-01-20', 0, 0, 0.00, '0000-00-00', '2026-01-20 15:19:36'),
(42, 17, 1, 'DEFAULT-BATCH', '2036-01-23', 0, 0, 0.00, '0000-00-00', '2026-01-23 16:35:13'),
(43, 24, 1, 'DEFAULT-BATCH', '2036-01-23', 0, 0, 0.00, '0000-00-00', '2026-01-23 16:35:13'),
(44, 24, 1, 'DEFAULT-BATCH', '2036-01-23', 0, 0, 0.00, '0000-00-00', '2026-01-23 17:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `returns`
--

CREATE TABLE `returns` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL,
  `refund_amount` decimal(10,2) NOT NULL,
  `reason` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `returns`
--

INSERT INTO `returns` (`id`, `sale_id`, `medicine_id`, `quantity`, `refund_amount`, `reason`, `created_at`) VALUES
(1, 41, 20, 1, 3.20, 'Other', '2026-01-19 18:35:03'),
(2, 48, 20, 1, 3.20, 'Other', '2026-01-19 20:01:31'),
(3, 49, 24, 1, 50.00, 'Expired', '2026-01-20 10:42:45');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` int(11) NOT NULL,
  `role_name` varchar(50) NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `role_name`, `description`) VALUES
(1, 'Admin', 'Full system access'),
(2, 'Pharmacist', 'Inventory and batch management'),
(3, 'Cashier', 'Sales and billing terminal');

-- --------------------------------------------------------

--
-- Table structure for table `sales`
--

CREATE TABLE `sales` (
  `id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `invoice_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `discount_percentage` decimal(5,2) DEFAULT 0.00,
  `final_amount` decimal(10,2) NOT NULL,
  `payment_method` enum('cash','card','online') DEFAULT 'cash',
  `customer_name` varchar(100) DEFAULT 'Walk-in Customer',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sales`
--

INSERT INTO `sales` (`id`, `user_id`, `invoice_number`, `total_amount`, `discount_percentage`, `final_amount`, `payment_method`, `customer_name`, `created_at`) VALUES
(1, 3, 'INV-20260119-83DC', 40.00, 0.00, 40.00, 'cash', '', '2026-01-19 10:29:40'),
(2, 3, 'INV-20260119-DD0A', 10.00, 2.00, 9.80, 'card', '', '2026-01-19 10:30:24'),
(10, 3, 'INV-20260119-637C', 20.00, 0.00, 20.00, 'cash', '', '2026-01-19 12:20:22'),
(22, 3, 'INV-20260119-321B', 4.50, 0.00, 4.50, 'cash', '', '2026-01-19 12:38:46'),
(27, 3, 'INV-20260119-2BE3', 3.20, 0.00, 3.20, 'cash', '', '2026-01-19 12:49:11'),
(28, 4, 'INV-20260119-960C', 1.50, 0.00, 1.50, 'cash', '', '2026-01-19 13:12:49'),
(29, 4, 'INV-20260119-E629', 15.70, 0.00, 15.70, 'cash', '', '2026-01-19 13:13:50'),
(30, 6, 'INV-20260119-9994', 49.50, 0.00, 49.50, 'cash', '', '2026-01-19 15:12:54'),
(31, 6, 'INV-20260119-B8C1', 9.00, 0.00, 9.00, 'cash', '', '2026-01-19 15:13:24'),
(32, 3, 'INV-20260119-142A', 31.50, 0.00, 31.50, 'cash', '', '2026-01-19 15:46:17'),
(33, 3, 'INV-20260119-0D66', 280.00, 0.00, 280.00, 'cash', '', '2026-01-19 15:58:23'),
(34, 3, 'INV-20260119-7A8C', 32.00, 0.00, 32.00, 'cash', '', '2026-01-19 16:11:39'),
(35, 6, 'INV-20260119-D333', 88.70, 0.00, 88.70, 'card', '', '2026-01-19 17:26:49'),
(36, 6, 'INV-20260119-294B', 380.00, 0.00, 380.00, 'online', '', '2026-01-19 17:28:52'),
(37, 6, 'INV-20260119-5129', 281.70, 0.00, 281.70, 'cash', '', '2026-01-19 17:29:57'),
(38, 6, 'INV-20260119-4E08', 12200.00, 0.00, 12200.00, 'cash', '', '2026-01-19 17:36:28'),
(39, 6, 'INV-20260119-0E32', 17300.00, 0.00, 17300.00, 'card', '', '2026-01-19 17:37:29'),
(40, 6, 'INV-20260119-C4C7', 3.20, 0.00, 3.20, '', '', '2026-01-19 18:23:13'),
(41, 6, 'INV-20260119-3DE3', 3.20, 0.00, 3.20, 'cash', 'Walk-in Customer', '2026-01-19 18:29:00'),
(44, 3, 'INV-20260119-D0D9', 20.00, 0.00, 20.00, '', 'mohamed Abdullahi', '2026-01-19 19:29:47'),
(45, 6, 'INV-20260119-7204', 20.00, 0.00, 20.00, '', 'mohamed Abdullahi', '2026-01-19 19:43:26'),
(46, 3, 'INV-20260119-B6B6', 50.00, 0.00, 50.00, 'card', 'Walk-in Customer', '2026-01-19 19:46:27'),
(47, 3, 'INV-20260119-7F3B', 137.00, 0.00, 137.00, 'cash', 'Walk-in Customer', '2026-01-19 19:47:41'),
(48, 3, 'INV-20260119-07D7', 53.20, 0.00, 53.20, '', 'Azmar', '2026-01-19 19:53:39'),
(49, 3, 'INV-20260119-DFDD', 50.00, 0.00, 50.00, '', 'mohamed Abdullahi', '2026-01-19 20:17:07'),
(50, 4, 'INV-20260120-86F5', 51.80, 0.00, 51.80, '', 'Azmar', '2026-01-20 10:47:56'),
(51, 6, 'INV-20260120-404B', 89.30, 0.00, 89.30, '', 'Azmar', '2026-01-20 10:50:48'),
(52, 3, 'INV-20260120-0B9C', 218.00, 0.00, 218.00, 'online', 'Walk-in Customer', '2026-01-20 11:03:18'),
(53, NULL, 'INV-20260120-487E', 304.30, 0.00, 304.30, 'cash', 'Walk-in Customer', '2026-01-20 11:06:29'),
(54, 6, 'INV-20260120-CDDF', 50.00, 0.00, 50.00, '', 'Azmar', '2026-01-20 12:29:29'),
(55, 4, 'INV-20260120-1385', 622.40, 0.00, 622.40, 'cash', 'Walk-in Customer', '2026-01-20 14:12:48'),
(56, 4, 'INV-20260120-06D5', 20.00, 0.00, 20.00, 'cash', 'Walk-in Customer', '2026-01-20 14:17:04'),
(57, 4, 'INV-20260120-2CCF', 160.00, 0.00, 160.00, 'cash', 'Walk-in Customer', '2026-01-20 14:17:24'),
(58, 4, 'INV-20260120-E358', 100.00, 0.00, 100.00, 'cash', 'Walk-in Customer', '2026-01-20 14:18:25'),
(59, 4, 'INV-20260120-2C99', 5.60, 0.00, 5.60, 'online', 'Walk-in Customer', '2026-01-20 15:18:56'),
(60, 4, 'INV-20260120-02F0', 1.80, 0.00, 1.80, '', 'Azmar', '2026-01-20 15:19:36'),
(61, 4, 'INV-20260123-1943', 204.50, 0.00, 204.50, 'cash', 'Walk-in Customer', '2026-01-23 16:35:13'),
(62, 6, 'INV-20260123-8EAE', 1600.00, 0.00, 1600.00, 'cash', 'Walk-in Customer', '2026-01-23 17:01:33');

-- --------------------------------------------------------

--
-- Table structure for table `sale_items`
--

CREATE TABLE `sale_items` (
  `id` int(11) NOT NULL,
  `sale_id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `batch_id` int(11) DEFAULT NULL,
  `quantity` int(11) NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `total_price` decimal(10,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sale_items`
--

INSERT INTO `sale_items` (`id`, `sale_id`, `medicine_id`, `batch_id`, `quantity`, `unit_price`, `total_price`) VALUES
(1, 1, 1, 1, 4, 10.00, 40.00),
(2, 2, 1, 1, 1, 10.00, 10.00),
(3, 10, 1, 1, 2, 10.00, 20.00),
(4, 22, 21, 3, 1, 4.50, 4.50),
(9, 27, 20, NULL, 1, 3.20, 3.20),
(10, 28, 17, NULL, 1, 1.50, 1.50),
(11, 29, 20, NULL, 1, 3.20, 3.20),
(12, 29, 24, NULL, 1, 2.50, 2.50),
(13, 29, 1, NULL, 1, 10.00, 10.00),
(14, 30, 21, NULL, 11, 4.50, 49.50),
(15, 31, 21, NULL, 2, 4.50, 9.00),
(16, 32, 21, NULL, 7, 4.50, 31.50),
(17, 33, 27, NULL, 14, 20.00, 280.00),
(18, 34, 20, NULL, 10, 3.20, 32.00),
(19, 35, 25, NULL, 1, 2.80, 2.80),
(20, 35, 19, NULL, 1, 2.00, 2.00),
(21, 35, 18, NULL, 1, 1.80, 1.80),
(22, 35, 21, NULL, 1, 4.50, 4.50),
(23, 35, 20, NULL, 1, 3.20, 3.20),
(24, 35, 1, NULL, 3, 10.00, 30.00),
(25, 35, 26, NULL, 2, 1.20, 2.40),
(26, 35, 23, NULL, 2, 1.00, 2.00),
(27, 35, 27, NULL, 2, 20.00, 40.00),
(28, 36, 27, NULL, 19, 20.00, 380.00),
(29, 37, 21, NULL, 1, 4.50, 4.50),
(30, 37, 25, NULL, 99, 2.80, 277.20),
(31, 38, 23, NULL, 122, 100.00, 12200.00),
(32, 39, 23, NULL, 173, 100.00, 17300.00),
(33, 40, 20, 4, 1, 3.20, 3.20),
(34, 41, 20, 4, 1, 3.20, 3.20),
(35, 44, 27, 5, 1, 20.00, 20.00),
(36, 45, 27, 6, 1, 20.00, 20.00),
(37, 46, 24, 7, 1, 50.00, 50.00),
(38, 47, 24, 8, 2, 50.00, 100.00),
(39, 47, 20, 4, 1, 3.20, 3.20),
(40, 47, 21, 3, 1, 4.50, 4.50),
(41, 47, 25, 9, 1, 2.80, 2.80),
(42, 47, 22, 10, 1, 3.80, 3.80),
(43, 47, 27, 11, 1, 20.00, 20.00),
(44, 47, 17, 12, 1, 1.50, 1.50),
(45, 47, 26, 13, 1, 1.20, 1.20),
(46, 48, 20, 4, 1, 3.20, 3.20),
(47, 48, 24, 14, 1, 50.00, 50.00),
(48, 49, 24, 15, 1, 50.00, 50.00),
(49, 50, 18, 16, 1, 1.80, 1.80),
(50, 50, 24, 17, 1, 50.00, 50.00),
(51, 51, 21, 3, 2, 4.50, 9.00),
(52, 51, 17, 18, 1, 1.50, 1.50),
(53, 51, 27, 19, 1, 20.00, 20.00),
(54, 51, 22, 20, 1, 3.80, 3.80),
(55, 51, 18, 21, 1, 1.80, 1.80),
(56, 51, 20, 4, 1, 3.20, 3.20),
(57, 51, 24, 22, 1, 50.00, 50.00),
(58, 52, 24, 23, 1, 50.00, 50.00),
(59, 52, 20, 4, 3, 3.20, 9.60),
(60, 52, 21, 3, 2, 4.50, 9.00),
(61, 52, 19, 24, 31, 2.00, 62.00),
(62, 52, 18, 25, 1, 1.80, 1.80),
(63, 52, 25, 26, 2, 2.80, 5.60),
(64, 53, 24, 27, 3, 50.00, 150.00),
(65, 53, 18, 28, 1, 1.80, 1.80),
(66, 53, 19, 29, 1, 2.00, 2.00),
(67, 53, 20, 30, 1, 3.20, 3.20),
(68, 53, 21, 3, 1, 4.50, 4.50),
(69, 53, 25, 31, 1, 2.80, 2.80),
(70, 53, 27, 32, 7, 20.00, 140.00),
(71, 54, 24, 33, 1, 50.00, 50.00),
(72, 55, 26, 34, 2, 1.20, 2.40),
(73, 55, 27, 35, 31, 20.00, 620.00),
(74, 56, 27, 36, 1, 20.00, 20.00),
(75, 57, 27, 37, 8, 20.00, 160.00),
(76, 58, 28, 38, 10, 10.00, 100.00),
(77, 59, 22, 39, 1, 3.80, 3.80),
(78, 59, 18, 40, 1, 1.80, 1.80),
(79, 60, 18, 41, 1, 1.80, 1.80),
(80, 61, 17, 42, 3, 1.50, 4.50),
(81, 61, 24, 43, 4, 50.00, 200.00),
(82, 62, 24, 44, 32, 50.00, 1600.00);

-- --------------------------------------------------------

--
-- Table structure for table `stock_adjustments`
--

CREATE TABLE `stock_adjustments` (
  `id` int(11) NOT NULL,
  `medicine_id` int(11) NOT NULL,
  `type` enum('addition','subtraction') NOT NULL,
  `quantity` int(11) NOT NULL,
  `reason` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `stock_adjustments`
--

INSERT INTO `stock_adjustments` (`id`, `medicine_id`, `type`, `quantity`, `reason`, `created_at`) VALUES
(1, 20, 'addition', 10, 'expires', '2026-01-19 19:30:56'),
(2, 20, 'subtraction', 3, 'Damage', '2026-01-20 10:43:40'),
(3, 20, 'subtraction', 5, 'damage', '2026-01-20 10:44:33');

-- --------------------------------------------------------

--
-- Table structure for table `suppliers`
--

CREATE TABLE `suppliers` (
  `id` int(11) NOT NULL,
  `supplier_name` varchar(150) NOT NULL,
  `contact_person` varchar(100) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `suppliers`
--

INSERT INTO `suppliers` (`id`, `supplier_name`, `contact_person`, `email`, `phone`, `address`, `created_at`) VALUES
(1, 'Shifaa company', 'Shifaa', 'Shifaa@gmail.com', '61234454', 'Muqdisho Somalia', '2026-01-19 10:16:10'),
(3, 'Abuubakarsadiiq Pharmaceutical', 'Abuubakar sadiiq', 'Abuubakarsadiiq@gmail.com', '2521658684', 'Muqdisho Somalia', '2026-01-19 17:46:49');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `role_id` int(11) NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `profile_pic` varchar(255) DEFAULT 'default-user.png',
  `status` enum('active','inactive') DEFAULT 'active',
  `last_login` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `login_attempts` int(11) DEFAULT 0,
  `last_failed_login` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `role_id`, `full_name`, `email`, `password`, `phone`, `profile_pic`, `status`, `last_login`, `created_at`, `login_attempts`, `last_failed_login`) VALUES
(3, 1, 'Abdiwahaab', 'Abdiwahaab@gmail.com', '$2y$10$70Njo6Thg6wgguyjCnik5uyDexEZW.KwL5Atj.kBFjBYMjW7hFfhW', '617478922', 'default-user.png', 'active', '2026-01-20 13:56:23', '2026-01-19 09:57:35', 0, NULL),
(4, 1, 'Mohamed Cabdulaahi', 'mohamedcabdu2@gmail.com', '$2y$10$CA2y/cbuAScJUJw6B0VCOOcmXB8KVF8E1.0QJydrMTv2MypLXvDVu', '+252612792498', 'default-user.png', 'active', '2026-01-27 21:32:42', '2026-01-19 10:12:04', 0, '2026-01-20 12:46:35'),
(5, 2, 'mustaf abdi', 'mustaf@gmail.com', '$2y$10$Ga/L2AIVRcCIfQ/yX2dzz.EZyXUvigbyaUuGKOetgR5mJHgRn67ju', '+252613282262', 'default-user.png', 'active', '2026-01-20 18:23:04', '2026-01-19 10:25:01', 0, NULL),
(6, 3, 'Mohamed Cabdulaahi', 'mohamed@gmail.com', '$2y$10$ZPTnk3RjCG.lHMHPprn/G.Iebg2JG6FfmNWX2m0/7f3.DH8PA8Rwa', '252617286400', 'default-user.png', 'active', '2026-01-23 20:01:15', '2026-01-19 10:34:49', 0, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `customer_debts`
--
ALTER TABLE `customer_debts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `debt_history`
--
ALTER TABLE `debt_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `debt_id` (`debt_id`);

--
-- Indexes for table `expenses`
--
ALTER TABLE `expenses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `medicines`
--
ALTER TABLE `medicines`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `barcode` (`barcode`),
  ADD KEY `category_id` (`category_id`);

--
-- Indexes for table `medicine_batches`
--
ALTER TABLE `medicine_batches`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_id` (`medicine_id`),
  ADD KEY `supplier_id` (`supplier_id`);

--
-- Indexes for table `returns`
--
ALTER TABLE `returns`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sales`
--
ALTER TABLE `sales`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoice_number` (`invoice_number`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sale_id` (`sale_id`),
  ADD KEY `medicine_id` (`medicine_id`),
  ADD KEY `batch_id` (`batch_id`);

--
-- Indexes for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `medicine_id` (`medicine_id`);

--
-- Indexes for table `suppliers`
--
ALTER TABLE `suppliers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD KEY `role_id` (`role_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_logs`
--
ALTER TABLE `audit_logs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=240;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `customer_debts`
--
ALTER TABLE `customer_debts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `debt_history`
--
ALTER TABLE `debt_history`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `expenses`
--
ALTER TABLE `expenses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `medicines`
--
ALTER TABLE `medicines`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `medicine_batches`
--
ALTER TABLE `medicine_batches`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `returns`
--
ALTER TABLE `returns`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `sales`
--
ALTER TABLE `sales`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=63;

--
-- AUTO_INCREMENT for table `sale_items`
--
ALTER TABLE `sale_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=83;

--
-- AUTO_INCREMENT for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `suppliers`
--
ALTER TABLE `suppliers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_logs`
--
ALTER TABLE `audit_logs`
  ADD CONSTRAINT `audit_logs_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `debt_history`
--
ALTER TABLE `debt_history`
  ADD CONSTRAINT `debt_history_ibfk_1` FOREIGN KEY (`debt_id`) REFERENCES `customer_debts` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `medicines`
--
ALTER TABLE `medicines`
  ADD CONSTRAINT `medicines_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `medicine_batches`
--
ALTER TABLE `medicine_batches`
  ADD CONSTRAINT `medicine_batches_ibfk_1` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `medicine_batches_ibfk_2` FOREIGN KEY (`supplier_id`) REFERENCES `suppliers` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `returns`
--
ALTER TABLE `returns`
  ADD CONSTRAINT `returns_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`),
  ADD CONSTRAINT `returns_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`);

--
-- Constraints for table `sales`
--
ALTER TABLE `sales`
  ADD CONSTRAINT `sales_user_fk` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `sale_items`
--
ALTER TABLE `sale_items`
  ADD CONSTRAINT `sale_items_ibfk_1` FOREIGN KEY (`sale_id`) REFERENCES `sales` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sale_items_ibfk_2` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`);

--
-- Constraints for table `stock_adjustments`
--
ALTER TABLE `stock_adjustments`
  ADD CONSTRAINT `stock_adjustments_ibfk_1` FOREIGN KEY (`medicine_id`) REFERENCES `medicines` (`id`);

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
