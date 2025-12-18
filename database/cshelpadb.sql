-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Aug 31, 2025 at 02:05 PM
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
-- Database: `cshelpadb`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin_tb`
--

CREATE TABLE `admin_tb` (
  `id` int(11) NOT NULL,
  `username` varchar(20) NOT NULL,
  `password` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin_tb`
--

INSERT INTO `admin_tb` (`id`, `username`, `password`) VALUES
(1, 'johnwin', 'Ndifon2025@Cshelpa');

-- --------------------------------------------------------

--
-- Table structure for table `contact_tb`
--

CREATE TABLE `contact_tb` (
  `id` int(20) NOT NULL,
  `C_name` varchar(70) NOT NULL,
  `C_email` varchar(50) NOT NULL,
  `Body` varchar(300) NOT NULL,
  `C_Date` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_tb`
--

CREATE TABLE `course_tb` (
  `id` int(20) NOT NULL,
  `Course_title` varchar(200) NOT NULL,
  `Course_code` varchar(20) NOT NULL,
  `Course_level` varchar(20) NOT NULL,
  `Course_document` varchar(200) NOT NULL,
  `Course_date` varchar(200) NOT NULL,
  `Course_semester` varchar(40) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `course_tb`
--

INSERT INTO `course_tb` (`id`, `Course_title`, `Course_code`, `Course_level`, `Course_document`, `Course_date`, `Course_semester`) VALUES
(4, 'INTRODUCTION TO COMPUTING', 'COM 111', 'ND1', 'DOC/courses/com-101-introduction-to-computing-theory.pdf', '2023-11-26', 'FIRST'),
(5, 'INTRODUCTION TO DIGITAL ELECTRONICS', 'COM 112', 'ND1', 'DOC/courses/com-112-intro-to-digital-electronics-theory.pdf', '2023-11-26', 'FIRST'),
(6, 'INTRODUCTION TO PROGRAMMING', 'COM 113', 'ND1', 'DOC/courses/com-113-intro-to-computer-programming-theory.pdf', '2023-11-26', 'FIRST'),
(7, 'LOGIC AND LINEAR ALGEBRA', 'MTH 111', 'ND1', 'DOC/courses/LOGIC AND LINEAR ALGEBRA ND 1.pdf', '2023-11-26', 'FIRST'),
(8, 'COMPUTER APPLICATION PACKAGES 1', 'COM 115', 'ND1', 'DOC/courses/com-123-application-packages-i-theory.pdf', '2023-11-26', 'FIRST'),
(9, 'PROGRAMMING WITH C LANGUAGE', 'COM 121', 'ND1', 'DOC/courses/Introduction-to-C-Part-1.pdf', '2023-11-26', 'SECOND'),
(10, 'INTRODUCTION TO INTERNET', 'COM 122', 'ND1', 'DOC/courses/com-122-intro-to-internet-theory.pdf', '2023-11-26', 'SECOND'),
(11, 'PROGRAMMING LANGUAGE JAVA 1', 'COM 123', 'ND1', 'DOC/courses/com-121-intro-to-java-prgrming-theory.pdf', '2023-11-26', 'SECOND'),
(12, 'DATA STRUCTURE AND ALGORITHM', 'COM 124', 'ND1', 'DOC/courses/com-124-theory-book-data-structures.pdf', '2023-11-26', 'SECOND'),
(13, 'SYSTEM ANALYSIS AND DESIGN', 'COM 125', 'ND1', 'DOC/courses/com-125-intro-to-system-analysis-and-design-theory.pdf', '2023-11-26', 'SECOND'),
(14, 'PC UPGRADE & MAINTENANCE', 'COM 126', 'ND1', 'DOC/courses/com-126theory-book-pc-upgrade-maintenance.pdf', '2023-11-26', 'SECOND'),
(15, 'INTRO TO SYSTEM PROGRAMMING', 'COM 212', 'ND2', 'DOC/courses/com-212-introduction-to-system-programming-theory.pdf', '2023-11-26', 'FIRST'),
(16, 'UNIFIED MODELING LANGUAGE', 'COM 213', 'ND2', 'DOC/courses/com-213-unified-modelling-launguage-programming-theory.pdf', '2023-11-26', 'FIRST'),
(17, 'COMPUTER SYSTEM TROUBLESHOOTING', 'COM 214', 'ND2', 'DOC/courses/com-216-comp-trouble-shooting-i-theory.pdf', '2023-11-26', 'FIRST'),
(18, 'COMPUTER APPLICATION PACKAGE 2', 'COM 215', 'ND2', 'DOC/courses/com-215-computer-packages-ii-theory.pdf', '2023-11-26', 'FIRST'),
(19, 'BASIC HARDWARE MAINTENANCE', 'COM 223', 'ND2', 'DOC/courses/com-223-basic-hardware-maintenance-theory.pdf', '2023-11-26', 'SECOND'),
(20, 'MANAGEMENT INFORAMATION SYSTEM', 'COM 224', 'ND2', 'DOC/courses/com-224-management-information-system-theory.pdf', '2023-11-26', 'SECOND'),
(21, 'WEB TECHNOLOGY', 'COM 225', 'ND2', 'DOC/courses/com-225-web-technology-theory.pdf', '2023-11-26', 'SECOND'),
(22, 'FILE ORGANISATION AND MANAGEMENT', 'COM 226', 'ND2', 'DOC/courses/com-214-file-organization-and-management-theory.pdf', '2023-11-26', 'SECOND'),
(23, 'OPERATING SYSTEM 1', 'COM 311', 'HND1', 'DOC/courses/INTRO-OS.pdf', '2023-11-26', 'FIRST'),
(24, 'DATABASE DESIGN 1', 'COM 312', 'HND1', 'DOC/courses/Database-Design-1375466250.pdf', '2023-11-26', 'FIRST'),
(25, 'COMPUTER PROGRAMMING WITH C++', 'COM 313', 'HND1', 'DOC/courses/Introduction-to-C-Part-1.pdf', '2023-11-26', 'FIRST'),
(26, 'COMPUTER ARCHITECTURE', 'COM 314', 'HND1', 'DOC/courses/COMPUTER-ARCHITECTURE-COM-314.pdf', '2023-11-26', 'FIRST'),
(27, 'PYTHONG PROGRAMMING LANG', 'COM 315', 'HND1', 'DOC/courses/A_Practical_Introduction_to_Python_Programming_Heinold.pdf', '2023-11-26', 'FIRST'),
(28, 'OPERATION RESEARCH 1', 'STAT 314', 'HND1', 'DOC/courses/OPERATION_RESEARCH.pdf', '2023-11-26', 'FIRST'),
(29, 'STATISTIC THEORY', 'STAT 311', 'HND1', 'DOC/courses/STATISTIC_THEORY.pdf', '2023-11-26', 'FIRST'),
(30, 'OPERATING SYSTEM 2', 'COM 321', 'HND1', 'DOC/courses/OS2.pdf', '2023-11-26', 'SECOND'),
(31, 'DATABASE DESIGN 2', 'COM 322', 'HND1', 'DOC/courses/CS403-1.10-Database-Design-2nd-Edition-CCBY.pdf', '2023-11-26', 'SECOND'),
(32, 'ASSEMBLY LANGUAGE', 'COM 323', 'HND1', 'DOC/courses/ASSEMBLY_LANG.pdf', '2023-11-26', 'SECOND'),
(33, 'INTRO TO SOFTWARE ENGINEERING', 'COM 324', 'HND1', 'DOC/courses/SOFTWARE_ENGERING.pdf', '2023-11-26', 'SECOND'),
(34, 'HUMAN COMPUTER INTERFACE', 'COM 325', 'HND1', 'DOC/courses/HCI.pdf', '2023-11-26', 'SECOND'),
(35, 'MOBILE APP DEVELOPMENT', 'COM 326', 'HND1', 'DOC/courses/MAD.pdf', '2023-11-26', 'SECOND'),
(36, 'INTRODUCTION TO AI', 'COM 327', 'HND1', 'DOC/courses/ARTIFICIAL_INTELLIGENCEr.pdf', '2023-11-26', 'SECOND'),
(37, 'WEB DEVELOPMENT', 'COM 411', 'HND2', 'DOC/courses/WEB_DESIGN.pdf', '2023-11-26', 'FIRST'),
(38, 'PROJECT MANAGEMENT', 'COM 412', 'HND2', 'DOC/courses/project-management.pdf', '2023-11-26', 'FIRST'),
(39, 'COMPILER CONSTRUCTION', 'COM 413', 'HND2', 'DOC/courses/waitegoos.pdf', '2023-11-26', 'FIRST'),
(40, 'DATA COMMUNICATION AND NETWORK', 'COM 414', 'HND2', 'DOC/courses/COMUNICATION_NETWORK.pdf', '2023-11-26', 'FIRST'),
(41, 'MULTIMEDIA', 'COM 415', 'HND2', 'DOC/courses/Multimedia.pdf', '2023-11-26', 'FIRST'),
(42, 'COMPUTER GRAPHICS & ANIMATION', 'COM 415', 'HND2', 'DOC/courses/COMPUTER_GRAPHICS.pdf', '2023-11-26', 'SECOND'),
(43, 'EXPERT SYSTEM AND MACHINE LEARNING', 'COM 422', 'HND2', 'DOC/courses/CIT474 Expert systems.pdf', '2023-11-26', 'SECOND'),
(44, 'ETHICAL PRACTICE IN  IT', 'COM 424', 'HND2', 'DOC/courses/IT_ETHICS.pdf', '2023-11-26', 'SECOND'),
(48, 'INTRO TO COMPUTING', 'CSC110', 'LEVEL-100', 'DOC/courses/com-101-introduction-to-computing-theory.pdf', '2023-11-26', 'FIRST'),
(49, 'ALGEBRA AND TRIGONOMETRY', 'MTH110', 'LEVEL-100', 'DOC/courses/LOGIC_ALGERBRA.pdf', '2023-11-26', 'FIRST'),
(50, 'CALCULUS', 'MTH112', 'LEVEL-100', 'DOC/courses/CALCULUS.pdf', '2023-11-26', 'FIRST'),
(51, 'MECHANICS & THERMAL PHYSICS', 'PHY111', 'LEVEL-100', 'DOC/courses/MECHANICS_THERMAL.pdf', '2023-11-26', 'FIRST'),
(52, 'GENERAL CHEMISTRY', 'CHM111', 'LEVEL-100', 'DOC/courses/CHEM-111-08-BGutting-201908.pdf', '2023-11-26', 'FIRST'),
(53, 'VIBRATION-WAVE AND OPTICS', 'PHY113', 'LEVEL-100', 'DOC/courses/PHY-113-COMPLETE.pdf', '2023-11-26', 'FIRST'),
(54, 'INTRO TO SOFTWARE PACKAGES', 'CSC120', 'LEVEL-100', 'DOC/courses/com-123-application-packages-i-theory.pdf', '2023-11-26', 'SECOND'),
(55, 'DIFFERENTIAL EQUATIONS', 'MTH125', 'LEVEL-100', 'DOC/courses/DIFFRENTIAL_EQUATION.pdf', '2023-11-26', 'SECOND'),
(56, 'PROGRAMMING WITH PASCAL', 'CSC211', 'LEVEL-200', 'DOC/courses/pascal_tutorial.pdf', '2023-11-26', 'FIRST'),
(57, 'LINEAR ALGEBRA', 'MTH230', 'LEVEL-200', 'DOC/courses/LINEARALGEBRA.pdf', '2023-11-26', 'FIRST'),
(58, 'ASSEMBLY LANGUAGE', 'CSC222', 'LEVEL-200', 'DOC/courses/ASSEMBLY_LANG.pdf', '2023-11-26', 'SECOND'),
(59, 'INTRO TO DATA PROCESSING', 'CSC220', 'LEVEL-200', 'DOC/courses/CIT 213 Elementary Data Processing.pdf', '2023-11-26', 'SECOND'),
(60, 'INTRO TO NUMERICAL ANALYSIS', 'MTH227', 'LEVEL-200', 'DOC/courses/MTH213.pdf', '2023-11-26', 'SECOND'),
(61, 'INTRODUCTION TO C++ PROGRAMMING', 'CSC224', 'LEVEL-200', 'DOC/courses/Introduction-to-C-Part-1.pdf', '2023-11-26', 'SECOND'),
(62, 'INFORMATION TECHNOLOGY', 'CSC217', 'LEVEL-200', 'DOC/courses/com-224-management-information-system-theory.pdf', '2023-11-26', 'FIRST'),
(63, 'OO PROGRAMING WITH VB', 'COM234', 'ND2', 'DOC/courses/com-211-oobasicvisual-basic-programming-theory.pdf', '2023-11-26', 'FIRST'),
(64, 'DATA STRUCTURE', 'CSC313', 'LEVEL-300', 'DOC/courses/com-124-theory-book-data-structures.pdf', '2023-11-26', 'FIRST'),
(65, 'DIGITAL COMPUTER DESIGN', 'CSC316', 'LEVEL-300', 'DOC/courses/com-112-intro-to-digital-electronics-theory.pdf', '2023-11-26', 'FIRST'),
(66, 'OPERATION RESEARCH', 'CSC314', 'LEVEL-300', 'DOC/courses/OPERATION_RESEARCH.pdf', '2023-11-26', 'FIRST'),
(67, 'WEB TECHONOLOGY', 'CSC311', 'LEVEL-300', 'DOC/courses/com-225-web-technology-theory.pdf', '2023-11-26', 'FIRST'),
(68, 'ASSEMBLY LANGUAGE', 'CSC312', 'LEVEL-300', 'DOC/courses/ASSEMBLY_LANG.pdf', '2023-11-26', 'FIRST'),
(69, 'HUMAN COMPUTER INTERFACE', 'CSC333', 'LEVEL-300', 'DOC/courses/HCI.pdf', '2023-11-26', 'FIRST'),
(70, 'DESCRETE MATHEMATICS', 'CSC328', 'LEVEL-300', 'DOC/courses/DiscMaths4CompSc.pdf', '2023-11-26', 'FIRST'),
(71, 'INTRO TO FORMAL LANGUAGE', 'CSC318', 'LEVEL-300', 'DOC/courses/FORMAL_LANG.pdf', '2023-11-26', 'FIRST'),
(72, 'COMPILER CONSTRUCTION', 'CSC325', 'LEVEL-300', 'DOC/courses/waitegoos.pdf', '2023-11-26', 'FIRST'),
(73, 'SCIENTIFIC PROGRAMMING WITH MATLAB', 'COM324', 'HND1', 'DOC/courses/MATLAB.pdf', '2023-11-26', 'SECOND'),
(74, 'OPERATING SYSTEM 2', 'CSC411', 'LEVEL-400', 'DOC/courses/OS2.pdf', '2023-11-26', 'FIRST'),
(75, 'DESIGN ANALYSIS', 'CSC418', 'LEVEL-400', 'DOC/courses/DESIGN_ANALYSIS.pdf', '2023-11-26', 'FIRST'),
(76, 'SYSTEM PROGRAMMING', 'CSC432', 'LEVEL-400', 'DOC/courses/com-212-introduction-to-system-programming-theory.pdf', '2023-11-26', 'FIRST'),
(77, 'DATABASE MANAGEMENT', 'CSC413', 'LEVEL-400', 'DOC/courses/Database-Design-1375466250.pdf', '2023-11-26', 'FIRST'),
(79, 'ARTIFICIAL INTELLIGENCE', 'CSC415', 'LEVEL-400', 'DOC/courses/ARTIFICIAL_INTELLIGENCEr.pdf', '2023-11-26', 'FIRST'),
(80, 'COMPUTER ARCHITECTURE', 'CSC416', 'LEVEL-400', 'DOC/courses/CIT309 Computer Architecture.pdf', '2023-11-26', 'FIRST'),
(81, 'SOFTWARE ENGINEERING', 'CSC421', 'LEVEL-400', 'DOC/courses/SOFTWARE_ENGERING.pdf', '2023-11-26', 'SECOND'),
(82, 'DATA COMMUNICATION & NETWORK', 'CSC472', 'LEVEL-400', 'DOC/courses/COMUNICATION_NETWORK.pdf', '2023-11-26', 'SECOND'),
(83, 'MODELING AND SIMULATION', 'CSC424', 'LEVEL-400', 'DOC/courses/MODELING.pdf', '2023-11-26', 'SECOND'),
(84, 'FILE MANAGEMENT', 'CSC425', 'LEVEL-300', 'DOC/courses/com-214-file-organization-and-management-theory.pdf', '2023-11-26', 'FIRST'),
(85, 'COMPUTER CENTRE MANAGEMENT', 'CSC426', 'LEVEL-300', 'DOC/courses/1-_intro_csc301_computer_center_management.pdf', '2023-11-26', 'FIRST'),
(86, 'OPERATING SYSTEM 1', 'CSC400', 'LEVEL-300', 'DOC/courses/INTRO-OS.pdf', '2023-11-26', 'FIRST'),
(87, 'SURVEY OF PROGRAMMING LANG', 'CSC401', 'LEVEL-300', 'DOC/courses/SURVEY_PROGRAMMING.pdf', '2023-11-26', 'FIRST');

-- --------------------------------------------------------

--
-- Table structure for table `downloads`
--

CREATE TABLE `downloads` (
  `id` int(20) NOT NULL,
  `Project_id` int(70) NOT NULL,
  `DOWNLOADz` int(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `initiate_payment`
--

CREATE TABLE `initiate_payment` (
  `id` int(90) NOT NULL,
  `First_name` varchar(100) NOT NULL,
  `Last_name` varchar(200) NOT NULL,
  `Email` varchar(100) NOT NULL,
  `Client_no` text NOT NULL,
  `pay_date` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `members_tb`
--

CREATE TABLE `members_tb` (
  `id` int(11) NOT NULL,
  `Full_name` varchar(70) NOT NULL,
  `Email` varchar(50) NOT NULL,
  `Institution` varchar(100) NOT NULL,
  `Institution_type` varchar(50) NOT NULL,
  `Reg_date` text NOT NULL,
  `Access_pin` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payment_tb`
--

CREATE TABLE `payment_tb` (
  `id` int(20) NOT NULL,
  `Client_name` varchar(200) NOT NULL,
  `Client_email` varchar(100) NOT NULL,
  `Client_no` text NOT NULL,
  `Item_purchased` varchar(200) NOT NULL,
  `Reference_code` varchar(100) NOT NULL,
  `Transac_id` varchar(50) NOT NULL,
  `Transac_status` varchar(200) NOT NULL,
  `Transac_date` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `project_tb`
--

CREATE TABLE `project_tb` (
  `id` int(20) NOT NULL,
  `Project_id` int(10) NOT NULL,
  `Project_title` varchar(200) NOT NULL,
  `Body` varchar(10000) NOT NULL,
  `Level` varchar(20) NOT NULL,
  `Download_code` varchar(70) NOT NULL,
  `Download_link` varchar(100) NOT NULL,
  `Document` varchar(80) NOT NULL,
  `Views` int(30) NOT NULL,
  `Reg_date` varchar(40) NOT NULL,
  `Domain` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `proposal_tb`
--

CREATE TABLE `proposal_tb` (
  `id` int(20) NOT NULL,
  `Client_name` varchar(100) NOT NULL,
  `Client_email` varchar(50) NOT NULL,
  `Ownership` varchar(100) NOT NULL,
  `Property_type` varchar(50) NOT NULL,
  `Contact_date` varchar(20) NOT NULL,
  `Comment` varchar(200) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `question_tb`
--

CREATE TABLE `question_tb` (
  `id` int(11) NOT NULL,
  `Question` varchar(100) NOT NULL,
  `Question_level` varchar(50) NOT NULL,
  `Question_date` text NOT NULL,
  `Question_doc` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `question_tb`
--

INSERT INTO `question_tb` (`id`, `Question`, `Question_level`, `Question_date`, `Question_doc`) VALUES
(1, 'COMPUTER APPLICATION PACKAGE', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/COMPUTER APPLICATION PACKAGE.docx'),
(2, 'DATA ANALYSIS AND DESIGN', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/DATA ANALYSIS AND DESIGN.docx'),
(3, 'DATA STRUCTURE REVISION QUESTION', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/DATA STRUCTURE REVISION QUESTION.docx'),
(4, 'GENERAL CHEMISTRY', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/GENERAL CHEMISTRY.docx'),
(5, 'INTRODUCTION TO COMPUTING ', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO COMPUTING – 100 REVISION QUESTIONS.docx'),
(6, 'INTRODUCTION TO DIGITAL ELECTRONICS', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO DIGITAL ELECTRONICS.docx'),
(7, 'INTRODUCTION TO INTERNET', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO INTERNET.docx'),
(8, 'INTRODUCTION TO PROGRAMMING', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO PROGRAMMING.docx'),
(9, 'JAVA PROGRAMMING', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/JAVA PROGRAMMING.docx'),
(10, 'LOGIC AND LINEAR ALGEBRA', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/LOGIC AND LINEAR ALGEBRA.docx'),
(11, 'PC UPGRADE AND MAINTENANCE', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/PC UPGRADE AND MAINTENANCE.docx'),
(12, 'PROGRAMMING WITH C LANGUAGE', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/PROGRAMMING WITH C LANGUAGE.docx'),
(13, 'VIBRATION-WAVE AND OPTICS', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/REVISION QUESTIONS ON VIBRATION.docx'),
(14, 'MECHANICS AND THERMAL PHYSICS', 'LEVEL100', '2025-08-29', 'DOC/Pquestions/THERMAL PHYSICS.docx'),
(15, 'ASSEMBLY LANGUAGE PROGRAMMING', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/ASSEMBLY LANGUAGE PROGRAMMING.docx'),
(16, 'BASIC HARDWARE MAINTENANCE', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/BASIC HARDWARE MAINTENANCE.docx'),
(17, 'COMPUTER APPLICATION PACKAGE 2', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/COMPUTER APPLICATION PACKAGE 2.docx'),
(18, 'COMPUTER SYSTEM TROUBLESHOOTING', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/COMPUTER SYSTEM TROUBLESHOOTING.docx'),
(19, 'FILE ORGANIZATION AND MAINTENANCE', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/FILE ORGANIZATION AND MAINTENANCE.docx'),
(20, 'INFORMATION TECHNOLOGY', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/INFORMATION TECHNOLOGY.docx'),
(21, 'INTRODUCTION TO SYSTEM PROGRAMMING', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO SYSTEM PROGRAMMING.docx'),
(22, 'LINEAR ALGEBRA', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/LINEAR ALGEBRA.docx'),
(23, 'MANAGEMENT INFORMATION SYSTEM', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/MANAGEMENT INFORMATION SYSTEM.docx'),
(24, 'NTRODUCTION TO C', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/NTRODUCTION TO C.docx'),
(25, 'NTRODUCTION TO NUMERICAL ANALYSIS', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/NTRODUCTION TO NUMERICAL ANALYSIS.docx'),
(26, 'OOP WITH VB', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/OOP WITH VB.docx'),
(27, 'PROGRAMMING WITH PASCAL', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/PROGRAMMING WITH PASCAL.docx'),
(28, 'UNIFIED MODELING LANGUAGE', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/UNIFIED MODELING LANGUAGE.docx'),
(29, 'WEB TECHNOLOGY', 'LEVEL200', '2025-08-29', 'DOC/Pquestions/WEB TECHNOLOGY.docx'),
(30, 'ASSEMBLY LANGUAGE', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/ASSEMBLY LANGUAGE.docx'),
(31, 'COMPUTER ARCHITECTURE', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/COMPUTER ARCHITECTURE.docx'),
(32, 'DATABASE DESIGN 1', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/DATABASE DESIGN 1.docx'),
(33, 'DATABASE DESIGN II', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/DATABASE DESIGN II.docx'),
(34, 'FILE ORGANIZATION AND MANAGEMENT', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/FILE ORGANIZATION AND MANAGEMENT.docx'),
(35, 'HUMAN COMPUTER INTERFACE', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/HUMAN COMPUTER INTERFACE.docx'),
(36, 'INTRODUCTION TO ARTIFICIAL INTELLIGENCE', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO ARTIFICIAL INTELLIGENCE.docx'),
(37, 'MOBILE APP DEVELOPMENT', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/MOBILE APP DEVELOPMENT.docx'),
(38, 'OPERATING SYSTEM 1', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/OPERATING SYSTEM 1.docx'),
(39, 'OPERATING SYSTEM II', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/OPERATING SYSTEM II.docx'),
(40, 'OPERATION RESEARCH 1', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/OPERATION RESEARCH 1.docx'),
(41, 'SOFTWARE ENGINEERING', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/SOFTWARE ENGINEERING.docx'),
(42, 'STATISTICS THEORY', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/STATISTICS THEORY.docx'),
(43, 'Computer Center Management', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/Computer Center Management.docx'),
(44, 'INTRODUCTION TO FORMAL LANGUAGE', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO FORMAL LANGUAGE.docx'),
(45, 'INTRODUCTION TO PROGRAMMING WITH MATLAB', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/INTRODUCTION TO PROGRAMMING WITH MATLAB.docx'),
(46, 'DISCRETE MATHEMATICS', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/Discrete_Mathematics_Revision_Questions.docx'),
(47, 'DIGITAL COMPUTER DESIGN', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/Digital_Computer_Design_Revision_Questions.docx'),
(48, 'PROGRAMMING WITH PYTHON', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/Introduction_to_Programming_with_Python_Revision_Questions.docx'),
(49, 'PROGRAMMING WITH C ++', 'LEVEL300', '2025-08-29', 'DOC/Pquestions/Introduction_to_Programming_with_Cpp_Revision_Questions.docx'),
(50, 'DATA COMMUINCATION AND NETWORK', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/DATA COMMUINCATION AND NETWORK.docx'),
(51, 'ETHICAL PRACTICE IN IT', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/ETHICAL PRACTICE IN IT.docx'),
(52, 'EXPERT SYSTEM AND MACHINE LEARNING', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/EXPERT SYSTEM AND MACHINE LEARNING.docx'),
(53, 'MODELLING AND SIMULATION', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/MODELLING AND SIMULATION.docx'),
(54, 'MULTIMEDIA AND ANIMATION', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/MULTIMEDIA AND ANIMATION.docx'),
(55, 'PROJECT MANAGEMENT', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/PROJECT MANAGEMENT.docx'),
(56, 'WEB DEVELOPMENT', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/WEB DEVELOPMENT.docx'),
(57, 'COMPUTER ARCHITECTURE', 'LEVEL400', '2025-08-31', 'DOC/Pquestions/COMPUTER ARCHITECTURE.docx');

-- --------------------------------------------------------

--
-- Table structure for table `sotware_tb`
--

CREATE TABLE `sotware_tb` (
  `id` int(20) NOT NULL,
  `Software_name` varchar(100) NOT NULL,
  `Beneficiary` varchar(70) NOT NULL,
  `Product_type` varchar(100) NOT NULL,
  `Release_date` varchar(70) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `visitors_tb`
--

CREATE TABLE `visitors_tb` (
  `ID` int(15) NOT NULL,
  `Ip_address` varchar(50) NOT NULL,
  `Date_visit` int(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `visitors_tb`
--

INSERT INTO `visitors_tb` (`ID`, `Ip_address`, `Date_visit`) VALUES
(1, '::1', 2025);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin_tb`
--
ALTER TABLE `admin_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_tb`
--
ALTER TABLE `contact_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `course_tb`
--
ALTER TABLE `course_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `downloads`
--
ALTER TABLE `downloads`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `initiate_payment`
--
ALTER TABLE `initiate_payment`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `members_tb`
--
ALTER TABLE `members_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `payment_tb`
--
ALTER TABLE `payment_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `project_tb`
--
ALTER TABLE `project_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `proposal_tb`
--
ALTER TABLE `proposal_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `question_tb`
--
ALTER TABLE `question_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sotware_tb`
--
ALTER TABLE `sotware_tb`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `visitors_tb`
--
ALTER TABLE `visitors_tb`
  ADD PRIMARY KEY (`ID`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin_tb`
--
ALTER TABLE `admin_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_tb`
--
ALTER TABLE `contact_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `course_tb`
--
ALTER TABLE `course_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=88;

--
-- AUTO_INCREMENT for table `downloads`
--
ALTER TABLE `downloads`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `initiate_payment`
--
ALTER TABLE `initiate_payment`
  MODIFY `id` int(90) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `members_tb`
--
ALTER TABLE `members_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=28;

--
-- AUTO_INCREMENT for table `payment_tb`
--
ALTER TABLE `payment_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `project_tb`
--
ALTER TABLE `project_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `proposal_tb`
--
ALTER TABLE `proposal_tb`
  MODIFY `id` int(20) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `question_tb`
--
ALTER TABLE `question_tb`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=58;

--
-- AUTO_INCREMENT for table `visitors_tb`
--
ALTER TABLE `visitors_tb`
  MODIFY `ID` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
