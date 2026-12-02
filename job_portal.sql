-- MySQL dump 10.13  Distrib 8.0.45, for Win64 (x86_64)
--
-- Host: localhost    Database: job_portal
-- ------------------------------------------------------
-- Server version	8.0.45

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
-- Table structure for table `categories`
--

DROP TABLE IF EXISTS `categories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categories` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `status` tinyint(1) NOT NULL DEFAULT '1',
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categories`
--

LOCK TABLES `categories` WRITE;
/*!40000 ALTER TABLE `categories` DISABLE KEYS */;
INSERT INTO `categories` VALUES (1,'Engineering',1,'2026-11-08 10:47:02','2026-11-08 10:47:02'),(2,'Accountant',1,'2026-11-08 10:47:02','2026-11-08 10:47:02'),(3,'Health care',1,'2026-11-08 10:47:02','2026-11-08 10:47:02'),(4,'Information Technology',1,'2026-11-08 10:47:02','2026-11-08 10:47:02'),(5,'Education',1,'2026-11-08 10:47:02','2026-11-08 10:47:02'),(6,'Sales and Marketing',1,'2026-11-08 10:47:02','2026-11-08 10:47:02');
/*!40000 ALTER TABLE `categories` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `job_applications`
--

DROP TABLE IF EXISTS `job_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `job_applications` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `job_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `employer_id` bigint unsigned NOT NULL,
  `applied_date` date DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `job_applications`
--

LOCK TABLES `job_applications` WRITE;
/*!40000 ALTER TABLE `job_applications` DISABLE KEYS */;
INSERT INTO `job_applications` VALUES (1,8,5,2,'2026-11-26',1,'2026-11-25 23:38:41','2026-11-30 19:32:59'),(2,6,5,2,'2026-12-01',0,'2026-11-30 20:19:54','2026-11-30 20:19:54'),(4,2,3,2,'2026-12-01',0,'2026-12-01 06:49:28','2026-12-01 06:49:28'),(5,4,3,2,'2026-12-01',0,'2026-12-01 06:50:56','2026-12-01 06:50:56'),(6,6,7,2,'2026-12-01',0,'2026-12-01 06:59:54','2026-12-01 06:59:54'),(7,8,7,2,'2026-12-01',0,'2026-12-01 07:10:49','2026-12-01 07:10:49'),(8,2,7,2,'2026-12-01',0,'2026-12-01 07:16:39','2026-12-01 07:16:39'),(9,4,7,2,'2026-12-01',0,'2026-12-01 07:18:14','2026-12-01 07:18:14'),(10,6,8,2,'2026-12-01',0,'2026-12-01 07:50:25','2026-12-01 07:50:25'),(11,9,5,9,'2026-12-01',1,'2026-12-01 08:09:11','2026-12-01 08:16:05');
/*!40000 ALTER TABLE `job_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `jobs`
--

DROP TABLE IF EXISTS `jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `user_id` bigint unsigned NOT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `job_type` varchar(100) NOT NULL,
  `experience` varchar(100) NOT NULL,
  `salary` varchar(100) DEFAULT NULL,
  `location` varchar(255) NOT NULL,
  `vacancy` int NOT NULL,
  `benefits` text,
  `qualification` text NOT NULL,
  `description` text,
  `keywords` text,
  `company_name` varchar(255) NOT NULL,
  `company_location` varchar(255) NOT NULL,
  `website` varchar(255) NOT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `status` tinyint NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `jobs`
--

LOCK TABLES `jobs` WRITE;
/*!40000 ALTER TABLE `jobs` DISABLE KEYS */;
INSERT INTO `jobs` VALUES (2,2,'Sales & Service Engineer','1','full-time','entry','Not Disclosed','Dhaka',2,'The company may provide additional benefits according to its employment policy.','Candidates should have a B.Sc. in Electrical & Electronics Engineering (EEE) or Mechanical Engineering.','The selected candidate will install and maintain engineering equipment, provide technical support to customers, troubleshoot equipment problems, and explain technical products to clients.','Sales, Engineering, services','Advance Technology System (ATS)','Dhaka','https://www.ats-ati.com/','2026-11-25 10:44:04','2026-11-25 10:44:04',1),(3,2,'Junior Software Developer','1','full-time','entry','Not Discloesd','Dhaka, BD',2,'Senior mentorship, practical project experience, and opportunities to develop professional programming skills.','Computer Science, ICT, or a related technical background with basic JavaScript, React, Python, Git, HTML, CSS, and REST API knowledge.','Develop application features, fix software bugs, work with senior developers, and participate in code reviews','SW, software, engineer','Software Chambe','Dhaka, BD','https://softwarechamber.com/','2026-11-25 10:58:58','2026-11-25 10:58:58',1),(4,2,'Associate Backend Developer (Python/Django)','1','full-time','Mid Level','Not disclosed','Dhaka, BD',4,'Senior mentorship and hands-on enterprise software development experience.','Relevant software engineering or computer science background, with Python, Django, backend development, and database knowledge.','Develop backend services, optimize database queries, and participate in production deployment','developer, software, web','Intelligent Systems Solutions Ltd. (ISSL)','Dhaka, BD','https://intelligentsystemsltd.com/','2026-11-25 22:18:06','2026-11-25 22:18:06',1),(5,2,'Trainee Engineer – S&B Enameling','1','full-time','Entry Level','Not Disclosed','Savar EPZ, Dhaka',1,'Salary and additional benefits are not disclosed in the listing','Diploma in Mechanical Engineering or Diploma in Chemical Engineering.','Handle machine maintenance, production monitoring, machine operation, quality control, risk assessment, and safety management.','trainee, Engineer, S and B','YKK Bangladesh Pte Ltd','Savar EPZ, Dhaka','https://bdjobs.com/h/','2026-11-25 22:34:28','2026-11-25 22:34:28',1),(6,2,'Junior / Fresher Flutter Developer','4','full-time','Entry Level','500–700','Remote, Bangladesh',3,'Two festival bonuses annually, internet and home-office stipend, and biannual performance reviews with salary increments.','Practical Flutter and Dart knowledge, Git/GitHub, REST API integration, and personal mobile projects.','Build Android and iOS applications, implement user interfaces, integrate APIs, fix bugs, and improve application performance.','junior, flutter, mobile','Cardamom Agency','Remote, Bangladesh','https://www.cardamom.agency/','2026-11-25 22:52:15','2026-11-25 22:52:15',1),(7,2,'Machine Learning Engineering Intern – Recommendation Systems','1','full-time','Entry Level','Not Disclosed','Worldwide',3,'Not disclosed','Relevant programming and machine learning fundamentals; detailed requirements need confirmation from the employer.','Work on recommendation systems and machine learning engineering.','machinelearning, engineering,','Hook','Worldwide','https://aworkado.co/remote/software-engineering/entry-level','2026-11-25 23:04:19','2026-11-25 23:04:19',1),(8,2,'Data Analyst Intern','4','remote','Entry Level','Not Disclosed','Worldwide, explicitly including Bangladesh',3,'Practical experience working with an international data team and mentorship from experienced data professional','Currently pursuing a final-year degree or recently graduated in Computer Science, ICT, Engineering, Data Science, Statistics, or a related discipline.\r\n\r\n\r\n\r\n\r\n\r\nRequired skills: Python, SQL, data cleaning, and analytical thinking.','Assist data analysts and data scientists with data queries, dashboard maintenance, data-source integration, automated reporting, and quality checks.','Data analyst, remote, job, IT','Portcast · Remote internship','Worldwide, explicitly including Bangladesh','https://www.caferemote.com/jobs/portcast-data-analyst-intern','2026-11-25 23:22:51','2026-11-25 23:22:51',1),(9,9,'Fashion Designer','6','full-time','Mid Level','25,00–40,00','Dhaka, Bangladesh',3,'Health insurance, festival bonuses, annual salary reviews, flexible working environment, paid leave, and opportunities for professional development.','Bachelor\'s degree or diploma in Fashion Design or a related field. Good knowledge of fashion trends, fabric selection, color combinations, garment construction, and clothing design. Proficiency in Adobe Illustrator and Photoshop is preferred. Strong creativity, communication, and teamwork skills are required.','We are looking for a creative and passionate Fashion Designer to join our growing team. The ideal candidate will be responsible for designing stylish clothing collections, developing new fashion concepts, and keeping up with the latest fashion trends.','Fashion, fashion, sales, marketing','Elegance Fashion House Ltd.','Banani, Dhaka, Bangladesh','https://www.aarong.com/?utm_source=chatgpt.com','2026-12-01 08:08:13','2026-12-01 08:08:13',1),(10,10,'Krisi kaj','6','part-time','Entry Level','100','Bangladesh',4,'many benefits','10th pass only','this is very nice job','krisi, agri','Abcd ltd.','Bangladesh','https://www.bing.com/images/create/ai-image-generator','2026-12-02 03:52:46','2026-12-02 03:52:46',1);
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
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `migrations`
--

LOCK TABLES `migrations` WRITE;
/*!40000 ALTER TABLE `migrations` DISABLE KEYS */;
INSERT INTO `migrations` VALUES (1,'0001_01_01_000000_create_users_table',1);
/*!40000 ALTER TABLE `migrations` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `saved_jobs`
--

DROP TABLE IF EXISTS `saved_jobs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `saved_jobs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `job_id` bigint unsigned NOT NULL,
  `user_id` bigint unsigned NOT NULL,
  `status` tinyint DEFAULT '1',
  `created_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` timestamp NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `saved_jobs`
--

LOCK TABLES `saved_jobs` WRITE;
/*!40000 ALTER TABLE `saved_jobs` DISABLE KEYS */;
INSERT INTO `saved_jobs` VALUES (1,5,2,2,'2026-11-25 22:40:53','2026-11-25 22:40:53'),(2,4,5,2,'2026-11-25 23:38:31','2026-11-25 23:38:31'),(3,8,5,2,'2026-11-26 00:00:42','2026-11-26 00:00:42');
/*!40000 ALTER TABLE `saved_jobs` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `designation` varchar(100) DEFAULT NULL,
  `mobile` varchar(20) DEFAULT NULL,
  `location` varchar(255) DEFAULT NULL,
  `bio` text,
  `skills` text,
  `remember_token` varchar(100) DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'Imtiaz','imtiaz@gmail.com',NULL,'$2y$12$8XW.OBvOZBAEhOzlpjzZo.bcSr0wKz4Zn5IdPL/.4By2Raer69LmW','profile_images/anblKAb8W6uNy7Oivgmldo7d6umLnNx59i6xmM3D.png','student','29339333','mckdmkm','mmckd ckdsmkdcds ckdsmckddw','cfghh,python,js',NULL,'2026-11-06 21:22:21','2026-11-05 19:19:32'),(3,'Saila','saila@gmail.com',NULL,'$2y$12$TU0UBHhxvgR8DHm6BAZfL.hxbe6lImkOQ.axgUxDgLHDsYSJrvLLy','profile_images/0AkbzAKY4GAkeXmoQ5Z1LqKZLY6U2LPHlvp7bhso.png','Designer','0152478658','Russia','Seeking good job','Designing',NULL,'2026-11-19 09:12:59','2026-11-12 04:55:12'),(4,'abcd','abcd@gmail.com',NULL,'$2y$12$LieMRTH3mlDDRh/jCkylluKWe8Rsc.LdVhO3rlBuezBEfeL7upHQW',NULL,'Student','01928384344','China','I am seeking best job','Java',NULL,'2026-11-15 03:59:19','2026-11-15 03:18:34'),(5,'Limon','limon@gmail.com',NULL,'$2y$12$YnTErl32FpI6SJbL6Hvo/.YGOT.9aqoXhzYvbayirXCtJD8N7dvI.',NULL,'professional designer','0179384333','BD','this is Limon, i find always good job for me for money','Figma,Adobe,Video editing',NULL,'2026-11-20 07:54:18','2026-11-20 07:52:05'),(6,'Imtiaz123','imtiaz628@gmail.com',NULL,'$2y$12$/g3igcvqw.HOmpYZf.Ny2OC379ZwsIXLrdJvIrPqOWjMcCJfkWaA.','profile_images/o3coen4GumoSBxOQuc0m6fAhrOh0IfC541nUHq65.png','Student','01758554579','BD',NULL,NULL,NULL,'2026-11-20 09:00:51','2026-11-20 08:50:53'),(7,'Atiq','atiq@gmail.com',NULL,'$2y$12$ZQXqC/ilgDSX5mXI0x.Ybu8Ni8MG6uimlMv7TqHuutaV.S6mU//Se',NULL,'Graphics designer','092848383','BD','I am seeking always best opportunity and work','Figma,Adobe',NULL,'2026-12-01 06:59:44','2026-12-01 06:57:59'),(8,'Md Jihan','jihan@gmail.com',NULL,'$2y$12$Kux0xmHCo/NAp6dn0D8QKuVazrPpRJrNhiPfvBezR2sqJG44LGqsm','profile_images/80exswzlMOWGSNZOATCHmbsufkQdRxQFw6uJVZqg.png','Frontend Developer','094738433343','USA','my passion is designing and implementation','React',NULL,'2026-12-01 07:49:33','2026-12-01 07:47:06'),(9,'Md Imtiaz','mdimtiazahmed628@gmail.com',NULL,'$2y$12$9vly5yDSqdvVIsDM2wjqzOdUnhZr4dnhMxRxZmDszRQ8ffQect/Ta','profile_images/brmXNnigTaxlBmZQB5YSximH1Famq7ZgifOvJ4rU.png','Entrepreneurs','09334838392','BD','hi this is Imtiaz, i am looking for job seekers who is highly aspiration','leadership',NULL,'2026-12-01 12:19:09','2026-12-01 07:55:14'),(10,'Asif123','asif@gmail.com',NULL,'$2y$12$VlU8qKFPyHExrSHA09FG3.6sIsPVWSdXnvDkCTfNh4NfJHBrmfzt6',NULL,NULL,NULL,NULL,NULL,NULL,NULL,'2026-12-02 03:49:12','2026-12-02 03:49:12');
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

-- Dump completed on 2026-12-02 18:23:59
