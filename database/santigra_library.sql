-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 17, 2026 at 12:26 AM
-- Server version: 8.0.37
-- PHP Version: 7.4.33

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `santigra_library`
--

-- --------------------------------------------------------

--
-- Table structure for table `allocated`
--

CREATE TABLE `allocated` (
  `id` bigint UNSIGNED NOT NULL,
  `session_id` bigint UNSIGNED NOT NULL DEFAULT '1',
  `book_id` bigint UNSIGNED NOT NULL,
  `student_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `allocated`
--

INSERT INTO `allocated` (`id`, `session_id`, `book_id`, `student_id`, `created_at`, `updated_at`) VALUES
(1, 1, 4, 84, '2026-12-05 06:39:18', '2026-12-05 06:39:18'),
(2, 1, 3, 84, '2026-12-05 06:39:18', '2026-12-05 06:39:18');

-- --------------------------------------------------------

--
-- Table structure for table `books`
--

CREATE TABLE `books` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(55) COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_link` varchar(2048) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `quantity` int UNSIGNED NOT NULL DEFAULT '0',
  `price` decimal(10,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `class_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `books`
--

INSERT INTO `books` (`id`, `name`, `image_link`, `quantity`, `price`, `created_at`, `updated_at`, `class_id`) VALUES
(3, 'Awareness skills', '', 26, 260.00, '2026-12-05 06:34:08', '2026-12-05 06:34:08', 11),
(4, 'maths', NULL, 10, 100.00, '2026-12-05 06:37:09', '2026-12-09 08:21:29', 11),
(5, 'ARABIC BOOK', '', 605, 100.00, '2026-12-09 04:37:26', '2026-12-09 04:37:26', 11),
(6, 'ARABIC BOOK', '', 200, 100.00, '2026-12-09 04:45:56', '2026-12-09 04:45:56', 9),
(7, 'ARABIC BOOK', '', 200, 100.00, '2026-12-09 04:46:13', '2026-12-09 04:46:13', 10);

-- --------------------------------------------------------

--
-- Table structure for table `classes`
--

CREATE TABLE `classes` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(3) COLLATE utf8mb4_general_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `classes`
--

INSERT INTO `classes` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, '1', '2026-11-24 12:01:16', '2026-11-26 09:04:36'),
(2, '2', '2026-11-26 09:04:45', '2026-11-26 09:04:45'),
(3, '3', '2026-11-26 09:05:02', '2026-11-26 09:05:02'),
(4, '4', '2026-11-26 09:05:10', '2026-11-26 09:05:10'),
(5, '5', '2026-11-26 09:05:22', '2026-11-26 09:05:22'),
(6, '6', '2026-11-26 09:05:30', '2026-11-26 09:05:30'),
(7, '7', '2026-11-26 09:05:38', '2026-11-26 09:05:38'),
(8, '8', '2026-11-26 09:05:45', '2026-11-26 09:05:45'),
(9, 'NUR', '2026-11-26 09:06:02', '2026-11-26 09:06:02'),
(10, 'LKG', '2026-11-26 09:06:11', '2026-11-26 09:06:11'),
(11, 'UKG', '2026-11-26 09:06:19', '2026-11-26 09:06:19');

-- --------------------------------------------------------

--
-- Table structure for table `kit_stock`
--

CREATE TABLE `kit_stock` (
  `id` tinyint UNSIGNED NOT NULL DEFAULT '1',
  `tupi_hijab` int UNSIGNED NOT NULL DEFAULT '0',
  `id_card` int UNSIGNED NOT NULL DEFAULT '0',
  `dairy` int UNSIGNED NOT NULL DEFAULT '0',
  `socks` int UNSIGNED NOT NULL DEFAULT '0',
  `dress` int UNSIGNED NOT NULL DEFAULT '0',
  `bag` int UNSIGNED NOT NULL DEFAULT '0',
  `notebook` int UNSIGNED NOT NULL DEFAULT '0',
  `karate_dress` int UNSIGNED NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ;

--
-- Dumping data for table `kit_stock`
--

INSERT INTO `kit_stock` (`id`, `tupi_hijab`, `id_card`, `dairy`, `socks`, `dress`, `bag`, `notebook`, `karate_dress`, `created_at`, `updated_at`) VALUES
(1, 140, 0, 0, 0, 0, 0, 0, 0, '2026-12-17 05:44:04', '2026-12-17 06:08:43');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` bigint UNSIGNED NOT NULL,
  `year` varchar(9) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `year`, `created_at`, `updated_at`) VALUES
(1, '2026-2027', '2026-11-27 08:04:24', '2026-11-27 08:04:24');

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(55) COLLATE utf8mb4_unicode_ci NOT NULL,
  `roll` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `class_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`id`, `name`, `roll`, `phone`, `address`, `created_at`, `updated_at`, `class_id`) VALUES
(1, 'ALFINA KHATUN', '1', '8460933563', 'Chaltakhali', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(2, 'ABDUS SUHASN MULLICK', '2', '7319130871', 'Debandi', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(3, 'SK IFRA', '3', '9046423844', 'Dafadar para,dhasa', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(4, 'ANAAM PARVEEN', '4', '9932428416', 'Krishnananda pur', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(5, 'SEKH JAHID', '5', '9734549095', 'Senkarhati', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(6, 'JUHANAT KHATUN', '6', '9830525631', 'Narendrapur', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(7, 'MOMTAHENA KHATUN', '7', '9883101506', 'Narendrapur', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(8, 'TOSLIMA KHATUN', '8', '7063232399', 'Manikura', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(9, 'FAZIA KHATUN', '10', '8617567179', 'Aymachak', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(10, 'FIZA SULTANA', '11', '8582890400', 'Aymachack', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(11, 'SEKH JUNEAYESHA', '12', '8328738466', 'Krishnananda pur', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(12, 'AKSHA TASLIM', '13', '9883108374', 'Krishnananda pur', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(13, 'SK ISAL', '14', '7908797442', 'Bhursit bamunpara', '2026-11-30 10:07:08', '2026-11-30 10:07:08', 1),
(14, 'SK SARFARAJ', '1', '7679174848', 'DAFADARPARA', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(15, 'NAJMA KHATUN', '2', '7602227855', 'BASANTAPUR', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(16, 'MD ERFAN MOLLA', '3', '9874967666', 'BASANTAPUR', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(17, 'MD SK ANNUR ALI', '4', '7407567241', 'SEKRAHATI', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(18, 'HOSENARA KHATUN', '5', '7407032114', 'NARENDRAPUR', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(19, 'SK ARZU', '6', '9732792147', 'KRISHNANDAPUR', '2026-11-30 10:11:35', '2026-11-30 10:11:35', 2),
(20, 'JANNATUN PARVIN', '1', '7872694265', 'Krishnanandapur,munshirhat', '2026-11-30 10:13:37', '2026-11-30 10:13:37', 3),
(21, 'MINNAT KHATUN', '2', '7479300820', 'Krishnanandapur,munshirhat', '2026-11-30 10:13:37', '2026-11-30 10:13:37', 3),
(22, 'SANJUNA KHATUN', '3', '7449827390', 'Prasadpur,jangipara', '2026-11-30 10:13:37', '2026-11-30 10:13:37', 3),
(23, 'SEKH JUNAID', '4', '9134634273', 'Bhetke para, basanta pur', '2026-11-30 10:13:37', '2026-11-30 10:13:37', 3),
(24, 'UNAISHA KHATUN', '5', '8328785929', 'Dhasa munshirhat', '2026-11-30 10:13:37', '2026-11-30 10:13:37', 3),
(25, 'HUMAERA PARVIN SEKH', '1', '8478058369', 'Krishnanandapur', '2026-11-30 10:14:20', '2026-11-30 10:14:20', 4),
(26, 'YOUSUF YASIN SHAIKH', '2', '8369478330', 'Kharda bamunpara', '2026-11-30 10:14:20', '2026-11-30 10:14:20', 4),
(27, 'RUMAYSA PARBIN', '3', '9874967666', 'Basantapur molla para', '2026-11-30 10:14:20', '2026-11-30 10:14:20', 4),
(28, 'SK JUNAYED', '4', '8010359099', 'Chaltakhali', '2026-11-30 10:14:20', '2026-11-30 10:14:20', 4),
(29, 'SK MISHRA', '3', '8478058369', 'SIKI NARENDRAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(30, 'SEKH HASHIMI', '5', '8788431945', 'KRISHNANANDAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(31, 'SOHANA KHATUN', '7', '9564451590', 'BHURSIT BAMUN PARA', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(32, 'RUMAISA KHATUN', '9', '7003840944', 'JAGANNATHPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(33, 'SK TANVIR', '10', '7479300820', 'KRISHNANANDAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(34, 'SEKH NOMAN', '11', '786397582', 'BHURSIT BAMUN PARA', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(35, 'NOOR AFSHA', '12', '6290147305', 'NARENDRAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(36, 'SK RAHID', '13', '9732767676', 'KRISHNANANDAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(37, 'SK MIZANUR RAHMAN', '14', '7699383646', 'KRISHNANANDAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(38, 'MUSHI MD YAFIS', '15', '8370863461', 'NARENDRAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(39, 'SEKH MUJAHID', '16', '7699476585', 'BISWANATHPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(40, 'SEKH AYAN', '17', '6297340479', 'NARENDRAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(41, 'FAIHAN SHAIKH', '19', '9933350853', 'BASANTAPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(42, 'SEKH MEHRAB HOSSAIN', '20', '8609337698', 'DHOSA BISWANATHPUR', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(43, 'SK UMAR', '21', '9242201596', 'BAMUN PARA', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(44, 'IQRA ANAM', '23', '7439761316', 'HAFIJPUR MAJER PARA', '2026-11-30 10:16:32', '2026-11-30 10:16:32', 9),
(45, 'AFIYA KHATUN', '1', '7029754995', 'BHURSHIT BAMUNPARA', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(46, 'ASIFA MULLICK', '2', '7872495384', 'NARENDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(47, 'AQSA MULLICK', '3', '8167349578', 'NARENDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(48, 'SK BADSHA JAHANGIR', '4', '8900486645', 'KRISHNANDAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(49, 'HAIFA PARVEEN', '5', '9734585415', 'KRISHNANDAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(50, 'SK JINAT', '6', '8902101751', 'NARENDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(51, 'SK MD JUNAID', '7', '7872694265', 'KRISNANDAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(52, 'SK NAWAJ', '9', '8392043813', 'BISWANATHPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(53, 'RAISA KHATUN', '10', '9732644917', 'AYMACHAK', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(54, 'SEKH ISHAK', '11', '8617424576', 'BISHWANATHPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(55, 'SK RIYAZ', '13', '8918898861', 'KRISHNANDAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(56, 'SEKH JUNAYED', '14', '9907146820', 'NARENDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(57, 'SAYEED SHOAB AHMED', '15', '9564367399', 'NARENDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(58, 'NUSRAT KAZI', '17', '9083303050', 'BISWANATHPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(59, 'NOMAN SAIFI', '19', '7737038398', 'BASANTAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(60, 'MUSAF MALLICK', '20', '8286185472', 'NARANDRAPUR', '2026-11-30 10:18:38', '2026-11-30 10:18:38', 10),
(61, 'AFIYA KHATUN', '1', '7319165822', 'Chaltakhali', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(62, 'ABUTALHA MUNSI', '2', '8597271915', 'narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(63, 'AMAN DEWAN', '3', '7679539764', 'krishnandapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(64, 'ABDUL AHAD MOLLA', '4', '7518850221', 'jagannathpur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(65, 'ATIKA KHATUN', '5', '7318915482', 'jagannathpur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(66, 'SUMAIRA KHATUN', '6', '9635114165', 'Siki narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(67, 'SK AYMAN', '7', '8617013457', 'Narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(68, 'FARHAN ALI DEWYAN', '8', '9732602377', 'krishnandapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(69, 'ISHIKA KHATUN', '9', '8537948581', 'chaltakhali', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(70, 'JUBAIR MUNSI', '10', '8670937154', 'Narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(71, 'SEIKH MEFTAHUDDIN', '11', '8346918697', 'narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(72, 'MAHERA SK', '12', '8478058369', 'krishnanandapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(73, 'MAHEK KHATUN', '13', '8513841297', 'Narendrapure', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(74, 'SK MD RAFAT', '14', '8436679804', 'Chaltakhali', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(75, 'SK MIRAN ALI', '15', '6295747197', 'Badamtala', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(76, 'MAHINUR SULTANA', '16', '9875388522', 'dhosa', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(77, 'NUSAIFA KHATUN', '17', '6296430322', 'Siki narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(78, 'NADIA NUR', '18', '8944856263', 'Chaltakhali', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(79, 'SEKH RAHMAN', '19', '8641090995', 'Siki narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(80, 'SK TAHER', '20', '7432032050', 'Narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(81, 'ROFIUDDIN SARDAR', '21', '7679629277', 'dhosa', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(82, 'ZISHAN MOLLICK', '23', '8116779873', 'aymachak', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(83, 'SEKH AYAN', '24', '8250095494', 'Siki narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11),
(84, 'SK TANVIR AAHAN', '25', '9732903605', 'narendrapur', '2026-11-30 10:19:47', '2026-11-30 10:19:47', 11);

-- --------------------------------------------------------

--
-- Table structure for table `student_kits`
--

CREATE TABLE `student_kits` (
  `student_id` bigint UNSIGNED NOT NULL,
  `tupi_hijab` tinyint(1) NOT NULL DEFAULT '0',
  `id_card` tinyint(1) NOT NULL DEFAULT '0',
  `dairy` tinyint(1) NOT NULL DEFAULT '0',
  `socks` tinyint(1) NOT NULL DEFAULT '0',
  `dress` tinyint(1) NOT NULL DEFAULT '0',
  `bag` tinyint(1) NOT NULL DEFAULT '0',
  `notebook` tinyint(1) NOT NULL DEFAULT '0',
  `karate_dress` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `student_kits`
--

INSERT INTO `student_kits` (`student_id`, `tupi_hijab`, `id_card`, `dairy`, `socks`, `dress`, `bag`, `notebook`, `karate_dress`, `created_at`, `updated_at`) VALUES
(83, 0, 0, 0, 0, 0, 0, 0, 0, '2026-12-16 11:02:13', '2026-12-16 11:02:48');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `username` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `password` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(25) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `email`, `phone`, `created_at`, `updated_at`) VALUES
(1, 'admin_library', 'library@2026', 'mmlibrary@gmail.com', '7998082902', '2026-11-27 08:05:44', '2026-11-27 08:05:44');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `allocated`
--
ALTER TABLE `allocated`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_student_book_session` (`session_id`,`book_id`,`student_id`),
  ADD KEY `fk_allocated_book` (`book_id`),
  ADD KEY `fk_allocated_student` (`student_id`);

--
-- Indexes for table `books`
--
ALTER TABLE `books`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_books_class` (`class_id`);

--
-- Indexes for table `classes`
--
ALTER TABLE `classes`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `kit_stock`
--
ALTER TABLE `kit_stock`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_session_year` (`year`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`id`),
  ADD KEY `fk_students_class` (`class_id`);

--
-- Indexes for table `student_kits`
--
ALTER TABLE `student_kits`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_username` (`username`),
  ADD UNIQUE KEY `unique_email` (`email`),
  ADD UNIQUE KEY `unique_phone` (`phone`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `allocated`
--
ALTER TABLE `allocated`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `books`
--
ALTER TABLE `books`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `classes`
--
ALTER TABLE `classes`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `sessions`
--
ALTER TABLE `sessions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=91;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `allocated`
--
ALTER TABLE `allocated`
  ADD CONSTRAINT `fk_allocated_book` FOREIGN KEY (`book_id`) REFERENCES `books` (`id`),
  ADD CONSTRAINT `fk_allocated_session` FOREIGN KEY (`session_id`) REFERENCES `sessions` (`id`),
  ADD CONSTRAINT `fk_allocated_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`);

--
-- Constraints for table `books`
--
ALTER TABLE `books`
  ADD CONSTRAINT `fk_books_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `students`
--
ALTER TABLE `students`
  ADD CONSTRAINT `fk_students_class` FOREIGN KEY (`class_id`) REFERENCES `classes` (`id`);

--
-- Constraints for table `student_kits`
--
ALTER TABLE `student_kits`
  ADD CONSTRAINT `fk_student_kits_student` FOREIGN KEY (`student_id`) REFERENCES `students` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
