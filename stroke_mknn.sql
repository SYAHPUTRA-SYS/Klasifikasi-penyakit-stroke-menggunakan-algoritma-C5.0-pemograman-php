-- phpMyAdmin SQL Dump
-- version 5.2.0
-- https://www.phpmyadmin.net/
--
-- Host: localhost:3306
-- Generation Time: Jan 03, 2026 at 06:03 PM
-- Server version: 8.0.30
-- PHP Version: 8.1.10

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Database: `stroke_mknn`
--

-- --------------------------------------------------------

--
-- Table structure for table `batch_klasifikasi_stats`
--

CREATE TABLE `batch_klasifikasi_stats` (
  `id` int NOT NULL,
  `total_data` int DEFAULT NULL,
  `hemoragik_count` int DEFAULT NULL,
  `iskemik_count` int DEFAULT NULL,
  `average_confidence` decimal(5,2) DEFAULT NULL,
  `success_count` int DEFAULT NULL,
  `error_count` int DEFAULT NULL,
  `processed_at` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `batch_klasifikasi_stats`
--

INSERT INTO `batch_klasifikasi_stats` (`id`, `total_data`, `hemoragik_count`, `iskemik_count`, `average_confidence`, `success_count`, `error_count`, `processed_at`) VALUES
(1, 10, 3, 7, '78.99', 10, 0, '2026-01-03 23:44:58'),
(2, 10, 3, 7, '78.99', 10, 0, '2026-01-03 23:46:52'),
(3, 20, 6, 14, '81.19', 20, 0, '2026-01-03 23:47:06'),
(4, 20, 6, 14, '81.19', 20, 0, '2026-01-03 23:48:22'),
(5, 10, 3, 7, '78.99', 10, 0, '2026-01-03 23:49:08'),
(6, 10, 3, 7, '78.99', 10, 0, '2026-01-03 23:49:35'),
(7, 20, 6, 14, '81.19', 20, 0, '2026-01-03 23:51:01');

-- --------------------------------------------------------

--
-- Table structure for table `data_uji`
--

CREATE TABLE `data_uji` (
  `id` int NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `umur` int NOT NULL,
  `hipertensi` tinyint NOT NULL,
  `riwayat_jantung` tinyint NOT NULL,
  `ct_scan` tinyint NOT NULL,
  `bicara_pelo` tinyint NOT NULL,
  `penurunan_kesadaran` tinyint NOT NULL,
  `kelemahan_anggota_gerak_kanan` tinyint NOT NULL,
  `kelemahan_anggota_gerak_kiri` tinyint NOT NULL,
  `status_merokok` tinyint NOT NULL,
  `sakit_kepala` tinyint NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `data_uji`
--

INSERT INTO `data_uji` (`id`, `nama_pasien`, `jenis_kelamin`, `umur`, `hipertensi`, `riwayat_jantung`, `ct_scan`, `bicara_pelo`, `penurunan_kesadaran`, `kelemahan_anggota_gerak_kanan`, `kelemahan_anggota_gerak_kiri`, `status_merokok`, `sakit_kepala`) VALUES
(4, 'MARLIAH', 'P', 63, 1, 1, 1, 0, 1, 0, 0, 0, 0),
(5, 'HAWANI', 'P', 53, 1, 0, 0, 0, 0, 0, 0, 0, 0),
(6, 'MHD DAHLAN AB', 'L', 61, 0, 0, 0, 1, 0, 0, 1, 1, 0),
(7, 'SAFRIZAL', 'L', 52, 0, 0, 1, 0, 0, 0, 1, 0, 0),
(8, 'NURSIDAH', 'P', 71, 1, 1, 1, 0, 1, 0, 0, 0, 0),
(9, 'TALIBIN', 'L', 60, 0, 0, 0, 0, 0, 1, 1, 1, 0),
(10, 'RUKYALLAILI', 'P', 53, 1, 1, 0, 0, 1, 1, 0, 0, 0),
(11, 'ISMAIL', 'L', 79, 0, 0, 1, 1, 0, 0, 0, 1, 0),
(12, 'YAYUK SAHARA', 'P', 51, 1, 0, 0, 0, 0, 1, 0, 0, 1),
(13, 'ROLIANA', 'P', 60, 0, 1, 0, 1, 1, 1, 1, 0, 0),
(14, 'HALIMAH', 'P', 69, 1, 0, 0, 0, 0, 0, 1, 0, 1),
(15, 'KHAIRURRASYID', 'L', 73, 1, 0, 0, 1, 0, 0, 1, 1, 0),
(16, 'HADIATUN', 'P', 70, 0, 1, 0, 0, 1, 0, 0, 0, 0),
(17, 'TIHAWA', 'P', 50, 1, 1, 0, 0, 1, 0, 0, 0, 1),
(18, 'TGK. ANZIR AL FIRDAUSI', 'L', 49, 1, 0, 0, 1, 0, 0, 0, 1, 1),
(19, 'NUR BAITI', 'P', 63, 1, 0, 0, 0, 0, 0, 0, 0, 1),
(20, 'ASRAF', 'L', 43, 1, 1, 1, 0, 1, 0, 0, 0, 0),
(21, 'ABDUL GANI', 'L', 61, 1, 0, 0, 0, 0, 1, 0, 0, 0),
(22, 'MUHAMMAD NABIL FAYADH', 'L', 16, 0, 0, 0, 0, 1, 0, 0, 0, 1),
(23, 'HASBI AHMAD', 'P', 63, 0, 0, 0, 0, 0, 1, 0, 0, 0);

-- --------------------------------------------------------

--
-- Table structure for table `pasien`
--

CREATE TABLE `pasien` (
  `id` int NOT NULL,
  `nama_pasien` varchar(100) NOT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `umur` int NOT NULL,
  `hipertensi` tinyint(1) NOT NULL,
  `riwayat_jantung` tinyint(1) NOT NULL,
  `ct_scan` tinyint(1) NOT NULL,
  `bicara_pelo` tinyint(1) NOT NULL,
  `penurunan_kesadaran` tinyint(1) NOT NULL,
  `kelemahan_anggota_gerak_kanan` tinyint(1) NOT NULL,
  `kelemahan_anggota_gerak_kiri` tinyint(1) NOT NULL,
  `status_merokok` tinyint(1) NOT NULL,
  `sakit_kepala` tinyint(1) NOT NULL,
  `prediksi_stroke` enum('ISKEMIK','HEMORAGIK') DEFAULT NULL,
  `confidence` decimal(5,2) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `pasien`
--

INSERT INTO `pasien` (`id`, `nama_pasien`, `jenis_kelamin`, `umur`, `hipertensi`, `riwayat_jantung`, `ct_scan`, `bicara_pelo`, `penurunan_kesadaran`, `kelemahan_anggota_gerak_kanan`, `kelemahan_anggota_gerak_kiri`, `status_merokok`, `sakit_kepala`, `prediksi_stroke`, `confidence`, `created_at`) VALUES
(1, 'MARLIAH', 'P', 63, 1, 1, 1, 0, 1, 0, 0, 0, 0, 'HEMORAGIK', '85.91', '2026-01-03 16:51:01'),
(2, 'HAWANI', 'P', 53, 1, 0, 0, 0, 0, 0, 0, 0, 0, 'ISKEMIK', '83.97', '2026-01-03 16:51:01'),
(3, 'MHD DAHLAN AB', 'L', 61, 0, 0, 0, 1, 0, 0, 1, 1, 0, 'ISKEMIK', '100.00', '2026-01-03 16:51:01'),
(4, 'SAFRIZAL', 'L', 52, 0, 0, 1, 0, 0, 0, 1, 0, 0, 'ISKEMIK', '80.06', '2026-01-03 16:51:01'),
(5, 'NURSIDAH', 'P', 71, 1, 1, 1, 0, 1, 0, 0, 0, 0, 'HEMORAGIK', '86.87', '2026-01-03 16:51:01'),
(6, 'TALIBIN', 'L', 60, 0, 0, 0, 0, 0, 1, 1, 1, 0, 'ISKEMIK', '100.00', '2026-01-03 16:51:01'),
(7, 'RUKYALLAILI', 'P', 53, 1, 1, 0, 0, 1, 1, 0, 0, 0, 'HEMORAGIK', '57.71', '2026-01-03 16:51:01'),
(8, 'ISMAIL', 'L', 79, 0, 0, 1, 1, 0, 0, 0, 1, 0, 'ISKEMIK', '60.90', '2026-01-03 16:51:01'),
(9, 'YAYUK SAHARA', 'P', 51, 1, 0, 0, 0, 0, 1, 0, 0, 1, 'ISKEMIK', '79.96', '2026-01-03 16:51:01'),
(10, 'ROLIANA', 'P', 60, 0, 1, 0, 1, 1, 1, 1, 0, 0, 'ISKEMIK', '54.48', '2026-01-03 16:51:01'),
(11, 'HALIMAH', 'P', 69, 1, 0, 0, 0, 0, 0, 1, 0, 1, 'ISKEMIK', '66.33', '2026-01-03 16:51:01'),
(12, 'KHAIRURRASYID', 'L', 73, 1, 0, 0, 1, 0, 0, 1, 1, 0, 'ISKEMIK', '100.00', '2026-01-03 16:51:01'),
(13, 'HADIATUN', 'P', 70, 0, 1, 0, 0, 1, 0, 0, 0, 0, 'HEMORAGIK', '62.99', '2026-01-03 16:51:01'),
(14, 'TIHAWA', 'P', 50, 1, 1, 0, 0, 1, 0, 0, 0, 1, 'HEMORAGIK', '59.85', '2026-01-03 16:51:01'),
(15, 'TGK. ANZIR AL FIRDAUSI', 'L', 49, 1, 0, 0, 1, 0, 0, 0, 1, 1, 'ISKEMIK', '100.00', '2026-01-03 16:51:01'),
(16, 'NUR BAITI', 'P', 63, 1, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK', '100.00', '2026-01-03 16:51:01'),
(17, 'ASRAF', 'L', 43, 1, 1, 1, 0, 1, 0, 0, 0, 0, 'HEMORAGIK', '100.00', '2026-01-03 16:51:01'),
(18, 'ABDUL GANI', 'L', 61, 1, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK', '62.72', '2026-01-03 16:51:01'),
(19, 'MUHAMMAD NABIL FAYADH', 'L', 16, 0, 0, 0, 0, 1, 0, 0, 0, 1, 'ISKEMIK', '82.09', '2026-01-03 16:51:01'),
(20, 'HASBI AHMAD', 'P', 63, 0, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK', '100.00', '2026-01-03 16:51:01');

-- --------------------------------------------------------

--
-- Table structure for table `training_data`
--

CREATE TABLE `training_data` (
  `id` int NOT NULL,
  `nama_pasien` varchar(100) DEFAULT NULL,
  `jenis_kelamin` enum('L','P') NOT NULL,
  `umur` int NOT NULL,
  `hipertensi` tinyint(1) NOT NULL,
  `riwayat_jantung` tinyint(1) NOT NULL,
  `ct_scan` tinyint(1) NOT NULL,
  `bicara_pelo` tinyint(1) NOT NULL,
  `penurunan_kesadaran` tinyint(1) NOT NULL,
  `kelemahan_anggota_gerak_kanan` tinyint(1) NOT NULL,
  `kelemahan_anggota_gerak_kiri` tinyint(1) NOT NULL,
  `status_merokok` tinyint(1) NOT NULL,
  `sakit_kepala` tinyint(1) NOT NULL,
  `jenis_stroke` enum('ISKEMIK','HEMORAGIK') NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `training_data`
--

INSERT INTO `training_data` (`id`, `nama_pasien`, `jenis_kelamin`, `umur`, `hipertensi`, `riwayat_jantung`, `ct_scan`, `bicara_pelo`, `penurunan_kesadaran`, `kelemahan_anggota_gerak_kanan`, `kelemahan_anggota_gerak_kiri`, `status_merokok`, `sakit_kepala`, `jenis_stroke`) VALUES
(4, 'ANWAR ANAS', 'L', 26, 0, 0, 1, 0, 0, 0, 1, 0, 1, 'ISKEMIK'),
(5, 'MUNANDAR', 'L', 35, 1, 1, 0, 0, 1, 0, 0, 1, 0, 'HEMORAGIK'),
(6, 'AMRI', 'L', 36, 0, 0, 0, 0, 0, 0, 1, 1, 0, 'ISKEMIK'),
(7, 'T MUSDIKAR AKBAR', 'L', 37, 1, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(8, 'SYARKAWI', 'L', 37, 1, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(9, 'DEDY BANGUN', 'L', 40, 0, 1, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK'),
(10, 'SUWARTO', 'L', 54, 0, 1, 1, 0, 1, 0, 1, 1, 0, 'HEMORAGIK'),
(11, 'PARDOMUAN PURBA', 'L', 71, 0, 0, 1, 0, 0, 0, 1, 1, 1, 'HEMORAGIK'),
(12, 'ABDUL MANAF', 'L', 66, 0, 0, 0, 0, 0, 0, 1, 1, 0, 'ISKEMIK'),
(13, 'SYAMMUDDIN', 'L', 51, 0, 1, 0, 0, 1, 0, 0, 1, 1, 'ISKEMIK'),
(14, 'SARDI UTOMO', 'L', 83, 0, 0, 0, 0, 0, 0, 1, 1, 0, 'ISKEMIK'),
(15, 'SYAFRIZAL', 'L', 57, 0, 0, 1, 0, 0, 0, 0, 1, 0, 'HEMORAGIK'),
(16, 'MADDEN M NUR', 'L', 69, 0, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(17, 'SYARIBANUN', 'P', 54, 0, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(18, 'TAIB ARDI YUSUF', 'L', 55, 0, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(19, 'BUDIMAN', 'L', 74, 0, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(20, 'BUKARI AFAN', 'L', 50, 0, 0, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK'),
(21, 'SAJAM', 'L', 62, 1, 1, 0, 0, 1, 0, 0, 1, 0, 'HEMORAGIK'),
(22, 'AULIA SAPUTRA', 'L', 14, 0, 0, 1, 0, 0, 0, 0, 0, 1, 'HEMORAGIK'),
(23, 'USMAN', 'L', 75, 0, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(24, 'SULAIMAN SYABUDDIN', 'L', 64, 1, 1, 0, 0, 1, 0, 0, 1, 0, 'HEMORAGIK'),
(25, 'NOERDIN M. NOER', 'L', 74, 1, 1, 0, 0, 1, 0, 0, 1, 0, 'ISKEMIK'),
(26, 'KAMARIAH', 'P', 84, 1, 1, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(27, 'TIAWAN JALIL', 'P', 66, 1, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(28, 'HADIJAH KASEM', 'P', 60, 0, 0, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK'),
(29, 'ZULHELMI', 'L', 24, 0, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(30, 'MOHD. AZHAR', 'L', 55, 1, 0, 0, 0, 0, 0, 0, 1, 1, 'ISKEMIK'),
(31, 'ANDRI FITRA', 'L', 50, 0, 1, 0, 0, 1, 0, 0, 1, 0, 'ISKEMIK'),
(32, 'MUHAMMAD', 'L', 51, 0, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(33, 'ABDUL RAHMAN', 'L', 56, 1, 0, 0, 1, 0, 1, 0, 1, 0, 'ISKEMIK'),
(34, 'USMAN ABDULLAH', 'L', 69, 0, 0, 0, 0, 0, 0, 1, 1, 0, 'ISKEMIK'),
(35, 'AMINAH', 'P', 76, 1, 1, 1, 1, 0, 0, 0, 0, 1, 'ISKEMIK'),
(36, 'NOFITA', 'P', 36, 0, 0, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK'),
(37, 'NAZARUDDIN', 'L', 44, 1, 0, 1, 0, 0, 0, 1, 1, 0, 'HEMORAGIK'),
(38, 'KHADIJAH', 'P', 55, 0, 0, 0, 0, 0, 0, 1, 0, 1, 'ISKEMIK'),
(39, 'TIHAJAR', 'P', 63, 0, 1, 1, 0, 1, 0, 0, 0, 0, 'HEMORAGIK'),
(40, 'SAMSUL BAHRI', 'L', 54, 0, 0, 0, 0, 0, 1, 0, 1, 1, 'ISKEMIK'),
(41, 'ABD RAHMAN', 'L', 64, 1, 0, 1, 0, 0, 0, 1, 0, 0, 'HEMORAGIK'),
(42, 'TM DAUD', 'L', 61, 0, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(43, 'ENDANG SURYATI', 'P', 46, 0, 0, 1, 0, 0, 1, 0, 0, 0, 'HEMORAGIK'),
(44, 'ADNEN', 'L', 67, 1, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(45, 'AINSYAH', 'P', 60, 0, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(46, 'TARMIZI', 'L', 70, 0, 0, 0, 0, 1, 0, 0, 1, 0, 'ISKEMIK'),
(47, 'Muklis M Sabil', 'L', 67, 0, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(48, 'JUFRIADI HASBI', 'L', 54, 0, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(49, 'ZUCHRA', 'L', 51, 0, 0, 0, 1, 0, 1, 0, 0, 1, 'ISKEMIK'),
(50, 'NURAINI', 'P', 46, 0, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(51, 'ASIAH BEN', 'P', 77, 0, 1, 0, 0, 1, 0, 1, 0, 0, 'HEMORAGIK'),
(52, 'NURIAH', 'P', 63, 0, 0, 0, 0, 0, 1, 0, 0, 1, 'ISKEMIK'),
(53, 'ABDULLAH AD', 'L', 68, 0, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(54, 'NUSYAH', 'L', 58, 0, 0, 0, 1, 0, 1, 0, 1, 0, 'ISKEMIK'),
(55, 'LATIF MANGU', 'L', 64, 0, 1, 0, 0, 1, 0, 1, 0, 0, 'HEMORAGIK'),
(56, 'HALIMAH', 'P', 76, 1, 1, 1, 0, 1, 0, 0, 0, 0, 'HEMORAGIK'),
(57, 'M AMIN MADDEN', 'L', 84, 1, 0, 1, 0, 0, 0, 0, 1, 0, 'HEMORAGIK'),
(58, 'IRMASURYANI', 'P', 41, 1, 0, 0, 0, 0, 0, 0, 0, 0, 'ISKEMIK'),
(59, 'RAMLI AB', 'L', 56, 0, 0, 0, 0, 0, 0, 0, 1, 1, 'ISKEMIK'),
(60, 'JARIAH JALIL', 'P', 52, 1, 0, 0, 0, 0, 0, 1, 0, 1, 'HEMORAGIK'),
(61, 'SALAHUDDIN ADAM', 'L', 51, 1, 0, 0, 0, 0, 1, 0, 1, 0, 'ISKEMIK'),
(62, 'ZULKIFLI', 'L', 52, 0, 0, 0, 0, 0, 1, 0, 1, 1, 'ISKEMIK'),
(63, 'ZUDRIAH', 'P', 56, 0, 0, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK'),
(64, 'KISWANTO', 'L', 52, 0, 0, 1, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(65, 'M. ISA IBRAHIM', 'L', 69, 1, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(66, 'SYAHRUDDIN', 'L', 64, 0, 0, 0, 0, 0, 0, 1, 1, 1, 'ISKEMIK'),
(67, 'RUSLI', 'L', 60, 0, 0, 0, 1, 0, 0, 1, 0, 1, 'ISKEMIK'),
(68, 'YUSRI YAHYA', 'L', 60, 0, 0, 0, 1, 0, 0, 0, 1, 0, 'ISKEMIK'),
(69, 'ADI', 'L', 58, 0, 0, 0, 1, 0, 0, 0, 1, 0, 'ISKEMIK'),
(70, 'IBRAHIM DAUD', 'L', 58, 0, 0, 0, 0, 0, 0, 1, 0, 1, 'ISKEMIK'),
(71, 'MUJI', 'P', 59, 1, 0, 0, 0, 0, 1, 0, 0, 0, 'HEMORAGIK'),
(72, 'M. IDRIS', 'L', 54, 0, 0, 0, 0, 0, 0, 1, 1, 0, 'ISKEMIK'),
(73, 'NUR ADMAH', 'P', 44, 1, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(74, 'NURDIANA', 'P', 46, 0, 0, 0, 0, 0, 0, 0, 0, 0, 'ISKEMIK'),
(75, 'NASRULLAH', 'L', 48, 0, 0, 0, 0, 0, 0, 0, 1, 1, 'ISKEMIK'),
(76, 'ISKANDAR HAMZAH', 'L', 49, 0, 0, 0, 0, 0, 1, 0, 0, 1, 'ISKEMIK'),
(77, 'USMAN', 'L', 50, 1, 0, 0, 0, 0, 0, 0, 1, 0, 'ISKEMIK'),
(78, 'NURIYAH SULAIMAN', 'P', 50, 0, 0, 0, 0, 0, 1, 0, 0, 0, 'ISKEMIK'),
(79, 'MUCHTARNURA', 'L', 62, 1, 0, 0, 1, 0, 0, 0, 1, 0, 'ISKEMIK'),
(80, 'HASBI', 'L', 67, 1, 0, 0, 0, 0, 0, 0, 0, 1, 'ISKEMIK'),
(81, 'ABDURRAHMAN', 'L', 63, 0, 0, 0, 1, 0, 1, 0, 1, 0, 'ISKEMIK'),
(82, 'MOHD YAMIN ISHAQ', 'L', 69, 0, 0, 0, 0, 0, 1, 0, 1, 1, 'ISKEMIK'),
(83, 'BUNGSU JUHARI', 'P', 44, 1, 0, 0, 0, 0, 0, 1, 0, 0, 'ISKEMIK');

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `id` int NOT NULL,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nama` varchar(100) NOT NULL,
  `email` varchar(100) DEFAULT NULL,
  `role` enum('admin','user') DEFAULT 'user',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `last_login` timestamp NULL DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Dumping data for table `users`
--

INSERT INTO `users` (`id`, `username`, `password`, `nama`, `email`, `role`, `created_at`, `last_login`) VALUES
(4, 'Administrator', '8c6976e5b5410415bde908bd4dee15dfb167a9c873fc4bb8a81f6f2ab448a918', 'Administrator', 'administrator@gmail.com', 'admin', '2025-12-02 16:08:25', '2026-01-03 17:46:03'),
(12, 'Dawi', 'ef797c8118f02dfb649607dd5d3f8c7623048c9c063d532cc95c5ed7a898a64f', 'Muhammad Khardawi', '', 'user', '2025-12-07 15:01:50', '2026-01-03 17:45:49');

--
-- Indexes for dumped tables
--

--
-- Indexes for table `batch_klasifikasi_stats`
--
ALTER TABLE `batch_klasifikasi_stats`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `data_uji`
--
ALTER TABLE `data_uji`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `pasien`
--
ALTER TABLE `pasien`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `training_data`
--
ALTER TABLE `training_data`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `username` (`username`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `batch_klasifikasi_stats`
--
ALTER TABLE `batch_klasifikasi_stats`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=8;

--
-- AUTO_INCREMENT for table `data_uji`
--
ALTER TABLE `data_uji`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=37;

--
-- AUTO_INCREMENT for table `pasien`
--
ALTER TABLE `pasien`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=21;

--
-- AUTO_INCREMENT for table `training_data`
--
ALTER TABLE `training_data`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=288;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `id` int NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=13;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
