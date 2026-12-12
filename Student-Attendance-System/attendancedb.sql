-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 12, 2026 at 08:29 AM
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
-- Database: `attendancedb`
--

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `attendance_id` int(10) UNSIGNED NOT NULL,
  `student_id` int(10) UNSIGNED NOT NULL,
  `date` date NOT NULL,
  `status` enum('Present','Absent','Late') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `students`
--

CREATE TABLE `students` (
  `student_id` int(10) UNSIGNED NOT NULL,
  `first_name` varchar(50) NOT NULL,
  `last_name` varchar(50) NOT NULL,
  `course` varchar(50) NOT NULL,
  `year_level` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `students`
--

INSERT INTO `students` (`student_id`, `first_name`, `last_name`, `course`, `year_level`) VALUES
(1, 'Angelica Celine', 'Cunanan', 'BSIT', 2),
(2, 'Ansel Bryan', 'Lacson', 'BSIT', 2),
(3, 'Austine', 'Dawat', 'BSIT', 2),
(4, 'Charmaine', 'Gonzales', 'BSIT', 2),
(5, 'Cyriel James', 'Pauya', 'BSIT', 2),
(6, 'Drei', 'Garciano', 'BSIT', 2),
(7, 'Jairus', 'Dabon', 'BSIT', 2),
(8, 'John Carlo', 'Delos Reyes', 'BSIT', 2),
(9, 'Karl Matthew', 'Movido', 'BSIT', 2),
(10, 'Kurt', 'Limas', 'BSIT', 2),
(11, 'Liberty Amor Ople', 'Lagurin', 'BSIT', 2),
(12, 'Mark Yuan', 'Diaz', 'BSIT', 2),
(13, 'Matt Jedrick', 'Ilao', 'BSIT', 2),
(14, 'Nino Cyrone', 'Hermosa', 'BSIT', 2),
(15, 'Sofia ', 'Dela Rosa', 'BSIT', 2),
(16, 'Trixie', 'Nadura', 'BSIT', 2),
(17, 'Aaron ', 'Illawan', 'BSIT', 2),
(18, 'David ', 'Hernandez', 'BSIT', 2),
(19, 'Athena Irish', 'Oaing', 'BSIT', 2),
(20, 'Charles', 'Nas', 'BSIT', 2),
(21, 'Christian Jiero', 'Bautista', 'BSIT', 2),
(22, 'Clarisse', 'Omanio', 'BSIT', 2),
(23, 'Danreck', 'Manuel', 'BSIT', 2),
(24, 'Dhan Kevin', 'Hiyao', 'BSIT', 2),
(25, 'Edrian ', 'Natingga', 'BSIT', 2),
(26, 'Isaiah Joseph', 'Olano', 'BSIT', 2),
(27, 'Jason', 'Escogio', 'BSIT', 2),
(28, 'Jilianne', 'Floranza', 'BSIT', 2),
(29, 'Jodie', 'Mabasa', 'BSIT', 2),
(30, 'Joecert', 'Lopez', 'BSIT', 2),
(31, 'Jovelyn', 'Cruzet', 'BSIT', 2),
(32, 'Keith Andrei', 'Echenique', 'BSIT', 2),
(33, 'Kyle', 'Mandane', 'BSIT', 2),
(34, 'Prince Kben', 'Arciaga', 'BSIT', 2),
(35, 'Tyron', 'Limas', 'BSIT', 2);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(20) NOT NULL,
  `password` varchar(255) NOT NULL,
  `position` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `name`, `password`, `position`) VALUES
(1, 'David', 'admin123', 'Admin'),
(2, 'Angela', 'teacher123', 'Instructor I');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`attendance_id`),
  ADD UNIQUE KEY `unique_student_date` (`student_id`,`date`);

--
-- Indexes for table `students`
--
ALTER TABLE `students`
  ADD PRIMARY KEY (`student_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `attendance_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;

--
-- AUTO_INCREMENT for table `students`
--
ALTER TABLE `students`
  MODIFY `student_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `attendance`
--
ALTER TABLE `attendance`
  ADD CONSTRAINT `attendance_ibfk_1` FOREIGN KEY (`student_id`) REFERENCES `students` (`student_id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
