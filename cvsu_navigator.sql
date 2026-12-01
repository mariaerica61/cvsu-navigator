-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 01, 2026 at 04:19 PM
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
(6, 1, 'login', 'users', 1, '', '2026-12-01 12:51:34');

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
(1, 'CvSU Silang Circle', 9, 'Campus Front Area', 'Main roundabout at the front of the campus along G.R. Poblete Ave. Starting point of the campus map. Also known as the circle or rotunda.', 14.2403753, 120.9785324, 1, 'open', 1, 'Outdoor', 'Campus Roundabout', 'Open 24 hours', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(2, 'Guardpost (Main Gate)', 9, 'Campus Front Area', 'Main pedestrian and vehicle entrance with security guardpost. Keywords: entrance, security, guard, guardpost, gate.', 14.2407793, 120.9786251, NULL, 'open', 1, 'Ground level', 'Guardpost', 'Open 24 hours', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(3, 'First Building', 2, 'First Building', 'Two-storey academic building housing TED Faculty Room, Young Educators Society Office, and Grade 7 to 10 classrooms (Rooms 111-125). Keywords: building 1, first building, TED, YES, high school.', 14.2410486, 120.9789509, NULL, 'open', 0, '1st Floor - 2nd Floor', 'Rooms 111 - 125', 'Mon-Sat 7:00 AM - 6:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:42:12'),
(4, 'Second Building', 13, 'Second Building', 'Two-storey building housing Supply Office, Clinic, Maintenance Room, Resource Generation Office, classrooms (Rooms 211-225), and 2nd floor restrooms. Keywords: building 2, second building, clinic, supply, maintenance, RGO.', 14.2414533, 120.9788564, NULL, 'open', 1, '1st Floor - 2nd Floor', 'Rooms 211 - 225, Clinic & Restroom', 'Mon-Sat 7:00 AM - 6:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(5, 'ROTC Headquarters', 1, 'Beside Second Building', 'Reserve Officers Training Corps headquarters located right beside Second Building. Keywords: ROTC, HQ, headquarters, military, NSTP.', 14.2415600, 120.9789600, NULL, 'open', 1, 'Ground Floor', 'ROTC Headquarters', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(6, 'Job Placement and Gender and Development Office', 1, 'Beside Second Building', 'Job Placement and Gender and Development (GAD) Office located right beside Second Building. Keywords: job placement, GAD, gender and development, career, office.', 14.2416300, 120.9790100, NULL, 'open', 1, 'Ground Floor', 'Job Placement & GAD Office', 'Mon-Fri 8:00 AM - 5:00 PM', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(7, 'Gymnasium', 6, 'Gymnasium', 'Covered court for PE classes, sports, university events, and Quality Assurance and Accreditation Office behind the stage. Keywords: gym, covered court, sports, basketball, PE, quality assurance, accreditation.', 14.2425313, 120.9791814, NULL, 'open', 1, 'Ground level', 'Main Court & Behind the Stage', 'Mon-Sat 7:00 AM - 8:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(8, 'Canteen', 7, 'Canteen Building', 'Food stalls and dining area for students and staff. Popular menu highlight: toge with rice! Keywords: canteen, cafeteria, food, lunch, eat, toge with rice, toge.', 14.2418123, 120.9786714, NULL, 'open', 1, 'Ground Floor', 'Canteen & Food Stalls', 'Mon-Sat 7:00 AM - 5:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(9, 'Third Building', 1, 'Third Building', 'Five-storey main building housing Admin Office, Campus Administrator, OSAS, AVR, DTHM/DIT/Psych/Management Faculty Rooms, Computer Labs 1-4, Library, HRM & Psych Labs, Research & Extension, Tourism Mock Room, classrooms (311-359), and CSG Room. Keywords: building 3, third building, admin, library, comlab, OSAS, CSG.', 14.2420823, 120.9790424, NULL, 'open', 1, '1st Floor - 5th Floor', 'Rooms 311 - 359, ComLabs 1-4, Library, CSG', 'Mon-Sat 7:00 AM - 8:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(10, '4th Building - CvSU Silang Hostel', 13, '4th Building', 'CvSU Silang Hostel facility. Keywords: building 4, fourth building, hostel, accommodation, guest house.', 14.2422613, 120.9792274, NULL, 'open', 1, 'Ground & Upper Floors', 'CvSU Silang Hostel', 'By reservation / office hours', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(11, 'Parking Area', 10, 'Campus Grounds', 'Parking area for vehicles and motorcycles. Keywords: parking, park, car, motorcycle.', 14.2410943, 120.9790884, NULL, 'open', 1, 'Outdoor', 'Campus Parking', 'Mon-Sat 6:00 AM - 8:00 PM', NULL, '2026-11-30 03:21:23', '2026-11-30 03:32:16'),
(12, 'Evacuation Area', 17, 'CvSU Silang Circle', 'Primary campus emergency evacuation and assembly area at CvSU Silang Circle. Follow the red exit lines along the campus walkways and G.R. Poblete Ave to reach the orange evacuation zone. Keywords: evacuation, assembly area, emergency, safety, exit, drill, circle.', 14.2404150, 120.9785650, 1, 'open', 1, 'Outdoor', 'Emergency Assembly Point (CvSU Silang Circle)', 'Open 24 hours', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(13, 'Guardpost Dog', 15, 'Guardpost', 'Friendly campus dog usually spotted near the main gate guardpost. Keywords: dog, puppy, guardpost, pet, animal.', 14.2407950, 120.9786550, NULL, 'open', 0, 'Ground level', 'Main Gate / Guardpost', 'Usually seen throughout the day', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(14, 'Gym Side Cat', 14, 'Gymnasium', 'Campus cat usually lounging along the side of the Gymnasium. Keywords: cat, meow, kitty, gym, pet, animal.', 14.2424900, 120.9791200, NULL, 'open', 0, 'Ground level', 'Gym Side', 'Mornings and afternoons', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(15, 'Second Building Dog', 15, 'Second Building', 'Campus dog often resting on the 2nd floor of Second Building near the female\'s restroom. Keywords: dog, second building, restroom, CR, pet, animal.', 14.2414750, 120.9788850, NULL, 'open', 0, '2nd Floor', 'Female\'s Restroom Area', 'Usually seen during daytime', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(16, 'Canteen Cat', 14, 'Canteen', 'Campus cat hanging out around the Canteen area. Keywords: cat, meow, canteen, food, pet, animal.', 14.2417900, 120.9786400, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Mornings and lunch time', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(17, 'Canteen Dog', 15, 'Canteen', 'Campus dog usually seen resting near the Canteen area. Keywords: dog, canteen, pet, animal.', 14.2418350, 120.9786500, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Mornings and lunch time', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00'),
(18, 'Canteen Chicken', 16, 'Canteen', 'Campus chicken wandering around the Canteen area. Keywords: chicken, bird, rooster, hen, canteen, pet, animal.', 14.2418100, 120.9787050, NULL, 'open', 0, 'Ground Floor', 'Canteen Area', 'Usually seen during daytime', NULL, '2026-12-01 05:00:00', '2026-12-01 05:00:00');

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
(17, 'Evacuation', '#3d8b59');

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
(1, 'CVSU Silang Administrator', 'Admin', '$2y$10$8KiRbaiMop30Q7baSN1Qoe0OgvI/IqZpDD2yxG33e.cB7K8a1esom', 'admin', 1, '2026-12-01 20:51:34', '2026-11-30 11:40:56');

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `building_images`
--
ALTER TABLE `building_images`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `campus_locations`
--
ALTER TABLE `campus_locations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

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
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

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
