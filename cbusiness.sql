-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1:3306
-- Generation Time: Feb 19, 2026 at 10:41 AM
-- Server version: 8.4.7
-- PHP Version: 8.3.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `cbusiness`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

DROP TABLE IF EXISTS `blogs`;
CREATE TABLE IF NOT EXISTS `blogs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `category` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `excerpt` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` enum('draft','published') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `meta_title` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `meta_description` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `published_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blogs_slug_unique` (`slug`),
  KEY `blogs_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `thumbnail`, `category`, `excerpt`, `content`, `status`, `meta_title`, `meta_description`, `user_id`, `published_at`, `created_at`, `updated_at`) VALUES
(3, '7 Proven Strategies to Improve Your Business Growth in 2026', '7-proven-strategies-to-improve-your-business-growth-in-2026', 'blogs/A12Ire3SKRRYTAElBlvbUYEbbeg79HVFF0TJkkpM.png', NULL, 'In today’s competitive market, growing a business requires more than just good products or services. It demands smart strategy, digital presence, and strong management. Here are 7 proven ways to improve your business growth in 2026.', '<p><span style=\"color: rgb(17, 24, 39); font-size: 1.5em; font-weight: 600; font-family: inherit; display: inline !important;\">1️⃣ Strengthen Your Online Presence</span></p><p>If your business is not online, you are already behind. A professional website and active social media platforms help you reach more customers. Make sure your website is mobile-friendly and optimized for search engines.</p><h2>2️⃣ Improve Customer Experience</h2><p>Happy customers bring repeat business and referrals. Focus on:</p><ul><li>Quick response time</li><li>Clear communication</li><li>After-sales support</li><li>Personalized service</li></ul><p>Customer satisfaction builds long-term success.</p><h2>3️⃣ Use Digital Marketing Effectively</h2><p>Digital marketing is one of the most powerful tools for growth. Invest in:</p><ul><li>SEO (Search Engine Optimization)</li><li>Social Media Marketing</li><li>Google Ads</li><li>Email Marketing</li></ul><p>These strategies increase visibility and attract quality leads.</p><h2>4️⃣ Manage Finances Smartly</h2><p>Poor financial management can destroy even a profitable business. Track:</p><ul><li>Monthly expenses</li><li>Profit margins</li><li>Cash flow</li><li>Investment returns</li></ul><p>Use accounting tools and consult financial experts when needed.</p><h2>5️⃣ Train and Empower Your Team</h2><p>Your team is your biggest asset. Conduct regular training sessions to improve skills and productivity. Motivated employees contribute to faster growth.</p><h2>6️⃣ Analyze Competitors</h2><p>Study what your competitors are doing:</p><ul><li>Pricing strategies</li><li>Marketing campaigns</li><li>Customer engagement</li></ul><p>Learn from their strengths and improve where they lack.</p><h2>7️⃣ Strategic Planning</h2><p>Every successful business follows a clear strategy. Set:</p><ul><li>Short-term goals</li><li>Long-term vision</li><li>Action plans</li></ul><p>Review progress monthly and adjust your strategy accordingly.</p><h3>🚀 Final Thoughts</h3><p>Business growth is not accidental—it is strategic. With proper planning, strong marketing, and efficient management, your business can achieve sustainable success.</p>', 'published', NULL, NULL, 6, '2026-02-19 04:47:48', '2026-02-19 04:47:48', '2026-02-19 04:47:48'),
(4, '10 Powerful Ways to Increase Business Profitability', '10-powerful-ways-to-increase-business-profitability', 'blogs/qJz3DuX3AQBXw8qpEwK4LBP2yKhU3VBWf5R6kBcx.jpg', NULL, 'Every business owner wants higher profits, but increasing profitability requires smart planning, cost control, and effective execution. Profit growth doesn’t always mean increasing prices — it means improving efficiency and strategy.', '<h2>1️⃣ Focus on High-Margin Products or Services</h2><p>Identify which products or services generate the highest profit margins. Promote and prioritize them in your marketing campaigns.</p><h2>2️⃣ Reduce Unnecessary Expenses</h2><p>Audit your monthly expenses and eliminate wasteful spending. Small savings in operations can significantly impact annual profits.</p><h2>3️⃣ Improve Operational Efficiency</h2><p>Streamline processes using technology and automation. Efficient operations reduce time, errors, and labor costs.</p><h2>4️⃣ Strengthen Customer Retention</h2><p>It costs more to acquire a new customer than to retain an existing one. Offer loyalty programs, follow-ups, and personalized communication to keep customers coming back.</p><h2>5️⃣ Upsell and Cross-Sell Strategically</h2><p>Train your team to recommend complementary products or premium upgrades. This increases average transaction value.</p><h2>6️⃣ Optimize Pricing Strategy</h2><p>Analyze market demand, competitor pricing, and customer perception before setting prices. Even a small price adjustment can improve profitability.</p><h2>7️⃣ Invest in Digital Marketing</h2><p>Online marketing generates measurable results. Focus on:</p><ul><li>Search Engine Optimization (SEO)</li><li>Social media marketing</li><li>Paid advertising</li><li>Content marketing</li></ul><p>A strong online presence drives quality leads.</p><h2>8️⃣ Monitor Financial Performance Regularly</h2><p>Review profit and loss statements monthly. Track key performance indicators (KPIs) to identify areas needing improvement.</p><h2>9️⃣ Build a Skilled Team</h2><p>Well-trained employees improve productivity and customer satisfaction. Regular training increases overall performance.</p><h2>🔟 Create a Long-Term Business Strategy</h2><p>Profitability grows when there is clear direction. Set measurable goals, review progress, and adjust strategies when needed.</p><h2>🚀 Final Thoughts</h2><p>Increasing profitability is not about working harder — it’s about working smarter. Smart planning, financial discipline, and customer-focused strategies are the foundation of sustainable success</p>', 'published', NULL, NULL, 6, '2026-02-19 04:57:20', '2026-02-19 04:57:20', '2026-02-19 04:57:20');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel-cache-admin@example.com|127.0.0.1:timer', 'i:1771408171;', 1771408171),
('laravel-cache-admin@example.com|127.0.0.1', 'i:1;', 1771408171);

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE IF NOT EXISTS `contact_messages` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'unread',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `course_registrations`
--

DROP TABLE IF EXISTS `course_registrations`;
CREATE TABLE IF NOT EXISTS `course_registrations` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `mobile` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `course` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `branch` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `age_class` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `additional_info` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','contacted','joined','cancelled','waiting_list') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `reference_number` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `course_registrations_reference_number_unique` (`reference_number`)
) ENGINE=MyISAM AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `course_registrations`
--

INSERT INTO `course_registrations` (`id`, `student_name`, `mobile`, `email`, `course`, `branch`, `age_class`, `additional_info`, `status`, `reference_number`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'mathematics', 'main', '12', 'try', 'pending', 'REG-20260206-BF6EKA', '2026-02-06 06:08:04', '2026-02-06 22:38:05', '2026-02-06 22:38:05'),
(2, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'mathematics', 'main', '12', 'try', 'pending', 'REG-20260206-E6YRHS', '2026-02-06 06:09:13', '2026-02-09 22:59:08', '2026-02-09 22:59:08'),
(3, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'mathematics', 'main', '12', 'try', 'pending', 'REG-20260206-ETCZBY', '2026-02-06 06:10:25', '2026-02-06 22:38:14', '2026-02-06 22:38:14'),
(4, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'mathematics', 'main', '12', 'try', 'pending', 'REG-20260206-D7SZD5', '2026-02-06 06:11:39', '2026-02-06 22:38:18', '2026-02-06 22:38:18'),
(5, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'mathematics', 'main', '12', 're', 'pending', 'REG-20260206-RX7XRY', '2026-02-06 06:13:51', '2026-02-06 22:38:07', '2026-02-06 22:38:07'),
(6, 'Metaveos pvt ltd', '2343423423423', 'metaveostech@gmail.com', 'pgdca', 'acharya_vihar', '21', 'qewf', 'joined', 'REG-20260207-BJAQXY', '2026-02-06 22:25:52', '2026-02-06 22:36:53', '2026-02-06 22:36:53'),
(7, 'Metaveos pvt ltd', '2343423423421', 'metaveostech@gmail.com', 'tally', 'vani_vihar', '22', 'qewf', 'contacted', 'REG-20260207-WS4OSC', '2026-02-06 22:38:31', '2026-02-07 02:48:43', '2026-02-07 02:48:43'),
(8, 'Metaveos pvt ltd', '2343423423423', 'metaveostech@gmail.com', 'pgdca', 'acharya_vihar', '21', 'qewf', 'cancelled', 'REG-20260207-YAM1SZ', '2026-02-07 02:50:20', '2026-02-09 22:59:06', '2026-02-09 22:59:06'),
(9, 'Metaveos pvt ltd', '2343423423423', 'metaveostech@gmail.com', 'spoken_english', 'acharya_vihar', '21', 'qewf', 'joined', 'REG-20260207-3Q4U8P', '2026-02-07 02:50:24', '2026-02-09 22:59:03', '2026-02-09 22:59:03'),
(10, 'Metaveos pvt ltd', '2343423423423', 'metavweostech@gmail.com', 'pgdca', 'vani_vihar', '21', 'ftgy', 'pending', 'REG-20260207-IIKD9N', '2026-02-07 02:52:02', '2026-02-09 22:59:01', '2026-02-09 22:59:01'),
(11, 'new', '2343423423423', 'new@fdh', 'pgdca', 'vani_vihar', '21', 'hyju', 'contacted', 'REG-20260207-5EFE8L', '2026-02-07 03:08:51', '2026-02-09 22:58:55', '2026-02-09 22:58:55'),
(12, 'khursid khan', '32434545452333', 'khursid.lealava@gmail.com', 'pgdca', 'NALCO', '12', 'rfge', 'waiting_list', 'REG-20260210-XR9FXI', '2026-02-09 22:36:54', '2026-02-09 22:58:50', '2026-02-09 22:58:50'),
(13, 'khursid khan', '32434545452322', 'khursid.lealava@gmail.com', 'tally', 'Nayapalli', '12', 'tr', 'pending', 'REG-20260210-1TX6DN', '2026-02-09 22:39:51', '2026-02-09 22:58:47', '2026-02-09 22:58:47'),
(14, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'web_dev', 'Rasulgarh', '12', 'dftr', 'pending', 'REG-20260210-VAXOFW', '2026-02-09 22:48:43', '2026-02-09 22:58:43', '2026-02-09 22:58:43'),
(15, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'pgdca', 'vani_vihar', '12', 'gth', 'pending', 'REG-20260210-QU0KZ2', '2026-01-31 23:22:21', '2026-02-19 00:26:33', '2026-02-19 00:26:33'),
(16, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'tally', 'Rasulgarh', '12', 'wre', 'pending', 'REG-20260210-4W7MRI', '2026-02-09 23:27:46', '2026-02-19 00:26:31', '2026-02-19 00:26:31'),
(17, 'khursid khan', '324345454523', 'khursid.lealava@gmail.com', 'pgdca', 'Rasulgarh', '12', 'frgsdf', 'pending', 'REG-20260210-NL0FJ8', '2026-02-09 23:29:09', '2026-02-19 00:26:29', '2026-02-19 00:26:29'),
(18, 'khursid khan', '324345', 'khursid.lealava@gmail.com', 'spoken_english', 'vani_vihar', '12', 'wetgf', 'pending', 'REG-20260210-RKGHYJ', '2026-02-09 23:30:17', '2026-02-19 00:26:27', '2026-02-19 00:26:27'),
(19, 'krushna', '1478523698', 'krushna@gmail.com', 'pgdca', 'Rasulgarh', '22', 'resdgfvdvg', 'pending', 'REG-20260210-X3RX0V', '2026-02-10 02:13:27', '2026-02-19 00:26:25', '2026-02-19 00:26:25');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `galleries`
--

DROP TABLE IF EXISTS `galleries`;
CREATE TABLE IF NOT EXISTS `galleries` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `image_path` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `user_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `galleries_user_id_foreign` (`user_id`)
) ENGINE=MyISAM AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_02_06_081805_create_galleries_table', 2),
(5, '2026_02_06_085158_create_contact_messages_table', 3),
(6, '2026_02_06_111228_create_course_registrations_table', 4),
(7, '2026_02_19_072249_create_service_requests_table', 5),
(8, '2026_02_19_091603_create_blogs_table', 6);

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `service_requests`
--

DROP TABLE IF EXISTS `service_requests`;
CREATE TABLE IF NOT EXISTS `service_requests` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `first_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` enum('pending','in_review','resolved') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=MyISAM AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `service_requests`
--

INSERT INTO `service_requests` (`id`, `first_name`, `last_name`, `email`, `phone`, `service`, `message`, `status`, `created_at`, `updated_at`) VALUES
(3, 'get consult', 'khan', 'khursid.lealava@gmail.com', '11111111133333', 'Business Analysis', 'wqedqwwre', 'pending', '2026-02-19 04:17:24', '2026-02-19 04:17:24'),
(4, 'khursid', 'khan', 'khursid.lealava@gmail.com', '4tgqret', 'Business Analysis', 'erfrg', 'pending', '2026-02-19 04:18:41', '2026-02-19 04:18:41'),
(5, 'khursid', 'khan', 'khursid.lealava@gmail.com', '1111111111', 'Strategic Planning', '21`', 'pending', '2026-02-19 04:22:04', '2026-02-19 04:22:04');

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ObsCjqixAvJrMFW7Cnr0aIpbgZtJMqNUFE7RC4pC', 6, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiWVZIQVlrZ05IY3M2MURpdlZqbjFDNnByMWp4NVJPbGpoOHBva29BSCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6Njt9', 1771497606),
('NndodfXDXmMW3I0r6o9Ob2cqiKssOKiROu8uttE3', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/144.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiSnFrWVYzNVdtWHlKTTdET0N5dFpVMlZOUUp0Smx5OTZJN3hQVG83ciI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzk6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9idXNpbmVzcy1hbmFseXNpcyI7czo1OiJyb3V0ZSI7czoyNjoic2VydmljZXMuYnVzaW5lc3MtYW5hbHlzaXMiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX19', 1771492211);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=MyISAM AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(6, 'admin', 'admin@gmail.com', NULL, '$2y$12$W3NEKTHSIFqVGf1sdN2pVO6lRtIrN//t8CJ45RhxkVscqkF8fob/i', NULL, '2026-02-10 06:13:55', '2026-02-10 06:13:55'),
(7, 'Metaveos pvt ltd', 'metaveostech@gmail.com', NULL, '$2y$12$oBgiECvZQZ3kIB1i34XvHehMEWRnPeHQ/9w9Y13ewX/XRwjJDouzK', NULL, '2026-02-10 22:06:11', '2026-02-10 22:06:11');
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
