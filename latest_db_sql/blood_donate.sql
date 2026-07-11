-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 12, 2026 at 12:52 AM
-- Server version: 10.4.27-MariaDB
-- PHP Version: 8.2.0

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `blood_donate`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `country` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `super_admin` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `phone` varchar(20) NOT NULL,
  `is_protected` tinyint(1) DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `first_name`, `last_name`, `username`, `email`, `gender`, `country`, `password`, `super_admin`, `created_at`, `updated_at`, `phone`, `is_protected`) VALUES
(1, 'Salma', 'Akter', 'salma123', 'salma123@gmail.com', 'Female', 'Bangladesh', '$2y$10$ljjxcBjOeNKRJMYX2pD1h.lUr.w00j5W07X/VqFWVsKu/.MCUfmaO', 0, '2025-06-29 08:25:01', '2025-07-08 04:49:39', '01828392184', 0),
(4, 'Md Rasel', 'Ahmed', 'rasel123', 'rasel123@gmail.com', 'Male', 'Bangladesh', '$2y$10$7zGAIKVu.ADc3CMFn3Oxl.kwO4GMonPtLHCRqaAsiCwlMDggmIrlK', 1, '2025-07-06 07:07:22', '2025-07-06 12:48:06', '01929951023', 1),
(7, 'SM Shariful Islam', 'Hiyan', 'hiyan123', 'hiyan123@gmail.com', 'Male', 'Bangladesh', '$2y$10$dyVf21Iz1CJ/2wAEYpBXOutN2n.CBREb3A5DK0npuzdLJDrwTd7xO', 1, '2025-07-07 22:10:53', '2026-07-11 22:03:58', '01993834841', 0),
(8, 'Mehrab', 'Islam', 'mehrab123', 'mehrab123@gmail.com', 'Male', 'Bangladesh', '$2y$10$ZUJtWkSUNT6IkPcKyc83feXRzIns3R4p10jOKB9HShaD9.1Fu/WjW', 0, '2025-07-14 16:07:30', '2025-07-14 16:07:30', '01728734758', 0),
(9, 'City', 'Admin', 'cityadmin', 'cityadmin@cityuniversity.edu', 'Male', 'Bangladesh', '$2y$10$8BAQQJefoKSgYfzeuddFAun6cAzmAV6aGlGIs6jvXRBC7JANN.Ch.', 1, '2026-07-11 20:50:24', '2026-07-11 21:07:19', '1900000000', 1);

-- --------------------------------------------------------

--
-- Table structure for table `blood_groups`
--

CREATE TABLE `blood_groups` (
  `id` int(11) NOT NULL,
  `name` varchar(10) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_groups`
--

INSERT INTO `blood_groups` (`id`, `name`, `created_at`, `updated_at`) VALUES
(3, 'B+', '2026-07-11 18:00:00', '2026-07-02 05:52:49'),
(4, 'B-', '2026-07-02 05:52:49', '2026-07-02 05:52:49'),
(5, 'AB+', '2026-07-02 05:52:49', '2026-07-02 05:52:49'),
(6, 'AB-', '2025-07-02 05:52:49', '2025-07-02 05:52:49'),
(7, 'O+', '2025-07-02 05:52:49', '2025-07-02 05:52:49'),
(8, 'O-', '2025-07-02 05:52:49', '2025-07-02 05:52:49'),
(18, 'A-', '2025-07-02 07:58:43', '2025-07-02 10:06:54'),
(19, 'A+', '2025-07-02 10:07:03', '2025-07-02 10:07:03');

-- --------------------------------------------------------

--
-- Table structure for table `blood_requests`
--

CREATE TABLE `blood_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `blood_group_id` int(11) NOT NULL,
  `city_id` int(11) DEFAULT NULL,
  `hospital` varchar(200) DEFAULT NULL,
  `contact_name` varchar(100) DEFAULT NULL,
  `contact_phone` varchar(20) DEFAULT NULL,
  `urgency` enum('Normal','Urgent','Critical') NOT NULL DEFAULT 'Normal',
  `notes` text DEFAULT NULL,
  `status` enum('Open','Fulfilled','Cancelled') NOT NULL DEFAULT 'Open',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `blood_requests`
--

INSERT INTO `blood_requests` (`id`, `user_id`, `blood_group_id`, `city_id`, `hospital`, `contact_name`, `contact_phone`, `urgency`, `notes`, `status`, `created_at`) VALUES
(1, 11, 19, 1, 'City University Health center', 'Yona', '01929951023', 'Urgent', 'HELP! I need emergency Blood.', 'Open', '2026-07-11 21:52:11');

-- --------------------------------------------------------

--
-- Table structure for table `cities`
--

CREATE TABLE `cities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cities`
--

INSERT INTO `cities` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'Dhaka', '2025-07-02 08:04:55', '2025-07-02 09:59:16'),
(2, 'Chattogram', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(3, 'Khulna', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(4, 'Rajshahi', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(5, 'Sylhet', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(6, 'Barisal', '2025-07-02 08:04:55', '2025-07-07 16:16:42'),
(7, 'Rangpur', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(8, 'Mymensingh', '2025-07-02 08:04:55', '2025-07-02 08:04:55'),
(11, 'Jamalpur', '2025-07-02 19:16:08', '2025-07-02 19:16:08'),
(12, 'Manikganj', '2025-07-07 16:16:17', '2025-07-07 16:16:17'),
(13, 'Jasshore', '2025-07-08 04:09:46', '2025-07-08 04:09:46');

-- --------------------------------------------------------

--
-- Table structure for table `donations`
--

CREATE TABLE `donations` (
  `id` int(11) NOT NULL,
  `donor_id` int(11) NOT NULL,
  `donation_date` date NOT NULL,
  `location` varchar(200) DEFAULT NULL,
  `notes` text DEFAULT NULL,
  `status` enum('Completed','Scheduled') NOT NULL DEFAULT 'Completed',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donations`
--

INSERT INTO `donations` (`id`, `donor_id`, `donation_date`, `location`, `notes`, `status`, `created_at`) VALUES
(1, 21, '2026-07-11', 'City University Health Center', 'The person was very satisfied and relieved.', 'Scheduled', '2026-07-11 21:42:05');

-- --------------------------------------------------------

--
-- Table structure for table `donors`
--

CREATE TABLE `donors` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `pin_code` varchar(10) NOT NULL,
  `city_id` int(11) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `blood_group_id` int(11) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` enum('Active','Inactive') DEFAULT 'Active',
  `department` varchar(100) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `donors`
--

INSERT INTO `donors` (`id`, `name`, `gender`, `email`, `phone`, `address`, `pin_code`, `city_id`, `country`, `blood_group_id`, `password`, `created_at`, `updated_at`, `status`, `department`, `student_id`) VALUES
(1, 'Alice Rahman', 'Female', 'alice@example.com', '01711112222', '123 Gulshan Ave, Dhaka', '1212', 1, 'Bangladesh', 19, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-02 17:19:04', '2026-07-11 22:51:18', 'Active', 'CSE', '56756'),
(2, 'Rahim Uddin', 'Male', 'rahim@example.com', '01812345678', '45 Agrabad, Chittagong', '4000', 2, 'Bangladesh', 4, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-02 17:19:04', '2026-07-11 22:51:31', 'Active', 'LAW', '384343'),
(3, 'Sadia Akter', 'Female', 'sadia@example.com', '01999887766', '789 Mirpur Road, Dhaka', '1207', 1, 'Bangladesh', 7, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-02 17:19:04', '2026-07-11 22:51:47', 'Inactive', 'SE', '623574'),
(10, 'Jamal Hossain', 'Male', 'jamal@example.com', '01722223333', '56 Banani, Dhaka', '1213', 1, 'Bangladesh', 6, '52bc47f80b6fe698e9a14327e1bb7ddfa39a21740c8c7017329f3ec555a3bcf6', '2025-07-02 17:32:47', '2026-07-11 22:50:26', 'Active', 'EEE', '23463'),
(11, 'Fatima Noor', 'Female', 'fatima@example.com', '01833334444', '78 Paltan, Dhaka', '1214', 1, 'Bangladesh', 3, '972172de0ae5edc8abb9addaf197f45fbb4dcc79a736282833b3e0d954cc5a55', '2025-07-02 17:32:47', '2026-07-11 22:50:50', 'Active', 'SE', '67456'),
(12, 'Sami Ahmed', 'Other', 'sami@example.com', '01944445555', '101 Motijheel, Dhaka', '1215', 1, 'Bangladesh', 8, 'bd94dcda26fccb4e68d6a31f9b5aac0b571ae266d822620e901ef7ebe3a11d4f', '2025-07-02 17:32:47', '2026-07-11 22:51:04', 'Active', 'LAW', '78907'),
(14, 'Sahadat', 'Male', 'sahadat123@gmail.com', '01932894395', 'Dhaka, Bangladesh', '4324', 2, 'Bangladesh', 5, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-02 19:08:04', '2026-07-11 22:50:16', 'Active', 'EEE', '67564'),
(15, 'Lazina', 'Female', 'lazina123@gmail.com', '01323234534', 'Dhaka, Bangladesh', '5343', 11, 'Bangladesh', 7, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-03 18:54:23', '2026-07-11 22:50:00', 'Active', 'LAW', '8756'),
(16, 'Aktara Banu', 'Female', 'banu123@gmail.com', '01929951024', 'Dhaka, Bangladesh', '1231', 6, 'Bangladesh', 19, '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '2025-07-03 20:42:25', '2026-07-11 22:49:42', 'Inactive', 'LAW', '20474'),
(18, 'Mehedi', 'Male', 'mehedi123@gmail.com', '01929951054', 'Dhaka, Bangladesh', '5434', 2, 'Bangladesh', 6, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-07 05:39:18', '2026-07-11 22:49:25', 'Active', 'CSE', '56756'),
(19, 'Aminul', 'Male', 'aminul123@gmail.com', '01929954576', 'Dhaka, Bangladesh', '5432', 6, 'Bangladesh', 18, '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-07 05:42:37', '2026-07-11 22:49:07', 'Active', 'LAW', '234234'),
(20, 'Sheikh Russell', 'Male', 'shekhrussel140@gmail.com', '01929951023', 'Khagan,     Dhaka , Bangladesh23.7509°N 90.3893°E', '1243', 2, 'Bangladesh', 19, '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', '2026-07-11 20:17:31', '2026-07-11 22:48:55', 'Active', 'CSE', '23323'),
(21, 'Sheikh Russell', 'Male', 'sheikh3241@gmail.com', '01924954423', 'Dhaka, Bangladesh', '3212', 1, 'Bangladesh', 19, '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', '2026-07-11 20:55:16', '2026-07-11 21:02:38', 'Active', 'CSE', '20474');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `gender` enum('Male','Female','Other') NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `address` text NOT NULL,
  `pin_code` varchar(10) NOT NULL,
  `city_id` int(11) DEFAULT NULL,
  `country` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `department` varchar(100) DEFAULT NULL,
  `student_id` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `gender`, `email`, `phone`, `address`, `pin_code`, `city_id`, `country`, `password`, `created_at`, `updated_at`, `department`, `student_id`) VALUES
(4, 'Tanvir Islam', 'Male', 'tanvir@example.com', '01755556666', '456 Dhanmondi, Dhaka', '1205', 1, 'Bangladesh', '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-03 19:27:45', '2025-07-03 19:27:45', NULL, NULL),
(5, 'Rima Akhter', 'Female', 'rima123@gmail.com', '01866667777', '123 Uttara, Dhaka', '1230', 1, '0', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '2025-07-03 19:27:45', '2025-07-07 22:18:41', NULL, NULL),
(6, 'Asif Hossain', 'Male', 'asif@example.com', '01977778888', '789 Rajshahi Road', '6200', 3, 'Bangladesh', '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-03 19:27:45', '2025-07-03 19:27:45', NULL, NULL),
(8, 'Biplob Borua', 'Male', 'biplob123@gmai.com', '01383983284', 'Dhaka, Bangladesh', '2343', 11, 'Bangladesh', '$2y$10$vIs5ttKEqjcCVo33BoJxXuThRVV05B30sz/.QjkqGsoU4nwEdL2iO', '2025-07-06 06:43:00', '2025-07-06 06:46:41', NULL, NULL),
(9, 'Bokul', 'Female', 'bokul123@gmail.com', '01723948792', 'Dhaka, Bangladesh', '5434', 7, 'Bangladesh', '15363ee1cbd863f9bf47922da3105b62badce9b5ff4cd58b0af207eb92490c72', '2025-07-07 16:20:48', '2025-07-07 16:20:48', NULL, NULL),
(10, 'Priya', 'Female', 'priya123@gmail.com', '01334343973', 'Dhaka, Bangladesh', '4323', 1, '0', '8d969eef6ecad3c29a3a629280e686cf0c3f5d5a86aff3ca12020c923adc6c92', '2025-07-08 04:43:55', '2025-07-08 04:48:42', NULL, NULL),
(11, 'yona', 'Female', 'yona3241@gmail.com', '01398432343', 'Dhaka,Bangladesh', '1234', 1, 'Bangladesh', '5e884898da28047151d0e56f8dc6292773603d0d6aabbdd62a11ef721d1542d8', '2026-07-11 20:57:50', '2026-07-11 20:57:50', 'LAW', '20474');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`);

--
-- Indexes for table `blood_groups`
--
ALTER TABLE `blood_groups`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `blood_group_id` (`blood_group_id`),
  ADD KEY `city_id` (`city_id`);

--
-- Indexes for table `cities`
--
ALTER TABLE `cities`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `donations`
--
ALTER TABLE `donations`
  ADD PRIMARY KEY (`id`),
  ADD KEY `donor_id` (`donor_id`);

--
-- Indexes for table `donors`
--
ALTER TABLE `donors`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `city_id` (`city_id`),
  ADD KEY `blood_group_id` (`blood_group_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`),
  ADD UNIQUE KEY `phone` (`phone`),
  ADD KEY `city_id` (`city_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `blood_groups`
--
ALTER TABLE `blood_groups`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `blood_requests`
--
ALTER TABLE `blood_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cities`
--
ALTER TABLE `cities`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `donations`
--
ALTER TABLE `donations`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `donors`
--
ALTER TABLE `donors`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `blood_requests`
--
ALTER TABLE `blood_requests`
  ADD CONSTRAINT `blood_requests_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `blood_requests_ibfk_2` FOREIGN KEY (`blood_group_id`) REFERENCES `blood_groups` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `blood_requests_ibfk_3` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `donations`
--
ALTER TABLE `donations`
  ADD CONSTRAINT `donations_ibfk_1` FOREIGN KEY (`donor_id`) REFERENCES `donors` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `donors`
--
ALTER TABLE `donors`
  ADD CONSTRAINT `donors_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  ADD CONSTRAINT `donors_ibfk_2` FOREIGN KEY (`blood_group_id`) REFERENCES `blood_groups` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;

--
-- Constraints for table `users`
--
ALTER TABLE `users`
  ADD CONSTRAINT `users_ibfk_1` FOREIGN KEY (`city_id`) REFERENCES `cities` (`id`) ON DELETE SET NULL ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
