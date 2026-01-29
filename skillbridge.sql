-- phpMyAdmin SQL Dump
-- version 5.1.1deb5ubuntu1
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 26, 2026 at 01:19 PM
-- Server version: 8.0.44-0ubuntu0.22.04.1
-- PHP Version: 8.2.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `skillbridge`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `author_id` int DEFAULT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'published',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin|::1', 'i:2;', 1768800031),
('laravel-cache-admin|::1:timer', 'i:1768800031;', 1768800031);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `update_by` int DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `description`, `update_by`, `slug`, `image_path`, `created_at`, `updated_at`, `is_active`) VALUES
(1, 'Computer Science', NULL, 1, 'computer-science', 'uploads/course-category/1768730034_The Future of Robotics.jpg', '2026-01-18 04:23:54', '2026-01-18 04:23:54', 1),
(2, 'Business', NULL, 1, 'business', 'uploads/course-category/1768730094_1694562662189.jpg', '2026-01-18 04:24:54', '2026-01-18 04:24:54', 1),
(3, 'Management', NULL, 1, 'management', 'uploads/course-category/1768730152_corporate_leadership_powerpoint_presentation_slides_slide04.jpg', '2026-01-18 04:25:52', '2026-01-18 04:25:52', 1),
(4, 'Humanities', NULL, 1, 'humanities', 'uploads/course-category/1768730215_arts education q-a.jpg', '2026-01-18 04:26:55', '2026-01-18 04:26:55', 1),
(5, 'Data Science', NULL, 1, 'data-science', 'uploads/course-category/1768730346_data-science-projects.jpg', '2026-01-18 04:29:06', '2026-01-18 04:29:06', 1),
(6, 'Artificial Intelligence', NULL, 1, 'artificial-intelligence', 'uploads/course-category/1768730374_The Future of Robotics.jpg', '2026-01-18 04:29:34', '2026-01-18 04:29:34', 1),
(7, 'Art & Design', NULL, 1, 'art-design', 'uploads/course-category/1768733108_arts education q-a.jpg', '2026-01-18 05:15:08', '2026-01-18 06:37:35', 1),
(8, 'Web Development', NULL, 1, 'web-development', 'uploads/course-category/1768733389_cross-platform-web-development-vector-57251357.jpg', '2026-01-18 05:19:49', '2026-01-18 05:19:49', 1),
(9, 'Mobile Application', NULL, 1, 'mobile-application', 'uploads/course-category/1768738255_mobile-app-development-lifecycle-steps.jpg', '2026-01-18 06:40:55', '2026-01-18 06:40:55', 1);

-- --------------------------------------------------------

--
-- Table structure for table `contact_us`
--

CREATE TABLE `contact_us` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `courses`
--

CREATE TABLE `courses` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` int DEFAULT NULL,
  `instructor_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(8,2) NOT NULL DEFAULT '0.00',
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `lessons_count` int NOT NULL DEFAULT '0',
  `students_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `update_by` int DEFAULT NULL,
  `language` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `courses`
--

INSERT INTO `courses` (`id`, `category_id`, `instructor_id`, `title`, `slug`, `description`, `price`, `thumbnail`, `lessons_count`, `students_count`, `created_at`, `updated_at`, `update_by`, `language`) VALUES
(1, 8, NULL, 'HTML & CSS Fundamentals', 'html-css-fundamentals', 'Learn the building blocks of the web by creating structured and responsive websites using HTML5 and CSS3. This course helps you design clean layouts, modern pages, and mobile-friendly interfaces from scratch.', '1000.00', 'uploads/courses/1768733644_ca1ea804473ff7c647d772fecc2055a3.jpg', 0, 0, '2026-01-18 05:24:04', '2026-01-18 05:24:04', 1, 'en'),
(2, 8, NULL, 'JavaScript Development', 'javascript-development', 'Understand the core concepts of JavaScript to make websites interactive and dynamic. Learn variables, functions, DOM manipulation, and events to bring your web pages to life.', '2000.00', 'uploads/courses/1768733817_COLOURBOX58582422.jpg', 0, 0, '2026-01-18 05:26:57', '2026-01-18 05:26:57', 1, 'en'),
(3, 8, NULL, 'Frontend Web Development', 'frontend-web-development', 'Master frontend technologies and frameworks to build modern user interfaces. This course focuses on UI components, state handling, and creating smooth user experiences using popular frontend tools', '500.00', 'uploads/courses/1768733861_1_D_23xbycDJugeWoKJDiD7Q.png', 0, 0, '2026-01-18 05:27:41', '2026-01-18 05:27:41', 1, 'en'),
(4, 8, NULL, 'Backend Web Development', 'backend-web-development', 'Learn how server-side applications work by building secure and scalable backend systems. Understand databases, APIs, authentication, and server logic used in real-world web applications.', '1000.00', 'uploads/courses/1768734065_developer-doing-backend-development-illustration-svg-download-png-12735945.jpg', 0, 0, '2026-01-18 05:31:05', '2026-01-18 05:31:05', 1, 'en'),
(5, 8, NULL, 'Full Stack Web Development', 'full-stack-web-development', 'Become a complete web developer by learning both frontend and backend development. This course covers everything from designing user interfaces to managing databases and deploying full-fledged web applications.', '19999.00', 'uploads/courses/1768734141_laravel-development-trends-that-businesses-will-be-focusing-on-in-2024.jpg', 0, 0, '2026-01-18 05:32:21', '2026-01-18 05:32:21', 1, 'en'),
(6, 8, NULL, 'Laravel Web Development', 'laravel-web-development', 'Build powerful and secure web applications using the Laravel framework. Learn MVC architecture, routing, authentication, and database management to develop professional PHP-based projects.', '9999.00', 'uploads/courses/1768734180_1_x0z8NpGi9KGNfNRJilG7Bw.jpg', 0, 0, '2026-01-18 05:33:00', '2026-01-18 05:33:00', 1, 'en'),
(7, 8, NULL, 'React Web Development', 'react-web-development', 'Create fast and interactive single-page applications using React. Learn components, hooks, state management, and modern frontend practices to build scalable web applications.', '1000.00', 'uploads/courses/1768734224_hire-react-developers-with-expert-advice-20240912110548859.jpg', 0, 0, '2026-01-18 05:33:44', '2026-01-18 06:10:52', 1, NULL),
(8, 7, NULL, 'Graphic Design Masterclass', 'graphic-design-masterclass', 'Learn professional graphic design using Adobe Photoshop, Illustrator, and InDesign. This course covers branding, typography, color theory, and real-world design projects.', '1499.00', 'uploads/courses/1768736746_20-1.jpg', 0, 0, '2026-01-18 06:15:46', '2026-01-18 06:15:46', 1, NULL),
(9, 7, NULL, 'Photography & Photo Editing', 'photography-photo-editing', 'Learn photography fundamentals and advanced photo editing techniques using Lightroom and Photoshop. Covers composition, lighting, and professional editing workflows.', '1499.00', 'uploads/courses/1768736829_AdobeStock_171821711.jpeg', 0, 0, '2026-01-18 06:17:09', '2026-01-18 06:17:09', 1, 'en'),
(10, 6, NULL, 'Artificial Intelligence Foundations', 'artificial-intelligence-foundations', 'Learn the core concepts of Artificial Intelligence including intelligent agents, problem solving, search algorithms, knowledge representation, and real-world AI applications. Ideal for beginners starting their AI journey.', '2999.00', 'uploads/courses/1768737001_ai-overview (1).png', 0, 0, '2026-01-18 06:20:01', '2026-01-18 06:20:01', 1, 'en'),
(11, 6, NULL, 'Machine Learning with Python', 'machine-learning-with-python', 'Master machine learning using Python. Learn supervised and unsupervised learning, regression, classification, clustering, and model evaluation using NumPy, Pandas, and Scikit-Learn.', '3999.00', 'uploads/courses/1768737075_machine-learning-python.png', 0, 0, '2026-01-18 06:21:15', '2026-01-18 06:21:15', 1, 'en');

-- --------------------------------------------------------

--
-- Table structure for table `exam_attempts`
--

CREATE TABLE `exam_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` int DEFAULT NULL,
  `exam_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `total_questions` text COLLATE utf8mb4_unicode_ci,
  `attempted_questions` text COLLATE utf8mb4_unicode_ci,
  `answers` json DEFAULT NULL,
  `total` int DEFAULT NULL,
  `attempted` int DEFAULT NULL,
  `correct` int DEFAULT NULL,
  `wrong` int DEFAULT NULL,
  `unattempted` int DEFAULT NULL,
  `accuracy` decimal(5,2) DEFAULT NULL,
  `percentage` decimal(5,2) DEFAULT NULL,
  `performance` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `exam_attempts`
--

INSERT INTO `exam_attempts` (`id`, `user_id`, `exam_id`, `course_id`, `total_questions`, `attempted_questions`, `answers`, `total`, `attempted`, `correct`, `wrong`, `unattempted`, `accuracy`, `percentage`, `performance`, `created_at`, `updated_at`) VALUES
(1, 4, 1, 1, '14', '8', '{\"1\": \"Web page ka structure banane ke liye\", \"2\": \".html\", \"3\": \"<h1>\", \"4\": \"<pre>\", \"12\": \"background-color\", \"13\": \"color-bg\", \"14\": \"color\", \"15\": \"background-color\"}', 14, 8, 5, 3, 6, '62.50', '35.71', 'Poor', NULL, NULL),
(2, 2, 1, 1, '14', '1', '{\"1\": \"Programming ke liye\"}', 14, 1, 0, 1, 13, '0.00', '0.00', 'Poor', NULL, NULL),
(3, 1, 1, 1, '14', '1', '{\"1\": \"Programming ke liye\"}', 14, 1, 0, 1, 13, '0.00', '0.00', 'Poor', NULL, NULL),
(4, 1, 1, 1, '14', '0', '[]', 14, 0, 0, 0, 14, '0.00', '0.00', 'Poor', NULL, NULL),
(5, 3, 1, 1, '14', '0', '[]', 14, 0, 0, 0, 14, '0.00', '0.00', 'Poor', NULL, NULL),
(6, 4, 1, 1, '14', '0', '[]', 14, 0, 0, 0, 14, '0.00', '0.00', 'Poor', NULL, NULL),
(7, 2, 1, 1, '14', '6', '{\"1\": \"Web page ka structure banane ke liye\", \"2\": \".html\", \"3\": \"<h1>\", \"4\": \"<p>\", \"5\": \"<image>\", \"6\": \"Computer Style Sheet\"}', 14, 6, 4, 2, 8, '66.67', '28.57', 'Poor', NULL, NULL),
(8, 4, 1, 1, '14', '6', '{\"1\": \"Web page ka structure banane ke liye\", \"2\": \".html\", \"3\": \"<h1>\", \"4\": \"<p>\", \"5\": \"<image>\", \"6\": \"Computer Style Sheet\"}', 14, 6, 4, 2, 8, '66.67', '28.57', 'Poor', NULL, NULL),
(9, 1, 1, 1, '14', '1', '{\"1\": \"Web page ka structure banane ke liye\"}', 14, 1, 1, 0, 13, '100.00', '7.14', 'Poor', NULL, NULL),
(10, 3, 1, 1, '14', '12', '{\"1\": \"Web page ka structure banane ke liye\", \"2\": \".html\", \"3\": \"<div>\", \"4\": \"<pre>\", \"5\": \"<src>\", \"6\": \"Cascading Style Sheets\", \"8\": \"Cascading Style Sheets\", \"9\": \"Cascading Style Sheets\", \"10\": \"Database connect karne ke liye\", \"11\": \"External\", \"12\": \"background-color\", \"13\": \"background-color\"}', 14, 12, 6, 6, 2, '50.00', '42.86', 'Average', NULL, NULL),
(11, 3, 1, 1, '14', '10', '{\"1\": \"Web page ka structure banane ke liye\", \"3\": \"<div>\", \"5\": \"<img/>\", \"9\": \"Creative Style System\", \"10\": \"Database connect karne ke liye\", \"11\": \"Internal\", \"12\": \"font-color\", \"13\": \"background-color\", \"14\": \"background-color\", \"15\": \"background-color\"}', 14, 10, 4, 6, 4, '40.00', '28.57', 'Poor', NULL, NULL),
(12, 1, 1, 1, '14', '14', '{\"1\": \"Web page ka structure banane ke liye\", \"2\": \".html\", \"3\": \"<h1>\", \"4\": \"<p>\", \"5\": \"<img/>\", \"6\": \"Cascading Style Sheets\", \"8\": \"Cascading Style Sheets\", \"9\": \"Cascading Style Sheets\", \"10\": \"Page ka design & styling ke liye\", \"11\": \"All of the above\", \"12\": \"color\", \"13\": \"background-color\", \"14\": \"color\", \"15\": \"background-color\"}', 14, 14, 14, 0, 0, '100.00', '100.00', 'Excellent', NULL, NULL);

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `instructors`
--

CREATE TABLE `instructors` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `designation` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `dob` text COLLATE utf8mb4_unicode_ci,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadhar_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aadhar_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_no` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `linkedin` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `salary` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `joining_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anniversary_date` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `lessons`
--

CREATE TABLE `lessons` (
  `id` bigint UNSIGNED NOT NULL,
  `course_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `content` text COLLATE utf8mb4_unicode_ci,
  `order_no` int NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int UNSIGNED NOT NULL,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_01_13_103646_create_categories_table', 2),
(5, '2026_01_13_103838_create_tests_table', 3),
(6, '2026_01_13_103959_create_questions_table', 4),
(7, '2026_01_13_104258_create_test_attempts_table', 5),
(8, '2026_01_13_104352_create_test_answers_table', 6),
(9, '2026_01_13_104642_create_options_table', 7),
(10, '2026_01_13_105104_create_test_results_table', 8),
(11, '2026_01_13_105423_create_lessons_table', 9),
(12, '2026_01_13_105713_create_courses_table', 10),
(13, '2026_01_13_105933_create_contact_us_table', 11),
(14, '2026_01_13_110041_create_blogs_table', 12),
(15, '2026_01_13_110349_create_instructors_table', 13),
(16, '2026_01_13_111149_create_navbars_table', 14),
(17, '2026_01_13_111736_create_permission_tables', 15),
(18, '2026_01_18_092407_add_image_path_in_categories', 16),
(19, '2026_01_18_093436_add_status_in_categories', 17),
(20, '2026_01_18_101205_add_language_in_courses', 18),
(21, '2026_01_18_143654_add_course_id_field_in_questions', 19),
(22, '2026_01_18_143852_add_status_field_in_questions', 20),
(23, '2026_01_26_062911_create_exam_attempts_table', 21),
(24, '2026_01_26_064317_make_user_id_nullable_in_exam_attempts', 22),
(25, '2026_01_26_121439_add_username_in_user_table', 23);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 1),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 3),
(4, 'App\\Models\\User', 4),
(4, 'App\\Models\\User', 9);

-- --------------------------------------------------------

--
-- Table structure for table `navbars`
--

CREATE TABLE `navbars` (
  `id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `parent_id` int NOT NULL DEFAULT '0',
  `position` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `options`
--

CREATE TABLE `options` (
  `id` bigint UNSIGNED NOT NULL,
  `question_id` int DEFAULT NULL,
  `option_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_correct` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `id` bigint UNSIGNED NOT NULL,
  `test_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `question` text COLLATE utf8mb4_unicode_ci,
  `answer` text COLLATE utf8mb4_unicode_ci,
  `option_a` text COLLATE utf8mb4_unicode_ci,
  `option_b` text COLLATE utf8mb4_unicode_ci,
  `option_c` text COLLATE utf8mb4_unicode_ci,
  `option_d` text COLLATE utf8mb4_unicode_ci,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `marks` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `questions`
--

INSERT INTO `questions` (`id`, `test_id`, `course_id`, `question`, `answer`, `option_a`, `option_b`, `option_c`, `option_d`, `type`, `marks`, `created_at`, `updated_at`, `is_active`) VALUES
(1, NULL, 1, 'HTML ka use kis liye hota hai?', 'Web page ka structure banane ke liye', 'Styling ke liye', 'Programming ke liye', 'Web page ka structure banane ke liye', 'Database ke liye', 'easy', 1, '2026-01-18 09:13:47', '2026-01-18 09:13:47', 1),
(2, NULL, 1, 'HTML file ka extension kya hota hai?', '.html', '.css', '.js', '.html', '.php', 'easy', 2, '2026-01-18 09:16:23', '2026-01-18 09:16:23', 1),
(3, NULL, 1, 'Heading ke liye kaunsa tag use hota hai?', '<h1>', '<p>', '<h1>', '<div>', '<span>', 'easy', 2, '2026-01-18 09:20:26', '2026-01-18 09:20:26', 1),
(4, NULL, 1, 'Paragraph likhne ke liye kaunsa tag hai?', '<p>', '<text>', '<para>', '<p>', '<pre>', 'easy', 1, '2026-01-18 09:21:15', '2026-01-18 09:21:15', 1),
(5, NULL, 1, 'Image add karne ke liye kaunsa tag use hota hai?', '<img/>', '<image>', '<img/>', '<src>', '<pic>', 'easy', 1, '2026-01-18 09:22:08', '2026-01-18 09:22:08', 1),
(6, NULL, 1, 'CSS ka full form kya hai?', 'Cascading Style Sheets', 'Color Style Sheet', 'Creative Style System', 'Cascading Style Sheets', 'Computer Style Sheet', 'easy', 1, '2026-01-18 09:23:02', '2026-01-18 09:23:02', 1),
(8, NULL, 1, 'CSS ka full form kya hai? aman', 'Cascading Style Sheets', 'Color Style Sheet', 'Creative Style System', 'Cascading Style Sheets', 'Computer Style Sheet', 'easy', 1, '2026-01-18 10:06:16', '2026-01-18 10:06:16', 1),
(9, NULL, 1, 'CSS ka full form kya hai?', 'Cascading Style Sheets', 'Color Style Sheet', 'Creative Style System', 'Cascading Style Sheets', 'Computer Style Sheet', 'easy', 1, '2026-01-18 10:06:40', '2026-01-18 10:06:40', 1),
(10, NULL, 1, 'CSS ka use kis liye hota hai?', 'Page ka design & styling ke liye', 'Page ka structure banane ke liye', 'Page ka design & styling ke liye', 'Database connect karne ke liye', 'Logic likhne ke liye', 'easy', 1, '2026-01-18 10:07:52', '2026-01-18 10:07:52', 1),
(11, NULL, 1, 'HTML me CSS add karne ka correct tarika kaunsa hai?', 'All of the above', 'Inline', 'Internal', 'External', 'All of the above', 'easy', 1, '2026-01-18 10:09:50', '2026-01-18 10:09:50', 1),
(12, NULL, 1, 'Text ka color change karne ke liye kaunsi CSS property use hoti hai?', 'color', 'text-color', 'font-color', 'color', 'background-color', 'easy', 1, '2026-01-18 10:10:55', '2026-01-18 10:10:55', 1),
(13, NULL, 1, 'Background color set karne ke liye kaunsi property hoti hai?', 'background-color', 'bg-color', 'background-color', 'color-bg', 'bg', 'easy', 1, '2026-01-18 10:11:45', '2026-01-18 10:11:45', 1),
(14, NULL, 1, 'Text ka color change karne ke liye kaunsi CSS property use hoti hai?', 'color', 'text-color', 'font-color', 'color', 'background-color', 'easy', 1, '2026-01-18 10:10:55', '2026-01-18 10:10:55', 1),
(15, NULL, 1, 'Background color set karne ke liye kaunsi property hoti hai?', 'background-color', 'bg-color', 'background-color', 'color-bg', 'bg', 'easy', 1, '2026-01-18 10:11:45', '2026-01-18 10:11:45', 1);

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'web', '2026-01-14 05:34:36', '2026-01-14 05:34:36'),
(2, 'counsellor', 'web', '2026-01-14 05:34:36', '2026-01-14 05:34:36'),
(3, 'teacher', 'web', '2026-01-14 05:34:36', '2026-01-14 05:34:36'),
(4, 'user', 'web', '2026-01-14 05:34:36', '2026-01-14 05:34:36');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('UTqmwHRdmDODIUmkeAvQMJvDnvOw7ED7spxjoOv8', NULL, '::1', 'Mozilla/5.0 (Linux; Android 6.0; Nexus 5 Build/MRA58N) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/143.0.0.0 Mobile Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRGFCNmJ3SHlQeWJMZXVjeHd0dmloNkFJWldLamJsYkJkbW9zdGFURiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mjg6Imh0dHA6Ly9sb2NhbGhvc3Qvc2tpbGxicmlkZ2UiO3M6NToicm91dGUiO3M6NDoiaG9tZSI7fX0=', 1769433450);

-- --------------------------------------------------------

--
-- Table structure for table `tests`
--

CREATE TABLE `tests` (
  `id` bigint UNSIGNED NOT NULL,
  `category_id` int DEFAULT NULL,
  `course_id` int DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int DEFAULT NULL,
  `total_marks` int DEFAULT NULL,
  `pass_marks` int DEFAULT NULL,
  `negative_marking` tinyint(1) NOT NULL DEFAULT '0',
  `negative_marks` double NOT NULL DEFAULT '0',
  `is_paid` tinyint(1) NOT NULL DEFAULT '0',
  `price` decimal(8,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_answers`
--

CREATE TABLE `test_answers` (
  `id` bigint UNSIGNED NOT NULL,
  `test_attempt_id` int DEFAULT NULL,
  `question_id` int DEFAULT NULL,
  `option_id` int DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_attempts`
--

CREATE TABLE `test_attempts` (
  `id` bigint UNSIGNED NOT NULL,
  `test_id` int DEFAULT NULL,
  `user_id` int DEFAULT NULL,
  `started_at` timestamp NULL DEFAULT NULL,
  `submitted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `test_results`
--

CREATE TABLE `test_results` (
  `id` bigint UNSIGNED NOT NULL,
  `test_attempt_id` int DEFAULT NULL,
  `total_marks` int DEFAULT NULL,
  `obtained_marks` int NOT NULL,
  `is_pass` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temp_password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `temp_password`, `username`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$SKmhSxSkrlCG4/eAbkGpyeY6aNrDGoicFfFhQKDyyww367aTrvC.y', NULL, '2026-01-14 05:34:36', '2026-01-14 05:34:36'),
(2, 'Counsellor User', 'counsellor@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$rZaL6V50fobVQfrXKJVHAe1lsg5s4Gy7hhtZCFexgt36lvd5xjGh6', NULL, '2026-01-14 05:34:37', '2026-01-14 05:34:37'),
(3, 'Digital Marketing User', 'teacher@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$DHd9sEL4yjwkI2RpARg85uOYVtEBDcV2ObiVxzfVHvX8/L7v7Xpna', NULL, '2026-01-14 05:34:37', '2026-01-14 05:34:37'),
(4, 'Aman User', 'aman@gmail.com', NULL, NULL, NULL, NULL, '$2y$12$E3i680gP5p6LQGJ8F3DBOOqtdbzzbEYEgvT7PnYwwnUoO6pIm8.pC', NULL, '2026-01-14 05:34:37', '2026-01-14 05:34:37'),
(9, 'web', 'web@gmail.com', NULL, '12345678', NULL, NULL, '$2y$12$IgCyuzmW0kCUpYjCpVBXRuU76ys3jGURsxEB7NHfyPEMeAuKMu0Ly', NULL, '2026-01-26 07:15:30', '2026-01-26 07:15:30');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `blogs_slug_unique` (`slug`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `categories_slug_unique` (`slug`);

--
-- Indexes for table `contact_us`
--
ALTER TABLE `contact_us`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `courses`
--
ALTER TABLE `courses`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `courses_slug_unique` (`slug`);

--
-- Indexes for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  ADD PRIMARY KEY (`id`),
  ADD KEY `exam_attempts_user_id_exam_id_course_id_index` (`user_id`,`exam_id`,`course_id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `instructors`
--
ALTER TABLE `instructors`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `job_batches`
--
ALTER TABLE `job_batches`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `lessons`
--
ALTER TABLE `lessons`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  ADD KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  ADD KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`);

--
-- Indexes for table `navbars`
--
ALTER TABLE `navbars`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `options`
--
ALTER TABLE `options`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `questions`
--
ALTER TABLE `questions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD PRIMARY KEY (`permission_id`,`role_id`),
  ADD KEY `role_has_permissions_role_id_foreign` (`role_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `tests`
--
ALTER TABLE `tests`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_answers`
--
ALTER TABLE `test_answers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_attempts`
--
ALTER TABLE `test_attempts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `test_results`
--
ALTER TABLE `test_results`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `contact_us`
--
ALTER TABLE `contact_us`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `courses`
--
ALTER TABLE `courses`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `exam_attempts`
--
ALTER TABLE `exam_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `instructors`
--
ALTER TABLE `instructors`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `lessons`
--
ALTER TABLE `lessons`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=26;

--
-- AUTO_INCREMENT for table `navbars`
--
ALTER TABLE `navbars`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `options`
--
ALTER TABLE `options`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `questions`
--
ALTER TABLE `questions`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `tests`
--
ALTER TABLE `tests`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_answers`
--
ALTER TABLE `test_answers`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_attempts`
--
ALTER TABLE `test_attempts`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `test_results`
--
ALTER TABLE `test_results`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `model_has_permissions`
--
ALTER TABLE `model_has_permissions`
  ADD CONSTRAINT `model_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `model_has_roles`
--
ALTER TABLE `model_has_roles`
  ADD CONSTRAINT `model_has_roles_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `role_has_permissions`
--
ALTER TABLE `role_has_permissions`
  ADD CONSTRAINT `role_has_permissions_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_has_permissions_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
