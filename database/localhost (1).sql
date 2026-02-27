-- phpMyAdmin SQL Dump
-- version 2.9.2
-- http://www.phpmyadmin.net
-- 
-- Host: localhost
-- Generation Time: Sep 04, 2024 at 12:50 AM
-- Server version: 5.0.27
-- PHP Version: 5.2.1
-- 
-- Database: `election`
-- 
CREATE DATABASE `election` DEFAULT CHARACTER SET latin1 COLLATE latin1_swedish_ci;
USE `election`;

-- --------------------------------------------------------

-- 
-- Table structure for table `candidate`
-- 

CREATE TABLE `candidate` (
  `id` float NOT NULL auto_increment,
  `ename` varchar(10) NOT NULL,
  `name` varchar(25) NOT NULL,
  `party` varchar(10) NOT NULL,
  `mo` int(10) NOT NULL,
  `photo` varchar(255) NOT NULL,
  `vote` int(5) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=6 ;

-- 
-- Dumping data for table `candidate`
-- 

INSERT INTO `candidate` (`id`, `ename`, `name`, `party`, `mo`, `photo`, `vote`) VALUES 
(1, 'PM electio', 'Mayur', 'mmp', 2147483647, '.about (2).png', 13),
(2, 'PM electio', 'ABC', 'cng', 2147483647, ' 3d-hands-fun-and-wild-tanned-skin-hand-with-a-phone.png', 3),
(5, 'class moni', 'ABC', 'bjp', 2147483647, ' img1.png', 10);

-- --------------------------------------------------------

-- 
-- Table structure for table `election`
-- 

CREATE TABLE `election` (
  `id` int(10) NOT NULL auto_increment,
  `name` varchar(25) NOT NULL,
  PRIMARY KEY  (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1 AUTO_INCREMENT=2 ;

-- 
-- Dumping data for table `election`
-- 

INSERT INTO `election` (`id`, `name`) VALUES 
(1, 'PM election');

-- --------------------------------------------------------

-- 
-- Table structure for table `registar`
-- 

CREATE TABLE `registar` (
  `name` varchar(25) NOT NULL,
  `dob` varchar(10) NOT NULL,
  `voterid` varchar(12) NOT NULL,
  `address` varchar(25) NOT NULL,
  `gendar` varchar(7) NOT NULL,
  `state` varchar(10) NOT NULL,
  `city` varchar(10) NOT NULL,
  `password` int(8) NOT NULL,
  `cpassword` int(8) NOT NULL,
  `photo` varchar(25) NOT NULL,
  `stutas` varchar(10) NOT NULL,
  `vote` varchar(7) NOT NULL,
  PRIMARY KEY  (`voterid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `registar`
-- 

INSERT INTO `registar` (`name`, `dob`, `voterid`, `address`, `gendar`, `state`, `city`, `password`, `cpassword`, `photo`, `stutas`, `vote`) VALUES 
('mayur patel', '2024-09-18', 'SKR2444745', 'kosamkuva', 'Mail', 'valsad', 'dharampur', 6477, 6477, 'about (2).png', 'Approve', 'voted');

-- --------------------------------------------------------

-- 
-- Table structure for table `vote`
-- 

CREATE TABLE `vote` (
  `voterid` varchar(25) NOT NULL,
  `voted` varchar(10) NOT NULL,
  `election` varchar(255) NOT NULL,
  PRIMARY KEY  (`voterid`)
) ENGINE=InnoDB DEFAULT CHARSET=latin1;

-- 
-- Dumping data for table `vote`
-- 

INSERT INTO `vote` (`voterid`, `voted`, `election`) VALUES 
('SKR2444741', 'voted', ''),
('SKR2444743', '', '');
