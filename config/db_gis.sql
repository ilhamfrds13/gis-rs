-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.4.3 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping database structure for db_gis
CREATE DATABASE IF NOT EXISTS `db_gis` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;
USE `db_gis`;

-- Dumping structure for table db_gis.fasilitas_kesehatan
DROP TABLE IF EXISTS `fasilitas_kesehatan`;
CREATE TABLE IF NOT EXISTS `fasilitas_kesehatan` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_faskes` varchar(255) NOT NULL,
  `jenis` enum('Rumah Sakit','Puskesmas','Klinik') NOT NULL,
  `fasilitas_tersedia` text NOT NULL,
  `alamat` text NOT NULL,
  `latitude` decimal(10,8) NOT NULL,
  `longitude` decimal(11,8) NOT NULL,
  `kapasitas` int(11) DEFAULT NULL,
  `foto` varchar(255) DEFAULT NULL,
  `kecamatan` varchar(100) DEFAULT NULL,
  `no_telepon` varchar(20) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gis.fasilitas_kesehatan: ~27 rows (approximately)
INSERT INTO `fasilitas_kesehatan` (`id`, `nama_faskes`, `jenis`, `fasilitas_tersedia`, `alamat`, `latitude`, `longitude`, `kapasitas`, `foto`, `kecamatan`, `no_telepon`) VALUES
	(1, 'Rumah Sakit Umum Daerah Dr. Zainoel Abidin', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Rehabilitasi Medik, Hemodialisis, ICU, NICU, PICU', 'Jl. T. Nyak Arief No. 1, Banda Aceh', 5.54829000, 95.32375300, 500, '1760702273_rs cempaka alazra.jpg', 'Banda Raya', '(0651) 34565'),
	(2, 'Rumah Sakit Ibu dan Anak Pemerintah Aceh', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, NICU, PICU, Perinatologi', 'Jl. Tgk. Chik Ditiro No. 17, Banda Aceh', 5.55147000, 95.31914000, 200, '1760720230_rs cempaka lima.jpg', 'Banda Raya', '(0651) 34567'),
	(3, 'Rumah Sakit Tk. II Iskandar Muda', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Hemodialisis, ICU', 'Jl. Tgk. Chik Pante Kulu No. 1, Banda Aceh', 5.54829000, 95.32375300, 300, '1760706176_Rumah Sakit Tk.II Iskandar Muda, Banda Aceh.jpeg', 'Banda Raya', '(0651) 34568'),
	(4, 'Rumah Sakit Harapan Bunda', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Kandungan, Anak', 'Jl. Tgk. Chik Ditiro No. 15, Banda Aceh', 5.55147000, 95.31914000, 150, '1760720934_rs harapan bunda.jpg', 'Banda Raya', '(0651) 34569'),
	(5, 'Rumah Sakit Cempaka Az-Zahra', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Hemodialisis', 'Jl. Tgk. Chik Ditiro No. 13, Banda Aceh', 5.55147000, 95.31914000, 200, '1760702273_rs cempaka alazra.jpg', 'Banda Raya', '(0651) 34570'),
	(6, 'Rumah Sakit Meuraxa', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, ICU, Hemodialisis', 'Jl. Jenderal Ahmad Yani No. 1, Banda Aceh', 5.54829000, 95.32375300, 400, '1760704104_rumah sakit meraxa.jpg', 'Banda Raya', '(0651) 34571'),
	(7, 'Rumah Sakit USK', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, ICU, Hemodialisis, Rehabilitasi', 'Jl. Tgk. Chik Ditiro No. 7, Banda Aceh', 5.55147000, 95.31914000, 350, '1760707848_rs usk.jpeg', 'Banda Raya', '(0651) 34572'),
	(8, 'Rumah Sakit Byangkara', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Forensik', 'Jl. Tgk. Chik Ditiro No. 5, Banda Aceh', 5.55147000, 95.31914000, 250, '1760188961_DINKES.webp', 'Banda Raya', '(0651) 34573'),
	(9, 'Rumah Sakit Cempaka Lima', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, Kandungan, Anak', 'Jl. Tgk. Chik Ditiro No. 11, Banda Aceh', 5.55147000, 95.31914000, 180, '1760720230_rs cempaka lima.jpg', 'Banda Raya', '(0651) 34574'),
	(10, 'Rumah Sakit PUR', 'Rumah Sakit', 'IGD 24 Jam, Rawat Inap, Operasi, Radiologi, Laboratorium, Farmasi, ICU', 'Jl. Tgk. Chik Ditiro No. 9, Banda Aceh', 5.55147000, 95.31914000, 220, '1760721974_RSPUR.jpeg', 'Banda Raya', '(0651) 34575'),
	(11, 'Puskesmas Batoh', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Batoh, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761478656_ps Batoh.jpg', 'Banda Raya', '(0651) 34576'),
	(12, 'Puskesmas Baiturrahman', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Baiturrahman, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761478693_ps Baiturrahman.jpg', 'Banda Raya', '(0651) 34577'),
	(13, 'Puskesmas Jeulingke', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Jeulingke, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761478732_Puskesmas Jeulingke.jpg', 'Banda Raya', '(0651) 34578'),
	(14, 'Puskesmas Kuta Alam', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Kuta Alam, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761478757_ps kuta alam.jpg', 'Banda Raya', '(0651) 34579'),
	(15, 'Puskesmas Kopelma Darussalam', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Kopelma Darussalam, Banda Aceh', 5.54829000, 95.32375300, NULL, '1760731439_puskesmas kopelma-darussalam.jpg', 'Banda Raya', '(0651) 34580'),
	(16, 'Puskesmas Lampaseh Kota', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Lampaseh Kota, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761478818_ps Lampaseh Kota.jpg', 'Banda Raya', '(0651) 34581'),
	(17, 'Puskesmas Banda Raya', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Banda Raya, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761479351_ps banda raya.jpg', 'Banda Raya', '(0651) 34582'),
	(18, 'Puskesmas Ulee Kareng', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Ulee Kareng, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761479425_ps Ulee Kareng.jpg', 'Banda Raya', '(0651) 34583'),
	(19, 'Puskesmas Jaya Baru', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Jaya Baru, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761479489_ps jaya baru.jpg', 'Banda Raya', '(0651) 34584'),
	(20, 'Puskesmas Muraxsa', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Muraxsa, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761479532_ps muraxsa.jpeg', 'Banda Raya', '(0651) 34585'),
	(21, 'Puskesmas Lampulo', 'Puskesmas', 'Pelayanan Umum, Imunisasi, KB, Gizi, Kesehatan Ibu dan Anak, Laboratorium Sederhana', 'Jl. Lampulo, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761481152_ps lampulo.jpg', 'Banda Raya', '(0651) 34586'),
	(22, 'Klinik Pratama Sentra Medika', 'Klinik', 'Pelayanan Umum, Gigi, Laboratorium, Farmasi, USG', 'Jl. Tgk. Chik Ditiro No. 20, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761481236_kl Klinik Pratama HB Sentra Medika.jpg', 'Banda Raya', '(0651) 34587'),
	(23, 'Klinik Pratama USK', 'Klinik', 'Pelayanan Umum, Gigi, Laboratorium, Farmasi', 'Jl. Tgk. Chik Ditiro No. 22, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761481266_kl Klinik Pratama PKBI Aceh.jpg', 'Banda Raya', '(0651) 34588'),
	(24, 'Klinik Lambung dan Hati', 'Klinik', 'Spesialis Penyakit Dalam, Endoskopi, Laboratorium', 'Jl. Tgk. Chik Ditiro No. 24, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761481344_kl Lambung Dan Hati.jpg', 'Banda Raya', '(0651) 34589'),
	(25, 'Klinik Mitra Medistra', 'Klinik', 'Pelayanan Umum, Gigi, Laboratorium, Farmasi, Vaksinasi', 'Jl. Tgk. Chik Ditiro No. 26, Banda Aceh', 5.54829000, 95.32375300, NULL, '1761481554_kl Klinik Mitra Medistra.jpg', 'Banda Raya', '(0651) 34590'),
	(26, 'Klinik Bunda Thamrin Aceh', 'Klinik', 'Kandungan, Kebidanan, USG, Laboratorium', 'Jl. Tgk. Chik Ditiro No. 28, Banda Aceh', 5.55147000, 95.31914000, NULL, '1761481808_kl Bunda Thamrin Aceh.jpg', 'Banda Raya', '(0651) 34591'),
	(27, 'Klinik Latifah', 'Klinik', 'Pelayanan Umum, Gigi, Laboratorium, Farmasi', 'Jl. Tgk. Chik Ditiro No. 30, Banda Aceh', 5.54829000, 95.32375300, NULL, '1760709280_KLINIK LATIFAH.jpeg', 'Banda Raya', '(0651) 34592');

-- Dumping structure for table db_gis.dokter
DROP TABLE IF EXISTS `dokter`;
CREATE TABLE IF NOT EXISTS `dokter` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nama_dokter` varchar(100) NOT NULL,
  `spesialis` varchar(100) NOT NULL,
  `jam_praktek` varchar(50) NOT NULL,
  `id_faskes` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_faskes` (`id_faskes`),
  CONSTRAINT `dokter_ibfk_1` FOREIGN KEY (`id_faskes`) REFERENCES `fasilitas_kesehatan` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gis.dokter: ~25 rows (approximately)
INSERT INTO `dokter` (`id`, `nama_dokter`, `spesialis`, `jam_praktek`, `id_faskes`) VALUES
	(1, 'Dr. Ahmad Syahputra', 'Umum', '08:00 - 14:00', 1),
	(2, 'Dr. Siti Nurhaliza', 'Anak', '08:00 - 14:00', 1),
	(3, 'Dr. Muhammad Reza', 'Jantung', '08:00 - 14:00', 1),
	(4, 'Dr. Fitriani', 'Kandungan', '08:00 - 14:00', 1),
	(5, 'Dr. Budi Santoso', 'Umum', '08:00 - 16:00', 2),
	(6, 'Dr. Maya Sari', 'Gigi', '08:00 - 16:00', 2),
	(7, 'Dr. Hendra Gunawan', 'Umum', '08:00 - 16:00', 3),
	(8, 'Dr. Rina Amelia', 'Anak', '08:00 - 16:00', 3),
	(9, 'Dr. Dedi Kurniawan', 'Umum', '08:00 - 16:00', 4),
	(10, 'Dr. Sari Dewi', 'Kandungan', '08:00 - 16:00', 4),
	(11, 'Dr. Ahmad Fauzi', 'Umum', '08:00 - 16:00', 5),
	(12, 'Dr. Nina Marlina', 'Gigi', '08:00 - 16:00', 5),
	(13, 'Dr. Rahman Hakim', 'Umum', '08:00 - 16:00', 6),
	(14, 'Dr. Siska Putri', 'Anak', '08:00 - 16:00', 6),
	(15, 'Dr. Taufik Hidayat', 'Umum', '08:00 - 16:00', 7),
	(16, 'Dr. Maya Sari', 'Gigi', '08:00 - 16:00', 7),
	(17, 'Dr. Bambang Setiawan', 'Umum', '08:00 - 16:00', 8),
	(18, 'Dr. Lestari Wulandari', 'Gigi', '08:00 - 16:00', 8),
	(19, 'Dr. Agus Priyanto', 'Umum', '08:00 - 16:00', 9),
	(20, 'Dr. Dewi Sartika', 'Kandungan', '08:00 - 16:00', 9),
	(21, 'Dr. Rizki Ramadhan', 'Umum', '08:00 - 16:00', 10),
	(22, 'Dr. Nia Kurniasih', 'Anak', '08:00 - 16:00', 10),
	(23, 'Dr. Eko Prasetyo', 'Umum', '08:00 - 16:00', 11),
	(24, 'Dr. Sari Indah', 'Gigi', '08:00 - 16:00', 11),
	(25, 'Dr. Fajar Nugroho', 'Umum', '08:00 - 16:00', 12),
	(26, 'Dr. Maya Putri', 'Anak', '08:00 - 16:00', 12),
	(27, 'Dr. Hendra Wijaya', 'Umum', '08:00 - 16:00', 13),
	(28, 'Dr. Rina Sari', 'Kandungan', '08:00 - 16:00', 13),
	(29, 'Dr. Ahmad Rahman', 'Umum', '08:00 - 16:00', 14),
	(30, 'Dr. Siti Aminah', 'Gigi', '08:00 - 16:00', 14),
	(31, 'Dr. Budi Setiawan', 'Umum', '08:00 - 16:00', 15),
	(32, 'Dr. Nina Sari', 'Anak', '08:00 - 16:00', 15),
	(33, 'Dr. Rahman Hakim', 'Umum', '08:00 - 16:00', 16),
	(34, 'Dr. Sari Dewi', 'Kandungan', '08:00 - 16:00', 16),
	(35, 'Dr. Taufik Rahman', 'Umum', '08:00 - 16:00', 17),
	(36, 'Dr. Maya Sari', 'Gigi', '08:00 - 16:00', 17),
	(37, 'Dr. Bambang Setiawan', 'Umum', '08:00 - 16:00', 18),
	(38, 'Dr. Rina Amelia', 'Anak', '08:00 - 16:00', 18),
	(39, 'Dr. Dedi Kurniawan', 'Umum', '08:00 - 16:00', 19),
	(40, 'Dr. Sari Dewi', 'Kandungan', '08:00 - 16:00', 19),
	(41, 'Dr. Ahmad Fauzi', 'Umum', '08:00 - 16:00', 20),
	(42, 'Dr. Nina Marlina', 'Gigi', '08:00 - 16:00', 20),
	(43, 'Dr. Rahman Hakim', 'Umum', '08:00 - 16:00', 21),
	(44, 'Dr. Siska Putri', 'Anak', '08:00 - 16:00', 21),
	(45, 'Dr. Taufik Hidayat', 'Umum', '08:00 - 16:00', 22),
	(46, 'Dr. Maya Sari', 'Gigi', '08:00 - 16:00', 22),
	(47, 'Dr. Bambang Setiawan', 'Umum', '08:00 - 16:00', 23),
	(48, 'Dr. Rina Amelia', 'Anak', '08:00 - 16:00', 23),
	(49, 'Dr. Dedi Kurniawan', 'Umum', '08:00 - 16:00', 24),
	(50, 'Dr. Sari Dewi', 'Kandungan', '08:00 - 16:00', 24),
	(51, 'Dr. Ahmad Fauzi', 'Umum', '08:00 - 16:00', 25),
	(52, 'Dr. Nina Marlina', 'Gigi', '08:00 - 16:00', 25),
	(53, 'Dr. Rahman Hakim', 'Umum', '08:00 - 16:00', 26),
	(54, 'Dr. Siska Putri', 'Anak', '08:00 - 16:00', 26),
	(55, 'Dr. Taufik Hidayat', 'Umum', '08:00 - 16:00', 27),
	(56, 'Dr. Maya Sari', 'Gigi', '08:00 - 16:00', 27);

-- Dumping structure for table db_gis.users
DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` varchar(20) DEFAULT 'admin',
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Dumping data for table db_gis.users: ~1 rows (approximately)
INSERT INTO `users` (`id`, `username`, `password`, `role`) VALUES
	(1, 'admin', '$2y$10$QV59N1Kqb26MYEDBSXFqseNgNWbf8jqqaPUIq2snVAnUWZollAeOu', 'admin');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
