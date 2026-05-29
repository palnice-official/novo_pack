-- phpMyAdmin SQL Dump
-- version 5.2.2
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: May 26, 2026 at 12:35 PM
-- Server version: 10.6.25-MariaDB-cll-lve
-- PHP Version: 8.4.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rndtd_novopack`
--

-- --------------------------------------------------------

--
-- Table structure for table `abouts`
--

CREATE TABLE `abouts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `owner_name` varchar(255) NOT NULL,
  `owner_designation` varchar(255) NOT NULL,
  `signature` varchar(255) NOT NULL,
  `signature_alt_tag` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `image1` varchar(255) DEFAULT NULL,
  `alt_tag1` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `abouts`
--

INSERT INTO `abouts` (`id`, `title`, `subtitle`, `description`, `owner_name`, `owner_designation`, `signature`, `signature_alt_tag`, `image`, `alt_tag`, `image1`, `alt_tag1`, `created_at`, `updated_at`) VALUES
(1, 'About Company', 'A New Startup in Injection-Moulded Food Packaging', '<p>Novopacks was founded with the goal of manufacturing, distributing, and exporting premium food packaging containers that adhere to the highest standards of quality and durability. With over a decade of industry experience, we are dedicated to delivering top-tier products to our customers.</p><p>We embrace innovation, using the latest technologies and superior raw materials to meet modern market demands. Our state-of-the-art facilities, advanced moulds, and automated systems ensure consistent quality in every product.</p><p>At Novo Pack, we don’t just provide packaging; we deliver reliable solutions that meet the evolving needs of the food industry.</p>', 'Mr. Hitesh Swami', 'Builder-in-Chief', 'About-1725362959.png', 'Mr. Hitesh Swami2132', 'About-1759731282.png', 'about image', 'About-1759731313.png', 'about image2', '2024-05-14 11:22:00', '2025-10-10 06:05:33');

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `applications`
--

INSERT INTO `applications` (`id`, `image`, `alt_tag`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'application-1725366255.png', 'Restaurants', 'Restaurants', '<p>To carry takeaway food.</p>', '2024-05-15 00:56:12', '2024-09-03 06:54:15'),
(5, '202409031225Untitled design (48).png', 'Dairy', 'Dairy', '<p>To store butter, cheese, etc.</p>', '2024-09-03 06:55:30', '2024-09-03 06:55:30'),
(6, '202409031226Untitled design (49).png', 'Bakery', 'Bakery', '<p>For takeaways for pastries and other bread items.</p>', '2024-09-03 06:56:30', '2024-09-03 06:56:30'),
(7, '202409031243Untitled design (50).png', 'FMCG', 'FMCG', '<p>To store any kind of goods from food and other essential items.</p>', '2024-09-03 07:13:50', '2024-09-03 07:13:50');

-- --------------------------------------------------------

--
-- Table structure for table `application_categories`
--

CREATE TABLE `application_categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name_of_application` varchar(255) NOT NULL,
  `point1` varchar(255) DEFAULT NULL,
  `point2` varchar(255) DEFAULT NULL,
  `point3` varchar(255) DEFAULT NULL,
  `point4` varchar(255) DEFAULT NULL,
  `point5` varchar(255) DEFAULT NULL,
  `point6` varchar(255) DEFAULT NULL,
  `point7` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `application_categories`
--

INSERT INTO `application_categories` (`id`, `name_of_application`, `point1`, `point2`, `point3`, `point4`, `point5`, `point6`, `point7`, `created_at`, `updated_at`) VALUES
(1, 'Bakery', 'For takeaways for pastries and other bread items.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-04 05:37:26', '2025-10-06 00:36:05'),
(2, 'Dairy', 'To store butter, cheese, etc.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-06 00:34:30', '2025-10-06 00:34:30'),
(3, 'FMCG', 'To store any kind of goods from food and other essential items.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-06 00:35:02', '2025-10-06 00:35:02'),
(4, 'Restaurants', 'To carry takeaway food.', NULL, NULL, NULL, NULL, NULL, NULL, '2025-10-06 00:35:28', '2025-10-06 00:35:28');

-- --------------------------------------------------------

--
-- Table structure for table `banners`
--

CREATE TABLE `banners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `subtitle` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `banners`
--

INSERT INTO `banners` (`id`, `title`, `subtitle`, `description`, `banner_image`, `alt_tag`, `created_at`, `updated_at`) VALUES
(1, 'Enhance Your Packaging with Novopacks Containers', 'Elevate Your Brand with Novapack\'s Superior Packaging', '<p>Industry leader in high-quality, innovative food packaging, certified to global standards.</p>', 'banner-1759819891.png', 'novo banner image', '2024-05-14 04:51:16', '2025-10-07 01:21:31'),
(3, 'Your Perfect Companion For Every Drink \"Yukkon\"', 'Experts in Injection Moulded Food Packaging', '<p>Leading &nbsp;manufacturer &nbsp;and &nbsp;distributor &nbsp;of &nbsp;advanced &nbsp;injection &nbsp;moulded &nbsp;food &nbsp;containers.</p>', 'banner-1759812558.png', 'Experts in Injection Moulded Food Packaging', '2024-09-04 01:32:39', '2025-10-06 23:19:18'),
(4, 'Enhance Your Packaging with Novopacks Containers', 'Leading  manufacturer  and  distributor  of  advanced  injection  moulded  food  containers.', '<p>Leading &nbsp;manufacturer &nbsp;and &nbsp;distributor &nbsp;of &nbsp;advanced &nbsp;injection &nbsp;moulded &nbsp;food &nbsp;containers.</p>', 'banner-1759812568.png', 'new banner', '2025-10-03 05:03:12', '2025-10-06 23:19:28'),
(5, 'Your Perfect Companion For Every Drink \"Yukkon\"', 'Leading  manufacturer  and  distributor  of  advanced  injection  moulded  food  containers.', '<p>Enhance Your Packaging with Novo packs</p>', 'banner-1759812578.png', 'Enhance Your Packaging with Novo packs', '2025-10-03 07:36:26', '2026-02-20 01:21:07');

-- --------------------------------------------------------

--
-- Table structure for table `blogs`
--

CREATE TABLE `blogs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `short_description` text DEFAULT NULL,
  `long_description` text DEFAULT NULL,
  `posted_by` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `banner_alt_tag` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `blogs`
--

INSERT INTO `blogs` (`id`, `title`, `slug`, `short_description`, `long_description`, `posted_by`, `image`, `alt_tag`, `banner_image`, `banner_alt_tag`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(2, 'Sustainable Packaging Solutions', 'sustainable_packaging_solutions', '<p><strong>Sustainable Packaging Solutions</strong></p>', '<h3><strong>Sustainable Packaging Solutions: A Guide to Eco-Friendly Choices for Modern Businesses</strong></h3><p><strong>Introduction:</strong> In today’s eco-conscious world, businesses are increasingly turning to sustainable packaging solutions. This blog explores the importance of eco-friendly packaging and provides actionable insights into how companies can make the shift.</p><p><strong>Content:</strong></p><ol><li><strong>Why Sustainable Packaging Matters:</strong> Discuss the environmental impact of traditional packaging and the benefits of switching to sustainable alternatives.<br>&nbsp;</li><li><strong>Types of Sustainable Materials:</strong> Highlight various eco-friendly materials such as biodegradable plastics, recycled paper, and compostable containers.<br>&nbsp;</li><li><strong>Case Studies:</strong> Showcase successful businesses that have implemented sustainable packaging, detailing the positive outcomes for both the environment and brand reputation.<br>&nbsp;</li><li><strong>How to Implement:</strong> Offer a step-by-step guide for businesses to transition to sustainable packaging, including tips on supplier selection and cost management.<br>&nbsp;</li></ol><p><strong>Conclusion:</strong> Reiterate the importance of adopting sustainable packaging and how it aligns with the values of modern consumers.</p>', 'Admin', 'Blog-1759819512.png', 'Sustainable Packaging Solutions', 'Blog-1725411634.png', 'Sustainable Packaging Solutions', 'Sustainable Packaging Solutions | Novo Packs', 'Sustainable Packaging Solutions | Novo Packs', 'Sustainable Packaging Solutions | Novo Packs', 'Sustainable Packaging Solutions | Novo Packs', '2024-09-02 05:37:45', '2025-10-07 01:15:12'),
(3, 'The Role of Packaging in Product Preservation', 'the_role_of_packaging_in_product_preservation', '<p>Packaging in Product Preservation</p>', '<h3><strong>The Role of Packaging in Product Preservation: How to Extend Shelf Life and Reduce Waste</strong></h3><p><strong>Introduction:</strong> Packaging plays a crucial role in preserving the quality and safety of food products. This blog delves into the various packaging techniques that help extend shelf life and minimize waste.</p><p><strong>Content:</strong></p><ol><li><strong>Understanding the Basics of Food Preservation:</strong> Explain how packaging protects products from environmental factors such as moisture, air, and contaminants.<br>&nbsp;</li><li><strong>Innovative Packaging Technologies:</strong> Discuss the latest advancements in packaging, such as vacuum sealing, modified atmosphere packaging (MAP), and active packaging that helps extend shelf life.<br>&nbsp;</li><li><strong>Reducing Food Waste:</strong> Explore how effective packaging can reduce food waste, benefiting both consumers and businesses.<br>&nbsp;</li><li><strong>Choosing the Right Packaging for Your Product:</strong> Offer advice on selecting the best packaging solutions based on the type of food product, storage conditions, and distribution channels.<br>&nbsp;</li></ol><p><strong>Conclusion:</strong> Summarize the critical role of packaging in food preservation and encourage businesses to invest in the right packaging solutions to maintain product quality.</p>', 'Admin', 'Blog-1759814313.png', 'The Role of Packaging in Product Preservation', 'Blog-1725411642.png', 'The Role of Packaging in Product Preservation', 'The Role of Packaging in Product Preservation | Novo Pack', 'The Role of Packaging in Product Preservation | Novo Pack', 'The Role of Packaging in Product Preservation | Novo Pack', 'The Role of Packaging in Product Preservation | Novo Pack', '2024-10-17 05:44:55', '2025-10-06 23:48:33'),
(4, 'Trends in Packaging Design', 'trends_in_packaging_design', '<p>Trends in Packaging Design</p>', '<h3><strong>Trends in Packaging Design: How Aesthetics and Functionality are Shaping Consumer Preferences</strong></h3><p><strong>Introduction:</strong> Packaging is more than just a protective layer for products; it’s a key element in marketing and brand recognition. This blog examines the latest trends in packaging design that combine aesthetics with functionality.</p><p><strong>Content:</strong></p><ol><li><strong>The Evolution of Packaging Design:</strong> Trace the history of packaging design, highlighting how consumer preferences have shifted towards more visually appealing and functional designs.<br>&nbsp;</li><li><strong>Current Trends in Packaging Design:</strong> Explore popular design trends, such as minimalism, bold colors, and eco-friendly aesthetics, that resonate with today’s consumers.<br>&nbsp;</li><li><strong>Balancing Form and Function:</strong> Discuss the importance of creating packaging that not only looks good but also serves its primary function of protecting the product.<br>&nbsp;</li><li><strong>Examples of Standout Packaging Designs:</strong> Showcase real-world examples of innovative packaging that successfully blend design and functionality, and explain why they work.<br>&nbsp;</li></ol><p><strong>Conclusion:</strong> Encourage businesses to stay ahead of packaging design trends to attract and retain customers, emphasizing the balance between aesthetics and practicality.</p>', 'Admin', 'Blog-1759818541.png', 'Trends in Packaging Design', 'Blog-1725411618.png', 'Trends in Packaging Design', 'Trends in Packaging Design | Novo Packs', 'Trends in Packaging Design | Novo Packs', 'Trends in Packaging Design | Novo Packs', 'Trends in Packaging Design | Novo Packs', '2024-12-08 05:46:18', '2025-10-07 00:59:01');

-- --------------------------------------------------------

--
-- Table structure for table `Capabilities`
--

CREATE TABLE `Capabilities` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `cap_title` varchar(255) DEFAULT NULL,
  `cap_img` varchar(255) DEFAULT NULL,
  `cap_img_alt` varchar(255) DEFAULT NULL,
  `cap_desc` varchar(2551) DEFAULT NULL,
  `cap_point_title` varchar(255) DEFAULT NULL,
  `cap_point1` varchar(255) DEFAULT NULL,
  `cap_point2` varchar(255) DEFAULT NULL,
  `cap_point3` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `Capabilities`
--

INSERT INTO `Capabilities` (`id`, `cap_title`, `cap_img`, `cap_img_alt`, `cap_desc`, `cap_point_title`, `cap_point1`, `cap_point2`, `cap_point3`, `created_at`, `updated_at`) VALUES
(4, 'Manufacturing Capabilities', 'cap-1725451255.png', 'Manufacturing Capabilities', '<p>Over the past decade, Nova Pack has evolved into a cutting-edge manufacturing facility, sprawling across 70,000 Sq. Ft. Our prime location in Daman, within the union territory of India, strategically places us at Dabhel and Athiyawad. This advantageous position near well-developed infrastructure enables swift and efficient movement of goods both nationwide and globally. We boast an impressive annual production capacity of over 500 MT.</p><p>Our facility is equipped with the latest technological advancements, molds, and automated packaging systems. Nova Pack\'s modern production facilities ensure strict adherence to the highest food safety standards. With sophisticated assembly lines and extensive warehousing capabilities, we are agile and responsive to the diverse needs of our customers.</p><p>We adhere to standardized processes to deliver the finest quality products within the agreed timeframe. Nova Pack is committed to continuous investment in cutting-edge technology and state-of-the-art facilities to maintain our competitive edge.</p>', 'Our in-house operations include:', 'A dedicated Quality Control (QC) Team', 'An Experienced R&D / Design Team', 'A Well-Experienced Operations Team', '2024-09-04 03:19:47', '2025-10-09 07:22:11'),
(5, 'Quality Assurance', 'cap-1725451387.png', 'Quality Assurance', '<p>At Nova Pack, we deliver comprehensive packaging solutions by adhering to rigorous, yet adaptable quality standards. We are committed to providing innovative, defect-free products at competitive prices. Our adherence to Total Quality Management (TQM) principles throughout the manufacturing process allows us to maintain stringent quality checks, ensuring that our products consistently meet the ever-growing demands of our customers.</p><p>Nova Pack employs a team of highly trained professionals with extensive experience in manufacturing and quality control. We have made significant investments in research and development to ensure that we offer only the highest quality and most advanced products. Regular internal and external audits are conducted at Nova Pack to guarantee zero defects, minimize waste, and uphold industry standards.</p><p>We prioritize the safety of our employees and the integrity of our facility. Regular safety drills and training sessions are conducted to promote a safe and healthy working environment for everyone.</p>', NULL, NULL, NULL, NULL, '2024-09-04 03:21:33', '2024-09-04 06:33:07');

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `icon_alt_tag` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `category_name`, `slug`, `image`, `description`, `alt_tag`, `icon`, `icon_alt_tag`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, 'NovoPacks Food Containers', 'novopacks_food_containers', 'Blog-1759453311.png', '<p>Keep your food fresh, secure, and ready to go with NovoPack Food Containers — the perfect solution for everyday storage and meal prep. Designed with durability and convenience in mind, NovoPack containers are made from premium, food-grade materials that are BPA-free, leak-resistant, and reusable. Whether you\'re packing lunches, storing leftovers, or organizing your kitchen, NovoPack delivers superior freshness protection and stackable designs that save space. Available in a variety of sizes and shapes, these containers are microwave, freezer, and dishwasher safe, making them ideal for both home and commercial use.</p>', 'Power & Energy Sectors', 'Blog-1759817474.png', 'icon', 'NovoPack Food Containers | Novo Pack', 'NovoPack Food Containers | Novo Pack', 'NovoPack Food Containers | Novo Pack', 'NovoPack Food Containers | Novo Pack', '2024-05-16 00:18:10', '2025-10-10 06:05:55'),
(2, 'Yucon Sipper Glass', 'yucon_sipper_glass', 'Blog-1759453335.png', 'Sip in style with the Yucon Sipper Glass — where modern design meets everyday convenience. Crafted from premium-quality, BPA-free materials, this sipper glass is built for durability, comfort, and elegance.\r\n\r\nPerfect for both hot and cold beverages, the Yucon Sipper Glass features an ergonomic design with a secure lid and spill-resistant spout, making it ideal for home, office, gym, or travel use. Its sleek, reusable design helps reduce single-use plastic waste — giving you a smarter, more sustainable way to stay hydrated.\r\n\r\nChoose Yucon Sipper Glass for a refreshing blend of style, function, and eco-conscious living.', 'Power & Energy Sectors', 'Blog-1759817483.png', 'icon2', 'Yucon Sipper Glass | NovoPack', 'Yucon Sipper Glass | NovoPack', 'Yucon Sipper Glass | NovoPack', 'Yucon Sipper Glass | NovoPack', '2024-05-16 00:20:04', '2025-10-07 00:41:23'),
(3, 'PVC  Cling Film Food Wrap', 'pvc_cling_film_food_wrap', 'Blog-1759453488.png', 'Keep your food fresh and protected with PVC Cling Film Food Wrap — the ultimate solution for hygienic and long-lasting food storage. Made from high-quality, food-grade PVC material, this film offers excellent stretchability and superior cling strength, ensuring a tight and secure seal on any container or surface.\r\n\r\nIdeal for homes, restaurants, and catering services, it helps preserve flavor, texture, and freshness while preventing contamination and odor transfer. The crystal-clear transparency makes it easy to identify stored items, while its easy-cut design ensures hassle-free use.', 'PVC  City clinge Film Food Wrap', 'Blog-1759817839.svg', 'PVC  Cling Film Food Wrap', 'PVC  Cling Film Food Wrap | NovoPacks', 'PVC  Cling Film Food Wrap | NovoPacks', 'PVC  Cling Film Food Wrap | NovoPacks', 'PVC  Cling Film Food Wrap | NovoPacks', '2024-09-05 05:16:37', '2025-10-07 00:47:19');

-- --------------------------------------------------------

--
-- Table structure for table `category_specifications`
--

CREATE TABLE `category_specifications` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` bigint(20) UNSIGNED NOT NULL,
  `description` text DEFAULT NULL,
  `dimension` varchar(255) DEFAULT NULL,
  `specification` text DEFAULT NULL,
  `packaging` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `category_specifications`
--

INSERT INTO `category_specifications` (`id`, `category_id`, `description`, `dimension`, `specification`, `packaging`, `sort_order`, `created_at`, `updated_at`) VALUES
(3, 1, 'Food Containers | 100 ML', 'TOP: 80mm', '_', '2,500 pieces/box', 2, '2025-10-06 04:18:58', '2025-10-06 04:18:58'),
(4, 1, 'Food Containers | 250 ML', 'TOP: 110mm', '-', '1,500 pieces/box', 3, '2025-10-06 04:20:02', '2025-10-06 04:20:02'),
(5, 1, 'Food Containers | 300 ML', 'TOP: 118mm', '-', '1,500 pieces/box', 4, '2025-10-06 04:20:58', '2025-10-06 04:20:58'),
(6, 1, 'Food Containers | 500 ML', 'TOP: 118mm', '-', '1,200 pieces/box', 5, '2025-10-06 04:21:48', '2025-10-06 04:21:48'),
(7, 1, 'Flat Food Containers | 750 ML', 'TOP: 148mm', '-', '800 pieces/box', 6, '2025-10-06 04:22:35', '2025-10-06 04:22:35'),
(8, 1, 'Flat Food Containers | 1000 ML', 'TOP: 148mm', NULL, '800 pieces/box', 7, '2025-10-06 04:25:12', '2025-10-06 04:25:12'),
(9, 1, 'Tall Food Containers | 1000 ML', 'TOP: 120mm', '-', '1000 pieces/box', 8, '2025-10-06 04:39:06', '2025-10-06 04:39:06'),
(10, 2, 'Sipper Glass | 250 ML', '-', '-', '1,500 pieces/box', 1, '2025-10-06 04:40:13', '2025-10-06 04:40:13'),
(11, 2, 'Sipper Glass | 300 ML', '-', '-', '1,200 pieces/box', 2, '2025-10-06 04:40:55', '2025-10-06 04:40:55'),
(12, 2, 'Sipper Glass | 350 ML', '-', '-', '1,000 pieces/box', 3, '2025-10-06 04:41:32', '2025-10-06 04:41:32'),
(13, 3, 'Food Wraping Cling Film', 'WIDTH: 300 mm - 450 mm', 'Colors, Green,  Yellow', '15 meter to  600 meter pack', 1, '2025-10-06 04:42:46', '2025-10-06 04:49:04');

-- --------------------------------------------------------

--
-- Table structure for table `clients`
--

CREATE TABLE `clients` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `clients`
--

INSERT INTO `clients` (`id`, `image`, `alt_tag`, `created_at`, `updated_at`) VALUES
(1, 'certificate-1747892199.jfif', 'image', '2024-05-15 02:00:23', '2025-05-22 00:06:39'),
(2, 'certificate-1747892210.jfif', 'image', '2024-05-15 02:00:50', '2025-05-22 00:06:50'),
(3, 'certificate-1747892218.png', 'image', '2024-05-16 01:15:57', '2025-05-22 00:06:58'),
(4, 'certificate-1747892226.jpg', 'image', '2024-05-16 01:16:08', '2025-05-22 00:07:06'),
(5, 'certificate-1747892238.jfif', 'image', '2024-05-16 01:16:16', '2025-05-22 00:07:18');

-- --------------------------------------------------------

--
-- Table structure for table `contacts`
--

CREATE TABLE `contacts` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `message` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `counters`
--

CREATE TABLE `counters` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `number` text NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt_tag` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `counters`
--

INSERT INTO `counters` (`id`, `title`, `number`, `image`, `alt_tag`, `created_at`, `updated_at`) VALUES
(2, 'Highly specialised employees', '30', 'banner-1759814528.png', 'image', '2024-05-15 22:52:19', '2025-10-08 06:52:35'),
(3, 'States in India', '15', 'banner-1759814538.png', 'image', '2024-05-15 22:52:38', '2025-10-06 23:52:18'),
(4, 'Exclusive Distributors', '15', 'banner-1759814545.png', 'image', '2024-05-15 22:52:57', '2025-10-06 23:52:25'),
(5, 'Shipments', 'N', 'banner-1759814552.png', 'Award Winning', '2024-09-03 04:35:09', '2025-10-06 23:52:32');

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
-- Table structure for table `features`
--

CREATE TABLE `features` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `desc` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `features`
--

INSERT INTO `features` (`id`, `title`, `desc`, `image`, `created_at`, `updated_at`) VALUES
(6, 'Easy Stack Hygienic', '<p>Easily stackable and hygienic containers, saving space and maintaining cleanliness.</p>', 'Backend/images/features/1760332557.png', '2025-10-03 06:25:22', '2025-10-12 23:45:57'),
(7, 'Leak Proof', '<p>Designed to be leak-proof, for keeping your food secure and mess-free.</p>', 'Backend/images/features/1760332548.png', '2025-10-03 06:32:57', '2025-10-12 23:45:48'),
(8, 'Microwave & Freezer-safe', '<p>Safe for use in microwave and freezer, preserving convenience and food quality.</p>', 'Backend/images/features/1760332538.png', '2025-10-03 06:47:33', '2025-10-12 23:45:38'),
(9, '100 % Food Safe', '<p>100% food safe, non-toxic materials ensuring safe storage, preparation, and serving of food.</p>', 'Backend/images/features/1760332529.png', '2025-10-03 06:48:22', '2025-10-12 23:45:29'),
(10, 'Recycle Reuse', '<p>Eco-friendly design for recycling and reuse, reducing waste and protecting the planet.</p>', 'Backend/images/features/1760332521.png', '2025-10-03 06:50:06', '2025-10-12 23:45:21');

-- --------------------------------------------------------

--
-- Table structure for table `footers`
--

CREATE TABLE `footers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `instagram_link` varchar(255) DEFAULT NULL,
  `facebook_link` varchar(255) DEFAULT NULL,
  `google_link` varchar(255) DEFAULT NULL,
  `phone1` varchar(255) DEFAULT NULL,
  `phone2` varchar(255) DEFAULT NULL,
  `email1` varchar(255) DEFAULT NULL,
  `email2` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `news_description` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `location` longtext DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `footers`
--

INSERT INTO `footers` (`id`, `instagram_link`, `facebook_link`, `google_link`, `phone1`, `phone2`, `email1`, `email2`, `address`, `news_description`, `image`, `alt_tag`, `location`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, 'https://www.instagram.com/', 'https://www.facebook.com/', '#', '7300005026', NULL, 'novopacks5@gmail.com', NULL, '<p>Ground Floor, Sr. No. 478/H . No.181/D - 21 Gala No-21/ Building No - 2, Sapphire Industrial park, Dabhel, Daman, Dadra and nagar Haveli and Daman and Diu - 396210.</p>', '<p>Novo Pack was founded with the goal of manufacturing, distributing, and exporting premium food packaging containers that adhere to the highest standards of quality and durability.</p>', 'footer-1715852725.svg', 'image', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3739.533357528935!2d72.8892516100308!3d20.40212140892892!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3be0d1ccdd11508d%3A0x861c66191ec0892a!2sSapphire%20Industrial%20Park!5e0!3m2!1sen!2sin!4v1760095526491!5m2!1sen!2sin', NULL, NULL, NULL, NULL, '2024-05-15 10:18:50', '2025-10-09 02:17:42');

-- --------------------------------------------------------

--
-- Table structure for table `Globals`
--

CREATE TABLE `Globals` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `lon` varchar(255) NOT NULL,
  `lat` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `headers`
--

CREATE TABLE `headers` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `phone` varchar(255) DEFAULT NULL,
  `address` varchar(255) DEFAULT NULL,
  `icon` varchar(255) DEFAULT NULL,
  `icon_alt_tag` varchar(255) DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `image_alt_tag` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `headers`
--

INSERT INTO `headers` (`id`, `email`, `phone`, `address`, `icon`, `icon_alt_tag`, `image`, `image_alt_tag`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, 'novopacks5@gmail.com', '7300005026', NULL, 'header-1716189719.svg', 'icon', 'header-1716189719.svg', 'logo', NULL, NULL, NULL, NULL, '2024-05-15 10:11:46', '2025-10-10 00:29:54');

-- --------------------------------------------------------

--
-- Table structure for table `menus`
--

CREATE TABLE `menus` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `page_name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `banner_image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `menus`
--

INSERT INTO `menus` (`id`, `page_name`, `slug`, `banner_image`, `alt_tag`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, 'Novo_pack', 'novo_pack', 'certificate-1759836547.png', 'image', 'Novo Pack | index', 'Novo Pack | index', 'Novo Pack | index', 'Novo Pack | index', '2024-05-15 05:06:57', '2025-10-07 05:59:07'),
(2, 'About Us', 'abouts', 'certificate-1759826297.png', 'image', 'Novo Pack | About us', 'Novo Pack | About us', 'Novo Pack | About us', 'Novo Pack | About us', '2024-05-16 22:50:04', '2025-10-07 03:08:17'),
(3, 'Capabilities', 'capabilities', 'certificate-1759826481.png', 'image', 'Novo Pack | Capabilities', 'Novo Pack | Capabilities', 'Novo Pack | Capabilities', 'Novo Pack | Capabilities', '2024-05-16 22:51:14', '2025-10-07 03:11:21'),
(4, 'Contact', 'contact', 'certificate-1759839201.png', 'image', 'Novo Pack | Contact Us', 'Novo Pack | Contact Us', 'Novo Pack | Contact Us', 'Novo Pack | Contact Us', '2024-05-16 22:52:39', '2025-10-07 06:43:21'),
(5, 'Blogs', 'blog', 'certificate-1759826494.png', 'image', 'Novo Pack | Blogs', 'Novo Pack | Blogs', 'Novo Pack | Blogs', 'Novo Pack | Blogs', '2024-05-16 23:01:37', '2025-10-07 03:11:34'),
(6, 'Products', 'products', '202602200547_6997f567d4ad7.png', 'image', 'Novo Pack | Products', 'Novo Pack | Products', 'Novo Pack | Products', 'https://rndtd.com/demos/novo_pack/products', '2024-05-16 23:04:03', '2026-02-20 00:17:19');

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
(2, '2014_10_12_100000_create_password_reset_tokens_table', 1),
(3, '2014_10_12_100000_create_password_resets_table', 1),
(4, '2019_08_19_000000_create_failed_jobs_table', 1),
(5, '2019_12_14_000001_create_personal_access_tokens_table', 1),
(6, '2014_10_12_000000_create_users_table', 2),
(7, '2024_04_26_035114_create_banners_table', 3),
(9, '2024_04_26_043016_create_abouts_table', 4),
(12, '2024_04_26_055243_create_why_choose_uses_table', 6),
(13, '2024_05_15_060101_create_applications_table', 7),
(14, '2024_05_15_064936_create_blogs_table', 8),
(15, '2024_04_26_122756_create_clients_table', 9),
(16, '2024_05_15_090905_create_testimonials_table', 10),
(17, '2024_04_27_045218_create_mission_visions_table', 11),
(18, '2024_04_27_092542_create_headers_table', 12),
(19, '2024_04_27_094759_create_footers_table', 13),
(20, '2024_04_27_070325_create_menus_table', 14),
(21, '2024_05_10_070004_create_staticseos_table', 15),
(22, '2024_04_26_094754_create_products_table', 16),
(24, '2023_09_10_032944_create_counters_table', 17),
(26, '2024_05_16_045234_add_fields_to_abouts', 18),
(27, '2024_04_26_052214_create_categories_table', 19),
(28, '2024_04_27_062908_create_contacts_table', 20),
(29, '2024_04_27_072516_create_titles_table', 21),
(30, '2024_09_04_055308_capabilities', 22),
(31, '2024_09_04_101345_add_field_shortdesc', 23),
(32, '2024_09_04_122919_globals', 24),
(33, '2025_06_17_045651_modify_image_column_in_products_table', 25),
(34, '2025_10_03_102525_create_features_table', 26),
(35, '2025_10_04_105306_create_application_categories_table', 27),
(36, '2025_10_06_071518_create_category_specifications_table', 28);

-- --------------------------------------------------------

--
-- Table structure for table `mission_visions`
--

CREATE TABLE `mission_visions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `mission_title` varchar(255) DEFAULT NULL,
  `mission_description` text DEFAULT NULL,
  `mission_image` varchar(255) DEFAULT NULL,
  `mission_image_alt_tag` varchar(255) DEFAULT NULL,
  `vission_title` varchar(255) DEFAULT NULL,
  `vission_description` text DEFAULT NULL,
  `vission_image` varchar(255) DEFAULT NULL,
  `vission_image_alt_tag` varchar(255) DEFAULT NULL,
  `core_title` varchar(255) DEFAULT NULL,
  `core_description` text DEFAULT NULL,
  `core_image` varchar(255) DEFAULT NULL,
  `core_image_alt_tag` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `mission_visions`
--

INSERT INTO `mission_visions` (`id`, `mission_title`, `mission_description`, `mission_image`, `mission_image_alt_tag`, `vission_title`, `vission_description`, `vission_image`, `vission_image_alt_tag`, `core_title`, `core_description`, `core_image`, `core_image_alt_tag`, `created_at`, `updated_at`) VALUES
(1, 'Mission', '<p>To drive continuous innovation in manufacturing, technology, product design, and quality, expanding our market reach to both national and international clients.</p>', 'missionvission-1759820448.svg', 'Our Mision', 'Vision', '<p>To set the highest standards in manufacturing, offering a unique range of food packaging solutions to our valued distributors, channel partners, and institutional customers.</p>', 'vission_image-1759820448.svg', 'Our Vision', 'Core Values', '<p>To build and sustain strong relationships with our channel partners, focusing on ongoing evolution and long-term sustainability by leveraging our strengths to fulfill our commitments.</p>', 'core_image-1759820448.svg', 'Our Core Value', '2024-05-15 09:55:55', '2025-10-08 03:54:47');

-- --------------------------------------------------------

--
-- Table structure for table `password_resets`
--

CREATE TABLE `password_resets` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL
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
-- Table structure for table `personal_access_tokens`
--

CREATE TABLE `personal_access_tokens` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `tokenable_type` varchar(255) NOT NULL,
  `tokenable_id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `token` varchar(64) NOT NULL,
  `abilities` text DEFAULT NULL,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `category_id` varchar(255) DEFAULT NULL,
  `name` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `long_desc` varchar(2555) DEFAULT NULL,
  `image` text NOT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `category_id`, `name`, `slug`, `description`, `long_desc`, `image`, `alt_tag`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, '1', 'Food Containers | 100 ML', 'food-containers-100-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 80mm</li></ul><h3><br>Box Packaging</h3><ul><li>2,500 pieces/box</li></ul>', '<p>The 100 ML Food Containers are compact, versatile storage solutions designed for a variety of small food items. Whether you\'re packing snacks, sauces, dressings, or meal-prep portions, these containers offer the perfect size for individual servings. Crafted from high-quality, food-grade materials, they are both durable and safe for storing all types of food. The containers are airtight and leak-proof, ensuring that your contents remain fresh and spill-free, making them ideal for use at home, work, or on the go.</p><p>In addition to their practicality, these containers are easy to clean and maintain, being dishwasher-safe and reusable. Their stackable design allows for efficient storage in your kitchen cabinets, saving valuable space. Lightweight and portable, the 100 ML containers are perfect for travel, school lunches, or even portion control when dieting. Whether you\'re preparing meals in advance or simply storing leftovers, these food containers offer reliable and convenient food storage solutions.</p>', 'frpapp-66d826121896e.png', 'Food Containers 100 ML', 'Food Containers 100 ML', 'Food Containers 100 ML', 'Food Containers 100 ML', 'Food Containers 100 ML', '2024-05-15 07:06:07', '2024-09-04 05:51:23'),
(3, '1', 'Food Containers | 250 ML', 'food-containers-250-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 110mm</li></ul><h3><br>Box Packaging</h3><ul><li>1,500 pieces/box</li></ul>', '<p>The 250 ML Food Containers are an excellent choice for storing medium-sized portions of food, making them perfect for meal prep, leftovers, or packed lunches. These containers are made from high-quality, food-grade materials, ensuring they are safe for storing a variety of foods. Their airtight and leak-proof design keeps your meals fresh and prevents spills, whether you\'re at home, at work, or on the go. With a capacity of 250 ML, these containers are ideal for holding salads, fruits, snacks, or side dishes.</p><p>Beyond their functionality, the 250 ML Food Containers are designed with convenience in mind. They are stackable, which makes them easy to store and organize in your kitchen, saving valuable space. They are also microwave, freezer, and dishwasher safe, offering versatility in reheating, storing, and cleaning. Whether you\'re looking to manage portions, prepare meals ahead of time, or simply keep your food fresh, these containers provide a reliable and practical solution for everyday use.</p>', 'frpapp-684d4c7cc964c.jpg', 'Food Containers 250 ML', 'Food Containers 250 ML', 'Food Containers 250 ML', 'Food Containers 250 ML', 'Food Containers 250 ML', '2024-09-04 05:17:28', '2025-06-14 04:48:36'),
(4, '1', 'Food Containers | 300 ML', 'food-containers-300-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 118mm</li></ul><h3><br>Box Packaging</h3><ul><li>1,500 pieces/box</li></ul>', '<p>The 300 ML Food Containers are an ideal solution for storing medium-sized portions of food, making them perfect for meal prep, lunches, and leftovers. These containers are crafted from high-quality, food-grade materials that ensure durability and safety for storing a variety of foods. Their airtight and leak-proof design keeps your meals fresh and prevents spills, whether you\'re storing soups, salads, or snacks. The 300 ML capacity strikes a balance between portability and adequate storage, making it a versatile choice for everyday use.</p><p>These containers are designed for convenience, with features that include being dishwasher-safe, microwave-safe, and freezer-friendly. Their stackable design helps maximize space in your kitchen cabinets or lunch bags, while the transparent material allows for easy identification of contents. Whether you\'re planning meals in advance or taking food on the go, these 300 ML Food Containers offer a practical and reliable solution for keeping your food fresh and organized.</p>', 'frpapp-684d4c167cd77.jpg|frpapp-685238fc9143f.jpg', 'Food Containers | 300 ML', 'Food Containers | 300 ML', 'Food Containers | 300 ML', 'Food Containers | 300 ML', 'Food Containers | 300 ML', '2024-09-04 05:19:49', '2025-06-17 22:26:44'),
(5, '1', 'Food Containers | 500 ML', 'food-containers-500-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 118mm</li></ul><h3><br>Box Packaging</h3><ul><li>1,200 pieces/box</li></ul>', '<p>The 500 ML Food Containers are an ideal solution for storing medium-sized portions of food, making them perfect for meal prep, leftovers, or packed lunches. These containers are crafted from high-quality, food-grade materials that are both durable and safe for storing a wide range of foods. Designed with airtight and leak-proof seals, they ensure that your meals stay fresh and secure, whether you\'re storing soups, salads, or main dishes. The transparent design allows you to easily see the contents, making organization in your fridge or pantry a breeze.</p><p>Beyond their functionality, these 500 ML containers are also convenient to use and maintain. They are microwave-safe, allowing you to heat your food directly in the container, and dishwasher-safe for easy cleaning. Their stackable design helps to maximize space in your kitchen cabinets, and their portability makes them perfect for taking meals to work, school, or on the go. Whether you\'re looking to streamline your meal prep routine or keep your kitchen organized, these food containers provide a practical and reliable storage solution.</p>', 'frpapp-684d4b27d6c92.jpg|frpapp-685239437d885.jpg', 'Food Containers | 500 ML', 'Food Containers | 500 ML', 'Food Containers | 500 ML', 'Food Containers | 500 ML', 'Food Containers | 500 ML', '2024-09-04 05:20:57', '2025-06-17 22:27:55'),
(6, '1', 'Flat Food Containers | 750 ML', 'flat-food-containers-750-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 148mm</li></ul><h3>Box Packaging</h3><ul><li>800 pieces/box</li></ul>', '<p>The 750 ML Food Containers are spacious and versatile, designed to hold larger portions of meals, salads, or leftovers. Made from high-quality, food-grade materials, these containers ensure your food stays fresh and safe for consumption. The airtight and leak-proof lids prevent spills and preserve the taste and texture of your food, making them ideal for meal prepping, storing bulk foods, or packing lunches for work or school. Their size is perfect for those who need to store hearty meals or larger quantities of food in a single container.</p><p>These containers are also highly practical and easy to use. They are microwave-safe, allowing you to reheat your meals directly in the container, and dishwasher-safe for easy cleaning. The stackable design helps save space in your kitchen, making them a convenient option for organized storage. Whether you’re preparing meals in advance, storing leftovers, or packing a full meal for on-the-go, the 750 ML Food Containers provide a reliable and durable solution for your food storage needs.</p>', 'ProductMulti-1725447128.Untitled design (51).png', 'Flat Food Containers | 750 ML', 'Flat Food Containers | 750 ML', 'Flat Food Containers | 750 ML', 'Flat Food Containers | 750 ML', 'Flat Food Containers | 750 ML', '2024-09-04 05:22:08', '2024-09-04 05:54:42'),
(7, '1', 'Flat Food Containers | 1000 ML', 'flat-food-containers-1000-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 148mm</li></ul><h3><br>Box Packaging</h3><ul><li>800 pieces/box</li></ul>', '<p>The 1000 ML Flat Food Containers are designed for efficient and versatile food storage, perfect for packing larger meals, salads, or meal-prepped dishes. With a spacious, flat design, these containers provide ample room for a variety of foods, allowing you to store and transport complete meals without squishing or mixing different ingredients. Made from high-quality, food-safe materials, these containers are both durable and resistant to leaks, ensuring your food stays fresh and secure whether at home, in the office, or on the go.</p><p>In addition to their practicality, the 1000 ML Flat Food Containers are easy to clean and reusable, making them a sustainable choice for everyday use. Their flat, stackable design allows for efficient storage in your kitchen, maximizing space while keeping your food neatly organized. These containers are also microwave-safe, allowing you to reheat your meals quickly and conveniently. Whether you\'re packing lunch for work, storing leftovers, or prepping meals in advance, these flat food containers provide a reliable and convenient solution for all your food storage needs.</p>', 'frpapp-684d4a6c8d634.jpg', 'Flat Food Containers | 1000 ML', 'Flat Food Containers | 1000 ML', 'Flat Food Containers | 1000 ML', 'Flat Food Containers | 1000 ML', 'Flat Food Containers | 1000 ML', '2024-09-04 05:35:39', '2025-06-14 04:39:48'),
(8, '1', 'Tall Food Containers | 1000 ML', 'tall-food-containers-1000-ml', '<h3><br>Dimension(mm)</h3><ul><li>TOP: 120mm</li></ul><h3><br>Box Packaging</h3><ul><li>1000 pieces/box</li></ul>', '<p>The 1000 ML Tall Food Containers are designed for storing larger portions of food, making them ideal for meal prep, bulk storage, or packing full meals. With a tall, spacious design, these containers can accommodate a variety of foods, from salads and pasta to soups and stews. Made from durable, food-grade materials, they are both sturdy and safe for storing all types of foods. The airtight and leak-proof lids ensure that your meals stay fresh and secure, preventing spills and maintaining flavor.</p><p>These tall containers are not only functional but also convenient to use. They are dishwasher, microwave, and freezer-safe, making them versatile for a range of kitchen needs. The stackable design helps you save space in your pantry or fridge, keeping your kitchen organized. Whether you\'re preparing meals for the week, storing leftovers, or packing lunches, the 1000 ML Tall Food Containers provide a reliable and practical solution for all your food storage needs.</p>', 'ProductMulti-1725448436.Untitled design (51).png', 'Tall Food Containers | 1000 ML', 'Tall Food Containers | 1000 ML', 'Tall Food Containers | 1000 ML', 'Tall Food Containers | 1000 ML', 'Tall Food Containers | 1000 ML', '2024-09-04 05:43:56', '2024-09-04 05:56:17'),
(9, '2', 'Sipper Glass | 250 ML', 'sipper-glass-250-ml', '<h3><br>Box Packaging</h3><ul><li>1,500 pieces/box</li></ul>', '<p>The 250 ML Sipper Glass is a stylish and practical choice for enjoying your favorite beverages on the go. Designed with a sleek, ergonomic shape, it fits comfortably in your hand, making it easy to sip while traveling, working, or exercising. The glass is made from high-quality, BPA-free materials, ensuring a safe and durable drinking experience. Its spill-proof lid with a secure sipper function helps prevent leaks and messes, making it perfect for both hot and cold drinks.</p><p>Beyond its functional design, the 250 ML Sipper Glass is also easy to clean and maintain, with a wide opening that allows for thorough washing. It’s lightweight and portable, fitting easily into bags, cup holders, and backpacks, making it ideal for daily use. Whether you\'re enjoying a refreshing juice, a smoothie, or your morning coffee, this sipper glass offers convenience and style in one compact package.</p>', 'frpapp-684d4f84a2b2c.jpg', 'Sipper Glass | 250 ML', 'Sipper Glass | 250 ML', 'Sipper Glass | 250 ML', 'Sipper Glass | 250 ML', 'Sipper Glass | 250 ML', '2024-09-04 06:06:53', '2025-06-14 05:01:32'),
(10, '2', 'Sipper Glass | 300 ML', 'sipper-glass-300-ml', '<h3><br>Box Packaging</h3><ul><li>1,200 pieces/box</li></ul>', '<p>The Sipper Glass | 300 ML is a stylish and practical choice for enjoying your favorite beverages. With a sleek, modern design, this glass is perfect for serving everything from water and juice to cocktails and soft drinks. Its 300 ML capacity makes it an ideal size for both casual and formal settings, offering just the right amount of drink without being cumbersome. Crafted from high-quality, durable glass, it provides a clear view of your beverages and enhances the drinking experience with its elegant appearance.</p><p>Designed with convenience in mind, the Sipper Glass features a comfortable, ergonomic handle for easy sipping and a sturdy base that helps prevent spills. It is dishwasher-safe, making cleanup a breeze, and its versatile design fits well with various table settings and décor styles. Whether you’re hosting a gathering or simply enjoying a quiet drink at home, this sipper glass combines functionality with sophistication, making it a valuable addition to any glassware collection.</p>', 'frpapp-684d501e4c39b.jpg', 'Sipper Glass | 300 ML', 'Sipper Glass | 300 ML', 'Sipper Glass | 300 ML', 'Sipper Glass | 300 ML', 'Sipper Glass | 300 ML', '2024-09-04 06:08:24', '2025-06-14 05:04:06'),
(11, '2', 'Sipper Glass | 350 ML', 'sipper-glass-350-ml', '<h3><br>Box Packaging</h3><ul><li>1,000 pieces/box</li></ul>', '<p>The 350 ML Sipper Glass is a stylish and practical choice for enjoying your favorite beverages. With its sleek design and comfortable sipper lid, this glass is perfect for both everyday use and special occasions. Made from high-quality, durable glass, it features a spill-resistant lid and a convenient straw, making it ideal for on-the-go sipping and minimizing spills. Whether you\'re enjoying a refreshing drink at home, at the office, or while traveling, this sipper glass ensures you can enjoy your beverages with ease and style.</p><p>In addition to its functional design, the 350 ML Sipper Glass is also easy to clean and maintain. The lid and straw are removable, allowing for thorough cleaning and ensuring that your glass remains hygienic and ready for use. Its 350 ML capacity is perfect for a variety of drinks, from iced tea and lemonade to smoothies and water. With its elegant appearance and practical features, this sipper glass makes a great addition to any kitchen or travel kit, offering both convenience and sophistication for all your beverage needs.</p>', 'frpapp-685237839a0f0.jpg|frpapp-685237b26dede.jpg|frpapp-685237e52c614.jpg|frpapp-685237fcedbc4.jpg', 'Sipper Glass | 350 ML', 'Sipper Glass | 350 ML', 'Sipper Glass | 350 ML', 'Sipper Glass | 350 ML', 'Sipper Glass | 350 ML', '2024-09-04 06:09:21', '2025-06-17 22:22:28'),
(12, '3', 'Food Wraping Cling Film', 'food-wraping-cling-film', '<h3><br>Dimension(mm)</h3><ul><li>WIDTH: 300 mm - 450 mm</li></ul><h3><br>Colors</h3><ul><li>green</li><li>yellow<br>&nbsp;</li></ul><h3>Sizes Available</h3><ul><li>15 meter to &nbsp;600 meter pack</li></ul><p>&nbsp;</p>', '<p>Food Wrapping Cling Film is a versatile product designed for both domestic and institutional use. Available in dimensions ranging from 300 mm to 450 mm in width, this cling film provides an excellent solution for keeping food fresh and protected. Its flexible design makes it easy to wrap various food items, ensuring a tight seal to prevent contamination and moisture loss. Whether you\'re using it at home or in a commercial kitchen, this cling film offers convenience and reliability for everyday food storage needs.</p><p>This cling film is available in two attractive colors, green and yellow, and comes in a variety of sizes, from 15 meters to 600 meters per pack. With such a range, it\'s suitable for everything from small household tasks to large-scale institutional applications. Its high-quality material ensures durability and ease of use, making it a practical choice for maintaining food freshness in any setting.</p>', 'frpapp-684d50e5b12a0.jpg|frpapp-685239eb3668b.JPG', 'Food Wraping Cling Film', 'Food Wraping Cling Film | NovoPack', 'Food Wraping Cling Film | NovoPack', 'Food Wraping Cling Film | NovoPack', 'Food Wraping Cling Film | NovoPack', '2024-09-05 05:21:09', '2025-06-17 22:30:44');

-- --------------------------------------------------------

--
-- Table structure for table `staticseos`
--

CREATE TABLE `staticseos` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `meta_title` varchar(255) DEFAULT NULL,
  `meta_description` varchar(255) DEFAULT NULL,
  `meta_keyword` varchar(255) DEFAULT NULL,
  `meta_canonical` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `staticseos`
--

INSERT INTO `staticseos` (`id`, `meta_title`, `meta_description`, `meta_keyword`, `meta_canonical`, `created_at`, `updated_at`) VALUES
(1, 'Novo Pack', 'Novo Pack', 'Novo Pack', 'https://rndtd.com/demos/novo_pack/', '2024-05-15 11:57:06', '2025-10-10 04:30:45');

-- --------------------------------------------------------

--
-- Table structure for table `testimonials`
--

CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `desc` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `alt_tag` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `testimonials`
--

INSERT INTO `testimonials` (`id`, `title`, `desc`, `image`, `alt_tag`, `created_at`, `updated_at`) VALUES
(1, 'Shivani Kumar', 'Novo Pack’s innovative packaging solutions have consistently exceeded our expectations. Their quality and service are outstanding.', '202405150919img-3.jpg', 'imagei', '2024-05-15 03:49:36', '2024-09-03 07:17:51'),
(2, 'Sam Yadav', 'The durability and design of Novo Pack’s containers are top-notch. Their commitment to excellence truly stands out.', '202405160623img-2.jpg', 'image', '2024-05-16 00:53:59', '2024-09-03 07:18:03'),
(3, 'Raj Pandey', 'Novo Pack’s reliable and cutting-edge packaging has been vital to our success. Their team’s professionalism is unmatched', 'testimonial-1715840698.jpg', 'image', '2024-05-16 00:54:42', '2024-09-03 07:18:18');

-- --------------------------------------------------------

--
-- Table structure for table `titles`
--

CREATE TABLE `titles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `title` varchar(255) NOT NULL,
  `sub_title` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `titles`
--

INSERT INTO `titles` (`id`, `title`, `sub_title`, `created_at`, `updated_at`) VALUES
(1, 'What We Offer', 'Our Packaging Solutions', '2024-05-20 05:08:04', '2025-10-09 05:10:00'),
(2, 'Applications', 'Our Applications', '2024-05-20 05:13:48', '2024-05-20 05:13:48'),
(3, 'Why Choose Us', 'Why Choose Us', '2024-05-20 05:20:26', '2025-10-09 04:22:37'),
(4, 'Certificate', 'What Our Clients Say\'s', '2024-05-20 06:34:54', '2025-10-09 00:17:48'),
(5, 'Blogs', 'News & Articles', '2024-05-20 06:43:09', '2025-10-09 07:14:13'),
(6, 'Certificates', 'Certificates', '2025-05-21 12:12:22', '2025-10-09 05:19:52');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `image` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `image`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin', 'admin@gmail.com', 'user-1747825805.webp', '2024-05-14 09:46:50', '$2y$12$q7fYakMSNGiLDEPdTYmSm.Bxh2edvucWoelAiTbFN0VvwUZgESENq', NULL, '2024-05-14 09:46:50', '2025-05-21 05:40:05');

-- --------------------------------------------------------

--
-- Table structure for table `why_choose_uses`
--

CREATE TABLE `why_choose_uses` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `alt_tag` varchar(255) DEFAULT NULL,
  `title` varchar(255) DEFAULT NULL,
  `description` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `why_choose_uses`
--

INSERT INTO `why_choose_uses` (`id`, `image`, `alt_tag`, `title`, `description`, `created_at`, `updated_at`) VALUES
(1, 'whychooseus-1759816122.png', 'image', 'Well Experienced', '<p>Over 8 years of experience in segment. We deliver reliable, high-quality solutions.</p>', '2024-05-16 00:37:58', '2025-10-07 00:18:42'),
(2, 'whychooseus-1759815490.png', 'image', 'Certified', '<p>Our products comply with top domestic and international standards. Certified by reputable authorities.</p>', '2024-05-16 00:38:25', '2025-10-07 00:08:10'),
(3, 'whychooseus-1759815501.png', 'image', 'Eco-Friendly', '<p>Our solutions are sturdy and eco-friendly. Designed to be both durable and environmentally responsible.</p>', '2024-05-16 00:42:49', '2025-10-07 00:08:21');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `abouts`
--
ALTER TABLE `abouts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `application_categories`
--
ALTER TABLE `application_categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `banners`
--
ALTER TABLE `banners`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `blogs`
--
ALTER TABLE `blogs`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Capabilities`
--
ALTER TABLE `Capabilities`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `category_specifications`
--
ALTER TABLE `category_specifications`
  ADD PRIMARY KEY (`id`),
  ADD KEY `category_specifications_category_id_foreign` (`category_id`);

--
-- Indexes for table `clients`
--
ALTER TABLE `clients`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contacts`
--
ALTER TABLE `contacts`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `counters`
--
ALTER TABLE `counters`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`);

--
-- Indexes for table `features`
--
ALTER TABLE `features`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `footers`
--
ALTER TABLE `footers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `Globals`
--
ALTER TABLE `Globals`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `headers`
--
ALTER TABLE `headers`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `menus`
--
ALTER TABLE `menus`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `mission_visions`
--
ALTER TABLE `mission_visions`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `password_resets`
--
ALTER TABLE `password_resets`
  ADD KEY `password_resets_email_index` (`email`);

--
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `staticseos`
--
ALTER TABLE `staticseos`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `testimonials`
--
ALTER TABLE `testimonials`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `titles`
--
ALTER TABLE `titles`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_image_unique` (`image`);

--
-- Indexes for table `why_choose_uses`
--
ALTER TABLE `why_choose_uses`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `abouts`
--
ALTER TABLE `abouts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `application_categories`
--
ALTER TABLE `application_categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `banners`
--
ALTER TABLE `banners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `blogs`
--
ALTER TABLE `blogs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `Capabilities`
--
ALTER TABLE `Capabilities`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=11;

--
-- AUTO_INCREMENT for table `category_specifications`
--
ALTER TABLE `category_specifications`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=19;

--
-- AUTO_INCREMENT for table `clients`
--
ALTER TABLE `clients`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `contacts`
--
ALTER TABLE `contacts`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `counters`
--
ALTER TABLE `counters`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=12;

--
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `features`
--
ALTER TABLE `features`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=17;

--
-- AUTO_INCREMENT for table `footers`
--
ALTER TABLE `footers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `Globals`
--
ALTER TABLE `Globals`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `headers`
--
ALTER TABLE `headers`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `menus`
--
ALTER TABLE `menus`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `mission_visions`
--
ALTER TABLE `mission_visions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `staticseos`
--
ALTER TABLE `staticseos`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `testimonials`
--
ALTER TABLE `testimonials`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `titles`
--
ALTER TABLE `titles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `why_choose_uses`
--
ALTER TABLE `why_choose_uses`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `category_specifications`
--
ALTER TABLE `category_specifications`
  ADD CONSTRAINT `category_specifications_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
