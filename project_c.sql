-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Nov 03, 2025 at 02:59 PM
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
-- Database: `project_c`
--

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `productname` varchar(100) NOT NULL,
  `productprice` int(100) NOT NULL,
  `quantity` int(100) NOT NULL,
  `image` varchar(255) NOT NULL,
  `productdescription` varchar(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `productname`, `productprice`, `quantity`, `image`, `productdescription`) VALUES
(2, 6, 'partywears', 1200, 1, '1751118716_b.jpg', ''),
(3, 6, '', 1500, 1, '1751347450_8.jpg', ''),
(4, 8, '', 1500, 1, '1751347450_8.jpg', ''),
(29, 21, 'SUITS', 5000, 6, '1751030939_OIP (5).jpeg', ''),
(30, 21, 'Satin Silk Sharara Suit', 50000, 1, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(31, 21, 'partywears', 1200, 1, '1751118716_b.jpg', ''),
(32, 22, 'Satin Silk Sharara Suit', 50000, 1, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(33, 23, 'Satin Silk Sharara Suit', 50000, 2, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(36, 24, 'Satin Silk Sharara Suit', 50000, 2, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(37, 24, 'SUITS', 10000, 1, '1751117920_OIP (5).jpeg', ''),
(38, 24, '5-10 years child👌😍', 1000, 1, '1750435606_OIP.webp', ''),
(39, 25, '5-10 years child👌😍', 1000, 1, '1750435606_OIP.webp', ''),
(40, 26, '5-10 years child👌😍', 1000, 1, '1750435606_OIP.webp', ''),
(41, 26, 'GOWN PARTY WEAR', 100000, 1, '1750957162_OIP (1).webp', ''),
(42, 26, 'Satin Silk Sharara Suit', 50000, 1, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(43, 26, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', ''),
(44, 27, 'partywears', 1200, 2, '1751118716_b.jpg', ''),
(45, 27, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', ''),
(46, 27, 'Satin Silk Sharara Suit', 50000, 1, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(47, 28, 'GOWN PARTY WEAR', 100000, 2, '1750957162_OIP (1).webp', ''),
(48, 29, 'GOWN PARTY WEAR', 100000, 1, '1750957162_OIP (1).webp', ''),
(49, 29, 'Satin Silk Sharara Suit', 50000, 1, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(50, 30, 'GOWN PARTY WEAR', 100000, 1, '1750957162_OIP (1).webp', ''),
(51, 29, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', ''),
(52, 31, 'partywears', 120000, 1, '1751785359', '12'),
(53, 31, 'WEDDING GOWN', 12000, 1, '1751785381', '123'),
(54, 31, 'GOWN PARTY WEAR', 12000, 1, '1751787751', '123'),
(55, 31, 'Satin Silk Sharara Suit', 50000, 2, '1750956151', 'Satin Silk Sharara Suit'),
(56, 34, 'partywears', 120000, 1, '1751785359_7.jpg', ''),
(57, 34, 'Satin Silk Sharara Suit', 50000, 2, '1750956151_f8700272260fc487957093776369a836.jpg', ''),
(58, 34, 'WEDDING GOWN', 12000, 2, '1751785381_7.jpg', ''),
(59, 34, 'GOWN PARTY WEAR', 12000, 1, '1751787751_7.jpg', ''),
(60, 35, 'partywears', 120000, 1, '1751785359_7.jpg', '12'),
(61, 35, 'GOWN PARTY WEAR', 12000, 2, '1751787751_7.jpg', '123'),
(62, 35, 'Satin Silk Sharara Suit', 50000, 4, '1750956151_f8700272260fc487957093776369a836.jpg', 'Satin Silk Sharara Suit'),
(63, 34, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', 'SUITS'),
(64, 36, 'WEDDING GOWN', 12000, 2, '1751785381_7.jpg', '123'),
(65, 37, 'partywears1', 120000, 2, '1751785359_7.jpg', 'partywears1'),
(66, 37, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', 'SUITS'),
(67, 38, '5-10 years child👌😍', 1000, 1, '1750435606_OIP.webp', 'clothes'),
(68, 38, 'SUITS', 5000, 1, '1751030939_OIP (5).jpeg', 'SUITS'),
(73, 40, 'SUITS', 5000, 3, '1751030939_OIP (5).jpeg', 'SUITS'),
(74, 41, 'partywears1', 120000, 2, '1751785359_7.jpg', 'partywears1'),
(75, 41, 'Satin Silk Sharara Suit', 5000000, 2, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(76, 44, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(77, 44, 'WEDDING GOWN', 6000000, 1, '1751812158_7.jpg', 'Blush-worthy Wedding gown with delicate lace and intricate details 😍'),
(78, 46, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(79, 47, 'Satin Silk Sharara Suit', 5000000, 4, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(80, 48, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(81, 49, 'Satin Silk Sharara Suit', 5000000, 2, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(82, 49, 'GOWN S', 200000, 2, '1751981320_OIP (2).webp', 'Elegant and shophisticated  look'),
(83, 50, 'Tank top', 3000, 1, '1751996552_download (5).webp', 'simple and comfortable👌'),
(90, 51, 'polo shirts', 100000, 2, '1752071963_th (4).jpeg', '❤️✨'),
(91, 51, 'WEDDING GOWN', 100000000, 2, '1752072109_1751787751_7.jpg', 'Blush-worthy Wedding gown with delicate lace and intricate details 😍'),
(92, 52, 'Sundresses', 60000, 1, '1751982025_0c767742c2cce079663790e121412467.jpg', '❤️✨'),
(97, 54, 'summer shirts', 7000, 1, '1752037049_th (3).jpeg', 'best Shirts'),
(98, 55, 'GOWN S', 200000, 1, '1751981320_OIP (2).webp', 'Elegant and shophisticated  look'),
(99, 55, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(100, 56, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(101, 57, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(102, 57, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(103, 58, 'trend T-shirts', 4000, 1, '1752036167_OPAC.jpeg', '😍✨'),
(104, 58, 'stylish T-shirts', 5000, 1, '1752036276_1749095863_download.jpg', 'Stylish T-shirts'),
(105, 58, 'Plan T-shirts', 3000, 1, '1752036080_download.webp', 'Simpla and classis'),
(106, 59, 'Sundresses', 60000, 1, '1751982025_0c767742c2cce079663790e121412467.jpg', '❤️✨'),
(107, 59, 'WEDDING GOWN', 100000000, 1, '1752072109_1751787751_7.jpg', 'Blush-worthy Wedding gown with delicate lace and intricate details 😍'),
(108, 60, 'Mini Skirts', 5000, 1, '1751994723_download (4).webp', 'short and stylish❤️✨'),
(109, 60, 'Midi Skirts', 4000, 1, '1751994944_download (2).webp', 'Medium length👌❤️ '),
(110, 60, 'Pencil Skirts', 100000, 1, '1752072200_1751994796_OIP (9).webp', 'Fitted and stylish😍'),
(111, 59, 'Tank top', 3000, 1, '1751996552_download (5).webp', 'simple and comfortable👌'),
(112, 59, 'Midi Skirts', 4000, 1, '1751994944_download (2).webp', 'Medium length👌❤️ '),
(113, 59, 'GOWN S', 200000, 1, '1751981320_OIP (2).webp', 'Elegant and shophisticated  look'),
(114, 61, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(115, 61, 'GraphicTee', 2000, 1, '1751996623_OIP (10).webp', 'causal and fun😍'),
(116, 62, 'GOWN S', 200000, 1, '1751981320_OIP (2).webp', 'Elegant and shophisticated  look'),
(117, 62, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(118, 63, 'Plan T-shirts', 3000, 1, '1752036080_download.webp', 'Simpla and classis'),
(119, 64, 'GOWN S', 200000, 1, '1751981320_OIP (2).webp', 'Elegant and shophisticated  look'),
(120, 64, 'Satin Silk Sharara Suit', 5000000, 1, '1751811534_f8700272260fc487957093776369a836.jpg', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(121, 64, 'Graphic T-shirs', 2000, 1, '1752035932_OPAC (1).jpeg', 'Fun and Expressive👌'),
(122, 65, 'Graphic T-shirs', 2000, 1, '1752035932_OPAC (1).jpeg', 'Fun and Expressive👌'),
(123, 67, 'WEDDING GOWN', 100000000, 1, '1752072109_1751787751_7.jpg', 'Blush-worthy Wedding gown with delicate lace and intricate details 😍'),
(124, 66, 'trend T-shirts', 4000, 2, '1752036167_OPAC.jpeg', '😍✨'),
(125, 66, 'Satin Silk Sharara Suit', 2000000, 1, '1752471814_OIP (5).webp', 'Elegant Satin silk Sarara Suit with intricate embroidery'),
(127, 69, 'GraphicTee', 2000, 2, '1751996623_OIP (10).webp', 'causal and fun😍'),
(128, 70, 'plain Hoodies', 30000, 3, '1752071825_download (2).webp', 'simple ,classic Hoodies'),
(129, 71, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(130, 72, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(131, 72, 'Pencil Skirts', 100000, 1, '1752072200_1751994796_OIP (9).webp', 'Fitted and stylish😍'),
(132, 74, 'capris', 3000, 1, '1752469058_OIP (2).jpeg', '✨'),
(137, 78, 'WEDDING GOWN', 10000000, 1, '1752471562_OIP (3).webp', '❤️'),
(138, 79, 'WEDDING GOWN', 10000000, 2, '1752471562_OIP (3).webp', '❤️'),
(139, 79, 'Sundresses', 60000, 1, '1751982025_0c767742c2cce079663790e121412467.jpg', '❤️✨'),
(140, 79, 'plain Hoodies', 30000, 1, '1752071825_download (2).webp', 'simple ,classic Hoodies'),
(141, 80, 'stylish T-shirts', 5000, 3, '1752036276_1749095863_download.jpg', 'Stylish T-shirts'),
(142, 80, 'trend T-shirts', 4000, 1, '1752036167_OPAC.jpeg', '😍✨'),
(143, 81, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(144, 82, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(146, 83, 'Wrap skirt', 8000, 1, '1751994863_download (3).webp', 'Versatile and comfortable'),
(147, 84, 'Midi Skirts', 4000, 1, '1751994944_download (2).webp', 'Medium length👌❤️ '),
(178, 53, 'summer shirts', 7000, 1, '1752037049_th (3).jpeg', 'best Shirts'),
(179, 53, 'polo shirts', 100000, 1, '1752071963_th (4).jpeg', '❤️✨'),
(180, 53, 'Midi Skirts', 4000, 1, '1751994944_download (2).webp', 'Medium length👌❤️ '),
(181, 88, 'summer shirts', 7000, 1, '1752037049_th (3).jpeg', 'best Shirts');

-- --------------------------------------------------------

--
-- Table structure for table `cart1`
--

CREATE TABLE `cart1` (
  `id` int(15) NOT NULL,
  `user_id` int(5) NOT NULL,
  `product_id` int(23) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart1`
--

INSERT INTO `cart1` (`id`, `user_id`, `product_id`) VALUES
(3, 1, 5),
(4, 1, 5);

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `id` int(100) NOT NULL,
  `catname` varchar(100) NOT NULL,
  `catdescription` text NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `categories`
--

INSERT INTO `categories` (`id`, `catname`, `catdescription`, `status`, `image`) VALUES
(15, 'FootWear', 'FootWear1', 'active', '1758355219_download.webp'),
(16, 'Accessories', 'Accessories', 'active', '1751809973_OIP (8).jpeg'),
(17, 'kids Wears', 'kids Wears', 'active', '1751810804_2.jpg'),
(18, 'Men\'s Wears', 'Men\'s Wear', 'active', '1751810726_8.jpg'),
(19, 'Womens Wear', 'Womens Wear', 'active', '1751810645_d.jpg'),
(21, 'trendy collection', '❤️✨', 'active', '1761893719_1751810520_OIP (4).webp');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `con_id` int(4) NOT NULL,
  `con_nm` varchar(255) DEFAULT NULL,
  `con_email` varchar(100) NOT NULL,
  `con_msg` longtext DEFAULT NULL,
  `con_time` int(255) DEFAULT NULL,
  `con_status` int(1) NOT NULL DEFAULT 0
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`con_id`, `con_nm`, `con_email`, `con_msg`, `con_time`, `con_status`) VALUES
(1, 'bhavisha', 'abcd@gmai.com', 'thank you', 1752083277, 0);

-- --------------------------------------------------------

--
-- Table structure for table `contact_messages`
--

CREATE TABLE `contact_messages` (
  `id` int(10) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `msg` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact_messages`
--

INSERT INTO `contact_messages` (`id`, `name`, `email`, `msg`, `created_at`) VALUES
(1, 'tanvi varu', 'abcd@gmai.com', 'beautiful clothes', '2025-07-10 04:40:55'),
(2, 'vishva', 'bhavi@gmail.com', 'thank you', '2025-07-10 04:53:31'),
(3, 'drashti', 'dd@gmail.com', 'hey bhavisha your clothes is a best design👌❤️', '2025-07-12 08:41:03'),
(4, 'm', 'model@contact.com', 'heyy', '2025-07-12 17:27:32'),
(5, 'bb', 'pp@gmail.com', 'heyy', '2025-07-13 09:12:13'),
(6, 'hh', 'abc@gmail.com', 'hello', '2025-07-13 09:13:04'),
(7, 'drashti', '1@gmail.com', 'heyyy', '2025-09-11 09:35:30'),
(8, 'heer', 'heer@gmail.com', 'best product', '2025-11-02 13:21:01');

-- --------------------------------------------------------

--
-- Table structure for table `front_users`
--

CREATE TABLE `front_users` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `addres` varchar(250) NOT NULL,
  `mobile` varchar(15) NOT NULL,
  `email` varchar(200) NOT NULL,
  `city` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `front_users`
--

INSERT INTO `front_users` (`id`, `username`, `password`, `addres`, `mobile`, `email`, `city`) VALUES
(1, 'user', 'ee11cbb19052e40b07aac0ca060c23ee', 'something\r\nnew area\r\nb/h somepark', '12312312312', 'something@gmail.com', 'rajkot');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(100) NOT NULL,
  `user_id` int(155) NOT NULL,
  `items` text NOT NULL,
  `total_amount` decimal(10,2) NOT NULL,
  `order_date` datetime NOT NULL,
  `delivery_place` varchar(100) NOT NULL,
  `user_name` varchar(100) NOT NULL,
  `user_email` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `items`, `total_amount`, `order_date`, `delivery_place`, `user_name`, `user_email`) VALUES
(17, 86, 'Pencil Skirts (x1)', 100000.00, '2025-09-15 09:45:25', 'rajkot', 'bb', 'bb@gmail.com'),
(19, 53, 'Wrap skirt (x1), Midi Skirts (x1), 2 (x1), 8 (x1)', 17000.00, '2025-09-16 19:43:06', 'rajkot', 'df', 'df@gmail.com'),
(20, 89, 'WEDDING GOWN (x1), Plan T-shirts (x1)', 10003000.00, '2025-09-16 20:01:43', 'rajkot', 'varu', 'varu@gmail.com'),
(21, 89, 'business shirts (x1), WEDDING GOWN (x1)', 10040000.00, '2025-09-16 21:53:55', 'rajkot', 'varu', 'varu@gmail.com'),
(22, 90, 'business shirts (x1), WEDDING GOWN (x1)', 10040000.00, '2025-09-16 21:55:25', 'rajkot', 'bhavisha', 'bvaru@gmai.com'),
(23, 68, 'Plan T-shirts (x2), Midi Skirts (x1)', 10000.00, '2025-09-17 11:16:58', 'rajkot', 'ww', 'ww@gmail.com'),
(24, 68, 'trend T-shirts (x1)', 4000.00, '2025-09-17 12:32:24', 'rajkot', 'ww', 'ww@gmail.com'),
(25, 92, 'WEDDING GOWN (x1)', 10000000.00, '2025-09-18 12:57:10', 'rajkot', 'varu1', 'varu1@gmail.com'),
(26, 92, 'GOWN PARTY WEAR (x1), Sundresses (x1)', 10060000.00, '2025-09-18 12:58:05', 'rajkot', 'varu1', 'varu1@gmail.com'),
(34, 39, 'wallets (x1)', 400.00, '2025-10-31 08:04:20', 'halavad', 'm', 'm@gmail.com'),
(35, 93, 'Satin Silk Sharara Suit (x1)', 2000000.00, '2025-11-02 14:20:21', 'halavad', 'pri', 'pri@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` int(100) NOT NULL,
  `catid` int(100) NOT NULL,
  `subcatid` int(5) NOT NULL,
  `productname` varchar(100) NOT NULL,
  `productdescription` text NOT NULL,
  `productprice` int(15) NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `catid`, `subcatid`, `productname`, `productdescription`, `productprice`, `status`, `image`) VALUES
(29, 19, 22, 'Sundresses', '❤️✨', 60000, 'active', '1751982025_0c767742c2cce079663790e121412467.jpg'),
(30, 19, 26, 'Mini Skirts', 'short and stylish❤️✨', 5000, 'active', '1751994723_download (4).webp'),
(32, 19, 26, 'Wrap skirt', 'Versatile and comfortable', 8000, 'active', '1751994863_download (3).webp'),
(33, 19, 26, 'Midi Skirts', 'Medium length👌❤️ ', 4000, 'active', '1751994944_download (2).webp'),
(34, 19, 27, 'Crop Top', 'Short and stylish❤️✨', 6000, 'active', '1751996494_maxresdefault.jpg'),
(35, 19, 27, 'Tank top', 'simple and comfortable👌', 3000, 'active', '1751996552_download (5).webp'),
(36, 19, 27, 'GraphicTee', 'causal and fun😍', 2000, 'active', '1751996623_OIP (10).webp'),
(37, 19, 27, 'Skinny jeans', 'Fitted and flattering😍', 3000, 'active', '1751996679_OPAC.jpeg'),
(38, 18, 25, 'Graphic T-shirs', 'Fun and Expressive👌', 2000, 'active', '1752035932_OPAC (1).jpeg'),
(39, 18, 25, 'Plan T-shirts', 'Simpla and classis', 3000, 'active', '1752036080_download.webp'),
(40, 18, 25, 'trend T-shirts', '😍✨', 4000, 'active', '1752036167_OPAC.jpeg'),
(41, 18, 25, 'stylish T-shirts', 'Stylish T-shirts', 5000, 'active', '1752036276_1749095863_download.jpg'),
(42, 18, 28, 'business shirts', 'business shirts❤️✨', 40000, 'active', '1752036790_th (1).jpeg'),
(45, 18, 28, 'stylish T-shirts', 'stylish T-shirts✨', 3000, 'active', '1752037003_th (2).jpeg'),
(46, 18, 28, 'summer shirts', 'best Shirts', 7000, 'active', '1752037049_th (3).jpeg'),
(47, 18, 29, 'Fashion Hoodies', 'trendy,stylish hoodies', 10000, 'active', '1752071518_OIP.jpeg'),
(48, 18, 29, 'Oversized Hoodies', 'casual look,Loose fitting hoddies', 90000, 'active', '1752071632_download (3).webp'),
(49, 18, 29, 'Graphic Hoodies', 'Featured fun disgns', 40000, 'active', '1752071703_th (6).jpeg'),
(50, 18, 29, 'plain Hoodies', 'simple ,classic Hoodies', 30000, 'active', '1752071825_download (2).webp'),
(51, 18, 28, 'polo shirts', '❤️✨', 100000, 'active', '1752071963_th (4).jpeg'),
(53, 19, 26, 'Pencil Skirts', 'Fitted and stylish😍', 100000, 'active', '1752072200_1751994796_OIP (9).webp'),
(54, 17, 30, 'Casual clothes', '❤️✨', 3000, 'active', '1752468875_OIP.webp'),
(55, 17, 30, 'winter clothes', '❤️✨', 3000, 'active', '1752468914_th (8).jpeg'),
(56, 17, 30, 'preppy clothes', '❤️', 800, 'active', '1752468971_OIP (1).jpeg'),
(57, 17, 30, 'capris', '✨', 3000, 'active', '1752469058_OIP (2).jpeg'),
(58, 19, 22, 'WEDDING GOWN', '❤️', 10000000, 'active', '1752471562_OIP (3).webp'),
(59, 19, 22, 'GOWN PARTY WEAR', '✨', 10000000, 'active', '1752471731_OIP (4).webp'),
(60, 19, 22, 'Satin Silk Sharara Suit', 'Elegant Satin silk Sarara Suit with intricate embroidery', 2000000, 'active', '1752471814_OIP (5).webp'),
(61, 15, 31, '2', '', 2000, 'active', '1757936610_OIP (3).jpg'),
(62, 15, 31, '3', '👌❤️', 2000, 'active', '1757936592_OIP (1).jpg'),
(63, 15, 31, '8', '😍😍', 3000, 'active', '1757936549_OIP (2).jpg'),
(64, 15, 32, '3', '😍', 4000, 'active', '1757936743_download (2).webp'),
(65, 15, 32, '4', '', 3000, 'active', '1758041458_OIP (2).webp'),
(66, 15, 32, '6', '✨❤️', 500, 'active', '1757936843_OIP (3).webp'),
(68, 15, 31, '8', '❤️⭐', 1200, 'active', '1758278042_a49db8d96b1c160c.jpg'),
(69, 15, 32, '5', '👌', 2000, 'active', '1758278099_3fd6067c618253f1.jpg'),
(70, 15, 34, '👶', '✨❤️', 400, 'active', '1758278132_ad942814630a0466.jpg'),
(71, 15, 34, '1', '✨👌', 17000, 'active', '1758278253_9cd2770308a510a5.jpg'),
(72, 15, 34, '2', '❤️✨', 1700, 'active', '1758278463_5f0830e8c09da0f4.jpg'),
(73, 15, 34, '3', '😍', 1700, 'active', '1758278520_f758ce512f6de2d4.jpg'),
(74, 16, 35, 'hair', '👌', 200, 'active', '1758368137_f10d6c77e7c57329.jpg'),
(75, 16, 35, 'earrings', '👌', 2000, 'active', '1758368361_295e581d0cbef9fc.jpg'),
(76, 16, 35, 'jwellry', '❤️✨', 300, 'active', '1762177919_dc76a9770db71904.jpeg'),
(77, 16, 37, 'watches', '❤️', 400, 'active', '1762177935_9cd0437120b91030.jpeg'),
(78, 16, 37, 'keychains', '✨', 600, 'active', '1762177952_6f3a9498ddd6e9a1.jpeg'),
(79, 16, 37, 'wallets', '✨', 700, 'active', '1762177989_3c87ceb3558e9153.jpeg'),
(80, 16, 37, 'Belts', '✨', 300, 'active', '1762178021_785bc68a7178016f.jpeg'),
(81, 16, 35, 'wallets', '❤️', 400, 'active', '1762178163_d843787a332dcecf.jpeg'),
(82, 16, 38, 'sockes', '✨', 300, 'active', '1762175420_b98fd266e77ad7e5.jpg'),
(83, 16, 38, 'cover', '❤️', 400, 'active', '1762175404_e428b00489b740ef.jpg'),
(84, 16, 38, 'toys', '✨', 300, 'active', '1762175387_872cb9f102a5301c.jpg'),
(85, 16, 38, 'scrollers', '❤️', 300, 'active', '1762175436_9498920e076563f8.jpg'),
(86, 21, 39, 'lauxry wear', '⭐✨', 2000, 'active', '1761997338_e65230c605f5cc7b.jpg'),
(87, 21, 39, 'causal wear', '❤️', 4000, 'active', '1761970836_beb96bc74dcbe596.jpg'),
(91, 21, 40, 'causal wear', '❤️', 2000, 'active', '1762168815_68fd68a482350369.jpg'),
(92, 21, 40, 'formal wear', '✨', 400, 'active', '1762168831_dd9b43903856f654.jpg'),
(93, 21, 40, 'active  wear', '❤️', 400, 'active', '1762168848_e152190af7a465f2.jpg'),
(95, 21, 41, 'active wear', '⭐✨', 2000, 'active', '1762169127_8ecd019ae398d64f.jpg'),
(96, 21, 41, 'formal wear', '❤️⭐', 2000, 'active', '1762169144_d31ca12261276c6a.jpg'),
(97, 21, 41, 'causal wear', '⭐✨', 2000, 'active', '1762169175_7eb64fa303a90fb0.jpg'),
(99, 17, 24, 'jeans', '❤️', 300, 'active', '1761998261_044e49fb59f2c4f3.jpg'),
(100, 17, 24, 'ti-sharts', '✨❤️', 400, 'active', '1761998280_ace19a5f866e1bed.jpg'),
(102, 17, 24, 'dress', '✨❤️', 300, 'active', '1761998307_6a4c00044784e999.jpg'),
(103, 17, 24, 'tunics', '❤️✨', 400, 'active', '1761998327_ae27ecb8d3cbfb4e.jpg'),
(104, 17, 23, 'jeans', '❤️', 3000, 'active', '1761997887_2772b8a256dbd466.jpg'),
(105, 17, 23, 'jackets', '✨', 600, 'active', '1761997870_d114591518a4fed6.jpg'),
(106, 17, 23, 'ti-sharts', '❤️', 400, 'active', '1761997831_5b73241a9bd87550.jpg'),
(107, 17, 23, 'shirts', '✨', 400, 'active', '1761997845_bb5d975e0a14a077.jpg'),
(111, 21, 40, 'lauxray  wear', '😍', 300, 'active', '1762169426_e7b4bcf2869b9f5e.jpg'),
(112, 21, 39, 'active wear', '❤️', 4000, 'active', '1762169793_c397f89baf01cae1.jpg'),
(113, 21, 39, 'formal wear', '😍', 400, 'active', '1762169828_e938c4df300c7f48.jpg'),
(114, 21, 41, 'lauxray  wear', '❤️', 700, 'active', '1762169972_1377d8505761ec68.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `sitesettings`
--

CREATE TABLE `sitesettings` (
  `id` int(100) NOT NULL,
  `sitename` varchar(100) NOT NULL,
  `address` text NOT NULL,
  `phoneno` varchar(100) DEFAULT 'active',
  `email` varchar(500) NOT NULL,
  `image` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `sitesettings`
--

INSERT INTO `sitesettings` (`id`, `sitename`, `address`, `phoneno`, `email`, `image`) VALUES
(1, 'INSTYLE', 'Address:Main Str, no 23, New York', '06990221123', 'model@contact.com', '1749188093_footer-logo.png');

-- --------------------------------------------------------

--
-- Table structure for table `slider`
--

CREATE TABLE `slider` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `button_link` varchar(100) NOT NULL,
  `image` varchar(100) NOT NULL,
  `image2` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `slider`
--

INSERT INTO `slider` (`id`, `name`, `button_link`, `image`, `image2`) VALUES
(1, 'WELCOME TO MY WEBSITE😍', 'https://google.com', '1751956041_2.jpg', '1751956041_2.jpg'),
(2, 'STYLE IS FOREVER❤️✨', 'https://google.com', '1751956113_5b.jpg', '1751956113_5b.jpg');

-- --------------------------------------------------------

--
-- Table structure for table `subcategories`
--

CREATE TABLE `subcategories` (
  `id` int(100) NOT NULL,
  `catid` int(100) NOT NULL,
  `subcatname` varchar(100) NOT NULL,
  `subcatdescription` text NOT NULL,
  `status` enum('active','inactive') DEFAULT 'active',
  `image` varchar(150) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `subcategories`
--

INSERT INTO `subcategories` (`id`, `catid`, `subcatname`, `subcatdescription`, `status`, `image`) VALUES
(22, 19, 'PARTYWEARS', 'partywears1', 'active', '1758356192_OIP (10).jpg'),
(23, 17, 'Boys clothing', 'Boys clothing', 'active', '1751811205_OIP (5).webp'),
(24, 17, 'Girls wears', 'Girls wears', 'active', '1751811261_OIP.webp'),
(25, 18, 'T-shirts', ' latest and best t-shirts✨', 'active', '1752035996_1751812843_download (1).webp'),
(26, 19, 'Skirts', 'Skirts Elegant ,versite and stylish😍✨', 'active', '1751995090_download (2).webp'),
(27, 19, 'tops and jeans', 'Latest tops and jeans❤️✨', 'active', '1751996089_pexels-badun-16729589.jpg'),
(28, 18, 'Shirts', 'latest Shirts😍✨', 'active', '1752036683_download (1).webp'),
(29, 18, 'Hoodies', 'Warm and crajy❤️✨', 'active', '1752038088_download (2).webp'),
(30, 17, 'toddlers clothes', 'soft and safe clothes for little baby', 'active', '1752468616_th (7).jpeg'),
(31, 15, 'boys', '👌❤️', 'active', '1757935690_download (1).webp'),
(32, 15, 'Girls', '❤️✨', 'active', '1757935742_OIP.webp'),
(34, 15, 'CHILD', '✨', 'active', '1757935859_OIP (1).webp'),
(35, 16, 'WOMEN', '❤️', 'active', '1758365383_OIP (11).jpg'),
(37, 16, 'MEN', '❤️', 'active', '1762177876_download (4)1762177797.jpeg'),
(38, 16, 'CHILD', '✨', 'active', '1762176838_th (1)1762176750 (1).jpg'),
(39, 21, 'MEN', '✨', 'active', '1762177057_OPAC1762177001 (1).jpg'),
(40, 21, 'WOMEN', '❤️✨', 'active', '1762176946_download (3)1762175846 (2).jpg'),
(41, 21, 'CHILD', '✨❤️', 'active', '1762176863_th (1)1762176750 (1).jpg');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(5) NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(100) NOT NULL,
  `city` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `city`) VALUES
(1, 'admin', '21232f297a57a5a743894a0e4a801fc3', '');

-- --------------------------------------------------------

--
-- Table structure for table `user_form`
--

CREATE TABLE `user_form` (
  `id` int(100) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `password` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `user_form`
--

INSERT INTO `user_form` (`id`, `name`, `email`, `password`) VALUES
(37, 'j', 'j@gmail.com', '363b122c528f54df4a0446b6bab05515'),
(38, 'y', 'y@gmail.com', '415290769594460e2e485922904f345d'),
(39, 'm', 'm@gmail.com', '6f8f57715090da2632453988d9a1501b'),
(40, 'h', 'h@gmail.com', '2510c39011c5be704182423e3a695e91'),
(41, 'sd', 'sd@gmail.com', '6226f7cbe59e99a90b5cef6f94f966fd'),
(42, 'gd', 'gd@gmail.com', 'a6be8a33b7c987f4ffb76d9c9805c7eb'),
(43, 'vc', 'vc@gmail.com', 'c56e52594d4ebe7f6cb2b96c4637b486'),
(44, 'zz', 'abc@gmail.com', '202cb962ac59075b964b07152d234b70'),
(45, 'aa', 'aa@gmail.com', 'b59c67bf196a4758191e42f76670ceba'),
(46, 'k', 'k@gmail.com', '8ce4b16b22b58894aa86c421e8759df3'),
(47, 'fg', 'fg@gmail.com', '3d4044d65abdda407a92991f1300ec97'),
(48, '22', '22@gmail.com', 'b6d767d2f8ed5d21a44b0e5886680cb9'),
(49, 'l', 'l@gmail.com', '2db95e8e1a9267b7a1188556b2013b33'),
(50, 'sp', 'sp@gmail.com', '1952a01898073d1e561b9b4f2e42cbd7'),
(62, '55', '55@gmail.com', 'b53b3a3d6ab90ce0268229151c9bde11'),
(63, '44', '44@gmail.com', 'f7177163c833dff4b38fc8d2872f1ec6'),
(64, '33', '33@gmail.com', '182be0c5cdcd5072bb1864cdee4d3d6e'),
(65, '99', '99@gmail.com', 'ac627ab1ccbdb62ec96e702f07f6425b'),
(66, 'tt', 'tt@gmail.com', 'accc9105df5383111407fd5b41255e23'),
(67, '88', '88@gmail.com', '2a38a4a9316c49e5a833517c45d31070'),
(68, 'ww', 'ww@gmail.com', 'ad57484016654da87125db86f4227ea3'),
(69, '00', '00@gmail.com', 'b4b147bc522828731f1a016bfa72c073'),
(70, 'lx', 'lx@gmail.com', '8037ccea85006fee74f58f86edf1788e'),
(71, 'cx', 'cx@gmail.com', '0bdff8095c8bf1b38775bf35547a1317'),
(72, 'klj', 'klj@gmail.com', 'c52665c245f78f8d4edc6d27adb7ec0a'),
(73, 'rrr', 'rrr@gmail.com', '44f437ced647ec3f40fa0841041871cd'),
(74, 'bhavi', 'bhavi@gmail.com', '202cb962ac59075b964b07152d234b70'),
(75, '1', '1@gmail.com', 'c4ca4238a0b923820dcc509a6f75849b'),
(76, '2', '2@gmail.com', 'c81e728d9d4c2f636f067f89cc14862c'),
(77, 'c', 'c@gmail.com', '4a8a08f09d37b73795649038408b5f33'),
(78, 'v', 'v@gmail.com', '9e3669d19b675bd57058fd4664205d2a'),
(79, 'g', 'g@gmail.com', 'b2f5ff47436671b6e533d8dc3614845d'),
(80, 'aa', 'editor707@gmail.com', '4124bc0a9335c27f086f24ba207a4912'),
(81, 'krisha', 'krisha@gmail.com', '202cb962ac59075b964b07152d234b70'),
(82, 'er', 'er@gmail.com', '818f9c45cfa30eeff277ef38bcbe9910'),
(83, 'a1', 'a1@gmail.com', '8a8bb7cd343aa2ad99b7d762030857a2'),
(84, 'ff', 'ff@gmail.com', '633de4b0c14ca52ea2432a3c8a5c4c31'),
(85, 'q0', 'q0@gmail.com', 'c20ad4d76fe97759aa27a0c99bff6710'),
(86, 'bb', 'bb@gmail.com', '21ad0bd836b90d08f4cf640b4c298e7c'),
(87, 'ta', 'ta@gmail.com', 'fec8f2a3f2e808ccb17c4d278b4fa469'),
(88, 'jkl', 'jkl@gmail.com', '699a474e923b8da5d7aefbfc54a8a2bd'),
(89, 'varu', 'varu@gmail.com', '54f43e2ff1dbbdd36236fa02129662b5'),
(90, 'bhavisha', 'bvaru@gmai.com', 'c20ad4d76fe97759aa27a0c99bff6710'),
(91, 'varu', 'vary@gmail.com', '54f43e2ff1dbbdd36236fa02129662b5'),
(92, 'varu1', 'varu1@gmail.com', '202cb962ac59075b964b07152d234b70'),
(93, 'pri', 'pri@gmail.com', 'e060bb629c10e1b143614cc1e9ccdc67');

-- --------------------------------------------------------

--
-- Table structure for table `whishlist`
--

CREATE TABLE `whishlist` (
  `id` int(100) NOT NULL,
  `user_id` int(100) NOT NULL,
  `product_id` int(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `whishlist`
--

INSERT INTO `whishlist` (`id`, `user_id`, `product_id`) VALUES
(6, 0, 50),
(7, 0, 29),
(9, 63, 39),
(10, 63, 49),
(11, 64, 29),
(13, 64, 39),
(14, 63, 28),
(15, 64, 40),
(20, 66, 58),
(21, 66, 29),
(26, 93, 60);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart1`
--
ALTER TABLE `cart1`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`con_id`);

--
-- Indexes for table `contact_messages`
--
ALTER TABLE `contact_messages`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `front_users`
--
ALTER TABLE `front_users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `sitesettings`
--
ALTER TABLE `sitesettings`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `slider`
--
ALTER TABLE `slider`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `subcategories`
--
ALTER TABLE `subcategories`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `user_form`
--
ALTER TABLE `user_form`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `whishlist`
--
ALTER TABLE `whishlist`
  ADD PRIMARY KEY (`id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=207;

--
-- AUTO_INCREMENT for table `cart1`
--
ALTER TABLE `cart1`
  MODIFY `id` int(15) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=5;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `con_id` int(4) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `contact_messages`
--
ALTER TABLE `contact_messages`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `front_users`
--
ALTER TABLE `front_users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=36;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=115;

--
-- AUTO_INCREMENT for table `sitesettings`
--
ALTER TABLE `sitesettings`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `slider`
--
ALTER TABLE `slider`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `subcategories`
--
ALTER TABLE `subcategories`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=42;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(5) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `user_form`
--
ALTER TABLE `user_form`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=94;

--
-- AUTO_INCREMENT for table `whishlist`
--
ALTER TABLE `whishlist`
  MODIFY `id` int(100) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
