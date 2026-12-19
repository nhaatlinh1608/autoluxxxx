-- MySQL dump 10.13  Distrib 8.0.44, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: autolux
-- ------------------------------------------------------
-- Server version	8.0.44

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `app_notifications`
--

DROP TABLE IF EXISTS `app_notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `app_notifications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'INFO',
  `data` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `read_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `app_notifications_user_id_index` (`user_id`),
  KEY `app_notifications_is_read_index` (`is_read`),
  CONSTRAINT `app_notifications_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `app_notifications_chk_1` CHECK (json_valid(`data`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `app_notifications`
--

LOCK TABLES `app_notifications` WRITE;
/*!40000 ALTER TABLE `app_notifications` DISABLE KEYS */;
/*!40000 ALTER TABLE `app_notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `articles`
--

DROP TABLE IF EXISTS `articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `articles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(280) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NEWS',
  `thumbnail` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `summary` text COLLATE utf8mb4_unicode_ci,
  `content` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `author_id` bigint unsigned DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `published_at` datetime DEFAULT NULL,
  `view_count` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `articles_slug_unique` (`slug`),
  KEY `articles_author_id_foreign` (`author_id`),
  KEY `articles_slug_index` (`slug`),
  KEY `articles_category_index` (`category`),
  KEY `articles_is_published_index` (`is_published`),
  CONSTRAINT `articles_author_id_foreign` FOREIGN KEY (`author_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `articles`
--

LOCK TABLES `articles` WRITE;
/*!40000 ALTER TABLE `articles` DISABLE KEYS */;
INSERT INTO `articles` VALUES (1,'Đánh giá Porsche 911 GTS 2026: Kỷ nguyên mới của động cơ T-Hybrid điện khí hoá','danh-gia-porsche-911-gts-2026-t-hybrid','REVIEW','uploads/articles/article-porsche-911-gts.jpg','Porsche 911 thế hệ 992.2 đưa hiệu năng thể thao lên tầm cao mới với hệ dẫn động lai điện T-Hybrid sản sinh 541 mã lực.','Porsche vừa chính thức trình làng phiên bản 911 Carrera GTS mới với công nghệ T-Hybrid đột phá, giúp chiếc xe tăng tốc từ 0 lên 100 km/h chỉ trong vỏn vẹn 3.0 giây. Hệ thống tăng áp khí xả tích hợp mô-tơ điện triệt tiêu hoàn toàn hiện tượng turbo lag, đem lại phản ứng chân ga tức thì và âm thanh Boxer mê hoặc đặc trưng.',1,1,'2026-10-06 07:18:01',1253,'2026-10-09 00:18:01','2026-12-18 05:12:01',NULL),(2,'AutoLux chính thức khai trương Siêu Showroom Flagship tại Landmark 81','autolux-khai-truong-sieu-showroom-landmark-81','NEWS','uploads/articles/article-showroom-flagship.jpg','Không gian trưng bày siêu xe và xe sang rộng hơn 2.500m2 tiêu chuẩn châu Âu lần đầu tiên xuất hiện tại trung tâm TP.HCM.','Với tổng diện tích mặt sàn hơn 2.500m2, AutoLux Landmark 81 mang đến trải nghiệm mua sắm siêu xe đẳng cấp 6 sao với phòng VIP Lounge cá nhân hóa, xưởng dịch vụ kỹ thuật tiêu chuẩn cao và đội ngũ chuyên gia tư vấn hàng đầu.',1,1,'2026-10-02 07:18:01',3420,'2026-10-09 00:18:01','2026-11-27 08:12:39',NULL),(3,'Quy trình giao xe hoàng gia tại AutoLux: Tỉ mỉ từ lễ bàn giao đến hoa chúc mừng','quy-trinh-giao-xe-hoang-gia-tai-autolux','GUIDE','uploads/articles/article-delivery-center.jpg','Mỗi khoảnh khắc nhận xe tại AutoLux là một kỷ niệm đáng nhớ với champagne thượng hạng, hoa tươi và nghi thức trang trọng.','Quy trình kiểm tra 168 điểm kỹ thuật PDI được thực hiện bởi đội ngũ kỹ sư lành nghề, đảm bảo chiếc xe xuất hiện trong tình trạng hoàn mỹ nhất trước khi lăn bánh về tay chủ nhân.',1,1,'2026-09-27 07:18:01',890,'2026-10-09 00:18:01','2026-11-27 08:12:39',NULL);
/*!40000 ALTER TABLE `articles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audit_logs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `module` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `record_id` bigint unsigned DEFAULT NULL,
  `old_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `new_values` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_user_id_foreign` (`user_id`),
  KEY `audit_logs_action_index` (`action`),
  KEY `audit_logs_module_index` (`module`),
  KEY `audit_logs_created_at_index` (`created_at`),
  CONSTRAINT `audit_logs_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `audit_logs_chk_1` CHECK (json_valid(`old_values`)),
  CONSTRAINT `audit_logs_chk_2` CHECK (json_valid(`new_values`))
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `audit_logs`
--

LOCK TABLES `audit_logs` WRITE;
/*!40000 ALTER TABLE `audit_logs` DISABLE KEYS */;
INSERT INTO `audit_logs` VALUES (1,1,'SYSTEM_INIT','SYSTEM',1,NULL,'{\"message\":\"Kh\\u1edfi t\\u1ea1o h\\u1ec7 th\\u1ed1ng AutoLux Showroom Management & Sales System ho\\u00e0n t\\u1ea5t.\"}','127.0.0.1','AutoLux Console Seeder','2026-10-09 00:18:01','2026-10-09 00:18:01'),(2,1,'ADMIN_LOGIN','AUTH',1,NULL,'{\"ip\":\"127.0.0.1\",\"portal\":\"quan-tri\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) HeadlessChrome/159.0.0.0 Safari/537.36','2026-12-18 07:41:27','2026-12-18 07:41:27'),(3,1,'LOGIN','AUTH',1,NULL,'{\"ip\":\"127.0.0.1\"}','127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/152.0.7977.167 Safari/537.36 Antigravity/2.36.0','2026-12-18 07:48:12','2026-12-18 07:48:12');
/*!40000 ALTER TABLE `audit_logs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `brands`
--

DROP TABLE IF EXISTS `brands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `brands` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(120) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `country` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `brands_slug_unique` (`slug`),
  KEY `brands_slug_index` (`slug`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `brands`
--

LOCK TABLES `brands` WRITE;
/*!40000 ALTER TABLE `brands` DISABLE KEYS */;
INSERT INTO `brands` VALUES (1,'Porsche','porsche','uploads/vehicles/porsche-911-gts-1.jpg','Đức','Biểu tượng xe thể thao đỉnh cao và sự hoàn hảo trong từng chi tiết kỹ nghệ cơ khí Đức.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-11-27 08:12:39'),(2,'Mercedes-Benz','mercedes-benz','uploads/vehicles/maybach-s680-1.jpg','Đức','Đỉnh cao của sự sang trọng, công nghệ dẫn đầu thế giới xe hơi trong hơn 130 năm.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-11-27 08:12:39'),(3,'BMW','bmw','uploads/vehicles/bmw-7series-1.jpg','Đức','Niềm cảm hứng lái bất tận - The Ultimate Driving Machine với công nghệ hiện đại hàng đầu.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-11-27 08:12:39'),(4,'Lexus','lexus','uploads/vehicles/lexus-lx600-1.jpg','Nhật Bản','Triết lý hiếu khách Omotenashi kết hợp độ bền bỉ và sự tĩnh lặng tuyệt đối.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-11-27 08:12:39'),(5,'Land Rover','land-rover','uploads/vehicles/range-rover-sv-1.jpg','Anh Quốc','Đẳng cấp quý tộc hoàng gia Anh kết hợp khả năng off-road huyền thoại.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-11-27 08:12:39');
/*!40000 ALTER TABLE `brands` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache_locks`
--

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `car_comparisons`
--

DROP TABLE IF EXISTS `car_comparisons`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car_comparisons` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `session_id` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `variant_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `car_comparisons_user_id_foreign` (`user_id`),
  CONSTRAINT `car_comparisons_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `car_comparisons_chk_1` CHECK (json_valid(`variant_ids`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_comparisons`
--

LOCK TABLES `car_comparisons` WRITE;
/*!40000 ALTER TABLE `car_comparisons` DISABLE KEYS */;
/*!40000 ALTER TABLE `car_comparisons` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `car_models`
--

DROP TABLE IF EXISTS `car_models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car_models` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `brand_id` bigint unsigned NOT NULL,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(170) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_models_slug_unique` (`slug`),
  KEY `car_models_brand_id_foreign` (`brand_id`),
  KEY `car_models_slug_index` (`slug`),
  CONSTRAINT `car_models_brand_id_foreign` FOREIGN KEY (`brand_id`) REFERENCES `brands` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_models`
--

LOCK TABLES `car_models` WRITE;
/*!40000 ALTER TABLE `car_models` DISABLE KEYS */;
INSERT INTO `car_models` VALUES (1,1,'911 Carrera','porsche-911-carrera','Huyền thoại thể thao động cơ đặt sau với DNA đua xe thuần túy.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(2,1,'Panamera','porsche-panamera','Chiếc sedan thể thao sang trọng đỉnh cao kết hợp hiệu năng vượt trội và không gian tiện nghi.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(3,2,'S-Class Maybach','mercedes-maybach-s-class','Biểu tượng tối thượng của giới tinh hoa và doanh nhân thành đạt.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(4,2,'G-Class','mercedes-amg-g-class','Ông vua địa hình việt dã biểu tượng với khả năng chinh phục mọi cung đường.','ACTIVE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(5,3,'7 Series','bmw-7-series','Sedan đầu bảng phong cách tương lai với rạp chiếu phim Theatre Screen 31.3 inch.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(6,4,'LX 600','lexus-lx-600','Mẫu SUV full-size sang trọng đầu bảng của thương hiệu hạng sang Nhật Bản.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(7,5,'Range Rover','range-rover-flagship','Chiếc SUV sang trọng đỉnh cao tinh tế bậc nhất trên thế giới.','ACTIVE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `car_models` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `car_variants`
--

DROP TABLE IF EXISTS `car_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `car_model_id` bigint unsigned NOT NULL,
  `variant_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_year` int NOT NULL,
  `engine` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `engine_capacity` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `horsepower` int DEFAULT NULL,
  `torque` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `transmission` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AUTOMATIC',
  `drivetrain` varchar(30) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fuel_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'GASOLINE',
  `seat_count` int NOT NULL DEFAULT '5',
  `warranty_period` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_mileage` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `warranty_description` text COLLATE utf8mb4_unicode_ci,
  `base_price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `description` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `car_variants_car_model_id_foreign` (`car_model_id`),
  CONSTRAINT `car_variants_car_model_id_foreign` FOREIGN KEY (`car_model_id`) REFERENCES `car_models` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_variants`
--

LOCK TABLES `car_variants` WRITE;
/*!40000 ALTER TABLE `car_variants` DISABLE KEYS */;
INSERT INTO `car_variants` VALUES (1,1,'911 Carrera GTS (992.2)',2026,'3.6L T-Hybrid Boxer 6 xi-lanh','3591 cc',541,'610 Nm','8-Speed PDK','RWD','HYBRID',4,'4 Năm','Không giới hạn km','Bảo hành chính hãng Porsche Toàn cầu kèm gói hỗ trợ Porsche Roadside 24/7',10580000000.00,'Đỉnh cao sức mạnh với động cơ T-Hybrid điện khí hóa hoàn toàn mới, tăng tốc 0-100 km/h chỉ 3.0 giây.','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00'),(2,2,'Panamera 4 E-Hybrid',2026,'2.9L Twin-Turbo V6 + Electric Motor','2894 cc',470,'650 Nm','8-Speed PDK','AWD','PLUG_IN_HYBRID',5,'4 Năm','Không giới hạn km','Bảo hành chính hãng Porsche 4 năm, pin hybrid bảo hành 8 năm.',6420000000.00,'Hệ thống treo chủ động Porsche Active Ride hoàn toàn mới mang đến độ êm ái chưa từng có.','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00'),(3,3,'Maybach S 680 4MATIC',2026,'6.0L V12 Biturbo','5980 cc',621,'900 Nm','9G-TRONIC','AWD','GASOLINE',4,'3 Năm','Không giới hạn km','Đặc quyền chăm sóc Maybach First Class toàn cầu',15990000000.00,'Khoang nội thất hạng nhất với ghế thương gia bọc da Nappa Exclusive, hệ thống âm thanh Burmester 4D High-End.','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00'),(4,4,'Mercedes-AMG G 63 V8 Biturbo',2026,'4.0L V8 Biturbo with Mild-Hybrid 48V','3982 cc',585,'850 Nm','AMG SPEEDSHIFT TCT 9G','4WD','GASOLINE',5,'3 Năm','Không giới hạn km','Gói bảo dưỡng cao cấp AMG Service Partner',11750000000.00,'Hệ thống treo AMG ACTIVE RIDE CONTROL mới nhất kiểm soát chống lật thủy lực vượt trội.','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00'),(5,5,'BMW 735i M Sport',2026,'3.0L TwinPower Turbo 6 xi-lanh','2998 cc',286,'425 Nm','8-Speed Steptronic Sport','RWD','MILD_HYBRID',5,'5 Năm','Không giới hạn km','Bảo hành 5 năm chính hãng BMW kèm gói cứu hộ khẩn cấp BMW Roadside Assistance',5199000000.00,'Màn hình Panorama Theatre Screen 8K 31.3 inch biến hàng ghế sau thành rạp chiếu phim di động đỉnh cao.','ACTIVE','2026-10-09 00:18:01','2026-10-09 00:18:01'),(6,6,'LX 600 VIP 4 Chỗ',2026,'3.5L V6 Twin-Turbo','3445 cc',409,'650 Nm','10-Speed Direct-Shift','4WD','GASOLINE',4,'5 Năm','Không giới hạn km','Bảo dưỡng miễn phí toàn diện 3 năm hoặc 60.000 km.',9210000000.00,'Cấu hình 4 chỗ độc bản với ghế sau thương gia ngả 48 độ, bàn làm việc và hệ thống giải trí độc lập.','ACTIVE','2026-10-09 00:18:01','2026-10-09 00:18:01'),(7,7,'Range Rover SV LWB P530',2026,'4.4L Twin-Turbo V8','4395 cc',530,'750 Nm','8-Speed ZF Automatic','AWD','GASOLINE',4,'5 Năm','150.000 km','Gói bảo dưỡng cao cấp Land Rover Care 5 năm.',23850000000.00,'Dòng SV cá nhân hóa đỉnh cao từ trung tâm Special Vehicle Operations (SVO) của Jaguar Land Rover.','ACTIVE','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `car_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_messages`
--

DROP TABLE IF EXISTS `chat_messages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_messages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `chat_session_id` bigint unsigned NOT NULL,
  `sender_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `sender_id` bigint unsigned DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `attachments` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `chat_messages_sender_id_foreign` (`sender_id`),
  KEY `chat_messages_chat_session_id_index` (`chat_session_id`),
  KEY `chat_messages_created_at_index` (`created_at`),
  CONSTRAINT `chat_messages_chat_session_id_foreign` FOREIGN KEY (`chat_session_id`) REFERENCES `chat_sessions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chat_messages_sender_id_foreign` FOREIGN KEY (`sender_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chat_messages_chk_1` CHECK (json_valid(`attachments`))
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_messages`
--

LOCK TABLES `chat_messages` WRITE;
/*!40000 ALTER TABLE `chat_messages` DISABLE KEYS */;
INSERT INTO `chat_messages` VALUES (1,1,'CUSTOMER',5,'Xin chào AutoLux! Tôi muốn tìm hiểu về dòng xe Porsche 911 Carrera GTS 2026 hiện có sẵn tại showroom không?',NULL,1,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(2,1,'AI',NULL,'Dạ AutoLux xin chào anh Đỗ Gia Huy! Mẫu Porsche 911 Carrera GTS 2026 động cơ T-Hybrid màu Carmine Red hiện đang có sẵn tại Flagship Landmark 81. Em đã kết nối anh với Chuyên viên tư vấn Lê Thanh Thảo để hỗ trợ trải nghiệm thực tế ngay hôm nay ạ!',NULL,1,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(3,2,'AI',NULL,'Xin chào! Hỗ trợ trực tuyến AutoLux sẵn sàng tư vấn thông tin xe và đặt lịch lái thử cho bạn.',NULL,0,'2026-12-18 05:11:51','2026-12-18 10:09:01'),(4,3,'AI',NULL,'Xin chào! Hỗ trợ trực tuyến AutoLux sẵn sàng tư vấn thông tin xe và đặt lịch lái thử cho bạn.',NULL,0,'2026-12-18 07:48:01','2026-12-18 10:09:01');
/*!40000 ALTER TABLE `chat_messages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `chat_sessions`
--

DROP TABLE IF EXISTS `chat_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `chat_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `session_token` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `customer_name` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `customer_email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `assigned_employee_id` bigint unsigned DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AI_ACTIVE',
  `topic` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_message_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `chat_sessions_session_token_unique` (`session_token`),
  KEY `chat_sessions_user_id_foreign` (`user_id`),
  KEY `chat_sessions_assigned_employee_id_foreign` (`assigned_employee_id`),
  KEY `chat_sessions_session_token_index` (`session_token`),
  KEY `chat_sessions_status_index` (`status`),
  CONSTRAINT `chat_sessions_assigned_employee_id_foreign` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `chat_sessions_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `chat_sessions`
--

LOCK TABLES `chat_sessions` WRITE;
/*!40000 ALTER TABLE `chat_sessions` DISABLE KEYS */;
INSERT INTO `chat_sessions` VALUES (1,'sess_2cc1d6e0853ef43f53998d8fd50468a1',5,'Đỗ Gia Huy','0988776655','customer@autolux.vn',1,'AI_ACTIVE','Tư vấn thông số và lịch lái thử Porsche 911 GTS','2026-10-09 07:18:01','2026-10-09 00:18:01','2026-10-09 00:18:01'),(2,'chat_f892f68fef80f3a20248d601227fd010',NULL,'Khách hàng',NULL,NULL,NULL,'AI_ACTIVE',NULL,'2026-12-18 12:11:51','2026-12-18 05:11:51','2026-12-18 05:11:51'),(3,'chat_1376575af51bb37d9fe3be1d2fa6736a',NULL,'Khách hàng',NULL,NULL,NULL,'AI_ACTIVE',NULL,'2026-12-18 14:48:01','2026-12-18 07:48:01','2026-12-18 07:48:01');
/*!40000 ALTER TABLE `chat_sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `consultations`
--

DROP TABLE IF EXISTS `consultations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `consultations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `consultation_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `vehicle_id` bigint unsigned DEFAULT NULL,
  `showroom_id` bigint unsigned DEFAULT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_contact` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PHONE',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `customer_notes` text COLLATE utf8mb4_unicode_ci,
  `assigned_employee_id` bigint unsigned DEFAULT NULL,
  `staff_notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `consultations_consultation_code_unique` (`consultation_code`),
  KEY `consultations_user_id_foreign` (`user_id`),
  KEY `consultations_vehicle_id_foreign` (`vehicle_id`),
  KEY `consultations_showroom_id_foreign` (`showroom_id`),
  KEY `consultations_assigned_employee_id_foreign` (`assigned_employee_id`),
  KEY `consultations_consultation_code_index` (`consultation_code`),
  KEY `consultations_status_index` (`status`),
  CONSTRAINT `consultations_assigned_employee_id_foreign` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consultations_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consultations_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `consultations_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `consultations`
--

LOCK TABLES `consultations` WRITE;
/*!40000 ALTER TABLE `consultations` DISABLE KEYS */;
INSERT INTO `consultations` VALUES (1,'REQ-2026-001',5,1,1,'Đỗ Gia Huy','0988776655','customer@autolux.vn','PHONE','CONTACTED','Cần tư vấn chính sách trả góp ngân hàng đối tác và hỗ trợ đăng ký biển số đẹp.',1,'Đã gửi bảng dự toán tài chính qua Zalo và email.','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `consultations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `customers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `customer_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `date_of_birth` date DEFAULT NULL,
  `gender` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `identity_number` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_vip` tinyint(1) NOT NULL DEFAULT '0',
  `vip_since` timestamp NULL DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_customer_code_unique` (`customer_code`),
  KEY `customers_user_id_foreign` (`user_id`),
  KEY `customers_customer_code_index` (`customer_code`),
  KEY `customers_is_vip_index` (`is_vip`),
  CONSTRAINT `customers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,5,'CUST-VIP-001','1988-06-20','Nam','079088001234','Khu biệt thự Chateau, Phú Mỹ Hưng, Quận 7','TP. Hồ Chí Minh',1,'2026-10-09 00:18:00','Khách hàng VIP Diamond, đam mê dòng thể thao Porsche và SUV Maybach.','2026-10-09 00:18:00','2026-10-09 00:18:00');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `deliveries`
--

DROP TABLE IF EXISTS `deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `deliveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `delivery_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `delivery_date` datetime NOT NULL,
  `delivery_location` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `recipient_phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `license_plate` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `odometer_reading` int NOT NULL DEFAULT '0',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'SCHEDULED',
  `handover_checklist` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `customer_signature` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivered_by` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `deliveries_delivery_code_unique` (`delivery_code`),
  KEY `deliveries_order_id_foreign` (`order_id`),
  KEY `deliveries_vehicle_id_foreign` (`vehicle_id`),
  KEY `deliveries_delivered_by_foreign` (`delivered_by`),
  KEY `deliveries_delivery_code_index` (`delivery_code`),
  KEY `deliveries_status_index` (`status`),
  CONSTRAINT `deliveries_delivered_by_foreign` FOREIGN KEY (`delivered_by`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliveries_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `deliveries_chk_1` CHECK (json_valid(`handover_checklist`))
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `deliveries`
--

LOCK TABLES `deliveries` WRITE;
/*!40000 ALTER TABLE `deliveries` DISABLE KEYS */;
/*!40000 ALTER TABLE `deliveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `employees`
--

DROP TABLE IF EXISTS `employees`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `employees` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `showroom_id` bigint unsigned DEFAULT NULL,
  `employee_code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `department` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hire_date` date DEFAULT NULL,
  `support_status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'OFFLINE',
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `employees_employee_code_unique` (`employee_code`),
  KEY `employees_user_id_foreign` (`user_id`),
  KEY `employees_showroom_id_foreign` (`showroom_id`),
  KEY `employees_employee_code_index` (`employee_code`),
  CONSTRAINT `employees_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `employees_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `employees`
--

LOCK TABLES `employees` WRITE;
/*!40000 ALTER TABLE `employees` DISABLE KEYS */;
INSERT INTO `employees` VALUES (1,2,1,'EMP-MGR-001','Ban Giám Đốc Chi Nhánh','Tổng Quản Lý Showroom','2022-01-15','ONLINE','ACTIVE','2026-10-09 00:17:59','2026-10-09 00:17:59'),(2,3,1,'EMP-SALES-001','Khối Kinh Doanh Xe Sang','Chuyên Viên Tư Vấn Cao Cấp','2023-03-01','ONLINE','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00'),(3,4,1,'EMP-TECH-001','Dịch Vụ & Bàn Giao Xe','Kỹ Thuật Viên Trưởng PDI','2023-05-10','ONLINE','ACTIVE','2026-10-09 00:18:00','2026-10-09 00:18:00');
/*!40000 ALTER TABLE `employees` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `failed_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `failed_jobs`
--

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `favorites`
--

DROP TABLE IF EXISTS `favorites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `favorites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `favorites_user_id_vehicle_id_unique` (`user_id`,`vehicle_id`),
  KEY `favorites_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `favorites_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `favorites_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `favorites`
--

LOCK TABLES `favorites` WRITE;
/*!40000 ALTER TABLE `favorites` DISABLE KEYS */;
/*!40000 ALTER TABLE `favorites` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `invoices`
--

DROP TABLE IF EXISTS `invoices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invoices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `invoice_number` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` bigint unsigned NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `subtotal` decimal(18,2) NOT NULL,
  `tax_rate` decimal(5,2) NOT NULL DEFAULT '10.00',
  `tax_amount` decimal(18,2) NOT NULL,
  `total_amount` decimal(18,2) NOT NULL,
  `issue_date` date NOT NULL,
  `due_date` date DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ISSUED',
  `pdf_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_number_unique` (`invoice_number`),
  KEY `invoices_order_id_foreign` (`order_id`),
  KEY `invoices_customer_id_foreign` (`customer_id`),
  KEY `invoices_invoice_number_index` (`invoice_number`),
  CONSTRAINT `invoices_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `invoices_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `invoices`
--

LOCK TABLES `invoices` WRITE;
/*!40000 ALTER TABLE `invoices` DISABLE KEYS */;
INSERT INTO `invoices` VALUES (1,'INV-2026-0001',1,1,10850000000.00,10.00,1085000000.00,10800000000.00,'2026-10-09','2026-10-24','ISSUED',NULL,'Hóa đơn giá trị gia tăng xe nguyên chiếc nhập khẩu chính hãng.','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `invoices` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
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
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_batches`
--

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint unsigned NOT NULL,
  `reserved_at` int unsigned DEFAULT NULL,
  `available_at` int unsigned NOT NULL,
  `created_at` int unsigned NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `lead_activities`
--

DROP TABLE IF EXISTS `lead_activities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `lead_activities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lead_id` bigint unsigned NOT NULL,
  `employee_id` bigint unsigned DEFAULT NULL,
  `activity_type` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `summary` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `details` text COLLATE utf8mb4_unicode_ci,
  `interaction_date` datetime NOT NULL,
  `next_follow_up` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `lead_activities_lead_id_foreign` (`lead_id`),
  KEY `lead_activities_employee_id_foreign` (`employee_id`),
  CONSTRAINT `lead_activities_employee_id_foreign` FOREIGN KEY (`employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `lead_activities_lead_id_foreign` FOREIGN KEY (`lead_id`) REFERENCES `leads` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `lead_activities`
--

LOCK TABLES `lead_activities` WRITE;
/*!40000 ALTER TABLE `lead_activities` DISABLE KEYS */;
INSERT INTO `lead_activities` VALUES (1,1,1,'CALL','Gọi điện tư vấn chi tiết dòng Porsche 911 Carrera GTS','Đã tư vấn bảng tính lăn bánh, thời gian giao xe dự kiến và các gói cá nhân hóa nội thất.','2026-10-07 07:18:01','2026-10-10 07:18:01','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `lead_activities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `leads`
--

DROP TABLE IF EXISTS `leads`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `leads` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `lead_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `source` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'WEBSITE',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'NEW',
  `priority` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'MEDIUM',
  `estimated_budget` decimal(18,2) DEFAULT NULL,
  `preferred_variant_id` bigint unsigned DEFAULT NULL,
  `showroom_id` bigint unsigned DEFAULT NULL,
  `assigned_employee_id` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `leads_lead_code_unique` (`lead_code`),
  KEY `leads_user_id_foreign` (`user_id`),
  KEY `leads_preferred_variant_id_foreign` (`preferred_variant_id`),
  KEY `leads_showroom_id_foreign` (`showroom_id`),
  KEY `leads_assigned_employee_id_foreign` (`assigned_employee_id`),
  KEY `leads_lead_code_index` (`lead_code`),
  KEY `leads_status_index` (`status`),
  KEY `leads_priority_index` (`priority`),
  KEY `leads_phone_index` (`phone`),
  CONSTRAINT `leads_assigned_employee_id_foreign` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leads_preferred_variant_id_foreign` FOREIGN KEY (`preferred_variant_id`) REFERENCES `car_variants` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leads_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `leads_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `leads`
--

LOCK TABLES `leads` WRITE;
/*!40000 ALTER TABLE `leads` DISABLE KEYS */;
INSERT INTO `leads` VALUES (1,'LEAD-2026-001',5,'Đỗ Gia Huy','0988776655','customer@autolux.vn','WEBSITE','QUALIFIED','HIGH',12000000000.00,1,1,1,'Khách hàng có nhu cầu nhận xe trước Tết, yêu cầu màu Carmine Red hoặc Night Black.','2026-10-09 00:18:01','2026-10-09 00:18:01',NULL);
/*!40000 ALTER TABLE `leads` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `migrations`
--

DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000001_create_foundation_tables',1),(2,'0001_01_01_000002_create_business_tables',1),(3,'0001_01_01_000003_create_transaction_and_engagement_tables',1),(4,'2026_10_09_000001_create_system_settings_table',1),(5,'2026_10_09_000002_add_google_identity_index_to_users_table',1),(6,'2026_10_09_000003_add_vip_membership_to_customers_table',1),(7,'2026_10_11_000004_add_media_fields_to_vehicle_images_table',2);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `showroom_id` bigint unsigned NOT NULL,
  `consultant_id` bigint unsigned DEFAULT NULL,
  `reservation_id` bigint unsigned DEFAULT NULL,
  `promotion_id` bigint unsigned DEFAULT NULL,
  `vehicle_price` decimal(18,2) NOT NULL,
  `discount_amount` decimal(18,2) NOT NULL DEFAULT '0.00',
  `registration_fee` decimal(18,2) NOT NULL DEFAULT '0.00',
  `insurance_fee` decimal(18,2) NOT NULL DEFAULT '0.00',
  `service_fee` decimal(18,2) NOT NULL DEFAULT '0.00',
  `vat_amount` decimal(18,2) NOT NULL DEFAULT '0.00',
  `total_amount` decimal(18,2) NOT NULL,
  `paid_amount` decimal(18,2) NOT NULL DEFAULT '0.00',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UNPAID',
  `delivery_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_code_unique` (`order_code`),
  KEY `orders_customer_id_foreign` (`customer_id`),
  KEY `orders_vehicle_id_foreign` (`vehicle_id`),
  KEY `orders_showroom_id_foreign` (`showroom_id`),
  KEY `orders_consultant_id_foreign` (`consultant_id`),
  KEY `orders_reservation_id_foreign` (`reservation_id`),
  KEY `orders_promotion_id_foreign` (`promotion_id`),
  KEY `orders_order_code_index` (`order_code`),
  KEY `orders_status_index` (`status`),
  KEY `orders_payment_status_index` (`payment_status`),
  CONSTRAINT `orders_consultant_id_foreign` FOREIGN KEY (`consultant_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_promotion_id_foreign` FOREIGN KEY (`promotion_id`) REFERENCES `promotions` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-2026-001',1,1,1,1,1,NULL,10850000000.00,150000000.00,1085000000.00,85000000.00,15000000.00,1085000000.00,10800000000.00,50000000.00,'CONFIRMED','PARTIAL','PENDING','Hợp đồng mua bán siêu xe Porsche 911 Carrera GTS. Bàn giao dự kiến ngày 20/10.','2026-10-09 00:18:01','2026-10-09 00:18:01',NULL);
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `password_reset_tokens`
--

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `payments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `payment_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `order_id` bigint unsigned DEFAULT NULL,
  `reservation_id` bigint unsigned DEFAULT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `amount` decimal(18,2) NOT NULL,
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'VNPAY',
  `transaction_reference` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `gateway_response` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
  `paid_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `payments_payment_code_unique` (`payment_code`),
  KEY `payments_order_id_foreign` (`order_id`),
  KEY `payments_reservation_id_foreign` (`reservation_id`),
  KEY `payments_customer_id_foreign` (`customer_id`),
  KEY `payments_payment_code_index` (`payment_code`),
  KEY `payments_status_index` (`status`),
  CONSTRAINT `payments_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `payments_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_reservation_id_foreign` FOREIGN KEY (`reservation_id`) REFERENCES `reservations` (`id`) ON DELETE SET NULL,
  CONSTRAINT `payments_chk_1` CHECK (json_valid(`gateway_response`))
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,'PAY-2026-001',1,1,1,50000000.00,'VNPAY','VNP_20261009123847','SUCCESS','Thanh toán tiền đặt cọc giữ xe qua cổng VNPAY.',NULL,'2026-10-08 07:18:01','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permission_role`
--

DROP TABLE IF EXISTS `permission_role`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permission_role` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `permission_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permission_role_permission_id_role_id_unique` (`permission_id`,`role_id`),
  KEY `permission_role_role_id_foreign` (`role_id`),
  CONSTRAINT `permission_role_permission_id_foreign` FOREIGN KEY (`permission_id`) REFERENCES `permissions` (`id`) ON DELETE CASCADE,
  CONSTRAINT `permission_role_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permission_role`
--

LOCK TABLES `permission_role` WRITE;
/*!40000 ALTER TABLE `permission_role` DISABLE KEYS */;
INSERT INTO `permission_role` VALUES (1,1,1,NULL,NULL),(2,2,1,NULL,NULL),(3,3,1,NULL,NULL),(4,4,1,NULL,NULL),(5,5,1,NULL,NULL),(6,6,1,NULL,NULL),(7,7,1,NULL,NULL),(8,8,1,NULL,NULL),(9,9,1,NULL,NULL),(10,10,1,NULL,NULL),(11,11,1,NULL,NULL),(12,12,1,NULL,NULL),(13,13,1,NULL,NULL),(14,14,1,NULL,NULL),(15,15,1,NULL,NULL),(16,16,1,NULL,NULL),(17,17,1,NULL,NULL),(18,18,1,NULL,NULL),(19,19,1,NULL,NULL),(20,20,1,NULL,NULL),(21,21,1,NULL,NULL),(22,22,1,NULL,NULL),(23,23,1,NULL,NULL),(24,1,2,NULL,NULL),(25,2,2,NULL,NULL),(26,3,2,NULL,NULL),(27,4,2,NULL,NULL),(28,5,2,NULL,NULL),(29,6,2,NULL,NULL),(30,7,2,NULL,NULL),(31,8,2,NULL,NULL),(32,9,2,NULL,NULL),(33,10,2,NULL,NULL),(34,11,2,NULL,NULL),(35,12,2,NULL,NULL),(36,13,2,NULL,NULL),(37,14,2,NULL,NULL),(38,15,2,NULL,NULL),(39,16,2,NULL,NULL),(40,17,2,NULL,NULL),(41,18,2,NULL,NULL),(42,19,2,NULL,NULL),(43,20,2,NULL,NULL),(44,21,2,NULL,NULL),(45,22,2,NULL,NULL),(46,23,2,NULL,NULL),(47,19,3,NULL,NULL),(48,16,3,NULL,NULL),(49,15,3,NULL,NULL),(50,12,3,NULL,NULL),(51,13,3,NULL,NULL),(52,11,3,NULL,NULL),(53,17,3,NULL,NULL),(54,7,3,NULL,NULL),(55,18,4,NULL,NULL),(56,11,4,NULL,NULL),(57,7,4,NULL,NULL);
/*!40000 ALTER TABLE `permission_role` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `permissions`
--

DROP TABLE IF EXISTS `permissions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `permissions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `permissions`
--

LOCK TABLES `permissions` WRITE;
/*!40000 ALTER TABLE `permissions` DISABLE KEYS */;
INSERT INTO `permissions` VALUES (1,'users.view','Xem danh sách người dùng','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(2,'users.create','Tạo người dùng mới','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(3,'users.edit','Chỉnh sửa người dùng','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(4,'users.delete','Xoá người dùng','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(5,'users.password','Đổi mật khẩu tài khoản nhân viên','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(6,'customers.vip','Cấp và thu hồi thành viên VIP','Người Dùng','2026-10-09 00:17:58','2026-10-09 00:17:58'),(7,'vehicles.view','Xem kho xe','Kho Xe','2026-10-09 00:17:58','2026-10-09 00:17:58'),(8,'vehicles.create','Nhập xe mới vào kho','Kho Xe','2026-10-09 00:17:58','2026-10-09 00:17:58'),(9,'vehicles.edit','Cập nhật thông tin xe','Kho Xe','2026-10-09 00:17:58','2026-10-09 00:17:58'),(10,'vehicles.delete','Xoá xe khỏi hệ thống','Kho Xe','2026-10-09 00:17:58','2026-10-09 00:17:58'),(11,'orders.view','Xem danh sách đơn hàng','Kinh Doanh','2026-10-09 00:17:58','2026-10-09 00:17:58'),(12,'orders.create','Tạo đơn hàng & đặt cọc','Kinh Doanh','2026-10-09 00:17:58','2026-10-09 00:17:58'),(13,'orders.edit','Chỉnh sửa đơn hàng','Kinh Doanh','2026-10-09 00:17:58','2026-10-09 00:17:58'),(14,'orders.approve','Phê duyệt hợp đồng mua xe','Kinh Doanh','2026-10-09 00:17:58','2026-10-09 00:17:58'),(15,'crm.view','Xem danh sách khách hàng tiềm năng','CRM','2026-10-09 00:17:58','2026-10-09 00:17:58'),(16,'crm.manage','Chăm sóc và phân bổ khách hàng','CRM','2026-10-09 00:17:58','2026-10-09 00:17:58'),(17,'test_drives.manage','Quản lý lịch lái thử','Lái Thử','2026-10-09 00:17:58','2026-10-09 00:17:58'),(18,'deliveries.manage','Quản lý PDI và bàn giao xe','Vận Hành','2026-10-09 00:17:58','2026-10-09 00:17:58'),(19,'chat.manage','Tư vấn khách hàng qua chat','CRM','2026-10-09 00:17:58','2026-10-09 00:17:58'),(20,'showrooms.manage','Quản lý hệ thống showroom','Vận Hành','2026-10-09 00:17:58','2026-10-09 00:17:58'),(21,'settings.manage','Cấu hình banner và hệ thống','Hệ Thống','2026-10-09 00:17:58','2026-10-09 00:17:58'),(22,'reports.view','Xem báo cáo doanh thu & phân tích','Báo Cáo','2026-10-09 00:17:58','2026-10-09 00:17:58'),(23,'audit_logs.view','Xem nhật ký kiểm toán hệ thống','Bảo Mật','2026-10-09 00:17:58','2026-10-09 00:17:58');
/*!40000 ALTER TABLE `permissions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `promotions`
--

DROP TABLE IF EXISTS `promotions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `promotions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(200) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(220) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `discount_type` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'FIXED',
  `discount_value` decimal(18,2) NOT NULL,
  `min_order_amount` decimal(18,2) NOT NULL DEFAULT '0.00',
  `max_discount_amount` decimal(18,2) DEFAULT NULL,
  `start_date` datetime NOT NULL,
  `end_date` datetime NOT NULL,
  `usage_limit` int NOT NULL DEFAULT '100',
  `usage_count` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `banner_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `promotions_code_unique` (`code`),
  UNIQUE KEY `promotions_slug_unique` (`slug`),
  KEY `promotions_code_index` (`code`),
  KEY `promotions_is_active_index` (`is_active`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `promotions`
--

LOCK TABLES `promotions` WRITE;
/*!40000 ALTER TABLE `promotions` DISABLE KEYS */;
INSERT INTO `promotions` VALUES (1,'Đặc Quyền Khai Xuân 2026 – Tặng Gói Bảo Hiểm Thân Vỏ 2 Năm','AUTOLUX2026','dac-quyen-khai-xuan-2026','Áp dụng cho mọi hợp đồng đặt cọc xe từ 5 tỷ đồng trong tháng khai trương.','FIXED',150000000.00,5000000000.00,150000000.00,'2026-09-29 07:18:01','2026-12-08 07:18:01',50,8,1,'uploads/vehicles/porsche-911-gts-2.jpg','2026-10-09 00:18:01','2026-11-27 08:12:39'),(2,'Ưu Đãi Độc Quyền VIP Member – Giảm 2% Giá Trị Hợp Đồng','VIPLUXURY','uu-dai-doc-quyen-vip-member','Dành riêng cho khách hàng VIP Diamond sở hữu xe sang thứ hai tại AutoLux.','PERCENTAGE',2.00,8000000000.00,300000000.00,'2026-10-04 07:18:01','2027-01-07 07:18:01',20,3,1,'uploads/vehicles/maybach-s680-1.jpg','2026-10-09 00:18:01','2026-11-27 08:12:39');
/*!40000 ALTER TABLE `promotions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reservations`
--

DROP TABLE IF EXISTS `reservations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reservations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `reservation_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint unsigned NOT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `showroom_id` bigint unsigned NOT NULL,
  `deposit_amount` decimal(18,2) NOT NULL DEFAULT '20000000.00',
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING_PAYMENT',
  `payment_method` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'BANK_TRANSFER',
  `payment_status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'UNPAID',
  `expires_at` datetime NOT NULL,
  `consultant_id` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `reservations_reservation_code_unique` (`reservation_code`),
  KEY `reservations_customer_id_foreign` (`customer_id`),
  KEY `reservations_vehicle_id_foreign` (`vehicle_id`),
  KEY `reservations_showroom_id_foreign` (`showroom_id`),
  KEY `reservations_consultant_id_foreign` (`consultant_id`),
  KEY `reservations_reservation_code_index` (`reservation_code`),
  KEY `reservations_status_index` (`status`),
  CONSTRAINT `reservations_consultant_id_foreign` FOREIGN KEY (`consultant_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `reservations_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `reservations_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reservations`
--

LOCK TABLES `reservations` WRITE;
/*!40000 ALTER TABLE `reservations` DISABLE KEYS */;
INSERT INTO `reservations` VALUES (1,'RES-2026-001',1,1,1,50000000.00,'PAID','VNPAY','PAID','2026-10-16 07:18:01',1,'Đã đặt cọc giữ xe trong 7 ngày để hoàn thiện thủ tục ngân hàng.','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `reservations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `role_user`
--

DROP TABLE IF EXISTS `role_user`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `role_user` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `role_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `role_user_user_id_role_id_unique` (`user_id`,`role_id`),
  KEY `role_user_role_id_foreign` (`role_id`),
  CONSTRAINT `role_user_role_id_foreign` FOREIGN KEY (`role_id`) REFERENCES `roles` (`id`) ON DELETE CASCADE,
  CONSTRAINT `role_user_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `role_user`
--

LOCK TABLES `role_user` WRITE;
/*!40000 ALTER TABLE `role_user` DISABLE KEYS */;
INSERT INTO `role_user` VALUES (1,1,1,NULL,NULL),(2,2,2,NULL,NULL),(3,3,3,NULL,NULL),(4,4,4,NULL,NULL),(5,5,5,NULL,NULL);
/*!40000 ALTER TABLE `role_user` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `roles`
--

DROP TABLE IF EXISTS `roles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `roles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `display_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `roles`
--

LOCK TABLES `roles` WRITE;
/*!40000 ALTER TABLE `roles` DISABLE KEYS */;
INSERT INTO `roles` VALUES (1,'SUPER_ADMIN','Tổng Quản Trị Hệ Thống (Super Admin)','Toàn quyền cấu hình, quản trị người dùng, hệ thống và bảo mật','2026-10-09 00:17:58','2026-10-09 00:17:58'),(2,'SHOWROOM_MANAGER','Giám Đốc Chi Nhánh / Showroom','Quản lý xe, kho bãi, nhân viên, doanh số và phê duyệt đơn hàng tại showroom','2026-10-09 00:17:58','2026-10-09 00:17:58'),(3,'SALES_CONSULTANT','Chuyên Viên Tư Vấn & Kinh Doanh','Chăm sóc khách hàng, tư vấn xe, đăng ký lái thử, tạo báo giá và đơn đặt cọc','2026-10-09 00:17:58','2026-10-09 00:17:58'),(4,'SERVICE_STAFF','Nhân Viên Hỗ Trợ Kỹ Thuật & Bàn Giao','Kiểm tra kỹ thuật xe, xử lý quy trình bàn giao xe (PDI & Delivery)','2026-10-09 00:17:58','2026-10-09 00:17:58'),(5,'CUSTOMER','Khách Hàng','Người dùng tìm kiếm, so sánh xe, đặt lịch lái thử, đặt cọc và theo dõi đơn hàng','2026-10-09 00:17:58','2026-10-09 00:17:58');
/*!40000 ALTER TABLE `roles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `sessions`
--

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `showrooms`
--

DROP TABLE IF EXISTS `showrooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `showrooms` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `code` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `opening_time` time NOT NULL DEFAULT '08:00:00',
  `closing_time` time NOT NULL DEFAULT '18:00:00',
  `latitude` decimal(10,7) DEFAULT NULL,
  `longitude` decimal(10,7) DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'ACTIVE',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `showrooms_code_unique` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `showrooms`
--

LOCK TABLES `showrooms` WRITE;
/*!40000 ALTER TABLE `showrooms` DISABLE KEYS */;
INSERT INTO `showrooms` VALUES (1,'AutoLux Central Landmark Flagship','SR-HCM-01','Tầng trệt & 1, Vincom Center Landmark 81, 720A Điện Biên Phủ, Phường 22, Bình Thạnh','TP. Hồ Chí Minh','028 3822 8899','hcm.flagship@autolux.vn','08:00:00','20:00:00',10.7951230,106.7218900,'ACTIVE','2026-10-09 00:17:58','2026-10-09 00:17:58'),(2,'AutoLux West Lake Prestige','SR-HN-01','Số 128 Đường Lạc Long Quân, Phường Bưởi, Quận Tây Hồ','Hà Nội','024 3755 6677','hn.westlake@autolux.vn','08:00:00','19:30:00',21.0534210,105.8123450,'ACTIVE','2026-10-09 00:17:58','2026-10-09 00:17:58'),(3,'AutoLux Han River Riverside','SR-DN-01','Số 88 Đường Bạch Đằng, Phường Hải Châu 1, Quận Hải Châu','Đà Nẵng','0236 388 9900','dn.riverside@autolux.vn','08:00:00','19:00:00',16.0682340,108.2234560,'ACTIVE','2026-10-09 00:17:58','2026-10-09 00:17:58');
/*!40000 ALTER TABLE `showrooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `system_settings`
--

DROP TABLE IF EXISTS `system_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `system_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `key` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` longtext COLLATE utf8mb4_unicode_ci,
  `group` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'general',
  `description` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `system_settings_key_unique` (`key`)
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `system_settings`
--

LOCK TABLES `system_settings` WRITE;
/*!40000 ALTER TABLE `system_settings` DISABLE KEYS */;
INSERT INTO `system_settings` VALUES (1,'hero_image','uploads/banners/hero-autolux.jpg','homepage','Ảnh nền banner chính trên trang chủ','2026-10-09 00:18:01','2026-11-27 08:12:39'),(2,'hero_badge','AUTOLUX PRESTIGE MOTORS 2026','homepage','Nhãn nhỏ phía trên tiêu đề banner','2026-10-09 00:18:01','2026-10-09 00:18:01'),(3,'hero_title_line_1','KHOẢNH KHẮC','homepage','Dòng đầu tiêu đề banner','2026-10-09 00:18:01','2026-10-09 00:18:01'),(4,'hero_title_line_2','ĐỈNH CAO DANH VỌNG','homepage','Dòng nhấn màu vàng của tiêu đề banner','2026-10-09 00:18:01','2026-10-09 00:18:01'),(5,'hero_description','Khám phá bộ sưu tập siêu xe và xe sang độc bản chuẩn bị sẵn sàng giao ngay. Trải nghiệm dịch vụ lái thử riêng tư tại nhà, bảo hành chính hãng toàn cầu cùng chính sách ưu đãi tài chính hàng đầu.','homepage','Nội dung mô tả bên dưới tiêu đề banner','2026-10-09 00:18:01','2026-10-09 00:18:01'),(6,'top_notice_enabled','1','homepage','Bật hoặc tắt thanh thông báo phía trên cùng','2026-10-09 00:18:01','2026-10-09 00:18:01'),(7,'top_notice_badge','HOT EVENT','homepage','Nhãn nổi bật trên thanh thông báo','2026-10-09 00:18:01','2026-10-09 00:18:01'),(8,'top_notice_text','Khai xuân 2026: Ưu đãi độc quyền tặng 100% lệ phí trước bạ hoặc gói bảo hiểm thân vỏ 2 năm cho đơn hàng đặt cọc online.','homepage','Nội dung thanh thông báo','2026-10-09 00:18:01','2026-10-09 00:18:01'),(9,'top_notice_link_text','Khám Phá Ngay →','homepage','Tên liên kết trên thanh thông báo','2026-10-09 00:18:01','2026-10-09 00:18:01'),(10,'top_notice_link_url','/vehicles','homepage','Đường dẫn trên thanh thông báo','2026-10-09 00:18:01','2026-10-09 00:18:01'),(11,'brand_name','AUTOLUX','footer','Tên thương hiệu hiển thị trên Footer & Header','2026-10-09 00:18:01','2026-10-09 00:18:01'),(12,'brand_slogan','Prestige Motors','footer','Khẩu hiệu thương hiệu','2026-10-09 00:18:01','2026-10-09 00:18:01'),(13,'company_description','AutoLux là hệ thống phân phối siêu xe, xe thể thao và xe sang cao cấp hàng đầu Việt Nam. Cam kết 100% xe nhập khẩu chính hãng, bảo hành toàn cầu và dịch vụ đẳng cấp hoàng gia.','footer','Đoạn giới thiệu doanh nghiệp hiển thị tại chân trang','2026-10-09 00:18:01','2026-10-09 00:18:01'),(14,'social_facebook','https://facebook.com/autolux.motors.vn','footer','Đường dẫn Facebook AutoLux','2026-10-09 00:18:01','2026-10-09 00:18:01'),(15,'social_youtube','https://youtube.com/@autoluxmotors','footer','Đường dẫn YouTube AutoLux','2026-10-09 00:18:01','2026-10-09 00:18:01'),(16,'social_instagram','https://instagram.com/autolux.official','footer','Đường dẫn Instagram AutoLux','2026-10-09 00:18:01','2026-10-09 00:18:01'),(17,'social_tiktok','https://tiktok.com/@autolux.vn','footer','Đường dẫn TikTok AutoLux','2026-10-09 00:18:01','2026-10-09 00:18:01'),(18,'vip_newsletter_title','Đặc Quyền Hội Viên VIP','footer','Tiêu đề khối đăng ký bản tin VIP','2026-10-09 00:18:01','2026-10-09 00:18:01'),(19,'vip_newsletter_desc','Đăng ký email để nhận thư mời các sự kiện ra mắt siêu xe độc quyền và ưu đãi sớm nhất.','footer','Mô tả khối đăng ký bản tin VIP','2026-10-09 00:18:01','2026-10-09 00:18:01'),(20,'vip_security_badge','Bảo mật thông tin chuẩn ISO/IEC 27001','footer','Dòng cam kết bảo mật thông tin khách hàng','2026-10-09 00:18:01','2026-10-09 00:18:01'),(21,'footer_copyright','© 2026 AutoLux Motors Corporation. All Rights Reserved. Đồ án Cơ sở 2.','footer','Dòng thông báo bản quyền chân trang','2026-10-09 00:18:01','2026-10-09 00:18:01'),(22,'terms_of_service_text','Điều Khoản Dịch Vụ','footer','Tiêu đề liên kết Điều Khoản Dịch Vụ','2026-10-09 00:18:01','2026-10-09 00:18:01'),(23,'privacy_policy_text','Chính Sách Bảo Mật','footer','Tiêu đề liên kết Chính Sách Bảo Mật','2026-10-09 00:18:01','2026-10-09 00:18:01'),(24,'delivery_process_text','Quy Trình Giao Xe','footer','Tiêu đề liên kết Quy Trình Giao Xe','2026-10-09 00:18:01','2026-10-09 00:18:01'),(25,'deposit_amount','50000000','payment','Số tiền cọc giữ xe mặc định','2026-10-09 00:18:01','2026-10-09 00:18:01'),(26,'reservation_hold_days','3','payment','Số ngày giữ xe sau khi đặt cọc','2026-10-09 00:18:01','2026-10-09 00:18:01'),(27,'payment_notice','Khoản tiền đặt cọc sẽ được khấu trừ 100% vào tổng giá trị hợp đồng khi ký kết mua xe.','payment','Thông báo chính sách đặt cọc','2026-10-09 00:18:01','2026-10-09 00:18:01'),(28,'payment_methods','[{\"code\":\"VNPAY\",\"name\":\"VNPAY QR\",\"description\":\"Thẻ ATM và quét QR\",\"type\":\"gateway\",\"enabled\":true,\"bank_name\":\"\",\"account_number\":\"\",\"account_holder\":\"\",\"qr_path\":\"\"},{\"code\":\"MOMO\",\"name\":\"Ví MoMo\",\"description\":\"Ví điện tử MoMo\",\"type\":\"wallet\",\"enabled\":true,\"bank_name\":\"MoMo\",\"account_number\":\"\",\"account_holder\":\"AUTOLUX MOTORS\",\"qr_path\":\"\"},{\"code\":\"BANK_TRANSFER\",\"name\":\"Chuyển khoản\",\"description\":\"Tài khoản công ty\",\"type\":\"bank_transfer\",\"enabled\":true,\"bank_name\":\"Techcombank\",\"account_number\":\"190388998899\",\"account_holder\":\"CONG TY CP TAP DOAN AUTOLUX\",\"qr_path\":\"\"},{\"code\":\"CASH\",\"name\":\"Tiền mặt tại văn phòng\",\"description\":\"Đến văn phòng AutoLux để thanh toán cọc\",\"type\":\"cash\",\"enabled\":true,\"bank_name\":\"\",\"account_number\":\"\",\"account_holder\":\"\",\"qr_path\":\"\",\"office_name\":\"Văn phòng AutoLux Central\",\"office_address\":\"Tầng trệt Landmark 81, 720A Điện Biên Phủ, Bình Thạnh, TP. Hồ Chí Minh\",\"office_phone\":\"028 3822 8899\",\"office_hours\":\"08:00 - 20:00, Thứ Hai - Chủ Nhật\",\"cash_instructions\":\"Vui lòng mang theo CCCD và mã đặt cọc khi đến văn phòng.\"}]','payment','Danh sách phương thức thanh toán','2026-10-09 00:18:01','2026-10-09 00:18:01'),(29,'payment_methods_version','2','payment','Phiên bản cấu hình phương thức thanh toán (tự nâng cấp hai khu vực khi mở trang quản trị)','2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `system_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `test_drive_bookings`
--

DROP TABLE IF EXISTS `test_drive_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `test_drive_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `showroom_id` bigint unsigned NOT NULL,
  `customer_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driver_license_number` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `preferred_date` date NOT NULL,
  `time_slot` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `status` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'PENDING',
  `assigned_employee_id` bigint unsigned DEFAULT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `feedback` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `test_drive_bookings_booking_code_unique` (`booking_code`),
  KEY `test_drive_bookings_user_id_foreign` (`user_id`),
  KEY `test_drive_bookings_vehicle_id_foreign` (`vehicle_id`),
  KEY `test_drive_bookings_showroom_id_foreign` (`showroom_id`),
  KEY `test_drive_bookings_assigned_employee_id_foreign` (`assigned_employee_id`),
  KEY `test_drive_bookings_booking_code_index` (`booking_code`),
  KEY `test_drive_bookings_preferred_date_index` (`preferred_date`),
  KEY `test_drive_bookings_status_index` (`status`),
  CONSTRAINT `test_drive_bookings_assigned_employee_id_foreign` FOREIGN KEY (`assigned_employee_id`) REFERENCES `employees` (`id`) ON DELETE SET NULL,
  CONSTRAINT `test_drive_bookings_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE CASCADE,
  CONSTRAINT `test_drive_bookings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `test_drive_bookings_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `test_drive_bookings`
--

LOCK TABLES `test_drive_bookings` WRITE;
/*!40000 ALTER TABLE `test_drive_bookings` DISABLE KEYS */;
INSERT INTO `test_drive_bookings` VALUES (1,'TDR-2026-001',5,1,1,'Đỗ Gia Huy','0988776655','customer@autolux.vn','B2-7901829102','2026-10-11','09:30 - 11:00','CONFIRMED',1,'Yêu cầu chạy thử tuyến đường đại lộ Mai Chí Thọ và cầu Ba Son.',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `test_drive_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `full_name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `username` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avatar` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `provider` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'LOCAL',
  `provider_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_username_unique` (`username`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `users_provider_identity_unique` (`provider`,`provider_id`),
  KEY `users_email_index` (`email`),
  KEY `users_username_index` (`username`),
  KEY `users_phone_index` (`phone`),
  KEY `users_provider_index` (`provider`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Nguyễn Minh Quân (Super Admin)','admin','admin@autolux.vn','0909000001','$2y$12$Jhd/QS/FNskgsErDmEFYMeq7VINwfwqoqHK62ZnEml3L0N.9BLbRO','https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=300&q=80','LOCAL',NULL,NULL,'TP. Hồ Chí Minh',1,NULL,NULL,NULL,'2026-10-09 00:17:59','2026-12-18 07:36:01'),(2,'Trần Hoàng Bảo (Showroom Director)','giamdocvip','manager@autolux.vn','0909000002','$2y$12$oiFgIwdLdu2ekj7TgI/3ROD16n83dJLZ8Gi.GGlyCDIxOlUTZTqUi','https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=300&q=80','LOCAL',NULL,NULL,'TP. Hồ Chí Minh',1,NULL,NULL,NULL,'2026-10-09 00:17:59','2026-10-09 00:17:59'),(3,'Lê Thanh Thảo (Senior Sales Consultant)','nhanvien01','sales@autolux.vn','0909000003','$2y$12$u9zCn7.ahqcVKUkdcvNm0OGNZdghALSXC2DR/3dEsXeMrDMsexata','https://images.unsplash.com/photo-1573496359142-b8d87734a5a2?auto=format&fit=crop&w=300&q=80','LOCAL',NULL,NULL,'TP. Hồ Chí Minh',1,NULL,NULL,NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(4,'Phạm Tuấn Kiệt (PDI & Delivery Lead)','service','service@autolux.vn','0909000004','$2y$12$.plyx4GsEEatOewG6kvBLOiiFdohyCByMUsWZd2wBgdRAFvDYOTIW','https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=300&q=80','LOCAL',NULL,NULL,'TP. Hồ Chí Minh',1,NULL,NULL,NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(5,'Đỗ Gia Huy (VIP Diamond)','customer','customer@autolux.vn','0988776655','$2y$12$scByy3pHuvbfhmMY/y02n.DyYg6PNqfKakbbLmOjCAjCg9myNDliW','https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=300&q=80','LOCAL',NULL,'Khu biệt thự Chateau, Phú Mỹ Hưng, Quận 7','TP. Hồ Chí Minh',1,NULL,NULL,NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicle_images`
--

DROP TABLE IF EXISTS `vehicle_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_images` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint unsigned NOT NULL,
  `image_path` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `thumbnail_path` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `media_type` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'image',
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `original_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `file_size` bigint unsigned DEFAULT NULL,
  `is_primary` tinyint(1) NOT NULL DEFAULT '0',
  `display_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_images_vehicle_id_foreign` (`vehicle_id`),
  KEY `vehicle_images_vehicle_id_media_type_index` (`vehicle_id`,`media_type`),
  CONSTRAINT `vehicle_images_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle_images`
--

LOCK TABLES `vehicle_images` WRITE;
/*!40000 ALTER TABLE `vehicle_images` DISABLE KEYS */;
INSERT INTO `vehicle_images` VALUES (16,1,'uploads/vehicles/porsche-911-gts-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(17,1,'uploads/vehicles/porsche-911-gts-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(18,1,'uploads/vehicles/porsche-911-gts-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(19,2,'uploads/vehicles/porsche-panamera-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(20,2,'uploads/vehicles/porsche-panamera-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(21,2,'uploads/vehicles/porsche-panamera-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(22,3,'uploads/vehicles/maybach-s680-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(23,3,'uploads/vehicles/maybach-s680-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(24,3,'uploads/vehicles/maybach-s680-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(25,4,'uploads/vehicles/amg-g63-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(26,4,'uploads/vehicles/amg-g63-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(27,4,'uploads/vehicles/amg-g63-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(28,5,'uploads/vehicles/bmw-7series-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(29,5,'uploads/vehicles/bmw-7series-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(30,5,'uploads/vehicles/bmw-7series-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(31,6,'uploads/vehicles/lexus-lx600-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(32,6,'uploads/vehicles/lexus-lx600-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(33,6,'uploads/vehicles/lexus-lx600-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(34,7,'uploads/vehicles/range-rover-sv-1.jpg',NULL,'image','image/jpeg',NULL,NULL,1,0,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(35,7,'uploads/vehicles/range-rover-sv-2.jpg',NULL,'image','image/jpeg',NULL,NULL,0,1,'2026-11-27 08:12:39','2026-11-27 08:12:39'),(36,7,'uploads/vehicles/range-rover-sv-3.jpg',NULL,'image','image/jpeg',NULL,NULL,0,2,'2026-11-27 08:12:39','2026-11-27 08:12:39');
/*!40000 ALTER TABLE `vehicle_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `car_variant_id` bigint unsigned NOT NULL,
  `showroom_id` bigint unsigned DEFAULT NULL,
  `vin` varchar(17) COLLATE utf8mb4_unicode_ci NOT NULL,
  `stock_code` varchar(30) COLLATE utf8mb4_unicode_ci NOT NULL,
  `exterior_color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `interior_color` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `manufacturing_year` int DEFAULT NULL,
  `import_date` date DEFAULT NULL,
  `mileage` int NOT NULL DEFAULT '0',
  `cost_price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `selling_price` decimal(18,2) NOT NULL DEFAULT '0.00',
  `location` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(20) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'AVAILABLE',
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicles_vin_unique` (`vin`),
  UNIQUE KEY `vehicles_stock_code_unique` (`stock_code`),
  KEY `vehicles_car_variant_id_foreign` (`car_variant_id`),
  KEY `vehicles_showroom_id_foreign` (`showroom_id`),
  KEY `vehicles_vin_index` (`vin`),
  KEY `vehicles_stock_code_index` (`stock_code`),
  KEY `vehicles_status_index` (`status`),
  KEY `vehicles_selling_price_index` (`selling_price`),
  CONSTRAINT `vehicles_car_variant_id_foreign` FOREIGN KEY (`car_variant_id`) REFERENCES `car_variants` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vehicles_showroom_id_foreign` FOREIGN KEY (`showroom_id`) REFERENCES `showrooms` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,1,1,'WP0AB2A97TS189201','POR-911-GTS-01','Carmine Red','Black Leather with Crayon Stitching',2026,NULL,45,9500000000.00,10850000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(2,2,2,'WP0AA2A94TS204812','POR-PAN-4EH-01','Gentian Blue Metallic','Saddle Brown / Luxor Beige',2026,NULL,120,5800000000.00,6650000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(3,3,1,'W1K680MAYBACH9901','MB-MAY-S680-01','Two-Tone Onyx Black / High-Tech Silver','Exclusive Nappa Crystal White',2026,NULL,15,14200000000.00,16390000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(4,4,2,'W463G63AMG2026002','MB-G63-AMG-01','G Manufaktur Night Black Magno','Bengal Red / Black Quilted Leather',2026,NULL,88,10500000000.00,12190000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:00','2026-10-09 00:18:00'),(5,5,3,'WBA735IMSPORT2601','BMW-735-MSP-01','Oxide Grey Metallic','BMW Individual Merino Amarone',2026,NULL,210,4600000000.00,5350000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(6,6,1,'JTJHY01W0P4019283','LEX-LX600-VIP-01','Sonic Titanium','Sunflare Ochre Semi-Aniline Leather',2026,NULL,1500,8400000000.00,9590000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01'),(7,7,2,'SALWS2V88PA901823','RR-SV-LWB-01','Sunrise Copper Gloss','Caraway / Perlino Semi-Aniline Leather',2026,NULL,60,21000000000.00,24200000000.00,NULL,'AVAILABLE',NULL,'2026-10-09 00:18:01','2026-10-09 00:18:01');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'autolux'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-19  0:09:01
