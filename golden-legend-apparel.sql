-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 29, 2026 at 09:54 AM
-- Server version: 10.4.32-MariaDB
-- PHP Version: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `golden-legend-apparel`
--

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brands`
--

CREATE TABLE `brands` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `logo` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `brands`
--

INSERT INTO `brands` (`id`, `name`, `slug`, `logo`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Golden Legend Apparel (GLA)', 'gla-brand-shirt', 'brands/0rD4l10yzYDun36vjPp4hCOJFnOj5I41cE92apse.jpg', 'inactive', '2026-11-26 11:27:59', '2026-11-26 11:27:59'),
(2, 'Golden Legend Apparel (GLA)', 'gla-brand-shirt', 'brands/NeDgzIT5DbG0UnWFBONvXhu47k4ctUHCpWQGHIKU.jpg', 'active', '2026-11-27 00:05:48', '2026-11-27 00:05:48');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `parent_id` bigint(20) UNSIGNED DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `name`, `slug`, `parent_id`, `image`, `created_at`, `updated_at`) VALUES
(1, 'Men\'s Outerwear', 'mens-outerwear', 2, 'categories/A6g2nDM2OR4zUn4Iev1YrK3w2U8oLrEXfRkgYynU.jpg', '2026-11-26 11:25:45', '2026-11-26 11:25:45'),
(2, 'Men\'s Outerwear', 'mens-outerwear', 2, 'categories/hJa0cTmtwuymf4ulUo6bVgzyqLJvHQ9VKOrYVJU4.jpg', '2026-11-27 00:05:15', '2026-11-27 00:05:15'),
(3, 'Men\'s Shoe', 'mens-shoe', 3, 'categories/2xKrn4YQj4X8MxrZOEheJ9H7muEM7Ksso5ODoxlV.jpg', '2026-11-27 00:19:43', '2026-11-27 00:19:43');

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) UNSIGNED NOT NULL,
  `reserved_at` int(10) UNSIGNED DEFAULT NULL,
  `available_at` int(10) UNSIGNED NOT NULL,
  `created_at` int(10) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `job_batches`
--

CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `migrations`
--

CREATE TABLE `migrations` (
  `id` int(10) UNSIGNED NOT NULL,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2026_09_16_080841_create_categories_table', 1),
(5, '2026_09_16_080920_create_brands_table', 1),
(6, '2026_09_16_080948_create_products_table', 1),
(7, '2026_09_16_081017_create_product_variants_table', 1),
(8, '2026_09_16_081052_create_orders_table', 1),
(9, '2026_09_16_081216_create_order_items_table', 1),
(10, '2026_09_16_081250_create_payments_table', 1),
(11, '2026_09_16_081313_create_shipping_addresses_table', 1),
(12, '2026_09_16_081332_create_blogs_table', 1),
(13, '2026_11_20_025853_add_role_to_users_table', 1),
(14, '2026_11_27_023753_add_profile_fields_to_users_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `order_number` varchar(255) NOT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `shipping_address` text DEFAULT NULL,
  `payment_method` varchar(255) DEFAULT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` varchar(255) NOT NULL DEFAULT 'Pending',
  `note` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `recipient_name`, `phone`, `shipping_address`, `payment_method`, `total_amount`, `status`, `note`, `created_at`, `updated_at`) VALUES
(1, 1, 'GLA-ORD-6B087DBCD2E20', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Shipped', NULL, '2026-11-26 12:13:08', '2026-11-26 12:13:08'),
(2, 1, 'GLA-ORD-6B087EDDA7390', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Shipped', NULL, '2026-11-26 12:17:57', '2026-11-26 12:17:57'),
(3, 1, 'GLA-ORD-6B087EE616B26', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Shipped', NULL, '2026-11-26 12:18:06', '2026-11-26 12:18:06'),
(4, 1, 'GLA-ORD-6B087F5B08ECC', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Shipped', NULL, '2026-11-26 12:20:03', '2026-11-26 12:20:03'),
(5, 1, 'GLA-ORD-6B087F667843F', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Shipped', NULL, '2026-11-26 12:20:14', '2026-11-26 12:20:14'),
(6, 1, 'GLA-ORD-6B0882527211D', 'Mee Mee Maung Aye', '+95 9 123456789', NULL, 'KBZPay / Wave Money Transfer', 0.00, 'Pending', NULL, '2026-11-26 12:32:42', '2026-11-26 12:32:42'),
(7, 4, 'GLA-ORD-6B08F8D09E483', 'WeWe', '0979797979', 'No. 123, Pyay Road, Kamayut Tsp, Yangon', 'KBZPay / Wave Money Transfer', 0.00, 'Pending', 'Size: Large (L) | Qty: 1', '2026-11-26 20:58:16', '2026-11-26 20:58:16'),
(8, 4, 'GLA-6B08FBECBC552', NULL, NULL, NULL, NULL, 70000000.00, 'pending_payment', NULL, '2026-11-26 21:11:32', '2026-11-26 21:11:32'),
(9, 4, 'GLA-6B08FD6564D10', NULL, NULL, NULL, NULL, 70000000.00, 'pending_payment', NULL, '2026-11-26 21:17:49', '2026-11-26 21:17:49'),
(10, 4, 'GLA-6B08FE3E309E7', NULL, NULL, NULL, NULL, 900000.00, 'pending_payment', NULL, '2026-11-26 21:21:26', '2026-11-26 21:21:26'),
(11, 4, 'GLA-6B08FF63A0870', NULL, NULL, NULL, NULL, 400000.00, 'pending_payment', NULL, '2026-11-26 21:26:19', '2026-11-26 21:26:19'),
(12, 1, 'GLA-ORD-6B0926E1D24C1', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 120000.00, 'Delivered', NULL, '2026-11-27 00:14:49', '2026-11-27 00:14:49'),
(13, 1, 'GLA-ORD-6B092DD6458A7', 'NoNo', '+95 9 123456789', 'No.1 Taungoo Distit', 'Cash on Delivery (COD)', 0.00, 'Pending', 'Size: Medium (M) | Qty: 1', '2026-11-27 00:44:30', '2026-11-27 00:44:30'),
(14, 1, 'GLA-ORD-6B092E1F43008', 'Yat', '+95 9 123456789', 'No. 123, Taungoo, Bago', 'Bank Transfer', 0.00, 'Pending', 'Size: Large (L) | Qty: 1', '2026-11-27 00:45:43', '2026-11-27 00:45:43'),
(15, 5, 'GLA-6B0931F5C3213', NULL, NULL, NULL, NULL, 1111000.00, 'pending_payment', NULL, '2026-11-27 01:02:05', '2026-11-27 01:02:05'),
(16, 5, 'GLA-ORD-6B09356369962', 'wwww', '+95 9 123456789', 'No. 123, Pyay Road', 'CB Pay / AYA Pay', 0.00, 'Pending', 'Size: Large (L) | Qty: 1', '2026-11-27 01:16:43', '2026-11-27 01:16:43'),
(17, 1, 'GLA-ORD-6B0937DB226E9', 'Walk-in / Customer', NULL, 'swar', 'KBZPay', 0.00, 'Delivered', NULL, '2026-11-27 01:27:15', '2026-11-27 01:27:15'),
(18, 1, 'GLA-ORD-6B0939789F3B8', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'CBPay', 110000.00, 'Delivered', NULL, '2026-11-27 01:34:08', '2026-11-27 01:34:08'),
(19, 1, 'GLA-ORD-6B0939EAD2B5E', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'CBPay', 11100000.00, 'Delivered', NULL, '2026-11-27 01:36:02', '2026-11-27 01:36:02'),
(20, 1, 'GLA-ORD-6B093A31DC638', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'COD', 41100000.00, 'Shipped', NULL, '2026-11-27 01:37:14', '2026-11-27 01:37:14'),
(21, 1, 'GLA-ORD-6B093CFE2576D', 'Walk-in / Customer', NULL, 'No. 28, Aung San Road, Taunggyi', 'KBZPay', 44100000.00, 'Confirmed', NULL, '2026-11-27 01:49:10', '2026-11-27 01:49:10'),
(22, 1, 'GLA-ORD-6B0940893CD37', 'Ma Pay', '+95 9 123456789', 'No. 123, Pyay Road, Kamayut Tsp, Yangon', 'CB Pay / AYA Pay', 0.00, 'Pending', 'Size: Large (L) | Qty: 1', '2026-11-27 02:04:17', '2026-11-27 02:04:17'),
(23, 1, 'GLA-ORD-6B0940FBC592C', 'Ma Lar', '1111', 'No.4, Taungoo', 'CBPay', 411110000.00, 'Delivered', 'Size: Large (L) | Qty: 2', '2026-11-27 02:06:12', '2026-11-27 02:09:48');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `sku` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `regular_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `sale_price` decimal(12,2) DEFAULT NULL,
  `category_id` bigint(20) UNSIGNED DEFAULT NULL,
  `brand_id` bigint(20) UNSIGNED DEFAULT NULL,
  `images` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`images`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `name`, `sku`, `description`, `regular_price`, `sale_price`, `category_id`, `brand_id`, `images`, `created_at`, `updated_at`) VALUES
(1, 'Tailored Bomber Jacket', 'GLA-JK-009', 'no', 85000.00, 90000.00, 1, 1, '[\"products\\/oBbJ0ZBCh2gROl6NnjPQUOjTOfWeE6W6YMvBV1kK.jpg\"]', '2026-11-26 11:29:44', '2026-11-26 11:29:44'),
(2, 'Tailored Bomber Jacket', 'GLA-JK-0010', 'no', 70000.00, 800000.00, NULL, NULL, '[]', '2026-11-26 11:34:42', '2026-11-26 11:34:42'),
(3, 'GLA Coat', 'GLA-CT-0011', 'please', 110000.00, 111000.00, 1, 2, '[\"products\\/7mfuoSrtg0yBOA5E4thcOpmVOCoX08n1hwsDgJ9G.jpg\"]', '2026-11-27 00:17:52', '2026-11-27 00:17:52');

-- --------------------------------------------------------

--
-- Table structure for table `product_variants`
--

CREATE TABLE `product_variants` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `product_id` bigint(20) UNSIGNED DEFAULT NULL,
  `product_sku` varchar(255) DEFAULT NULL,
  `size` varchar(255) DEFAULT NULL,
  `color` varchar(255) DEFAULT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `reserved_stock` int(11) NOT NULL DEFAULT 0,
  `in_transit_stock` int(11) NOT NULL DEFAULT 0,
  `reorder_point` int(11) NOT NULL DEFAULT 5,
  `low_stock_alert` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('rnwXid9yaxeCe6zcgZdoiGQdZRjnIJSnvn7QAqNK', 1, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36 Edg/158.0.0.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoibXJlajhUQ2dWQ1VDTkp1Y2tnMjE1RkpBZ1h2eTBFY3dMVWdtNzZTSSI7czozOiJ1cmwiO2E6MDp7fXM6OToiX3ByZXZpb3VzIjthOjI6e3M6MzoidXJsIjtzOjM0OiJodHRwOi8vbG9jYWxob3N0OjgwMDAvYWRtaW4vb3JkZXJzIjtzOjU6InJvdXRlIjtzOjE4OiJhZG1pbi5vcmRlcnMuaW5kZXgiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO30=', 1795778975);

-- --------------------------------------------------------

--
-- Table structure for table `shipping_addresses`
--

CREATE TABLE `shipping_addresses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `recipient_name` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `city` varchar(255) DEFAULT NULL,
  `township` varchar(255) DEFAULT NULL,
  `street_address` varchar(255) DEFAULT NULL,
  `postal_code` varchar(255) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `shipping_addresses`
--

INSERT INTO `shipping_addresses` (`id`, `user_id`, `recipient_name`, `phone`, `city`, `township`, `street_address`, `postal_code`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 4, 'Maung Maung', '9123456', 'Yangon', 'Yangon', 'swar, swar', '.100000', 1, '2026-11-26 20:49:18', '2026-11-26 20:49:18'),
(2, 5, 'NoNo', '091111111111', 'Yangon', 'Yangon', 'No. 28, Aung San Road, Taunggyi, No. 28, Aung San Road, Taunggyi', '.1111', 1, '2026-11-27 01:15:49', '2026-11-27 01:15:49'),
(3, 1, 'Yat', '11011', 'Yangon', 'Yangon', 'No. 28, Aung San Road, Taunggyi, No. 28, Aung San Road, Taunggyi', '.1111', 1, '2026-11-27 01:52:59', '2026-11-27 01:52:59');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'user',
  `phone` varchar(255) DEFAULT NULL,
  `preferred_style` varchar(255) DEFAULT NULL,
  `size_preference` varchar(255) DEFAULT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `role`, `phone`, `preferred_style`, `size_preference`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'GLA Admin', 'admin@gla.com', NULL, '$2y$12$JR6x16qjaQayVmFu7zZEjuCaJGzRebNsEx/GVP.p9JcInEmUt4yku', 'admin', NULL, NULL, NULL, NULL, '2026-11-19 23:04:10', '2026-11-19 23:04:10'),
(2, 'Mee Mee Maung Aye', 'member@gla.com', NULL, '$2y$12$MdIPHXBpr3bhcIfV9NTHFedODbB4LlmyZHNQK4hiqnGz39xmmD0Py', 'user', '+95 9 123456789', 'Smart Casual', 'L', NULL, '2026-11-19 23:04:10', '2026-11-19 23:04:10'),
(3, 'Me Me Maung Aye', 'mememaunga@gmail.com', NULL, '$2y$12$hQhLTHCZCNSIACDsLny9c.1DM9YIy9fSIJEN63Fo/KgqOmZL6h..K', 'user', '9123456', NULL, NULL, NULL, '2026-11-19 23:22:39', '2026-11-19 23:22:39'),
(4, 'Me Me Maung Aye', 'mmma@gmail.com', NULL, '$2y$12$vp7gNfBBN5cypKmk9N0YCuXdtolb3FUvvF7vuzesjRxln6MJnU/fK', 'user', '9123456', NULL, NULL, NULL, '2026-11-26 12:43:13', '2026-11-26 12:43:13'),
(5, 'No No', 'nn@gmain.com', NULL, '$2y$12$rywXMBaJ1ydoPSSdBuVlGOTO2HAM6VHmNM3BvoAMERMmjxfI5F/sq', 'user', '111111111111', NULL, NULL, NULL, '2026-11-27 01:00:49', '2026-11-27 01:00:49'),
(6, 'Ma Kyeet', 'kyeet@gmail.com', NULL, '$2y$12$M7/UbR32GklHDTnsCjBBUe37lctjdqlOZg7aWg4eQNgzEvjspBlEC', 'user', '1111111', NULL, NULL, NULL, '2026-11-27 02:24:07', '2026-11-27 02:24:07'),
(7, 'Kyeet Yat', 'kyeetyat@gmail.com', NULL, '$2y$12$DvvOOjTjM05zU91PxI7DpeZVpxU6PtJeP5CMDB8JDNW0GPa0FShB.', 'admin', '11117777', NULL, NULL, NULL, '2026-11-27 02:25:59', '2026-11-27 02:25:59');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `brands`
--
ALTER TABLE `brands`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cache`
--
ALTER TABLE `cache`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_expiration_index` (`expiration`);

--
-- Indexes for table `cache_locks`
--
ALTER TABLE `cache_locks`
  ADD PRIMARY KEY (`key`),
  ADD KEY `cache_locks_expiration_index` (`expiration`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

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
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `orders_order_number_unique` (`order_number`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `products_sku_unique` (`sku`);

--
-- Indexes for table `product_variants`
--
ALTER TABLE `product_variants`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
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
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `brands`
--
ALTER TABLE `brands`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `product_variants`
--
ALTER TABLE `product_variants`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `shipping_addresses`
--
ALTER TABLE `shipping_addresses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
