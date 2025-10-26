-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 24, 2024 at 10:13 AM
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
-- Database: `complaint`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `username` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'User',
  `password` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` varchar(225) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT 'user'
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `username`, `password`, `created_at`, `updated_at`, `role`) VALUES
(1, 'admin', '$2y$10$13spIOLxFFiiPNBun0ZGx.xdVX0I7AE4kKcWp4arSajyS2xgCRf2W', '2023-09-07 05:26:37', '2023-09-07 05:26:37', 'admin'),
(2, 'Latimax4all@gmail.com', '$2y$10$0qp/oo5LB6lGbsr8.iY4Q.LOlJZfhgNKLseUK9x2oc8.RffCuonK.', '2024-11-23 21:59:54', '2024-11-23 22:07:16', 'subadmin');

-- --------------------------------------------------------

--
-- Table structure for table `complaints`
--

CREATE TABLE `complaints` (
  `id` int(11) NOT NULL,
  `student_id` int(11) NOT NULL,
  `subject` text NOT NULL,
  `body` text NOT NULL,
  `status` text NOT NULL,
  `tracking_code` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `complaints`
--

INSERT INTO `complaints` (`id`, `student_id`, `subject`, `body`, `status`, `tracking_code`, `created_at`, `updated_at`) VALUES
(3, 2, 'Just Testing', '`complaints`(`id`, `student_id`, `subject`, `body`, `status`, `tracking_code`, `created_at`, `updated_at`)`complaints`(`id`, `student_id`, `subject`, `body`, `status`, `tracking_code`, `created_at`, `updated_at`)', 'On-going', '1732378908', '2024-11-23 16:21:48', '2024-11-23 16:21:48'),
(4, 7, 'Account ACtive', 'JSGSJGSHJSJHHJJSHJSHJJH', 'On-going', '1734426369', '2024-12-17 09:06:09', '2024-12-17 09:06:09');

-- --------------------------------------------------------

--
-- Table structure for table `replies`
--

CREATE TABLE `replies` (
  `id` int(11) NOT NULL,
  `tracking_code` text NOT NULL,
  `complaint_id` int(11) NOT NULL,
  `body` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `replies`
--

INSERT INTO `replies` (`id`, `tracking_code`, `complaint_id`, `body`, `created_at`) VALUES
(2, '1732378908', 3, 'New update', '2024-11-23 16:42:16'),
(3, '1732378908', 3, 'Another', '2024-11-23 16:42:23'),
(4, '1734426369', 4, 'wE ARE WOKRIN GON IT', '2024-12-17 09:07:08');

-- --------------------------------------------------------

--
-- Table structure for table `setting`
--

CREATE TABLE `setting` (
  `id` int(11) NOT NULL,
  `smtp_user` text NOT NULL,
  `smtp_host` text NOT NULL,
  `smtp_password` text NOT NULL,
  `symbol` varchar(10) NOT NULL,
  `site_name` text NOT NULL,
  `site_email` text NOT NULL,
  `livechat` text NOT NULL,
  `phone` text NOT NULL,
  `call_phone` text NOT NULL,
  `website` text NOT NULL,
  `address` text NOT NULL,
  `owner` text DEFAULT NULL,
  `facebook` text DEFAULT NULL,
  `tiktok` text DEFAULT NULL,
  `instagram` text DEFAULT NULL,
  `youtube` text DEFAULT NULL,
  `twitter` text NOT NULL,
  `discord` text DEFAULT NULL,
  `telegram` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;

--
-- Dumping data for table `setting`
--

INSERT INTO `setting` (`id`, `smtp_user`, `smtp_host`, `smtp_password`, `symbol`, `site_name`, `site_email`, `livechat`, `phone`, `call_phone`, `website`, `address`, `owner`, `facebook`, `tiktok`, `instagram`, `youtube`, `twitter`, `discord`, `telegram`) VALUES
(1, 'support@deraftech.com', 'mail.deraftech.com', '@deraftech.com', '₦', 'Complaint System', 'info@nasaracapital.com', 'null', '+2347018170851', '+2347087100075', 'https://nasaracapital.com', 'Northwest Road, Opposite Aliko Filling Station, Kano', 'Muhammad Abdullahi SPEEDOU', 'https://www.facebook.com/profile.php?id=100085941937932&mibextid=ZbWKwL', 'https://www.tiktok.com/@de_raftech_integrated?_t=8o3y5pxKsPl&_r=1', 'https://www.instagram.com/raftech_integrated_elect_ltd/', 'https://youtube.com/@deraftechempire?si=74XrhJQoaNgy7s_l ', 'https://x.com/DeRaftech?t=V1H4DjQY-s_ZL3iP7FIZSw&s=09', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` int(11) NOT NULL,
  `fullname` text NOT NULL,
  `email` text NOT NULL,
  `regno` text NOT NULL,
  `password` text NOT NULL,
  `phone` text NOT NULL,
  `status` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `fullname`, `email`, `regno`, `password`, `phone`, `status`) VALUES
(2, 'Abdullateef Shaibu', 'admin@admin.com', 'CST/20/COM/00591', '$2y$10$VYg9NM140FJWgsMn89tPtOfr7qiSdYiyRnW9U8oXmCUzb9tbyx/L2', '09063883519', 'active'),
(7, 'Muazu Abubakar', 'muaz@gmail.com', 'CST/20/COM/00588', '$2y$10$DO3KE7tGz9GBl/CbGr.25OpDpP7JzWaGzHY4oS6dwE.TJKEVJ5FUS', '12345678901', 'active'),
(8, 'Henry Clinton-Davis', 'henryclinton-davis@gmail.com', 'BUS/ND2223/05119', '$2y$10$JQsxC20XrdU8YKE2ShosK.pInW0bwh9AjLZ66TCR667y/TqkkKg8u', '09063883519', 'active');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `complaints`
--
ALTER TABLE `complaints`
  ADD PRIMARY KEY (`id`),
  ADD KEY `students` (`student_id`);

--
-- Indexes for table `replies`
--
ALTER TABLE `replies`
  ADD PRIMARY KEY (`id`),
  ADD KEY `compaint_reply` (`complaint_id`);

--
-- Indexes for table `setting`
--
ALTER TABLE `setting`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`) USING HASH;

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `complaints`
--
ALTER TABLE `complaints`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `replies`
--
ALTER TABLE `replies`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `setting`
--
ALTER TABLE `setting`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `complaints`
--
ALTER TABLE `complaints`
  ADD CONSTRAINT `students` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `replies`
--
ALTER TABLE `replies`
  ADD CONSTRAINT `compaint_reply` FOREIGN KEY (`complaint_id`) REFERENCES `complaints` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
