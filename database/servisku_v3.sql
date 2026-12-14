-- MySQL dump 10.13  Distrib 8.4.3, for Win64 (x86_64)
--
-- Host: 127.0.0.1    Database: servisku_db
-- ------------------------------------------------------
-- Server version	8.4.3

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
-- Current Database: `servisku_db`
--

CREATE DATABASE /*!32312 IF NOT EXISTS*/ `servisku_db` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */ /*!80016 DEFAULT ENCRYPTION='N' */;

USE `servisku_db`;

--
-- Table structure for table `cake_migrations`
--

DROP TABLE IF EXISTS `cake_migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cake_migrations` (
  `id` int NOT NULL AUTO_INCREMENT,
  `version` bigint NOT NULL,
  `migration_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `plugin` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `start_time` timestamp NULL DEFAULT NULL,
  `end_time` timestamp NULL DEFAULT NULL,
  `breakpoint` tinyint(1) NOT NULL DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `version_plugin_unique` (`version`,`plugin`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cake_migrations`
--

LOCK TABLES `cake_migrations` WRITE;
/*!40000 ALTER TABLE `cake_migrations` DISABLE KEYS */;
INSERT INTO `cake_migrations` VALUES (1,20261213000001,'InitialServisKuV3',NULL,'2026-12-13 23:32:23','2026-12-13 23:32:25',0);
/*!40000 ALTER TABLE `cake_migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `cake_seeds`
--

DROP TABLE IF EXISTS `cake_seeds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `cake_seeds` (
  `id` int NOT NULL AUTO_INCREMENT,
  `plugin` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `seed_name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `executed_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `cake_seeds`
--

LOCK TABLES `cake_seeds` WRITE;
/*!40000 ALTER TABLE `cake_seeds` DISABLE KEYS */;
INSERT INTO `cake_seeds` VALUES (1,NULL,'ServisKuSeed','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `cake_seeds` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `parts`
--

DROP TABLE IF EXISTS `parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `part_no` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `unit_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_parts_part_no` (`part_no`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `parts`
--

LOCK TABLES `parts` WRITE;
/*!40000 ALTER TABLE `parts` DISABLE KEYS */;
INSERT INTO `parts` VALUES (1,'EO-0W20-4L','Honda engine oil 0W-20 (4 L)',180.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,'OF-HND-15400','Honda genuine oil filter',38.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,'DW-14MM-AL','Aluminium drain plug washer 14mm',5.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,'CF-HND-80292','Honda cabin air filter',45.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,'CVTF-HCF2-4L','Honda HCF-2 CVT fluid (4 L)',148.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(6,'BP-FR-GN2','Front brake pad kit (City/Civic)',220.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(7,'SP-NGK-DILZ','NGK Laser Iridium spark plug',55.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(8,'WB-HND-SET','Silicone wiper blade pair',68.00,'2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `reminders`
--

DROP TABLE IF EXISTS `reminders`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `reminders` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint unsigned NOT NULL,
  `service_record_id` bigint unsigned DEFAULT NULL,
  `title` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `reminder_type` enum('date','mileage') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'mileage',
  `due_date` date DEFAULT NULL,
  `due_mileage` int unsigned DEFAULT NULL,
  `status` enum('open','done') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'open',
  `notified_at` timestamp NULL DEFAULT NULL,
  `completed_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `reminders_vehicle_id` (`vehicle_id`),
  KEY `reminders_service_record_id` (`service_record_id`),
  CONSTRAINT `reminders_service_record_id` FOREIGN KEY (`service_record_id`) REFERENCES `service_records` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `reminders_vehicle_id` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `reminders`
--

LOCK TABLES `reminders` WRITE;
/*!40000 ALTER TABLE `reminders` DISABLE KEYS */;
INSERT INTO `reminders` VALUES (1,1,1,'40,000 km periodic service','mileage','2027-04-04',40120,'open',NULL,NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,3,2,'30,000 km periodic service & road tax check','date','2026-12-28',29800,'open',NULL,NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,4,3,'60,000 km CVT & brake inspection','mileage','2027-03-22',60200,'open',NULL,NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,5,4,'Rear brake drum & fluid check (Overdue)','mileage','2026-12-01',61500,'open',NULL,NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,2,5,'10,000 km initial oil change','mileage','2026-11-28',10000,'done','2026-11-25 09:00:00','2026-11-28 11:30:00','2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `reminders` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_record_parts`
--

DROP TABLE IF EXISTS `service_record_parts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_record_parts` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `service_record_id` bigint unsigned NOT NULL,
  `part_id` bigint unsigned NOT NULL,
  `quantity` smallint unsigned NOT NULL DEFAULT '1',
  `unit_price` decimal(10,2) NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_record_parts_service_record_id` (`service_record_id`),
  KEY `service_record_parts_part_id` (`part_id`),
  CONSTRAINT `service_record_parts_part_id` FOREIGN KEY (`part_id`) REFERENCES `parts` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE,
  CONSTRAINT `service_record_parts_service_record_id` FOREIGN KEY (`service_record_id`) REFERENCES `service_records` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_record_parts`
--

LOCK TABLES `service_record_parts` WRITE;
/*!40000 ALTER TABLE `service_record_parts` DISABLE KEYS */;
INSERT INTO `service_record_parts` VALUES (1,1,1,1,180.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,1,2,1,38.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,1,3,1,5.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,1,4,1,45.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,2,1,1,180.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(6,2,2,1,38.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(7,2,3,1,5.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(8,3,1,1,180.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(9,3,2,1,38.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(10,3,3,1,5.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(11,3,5,1,148.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(12,3,7,4,55.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(13,4,6,1,220.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(14,5,2,1,38.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(15,5,3,1,5.00,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(16,6,8,1,68.00,'2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `service_record_parts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_records`
--

DROP TABLE IF EXISTS `service_records`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_records` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `vehicle_id` bigint unsigned NOT NULL,
  `workshop_id` bigint unsigned DEFAULT NULL,
  `service_type_id` bigint unsigned DEFAULT NULL,
  `invoice_no` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `service_date` date NOT NULL,
  `mileage` int unsigned NOT NULL,
  `technician_name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `labour_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `total_cost` decimal(10,2) NOT NULL DEFAULT '0.00',
  `payment_method` enum('cash','card','ewallet') COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `under_warranty` tinyint(1) NOT NULL DEFAULT '0',
  `notes` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service_records_invoice_no` (`invoice_no`),
  KEY `service_records_vehicle_id` (`vehicle_id`),
  KEY `service_records_workshop_id` (`workshop_id`),
  KEY `service_records_service_type_id` (`service_type_id`),
  CONSTRAINT `service_records_service_type_id` FOREIGN KEY (`service_type_id`) REFERENCES `service_types` (`id`) ON DELETE SET NULL ON UPDATE CASCADE,
  CONSTRAINT `service_records_vehicle_id` FOREIGN KEY (`vehicle_id`) REFERENCES `vehicles` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `service_records_workshop_id` FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_records`
--

LOCK TABLES `service_records` WRITE;
/*!40000 ALTER TABLE `service_records` DISABLE KEYS */;
INSERT INTO `service_records` VALUES (1,1,1,3,'INV-2026-10-0412','2026-10-04',30120,'Faizal',90.00,358.00,'card',1,'Check CVT fluid at 40k','2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,3,1,2,'INV-2026-08-0198','2026-08-18',19800,'Faizal',80.00,303.00,'ewallet',1,'Hybrid battery cooling fan inspected and clean.','2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,4,3,4,'INV-2026-09-0305','2026-09-22',50200,'Zulhilmi',180.00,771.00,'card',0,'Replaced CVT fluid & 4 iridium spark plugs.','2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,5,2,5,'INV-2026-11-0519','2026-11-14',60900,'Hafizuddin',75.00,295.00,'cash',0,'Front brake pads worn to 2mm. Replaced and bedded in.','2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,2,2,1,'INV-2026-11-0588','2026-11-28',12000,'Hafizuddin',35.00,78.00,'ewallet',1,'Chain tension adjusted and lubricated.','2026-12-13 23:32:56','2026-12-13 23:32:56'),(6,1,1,6,'INV-2026-12-0610','2026-12-06',38450,'Faizal',95.00,163.00,'card',0,'4-wheel alignment + wiper blade set replaced before monsoon.','2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `service_records` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `service_types`
--

DROP TABLE IF EXISTS `service_types`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `service_types` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `category` enum('periodic','repair','tyre','other') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'periodic',
  `interval_km` int unsigned DEFAULT NULL,
  `interval_months` smallint unsigned DEFAULT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_service_types_name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `service_types`
--

LOCK TABLES `service_types` WRITE;
/*!40000 ALTER TABLE `service_types` DISABLE KEYS */;
INSERT INTO `service_types` VALUES (1,'10,000 km periodic service','periodic',10000,6,'Engine oil, drain washer, 20-point safety inspection','2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,'20,000 km periodic service','periodic',10000,6,'Engine oil, oil filter, air filter check, brake check','2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,'30,000 km periodic service','periodic',10000,6,'Oil, filter, 30-point check','2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,'40,000 km major service','periodic',20000,12,'Engine oil, CVT transmission fluid HCF-2, spark plugs, cabin filter','2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,'Front brake pad replacement','repair',NULL,NULL,'Replace front brake pads, clean calipers, inspect rotor thickness','2026-12-13 23:32:56','2026-12-13 23:32:56'),(6,'4-wheel alignment & balancing','tyre',10000,6,'Computerised wheel alignment, 4-tyre balancing & rotation','2026-12-13 23:32:56','2026-12-13 23:32:56'),(7,'Aircond & cabin care service','other',NULL,12,'Aircond blower cleaning, refrigerant check, wiper & cabin filter','2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `service_types` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `workshop_id` bigint unsigned DEFAULT NULL,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `role` enum('owner','workshop','admin') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'owner',
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_users_email` (`email`),
  KEY `users_workshop_id` (`workshop_id`),
  CONSTRAINT `users_workshop_id` FOREIGN KEY (`workshop_id`) REFERENCES `workshops` (`id`) ON DELETE SET NULL ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,NULL,'Muhammadia Bin Muslimin','2023674252@student.uitm.edu.my','013-870 0610','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','owner',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,NULL,'System Administrator','admin@servisku.my','012-888 0001','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','admin',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,1,'Faizal Rosli','faizal@servisku.my','013-555 1020','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','workshop',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,2,'Hafizuddin Kamarul','hafiz@servisku.my','017-443 9921','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','workshop',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,NULL,'Adila Humaira Bt Ahmad Hawardy','2023672986@student.uitm.edu.my','019-223 3445','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','owner',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(6,NULL,'Moh Yassir Bin Bensaudi','2023652378@student.uitm.edu.my','016-334 4556','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','owner',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56'),(7,NULL,'Muhammad Syahkir Bin Mohamad Rosdi','2023870286@student.uitm.edu.my','012-345 6789','$2y$10$k26awYEJr5xElar16EMAxuK9as1MdqdCak7aCv4StJvnMWKoTxtJu','owner',NULL,'2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicle_models`
--

DROP TABLE IF EXISTS `vehicle_models`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicle_models` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `make` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `model` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `variant` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `vehicle_type` enum('car','motorcycle') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'car',
  `engine_cc` smallint unsigned DEFAULT NULL,
  `fuel_type` enum('petrol','hybrid','ev') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'petrol',
  `transmission` enum('manual','auto','cvt') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'cvt',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicle_models`
--

LOCK TABLES `vehicle_models` WRITE;
/*!40000 ALTER TABLE `vehicle_models` DISABLE KEYS */;
INSERT INTO `vehicle_models` VALUES (1,'Honda','City','1.5 V','car',1498,'petrol','cvt'),(2,'Honda','Civic','1.5 RS','car',1498,'petrol','cvt'),(3,'Honda','City Hatchback','1.5 e:HEV RS','car',1498,'hybrid','cvt'),(4,'Honda','e:N1','Electric SUV','car',NULL,'ev','auto'),(5,'Honda','RS-X','150 ABS','motorcycle',149,'petrol','manual'),(6,'Perodua','Myvi','1.5 AV','car',1496,'petrol','cvt');
/*!40000 ALTER TABLE `vehicle_models` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `vehicles`
--

DROP TABLE IF EXISTS `vehicles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `vehicles` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `vehicle_model_id` bigint unsigned NOT NULL,
  `plate` varchar(15) COLLATE utf8mb4_unicode_ci NOT NULL,
  `chassis_no` varchar(17) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `year` smallint unsigned NOT NULL,
  `colour` varchar(60) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `current_mileage` int unsigned NOT NULL DEFAULT '0',
  `road_tax_expiry` date DEFAULT NULL,
  `insurance_expiry` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_vehicles_plate` (`plate`),
  UNIQUE KEY `uk_vehicles_chassis_no` (`chassis_no`),
  KEY `vehicles_user_id` (`user_id`),
  KEY `vehicles_vehicle_model_id` (`vehicle_model_id`),
  CONSTRAINT `vehicles_user_id` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  CONSTRAINT `vehicles_vehicle_model_id` FOREIGN KEY (`vehicle_model_id`) REFERENCES `vehicle_models` (`id`) ON DELETE RESTRICT ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `vehicles`
--

LOCK TABLES `vehicles` WRITE;
/*!40000 ALTER TABLE `vehicles` DISABLE KEYS */;
INSERT INTO `vehicles` VALUES (1,1,1,'VKB 8821','MRHGN6880NP000001',2022,'Platinum White Pearl',38450,'2027-03-01','2027-03-01','2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,1,5,'BQM 4192','PMKKC0800NB004192',2023,'Trico Edition Red',12600,'2027-01-15','2027-01-15','2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,5,3,'WXY 7710','MRHGS3880PP007710',2024,'Ignite Red Metallic',21400,'2026-12-28','2026-12-28','2026-12-13 23:32:56','2026-12-13 23:32:56'),(4,6,2,'BQP 9032','MRHFE1880NP009032',2022,'Crystal Black Pearl',54300,'2027-06-15','2027-06-15','2026-12-13 23:32:56','2026-12-13 23:32:56'),(5,6,6,'VKA 4821','PM2M806S002004821',2021,'Granite Grey',62100,'2027-05-10','2027-05-10','2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `vehicles` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `workshops`
--

DROP TABLE IF EXISTS `workshops`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `workshops` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `postcode` char(5) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `city` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `state` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `is_authorised` tinyint(1) NOT NULL DEFAULT '0',
  `operating_hours` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `workshops`
--

LOCK TABLES `workshops` WRITE;
/*!40000 ALTER TABLE `workshops` DISABLE KEYS */;
INSERT INTO `workshops` VALUES (1,'Honda Authorised Service Centre','Jalan Utas 15/7','40200','Shah Alam','Selangor','03-5550 1234','service@example.test',1,'Mon-Sat 8:30-17:30','2026-12-13 23:32:56','2026-12-13 23:32:56'),(2,'ServisKu Auto Care Glenmarie','No. 12, Jalan Juruaudit U1/37','40150','Shah Alam','Selangor','03-5569 4410','glenmarie@servisku.my',0,'Mon-Sat 9:00-18:00','2026-12-13 23:32:56','2026-12-13 23:32:56'),(3,'Honda 3S Centre Petaling Jaya','Lot 19, Jalan Kemajuan','46200','Petaling Jaya','Selangor','03-7955 8800','pj3s@example.test',1,'Mon-Sun 8:30-17:30','2026-12-13 23:32:56','2026-12-13 23:32:56');
/*!40000 ALTER TABLE `workshops` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-13 23:32:56
