-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: 23 أغسطس 2026 الساعة 08:38
-- إصدار الخادم: 10.4.32-MariaDB
-- PHP Version: 8.0.30

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `loginsystem`
--

-- --------------------------------------------------------

--
-- بنية الجدول `activty`
--

CREATE TABLE `activty` (
  `id` int(11) NOT NULL,
  `nameuser` varchar(50) NOT NULL,
  `time` timestamp NOT NULL DEFAULT current_timestamp(),
  `nameproject` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `activty`
--

INSERT INTO `activty` (`id`, `nameuser`, `time`, `nameproject`) VALUES
(38, 'shahad', '2026-08-23 06:36:04', ' Archiving Website For Computer Science graduation'),
(35, 'shahad', '2026-08-23 06:36:17', ' Chatbot');

-- --------------------------------------------------------

--
-- بنية الجدول `chatbot`
--

CREATE TABLE `chatbot` (
  `id` int(11) NOT NULL,
  `queries` varchar(300) NOT NULL,
  `replies` varchar(300) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `chatbot`
--

INSERT INTO `chatbot` (`id`, `queries`, `replies`) VALUES
(1, 'hi', 'Hello, How can i help you ?');

-- --------------------------------------------------------

--
-- بنية الجدول `like`
--

CREATE TABLE `like` (
  `commit` text DEFAULT NULL,
  `username` varchar(50) NOT NULL,
  `status` int(10) NOT NULL,
  `project_id` int(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `like`
--

INSERT INTO `like` (`commit`, `username`, `status`, `project_id`) VALUES
(NULL, 'shahad', 1, 38),
(NULL, 'shahad', 1, 35);

-- --------------------------------------------------------

--
-- بنية الجدول `login`
--

CREATE TABLE `login` (
  `email` varchar(255) DEFAULT NULL,
  `password` varchar(255) DEFAULT NULL,
  `username` varchar(255) NOT NULL,
  `type` varchar(255) NOT NULL,
  `status` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `login`
--

INSERT INTO `login` (`email`, `password`, `username`, `type`, `status`, `user_id`) VALUES
('Archivingwebteam@gmail.com', '$2y$10$pxILPdtFHHZOeajoIVlm1em0NGtdzavtx.TTdFHW8vHqs7wGjPWi6', 'Archiving', 'admin', 1, 26),
('ahmad@mail.com', '$2y$10$pxILPdtFHHZOeajoIVlm1em0NGtdzavtx.TTdFHW8vHqs7wGjPWi6', 'ahmad', 'supervisor', 1, 37),
('shahad@mail.com', '$2y$10$pxILPdtFHHZOeajoIVlm1em0NGtdzavtx.TTdFHW8vHqs7wGjPWi6', 'shahad', 'student', 1, 28);

-- --------------------------------------------------------

--
-- بنية الجدول `notifications`
--

CREATE TABLE `notifications` (
  `id` int(11) NOT NULL,
  `project_id` int(11) NOT NULL,
  `message` varchar(500) DEFAULT NULL,
  `status` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `notifications`
--

INSERT INTO `notifications` (`id`, `project_id`, `message`, `status`) VALUES
(23, 35, 'A new project has been added from ahmad', '1'),
(24, 36, 'A new project has been added from ahmad', '1'),
(25, 37, 'A new project has been added from ahmad', '1'),
(26, 38, 'A new project has been added from ahmad', '1');

-- --------------------------------------------------------

--
-- بنية الجدول `projects`
--

CREATE TABLE `projects` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `supervisor` varchar(255) DEFAULT NULL,
  `students` varchar(255) DEFAULT NULL,
  `project_type` varchar(255) DEFAULT NULL,
  `project_year` int(11) DEFAULT NULL,
  `abstract` varchar(10000) NOT NULL,
  `img` varchar(100) NOT NULL,
  `files` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `projects`
--

INSERT INTO `projects` (`id`, `name`, `supervisor`, `students`, `project_type`, `project_year`, `abstract`, `img`, `files`) VALUES
(35, 'Chatbot', 'ahmad', '......', 'Artificial Intelligence', 2023, 'The project aims to design a chatbot', 'AI.jpeg', 'AI.jpeg'),
(36, 'TADRIBI: Summer Training Camp Website', 'ahmad', '......', 'Web Development', 2023, 'University education teaches students the theoretical side of the specialization, while the practical side is another matter entirely. As most universities are at a high level of teaching and education with regard to the theoretical aspects, some of them may be raised to an acceptable level from the practical side, and preparing young people to engage in labor market. However, there can be some shortcomings within the practical aspects', 'web.jpeg', 'web.jpeg'),
(37, 'Adventurer: Tourism App Based on Adventure Experiences', 'ahmad', '.......', 'Mobile App Development', 2023, 'Adventurer is a groundbreaking mobile application that aims to promote and support solo sports among athletes in Saudi Arabia. This innovative platform empowers individuals to engage in various solo activities, fostering personal growth, physical fitness, and a sense of community', 'OIP.jpeg', 'OIP.jpeg'),
(38, 'Archiving Website For Computer Science graduation Projects', 'ahmad', 'Shahad', 'Web Development', 2024, 'Graduation projects are a crucial aspect of university education, providing students with the opportunity to tackle real-world problems within their field of specialization and develop innovative solutions. These projects offer a valuable hands-on experience that prepares students for the workforce and helps them discover their inherent abilities, boosting self-confidence and fostering interests. Additionally, graduation projects assess a student s ability to synthesize knowledge, conduct research, and document findings. To accommodate the increasing number of graduates and projects, we propose the development of a website for archiving graduation projects. This platform will enable students to browse and search for specific projects uploaded by their supervisors, who will have the ability to upload, edit or delete project files', 'archiving.jpg', 'archiving.jpg');

-- --------------------------------------------------------

--
-- بنية الجدول `tb_data`
--

CREATE TABLE `tb_data` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `comment` varchar(150) NOT NULL,
  `date` varchar(50) NOT NULL,
  `reply_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `tb_data`
--

INSERT INTO `tb_data` (`id`, `name`, `comment`, `date`, `reply_id`) VALUES
(0, 'shahad', 'رائع اتمنى ان يطبق في كل الجامعات ', '2026-08-23 09:35:31 AM', 38);

-- --------------------------------------------------------

--
-- بنية الجدول `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `role` varchar(50) DEFAULT NULL,
  `first_name` varchar(255) DEFAULT NULL,
  `last_name` varchar(255) DEFAULT NULL,
  `contact_number` varchar(20) DEFAULT NULL,
  `about_me` text DEFAULT NULL,
  `img` varchar(200) NOT NULL,
  `academic_rank` varchar(100) DEFAULT NULL,
  `specialization` varchar(150) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- إرجاع أو استيراد بيانات الجدول `users`
--

INSERT INTO `users` (`id`, `username`, `role`, `first_name`, `last_name`, `contact_number`, `about_me`, `img`, `academic_rank`, `specialization`) VALUES
(26, 'Archiving', 'admin', 'Archiving', 'Website', NULL, NULL, 'user.jpeg', NULL, NULL),
(28, 'shahad', 'student', 'Shahad', 'mohmed', NULL, NULL, 'user.jpeg', NULL, NULL),
(37, 'ahmad', 'supervisor', 'Ahmad', 'TEST', NULL, NULL, 'user.jpeg', NULL, NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `chatbot`
--
ALTER TABLE `chatbot`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `login`
--
ALTER TABLE `login`
  ADD KEY `id_User` (`user_id`);

--
-- Indexes for table `notifications`
--
ALTER TABLE `notifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `project_id` (`project_id`);

--
-- Indexes for table `projects`
--
ALTER TABLE `projects`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `chatbot`
--
ALTER TABLE `chatbot`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `notifications`
--
ALTER TABLE `notifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `projects`
--
ALTER TABLE `projects`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=39;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=38;

--
-- قيود الجداول المُلقاة.
--

--
-- قيود الجداول `login`
--
ALTER TABLE `login`
  ADD CONSTRAINT `id_User` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`);

--
-- قيود الجداول `notifications`
--
ALTER TABLE `notifications`
  ADD CONSTRAINT `notifications_ibfk_1` FOREIGN KEY (`project_id`) REFERENCES `projects` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
