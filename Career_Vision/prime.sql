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
-- Database: `prime`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_login`
--

CREATE TABLE `admin_login` (
  `id` int(12) NOT NULL,
  `user` varchar(255) NOT NULL,
  `pass` varchar(255) NOT NULL,
  `cpass` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `emp_name` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `admin_login`
--

INSERT INTO `admin_login` (`id`, `user`, `pass`, `cpass`, `email`, `type`, `emp_name`, `dob`, `mobile`, `contact`, `address`, `path`, `status`) VALUES
(11, 'Admin', 'admin', 'admin', 'admin@gmail.com', 'Admin', 'Krish Kheloji', '', '7208921898', '8655125767', 'Virar(E)', 'images/photo.jpg', ''),
(15, 'Yash', 'yash', 'yash', 'yashghole@gmail.com', 'User', 'Yash Ghole', '2021-02-18', '7350059415', '7208921898', 'Baraf Pada', 'images/w1.jpg', 'Active');

-- --------------------------------------------------------

--
-- Table structure for table `batches`
--

CREATE TABLE `batches` (
  `id` int(12) NOT NULL,
  `sid` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `days` varchar(255) NOT NULL,
  `start_time` varchar(255) NOT NULL,
  `end_time` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `batches`
--

INSERT INTO `batches` (`id`, `sid`, `name`, `contact`, `email`, `course`, `days`, `start_time`, `end_time`) VALUES
(31, 'Stud-000001', 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', 'Wednesday', '01 am', '02 am'),
(32, 'Stud-000001', 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', 'Thursday', '01 am', '02 am'),
(33, 'Stud-000001', 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', 'Friday', '01 am', '02 am'),
(34, 'Stud-000001', 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', 'Thursday', '02 am', '03 am'),
(35, 'Stud-000001', 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', 'Sunday', '02 am', '03 am');

-- --------------------------------------------------------

--
-- Table structure for table `branch`
--

CREATE TABLE `branch` (
  `id` int(12) NOT NULL,
  `branch_name` varchar(255) NOT NULL,
  `branch_add` varchar(255) NOT NULL,
  `branch_det` varchar(255) NOT NULL,
  `branch_date` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `branch`
--

INSERT INTO `branch` (`id`, `branch_name`, `branch_add`, `branch_det`, `branch_date`) VALUES
(1, 'HO', 'Jogeshwari', 'Nice Branch', '08/01/2022');

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` int(12) NOT NULL,
  `module` varchar(255) NOT NULL,
  `cname` varchar(255) NOT NULL,
  `fname` varchar(255) NOT NULL,
  `cprice` decimal(50,0) NOT NULL,
  `nprice` decimal(50,0) NOT NULL,
  `doa` varchar(255) NOT NULL,
  `course_dur` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `module`, `cname`, `fname`, `cprice`, `nprice`, `doa`, `course_dur`) VALUES
(13, 'DMW', 'Android', 'BK', '25000', '20000', '17/02/2021', '2 Months');

-- --------------------------------------------------------

--
-- Table structure for table `emp_att`
--

CREATE TABLE `emp_att` (
  `id` int(12) NOT NULL,
  `name` varchar(255) NOT NULL,
  `in_time` varchar(255) NOT NULL,
  `out_time` varchar(255) NOT NULL,
  `doa` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `emp_att`
--

INSERT INTO `emp_att` (`id`, `name`, `in_time`, `out_time`, `doa`, `status`, `email`) VALUES
(1, 'Admin', '05:26:52 pm', '', '28/02/2021', '', 'admin@gmail.com'),
(2, 'Admin', '09:02:50 am', '09:03:49 am', '12/02/2022', 'P', 'admin@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `emp_salary`
--

CREATE TABLE `emp_salary` (
  `id` int(12) NOT NULL,
  `emp_name` varchar(255) NOT NULL,
  `emp_contact` varchar(255) NOT NULL,
  `emp_salary` decimal(50,0) NOT NULL,
  `emp_date` varchar(255) NOT NULL,
  `emp_email` varchar(255) NOT NULL,
  `pf` decimal(50,0) NOT NULL,
  `net` decimal(50,0) NOT NULL,
  `present` decimal(50,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `expense`
--

CREATE TABLE `expense` (
  `id` int(12) NOT NULL,
  `expense_type` varchar(255) NOT NULL,
  `expense_mode` varchar(255) NOT NULL,
  `expense_date` varchar(255) NOT NULL,
  `expense_amount` decimal(50,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_enquiry`
--

CREATE TABLE `student_enquiry` (
  `id` int(12) NOT NULL,
  `name` varchar(255) NOT NULL,
  `status` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `branch` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `dov` varchar(255) NOT NULL,
  `mode` varchar(255) NOT NULL,
  `enquired` varchar(255) NOT NULL,
  `comment` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `student_enroll`
--

CREATE TABLE `student_enroll` (
  `id` int(12) NOT NULL,
  `sid` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `occupation` varchar(255) NOT NULL,
  `education` varchar(255) NOT NULL,
  `mname` varchar(255) NOT NULL,
  `gender` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mobile` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(255) NOT NULL,
  `pin` varchar(255) NOT NULL,
  `state` varchar(255) NOT NULL,
  `batch` varchar(255) NOT NULL,
  `doa` varchar(255) NOT NULL,
  `dob` varchar(255) NOT NULL,
  `path` varchar(255) NOT NULL,
  `module` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `fees` decimal(50,0) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `student_enroll`
--

INSERT INTO `student_enroll` (`id`, `sid`, `name`, `occupation`, `education`, `mname`, `gender`, `email`, `mobile`, `contact`, `address`, `city`, `pin`, `state`, `batch`, `doa`, `dob`, `path`, `module`, `course`, `fees`) VALUES
(26, 'Stud-000001', 'Yashwant Vithoba Ghole', 'Super', 'BA', 'Vithoba', 'Male', 'yashghole@gmail.com', '7350059415', '7208921898', 'Baraf Pada', 'Mumbai', '401305', 'Maha', 'Daily', '2021-02-17', '2021-02-01', 'Students/user-lg.jpg', 'DMW', 'Android,', '30000');

-- --------------------------------------------------------

--
-- Table structure for table `student_fees`
--

CREATE TABLE `student_fees` (
  `id` int(12) NOT NULL,
  `sid` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `dof` varchar(255) NOT NULL,
  `year` varchar(255) NOT NULL,
  `paid_amount` decimal(55,0) NOT NULL,
  `balance` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `mode` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- --------------------------------------------------------

--
-- Table structure for table `stud_att`
--

CREATE TABLE `stud_att` (
  `id` int(12) NOT NULL,
  `name` varchar(255) NOT NULL,
  `contact` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `course` varchar(255) NOT NULL,
  `date` varchar(255) NOT NULL,
  `attend` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

--
-- Dumping data for table `stud_att`
--

INSERT INTO `stud_att` (`id`, `name`, `contact`, `email`, `course`, `date`, `attend`) VALUES
(658, 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', '17-02-2021', 'Present'),
(659, 'Yashwant Vithoba Ghole', '7350059415', 'yashghole@gmail.com', 'Android', '28-02-2021', 'Present');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_login`
--
ALTER TABLE `admin_login`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `batches`
--
ALTER TABLE `batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `branch`
--
ALTER TABLE `branch`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emp_att`
--
ALTER TABLE `emp_att`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `emp_salary`
--
ALTER TABLE `emp_salary`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `expense`
--
ALTER TABLE `expense`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_enquiry`
--
ALTER TABLE `student_enquiry`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_enroll`
--
ALTER TABLE `student_enroll`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `student_fees`
--
ALTER TABLE `student_fees`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `stud_att`
--
ALTER TABLE `stud_att`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_login`
--
ALTER TABLE `admin_login`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `batches`
--
ALTER TABLE `batches`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `branch`
--
ALTER TABLE `branch`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `emp_att`
--
ALTER TABLE `emp_att`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `emp_salary`
--
ALTER TABLE `emp_salary`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `expense`
--
ALTER TABLE `expense`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_enquiry`
--
ALTER TABLE `student_enquiry`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `student_enroll`
--
ALTER TABLE `student_enroll`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `student_fees`
--
ALTER TABLE `student_fees`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `stud_att`
--
ALTER TABLE `stud_att`
  MODIFY `id` int(12) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=660;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
