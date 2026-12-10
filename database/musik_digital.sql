-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: 127.0.0.1
-- Generation Time: Dec 09, 2026 at 01:44 AM
-- Server version: 8.0.30
-- PHP Version: 8.2.21

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `musik_digital`
--

-- --------------------------------------------------------

--
-- Table structure for table `admin`
--

CREATE TABLE `admin` (
  `admin_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `admin`
--

INSERT INTO `admin` (`admin_id`, `name`, `username`, `email`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Admin Svara', 'admin', 'admin@svara.test', NULL, NULL, '$2y$12$5XRUKLxDh.9svpqrzy4ST..SmY3vdbm.xHwCTFDeWUenK.5ehUrka', 'HHimT27KZehZhuAijuJipuF2ePXpaTs9uaJmBZKBKaxJw7JcXDUnnbIr7Tj5', '2026-10-27 07:04:54', '2026-10-27 07:04:54');

-- --------------------------------------------------------

--
-- Table structure for table `comments`
--

CREATE TABLE `comments` (
  `comment_id` bigint UNSIGNED NOT NULL,
  `pendengar_id` bigint UNSIGNED NOT NULL,
  `song_id` bigint UNSIGNED NOT NULL,
  `content` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `comments`
--

INSERT INTO `comments` (`comment_id`, `pendengar_id`, `song_id`, `content`, `is_approved`, `created_at`, `updated_at`) VALUES
(18, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 16:39:52', '2026-11-01 16:39:52'),
(22, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 16:40:29', '2026-11-01 16:40:29'),
(26, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 16:43:40', '2026-11-01 16:43:40'),
(30, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 16:44:37', '2026-11-01 16:44:37'),
(34, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 16:53:36', '2026-11-01 16:53:36'),
(38, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 17:14:24', '2026-11-01 17:14:24'),
(42, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(45, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-12-02 23:45:52', '2026-12-02 23:45:52'),
(49, 8, 17, 'Karya ini sangat luar biasa dan indah sekali!', 1, '2026-12-02 23:53:51', '2026-12-02 23:53:51');

-- --------------------------------------------------------

--
-- Table structure for table `license_transactions`
--

CREATE TABLE `license_transactions` (
  `license_id` bigint UNSIGNED NOT NULL,
  `musisi_id` bigint UNSIGNED NOT NULL,
  `transaction_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `song_id` bigint UNSIGNED NOT NULL,
  `agreement_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'publication_license',
  `license_status` enum('submitted','under_review','approved','rejected','revision_required') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'submitted',
  `agreed_at` timestamp NULL DEFAULT NULL,
  `admin_notes` text COLLATE utf8mb4_unicode_ci,
  `admin_id` bigint UNSIGNED DEFAULT NULL,
  `reviewed_at` timestamp NULL DEFAULT NULL,
  `issued_at` timestamp NULL DEFAULT NULL,
  `certificate_number` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `certificate_pdf_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `license_transactions`
--

INSERT INTO `license_transactions` (`license_id`, `musisi_id`, `transaction_number`, `song_id`, `agreement_type`, `license_status`, `agreed_at`, `admin_notes`, `admin_id`, `reviewed_at`, `issued_at`, `certificate_number`, `certificate_pdf_path`, `created_at`, `updated_at`) VALUES
(1, 1, 'TXN-20261027-XOYKL', 1, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:37:16', '2026-10-13 07:04:56', 'CERT-20261027-5OYXZ', NULL, '2026-10-27 07:04:56', '2026-10-27 07:37:16'),
(2, 2, 'TXN-20261027-3NJ9Y', 2, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak worrt', 1, '2026-10-27 07:37:34', '2026-09-28 07:04:56', 'CERT-20261027-YGMC4', NULL, '2026-10-27 07:04:56', '2026-10-27 07:37:34'),
(3, 3, 'TXN-20261027-9JKEN', 3, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'ridak wort it', 1, '2026-10-27 07:38:02', '2026-10-08 07:04:56', 'CERT-20261027-2JJ8E', NULL, '2026-10-27 07:04:56', '2026-10-27 07:38:02'),
(4, 4, 'TXN-20261027-MRFIC', 4, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:39:27', '2026-10-18 07:04:56', 'CERT-20261027-M7FXT', NULL, '2026-10-27 07:04:56', '2026-10-27 07:39:27'),
(5, 5, 'TXN-20261027-KIDQY', 5, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:39:16', '2026-10-24 07:04:56', 'CERT-20261027-1TVOQ', NULL, '2026-10-27 07:04:56', '2026-10-27 07:39:16'),
(6, 1, 'TXN-20261027-UOD9I', 6, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:39:39', '2026-10-11 07:04:56', 'CERT-20261027-UQEOH', NULL, '2026-10-27 07:04:56', '2026-10-27 07:39:39'),
(7, 2, 'TXN-20261027-BG5QG', 7, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:39:53', '2026-10-26 07:04:56', 'CERT-20261027-UG5RE', NULL, '2026-10-27 07:04:56', '2026-10-27 07:39:53'),
(8, 3, 'TXN-20261027-SNCWO', 8, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:40:03', '2026-10-05 07:04:56', 'CERT-20261027-ETIOE', NULL, '2026-10-27 07:04:56', '2026-10-27 07:40:03'),
(9, 4, 'TXN-20261027-QYEEQ', 9, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:40:11', '2026-10-27 07:18:52', 'CERT-20261027-JGHAY', 'certificates/CERT-20261027-JGHAY.pdf', '2026-10-27 07:04:56', '2026-10-27 07:40:11'),
(10, 5, 'TXN-20261027-JLGRU', 10, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wprt it', 1, '2026-10-27 07:35:17', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:35:17'),
(11, 1, 'TXN-20261027-JQDN7', 11, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tifsk wort it', 1, '2026-10-27 07:35:34', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:35:34'),
(12, 2, 'TXN-20261027-RBHU7', 12, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'Informasi kepemilikan karya belum lengkap. Mohon sertakan bukti kepemilikan yang valid.', 1, '2026-10-22 07:04:56', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(13, 3, 'TXN-20261027-HXECT', 13, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'Informasi kepemilikan karya belum lengkap. Mohon sertakan bukti kepemilikan yang valid.', 1, '2026-10-17 07:04:56', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(14, 4, 'TXN-20261027-R8C4W', 14, 'publication_license', 'rejected', '2026-10-27 07:04:56', 'tidak wort it', 1, '2026-10-27 07:40:21', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:40:21'),
(15, 5, 'TXN-20261027-L6EKL', 15, 'publication_license', 'revision_required', '2026-10-27 07:04:56', 'Harap perbaiki informasi pencipta lagu dan sertakan nomor ISRC jika tersedia.', 1, '2026-10-23 07:04:56', NULL, NULL, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(16, 1, 'TXN-20261027-FYJT7', 16, 'publication_license', 'rejected', '2026-10-27 07:18:52', 'tidak wort', 1, '2026-10-27 07:36:55', NULL, NULL, NULL, '2026-10-27 07:18:52', '2026-10-27 07:36:55'),
(17, 1, 'TXN-20261027-JDBNO', 17, 'publication_license', 'approved', '2026-10-27 07:47:36', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:38:40', '2026-11-01 16:38:40', 'CERT-20261101-WO5SW', 'certificates/CERT-20261101-WO5SW.pdf', '2026-10-27 07:47:36', '2026-11-01 16:38:40'),
(18, 1, 'TXN-20261027-BPFPF', 18, 'publication_license', 'approved', '2026-10-27 07:47:39', 'wah bagus banget', 1, '2026-10-27 07:48:29', '2026-10-27 07:48:29', 'CERT-20261027-IWI8U', 'certificates/CERT-20261027-IWI8U.pdf', '2026-10-27 07:47:39', '2026-10-27 07:48:29'),
(19, 1, 'TXN-20261101-5KPSX', 19, 'publication_license', 'approved', '2026-11-01 16:39:52', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:40:08', '2026-11-01 16:40:08', 'CERT-20261101-JL92E', 'certificates/CERT-20261101-JL92E.pdf', '2026-11-01 16:39:52', '2026-11-01 16:40:08'),
(20, 1, 'TXN-20261101-WOZVN', 20, 'publication_license', 'approved', '2026-11-01 16:40:08', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:40:29', '2026-11-01 16:40:29', 'CERT-20261101-SWE80', 'certificates/CERT-20261101-SWE80.pdf', '2026-11-01 16:40:08', '2026-11-01 16:40:29'),
(21, 1, 'TXN-20261101-1M2AP', 21, 'publication_license', 'approved', '2026-11-01 16:40:29', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:43:41', '2026-11-01 16:43:41', 'CERT-20261101-NWZGT', 'certificates/CERT-20261101-NWZGT.pdf', '2026-11-01 16:40:29', '2026-11-01 16:43:41'),
(22, 1, 'TXN-20261101-USSUW', 22, 'publication_license', 'approved', '2026-11-01 16:40:29', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:44:38', '2026-11-01 16:44:38', 'CERT-20261101-RX1GP', 'certificates/CERT-20261101-RX1GP.pdf', '2026-11-01 16:40:29', '2026-11-01 16:44:38'),
(23, 1, 'TXN-20261101-ROEH6', 23, 'publication_license', 'approved', '2026-11-01 16:43:39', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 16:53:37', '2026-11-01 16:53:37', 'CERT-20261101-X9IJX', 'certificates/CERT-20261101-X9IJX.pdf', '2026-11-01 16:43:39', '2026-11-01 16:53:37'),
(24, 1, 'TXN-20261101-DRHFZ', 24, 'publication_license', 'approved', '2026-11-01 16:43:41', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-11-01 17:14:25', '2026-11-01 17:14:25', 'CERT-20261102-2I2QL', 'certificates/CERT-20261102-2I2QL.pdf', '2026-11-01 16:43:41', '2026-11-01 17:14:25'),
(25, 1, 'TXN-20261101-F5L3K', 25, 'publication_license', 'approved', '2026-11-01 16:44:37', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-12-02 23:45:53', '2026-12-02 23:45:53', 'CERT-20261203-FETRE', 'certificates/CERT-20261203-FETRE.pdf', '2026-11-01 16:44:37', '2026-12-02 23:45:53'),
(26, 1, 'TXN-20261101-MQVVS', 26, 'publication_license', 'approved', '2026-11-01 16:44:38', 'Karya memenuhi standar kurasi platform Svara.', 1, '2026-12-02 23:53:53', '2026-12-02 23:53:53', 'CERT-20261203-SOPMD', 'certificates/CERT-20261203-SOPMD.pdf', '2026-11-01 16:44:38', '2026-12-02 23:53:53'),
(27, 1, 'TXN-20261101-LU94Q', 27, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-17 16:46:36', '2026-10-17 16:46:36', 'CERT-20261101-OVXD7', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(28, 2, 'TXN-20261101-AABVJ', 28, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-29 16:46:36', '2026-10-29 16:46:36', 'CERT-20261101-C0MLX', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(29, 3, 'TXN-20261101-G2TWI', 29, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-12 16:46:36', '2026-10-12 16:46:36', 'CERT-20261101-LHBET', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(30, 4, 'TXN-20261101-PNKOK', 30, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-17 16:46:36', '2026-10-17 16:46:36', 'CERT-20261101-WLDNU', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(31, 5, 'TXN-20261101-BKJXJ', 31, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-23 16:46:36', '2026-10-23 16:46:36', 'CERT-20261101-KV7EM', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(32, 1, 'TXN-20261101-FVFVO', 32, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-15 16:46:36', '2026-10-15 16:46:36', 'CERT-20261101-83CVT', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(33, 2, 'TXN-20261101-3JT9X', 33, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-04 16:46:36', '2026-10-04 16:46:36', 'CERT-20261101-QTEUX', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(34, 3, 'TXN-20261101-XDD45', 34, 'publication_license', 'approved', '2026-11-01 16:46:36', 'Lagu memenuhi standar kualitas platform Svara.', 1, '2026-10-06 16:46:36', '2026-10-06 16:46:36', 'CERT-20261101-WRNTD', NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(35, 4, 'TXN-20261101-MCYYN', 35, 'publication_license', 'submitted', '2026-11-01 16:46:36', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(36, 5, 'TXN-20261101-CHHYY', 36, 'publication_license', 'submitted', '2026-11-01 16:46:36', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(37, 1, 'TXN-20261101-DTXQH', 37, 'publication_license', 'submitted', '2026-11-01 16:46:36', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(38, 2, 'TXN-20261101-QCVMW', 38, 'publication_license', 'rejected', '2026-11-01 16:46:36', 'Informasi kepemilikan karya belum lengkap. Mohon sertakan bukti kepemilikan yang valid.', 1, '2026-10-23 16:46:36', NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(39, 3, 'TXN-20261101-OPWP6', 39, 'publication_license', 'rejected', '2026-11-01 16:46:36', 'Metadata lagu tidak sesuai standar platform. File audio memerlukan kualitas minimum 128kbps.', 1, '2026-10-23 16:46:36', NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(40, 4, 'TXN-20261101-6IDAG', 40, 'publication_license', 'revision_required', '2026-11-01 16:46:36', 'Harap perbaiki informasi pencipta lagu dan sertakan nomor ISRC jika tersedia.', 1, '2026-10-27 16:46:36', NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(41, 5, 'TXN-20261101-RTI3P', 41, 'publication_license', 'revision_required', '2026-11-01 16:46:36', 'Harap perbaiki informasi pencipta lagu dan sertakan nomor ISRC jika tersedia.', 1, '2026-10-27 16:46:36', NULL, NULL, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(42, 1, 'TXN-20261101-FSQIQ', 42, 'publication_license', 'submitted', '2026-11-01 16:53:36', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 16:53:36', '2026-11-01 16:53:36'),
(43, 1, 'TXN-20261101-DFTZ4', 43, 'publication_license', 'submitted', '2026-11-01 16:53:37', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 16:53:37', '2026-11-01 16:53:37'),
(44, 1, 'TXN-20261102-J7CM0', 44, 'publication_license', 'submitted', '2026-11-01 17:14:23', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 17:14:23', '2026-11-01 17:14:23'),
(45, 1, 'TXN-20261102-LS0UN', 45, 'publication_license', 'submitted', '2026-11-01 17:14:24', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 17:14:24', '2026-11-01 17:14:24'),
(46, 1, 'TXN-20261102-STQ69', 46, 'publication_license', 'submitted', '2026-11-01 17:15:23', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(47, 20, 'TXN-20261122-OD1KR', 47, 'publication_license', 'approved', '2026-11-22 02:34:16', 'wah bagus banget saya setuju lanjutkan', 1, '2026-11-22 02:37:03', '2026-11-22 02:37:03', 'CERT-20261122-I8RZF', 'certificates/CERT-20261122-I8RZF.pdf', '2026-11-22 02:34:16', '2026-11-22 02:37:03'),
(48, 20, 'TXN-20261122-ZFVCX', 48, 'publication_license', 'submitted', '2026-11-22 02:45:28', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-22 02:45:28', '2026-11-22 02:45:28'),
(49, 20, 'TXN-20261122-X8PXH', 49, 'publication_license', 'submitted', '2026-11-22 02:48:56', NULL, NULL, NULL, NULL, NULL, NULL, '2026-11-22 02:48:56', '2026-11-22 02:48:56'),
(50, 1, 'TXN-20261203-RXIRJ', 50, 'publication_license', 'submitted', '2026-12-02 23:45:51', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:45:51', '2026-12-02 23:45:51'),
(51, 1, 'TXN-20261203-N4DUZ', 51, 'publication_license', 'submitted', '2026-12-02 23:45:53', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:45:53', '2026-12-02 23:45:53'),
(52, 1, 'TXN-20261203-UGSTV', 52, 'publication_license', 'submitted', '2026-12-02 23:53:51', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:53:51', '2026-12-02 23:53:51'),
(53, 1, 'TXN-20261203-AB2JN', 53, 'publication_license', 'submitted', '2026-12-02 23:53:53', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-02 23:53:53', '2026-12-02 23:53:53'),
(54, 26, 'TXN-20261208-SRZXJ', 54, 'publication_license', 'submitted', '2026-12-08 02:15:16', NULL, NULL, NULL, NULL, NULL, NULL, '2026-12-08 02:15:16', '2026-12-08 02:15:16');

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
(4, '2024_01_01_100000_add_role_to_users_table', 1),
(5, '2024_01_01_100001_create_musician_profiles_table', 1),
(6, '2024_01_01_100002_create_songs_table', 1),
(7, '2024_01_01_100003_create_license_transactions_table', 1),
(8, '2024_01_01_100004_create_song_reviews_table', 1),
(9, '2024_01_01_100005_create_publication_certificates_table', 1),
(10, '2024_01_01_100006_create_ratings_table', 1),
(11, '2024_01_01_100007_create_comments_table', 1),
(12, '2024_01_01_200000_update_users_comments_ratings_for_multi_role', 2),
(13, '2026_12_03_000001_refactor_schema_to_match_erd', 3),
(14, '2026_12_07_000001_split_users_into_admin_musisi_pendengar', 4);

-- --------------------------------------------------------

--
-- Table structure for table `musisi`
--

CREATE TABLE `musisi` (
  `musisi_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stage_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `bio` text COLLATE utf8mb4_unicode_ci,
  `contact_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `social_links` text COLLATE utf8mb4_unicode_ci,
  `location` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `musisi`
--

INSERT INTO `musisi` (`musisi_id`, `name`, `stage_name`, `username`, `email`, `bio`, `contact_number`, `social_links`, `location`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(1, 'Arjuna Pratama', 'Arjuna Pratama', 'arjuna', 'arjuna@svara.test', 'Musisi indie folk asal Jakarta. Terinspirasi dari alam dan kehidupan sehari-hari.', NULL, NULL, 'Jakarta', 'avatars/008bb5e1-62fd-449b-9c7c-3449839f9f52.png', NULL, '$2y$04$tU7DHfUCVEPyT8K0iiErDuYzSwTFT8nkLFJ8ewoLQxvh.Z/bSf8iu', NULL, '2026-10-27 07:04:54', '2026-11-01 16:39:52'),
(2, 'Dewi Kusuma', 'Dewi Kusuma', 'dewi', 'dewi@svara.test', 'Singer-songwriter dengan sentuhan akustik dan jazz. Berkarya sejak 2018.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$12$b/96s04tMr2q4sPxEcueWeQJ/Af5h3XiJcU6d9w7mFn9PWji/BDPi', NULL, '2026-10-27 07:04:55', '2026-10-27 07:04:55'),
(3, 'Reza Mahendra', 'Reza Mahendra', 'reza', 'reza@svara.test', 'Musisi elektronik dan jazz fusion. Menggabungkan teknologi dan tradisi.', NULL, NULL, 'Surabaya', NULL, NULL, '$2y$12$CDKWw9exzBwFGtFnZZC.ZOh8FXd1VJr4Jl0R.jCQbbnrbPQe7sUkC', NULL, '2026-10-27 07:04:55', '2026-10-27 07:04:55'),
(4, 'Sari Indah', 'Sari Indah', 'sari', 'sari@svara.test', 'Penyanyi indie dengan lirik puitis dan melodi yang menyentuh hati.', NULL, NULL, 'Yogyakarta', NULL, NULL, '$2y$12$XtAiTDFFC9ngB2E5d.pMqe/T3rPda78y7zG.AVfDvT0HkuDLZXuBm', NULL, '2026-10-27 07:04:55', '2026-10-27 07:04:55'),
(5, 'Bimo Wicaksono', 'Bimo Wicaksono', 'bimo', 'bimo@svara.test', 'Musisi R&B dan folk dengan pengaruh musik tradisional Sumatera.', NULL, NULL, 'Medan', NULL, NULL, '$2y$12$annYWXijgYT0IdNUeyHcBulP2y.qfi02YTzBp8yReKQLj8YJPFh/O', NULL, '2026-10-27 07:04:55', '2026-10-27 07:04:55'),
(6, 'Test Musisi', 'Test Musisi', 'newmusician_7137', 'newmusician_7137@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$mkk4JS8hvgNTbl9qln636eJK4SIycuNh/upT0cgOVzkgv/NAlNpZy', NULL, '2026-10-27 07:18:46', '2026-10-27 07:18:46'),
(7, 'Citra Kirana', 'Citra & The Band', 'musisi_2074', 'musisi_2074@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$JdJUj4ZhlZb1uclhOqpeke3WryIjN90f1Xu4X5AXds2hSGYaMj0zS', NULL, '2026-11-01 16:39:51', '2026-11-01 16:39:51'),
(8, 'Test Musisi', 'Test Band', 'testmusisi_513', 'newmusician_8903@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$YtrLTfVmilEKH/jAvY2NluFb6oqXS/qdtTI3ZLGumZX0uBjKzAePK', NULL, '2026-11-01 16:40:08', '2026-11-01 16:40:08'),
(9, 'Citra Kirana', 'Citra & The Band', 'musisi_1171', 'musisi_1171@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$G08OO3.rwQou1RXWPPKbde.Dn5jYFvNfp0e3aPnpwre2PQKmivNNG', NULL, '2026-11-01 16:40:29', '2026-11-01 16:40:29'),
(10, 'Test Musisi', 'Test Band', 'testmusisi_813', 'newmusician_6181@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$npf5/k4tPXfsSnLkZDaFDO1A.bEzNC0Y8MrWyd/p9uTnlcFe5NIIS', NULL, '2026-11-01 16:40:29', '2026-11-01 16:40:29'),
(11, 'Citra Kirana', 'Citra & The Band', 'musisi_4211', 'musisi_4211@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$nWzclicWeaWb3Y1GP2adk.tlAXc1jXpL9TR/U3FGP2yrEGDbS/f2i', NULL, '2026-11-01 16:43:39', '2026-11-01 16:43:39'),
(12, 'Test Musisi', 'Test Band', 'testmusisi_652', 'newmusician_8163@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$ZVLGYJw3cMDrnUoIu9qeAObXVDWHGr94sTenWK2ZeKERzoV1vZFoq', NULL, '2026-11-01 16:43:40', '2026-11-01 16:43:40'),
(13, 'Citra Kirana', 'Citra & The Band', 'musisi_7428', 'musisi_7428@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$IXuXw20olvmar6fraBjsoOxBaiyjvumKUkaeF.NGTJvi1GuXWYdpC', NULL, '2026-11-01 16:44:37', '2026-11-01 16:44:37'),
(14, 'Test Musisi', 'Test Band', 'testmusisi_357', 'newmusician_4176@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$f2sipv4pbqpVGki.3HBkieDSjTF3eRTpBWvXLhcHBhENoIv3oOqmK', NULL, '2026-11-01 16:44:38', '2026-11-01 16:44:38'),
(15, 'Citra Kirana', 'Citra & The Band', 'musisi_7989', 'musisi_7989@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$9R6WPa3h/BQJseZz9Jg1VuxaVYz9QdKmum/ECsFp2iZKKIP9Wp4UC', NULL, '2026-11-01 16:53:35', '2026-11-01 16:53:35'),
(16, 'Test Musisi', 'Test Band', 'testmusisi_953', 'newmusician_7507@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$vpjG3lhmME4uv54Imd1KJuXp5/aC1WejANJjuQ54Cro88vTgU2eHi', NULL, '2026-11-01 16:53:36', '2026-11-01 16:53:36'),
(17, 'Citra Kirana', 'Citra & The Band', 'musisi_2645', 'musisi_2645@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$Qc3xRRCLl9I4ChCuErQKdOwpv.akKaKdmAPAMYCC5/K2Gkzj9Qe2u', NULL, '2026-11-01 17:14:23', '2026-11-01 17:14:23'),
(18, 'Test Musisi', 'Test Band', 'testmusisi_716', 'newmusician_8745@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$kwQOiq705Y1l2/04ObnQFurlW8RZXA6whecrymfKF3PMB5DQl6LGa', NULL, '2026-11-01 17:14:24', '2026-11-01 17:14:24'),
(19, 'Citra Kirana', 'Citra & The Band', 'musisi_4242', 'musisi_4242@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$.zz6XgWrHlfXPZ5E7U6ym.hSNLEzWuayIVhfz5VQiOzmjlzhy28Oq', NULL, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(20, 'farhan febrian', 'Hansohe', 'hansohe_3', 'hansohe3@gmail.com', NULL, NULL, NULL, 'Jakarta', 'avatars/H4Isifrn3HMkC33oYOv8dxP2b3fDak6cS1rMvssL.png', NULL, '$2y$12$ohRVP/e8CeeU.yZiP3ilx.4WX0kbxwOUQmGLNLFFN.HQrIvogUmny', NULL, '2026-11-22 02:30:55', '2026-11-22 02:30:55'),
(21, 'Citra Kirana', 'Citra & The Band', 'musisi_2576', 'musisi_2576@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$/7G/jCkpSaFYFAhhcgdJbOGDNkZIR4Tp6O8ZWMPf7tgxacSofr6rS', NULL, '2026-12-02 23:45:49', '2026-12-02 23:45:49'),
(22, 'Test Musisi', 'Test Band', 'testmusisi_141', 'newmusician_4509@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$kc6HCvTq.83t65A9qJBb4e76lVhTDq2jg5Ij7k.kIJUgZUmtBtcPi', NULL, '2026-12-02 23:45:53', '2026-12-02 23:45:53'),
(23, 'Citra Kirana', 'Citra & The Band', 'musisi_5317', 'musisi_5317@example.com', 'Pencipta lagu indie akustik.', NULL, NULL, 'Bandung', NULL, NULL, '$2y$04$qXILXRY1lLH13ZsvRN8bZeJ7UhErE388TO4vk.td1E/.vPCB5Bwd6', NULL, '2026-12-02 23:53:51', '2026-12-02 23:53:51'),
(24, 'Test Musisi', 'Test Band', 'testmusisi_397', 'newmusician_5643@example.com', NULL, NULL, NULL, NULL, NULL, NULL, '$2y$04$YiHHdJg9TGLEmkOdPt3BrOqv2X0ZrA7SXlcMXQpxr1Arzt6J5XbHu', NULL, '2026-12-02 23:53:53', '2026-12-02 23:53:53'),
(25, 'febrian', 'febi', 'febrian_1', 'febrian@gmail.com', NULL, NULL, NULL, 'jakarta', NULL, NULL, '$2y$12$WjeTQf3ZcL/xPQub4Dyliupf7fVPGV44ldhEPhWpgyIP60j03jcY6', NULL, '2026-12-05 06:23:06', '2026-12-05 06:23:06'),
(26, 'aldi', 'aldi', 'aldiaaa3', 'achmad2345@gmail.com', NULL, NULL, NULL, 'bandung', NULL, NULL, '$2y$12$vmm030Pzmy3IE/86ykjb0OnM9gJNUXNhffuJhZ2EBzGoV0XRuWteS', NULL, '2026-12-08 02:09:46', '2026-12-08 02:09:46');

-- --------------------------------------------------------

--
-- Table structure for table `pendengar`
--

CREATE TABLE `pendengar` (
  `pendengar_id` bigint UNSIGNED NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pendengar`
--

INSERT INTO `pendengar` (`pendengar_id`, `name`, `username`, `email`, `avatar`, `email_verified_at`, `password`, `remember_token`, `created_at`, `updated_at`) VALUES
(8, 'My Own Name', 'myownusername_894', 'visitor_1111@example.com', 'avatars/yp5KLOKbhYJaKOoENam0AL5rpz8riOahM1zq8nrz.png', NULL, '$2y$04$bvsgZif2PkWYR.hZLSdH1ebshM.AZLWSEjlBrNcpan5U2r.QMjZLC', NULL, '2026-11-01 16:39:51', '2026-12-02 23:53:52'),
(10, 'Fake Admin', 'fakeadmin_968', 'fake_admin_9002@example.com', NULL, NULL, '$2y$04$gAp0aUrr5uFITaNMm6Xol.GKa6edxzc48ZSPU5LK.S4zeGgM.uXtu', NULL, '2026-11-01 16:39:52', '2026-11-01 16:39:52'),
(12, 'Budi Pendengar', 'visitor_8290', 'visitor_8290@example.com', NULL, NULL, '$2y$04$5kyTQmlnzJbnr4eEcPEv..64zuRi5dC3dYbY9pd3KDkCS2xr7Vq.O', NULL, '2026-11-01 16:40:29', '2026-11-01 16:40:29'),
(14, 'Fake Admin', 'fakeadmin_463', 'fake_admin_6299@example.com', NULL, NULL, '$2y$04$39dLa6Yint.7.Zf8Sgu/au9slqowcSJiYsR1AXU5d8a1TeYsPxe7e', NULL, '2026-11-01 16:40:29', '2026-11-01 16:40:29'),
(16, 'Budi Penikmat Musik', 'budipendengar', 'budi@svara.test', 'avatars/6uMk1zuYC3Zutk1InP8Vnm84mtZpKeMkDp0Yuvlc.png', NULL, '$2y$12$GED5GrjJy1nvPfsO3IIbfuNNRVouWPW7DnhyIvss3iVh83Wo3YQDi', NULL, '2026-11-01 16:42:08', '2026-11-01 17:00:32'),
(17, 'Budi Pendengar', 'visitor_5496', 'visitor_5496@example.com', NULL, NULL, '$2y$04$zg2KjNd5YgI.1A40s6aOYe3XF.yHhSed31hIlaTekih23MOHEsr66', NULL, '2026-11-01 16:43:39', '2026-11-01 16:43:39'),
(19, 'Fake Admin', 'fakeadmin_491', 'fake_admin_1943@example.com', NULL, NULL, '$2y$04$c.CMuqh5JYzQ3.u80P7rCuLWxD7Zm1fgsZglze6S0kvI9sF60/Im6', NULL, '2026-11-01 16:43:39', '2026-11-01 16:43:39'),
(21, 'Budi Pendengar', 'visitor_8905', 'visitor_8905@example.com', NULL, NULL, '$2y$04$2y/hkSNE1JXPsy287pOzdudJkXM7WqA/QSydrz09hVnKnWURyMaoy', NULL, '2026-11-01 16:44:37', '2026-11-01 16:44:37'),
(23, 'Fake Admin', 'fakeadmin_477', 'fake_admin_3683@example.com', NULL, NULL, '$2y$04$i98JLCtXx23l7qCrPljOEOqYK1ExyCKPYXfVQ.psT3JST6ObhFk5m', NULL, '2026-11-01 16:44:37', '2026-11-01 16:44:37'),
(25, 'Budi Pendengar', 'visitor_1673', 'visitor_1673@example.com', NULL, NULL, '$2y$04$JsHoHcOWXPgJhxE0h.g7zutvBHS5AnT6dgiMh/Q9jPmoSe0J.ebES', NULL, '2026-11-01 16:53:35', '2026-11-01 16:53:35'),
(27, 'Fake Admin', 'fakeadmin_138', 'fake_admin_1297@example.com', NULL, NULL, '$2y$04$LQIR.zFgXZmPKu0J3fyE8O.s5tDtLZgELqRpSPrXmGty6Z5C/2K9e', NULL, '2026-11-01 16:53:36', '2026-11-01 16:53:36'),
(29, 'Budi Pendengar', 'visitor_3087', 'visitor_3087@example.com', NULL, NULL, '$2y$04$J9A/26UBOIrpMAd7mb49.ulVoDWXf.F6nOw6dMXl73oBXsAQkAzaa', NULL, '2026-11-01 17:14:23', '2026-11-01 17:14:23'),
(31, 'Fake Admin', 'fakeadmin_154', 'fake_admin_7316@example.com', NULL, NULL, '$2y$04$pNHpLeEr2eazt5BzoZBrTOCU2kZq2ajGYY/iNpMaka5ubDJmxy0L.', NULL, '2026-11-01 17:14:23', '2026-11-01 17:14:23'),
(33, 'Budi Pendengar', 'visitor_9266', 'visitor_9266@example.com', NULL, NULL, '$2y$04$y7fZPpWQVEzKy4qmDGixjeDZ0a7nl7AOIhsk3W602SF2STe0fSqde', NULL, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(35, 'Fake Admin', 'fakeadmin_242', 'fake_admin_7353@example.com', NULL, NULL, '$2y$04$wWlPzbLqDp2XRsYBe70Bne.e.SpnADCsYnjMBX/ldmvzJ2mALF/CS', NULL, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(36, 'farhan', 'hansohe_2', 'han@gmail.com', NULL, NULL, '$2y$12$xlT9Tat0wKZz6zbZCIchkuehjtYo0p1SofwcWkdFjW.3DdERuXRoC', NULL, '2026-11-03 01:45:31', '2026-11-03 01:45:31'),
(37, 'hansohe', 'hansohe', 'hansohe@gmail.com', NULL, NULL, '$2y$12$TySQvsx.s9teK3TPk2rh/.SyRsPDqcwMIXnWEuzlN8agp5O65k5t6', NULL, '2026-11-18 23:00:58', '2026-11-18 23:00:58'),
(39, 'Budi Pendengar', 'visitor_6771', 'visitor_6771@example.com', NULL, NULL, '$2y$04$hdf5EjtTVePVjfT9z4lYy.tLJCfg2VmHHM5L.MJXCjfp/UjSEM0NW', NULL, '2026-12-02 23:45:49', '2026-12-02 23:45:49'),
(41, 'Fake Admin', 'fakeadmin_997', 'fake_admin_8544@example.com', NULL, NULL, '$2y$04$mh21e2uAVTM7SKFpLJzmn.RTqhGDHJnea.Ei3zZqzu.HHcTEu/zsy', NULL, '2026-12-02 23:45:52', '2026-12-02 23:45:52'),
(43, 'Budi Pendengar', 'visitor_7177', 'visitor_7177@example.com', NULL, NULL, '$2y$04$NNTWB.thp10GZtTA1vk2Ge7hHKVQ2sszMImbxKE8VI2OJCeqIV1Fe', NULL, '2026-12-02 23:53:51', '2026-12-02 23:53:51'),
(45, 'Fake Admin', 'fakeadmin_279', 'fake_admin_7492@example.com', NULL, NULL, '$2y$04$/T/sSa4wr4PZrVaDWV2bGeBJJR/0wHynMQOalLZ.evI2sBpbLVv5G', NULL, '2026-12-02 23:53:51', '2026-12-02 23:53:51'),
(48, 'farhan febrian', 'febrian_1', 'mfarhanfebrian8@gmail.com', NULL, NULL, '$2y$12$ofcetxydfK1EUEJwsSIuVOrgOHJA.Y1U0A8rsfZVTjFalt3vVOXOK', NULL, '2026-12-08 01:58:33', '2026-12-08 01:58:33'),
(49, 'adit', 'adit1', 'adit@gmail.com', NULL, NULL, '$2y$12$6omwVbeaBNmOxiR30gNGvesv2krztdC/R1ixFbfzNfMdQI4nTCp0a', NULL, '2026-12-08 02:05:19', '2026-12-08 02:05:19');

-- --------------------------------------------------------

--
-- Table structure for table `ratings`
--

CREATE TABLE `ratings` (
  `rating_id` bigint UNSIGNED NOT NULL,
  `pendengar_id` bigint UNSIGNED NOT NULL,
  `song_id` bigint UNSIGNED NOT NULL,
  `score` tinyint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `ratings`
--

INSERT INTO `ratings` (`rating_id`, `pendengar_id`, `song_id`, `score`, `created_at`, `updated_at`) VALUES
(43, 36, 17, 5, '2026-11-03 01:46:10', '2026-11-03 01:46:10'),
(44, 37, 18, 1, '2026-11-18 23:04:09', '2026-11-18 23:04:09');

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
('BQ7EC9NWfdpQ5IBUC8IZ6Kot1o3uqGL4u23Q7PMf', 47, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiVVlQRUlCVzFGRlNRQk83b2VMcExoektHU3JLWVVNeEplZVhjc0oxYiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzg6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tdXNpY2lhbi9wcm9maWxlIjtzOjU6InJvdXRlIjtzOjE2OiJtdXNpY2lhbi5wcm9maWxlIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDc7czoxNzoicGFzc3dvcmRfaGFzaF93ZWIiO3M6NjQ6ImM0Yzc5MmM2NDAxNzVlZTRmZjY0MzNjNzc5MDI0YWIzZmQ2MmNjZDY0ZGViZTZiYmEyMDhhYWZhYzUyOWFjNjIiO30=', 1796477452),
('FnSfB9M9w4f1IfX87cTOO6a3ZIrhP0hA9s03uNHH', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiM0R6cnBCWURzYmxkQTV6WnY4TDJPRWRtanIwTWV3ejFZV1VhZ3VHeCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9tdXNpc2kvcmVnaXN0ZXIiO3M6NToicm91dGUiO3M6MTU6Im11c2lzaS5yZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796633616),
('jFMnoPGog4jo7WUPQDodcx0HITo0qqFYqDwRcnYW', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZ3Fha2JRY0JrbkFyUVpBOW9SR2dSZFljc0F5SW1SUEFsWlY3VnZ0ZCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9yZWdpc3RlciI7czo1OiJyb3V0ZSI7czo4OiJyZWdpc3RlciI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1796611554),
('kIcNbuHQhCd9PALk8I9bnBaOASEjLsmxjdk6NYuY', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZzI5REtOQmxHeWFLdldjbk5XWTRsZ0swWXBDdmh3eldTSnJkVkRJNCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796611536),
('oZlvqVOl3NN3byKI6Em2e7DRiUt239ACUNhvrfdt', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiZGZieml0aWl6b3VsR1RKRkluc3VVZjVvd05CQk9uV0F4WHhYWUVXcCI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796718329),
('q9zpQ6sAaT3SaWSmbHjb0By714hClwhdyQPIy2D4', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiRmJMUDNyZU9pQklsR2txcnQySzY3WTBoRllBdmpVcE9UQWpjMHFGUiI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796633586),
('YM8CZN4kELE818gatxIIy3LvCr4PcqNLZ8XYObgu', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Code/1.149.0 Chrome/150.0.7871.250 Electron/43.8.13 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoialdaa3RPUUdKNkwxajJLdzVHZGtNc2ZHdjRpblR5dzhlbGkxQndnMyI7czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1796476032),
('ZVBf6N5wLY2vIcdO5J1iBMSZdG6porEqdKn0Hkkf', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/158.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoicDh1NjByam5pWnU3Z3l6S3NzVzRpY21ZU04yVkZLOVBLaWRScWNsaSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7czo1OiJyb3V0ZSI7czo0OiJob21lIjt9fQ==', 1796721400);

-- --------------------------------------------------------

--
-- Table structure for table `songs`
--

CREATE TABLE `songs` (
  `song_id` bigint UNSIGNED NOT NULL,
  `musisi_id` bigint UNSIGNED NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `genre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `release_year` int DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `artist_name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `audio_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cover_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration` int DEFAULT NULL COMMENT 'In seconds',
  `song_status` enum('draft','pending_review','under_review','approved','published','rejected','revision_required') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'draft',
  `license_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ownership_declaration` tinyint(1) NOT NULL DEFAULT '0',
  `terms_accepted` tinyint(1) NOT NULL DEFAULT '0',
  `copyright_info` text COLLATE utf8mb4_unicode_ci,
  `plays_count` bigint NOT NULL DEFAULT '0',
  `average_rating` decimal(3,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `songs`
--

INSERT INTO `songs` (`song_id`, `musisi_id`, `title`, `slug`, `genre`, `release_year`, `description`, `artist_name`, `audio_path`, `cover_path`, `duration`, `song_status`, `license_type`, `ownership_declaration`, `terms_accepted`, `copyright_info`, `plays_count`, `average_rating`, `created_at`, `updated_at`) VALUES
(1, 1, 'Rindu yang Tertinggal', 'rindu-yang-tertinggal', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 4615, 4.20, '2026-10-27 07:04:56', '2026-10-27 07:37:16'),
(2, 2, 'Fajar Baru', 'fajar-baru', 'Acoustic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 4445, 4.50, '2026-10-27 07:04:56', '2026-10-27 07:37:34'),
(3, 3, 'Malam Penuh Bintang', 'malam-penuh-bintang', 'Jazz', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 2990, 4.50, '2026-10-27 07:04:56', '2026-10-27 07:38:02'),
(4, 4, 'Harapan Abadi', 'harapan-abadi', 'Indie', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 2901, 4.25, '2026-10-27 07:04:56', '2026-10-27 07:39:27'),
(5, 5, 'Perjalanan Panjang', 'perjalanan-panjang', 'Folk', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 3015, 4.75, '2026-10-27 07:04:56', '2026-10-27 07:39:16'),
(6, 1, 'Hujan Senja', 'hujan-senja', 'R&B', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 243, 4.25, '2026-10-27 07:04:56', '2026-10-27 07:39:39'),
(7, 2, 'Cahaya Jiwa', 'cahaya-jiwa', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 538, 4.25, '2026-10-27 07:04:56', '2026-10-27 07:39:51'),
(8, 3, 'Batas Cakrawala', 'batas-cakrawala', 'Electronic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 1231, 4.25, '2026-10-27 07:04:56', '2026-10-27 07:40:03'),
(9, 4, 'Dalam Sunyi', 'dalam-sunyi', 'Acoustic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:40:11'),
(10, 5, 'Langit Sore', 'langit-sore', 'Jazz', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:35:17'),
(11, 1, 'Kenangan Manis', 'kenangan-manis', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:35:34'),
(12, 2, 'Serpihan Mimpi', 'serpihan-mimpi', 'Indie', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(13, 3, 'Badai Berlalu', 'badai-berlalu', 'Rock', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(14, 4, 'Mekar di Musim Semi', 'mekar-di-musim-semi', 'Folk', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:40:21'),
(15, 5, 'Selaksa Rindu', 'selaksa-rindu', 'R&B', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'revision_required', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 0, NULL, '2026-10-27 07:04:56', '2026-10-27 07:04:56'),
(16, 1, 'Karya Baru Musisi 881', 'karya-baru-musisi-881', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/51298b97-eb7a-4395-bcac-97926c8a4b8a.mp3', 'songs/covers/c156b850-9af2-420d-99e1-40b65219f7fc.jpg', NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-10-27 07:18:52', '2026-10-27 07:34:57'),
(17, 1, '𝕓𝕣𝕠𝕠𝕜𝕝𝕪𝕟𝕓𝕝𝕠𝕠𝕕𝕡𝕠𝕡! 𝕏 𝕧𝕒𝕔𝕒𝕥𝕚𝕠𝕟 𝕓𝕚𝕓𝕝𝕖 𝕤𝕔𝕙𝕠𝕠𝕝 - 𝕤𝕪𝕜𝕠/𝕒𝕪𝕖𝕤𝕙𝕒 𝕖𝕣𝕠𝕥𝕚𝕔𝕒', 'brooklynbloodpop-syko-ayesha-erotica-17', 'Hip-Hop', 2026, NULL, 'Arjuna Pratama', 'songs/audio/0b9ec63e-ecf1-44cb-95ad-dc4d99e13f8c.mp3', 'songs/covers/62e9479e-9a9d-4f39-af00-2e48b236583f.png', NULL, 'published', 'Lisensi Publikasi Digital SVARA', 1, 1, 'Karya original diciptakan oleh Arjuna Pratama. Hak cipta dilindungi.', 12, 5.00, '2026-10-27 07:47:36', '2026-12-08 01:45:58'),
(18, 1, '𝕓𝕣𝕠𝕠𝕜𝕝𝕪𝕟𝕓𝕝𝕠𝕠𝕕𝕡𝕠𝕡! 𝕏 𝕧𝕒𝕔𝕒𝕥𝕚𝕠𝕟 𝕓𝕚𝕓𝕝𝕖 𝕤𝕔𝕙𝕠𝕠𝕝 - 𝕤𝕪𝕜𝕠/𝕒𝕪𝕖𝕤𝕙𝕒 𝕖𝕣𝕠𝕥𝕚𝕔𝕒', 'brooklynbloodpop-syko-ayesha-erotica-18', 'Hip-Hop', 2026, NULL, 'Arjuna Pratama', 'songs/audio/1ea856fc-1046-45c6-baf4-8e7700acc366.mp3', 'songs/covers/d5319b1d-2565-4443-857f-7949196df595.png', NULL, 'published', 'Lisensi Publikasi Digital SVARA', 1, 1, 'Karya original diciptakan oleh Arjuna Pratama. Hak cipta dilindungi.', 6, 2.00, '2026-10-27 07:47:39', '2026-11-18 23:04:09'),
(19, 1, 'Karya Baru Pengujian 895', 'karya-baru-pengujian-895', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/6fddf394-0174-43fc-9960-395a8a3152c7.mp3', 'songs/covers/f4846a85-a263-48d3-9c5e-60c0ba3d3b23.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, 0.00, '2026-11-01 16:39:52', '2026-11-01 16:46:36'),
(20, 1, 'Karya Baru Musisi 151', 'karya-baru-musisi-151', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/ed0092a0-d2bb-4744-8842-9348829dadd9.mp3', 'songs/covers/2c250a2d-39fc-4938-9fc2-038604e76cc1.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, 0.00, '2026-11-01 16:40:08', '2026-11-01 16:46:36'),
(21, 1, 'Karya Baru Pengujian 482', 'karya-baru-pengujian-482', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/40d58b53-4efa-4c00-a5da-0948ce1ab614.mp3', 'songs/covers/4602146a-217b-4b6d-becc-9efb119c70a0.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, 0.00, '2026-11-01 16:40:29', '2026-11-01 16:46:36'),
(22, 1, 'Karya Baru Musisi 474', 'karya-baru-musisi-474', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/e7c379ca-7147-413d-8f55-4dc35bad0744.mp3', 'songs/covers/155edd96-94df-4dee-8ca2-6ec904f36c70.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, 0.00, '2026-11-01 16:40:29', '2026-11-01 16:46:36'),
(23, 1, 'Karya Baru Pengujian 842', 'karya-baru-pengujian-842', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/f58e3f78-5a50-49c9-9580-98cdf0464afc.mp3', 'songs/covers/9e1cab23-7bdd-46ef-9fd7-3834c578795a.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-11-01 16:43:39', '2026-11-01 16:53:37'),
(24, 1, 'Karya Baru Musisi 246', 'karya-baru-musisi-246', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/1e24bac7-1af8-48e2-b082-dfe82328ca7a.mp3', 'songs/covers/e5b02daa-da66-4b7c-9e58-4adcfa7165e2.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-11-01 16:43:41', '2026-11-01 17:14:25'),
(25, 1, 'Karya Baru Pengujian 919', 'karya-baru-pengujian-919', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/3d7bf9a0-8d08-4db8-bfa0-9a7e4bb9adbb.mp3', 'songs/covers/26ad8ace-ef9c-4806-b22b-102aa1ecee3b.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-11-01 16:44:37', '2026-12-02 23:45:53'),
(26, 1, 'Karya Baru Musisi 941', 'karya-baru-musisi-941', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/fa59d0db-19d8-4f20-b5a0-a1e5f5e266b5.mp3', 'songs/covers/3bb4ec07-31ae-4154-8909-7b5d1e17730c.jpg', NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-11-01 16:44:38', '2026-12-02 23:53:53'),
(27, 1, 'Rindu yang Tertinggal', 'rindu-yang-tertinggal-1', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 1840, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(28, 2, 'Fajar Baru', 'fajar-baru-1', 'Acoustic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 1572, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(29, 3, 'Malam Penuh Bintang', 'malam-penuh-bintang-1', 'Jazz', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 3954, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(30, 4, 'Harapan Abadi', 'harapan-abadi-1', 'Indie', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 2427, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(31, 5, 'Perjalanan Panjang', 'perjalanan-panjang-1', 'Folk', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 4817, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(32, 1, 'Hujan Senja', 'hujan-senja-1', 'R&B', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 2641, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(33, 2, 'Cahaya Jiwa', 'cahaya-jiwa-1', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 172, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(34, 3, 'Batas Cakrawala', 'batas-cakrawala-1', 'Electronic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'published', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 1383, 0.00, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(35, 4, 'Dalam Sunyi', 'dalam-sunyi-1', 'Acoustic', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(36, 5, 'Langit Sore', 'langit-sore-1', 'Jazz', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(37, 1, 'Kenangan Manis', 'kenangan-manis-1', 'Pop', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Arjuna Pratama', 'songs/audio/demo_song.mp3', NULL, NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Arjuna Pratama. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(38, 2, 'Serpihan Mimpi', 'serpihan-mimpi-1', 'Indie', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Dewi Kusuma', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Dewi Kusuma. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(39, 3, 'Badai Berlalu', 'badai-berlalu-1', 'Rock', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Reza Mahendra', 'songs/audio/demo_song.mp3', NULL, NULL, 'rejected', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Reza Mahendra. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(40, 4, 'Mekar di Musim Semi', 'mekar-di-musim-semi-1', 'Folk', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Sari Indah', 'songs/audio/demo_song.mp3', NULL, NULL, 'revision_required', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Sari Indah. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(41, 5, 'Selaksa Rindu', 'selaksa-rindu-1', 'R&B', 2026, 'Sebuah karya musik yang mengalir dari hati, menggambarkan perjalanan emosi yang dalam dan universal.', 'Bimo Wicaksono', 'songs/audio/demo_song.mp3', NULL, NULL, 'revision_required', 'Lisensi Publikasi Platform', 1, 1, 'Karya original milik Bimo Wicaksono. Semua hak cipta dilindungi.', 0, NULL, '2026-11-01 16:46:36', '2026-11-01 16:46:36'),
(42, 1, 'Karya Baru Pengujian 144', 'karya-baru-pengujian-144', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/025792fc-c221-4355-9246-d0ea63f9e5b3.mp3', 'songs/covers/0af2147a-6ba0-4f69-87b6-9fb1bd343785.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-11-01 16:53:36', '2026-11-01 16:53:36'),
(43, 1, 'Karya Baru Musisi 585', 'karya-baru-musisi-585', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/09defdb8-d40b-4cfd-8985-4675e3d52535.mp3', 'songs/covers/31719a1a-d7ee-4d94-8963-580e5c7b2f41.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-11-01 16:53:37', '2026-11-01 16:53:37'),
(44, 1, 'Karya Baru Pengujian 352', 'karya-baru-pengujian-352', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/eba80eba-ae7e-43e0-a099-69848b60a2d5.mp3', 'songs/covers/1227e751-1b20-4570-b654-795208f3afe2.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-11-01 17:14:23', '2026-11-01 17:14:23'),
(45, 1, 'Karya Baru Musisi 165', 'karya-baru-musisi-165', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/caf15a89-c6fb-4500-9b33-bbbea62497b1.mp3', 'songs/covers/e54882be-34f3-415f-9b8b-19405c928e5f.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-11-01 17:14:24', '2026-11-01 17:14:24'),
(46, 1, 'Karya Baru Pengujian 649', 'karya-baru-pengujian-649', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/3893a7b1-bd0f-47cc-ba4f-fdfa393d9cb7.mp3', 'songs/covers/379a2c21-d093-4997-a5d8-e72332a4d631.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-11-01 17:15:23', '2026-11-01 17:15:23'),
(47, 20, 'nto You (Super Slowed)', 'nto-you-super-slowed', 'Jazz', 2026, 'Altare.alt\r\n & \r\nEclipse\r\n • \r\nInto You\r\n • \r\n2026', 'farhan febrian', 'songs/audio/f26249a8-c60f-4be5-9530-408819a26085.mp3', 'songs/covers/2aedbb21-6d49-471e-ba4b-3157857ce39a.png', NULL, 'published', 'Creative Commons (CC-BY-NC)', 1, 1, 'Karya original diciptakan oleh farhan febrian. Hak cipta dilindungi undang-undang.', 1, NULL, '2026-11-22 02:34:16', '2026-12-08 01:47:00'),
(48, 20, '#BrooklynBloodPop! (Roku Remix)', 'brooklynbloodpop-roku-remix', 'Jazz', 2026, '#BrooklynBloodPop! (Roku Remix)', 'farhan febrian', 'songs/audio/e4b6be75-d5ad-417d-8d8e-1bdd274ec5d8.mp3', 'songs/covers/65ca144b-1f9d-4b56-92de-0ff535c9c036.png', NULL, 'pending_review', 'Lisensi Publikasi Digital SVARA', 1, 1, 'Karya original diciptakan oleh farhan febrian. Hak cipta dilindungi undang-undang.', 0, NULL, '2026-11-22 02:45:28', '2026-11-22 02:45:28'),
(49, 20, 'https://music.youtube.com/watch?v=RKFUIqvLfyA', 'httpsmusicyoutubecomwatchvrkfuiqvlfya', 'Metal', 2026, 'https://music.youtube.com/watch?v=RKFUIqvLfyA', 'farhan febrian', 'songs/audio/00c71b49-a6a0-4dd6-ae04-5c63b35f623b.mp3', 'songs/covers/3b116591-8b03-42fa-af58-925d1c2b5dbd.png', NULL, 'pending_review', 'Lisensi Publikasi Digital SVARA', 1, 1, 'Karya original diciptakan oleh farhan febrian. Hak cipta dilindungi undang-undang.', 0, NULL, '2026-11-22 02:48:56', '2026-11-22 02:48:56'),
(50, 1, 'Karya Baru Pengujian 459', 'karya-baru-pengujian-459', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/c2637906-bc02-41a0-9885-c18cefa5e9ef.mp3', 'songs/covers/f6671f4f-78b1-48be-937c-0136b7663ab8.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-12-02 23:45:51', '2026-12-02 23:45:51'),
(51, 1, 'Karya Baru Musisi 137', 'karya-baru-musisi-137', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/e458a68d-9cb3-44a9-b833-c1ecde0a5fdc.mp3', 'songs/covers/18da7ef0-47b3-4a2c-9db1-74cc4f37642b.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-12-02 23:45:53', '2026-12-02 23:45:53'),
(52, 1, 'Karya Baru Pengujian 466', 'karya-baru-pengujian-466', 'Acoustic', 2026, 'Deskripsi karya lagu musisi.', 'Arjuna Pratama', 'songs/audio/ee9de710-fbe6-4994-8e82-c7a73de6f30f.mp3', 'songs/covers/114c3fc2-3f13-47f0-9116-e66a3a467310.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original', 0, NULL, '2026-12-02 23:53:51', '2026-12-02 23:53:51'),
(53, 1, 'Karya Baru Musisi 282', 'karya-baru-musisi-282', 'Indie', 2026, 'Lagu pengujian fitur upload dan transaksi.', 'Arjuna Pratama', 'songs/audio/1754efaa-8065-4763-825c-7740e60d7236.mp3', 'songs/covers/dff81879-9ac7-4381-bd91-012eb4c4329d.jpg', NULL, 'pending_review', 'Lisensi Publikasi Platform', 1, 1, 'Original dibuat sendiri.', 0, NULL, '2026-12-02 23:53:53', '2026-12-02 23:53:53'),
(54, 26, 'back to me', 'back-to-me', 'Jazz', 2026, 'lagu ini untuk seseorang yang saya inginkan kembali', 'aldi', 'songs/audio/31267634-2c6b-4f73-bffe-832bfdfcb555.mp3', 'songs/covers/933e9fb6-c672-4187-8457-f860f8879f98.png', NULL, 'pending_review', 'Lisensi Publikasi Digital SVARA', 1, 1, 'Karya original diciptakan oleh aldi. Hak cipta dilindungi undang-undang. Denda 10.000$', 0, NULL, '2026-12-08 02:15:16', '2026-12-08 02:15:16');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `admin`
--
ALTER TABLE `admin`
  ADD PRIMARY KEY (`admin_id`),
  ADD UNIQUE KEY `admin_email_unique` (`email`),
  ADD UNIQUE KEY `admin_username_unique` (`username`);

--
-- Indexes for table `comments`
--
ALTER TABLE `comments`
  ADD PRIMARY KEY (`comment_id`),
  ADD KEY `comments_song_id_is_approved_index` (`song_id`,`is_approved`),
  ADD KEY `comments_pendengar_id_foreign` (`pendengar_id`);

--
-- Indexes for table `license_transactions`
--
ALTER TABLE `license_transactions`
  ADD PRIMARY KEY (`license_id`),
  ADD UNIQUE KEY `license_transactions_transaction_number_unique` (`transaction_number`),
  ADD UNIQUE KEY `license_transactions_certificate_number_unique` (`certificate_number`),
  ADD KEY `license_transactions_song_id_index` (`song_id`),
  ADD KEY `license_transactions_license_status_index` (`license_status`),
  ADD KEY `license_transactions_musisi_id_index` (`musisi_id`),
  ADD KEY `license_transactions_admin_id_index` (`admin_id`);

--
-- Indexes for table `migrations`
--
ALTER TABLE `migrations`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `musisi`
--
ALTER TABLE `musisi`
  ADD PRIMARY KEY (`musisi_id`),
  ADD UNIQUE KEY `musisi_email_unique` (`email`),
  ADD UNIQUE KEY `musisi_username_unique` (`username`);

--
-- Indexes for table `pendengar`
--
ALTER TABLE `pendengar`
  ADD PRIMARY KEY (`pendengar_id`),
  ADD UNIQUE KEY `users_email_unique` (`email`),
  ADD UNIQUE KEY `users_username_unique` (`username`);

--
-- Indexes for table `ratings`
--
ALTER TABLE `ratings`
  ADD PRIMARY KEY (`rating_id`),
  ADD KEY `ratings_song_id_foreign` (`song_id`),
  ADD KEY `ratings_pendengar_id_foreign` (`pendengar_id`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`id`),
  ADD KEY `sessions_user_id_index` (`user_id`),
  ADD KEY `sessions_last_activity_index` (`last_activity`);

--
-- Indexes for table `songs`
--
ALTER TABLE `songs`
  ADD PRIMARY KEY (`song_id`),
  ADD UNIQUE KEY `songs_slug_unique` (`slug`),
  ADD KEY `songs_genre_index` (`genre`),
  ADD KEY `songs_song_status_index` (`song_status`),
  ADD KEY `songs_musisi_id_index` (`musisi_id`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `admin`
--
ALTER TABLE `admin`
  MODIFY `admin_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT for table `comments`
--
ALTER TABLE `comments`
  MODIFY `comment_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=53;

--
-- AUTO_INCREMENT for table `license_transactions`
--
ALTER TABLE `license_transactions`
  MODIFY `license_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=15;

--
-- AUTO_INCREMENT for table `musisi`
--
ALTER TABLE `musisi`
  MODIFY `musisi_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pendengar`
--
ALTER TABLE `pendengar`
  MODIFY `pendengar_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=50;

--
-- AUTO_INCREMENT for table `ratings`
--
ALTER TABLE `ratings`
  MODIFY `rating_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=47;

--
-- AUTO_INCREMENT for table `songs`
--
ALTER TABLE `songs`
  MODIFY `song_id` bigint UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=55;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `comments`
--
ALTER TABLE `comments`
  ADD CONSTRAINT `comments_pendengar_id_foreign` FOREIGN KEY (`pendengar_id`) REFERENCES `pendengar` (`pendengar_id`) ON DELETE CASCADE;

--
-- Constraints for table `license_transactions`
--
ALTER TABLE `license_transactions`
  ADD CONSTRAINT `license_transactions_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `admin` (`admin_id`) ON DELETE SET NULL,
  ADD CONSTRAINT `license_transactions_musisi_id_foreign` FOREIGN KEY (`musisi_id`) REFERENCES `musisi` (`musisi_id`) ON DELETE CASCADE;

--
-- Constraints for table `ratings`
--
ALTER TABLE `ratings`
  ADD CONSTRAINT `ratings_pendengar_id_foreign` FOREIGN KEY (`pendengar_id`) REFERENCES `pendengar` (`pendengar_id`) ON DELETE CASCADE;

--
-- Constraints for table `songs`
--
ALTER TABLE `songs`
  ADD CONSTRAINT `songs_musisi_id_foreign` FOREIGN KEY (`musisi_id`) REFERENCES `musisi` (`musisi_id`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
