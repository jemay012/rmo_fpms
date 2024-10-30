-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 30, 2024 at 11:42 AM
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
-- Table structure for table `admin_users`
--

CREATE TABLE `admin_users` (
  `admin_id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('super_admin','admin') DEFAULT 'admin',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_users`
--

INSERT INTO `admin_users` (`admin_id`, `username`, `password`, `email`, `role`, `created_at`, `last_login`) VALUES
(1, 'rmo2024', '$2y$10$Ngy6BlzYcuiy.MsTnNSu6OxuAwCdTkhmq0MOTezLtpTsT28pHw8h6', 'rmo@bulsu.edu.ph', 'admin', '2024-10-23 07:42:51', NULL);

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
(4, 'user_cfae458f', 'Doctor of Business Administration (DBA)', 'Bulacan State University'),
(5, 'user_cfae458f', 'Doctor of Philosophy', 'Bulacan State University'),
(8, 'user_153866c8', 'Doctor of Education (Ed.D.) in Education and Language', 'Bulacan State University'),
(9, 'user_153866c8', 'Doctor of Education (Ed.D.) in Education and Language2', 'Bulacan State University2');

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
(9, 'user_153866c8', 'Master of Education (Ed.D.) in Education and Language', 'Bulacan State University');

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
(13, 'user_cfae458f', 'Masters of Education (Ed.D.) in Education and Language', 'Bulacan State University'),
(16, 'user_cfae458f', 'Masters of Education in Education and Language', 'Bulacan State University'),
(17, 'user_cfae458f', 'Masters of Education and Language', 'Bulacan State University'),
(19, 'user_153866c8', 'Masters of Education (Ed.D.) in Education and Languages', 'Bulacan State University');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_awardsrecognitions`
--

CREATE TABLE `faculty_awardsrecognitions` (
  `id` int(10) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `award_title` varchar(150) NOT NULL,
  `award_type` varchar(20) NOT NULL,
  `organizerConferringBody` varchar(20) NOT NULL,
  `year_received` int(4) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_awardsrecognitions`
--

INSERT INTO `faculty_awardsrecognitions` (`id`, `faculty_uid`, `award_title`, `award_type`, `organizerConferringBody`, `year_received`, `date_added`) VALUES
(2, 'user_153866c8', 'Community Service Award', 'international', 'Global Outreach', 2001, '2024-10-20 03:47:08'),
(3, 'user_153866c8', 'Best Presentation', 'international', 'Research Conference', 2023, '2024-10-20 03:47:34');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_creativeworks`
--

CREATE TABLE `faculty_creativeworks` (
  `id` int(11) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `creativeWork_title` varchar(255) NOT NULL,
  `creativeWork_type` varchar(50) NOT NULL,
  `year_completed` int(4) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_creativeworks`
--

INSERT INTO `faculty_creativeworks` (`id`, `faculty_uid`, `creativeWork_title`, `creativeWork_type`, `year_completed`, `date_added`) VALUES
(5, 'user_153866c8', 'Performing Play', 'Performing Arts', 1999, '2024-10-19 18:07:49'),
(6, 'user_153866c8', 'Digital Output', 'Digital and Media Arts', 1999, '2024-10-20 03:40:58');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_intellectualproperty`
--

CREATE TABLE `faculty_intellectualproperty` (
  `id` int(10) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `research_output_title` varchar(150) NOT NULL,
  `intellectualProperty_type` varchar(50) NOT NULL,
  `issuance_year` int(4) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_intellectualproperty`
--

INSERT INTO `faculty_intellectualproperty` (`id`, `faculty_uid`, `research_output_title`, `intellectualProperty_type`, `issuance_year`, `date_added`) VALUES
(1, 'user_153866c8', 'Ferrari', 'Utility Model', 2024, '2024-10-19 05:01:17'),
(2, 'user_153866c8', 'Coca-Cola', 'Utility Model', 2024, '2024-10-19 05:01:30');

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
(2, 'user_cfae458f', 'Licensed Professional Engineer', 'License'),
(4, 'user_153866c8', 'Nurse', 'License');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_messages`
--

CREATE TABLE `faculty_messages` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `faculty_message` text NOT NULL,
  `message_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `message_status` varchar(50) NOT NULL,
  `faculty_subject` varchar(75) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_messages`
--

INSERT INTO `faculty_messages` (`id`, `faculty_uid`, `faculty_message`, `message_created`, `message_status`, `faculty_subject`) VALUES
(1, 'user_153866c8', 'rtyqwe', '2024-10-28 10:56:40', 'New', 'rt');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_messages2`
--

CREATE TABLE `faculty_messages2` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(75) NOT NULL,
  `faculty_message` text NOT NULL,
  `message_created` timestamp NOT NULL DEFAULT current_timestamp(),
  `message_status` varchar(10) NOT NULL,
  `faculty_subject` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_messages2`
--

INSERT INTO `faculty_messages2` (`id`, `faculty_uid`, `faculty_message`, `message_created`, `message_status`, `faculty_subject`) VALUES
(1, 'user_153866c8', 'qweqw', '2024-10-30 10:22:08', 'New', 'qweqweq'),
(2, 'user_153866c8', 'qweqw', '2024-10-30 10:22:20', 'New', 'qweqweq'),
(3, 'user_153866c8', 'tert', '2024-10-30 10:22:51', 'New', 'rter'),
(4, 'user_153866c8', 'test2', '2024-10-30 10:23:32', 'New', 'test2');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_professionalactivities_advisoryroles`
--

CREATE TABLE `faculty_professionalactivities_advisoryroles` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `nameofpartner` varchar(50) NOT NULL,
  `date_added` int(11) NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_professionalactivities_advisoryroles`
--

INSERT INTO `faculty_professionalactivities_advisoryroles` (`id`, `faculty_uid`, `nameofpartner`, `date_added`) VALUES
(5, 'user_153866c8', 'IT Consulting', 0);

-- --------------------------------------------------------

--
-- Table structure for table `faculty_professionalactivities_publicationroles`
--

CREATE TABLE `faculty_professionalactivities_publicationroles` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `journalPublications_title` varchar(100) NOT NULL,
  `journalPublications_type` varchar(50) NOT NULL,
  `journalPublications_role` varchar(255) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_professionalactivities_publicationroles`
--

INSERT INTO `faculty_professionalactivities_publicationroles` (`id`, `faculty_uid`, `journalPublications_title`, `journalPublications_type`, `journalPublications_role`, `date_added`) VALUES
(5, 'user_153866c8', 'yyy', 'Local/Regional', 'Editor-in-Chief, Editorial Board Member, Associate Editor, Reviewer', '2024-10-19 18:23:22');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_book`
--

CREATE TABLE `faculty_publications_book` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `year_published` int(4) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `date_added` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_publications_book`
--

INSERT INTO `faculty_publications_book` (`id`, `faculty_uid`, `book_title`, `year_published`, `publisher_name`, `date_added`) VALUES
(1, 'user_153866c8', 'Book of life', 2020, 'Publication 123', '2024-10-19 12:27:01');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_bookchapter`
--

CREATE TABLE `faculty_publications_bookchapter` (
  `id` int(50) NOT NULL,
  `faculty_uid` varchar(25) NOT NULL,
  `book_title` varchar(150) NOT NULL,
  `publisher_name` varchar(150) NOT NULL,
  `chapter_title` varchar(150) NOT NULL,
  `date_added` timestamp(6) NOT NULL DEFAULT current_timestamp(6),
  `year_published` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_publications_bookchapter`
--

INSERT INTO `faculty_publications_bookchapter` (`id`, `faculty_uid`, `book_title`, `publisher_name`, `chapter_title`, `date_added`, `year_published`) VALUES
(5, 'user_153866c8', 'Health Sample Book', 'Publisher ABC', 'Breathing Blue', '2024-10-20 03:22:18.384440', 2009);

-- --------------------------------------------------------

--
-- Table structure for table `faculty_publications_journalarticles`
--

CREATE TABLE `faculty_publications_journalarticles` (
  `id` int(100) NOT NULL,
  `faculty_uid` varchar(55) NOT NULL,
  `research_title` varchar(255) NOT NULL,
  `journal_publication_link` varchar(255) NOT NULL,
  `year_published` int(4) NOT NULL,
  `date_added` timestamp(6) NOT NULL DEFAULT current_timestamp(6)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_publications_journalarticles`
--

INSERT INTO `faculty_publications_journalarticles` (`id`, `faculty_uid`, `research_title`, `journal_publication_link`, `year_published`, `date_added`) VALUES
(10, 'user_408d2859', 'qwe', 'https://www.bloomberg.com/quote/EEEG:SW', 1973, '2024-10-12 07:40:53.086851'),
(12, 'user_cfae458f', 'Sample of Journal Publication', 'https://www.slideshare.net/slideshow/final-research-sample/6581613', 2021, '2024-10-12 07:40:53.086851'),
(14, 'user_153866c8', 'Health Research Publication', 'https://docs.google.com/document/d/1Yg8TgVyb4GqGhgbgkcu0jRT3Zr7aabXFuGgGQJypZfw/edit?pli=1', 2013, '2024-10-12 07:40:53.086851');

-- --------------------------------------------------------

--
-- Table structure for table `faculty_researchgrants`
--

CREATE TABLE `faculty_researchgrants` (
  `id` int(10) NOT NULL,
  `faculty_uid` varchar(50) NOT NULL,
  `partneragency_name` varchar(100) NOT NULL,
  `research_natureoflinkages` varchar(50) NOT NULL,
  `research_scope` varchar(50) NOT NULL,
  `research_duration_start` int(4) NOT NULL,
  `research_duration_end` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `faculty_researchgrants`
--

INSERT INTO `faculty_researchgrants` (`id`, `faculty_uid`, `partneragency_name`, `research_natureoflinkages`, `research_scope`, `research_duration_start`, `research_duration_end`) VALUES
(4, 'user_153866c8', 'test', 'National', 'Commissioned project', 2011, 2012);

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
(12, 'user_cfae458f', 'Division VI', 'Digital Technology'),
(13, 'user_408d2859', 'Division I', 'Heritage'),
(14, 'user_408d2859', 'Division III', 'Humanities'),
(16, 'user_153866c8', 'Division III', 'Social Science'),
(17, 'user_153866c8', 'Division IV', 'Health Science and Wellness');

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
(16, 'user_cfae458f', 'Business, Management, and Accounting\r\n', 'Business Administration'),
(20, 'user_153866c8', 'Health Sciences', 'Health Informatics'),
(21, 'user_153866c8', 'Health Sciences', 'Health Policies'),
(22, 'user_153866c8', 'Health Sciences', 'Medicine'),
(23, 'user_153866c8', 'Health Sciences', 'Nursing');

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
(7, 'user_cfae458f', 'Jemay', '', 'Dela Cruz', 'Professor II', 'College of Information and Communication Technology', 'Main Campus', 'jemay012@gmail.com', '$2y$10$lH3lHYQTYshHMBGoZmIm.uraPkUrrlfFjIwvtIzuSGmqz.Tc1z25S', 'Approved', 'No', '', '2024-09-24 16:48:58', '0000-00-00 00:00:00'),
(8, 'user_408d2859', 'Juan', '', 'Dela Cruz', 'Professor II', 'College of Information and Communication Technology', 'Main Campus', 'juantest@bulsu.edu.ph', '$2y$10$Zd9IGx5lDSerTYBJGMeJheJpayPef1vuFjBrgosX92r2sXdCj0lKW', 'Approved', 'No', '', '2024-10-07 17:04:08', '0000-00-00 00:00:00'),
(10, 'user_153866c8', 'Test', '', 'Test', 'Professor I', 'College of Education', 'Sarmiento', 'test@gmail.com', '$2y$10$P1C6OYI9oPHqHJqNXRfbb.jjGStnTTD/kkaTLd9LRjx1nnhXFZdPm', 'Denied', 'No', '', '2024-10-12 12:55:47', '0000-00-00 00:00:00'),
(11, 'user_7bdab447', 'Dummy', '', 'Dummy', '', '', '', 'dummy@gmail.com', '$2y$10$xYHNnLbmR7.9B5sf92YdkuLJgPMtwu29Ecws9pfvEafKDQBpW9ti2', 'Denied', 'No', '', '2024-10-23 15:37:33', '0000-00-00 00:00:00'),
(12, 'user_bb50f893', 'Wew', '', 'Wew', '', '', '', 'te2st@gmail.com', '$2y$10$Ngy6BlzYcuiy.MsTnNSu6OxuAwCdTkhmq0MOTezLtpTsT28pHw8h6', 'Denied', 'No', '', '2024-10-23 15:54:29', '0000-00-00 00:00:00'),
(13, 'user_504855be', 'Ew', '', 'Ew', '', '', '', 'jemay01272dc@gmail.com', '$2y$10$xpYCcczPZRIFPSyjagPPD.6.yYWgUExT7qwzfMtTG5CGxo9FPG3ce', 'Denied', 'No', 'fbcb2030c20a3b5209e21763feb3d0f1', '2024-10-24 15:19:32', '0000-00-00 00:00:00');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_users`
--
ALTER TABLE `admin_users`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `username` (`username`);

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
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_creativeworks`
--
ALTER TABLE `faculty_creativeworks`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_intellectualproperty`
--
ALTER TABLE `faculty_intellectualproperty`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_messages2`
--
ALTER TABLE `faculty_messages2`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_fkid` (`faculty_uid`);

--
-- Indexes for table `faculty_professionalactivities_advisoryroles`
--
ALTER TABLE `faculty_professionalactivities_advisoryroles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_professionalactivities_publicationroles`
--
ALTER TABLE `faculty_professionalactivities_publicationroles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_book`
--
ALTER TABLE `faculty_publications_book`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_bookchapter`
--
ALTER TABLE `faculty_publications_bookchapter`
  ADD PRIMARY KEY (`id`),
  ADD KEY `facuilty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  ADD PRIMARY KEY (`id`),
  ADD KEY `faculty_uid_fk` (`faculty_uid`);

--
-- Indexes for table `faculty_researchgrants`
--
ALTER TABLE `faculty_researchgrants`
  ADD PRIMARY KEY (`id`),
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
-- AUTO_INCREMENT for table `admin_users`
--
ALTER TABLE `admin_users`
  MODIFY `admin_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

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
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `faculty_academicbackground_masters`
--
ALTER TABLE `faculty_academicbackground_masters`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `faculty_academicbackground_otherstudies`
--
ALTER TABLE `faculty_academicbackground_otherstudies`
  MODIFY `other_studies_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `faculty_awardsrecognitions`
--
ALTER TABLE `faculty_awardsrecognitions`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `faculty_creativeworks`
--
ALTER TABLE `faculty_creativeworks`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `faculty_intellectualproperty`
--
ALTER TABLE `faculty_intellectualproperty`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `faculty_messages2`
--
ALTER TABLE `faculty_messages2`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faculty_professionalactivities_advisoryroles`
--
ALTER TABLE `faculty_professionalactivities_advisoryroles`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty_professionalactivities_publicationroles`
--
ALTER TABLE `faculty_professionalactivities_publicationroles`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty_publications_book`
--
ALTER TABLE `faculty_publications_book`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `faculty_publications_bookchapter`
--
ALTER TABLE `faculty_publications_bookchapter`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `faculty_researchgrants`
--
ALTER TABLE `faculty_researchgrants`
  MODIFY `id` int(10) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `faculty_research_division`
--
ALTER TABLE `faculty_research_division`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `faculty_research_specialization`
--
ALTER TABLE `faculty_research_specialization`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `faculty_users`
--
ALTER TABLE `faculty_users`
  MODIFY `faculty_id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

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
-- Constraints for table `faculty_awardsrecognitions`
--
ALTER TABLE `faculty_awardsrecognitions`
  ADD CONSTRAINT `faculty_awardsrecognitions_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_creativeworks`
--
ALTER TABLE `faculty_creativeworks`
  ADD CONSTRAINT `faculty_creativeworks_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_intellectualproperty`
--
ALTER TABLE `faculty_intellectualproperty`
  ADD CONSTRAINT `faculty_intellectualproperty_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_licensecertification`
--
ALTER TABLE `faculty_licensecertification`
  ADD CONSTRAINT `faculty_licensecertification_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  ADD CONSTRAINT `faculty_messages_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_messages2`
--
ALTER TABLE `faculty_messages2`
  ADD CONSTRAINT `faculty_messages2_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_professionalactivities_advisoryroles`
--
ALTER TABLE `faculty_professionalactivities_advisoryroles`
  ADD CONSTRAINT `faculty_professionalactivities_advisoryroles_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_professionalactivities_publicationroles`
--
ALTER TABLE `faculty_professionalactivities_publicationroles`
  ADD CONSTRAINT `faculty_professionalactivities_publicationroles_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_book`
--
ALTER TABLE `faculty_publications_book`
  ADD CONSTRAINT `faculty_publications_book_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_bookchapter`
--
ALTER TABLE `faculty_publications_bookchapter`
  ADD CONSTRAINT `faculty_publications_bookchapter_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_publications_journalarticles`
--
ALTER TABLE `faculty_publications_journalarticles`
  ADD CONSTRAINT `faculty_publications_journalarticles_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_researchgrants`
--
ALTER TABLE `faculty_researchgrants`
  ADD CONSTRAINT `faculty_researchgrants_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);

--
-- Constraints for table `faculty_research_division`
--
ALTER TABLE `faculty_research_division`
  ADD CONSTRAINT `faculty_research_division_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`) ON DELETE CASCADE;

--
-- Constraints for table `faculty_research_specialization`
--
ALTER TABLE `faculty_research_specialization`
  ADD CONSTRAINT `faculty_research_specialization_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
