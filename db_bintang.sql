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


-- Dumping database structure for db_jurusan_bintang
CREATE DATABASE IF NOT EXISTS `db_jurusan_bintang` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;
USE `db_jurusan_bintang`;

-- Dumping structure for table db_jurusan_bintang.tbl_guru
CREATE TABLE IF NOT EXISTS `tbl_guru` (
  `id_guru` varchar(50) NOT NULL DEFAULT '',
  `id_mapel` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_0900_ai_ci NOT NULL DEFAULT '',
  `nama_guru` varchar(100) DEFAULT NULL,
  `nip` varchar(50) DEFAULT NULL,
  `foto` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_guru`),
  KEY `id_mapel` (`id_mapel`),
  CONSTRAINT `FK1` FOREIGN KEY (`id_mapel`) REFERENCES `tbl_mapel` (`id_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_jurusan_bintang.tbl_guru: ~6 rows (approximately)
INSERT INTO `tbl_guru` (`id_guru`, `id_mapel`, `nama_guru`, `nip`, `foto`) VALUES
	('g001', 'm001', 'Pak Andi', '000', '000'),
	('g002', 'm001', 'Pak Adi', '000', '000'),
	('g003', 'm001', 'Pak Bintang', '000', '000'),
	('g004', 'm001', 'Pak Deni', '000', '000'),
	('g005', 'm001', 'Bu Suminar', '000', '000'),
	('g006', 'm002', 'Bu Lisye', '000', '000');

-- Dumping structure for table db_jurusan_bintang.tbl_mapel
CREATE TABLE IF NOT EXISTS `tbl_mapel` (
  `id_mapel` varchar(50) NOT NULL DEFAULT '',
  `nama_mapel` varchar(50) DEFAULT NULL,
  `kode_mapel` varchar(50) DEFAULT NULL,
  PRIMARY KEY (`id_mapel`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_jurusan_bintang.tbl_mapel: ~5 rows (approximately)
INSERT INTO `tbl_mapel` (`id_mapel`, `nama_mapel`, `kode_mapel`) VALUES
	('m001', 'RPL', '001'),
	('m002', 'MP', '002'),
	('m003', 'Bahasa Indonesia', '003'),
	('m004', 'Bahasa Inggris', '004'),
	('m005', 'Bahasa Sunda', '005');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
