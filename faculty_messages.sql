-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Oct 28, 2024 at 12:10 PM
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

--
-- Indexes for dumped tables
--

--
-- Indexes for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `faculty_fkid` (`faculty_uid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `faculty_messages`
--
ALTER TABLE `faculty_messages`
  ADD CONSTRAINT `faculty_messages_ibfk_1` FOREIGN KEY (`faculty_uid`) REFERENCES `faculty_users` (`faculty_uid`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
