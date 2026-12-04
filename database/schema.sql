-- =====================================================================
-- Online Examination and Quiz Management System
-- Course: CIS324 Web Engineering Semester Project
-- Normalized Relational Database Schema (MySQL 5.7+ / 8.0+)
-- =====================================================================

CREATE DATABASE IF NOT EXISTS `online_exam_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `online_exam_db`;

-- Drop existing tables to ensure a clean slate if re-imported
SET FOREIGN_KEY_CHECKS = 0;
DROP TABLE IF EXISTS `password_resets`;
DROP TABLE IF EXISTS `result_details`;
DROP TABLE IF EXISTS `results`;
DROP TABLE IF EXISTS `questions`;
DROP TABLE IF EXISTS `quizzes`;
DROP TABLE IF EXISTS `users`;
SET FOREIGN_KEY_CHECKS = 1;

-- --------------------------------------------------------
-- Table 1: Users (Entity for Authentication & Role-Based Access)
-- --------------------------------------------------------
CREATE TABLE `users` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `name` VARCHAR(100) NOT NULL,
    `email` VARCHAR(120) NOT NULL UNIQUE,
    `password` VARCHAR(255) NOT NULL,
    `role` ENUM('admin', 'student') NOT NULL DEFAULT 'student',
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 2: Quizzes (Entity 1 for CRUD Operations)
-- --------------------------------------------------------
CREATE TABLE `quizzes` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `title` VARCHAR(180) NOT NULL,
    `category` VARCHAR(80) DEFAULT 'Web Engineering',
    `description` TEXT NULL,
    `duration_minutes` INT NOT NULL DEFAULT 10,
    `difficulty` ENUM('Beginner', 'Intermediate', 'Advanced') DEFAULT 'Intermediate',
    `pass_percentage` DECIMAL(5,2) NOT NULL DEFAULT 50.00,
    `negative_marking` DECIMAL(3,2) NOT NULL DEFAULT 0.00,
    `is_active` TINYINT(1) NOT NULL DEFAULT 1,
    `created_by` INT NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_quiz_creator` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 3: Questions (Entity 2 for CRUD Operations)
-- --------------------------------------------------------
CREATE TABLE `questions` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `quiz_id` INT NOT NULL,
    `question_text` TEXT NOT NULL,
    `option_a` VARCHAR(255) NOT NULL,
    `option_b` VARCHAR(255) NOT NULL,
    `option_c` VARCHAR(255) NOT NULL,
    `option_d` VARCHAR(255) NOT NULL,
    `correct_option` ENUM('A', 'B', 'C', 'D') NOT NULL,
    `marks` INT NOT NULL DEFAULT 1,
    `explanation` TEXT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_question_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 4: Results (Entity for Recording Exam Submissions)
-- --------------------------------------------------------
CREATE TABLE `results` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `user_id` INT NOT NULL,
    `student_name` VARCHAR(255) NOT NULL DEFAULT '',
    `quiz_id` INT NOT NULL,
    `total_questions` INT NOT NULL DEFAULT 0,
    `correct_answers` INT NOT NULL DEFAULT 0,
    `incorrect_answers` INT NOT NULL DEFAULT 0,
    `unanswered_count` INT NOT NULL DEFAULT 0,
    `score_percentage` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `negative_marks_deducted` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `earned_marks` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `total_marks` DECIMAL(5,2) NOT NULL DEFAULT 0.00,
    `status` ENUM('Passed', 'Failed') NOT NULL DEFAULT 'Failed',
    `time_taken_seconds` INT NOT NULL DEFAULT 0,
    `certificate_id` VARCHAR(32) NULL UNIQUE,
    `attempted_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT `fk_result_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_result_quiz` FOREIGN KEY (`quiz_id`) REFERENCES `quizzes` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 5: Result Details (Audit & Question-level Answers)
-- --------------------------------------------------------
CREATE TABLE `result_details` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `result_id` INT NOT NULL,
    `student_id` INT NOT NULL DEFAULT 0,
    `question_id` INT NOT NULL,
    `selected_option` ENUM('A', 'B', 'C', 'D') NULL,
    `is_correct` TINYINT(1) NOT NULL DEFAULT 0,
    CONSTRAINT `fk_detail_result` FOREIGN KEY (`result_id`) REFERENCES `results` (`id`) ON DELETE CASCADE,
    CONSTRAINT `fk_detail_question` FOREIGN KEY (`question_id`) REFERENCES `questions` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table 6: Password Resets (Verification Code & Expiry)
-- --------------------------------------------------------
CREATE TABLE IF NOT EXISTS `password_resets` (
    `id` INT AUTO_INCREMENT PRIMARY KEY,
    `email` VARCHAR(120) NOT NULL,
    `code` VARCHAR(10) NOT NULL,
    `expires_at` DATETIME NOT NULL,
    `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    INDEX (`email`),
    INDEX (`code`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Seed Data for Testing and Evaluation
-- Passwords are hashed using PHP password_hash('...', PASSWORD_BCRYPT)
-- Admin Password:   Admin@123
-- Student Password: Student@123
-- --------------------------------------------------------
INSERT INTO `users` (`id`, `name`, `email`, `password`, `role`) VALUES
(1, 'Course Instructor (Admin)', 'admin@smartqi.com', '$2y$10$5JsCNNxeRHlOvu.5gIHE5.eXWRdOwu5/mCs3kC/.euYtAMI0G6j8C', 'admin'),
(2, 'Demo Student', 'student@smartqi.com', '$2y$10$yB/tK8DTB.yi2Oc7o7J8k.YawMtS/kiIHrxAkmIZ4.WxxO4kD0MRu', 'student');

-- Sample Quizzes
INSERT INTO `quizzes` (`id`, `title`, `category`, `description`, `duration_minutes`, `difficulty`, `pass_percentage`, `is_active`, `created_by`) VALUES
(1, 'Web Engineering & Architecture Fundamentals', 'Web Engineering', 'Test your knowledge on HTTP protocol, client-server lifecycle, PHP sessions, and relational database concepts.', 5, 'Intermediate', 50.00, 1, 1),
(2, 'Web Application Security & MVC Architecture', 'Cybersecurity', 'Evaluate understanding of SQL Injection, XSS, password hashing, and MVC separation of concerns.', 10, 'Advanced', 60.00, 1, 1),
(3, 'Modern JavaScript (ES6+) & Asynchronous Fetch API', 'Front-End Development', 'Assess your mastery of Promises, async/await, Fetch API JSON communication, Closures, and DOM Event Delegation.', 8, 'Intermediate', 60.00, 1, 1),
(4, 'Database Systems & SQL Optimization', 'Database Systems', 'Comprehensive quiz on relational schema design, indexing strategies, transactions (ACID), and query performance.', 12, 'Advanced', 65.00, 1, 1);

-- Sample Questions for Quiz 1
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`) VALUES
(1, 1, 'Which PHP superglobal is used to collect data submitted via an HTTP POST request?', '$_GET', '$_POST', '$_REQUEST_POST', '$_SERVER_POST', 'B', 1),
(2, 1, 'Which HTTP status code indicates a successful server response?', '200 OK', '301 Moved Permanently', '404 Not Found', '500 Internal Server Error', 'A', 1),
(3, 1, 'Which mechanism is best suited to prevent SQL Injection when querying MySQL with PHP?', 'mysqli_escape_string()', 'htmlspecialchars()', 'Prepared Statements with Parameter Binding', 'urlencode()', 'C', 1),
(4, 1, 'What is the default duration for a PHP session cookie if not explicitly configured with lifetime?', 'Until the browser is closed', '24 hours', '30 days', 'Permanent', 'A', 1),
(5, 1, 'Which of the following is an asynchronous browser-to-server data communication technique?', 'Synchronous HTML forms', 'JavaScript Fetch API (AJAX)', 'Static Hyperlink navigation', 'Meta refresh tags', 'B', 1);

-- Sample Questions for Quiz 2
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`) VALUES
(6, 2, 'In the MVC pattern, which component is responsible for querying and updating database records?', 'View', 'Controller', 'Model', 'Router', 'C', 1),
(7, 2, 'Which PHP function securely hashes a user password using modern bcrypt algorithm?', 'md5()', 'sha1()', 'base64_encode()', 'password_hash()', 'D', 1),
(8, 2, 'To mitigate Cross-Site Scripting (XSS), which function should be applied to user data before rendering in HTML?', 'addslashes()', 'htmlspecialchars()', 'stripslashes()', 'rawurlencode()', 'B', 1),
(9, 2, 'Which security measure prevents session fixation attacks upon successful login?', 'session_start()', 'session_regenerate_id(true)', 'session_unset()', 'setcookie()', 'B', 1),
(10, 2, 'What does setting the "HttpOnly" flag on a session cookie accomplish?', 'Prevents transmission over HTTP', 'Prevents client-side JavaScript from accessing document.cookie', 'Encrypts the cookie contents', 'Forces session timeout in 10 minutes', 'B', 1);

-- Sample Questions for Quiz 3
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`) VALUES
(11, 3, 'What does the JavaScript Fetch API return when invoked?', 'A synchronous XMLHttpRequest object', 'A Promise that resolves with a Response object', 'A parsed JSON object directly', 'An HTML Document fragment', 'B', 1),
(12, 3, 'Which JavaScript operator creates a shallow copy of an object or array in ES6?', 'Spread operator (...)', 'Rest operator (...)', 'Object.assign() only', 'Double colon operator (::)', 'A', 1),
(13, 3, 'How does JavaScript handle asynchronous single-threaded execution under the hood?', 'Multithreading OS kernel threads', 'Event Loop with Call Stack and Task Queues', 'Synchronous blocking I/O', 'Web Worker multiprocessing by default', 'B', 1),
(14, 3, 'Which HTTP method should be specified in fetch() when submitting JSON data to create a new resource?', 'GET', 'POST', 'HEAD', 'OPTIONS', 'B', 1),
(15, 3, 'What is the purpose of the async/await syntax in modern JavaScript?', 'Makes JavaScript run in background threads', 'Syntactic sugar over Promises for cleaner asynchronous code', 'Replaces all standard callback functions with loops', 'Enables direct database communication from the browser', 'B', 1);

-- Sample Questions for Quiz 4
INSERT INTO `questions` (`id`, `quiz_id`, `question_text`, `option_a`, `option_b`, `option_c`, `option_d`, `correct_option`, `marks`) VALUES
(16, 4, 'In relational database design, what does Third Normal Form (3NF) strictly eliminate?', 'Partial functional dependencies on composite keys', 'Transitive functional dependencies on non-key attributes', 'Repeating multi-valued groups', 'Primary key uniqueness constraints', 'B', 1),
(17, 4, 'Which ACID property guarantees that all database operations in a transaction succeed together or all rollback on failure?', 'Atomicity', 'Consistency', 'Isolation', 'Durability', 'A', 1),
(18, 4, 'What type of MySQL index significantly speeds up equality and range queries on foreign key columns?', 'Full-Text Index', 'B-Tree Index', 'Spatial Index', 'Hash Index only', 'B', 1),
(19, 4, 'What occurs when an ON DELETE CASCADE clause is triggered on a foreign key relationship?', 'The parent record cannot be deleted', 'Child records referencing the deleted parent are automatically removed', 'The child record foreign keys are converted to NULL', 'An exception is thrown prohibiting database updates', 'B', 1),
(20, 4, 'Which SQL clause is used to filter records after aggregation with GROUP BY?', 'WHERE', 'HAVING', 'FILTER', 'ORDER BY', 'B', 1);
