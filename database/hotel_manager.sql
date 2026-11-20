-- MariaDB dump 10.19  Distrib 10.4.32-MariaDB, for Win64 (AMD64)
--
-- Host: localhost    Database: hotel_manager
-- ------------------------------------------------------
-- Server version	10.4.32-MariaDB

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

--
-- Current Database: `hotel_manager`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `hotel_manager` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci */;

USE `hotel_manager`;

--
-- Table structure for table `amenities`
--

DROP TABLE IF EXISTS `amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `amenities` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  `code` varchar(50) NOT NULL,
  `category` varchar(50) DEFAULT 'General',
  PRIMARY KEY (`id`),
  UNIQUE KEY `code` (`code`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `amenities`
--

LOCK TABLES `amenities` WRITE;
/*!40000 ALTER TABLE `amenities` DISABLE KEYS */;
INSERT INTO `amenities` VALUES (1,'Hồ bơi vô cực riêng tư','private_pool','Relax'),(2,'Quản gia riêng 24/7 (Butler)','private_butler','Service'),(3,'Đưa đón sân bay xe hạng sang','airport_limousine','Transport'),(4,'Bữa sáng buffet thượng hạng','buffet_breakfast','Dining'),(5,'Wifi tốc độ cao 500Mbps','high_speed_wifi','Connectivity'),(6,'Bồn tắm ngâm thảo dược hướng biển','luxury_bathtub','Bathroom'),(7,'Minibar cao cấp & Máy pha cafe Nespresso','premium_minibar','Dining'),(8,'Dịch vụ Spa & Trị liệu hàng ngày','daily_spa','Relax');
/*!40000 ALTER TABLE `amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `booking_details`
--

DROP TABLE IF EXISTS `booking_details`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `booking_details` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `room_type_id` int(11) NOT NULL,
  `room_id` int(11) DEFAULT NULL,
  `check_in` date NOT NULL,
  `check_out` date NOT NULL,
  `price_per_night` decimal(12,2) NOT NULL,
  `nights` int(11) NOT NULL DEFAULT 1,
  `booking_type` enum('hourly','overnight','daily') NOT NULL DEFAULT 'daily',
  `rental_hours` int(11) DEFAULT NULL,
  `subtotal` decimal(12,2) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_bd_booking` (`booking_id`),
  KEY `fk_bd_room_type` (`room_type_id`),
  KEY `fk_bd_room` (`room_id`),
  CONSTRAINT `fk_bd_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_bd_room` FOREIGN KEY (`room_id`) REFERENCES `rooms` (`id`) ON DELETE SET NULL,
  CONSTRAINT `fk_bd_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `booking_details`
--

LOCK TABLES `booking_details` WRITE;
/*!40000 ALTER TABLE `booking_details` DISABLE KEYS */;
INSERT INTO `booking_details` VALUES (1,1,1,31,'2026-11-18','2026-11-22',9650000.00,4,'daily',NULL,38600000.00),(2,2,2,32,'2026-10-17','2026-10-20',8150000.00,3,'daily',NULL,24450000.00),(3,3,2,NULL,'2026-11-13','2026-11-15',3250000.00,2,'daily',NULL,6500000.00),(4,4,1,45,'2026-11-13','2026-11-11',2150000.00,1,'daily',NULL,2150000.00),(5,5,1,46,'2026-11-21','2026-11-22',3300000.00,1,'daily',NULL,3300000.00);
/*!40000 ALTER TABLE `booking_details` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `bookings`
--

DROP TABLE IF EXISTS `bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `bookings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_code` varchar(30) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `customer_name` varchar(100) NOT NULL,
  `customer_email` varchar(150) NOT NULL,
  `customer_phone` varchar(20) NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `payment_status` enum('unpaid','paid','refunded') NOT NULL DEFAULT 'unpaid',
  `booking_status` enum('pending','confirmed','checked_in','checked_out','cancelled') NOT NULL DEFAULT 'pending',
  `special_requests` text DEFAULT NULL,
  `payment_method` enum('vnpay','cash') DEFAULT 'vnpay',
  `booking_type` enum('hourly','overnight','daily') NOT NULL DEFAULT 'daily',
  `rental_hours` int(11) DEFAULT NULL,
  `check_in_time` varchar(10) DEFAULT NULL,
  `check_out_time` varchar(10) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `booking_code` (`booking_code`),
  KEY `fk_bookings_user` (`user_id`),
  CONSTRAINT `fk_bookings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `bookings`
--

LOCK TABLES `bookings` WRITE;
/*!40000 ALTER TABLE `bookings` DISABLE KEYS */;
INSERT INTO `bookings` VALUES (1,'AURA-89231',3,'Nguyễn Hoàng Nam','khachhang@gmail.com','0912345678',38600000.00,'paid','checked_in','Yêu cầu chuẩn bị xe đón lúc 14:00 tại sân bay Đà Nẵng, phòng không hút thuốc.','vnpay','daily',NULL,NULL,NULL,'2026-11-11 23:56:48','2026-11-20 19:13:08'),(2,'AURA-77120',3,'Nguyễn Hoàng Nam','khachhang@gmail.com','0912345678',24450000.00,'paid','checked_out','Yêu cầu phòng tầng cao ngắm hoàng hôn.','vnpay','daily',NULL,NULL,NULL,'2026-10-17 23:56:48','2026-11-11 23:56:48'),(3,'AURA-55429',NULL,'Phạm Minh Tuấn','tuan.pham@outlook.com','0988776655',6500000.00,'unpaid','cancelled','Khách vãng lai thanh toán tiền mặt khi nhận phòng.','cash','daily',NULL,NULL,NULL,'2026-11-11 23:56:48','2026-11-20 16:52:11'),(4,'AURA-8CC27',4,'Nguyễn Quốc Hảo','haokun1123@gmail.com','0367810953',2150000.00,'unpaid','confirmed','','vnpay','daily',NULL,NULL,NULL,'2026-11-12 00:06:22','2026-11-20 19:13:10'),(5,'AURA-EC745',1,'Hệ thống Quản trị Viên','admin@aurastay.com','0901234567',3300000.00,'unpaid','confirmed','','vnpay','daily',NULL,NULL,NULL,'2026-11-20 16:39:55','2026-11-20 19:13:10');
/*!40000 ALTER TABLE `bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `hotels`
--

DROP TABLE IF EXISTS `hotels`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `hotels` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` varchar(150) NOT NULL,
  `address` varchar(255) NOT NULL,
  `city` varchar(100) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `email` varchar(150) DEFAULT NULL,
  `description` text DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `star_rating` tinyint(4) DEFAULT 5,
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `hotels`
--

LOCK TABLES `hotels` WRITE;
/*!40000 ALTER TABLE `hotels` DISABLE KEYS */;
INSERT INTO `hotels` VALUES (1,'Hotel Manager','Võ Nguyên Giáp, Phường Khuê Mỹ, Quận Ngũ Hành Sơn','Đà Nẵng','1800 8899','concierge@hotelmanager.com','Khách sạn nghỉ dưỡng 5 sao quốc tế Hotel Manager tọa lạc bên bờ biển Mỹ Khê - Non Nước, cung cấp dịch vụ buồng phòng cao cấp VIP và Standard.','https://images.unsplash.com/photo-1566073771259-6a8506099945?w=1600&auto=format&fit=crop&q=80',5,'active','2026-11-11 23:56:48');
/*!40000 ALTER TABLE `hotels` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `payments`
--

DROP TABLE IF EXISTS `payments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `payments` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `payment_method` enum('vnpay','cash') NOT NULL DEFAULT 'vnpay',
  `transaction_id` varchar(100) DEFAULT NULL,
  `vnp_response_code` varchar(10) DEFAULT NULL,
  `vnp_bank_code` varchar(20) DEFAULT NULL,
  `amount` decimal(12,2) NOT NULL,
  `status` enum('success','failed','pending') NOT NULL DEFAULT 'pending',
  `raw_response` text DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_payments_booking` (`booking_id`),
  CONSTRAINT `fk_payments_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `payments`
--

LOCK TABLES `payments` WRITE;
/*!40000 ALTER TABLE `payments` DISABLE KEYS */;
INSERT INTO `payments` VALUES (1,1,'vnpay','VNP14892019','00','NCB',38600000.00,'success',NULL,'2026-11-11 23:56:48'),(2,2,'vnpay','VNP14285714','00','NCB',24450000.00,'success',NULL,'2026-10-17 23:56:48');
/*!40000 ALTER TABLE `payments` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reviews`
--

DROP TABLE IF EXISTS `reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `reviews` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `booking_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `room_type_id` int(11) NOT NULL,
  `rating` tinyint(4) NOT NULL CHECK (`rating` >= 1 and `rating` <= 5),
  `title` varchar(200) DEFAULT NULL,
  `comment` text NOT NULL,
  `status` enum('approved','hidden') NOT NULL DEFAULT 'approved',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_reviews_booking` (`booking_id`),
  KEY `fk_reviews_user` (`user_id`),
  KEY `fk_reviews_room_type` (`room_type_id`),
  CONSTRAINT `fk_reviews_booking` FOREIGN KEY (`booking_id`) REFERENCES `bookings` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_reviews_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reviews`
--

LOCK TABLES `reviews` WRITE;
/*!40000 ALTER TABLE `reviews` DISABLE KEYS */;
INSERT INTO `reviews` VALUES (1,2,3,1,5,'Kỳ nghỉ 5 sao hoàn hảo tại Hotel Manager','Dịch vụ quản gia riêng tuyệt vời, bãi biển cát trắng mịn và hải sản cực kỳ tươi ngon. Phòng nghỉ view biển tuyệt đẹp.','approved','2026-10-22 23:56:48'),(2,1,3,2,5,'Phòng Standard rất tiện nghi và thoáng mát','Không gian nghỉ dưỡng yên tĩnh, hồ bơi vô cực rộng rãi và nhân viên phục vụ tận tình chu đáo.','approved','2026-11-11 23:56:48');
/*!40000 ALTER TABLE `reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_images`
--

DROP TABLE IF EXISTS `room_images`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_images` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_type_id` int(11) NOT NULL,
  `image_url` varchar(255) NOT NULL,
  `is_primary` tinyint(1) DEFAULT 0,
  `caption` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_room_images_type` (`room_type_id`),
  CONSTRAINT `fk_room_images_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=37 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_images`
--

LOCK TABLES `room_images` WRITE;
/*!40000 ALTER TABLE `room_images` DISABLE KEYS */;
INSERT INTO `room_images` VALUES (29,1,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80',1,'Không gian phòng VIP sang trọng view biển'),(30,1,'https://images.unsplash.com/photo-1578683010236-d716f9a3f461?w=1000&auto=format&fit=crop&q=80',0,'Phòng tắm cẩm thạch bồn sục jacuzzi VIP'),(31,1,'https://images.unsplash.com/photo-1590490360182-c33d57733427?w=1000&auto=format&fit=crop&q=80',0,'Ban công ngắm bình minh biển phòng VIP'),(32,1,'https://images.unsplash.com/photo-1618773928121-c32242e63f39?w=1000&auto=format&fit=crop&q=80',0,'Khu vực tiếp khách phòng ngủ VIP'),(33,2,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80',1,'Phòng Standard tiện nghi ấm cúng Hotel Manager'),(34,2,'https://images.unsplash.com/photo-1591088398332-8a7791972843?w=1000&auto=format&fit=crop&q=80',0,'Giường ngủ êm ái và ánh sáng tự nhiên'),(35,2,'https://images.unsplash.com/photo-1631049307264-da0ec9d70304?w=1000&auto=format&fit=crop&q=80',0,'Phòng tắm đứng hiện đại vòi sen áp lực'),(36,2,'https://images.unsplash.com/photo-1507652313519-d4e9174996dd?w=1000&auto=format&fit=crop&q=80',0,'Góc làm việc và bàn trà phòng Standard');
/*!40000 ALTER TABLE `room_images` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_type_amenities`
--

DROP TABLE IF EXISTS `room_type_amenities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_type_amenities` (
  `room_type_id` int(11) NOT NULL,
  `amenity_id` int(11) NOT NULL,
  PRIMARY KEY (`room_type_id`,`amenity_id`),
  KEY `fk_rta_amenity` (`amenity_id`),
  CONSTRAINT `fk_rta_amenity` FOREIGN KEY (`amenity_id`) REFERENCES `amenities` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_rta_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_type_amenities`
--

LOCK TABLES `room_type_amenities` WRITE;
/*!40000 ALTER TABLE `room_type_amenities` DISABLE KEYS */;
INSERT INTO `room_type_amenities` VALUES (1,1),(1,2),(1,3),(1,4),(1,5),(1,6),(1,7),(1,8),(2,2),(2,4),(2,6),(2,8);
/*!40000 ALTER TABLE `room_type_amenities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `room_types`
--

DROP TABLE IF EXISTS `room_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `room_types` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `hotel_id` int(11) NOT NULL,
  `name` varchar(150) NOT NULL,
  `description` text DEFAULT NULL,
  `base_price` decimal(12,2) NOT NULL DEFAULT 0.00,
  `capacity_adults` int(11) NOT NULL DEFAULT 2,
  `capacity_children` int(11) NOT NULL DEFAULT 1,
  `bed_type` varchar(100) DEFAULT 'King Bed',
  `size_m2` int(11) DEFAULT 45,
  `view_direction` varchar(100) DEFAULT 'Ocean View',
  `status` enum('active','inactive') DEFAULT 'active',
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_room_types_hotel` (`hotel_id`),
  CONSTRAINT `fk_room_types_hotel` FOREIGN KEY (`hotel_id`) REFERENCES `hotels` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `room_types`
--

LOCK TABLES `room_types` WRITE;
/*!40000 ALTER TABLE `room_types` DISABLE KEYS */;
INSERT INTO `room_types` VALUES (1,1,'VIP','Hạng phòng VIP thượng lưu của Hotel Manager sở hữu ban công view biển trực diện, bồn tắm nằm đá cẩm thạch jacuzzi, phòng khách biệt lập, giường King êm ái và dịch vụ quản gia phục vụ riêng 24/7.',2500000.00,2,1,'1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','active','2026-11-11 23:56:48'),(2,1,'Standard','Hạng phòng Standard tiêu chuẩn thanh lịch tại Hotel Manager với đầy đủ tiện nghi hiện đại, thiết kế ấm cúng, ban công thoáng mát đón gió biển và ánh sáng tự nhiên chan hòa.',1200000.00,2,1,'1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','active','2026-11-11 23:56:48');
/*!40000 ALTER TABLE `room_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `rooms`
--

DROP TABLE IF EXISTS `rooms`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `rooms` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `room_type_id` int(11) NOT NULL,
  `name` varchar(150) DEFAULT NULL,
  `room_number` varchar(20) NOT NULL,
  `floor` int(11) NOT NULL DEFAULT 1,
  `max_guests` int(11) NOT NULL DEFAULT 2,
  `price` decimal(12,2) DEFAULT NULL,
  `price_per_hour` decimal(12,2) NOT NULL DEFAULT 100000.00,
  `price_per_day` decimal(12,2) NOT NULL DEFAULT 1000000.00,
  `price_overnight` decimal(12,2) NOT NULL DEFAULT 600000.00,
  `image_url` varchar(500) DEFAULT NULL,
  `bed_type` varchar(100) DEFAULT NULL,
  `size_m2` int(11) DEFAULT NULL,
  `view_direction` varchar(100) DEFAULT NULL,
  `status` enum('available','occupied','cleaning','maintenance') NOT NULL DEFAULT 'available',
  `notes` varchar(255) DEFAULT NULL,
  `created_at` datetime DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `room_number` (`room_number`),
  KEY `fk_rooms_room_type` (`room_type_id`),
  CONSTRAINT `fk_rooms_room_type` FOREIGN KEY (`room_type_id`) REFERENCES `room_types` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=52 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `rooms`
--

LOCK TABLES `rooms` WRITE;
/*!40000 ALTER TABLE `rooms` DISABLE KEYS */;
INSERT INTO `rooms` VALUES (31,2,'Phòng Tiêu Chuẩn P.101','P.101',1,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','occupied','Tầng 1, gần sảnh chính, hướng vườn','2026-11-20 17:23:18'),(32,2,'Phòng Tiêu Chuẩn P.102','P.102',1,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 1, view hồ bơi','2026-11-20 17:23:18'),(33,2,'Phòng Tiêu Chuẩn P.103','P.103',1,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','occupied','Tầng 1, khách gia đình đang ở','2026-11-20 17:23:18'),(34,2,'Phòng Tiêu Chuẩn P.104','P.104',1,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','occupied','Tầng 1, khách vừa trả phòng','2026-11-20 17:23:18'),(35,2,'Phòng Tiêu Chuẩn P.105','P.105',1,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 1, góc yên tĩnh','2026-11-20 17:23:18'),(36,2,'Phòng Tiêu Chuẩn P.201','P.201',2,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 2, ban công thoáng','2026-11-20 17:23:18'),(37,2,'Phòng Tiêu Chuẩn P.202','P.202',2,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 2, 2 giường đơn Twin','2026-11-20 17:23:18'),(38,2,'Phòng Tiêu Chuẩn P.203','P.203',2,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 2, 1 giường Queen','2026-11-20 17:23:18'),(39,2,'Phòng Tiêu Chuẩn P.204','P.204',2,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','cleaning','Tầng 2, cần thay drap giường','2026-11-20 17:23:18'),(40,2,'Phòng Tiêu Chuẩn P.205','P.205',2,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','maintenance','Tầng 2, bảo dưỡng máy lạnh','2026-11-20 17:23:18'),(41,2,'Phòng Tiêu Chuẩn P.301','P.301',3,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 3, view thoáng','2026-11-20 17:23:18'),(42,2,'Phòng Tiêu Chuẩn P.302','P.302',3,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 3, giường đôi Queen','2026-11-20 17:23:18'),(43,2,'Phòng Tiêu Chuẩn P.303','P.303',3,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','occupied','Tầng 3, khách công tác','2026-11-20 17:23:18'),(44,2,'Phòng Tiêu Chuẩn P.304','P.304',3,3,1200000.00,100000.00,1200000.00,650000.00,'https://images.unsplash.com/photo-1566665797739-1674de7a421a?w=1200&auto=format&fit=crop&q=80','1 Queen Bed / 2 Twin Beds',38,'Garden View (Hướng Vườn)','available','Tầng 3, sẵn sàng đón khách','2026-11-20 17:23:18'),(45,1,'Phòng Thượng Hạng VIP-401','VIP-401',4,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','occupied','Tầng 4, VIP view biển trực diện, bồn sục jacuzzi','2026-11-20 17:23:18'),(46,1,'Phòng Thượng Hạng VIP-402','VIP-402',4,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','available','Tầng 4, VIP King Bed, rượu vang đón tiếp','2026-11-20 17:23:18'),(47,1,'Phòng Thượng Hạng VIP-403','VIP-403',4,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','occupied','Tầng 4, khách VIP đang lưu trú','2026-11-20 17:23:18'),(48,1,'Phòng Thượng Hạng VIP-404','VIP-404',4,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','cleaning','Tầng 4, đang vệ sinh khử khuẩn buồng VIP','2026-11-20 17:23:18'),(49,1,'Phòng Thượng Hạng VIP-501','VIP-501',5,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','available','Tầng 5 cao nhất, VIP Panorama Suite ngắm biển Đông','2026-11-20 17:23:18'),(50,1,'Phòng Thượng Hạng VIP-502','VIP-502',5,3,2500000.00,200000.00,2500000.00,1400000.00,'https://images.unsplash.com/photo-1582719478250-c89cae4dc85b?w=1200&auto=format&fit=crop&q=80','1 King Bed Cỡ Lớn',65,'Ocean View (Hướng Biển)','available','Tầng 5, VIP Tổng thống, quản gia riêng 24/7','2026-11-20 17:23:18');
/*!40000 ALTER TABLE `rooms` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `full_name` varchar(100) NOT NULL,
  `email` varchar(150) NOT NULL,
  `phone` varchar(20) DEFAULT NULL,
  `password_hash` varchar(255) NOT NULL,
  `role` enum('admin','staff','customer') NOT NULL DEFAULT 'customer',
  `status` enum('active','locked') NOT NULL DEFAULT 'active',
  `avatar` varchar(255) DEFAULT NULL,
  `membership_tier` varchar(50) DEFAULT 'Aura Classic',
  `points` int(11) DEFAULT 0,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Hệ thống Quản trị Viên','admin@aurastay.com','0901234567','$2y$10$OVFtZM6zc8RFkuZhmy96yerUz9R1uxZToR3Ca3Qgr3zi2xRukIWlS','admin','active',NULL,'Aura Founder',99999,'2026-11-11 23:56:48','2026-11-11 23:56:48'),(2,'Lễ Tân - Trần Thu Thảo','staff@aurastay.com','0907654321','$2y$10$OVFtZM6zc8RFkuZhmy96yerUz9R1uxZToR3Ca3Qgr3zi2xRukIWlS','staff','active',NULL,'Aura Staff',500,'2026-11-11 23:56:48','2026-11-11 23:56:48'),(3,'Nguyễn Hoàng Nam','khachhang@gmail.com','0912345678','$2y$10$OVFtZM6zc8RFkuZhmy96yerUz9R1uxZToR3Ca3Qgr3zi2xRukIWlS','customer','active',NULL,'Aura Gold Elite',14850,'2026-11-11 23:56:48','2026-11-11 23:56:48'),(4,'Nguyễn Quốc Hảo','haokun1123@gmail.com','0367810953','$2y$10$0L6dlIQxLcfA6BbdKj9f1.H60ANP1NwEXZ.gfYt0luoUQjJixPMdC','customer','active',NULL,'Aura Classic',0,'2026-11-12 00:04:44','2026-11-12 00:04:44'),(5,'Quản Trị Viên Hotel Manager','admin@hotelmanager.com','1800 8899','$2y$10$OVFtZM6zc8RFkuZhmy96yerUz9R1uxZToR3Ca3Qgr3zi2xRukIWlS','admin','active',NULL,'Aura Classic',0,'2026-11-20 19:23:11','2026-11-20 19:24:32');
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

-- Dump completed on 2026-11-20 19:24:37
