-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 16, 2024 at 10:23 AM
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
-- Database: `fpms`
--

-- --------------------------------------------------------

--
-- Table structure for table `category_research_division`
--

CREATE TABLE `category_research_division` (
  `id` int(11) NOT NULL,
  `division` varchar(50) NOT NULL,
  `subcategories` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_research_division`
--

INSERT INTO `category_research_division` (`id`, `division`, `subcategories`) VALUES
(1, 'Division I', 'Culture'),
(2, 'Division I', 'Heritage'),
(3, 'Division I', 'Architecture'),
(4, 'Division I', 'Arts'),
(5, 'Division I', 'Design'),
(6, 'Division I', 'Tourism'),
(7, 'Division II', 'Pure and Applied Science'),
(8, 'Division II', 'Environment and Agriculture'),
(9, 'Division III', 'Education'),
(10, 'Division III', 'Language'),
(11, 'Division III', 'Social Science'),
(12, 'Division III', 'Humanities'),
(13, 'Division IV', 'Health Science and Wellness'),
(14, 'Division V', 'Business and Public Governance'),
(15, 'Division VI', 'Artificial Intelligence'),
(16, 'Division VI', 'Digital Technology'),
(17, 'Division VI', 'Innovation'),
(18, 'Division VIII', 'Enginering and Industrial Technology');

-- --------------------------------------------------------

--
-- Table structure for table `category_research_specialization`
--

CREATE TABLE `category_research_specialization` (
  `id` int(50) NOT NULL,
  `category` varchar(50) NOT NULL,
  `subcategories` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `category_research_specialization`
--

INSERT INTO `category_research_specialization` (`id`, `category`, `subcategories`) VALUES
(1, 'Arts and Humanities', 'Archeology'),
(2, 'Arts and Humanities', 'Arts and Humanities'),
(3, 'Arts and Humanities', 'History'),
(4, 'Arts and Humanities', 'Literature'),
(5, 'Arts and Humanities', 'Language and Linguistics'),
(6, 'Arts and Humanities', 'Music'),
(7, 'Arts and Humanities', 'Philosophy'),
(8, 'Arts and Humanities', 'Religious Studies'),
(9, 'Arts and Humanities', 'Visual and Performing Arts'),
(10, 'Agricultural and Biological Sciences', 'General Agricultural and Biological Sciences'),
(11, 'Agricultural and Biological Sciences', 'Animal Science and Zoology'),
(12, 'Agricultural and Biological Sciences', 'Botany'),
(13, 'Agricultural and Biological Sciences', 'Ecology'),
(14, 'Agricultural and Biological Sciences', 'Food Science'),
(15, 'Agricultural and Biological Sciences', 'Forestry'),
(16, 'Agricultural and Biological Sciences', 'Horticulture'),
(17, 'Biochemistry and Molecular Biology', 'Biochemistry'),
(18, 'Biochemistry and Molecular Biology', 'Biotechnology'),
(19, 'Biochemistry and Molecular Biology', 'Cell Biology'),
(20, 'Biochemistry and Molecular Biology', 'Development Biology'),
(21, 'Biochemistry and Molecular Biology', 'Molecular Biology'),
(22, 'Business, Management, and Accounting\r\n', 'Accounting'),
(23, 'Business, Management, and Accounting\r\n', 'Business Administration'),
(24, 'Business, Management, and Accounting\r\n', 'Industry Relations'),
(25, 'Business, Management, and Accounting\r\n', 'International Business'),
(26, 'Business, Management, and Accounting\r\n', 'Management Information Systems'),
(27, 'Business, Management, and Accounting\r\n', 'Marketing'),
(28, 'Business, Management, and Accounting\r\n', 'Human Resources'),
(29, 'Business, Management, and Accounting\r\n', 'Strategic Management'),
(30, 'Business, Management, and Accounting\r\n', 'Tourism and Hospitality Management'),
(31, 'Computer Science', 'Artificial Intelligence'),
(32, 'Computer Science', 'Software'),
(33, 'Computer Science', 'Computational Theory and Mathematics'),
(34, 'Computer Science', 'Computer Graphics and Computer-Aided Design'),
(35, 'Computer Science', 'Computer Networks and Communications\r\n'),
(36, 'Computer Science', 'Computer Science Applications'),
(37, 'Computer Science', 'Hardware and Architecture'),
(38, 'Computer Science', 'Information Systems'),
(39, 'Computer Science', 'Signal Processing\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_users`
--

CREATE TABLE `faculty_users` (
  `faculty_id` int(255) NOT NULL,
  `faculty_uid` varchar(255) NOT NULL,
  `faculty_first_name` varchar(255) NOT NULL,
  `faculty_middle_name` varchar(255) NOT NULL,
  `faculty_last_name` varchar(255) NOT NULL,
  `faculty_email` varchar(255) NOT NULL,
  `faculty_password` varchar(255) NOT NULL,
  `account_status` varchar(255) NOT NULL,
  `isAccount_verified` varchar(255) NOT NULL,
  `unique_token` varchar(255) NOT NULL,
  `account_created` datetime NOT NULL DEFAULT current_timestamp(),
  `last_login` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_users`
--

INSERT INTO `faculty_users` (`faculty_id`, `faculty_uid`, `faculty_first_name`, `faculty_middle_name`, `faculty_last_name`, `faculty_email`, `faculty_password`, `account_status`, `isAccount_verified`, `unique_token`, `account_created`, `last_login`) VALUES
(1, 'user_2bb61ccf', 'Qwe', '', 'Qwe', 'test@gmail.com', '$2y$10$3qRpqHkNse8bP1f7XqW3sOdB3En2EMoYoVYsXD5mtMaRMTN2Yfdqu', 'Active', 'No', '', '2024-08-07 09:31:18', '0000-00-00 00:00:00'),
(2, 'user_6e5d2232', 'Jeremy', '', 'Dela Cruz', 'jemay01272dc@gmail.com', '$2y$10$0tGNYVKOkbZC2TIlECynF.8uEKElthLZPDvp4YXPb6aDQmx89OpKm', 'Active', 'No', '', '2024-08-16 11:26:29', '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `category_research_division`
--
ALTER TABLE `category_research_division`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_research_specialization`
--
ALTER TABLE `category_research_specialization`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `faculty_users`
--
ALTER TABLE `faculty_users`
  ADD PRIMARY KEY (`faculty_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `category_research_division`
--
ALTER TABLE `category_research_division`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `category_research_specialization`
--
ALTER TABLE `category_research_specialization`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=40;

--
-- AUTO_INCREMENT for table `faculty_users`
--
ALTER TABLE `faculty_users`
  MODIFY `faculty_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
