-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jul 17, 2026 at 11:36 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 8.0.13

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `queuesystem`
--

-- --------------------------------------------------------

--
-- Table structure for table `patients`
--

CREATE TABLE `patients` (
  `patient_id` int(11) NOT NULL,
  `firstname` varchar(100) NOT NULL,
  `secondname` varchar(100) NOT NULL,
  `lastname` varchar(100) NOT NULL,
  `gender` varchar(100) NOT NULL,
  `phone` varchar(100) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `patients`
--

INSERT INTO `patients` (`patient_id`, `firstname`, `secondname`, `lastname`, `gender`, `phone`, `email`, `password`, `created_at`) VALUES
(8, '75m0z2CtJ8snP84ex9CWFxgi7As+gxlpBiFaPUer9UM=', '5EJqH6sO4M7QVo06jFbCWH81PJlvco3F+ICsUdncIIM=', 'fZ2VudtzWMQo1q9mnam3+qVtuWfkI8CqgY5iuRHMzbo=', 'zLzYPYjF0TQjSTawfOiqPT1Orv+4RjSIh7Lv/R5IEz0=', '6GLbLP5NT7mNl0x5EBvU/YaOqUNtiH/lMshENOZVf3M=', 'mbilinyi@gmail.com', '$2y$10$DJQxq4XvWpI/mkhoCfFHUOHJZ5Babzpc5L3asgH5Y4hwcUVeA3bj2', '2026-07-16 20:39:34'),
(13, 'MzIQkeBMA06Z6j0JWkPYVHMhtShMU1d6xkKYKDX1HP4=', 'Yxxk9nTOpZLmmlQ9BulY4kJvK890gIU2zGL8LFo9Vfc=', 'Twd0FMF7rtRunTJiD4OzcsiFAPTfu0I4K4y10qx5Ma8=', 'r31hlAdfBILfQEdxfBKbj2jygtJVPx7UVInQ4uDysGQ=', 'xmClbQ3qoIiR4z+OMvqGGK/msN35IXujWadHvQzLIwI=', 'noel@gmail.com', '$2y$10$gWqsYt4kjHw9hy260Q/FL.qDOCDuazViV5oQiiF8yoLZRwdGQ7PAm', '2026-07-16 22:35:21'),
(14, 'XSppdoVG+9z/ek5fAka6ZXlXvcyYghgBxVhrHputBTs=', 'WBZOoCPLxF0w1D8ZHpV6T/TPt/q9YltS1vL2EkopLrA=', 'lkNxS4LNVj/QyI9ApabBDyjVlh40gnEiEHv9DorEFXg=', 'kXHL03xdKnQPVaUEuxa8dzdE1HrxIvYxR29Y0YV2smk=', 'NMC3YMtbHqN7qkp0RPv2EIE63c4tJuLeoWoxKH6RmTw=', 'mbuya@gmail.com', '$2y$10$I/51XCh9ymq4l4JNIIalHuS0fcdbg.amYNI.y47twXzP3IdgOv6zS', '2026-07-17 10:37:16');

-- --------------------------------------------------------

--
-- Table structure for table `queue_calls`
--

CREATE TABLE `queue_calls` (
  `call_id` int(11) NOT NULL,
  `queue_id` int(11) NOT NULL,
  `called_by` int(11) NOT NULL,
  `called_time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- --------------------------------------------------------

--
-- Table structure for table `queue_numbers`
--

CREATE TABLE `queue_numbers` (
  `queue_id` int(11) NOT NULL,
  `patient_id` int(11) NOT NULL,
  `queue_number` varchar(100) NOT NULL,
  `queue_date` date NOT NULL,
  `status` varchar(100) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `queue_numbers`
--

INSERT INTO `queue_numbers` (`queue_id`, `patient_id`, `queue_number`, `queue_date`, `status`, `created_by`, `created_at`) VALUES
(1, 8, '1', '2026-07-12', 'Served', 0, '2026-07-13 07:29:02'),
(2, 8, '1', '2026-07-13', 'Served', 0, '2026-07-13 07:29:11'),
(3, 8, '2', '2026-07-13', 'Served', 0, '2026-07-13 07:32:48'),
(4, 8, '3', '2026-07-13', 'Waiting', 0, '2026-07-13 13:41:35'),
(5, 8, '1', '2026-07-14', 'Cancelled', 0, '2026-07-14 21:32:23'),
(6, 8, '2', '2026-07-14', 'Cancelled', 0, '2026-07-14 21:34:41'),
(7, 8, '3', '2026-07-14', 'Called', 0, '2026-07-14 21:58:43'),
(8, 8, '1', '2026-07-15', 'Served', 0, '2026-07-14 22:21:02'),
(9, 8, '2', '2026-07-15', 'Cancelled', 0, '2026-07-15 12:56:44'),
(10, 8, '1', '2026-07-16', 'Served', 7, '2026-07-15 21:33:30'),
(11, 8, '1', '2026-07-17', 'Cancelled', 8, '2026-07-16 21:56:07'),
(12, 8, '2', '2026-07-17', 'Cancelled', 8, '2026-07-16 21:56:57'),
(13, 8, '3', '2026-07-17', 'Cancelled', 8, '2026-07-16 21:58:05'),
(14, 8, '4', '2026-07-17', 'Cancelled', 8, '2026-07-16 21:58:38'),
(15, 8, '5', '2026-07-17', 'Cancelled', 8, '2026-07-16 21:59:13'),
(16, 8, '6', '2026-07-17', 'Cancelled', 8, '2026-07-16 22:02:43'),
(17, 8, '7', '2026-07-17', 'Cancelled', 8, '2026-07-16 22:03:33'),
(18, 8, '8', '2026-07-17', 'Cancelled', 8, '2026-07-16 22:04:21'),
(19, 8, '9', '2026-07-17', 'Cancelled', 8, '2026-07-16 22:07:41'),
(20, 8, '10', '2026-07-17', 'Served', 7, '2026-07-16 22:17:19'),
(21, 13, '10', '2026-07-17', 'Called', 7, '2026-07-16 22:36:31'),
(22, 8, '10', '2026-07-17', 'Waiting', 0, '2026-07-17 10:32:55');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `user_id` int(11) NOT NULL,
  `firstname` varchar(200) NOT NULL,
  `lastname` varchar(200) NOT NULL,
  `email` varchar(200) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(100) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`user_id`, `firstname`, `lastname`, `email`, `password`, `role`, `created_at`) VALUES
(6, 'ACjxAVVCMDTMp7RvMkoVlLKObia0xdyVxK9v+V8bMqA=', '1k8EstyMAlUyz78ERnyxSf7AgMxHwIabd3VqoSSOe/g=', 'david@gmail.com', '$2y$10$.6fBmxyEgRoyRnE30Hwvi.sm5UUHXK1bwa9m/2wlisJgdM0ZsLKUm', 'lB87mYLjCmiDRm0jLZ90h6hQQ0Nbr83/1yKVTcOvoiQ=', '2026-07-15 21:24:33'),
(7, 'ts+beGxeEhBO8DfHhvxYcCzYx8Uy/PxmkieE1eX0nfU=', 'obs77IJ5yQuf224liKaPA/0+PZjGIVIT1pSoR8ZgYT0=', 'mbilinyi@gmail.com', '$2y$10$UyuAohg0OkK3dOaoG8KxEe76QPCMBrQ5zCYiqs3CtHEz4gjCtM2iq', 'kaWuxywDRwgipfxsXixKor3V/l2mh+6rJCKg6xE5u/U=', '2026-07-12 10:40:48');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `patients`
--
ALTER TABLE `patients`
  ADD PRIMARY KEY (`patient_id`);

--
-- Indexes for table `queue_calls`
--
ALTER TABLE `queue_calls`
  ADD PRIMARY KEY (`call_id`);

--
-- Indexes for table `queue_numbers`
--
ALTER TABLE `queue_numbers`
  ADD PRIMARY KEY (`queue_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`user_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `patients`
--
ALTER TABLE `patients`
  MODIFY `patient_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `queue_calls`
--
ALTER TABLE `queue_calls`
  MODIFY `call_id` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `queue_numbers`
--
ALTER TABLE `queue_numbers`
  MODIFY `queue_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `user_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
