
/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;
DROP TABLE IF EXISTS `activity_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `activity_logs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `actor_id` bigint(20) unsigned DEFAULT NULL,
  `actor_role` varchar(20) NOT NULL,
  `action` varchar(60) NOT NULL,
  `entity` varchar(60) NOT NULL,
  `entity_id` bigint(20) unsigned DEFAULT NULL,
  `detail` text DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `activity_logs_actor_id_created_at_index` (`actor_id`,`created_at`),
  KEY `activity_logs_created_at_index` (`created_at`),
  CONSTRAINT `activity_logs_actor_id_foreign` FOREIGN KEY (`actor_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `activity_logs` WRITE;
/*!40000 ALTER TABLE `activity_logs` DISABLE KEYS */;
INSERT INTO `activity_logs` VALUES (1,3,'staff','booking.confirm','booking',20,'\"{\\\"code\\\":\\\"TK-00VMEV\\\"}\"','127.0.0.1','2026-10-29 01:06:55'),(2,3,'staff','booking.confirm','booking',19,'\"{\\\"code\\\":\\\"TK-00WH8R\\\"}\"','127.0.0.1','2026-10-29 01:45:55'),(3,3,'staff','booking.confirm','booking',18,'\"{\\\"code\\\":\\\"TK-00039X\\\"}\"','127.0.0.1','2026-10-29 02:04:55'),(4,3,'staff','booking.confirm','booking',17,'\"{\\\"code\\\":\\\"TK-00LPJO\\\"}\"','127.0.0.1','2026-10-28 23:17:55'),(5,3,'staff','booking.confirm','booking',16,'\"{\\\"code\\\":\\\"TK-006C4N\\\"}\"','127.0.0.1','2026-10-29 00:48:55'),(6,3,'staff','booking.confirm','booking',15,'\"{\\\"code\\\":\\\"TK-009FLY\\\"}\"','127.0.0.1','2026-10-29 00:45:55');
/*!40000 ALTER TABLE `activity_logs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `articles` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` varchar(255) DEFAULT NULL,
  `content` longtext NOT NULL,
  `cover_path` varchar(255) DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT 0,
  `author_id` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_author_id_foreign` (`author_id`),
  KEY `articles_is_published_index` (`is_published`),
  CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'Tips Memilih Tenda untuk Pemula','tips-memilih-tenda-untuk-pemula','Tenda yang pas membuat pengalaman camping jadi nyaman. Pelajari kapasitas, bahan, dan harga sewa yang wajar sebelum memutuskan.','<p>Buat kamu yang baru pertama kali camping, tenda sering jadi alat pertama yang dipinjam. Sebelum menekan tombol reservasi, perhatikan tiga hal berikut.</p><h3>1. Kapasitas</h3><p>Jangan sewa tenda berdasarkan jumlah orang yang tidur saja. Kapasitas 4P idealnya untuk 3 orang dewasa plus backpack, karena lantai tenda dipakai juga untuk barang.</p><h3>2. Bahan dan double layer</h3><p>Di pegunungan Indonesia hujan bisa datang mendadak. Pilih tenda double layer dengan flysheet penuh dan seam taping. Bahan polyster tahan lebih lama dibanding plastik biasa.</p><h3>3. Anggaran sewa</h3><p>Harga sewa tenda standar berkisar Rp60.000 sampai Rp120.000 per hari. Kalau harga jauh di bawah itu, cek kondisi tenda lebih rinci sebelum dibawa turun.</p><p>Terakhir, pastikan kamu simulasi mendirikan tenda di rumah dulu. Banyak kegagalan percobaan pertama karena pasak dan pole belum dipahami.</p>',NULL,1,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,'Checklist Alat Camping','checklist-alat-camping','Daftar alat wajib camping di gunung maupun camping ground. Tinggal centang sebelum berangkat.','<p>Checklist berikut sudah cukup untuk camping dua hari satu malam yang aman dan nyaman.</p><h3>Perlindungan</h3><ul><li>Tenda sesuai kapasitas</li><li>Flysheet tambahan</li><li>Matras dan sleeping bag</li></ul><h3>Makan dan masak</h3><ul><li>Kompor portable plus gas cadangan</li><li>Nesting set atau peralatan masak ringan</li><li>Air minum minimal 2 liter per orang per hari</li></ul><h3>Penerangan dan keamanan</h3><ul><li>Lampu tenda rechargeable</li><li>Senter atau headlamp</li><li>Powerbank dan kabel data</li></ul><h3>Lainnya</h3><ul><li>Meja dan kursi lipat</li><li>Trash bag untuk atur sampah</li><li>P3K dan obat pribadi</li></ul><p>Screenshot daftar ini supaya tidak ada yang tertinggal di rumah, dan biasakan mengecek ulang 30 menit sebelum berangkat.</p>',NULL,1,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,'Panduan Merawat Alat Camping','panduan-merawat-alat-camping','Alat yang dirawat dengan baik bisa bertahan bertahun-tahun. Beginilah cara merawat tenda, sleeping bag, dan kompor sewaan.','<p>Alat sewa tetap butuh perhatian pengguna. Berikut cara merawatnya supaya deposit penggantian tidak berpotensi hangus.</p><h3>Tenda</h3><p>Keringkan tenda sepenuhnya sebelum dikemas. Pasang tenda lembap membuat jamur berkembang dan lapisan poliuretan cepat rusak.</p><h3>Sleeping bag</h3><p>Bilas dengan deterjen ringan atau cukup diangin-anginkan setelah dipakai. Jangan digosok kasar karena bisa merusak serat pengisolasi.</p><h3>Kompor</h3><p>Pastikan gas sudah dilepas dan tutup rapat. Bersihkan bara atau sisa bahan makanan sebelum dikembalikan.</p><h3>Umum</h3><p>Lap semua alat dengan kain kering sebelum dikembalikan ke gudang. Kalau ada kerusakan kecil, laporkan saat penyerahan supaya bisa diperiksa bersama staff.</p>',NULL,1,3,'2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `booking_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `equipment_id` bigint(20) unsigned NOT NULL,
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `unit_price` int(10) unsigned NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`),
  KEY `booking_items_booking_id_foreign` (`booking_id`),
  KEY `booking_items_equipment_id_index` (`equipment_id`),
  CONSTRAINT `booking_items_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `booking_items_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=55 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `booking_items` WRITE;
/*!40000 ALTER TABLE `booking_items` DISABLE KEYS */;
INSERT INTO `booking_items` VALUES (1,1,1,1,75000),(2,1,5,2,20000),(3,1,6,2,15000),(4,1,9,1,15000),(5,2,2,2,60000),(6,2,5,4,20000),(7,2,6,4,15000),(8,3,1,1,75000),(9,3,7,1,25000),(10,3,8,4,15000),(11,3,9,2,15000),(12,4,3,1,120000),(13,4,5,6,20000),(14,4,6,6,15000),(15,5,2,1,60000),(16,5,5,2,20000),(17,5,10,1,20000),(18,6,1,1,75000),(19,6,6,3,15000),(20,6,8,2,15000),(21,7,12,1,35000),(22,7,13,1,25000),(23,7,9,2,15000),(24,8,2,2,60000),(25,8,5,4,20000),(26,9,1,1,75000),(27,9,5,3,20000),(28,9,6,3,15000),(29,10,4,1,30000),(30,10,8,2,15000),(31,11,11,2,50000),(32,11,10,1,20000),(33,12,1,1,75000),(34,12,7,1,25000),(35,12,8,4,15000),(36,12,9,2,15000),(37,13,3,1,120000),(38,13,5,4,20000),(39,13,6,4,15000),(40,14,2,1,60000),(41,14,13,1,25000),(42,15,2,1,60000),(43,15,5,2,20000),(44,16,2,1,60000),(45,16,5,2,20000),(46,17,2,1,60000),(47,17,5,2,20000),(48,18,1,1,75000),(49,18,9,1,15000),(50,19,12,1,35000),(51,19,13,1,25000),(52,20,2,2,60000),(53,20,5,4,20000),(54,20,6,4,15000);
/*!40000 ALTER TABLE `booking_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `code` varchar(20) NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `status` enum('pending','confirmed','cancelled','completed') NOT NULL DEFAULT 'pending',
  `total_price` int(10) unsigned NOT NULL DEFAULT 0,
  `deposit_total` int(10) unsigned NOT NULL DEFAULT 0,
  `contact_name` varchar(255) NOT NULL,
  `contact_email` varchar(255) NOT NULL,
  `contact_phone` varchar(20) NOT NULL,
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `bookings_code_unique` (`code`),
  KEY `bookings_user_id_foreign` (`user_id`),
  KEY `bookings_start_date_end_date_index` (`start_date`,`end_date`),
  KEY `bookings_status_index` (`status`),
  CONSTRAINT `bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,'TK-00FZIW',4,'2026-10-08','2026-10-11','completed',640000,210000,'Umar User','user@demo.test','0812-1111-0004','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,'TK-00RHSG',5,'2026-10-09','2026-10-12','completed',1040000,340000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,'TK-00TNHX',6,'2026-10-12','2026-10-15','completed',760000,250000,'Dr. Darron Feest','ntremblay@example.com','+13024338595','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,'TK-00SHO7',7,'2026-10-14','2026-10-17','completed',1320000,420000,'Asia Willms','ellis.toy@example.org','+17347009371','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,'TK-00T15Q',4,'2026-10-17','2026-10-20','completed',480000,160000,'Umar User','user@demo.test','0812-1111-0004','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,'TK-000S8V',5,'2026-10-18','2026-10-21','completed',600000,200000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,'TK-003QSE',6,'2026-10-19','2026-10-22','completed',360000,120000,'Dr. Darron Feest','ntremblay@example.com','+13024338595','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,'TK-001IDC',7,'2026-10-22','2026-10-25','completed',800000,260000,'Asia Willms','ellis.toy@example.org','+17347009371','paid','2026-10-29 07:30:54','2026-10-29 07:30:54'),(9,'TK-00PTXX',4,'2026-10-31','2026-11-03','confirmed',720000,235000,'Umar User','user@demo.test','0812-1111-0004','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(10,'TK-0078FJ',5,'2026-11-01','2026-11-04','confirmed',240000,80000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(11,'TK-0018L2',6,'2026-11-03','2026-11-06','confirmed',480000,150000,'Dr. Darron Feest','ntremblay@example.com','+13024338595','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(12,'TK-00K46X',7,'2026-11-04','2026-11-07','confirmed',760000,250000,'Asia Willms','ellis.toy@example.org','+17347009371','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(13,'TK-005W6Q',4,'2026-11-06','2026-11-09','confirmed',1040000,330000,'Umar User','user@demo.test','0812-1111-0004','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(14,'TK-004BSE',5,'2026-11-07','2026-11-10','confirmed',340000,110000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(15,'TK-009FLY',4,'2026-11-08','2026-11-11','cancelled',400000,130000,'Umar User','user@demo.test','0812-1111-0004','unpaid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(16,'TK-006C4N',5,'2026-11-10','2026-11-13','cancelled',400000,130000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','paid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(17,'TK-00LPJO',6,'2026-11-12','2026-11-15','cancelled',400000,130000,'Dr. Darron Feest','ntremblay@example.com','+13024338595','refunded','2026-10-29 07:30:55','2026-10-29 07:30:55'),(18,'TK-00039X',7,'2026-11-13','2026-11-16','pending',360000,120000,'Asia Willms','ellis.toy@example.org','+17347009371','unpaid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(19,'TK-00WH8R',4,'2026-11-18','2026-11-21','pending',240000,80000,'Umar User','user@demo.test','0812-1111-0004','unpaid','2026-10-29 07:30:55','2026-10-29 07:30:55'),(20,'TK-00VMEV',5,'2026-11-16','2026-11-19','pending',1040000,340000,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','+13327721032','unpaid','2026-10-29 07:30:55','2026-10-29 07:30:55');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) NOT NULL,
  `value` mediumtext NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) NOT NULL,
  `owner` varchar(255) NOT NULL,
  `expiration` int(11) NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `cancellation_requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cancellation_requests` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `user_id` bigint(20) unsigned NOT NULL,
  `reason` text NOT NULL,
  `status` enum('pending','approved','rejected') NOT NULL DEFAULT 'pending',
  `handled_by` bigint(20) unsigned DEFAULT NULL,
  `handled_note` text DEFAULT NULL,
  `refund_note` text DEFAULT NULL,
  `refund_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `handled_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `cancellation_requests_booking_id_foreign` (`booking_id`),
  KEY `cancellation_requests_user_id_foreign` (`user_id`),
  KEY `cancellation_requests_handled_by_foreign` (`handled_by`),
  CONSTRAINT `cancellation_requests_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  CONSTRAINT `cancellation_requests_handled_by_foreign` FOREIGN KEY (`handled_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `cancellation_requests_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `cancellation_requests` WRITE;
/*!40000 ALTER TABLE `cancellation_requests` DISABLE KEYS */;
INSERT INTO `cancellation_requests` VALUES (1,15,4,'Interferensi kondisi cuaca, mengurungkan rencana camping.','approved',3,'Memenuhi batas pembatalan, disetujui.','Refund dikirim sesuai persentase pengaturan sistem.',280000,'2026-10-28 07:30:55','2026-10-29 07:30:55','2026-10-29 07:30:55'),(2,16,5,'Berangkat kerja mendadak, tanggalnya kemungkinan diubah.','rejected',3,'Batas pembatalan dua hari terlewat, pengajuan tidak dapat diproses.',NULL,0,'2026-10-28 07:30:55','2026-10-29 07:30:55','2026-10-29 07:30:55'),(3,17,6,'Interferensi kondisi cuaca, mengurungkan rencana camping.','approved',3,'Memenuhi batas pembatalan, disetujui.','Refund dikirim sesuai persentase pengaturan sistem.',280000,'2026-10-28 07:30:55','2026-10-29 07:30:55','2026-10-29 07:30:55'),(4,18,7,'Jadwal berubah, mohon dibatalkan.','pending',NULL,NULL,NULL,0,NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55');
/*!40000 ALTER TABLE `cancellation_requests` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Tenda & Shelter','2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,'Tidur & Matras','2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,'Perabot Camping','2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,'Lampu & Kelistrikan','2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,'Ransel & Tas','2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,'Kompor & Masak','2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `condition_reports`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `condition_reports` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `equipment_id` bigint(20) unsigned NOT NULL,
  `equipment_condition` enum('good','damaged','lost') NOT NULL,
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  `note` text DEFAULT NULL,
  `replacement_fee` int(10) unsigned NOT NULL DEFAULT 0,
  `reported_by` bigint(20) unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `condition_reports_booking_id_foreign` (`booking_id`),
  KEY `condition_reports_equipment_id_foreign` (`equipment_id`),
  KEY `condition_reports_reported_by_foreign` (`reported_by`),
  CONSTRAINT `condition_reports_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`),
  CONSTRAINT `condition_reports_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`),
  CONSTRAINT `condition_reports_reported_by_foreign` FOREIGN KEY (`reported_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `condition_reports` WRITE;
/*!40000 ALTER TABLE `condition_reports` DISABLE KEYS */;
INSERT INTO `condition_reports` VALUES (1,1,1,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,1,5,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,1,6,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,1,9,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,2,2,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,2,5,'good',4,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,2,6,'good',4,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,3,1,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(9,3,7,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(10,3,8,'good',4,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(11,3,9,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(12,4,3,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(13,4,5,'good',6,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(14,4,6,'good',6,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(15,5,2,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(16,5,5,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(17,5,10,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(18,6,1,'damaged',1,'Batang tenda patah satu.',1500000,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(19,6,6,'good',3,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(20,6,8,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(21,7,12,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(22,7,13,'good',1,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(23,7,9,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(24,8,2,'good',2,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(25,8,5,'good',4,NULL,0,3,'2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `condition_reports` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `equipment`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `equipment` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `image_path` varchar(255) DEFAULT NULL,
  `total_stock` int(10) unsigned NOT NULL DEFAULT 0,
  `daily_rate` int(10) unsigned NOT NULL DEFAULT 0,
  `deposit_amount` int(10) unsigned NOT NULL DEFAULT 0,
  `replacement_cost` int(10) unsigned NOT NULL DEFAULT 0,
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `equipment_category_id_index` (`category_id`),
  CONSTRAINT `equipment_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `equipment` WRITE;
/*!40000 ALTER TABLE `equipment` DISABLE KEYS */;
INSERT INTO `equipment` VALUES (1,1,'Tenda Dome Kapasitas 4 Orang','Tenda dome double layer, tahan angin dan gerimis. Cocok untuk keluarga.','images/equipment/tenda-dome-4.svg',10,75000,100000,1500000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,1,'Tenda Dome Kapasitas 2 Orang','Ringan (2.1 kg), ideal untuk pendakian dan camping ground.','images/equipment/tenda-dome-2.svg',12,60000,80000,1200000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,1,'Tenda Tunnel Kapasitas 6 Orang','Ruang lega dengan dua pintu, dilengkapi flysheet penuh.','images/equipment/tenda-tunnel.svg',4,120000,150000,2500000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,1,'Flysheet 3x4 Meter','Pelindung ekstra dari hujan dan matahari di area aktivitas.','images/equipment/flysheet.svg',6,30000,40000,350000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,2,'Sleeping Bag Polar','Hangat sampai suhu 5C, mudah dibawa dengan kompresi.','images/equipment/sleeping-bag.svg',15,20000,25000,200000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,2,'Matras Camping Duplex','Inflatable duplex, tebal 5 cm, dilengkapi kantong.','images/equipment/matras.svg',15,15000,20000,120000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,3,'Meja Lipat Camping','Meja aluminium kokoh, ringan dan mudah dibawa.','images/equipment/meja-lipat.svg',10,25000,30000,300000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,3,'Kursi Lipat Camping','Kursi fishing dengan sandaran tidak licin, max 120 kg.','images/equipment/kursi-lipat.svg',12,15000,20000,250000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(9,4,'Lampu Tenda LED Rechargeable','Tiga mode cahaya, tahan 12 jam pemakaian.','images/equipment/lampu-tenda.svg',20,15000,20000,150000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(10,4,'Powerbank 10.000mAh Dual Port','Output dual port, tahan cipratan air.','images/equipment/powerbank.svg',8,20000,30000,250000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(11,5,'Ransel Carrier 60 Liter + Rain Cover','Backframe福祉 nyaman untuk long hike.','images/equipment/carrier.svg',8,50000,60000,800000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(12,6,'Kompor Portable Gas','Termasuk gas kaleng 220g, dilengkapi piezo igniter.','images/equipment/kompor.svg',8,35000,50000,400000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(13,6,'Nesting Set Peralatan Masak','Panci, wajan, dan teko untuk 4 orang, termasuk spatula.','images/equipment/nesting.svg',6,25000,30000,350000,1,'2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `equipment` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) NOT NULL,
  `connection` text NOT NULL,
  `queue` text NOT NULL,
  `payload` longtext NOT NULL,
  `exception` longtext NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `handover_checklists`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `handover_checklists` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `items` text DEFAULT NULL,
  `checked_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `handover_checklists_booking_id_unique` (`booking_id`),
  CONSTRAINT `handover_checklists_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `handover_checklists` WRITE;
/*!40000 ALTER TABLE `handover_checklists` DISABLE KEYS */;
INSERT INTO `handover_checklists` VALUES (1,1,'\"[\\\"1x Tenda Dome Kapasitas 4 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Lampu Tenda LED Rechargeable \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-08 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,2,'\"[\\\"2x Tenda Dome Kapasitas 2 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-09 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,3,'\"[\\\"1x Tenda Dome Kapasitas 4 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Meja Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Kursi Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Lampu Tenda LED Rechargeable \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-12 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,4,'\"[\\\"1x Tenda Tunnel Kapasitas 6 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"6x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"6x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-14 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,5,'\"[\\\"1x Tenda Dome Kapasitas 2 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Powerbank 10.000mAh Dual Port \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-17 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,6,'\"[\\\"1x Tenda Dome Kapasitas 4 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"3x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Kursi Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-18 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,7,'\"[\\\"1x Kompor Portable Gas \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Nesting Set Peralatan Masak \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Lampu Tenda LED Rechargeable \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-19 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,8,'\"[\\\"2x Tenda Dome Kapasitas 2 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\"]\"','2026-10-22 02:00:00','2026-10-29 07:30:54','2026-10-29 07:30:54'),(9,9,'\"[\\\"1x Tenda Dome Kapasitas 4 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"3x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"3x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(10,10,'\"[\\\"1x Flysheet 3x4 Meter \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Kursi Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(11,11,'\"[\\\"2x Ransel Carrier 60 Liter + Rain Cover \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Powerbank 10.000mAh Dual Port \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(12,12,'\"[\\\"1x Tenda Dome Kapasitas 4 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Meja Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Kursi Lipat Camping \\\\u2014 kondisi baik saat serah terima\\\",\\\"2x Lampu Tenda LED Rechargeable \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(13,13,'\"[\\\"1x Tenda Tunnel Kapasitas 6 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Sleeping Bag Polar \\\\u2014 kondisi baik saat serah terima\\\",\\\"4x Matras Camping Duplex \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(14,14,'\"[\\\"1x Tenda Dome Kapasitas 2 Orang \\\\u2014 kondisi baik saat serah terima\\\",\\\"1x Nesting Set Peralatan Masak \\\\u2014 kondisi baik saat serah terima\\\"]\"',NULL,'2026-10-29 07:30:55','2026-10-29 07:30:55');
/*!40000 ALTER TABLE `handover_checklists` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) NOT NULL,
  `name` varchar(255) NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext NOT NULL,
  `options` mediumtext DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) NOT NULL,
  `payload` longtext NOT NULL,
  `attempts` tinyint(3) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2024_01_10_000001_create_categories_table',1),(5,'2024_01_10_000002_create_equipment_table',1),(6,'2024_01_10_000003_create_packages_table',1),(7,'2024_01_10_000004_create_bookings_table',1),(8,'2024_01_10_000005_create_booking_items_table',1),(9,'2024_01_10_000006_create_cancellation_requests_table',1),(10,'2024_01_10_000007_create_condition_reports_table',1),(11,'2024_01_10_000008_create_handover_checklists_table',1),(12,'2024_01_10_000009_create_articles_table',1),(13,'2024_01_10_000010_create_activity_logs_table',1),(14,'2024_01_10_000011_create_payments_table',1),(15,'2024_01_10_000012_create_settings_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `package_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `package_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `package_id` bigint(20) unsigned NOT NULL,
  `equipment_id` bigint(20) unsigned NOT NULL,
  `qty` int(10) unsigned NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `package_items_package_id_equipment_id_unique` (`package_id`,`equipment_id`),
  KEY `package_items_equipment_id_foreign` (`equipment_id`),
  CONSTRAINT `package_items_equipment_id_foreign` FOREIGN KEY (`equipment_id`) REFERENCES `equipment` (`id`),
  CONSTRAINT `package_items_package_id_foreign` FOREIGN KEY (`package_id`) REFERENCES `packages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=20 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `package_items` WRITE;
/*!40000 ALTER TABLE `package_items` DISABLE KEYS */;
INSERT INTO `package_items` VALUES (1,1,2,1),(2,1,5,1),(3,1,6,1),(4,1,9,1),(5,2,1,1),(6,2,5,4),(7,2,6,4),(8,2,7,1),(9,2,8,4),(10,2,9,2),(11,3,3,1),(12,3,2,2),(13,3,5,8),(14,3,6,8),(15,3,7,2),(16,3,8,6),(17,3,9,4),(18,3,12,1),(19,3,13,1);
/*!40000 ALTER TABLE `package_items` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `packages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `packages` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `description` text DEFAULT NULL,
  `daily_rate` int(10) unsigned NOT NULL DEFAULT 0,
  `image_path` varchar(255) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `packages` WRITE;
/*!40000 ALTER TABLE `packages` DISABLE KEYS */;
INSERT INTO `packages` VALUES (1,'Paket Solo Camper','Semua kebutuhan camping single: tenda, tidur, dan penerangan.',90000,NULL,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,'Paket Family Camping (4 Orang)','Camping keluarga berenang nyaman: tenda 4P, meja kursi, dan dapur.',250000,NULL,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,'Paket Rombongan (8 Orang)','Untuk komunitas event berencana: dua tenda, dapur lengkap, dan perabot.',450000,NULL,'2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `packages` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) NOT NULL,
  `token` varchar(255) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `booking_id` bigint(20) unsigned NOT NULL,
  `method` varchar(30) NOT NULL,
  `amount` int(10) unsigned NOT NULL DEFAULT 0,
  `status` enum('pending','success','failed') NOT NULL DEFAULT 'pending',
  `provider_ref` varchar(60) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `payments_booking_id_index` (`booking_id`),
  CONSTRAINT `payments_booking_id_foreign` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'sandbox',640000,'success','SBX-K6LUJHMBIJ','2026-10-29 07:30:54','2026-10-29 07:30:54'),(2,2,'sandbox',1040000,'success','SBX-KRQLEHTIKF','2026-10-29 07:30:54','2026-10-29 07:30:54'),(3,3,'sandbox',760000,'success','SBX-FKLKJSDE5Y','2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,4,'sandbox',1320000,'success','SBX-YWQJ74K4DY','2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,5,'sandbox',480000,'success','SBX-7J3QJ4CJKO','2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,6,'sandbox',600000,'success','SBX-SAWCAUPQSF','2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,7,'sandbox',360000,'success','SBX-WKS4KSC6LN','2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,8,'sandbox',800000,'success','SBX-DX7VMMGUIZ','2026-10-29 07:30:54','2026-10-29 07:30:54'),(9,9,'sandbox',720000,'success','SBX-W2PFBYWYLB','2026-10-29 07:30:55','2026-10-29 07:30:55'),(10,10,'sandbox',240000,'success','SBX-BDGIQBJ2M6','2026-10-29 07:30:55','2026-10-29 07:30:55'),(11,11,'sandbox',480000,'success','SBX-FWBYTAV1BJ','2026-10-29 07:30:55','2026-10-29 07:30:55'),(12,12,'sandbox',760000,'success','SBX-HYVHBJ0LJF','2026-10-29 07:30:55','2026-10-29 07:30:55'),(13,13,'sandbox',1040000,'success','SBX-6YGV7KHFXA','2026-10-29 07:30:55','2026-10-29 07:30:55'),(14,14,'sandbox',340000,'success','SBX-IM0BOGCPQK','2026-10-29 07:30:55','2026-10-29 07:30:55'),(15,16,'sandbox',400000,'success','SBX-JMWS1FBHQJ','2026-10-29 07:30:55','2026-10-29 07:30:55');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `user_agent` text DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `settings` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `setting_key` varchar(60) NOT NULL,
  `setting_value` text DEFAULT NULL,
  `updated_by` bigint(20) unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `settings_setting_key_unique` (`setting_key`),
  KEY `settings_updated_by_foreign` (`updated_by`),
  CONSTRAINT `settings_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `settings` WRITE;
/*!40000 ALTER TABLE `settings` DISABLE KEYS */;
INSERT INTO `settings` VALUES (1,'business_name','TendaKu Adventure',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(2,'business_email','halo@tendaku.test',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(3,'business_phone','0812-0000-2026',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(4,'business_address','Jl. Merapi No. 12, Sleman, DIY',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(5,'operational_hours','08.00 - 20.00 WIB',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(6,'cancellation_deadline_days','2',1,'2026-10-29 07:30:55','2026-10-29 07:30:55'),(7,'default_refund_percentage','70',1,'2026-10-29 07:30:55','2026-10-29 07:30:55');
/*!40000 ALTER TABLE `settings` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','staff','admin') NOT NULL DEFAULT 'user',
  `is_active` tinyint(1) NOT NULL DEFAULT 1,
  `remember_token` varchar(100) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Adnan Admin','admin@demo.test2','2026-10-29 07:30:53','0812-1111-0001','$2y$12$KwqNe6/sN0IPRWwWapb.5OeuOWeI8nt6E73t2wHK7GsIWM10SRbVG','admin',1,NULL,'2026-10-29 07:30:53','2026-10-29 07:30:53'),(2,'Adnan Admin','admin@demo.test','2026-10-29 07:30:53','0812-1111-0002','$2y$12$XA4YzbJ.AS22usQoOE.Dj.F9iCKueJZ0Ck4zSp/hfhJEm.6gQ4Rj2','admin',1,NULL,'2026-10-29 07:30:53','2026-10-29 07:30:53'),(3,'Sari Staff','staff@demo.test','2026-10-29 07:30:54','0812-1111-0003','$2y$12$uDi61WZorAu8ZJM3FXkIn.v2rqZrOVvlCYztLALbqPc6XPaj9sxkG','staff',1,NULL,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(4,'Umar User','user@demo.test','2026-10-29 07:30:54','0812-1111-0004','$2y$12$HrbN/zQ/uoTv0.aFkYzqoeOmtX2.9e0vkc9WBqjqGVvdCAs8Rah5e','user',1,NULL,'2026-10-29 07:30:54','2026-10-29 07:30:54'),(5,'Ms. Lola Hoeger Jr.','nicklaus.lesch@example.org','2026-10-29 07:30:54','+13327721032','$2y$12$auQJxn296COcp9/4W9tjZeR1PUiM7wG9dsA.6XLppBUYrTOy8Dkha','user',1,'WXcvZyQTLC','2026-10-29 07:30:54','2026-10-29 07:30:54'),(6,'Dr. Darron Feest','ntremblay@example.com','2026-10-29 07:30:54','+13024338595','$2y$12$auQJxn296COcp9/4W9tjZeR1PUiM7wG9dsA.6XLppBUYrTOy8Dkha','user',1,'xnUd84NUQs','2026-10-29 07:30:54','2026-10-29 07:30:54'),(7,'Asia Willms','ellis.toy@example.org','2026-10-29 07:30:54','+17347009371','$2y$12$auQJxn296COcp9/4W9tjZeR1PUiM7wG9dsA.6XLppBUYrTOy8Dkha','user',1,'A9LqBkpIr1','2026-10-29 07:30:54','2026-10-29 07:30:54'),(8,'Rudi Nonaktif','inactive@demo.test','2026-10-29 07:30:54','+19145943170','$2y$12$auQJxn296COcp9/4W9tjZeR1PUiM7wG9dsA.6XLppBUYrTOy8Dkha','user',0,'ewx1ld0G5c','2026-10-29 07:30:54','2026-10-29 07:30:54');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

