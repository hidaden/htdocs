-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 03, 2025 lúc 05:38 PM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `attendance_db`
--
CREATE DATABASE IF NOT EXISTS `attendance_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci;
USE `attendance_db`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `check_in_time` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('present','absent','late') DEFAULT 'present',
  `confidence_score` float DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `attendance`
--

INSERT INTO `attendance` (`attendance_id`, `session_id`, `student_id`, `check_in_time`, `status`, `confidence_score`) VALUES
(1, 2, 1, '2025-12-03 11:05:51', 'present', 63.1477),
(2, 3, 1, '2025-12-03 11:07:30', 'present', 59.7637),
(3, 3, 2, '2025-12-03 11:07:34', 'present', 51.6784),
(4, 4, 1, '2025-12-03 11:07:46', 'present', 52.5054),
(5, 4, 2, '2025-12-03 11:07:46', 'present', 50.4014),
(6, 5, 2, '2025-12-03 11:08:20', 'present', 53.1749),
(7, 7, 1, '2025-12-03 11:23:20', 'present', 54.6821),
(8, 8, 1, '2025-12-03 11:24:50', 'present', 56.1138),
(9, 8, 2, '2025-12-03 11:25:03', 'absent', NULL),
(10, 9, 2, '2025-12-03 11:28:47', 'present', 52.3242),
(11, 9, 1, '2025-12-03 11:28:54', 'absent', NULL),
(12, 10, 1, '2025-12-03 11:46:38', 'present', 53.914),
(13, 10, 2, '2025-12-03 11:46:48', 'absent', NULL),
(14, 11, 2, '2025-12-03 11:49:51', 'present', NULL),
(15, 11, 1, '2025-12-03 11:49:51', 'present', NULL),
(16, 12, 1, '2025-12-03 11:52:00', 'present', 50.4345),
(17, 14, 1, '2025-12-03 11:55:50', 'present', 53.1497),
(18, 15, 1, '2025-12-03 11:58:20', 'present', 51.0319),
(19, 16, 1, '2025-12-03 11:59:16', 'present', 50.2943),
(20, 16, 2, '2025-12-03 11:59:18', 'present', 100),
(21, 17, 2, '2025-12-03 11:59:42', 'present', 88),
(22, 18, 1, '2025-12-03 12:04:02', 'present', 52.0706),
(23, 19, 1, '2025-12-03 12:05:11', 'present', 50.5164),
(24, 19, 2, '2025-12-03 12:05:17', 'present', 50.2668),
(25, 20, 1, '2025-12-03 12:08:07', 'present', 50.6592),
(26, 21, 2, '2025-12-03 12:09:52', 'present', 60.8396),
(27, 21, 1, '2025-12-03 12:09:55', 'present', 53.8955),
(28, 22, 2, '2025-12-03 12:15:17', 'present', 57.6873),
(29, 22, 1, '2025-12-03 12:15:37', 'absent', 56.5413),
(30, 23, 2, '2025-12-03 12:15:44', 'present', 50.3852),
(31, 23, 1, '2025-12-03 12:15:48', 'present', 51.9936),
(32, 24, 8, '2025-11-12 00:15:00', 'present', 63.9528),
(33, 24, 9, '2025-11-12 00:08:00', 'present', 73.6496),
(34, 24, 10, '2025-11-12 00:10:00', 'present', 92.6007),
(35, 24, 13, '2025-11-12 00:06:00', 'present', 70.7111),
(36, 24, 14, '2025-11-12 00:07:00', 'present', 77.9149),
(37, 24, 18, '2025-12-03 13:55:45', 'absent', NULL),
(38, 24, 19, '2025-11-12 00:01:00', 'present', 79.7279),
(39, 24, 20, '2025-11-12 00:04:00', 'present', 94.94),
(40, 25, 8, '2025-11-19 00:11:00', 'present', 64.6612),
(41, 25, 9, '2025-11-19 00:03:00', 'present', 77.4096),
(42, 25, 10, '2025-12-03 13:55:45', 'absent', NULL),
(43, 25, 13, '2025-11-19 00:12:00', 'present', 78.4407),
(44, 25, 14, '2025-11-19 00:04:00', 'present', 92.5992),
(45, 25, 18, '2025-11-19 00:00:00', 'present', 65.4558),
(46, 25, 19, '2025-12-03 13:55:45', 'absent', NULL),
(47, 25, 20, '2025-11-19 00:06:00', 'present', 72.3132),
(48, 26, 8, '2025-12-03 13:55:45', 'absent', NULL),
(49, 26, 9, '2025-11-26 00:09:00', 'present', 78.2198),
(50, 26, 10, '2025-11-26 00:02:00', 'present', 81.2619),
(51, 26, 13, '2025-11-26 00:05:00', 'present', 92.6721),
(52, 26, 14, '2025-11-26 00:15:00', 'present', 65.7534),
(53, 26, 18, '2025-11-26 00:12:00', 'present', 68.0075),
(54, 26, 19, '2025-11-26 00:10:00', 'present', 90.3746),
(55, 26, 20, '2025-11-26 00:03:00', 'present', 87.3497),
(56, 27, 8, '2025-11-12 00:01:00', 'present', 66.5781),
(57, 27, 11, '2025-11-12 00:05:00', 'present', 75.3626),
(58, 27, 13, '2025-11-12 00:09:00', 'present', 92.5195),
(59, 27, 15, '2025-11-12 00:13:00', 'present', 76.0867),
(60, 27, 18, '2025-12-03 13:55:45', 'absent', NULL),
(61, 27, 21, '2025-11-12 00:07:00', 'present', 74.6739),
(62, 28, 8, '2025-11-19 00:00:00', 'present', 65.6544),
(63, 28, 11, '2025-11-19 00:07:00', 'present', 72.801),
(64, 28, 13, '2025-11-19 00:02:00', 'present', 63.078),
(65, 28, 15, '2025-11-19 00:11:00', 'present', 83.4209),
(66, 28, 18, '2025-12-03 13:55:45', 'absent', NULL),
(67, 28, 21, '2025-11-19 00:02:00', 'present', 81.4503),
(68, 29, 8, '2025-11-26 00:00:00', 'present', 81.2795),
(69, 29, 11, '2025-12-03 13:55:45', 'absent', NULL),
(70, 29, 13, '2025-11-26 00:00:00', 'present', 81.8025),
(71, 29, 15, '2025-11-26 00:15:00', 'present', 93.8524),
(72, 29, 18, '2025-11-26 00:07:00', 'present', 74.8394),
(73, 29, 21, '2025-11-26 00:03:00', 'present', 73.5354),
(74, 30, 9, '2025-11-12 00:13:00', 'present', 81.5586),
(75, 30, 10, '2025-12-03 13:55:45', 'absent', NULL),
(76, 30, 12, '2025-11-12 00:00:00', 'present', 65.4852),
(77, 30, 14, '2025-11-12 00:09:00', 'present', 84.7359),
(78, 30, 16, '2025-11-12 00:03:00', 'present', 87.5271),
(79, 30, 19, '2025-11-12 00:01:00', 'present', 88.481),
(80, 30, 22, '2025-11-12 00:00:00', 'present', 85.0591),
(81, 31, 9, '2025-11-19 00:03:00', 'present', 77.1327),
(82, 31, 10, '2025-12-03 13:55:45', 'absent', NULL),
(83, 31, 12, '2025-11-19 00:09:00', 'present', 86.3855),
(84, 31, 14, '2025-11-19 00:02:00', 'present', 62.6697),
(85, 31, 16, '2025-11-19 00:10:00', 'present', 65.1689),
(86, 31, 19, '2025-11-19 00:14:00', 'present', 73.7246),
(87, 31, 22, '2025-11-19 00:06:00', 'present', 91.2554),
(88, 32, 9, '2025-12-03 13:55:45', 'absent', NULL),
(89, 32, 10, '2025-11-26 00:00:00', 'present', 88.0251),
(90, 32, 12, '2025-11-26 00:15:00', 'present', 60.7219),
(91, 32, 14, '2025-11-26 00:04:00', 'present', 88.2319),
(92, 32, 16, '2025-11-26 00:00:00', 'present', 89.2657),
(93, 32, 19, '2025-11-26 00:02:00', 'present', 63.6472),
(94, 32, 22, '2025-11-26 00:06:00', 'present', 81.5993),
(95, 33, 8, '2025-11-12 00:10:00', 'present', 84.7824),
(96, 33, 9, '2025-11-12 00:04:00', 'present', 73.0118),
(97, 33, 13, '2025-11-12 00:01:00', 'present', 84.3751),
(98, 33, 14, '2025-12-03 13:55:45', 'absent', NULL),
(99, 33, 18, '2025-11-12 00:15:00', 'present', 65.5535),
(100, 34, 8, '2025-12-03 13:55:45', 'absent', NULL),
(101, 34, 9, '2025-11-19 00:13:00', 'present', 80.4912),
(102, 34, 13, '2025-11-19 00:11:00', 'present', 62.5073),
(103, 34, 14, '2025-11-19 00:01:00', 'present', 81.5517),
(104, 34, 18, '2025-11-19 00:00:00', 'present', 81.7934),
(105, 35, 8, '2025-12-03 13:55:45', 'absent', NULL),
(106, 35, 9, '2025-11-26 00:04:00', 'present', 75.7881),
(107, 35, 13, '2025-11-26 00:07:00', 'present', 69.8698),
(108, 35, 14, '2025-11-26 00:07:00', 'present', 94.661),
(109, 35, 18, '2025-11-26 00:14:00', 'present', 68.256),
(110, 36, 20, '2025-12-03 13:55:45', 'absent', NULL),
(111, 36, 23, '2025-11-12 00:01:00', 'present', 73.6137),
(112, 36, 24, '2025-11-12 00:07:00', 'present', 76.7529),
(113, 36, 25, '2025-11-12 00:02:00', 'present', 81.0497),
(114, 36, 26, '2025-11-12 00:02:00', 'present', 65.7347),
(115, 36, 27, '2025-11-12 00:09:00', 'present', 91.241),
(116, 37, 20, '2025-11-19 00:09:00', 'present', 88.8379),
(117, 37, 23, '2025-11-19 00:11:00', 'present', 61.9947),
(118, 37, 24, '2025-11-19 00:09:00', 'present', 90.0248),
(119, 37, 25, '2025-11-19 00:12:00', 'present', 67.9746),
(120, 37, 26, '2025-12-03 13:55:45', 'absent', NULL),
(121, 37, 27, '2025-11-19 00:14:00', 'present', 85.9301),
(122, 38, 20, '2025-11-26 00:06:00', 'present', 67.6556),
(123, 38, 23, '2025-11-26 00:09:00', 'present', 75.2029),
(124, 38, 24, '2025-11-26 00:15:00', 'present', 76.9347),
(125, 38, 25, '2025-11-26 00:00:00', 'present', 75.947),
(126, 38, 26, '2025-11-26 00:15:00', 'present', 88.8961),
(127, 38, 27, '2025-12-03 13:55:45', 'absent', NULL),
(128, 39, 8, '2025-11-12 00:03:00', 'present', 78.5024),
(129, 39, 9, '2025-11-12 00:12:00', 'present', 73.1704),
(130, 39, 13, '2025-11-12 00:09:00', 'present', 85.7669),
(131, 39, 18, '2025-11-12 00:09:00', 'present', 84.4113),
(132, 39, 23, '2025-11-12 00:09:00', 'present', 92.6997),
(133, 39, 24, '2025-12-03 13:55:45', 'absent', NULL),
(134, 40, 8, '2025-12-03 13:55:45', 'absent', NULL),
(135, 40, 9, '2025-11-19 00:05:00', 'present', 84.3818),
(136, 40, 13, '2025-11-19 00:01:00', 'present', 66.3584),
(137, 40, 18, '2025-11-19 00:11:00', 'present', 72.0226),
(138, 40, 23, '2025-12-03 13:55:45', 'absent', NULL),
(139, 40, 24, '2025-11-19 00:05:00', 'present', 63.3423),
(140, 41, 8, '2025-11-26 00:00:00', 'present', 70.6462),
(141, 41, 9, '2025-11-26 00:15:00', 'present', 88.1218),
(142, 41, 13, '2025-12-03 13:55:45', 'absent', NULL),
(143, 41, 18, '2025-11-26 00:15:00', 'present', 60.9011),
(144, 41, 23, '2025-11-26 00:00:00', 'present', 86.0616),
(145, 41, 24, '2025-11-26 00:12:00', 'present', 71.968);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `classes`
--

CREATE TABLE `classes` (
  `class_id` int(11) NOT NULL,
  `class_code` varchar(20) NOT NULL,
  `class_name` varchar(100) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `total_sessions` int(11) NOT NULL,
  `credits` int(11) NOT NULL,
  `max_students` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `academic_year` varchar(9) NOT NULL,
  `schedule` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`schedule`)),
  `status` enum('pending','approved','rejected') DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `classes`
--

INSERT INTO `classes` (`class_id`, `class_code`, `class_name`, `teacher_id`, `total_sessions`, `credits`, `max_students`, `semester`, `academic_year`, `schedule`, `status`, `created_at`) VALUES
(1, 'toan2025', 'Toán', 9, 3, 2, 40, 1, '2025-2026', '[{\"day\": \"Th\\u1ee9 2\", \"from\": 1, \"to\": 3, \"session\": \"morning\"}]', 'approved', '2025-12-03 10:00:39'),
(2, 'AI2025', 'Trí tuệ nhân tạo', 9, 4, 3, 40, 1, '2025-2026', '[{\"day\": \"Th\\u1ee9 4\", \"from\": 6, \"to\": 9, \"session\": \"morning\"}]', 'approved', '2025-12-03 11:27:14'),
(3, 'IT301', 'Cấu trúc dữ liệu và Giải thuật', 12, 3, 2, 40, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 2\", \"from\": 1, \"to\": 3, \"session\": \"morning\"}, {\"day\": \"Th\\u1ee9 5\", \"from\": 1, \"to\": 3, \"session\": \"morning\"}]', 'approved', '2025-12-03 13:55:45'),
(4, 'IT302', 'Lập trình Hướng đối tượng', 13, 4, 3, 35, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 3\", \"from\": 6, \"to\": 9, \"session\": \"afternoon\"}]', 'approved', '2025-12-03 13:55:45'),
(5, 'IT303', 'Cơ sở dữ liệu', 12, 3, 2, 40, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 4\", \"from\": 1, \"to\": 3, \"session\": \"morning\"}]', 'approved', '2025-12-03 13:55:45'),
(6, 'IT304', 'Mạng máy tính', 15, 2, 1, 30, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 6\", \"from\": 6, \"to\": 7, \"session\": \"afternoon\"}]', 'approved', '2025-12-03 13:55:45'),
(7, 'AI301', 'Học máy cơ bản', 14, 4, 3, 25, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 2\", \"from\": 6, \"to\": 9, \"session\": \"afternoon\"}]', 'approved', '2025-12-03 13:55:45'),
(8, 'EN301', 'Tiếng Anh chuyên ngành', 16, 2, 1, 45, 1, '2024-2025', '[{\"day\": \"Th\\u1ee9 7\", \"from\": 1, \"to\": 2, \"session\": \"morning\"}]', 'approved', '2025-12-03 13:55:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `class_enrollments`
--

CREATE TABLE `class_enrollments` (
  `enrollment_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `enrollment_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('enrolled','dropped') DEFAULT 'enrolled'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `class_enrollments`
--

INSERT INTO `class_enrollments` (`enrollment_id`, `class_id`, `student_id`, `enrollment_date`, `status`) VALUES
(1, 1, 1, '2025-12-03 10:14:31', 'enrolled'),
(2, 1, 2, '2025-12-03 11:24:31', 'enrolled'),
(3, 2, 1, '2025-12-03 12:07:18', 'enrolled'),
(4, 3, 8, '2025-12-03 13:55:45', 'enrolled'),
(5, 3, 9, '2025-12-03 13:55:45', 'enrolled'),
(6, 3, 10, '2025-12-03 13:55:45', 'enrolled'),
(7, 3, 13, '2025-12-03 13:55:45', 'enrolled'),
(8, 3, 14, '2025-12-03 13:55:45', 'enrolled'),
(9, 3, 18, '2025-12-03 13:55:45', 'enrolled'),
(10, 3, 19, '2025-12-03 13:55:45', 'enrolled'),
(11, 3, 20, '2025-12-03 13:55:45', 'enrolled'),
(12, 4, 8, '2025-12-03 13:55:45', 'enrolled'),
(13, 4, 11, '2025-12-03 13:55:45', 'enrolled'),
(14, 4, 13, '2025-12-03 13:55:45', 'enrolled'),
(15, 4, 15, '2025-12-03 13:55:45', 'enrolled'),
(16, 4, 18, '2025-12-03 13:55:45', 'enrolled'),
(17, 4, 21, '2025-12-03 13:55:45', 'enrolled'),
(18, 5, 9, '2025-12-03 13:55:45', 'enrolled'),
(19, 5, 10, '2025-12-03 13:55:45', 'enrolled'),
(20, 5, 12, '2025-12-03 13:55:45', 'enrolled'),
(21, 5, 14, '2025-12-03 13:55:45', 'enrolled'),
(22, 5, 16, '2025-12-03 13:55:45', 'enrolled'),
(23, 5, 19, '2025-12-03 13:55:45', 'enrolled'),
(24, 5, 22, '2025-12-03 13:55:45', 'enrolled'),
(25, 6, 8, '2025-12-03 13:55:45', 'enrolled'),
(26, 6, 9, '2025-12-03 13:55:45', 'enrolled'),
(27, 6, 13, '2025-12-03 13:55:45', 'enrolled'),
(28, 6, 14, '2025-12-03 13:55:45', 'enrolled'),
(29, 6, 18, '2025-12-03 13:55:45', 'enrolled'),
(30, 7, 23, '2025-12-03 13:55:45', 'enrolled'),
(31, 7, 24, '2025-12-03 13:55:45', 'enrolled'),
(32, 7, 25, '2025-12-03 13:55:45', 'enrolled'),
(33, 7, 26, '2025-12-03 13:55:45', 'enrolled'),
(34, 7, 27, '2025-12-03 13:55:45', 'enrolled'),
(35, 7, 20, '2025-12-03 13:55:45', 'enrolled'),
(36, 8, 8, '2025-12-03 13:55:45', 'enrolled'),
(37, 8, 9, '2025-12-03 13:55:45', 'enrolled'),
(38, 8, 13, '2025-12-03 13:55:45', 'enrolled'),
(39, 8, 18, '2025-12-03 13:55:45', 'enrolled'),
(40, 8, 23, '2025-12-03 13:55:45', 'enrolled'),
(41, 8, 24, '2025-12-03 13:55:45', 'enrolled');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `email_logs`
--

CREATE TABLE `email_logs` (
  `log_id` int(11) NOT NULL,
  `session_id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `sent_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `email_status` enum('sent','failed') DEFAULT 'sent'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `registration_period`
--

CREATE TABLE `registration_period` (
  `id` int(11) NOT NULL,
  `start_datetime` datetime NOT NULL,
  `end_datetime` datetime NOT NULL,
  `semester` int(11) NOT NULL,
  `academic_year` varchar(9) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `registration_period`
--

INSERT INTO `registration_period` (`id`, `start_datetime`, `end_datetime`, `semester`, `academic_year`, `created_at`) VALUES
(3, '2025-11-26 20:55:45', '2026-01-02 20:55:45', 1, '2024-2025', '2025-12-03 13:55:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `sessions`
--

CREATE TABLE `sessions` (
  `session_id` int(11) NOT NULL,
  `class_id` int(11) NOT NULL,
  `session_date` date NOT NULL,
  `session_time` enum('morning','afternoon') NOT NULL,
  `session_number` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `sessions`
--

INSERT INTO `sessions` (`session_id`, `class_id`, `session_date`, `session_time`, `session_number`, `created_at`) VALUES
(1, 1, '2025-12-03', 'morning', 1, '2025-12-03 11:00:52'),
(2, 1, '2025-12-03', 'morning', 2, '2025-12-03 11:05:50'),
(3, 1, '2025-12-03', 'morning', 3, '2025-12-03 11:07:29'),
(4, 1, '2025-12-03', 'morning', 4, '2025-12-03 11:07:45'),
(5, 1, '2025-12-03', 'morning', 5, '2025-12-03 11:08:16'),
(6, 1, '2025-12-03', 'morning', 6, '2025-12-03 11:11:57'),
(7, 1, '2025-12-03', 'morning', 7, '2025-12-03 11:23:18'),
(8, 1, '2025-12-03', 'morning', 8, '2025-12-03 11:24:50'),
(9, 1, '2025-12-03', 'morning', 9, '2025-12-03 11:28:41'),
(10, 1, '2025-12-03', 'morning', 10, '2025-12-03 11:46:36'),
(11, 1, '2025-12-03', 'morning', 1, '2025-12-03 11:49:50'),
(12, 1, '2025-12-03', 'morning', 12, '2025-12-03 11:52:00'),
(13, 1, '2025-12-03', 'morning', 13, '2025-12-03 11:55:09'),
(14, 1, '2025-12-03', 'morning', 14, '2025-12-03 11:55:49'),
(15, 1, '2025-12-03', 'morning', 15, '2025-12-03 11:58:18'),
(16, 1, '2025-12-03', 'morning', 16, '2025-12-03 11:59:06'),
(17, 1, '2025-12-03', 'morning', 17, '2025-12-03 11:59:42'),
(18, 1, '2025-12-03', 'morning', 18, '2025-12-03 12:04:00'),
(19, 1, '2025-12-03', 'morning', 19, '2025-12-03 12:04:55'),
(20, 1, '2025-12-03', 'morning', 20, '2025-12-03 12:08:05'),
(21, 1, '2025-12-03', 'morning', 21, '2025-12-03 12:09:52'),
(22, 1, '2025-12-03', 'morning', 22, '2025-12-03 12:15:15'),
(23, 1, '2025-12-03', 'morning', 23, '2025-12-03 12:15:43'),
(24, 3, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(25, 3, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(26, 3, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45'),
(27, 4, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(28, 4, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(29, 4, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45'),
(30, 5, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(31, 5, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(32, 5, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45'),
(33, 6, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(34, 6, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(35, 6, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45'),
(36, 7, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(37, 7, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(38, 7, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45'),
(39, 8, '2025-11-12', 'morning', 1, '2025-12-03 13:55:45'),
(40, 8, '2025-11-19', 'afternoon', 2, '2025-12-03 13:55:45'),
(41, 8, '2025-11-26', 'morning', 3, '2025-12-03 13:55:45');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `students`
--

CREATE TABLE `students` (
  `student_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `student_code` varchar(20) NOT NULL,
  `major` varchar(100) DEFAULT NULL,
  `enrollment_year` int(11) DEFAULT NULL,
  `face_encoding_path` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `students`
--

INSERT INTO `students` (`student_id`, `user_id`, `student_code`, `major`, `enrollment_year`, `face_encoding_path`) VALUES
(1, 2, '23NS064', 'Mạng và an toàn thông tin', 2023, 'D:\\face-attendance-desktop\\uploads\\face_images\\23NS064'),
(2, 3, '23NS045', 'Mạng và an toàn thông tin', 2023, 'D:\\face-attendance-desktop\\uploads\\face_images\\23NS045'),
(3, 4, '23IT056', 'Công nghệ thông tin', 2023, NULL),
(4, 5, '22AI6058', 'Trí tuệ nhân tạo', 2022, NULL),
(5, 6, '22IT110', 'Công nghệ thông tin', 2022, NULL),
(6, 7, '21IT356', 'Công nghệ thông tin', 2021, NULL),
(7, 8, '21IT044', 'Công nghệ thông tin', 2021, NULL),
(8, 17, '21IT001', 'Công nghệ Thông tin', 2021, NULL),
(9, 18, '21IT002', 'Công nghệ Thông tin', 2021, NULL),
(10, 19, '21IT003', 'Công nghệ Thông tin', 2021, NULL),
(11, 20, '21IT004', 'Công nghệ Thông tin', 2021, NULL),
(12, 21, '21IT005', 'Công nghệ Thông tin', 2021, NULL),
(13, 22, '22IT001', 'Công nghệ Thông tin', 2022, NULL),
(14, 23, '22IT002', 'Công nghệ Thông tin', 2022, NULL),
(15, 24, '22IT003', 'Công nghệ Thông tin', 2022, NULL),
(16, 25, '22IT004', 'Công nghệ Thông tin', 2022, NULL),
(17, 26, '22IT005', 'Công nghệ Thông tin', 2022, NULL),
(18, 27, '23IT001', 'Công nghệ Thông tin', 2023, NULL),
(19, 28, '23IT002', 'Công nghệ Thông tin', 2023, NULL),
(20, 29, '23IT003', 'Công nghệ Thông tin', 2023, NULL),
(21, 30, '23IT004', 'Công nghệ Thông tin', 2023, NULL),
(22, 31, '23IT005', 'Công nghệ Thông tin', 2023, NULL),
(23, 32, '23AI001', 'Trí tuệ Nhân tạo', 2023, NULL),
(24, 33, '23AI002', 'Trí tuệ Nhân tạo', 2023, NULL),
(25, 34, '23AI003', 'Trí tuệ Nhân tạo', 2023, NULL),
(26, 35, '23AI004', 'Trí tuệ Nhân tạo', 2023, NULL),
(27, 36, '23AI005', 'Trí tuệ Nhân tạo', 2023, NULL);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `teachers`
--

CREATE TABLE `teachers` (
  `teacher_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `teacher_code` varchar(20) NOT NULL,
  `department` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `teachers`
--

INSERT INTO `teachers` (`teacher_id`, `user_id`, `teacher_code`, `department`) VALUES
(1, 9, '123', NULL),
(2, 12, 'GV001', 'Khoa Công nghệ Thông tin'),
(3, 13, 'GV002', 'Khoa Công nghệ Thông tin'),
(4, 14, 'GV003', 'Khoa Toán - Tin'),
(5, 15, 'GV004', 'Khoa Công nghệ Thông tin'),
(6, 16, 'GV005', 'Khoa Ngoại ngữ');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('teacher','moderator','student') NOT NULL,
  `full_name` varchar(100) NOT NULL,
  `gender` enum('male','female','other') DEFAULT NULL,
  `date_of_birth` date DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `users`
--

INSERT INTO `users` (`user_id`, `username`, `email`, `password_hash`, `role`, `full_name`, `gender`, `date_of_birth`, `created_at`, `updated_at`) VALUES
(1, 'nghia', 'nghia@gmail.com', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'moderator', 'nghia tran', 'male', '0000-00-00', '2025-12-03 09:54:14', '2025-12-03 09:54:14'),
(2, '23ns064', '23NS064@student.edu.vn', '6a20b2301a37b9c5a94885d9433ea8b79528b440e039192c3a318adc9c07bccd', 'student', 'Trần Trọng Nghĩa', 'male', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(3, '23ns045', '23NS045@student.edu.vn', '3704075bfc115aa27f26bfea8b9575e5994ee7673d5a578e392c8a1b6c054767', 'student', 'Nguyễn thị Lan', 'female', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(4, '23it056', '23IT056@student.edu.vn', '24281e1531b54131bc9e6a155590b04e0b2703111506061fc3f5228ad3e09631', 'student', 'Lê Thành Danh', 'male', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(5, '22ai6058', '22AI6058@student.edu.vn', 'e4f8dccee2954bb7fc11ad2e13b8ea1ba69fc449d6fd7284ee0050cf9432e332', 'student', 'Văn khánh Trình', 'male', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(6, '22it110', '22IT110@student.edu.vn', '6b4db9249ae0107b7e5d0fa6db7aa500515e7ba8ef05a4d0e6c185848e590243', 'student', 'Lê Phan hữu Minh', 'male', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(7, '21it356', '21IT356@student.edu.vn', 'fc36aa5d8190dd88984f6d2fb74e4ddab81bd20003bc7c61b228fc6bb1041a6f', 'student', 'Trần Minh Loan', 'female', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(8, '21it044', '21IT044@student.edu.vn', '931f514d5c74f8b9adeb4d6dd1052c78aa287f2a745ecc640e601d5172376412', 'student', 'Nguyễn Lưu Hoàng', 'male', '0000-00-00', '2025-12-03 09:57:12', '2025-12-03 09:57:12'),
(9, '123', '123@faculty.edu.vn', 'a665a45920422f9d417e4867efdc4fb8a04a1f3fff1fa07e998e86f7f7a27ae3', 'teacher', 'nghia', 'male', '2005-10-10', '2025-12-03 09:58:43', '2025-12-03 09:58:43'),
(10, 'teacher_test', 'teacher@test.com', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', 'teacher', 'Giáo viên Test', NULL, NULL, '2025-12-03 10:56:48', '2025-12-03 10:56:48'),
(11, 'admin', 'admin@university.edu.vn', '240be518fabd2724ddb6f04eeb1da5967448d7e831c08c8fa822809f74c720a9', 'moderator', 'Nguyễn Văn Admin', 'male', '1980-01-15', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(12, 'gv001', 'nguyenlan@university.edu.vn', '567592896b0384a4fb4d3a57c1686656a84b1466c22f2b8f1ef2de09bab1b960', 'teacher', 'TS. Nguyễn Thị Lan', 'female', '1985-03-20', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(13, 'gv002', 'tranminh@university.edu.vn', '6a09a6be5f29a4df0848bf9b29f7ebef02f9b799956ca35c81ecfc7a98c5352f', 'teacher', 'PGS.TS. Trần Văn Minh', 'male', '1978-07-15', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(14, 'gv003', 'lehuong@university.edu.vn', 'ce3fdfde5f5cd0a3041a481d55e99ebb94fd922e0b666d0e83929d7355e8df0b', 'teacher', 'ThS. Lê Thị Hương', 'female', '1990-11-08', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(15, 'gv004', 'phamanh@university.edu.vn', '52cd6fa2393fcb8d612d3b21c8cda4114ac20a018454ec226e62c48a65473f91', 'teacher', 'TS. Phạm Đức Anh', 'male', '1982-05-25', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(16, 'gv005', 'hoangmai@university.edu.vn', 'e698c3fee1dc49defcb7579faf9c3f204c5359f6d8bdeccbf50b645de380cb65', 'teacher', 'ThS. Hoàng Thị Mai', 'female', '1988-09-12', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(17, '21it001', '21it001@student.edu.vn', '8de461a37c61ba68bf0ea723c890f9d5fcf6182d8397b3a1a9379686c70facce', 'student', 'Nguyễn Văn An', 'male', '2003-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(18, '21it002', '21it002@student.edu.vn', '1847609020a2dcdb367b558ef89de40ce51208e4346111e5c4276234d1d68b68', 'student', 'Trần Thị Bình', 'female', '2003-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(19, '21it003', '21it003@student.edu.vn', '55dbbd3413afb100a3a32d04a257628d3a1f95cacd2403c67497190636c92e19', 'student', 'Lê Văn Cường', 'male', '2003-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(20, '21it004', '21it004@student.edu.vn', 'e404b0ace2087bd673506e0f3799bf7d5d3448a72e443050904b57af420ca772', 'student', 'Phạm Thị Dung', 'female', '2003-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(21, '21it005', '21it005@student.edu.vn', '679bfc8cbbd8b7b9674d20f014e1b3c6a9cc8cd30b87c7510cbb35b2c033cba9', 'student', 'Hoàng Văn Em', 'male', '2003-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(22, '22it001', '22it001@student.edu.vn', '67d517f01c7124c3633261c3491f9a57eb1b900203def16bb7a91a9b53b5ac42', 'student', 'Vũ Thị Phương', 'female', '2004-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(23, '22it002', '22it002@student.edu.vn', 'c8fc798e0721a333fb27cea82482923fa264dad589be9b8ff70c8774b88dd1d4', 'student', 'Đỗ Văn Giang', 'male', '2004-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(24, '22it003', '22it003@student.edu.vn', '55c7164d28d880c013216ab3f3a2beb8d17abc0c57067c0efba0db1b0fdc35e2', 'student', 'Bùi Thị Hà', 'female', '2004-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(25, '22it004', '22it004@student.edu.vn', '729409fe6c7ddd8c023ec5db8f545ffd528c351ec30471d7b908a98e1c917dd9', 'student', 'Ngô Văn Hùng', 'male', '2004-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(26, '22it005', '22it005@student.edu.vn', 'e35b4b39acf546f03dba988b3eb94d6f5d6f5cc54bb0902406fdcb0b6c967224', 'student', 'Đinh Thị Lan', 'female', '2004-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(27, '23it001', '23it001@student.edu.vn', 'bcbd1b82d918f4bacacd4f827b6725178a4db0956940968141016e8614ead259', 'student', 'Trương Văn Khoa', 'male', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(28, '23it002', '23it002@student.edu.vn', '0a14e5d5550a811cfa7f92fb4bb96db93cfebe2eb2b5b1869258c5992b941817', 'student', 'Lý Thị Linh', 'female', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(29, '23it003', '23it003@student.edu.vn', '8ecc1f672be0f5b01ca6e9de707ca4e085134dfc9a31febbee24bc5c5bfaa675', 'student', 'Phan Văn Minh', 'male', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(30, '23it004', '23it004@student.edu.vn', 'ad6acf4a8ef1be78e1de6bae4364258b5601dc48403ba09ad2c64d4a4630b0c1', 'student', 'Mai Thị Nga', 'female', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(31, '23it005', '23it005@student.edu.vn', 'ecdb7e933195639e7f942f9b401daa065e0201ee1927b5d0166d6acc08f8c462', 'student', 'Võ Văn Oanh', 'male', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(32, '23ai001', '23ai001@student.edu.vn', '9749f59e0ddf1a53855d959f27fdab62e649012c2cd8e50403bb88ec1ae35df6', 'student', 'Đặng Thị Phương', 'female', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(33, '23ai002', '23ai002@student.edu.vn', 'e9571120c584519cb2483313fd153b398248b544db12f98bda8df51360baf227', 'student', 'Hồ Văn Quang', 'male', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(34, '23ai003', '23ai003@student.edu.vn', '965cc895f42153ecac8c47eea968731f9290d01ff297d863d1c7c4163db40820', 'student', 'Tô Thị Rạng', 'female', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(35, '23ai004', '23ai004@student.edu.vn', '8b83cd12b865be4564f2ad11ec72468779d6ea0d0bd947d1a6f30a4e727cbc14', 'student', 'Lưu Văn Sơn', 'male', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45'),
(36, '23ai005', '23ai005@student.edu.vn', '4e3243d99481857a4c2b7edd4c58f24ea5f440860f993e47c55268adb43001af', 'student', 'Dương Thị Tâm', 'female', '2005-01-01', '2025-12-03 13:55:45', '2025-12-03 13:55:45');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `unique_attendance` (`session_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`class_id`),
  ADD UNIQUE KEY `class_code` (`class_code`),
  ADD KEY `teacher_id` (`teacher_id`);

--
-- Chỉ mục cho bảng `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD PRIMARY KEY (`enrollment_id`),
  ADD UNIQUE KEY `unique_enrollment` (`class_id`,`student_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `email_logs`
--
ALTER TABLE `email_logs`
  ADD PRIMARY KEY (`log_id`),
  ADD KEY `session_id` (`session_id`),
  ADD KEY `student_id` (`student_id`);

--
-- Chỉ mục cho bảng `registration_period`
--
ALTER TABLE `registration_period`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`session_id`),
  ADD KEY `class_id` (`class_id`);

--
-- Chỉ mục cho bảng `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`),
  ADD UNIQUE KEY `student_code` (`student_code`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `teachers`
--
ALTER TABLE `teachers`
  ADD PRIMARY KEY (`teacher_id`),
  ADD UNIQUE KEY `teacher_code` (`teacher_code`),
  ADD UNIQUE KEY `user_id` (`user_id`);

--
-- Chỉ mục cho bảng `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=146;

--
-- AUTO_INCREMENT cho bảng `classes`
--
ALTER TABLE `classes`
  MODIFY `class_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `class_enrollments`
--
ALTER TABLE `class_enrollments`
  MODIFY `enrollment_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT cho bảng `email_logs`
--
ALTER TABLE `email_logs`
  MODIFY `log_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `registration_period`
--
ALTER TABLE `registration_period`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `sessions`
--
ALTER TABLE `sessions`
  MODIFY `session_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT cho bảng `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT cho bảng `teachers`
--
ALTER TABLE `teachers`
  MODIFY `teacher_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT cho bảng `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`session_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `attendance_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `classes`
--
ALTER TABLE `classes`
  ADD CONSTRAINT `classes_ibfk_1` FOREIGN KEY (`teacher_id`) REFERENCES `users` (`user_id`);

--
-- Các ràng buộc cho bảng `class_enrollments`
--
ALTER TABLE `class_enrollments`
  ADD CONSTRAINT `class_enrollments_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE,
  ADD CONSTRAINT `class_enrollments_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `email_logs`
--
ALTER TABLE `email_logs`
  ADD CONSTRAINT `email_logs_ibfk_1` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`session_id`),
  ADD CONSTRAINT `email_logs_ibfk_2` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`);

--
-- Các ràng buộc cho bảng `sessions`
--
ALTER TABLE `sessions`
  ADD CONSTRAINT `sessions_ibfk_1` FOREIGN KEY (`class_id`) REFERENCES `classes` (`class_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `students_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `teachers`
--
ALTER TABLE `teachers`
  ADD CONSTRAINT `teachers_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`user_id`) ON DELETE CASCADE;
--
-- Cơ sở dữ liệu: `phpmyadmin`
--
CREATE DATABASE IF NOT EXISTS `phpmyadmin` DEFAULT CHARACTER SET utf8 COLLATE utf8_bin;
USE `phpmyadmin`;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__bookmark`
--

CREATE TABLE `pma__bookmark` (
  `id` int(10) UNSIGNED NOT NULL,
  `dbase` varchar(255) NOT NULL DEFAULT '',
  `user` varchar(255) NOT NULL DEFAULT '',
  `label` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `query` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Bookmarks';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__central_columns`
--

CREATE TABLE `pma__central_columns` (
  `db_name` varchar(64) NOT NULL,
  `col_name` varchar(64) NOT NULL,
  `col_type` varchar(64) NOT NULL,
  `col_length` text DEFAULT NULL,
  `col_collation` varchar(64) NOT NULL,
  `col_isNull` tinyint(1) NOT NULL,
  `col_extra` varchar(255) DEFAULT '',
  `col_default` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Central list of columns';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__column_info`
--

CREATE TABLE `pma__column_info` (
  `id` int(5) UNSIGNED NOT NULL,
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `column_name` varchar(64) NOT NULL DEFAULT '',
  `comment` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `mimetype` varchar(255) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '',
  `transformation` varchar(255) NOT NULL DEFAULT '',
  `transformation_options` varchar(255) NOT NULL DEFAULT '',
  `input_transformation` varchar(255) NOT NULL DEFAULT '',
  `input_transformation_options` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Column information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__designer_settings`
--

CREATE TABLE `pma__designer_settings` (
  `username` varchar(64) NOT NULL,
  `settings_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Settings related to Designer';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__export_templates`
--

CREATE TABLE `pma__export_templates` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL,
  `export_type` varchar(10) NOT NULL,
  `template_name` varchar(64) NOT NULL,
  `template_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved export templates';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__favorite`
--

CREATE TABLE `pma__favorite` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Favorite tables';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__history`
--

CREATE TABLE `pma__history` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db` varchar(64) NOT NULL DEFAULT '',
  `table` varchar(64) NOT NULL DEFAULT '',
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp(),
  `sqlquery` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='SQL history for phpMyAdmin';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__navigationhiding`
--

CREATE TABLE `pma__navigationhiding` (
  `username` varchar(64) NOT NULL,
  `item_name` varchar(64) NOT NULL,
  `item_type` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Hidden items of navigation tree';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__pdf_pages`
--

CREATE TABLE `pma__pdf_pages` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `page_nr` int(10) UNSIGNED NOT NULL,
  `page_descr` varchar(50) CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='PDF relation pages for phpMyAdmin';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__recent`
--

CREATE TABLE `pma__recent` (
  `username` varchar(64) NOT NULL,
  `tables` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Recently accessed tables';

--
-- Đang đổ dữ liệu cho bảng `pma__recent`
--

INSERT INTO `pma__recent` (`username`, `tables`) VALUES
('root', '[{\"db\":\"attendance_db\",\"table\":\"users\"}]');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__relation`
--

CREATE TABLE `pma__relation` (
  `master_db` varchar(64) NOT NULL DEFAULT '',
  `master_table` varchar(64) NOT NULL DEFAULT '',
  `master_field` varchar(64) NOT NULL DEFAULT '',
  `foreign_db` varchar(64) NOT NULL DEFAULT '',
  `foreign_table` varchar(64) NOT NULL DEFAULT '',
  `foreign_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Relation table';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__savedsearches`
--

CREATE TABLE `pma__savedsearches` (
  `id` int(5) UNSIGNED NOT NULL,
  `username` varchar(64) NOT NULL DEFAULT '',
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `search_name` varchar(64) NOT NULL DEFAULT '',
  `search_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Saved searches';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__table_coords`
--

CREATE TABLE `pma__table_coords` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `pdf_page_number` int(11) NOT NULL DEFAULT 0,
  `x` float UNSIGNED NOT NULL DEFAULT 0,
  `y` float UNSIGNED NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table coordinates for phpMyAdmin PDF output';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__table_info`
--

CREATE TABLE `pma__table_info` (
  `db_name` varchar(64) NOT NULL DEFAULT '',
  `table_name` varchar(64) NOT NULL DEFAULT '',
  `display_field` varchar(64) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Table information for phpMyAdmin';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__table_uiprefs`
--

CREATE TABLE `pma__table_uiprefs` (
  `username` varchar(64) NOT NULL,
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `prefs` text NOT NULL,
  `last_update` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Tables'' UI preferences';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__tracking`
--

CREATE TABLE `pma__tracking` (
  `db_name` varchar(64) NOT NULL,
  `table_name` varchar(64) NOT NULL,
  `version` int(10) UNSIGNED NOT NULL,
  `date_created` datetime NOT NULL,
  `date_updated` datetime NOT NULL,
  `schema_snapshot` text NOT NULL,
  `schema_sql` text DEFAULT NULL,
  `data_sql` longtext DEFAULT NULL,
  `tracking` set('UPDATE','REPLACE','INSERT','DELETE','TRUNCATE','CREATE DATABASE','ALTER DATABASE','DROP DATABASE','CREATE TABLE','ALTER TABLE','RENAME TABLE','DROP TABLE','CREATE INDEX','DROP INDEX','CREATE VIEW','ALTER VIEW','DROP VIEW') DEFAULT NULL,
  `tracking_active` int(1) UNSIGNED NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Database changes tracking for phpMyAdmin';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__userconfig`
--

CREATE TABLE `pma__userconfig` (
  `username` varchar(64) NOT NULL,
  `timevalue` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `config_data` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User preferences storage for phpMyAdmin';

--
-- Đang đổ dữ liệu cho bảng `pma__userconfig`
--

INSERT INTO `pma__userconfig` (`username`, `timevalue`, `config_data`) VALUES
('root', '2025-12-03 09:49:57', '{\"Console\\/Mode\":\"collapse\",\"lang\":\"vi\"}');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__usergroups`
--

CREATE TABLE `pma__usergroups` (
  `usergroup` varchar(64) NOT NULL,
  `tab` varchar(64) NOT NULL,
  `allowed` enum('Y','N') NOT NULL DEFAULT 'N'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='User groups with configured menu items';

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `pma__users`
--

CREATE TABLE `pma__users` (
  `username` varchar(64) NOT NULL,
  `usergroup` varchar(64) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_bin COMMENT='Users and their assignments to user groups';

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `pma__central_columns`
--
ALTER TABLE `pma__central_columns`
  ADD PRIMARY KEY (`db_name`,`col_name`);

--
-- Chỉ mục cho bảng `pma__column_info`
--
ALTER TABLE `pma__column_info`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `db_name` (`db_name`,`table_name`,`column_name`);

--
-- Chỉ mục cho bảng `pma__designer_settings`
--
ALTER TABLE `pma__designer_settings`
  ADD PRIMARY KEY (`username`);

--
-- Chỉ mục cho bảng `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_user_type_template` (`username`,`export_type`,`template_name`);

--
-- Chỉ mục cho bảng `pma__favorite`
--
ALTER TABLE `pma__favorite`
  ADD PRIMARY KEY (`username`);

--
-- Chỉ mục cho bảng `pma__history`
--
ALTER TABLE `pma__history`
  ADD PRIMARY KEY (`id`),
  ADD KEY `username` (`username`,`db`,`table`,`timevalue`);

--
-- Chỉ mục cho bảng `pma__navigationhiding`
--
ALTER TABLE `pma__navigationhiding`
  ADD PRIMARY KEY (`username`,`item_name`,`item_type`,`db_name`,`table_name`);

--
-- Chỉ mục cho bảng `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  ADD PRIMARY KEY (`page_nr`),
  ADD KEY `db_name` (`db_name`);

--
-- Chỉ mục cho bảng `pma__recent`
--
ALTER TABLE `pma__recent`
  ADD PRIMARY KEY (`username`);

--
-- Chỉ mục cho bảng `pma__relation`
--
ALTER TABLE `pma__relation`
  ADD PRIMARY KEY (`master_db`,`master_table`,`master_field`),
  ADD KEY `foreign_field` (`foreign_db`,`foreign_table`);

--
-- Chỉ mục cho bảng `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `u_savedsearches_username_dbname` (`username`,`db_name`,`search_name`);

--
-- Chỉ mục cho bảng `pma__table_coords`
--
ALTER TABLE `pma__table_coords`
  ADD PRIMARY KEY (`db_name`,`table_name`,`pdf_page_number`);

--
-- Chỉ mục cho bảng `pma__table_info`
--
ALTER TABLE `pma__table_info`
  ADD PRIMARY KEY (`db_name`,`table_name`);

--
-- Chỉ mục cho bảng `pma__table_uiprefs`
--
ALTER TABLE `pma__table_uiprefs`
  ADD PRIMARY KEY (`username`,`db_name`,`table_name`);

--
-- Chỉ mục cho bảng `pma__tracking`
--
ALTER TABLE `pma__tracking`
  ADD PRIMARY KEY (`db_name`,`table_name`,`version`);

--
-- Chỉ mục cho bảng `pma__userconfig`
--
ALTER TABLE `pma__userconfig`
  ADD PRIMARY KEY (`username`);

--
-- Chỉ mục cho bảng `pma__usergroups`
--
ALTER TABLE `pma__usergroups`
  ADD PRIMARY KEY (`usergroup`,`tab`,`allowed`);

--
-- Chỉ mục cho bảng `pma__users`
--
ALTER TABLE `pma__users`
  ADD PRIMARY KEY (`username`,`usergroup`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `pma__bookmark`
--
ALTER TABLE `pma__bookmark`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `pma__column_info`
--
ALTER TABLE `pma__column_info`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `pma__export_templates`
--
ALTER TABLE `pma__export_templates`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `pma__history`
--
ALTER TABLE `pma__history`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `pma__pdf_pages`
--
ALTER TABLE `pma__pdf_pages`
  MODIFY `page_nr` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT cho bảng `pma__savedsearches`
--
ALTER TABLE `pma__savedsearches`
  MODIFY `id` int(5) UNSIGNED NOT NULL AUTO_INCREMENT;
--
-- Cơ sở dữ liệu: `test`
--
CREATE DATABASE IF NOT EXISTS `test` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `test`;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
