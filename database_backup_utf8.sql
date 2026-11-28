-- MariaDB dump 10.17  Distrib 10.4.14-MariaDB, for Win64 (AMD64)
--
-- Host: 127.0.0.1    Database: percetakan_sablon
-- ------------------------------------------------------
-- Server version	10.4.14-MariaDB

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
-- Table structure for table `cache`
--

DROP TABLE IF EXISTS `cache`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
  PRIMARY KEY (`key`),
  KEY `cache_expiration_index` (`expiration`)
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `cache_locks` (
  `key` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` bigint(20) NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `categories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `categories_name_unique` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Sablon Kaos & Apparel','2026-11-02 10:05:20','2026-11-02 10:05:20'),(2,'Cetak Banner & Spanduk Outdoor','2026-11-02 10:05:20','2026-11-02 10:05:20'),(3,'Cetak Brosur & Flyer','2026-11-02 10:05:20','2026-11-02 10:05:20'),(4,'Sticker Vinyl & Label','2026-11-02 10:05:20','2026-11-02 10:05:20'),(5,'Buku, Kalender & Jilid','2026-11-02 10:05:20','2026-11-02 10:05:20');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `customers`
--

DROP TABLE IF EXISTS `customers`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `customers` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `whatsapp` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `customers_whatsapp_unique` (`whatsapp`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `customers`
--

LOCK TABLES `customers` WRITE;
/*!40000 ALTER TABLE `customers` DISABLE KEYS */;
INSERT INTO `customers` VALUES (1,'Budi Santoso','081234567890','Jl. Merdeka No. 12, Jombang','2026-11-02 10:05:20','2026-11-02 10:05:20'),(2,'Siti Aminah','082198765432','Jl. Gus Dur No. 8, Jombang','2026-11-02 10:05:20','2026-11-02 10:05:20'),(3,'Ahmad Dani','085612349876','Kec. Peterongan, Jombang','2026-11-02 10:05:20','2026-11-02 10:05:20'),(4,'Dewi Lestari','087788990011','Jl. KH Wahid Hasyim No. 44, Jombang','2026-11-02 10:05:20','2026-11-02 10:05:20'),(5,'Tester Pelanggan Flowchart','089988776655','Jl. Test Jombang','2026-11-02 10:34:33','2026-11-02 10:34:33'),(6,'ruli','6281918344408','Ambil langsung di workshop CV Hari Dua Putra','2026-11-02 11:08:31','2026-11-02 11:08:31'),(7,'hil','628000000000','Ambil langsung di workshop CV Hari Dua Putra','2026-11-04 01:02:41','2026-11-04 01:02:41'),(8,'reza sanjaya','62800000088888','Ambil langsung di  CV Hari Dua Putra','2026-11-08 19:58:30','2026-11-08 19:58:30'),(9,'cacak','6281252756141','Ambil langsung  CV Hari Dua Putra','2026-11-09 10:40:27','2026-11-12 00:42:49'),(10,'fyrrrrrrrrrrrrrrrrr','34567890','Ambil langsung di workshop CV Hari Dua Putra','2026-11-10 07:11:08','2026-11-10 07:11:08'),(11,'rohman','6289522143431','Ambil langsung di workshop CV Hari Dua Putra','2026-11-10 09:15:14','2026-11-10 09:15:14');
/*!40000 ALTER TABLE `customers` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `failed_jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `uuid` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`),
  KEY `failed_jobs_connection_queue_failed_at_index` (`connection`,`queue`,`failed_at`)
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `job_batches` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int(11) NOT NULL,
  `pending_jobs` int(11) NOT NULL,
  `failed_jobs` int(11) NOT NULL,
  `failed_job_ids` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `cancelled_at` int(11) DEFAULT NULL,
  `created_at` int(11) NOT NULL,
  `finished_at` int(11) DEFAULT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `jobs` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `queue` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` smallint(5) unsigned NOT NULL,
  `reserved_at` int(10) unsigned DEFAULT NULL,
  `available_at` int(10) unsigned NOT NULL,
  `created_at` int(10) unsigned NOT NULL,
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
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `migrations` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_11_02_000001_create_categories_table',1),(5,'2026_11_02_000002_create_customers_table',1),(6,'2026_11_02_000003_create_products_table',1),(7,'2026_11_02_000004_create_orders_table',1),(8,'2026_11_02_000005_create_order_items_table',1),(9,'2026_11_02_000006_create_order_status_histories_table',1),(10,'2026_11_02_000007_add_role_to_users_table',1),(11,'2026_11_03_000001_add_specification_and_design_to_order_items_table',2),(12,'2026_11_03_000002_add_image_to_products_table',3);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_items`
--

DROP TABLE IF EXISTS `order_items`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_items` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `product_id` bigint(20) unsigned NOT NULL,
  `quantity` int(11) NOT NULL DEFAULT 1,
  `specification` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `design_file` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `order_items_order_id_foreign` (`order_id`),
  KEY `order_items_product_id_foreign` (`product_id`),
  CONSTRAINT `order_items_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE,
  CONSTRAINT `order_items_product_id_foreign` FOREIGN KEY (`product_id`) REFERENCES `products` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_items`
--

LOCK TABLES `order_items` WRITE;
/*!40000 ALTER TABLE `order_items` DISABLE KEYS */;
INSERT INTO `order_items` VALUES (1,1,1,24,NULL,NULL,65000.00,'2026-11-02 10:05:20','2026-11-02 10:05:20'),(2,2,5,2,NULL,NULL,350000.00,'2026-11-02 10:05:20','2026-11-02 10:05:20'),(3,3,3,5,NULL,NULL,25000.00,'2026-11-02 10:05:20','2026-11-02 10:05:20'),(4,4,1,12,'Kaos Combed 30s Hitam, Sablon A3 Depan','designs/sample_kaos.png',65000.00,'2026-11-02 10:34:33','2026-11-02 10:34:33'),(5,5,1,1,NULL,NULL,65000.00,'2026-11-02 11:08:31','2026-11-02 11:08:31'),(6,6,3,1,NULL,'designs/1793779326_ChatGPTImage11Sep202600.28.00.png',25000.00,'2026-11-04 01:02:41','2026-11-04 01:02:41'),(7,7,6,5,'ukuran 5cmx2cm','designs/1794193065_Gemini_Generated_Image_8mferb8mferb8mfe.jpg',15000.00,'2026-11-08 19:58:30','2026-11-08 19:58:30'),(8,8,6,1,NULL,'designs/1794245965_CAKRAWALARESTORASI.png',15000.00,'2026-11-09 10:40:27','2026-11-09 10:40:27'),(9,9,6,1,NULL,'designs/1794248198_CAKRAWALARESTORASI.png',15000.00,'2026-11-09 11:17:14','2026-11-09 11:17:14'),(10,10,1,1,NULL,'designs/1794319853_1.png',65000.00,'2026-11-10 07:11:09','2026-11-10 07:11:09'),(11,11,6,1,NULL,'designs/1794327182_ChatGPTImage19Agu202620.17.08.png',15000.00,'2026-11-10 09:15:14','2026-11-10 09:15:14'),(12,12,6,5,NULL,'designs/1794469338_5.png',15000.00,'2026-11-12 00:42:49','2026-11-12 00:42:49');
/*!40000 ALTER TABLE `order_items` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `order_status_histories`
--

DROP TABLE IF EXISTS `order_status_histories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `order_status_histories` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_id` bigint(20) unsigned NOT NULL,
  `status` enum('menunggu_desain','proses_sablon','finishing','siap_diambil') COLLATE utf8mb4_unicode_ci NOT NULL,
  `note` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `order_status_histories_order_id_foreign` (`order_id`),
  CONSTRAINT `order_status_histories_order_id_foreign` FOREIGN KEY (`order_id`) REFERENCES `orders` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=30 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `order_status_histories`
--

LOCK TABLES `order_status_histories` WRITE;
/*!40000 ALTER TABLE `order_status_histories` DISABLE KEYS */;
INSERT INTO `order_status_histories` VALUES (1,1,'menunggu_desain','Pesanan diterima sistem, pelanggan mengirimkan file desain sablon kaos.','2026-11-01 02:00:00'),(2,1,'proses_sablon','Desain disetujui (ACC). Pengerjaan film sablon & sablon DTF dimulai.','2026-11-02 05:05:20'),(3,2,'menunggu_desain','Pemesanan brosur 2 rim diterima.','2026-10-31 01:30:00'),(4,2,'proses_sablon','Pencetakan offset brosur full color sedang berjalan.','2026-11-01 03:00:00'),(5,2,'finishing','Proses potong presisi & quality control packing brosur.','2026-11-01 09:00:00'),(6,2,'siap_diambil','Pesanan selesai & siap diambil di workshop CV Hari Dua Putra.','2026-11-02 08:05:20'),(7,3,'menunggu_desain','Pesanan spanduk baru masuk, menunggu revisi draft ukuran teks banner.','2026-11-02 07:05:20'),(8,4,'menunggu_desain','Pesanan baru dibuat via web testing flow','2026-11-02 10:34:33'),(9,5,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-02 11:08:31'),(10,5,'proses_sablon','Status diperbarui ke Proses Sablon.','2026-11-02 11:36:49'),(11,5,'siap_diambil','Status diperbarui ke Siap Diambil.','2026-11-02 11:45:37'),(12,4,'finishing','3hari','2026-11-03 19:12:54'),(13,6,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-04 01:02:41'),(14,6,'siap_diambil','Status diperbarui ke Siap Diambil.','2026-11-04 01:03:14'),(15,4,'siap_diambil','Status diperbarui ke Siap Diambil.','2026-11-08 19:54:17'),(16,7,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-08 19:58:30'),(17,7,'proses_sablon','Status diperbarui ke Proses Sablon.','2026-11-08 20:01:48'),(18,7,'finishing','Status diperbarui ke Finishing.','2026-11-08 20:02:40'),(19,7,'siap_diambil','Status diperbarui ke Siap Diambil.','2026-11-09 09:08:07'),(20,8,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-09 10:40:27'),(21,9,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-09 11:17:14'),(22,9,'siap_diambil','Status diperbarui ke Siap Diambil.','2026-11-09 11:22:40'),(23,9,'finishing','Status diperbarui ke Finishing.','2026-11-09 11:23:46'),(24,10,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-10 07:11:09'),(25,10,'finishing','Status diperbarui ke Finishing.','2026-11-10 07:11:58'),(26,11,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-10 09:15:14'),(27,11,'proses_sablon','Status diperbarui ke Proses Sablon.','2026-11-12 00:39:27'),(28,12,'menunggu_desain','Pesanan baru dibuat via website. Menunggu verifikasi admin & pemeriksaan desain.','2026-11-12 00:42:49'),(29,12,'siap_diambil','dang cak wes mari','2026-11-12 00:43:58');
/*!40000 ALTER TABLE `order_status_histories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `orders`
--

DROP TABLE IF EXISTS `orders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `orders` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `customer_id` bigint(20) unsigned NOT NULL,
  `total_amount` decimal(12,2) NOT NULL DEFAULT 0.00,
  `status` enum('menunggu_desain','proses_sablon','finishing','siap_diambil') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'menunggu_desain',
  `payment_status` enum('belum','lunas') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'belum',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `orders_order_number_unique` (`order_number`),
  KEY `orders_customer_id_foreign` (`customer_id`),
  CONSTRAINT `orders_customer_id_foreign` FOREIGN KEY (`customer_id`) REFERENCES `customers` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `orders`
--

LOCK TABLES `orders` WRITE;
/*!40000 ALTER TABLE `orders` DISABLE KEYS */;
INSERT INTO `orders` VALUES (1,'ORD-20261102-001',1,1560000.00,'proses_sablon','lunas','2026-11-01 10:05:20','2026-11-02 10:05:20'),(2,'ORD-20261102-002',2,700000.00,'siap_diambil','lunas','2026-10-31 10:05:20','2026-11-02 10:05:20'),(3,'ORD-20261102-003',3,125000.00,'menunggu_desain','belum','2026-11-02 07:05:20','2026-11-02 10:05:20'),(4,'ORD-20261102-999',5,780000.00,'siap_diambil','lunas','2026-11-02 10:34:33','2026-11-08 19:54:17'),(5,'ORD-20261102-1000',6,65000.00,'siap_diambil','lunas','2026-11-02 11:08:31','2026-11-02 11:45:37'),(6,'ORD-20261104-001',7,25000.00,'siap_diambil','belum','2026-11-04 01:02:41','2026-11-04 01:03:14'),(7,'ORD-20261109-001',8,75000.00,'siap_diambil','lunas','2026-11-08 19:58:30','2026-11-09 09:09:12'),(8,'ORD-20261109-002',9,15000.00,'menunggu_desain','belum','2026-11-09 10:40:27','2026-11-09 10:40:27'),(9,'ORD-20261109-003',9,15000.00,'finishing','lunas','2026-11-09 11:17:14','2026-11-09 11:23:46'),(10,'ORD-20261110-001',10,65000.00,'finishing','lunas','2026-11-10 07:11:09','2026-11-10 07:11:58'),(11,'ORD-20261110-002',11,15000.00,'proses_sablon','belum','2026-11-10 09:15:14','2026-11-12 00:39:27'),(12,'ORD-20261112-001',9,75000.00,'siap_diambil','lunas','2026-11-12 00:42:49','2026-11-12 00:43:58');
/*!40000 ALTER TABLE `orders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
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
-- Table structure for table `products`
--

DROP TABLE IF EXISTS `products`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `products` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `category_id` bigint(20) unsigned NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `image` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `price` decimal(12,2) NOT NULL,
  `stock` int(11) NOT NULL DEFAULT 0,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `products_category_id_foreign` (`category_id`),
  CONSTRAINT `products_category_id_foreign` FOREIGN KEY (`category_id`) REFERENCES `categories` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `products`
--

LOCK TABLES `products` WRITE;
/*!40000 ALTER TABLE `products` DISABLE KEYS */;
INSERT INTO `products` VALUES (1,1,'Sablon Kaos Cotton Combed 30s','Sablon DTF / Plastisol Full Color berkualitas tinggi dengan bahan kaos adem dan nyaman.','products/1794560623_KatalogKaosNavyHDPModern.png',65000.00,250,'2026-11-02 10:05:20','2026-11-13 02:03:43'),(2,1,'Sablon Kaos Polo Lacoste Pique','Kaos polo berkerah kombinasi bordir komputer atau sablon plastisol elegan.','products/1793889778_2.png',85000.00,100,'2026-11-02 10:05:20','2026-11-05 07:42:58'),(3,2,'Cetak Banner / Spanduk Flexi 280gr','Bahan flexi china 280gsm cetak high-resolution tahan cuaca hujan dan panas.','products/1793889790_3.png',25000.00,500,'2026-11-02 10:05:20','2026-11-05 07:43:10'),(4,2,'Roll Up Banner 60x160cm Alumunium','Standing banner alumunium praktis untuk display promosi event dan pameran.','products/1793889823_4.png',185000.00,45,'2026-11-02 10:05:20','2026-11-05 07:43:43'),(5,3,'Cetak Brosur / Flyer A4 Art Paper 150gr','Kertas art paper glossy 150gsm full color 2 sisi resolusi tajam (harga per rim).','products/1793889833_5.png',350000.00,40,'2026-11-02 10:05:20','2026-11-05 07:43:53'),(6,4,'Sticker Vinyl / Bontax Die Cut','Stiker tahan air, anti sobek dengan potongan kiss-cut atau die-cut presisi.','products/1793889842_6.png',15000.00,800,'2026-11-02 10:05:20','2026-11-05 07:44:02'),(7,5,'Cetak Buku Softcover A5 Bookpaper','Jilid lem panas (perfect binding) cover laminasi doff / glossy.','products/1793889886_1.png',35000.00,150,'2026-11-02 10:05:20','2026-11-05 07:44:46');
/*!40000 ALTER TABLE `products` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `sessions`
--

DROP TABLE IF EXISTS `sessions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `sessions` (
  `id` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint(20) unsigned DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `payload` longtext COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int(11) NOT NULL,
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
INSERT INTO `sessions` VALUES ('2NYUF8GKriLXHCjZinSLkIOgPEdPh2TzCvQSkj3C',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJSZmdad2E0cWhRQjM0Z0FGNDRSRXoxZ3FVUjBGNEF6MXJZcDJ6RjlkIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nIiwicm91dGUiOiJjYXRhbG9nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563239),('Cet57xvQPHSUQTiV4o9l5J0TqMw9oeuWj4MB9lqY',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJ1Q0hqcUkxb1BnUndqa2cwRVozVFRZVG1XVXJlWDBxMzNqOVZFejBZIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nIiwicm91dGUiOiJjYXRhbG9nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563150),('CJCyS80WcEZsGSv5jvS3kC3nn722iTKGkZyYs7bO',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJaZ1duTTRLRUl4N2lpWWpRUmlRbThHSnk3UUU2ZlZqVmZuSHFBaEN3IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563247),('cl5D72GdlpPdJEUeNouZhbJQHPXoJvEcLdOh6eYc',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJLRWNqeVFuOTRlOGVid3haOWFibWVLRDlqczZlcG9BMFFZMUxRWGo0IiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563289),('RwQgBH8gLJY61azHR52lGTiay5K6vQw8RsZFYfzm',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJXY3hQQ0dVTkFseERWOGFJUHg2TGRhUFZZY3lLTWFwa1BhTUxicjBEIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwIiwicm91dGUiOiJob21lIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563131),('UDZQ3nPCde1F1ARPuuPA0rPTqqMEbDGMwm3xZTzh',NULL,'127.0.0.1','curl/8.9.1','eyJfdG9rZW4iOiJGdlhhNmZFZ3d2UXJBcEFmdDJ4Rk56aGJFRXdPZjNkUDZ2cUVJMXBJIiwiX3ByZXZpb3VzIjp7InVybCI6Imh0dHA6XC9cLzEyNy4wLjAuMTo4MDAwXC9rYXRhbG9nIiwicm91dGUiOiJjYXRhbG9nIn0sIl9mbGFzaCI6eyJvbGQiOltdLCJuZXciOltdfX0=',1794563289),('VCY1yAF3xdijPmQAIFyfaaUub2v0TurgHuRkqVVR',NULL,'127.0.0.1','Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/157.0.0.0 Safari/537.36','eyJfdG9rZW4iOiJsa3RYZGIwazdPU3R5ekk0aTVhOEJvbVBNZ0NmV0pHMGF3RFQ0S3U4IiwiX2ZsYXNoIjp7Im5ldyI6W10sIm9sZCI6W119LCJfcHJldmlvdXMiOnsidXJsIjoiaHR0cDpcL1wvMTI3LjAuMC4xOjgwMDBcL2xvZ2luIiwicm91dGUiOiJsb2dpbiJ9fQ==',1794560634);
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8 */;
CREATE TABLE `users` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('admin','owner') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'admin',
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Test User','test@example.com','admin','2026-11-02 09:20:01','$2y$12$6M5KcXSTqypVxl3uLs4gOeNa0UpKm6rr1H1D34BFZzIe7WDAgRNqG','ZS1PWAdKsk','2026-11-02 09:20:02','2026-11-02 09:20:02'),(2,'Admin CV Hari Dua Putra','admin@cvhari.dua','admin',NULL,'$2y$12$OdJu64i8mxyu105IH/1REO1Z.fGs8CAw/gpY3SHDPWi4Ze6nitUCi',NULL,'2026-11-02 10:05:20','2026-11-10 08:30:28'),(3,'Pimpinan CV Hari Dua Putra','pemilik@cvhari.dua','owner',NULL,'$2y$12$HAMQF04Ox0aS2Et6FpQOUeeufI1movc2OIn8w3jBLAKXxW3b5bmKm',NULL,'2026-11-02 10:05:20','2026-11-02 10:05:20');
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

-- Dump completed on 2026-11-13 16:48:26
