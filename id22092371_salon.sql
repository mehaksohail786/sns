-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 22, 2024 at 05:39 PM
-- Server version: 10.4.24-MariaDB
-- PHP Version: 8.1.6

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `salon_management`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `phone` int(50) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `name`, `phone`, `email`, `password`) VALUES
(1, 'Taha', 978675468, 'taha@gmail.com', '23'),
(2, 'khan sb', 2147483647, 'zuhaibahmed2442@gmail.com', 'caf1a3dfb505ffed0d024130f58c5cfa'),
(3, 'circket', 316120887, 'asnsari@122563.com', 'caf1a3dfb505ffed0d024130f58c5cfa'),
(4, 'zohaib', 2147483647, 'sb@gmail.con', '81dc9bdb52d04dc20036dbd8313ed055');

-- --------------------------------------------------------

--
-- Table structure for table `appointment`
--

CREATE TABLE `appointment` (
  `id` int(200) NOT NULL,
  `name` varchar(200) NOT NULL,
  `haircuts` varchar(200) NOT NULL,
  `shave` varchar(200) NOT NULL,
  `facial` varchar(200) NOT NULL,
  `package` varchar(200) NOT NULL,
  `staff` varchar(200) NOT NULL,
  `date` date NOT NULL,
  `time` time(6) NOT NULL,
  `aptnumber` int(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `Id` int(50) NOT NULL,
  `name` varchar(50) NOT NULL,
  `email` int(50) NOT NULL,
  `phone` int(50) NOT NULL,
  `message` varchar(5000) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`Id`, `name`, `email`, `phone`, `message`) VALUES
(1, 'Zohaib', 0, 2147483647, 'Xbox '),
(2, 'Taha', 0, 978675468, '5y6'),
(3, 'khan sb', 0, 2147483647, 'sg');

-- --------------------------------------------------------

--
-- Table structure for table `signup`
--

CREATE TABLE `signup` (
  `Id` int(50) NOT NULL,
  `user_name` varchar(50) NOT NULL,
  `phone_number` int(20) NOT NULL,
  `address` varchar(100) NOT NULL,
  `email` varchar(50) NOT NULL,
  `password` varchar(20) CHARACTER SET latin1 NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `signup`
--

INSERT INTO `signup` (`Id`, `user_name`, `phone_number`, `address`, `email`, `password`) VALUES
(1, 'zohaib', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '123456'),
(2, 'zohaib', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '1234'),
(3, 'zohaib', 2147483647, '89', 'taha@gmail.com', '321'),
(4, 'zohaib', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '1234'),
(5, 'Muddassir', 2147483647, '89', 'taha@gmail.com', '123'),
(7, 'zayan', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '321'),
(9, 'noman', 2147483647, 'l_94', 'taha@gmail.com', '321'),
(10, '34', 2147483647, 'wte', 'taha@gmail.com', 'jg'),
(11, 'zayan', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '432'),
(12, 'zayan', 2147483647, 'l_94', 'zuhaibahmed2442@gmail.com', '4234'),
(13, 'zayan', 2147483647, 'l_94', 'taha@gmail.com', 'qws'),
(14, 'zohaib', 2147483647, 'l_94', 'taha@gmail.com', 'caf1a3dfb505ffed0d02'),
(15, 'areebiqbal', 2147483647, 'karachi', 'areebij@gmial.com', '25f9e794323b453885f5'),
(16, 'shaheer', 2147483647, 'karachi', 'karachi@gmail.com', '25f9e794323b453885f5'),
(17, 'zz', 2147483647, 'l_94', 'zohaib@gmail.com', 'caf1a3dfb505ffed0d02'),
(18, 'zohaib', 2147483647, '89', 'zohaib@gmail.com', '827ccb0eea8a706c4c34'),
(19, 'zohaib', 2147483647, 'l_94', 'miragujariya@gmail.com', '098'),
(20, 'areebiqbal', 2147483647, 'l_94', 'miragujariya@gmail.com', '123456789');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `appointment`
--
ALTER TABLE `appointment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`Id`);

--
-- Indexes for table `signup`
--
ALTER TABLE `signup`
  ADD PRIMARY KEY (`Id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `appointment`
--
ALTER TABLE `appointment`
  MODIFY `id` int(200) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `signup`
--
ALTER TABLE `signup`
  MODIFY `Id` int(50) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
