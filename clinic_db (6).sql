-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 21, 2025 at 05:13 AM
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
-- Database: `clinic_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `Appointment_ID` int(11) NOT NULL,
  `Patient_ID` int(11) DEFAULT NULL,
  `Dentist_ID` int(11) DEFAULT NULL,
  `Admin_ID` int(11) DEFAULT NULL,
  `Appointment_Date` date NOT NULL,
  `Appointment_Time` time NOT NULL,
  `Appointment_Status` varchar(50) DEFAULT 'Pending',
  `Service_Type` varchar(100) DEFAULT NULL,
  `Patient_Name_Custom` varchar(255) DEFAULT NULL,
  `start_time` time NOT NULL,
  `end_time` time NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `dentistavailability`
--

CREATE TABLE `dentistavailability` (
  `id` int(11) NOT NULL,
  `Dentist_ID` int(11) DEFAULT NULL,
  `available_date` date DEFAULT NULL,
  `available_time` time DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dentistavailability`
--

INSERT INTO `dentistavailability` (`id`, `Dentist_ID`, `available_date`, `available_time`) VALUES
(2151311, 1, '2025-06-13', '10:00:00'),
(2151312, 1, '2025-06-13', '11:00:00'),
(2151313, 1, '2025-06-13', '12:00:00'),
(2151314, 1, '2025-06-13', '13:00:00'),
(2151315, 1, '2025-06-13', '14:00:00'),
(2151316, 1, '2025-06-13', '15:00:00'),
(2151317, 1, '2025-06-13', '16:00:00'),
(2151318, 1, '2025-06-13', '17:00:00'),
(2151342, 1, '2025-06-14', '10:00:00'),
(2151343, 1, '2025-06-14', '11:00:00'),
(2151344, 1, '2025-06-14', '12:00:00'),
(2151345, 1, '2025-06-14', '13:00:00'),
(2151346, 1, '2025-06-14', '14:00:00'),
(2151347, 1, '2025-06-14', '15:00:00'),
(2151348, 1, '2025-06-14', '16:00:00'),
(2151349, 1, '2025-06-14', '17:00:00'),
(2151373, 1, '2025-06-16', '10:00:00'),
(2151374, 1, '2025-06-16', '11:00:00'),
(2151375, 1, '2025-06-16', '12:00:00'),
(2151376, 1, '2025-06-16', '13:00:00'),
(2151377, 1, '2025-06-16', '14:00:00'),
(2151378, 1, '2025-06-16', '15:00:00'),
(2151379, 1, '2025-06-16', '16:00:00'),
(2151380, 1, '2025-06-16', '17:00:00'),
(2151404, 1, '2025-06-17', '10:00:00'),
(2151405, 1, '2025-06-17', '11:00:00'),
(2151406, 1, '2025-06-17', '12:00:00'),
(2151407, 1, '2025-06-17', '13:00:00'),
(2151408, 1, '2025-06-17', '14:00:00'),
(2151409, 1, '2025-06-17', '15:00:00'),
(2151410, 1, '2025-06-17', '16:00:00'),
(2151411, 1, '2025-06-17', '17:00:00'),
(2151435, 1, '2025-06-18', '10:00:00'),
(2151436, 1, '2025-06-18', '11:00:00'),
(2151437, 1, '2025-06-18', '12:00:00'),
(2151438, 1, '2025-06-18', '13:00:00'),
(2151439, 1, '2025-06-18', '14:00:00'),
(2151440, 1, '2025-06-18', '15:00:00'),
(2151441, 1, '2025-06-18', '16:00:00'),
(2151442, 1, '2025-06-18', '17:00:00'),
(2151466, 1, '2025-06-19', '10:00:00'),
(2151467, 1, '2025-06-19', '11:00:00'),
(2151468, 1, '2025-06-19', '12:00:00'),
(2151469, 1, '2025-06-19', '13:00:00'),
(2151470, 1, '2025-06-19', '14:00:00'),
(2151471, 1, '2025-06-19', '15:00:00'),
(2151472, 1, '2025-06-19', '16:00:00'),
(2151473, 1, '2025-06-19', '17:00:00'),
(2151319, 2, '2025-06-13', '14:00:00'),
(2151320, 2, '2025-06-13', '15:00:00'),
(2151321, 2, '2025-06-13', '16:00:00'),
(2151322, 2, '2025-06-13', '17:00:00'),
(2151350, 2, '2025-06-14', '14:00:00'),
(2151351, 2, '2025-06-14', '15:00:00'),
(2151352, 2, '2025-06-14', '16:00:00'),
(2151353, 2, '2025-06-14', '17:00:00'),
(2151381, 2, '2025-06-16', '14:00:00'),
(2151382, 2, '2025-06-16', '15:00:00'),
(2151383, 2, '2025-06-16', '16:00:00'),
(2151384, 2, '2025-06-16', '17:00:00'),
(2151412, 2, '2025-06-17', '14:00:00'),
(2151413, 2, '2025-06-17', '15:00:00'),
(2151414, 2, '2025-06-17', '16:00:00'),
(2151415, 2, '2025-06-17', '17:00:00'),
(2151443, 2, '2025-06-18', '14:00:00'),
(2151444, 2, '2025-06-18', '15:00:00'),
(2151445, 2, '2025-06-18', '16:00:00'),
(2151446, 2, '2025-06-18', '17:00:00'),
(2151474, 2, '2025-06-19', '14:00:00'),
(2151475, 2, '2025-06-19', '15:00:00'),
(2151476, 2, '2025-06-19', '16:00:00'),
(2151477, 2, '2025-06-19', '17:00:00'),
(2151323, 3, '2025-06-13', '09:00:00'),
(2151324, 3, '2025-06-13', '10:00:00'),
(2151325, 3, '2025-06-13', '11:00:00'),
(2151326, 3, '2025-06-13', '12:00:00'),
(2151327, 3, '2025-06-13', '13:00:00'),
(2151328, 3, '2025-06-13', '14:00:00'),
(2151329, 3, '2025-06-13', '15:00:00'),
(2151330, 3, '2025-06-13', '16:00:00'),
(2151354, 3, '2025-06-14', '09:00:00'),
(2151355, 3, '2025-06-14', '10:00:00'),
(2151356, 3, '2025-06-14', '11:00:00'),
(2151357, 3, '2025-06-14', '12:00:00'),
(2151358, 3, '2025-06-14', '13:00:00'),
(2151359, 3, '2025-06-14', '14:00:00'),
(2151360, 3, '2025-06-14', '15:00:00'),
(2151361, 3, '2025-06-14', '16:00:00'),
(2151385, 3, '2025-06-16', '09:00:00'),
(2151386, 3, '2025-06-16', '10:00:00'),
(2151387, 3, '2025-06-16', '11:00:00'),
(2151388, 3, '2025-06-16', '12:00:00'),
(2151389, 3, '2025-06-16', '13:00:00'),
(2151390, 3, '2025-06-16', '14:00:00'),
(2151391, 3, '2025-06-16', '15:00:00'),
(2151392, 3, '2025-06-16', '16:00:00'),
(2151416, 3, '2025-06-17', '09:00:00'),
(2151417, 3, '2025-06-17', '10:00:00'),
(2151418, 3, '2025-06-17', '11:00:00'),
(2151419, 3, '2025-06-17', '12:00:00'),
(2151420, 3, '2025-06-17', '13:00:00'),
(2151421, 3, '2025-06-17', '14:00:00'),
(2151422, 3, '2025-06-17', '15:00:00'),
(2151423, 3, '2025-06-17', '16:00:00'),
(2151447, 3, '2025-06-18', '09:00:00'),
(2151448, 3, '2025-06-18', '10:00:00'),
(2151449, 3, '2025-06-18', '11:00:00'),
(2151450, 3, '2025-06-18', '12:00:00'),
(2151451, 3, '2025-06-18', '13:00:00'),
(2151452, 3, '2025-06-18', '14:00:00'),
(2151453, 3, '2025-06-18', '15:00:00'),
(2151454, 3, '2025-06-18', '16:00:00'),
(2151478, 3, '2025-06-19', '09:00:00'),
(2151479, 3, '2025-06-19', '10:00:00'),
(2151480, 3, '2025-06-19', '11:00:00'),
(2151481, 3, '2025-06-19', '12:00:00'),
(2151482, 3, '2025-06-19', '13:00:00'),
(2151483, 3, '2025-06-19', '14:00:00'),
(2151484, 3, '2025-06-19', '15:00:00'),
(2151485, 3, '2025-06-19', '16:00:00'),
(2151331, 4, '2025-06-13', '10:00:00'),
(2151332, 4, '2025-06-13', '11:00:00'),
(2151333, 4, '2025-06-13', '12:00:00'),
(2151334, 4, '2025-06-13', '13:00:00'),
(2151335, 4, '2025-06-13', '14:00:00'),
(2151336, 4, '2025-06-13', '15:00:00'),
(2151362, 4, '2025-06-14', '10:00:00'),
(2151363, 4, '2025-06-14', '11:00:00'),
(2151364, 4, '2025-06-14', '12:00:00'),
(2151365, 4, '2025-06-14', '13:00:00'),
(2151366, 4, '2025-06-14', '14:00:00'),
(2151367, 4, '2025-06-14', '15:00:00'),
(2151393, 4, '2025-06-16', '10:00:00'),
(2151394, 4, '2025-06-16', '11:00:00'),
(2151395, 4, '2025-06-16', '12:00:00'),
(2151396, 4, '2025-06-16', '13:00:00'),
(2151397, 4, '2025-06-16', '14:00:00'),
(2151398, 4, '2025-06-16', '15:00:00'),
(2151424, 4, '2025-06-17', '10:00:00'),
(2151425, 4, '2025-06-17', '11:00:00'),
(2151426, 4, '2025-06-17', '12:00:00'),
(2151427, 4, '2025-06-17', '13:00:00'),
(2151428, 4, '2025-06-17', '14:00:00'),
(2151429, 4, '2025-06-17', '15:00:00'),
(2151455, 4, '2025-06-18', '10:00:00'),
(2151456, 4, '2025-06-18', '11:00:00'),
(2151457, 4, '2025-06-18', '12:00:00'),
(2151458, 4, '2025-06-18', '13:00:00'),
(2151459, 4, '2025-06-18', '14:00:00'),
(2151460, 4, '2025-06-18', '15:00:00'),
(2151486, 4, '2025-06-19', '10:00:00'),
(2151487, 4, '2025-06-19', '11:00:00'),
(2151488, 4, '2025-06-19', '12:00:00'),
(2151489, 4, '2025-06-19', '13:00:00'),
(2151490, 4, '2025-06-19', '14:00:00'),
(2151491, 4, '2025-06-19', '15:00:00'),
(2151337, 5, '2025-06-13', '13:00:00'),
(2151338, 5, '2025-06-13', '14:00:00'),
(2151339, 5, '2025-06-13', '15:00:00'),
(2151340, 5, '2025-06-13', '16:00:00'),
(2151341, 5, '2025-06-13', '17:00:00'),
(2151368, 5, '2025-06-14', '13:00:00'),
(2151369, 5, '2025-06-14', '14:00:00'),
(2151370, 5, '2025-06-14', '15:00:00'),
(2151371, 5, '2025-06-14', '16:00:00'),
(2151372, 5, '2025-06-14', '17:00:00'),
(2151399, 5, '2025-06-16', '13:00:00'),
(2151400, 5, '2025-06-16', '14:00:00'),
(2151401, 5, '2025-06-16', '15:00:00'),
(2151402, 5, '2025-06-16', '16:00:00'),
(2151403, 5, '2025-06-16', '17:00:00'),
(2151430, 5, '2025-06-17', '13:00:00'),
(2151431, 5, '2025-06-17', '14:00:00'),
(2151432, 5, '2025-06-17', '15:00:00'),
(2151433, 5, '2025-06-17', '16:00:00'),
(2151434, 5, '2025-06-17', '17:00:00'),
(2151461, 5, '2025-06-18', '13:00:00'),
(2151462, 5, '2025-06-18', '14:00:00'),
(2151463, 5, '2025-06-18', '15:00:00'),
(2151464, 5, '2025-06-18', '16:00:00'),
(2151465, 5, '2025-06-18', '17:00:00'),
(2151492, 5, '2025-06-19', '13:00:00'),
(2151493, 5, '2025-06-19', '14:00:00'),
(2151494, 5, '2025-06-19', '15:00:00'),
(2151495, 5, '2025-06-19', '16:00:00'),
(2151496, 5, '2025-06-19', '17:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `dentists`
--

CREATE TABLE `dentists` (
  `Dentist_ID` int(11) NOT NULL,
  `Admin_ID` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `specialization` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `dentists`
--

INSERT INTO `dentists` (`Dentist_ID`, `Admin_ID`, `name`, `phone`, `specialization`) VALUES
(1, NULL, 'Dra. Aurea Umipig', NULL, 'Root Canal, Dental Crowns & Bridges'),
(2, NULL, 'Dra. Alyssa Quiambao', NULL, 'Cosmetic Dentistry, Professional Teeth Whitening'),
(3, NULL, 'Dr. Ramon De Guzman', NULL, 'Orthodontic Treatment, Pediatric Dentistry'),
(4, NULL, 'Dr. John Jimenez', NULL, 'General Dental Checkup, Gum Disease Treatment'),
(5, NULL, 'Dr. Lester Cruz', NULL, 'Dental Implants, Wisdom Teeth Extraction');

-- --------------------------------------------------------

--
-- Table structure for table `password_change_requests`
--

CREATE TABLE `password_change_requests` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `new_password` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `expiry` datetime NOT NULL,
  `used` tinyint(1) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `password_change_requests`
--

INSERT INTO `password_change_requests` (`id`, `user_id`, `email`, `new_password`, `token`, `expiry`, `used`, `created_at`) VALUES
(1, 5, 'villahennesy400@gmail.com', '$2y$10$HpQxh.jb0j7SITYur2aFX.P.t94WNIozgmUFa3lt65qQY7i0UXprm', 'b04212020acb53e510d2cd42115fe6800eee9b44f87f474f7927abcdf309ba3b', '2025-07-20 13:20:57', 0, '2025-07-20 18:20:57'),
(2, 5, 'villahennesy400@gmail.com', '$2y$10$ITfmXnSw759UPUuZshd4/uHEOyrOtTh4S.3LIJ4nzAps7ZWCQau0m', 'ca17243b8cbb3940541860eb26c722d10b6a872fe366e90bff1b29937ae2db8f', '2025-07-20 13:21:44', 0, '2025-07-20 18:21:44'),
(3, 5, 'villahennesy400@gmail.com', '$2y$10$ad5O6QDWVSbZyBhiBnOd7uTruO49ZHivvb2eHtdW6fhxNvZqf3kbS', '779772604b71320ae8bf17356fb9f7156827f2b5dc49f9e5cd28be1c1ca864df', '2025-07-20 13:22:18', 0, '2025-07-20 18:22:18'),
(4, 5, 'villahennesy400@gmail.com', '$2y$10$2KSeZ6tnQjTqEMk0PpI38eUrQj9FESXo7HF5XXB3NVt56MoiJcEGK', '6b59c404ea244faae70e07a6e879ad0c911c3219b9e0fd9a9b5da5ccd19dbae4', '2025-07-20 13:25:52', 0, '2025-07-20 18:25:52'),
(5, 5, 'villahennesy400@gmail.com', '$2y$10$96vjnMvAUA3Nj2mjhuwZtO5O9v4Tv4oSf0UGoHuwSlH0dlaiKNF1a', '945aaf51123b5a0dd45cbf377367e1ef32a564a09fa4ee4bddc22b269202ac09', '2025-07-20 13:26:31', 0, '2025-07-20 18:26:31'),
(6, 5, 'villahennesy400@gmail.com', '$2y$10$cFXcU9EcBtlt1o/mvALjDe09sYfRLc3dILIW7YFxAJbN9jhb2M9bO', '161772e2c78175d4fa6d0eeb0934a34817f36440742ccc5237c186894095bdc7', '2025-07-20 13:27:57', 0, '2025-07-20 18:27:57'),
(7, 5, 'villahennesy400@gmail.com', '$2y$10$MGgG5MBfi1t/BxTAHiW2de01jhBGBG3kEcsbDVrpYuBRR8LCZJVVi', 'a799ff5dd2434531c9547dd0e7228d77a9808b42956e4c52d1c1d8647644fecc', '2025-07-20 13:35:18', 0, '2025-07-20 18:35:18'),
(8, 5, 'villahennesy400@gmail.com', '$2y$10$xEG0IDfEIsDI/P4CVzpN9umjEl7Ral/vwPRXBRTWedVohZd.mi2Xy', 'e5b3553311473aae576b52bd4dc51be81764a5975f4afd06c77aa144f24b4728', '2025-07-20 13:36:24', 0, '2025-07-20 18:36:24'),
(9, 5, 'villahennesy400@gmail.com', '$2y$10$vGzgMScukbI41dY08uqeyeXrFj2UeNx3Sopc0/vMDA/YeL1hvHwVC', 'cb0d1ae32c9165e28bbc65a2eea165c582b18a1a995055d3a727048581b2171a', '2025-07-20 13:37:23', 0, '2025-07-20 18:37:23'),
(10, 5, 'villahennesy400@gmail.com', '$2y$10$IEsCETjpkpslQgTNa8Axk.2ftOGpl0Fgwtl7blDKnhPhuYD2qu0/S', '8c8da750a91dd8757f600dfe8abafd2fe86c873a2725fa3ce922513db72aaf28', '2025-07-20 13:38:10', 0, '2025-07-20 18:38:10'),
(11, 5, 'villahennesy400@gmail.com', '$2y$10$E/U6vHR45UtM1CxSFPGLVeYPBHs4fTNWWCtJqI4bKcJUAcLSz.4Le', '01dd568c5532985aeff6ef07a2b5fb5a931065946ea0b694d10fb6585504a37e', '2025-07-20 13:45:36', 0, '2025-07-20 18:45:36'),
(12, 5, 'villahennesy400@gmail.com', '$2y$10$qzecENgNYX7l8LhRWn3RU.oWWiFN/1orJcL69TL2TH7kde23zhRuS', '815a8ac44a10509f5d586b884dfbdae16d673d6f9ac2c68639157f75dd304a4f', '2025-07-20 13:46:04', 0, '2025-07-20 18:46:04'),
(13, 5, 'villahennesy400@gmail.com', '$2y$10$pfgMxnWpzeiFxAVddRbFr.By7OjrRwbWFZTDbdyMS7GkBqbRkzg.u', 'e804a4186023f137fecef280845da97cfc89127e4d9652e8d6918c67e7a22bae', '2025-07-20 13:47:02', 0, '2025-07-20 18:47:02'),
(14, 5, 'villahennesy400@gmail.com', '$2y$10$zxEIK7XQOIwYhK3VyVmT2OeTUoLwz.AtqI19s6ih6e2pLo0efwRk.', 'b9193a905ab393c1b3436318ced6876008f2bf2c906de5645c24f634f9b16a8e', '2025-07-20 13:49:07', 0, '2025-07-20 18:49:07'),
(15, 5, 'villahennesy400@gmail.com', '$2y$10$Bh2G.Y6h0rNued6OCiZO2u5JiCI.5.CCmi/kBTwjDlmd3/qU0nhpO', '1df8da6131f1803fb41ed9aeef059327ec4e70ff91a538ea86ad351a131afe8a', '2025-07-20 13:49:31', 0, '2025-07-20 18:49:31'),
(16, 5, 'villahennesy400@gmail.com', '$2y$10$mGCh8hn43fJE0rzbS/f6DOYfa3WxarKoO8FdBbNwVmc70WV7qwvVq', 'a1579afd6b35aa9c92274c01c50fd3312ddd11f0be49b898b982f55cad032088', '2025-07-20 14:00:31', 0, '2025-07-20 19:00:31'),
(17, 5, 'villahennesy400@gmail.com', '$2y$10$twZdk10xuT6yyhTN5ICaRurM/iFHBptCvDqIFxoxzdlvaZ2Jq0C7C', 'ee652078ecee480168bdf36800321c351eee0ba6a8097869477d428d945f897c', '2025-07-20 14:02:49', 0, '2025-07-20 19:02:49'),
(18, 5, 'villahennesy400@gmail.com', '$2y$10$aVK8t0R3Kbkin1M92hWpmeRPSGGXfsaOthjIxuweSIr2SeENBxbV.', '5c7706f497beb7b705103362a6b6a55fe93a7e197cc222ff50f4f3280fa0d50d', '2025-07-20 14:07:22', 0, '2025-07-20 19:07:22'),
(19, 5, 'villahennesy400@gmail.com', '$2y$10$gLlkC1z5D.WplLmnsmI2OuycNNjy0KfQkX4J5euWXO18bybgIe3Wy', 'bfc8969ff807424035980b2d97375d67952bd1d7ae09256f5e1cc271b3c17e69', '2025-07-20 14:09:21', 0, '2025-07-20 19:09:21'),
(20, 5, 'villahennesy400@gmail.com', '$2y$10$NAYUYX8nPQw0XLCu2V9yHetLIxdN/WPFlpdhM6RCVQCaRRbW2ubNS', '567ff9b8539441cda6282711e193ea09675e30ec114ea911cc9f2a2fb17a245b', '2025-07-20 14:10:08', 0, '2025-07-20 19:10:08'),
(21, 5, 'villahennesy400@gmail.com', '$2y$10$NBvixwt9jR8jzsbk4dWPRuvTXt2lgn7NjyitO5oKACP4iDvI.vryi', '11c6c446c3caf0ccff39d43ed77155575ceb8cf3309eed77442aa73b587ef7cc', '2025-07-20 14:11:15', 0, '2025-07-20 19:11:15'),
(22, 5, 'villahennesy400@gmail.com', '$2y$10$Q..to/zDnbluoegDo7MYAu8BEhkdhL9rlUiZCcKcuoUcKym90D8IW', '15ee581c5b0cef817b7ef87c4d31cdfa772ba6b57378760c4716243e42c2ce21', '2025-07-20 14:12:38', 0, '2025-07-20 19:12:38'),
(23, 5, 'villahennesy400@gmail.com', '$2y$10$gcCMT2/d3UKIfyLC9PiDUOaYuxmiZh/sRUFGFedGM/.Xq96udjBim', 'dd1e10d0b8ad1cff39f4a94e2f974f700740565badfe3a2b7f2ec4e0360b3120', '2025-07-20 14:13:20', 0, '2025-07-20 19:13:20'),
(24, 5, 'villahennesy400@gmail.com', '$2y$10$7GQFpdePEXWCJlYyedt1xuvzZvkWksUhM.lW2qZbqNIV6IVQxWEFq', '35a36a0f2c361ed3ba5046bfa40d4be01741e48d0cdeeed535b72a9ba5f143d8', '2025-07-20 14:23:45', 0, '2025-07-20 19:23:45'),
(25, 4, 'villehennesy400@gmail.com', '$2y$10$8/p3C6wRa6RLQsWrjVPAFuE0m/rhWFKKUqU2DeEIJ7vqgEAAsQ6OG', 'b658b84fd5b584cd510e5f2f9dc63fad5b67de5f9fa5b301625db1e5778a27fc', '2025-07-20 14:30:10', 0, '2025-07-20 19:30:10'),
(26, 4, 'villehennesy400@gmail.com', '$2y$10$mdc2CHG5nV8g3mTY14iCHeUrNJ89s2PUk6Iemowm509LJSNsekdqa', '8d7f8b15adc1841f096ca6f483a64079efb1fa05b99993e83bcc8cdafa5d65a9', '2025-07-20 14:30:14', 0, '2025-07-20 19:30:14');

-- --------------------------------------------------------

--
-- Table structure for table `patient_records`
--

CREATE TABLE `patient_records` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `age` int(11) NOT NULL,
  `birthdate` date NOT NULL,
  `sex` enum('Male','Female') NOT NULL,
  `address` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `email` varchar(100) NOT NULL,
  `reason` text DEFAULT NULL,
  `goodHealth` enum('Yes','No') DEFAULT NULL,
  `underTreatment` enum('Yes','No') DEFAULT NULL,
  `treatmentDetails` text DEFAULT NULL,
  `medication` enum('Yes','No') DEFAULT NULL,
  `medicationDetails` text DEFAULT NULL,
  `tobacco` enum('Yes','No') DEFAULT NULL,
  `allergy` enum('Yes','No') DEFAULT NULL,
  `allergyDetails` text DEFAULT NULL,
  `oralIssues` enum('Yes','No') DEFAULT NULL,
  `oralIssuesDetails` text DEFAULT NULL,
  `dentalComplications` enum('Yes','No') DEFAULT NULL,
  `dentalComplicationsDetails` text DEFAULT NULL,
  `gumBleeding` enum('Yes','No') DEFAULT NULL,
  `toothSensitivity` enum('Yes','No') DEFAULT NULL,
  `grindingClenching` enum('Yes','No') DEFAULT NULL,
  `dentalSurgery` enum('Yes','No') DEFAULT NULL,
  `dentalSurgeryDetails` text DEFAULT NULL,
  `jawProblems` enum('Yes','No') DEFAULT NULL,
  `jawProblemDetails` text DEFAULT NULL,
  `pregnant` enum('Yes','No') DEFAULT NULL,
  `birthControl` enum('Yes','No') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `patient_records`
--

INSERT INTO `patient_records` (`id`, `name`, `age`, `birthdate`, `sex`, `address`, `contact`, `email`, `reason`, `goodHealth`, `underTreatment`, `treatmentDetails`, `medication`, `medicationDetails`, `tobacco`, `allergy`, `allergyDetails`, `oralIssues`, `oralIssuesDetails`, `dentalComplications`, `dentalComplicationsDetails`, `gumBleeding`, `toothSensitivity`, `grindingClenching`, `dentalSurgery`, `dentalSurgeryDetails`, `jawProblems`, `jawProblemDetails`, `pregnant`, `birthControl`, `created_at`, `user_id`) VALUES
(1, 'Kristian Espinase', 23, '2001-12-25', 'Male', 'taytay, rizal, 1920', '97641019080', 'kristianespinase01@gmail.com', 'toothache', 'No', 'No', '', 'No', '', 'No', 'No', '', 'No', '', 'No', '', 'No', 'No', 'No', 'No', '', 'No', '', NULL, NULL, '2025-06-04 06:11:54', 2);

-- --------------------------------------------------------

--
-- Table structure for table `services`
--

CREATE TABLE `services` (
  `service_ID` int(11) NOT NULL,
  `service_name` varchar(100) NOT NULL,
  `service_duration` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `services`
--

INSERT INTO `services` (`service_ID`, `service_name`, `service_duration`) VALUES
(1, 'Dental Cleaning', 45),
(2, 'Regular Checkup', 30),
(3, 'Orthodontics', 90),
(4, 'Emergency Care', 60),
(5, 'Root Canal', 120),
(6, 'Cosmetic Dentistry', 75),
(7, 'Dental Implants', 180),
(8, 'Professional Teeth Whitening', 60),
(9, 'Pediatric Dentistry', 30),
(10, 'Dentures', 90),
(11, 'Gum Disease Treatment', 75),
(12, 'Wisdom Teeth Extraction', 90),
(13, 'Dental Crowns & Bridges', 75),
(14, 'TMJ Treatment', 60),
(15, 'Dental Sealants', 30),
(16, 'Fluoride Treatment', 15);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `fullname` varchar(200) NOT NULL,
  `username` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `phone` varchar(11) DEFAULT NULL,
  `password` varchar(200) NOT NULL,
  `sex` enum('MALE','FEMALE') NOT NULL,
  `role` varchar(20) NOT NULL DEFAULT 'user',
  `account_created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `account_updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `verification_token` varchar(255) DEFAULT NULL,
  `email_verification` tinyint(1) NOT NULL DEFAULT 0,
  `recovery_token` varchar(255) DEFAULT NULL,
  `token_expiry` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `fullname`, `username`, `email`, `phone`, `password`, `sex`, `role`, `account_created_at`, `account_updated_at`, `verification_token`, `email_verification`, `recovery_token`, `token_expiry`) VALUES
(1, 'Jairus Umipig', 'ADMIN', 'umipigdentalclinic@gmail.com', '09772221111', '$2y$10$opUCTwWX0q4wKOETnbT4ZOfd3MW1eYKyw6l6xhufbEnshjubGcuDy', 'MALE', 'admin', '2025-05-22 11:14:28', '2025-05-26 03:37:56', NULL, 1, NULL, NULL),
(2, 'Kristian Espinase', 'kian', 'kristianespinase01@gmail.com', '97641019080', '$2y$10$w6vA.nkmVD7v2aYilt5DJOA2opflSG8uom1ROQM0Y1E2GpcAbJv7C', 'MALE', 'user', '2025-06-04 06:08:33', '2025-06-04 06:09:33', NULL, 1, NULL, NULL),
(3, 'Kristian Espinase', 'kian', 'kristianespinase01@gmail.com', '97641019080', '$2y$10$EOIptr23IlFXjmA7irmNquYt058MCdZi.9YH0/xdGS7EV7DVd4Af.', 'MALE', 'user', '2025-06-04 06:08:39', '2025-06-04 06:09:12', NULL, 1, NULL, NULL),
(4, 'hennesy villa', 'Chichi', 'villehennesy400@gmail.com', '09159550429', '$2y$10$f5IKQAYj829Jz5C8E/Jlru3uunxJKshtW5f/VNQHQNzPyIrdmwe0q', 'MALE', 'admin', '2025-07-19 06:57:57', '2025-07-19 07:48:30', '1', 1, NULL, NULL),
(4, 'hennesy villa', 'Chichi', 'villehennesy400@gmail.com', '09159550429', '$2y$10$f5IKQAYj829Jz5C8E/Jlru3uunxJKshtW5f/VNQHQNzPyIrdmwe0q', 'MALE', 'admin', '2025-07-19 06:58:03', '2025-07-19 07:48:30', '1', 1, NULL, NULL),
(5, 'tommy villa', 'tommy', 'villahennesy400@gmail.com', NULL, '$2y$10$p9kw1zysxSizqgFxenWJp.hAKTQpBhYvgF5SkSPCrRliskbyplXuy', '', 'admin', '2025-07-19 07:04:56', '2025-07-21 03:06:04', NULL, 1, NULL, NULL),
(5, 'tommy villa', 'tommy', 'villahennesy400@gmail.com', NULL, '$2y$10$p9kw1zysxSizqgFxenWJp.hAKTQpBhYvgF5SkSPCrRliskbyplXuy', 'MALE', 'admin', '2025-07-19 07:06:04', '2025-07-21 03:06:04', NULL, 1, NULL, NULL),
(5, 'tommy villa', 'tommy', 'villahennesy400@gmail.com', NULL, '$2y$10$p9kw1zysxSizqgFxenWJp.hAKTQpBhYvgF5SkSPCrRliskbyplXuy', 'MALE', 'admin', '2025-07-19 07:06:06', '2025-07-21 03:06:04', NULL, 1, NULL, NULL),
(0, 'System Administrator', 'admin', 'admin@umipigdental.com', NULL, '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi', 'MALE', 'admin', '2025-07-20 08:22:41', '2025-07-20 08:22:41', NULL, 0, NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `password_change_requests`
--
ALTER TABLE `password_change_requests`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `token` (`token`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `expiry` (`expiry`),
  ADD KEY `used` (`used`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `password_change_requests`
--
ALTER TABLE `password_change_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
