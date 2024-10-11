-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 11, 2024 at 01:04 PM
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
(39, 'Computer Science', 'Signal Processing\r\n'),
(40, 'Decision Sciences', 'General Decision Sciences'),
(41, 'Decision Sciences', 'General Decision Sciences'),
(42, 'Decision Sciences', 'Information Systems and Management'),
(43, 'Decision Sciences', 'Operations Research'),
(44, 'Decision Sciences', 'Statistics and Probability'),
(45, 'Health Sciences', 'Health Informatics'),
(46, 'Health Sciences', 'Health Policies'),
(47, 'Health Sciences', 'Medicine'),
(48, 'Health Sciences', 'Nursing'),
(49, 'Health Sciences', 'Pharmacology'),
(50, 'Health Sciences', 'Public Health'),
(51, 'Health Sciences', 'Veterinary Sciences'),
(52, 'Architecture, Engineering and Technology', 'Architecture'),
(53, 'Architecture, Engineering and Technology', 'Civil and Structural Engineering'),
(54, 'Architecture, Engineering and Technology', 'Electrical Engineering'),
(55, 'Architecture, Engineering and Technology', 'Electronics and Communications Engineering'),
(56, 'Architecture, Engineering and Technology', 'General Engineering'),
(57, 'Architecture, Engineering and Technology', 'Industrial and Manufacturing Engineering'),
(58, 'Architecture, Engineering and Technology', 'Mechanical Engineering'),
(59, 'Architecture, Engineering and Technology', 'Industrial Technology'),
(60, 'Energy', 'Energy Engineering'),
(61, 'Energy', 'General Energy'),
(62, 'Energy', 'Renewable Engineering'),
(63, 'Environmental Science', 'Ecology'),
(64, 'Environmental Science', 'Environmental Engineering'),
(65, 'Environmental Science', 'General Environmental Science'),
(66, 'Environmental Science', 'Environmental Policies and Law'),
(67, 'Environmental Science', 'Environmental/Nature Conservation'),
(68, 'Environmental Science', 'Pollution'),
(69, 'Environmental Science', 'Waste Management'),
(70, 'Mathematics', 'Applied Mathematics'),
(71, 'Mathematics', 'Computational Mathematics'),
(72, 'Mathematics', 'Control and Optimization'),
(73, 'Mathematics', 'General Mathematics'),
(74, 'Mathematics', 'Modeling and Simulation'),
(75, 'Mathematics', 'Numerical Analysis'),
(76, 'Mathematics', 'Statistics and Probability'),
(77, 'Psychology', 'Applied Psychology'),
(78, 'Psychology', 'Clinical Psychology'),
(79, 'Psychology', 'Cognitive Psychology'),
(80, 'Psychology', 'Developmental and Educational Psychology'),
(81, 'Psychology', 'General Psychology'),
(82, 'Social Sciences', 'Anthropology'),
(83, 'Social Sciences', 'Archeology'),
(84, 'Social Sciences', 'Communication'),
(85, 'Social Sciences', 'Cultural Studies'),
(86, 'Social Sciences', 'Education'),
(87, 'Social Sciences', 'Gender Studies'),
(88, 'Social Sciences', 'General Social Sciences'),
(89, 'Social Sciences', 'Geography, Planning, and Development'),
(90, 'Social Sciences', 'Law'),
(91, 'Social Sciences', 'Library and Information Sciences'),
(92, 'Social Sciences', 'Linguistics and Language'),
(93, 'Social Sciences', 'Political Science'),
(94, 'Social Sciences', 'Public Administration'),
(95, 'Social Sciences', 'Sociology'),
(96, 'Social Sciences', 'Transportation'),
(97, 'Social Sciences', 'Urban Studies');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_academicbackground_doctorate`
--

CREATE TABLE `faculty_academicbackground_doctorate` (
  `id` int(100) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `title_of_degree_course` varchar(100) NOT NULL,
  `university_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_academicbackground_doctorate`
--

INSERT INTO `faculty_academicbackground_doctorate` (`id`, `faculty_uid`, `title_of_degree_course`, `university_name`) VALUES
(4, 'user_cfae458f', 'Doctor of Business Administration (DBA)', 'Bulacan State University');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_academicbackground_masters`
--

CREATE TABLE `faculty_academicbackground_masters` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `title_of_degree_course` varchar(100) NOT NULL,
  `university_name` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_academicbackground_masters`
--

INSERT INTO `faculty_academicbackground_masters` (`id`, `faculty_uid`, `title_of_degree_course`, `university_name`) VALUES
(1, 'user_cfae458f', 'Masters of Education (Ed.D.) in Education and Language', 'Bulacan State University');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_academicbackground_otherstudies`
--

CREATE TABLE `faculty_academicbackground_otherstudies` (
  `other_studies_id` int(255) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `title_of_degree_course` varchar(100) NOT NULL,
  `university_name` varchar(75) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_academicbackground_otherstudies`
--

INSERT INTO `faculty_academicbackground_otherstudies` (`other_studies_id`, `faculty_uid`, `title_of_degree_course`, `university_name`) VALUES
(4, 'user_6e5d2232', 'Masters of Education (Ed.D.) in Education and Lang', 'Bulacan State University'),
(8, 'user_6e5d2232', 'Masters of Education (Ed.D.) in Education and Lang', 'wew'),
(13, 'user_cfae458f', 'Masters of Education (Ed.D.) in Education and Language', 'Bulacan State University'),
(16, 'user_cfae458f', 'Masters of Education in Education and Language', 'Bulacan State University'),
(17, 'user_cfae458f', 'Masters of Education and Language', 'Bulacan State University');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_awardsrecognitions`
--

CREATE TABLE `faculty_awardsrecognitions` (
  `faculty_uid` varchar(50) NOT NULL,
  `award_title` varchar(150) NOT NULL,
  `award_type` varchar(20) NOT NULL,
  `organizerConferringBody` varchar(20) NOT NULL,
  `year_received` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_creativeworks`
--

CREATE TABLE `faculty_creativeworks` (
  `faculty_uid` varchar(50) NOT NULL,
  `creativeWork_title` varchar(255) NOT NULL,
  `creativeWork_type` varchar(50) NOT NULL,
  `year_completed` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_licensecertification`
--

CREATE TABLE `faculty_licensecertification` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `certificationLicense` varchar(100) NOT NULL,
  `type` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_licensecertification`
--

INSERT INTO `faculty_licensecertification` (`id`, `faculty_uid`, `certificationLicense`, `type`) VALUES
(1, 'user_cfae458f', 'Certified Teacher', 'License'),
(2, 'user_cfae458f', 'Licensed Professional Engineer', 'License');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_book`
--

CREATE TABLE `faculty_publications_book` (
  `faculty_uid` varchar(50) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `year_published` int(4) NOT NULL,
  `publisher_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_bookchapter`
--

CREATE TABLE `faculty_publications_bookchapter` (
  `facuilty_uid` varchar(25) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `chapter_title` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_intellectualproperty`
--

CREATE TABLE `faculty_publications_intellectualproperty` (
  `faculty_uid` varchar(50) NOT NULL,
  `research_output_title` varchar(150) NOT NULL,
  `intellectualProperty_type` varchar(50) NOT NULL,
  `issuance_year` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_journalarticles`
--

CREATE TABLE `faculty_publications_journalarticles` (
  `id` int(100) NOT NULL,
  `faculty_uid` varchar(55) NOT NULL,
  `research_title` varchar(255) NOT NULL,
  `journal_publication_link` varchar(255) NOT NULL,
  `year_published` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_publications_journalarticles`
--

INSERT INTO `faculty_publications_journalarticles` (`id`, `faculty_uid`, `research_title`, `journal_publication_link`, `year_published`) VALUES
(6, 'user_cfae458f', 'w', 'https://www.bloomberg.com/quote/EEEG:SW', 2024),
(7, 'user_cfae458f', 'test', 'https://www.tandfonline.com/doi/abs/10.1080/095530098142176', 2024),
(9, 'user_cfae458f', 'test2', 'https://www.bloomberg.com/quote/EEEG:SW', 2021),
(10, 'user_408d2859', 'qwe', 'https://www.bloomberg.com/quote/EEEG:SW', 1973),
(11, 'user_bbde4cfc', 'sasdasdas', '#', 2024);

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_researchgrants`
--

CREATE TABLE `faculty_publications_researchgrants` (
  `faculty_uid` varchar(50) NOT NULL,
  `partneragency_name` varchar(100) NOT NULL,
  `research_nature of linkages` varchar(50) NOT NULL,
  `research_scope` varchar(50) NOT NULL,
  `research_duration_start` int(4) NOT NULL,
  `research_duration_end` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `faculty_research_division`
--

CREATE TABLE `faculty_research_division` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `division` varchar(50) NOT NULL,
  `sub_category` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_research_division`
--

INSERT INTO `faculty_research_division` (`id`, `faculty_uid`, `division`, `sub_category`) VALUES
(1, 'user_6e5d2232', 'Division I', 'Heritage'),
(2, 'user_6e5d2232', 'Division III', 'Education'),
(3, 'user_b862efdf', 'Division I', 'Culture'),
(4, 'user_b862efdf', 'Division IV', 'Health Science'),
(5, 'user_d2731dca', 'Division I', 'Architecture'),
(6, 'user_d2731dca', 'Division II', 'Applied Science'),
(7, 'user_5667121b', 'Division I', 'Culture'),
(8, 'user_5667121b', 'Division I', 'Design'),
(12, 'user_cfae458f', 'Division VI', 'Digital Technology'),
(13, 'user_408d2859', 'Division I', 'Heritage'),
(14, 'user_408d2859', 'Division III', 'Humanities');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_research_specialization`
--

CREATE TABLE `faculty_research_specialization` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `division` varchar(100) NOT NULL,
  `sub_category` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_research_specialization`
--

INSERT INTO `faculty_research_specialization` (`id`, `faculty_uid`, `division`, `sub_category`) VALUES
(8, 'user_408d2859', 'Agricultural and Biological Sciences', 'Forestry'),
(9, 'user_408d2859', 'Biochemistry and Molecular Biology', 'Cell Biology'),
(10, 'user_408d2859', 'Energy', 'Energy Engineering'),
(13, 'user_cfae458f', 'Agricultural and Biological Sciences', 'Food Science'),
(14, 'user_cfae458f', 'Agricultural and Biological Sciences', 'Forestry'),
(15, 'user_cfae458f', 'Agricultural and Biological Sciences', 'General Agricultural and Biological Sciences'),
(16, 'user_cfae458f', 'Business, Management, and Accounting\r\n', 'Business Administration');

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
  `faculty_academic_rank` varchar(50) NOT NULL,
  `faculty_college` varchar(100) NOT NULL,
  `faculty_campus` varchar(100) NOT NULL,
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

INSERT INTO `faculty_users` (`faculty_id`, `faculty_uid`, `faculty_first_name`, `faculty_middle_name`, `faculty_last_name`, `faculty_academic_rank`, `faculty_college`, `faculty_campus`, `faculty_email`, `faculty_password`, `account_status`, `isAccount_verified`, `unique_token`, `account_created`, `last_login`) VALUES
(1, 'user_2bb61ccf', 'Qwe', '', 'Qwe', '', '', '', 'test@gmail.com', '$2y$10$3qRpqHkNse8bP1f7XqW3sOdB3En2EMoYoVYsXD5mtMaRMTN2Yfdqu', 'Active', 'No', '', '2024-08-07 09:31:18', '0000-00-00 00:00:00'),
(2, 'user_6e5d2232', 'Jeremy', '', 'Dela Cruz', '', '', '', 'jemay01272dc@gmail.com', '$2y$10$0tGNYVKOkbZC2TIlECynF.8uEKElthLZPDvp4YXPb6aDQmx89OpKm', 'Active', 'No', '', '2024-08-16 11:26:29', '0000-00-00 00:00:00'),
(3, 'user_b862efdf', 'User', '', 'Pass', '', '', '', 'jemay0127232dc@gmail.com', '$2y$10$b/K9BGpNzQGSdZdHlqc0ZuApLaeHzVr75O3PUs7McmhNvnJIMZtqi', 'Active', 'No', '', '2024-09-01 12:20:22', '0000-00-00 00:00:00'),
(4, 'user_d2731dca', 'Dev', '', 'Test', '', '', '', 'mro@bulsu.edu.ph', '$2y$10$75ElkYWiZxR1v.JrIXHOVepjrzQNayPWsiwLLNjiqOfNDt2Z6kHgO', 'Active', 'No', '', '2024-09-05 18:51:19', '0000-00-00 00:00:00'),
(5, 'user_5667121b', 'Devtwo', '', 'Two Dev', '', '', '', 'dev@gmail.com', '$2y$10$yMqAE7EBvZ7zNYwjg6pYkuuvS23t2XlZvvkhSABBihHLzPz3/wGPO', 'Active', 'No', '', '2024-09-09 14:27:50', '0000-00-00 00:00:00'),
(6, 'user_5e3275bb', 'Jeremy', '', 'Dc', '', '', '', 'jemay@gmail.com', '$2y$10$EHbSo4vdbJ7aBj0/ng.pu.hBkcG8A7pUKnw9mPSE61IHSZd0BUDh.', 'Active', 'No', '', '2024-09-13 16:20:51', '0000-00-00 00:00:00'),
(7, 'user_cfae458f', 'Jemay', '', 'Dela Cruz', 'Professor II', 'College of Information and Communication Technology', 'Main Campus', 'jemay012@gmail.com', '$2y$10$lH3lHYQTYshHMBGoZmIm.uraPkUrrlfFjIwvtIzuSGmqz.Tc1z25S', 'Active', 'No', '', '2024-09-24 16:48:58', '0000-00-00 00:00:00'),
(8, 'user_408d2859', 'Juan', '', 'Dela Cruz', 'Professor II', 'College of Information and Communication Technology', 'Main Campus', 'juantest@bulsu.edu.ph', '$2y$10$Zd9IGx5lDSerTYBJGMeJheJpayPef1vuFjBrgosX92r2sXdCj0lKW', 'Active', 'No', '', '2024-10-07 17:04:08', '0000-00-00 00:00:00'),
(9, 'user_bbde4cfc', 'Testt', '', 'Test', '', '', '', 'testt@gmail.com', '$2y$10$SSALg6hwCk4oJgrOR0MZ4e9YfKh1c65psRfPjt2p8K4TnBtf.2fN2', 'Active', 'No', '', '2024-10-08 14:05:49', '0000-00-00 00:00:00');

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
-- Indexes for table `faculty_academicbackground_doctorate`
--
ALTER TABLE `faculty_academicbackground_doctorate`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_academicbackground_masters`
--
ALTER TABLE `faculty_academicbackground_masters`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid` (`faculty_uid`);

--
-- Indexes for table `faculty_academicbackground_otherstudies`
--
ALTER TABLE `faculty_academicbackground_otherstudies`
  ADD PRIMARY KEY (`other_studies_id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_awardsrecognitions`
--
ALTER TABLE `faculty_awardsrecognitions`
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_creativeworks`
--
ALTER TABLE `faculty_creativeworks`
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_book`
--
ALTER TABLE `faculty_publications_book`
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_bookchapter`
--
ALTER TABLE `faculty_publications_bookchapter`
  ADD KEY `facuilty_uid_fk` (`facuilty_uid`);

--
-- Indexes for table `faculty_publications_intellectualproperty`
--
ALTER TABLE `faculty_publications_intellectualproperty`
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_researchgrants`
--
ALTER TABLE `faculty_publications_researchgrants`
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_research_division`
--
ALTER TABLE `faculty_research_division`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_research_specialization`
--
ALTER TABLE `faculty_research_specialization`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_users`
--
ALTER TABLE `faculty_users`
  ADD PRIMARY KEY (`faculty_id`),
  ADD KEY `faculty_uid` (`faculty_uid`);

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
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=98;

--
-- AUTO_INCREMENT for table `faculty_academicbackground_doctorate`
--
ALTER TABLE `faculty_academicbackground_doctorate`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faculty_academicbackground_masters`
--
ALTER TABLE `faculty_academicbackground_masters`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculty_academicbackground_otherstudies`
--
ALTER TABLE `faculty_academicbackground_otherstudies`
  MODIFY `other_studies_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `faculty_research_division`
--
ALTER TABLE `faculty_research_division`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `faculty_research_specialization`
--
ALTER TABLE `faculty_research_specialization`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `faculty_users`
--
ALTER TABLE `faculty_users`
  MODIFY `faculty_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faculty_academicbackground_doctorate`
--
ALTER TABLE `faculty_academicbackground_doctorate`
  ADD CONSTRAINT `faculty_academicbackground_doctorate_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_academicbackground_masters`
--
ALTER TABLE `faculty_academicbackground_masters`
  ADD CONSTRAINT `faculty_academicbackground_masters_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_creativeworks`
--
ALTER TABLE `faculty_creativeworks`
  ADD CONSTRAINT `faculty_creativeworks_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  ADD CONSTRAINT `faculty_licensecertification_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_book`
--
ALTER TABLE `faculty_publications_book`
  ADD CONSTRAINT `faculty_publications_book_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_bookchapter`
--
ALTER TABLE `faculty_publications_bookchapter`
  ADD CONSTRAINT `faculty_publications_bookchapter_ibfk_1` FOREIGN KEY (`facuilty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_intellectualproperty`
--
ALTER TABLE `faculty_publications_intellectualproperty`
  ADD CONSTRAINT `faculty_publications_intellectualproperty_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  ADD CONSTRAINT `faculty_publications_journalarticles_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_researchgrants`
--
ALTER TABLE `faculty_publications_researchgrants`
  ADD CONSTRAINT `faculty_publications_researchgrants_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_research_division`
--
ALTER TABLE `faculty_research_division`
  ADD CONSTRAINT `faculty_research_division_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_research_specialization`
--
ALTER TABLE `faculty_research_specialization`
  ADD CONSTRAINT `faculty_research_specialization_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
