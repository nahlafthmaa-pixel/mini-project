-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: Nov 11, 2025 at 10:47 AM
-- Server version: 10.4.21-MariaDB
-- PHP Version: 8.0.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `note_sharing`
--

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `note_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5),
  `comment` text NOT NULL,
  `created_at` datetime DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`id`, `user_id`, `note_id`, `rating`, `comment`, `created_at`) VALUES
(21, 6, 6, 4, 'nice notes', '2025-10-30 14:51:57'),
(22, 6, 6, 4, 'nice notes', '2025-10-30 14:56:47'),
(23, 8, 6, 3, 'good', '2025-10-30 15:39:33'),
(24, 8, 6, 3, 'good', '2025-10-30 15:42:20'),
(25, 9, 10, 3, 'aaa', '2025-11-10 14:08:31'),
(26, 9, 11, 5, 'gooooooooood', '2025-11-10 14:20:28'),
(27, 9, 12, 4, 'aa', '2025-11-11 10:47:35');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `name`) VALUES
(1, 'BCA'),
(2, 'BBA'),
(3, 'BCOM'),
(4, 'Microbiology'),
(5, 'BCA'),
(6, 'BBA'),
(7, 'BCA'),
(8, 'BCOM');

-- --------------------------------------------------------

--
-- Table structure for table `notes`
--

CREATE TABLE `notes` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `university_id` int(11) NOT NULL,
  `course_id` int(11) DEFAULT NULL,
  `semester` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp(),
  `type` enum('note','question_paper') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `notes`
--

INSERT INTO `notes` (`id`, `user_id`, `title`, `description`, `file_path`, `university_id`, `course_id`, `semester`, `subject`, `upload_date`, `type`) VALUES
(6, 3, 'Computer Fundamentals', 'computer fundamentals', 'uploads/notes/note_6902fcd993d039.65812817.pdf', 1, 1, 1, '0', '2025-10-30 05:51:21', 'note'),
(7, 3, 'Computer Fundamentals', 'Computer Fundamentals', 'uploads/notes/note_6902fdb5367178.06683977.pdf', 1, 1, 5, '0', '2025-10-30 05:55:01', 'note'),
(8, 8, 'maths', 'maths notes', 'uploads/notes/note_690339956acc13.58408116.pdf', 2, 2, 1, '0', '2025-10-30 10:10:29', 'note'),
(9, 8, 'asfsagvr', 'wrhj5ntjbhg4', 'uploads/notes/note_690442ee015c82.71678172.pdf', 1, 1, 1, '0', '2025-10-31 05:02:38', 'note'),
(10, 8, 'Computer Fundamentals', 'Computer Fundamentals Notes', 'uploads/notes/note_69044547efb353.66107769.pdf', 1, 1, 1, '0', '2025-10-31 05:12:39', 'note'),
(11, 4, 'Computer Fundamentals', 'naaaaaaa', 'uploads/notes/note_6911a6c5a1a5c7.64123377.pdf', 1, 1, 1, 'Computer Fundamentals', '2025-11-10 08:48:05', 'note'),
(12, 4, 'Computer Fundamentals', 'alf', 'uploads/notes/note_6912c23eb34719.06610261.pdf', 1, 1, 1, 'Computer Fundamentals', '2025-11-11 04:57:34', 'note');

-- --------------------------------------------------------

--
-- Table structure for table `question_papers`
--

CREATE TABLE `question_papers` (
  `id` int(11) NOT NULL,
  `university_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `semester` int(11) NOT NULL,
  `year` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int(11) DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `question_papers`
--

INSERT INTO `question_papers` (`id`, `university_id`, `course_id`, `semester`, `year`, `description`, `file_path`, `uploaded_by`, `upload_date`) VALUES
(2, 1, 1, 1, 2021, 'BCA Semester 1 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem1_2021.pdf', 1, '2025-09-13 00:59:50'),
(3, 1, 1, 1, 2022, 'BCA Semester 1 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem1_2022.pdf', 1, '2025-09-13 00:59:50'),
(4, 1, 1, 1, 2023, 'BCA Semester 1 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem1_2023.pdf', 1, '2025-09-13 00:59:50'),
(5, 1, 1, 2, 2021, 'BCA Semester 2 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem2_2021.pdf', 1, '2025-09-13 01:07:08'),
(6, 1, 1, 2, 2022, 'BCA Semester 2 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem2_2022.pdf', 1, '2025-09-13 01:07:08'),
(7, 1, 1, 2, 2023, 'BCA Semester 2 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem2_2023.pdf', 1, '2025-09-13 01:07:08'),
(8, 1, 1, 3, 2021, 'BCA Semester 3 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem3_2021.pdf', 1, '2025-09-13 01:35:52'),
(9, 1, 1, 3, 2022, 'BCA Semester 3 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem3_2022.pdf', 1, '2025-09-13 01:35:52'),
(10, 1, 1, 3, 2023, 'BCA Semester 3 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem3_2023.pdf', 1, '2025-09-13 01:35:52'),
(11, 1, 1, 4, 2021, 'BCA Semester 4 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem4_2021.pdf', 1, '2025-09-13 01:38:23'),
(12, 1, 1, 4, 2022, 'BCA Semester 4 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem4_2022.pdf', 1, '2025-09-13 01:38:23'),
(13, 1, 1, 4, 2023, 'BCA Semester 4 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem4_2023.pdf', 1, '2025-09-13 01:38:23'),
(14, 1, 1, 5, 2021, 'BCA Semester 5 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem5_2021.pdf', 1, '2025-09-13 01:44:48'),
(15, 1, 1, 5, 2022, 'BCA Semester 5 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem5_2022.pdf', 1, '2025-09-13 01:44:48'),
(16, 1, 1, 5, 2023, 'BCA Semester 5 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem5_2023.pdf', 1, '2025-09-13 01:44:48'),
(17, 1, 1, 6, 2021, 'BCA Semester 6 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bca_sem6_2021.pdf', 1, '2025-09-13 01:46:02'),
(18, 1, 1, 6, 2022, 'BCA Semester 6 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bca_sem6_2022.pdf', 1, '2025-09-13 01:46:02'),
(19, 1, 1, 6, 2023, 'BCA Semester 6 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bca_sem6_2023.pdf', 1, '2025-09-13 01:46:02'),
(20, 1, 2, 1, 2021, 'BBA Semester 1 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem1_2021.pdf', 1, '2025-09-13 06:41:33'),
(21, 1, 2, 1, 2022, 'BBA Semester 1 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem1_2022.pdf', 1, '2025-09-13 06:41:33'),
(22, 1, 2, 1, 2023, 'BBA Semester 1 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bba_sem1_2023.pdf', 1, '2025-09-13 06:41:33'),
(23, 1, 2, 2, 2021, 'BBA Semester 2 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem2_2021.pdf', 1, '2025-09-13 06:42:54'),
(24, 1, 2, 2, 2022, 'BBA Semester 2 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem2_2022.pdf', 1, '2025-09-13 06:42:54'),
(29, 1, 2, 3, 2021, 'BBA Semester 3 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem3_2021.pdf', 1, '2025-09-13 06:50:16'),
(30, 1, 2, 3, 2022, 'BBA Semester 3 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem3_2022.pdf', 1, '2025-09-13 06:50:16'),
(31, 1, 2, 3, 2023, 'BBA Semester 3 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bba_sem3_2023.pdf', 1, '2025-09-13 06:50:16'),
(32, 1, 2, 4, 2021, 'BBA Semester 4 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem4_2021.pdf', 1, '2025-09-13 06:51:01'),
(33, 1, 2, 4, 2022, 'BBA Semester 4 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem4_2022.pdf', 1, '2025-09-13 06:51:01'),
(34, 1, 2, 4, 2023, 'BBA Semester 4 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bba_sem4_2023.pdf', 1, '2025-09-13 06:51:01'),
(35, 1, 2, 5, 2021, 'BBA Semester 5 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem5_2021.pdf', 1, '2025-09-13 06:51:31'),
(36, 1, 2, 5, 2022, 'BBA Semester 5 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem5_2022.pdf', 1, '2025-09-13 06:51:31'),
(37, 1, 2, 5, 2023, 'BBA Semester 5 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bba_sem5_2023.pdf', 1, '2025-09-13 06:51:31'),
(38, 1, 2, 6, 2021, 'BBA Semester 6 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bba_sem6_2021.pdf', 1, '2025-09-13 06:53:13'),
(39, 1, 2, 6, 2022, 'BBA Semester 6 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bba_sem6_2022.pdf', 1, '2025-09-13 06:53:13'),
(40, 1, 2, 6, 2023, 'BBA Semester 6 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bba_sem6_2023.pdf', 1, '2025-09-13 06:53:13'),
(41, 1, 3, 1, 2021, 'BCOM Semester 1 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem1_2021.pdf', 1, '2025-09-13 07:00:55'),
(42, 1, 3, 1, 2022, 'BCOM Semester 1 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem1_2022.pdf', 1, '2025-09-13 07:00:55'),
(43, 1, 3, 1, 2023, 'BCOM Semester 1 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem1_2023.pdf', 1, '2025-09-13 07:00:55'),
(44, 1, 3, 2, 2021, 'BCOM Semester 2 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem2_2021.pdf', 1, '2025-09-13 07:02:16'),
(45, 1, 3, 2, 2022, 'BCOM Semester 2 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem2_2022.pdf', 1, '2025-09-13 07:02:16'),
(46, 1, 3, 2, 2023, 'BCOM Semester 2 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem2_2023.pdf', 1, '2025-09-13 07:02:16'),
(47, 1, 3, 3, 2021, 'BCOM Semester 3 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem3_2021.pdf', 1, '2025-09-13 07:02:54'),
(48, 1, 3, 3, 2022, 'BCOM Semester 3 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem3_2022.pdf', 1, '2025-09-13 07:02:54'),
(49, 1, 3, 3, 2023, 'BCOM Semester 3 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem3_2023.pdf', 1, '2025-09-13 07:02:54'),
(50, 1, 3, 4, 2021, 'BCOM Semester 4 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem4_2021.pdf', 1, '2025-09-13 07:04:14'),
(51, 1, 3, 4, 2022, 'BCOM Semester 4 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem4_2022.pdf', 1, '2025-09-13 07:04:14'),
(52, 1, 3, 4, 2023, 'BCOM Semester 4 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem4_2023.pdf', 1, '2025-09-13 07:04:14'),
(53, 1, 3, 5, 2021, 'BCOM Semester 5 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem5_2021.pdf', 1, '2025-09-13 07:04:46'),
(54, 1, 3, 5, 2022, 'BCOM Semester 5 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem5_2022.pdf', 1, '2025-09-13 07:04:46'),
(55, 1, 3, 5, 2023, 'BCOM Semester 5 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem5_2023.pdf', 1, '2025-09-13 07:04:46'),
(56, 1, 3, 6, 2021, 'BCOM Semester 6 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_bcom_sem6_2021.pdf', 1, '2025-09-13 07:05:14'),
(57, 1, 3, 6, 2022, 'BCOM Semester 6 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_bcom_sem6_2022.pdf', 1, '2025-09-13 07:05:14'),
(58, 1, 3, 6, 2023, 'BCOM Semester 6 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_bcom_sem6_2023.pdf', 1, '2025-09-13 07:05:14'),
(59, 1, 4, 1, 2021, 'Microbiology Semester 1 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem1_2021.pdf', 1, '2025-09-13 07:09:09'),
(60, 1, 4, 1, 2022, 'Microbiology Semester 1 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem1_2022.pdf', 1, '2025-09-13 07:09:09'),
(61, 1, 4, 1, 2023, 'Microbiology Semester 1 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem1_2023.pdf', 1, '2025-09-13 07:09:09'),
(62, 1, 4, 2, 2021, 'Microbiology Semester 2 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem2_2021.pdf', 1, '2025-09-13 07:09:45'),
(63, 1, 4, 2, 2022, 'Microbiology Semester 2 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem2_2022.pdf', 1, '2025-09-13 07:09:45'),
(64, 1, 4, 2, 2023, 'Microbiology Semester 2 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem2_2023.pdf', 1, '2025-09-13 07:09:45'),
(65, 1, 4, 3, 2021, 'Microbiology Semester 3 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem3_2021.pdf', 1, '2025-09-13 07:10:14'),
(66, 1, 4, 3, 2022, 'Microbiology Semester 3 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem3_2022.pdf', 1, '2025-09-13 07:10:14'),
(67, 1, 4, 3, 2023, 'Microbiology Semester 3 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem3_2023.pdf', 1, '2025-09-13 07:10:14'),
(68, 1, 4, 4, 2021, 'Microbiology Semester 4 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem4_2021.pdf', 1, '2025-09-13 07:11:00'),
(69, 1, 4, 4, 2022, 'Microbiology Semester 4 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem4_2022.pdf', 1, '2025-09-13 07:11:00'),
(70, 1, 4, 4, 2023, 'Microbiology Semester 4 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem4_2023.pdf', 1, '2025-09-13 07:11:00'),
(71, 1, 4, 5, 2021, 'Microbiology Semester 5 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem5_2021.pdf', 1, '2025-09-13 07:11:34'),
(72, 1, 4, 5, 2022, 'Microbiology Semester 5 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem5_2022.pdf', 1, '2025-09-13 07:11:34'),
(73, 1, 4, 5, 2023, 'Microbiology Semester 5 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem5_2023.pdf', 1, '2025-09-13 07:11:34'),
(74, 1, 4, 6, 2021, 'Microbiology Semester 6 Question Paper 2021 - MG University', 'uploads/question_papers/mgu_micro_sem6_2021.pdf', 1, '2025-09-13 07:12:10'),
(75, 1, 4, 6, 2022, 'Microbiology Semester 6 Question Paper 2022 - MG University', 'uploads/question_papers/mgu_micro_sem6_2022.pdf', 1, '2025-09-13 07:12:10'),
(76, 1, 4, 6, 2023, 'Microbiology Semester 6 Question Paper 2023 - MG University', 'uploads/question_papers/mgu_micro_sem6_2023.pdf', 1, '2025-09-13 07:12:10'),
(80, 1, 1, 1, 2020, 'dytfug', 'uploads/question_papers/qnp_69046ceb1cbc72.75382747.pdf', 4, '2025-10-31 08:01:47'),
(81, 1, 1, 1, 2011, 'naaaaaaa', 'uploads/question_papers/qnp_6911a7069f0cd6.88232582.pdf', 4, '2025-11-10 08:49:10'),
(82, 1, 1, 1, 2027, 'alf', 'uploads/question_papers/qnp_6912c2bd285d31.46252292.pdf', 4, '2025-11-11 04:59:41'),
(83, 1, 1, 1, 1111, 'aaaa', 'uploads/question_papers/qnp_6912f9d8260639.49280643.pdf', 4, '2025-11-11 08:54:48');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `note_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` between 1 and 5)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `syllabus`
--

CREATE TABLE `syllabus` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `university_id` int(11) NOT NULL,
  `course_id` int(11) NOT NULL,
  `file_path` varchar(255) NOT NULL,
  `uploaded_by` int(11) NOT NULL,
  `description` text DEFAULT NULL,
  `upload_date` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `syllabus`
--

INSERT INTO `syllabus` (`id`, `title`, `university_id`, `course_id`, `file_path`, `uploaded_by`, `description`, `upload_date`) VALUES
(28, 'aaaaa', 1, 1, 'uploads/syllabus/syllabus_6911a62776ebe3.56047608.pdf', 4, 'aaaaa', '2025-11-10 08:45:27'),
(29, 'alfi', 1, 1, 'uploads/syllabus/syllabus_6912c1c19b3754.55946558.pdf', 4, 'alfii', '2025-11-11 04:55:29');

-- --------------------------------------------------------

--
-- Table structure for table `teacher_replies`
--

CREATE TABLE `teacher_replies` (
  `comment_id` int(11) NOT NULL,
  `teacher_id` int(11) NOT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `teacher_replies`
--

INSERT INTO `teacher_replies` (`comment_id`, `teacher_id`, `message`, `created_at`) VALUES
(26, 4, 'hi', '2025-11-11 04:39:18');

-- --------------------------------------------------------

--
-- Table structure for table `universities`
--

CREATE TABLE `universities` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `universities`
--

INSERT INTO `universities` (`id`, `name`) VALUES
(1, 'MG University'),
(2, 'Calicut University'),
(3, 'Kannur University'),
(4, 'University of Kerala');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('admin','teacher','student') NOT NULL DEFAULT 'student',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `is_active` tinyint(1) DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `role`, `created_at`, `is_active`) VALUES
(1, 'anu', 'anu@gmail.com', '$2y$10$IuaZFMmGsQaGvBWdbBHsrepxhzNFM1HbwmcwaJQliQRBQ1n07/CGi', 'student', '2025-09-15 08:14:58', 1),
(2, 'lamiya', 'lamiya@gmail.com', '$2y$10$hA1eKAD7RcGYagSHXcRYnOj7dzuLqSsNHiFjmfMwi2rOPKQwdAKA2', 'teacher', '2025-09-15 08:15:44', 0),
(3, 'nahala', 'nahala@gmail.com', '$2y$10$AqFDg9Edaz6wzaJT61vx0epgozsZbhlcYt8FI0CyejytLbZEWG1z2', 'admin', '2025-09-15 09:22:15', 1),
(4, 'khader', 'khader@gmail.com', '$2y$10$N6G1X8lFVnc0a2wUJzLuSeZbJlfV7LiHMi2dqQp3YzM2nyHbMVTpe', 'teacher', '2025-09-22 08:19:58', 1),
(6, 'achu', 'achu@gmail.com', '$2y$10$3lB3KSr6EOQ7liGDGjU2COLdmgHrfuM4bnYAmbRA5iHMkpO0RS8AO', 'student', '2025-10-30 06:26:48', 1),
(8, 'abc', 'abc@gmail.com', '$2y$10$3DuOprbMCyqrvEggp59taOnvZ5JJGHBQt3Z5vTGxgOraOm366wyTi', 'teacher', '2025-10-30 10:06:00', 1),
(9, 'razal', 'razal@gmail.com', '$2y$10$WYtnaYQz5cM3X0dUgsh0JuUsifMG2URIlVuOjXl7VPx22uC.7x/pe', 'student', '2025-10-31 05:33:25', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `note_id` (`note_id`);

--
-- Indexes for table `notes`
--
ALTER TABLE `notes`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question_papers`
--
ALTER TABLE `question_papers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `syllabus`
--
ALTER TABLE `syllabus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `teacher_replies`
--
ALTER TABLE `teacher_replies`
  ADD UNIQUE KEY `comment_id` (`comment_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `notes`
--
ALTER TABLE `notes`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `question_papers`
--
ALTER TABLE `question_papers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=84;

--
-- AUTO_INCREMENT for table `syllabus`
--
ALTER TABLE `syllabus`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=30;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `comments_ibfk_2` FOREIGN KEY (`note_id`) REFERENCES `notes` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
