-- phpMyAdmin SQL Dump
-- version 5.1.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: May 07, 2023 at 01:04 PM
-- Server version: 10.4.22-MariaDB
-- PHP Version: 7.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `quiz`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(500) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`) VALUES
(1, 'Krish', 'krish');

-- --------------------------------------------------------

--
-- Table structure for table `answer`
--

CREATE TABLE `answer` (
  `id` int(100) NOT NULL,
  `qid` text NOT NULL,
  `ansid` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `answer`
--

INSERT INTO `answer` (`id`, `qid`, `ansid`) VALUES
(12, '61eba9b12fbf1', '61eba9b1304ed'),
(13, '61eba9b133245', '61eba9b133b4b'),
(14, '61ebdf032ed70', '61ebdf032f8eb'),
(15, '61ebe26230ef0', '61ebe26231734'),
(16, '61ebe2ac6a9f3', '61ebe2ac6b2cf'),
(17, '61ec547fb3af3', '61ec547fb611b'),
(19, '61f14e1cdb7bb', '61f14e1cdd068'),
(20, '61f152e3e153c', '61f152e3e23c6'),
(21, '61f15471f1301', '61f15471f235d'),
(22, '61ff42a3a2ffe', '61ff42a3a453e');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` text NOT NULL,
  `name` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL,
  `subject` varchar(500) NOT NULL,
  `feedback` varchar(500) NOT NULL,
  `date` date NOT NULL,
  `time` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

-- --------------------------------------------------------

--
-- Table structure for table `history`
--

CREATE TABLE `history` (
  `id` int(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `eid` text NOT NULL,
  `score` int(11) NOT NULL,
  `level` int(11) NOT NULL,
  `correct` int(11) NOT NULL,
  `wrong` int(11) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `timestamp` bigint(50) NOT NULL,
  `status` varchar(40) NOT NULL,
  `score_updated` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `history`
--

INSERT INTO `history` (`id`, `username`, `eid`, `score`, `level`, `correct`, `wrong`, `date`, `timestamp`, `status`, `score_updated`) VALUES
(16, 'Yash', '61f14dbc6fb12', -1, 1, -1, 1, '2022-02-06 03:31:48', 1644118246, 'finished', 'true');

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` int(100) NOT NULL,
  `qid` varchar(50) NOT NULL,
  `option` varchar(5000) NOT NULL,
  `optionid` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `options`
--

INSERT INTO `options` (`id`, `qid`, `option`, `optionid`) VALUES
(45, '61eba9b12fbf1', 'Hyper', '61eba9b1304ed'),
(46, '61eba9b12fbf1', 'Pretext', '61eba9b1304f1'),
(47, '61eba9b12fbf1', 'sdf', '61eba9b1304f2'),
(48, '61eba9b12fbf1', 'jfk', '61eba9b1304f3'),
(49, '61eba9b133245', 'Nice', '61eba9b133b45'),
(50, '61eba9b133245', 'Fine', '61eba9b133b4a'),
(51, '61eba9b133245', 'Correct', '61eba9b133b4b'),
(52, '61eba9b133245', 'Wrong', '61eba9b133b4c'),
(53, '61ebdf032ed70', 'Hyper', '61ebdf032f8eb'),
(54, '61ebdf032ed70', 'Pretext', '61ebdf032f8ef'),
(55, '61ebdf032ed70', 'sdf', '61ebdf032f8f0'),
(56, '61ebdf032ed70', 'jfk', '61ebdf032f8f1'),
(57, '61ebe26230ef0', 'Hyper', '61ebe26231734'),
(58, '61ebe26230ef0', 'Pretext', '61ebe2623173b'),
(59, '61ebe26230ef0', 'sdf', '61ebe2623173c'),
(60, '61ebe26230ef0', 'jfk', '61ebe2623173e'),
(61, '61ebe2ac6a9f3', 'Hyper', '61ebe2ac6b2cf'),
(62, '61ebe2ac6a9f3', 'Pretext', '61ebe2ac6b2d9'),
(63, '61ebe2ac6a9f3', 'sdf', '61ebe2ac6b2da'),
(64, '61ebe2ac6a9f3', 'jfk', '61ebe2ac6b2db'),
(65, '61ec547fb3af3', 'Hyper', '61ec547fb60fc'),
(66, '61ec547fb3af3', 'Pretext', '61ec547fb611b'),
(67, '61ec547fb3af3', 'sdf', '61ec547fb6122'),
(68, '61ec547fb3af3', 'jfk', '61ec547fb6128'),
(73, '61f14e1cdb7bb', 'Hyper', '61f14e1cdd068'),
(74, '61f14e1cdb7bb', 'Pretext', '61f14e1cdd07b'),
(75, '61f14e1cdb7bb', 'sdf', '61f14e1cdd07f'),
(76, '61f14e1cdb7bb', 'jfk', '61f14e1cdd083'),
(77, '61f152e3e153c', 'Hyper', '61f152e3e23a7'),
(78, '61f152e3e153c', 'Pretext', '61f152e3e23c6'),
(79, '61f152e3e153c', 'sdf', '61f152e3e23cb'),
(80, '61f152e3e153c', 'jfk', '61f152e3e23cf'),
(81, '61f15471f1301', 'Hyper', '61f15471f235d'),
(82, '61f15471f1301', 'Pretext', '61f15471f2375'),
(83, '61f15471f1301', 'sdf', '61f15471f2383'),
(84, '61f15471f1301', 'jfk', '61f15471f2390'),
(85, '61ff42a3a2ffe', 'Timepass', '61ff42a3a4527'),
(86, '61ff42a3a2ffe', 'Job', '61ff42a3a4538'),
(87, '61ff42a3a2ffe', 'Money', '61ff42a3a453e'),
(88, '61ff42a3a2ffe', 'Problems', '61ff42a3a4543');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(100) NOT NULL,
  `eid` text NOT NULL,
  `qid` text NOT NULL,
  `qns` text NOT NULL,
  `choice` int(10) NOT NULL,
  `sn` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `eid`, `qid`, `qns`, `choice`, `sn`) VALUES
(12, '61eba971efe66', '61eba9b12fbf1', 'Hello?', 4, 1),
(13, '61eba971efe66', '61eba9b133245', 'Nice?', 4, 2),
(14, '61ebdef1250a4', '61ebdf032ed70', 'Hey?', 4, 1),
(15, '61ebe25032199', '61ebe26230ef0', 'What?', 4, 1),
(16, '61ebe29cbadea', '61ebe2ac6a9f3', 'What?', 4, 1),
(17, '61ec5412172a9', '61ec547fb3af3', 'Hello?', 4, 1),
(19, '61f14dbc6fb12', '61f14e1cdb7bb', 'What is Web design?', 4, 1),
(20, '61f152bdd3f29', '61f152e3e153c', 'What is HTML?', 4, 1),
(21, '61f1545e200f8', '61f15471f1301', 'What is PHP?', 4, 1),
(22, '61ff4272ee77a', '61ff42a3a2ffe', 'What is Django?', 4, 1);

-- --------------------------------------------------------

--
-- Table structure for table `quiz`
--

CREATE TABLE `quiz` (
  `id` int(100) NOT NULL,
  `eid` text NOT NULL,
  `title` varchar(100) NOT NULL,
  `user` varchar(255) NOT NULL,
  `correct` int(11) NOT NULL,
  `wrong` int(11) NOT NULL,
  `total` int(11) NOT NULL,
  `time` bigint(20) NOT NULL,
  `date` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `status` varchar(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `quiz`
--

INSERT INTO `quiz` (`id`, `eid`, `title`, `user`, `correct`, `wrong`, `total`, `time`, `date`, `status`) VALUES
(27, '61f14dbc6fb12', 'Web Design', '', 1, 0, 1, 1, '2022-01-30 12:24:56', 'enabled'),
(30, '61f152bdd3f29', 'Html', '', 1, 0, 1, 1, '2022-01-30 12:21:39', 'enabled'),
(32, '61f1545e200f8', 'Php', '', 1, 0, 1, 1, '2022-01-30 12:31:16', 'enabled'),
(40, '61f1545e200f8', 'Php', 'Itvedant', 1, 0, 1, 1, '2022-01-30 12:31:16', 'enabled'),
(41, '61f152bdd3f29', 'Html', 'Yash', 1, 0, 1, 1, '2022-01-30 12:21:39', 'enabled'),
(42, '61f14dbc6fb12', 'Web Design', 'Yash', 1, 0, 1, 1, '2022-01-30 12:24:56', 'enabled'),
(43, '61f1545e200f8', 'Php', 'Haresh', 1, 0, 1, 1, '2022-01-30 12:31:16', 'enabled'),
(44, '61ff4272ee77a', 'Django', '', 1, 1, 1, 1, '2022-02-06 03:39:10', 'enabled'),
(45, '61ff4272ee77a', 'Django', 'Yash', 1, 1, 1, 1, '2022-02-06 03:39:10', 'enabled');

-- --------------------------------------------------------

--
-- Table structure for table `rank`
--

CREATE TABLE `rank` (
  `id` int(100) NOT NULL,
  `username` varchar(50) NOT NULL,
  `score` int(11) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `rank`
--

INSERT INTO `rank` (`id`, `username`, `score`, `time`) VALUES
(8, 'Yash', -1, '2022-02-06 03:31:48');

-- --------------------------------------------------------

--
-- Table structure for table `user`
--

CREATE TABLE `user` (
  `id` int(100) NOT NULL,
  `name` varchar(50) NOT NULL,
  `branch` varchar(20) NOT NULL,
  `course` varchar(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `phno` bigint(20) NOT NULL,
  `password` varchar(50) NOT NULL,
  `profile` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8;

--
-- Dumping data for table `user`
--

INSERT INTO `user` (`id`, `name`, `branch`, `course`, `username`, `phno`, `password`, `profile`) VALUES
(17, 'Krish Kheloji', 'Jogeshwari', 'HTML', 'Krish', 7208921898, '0d57dca2d8e0e017e963be8d42022ab3', 'image/bg.jpg'),
(16, 'Yash Ghole', 'Jogeshwari', 'PHP', 'Yash', 7350059415, 'c296539f3286a899d8b3f6632fd62274', 'image/w1.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `user_answer`
--

CREATE TABLE `user_answer` (
  `id` int(100) NOT NULL,
  `qid` varchar(50) NOT NULL,
  `ans` varchar(50) NOT NULL,
  `correctans` varchar(50) NOT NULL,
  `eid` varchar(50) NOT NULL,
  `username` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `user_answer`
--

INSERT INTO `user_answer` (`id`, `qid`, `ans`, `correctans`, `eid`, `username`) VALUES
(1, '58027e82e62e3', '58027e82f2412', '58027e82f2412', '5802790f793b1', 'sonudoo'),
(2, '58027e833dd54', '58027e8347514', '58027e8347514', '5802790f793b1', 'sonudoo'),
(3, '58027e8371483', '58027e838f19a', '58027e838f19a', '5802790f793b1', 'sonudoo'),
(4, '5b85857d00f34', '5b85857d0af5f', '5b85857d0ab77', '5b85847bbe794', 'pravin'),
(5, '5b85857d333f0', '5b85857d389e2', '5b85857d391b2', '5b85847bbe794', 'pravin'),
(6, '5b85857d59559', '5b85857d69efd', '5b85857d69efd', '5b85847bbe794', 'pravin'),
(7, '5b85857d917d6', '5b85857d97980', '5b85857d97980', '5b85847bbe794', 'pravin'),
(8, '5b85857db810f', '5b85857dbdae9', '5b85857dbd701', '5b85847bbe794', 'pravin'),
(9, '5b85857d00f34', '5b85857d0ab77', '5b85857d0ab77', '5b85847bbe794', 'mugunth'),
(10, '5b85857d333f0', '5b85857d391b2', '5b85857d391b2', '5b85847bbe794', 'mugunth'),
(11, '5b85857d59559', '5b85857d69efd', '5b85857d69efd', '5b85847bbe794', 'mugunth'),
(12, '5b85857d917d6', '5b85857d97980', '5b85857d97980', '5b85847bbe794', 'mugunth'),
(13, '5b85857db810f', '5b85857dbded1', '5b85857dbd701', '5b85847bbe794', 'mugunth'),
(14, '61d91b7865e85', '61d91b786a3ff', '61d91b786a3ff', '61d91b333294d', 'Krish'),
(15, '61d91b7875b34', '61d91b7876830', '61d91b7876830', '61d91b333294d', 'Krish'),
(16, '61d91b787b189', '61d91b787bcc1', '61d91b787bccd', '61d91b333294d', 'Krish'),
(17, '5b85857d00f34', '5b85857d0ab77', '5b85857d0ab77', '5b85847bbe794', 'Krish'),
(18, '5b85857d333f0', '5b85857d389e2', '5b85857d391b2', '5b85847bbe794', 'Krish'),
(19, '5b85857d59559', '5b85857d69b15', '5b85857d69efd', '5b85847bbe794', 'Krish'),
(20, '5b85857d917d6', '5b85857d97d68', '5b85857d97980', '5b85847bbe794', 'Krish'),
(22, '61ebe2ac6a9f3', '61ebe2ac6b2d9', '61ebe2ac6b2cf', '61ebe29cbadea', 'Yash'),
(23, '61ec551671868', '61ec551672997', '61ec551672997', '61ec55015ccfa', 'Krish'),
(25, '61f14e1cdb7bb', '61f14e1cdd068', '61f14e1cdd068', '61f14dbc6fb12', 'Krish'),
(27, '61f15471f1301', '61f15471f235d', '61f15471f235d', '61f1545e200f8', 'Haresh'),
(28, '61f15471f1301', '61f15471f235d', '61f15471f235d', '61f1545e200f8', 'Itvedant'),
(29, '61f152e3e153c', '61f152e3e23a7', '61f152e3e23c6', '61f152bdd3f29', 'Yash'),
(30, '61f14e1cdb7bb', '61f14e1cdd07b', '61f14e1cdd068', '61f14dbc6fb12', 'Yash');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `answer`
--
ALTER TABLE `answer`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `history`
--
ALTER TABLE `history`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `quiz`
--
ALTER TABLE `quiz`
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `rank`
--
ALTER TABLE `rank`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user`
--
ALTER TABLE `user`
  ADD PRIMARY KEY (`username`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `id` (`id`);

--
-- Indexes for table `user_answer`
--
ALTER TABLE `user_answer`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `answer`
--
ALTER TABLE `answer`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `history`
--
ALTER TABLE `history`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=89;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT for table `quiz`
--
ALTER TABLE `quiz`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=46;

--
-- AUTO_INCREMENT for table `rank`
--
ALTER TABLE `rank`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `user`
--
ALTER TABLE `user`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `user_answer`
--
ALTER TABLE `user_answer`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=31;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
