-- MySQL dump 10.13  Distrib 8.0.43, for Linux (x86_64)
--
-- Host: localhost    Database: dch_system
-- ------------------------------------------------------
-- Server version	8.0.43-0ubuntu0.22.04.1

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
-- Table structure for table `about_pages`
--

DROP TABLE IF EXISTS `about_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `sub_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vision_description` longtext COLLATE utf8mb4_unicode_ci,
  `years_of_services` int DEFAULT NULL,
  `secure_percent` int DEFAULT NULL,
  `postive_reviews_count` int DEFAULT NULL,
  `riders_count` int DEFAULT NULL,
  `CEO_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CEO_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CEO_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `CEO_quotes` json DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_pages`
--

LOCK TABLES `about_pages` WRITE;
/*!40000 ALTER TABLE `about_pages` DISABLE KEYS */;
INSERT INTO `about_pages` VALUES (1,'About Us ok','This is subtitle ','<p>We offer a wide range or cars and drivers that suits your needs. Best fit for weekend, business trip or adventure. about us title here.</p>','about-image/01K3QN8YQWQEPE2GMZJR3AJ152.png','Our Vision','<p>At Cab hiring system, we\'re on a mission to simplify how people find and hire trusted, professional drivers. Whether you\'re a car owner looking for a reliable driver or a local traveler in need of a ride with a skilled chauffeur, we\'ve got you covered. Founded with a vision to empower both drivers and customers, our platform connects verified drivers with individuals and businesses for one-time, round trips, or daily travel needs.</p>',15,99,1000,3000,'ceo-images/01K3NA3FQ7XZT7TEW49EE5WE97.avif','Harish Chandra Bose','A word From our CEO ','[\"A company grows when its people grow; profit is the result, not the goal.\", \"A true CEO isn’t the smartest in the room—they’re the one who makes others smarter.\", \"Business is not just about creating value, it’s about creating meaning that lasts.\"]','2025-08-27 01:39:44','2025-08-28 00:34:07');
/*!40000 ALTER TABLE `about_pages` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `about_services`
--

DROP TABLE IF EXISTS `about_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `about_page_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci,
  `svg` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `about_services_about_page_id_foreign` (`about_page_id`),
  CONSTRAINT `about_services_about_page_id_foreign` FOREIGN KEY (`about_page_id`) REFERENCES `about_pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_services`
--

LOCK TABLES `about_services` WRITE;
/*!40000 ALTER TABLE `about_services` DISABLE KEYS */;
INSERT INTO `about_services` VALUES (1,1,'Verified Drivers','Every driver is background-checked, rated, and reviewed. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you\'re fully engaged.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><path fill=\"currentColor\" d=\"m8.6 22.5l-1.9-3.2l-3.6-.8l.35-3.7L1 12l2.45-2.8l-.35-3.7l3.6-.8l1.9-3.2L12 2.95l3.4-1.45l1.9 3.2l3.6.8l-.35 3.7L23 12l-2.45 2.8l.35 3.7l-3.6.8l-1.9 3.2l-3.4-1.45zm2.35-6.95L16.6 9.9l-1.4-1.45l-4.25 4.25l-2.15-2.1L7.4 12z\"/></svg>','2025-08-27 01:39:44','2025-08-27 02:40:25'),(2,1,'Smart Matching','Find drivers based on availability, location, language, and vehicle type. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. ','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><path fill=\"currentColor\" d=\"M18 13c1.657 0 3 1.28 3 2.857C21 18.714 18 21 18 21s-3-2-3-5.143C15 14.28 16.343 13 18 13m0 4a1 1 0 1 0 0-2a1 1 0 0 0 0 2\" opacity=\"0.5\"/><path fill=\"currentColor\" d=\"M10 3.75C8.697 3.75 7.673 4.776 7.673 6S8.696 8.25 10 8.25S12.328 7.224 12.328 6S11.304 3.75 10 3.75M6.173 6c0-2.09 1.732-3.75 3.829-3.75c2.096 0 3.828 1.66 3.828 3.75s-1.732 3.75-3.828 3.75S6.17 8.09 6.17 6m1.3 5.966c-.183-.117-.32-.124-.384-.107q-.216.06-.429.128l-.984.315a2.27 2.27 0 0 0-1.469 1.404a1.3 1.3 0 0 0-.051.272l-.391 3.699l-.002.013c-.075.527.206.93.633 1.03c1.077.25 2.891.53 5.606.53a.75.75 0 0 1 0 1.5c-2.818 0-4.747-.292-5.945-.57c-1.289-.299-1.942-1.51-1.781-2.687l.388-3.673c.018-.172.05-.385.126-.604a3.77 3.77 0 0 1 2.428-2.342l.985-.316q.243-.077.488-.145c.611-.168 1.192.033 1.596.294c.37.24.974.529 1.715.529c.74 0 1.344-.29 1.714-.53c.403-.26.985-.461 1.596-.293q.245.068.488.145l.985.316a.75.75 0 1 1-.458 1.428l-.984-.315a11 11 0 0 0-.43-.128c-.063-.017-.2-.01-.382.107c-.513.332-1.4.77-2.53.77s-2.016-.438-2.529-.77\"/></svg>','2025-08-27 02:40:25','2025-08-27 23:06:54'),(3,1,'Multiple User Type','We serve local customers, car owners, and business travelers. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you\'re fully engaged.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><path fill=\"currentColor\" d=\"M13 11a3 3 0 1 0-3-3a3 3 0 0 0 3 3m0-4a1 1 0 1 1-1 1a1 1 0 0 1 1-1m4.11 3.86a5 5 0 0 0 0-5.72A2.9 2.9 0 0 1 18 5a3 3 0 0 1 0 6a2.9 2.9 0 0 1-.89-.14M13 13c-6 0-6 4-6 4v2h12v-2s0-4-6-4m-4 4c0-.29.32-2 4-2c3.5 0 3.94 1.56 4 2m7 0v2h-3v-2a5.6 5.6 0 0 0-1.8-3.94C24 13.55 24 17 24 17M8 12H5v3H3v-3H0v-2h3V7h2v3h3Z\"/></svg>','2025-08-27 02:40:25','2025-08-27 02:40:25'),(4,1,'24/7 Support','Our team is always ready to assist you. Success is built on consistent effort. Learning never stops in a changing world. Creative thinking opens new possibilities. Great design balances form and function. Each project teaches valuable lessons. Time moves differently when you\'re fully engaged.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><g fill=\"none\"><path d=\"m12.593 23.258l-.011.002l-.071.035l-.02.004l-.014-.004l-.071-.035q-.016-.005-.024.005l-.004.01l-.017.428l.005.02l.01.013l.104.074l.015.004l.012-.004l.104-.074l.012-.016l.004-.017l-.017-.427q-.004-.016-.017-.018m.265-.113l-.013.002l-.185.093l-.01.01l-.003.011l.018.43l.005.012l.008.007l.201.093q.019.005.029-.008l.004-.014l-.034-.614q-.005-.018-.02-.022m-.715.002a.02.02 0 0 0-.027.006l-.006.014l-.034.614q.001.018.017.024l.015-.002l.201-.093l.01-.008l.004-.011l.017-.43l-.003-.012l-.01-.01z\"/><path fill=\"currentColor\" d=\"M12 2c5.523 0 10 4.477 10 10s-4.477 10-10 10S2 17.523 2 12S6.477 2 12 2m0 2a8 8 0 1 0 0 16a8 8 0 0 0 0-16m0 2a1 1 0 0 1 .993.883L13 7v4.586l2.707 2.707a1 1 0 0 1-1.32 1.497l-.094-.083l-3-3a1 1 0 0 1-.284-.576L11 12V7a1 1 0 0 1 1-1\"/></g></svg>','2025-08-27 02:40:25','2025-08-27 23:06:54');
/*!40000 ALTER TABLE `about_services` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `about_team_members`
--

DROP TABLE IF EXISTS `about_team_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `about_team_members` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `about_page_id` bigint unsigned DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `position` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `about_team_members_about_page_id_foreign` (`about_page_id`),
  CONSTRAINT `about_team_members_about_page_id_foreign` FOREIGN KEY (`about_page_id`) REFERENCES `about_pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `about_team_members`
--

LOCK TABLES `about_team_members` WRITE;
/*!40000 ALTER TABLE `about_team_members` DISABLE KEYS */;
INSERT INTO `about_team_members` VALUES (1,1,'team-member-images/01K3NA3FQ9A7H471TXH7HANKK9.avif','Rahul Subedi','UI/UX designer','2025-08-27 01:39:44','2025-08-27 02:40:25'),(2,1,'team-member-images/01K3NA3FQADK4V3FRH2JX4HFN9.avif','Sushmita Bhatt','Web designer','2025-08-27 02:40:25','2025-08-27 02:40:25'),(3,1,'team-member-images/01K3NA3FQCCMFB2WZG2QPKMWK2.avif','Suresh Kumar Shrestha','Web developer','2025-08-27 02:40:25','2025-08-27 02:40:25');
/*!40000 ALTER TABLE `about_team_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `admins`
--

DROP TABLE IF EXISTS `admins`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `admins` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `admins_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `admins`
--

LOCK TABLES `admins` WRITE;
/*!40000 ALTER TABLE `admins` DISABLE KEYS */;
INSERT INTO `admins` VALUES (1,'admin','admin@gmail.com',NULL,NULL,'$2y$12$EEqZMh06re/Plk5ttU9Yo.rvtBgUH2ZpGr.B8PeQRa4txD1dDpV26','uJNBbgGfhNd6C4f9FZLh8ZjYk1imap5m34Dj6Zi8IWQ0EwrFEyGkQkrjZp0U','2025-08-27 01:23:56','2025-08-27 01:23:56');
/*!40000 ALTER TABLE `admins` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `breezy_sessions`
--

DROP TABLE IF EXISTS `breezy_sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `breezy_sessions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `authenticatable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `authenticatable_id` bigint unsigned NOT NULL,
  `panel_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `guard` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci,
  `expires_at` timestamp NULL DEFAULT NULL,
  `two_factor_secret` text COLLATE utf8mb4_unicode_ci,
  `two_factor_recovery_codes` text COLLATE utf8mb4_unicode_ci,
  `two_factor_confirmed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `breezy_sessions_authenticatable_type_authenticatable_id_index` (`authenticatable_type`,`authenticatable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `breezy_sessions`
--

LOCK TABLES `breezy_sessions` WRITE;
/*!40000 ALTER TABLE `breezy_sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `breezy_sessions` ENABLE KEYS */;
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
INSERT INTO `cache` VALUES ('laravel_cache_5c785c036466adea360111aa28563bfd556b5fba','i:1;',1756362003),('laravel_cache_5c785c036466adea360111aa28563bfd556b5fba:timer','i:1756362003;',1756362003);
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
-- Table structure for table `car_bookings`
--

DROP TABLE IF EXISTS `car_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `booking_full_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `passenger_id` bigint unsigned DEFAULT NULL,
  `car_owner_id` bigint unsigned DEFAULT NULL,
  `vehicle_id` bigint unsigned DEFAULT NULL,
  `date` date DEFAULT NULL,
  `departure_time` time NOT NULL,
  `from` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `vehicle_type_id` bigint unsigned NOT NULL,
  `passenger_count` int NOT NULL,
  `bag_luggage_count` int DEFAULT NULL,
  `estimated_amount` int DEFAULT NULL,
  `final_amount` int DEFAULT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `car_bookings_passenger_id_foreign` (`passenger_id`),
  KEY `car_bookings_car_owner_id_foreign` (`car_owner_id`),
  KEY `car_bookings_vehicle_id_foreign` (`vehicle_id`),
  KEY `car_bookings_vehicle_type_id_foreign` (`vehicle_type_id`),
  CONSTRAINT `car_bookings_car_owner_id_foreign` FOREIGN KEY (`car_owner_id`) REFERENCES `car_owners` (`id`),
  CONSTRAINT `car_bookings_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`),
  CONSTRAINT `car_bookings_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`),
  CONSTRAINT `car_bookings_vehicle_type_id_foreign` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_bookings`
--

LOCK TABLES `car_bookings` WRITE;
/*!40000 ALTER TABLE `car_bookings` DISABLE KEYS */;
INSERT INTO `car_bookings` VALUES (1,'Ocean Wall',2,1,1,'2025-08-27','12:00:00','Tempore quisquam ip','Id odio error velit',1,95,45,NULL,2000,'online','pending','Aut et aut laboriosa','Ok fine','2025-08-27 07:32:29','2025-08-27 09:49:33'),(2,'Damon Porter',2,1,1,'2025-08-28','23:05:00','Pariatur Nam rerum','Ipsum obcaecati culp',1,56,33,NULL,NULL,'online','pending','Exercitationem eaque',NULL,'2025-08-27 07:32:58','2025-08-27 07:32:58'),(3,'Rowan Forbes',3,2,2,'2025-08-27','12:00:00','Dolorum et est cillu','Eligendi anim conseq',1,8,14,NULL,NULL,'online','pending','Veniam laudantium',NULL,'2025-08-27 07:46:11','2025-08-27 07:46:11'),(4,'Oliver Ayers',3,2,2,'2025-08-28','12:00:00','Aut dolor hic cupidi','Ex consequatur atque',1,39,58,NULL,NULL,'online','pending','Aliquid consectetur',NULL,'2025-08-27 07:46:26','2025-08-27 07:46:26'),(5,'Bo Villarreal',5,1,3,'2025-08-27','12:00:00','Exercitationem et am','Culpa doloremque re',2,6,5,NULL,NULL,'online','pending','Neque dolorem est ve',NULL,'2025-08-27 08:11:55','2025-08-27 08:11:55'),(6,'Nita Sullivan',5,2,4,'2025-08-27','12:00:00','Voluptas vitae aperi','Commodi unde quo adi',1,7,74,NULL,NULL,'online','pending','Debitis eaque adipis',NULL,'2025-08-27 08:12:19','2025-08-27 08:12:19'),(7,'Basia Dale',5,1,1,'2025-08-27','12:00:00','Ut neque placeat qu','Recusandae Consequa',1,28,83,NULL,NULL,'online','booked','Dolor eum tempor dol',NULL,'2025-08-27 08:31:34','2025-08-27 08:31:53'),(8,'Adrian Knox',5,1,1,'2025-08-28','12:00:00','Itaque ad aliquip es','Quo aut dolor quas o',1,67,84,NULL,NULL,'online','pending','Rerum eu cillum prov',NULL,'2025-08-27 08:32:19','2025-08-27 08:32:19'),(9,'Xavier Baker',5,2,5,'2025-08-27','12:00:00','Ea maxime et quae of','Non duis nihil venia',2,35,82,NULL,2000,'online','booked','In qui modi animi e','Ok fine good','2025-08-27 08:34:32','2025-08-27 09:50:26');
/*!40000 ALTER TABLE `car_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `car_owners`
--

DROP TABLE IF EXISTS `car_owners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `car_owners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive',
  `amount` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `car_owners_email_unique` (`email`),
  KEY `car_owners_user_id_foreign` (`user_id`),
  CONSTRAINT `car_owners_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `car_owners`
--

LOCK TABLES `car_owners` WRITE;
/*!40000 ALTER TABLE `car_owners` DISABLE KEYS */;
INSERT INTO `car_owners` VALUES (1,NULL,'Deborah Petersen(Car owner)','cecucyj@mailinator.com','1703906-2399','Quidem laborum Repudiandae quas sint dolores praesentium ut ratione sint quisquam cillum laborum','active','61','2025-08-27 02:58:04','2025-08-27 02:58:04'),(2,NULL,'Naida Rollins(car owner)','linopuwesi@mailinator.com','1777804-5955','Et aliqua Quas mollitia nihil enim optio cum velit autem voluptatem Qui et sed unde atque nisi sint sunt','active','82','2025-08-27 03:49:50','2025-08-27 03:49:50'),(3,NULL,'Alyssa Griffin','bedati@mailinator.com','1475343-6752','Laudantium quam aut esse dolorem consequatur Sint vitae consectetur est','active','52','2025-08-27 04:25:57','2025-08-27 04:25:57');
/*!40000 ALTER TABLE `car_owners` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `companies`
--

DROP TABLE IF EXISTS `companies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `companies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tel` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pan` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `logo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `facebook` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `instagram` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `youtube` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `twitter` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `playstore` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `appstore` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `companies_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `companies`
--

LOCK TABLES `companies` WRITE;
/*!40000 ALTER TABLE `companies` DISABLE KEYS */;
/*!40000 ALTER TABLE `companies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `contacts`
--

DROP TABLE IF EXISTS `contacts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `contacts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `first_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `last_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `contacts`
--

LOCK TABLES `contacts` WRITE;
/*!40000 ALTER TABLE `contacts` DISABLE KEYS */;
INSERT INTO `contacts` VALUES (1,'Upton','Hall','syqujuc@mailinator.com','Id sit quia aliqua','2025-08-27 07:39:55','2025-08-27 07:39:55'),(2,'Wendy','Durham','fypufob@mailinator.com','Commodo est minima','2025-08-27 07:40:08','2025-08-27 07:40:08'),(3,'Kennedy','Sawyer','kezude@mailinator.com','Exercitation nisi id','2025-08-27 07:45:46','2025-08-27 07:45:46');
/*!40000 ALTER TABLE `contacts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `driver_availabilities`
--

DROP TABLE IF EXISTS `driver_availabilities`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `driver_availabilities` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `driver_id` bigint unsigned NOT NULL,
  `remarks` text COLLATE utf8mb4_unicode_ci,
  `availability` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `driver_availabilities_driver_id_foreign` (`driver_id`),
  CONSTRAINT `driver_availabilities_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `driver_availabilities`
--

LOCK TABLES `driver_availabilities` WRITE;
/*!40000 ALTER TABLE `driver_availabilities` DISABLE KEYS */;
/*!40000 ALTER TABLE `driver_availabilities` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `driver_bookings`
--

DROP TABLE IF EXISTS `driver_bookings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `driver_bookings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `driver_id` bigint unsigned NOT NULL,
  `passenger_id` bigint unsigned NOT NULL,
  `date` date NOT NULL,
  `departure_time` time NOT NULL,
  `finish_time` time DEFAULT NULL,
  `from` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `to` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payment_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `booking_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notes` text COLLATE utf8mb4_unicode_ci,
  `amount` int DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `driver_bookings_driver_id_foreign` (`driver_id`),
  KEY `driver_bookings_passenger_id_foreign` (`passenger_id`),
  CONSTRAINT `driver_bookings_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`),
  CONSTRAINT `driver_bookings_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `driver_bookings`
--

LOCK TABLES `driver_bookings` WRITE;
/*!40000 ALTER TABLE `driver_bookings` DISABLE KEYS */;
INSERT INTO `driver_bookings` VALUES (1,1,3,'2025-08-27','12:00:00',NULL,'Dolorem ut ullamco n','Quia est deleniti do','online','one-way','In do voluptas molli',NULL,'pending','2025-08-27 07:46:41','2025-08-27 07:46:41'),(2,1,5,'2025-08-27','12:00:00',NULL,'Alias duis sequi sed','Architecto ipsum inc','cash','round-trip','Minim inventore expl',NULL,'pending','2025-08-27 08:12:38','2025-08-27 08:12:38'),(3,4,5,'2025-08-27','12:00:00',NULL,'Voluptatibus in eos','Do Nam officia asper','online','one-way','Sunt sapiente est f',NULL,'pending','2025-08-27 08:12:57','2025-08-27 08:12:57'),(4,2,5,'2025-08-27','12:00:00',NULL,'Rerum similique aliq','Id qui pariatur Op','online','one-way','Doloremque qui sit d',NULL,'pending','2025-08-27 09:43:48','2025-08-27 09:43:48'),(5,3,5,'2025-08-27','12:00:00',NULL,'Ad excepteur et temp','Anim assumenda dolor','cash','round-trip','Reprehenderit excep',NULL,'pending','2025-08-27 09:44:05','2025-08-27 09:44:05'),(6,3,5,'2025-08-28','12:00:00',NULL,'Voluptate incidunt','Tenetur id ut aliqua','cash','round-trip','Dolorem reiciendis e',NULL,'pending','2025-08-27 09:44:22','2025-08-27 09:44:22'),(7,5,5,'2025-08-27','12:00:00',NULL,'Est numquam id ut at','Rerum consequuntur s','cash','round-trip','Omnis blanditiis qui',NULL,'pending','2025-08-27 09:44:45','2025-08-27 09:44:45'),(8,5,5,'2025-08-28','12:00:00',NULL,'Autem modi accusamus','Aut aute nihil dolor','cash','round-trip','Quia ut et voluptas',NULL,'pending','2025-08-27 09:45:04','2025-08-27 09:45:04'),(9,7,5,'2025-08-27','12:00:00',NULL,'Distinctio Esse sed','Aute non quas rem au','cash','round-trip','Ea fuga Dolore volu',NULL,'pending','2025-08-27 09:45:55','2025-08-27 09:45:55'),(10,7,5,'2025-08-28','12:00:00',NULL,'Et maxime aliqua Cu','Aperiam nostrud quos','cash','round-trip','Harum totam molestia',NULL,'pending','2025-08-27 09:46:07','2025-08-27 09:46:07'),(11,8,5,'2025-08-27','12:00:00',NULL,'Fugiat et qui recus','Dolores repellendus','cash','round-trip','Quis molestiae magna',NULL,'pending','2025-08-27 09:46:36','2025-08-27 09:46:36');
/*!40000 ALTER TABLE `driver_bookings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `driver_reviews`
--

DROP TABLE IF EXISTS `driver_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `driver_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `driver_id` bigint unsigned DEFAULT NULL,
  `passenger_id` bigint unsigned DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` double NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `driver_reviews_driver_id_foreign` (`driver_id`),
  KEY `driver_reviews_passenger_id_foreign` (`passenger_id`),
  CONSTRAINT `driver_reviews_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `driver_reviews_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=31 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `driver_reviews`
--

LOCK TABLES `driver_reviews` WRITE;
/*!40000 ALTER TABLE `driver_reviews` DISABLE KEYS */;
INSERT INTO `driver_reviews` VALUES (1,8,2,'Very professional and polite driver.',4,1,'2025-08-27 08:00:33','2025-08-27 08:00:33'),(2,8,3,'Arrived on time and drove safely.',4.5,1,'2025-08-27 08:01:08','2025-08-27 08:01:08'),(3,8,4,'Helpful with luggage, very kind.',4,1,'2025-08-27 08:01:34','2025-08-27 08:01:34'),(4,8,1,'Clean car and smooth ride. Recommended!',3,1,'2025-08-27 08:02:04','2025-08-27 08:02:04'),(5,8,5,'The car was spotless and smelled great! Very comfortable ride, and the AC worked perfectly throughout the trip.',4,1,'2025-08-27 10:06:36','2025-08-27 10:06:36'),(6,7,2,'Driver was extremely polite and punctual. Helped with our luggage and drove safely throughout.',4,1,'2025-08-27 10:07:42','2025-08-27 10:07:42'),(7,7,3,'Very courteous driver, followed all traffic rules. Could improve communication a bit, but overall a smooth ride.',4.5,1,'2025-08-27 10:08:08','2025-08-27 10:08:08'),(8,7,5,'Excellent service. He arrived early, the car was ready, and he even offered water bottles',4,1,'2025-08-27 10:08:47','2025-08-27 10:08:47'),(9,7,4,'Driver was on time but drove a little fast for my liking. Ride was otherwise fine.',4,1,'2025-08-27 10:09:14','2025-08-27 10:09:14'),(10,7,1,'Friendly and professional. Knew the best routes to avoid traffic. Would definitely recommend.',4,1,'2025-08-27 10:09:47','2025-08-27 10:09:47'),(11,6,2,'Super courteous driver. Made sure we were comfortable and even helped us with directions',3.5,1,'2025-08-27 10:12:00','2025-08-27 10:12:00'),(12,6,3,'Arrived early, dressed professionally, and was very polite throughout',4,1,'2025-08-27 10:12:23','2025-08-27 10:12:23'),(13,6,5,'Great driver, though a bit quiet. Got us to our destination ahead of time.',4,1,'2025-08-27 10:12:51','2025-08-27 10:12:51'),(14,6,4,'Driver was good, but used a lot of shortcuts. I prefer main roads.',4,1,'2025-08-27 10:13:08','2025-08-27 10:13:08'),(15,6,1,'Not very talkative and played loud music. Drive was safe, though.',3,1,'2025-08-27 10:13:40','2025-08-27 10:13:40'),(16,5,2,'Friendly and professional. Helped me load my bags and ensured AC was set right.',4,1,'2025-08-27 10:14:49','2025-08-27 10:14:49'),(17,5,3,'Good experience. Would have rated 5 if the route was a bit faster.',3,1,'2025-08-27 10:15:07','2025-08-27 10:15:07'),(18,5,5,'Very polite and informative. Even gave me suggestions for nearby eateries.',4,1,'2025-08-27 10:15:26','2025-08-27 10:15:26'),(19,5,4,'Highly recommended! Calm driving, well-mannered, and very punctual.',4,1,'2025-08-27 10:15:49','2025-08-27 10:15:49'),(20,5,1,'Average experience. Driver was fine, but didn\'t greet or talk.',4,1,'2025-08-27 10:16:12','2025-08-27 10:16:12'),(21,4,2,'Driver was very respectful and greeted us warmly',4,1,'2025-08-27 10:17:27','2025-08-27 10:17:27'),(22,4,3,'Took a very efficient route and avoided traffic intelligently.',4.5,1,'2025-08-27 10:17:56','2025-08-27 10:17:56'),(23,4,5,'Drove smoothly and safely the entire trip.',4,1,'2025-08-27 10:18:40','2025-08-27 10:18:40'),(24,4,4,'Helped with loading and unloading bags without being asked.',4,1,'2025-08-27 10:19:28','2025-08-27 10:19:28'),(25,4,1,'Was silent throughout, which we appreciated for a peaceful ride.\"',3,1,'2025-08-27 10:19:45','2025-08-27 10:19:45'),(26,3,2,'Kept checking if the AC temperature was comfortable for us.',4,1,'2025-08-27 10:20:20','2025-08-27 10:20:20'),(27,3,3,'Very punctual — arrived even before the scheduled time.',4,1,'2025-08-27 10:20:36','2025-08-27 10:20:36'),(28,3,5,'Communicated clearly and politely, especially about directions',3.5,1,'2025-08-27 10:21:01','2025-08-27 10:21:01'),(29,3,4,'Wore a mask and maintained hygiene protocols.',4,1,'2025-08-27 10:21:23','2025-08-27 10:21:23'),(30,3,1,'Chatted pleasantly without being intrusive',4,1,'2025-08-27 10:21:40','2025-08-27 10:21:40');
/*!40000 ALTER TABLE `driver_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `drivers`
--

DROP TABLE IF EXISTS `drivers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `drivers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `driving_licence` json DEFAULT NULL,
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `experience` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `age` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` double NOT NULL DEFAULT '0',
  `price` double NOT NULL DEFAULT '500',
  `vehicle_type_id` bigint unsigned DEFAULT NULL,
  `language` json DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'inactive',
  `due` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `drivers_email_unique` (`email`),
  UNIQUE KEY `drivers_slug_unique` (`slug`),
  KEY `drivers_user_id_foreign` (`user_id`),
  KEY `drivers_vehicle_type_id_foreign` (`vehicle_type_id`),
  CONSTRAINT `drivers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `drivers_vehicle_type_id_foreign` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `drivers`
--

LOCK TABLES `drivers` WRITE;
/*!40000 ALTER TABLE `drivers` DISABLE KEYS */;
INSERT INTO `drivers` VALUES (1,NULL,'Brady Koch','brady-koch','jagurerexa@mailinator.com','14965064001','Dang,Nepal','[\"drivers-licences/01K3NJM3SBRQKG82A2C9S5ZBKR.jpg\", \"drivers-licences/01K3NJM3SDAC766EX4NRKVV7D7.jpg\"]','drivers-profile/01K3NJM3SF1YKRQFFA30998FT8.avif','5','25',3.5,717,1,'[\"English\", \"Nepali\"]','active',0,'2025-08-27 05:09:18','2025-08-27 05:09:18'),(2,NULL,'Tanisha Kaufman','tanisha-kaufman','noby@mailinator.com','18661785215','Dhandgadi,Nepal','[\"drivers-licences/01K3NJRPKDZWBWY4315N5TADNX.jpg\", \"drivers-licences/01K3NJRPKEMQ5FFEF3WQHZ6XSM.jpg\"]','drivers-profile/01K3NJRPKG2AJCKH4AKYJ2BFMQ.webp','4','40',4,664,2,'[\"English\", \"Nepali\", \"Hindi\"]','active',0,'2025-08-27 05:11:49','2025-08-27 05:11:49'),(3,NULL,'Robin Woodard','robin-woodard','puqyw@mailinator.com','14965415429','Kathmandu,Nepal','[\"drivers-licences/01K3NJX561C8PK0AA9CY061XF4.jpg\", \"drivers-licences/01K3NJX563DF06G450PVPB27N8.jpg\"]','drivers-profile/01K3NJX56469Q7VWWNKVVECEWJ.avif','7','30',4,759,1,'[\"English\", \"Nepali\"]','active',0,'2025-08-27 05:14:15','2025-08-27 05:14:15'),(4,NULL,'Camille Fox','camille-fox','mumuhuj@mailinator.com','17368513999','China Town,China','[\"drivers-licences/01K3NK0SNFB77QW1XX96B2HNDK.jpg\", \"drivers-licences/01K3NK0SNG845F24J311RRBXFZ.jpg\"]','drivers-profile/01K3NK0SNJ24RDZ7TKT2EJP425.avif','9','33',4.5,900,2,'[\"English\", \"Hindi\"]','active',0,'2025-08-27 05:16:14','2025-08-27 05:16:14'),(5,NULL,'Hunter Wiley','hunter-wiley','fiqobi@mailinator.com','18965663901','Illam,Nepal','[\"drivers-licences/01K3NK4YKZWEHTNHKAQ6SZDY0C.jpg\", \"drivers-licences/01K3NK4YM0GNB5S9T5AC9TKT34.jpg\"]','drivers-profile/01K3NK4YM11BPXPKPR61ZEZ1AG.avif','93','55',4,806,1,'[\"English\", \"Nepali\", \"Hindi\"]','active',0,'2025-08-27 05:18:30','2025-08-27 05:18:30'),(6,NULL,'Cyrus Robles','cyrus-robles','qyzo@mailinator.com','12897242807','Chitwan,Nepal','[\"drivers-licences/01K3NK8MEGF33BYDD9ECTFA8P3.jpg\", \"drivers-licences/01K3NK8MEH7YMWQW2MTFG4FK6Z.jpg\"]','drivers-profile/01K3NK8MEK0WMSG7SXFBVAFYV9.avif','10','29',4,533,2,'[\"English\", \"Hindi\", \"Nepali\"]','active',0,'2025-08-27 05:20:31','2025-08-27 05:20:31'),(7,NULL,'Athen Perkins','athen-perkins','vufixuf@mailinator.com','13337451749','Kailali,Nepal','[\"drivers-licences/01K3NKDRTQ7QGXHH18G1A4S7R7.jpg\", \"drivers-licences/01K3NKDRTSK27HNNJTCE010JHZ.jpg\"]','drivers-profile/01K3NKDRTV9HEAZ698V3YNMF5F.avif','6','38',3.5,727,1,'[\"English\", \"Hindi\"]','active',0,'2025-08-27 05:23:19','2025-08-27 05:23:19'),(8,NULL,'Veda Knowles','veda-knowles','lejityb@mailinator.com','1505215-6693','Dharan,Nepal','[\"drivers-licences/01K3NKM34C5YTABSQENSKM9H9Q.jpg\", \"drivers-licences/01K3NKM34E2MYH64FA3SJRJMXT.jpg\"]','drivers-profile/01K3NKM34F5K469PTDGQF48S4Z.avif','6','30',3.5,966,2,'[\"English\", \"Nepali\", \"Hindi\"]','active',0,'2025-08-27 05:26:46','2025-08-27 05:26:46');
/*!40000 ALTER TABLE `drivers` ENABLE KEYS */;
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
-- Table structure for table `faqs`
--

DROP TABLE IF EXISTS `faqs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `faqs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `question` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `answer` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `faqs`
--

LOCK TABLES `faqs` WRITE;
/*!40000 ALTER TABLE `faqs` DISABLE KEYS */;
INSERT INTO `faqs` VALUES (1,'How to register myself as driver?','Here is answer 1',1,'2025-08-27 11:10:49','2025-08-27 11:10:49'),(2,'How do I know the driver is legitimate?','Here is answer 2',1,'2025-08-27 11:11:11','2025-08-27 11:11:11'),(3,'What payment methods are accepted?','Here is answer 3',1,'2025-08-27 11:11:38','2025-08-27 11:11:38'),(4,'How do I contact support?','Here is answer 4',1,'2025-08-27 11:11:55','2025-08-27 11:11:55'),(5,'Can I request a ride for someone else?','Here is answer 5',1,'2025-08-27 11:12:18','2025-08-27 11:12:18'),(6,'What should I do in case of an emergency?','Here is answer 6',1,'2025-08-27 11:12:37','2025-08-27 11:12:37');
/*!40000 ALTER TABLE `faqs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `gemini_ais`
--

DROP TABLE IF EXISTS `gemini_ais`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `gemini_ais` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `gemini_api_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `gemini_base_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_timeout` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '30',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `gemini_ais`
--

LOCK TABLES `gemini_ais` WRITE;
/*!40000 ALTER TABLE `gemini_ais` DISABLE KEYS */;
INSERT INTO `gemini_ais` VALUES (1,'AIzaSyBMCcE2GhfgcIoE4FDgM0JqwjPdxX0rLRo',NULL,'30','2025-08-27 02:54:59','2025-08-27 02:54:59');
/*!40000 ALTER TABLE `gemini_ais` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `github_settings`
--

DROP TABLE IF EXISTS `github_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `github_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `github_client_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_client_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `github_redirect_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `github_settings`
--

LOCK TABLES `github_settings` WRITE;
/*!40000 ALTER TABLE `github_settings` DISABLE KEYS */;
INSERT INTO `github_settings` VALUES (1,'Ov23li6TrtGSWVZg9eIX','895999647ab11b7bb53cc58f85c21891ab3009c6','http://127.0.0.1:8000/auth/github/callback','2025-08-27 03:07:18','2025-08-27 03:07:18');
/*!40000 ALTER TABLE `github_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `google_settings`
--

DROP TABLE IF EXISTS `google_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `google_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `google_client_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_client_secret` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `google_redirect_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `google_settings`
--

LOCK TABLES `google_settings` WRITE;
/*!40000 ALTER TABLE `google_settings` DISABLE KEYS */;
INSERT INTO `google_settings` VALUES (1,'156601915348-qo0hmduueomuqp5hmmf8360k8rjfhk3h.apps.googleusercontent.com ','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','http://127.0.0.1:8000/auth/google/callback','2025-08-27 03:04:02','2025-08-27 03:04:02');
/*!40000 ALTER TABLE `google_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `home_pages`
--

DROP TABLE IF EXISTS `home_pages`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `home_pages` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `hero_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `hero_description` text COLLATE utf8mb4_unicode_ci,
  `hero_images` json DEFAULT NULL,
  `why_us_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `why_us_subtitle` text COLLATE utf8mb4_unicode_ci,
  `why_us_images` json DEFAULT NULL,
  `register_cta_title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `register_cta_description` text COLLATE utf8mb4_unicode_ci,
  `register_cta_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `home_pages`
--

LOCK TABLES `home_pages` WRITE;
/*!40000 ALTER TABLE `home_pages` DISABLE KEYS */;
INSERT INTO `home_pages` VALUES (1,'Find Cars, Drivers and Passenger at same place','<p>We offer wide range of cars and drivers that suits your needs and what our customers requires.</p>','[\"hero_images/01K3N82TBZEVSN6PAPE5XTBV4K.png\", \"hero_images/01K3N7V67YC9YHBMNC3MFW4WVC.png\", \"hero_images/01K3QKHRQS11NR8SX9ZQZ5WDH2.png\"]','Why Choose us','We offer wide range of cars and drivers that suits your needs and vareity to every cars','[]','Register now for Special offers','We are from Dharan Nepal , we provide cab booking services please register as soon as possible',NULL,'2025-08-27 01:31:55','2025-08-28 00:03:59');
/*!40000 ALTER TABLE `home_pages` ENABLE KEYS */;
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
-- Table structure for table `mail_settings`
--

DROP TABLE IF EXISTS `mail_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `mail_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `mail_mailer` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_host` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_port` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_username` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_password` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_encryption` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `mail_from_name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `mail_settings`
--

LOCK TABLES `mail_settings` WRITE;
/*!40000 ALTER TABLE `mail_settings` DISABLE KEYS */;
INSERT INTO `mail_settings` VALUES (1,'smtp','smtp.mailtrap.io','2525','35d7fc5b0738dc','99d681dcf49633','tls','cabhiring@gmail.com','Cab hiring System','2025-08-27 03:12:24','2025-08-27 03:12:24');
/*!40000 ALTER TABLE `mail_settings` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=38 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2025_06_02_043527_create_companies_table',1),(5,'2025_06_02_083014_create_admins_table',1),(6,'2025_06_02_084500_create_vehicle_types_table',1),(8,'2025_06_02_101619_create_car_owners_table',1),(9,'2025_06_02_102727_create_vehicles_table',1),(10,'2025_06_04_032944_create_passengers_table',1),(11,'2025_06_04_034246_create_car_bookings_table',1),(13,'2025_06_13_122206_create_breezy_sessions_table',1),(15,'2025_06_14_063752_create_faqs_table',1),(16,'2025_07_21_085824_create_term_policies_table',1),(17,'2025_07_22_155204_create_mail_settings_table',1),(18,'2025_07_22_170038_create_google_settings_table',1),(19,'2025_07_22_171026_create_github_settings_table',1),(20,'2025_07_29_060740_create_recaptchas_table',1),(21,'2025_07_29_124852_create_vehicle_reviews_table',1),(22,'2025_07_29_163835_create_about_pages_table',1),(23,'2025_07_29_171416_create_about_services_table',1),(24,'2025_07_29_171452_create_about_team_members_table',1),(25,'2025_07_30_044250_create_home_pages_table',1),(26,'2025_07_30_053733_create_why_us_services_table',1),(27,'2025_07_30_060547_create_testimonials_table',1),(28,'2025_07_30_170217_create_contacts_table',1),(29,'2025_08_09_135602_create_gemini_ais_table',1),(30,'2025_08_19_125940_create_passenger_vehicle_like_table',1),(33,'2025_06_02_085202_create_drivers_table',2),(34,'2025_06_09_100502_create_driver_availabilities_table',3),(35,'2025_06_14_041716_create_driver_bookings_table',4),(36,'2025_08_19_132927_create_passenger_driver_like_table',5),(37,'2025_08_25_171121_create_driver_reviews_table',6);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passenger_driver_like`
--

DROP TABLE IF EXISTS `passenger_driver_like`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passenger_driver_like` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `passenger_id` bigint unsigned NOT NULL,
  `driver_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passenger_driver_like_passenger_id_driver_id_unique` (`passenger_id`,`driver_id`),
  KEY `passenger_driver_like_driver_id_foreign` (`driver_id`),
  CONSTRAINT `passenger_driver_like_driver_id_foreign` FOREIGN KEY (`driver_id`) REFERENCES `drivers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `passenger_driver_like_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passenger_driver_like`
--

LOCK TABLES `passenger_driver_like` WRITE;
/*!40000 ALTER TABLE `passenger_driver_like` DISABLE KEYS */;
INSERT INTO `passenger_driver_like` VALUES (1,5,8,NULL,NULL),(2,5,7,NULL,NULL),(3,5,6,NULL,NULL),(4,5,5,NULL,NULL),(5,5,4,NULL,NULL),(6,5,3,NULL,NULL),(7,5,1,NULL,NULL),(8,5,2,NULL,NULL);
/*!40000 ALTER TABLE `passenger_driver_like` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passenger_vehicle_like`
--

DROP TABLE IF EXISTS `passenger_vehicle_like`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passenger_vehicle_like` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `passenger_id` bigint unsigned NOT NULL,
  `vehicle_id` bigint unsigned NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `passenger_vehicle_like_passenger_id_vehicle_id_unique` (`passenger_id`,`vehicle_id`),
  KEY `passenger_vehicle_like_vehicle_id_foreign` (`vehicle_id`),
  CONSTRAINT `passenger_vehicle_like_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `passenger_vehicle_like_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passenger_vehicle_like`
--

LOCK TABLES `passenger_vehicle_like` WRITE;
/*!40000 ALTER TABLE `passenger_vehicle_like` DISABLE KEYS */;
INSERT INTO `passenger_vehicle_like` VALUES (1,5,8,NULL,NULL),(2,5,7,NULL,NULL),(3,5,6,NULL,NULL),(4,5,5,NULL,NULL),(5,5,4,NULL,NULL),(6,5,3,NULL,NULL),(7,5,1,NULL,NULL),(8,5,2,NULL,NULL);
/*!40000 ALTER TABLE `passenger_vehicle_like` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `passengers`
--

DROP TABLE IF EXISTS `passengers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `passengers` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `from` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `to` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `no_of_passenger` int DEFAULT NULL,
  `booking_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'request',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `passengers_user_id_foreign` (`user_id`),
  CONSTRAINT `passengers_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `passengers`
--

LOCK TABLES `passengers` WRITE;
/*!40000 ALTER TABLE `passengers` DISABLE KEYS */;
INSERT INTO `passengers` VALUES (1,1,'sudesh@gmail.com','Sudesh Subedi',NULL,NULL,NULL,NULL,NULL,NULL,'request','2025-08-27 07:16:48','2025-08-27 07:16:48'),(2,2,'amrita@gmail.com','Amrita Singh',NULL,NULL,NULL,NULL,NULL,NULL,'booked','2025-08-27 07:24:16','2025-08-27 07:32:58'),(3,3,'john@gmail.com','John Doe',NULL,NULL,NULL,NULL,NULL,NULL,'booked','2025-08-27 07:41:46','2025-08-27 07:46:26'),(4,4,'sudam@gmail.com','Sudam Shrestha',NULL,NULL,NULL,NULL,NULL,NULL,'request','2025-08-27 07:48:12','2025-08-27 07:48:12'),(5,5,'sajal@gmail.com','Sajal Shrestha',NULL,NULL,NULL,NULL,NULL,NULL,'booked','2025-08-27 08:03:12','2025-08-27 08:34:32');
/*!40000 ALTER TABLE `passengers` ENABLE KEYS */;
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
-- Table structure for table `recaptchas`
--

DROP TABLE IF EXISTS `recaptchas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `recaptchas` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `recaptcha_site_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `recaptcha_secret_key` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `recaptchas`
--

LOCK TABLES `recaptchas` WRITE;
/*!40000 ALTER TABLE `recaptchas` DISABLE KEYS */;
INSERT INTO `recaptchas` VALUES (1,'6Lct4JIrAAAAAF5NT3jw-PLlq4_PptsntA1tAO5s','6Lct4JIrAAAAAA1pIHc7kT0UERt7yq7DE-603yge','2025-08-27 03:19:29','2025-08-27 03:19:29');
/*!40000 ALTER TABLE `recaptchas` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('5If1xbIfYEvB9rEGsSFXzMJbsjtYbVFUwScoiacM',1,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/139.0.0.0 Safari/537.36','YTo1OntzOjY6Il90b2tlbiI7czo0MDoiOGVmWUg4TnVsYVRwcTg0bzhEVDFrU0lqbnFiSEZMeFNWTlpUbGsweSI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzY6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hZG1pbi92ZWhpY2xlcyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTI6ImxvZ2luX2FkbWluXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6MTtzOjE5OiJwYXNzd29yZF9oYXNoX2FkbWluIjtzOjYwOiIkMnkkMTIkRUVxWk1oMDZyZS9QbGs1dHRVOVlvLnJ2dEJnVUgyWnBHci5COFBlUVJhNHR4RDFkRHBWMjYiO30=',1756356367),('7mgj3YOrTOE0PmXO5z13sP5Up8vIaoTYduNjlX0F',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoicUlRZDNGazUzN094YjFRRnFhVmxabEJsbEVqS21YbzhFQmowWE1GRyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1756386550),('7orE435nRwvmGdfW0sWWlXlxZqd1HH2IthuQa1CB',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiWkhXbVRqQkp1YzU1SmJDNTJxQmdRemdncWNiNG1ZTFk1Y2dBUmxKciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MjE6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMCI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1756395773),('IoXWBuIcevBD6ggk9651a80s0C5eXUYpf6Fpo0G5',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoickdPb01ORm9ReFFValZIM3FNa1BrQkZhazJITkw3d0VOYkRxTjNqdSI7czozOiJ1cmwiO2E6MTp7czo4OiJpbnRlbmRlZCI7czoyNzoiaHR0cDovL2xvY2FsaG9zdDo4MDAwL2FkbWluIjt9czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1756352888),('lqbyCxgGOahCeqCoK1wh9sfBMGXsxONocPcw4hQa',1,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTo3OntzOjY6Il90b2tlbiI7czo0MDoib2xleUg1SG93dTUxMGU4QzdRTjFodll1eWc4eWx5bmV1bDFNWWF2USI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6NDY6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9hYm91dC1wYWdlcy8xL2VkaXQiO31zOjY6Il9mbGFzaCI7YToyOntzOjM6Im9sZCI7YTowOnt9czozOiJuZXciO2E6MDp7fX1zOjM6InVybCI7YTowOnt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MTk6InBhc3N3b3JkX2hhc2hfYWRtaW4iO3M6NjA6IiQyeSQxMiRFRXFaTWgwNnJlL1BsazV0dFU5WW8ucnZ0QmdVSDJacEdyLkI4UGVRUmE0dHhEMWREcFYyNiI7czo4OiJmaWxhbWVudCI7YTowOnt9fQ==',1756361956),('TQBcLJDMtZGXbZiEPgNmlQwldUwlTcP7ZCv1Gmap',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiVlE1Nlo1WGlhSVRyZHhOcFdXa1pqVmhYVWhIb1JxNW9QVUZib0ZXdiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzM6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9hZG1pbi9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1756352888),('yxTAX7a8cz53ea9q5DuIOP0bBfbPYjo0GIrToeaR',NULL,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTozOntzOjY6Il90b2tlbiI7czo0MDoiSUp3SWF5RnFMZ1VsaXJOYWM3ZlVkZE5ndkF6QVNPdmlQMVdZaUVTaCI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6Mjc6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9sb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=',1756353492),('ZSQ2msZ8rheew6NXJz2RpK0JLxJJyohzBqc4e0TQ',5,'127.0.0.1','Mozilla/5.0 (X11; Linux x86_64; rv:142.0) Gecko/20100101 Firefox/142.0','YTo0OntzOjY6Il90b2tlbiI7czo0MDoiTUNXNHN3WHpoRU53ZXc4dWdFSEluUHNQY2RqYTBuVkY2TmxYSWg5RyI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMC9hYm91dC11cyI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fXM6NTA6ImxvZ2luX3dlYl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjU7fQ==',1756362544);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `term_policies`
--

DROP TABLE IF EXISTS `term_policies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `term_policies` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `privacy_policy` longtext COLLATE utf8mb4_unicode_ci,
  `cookies_policy` longtext COLLATE utf8mb4_unicode_ci,
  `terms_and_conditions` longtext COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `term_policies`
--

LOCK TABLES `term_policies` WRITE;
/*!40000 ALTER TABLE `term_policies` DISABLE KEYS */;
INSERT INTO `term_policies` VALUES (1,'<h2>1. Introduction</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequatLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat<br><br></p><ul><li><strong>Explain who you are and why the privacy policy matters.</strong></li><li><strong>Mention that by using the site/app, users agree to the policy.</strong></li></ul><p><br></p><h2>2. Information We Collect</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.</p><ul><li><strong>Personal info: name, email, phone number</strong></li><li><strong>Location data (GPS)</strong></li><li><strong>Payment info (card details)</strong></li><li><strong>Usage data (pages visited, clicks)</strong></li><li><strong>Cookies and tracking tools</strong></li></ul><p><br></p><h2>3. How We Use Your Information</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequatt</p><ul><li><strong>To provide and improve services</strong></li><li><strong>To personalize user experience</strong></li><li><strong>To process payments</strong></li><li><strong>For customer support and safety</strong></li><li><strong>For marketing and analytics (with opt-out options)</strong></li></ul><p><br></p><h2>4. Sharing Your Information</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim&nbsp;</p><ul><li><strong>With drivers and passengers</strong></li><li><strong>With service providers (payment, hosting, analytics)</strong></li><li><strong>For legal reasons or government requests</strong></li></ul><p><br></p><p><br></p><h2>5. Your Rights and Choices</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.&nbsp;<br><br></p><ul><li><strong>Access, correct, or delete your data</strong></li><li><strong>Opt-out of emails and tracking</strong></li><li><strong>Request data portability&nbsp;</strong></li></ul><p><br></p><p><br></p><h2>6. Data Security</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.<br><br></p><ul><li><strong>Describe encryption, firewalls, and safe data practices</strong></li></ul><p><br></p><p><br></p><h2>7. Third-Party Links</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.<br><br></p><ul><li><strong>If your site links to external websites, note that their policies differ</strong></li></ul><p><br></p><h2>8. Children’s Privacy</h2><p><strong>State if the service is intended for users under 13 or 16.</strong></p><p><br></p><h2>9. Updates to Privacy Policy</h2><p><strong>Mention how you\'ll inform users about changes (email, app notice)</strong></p><p><br></p><h2>10.&nbsp; Contact Information</h2><ul><li><strong>support@[yourcompany].com &nbsp;</strong></li><li><strong>Address (optional)</strong></li></ul>',NULL,'<h2>1. Introduction</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequatLorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat<br><br></p><ul><li><strong>Welcome to [Your Company Name]. By accessing or using our website, mobile app, or services, you agree to be bound by these Terms and Conditions. If you do not agree, please do not use our services.</strong></li></ul><p><br></p><p><br></p><h2>2. Eligibility</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.<br><br></p><ul><li><strong>You must be at least 18 years old (or local legal age) to register or use the services. By using the platform, you confirm that you meet this requirement.</strong></li></ul><p><br></p><h2>3.User Account</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequatt<br><br></p><ul><li><strong>You must register for an account to book rides.</strong></li><li><strong>Provide accurate information and keep your password secure.</strong></li></ul><p><br></p><h2>4. Ride Booking</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim&nbsp;</p><ul><li><strong>You agree to provide accurate pick-up and drop-off locations.</strong></li><li><strong>Fares are calculated based on distance, traffic, and time.</strong></li><li><strong>You must pay the fare upon ride completion using an approved payment method.</strong></li></ul><p><br></p><h2>5. Driver Responsibilities</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.&nbsp;</p><ul><li><strong>Drivers are independent contractors, not employees.</strong></li><li><strong>Drivers must maintain proper licenses, insurance, and clean driving records.</strong></li><li><strong>The company is not liable for driver misconduct.</strong></li></ul><p><br></p><h2>6.Payment and Fees</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.<br><br></p><ul><li><strong>Additional charges may apply for tolls, waiting time, or peak hours.</strong></li><li><strong>Promo codes are subject to change or cancellation without notice</strong></li></ul><p><br></p><h2>7. User conduct</h2><p>Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat. Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua. Ut enim ad minim veniam, quis nostrud exercitation ullamco laboris niut aliquip ex ea commodo consequat.Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magnaaliqua.<br><br></p><ul><li><strong>You agree not to misuse the service or harass drivers.</strong></li><li><strong>Any inappropriate behavior may result in account suspension or termination.</strong></li></ul><p><br></p><h2>8. Privacy Policy</h2><p>Please refer to our Privacy Policy to understand how we collect and use your information.</p><p><br></p><h2>9. Change to Terms</h2><p>We may update these terms from time to time. Continued use of the service constitutes your agreement to any changes.</p><p><br></p><h2>8. Contact Information</h2><ul><li><strong>support@[yourcompany].com &nbsp;</strong></li><li><strong>Address (optional)</strong></li></ul>','2025-08-27 11:33:39','2025-08-27 11:41:06');
/*!40000 ALTER TABLE `term_policies` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `testimonials`
--

DROP TABLE IF EXISTS `testimonials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `testimonials` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `rating` double DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `testimonials`
--

LOCK TABLES `testimonials` WRITE;
/*!40000 ALTER TABLE `testimonials` DISABLE KEYS */;
INSERT INTO `testimonials` VALUES (1,'James Roy','testimonials/01K3P9MY6N0GEDZSKVHJX3FQNP.jpeg',4,'I’ve been using CabHire for over a year now, and it’s made my daily commute so much easier. The app is super intuitive, and the drivers are always on time. Last week, my driver even helped me with my luggage during a rainstorm—great service!',1,'2025-08-27 11:51:43','2025-08-27 11:51:43'),(2,'Sujan Basnet','testimonials/01K3P9PNR6VNB008503KWR9TFE.jpeg',4.5,'As someone who travels for work, I rely on CabHire’s scheduling feature. Booking a ride in advance is a breeze, and the real-time tracking gives me peace of mind. The payment process is seamless too—highly recommend it!',1,'2025-08-27 11:52:40','2025-08-27 11:52:40'),(3,'Sunita Dangol','testimonials/01K3P9R8R1W1Z8W4G6TPPWRXW7.avif',4,'Took my family on a weekend trip using CabHire, and it was a fantastic experience. The driver was courteous, and the car was clean and spacious. The app’s feedback option let me rate the ride instantly—loved the transparency!',1,'2025-08-27 11:53:32','2025-08-27 11:53:32'),(4,'Rajesh Prasad Shahi','testimonials/01K3P9TJ0BEK5FKMC6980FEDEM.jpeg',4.5,'I had to catch a late flight, and CabHire saved the day. The driver arrived within 10 minutes, and the GPS tracking ensured I knew exactly when he’d be there. Affordable rates and reliable service—what more could I ask for?',1,'2025-08-27 11:54:47','2025-08-27 11:54:47'),(5,'Becky Bones','testimonials/01K3P9W9JH30YFW5RC8JKDJ5E2.avif',4,'I was hesitant to try a new app, but CabHire exceeded my expectations. The interface is simple, and I love how I can choose between different vehicle types. The driver was professional, and the ride was comfortable—definitely using it again!',1,'2025-08-27 11:55:44','2025-08-27 11:55:44');
/*!40000 ALTER TABLE `testimonials` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `role` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'passenger',
  `profile_picture` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `two_factor_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `two_factor_expires_at` datetime DEFAULT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Sudesh Subedi','sudesh@gmail.com',NULL,'passenger','profile_pictures/68af02d2533fc2.81814471.jpeg','2025-08-27 07:18:20','$2y$12$Ch9oOK3fHBa/wtACfVjBWuuYcXqSI0Y78Iw.NEl49sqDkozAtMQai',NULL,NULL,NULL,'2025-08-27 07:16:48','2025-08-27 07:21:26'),(2,'Amrita Singh','amrita@gmail.com',NULL,'passenger','profile_pictures/68af03abbbd304.13358464.jpeg','2025-08-27 07:24:41','$2y$12$QaUtywP6.Kx4ojVn/n4W1.QwzQTc5AmvYV34yKBu5V6uTZHmXYoO6',NULL,NULL,NULL,'2025-08-27 07:24:16','2025-08-27 07:25:03'),(3,'John Doe','john@gmail.com',NULL,'passenger','profile_pictures/68af087436a353.93240167.avif',NULL,'$2y$12$Gwnlkvqz1OAujCOy7jzWh.OpanBBMEB4D/o11w9ew.Y5DEjq.cOdu','174569','2025-08-27 13:36:46','wKEooQntgLgMRJ6LX5RLOFBqymFiJM8nlthgIgzj7eE6m8vHJGRhMGE2ICgj','2025-08-27 07:41:46','2025-08-27 07:45:28'),(4,'Sudam Shrestha','sudam@gmail.com',NULL,'passenger','profile_pictures/68af0966552277.53590743.avif','2025-08-27 07:48:37','$2y$12$/NTbiX1Q8FNwcLOASf9bUOBNMfmy9AcGFY511F1MJf4gZY4xO.uLa',NULL,NULL,'VyTD8eRmhhB9axAO1u5YHkp52M7tXNTuT91tBoIgX27SMpIbqEDUubrj9a9H','2025-08-27 07:48:12','2025-08-27 07:58:14'),(5,'Sajal Shrestha','sajal@gmail.com',NULL,'passenger','profile_pictures/68af2f0707e514.46432468.jpeg','2025-08-27 08:03:42','$2y$12$RKfbx7qNKtzrEjLNx2cwxuo41/aIKJOBhkvG7ngGFJt4ase5hEtsK',NULL,NULL,NULL,'2025-08-27 08:03:12','2025-08-27 10:30:03');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicle_reviews`
--

DROP TABLE IF EXISTS `vehicle_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint unsigned DEFAULT NULL,
  `passenger_id` bigint unsigned DEFAULT NULL,
  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rating` double NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `vehicle_reviews_vehicle_id_foreign` (`vehicle_id`),
  KEY `vehicle_reviews_passenger_id_foreign` (`passenger_id`),
  CONSTRAINT `vehicle_reviews_passenger_id_foreign` FOREIGN KEY (`passenger_id`) REFERENCES `passengers` (`id`) ON DELETE CASCADE,
  CONSTRAINT `vehicle_reviews_vehicle_id_foreign` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=35 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle_reviews`
--

LOCK TABLES `vehicle_reviews` WRITE;
/*!40000 ALTER TABLE `vehicle_reviews` DISABLE KEYS */;
INSERT INTO `vehicle_reviews` VALUES (1,8,2,'The car was spotless and smelled fresh — great first impression',4,1,'2025-08-27 10:22:22','2025-08-27 10:22:22'),(2,8,3,'Very spacious interior, perfect for a family of five.',4,1,'2025-08-27 10:22:39','2025-08-27 10:22:39'),(3,8,5,'The AC worked perfectly throughout the journey, even in peak heat.',4,1,'2025-08-27 10:23:01','2025-08-27 10:23:01'),(4,8,4,'A bit of wear and tear on the seats, but otherwise well maintained.',4,1,'2025-08-27 10:23:32','2025-08-27 11:06:54'),(5,8,1,'Smooth suspension made the ride feel luxurious.',3.5,1,'2025-08-27 10:23:47','2025-08-27 10:23:47'),(6,7,2,'Vehicle looked exactly like the pictures — no surprises.',4,1,'2025-08-27 10:24:15','2025-08-27 10:24:15'),(7,7,3,'The backseat legroom was amazing, even for tall passengers.',4,1,'2025-08-27 10:24:35','2025-08-27 11:06:56'),(8,7,5,'Everything functioned well, from the indicators to the stereo.',4,0,'2025-08-27 10:25:23','2025-08-27 10:25:23'),(9,7,4,'Loved the sunroof and tinted windows!',4,1,'2025-08-27 10:25:43','2025-08-27 10:25:43'),(10,7,1,'Vehicle felt a bit underpowered on inclines, but manageable.',4,1,'2025-08-27 10:26:08','2025-08-27 11:06:55'),(11,6,2,'Car was sanitized and felt safe during the pandemic.',4,1,'2025-08-27 10:26:27','2025-08-27 10:26:27'),(12,6,5,'A comfortable ride for long distances — barely felt the hours go by.',4,1,'2025-08-27 10:27:04','2025-08-27 10:27:04'),(13,6,4,'Tyres were slightly worn out, but it didn’t affect the ride much',4,1,'2025-08-27 10:27:25','2025-08-27 10:27:25'),(14,6,1,'Interior lighting and dashboard controls were impressive',3.5,1,'2025-08-27 10:27:52','2025-08-27 10:27:52'),(15,6,3,'Loved the fuel efficiency of the car.',4,1,'2025-08-27 10:58:34','2025-08-27 10:58:34'),(16,5,2,'Good trunk space, easily fit all our luggage.',3.5,1,'2025-08-27 10:59:04','2025-08-27 11:07:01'),(17,5,3,'A bit noisy at higher speeds, but otherwise okay.',4,1,'2025-08-27 10:59:26','2025-08-27 10:59:26'),(18,5,5,'Seats were plush and reclining — very relaxing',4,1,'2025-08-27 10:59:43','2025-08-27 10:59:43'),(19,5,4,'The braking system was sharp and responsive.',4,1,'2025-08-27 11:00:00','2025-08-27 11:00:00'),(20,5,1,'Vehicle had all modern amenities — USB ports, charger, aux, etc.',4,1,'2025-08-27 11:00:20','2025-08-27 11:00:20'),(21,4,2,'The car was spotless and smelled great! Very comfortable ride, and the AC worked perfectly throughout the trip',4,1,'2025-08-27 11:01:04','2025-08-27 11:07:07'),(22,4,3,'The vehicle was in good condition and spacious enough for our family. Minor wear on the seats, but overall a great experience.',4,1,'2025-08-27 11:01:13','2025-08-27 11:07:06'),(23,4,5,'Brand new car, smooth drive, and well-maintained. Definitely booking this one again!',4,1,'2025-08-27 11:01:30','2025-08-27 11:01:30'),(24,4,4,'The ride was okay, but the vehicle could use some cleaning. Not a bad option for short trips.',4,1,'2025-08-27 11:01:52','2025-08-27 11:01:52'),(25,4,1,'Highly impressed with the car’s condition. The pictures matched the real vehicle exactly. Great for long drives!',4,1,'2025-08-27 11:02:11','2025-08-27 11:02:11'),(26,3,2,'The car was decent. Seats were comfortable and legroom was enough for 4 people',3.5,1,'2025-08-27 11:02:49','2025-08-27 11:02:49'),(27,3,3,'Impressive vehicle quality. It was cleaned and sanitized before pickup.',5,1,'2025-08-27 11:03:13','2025-08-27 11:03:13'),(28,3,4,'Impressive vehicle quality. It was cleaned and sanitized before pickup.',4,1,'2025-08-27 11:03:48','2025-08-27 11:03:48'),(29,3,1,'Car was okay. Not very spacious, but worked for a quick city ride.',4,1,'2025-08-27 11:04:08','2025-08-27 11:04:08'),(30,1,2,'The best cab I’ve ever booked! AC was excellent and the music system was a plus',4,1,'2025-08-27 11:04:42','2025-08-27 11:04:42'),(31,1,3,'Everything worked fine. Only minor issue: trunk space was a bit small.',4,1,'2025-08-27 11:04:57','2025-08-27 11:04:57'),(32,1,5,'Car was older than expected, but clean. Would recommend for short trips only',4.5,1,'2025-08-27 11:05:33','2025-08-27 11:07:10'),(33,1,4,'Comfortable and spacious, with tinted windows. Perfect for long travel.',4,1,'2025-08-27 11:05:53','2025-08-27 11:05:53'),(34,1,1,'Vehicle was as described. No complaints, and booking was easy.',4,1,'2025-08-27 11:06:15','2025-08-27 11:06:15');
/*!40000 ALTER TABLE `vehicle_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicle_types`
--

DROP TABLE IF EXISTS `vehicle_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `svg_icon` text COLLATE utf8mb4_unicode_ci,
  `estimated_price` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `capacity` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle_types`
--

LOCK TABLES `vehicle_types` WRITE;
/*!40000 ALTER TABLE `vehicle_types` DISABLE KEYS */;
INSERT INTO `vehicle_types` VALUES (1,'Cars',NULL,NULL,NULL,'2025-08-27 02:58:36','2025-08-27 02:58:36'),(2,'Vans',NULL,NULL,NULL,'2025-08-27 04:12:10','2025-08-27 04:12:10');
/*!40000 ALTER TABLE `vehicle_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `car_owner_id` bigint unsigned DEFAULT NULL,
  `vehicle_type_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `slug` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `short_description` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `seat` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `price` double NOT NULL DEFAULT '500',
  `wheel_drive` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fuel_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ac` tinyint(1) NOT NULL DEFAULT '0',
  `bluetooth` tinyint(1) NOT NULL DEFAULT '0',
  `usb` tinyint(1) NOT NULL DEFAULT '0',
  `gps` tinyint(1) NOT NULL DEFAULT '0',
  `power_door_lock` tinyint(1) NOT NULL DEFAULT '0',
  `suv` tinyint(1) NOT NULL DEFAULT '0',
  `location_range` json DEFAULT NULL,
  `rating` double NOT NULL DEFAULT '0',
  `transmission` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `pictures` json NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `tags` json DEFAULT NULL,
  `meta_keywords` json DEFAULT NULL,
  `meta_description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vehicles_slug_unique` (`slug`),
  KEY `vehicles_car_owner_id_foreign` (`car_owner_id`),
  KEY `vehicles_vehicle_type_id_foreign` (`vehicle_type_id`),
  CONSTRAINT `vehicles_car_owner_id_foreign` FOREIGN KEY (`car_owner_id`) REFERENCES `car_owners` (`id`),
  CONSTRAINT `vehicles_vehicle_type_id_foreign` FOREIGN KEY (`vehicle_type_id`) REFERENCES `vehicle_types` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,1,1,'Maruti Suzuki Swift 2024','maruti-suzuki-swift-2024','Amet alias est alias eveniet hic unde est iure ut commodi dolore eligendi','<h1>Maruti Suzuki Swift 2024: A Detailed Overview</h1><p>The Maruti Suzuki Swift 2024 is the latest iteration of the beloved hatchback, known for its sporty design, fuel efficiency, and nimble handling. This model year brings several enhancements, refining the Swift\'s appeal to a wide range of drivers, from first-time car owners to seasoned commuters.</p><h2>Exterior Design</h2><p>The Swift 2024 retains its signature silhouette while incorporating modern design elements. The front fascia features a redesigned grille, now larger and more assertive, flanked by sharper, more angular headlamps. These headlamps often include LED daytime running lights (DRLs) for enhanced visibility and a contemporary aesthetic. The bumper has been sculpted to further accentuate the car\'s sporty character.</p><p>The side profile remains instantly recognizable, with its sloping roofline and well-defined character lines. The C-pillar, typically blacked out, creates a floating roof effect, adding to the car\'s dynamic appearance. New alloy wheel designs are available, ranging in size from 14 to 16 inches, depending on the trim level. Body-colored door handles and ORVMs (Outside Rear View Mirrors) are standard on most variants.</p><p>At the rear, the Swift 2024 sports updated tail lamps, often with LED elements, that provide a distinctive light signature. The rear bumper has also been tweaked, contributing to a more planted and stable look. A rear spoiler is usually available on higher trims, further enhancing the car\'s sporty credentials.</p><h2>Interior Features and Comfort</h2><p>The interior of the Maruti Suzuki Swift 2024 has been designed with both driver and passenger comfort in mind. The dashboard layout is clean and functional, with easy-to-reach controls. The use of high-quality materials adds a touch of sophistication to the cabin.</p><ul><li><strong>Infotainment System:</strong> A touchscreen infotainment system, typically ranging from 7 to 9 inches, is available. This system supports Apple CarPlay and Android Auto, allowing seamless smartphone integration. Navigation, Bluetooth connectivity, and USB ports are standard features.</li><li><strong>Instrumentation:</strong> The instrument cluster features a combination of analog gauges and a digital multi-information display (MID). The MID provides essential information such as fuel consumption, trip data, and vehicle status.</li><li><strong>Seating:</strong> The seats are designed for optimal comfort and support. The driver\'s seat often includes height adjustment, allowing drivers of different sizes to find their ideal driving position. Fabric upholstery is standard, with leather or leatherette options available on higher trims.</li><li><strong>Climate Control:</strong> Automatic climate control is available on higher variants, ensuring a comfortable cabin temperature regardless of the weather conditions.</li><li><strong>Storage:</strong> The Swift 2024 offers ample storage space, including door pockets, a glove compartment, and cupholders. The boot space is sufficient for everyday needs.</li></ul><h2>Engine and Performance</h2><p>The Maruti Suzuki Swift 2024 is typically powered by a refined and fuel-efficient petrol engine. This engine is known for its smooth performance and excellent responsiveness. A 1.2-liter K-series engine is a common choice, known for its balance of power and efficiency.</p><p>The engine is typically offered with a choice of a 5-speed manual transmission or an Automated Manual Transmission (AMT). The AMT offers the convenience of an automatic transmission without compromising fuel efficiency.</p><p>The Swift\'s lightweight construction and well-tuned suspension contribute to its nimble handling and enjoyable driving experience. The car is easy to maneuver in city traffic and feels confident on the open road.</p><h2>Safety Features</h2><p>Safety is a top priority in the Maruti Suzuki Swift 2024. The car is equipped with a comprehensive suite of safety features designed to protect occupants in the event of a collision.</p><ul><li><strong>Airbags:</strong> Dual front airbags are standard, with some variants offering side and curtain airbags.</li><li><strong>ABS with EBD:</strong> Anti-lock Braking System (ABS) with Electronic Brakeforce Distribution (EBD) helps prevent wheel lock-up during braking, enhancing control and stability.</li><li><strong>Rear Parking Sensors:</strong> Rear parking sensors make parking easier and safer, alerting the driver to obstacles behind the vehicle.</li><li><strong>Reverse Camera:</strong> A reverse camera is available on higher trims, providing a clear view of the area behind the car.</li><li><strong>ISOFIX Child Seat Anchors:</strong> ISOFIX child seat anchors make it easy to securely install child seats.</li><li><strong>Electronic Stability Control (ESC):</strong> ESC helps prevent skidding and loss of control, especially in challenging driving conditions (available on select trims).</li><li><strong>Hill Hold Assist:</strong> Hill Hold Assist prevents the car from rolling back on uphill slopes (available on select trims).</li></ul><h2>Fuel Efficiency</h2><p>The Maruti Suzuki Swift 2024 is renowned for its excellent fuel efficiency. The petrol engine is designed to deliver impressive mileage, making it an economical choice for daily commuting and long journeys. Fuel efficiency figures typically range from 22 to 25 kilometers per liter, depending on driving conditions and the chosen transmission.</p><h2>Variants and Pricing</h2><p>The Maruti Suzuki Swift 2024 is available in a range of variants, catering to different budgets and preferences. The base variants offer essential features at an affordable price, while the higher trims add more premium features and equipment. Pricing varies depending on the variant, engine option, and added features. Consult your local Maruti Suzuki dealer for the most up-to-date pricing information.</p><h2>Conclusion</h2><p>The Maruti Suzuki Swift 2024 is a well-rounded hatchback that offers a compelling combination of style, performance, fuel efficiency, and safety. Its sporty design, comfortable interior, and nimble handling make it a popular choice among car buyers. Whether you are looking for a city car or a versatile all-rounder, the Swift 2024 is definitely worth considering.</p>','8',945,'8','diesel',0,0,0,0,0,0,'[\"Kathmandu\", \"Lalitpur\", \"Biratnagar\"]',4,'Manual','[\"vehicles-pictures/01K3NB91QKC3HAEKFYV9WR0CY5.png\", \"vehicles-pictures/01K3NB91QP4393CWCBSBGKBTT2.png\", \"vehicles-pictures/01K3NB91QQHND78E2TKJFPGEW7.png\", \"vehicles-pictures/01K3NB91QSDWFP40S85T63GVP5.png\", \"vehicles-pictures/01K3NB91QTFPRYQH1CACM1VKRQ.png\"]','active','[\"Swift 2024\", \"Maruti Suzuki Swift 2024\"]','[\"Swift 2024\", \"Suzuki 2024\"]','This is suzuki 2024','2025-08-27 03:00:56','2025-08-27 03:00:56'),(2,2,1,'BYD','byd','Autem illum enim nisi exercitation','<p><br></p><h1>BYD Vehicle Overview</h1><p>BYD, a global leader in new energy vehicles and power batteries, is committed to building zero-emission mobility solutions. Our vehicles are designed with sustainability, innovation, and advanced technology at their core, offering a compelling alternative to traditional combustion engine vehicles.</p><h2>Key Features and Technologies</h2><p>BYD vehicles boast a range of cutting-edge features and technologies, including:</p><ul><li><strong>Blade Battery Technology:</strong> Our revolutionary Blade Battery offers enhanced safety, increased energy density, and extended range compared to conventional lithium-ion batteries. Its unique cell-to-pack (CTP) design minimizes wasted space, resulting in higher battery utilization.</li><li><strong>e-Platform 3.0:</strong> This advanced electric vehicle platform integrates the battery, motor, and electronic control systems for optimal performance, efficiency, and reliability. It supports fast charging capabilities and enables intelligent driving functions.</li><li><strong>Autonomous Driving Capabilities:</strong> Select BYD models are equipped with advanced driver-assistance systems (ADAS) that provide features such as adaptive cruise control, lane keeping assist, automatic emergency braking, and blind spot monitoring. These technologies enhance safety and driver convenience.</li><li><strong>Smart Connectivity:</strong> Our vehicles feature intuitive infotainment systems with large touchscreens, smartphone integration (Apple CarPlay and Android Auto), voice control, and over-the-air (OTA) software updates. Stay connected and informed on the go.</li><li><strong>Stylish Design:</strong> BYD vehicles are designed with a modern and aerodynamic aesthetic, combining form and function. The exterior features sleek lines, distinctive lighting signatures, and attention to detail. The interior is crafted with premium materials and ergonomic design for a comfortable and refined driving experience.</li><li><strong>Regenerative Braking System:</strong> The regenerative braking system recovers energy during deceleration, helping to extend the vehicle\'s range and improve efficiency. It converts kinetic energy into electrical energy, which is then stored back into the battery.</li><li><strong>Vehicle-to-Load (V2L) Functionality:</strong> Some BYD models offer V2L functionality, allowing you to use the vehicle\'s battery as a portable power source to charge external devices or appliances. This feature is particularly useful for camping, outdoor activities, or emergency situations.</li></ul><h2>Model Highlights</h2><p>Here are a few examples of vehicles currently offered by BYD (model availability varies by region):</p><ul><li><strong>BYD Atto 3 (Yuan Plus):</strong> A compact electric SUV with a stylish design, spacious interior, and impressive range. It\'s a versatile and practical choice for urban and suburban driving.</li><li><strong>BYD Dolphin:</strong> An all-electric hatchback that offers a comfortable ride, advanced technology, and a competitive price point. Ideal for city commutes and shorter trips.</li><li><strong>BYD Han:</strong> A luxurious electric sedan with a sleek design, powerful performance, and a long driving range. It showcases BYD\'s commitment to innovation and quality.</li><li><strong>BYD Tang:</strong> A spacious and versatile electric SUV with seating for seven passengers. It offers ample cargo space and a comfortable ride, making it a great choice for families.</li></ul><h2>Commitment to Sustainability</h2><p>BYD is committed to reducing its environmental impact throughout the entire lifecycle of its vehicles. From sourcing sustainable materials to implementing energy-efficient manufacturing processes, we are dedicated to creating a more sustainable future.</p><p>Our electric vehicles produce zero tailpipe emissions, helping to improve air quality in cities and reduce greenhouse gas emissions. We are also investing in renewable energy sources and battery recycling technologies to minimize our carbon footprint.</p><h2>Warranty and Support</h2><p>BYD offers a comprehensive warranty on its vehicles and batteries, providing peace of mind to our customers. Our network of authorized service centers provides expert maintenance and repair services. We are committed to providing excellent customer support throughout the ownership experience.</p><p>Contact your local BYD dealer for more information about specific models, features, and pricing in your region.</p>','5',631,'5','diesel',0,0,0,0,0,0,'[\"Kathmandu\", \"Pokhara\", \"Birganj\"]',3.5,'Automatic','[\"vehicles-pictures/01K3NENJDHV8MMWMBV63ZJW8E3.png\", \"vehicles-pictures/01K3NENJDK9H92MY2AGMEQXEWP.png\", \"vehicles-pictures/01K3NENJDMQRRGQXDWGMT2HTDR.png\", \"vehicles-pictures/01K3NENJDN696PWHP6Y34DFM15.png\"]','active','[\"BYD\"]','[\"BYD\"]','This is byd','2025-08-27 03:52:19','2025-08-27 04:00:12'),(3,1,2,'Xpeng X9','xpeng-x9','Dummy text','<p><br></p><h1>Xpeng X9 - A Revolutionary MPV Experience</h1><p>The Xpeng X9 is not just another Multi-Purpose Vehicle (MPV); it\'s a bold statement, a testament to innovative design, cutting-edge technology, and unparalleled comfort. Designed to redefine the MPV segment, the X9 offers a futuristic blend of style, practicality, and performance, catering to the needs of modern families and discerning drivers alike.</p><h2>Exterior Design</h2><p>The exterior of the Xpeng X9 is characterized by its sleek, aerodynamic silhouette and distinctive design cues. Its futuristic aesthetics are sure to turn heads on the road.</p><ul><li><strong>Aerodynamic Profile:</strong> The X9\'s meticulously crafted body minimizes drag, enhancing efficiency and contributing to a quieter cabin experience.</li><li><strong>Signature Light Blade:</strong> A striking horizontal LED light bar stretches across the front fascia, creating a unique and instantly recognizable Xpeng visual signature.</li><li><strong>Split Headlights:</strong> Distinct split headlight design further enhances the vehicle\'s modern and sophisticated appearance.</li><li><strong>Flush Door Handles:</strong> Electrically operated flush door handles maintain a smooth, clean profile and improve aerodynamics.</li><li><strong>Panoramic Sunroof:</strong> A vast panoramic sunroof floods the interior with natural light, creating an open and airy atmosphere.</li><li><strong>Rear Light Bar:</strong> Similar to the front, a full-width LED light bar adorns the rear, providing excellent visibility and a cohesive design language.</li><li><strong>Alloy Wheel Options:</strong> Available in a range of stylish alloy wheel designs to complement the X9\'s overall aesthetic. Size varies depending on the trim level.</li><li><strong>Automatic Power Doors:</strong> Effortless access with automatic sliding rear doors for maximum convenience.</li></ul><h2>Interior Design and Technology</h2><p>Step inside the Xpeng X9, and you\'ll be greeted by a spacious and luxurious interior designed to elevate your driving and passenger experience. Advanced technology seamlessly integrates with premium materials and thoughtful design elements.</p><ul><li><strong>Spacious Cabin:</strong> The X9 offers ample space for passengers and cargo, ensuring comfortable journeys for all.</li><li><strong>Premium Materials:</strong> High-quality materials, including leather, soft-touch surfaces, and brushed metal accents, create a refined and inviting atmosphere.</li><li><strong>Large Central Touchscreen:</strong> A prominent touchscreen display serves as the central command center for the vehicle\'s infotainment system, climate control, and vehicle settings.</li><li><strong>Digital Instrument Cluster:</strong> A crisp and clear digital instrument cluster provides essential driving information at a glance.</li><li><strong>Xpeng\'s Xmart OS:</strong> Powered by Xpeng\'s advanced Xmart OS, the infotainment system offers seamless connectivity, intelligent navigation, and a wide range of apps.</li><li><strong>Advanced Driver-Assistance Systems (ADAS):</strong> The X9 is equipped with a comprehensive suite of ADAS features, including adaptive cruise control, lane departure warning, automatic emergency braking, and blind-spot monitoring.</li><li><strong>High-Performance Audio System:</strong> Enjoy immersive audio quality with a premium sound system, featuring multiple speakers strategically placed throughout the cabin.</li><li><strong>Over-the-Air (OTA) Updates:</strong> Stay up-to-date with the latest features and improvements through convenient over-the-air software updates.</li><li><strong>Comfortable Seating:</strong> Ergonomically designed seats provide excellent support and comfort, even on long journeys. Available with heating, ventilation, and massage functions.</li><li><strong>Flexible Seating Configuration:</strong> Multiple seating configurations allow you to adapt the cabin to your specific needs, whether you\'re carrying passengers or cargo.</li><li><strong>Third-Row Seating:</strong> Comfortable and spacious third-row seating for accommodating larger families.</li></ul><h2>Performance and Powertrain</h2><p>The Xpeng X9 delivers impressive performance and efficiency, thanks to its advanced electric powertrain.</p><ul><li><strong>Electric Powertrain:</strong> Powered by a high-capacity battery pack, the X9 offers a long driving range and zero tailpipe emissions.</li><li><strong>Dual-Motor All-Wheel Drive (AWD):</strong> Available with a dual-motor all-wheel drive system for enhanced traction and performance in all weather conditions.</li><li><strong>Fast Charging Capability:</strong> Support for fast charging allows you to quickly replenish the battery at compatible charging stations.</li><li><strong>Regenerative Braking:</strong> Regenerative braking captures energy during deceleration, extending the driving range.</li><li><strong>Smooth and Silent Ride:</strong> The electric powertrain delivers a smooth and silent driving experience, free from the noise and vibrations of a traditional internal combustion engine.</li><li><strong>Impressive Acceleration:</strong> Experience instant torque and exhilarating acceleration, typical of electric vehicles. Specific 0-60 mph times will vary by configuration.</li></ul><h2>Safety</h2><p>Safety is a top priority for Xpeng, and the X9 is engineered with a comprehensive suite of safety features to protect occupants.</p><ul><li><strong>Robust Body Structure:</strong> The X9\'s body structure is designed to withstand impacts and protect occupants in the event of a collision.</li><li><strong>Multiple Airbags:</strong> Equipped with multiple airbags, including front, side, and curtain airbags, to provide comprehensive protection.</li><li><strong>Advanced Driver-Assistance Systems (ADAS):</strong> As mentioned previously, a comprehensive suite of ADAS features helps prevent accidents and mitigate the severity of collisions.</li><li><strong>Anti-lock Braking System (ABS):</strong> ABS helps prevent wheel lockup during hard braking, maintaining steering control.</li><li><strong>Electronic Stability Control (ESC):</strong> ESC helps prevent skidding and maintains vehicle stability in challenging driving conditions.</li><li><strong>Traction Control System (TCS):</strong> TCS helps prevent wheel spin during acceleration, improving traction and stability.</li></ul><h2>Conclusion</h2><p>The Xpeng X9 is a groundbreaking MPV that combines innovative design, advanced technology, and exceptional comfort. It\'s the perfect choice for families and individuals who demand the best in terms of style, practicality, and performance. Experience the future of mobility with the Xpeng X9.</p>','5',700,'5','diesel',0,0,0,0,0,0,'[\"Kathmandu\", \"Ghorahi\", \"Hetauda\"]',4,'Automatic','[\"vehicles-pictures/01K3NFF74G09WM3B5YJNMKHBE6.webp\", \"vehicles-pictures/01K3NFF74JNP131DGZX1HPK3P7.webp\", \"vehicles-pictures/01K3NFF74MX072DQM7C0700ESK.webp\", \"vehicles-pictures/01K3NFF74PPBWMVN2YCMQVTFXC.webp\"]','active','[\"Xpeng X9\"]','[\"Xpeng X9\"]','This is Xpeng X9','2025-08-27 04:14:12','2025-08-27 04:14:12'),(4,2,1,'Land Cruiser','land-cruiser','Dummy text','<p><br></p><h1>The Legendary Toyota Land Cruiser</h1><p>The Toyota Land Cruiser. A name synonymous with reliability, durability, and go-anywhere capability. For decades, the Land Cruiser has conquered the harshest terrains and explored the most remote corners of the globe, earning a reputation as one of the world\'s most trusted and capable SUVs. This description delves into the key aspects that make the Land Cruiser a true icon.</p><h2>Overview</h2><p>The Land Cruiser is a full-size SUV built for adventure. It prioritizes off-road performance without compromising on-road comfort and refinement. It\'s designed to transport passengers and cargo safely and securely, no matter the conditions. Whether you\'re navigating rocky trails, traversing sandy deserts, or simply cruising through city streets, the Land Cruiser offers a commanding presence and unwavering confidence.</p><h2>Exterior</h2><p>The Land Cruiser\'s exterior design is a testament to its rugged character. Its bold and imposing stance commands attention, while its practical features ensure optimal functionality. Key exterior highlights include:</p><ul><li><strong>Robust Body-on-Frame Construction:</strong> The foundation of the Land Cruiser\'s strength is its body-on-frame construction, providing exceptional durability and torsional rigidity, crucial for handling challenging off-road conditions.</li><li><strong>Muscular Styling:</strong> A prominent grille, squared-off fenders, and a high hood line contribute to the Land Cruiser\'s powerful and purposeful appearance.</li><li><strong>LED Lighting:</strong> Modern LED headlights, taillights, and daytime running lights provide excellent visibility and enhance the vehicle\'s overall aesthetic.</li><li><strong>Functional Design:</strong> Practical features like skid plates, tow hooks, and available roof racks demonstrate the Land Cruiser\'s focus on utility and adventure readiness.</li><li><strong>Wheel Options:</strong> A range of wheel options are available, typically featuring durable alloy wheels designed to withstand the rigors of off-road use.</li></ul><h2>Interior</h2><p>Inside the Land Cruiser, you\'ll find a spacious and well-appointed cabin designed for comfort and convenience. High-quality materials and thoughtful design details create a premium atmosphere. Key interior features include:</p><ul><li><strong>Premium Materials:</strong> Leather upholstery, wood trim, and soft-touch surfaces create a luxurious and inviting environment.</li><li><strong>Spacious Seating:</strong> Three rows of seating provide ample space for up to eight passengers (depending on configuration).</li><li><strong>Comfort Features:</strong> Features like heated and ventilated front seats, multi-zone climate control, and a power moonroof ensure a comfortable ride for all occupants.</li><li><strong>Infotainment System:</strong> A modern infotainment system with a large touchscreen display provides access to navigation, entertainment, and vehicle settings. Connectivity features such as Apple CarPlay and Android Auto are often included.</li><li><strong>Advanced Safety Technologies:</strong> A comprehensive suite of safety features, including adaptive cruise control, lane departure alert, and automatic emergency braking, provides enhanced peace of mind.</li></ul><h2>Performance</h2><p>The Land Cruiser\'s performance is built on a foundation of power and capability. Its robust engine and advanced four-wheel-drive system deliver exceptional off-road performance and confident on-road handling. Key performance features include:</p><ul><li><strong>Powerful Engine:</strong> Typically powered by a potent V8 engine, the Land Cruiser delivers ample horsepower and torque for tackling challenging terrain and towing heavy loads.</li><li><strong>Full-Time Four-Wheel Drive:</strong> A sophisticated full-time four-wheel-drive system provides optimal traction and control in all conditions.</li><li><strong>Off-Road Technologies:</strong> Advanced off-road technologies, such as Crawl Control, Multi-Terrain Select, and a locking rear differential, enhance the Land Cruiser\'s ability to navigate difficult terrain.</li><li><strong>Smooth Transmission:</strong> An automatic transmission provides smooth and responsive gear changes, contributing to a refined driving experience.</li><li><strong>Towing Capability:</strong> The Land Cruiser boasts impressive towing capability, allowing you to haul trailers, boats, and other equipment with ease.</li></ul><h2>Technology</h2><p>The Land Cruiser is equipped with a range of advanced technologies designed to enhance safety, convenience, and entertainment. Key technology features include:</p><ul><li><strong>Infotainment System:</strong> A user-friendly infotainment system with a large touchscreen display, navigation, and smartphone integration.</li><li><strong>Advanced Driver-Assistance Systems (ADAS):</strong> A comprehensive suite of safety features, including adaptive cruise control, lane departure warning, blind-spot monitoring, and rear cross-traffic alert.</li><li><strong>Premium Sound System:</strong> A high-quality sound system delivers immersive audio entertainment.</li><li><strong>Connectivity Features:</strong> Wi-Fi hotspot, USB ports, and wireless charging provide seamless connectivity for all occupants.</li><li><strong>Multi-Terrain Monitor:</strong> Provides visual confirmation of surroundings to aid in off-road maneuvers.</li></ul><h2>Reliability and Durability</h2><p>Perhaps the most compelling reason to choose a Land Cruiser is its legendary reliability and durability. Built to withstand the harshest conditions, the Land Cruiser has earned a reputation for lasting for decades with proper maintenance. Its robust construction and proven mechanical components ensure years of dependable service.</p><h2>Conclusion</h2><p>The Toyota Land Cruiser is more than just an SUV; it\'s a symbol of adventure, reliability, and unwavering capability. Whether you\'re exploring remote wilderness areas or simply navigating the urban jungle, the Land Cruiser offers a unique blend of ruggedness, comfort, and refinement. It\'s a vehicle designed to inspire confidence and empower you to go anywhere, do anything.</p>','7',800,'5','diesel',0,0,0,0,0,0,'[\"Lalitpur\", \"Dhangadhi\", \"Tulsipur\"]',4,'Automatic','[\"vehicles-pictures/01K3NFP3KCKX0M8JJN3Y5H7XRK.png\", \"vehicles-pictures/01K3NFP3KEDF1G06KF56KBKJ9X.png\", \"vehicles-pictures/01K3NFP3KFV1SR1FMPNWJZT42X.png\", \"vehicles-pictures/01K3NFP3KGPY0754H3ZCT4MFDX.png\", \"vehicles-pictures/01K3NFP3KHMB831FGQ0TZYMEQH.png\"]','active','[\"Land Cruiser\"]','[\"Land Cruiser\"]','This is Land Cruiser.','2025-08-27 04:17:58','2025-08-27 04:17:58'),(5,2,2,'BAW Brumby ','baw-brumby','dummy text','<h1>BAW Brumby: A Rugged and Reliable Off-Road Performer</h1><p>The BAW Brumby is a robust and dependable SUV designed for both everyday driving and challenging off-road adventures. Built with a strong chassis and featuring a capable four-wheel-drive system, the Brumby offers exceptional performance and durability. Whether you\'re navigating city streets or exploring rugged terrain, the Brumby is ready to tackle any challenge.</p><h2>Key Features:</h2><ul><li><strong>Engine:</strong> Powered by a reliable 2.0-liter inline-four gasoline engine, the Brumby delivers ample power and torque for confident acceleration and towing capabilities.</li><li><strong>Transmission:</strong> Available with either a smooth-shifting 5-speed manual or a convenient automatic transmission, providing drivers with a choice to suit their preferences.</li><li><strong>Four-Wheel Drive:</strong> A part-time four-wheel-drive system allows drivers to easily switch between two-wheel drive for fuel efficiency and four-wheel drive for enhanced traction in slippery or uneven conditions.</li><li><strong>Suspension:</strong> Equipped with a rugged suspension system featuring independent front suspension and a solid rear axle, the Brumby provides a comfortable ride on paved roads while maintaining excellent off-road capability.</li><li><strong>Exterior:</strong> The Brumby boasts a classic SUV design with a high stance, bold grille, and robust body lines. Standard features include alloy wheels, roof rails, and fog lights.</li><li><strong>Interior:</strong> The spacious and functional interior offers comfortable seating for up to five passengers. Features include air conditioning, power windows, power mirrors, and a user-friendly infotainment system.</li><li><strong>Safety:</strong> Equipped with essential safety features such as anti-lock brakes (ABS), electronic brakeforce distribution (EBD), and dual front airbags.</li><li><strong>Durability:</strong> Built with high-quality materials and designed for longevity, the Brumby is engineered to withstand the rigors of daily use and demanding off-road conditions.</li></ul><h2>Detailed Specifications:</h2><p><strong>Engine:</strong> 2.0L Inline-Four Gasoline</p><p><strong>Horsepower:</strong> Approximately 134 hp</p><p><strong>Torque:</strong> Approximately 136 lb-ft</p><p><strong>Transmission:</strong> 5-Speed Manual or Automatic</p><p><strong>Drive Type:</strong> Part-Time Four-Wheel Drive</p><p><strong>Fuel Economy:</strong> (Estimated) City: 18 MPG, Highway: 22 MPG (depending on driving conditions and transmission)</p><p><strong>Seating Capacity:</strong> 5</p><p><strong>Cargo Volume:</strong> (Rear seats up) Approximately 25 cubic feet</p><p><strong>Ground Clearance:</strong> Approximately 8 inches</p><p><strong>Wheelbase:</strong> Approximately 104 inches</p><h2>Trim Levels:</h2><ul><li><strong>Base:</strong> Standard features include air conditioning, power windows, power mirrors, AM/FM radio, and cloth upholstery.</li><li><strong>Premium:</strong> Adds features such as alloy wheels, fog lights, upgraded audio system, and enhanced interior trim.</li></ul><h2>Why Choose the BAW Brumby?</h2><p>The BAW Brumby offers a compelling combination of rugged capability, affordability, and reliability. It\'s an excellent choice for drivers who need a versatile vehicle that can handle both daily commutes and weekend adventures. With its robust construction, capable four-wheel-drive system, and spacious interior, the Brumby is ready to take you wherever you need to go.</p><p><strong>Please note:</strong> Specifications and features may vary depending on model year and market. Contact your local BAW dealer for the most up-to-date information.</p>','7',950,'5','diesel',0,0,0,0,0,0,'[\"Birtamod\", \"Itahari\", \"Tulsipur\"]',4,'Manual','[\"vehicles-pictures/01K3NG21DM9PEDK16K9K10Y81X.webp\", \"vehicles-pictures/01K3NG21DPZJJK1993TTDBD6TK.webp\", \"vehicles-pictures/01K3NG21DQQ631KM94C4QNV8N8.webp\", \"vehicles-pictures/01K3NG21DRXSNMJ8GARZ104ER3.webp\", \"vehicles-pictures/01K3NG21DRXSNMJ8GARZ104ER4.webp\"]','active','[\"BAW Brumby\"]','[\"BAW Brumby\"]','This is BAW Brumby.','2025-08-27 04:24:29','2025-08-27 04:24:29'),(6,3,1,'Creta','creta','Eaque dicta delectus sed accusantium quis pariatur Et maiores est et omnis odit ipsum atque magna reprehenderit optio adipisicing','<h1>Hyundai Creta - A Detailed Look</h1><p>The Hyundai Creta is a popular subcompact crossover SUV known for its stylish design, comfortable interior, and feature-rich offerings. It strikes a balance between affordability and premium features, making it a compelling choice in its segment. This detailed description provides an in-depth look at various aspects of the Creta.</p><h2>Exterior Design</h2><p>The Creta boasts a bold and modern exterior design, characterized by Hyundai\'s signature cascading grille. The split headlight design with LED daytime running lights (DRLs) gives it a distinctive and aggressive front fascia. The sharp character lines along the body contribute to its dynamic stance. At the rear, the connected LED taillights and sculpted tailgate enhance its visual appeal.</p><ul><li><strong>Front Grille:</strong> The prominent cascading grille is the focal point, available in chrome or dark chrome finish depending on the trim level.</li><li><strong>Headlights:</strong> Split headlight design with projector headlamps or LED headlamps, depending on the variant. LED DRLs are standard on most trims.</li><li><strong>Fog Lamps:</strong> Available fog lamps integrated into the front bumper provide enhanced visibility in adverse weather conditions.</li><li><strong>Wheels:</strong> Alloy wheels ranging from 16-inch to 17-inch sizes, with varying designs depending on the trim level.</li><li><strong>Rear Design:</strong> Connected LED taillights create a wide and modern look. A rear spoiler adds a sporty touch.</li><li><strong>Sunroof:</strong> A panoramic sunroof is available on higher trims, offering an open and airy feel to the cabin.</li><li><strong>Roof Rails:</strong> Functional roof rails enhance the SUV\'s practicality and allow for carrying luggage on the roof.</li></ul><h2>Interior Design and Features</h2><p>The Creta\'s interior offers a comfortable and well-designed cabin. The dashboard layout is user-friendly, and the materials used are of good quality for its segment. Depending on the trim level, the Creta can be equipped with a variety of features that enhance convenience and comfort.</p><ul><li><strong>Infotainment System:</strong> A touchscreen infotainment system (typically 8-inch or 10.25-inch) with Apple CarPlay and Android Auto connectivity. Navigation is available on higher trims.</li><li><strong>Instrument Cluster:</strong> A semi-digital or fully digital instrument cluster displays essential vehicle information.</li><li><strong>Steering Wheel:</strong> Multifunction steering wheel with controls for audio, phone, and cruise control.</li><li><strong>Climate Control:</strong> Automatic climate control is available, offering precise temperature control. Rear AC vents enhance comfort for rear passengers.</li><li><strong>Seats:</strong> Comfortable and supportive seats with adjustable headrests. Leather upholstery is available on higher trims. Ventilated front seats are also offered on select models.</li><li><strong>Connectivity:</strong> Hyundai\'s BlueLink connected car technology provides features like remote engine start, vehicle tracking, and geofencing.</li><li><strong>Safety Features:</strong> Multiple airbags, ABS with EBD, electronic stability control (ESC), hill start assist control (HAC), and rear parking sensors are standard safety features. Higher trims may include features like a rearview camera and advanced driver-assistance systems (ADAS).</li><li><strong>Other Features:</strong> Wireless phone charging, ambient lighting, and a premium sound system are available on select trims.</li></ul><h2>Engine and Performance</h2><p>The Creta is typically offered with a choice of petrol and diesel engines, depending on the market. These engines provide a good balance of performance and fuel efficiency.</p><ul><li><strong>Petrol Engine:</strong> Typically a 1.5-liter naturally aspirated petrol engine producing around 115 horsepower. A turbocharged petrol engine (e.g., 1.4-liter or 1.5-liter) may also be available on higher trims, offering more power and performance.</li><li><strong>Diesel Engine:</strong> Typically a 1.5-liter diesel engine producing around 115 horsepower. Known for its fuel efficiency and torque.</li><li><strong>Transmission:</strong> Manual and automatic transmission options are available. The automatic transmission may be a torque converter, a CVT, or a dual-clutch transmission (DCT) depending on the engine and trim level.</li><li><strong>Driving Modes:</strong> Some models offer driving modes (e.g., Eco, Comfort, Sport) that adjust engine and transmission settings for different driving conditions.</li><li><strong>Fuel Efficiency:</strong> Fuel efficiency varies depending on the engine and transmission but is generally competitive within its segment.</li></ul><h2>Safety</h2><p>Hyundai prioritizes safety in the Creta, equipping it with a comprehensive suite of safety features. The specific features may vary depending on the trim level and market.</p><ul><li><strong>Airbags:</strong> Multiple airbags, including front, side, and curtain airbags, provide protection for occupants in the event of a collision.</li><li><strong>ABS with EBD:</strong> Anti-lock Braking System (ABS) prevents wheel lockup during braking, while Electronic Brakeforce Distribution (EBD) optimizes braking force distribution between the front and rear wheels.</li><li><strong>Electronic Stability Control (ESC):</strong> Helps maintain stability and control during cornering and emergency maneuvers.</li><li><strong>Hill Start Assist Control (HAC):</strong> Prevents the vehicle from rolling backward when starting on an incline.</li><li><strong>Rear Parking Sensors:</strong> Assist with parking by providing audible alerts when approaching obstacles.</li><li><strong>Rearview Camera:</strong> Provides a clear view of the area behind the vehicle, making parking and maneuvering easier.</li><li><strong>Advanced Driver-Assistance Systems (ADAS):</strong> Some trims may include ADAS features such as adaptive cruise control, lane departure warning, lane keeping assist, and automatic emergency braking.</li></ul><h2>Overall Impression</h2><p>The Hyundai Creta is a well-rounded subcompact crossover SUV that offers a stylish design, a comfortable interior, and a good range of features. It is a popular choice for buyers looking for a versatile and affordable vehicle. However, it is important to consider individual needs and preferences when making a purchase decision and to compare the Creta with other vehicles in its segment.</p>','64',600,'38','diesel',0,0,0,0,0,0,'[\"Birendranagar\", \"Barahachhetra\", \"Lahan\"]',44,'Manual','[\"vehicles-pictures/01K3NG83WN8W91SZ2QHVWG22X6.png\", \"vehicles-pictures/01K3NG83WQ0H5S8A84AS45GS1R.png\", \"vehicles-pictures/01K3NG83WRX6315EM6DEMW1B1R.png\", \"vehicles-pictures/01K3NG83WS8YRB93TX9CY4FGGH.png\", \"vehicles-pictures/01K3NG83WTVXM59P73F2BT3ZHH.png\"]','active','[\"Creta\"]','[\"Creta\"]','This is Creta.','2025-08-27 04:27:48','2025-08-27 04:27:48'),(7,NULL,2,'Maxus MIFA 9','maxus-mifa-9','This is dummy text','<h1>Maxus MIFA 9: The Ultimate Luxury Electric MPV</h1><p>The Maxus MIFA 9 is a revolutionary electric MPV designed to redefine family travel and executive transportation. With its spacious interior, cutting-edge technology, and commitment to sustainability, the MIFA 9 offers a premium and eco-conscious driving experience unlike any other.</p><h2>Exterior Design</h2><p>The MIFA 9 boasts a striking and aerodynamic exterior design. Its bold front grille, sleek LED headlights, and sculpted lines create a commanding presence on the road. The floating roof design and integrated rear spoiler add a touch of sophistication and sportiness. The vehicle is available in a range of vibrant colors, allowing you to personalize your MIFA 9 to reflect your individual style.</p><ul><li><strong>Headlights:</strong> Full LED with automatic high beam and daytime running lights</li><li><strong>Wheels:</strong> Alloy wheels ranging from 19 to 20 inches depending on the trim level</li><li><strong>Mirrors:</strong> Electrically adjustable, heated, and folding side mirrors with integrated turn signals</li><li><strong>Doors:</strong> Power sliding doors on both sides for easy access</li><li><strong>Tailgate:</strong> Power tailgate with hands-free operation</li></ul><h2>Interior Comfort and Space</h2><p>Step inside the MIFA 9 and experience a world of unparalleled comfort and luxury. The spacious cabin comfortably accommodates up to seven passengers with ample legroom and headroom for everyone. Premium materials, including leather upholstery and soft-touch surfaces, create a refined and inviting atmosphere.</p><ul><li><strong>Seating:</strong> Three rows of seats, with adjustable captain\'s chairs in the second row</li><li><strong>Upholstery:</strong> Premium leather upholstery in various color options</li><li><strong>Climate Control:</strong> Tri-zone automatic climate control with rear vents</li><li><strong>Infotainment:</strong> 12.3-inch touchscreen infotainment system with navigation, Apple CarPlay, and Android Auto</li><li><strong>Sound System:</strong> Premium sound system with multiple speakers</li><li><strong>Lighting:</strong> Ambient lighting with customizable colors</li><li><strong>Sunroof:</strong> Panoramic sunroof with electric sunshade</li></ul><h2>Technology and Safety Features</h2><p>The MIFA 9 is packed with advanced technology features designed to enhance your driving experience and keep you and your passengers safe. From driver-assistance systems to smart connectivity, the MIFA 9 offers a comprehensive suite of cutting-edge technology.</p><ul><li><strong>Driver-Assistance Systems:</strong> Adaptive cruise control, lane departure warning, lane keeping assist, blind spot monitoring, rear cross-traffic alert, automatic emergency braking</li><li><strong>Parking Assistance:</strong> 360-degree camera system, parking sensors front and rear</li><li><strong>Connectivity:</strong> Over-the-air software updates, smartphone app integration, wireless charging</li><li><strong>Safety:</strong> Multiple airbags, electronic stability control, traction control, anti-lock braking system</li></ul><h2>Performance and Range</h2><p>The MIFA 9 is powered by a fully electric drivetrain, providing instant torque and smooth acceleration. Its long-range battery allows for extended journeys without the need for frequent charging. The MIFA 9 offers a quiet and efficient driving experience, making it the perfect choice for environmentally conscious drivers.</p><ul><li><strong>Motor:</strong> Single or dual electric motor options available</li><li><strong>Battery:</strong> High-capacity lithium-ion battery pack</li><li><strong>Range:</strong> Up to 400 km (WLTP cycle) depending on the model and driving conditions</li><li><strong>Charging:</strong> DC fast charging capability (e.g., CCS), AC charging capability (e.g., Type 2)</li><li><strong>Driving Modes:</strong> Multiple driving modes to optimize performance and efficiency</li></ul><h2>Trim Levels and Options</h2><p>The Maxus MIFA 9 is available in various trim levels, each offering a unique combination of features and options. From the base model to the top-of-the-line variant, there is a MIFA 9 to suit every need and budget. Customizable options allow you to further personalize your MIFA 9 to your exact specifications.</p><p>Contact your local Maxus dealer for more information on trim levels, options, and pricing.</p>','4',900,'4','diesel',0,0,0,0,0,0,'[\"Pokhara\", \"Bharatpur\", \"Butwal\"]',4,'Automatic','[\"vehicles-pictures/01K3NGHH3XGSDQ2B2QMYM7YAVB.webp\", \"vehicles-pictures/01K3NGHH3ZNZ931MWJYX5QQ4N6.webp\", \"vehicles-pictures/01K3NGHH4068NKWAGS5GAB68J7.webp\", \"vehicles-pictures/01K3NGHH415DDGP7J8JV4RX7V6.webp\", \"vehicles-pictures/01K3NGHH42753TM4KV9NX376HM.webp\"]','active','[\"Maxus MIFA 9\"]','[\"Maxus MIFA 9\"]','This is Maxus MIFA 9','2025-08-27 04:32:57','2025-08-27 04:32:57'),(8,3,1,'Scorpio','scorpio','dummy text here','<h1>The Scorpio: Detailed Vehicle Description</h1><p>The Scorpio is a robust and versatile SUV, known for its commanding presence, rugged build, and reliable performance. It is designed to handle diverse terrains, from smooth city roads to challenging off-road trails, making it a popular choice for both urban commuters and adventure enthusiasts.</p><h2>Exterior Features</h2><p>The exterior of the Scorpio is characterized by its bold and muscular design. Key features include:</p><ul><li><strong>Dominating Front Grille:</strong> A prominent grille with a distinctive design, often featuring chrome accents, adds to the Scorpio\'s imposing look.</li><li><strong>Projector Headlamps:</strong> Equipped with projector headlamps for enhanced visibility during nighttime driving, improving safety and offering a modern aesthetic.</li><li><strong>LED Daytime Running Lights (DRLs):</strong> Integrated LED DRLs not only enhance the vehicle\'s visual appeal but also improve its visibility to other road users.</li><li><strong>Stylish Alloy Wheels:</strong> Available in various designs and sizes, the alloy wheels complement the Scorpio\'s rugged character and provide a touch of sophistication.</li><li><strong>Muscular Wheel Arches:</strong> Flared wheel arches accentuate the vehicle\'s robust stance and provide ample space for larger tires, enhancing off-road capability.</li><li><strong>Side Cladding:</strong> Protective side cladding helps to prevent scratches and damage from debris, making the Scorpio ideal for challenging environments.</li><li><strong>Rear Spoiler:</strong> A rear spoiler adds a sporty touch to the vehicle\'s profile while also improving aerodynamics.</li><li><strong>High Ground Clearance:</strong> The Scorpio boasts a high ground clearance, allowing it to easily navigate rough terrain and obstacles.</li><li><strong>Roof Rails:</strong> Functional roof rails provide additional storage options for carrying luggage, sporting equipment, or other cargo.</li></ul><h2>Interior Features</h2><p>The interior of the Scorpio is designed for comfort, practicality, and convenience. Notable features include:</p><ul><li><strong>Spacious Cabin:</strong> The Scorpio offers a spacious and comfortable cabin, providing ample legroom and headroom for both front and rear passengers.</li><li><strong>Comfortable Seating:</strong> Ergonomically designed seats provide excellent support and comfort, even on long journeys.</li><li><strong>Adjustable Seats:</strong> Driver seat height adjustability and lumbar support ensure a comfortable driving position for various body types.</li><li><strong>Air Conditioning:</strong> A powerful air conditioning system keeps the cabin cool and comfortable in hot weather conditions. Automatic climate control is often available on higher trims.</li><li><strong>Infotainment System:</strong> An integrated infotainment system with a touchscreen display provides access to navigation, music, and other features. Smartphone connectivity via Android Auto and Apple CarPlay is often supported.</li><li><strong>Steering-Mounted Controls:</strong> Steering-mounted controls allow the driver to easily manage audio, phone calls, and cruise control without taking their hands off the wheel.</li><li><strong>Power Windows and Mirrors:</strong> Power windows and mirrors provide added convenience for the driver and passengers.</li><li><strong>Central Locking:</strong> Central locking with remote keyless entry ensures the vehicle\'s security.</li><li><strong>Ample Storage Space:</strong> Numerous storage compartments, including door pockets, glove box, and center console storage, provide ample space for storing personal belongings.</li></ul><h2>Performance and Handling</h2><p>The Scorpio is known for its reliable performance and capable handling. Key aspects include:</p><ul><li><strong>Powerful Engine:</strong> Typically powered by a diesel engine, the Scorpio delivers strong torque and impressive fuel efficiency.</li><li><strong>Manual and Automatic Transmissions:</strong> Available with both manual and automatic transmissions, offering a choice for different driving preferences.</li><li><strong>Rear-Wheel Drive or Four-Wheel Drive:</strong> Depending on the model, the Scorpio is available with either rear-wheel drive or four-wheel drive, with the latter providing enhanced off-road capability.</li><li><strong>Suspension System:</strong> A robust suspension system provides a comfortable ride and helps to absorb bumps and uneven surfaces.</li><li><strong>Braking System:</strong> Equipped with disc brakes in the front and drum brakes in the rear (or disc brakes on all four wheels in some models), the Scorpio provides reliable stopping power.</li><li><strong>Power Steering:</strong> Power steering ensures easy maneuverability, especially at low speeds.</li></ul><h2>Safety Features</h2><p>Safety is a priority in the Scorpio\'s design. Standard and available safety features include:</p><ul><li><strong>Anti-lock Braking System (ABS):</strong> ABS prevents the wheels from locking up during emergency braking, allowing the driver to maintain control of the vehicle.</li><li><strong>Electronic Brake-force Distribution (EBD):</strong> EBD distributes braking force between the front and rear wheels to optimize braking performance.</li><li><strong>Dual Front Airbags:</strong> Dual front airbags provide protection for the driver and front passenger in the event of a collision.</li><li><strong>Rear Parking Sensors:</strong> Rear parking sensors assist the driver when reversing, helping to avoid obstacles.</li><li><strong>Reverse Camera:</strong> A reverse camera provides a clear view of the area behind the vehicle, further enhancing safety when parking or maneuvering.</li><li><strong>Central Locking with Speed Sensing Door Locks:</strong> Doors automatically lock when the vehicle reaches a certain speed.</li><li><strong>Engine Immobilizer:</strong> An engine immobilizer prevents the vehicle from being started without the correct key, deterring theft.</li></ul><h2>Conclusion</h2><p>The Scorpio remains a compelling choice for those seeking a rugged, reliable, and versatile SUV. Its combination of bold styling, comfortable interior, capable performance, and essential safety features makes it a popular option in its segment.</p>','5',1000,'6','diesel',0,0,0,0,0,0,'[\"Budhanilkantha\", \"Kalaiya\", \"Dharan\"]',4.5,'Automatic','[\"vehicles-pictures/01K3NGQEBZQMRN5KFV327657MW.png\", \"vehicles-pictures/01K3NGQEC13RABPFY9VSMS60DZ.png\", \"vehicles-pictures/01K3NGQEC21NK9HJ8PP8TJS681.png\", \"vehicles-pictures/01K3NGQEC3SJACMEWX6BANE4N5.png\", \"vehicles-pictures/01K3NGQEC4XVJ7AD1CF31E8TY3.png\"]','active','[\"Scorpio\"]','[\"Scorpio\"]','This is Scorpio','2025-08-27 04:36:10','2025-08-27 04:36:10');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `why_us_services`
--

DROP TABLE IF EXISTS `why_us_services`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `why_us_services` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `home_page_id` bigint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `svg` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `why_us_services_home_page_id_foreign` (`home_page_id`),
  CONSTRAINT `why_us_services_home_page_id_foreign` FOREIGN KEY (`home_page_id`) REFERENCES `home_pages` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `why_us_services`
--

LOCK TABLES `why_us_services` WRITE;
/*!40000 ALTER TABLE `why_us_services` DISABLE KEYS */;
INSERT INTO `why_us_services` VALUES (1,1,'24 Hour Support','We are dedicated to providing you with the best service, \nwhere customer satisfaction is our top priority.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><path fill=\"currentColor\" d=\"M6.62 10.79c1.44 2.83 3.76 5.14 6.59 6.59l2.2-2.2c.27-.27.67-.36 1.02-.24c1.12.37 2.33.57 3.57.57c.55 0 1 .45 1 1V20c0 .55-.45 1-1 1c-9.39 0-17-7.61-17-17c0-.55.45-1 1-1h3.5c.55 0 1 .45 1 1c0 1.25.2 2.45.57 3.57c.11.35.03.74-.25 1.02z\"/></svg>','2025-08-27 01:47:56','2025-08-27 01:47:56'),(2,1,'Affordable Fares','We are dedicated to providing you with the best service, \nwhere customer satisfaction is our top priority.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"16\" height=\"16\" viewBox=\"0 0 16 16\"><path fill=\"currentColor\" d=\"M14.75 2.5H1.25A1.25 1.25 0 0 0 0 3.75v8.5a1.25 1.25 0 0 0 1.25 1.25h13.5A1.25 1.25 0 0 0 16 12.25v-8.5a1.25 1.25 0 0 0-1.25-1.25M1.25 3.75h2a1.86 1.86 0 0 1-2 1.75zm0 8.5V10.5a1.86 1.86 0 0 1 2 1.75zm13.5 0H12.8a1.86 1.86 0 0 1 1.95-1.75zm0-3a3.1 3.1 0 0 0-3.2 3h-7.1a3.1 3.1 0 0 0-3.2-3v-2.5a3.1 3.1 0 0 0 3.2-3h7.1a3.1 3.1 0 0 0 3.2 3zm0-3.75a1.86 1.86 0 0 1-1.95-1.75h1.95z\"/><path fill=\"currentColor\" d=\"M8 5a3.1 3.1 0 0 0-3.2 3A3.1 3.1 0 0 0 8 11a3.1 3.1 0 0 0 3.2-3A3.1 3.1 0 0 0 8 5m0 4.75A1.86 1.86 0 0 1 6.05 8A1.86 1.86 0 0 1 8 6.25A1.86 1.86 0 0 1 10 8a1.86 1.86 0 0 1-2 1.75\"/></svg>','2025-08-27 01:47:56','2025-08-27 01:47:56'),(3,1,'Verified Drivers','We are dedicated to providing you with the best service, \nwhere customer satisfaction is our top priority.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"48\" height=\"48\" viewBox=\"0 0 48 48\"><path fill=\"currentColor\" fill-rule=\"evenodd\" d=\"M15 9.5c0-.437 4.516-3.5 9-3.5s9 3.063 9 3.5c0 1.56-.166 2.484-.306 2.987c-.093.33-.402.513-.745.513H16.051c-.343 0-.652-.183-.745-.513C15.166 11.984 15 11.06 15 9.5m7.5-.5a1 1 0 1 0 0 2h3a1 1 0 0 0 0-2zm-6.462 10.218c-3.33-1.03-2.49-2.87-1.22-4.218H33.46c1.016 1.298 1.561 3.049-1.51 4.097q.05.445.05.903a8 8 0 1 1-15.962-.782m7.69.782c2.642 0 4.69-.14 6.26-.384q.012.19.012.384a6 6 0 1 1-11.992-.315c1.463.202 3.338.315 5.72.315m8.689 14.6A9.99 9.99 0 0 0 24 30a9.99 9.99 0 0 0-8.42 4.602a2.5 2.5 0 0 0-1.447-1.05l-1.932-.517a2.5 2.5 0 0 0-3.062 1.767L8.363 37.7a2.5 2.5 0 0 0 1.768 3.062l1.931.518A2.5 2.5 0 0 0 14 41.006A1 1 0 0 0 16 41v-1q0-.572.078-1.123l5.204 1.395a3 3 0 0 0 5.436 0l5.204-1.395q.077.551.078 1.123v1a1 1 0 0 0 2 .01c.56.336 1.252.453 1.933.27l1.932-.517a2.5 2.5 0 0 0 1.768-3.062l-.777-2.898a2.5 2.5 0 0 0-3.062-1.767l-1.932.517a2.5 2.5 0 0 0-1.445 1.046m-15.814 2.347A8.01 8.01 0 0 1 23 32.062v4.109a3 3 0 0 0-1.88 1.987zm14.794 0A8.01 8.01 0 0 0 25 32.062v4.109c.904.32 1.61 1.06 1.88 1.987zM24 40a1 1 0 1 0 0-2a1 1 0 0 0 0 2\" clip-rule=\"evenodd\"/></svg>','2025-08-27 01:47:56','2025-08-27 01:47:56'),(4,1,'Free Cancellation','We are dedicated to providing you with the best service, \nwhere customer satisfaction is our top priority.','<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"24\" height=\"24\" viewBox=\"0 0 24 24\"><path fill=\"currentColor\" d=\"M20 6.91L17.09 4L12 9.09L6.91 4L4 6.91L9.09 12L4 17.09L6.91 20L12 14.91L17.09 20L20 17.09L14.91 12z\"/></svg>','2025-08-27 01:47:56','2025-08-27 01:47:56');
/*!40000 ALTER TABLE `why_us_services` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2025-08-28 21:30:00
