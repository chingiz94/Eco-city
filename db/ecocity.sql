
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
DROP TABLE IF EXISTS `applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `phone` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `team` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `direction_id` bigint unsigned DEFAULT NULL,
  `availability` json DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  `state` enum('pending','approved','rejected') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `reason` text COLLATE utf8mb4_unicode_ci,
  `user_id` bigint unsigned DEFAULT NULL,
  `pending_email` varchar(255) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if((`state` = _utf8mb4'pending'),`email`,NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `pending_email` (`pending_email`),
  KEY `user_id` (`user_id`),
  KEY `direction_id` (`direction_id`),
  KEY `state` (`state`,`created_at`),
  KEY `name` (`name`),
  KEY `email` (`email`),
  CONSTRAINT `applications_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `applications_ibfk_2` FOREIGN KEY (`direction_id`) REFERENCES `directions` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `applications` WRITE;
/*!40000 ALTER TABLE `applications` DISABLE KEYS */;
INSERT INTO `applications` (`id`, `created_at`, `updated_at`, `name`, `email`, `phone`, `team`, `direction_id`, `availability`, `comment`, `state`, `reason`, `user_id`) VALUES (1,'2026-12-17 10:02:14','2026-12-17 10:02:14','Анна Степанова','guest0@ecocity.wsk','+77020001000',NULL,1,'[\"Выходные дни\"]',NULL,'pending',NULL,NULL),(2,'2026-12-17 10:02:14','2026-12-17 10:02:14','Егор Иванов','guest1@ecocity.wsk','+77020001001','Листопад',1,'[\"Выходные дни\"]',NULL,'pending',NULL,NULL),(3,'2026-12-17 10:02:14','2026-12-17 10:02:14','Зарина Ким','guest2@ecocity.wsk','+77020001002','Новые лица',1,'[\"Выходные дни\"]',NULL,'pending',NULL,NULL),(4,'2026-12-17 10:02:14','2026-12-17 10:02:14','Юлия Смирнова','user29@ecocity.wsk','+77010001029',NULL,1,'[\"Выходные дни\"]',NULL,'approved',NULL,29),(5,'2026-12-17 10:02:14','2026-12-17 10:02:14','Алиса Зуева','guest4@ecocity.wsk','+77020001004',NULL,1,'[\"Выходные дни\"]',NULL,'rejected','Данные не подтверждены',NULL);
/*!40000 ALTER TABLE `applications` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `audits`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `audits` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_id` bigint unsigned DEFAULT NULL,
  `action` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `entity` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `object_id` bigint unsigned DEFAULT NULL,
  `before_data` json DEFAULT NULL,
  `after_data` json DEFAULT NULL,
  `ip` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`),
  KEY `action` (`action`),
  KEY `entity` (`entity`),
  KEY `created_at` (`created_at`),
  CONSTRAINT `audits_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `audits` WRITE;
/*!40000 ALTER TABLE `audits` DISABLE KEYS */;
/*!40000 ALTER TABLE `audits` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `cache` WRITE;
/*!40000 ALTER TABLE `cache` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `cache_locks` WRITE;
/*!40000 ALTER TABLE `cache_locks` DISABLE KEYS */;
/*!40000 ALTER TABLE `cache_locks` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `directions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `directions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name` varchar(120) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `picture` varchar(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `directions` WRITE;
/*!40000 ALTER TABLE `directions` DISABLE KEYS */;
INSERT INTO `directions` VALUES (1,'2026-12-17 10:02:13','2026-12-17 10:02:13','Уборка парков и скверов','park'),(2,'2026-12-17 10:02:13','2026-12-17 10:02:13','Очистка берегов водоёмов','river'),(3,'2026-12-17 10:02:13','2026-12-17 10:02:13','Уборка городских улиц','street'),(4,'2026-12-17 10:02:13','2026-12-17 10:02:13','Озеленение территорий','greening');
/*!40000 ALTER TABLE `directions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `events`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `events` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name` varchar(150) COLLATE utf8mb4_unicode_ci NOT NULL,
  `direction_id` bigint unsigned NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `address` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `starts` datetime NOT NULL,
  `ends` datetime NOT NULL,
  `opens` datetime NOT NULL,
  `closes` datetime NOT NULL,
  `capacity` int NOT NULL,
  `state` enum('draft','open','closed','done','cancelled') COLLATE utf8mb4_unicode_ci DEFAULT 'draft',
  `reason` text COLLATE utf8mb4_unicode_ci,
  `picture` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `version` int DEFAULT '1',
  `closed_deadline` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `direction_id` (`direction_id`),
  KEY `state` (`state`,`starts`),
  KEY `starts` (`starts`),
  KEY `closes` (`closes`),
  KEY `name` (`name`),
  KEY `address` (`address`),
  CONSTRAINT `events_ibfk_1` FOREIGN KEY (`direction_id`) REFERENCES `directions` (`id`),
  CONSTRAINT `events_chk_1` CHECK ((`capacity` > 0)),
  CONSTRAINT `events_chk_2` CHECK ((`ends` > `starts`)),
  CONSTRAINT `events_chk_3` CHECK ((`closes` >= `opens`))
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `events` WRITE;
/*!40000 ALTER TABLE `events` DISABLE KEYS */;
INSERT INTO `events` VALUES (1,'2026-11-07 10:02:13','2026-12-17 10:02:14','Субботник в Центральном парке',1,'Соберём мусор вдоль дорожек и очистим газоны от сухих веток. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Центральный парк, главный вход','2026-12-24 05:00:00','2026-12-24 09:00:00','2026-12-12 10:02:13','2026-12-22 10:02:13',20,'open',NULL,NULL,1,NULL),(2,'2026-11-07 10:02:13','2026-12-17 10:02:14','Очистка берега реки Есиль',2,'Пройдём вдоль воды, соберём пластик и рассортируем находки. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Набережная Есиля, мост Атырау','2026-12-24 08:00:00','2026-12-24 12:00:00','2026-12-12 10:02:13','2026-12-23 10:02:13',15,'open',NULL,NULL,1,NULL),(3,'2026-11-07 10:02:13','2026-12-17 10:02:14','Чистые улицы Старого города',3,'Очистим тротуары и дворы от мусора и старых объявлений. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Улица Кенесары, 40','2026-12-29 04:00:00','2026-12-29 07:00:00','2026-12-14 10:02:13','2026-12-27 10:02:13',10,'open',NULL,NULL,1,NULL),(4,'2026-11-07 10:02:13','2026-12-17 10:02:14','Высадка деревьев в сквере Победы',4,'Посадим саженцы и подготовим лунки для полива. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Сквер Победы','2026-12-19 05:00:00','2026-12-19 10:00:00','2026-12-07 10:02:13','2026-12-16 10:02:13',30,'closed',NULL,NULL,1,'2026-12-16 10:02:13'),(5,'2026-11-07 10:02:13','2026-12-17 10:02:14','Весенняя уборка набережной',2,'Пройдём вдоль воды, соберём пластик и рассортируем находки. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Набережная, причал','2026-11-27 05:00:00','2026-11-27 08:00:00','2026-11-12 10:02:13','2026-11-25 10:02:13',25,'done',NULL,NULL,1,'2026-11-25 10:02:13'),(6,'2026-11-07 10:02:13','2026-12-17 10:02:14','Эко-марафон',3,'Очистим тротуары и дворы от мусора и старых объявлений. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Площадь Республики','2027-01-01 03:00:00','2027-01-01 07:00:00','2026-12-07 10:02:13','2026-12-27 10:02:13',50,'cancelled','Неблагоприятный прогноз погоды: штормовое предупреждение',NULL,1,NULL),(7,'2026-11-07 10:02:13','2026-12-17 10:02:14','Озеленение школьного двора',4,'Посадим саженцы и подготовим лунки для полива. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Школа № 5','2027-01-16 05:00:00','2027-01-16 08:00:00','2026-12-22 10:02:13','2027-01-11 10:02:13',20,'draft',NULL,NULL,1,NULL),(8,'2026-11-07 10:02:13','2026-12-17 10:02:14','Уборка лесопарка',1,'Соберём мусор вдоль дорожек и очистим газоны от сухих веток. Инвентарь выдадим на месте. Возьмите воду и удобную обувь.','Лесопарк, западная аллея','2027-01-11 05:00:00','2027-01-11 09:00:00','2026-12-19 10:02:13','2027-01-06 10:02:13',40,'open',NULL,NULL,1,NULL);
/*!40000 ALTER TABLE `events` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `failed_jobs` WRITE;
/*!40000 ALTER TABLE `failed_jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `failed_jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `invites`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `invites` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `team_id` bigint unsigned NOT NULL,
  `digest` char(64) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `expires` datetime DEFAULT NULL,
  `uses` int DEFAULT '0',
  `quota` int DEFAULT NULL,
  `revoked` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `digest` (`digest`),
  KEY `team_id` (`team_id`),
  CONSTRAINT `invites_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `invites` WRITE;
/*!40000 ALTER TABLE `invites` DISABLE KEYS */;
INSERT INTO `invites` VALUES (1,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,'cbd8f1b417015a1fc501b5f27bf3ec16a9d7bf1339ee6a2d7010785cbfd72049','2026-12-20 10:02:13',0,5,0),(2,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,'81c799a9f61191b9b7fd95abc388644848070f5c6e54e6716675239ea526ae04','2026-12-16 10:02:13',0,5,0);
/*!40000 ALTER TABLE `invites` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `job_batches` WRITE;
/*!40000 ALTER TABLE `job_batches` DISABLE KEYS */;
/*!40000 ALTER TABLE `job_batches` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
/*!40000 ALTER TABLE `jobs` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `memberships`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `memberships` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `team_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `captain` tinyint(1) DEFAULT '0',
  `ended` datetime DEFAULT NULL,
  `reason` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `active_user` bigint unsigned GENERATED ALWAYS AS (if((`ended` is null),`user_id`,NULL)) STORED,
  `leader` bigint unsigned GENERATED ALWAYS AS (if(((0 <> `captain`) and (`ended` is null)),`team_id`,NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `active_user` (`active_user`),
  UNIQUE KEY `leader` (`leader`),
  KEY `user_id` (`user_id`),
  KEY `team_id` (`team_id`,`ended`),
  CONSTRAINT `memberships_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `memberships_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `memberships` WRITE;
/*!40000 ALTER TABLE `memberships` DISABLE KEYS */;
INSERT INTO `memberships` (`id`, `created_at`, `updated_at`, `team_id`, `user_id`, `captain`, `ended`, `reason`) VALUES (1,'2026-11-07 10:02:13','2026-12-17 10:02:14',1,1,1,NULL,NULL),(2,'2026-11-07 10:02:13','2026-12-17 10:02:14',1,2,0,NULL,NULL),(3,'2026-11-07 10:02:13','2026-12-17 10:02:14',1,3,0,NULL,NULL),(4,'2026-11-07 10:02:13','2026-12-17 10:02:14',1,4,0,NULL,NULL),(5,'2026-12-07 10:02:13','2026-12-17 10:02:14',1,5,0,NULL,NULL),(6,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,6,1,NULL,NULL),(7,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,7,0,NULL,NULL),(8,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,8,0,NULL,NULL),(9,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,9,0,NULL,NULL),(10,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,10,0,NULL,NULL),(11,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,11,0,NULL,NULL),(12,'2026-11-07 10:02:13','2026-12-17 10:02:14',2,12,0,NULL,NULL),(13,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,13,1,NULL,NULL),(14,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,14,0,NULL,NULL),(15,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,15,0,NULL,NULL),(16,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,16,0,NULL,NULL),(17,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,17,0,NULL,NULL),(18,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,18,0,NULL,NULL),(19,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,19,0,NULL,NULL),(20,'2026-11-07 10:02:13','2026-12-17 10:02:14',3,20,0,NULL,NULL),(21,'2026-11-07 10:02:13','2026-12-17 10:02:14',4,21,1,NULL,NULL),(22,'2026-11-07 10:02:13','2026-12-17 10:02:14',4,22,0,NULL,NULL),(23,'2026-11-07 10:02:13','2026-12-17 10:02:14',4,23,0,NULL,NULL),(24,'2026-11-07 10:02:13','2026-12-17 10:02:14',5,24,1,NULL,NULL),(25,'2026-11-07 10:02:13','2026-12-17 10:02:14',5,25,0,NULL,NULL),(26,'2026-11-07 10:02:13','2026-12-17 10:02:14',6,26,1,NULL,NULL),(27,'2026-11-07 10:02:13','2026-12-17 10:02:14',7,27,1,'2026-11-17 10:02:13','Команда расформирована');
/*!40000 ALTER TABLE `memberships` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `migrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `migrations` (
  `id` int unsigned NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1),(2,'0001_01_01_000001_create_cache_table',1),(3,'0001_01_01_000002_create_jobs_table',1),(4,'2026_01_01_000000_platform',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `notices`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `notices` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `user_id` bigint unsigned NOT NULL,
  `message` text COLLATE utf8mb4_unicode_ci,
  `seen` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  KEY `user_id` (`user_id`,`seen`,`created_at`),
  CONSTRAINT `notices_ibfk_1` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `notices` WRITE;
/*!40000 ALTER TABLE `notices` DISABLE KEYS */;
INSERT INTO `notices` VALUES (1,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,'Заявка на вступление в команду',0),(2,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,'Вы в листе ожидания',0),(3,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,'Регистрация в парке подтверждена',1);
/*!40000 ALTER TABLE `notices` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `participants`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `participants` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `registration_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `present` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `registration_id` (`registration_id`,`user_id`),
  KEY `user_id` (`user_id`),
  KEY `present` (`present`),
  CONSTRAINT `participants_ibfk_1` FOREIGN KEY (`registration_id`) REFERENCES `registrations` (`id`) ON DELETE CASCADE,
  CONSTRAINT `participants_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=58 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `participants` WRITE;
/*!40000 ALTER TABLE `participants` DISABLE KEYS */;
INSERT INTO `participants` VALUES (1,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,1,0),(2,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,2,0),(3,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,3,0),(4,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,4,0),(5,'2026-12-17 10:02:14','2026-12-17 10:02:14',1,5,0),(6,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,6,0),(7,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,7,0),(8,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,8,0),(9,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,9,0),(10,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,10,0),(11,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,11,0),(12,'2026-12-17 10:02:14','2026-12-17 10:02:14',2,12,0),(13,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,13,0),(14,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,14,0),(15,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,15,0),(16,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,16,0),(17,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,17,0),(18,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,18,0),(19,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,19,0),(20,'2026-12-17 10:02:14','2026-12-17 10:02:14',3,20,0),(21,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,13,0),(22,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,14,0),(23,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,15,0),(24,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,16,0),(25,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,17,0),(26,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,18,0),(27,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,19,0),(28,'2026-12-17 10:02:14','2026-12-17 10:02:14',4,20,0),(29,'2026-12-17 10:02:14','2026-12-17 10:02:14',5,1,0),(30,'2026-12-17 10:02:14','2026-12-17 10:02:14',5,2,0),(31,'2026-12-17 10:02:14','2026-12-17 10:02:14',5,3,0),(32,'2026-12-17 10:02:14','2026-12-17 10:02:14',5,4,0),(33,'2026-12-17 10:02:14','2026-12-17 10:02:14',5,5,0),(34,'2026-12-17 10:02:14','2026-12-17 10:02:14',6,21,0),(35,'2026-12-17 10:02:14','2026-12-17 10:02:14',6,22,0),(36,'2026-12-17 10:02:14','2026-12-17 10:02:14',6,23,0),(37,'2026-12-17 10:02:14','2026-12-17 10:02:14',7,24,0),(38,'2026-12-17 10:02:14','2026-12-17 10:02:14',7,25,0),(39,'2026-12-17 10:02:14','2026-12-17 10:02:14',8,1,1),(40,'2026-12-17 10:02:14','2026-12-17 10:02:14',8,2,1),(41,'2026-12-17 10:02:14','2026-12-17 10:02:14',8,3,1),(42,'2026-12-17 10:02:14','2026-12-17 10:02:14',8,4,1),(43,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,13,1),(44,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,14,1),(45,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,15,1),(46,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,16,1),(47,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,17,1),(48,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,18,1),(49,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,19,0),(50,'2026-12-17 10:02:14','2026-12-17 10:02:14',9,20,0),(51,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,6,0),(52,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,7,0),(53,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,8,0),(54,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,9,0),(55,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,10,0),(56,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,11,0),(57,'2026-12-17 10:02:14','2026-12-17 10:02:14',10,12,0);
/*!40000 ALTER TABLE `participants` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `password_reset_tokens` WRITE;
/*!40000 ALTER TABLE `password_reset_tokens` DISABLE KEYS */;
/*!40000 ALTER TABLE `password_reset_tokens` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `registrations`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `registrations` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `team_id` bigint unsigned NOT NULL,
  `event_id` bigint unsigned NOT NULL,
  `state` enum('confirmed','waiting','cancelled','excluded','aborted','expired') COLLATE utf8mb4_unicode_ci NOT NULL,
  `reason` text COLLATE utf8mb4_unicode_ci,
  `active_team` bigint unsigned GENERATED ALWAYS AS (if((`state` in (_utf8mb4'confirmed',_utf8mb4'waiting')),`team_id`,NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `event_id` (`event_id`,`active_team`),
  KEY `team_id` (`team_id`),
  KEY `event_id_2` (`event_id`,`state`,`created_at`),
  KEY `state` (`state`),
  CONSTRAINT `registrations_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `registrations_ibfk_2` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `registrations` WRITE;
/*!40000 ALTER TABLE `registrations` DISABLE KEYS */;
INSERT INTO `registrations` (`id`, `created_at`, `updated_at`, `team_id`, `event_id`, `state`, `reason`) VALUES (1,'2026-12-13 10:02:13','2026-12-17 10:02:14',1,1,'confirmed',NULL),(2,'2026-12-13 10:02:13','2026-12-17 10:02:14',2,1,'confirmed',NULL),(3,'2026-12-13 10:02:13','2026-12-17 10:02:14',3,2,'confirmed',NULL),(4,'2026-12-15 10:02:13','2026-12-17 10:02:14',3,3,'confirmed',NULL),(5,'2026-12-15 10:02:13','2026-12-17 10:02:14',1,3,'waiting',NULL),(6,'2026-12-08 10:02:13','2026-12-17 10:02:14',4,4,'confirmed',NULL),(7,'2026-12-08 10:02:13','2026-12-17 10:02:14',5,4,'confirmed',NULL),(8,'2026-11-13 10:02:13','2026-12-17 10:02:14',1,5,'confirmed',NULL),(9,'2026-11-13 10:02:13','2026-12-17 10:02:14',3,5,'confirmed',NULL),(10,'2026-12-08 10:02:13','2026-12-17 10:02:14',2,6,'aborted',NULL);
/*!40000 ALTER TABLE `registrations` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `requests`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `requests` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `team_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `state` enum('pending','approved','rejected','withdrawn','void') COLLATE utf8mb4_unicode_ci DEFAULT 'pending',
  `comment` text COLLATE utf8mb4_unicode_ci,
  `pending_user` bigint unsigned GENERATED ALWAYS AS (if((`state` = _utf8mb4'pending'),`user_id`,NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `team_id` (`team_id`,`pending_user`),
  KEY `user_id` (`user_id`),
  KEY `state` (`state`),
  CONSTRAINT `requests_ibfk_1` FOREIGN KEY (`team_id`) REFERENCES `teams` (`id`),
  CONSTRAINT `requests_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `requests` WRITE;
/*!40000 ALTER TABLE `requests` DISABLE KEYS */;
INSERT INTO `requests` (`id`, `created_at`, `updated_at`, `team_id`, `user_id`, `state`, `comment`) VALUES (1,'2026-12-16 10:02:13','2026-12-17 08:02:14',4,27,'pending',NULL),(2,'2026-12-16 10:02:13','2026-12-17 08:02:14',1,28,'pending',NULL),(3,'2026-12-16 10:02:13','2026-12-17 08:02:14',3,28,'pending',NULL),(4,'2026-12-16 10:02:13','2026-12-17 08:02:14',2,29,'rejected',NULL);
/*!40000 ALTER TABLE `requests` ENABLE KEYS */;
UNLOCK TABLES;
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

LOCK TABLES `sessions` WRITE;
/*!40000 ALTER TABLE `sessions` DISABLE KEYS */;
/*!40000 ALTER TABLE `sessions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `teams`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `teams` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `description` text COLLATE utf8mb4_unicode_ci,
  `ended` datetime DEFAULT NULL,
  `active_name` varchar(50) COLLATE utf8mb4_unicode_ci GENERATED ALWAYS AS (if((`ended` is null),trim(regexp_replace(`name`,_utf8mb4'[[:space:]]+',_utf8mb4' ')),NULL)) STORED,
  PRIMARY KEY (`id`),
  UNIQUE KEY `active_name` (`active_name`),
  KEY `ended` (`ended`),
  KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `teams` WRITE;
/*!40000 ALTER TABLE `teams` DISABLE KEYS */;
INSERT INTO `teams` (`id`, `created_at`, `updated_at`, `name`, `description`, `ended`) VALUES (1,'2026-11-02 10:02:13','2026-12-17 10:02:14','Зелёный патруль','Вместе заботимся о зелёных уголках Астаны.',NULL),(2,'2026-11-02 10:02:13','2026-12-17 10:02:14','Чистый берег','Вместе заботимся о зелёных уголках Астаны.',NULL),(3,'2026-11-02 10:02:13','2026-12-17 10:02:14','Эко-десант','Вместе заботимся о зелёных уголках Астаны.',NULL),(4,'2026-11-02 10:02:13','2026-12-17 10:02:14','Листопад','Вместе заботимся о зелёных уголках Астаны.',NULL),(5,'2026-11-02 10:02:13','2026-12-17 10:02:14','Городские садовники','Вместе заботимся о зелёных уголках Астаны.',NULL),(6,'2026-11-02 10:02:13','2026-12-17 10:02:14','Одиночка','Вместе заботимся о зелёных уголках Астаны.',NULL),(7,'2026-11-02 10:02:13','2026-12-17 10:02:14','Старая гвардия','Вместе заботимся о зелёных уголках Астаны.','2026-11-17 10:02:13');
/*!40000 ALTER TABLE `teams` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `transitions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `transitions` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `created_at` datetime DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `event_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned DEFAULT NULL,
  `previous` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `state` varchar(20) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `comment` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`),
  KEY `event_id` (`event_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `transitions_ibfk_1` FOREIGN KEY (`event_id`) REFERENCES `events` (`id`) ON DELETE CASCADE,
  CONSTRAINT `transitions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `transitions` WRITE;
/*!40000 ALTER TABLE `transitions` DISABLE KEYS */;
INSERT INTO `transitions` VALUES (1,'2026-12-12 10:02:13','2026-12-17 10:02:14',1,31,'draft','open',NULL),(2,'2026-12-12 10:02:13','2026-12-17 10:02:14',2,31,'draft','open',NULL),(3,'2026-12-14 10:02:13','2026-12-17 10:02:14',3,31,'draft','open',NULL),(4,'2026-12-07 10:02:13','2026-12-17 10:02:14',4,31,'draft','open',NULL),(5,'2026-12-16 10:02:13','2026-12-17 10:02:14',4,31,'open','closed',NULL),(6,'2026-11-12 10:02:13','2026-12-17 10:02:14',5,31,'draft','open',NULL),(7,'2026-11-25 10:02:13','2026-12-17 10:02:14',5,31,'open','closed',NULL),(8,'2026-11-28 10:02:13','2026-12-17 10:02:14',5,31,'closed','done',NULL),(9,'2026-12-07 10:02:13','2026-12-17 10:02:14',6,31,'draft','open',NULL),(10,'2026-12-16 10:02:13','2026-12-17 10:02:14',6,31,'open','cancelled','Неблагоприятный прогноз погоды: штормовое предупреждение'),(11,'2026-12-16 10:02:13','2026-12-17 10:02:14',8,31,'draft','open',NULL);
/*!40000 ALTER TABLE `transitions` ENABLE KEYS */;
UNLOCK TABLES;
DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `phone` varchar(12) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `admin` tinyint(1) DEFAULT '0',
  `blocked` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `temporary` tinyint(1) DEFAULT '0',
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`),
  UNIQUE KEY `phone` (`phone`),
  KEY `name` (`name`),
  KEY `created_at` (`created_at`),
  KEY `blocked` (`blocked`(10))
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Алия Омарова','user01@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001001',0,NULL,0),(2,'Ерлан Султанов','user02@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001002',0,NULL,0),(3,'Марат Ким','user03@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001003',0,NULL,0),(4,'Мария Волкова','user04@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001004',0,NULL,0),(5,'Илья Попов','user05@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001005',0,NULL,0),(6,'Алексей Семёнов','user06@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001006',0,NULL,0),(7,'Алина Петрова','user07@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001007',0,NULL,0),(8,'Елена Романова','user08@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001008',0,NULL,0),(9,'Олег Белов','user09@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001009',0,NULL,0),(10,'Дина Алиева','user10@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001010',0,NULL,0),(11,'Аскар Жумаев','user11@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001011',0,NULL,0),(12,'Дарья Котова','user12@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001012',0,NULL,0),(13,'Никита Миронов','user13@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001013',0,NULL,0),(14,'Арман Ахметов','user14@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001014',0,NULL,0),(15,'Иван Андреев','user15@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001015',0,NULL,0),(16,'Тимур Муратов','user16@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001016',0,NULL,0),(17,'Нина Ли','user17@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001017',0,NULL,0),(18,'Диана Павлова','user18@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001018',0,NULL,0),(19,'Ольга Соколова','user19@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001019',0,NULL,0),(20,'Михаил Васин','user20@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001020',0,NULL,0),(21,'Карина Власова','user21@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001021',0,NULL,0),(22,'Андрей Орлов','user22@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001022',0,NULL,0),(23,'Сергей Кузнецов','user23@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001023',0,NULL,0),(24,'Дана Садыкова','user24@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001024',0,NULL,0),(25,'Руслан Исаев','user25@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001025',0,NULL,0),(26,'Айдана Каримова','user26@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001026',0,NULL,0),(27,'Алихан Касымов','user27@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001027',0,NULL,0),(28,'Жанна Нурова','user28@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001028',0,NULL,0),(29,'Юлия Смирнова','user29@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001029',0,NULL,0),(30,'Игорь Пак','user30@ecocity.wsk',NULL,'$2y$12$yNS4MkR9K0fJUei6XY.ZD.vBE6Qn5/m1GHHsOtZ77Kt1JZNW.0xre',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001030',0,'Нарушение правил сообщества',0),(31,'Администратор EcoCity','admin@ecocity.wsk',NULL,'$2y$12$4vGNw56xLXHZrMSfBBhwcu6qfe/ZVYlwi.WOWjZzxvx4qXD9a4xgm',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001031',1,NULL,0),(32,'Второй администратор','admin2@ecocity.wsk',NULL,'$2y$12$XGh/C.wzF68UTU5eF9CQKu5EpEI6sz/AIi8pUFFYTTVuT89oRM2HC',NULL,'2026-10-18 10:02:13','2026-11-07 10:02:13','+77010001032',1,NULL,0);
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

