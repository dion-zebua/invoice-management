-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Dec 12, 2026 at 04:50 PM
-- Server version: 8.0.30
-- PHP Version: 8.3.26

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `rpl`
--

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `cache_locks`
--

CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `failed_jobs`
--

CREATE TABLE `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `invoices`
--

CREATE TABLE `invoices` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `invoice_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `client_company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_total` int UNSIGNED NOT NULL DEFAULT '0',
  `tax` tinyint(1) NOT NULL DEFAULT '0',
  `discount` int UNSIGNED NOT NULL DEFAULT '0',
  `grand_total` int UNSIGNED NOT NULL DEFAULT '0',
  `down_payment` int UNSIGNED NOT NULL DEFAULT '0',
  `remaining_balance` int UNSIGNED NOT NULL DEFAULT '0',
  `status` enum('paid','unpaid') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'paid',
  `order_at` date DEFAULT NULL,
  `expire_at` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoices`
--

INSERT INTO `invoices` (`id`, `user_id`, `invoice_number`, `client_name`, `client_company`, `client_phone`, `client_address`, `sub_total`, `tax`, `discount`, `grand_total`, `down_payment`, `remaining_balance`, `status`, `order_at`, `expire_at`, `created_at`, `updated_at`) VALUES
(1, 2, 'Y2S451', 'Raina Farhunnisa Pratiwi S.IP', 'PD Mandasari Utami Tbk', '088626440320', 'Psr. Wahid Hasyim No. 921, Sawahlunto 62697, Sumsel', 48000000, 0, 4242886, 43757114, 21878557, 21878557, 'unpaid', '2026-11-04', '2026-11-18', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(2, 2, '1MK342', 'Sabri Kurniawan', 'CV Pudjiastuti Sitorus', '084939437510', 'Ki. Dewi Sartika No. 390, Cilegon 97641, Kaltara', 47500000, 1, 884919, 51742740, 0, 51742740, 'unpaid', '2026-10-29', '2026-11-12', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(3, 2, 'UMR257', 'Prabawa Sitorus', 'PJ Pertiwi Mandasari (Persero) Tbk', '083535391884', 'Dk. Yosodipuro No. 245, Samarinda 23446, Sulsel', 39500000, 1, 3236942, 40251994, 20125997, 20125997, 'unpaid', '2026-12-01', '2026-12-15', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(4, 2, 'JUG799', 'Fathonah Ella Lestari S.Pd', 'UD Hardiansyah', '081828640043', 'Kpg. Wahid No. 624, Tidore Kepulauan 27148, Lampung', 67000000, 1, 2298955, 71818160, 71818160, 0, 'unpaid', '2026-12-08', '2026-12-22', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(5, 2, 'HZD688', 'Mariadi Manullang', 'Fa Gunarto Narpati', '089584811060', 'Jln. Padma No. 584, Tarakan 96435, Sumsel', 41500000, 0, 2591552, 38908448, 19454224, 19454224, 'unpaid', '2026-11-26', '2026-12-10', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(6, 3, 'FO9576', 'Karta Firgantoro', 'PJ Marpaung Handayani', '086427902327', 'Psr. Cihampelas No. 678, Samarinda 95351, Jambi', 31000000, 1, 1536643, 32704326, 0, 32704326, 'unpaid', '2026-11-07', '2026-11-21', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(7, 3, '3X2805', 'Paramita Laksmiwati', 'Fa Iswahyudi Andriani (Persero) Tbk', '081066143079', 'Jr. Barat No. 737, Pematangsiantar 90495, Sulteng', 35000000, 0, 974248, 34025752, 34025752, 0, 'paid', '2026-11-17', '2026-12-01', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(8, 3, 'QAN441', 'Maimunah Pratiwi', 'Perum Hastuti Anggraini (Persero) Tbk', '085728985905', 'Ds. Bagis Utama No. 550, Tasikmalaya 40566, Sulbar', 12000000, 1, 857593, 12368072, 0, 12368072, 'unpaid', '2026-12-02', '2026-12-16', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(9, 3, '04G034', 'Janet Jelita Suryatmi S.H.', 'PD Wijaya Agustina (Persero) Tbk', '081142992417', 'Ds. Baja Raya No. 175, Bandar Lampung 29957, Sulut', 60000000, 0, 236032, 59763968, 29881984, 29881984, 'unpaid', '2026-12-03', '2026-12-17', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(10, 4, 'IO8836', 'Nadine Pudjiastuti', 'PT Purwanti Haryanto', '089735145341', 'Ki. Yos Sudarso No. 611, Batu 97339, Kalbar', 25750000, 0, 1474573, 24275427, 12137713, 12137714, 'unpaid', '2026-11-07', '2026-11-21', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(11, 4, 'SZK534', 'Tirta Mulyono Siregar S.E.I', 'PD Hutasoit Pradana', '083006752475', 'Ki. Baung No. 484, Serang 87085, Sulut', 6000000, 1, 589344, 6005828, 0, 6005828, 'unpaid', '2026-11-09', '2026-11-23', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(12, 4, 'V16535', 'Tantri Mayasari', 'Perum Kusumo Nugroho (Persero) Tbk', '081811541358', 'Ki. Kalimantan No. 801, Pasuruan 68424, Jambi', 28000000, 1, 2142823, 28701466, 28701466, 0, 'unpaid', '2026-11-11', '2026-11-25', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(13, 5, 'CHS993', 'Aslijan Yono Maheswara S.Psi', 'Fa Wahyudin Prakasa Tbk', '086073773617', 'Gg. Raya Ujungberung No. 650, Tasikmalaya 20165, Gorontalo', 5250000, 1, 446493, 5331893, 2665946, 2665947, 'unpaid', '2026-12-05', '2026-12-19', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(14, 5, 'QA1104', 'Diah Susanti', 'Yayasan Tarihoran (Persero) Tbk', '081954051394', 'Dk. Camar No. 863, Dumai 33931, Sulsel', 25500000, 1, 653078, 27580083, 0, 27580083, 'unpaid', '2026-10-31', '2026-11-14', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(15, 5, 'AMA880', 'Karna Prasetyo', 'Fa Fujiati Mardhiyah (Persero) Tbk', '088806632436', 'Gg. Bambu No. 733, Banjarbaru 44126, Kalteng', 25500000, 0, 79564, 25420436, 0, 25420436, 'unpaid', '2026-10-23', '2026-11-06', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(16, 6, 'UWQ686', 'Uchita Yolanda M.Pd', 'Fa Kuswoyo', '080988924950', 'Dk. Baabur Royan No. 768, Pematangsiantar 97731, Kalsel', 20250000, 0, 1555286, 18694714, 0, 18694714, 'unpaid', '2026-12-08', '2026-12-22', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(17, 6, 'YBL695', 'Zaenab Uyainah', 'CV Andriani (Persero) Tbk', '081809987435', 'Jr. B.Agam Dlm No. 175, Sabang 34578, Jabar', 9000000, 0, 511910, 8488090, 8488090, 0, 'paid', '2026-11-01', '2026-11-15', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(18, 6, 'DXC189', 'Suci Kani Wahyuni M.Farm', 'Yayasan Purwanti Puspita Tbk', '088344888052', 'Psr. Achmad Yani No. 854, Tidore Kepulauan 15043, NTB', 2000000, 1, 96944, 2112392, 0, 2112392, 'unpaid', '2026-10-24', '2026-11-07', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(19, 7, 'TGC640', 'Eka Mandasari', 'PD Lazuardi', '084204261588', 'Ds. Kyai Mojo No. 885, Pematangsiantar 42837, Sumut', 5250000, 0, 192606, 5057394, 2528697, 2528697, 'unpaid', '2026-12-03', '2026-12-17', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(20, 7, 'PPL811', 'Ega Hakim', 'PJ Widiastuti Natsir Tbk', '081834457183', 'Psr. Suniaraja No. 782, Yogyakarta 57060, Sulbar', 2250000, 0, 55823, 2194177, 2194177, 0, 'paid', '2026-10-21', '2026-11-04', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(21, 7, 'L7J539', 'Genta Mulyani M.Ak', 'Fa Kurniawan', '089110671519', 'Kpg. Bara Tambar No. 490, Pekalongan 72103, NTT', 7500000, 1, 228418, 8071456, 4035728, 4035728, 'unpaid', '2026-11-02', '2026-11-16', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(22, 7, 'T42015', 'Ilsa Eka Aryani', 'Perum Sirait', '085891411638', 'Dk. Teuku Umar No. 141, Tanjungbalai 93610, Sulbar', 750000, 0, 54610, 695390, 695390, 0, 'paid', '2026-10-27', '2026-11-10', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(23, 8, 'TYK413', 'Kayla Purwanti', 'CV Ramadan Mustofa Tbk', '088311170359', 'Kpg. Tambak No. 367, Ternate 29524, Riau', 15000000, 1, 717090, 15854030, 15854030, 0, 'unpaid', '2026-10-13', '2026-10-27', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(24, 8, 'RGU104', 'Wulan Astuti', 'CV Oktaviani (Persero) Tbk', '088103546570', 'Jr. Babah No. 405, Bekasi 47116, Aceh', 10000000, 1, 285206, 10783421, 0, 10783421, 'unpaid', '2026-12-06', '2026-12-20', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(25, 8, 'D09772', 'Galuh Irsad Nainggolan', 'Fa Aryani Sihombing', '085446828466', 'Jr. Sunaryo No. 852, Parepare 34704, Lampung', 15000000, 1, 56073, 16587759, 0, 16587759, 'unpaid', '2026-10-22', '2026-11-05', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(26, 9, '21N563', 'Vanya Vanesa Handayani S.I.Kom', 'Yayasan Nasyiah (Persero) Tbk', '080638738759', 'Psr. Astana Anyar No. 446, Denpasar 97639, Sumut', 5000000, 0, 432536, 4567464, 4567464, 0, 'paid', '2026-12-11', '2026-12-25', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(27, 9, '0GS336', 'Ajimat Cayadi Manullang', 'Yayasan Yolanda', '081229763270', 'Ds. Babah No. 113, Pekanbaru 49071, Bali', 2750000, 1, 250550, 2774390, 2774390, 0, 'unpaid', '2026-12-02', '2026-12-16', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(28, 9, 'TQI154', 'Teddy Mitra Mangunsong S.Ked', 'PD Nuraini Hutasoit (Persero) Tbk', '083682037449', 'Psr. Kiaracondong No. 304, Singkawang 64670, Malut', 11500000, 0, 221007, 11278993, 5639496, 5639497, 'unpaid', '2026-10-16', '2026-10-30', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(29, 9, 'OQP409', 'Raden Sihombing', 'UD Uyainah (Persero) Tbk', '080324062572', 'Jr. Jayawijaya No. 327, Singkawang 92252, Riau', 1000000, 1, 88422, 1011852, 505926, 505926, 'unpaid', '2026-11-13', '2026-11-27', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(30, 9, 'TET090', 'Rafi Situmorang', 'UD Nainggolan', '084096667445', 'Jln. Ikan No. 849, Ambon 50206, Pabar', 19250000, 1, 1083496, 20164819, 10082409, 10082410, 'unpaid', '2026-10-24', '2026-11-07', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(31, 10, 'PW0355', 'Cawuk Nainggolan M.Farm', 'PJ Namaga Damanik Tbk', '084847098426', 'Gg. Wahidin Sudirohusodo No. 920, Tomohon 53289, Kalbar', 21000000, 1, 2083895, 20996877, 20996877, 0, 'unpaid', '2026-11-12', '2026-11-26', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(32, 10, 'YFC447', 'Candra Prakasa S.Kom', 'Fa Pangestu Kusmawati Tbk', '085355384545', 'Ki. Ahmad Dahlan No. 216, Yogyakarta 44277, Kepri', 26500000, 1, 789779, 28538345, 28538345, 0, 'unpaid', '2026-12-04', '2026-12-18', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(33, 10, 'WWM948', 'Gina Hariyah', 'UD Yuniar Farida (Persero) Tbk', '083265675965', 'Ki. Suryo Pranoto No. 70, Palu 88007, Sumsel', 74000000, 1, 404520, 81690983, 40845491, 40845492, 'unpaid', '2026-11-22', '2026-12-06', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(34, 10, 'BIS220', 'Nasim Edi Winarno M.Pd', 'PT Napitupulu Hassanah', '080286384464', 'Jln. Bagonwoto  No. 40, Sorong 82987, Bali', 35000000, 0, 806530, 34193470, 34193470, 0, 'paid', '2026-10-29', '2026-11-12', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(35, 10, 'KUD770', 'Prabu Prakosa Wahyudin M.Kom.', 'CV Sinaga Winarno', '088523252002', 'Ds. Ters. Kiaracondong No. 966, Bontang 65710, DIY', 21500000, 0, 557494, 20942506, 10471253, 10471253, 'unpaid', '2026-12-11', '2026-12-25', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(36, 11, 'HQ3146', 'Ridwan Anggriawan', 'CV Widodo Siregar', '082083256976', 'Jr. Gambang No. 945, Cilegon 19438, Babel', 4000000, 1, 268568, 4141890, 0, 4141890, 'unpaid', '2026-10-19', '2026-11-02', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(37, 11, 'FID877', 'Putri Jelita Nasyidah S.H.', 'PD Riyanti Nainggolan', '085118660092', 'Gg. Haji No. 478, Bima 63732, Kalteng', 4000000, 0, 397441, 3602559, 3602559, 0, 'paid', '2026-10-16', '2026-10-30', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(38, 11, 'FDY563', 'Digdaya Saefullah', 'CV Prasasta Budiman', '085432311976', 'Ki. Laksamana No. 529, Balikpapan 87077, Malut', 2000000, 0, 59072, 1940928, 0, 1940928, 'unpaid', '2026-12-02', '2026-12-16', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(39, 12, 'HGK792', 'Ajiman Taswir Sihotang', 'CV Rahayu', '088130680061', 'Psr. R.E. Martadinata No. 249, Mataram 96853, Kalbar', 9750000, 1, 272691, 10519813, 0, 10519813, 'unpaid', '2026-12-08', '2026-12-22', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(40, 12, 'KKQ626', 'Caturangga Jindra Ardianto M.Farm', 'PT Rajata Samosir', '080530169756', 'Kpg. Laksamana No. 776, Sawahlunto 80778, Sultra', 10500000, 0, 395141, 10104859, 10104859, 0, 'paid', '2026-10-20', '2026-11-03', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(41, 12, 'YKJ249', 'Eva Palastri', 'Yayasan Permadi Salahudin', '088097365936', 'Ds. Moch. Toha No. 309, Bandar Lampung 94728, Lampung', 500000, 1, 49299, 500278, 500278, 0, 'unpaid', '2026-11-02', '2026-11-16', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(42, 12, 'VV9263', 'Bakiman Jumari Napitupulu', 'PT Anggraini Laksmiwati (Persero) Tbk', '086102644502', 'Ki. Bahagia No. 775, Mataram 27987, Riau', 3000000, 1, 96388, 3223009, 0, 3223009, 'unpaid', '2026-12-02', '2026-12-16', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(43, 12, 'QKX808', 'Citra Farida', 'CV Mulyani Usamah Tbk', '082122315833', 'Jr. Kalimalang No. 790, Bandar Lampung 84553, Aceh', 24500000, 0, 1935288, 22564712, 11282356, 11282356, 'unpaid', '2026-10-30', '2026-11-13', '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(44, 12, 'IMY566', 'Eka Tantri Yulianti', 'PJ Maryati Sihombing (Persero) Tbk', '088417751811', 'Ds. Ters. Jakarta No. 625, Payakumbuh 83589, NTT', 9750000, 0, 921644, 8828356, 4414178, 4414178, 'unpaid', '2026-12-10', '2026-12-24', '2026-12-12 09:48:41', '2026-12-12 09:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `invoice_items`
--

CREATE TABLE `invoice_items` (
  `id` bigint UNSIGNED NOT NULL,
  `invoice_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `quantity` int UNSIGNED NOT NULL,
  `amount` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `invoice_items`
--

INSERT INTO `invoice_items` (`id`, `invoice_id`, `name`, `unit`, `price`, `quantity`, `amount`, `created_at`, `updated_at`) VALUES
(1, 1, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(2, 1, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(3, 1, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(4, 1, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(5, 2, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(6, 2, 'Landing Page', 'Project', 1500000, 3, 4500000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(7, 2, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(8, 2, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(9, 3, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(10, 3, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(11, 3, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(12, 3, 'Landing Page', 'Project', 1500000, 3, 4500000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(13, 4, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(14, 4, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(15, 4, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(16, 4, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(17, 5, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(18, 5, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(19, 5, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(20, 5, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(21, 5, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(22, 6, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(23, 6, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(24, 6, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(25, 6, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(26, 6, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(27, 7, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(28, 7, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(29, 7, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(30, 8, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(31, 8, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(32, 8, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(33, 9, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(34, 9, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(35, 9, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(36, 9, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(37, 9, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(38, 10, 'Website E-Commerce', 'Project', 8000000, 1, 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(39, 10, 'Website E-Commerce', 'Project', 8000000, 1, 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(40, 10, 'Landing Page', 'Project', 1500000, 3, 4500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(41, 10, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(42, 10, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(43, 11, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(44, 11, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(45, 12, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(46, 12, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(47, 12, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(48, 12, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(49, 13, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(50, 13, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(51, 13, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(52, 14, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(53, 14, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(54, 15, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(55, 15, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(56, 16, 'Jasa SEO', 'Bulan', 1000000, 1, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(57, 16, 'Jasa Pembuatan Website', 'Project', 3000000, 3, 9000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(58, 16, 'Instalasi Website', 'Project', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(59, 16, 'Jasa Pembuatan Website', 'Project', 3000000, 2, 6000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(60, 16, 'Jasa SEO', 'Bulan', 1000000, 2, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(61, 17, 'Jasa Desain UI/UX', 'Project', 2000000, 2, 4000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(62, 17, 'Jasa SEO', 'Bulan', 1000000, 3, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(63, 17, 'Jasa SEO', 'Bulan', 1000000, 2, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(64, 18, 'Jasa Desain UI/UX', 'Project', 2000000, 1, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(65, 19, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(66, 19, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(67, 19, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(68, 20, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(69, 20, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(70, 21, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(71, 21, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(72, 21, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(73, 21, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(74, 21, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(75, 22, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(76, 23, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(77, 24, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(78, 25, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(79, 26, 'Jasa Pembuatan Website', 'Project', 3000000, 1, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(80, 26, 'Jasa Desain UI/UX', 'Project', 2000000, 1, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(81, 27, 'Instalasi Website', 'Project', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(82, 27, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(83, 27, 'Jasa SEO', 'Bulan', 1000000, 1, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(84, 28, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(85, 28, 'Jasa Desain UI/UX', 'Project', 2000000, 2, 4000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(86, 28, 'Jasa Pembuatan Website', 'Project', 3000000, 2, 6000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(87, 29, 'Jasa SEO', 'Bulan', 1000000, 1, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(88, 30, 'Jasa Pembuatan Website', 'Project', 3000000, 3, 9000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(89, 30, 'Instalasi Website', 'Project', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(90, 30, 'Jasa Desain UI/UX', 'Project', 2000000, 1, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(91, 30, 'Jasa Desain UI/UX', 'Project', 2000000, 2, 4000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(92, 30, 'Jasa SEO', 'Bulan', 1000000, 2, 2000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(93, 31, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(94, 31, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(95, 32, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(96, 32, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(97, 32, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(98, 33, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(99, 33, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(100, 33, 'Website E-Commerce', 'Project', 8000000, 1, 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(101, 33, 'Website E-Commerce', 'Project', 8000000, 3, 24000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(102, 33, 'Website E-Commerce', 'Project', 8000000, 1, 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(103, 34, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(104, 34, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(105, 34, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(106, 34, 'Website E-Commerce', 'Project', 8000000, 2, 16000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(107, 35, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(108, 35, 'Domain dan Hosting', 'Tahun', 750000, 1, 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(109, 35, 'Website Company Profile', 'Project', 5000000, 2, 10000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(110, 35, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(111, 35, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(112, 36, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(113, 36, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(114, 36, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(115, 36, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(116, 36, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(117, 37, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(118, 37, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(119, 37, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(120, 37, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(121, 38, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(122, 38, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(123, 38, 'Maintenance Website', 'Bulan', 500000, 2, 1000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(124, 39, 'Landing Page', 'Project', 1500000, 3, 4500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(125, 39, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(126, 39, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(127, 39, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(128, 40, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(129, 40, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(130, 40, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(131, 40, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(132, 40, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(133, 41, 'Maintenance Website', 'Bulan', 500000, 1, 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(134, 42, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(135, 43, 'Website Company Profile', 'Project', 5000000, 1, 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(136, 43, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(137, 43, 'Website Company Profile', 'Project', 5000000, 3, 15000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(138, 43, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(139, 44, 'Domain dan Hosting', 'Tahun', 750000, 3, 2250000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(140, 44, 'Landing Page', 'Project', 1500000, 1, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(141, 44, 'Landing Page', 'Project', 1500000, 2, 3000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(142, 44, 'Domain dan Hosting', 'Tahun', 750000, 2, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(143, 44, 'Maintenance Website', 'Bulan', 500000, 3, 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41');

-- --------------------------------------------------------

--
-- Table structure for table `jobs`
--

CREATE TABLE `jobs` (
  `id` bigint UNSIGNED NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint UNSIGNED NOT NULL,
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
(4, '2026_12_08_142605_create_products_table', 1),
(5, '2026_12_08_143632_create_invoices_table', 1),
(6, '2026_12_08_144034_create_invoice_items_table', 1);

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
-- Table structure for table `products`
--

CREATE TABLE `products` (
  `id` bigint UNSIGNED NOT NULL,
  `user_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` int UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `products`
--

INSERT INTO `products` (`id`, `user_id`, `name`, `unit`, `price`, `created_at`, `updated_at`) VALUES
(1, 2, 'Landing Page', 'Project', 1500000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(2, 2, 'Website Company Profile', 'Project', 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(3, 2, 'Website E-Commerce', 'Project', 8000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(4, 3, 'Website Company Profile', 'Project', 5000000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(5, 3, 'Maintenance Website', 'Bulan', 500000, '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(6, 4, 'Maintenance Website', 'Bulan', 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(7, 4, 'Landing Page', 'Project', 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(8, 4, 'Website E-Commerce', 'Project', 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(9, 4, 'Domain dan Hosting', 'Tahun', 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(10, 5, 'Landing Page', 'Project', 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(11, 5, 'Domain dan Hosting', 'Tahun', 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(12, 5, 'Website E-Commerce', 'Project', 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(13, 5, 'Maintenance Website', 'Bulan', 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(14, 7, 'Domain dan Hosting', 'Tahun', 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(15, 8, 'Website Company Profile', 'Project', 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(16, 10, 'Website E-Commerce', 'Project', 8000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(17, 10, 'Domain dan Hosting', 'Tahun', 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(18, 10, 'Website Company Profile', 'Project', 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(19, 11, 'Maintenance Website', 'Bulan', 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(20, 12, 'Website Company Profile', 'Project', 5000000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(21, 12, 'Maintenance Website', 'Bulan', 500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(22, 12, 'Landing Page', 'Project', 1500000, '2026-12-12 09:48:41', '2026-12-12 09:48:41'),
(23, 12, 'Domain dan Hosting', 'Tahun', 750000, '2026-12-12 09:48:41', '2026-12-12 09:48:41');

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
('oL2mzH8X5W3HPpgCEPIl8dlGNsh6JZghpblEiiHW', 2, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/159.0.0.0 Safari/537.36 Edg/159.0.0.0', 'eyJfdG9rZW4iOiJ5ekU3MzdFVkk5QTRET0pPa1pjWHZGYW5XV0ZmRERIVmNmdDlwZFV4IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9wcmV2aWV3XC9KVUc3OTkiLCJyb3V0ZSI6ImxhbmRpbmctcGFnZS5pbnZvaWNlLnByZXZpZXcifSwiX2ZsYXNoIjp7Im9sZCI6W10sIm5ldyI6W119LCJ1cmwiOnsiaW50ZW5kZWQiOiJodHRwOlwvXC8xMjcuMC4wLjE6ODAwMFwvZGFzaGJvYXJkXC9pbnZvaWNlIn0sImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjoyLCJwYXNzd29yZF9oYXNoX3dlYiI6Ijc0MzNlN2QwZTIyNTRiNGI1MDAwMzRjYjJiOWNjZGU0MjY1MWUxZWFhYThkZTRkMDFhMmZiZDQzOGVhYzUxOTgifQ==', 1797094145);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `company` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('user','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'user',
  `payment_account_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_account_holder` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_account_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `name`, `company`, `email`, `phone`, `password`, `role`, `payment_account_name`, `payment_account_holder`, `payment_account_number`, `created_at`, `updated_at`) VALUES
(1, 'Admin Test', 'Fa Saptono Habibi (Persero) Tbk', 'admin@gmail.com', '083193500218', '$2y$12$At17Xz5KP/0heGh5PsCvZu9..KkzeWTsx9bBqMMd1bhBIrR60C9Mi', 'admin', 'Argono Situmorang', 'BNI', '592298509247', '2026-12-12 09:48:38', '2026-12-12 09:48:38'),
(2, 'User Test', 'PT Handayani Uwais', 'user@gmail.com', '087034710487', '$2y$12$aat8Ilc9LmNtdM8UzbDqp.nVFVSfoAzioHWPpl74Rn3YnJdoByND.', 'user', 'Zulfa Prastuti', 'BCA', '139560350308', '2026-12-12 09:48:39', '2026-12-12 09:48:39'),
(3, 'Lukita Unggul Wibowo M.Farm', 'PJ Yolanda Nuraini', 'user1@example.com', '087552014911', '$2y$12$XyowQNCcnyOPxMCba1tigOQo2sIab6hbhgRl.C43rtecWFeTES1WO', 'user', 'Lukita Unggul Wibowo M.Farm', 'Mandiri', '472282829058', '2026-12-12 09:48:39', '2026-12-12 09:48:39'),
(4, 'Jail Hari Uwais', 'Yayasan Utama Hassanah (Persero) Tbk', 'user2@example.com', '084373434771', '$2y$12$3bclRMrxy0eWsYqRfBaqs.lYaRqySJFlGyhgFiwwtcQTNm4Q8geHe', 'user', 'Jail Hari Uwais', 'BNI', '615896635190', '2026-12-12 09:48:39', '2026-12-12 09:48:39'),
(5, 'Zelda Pratiwi M.M.', 'CV Gunarto Winarsih', 'user3@example.com', '080754399877', '$2y$12$h9BhkHTpY8yvKOG5oCgpwusN0aRaK9083SwKpHqnCy1urzb2UABo2', 'user', 'Zelda Pratiwi M.M.', 'BCA', '258640915592', '2026-12-12 09:48:39', '2026-12-12 09:48:39'),
(6, 'Zalindra Ida Yuniar S.IP', 'CV Palastri', 'user4@example.com', '080113311304', '$2y$12$Tdh49vEmSzL7CU8weERytew7b9DLzujvbiPQpqYE/7LShKk0yadUC', 'user', 'Zalindra Ida Yuniar S.IP', 'BRI', '642318394570', '2026-12-12 09:48:39', '2026-12-12 09:48:39'),
(7, 'Maida Yuniar', 'PT Hasanah', 'user5@example.com', '080825742955', '$2y$12$gbKU0A0O5WxjCbbJ/0OG/u5c6MEWrfptmb2eRYSZ4vVM0rTwad6gm', 'user', 'Maida Yuniar', 'BNI', '569447950316', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(8, 'Elisa Halimah', 'CV Ramadan', 'user6@example.com', '082350297665', '$2y$12$hsGsezzP3hT/l9534ZhpUesYjegrfZinGjx0Zf8rgIhlgtSbPXInu', 'user', 'Elisa Halimah', 'BCA', '969106822395', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(9, 'Darijan Cakrabirawa Marpaung S.T.', 'PD Pratiwi', 'user7@example.com', '087720967597', '$2y$12$djn9X9/EzKl/dWAOzFZaYu6TTMNcYjt2TZKV5WtYPRAgjKCPPjXPG', 'user', 'Darijan Cakrabirawa Marpaung S.T.', 'BCA', '879618694487', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(10, 'Xanana Ardianto', 'PT Saragih Tbk', 'user8@example.com', '089230369580', '$2y$12$sPoQZpdkArPnhY2lThDl1Oj.cBLvuIy8imi7.PSPhmo5SaKg.aPM6', 'user', 'Xanana Ardianto', 'BNI', '364229596064', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(11, 'Ida Safitri', 'PJ Mayasari Purnawati', 'user9@example.com', '088449730940', '$2y$12$8ZYz4u2rxs9Y/wajfXmZ.un1c/8K2jMeRAsHzvE8XOEyu.5Y5cXve', 'user', 'Ida Safitri', 'BSI', '717895576913', '2026-12-12 09:48:40', '2026-12-12 09:48:40'),
(12, 'Padma Yuliarti', 'PT Usada', 'user10@example.com', '083839386687', '$2y$12$3ZtnR6Yq99mCTYqXx8o4nuiozRBA.h06YkujB2ibiPAMqjNIyhlp6', 'user', 'Padma Yuliarti', 'BNI', '413947844216', '2026-12-12 09:48:40', '2026-12-12 09:48:40');

--
-- Indexes for dumped tables
--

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
-- Indexes for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  ADD KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`);

--
-- Indexes for table `invoices`
--
ALTER TABLE `invoices`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  ADD KEY `invoices_user_id_foreign` (`user_id`);

--
-- Indexes for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD PRIMARY KEY (`id`),
  ADD KEY `invoice_items_invoice_id_foreign` (`invoice_id`);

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
-- Indexes for table `password_reset_tokens`
--
ALTER TABLE `password_reset_tokens`
  ADD PRIMARY KEY (`email`);

--
-- Indexes for table `products`
--
ALTER TABLE `products`
  ADD PRIMARY KEY (`id`),
  ADD KEY `products_user_id_foreign` (`user_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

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
-- AUTO_INCREMENT for table `failed_jobs`
--
ALTER TABLE `failed_jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `invoices`
--
ALTER TABLE `invoices`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=45;

--
-- AUTO_INCREMENT for table `invoice_items`
--
ALTER TABLE `invoice_items`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=144;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `products`
--
ALTER TABLE `products`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=24;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `invoices`
--
ALTER TABLE `invoices`
  ADD CONSTRAINT `invoices_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `invoice_items`
--
ALTER TABLE `invoice_items`
  ADD CONSTRAINT `invoice_items_invoice_id_foreign` FOREIGN KEY (`invoice_id`) REFERENCES `invoices` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `products`
--
ALTER TABLE `products`
  ADD CONSTRAINT `products_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
