-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Apr 17, 2026 at 05:09 PM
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
-- Database: `patek_philippe`
--

-- --------------------------------------------------------

--
-- Table structure for table `addresses`
--

CREATE TABLE `addresses` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `first_name` varchar(255) NOT NULL,
  `last_name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(50) NOT NULL,
  `address_line` varchar(500) NOT NULL,
  `city` varchar(150) NOT NULL,
  `state` varchar(150) NOT NULL,
  `postal_code` varchar(50) NOT NULL,
  `country` varchar(150) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `addresses`
--

INSERT INTO `addresses` (`id`, `user_id`, `first_name`, `last_name`, `email`, `phone`, `address_line`, `city`, `state`, `postal_code`, `country`, `created_at`) VALUES
(5, 1047, 'Inayat', 'Bukera', 'rjje@gmail.com', '01234567890', 'dadli,dadli,dadli,amreli', 'dadli', 'Assam', '365550', 'Assam', '2025-09-11 20:14:55'),
(6, 1047, 'Inayat', 'Bukera', 'rjje@gmail.com', '01234567890', 'india', 'india', 'Maharashtra', '364505', 'Maharashtra', '2025-09-11 20:25:07'),
(7, 1047, 'test', 'eferg', 'tusharvaghela327@gmail.com', '67468478547', 'dhjghjfhj', 'regerg', 'Manipur', '6556564', 'Manipur', '2025-09-12 03:20:21'),
(8, 1047, 'test', 'eferg', 'testing@gmail.com', '67468478547', 'dhjghjfhj', 'regerg', 'Nagaland', '434344', 'Nagaland', '2025-09-13 06:04:08'),
(9, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'dadli,dadli,dadli,amreli', 'dadli', 'Manipur', '365550', 'Manipur', '2025-09-14 04:38:12'),
(10, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'india', 'india', 'Gujarat', '364502', 'Gujarat', '2025-09-14 19:49:04'),
(11, 1047, 'jkjnjnj', 'njjj', 'bukera@gmail.com', '09737801738', 'inhj', 'jk', 'Mizoram', '364505', 'Mizoram', '2025-09-15 13:13:56'),
(12, 1047, 'jkjnjnj', 'njjj', 'bukera@gmail.com', '09737801738', 'inhj', 'jk', 'Manipur', '364505', 'Manipur', '2025-09-15 13:16:38'),
(13, 1047, 'Inayat', 'Bukera', 'rjje@gmail.com', '01234567890', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Mizoram', '364508', 'Mizoram', '2025-09-16 02:34:30'),
(14, 1047, 'Inayat', 'Bukera', 'rjje@gmail.com', '01234567890', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Manipur', '364505', 'Manipur', '2025-09-16 02:41:36'),
(15, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Meghalaya', '364505', 'Meghalaya', '2025-09-16 02:43:07'),
(16, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Gujarat', '364505', 'Gujarat', '2025-09-16 04:30:20'),
(17, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Andhra Pradesh', '364505', 'Andhra Pradesh', '2025-09-21 09:42:29'),
(18, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'dadli,dadli,dadli,amreli', 'dadli', 'Mizoram', '365550', 'Mizoram', '2025-09-21 10:42:24'),
(19, 1047, 'inayat', 'bukera', 'bukerainayat8@gmail.com', '09737801738', 'Khodvadri, gariyathar, bhavnagar, 364508', 'Gariyathar', 'Arunachal Pradesh', '364505', 'Arunachal Pradesh', '2025-09-21 15:13:34'),
(20, 1050, 'inayat', 'bukera', 'rubibox8@gmail.com', '09737801738', 'inhj', 'jk', 'Gujarat', '364505', 'Gujarat', '2025-11-19 15:07:46'),
(21, 1050, 'inayat', 'bukera', 'rubibox8@gmail.com', '09737801738', 'gariyadhar', 'gariyadhar', 'Madhya Pradesh', '364505', 'Madhya Pradesh', '2025-11-19 15:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `id` int(11) NOT NULL,
  `username` varchar(18) NOT NULL,
  `password` varchar(18) NOT NULL,
  `email` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`id`, `username`, `password`, `email`) VALUES
(1, 'inayat', 'inayat123', 'bujerainayat8@gmail.com');

-- --------------------------------------------------------

--
-- Table structure for table `cart`
--

CREATE TABLE `cart` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `quantity` int(11) DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `cart`
--

INSERT INTO `cart` (`id`, `user_id`, `product_id`, `quantity`, `created_at`) VALUES
(19, 1047, 13, 1, '2025-11-27 16:32:42');

-- --------------------------------------------------------

--
-- Table structure for table `collecations`
--

CREATE TABLE `collecations` (
  `C_id` int(11) NOT NULL,
  `name` varchar(20) NOT NULL,
  `image` text NOT NULL,
  `description` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `collecations`
--

INSERT INTO `collecations` (`C_id`, `name`, `image`, `description`) VALUES
(1, 'Nautilus Collection', 'https://www.luxurybazaar.com/grey-market/wp-content/uploads/2025/05/dadjeanspatek-1024x683.jpg', 'The iconic Nautilus with its distinctive porthole design embodies sports chic in stainless steel.'),
(3, 'Aquanaut Collection', 'https://monochrome-watches.com/wp-content/uploads/2018/03/Patek-Philippe-Aquanaut-Chronograph-5968A-Baselworld-2018-2.jpg', 'A contemporary sports watch with a rounded octagonal case and tropical composite strap.'),
(4, 'Calatrava Collection', 'https://i.ebayimg.com/images/g/ZJcAAOSw-dhnfS4C/s-l1200.jpg', 'The essence of classic round watches with exquisite proportions and understated elegance.'),
(5, 'Grand Complications', 'https://cdn.watchbase.com/watch/patek-philippe/grand-complications/5971-13p-010-f8.jpg', 'A perpetual calendar chronograph representing the pinnacle of mechanical watchmaking..');

-- --------------------------------------------------------

--
-- Table structure for table `contact`
--

CREATE TABLE `contact` (
  `id` int(11) NOT NULL,
  `name` varchar(100) NOT NULL,
  `email` varchar(100) NOT NULL,
  `subject` varchar(150) NOT NULL,
  `message` text NOT NULL,
  `submitted_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `contact`
--

INSERT INTO `contact` (`id`, `name`, `email`, `subject`, `message`, `submitted_at`) VALUES
(1, 'inayat', 'tusharvaghela327@gmail.com', 'fhggh', 'rtyrtrt', '2025-09-12 03:27:25'),
(2, 'inayat', 'tusharvaghela327@gmail.com', 'fghg', 'dfgfdg', '2025-09-13 05:52:02'),
(3, 'inayat bukera', 'bukerainayat8@gmail.com', 'account suspended', 'nn', '2025-10-07 04:04:06');

-- --------------------------------------------------------

--
-- Table structure for table `feedback`
--

CREATE TABLE `feedback` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `product_id` int(11) NOT NULL,
  `rating` int(11) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `comment` text DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `feedback`
--

INSERT INTO `feedback` (`id`, `user_id`, `product_id`, `rating`, `comment`, `created_at`) VALUES
(1, 1047, 1, 5, 'nice watchs', '2025-09-16 03:26:44'),
(2, 1047, 14, 5, 'hello', '2025-09-16 04:29:23');

-- --------------------------------------------------------

--
-- Table structure for table `orders`
--

CREATE TABLE `orders` (
  `id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `address_id` int(11) NOT NULL,
  `status` enum('pending','processing','completed','cancelled') NOT NULL DEFAULT 'pending',
  `shipping_method` varchar(100) NOT NULL,
  `shipping_cost` decimal(10,2) NOT NULL DEFAULT 0.00,
  `subtotal` decimal(12,2) NOT NULL,
  `tax` decimal(12,2) NOT NULL,
  `total` decimal(12,2) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `orders`
--

INSERT INTO `orders` (`id`, `user_id`, `address_id`, `status`, `shipping_method`, `shipping_cost`, `subtotal`, `tax`, `total`, `created_at`) VALUES
(11, 1047, 12, 'completed', 'standard', 50.00, 3859932.00, 308794.56, 4168776.56, '2025-09-15 13:16:38'),
(12, 1047, 13, 'pending', 'standard', 50.00, 3859932.00, 308794.56, 4168776.56, '2025-09-16 02:34:30'),
(14, 1047, 15, 'cancelled', 'standard', 50.00, 19299660.00, 1543972.80, 20843682.80, '2025-09-16 02:43:07'),
(15, 1047, 16, 'completed', 'standard', 50.00, 1096259.00, 87700.72, 1184009.72, '2025-09-16 04:30:20'),
(18, 1047, 19, 'pending', 'standard', 50.00, 1011710.00, 80936.80, 1092696.80, '2025-09-21 15:13:34'),
(19, 1050, 20, 'pending', 'standard', 50.00, 2241756.00, 179340.48, 2421146.48, '2025-11-19 15:07:46'),
(20, 1050, 21, 'completed', 'overnight', 250.00, 1011710.00, 80936.80, 1092896.80, '2025-11-19 15:14:55');

-- --------------------------------------------------------

--
-- Table structure for table `order_items`
--

CREATE TABLE `order_items` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `product_id` int(11) DEFAULT NULL,
  `product_name` varchar(255) NOT NULL,
  `product_sku` varchar(100) DEFAULT NULL,
  `unit_price` decimal(12,2) NOT NULL,
  `quantity` int(11) NOT NULL,
  `subtotal` decimal(12,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `order_items`
--

INSERT INTO `order_items` (`id`, `order_id`, `product_id`, `product_name`, `product_sku`, `unit_price`, `quantity`, `subtotal`) VALUES
(11, 11, 1, '4997/200G-001', NULL, 3859932.00, 1, 3859932.00),
(12, 12, 1, '4997/200G-001', NULL, 3859932.00, 1, 3859932.00),
(14, 14, 1, '4997/200G-001', NULL, 3859932.00, 5, 19299660.00),
(15, 15, 5, 'Aquanaut 5968G-010', NULL, 84549.00, 1, 84549.00),
(16, 15, 14, '5304/301R-001 MINUTE REPEATER. RETROGRADE PERPETUA', NULL, 1011710.00, 1, 1011710.00),
(19, 18, 14, '5304/301R-001 MINUTE REPEATER. RETROGRADE PERPETUA', NULL, 1011710.00, 1, 1011710.00),
(20, 19, 3, '5811/1460G-001 NAUTILUS. HAUTE JOAILLERIE.', NULL, 747252.00, 3, 2241756.00),
(21, 20, 14, '5304/301R-001 MINUTE REPEATER. RETROGRADE PERPETUA', NULL, 1011710.00, 1, 1011710.00);

-- --------------------------------------------------------

--
-- Table structure for table `payments`
--

CREATE TABLE `payments` (
  `id` int(11) NOT NULL,
  `order_id` int(11) NOT NULL,
  `method` varchar(50) NOT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('pending','paid','failed') NOT NULL DEFAULT 'pending',
  `provider_transaction_id` varchar(255) DEFAULT NULL,
  `card_last4` varchar(10) DEFAULT NULL,
  `card_brand` varchar(50) DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `provider_txn_id` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `payments`
--

INSERT INTO `payments` (`id`, `order_id`, `method`, `amount`, `status`, `provider_transaction_id`, `card_last4`, `card_brand`, `created_at`, `provider_txn_id`) VALUES
(8, 11, 'card', 4168776.56, 'paid', NULL, '3111', NULL, '2025-09-15 13:16:38', NULL),
(9, 12, 'card', 4168776.56, 'paid', NULL, '4111', NULL, '2025-09-16 02:34:30', NULL),
(11, 14, 'card', 20843682.80, 'paid', NULL, '4111', NULL, '2025-09-16 02:43:07', NULL),
(12, 15, 'card', 1184009.72, 'paid', NULL, '4111', NULL, '2025-09-16 04:30:20', NULL),
(15, 18, 'card', 1092696.80, 'paid', NULL, '4111', NULL, '2025-09-21 15:13:34', NULL),
(16, 19, 'card', 2421146.48, 'paid', NULL, '9000', NULL, '2025-11-19 15:07:46', NULL),
(17, 20, 'card', 1092896.80, 'paid', NULL, '8909', NULL, '2025-11-19 15:14:55', NULL);

-- --------------------------------------------------------

--
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `P_id` int(11) NOT NULL,
  `name` varchar(50) NOT NULL,
  `C_id` int(11) NOT NULL,
  `price` decimal(10,2) NOT NULL,
  `stock` int(11) NOT NULL,
  `image` text NOT NULL,
  `description` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`P_id`, `name`, `C_id`, `price`, `stock`, `image`, `description`) VALUES
(1, '4997/200G-001', 4, 49222.00, 18, 'uploads/1755905641_7336-51892.jpg', 'Embossed pattern and lacquered midnight blue, transfer-printed white-gilt powdered hour markers. White gold faceted dauphine-style hands.'),
(2, '5811/1G-001', 1, 89767.00, 26, 'uploads/1757994240_4827-51891.avif', 'Self-winding 26-330 S C caliber with sweep seconds, date at 3 o\'clock and stop-seconds function.'),
(3, '5811/1460G-001 NAUTILUS. HAUTE JOAILLERIE.', 1, 747252.00, 47, 'uploads/1757994346_263288-51891.avif', 'Nautilus Haute Joaillerie set with 195 baguette-cut diamonds (13.27 cts) and 1,285 brilliant-cut diamonds (6.43 cts), self-winding 26-330 S caliber with sweep seconds and stop-seconds function.\r\n\r\n\r\nPP_5811_1460G_001_DET_CASE_DIAL_02\r\nCase set with 100 brilliant-cut diamonds (0.74 ct) and bezel set with 32 baguette-cut diamonds (4.84 cts).\r\n\r\n\r\nPP_5811_1460G_001_DET_DIAL_02\r\nDial set with 297 brilliant-cut diamonds (1.33 ct) and 13 baguette-cut diamond hour markers (0.48 ct).\r\n\r\n\r\nPP_5811_1460G_001_DET_BRACELET_02\r\nBracelet set with 150 baguette-cut diamonds (7.95 cts) and 888 brilliant-cut diamonds (4.36 cts). White gold fold-over clasp.\r\n\r\n\r\n\r\n\r\n'),
(4, 'Aquanaut 5268/461G-001', 3, 259058.00, 153, 'uploads/1757994706_202341-51891.avif', 'Aquanaut Luce Haute Joaillerie paved with 72 baguette-cut sapphires (5.29 cts), 38 baguette-cut diamonds (2.03 cts) and 160 brilliant-cut diamonds (0.71 ct). Self-winding 26-330 S caliber with stop-seconds function.\r\n\r\n'),
(5, 'Aquanaut 5968G-010', 3, 84549.00, 29, 'uploads/1757994812_202158-51891.avif', 'Self-winding CH 28-520 C caliber, flyback chronograph with vertical clutch.\r\n'),
(6, '5261R-001 ANNUAL CALENDAR. MOON PHASES', 3, 79239.00, 34, 'uploads/1757994904_5757-51891.avif', 'First Annual Calendar in the Aquanaut Collection, self-winding 26-330 S QA LU caliber.\r\n\r\n'),
(7, '5268/200R-010 AQUANAUT LUCE', 3, 69423.00, 20, 'uploads/1757995015_5772-51891.avif', 'Self-winding 26-330 S C caliber with sweep seconds, date at 3 o\'clock and stop-seconds function.\r\n\r\n'),
(8, 'Calatrava 7200R-001', 4, 41114.00, 24, 'uploads/1757995206_201927-51891.avif', 'A model of timeless elegance\r\nWith its uncluttered dial on which nothing disturbs the flow of hours and minutes, along with its Officer’s-style case with straight lugs, this rose gold timepiece embodies the quintessence of Calatrava\'s feminine aesthetic. The ultra-thin self-winding movement ensures the watch’s elegant slenderness on the wrist.'),
(9, '5226G-001 DATE. SWEEP SECONDS', 4, 51641.00, 34, 'uploads/1757995351_202407-51891.avif', 'Self-winding 26-330 S C caliber with sweep seconds, date and stop seconds function.\r\n\r\n'),
(10, '6119R-001 CALATRAVA', 4, 40971.00, 43, 'uploads/1757995455_202096-51891.avif', 'Manually wound 30-255 PS caliber with twin barrels ensuring a 65-hour power reserve.\r\n\r\n'),
(11, 'Calatrava 6007G-010', 4, 48511.00, 43, 'uploads/1757995542_5720-51891.avif', 'Self-winding 26-330 S C caliber with sweep seconds, date at 3 o\'clock and stop-seconds function.\r\n\r\n'),
(12, '5327G-001 PERPETUAL CALENDAR', 5, 132018.00, 334, 'uploads/1757995654_202285-51891.avif', 'A highly sought-after Grand Complication\r\nEquipped with the famous ultra-thin self-winding Caliber 240 Q, this perpetual calendar is distinguished by its round Calatrava-style case with scalloped flanks accentuating the watch\'s elegant silhouette. The white gold version features a sunburst blue dial with applied Breguet numerals, adding a dynamic touch.'),
(13, ' 6102P-001 CELESTIAL', 5, 310840.00, 32, 'uploads/1757995770_202099-51891.avif', 'Self-winding 240 LU CL C caliber with 22K gold mini-rotor.\r\n\r\n'),
(14, '5304/301R-001 MINUTE REPEATER. RETROGRADE PERPETUA', 5, 1011710.00, 6, 'uploads/1757995931_202313-51891.avif', 'Minute repeater Haute Joaillerie in rose gold featuring a bezel and lugs set with 58 baguette-cut diamonds (5.53 cts).\r\n\r\n');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int(11) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `email` varchar(255) DEFAULT NULL,
  `password` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `password`, `created_at`) VALUES
(1047, 'testing', 'testing@gmail.com', 'testing', '2025-07-20 07:58:40'),
(1048, 'inayat', 'bukerainayat8@gmail.com', 'inayatbukera', '2025-07-20 07:58:45'),
(1050, 'inayat', 'rubibox8@gmail.com', 'inayat123', '2025-07-26 00:25:02'),
(1052, 'inayat', 'rubibox80@gmail.com', 'inayat', '2025-07-26 00:43:23'),
(1054, 'inayat', 'rubibox980@gmail.com', 'inayat', '2025-07-26 00:44:11'),
(1055, 'inayat', 'rubibox9180@gmail.com', 'inayat', '2025-07-26 00:45:31'),
(1058, 'inayat', 'rubibox1180@gmail.com', 'inayat', '2025-07-26 00:47:55'),
(1066, 'inayat8082', 'rubibox338@gmail.com', 'i', '2025-07-26 01:01:53'),
(1069, 'inayat8082', 'rubibox3389@gmail.com', 'i', '2025-07-26 01:04:37'),
(1071, 'inayat8082', 'rubibox3388@gmail.com', 'i', '2025-07-26 01:05:15'),
(1072, 'inayat8082', 'rubibox3188@gmail.com', 'i', '2025-07-26 01:05:39'),
(1074, 'inayat8082', 'rubibox31@gmail.com', 'i', '2025-07-26 01:06:34'),
(1076, 'inayat8082', 'rubibox1188@gmail.com', 'i', '2025-07-26 01:07:22'),
(1078, 'inayat8082', 'rubibox30188@gmail.com', 'i', '2025-07-26 01:08:01'),
(1079, 'inayat8082', 'rubibox301188@gmail.com', 'i', '2025-07-26 01:08:53'),
(1080, 'inayat8082', 'rubibox318@gmail.com', 'i', '2025-07-26 01:10:05'),
(1081, 'inayat8082', 'rubibox328@gmail.com', 'i', '2025-07-26 01:10:18'),
(1084, 'inayat8082', 'rubibox31188@gmail.com', 'i', '2025-07-26 01:11:15'),
(1087, 'mr inayat', 'inayatbukera9@gmail.com', 'inayat123', '2025-08-23 00:01:10'),
(1089, '', '', '', '2026-03-24 13:22:09'),
(1090, 'ubhhghg', 'bukerainayat9737@gmail.com', 'inayat123', '2026-04-17 15:01:13'),
(1091, 'Basirbhai S.bukera', 'bukeramosin8@gmail.com', '', '2026-04-17 15:08:06');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `addresses`
--
ALTER TABLE `addresses`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`);

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `cart`
--
ALTER TABLE `cart`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `collecations`
--
ALTER TABLE `collecations`
  ADD PRIMARY KEY (`C_id`);

--
-- Indexes for table `contact`
--
ALTER TABLE `contact`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `feedback`
--
ALTER TABLE `feedback`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `orders`
--
ALTER TABLE `orders`
  ADD PRIMARY KEY (`id`),
  ADD KEY `user_id` (`user_id`),
  ADD KEY `address_id` (`address_id`);

--
-- Indexes for table `order_items`
--
ALTER TABLE `order_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`),
  ADD KEY `product_id` (`product_id`);

--
-- Indexes for table `payments`
--
ALTER TABLE `payments`
  ADD PRIMARY KEY (`id`),
  ADD KEY `order_id` (`order_id`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`P_id`),
  ADD KEY `C_id` (`C_id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `email` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `addresses`
--
ALTER TABLE `addresses`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `cart`
--
ALTER TABLE `cart`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `collecations`
--
ALTER TABLE `collecations`
  MODIFY `C_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `contact`
--
ALTER TABLE `contact`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT for table `feedback`
--
ALTER TABLE `feedback`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT for table `orders`
--
ALTER TABLE `orders`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `order_items`
--
ALTER TABLE `order_items`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=22;

--
-- AUTO_INCREMENT for table `payments`
--
ALTER TABLE `payments`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `P_id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=16;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=1092;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `addresses`
--
ALTER TABLE `addresses`
  ADD CONSTRAINT `addresses_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `cart`
--
ALTER TABLE `cart`
  ADD CONSTRAINT `cart_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `cart_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`P_id`) ON DELETE CASCADE;

--
-- Constraints for table `feedback`
--
ALTER TABLE `feedback`
  ADD CONSTRAINT `feedback_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `feedback_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`P_id`) ON DELETE CASCADE;

--
-- Constraints for table `orders`
--
ALTER TABLE `orders`
  ADD CONSTRAINT `orders_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `orders_ibfk_2` FOREIGN KEY (`address_id`) REFERENCES `addresses` (`id`);

--
-- Constraints for table `order_items`
--
ALTER TABLE `order_items`
  ADD CONSTRAINT `order_items_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `order_items_ibfk_2` FOREIGN KEY (`product_id`) REFERENCES `products` (`P_id`) ON DELETE SET NULL;

--
-- Constraints for table `payments`
--
ALTER TABLE `payments`
  ADD CONSTRAINT `payments_ibfk_1` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_ibfk_1` FOREIGN KEY (`C_id`) REFERENCES `collecations` (`C_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
