-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Nov 27, 2026 at 09:58 AM
-- Server version: 10.6.28-MariaDB
-- PHP Version: 8.4.28

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `ospacinc_bajajcom`
--

-- --------------------------------------------------------

--
-- Table structure for table `admins`
--

CREATE TABLE `admins` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` longtext NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `status` enum('active','inactive') NOT NULL DEFAULT 'active'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admins`
--

INSERT INTO `admins` (`id`, `name`, `email`, `password`, `remember_token`, `created_at`, `status`) VALUES
(1, 'Superadmin', 'superadmin@gmail.com', '$2y$12$3TuWVlRliIeUugzoZA7yCObCG16KCvsF4BvNzF2drZEffnCARibXe', 'GQkNeaVAj4BwVmPGqpgnt7iVcPmKEFKGUPXqxQngrGlVHMMMoKxZturJWmSK', '2026-08-10 12:07:25', 'active'),
(2, 'Admin', 'admin@gmail.com', '$2y$12$3ggTkV9f7tcAl.ke8AK/YuAsW/fYIhT8A/c9z7.FrCR/FGlYC587u', 'rHVXZgJlnLIxOLwWqgNoGzmLuywgX7AK6c7BnMCjcC589tcjR6w8dqmn5Izp', '2026-10-22 11:24:57', 'active');

-- --------------------------------------------------------

--
-- Table structure for table `admin_permissions`
--

CREATE TABLE `admin_permissions` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_permissions`
--

INSERT INTO `admin_permissions` (`admin_id`, `permission_id`) VALUES
(2, 1),
(2, 7),
(2, 11),
(2, 14),
(2, 15),
(2, 16),
(2, 17),
(2, 19),
(2, 20),
(2, 21),
(2, 22),
(2, 23),
(2, 24),
(2, 25),
(2, 26),
(2, 30),
(2, 31),
(2, 32),
(2, 33),
(2, 37),
(2, 38),
(2, 39),
(2, 40),
(2, 44),
(2, 45),
(2, 46),
(2, 47),
(2, 48),
(2, 49),
(2, 50),
(2, 54),
(2, 55),
(2, 56),
(2, 57),
(2, 58);

-- --------------------------------------------------------

--
-- Table structure for table `admin_roles`
--

CREATE TABLE `admin_roles` (
  `admin_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `admin_roles`
--

INSERT INTO `admin_roles` (`admin_id`, `role_id`) VALUES
(1, 1),
(2, 2);

-- --------------------------------------------------------

--
-- Table structure for table `anti_banners`
--

CREATE TABLE `anti_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(50) NOT NULL DEFAULT 'website',
  `robots` varchar(100) NOT NULL DEFAULT 'index, follow',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `anti_products`
--

CREATE TABLE `anti_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_og` text NOT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `brand_banners`
--

CREATE TABLE `brand_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `heading` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(50) NOT NULL DEFAULT 'website',
  `robots` varchar(100) NOT NULL DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `session_id`, `user_id`, `product_id`, `quantity`, `created_at`, `updated_at`) VALUES
(20, '35da5110a3655f14afd3e091d35bf903', NULL, 65, 1, '2026-10-09 10:16:35', '2026-10-09 10:16:35'),
(25, '9a498671100f552f49bf22e526f2b705', NULL, 65, 2, '2026-10-10 04:05:10', '2026-10-10 04:05:16'),
(28, '08c8de6ac7512395f9a7f1c1b9f3f816', NULL, 94, 1, '2026-10-10 05:06:09', '2026-10-10 05:06:09'),
(32, '6700fde8aed0fdd357884fdd38708c45', NULL, 101, 1, '2026-10-12 05:22:29', '2026-10-12 05:22:29'),
(33, 'ce25d388ec63cf337fbb4b9cfe8ab424', NULL, 72, 8, '2026-10-12 11:49:42', '2026-10-12 11:49:49'),
(35, 'ac8e6164da2bb04fc426ee2c98079ee4', NULL, 72, 1, '2026-10-12 12:14:02', '2026-10-12 12:14:02'),
(39, '0dbe4cee82d6992b399a43ab961d1320', NULL, 72, 1, '2026-10-13 05:50:51', '2026-10-13 05:50:51'),
(40, '310cf6d3a4b2344e79f61e1fd8f94365', NULL, 72, 1, '2026-10-13 07:03:35', '2026-10-13 07:03:35'),
(41, '4462fc35c5f5ea0363cdf7dbbfa7dc53', NULL, 72, 1, '2026-10-13 08:37:34', '2026-10-13 08:37:34'),
(42, 'c97bf5394cf013b9e860ae42bf04a34a', 3, 72, 1, '2026-10-13 09:59:51', '2026-10-13 09:59:51'),
(43, '5207c9b17d8ae304772584ade1883e04', NULL, 72, 1, '2026-10-13 10:17:56', '2026-10-13 10:17:56'),
(44, '29829d8f3ab251a0412c296f18d47bfb', NULL, 72, 1, '2026-10-13 10:32:33', '2026-10-13 10:32:33'),
(46, '5098dd343c353f193cf5dfb505178aa3', NULL, 108, 1, '2026-10-13 11:11:06', '2026-10-13 11:11:17'),
(49, 'a7085f921c100e606ede4e1dd072564f', NULL, 72, 1, '2026-10-14 05:50:15', '2026-10-14 05:50:15'),
(53, 'f4321a7cb1790dd5f8fc18b71203d190', NULL, 72, 1, '2026-10-14 07:20:59', '2026-10-14 07:20:59'),
(58, 'cb195628bbf0dd8890b666852440085e', NULL, 72, 1, '2026-10-24 10:14:06', '2026-10-24 10:14:06'),
(59, '4eb05aaf54377a6cdea5eb338878f446', NULL, 72, 1, '2026-10-27 06:49:00', '2026-10-27 06:49:00'),
(60, '29f8019c383b3972a4e21df973b48fe7', NULL, 101, 1, '2026-11-04 09:23:41', '2026-11-04 09:23:41'),
(62, '7b3bffdc833e6818c8d3f762e441f8ab', NULL, 169, 1, '2026-11-12 11:55:54', '2026-11-12 11:57:00'),
(63, 'j5f1aucsg158f1ju8mojdde9kk', NULL, 66, 1, '2026-11-13 06:13:09', '2026-11-13 06:13:09'),
(65, 'pdefkoe5jgdsc4afloee5uqt8m', NULL, 66, 1, '2026-11-13 11:01:48', '2026-11-13 11:01:48'),
(66, '4sh8t12ravrd4e5d7him4to7th', NULL, 174, 1, '2026-11-14 06:18:57', '2026-11-14 06:20:01'),
(68, 'vno6vt3u7jottjvri639ujp9gr', NULL, 62, 1, '2026-11-14 11:35:01', '2026-11-14 11:35:01');

-- --------------------------------------------------------

--
-- Table structure for table `category`
--

CREATE TABLE `category` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `icon` varchar(100) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `category`
--

INSERT INTO `category` (`id`, `name`, `slug`, `icon`, `description`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Labels', 'labels', 'label', NULL, '1.jpg', 1, '2026-09-10 06:11:12', '2026-09-10 06:11:12'),
(2, 'Films', 'films', 'movie', NULL, '2.jpg', 1, '2026-09-05 09:49:02', '0000-00-00 00:00:00'),
(3, 'Tapes', 'tapes', 'inventory_2', NULL, '3.jfif', 1, '2026-09-05 09:49:49', '0000-00-00 00:00:00'),
(4, 'Foils', 'foils', 'layers', NULL, '4.jpeg', 1, '2026-09-05 09:50:31', '0000-00-00 00:00:00'),
(5, 'Machines', 'machines', 'precision_manufacturing', NULL, '5.jpg', 1, '2026-09-05 09:50:54', '0000-00-00 00:00:00'),
(6, 'Induction Sealing Wads', 'wads', 'verified', NULL, '6.jpg', 1, '2026-10-12 11:15:57', '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `certifications_memberships`
--

CREATE TABLE `certifications_memberships` (
  `id` int(10) UNSIGNED NOT NULL,
  `type` enum('certification','membership') NOT NULL DEFAULT 'certification',
  `code` varchar(100) NOT NULL,
  `name` varchar(255) NOT NULL,
  `label` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `certifications_memberships`
--

INSERT INTO `certifications_memberships` (`id`, `type`, `code`, `name`, `label`, `description`, `image`, `image_alt`, `slug`, `sort_order`, `status`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `created_at`, `updated_at`) VALUES
(1, 'certification', 'ISO 9001 : 2015', 'Quality Management System', 'Quality Management System', NULL, '1789810741_ykY8v8Ux.png', NULL, 'quality-management-system', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789810741_ykY8v8Ux.png', 'website', 'index, follow', '2026-09-19 09:38:41', '2026-09-19 09:39:01'),
(2, 'certification', 'ISO 27001 : 2022', 'Information Security Management System', 'Certified Standard', NULL, '1789810917_G6giyJ1k.png', NULL, 'information-security-management-system', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789810917_G6giyJ1k.png', 'website', 'index, follow', '2026-09-19 09:41:57', '2026-09-19 09:41:57'),
(3, 'certification', 'ISO 14001 : 2015', 'Environmental Management System', 'Certified Standard', NULL, '1789811002_uBa2BRj6.png', NULL, 'environmental-management-system', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789811002_uBa2BRj6.png', 'website', 'index, follow', '2026-09-19 09:43:22', '2026-09-19 09:43:22'),
(4, 'membership', 'ASPA', 'Authentication Solution Providers Association', NULL, NULL, '1789811068_P2z4qOy8.png', NULL, 'authentication-solution-providers-association', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789811068_P2z4qOy8.png', 'website', 'index, follow', '2026-09-19 09:44:28', '2026-09-19 09:44:28'),
(5, 'membership', 'IOTA', 'International Optical Technologies Association', NULL, NULL, '1789811097_CjHRqqXJ.png', NULL, 'international-optical-technologies-association', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789811097_CjHRqqXJ.png', 'website', 'index, follow', '2026-09-19 09:44:57', '2026-09-19 09:44:57'),
(6, 'membership', 'LMAI', 'Label Manufacturers Association Of India', NULL, NULL, '1789811143_I72AYSE7.png', NULL, 'label-manufacturers-association-of-india', 0, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789811143_I72AYSE7.png', 'website', 'index, follow', '2026-09-19 09:45:43', '2026-09-19 09:45:43');

-- --------------------------------------------------------

--
-- Table structure for table `company_detail`
--

CREATE TABLE `company_detail` (
  `id` int(10) UNSIGNED NOT NULL,
  `company_name` varchar(255) NOT NULL,
  `company_logo` varchar(500) DEFAULT NULL,
  `company_email` varchar(255) DEFAULT NULL,
  `company_order_email` varchar(255) DEFAULT NULL,
  `company_mobile` varchar(20) DEFAULT NULL,
  `company_order_mobile` varchar(20) DEFAULT NULL,
  `company_address` text DEFAULT NULL,
  `company_website` varchar(255) DEFAULT NULL,
  `email_notification` tinyint(1) NOT NULL DEFAULT 1,
  `whatsapp_notification` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `owner_name` varchar(255) DEFAULT NULL,
  `company_aadhaar` varchar(255) DEFAULT NULL,
  `company_pan` varchar(10) DEFAULT NULL,
  `company_gstin` varchar(15) DEFAULT NULL,
  `business_type` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `company_detail`
--

INSERT INTO `company_detail` (`id`, `company_name`, `company_logo`, `company_email`, `company_order_email`, `company_mobile`, `company_order_mobile`, `company_address`, `company_website`, `email_notification`, `whatsapp_notification`, `created_at`, `updated_at`, `owner_name`, `company_aadhaar`, `company_pan`, `company_gstin`, `business_type`) VALUES
(1, 'Bajaj Holographics (India) Private Limited', 'https://bajajholographics.in/image/logo/lOGO_2.png', 'sales@bajajholographics.com', 'order@bajajholographics.com', '+91 9667134561', '9667017127', 'Sohna Road Gurgaon (India)', 'https://bajajholographics.com/', 1, 1, '2026-10-10 05:12:50', '2026-11-14 05:46:08', 'Kapil Bajaj', '987878787766', 'AABCB5456F', '06AABCB5456F1ZW', 'Private Limited');

-- --------------------------------------------------------

--
-- Table structure for table `contact_enquiries`
--

CREATE TABLE `contact_enquiries` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `company` varchar(255) DEFAULT NULL,
  `enquiry_type` varchar(255) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_enquiries`
--

INSERT INTO `contact_enquiries` (`id`, `name`, `email`, `phone`, `company`, `enquiry_type`, `message`, `created_at`) VALUES
(1, 'RAj kashyap', 'anuraganand170@gmail.com', '6392514318', 'Test Data', 'Custom Holographic Solution', 'testing', '2026-09-08 10:56:42'),
(2, 'RAj kashyap', 'anuraganand170@gmail.com', '6392514318', 'Test Data', 'Custom Holographic Solution', 'testing', '2026-09-08 10:58:28'),
(3, 'RAj kashyap', 'anuraganand170@gmail.com', '6392514318', 'Test Data', 'Custom Holographic Solution', 'testing', '2026-09-08 10:58:45'),
(4, 'Dennis Himmel', 'dennishimmel@heineagroup.com', '522598573', 'Heinea group limited', 'Brand Protection', 'Hello,\r\n\r\nWe are interested in your product range and would like to receive your latest catalogue and more information about your products.\r\n\r\nWe have a project we are currently working on and would like to talk with you about it.\r\n\r\nIf you are available, we would be happy to have a short meeting on Zoom .\r\n\r\nPlease let us know a suitable time.\r\n\r\nThank you.\r\n\r\nDennis Himmel', '2026-11-05 19:33:40'),
(5, 'Raj kashyap', 'rajkashyap2025@gmail.com', '6392514318', 'testing purpose', 'Product Enquiry', 'test', '2026-11-17 09:10:01'),
(6, 'Raj kashyap', 'rajkashyap2025@gmail.com', '6392514318', 'testing purpose', 'Product Enquiry', 'test', '2026-11-17 09:35:16'),
(7, 'Hannah Melotto', 'h.melotto@melottogroup.com', '2158218810', 'Melotto Group', '', 'Hey! Do you have any use for a freelance writer? I have nearly a decade of experience and can help with pretty much any type of content, including blog posts, case studies, press releases, thought leadership, articles, and much more. I\'m currently looking for new opportunities and would love to see if you have any writing projects I could help with. You can book a time with me to chat if interested. Hoping to connect! https://calendly.com/melottogroup/30min', '2026-11-17 17:38:20'),
(8, 'Hannah Melotto', 'h.melotto@melottogroup.com', '2158218810', '', '', 'Hey! Do you have any use for a freelance writer? I have nearly a decade of experience and can help with pretty much any type of content, including blog posts, case studies, press releases, thought leadership, articles, and much more. I\'m currently looking for new opportunities and would love to see if you have any writing projects I could help with. You can book a time with me to chat if interested. Hoping to connect! https://calendly.com/melottogroup/30min', '2026-11-17 17:39:16'),
(9, 'Vasu Budheliya', 'vasu@touchmagix.com', '9537420409', 'TouchMagix Media Pvt. Ltd.', 'Product Enquiry', 'I need Colored Holographic film of Red, Gold, Violet, Blue and Silver Color and I also need Transparent Holographic film. Please contact for more details.', '2026-11-24 07:37:12');

-- --------------------------------------------------------

--
-- Table structure for table `hologram_products`
--

CREATE TABLE `hologram_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solution_page_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `badge` varchar(100) DEFAULT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `hologram_products`
--

INSERT INTO `hologram_products` (`id`, `solution_page_id`, `name`, `badge`, `small_heading`, `description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(1, 1, 'Anti-counterfeiting', 'Anti-counterfeiting', 'Anti-counterfeiting Solutions', 'Bajaj Holographics delivers advanced holographic solutions that help brands enhance product security, authenticity, and visual appeal. Counterfeiting can impact revenue, consumer trust, and brand reputation, making reliable authentication essential for businesses seeking to protect their products and maintain market credibility.\r\n\r\nAt Bajaj Holographics, we combine advanced holographic technology, innovative security features, and technical expertise to develop effective anti-counterfeiting solutions. Our multi-layered holographic solutions help brands strengthen product authentication, prevent duplication, protect consumers, and maintain the integrity of their products across diverse markets.', '1789108850_anti-counterfeiting-solutions.jpg', 'Anti-counterfeiting Solutions', NULL, NULL, NULL, NULL, 'test', 'tes', NULL, 'website', 'index, follow', 1, '2026-09-10 09:52:42', '2026-09-11 09:04:53'),
(2, 2, 'Brand Protection', 'Brand Protection Solution', 'Brand Protection Solution', 'A brand protection solution helps businesses protect their brand identity, reputation, intellectual property, and customers from counterfeiting, unauthorized sales, trademark infringement, online impersonation, and other forms of brand misuse. As businesses expand across e-commerce platforms, social media, websites, and online marketplaces, the risk of brand abuse continues to increase. A brand protection solution helps companies identify these risks, monitor potential threats, and take appropriate action to prevent misuse of their brand. It also helps maintain customer trust, reduce financial losses, and protect the company reputation in the market.\r\n\r\nThe solution monitors online platforms and distribution channels to identify the unauthorized use of brand names, logos, product images, trademarks, and copyrighted content. It helps detect counterfeit products, fake websites, fraudulent social media accounts, suspicious product listings, and unauthorized sellers. By identifying these issues at an early stage, businesses can take timely action against potential violations and ensure that their brand assets are used appropriately.', '1789109192_brand-protection-solution.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 06:46:32', '2026-10-29 12:46:58'),
(3, 3, 'Product Authentication', 'Product Authentication', 'Product Authentication', 'Product authentication is a technology-enabled solution that helps brands and customers verify whether a product is genuine or counterfeit. It provides a secure and reliable way to authenticate products throughout the supply chain, from manufacturing and distribution to the final customer.\r\n\r\nThe solution uses unique product identifiers such as QR codes, serial numbers, barcodes, NFC tags, or digitally generated authentication codes to create a unique identity for every product. Customers, distributors, retailers, and brand representatives can scan or enter the product code to instantly verify its authenticity through a secure platform.\r\n\r\nProduct authentication helps brands prevent counterfeit products from entering the market and protects customers from purchasing fake or unauthorized goods. Each authentication request can be recorded and analyzed, allowing brands to identify suspicious scanning patterns, duplicate codes, unauthorized distribution, and potential counterfeit activity.', '1789109502_product-authentication.jfif', 'Product Authentication', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 06:51:42', '2026-10-29 12:48:19'),
(4, 4, 'Packaging & Labelling', 'Packaging & Labelling Solutions', 'Packaging & Labelling Solutions', 'Packaging and labeling solutions combine physical containment and informational design to protect, present, and market products safely through the supply chain.', '1789109744_packaging-labelling-solutions.jfif', 'Packaging label Solution', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 06:55:44', '2026-09-11 06:55:44'),
(5, 5, 'Digital ', 'Digital Solution', 'Digital Solution', 'A Digital Solution is a technology-driven platform designed to help businesses **digitize processes, improve operational efficiency, enhance customer engagement, and enable secure data-driven decision-making**. It brings people, processes, products, and data together through a centralized digital ecosystem, helping organizations reduce manual work and deliver faster, smarter, and more reliable services.\r\n\r\nDigital Solutions can include web and mobile applications, cloud-based platforms, automation tools, dashboards, analytics, digital identity, product tracking, authentication, and customer engagement technologies. By replacing traditional and manual processes with automated digital workflows, businesses can improve productivity, reduce errors, and optimize operational costs.', '1789110120_digital-solution.png', 'digital solution', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 07:02:00', '2026-09-11 09:30:50');

-- --------------------------------------------------------

--
-- Table structure for table `home_banners`
--

CREATE TABLE `home_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `heading` varchar(255) NOT NULL,
  `highlight_text` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(50) NOT NULL DEFAULT 'website',
  `robots` varchar(100) NOT NULL DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `home_banners`
--

INSERT INTO `home_banners` (`id`, `small_heading`, `heading`, `highlight_text`, `description`, `banner`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(2, NULL, 'banner-1', NULL, NULL, '1793093622_6ae06ff6ee9cb_Smart-brand-protection-solutions.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1793093622_6ae06ff6ee9cb_Smart-brand-protection-solutions.png', 'website', 'index, follow', 1, '2026-09-08 05:04:53', '2026-10-27 15:03:42'),
(3, NULL, 'banner-2', NULL, NULL, '1793093575_6ae06fc7833c9_Smart Packaging, Stronger Brand.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1793093575_6ae06fc7833c9_Smart Packaging, Stronger Brand.png', 'website', 'index, follow', 1, '2026-09-08 05:06:00', '2026-10-27 15:02:55');

-- --------------------------------------------------------

--
-- Table structure for table `industries`
--

CREATE TABLE `industries` (
  `id` int(11) UNSIGNED NOT NULL,
  `name` varchar(50) DEFAULT NULL,
  `icon` varchar(20) DEFAULT NULL,
  `image` varchar(200) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `slug` varchar(50) DEFAULT NULL,
  `short_heading` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `industries`
--

INSERT INTO `industries` (`id`, `name`, `icon`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `slug`, `short_heading`, `description`, `status`, `created_at`, `updated_at`) VALUES
(4, 'Agrochemical', 'agriculture', '1789642128_6aabc59082d09_New-Industry-01 (1).jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 'agrochemical', 'Agrochemical', NULL, 1, '2026-09-17 10:48:48', '2026-09-17 10:48:48'),
(5, 'FMCG', 'shopping_basket', '1789642142_6aabc59ec845c_New-Industry-02 (1).jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 'fmcg', 'fmcg', NULL, 1, '2026-09-17 10:49:02', '2026-09-17 10:49:02'),
(6, 'Home Appliances', 'home', '1789642156_6aabc5ac9f373_New-Industry-03 (1).jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 'home-appliances', 'Home Appliances', NULL, 1, '2026-09-17 10:49:16', '2026-09-17 10:49:16'),
(7, 'Medicine and Healthcare', 'medical_services', '1789642167_6aabc5b736a2d_New-Industry-04 (1).jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 'medicine-and-healthcare', 'medical_services', NULL, 1, '2026-09-17 10:49:27', '2026-09-17 10:49:27'),
(8, 'Automotive', 'directions_car', '1789641071_6aabc16f8ed8b_New-Industry-05 (1).jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 'automotive', 'Automotive', NULL, 1, '2026-09-17 10:31:11', '2026-09-17 10:31:11');

-- --------------------------------------------------------

--
-- Table structure for table `industry_banners`
--

CREATE TABLE `industry_banners` (
  `id` int(10) UNSIGNED NOT NULL,
  `industry_id` int(10) UNSIGNED NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `industry_banners`
--

INSERT INTO `industry_banners` (`id`, `industry_id`, `heading`, `small_heading`, `description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(2, 4, 'Hologram Solution', 'For Agro chemical Industries', NULL, '1789382289_6aa7ce913f9b4_agro-chemical-banner.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:38:09', '2026-09-15 11:26:39'),
(3, 5, 'FMCG Solutions', 'Secured with Hologram Technology', NULL, '1789382507_6aa7cf6baad6b_fmcg.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:41:47', '2026-09-15 11:35:12'),
(4, 6, 'Smart Home', 'Secure choice', NULL, '1789382647_6aa7cff7e3a93_home-appliance.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:44:07', '2026-09-14 10:44:07'),
(5, 7, 'Medicine Solutions', 'Secured with hologram Solution', NULL, '1789382747_6aa7d05bbfda8_medicine.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:45:47', '2026-09-14 10:45:47'),
(6, 8, 'Automotive Solutions', 'Automotive solutions', NULL, '1789382893_6aa7d0edf1867_automotive.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:48:13', '2026-09-14 10:48:13');

-- --------------------------------------------------------

--
-- Table structure for table `industry_contents`
--

CREATE TABLE `industry_contents` (
  `id` int(10) UNSIGNED NOT NULL,
  `industry_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `industry_contents`
--

INSERT INTO `industry_contents` (`id`, `industry_id`, `name`, `heading`, `description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(1, 4, 'Agrochemical', 'Securing Agrochemical & Seed Packaging', 'Agrochemical and seed products play a critical role in modern agriculture, but counterfeit products, unauthorized refilling, diluted formulations, and tampered packaging can put farmers, crops, and trusted brands at risk. Ensuring product authenticity from the point of manufacturing to the field is essential for protecting both product performance and farmer confidence.\r\n\r\n\r\nBajaj Holographics provides advanced anti-counterfeit and authentication solutions designed specifically for agrochemical and seed packaging.', '1789383295_6aa7d27fe0227_agro-1.png', 'agro-1', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:54:55', '2026-09-14 10:54:55'),
(2, 5, 'FMCG', 'Securing FMCG Packaging', 'Counterfeiting, tampering, and duplicate packaging can put FMCG brands, products, and consumer trust at risk.\r\n\r\nBajaj Holographics provides advanced hologram and authentication solutions that help brands secure every pack, verify authenticity, and protect their reputation.\r\n\r\nFrom personal care and cosmetics to food and home-care products, we help ensure genuine products reach genuine consumers.', '1789383511_6aa7d3577cf07_fmcg-1.png', 'fmcg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 10:58:31', '2026-09-14 10:58:31'),
(3, 6, 'Home Appliances', 'Securing Home Appliances', 'Counterfeit products, duplicate branding, and unauthorized components can put home appliance brands, businesses, and consumer trust at risk.\r\n\r\nBajaj Holographics provides advanced hologram and authentication solutions that help appliance brands protect their products, verify authenticity, and strengthen brand security.\r\n\r\nFrom air conditioners and refrigerators to washing machines, microwaves, and other consumer appliances, we help ensure genuine products reach genuine consumers.', '1789383774_6aa7d45e1557e_home-appliance-1.png', 'Home-Appliance', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 11:02:54', '2026-09-14 11:02:54'),
(4, 7, 'Medicine and Healthcare', 'Securing Healthcare', 'Counterfeit medicines, unauthorized packaging, product diversion, and tampering pose serious risks to patients, pharmaceutical brands, and the healthcare supply chain.\r\n\r\nBajaj Holographics delivers advanced holographic and authentication solutions that help pharmaceutical and healthcare brands protect their products, verify authenticity, and build greater confidence at every stage of the supply chain.\r\n\r\nFrom pharmaceutical medicines and OTC products to medical devices and healthcare packaging, our solutions help brands strengthen product security and ensure genuine healthcare products reach genuine patients.', '1789384203_6aa7d60bd40b7_healthcare.png', 'healthcare', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 11:10:03', '2026-09-14 11:10:03'),
(5, 8, 'Automotive', 'Securing Automotive', 'Counterfeit automotive products, unauthorized packaging, product diversion, and tampering pose serious risks to vehicle performance, customer safety, and the automotive supply chain.\r\n\r\nBajaj Holographics delivers advanced holographic and authentication solutions that help automotive brands protect their products, verify authenticity, and build greater confidence at every stage of the supply chain.\r\n\r\nFrom engine oils and lubricants to brake fluids, coolants, filters, additives, and other automotive products, our solutions help brands strengthen product security and ensure genuine automotive products reach genuine customers.', '1789384454_6aa7d70681951_automotive-1.png', 'Automotive', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-14 11:14:14', '2026-09-14 11:14:14');

-- --------------------------------------------------------

--
-- Table structure for table `industry_offerings`
--

CREATE TABLE `industry_offerings` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `category` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `industry_offerings`
--

INSERT INTO `industry_offerings` (`id`, `industry_id`, `name`, `category`, `description`, `image`, `image_alt`, `slug`, `status`, `sort_order`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `created_at`, `updated_at`) VALUES
(1, 4, 'PACKAGING SECURITY', 'Shrink Sleeves', 'Shrink sleeves offer full-body coverage that enhances branding while delivering reliable tamper evidence for FMCG products. They conform securely to bottles, jars and irregular shapes, making interference immediately visible.', '1789386545_images-1.jfif', 'images-1', 'packaging-security', 1, 1, NULL, NULL, NULL, NULL, NULL, NULL, '1789386545_images-1.jfif', 'website', 'index, follow', '2026-09-14 11:49:05', '2026-09-14 11:49:05'),
(2, 4, 'BRAND PROTECTION', 'Product Labels', 'Product labels are engineered for high-speed production lines and diverse surfaces such as plastics, glass and laminates. They support premium printing, durability and anti-counterfeit features.', '1789386661_images-2.jfif', 'images-2', 'brand-protection', 1, 2, NULL, NULL, NULL, NULL, NULL, NULL, '1789386661_images-2.jfif', 'website', 'index, follow', '2026-09-14 11:51:01', '2026-09-14 11:51:01'),
(3, 4, 'SECURE PACKAGING', 'Lidding Foils', 'Lidding foils provide strong protective sealing for dairy, beverages, snacks, personal care and nutritional products while helping maintain freshness, hygiene and product integrity.', '1789386792_images-3.jfif', 'images-3', 'secure-packaging', 1, 3, NULL, NULL, NULL, NULL, NULL, NULL, '1789386792_images-3.jfif', 'website', 'index, follow', '2026-09-14 11:53:12', '2026-09-14 11:53:12'),
(4, 4, 'PREMIUM LABELS', 'Clear-on-clear Labels', 'Clear-on-clear labels deliver a premium no-label appearance for personal care, cosmetics, hygiene products and high-end FMCG packaging.', '1789386957_images-4.jfif', NULL, 'premium-labels', 1, 4, NULL, NULL, NULL, NULL, NULL, NULL, '1789386957_images-4.jfif', 'website', 'index, follow', '2026-09-14 11:55:57', '2026-09-14 11:55:57'),
(5, 4, 'TAMPER EVIDENCE', 'Security Tapes', 'Security tapes provide tamper-evident protection for cartons, outer boxes and shipping units during storage and transit.', '1789387129_images-5.png', NULL, 'tamper-evidence', 1, 5, NULL, NULL, NULL, NULL, NULL, NULL, '1789387129_images-5.png', 'website', 'index, follow', '2026-09-14 11:58:49', '2026-09-14 11:58:49'),
(6, 4, 'PREMIUM PACKAGING', 'Folding Cartons', 'High-quality folding cartons built for strength, shelf appeal and brand consistency, crafted with advanced technology.', '1789387277_images-6.jfif', NULL, 'premium-packaging', 1, 6, NULL, NULL, NULL, NULL, NULL, NULL, '1789387277_images-6.jfif', 'website', 'index, follow', '2026-09-14 12:01:17', '2026-09-14 12:01:17');

-- --------------------------------------------------------

--
-- Table structure for table `industry_success_stories`
--

CREATE TABLE `industry_success_stories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `industry_id` bigint(20) UNSIGNED NOT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `heading` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `stat1_value` varchar(100) DEFAULT NULL,
  `stat1_label` varchar(100) DEFAULT NULL,
  `stat2_value` varchar(100) DEFAULT NULL,
  `stat2_label` varchar(100) DEFAULT NULL,
  `client_name` varchar(255) DEFAULT NULL,
  `client_designation` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `industry_success_stories`
--

INSERT INTO `industry_success_stories` (`id`, `industry_id`, `small_heading`, `heading`, `description`, `image`, `stat1_value`, `stat1_label`, `stat2_value`, `stat2_label`, `client_name`, `client_designation`, `status`, `sort_order`, `created_at`, `updated_at`) VALUES
(1, 4, 'BRAND PROTECTION', 'Building stronger trust with authentication', 'Our customers can now verify products with confidence while we strengthen our brand protection.', '1789385255_6aa7da27f3c48_agro-4.png', '40%', NULL, '2x', NULL, NULL, NULL, 1, 0, '2026-09-14 11:27:36', '2026-10-01 11:21:19'),
(2, 4, 'SECURE PACKAGING', 'Making every product easier to trust', 'Our secure labelling solution improved product protection while maintaining a premium appearance.', '1789385446_6aa7dae6881bd_agro-3.png', '60 %', NULL, '35 %', NULL, NULL, NULL, 1, 0, '2026-09-14 11:30:46', '2026-10-01 11:03:25'),
(3, 4, 'DIGITAL AUTHENTICATION', 'Connecting products with digital trust', 'Digital authentication made verification simple, fast and much more engaging for our customers.', '1789385582_6aa7db6e3e8e2_agro-5.png', '3k', NULL, '50 k +', NULL, NULL, NULL, 1, 0, '2026-09-14 11:33:02', '2026-10-01 11:03:52'),
(4, 5, 'Personal Care', 'Protecting personal care products from counterfeiting', 'Hologram authentication helped us protect our packaging while giving customers an easy way to verify genuine products.', '1790852312_6abe3cd88ea18_fmcg-2.png', '40%', 'More Verification', '2X', 'Consumer engagement', 'FMCG Personal Care Brand', 'Brand Protection Team', 1, 0, '2026-10-01 10:58:32', '2026-10-01 11:12:19'),
(5, 5, 'Home Care', 'Making everyday products safer and more trusted', 'Our secure packaging solution added an extra layer of protection without compromising the look of our products.', '1790853074_6abe3fd2a4ec6_fmcg-2.png', '60 %', 'More Security', '35 %', 'Faster Verification', 'Leading Home Care Brand', 'Packaging & Operations Team', 1, 0, '2026-10-01 11:11:14', '2026-10-01 11:11:14'),
(6, 5, 'Food & Beverages', 'Building digital trust with every pack', 'Authentication made it easier for consumers to verify our products and strengthened confidence at every touchpoint.', '1790853445_6abe414560e00_fmcg-2.png', '3X', 'Engagement', '50K+', 'Verifications', 'Food & Beverage Brand', 'Marketing & Brand Team', 1, 0, '2026-10-01 11:17:25', '2026-10-01 11:17:25'),
(7, 8, 'Automotive Packaging', 'Building trust with secure automotive packaging', 'Our authentication solution strengthened product security and made it easier for customers to verify genuine automotive products.', '1790853937_6abe4331cbc95_automotive 1.png', '60 %', 'More Security', '35 %', 'Faster Verification', 'Automotive Product Brand', 'Packaging & Quality Team', 1, 0, '2026-10-01 11:25:37', '2026-10-01 11:25:37'),
(8, 8, 'Automotive Components', 'Strengthening confidence in every automotive product', 'Authentication technology helped us improve product verification and strengthen customer confidence throughout the automotive supply chain.', '1790854353_6abe44d18e1f4_automotive 2.png', '3X', 'Engagement', '50K+', 'Verifications', 'Automotive Brand', 'Quality & Brand Protection Team', 1, 0, '2026-10-01 11:32:33', '2026-10-01 11:32:33'),
(9, 8, 'Automotive Products', 'Protecting automotive products from counterfeiting', 'Hologram authentication added an effective layer of protection to our automotive packaging while helping customers identify genuine products with confidence.', '1790854613_6abe45d5c460b_automotive-2.png', '40%', 'More Verification', '2X', 'Customer Trust', 'Automotive Product Brand', 'Brand Protection Team', 1, 0, '2026-10-01 11:36:53', '2026-10-01 11:36:53'),
(10, 6, 'Kitchen appliances', 'Protecting kitchen appliances from counterfeiting', 'Hologram authentication helped us protect our appliance packaging while giving customers an easy way to verify genuine products.', '1790855126_6abe47d6ad5ba_home-appliance-1.png', '40%', 'More Verification', '2X', 'Customer Engagement', 'Premium Kitchen Appliance Brand', 'Brand Protection Team', 1, 0, '2026-10-01 11:45:26', '2026-10-01 12:02:54'),
(11, 6, 'Home Appiances', 'Making home appliances safer and more trusted', 'Our secure authentication solution added an extra layer of protection while helping customers identify genuine home appliances with confidence.', '1790855380_6abe48d497388_home-appliance-1 (1).png', '60%', 'More Security', '35%', 'Faster Verification', 'Leading Home Appliance Brand', 'Packaging & Operations Team', 1, 0, '2026-10-01 11:48:41', '2026-10-01 12:03:23'),
(12, 8, 'Electrical Appliances', 'Building digital trust with every appliance', 'Authentication made it easier for customers to verify genuine appliances and strengthened confidence throughout the purchase journey.', '1790855578_6abe499a730ff_home-appliance-1 (1).png', '3X', 'Engagement', '50K+', 'Verifications', 'Electrical Appliance Brand Marketing & Brand Team', 'Marketing & Brand Team', 1, 0, '2026-10-01 11:52:58', '2026-10-01 11:52:58'),
(13, 7, 'Healthcare Packaging', 'Building trust with secure healthcare packaging', 'Our authentication solution strengthened product security and made it easier for customers to verify genuine healthcare products.', '1790856025_6abe4b59decbb_healthcare.png', '60%', 'More Security', '35%', 'Faster Verification', 'Healthcare Product Brand', 'Packaging & Quality Team', 1, 0, '2026-10-01 12:00:25', '2026-10-01 12:00:25');

-- --------------------------------------------------------

--
-- Table structure for table `infrastructure_sliders`
--

CREATE TABLE `infrastructure_sliders` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `main_heading` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `robots` varchar(100) NOT NULL DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `infrastructure_sliders`
--

INSERT INTO `infrastructure_sliders` (`id`, `main_heading`, `heading`, `short_description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(3, 'Advanced Manufacturing Technology', 'Modern production systems designed to deliver consistent quality and precision.', NULL, '1788848865_6a9faae1d931b_State-of-the-art-Infrastructure-1.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1788848865_6a9faae1d931b_State-of-the-art-Infrastructure-1.webp', 'index, follow', 1, '2026-09-08 06:27:45', '2026-09-08 06:27:45'),
(4, 'High-Precision Printing', 'Precision printing capabilities for secure, high-quality product identification.', NULL, '1788848949_6a9fab350f10d_State-of-the-art-Infrastructure-2.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1788848949_6a9fab350f10d_State-of-the-art-Infrastructure-2.webp', 'index, follow', 1, '2026-09-08 06:29:09', '2026-09-08 06:29:09'),
(5, 'Holographic Production', 'Precision printing capabilities for secure, high-quality product identification.', NULL, '1788849068_6a9fabacae1a9_State-of-the-art-Infrastructure-3.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1788849068_6a9fabacae1a9_State-of-the-art-Infrastructure-3.webp', 'index, follow', 1, '2026-09-08 06:31:08', '2026-09-08 06:31:08'),
(6, 'Quality Control & Inspection', 'Advanced inspection processes ensure every product meets stringent quality standards.', NULL, '1788849176_6a9fac1842bcd_State-of-the-art-Infrastructure-6.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1788849176_6a9fac1842bcd_State-of-the-art-Infrastructure-6.webp', 'index, follow', 1, '2026-09-08 06:32:56', '2026-09-08 06:32:56');

-- --------------------------------------------------------

--
-- Table structure for table `login_attempts`
--

CREATE TABLE `login_attempts` (
  `id` int(11) NOT NULL,
  `email` varchar(255) NOT NULL,
  `failed_attempts` int(11) NOT NULL DEFAULT 0,
  `locked_until` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `login_attempts`
--

INSERT INTO `login_attempts` (`id`, `email`, `failed_attempts`, `locked_until`, `updated_at`) VALUES
(2, 'rajkashyap2025@gmail.com', 1, NULL, '2026-11-04 09:23:04'),
(4, 'admin@gmail.com', 1, NULL, '2026-11-14 06:17:39'),
(5, 'demobajajholographics@gmail.com', 1, NULL, '2026-11-14 11:33:45'),
(6, 'marketing@bajajholographics.com', 1, NULL, '2026-11-14 11:36:01'),
(7, 'anuraganand170@gmail.com', 1, NULL, '2026-11-17 06:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `order_number` varchar(50) NOT NULL,
  `total_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(10,2) DEFAULT NULL,
  `gst_amount` decimal(10,2) DEFAULT NULL,
  `delivery_fee` decimal(10,2) DEFAULT NULL,
  `payment_status` varchar(30) NOT NULL DEFAULT 'pending',
  `payment_method` varchar(100) DEFAULT NULL,
  `razorpay_payment_id` varchar(100) DEFAULT NULL,
  `razorpay_order_id` varchar(100) DEFAULT NULL,
  `razorpay_signature` varchar(255) DEFAULT NULL,
  `razorpay_qr_id` varchar(100) DEFAULT NULL,
  `paid_at` datetime DEFAULT NULL,
  `order_status` varchar(30) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `order_number`, `total_amount`, `subtotal`, `gst_amount`, `delivery_fee`, `payment_status`, `payment_method`, `razorpay_payment_id`, `razorpay_order_id`, `razorpay_signature`, `razorpay_qr_id`, `paid_at`, `order_status`, `created_at`, `updated_at`) VALUES
(1, 3, 'BH-20261008-371916', 637.82, 499.00, 89.82, 49.00, 'paid', '0', 'pay_TlNehKJzc8iWuh', 'order_TlNcyYif1ZP28W', 'd763b50208cd518883edaf980a1265c82d5cb05ba5390dbbdd6e3c6d670f3b30', NULL, '2026-10-08 10:27:04', 'confirmed', '2026-10-08 10:27:04', '0000-00-00 00:00:00'),
(2, 3, 'BH-20261008-133422', 637.82, 499.00, 89.82, 49.00, 'paid', '0', 'pay_TlNkQexGRjpcGt', 'order_TlNjudpqAi3cdz', '306d69420cda43ba7eefef506c8d9e4a024178a05e58088a98f36303f03616f1', NULL, '2026-10-08 10:32:30', 'delivered', '2026-10-08 10:32:30', '0000-00-00 00:00:00'),
(4, 3, 'BH-20261008-570627', 75.25, 25.00, 1.25, 49.00, 'paid', '0', 'pay_TlOblFtmahC9MC', 'order_TlObIHWlEreIy9', '91f08f839acb53729ec7c4da72a508400885b1e5e23c52d49e32626851db0c9f', NULL, '2026-10-08 11:23:00', 'on_the_way', '2026-10-08 11:23:00', '0000-00-00 00:00:00'),
(5, 3, 'BH-20261008-705903', 637.82, 499.00, 89.82, 49.00, 'paid', '0', 'pay_TlOs6HTiJ1kfSg', 'order_TlOrW7MUC8WVBK', '0dbd23071e8db7e82ceea2d49564153177045d3d46aed6a6a9b3fa13ebf6765e', NULL, '2026-10-08 11:38:29', 'returned', '2026-10-08 11:38:29', '0000-00-00 00:00:00'),
(6, 3, 'BH-20261008-005910', 637.82, 499.00, 89.82, 49.00, 'refund_pending', 'card', 'pay_TlP5rx2uQcL7vU', 'order_TlP5PGHVyqO5dS', '0d8f6b8efdaed5ec35ed4466fcc2d2df65409e1fae514d177749e69791f4265e', NULL, '2026-10-08 11:51:29', 'cancelled', '2026-10-08 11:51:29', '0000-00-00 00:00:00'),
(7, 1, 'BH-20261009-850076', 637.82, 499.00, 89.82, 49.00, 'paid', 'card', 'pay_TllqnXznctQbx7', 'order_TllpaNBelSYIhq', '37867baf85dfb5ecfd23d9692d887fe19614986bdcda9addde6758702c8a748a', NULL, '2026-10-09 10:07:11', 'confirmed', '2026-10-09 10:07:11', '0000-00-00 00:00:00'),
(8, 3, 'BH-20261010-306994', 637.82, 499.00, 89.82, 49.00, 'paid', 'card', 'pay_Tm4s6h6MmhUJlB', 'order_Tm4oJq18iogpqm', '21cdc35db7831acbcee9d7a51c750ccbcea7d62611127da1072e75dc130576b5', NULL, '2026-10-10 04:43:43', 'confirmed', '2026-10-10 04:43:43', '0000-00-00 00:00:00'),
(9, 3, 'BH-20261010-863573', 637.82, 499.00, 89.82, 49.00, 'paid', 'card', 'pay_Tm5s3FkUr8aF5E', 'order_Tm5rVNwaEgejho', '8e7bf582eb39022119dbcdc3a4969a31092d7863817861c48587dc32a878c6ec', NULL, '2026-10-10 05:42:17', 'on_the_way', '2026-10-10 05:42:17', '2026-10-10 09:44:07'),
(10, 3, 'BH-20261010-105980', 637.82, 499.00, 89.82, 49.00, 'paid', 'card', 'pay_Tm68b0pZIJUk2Z', 'order_Tm687xUOsI1fvT', 'ed243a8d2bdde251b229da6cf58d93ffd3352a863315932327ff457cebfedf50', NULL, '2026-10-10 05:57:54', 'confirmed', '2026-10-10 05:57:54', '0000-00-00 00:00:00'),
(11, 3, 'BH-20261010-953509', 637.82, 499.00, 89.82, 49.00, 'paid', 'card', 'pay_Tm6G1UpkcOhG69', 'order_Tm6FZFfrkF0uW6', 'e1cbbaec13dfcb5867fb26a467a208765f9307e63f81d82d4e9e2fb3c44f6bf8', NULL, '2026-10-10 06:04:57', 'confirmed', '2026-10-10 06:04:57', '0000-00-00 00:00:00'),
(12, 1, 'BH-20261012-260486', 6.25, 5.00, 0.25, 1.00, 'paid', 'upi', 'pay_Tmzmtb9m9CwCJ4', 'order_TmzmYMHyhsiiMu', '3ce3ef68315c9ee2056a6ac5bf8ad929c6f1b77010ef81dfe0ac902db2a2e509', NULL, '2026-10-12 12:24:10', 'confirmed', '2026-10-12 12:24:10', '0000-00-00 00:00:00'),
(13, 3, 'BH20261013105140277', 2.05, NULL, NULL, NULL, 'paid', NULL, 'pay_TnMkD0yaLFPksy', NULL, NULL, 'qr_TnMibNykMlmgPu', '2026-10-13 10:51:40', 'confirmed', '2026-10-13 10:51:40', '0000-00-00 00:00:00'),
(14, 3, 'BH20261014042939975', 2.05, NULL, NULL, NULL, 'paid', NULL, 'pay_Tnelbr1OJzHGop', NULL, NULL, 'qr_TnejSsCbpU38No', '2026-10-14 04:29:39', 'confirmed', '2026-10-14 04:29:39', '0000-00-00 00:00:00'),
(15, 10, 'BH20261014061241314', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_TngWMCwhFcVYLe', NULL, NULL, 'qr_TngVv1T8CSHe3Y', '2026-10-14 06:12:41', 'confirmed', '2026-10-14 06:12:41', '0000-00-00 00:00:00'),
(16, 10, 'BH20261014065009900', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_TnhAEhKX2M9Rff', NULL, NULL, 'qr_Tnh9hVx6kcQdWV', '2026-10-14 06:50:09', 'confirmed', '2026-10-14 06:50:09', '2026-11-18 16:55:33'),
(17, 10, 'BH20261014102819876', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_Tnkt56TsSzsrn5', NULL, NULL, 'qr_Tnkr5gBKsUdVnQ', '2026-10-14 10:28:19', 'confirmed', '2026-10-14 10:28:19', '0000-00-00 00:00:00'),
(18, 10, 'BH20261014113516683', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_Tnm1oJXiEG700t', NULL, NULL, 'qr_Tnm1dZopltNomK', '2026-10-14 11:35:16', 'confirmed', '2026-10-14 11:35:16', '2026-10-15 08:54:46'),
(19, 6, 'BH20261014113928921', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_Tnm6F1Nv7z3IDW', NULL, NULL, 'qr_Tnm5nF67BfNEON', '2026-10-14 11:39:28', 'confirmed', '2026-10-14 11:39:28', '0000-00-00 00:00:00'),
(20, 10, 'BH-20261015-243165', 1.05, 1.00, 0.05, 0.00, 'paid', 'upi', 'pay_To8oi87eC7HJWi', 'order_To8i99Rz8byMuf', 'a8b49c2f5b89434ad6c9ec7c8be46d572e9e8c7b9b5dc6da0dd30dac6511bdf6', NULL, '2026-10-15 15:23:03', 'confirmed', '2026-10-15 09:53:03', '2026-10-15 15:59:23');

-- --------------------------------------------------------

--
-- Table structure for table `order_addresses`
--

CREATE TABLE `order_addresses` (
  `id` int(11) NOT NULL,
  `order_id` int(11) DEFAULT NULL,
  `user_id` int(11) DEFAULT NULL,
  `session_id` varchar(255) NOT NULL,
  `name` varchar(150) NOT NULL,
  `phone` varchar(20) NOT NULL,
  `pincode` varchar(10) NOT NULL,
  `address` text NOT NULL,
  `landmark` varchar(255) DEFAULT NULL,
  `city` varchar(100) NOT NULL,
  `state` varchar(100) NOT NULL,
  `latitude` decimal(10,8) DEFAULT NULL,
  `longitude` decimal(11,8) DEFAULT NULL,
  `is_default` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_addresses`
--

INSERT INTO `order_addresses` (`id`, `order_id`, `user_id`, `session_id`, `name`, `phone`, `pincode`, `address`, `landmark`, `city`, `state`, `latitude`, `longitude`, `is_default`, `created_at`, `updated_at`) VALUES
(1, 11, 3, 'b1f51d774e09af39d713c69ccd22a064', 'Raj kashyap', '6392514318', '122018', 'Sohna Road, Sector 49', '', 'Gurgaon', 'Haryana', NULL, NULL, 1, '2026-10-06 06:29:14', '2026-10-14 04:27:00'),
(2, 1, 6, '8c70cde15dc63ad73ae481ae85271882', 'Raj kashyap', '6392514318', '122019', 'Sohna Road, Sector 49', 'spaze it park', 'Gurgaon', 'Haryana', NULL, NULL, 1, '2026-10-06 08:43:54', '2026-11-13 07:28:22'),
(3, 12, 1, '5098dd343c353f193cf5dfb505178aa3', 'Admin', '9810156578', '122018', 'Sohna Road, Sector 48', '', 'Gurgaon', 'Haryana', NULL, NULL, 1, '2026-10-09 10:04:35', '2026-10-13 11:14:49'),
(4, 20, 10, 'f81739af4216130009a413122d37107b', 'MANISHA', '8826614271', '122018', 'Sohna Road, Sector 48', 'spaze it park', 'Gurgaon', 'Haryana', NULL, NULL, 1, '2026-10-14 06:09:22', '2026-10-15 09:53:03'),
(5, 17, 10, '5ac04d8d313226682369a63fdfa2967c', 'MANISHA', '8826614271', '122018', 'Sector 49', 'spaze it park', 'Gurgaon', 'Haryana', NULL, NULL, 0, '2026-10-14 10:28:19', '2026-10-14 10:28:19'),
(6, 18, 10, '6e2c27fee500b6d0385fbf781c29bf6b', 'MANISHA', '8826614271', '122018', 'Sohna Road, Sector 48', 'spaze it park', 'Gurgaon', 'Haryana', NULL, NULL, 0, '2026-10-14 11:35:16', '2026-10-14 11:35:16'),
(7, 19, 6, '8c70cde15dc63ad73ae481ae85271882', 'Anurag Anand', '6392514318', '122018', 'Sohna Road, Sector 49', 'spaze it park', 'Gurgaon', 'Haryana', NULL, NULL, 0, '2026-10-14 11:39:28', '2026-10-14 11:39:28'),
(8, NULL, 1, 'cb195628bbf0dd8890b666852440085e', 'Shyam', '6392514319', '209876', 'test', 'test', 'delhi', 'delhi', NULL, NULL, 0, '2026-10-24 10:12:13', '2026-10-24 10:24:02');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(10) UNSIGNED NOT NULL,
  `order_id` int(10) UNSIGNED NOT NULL,
  `product_id` int(11) NOT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_image` varchar(255) DEFAULT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_image`, `quantity`, `price`, `created_at`) VALUES
(1, 1, 65, 'Polyester Lamination Film', '', 1, 499.00, '2026-10-08 10:27:04'),
(2, 2, 65, 'Polyester Lamination Film', '', 1, 499.00, '2026-10-08 10:32:30'),
(3, 4, 72, 'Die Cut Adhesive Tape', '', 1, 25.00, '2026-10-08 11:23:00'),
(4, 5, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-08 11:38:29'),
(5, 6, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-08 11:51:29'),
(6, 7, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-09 10:07:11'),
(7, 8, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-10 04:43:43'),
(8, 9, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-10 05:42:17'),
(9, 10, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-10 05:57:54'),
(10, 11, 65, 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', 1, 499.00, '2026-10-10 06:04:57'),
(11, 12, 101, 'Foam Wads', '1791633708_6aca292c0372d_foam-wads.jpg', 1, 5.00, '2026-10-12 12:24:10'),
(12, 13, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-13 10:51:40'),
(13, 14, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 04:29:39'),
(14, 15, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 06:12:41'),
(15, 16, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 06:50:09'),
(16, 17, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 10:28:19'),
(17, 18, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 11:35:16'),
(18, 19, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-14 11:39:28'),
(19, 20, 72, 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', 1, 1.00, '2026-10-15 09:53:03');

-- --------------------------------------------------------

--
-- Table structure for table `password_reset_tokens`
--

CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('admin@gmail.com', '$2y$12$2aXcLNHXRr.jnUX7MndFluq0Ref/N7cgIN3wxUoTwN/tJoqO/yuYe', '2026-11-02 14:42:42');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(100) NOT NULL,
  `label` varchar(150) NOT NULL,
  `module` varchar(100) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `label`, `module`, `created_at`, `updated_at`) VALUES
(1, 'users.view', 'View Users', 'users', '2026-10-16 09:16:59', '2026-10-16 09:16:59'),
(7, 'orders.view', 'View Orders', 'orders', '2026-10-16 09:16:59', '2026-10-16 09:16:59'),
(11, 'transactions.view', 'View Transactions', 'transactions', '2026-10-16 09:16:59', '2026-10-16 09:16:59'),
(14, 'payment-analytics.view', 'View Payment Analytics', 'payment-analytics', '2026-10-16 09:16:59', '2026-10-16 09:16:59'),
(15, 'category.view', 'View Categories', 'category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(16, 'category.create', 'Create Categories', 'category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(17, 'category.edit', 'Edit Categories', 'category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(19, 'subcategory.view', 'View Sub Categories', 'subcategory', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(20, 'subcategory.create', 'Create Sub Categories', 'subcategory', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(21, 'subcategory.edit', 'Edit Sub Categories', 'subcategory', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(22, 'subcategory.delete', 'Delete Sub Categories', 'subcategory', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(23, 'subsub_category.view', 'View Sub-Sub Categories', 'subsub_category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(24, 'subsub_category.create', 'Create Sub-Sub Categories', 'subsub_category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(25, 'subsub_category.edit', 'Edit Sub-Sub Categories', 'subsub_category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(26, 'subsub_category.delete', 'Delete Sub-Sub Categories', 'subsub_category', '2026-10-23 06:34:17', '2026-10-23 06:34:17'),
(30, 'slab.view', 'View Tax Rate Slab', 'slab', '2026-10-23 09:22:01', '2026-10-23 09:22:01'),
(31, 'slab.create', 'Create Tax Rate Slab', 'slab', '2026-10-23 09:22:01', '2026-10-23 09:22:01'),
(32, 'slab.edit', 'Edit Tax Rate Slab', 'slab', '2026-10-23 09:22:01', '2026-10-23 09:22:01'),
(33, 'slab.delete', 'Delete Tax Rate Slab', 'slab', '2026-10-23 09:22:01', '2026-10-23 09:22:01'),
(37, 'product.view', 'View Products', 'product', '2026-10-23 10:48:06', '2026-10-23 10:48:06'),
(38, 'product.create', 'Create Products', 'product', '2026-10-23 10:48:06', '2026-10-23 10:48:06'),
(39, 'product.edit', 'Edit Products', 'product', '2026-10-23 10:48:06', '2026-10-23 10:48:06'),
(40, 'product.delete', 'Delete Products', 'product', '2026-10-23 10:48:06', '2026-10-23 10:48:06'),
(44, 'home-banner.view', 'View Top Slider', 'home-banner', '2026-10-24 06:44:25', '2026-10-24 06:44:25'),
(45, 'infrastructure.view', 'View Infrastructure Slider', 'infrastructure', '2026-10-24 06:44:25', '2026-10-24 06:44:25'),
(46, 'certification.membership.view', 'View Certificate & Membership', 'certification', '2026-10-24 06:44:25', '2026-10-24 06:44:25'),
(47, 'solutions.view', 'View All Solutions', 'solutions', '2026-10-24 08:51:41', '2026-10-24 08:51:41'),
(48, 'solutions.banners.view', 'View Solutions Banner', 'solutions', '2026-10-24 08:51:41', '2026-10-24 08:51:41'),
(49, 'solutions.hologram-products.view', 'View Solutions After Slider', 'solutions', '2026-10-24 08:51:41', '2026-10-24 08:51:41'),
(50, 'solutions.products.view', 'View Solutions Products', 'solutions', '2026-10-24 08:51:41', '2026-10-24 08:51:41'),
(54, 'industries.view', 'View All Type Industry', 'industries', '2026-10-24 08:59:38', '2026-10-24 08:59:38'),
(55, 'industry.banner.view', 'View Industry Banner', 'industry', '2026-10-24 08:59:38', '2026-10-24 08:59:38'),
(56, 'industry.content.view', 'View Industry After Slider', 'industry', '2026-10-24 08:59:38', '2026-10-24 08:59:38'),
(57, 'industry.success.view', 'View Industry Success Story', 'industry', '2026-10-24 08:59:38', '2026-10-24 08:59:38'),
(58, 'industry.offering.view', 'View Industry Products & Solutions', 'industry', '2026-10-24 08:59:38', '2026-10-24 08:59:38'),
(59, 'product.approve', 'Approve Products', 'product', '2026-10-29 05:46:30', '2026-10-29 05:46:30');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(11) NOT NULL,
  `category_id` int(11) DEFAULT NULL,
  `sub_category_id` int(11) DEFAULT NULL,
  `sub_sub_category_id` int(11) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image2` varchar(255) DEFAULT NULL,
  `image3` varchar(255) DEFAULT NULL,
  `image4` varchar(255) DEFAULT NULL,
  `image5` varchar(255) DEFAULT NULL,
  `image6` varchar(255) DEFAULT NULL,
  `youtube_link` longtext DEFAULT NULL,
  `pdf` longtext DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` varchar(5) DEFAULT NULL,
  `price` float DEFAULT NULL,
  `quantity` int(11) DEFAULT NULL,
  `slab_id` int(11) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `approval_status` enum('pending','approved','rejected') NOT NULL DEFAULT 'approved'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `sub_sub_category_id`, `name`, `slug`, `description`, `image`, `image2`, `image3`, `image4`, `image5`, `image6`, `youtube_link`, `pdf`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `price`, `quantity`, `slab_id`, `created_at`, `updated_at`, `approval_status`) VALUES
(56, 4, 18, 16, 'Gold Metallic Foil', 'gold-metallic-foil', 'Gold metallic foils are ultra-thin, highly reflective decorative sheets or rolls used to add a luxurious, shimmering metallic finish to a vast array of creative and commercial projects.', '1790234534_6ab4cfa6b44d0_50mtr-Non-Laminating-Gold-Foil-Roll.jpg', NULL, '1790234534_6ab4cfa6b461e_0-01-1-hsfgolda4-aurora-original-imagsgfqepzwgjhg (2).jpg', '1790234534_6ab4cfa6b482c_01-34-scaled.jpg', NULL, NULL, NULL, NULL, 'Gold Metallic Hot Stamping Foil for decorative printing and packaging applications', 'Gold Metallic Hot Stamping Foil | Bajaj Holographics', 'Explore gold metallic hot stamping foil from Bajaj Holographics, ideal for adding a premium gold finish to printing, packaging, labels and decorative designs.', 'Gold Metallic Hot Stamping Foil, Gold Hot Stamping Foil, Metallic Foil, Gold Stamping Foil, Hot Foil Printing, Decorative Foil, Gold Transfer Foil, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=gold-metallic-foil', 'Gold Metallic Hot Stamping Foil – Bajaj Holographics', 'Give printed materials and packaging a premium gold appearance with Gold Metallic Hot Stamping Foil from Bajaj Holographics.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 09:15:16', '2026-11-18 14:45:16', 'approved'),
(57, 4, 18, 16, 'Silver Metallic Foil', 'silver-metallic-foil', 'Silver metallic foils deliver a sleek, modern, and mirror-like chrome finish that adds an instant high-end look to your projects.', '1790233872_6ab4cd10905fc_Silver-Foil-Metal-Foil.jpeg', '1790234308_6ab4cec44a63f_FOILMETBS.jpg', '1790234308_6ab4cec44a81e_highly-durable-aluminium-foils-cover-used-in-packing-foods-502.jpg', NULL, NULL, NULL, NULL, NULL, 'Silver Metallic Hot Stamping Foil with Brilliant Chrome-Like Finish for Premium Printing, Luxury Packaging and Decorative Branding', 'Silver Metallic Hot Stamping Foil | Bajaj Holographics', 'Enhance printed surfaces with Silver Metallic Hot Stamping Foil, delivering a brilliant silver finish for luxury packaging, premium labels, decorative printing and brand presentation.', 'Silver Metallic Hot Stamping Foil, Silver Hot Stamping Foil, Metallic Silver Foil, Silver Foil Stamping, Silver Transfer Foil, Hot Foil Stamping Material, Chrome Silver Stamping Foil, Decorative Metallic Foil, Silver Packaging Foil, Printing Stamping Foil, Premium Silver Foil, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=silver-metallic-foil', 'Silver Metallic Hot Stamping Foil – Bajaj Holographics', 'Create sophisticated printed finishes with Silver Metallic Hot Stamping Foil, featuring a brilliant metallic appearance for luxury cartons, labels, invitations and premium packaging.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 09:13:14', '2026-11-18 14:43:14', 'approved'),
(59, 2, 16, 17, 'Clear Holographic Adhesive Film', 'clear-holographic-adhesive-film', 'Clear holographic adhesive film (also known as a transparent holographic overlay) is a see-through, self-adhesive vinyl or BOPP layer engineered with micro-embossed diffraction patterns.', '1790236450_6ab4d7228c9c8_31t8ayblUjL._AC_UF894,1000_QL80_.jpg', '1790236450_6ab4d7228cc49_41DGOt38HGS._AC_UF1000,1000_QL80_.jpg', '1790236450_6ab4d7228cdd8_41JXkzhOEnL._SX569_.jpg', NULL, NULL, NULL, NULL, NULL, 'Clear Holographic Adhesive Film Featuring Transparent Optical Patterns with Subtle Rainbow Reflections and Decorative Effects', 'Clear Holographic Adhesive Film | Bajaj Holographics', 'Discover Clear Holographic Adhesive Film with transparent finishes and captivating rainbow reflections, ideal for premium labelling, packaging, branding and decorative applications.', 'Clear Holographic Adhesive Film, Transparent Holographic Film, Clear Holographic Sticker Film, Transparent Adhesive Film, Clear Optical Film, Self Adhesive Holographic Film, Rainbow Reflective Film, Decorative Holographic Film, Transparent Packaging Film, Holographic Label Film, Custom Holographic Adhesive Film, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=clear-holographic-adhesive-film', 'Clear Holographic Adhesive Film – Bajaj Holographics', 'Add a distinctive optical finish with Clear Holographic Adhesive Film, combining transparent appearance with eye-catching holographic reflections for creative packaging, labelling and branding.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 07:20:45', '2026-11-18 12:50:45', 'approved'),
(60, 2, 16, 17, 'Colored Holographic Adhesive Film', 'colored-holographic-adhesive-film', 'Colored holographic adhesive films are versatile, multi-tonal materials designed to create an eye-catching, light-shifting rainbow effect on various surfaces.', '1790236839_6ab4d8a701a57_67-500x500.jpg', '1790236839_6ab4d8a701d8c_68b9658911caa4bf0e040c12-teckwrap-holographic-opal-chrome.jpg', '1790236839_6ab4d8a701f61_holographic-brushed-adhesive-vinyl-roll-1-800x800.jpg', NULL, NULL, NULL, NULL, NULL, 'Colored Holographic Adhesive Film with Vibrant Rainbow Reflections and Self Adhesive Decorative Surface Finish', 'Colored Holographic Adhesive Film | Bajaj Holographics', 'Explore Colored Holographic Adhesive Film featuring vibrant shades, brilliant light reflections and adhesive convenience for creative decoration, premium packaging and customised applications.', 'Colored Holographic Adhesive Film, Colour Holographic Film, Holographic Adhesive Film, Self Adhesive Holographic Film, Coloured Reflective Film, Rainbow Adhesive Film, Decorative Adhesive Film, Iridescent Holographic Film, Holographic Packaging Film, Coloured PET Film, Custom Holographic Film, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=colored-holographic-adhesive-film', 'Colored Holographic Adhesive Film – Bajaj Holographics', 'Discover colourful holographic adhesive films with striking optical patterns, radiant reflections and versatile decorative possibilities for packaging, branding and creative projects.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 07:18:16', '2026-11-18 12:48:16', 'approved'),
(61, 2, 16, 18, 'Cold Lamination Holographic Film', 'cold-lamination-holographic-film', 'Cold lamination holographic films are transparent, pressure-sensitive protective overlays that add a light-catching rainbow or 3D effect to printed surfaces without requiring heat.', '1790238271_6ab4de3fcbfa9_Holographic-Cold-Laminating-Film-Regular-1.jpg', '1790238271_6ab4de3fcc34d_a292fee923ca8766b9ab37ed95a96d4f.jpg', '1790238271_6ab4de3fcd375_He5bf18e7ef1b4b2fa89a2f8824ddfeb3j.jpg', NULL, NULL, NULL, NULL, NULL, 'Cold Lamination Holographic Film with Pressure Sensitive Adhesive for Decorative Printing and Premium Packaging Finishes', 'Cold Lamination Holographic Film | Bajaj Holographics', 'Enhance printed surfaces with Cold Lamination Holographic Film, featuring pressure-sensitive adhesive and brilliant optical effects for premium packaging, graphics and decorative applications.', 'Cold Lamination Holographic Film, Cold Laminating Film, Pressure Sensitive Holographic Film, Self Adhesive Holographic Film, Holographic Lamination Film, Decorative Lamination Film, Holographic Printing Film, PET Holographic Film, Packaging Lamination Film, Reflective Holographic Film, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=cold-lamination-holographic-film', 'Cold Lamination Holographic Film – Bajaj Holographics', 'Discover Cold Lamination Holographic Film for smooth, adhesive-based application, brilliant holographic reflections and enhanced visual appeal across printing, graphics and packaging projects.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 06:51:50', '2026-11-18 12:21:50', 'approved'),
(62, 2, 16, 18, 'Hot Lamination Holographic Film', 'hot-lamination-holographic-film', 'Hot lamination holographic films (also known as thermal holographic films) use a heat-activated adhesive layer (typically EVA glue bonded to a BOPP or PET base) to fuse a shimmering, light-reactive pattern onto printed graphics while keeping the underlying images perfectly clear.', '1790239377_6ab4e291ecf72_a292fee923ca8766b9ab37ed95a96d4f.jpg', '1790239377_6ab4e291edbf5_He5bf18e7ef1b4b2fa89a2f8824ddfeb3j.jpg', '1790239377_6ab4e291edce2_Holographic-Cold-Laminating-Film-Regular-1.jpg', NULL, NULL, NULL, NULL, NULL, 'Hot Lamination Holographic Film with Brilliant Reflective Patterns and Heat Activated Bonding for Premium Surface Finishing', 'Hot Lamination Holographic Film | Bajaj Holographics', 'Enhance printed surfaces with Hot Lamination Holographic Film, offering heat-activated bonding, brilliant holographic patterns, and an attractive finish for premium packaging.', 'Hot Lamination Holographic Film, Hot Laminating Film, Thermal Holographic Film, Holographic Lamination Film, Heat Activated Lamination Film, PET Holographic Film, BOPP Holographic Film, Decorative Lamination Film, Holographic Packaging Film, Premium Lamination Film, Holographic Printing Film', 'https://www.bajajholographics.com/product/single-product.php?slug=hot-lamination-holographic-film', 'Hot Lamination Holographic Film – Bajaj Holographics', 'Give printed materials a premium appearance with Hot Lamination Holographic Film, combining heat-activated adhesion with eye-catching holographic designs and reflective finishes.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 06:43:52', '2026-11-18 12:13:52', 'approved'),
(63, 4, 18, 19, 'Holographic Hot Stamping Foils', 'holographic-foil', 'Holographic foils are specialized materials engineered with micro-embossed diffraction patterns that split incident light into a vibrant spectrum of shifting \"rainbow\" colors.', '1790241704_6ab4eba869621_images (4).jpg', '1790241704_6ab4eba869dd2_41JXkzhOEnL._SX569_.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'Holographic Hot Stamping Foils Featuring Brilliant Reflective Patterns for Premium Printing, Decorative Packaging and Brand Enhancement', 'Holographic Hot Stamping Foils | Bajaj Holographics', 'Discover Holographic Hot Stamping Foils with brilliant reflective patterns and eye-catching finishes, ideal for premium packaging, label printing, branding and decorative applications.', 'Holographic Hot Stamping Foils, Holographic Stamping Foil, Hot Stamping Holographic Foil, Holographic Transfer Foil, Decorative Hot Stamping Foil, Rainbow Stamping Foil, Metallic Holographic Foil, Security Holographic Foil, Packaging Stamping Foil, Printing Transfer Foil, Holographic Foil Manufacturer, Hot Foil Stamping Material, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=holographic-foil', 'Holographic Hot Stamping Foils – Bajaj Holographics', 'Elevate printed products with Holographic Hot Stamping Foils, featuring captivating optical patterns and brilliant transfer finishes for luxury packaging, labels and premium branding.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-18 09:07:23', '2026-11-18 14:37:23', 'approved'),
(64, 2, 17, 20, 'Pvc Film Roll', 'pvc-film-roll', 'Pvc Film Roll', '1790402487_6ab75fb7072ee_PVC-1.jfif', '1790402487_6ab75fb7075a0_pvc-2.jfif', NULL, NULL, NULL, NULL, NULL, NULL, 'PVC Film Roll for Industrial Packaging, Printing, Surface Finishing and Versatile Manufacturing Applications', 'PVC Film Roll | Quality PVC Film Manufacturer & Supplier', 'Explore premium PVC Film Rolls offering flexibility, durability and versatile performance for packaging, printing, lamination and various industrial applications.', 'PVC Film Roll, PVC Plastic Film Roll, Polyvinyl Chloride Film, PVC Packaging Film, Transparent PVC Film, Flexible PVC Film, Industrial PVC Film, PVC Printing Film, PVC Lamination Film, Decorative PVC Film, PVC Film Manufacturer, PVC Film Supplier India, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=pvc-film-roll', 'PVC Film Roll – Quality Industrial Film Solutions', 'Discover versatile PVC Film Rolls designed for packaging, printing, lamination and manufacturing applications, offering practical flexibility and dependable material performance.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 08:58:55', '2026-11-18 14:28:55', 'approved'),
(65, 2, 26, 21, 'Polyester Lamination Film', 'polyester-lamination-film', 'Polyester Lamination Film', '1790404112_6ab76610cafc8_lamination-polyster-flim.jpg', '1790404112_6ab76610cb435_bare flims.jpg', NULL, NULL, NULL, NULL, 'https://youtu.be/ovaqwQkKh_k?si=sch17yFf4sja64aJ', 'lamination-polyster-flim/1790404993_6ab7698151392_bajajholographic_test_holographic.pdf', 'Lamination Polyester Film for High Quality Surface Protection, Enhanced Durability and Premium Packaging Applications', 'Lamination Polyester Film | Premium PET Film Supplier', 'Explore Lamination Polyester Film offering excellent clarity, durability and surface protection for printing, flexible packaging, industrial lamination and decorative applications.', 'Lamination Polyester Film, Polyester Lamination Film, PET Lamination Film, Polyester Film Roll, PET Packaging Film, Industrial Lamination Film, Transparent Polyester Film, Flexible Packaging Film, Printing Lamination Film, Protective Polyester Film, Decorative Lamination Film, BOPET Film, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=polyester-lamination-film', 'Lamination Polyester Film – Premium PET Solutions', 'Discover durable Lamination Polyester Film designed for reliable surface protection, excellent clarity and versatile performance in printing, packaging and industrial applications.', NULL, 'website', 'index, follow', '1', 499, 10, 1, '2026-11-18 08:49:01', '2026-11-18 14:19:01', 'approved'),
(66, 2, 37, 22, 'Adhesive  Glass films', 'adhesive-films', 'Adhesive Glass films', '1790413543_6ab78ae79af13_A1.png', '1790413543_6ab78ae79b4e7_a2.png', '1790413543_6ab78ae79b654_a3.png', '1790413932_6ab78c6ce0915_b1.png', NULL, NULL, NULL, NULL, 'Adhesive Glass Films for Windows, Glass Surfaces and Privacy Protection', 'Adhesive Glass Films | Window and Glass Protection', 'Explore adhesive glass films for windows, doors and glass surfaces. Ideal for privacy, decoration, UV protection and improved glass appearance.', 'adhesive glass films, glass adhesive film, window adhesive film, self adhesive glass film, glass protection film, privacy glass film, decorative glass film, window privacy film, frosted glass film, transparent glass film, solar control window film, glass surface film', 'https://www.bajajholographics.com/product/single-product.php?slug=adhesive-films', 'Adhesive Glass Films | Window Privacy and Protection', 'Discover adhesive glass films for residential, commercial and office windows. Suitable for privacy, decoration, glass protection and window enhancement.', NULL, 'website', 'index, follow', '1', 100, 1, 1, '2026-11-17 07:21:57', '2026-11-17 12:51:57', 'approved'),
(69, 5, 40, 25, 'Sequin Punching Machine', 'sequin-punching-machine', 'Automatic sequin punching machine Model is used to punch sequins (Colored plastic slices) of different colors andshapes on garments, curtain and other ornaments.', '1790418508_6ab79e4c2f962_Sequin Punching MACHINE 1.jpg', '1790418508_6ab79e4c2fb5c_Sequin punching machine 2.jpg', NULL, NULL, NULL, NULL, 'https://youtu.be/fI0oE7JINNQ?si=mR2QYVN7LCh2Zg-_', 'sequin-punching-machine/1790418803_6ab79f73c7306_sequin-punching-machine.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, NULL, 0, '2026-09-26 10:33:23', '2026-09-26 10:33:23', 'approved'),
(70, 5, 41, 26, 'Bopp Tape Slitting Machine', 'bopp-tape-slitting-machine', 'BOPP Tape Manufacturing Plant is a complete industrial solution for coating, drying, slitting, and cutting BOPP film into high-quality adhesive tapes. The plant includes a 1000 mm working-width BOPP coating machine, web aligner units, heaters, blower, motor with control panel, and necessary accessories for efficient continuous production.\r\n\r\nThe BOPP Tape Slitting & Cutting Machines are designed for precise and high-speed conversion of jumbo BOPP tape rolls into required widths and lengths, ensuring accurate cutting, consistent quality, smooth operation, and minimum material wastage.', '1790421006_6ab7a80e4eb9c_Bopp tape slitting machine 02.jpg', '1790421006_6ab7a80e4f022_Bopp tape slitting machine.jpg', NULL, NULL, NULL, NULL, 'https://youtu.be/-cSMFAz7dro?si=MmtzyILxjFm-zSMR', 'bopp-tape-slitting-machine/1790421006_6ab7a80e4f12a_bopp-tape-mini-slitting-machine (3).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, NULL, 0, '2026-09-26 11:10:06', '2026-09-26 11:10:06', 'approved'),
(72, 3, 42, 27, 'Die Cut Adhesive Tape', 'die-cut-adhesive-tape', 'Die Cut Adhesive Tape', '1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', NULL, NULL, NULL, NULL, NULL, 'https://www.youtube.com/watch?v=EXYFaM5OGyM', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 1, 4, 3, '2026-10-13 05:49:50', '2026-10-13 05:49:50', 'approved'),
(73, 2, 37, 22, 'Fabric Grade Hot Melt Adhesive Film', 'fabric-grade-hot-melt-adhesive-film', 'Fabric grade hot melt adhesive film is a thermoplastic adhesive in a film form designed to bond textiles and substrates without sewing or liquid adhesives. It activates on heat and pressure, forming strong, flexible bonds that withstand laundering, flexing, and everyday wear.\r\nIt is widely used in the garment, footwear, automotive textile, and technical textile industries due to its consistent thickness, ease of application, and clean handling compared to powder or liquid adhesives.', '1790585563_6aba2adbc1f7b_Adhesive-flims-1.png', '1790585563_6aba2adbc266d_Adhesive-flims.png', NULL, NULL, NULL, NULL, 'https://youtu.be/qFDFaukdBsI?si=1eQ2xgZ7PbqdTCgG', 'adhesive-films/1790585563_6aba2adbc30cc_fabric-grade-hot-melt-adhesive-film.pdf', 'Fabric Grade Hot Melt Adhesive Film for Textile Bonding and Fabric Lamination', 'Fabric Grade Hot Melt Adhesive Film | Textile Bonding', 'Explore fabric grade hot melt adhesive film for textile bonding, garment manufacturing and fabric lamination. Ideal for apparel and industrial textile applications.', 'fabric grade hot melt adhesive film, textile adhesive film, hot melt fabric bonding film, fabric bonding film, heat activated adhesive film, garment adhesive film, textile lamination film, clothing adhesive film, fabric lamination adhesive, industrial textile adhesive film, heat seal adhesive film', 'https://www.bajajholographics.com/product/single-product.php?slug=fabric-grade-hot-melt-adhesive-film', 'Fabric Grade Hot Melt Adhesive Film | Textile Adhesive', 'Discover fabric grade hot melt adhesive film designed for textile bonding, garment production and fabric lamination. Suitable for apparel and industrial textile applications.', NULL, 'website', 'index, follow', '1', 150, 1, 3, '2026-11-17 07:20:23', '2026-11-17 12:50:23', 'approved'),
(74, 4, 19, 28, 'Aluminium Foil Jumbo Rolls', 'aluminium-foil-jumbo-rolls', 'Aluminum Foil Jumbo Rolls', '1790587244_6aba316c53862_Aluminium-jumbo-roll.jfif', '1790587244_6aba316c53b28_Aluminium-jumbo-roll-2.jfif', '1790587244_6aba316c53f5e_Aluminium-jumbo-roll-3.jfif', NULL, NULL, NULL, 'https://youtu.be/QaBA4eehRl8?si=BWhxriwcbDHcrh4p', 'aluminium-foil/1790587244_6aba316c544a7_110-gsm-aluminium-foil-jumbo-roll.pdf', 'Aluminium Foil Jumbo Rolls with Smooth Metallic Finish for Flexible Packaging, Industrial Conversion and Food Packaging Applications', 'Aluminium Foil Jumbo Rolls | Industrial Foil Supplier', 'Discover premium Aluminium Foil Jumbo Rolls designed for flexible packaging, lamination, food wrapping and industrial conversion, offering reliable quality and versatile applications.', 'Aluminium Foil Jumbo Rolls, Aluminum Foil Jumbo Rolls, Aluminium Jumbo Roll, Aluminium Foil Roll, Industrial Aluminium Foil, Flexible Packaging Foil, Aluminium Packaging Material, Aluminium Foil for Lamination, Food Packaging Aluminium Foil, Aluminium Foil Manufacturer, Aluminium Foil Supplier India, Jumbo Aluminium Foil Rolls, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=aluminium-foil-jumbo-rolls', 'Aluminium Foil Jumbo Rolls – Bajaj Holographics', 'Explore Aluminium Foil Jumbo Rolls for packaging, lamination and industrial converting applications. A versatile metallic material for manufacturers and packaging professionals.', NULL, 'website', 'index, follow', '1', 470, 1, 3, '2026-11-18 09:05:11', '2026-11-18 14:35:11', 'approved'),
(75, 4, 19, 30, 'Aluminum Silver Aluminium Blister Foil', 'aluminum-silver-aluminium-blister-foil', 'Aluminum Silver Aluminium Blister Foil', '1790592208_6aba44d0a180c_Aluminum Silver Aluminium Blister Foil.jfif', '1790592208_6aba44d0a1a2b_Aluminum Silver Aluminium Blister Foil 2.png', NULL, NULL, NULL, NULL, 'https://youtu.be/Lxk9DMlE9uc?si=V0uKh_FLAftVXbsF', 'blister-foils/1790592208_6aba44d0a1eae_aluminium-blister-foil.pdf', 'Premium Silver Aluminium Blister Foil Roll for Secure Pharmaceutical Tablet and Capsule Packaging', 'Silver Aluminium Blister Foil for Pharma Packaging', 'Discover premium silver aluminium blister foil for pharmaceutical packaging, offering reliable sealing performance, moisture resistance and product protection.', 'Silver Aluminium Blister Foil, Aluminium Lidding Foil, Pharma Blister Packaging Foil, Tablet Packaging Aluminium Foil, Capsule Blister Foil, Pharmaceutical Lidding Material, Silver Blister Packaging Film, Aluminium Foil for Medicine Packaging', 'https://www.bajajholographics.com/product/single-product.php?slug=aluminum-silver-aluminium-blister-foil', 'Silver Aluminium Blister Foil for Pharmaceutical Packaging', 'Protect pharmaceutical products with quality silver aluminium blister foil, engineered for dependable sealing, product integrity and effective packaging protection.', NULL, 'website', 'index, follow', '1', 100, 1, 3, '2026-11-27 09:08:48', '2026-11-27 14:38:48', 'approved'),
(76, 4, 19, 29, 'Aluminum Silver Aluminium Blister Foil', 'aluminum-silver-aluminium-blister-foil-2', 'Aluminum Silver aluminum Blister Foil', '1790593167_6aba488f8d9c3_Aluminum Silver Aluminium Blister Foil.jfif', '1790593167_6aba488f8da91_Aluminium-jumbo-roll-2.jfif', '1790593167_6aba488f8db4d_Aluminum Silver Aluminium Blister Foil 2.png', NULL, NULL, NULL, 'https://youtu.be/Lxk9DMlE9uc?si=FOyqv3OBvDuZcCTn', 'printed-blister-foil/1790593167_6aba488f8de9f_aluminium-blister-foil.pdf', 'Printed Silver Aluminium Blister Foil for Pharmaceutical Tablet and Capsule Packaging', 'Printed Aluminium Blister Foil – Silver Pharma Packaging', 'High-quality printed aluminium silver blister foil for pharmaceutical packaging, featuring customized printing, reliable sealing and excellent product protection.', 'Printed Blister Foils, Printed Aluminium Blister Foil, Silver Blister Foil, Pharmaceutical Printed Foil, Custom Printed Lidding Foil, Tablet Packaging Foil, Capsule Packaging Foil, Aluminium Pharma Foil', 'https://www.bajajholographics.com/product/single-product.php?slug=aluminum-silver-aluminium-blister-foil-2', 'Printed Silver Aluminium Blister Foil for Pharma Packaging', 'Choose printed silver aluminium blister foil for pharmaceutical packaging, combining customized branding, clear product identification and dependable packaging performance.', NULL, 'website', 'index, follow', '1', 350, 1, 3, '2026-11-27 09:00:18', '2026-11-27 14:30:18', 'approved'),
(77, 1, 15, 31, 'Piggy Label Roll', 'piggy-label-roll', 'We are engaged in offering Piggy Label Roll this product to our clients. Our range  of all products is widely appreciated by our clients.', '1790593732_6aba4ac43cef2_piggy-back-label-1.png', '1790593732_6aba4ac43dcd5_Piggy Label Roll-2.png', '1790593732_6aba4ac43df33_Piggy Label Roll-3.jpg', '1790593732_6aba4ac43e011_Piggy Label Roll-4.jfif', NULL, NULL, 'https://youtu.be/JsbD86FrakI?si=eO-IfErZy89uNhHP', NULL, 'Piggy Label Roll for Product Packaging and Labeling Applications', 'Piggy Label Roll | Self Adhesive Label Rolls', 'Explore quality piggy label rolls for product packaging, labeling and identification. Suitable for business, retail and various commercial labeling applications.', 'piggy label roll, piggy labels, piggy sticker roll, label rolls, self adhesive label rolls, printed label rolls, product label rolls, packaging label rolls, custom label stickers, adhesive labels, commercial labeling rolls, sticker roll printing', 'https://www.bajajholographics.com/product/single-product.php?slug=piggy-label-roll', 'Piggy Label Roll | Quality Adhesive Label Rolls', 'Discover piggy label rolls for convenient product labeling, packaging and identification. Suitable for retail, commercial and everyday labeling requirements.', NULL, 'website', 'index, follow', '1', 201, 10, 3, '2026-11-27 09:23:36', '2026-11-27 14:53:36', 'approved'),
(78, 5, 44, 32, 'Paper Embossing Machine', 'paper-embossing-machine', 'Our innovative Reflection Embossing Press ,an environment-friendly and ink-free press ,is an invention in the world, Which performs at world-advance level.', '1790662648_6abb57f814535_paper-embossing-machine.jpg', '1790662648_6abb57f814892_picture 2.png', '1790662648_6abb57f814ac9_picture 3.jpeg', NULL, NULL, NULL, 'https://youtu.be/rcLoI2B1fOo?si=_fE_gTHvAiVEUeTu', 'paper-embossing-machine/1790662648_6abb57f8150bc_paper-embossing-machine (2).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:33:11', '2026-10-14 05:33:11', 'approved'),
(79, 5, 45, 33, 'Roll To Roll Laser Numbering Machine', 'roll-to-roll-laser-numbering-machine', 'Laser marking may be used for engraving permanent mark on the surface of various metals and alloys such as steel, aluminum, copper, titanium, gold and silver and on the surface of non-metal material such as porcelain, glass, plastic, rubber and wood. Laser marking is applied to almost all materials.', '1790672659_6abb7f134ed6c_d1.jpg', '1790672659_6abb7f134eeec_d2.jpg', '1790672659_6abb7f134f06a_d3.jpg', NULL, NULL, NULL, 'https://youtu.be/FBlFjjk9uVE?si=GVPHA95d5hwzkgaz', 'roll-to-roll-laser-numbering-machine/1790672659_6abb7f134f464_roll-to-roll-laser-numbering-machine (2).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:32:08', '2026-10-14 05:32:08', 'approved'),
(80, 5, 46, 34, 'Label Applicator', 'hologram-label-applicator', 'The machine can accommodate a wide range of products, including Aluminium, Glass, H.D.P.E., Cartons, CDs, Batteries, Bottles, Cassettes, I.V. Bottles, Blister Packs, Pouches, and Food Products. It is useful for placing single-side labels on oval, flat, and CD-shaped products, as well as cartons in a horizontal position. The machine offers an output speed of up to 150 products per minute, making it suitable for efficient and high-speed production applications.', '1790674250_6abb854a10ed8_e1.png', '1790674250_6abb854a11362_f1.jpg', '1790674250_6abb854a1151d_hologram-label-applicators.jpg', NULL, NULL, NULL, 'https://youtu.be/mrZNsR7CHuQ?si=RfHXpNLOQQJpmrLJ', 'hologram-label-applicator/1790674250_6abb854a116aa_label-applicator.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-09-29 09:37:13', '2026-09-29 09:37:13', 'approved'),
(81, 5, 47, 35, 'Narrow Web Hard Embossing Machine', 'narrow-web-hard-embossing-machine', 'The machine is equipped with a polyester film unwinding system featuring tension control, a mechanical brake, idler rollers, and a heavy-duty frame for easy roll loading and unloading. All rollers are dynamically balanced, ground, and mirror-finished chrome-plated. The heated embossing and impression rollers, driven by a 2 H.P. AC variable drive, ensure precise and consistent embossing.', '1790676475_6abb8dfb9ac2c_g1.jpg', '1790676475_6abb8dfb9adf0_g2.jpg', '1790676475_6abb8dfb9aea7_narrow-web-hard-embossing-machine-with-360-degree-shim-mounting-roller-and-single-indian-compliance.jpg', NULL, NULL, NULL, 'https://youtu.be/8Q7YMEFB6TA?si=jstpCa1cr5u6Ss_U', 'narrow-web-hard-embossing-machine/1790676475_6abb8dfb9b51e_hard-narrow-web-embossing-machine (1).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:32:40', '2026-10-14 05:32:40', 'approved'),
(82, 3, 48, 36, 'Transparent Tear Tape', 'transparent-tear-tape', 'The shrinkage tear tapes are increased hot performance of shrinking at the foundations of other tear tapes, Enable packing leveling and ignore wrinkles, and has played very good function in packing of level and beautiful.', '1790677637_6abb92855ae55_h1.jpg', '1790677637_6abb92855b1b9_h2.jpg', '1790677637_6abb92855b253_h3.jpg', NULL, NULL, NULL, NULL, 'adhesive-tapes/1792126434_6ad1ade258911_tear-tape (4).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 1450, NULL, 1, '2026-10-16 06:46:59', '2026-10-16 12:16:59', 'approved'),
(83, 2, 49, 37, 'Lens Films', 'lens-films', 'Holographic films are specially designed and manufactured using premium quality raw materials, holographic packaging films are ideal for flexible or rigid packaging which are commonly used for printing, gift-wraps, packaging, lamination, stickers etc.', '1790749187_6abcaa03a07c2_j1.jpg', '1790749187_6abcaa03a0a70_j2.jpg', '1790749187_6abcaa03a0b3d_j4.jpg', '1790749187_6abcaa03a0c3c_j3.jpg', NULL, NULL, NULL, NULL, 'Fresnel Lens Film for Light Control and Optical Applications', 'Fresnel Lens Film | Advanced Optical Lens Solutions', 'Explore high-quality Fresnel Lens Film designed for efficient light distribution, optical applications, and enhanced light management in modern products.', 'Fresnel Lens Film, Fresnel Lens Sheet, Fresnel Optical Film, Optical Lens Film, Light Diffusion Film, Fresnel Lens Material, Optical Film Solutions', 'https://www.bajajholographics.com/product/single-product.php?slug=lens-films', 'Fresnel Lens Film – Advanced Optical Solutions', 'Discover Fresnel Lens Film for efficient light control, optical performance, and advanced lighting applications.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-18 05:06:32', '2026-11-18 10:36:32', 'approved'),
(84, 5, 50, 38, 'Semi-automatic-coating-and-lamination-machine', 'semi-automatic-coating-and-lamination-machine', 'The machine features a heavy-duty modular construction suitable for coating and lamination of BOPP, polyester, paper, cellophane, PVC, aluminium foil, and other substrates from 10,120 microns. It includes a precision coating unit, dual unwinding stations, 25-foot heated drying chamber, lamination and centre-winding unit, vibration-free basement, and a fully equipped control panel for efficient operation.', '1790752088_6abcb5584e4e9_k2.jpg', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/mi0mW5D3p7A?si=2nMU8IAO2KEk6QmMJ', 'semi-automatic-coating-and-lamination-machine/1790751715_6abcb3e3c5e5b_coating-and-lamination-machine.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:31:25', '2026-10-14 05:31:25', 'approved'),
(85, 5, 51, 39, 'Micro Slitting Machine', 'micro-slitting-machine', 'The machine features pneumatic unwind and winding shafts, an electronic edge guide system, inspection table, circular cutting blade, easy roll handling, and blower suction for side-trim removal. Its heavy-duty structure minimizes vibration, while the operator-friendly control panel provides speed, label counting, web alignment, and automatic stop at preset labels or meters. AC variable drive with PLC ensures efficient operation.', '1790753329_6abcba317b667_l1.jpg', '1790753329_6abcba317b797_l2.jpg', '1790753329_6abcba317b861_l3.jpg', NULL, NULL, NULL, 'https://youtu.be/hkwZwXNW4OU?si=JTAW9siA-FjQaQeD', 'micro-slitting-machine/1790753329_6abcba317bcad_slitting-machine.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:33:47', '2026-10-14 05:33:47', 'approved'),
(86, 2, 16, 40, 'Flower Holographic Film', 'flower-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790758528_6abcce808c787_z1.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Flower Holographic Film Showcasing Intricate Floral Patterns with Radiant Rainbow Reflections and Iridescent Finishes', 'Flower Holographic Film | Floral Pattern Decorative Film', 'Discover Flower Holographic Film featuring elegant floral patterns, luminous colour variations, and beautiful reflective effects for attractive packaging, crafts, and decorative applications.', 'Flower Holographic Film, Floral Holographic Film, Flower Pattern Film, Floral Design Holographic Film, Decorative Holographic Film, Iridescent Flower Film, Rainbow Reflective Film, Holographic Packaging Film, Floral Pattern Packaging Film, Specialty Optical Film', 'https://www.bajajholographics.com/product/single-product.php?slug=flower-holographic-film', 'Flower Holographic Film – Elegant Floral Optical Patterns', 'Add a floral touch to creative designs with Flower Holographic Film, featuring detailed flower patterns, radiant reflections, and captivating iridescent effects.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 06:34:27', '2026-11-18 12:04:27', 'approved'),
(87, 2, 16, 41, 'Butterfly Holographic Films', 'butterfly-holographic-films', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790758847_6abccfbf18672_z2.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Butterfly Holographic Film Featuring Delicate Butterfly Patterns with Vibrant Rainbow Colours and Shimmering Reflections', 'Butterfly Holographic Films | Vibrant Butterfly Patterns', 'Transform ordinary surfaces with Butterfly Holographic Films, showcasing beautiful butterfly patterns, shimmering rainbow reflections, and captivating optical effects for creative packaging and decoration.', 'Butterfly Holographic Films, Butterfly Pattern Holographic Film, Butterfly Design Film, Decorative Holographic Film, Rainbow Holographic Film, Iridescent Butterfly Film, Multicolour Holographic Film, Reflective Decorative Film, Holographic Packaging Film, Specialty Optical Film', 'https://www.bajajholographics.com/product/single-product.php?slug=butterfly-holographic-films', 'Butterfly Holographic Films – Beautiful Iridescent Patterns', 'Explore Butterfly Holographic Films featuring graceful butterfly designs, radiant colour variations, and fascinating light-reflecting effects for distinctive decorative and packaging applications.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 06:31:11', '2026-11-18 12:01:11', 'approved'),
(88, 2, 16, 42, 'Colourful Stars Film', 'colourful-stars-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790759682_6abcd302b5d74_z3.webp', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/DwA4imxcHyo?si=UZPlE6QxmKkSfiR_', 'holographic-film/1791618709_6ac9ee95a9abc_colourful-stars-holographic-film.pdf', 'Colourful Stars Holographic Film Featuring Multicoloured Star Patterns and Brilliant Iridescent Reflections', 'Colourful Stars Holographic Film | Star Pattern Film', 'Bring designs to life with Colourful Stars Holographic Film, featuring dazzling star patterns, vibrant rainbow reflections, and shimmering optical effects for eye-catching packaging and decoration.', 'Colourful Stars Holographic Film, Star Pattern Holographic Film, Rainbow Star Film, Multicolour Holographic Film, Decorative Holographic Film, Iridescent Star Film, Holographic Packaging Film, Reflective Star Film, Optical Pattern Film, Specialty Holographic Film', 'https://www.bajajholographics.com/product/single-product.php?slug=colourful-stars-film', 'Colourful Stars Holographic Film – Dazzling Star Effects', 'Discover Colourful Stars Holographic Film with vibrant star patterns, sparkling reflections, and beautiful rainbow effects for creative packaging and decorative applications.', NULL, 'website', 'index, follow', '1', 195, 1, 2, '2026-11-18 06:16:46', '2026-11-18 11:46:46', 'approved'),
(89, 2, 16, 43, 'Ziczac Film', 'ziczac-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760133_6abcd4c549e72_z4.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'holographic-film/1791617121_6ac9e8617d5c0_ziczac-holographic-film.pdf', 'Ziczac Holographic Film Featuring Geometric Zigzag Patterns with Brilliant Rainbow Reflections', 'Ziczac Holographic Film | Geometric Pattern Film', 'Explore Ziczac Holographic Film featuring striking zigzag patterns, dynamic light reflections, and colorful optical effects for distinctive packaging and decorative applications.', 'Ziczac Holographic Film, Zigzag Holographic Film, Ziczac Pattern Film, Geometric Holographic Film, Decorative Holographic Film, Rainbow Reflective Film, Optical Pattern Film, Iridescent Film, Holographic Packaging Film, Specialty PET Film', 'https://www.bajajholographics.com/product/single-product.php?slug=ziczac-film', 'Ziczac Holographic Film – Striking Geometric Effects', 'Create a distinctive visual impression with Ziczac Holographic Film, showcasing sharp geometric patterns, luminous reflections, and eye-catching rainbow effects.', NULL, 'website', 'index, follow', '1', 195, 1, 2, '2026-11-18 06:13:34', '2026-11-18 11:43:34', 'approved'),
(90, 2, 16, 44, 'PET Rainy Holographic Film', 'rainy-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760516_6abcd644272c1_z5.png', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/pNAk1StYZk0?si=LyzaGjzz5KDfQj8H', 'holographic-film/1791615023_6ac9e02f5c15c_rainy-holographic-film.pdf', 'PET Rainy Holographic Film Featuring Rain-Inspired Textures with Shimmering Iridescent Light Reflections', 'PET Rainy Holographic Film | Premium Decorative Film', 'Enhance visual appeal with PET Rainy Holographic Film, featuring rain-inspired optical patterns, sparkling reflections, and dynamic color effects for creative packaging and decoration.', 'PET Rainy Holographic Film, Rainy Holographic Film, PET Holographic Film, Rain Pattern Holographic Film, Decorative PET Film, Iridescent Holographic Film, Rainbow Reflective Film, Optical Pattern Film, Holographic Packaging Film, Specialty PET Film', 'https://www.bajajholographics.com/product/single-product.php?slug=rainy-holographic-film', 'PET Rainy Holographic Film – Distinctive Optical Patterns', 'Discover PET Rainy Holographic Film with captivating rain-inspired textures, shimmering highlights, and vibrant optical effects for standout decorative and packaging applications.', NULL, 'website', 'index, follow', '1', 195, 1, 2, '2026-11-18 06:01:32', '2026-11-18 11:31:32', 'approved'),
(92, 2, 16, 46, 'Bubbles Holographic Films', 'bubbles-holographic-films', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760935_6abcd7e75d080_z7.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Bubbles Holographic Film with Distinctive Circular Patterns and Colorful Iridescent Reflections', 'Bubbles Holographic Films | Unique 3D Visual Effects', 'Add a captivating visual dimension with Bubbles Holographic Films, featuring playful bubble-like patterns, shimmering reflections, and vibrant color shifts for distinctive applications.', 'Bubbles Holographic Films, Bubble Pattern Holographic Film, Bubble Effect Film, 3D Holographic Film, Iridescent Bubble Film, Decorative Holographic Material, Rainbow Reflective Film, Specialty Holographic Packaging Film, Optical Pattern Film', 'https://www.bajajholographics.com/product/single-product.php?slug=bubbles-holographic-films', 'Bubbles Holographic Films – Mesmerizing Bubble Patterns', 'Give surfaces a distinctive appearance with Bubbles Holographic Films, showcasing fascinating circular designs, luminous reflections, and shifting rainbow colors.', NULL, 'website', 'index, follow', '1', 160, 1, 2, '2026-11-18 05:51:37', '2026-11-18 11:21:37', 'approved'),
(93, 2, 16, 47, 'Spotted Holographic Film', 'spotted-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices', '1790762714_6abcdedad4898_x1.png', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/n-KDJODBj0E?si=qrb17g8zF_GCdYKq', NULL, 'Spotted Holographic Film Featuring Reflective Rainbow Patterns and Decorative Optical Effects', 'Spotted Holographic Film | Premium Holographic Film', 'Discover Spotted Holographic Film with eye-catching reflective patterns and rainbow effects, ideal for creative decoration, premium packaging, and specialty applications.', 'Spotted Holographic Film, Spotted Hologram Film, Holographic Film, Decorative Holographic Film, Rainbow Holographic Film, Reflective Holographic Film, Optical Holographic Film, Holographic Packaging Film, Specialty Holographic Film', 'https://www.bajajholographics.com/product/single-product.php?slug=spotted-holographic-film', 'Spotted Holographic Film – Premium Decorative Film', 'Explore Spotted Holographic Film featuring brilliant rainbow reflections and unique spotted patterns for attractive packaging and decorative applications.', NULL, 'website', 'index, follow', '1', 100, 1, 2, '2026-11-18 05:46:43', '2026-11-18 11:16:43', 'approved'),
(94, 2, 16, 48, 'Pillar Of Light Holographic Film', 'pillar-of-light-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices', '1790763009_6abce001b8a54_x2.jpg', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/HmpRvsRongU?si=6r8XdvL4j09NMmzI', 'holographic-film/1791607009_6ac9c0e13d941_tube-light-holographic-film.pdf', 'Pillar of Light Holographic Film with Stunning Three-Dimensional Light Effects', 'Pillar of Light Holographic Film | Holographic Film', 'Discover Pillar of Light Holographic Film featuring brilliant light effects and eye-catching holographic patterns for creative, decorative, and packaging applications.', 'Pillar of Light Holographic Film, Holographic Film, 3D Holographic Film, Decorative Holographic Film, Optical Holographic Film, Rainbow Holographic Film, Holographic Packaging Film, Specialty Holographic Film', 'https://www.bajajholographics.com/product/single-product.php?slug=pillar-of-light-holographic-film', 'Pillar of Light Holographic Film – Premium Holographic Effects', 'Explore Pillar of Light Holographic Film with brilliant light-reflecting patterns and stunning visual effects for decorative and packaging applications.', NULL, 'website', 'index, follow', '1', 195, 1, 2, '2026-11-18 05:41:48', '2026-11-18 11:11:48', 'approved'),
(95, 9, 52, 49, 'IMPRINT Warranty Void Tamper-Evident Security Stickers', 'imprint-warranty-void-tamper-evident-security-stickers', 'IMPRINT Warranty Void Tamper-Evident Security Stickers are professional-grade security seals designed to protect products and prevent unauthorized access or return fraud.', '1790839575_6abe0b17b9eee_Tamper-1.jpg', '1790839575_6abe0b17ba0b1_Tamper-2.jpg', '1790839575_6abe0b17ba193_Tamper-3.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', 249, 1, 3, '2026-10-01 07:28:10', '2026-10-01 07:28:10', 'approved'),
(96, 5, 21, 50, 'Flexible Packaging Making Machines', 'flexible-packaging-making-machines', 'Flexible Packaging Machine', '1791622749_6ac9fe5d38a61_Flexible Packging Machine.jpg', NULL, NULL, NULL, NULL, NULL, 'https://youtu.be/KgbBV6kuQ18?si=LigLFvneNTrZwLml', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 3, '2026-10-10 09:26:03', '2026-10-10 09:26:03', 'approved'),
(97, 3, 22, 52, 'Packaging Tapes', 'packaging-tapes', 'Packing tape is a strong, single-sided adhesive film used to seal cardboard boxes, parcels, and shipping containers for storage or transit.', '1791626902_6aca0e968d775_Packing Tapes.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 100, 1, 3, '2026-10-10 10:08:22', '2026-10-10 10:08:22', 'approved'),
(98, 3, 23, 53, 'Plain Tapes', 'plain-tapes', 'Packing tapes (commonly made of BOPP, or bially oriented polypropylene) are high-strength pressure-sensitive adhesive tapes engineered specifically for closing and sealing corrugated fiberboard boxes. They offer high mechanical strength, moisture resistance, and the ability to perform reliably across temperature extremes.', '1791628427_6aca148b13288_Packing Tapes.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 30, 1, 3, '2026-10-10 10:39:32', '2026-10-10 10:39:32', 'approved'),
(99, 3, 30, 54, 'Void Tapes', 'void-tapes', 'Packing tapes (commonly made of BOPP or Bially-Oriented Polypropylene) are high-strength pressure-sensitive adhesive tapes engineered specifically for closing and sealing corrugated fiberboard boxes. They offer high mechanical strength, moisture resistance, and the ability to perform reliably across temperature extremes.', '1791630601_6aca1d0935651_void-tapes.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '1791630601_og_6aca1d09359e7_void-tapes.jpg', 'website', 'index, follow', '1', 255, NULL, 2, '2026-10-16 06:49:50', '2026-10-16 12:19:50', 'approved'),
(100, 6, 24, 55, 'Induction Sealing Wads', 'induction-sealing-wads', 'Induction sealing wads (also called induction liners, foil seals, or cap seals) are materials used to seal containers using induction sealing technology. These wads are typically placed inside the cap of bottles or containers and create a tamper-evident, airtight, and leak-proof seal once applied through electromagnetic induction.', '1791632091_6aca22dbf0092_Inuctions wads.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 1.2, 100, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12', 'approved'),
(101, 6, 25, 56, 'Foam Wads', 'foam-wads', 'Foam wads (such as Expanded Polyethylene [EPE] foam liners and induction sealing wads) are circular discs placed inside bottle and jar caps to provide cushioning, prevent leaks, and offer tamper-evident sealing', '1791633708_6aca292c0372d_foam-wads.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'foam-wads/1791633708_6aca292c03e5c_foam-wads.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5, 100, 3, '2026-10-10 12:01:48', '2026-10-10 12:01:48', 'approved');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `sub_sub_category_id`, `name`, `slug`, `description`, `image`, `image2`, `image3`, `image4`, `image5`, `image6`, `youtube_link`, `pdf`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `price`, `quantity`, `slab_id`, `created_at`, `updated_at`, `approval_status`) VALUES
(102, 3, 53, 57, 'Security Tear Tapes', 'security-tear-tapes', 'The product line consists of ordinary tear tape, transparent tear tape, tear tape with letter and\r\ncharacter, ornamental tear tape, laser holographic tear tape, hollow-out tear tape, light change\r\ntear tape and contract tear tape.\r\nSelf-adhesive tear tape and tear strips, also known as tear strip or tear-off ribbon are self-adhesive\r\ntear tape, hot-melt adhesive tear tape, holographic tear tape and plain tear tape. With a hot-melt\r\ncoating for food and non-food packaging, for example for cheese triangles, CDs and tobacco products.\r\nThe tear tape can be supplied in several versions.', '1791785067_6acc786b6c7d6_Security Tear Tapes.png', '1791785067_6acc786b6ce8f_Security Tear Tapes 2.png', NULL, NULL, NULL, NULL, 'https://youtu.be/Y_ueamA4thU?si=aFi_rBmo9Zh8LAcU', 'tear-tapes/1791785193_6acc78e90efc2_Tear Tape  Catalogue.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 100, 100, 3, '2026-10-12 06:06:33', '2026-10-12 06:06:33', 'approved'),
(104, 5, 54, 58, 'WIDE WEB 3D LENS EMBOSSING MACHINE', 'wide-web-3d-lens-embossing-machine', 'It\'s the special equipment for producing 3D Lens BOPP/LD/PVC . It works to transfer the 3d lens using electrotyped\r\nnickel plate onto the above mentioned  through heat and-presserure technology.\r\nPLC control system, quick to master roller without oil leakage, no affecting on master plate seam during heating and\r\npressing no wrinkling and shrinking during embossing only 1 meter long  wasted for starting embossing energy-saving\r\nand multi functional it\'s widely applied to printing and packing industry as material are ideal for decorating and\r\nanti-counterfeit purpose.', '1791787261_6acc80fd2d585_Lens Embossing Machine.png', '1791787261_6acc80fd2da0f_Lens Embossing Machine 2.png', NULL, NULL, NULL, NULL, NULL, 'wide-web-3d-lens-embossing-machine/1791787261_6acc80fd2e3c6_wide-web-3d-lens-embossing-machine.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 90000, 1, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01', 'approved'),
(105, 2, 28, 59, 'Silver Metalized Polyester Film', 'silver-metalized-polyester-film', 'flexible plastic film made by depositing a thin layer of vaporized aluminum onto a polyester (BOPET) substrate via vacuum metallization', '1791789099_6acc882b561e2_Met.png', '1791789099_6acc882b565d2_Met 2.png', NULL, NULL, NULL, NULL, 'https://youtu.be/5oWqY6eQwk8?si=aO8Nha2ifU3DjjWO', NULL, 'Silver Metallized Polyester Film Featuring a Brilliant Metallic Finish for Flexible Packaging, Printing and Decorative Applications', 'Silver Metallized Polyester Film | Bajaj Holographics', 'Discover Silver Metallized Polyester Film with a reflective metallic surface, excellent visual appeal and versatile performance for flexible packaging, printing and industrial applications.', 'Silver Metallized Polyester Film, Silver Metalized PET Film, Metallized Polyester Film, Silver PET Film, Metallic Polyester Film, Reflective PET Film, Vacuum Metallized Film, Metallized Packaging Film, Silver Packaging Film, Decorative Polyester Film, Flexible Packaging Material, BOPET Metallized Film, Bajaj Holographics', 'https://www.bajajholographics.com/product/single-product.php?slug=silver-metalized-polyester-film', 'Silver Metallized Polyester Film – Bajaj Holographics', 'Enhance packaging and printed products with Silver Metallized Polyester Film, featuring a striking metallic appearance and reflective surface for premium presentation and versatile applications.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-18 08:50:57', '2026-11-18 14:20:57', 'approved'),
(106, 5, 55, 60, 'Two Colour Flexo Printing Machine', 'two-colour-flexo-printing-machine', 'High-speed flexographic printing machine for shrinkable PVC/PET films, featuring hardened gears, balanced rollers, approved electricals, easy operation, and efficient roll handling. It includes a modern control panel, digital temperature controller, speed meter, length counter, specially designed ink trays, dancer roller, heavy-duty vibration-resistant structure, precise colour registration, uniform drying system, and advanced AC variable-speed drive.', '1791795436_6acca0ec7ee2d_Two Colour Flexo Printing Machine.png', '1791795436_6acca0ec7f790_Two Colour Flexo Printing Machine.png', NULL, NULL, NULL, NULL, NULL, 'two-colour-flexo-printing-machine/1791795436_6acca0ec8005c_flexo cateloge.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, 1, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22', 'approved'),
(107, 2, 36, 61, 'Bare BOPP Heat Sealable Films', 'bare-bopp-heat-sealable-films', 'the assistance of our processing team and equipped infrastructure, we have been able to offer premium quality Heat Seal BOPP Films. Our professionals process these films using finest quality raw materials in compliance with industry laid parameters. Know for their unmatched quality, smooth texture and optimum moisture protection, these BOPP films are used for the packaging of crockery item, handicrafts and bone china items.', '1791795981_6acca30d1aaf0_Bare Films.png', '1791795981_6acca30d1ac9b_Bare Films.png', NULL, NULL, NULL, NULL, NULL, NULL, 'Bare BOPP Heat Sealable Films for Flexible Packaging and Food Packaging', 'Bare BOPP Heat Sealable Films | Packaging Films', 'Explore bare BOPP heat sealable films for flexible packaging, food packaging and product wrapping. Suitable for reliable heat sealing and packaging applications.', 'bare BOPP heat sealable films, BOPP heat seal film, heat sealable BOPP film, BOPP packaging films, polypropylene packaging film, flexible packaging film, food packaging film, heat sealing film, BOPP wrapping film, packaging material films, bare BOPP film, industrial packaging films', 'https://www.bajajholographics.com/product/single-product.php?slug=bare-bopp-heat-sealable-films', 'Bare BOPP Heat Sealable Films | Flexible Packaging', 'Discover bare BOPP heat sealable films designed for flexible packaging, food wrapping and product protection. Suitable for various industrial packaging applications.', NULL, 'website', 'index, follow', '1', 100, 1, 1, '2026-11-17 07:23:05', '2026-11-17 12:53:05', 'approved'),
(108, 6, 56, 62, 'Glass Induction Wads 18.6 MM', 'glass-induction-wads', 'Premium Glass Induction Wads designed for airtight sealing of glass bottles and jars. These wads provide excellent tamper-evidence, leak protection, and extended shelf life for food, pharmaceutical, and cosmetic products. Compatible with induction sealing machines, they ensure a secure bond between the cap and the glass container. Available in various sizes, thicknesses, and sealing layers to suit specific packaging needs. Custom printing options available.', '1791797057_6acca7418f93e_Metallic Foil Seal Collection.png', '1791797057_6acca74190c69_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791951842_6acf03e2b64b6_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, NULL, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09', 'approved'),
(109, 6, 57, 63, 'Holographics Wads', 'holographics-wads', 'E-beam hologram technology uses a focused electron beam to create ultra-high-resolution micro-relief patterns, enabling advanced security features beyond conventional optical methods. Bajaj Holographics uses this technology to produce holograms featuring micro-text, nano-text, concealed images, true-colour effects, kinematic visuals, switch effects, CLR images, and high-resolution patterns for enhanced product authentication and protection against counterfeiting.', '1791797835_6accaa4b74def_Holographics Wads.png', '1791797835_6accaa4b7519e_Holographics Wads.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-10-12 09:37:15', '2026-10-12 09:37:15', 'approved'),
(110, 3, 58, 64, 'Transparent Tear Tape 2 Mm X 5000 Meters', 'transparent-tear-tape-2-mm-x-5000-meters', 'The shrinkage tear tapes are increased hot performance of shrinking at the foundations of other tear tapes, Enable packing leveling and ignore wrinkles, and has played very good function in packing of level and beautiful.', '1791798354_6accac5200ffb_Transparent Tear Tapes.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'transparent-tear-tape-2-mm-x-5000-meters/1791798460_6accacbc401f8_tear-tape.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 1450, NULL, 1, '2026-10-16 06:43:35', '2026-10-16 12:13:35', 'approved'),
(111, 3, 59, 65, 'Tamper Evident Tape', 'tamper-evident-tape', 'Tamper Evident Tape is a high-security sealing solution designed to protect packages, cartons, and containers from unauthorized access. Made with strong adhesive backing, this tape provides a visible indication of tampering by leaving behind a clear \"VOID\" message or residue when removed or altered. Once applied, it cannot be reapplied without showing evidence of interference, making it an ideal choice for shipping, storage, and sensitive goods handling.', '1791798896_6accae7013a82_Tamper Evident Tape.png', '1791798896_6accae7013c67_Tamper Evident Tape.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 255, NULL, 1, '2026-10-16 06:51:28', '2026-10-16 12:21:28', 'approved'),
(112, 3, 53, 66, 'Red Tear Tape 1.6 Mm X 5000 Meters', 'red-tear-tape-16-mm-x-5000-meters', 'The laser tear tapes has many kinds of anti counterfeit functions, According to the demand, can be made of single or many kinds of anti counterfeit functions in integrative laser tear tapes. Such as Holographic, fretwork, miniature characters, many kinds of material compound, polygenetic chromatography etc.', '1791799289_6accaff9e6a34_red-tear-tape-16-mm-x-5000-meters20230831101017.jpeg', '1791799289_6accaff9e6ce9_images.jpeg', NULL, NULL, NULL, NULL, NULL, 'tear-tapes/1791799289_6accaff9e71a6_red-tear-tape-1-6-mm-x-5000-meters (1).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 950, 100, 1, '2026-10-12 10:01:29', '2026-10-12 10:01:29', 'approved'),
(113, 3, 53, 67, 'Silver Holographic Tear Tape 2 Mm X 10000 Meters', 'silver-holographic-tear-tape-2-mm-x-10000-meters', 'Instead of hologram in label form one can take it in tape form to use it to seal a packet or container and to reduce time consumption for bulk quantity. Just as a normal self adhesive tape one can use holographic tape also for their packaging needs.', '1791799624_6accb148ea23c_holographic-tear-tape.jpeg', '1791799624_6accb148ea3c1_holographic-tear-tape.jpeg', NULL, NULL, NULL, NULL, NULL, 'tear-tapes/1791799624_6accb148ea740_red-tear-tape-1-6-mm-x-5000-meters (1).pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4000, 100, 1, '2026-10-12 10:07:04', '2026-10-12 10:07:04', 'approved'),
(114, 1, 64, 68, 'Stock Hologram', 'stock-hologram', 'We have some stock holograms, which can be custom printed with your company name, Logo, Serial Number and other features.\r\n\r\nApplication of Hologram:-\r\nAnybody can use a part of their product or packaging, to give some aesthetic look or to attract attention of the users / consumers. Normal paper or PVC labels can be replaced with these holographic labels.', '1791800937_6accb66994dd1_Stock Hologram.jpg', '1791800937_6accb66994f4a_Stock Hologram 2.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'Stock Hologram Labels for Product Security, Packaging and Authentication', 'Stock Hologram Labels | Security Hologram Stickers', 'Buy stock hologram labels for product security, packaging and brand protection. Ideal for authentication, product identification and anti-counterfeiting applications.', 'stock hologram, stock hologram labels, hologram stickers, security hologram labels, ready made hologram stickers, standard hologram labels, holographic security stickers, product authentication labels, anti-counterfeit holograms, hologram labels for packaging, adhesive hologram stickers', 'https://www.bajajholographics.com/product/single-product.php?slug=stock-hologram', 'Stock Hologram Labels | Product Security Solutions', 'Explore stock hologram labels for product authentication, packaging security and brand protection. Suitable for anti-counterfeiting and product identification.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-27 09:22:52', '2026-11-27 14:52:52', 'approved'),
(115, 1, 64, 69, 'Sheet Form Hologram', 'sheet-form-hologram', 'Security holograms are advanced anti-counterfeit labels designed to protect products from tampering, duplication, and unauthorized access. Featuring unique 3D effects, vibrant colors, and visible or concealed security features, they help authenticate products and enhance brand image. These tamper-evident holograms are ideal for packaging, electronics, documents, and other products requiring authenticity verification and brand protection.', '1791801234_6accb792a7e60_sheet-form-hologram-labels-customized-holograms.jpeg', '1791801234_6accb792a8158_images (1).jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Sheet Form Hologram Labels for Product Security and Authentication', 'Sheet Form Hologram | Security Hologram Labels', 'Explore sheet form holograms for product security, brand protection and packaging. Ideal for product authentication, labeling and anti-counterfeiting applications.', 'sheet form hologram, hologram sheets, sheet hologram labels, holographic sheet stickers, security hologram sheets, hologram label sheets, stock hologram sheets, adhesive hologram labels, product security holograms, anti-counterfeit holograms, holographic stickers', 'https://www.bajajholographics.com/product/single-product.php?slug=sheet-form-hologram', 'Sheet Form Hologram | Holographic Security Labels', 'Discover sheet form holograms for secure product labeling, brand protection and authentication. Suitable for packaging and anti-counterfeiting applications.', NULL, 'website', 'index, follow', '1', 3, 100, 1, '2026-11-27 09:22:22', '2026-11-27 14:52:22', 'approved'),
(116, 1, 64, 70, 'Holographic Strip Labels', 'holographic-strip-labels', 'Paper labels can now have holographic strips built into them for added security and authentication. The holographic strip is a thin layer that is integrated into the paper label during the label-making process and contains a holographic image. The hologram strip has a distinctive pattern that may be seen from various perspectives. The strip is made to be challenging to duplicate or copy, making it a useful anti-counterfeiting measure.', '1791801485_6accb88d794aa_Holographic Strip Labels.jpg', '1791801485_6accb88d79660_holographic-strip.jpg', NULL, NULL, NULL, NULL, NULL, NULL, 'Holographic Strip Labels for Product Security and Packaging', 'Holographic Strip Labels | Security Hologram Strips', 'Explore holographic strip labels for product packaging, brand protection and security applications. Ideal for tamper-evident sealing and product identification.', 'holographic strip labels, hologram strip stickers, security hologram strips, holographic security labels, hologram sealing strips, tamper evident hologram labels, stock hologram strips, holographic stickers, security strip labels, custom hologram strips', 'https://www.bajajholographics.com/product/single-product.php?slug=holographic-strip-labels', 'Holographic Strip Labels for Security and Packaging', 'Discover holographic strip labels designed for secure packaging, tamper-evident sealing, product identification and brand protection.', NULL, 'website', 'index, follow', '1', 0.5, 100, 1, '2026-11-27 09:21:52', '2026-11-27 14:51:52', 'approved'),
(117, 1, 64, 71, 'Transparent Id Hologram', 'transparent-id-hologram', 'Transparent ID hologram is a unique type of hologram that is widely used in various industries. It is a security feature that helps to prevent counterfeiting and fraudulent activities. The hologram is transparent and can be applied to various surfaces such as paper, plastic, and metal.', '1791801841_6accb9f12638f_Transparent Id Hologram.jpg', '1791801841_6accb9f126493_images (3).jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'ransparent ID Hologram Labels for Document Security and Identification', 'Transparent ID Hologram | Security Hologram Labels', 'Explore transparent ID hologram labels for document authentication, identity verification and brand protection. Ideal for secure identification and anti-counterfeiting.', 'transparent ID hologram, transparent hologram labels, ID hologram stickers, transparent security hologram, holographic ID labels, document security hologram, identity hologram stickers, transparent holographic stickers, security identification labels, anti-counterfeit holograms, hologram labels', 'https://www.bajajholographics.com/product/single-product.php?slug=transparent-id-hologram', 'Transparent ID Hologram Labels | Document Security', 'Discover transparent ID hologram labels designed for secure identification, document authentication and brand protection. Ideal for security and verification applications.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-27 09:21:11', '2026-11-27 14:51:11', 'approved'),
(118, 1, 64, 72, 'Color Hologram', 'color-hologram', 'BHI offers a wide range of colored holograms designed to enhance product security, identification, and differentiation. These holograms can be used to distinguish product ranges, batch lots, and geographical regions while providing an attractive appearance and an additional layer of security. Available in Silver, Copper, Gold, Forest Green, Twilight Blue, Silver Void, Neon Red, Neon Purple, Royal Blue, Turquoise, Black, Transparent, Semi-Transparent, and Silver with Gold, these holograms offer versatile solutions for branding and product authentication.', '1791802257_6accbb91b7011_Color Hologram.jpg', '1791802257_6accbb91b7329_Color Hologram 2.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Colour Hologram Labels for Product Packaging and Security', 'Colour Hologram Labels | Stock Hologram Stickers', 'Explore colour hologram labels with attractive holographic effects, ideal for product packaging, branding, security applications and visual product identification.', 'colour hologram, color hologram, colour hologram labels, stock hologram, hologram stickers, holographic labels, security hologram labels, multicolor hologram, holographic stickers, decorative hologram labels, hologram printing, holographic packaging labels', 'https://www.bajajholographics.com/product/single-product.php?slug=color-hologram', 'Colour Hologram Labels | Holographic Stickers', 'Discover colourful hologram labels featuring attractive holographic effects for packaging, branding, product identification and security applications.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-17 08:39:05', '2026-11-17 14:09:05', 'approved'),
(119, 1, 64, 73, 'Spool Form Hologram', 'spool-form-hologram', 'The holograms are supplied in spool form with a gap of minimum 2.5-3 mm between two holograms. These holograms can be applied both manually and automatically using automatic dispensing machine.\r\n\r\nRecommended for: Brand Protection, Document Protection, Brand Promotion, Aesthetic look, High Volume Product, suitable for line induction etc.', '1791802593_6accbce153a80_Spool Form Hologram.jpg', '1791802593_6accbce153f5c_Spool Form Hologram 2.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Spool Form Hologram Labels for Product Security and Packaging', 'Spool Form Hologram | Security Hologram Labels', 'Explore spool form holograms for product security, packaging and brand protection. Ideal for automated labeling, product authentication and anti-counterfeiting.', 'spool form hologram, spool hologram labels, hologram spool, roll form hologram, holographic label rolls, security hologram labels, hologram sticker rolls, stock hologram rolls, adhesive hologram labels, product authentication holograms, anti-counterfeit hologram stickers', 'https://www.bajajholographics.com/product/single-product.php?slug=spool-form-hologram', 'Spool Form Hologram | Holographic Security Labels', 'Discover spool form holograms for efficient product labeling, packaging security and brand protection. Suitable for automated application and product authentication.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-23 11:11:22', '2026-11-23 16:41:22', 'approved'),
(120, 1, 15, 74, 'Paper Label Stickers', 'paper-label-stickers', 'BHI is a leading manufacturer, exporter, and supplier of premium-quality holographic films, HRI films, and holographic paper. Our films are made from high-quality PET and BOPP materials and are ideal for printing, gift wrapping, packaging, lamination, and stickers. Available in metallized or transparent options, we offer stock and customized holographic patterns in various widths and thicknesses to meet diverse packaging requirements.', '1791803280_6accbf907fabe_Paper Label Sticker.png', '1791803280_6accbf907fccb_file_01646979026395.png', NULL, NULL, NULL, NULL, NULL, NULL, 'Paper Label Stickers for Product Packaging, Branding and Identification', 'Paper Label Stickers | Custom Paper Labels', 'Explore high-quality paper label stickers for product packaging, branding and labeling. Ideal for product identification, retail packaging and business use.', 'paper label stickers, paper labels, custom paper stickers, product label stickers, paper packaging labels, printed paper labels, self adhesive paper labels, adhesive paper stickers, product branding labels, packaging stickers, custom printed labels, paper sticker printing', 'https://www.bajajholographics.com/product/single-product.php?slug=holographic-strip-labels', 'Paper Label Stickers | Custom Packaging Labels', 'Get quality paper label stickers for product packaging, branding and identification. Suitable for retail products, packaging and everyday labeling needs.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-17 08:40:47', '2026-11-17 14:10:47', 'approved'),
(121, 6, 56, 62, 'Glass Induction Wads 19.2', 'glass-induction-wads-192-197-mm', 'Glass Induction Wads (19.2 mm ) are high-quality sealing liners designed to provide airtight, leak-proof, and tamper-evident protection for glass containers. They help preserve product freshness, prevent leakage, and maintain packaging integrity. Suitable for pharmaceutical, cosmetic, food, and chemical packaging.', '1791951732_6acf0374cbf20_Metallic Foil Seal Collection.png', '1791951732_6acf0374ccfbc_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791951732_6acf0374cdf48_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, NULL, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00', 'approved'),
(122, 6, 56, 62, 'Glass Induction Wads 20mm', 'glass-induction-wads-20-208-mm', 'Glass Induction Wads (20 mm ) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help maintain product freshness, prevent leakage, and protect against contamination. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791952129_6acf0501f11df_Metallic Foil Seal Collection.png', '1791952129_6acf0501f1f04_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791952129_6acf0501f2b69_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, NULL, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18', 'approved'),
(123, 6, 56, 62, 'Glass Induction Wads 21.5', 'glass-induction-wads-215-225-227-229-mm', 'Glass Induction Wads (21.5 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect against contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791952320_6acf05c0c3e77_Metallic Foil Seal Collection.png', '1791952320_6acf05c0c5083_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791952320_6acf05c0c601b_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, NULL, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45', 'approved'),
(124, 6, 56, 62, 'Glass Induction Wads 23MM', 'glass-induction-wads-23-233-235-236-2378-238mm', 'Glass Induction Wads (23 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791952564_6acf06b40597e_Metallic Foil Seal Collection.png', '1791952564_6acf06b406835_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791952564_6acf06b4076af_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24', 'approved'),
(125, 6, 56, 62, 'Glass Induction Wads 24.1MM', 'glass-induction-wads-241-243-257mm', 'Glass Induction Wads (24.1 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791952958_6acf083e480e7_Metallic Foil Seal Collection.png', '1791952958_6acf083e491fd_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791952958_6acf083e4a11b_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01', 'approved'),
(126, 6, 56, 62, 'Glass Induction Wads 26.1MM', 'glass-induction-wads-261-264-267-27-275-281mm', 'Glass Induction Wads (26.1 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791953274_6acf097a30cba_Metallic Foil Seal Collection.png', '1791953274_6acf097a319bd_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791953274_6acf097a326e4_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4860, NULL, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21', 'approved'),
(127, 6, 56, 62, 'Glass Induction Wads 28.8MM', 'glass-induction-wads-288-291-293mm', 'Glass Induction Wads (28.8 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791953487_6acf0a4f0df0f_Metallic Foil Seal Collection.png', '1791953487_6acf0a4f0ee84_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791953487_6acf0a4f0ffec_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4940, NULL, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41', 'approved'),
(128, 6, 56, 62, 'Glass Induction Wads 30.1MM', 'glass-induction-wads-301mm', 'Glass Induction Wads (28.8 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791959631_6acf224f75ed7_Metallic Foil Seal Collection.png', '1791959631_6acf224f771e5_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791959631_6acf224f784fd_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, NULL, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05', 'approved'),
(129, 6, 56, 62, 'Glass Induction Wads 31 MM', 'glass-induction-wads-31-mm', 'Glass Induction Wads (31 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791960029_6acf23dd8beae_Metallic Foil Seal Collection.png', '1791960029_6acf23dd8d02a_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791960029_6acf23dd8dffe_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4840, NULL, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25', 'approved'),
(130, 6, 56, 62, 'Glass Induction Wads 32 MM', 'glass-induction-wads-32-mm', 'Glass Induction Wads (32 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791961206_6acf28760cfe0_Metallic Foil Seal Collection.png', '1791961206_6acf28760e3e5_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791961206_6acf28760f67a_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4935, NULL, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38', 'approved'),
(131, 6, 56, 62, 'Glass Induction Wads 33.3 MM', 'glass-induction-wads-333-mm', 'Glass Induction Wads (33.3 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791961522_6acf29b22685e_Metallic Foil Seal Collection.png', '1791961522_6acf29b227b27_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791961522_6acf29b2288fb_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4845, NULL, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10', 'approved'),
(132, 6, 56, 62, 'Glass Induction Wads 34.5 MM', 'glass-induction-wads-345-mm', 'Glass Induction Wads (34.5 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791961757_6acf2a9d145e8_Metallic Foil Seal Collection.png', '1791961757_6acf2a9d15496_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791961757_6acf2a9d1619c_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4725, NULL, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56', 'approved'),
(133, 6, 56, 62, 'Glass Induction Wads 35.1MM', 'glass-induction-wads-351mm', 'Glass Induction Wads (35.1 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791962028_6acf2bac0ca7c_Metallic Foil Seal Collection.png', '1791962028_6acf2bac0da69_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791962028_6acf2bac0e9b3_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4550, NULL, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32', 'approved'),
(134, 6, 56, 62, 'Glass Induction Wads 35.5 MM', 'glass-induction-wads-355-mm', 'Glass Induction Wads (35.5 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791967882_6acf428a0e75a_Metallic Foil Seal Collection.png', '1791967882_6acf428a112bb_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791967882_6acf428a12bc4_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4690, NULL, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58', 'approved'),
(135, 6, 56, 62, 'Glass Induction Wads 36.5 MM', 'glass-induction-wads-365-mm', 'Glass Induction Wads (36.5 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791968129_6acf4381a3476_Metallic Foil Seal Collection.png', '1791968129_6acf4381a47dc_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791968129_6acf4381a5ae6_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4830, NULL, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55', 'approved'),
(136, 6, 56, 62, 'Glass Induction Wads 38 MM', 'glass-induction-wads-38-mm', 'Glass Induction Wads (38 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791968374_6acf4476b0fe1_Metallic Foil Seal Collection.png', '1791968374_6acf4476b222b_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791968374_6acf4476b32e8_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4970, NULL, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20', 'approved'),
(137, 6, 56, 62, 'Glass Induction Wads 39.5 MM', 'glass-induction-wads-395-mm', 'Glass Induction Wads (39.5 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791968579_6acf454333547_Metallic Foil Seal Collection.png', '1791968579_6acf454334386_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791968579_6acf454334fd9_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4879, NULL, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52', 'approved'),
(138, 6, 56, 62, 'Glass Induction Wads 41.6 MM', 'glass-induction-wads-416-mm', 'Glass Induction Wads (41.6 mm) are high-quality sealing liners designed to provide secure, airtight, and leak-resistant sealing for glass containers. They help prevent leakage, protect products from contamination, and maintain product freshness. Ideal for pharmaceutical, cosmetic, food, and chemical packaging applications.', '1791968795_6acf461b7f845_Metallic Foil Seal Collection.png', '1791968795_6acf461b804d5_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791968795_6acf461b810e3_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4860, NULL, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55', 'approved'),
(139, 6, 56, 62, 'Glass Induction Wads 43 MM', 'glass-induction-wads-43-mm', 'Glass Induction Wads (43 mm) are specially designed sealing liners for glass bottles and containers, offering reliable closure performance and enhanced product protection. They help minimize leakage, preserve contents, and maintain packaging quality. Suitable for pharmaceutical, food, cosmetic, and chemical packaging applications.', '1791970339_6acf4c23d3df2_Metallic Foil Seal Collection.png', '1791970339_6acf4c23d4c3f_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791970339_6acf4c23d58e8_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 5000, -7, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11', 'approved'),
(140, 6, 56, 62, 'Glass Induction Wads 44.3 MM', 'glass-induction-wads-443-mm', 'Glass Induction Wads (44.3 mm) are engineered to deliver dependable sealing performance for glass bottles and jars. Designed to support secure closure and protect contents from external contaminants, these wads help maintain product quality during storage and transportation. They are suitable for pharmaceutical, food, personal care, and specialty chemical packaging.', '1791970919_6acf4e6780a9f_Metallic Foil Seal Collection.png', '1791970919_6acf4e6781896_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791970919_6acf4e67826a2_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4980, NULL, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09', 'approved'),
(141, 6, 56, 62, 'Glass Induction Wads 45.6 MM', 'glass-induction-wads-456-mm', 'Glass Induction Wads (45.6 mm) are reliable sealing solutions developed for glass containers requiring consistent closure and product protection. They help create a secure seal, reduce the risk of spills, and support safe handling during storage and distribution. Ideal for packaging applications in the pharmaceutical, food, cosmetic, and chemical industries.', '1791972341_6acf53f52b32a_Metallic Foil Seal Collection.png', '1791972341_6acf53f52c156_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791972341_6acf53f52cdbe_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4988, NULL, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28', 'approved'),
(142, 6, 56, 62, 'Glass Induction Wads 47.7 MM', 'glass-induction-wads-477-mm', 'Glass Induction Wads (47.7 mm) are precision-sized sealing liners designed to enhance the sealing efficiency of glass bottles and jars. They help protect packaged contents from moisture, dust, and external contamination while supporting reliable packaging performance. Suitable for a wide range of industrial, pharmaceutical, food, and cosmetic packaging needs.', '1791972549_6acf54c548283_Metallic Foil Seal Collection.png', '1791972549_6acf54c548ef5_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791972549_6acf54c549b0e_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4972, NULL, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57', 'approved'),
(143, 6, 56, 62, 'Glass Induction Wads 50.3 MM', 'glass-induction-wads-503-mm', 'Glass Induction Wads (50.3 mm) are durable sealing liners designed to provide dependable closure for glass bottles and jars. They support packaging security by helping prevent spills and reducing exposure to external contaminants. Suitable for pharmaceutical products, food items, cosmetics, and various industrial packaging applications.', '1791972775_6acf55a73efdc_Metallic Foil Seal Collection.png', '1791972775_6acf55a73fe3b_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1791972775_6acf55a740b37_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16', 'approved'),
(144, 6, 56, 62, 'Glass Induction Wads 51.5 MM', 'glass-induction-wads-515-mm', 'Glass Induction Wads (51.5 mm) are specially manufactured sealing liners that help ensure reliable closure and maintain the integrity of glass packaging. Designed for a proper fit, they assist in minimizing leakage and safeguarding contents during handling and transportation. These wads are suitable for pharmaceutical, food, cosmetic, and industrial container sealing applications.', '1792054355_6ad09453bd455_Metallic Foil Seal Collection.png', '1792054355_6ad09453be2c5_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792054355_6ad09453bf6bd_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35', 'approved'),
(145, 6, 56, 62, 'Glass Induction Wads 53.5 MM', 'glass-induction-wads-535-mm', 'Glass Induction Wads (53.5 mm) are specially designed sealing components for glass bottles and jars, offering dependable closure and improved packaging protection. They help preserve the quality of stored products by limiting exposure to external elements and supporting secure container sealing. Suitable for pharmaceutical, food, cosmetic, and chemical packaging requirements.', '1792054570_6ad0952ad91c0_Metallic Foil Seal Collection.png', '1792054570_6ad0952ad9f52_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792054570_6ad0952adadea_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49955, NULL, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10', 'approved'),
(146, 6, 56, 62, 'Glass Induction Wads 55.6MM', 'glass-induction-wads-556mm', 'Glass Induction Wads (55.6 mm) are quality sealing liners developed for larger glass bottles and containers. They provide reliable sealing performance, help maintain product purity, and reduce the chances of leakage during storage and transportation. These wads are suitable for pharmaceutical, food, cosmetic, and specialty chemical packaging applications.', '1792054760_6ad095e817bae_Metallic Foil Seal Collection.png', '1792054760_6ad095e8188a3_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792054760_6ad095e81956f_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49720, NULL, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20', 'approved'),
(147, 6, 56, 62, 'Glass Induction Wads 57.4MM', 'glass-induction-wads-574mm', 'Glass Induction Wads (57.4 mm) are precision-designed sealing liners that support secure packaging for wide-mouth glass bottles and jars. They help maintain closure integrity, protect contents from external contamination, and improve product safety during distribution. Ideal for pharmaceutical formulations, food products, cosmetics, and industrial liquids.', '1792055030_6ad096f610f39_Metallic Foil Seal Collection.png', '1792055030_6ad096f611c02_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792055030_6ad096f612841_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49450, NULL, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50', 'approved'),
(148, 6, 56, 62, 'Glass Induction Wads 58.2 MM', 'glass-induction-wads-582-mm', 'Glass Induction Wads (58.2 mm) are dependable sealing liners designed to enhance the closure performance of glass containers. They help safeguard packaged contents, support leak prevention, and maintain packaging reliability throughout storage and handling. Suitable for bottles and jars used in pharmaceutical, food, personal care, and chemical industries.', '1792055293_6ad097fd38b2c_Metallic Foil Seal Collection.png', '1792055293_6ad097fd3a18d_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792055293_6ad097fd3b221_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49920, NULL, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13', 'approved'),
(149, 6, 56, 62, 'Glass Induction Wads 61.8 MM', 'glass-induction-wads-618-mm', 'Glass Induction Wads (61.8 mm) are specially sized sealing liners designed for glass containers requiring consistent and dependable closure. They help protect the contents from external impurities, minimize leakage risks, and support product integrity during storage and transit. These wads are suitable for packaging applications across the pharmaceutical, food, cosmetic, and chemical sectors.', '1792055484_6ad098bcc7447_Metallic Foil Seal Collection.png', '1792055484_6ad098bcc8097_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792055484_6ad098bcc8c47_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49780, NULL, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24', 'approved'),
(150, 6, 56, 62, 'Glass Induction Wads 64.3 MM', 'glass-induction-wads-643-mm', 'Glass Induction Wads (64.3 mm) are expertly designed sealing liners for glass bottles and jars, providing a dependable solution for maintaining packaging integrity. Their precise sizing supports effective closure, helping protect stored products and reduce the risk of leakage or contamination. Suitable for large-capacity containers used in food, pharmaceutical, cosmetic, and industrial applications.', '1792055727_6ad099af48a7a_Metallic Foil Seal Collection.png', '1792055727_6ad099af497dc_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792055727_6ad099af4a440_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49875, NULL, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27', 'approved'),
(151, 6, 56, 62, 'Glass Induction Wads 66.8 MM', 'glass-induction-wads-668-mm', 'Glass Induction Wads (66.8 mm) are high-performance sealing liners developed for wide-diameter glass containers. They support secure packaging by helping maintain closure stability and protect contents from external exposure. Designed for versatile packaging needs, these wads are suitable for food products, pharmaceutical preparations, cosmetics, and various industrial materials.', '1792055924_6ad09a742fafd_Metallic Foil Seal Collection.png', '1792055924_6ad09a7430b32_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792055924_6ad09a743183b_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 47950, NULL, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44', 'approved'),
(152, 6, 56, 62, 'Glass Induction Wads 67.7 MM', 'glass-induction-wads-677-mm', 'Glass Induction Wads (67.7 mm) are specially sized sealing liners that help deliver consistent closure performance for glass bottles and jars. They assist in preserving the quality of packaged contents while reducing the risk of spills and unwanted external exposure. Suitable for manufacturers seeking reliable sealing solutions for food, healthcare, personal care, and industrial packaging.', '1792056367_6ad09c2f7b29b_Metallic Foil Seal Collection.png', '1792056367_6ad09c2f7c0f8_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792056367_6ad09c2f7cede_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49520, NULL, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07', 'approved');
INSERT INTO `products` (`id`, `category_id`, `sub_category_id`, `sub_sub_category_id`, `name`, `slug`, `description`, `image`, `image2`, `image3`, `image4`, `image5`, `image6`, `youtube_link`, `pdf`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `price`, `quantity`, `slab_id`, `created_at`, `updated_at`, `approval_status`) VALUES
(153, 6, 56, 62, 'Glass Induction Wads 69.2 MM', 'glass-induction-wads-692-mm', 'Glass Induction Wads (69.2 mm) are durable sealing liners designed for glass containers that require dependable sealing and packaging protection. They help maintain container closure, minimize product leakage, and support safe storage and transportation. These wads are suitable for a variety of packaging needs across the pharmaceutical, food processing, cosmetic, and chemical industries.', '1792056605_6ad09d1deaeb7_Metallic Foil Seal Collection.png', '1792056605_6ad09d1dec024_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792056605_6ad09d1ded087_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49910, NULL, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05', 'approved'),
(154, 6, 56, 62, 'Glass Induction Wads 73 MM', 'glass-induction-wads-73-mm', 'Glass Induction Wads (73 mm) are specially designed sealing liners for large-mouth glass bottles and jars, offering reliable closure support for diverse packaging requirements. They help reduce the risk of leakage, maintain container hygiene, and protect product quality during storage and distribution. Ideal for food, pharmaceutical, cosmetic, and industrial packaging applications.', '1792056984_6ad09e98dd0e1_Metallic Foil Seal Collection.png', '1792056984_6ad09e98dde7e_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792056984_6ad09e98deb62_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49950, NULL, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24', 'approved'),
(155, 6, 56, 62, 'Glass Induction Wads 76 MM', 'glass-induction-wads-76-mm', 'Glass Induction Wads (76 mm) are precision-sized sealing liners developed for large-diameter glass containers. They support effective sealing, help preserve the quality of packaged contents, and minimize the chances of leakage during handling and transportation. Suitable for jars and bottles used in food processing, pharmaceuticals, cosmetics, and industrial packaging.', '1792057370_6ad0a01adbec6_Metallic Foil Seal Collection.png', '1792057370_6ad0a01adcb47_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792057370_6ad0a01add7b1_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 49250, NULL, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50', 'approved'),
(156, 6, 56, 62, 'Glass Induction Wads 78.3 MM', 'glass-induction-wads-783-mm', 'Glass Induction Wads (78.3 mm) are reliable sealing liners designed for wide-mouth glass jars and containers. They help create a secure closure, protect contents from external contaminants, and support packaging stability during storage and distribution. Ideal for manufacturers in the food, pharmaceutical, cosmetic, and chemical industries seeking effective container-sealing solutions.', '1792057600_6ad0a10099014_Metallic Foil Seal Collection.png', '1792057600_6ad0a1009a2a3_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792057600_6ad0a1009b27b_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4973, NULL, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40', 'approved'),
(157, 6, 56, 62, 'Glass Induction Wads 80.3 MM', 'glass-induction-wads-803-mm', 'Glass Induction Wads (80.3 mm) are specially sized sealing liners designed for large glass jars and containers. They help maintain a secure seal, support product protection, and reduce the risk of leakage during storage and transportation. Suitable for packaging applications in the food, pharmaceutical, cosmetic, and chemical industries.', '1792057974_6ad0a276366c1_Metallic Foil Seal Collection.png', '1792057974_6ad0a27637581_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792057974_6ad0a27638232_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4992, NULL, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54', 'approved'),
(158, 6, 56, 62, 'Glass Induction Wads 81.9 MM', 'glass-induction-wads-819-mm', 'Glass Induction Wads (81.9 mm) are engineered sealing liners developed for large-diameter glass containers requiring dependable closure performance. They help preserve the condition of packaged products by limiting external exposure and supporting secure sealing. These liners are suitable for wide-mouth jars used in food packaging, pharmaceuticals, cosmetics, and industrial applications.', '1792058203_6ad0a35b4a353_Metallic Foil Seal Collection.png', '1792058203_6ad0a35b4b10f_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792058203_6ad0a35b4bd9c_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-29 05:57:17', '2026-10-29 11:27:17', 'approved'),
(159, 6, 56, 62, 'Glass Induction Wads 82.9 MM', 'glass-induction-wads-829-mm', 'Glass Induction Wads (82.9 mm) are quality sealing liners designed to fit large-mouth glass containers and provide dependable packaging protection. They help maintain closure efficiency, reduce the possibility of spills, and protect contents during storage and transit. Suitable for food jars, pharmaceutical containers, cosmetic products, and industrial packaging requirements.', '1792058350_6ad0a3ee4b189_Metallic Foil Seal Collection.png', '1792058350_6ad0a3ee4bf64_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792058350_6ad0a3ee4cbc4_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4972, NULL, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10', 'approved'),
(160, 6, 56, 62, 'Glass Induction Wads 85.5 MM', 'glass-induction-wads-855-mm', 'Glass Induction Wads (85.5 mm) are specially manufactured sealing liners for wide-diameter glass jars and bottles. Designed to support consistent sealing performance, they help safeguard packaged contents and maintain container integrity throughout handling and distribution. These wads are suitable for food processing, pharmaceutical packaging, personal care products, and various industrial uses.', '1792058523_6ad0a49b6b7ee_Metallic Foil Seal Collection.png', '1792058523_6ad0a49b6c913_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792058523_6ad0a49b6d989_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4820, NULL, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03', 'approved'),
(161, 6, 56, 62, 'Glass Induction Wads 87.4 MM', 'glass-induction-wads-874-mm', 'Glass Induction Wads (87.4 mm) are dependable sealing liners designed for large glass jars and containers requiring effective closure support. They help protect products from external exposure, maintain packaging quality, and minimize leakage risks during transportation and storage. Ideal for packaging bulk food products, pharmaceutical formulations, cosmetics, and industrial materials.', '1792059376_6ad0a7f0d4f16_Metallic Foil Seal Collection.png', '1792059376_6ad0a7f0d5ff4_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792059376_6ad0a7f0d6cd7_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4980, NULL, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16', 'approved'),
(162, 6, 56, 62, 'Glass Induction Wads 88.3 MM', 'glass-induction-wads-883-mm', 'Glass Induction Wads (88.3 mm) are precision-sized liners developed to support secure sealing in large glass containers. They help maintain the freshness and integrity of packaged contents while providing an additional barrier against external contaminants. Suitable for wide-mouth jars used in food, healthcare, personal care, and chemical packaging industries.', '1792059569_6ad0a8b1af3af_Metallic Foil Seal Collection.png', '1792059569_6ad0a8b1b019e_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792059569_6ad0a8b1b0eef_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 3795, NULL, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29', 'approved'),
(163, 6, 56, 62, 'Glass Induction Wads 95.5 MM', 'glass-induction-wads-955-mm', 'Glass Induction Wads (95.5 mm) are specially designed sealing liners for extra-wide glass jars and containers. They support reliable closure, help reduce product spillage, and protect contents from external contamination during storage and distribution. Suitable for large-format packaging across food processing, pharmaceuticals, cosmetics, and industrial sectors.', '1792059790_6ad0a98e587a1_Metallic Foil Seal Collection.png', '1792059790_6ad0a98e59552_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792059790_6ad0a98e5a4bc_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4950, NULL, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10', 'approved'),
(164, 6, 56, 62, 'Glass Induction Wads 98.3 MM', 'glass-induction-wads-983-mm', 'Glass Induction Wads (98.3 mm) are robust sealing liners developed for large-diameter glass jars and containers. They provide dependable closure support, help preserve stored product quality, and reduce the risk of leakage during handling and transportation. Ideal for packaging applications requiring effective sealing in the food, pharmaceutical, cosmetic, and chemical industries.', '1792059991_6ad0aa57cb53f_Metallic Foil Seal Collection.png', '1792059991_6ad0aa57cc2a3_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792059991_6ad0aa57ccf9b_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4758, NULL, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31', 'approved'),
(165, 6, 56, 62, 'Glass Induction Wads 102 MM', 'glass-induction-wads-102-mm', 'Glass Induction Wads (102 mm) are specially designed sealing liners for extra-large glass jars and containers. They help maintain a secure closure, protect packaged contents from external impurities, and support safe storage and handling. Suitable for bulk packaging applications in the food, pharmaceutical, cosmetic, and chemical industries.', '1792060148_6ad0aaf46edbc_Metallic Foil Seal Collection.png', '1792060148_6ad0aaf46fec7_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792060148_6ad0aaf470f09_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4844, NULL, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08', 'approved'),
(166, 6, 56, 62, 'Glass Induction Wads 108.6MM', 'glass-induction-wads-1086mm', 'Glass Induction Wads (108.6 mm) are precision-sized sealing liners designed for extra-wide glass containers. They help improve closure reliability, safeguard contents against external contaminants, and maintain packaging integrity during storage and transportation. These wads are suitable for large-capacity jars used in food processing, pharmaceutical packaging, cosmetics, and industrial applications.', '1792060292_6ad0ab845c0a8_Metallic Foil Seal Collection.png', '1792060292_6ad0ab845ce24_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792060292_6ad0ab845dbd0_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', 4912, NULL, 1, '2026-11-24 07:20:08', '2026-11-24 12:50:08', 'approved'),
(167, 6, 56, 62, 'Glass Induction Wads  118.7 MM', 'glass-induction-wads-1187-mm', 'Glass Induction Wads (118.7 mm) are specially sized sealing liners developed for extra-large glass jars and wide-mouth containers. They support dependable closure, help minimize leakage, and protect packaged contents during storage and distribution. Suitable for bulk packaging requirements across the food, pharmaceutical, cosmetic, and chemical industries.', '1792060432_6ad0ac1041f78_Metallic Foil Seal Collection.png', '1792060432_6ad0ac1042ce4_Metallic Foil Seal Collection.png', NULL, NULL, NULL, NULL, NULL, 'glass-induction-wads/1792060432_6ad0ac1043b85_PRICE LIST FOR INDUCTION SEALING WADS 01.06.2026.pdf', 'Glass Induction Wads 118.7 MM for Bottle Sealing and Packaging', 'Glass Induction Wads 118.7 MM | Bottle Sealing Wads', 'Buy premium glass induction wads 118.7 mm for secure, leak-proof bottle sealing. Ideal for packaging applications, ensuring product protection and freshness.', 'Glass Induction Wads 118.7 MM, Glass Induction Wads, Induction Sealing Wads, Bottle Sealing Wads, Induction Sealing Liners, Glass Bottle Seals, Packaging Sealing Materials, Induction Wads Manufacturer.', 'https://www.bajajholographics.com/product/single-product.php?slug=glass-induction-wads-1187-mm', 'Glass Induction Wads 118.7 MM – Premium Bottle Sealing Solution', 'Ensure reliable bottle sealing with Glass Induction Wads 118.7 MM. Designed for secure packaging, product protection, and dependable sealing performance.', '1794900294_6afc014692456_1792060432_6ad0ac1041f78_Metallic Foil Seal Collection.png', 'website', 'index, follow', '1', 4851, NULL, 1, '2026-11-17 07:24:54', '2026-11-17 12:54:54', 'approved'),
(168, 2, 37, 22, 'Transparent Hot Melt Adhesive Film', 'transparent-hot-melt-adhesive-film', 'Transparent Hot Melt Adhesive Film is a solid, thermoplastic adhesive sheet that melts when heated and solidifies upon cooling to create a high-strength, invisible bond between multi-layer materials. Widely used in the apparel, automotive, electronics, and footwear industries, this film serves as an eco-friendly alternative to traditional liquid glues and solvent-based adhesives', '1793265193_6ae30e295506e_hot-adhesive-flims.jfif', '1793265193_6ae30e29555e0_hot-adhesive-flims-2.jfif', NULL, NULL, NULL, NULL, NULL, NULL, 'Transparent Hot Melt Adhesive Film for Bonding, Lamination and Packaging', 'Transparent Hot Melt Adhesive Film | Bonding Film', 'Explore transparent hot melt adhesive film for strong bonding, lamination and packaging applications. Ideal for industrial, textile and product assembly use.', 'transparent hot melt adhesive film, hot melt adhesive film, transparent adhesive film, heat activated adhesive film, thermoplastic adhesive film, hot melt bonding film, industrial adhesive film, transparent bonding film, heat seal adhesive film, lamination adhesive film, packaging adhesive film', 'https://www.bajajholographics.com/product/single-product.php?slug=transparent-hot-melt-adhesive-film', 'Transparent Hot Melt Adhesive Film | Industrial Bonding', 'Discover transparent hot melt adhesive film for reliable bonding, heat sealing and lamination. Suitable for industrial, textile and packaging applications.', NULL, 'website', 'index, follow', '1', NULL, NULL, NULL, '2026-11-17 07:21:22', '2026-11-17 12:51:22', 'approved'),
(169, 1, 64, 68, 'Genuine Genuine Oval Hologram', 'genuine-oval-hologram', 'Genuine Genuine Oval Hologram', '1794563440_6af6dd70755f1_d.jpeg', '1794563440_6af6dd7075712_e.jpeg', '1794554393_6af6ba19971ab_WhatsApp Image 2026-11-12 at 5.33.06 PM.jpeg', NULL, NULL, NULL, NULL, NULL, 'Genuine Oval Hologram Labels for Product Security and Authentication', 'Genuine Oval Hologram | Security Hologram Labels', 'Explore genuine oval hologram labels for product authentication, brand protection and anti-counterfeiting. Ideal for secure packaging and product labeling.', 'genuine oval hologram, oval hologram labels, genuine oval hologram stickers, oval security hologram, stock hologram, security hologram labels, anti-counterfeit holograms, product authentication labels, holographic security stickers, brand protection labels', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-oval-hologram', 'Genuine Oval Hologram Labels | Product Security', 'Discover genuine oval hologram labels designed for product authentication, brand protection and anti-counterfeiting applications. Ideal for secure product packaging.', NULL, 'website', 'index, follow', '1', 800, 1, 1, '2026-11-27 09:20:39', '2026-11-27 14:50:39', 'approved'),
(170, 1, 64, 68, 'Genunie-genuine-circle-hologram', 'genuine-circle-hologram', 'Genunie-genuine-circle-hologram', '1794563178_6af6dc6af30f4_v24.jpeg', '1794563178_6af6dc6af338e_v24.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Genuine Circle Hologram Labels for Product Security and Authentication', 'Genuine Circle Hologram | Security Hologram Labels', 'Explore genuine circle hologram labels for product authentication, brand protection and anti-counterfeiting. Ideal for secure packaging and product labeling.', 'genuine circle hologram, circle hologram labels, genuine hologram stickers, circular security hologram, stock hologram, security hologram labels, anti-counterfeit holograms, product authentication labels, holographic security stickers, brand protection labels', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-circle-hologram', 'Genuine Circle Hologram Labels | Product Security', 'Discover genuine circle hologram labels designed for product authentication, brand protection and anti-counterfeiting applications. Ideal for secure product packaging.', '1794560286_og_6af6d11e087c8_v24.jpeg', 'website', 'index, follow', '1', 800, 1, 1, '2026-11-27 09:20:07', '2026-11-27 14:50:07', 'approved'),
(171, 1, 64, 68, 'Genunie Genuine Rounded Corner Rectangular Hologram', 'genuine-rounded-corner-rectangul-hologram', 'Genunie Genuine Rounded Corner Rectangul Hologram', '1794562585_6af6da19925b8_Rectunglar-hologram.jpeg', '1794562585_6af6da1992869_Rectunglar-hologram.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Genuine Rounded Corner Rectangular Hologram Labels for Product Security', 'Rounded Corner Rectangular Hologram Labels', 'Explore rounded corner rectangular hologram labels for product authentication, brand protection and anti-counterfeiting. Ideal for secure packaging applications.', 'rounded corner rectangular hologram, rectangular hologram labels, genuine hologram labels, rounded rectangle hologram stickers, security hologram labels, stock hologram, anti-counterfeit hologram stickers, product authentication labels, holographic security stickers, brand protection labels', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-rounded-corner-rectangul-hologram', 'Rounded Corner Rectangular Hologram | Security Labels', 'Discover rounded corner rectangular hologram labels for product security, authentication and brand protection. Suitable for secure packaging and anti-counterfeiting applications.', '1794561139_og_6af6d47319bf0_Rectunglar-hologram.jpeg', 'website', 'index, follow', '1', 850, 1, 1, '2026-11-27 09:19:44', '2026-11-27 14:49:44', 'approved'),
(172, 1, 64, 68, 'Genuine-genuine-square-hologram', 'genuine-square-hologram', 'genuine-genuine-square-hologram', '1794569781_6af6f6350189a_f.jpeg', '1794569781_6af6f63501c70_g.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, 'Genuine Square Hologram Labels for Product Security and Authentication', 'Genuine Square Hologram | Security Hologram Labels', 'Explore genuine square hologram labels for product authentication, brand protection and anti-counterfeiting. Ideal for secure packaging and product labeling.', 'genuine square hologram, square hologram labels, genuine hologram stickers, square security hologram, stock hologram, security hologram labels, anti-counterfeit holograms, product authentication labels, holographic security stickers, brand protection labels', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-square-hologram', 'Genuine Square Hologram Labels | Product Security', 'Discover genuine square hologram labels designed for product authentication, brand protection and anti-counterfeiting applications. Ideal for secure product packaging.', NULL, 'website', 'index, follow', '1', 888, NULL, NULL, '2026-11-27 09:19:24', '2026-11-27 14:49:24', 'approved'),
(173, 1, 64, 68, 'Genunie Genuine Hexaganal Hologram', 'genuine-hexaganal-hologram', 'Genunie Genuine Hexagonal Hologram', '1794634109_6af7f17ddd2a3_h-1.jpeg', '1794634109_6af7f17ddd66c_h-3.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Genuine Hexagonal Hologram Labels | Security Stickers', 'Buy genuine hexagonal hologram labels for product authentication, brand protection and anti-counterfeiting. Ideal for secure packaging and product labeling.', 'genuine hexagonal hologram, hexagonal hologram labels, stock hologram, security hologram labels, holographic stickers, anti-counterfeit labels, genuine hologram stickers, product authentication labels, brand protection labels', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-hexaganal-hologram', 'Genuine Hexagonal Hologram Labels for Product Security', 'Protect your products with genuine hexagonal hologram labels. Ideal for authentication, brand protection, secure packaging and anti-counterfeiting applications.', NULL, 'website', 'index, follow', '1', 800, 1, 1, '2026-11-23 11:23:42', '2026-11-23 16:53:42', 'approved'),
(174, 1, 64, 72, 'Genuine Circle Transparent Hologram', 'genuine-circle-transparent-hologram', 'Genunie Genuine Circle Transparent Hologram', '1795436263_6b042ee716588_2.jpg', '1794636970_6af7fcaab3baa_J.jpeg', '1794636970_6af7fcaab3d12_K.jpeg', NULL, NULL, NULL, NULL, NULL, 'Genuine circle transparent hologram sticker for brand protection', 'Genuine Circle Transparent Hologram | Bajaj Holographics', 'Buy Genuine Circle Transparent Hologram stickers for brand protection and anti-counterfeiting. Ready stock, bulk supply in India. Get a quote.', 'genuine hologram sticker, circle transparent hologram, stock hologram, security hologram label, anti-counterfeiting hologram', 'https://www.bajajholographics.com/product/single-product.php?slug=genuine-circle-transparent-hologram', 'Genuine Circle Transparent Hologram | Bajaj Holographics', 'Genuine circle transparent hologram stickers for brand protection and anti-counterfeiting. Ready stock and bulk supply across India.', NULL, 'website', 'index, follow', '1', 800, 1, 1, '2026-11-24 07:19:12', '2026-11-24 12:49:12', 'approved');

-- --------------------------------------------------------

--
-- Table structure for table `product_new`
--

CREATE TABLE `product_new` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(100) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `price` decimal(10,2) NOT NULL DEFAULT 0.00,
  `unit` varchar(100) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `product_new`
--

INSERT INTO `product_new` (`id`, `name`, `slug`, `category`, `description`, `price`, `unit`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Custom Hologram Labels', 'custom-hologram-labels', 'SECURITY LABEL', 'Custom holographic labels for brand protection.', 999.00, '1000 pcs', 'products/4.jpg', 1, '2026-08-11 09:00:14', '2026-08-11 09:00:14'),
(2, '3D Hologram Stickers', '3d-hologram-stickers', '3D HOLOGRAM', 'Premium 3D stickers for packaging and branding.', 1499.00, '1000 pcs', 'products/3D Hologram Stickers.jpeg', 1, '2026-08-11 09:00:14', '2026-08-18 09:50:55'),
(3, 'Security Hologram Labels', 'security-hologram-labels', 'ANTI-COUNTERFEIT', 'Advanced security labels for authentication.', 1999.00, '1000 pcs', 'products/3.jpg', 1, '2026-08-11 09:00:14', '2026-08-18 09:49:10'),
(4, 'Hologram Sticker Roll', 'hologram-sticker-roll', 'STICKER ROLL', 'High-volume holographic sticker solution.', 2499.00, 'Roll', 'products/1.jpg', 1, '2026-08-11 09:00:14', '2026-08-11 09:00:14'),
(5, 'Custssssom Hologram Labelssss', 'custosssm-hologram-labelssss', 'SECURITY LABEL', 'Custom holographic labels for brand protection.', 999.00, '1000 pcs', 'products/4.jpg', 1, '2026-08-11 09:00:14', '2026-08-11 09:00:14'),
(6, '3D Holsssosgram Stickers', '3d-hologram-sssstickers', '3D HOLOsssdxGRAM', 'Premium 3D stickers for packaging and branding.', 1499.00, '1000 pcs', 'products/3D Hologram Stickers.jpeg', 1, '2026-08-11 09:00:14', '2026-08-18 09:50:55');

-- --------------------------------------------------------

--
-- Table structure for table `product_specifications`
--

CREATE TABLE `product_specifications` (
  `id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `variable` varchar(255) NOT NULL,
  `value` text NOT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `product_specifications`
--

INSERT INTO `product_specifications` (`id`, `product_id`, `variable`, `value`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(264, 69, 'Number of head', 'Single of head', 1, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(265, 69, 'Overall Size', '500x1000x1300', 2, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(266, 69, 'Punch Speed', '0~420times/min', 3, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(267, 69, '(colored plastic Film)', '125MM', 4, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(268, 69, 'Power', '220V / 50HZ', 5, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(269, 69, 'Counting length', '0~99999x10x100', 6, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(270, 69, 'Tamping device', 'Bilithic Type', 7, 1, '2026-09-26 10:33:23', '2026-09-26 10:33:23'),
(271, 70, 'Model Name/Number', 'BHI-TMS-300', 1, 1, '2026-09-26 11:10:06', '2026-09-26 11:10:06'),
(272, 70, 'Usage/Application', 'Tape Slitting', 2, 1, '2026-09-26 11:10:06', '2026-09-26 11:10:06'),
(273, 70, 'Brand', 'Bajaj', 3, 1, '2026-09-26 11:10:06', '2026-09-26 11:10:06'),
(274, 70, 'Power Consumption', '1 HP/AC/220V', 4, 1, '2026-09-26 11:10:06', '2026-09-26 11:10:06'),
(275, 70, 'Size Of Machine', '300 mm', 5, 1, '2026-09-26 11:10:06', '2026-09-26 11:10:06'),
(343, 80, 'UNWIND AND REWIND ROLL DIA', '300 MM (Max.)', 1, 1, '2026-09-29 09:37:13', '2026-09-29 09:37:13'),
(344, 80, 'MODEL', 'BHI-HLA-350', 2, 1, '2026-09-29 09:37:13', '2026-09-29 09:37:13'),
(345, 80, 'MAIN MOTOR', '1/4 HP', 3, 1, '2026-09-29 09:37:13', '2026-09-29 09:37:13'),
(346, 80, 'ALLOWABLE WIDTH', '10~100 MM', 4, 1, '2026-09-29 09:37:13', '2026-09-29 09:37:13'),
(377, 95, 'Size', '10x10mm', 1, 1, '2026-10-01 07:28:10', '2026-10-01 07:28:10'),
(378, 95, 'Pattern', 'Standard', 2, 1, '2026-10-01 07:28:10', '2026-10-01 07:28:10'),
(379, 95, 'Usage/Application', 'Security', 3, 1, '2026-10-01 07:28:10', '2026-10-01 07:28:10'),
(461, 96, 'Packaging Type', 'Single', 1, 1, '2026-10-10 09:26:03', '2026-10-10 09:26:03'),
(462, 96, 'Voltage', '220 V', 2, 1, '2026-10-10 09:26:03', '2026-10-10 09:26:03'),
(463, 96, 'Country of Origin', 'Made in India', 3, 1, '2026-10-10 09:26:03', '2026-10-10 09:26:03'),
(467, 97, 'Standard Widths', '48 mm', 1, 1, '2026-10-10 10:08:22', '2026-10-10 10:08:22'),
(468, 97, 'Standard Lengths', '40 - 100 meter', 2, 1, '2026-10-10 10:08:22', '2026-10-10 10:08:22'),
(469, 98, 'BOPP', 'The most popular industrial and e-commerce box-sealing tape.', 1, 1, '2026-10-10 10:39:32', '2026-10-10 10:39:32'),
(470, 98, 'Paper', 'Eco-friendly, biodegradable', 2, 1, '2026-10-10 10:39:32', '2026-10-10 10:39:32'),
(471, 98, 'Transparent', 'Plain single-sided adhesive films', 3, 1, '2026-10-10 10:39:32', '2026-10-10 10:39:32'),
(472, 98, 'Widths', '24 mm', 4, 1, '2026-10-10 10:39:32', '2026-10-10 10:39:32'),
(473, 98, 'Lengths', '20 m', 5, 1, '2026-10-10 10:39:32', '2026-10-10 10:39:32'),
(493, 101, 'Color', 'Silver', 1, 1, '2026-10-10 12:01:48', '2026-10-10 12:01:48'),
(494, 101, 'Material', 'Foam wads', 2, 1, '2026-10-10 12:01:48', '2026-10-10 12:01:48'),
(495, 101, 'Shape', 'Round', 3, 1, '2026-10-10 12:01:48', '2026-10-10 12:01:48'),
(496, 101, 'Design', 'Plain', 4, 1, '2026-10-10 12:01:48', '2026-10-10 12:01:48'),
(503, 102, 'Material', 'PVC, PET, BOPP, OPE FILM', 1, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(504, 102, 'Color', 'Clear, solid red, red liner, solid gold, gold line, solid silver, silver line, metallized gold/silve', 2, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(505, 102, 'Application', 'Cigarettes, cosmetic, cards, food, medicines, stationery, audio-visual products etc.', 3, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(506, 102, 'Packing', 'Roll or sheet in polybag or shrink wrap, master carton', 4, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(507, 102, 'Surface', 'Color, holographic, logo', 5, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(508, 102, 'Color, holographic, logo Glue', 'Single side Self-adhesive', 6, 1, '2026-10-12 06:06:33', '2026-10-12 06:06:33'),
(509, 104, 'Embossing Type', 'Soft', 1, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(510, 104, 'Material Type', 'BOPP/LD/PVC', 2, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(511, 104, 'Image Size (Maximum)', '1600mmx600mm Repeat', 3, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(512, 104, 'Embossing Speed (Max.)', '50 Meters/Minute', 4, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(513, 104, 'Power Supply', '60KW (220/110 Volts)', 5, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(514, 104, 'Dimension (LXWXH)', '10\' X 8\' X 6\'', 6, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(515, 104, 'Weight', '8000 Kgs.', 7, 1, '2026-10-12 06:41:01', '2026-10-12 06:41:01'),
(584, 100, 'Wad Type', 'Single Piece', 1, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(585, 100, 'Diameter', '119mm', 2, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(586, 100, 'Thickness', '0.8mm', 3, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(587, 100, 'Material', 'Round', 4, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(588, 100, 'Pattern', 'Round', 5, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(589, 100, 'Shape', 'Round', 6, 1, '2026-10-12 09:14:12', '2026-10-12 09:14:12'),
(593, 109, 'Technology', 'E-beam Technology', 1, 1, '2026-10-12 09:37:15', '2026-10-12 09:37:15'),
(594, 109, 'Resolution', 'Ultra-High Resolution', 2, 1, '2026-10-12 09:37:15', '2026-10-12 09:37:15'),
(595, 109, 'Security Features', 'Micro-text, Nano-text, Concealed Images', 3, 1, '2026-10-12 09:37:15', '2026-10-12 09:37:15'),
(612, 112, 'Anti-Counterfeit Features', 'Holographic, Fretwork, and Miniature Characters', 1, 1, '2026-10-12 10:01:29', '2026-10-12 10:01:29'),
(613, 112, 'Security Technology', 'Advanced Laser Anti-Counterfeit Technology', 2, 1, '2026-10-12 10:01:29', '2026-10-12 10:01:29'),
(614, 112, 'Customization', 'Single or Multiple Integrated Security Features', 3, 1, '2026-10-12 10:01:29', '2026-10-12 10:01:29'),
(615, 113, 'Product Type', 'Self-Adhesive Holographic Tape', 1, 1, '2026-10-12 10:07:04', '2026-10-12 10:07:04'),
(616, 113, 'Application', 'Sealing Packets, Packages, and Containers', 2, 1, '2026-10-12 10:07:04', '2026-10-12 10:07:04'),
(617, 113, 'Packaging Efficiency', 'Faster Sealing for Bulk Packaging', 3, 1, '2026-10-12 10:07:04', '2026-10-12 10:07:04'),
(647, 72, 'Tape Width', '<20 mm', 1, 1, '2026-10-13 05:49:50', '2026-10-13 05:49:50'),
(648, 72, 'Tape Length', '>50 m', 2, 1, '2026-10-13 05:49:50', '2026-10-13 05:49:50'),
(649, 72, 'Color', 'Red', 3, 1, '2026-10-13 05:49:50', '2026-10-13 05:49:50'),
(650, 72, 'Usage/Application', 'Double Side Bonding', 4, 1, '2026-10-13 05:49:50', '2026-10-13 05:49:50'),
(651, 72, 'Tape Type', 'Adhesive', 5, 1, '2026-10-13 05:49:50', '2026-10-13 05:49:50'),
(780, 84, 'Model', 'BPM-CL-300', 1, 1, '2026-10-14 05:31:25', '2026-10-14 05:31:25'),
(781, 84, 'Machine Working Width', '300mm', 2, 1, '2026-10-14 05:31:25', '2026-10-14 05:31:25'),
(782, 84, 'Material in lamination', 'Paper, film, foil', 3, 1, '2026-10-14 05:31:25', '2026-10-14 05:31:25'),
(783, 79, 'MODEL', 'BHI-RRLP-300', 1, 1, '2026-10-14 05:32:08', '2026-10-14 05:32:08'),
(784, 79, 'MAXIMUM MARKING SPEED', '7000 MM/S', 2, 1, '2026-10-14 05:32:08', '2026-10-14 05:32:08'),
(785, 79, 'MINIMUM LINE WIDTH', '0.03MM Minimum character size 0.2mm', 3, 1, '2026-10-14 05:32:08', '2026-10-14 05:32:08'),
(786, 81, 'MODEL NO.', 'BHI-HE-150', 1, 1, '2026-10-14 05:32:40', '2026-10-14 05:32:40'),
(787, 81, 'SHIM TYPE', 'HARD', 2, 1, '2026-10-14 05:32:40', '2026-10-14 05:32:40'),
(788, 81, 'MATERIAL TYPE', 'POLYESTER', 3, 1, '2026-10-14 05:32:40', '2026-10-14 05:32:40'),
(789, 78, 'Model', 'BHI-PE-650-915', 1, 1, '2026-10-14 05:33:11', '2026-10-14 05:33:11'),
(790, 78, 'Sheet Size (mm)', '650mmx915mm', 2, 1, '2026-10-14 05:33:11', '2026-10-14 05:33:11'),
(791, 78, 'Embossing area', '615mmx880mm', 3, 1, '2026-10-14 05:33:11', '2026-10-14 05:33:11'),
(792, 85, 'Model', 'BHI-MS-300', 1, 1, '2026-10-14 05:33:47', '2026-10-14 05:33:47'),
(793, 85, 'CUTTING SPEED', '0~70 Meters /Min', 2, 1, '2026-10-14 05:33:47', '2026-10-14 05:33:47'),
(794, 85, 'MAX WINDING DIAMETER', '480 MM', 3, 1, '2026-10-14 05:33:47', '2026-10-14 05:33:47'),
(795, 106, 'MAIN MOTOR', '2 HP', 1, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(796, 106, 'HEATER', '13 KW', 2, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(797, 106, 'MAX. PRINTING WIDTH', '600 MM', 3, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(798, 106, 'ALLOWABLE WIDTH', '100~600 MM', 4, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(799, 106, 'UNWIND AND REWIND ROLL DIA', '700 MM (Max.)', 5, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(800, 106, 'UNWIND AND REWIND CORE I.D.', '76 MM', 6, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(801, 106, 'BLOWER', '2 H.P. A.C', 7, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(802, 106, 'PRINTING LENGTH', '250 MM-1000 MM', 8, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(803, 106, 'MAX. PRINTING SPEED', '95Meters/min', 9, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(804, 106, 'DIMENTION', '2200 x 1200 x 2500 MM', 10, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(805, 106, 'WEIGHT', '2500 Kgs (2.5 Ton)', 11, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(806, 106, 'TOTAL POWER REQUIREMENT', '15 K.W.', 12, 1, '2026-10-14 05:34:22', '2026-10-14 05:34:22'),
(1010, 108, 'Total Quantity No.', '50000 Pcs', 1, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1011, 108, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1012, 108, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1013, 108, 'SIZES(MM)', '18.6 MM', 4, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1014, 108, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1015, 108, 'Per Pices Price', '10 Paisa per Pcs', 6, 1, '2026-10-15 04:22:09', '2026-10-15 04:22:09'),
(1022, 121, 'Total Quantity No.', '50000 Pcs', 1, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1023, 121, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1024, 121, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1025, 121, 'SIZES(MM)', '19.2 MM', 4, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1026, 121, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1027, 121, 'Per Pices Price', '10 Paisa per Pcs', 6, 1, '2026-10-15 04:23:00', '2026-10-15 04:23:00'),
(1028, 122, 'Total Quantity No.', '35000 Pcs', 1, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1029, 122, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1030, 122, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1031, 122, 'SIZES(MM)', '20 MM', 4, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1032, 122, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1033, 122, 'Per Pices Price', '14 Paisa per Pcs', 6, 1, '2026-10-15 04:23:18', '2026-10-15 04:23:18'),
(1034, 123, 'Total Quantity No.', '32000 Pcs', 1, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1035, 123, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1036, 123, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1037, 123, 'SIZES(MM)', '21.5 MM', 4, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1038, 123, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1039, 123, 'Per Pices Price', '15 Paisa per Pcs', 6, 1, '2026-10-15 04:23:45', '2026-10-15 04:23:45'),
(1040, 124, 'Total Quantity No.', '30000 Pcs', 1, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1041, 124, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1042, 124, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1043, 124, 'SIZES(MM)', '23 MM', 4, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1044, 124, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1045, 124, 'Per Pices Price', '16 Paisa per Pcs', 6, 1, '2026-10-15 04:24:24', '2026-10-15 04:24:24'),
(1046, 125, 'Total Quantity No.', '30000 Pcs', 1, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1047, 125, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1048, 125, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1049, 125, 'SIZES(MM)', '24.1 MM', 4, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1050, 125, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1051, 125, 'Per Pices Price', '16 Paisa per Pcs', 6, 1, '2026-10-15 04:25:01', '2026-10-15 04:25:01'),
(1052, 126, 'Total Quantity No.', '27000 Pcs', 1, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1053, 126, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1054, 126, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1055, 126, 'SIZES(MM)', '26.1 MM', 4, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1056, 126, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1057, 126, 'Per Pices Price', '18 Paisa per Pcs', 6, 1, '2026-10-15 04:25:21', '2026-10-15 04:25:21'),
(1058, 127, 'Total Quantity No.', '26000 Pcs', 1, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1059, 127, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1060, 127, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1061, 127, 'SIZES(MM)', '28.8 MM', 4, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1062, 127, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1063, 127, 'Per Pices Price', '19 Paisa per Pcs', 6, 1, '2026-10-15 04:25:41', '2026-10-15 04:25:41'),
(1064, 128, 'Total Quantity No.', '25000 Pcs', 1, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1065, 128, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1066, 128, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1067, 128, 'SIZES(MM)', '30.1MM', 4, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1068, 128, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1069, 128, 'Per Pices Price', '20 Paisa per Pcs', 6, 1, '2026-10-15 04:26:05', '2026-10-15 04:26:05'),
(1070, 129, 'Total Quantity No.', '22000 Pcs', 1, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1071, 129, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1072, 129, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1073, 129, 'SIZES(MM)', '31 MM', 4, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1074, 129, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1075, 129, 'Per Pices Price', '22 Paisa per Pcs', 6, 1, '2026-10-15 04:26:25', '2026-10-15 04:26:25'),
(1076, 130, 'Total Quantity No.', '21000 Pcs', 1, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1077, 130, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1078, 130, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1079, 130, 'SIZES(MM)', '32 MM', 4, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1080, 130, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1081, 130, 'Per Pices Price', '23 Paisa per Pcs', 6, 1, '2026-10-15 04:28:38', '2026-10-15 04:28:38'),
(1082, 131, 'Total Quantity No.', '17000 Pcs', 1, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1083, 131, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1084, 131, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1085, 131, 'SIZES(MM)', '33.3 MM', 4, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1086, 131, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1087, 131, 'Per Pices Price', '28 Paisa per Pcs', 6, 1, '2026-10-15 04:29:10', '2026-10-15 04:29:10'),
(1088, 132, 'Total Quantity No.', '15000 Pcs', 1, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1089, 132, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1090, 132, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1091, 132, 'SIZES(MM)', '34.5 MM', 4, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1092, 132, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1093, 132, 'Per Pices Price', '31 Paisa per Pcs', 6, 1, '2026-10-15 04:29:56', '2026-10-15 04:29:56'),
(1094, 133, 'Total Quantity No.', '14000 Pcs', 1, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1095, 133, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1096, 133, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1097, 133, 'SIZES(MM)', '35.1 MM', 4, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1098, 133, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1099, 133, 'Per Pices Price', '32 Paisa per Pcs', 6, 1, '2026-10-15 04:31:32', '2026-10-15 04:31:32'),
(1100, 134, 'Total Quantity No.', '14000 Pcs', 1, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1101, 134, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1102, 134, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1103, 134, 'SIZES(MM)', '35.5 MM', 4, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1104, 134, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1105, 134, 'Per Pices Price', '33 Paisa per Pcs', 6, 1, '2026-10-15 04:31:58', '2026-10-15 04:31:58'),
(1106, 135, 'Total Quantity No.', '14000 Pcs', 1, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1107, 135, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1108, 135, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1109, 135, 'SIZES(MM)', '36.5 MM', 4, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1110, 135, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1111, 135, 'Per Pices Price', '34 Paisa per Pcs', 6, 1, '2026-10-15 04:32:55', '2026-10-15 04:32:55'),
(1112, 136, 'Total Quantity No.', '14000 Pcs', 1, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1113, 136, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1114, 136, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1115, 136, 'SIZES(MM)', '38.5 MM', 4, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1116, 136, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1117, 136, 'Per Pices Price', '35 Paisa per Pcs', 6, 1, '2026-10-15 04:33:20', '2026-10-15 04:33:20'),
(1118, 137, 'Total Quantity No.', '13000 Pcs', 1, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1119, 137, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1120, 137, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1121, 137, 'SIZES(MM)', '38.5 MM', 4, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1122, 137, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1123, 137, 'Per Pices Price', '37 Paisa per Pcs', 6, 1, '2026-10-15 04:33:52', '2026-10-15 04:33:52'),
(1124, 138, 'Total Quantity No.', '12000 Pcs', 1, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1125, 138, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1126, 138, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1127, 138, 'SIZES(MM)', '41.6 MM', 4, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1128, 138, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1129, 138, 'Per Pices Price', '39 Paisa per Pcs', 6, 1, '2026-10-15 04:34:55', '2026-10-15 04:34:55'),
(1130, 139, 'Total Quantity No.', '12500 Pcs', 1, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1131, 139, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1132, 139, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1133, 139, 'SIZES(MM)', '38.5 MM', 4, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1134, 139, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1135, 139, 'Per Pices Price', '4 Paisa per Pcs', 6, 1, '2026-10-15 04:36:11', '2026-10-15 04:36:11'),
(1136, 140, 'Total Quantity No.', '12000 Pcs', 1, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1137, 140, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1138, 140, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1139, 140, 'SIZES(MM)', '44.3 MM', 4, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1140, 140, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1141, 140, 'Per Pices Price', '41 Paisa per Pcs', 6, 1, '2026-10-15 04:37:09', '2026-10-15 04:37:09'),
(1142, 141, 'Total Quantity No.', '11600 Pcs', 1, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1143, 141, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1144, 141, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1145, 141, 'SIZES(MM)', '45.6 MM', 4, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1146, 141, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1147, 141, 'Per Pices Price', '43 Paisa per Pcs', 6, 1, '2026-10-15 04:37:28', '2026-10-15 04:37:28'),
(1148, 142, 'Total Quantity No.', '11300 Pcs', 1, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1149, 142, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1150, 142, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1151, 142, 'SIZES(MM)', '47.7 MM', 4, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1152, 142, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1153, 142, 'Per Pices Price', '44 Paisa per Pcs', 6, 1, '2026-10-15 04:37:57', '2026-10-15 04:37:57'),
(1154, 143, 'Total Quantity No.', '11000 Pcs', 1, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1155, 143, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1156, 143, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1157, 143, 'SIZES(MM)', '50.3 MM', 4, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1158, 143, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1159, 143, 'Per Pices Price', '45 Paisa per Pcs', 6, 1, '2026-10-15 04:38:16', '2026-10-15 04:38:16'),
(1160, 144, 'Total Quantity No.', '10000 Pcs', 1, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1161, 144, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1162, 144, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1163, 144, 'SIZES(MM)', '51.5 MM', 4, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1164, 144, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1165, 144, 'Per Pices Price', '49 Paisa per Pcs', 6, 1, '2026-10-15 08:52:35', '2026-10-15 08:52:35'),
(1166, 145, 'Total Quantity No.', '97000 Pcs', 1, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1167, 145, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1168, 145, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1169, 145, 'SIZES(MM)', '53.5 MM', 4, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1170, 145, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1171, 145, 'Per Pices Price', '51 Paisa per Pcs', 6, 1, '2026-10-15 08:56:10', '2026-10-15 08:56:10'),
(1172, 146, 'Total Quantity No.', '88000 Pcs', 1, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1173, 146, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1174, 146, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1175, 146, 'SIZES(MM)', '55.6 MM', 4, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1176, 146, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1177, 146, 'Per Pices Price', '56 Paisa per Pcs', 6, 1, '2026-10-15 08:59:20', '2026-10-15 08:59:20'),
(1178, 147, 'Total Quantity No.', '86000 Pcs', 1, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1179, 147, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1180, 147, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1181, 147, 'SIZES(MM)', '57.4 MM', 4, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1182, 147, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1183, 147, 'Per Pices Price', '57 Paisa per Pcs', 6, 1, '2026-10-15 09:03:50', '2026-10-15 09:03:50'),
(1184, 148, 'Total Quantity No.', '78000 Pcs', 1, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1185, 148, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1186, 148, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1187, 148, 'SIZES(MM)', '58.2 MM', 4, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1188, 148, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1189, 148, 'Per Pices Price', '64 Paisa per Pcs', 6, 1, '2026-10-15 09:08:13', '2026-10-15 09:08:13'),
(1190, 149, 'Total Quantity No.', '76000 Pcs', 1, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1191, 149, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1192, 149, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1193, 149, 'SIZES(MM)', '61.8 MM', 4, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1194, 149, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1195, 149, 'Per Pices Price', '65 Paisa per Pcs', 6, 1, '2026-10-15 09:11:24', '2026-10-15 09:11:24'),
(1196, 150, 'Total Quantity No.', '75000 Pcs', 1, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1197, 150, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1198, 150, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1199, 150, 'SIZES(MM)', '64.3 MM', 4, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1200, 150, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1201, 150, 'Per Pices Price', '66 Paisa per Pcs', 6, 1, '2026-10-15 09:15:27', '2026-10-15 09:15:27'),
(1202, 151, 'Total Quantity No.', '70000 Pcs', 1, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1203, 151, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1204, 151, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1205, 151, 'SIZES(MM)', '66.8 MM', 4, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1206, 151, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1207, 151, 'Per Pices Price', '68 Paisa per Pcs', 6, 1, '2026-10-15 09:18:44', '2026-10-15 09:18:44'),
(1208, 152, 'Total Quantity No.', '65000 Pcs', 1, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1209, 152, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1210, 152, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1211, 152, 'SIZES(MM)', '67.7 MM', 4, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1212, 152, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1213, 152, 'Per Pices Price', '76 Paisa per Pcs', 6, 1, '2026-10-15 09:26:07', '2026-10-15 09:26:07'),
(1214, 153, 'Total Quantity No.', '62000 Pcs', 1, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1215, 153, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1216, 153, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1217, 153, 'SIZES(MM)', '38.5 MM', 4, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1218, 153, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1219, 153, 'Per Pices Price', '80 Paisa per Pcs', 6, 1, '2026-10-15 09:30:05', '2026-10-15 09:30:05'),
(1220, 154, 'Total Quantity No.', '54000 Pcs', 1, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1221, 154, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1222, 154, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1223, 154, 'SIZES(MM)', '73 MM', 4, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1224, 154, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1225, 154, 'Per Pices Price', '92 Paisa per Pcs', 6, 1, '2026-10-15 09:36:24', '2026-10-15 09:36:24'),
(1226, 155, 'Total Quantity No.', '50000 Pcs', 1, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1227, 155, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1228, 155, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1229, 155, 'SIZES(MM)', '76 MM', 4, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1230, 155, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1231, 155, 'Per Pices Price', '98 Paisa per Pcs', 6, 1, '2026-10-15 09:42:50', '2026-10-15 09:42:50'),
(1232, 156, 'Total Quantity No.', '49000 Pcs', 1, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1233, 156, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1234, 156, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1235, 156, 'SIZES(MM)', '78.3 MM', 4, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1236, 156, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1237, 156, 'Per Pices Price', '10 Paisa per Pcs', 6, 1, '2026-10-15 09:46:40', '2026-10-15 09:46:40'),
(1238, 157, 'Total Quantity No.', '48000 Pcs', 1, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1239, 157, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1240, 157, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1241, 157, 'SIZES(MM)', '80.3 MM', 4, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1242, 157, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1243, 157, 'Per Pices Price', '10 Paisa per Pcs', 6, 1, '2026-10-15 09:52:54', '2026-10-15 09:52:54'),
(1244, 158, 'Total Quantity No.', '45000 Pcs', 1, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1245, 158, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1246, 158, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1247, 158, 'SIZES(MM)', '38.5 MM', 4, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1248, 158, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1249, 158, 'Per Pices Price', '11 Paisa per Pcs', 6, 1, '2026-10-15 09:56:43', '2026-10-15 09:56:43'),
(1250, 159, 'Total Quantity No.', '44000 Pcs', 1, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1251, 159, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1252, 159, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1253, 159, 'SIZES(MM)', '82.9 MM', 4, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1254, 159, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1255, 159, 'Per Pices Price', '11 Paisa per Pcs', 6, 1, '2026-10-15 09:59:10', '2026-10-15 09:59:10'),
(1256, 160, 'Total Quantity No.', '40000 Pcs', 1, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1257, 160, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1258, 160, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1259, 160, 'SIZES(MM)', '85.5 MM MM', 4, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1260, 160, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1261, 160, 'Per Pices Price', '12 Paisa per Pcs', 6, 1, '2026-10-15 10:02:03', '2026-10-15 10:02:03'),
(1262, 161, 'Total Quantity No.', '40000 Pcs', 1, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1263, 161, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1264, 161, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1265, 161, 'SIZES(MM)', '87.4 MM', 4, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1266, 161, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1267, 161, 'Per Pices Price', '12 Paisa per Pcs', 6, 1, '2026-10-15 10:16:16', '2026-10-15 10:16:16'),
(1268, 162, 'Total Quantity No.', '30000 Pcs', 1, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1269, 162, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1270, 162, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1271, 162, 'SIZES(MM)', '88.3 MM', 4, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1272, 162, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1273, 162, 'Per Pices Price', '12 Paisa per Pcs', 6, 1, '2026-10-15 10:19:29', '2026-10-15 10:19:29'),
(1274, 163, 'Total Quantity No.', '33000 Pcs', 1, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1275, 163, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1276, 163, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1277, 163, 'SIZES(MM)', '95.5 MM', 4, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1278, 163, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1279, 163, 'Per Pices Price', '15 Paisa per Pcs', 6, 1, '2026-10-15 10:23:10', '2026-10-15 10:23:10'),
(1280, 164, 'Total Quantity No.', '30000 Pcs', 1, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1281, 164, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1282, 164, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1283, 164, 'SIZES(MM)', '98.3 MM', 4, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1284, 164, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1285, 164, 'Per Pices Price', '15 Paisa per Pcs', 6, 1, '2026-10-15 15:56:31', '2026-10-15 15:56:31'),
(1286, 165, 'Total Quantity No.', '28000 Pcs', 1, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1287, 165, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1288, 165, 'Material', 'Aluminium + Paper', 3, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1289, 165, 'SIZES(MM)', '102 MM', 4, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1290, 165, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1291, 165, 'Per Pices Price', '17 Paisa per Pcs', 6, 1, '2026-10-15 15:59:08', '2026-10-15 15:59:08'),
(1322, 110, 'Material', 'Shrinkage Tear Tape', 1, 1, '2026-10-16 12:13:35', '2026-10-16 12:13:35'),
(1323, 110, 'Heat Resistance', 'High Shrinkage Performance', 2, 1, '2026-10-16 12:13:35', '2026-10-16 12:13:35'),
(1324, 110, 'Packaging Quality', 'Smooth, Wrinkle-Free Finish', 3, 1, '2026-10-16 12:13:35', '2026-10-16 12:13:35'),
(1325, 110, 'Application', 'Secure and Attractive Packaging', 4, 1, '2026-10-16 12:13:35', '2026-10-16 12:13:35'),
(1326, 110, 'per pcs 5000meter', '1450', 5, 1, '2026-10-16 12:13:35', '2026-10-16 12:13:35'),
(1327, 82, 'Material', 'PET', 1, 1, '2026-10-16 12:16:59', '2026-10-16 12:16:59'),
(1328, 82, 'Adhesive Type', 'Pressure sensitive AdhesivE', 2, 1, '2026-10-16 12:16:59', '2026-10-16 12:16:59'),
(1329, 82, 'Tape Width', '1 - 5 mm', 3, 1, '2026-10-16 12:16:59', '2026-10-16 12:16:59'),
(1330, 82, 'per pcs 5000meter', '1450', 4, 1, '2026-10-16 12:16:59', '2026-10-16 12:16:59'),
(1331, 99, 'Size', '2 inch', 1, 1, '2026-10-16 12:19:50', '2026-10-16 12:19:50'),
(1332, 99, 'Backing Material', 'Polyester', 2, 1, '2026-10-16 12:19:50', '2026-10-16 12:19:50'),
(1333, 99, 'Type', 'Single Sided', 3, 1, '2026-10-16 12:19:50', '2026-10-16 12:19:50'),
(1334, 99, 'Color', 'Red', 4, 1, '2026-10-16 12:19:50', '2026-10-16 12:19:50'),
(1335, 99, 'void tape 48mm, 50meter', '255', 5, 1, '2026-10-16 12:19:50', '2026-10-16 12:19:50'),
(1336, 111, 'Product Type', 'Tamper Evident Security Tape', 1, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1337, 111, 'Adhesive Type', 'Strong Adhesive Backing', 2, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1338, 111, 'Tamper Indication', 'Visible “VOID” Message or Residue', 3, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1339, 111, 'Security Feature', 'Tamper-Proof Evidence', 4, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1340, 111, 'Application', 'Shipping, Storage, and Sensitive Goods Protection', 5, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1341, 111, 'Key Benefit', 'Prevents Unauthorized Access and Package Reuse', 6, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1342, 111, '48mm, 50meter', '255', 7, 1, '2026-10-16 12:21:28', '2026-10-16 12:21:28'),
(1499, 73, 'Film Type', 'Heat Activated', 1, 1, '2026-11-17 12:50:23', '2026-11-17 12:50:23'),
(1500, 73, 'Thickness', '12 micron and above', 2, 1, '2026-11-17 12:50:23', '2026-11-17 12:50:23'),
(1501, 73, 'Adhesive', 'Hot Melt', 3, 1, '2026-11-17 12:50:23', '2026-11-17 12:50:23'),
(1502, 73, 'Application', 'Fabric and others', 4, 1, '2026-11-17 12:50:23', '2026-11-17 12:50:23'),
(1503, 73, 'Adhesive Strength', 'High Tack', 5, 1, '2026-11-17 12:50:23', '2026-11-17 12:50:23'),
(1504, 66, 'Flim type', 'self adhesive', 1, 1, '2026-11-17 12:51:57', '2026-11-17 12:51:57'),
(1505, 66, 'Adhesive', 'Acrylic', 2, 1, '2026-11-17 12:51:57', '2026-11-17 12:51:57'),
(1506, 66, 'Base material', 'PVC', 3, 1, '2026-11-17 12:51:57', '2026-11-17 12:51:57'),
(1507, 107, 'Brand', 'Shagun Films', 1, 1, '2026-11-17 12:53:05', '2026-11-17 12:53:05'),
(1508, 107, 'Packaging Type', 'Roll', 2, 1, '2026-11-17 12:53:05', '2026-11-17 12:53:05'),
(1509, 107, 'Usage/Application', 'Packaging, Industrial', 3, 1, '2026-11-17 12:53:05', '2026-11-17 12:53:05'),
(1510, 107, 'Material', 'BOPP', 4, 1, '2026-11-17 12:53:05', '2026-11-17 12:53:05'),
(1511, 167, 'Total Quantity No.', '21000 Pcs', 1, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1512, 167, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1513, 167, 'Material', 'Aluminium + Paper', 3, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1514, 167, 'SIZES(MM)', '118.7MM', 4, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1515, 167, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1516, 167, 'Per Pices Price', '23 Paisa per Pcs', 6, 1, '2026-11-17 12:54:54', '2026-11-17 12:54:54'),
(1517, 118, 'Available Colors', 'Silver, Copper, Gold, Forest Green, Twilight Blue, Neon Red, Neon Purple, Royal Blue, Turquoise, Black, and More', 1, 1, '2026-11-17 14:09:05', '2026-11-17 14:09:05'),
(1518, 118, 'Security Application', 'Product Identification and Security', 2, 1, '2026-11-17 14:09:05', '2026-11-17 14:09:05'),
(1519, 118, 'Product Differentiation', 'Product Range, Batch Lot, and Geographical Area Identification', 3, 1, '2026-11-17 14:09:05', '2026-11-17 14:09:05'),
(1524, 120, 'Product Type', 'Holographic Films, HRI Films, and Holographic Paper', 1, 1, '2026-11-17 14:10:47', '2026-11-17 14:10:47'),
(1525, 120, 'Base Material', 'PET and BOPP', 2, 1, '2026-11-17 14:10:47', '2026-11-17 14:10:47'),
(1526, 120, 'Film Options', 'Metallized and Transparent', 3, 1, '2026-11-17 14:10:47', '2026-11-17 14:10:47'),
(1584, 83, 'Base Material', 'PET', 1, 1, '2026-11-18 10:36:32', '2026-11-18 10:36:32'),
(1585, 83, 'Holographic Type', 'Metalized', 2, 1, '2026-11-18 10:36:32', '2026-11-18 10:36:32'),
(1586, 94, 'Thickness', '10~150', 1, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1587, 94, 'Material', 'PET', 2, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1588, 94, 'Size', 'width upto 1600 mm', 3, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1589, 94, 'Color', 'silver', 4, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1590, 94, 'Pattern', 'Printed', 5, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1591, 94, 'Usage/Application', 'Lamination', 6, 1, '2026-11-18 11:11:48', '2026-11-18 11:11:48'),
(1592, 93, 'Base Material', 'PET (Polyester), BOPP (Biaxially Oriented Polypropylene), or PVC', 1, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1593, 93, 'Film Thickness', '12 to 25 microns (standard); up to 250 microns for specialized films', 2, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1594, 93, 'Finish / Effect', 'Transparent or Metallized (Silver/Gold) with Spot / Speckled Dot Pattern', 3, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1595, 93, 'Lamination Type', 'Cold Lamination (Self-adhesive / Pressure-sensitive) or Thermal Lamination (EVA Heat Seal)', 4, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1596, 93, 'Roll Width', '300 mm to 1600 mm (Customizable)', 5, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1597, 93, 'Roll Length', '1000 m to 24,000 m (Industrial) or 5–10 m (Handicraft/Consumer sheets)', 6, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1598, 93, 'Adhesive Coating', 'Pressure-sensitive acrylic glue or EVA resin', 7, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1599, 93, 'Surface Features', 'Moisture-proof, anti-static, scratch-resistant, water-resistant', 8, 1, '2026-11-18 11:16:43', '2026-11-18 11:16:43'),
(1600, 92, 'Pattern Design', 'Bubbles / Shimmering Circles / 3D Spheres', 1, 1, '2026-11-18 11:21:37', '2026-11-18 11:21:37'),
(1601, 92, 'Base Material', 'PET (Polyester), BOPP (Biaxially Oriented Polypropylene), or PVC', 2, 1, '2026-11-18 11:21:37', '2026-11-18 11:21:37'),
(1602, 92, 'Film Thickness', '12, 15, 18, to 30 microns (Standard); Up to 100+ microns for heavy sheets', 3, 1, '2026-11-18 11:21:37', '2026-11-18 11:21:37'),
(1603, 92, 'Finish / Base', 'Transparent/Clear (Overlay) or Metallized Silver/Gold', 4, 1, '2026-11-18 11:21:37', '2026-11-18 11:21:37'),
(1604, 92, 'Lamination Type', 'Cold Lamination (Self-adhesive pressure sensitive) or Thermal Lamination (EVA glue coated)', 5, 1, '2026-11-18 11:21:37', '2026-11-18 11:21:37'),
(1605, 90, 'Material', 'PET', 1, 1, '2026-11-18 11:31:32', '2026-11-18 11:31:32'),
(1606, 90, 'Size', 'width up to 1600 mm', 2, 1, '2026-11-18 11:31:32', '2026-11-18 11:31:32'),
(1607, 90, 'Color', 'silver', 3, 1, '2026-11-18 11:31:32', '2026-11-18 11:31:32'),
(1608, 89, 'Material', 'PET', 1, 1, '2026-11-18 11:43:34', '2026-11-18 11:43:34'),
(1609, 89, 'Size', 'Width 1600 mm', 2, 1, '2026-11-18 11:43:34', '2026-11-18 11:43:34'),
(1610, 89, 'Color', 'silver', 3, 1, '2026-11-18 11:43:34', '2026-11-18 11:43:34'),
(1611, 89, 'Pattern', 'Printed', 4, 1, '2026-11-18 11:43:34', '2026-11-18 11:43:34'),
(1612, 89, 'Usage/Application', 'Lamination', 5, 1, '2026-11-18 11:43:34', '2026-11-18 11:43:34'),
(1613, 88, 'Material', 'PET', 1, 1, '2026-11-18 11:46:46', '2026-11-18 11:46:46'),
(1614, 88, 'Size', 'width up to 1600 mm', 2, 1, '2026-11-18 11:46:46', '2026-11-18 11:46:46'),
(1615, 88, 'Color', 'silver', 3, 1, '2026-11-18 11:46:46', '2026-11-18 11:46:46'),
(1616, 87, 'Material', 'BOPP', 1, 1, '2026-11-18 12:01:11', '2026-11-18 12:01:11'),
(1617, 87, 'Usage/Application', 'Packaging', 2, 1, '2026-11-18 12:01:11', '2026-11-18 12:01:11'),
(1618, 87, 'Type', 'Holographic', 3, 1, '2026-11-18 12:01:11', '2026-11-18 12:01:11'),
(1619, 87, 'Pattern', 'Plain', 4, 1, '2026-11-18 12:01:11', '2026-11-18 12:01:11'),
(1620, 86, 'Material', 'BOPP', 1, 1, '2026-11-18 12:04:27', '2026-11-18 12:04:27'),
(1621, 86, 'Usage/Application', 'Packaging', 2, 1, '2026-11-18 12:04:27', '2026-11-18 12:04:27'),
(1622, 86, 'Type', 'Holographic', 3, 1, '2026-11-18 12:04:27', '2026-11-18 12:04:27'),
(1623, 86, 'Pattern', 'Plain', 4, 1, '2026-11-18 12:04:27', '2026-11-18 12:04:27'),
(1624, 62, 'Material', 'Polyester', 1, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1625, 62, 'Pattern', 'Printed', 2, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1626, 62, 'Color', 'Transparent', 3, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1627, 62, 'Country of Origin', 'Made in India', 4, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1628, 62, 'Type', 'Customised Shape and Generic Holographic Film', 5, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1629, 62, 'Colour', 'Transparent, White, Silver and Customised with Rainbow Color', 6, 1, '2026-11-18 12:13:52', '2026-11-18 12:13:52'),
(1630, 61, 'Pattern', 'Printed', 1, 1, '2026-11-18 12:21:50', '2026-11-18 12:21:50'),
(1631, 61, 'Country of Origin', 'Made in India', 2, 1, '2026-11-18 12:21:50', '2026-11-18 12:21:50'),
(1632, 61, 'Patternn', 'Printed and Customised', 3, 1, '2026-11-18 12:21:50', '2026-11-18 12:21:50'),
(1633, 60, 'Usage/Application', 'Industrial Covers and Packaging', 1, 1, '2026-11-18 12:48:16', '2026-11-18 12:48:16'),
(1634, 60, 'Color', 'Silver', 2, 1, '2026-11-18 12:48:16', '2026-11-18 12:48:16'),
(1635, 60, 'Is It Water Proof', 'Water Proof', 3, 1, '2026-11-18 12:48:16', '2026-11-18 12:48:16'),
(1636, 59, 'Base Material', 'PET', 1, 1, '2026-11-18 12:50:45', '2026-11-18 12:50:45'),
(1637, 59, 'Holographic Type', 'Rainbow', 2, 1, '2026-11-18 12:50:45', '2026-11-18 12:50:45'),
(1638, 59, 'Application', 'Label, Decoration, Gift Wrap, Packaging, Lamination', 3, 1, '2026-11-18 12:50:45', '2026-11-18 12:50:45'),
(1639, 65, 'Lamination Type', 'Wet', 1, 1, '2026-11-18 14:19:01', '2026-11-18 14:19:01'),
(1640, 65, 'Finish', 'Matt', 2, 1, '2026-11-18 14:19:01', '2026-11-18 14:19:01'),
(1641, 65, 'Adhesive', 'Solvent Acrylic', 3, 1, '2026-11-18 14:19:01', '2026-11-18 14:19:01'),
(1642, 65, 'Application', 'Print Lamination, Label, Carton Lamination, Photo Album, Book Cover', 4, 1, '2026-11-18 14:19:01', '2026-11-18 14:19:01'),
(1643, 65, 'Base Material', 'Polyester', 5, 1, '2026-11-18 14:19:01', '2026-11-18 14:19:01'),
(1644, 105, 'Packaging Size', 'According To Order Size', 1, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1645, 105, 'Brand', 'Star Craft Industries', 2, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1646, 105, 'Packaging Type', 'Roll', 3, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1647, 105, 'Usage/Application', 'Industrial', 4, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1648, 105, 'Color', 'Silver', 5, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1649, 105, 'Material', 'Silver', 6, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1650, 105, 'Size', 'According To Order Size', 7, 1, '2026-11-18 14:20:57', '2026-11-18 14:20:57'),
(1651, 64, 'Material', 'PVC', 1, 1, '2026-11-18 14:28:55', '2026-11-18 14:28:55'),
(1652, 64, 'Packaging Type', 'Roll', 2, 1, '2026-11-18 14:28:55', '2026-11-18 14:28:55'),
(1653, 64, 'Is It Water Proof', 'Water Proof', 3, 1, '2026-11-18 14:28:55', '2026-11-18 14:28:55'),
(1654, 64, 'Country of Origin', 'Made in India', 4, 1, '2026-11-18 14:28:55', '2026-11-18 14:28:55'),
(1658, 74, 'Foil Thickness', '11 mic', 1, 1, '2026-11-18 14:35:11', '2026-11-18 14:35:11'),
(1659, 74, 'Roll Width', '300 mm', 2, 1, '2026-11-18 14:35:11', '2026-11-18 14:35:11'),
(1660, 74, 'Alloy Grade', '8011', 3, 1, '2026-11-18 14:35:11', '2026-11-18 14:35:11'),
(1661, 74, 'Temper', 'soft', 4, 1, '2026-11-18 14:35:11', '2026-11-18 14:35:11'),
(1662, 74, 'Surface Finish', 'Plain', 5, 1, '2026-11-18 14:35:11', '2026-11-18 14:35:11'),
(1663, 63, 'Material', 'Holographic Hot Stamping Foil', 1, 1, '2026-11-18 14:37:23', '2026-11-18 14:37:23'),
(1664, 63, 'Color', 'All Color', 2, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1665, 63, 'Packaging Type', 'Roll', 3, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1666, 63, 'Colour', 'All', 4, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1667, 63, 'Feature', 'Plain', 5, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1668, 63, 'Length', '120M', 6, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1669, 63, 'Country of Origin', 'Made in India', 7, 1, '2026-11-18 14:37:24', '2026-11-18 14:37:24'),
(1670, 57, 'Material type', 'Aluminum', 1, 1, '2026-11-18 14:43:14', '2026-11-18 14:43:14'),
(1671, 57, 'Application method', 'Stamping', 2, 1, '2026-11-18 14:43:14', '2026-11-18 14:43:14'),
(1672, 57, 'Thickness unit', '1 micron', 3, 1, '2026-11-18 14:43:14', '2026-11-18 14:43:14'),
(1673, 56, 'Thickness', '0.1 mm', 1, 1, '2026-11-18 14:45:16', '2026-11-18 14:45:16'),
(1674, 56, 'Usage/Application', 'PCBs, electromagnetic shielding, winding of electrical transformers, etc', 2, 1, '2026-11-18 14:45:16', '2026-11-18 14:45:16'),
(1675, 56, 'Finish', 'Bright Annealed', 3, 1, '2026-11-18 14:45:16', '2026-11-18 14:45:16'),
(1676, 56, 'Width', '200 mm', 4, 1, '2026-11-18 14:45:16', '2026-11-18 14:45:16');
INSERT INTO `product_specifications` (`id`, `product_id`, `variable`, `value`, `sort_order`, `status`, `created_at`, `updated_at`) VALUES
(1691, 119, 'Product Shape', 'Rectangle', 1, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1692, 119, 'Product Size', '20 mm', 2, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1693, 119, 'Security Level', 'Standard', 3, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1694, 119, 'Hologram Type', '2D/3D', 4, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1695, 119, 'Adhesive Type', 'Tamper Evident', 5, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1696, 119, 'Print Type', 'Brand Logo', 6, 1, '2026-11-23 16:41:22', '2026-11-23 16:41:22'),
(1701, 173, 'Number of piece in sheet', '25', 1, 1, '2026-11-23 16:53:42', '2026-11-23 16:53:42'),
(1702, 173, 'Pack', '2500', 2, 1, '2026-11-23 16:53:42', '2026-11-23 16:53:42'),
(1703, 173, 'Height', '3 cm', 3, 1, '2026-11-23 16:53:42', '2026-11-23 16:53:42'),
(1704, 173, 'Width', '3 cm', 4, 1, '2026-11-23 16:53:42', '2026-11-23 16:53:42'),
(1729, 174, 'Number of piece in sheet', '16', 1, 1, '2026-11-24 12:49:12', '2026-11-24 12:49:12'),
(1730, 174, 'Pack', '1600', 2, 1, '2026-11-24 12:49:12', '2026-11-24 12:49:12'),
(1731, 174, 'Height', '3.5 cm', 3, 1, '2026-11-24 12:49:12', '2026-11-24 12:49:12'),
(1732, 174, 'Width', '3.5 cm', 4, 1, '2026-11-24 12:49:12', '2026-11-24 12:49:12'),
(1733, 166, 'Total Quantity No.', '25000 Pcs', 1, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1734, 166, 'Type Of Packaging', 'Pack of 1000 pieces', 2, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1735, 166, 'Material', 'Aluminium + Paper', 3, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1736, 166, 'SIZES(MM)', '108.6 MM', 4, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1737, 166, 'Printed / Unprinted', 'Unprinted', 5, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1738, 166, 'Per Pices Price', '19 Paisa per Pcs', 6, 1, '2026-11-24 12:50:08', '2026-11-24 12:50:08'),
(1767, 76, 'Material', 'Aluminum', 1, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1768, 76, 'Color', 'Silver', 2, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1769, 76, 'Finishing Type', 'Glossy', 3, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1770, 76, 'Surface', 'Dull', 4, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1771, 76, 'Pattern', 'Printed, Plain', 5, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1772, 76, 'Width', '75mm to 980mm', 6, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1773, 76, 'Country of Origin', 'Made in India', 7, 1, '2026-11-27 14:30:18', '2026-11-27 14:30:18'),
(1774, 75, 'Material', 'Aluminum', 1, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1775, 75, 'Color', 'Silver', 2, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1776, 75, 'Finishing Type', 'Glossy', 3, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1777, 75, 'Pattern', 'Printed, Plain', 4, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1778, 75, 'Surface', 'Dull', 5, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1779, 75, 'Width', '75mm to 980mm', 6, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1780, 75, 'Country of Origin', 'Made in India', 7, 1, '2026-11-27 14:38:48', '2026-11-27 14:38:48'),
(1781, 172, 'Number of piece in sheet', '100', 1, 1, '2026-11-27 14:49:24', '2026-11-27 14:49:24'),
(1782, 172, 'Pack', '10000', 2, 1, '2026-11-27 14:49:24', '2026-11-27 14:49:24'),
(1783, 172, 'Height', '1.5 cm', 3, 1, '2026-11-27 14:49:24', '2026-11-27 14:49:24'),
(1784, 172, 'Width', '1.5 cm', 4, 1, '2026-11-27 14:49:24', '2026-11-27 14:49:24'),
(1785, 171, 'Number of piece in sheet', '32', 1, 1, '2026-11-27 14:49:44', '2026-11-27 14:49:44'),
(1786, 171, 'Pack', '3200', 2, 1, '2026-11-27 14:49:44', '2026-11-27 14:49:44'),
(1787, 171, 'Height', '1.5 cm', 3, 1, '2026-11-27 14:49:44', '2026-11-27 14:49:44'),
(1788, 171, 'Width', '3 cm', 4, 1, '2026-11-27 14:49:44', '2026-11-27 14:49:44'),
(1789, 170, 'Number of piece in sheet', '25', 1, 1, '2026-11-27 14:50:07', '2026-11-27 14:50:07'),
(1790, 170, 'Pack', '2500', 2, 1, '2026-11-27 14:50:07', '2026-11-27 14:50:07'),
(1791, 170, 'Height', '3cm', 3, 1, '2026-11-27 14:50:07', '2026-11-27 14:50:07'),
(1792, 170, 'Width', '3 cm', 4, 1, '2026-11-27 14:50:07', '2026-11-27 14:50:07'),
(1793, 169, 'Number of piece in sheet', '66', 1, 1, '2026-11-27 14:50:39', '2026-11-27 14:50:39'),
(1794, 169, 'Pack', '6600', 2, 1, '2026-11-27 14:50:39', '2026-11-27 14:50:39'),
(1795, 169, 'Height', '211mm', 3, 1, '2026-11-27 14:50:39', '2026-11-27 14:50:39'),
(1796, 169, 'Width', '231mm', 4, 1, '2026-11-27 14:50:39', '2026-11-27 14:50:39'),
(1797, 117, 'Hologram Type', 'Transparent ID Hologram', 1, 1, '2026-11-27 14:51:11', '2026-11-27 14:51:11'),
(1798, 117, 'Security Features', 'Anti-Counterfeit and Fraud Prevention', 2, 1, '2026-11-27 14:51:11', '2026-11-27 14:51:11'),
(1799, 117, 'Transparency', 'Transparent Holographic Design', 3, 1, '2026-11-27 14:51:11', '2026-11-27 14:51:11'),
(1800, 116, 'Label Material', 'Paper with Integrated Holographic Strip', 1, 1, '2026-11-27 14:51:52', '2026-11-27 14:51:52'),
(1801, 116, 'Security Features', 'Anti-Counterfeit and Authentication', 2, 1, '2026-11-27 14:51:52', '2026-11-27 14:51:52'),
(1802, 116, 'Hologram Effect', 'Multi-Angle Visual Pattern', 3, 1, '2026-11-27 14:51:52', '2026-11-27 14:51:52'),
(1803, 116, 'Integration Type', 'Holographic Strip Embedded During Label Manufacturing', 4, 1, '2026-11-27 14:51:52', '2026-11-27 14:51:52'),
(1804, 115, 'Security Features', 'Tamper-Evident and Anti-Counterfeit Protection', 1, 1, '2026-11-27 14:52:22', '2026-11-27 14:52:22'),
(1805, 115, 'Hologram Effects', '3D Images, Vibrant Colors, and Concealed Features', 2, 1, '2026-11-27 14:52:22', '2026-11-27 14:52:22'),
(1806, 115, 'Application', 'Product Packaging, Electronics, and Documents', 3, 1, '2026-11-27 14:52:22', '2026-11-27 14:52:22'),
(1807, 114, 'Customization Options', 'Company Name, Logo, Serial Number, and Security Features', 1, 1, '2026-11-27 14:52:52', '2026-11-27 14:52:52'),
(1808, 114, 'Label Material', 'Holographic Labels', 2, 1, '2026-11-27 14:52:52', '2026-11-27 14:52:52'),
(1809, 114, 'Application', 'Product Packaging, Branding, and Decoration', 3, 1, '2026-11-27 14:52:52', '2026-11-27 14:52:52'),
(1810, 77, 'Test', 'Test', 1, 1, '2026-11-27 14:53:36', '2026-11-27 14:53:36'),
(1811, 77, 'Test', 'Test', 2, 1, '2026-11-27 14:53:36', '2026-11-27 14:53:36');

-- --------------------------------------------------------

--
-- Table structure for table `razorpay_qr_checkouts`
--

CREATE TABLE `razorpay_qr_checkouts` (
  `id` int(10) UNSIGNED NOT NULL,
  `qr_id` varchar(100) NOT NULL,
  `user_id` int(11) NOT NULL,
  `session_id` varchar(255) NOT NULL,
  `amount_paise` int(10) UNSIGNED NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT 0.00,
  `gst_amount` decimal(10,2) NOT NULL DEFAULT 0.00,
  `delivery_fee` decimal(10,2) NOT NULL DEFAULT 0.00,
  `address_json` longtext NOT NULL,
  `items_json` longtext NOT NULL,
  `payment_status` varchar(20) NOT NULL DEFAULT 'pending',
  `payment_id` varchar(100) DEFAULT NULL,
  `order_id` int(10) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `razorpay_qr_checkouts`
--

INSERT INTO `razorpay_qr_checkouts` (`id`, `qr_id`, `user_id`, `session_id`, `amount_paise`, `subtotal`, `gst_amount`, `delivery_fee`, `address_json`, `items_json`, `payment_status`, `payment_id`, `order_id`, `created_at`, `updated_at`) VALUES
(1, 'qr_TnkeZrjDeed30h', 10, '5ac04d8d313226682369a63fdfa2967c', 105, 1.00, 0.05, 0.00, '{\"name\":\"MANISHA\",\"phone\":\"8826614271\",\"pincode\":\"122018\",\"address\":\"Sohna Road, Sector 49\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'pending', NULL, NULL, '2026-10-14 10:14:34', '2026-10-14 10:14:34'),
(2, 'qr_TnkqWlj5mFrq7y', 10, '5ac04d8d313226682369a63fdfa2967c', 105, 1.00, 0.05, 0.00, '{\"name\":\"MANISHA\",\"phone\":\"8826614271\",\"pincode\":\"122018\",\"address\":\"Sohna Road, Sector 49\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'pending', NULL, NULL, '2026-10-14 10:25:53', '2026-10-14 10:25:53'),
(3, 'qr_Tnkr5gBKsUdVnQ', 10, '5ac04d8d313226682369a63fdfa2967c', 105, 1.00, 0.05, 0.00, '{\"name\":\"MANISHA\",\"phone\":\"8826614271\",\"pincode\":\"122018\",\"address\":\"Sector 49\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'paid', 'pay_Tnkt56TsSzsrn5', 17, '2026-10-14 10:26:26', '2026-10-14 10:28:19'),
(4, 'qr_TnlmoxiNluuVqk', 10, '6e2c27fee500b6d0385fbf781c29bf6b', 105, 1.00, 0.05, 0.00, '{\"name\":\"MANISHA\",\"phone\":\"8826614271\",\"pincode\":\"122018\",\"address\":\"Sohna Road, Sector 49\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'pending', NULL, NULL, '2026-10-14 11:21:04', '2026-10-14 11:21:04'),
(5, 'qr_Tnm1dZopltNomK', 10, '6e2c27fee500b6d0385fbf781c29bf6b', 105, 1.00, 0.05, 0.00, '{\"name\":\"MANISHA\",\"phone\":\"8826614271\",\"pincode\":\"122018\",\"address\":\"Sohna Road, Sector 48\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'paid', 'pay_Tnm1oJXiEG700t', 18, '2026-10-14 11:35:06', '2026-10-14 11:35:16'),
(6, 'qr_Tnm5nF67BfNEON', 6, '8c70cde15dc63ad73ae481ae85271882', 105, 1.00, 0.05, 0.00, '{\"name\":\"Anurag Anand\",\"phone\":\"6392514318\",\"pincode\":\"122018\",\"address\":\"Sohna Road, Sector 49\",\"landmark\":\"spaze it park\",\"city\":\"Gurgaon\",\"state\":\"Haryana\"}', '[{\"product_id\":72,\"name\":\"Die Cut Adhesive Tape\",\"image\":\"1790579297_6aba126154395_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png\",\"quantity\":1,\"price\":1}]', 'paid', 'pay_Tnm6F1Nv7z3IDW', 19, '2026-10-14 11:39:02', '2026-10-14 11:39:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(50) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `created_at`, `updated_at`) VALUES
(1, 'super_admin', '2026-10-12 11:09:59', '2026-10-12 11:09:59'),
(2, 'admin', '2026-10-12 11:09:59', '2026-10-12 11:09:59'),
(3, 'guest', '2026-10-12 11:09:59', '2026-10-12 11:09:59');

-- --------------------------------------------------------

--
-- Table structure for table `role_permissions`
--

CREATE TABLE `role_permissions` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `permission_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `role_permissions`
--

INSERT INTO `role_permissions` (`role_id`, `permission_id`) VALUES
(1, 1),
(1, 7),
(1, 11),
(1, 14),
(2, 7);

-- --------------------------------------------------------

--
-- Table structure for table `solution_authentications`
--

CREATE TABLE `solution_authentications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category` varchar(150) DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `short_description` text DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(50) NOT NULL DEFAULT 'website',
  `robots` varchar(100) NOT NULL DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `solution_banners`
--

CREATE TABLE `solution_banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solution_page_id` bigint(20) UNSIGNED NOT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `heading` varchar(255) DEFAULT NULL,
  `highlight` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solution_banners`
--

INSERT INTO `solution_banners` (`id`, `solution_page_id`, `small_heading`, `heading`, `highlight`, `description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(3, 1, 'Our product', 'Label that protect your brands', 'Explore our range', 'Explore our range', '1789042685_banner_6aa29ffdc322f_b.png', 'banner', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-10 12:18:05', '2026-09-10 12:24:23'),
(4, 2, 'Brand Protection', 'Brand Protection', 'Brand Protection', 'Brand protection', '1789042809_banner_6aa2a079c2d3b_b.png', 'banner', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-10 12:20:09', '2026-09-10 12:20:09'),
(5, 3, 'Product Authentication', 'Product Authentication', 'Product Authentication', 'Product Authentication', '1789042947_banner_6aa2a10354e26_b.png', 'banner', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-10 12:22:27', '2026-09-10 12:22:27'),
(6, 4, 'Packing and labeling solution', 'Packing and labeling solution', 'Packing and labeling solution', 'Packing and labeling solution', '1789042993_banner_6aa2a1315dea8_b.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-10 12:23:13', '2026-09-10 12:23:13'),
(7, 5, 'Digital solution', 'Digital solution', 'Digital solution', 'Digital solution', '1789043036_banner_6aa2a15cb9fe0_b.png', 'banner', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-10 12:23:56', '2026-09-10 12:23:56');

-- --------------------------------------------------------

--
-- Table structure for table `solution_pages`
--

CREATE TABLE `solution_pages` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `icon` varchar(50) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `heading` varchar(255) NOT NULL,
  `image` longtext NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solution_pages`
--

INSERT INTO `solution_pages` (`id`, `name`, `icon`, `slug`, `heading`, `image`, `status`, `created_at`, `updated_at`) VALUES
(1, 'Anti-Counterfeiting', 'shield', 'anti-counterfeiting', 'Advanced security solutions designed to protect products against counterfeiting and tampering.', '1789723467_solution_6aad034b2fca0.jpg', 1, '2026-09-09 09:58:36', '2026-09-18 09:24:27'),
(2, 'Brand Protection', 'verified_user', 'brand-protection', 'Advanced security solutions designed to protect products against counterfeiting and tampering.', '1789724235_solution_6aad064b73f94.jpg', 1, '2026-09-09 09:58:36', '2026-09-18 10:22:51'),
(3, 'Product Authentication', 'qr_code_scanner', 'product-authentication', 'Advanced security solutions designed to protect products against counterfeiting and tampering.', '1789723498_solution_6aad036ad68bd.jpg', 1, '2026-09-09 09:58:36', '2026-09-18 09:24:58'),
(4, 'Packaging & Labelling', 'fact_check', 'packaging-labelling', 'Advanced security solutions designed to protect products against counterfeiting and tampering.', '1789723520_solution_6aad03808a018.png', 1, '2026-09-09 09:58:36', '2026-09-18 09:25:20'),
(5, 'Digital Solutions', 'devices', 'digital-solutions', 'Advanced security solutions designed to protect products against counterfeiting and tampering.', '1789723548_solution_6aad039ceb18a.png', 1, '2026-09-09 09:58:36', '2026-09-18 09:25:48');

-- --------------------------------------------------------

--
-- Table structure for table `solution_products`
--

CREATE TABLE `solution_products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `solution_page_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `small_heading` varchar(255) DEFAULT NULL,
  `short_name` varchar(100) DEFAULT NULL,
  `type` varchar(50) NOT NULL,
  `description` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `solution_products`
--

INSERT INTO `solution_products` (`id`, `solution_page_id`, `name`, `small_heading`, `short_name`, `type`, `description`, `image`, `image_alt`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(3, 1, 'Tamper Evident Seals', 'Explore our range of security labels, films, and packaging solutions.', 'Security Packaging', 'Secure', 'Veritech Tamper Evident Seals are designed to provide top-tier security for products and packaging, ensuring that any unauthorized tampering is easily detectable. These solutions address various levels of security, reducing risks across industries like pharmaceuticals, food & beverage, and electronics. With customizable features such as serial numbers, logos, and barcodes, Veritech offers tailored tamper-evident solutions to meet the specific needs of each business, providing both robust protection against counterfeiting and tampering.', '1789119994_product_6aa3cdfac3e87_conatct-image.webp', NULL, 'Tamper Evident Seals', 'Tamper Evident Seals', NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 09:46:34', '2026-09-11 09:53:57'),
(6, 2, 'Hologram', 'test', 'test', 'test', 'test', '1789129161_product_6aa3f1c9b2c93_1788177401_4.jpg.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-11 12:19:21', '2026-11-18 14:46:19'),
(7, 3, 'Tapes', 'test', 'test', 'test', 'test', '1790844378_product_6abe1dda8caf6_1790578527_6aba0f5f9baf9_die-cut-adhesive-tape.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 08:46:18', '2026-11-18 14:47:56'),
(8, 1, 'Anti Counterfeiting Security Stickers', 'Security Stickers', 'Security Stickers', 'Anti-Counterfeit Labels', 'Anti-Counterfeit Labels are specialized security labels designed to protect your products and brand from counterfeiters and unauthorized duplication. These labels incorporate advanced technologies and features that are difficult to replicate, providing an effective way to ensure authenticity, build consumer trust, and safeguard your brand\'s reputation. Whether for luxury goods, pharmaceuticals, electronics, or high-end fashion, anti-counterfeit labels offer a layer of protection that helps businesses combat fraudulent activities.', '1790845000_product_6abe204897972_Anti-c-1.jpg', 'Anti-counter', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 08:56:40', '2026-10-01 08:56:40'),
(9, 1, 'Anti Counterfeiting Logistics', 'Counterfeiting Logistics', 'Logistics', 'Logistics', 'The consumers who buy cheaper knock-offs, are often not the target clientele for the brand- owners. It is when the counterfeits start duping the target customer into buying a fake at the cost of the original, that the pinch hits the pocket of the brand-owner. Also, overflowing of the counterfeit in the market affects the uniqueness and exclusivity of the high-end brands, which is the soul of the brands, as this uniqueness give them the sheen and reputation in the market and make them worthy of the price of which their goods are sold. Genuine economic activity loses out.', '1790845381_product_6abe21c502b3f_Anti-c-2.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:00:50', '2026-10-01 09:03:01'),
(10, 3, 'Secure QR Codes & DataMatrix', 'QR Codes and DataMatrix', 'QR Codes', 'Secure', 'Secure QR Codes & DataMatrix: Unique, encrypted codes printed on packaging that consumers scan with a smartphone for instant verification.', '1790845952_product_6abe240063c0f_QR CODES.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:12:32', '2026-10-01 09:12:32'),
(11, 3, 'NFC / RFID Tags', 'NFC Tags', 'Tags', 'Authenticate', 'NFC, RFID Tags, Contactless chips embedded in labels or products that allow secure, tap-to-verify authentication via mobile devices.', '1790846297_product_6abe2559e2cfc_tags.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:18:17', '2026-10-01 09:18:17'),
(12, 3, 'Holograms & Tamper-Evident Labels', 'Evident Labels', 'Labels', 'Authenticate', 'Holograms & Tamper-Evident Labels, Traditional physical overlays that show visual proof of legitimacy and reveal irreversible damage if peeled or opened.', '1790847084_product_6abe286c160c0_labels1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:31:24', '2026-10-01 09:31:24'),
(13, 4, 'High-Security Labels', 'Security Labels', 'Lablels', 'Secure', 'High Security Labels, Custom labels integrated with 20+ holographic and anti-counterfeiting features.', '1790847613_product_6abe2a7d6332f_security lables.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:40:13', '2026-10-01 09:40:13'),
(14, 4, 'Shrink Sleeves', 'Shrink sleeves', 'Shrink sleeves', 'labeling', 'Shrink Sleeves, Offer 360-degree branding while guarding products against moisture and tampering.', '1790848044_product_6abe2c2c039f9_shrink-sleeves.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-01 09:47:24', '2026-10-01 09:47:24'),
(15, 5, 'Digital solution', 'Digital solution', 'Digital solution', 'Digital solution', 'Digital solution', '1794993957_product_6afd6f25ef193_Digital solution.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-11-18 14:55:57', '2026-11-18 14:55:57');

-- --------------------------------------------------------

--
-- Table structure for table `sub_category`
--

CREATE TABLE `sub_category` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `slug` varchar(225) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(225) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` varchar(5) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `sub_category`
--

INSERT INTO `sub_category` (`id`, `category_id`, `name`, `slug`, `description`, `image`, `image_alt`, `meta_title`, `youtube_link`, `pdf`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(15, 1, 'Paper Labels', 'paper-labels', 'this is a demo product', '1788341801_4.jpg.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 10:25:04', '2026-10-12 10:25:04'),
(16, 2, 'Holographic Film', 'holographic-flims', 'Holographic films are thin, flexible plastic materials micro-embossed with microscopic patterns or interference fringes that capture light phase and intensity to display 3D rainbow or optical effects.', '1788410842_holographic-flims.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-03 05:19:07', '2026-09-03 05:19:07'),
(17, 2, 'PVC films', 'pvc-flims', 'PVC film is a thin, flexible or rigid plastic sheet made from polyvinyl chloride that is valued for its durability, optical clarity, and resistance to moisture and chemicals.', '1788411039_pvc-flims.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-03 05:18:48', '2026-09-03 05:18:48'),
(18, 4, 'Stamping Foil', 'stamping-foil', 'Hot stamping foil is a specialized multi-layered dry film used to transfer metallic, pigmented, or holographic designs onto various surfaces using heat and pressure.', '1788413773_hot-stamping.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-11-27 08:20:51', '2026-11-27 13:50:51'),
(19, 4, 'Aluminium Foil', 'aluminium-foil', 'A microscopic layer of aluminium is added to embossed films via vacuum metallization. This metal reflects light so the rainbow 3D holographic pattern stands out.', '1788414244_A-1.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-16 09:16:30', '2026-09-03 05:44:04'),
(21, 5, 'Flexible Packaging Making Machines', 'flexible-packaging-making-machines', 'A flexible packaging making machine is an industrial system that converts plastic or multi-layer films into custom pouches, bags, or sealed packages', '1788415869_m-5.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-10 08:50:35', '2026-10-10 08:50:35'),
(22, 3, 'Packing Tape', 'packing-tape', 'Packaging tape is a pressure-sensitive or water-activated material used to securely seal, reinforce, and protect boxes and cartons during handling, storage, and shipping.', '1791625738_packing-tapes.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-10 09:48:58', '2026-10-10 09:48:58'),
(23, 3, 'Plain Tape', 'plain-tapes', 'This is a type of tape that is completely transparent and is used for wrapping up things. Packing white tape is the best way to seal up your moving boxes.', '1788418216_pl-1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-16 09:20:22', '2026-09-03 06:50:16'),
(24, 6, 'Induction Sealing Wads', 'induction-sealing-wads', 'The induction sealer creates a focused electromagnetic field that heats the induction foil wad inside your product\'s cap.', '1788419140_induction-1.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-16 09:20:53', '2026-09-03 07:05:40'),
(25, 6, 'Foam wads', 'foam-wads', 'A wad is a small, soft, or tightly pressed lump, bundle, or amount of material.', '1791632819_foam-wads.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'Non-sealable Gap Filling Foam Circle Wads for filling space in glass bottle jars as the mouth cannot be sealed of glass bottles and jars.', NULL, 'website', 'index, follow', '1', '2026-10-10 11:46:59', '2026-10-10 11:46:59'),
(26, 2, 'Lamination Polyster flim', 'laminations-polyster-flims', 'Polyester lamination film is a durable, rigid plastic film made from polyethylene terephthalate (PET) resin that provides high tensile strength, chemical resistance, and protection for printed materials.', '1788425185_s1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-16 09:22:03', '2026-09-03 08:46:25'),
(28, 2, 'Metallized Polyester Flim', 'metallized-polyester-flim', 'Metalized polyester film (or metalized PET film) is a polymer plastic film coated with a microscopic layer of metal—most commonly aluminium—through a high-vacuum thermal evaporation process.', '1788429951_s10.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 07:04:19', '2026-10-12 07:04:19'),
(30, 3, 'Void Tapes', 'void-tapes', 'VOID tape is a tamper-evident security tape that reveals a hidden \"VOID\" or \"OPENED\" message on the package and the tape when someone tries to peel it off.', '1788432769_t 1.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-16 09:19:19', '2026-09-03 10:52:49'),
(36, 2, 'Clear-Films', 'clear-films', 'Plastic based clear films , such as Polyester , PVC, BOPP, LDPE, Nylone from various thickness i.e. from 4 microns to 250 microns.', '1789975962_bare-flims.jpg', NULL, 'Films Polyester PVC BOPP LDPE Nylone from various 4 microns to 250 microns', '', NULL, 'Plastic based clear films , such as Polyester , PVC, BOPP, LDPE, Nylone from various thickness i.e. from 4 microns to 250 microns', 'Polyester Films , PVC Films, BOPP Films LDPE Films Nylone films,', NULL, 'Films Polyester PVC BOPP LDPE Nylone from various 4 microns to 250 microns', 'Plastic based clear films , such as Polyester , PVC, BOPP, LDPE, Nylone from various thickness i.e. from 4 microns to 250 microns', NULL, 'website', 'index, follow', '1', '2026-11-22 09:37:26', '2026-11-22 15:07:26'),
(37, 2, 'Adhesive films', 'adhesive-films', 'Adhesive films', '1790412888_a1.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-26 08:54:48', '2026-09-26 08:54:48'),
(40, 5, 'Sequin Punching Machine', 'sequin-punching-machine', 'Automatic sequin punching machine Model is used to punch sequins (Colored plastic slices) of different colors andshapes on garments, curtain and other ornaments. It is widely applied at sectors of garments.Processing and embroidery of home textile and other ornaments.BHI-ASP-125:Adopting 200V / 50 HZ AC supply, this machine can adjust punch speed at 0~420 times / min freely withfriction-driving reeling device ; Punch times can be set at 0~99999 times at random; Feed devices adoptsthe advanced photoelectric system and tamping device adopts the most advanced bilithic mould made of importmaterial which features low noise, long life span and quick speed. The machine adopts fully - enclosed structureand applies advanced plastic-spraying technology on its body and frame as well as adopts adjustable non-fasteningchassis. As a result this machine has the characteristic of compact in structure, beautiful in appearance, easy andsafe to operate and take up little space, etc. This machine is indeed a beautiful and economical sequin punch.', '1790417664_sequin-punching-machine-1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-26 10:14:24', '2026-09-26 10:14:24'),
(41, 5, 'Bopp Tape Slitting Machine', 'bopp-tape-slitting-machine', 'BOPP Tape Manufacturing Plant is a complete industrial solution for coating, drying, slitting, and cutting BOPP film into high-quality adhesive tapes. The plant includes a 1000 mm working-width BOPP coating machine, web aligner units, heaters, blower, motor with control panel, and necessary accessories for efficient continuous production.\r\n\r\nThe BOPP Tape Slitting & Cutting Machines are designed for precise and high-speed conversion of jumbo BOPP tape rolls into required widths and lengths, ensuring accurate cutting, consistent quality, smooth operation, and minimum material wastage.', '1790419490_bopp-tape-slitting-machine-02.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-09-26 10:44:50', '2026-09-26 10:44:50'),
(42, 3, 'Adhesive Tape', 'adhesive-tape', 'Die Cut Adhesive Tape', '1790578163_die-cut-adhesive-tape.png', 'die Cut Adhesive Tape', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:37:59', '2026-10-07 14:37:59'),
(43, 1, 'Plain Labels', 'plain-labels', 'We are engaged in offering Piggy Label Roll this product to our clients. Our range  of all products is widely appreciated by our clients.', '1790593489_piggy-back-label-1.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:20', '2026-11-27 14:58:20'),
(44, 5, 'Printing Machine', 'printing-machine-2', 'Our innovative Reflection Embossing Press, an environment-friendly and ink-free press ,is an invention in the world, Which performs at world-advance level.', '1790662084_picture-1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:37:02', '2026-10-07 14:37:02'),
(45, 5, 'Numbering Machines', 'numbering-machines', 'Laser marking may be used for engraving permanent mark on the surface of various metals and alloys such as steel, aluminum, copper, titanium, gold and silver and on the surface of non-metal material such as porcelain, glass, plastic, rubber and wood. Laser marking is applied to almost all materials.', '1790672014_d1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:36:35', '2026-10-07 14:36:35'),
(46, 5, 'Applicators', 'applicators', 'The machine can accommodate a wide range of products, including Aluminium, Glass, H.D.P.E., Cartons, CDs, Batteries, Bottles, Cassettes, I.V. Bottles, Blister Packs, Pouches, and Food Products. It is useful for placing single-side labels on oval, flat, and CD-shaped products, as well as cartons in a horizontal position. The machine offers an output speed of up to 150 products per minute, making it suitable for efficient and high-speed production applications.', '1790673158_e1.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:36:04', '2026-10-07 14:36:04'),
(47, 5, 'Printing  Machine', 'printing-machine', 'The machine is equipped with a polyester film unwinding system featuring tension control, a mechanical brake, idler rollers, and a heavy-duty frame for easy roll loading and unloading. All rollers are dynamically balanced, ground, and mirror-finished chrome-plated. The heated embossing and impression rollers, driven by a 2 H.P. AC variable drive, ensure precise and consistent embossing.', '1790675295_narrow-web-hard-embossing-machine-with-360-degree-shim-mounting-roller-and-single-indian-compliance.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:35:43', '2026-10-07 14:35:43'),
(48, 3, 'Adhesive Tapes', 'adhesive-tapes', 'The Adhesive Tapes Enable packing  and has played very good function in packing of level and beautiful.', '1790677115_h1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:35:02', '2026-10-07 14:35:02'),
(49, 2, 'General Desing Films', 'general-desing-films', 'General Desing films are specially designed and manufactured using premium quality raw materials, holographic packaging films or printed films are ideal for flexible or rigid packaging which are commonly used for printing, gift-wraps, packaging, lamination, stickers etc.', '1790748490_j1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:33:57', '2026-10-07 14:33:57'),
(50, 5, 'Coating And Lamination Machine', 'coating-and-lamination-machine', 'Coating and Lamination of BOPP, polyester, paper, cellophane, PVC, aluminium foil, and other substrates from 5 to 500 microns. It includes a precision coating unit, dual unwinding stations.', '1790750315_k1.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:32:34', '2026-10-07 14:32:34'),
(51, 5, 'Slitting Machine', 'slitting-machine', 'The machine features pneumatic unwind and winding shafts, an electronic edge guide system, inspection table, circular cutting blade, easy roll handling, and blower suction for side-trim removal. Its heavy-duty structure minimizes vibration, while the operator-friendly control panel provides speed, label counting, web alignment, and automatic stop at preset labels or meters. AC variable drive with PLC ensures efficient operation.', '1790752662_l1.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-07 14:31:09', '2026-10-07 14:31:09'),
(52, 9, 'Tamper Evident seal', 'tamper-evident-seal', 'A tamper-evident seal is a specialized device or packaging feature designed to show visible, irreversible proof if a package, container, or document has been accessed, opened, or altered without authorization', '1790839109_tamper-1.jpg', 'tamper', NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-10-01 10:31:39', '2026-10-01 10:31:39'),
(53, 3, 'Tear Tapes', 'tear-tapes', 'The product line consists of ordinary tear tape, transparent tear tape, tear tape with letter and\r\ncharacter, ornamental tear tape, laser holographic tear tape, hollow-out tear tape, light change\r\ntear tape and contract tear tape.\r\nSelf-adhesive tear tape and tear strips, also known as tear strip or tear-off ribbon are self-adhesive\r\ntear tape, hot-melt adhesive tear tape, holographic tear tape and plain tear tape. With a hot-melt\r\ncoating for food and non-food packaging, for example for cheese triangles, CDs and tobacco products.\r\nThe tear tape can be supplied in several versions (e.g. printed) as required. Different standard colors\r\nand widths can also be delivered directly from stock.', '1791784647_security-tear-tapes.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 05:57:27', '2026-10-12 05:57:27'),
(54, 5, 'WIDE WEB 3D LENS EMBOSSING MACHINE', 'wide-web-3d-lens-embossing-machine', 'It\'s the special equipment for producing 3D Lens BOPP/LD/PVC . It works to transfer the 3d lens using electrotyped\r\nnickel plate onto the above mentioned  through heat and-presserure technology.', '1791785745_lens-embossing-machine.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 06:16:46', '2026-10-12 06:16:46'),
(55, 5, 'Two Colour Flexo Printing Machine', 'two-colour-flexo-printing-machine', 'High-speed flexographic printing machine for shrinkable PVC/PET films, featuring hardened gears, balanced rollers, approved electricals, easy operation, and efficient roll handling. It includes a modern control panel, digital temperature controller, speed meter, length counter, specially designed ink trays, dancer roller, heavy-duty vibration-resistant structure, precise colour registration, uniform drying system, and advanced AC variable-speed drive.', '1791794939_two-colour-flexo-printing-machine.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 08:48:59', '2026-10-12 08:48:59'),
(56, 6, 'Glass Induction Wads', 'glass-induction-wads', 'Premium Glass Induction Wads designed for airtight sealing of glass bottles and jars. These wads provide excellent tamper-evidence, leak protection, and extended shelf life for food, pharmaceutical, and cosmetic products. Compatible with induction sealing machines, they ensure a secure bond between the cap and the glass container. Available in various sizes, thicknesses, and sealing layers to suit specific packaging needs. Custom printing options available.', '1791796690_metallic-foil-seal-collection.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 09:18:10', '2026-10-12 09:18:10'),
(57, 6, 'Holographics Wads', 'holographics-wads', 'An e-beam technology is based on synthesizing of micro relief with specified parameters by electronic beam, which can be focused in a spot with a few nanometer sizes. Calculation of micro relief parameters by synthesizing of image in optical range makes the e-beam technology as a purely digital task. The e-beam technology occupies the particular place among other hologram’s recording technologies due to the following reasons:', '1791797269_holographics-wads.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 09:27:49', '2026-10-12 09:27:49'),
(58, 3, 'Transparent Tear Tape 2 Mm X 5000 Meters', 'transparent-tear-tape-2-mm-x-5000-meters', 'The shrinkage tear tapes are increased hot performance of shrinking at the foundations of other tear tapes, Enable packing leveling and ignore wrinkles, and has played very good function in packing of level and beautiful.', '1791798179_transparent-tear-tapes.jpeg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 09:42:59', '2026-10-12 09:42:59'),
(59, 3, 'Tamper Evident Tape', 'tamper-evident-tape', 'Tamper Evident Tape is a high-security sealing solution designed to protect packages, cartons, and containers from unauthorized access. Made with strong adhesive backing, this tape provides a visible indication of tampering by leaving behind a clear \"VOID\" message or residue when removed or altered. Once applied, it cannot be reapplied without showing evidence of interference, making it an ideal choice for shipping, storage, and sensitive goods handling.', '1791798733_tamper-evident-tape.png', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-10-12 09:52:13', '2026-10-12 09:52:13'),
(60, 1, 'Stock Hologram', 'stock-hologram', 'We have some stock holograms, which can be custom printed with your company name, Logo, Serial Number and other features.\r\n\r\nApplication of Hologram:-\r\nAnybody can use a part of their product or packaging, to give some aesthetic look or to attract attention of the users / consumers. Normal paper or PVC labels can be replaced with these holographic labels', '1794562778_rectunglar-hologram.jpeg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:15', '2026-11-27 14:58:15'),
(61, 1, 'Sheet Form Hologram', 'sheet-form-hologram', 'Security holograms are advanced anti-counterfeit labels designed to protect products from tampering, duplication, and unauthorized access. Featuring unique 3D effects, vibrant colors, and visible or concealed security features, they help authenticate products and enhance brand image. These tamper-evident holograms are ideal for packaging, electronics, documents, and other products requiring authenticity verification and brand protection.', '1791801095_sheet-form-hologram-labels-customized-holograms.jpeg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:13', '2026-11-27 14:58:13'),
(62, 1, 'Holographic Strip Labels', 'holographic-strip-labels', 'Paper labels can now have holographic strips built into them for added security and authentication. The holographic strip is a thin layer that is integrated into the paper label during the label-making process and contains a holographic image. The hologram strip has a distinctive pattern that may be seen from various perspectives. The strip is made to be challenging to duplicate or copy, making it a useful anti-counterfeiting measure.', '1791801344_holographic-strip-labels.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:10', '2026-11-27 14:58:10'),
(63, 1, 'Transparent Id Hologram', 'transparent-id-hologram', 'Transparent ID hologram is a unique type of hologram that is widely used in various industries. It is a security feature that helps to prevent counterfeiting and fraudulent activities. The hologram is transparent and can be applied to various surfaces such as paper, plastic, and metal.', '1791801702_transparent-id-hologram.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:08', '2026-11-27 14:58:08'),
(64, 1, 'Holograms', 'holograms', 'Bajaj offers a wide range of  holograms designed to enhance product security, identification, and differentiation. These holograms can be used to distinguish product ranges, batch lots, and geographical regions while providing an attractive appearance and an additional layer of security. Available in Silver, Copper, Gold, Forest Green, Twilight Blue, Silver Void, Neon Red, Neon Purple, Royal Blue, Turquoise, Black, Transparent, Semi-Transparent, and Silver with Gold, these holograms offer versatile solutions for branding and product authentication.', '1791802084_color-hologram.jpg', 'Holograms', 'Holograms', '', NULL, 'Bajaj offers a wide range of  holograms designed to enhance product security, identification, and differentiation. These holograms can be used to distinguish product ranges, batch lots, and geographical regions while providing an attractive appearance and an additional layer of security. Available in Silver, Copper, Gold, Forest Green, Twilight Blue, Silver Void, Neon Red, Neon Purple, Royal Blue, Turquoise, Black, Transparent, Semi-Transparent, and Silver with Gold, these holograms offer versatile solutions for branding and product authentication.', NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '1', '2026-11-23 11:00:31', '2026-11-23 16:30:31'),
(65, 1, 'Spool Form Hologram', 'spool-form-hologram', 'The holograms are supplied in spool form with a gap of minimum 2.5-3 mm between two holograms. These holograms can be applied both manually and automatically using automatic dispensing machine.\r\n\r\nRecommended for: Brand Protection, Document Protection, Brand Promotion, Aesthetic look, High Volume Product, suitable for line induction etc.', '1791802389_spool-form-hologram.jpg', NULL, NULL, '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', '0', '2026-11-27 09:28:02', '2026-11-27 14:58:02');

-- --------------------------------------------------------

--
-- Table structure for table `sub_sub_category`
--

CREATE TABLE `sub_sub_category` (
  `id` int(11) NOT NULL,
  `category_id` int(11) NOT NULL,
  `sub_category_id` int(11) NOT NULL,
  `name` varchar(225) NOT NULL,
  `slug` varchar(225) NOT NULL,
  `description` longtext DEFAULT NULL,
  `image` varchar(225) DEFAULT NULL,
  `image_alt` varchar(255) DEFAULT NULL,
  `youtube_link` varchar(255) DEFAULT NULL,
  `pdf` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` text DEFAULT NULL,
  `meta_keywords` text DEFAULT NULL,
  `canonical_url` varchar(500) DEFAULT NULL,
  `og_title` varchar(255) DEFAULT NULL,
  `og_description` text DEFAULT NULL,
  `og_image` varchar(255) DEFAULT NULL,
  `og_type` varchar(100) DEFAULT 'website',
  `robots` varchar(100) DEFAULT 'index, follow',
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sub_sub_category`
--

INSERT INTO `sub_sub_category` (`id`, `category_id`, `sub_category_id`, `name`, `slug`, `description`, `image`, `image_alt`, `youtube_link`, `pdf`, `meta_title`, `meta_description`, `meta_keywords`, `canonical_url`, `og_title`, `og_description`, `og_image`, `og_type`, `robots`, `status`, `created_at`, `updated_at`) VALUES
(16, 4, 18, 'Hot Stamping Foils', 'hot-stamping-foils', 'Metallic hot stamping foils are multi-layered polyester films used to transfer a highly reflective, luxurious metallic finish onto substrates like paper, plastics, leather, and textiles.', '1790233286_6ab4cac6ec79d.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-24 07:01:26', '2026-11-27 13:52:27'),
(17, 2, 16, 'Holographic Self-Adhesive Film', 'holographic-self-adhesive-film', 'Holographic self-adhesive film is a versatile crafting and branding material that applies a shimmering, light-catching rainbow or geometric finish to various surfaces.', '1790235652_6ab4d40427ebe.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-24 07:40:52', '2026-09-24 07:40:52'),
(18, 2, 16, 'Holographic Lamination Film', 'holographic-lamination-film', 'Holographic lamination film is a thin, multi-layered plastic sheet embedded with distinct light-diffusing patterns that create a vibrant, color-shifting aesthetic when exposed to light.', '1790235931_6ab4d51b3cd40.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-24 07:45:31', '2026-09-24 07:45:31'),
(19, 4, 18, 'Cold Stamping Foil', 'cold-stamping-foil', 'Holographic hot stamping foils are specialized, multi-layered polyester films embedded with laser-etched nano-optical microstructures that diffract light into a dynamic \"rainbow\" or three-dimensional spectrum.', '1790241382_6ab4ea66074e2.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-24 09:16:22', '2026-11-27 13:53:06'),
(20, 2, 17, 'Pvc-flims', 'pvc-flims', 'pvc-flims', '1790402589_6ab7601d3ecee.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 05:56:43', '2026-09-26 06:03:09'),
(21, 2, 26, 'Lamination Polyster Flim', 'lamination-polyster-flim', NULL, '1790403918_6ab7654e3bdd2.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 06:25:18', '2026-09-26 06:25:18'),
(22, 2, 37, 'Adhesive _films', 'adhesive-films', 'Adhesive _films', '1790412980_6ab788b4e7197.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 08:56:20', '2026-09-26 08:56:20'),
(23, 4, 19, 'Aluminium Container Foil', 'aluminium-container-foil', '2 mm Copper Foil Sheet, 1.16 Ft X 4 Ft (14\"X48\")', '1790414420_6ab78e54a1ff4.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 09:20:20', '2026-11-27 13:56:07'),
(25, 5, 40, 'Sequin-punching-machine', 'sequin-punching-machine', 'Automatic sequin punching machine Model is used to punch sequins (Colored plastic slices) of different colors andshapes on garments, curtain and other ornaments.', '1790417821_6ab79b9d5d150.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 10:17:01', '2026-09-26 10:17:01'),
(26, 5, 41, 'Bopp Tape Slitting Machine', 'bopp-tape-slitting-machine', 'BOPP Tape Manufacturing Plant is a complete industrial solution for coating, drying, slitting, and cutting BOPP film into high-quality adhesive tapes. The plant includes a 1000 mm working-width BOPP coating machine, web aligner units, heaters, blower, motor with control panel, and necessary accessories for efficient continuous production.\r\n\r\nThe BOPP Tape Slitting & Cutting Machines are designed for precise and high-speed conversion of jumbo BOPP tape rolls into required widths and lengths, ensuring accurate cutting, consistent quality, smooth operation, and minimum material wastage.', '1790420601_6ab7a679e1790.jpg', 'Bopp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-26 11:03:21', '2026-09-26 11:03:21'),
(27, 3, 42, 'Die Cut Adhesive Tape', 'die-cut-adhesive-tape', 'Die Cut Adhesive Tape', '1790578221_6aba0e2d0536e.png', 'die cut adhesive tape', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-28 06:50:21', '2026-09-28 06:50:21'),
(28, 4, 19, 'House Aluminium Foil', 'house-aluminium-foil', '110 GSM Aluminium Foil Jumbo Rolls refer to large, high-quality rolls of aluminum foil that weigh 110 grams per square meter (GSM). These rolls are often used in various industries, including food service, packaging, and manufacturing, due to their durability, versatility, and excellent barrier properties.', '1790586924_6aba302ca6f73.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-28 09:15:24', '2026-11-27 13:54:34'),
(29, 4, 19, 'Aluminium Blister Foil', 'aluminium-blister-foil', 'Aluminum Silver Aluminium Blister Foil', '1790591902_6aba439e95505.jfif', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-28 10:38:22', '2026-11-27 13:53:57'),
(30, 4, 19, 'Printed Foil', 'printed-foil', 'Aluminum Silver Aluminum Blister Foil', '1790592805_6aba4725cd244.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-28 10:53:25', '2026-11-27 13:56:43'),
(31, 1, 15, 'Piggy Label Roll', 'piggy-label-roll', 'We are engaged in offering Piggy Label Roll this product to our clients. Our range  of all products is widely appreciated by our clients.', '1790593540_6aba4a0405046.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-28 11:05:40', '2026-11-27 14:48:30'),
(32, 5, 44, 'Embossing machine', 'embossing-machine', 'Our innovative Reflection Embossing Press ,an environment-friendly and ink-free press ,is an invention in the world, Which performs at world-advance level.', '1790662175_6abb561f8cfbb.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-29 06:09:35', '2026-09-29 06:09:35'),
(33, 5, 45, 'Laser Numbering Machine', 'laser-numbering-machine', 'Laser marking may be used for engraving permanent mark on the surface of various metals and alloys such as steel, aluminum, copper, titanium, gold and silver and on the surface of non-metal material such as porcelain, glass, plastic, rubber and wood. Laser marking is applied to almost all materials.', '1790672090_6abb7cda89709.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-29 08:54:50', '2026-09-29 08:54:50'),
(34, 5, 46, 'Label Applicator', 'label-applicator', 'The machine can accommodate a wide range of products, including Aluminium, Glass, H.D.P.E., Cartons, CDs, Batteries, Bottles, Cassettes, I.V. Bottles, Blister Packs, Pouches, and Food Products. It is useful for placing single-side labels on oval, flat, and CD-shaped products, as well as cartons in a horizontal position. The machine offers an output speed of up to 150 products per minute, making it suitable for efficient and high-speed production applications.', '1790673311_6abb819f0a065.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-29 09:15:11', '2026-09-29 09:36:47'),
(35, 5, 47, 'Hard Embossing machine', 'hard-embossing-machine', 'The machine is equipped with a polyester film unwinding system featuring tension control, a mechanical brake, idler rollers, and a heavy-duty frame for easy roll loading and unloading. All rollers are dynamically balanced, ground, and mirror-finished chrome-plated. The heated embossing and impression rollers, driven by a 2 H.P. AC variable drive, ensure precise and consistent embossing.', '1790675393_6abb89c15cf76.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-29 09:49:53', '2026-09-29 09:49:53'),
(36, 3, 48, 'Tear Tape', 'tear-tape', 'The shrinkage tear tapes are increased hot performance of shrinking at the foundations of other tear tapes, Enable packing leveling and ignore wrinkles, and has played very good function in packing of level and beautiful.', '1790677224_6abb90e88b7fa.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-29 10:20:24', '2026-09-29 10:20:24'),
(37, 2, 49, 'Fresnel Lens Film', 'fresnel-lens-film', 'Holographic films are specially designed and manufactured using premium quality raw materials, holographic packaging films are ideal for flexible or rigid packaging which are commonly used for printing, gift-wraps, packaging, lamination, stickers etc.', '1790748608_6abca7c08c428.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 06:10:08', '2026-09-30 06:10:08'),
(38, 5, 50, 'Coating and lamination machine', 'coating-and-lamination-machine', 'The machine features a heavy-duty modular construction suitable for coating and lamination of BOPP, polyester, paper, cellophane, PVC, aluminium foil, and other substrates from 10–120 microns. It includes a precision coating unit, dual unwinding stations, 25-foot heated drying chamber, lamination and centre-winding unit, vibration-free basement, and a fully equipped control panel for efficient operation.', '1790750412_6abcaeccf2c7a.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 06:40:12', '2026-09-30 06:40:12'),
(39, 5, 51, 'Slitting machine', 'slitting-machine', 'The machine features pneumatic unwind and winding shafts, an electronic edge guide system, inspection table, circular cutting blade, easy roll handling, and blower suction for side-trim removal. Its heavy-duty structure minimizes vibration, while the operator-friendly control panel provides speed, label counting, web alignment, and automatic stop at preset labels or meters. AC variable drive with PLC ensures efficient operation.', '1790752738_6abcb7e2a0bea.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 07:18:58', '2026-09-30 07:19:44'),
(40, 2, 16, 'Flower Holographic Film', 'flower-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790758420_6abcce14e8b3f.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 08:53:40', '2026-09-30 08:53:40'),
(41, 2, 16, 'Butterfly Holographic Films', 'butterfly-holographic-films', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790758774_6abccf767b348.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 08:59:34', '2026-09-30 08:59:34'),
(42, 2, 16, 'Colourful Stars Holographic Film', 'colourful-stars-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790759467_6abcd22b2b680.webp', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 09:11:07', '2026-09-30 09:11:07'),
(43, 2, 16, 'Ziczac Holographic Film', 'ziczac-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760076_6abcd48cb58ab.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 09:21:16', '2026-09-30 09:21:16'),
(44, 2, 16, 'Rainy Holographic Film', 'rainy-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760334_6abcd58ea2051.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 09:25:34', '2026-09-30 09:25:34'),
(46, 2, 16, 'Bubbles holographic films', 'bubbles-holographic-films', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices.', '1790760860_6abcd79ca1649.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 09:34:20', '2026-09-30 09:34:20'),
(47, 2, 16, 'Spotted Holographic Film', 'spotted-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices', '1790762654_6abcde9e2df40.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 10:04:14', '2026-09-30 10:04:14'),
(48, 2, 16, 'Pillar Of Light Holographic Film', 'pillar-of-light-holographic-film', 'Our holographic packaging films are premium-quality PET and BOPP films designed for flexible and rigid packaging, printing, gift wrapping, lamination, and stickers. Available in metallized or transparent finishes, they can be supplied in various widths and thicknesses with stock or customized holographic patterns to meet specific customer requirements at competitive prices', '1790762931_6abcdfb33e28e.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-09-30 10:08:51', '2026-09-30 10:08:51'),
(50, 5, 21, 'Flexible Packaging  Machine', 'flexible-packaging-machine', 'Flexible Packaging Machine', '1791624201_6aca040995d25.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 08:52:22', '2026-10-10 09:23:21'),
(51, 3, 22, 'Packaging Tapes=', 'packaging-tapes', 'Packing tape is a strong, single-sided adhesive film used to seal cardboard boxes, parcels, and shipping containers for storage or transit.', '1791625892_6aca0aa49b9c6.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 09:51:32', '2026-10-10 09:51:32'),
(52, 3, 22, 'Packaging Tapes', 'packaging-tapes-2', 'Packing tape is a strong, single-sided adhesive film used to seal cardboard boxes, parcels, and shipping containers for storage or transit', '1791626614_6aca0d767f2ba.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 10:03:34', '2026-10-10 10:03:34'),
(53, 3, 23, 'Plain Tapes', 'plain-tapes', 'Packing tapes (commonly made of BOPP or Bially-Oriented Polypropylene) are high-strength pressure-sensitive adhesive tapes engineered specifically for closing and sealing corrugated fiberboard boxes. They offer high mechanical strength, moisture resistance, and the ability to perform reliably across temperature extremes.', '1791628192_6aca13a0982c6.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 10:29:52', '2026-10-10 10:29:52'),
(54, 3, 30, 'void tapes', 'void-tapes', 'Packing tapes (commonly made of BOPP or Bially-Oriented Polypropylene) are high-strength pressure-sensitive adhesive tapes engineered specifically for closing and sealing corrugated fiberboard boxes. They offer high mechanical strength, moisture resistance, and the ability to perform reliably across temperature extremes.', '1791630302_6aca1bde8514c.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 11:05:02', '2026-10-10 11:05:02'),
(55, 6, 24, 'Induction sealing wads', 'induction-sealing-wads', 'Designed as a single layer that seals directly to the container mouth, eliminating the need for secondary liners or backing materials.', '1791631823_6aca21cf3a9d8.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 11:30:23', '2026-10-10 11:30:23'),
(56, 6, 25, 'Foam wads', 'foam-wads', 'Foam wads (such as Expanded Polyethylene [EPE] foam liners and induction sealing wads) are circular discs placed inside bottle and jar caps to provide cushioning, prevent leaks, and offer tamper-evident sealing.', '1791632892_6aca25fce3615.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-10 11:48:12', '2026-10-10 11:48:12'),
(57, 3, 53, 'Security Tear Tapes', 'security-tear-tapes', 'The product line consists of ordinary tear tape, transparent tear tape, tear tape with letter and\r\ncharacter, ornamental tear tape, laser holographic tear tape, hollow-out tear tape, light change\r\ntear tape and contract tear tape.\r\nSelf-adhesive tear tape and tear strips, also known as tear strip or tear-off ribbon are self-adhesive\r\ntear tape, hot-melt adhesive tear tape, holographic tear tape and plain tear tape. With a hot-melt\r\ncoating for food and non-food packaging, for example for cheese triangles, CDs and tobacco products.\r\nThe tear tape can be supplied in several versions .', '1791784732_6acc771cd7f55.png', 'Security Tear tapes', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 05:58:52', '2026-10-12 05:58:52'),
(58, 5, 54, 'WIDE WEB 3D LENS EMBOSSING MACHINE', 'wide-web-3d-lens-embossing-machine', 'It\'s the special equipment for producing 3D Lens BOPP/LD/PVC . It works to transfer the 3d lens using electrotyped\r\nnickel plate onto the above mentioned  through heat and-presserure technology.\r\nPLC control system, quick to master roller without oil leakage, no affecting on master plate seam during heating and\r\npressing no wrinkling and shrinking during embossing only 1 meter long  wasted for starting embossing energy-saving\r\nand multi functional it\'s widely applied to printing and packing industry as material are ideal for decorating and\r\nanti-counterfeit purpose.', '1791785893_6acc7ba50715a.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 06:18:13', '2026-10-12 06:18:13'),
(59, 2, 28, 'Silver Metallized Polyester Film', 'silver-metallized-polyester-film', 'We are bulk supplier of silver polyester film and we are provided all over india our product. In this product best shining.', '1791788800_6acc8700dc6cc.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 07:06:40', '2026-10-12 07:06:40'),
(60, 5, 55, 'Two Colour Flexo Printing Machine', 'two-colour-flexo-printing-machine', 'High-speed flexographic printing machine for shrinkable PVC/PET films, featuring hardened gears, balanced rollers, approved electricals, easy operation, and efficient roll handling. It includes a modern control panel, digital temperature controller, speed meter, length counter, specially designed ink trays, dancer roller, heavy-duty vibration-resistant structure, precise colour registration, uniform drying system, and advanced AC variable-speed drive.', '1791795002_6acc9f3acb508.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 08:50:02', '2026-10-12 08:50:02'),
(61, 2, 36, 'Bare BOPP Heat Sealable Films', 'bare-bopp-heat-sealable-films', 'the assistance of our processing team and equipped infrastructure, we have been able to offer premium quality Heat Seal BOPP Films. Our professionals process these films using finest quality raw materials in compliance with industry laid parameters. Know for their unmatched quality, smooth texture and optimum moisture protection, these BOPP films are used for the packaging of crockery item, handicrafts and bone china items.', '1791795790_6acca24eedaa6.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:03:10', '2026-10-12 09:03:10'),
(62, 6, 56, 'Glass Induction Wads', 'glass-induction-wads', 'Premium Glass Induction Wads designed for airtight sealing of glass bottles and jars. These wads provide excellent tamper-evidence, leak protection, and extended shelf life for food, pharmaceutical, and cosmetic products. Compatible with induction sealing machines, they ensure a secure bond between the cap and the glass container. Available in various sizes, thicknesses, and sealing layers to suit specific packaging needs. Custom printing options available.', '1791796728_6acca5f83f49e.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:18:48', '2026-10-12 09:18:48'),
(63, 6, 57, 'Holographics Wads', 'holographics-wads', 'An e-beam technology is based on synthesizing of micro relief with specified parameters by electronic beam, which can be focused in a spot with a few nanometer sizes. Calculation of micro relief parameters by synthesizing of image in optical range makes the e-beam technology as a purely digital task. The e-beam technology occupies the particular place among other hologram’s recording technologies due to the following reasons:', '1791797314_6acca8421e1c2.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:28:34', '2026-10-12 09:28:34'),
(64, 3, 58, 'Transparent Tear Tape 2 Mm X 5000 Meters', 'transparent-tear-tape-2-mm-x-5000-meters', 'The shrinkage tear tapes are increased hot performance of shrinking at the foundations of other tear tapes, Enable packing leveling and ignore wrinkles, and has played very good function in packing of level and beautiful.', '1791798238_6accabde610e3.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:43:58', '2026-10-12 09:43:58'),
(65, 3, 59, 'Tamper Evident Tape', 'tamper-evident-tape', 'Tamper Evident Tape is a high-security sealing solution designed to protect packages, cartons, and containers from unauthorized access. Made with strong adhesive backing, this tape provides a visible indication of tampering by leaving behind a clear \"VOID\" message or residue when removed or altered. Once applied, it cannot be reapplied without showing evidence of interference, making it an ideal choice for shipping, storage, and sensitive goods handling.', '1791798765_6accadeda6f43.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:52:45', '2026-10-12 09:52:45'),
(66, 3, 53, 'Red Tear Tape 1.6 mm x 5000 Meters', 'red-tear-tape-16-mm-x-5000-meters', 'The laser tear tapes has many kinds of anti counterfeit functions, According to the demand, can be made of single or many kinds of anti counterfeit functions in integrative laser tear tapes. Such as Holographic, fretwork, miniature characters, many kinds of material compound, polygenetic chromatography etc.The laser tear tapes has many kinds of anti counterfeit functions, According to the demand, can be made of single or many kinds of anti counterfeit functions in integrative laser tear tapes. Such as Holographic, fretwork, miniature characters, many kinds of material compound, polygenetic chromatography etc.', '1791799078_6accaf265ccc3.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 09:57:58', '2026-10-12 09:57:58'),
(67, 3, 53, 'Silver Holographic Tear Tape 2 mm x 10000 Meters', 'silver-holographic-tear-tape-2-mm-x-10000-meters', 'Instead of hologram in label form one can take it in tape form to use it to seal a packet or container and to reduce time consumption for bulk quantity. Just as a normal self adhesive tape one can use holographic tape also for their packaging needs.', '1791799447_6accb0978a2d1.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:04:07', '2026-10-12 10:04:07'),
(68, 1, 64, 'Stock Hologram', 'stock-hologram', 'We have some stock holograms, which can be custom printed with your company name, Logo, Serial Number and other features.\r\n\r\nApplication of Hologram:-\r\nAnybody can use a part of their product or packaging, to give some aesthetic look or to attract attention of the users / consumers. Normal paper or PVC labels can be replaced with these holographic labels.', '1794562819_6af6db0363bab.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:27:06', '2026-11-27 14:47:02'),
(69, 1, 64, 'Sheet Form Hologram', 'sheet-form-hologram', 'Security holograms are advanced anti-counterfeit labels designed to protect products from tampering, duplication, and unauthorized access. Featuring unique 3D effects, vibrant colors, and visible or concealed security features, they help authenticate products and enhance brand image. These tamper-evident holograms are ideal for packaging, electronics, documents, and other products requiring authenticity verification and brand protection.', '1791801122_6accb722af359.jpeg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:32:02', '2026-11-27 14:47:25'),
(70, 1, 64, 'Holographic Strip Labels', 'holographic-strip-labels', 'Paper labels can now have holographic strips built into them for added security and authentication. The holographic strip is a thin layer that is integrated into the paper label during the label-making process and contains a holographic image. The hologram strip has a distinctive pattern that may be seen from various perspectives. The strip is made to be challenging to duplicate or copy, making it a useful anti-counterfeiting measure.', '1791801382_6accb826251a3.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:36:22', '2026-11-27 14:47:41'),
(71, 1, 64, 'Transparent Id Hologram', 'transparent-id-hologram', 'Transparent ID hologram is a unique type of hologram that is widely used in various industries. It is a security feature that helps to prevent counterfeiting and fraudulent activities. The hologram is transparent and can be applied to various surfaces such as paper, plastic, and metal.', '1791801735_6accb987240e2.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:42:15', '2026-11-27 14:47:58'),
(72, 1, 64, 'Color Hologram', 'color-hologram', 'BHI offers a wide range of colored holograms designed to enhance product security, identification, and differentiation. These holograms can be used to distinguish product ranges, batch lots, and geographical regions while providing an attractive appearance and an additional layer of security. Available in Silver, Copper, Gold, Forest Green, Twilight Blue, Silver Void, Neon Red, Neon Purple, Royal Blue, Turquoise, Black, Transparent, Semi-Transparent, and Silver with Gold, these holograms offer versatile solutions for branding and product authentication.', '1791802142_6accbb1ebef32.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:49:02', '2026-10-12 10:49:02'),
(73, 1, 64, 'Spool Form Hologram', 'spool-form-hologram', 'The holograms are supplied in spool form with a gap of minimum 2.5-3 mm between two holograms. These holograms can be applied both manually and automatically using automatic dispensing machine.\r\n\r\nRecommended for: Brand Protection, Document Protection, Brand Promotion, Aesthetic look, High Volume Product, suitable for line induction etc.', '1791802434_6accbc425157d.jpg', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 10:53:54', '2026-11-23 17:00:08'),
(74, 1, 15, 'Paper Label Stickers', 'paper-label-stickers', 'BHI is a leading manufacturer, exporter, and supplier of premium-quality holographic films, HRI films, and holographic paper. Our films are made from high-quality PET and BOPP materials and are ideal for printing, gift wrapping, packaging, lamination, and stickers. Available in metallized or transparent options, we offer stock and customized holographic patterns in various widths and thicknesses to meet diverse packaging requirements.', '1791803078_6accbec63f539.png', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 'website', 'index, follow', 1, '2026-10-12 11:04:38', '2026-10-12 11:04:38');

-- --------------------------------------------------------

--
-- Table structure for table `tax_slab_master`
--

CREATE TABLE `tax_slab_master` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `cgst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `sgst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `igst` decimal(5,2) NOT NULL DEFAULT 0.00,
  `status` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `tax_slab_master`
--

INSERT INTO `tax_slab_master` (`id`, `name`, `cgst`, `sgst`, `igst`, `status`, `created_at`, `updated_at`) VALUES
(1, 'GST 18%', 9.00, 9.00, 18.00, 1, '2026-09-28 05:01:51', '2026-09-28 05:33:04'),
(2, 'GST 12%', 6.00, 6.00, 12.00, 1, '2026-09-28 05:18:07', '2026-09-28 05:50:34'),
(3, 'GST 5%', 2.50, 2.50, 5.00, 1, '2026-09-28 05:19:14', '2026-10-09 06:36:41'),
(4, 'GST 28%', 14.00, 14.00, 28.00, 1, '2026-09-28 05:33:26', '2026-09-28 05:33:26');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `alternative_phone_no` varchar(20) DEFAULT NULL,
  `house_no` varchar(100) DEFAULT NULL,
  `address1` varchar(255) DEFAULT NULL,
  `address2` varchar(255) DEFAULT NULL,
  `locality` varchar(150) DEFAULT NULL,
  `landmark` varchar(150) DEFAULT NULL,
  `town` varchar(100) DEFAULT NULL,
  `district` varchar(100) DEFAULT NULL,
  `city` varchar(100) DEFAULT NULL,
  `state` varchar(100) DEFAULT NULL,
  `pincode` varchar(10) DEFAULT NULL,
  `address_type` enum('Home','Work') DEFAULT NULL,
  `pan_number` varchar(20) DEFAULT NULL,
  `gst_number` varchar(30) DEFAULT NULL,
  `company_name` varchar(255) DEFAULT NULL,
  `personal_address` longtext DEFAULT NULL,
  `company_documents` text DEFAULT NULL,
  `profile_image` varchar(255) DEFAULT NULL,
  `details_accepted` tinyint(1) NOT NULL DEFAULT 0,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `remember_token` longtext DEFAULT NULL,
  `reset_otp_hash` varchar(255) DEFAULT NULL,
  `reset_otp_attempts` tinyint(3) UNSIGNED NOT NULL DEFAULT 0,
  `reset_otp_expires` datetime DEFAULT NULL,
  `updated_at` timestamp NOT NULL DEFAULT '0000-00-00 00:00:00'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `alternative_phone_no`, `house_no`, `address1`, `address2`, `locality`, `landmark`, `town`, `district`, `city`, `state`, `pincode`, `address_type`, `pan_number`, `gst_number`, `company_name`, `personal_address`, `company_documents`, `profile_image`, `details_accepted`, `password`, `created_at`, `remember_token`, `reset_otp_hash`, `reset_otp_attempts`, `reset_otp_expires`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', '9810156578', '', '', 'Spaze it park gusragon', '', '', '', '', '', 'Gurgaon', 'Gurgaon', '122018', 'Work', 'AABCB5456F', '06AABCB5456F1ZW', 'test', 'fvfdvfv', '[\"uploads\\/company_docs\\/company_1_1c9a2d344b38eede565b096b4b6ddf7f.png\",\"uploads\\/company_docs\\/company_1_dd40177825da77c2d9fac0378beaeb68.png\"]', 'uploads/profile/profile_1_1791541827.png', 1, '$2y$12$OOUeOkDFIi59B8weCEoPhuCkeWf08nMt5JmNzJSlM4W8s5jPH1EF6', '2026-08-10 10:16:20', 'hrAqOcsn41EKELfgv6j60MNNmd26abfsOP9tQj6sOIAEUSazImgoomjy9Qwe', NULL, 0, NULL, '2026-08-26 05:23:13'),
(2, 'admin', 'admin2@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$10$8EcfdR.77.kxxvUyuXXDOuJmvtMPIF1sUGdPK3453m0noMxdiPwB2', '2026-08-12 12:29:02', '', NULL, 0, NULL, '0000-00-00 00:00:00'),
(3, 'Raj kashyap', 'testing@gmail.com', '6392514318', '7784029915', '', 'Spaze it park', '', '', '', '', '', 'Gurgaon', 'Haryana', '122018', 'Work', 'GRFPK8765G', '24AAAGM0289C1ZP', '', '', '', 'uploads/profile/profile_3_1791005605.png', 1, '$2y$12$JtPh8mfYr8Q2bpNGgn9E.umwqN1Dljp46NolNIY6jQ1f5ygWX5nju', '2026-09-29 06:12:48', '', NULL, 0, NULL, '2026-10-09 05:13:20'),
(4, 'Kapil Bajaj', 'ospac@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$10$SAO2UIzPEVsLfPwSwqPSdeoQ0UY3oM3tDtOEgMvNSu2/VS8.yNSfO', '2026-09-29 11:53:32', '', NULL, 0, NULL, '0000-00-00 00:00:00'),
(5, 'astha', 'pearltank3@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$10$izj1v8GnIgg8iUUqjVPpe.DeJRhyNgwLqYoIAI7f1MdSzbSVqAswq', '2026-10-01 09:27:58', '', NULL, 0, NULL, '0000-00-00 00:00:00'),
(6, 'Anurag Anand', 'anuraganand170@gmail.com', '', '', '', '191/1,d-6,Sector-6,Rohini,Delhi', '', '', '', 'Rohini', '', 'Delhi', 'Delhi', '110085', '', '', '', '', '', '', 'uploads/profile/profile_6_1791192966.jpg', 1, '$2y$10$xvMDNZhlPPXgQM2trbCz9eBWssKVOUnpq0mpAUzKpnkuXNlPVEK6a', '2026-10-05 09:32:00', '', '$2y$10$ed6yU7WCvWIqHsLZDIC/WumUhki59wAlOSGXjs5bgWPnXMY.l80ie', 0, '2026-11-13 11:38:06', '2026-10-17 15:55:08'),
(7, 'Anurag Anand', 'anurag@gmail.com', '', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$10$Ln0vWVYHeRzrQYfb96P/4e4hS19SLDzaSWffUViuggTe7pfEC0OrK', '2026-10-10 05:05:15', '', NULL, 0, NULL, '0000-00-00 00:00:00'),
(8, 'Guest', 'guestadmin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$12$U26RCAkMJ2VGNut9Qd5GBuhtiVu6Zx/Hb/McZAHF6ibkESYojSmBa', '2026-10-12 10:48:23', NULL, NULL, 0, NULL, '2026-10-12 10:48:23'),
(9, 'Superadmin', 'superadmin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$12$iuJ4m3wxx2rfK27suXf5tOmtSaAp24Iw5owv9pSINAUgNjBpkHXmC', '2026-10-12 10:50:47', NULL, NULL, 0, NULL, '2026-10-12 10:50:47'),
(10, 'MANISHA', 'manishachaudhary3012@gmail.com', '88266-14272', '', '', 'guragon', '', '', '', '', '', 'gurgaon', 'haryana', '122018', 'Work', '', '', '', '', '', 'uploads/profile/profile_10_1791957420.png', 1, '$2y$12$yP89ouc1oYBnI4pGJsqFwepN3aJ8N5GWy.aXiTKrM2nIC2fxvsxdq', '2026-10-14 05:55:31', NULL, NULL, 0, NULL, '2026-10-15 08:46:44'),
(11, 'Ram Babu', 'rajbabu@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$12$XgbTNTmMqBpHHiQjma5Oq.YFVHGBFDU0qMWjpCX2Le4tFGd3oxMNi', '2026-10-16 16:55:43', NULL, NULL, 0, NULL, '2026-10-16 16:55:43'),
(12, 'Raj kashyap', 'mainadmin@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, '', '', '', NULL, 0, '$2y$12$8DvoM7FCtRq6EbkanoivhuBswPSBxysU8PH3SlLv70q41SUB4GLem', '2026-10-16 17:43:31', NULL, NULL, 0, NULL, '2026-10-16 17:43:31'),
(13, 'anuragsir', 'anuragsir@gmail.com', NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 0, '$2y$10$4ASoVg/5Rngn290nMEvfPu.ifEkF5dKfSCb9H/1of6tiflzK3OSHi', '2026-11-14 11:34:29', NULL, NULL, 0, NULL, '0000-00-00 00:00:00');

-- --------------------------------------------------------

--
-- Table structure for table `user_roles`
--

CREATE TABLE `user_roles` (
  `user_id` int(11) NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Dumping data for table `user_roles`
--

INSERT INTO `user_roles` (`user_id`, `role_id`) VALUES
(9, 1),
(1, 2),
(8, 3),
(11, 3);

-- --------------------------------------------------------

--
-- Table structure for table `wishlists`
--

CREATE TABLE `wishlists` (
  `id` int(10) UNSIGNED NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `wishlists`
--

INSERT INTO `wishlists` (`id`, `user_id`, `product_id`, `created_at`) VALUES
(15, 6, 65, '2026-10-06 08:43:25');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admins`
--
ALTER TABLE `admins`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `admin_permissions`
--
ALTER TABLE `admin_permissions`
  ADD PRIMARY KEY (`admin_id`,`permission_id`),
  ADD KEY `idx_admin_permissions_permission` (`permission_id`);

--
-- Indexes for table `admin_roles`
--
ALTER TABLE `admin_roles`
  ADD PRIMARY KEY (`admin_id`,`role_id`),
  ADD KEY `admin_roles_role_id_index` (`role_id`);

--
-- Indexes for table `anti_banners`
--
ALTER TABLE `anti_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `anti_products`
--
ALTER TABLE `anti_products`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `anti_products_slug_unique` (`slug`);

--
-- Indexes for table `brand_banners`
--
ALTER TABLE `brand_banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `brand_banners_slug_unique` (`slug`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_session_id` (`session_id`),
  ADD KEY `idx_product_id` (`product_id`),
  ADD KEY `idx_session_product` (`session_id`,`product_id`);

--
-- Indexes for table `category`
--
ALTER TABLE `category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `certifications_memberships`
--
ALTER TABLE `certifications_memberships`
  ADD PRIMARY KEY (`id`),
  ADD KEY `certifications_memberships_type_index` (`type`),
  ADD KEY `certifications_memberships_status_index` (`status`),
  ADD KEY `certifications_memberships_sort_order_index` (`sort_order`);

--
-- Indexes for table `company_detail`
--
ALTER TABLE `company_detail`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `hologram_products`
--
ALTER TABLE `hologram_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hologram_products_solution_page_id_index` (`solution_page_id`);

--
-- Indexes for table `home_banners`
--
ALTER TABLE `home_banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `industries`
--
ALTER TABLE `industries`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `industry_banners`
--
ALTER TABLE `industry_banners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `industry_banners_industry_id_index` (`industry_id`);

--
-- Indexes for table `industry_contents`
--
ALTER TABLE `industry_contents`
  ADD PRIMARY KEY (`id`),
  ADD KEY `industry_contents_industry_id_index` (`industry_id`);

--
-- Indexes for table `industry_offerings`
--
ALTER TABLE `industry_offerings`
  ADD PRIMARY KEY (`id`),
  ADD KEY `industry_offerings_industry_id_index` (`industry_id`),
  ADD KEY `industry_offerings_slug_index` (`slug`);

--
-- Indexes for table `industry_success_stories`
--
ALTER TABLE `industry_success_stories`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_industry_id` (`industry_id`);

--
-- Indexes for table `login_attempts`
--
ALTER TABLE `login_attempts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_order_number` (`order_number`),
  ADD UNIQUE KEY `uq_orders_razorpay_payment_id` (`razorpay_payment_id`),
  ADD KEY `idx_user_id` (`user_id`);

--
-- Indexes for table `order_addresses`
--
ALTER TABLE `order_addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `session_id` (`session_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `idx_order_id` (`order_id`),
  ADD KEY `idx_product_id` (`product_id`);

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
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `product_new`
--
ALTER TABLE `product_new`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `product_specifications_product_id_index` (`product_id`),
  ADD KEY `product_specifications_status_index` (`status`),
  ADD KEY `product_specifications_sort_order_index` (`sort_order`);

--
-- Indexes for table `razorpay_qr_checkouts`
--
ALTER TABLE `razorpay_qr_checkouts`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `qr_id` (`qr_id`),
  ADD UNIQUE KEY `payment_id` (`payment_id`);

--
-- Indexes for table `roles`
--
ALTER TABLE `roles`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `name` (`name`);

--
-- Indexes for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD PRIMARY KEY (`role_id`,`permission_id`),
  ADD KEY `permission_id` (`permission_id`);

--
-- Indexes for table `solution_authentications`
--
ALTER TABLE `solution_authentications`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `solution_authentications_slug_unique` (`slug`);

--
-- Indexes for table `solution_banners`
--
ALTER TABLE `solution_banners`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `solution_banners_solution_page_id_unique` (`solution_page_id`);

--
-- Indexes for table `solution_pages`
--
ALTER TABLE `solution_pages`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `slug` (`slug`);

--
-- Indexes for table `solution_products`
--
ALTER TABLE `solution_products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `solution_products_solution_page_id_index` (`solution_page_id`);

--
-- Indexes for table `sub_category`
--
ALTER TABLE `sub_category`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sub_sub_category`
--
ALTER TABLE `sub_sub_category`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_id` (`category_id`),
  ADD KEY `sub_category_id` (`sub_category_id`);

--
-- Indexes for table `tax_slab_master`
--
ALTER TABLE `tax_slab_master`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- Indexes for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD PRIMARY KEY (`user_id`),
  ADD KEY `role_id` (`role_id`);

--
-- Indexes for table `wishlists`
--
ALTER TABLE `wishlists`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `unique_user_product` (`user_id`,`product_id`),
  ADD KEY `idx_user_id` (`user_id`),
  ADD KEY `idx_product_id` (`product_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admins`
--
ALTER TABLE `admins`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `anti_banners`
--
ALTER TABLE `anti_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `anti_products`
--
ALTER TABLE `anti_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `brand_banners`
--
ALTER TABLE `brand_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=69;

--
-- AUTO_INCREMENT for table `category`
--
ALTER TABLE `category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `certifications_memberships`
--
ALTER TABLE `certifications_memberships`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `company_detail`
--
ALTER TABLE `company_detail`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_enquiries`
--
ALTER TABLE `contact_enquiries`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=10;

--
-- AUTO_INCREMENT for table `hologram_products`
--
ALTER TABLE `hologram_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `home_banners`
--
ALTER TABLE `home_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `industries`
--
ALTER TABLE `industries`
  MODIFY `id` int(11) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `industry_banners`
--
ALTER TABLE `industry_banners`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `industry_contents`
--
ALTER TABLE `industry_contents`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `industry_offerings`
--
ALTER TABLE `industry_offerings`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `industry_success_stories`
--
ALTER TABLE `industry_success_stories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `login_attempts`
--
ALTER TABLE `login_attempts`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_addresses`
--
ALTER TABLE `order_addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=176;

--
-- AUTO_INCREMENT for table `product_new`
--
ALTER TABLE `product_new`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `product_specifications`
--
ALTER TABLE `product_specifications`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1812;

--
-- AUTO_INCREMENT for table `razorpay_qr_checkouts`
--
ALTER TABLE `razorpay_qr_checkouts`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `solution_authentications`
--
ALTER TABLE `solution_authentications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `solution_banners`
--
ALTER TABLE `solution_banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `solution_pages`
--
ALTER TABLE `solution_pages`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `solution_products`
--
ALTER TABLE `solution_products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `sub_category`
--
ALTER TABLE `sub_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=67;

--
-- AUTO_INCREMENT for table `sub_sub_category`
--
ALTER TABLE `sub_sub_category`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=76;

--
-- AUTO_INCREMENT for table `tax_slab_master`
--
ALTER TABLE `tax_slab_master`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `wishlists`
--
ALTER TABLE `wishlists`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_product_fk` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `hologram_products`
--
ALTER TABLE `hologram_products`
  ADD CONSTRAINT `fk_hologram_products_solution_page` FOREIGN KEY (`solution_page_id`) REFERENCES `solution_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `industry_banners`
--
ALTER TABLE `industry_banners`
  ADD CONSTRAINT `industry_banners_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `industry_contents`
--
ALTER TABLE `industry_contents`
  ADD CONSTRAINT `industry_contents_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `industry_offerings`
--
ALTER TABLE `industry_offerings`
  ADD CONSTRAINT `industry_offerings_industry_id_foreign` FOREIGN KEY (`industry_id`) REFERENCES `industries` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `product_specifications`
--
ALTER TABLE `product_specifications`
  ADD CONSTRAINT `product_specifications_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Constraints for table `role_permissions`
--
ALTER TABLE `role_permissions`
  ADD CONSTRAINT `role_permissions_ibfk_1` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `role_permissions_ibfk_2` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solution_banners`
--
ALTER TABLE `solution_banners`
  ADD CONSTRAINT `fk_solution_banners_solution_page` FOREIGN KEY (`solution_page_id`) REFERENCES `solution_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `solution_products`
--
ALTER TABLE `solution_products`
  ADD CONSTRAINT `fk_solution_products_solution_page` FOREIGN KEY (`solution_page_id`) REFERENCES `solution_pages` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `sub_sub_category`
--
ALTER TABLE `sub_sub_category`
  ADD CONSTRAINT `sub_sub_category_category_fk` FOREIGN KEY (`category_id`) REFERENCES `category` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `sub_sub_category_sub_category_fk` FOREIGN KEY (`sub_category_id`) REFERENCES `sub_category` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `user_roles`
--
ALTER TABLE `user_roles`
  ADD CONSTRAINT `user_roles_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `user_roles_ibfk_2` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
