-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.30 - MySQL Community Server - GPL
-- Server OS:                    Win64
-- HeidiSQL Version:             12.1.0.6537
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

-- Dumping structure for table kostifyup_db.kamar
CREATE TABLE IF NOT EXISTS `kamar` (
  `id_kamar` int NOT NULL AUTO_INCREMENT,
  `nomor_kamar` varchar(10) NOT NULL,
  `harga` int NOT NULL,
  `status` enum('kosong','terisi') DEFAULT 'kosong',
  PRIMARY KEY (`id_kamar`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kostifyup_db.kamar: ~1 rows (approximately)
INSERT INTO `kamar` (`id_kamar`, `nomor_kamar`, `harga`, `status`) VALUES
	(1, 'A1', 800000, 'terisi'),
	(3, 'B1', 900000, 'kosong'),
	(4, 'A2', 800000, 'terisi'),
	(5, 'B2', 900000, 'kosong'),
	(6, 'A3', 800000, 'terisi');

-- Dumping structure for table kostifyup_db.penghuni
CREATE TABLE IF NOT EXISTS `penghuni` (
  `id_penghuni` int NOT NULL AUTO_INCREMENT,
  `id_user` int NOT NULL,
  `id_kamar` int NOT NULL,
  `nama_lengkap` varchar(100) NOT NULL,
  `tanggal_masuk` date NOT NULL,
  PRIMARY KEY (`id_penghuni`),
  KEY `id_user` (`id_user`),
  KEY `id_kamar` (`id_kamar`),
  CONSTRAINT `penghuni_ibfk_1` FOREIGN KEY (`id_user`) REFERENCES `users` (`id_user`) ON DELETE CASCADE,
  CONSTRAINT `penghuni_ibfk_2` FOREIGN KEY (`id_kamar`) REFERENCES `kamar` (`id_kamar`) ON DELETE RESTRICT
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kostifyup_db.penghuni: ~0 rows (approximately)
INSERT INTO `penghuni` (`id_penghuni`, `id_user`, `id_kamar`, `nama_lengkap`, `tanggal_masuk`) VALUES
	(1, 3, 4, 'Joshua', '2026-05-01'),
	(2, 4, 1, 'James Cave', '2026-04-01'),
	(3, 5, 6, 'Edward', '2026-05-23');

-- Dumping structure for table kostifyup_db.tagihan
CREATE TABLE IF NOT EXISTS `tagihan` (
  `id_tagihan` int NOT NULL AUTO_INCREMENT,
  `id_penghuni` int NOT NULL,
  `bulan` varchar(20) NOT NULL,
  `total_tagihan` int NOT NULL,
  `status_bayar` enum('belum_lunas','lunas') DEFAULT 'belum_lunas',
  PRIMARY KEY (`id_tagihan`),
  KEY `id_penghuni` (`id_penghuni`),
  CONSTRAINT `tagihan_ibfk_1` FOREIGN KEY (`id_penghuni`) REFERENCES `penghuni` (`id_penghuni`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kostifyup_db.tagihan: ~0 rows (approximately)
INSERT INTO `tagihan` (`id_tagihan`, `id_penghuni`, `bulan`, `total_tagihan`, `status_bayar`) VALUES
	(1, 2, 'April 2026', 800000, 'lunas'),
	(2, 2, 'Mei 2026', 800000, 'belum_lunas'),
	(3, 1, 'Mei 2026', 800000, 'belum_lunas'),
	(4, 3, 'Mei 2026', 800000, 'lunas');

-- Dumping structure for table kostifyup_db.users
CREATE TABLE IF NOT EXISTS `users` (
  `id_user` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(50) NOT NULL,
  `role` enum('owner','resident') NOT NULL,
  PRIMARY KEY (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table kostifyup_db.users: ~2 rows (approximately)
INSERT INTO `users` (`id_user`, `username`, `password`, `role`) VALUES
	(1, 'admin', 'admin123', 'owner'),
	(2, 'user', 'user123', 'resident'),
	(3, 'Joshua', 'qwerty', 'resident'),
	(4, 'Jamescave', 'cavebro', 'resident'),
	(5, 'Edward', 'anaheimers', 'resident');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
