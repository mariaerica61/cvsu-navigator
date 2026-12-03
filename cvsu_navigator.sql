-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 03, 2026 at 03:43 AM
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
-- Database: `cvsu_navigator`
--

-- --------------------------------------------------------

--
-- Table structure for table `audit_log`
--

CREATE TABLE `audit_log` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `action` varchar(60) NOT NULL,
  `table_name` varchar(60) NOT NULL,
  `record_id` int(10) UNSIGNED DEFAULT NULL,
  `details` varchar(255) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `audit_log`
--

INSERT INTO `audit_log` (`id`, `user_id`, `action`, `table_name`, `record_id`, `details`, `created_at`) VALUES
(1, 1, 'login', 'users', 1, '', '2026-11-30 11:41:15'),
(2, 1, 'update', 'campus_locations', 9, 'Academic Building 1', '2026-11-30 11:42:12'),
(3, 1, 'login', 'users', 1, '', '2026-11-30 11:49:07'),
(4, 1, 'login', 'users', 1, '', '2026-11-30 12:34:29'),
(5, 1, 'login', 'users', 1, '', '2026-12-01 12:50:58'),
(6, 1, 'login', 'users', 1, '', '2026-12-01 12:51:34'),
(7, 1, 'login', 'users', 1, '', '2026-12-02 01:49:48'),
(8, 1, 'update', 'campus_locations', 3, 'First Building', '2026-12-02 01:52:03'),
(9, 1, 'update', 'campus_locations', 10, '4th Building - CvSU Silang Hostel', '2026-12-02 01:52:42'),
(10, 1, 'update', 'campus_locations', 8, 'Canteen', '2026-12-02 01:52:51'),
(11, 1, 'update', 'campus_locations', 16, 'Canteen Cat', '2026-12-02 01:53:02'),
(12, 1, 'update', 'campus_locations', 18, 'Canteen Chicken', '2026-12-02 01:53:12'),
(13, 1, 'update', 'campus_locations', 17, 'Canteen Dog', '2026-12-02 01:53:18'),
(14, 1, 'update', 'campus_locations', 1, 'CvSU Silang Circle', '2026-12-02 01:53:29'),
(15, 1, 'update', 'campus_locations', 12, 'Evacuation Area', '2026-12-02 01:53:45'),
(16, 1, 'update', 'campus_locations', 3, 'First Building', '2026-12-02 01:53:58'),
(17, 1, 'update', 'campus_locations', 2, 'Guardpost (Main Gate)', '2026-12-02 01:54:08'),
(18, 1, 'update', 'campus_locations', 13, 'Guardpost Dog', '2026-12-02 01:54:17'),
(19, 1, 'update', 'campus_locations', 14, 'Gym Side Cat', '2026-12-02 01:54:28'),
(20, 1, 'update', 'campus_locations', 7, 'Gymnasium', '2026-12-02 01:54:47'),
(21, 1, 'update', 'campus_locations', 6, 'Job Placement and Gender and Development Office', '2026-12-02 01:55:06'),
(22, 1, 'update', 'campus_locations', 11, 'Parking Area', '2026-12-02 01:55:22'),
(23, 1, 'update', 'campus_locations', 5, 'ROTC Headquarters', '2026-12-02 01:55:34'),
(24, 1, 'update', 'campus_locations', 4, 'Second Building', '2026-12-02 01:55:44'),
(25, 1, 'update', 'campus_locations', 15, 'Second Building Dog', '2026-12-02 01:55:53'),
(26, 1, 'update', 'campus_locations', 9, 'Third Building', '2026-12-02 01:56:01'),
(27, 1, 'update', 'campus_locations', 3, 'First Building', '2026-12-02 01:56:09'),
(28, 1, 'create', 'campus_locations', 19, 'Restroom (Female)', '2026-12-02 02:04:07'),
(29, 1, 'create', 'campus_locations', 20, 'Restroom (Male)', '2026-12-02 02:05:09'),
(30, 1, 'update', 'campus_locations', 20, 'Restroom (Male)', '2026-12-02 02:05:42'),
(31, 1, 'create', 'campus_locations', 21, 'Quality Assurance and Accreditation Office', '2026-12-02 02:08:11'),
(32, 1, 'create', 'campus_locations', 22, 'TED Faculty Room', '2026-12-02 02:10:42'),
(33, 1, 'create', 'campus_locations', 23, 'YOUNG EDUCATORS SOCIETY OFFICE', '2026-12-02 02:12:31'),
(34, 1, 'create', 'campus_locations', 24, 'RM 113', '2026-12-02 02:13:23'),
(35, 1, 'create', 'campus_locations', 25, 'RM 114', '2026-12-02 02:14:41'),
(36, 1, 'create', 'campus_locations', 26, 'RM 115', '2026-12-02 02:15:21'),
(37, 1, 'create', 'campus_locations', 27, 'RM 121', '2026-12-02 02:16:58'),
(38, 1, 'create', 'campus_locations', 28, 'Grade 10 Students Room', '2026-12-02 02:18:13'),
(39, 1, 'update', 'campus_locations', 27, 'RM 121', '2026-12-02 02:18:32'),
(40, 1, 'create', 'campus_locations', 29, 'Grade 9 Students Room', '2026-12-02 02:19:10'),
(41, 1, 'create', 'campus_locations', 30, 'Grade 8 Students Room', '2026-12-02 02:19:45'),
(42, 1, 'create', 'campus_locations', 31, 'Grade 7 Students Room', '2026-12-02 02:20:33'),
(43, 1, 'create', 'campus_locations', 32, 'Supply Office', '2026-12-02 02:22:31'),
(44, 1, 'create', 'campus_locations', 33, 'RM 212', '2026-12-02 02:23:20'),
(45, 1, 'update', 'campus_locations', 32, 'Supply Office', '2026-12-02 02:23:37'),
(46, 1, 'create', 'campus_locations', 34, 'RM 213', '2026-12-02 02:24:18'),
(47, 1, 'create', 'campus_locations', 35, 'RM 214', '2026-12-02 02:24:57'),
(48, 1, 'create', 'campus_locations', 36, 'Clinic', '2026-12-02 02:26:11'),
(49, 1, 'create', 'campus_locations', 37, 'Maintenance Room', '2026-12-02 02:29:54'),
(50, 1, 'create', 'campus_locations', 38, 'Resource Generation Office', '2026-12-02 02:31:15'),
(51, 1, 'create', 'campus_locations', 39, 'RM 222', '2026-12-02 02:31:59'),
(52, 1, 'create', 'campus_locations', 40, 'RM 223', '2026-12-02 02:32:29'),
(53, 1, 'create', 'campus_locations', 41, 'RM 224', '2026-12-02 02:32:55'),
(54, 1, 'create', 'campus_locations', 42, 'RM 225', '2026-12-02 02:33:40'),
(55, 1, 'create', 'campus_locations', 43, 'Admin Office', '2026-12-02 02:35:04'),
(56, 1, 'create', 'campus_locations', 44, 'Office of the Campus Administrator', '2026-12-02 02:36:46'),
(57, 1, 'create', 'campus_locations', 45, 'Office of The Student Affairs and Services', '2026-12-02 02:38:49'),
(58, 1, 'create', 'campus_locations', 46, 'Audio and Visual Room', '2026-12-02 02:40:06'),
(59, 1, 'create', 'campus_locations', 47, 'DEPARTMENT OF TOURISM AND HOSPITALITY MANAGEMENT FACULTY ROOM', '2026-12-02 02:41:08'),
(60, 1, 'create', 'campus_locations', 48, 'RM 314 B', '2026-12-02 02:41:31'),
(61, 1, 'create', 'campus_locations', 49, 'HRM Laboratory', '2026-12-02 02:42:29'),
(62, 1, 'login', 'users', 1, '', '2026-12-02 07:19:51'),
(63, 1, 'create', 'campus_locations', 50, 'Library', '2026-12-02 07:36:40'),
(64, 1, 'login', 'users', 1, '', '2026-12-02 15:47:11'),
(65, 1, 'update', 'campus_locations', 50, 'Library', '2026-12-02 15:48:29'),
(66, 1, 'create', 'campus_locations', 51, 'DIT Faculty Room', '2026-12-02 15:50:27'),
(67, 1, 'create', 'campus_locations', 52, 'Computer Laboratory 1', '2026-12-02 15:51:48'),
(68, 1, 'create', 'campus_locations', 53, 'Computer Laboratory 2', '2026-12-02 15:53:31'),
(69, 1, 'create', 'campus_locations', 54, 'Computer Laboratory 3', '2026-12-02 15:54:17'),
(70, 1, 'update', 'campus_locations', 54, 'Computer Laboratory 3', '2026-12-02 15:54:21'),
(71, 1, 'create', 'campus_locations', 55, 'Computer Laboratory 4', '2026-12-02 15:54:48'),
(72, 1, 'update', 'campus_locations', 55, 'Computer Laboratory 4', '2026-12-02 16:07:42'),
(73, 1, 'login', 'users', 1, '', '2026-12-02 16:41:58'),
(74, 1, 'create', 'campus_locations', 56, 'Department of Psychology Faculty Room', '2026-12-02 16:44:09'),
(75, 1, 'create', 'campus_locations', 57, 'Psych Laboratory', '2026-12-02 16:45:17'),
(76, 1, 'create', 'campus_locations', 58, 'RM 333A', '2026-12-02 16:46:08'),
(77, 1, 'create', 'campus_locations', 59, 'RM 333B', '2026-12-02 16:46:43'),
(78, 1, 'create', 'campus_locations', 60, 'RM 334A', '2026-12-02 16:47:09'),
(79, 1, 'create', 'campus_locations', 61, 'RM 334B', '2026-12-02 16:47:39'),
(80, 1, 'create', 'campus_locations', 62, 'Research and Extension Room', '2026-12-02 16:48:57'),
(81, 1, 'create', 'campus_locations', 63, 'RM 341', '2026-12-02 16:50:14'),
(82, 1, 'create', 'campus_locations', 64, 'RM 342A', '2026-12-02 16:51:42'),
(83, 1, 'create', 'campus_locations', 65, 'RM 342B', '2026-12-02 16:52:26'),
(84, 1, 'create', 'campus_locations', 66, 'RM 343A', '2026-12-02 16:53:04'),
(85, 1, 'create', 'campus_locations', 67, 'RM 343B', '2026-12-02 16:53:47'),
(86, 1, 'create', 'campus_locations', 68, 'TOURISM MANAGEMENT MOCK ROOM', '2026-12-02 16:54:30'),
(87, 1, 'create', 'campus_locations', 69, 'DEPARTMENT OF MANAGEMENT FACULTY ROOM', '2026-12-02 16:55:03'),
(88, 1, 'create', 'campus_locations', 70, 'RM  345', '2026-12-02 16:55:39'),
(89, 1, 'create', 'campus_locations', 71, 'RM 351', '2026-12-02 16:56:50'),
(90, 1, 'create', 'campus_locations', 72, 'RM 352', '2026-12-02 16:57:32'),
(91, 1, 'create', 'campus_locations', 73, 'RM 353', '2026-12-02 16:57:56'),
(92, 1, 'create', 'campus_locations', 74, 'RM 354', '2026-12-02 16:58:31'),
(93, 1, 'create', 'campus_locations', 75, 'RM 355', '2026-12-02 16:59:01'),
(94, 1, 'create', 'campus_locations', 76, 'RM 356', '2026-12-02 16:59:26'),
(95, 1, 'create', 'campus_locations', 77, 'RM 357', '2026-12-02 16:59:50'),
(96, 1, 'create', 'campus_locations', 78, 'RM 358', '2026-12-02 17:00:19'),
(97, 1, 'create', 'campus_locations', 79, 'RM 359', '2026-12-02 17:00:50'),
(98, 1, 'create', 'campus_locations', 80, 'CENTRAL STUDENT GOVERNMENT ROOM', '2026-12-02 17:01:42'),
(99, 1, 'login', 'users', 1, '', '2026-12-02 17:58:08'),
(100, 1, 'update', 'campus_locations', 80, 'Central Student Government Room', '2026-12-02 17:58:46'),
(101, 1, 'update', 'campus_locations', 69, 'Department Of Management Faculty Room', '2026-12-02 18:00:10'),
(102, 1, 'update', 'campus_locations', 47, 'Department Of Tourism And Hospitality Management Faculty Room', '2026-12-02 18:00:25'),
(103, 1, 'update', 'campus_locations', 70, 'Room  345', '2026-12-02 18:02:15'),
(104, 1, 'update', 'campus_locations', 25, 'Room 114', '2026-12-02 18:02:28'),
(105, 1, 'update', 'campus_locations', 24, 'Room 113', '2026-12-02 18:02:38'),
(106, 1, 'update', 'campus_locations', 26, 'Room 115', '2026-12-02 18:02:48'),
(107, 1, 'update', 'campus_locations', 27, 'Room 121', '2026-12-02 18:03:07'),
(108, 1, 'update', 'campus_locations', 40, 'Room 223', '2026-12-02 18:03:17'),
(109, 1, 'update', 'campus_locations', 67, 'Room 343B', '2026-12-02 18:03:29'),
(110, 1, 'update', 'campus_locations', 39, 'Room 222', '2026-12-02 18:03:41'),
(111, 1, 'update', 'campus_locations', 33, 'Room 212', '2026-12-02 18:03:51'),
(112, 1, 'update', 'campus_locations', 66, 'Room 343A', '2026-12-02 18:04:01'),
(113, 1, 'update', 'campus_locations', 42, 'Room 225', '2026-12-02 18:04:09'),
(114, 1, 'update', 'campus_locations', 48, 'Room 314 B', '2026-12-02 18:04:16'),
(115, 1, 'update', 'campus_locations', 34, 'Room 213', '2026-12-02 18:06:38'),
(116, 1, 'update', 'campus_locations', 35, 'Room 214', '2026-12-02 18:06:46'),
(117, 1, 'update', 'campus_locations', 71, 'Room 351', '2026-12-02 18:06:55'),
(118, 1, 'update', 'campus_locations', 72, 'Room 352', '2026-12-02 18:07:07'),
(119, 1, 'update', 'campus_locations', 61, 'Room 334B', '2026-12-02 18:07:16'),
(120, 1, 'update', 'campus_locations', 41, 'Room 224', '2026-12-02 18:07:23'),
(121, 1, 'update', 'campus_locations', 58, 'Room 333A', '2026-12-02 18:07:38'),
(122, 1, 'update', 'campus_locations', 79, 'Room 359', '2026-12-02 18:07:48'),
(123, 1, 'update', 'campus_locations', 59, 'Room 333B', '2026-12-02 18:07:55'),
(124, 1, 'update', 'campus_locations', 60, 'Room 334A', '2026-12-02 18:08:03'),
(125, 1, 'update', 'campus_locations', 63, 'Room 341', '2026-12-02 18:08:09'),
(126, 1, 'update', 'campus_locations', 64, 'Room 342A', '2026-12-02 18:08:17'),
(127, 1, 'update', 'campus_locations', 65, 'Room 342B', '2026-12-02 18:08:23'),
(128, 1, 'update', 'campus_locations', 77, 'Room 357', '2026-12-02 18:08:30'),
(129, 1, 'update', 'campus_locations', 73, 'Room 353', '2026-12-02 18:09:14'),
(130, 1, 'update', 'campus_locations', 74, 'Room 354', '2026-12-02 18:09:21'),
(131, 1, 'update', 'campus_locations', 75, 'Room 355', '2026-12-02 18:09:32'),
(132, 1, 'update', 'campus_locations', 76, 'Room 356', '2026-12-02 18:09:39'),
(133, 1, 'update', 'campus_locations', 78, 'Room 358', '2026-12-02 18:09:47'),
(134, 1, 'update', 'campus_locations', 68, 'Tourism Management Mock Room', '2026-12-02 18:10:21'),
(135, 1, 'update', 'campus_locations', 23, 'Young Educators Society Office', '2026-12-02 18:10:37'),
(136, 1, 'update', 'campus_locations', 10, '4th Building - CvSU Silang Hostel', '2026-12-02 18:11:27'),
(137, 1, 'update', 'campus_locations', 27, 'Room 121', '2026-12-02 18:11:33'),
(138, 1, 'update', 'campus_locations', 72, 'Room 352', '2026-12-02 18:11:38'),
(139, 1, 'update', 'campus_locations', 68, 'Tourism Management Mock Room', '2026-12-02 18:11:48'),
(140, 1, 'login', 'users', 1, '', '2026-12-02 19:14:57'),
(141, 1, 'photo_add', 'building_images', 77, 'location 10', '2026-12-02 19:24:57'),
(142, 1, 'update', 'campus_locations', 10, '4th Building - CvSU Silang Hostel', '2026-12-02 19:25:10'),
(143, 1, 'update', 'campus_locations', 43, 'Admin Office', '2026-12-02 19:25:32'),
(144, 1, 'photo_remove', 'building_images', 77, '', '2026-12-02 19:25:56'),
(145, 1, 'photo_add', 'building_images', 78, 'location 10', '2026-12-02 19:26:20'),
(146, 1, 'update', 'campus_locations', 10, '4th Building - CvSU Silang Hostel', '2026-12-02 19:26:27'),
(147, 1, 'photo_add', 'building_images', 79, 'location 43', '2026-12-02 19:26:44'),
(148, 1, 'update', 'campus_locations', 43, 'Admin Office', '2026-12-02 19:26:46'),
(149, 1, 'login', 'users', 1, '', '2026-12-02 23:27:09'),
(150, 1, 'update', 'campus_locations', 46, 'Audio and Visual Room', '2026-12-02 23:27:53'),
(151, 1, 'photo_add', 'building_images', 80, 'location 46', '2026-12-02 23:28:23'),
(152, 1, 'update', 'campus_locations', 46, 'Audio and Visual Room', '2026-12-02 23:28:25'),
(153, 1, 'photo_add', 'building_images', 81, 'location 8', '2026-12-02 23:29:51'),
(154, 1, 'update', 'campus_locations', 8, 'Canteen', '2026-12-02 23:29:52'),
(155, 1, 'photo_add', 'building_images', 82, 'location 80', '2026-12-02 23:30:58'),
(156, 1, 'update', 'campus_locations', 80, 'Central Student Government Room', '2026-12-02 23:30:59'),
(157, 1, 'photo_add', 'building_images', 83, 'location 36', '2026-12-02 23:31:27'),
(158, 1, 'update', 'campus_locations', 36, 'Clinic', '2026-12-02 23:31:29'),
(159, 1, 'photo_add', 'building_images', 84, 'location 52', '2026-12-02 23:32:08'),
(160, 1, 'update', 'campus_locations', 52, 'Computer Laboratory 1', '2026-12-02 23:32:10'),
(161, 1, 'photo_add', 'building_images', 85, 'location 53', '2026-12-02 23:32:44'),
(162, 1, 'update', 'campus_locations', 53, 'Computer Laboratory 2', '2026-12-02 23:32:45'),
(163, 1, 'photo_add', 'building_images', 86, 'location 54', '2026-12-02 23:33:12'),
(164, 1, 'update', 'campus_locations', 54, 'Computer Laboratory 3', '2026-12-02 23:33:17'),
(165, 1, 'photo_add', 'building_images', 87, 'location 55', '2026-12-02 23:33:39'),
(166, 1, 'update', 'campus_locations', 55, 'Computer Laboratory 4', '2026-12-02 23:33:40'),
(167, 1, 'photo_add', 'building_images', 88, 'location 1', '2026-12-02 23:34:07'),
(168, 1, 'update', 'campus_locations', 1, 'CvSU Silang Circle', '2026-12-02 23:34:11'),
(169, 1, 'photo_add', 'building_images', 89, 'location 69', '2026-12-02 23:34:40'),
(170, 1, 'update', 'campus_locations', 69, 'Department Of Management Faculty Room', '2026-12-02 23:34:42'),
(171, 1, 'photo_add', 'building_images', 90, 'location 56', '2026-12-02 23:35:16'),
(172, 1, 'update', 'campus_locations', 56, 'Department of Psychology Faculty Room', '2026-12-02 23:35:17'),
(173, 1, 'photo_add', 'building_images', 91, 'location 47', '2026-12-02 23:36:12'),
(174, 1, 'update', 'campus_locations', 47, 'Department Of Tourism And Hospitality Management Faculty Room', '2026-12-02 23:36:13'),
(175, 1, 'photo_add', 'building_images', 92, 'location 51', '2026-12-02 23:37:05'),
(176, 1, 'update', 'campus_locations', 51, 'Department of Information Technology Faculty Room', '2026-12-02 23:37:06'),
(177, 1, 'photo_add', 'building_images', 93, 'location 28', '2026-12-02 23:38:03'),
(178, 1, 'update', 'campus_locations', 28, 'Grade 10 Students Room', '2026-12-02 23:38:05'),
(179, 1, 'photo_add', 'building_images', 94, 'location 31', '2026-12-02 23:38:30'),
(180, 1, 'update', 'campus_locations', 31, 'Grade 7 Students Room', '2026-12-02 23:38:31'),
(181, 1, 'photo_add', 'building_images', 95, 'location 30', '2026-12-02 23:38:57'),
(182, 1, 'update', 'campus_locations', 30, 'Grade 8 Students Room', '2026-12-02 23:38:59'),
(183, 1, 'photo_add', 'building_images', 96, 'location 29', '2026-12-02 23:39:28'),
(184, 1, 'update', 'campus_locations', 29, 'Grade 9 Students Room', '2026-12-02 23:39:30'),
(185, 1, 'photo_add', 'building_images', 97, 'location 2', '2026-12-02 23:40:01'),
(186, 1, 'update', 'campus_locations', 2, 'Guardpost (Main Gate)', '2026-12-02 23:41:12'),
(187, 1, 'photo_add', 'building_images', 98, 'location 7', '2026-12-02 23:41:45'),
(188, 1, 'update', 'campus_locations', 7, 'Gymnasium', '2026-12-02 23:41:46'),
(189, 1, 'photo_add', 'building_images', 99, 'location 49', '2026-12-02 23:42:11'),
(190, 1, 'update', 'campus_locations', 49, 'HRM Laboratory', '2026-12-02 23:42:13'),
(191, 1, 'photo_add', 'building_images', 100, 'location 6', '2026-12-02 23:42:37'),
(192, 1, 'update', 'campus_locations', 6, 'Job Placement and Gender and Development Office', '2026-12-02 23:42:40'),
(193, 1, 'photo_add', 'building_images', 101, 'location 50', '2026-12-02 23:43:27'),
(194, 1, 'update', 'campus_locations', 50, 'Library', '2026-12-02 23:43:28'),
(195, 1, 'photo_add', 'building_images', 102, 'location 37', '2026-12-02 23:44:05'),
(196, 1, 'update', 'campus_locations', 37, 'Maintenance Room', '2026-12-02 23:44:10'),
(197, 1, 'photo_add', 'building_images', 103, 'location 44', '2026-12-02 23:44:44'),
(198, 1, 'update', 'campus_locations', 44, 'Office of the Campus Administrator', '2026-12-02 23:44:45'),
(199, 1, 'photo_add', 'building_images', 104, 'location 45', '2026-12-02 23:45:12'),
(200, 1, 'update', 'campus_locations', 45, 'Office of The Student Affairs and Services', '2026-12-02 23:45:13'),
(201, 1, 'photo_add', 'building_images', 105, 'location 11', '2026-12-02 23:45:37'),
(202, 1, 'update', 'campus_locations', 11, 'Parking Area', '2026-12-02 23:45:40'),
(203, 1, 'photo_add', 'building_images', 106, 'location 57', '2026-12-02 23:46:34'),
(204, 1, 'update', 'campus_locations', 57, 'Psych Laboratory', '2026-12-02 23:46:36'),
(205, 1, 'photo_add', 'building_images', 107, 'location 21', '2026-12-02 23:48:11'),
(206, 1, 'update', 'campus_locations', 21, 'Quality Assurance and Accreditation Office', '2026-12-02 23:48:12'),
(207, 1, 'photo_add', 'building_images', 108, 'location 62', '2026-12-02 23:48:46'),
(208, 1, 'update', 'campus_locations', 62, 'Research and Extension Room', '2026-12-02 23:48:47'),
(209, 1, 'photo_add', 'building_images', 109, 'location 38', '2026-12-02 23:49:14'),
(210, 1, 'update', 'campus_locations', 38, 'Resource Generation Office', '2026-12-02 23:49:18'),
(211, 1, 'photo_add', 'building_images', 110, 'location 19', '2026-12-02 23:49:53'),
(212, 1, 'update', 'campus_locations', 19, 'Restroom (Female)', '2026-12-02 23:49:54'),
(213, 1, 'photo_add', 'building_images', 111, 'location 20', '2026-12-02 23:50:52'),
(214, 1, 'update', 'campus_locations', 20, 'Restroom (Male)', '2026-12-02 23:50:55'),
(215, 1, 'photo_add', 'building_images', 112, 'location 70', '2026-12-02 23:51:30'),
(216, 1, 'update', 'campus_locations', 70, 'Room  345', '2026-12-02 23:51:31'),
(217, 1, 'photo_add', 'building_images', 113, 'location 23', '2026-12-02 23:52:01'),
(218, 1, 'update', 'campus_locations', 23, 'Young Educators Society Office', '2026-12-02 23:52:02'),
(219, 1, 'photo_add', 'building_images', 114, 'location 68', '2026-12-02 23:52:26'),
(220, 1, 'update', 'campus_locations', 68, 'Tourism Management Mock Room', '2026-12-02 23:52:27'),
(221, 1, 'photo_add', 'building_images', 115, 'location 22', '2026-12-02 23:52:59'),
(222, 1, 'update', 'campus_locations', 22, 'Teachers Education Faculty Room', '2026-12-02 23:53:07'),
(223, 1, 'photo_add', 'building_images', 116, 'location 32', '2026-12-02 23:53:31'),
(224, 1, 'update', 'campus_locations', 32, 'Supply Office', '2026-12-02 23:53:33'),
(225, 1, 'photo_add', 'building_images', 117, 'location 5', '2026-12-02 23:53:58'),
(226, 1, 'update', 'campus_locations', 5, 'ROTC Headquarters', '2026-12-02 23:53:59'),
(227, 1, 'photo_add', 'building_images', 118, 'location 79', '2026-12-02 23:54:28'),
(228, 1, 'update', 'campus_locations', 79, 'Room 359', '2026-12-02 23:54:29'),
(229, 1, 'photo_add', 'building_images', 119, 'location 78', '2026-12-02 23:54:58'),
(230, 1, 'update', 'campus_locations', 78, 'Room 358', '2026-12-02 23:54:59'),
(231, 1, 'photo_add', 'building_images', 120, 'location 77', '2026-12-02 23:55:23'),
(232, 1, 'update', 'campus_locations', 77, 'Room 357', '2026-12-02 23:55:26'),
(233, 1, 'photo_add', 'building_images', 121, 'location 76', '2026-12-02 23:55:48'),
(234, 1, 'update', 'campus_locations', 76, 'Room 356', '2026-12-02 23:55:49'),
(235, 1, 'photo_add', 'building_images', 122, 'location 75', '2026-12-02 23:56:10'),
(236, 1, 'update', 'campus_locations', 75, 'Room 355', '2026-12-02 23:56:15'),
(237, 1, 'photo_add', 'building_images', 123, 'location 74', '2026-12-02 23:56:35'),
(238, 1, 'update', 'campus_locations', 74, 'Room 354', '2026-12-02 23:56:36'),
(239, 1, 'photo_add', 'building_images', 124, 'location 73', '2026-12-02 23:57:02'),
(240, 1, 'update', 'campus_locations', 73, 'Room 353', '2026-12-02 23:57:04'),
(241, 1, 'photo_add', 'building_images', 125, 'location 72', '2026-12-02 23:57:24'),
(242, 1, 'update', 'campus_locations', 72, 'Room 352', '2026-12-02 23:57:25'),
(243, 1, 'photo_add', 'building_images', 126, 'location 71', '2026-12-02 23:58:26'),
(244, 1, 'update', 'campus_locations', 71, 'Room 351', '2026-12-02 23:58:27'),
(245, 1, 'photo_add', 'building_images', 127, 'location 67', '2026-12-02 23:59:00'),
(246, 1, 'update', 'campus_locations', 67, 'Room 343B', '2026-12-02 23:59:02'),
(247, 1, 'photo_add', 'building_images', 128, 'location 24', '2026-12-02 23:59:33'),
(248, 1, 'update', 'campus_locations', 24, 'Room 113', '2026-12-02 23:59:34'),
(249, 1, 'photo_add', 'building_images', 129, 'location 25', '2026-12-03 00:00:01'),
(250, 1, 'update', 'campus_locations', 25, 'Room 114', '2026-12-03 00:00:02'),
(251, 1, 'photo_add', 'building_images', 130, 'location 26', '2026-12-03 00:00:39'),
(252, 1, 'update', 'campus_locations', 26, 'Room 115', '2026-12-03 00:00:40'),
(253, 1, 'photo_add', 'building_images', 131, 'location 35', '2026-12-03 00:01:04'),
(254, 1, 'update', 'campus_locations', 35, 'Room 214', '2026-12-03 00:01:06'),
(255, 1, 'photo_add', 'building_images', 132, 'location 27', '2026-12-03 00:01:55'),
(256, 1, 'update', 'campus_locations', 27, 'Room 121', '2026-12-03 00:01:59'),
(257, 1, 'photo_add', 'building_images', 133, 'location 33', '2026-12-03 00:02:28'),
(258, 1, 'update', 'campus_locations', 33, 'Room 212', '2026-12-03 00:02:29'),
(259, 1, 'photo_add', 'building_images', 134, 'location 34', '2026-12-03 00:03:03'),
(260, 1, 'update', 'campus_locations', 34, 'Room 213', '2026-12-03 00:03:04'),
(261, 1, 'photo_add', 'building_images', 135, 'location 39', '2026-12-03 00:03:27'),
(262, 1, 'update', 'campus_locations', 39, 'Room 222', '2026-12-03 00:03:29'),
(263, 1, 'photo_add', 'building_images', 136, 'location 40', '2026-12-03 00:04:15'),
(264, 1, 'update', 'campus_locations', 40, 'Room 223', '2026-12-03 00:04:16'),
(265, 1, 'photo_add', 'building_images', 137, 'location 41', '2026-12-03 00:04:35'),
(266, 1, 'update', 'campus_locations', 41, 'Room 224', '2026-12-03 00:04:36'),
(267, 1, 'photo_add', 'building_images', 138, 'location 42', '2026-12-03 00:05:06'),
(268, 1, 'update', 'campus_locations', 42, 'Room 225', '2026-12-03 00:05:07'),
(269, 1, 'photo_add', 'building_images', 139, 'location 48', '2026-12-03 00:05:46'),
(270, 1, 'update', 'campus_locations', 48, 'Room 314 B', '2026-12-03 00:05:48'),
(271, 1, 'photo_add', 'building_images', 140, 'location 58', '2026-12-03 00:06:14'),
(272, 1, 'update', 'campus_locations', 58, 'Room 333A', '2026-12-03 00:06:15'),
(273, 1, 'photo_add', 'building_images', 141, 'location 59', '2026-12-03 00:06:47'),
(274, 1, 'update', 'campus_locations', 59, 'Room 333B', '2026-12-03 00:06:48'),
(275, 1, 'photo_add', 'building_images', 142, 'location 60', '2026-12-03 00:07:26'),
(276, 1, 'update', 'campus_locations', 60, 'Room 334A', '2026-12-03 00:07:27'),
(277, 1, 'photo_add', 'building_images', 143, 'location 61', '2026-12-03 00:07:49'),
(278, 1, 'update', 'campus_locations', 61, 'Room 334B', '2026-12-03 00:07:50'),
(279, 1, 'photo_add', 'building_images', 144, 'location 63', '2026-12-03 00:08:18'),
(280, 1, 'update', 'campus_locations', 63, 'Room 341', '2026-12-03 00:08:19'),
(281, 1, 'photo_add', 'building_images', 145, 'location 64', '2026-12-03 00:08:46'),
(282, 1, 'update', 'campus_locations', 64, 'Room 342A', '2026-12-03 00:08:47'),
(283, 1, 'photo_add', 'building_images', 146, 'location 65', '2026-12-03 00:09:23'),
(284, 1, 'update', 'campus_locations', 65, 'Room 342B', '2026-12-03 00:09:27'),
(285, 1, 'photo_add', 'building_images', 147, 'location 66', '2026-12-03 00:09:51'),
(286, 1, 'update', 'campus_locations', 66, 'Room 343A', '2026-12-03 00:09:53'),
(287, 1, 'photo_add', 'building_images', 148, 'location 16', '2026-12-03 00:15:31'),
(288, 1, 'update', 'campus_locations', 16, 'Canteen Cat', '2026-12-03 00:15:32'),
(289, 1, 'photo_add', 'building_images', 149, 'location 18', '2026-12-03 00:15:46'),
(290, 1, 'update', 'campus_locations', 18, 'Canteen Chicken', '2026-12-03 00:15:47'),
(291, 1, 'photo_add', 'building_images', 150, 'location 17', '2026-12-03 00:16:00'),
(292, 1, 'update', 'campus_locations', 17, 'Canteen Dog', '2026-12-03 00:16:02'),
(293, 1, 'photo_add', 'building_images', 151, 'location 13', '2026-12-03 00:16:26'),
(294, 1, 'update', 'campus_locations', 13, 'Guardpost Dog', '2026-12-03 00:16:27'),
(295, 1, 'photo_add', 'building_images', 152, 'location 14', '2026-12-03 00:16:40'),
(296, 1, 'update', 'campus_locations', 14, 'Gym Side Cat', '2026-12-03 00:16:41'),
(297, 1, 'photo_add', 'building_images', 153, 'location 15', '2026-12-03 00:17:01'),
(298, 1, 'update', 'campus_locations', 15, 'Third Building Dog', '2026-12-03 00:17:39');

-- --------------------------------------------------------

--
-- Table structure for table `building_images`
--

CREATE TABLE `building_images` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(200) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `building_images`
--

INSERT INTO `building_images` (`id`, `location_id`, `image_path`, `caption`, `created_at`) VALUES
(78, 10, 'a638a670d05ae27605bf7a3c.jpg', NULL, '2026-12-02 19:26:20'),
(79, 43, '9b95dc722491c0247a91c7ab.jpg', NULL, '2026-12-02 19:26:44'),
(80, 46, '820f492575ca3bed15931ec6.jpg', NULL, '2026-12-02 23:28:23'),
(81, 8, 'c03818165f6852a4dfe812c9.jpg', NULL, '2026-12-02 23:29:51'),
(82, 80, 'bd441710715abf813c2d9a24.jpg', NULL, '2026-12-02 23:30:58'),
(83, 36, '5cbdf693c6ad564d8866b773.jpg', NULL, '2026-12-02 23:31:27'),
(84, 52, 'a4cbd2a157a52f193f0cdb30.jpg', NULL, '2026-12-02 23:32:08'),
(85, 53, '39f91abf92fae2e524b51a8a.jpg', NULL, '2026-12-02 23:32:44'),
(86, 54, 'ffb8136c36af903462ea0de9.jpg', NULL, '2026-12-02 23:33:12'),
(87, 55, 'c469fd5df4c8a8c451fc0d62.jpg', NULL, '2026-12-02 23:33:39'),
(88, 1, '9e6085b68e0ccc714619fd7c.jpg', NULL, '2026-12-02 23:34:07'),
(89, 69, 'fbacbfe0a6183cf392ec48a2.jpg', NULL, '2026-12-02 23:34:40'),
(90, 56, 'ca5805411ed85358496badb9.jpg', NULL, '2026-12-02 23:35:16'),
(91, 47, '6fa12209f282b8665c140510.jpg', NULL, '2026-12-02 23:36:12'),
(92, 51, '2b38233c13239e05d4880a18.jpg', NULL, '2026-12-02 23:37:05'),
(93, 28, '997ad3a645f349d416404931.jpg', NULL, '2026-12-02 23:38:03'),
(94, 31, '8b298d0fabdc4ee7e33c8d33.jpg', NULL, '2026-12-02 23:38:30'),
(95, 30, '85dd2f99f3d6a4b5c25be0ff.jpg', NULL, '2026-12-02 23:38:57'),
(96, 29, '72d7d699ef5335dc1c9fc631.jpg', NULL, '2026-12-02 23:39:28'),
(97, 2, 'a345a28f29406cc48713ae04.jpg', NULL, '2026-12-02 23:40:01'),
(98, 7, '0ad551e1fe93c71edc82588a.jpg', NULL, '2026-12-02 23:41:45'),
(99, 49, '8ff264a4d9639cbe1d79ff57.jpg', NULL, '2026-12-02 23:42:11'),
(100, 6, 'f71f33decaa39defa2c2ba87.jpg', NULL, '2026-12-02 23:42:37'),
(101, 50, '6766c79bc4466d66fc1ec0ac.jpg', NULL, '2026-12-02 23:43:27'),
(102, 37, 'c385e2bd052ed59e22db09a4.jpg', NULL, '2026-12-02 23:44:05'),
(103, 44, 'ec26406de261f1a901d9c9ea.jpg', NULL, '2026-12-02 23:44:44'),
(104, 45, '05dc32d7ee22b8529b1e3172.jpg', NULL, '2026-12-02 23:45:12'),
(105, 11, '63f077222ab9fbb04f4f02bc.jpg', NULL, '2026-12-02 23:45:37'),
(106, 57, 'ad726bb8422a923ecbe56c94.jpg', NULL, '2026-12-02 23:46:34'),
(107, 21, 'eddacc3d2044329acac69001.jpg', NULL, '2026-12-02 23:48:11'),
(108, 62, '585e6f5104309ef3542fa089.jpg', NULL, '2026-12-02 23:48:46'),
(109, 38, 'cc74e681251fd990af5af2e7.jpg', NULL, '2026-12-02 23:49:14'),
(110, 19, '11fc4a87bd02b978fb9102e7.jpg', NULL, '2026-12-02 23:49:53'),
(111, 20, '270dc9aa072d1488d549467d.jpg', NULL, '2026-12-02 23:50:52'),
(112, 70, 'c7f2101129ee91e01d1a0ecf.jpg', NULL, '2026-12-02 23:51:30'),
(113, 23, '9396c3b4573f79171f2f409e.jpg', NULL, '2026-12-02 23:52:01'),
(114, 68, '4f126958e58dfb1be3de5bc6.jpg', NULL, '2026-12-02 23:52:26'),
(115, 22, '0745e5585ae8dfeeb55a7389.jpg', NULL, '2026-12-02 23:52:59'),
(116, 32, '4e50ff1d0a48260c50af1e1a.jpg', NULL, '2026-12-02 23:53:31'),
(117, 5, '5dcf5f5d6204e89a78c948d9.jpg', NULL, '2026-12-02 23:53:58'),
(118, 79, 'a6b331f9c877df148370de42.jpg', NULL, '2026-12-02 23:54:28'),
(119, 78, '1ede8715d601172af8394617.jpg', NULL, '2026-12-02 23:54:58'),
(120, 77, '40e84b6ca9c7dfb27e2e1dc1.jpg', NULL, '2026-12-02 23:55:23'),
(121, 76, '04ff82fa370cf02b2d9aa8f8.jpg', NULL, '2026-12-02 23:55:48'),
(122, 75, '2290d3c109b0ffc30834c629.jpg', NULL, '2026-12-02 23:56:10'),
(123, 74, 'c7544b45f56fa2541ae5a669.jpg', NULL, '2026-12-02 23:56:35'),
(124, 73, '000c205d592aec19f5da5c1d.jpg', NULL, '2026-12-02 23:57:02'),
(125, 72, 'f36993850551e740b9bed028.jpg', NULL, '2026-12-02 23:57:24'),
(126, 71, '7388db256339598a7abd7502.jpg', NULL, '2026-12-02 23:58:26'),
(127, 67, '1d408de659db52530ebde5a4.jpg', NULL, '2026-12-02 23:59:00'),
(128, 24, 'f621e0239c26cdd53b57ce8d.jpg', NULL, '2026-12-02 23:59:33'),
(129, 25, 'ccd8b1c78e3d913e1cb9dfb2.jpg', NULL, '2026-12-03 00:00:01'),
(130, 26, 'ff7b8f8a4913b247bd50de13.jpg', NULL, '2026-12-03 00:00:39'),
(131, 35, '586803aa0f767dde118c6768.jpg', NULL, '2026-12-03 00:01:04'),
(132, 27, '25a2ab5ecc4dfd1ec2eae924.jpg', NULL, '2026-12-03 00:01:55'),
(133, 33, '86026b687f9ed321c88a2e47.jpg', NULL, '2026-12-03 00:02:28'),
(134, 34, 'a1197cbc3ab8070ce2b418a3.jpg', NULL, '2026-12-03 00:03:03'),
(135, 39, 'dcf00011a540a525013516bd.jpg', NULL, '2026-12-03 00:03:27'),
(136, 40, '4d9a2cba8dc12f3311af181a.jpg', NULL, '2026-12-03 00:04:15'),
(137, 41, '96bb5c62708188467b17ff52.jpg', NULL, '2026-12-03 00:04:35'),
(138, 42, 'cd972b028157f93bc5b4d38b.jpg', NULL, '2026-12-03 00:05:06'),
(139, 48, '36d84e956a7ed5ef72f303e6.jpg', NULL, '2026-12-03 00:05:46'),
(140, 58, '8b99940f5b9e9a98d8c3b0e7.jpg', NULL, '2026-12-03 00:06:14'),
(141, 59, 'ce0eee9135fb109c7be0b17d.jpg', NULL, '2026-12-03 00:06:47'),
(142, 60, 'da1702c1656d25ac6b3c87de.jpg', NULL, '2026-12-03 00:07:26'),
(143, 61, '57a9349aa8cb963710cc5ed3.jpg', NULL, '2026-12-03 00:07:49'),
(144, 63, '28a65bcb0fd182ad222cd253.jpg', NULL, '2026-12-03 00:08:18'),
(145, 64, '32abac04a39585e90019d1e7.jpg', NULL, '2026-12-03 00:08:46'),
(146, 65, '0b65a6ae044587ce33716dd4.jpg', NULL, '2026-12-03 00:09:23'),
(147, 66, '9a467a0c457d3da5a418b08c.jpg', NULL, '2026-12-03 00:09:51'),
(148, 16, 'c92e514f88d9ce160de08307.jpg', NULL, '2026-12-03 00:15:31'),
(149, 18, '3afed59c80ee0fa7fdd55c26.jpg', NULL, '2026-12-03 00:15:46'),
(150, 17, '850d2beaad744f41dc4b4307.jpg', NULL, '2026-12-03 00:16:00'),
(151, 13, '76ac01b9529a103281e9ec20.jpg', NULL, '2026-12-03 00:16:26'),
(152, 14, '28b42b45c1280168d7f69451.jpg', NULL, '2026-12-03 00:16:40'),
(153, 15, '4680056f634325bbcc53da27.jpg', NULL, '2026-12-03 00:17:01');

-- --------------------------------------------------------

--
-- Table structure for table `campus_locations`
--

CREATE TABLE `campus_locations` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_name` varchar(160) NOT NULL,
  `category_id` int(10) UNSIGNED DEFAULT NULL,
  `department` varchar(120) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL,
  `entrance_node_id` int(10) UNSIGNED DEFAULT NULL,
  `status` enum('open','closed','maintenance','inactive','unknown') NOT NULL DEFAULT 'unknown',
  `is_accessible` tinyint(1) NOT NULL DEFAULT 0,
  `floor_info` varchar(100) DEFAULT NULL,
  `room_info` varchar(120) DEFAULT NULL,
  `opening_hours` varchar(120) DEFAULT NULL,
  `contact_info` varchar(160) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `campus_locations`
--

INSERT INTO `campus_locations` (`id`, `location_name`, `category_id`, `department`, `description`, `latitude`, `longitude`, `entrance_node_id`, `status`, `is_accessible`, `floor_info`, `room_info`, `opening_hours`, `contact_info`, `created_at`, `updated_at`) VALUES
(1, 'CvSU Silang Circle', 9, 'Campus Front Area', 'Main roundabout at the front of the campus along G.R. Poblete Ave. Starting point of the campus map. Also known as the circle or rotunda.', 14.2404000, 120.9785177, 1, 'open', 1, 'Outdoor', 'Campus Roundabout', 'Open 24 hours', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-02 19:14:50'),
(2, 'Guardpost (Main Gate)', 9, 'Campus Front Area', 'Main pedestrian and vehicle entrance with security guardpost. Keywords: entrance, security, guard, guardpost, gate.', 14.2408991, 120.9787365, NULL, 'open', 1, 'Ground level', 'Guardpost', 'Open 24 hours', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-02 19:14:50'),
(3, 'First Building', 18, 'First Building', 'Two-storey academic building housing TED Faculty Room, Young Educators Society Office, and Grade 7 to 10 classrooms (Rooms 111-125). Keywords: building 1, first building, TED, YES, high school.', 14.2410200, 120.9789537, NULL, 'open', 0, '1st Floor - 2nd Floor', 'Rooms 111 - 125', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-03 02:43:11'),
(4, 'Second Building', 18, 'Second Building', 'Two-storey building housing Supply Office, Clinic, Maintenance Room, Resource Generation Office, classrooms (Rooms 211-225), and 2nd floor restrooms. Keywords: building 2, second building, clinic, supply, maintenance, RGO.', 14.2409459, 120.9793146, NULL, 'open', 1, '1st Floor - 2nd Floor', 'Rooms 211 - 225, Clinic & Restroom', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-03 02:43:11'),
(5, 'ROTC Headquarters', 1, 'Beside Second Building', 'Reserve Officers Training Corps headquarters located right beside Second Building. Keywords: ROTC, HQ, headquarters, military, NSTP.', 14.2409381, 120.9794984, NULL, 'open', 1, 'Ground Floor', 'ROTC Headquarters', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:14:50'),
(6, 'Job Placement and Gender and Development Office', 1, 'Beside Second Building', 'Job Placement and Gender and Development (GAD) Office located right beside Second Building. Keywords: job placement, GAD, gender and development, career, office.', 14.2410369, 120.9794927, NULL, 'open', 1, 'Ground Floor', 'Job Placement & GAD Office', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:14:50'),
(7, 'Gymnasium', 6, 'Gymnasium', 'Covered court for PE classes, sports, university events, and Quality Assurance and Accreditation Office behind the stage. Keywords: gym, covered court, sports, basketball, PE, quality assurance, accreditation.', 14.2412200, 120.9791874, NULL, 'open', 1, 'Ground level', 'Main Court & Behind the Stage', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-02 19:14:50'),
(8, 'Canteen', 7, 'Canteen Building', 'Food stalls and dining area for students and staff. Popular menu highlight: toge with rice! Keywords: canteen, cafeteria, food, lunch, eat, toge with rice, toge.', 14.2417674, 120.9791912, NULL, 'open', 1, 'Ground Floor', 'Canteen & Food Stalls', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-02 19:14:50'),
(9, 'Third Building', 18, 'Third Building', 'Five-storey main building housing Admin Office, Campus Administrator, OSAS, AVR, DTHM/DIT/Psych/Management Faculty Rooms, Computer Labs 1-4, Library, HRM & Psych Labs, Research & Extension, Tourism Mock Room, classrooms (311-359), and CSG Room. Keywords: building 3, third building, admin, library, comlab, OSAS, CSG.', 14.2414879, 120.9791052, NULL, 'open', 1, '1st Floor - 5th Floor', 'Rooms 311 - 359, ComLabs 1-4, Library, CSG', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-03 02:43:11'),
(10, '4th Building - CvSU Silang Hostel', 18, '4th Building', 'CvSU Silang Hostel facility. Keywords: building 4, fourth building, hostel, accommodation, guest house.', 14.2414138, 120.9793663, NULL, 'open', 1, 'Ground & Upper Floors', 'CvSU Silang Hostel', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-03 02:43:11'),
(11, 'Parking Area', 10, 'Campus Grounds', 'Parking area for vehicles and motorcycles. Keywords: parking, park, car, motorcycle.', 14.2408003, 120.9786290, NULL, 'open', 1, 'Outdoor', 'Campus Parking', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-11-30 03:21:23', '2026-12-02 19:17:26'),
(12, 'Evacuation Area', 17, 'CvSU Silang Circle', 'Primary campus emergency evacuation and assembly area at CvSU Silang Circle. Follow the red exit lines along the campus walkways and G.R. Poblete Ave to reach the orange evacuation zone. Keywords: evacuation, assembly area, emergency, safety, exit, drill, circle.', 14.2404150, 120.9785650, 1, 'open', 1, 'Outdoor', 'Emergency Assembly Point (CvSU Silang Circle)', 'Open 24 hours', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:14:50'),
(13, 'Guardpost Dog', 15, 'Guardpost', 'Friendly campus dog usually spotted near the main gate guardpost. Keywords: dog, puppy, guardpost, pet, animal.', 14.2408861, 120.9787566, NULL, 'open', 0, 'Ground level', 'Main Gate / Guardpost', 'Usually seen throughout the day', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:17:26'),
(14, 'Gym Side Cat', 14, 'Gymnasium', 'Campus cat usually lounging along the side of the Gymnasium. Keywords: cat, meow, kitty, gym, pet, animal.', 14.2412096, 120.9788925, NULL, 'open', 0, 'Ground level', 'Gym Side', 'Mornings and afternoons', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:17:26'),
(15, 'Third Building Dog', 15, 'Third Building', 'Campus dog often resting on the 2nd floor of Third Building near the female\'s restroom. Keywords: dog, second building, restroom, CR, pet, animal.', 14.2414854, 120.9791868, NULL, 'open', 0, '2nd Floor', 'Female\'s Restroom Area', 'Usually seen during daytime', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-03 00:17:39'),
(16, 'Canteen Cat', 14, 'Canteen', 'Campus cat hanging out around the Canteen area. Keywords: cat, meow, canteen, food, pet, animal.', 14.2417128, 120.9792865, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Mornings and lunch time', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:17:26'),
(17, 'Canteen Dog', 15, 'Canteen', 'Campus dog usually seen resting near the Canteen area. Keywords: dog, canteen, pet, animal.', 14.2417375, 120.9792771, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Mornings and lunch time', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:17:26'),
(18, 'Canteen Chicken', 16, 'Canteen', 'Campus chicken wandering around the Canteen area. Keywords: chicken, bird, rooster, hen, canteen, pet, animal.', 14.2417635, 120.9793039, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Usually seen during daytime', 'cvsusilang@cvsu.edu.ph', '2026-12-01 05:00:00', '2026-12-02 19:17:26'),
(19, 'Restroom (Female)', 11, 'First Building', 'Female restroom on the 1st Floor of the First Building. Keywords: restroom, CR, comfort room, female, ladies.', 14.2410228, 120.9788451, NULL, 'open', 0, '1st Floor', NULL, 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:04:07', '2026-12-02 19:14:50'),
(20, 'Restroom (Male)', 11, 'First Building', 'Male restroom on the 1st Floor of the First Building. Keywords: restroom, CR, comfort room, male, gents.', 14.2409771, 120.9790463, NULL, 'open', 0, '1st Floor', NULL, 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:05:09', '2026-12-02 19:14:50'),
(21, 'Quality Assurance and Accreditation Office', 1, 'Gymnasium', 'A Quality Assurance and Accreditation Office (QAAO) is an administrative and governance unit within a higher education institution—such as Cavite State University, Silang Campus or other universities—that oversees academic standards, institutional effectiveness, and external program accreditation.', 14.2411877, 120.9794540, NULL, 'open', 0, '1st Floor', NULL, 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:08:11', '2026-12-02 19:14:50'),
(22, 'Teachers Education Faculty Room', 1, 'First Building', 'A TED Faculty Room (Teacher Education Department Faculty Room)—such as one within a teacher education program at Cavite State University, Silang Campus or a similar institution—is a dedicated workspace for teacher education instructors, coordinators, and department staff.', 14.2410525, 120.9787912, NULL, 'open', 0, '1st Floor', '111', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:10:42', '2026-12-02 23:53:07'),
(23, 'Young Educators Society Office', 1, 'First Building', 'A Young Educators Society Office (YES Office)—such as a student-organization or teacher-education support office within an academic department or campus like Cavite State University, Silang Campus—serves as a designated hub for future educators, student leaders, and teacher education initiatives.', 14.2410410, 120.9788477, NULL, 'open', 0, '1st Floor', '112', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:12:31', '2026-12-02 19:14:50'),
(24, 'Room 113', 2, 'First Building', 'Classroom located on the 1st Floor of the First Building (Room 113). Keywords: room 113, classroom, 113.', 14.2410208, 120.9789336, NULL, 'unknown', 0, '1st Floor', '113', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:13:23', '2026-12-02 19:14:50'),
(25, 'Room 114', 2, 'First Building', 'Classroom located on the 1st Floor of the First Building (Room 114). Keywords: room 114, classroom, 114.', 14.2409992, 120.9790221, NULL, 'open', 0, '1st Floor', '114', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:14:41', '2026-12-02 19:14:50'),
(26, 'Room 115', 2, 'First Building', 'Classroom located on the 1st Floor of the First Building (Room 115). Keywords: room 115, classroom, 115.', 14.2409851, 120.9790865, NULL, 'open', 0, '1st Floor', '115', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:15:21', '2026-12-03 02:43:11'),
(27, 'Room 121', 2, 'First Building', 'Classroom located on the 2nd Floor of the First Building (Room 121). Keywords: room 121, classroom, 121.', 14.2410629, 120.9788208, NULL, 'open', 0, '2nd Floor', '121', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:16:58', '2026-12-02 19:14:50'),
(28, 'Grade 10 Students Room', 2, 'First Building', 'Classroom of the Grade 10 students on the 2nd Floor of the First Building (Room 122). Keywords: grade 10, room 122, classroom, high school.', 14.2410462, 120.9788840, NULL, 'open', 0, '2nd Floor', '122', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:18:13', '2026-12-02 19:14:50'),
(29, 'Grade 9 Students Room', 2, 'First Building', 'Classroom of the Grade 9 students on the 2nd Floor of the First Building (Room 123). Keywords: grade 9, room 123, classroom, high school.', 14.2410345, 120.9789497, NULL, 'open', 0, '2nd Floor', '123', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:19:10', '2026-12-02 19:14:50'),
(30, 'Grade 8 Students Room', 2, 'First Building', 'Classroom of the Grade 8 students on the 2nd Floor of the First Building (Room 124). Keywords: grade 8, room 124, classroom, high school.', 14.2410111, 120.9790221, NULL, 'open', 0, '2nd Floor', '124', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:19:45', '2026-12-02 19:14:50'),
(31, 'Grade 7 Students Room', 2, 'First Building', 'Classroom of the Grade 7 students on the 2nd Floor of the First Building (Room 125). Keywords: grade 7, room 125, classroom, high school.', 14.2410007, 120.9790865, NULL, 'open', 0, '2nd Floor', '125', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:20:33', '2026-12-02 19:14:50'),
(32, 'Supply Office', 1, 'Second Building', 'A Supply Office—such as the campus supply or property/logistics unit at Cavite State University, Silang Campus or a similar institution—manages the procurement, storage, issuance, and inventory tracking of operational goods needed for daily academic and administrative activities.', 14.2409721, 120.9791549, NULL, 'open', 0, '1st Floor', '211', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:22:31', '2026-12-02 19:14:50'),
(33, 'Room 212', 2, 'Second Building', 'Classroom located on the 1st Floor of the Second Building (Room 212). Keywords: room 212, classroom, 212.', 14.2409578, 120.9792139, NULL, 'open', 0, '1st Floor', '212', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:23:20', '2026-12-02 19:14:50'),
(34, 'Room 213', 2, 'Second Building', 'Classroom located on the 1st Floor of the Second Building (Room 213). Keywords: room 213, classroom, 213.', 14.2409446, 120.9792823, NULL, 'open', 0, '1st Floor', '213', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:24:18', '2026-12-02 19:14:50'),
(35, 'Room 214', 2, 'Second Building', 'Classroom located on the 1st Floor of the Second Building (Room 214). Keywords: room 214, classroom, 214.', 14.2409303, 120.9793601, NULL, 'open', 0, '1st Floor', '214', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:24:57', '2026-12-02 19:14:50'),
(36, 'Clinic', 8, 'Second Building', 'A Clinic (Campus Health Services / Medical & Dental Clinic)—such as the student and employee health facility at Cavite State University, Silang Campus—provides primary medical care, first aid, and health support services for students, faculty, and campus staff.', 14.2409149, 120.9794070, NULL, 'open', 0, '1st Floor', '215A', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:26:11', '2026-12-03 02:43:11'),
(37, 'Maintenance Room', 13, 'Second Building', 'A Maintenance Room (Physical Plant / Facilities & Custodial Maintenance Room)—such as a campus facility support room at Cavite State University, Silang Campus—serves as the operational base for building upkeep, repairs, utility monitoring, and custodial services.', 14.2409071, 120.9794593, NULL, 'maintenance', 0, '1st Floor', '215B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:29:54', '2026-12-03 02:43:11'),
(38, 'Resource Generation Office', 1, 'Second Building', 'A Resource Generation Office (RGO / Income Generating Projects Office)—such as the campus resource mobilization and enterprise unit at Cavite State University, Silang Campus—manages revenue-generating initiatives, partnerships, and financial sustainability programs that supplement institutional funding.', 14.2409810, 120.9791762, NULL, 'open', 0, '2nd Floor', '221', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:31:15', '2026-12-02 19:14:50'),
(39, 'Room 222', 2, 'Second Building', 'Classroom located on the 2nd Floor of the Second Building (Room 222). Keywords: room 222, classroom, 222.', 14.2409643, 120.9792394, NULL, 'open', 0, '2nd Floor', '222', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:31:59', '2026-12-03 02:43:11'),
(40, 'Room 223', 2, 'Second Building', 'Classroom located on the 2nd Floor of the Second Building (Room 223). Keywords: room 223, classroom, 223.', 14.2409589, 120.9793185, NULL, 'unknown', 0, '2nd Floor', '223', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:32:29', '2026-12-02 19:14:50'),
(41, 'Room 224', 2, 'Second Building', 'Classroom located on the 2nd Floor of the Second Building (Room 224). Keywords: room 224, classroom, 224.', 14.2409331, 120.9793936, NULL, 'open', 0, '2nd Floor', '224', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:32:55', '2026-12-02 19:14:50'),
(42, 'Room 225', 2, 'Second Building', 'Classroom located on the 2nd Floor of the Second Building (Room 225). Keywords: room 225, classroom, 225.', 14.2409225, 120.9794459, NULL, 'open', 0, '2nd Floor', '225', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:33:40', '2026-12-03 02:43:11'),
(43, 'Admin Office', 1, 'Third Building', 'An Admin Office (Administration Office)—such as the central administrative and executive support hub at Cavite State University – Silang Campus—manages day-to-day campus operations, institutional governance, personnel coordination, and official communications.', 14.2415243, 120.9789106, NULL, 'open', 0, '1st Floor', '311', 'Monday-Thursday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:35:04', '2026-12-02 19:17:26'),
(44, 'Office of the Campus Administrator', 1, 'Third Building', 'An Office of the Campus Administrator—such as the executive leadership office at Cavite State University – Silang Campus—serves as the highest administrative authority on campus, overseeing overall institutional management, academic and operational alignment, and external representation.', 14.2415129, 120.9789698, NULL, 'open', 0, '1st Floor', '312', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:36:46', '2026-12-02 19:14:50'),
(45, 'Office of The Student Affairs and Services', 1, 'Third Building', 'An Office of Student Affairs and Services (OSAS)—such as the student welfare and development unit at Cavite State University – Silang Campus—oversees non-academic student support programs, student governance, discipline, and campus life services that promote holistic student development.', 14.2415048, 120.9790046, NULL, 'open', 0, '1st Floor', '312', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:38:49', '2026-12-02 19:14:50'),
(46, 'Audio and Visual Room', 13, 'Third Building', 'An Audio and Visual Room (AVR)—such as the multimedia presentation and event hall at Cavite State University – Silang Campus—is a specialized facility equipped with sound, projection, and lighting systems designed for lectures, seminars, film screenings, and institutional gatherings.', 14.2414905, 120.9790757, NULL, 'open', 0, '1st Floor', '313', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:40:06', '2026-12-02 19:14:50'),
(47, 'Department Of Tourism And Hospitality Management Faculty Room', 1, 'Third Building', 'Faculty room of the Department of Tourism and Hospitality Management (DTHM) on the 1st Floor of the Third Building (Room 314A). Keywords: DTHM, tourism, hospitality, faculty room, 314A.', 14.2414736, 120.9791669, NULL, 'open', 0, '1st Floor', '314', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:41:08', '2026-12-02 19:14:50'),
(48, 'Room 314 B', 2, 'Third Building', 'Classroom located on the 1st Floor of the Third Building (Room 314B). Keywords: room 314B, classroom, 314B.', 14.2414645, 120.9792139, NULL, 'open', 0, '1st Floor', '314', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:41:31', '2026-12-02 19:14:50'),
(49, 'HRM Laboratory', 3, 'Third Building', 'An HRM Laboratory (Hotel and Restaurant Management / Hospitality Management Laboratory)—such as the specialized culinary and hospitality training facility at Cavite State University – Silang Campus—is a hands-on instructional workspace designed to simulate commercial kitchen, dining, and hospitality operations for hospitality and tourism students.', 14.2414502, 120.9792742, NULL, 'open', 0, '1st Floor', '315', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 02:42:29', '2026-12-02 19:14:50'),
(50, 'Library', 5, 'Third Building', 'A Library (Campus Learning Resource Center)—such as the academic library facility at Cavite State University – Silang Campus—is an instructional and research hub that provides print and digital information resources, quiet study spaces, and information literacy support for students, faculty, and researchers.', 14.2414697, 120.9792782, NULL, 'open', 0, '2nd Floor', NULL, 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 07:36:40', '2026-12-02 19:14:50'),
(51, 'Department of Information Technology Faculty Room', 1, 'Third Building', 'A DIT Faculty Room (Department of Information Technology Faculty Room)—such as the computing and IT faculty workspace at Cavite State University – Silang Campus—is a dedicated academic and administrative hub for Information Technology and Computer Science instructors, program coordinators, and department staff.', 14.2415334, 120.9789322, NULL, 'open', 0, '2nd Floor', '321', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 15:50:27', '2026-12-02 23:37:06'),
(52, 'Computer Laboratory 1', 4, 'Third Building', 'A Computer Laboratory (IT / Computing Laboratory)—such as the hands-on instructional computing facility at Cavite State University – Silang Campus—is a specialized room equipped with networked desktop workstations, development software, and audio-visual presentation tools for practical IT and computer-based coursework.', 14.2415204, 120.9789912, NULL, 'open', 0, '2nd Floor', '322', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 15:51:48', '2026-12-03 02:43:11'),
(53, 'Computer Laboratory 2', 4, 'Third Building', 'A Computer Laboratory (IT / Computing Laboratory)—such as the hands-on instructional computing facility at Cavite State University – Silang Campus—is a specialized room equipped with networked desktop workstations, development software, and audio-visual presentation tools for practical IT and computer-based coursework.', 14.2415074, 120.9790355, NULL, 'open', 0, '2nd Floor', '323', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 15:53:31', '2026-12-03 02:43:11'),
(54, 'Computer Laboratory 3', 4, 'Third Building', 'A Computer Laboratory (IT / Computing Laboratory)—such as the hands-on instructional computing facility at Cavite State University – Silang Campus—is a specialized room equipped with networked desktop workstations, development software, and audio-visual presentation tools for practical IT and computer-based coursework.', 14.2415017, 120.9790757, NULL, 'open', 0, '2nd Floor', '323', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 15:54:17', '2026-12-03 02:43:11'),
(55, 'Computer Laboratory 4', 4, 'Third Building', 'A Computer Laboratory (IT / Computing Laboratory)—such as the hands-on instructional computing facility at Cavite State University – Silang Campus—is a specialized room equipped with networked desktop workstations, development software, and audio-visual presentation tools for practical IT and computer-based coursework.', 14.2414895, 120.9791240, NULL, 'open', 0, '2nd Floor', '324', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 15:54:48', '2026-12-03 02:43:11'),
(56, 'Department of Psychology Faculty Room', 1, 'Third Building', 'A Department of Psychology Faculty Room—such as the psychology faculty workspace at Cavite State University – Silang Campus—is a dedicated academic and administrative workspace for psychology instructors, program coordinators, and department staff.', 14.2415400, 120.9789348, NULL, 'open', 0, '3rd Floor', '331', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:44:09', '2026-12-02 19:14:50'),
(57, 'Psych Laboratory', 3, 'Third Building', 'Psychology laboratory on the 3rd Floor of the Third Building (Room 332). Keywords: psych lab, psychology, laboratory, 332.', 14.2415283, 120.9789951, NULL, 'open', 0, '3rd Floor', '332', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:45:17', '2026-12-02 19:14:50'),
(58, 'Room 333A', 2, 'Third Building', 'Classroom located on the 3rd Floor of the Third Building (Room 333A). Keywords: room 333A, classroom, 333A.', 14.2415207, 120.9790355, NULL, 'open', 0, '3rd Floor', '333A', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:46:08', '2026-12-02 19:14:50'),
(59, 'Room 333B', 2, 'Third Building', 'Classroom located on the 3rd Floor of the Third Building (Room 333B). Keywords: room 333B, classroom, 333B.', 14.2415101, 120.9790716, NULL, 'open', 0, '3rd Floor', '333B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:46:43', '2026-12-02 19:14:50'),
(60, 'Room 334A', 2, 'Third Building', 'Classroom located on the 3rd Floor of the Third Building (Room 334A). Keywords: room 334A, classroom, 334A.', 14.2414999, 120.9791240, NULL, 'open', 0, '3rd Floor', '334A', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:47:09', '2026-12-02 19:14:50'),
(61, 'Room 334B', 2, 'Third Building', 'Classroom located on the 3rd Floor of the Third Building (Room 334B). Keywords: room 334B, classroom, 334B.', 14.2414853, 120.9791710, NULL, 'open', 0, '3rd Floor', '334B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:47:39', '2026-12-02 19:14:50'),
(62, 'Research and Extension Room', 1, 'Third Building', 'Research and Extension office on the 3rd Floor of the Third Building (Room 335). Keywords: research, extension, office, 335.', 14.2414713, 120.9792340, NULL, 'open', 0, '3rd Floor', '335', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:48:57', '2026-12-02 19:14:50'),
(63, 'Room 341', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 341). Keywords: room 341, classroom, 341.', 14.2415491, 120.9789361, NULL, 'open', 0, '4th Floor', '341', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:50:14', '2026-12-02 19:14:50'),
(64, 'Room 342A', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 342A). Keywords: room 342A, classroom, 342A.', 14.2415387, 120.9789897, NULL, 'open', 0, '4th Floor', '342', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:51:42', '2026-12-02 19:14:50'),
(65, 'Room 342B', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 342B). Keywords: room 342B, classroom, 342B.', 14.2415322, 120.9790206, NULL, 'open', 0, '4th Floor', '342B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:52:26', '2026-12-02 19:14:50'),
(66, 'Room 343A', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 343A). Keywords: room 343A, classroom, 343A.', 14.2415204, 120.9790637, NULL, 'open', 0, '4th Floor', '343', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:53:03', '2026-12-02 19:14:50'),
(67, 'Room 343B', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 343B). Keywords: room 343B, classroom, 343B.', 14.2415087, 120.9791066, NULL, 'open', 0, '4th Floor', '343B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:53:47', '2026-12-02 19:14:50'),
(68, 'Tourism Management Mock Room', 3, 'Third Building', 'Tourism Management mock room for practical hospitality and tourism training, on the 4th Floor of the Third Building (Room 344A). Keywords: tourism, mock room, 344A.', 14.2414986, 120.9791468, NULL, 'open', 0, '4th Floor', '344A', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:54:30', '2026-12-03 02:43:11'),
(69, 'Department Of Management Faculty Room', 1, 'Third Building', 'Faculty room of the Department of Management on the 4th Floor of the Third Building (Room 344B). Keywords: management, faculty room, 344B.', 14.2414814, 120.9791978, NULL, 'open', 0, '4th Floor', '344B', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:55:03', '2026-12-02 19:14:50'),
(70, 'Room 345', 2, 'Third Building', 'Classroom located on the 4th Floor of the Third Building (Room 345). Keywords: room 345, classroom, 345.', 14.2414765, 120.9792554, NULL, 'open', 0, '4th Floor', '345', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:55:39', '2026-12-03 02:43:11'),
(71, 'Room 351', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 351). Keywords: room 351, classroom, 351.', 14.2415607, 120.9789388, NULL, 'open', 0, '5th Floor', '351', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:56:50', '2026-12-02 19:14:50'),
(72, 'Room 352', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 352). Keywords: room 352, classroom, 352.', 14.2415467, 120.9789738, NULL, 'open', 0, '5th Floor', '352', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:57:32', '2026-12-02 19:14:50'),
(73, 'Room 353', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 353). Keywords: room 353, classroom, 353.', 14.2415400, 120.9790125, NULL, 'unknown', 0, '5th Floor', '353', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:57:56', '2026-12-02 19:14:50'),
(74, 'Room 354', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 354). Keywords: room 354, classroom, 354.', 14.2415334, 120.9790409, NULL, 'open', 0, '5th Floor', '354', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:58:31', '2026-12-02 19:14:50'),
(75, 'Room 355', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 355). Keywords: room 355, classroom, 355.', 14.2415256, 120.9790757, NULL, 'open', 0, '5th Floor', '355', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:59:01', '2026-12-02 19:14:50'),
(76, 'Room 356', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 356). Keywords: room 356, classroom, 356.', 14.2415204, 120.9791106, NULL, 'open', 0, '5th Floor', '356', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:59:26', '2026-12-02 19:14:50'),
(77, 'Room 357', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 357). Keywords: room 357, classroom, 357.', 14.2415090, 120.9791562, NULL, 'open', 0, '5th Floor', '357', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 16:59:50', '2026-12-02 19:14:50'),
(78, 'Room 358', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 358). Keywords: room 358, classroom, 358.', 14.2415012, 120.9791978, NULL, 'open', 0, '5th Floor', '358', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 17:00:19', '2026-12-02 19:14:50'),
(79, 'Room 359', 2, 'Third Building', 'Classroom located on the 5th Floor of the Third Building (Room 359). Keywords: room 359, classroom, 359.', 14.2414892, 120.9792380, NULL, 'open', 0, '5th Floor', '359', 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 17:00:50', '2026-12-02 19:14:50'),
(80, 'Central Student Government Room', 1, 'Third Building', 'A Central Student Government Room (CSG Room / Campus Student Council Office)—such as the central student leadership hub at Cavite State University – Silang Campus—serves as the official headquarters and operational workspace for the campus-wide student government officers and representatives.', 14.2414822, 120.9792796, NULL, 'open', 0, '5th Floor', NULL, 'Monday-Friday 7:00 AM - 6:00 PM', 'cvsusilang@cvsu.edu.ph', '2026-12-02 17:01:42', '2026-12-02 19:14:50');

-- --------------------------------------------------------

--
-- Table structure for table `campus_notices`
--

CREATE TABLE `campus_notices` (
  `id` int(10) UNSIGNED NOT NULL,
  `title` varchar(160) NOT NULL,
  `body` text NOT NULL,
  `notice_type` enum('info','closure','warning') NOT NULL DEFAULT 'info',
  `starts_at` datetime NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `posted_by` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `crowd_reports`
--

CREATE TABLE `crowd_reports` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED NOT NULL,
  `level` enum('quiet','moderate','crowded') NOT NULL,
  `reporter_hash` char(64) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `crowd_reports`
--

INSERT INTO `crowd_reports` (`id`, `location_id`, `level`, `reporter_hash`, `created_at`) VALUES
(1, 9, 'crowded', 'ad4ad6dcc7505943e08c0d8f3f422c6aba11fe11b71f604329b1467d9bc538f8', '2026-11-30 04:23:36'),
(2, 8, 'crowded', 'ad4ad6dcc7505943e08c0d8f3f422c6aba11fe11b71f604329b1467d9bc538f8', '2026-11-30 04:49:56'),
(3, 8, 'crowded', '7994e1d4820655d2d2213d60fa0140441a3c7a1568b5655a9445c8bdc70d06fb', '2026-11-30 05:08:00'),
(4, 4, 'moderate', 'ad4ad6dcc7505943e08c0d8f3f422c6aba11fe11b71f604329b1467d9bc538f8', '2026-12-01 04:56:31');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED DEFAULT NULL,
  `report_type` enum('wrong_coordinates','outdated_hours','missing_facility','blocked_path','other') NOT NULL DEFAULT 'other',
  `message` text NOT NULL,
  `status` enum('pending','accepted','declined') NOT NULL DEFAULT 'pending',
  `reviewed_by` int(10) UNSIGNED DEFAULT NULL,
  `reviewed_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `location_aliases`
--

CREATE TABLE `location_aliases` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED NOT NULL,
  `alias` varchar(80) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location_aliases`
--

INSERT INTO `location_aliases` (`id`, `location_id`, `alias`) VALUES
(1, 1, 'circle'),
(2, 2, 'guardpost'),
(3, 2, 'main gate'),
(4, 3, 'building 1'),
(5, 4, 'building 2'),
(6, 4, 'clinic'),
(7, 7, 'gym'),
(8, 8, 'canteen'),
(9, 9, 'admin'),
(10, 9, 'building 3'),
(11, 9, 'comlab'),
(12, 9, 'library'),
(13, 10, 'building 4'),
(14, 10, 'hostel'),
(15, 12, 'evacuation');

-- --------------------------------------------------------

--
-- Table structure for table `location_categories`
--

CREATE TABLE `location_categories` (
  `id` int(10) UNSIGNED NOT NULL,
  `category_name` varchar(80) NOT NULL,
  `marker_color` varchar(20) NOT NULL DEFAULT '#173b64'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location_categories`
--

INSERT INTO `location_categories` (`id`, `category_name`, `marker_color`) VALUES
(1, 'Office', '#9c3d60'),
(2, 'Classroom', '#D56989'),
(3, 'Laboratory', '#C2DC80'),
(4, 'Computer Laboratory', '#7a2c49'),
(5, 'Library', '#C2DC80'),
(6, 'Gymnasium', '#D56989'),
(7, 'Canteen', '#C2DC80'),
(8, 'Clinic', '#C2DC80'),
(9, 'Entrance', '#9c3d60'),
(10, 'Parking', '#7a5865'),
(11, 'Restroom', '#7a2c49'),
(12, 'Other', '#C2DC80'),
(13, 'Facility', '#C2DC80'),
(14, 'Campus Cat', '#C2DC80'),
(15, 'Campus Dog', '#C2DC80'),
(16, 'Other Animal', '#D56989'),
(17, 'Evacuation', '#3d8b59'),
(18, 'Building', '#b5547a');

-- --------------------------------------------------------

--
-- Table structure for table `location_rooms`
--

CREATE TABLE `location_rooms` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED NOT NULL,
  `building_name` varchar(120) DEFAULT NULL,
  `floor_label` varchar(60) NOT NULL,
  `room_number` varchar(40) DEFAULT NULL,
  `room_name` varchar(160) NOT NULL,
  `room_type` varchar(60) DEFAULT NULL,
  `notes` varchar(255) DEFAULT NULL,
  `sort_order` int(10) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `location_rooms`
--

INSERT INTO `location_rooms` (`id`, `location_id`, `building_name`, `floor_label`, `room_number`, `room_name`, `room_type`, `notes`, `sort_order`, `created_at`) VALUES
(1, 3, 'First Building', '1st Floor', '111', 'TED Faculty Room', 'Office', 'Teacher Education Department faculty room', 10, '2026-12-01 14:26:27'),
(2, 3, 'First Building', '1st Floor', '112', 'Young Educators Society Office', 'Office', 'YES student organization office', 20, '2026-12-01 14:26:27'),
(3, 3, 'First Building', '1st Floor', '113', 'Room 113', 'Classroom', NULL, 30, '2026-12-01 14:26:27'),
(4, 3, 'First Building', '1st Floor', '114', 'Room 114', 'Classroom', NULL, 40, '2026-12-01 14:26:27'),
(5, 3, 'First Building', '1st Floor', '115', 'Room 115', 'Classroom', NULL, 50, '2026-12-01 14:26:27'),
(6, 3, 'First Building', '2nd Floor', '121', 'Room 121', 'Classroom', NULL, 60, '2026-12-01 14:26:27'),
(7, 3, 'First Building', '2nd Floor', '122', 'Room of Grade 10 Students', 'Classroom', NULL, 70, '2026-12-01 14:26:27'),
(8, 3, 'First Building', '2nd Floor', '123', 'Room of Grade 9 Students', 'Classroom', NULL, 80, '2026-12-01 14:26:27'),
(9, 3, 'First Building', '2nd Floor', '124', 'Room of Grade 8 Students', 'Classroom', NULL, 90, '2026-12-01 14:26:27'),
(10, 3, 'First Building', '2nd Floor', '125', 'Room of Grade 7 Students', 'Classroom', NULL, 100, '2026-12-01 14:26:27'),
(11, 4, 'Second Building', '1st Floor', '211', 'Supply Office', 'Office', NULL, 10, '2026-12-01 14:26:27'),
(12, 4, 'Second Building', '1st Floor', '212', 'Room 212', 'Classroom', NULL, 20, '2026-12-01 14:26:27'),
(13, 4, 'Second Building', '1st Floor', '213', 'Room 213', 'Classroom', NULL, 30, '2026-12-01 14:26:27'),
(14, 4, 'Second Building', '1st Floor', '214', 'Room 214', 'Classroom', NULL, 40, '2026-12-01 14:26:27'),
(15, 4, 'Second Building', '1st Floor', '215A', 'Clinic', 'Clinic', 'Campus clinic and first aid', 50, '2026-12-01 14:26:27'),
(16, 4, 'Second Building', '1st Floor', '215B', 'Maintenance Room', 'Facility', NULL, 60, '2026-12-01 14:26:27'),
(17, 4, 'Second Building', '2nd Floor', '221', 'Resource Generation Office', 'Office', NULL, 70, '2026-12-01 14:26:27'),
(18, 4, 'Second Building', '2nd Floor', '222', 'Room 222', 'Classroom', NULL, 80, '2026-12-01 14:26:27'),
(19, 4, 'Second Building', '2nd Floor', '223', 'Room 223', 'Classroom', NULL, 90, '2026-12-01 14:26:27'),
(20, 4, 'Second Building', '2nd Floor', '224', 'Room 224', 'Classroom', NULL, 100, '2026-12-01 14:26:27'),
(21, 4, 'Second Building', '2nd Floor', '225', 'Room 225', 'Classroom', NULL, 110, '2026-12-01 14:26:27'),
(22, 4, 'Second Building', '2nd Floor', 'CR', 'Female\'s Restroom', 'Restroom', 'Campus dog is often nearby', 120, '2026-12-01 14:26:27'),
(23, 7, 'Gymnasium', 'Behind the Stage', NULL, 'Quality Assurance and Accreditation Office', 'Office', 'Located behind the gymnasium stage', 10, '2026-12-01 14:26:27'),
(24, 9, 'Third Building', '1st Floor', '311', 'Admin Office', 'Office', NULL, 10, '2026-12-01 14:26:27'),
(25, 9, 'Third Building', '1st Floor', '312A', 'Office of the Campus Administrator', 'Office', NULL, 20, '2026-12-01 14:26:27'),
(26, 9, 'Third Building', '1st Floor', '312B', 'Office of the Student Affairs and Services', 'Office', 'OSAS', 30, '2026-12-01 14:26:27'),
(27, 9, 'Third Building', '1st Floor', '313', 'Audio and Visual Room', 'Facility', 'AVR', 40, '2026-12-01 14:26:27'),
(28, 9, 'Third Building', '1st Floor', '314A', 'Department of Tourism and Hospitality Management Faculty Room', 'Office', 'DTHM Faculty Room', 50, '2026-12-01 14:26:27'),
(29, 9, 'Third Building', '1st Floor', '314B', 'Room 314B', 'Classroom', NULL, 60, '2026-12-01 14:26:27'),
(30, 9, 'Third Building', '1st Floor', '315', 'HRM Laboratory', 'Laboratory', NULL, 70, '2026-12-01 14:26:27'),
(31, 9, 'Third Building', '2nd Floor', '321', 'Department of Information Technology Faculty Room', 'Office', 'DIT Faculty Room', 80, '2026-12-01 14:26:27'),
(32, 9, 'Third Building', '2nd Floor', 'ComLab 1', 'Computer Lab 1', 'Computer Laboratory', NULL, 90, '2026-12-01 14:26:27'),
(33, 9, 'Third Building', '2nd Floor', 'ComLab 2', 'Computer Lab 2', 'Computer Laboratory', NULL, 100, '2026-12-01 14:26:27'),
(34, 9, 'Third Building', '2nd Floor', 'ComLab 3', 'Computer Lab 3', 'Computer Laboratory', NULL, 110, '2026-12-01 14:26:27'),
(35, 9, 'Third Building', '2nd Floor', 'ComLab 4', 'Computer Lab 4', 'Computer Laboratory', NULL, 120, '2026-12-01 14:26:27'),
(36, 9, 'Third Building', '2nd Floor', '325', 'Library', 'Library', 'Campus Library', 130, '2026-12-01 14:26:27'),
(37, 9, 'Third Building', '3rd Floor', '331', 'Department of Psychology Faculty Room', 'Office', NULL, 140, '2026-12-01 14:26:27'),
(38, 9, 'Third Building', '3rd Floor', '332', 'Psych Laboratory', 'Laboratory', 'Psychology Laboratory', 150, '2026-12-01 14:26:27'),
(39, 9, 'Third Building', '3rd Floor', '333A', 'Room 333A', 'Classroom', NULL, 160, '2026-12-01 14:26:27'),
(40, 9, 'Third Building', '3rd Floor', '333B', 'Room 333B', 'Classroom', NULL, 170, '2026-12-01 14:26:27'),
(41, 9, 'Third Building', '3rd Floor', '334A', 'Room 334A', 'Classroom', NULL, 180, '2026-12-01 14:26:27'),
(42, 9, 'Third Building', '3rd Floor', '334B', 'Room 334B', 'Classroom', NULL, 190, '2026-12-01 14:26:27'),
(43, 9, 'Third Building', '3rd Floor', '335', 'Research and Extension Office', 'Office', NULL, 200, '2026-12-01 14:26:27'),
(44, 9, 'Third Building', '4th Floor', '341', 'Room 341', 'Classroom', NULL, 210, '2026-12-01 14:26:27'),
(45, 9, 'Third Building', '4th Floor', '342A', 'Room 342A', 'Classroom', NULL, 220, '2026-12-01 14:26:27'),
(46, 9, 'Third Building', '4th Floor', '342B', 'Room 342B', 'Classroom', NULL, 230, '2026-12-01 14:26:27'),
(47, 9, 'Third Building', '4th Floor', '343A', 'Room 343A', 'Classroom', NULL, 240, '2026-12-01 14:26:27'),
(48, 9, 'Third Building', '4th Floor', '343B', 'Room 343B', 'Classroom', NULL, 250, '2026-12-01 14:26:27'),
(49, 9, 'Third Building', '4th Floor', '344A', 'Tourism Management Mock Room', 'Laboratory', NULL, 260, '2026-12-01 14:26:27'),
(50, 9, 'Third Building', '4th Floor', '344B', 'Department of Management Faculty Room', 'Office', NULL, 270, '2026-12-01 14:26:27'),
(51, 9, 'Third Building', '4th Floor', '345', 'Room 345', 'Classroom', NULL, 280, '2026-12-01 14:26:27'),
(52, 9, 'Third Building', '5th Floor', '351', 'Room 351', 'Classroom', NULL, 290, '2026-12-01 14:26:27'),
(53, 9, 'Third Building', '5th Floor', '352', 'Room 352', 'Classroom', NULL, 300, '2026-12-01 14:26:27'),
(54, 9, 'Third Building', '5th Floor', '353', 'Room 353', 'Classroom', NULL, 310, '2026-12-01 14:26:27'),
(55, 9, 'Third Building', '5th Floor', '354', 'Room 354', 'Classroom', NULL, 320, '2026-12-01 14:26:27'),
(56, 9, 'Third Building', '5th Floor', '355', 'Room 355', 'Classroom', NULL, 330, '2026-12-01 14:26:27'),
(57, 9, 'Third Building', '5th Floor', '356', 'Room 356', 'Classroom', NULL, 340, '2026-12-01 14:26:27'),
(58, 9, 'Third Building', '5th Floor', '357', 'Room 357', 'Classroom', NULL, 350, '2026-12-01 14:26:27'),
(59, 9, 'Third Building', '5th Floor', '358', 'Room 358', 'Classroom', NULL, 360, '2026-12-01 14:26:27'),
(60, 9, 'Third Building', '5th Floor', '359', 'Room 359', 'Classroom', NULL, 370, '2026-12-01 14:26:27'),
(61, 9, 'Third Building', '5th Floor', 'CSG', 'Central Student Government Room', 'Office', 'CSG Office', 380, '2026-12-01 14:26:27');

-- --------------------------------------------------------

--
-- Table structure for table `navigation_history`
--

CREATE TABLE `navigation_history` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(10) UNSIGNED DEFAULT NULL,
  `destination_location_id` int(10) UNSIGNED DEFAULT NULL,
  `visited_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notice_locations`
--

CREATE TABLE `notice_locations` (
  `notice_id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `notice_path_edges`
--

CREATE TABLE `notice_path_edges` (
  `notice_id` int(10) UNSIGNED NOT NULL,
  `edge_id` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `path_edges`
--

CREATE TABLE `path_edges` (
  `id` int(10) UNSIGNED NOT NULL,
  `from_node` int(10) UNSIGNED NOT NULL,
  `to_node` int(10) UNSIGNED NOT NULL,
  `distance_m` decimal(8,2) NOT NULL,
  `stairs` tinyint(1) NOT NULL DEFAULT 0,
  `closed` tinyint(1) NOT NULL DEFAULT 0,
  `condition_note` varchar(160) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `path_nodes`
--

CREATE TABLE `path_nodes` (
  `id` int(10) UNSIGNED NOT NULL,
  `node_name` varchar(120) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `path_nodes`
--

INSERT INTO `path_nodes` (`id`, `node_name`, `latitude`, `longitude`) VALUES
(1, 'CvSU Silang Circle', 14.2403753, 120.9785324);

-- --------------------------------------------------------

--
-- Table structure for table `routes`
--

CREATE TABLE `routes` (
  `id` int(10) UNSIGNED NOT NULL,
  `route_name` varchar(160) NOT NULL,
  `start_location_id` int(10) UNSIGNED DEFAULT NULL,
  `destination_location_id` int(10) UNSIGNED DEFAULT NULL,
  `route_type` enum('shortest','fastest','accessible') NOT NULL DEFAULT 'shortest',
  `distance_m` decimal(8,2) DEFAULT NULL,
  `est_seconds` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `search_logs`
--

CREATE TABLE `search_logs` (
  `id` int(10) UNSIGNED NOT NULL,
  `location_id` int(10) UNSIGNED DEFAULT NULL,
  `searched_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(10) UNSIGNED NOT NULL,
  `full_name` varchar(150) NOT NULL,
  `username` varchar(80) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','editor') NOT NULL DEFAULT 'editor',
  `active` tinyint(1) NOT NULL DEFAULT 1,
  `last_login_at` datetime DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `full_name`, `username`, `password_hash`, `role`, `active`, `last_login_at`, `created_at`) VALUES
(1, 'CVSU Silang Administrator', 'Admin', '$2y$10$8KiRbaiMop30Q7baSN1Qoe0OgvI/IqZpDD2yxG33e.cB7K8a1esom', 'admin', 1, '2026-12-03 07:27:09', '2026-11-30 11:40:56');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `idx_audit_table` (`table_name`,`record_id`),
  ADD KEY `idx_audit_date` (`created_at`);

--
-- Indexes for table `building_images`
--
ALTER TABLE `building_images`
  ADD PRIMARY KEY (`id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `campus_locations`
--
ALTER TABLE `campus_locations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `entrance_node_id` (`entrance_node_id`),
  ADD KEY `idx_location_name` (`location_name`),
  ADD KEY `idx_location_status` (`status`);

--
-- Indexes for table `campus_notices`
--
ALTER TABLE `campus_notices`
  ADD PRIMARY KEY (`id`),
  ADD KEY `posted_by` (`posted_by`),
  ADD KEY `idx_notice_active` (`active`,`starts_at`,`expires_at`);

--
-- Indexes for table `crowd_reports`
--
ALTER TABLE `crowd_reports`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_crowd_recent` (`location_id`,`created_at`),
  ADD KEY `idx_crowd_reporter` (`reporter_hash`,`location_id`,`created_at`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `reviewed_by` (`reviewed_by`),
  ADD KEY `idx_feedback_status` (`status`);

--
-- Indexes for table `location_aliases`
--
ALTER TABLE `location_aliases`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_location_alias` (`location_id`,`alias`),
  ADD KEY `idx_alias` (`alias`);

--
-- Indexes for table `location_categories`
--
ALTER TABLE `location_categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `category_name` (`category_name`);

--
-- Indexes for table `location_rooms`
--
ALTER TABLE `location_rooms`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_rooms_location` (`location_id`,`sort_order`);

--
-- Indexes for table `navigation_history`
--
ALTER TABLE `navigation_history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `destination_location_id` (`destination_location_id`);

--
-- Indexes for table `notice_locations`
--
ALTER TABLE `notice_locations`
  ADD PRIMARY KEY (`notice_id`,`location_id`),
  ADD KEY `location_id` (`location_id`);

--
-- Indexes for table `notice_path_edges`
--
ALTER TABLE `notice_path_edges`
  ADD PRIMARY KEY (`notice_id`,`edge_id`),
  ADD KEY `edge_id` (`edge_id`);

--
-- Indexes for table `path_edges`
--
ALTER TABLE `path_edges`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `uq_edge` (`from_node`,`to_node`),
  ADD KEY `to_node` (`to_node`);

--
-- Indexes for table `path_nodes`
--
ALTER TABLE `path_nodes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `routes`
--
ALTER TABLE `routes`
  ADD PRIMARY KEY (`id`),
  ADD KEY `start_location_id` (`start_location_id`),
  ADD KEY `destination_location_id` (`destination_location_id`);

--
-- Indexes for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `location_id` (`location_id`),
  ADD KEY `idx_search_date` (`searched_at`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `audit_log`
--
ALTER TABLE `audit_log`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=299;

--
-- AUTO_INCREMENT for table `building_images`
--
ALTER TABLE `building_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=154;

--
-- AUTO_INCREMENT for table `campus_locations`
--
ALTER TABLE `campus_locations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=81;

--
-- AUTO_INCREMENT for table `campus_notices`
--
ALTER TABLE `campus_notices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crowd_reports`
--
ALTER TABLE `crowd_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `location_aliases`
--
ALTER TABLE `location_aliases`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `location_categories`
--
ALTER TABLE `location_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `location_rooms`
--
ALTER TABLE `location_rooms`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=62;

--
-- AUTO_INCREMENT for table `navigation_history`
--
ALTER TABLE `navigation_history`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `path_edges`
--
ALTER TABLE `path_edges`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `path_nodes`
--
ALTER TABLE `path_nodes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `routes`
--
ALTER TABLE `routes`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `search_logs`
--
ALTER TABLE `search_logs`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `audit_log`
--
ALTER TABLE `audit_log`
  ADD CONSTRAINT `audit_log_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `building_images`
--
ALTER TABLE `building_images`
  ADD CONSTRAINT `building_images_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `campus_locations`
--
ALTER TABLE `campus_locations`
  ADD CONSTRAINT `campus_locations_ibfk_1` FOREIGN KEY (`category_id`) REFERENCES `location_categories` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `campus_locations_ibfk_2` FOREIGN KEY (`entrance_node_id`) REFERENCES `path_nodes` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `campus_notices`
--
ALTER TABLE `campus_notices`
  ADD CONSTRAINT `campus_notices_ibfk_1` FOREIGN KEY (`posted_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `crowd_reports`
--
ALTER TABLE `crowd_reports`
  ADD CONSTRAINT `crowd_reports_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`reviewed_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `location_aliases`
--
ALTER TABLE `location_aliases`
  ADD CONSTRAINT `location_aliases_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `location_rooms`
--
ALTER TABLE `location_rooms`
  ADD CONSTRAINT `location_rooms_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `navigation_history`
--
ALTER TABLE `navigation_history`
  ADD CONSTRAINT `navigation_history_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `navigation_history_ibfk_2` FOREIGN KEY (`destination_location_id`) REFERENCES `campus_locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `notice_locations`
--
ALTER TABLE `notice_locations`
  ADD CONSTRAINT `notice_locations_ibfk_1` FOREIGN KEY (`notice_id`) REFERENCES `campus_notices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notice_locations_ibfk_2` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `notice_path_edges`
--
ALTER TABLE `notice_path_edges`
  ADD CONSTRAINT `notice_path_edges_ibfk_1` FOREIGN KEY (`notice_id`) REFERENCES `campus_notices` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `notice_path_edges_ibfk_2` FOREIGN KEY (`edge_id`) REFERENCES `path_edges` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `path_edges`
--
ALTER TABLE `path_edges`
  ADD CONSTRAINT `path_edges_ibfk_1` FOREIGN KEY (`from_node`) REFERENCES `path_nodes` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `path_edges_ibfk_2` FOREIGN KEY (`to_node`) REFERENCES `path_nodes` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `routes`
--
ALTER TABLE `routes`
  ADD CONSTRAINT `routes_ibfk_1` FOREIGN KEY (`start_location_id`) REFERENCES `campus_locations` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `routes_ibfk_2` FOREIGN KEY (`destination_location_id`) REFERENCES `campus_locations` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `search_logs`
--
ALTER TABLE `search_logs`
  ADD CONSTRAINT `search_logs_ibfk_1` FOREIGN KEY (`location_id`) REFERENCES `campus_locations` (`id`) ON DELETE SET NULL;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
