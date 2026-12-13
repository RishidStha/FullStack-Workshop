-- phpMyAdmin SQL Dump
-- version 5.2.3deb1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 13, 2026 at 02:28 PM
-- Server version: 11.8.6-MariaDB-5ubuntu0.1 from Ubuntu
-- PHP Version: 8.5.4

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `np03cs4a250107`
--

-- --------------------------------------------------------

--
-- Table structure for table `Course`
--

CREATE TABLE `Course` (
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `Description` text NOT NULL,
  `ImagePath` varchar(255) DEFAULT NULL,
  `ImageAlt` varchar(150) DEFAULT NULL,
  `ExternalLink` varchar(255) DEFAULT NULL,
  `LengthWeeks` int(11) NOT NULL,
  `LevelID` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Course`
--

INSERT INTO `Course` (`CourseID`, `Title`, `Description`, `ImagePath`, `ImageAlt`, `ExternalLink`, `LengthWeeks`, `LevelID`) VALUES
(1, 'Machine Learning', 'Learn how machine learning models are created and how they operate.', 'assets/images/workflow.png', 'Machine learning workflow diagram', 'https://scikit-learn.org/stable/', 3, 1),
(2, 'Python', 'Learn Python code and functions.', 'assets/images/python.jpeg', 'Basic Python code', 'https://docs.python.org/3/tutorial/', 5, 1),
(3, 'Introduction to Databases', 'Design tables, write SQL queries and connect a database to a website.', 'assets/images/database.jpeg', 'Database tables', 'https://www.w3schools.com/sql/', 5, 1),
(4, 'Programming with JavaScript', 'Make pages interactive with variables, functions, events and the DOM.', 'assets/images/Javascript.png', 'JavaScript code example', 'https://developer.mozilla.org/en-US/docs/Learn/JavaScript', 10, 2),
(5, 'HTML and CSS', 'Build and style web pages as a newbie without issues.', NULL, NULL, 'https://www.w3schools.com/html/', 4, 1);

-- --------------------------------------------------------

--
-- Stand-in structure for view `course_resource_details`
-- (See below for the actual view)
--
CREATE TABLE `course_resource_details` (
`CourseTitle` varchar(100)
,`LevelName` varchar(30)
,`LengthWeeks` int(11)
,`ResourceTitle` varchar(100)
,`ResourceType` varchar(20)
);

-- --------------------------------------------------------

--
-- Table structure for table `Level`
--

CREATE TABLE `Level` (
  `LevelID` int(11) NOT NULL,
  `LevelName` varchar(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Level`
--

INSERT INTO `Level` (`LevelID`, `LevelName`) VALUES
(1, 'Beginner'),
(2, 'Intermediate');

-- --------------------------------------------------------

--
-- Table structure for table `Resource`
--

CREATE TABLE `Resource` (
  `ResourceID` int(11) NOT NULL,
  `CourseID` int(11) NOT NULL,
  `Title` varchar(100) NOT NULL,
  `ResourceType` varchar(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;

--
-- Dumping data for table `Resource`
--

INSERT INTO `Resource` (`ResourceID`, `CourseID`, `Title`, `ResourceType`) VALUES
(1, 1, 'Introduction to Machine Learning', 'File'),
(2, 1, 'Training and Testing Models', 'File'),
(3, 1, 'Machine Learning Workflow Explained', 'Video'),
(4, 2, 'Python Basics Notes', 'File'),
(5, 2, 'Python Functions Practice', 'File'),
(6, 2, 'Python Coding Walkthrough', 'Video'),
(7, 5, 'HTML Lecture', 'Video'),
(8, 5, 'CSS Audio Lesson', 'Audio'),
(9, 5, 'HTML and CSS Cheat Sheet', 'File');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `Course`
--
ALTER TABLE `Course`
  ADD PRIMARY KEY (`CourseID`),
  ADD KEY `LevelID` (`LevelID`);

--
-- Indexes for table `Level`
--
ALTER TABLE `Level`
  ADD PRIMARY KEY (`LevelID`),
  ADD UNIQUE KEY `LevelName` (`LevelName`);

--
-- Indexes for table `Resource`
--
ALTER TABLE `Resource`
  ADD PRIMARY KEY (`ResourceID`),
  ADD KEY `CourseID` (`CourseID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `Course`
--
ALTER TABLE `Course`
  MODIFY `CourseID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `Level`
--
ALTER TABLE `Level`
  MODIFY `LevelID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `Resource`
--
ALTER TABLE `Resource`
  MODIFY `ResourceID` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

-- --------------------------------------------------------

--
-- Structure for view `course_resource_details`
--
DROP TABLE IF EXISTS `course_resource_details`;

CREATE ALGORITHM=UNDEFINED DEFINER=`np03cs4a250107`@`localhost` SQL SECURITY DEFINER VIEW `course_resource_details`  AS SELECT `c`.`Title` AS `CourseTitle`, `l`.`LevelName` AS `LevelName`, `c`.`LengthWeeks` AS `LengthWeeks`, `r`.`Title` AS `ResourceTitle`, `r`.`ResourceType` AS `ResourceType` FROM ((`Course` `c` join `Level` `l` on(`c`.`LevelID` = `l`.`LevelID`)) join `Resource` `r` on(`c`.`CourseID` = `r`.`CourseID`)) ;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `Course`
--
ALTER TABLE `Course`
  ADD CONSTRAINT `Course_ibfk_1` FOREIGN KEY (`LevelID`) REFERENCES `Level` (`LevelID`);

--
-- Constraints for table `Resource`
--
ALTER TABLE `Resource`
  ADD CONSTRAINT `Resource_ibfk_1` FOREIGN KEY (`CourseID`) REFERENCES `Course` (`CourseID`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
