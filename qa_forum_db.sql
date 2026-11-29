-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Sep 15, 2025 at 03:16 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";
SET FOREIGN_KEY_CHECKS = 0;

DROP DATABASE IF EXISTS `qa_forum_db`;
CREATE DATABASE `qa_forum_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `qa_forum_db`;

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `qa_forum_db`
--

-- --------------------------------------------------------

--
-- Table structure for table `answers`
--

CREATE TABLE `answers` (
  `id` int(11) NOT NULL,
  `question_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `answers`
--

INSERT INTO `answers` (`id`, `question_id`, `user_id`, `content`, `created_at`) VALUES
(4, 2, 3, 'INNER JOIN is for intersection, LEFT JOIN is for all of A plus matching B.', '2025-10-25 03:00:00'),
(5, 3, 5, 'Pass a function from the parent to the child as a prop. The child then calls this function with data.', '2025-10-22 03:00:00'),
(6, 4, 2, 'A Promise represents the eventual result of an async operation.', '2025-10-21 12:00:00'),
(8, 5, 4, 'Edit `httpd-vhosts.conf` in Apache and your computer\'s `hosts` file.', '2025-10-20 05:30:00'),
(11, 7, 5, 'Prepared statements with placeholders are the best way to prevent SQL injection.', '2025-09-14 06:00:00'),
(13, 9, 2, '`git init`, `git add .`, `git commit -m \"message\"`, `git push`.', '2025-09-10 03:30:00'),
(14, 10, 3, '`var` is outdated. Use `const` by default, and `let` if you need to reassign the variable.', '2025-09-08 14:00:00'),
(17, 13, 5, '`forEach` is for iteration, `map` is for creating a new array from an existing one.', '2025-07-30 03:00:00'),
(18, 14, 2, 'Primary Key is a unique ID for a row. Foreign Key links a row to another table\'s Primary Key.', '2025-07-25 07:00:00'),
(21, 17, 4, '`element.addEventListener(\"click\", myFunction);` is the modern standard.', '2025-06-15 13:00:00'),
(22, 18, 5, '`===` checks for value and type. `==` only checks for value and can lead to bugs. Use `===`.', '2025-06-11 01:00:00'),
(24, 20, 2, 'It\'s a programming paradigm based on the concept of \"objects\".', '2025-05-20 05:30:00'),
(26, 22, 5, 'It\'s a CSS framework that provides pre-built components to speed up development.', '2025-04-10 03:00:00'),
(28, 24, 2, 'JavaScript Object Notation. It\'s a lightweight data format used for APIs.', '2025-03-20 12:00:00'),
(29, 25, 3, '`fetch(url).then(res => res.json()).then(data => console.log(data))`', '2025-03-15 08:00:00'),
(32, 28, 5, 'Use flexbox on the body and set the main content area to `flex-grow: 1`.', '2025-02-15 05:00:00'),
(34, 30, 2, 'Cookies are stored on the client, sessions on the server. Sessions are more secure.', '2025-01-25 03:30:00'),
(36, 32, 4, 'Use CSS variables and a JavaScript toggle to add a class to the body element.', '2024-12-15 04:00:00'),
(38, 34, 5, 'The website layout adapts to different screen sizes.', '2024-11-22 10:00:00'),
(39, 35, 2, 'Use `filter_var($email, FILTER_VALIDATE_EMAIL)`.', '2024-11-15 06:00:00'),
(41, 37, 4, 'Check file type on server, check size, rename the file, store outside web root.', '2024-10-25 08:00:00'),
(43, 39, 5, 'A dependency manager for PHP. Manages the libraries your project needs.', '2024-09-28 09:00:00'),
(44, 40, 2, '`$.ajax({ url: \"/api/data\", success: function(result){ ... } });`', '2024-09-20 05:00:00'),
(46, 42, 4, 'Context for simple state, Redux Toolkit or Zustand for complex global state.', '2024-08-10 04:00:00'),
(47, 43, 5, 'Use modern formats like WebP/AVIF and compression tools like Squoosh.', '2024-07-25 10:00:00'),
(49, 45, 2, 'Use JWT for stateless auth, always use HTTPS, implement rate limiting.', '2024-07-15 05:30:00'),
(51, 47, 4, 'Syntactic sugar over Promises that makes async code look synchronous.', '2024-06-20 06:00:00'),
(52, 48, 5, '`sessionStorage` is for a single session (clears on tab close). `localStorage` is persistent.', '2024-06-15 04:00:00'),
(54, 50, 2, 'Model (data), View (UI), Controller (logic). A pattern to separate concerns.', '2024-05-22 05:00:00'),
(55, 12, 1, 'ស', '2025-09-11 01:02:12'),
(56, 42, 1, 'good', '2025-09-11 01:02:32'),
(58, 7, 1, 'Prepared statements', '2025-09-11 10:40:57'),
(59, 48, 1, '` is persistent.', '2025-09-11 10:41:20');

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `title` varchar(255) NOT NULL,
  `content` text NOT NULL,
  `accepted_answer_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `user_id`, `title`, `content`, `accepted_answer_id`, `created_at`) VALUES
(2, 2, 'Difference between INNER JOIN and LEFT JOIN in SQL?', 'Can someone explain the practical difference with a simple example?', NULL, '2025-10-24 07:30:00'),
(3, 3, 'How to pass data from child to parent component in React?', 'What is the standard way to lift state up in React?', NULL, '2025-10-22 02:15:00'),
(4, 4, 'What are Promises in JavaScript?', 'I often see .then() and .catch(). How do they work?', NULL, '2025-10-21 11:00:00'),
(5, 5, 'How to set up a virtual host in XAMPP?', 'I want to use myproject.test instead of localhost/myproject. How to configure this?', NULL, '2025-10-20 04:45:00'),
(7, 2, 'How to prevent SQL Injection in PHP?', 'What are the common methods to prevent SQL injection?', NULL, '2025-09-14 05:10:00'),
(8, 3, 'Purpose of the `__construct` method in a PHP class?', 'What does the `__construct()` magic method do?', NULL, '2025-09-12 09:30:00'),
(9, 4, 'Basic Git commands for a beginner?', 'What are the basic commands to add, commit, and push?', NULL, '2025-09-10 03:00:00'),
(10, 5, 'Difference between `let`, `const`, and `var` in JavaScript?', 'What are the differences in scope and re-assignability?', NULL, '2025-09-08 13:00:00'),
(12, 2, 'What is an API and how does it work?', 'Can someone explain in simple terms what an API is?', NULL, '2025-08-02 04:20:00'),
(13, 3, 'How to loop through an array in JavaScript?', 'What are the different ways (for, forEach, map)?', NULL, '2025-07-30 02:00:00'),
(14, 4, 'What are primary keys and foreign keys?', 'How do they establish relationships between tables?', NULL, '2025-07-25 06:00:00'),
(15, 5, 'How to handle form submissions in PHP?', 'How do I access data from an HTML form using $_POST?', NULL, '2025-07-20 10:45:00'),
(17, 2, 'How to add an event listener in JavaScript?', 'I have a button and I want to run a function when clicked.', NULL, '2025-06-15 12:00:00'),
(18, 3, 'Difference between `==` and `===` in JavaScript?', 'What is the difference and which one is safer?', NULL, '2025-06-10 15:00:00'),
(19, 4, 'How to connect to MySQL using PHP PDO?', 'What is the syntax for creating a new PDO connection?', NULL, '2025-05-28 08:00:00'),
(20, 5, 'What is Object-Oriented Programming (OOP)?', 'Can someone explain Encapsulation, Inheritance, Polymorphism?', NULL, '2025-05-20 04:00:00'),
(22, 2, 'What is Bootstrap and why use it?', 'What problems does it solve?', NULL, '2025-04-10 02:30:00'),
(23, 3, 'How to center an image?', 'What is a reliable method that works in all modern browsers?', NULL, '2025-03-25 05:00:00'),
(24, 4, 'What is JSON and its primary use?', 'How is it different from a PHP array?', NULL, '2025-03-20 11:00:00'),
(25, 5, 'How to use `fetch` to get data from an API?', 'How do I use `fetch()` to get data from a URL?', NULL, '2025-03-15 07:00:00'),
(27, 2, 'What is the DOM?', 'What is the Document Object Model?', NULL, '2025-02-18 06:00:00'),
(28, 3, 'How to create a sticky footer with Flexbox?', 'I want a footer that stays at the bottom of the page.', NULL, '2025-02-15 04:00:00'),
(29, 4, 'What is \"CORS\"?', 'I am getting a Cross-Origin Resource Sharing error. What is it?', NULL, '2025-01-30 10:00:00'),
(30, 5, 'Difference between a session and a cookie?', 'What are the key differences?', NULL, '2025-01-25 02:50:00'),
(32, 2, 'How to implement a \"dark mode\" toggle?', 'What is the basic approach using CSS variables and JavaScript?', NULL, '2024-12-15 03:30:00'),
(33, 3, 'What are arrow functions in JavaScript?', 'How are they different from traditional functions?', NULL, '2024-11-28 04:00:00'),
(34, 4, 'What is \"responsive design\"?', 'What are the key principles, like media queries?', NULL, '2024-11-22 09:00:00'),
(35, 5, 'How to validate an email address in PHP?', 'What is the best way to validate an email format?', NULL, '2024-11-15 05:00:00'),
(37, 2, 'How to handle file uploads securely in PHP?', 'What are the essential security checks?', NULL, '2024-10-25 07:00:00'),
(38, 3, 'What is the purpose of an `.htaccess` file?', 'What are some common uses?', NULL, '2024-10-20 03:00:00'),
(39, 4, 'What is Composer in PHP?', 'What is it and why is it an essential tool?', NULL, '2024-09-28 08:30:00'),
(40, 5, 'How to make an AJAX call with jQuery?', 'What is the syntax for a simple GET request?', NULL, '2024-09-20 04:00:00'),
(42, 2, 'Best way to manage state in a large React application?', 'Context API, Redux, or Zustand?', NULL, '2024-08-10 03:00:00'),
(43, 3, 'How to optimize images for the web?', 'What are the best formats (WebP, AVIF)?', NULL, '2024-07-25 09:00:00'),
(44, 4, 'What is Dependency Injection in OOP?', 'How does it help in writing decoupled code?', NULL, '2024-07-20 02:00:00'),
(45, 5, 'How to secure a REST API?', 'What are best practices? (JWT, OAuth2)', NULL, '2024-07-15 04:30:00'),
(47, 2, 'How to use async/await in JavaScript?', 'How does it make async code easier to read?', NULL, '2024-06-20 05:00:00'),
(48, 3, 'Difference between `localStorage` and `sessionStorage`?', 'When should I use one over the other?', NULL, '2024-06-15 03:00:00'),
(49, 4, 'How to implement full-text search in MySQL?', 'How to use `MATCH() ... AGAINST()`?', NULL, '2024-05-30 07:00:00'),
(50, 5, 'What is MVC architecture?', 'How does Model-View-Controller work?', NULL, '2024-05-22 04:00:00'),
(51, 1, 'What CSS?', 'CSS...', NULL, '2025-09-11 10:42:16');

-- --------------------------------------------------------

--
-- Table structure for table `question_tags`
--

CREATE TABLE `question_tags` (
  `question_id` int(11) NOT NULL,
  `tag_id` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `question_tags`
--

INSERT INTO `question_tags` (`question_id`, `tag_id`) VALUES
(2, 5),
(3, 2),
(3, 7),
(4, 2),
(5, 1),
(7, 1),
(7, 9),
(8, 1),
(8, 10),
(9, 8),
(10, 2),
(12, 1),
(13, 2),
(14, 5),
(15, 1),
(15, 4),
(17, 2),
(18, 2),
(19, 1),
(19, 5),
(20, 10),
(22, 3),
(23, 3),
(24, 2),
(25, 2),
(27, 2),
(28, 3),
(29, 9),
(30, 9),
(32, 2),
(32, 3),
(33, 2),
(34, 3),
(35, 1),
(37, 1),
(37, 9),
(38, 1),
(39, 1),
(40, 2),
(42, 7),
(43, 3),
(44, 10),
(45, 9),
(47, 2),
(48, 2),
(49, 5),
(50, 6),
(51, 1);

-- --------------------------------------------------------

--
-- Table structure for table `tags`
--

CREATE TABLE `tags` (
  `id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tags`
--

INSERT INTO `tags` (`id`, `name`) VALUES
(3, 'css'),
(8, 'git'),
(4, 'html'),
(2, 'javascript'),
(6, 'laravel'),
(5, 'mysql'),
(10, 'oop'),
(1, 'php'),
(7, 'react'),
(9, 'security');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `username` varchar(50) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(255) NOT NULL,
  `reputation` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `email`, `password`, `reputation`, `created_at`) VALUES
(1, 'adminprmg', 'admin.prmg@gmail.com', '$2y$10$.PtkLInCS7UKWmkXwMQkt.Y3FfOyMGA.7Jz8tlVROVxWsR419sVcm', 0, '2025-09-11 00:57:35'),
(2, 'chan_sokha', 'sokha@demo.com', '$2y$10$y6fB3P.q2f5gH8xG2h7j8.u9j5K.p3g6d4f1G2h7j8.u9j5K.p3g6', 275, '2025-09-11 00:51:00'),
(3, 'nita_kim', 'nita@demo.com', '$2y$10$y6fB3P.q2f5gH8xG2h7j8.u9j5K.p3g6d4f1G2h7j8.u9j5K.p3g6', 80, '2025-09-11 00:51:00'),
(4, 'bunna_mao', 'bunna@demo.com', '$2y$10$y6fB3P.q2f5gH8xG2h7j8.u9j5K.p3g6d4f1G2h7j8.u9j5K.p3g6', 420, '2025-09-11 00:51:00'),
(5, 'david_chen', 'david@demo.com', '$2y$10$y6fB3P.q2f5gH8xG2h7j8.u9j5K.p3g6d4f1G2h7j8.u9j5K.p3g6', 310, '2025-09-11 00:51:00'),
(7, 'userprmg', 'user.prmg@gmail.com', '$2y$10$ZDJ0jG46i6fK3gyXZa7IouSiX8ytMzu638GU1cnLn8/vMWlCavwlG', 0, '2025-09-11 01:06:12');

-- --------------------------------------------------------

--
-- Table structure for table `votes`
--

CREATE TABLE `votes` (
  `user_id` int(11) NOT NULL,
  `post_id` int(11) NOT NULL,
  `post_type` enum('question','answer') NOT NULL,
  `vote_value` tinyint(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `votes`
--

INSERT INTO `votes` (`user_id`, `post_id`, `post_type`, `vote_value`) VALUES
(1, 2, 'question', -1),
(1, 55, 'answer', -1),
(2, 1, 'question', 1),
(2, 1, 'answer', 1),
(2, 6, 'question', 1),
(3, 1, 'question', 1),
(3, 2, 'question', -1),
(3, 7, 'answer', 1),
(4, 1, 'question', 1),
(4, 2, 'answer', 1),
(4, 5, 'question', 1),
(4, 8, 'question', 1),
(5, 3, 'question', 1),
(5, 4, 'answer', 1),
(5, 9, 'question', 1);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `answers`
--
ALTER TABLE `answers`
  ADD PRIMARY KEY (`id`),
  ADD KEY `question_id` (`question_id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `question_tags`
--
ALTER TABLE `question_tags`
  ADD PRIMARY KEY (`question_id`,`tag_id`),
  ADD KEY `tag_id` (`tag_id`);

--
-- Indexes for table `tags`
--
ALTER TABLE `tags`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `votes`
--
ALTER TABLE `votes`
  ADD PRIMARY KEY (`user_id`,`post_id`,`post_type`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `answers`
--
ALTER TABLE `answers`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=52;

--
-- AUTO_INCREMENT for table `tags`
--
ALTER TABLE `tags`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `answers`
--
ALTER TABLE `answers`
  ADD CONSTRAINT `answers_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `answers_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `questions`
--
ALTER TABLE `questions`
  ADD CONSTRAINT `questions_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `question_tags`
--
ALTER TABLE `question_tags`
  ADD CONSTRAINT `question_tags_ibfk_1` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `question_tags_ibfk_2` FOREIGN KEY (`tag_id`) REFERENCES `tags` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `votes`
--
ALTER TABLE `votes`
  ADD CONSTRAINT `votes_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
