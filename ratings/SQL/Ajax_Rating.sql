-- phpMyAdmin SQL Dump
-- version 4.9.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jan 24, 2020 at 02:08 AM
-- Server version: 10.4.8-MariaDB
-- PHP Version: 7.3.11

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET AUTOCOMMIT = 0;
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `test`
--

-- --------------------------------------------------------

--
-- Table structure for table `css_example`
--

CREATE TABLE `css_example` (
  `id` int(11) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `css_example`
--

INSERT INTO `css_example` (`id`, `rating`) VALUES
(1, 5),
(2, 5),
(3, 5),
(4, 5),
(5, 5),
(6, 5),
(7, 5),
(8, 5),
(9, 5),
(10, 5),
(11, 5),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 5),
(23, 5),
(24, 5),
(25, 5),
(26, 5),
(27, 5),
(28, 5),
(29, 5),
(30, 5),
(31, 5),
(32, 5),
(33, 4),
(34, 3),
(35, 2),
(36, 1),
(37, 5),
(38, 5),
(39, 5),
(40, 5),
(41, 5),
(42, 4),
(43, 5),
(44, 5),
(45, 5),
(46, 5),
(47, 5),
(48, 5),
(49, 5),
(50, 5),
(51, 5),
(52, 5);

-- --------------------------------------------------------

--
-- Table structure for table `current_rating`
--

CREATE TABLE `current_rating` (
  `id` int(11) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `current_rating`
--

INSERT INTO `current_rating` (`id`, `rating`) VALUES
(1, 10),
(2, 2),
(3, 10),
(4, 6),
(5, 10),
(6, 10),
(7, 10),
(8, 10),
(9, 4),
(10, 10),
(11, 10),
(12, 1),
(13, 10),
(14, 10),
(15, 5),
(16, 10),
(17, 10),
(18, 10),
(19, 10),
(20, 7),
(21, 10),
(22, 10),
(23, 10),
(24, 10),
(25, 10),
(26, 10),
(27, 10),
(28, 10),
(29, 10),
(30, 6),
(31, 5),
(32, 3),
(33, 10),
(34, 10),
(35, 10),
(36, 10),
(37, 10),
(38, 10),
(39, 10),
(40, 10),
(41, 10),
(42, 10),
(43, 10),
(44, 10),
(45, 10);

-- --------------------------------------------------------

--
-- Table structure for table `default_rating`
--

CREATE TABLE `default_rating` (
  `id` int(11) NOT NULL,
  `rating` int(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `default_rating`
--

INSERT INTO `default_rating` (`id`, `rating`) VALUES
(1, 5),
(2, 2),
(3, 5),
(4, 5),
(5, 5),
(6, 5),
(7, 5),
(8, 5),
(9, 5),
(10, 5),
(11, 5),
(12, 5),
(13, 5),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 5),
(23, 5),
(24, 5),
(25, 5),
(26, 5),
(27, 5),
(28, 5),
(29, 5),
(30, 5),
(31, 5),
(32, 5),
(33, 5),
(34, 5),
(35, 5),
(36, 5),
(37, 5),
(38, 5),
(39, 5),
(40, 5),
(41, 5),
(42, 5),
(43, 5),
(44, 5),
(45, 5),
(46, 5),
(47, 5),
(48, 5),
(49, 5),
(50, 5),
(51, 5),
(52, 5),
(53, 5),
(54, 5),
(55, 5),
(56, 5),
(57, 5),
(58, 5),
(59, 5),
(60, 5),
(61, 5),
(62, 5),
(63, 5),
(64, 5),
(65, 5),
(66, 5),
(67, 3),
(68, 5),
(69, 5),
(70, 5),
(71, 5),
(72, 5),
(73, 5),
(74, 4),
(75, 2),
(76, 5),
(77, 1),
(78, 3),
(79, 4),
(80, 5),
(81, 5),
(82, 5),
(83, 5),
(84, 5),
(85, 4),
(86, 2),
(87, 5),
(88, 4),
(89, 2),
(90, 5),
(91, 3),
(92, 5),
(93, 5),
(94, 4),
(95, 3),
(96, 5),
(97, 5),
(98, 5),
(99, 5),
(100, 5),
(101, 5),
(102, 5),
(103, 5),
(104, 5),
(105, 5),
(106, 5),
(107, 5);

-- --------------------------------------------------------

--
-- Table structure for table `example_horizontal`
--

CREATE TABLE `example_horizontal` (
  `id` int(11) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `example_horizontal`
--

INSERT INTO `example_horizontal` (`id`, `rating`) VALUES
(1, 9),
(2, 10),
(3, 3),
(4, 7),
(5, 10),
(6, 7),
(7, 2),
(8, 5),
(9, 7),
(10, 3),
(11, 8),
(12, 3),
(13, 6),
(14, 8),
(15, 10),
(16, 3),
(17, 9),
(18, 4),
(19, 7),
(20, 4),
(21, 8),
(22, 3),
(23, 5),
(24, 7),
(25, 1),
(26, 8),
(27, 10),
(28, 10),
(29, 9),
(30, 10),
(31, 8),
(32, 10),
(33, 9),
(34, 10),
(35, 7),
(36, 10),
(37, 5),
(38, 10),
(39, 10),
(40, 10),
(41, 9),
(42, 10),
(43, 10),
(44, 10),
(45, 10),
(46, 10),
(47, 10),
(48, 10);

-- --------------------------------------------------------

--
-- Table structure for table `example_reversed`
--

CREATE TABLE `example_reversed` (
  `id` int(11) NOT NULL,
  `rating` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `example_reversed`
--

INSERT INTO `example_reversed` (`id`, `rating`) VALUES
(1, 'Strongly Agree'),
(2, 'Strongly Disagree'),
(3, 'Neither Agree or Disagree'),
(4, 'Agree'),
(5, 'Strongly Agree'),
(6, 'Strongly Disagree'),
(7, 'Neither Agree or Disagree'),
(8, 'Strongly Agree'),
(9, 'Strongly Disagree'),
(10, 'Neither Agree or Disagree'),
(11, 'Agree'),
(12, 'Strongly Agree'),
(13, 'Strongly Agree'),
(14, 'Strongly Disagree'),
(15, 'Strongly Agree'),
(16, 'Strongly Agree'),
(17, 'Strongly Agree'),
(18, 'Strongly Agree'),
(19, 'Strongly Agree'),
(20, 'Strongly Disagree'),
(21, 'Strongly Agree'),
(22, 'Strongly Agree'),
(23, 'Agree'),
(24, 'Strongly Agree'),
(25, 'Strongly Disagree'),
(26, 'Disagree'),
(27, 'Neither Agree or Disagree'),
(28, 'Agree'),
(29, 'Strongly Agree'),
(30, 'Strongly Agree'),
(31, 'Strongly Agree'),
(32, 'Strongly Agree'),
(33, 'Strongly Agree'),
(34, 'Strongly Agree'),
(35, 'Strongly Agree'),
(36, 'Strongly Agree'),
(37, 'Strongly Agree'),
(38, 'Strongly Agree'),
(39, 'Strongly Agree'),
(40, 'Strongly Agree'),
(41, 'Strongly Agree'),
(42, 'Strongly Agree');

-- --------------------------------------------------------

--
-- Table structure for table `example_square`
--

CREATE TABLE `example_square` (
  `id` int(11) NOT NULL,
  `rating` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `example_square`
--

INSERT INTO `example_square` (`id`, `rating`) VALUES
(1, 2),
(2, 5),
(3, 5),
(4, 4),
(5, 3),
(6, 2),
(7, 5),
(8, 5),
(9, 4),
(10, 5),
(11, 5),
(12, 5),
(13, 4),
(14, 5),
(15, 5),
(16, 5),
(17, 5),
(18, 5),
(19, 5),
(20, 5),
(21, 5),
(22, 5),
(23, 4),
(24, 3),
(25, 5),
(26, 1),
(27, 5),
(28, 4),
(29, 5),
(30, 5),
(31, 5),
(32, 5),
(33, 5),
(34, 5),
(35, 5),
(36, 5),
(37, 5),
(38, 5),
(39, 5),
(40, 5),
(41, 5);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `css_example`
--
ALTER TABLE `css_example`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `current_rating`
--
ALTER TABLE `current_rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `default_rating`
--
ALTER TABLE `default_rating`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `example_horizontal`
--
ALTER TABLE `example_horizontal`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `example_reversed`
--
ALTER TABLE `example_reversed`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `example_square`
--
ALTER TABLE `example_square`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `css_example`
--
ALTER TABLE `css_example`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `current_rating`
--
ALTER TABLE `current_rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `default_rating`
--
ALTER TABLE `default_rating`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=108;

--
-- AUTO_INCREMENT for table `example_horizontal`
--
ALTER TABLE `example_horizontal`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=49;

--
-- AUTO_INCREMENT for table `example_reversed`
--
ALTER TABLE `example_reversed`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=43;

--
-- AUTO_INCREMENT for table `example_square`
--
ALTER TABLE `example_square`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
