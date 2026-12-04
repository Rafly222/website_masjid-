-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Server version:               8.0.39 - MySQL Community Server - GPL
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


-- Dumping database structure for db_masjid_nashruddin

-- Dumping structure for table db_masjid_nashruddin.galeri
CREATE TABLE IF NOT EXISTS `galeri` (
  `id` int NOT NULL AUTO_INCREMENT,
  `image_path` varchar(255) NOT NULL,
  `caption` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_masjid_nashruddin.galeri: ~2 rows (approximately)
INSERT INTO `galeri` (`id`, `image_path`, `caption`, `created_at`) VALUES
	(2, '1766733584_694e3710ec988.jpeg', 'Makam Pendiri Masjid Nashruddin', '2025-12-26 07:19:44'),
	(3, '1766743494_694e5dc6aee3f.jpeg', 'Memperingati Hari Santri Nasional', '2025-12-26 10:04:54');

-- Dumping structure for table db_masjid_nashruddin.kegiatan
CREATE TABLE IF NOT EXISTS `kegiatan` (
  `id` int NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('Kajian','Sosial','Pendidikan') COLLATE utf8mb4_unicode_ci DEFAULT 'Kajian',
  `speaker` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `schedule` text COLLATE utf8mb4_unicode_ci,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table db_masjid_nashruddin.kegiatan: ~1 rows (approximately)
INSERT INTO `kegiatan` (`id`, `title`, `category`, `speaker`, `schedule`, `description`, `created_at`, `image_path`) VALUES
	(3, 'Kajian Memek', 'Kajian', 'Ustad Sony', 'Jumat, Ba\'da Maghrib', 'Mari hadiri bapak ibu ', '2025-12-26 08:39:21', '1766738361_694e49b91e37e.jpg');

-- Dumping structure for table db_masjid_nashruddin.users
CREATE TABLE IF NOT EXISTS `users` (
  `id` int NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `password` varchar(255) NOT NULL,
  `full_name` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Dumping data for table db_masjid_nashruddin.users: ~0 rows (approximately)
INSERT INTO `users` (`id`, `username`, `password`, `full_name`, `created_at`) VALUES
	(1, 'Huda', '$2y$10$.TM2pDGXd6TZBdzhVqg9kesSNPwfgkNU48Qu8kl0.6NH8kLF80h.O', 'Huda Baihaqi', '2025-12-25 17:53:29');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
