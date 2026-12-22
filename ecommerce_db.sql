-- MySQL dump 10.13  Distrib 8.0.34, for Win64 (x86_64)
--
-- Host: localhost    Database: ecommerce_db
-- ------------------------------------------------------
-- Server version	8.0.35

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!50503 SET NAMES utf8 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;

--
-- Table structure for table `banners`
--

DROP TABLE IF EXISTS `banners`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `banners` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `badge_text` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `subtitle` text COLLATE utf8mb4_unicode_ci,
  `button_text` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Shop Now',
  `button_link` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT '#',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `order` int NOT NULL DEFAULT '0',
  `admin_id` bigint unsigned DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `banners`
--

LOCK TABLES `banners` WRITE;
/*!40000 ALTER TABLE `banners` DISABLE KEYS */;
INSERT INTO `banners` VALUES (1,'media/banners/justarrived_3215.webp','Fresh Finds, Just for You','Just Arrived','Explore the latest additions to our collection. Find your new favorites and bring something fresh into your everyday life.','Explore New Arrivals','/products',1,2,1,'2026-12-22 04:26:23','2026-12-22 04:28:48'),(2,'media/banners/limitedtimedeals_1140.webp','Great Deals, Better Prices','Limited-Time Deals','Shop your favorite products for less. Enjoy special prices on selected items while these deals last.','Shop Now','/offers',1,1,1,'2026-12-22 04:28:41','2026-12-22 04:28:41'),(3,'media/banners/findyourstyle_5389.webp','Everything You Need, All in One Place','Find Your Style','From everyday essentials to the latest must-haves, explore our collections and find exactly what you\'re looking for.','Browse Categories','/categories',1,3,1,'2026-12-22 04:30:01','2026-12-22 04:32:14');
/*!40000 ALTER TABLE `banners` ENABLE KEYS */;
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
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cache`
--

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
INSERT INTO `cache` VALUES ('site_currency_symbol','s:1:\"$\";',1797951197);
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
  PRIMARY KEY (`key`),
  KEY `cache_locks_expiration_index` (`expiration`)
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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `dp_img_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `categories_admin_id_foreign` (`admin_id`),
  CONSTRAINT `categories_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,1,'Sports & Outdoors','media/categories/img/sports_1837.webp','2026-12-09 11:11:18','2026-12-09 11:38:31'),(2,1,'Fashion','media/categories/img/fashion_7396.webp','2026-12-09 11:18:13','2026-12-09 11:18:13'),(4,1,'Electronics','media/categories/img/electronics_3566.webp','2026-12-09 11:32:33','2026-12-09 11:33:34'),(5,1,'Beauty','media/categories/img/beauty_3932.webp','2026-12-09 11:38:11','2026-12-09 11:38:11'),(6,1,'Health & Personal Care','media/categories/img/healthpersonalcare_8050.webp','2026-12-09 11:39:52','2026-12-09 11:39:52'),(7,1,'Mother & Baby','media/categories/img/motherbaby_3864.webp','2026-12-09 11:40:22','2026-12-09 11:40:22'),(8,1,'Books & Stationery','media/categories/img/booksstationery_7032.webp','2026-12-09 11:42:38','2026-12-09 11:42:38'),(9,1,'Toys & Games','media/categories/img/toysgames_2817.webp','2026-12-09 11:43:54','2026-12-09 11:43:54'),(10,1,'Pet','media/categories/img/pet_4048.webp','2026-12-09 11:45:04','2026-12-09 11:45:04');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `delivery_applications`
--

DROP TABLE IF EXISTS `delivery_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `delivery_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `delivery_boy_id` bigint unsigned NOT NULL,
  `store_owner_id` bigint unsigned NOT NULL,
  `status` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `delivery_fee` decimal(8,2) NOT NULL DEFAULT '0.00',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `fire_reason` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `delivery_applications_delivery_boy_id_foreign` (`delivery_boy_id`),
  KEY `delivery_applications_store_owner_id_foreign` (`store_owner_id`),
  CONSTRAINT `delivery_applications_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `delivery_applications_store_owner_id_foreign` FOREIGN KEY (`store_owner_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `delivery_applications`
--

LOCK TABLES `delivery_applications` WRITE;
/*!40000 ALTER TABLE `delivery_applications` DISABLE KEYS */;
INSERT INTO `delivery_applications` VALUES (1,2,1,'approved',1.98,'2026-12-20 09:39:22','2026-12-22 06:53:11',NULL);
/*!40000 ALTER TABLE `delivery_applications` ENABLE KEYS */;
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
) ENGINE=InnoDB AUTO_INCREMENT=56 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_05_02_094231_add_role_to_users_table',1),(5,'2026_05_02_104204_move_user_details_to_user_info_table',1),(6,'2026_05_02_120000_create_categories_table',1),(7,'2026_05_02_130000_create_products_table',1),(8,'2026_05_02_152306_add_stock_quantity_to_products_table',1),(9,'2026_05_02_165625_add_offer_and_is_new_to_products_table',1),(10,'2026_05_02_170010_rename_discount_price_to_discount_percentage_in_products_table',1),(11,'2026_05_02_171918_create_orders_table',1),(12,'2026_05_03_064107_modify_role_enum_in_users_table',1),(13,'2026_05_03_065127_create_delivery_applications_table',1),(14,'2026_05_03_065441_create_notifications_table',1),(15,'2026_05_03_101203_add_delivery_boy_id_to_orders_table',1),(16,'2026_05_03_103005_modify_status_in_delivery_applications_table',1),(17,'2026_05_03_104716_add_delivery_verification_to_orders_table',1),(18,'2026_05_03_110805_add_balance_and_delivery_fee',1),(19,'2026_05_03_110814_add_delivery_fee_to_delivery_applications_table',1),(20,'2026_05_03_112536_add_payment_intent_id_to_orders_table',1),(21,'2026_05_03_150011_add_fire_reason_to_delivery_applications_table',1),(22,'2026_05_03_160737_add_seller_id_to_products_table',1),(23,'2026_05_03_161813_add_admin_id_to_users_table',1),(24,'2026_05_03_161849_add_admin_id_to_categories_table',1),(25,'2026_05_03_161850_add_admin_id_to_products_table2',1),(26,'2026_05_03_162144_add_admin_id_to_orders_table',1),(27,'2026_05_03_163631_create_seller_assignments_table',1),(28,'2026_05_03_164947_create_business_types_table',1),(29,'2026_05_03_164954_add_business_type_to_users_table',1),(30,'2026_05_03_171939_add_is_blocked_to_users_table',1),(31,'2026_05_04_043919_drop_business_types_table_and_column',1),(32,'2026_05_04_144324_create_banners_table',1),(33,'2026_05_05_045253_add_delivery_image_to_orders_table',1),(34,'2026_05_05_045859_create_order_deliveries_table',1),(35,'2026_05_05_050048_remove_delivery_columns_from_orders_table',1),(36,'2026_05_06_044850_create_site_settings_table',1),(37,'2026_05_06_045428_add_user_id_to_site_settings_table',1),(38,'2026_05_07_051326_add_assignment_type_to_orders',1),(39,'2026_05_07_090000_create_product_reviews_table',1),(40,'2026_05_09_090627_create_auto_delete_procedures',1),(41,'2026_05_09_091353_create_auto_delete_event',1),(42,'2026_05_10_065357_create_order_returns_table',1),(43,'2026_05_10_070509_add_delivered_at_to_orders_table',1),(44,'2026_05_16_084953_add_delivery_boy_to_order_returns_table',1),(45,'2026_05_16_091809_add_images_and_new_status_to_order_returns',1),(46,'2026_05_16_093121_add_rejection_reason_to_order_returns',1),(47,'2026_05_16_104228_create_product_variants_table',1),(48,'2026_05_19_103228_create_auto_delete_stored_procedures_v2',1),(49,'2026_05_20_055425_add_payment_method_to_orders_table',1),(50,'2026_05_22_095707_add_deleted_fields_to_users',1),(51,'2026_05_23_074536_add_reply_to_product_reviews_table',1),(52,'2026_05_28_045208_add_reply_fields_to_product_reviews',1),(53,'2026_12_10_145853_update_role_enum_in_users_table',2),(54,'2026_12_21_224226_add_cost_price_to_products_table',3),(55,'2026_12_21_232039_add_stripe_refund_tracking_to_orders_table',4);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `notifications`
--

DROP TABLE IF EXISTS `notifications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notifications` (
  `id` char(36) COLLATE utf8mb4_unicode_ci NOT NULL,
  `type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_type` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `notifiable_id` bigint unsigned NOT NULL,
  `data` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `read_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `notifications_notifiable_type_notifiable_id_index` (`notifiable_type`,`notifiable_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `notifications`
--

LOCK TABLES `notifications` WRITE;
/*!40000 ALTER TABLE `notifications` DISABLE KEYS */;
INSERT INTO `notifications` VALUES ('0da1891e-0569-4b09-a2f9-aea55c4bf6ad','App\\Notifications\\NewProductReviewNotification','App\\Models\\User',1,'{\"type\":\"new_review\",\"review_id\":3,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reviewer_name\":\"Customer2\",\"rating\":5,\"comment\":null}',NULL,'2026-12-22 06:59:43','2026-12-22 06:59:43'),('3fa5c3cd-f614-4c79-ac92-148e08bb4776','App\\Notifications\\ReviewReplyNotification','App\\Models\\User',4,'{\"type\":\"review_reply\",\"review_id\":2,\"product_id\":4,\"product_name\":\"Long-sleeved, high-neck top\",\"reply_text\":\"Thank you\",\"replied_by\":\"Giang D\\u01b0\\u01a1ng\"}',NULL,'2026-12-22 06:51:14','2026-12-22 06:51:14'),('485278fd-68c5-4e11-98f6-f590567c8525','App\\Notifications\\OrderCancelledNotification','App\\Models\\User',1,'{\"order_id\":4,\"customer_name\":\"Duong Giang\",\"amount\":\"15.00\",\"message\":\"Order #4 has been cancelled by the customer.\"}',NULL,'2026-12-22 06:38:14','2026-12-22 06:38:14'),('564d8ed0-7272-423b-9405-e11547c935b3','App\\Notifications\\NewProductReviewNotification','App\\Models\\User',3,'{\"type\":\"new_review\",\"review_id\":3,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reviewer_name\":\"Customer2\",\"rating\":5,\"comment\":null}',NULL,'2026-12-22 06:59:40','2026-12-22 06:59:40'),('8b908d7c-bd22-44f1-b8ed-c96cfdb1c1fa','App\\Notifications\\ReviewReplyNotification','App\\Models\\User',4,'{\"type\":\"review_reply\",\"review_id\":1,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reply_text\":\"\\ud83e\\udd29\",\"replied_by\":\"Giang D\\u01b0\\u01a1ng\"}',NULL,'2026-12-22 06:48:55','2026-12-22 06:48:55'),('ad138653-cec9-4faf-a8e9-591c2c30ab85','App\\Notifications\\OrderReturnNotification','App\\Models\\User',2,'{\"order_id\":5,\"customer_name\":\"Duong Giang\",\"reason\":\"The shirt is too tight, and the fabric is thin.\",\"message\":\"New return request for Order #5. Reason: The shirt is too tight, and the fabric is thin.\"}',NULL,'2026-12-22 06:42:55','2026-12-22 06:42:55'),('b811d8d9-0075-435a-8bc4-0664d9baf0ad','App\\Notifications\\OrderCancelledNotification','App\\Models\\User',1,'{\"order_id\":3,\"customer_name\":\"Duong Giang\",\"amount\":\"30.00\",\"message\":\"Order #3 has been cancelled by the customer.\"}',NULL,'2026-12-22 06:21:33','2026-12-22 06:21:33'),('c4d31092-6b6f-4011-a25e-22bed42541c6','App\\Notifications\\OrderReturnNotification','App\\Models\\User',1,'{\"order_id\":5,\"customer_name\":\"Duong Giang\",\"reason\":\"The shirt is too tight, and the fabric is thin.\",\"message\":\"New return request for Order #5. Reason: The shirt is too tight, and the fabric is thin.\"}','2026-12-22 06:43:19','2026-12-22 06:42:55','2026-12-22 06:43:19'),('cd517ec5-124e-425c-908f-68318fe5e55d','App\\Notifications\\ReturnAssignedNotification','App\\Models\\User',2,'{\"return_id\":1,\"order_id\":5,\"customer_name\":\"Duong Giang\",\"reason\":\"The shirt is too tight, and the fabric is thin.\",\"type\":\"return_assignment\"}',NULL,'2026-12-22 06:43:19','2026-12-22 06:43:19'),('ce691005-ec3b-4bc7-b19f-3bce63ac6d74','App\\Notifications\\ReviewReplyNotification','App\\Models\\User',4,'{\"type\":\"review_reply\",\"review_id\":1,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reply_text\":\"\\ud83e\\udd29\",\"replied_by\":\"Giang D\\u01b0\\u01a1ng\"}',NULL,'2026-12-22 06:49:02','2026-12-22 06:49:02'),('d3b5305a-1b70-45d4-b758-7fc60d607cbf','App\\Notifications\\NewProductReviewNotification','App\\Models\\User',1,'{\"type\":\"new_review\",\"review_id\":1,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reviewer_name\":\"Duong Giang\",\"rating\":4,\"comment\":\"The color is nice, but it shows up faintly.\"}',NULL,'2026-12-22 06:48:16','2026-12-22 06:48:16'),('e8051478-8a26-44c2-9b3a-4e3257565e50','App\\Notifications\\NewProductReviewNotification','App\\Models\\User',1,'{\"type\":\"new_review\",\"review_id\":2,\"product_id\":4,\"product_name\":\"Long-sleeved, high-neck top\",\"reviewer_name\":\"Duong Giang\",\"rating\":5,\"comment\":\"Good shirt, thick fabric, warm; will buy again.\"}',NULL,'2026-12-22 06:50:41','2026-12-22 06:50:41'),('f79f0cfb-5c2c-4994-85a8-d273673dd6b4','App\\Notifications\\NewProductReviewNotification','App\\Models\\User',3,'{\"type\":\"new_review\",\"review_id\":1,\"product_id\":7,\"product_name\":\"Neutral-toned blush\",\"reviewer_name\":\"Duong Giang\",\"rating\":4,\"comment\":\"The color is nice, but it shows up faintly.\"}',NULL,'2026-12-22 06:48:14','2026-12-22 06:48:14');
/*!40000 ALTER TABLE `notifications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_deliveries`
--

DROP TABLE IF EXISTS `order_deliveries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_deliveries` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `delivery_boy_id` bigint unsigned NOT NULL,
  `pickup_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `secret_code` varchar(10) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'assigned',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_deliveries_order_id_foreign` (`order_id`),
  KEY `order_deliveries_delivery_boy_id_foreign` (`delivery_boy_id`),
  CONSTRAINT `order_deliveries_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_deliveries_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_deliveries`
--

LOCK TABLES `order_deliveries` WRITE;
/*!40000 ALTER TABLE `order_deliveries` DISABLE KEYS */;
INSERT INTO `order_deliveries` VALUES (1,1,2,'media/delivery/pickup/1797945192_laydon3.jpg','media/delivery/delivery/1797945213_laydon.jpg','364334','delivered','2026-12-22 06:13:13','2026-12-22 06:13:34'),(2,2,2,'media/delivery/pickup/1797945586_laydon4.jpg','media/delivery/delivery/1797946770_laydon.jpg','876738','delivered','2026-12-22 06:19:46','2026-12-22 06:39:30'),(3,5,2,'media/delivery/pickup/1797946842_laydon5.jpg','media/delivery/delivery/1797946894_laydon3.jpg','120382','delivered','2026-12-22 06:40:42','2026-12-22 06:41:34');
/*!40000 ALTER TABLE `order_deliveries` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_returns`
--

DROP TABLE IF EXISTS `order_returns`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `order_returns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `delivery_boy_id` bigint unsigned DEFAULT NULL,
  `assignment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `pickup_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `store_image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `rejection_reason` text COLLATE utf8mb4_unicode_ci,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_returns_order_id_foreign` (`order_id`),
  KEY `order_returns_user_id_foreign` (`user_id`),
  KEY `order_returns_delivery_boy_id_foreign` (`delivery_boy_id`),
  CONSTRAINT `order_returns_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `order_returns_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_returns_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_returns`
--

LOCK TABLES `order_returns` WRITE;
/*!40000 ALTER TABLE `order_returns` DISABLE KEYS */;
INSERT INTO `order_returns` VALUES (1,5,4,2,'admin','media/returns/pickup/1797947075_laydon.jpg','media/returns/store/1797947089_don2.jpg','The shirt is too tight, and the fabric is thin.',NULL,'completed','2026-12-22 06:42:55','2026-12-22 06:44:49');
/*!40000 ALTER TABLE `order_returns` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `orders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `user_id` bigint unsigned NOT NULL,
  `payment_intent_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payment_method` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `delivery_boy_id` bigint unsigned DEFAULT NULL,
  `assignment_type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `total_price` decimal(10,2) NOT NULL,
  `total_items` int NOT NULL,
  `items_json` json NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'completed',
  `delivered_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `stripe_amount_cents` bigint unsigned DEFAULT NULL,
  `stripe_refund_id` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `refunded_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_stripe_refund_id_unique` (`stripe_refund_id`),
  KEY `orders_user_id_foreign` (`user_id`),
  KEY `orders_delivery_boy_id_foreign` (`delivery_boy_id`),
  KEY `orders_admin_id_foreign` (`admin_id`),
  CONSTRAINT `orders_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `orders_delivery_boy_id_foreign` FOREIGN KEY (`delivery_boy_id`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  CONSTRAINT `orders_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,1,4,'pi_3UpSiBE16G1tAuip1peGD5oC','stripe',2,'admin',27.36,1,'[{\"id\": 7, \"qty\": 1, \"name\": \"Neutral-toned blush (3)\", \"path\": \"media/product_img/neutraltonedblush_1864.webp\", \"size\": null, \"color\": \"3\", \"price\": 27.36, \"admin_id\": 1, \"cart_key\": \"7_3_\", \"seller_id\": 3, \"store_name\": \"Trịnh Dương Giang\"}]','delivered','2026-12-22 06:13:34','2026-12-22 06:03:04','2026-12-22 06:53:11',2760,NULL,NULL),(2,1,4,'pi_3UpSx8E16G1tAuip0PhHaSCC','stripe',2,'self',247.78,2,'[{\"id\": 8, \"qty\": 1, \"name\": \"Surface Laptop 7 Snapdragon X Elite Ram 32GB SSD 1TB\", \"path\": \"media/product_img/surfacelaptop7snapdragonxeliteram32gbssd1tb_7853.webp\", \"size\": null, \"color\": null, \"price\": 198.23, \"admin_id\": 1, \"cart_key\": \"8\", \"seller_id\": null, \"store_name\": \"E-Shop\"}, {\"id\": 1, \"qty\": 1, \"name\": \"Women\'s wedge shoes (37)\", \"path\": \"media/product_img/womenswedgeshoes_8671.webp\", \"size\": \"37\", \"color\": null, \"price\": 49.56, \"admin_id\": 1, \"cart_key\": \"1__37\", \"seller_id\": null, \"store_name\": \"E-Shop\"}]','delivered','2026-12-22 06:39:30','2026-12-22 06:18:28','2026-12-22 06:53:11',25000,NULL,NULL),(4,1,4,'pi_3UpTDGE16G1tAuip1p8PbVfs','stripe',NULL,NULL,14.87,1,'[{\"id\": 5, \"qty\": 1, \"name\": \"Japanese-style summer dress\", \"path\": \"media/product_img/japanesestylesummerdress_9857.webp\", \"size\": null, \"color\": null, \"price\": 14.87, \"admin_id\": 1, \"cart_key\": \"5\", \"seller_id\": 3, \"store_name\": \"Trịnh Dương Giang\"}]','refunded',NULL,'2026-12-22 06:35:02','2026-12-22 06:53:11',1500,NULL,'2026-12-22 06:38:30'),(5,1,4,'pi_3UpTDGE16G1tAuip1p8PbVfs','stripe',2,'admin',29.73,1,'[{\"id\": 4, \"qty\": 1, \"name\": \"Long-sleeved, high-neck top (White)\", \"path\": \"media/product_img/longsleevedhighnecktop_8325.webp\", \"size\": null, \"color\": \"White\", \"price\": 29.73, \"admin_id\": 1, \"cart_key\": \"4_White_\", \"seller_id\": null, \"store_name\": \"E-Shop\"}]','refunded','2026-12-22 06:41:34','2026-12-22 06:35:02','2026-12-22 06:53:11',3000,NULL,'2026-12-22 06:45:27');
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
-- Table structure for table `product_reviews`
--

DROP TABLE IF EXISTS `product_reviews`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_reviews` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `rating` tinyint unsigned NOT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `reply` text COLLATE utf8mb4_unicode_ci,
  `replied_by` bigint unsigned DEFAULT NULL,
  `replied_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `product_reviews_product_id_user_id_unique` (`product_id`,`user_id`),
  KEY `product_reviews_user_id_foreign` (`user_id`),
  CONSTRAINT `product_reviews_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE,
  CONSTRAINT `product_reviews_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_reviews`
--

LOCK TABLES `product_reviews` WRITE;
/*!40000 ALTER TABLE `product_reviews` DISABLE KEYS */;
INSERT INTO `product_reviews` VALUES (1,7,4,4,NULL,'The color is nice, but it shows up faintly.','2026-12-22 06:48:08','2026-12-22 06:48:57','?',1,'2026-12-22 06:48:57'),(2,4,4,5,NULL,'Good shirt, thick fabric, warm; will buy again.','2026-12-22 06:50:36','2026-12-22 06:51:10','Thank you',1,'2026-12-22 06:51:10'),(3,7,7,5,NULL,NULL,'2026-12-22 06:59:25','2026-12-22 06:59:25',NULL,NULL,NULL);
/*!40000 ALTER TABLE `product_reviews` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `product_variants`
--

DROP TABLE IF EXISTS `product_variants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `product_variants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `product_id` bigint unsigned NOT NULL,
  `variant_type` enum('color','size') COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hex_code` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `stock_quantity` int NOT NULL DEFAULT '0',
  `price_adjustment` decimal(10,2) NOT NULL DEFAULT '0.00',
  `sort_order` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `product_variants_product_id_foreign` (`product_id`),
  CONSTRAINT `product_variants_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `product_variants`
--

LOCK TABLES `product_variants` WRITE;
/*!40000 ALTER TABLE `product_variants` DISABLE KEYS */;
INSERT INTO `product_variants` VALUES (1,1,'size','37',NULL,NULL,4,0.00,0,'2026-12-22 04:38:19','2026-12-22 06:18:28'),(2,1,'size','38',NULL,NULL,5,0.00,1,'2026-12-22 04:38:19','2026-12-22 04:38:19'),(3,1,'size','39',NULL,NULL,5,0.00,2,'2026-12-22 04:38:19','2026-12-22 04:38:19'),(4,2,'color','Black','#000000','media/product_img/outdoorsportsshoescolorblack_2057.webp',10,0.00,0,'2026-12-22 04:43:17','2026-12-22 04:43:17'),(5,2,'color','Blue','#3304b4','media/product_img/outdoorsportsshoescolorblue_3391.webp',10,0.00,1,'2026-12-22 04:43:17','2026-12-22 04:43:17'),(6,2,'color','Light Blue','#c8e9fe','media/product_img/outdoorsportsshoescolorlightblue_1510.webp',10,0.00,2,'2026-12-22 04:43:17','2026-12-22 04:43:17'),(10,3,'size','UK 5',NULL,NULL,20,0.00,0,'2026-12-22 04:46:33','2026-12-22 04:46:33'),(11,3,'size','UK 6',NULL,NULL,3,0.00,1,'2026-12-22 04:46:33','2026-12-22 04:46:33'),(12,3,'size','UK 7',NULL,NULL,2,0.00,2,'2026-12-22 04:46:33','2026-12-22 04:46:33'),(13,4,'color','Black','#000000','media/product_img/longsleevedhighnecktopcolorblack_8523.webp',5,0.00,0,'2026-12-22 04:49:31','2026-12-22 04:49:31'),(14,4,'color','White','#f8f7f7','media/product_img/longsleevedhighnecktopcolorwhite_7863.webp',5,0.00,1,'2026-12-22 04:49:31','2026-12-22 06:45:27'),(15,5,'size','S',NULL,NULL,7,0.00,0,'2026-12-22 04:52:11','2026-12-22 06:21:27'),(16,5,'size','M',NULL,NULL,5,0.00,1,'2026-12-22 04:52:11','2026-12-22 04:52:11'),(17,5,'size','L',NULL,NULL,3,0.00,2,'2026-12-22 04:52:11','2026-12-22 04:52:11'),(18,7,'color','1','#f5c1ee','media/product_img/neutraltonedblushcolor1_1816.webp',5,0.00,0,'2026-12-22 04:59:48','2026-12-22 04:59:48'),(19,7,'color','2','#f9b3b3','media/product_img/neutraltonedblushcolor2_5004.webp',4,0.00,1,'2026-12-22 04:59:48','2026-12-22 05:43:10'),(20,7,'color','3','#d09595','media/product_img/neutraltonedblushcolor3_5290.webp',5,0.00,2,'2026-12-22 04:59:48','2026-12-22 06:03:04');
/*!40000 ALTER TABLE `product_variants` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `products` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `seller_id` bigint unsigned DEFAULT NULL,
  `category_id` bigint unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `price` decimal(10,2) NOT NULL,
  `cost_price` decimal(12,2) DEFAULT NULL,
  `discount_percentage` int DEFAULT NULL,
  `is_new` tinyint(1) NOT NULL DEFAULT '0',
  `stock_status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'available',
  `stock_quantity` int NOT NULL DEFAULT '0',
  `image_urls` json DEFAULT NULL,
  `main_image_url` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  KEY `products_seller_id_foreign` (`seller_id`),
  KEY `products_admin_id_foreign` (`admin_id`),
  CONSTRAINT `products_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `products_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,NULL,1,'Women\'s wedge shoes',NULL,49.56,30.00,NULL,0,'available',14,'[\"media/product_img/womenswedgeshoes_8671.webp\", \"media/product_img/womenswedgeshoes_2115.webp\", \"media/product_img/womenswedgeshoes_3957.webp\"]','media/product_img/womenswedgeshoes_8671.webp','2026-12-22 04:38:19','2026-12-22 06:53:11'),(2,1,NULL,1,'Outdoor sports shoes',NULL,74.33,40.00,NULL,0,'available',30,'[\"media/product_img/outdoorsportsshoes_5647.webp\", \"media/product_img/outdoorsportsshoes_3858.webp\", \"media/product_img/outdoorsportsshoes_4413.webp\", \"media/product_img/outdoorsportsshoes_8372.webp\"]','media/product_img/outdoorsportsshoes_5647.webp','2026-12-22 04:43:17','2026-12-22 06:53:11'),(3,1,3,1,'Indoor basketball shoes',NULL,110.02,60.00,12,0,'available',25,'[\"media/product_img/indoorbasketballshoes_8874.webp\"]','media/product_img/indoorbasketballshoes_8874.webp','2026-12-22 04:45:39','2026-12-22 06:53:11'),(4,1,NULL,2,'Long-sleeved, high-neck top',NULL,29.73,12.00,NULL,0,'available',10,'[\"media/product_img/longsleevedhighnecktop_8325.webp\", \"media/product_img/longsleevedhighnecktop_6168.webp\", \"media/product_img/longsleevedhighnecktop_2522.webp\"]','media/product_img/longsleevedhighnecktop_8325.webp','2026-12-22 04:49:31','2026-12-22 06:53:11'),(5,1,3,2,'Japanese-style summer dress',NULL,14.87,6.00,NULL,0,'available',15,'[\"media/product_img/japanesestylesummerdress_9857.webp\", \"media/product_img/japanesestylesummerdress_3015.webp\", \"media/product_img/japanesestylesummerdress_2195.webp\"]','media/product_img/japanesestylesummerdress_9857.webp','2026-12-22 04:52:11','2026-12-22 06:53:11'),(6,1,NULL,5,'Premium skincare serum',NULL,118.94,70.00,5,1,'available',30,'[\"media/product_img/premiumskincareserum_1661.webp\", \"media/product_img/premiumskincareserum_2519.webp\"]','media/product_img/premiumskincareserum_1661.webp','2026-12-22 04:56:25','2026-12-22 06:53:11'),(7,1,3,5,'Neutral-toned blush',NULL,29.73,12.00,8,1,'available',14,'[\"media/product_img/neutraltonedblush_1864.webp\", \"media/product_img/neutraltonedblush_2751.webp\", \"media/product_img/neutraltonedblush_8151.webp\", \"media/product_img/neutraltonedblush_3476.webp\"]','media/product_img/neutraltonedblush_1864.webp','2026-12-22 04:59:48','2026-12-22 06:53:11'),(8,1,NULL,4,'Surface Laptop 7 Snapdragon X Elite Ram 32GB SSD 1TB',NULL,247.78,100.00,20,1,'available',9,'[\"media/product_img/surfacelaptop7snapdragonxeliteram32gbssd1tb_7853.webp\", \"media/product_img/surfacelaptop7snapdragonxeliteram32gbssd1tb_2836.webp\", \"media/product_img/surfacelaptop7snapdragonxeliteram32gbssd1tb_2083.webp\"]','media/product_img/surfacelaptop7snapdragonxeliteram32gbssd1tb_7853.webp','2026-12-22 05:03:43','2026-12-22 06:53:11');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `seller_assignments`
--

DROP TABLE IF EXISTS `seller_assignments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `seller_assignments` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `seller_id` bigint unsigned NOT NULL,
  `admin_id` bigint unsigned NOT NULL,
  `status` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `seller_assignments_seller_id_foreign` (`seller_id`),
  KEY `seller_assignments_admin_id_foreign` (`admin_id`),
  CONSTRAINT `seller_assignments_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `seller_assignments_seller_id_foreign` FOREIGN KEY (`seller_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `seller_assignments`
--

LOCK TABLES `seller_assignments` WRITE;
/*!40000 ALTER TABLE `seller_assignments` DISABLE KEYS */;
INSERT INTO `seller_assignments` VALUES (1,3,1,'approved','2026-12-10 08:06:05','2026-12-20 09:16:33');
/*!40000 ALTER TABLE `seller_assignments` ENABLE KEYS */;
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
INSERT INTO `sessions` VALUES ('xySDTVShAl8oZtyv4AGz03beUiPovjhWVDOFiiKb',3,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/137.0.0.0 Safari/537.36','YTo4OntzOjY6Il90b2tlbiI7czo0MDoiZHVBeTM5Ylh6RGxQME84R3N0aDFQejlyYTYxZHJ5TE5EM3RKSUpvNSI7czo2OiJfZmxhc2giO2E6Mjp7czozOiJuZXciO2E6MDp7fXM6Mzoib2xkIjthOjA6e319czo5OiJfcHJldmlvdXMiO2E6Mjp7czozOiJ1cmwiO3M6NDc6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zZWxsZXIvbm90aWZpY2F0aW9ucy9wb2xsIjtzOjU6InJvdXRlIjtzOjI1OiJzZWxsZXIubm90aWZpY2F0aW9ucy5wb2xsIjt9czo1MjoibG9naW5fYWRtaW5fNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToxO3M6MzoidXJsIjthOjE6e3M6ODoiaW50ZW5kZWQiO3M6MzI6Imh0dHA6Ly9sb2NhbGhvc3Q6ODAwMC9zc2Uvc3RyZWFtIjt9czo1NToibG9naW5fZGVsaXZlcnlfNTliYTM2YWRkYzJiMmY5NDAxNTgwZjAxNGM3ZjU4ZWE0ZTMwOTg5ZCI7aToyO3M6NTM6ImxvZ2luX3NlbGxlcl81OWJhMzZhZGRjMmIyZjk0MDE1ODBmMDE0YzdmNThlYTRlMzA5ODlkIjtpOjM7czo1MDoibG9naW5fd2ViXzU5YmEzNmFkZGMyYjJmOTQwMTU4MGYwMTRjN2Y1OGVhNGUzMDk4OWQiO2k6NDt9',1797949367);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `site_settings`
--

DROP TABLE IF EXISTS `site_settings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `site_settings` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned DEFAULT NULL,
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `site_settings_user_id_foreign` (`user_id`),
  CONSTRAINT `site_settings_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `site_settings`
--

LOCK TABLES `site_settings` WRITE;
/*!40000 ALTER TABLE `site_settings` DISABLE KEYS */;
INSERT INTO `site_settings` VALUES (1,NULL,'site_currency','USD','2026-12-22 06:52:14','2026-12-22 06:53:11'),(2,NULL,'site_currency_symbol','$','2026-12-22 06:52:14','2026-12-22 06:53:11');
/*!40000 ALTER TABLE `site_settings` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `user_info`
--

DROP TABLE IF EXISTS `user_info`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `user_info` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `phno` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `address` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_info_user_id_foreign` (`user_id`),
  CONSTRAINT `user_info_user_id_foreign` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `user_info`
--

LOCK TABLES `user_info` WRITE;
/*!40000 ALTER TABLE `user_info` DISABLE KEYS */;
INSERT INTO `user_info` VALUES (1,1,'0399810154','470 Trần Đại Nghĩa','2026-12-09 10:39:36','2026-12-09 10:39:36'),(2,4,'0818182902','470 Trần Đại Nghĩa, Ngũ Hành Sơn, Đà Nẵng, Việt Nam','2026-12-10 08:09:24','2026-12-10 08:09:24'),(5,2,'0979292477','18 Lê Hải, An Hòa, Đà Nẵng','2026-12-20 09:39:22','2026-12-20 09:39:22'),(6,3,'0375678234','05 Trần Văn Tạo, Hòa Quý, Đà Nẵng','2026-12-21 19:48:18','2026-12-21 19:49:39'),(7,7,'0386578312','07 Quảng An, Ngọc Diệm, Thừa Thiên Huế','2026-12-22 06:59:04','2026-12-22 06:59:04');
/*!40000 ALTER TABLE `user_info` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `admin_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `otp` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `otp_expires_at` timestamp NULL DEFAULT NULL,
  `is_verified` tinyint(1) NOT NULL DEFAULT '0',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `role` enum('admin','seller','client','delivery_boy') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'client',
  `is_blocked` tinyint(1) NOT NULL DEFAULT '0',
  `balance` decimal(10,2) NOT NULL DEFAULT '0.00',
  `last_edited_by` bigint unsigned DEFAULT NULL,
  `deletion_reason` text COLLATE utf8mb4_unicode_ci,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  KEY `users_admin_id_foreign` (`admin_id`),
  KEY `users_last_edited_by_foreign` (`last_edited_by`),
  CONSTRAINT `users_admin_id_foreign` FOREIGN KEY (`admin_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `users_last_edited_by_foreign` FOREIGN KEY (`last_edited_by`) REFERENCES `users` (`id`) ON DELETE SET NULL
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Giang Dương','tdg221105@gmail.com',NULL,'$2y$12$PjBnTuc9eF1GGsEvt19/HOO8zjlQvPH9HhUnTBYidnPWbzSstdzmS',NULL,NULL,1,NULL,'2026-12-09 10:39:36','2026-12-22 06:53:11','admin',0,247.78,NULL,NULL,NULL),(2,NULL,'Giang','trinhduonggiang2211@gmail.com',NULL,'$2y$12$dR.aM00I7rswqAvAxKN0UegdN8gTjPUedd8TkuCoxj.OFVOnQ6.7u',NULL,NULL,1,'rEjJGQ6EIr9atDtm6UFyiSIREw52j744Wm176tYdaNKxkIbf069ZdEZDwmYO','2026-12-10 08:02:37','2026-12-22 06:53:11','delivery_boy',0,7.93,NULL,NULL,NULL),(3,1,'Trịnh Dương Giang','giangtd.23ns@vku.udn.vn',NULL,'$2y$12$8WSQe6910KArLQ/54n93E.jkA.sRMsQRkxDUviculTkqfJnQcSgHC',NULL,NULL,1,NULL,'2026-12-10 08:06:05','2026-12-22 06:53:11','seller',0,27.36,NULL,NULL,NULL),(4,NULL,'Duong Giang','trinhduonggiang221105@gmail.com',NULL,'$2y$12$OOChhmbRD8q2v8FKkHTjque3qWVV6TNMFrPQ6sagcK4p2IBszPF.q',NULL,NULL,1,NULL,'2026-12-10 08:09:24','2026-12-22 06:53:11','client',0,44.60,NULL,NULL,NULL),(7,NULL,'Customer2','hieuttm.23it@vku.udn.vn',NULL,'$2y$12$eYDpDAPEz1bR2CPSiBpuW.El0LekviPSEeMhU6BG8uF.DcxWERN32',NULL,NULL,1,NULL,'2026-12-22 06:59:04','2026-12-22 06:59:04','client',0,0.00,NULL,NULL,NULL);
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

-- Dump completed on 2026-12-22 21:23:07
