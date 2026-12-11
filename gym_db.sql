-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 11, 2026 at 02:52 AM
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
-- Database: `gym_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `bookings`
--

CREATE TABLE `bookings` (
  `id` int(11) NOT NULL,
  `Name` varchar(20) NOT NULL,
  `Email` varchar(40) DEFAULT NULL,
  `packages` varchar(50) NOT NULL,
  `booking_date` date NOT NULL,
  `booking_time` time NOT NULL,
  `status` enum('Pending','Confirmed','Cancelled') DEFAULT 'Pending'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `bookings`
--

INSERT INTO `bookings` (`id`, `Name`, `Email`, `packages`, `booking_date`, `booking_time`, `status`) VALUES
(2, 'sumitra Bajagain', 'sumitra122@gmail.com', 'cardio only', '2026-11-23', '14:00:00', 'Cancelled'),
(3, 'alisamagar', 'alisamagar62@gmail.com', 'Full Gym Access', '2026-11-21', '17:00:00', 'Confirmed');

-- --------------------------------------------------------

--
-- Table structure for table `doctorapp`
--

CREATE TABLE `doctorapp` (
  `FullName` varchar(40) NOT NULL,
  `Email` varchar(40) NOT NULL,
  `contact` varchar(40) NOT NULL,
  `docapp` varchar(60) NOT NULL,
  `Member_ID` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `doctorapp`
--

INSERT INTO `doctorapp` (`FullName`, `Email`, `contact`, `docapp`, `Member_ID`) VALUES
('sumitra tamang', 'sumitratamang62@gmail.com', '9821352076', 'Alisa limbu', '109'),
('Alisa gurung', 'alisamagar62@gmail.com', '97821352076', '101', '119'),
('Alisa Tamang', 'alisamagar13@gmail.com', '1234568', 'Alisa limbu', '136'),
('sumitra Bajagain', 'sumitra123@gmail.com', '9746503103', 'Alisa limbu', '137');

-- --------------------------------------------------------

--
-- Table structure for table `leave_requests`
--

CREATE TABLE `leave_requests` (
  `id` int(11) NOT NULL,
  `staff_id` int(11) DEFAULT NULL,
  `trainer_id` varchar(50) DEFAULT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `reason` text NOT NULL,
  `status` varchar(20) DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `leave_requests`
--

INSERT INTO `leave_requests` (`id`, `staff_id`, `trainer_id`, `start_date`, `end_date`, `reason`, `status`, `created_at`) VALUES
(2, NULL, '135', '2026-11-25', '2026-11-26', 'i\'m going to travel.', 'Approved', '2026-11-22 11:15:29'),
(3, 5, NULL, '2026-11-23', '2026-11-25', 'i\'m feeling not well', 'Rejected', '2026-11-22 11:17:15');

-- --------------------------------------------------------

--
-- Table structure for table `logintb`
--

CREATE TABLE `logintb` (
  `id` int(11) NOT NULL,
  `fullname` varchar(100) NOT NULL,
  `username` varchar(40) NOT NULL,
  `password` varchar(40) NOT NULL,
  `email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `logintb`
--

INSERT INTO `logintb` (`id`, `fullname`, `username`, `password`, `email`) VALUES
(1, '', 'admin', 'pass', ''),
(2, '', 'trainer1', 'pass123', ''),
(3, '', 'staff1', 'staff123', ''),
(4, '', 'user1', 'user123', ''),
(5, 'Alisa magar', '', 'nexz@123', 'alisamagar62@gmail.com'),
(6, 'sumitra bajagain', '', 'pass', 'sumitratamang62@gmail.com'),
(7, 'sanam dangol', '', '2020', 'sanam@23gmail.com'),
(8, 'sumitra bajagain', '', '1234', 'sumitra@123gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `package`
--

CREATE TABLE `package` (
  `Package_name` varchar(40) NOT NULL,
  `Amount` varchar(100) NOT NULL,
  `duration` varchar(50) DEFAULT '1 Month',
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `package`
--

INSERT INTO `package` (`Package_name`, `Amount`, `duration`, `description`) VALUES
('cardio only', 'Rs.2000\r\n', '1 Month', NULL),
('Basic Gym Access', 'Rs.2500-3500\r\n', '1 Month', NULL),
('Quarterly pass', 'Rs.8500-9000\r\n\r\n', '1 Month', NULL),
('Basic Gym', 'Rs 2,500-3,500', '1', 'weights, cardio and basic floor trainer guidance'),
('Full Gym Access', 'Rs 4,500-5,500', '3 month', 'this is where you can do all gym eqipment'),
('Cardio Only', 'Rs 4,500-5,500', '3 month', 'only for cardio');

-- --------------------------------------------------------

--
-- Table structure for table `payment`
--

CREATE TABLE `payment` (
  `Payment_id` int(10) NOT NULL,
  `Amount` int(20) NOT NULL,
  `customer_id` varchar(20) NOT NULL,
  `payment_type` varchar(20) NOT NULL,
  `customer_name` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `payment`
--

INSERT INTO `payment` (`Payment_id`, `Amount`, `customer_id`, `payment_type`, `customer_name`) VALUES
(101, 1500, '205', 'Cash', 'alisa'),
(102, 1500, '105', 'cash', 'john'),
(306, 1500, '205', 'cheque', 'sumitra');

-- --------------------------------------------------------

--
-- Table structure for table `register`
--

CREATE TABLE `register` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `contact` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `register`
--

INSERT INTO `register` (`id`, `fname`, `lname`, `email`, `password`, `contact`) VALUES
(1, 'John', 'Doe', 'user@gmail.com', '1234', '9800000000');

-- --------------------------------------------------------

--
-- Table structure for table `staff`
--

CREATE TABLE `staff` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `contact` varchar(20) NOT NULL,
  `role` varchar(50) DEFAULT 'Staff',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `staff`
--

INSERT INTO `staff` (`id`, `fname`, `lname`, `email`, `contact`, `role`, `created_at`) VALUES
(5, 'Alisa', 'gurung', 'alisamagar12@gmail.com', '9047888904', 'Manager', '2026-08-19 02:47:33');

-- --------------------------------------------------------

--
-- Table structure for table `trainer`
--

CREATE TABLE `trainer` (
  `Trainer_id` int(20) NOT NULL,
  `fname` varchar(40) NOT NULL,
  `lname` varchar(40) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `Email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `trainer`
--

INSERT INTO `trainer` (`Trainer_id`, `fname`, `lname`, `phone`, `Email`) VALUES
(101, 'Rakesh', 'Gurung', '9047888904', 'rakesh23@gmail.com'),
(103, 'Alisa', 'Magar', '9047888904', 'alisamagar62@gmail.com'),
(105, 'Rajesh', 'Tamang', '9047888904', 'rajesh23@gmail.com'),
(107, 'Alisa', 'Tamang', '9047888904', 'alisa62@gmail.com'),
(110, 'Alisa', 'limbu', '9047888904', 'alisamagar123@gmail.com'),
(115, 'Alisa', 'limbu', '9047888904', 'alisamagar123@gmail.com');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `bookings`
--
ALTER TABLE `bookings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `doctorapp`
--
ALTER TABLE `doctorapp`
  ADD PRIMARY KEY (`Member_ID`);

--
-- Indexes for table `leave_requests`
--
ALTER TABLE `leave_requests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `logintb`
--
ALTER TABLE `logintb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment`
--
ALTER TABLE `payment`
  ADD PRIMARY KEY (`Payment_id`);

--
-- Indexes for table `register`
--
ALTER TABLE `register`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `staff`
--
ALTER TABLE `staff`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `trainer`
--
ALTER TABLE `trainer`
  ADD PRIMARY KEY (`Trainer_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `bookings`
--
ALTER TABLE `bookings`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `leave_requests`
--
ALTER TABLE `leave_requests`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `logintb`
--
ALTER TABLE `logintb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `register`
--
ALTER TABLE `register`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `staff`
--
ALTER TABLE `staff`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
