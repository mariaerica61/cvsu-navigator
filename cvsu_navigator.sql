-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 30, 2026 at 02:14 PM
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
(4, 1, 'login', 'users', 1, '', '2026-11-30 12:34:29');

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
  `opening_hours` varchar(120) DEFAULT NULL,
  `contact_info` varchar(160) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ;

--
-- Dumping data for table `campus_locations`
--

INSERT INTO `campus_locations` (`id`, `location_name`, `category_id`, `department`, `description`, `latitude`, `longitude`, `entrance_node_id`, `status`, `is_accessible`, `floor_info`, `opening_hours`, `contact_info`, `created_at`, `updated_at`) VALUES
(1, 'CvSU Silang Circle', 9, 'Campus Front Area', 'Main roundabout at the front of the campus along G.R. Poblete Ave. Starting point of the campus map. Also known as the circle or rotunda.', 14.2403753, 120.9785324, 1, 'open', 1, 'Outdoor', 'Open 24 hours', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(2, 'Main Gate', 9, 'Campus Front Area', 'Main pedestrian and vehicle entrance. Guards on duty. Keywords: entrance, security, guard.', 14.2407793, 120.9786251, NULL, 'unknown', 1, 'Ground level', NULL, NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(3, 'Administration Building', 1, 'Administration Building', 'University administration offices. Keywords: admin, registrar, cashier, campus administrator, enrollment.', 14.2414533, 120.9788564, NULL, 'unknown', 1, 'Ground floor and 2nd floor', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(4, 'Registrar\'s Office', 1, 'Administration Building', 'Records, enrollment and document requests. Located inside the Administration Building. Keywords: registrar, TOR, enrollment.', 14.2414983, 120.9789494, NULL, 'unknown', 1, 'Ground floor', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(5, 'Cashier\'s Office', 1, 'Administration Building', 'Payment of tuition and other fees. Located inside the Administration Building. Keywords: cashier, payment, fees.', 14.2413813, 120.9787924, NULL, 'unknown', 1, 'Ground floor', 'Mon-Fri 8:00 AM - 4:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(6, 'University Library', 5, 'Library Building', 'Books, references, study areas and research materials. Keywords: library, books, study, reading room.', 14.2420823, 120.9790424, NULL, 'unknown', 1, 'Ground floor and 2nd floor', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(7, 'Computer Laboratory', 4, 'ICT Building', 'Computer laboratory rooms for IT and computer science classes. Keywords: comlab, computer lab, ICT, IT, programming.', 14.2417223, 120.9790884, NULL, 'unknown', 1, '2nd floor', 'Class schedule only', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(8, 'Science Laboratory', 3, 'Science Building', 'Laboratory rooms for chemistry, biology and physics classes. Keywords: lab, laboratory, science, chemistry, biology.', 14.2419023, 120.9789494, NULL, 'unknown', 0, 'Ground floor', 'Class schedule only', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(9, 'Academic Building 1', 2, 'Academic Building 1', 'Lecture classrooms. Keywords: classroom, room, lecture, class.', 14.2410486, 120.9789509, NULL, 'unknown', 0, '1st to 2nd floor', 'Mon-Sat 7:00 AM - 6:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:42:12'),
(10, 'Academic Building 2', 2, 'Academic Building 2', 'Lecture classrooms. Keywords: classroom, room, lecture, class.', 14.2422613, 120.9792274, NULL, 'unknown', 0, '1st to 3rd floor', 'Mon-Sat 7:00 AM - 8:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(11, 'Gymnasium', 6, 'Gymnasium Building', 'Covered court for PE classes, sports and university events. Keywords: gym, covered court, sports, basketball, PE.', 14.2425313, 120.9791814, NULL, 'unknown', 1, 'Ground level', NULL, NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(12, 'Canteen / Cafeteria', 7, 'Canteen Building', 'Food stalls and eating area for students and staff. Keywords: canteen, cafeteria, food, lunch, eat.', 14.2418123, 120.9786714, NULL, 'unknown', 1, 'Ground floor', 'Mon-Sat 7:00 AM - 5:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(13, 'University Clinic', 8, 'Administration Building', 'First aid and basic health services. Keywords: clinic, nurse, medical, first aid.', 14.2412283, 120.9787174, NULL, 'unknown', 1, 'Ground floor', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(14, 'Parking Area', 10, 'Campus Grounds', 'Parking for vehicles and motorcycles. Keywords: parking, park, car, motorcycle.', 14.2410943, 120.9790884, NULL, 'unknown', 1, 'Outdoor', NULL, NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16'),
(15, 'Comfort Rooms - Academic Building 1', 11, 'Academic Building 1', 'Restrooms (CR). Keywords: restroom, comfort room, CR, toilet.', 14.2416153, 120.9791444, NULL, 'unknown', 0, 'Ground floor', NULL, NULL, '2026-11-30 11:21:23', '2026-11-30 11:32:16');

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
) ;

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
(1, 8, 'crowded', 'ad4ad6dcc7505943e08c0d8f3f422c6aba11fe11b71f604329b1467d9bc538f8', '2026-11-30 12:23:36'),
(2, 12, 'crowded', 'ad4ad6dcc7505943e08c0d8f3f422c6aba11fe11b71f604329b1467d9bc538f8', '2026-11-30 12:49:56'),
(3, 12, 'crowded', '7994e1d4820655d2d2213d60fa0140441a3c7a1568b5655a9445c8bdc70d06fb', '2026-11-30 13:08:00');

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
(6, 1, 'circle'),
(1, 3, 'admin'),
(5, 6, 'library'),
(2, 7, 'comlab'),
(3, 11, 'gym'),
(4, 12, 'canteen');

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
(7, 'Canteen', '#EA9CAF'),
(8, 'Clinic', '#EA9CAF'),
(9, 'Entrance', '#9c3d60'),
(10, 'Parking', '#7a5865'),
(11, 'Restroom', '#7a2c49'),
(12, 'Other', '#EA9CAF'),
(13, 'Facility', '#C2DC80');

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
) ;

-- --------------------------------------------------------

--
-- Table structure for table `path_nodes`
--

CREATE TABLE `path_nodes` (
  `id` int(10) UNSIGNED NOT NULL,
  `node_name` varchar(120) DEFAULT NULL,
  `latitude` decimal(10,7) NOT NULL,
  `longitude` decimal(10,7) NOT NULL
) ;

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
(1, 'CVSU Silang Administrator', 'Admin', '$2y$10$8KiRbaiMop30Q7baSN1Qoe0OgvI/IqZpDD2yxG33e.cB7K8a1esom', 'admin', 1, '2026-11-30 20:34:29', '2026-11-30 11:40:56');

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `building_images`
--
ALTER TABLE `building_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campus_locations`
--
ALTER TABLE `campus_locations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campus_notices`
--
ALTER TABLE `campus_notices`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `crowd_reports`
--
ALTER TABLE `crowd_reports`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `location_aliases`
--
ALTER TABLE `location_aliases`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `location_categories`
--
ALTER TABLE `location_categories`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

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
