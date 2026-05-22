-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 19, 2024 at 11:53 PM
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
-- Database: `crudoperation`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL,
  `conpassword` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `fname`, `lname`, `email`, `password`, `conpassword`) VALUES
(2, 'Afrin', 'Sultana', 'afrin@gmail.com', '09876', '09876'),
(4, 'Afrin', 'Sultana', 'sultana@gmail.com', '098890', '098890'),
(5, 'Salma Fariha', 'Shayle', 'fariha@gmail.com', 'shayle12345', 'shayle12345'),
(6, 'shayle', 'Fariha', 'far@gmail.com', '09876', '09876');

-- --------------------------------------------------------

--
-- Table structure for table `booking_rec`
--

CREATE TABLE `booking_rec` (
  `id` int(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(100) NOT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `room` int(11) NOT NULL,
  `type` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `booking_rec`
--

INSERT INTO `booking_rec` (`id`, `name`, `email`, `check_in`, `check_out`, `adults`, `children`, `room`, `type`) VALUES
(10, 'Salma Fariha', 'farihashayle@gmail.com', '2024-12-16', '2024-12-22', 1, 0, 1, 'Single Room'),
(20, 'Afrin Sultana', 'afrin@gmail.com', '2024-12-23', '2024-12-27', 1, 0, 1, 'Single Room'),
(24, 'Salma Fariha', 'salma@gmail.com', '2024-12-24', '2024-12-29', 1, 0, 1, 'Exclusive Room'),
(26, 'Israt Tasnim', 'tasnim@gmail.com', '2024-12-27', '2024-12-30', 4, 0, 1, 'Double Room'),
(27, 'Aysha Islam', 'aysha@gmail.com', '2024-12-29', '2024-12-31', 3, 0, 2, 'Double Room'),
(28, 'Adiba Fairoze', 'adiba@gmai.com', '2024-12-12', '2024-12-15', 3, 2, 2, 'Double Room');

-- --------------------------------------------------------

--
-- Table structure for table `reg`
--

CREATE TABLE `reg` (
  `id` int(11) NOT NULL,
  `fname` varchar(100) NOT NULL,
  `lname` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `conpassword` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `reg`
--

INSERT INTO `reg` (`id`, `fname`, `lname`, `email`, `password`, `conpassword`) VALUES
(5, 'Afrin', 'Sultana', 'sultana@gmail.com', 'sultana123', 'sultana123'),
(10, 'salma ', ' Fariha', 'farihashayle@gmail.com', 'shayle123', 'shayle123'),
(11, 'Afrin', 'Sultana', 'afrin@gmail.com', '98798767', '98798767');

-- --------------------------------------------------------

--
-- Table structure for table `room_price`
--

CREATE TABLE `room_price` (
  `id` int(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `room` varchar(255) NOT NULL,
  `adults` int(11) NOT NULL,
  `children` int(11) NOT NULL,
  `price` varchar(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `room_price`
--

INSERT INTO `room_price` (`id`, `type`, `room`, `adults`, `children`, `price`) VALUES
(1, 'Exclusive Room', '1', 1, 0, '300$'),
(2, 'Double Room', '1', 1, 0, '250$'),
(3, 'king', '2', 4, 2, '600$'),
(7, 'Exclusive Room', '1', 1, 0, '5000$');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `booking_rec`
--
ALTER TABLE `booking_rec`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `reg`
--
ALTER TABLE `reg`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `room_price`
--
ALTER TABLE `room_price`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `booking_rec`
--
ALTER TABLE `booking_rec`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=29;

--
-- AUTO_INCREMENT for table `reg`
--
ALTER TABLE `reg`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `room_price`
--
ALTER TABLE `room_price`
  MODIFY `id` int(255) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
