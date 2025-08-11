-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Jun 24, 2025 at 01:53 PM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Create database
CREATE DATABASE IF NOT EXISTS freelancer_hub;
USE freelancer_hub;
--
--

CREATE TABLE `tbl_jobs` (
  `id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `job_type` varchar(50) NOT NULL,
  `category` varchar(100) NOT NULL,
  `location_type` varchar(50) NOT NULL,
  `start_date` date NOT NULL,
  `description` text NOT NULL,
  `required_skills` text DEFAULT NULL,
  `experience_level` varchar(50) DEFAULT NULL,
  `project_duration` varchar(50) DEFAULT NULL,
  `preferred_location` varchar(100) DEFAULT NULL,
  `min_budget` decimal(10,2) DEFAULT NULL,
  `max_budget` decimal(10,2) DEFAULT NULL,
  `payment_terms` varchar(50) DEFAULT NULL,
  `attachments` text DEFAULT NULL,
  `posted_by` int(11) NOT NULL,
  `date_posted` datetime DEFAULT current_timestamp(),
  `status` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_jobs`
--

INSERT INTO `tbl_jobs` (`id`, `title`, `job_type`, `category`, `location_type`, `start_date`, `description`, `required_skills`, `experience_level`, `project_duration`, `preferred_location`, `min_budget`, `max_budget`, `payment_terms`, `attachments`, `posted_by`, `date_posted`, `status`) VALUES
(2, 'dotnet ', 'full-time', 'sdsd', 'hybrid', '2025-06-24', 'ee', NULL, 'entry', '1-2 weeks', 'north-america', 7.00, 15.00, 'fixed', NULL, 3, '2025-06-24 00:48:53', 'Approved');

-- --------------------------------------------------------

--
-- Table structure for table `tbl_job_applications`
--

CREATE TABLE `tbl_job_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `job_id` int(11) NOT NULL,
  `freelancer_id` int(11) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `experience` varchar(50) NOT NULL,
  `skills` text NOT NULL,
  `cover_letter` varchar(1000) NOT NULL,
  `resume` varchar(1000) NOT NULL,
  `status` varchar(30) NOT NULL DEFAULT 'ForApproval',
  `applied_at` date NOT NULL DEFAULT CURRENT_DATE,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
--
-- Dumping data for table `tbl_job_applications`
--

INSERT INTO `tbl_job_applications`
(`job_id`, `freelancer_id`, `first_name`, `last_name`, `email`, `phone`, `experience`, `skills`, `cover_letter`, `resume`, `status`)
VALUES
(2, 2, 'Ali', 'Khan', 'ali@gmail.com', '03001234567', '3 years', 'PHP, Laravel, MySQL', 'I am excited to apply for this opportunity.', 'uploads/resumes/sample_resume.pdf', 'ForApproval');


-- --------------------------------------------------------

--
-- Table structure for table `tbl_user`
--

CREATE TABLE `tbl_user` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(30) NOT NULL,
  `password` varchar(30) NOT NULL,
  `role` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `tbl_user`
--

INSERT INTO `tbl_user` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'zoya', 'zoya@gmail.com', '12345', 'Admin'),
(2, 'Ali', 'ali@gmail.com', '123', 'Freelancer'),
(3, 'shan ', 'shan@gmail.com', '123', 'Employer'),
(5, 'usman', 'usman@gmail.com', '123', 'Employer');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `tbl_jobs`
--
ALTER TABLE `tbl_jobs`
  ADD PRIMARY KEY (`id`);

--


--
-- Indexes for table `tbl_user`
--
ALTER TABLE `tbl_user`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `tbl_jobs`
--
ALTER TABLE `tbl_jobs`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `tbl_job_applications`
--
ALTER TABLE `tbl_job_applications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `tbl_user`
--
ALTER TABLE `tbl_user`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

