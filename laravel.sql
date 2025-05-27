-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Host: localhost
-- Generation Time: May 27, 2025 at 12:33 PM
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
-- Database: `laravel`
--

-- --------------------------------------------------------

--
-- Table structure for table `activity_logs`
--

CREATE TABLE `activity_logs` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `causer_id` bigint(20) UNSIGNED DEFAULT NULL,
  `causer_role` varchar(255) DEFAULT NULL,
  `event` varchar(255) NOT NULL,
  `subject_type` varchar(255) NOT NULL,
  `subject_id` bigint(20) UNSIGNED DEFAULT NULL,
  `properties` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin DEFAULT NULL CHECK (json_valid(`properties`)),
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `activity_logs`
--

INSERT INTO `activity_logs` (`id`, `causer_id`, `causer_role`, `event`, `subject_type`, `subject_id`, `properties`, `created_at`, `updated_at`) VALUES
(53, 26, 'user', 'updated', 'User', 26, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Guru\\\",\\\"updated_at\\\":\\\"2025-05-21 13:20:52\\\"}\"', '2025-05-21 05:20:52', '2025-05-21 05:20:52'),
(54, 26, 'user', 'created', 'ProfilAngkatanKerja', 6, '\"{\\\"user_id\\\":26,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Guru\\\",\\\"updated_at\\\":\\\"2025-05-21 13:20:52\\\",\\\"created_at\\\":\\\"2025-05-21 13:20:52\\\",\\\"id\\\":6}\"', '2025-05-21 05:20:52', '2025-05-21 05:20:52'),
(55, 27, 'user', 'updated', 'User', 27, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:22:19\\\"}\"', '2025-05-21 05:22:19', '2025-05-21 05:22:19'),
(56, 27, 'user', 'created', 'ProfilAngkatanKerja', 7, '\"{\\\"user_id\\\":27,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:22:19\\\",\\\"created_at\\\":\\\"2025-05-21 13:22:19\\\",\\\"id\\\":7}\"', '2025-05-21 05:22:19', '2025-05-21 05:22:19'),
(57, 28, 'user', 'updated', 'User', 28, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:23:35\\\"}\"', '2025-05-21 05:23:35', '2025-05-21 05:23:35'),
(58, 28, 'user', 'created', 'ProfilAngkatanKerja', 8, '\"{\\\"user_id\\\":28,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:23:35\\\",\\\"created_at\\\":\\\"2025-05-21 13:23:35\\\",\\\"id\\\":8}\"', '2025-05-21 05:23:35', '2025-05-21 05:23:35'),
(59, 29, 'user', 'updated', 'User', 29, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Guru Kursus\\\",\\\"updated_at\\\":\\\"2025-05-21 13:26:12\\\"}\"', '2025-05-21 05:26:12', '2025-05-21 05:26:12'),
(60, 29, 'user', 'created', 'ProfilAngkatanKerja', 9, '\"{\\\"user_id\\\":29,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Guru Kursus\\\",\\\"updated_at\\\":\\\"2025-05-21 13:26:12\\\",\\\"created_at\\\":\\\"2025-05-21 13:26:12\\\",\\\"id\\\":9}\"', '2025-05-21 05:26:12', '2025-05-21 05:26:12'),
(61, 30, 'user', 'updated', 'User', 30, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Dosen\\\",\\\"updated_at\\\":\\\"2025-05-21 13:27:17\\\"}\"', '2025-05-21 05:27:17', '2025-05-21 05:27:17'),
(62, 30, 'user', 'created', 'ProfilAngkatanKerja', 10, '\"{\\\"user_id\\\":30,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Dosen\\\",\\\"updated_at\\\":\\\"2025-05-21 13:27:17\\\",\\\"created_at\\\":\\\"2025-05-21 13:27:17\\\",\\\"id\\\":10}\"', '2025-05-21 05:27:17', '2025-05-21 05:27:17'),
(63, 31, 'user', 'updated', 'User', 31, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Guru\\\",\\\"updated_at\\\":\\\"2025-05-21 13:28:33\\\"}\"', '2025-05-21 05:28:33', '2025-05-21 05:28:33'),
(64, 31, 'user', 'created', 'ProfilAngkatanKerja', 11, '\"{\\\"user_id\\\":31,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Guru\\\",\\\"updated_at\\\":\\\"2025-05-21 13:28:33\\\",\\\"created_at\\\":\\\"2025-05-21 13:28:33\\\",\\\"id\\\":11}\"', '2025-05-21 05:28:33', '2025-05-21 05:28:33'),
(65, 32, 'user', 'updated', 'User', 32, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Nelayan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:29:54\\\"}\"', '2025-05-21 05:29:54', '2025-05-21 05:29:54'),
(66, 32, 'user', 'created', 'ProfilAngkatanKerja', 12, '\"{\\\"user_id\\\":32,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Nelayan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:29:54\\\",\\\"created_at\\\":\\\"2025-05-21 13:29:54\\\",\\\"id\\\":12}\"', '2025-05-21 05:29:54', '2025-05-21 05:29:54'),
(67, 33, 'user', 'updated', 'User', 33, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Penjual Ikan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:30:58\\\"}\"', '2025-05-21 05:30:59', '2025-05-21 05:30:59'),
(68, 33, 'user', 'created', 'ProfilAngkatanKerja', 13, '\"{\\\"user_id\\\":33,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Penjual Ikan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:30:59\\\",\\\"created_at\\\":\\\"2025-05-21 13:30:59\\\",\\\"id\\\":13}\"', '2025-05-21 05:30:59', '2025-05-21 05:30:59'),
(69, 34, 'user', 'updated', 'User', 34, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Nelayan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:31:59\\\"}\"', '2025-05-21 05:31:59', '2025-05-21 05:31:59'),
(70, 34, 'user', 'created', 'ProfilAngkatanKerja', 14, '\"{\\\"user_id\\\":34,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Nelayan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:31:59\\\",\\\"created_at\\\":\\\"2025-05-21 13:31:59\\\",\\\"id\\\":14}\"', '2025-05-21 05:31:59', '2025-05-21 05:31:59'),
(71, 35, 'user', 'updated', 'User', 35, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Butik Owner\\\",\\\"updated_at\\\":\\\"2025-05-21 13:33:07\\\"}\"', '2025-05-21 05:33:07', '2025-05-21 05:33:07'),
(72, 35, 'user', 'created', 'ProfilAngkatanKerja', 15, '\"{\\\"user_id\\\":35,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Butik Owner\\\",\\\"updated_at\\\":\\\"2025-05-21 13:33:07\\\",\\\"created_at\\\":\\\"2025-05-21 13:33:07\\\",\\\"id\\\":15}\"', '2025-05-21 05:33:07', '2025-05-21 05:33:07'),
(73, 36, 'user', 'updated', 'User', 36, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:36:31\\\"}\"', '2025-05-21 05:36:31', '2025-05-21 05:36:31'),
(74, 36, 'user', 'created', 'ProfilAngkatanKerja', 16, '\"{\\\"user_id\\\":36,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:36:31\\\",\\\"created_at\\\":\\\"2025-05-21 13:36:31\\\",\\\"id\\\":16}\"', '2025-05-21 05:36:31', '2025-05-21 05:36:31'),
(75, 37, 'user', 'updated', 'User', 37, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Dokter\\\",\\\"updated_at\\\":\\\"2025-05-21 13:38:08\\\"}\"', '2025-05-21 05:38:08', '2025-05-21 05:38:08'),
(76, 37, 'user', 'created', 'ProfilAngkatanKerja', 17, '\"{\\\"user_id\\\":37,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Dokter\\\",\\\"updated_at\\\":\\\"2025-05-21 13:38:08\\\",\\\"created_at\\\":\\\"2025-05-21 13:38:08\\\",\\\"id\\\":17}\"', '2025-05-21 05:38:08', '2025-05-21 05:38:08'),
(77, 38, 'user', 'updated', 'User', 38, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Streamer\\\",\\\"updated_at\\\":\\\"2025-05-21 13:39:27\\\"}\"', '2025-05-21 05:39:27', '2025-05-21 05:39:27'),
(78, 38, 'user', 'created', 'ProfilAngkatanKerja', 18, '\"{\\\"user_id\\\":38,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Streamer\\\",\\\"updated_at\\\":\\\"2025-05-21 13:39:27\\\",\\\"created_at\\\":\\\"2025-05-21 13:39:27\\\",\\\"id\\\":18}\"', '2025-05-21 05:39:27', '2025-05-21 05:39:27'),
(79, 39, 'user', 'updated', 'User', 39, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Perawat\\\",\\\"updated_at\\\":\\\"2025-05-21 13:40:56\\\"}\"', '2025-05-21 05:40:56', '2025-05-21 05:40:56'),
(80, 39, 'user', 'created', 'ProfilAngkatanKerja', 19, '\"{\\\"user_id\\\":39,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Perawat\\\",\\\"updated_at\\\":\\\"2025-05-21 13:40:56\\\",\\\"created_at\\\":\\\"2025-05-21 13:40:56\\\",\\\"id\\\":19}\"', '2025-05-21 05:40:56', '2025-05-21 05:40:56'),
(81, 40, 'user', 'updated', 'User', 40, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:42:50\\\"}\"', '2025-05-21 05:42:50', '2025-05-21 05:42:50'),
(82, 40, 'user', 'created', 'ProfilAngkatanKerja', 20, '\"{\\\"user_id\\\":40,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Pengusaha\\\",\\\"updated_at\\\":\\\"2025-05-21 13:42:50\\\",\\\"created_at\\\":\\\"2025-05-21 13:42:50\\\",\\\"id\\\":20}\"', '2025-05-21 05:42:50', '2025-05-21 05:42:50'),
(83, 41, 'user', 'updated', 'User', 41, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Desainer Grafis\\\",\\\"updated_at\\\":\\\"2025-05-21 13:43:48\\\"}\"', '2025-05-21 05:43:48', '2025-05-21 05:43:48'),
(84, 41, 'user', 'created', 'ProfilAngkatanKerja', 21, '\"{\\\"user_id\\\":41,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Desainer Grafis\\\",\\\"updated_at\\\":\\\"2025-05-21 13:43:48\\\",\\\"created_at\\\":\\\"2025-05-21 13:43:48\\\",\\\"id\\\":21}\"', '2025-05-21 05:43:48', '2025-05-21 05:43:48'),
(85, 42, 'user', 'updated', 'User', 42, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Teknisi Elektronik\\\",\\\"updated_at\\\":\\\"2025-05-21 13:45:04\\\"}\"', '2025-05-21 05:45:04', '2025-05-21 05:45:04'),
(86, 42, 'user', 'created', 'ProfilAngkatanKerja', 22, '\"{\\\"user_id\\\":42,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Teknisi Elektronik\\\",\\\"updated_at\\\":\\\"2025-05-21 13:45:04\\\",\\\"created_at\\\":\\\"2025-05-21 13:45:04\\\",\\\"id\\\":22}\"', '2025-05-21 05:45:04', '2025-05-21 05:45:04'),
(87, 43, 'user', 'updated', 'User', 43, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Akuntan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:46:15\\\"}\"', '2025-05-21 05:46:15', '2025-05-21 05:46:15'),
(88, 43, 'user', 'created', 'ProfilAngkatanKerja', 23, '\"{\\\"user_id\\\":43,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Akuntan\\\",\\\"updated_at\\\":\\\"2025-05-21 13:46:15\\\",\\\"created_at\\\":\\\"2025-05-21 13:46:15\\\",\\\"id\\\":23}\"', '2025-05-21 05:46:15', '2025-05-21 05:46:15'),
(89, 44, 'user', 'updated', 'User', 44, '\"{\\\"kategori_kerja\\\":\\\"AKB\\\",\\\"status_profesi_lain\\\":true,\\\"profesi_lain\\\":\\\"Sopir\\\",\\\"updated_at\\\":\\\"2025-05-21 13:47:28\\\"}\"', '2025-05-21 05:47:28', '2025-05-21 05:47:28'),
(90, 44, 'user', 'created', 'ProfilAngkatanKerja', 24, '\"{\\\"user_id\\\":44,\\\"status_pekerjaan\\\":\\\"Bekerja\\\",\\\"profesi_lain\\\":\\\"Sopir\\\",\\\"updated_at\\\":\\\"2025-05-21 13:47:28\\\",\\\"created_at\\\":\\\"2025-05-21 13:47:28\\\",\\\"id\\\":24}\"', '2025-05-21 05:47:28', '2025-05-21 05:47:28'),
(91, 45, 'user', 'updated', 'User', 45, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-21 13:54:35\\\"}\"', '2025-05-21 05:54:35', '2025-05-21 05:54:35'),
(92, 44, 'user', 'login', 'user', 44, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 13:58:38', '2025-05-21 13:58:38'),
(93, 44, 'user', 'created', 'Kuesioner', 6, '\"{\\\"kk\\\":\\\"7201120207020001\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMA\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"5 tahun sebagai buruh\\\",\\\"keterampilan_saat_ini\\\":\\\"Plasteran\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Inggris\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":44,\\\"updated_at\\\":\\\"2025-05-21 21:59:29\\\",\\\"created_at\\\":\\\"2025-05-21 21:59:29\\\",\\\"id\\\":6}\"', '2025-05-21 13:59:29', '2025-05-21 13:59:29'),
(94, 43, 'user', 'login', 'user', 43, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 13:59:47', '2025-05-21 13:59:47'),
(95, 43, 'user', 'created', 'Kuesioner', 7, '\"{\\\"kk\\\":\\\"7201120207020005\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMA\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"3 tahun sebagai nelayan\\\",\\\"keterampilan_saat_ini\\\":\\\"Menjaring Ikan\\\",\\\"keterampilan_diharapkan\\\":\\\"Mengoperasikan Kapal\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":43,\\\"updated_at\\\":\\\"2025-05-21 22:00:25\\\",\\\"created_at\\\":\\\"2025-05-21 22:00:25\\\",\\\"id\\\":7}\"', '2025-05-21 14:00:25', '2025-05-21 14:00:25'),
(96, 42, 'user', 'login', 'user', 42, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 14:00:44', '2025-05-21 14:00:44'),
(97, 42, 'user', 'created', 'Kuesioner', 8, '\"{\\\"kk\\\":\\\"7201120207020009\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMA\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"0.5 tahun sebagai karyawan alfamart\\\",\\\"keterampilan_saat_ini\\\":\\\"Bahasa Inggris\\\",\\\"keterampilan_diharapkan\\\":\\\"Akuntansi\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":42,\\\"updated_at\\\":\\\"2025-05-21 22:01:25\\\",\\\"created_at\\\":\\\"2025-05-21 22:01:25\\\",\\\"id\\\":8}\"', '2025-05-21 14:01:25', '2025-05-21 14:01:25'),
(98, 42, 'user', 'created', 'pengaduan', 3, '{\"id\": 3, \"nik\": \"7372021912970017\", \"judul\": \"Kesenjangan Gaji Karyawan\", \"user_id\": 42, \"deskripsi\": \"Saya merasa gaji saya lebih kecil dibandingkan karyawan lain.\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T15:02:03.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T15:02:03.000000Z\", \"nama_pelapor\": \"Fajar Nugroho\"}', '2025-05-21 14:02:03', '2025-05-21 14:02:03'),
(99, 40, 'user', 'login', 'user', 40, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 14:02:24', '2025-05-21 14:02:24'),
(100, 40, 'user', 'created', 'Kuesioner', 9, '\"{\\\"kk\\\":\\\"7201120207020008\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMA\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"7 tahun sebagai pengusaha ayam\\\",\\\"keterampilan_saat_ini\\\":\\\"Memasak\\\",\\\"keterampilan_diharapkan\\\":\\\"Akuntansi\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":40,\\\"updated_at\\\":\\\"2025-05-21 22:03:24\\\",\\\"created_at\\\":\\\"2025-05-21 22:03:24\\\",\\\"id\\\":9}\"', '2025-05-21 14:03:24', '2025-05-21 14:03:24'),
(101, 40, 'user', 'created', 'pengaduan', 4, '{\"id\": 4, \"nik\": \"7372040808820015\", \"judul\": \"Butuh bantuan kandang ayam\", \"user_id\": 40, \"deskripsi\": \"Saya butuh satu set kandang ayam, ayam saya sekarang terlalu banyak sehingga membutuhkan kandang baru agar ayam tidak mati karena stress\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T15:04:27.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T15:04:27.000000Z\", \"nama_pelapor\": \"Yoga Firmansyah\"}', '2025-05-21 14:04:27', '2025-05-21 14:04:27'),
(102, 39, 'user', 'login', 'user', 39, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 14:04:45', '2025-05-21 14:04:45'),
(103, 39, 'user', 'created', 'Kuesioner', 10, '\"{\\\"kk\\\":\\\"7201120207020011\\\",\\\"latar_belakang_pendidikan\\\":\\\"Magister (S2)\\\",\\\"pengalaman_kerja\\\":\\\"3 tahun sebagai perawat\\\",\\\"keterampilan_saat_ini\\\":\\\"Merawat Pasien\\\",\\\"keterampilan_diharapkan\\\":\\\"Memasak\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":39,\\\"updated_at\\\":\\\"2025-05-21 22:05:41\\\",\\\"created_at\\\":\\\"2025-05-21 22:05:41\\\",\\\"id\\\":10}\"', '2025-05-21 14:05:41', '2025-05-21 14:05:41'),
(104, 19, 'kabid', 'login', 'user', 19, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 14:06:13', '2025-05-21 14:06:13'),
(105, 37, 'user', 'login', 'user', 37, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:20:36', '2025-05-21 17:20:36'),
(106, 37, 'user', 'created', 'Kuesioner', 11, '\"{\\\"kk\\\":\\\"7201120207020013\\\",\\\"latar_belakang_pendidikan\\\":\\\"Doktor (S3)\\\",\\\"pengalaman_kerja\\\":\\\"6 tahun sebagai dokter\\\",\\\"keterampilan_saat_ini\\\":\\\"Memasak, Mengoperasikan Komputer, Ahli Bedah, Farmasi\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Inggris, Bahasa Jepang\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":37,\\\"updated_at\\\":\\\"2025-05-22 01:21:56\\\",\\\"created_at\\\":\\\"2025-05-22 01:21:56\\\",\\\"id\\\":11}\"', '2025-05-21 17:21:56', '2025-05-21 17:21:56'),
(107, 37, 'user', 'created', 'pengaduan', 5, '{\"id\": 5, \"nik\": \"7372030507980012\", \"judul\": \"Pengaduan terkait pelanggaran hak tenaga medis\", \"user_id\": 37, \"deskripsi\": \"Kepada\\r\\nYth. Kepala Dinas Tenaga Kerja Kota Parepare\\r\\ndi Tempat\\r\\n\\r\\nDengan hormat,\\r\\nSaya,\\r\\nNama: dr. Nabila Kartika\\r\\nJabatan: Dokter Umum\\r\\n\\r\\nDengan ini saya mengajukan pengaduan kepada Dinas Tenaga Kerja Kota Parepare atas dugaan pelanggaran hak tenaga kerja medis yang saya alami, dengan rincian sebagai berikut:\\r\\n1. Gaji saya untuk bulan Januari hingga Maret 2025 belum dibayarkan hingga saat ini, tanpa alasan yang jelas dari pihak rumah sakit.\\r\\n2. Saya dijadwalkan bekerja lebih dari 12 jam per hari secara terus-menerus selama dua minggu, tanpa diberikan uang lembur maupun waktu istirahat yang memadai, padahal dalam kontrak disebutkan maksimal 8 jam kerja per hari.\\r\\n\\r\\nSaya merasa bahwa hak saya sebagai tenaga kerja, terutama sebagai tenaga medis yang bekerja dalam situasi tekanan tinggi dan risiko tinggi, tidak dipenuhi oleh pihak rumah sakit. Saya telah mencoba mengomunikasikan hal ini dengan bagian HRD namun tidak mendapat tanggapan yang memadai.\\r\\n\\r\\nUntuk itu, saya memohon agar Disnaker dapat:\\r\\n\\r\\nMelakukan mediasi dengan pihak rumah sakit,\\r\\n\\r\\nMemastikan hak-hak saya dipenuhi sesuai UU Ketenagakerjaan,\\r\\n\\r\\nMemberikan arahan hukum jika perlu dilakukan jalur hukum lebih lanjut.\\r\\n\\r\\nDemikian pengaduan ini saya sampaikan. Atas perhatian dan tindak lanjut dari Dinas Tenaga Kerja, saya ucapkan terima kasih.\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T18:44:27.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T18:44:27.000000Z\", \"nama_pelapor\": \"Nabila Kartika\"}', '2025-05-21 17:44:27', '2025-05-21 17:44:27'),
(108, 36, 'user', 'login', 'user', 36, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:45:23', '2025-05-21 17:45:23'),
(109, 36, 'user', 'created', 'Kuesioner', 12, '\"{\\\"kk\\\":\\\"7201120207020113\\\",\\\"latar_belakang_pendidikan\\\":\\\"Magister (S2)\\\",\\\"pengalaman_kerja\\\":\\\"12 tahun sebagai pengusaha bahan makanan\\\",\\\"keterampilan_saat_ini\\\":\\\"Organisasi Barang, Ilmu Padi\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Jepang, Operasi Alat Berat, Bahasa Inggris\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":36,\\\"updated_at\\\":\\\"2025-05-22 01:47:17\\\",\\\"created_at\\\":\\\"2025-05-22 01:47:17\\\",\\\"id\\\":12}\"', '2025-05-21 17:47:17', '2025-05-21 17:47:17'),
(110, 36, 'user', 'created', 'pengaduan', 6, '{\"id\": 6, \"nik\": \"7372041203940011\", \"judul\": \"Pengaduan terkait ketidakpatuhan tenaga kerja terhadap perjanjian kerja dan kerugian usaha\", \"user_id\": 36, \"deskripsi\": \"Salah satu karyawan saya, atas nama M. Sahrul, bagian logistik, secara sepihak berhenti bekerja tanpa pemberitahuan dan membawa barang perusahaan (beras 2 karung dan uang tunai sebesar Rp1.300.000) yang sampai sekarang belum dikembalikan. Karyawan tersebut juga diketahui menyalahgunakan kendaraan operasional untuk kepentingan pribadi, serta menolak menyelesaikan pekerjaan pada jam kerja yang telah disepakati. \\r\\n\\r\\nSaya mengalami kerugian secara materiil dan operasional akibat tindakan oknum pekerja tersebut. Selain itu, tindakan tersebut juga berdampak terhadap kelancaran distribusi bahan pokok yang sangat dibutuhkan masyarakat. Saya telah mencoba menyelesaikan secara kekeluargaan namun tidak ada itikad baik.\\r\\n\\r\\nDengan ini saya memohon:\\r\\n\\r\\nBantuan Disnaker untuk memediasi dan memanggil pihak terkait,\\r\\n\\r\\nPenjelasan prosedur hukum atas pelanggaran perjanjian kerja,\\r\\n\\r\\nPerlindungan hukum sebagai pengusaha kecil terhadap tindakan tidak bertanggung jawab dari tenaga kerja.\\r\\n\\r\\nDemikian pengaduan ini saya sampaikan dengan harapan ada tindak lanjut sesuai hukum yang berlaku.\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T18:49:30.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T18:49:30.000000Z\", \"nama_pelapor\": \"Fauzan\"}', '2025-05-21 17:49:30', '2025-05-21 17:49:30'),
(111, 35, 'user', 'login', 'user', 35, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:50:32', '2025-05-21 17:50:32'),
(112, 19, 'kabid', 'login', 'user', 19, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:51:10', '2025-05-21 17:51:10'),
(113, 25, 'user', 'login', 'user', 25, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:53:01', '2025-05-21 17:53:01'),
(114, 26, 'user', 'login', 'user', 26, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:53:27', '2025-05-21 17:53:27'),
(115, 26, 'user', 'created', 'Kuesioner', 13, '\"{\\\"kk\\\":\\\"7201120207020143\\\",\\\"latar_belakang_pendidikan\\\":\\\"Magister (S2)\\\",\\\"pengalaman_kerja\\\":\\\"1 tahun sebagai guru sekolah dasar\\\",\\\"keterampilan_saat_ini\\\":\\\"Mengajar, Bahasa Inggris, Bahasa Arab, Matematika\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Jepang, Memasak\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":26,\\\"updated_at\\\":\\\"2025-05-22 01:54:53\\\",\\\"created_at\\\":\\\"2025-05-22 01:54:53\\\",\\\"id\\\":13}\"', '2025-05-21 17:54:53', '2025-05-21 17:54:53'),
(116, 26, 'user', 'created', 'pengaduan', 7, '{\"id\": 7, \"nik\": \"7372041203010001\", \"judul\": \"Pengaduan terkait pelanggaran hak tenaga pendidik\", \"user_id\": 26, \"deskripsi\": \"Dengan ini mengajukan pengaduan kepada Dinas Tenaga Kerja Kota Parepare atas dugaan pelanggaran hak dan perlakuan tidak adil sebagai tenaga kerja di bidang pendidikan, dengan rincian sebagai berikut:\\r\\n1. Sejak bulan Februari hingga April 2025, saya tidak menerima honor mengajar meskipun sudah memenuhi jam mengajar sesuai kontrak.\\r\\n2. Sejak mulai mengajar pada Juli 2024, saya tidak pernah diberikan kontrak kerja atau surat keputusan sebagai guru honorer, sehingga tidak ada kejelasan status kerja.\\r\\n3. Saya diberikan tanggung jawab mengajar di 4 kelas paralel dan tambahan tugas administrasi sekolah di luar jam kerja, namun tanpa kompensasi atau insentif.\\r\\n\\r\\nSaya merasa telah melaksanakan kewajiban saya sebagai tenaga pendidik dengan penuh tanggung jawab dan integritas. Namun hak-hak saya sebagai pekerja tidak dihargai, bahkan diperlakukan tidak adil dan tidak profesional.\\r\\n\\r\\nSaya memohon agar:\\r\\n\\r\\nDinas Tenaga Kerja dapat membantu memediasi permasalahan ini,\\r\\n\\r\\nAda kejelasan terkait status kerja guru honorer,\\r\\n\\r\\nDiberikan perlindungan hukum terhadap ancaman pemutusan kerja sepihak.\\r\\n\\r\\nDemikian pengaduan ini saya buat agar menjadi perhatian dan dapat ditindaklanjuti sesuai ketentuan hukum yang berlaku. Atas perhatian dan bantuan Bapak/Ibu, saya ucapkan terima kasih.\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T18:57:01.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T18:57:01.000000Z\", \"nama_pelapor\": \"Andi Rizky Pratama\"}', '2025-05-21 17:57:01', '2025-05-21 17:57:01'),
(117, 28, 'user', 'login', 'user', 28, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:57:35', '2025-05-21 17:57:35'),
(118, 28, 'user', 'created', 'pengaduan', 8, '{\"id\": 8, \"nik\": \"7372021506000003\", \"judul\": \"Pengaduan terhadap karyawan yang melanggar perjanjian kerja\", \"user_id\": 28, \"deskripsi\": \"Saya selaku pemilik usaha UD Sumber Rezeki, yang bergerak di bidang distribusi bahan makanan, mengajukan pengaduan terkait salah satu karyawan kami atas nama M. Sahrul, bagian logistik, yang telah berhenti bekerja secara sepihak tanpa pemberitahuan.\\r\\n\\r\\nSelain itu, yang bersangkutan membawa barang milik usaha berupa beras dan sejumlah uang tunai yang belum dikembalikan. Kami telah mencoba menyelesaikan secara kekeluargaan, namun tidak ada itikad baik dari yang bersangkutan.\\r\\n\\r\\nMohon bantuan dari Disnaker untuk memediasi dan memberikan arahan hukum yang tepat atas kejadian ini.\\r\\n\\r\\nDemikian laporan ini kami sampaikan. Atas perhatian dan bantuannya, kami ucapkan terima kasih.\", \"kecamatan\": \"\", \"kelurahan\": \"\", \"created_at\": \"2025-05-21T18:58:52.000000Z\", \"no_telepon\": \"\", \"updated_at\": \"2025-05-21T18:58:52.000000Z\", \"nama_pelapor\": \"Muhammad Abdul Fiqran\"}', '2025-05-21 17:58:53', '2025-05-21 17:58:53'),
(119, 29, 'user', 'login', 'user', 29, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 17:59:17', '2025-05-21 17:59:17'),
(120, 29, 'user', 'created', 'Kuesioner', 14, '\"{\\\"kk\\\":\\\"7201120207020999\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMA\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"2 tahun mengajar sebagai guru kursus bahasa inggris\\\",\\\"keterampilan_saat_ini\\\":\\\"Bahasa Inggris, Public Speaking\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Jepang, Memasak, Mengemudi, Menyanyi\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":29,\\\"updated_at\\\":\\\"2025-05-22 02:00:31\\\",\\\"created_at\\\":\\\"2025-05-22 02:00:31\\\",\\\"id\\\":14}\"', '2025-05-21 18:00:31', '2025-05-21 18:00:31'),
(121, 23, 'kabid', 'login', 'user', 23, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:02:45', '2025-05-21 18:02:45'),
(122, 30, 'user', 'login', 'user', 30, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:13:03', '2025-05-21 18:13:03'),
(123, 30, 'user', 'created', 'Kuesioner', 15, '\"{\\\"kk\\\":\\\"7201120207021102\\\",\\\"latar_belakang_pendidikan\\\":\\\"Doktor (S3)\\\",\\\"pengalaman_kerja\\\":\\\"8 tahun sebagai dosen\\\",\\\"keterampilan_saat_ini\\\":\\\"Mechanical Engineering, Kimia, Matematika, Public Speaking, Bahasa Inggris, Akuntansi, Bisnis\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Jepang, Aero Engineer, Space Engineer\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":30,\\\"updated_at\\\":\\\"2025-05-22 02:14:48\\\",\\\"created_at\\\":\\\"2025-05-22 02:14:48\\\",\\\"id\\\":15}\"', '2025-05-21 18:14:48', '2025-05-21 18:14:48'),
(124, 31, 'user', 'login', 'user', 31, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:15:07', '2025-05-21 18:15:07'),
(125, 31, 'user', 'created', 'Kuesioner', 16, '\"{\\\"kk\\\":\\\"7201120208090002\\\",\\\"latar_belakang_pendidikan\\\":\\\"Sarjana\\\\/Diploma (S1\\\\/D4)\\\",\\\"pengalaman_kerja\\\":\\\"1 Tahun sebagai guru\\\",\\\"keterampilan_saat_ini\\\":\\\"Mengajar, Bahasa Inggris, Bahasa Arab, Matematika, Biologi, Sejarah, Public Speaking\\\",\\\"keterampilan_diharapkan\\\":\\\"Puisi, Menyair, Menyanyi, Memasak, Musik\\\",\\\"minat_luar_negeri\\\":false,\\\"user_id\\\":31,\\\"updated_at\\\":\\\"2025-05-22 02:16:30\\\",\\\"created_at\\\":\\\"2025-05-22 02:16:30\\\",\\\"id\\\":16}\"', '2025-05-21 18:16:30', '2025-05-21 18:16:30'),
(126, 32, 'user', 'login', 'user', 32, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:16:45', '2025-05-21 18:16:45'),
(127, 32, 'user', 'created', 'Kuesioner', 17, '\"{\\\"kk\\\":\\\"7201120209080003\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tidak Tamat SD\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"11 tahun sebagai nelayan\\\",\\\"keterampilan_saat_ini\\\":\\\"Menangkap Ikan, Menjaring Ikan, Memancing, Memperbaiki Perahu, Membuat Perahu\\\",\\\"keterampilan_diharapkan\\\":\\\"Operasi Alat Berat, Operasi Kapal Besar, Managemen Waktu\\\",\\\"minat_luar_negeri\\\":false,\\\"user_id\\\":32,\\\"updated_at\\\":\\\"2025-05-22 02:18:15\\\",\\\"created_at\\\":\\\"2025-05-22 02:18:15\\\",\\\"id\\\":17}\"', '2025-05-21 18:18:15', '2025-05-21 18:18:15'),
(128, 33, 'user', 'login', 'user', 33, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:21:34', '2025-05-21 18:21:34'),
(129, 33, 'user', 'created', 'Kuesioner', 18, '\"{\\\"kk\\\":\\\"7201120207029903\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SD\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"5 tahun sebagai pedagang ikan\\\",\\\"keterampilan_saat_ini\\\":\\\"Fillet Ikan\\\",\\\"keterampilan_diharapkan\\\":\\\"Menjahit, Memasak, Memanggang Kue, Frosting Kue\\\",\\\"minat_luar_negeri\\\":false,\\\"user_id\\\":33,\\\"updated_at\\\":\\\"2025-05-22 02:23:15\\\",\\\"created_at\\\":\\\"2025-05-22 02:23:15\\\",\\\"id\\\":18}\"', '2025-05-21 18:23:15', '2025-05-21 18:23:15'),
(130, 34, 'user', 'login', 'user', 34, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:23:33', '2025-05-21 18:23:33'),
(131, 34, 'user', 'created', 'Kuesioner', 19, '\"{\\\"kk\\\":\\\"7201120207020888\\\",\\\"latar_belakang_pendidikan\\\":\\\"Tamat SMP\\\\/Sederajat\\\",\\\"pengalaman_kerja\\\":\\\"8 tahun sebagai nelayan\\\",\\\"keterampilan_saat_ini\\\":\\\"Menangkap Udang, Menangkap Ikan, Memperbaiki Perahu, Membuat Jaring\\\",\\\"keterampilan_diharapkan\\\":\\\"Bahasa Jepang, Fillet Ikan\\\",\\\"minat_luar_negeri\\\":true,\\\"user_id\\\":34,\\\"updated_at\\\":\\\"2025-05-22 02:24:39\\\",\\\"created_at\\\":\\\"2025-05-22 02:24:39\\\",\\\"id\\\":19}\"', '2025-05-21 18:24:39', '2025-05-21 18:24:39'),
(132, 35, 'user', 'login', 'user', 35, '{\"ip_address\": \"127.0.0.1\", \"user_agent\": \"Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/136.0.0.0 Safari/537.36 Edg/136.0.0.0\"}', '2025-05-21 18:25:04', '2025-05-21 18:25:04'),
(133, 1, 'super_admin', 'updated', 'InformasiLowongan', 2, '\"{\\\"judul\\\":\\\"We\'re hiring Unit Head development\\\",\\\"updated_at\\\":\\\"2025-05-22 02:36:41\\\"}\"', '2025-05-21 18:36:41', '2025-05-21 18:36:41'),
(134, 1, 'super_admin', 'created', 'InformasiLowongan', 4, '\"{\\\"judul\\\":\\\"HRGA Manager PT Golden Roof Polymer \\\",\\\"perusahaan\\\":\\\"PT Golden Roof Polymer \\\",\\\"posisi\\\":\\\"Konsultasi & HR Umum (Sumber Daya Manusia & Perekrutan)\\\",\\\"lokasi\\\":\\\"Makassar\\\",\\\"jenis_lowongan\\\":\\\"dalam_negeri\\\",\\\"jenis_pekerjaan\\\":\\\"penuh_waktu\\\",\\\"gaji\\\":\\\"Rp7.000.000\\\",\\\"status\\\":\\\"aktif\\\",\\\"tanggal\\\":\\\"2025-05-22 00:00:00\\\",\\\"batas_pendaftaran\\\":\\\"2025-06-07 00:00:00\\\",\\\"link_pendaftaran\\\":\\\"https:\\\\/\\\\/id.jobstreet.com\\\\/id\\\\/job\\\\/84239647\\\\/apply?sol=4bea735d13a78e69738e52ea1c8f348a6a65f4d7\\\",\\\"kontak\\\":null,\\\"deskripsi\\\":\\\"<p>&nbsp;Responsible for the full employee lifecycle including recruitment, onboarding, training and development, performance management, and employee relations<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Developing automation within the HR function and creating more efficient, effective, and accurate work processes<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Developing and implementing HR policies, procedures and programs to support the company\'s business objective, ensure compliance with labor laws and regulations<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Ensuring the accuracy of employee database and payroll administration<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Collaborated the employee engagement initiatives to foster a positive and productive work culture<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Managing the HR team and ensuring the efficient delivery of HR services across the organization<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Analyzing HR data and metrics to identify trends and make data-driven recommendations<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Collaborating cross-functionally to drive organizational change and continuous improvement<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; In-depth knowledge of labor law, company law, and regulatory compliance<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Has excellent knowledge in HR generalist role\\\\u2019s (Recruitment\\\\/HRIS\\\\/Comben\\\\/OD\\\\/HRBP\\\\/IR\\\\/HR Policy)&nbsp;<\\\\/p>\\\",\\\"kualifikasi\\\":\\\"<p>&nbsp;<\\\\/p><p>Maximum age 38 years old<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Education minimum S1 Management, Psychology, Law.<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Minimum 3 years of experience in the same position<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Proficient in English (oral and written) and Proficient in Mandarin (oral and written) is a plus point.<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Understand business law, employment, Mastering the use of MS Office &amp; HRIS System<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Have a leadership spirit and broad insight<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Honest, disciplined, assertive and can work together with the team<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Up-to-date on legal changes (latest laws and regulations)<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Able to make budgeting by considering cost effectiveness and efficiency<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Create and evaluate Company Regulations<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Understand Labor Law<\\\\/p><p>\\\\u00b7&nbsp; &nbsp; &nbsp; Can join immediately&nbsp;<\\\\/p>\\\",\\\"poster\\\":\\\"lowongan-posters\\\\/01JVT5VNBE69CGNXPKF28KMXDK.jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:41:52\\\",\\\"created_at\\\":\\\"2025-05-22 02:41:52\\\",\\\"id\\\":4}\"', '2025-05-21 18:41:52', '2025-05-21 18:41:52'),
(135, 1, 'super_admin', 'created', 'InformasiLowongan', 5, '\"{\\\"judul\\\":\\\"CIMB Niaga Teller CIPTA - Makassar\\\",\\\"perusahaan\\\":\\\"PT CIMB Niaga Tbk \\\",\\\"posisi\\\":\\\"Perbankan \\\\u2013 Ritel\\\\/Cabang (Perbankan & Layanan Finansial)\\\",\\\"lokasi\\\":\\\"Makassar\\\",\\\"jenis_lowongan\\\":\\\"dalam_negeri\\\",\\\"jenis_pekerjaan\\\":\\\"penuh_waktu\\\",\\\"gaji\\\":null,\\\"status\\\":\\\"aktif\\\",\\\"tanggal\\\":\\\"2025-05-22 00:00:00\\\",\\\"batas_pendaftaran\\\":\\\"2025-06-07 00:00:00\\\",\\\"link_pendaftaran\\\":\\\"https:\\\\/\\\\/id.jobstreet.com\\\\/id\\\\/job\\\\/84248818\\\\/apply?sol=77d5722dedc2bd07a4092cf577385b9a702f3029\\\",\\\"kontak\\\":null,\\\"deskripsi\\\":\\\"<p>&nbsp;<\\\\/p><p>Program CIPTA (CIMB Niaga Teller Internship Program) hadir untuk kamu para lulusan Diploma yang semangat #KejarMimpi untuk melanjutkan career. Melalui CIPTA, kamu akan dikembangkan di dunia perbankan dan berlatih sebagai Teller CIMB Niaga. CIMB Niaga menyediakan uang saku dan bantuan beasiswa untuk kamu yang lulus program CIPTA.<\\\\/p><p><br>&nbsp;<\\\\/p>\\\",\\\"kualifikasi\\\":\\\"<p>&nbsp;<\\\\/p><p><strong>Kualifikasi umum:<\\\\/strong><\\\\/p><ul><li>Lulusan minimal <strong>D3 semua jurusan<\\\\/strong> dengan <strong>IPK minimal 2.75<\\\\/strong><\\\\/li><li>Usia <strong>maksimal 26 tahun<\\\\/strong><\\\\/li><li>Ramah (Friendly), Hangat (Warm), dan Jujur<\\\\/li><li>Teliti, disiplin, memiliki motivasi tinggi menjadi bankers, dan service oriented<\\\\/li><li>Mampu berbahasa Inggris secara lisan ataupun tulisan<\\\\/li><li>Memiliki integritas yang tinggi<\\\\/li><li>Cerdas digital<\\\\/li><li>Memiliki kemampuan administrasi<\\\\/li><li>Penempatan : <strong>Kota Makassar<\\\\/strong><\\\\/li><\\\\/ul><p>&nbsp;<\\\\/p>\\\",\\\"poster\\\":\\\"lowongan-posters\\\\/01JVT60CFM98NWSV28WWE1J9X9.jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:44:27\\\",\\\"created_at\\\":\\\"2025-05-22 02:44:27\\\",\\\"id\\\":5}\"', '2025-05-21 18:44:27', '2025-05-21 18:44:27'),
(136, 1, 'super_admin', 'created', 'InformasiLowongan', 6, '\"{\\\"judul\\\":\\\"Restaurant Manager\\\",\\\"perusahaan\\\":\\\"PT Ricklean Nutri Guna \\\",\\\"posisi\\\":\\\"Manajemen (Hospitaliti & Pariwisata)\\\",\\\"lokasi\\\":\\\"Makassar\\\",\\\"jenis_lowongan\\\":\\\"dalam_negeri\\\",\\\"jenis_pekerjaan\\\":\\\"penuh_waktu\\\",\\\"gaji\\\":\\\"Rp7.000.000\\\",\\\"status\\\":\\\"aktif\\\",\\\"tanggal\\\":\\\"2025-05-22 00:00:00\\\",\\\"batas_pendaftaran\\\":\\\"2025-06-05 00:00:00\\\",\\\"link_pendaftaran\\\":\\\"https:\\\\/\\\\/id.jobstreet.com\\\\/id\\\\/job\\\\/84320040\\\\/apply?sol=7ea40fd4c0b96f33fe61148d7eabdbda19b35cfe\\\",\\\"kontak\\\":null,\\\"deskripsi\\\":\\\"<p>&nbsp;<\\\\/p><p><strong>About the role<\\\\/strong><br><br>Gyu-kaku - A world class Japanese BBQ brand, is the leading premium all-you-can-eat restaurant, known for top-tier quality and excellent service. With one successful outlet in Makassar, we are preparing for expansion and looking for a strong, visionary Restaurant Manager to take care our brand and introduce it to a wider market in Makassar.<\\\\/p><p>As a Restaurant Manager at Gyu-kaku, you will be responsible for overseeing the day-to-day operations of our restaurant in Makassar, Sulawesi Selatan. This is a full-time position that requires strong leadership, excellent customer service skills, and a passion for the hospitality industry.<\\\\/p><p><strong>What you\'ll be doing<\\\\/strong><\\\\/p><ul><li>Manage and coordinate all restaurant staff, including servers, cooks, and hosts, to ensure efficient and seamless service<\\\\/li><li>Develop and implement strategies to improve customer satisfaction, increase revenue, and optimise operational efficiency<\\\\/li><li>Monitor food and beverage quality, as well as inventory, to maintain high standards and control costs<\\\\/li><li>Handle customer complaints and concerns in a professional and timely manner<\\\\/li><li>Ensure compliance with all relevant health, safety, and licensing regulations<\\\\/li><li>Participate in the development and implementation of marketing and promotional activities to attract new customers<\\\\/li><li>Analyse financial data and prepare reports to track the restaurant\'s performance<\\\\/li><li>Collaborate with the broader management team to contribute to the overall success of the business<\\\\/li><\\\\/ul><p>&nbsp;<\\\\/p>\\\",\\\"kualifikasi\\\":\\\"<p>&nbsp;<\\\\/p><p><strong>What we\'re looking for<\\\\/strong><\\\\/p><ul><li>Minimum 3 years of experience in a similar restaurant management role<\\\\/li><li>Strong leadership, communication, and problem-solving skills<\\\\/li><li>Excellent customer service orientation and the ability to build relationships with a diverse range of stakeholders<\\\\/li><li>Proficient in financial management, including budgeting, cost control, and reporting<\\\\/li><li>Demonstrable knowledge of food safety, health, and safety regulations<\\\\/li><li>Passionate about the hospitality industry and committed to delivering an exceptional dining experience<\\\\/li><li>Ability to work flexibly, including evenings and weekends, to meet the demands of the business<\\\\/li><\\\\/ul><p>&nbsp;<\\\\/p>\\\",\\\"poster\\\":\\\"lowongan-posters\\\\/01JVT65NY4VCR3XT6B2JS80QR4.jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:47:20\\\",\\\"created_at\\\":\\\"2025-05-22 02:47:20\\\",\\\"id\\\":6}\"', '2025-05-21 18:47:20', '2025-05-21 18:47:20'),
(137, 1, 'super_admin', 'updated', 'Berita', 13, '\"{\\\"gambar\\\":\\\"berita\\\\/unduhan.jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:49:42\\\"}\"', '2025-05-21 18:49:42', '2025-05-21 18:49:42'),
(138, 1, 'super_admin', 'updated', 'Berita', 2, '\"{\\\"gambar\\\":\\\"berita\\\\/OIP.jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:50:44\\\"}\"', '2025-05-21 18:50:44', '2025-05-21 18:50:44'),
(139, 1, 'super_admin', 'updated', 'Berita', 3, '\"{\\\"gambar\\\":\\\"berita\\\\/unduhan (1).jpg\\\",\\\"updated_at\\\":\\\"2025-05-22 02:51:46\\\"}\"', '2025-05-21 18:51:46', '2025-05-21 18:51:46'),
(140, 46, 'user', 'updated', 'User', 46, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:03:39\\\"}\"', '2025-05-21 20:03:39', '2025-05-21 20:03:39'),
(141, 47, 'user', 'updated', 'User', 47, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:05:14\\\"}\"', '2025-05-21 20:05:14', '2025-05-21 20:05:14'),
(142, 48, 'user', 'updated', 'User', 48, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:06:23\\\"}\"', '2025-05-21 20:06:23', '2025-05-21 20:06:23'),
(143, 49, 'user', 'updated', 'User', 49, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:07:25\\\"}\"', '2025-05-21 20:07:25', '2025-05-21 20:07:25'),
(144, 50, 'user', 'updated', 'User', 50, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:08:28\\\"}\"', '2025-05-21 20:08:28', '2025-05-21 20:08:28'),
(145, 51, 'user', 'updated', 'User', 51, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:09:38\\\"}\"', '2025-05-21 20:09:38', '2025-05-21 20:09:38'),
(146, 52, 'user', 'updated', 'User', 52, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:10:48\\\"}\"', '2025-05-21 20:10:48', '2025-05-21 20:10:48'),
(147, 53, 'user', 'updated', 'User', 53, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:12:14\\\"}\"', '2025-05-21 20:12:14', '2025-05-21 20:12:14'),
(148, 54, 'user', 'updated', 'User', 54, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:13:10\\\"}\"', '2025-05-21 20:13:10', '2025-05-21 20:13:10'),
(149, 55, 'user', 'updated', 'User', 55, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:14:15\\\"}\"', '2025-05-21 20:14:15', '2025-05-21 20:14:15'),
(150, 56, 'user', 'updated', 'User', 56, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:15:19\\\"}\"', '2025-05-21 20:15:19', '2025-05-21 20:15:19'),
(151, 57, 'user', 'updated', 'User', 57, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:16:19\\\"}\"', '2025-05-21 20:16:19', '2025-05-21 20:16:19'),
(152, 58, 'user', 'updated', 'User', 58, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-22 04:17:22\\\"}\"', '2025-05-21 20:17:22', '2025-05-21 20:17:22'),
(153, 3, 'user', 'login', 'user', 3, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-25 18:56:23', '2025-05-25 18:56:23'),
(154, 1, 'super_admin', 'updated', 'InformasiLowongan', 3, '\"{\\\"updated_at\\\":\\\"2025-05-26 02:00:55\\\",\\\"keterangan\\\":\\\"Diproses\\\"}\"', '2025-05-25 19:00:55', '2025-05-25 19:00:55'),
(155, 1, 'super_admin', 'updated', 'InformasiLowongan', 3, '\"{\\\"updated_at\\\":\\\"2025-05-26 02:01:21\\\",\\\"keterangan\\\":\\\"Diterima\\\"}\"', '2025-05-25 19:01:21', '2025-05-25 19:01:21'),
(156, 1, 'super_admin', 'updated', 'InformasiLowongan', 1, '\"{\\\"updated_at\\\":\\\"2025-05-26 02:01:33\\\",\\\"status\\\":\\\"ditutup\\\",\\\"keterangan\\\":\\\"Ditolak\\\",\\\"rejection_reason\\\":\\\"jelek\\\"}\"', '2025-05-25 19:01:33', '2025-05-25 19:01:33'),
(157, 1, 'super_admin', 'updated', 'InformasiLowongan', 1, '\"{\\\"updated_at\\\":\\\"2025-05-26 02:01:54\\\",\\\"status\\\":\\\"aktif\\\",\\\"keterangan\\\":\\\"Diterima\\\"}\"', '2025-05-25 19:01:54', '2025-05-25 19:01:54'),
(158, 18, 'kadis', 'login', 'user', 18, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-25 19:05:17', '2025-05-25 19:05:17'),
(159, 59, 'user', 'updated', 'User', 59, '\"{\\\"kategori_kerja\\\":\\\"AKTB\\\",\\\"updated_at\\\":\\\"2025-05-26 03:04:23\\\"}\"', '2025-05-25 20:04:23', '2025-05-25 20:04:23'),
(160, 59, 'user', 'updated', 'User', 59, '\"{\\\"profesi\\\":\\\"Siswa\\\",\\\"kategori_kerja\\\":\\\"BAK\\\",\\\"updated_at\\\":\\\"2025-05-26 03:09:04\\\"}\"', '2025-05-25 20:09:04', '2025-05-25 20:09:04'),
(161, 1, 'super_admin', 'updated', 'Berita', 13, '\"{\\\"gambar\\\":\\\"berita\\\\\\/True Love.jpg\\\",\\\"updated_at\\\":\\\"2025-05-26 03:19:04\\\"}\"', '2025-05-25 20:19:04', '2025-05-25 20:19:04'),
(162, 1, 'super_admin', 'updated', 'Berita', 12, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Tokyo_Pink.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:19:18\\\"}\"', '2025-05-25 20:19:18', '2025-05-25 20:19:18'),
(163, 1, 'super_admin', 'updated', 'Berita', 11, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Riding in a bus.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:19:35\\\"}\"', '2025-05-25 20:19:35', '2025-05-25 20:19:35'),
(164, 1, 'super_admin', 'updated', 'Berita', 10, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Relaxed_Mario.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:19:54\\\"}\"', '2025-05-25 20:19:54', '2025-05-25 20:19:54'),
(165, 1, 'super_admin', 'updated', 'Berita', 9, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Northern Lights5.jpg\\\",\\\"updated_at\\\":\\\"2025-05-26 03:20:20\\\"}\"', '2025-05-25 20:20:20', '2025-05-25 20:20:20'),
(166, 1, 'super_admin', 'updated', 'Berita', 8, '\"{\\\"gambar\\\":null,\\\"updated_at\\\":\\\"2025-05-26 03:20:29\\\"}\"', '2025-05-25 20:20:29', '2025-05-25 20:20:29'),
(167, 1, 'super_admin', 'updated', 'Berita', 8, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Northern Lights4.jpg\\\",\\\"updated_at\\\":\\\"2025-05-26 03:20:45\\\"}\"', '2025-05-25 20:20:45', '2025-05-25 20:20:45'),
(168, 1, 'super_admin', 'updated', 'Berita', 7, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Northern Lights2.jpg\\\",\\\"updated_at\\\":\\\"2025-05-26 03:21:04\\\"}\"', '2025-05-25 20:21:04', '2025-05-25 20:21:04'),
(169, 1, 'super_admin', 'updated', 'Berita', 6, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Night_City.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:21:22\\\"}\"', '2025-05-25 20:21:22', '2025-05-25 20:21:22'),
(170, 1, 'super_admin', 'updated', 'Berita', 5, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Manga-Girl-Rain.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:21:50\\\"}\"', '2025-05-25 20:21:50', '2025-05-25 20:21:50'),
(171, 1, 'super_admin', 'updated', 'Berita', 1, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Lowpoly_Street.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:22:05\\\"}\"', '2025-05-25 20:22:05', '2025-05-25 20:22:05'),
(172, 1, 'super_admin', 'updated', 'InformasiLowongan', 6, '\"{\\\"updated_at\\\":\\\"2025-05-26 03:23:20\\\",\\\"poster\\\":\\\"lowongan-posters\\\\\\/01JW4HTF0PYHTBE6E14S8YV5NB.jpg\\\"}\"', '2025-05-25 20:23:20', '2025-05-25 20:23:20'),
(173, 1, 'super_admin', 'updated', 'InformasiLowongan', 5, '\"{\\\"updated_at\\\":\\\"2025-05-26 03:23:38\\\",\\\"poster\\\":\\\"lowongan-posters\\\\\\/01JW4HV0VMQXD9XTQGESFBR3Q0.png\\\"}\"', '2025-05-25 20:23:38', '2025-05-25 20:23:38'),
(174, 2, 'admin', 'updated', 'Berita', 2, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Buildings.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:26:05\\\"}\"', '2025-05-25 20:26:05', '2025-05-25 20:26:05'),
(175, 2, 'admin', 'updated', 'Berita', 3, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Cartoon.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:26:53\\\"}\"', '2025-05-25 20:26:53', '2025-05-25 20:26:53'),
(176, 2, 'admin', 'updated', 'Berita', 4, '\"{\\\"gambar\\\":\\\"berita\\\\\\/Evangelion.png\\\",\\\"updated_at\\\":\\\"2025-05-26 03:27:22\\\"}\"', '2025-05-25 20:27:22', '2025-05-25 20:27:22'),
(177, 3, 'user', 'login', 'user', 3, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-25 20:28:29', '2025-05-25 20:28:29'),
(178, 3, 'user', 'updated', 'InformasiLowongan', 4, '\"{\\\"judul\\\":\\\"HRGA Manager PT Golden Roof Polymer\\\",\\\"perusahaan\\\":\\\"PT Golden Roof Polymer\\\",\\\"updated_at\\\":\\\"2025-05-26 03:29:20\\\",\\\"kontak\\\":\\\"0893456785678\\\"}\"', '2025-05-25 20:29:20', '2025-05-25 20:29:20'),
(179, 3, 'user', 'updated', 'InformasiLowongan', 3, '\"{\\\"updated_at\\\":\\\"2025-05-26 03:29:41\\\",\\\"link_pendaftaran\\\":\\\"https:\\\\\\/\\\\\\/www.instagram.com\\\\\\/p\\\\\\/DJ3PolsTAKP\\\\\\/?igsh=MTVnMzlxeGd0YXVpag==\\\",\\\"poster\\\":\\\"lowongan-posters\\\\\\/p3JlSGyTUBvcb5CgMOzPL5oXS8f9DxD4C2AcsjRv.jpg\\\"}\"', '2025-05-25 20:29:41', '2025-05-25 20:29:41');
INSERT INTO `activity_logs` (`id`, `causer_id`, `causer_role`, `event`, `subject_type`, `subject_id`, `properties`, `created_at`, `updated_at`) VALUES
(180, 18, 'kadis', 'login', 'user', 18, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-26 01:18:55', '2025-05-26 01:18:55'),
(181, 18, 'kadis', 'login', 'user', 18, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-26 01:53:35', '2025-05-26 01:53:35'),
(182, 19, 'kabid', 'login', 'user', 19, '{\"ip_address\":\"127.0.0.1\",\"user_agent\":\"Mozilla\\/5.0 (X11; Linux x86_64; rv:138.0) Gecko\\/20100101 Firefox\\/138.0\"}', '2025-05-26 01:57:08', '2025-05-26 01:57:08');

-- --------------------------------------------------------

--
-- Table structure for table `beritas`
--

CREATE TABLE `beritas` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `tanggal` date NOT NULL,
  `penulis` varchar(255) NOT NULL,
  `gambar` varchar(255) DEFAULT NULL,
  `gambar_path` varchar(255) DEFAULT NULL,
  `views` bigint(20) UNSIGNED NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `beritas`
--

INSERT INTO `beritas` (`id`, `judul`, `deskripsi`, `tanggal`, `penulis`, `gambar`, `gambar_path`, `views`, `created_at`, `updated_at`) VALUES
(1, 'Job Fair 2024 Kota Parepare', '<p>&nbsp;Dinas Tenaga Kerja Kota Parepare mengapresiasi gelaran job fair yang di selenggarakan di SMKN 1 kota Parepare. Kepala bidang Penempatan dan keterampilan Disnaker kota Parepare Laode Arwah Rahman mengatakan ini merupakan job fair pertama yang di diadakan di kota Parepare.</p><p>“Kami dari dinas tenaga kerja kota Parepare sangat mengapresiasi pelaksanaan kegiatan job fair atau bursa tenaga kerja seperti ini. Karena ini adalah pertama kali kita laksanakan di kota Parepare, ini sangat penting sekali bagaimana mempertemukan calon tenaga kerja kita dengan industri. Bagaimana selama ini kebutuhan industri seperti apa kompetensi yang mereka butuhkan dan sekarang kita hadirkan langsung para calon tenaga kerja, para pencari kerja dan ini tentu menjadi peluang bagi para pencari kerja di kota Parepare.” Kata Laode.</p><p>Lanjut Laode, Saat ini berdasarkan data BPS ada 71 ribu lebih pada tahun 2022 jumlah pencari kerja. Dengan Job Fair tersebut menjadi peluang untuk mereka mendapatkan pekerjaan.</p>', '2024-05-01', 'Admin Disnaker', 'berita/Lowpoly_Street.png', NULL, 0, '2025-05-20 22:10:15', '2025-05-25 20:22:05'),
(2, 'Program Magang ke Jepang', 'Program magang ke Jepang kembali dibuka untuk pemuda-pemudi Kota Parepare. Program ini menawarkan kesempatan magang selama 3 tahun di berbagai perusahaan di Jepang.', '2024-04-28', 'Admin Disnaker', 'berita/Buildings.png', NULL, 0, '2025-05-20 22:10:15', '2025-05-25 20:26:05'),
(3, 'Pelatihan Kewirausahaan Digital', 'Dinas Tenaga Kerja mengadakan pelatihan kewirausahaan digital bagi generasi muda. Pelatihan ini akan fokus pada pengembangan bisnis online dan digital marketing.', '2024-04-25', 'Admin Disnaker', 'berita/Cartoon.png', NULL, 0, '2025-05-20 22:10:15', '2025-05-25 20:26:53'),
(4, 'Pelatihan Jurnalistik dan Menjahit', 'Dinas Tenaga Kerja mengadakan pelatihan jurnalistik dan menjahit bagi generasi muda. Pelatihan ini akan fokus pada pengembangan keterampilan jurnalistik dan menjahit.', '2024-04-28', 'Admin Disnaker', 'berita/Evangelion.png', NULL, 0, '2025-05-20 22:10:15', '2025-05-25 20:27:22'),
(5, 'Pekerja Konstruksi di Parepare Ngaku Di-PHK Sepihak Usai 18 Tahun Bekerja ', '<p>Pekerja konstruksi di Kota Parepare, Sulawesi Selatan (Sulsel) bernama Tajuddin mengaku kena pemutusan hubungan kerja (PHK) sepihak setelah 18 tahun bekerja. Tajuddin pun mengadukan persoalan itu di DPRD Parepare.<br>PHK sepihak itu dimediasi melalui rapat dengar pendapat di Ruang Komisi 2 DPRD Parepare pada Selasa (6/5). DPRD Parepare memanggil pihak perusahaan PT Lumpue Indah dan Dinas Tenaga Kerja Parepare.<br><br></p>', '2025-05-07', 'Super Admin Disnaker', 'berita/Manga-Girl-Rain.png', NULL, 0, '2025-05-20 22:28:55', '2025-05-25 20:21:50'),
(6, 'ULD Parepare Buka Pintu Kerja Layak bagi DIsabilitas', '<p>Yayasan Lembaga Pengkajian Pengembangan Ekonomi dan Masyarakat (YLPEM) menggelar mentoring dan technical asistensi (TA) untuk penguatan Unit Layanan Disabilitas (ULD) Ketenagakerjaan di Kota Parepare, Kamis (31/10/2024).<br>Kegiatan yang dimoderatori Muslimin ini dihadiri tim ULD Ketenagakerjaan, perwakilan disabilitas, dan instansi pemerintah terkait<br>KESEI<br>Sekretaris Disnaker Kota Parepare, Yunus Nonci menjelaskan, ULD yang dibentuk sejak tahun lalu ini bertujuan menjawab kebutuhan disabilitas dalam mendapatkan hak-haknya.<br>\"Penguatan ULD ni sebagai upaya pemerintah memberikan perhatian kepada disabilitas untuk mendapatkan pekerjaan yang layak dan inklusif,\" ujarnya.<br>Sementara itu, Koordinator Program Inklusi Abd. Samad Syam menegaskan program ini bertujuan memastikan kelompok disabilitas mendapatkan kesejahteraan melalui pekerjaan layak sesuai UUD pasal 27 ayat (2).<br>\"ULD Ketenagakerjaan mash perlu penguatan kelembagaan untuk menjadi<br>unit layanan yang mendukung Pemda dalam memediasi disabilitas mendapatkan pekerjaan layak,\"&nbsp;ujarnya.</p>', '2024-10-31', 'Super Admin Disnaker', 'berita/Night_City.png', NULL, 0, '2025-05-20 22:33:43', '2025-05-25 20:21:22'),
(7, 'Peluang Alumni SMK Parepare Bekerja di Jepang Terbuka', '<p>Dinas Tenaga Kerja (Disnaker) Kota Parepare bekerja sama Layanan Terpadu Satu Atap Pekerja Migran Indonesia (LTSA-PMI) Sulsel, membuka peluang bekerja bagi alumni Sekolah Menengah Kejuruan (SMK) di Parepare bekerja ke Jepang . Pendaftaran untuk program ini sudah dibuka sejak pertengahan bulan April lalu. Pendaftaran akan ditutup pada 30 Mei mendatang. Baca juga: BPUM Kembali Dibuka, Sudah 2.200 Pelaku UMKM di Parepare Mendaftar Kepala Bidang Penempatan dan Pelatihan Disnaker Parepare , La Ode Arwah Rahman mengatakan, peluang kerja ke Jepang yang ditawarkan ini harus ditangkap dengan baik oleh pihak sekolah dan masyarakat Parepare. \"Jika perlu, program ini diperkenalkan pada pelajar sejak kelas awal SMK , sehingga bisa dilakukan kegiatan peminatan dan mempersiapkan mereka menjadi tenaga terampil yang siap pakai. Hal ini tentu bisa meningkatkan nama baik Indonesia di mata dunia, bahwa kita tidak hanya bisa mengirim TKW ke luar negeri, tetapi juga tenaga yang siap pakai di sektor formal,” papar La Ode baru-baru ini</p>', '2021-05-06', 'Super Admin Disnaker', 'berita/Northern Lights2.jpg', NULL, 0, '2025-05-20 22:39:07', '2025-05-25 20:21:04'),
(8, 'Kolaborasi BKK dan Disnaker Kota Parepare: Persiapkan Gen Z Hadapi Dunia Kerja', '<p>Humas IAIN Parepare_Balai Kerja Khusus (BKK) Institut Agama Islam Negeri (IAIN) Parepare bekerja sama dengan Dinas Tenaga Kerja (Disnaker) Kota Parepare menggelar penyuluhan dan bimbingan jabatan bertajuk \"Gen Z dan Persiapan Memasuki Dunia Kerja.\" Kamis, (19/12/2024) di Gedung Fly Over Rektorat IAIN Parepare. Kegiatan ini dirancang untuk membekali mahasiswa dengan keterampilan dan wawasan yang relevan dalam menghadapi tantangan dunia kerja modern.</p><p>Kegiatan ini dihadiri oleh Kepala Dinas Tenaga Kerja Kota Parepare, Basuki Busrah, Kabid Penempatan dan Pelatihan Tenaga Kerja Disnaker Parepare, La Ode Arwah Rahman, Kepala Pusat Pengembangan Mutu Karier Mahasiswa dan Alumni, Mahyuddin, Tim BKK; serta sejumlah perwakilan mahasiswa dari berbagai fakultas.</p><p>Sebagai pembicara utama, Bakusi Busrah, Kepala Dinas Tenaga Kerja Kota Parepare, memberikan materi yang komprehensif mengenai tren dunia kerja, tantangan disrupsi bagi Gen Z, dan bagaimana membangun mental yang kuat menyongsong perubahan lapangan kerja yang semakin dinamis.</p><p>Basuki Busrah juga banyak membincang terkait pentingnya etika profesional dan kemampuan beradaptasi di lingkungan kerja yang terus berkembang, sehingga para mahasiswa perlu meningkatkan kemampuan soft skill terutama kreatifitas.</p><p>Para peserta, yang terdiri dari mahasiswa lintas fakultas, mengikuti sesi ini dengan antusias. Mereka mendapatkan wawasan baru tentang cara mempersiapkan diri, baik secara teknis maupun mental, untuk masuk ke dunia kerja.</p><p>Secara terpisah, Wakil Rektor Bidang Kemahasiswaan dan Kerjasama, Dr. M. Ali Rusdi Bedong, S.Th.I., M.H.I., menekankan pentingnya program ini dalam mempersiapkan Gen Z agar dapat beradaptasi dengan kebutuhan dunia kerja. “Generasi ini memiliki keterampilan digital yang kuat, namun perlu mengembangkan soft skill seperti komunikasi, kerja tim, dan adaptasi terhadap budaya organisasi. Kerja sama dengan Disnaker memberikan mereka akses pada pelatihan dan sertifikasi yang sesuai dengan kebutuhan pasar kerja,” jelasnya.</p><p>Dr. Ali Rusdi menambahkan bahwa kolaborasi ini merupakan bagian dari komitmen IAIN Parepare dalam mencetak lulusan yang kompeten dan siap bersaing di pasar kerja. “Kami terus berupaya menjalin kolaborasi dengan berbagai pihak, seperti Disnaker, untuk memberikan nilai tambah bagi mahasiswa,” ujarnya.</p><p>Kegiatan seperti ini merupakan langkah nyata untuk menjembatani kebutuhan industri dan kemampuan lulusan. “Kami berharap mahasiswa tidak hanya siap kerja, tetapi juga mampu menciptakan peluang kerja baru di masa depan,” tutupnya (Mhy/Mif)</p>', '2024-12-20', 'Super Admin Disnaker', 'berita/Northern Lights4.jpg', NULL, 0, '2025-05-20 22:41:27', '2025-05-25 20:20:45'),
(9, 'Pemkot Parepare Sidak 6 Perusahaan, Temukan Ada Karyawan Belum Terima THR', '<p>Pemerintah Kota (Pemkot) Parepare melalui Dinas Tenaga Kerja, Koperasi dan UMKM turun inspeksi mendadak atau sidak di sejumlah perusahaan.Tim <a href=\"http://beritabaru.co/tag/disnaker-parepare/\">Dinasker Parepare</a> turun mengecek pembayaran tunjangan hari raya (THR) tenaga kerja, pada Kamis (5/4/2024) kemarin.Sidak dipimpin langsung Kepala Disnakerkop UMKM Parepare, Basuki Busrah.Tim disnaker langsung mengecek pembayaran THR di pemilik perusahaan. Mereka juga langsung bertanya ke tenaga kerja.</p><p>“Pemberian THR merupakan upaya untuk memenuhi kebutuhan pekerja atau buruh dan keluarganya dalam merayakan hari raya keagamaan,” ungkap Basuki Busrah.“Jadi kami memastikan perusahaan memberikan THR kepada tenaga kerjanya,” tambahnya.Dari hasil pantauan, Basuki mengatakan rerata perusahaan telah memberi THR ke para pekerjanya.Dia juga mengungkapkan ada perusahaan yang baru akan memberi THR kepada pekerjanya dalam waktu dekat</p><p>“Dari hasil pemantauan pada beberapa perusahaan, rata-rata sudah menyalurkan atau membayarkan THR kepada semua karyawannya,” jelasnya.“Hanya ada beberapa perusahaan yang akan membayarkan pada hari ini dan paling lambat besok,” lanjut dia.Basuki menekankan semua pekerja wajib diberi THR meski masa kerjanya di bawah satu tahun.Dia menemukan ada beberapa perusahaan yang tak membayar THR pekerja karena masa kerjanya belum setahun</p><p>“Adapun perusahaan yang belum membayarkan THR kepada pekerja yang mempunyai masa kerja di bawah 1 tahun. Kami timbau harus membayarkan THR-nya secara proporsional berdasarkan lama masa kerjanya,” kata dia.Pembayaran THR itu diatur dalam Peraturan Pemerintah Nomor 36 Tahun 2021 tentang Pengupahan, Peraturan Menteri Ketenagakerjaan Nomor 6 Tahun 2016 tentang Tunjangan Hari Raya Keagamaan Bagi Pekerja/Buruh di Perusahaan.</p><p>Diatur pula di Surat Edaran Menteri Ketenagakerjaan Republik Indonesia Nomor M/2/HK.04/III/2024 Tentang Pelaksanaan Pemberian Tunjangan Hari Raya Keagamaan Tahun 2024 Bagi Pekerja/Buruh di Perusahaan.Selanjutnya, Surat Edaran Walikota Parepare No : 565/109/Disnaker, tanggal 27 Maret 2023 Tentang Pelaksanaan Pemberian Tunjangan Hari Raya (THR) Keagamaan Tahun 2024 Bagi Pekerja/Buruh di perusahaan.</p><p>Besaran THR keagamaan diberikan dengan ketentuan :Bagi pekerja/buruh yang telah mempunyai masa kerja 12 (dua belas) bulan secara terus menerus atau lebih, diberikan sebesar 1 (satu) bulan upah;Bagi pekerja/buruh yang mempunyai masa kerja 1 (satu) bulan secara terus menerus tetapi kurang dari 12 (dua belas) bulan, diberikan secara proposional sesuai masa kerja dengan perhitungan.</p>', '2024-04-05', 'Super Admin Disnaker', 'berita/Northern Lights5.jpg', NULL, 0, '2025-05-20 22:44:28', '2025-05-25 20:20:20'),
(10, 'Cari Kerja Kini Lebih Mudah dengan Sistem Informasi Ketenagakerjaan  ', '<p>Mencari kerja kini jauh lebih mudah dengansistem informasi ketenagakerjaan (sisnaker). Sistem ini mulai diaplikasikan tahun 2020 oleh Kementerian Ketenagakerjaan . Kepala Bidang Penempatan dan Pelatihan Ketenagakerjaan Disnaker Kota Parepare , La Ode Arwah Rahman mengemukakan, sisnaker merupakan platform sistem pelayanan ketenagakerjaan berbasis online untuk menyikapi tuntutan digitalisasi. Baca juga: Kota Parepare Jadi Daerah dengan Inovasi Terbaik di Sulsel Sisnaker, kata La Ode, mulai diterapkan sejak akhir tahun 2020. Hanya saja, masih banyak masyarakat belum mengetahui keberadaan aplikasi ini. “Saya kira masyarakat, khususnya para pencari kerja wajib mengetahui informasi ini. Aplikasinya sangat bagus dan sangat memudahkan serta komunikatif,” jelasnya , Kamis (8/4/2021).<br><br></p>', '2021-04-08', 'Super Admin Disnaker', 'berita/Relaxed_Mario.png', NULL, 0, '2025-05-20 22:47:54', '2025-05-25 20:19:54'),
(11, 'Pemkot Parepare akan Tindak Tegas Perusahaan Swasta yang Abaikan Hak Karyawan', '<p>Pihak Kantor Dinas Tenaga Kerja (Disnaker) Pemkot Parepare bakal bertindak tegas terhadap sejumlah perusahaan swasta yang dilaporkan tidak memberikan hak masyarakat yang menjadi karyawannya.</p><p>Itu ditegaskan Kabid H dan Jamsostek Disnaker Pemkot Parepare, Syafruddin Sjamsu Alam. Jumat, (26/5/2023)</p><p>“Ada sejumlah perusahaan yang akan kami panggil dan datangi untuk meminta pertanggungjawaban yang tidak memberikan hak masyarakat yang jadi karyawannya,” tegas Pallung sapaan Syafruddin Sjam.</p><p>Mantan Kabid Damkar Pemkot Parepare itu mengungkapkan, sejauh ini pihaknya mendapat laporan dan aduan langsung dari karyawan perusahaan tersebut.</p><p>“Tidak sedikit karyawan perusahaan yang ada di Parepare datang mengadu ke kantor kami. Mereka bawa bukti – bukti bahwa hak mereka tidak diberikan oleh perusahaan tempat mereka bekerja. Kita akan fasilitasi dan jika itu diabaikan makan kami rekomendasi ke Disnaker Provinsi agar segera ditutup,” kata Pallung.</p><p>Anak wali Kota Parepare pada masanya, Sjamsu Alam itu menegaskan bahwa sudah menjadi tanggungjawabnya dari pihak pemerintah daerah turun langsung menindaklanjuti persoalan yang dirasakan masyarakat.</p><p>“Bapak Wali Kota Taufan Pawe selalu menekankan terkait komitmen pemerintahannya. Seluruh jajaran termasuk kami Disnaker harus hadir di tengah masyarakat. Menindaklanjuti persoalan yang dialami warga dan memberikan solusi,” terang dia.</p><p>Syafruddin Sjam menambahkan, pihaknya juga mendapat laporan adanya perusahaan yang lalai memberikan hak pekerjanya terkait BPJS Ketenagakerjaan.</p><p>“Kami terima aduan puluhan karyawan di salah satu perusahan swasta yang tidak memberikan hak BPJS Ketenagakerjaan kepada karyawannya. Mereka umumnya sulit mengadu langsung ke pihak perusahaan karena takut di pecat,” tandasnya.</p>', '2025-05-12', 'Super Admin Disnaker', 'berita/Riding in a bus.png', NULL, 0, '2025-05-20 22:51:52', '2025-05-25 20:19:35'),
(12, 'Silaturahmi ke Perusahaan Swasta, Pemkot Parepare Jamin Pembinaan dan Perlindungan Tenaga Kerja', '<p>Bidang Hubungan Industrial dan Jaminan Sosial Tenaga Kerja Disnaker <a href=\"http://beritabaru.co/tag/kota-parepare/\">Parepare</a> silaturahmi dengan sejumlah perusahaan swasta.Hal itu dilakukan untuk melakukan pembinaan pengesehan peraturan perusahaan dan pendaftaran kerja sama.</p><p>“Jadi kami turun ke perusahaan dalam rangka pembinaan pengesehan peraturan perusahaan dan pendaftaran kerja bersama,” kata Kepala Bidang HI dan Jamsostek <a href=\"https://sulsel.beritabaru.co/tag/disnaker-parepare/\">Disnaker Parepare</a>, Safruddin Sjamsu Alam, Selasa (16/5/2023).“Kita juga melakukan pendataan dan informasi sarana HI dan jaminan sosial tenaga kerja serta pengupahan,” katanya.</p><p>Safruddin menjelaskan tujuan dari kegiatan tersebut dalam rangka pembinaan penerapan norma kerja dan perlindungan terhadap tenaga kerja.“Kita juga mendata jumlah perusahaan yang ada sekarang. Tujuannya, agar tercipta hubungan kerja yang harmonis berdasarkan peraturan dalam undang-undnag yang berlaku,” jelasnya.</p><p>Pihaknya menyebut kegiatan yang dilakukannya ini tidak terlepas dari arahan dan bimbingan dari pimpinan dalam hal ini Wali Kota Parepare Taufan Pawe. “Atas arahan dan bimbingan pimpinan, kami turun melakukan kegiatan sebagai tindak lanjut program pemerintah pusat terkait undang undang cipta kerja tahun 2023, dan juga sebagai program pemerintah daerah,” ungkapnya.</p>', '2025-05-21', 'Super Admin Disnaker', 'berita/Tokyo_Pink.png', NULL, 0, '2025-05-20 22:53:10', '2025-05-25 20:19:18'),
(13, 'Disnaker Sebut Ada 328 Ribu Pengangguran di Jakarta, 50% Lulusan SMA-SMK ', '<p>Dinas Tenaga Kerja, Transmigrasi, dan Energi (Disnakertransgi) Jakarta menyebut terdapat 328 ribu pengangguran di Jakarta. Sebanyak 50 persennya merupakan lulusan dari sekolah menengah atas (SMA) dan sekolah menengah kejuruan (SMK).<br>\"(Pengangguran di Jakarta) hampir 328 ribu itu rata-rata penduduk 50 persen dari SMK dan SMA, kami sudah profiling, ada juga yang S1, SD, dan SMP,\" kata Kepala Disnaker DKI Jakarta Hari Nugroho kepada wartawan di gedung DPRD Jakarta, Selasa (6/8/2024).<br>Baca juga:<br>PHK di Jakarta Tertinggi di RI, DKI Ungkap 5 Upaya Atasi Pengangguran<br>Hari menuturkan pihaknya telah melakukan pendataan profil lulusan SMA dan SMK yang saat ini masih menganggur untuk ikut pelatihan di Pusat Pelatihan Kerja Daerah (PPKD). Nantinya, setelah mengikuti pelatihan, calon pekerja akan dibekali sertifikat sebagai modal untuk melamar kerja.<br>\"Memang paling banyak Jakarta Timur. Nah Jakarta Timur sudah buat PPKD itu kami buka angkatan program unggulan sehingga dia bisa masuk ke sana, kami didik, kami latih, dapat sertifikat dan bisa (buat lamar) kerja,\" ungkapnya.<br>Meski setengah dari jumlah pengangguran merupakan lulusan sekolah, Hari pastikan jumlah pengangguran tahun ini menurun. \"Memang yang saya lihat dari 2021, 2022, 2023 itu turun grafik, angkanya pengangguran turun,\" imbuhnya.<br><br></p>', '2025-05-07', 'Super Admin Disnaker', 'berita/True Love.jpg', NULL, 0, '2025-05-20 22:54:38', '2025-05-25 20:19:04');

-- --------------------------------------------------------

--
-- Table structure for table `cache`
--

CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('laravel_cache_356a192b7913b04c54574d18c28d46e6395428ab', 'i:2;', 1748204658),
('laravel_cache_356a192b7913b04c54574d18c28d46e6395428ab:timer', 'i:1748204658;', 1748204658),
('laravel_cache_da4b9237bacccdf19c0760cab7aec4a8359010b0', 'i:1;', 1748204898),
('laravel_cache_da4b9237bacccdf19c0760cab7aec4a8359010b0:timer', 'i:1748204898;', 1748204898),
('laravel_cache_livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3', 'i:1;', 1748271454),
('laravel_cache_livewire-rate-limiter:a17961fa74e9275d529f489537f179c05d50c2f3:timer', 'i:1748271454;', 1748271454),
('laravel_cache_spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:13:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:28:\"view_visualization_dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:3;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:15:\"view_statistics\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:4;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:14:\"view_dashboard\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"manage_users\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:12:\"manage_roles\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:18:\"manage_permissions\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:6;a:4:{s:1:\"a\";i:7;s:1:\"b\";s:13:\"manage_berita\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:7;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:15:\"manage_lowongan\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:8;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:16:\"manage_kuesioner\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:9;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:11:\"export_data\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:10;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:12:\"view_reports\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:11;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:15:\"manage_settings\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}i:12;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:13:\"manage_admins\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:2:{i:0;i:3;i:1;i:4;}}}s:5:\"roles\";a:4:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"kadis\";s:1:\"c\";s:3:\"web\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:5:\"kabid\";s:1:\"c\";s:3:\"web\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:11:\"super_admin\";s:1:\"c\";s:3:\"web\";}i:3;a:3:{s:1:\"a\";i:4;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:3:\"web\";}}}', 1748285891);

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
-- Table structure for table `forgot_password_requests`
--

CREATE TABLE `forgot_password_requests` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(16) NOT NULL,
  `nama_lengkap` varchar(255) NOT NULL,
  `nomor_telepon` varchar(255) NOT NULL,
  `ktp_file` varchar(255) DEFAULT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `keterangan` text DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `password_terakhir` varchar(255) DEFAULT NULL,
  `reset_by` varchar(255) DEFAULT NULL,
  `reset_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `informasi_lowongan`
--

CREATE TABLE `informasi_lowongan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `admin_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID admin yang membuat lowongan',
  `user_id` bigint(20) UNSIGNED DEFAULT NULL COMMENT 'ID pengguna AKB yang membuat lowongan',
  `judul` varchar(255) NOT NULL,
  `tanggal` date NOT NULL,
  `deskripsi` text NOT NULL,
  `jenis_lowongan` enum('dalam_negeri','luar_negeri') NOT NULL,
  `perusahaan` varchar(255) NOT NULL COMMENT 'Nama perusahaan/instansi yang membuka lowongan',
  `lokasi` varchar(255) NOT NULL COMMENT 'Lokasi penempatan kerja',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `posisi` varchar(255) DEFAULT NULL COMMENT 'Posisi atau jabatan yang ditawarkan',
  `gaji` varchar(255) DEFAULT NULL COMMENT 'Informasi gaji yang ditawarkan',
  `kualifikasi` text NOT NULL COMMENT 'Kualifikasi/persyaratan pelamar',
  `jenis_pekerjaan` enum('penuh_waktu','paruh_waktu','magang','kontrak','freelance') NOT NULL DEFAULT 'penuh_waktu' COMMENT 'Jenis pekerjaan yang ditawarkan',
  `batas_pendaftaran` date DEFAULT NULL COMMENT 'Batas akhir pendaftaran',
  `link_pendaftaran` varchar(255) DEFAULT NULL COMMENT 'Link untuk melamar pekerjaan',
  `kontak` varchar(255) DEFAULT NULL COMMENT 'Nomor kontak atau narahubung',
  `poster` varchar(255) DEFAULT NULL COMMENT 'Poster atau flyer lowongan',
  `status` enum('aktif','ditutup') NOT NULL DEFAULT 'aktif' COMMENT 'Status lowongan aktif atau ditutup',
  `keterangan` varchar(255) DEFAULT NULL COMMENT 'Diterima/Ditolak',
  `rejection_reason` text DEFAULT NULL COMMENT 'Alasan penolakan lowongan oleh admin'
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `informasi_lowongan`
--

INSERT INTO `informasi_lowongan` (`id`, `admin_id`, `user_id`, `judul`, `tanggal`, `deskripsi`, `jenis_lowongan`, `perusahaan`, `lokasi`, `created_at`, `updated_at`, `posisi`, `gaji`, `kualifikasi`, `jenis_pekerjaan`, `batas_pendaftaran`, `link_pendaftaran`, `kontak`, `poster`, `status`, `keterangan`, `rejection_reason`) VALUES
(1, NULL, 3, 'Duta listrik parepare', '2025-04-25', '<p>admin / karyawan toko</p>', 'dalam_negeri', 'toko duta listrik', 'parepare', '2025-05-20 23:17:35', '2025-05-25 19:01:54', 'admin & karyawan toko', 'Rp1.000.000', '<ul><li>wanita untuk admin</li><li>pria untuk karyawan toko</li><li>usia min 18 thn max 30 thn</li><li>mampu bekerja sama dengan tim</li><li>dapat bekerja dibawa tekanan</li><li>juju, bertanggung jawab dan disiplin</li><li>full time kerja (diutamakan sdg tidak kuliah)</li></ul>', 'penuh_waktu', '2025-06-07', 'https://www.instagram.com/p/DI21qRxT1dd/?igsh=MTN6MzZ4Y2ttZmxjeQ== ', '0823 4747 7657', 'lowongan-posters/01JVR37SKWV5TKPQDDX1BHWM2J.jpg', 'aktif', 'Diterima', 'jelek'),
(2, NULL, 3, 'We\'re hiring Unit Head development', '2025-03-19', '<p>Mengadakan dan mengendalikan alat alat safety membuat prosedur terkait dengan keselamatan kerja, melakukan pengawasan terhadap kinerja dokter, medical operator cctv dan security</p>', 'dalam_negeri', 'Mayora', 'jawa, sumatra, sulawesi', '2025-05-20 23:28:02', '2025-05-21 18:36:41', 'Unit Head development program HSE', 'Rp4.000.000', '<ul><li>usia maks 25 tahun</li><li>pendidikan min D4/S1 Teknik lingkungan</li><li>IPK min 3.00</li><li>Terbuka untuk fresh graduate</li><li>memiliki sertifikat AK3 Umum dan Memahami HIRADC,JSA SMK 3/ work permit, UKl dan UPL</li><li>Bersedia bekerja dengan sistem shift (3 Shift)</li><li>Bersedia ikatan dines selama 2 tahun</li><li>Bersedia untuk dipindah tugas sesuai dengan area yang menjadi kebutuhan perusahaan</li></ul><p><br></p>', 'penuh_waktu', '2025-05-29', 'https://www.instagram.com/p/DI2GwQqz8X-/?igsh=N2Z5b3J5eDEydXc1 ', 'hrd.pasuruan2@mayora.co.id', 'lowongan-posters/01JVR3TY5T90YSZTW6VWZ1G612.jpg', 'aktif', 'Diterima', NULL),
(3, NULL, 3, 'WE ARE HIRING BUSINESS CONSULTANT', '2025-05-21', '<p>Benefit :&nbsp;</p><ul><li>jenjang karir</li><li>mentoring dan pelatihan&nbsp;</li><li>tunjangan bulanan</li></ul>', 'dalam_negeri', 'PEVESINDO', 'batara bira baddoka (makassar), parepsare', '2025-05-20 23:37:28', '2025-05-25 20:29:41', 'business consultant', 'Rp1.000.000', '<ul><li>Muslim/Muslimah&nbsp;</li><li>fresh graduate&nbsp;</li><li>Memiliki kendaraan dan SIM c</li><li>Mempunyai kemampuan dan komunikasi yang baik&nbsp;</li><li>Siap bekerja dengan target</li><li>Siap Ditempatkan di seluruh cabang&nbsp; Pevesindo</li></ul><p><br></p>', 'penuh_waktu', '2025-05-31', 'https://www.instagram.com/p/DJ3PolsTAKP/?igsh=MTVnMzlxeGd0YXVpag==', '0811 4255 0008', 'lowongan-posters/p3JlSGyTUBvcb5CgMOzPL5oXS8f9DxD4C2AcsjRv.jpg', 'aktif', 'Diterima', NULL),
(4, NULL, 3, 'HRGA Manager PT Golden Roof Polymer', '2025-05-22', '<p>&nbsp;Responsible for the full employee lifecycle including recruitment, onboarding, training and development, performance management, and employee relations</p><p>·&nbsp; &nbsp; &nbsp; Developing automation within the HR function and creating more efficient, effective, and accurate work processes</p><p>·&nbsp; &nbsp; &nbsp; Developing and implementing HR policies, procedures and programs to support the company\'s business objective, ensure compliance with labor laws and regulations</p><p>·&nbsp; &nbsp; &nbsp; Ensuring the accuracy of employee database and payroll administration</p><p>·&nbsp; &nbsp; &nbsp; Collaborated the employee engagement initiatives to foster a positive and productive work culture</p><p>·&nbsp; &nbsp; &nbsp; Managing the HR team and ensuring the efficient delivery of HR services across the organization</p><p>·&nbsp; &nbsp; &nbsp; Analyzing HR data and metrics to identify trends and make data-driven recommendations</p><p>·&nbsp; &nbsp; &nbsp; Collaborating cross-functionally to drive organizational change and continuous improvement</p><p>·&nbsp; &nbsp; &nbsp; In-depth knowledge of labor law, company law, and regulatory compliance</p><p>·&nbsp; &nbsp; &nbsp; Has excellent knowledge in HR generalist role’s (Recruitment/HRIS/Comben/OD/HRBP/IR/HR Policy)&nbsp;</p>', 'dalam_negeri', 'PT Golden Roof Polymer', 'Makassar', '2025-05-21 18:41:52', '2025-05-25 20:29:20', 'Konsultasi & HR Umum (Sumber Daya Manusia & Perekrutan)', 'Rp7.000.000', '<p>&nbsp;</p><p>Maximum age 38 years old</p><p>·&nbsp; &nbsp; &nbsp; Education minimum S1 Management, Psychology, Law.</p><p>·&nbsp; &nbsp; &nbsp; Minimum 3 years of experience in the same position</p><p>·&nbsp; &nbsp; &nbsp; Proficient in English (oral and written) and Proficient in Mandarin (oral and written) is a plus point.</p><p>·&nbsp; &nbsp; &nbsp; Understand business law, employment, Mastering the use of MS Office &amp; HRIS System</p><p>·&nbsp; &nbsp; &nbsp; Have a leadership spirit and broad insight</p><p>·&nbsp; &nbsp; &nbsp; Honest, disciplined, assertive and can work together with the team</p><p>·&nbsp; &nbsp; &nbsp; Up-to-date on legal changes (latest laws and regulations)</p><p>·&nbsp; &nbsp; &nbsp; Able to make budgeting by considering cost effectiveness and efficiency</p><p>·&nbsp; &nbsp; &nbsp; Create and evaluate Company Regulations</p><p>·&nbsp; &nbsp; &nbsp; Understand Labor Law</p><p>·&nbsp; &nbsp; &nbsp; Can join immediately&nbsp;</p>', 'penuh_waktu', '2025-06-07', 'https://id.jobstreet.com/id/job/84239647/apply?sol=4bea735d13a78e69738e52ea1c8f348a6a65f4d7', '0893456785678', 'lowongan-posters/01JVT5VNBE69CGNXPKF28KMXDK.jpg', 'aktif', 'Diterima', NULL),
(5, 1, NULL, 'CIMB Niaga Teller CIPTA - Makassar', '2025-05-22', '<p>&nbsp;</p><p>Program CIPTA (CIMB Niaga Teller Internship Program) hadir untuk kamu para lulusan Diploma yang semangat #KejarMimpi untuk melanjutkan career. Melalui CIPTA, kamu akan dikembangkan di dunia perbankan dan berlatih sebagai Teller CIMB Niaga. CIMB Niaga menyediakan uang saku dan bantuan beasiswa untuk kamu yang lulus program CIPTA.</p><p><br>&nbsp;</p>', 'dalam_negeri', 'PT CIMB Niaga Tbk ', 'Makassar', '2025-05-21 18:44:27', '2025-05-25 20:23:38', 'Perbankan – Ritel/Cabang (Perbankan & Layanan Finansial)', NULL, '<p>&nbsp;</p><p><strong>Kualifikasi umum:</strong></p><ul><li>Lulusan minimal <strong>D3 semua jurusan</strong> dengan <strong>IPK minimal 2.75</strong></li><li>Usia <strong>maksimal 26 tahun</strong></li><li>Ramah (Friendly), Hangat (Warm), dan Jujur</li><li>Teliti, disiplin, memiliki motivasi tinggi menjadi bankers, dan service oriented</li><li>Mampu berbahasa Inggris secara lisan ataupun tulisan</li><li>Memiliki integritas yang tinggi</li><li>Cerdas digital</li><li>Memiliki kemampuan administrasi</li><li>Penempatan : <strong>Kota Makassar</strong></li></ul><p>&nbsp;</p>', 'penuh_waktu', '2025-06-07', 'https://id.jobstreet.com/id/job/84248818/apply?sol=77d5722dedc2bd07a4092cf577385b9a702f3029', NULL, 'lowongan-posters/01JW4HV0VMQXD9XTQGESFBR3Q0.png', 'aktif', 'Diterima', NULL),
(6, 1, NULL, 'Restaurant Manager', '2025-05-22', '<p>&nbsp;</p><p><strong>About the role</strong><br><br>Gyu-kaku - A world class Japanese BBQ brand, is the leading premium all-you-can-eat restaurant, known for top-tier quality and excellent service. With one successful outlet in Makassar, we are preparing for expansion and looking for a strong, visionary Restaurant Manager to take care our brand and introduce it to a wider market in Makassar.</p><p>As a Restaurant Manager at Gyu-kaku, you will be responsible for overseeing the day-to-day operations of our restaurant in Makassar, Sulawesi Selatan. This is a full-time position that requires strong leadership, excellent customer service skills, and a passion for the hospitality industry.</p><p><strong>What you\'ll be doing</strong></p><ul><li>Manage and coordinate all restaurant staff, including servers, cooks, and hosts, to ensure efficient and seamless service</li><li>Develop and implement strategies to improve customer satisfaction, increase revenue, and optimise operational efficiency</li><li>Monitor food and beverage quality, as well as inventory, to maintain high standards and control costs</li><li>Handle customer complaints and concerns in a professional and timely manner</li><li>Ensure compliance with all relevant health, safety, and licensing regulations</li><li>Participate in the development and implementation of marketing and promotional activities to attract new customers</li><li>Analyse financial data and prepare reports to track the restaurant\'s performance</li><li>Collaborate with the broader management team to contribute to the overall success of the business</li></ul><p>&nbsp;</p>', 'dalam_negeri', 'PT Ricklean Nutri Guna ', 'Makassar', '2025-05-21 18:47:20', '2025-05-25 20:23:20', 'Manajemen (Hospitaliti & Pariwisata)', 'Rp7.000.000', '<p>&nbsp;</p><p><strong>What we\'re looking for</strong></p><ul><li>Minimum 3 years of experience in a similar restaurant management role</li><li>Strong leadership, communication, and problem-solving skills</li><li>Excellent customer service orientation and the ability to build relationships with a diverse range of stakeholders</li><li>Proficient in financial management, including budgeting, cost control, and reporting</li><li>Demonstrable knowledge of food safety, health, and safety regulations</li><li>Passionate about the hospitality industry and committed to delivering an exceptional dining experience</li><li>Ability to work flexibly, including evenings and weekends, to meet the demands of the business</li></ul><p>&nbsp;</p>', 'penuh_waktu', '2025-06-05', 'https://id.jobstreet.com/id/job/84320040/apply?sol=7ea40fd4c0b96f33fe61148d7eabdbda19b35cfe', NULL, 'lowongan-posters/01JW4HTF0PYHTBE6E14S8YV5NB.jpg', 'aktif', 'Diterima', NULL);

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
-- Table structure for table `kuesioners`
--

CREATE TABLE `kuesioners` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `kk` varchar(255) NOT NULL,
  `latar_belakang_pendidikan` varchar(255) NOT NULL,
  `pengalaman_kerja` text DEFAULT NULL,
  `keterampilan_saat_ini` text DEFAULT NULL,
  `keterampilan_diharapkan` text DEFAULT NULL,
  `minat_luar_negeri` tinyint(1) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `kuesioners`
--

INSERT INTO `kuesioners` (`id`, `user_id`, `kk`, `latar_belakang_pendidikan`, `pengalaman_kerja`, `keterampilan_saat_ini`, `keterampilan_diharapkan`, `minat_luar_negeri`, `created_at`, `updated_at`) VALUES
(6, 44, '7201120207020001', 'Tamat SMA/Sederajat', '5 tahun sebagai buruh', 'Plasteran', 'Bahasa Inggris', 1, '2025-05-21 13:59:29', '2025-05-21 13:59:29'),
(7, 43, '7201120207020005', 'Tamat SMA/Sederajat', '3 tahun sebagai nelayan', 'Menjaring Ikan', 'Mengoperasikan Kapal', 1, '2025-05-21 14:00:25', '2025-05-21 14:00:25'),
(8, 42, '7201120207020009', 'Tamat SMA/Sederajat', '0.5 tahun sebagai karyawan alfamart', 'Bahasa Inggris', 'Akuntansi', 1, '2025-05-21 14:01:25', '2025-05-21 14:01:25'),
(9, 40, '7201120207020008', 'Tamat SMA/Sederajat', '7 tahun sebagai pengusaha ayam', 'Memasak', 'Akuntansi', 1, '2025-05-21 14:03:24', '2025-05-21 14:03:24'),
(10, 39, '7201120207020011', 'Magister (S2)', '3 tahun sebagai perawat', 'Merawat Pasien', 'Memasak', 1, '2025-05-21 14:05:41', '2025-05-21 14:05:41'),
(11, 37, '7201120207020013', 'Doktor (S3)', '6 tahun sebagai dokter', 'Memasak, Mengoperasikan Komputer, Ahli Bedah, Farmasi', 'Bahasa Inggris, Bahasa Jepang', 1, '2025-05-21 17:21:56', '2025-05-21 17:21:56'),
(12, 36, '7201120207020113', 'Magister (S2)', '12 tahun sebagai pengusaha bahan makanan', 'Organisasi Barang, Ilmu Padi', 'Bahasa Jepang, Operasi Alat Berat, Bahasa Inggris', 1, '2025-05-21 17:47:17', '2025-05-21 17:47:17'),
(13, 26, '7201120207020143', 'Magister (S2)', '1 tahun sebagai guru sekolah dasar', 'Mengajar, Bahasa Inggris, Bahasa Arab, Matematika', 'Bahasa Jepang, Memasak', 1, '2025-05-21 17:54:53', '2025-05-21 17:54:53'),
(14, 29, '7201120207020999', 'Tamat SMA/Sederajat', '2 tahun mengajar sebagai guru kursus bahasa inggris', 'Bahasa Inggris, Public Speaking', 'Bahasa Jepang, Memasak, Mengemudi, Menyanyi', 1, '2025-05-21 18:00:31', '2025-05-21 18:00:31'),
(15, 30, '7201120207021102', 'Doktor (S3)', '8 tahun sebagai dosen', 'Mechanical Engineering, Kimia, Matematika, Public Speaking, Bahasa Inggris, Akuntansi, Bisnis', 'Bahasa Jepang, Aero Engineer, Space Engineer', 1, '2025-05-21 18:14:48', '2025-05-21 18:14:48'),
(16, 31, '7201120208090002', 'Sarjana/Diploma (S1/D4)', '1 Tahun sebagai guru', 'Mengajar, Bahasa Inggris, Bahasa Arab, Matematika, Biologi, Sejarah, Public Speaking', 'Puisi, Menyair, Menyanyi, Memasak, Musik', 0, '2025-05-21 18:16:30', '2025-05-21 18:16:30'),
(17, 32, '7201120209080003', 'Tidak Tamat SD/Sederajat', '11 tahun sebagai nelayan', 'Menangkap Ikan, Menjaring Ikan, Memancing, Memperbaiki Perahu, Membuat Perahu', 'Operasi Alat Berat, Operasi Kapal Besar, Managemen Waktu', 0, '2025-05-21 18:18:15', '2025-05-21 18:18:15'),
(18, 33, '7201120207029903', 'Tamat SD/Sederajat', '5 tahun sebagai pedagang ikan', 'Fillet Ikan', 'Menjahit, Memasak, Memanggang Kue, Frosting Kue', 0, '2025-05-21 18:23:15', '2025-05-21 18:23:15'),
(19, 34, '7201120207020888', 'Tamat SMP/Sederajat', '8 tahun sebagai nelayan', 'Menangkap Udang, Menangkap Ikan, Memperbaiki Perahu, Membuat Jaring', 'Bahasa Jepang, Fillet Ikan', 1, '2025-05-21 18:24:39', '2025-05-21 18:24:39');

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
(1, '2024_05_01_000000_create_cache_table', 1),
(2, '2024_05_01_000000_create_sessions_table', 1),
(3, '2024_05_01_000001_create_users_table', 1),
(4, '2024_05_01_000002_create_profil_angkatan_kerja_table', 1),
(5, '2024_05_01_000004_create_beritas_table', 1),
(6, '2024_05_01_000005_create_informasi_lowongan_table', 1),
(7, '2025_05_01_084752_create_permission_tables', 1),
(8, '2025_05_01_085826_create_personal_access_tokens_table', 1),
(9, '2025_05_02_004420_create_kuesioners_table', 1),
(10, '2025_05_06_224029_add_gambar_to_beritas_table', 1),
(11, '2025_05_11_170000_create_activity_logs_table', 1),
(12, '2025_05_12_080740_add_fields_to_informasi_lowongan_table', 1),
(13, '2025_05_12_082550_update_informasi_lowongan_table_for_job_vacancies', 1),
(14, '2025_05_12_083540_add_missing_columns_to_informasi_lowongan', 1),
(15, '2025_05_18_021524_create_pengaduan_table', 1),
(16, '2025_05_18_170944_update_pengaduan_table_add_lampiran_column', 1),
(17, '2025_05_19_200728_add_kadis_kabid_roles', 1),
(18, '2025_05_19_200957_add_kadis_kabid_to_role_enum', 1),
(19, '2025_05_20_090955_create_forgot_password_requests_table', 1),
(20, '2025_05_20_103139_add_ktp_file_to_forgot_password_requests', 1),
(21, '2025_05_20_110411_create_jobs_table', 1),
(22, '2025_05_20_113746_add_reset_password_columns_to_forgot_password_requests_table', 1),
(23, '2025_05_20_134555_add_ktp_file_to_forgot_password_requests_table', 1),
(24, '2025_05_23_214425_add_keterangan_to_informasi_lowongan_table', 2),
(25, '2025_05_24_085913_add_user_id_to_informasi_lowongan_table', 2),
(26, '2025_05_24_232558_add_rejection_reason_to_informasi_lowongan_table', 2);

-- --------------------------------------------------------

--
-- Table structure for table `model_has_permissions`
--

CREATE TABLE `model_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Table structure for table `model_has_roles`
--

CREATE TABLE `model_has_roles` (
  `role_id` bigint(20) UNSIGNED NOT NULL,
  `model_type` varchar(255) NOT NULL,
  `model_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 18),
(2, 'App\\Models\\User', 19),
(2, 'App\\Models\\User', 20),
(2, 'App\\Models\\User', 21),
(2, 'App\\Models\\User', 22),
(2, 'App\\Models\\User', 23),
(3, 'App\\Models\\User', 1),
(4, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 1),
(5, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 3),
(5, 'App\\Models\\User', 4),
(5, 'App\\Models\\User', 5),
(5, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 7),
(5, 'App\\Models\\User', 8),
(5, 'App\\Models\\User', 9),
(5, 'App\\Models\\User', 10),
(5, 'App\\Models\\User', 11),
(5, 'App\\Models\\User', 12),
(5, 'App\\Models\\User', 13),
(5, 'App\\Models\\User', 14),
(5, 'App\\Models\\User', 15),
(5, 'App\\Models\\User', 16),
(5, 'App\\Models\\User', 17),
(5, 'App\\Models\\User', 18),
(5, 'App\\Models\\User', 19),
(5, 'App\\Models\\User', 20),
(5, 'App\\Models\\User', 21),
(5, 'App\\Models\\User', 22),
(5, 'App\\Models\\User', 23),
(5, 'App\\Models\\User', 24),
(5, 'App\\Models\\User', 25),
(5, 'App\\Models\\User', 26),
(5, 'App\\Models\\User', 27),
(5, 'App\\Models\\User', 28),
(5, 'App\\Models\\User', 29),
(5, 'App\\Models\\User', 30),
(5, 'App\\Models\\User', 31),
(5, 'App\\Models\\User', 32),
(5, 'App\\Models\\User', 33),
(5, 'App\\Models\\User', 34),
(5, 'App\\Models\\User', 35),
(5, 'App\\Models\\User', 36),
(5, 'App\\Models\\User', 37),
(5, 'App\\Models\\User', 38),
(5, 'App\\Models\\User', 39),
(5, 'App\\Models\\User', 40),
(5, 'App\\Models\\User', 41),
(5, 'App\\Models\\User', 42),
(5, 'App\\Models\\User', 43),
(5, 'App\\Models\\User', 44),
(5, 'App\\Models\\User', 45),
(5, 'App\\Models\\User', 46),
(5, 'App\\Models\\User', 47),
(5, 'App\\Models\\User', 48),
(5, 'App\\Models\\User', 49),
(5, 'App\\Models\\User', 50),
(5, 'App\\Models\\User', 51),
(5, 'App\\Models\\User', 52),
(5, 'App\\Models\\User', 53),
(5, 'App\\Models\\User', 54),
(5, 'App\\Models\\User', 55),
(5, 'App\\Models\\User', 56),
(5, 'App\\Models\\User', 57),
(5, 'App\\Models\\User', 58),
(5, 'App\\Models\\User', 59);

-- --------------------------------------------------------

--
-- Table structure for table `pengaduan`
--

CREATE TABLE `pengaduan` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `judul` varchar(255) NOT NULL,
  `deskripsi` text NOT NULL,
  `nama_pelapor` varchar(255) NOT NULL,
  `nik` varchar(16) NOT NULL,
  `kecamatan` varchar(255) NOT NULL,
  `kelurahan` varchar(255) NOT NULL,
  `no_telepon` varchar(20) NOT NULL,
  `lampiran_path` varchar(255) DEFAULT NULL,
  `status` enum('menunggu','diproses','selesai') NOT NULL DEFAULT 'menunggu',
  `tanggapan` text DEFAULT NULL,
  `ditutup_pada` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `pengaduan`
--

INSERT INTO `pengaduan` (`id`, `user_id`, `judul`, `deskripsi`, `nama_pelapor`, `nik`, `kecamatan`, `kelurahan`, `no_telepon`, `lampiran_path`, `status`, `tanggapan`, `ditutup_pada`, `created_at`, `updated_at`) VALUES
(3, 42, 'Kesenjangan Gaji Karyawan', 'Saya merasa gaji saya lebih kecil dibandingkan karyawan lain.', 'Fajar Nugroho', '7372021912970017', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 14:02:03', '2025-05-21 14:02:03'),
(4, 40, 'Butuh bantuan kandang ayam', 'Saya butuh satu set kandang ayam, ayam saya sekarang terlalu banyak sehingga membutuhkan kandang baru agar ayam tidak mati karena stress', 'Yoga Firmansyah', '7372040808820015', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 14:04:27', '2025-05-21 14:04:27'),
(5, 37, 'Pengaduan terkait pelanggaran hak tenaga medis', 'Kepada\r\nYth. Kepala Dinas Tenaga Kerja Kota Parepare\r\ndi Tempat\r\n\r\nDengan hormat,\r\nSaya,\r\nNama: dr. Nabila Kartika\r\nJabatan: Dokter Umum\r\n\r\nDengan ini saya mengajukan pengaduan kepada Dinas Tenaga Kerja Kota Parepare atas dugaan pelanggaran hak tenaga kerja medis yang saya alami, dengan rincian sebagai berikut:\r\n1. Gaji saya untuk bulan Januari hingga Maret 2025 belum dibayarkan hingga saat ini, tanpa alasan yang jelas dari pihak rumah sakit.\r\n2. Saya dijadwalkan bekerja lebih dari 12 jam per hari secara terus-menerus selama dua minggu, tanpa diberikan uang lembur maupun waktu istirahat yang memadai, padahal dalam kontrak disebutkan maksimal 8 jam kerja per hari.\r\n\r\nSaya merasa bahwa hak saya sebagai tenaga kerja, terutama sebagai tenaga medis yang bekerja dalam situasi tekanan tinggi dan risiko tinggi, tidak dipenuhi oleh pihak rumah sakit. Saya telah mencoba mengomunikasikan hal ini dengan bagian HRD namun tidak mendapat tanggapan yang memadai.\r\n\r\nUntuk itu, saya memohon agar Disnaker dapat:\r\n\r\nMelakukan mediasi dengan pihak rumah sakit,\r\n\r\nMemastikan hak-hak saya dipenuhi sesuai UU Ketenagakerjaan,\r\n\r\nMemberikan arahan hukum jika perlu dilakukan jalur hukum lebih lanjut.\r\n\r\nDemikian pengaduan ini saya sampaikan. Atas perhatian dan tindak lanjut dari Dinas Tenaga Kerja, saya ucapkan terima kasih.', 'Nabila Kartika', '7372030507980012', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 17:44:27', '2025-05-21 17:44:27'),
(6, 36, 'Pengaduan terkait ketidakpatuhan tenaga kerja terhadap perjanjian kerja dan kerugian usaha', 'Salah satu karyawan saya, atas nama M. Sahrul, bagian logistik, secara sepihak berhenti bekerja tanpa pemberitahuan dan membawa barang perusahaan (beras 2 karung dan uang tunai sebesar Rp1.300.000) yang sampai sekarang belum dikembalikan. Karyawan tersebut juga diketahui menyalahgunakan kendaraan operasional untuk kepentingan pribadi, serta menolak menyelesaikan pekerjaan pada jam kerja yang telah disepakati. \r\n\r\nSaya mengalami kerugian secara materiil dan operasional akibat tindakan oknum pekerja tersebut. Selain itu, tindakan tersebut juga berdampak terhadap kelancaran distribusi bahan pokok yang sangat dibutuhkan masyarakat. Saya telah mencoba menyelesaikan secara kekeluargaan namun tidak ada itikad baik.\r\n\r\nDengan ini saya memohon:\r\n\r\nBantuan Disnaker untuk memediasi dan memanggil pihak terkait,\r\n\r\nPenjelasan prosedur hukum atas pelanggaran perjanjian kerja,\r\n\r\nPerlindungan hukum sebagai pengusaha kecil terhadap tindakan tidak bertanggung jawab dari tenaga kerja.\r\n\r\nDemikian pengaduan ini saya sampaikan dengan harapan ada tindak lanjut sesuai hukum yang berlaku.', 'Fauzan', '7372041203940011', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 17:49:30', '2025-05-21 17:49:30'),
(7, 26, 'Pengaduan terkait pelanggaran hak tenaga pendidik', 'Dengan ini mengajukan pengaduan kepada Dinas Tenaga Kerja Kota Parepare atas dugaan pelanggaran hak dan perlakuan tidak adil sebagai tenaga kerja di bidang pendidikan, dengan rincian sebagai berikut:\r\n1. Sejak bulan Februari hingga April 2025, saya tidak menerima honor mengajar meskipun sudah memenuhi jam mengajar sesuai kontrak.\r\n2. Sejak mulai mengajar pada Juli 2024, saya tidak pernah diberikan kontrak kerja atau surat keputusan sebagai guru honorer, sehingga tidak ada kejelasan status kerja.\r\n3. Saya diberikan tanggung jawab mengajar di 4 kelas paralel dan tambahan tugas administrasi sekolah di luar jam kerja, namun tanpa kompensasi atau insentif.\r\n\r\nSaya merasa telah melaksanakan kewajiban saya sebagai tenaga pendidik dengan penuh tanggung jawab dan integritas. Namun hak-hak saya sebagai pekerja tidak dihargai, bahkan diperlakukan tidak adil dan tidak profesional.\r\n\r\nSaya memohon agar:\r\n\r\nDinas Tenaga Kerja dapat membantu memediasi permasalahan ini,\r\n\r\nAda kejelasan terkait status kerja guru honorer,\r\n\r\nDiberikan perlindungan hukum terhadap ancaman pemutusan kerja sepihak.\r\n\r\nDemikian pengaduan ini saya buat agar menjadi perhatian dan dapat ditindaklanjuti sesuai ketentuan hukum yang berlaku. Atas perhatian dan bantuan Bapak/Ibu, saya ucapkan terima kasih.', 'Andi Rizky Pratama', '7372041203010001', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 17:57:01', '2025-05-21 17:57:01'),
(8, 28, 'Pengaduan terhadap karyawan yang melanggar perjanjian kerja', 'Saya selaku pemilik usaha UD Sumber Rezeki, yang bergerak di bidang distribusi bahan makanan, mengajukan pengaduan terkait salah satu karyawan kami atas nama M. Sahrul, bagian logistik, yang telah berhenti bekerja secara sepihak tanpa pemberitahuan.\r\n\r\nSelain itu, yang bersangkutan membawa barang milik usaha berupa beras dan sejumlah uang tunai yang belum dikembalikan. Kami telah mencoba menyelesaikan secara kekeluargaan, namun tidak ada itikad baik dari yang bersangkutan.\r\n\r\nMohon bantuan dari Disnaker untuk memediasi dan memberikan arahan hukum yang tepat atas kejadian ini.\r\n\r\nDemikian laporan ini kami sampaikan. Atas perhatian dan bantuannya, kami ucapkan terima kasih.', 'Muhammad Abdul Fiqran', '7372021506000003', '', '', '', NULL, 'menunggu', NULL, NULL, '2025-05-21 17:58:52', '2025-05-21 17:58:52');

-- --------------------------------------------------------

--
-- Table structure for table `permissions`
--

CREATE TABLE `permissions` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'view_visualization_dashboard', 'web', '2025-05-20 22:10:10', '2025-05-20 22:10:10'),
(2, 'view_statistics', 'web', '2025-05-20 22:10:10', '2025-05-20 22:10:10'),
(3, 'view_dashboard', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(4, 'manage_users', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(5, 'manage_roles', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(6, 'manage_permissions', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(7, 'manage_berita', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(8, 'manage_lowongan', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(9, 'manage_kuesioner', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(10, 'export_data', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(11, 'view_reports', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(12, 'manage_settings', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(13, 'manage_admins', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11');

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
-- Table structure for table `profil_angkatan_kerja`
--

CREATE TABLE `profil_angkatan_kerja` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `status_pekerjaan` varchar(255) NOT NULL,
  `profesi_lain` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `profil_angkatan_kerja`
--

INSERT INTO `profil_angkatan_kerja` (`id`, `user_id`, `status_pekerjaan`, `profesi_lain`, `created_at`, `updated_at`) VALUES
(6, 26, 'Bekerja', 'Guru', '2025-05-21 05:20:52', '2025-05-21 05:20:52'),
(7, 27, 'Bekerja', 'Pengusaha', '2025-05-21 05:22:19', '2025-05-21 05:22:19'),
(8, 28, 'Bekerja', 'Pengusaha', '2025-05-21 05:23:35', '2025-05-21 05:23:35'),
(9, 29, 'Bekerja', 'Guru Kursus', '2025-05-21 05:26:12', '2025-05-21 05:26:12'),
(10, 30, 'Bekerja', 'Dosen', '2025-05-21 05:27:17', '2025-05-21 05:27:17'),
(11, 31, 'Bekerja', 'Guru', '2025-05-21 05:28:33', '2025-05-21 05:28:33'),
(12, 32, 'Bekerja', 'Nelayan', '2025-05-21 05:29:54', '2025-05-21 05:29:54'),
(13, 33, 'Bekerja', 'Penjual Ikan', '2025-05-21 05:30:59', '2025-05-21 05:30:59'),
(14, 34, 'Bekerja', 'Nelayan', '2025-05-21 05:31:59', '2025-05-21 05:31:59'),
(15, 35, 'Bekerja', 'Butik Owner', '2025-05-21 05:33:07', '2025-05-21 05:33:07'),
(16, 36, 'Bekerja', 'Pengusaha', '2025-05-21 05:36:31', '2025-05-21 05:36:31'),
(17, 37, 'Bekerja', 'Dokter', '2025-05-21 05:38:08', '2025-05-21 05:38:08'),
(18, 38, 'Bekerja', 'Streamer', '2025-05-21 05:39:27', '2025-05-21 05:39:27'),
(19, 39, 'Bekerja', 'Perawat', '2025-05-21 05:40:56', '2025-05-21 05:40:56'),
(20, 40, 'Bekerja', 'Pengusaha', '2025-05-21 05:42:50', '2025-05-21 05:42:50'),
(21, 41, 'Bekerja', 'Desainer Grafis', '2025-05-21 05:43:48', '2025-05-21 05:43:48'),
(22, 42, 'Bekerja', 'Teknisi Elektronik', '2025-05-21 05:45:04', '2025-05-21 05:45:04'),
(23, 43, 'Bekerja', 'Akuntan', '2025-05-21 05:46:15', '2025-05-21 05:46:15'),
(24, 44, 'Bekerja', 'Sopir', '2025-05-21 05:47:28', '2025-05-21 05:47:28');

-- --------------------------------------------------------

--
-- Table structure for table `roles`
--

CREATE TABLE `roles` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `name` varchar(255) NOT NULL,
  `guard_name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'kadis', 'web', '2025-05-20 22:10:10', '2025-05-20 22:10:10'),
(2, 'kabid', 'web', '2025-05-20 22:10:10', '2025-05-20 22:10:10'),
(3, 'super_admin', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(4, 'admin', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11'),
(5, 'user', 'web', '2025-05-20 22:10:11', '2025-05-20 22:10:11');

-- --------------------------------------------------------

--
-- Table structure for table `role_has_permissions`
--

CREATE TABLE `role_has_permissions` (
  `permission_id` bigint(20) UNSIGNED NOT NULL,
  `role_id` bigint(20) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(1, 2),
(1, 3),
(2, 1),
(2, 2),
(2, 3),
(2, 4),
(3, 3),
(3, 4),
(4, 3),
(4, 4),
(5, 3),
(5, 4),
(6, 3),
(6, 4),
(7, 3),
(7, 4),
(8, 3),
(8, 4),
(9, 3),
(9, 4),
(10, 3),
(10, 4),
(11, 3),
(11, 4),
(12, 3),
(12, 4),
(13, 3),
(13, 4);

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` text NOT NULL,
  `last_activity` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('eoxAHUiUcI0rwnRnU20QeKdvOEybjDJm0Ac4e3qU', 18, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:138.0) Gecko/20100101 Firefox/138.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiMjFmblRNbWtDTDJ5bkc0R2J0bE9rQnFveDdSMkdKTVhVbXlXeTBHaCI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovLzEyNy4wLjAuMTo4MDAwL2FkbWluIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mzc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9rYWRpcy9kYXNoYm9hcmQiO31zOjUwOiJsb2dpbl93ZWJfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxODt9', 1748222336),
('eY4iysNnH559FxZQMekQq3zdIPG3onWlSbIx0DZP', 19, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:138.0) Gecko/20100101 Firefox/138.0', 'YTo0OntzOjY6Il90b2tlbiI7czo0MDoiYVlqNUNYQkYxbUV1WDBLbjFnSDRvZW5CSTFvdHdsM3JNanNRNFg0aiI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjE5O30=', 1748224777),
('jDHHW6eMTX9EgjR2wPSlEq7KTjxFyZKsVeMLj227', 1, '127.0.0.1', 'Mozilla/5.0 (X11; Linux x86_64; rv:138.0) Gecko/20100101 Firefox/138.0', 'YTo1OntzOjY6Il90b2tlbiI7czo0MDoiaEJJMFNtcmdod0I5TjFoTmtRa0d4V3dFTHh4cjluSEF0eW42bVRhVyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzU6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi9iZXJpdGFzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE3OiJwYXNzd29yZF9oYXNoX3dlYiI7czo2MDoiJDJ5JDEyJHpXUDNmVTVPYi5MZERrdC9qVWdocHVaR1NJeG5qeUxlTTN3blhsM0lPbkJpTHcwV215M1RXIjt9', 1748271399);

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL,
  `nik` varchar(16) DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) DEFAULT NULL,
  `no_telepon` varchar(15) NOT NULL,
  `tempat_lahir` varchar(255) NOT NULL,
  `tanggal_lahir` date NOT NULL,
  `domisili_kecamatan` varchar(255) NOT NULL,
  `domisili_kelurahan` varchar(255) NOT NULL,
  `alamat` text NOT NULL,
  `profesi` enum('IRT','Mahasiswa','Siswa','Lainnya') NOT NULL,
  `kategori_kerja` enum('AKB','AKTB','BAK') NOT NULL DEFAULT 'BAK',
  `status_profesi_lain` tinyint(1) NOT NULL DEFAULT 0,
  `profesi_lain` varchar(255) DEFAULT NULL,
  `role` enum('super_admin','admin','user','kadis','kabid') DEFAULT NULL,
  `bidang` enum('SEKRETARIAT','BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN','BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA','BIDANG_KOPERASI_DAN_USAHA_MIKRO','UPTD_BALAI_LATIHAN_KERJA') DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `nik`, `name`, `email`, `no_telepon`, `tempat_lahir`, `tanggal_lahir`, `domisili_kecamatan`, `domisili_kelurahan`, `alamat`, `profesi`, `kategori_kerja`, `status_profesi_lain`, `profesi_lain`, `role`, `bidang`, `password`, `remember_token`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, '7371120101700028', 'Super Admin Disnaker', 'superadmin@disnaker.parepare.go.id', '081234567890', 'Parepare', '1990-01-01', 'Kecamatan Parepare', 'Kelurahan Parepare', 'Jl. Jendral Sudirman', 'IRT', 'BAK', 0, NULL, 'super_admin', NULL, '$2y$12$zWP3fU5Ob.LdDkt/jUghpuZGSIxnjyLeM3wnXl3IOnBiLw0Wmy3TW', NULL, '2025-05-20 22:10:11', '2025-05-20 22:10:11', NULL),
(2, '7371120101700027', 'Admin Disnaker', 'admin@disnaker.parepare.go.id', '081234567891', 'Parepare', '1990-01-02', 'Kecamatan Parepare', 'Kelurahan Parepare', 'Jl. Jendral Sudirman', 'IRT', 'BAK', 0, NULL, 'admin', 'SEKRETARIAT', '$2y$12$Yy3zCifV2hQiaCU4kkSs9uDpNMW9VlZaXP9n2vvfqePf/6RXsYicy', NULL, '2025-05-20 22:10:11', '2025-05-20 22:10:11', NULL),
(3, '7371120101700076', 'John Doe', NULL, '081234567892', 'Makassar', '1995-01-01', 'Bacukiki', 'Watang Bacukiki', 'Jl. Bacukiki Raya', 'Mahasiswa', 'AKB', 1, 'Dokter Tulang', 'user', NULL, '$2y$12$aMDX5u1nVOh/Kr7CQuOxW.2Xktgrj2uOCo5LZu3HJ4yXXp0ZTcNbu', NULL, '2025-04-14 22:10:12', '2025-05-20 23:56:48', NULL),
(4, '7371120101700026', 'Jane Smith', NULL, '081234567893', 'Makassar', '1994-02-02', 'Bacukiki Barat', 'Kampung Baru', 'Jl. Kusuma Timur', 'IRT', 'BAK', 0, NULL, 'user', NULL, '$2y$12$mbTFcMIuaI1D7UJoTUrD0O23VtpxZLmppcs8D4MM1Ig4K1ioLY17G', NULL, '2025-04-13 22:10:12', '2025-05-20 22:10:12', NULL),
(5, '7371120101700025', 'Bob Johnson', NULL, '081234567894', 'Makassar', '1993-03-03', 'Soreang', 'Bukit Indah', 'Jl. Bukit Indah', 'Siswa', 'AKB', 1, 'Pembalap Sumpang', 'user', NULL, '$2y$12$jcvVthn1cii2R4yKPoNFJO7GNIcj6JA9qksojLy8nmss6lJ0t5blW', NULL, '2025-04-20 22:10:12', '2025-05-20 23:45:34', NULL),
(6, '7371120101700024', 'Alice Brown', NULL, '081234567895', 'Makassar', '1996-04-04', 'Bacukiki', 'Galung Maloang', 'Jl. Lkr. Lanyer', 'Mahasiswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$D0HsnmvPnyKlI66oeiL8iOKiTzyD/daKvDVTHt6rpRr4x1Zqy5FXm', NULL, '2025-05-20 22:10:13', '2025-05-20 22:10:13', NULL),
(7, '7371120101700023', 'Charlie Davis', NULL, '081234567896', 'Makassar', '1997-05-05', 'Bacukiki', 'Lemoe', 'Jl. MP. Remmang', 'Mahasiswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$GlncsPzIb.ZLw7yDe1pI/eE97K3QLSvODvt0BDV1U5qxTdToYZsQ2', NULL, '2025-05-20 22:10:13', '2025-05-21 04:25:48', NULL),
(8, '7371120101700022', 'Diana Evans', NULL, '081234567897', 'Makassar', '1998-06-06', 'Bacukiki Barat', 'Cappa Galung', 'Jl. Keterampilan', 'IRT', 'BAK', 0, NULL, 'user', NULL, '$2y$12$eACHGuca8HmHrr6HbyqDjes31hcFZOltGizUxnisb57DQEUBFeCT.', NULL, '2025-03-10 22:10:13', '2025-05-20 22:10:13', NULL),
(9, '7371120101700021', 'Frank Foster', NULL, '081234567898', 'Makassar', '1999-07-07', 'Bacukiki Barat', 'Lumpue', 'Jl. M. Husain', 'IRT', 'BAK', 0, NULL, 'user', NULL, '$2y$12$Jg3A1czz0NwWt4RlD/TCZeGdvvfmq0vavbWcU8SQ8iY5ZszREin6G', NULL, '2025-05-20 22:10:13', '2025-05-20 22:10:13', NULL),
(10, '7371120101700020', 'Grace Green', NULL, '081234567899', 'Makassar', '2000-08-08', 'Soreang', 'Kampung Pisang', 'Jl. Lasinrang', 'Siswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$Ads6rVhKmdL5ll9ja6RW/uq2FwVzDCIRHe0E2YM7SonWeE2EzJEg2', NULL, '2025-05-20 22:10:13', '2025-05-20 22:10:13', NULL),
(11, '7371120101700019', 'Henry Harris', NULL, '081234567900', 'Makassar', '2001-09-09', 'Soreang', 'Lakessi', 'Jl. Lasinrang', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$elUEQlIIaTO/EcXPTCfZE.QH3ClKYwZEd7bYitRG34qH4oyz2Ngkm', NULL, '2025-03-11 22:10:14', '2025-05-21 00:00:10', NULL),
(12, '7371120101700018', 'Ivy Jackson', NULL, '081234567901', 'Makassar', '2002-10-10', 'Ujung', 'Labukkang', 'Jl. Singa', 'Mahasiswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$8KRXYS/kmWDUDxaxEZIMxevUaZSawZA.9Hju30pqRMRK0MM0EkiNi', NULL, '2025-05-20 22:10:14', '2025-05-20 22:10:14', NULL),
(13, '7371120101700017', 'Jack Kim', NULL, '081234567902', 'Makassar', '2003-11-11', 'Ujung', 'Lapadde', 'Jl. Bukit Madani', 'Mahasiswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$MQW5U3N3UeNfeJaRmobFgeMAysiwZgngBwhiiyhr0TTrk5tfke84K', NULL, '2025-05-20 22:10:14', '2025-05-20 22:10:14', NULL),
(14, '7371120101700016', 'Karen Lee', NULL, '081234567903', 'Makassar', '2004-12-12', 'Ujung', 'Mallusetasi', 'Jl. Veteran', 'IRT', 'BAK', 0, NULL, 'user', NULL, '$2y$12$ZiTHnvwUR7mcAxTQdUFsRubPu55t/LXy8V2wgTHrFqs.Wo.hFZxs6', NULL, '2025-05-20 22:10:14', '2025-05-20 22:10:14', NULL),
(15, '7371120101700015', 'Liam Miller', NULL, '081234567904', 'Makassar', '2005-01-13', 'Ujung', 'Ujung Bulu', 'Jl. Lasiming', 'IRT', 'BAK', 0, NULL, 'user', NULL, '$2y$12$DqI.QQkGeptseCHt8dA0S.W7F4.9tsnO4z5a6i8P2izVbHk3AdDn2', NULL, '2025-03-08 22:10:15', '2025-05-20 22:10:15', NULL),
(16, '7371120101700014', 'Mia Nelson', NULL, '081234567905', 'Makassar', '2006-02-14', 'Ujung', 'Ujung Sabbang', 'Jl. Tarakan', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$HFFoYT6rI2Qb/5UjiaVX2OkIExbqM95uDDJbZ0.guT3RoKCAxEFKO', NULL, '2025-05-20 22:10:15', '2025-05-21 00:04:49', NULL),
(17, '7371120101700012', 'Noah Parker', NULL, '081234567906', 'Makassar', '2007-03-15', 'Ujung', 'Labukkang', 'Jl. Singa', 'Siswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$1QMLTH0fXOY8O1yOKCdroOgvXnhm4Bwjt1oT0NOfmu5U1BjJcDhe.', NULL, '2025-05-20 22:10:15', '2025-05-20 22:10:15', NULL),
(18, '7371120101700011', 'Kepala Dinas Tenaga Kerja', 'kadis@disnaker.parepare.go.id', '081234567899', 'Parepare', '1970-01-01', 'Soreang', 'Kampung Pisang', 'Jl. Lasinrang', 'Lainnya', 'AKB', 1, 'Kepala Dinas', 'kadis', 'SEKRETARIAT', '$2y$12$I8gbCFcrcs7GEPzjUW.nV.Dj/quUeqMrxqPLE9EuGSneuErUTsPW2', NULL, '2025-05-20 22:10:15', '2025-05-20 22:10:15', NULL),
(19, '7371120101800001', 'Kepala Bidang Sekretariat', 'kabid.sekretariat@disnaker.parepare.go.id', '081234560001', 'Parepare', '1980-01-01', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Kepala Bidang Sekretariat', 'kabid', 'SEKRETARIAT', '$2y$12$yNLipprDdkwqCyWXLhaIL.57j/KTH3iFlhKzdpsQvBL8vy7NZ/KZq', NULL, '2025-05-20 22:10:16', '2025-05-20 22:10:16', NULL),
(20, '7371120101800002', 'Kepala Bidang Penempatan dan Pelatihan Tenaga Kerja', 'kabid.bidangpenempatandanpelatihanketenagakerjaan@disnaker.parepare.go.id', '081234560002', 'Parepare', '1980-02-01', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Kepala Bidang Penempatan dan Pelatihan Tenaga Kerja', 'kabid', 'BIDANG_PENEMPATAN_DAN_PELATIHAN_KETENAGAKERJAAN', '$2y$12$V4d7G2MdNbEKxXq3ocDMievuoqERX03htfxiDS/ILq5pRKXD5z18u', NULL, '2025-05-20 22:10:16', '2025-05-20 22:10:16', NULL),
(21, '7371120101800003', 'Kepala Bidang Hubungan Industrial', 'kabid.bidanghubunganindustrialdanjaminansosialtenagakerja@disnaker.parepare.go.id', '081234560003', 'Parepare', '1980-03-01', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Kepala Bidang Hubungan Industrial', 'kabid', 'BIDANG_HUBUNGAN_INDUSTRIAL_DAN_JAMINAN_SOSIAL_TENAGA_KERJA', '$2y$12$qZawVTBZt5SyFU8gjFri0ODrKPUFJ6zL3Fh4v3UPt7BPbJyTBdn7q', NULL, '2025-05-20 22:10:16', '2025-05-20 22:10:16', NULL),
(22, '7371120101800004', 'Kepala Bidang Koperasi dan Usaha Mikro', 'kabid.bidangkoperasidanusahamikro@disnaker.parepare.go.id', '081234560004', 'Parepare', '1980-04-01', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Kepala Bidang Koperasi dan Usaha Mikro', 'kabid', 'BIDANG_KOPERASI_DAN_USAHA_MIKRO', '$2y$12$O7ivw7TzoQ2P5VT0aQttPOKn01jtJ6xjDs2Pl51sDoMdWiGTKQpNy', NULL, '2025-05-20 22:10:16', '2025-05-20 22:10:16', NULL),
(23, '7371120101800005', 'Kepala Bidang UPTD Balai Latihan Kerja', 'kabid.uptdbalailatihankerja@disnaker.parepare.go.id', '081234560005', 'Parepare', '1980-05-01', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Kepala Bidang UPTD Balai Latihan Kerja', 'kabid', 'UPTD_BALAI_LATIHAN_KERJA', '$2y$12$RiYMQAInfcgKiEMgeIJOOuAlofv09sDPr0Myi/f0MX/pl/0UGppW.', NULL, '2025-05-20 22:10:17', '2025-05-20 22:10:17', NULL),
(25, '7371120101700013', 'Danang Fakhtur Razak', NULL, '089514820673', 'Palanro', '2004-07-14', 'Bacukiki Barat', 'Sumpang Minangae', 'Jl. Mattiro Tasi', 'Mahasiswa', 'AKB', 1, 'Preman Pasar Sumpang', 'user', NULL, '$2y$12$Jbj.siWJrgdXwmEX/3OjNueyZlYbnVb9Ca6kcYkV.pgm6LSwcvuX.', NULL, '2025-04-14 00:35:12', '2025-05-21 00:35:30', NULL),
(26, '7372041203010001', 'Andi Rizky Pratama', NULL, '089526837561', 'Parepare', '2004-10-29', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Guru', 'user', NULL, '$2y$12$/MGmOpo13xt.TvTEUCXAne/1deE1MkK5a5mjxiSxZ/TSGIux1YQ.G', NULL, '2025-05-21 05:20:46', '2025-05-21 05:20:52', NULL),
(27, '7372032204990002', 'Siti Nurhalizah', NULL, '089527349120', 'Parepare', '2004-06-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'IRT', 'AKB', 1, 'Pengusaha', 'user', NULL, '$2y$12$Cvau/FYl8.xqi0lR5AcdduNu.jYAPSxVjhljwECSxoQYLYuaCb1Cm', NULL, '2025-05-21 05:22:12', '2025-05-21 05:22:19', NULL),
(28, '7372021506000003', 'Muhammad Abdul Fiqran', NULL, '089529887732', 'Parepare', '1974-10-30', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Pengusaha', 'user', NULL, '$2y$12$yWsyfQ/IgoBk5N/7MYNK8.6ROWrOuN/QEJgVR4fmunWsDx2ua9Vb2', NULL, '2025-04-16 05:23:28', '2025-05-21 05:23:35', NULL),
(29, '7372011802010004', 'Nurul Aulia', NULL, '089524456771', 'Parepare', '2006-03-22', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Mahasiswa', 'AKB', 1, 'Guru Kursus', 'user', NULL, '$2y$12$l06T8NIZrtP3IyEjME5lpeW.pT2vPTBpSnYqwqABt3z0mUjRf8Oz6', NULL, '2025-03-18 05:26:03', '2025-05-21 05:26:12', NULL),
(30, '7372043108030005', 'Ilham Saputra', NULL, '089526612345', 'Parepare', '1980-10-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Dosen', 'user', NULL, '$2y$12$KAKfa4q4vW1t3E6HPdbh/.K8fyv1VVu4VzEzpdNJcHbr/exCnvgj6', NULL, '2025-03-10 05:27:11', '2025-05-21 05:27:17', NULL),
(31, '7372032509990006', 'Dewi Anggraini', NULL, '089523998871', 'Parepare', '1999-07-22', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'IRT', 'AKB', 1, 'Guru', 'user', NULL, '$2y$12$m4KHk6egCCT.3288LfvoVOnkksplIeE.dXOntZ/KzvIR0kB.Ub/m6', NULL, '2025-03-10 05:28:28', '2025-05-21 05:28:33', NULL),
(32, '7372021112000007', 'Reza Maulana', NULL, '089528889900', 'Parepare', '1984-11-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Nelayan', 'user', NULL, '$2y$12$dV7dcQVrgOoG1bOuahrFruLfdnxJCEDRXuJiXLowAXRdttO6tpVDC', NULL, '2025-05-21 05:29:48', '2025-05-21 05:29:54', NULL),
(33, '7372010607010008', 'Fitriana', NULL, '089527776321', 'Parepare', '1985-10-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'IRT', 'AKB', 1, 'Penjual Ikan', 'user', NULL, '$2y$12$2oKTZHVMsE7e7GEg/FDRlez8KJ0rV2jik7Pr41qNkQUaFKkU5WfIW', NULL, '2025-05-21 05:30:50', '2025-05-21 05:30:58', NULL),
(34, '7372041011960009', 'Aditya Prasetyo', NULL, '089529112230', 'Parepare', '1986-06-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Nelayan', 'user', NULL, '$2y$12$PHAFLqFR66S9fqbaIcSJkOrrbIZK/Sfal/RNh9YpthiLYeJPtUmqu', NULL, '2025-03-10 05:31:54', '2025-05-21 05:31:59', NULL),
(35, '7372032007020010', 'Melati Rahmadani', NULL, '089523344556', 'Parepare', '1995-07-22', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Butik Owner', 'user', NULL, '$2y$12$Y0OFigHamThA0WjWXqOMwu.DixipVWZvhxW/EdGNnGZDpNRKHum1W', NULL, '2025-05-19 05:32:59', '2025-05-21 05:33:07', NULL),
(36, '7372041203940011', 'Fauzan', NULL, '089526112344', 'Parepare', '1970-06-21', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Pengusaha', 'user', NULL, '$2y$12$hxAGCN.cVBy9kebn0B6Bqu8E3n3xaz5OhA9znIHYoFfAEbq5iQ8IG', NULL, '2025-04-15 05:36:25', '2025-05-21 05:36:31', NULL),
(37, '7372030507980012', 'Nabila Kartika', NULL, '089527834561', 'Parepare', '1982-10-21', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Mahasiswa', 'AKB', 1, 'Dokter', 'user', NULL, '$2y$12$FL6JS1v.WzoxzhU4DdOhA.N/9amt5wL1kx7aVQtNWq8rYYISc3xhK', NULL, '2025-05-21 05:38:01', '2025-05-21 05:38:08', NULL),
(38, '7372022706900013', 'Reza Ambatukam', NULL, '089529876543', 'Parepare', '1990-06-21', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Streamer', 'user', NULL, '$2y$12$CqIuoKo.4mWBZ2w9necrm.f5FTO7QbIGXN/yBqz1gGt9tRobb.Kd.', NULL, '2025-05-21 05:39:18', '2025-05-21 05:39:27', NULL),
(39, '7372013001990014', 'Sarah Amaliah', NULL, '089524123987', 'Parepare', '1999-06-21', 'Bacukiki', 'Lompoe', 'Jl. H. Mukaddas', 'Lainnya', 'AKB', 1, 'Perawat', 'user', NULL, '$2y$12$5nNiIaWIL75m9tgTQUnnwualPwoZyEtOFR3psU9XXyC/cINKLOJnS', NULL, '2025-04-29 05:40:50', '2025-05-21 05:40:56', NULL),
(40, '7372040808820015', 'Yoga Firmansyah', NULL, '089528761234', 'Parepare', '1988-06-22', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Pengusaha', 'user', NULL, '$2y$12$frkgs5ogJAITOQKz/1/wGeG0hyL4lxphW1p9MQfQk5zA4P5XOviyC', NULL, '2025-04-23 05:42:45', '2025-05-21 05:42:50', NULL),
(41, '7372031610010016', 'Dwi Lestari', NULL, '089523564738', 'Parepare', '1994-07-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Desainer Grafis', 'user', NULL, '$2y$12$VOVSRGyc616jkawtHTXgceSxunYq.R2rxjPDTyyPIa7qjlCs67nty', NULL, '2025-04-08 05:43:41', '2025-05-21 05:43:48', NULL),
(42, '7372021912970017', 'Fajar Nugroho', NULL, '089527776123', 'Parepare', '2003-07-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Teknisi Elektronik', 'user', NULL, '$2y$12$M.4T3nJLJ6kEmNNMEIMBy.CeQxNkIqwkVlVH/4qa6MLxc8eZMpPh6', NULL, '2025-04-07 05:44:49', '2025-05-21 05:45:04', NULL),
(43, '7372012106010018', 'Indah Permatasari', NULL, '089525439887', 'Parepare', '2003-07-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Akuntan', 'user', NULL, '$2y$12$BeWpsDAAuay4zllXf2mayu6Y8EjolLMKi8MdE0.V38SCbjfrr2xNS', NULL, '2025-04-15 05:46:10', '2025-05-21 05:46:15', NULL),
(44, '7372042203840019', 'Wahyu Ramadhani', NULL, '089526789990', 'Parepare', '1997-06-21', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Lainnya', 'AKB', 1, 'Sopir', 'user', NULL, '$2y$12$6w8JhloB56Syyr/V1vH3Mek07ON5iGOGPGV51h0sIRndNWd8gu9ve', NULL, '2025-04-04 05:47:15', '2025-05-21 05:47:28', NULL),
(45, '7372030705930020', 'Rehan', NULL, '0893456756781', 'Parepare', '1986-06-22', 'Soreang', 'Ujung Lare', 'Jl. Hj. Jamil Ismail', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$.7vPFaOppNpJxizQ.YqXb.mGPrsA8f7LlvI5Uth9rjjPUkgKFCju.', NULL, '2025-05-21 05:54:32', '2025-05-21 05:54:35', NULL),
(46, '7306121403970011', 'Dian Purnama Sari', NULL, '0853-7222-1981', 'Parepare', '1980-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$Ydslw/QSlCu1BwBed6y0HeH57AJqHHFeUQP.YoR4jvkzBGfn.Kx.W', NULL, '2025-05-21 20:03:35', '2025-05-21 20:03:39', NULL),
(47, '7306112306000012', 'Rendi Saputra', NULL, '0812-8844-2205', 'Parepare', '1976-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$noQPNqdAywCwlZg2Advw7OBKna7zRhqBhCVgMdGhrWGnLpflOoIlK', NULL, '2025-05-21 20:05:12', '2025-05-21 20:05:14', NULL),
(48, '7306100408000013', 'Laila Nurhidayah', NULL, '0821-6677-8833', 'Parepare', '1984-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$tMDOasmpfAazrd.ya3y9lO6E6rf/GllLkW7scxw06TOIJelLGJbCW', NULL, '2025-05-21 20:06:20', '2025-05-21 20:06:23', NULL),
(49, '7306130901010014', 'Andi Dwi Pratama', NULL, '0852-3366-9004', 'parepare', '1983-11-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$ro3LSOAH54FJ5M8DrnSqTul0hHOO19t9B5kL1nTWCZzMxkxi5jzaG', NULL, '2025-05-21 20:07:23', '2025-05-21 20:07:25', NULL),
(50, '7306122512960015', 'Syamsul Bahri', NULL, '0895-2671-3465', 'Parepare', '1989-07-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$kMTBTD8NSs4RsgmqRsVW3uioybFnXAaEGvkFHJGlUOqcwMc63hN..', NULL, '2025-05-21 20:08:26', '2025-05-21 20:08:28', NULL),
(51, '7306131607990016', 'Febby Rahmadhani', NULL, '0813-5544-7890', 'Parepare', '2000-07-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$il3LY8Ulxr8Zh8GKLe6ok.xx1XsScL6yDjOvh5UEpKj0nUwEkSYky', NULL, '2025-05-21 20:09:36', '2025-05-21 20:09:38', NULL),
(52, '7306101010980017', 'Ahmad Faisal', NULL, '0857-1190-2788', 'Parepare', '1977-10-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$k/hBUrhDb4z2q6k7t1SQxewpmgoNEWNgY.t1WqZaa643cdVRh1lfa', NULL, '2025-05-21 20:10:45', '2025-05-21 20:10:48', NULL),
(53, '7306110505030018', 'Ratna Dewi', NULL, '0822-6788-9311', 'Parepare', '1981-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$cYrYsoj/aZfyNg6gpFGIMuRCMVy1qNLSMzsIuTROxq8juqu43PRtm', NULL, '2025-05-21 20:12:12', '2025-05-21 20:12:14', NULL),
(54, '7306123012950019', 'Riki Hermawan', NULL, '0812-9876-4432', 'Parepare', '1994-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$6GZmAkFhaowvAxn3HwSfSeYy/Dc/KGIyCrl.N0hlYV4YE5VSNFTQ6', NULL, '2025-05-21 20:13:08', '2025-05-21 20:13:10', NULL),
(55, '7306102807010020', 'Nur Azizah', NULL, '0896-5555-1203', 'Parepare', '1990-06-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$kJ7d0cAhlYDZIEhtTz35t.e8ikYYOI8gY.r4fRydw9lDupy04wvYG', NULL, '2025-05-21 20:14:12', '2025-05-21 20:14:15', NULL),
(56, '7306132206860021', 'Bambang Arif Setiawan', NULL, '0878-3332-4987', 'Parepare', '1991-10-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$jWcgrk416/Yj4qzN/Ymtr.B.2NJGxHcVanfcZTLerrbg9niJrammS', NULL, '2025-05-21 20:15:16', '2025-05-21 20:15:19', NULL),
(57, '7306101009010022', 'Suci Melati', NULL, '0823-2344-8972', 'Parepare', '1990-09-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$xoLnu64fjbutg41pqv9Hu.jUF14unIIwGsLCUCdpCvqnUcIp8u.dq', NULL, '2025-05-21 20:16:16', '2025-05-21 20:16:19', NULL),
(58, '7306121510980023', 'Farham Sunda', NULL, '0895-3367-1945', 'Parepare', '1966-10-22', 'Ujung', 'Labukkang', 'Jl. Singa', 'Lainnya', 'AKTB', 0, NULL, 'user', NULL, '$2y$12$QiMmZd0IsxbbBj5NIc74vu17L1xqHH.txKRf7ZjwhlwCiaiv13KMK', NULL, '2025-05-21 20:17:20', '2025-05-21 20:17:22', NULL),
(59, '7306121510980091', 'Arham Bejir', NULL, '0895-3367-1944', 'Parepare', '2005-05-22', 'Soreang', 'Watang Soreang', 'Jl. Sumur Jodoh', 'Siswa', 'BAK', 0, NULL, 'user', NULL, '$2y$12$f2XIhMJHYqN2zSuE5hyWmOTyB.mFFNHPyrAoN4S44KsGNWFrOLY5a', NULL, '2025-05-25 20:04:22', '2025-05-25 20:09:04', NULL);

--
-- Indexes for dumped tables
--

--
-- Indexes for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `activity_logs_causer_id_foreign` (`causer_id`);

--
-- Indexes for table `beritas`
--
ALTER TABLE `beritas`
  ADD PRIMARY KEY (`id`);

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
-- Indexes for table `forgot_password_requests`
--
ALTER TABLE `forgot_password_requests`
  ADD PRIMARY KEY (`id`),
  ADD KEY `forgot_password_requests_user_id_foreign` (`user_id`);

--
-- Indexes for table `informasi_lowongan`
--
ALTER TABLE `informasi_lowongan`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `jobs`
--
ALTER TABLE `jobs`
  ADD PRIMARY KEY (`id`),
  ADD KEY `jobs_queue_index` (`queue`);

--
-- Indexes for table `kuesioners`
--
ALTER TABLE `kuesioners`
  ADD PRIMARY KEY (`id`),
  ADD KEY `kuesioners_user_id_foreign` (`user_id`);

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
-- Indexes for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD PRIMARY KEY (`id`),
  ADD KEY `pengaduan_user_id_foreign` (`user_id`);

--
-- Indexes for table `permissions`
--
ALTER TABLE `permissions`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`);

--
-- Indexes for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  ADD KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`);

--
-- Indexes for table `profil_angkatan_kerja`
--
ALTER TABLE `profil_angkatan_kerja`
  ADD PRIMARY KEY (`id`),
  ADD KEY `profil_angkatan_kerja_user_id_foreign` (`user_id`);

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
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `users_nik_unique` (`nik`),
  ADD UNIQUE KEY `users_email_unique` (`email`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `activity_logs`
--
ALTER TABLE `activity_logs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=183;

--
-- AUTO_INCREMENT for table `beritas`
--
ALTER TABLE `beritas`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `forgot_password_requests`
--
ALTER TABLE `forgot_password_requests`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `informasi_lowongan`
--
ALTER TABLE `informasi_lowongan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=7;

--
-- AUTO_INCREMENT for table `jobs`
--
ALTER TABLE `jobs`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `kuesioners`
--
ALTER TABLE `kuesioners`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT for table `migrations`
--
ALTER TABLE `migrations`
  MODIFY `id` int(10) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=27;

--
-- AUTO_INCREMENT for table `pengaduan`
--
ALTER TABLE `pengaduan`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT for table `permissions`
--
ALTER TABLE `permissions`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT for table `personal_access_tokens`
--
ALTER TABLE `personal_access_tokens`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `profil_angkatan_kerja`
--
ALTER TABLE `profil_angkatan_kerja`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=25;

--
-- AUTO_INCREMENT for table `roles`
--
ALTER TABLE `roles`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=60;

--
-- Constraints for dumped tables
--

--
-- Constraints for table `activity_logs`
--
ALTER TABLE `activity_logs`
  ADD CONSTRAINT `activity_logs_causer_id_foreign` FOREIGN KEY (`causer_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `forgot_password_requests`
--
ALTER TABLE `forgot_password_requests`
  ADD CONSTRAINT `forgot_password_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Constraints for table `kuesioners`
--
ALTER TABLE `kuesioners`
  ADD CONSTRAINT `kuesioners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
-- Constraints for table `pengaduan`
--
ALTER TABLE `pengaduan`
  ADD CONSTRAINT `pengaduan_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

--
-- Constraints for table `profil_angkatan_kerja`
--
ALTER TABLE `profil_angkatan_kerja`
  ADD CONSTRAINT `profil_angkatan_kerja_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE;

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
