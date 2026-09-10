CREATE DATABASE IF NOT EXISTS forum;
USE forum;
/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19  Distrib 10.6.28-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: forum
-- ------------------------------------------------------
-- Server version	10.6.28-MariaDB-ubu2204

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
-- Table structure for table `discussions`
--

DROP TABLE IF EXISTS `discussions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `discussions` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `discussions_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `discussions_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `discussions`
--

LOCK TABLES `discussions` WRITE;
/*!40000 ALTER TABLE `discussions` DISABLE KEYS */;
INSERT INTO `discussions` VALUES (1,4,4,'Duke is best','2026-09-04 01:09:21'),(2,4,4,'Duke is best','2026-09-04 01:11:21'),(3,4,4,'Duke is da shit','2026-09-04 01:17:03'),(4,2,2,'This is tiresome','2026-09-09 19:32:13'),(5,2,2,'Works?','2026-09-09 19:39:11'),(6,9,2,'qfqeww','2026-09-10 11:28:52'),(7,14,5,'Nice','2026-09-10 15:53:29'),(8,14,5,'ikgrgrg','2026-09-10 16:34:30'),(9,3,2,'reweragre','2026-09-10 17:53:35'),(10,15,7,'Spel är kul','2026-09-10 19:16:24');
/*!40000 ALTER TABLE `discussions` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_applications`
--

DROP TABLE IF EXISTS `group_applications`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_applications` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'pending',
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_applications_group` (`group_id`),
  KEY `fk_applications_user` (`user_id`),
  CONSTRAINT `fk_applications_group` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `fk_applications_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`),
  CONSTRAINT `group_applications_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `group_applications_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_applications`
--

LOCK TABLES `group_applications` WRITE;
/*!40000 ALTER TABLE `group_applications` DISABLE KEYS */;
INSERT INTO `group_applications` VALUES (1,1,4,'rejected','2026-09-03 12:40:11','2026-09-10 15:42:56'),(2,1,4,'rejected','2026-09-03 13:42:48','2026-09-10 15:43:04'),(3,1,4,'approved','2026-09-03 13:48:18','2026-09-10 15:43:07'),(4,4,2,'approved','2026-09-03 13:49:28','2026-09-03 14:17:48'),(5,4,2,'approved','2026-09-03 13:52:53','2026-09-03 14:17:51'),(6,2,4,'approved','2026-09-03 14:08:41','2026-09-10 15:40:26'),(7,7,5,'pending','2026-09-10 15:52:52','2026-09-10 15:52:52'),(8,9,4,'pending','2026-09-10 17:51:53','2026-09-10 17:51:53'),(9,3,4,'pending','2026-09-10 17:52:15','2026-09-10 17:52:15'),(10,8,7,'pending','2026-09-10 19:15:15','2026-09-10 19:15:15');
/*!40000 ALTER TABLE `group_applications` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `group_members`
--

DROP TABLE IF EXISTS `group_members`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `group_members` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `joined_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `group_id` (`group_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `group_members_ibfk_1` FOREIGN KEY (`group_id`) REFERENCES `groups` (`id`),
  CONSTRAINT `group_members_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=19 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `group_members`
--

LOCK TABLES `group_members` WRITE;
/*!40000 ALTER TABLE `group_members` DISABLE KEYS */;
INSERT INTO `group_members` VALUES (1,2,2,'2026-09-02 14:22:53'),(2,3,2,'2026-09-02 21:22:22'),(3,4,4,'2026-09-03 13:48:41'),(4,4,2,'2026-09-03 14:17:48'),(5,4,2,'2026-09-03 14:17:51'),(6,5,2,'2026-09-09 20:49:50'),(7,6,2,'2026-09-10 10:45:41'),(8,7,2,'2026-09-10 10:45:55'),(9,8,2,'2026-09-10 10:45:58'),(10,9,2,'2026-09-10 10:46:03'),(11,10,2,'2026-09-10 10:46:07'),(12,11,2,'2026-09-10 10:46:31'),(13,12,2,'2026-09-10 10:46:51'),(14,13,2,'2026-09-10 10:46:55'),(15,2,4,'2026-09-10 15:40:26'),(16,1,4,'2026-09-10 15:43:07'),(17,14,5,'2026-09-10 15:53:11'),(18,15,7,'2026-09-10 19:15:43');
/*!40000 ALTER TABLE `group_members` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `groups`
--

DROP TABLE IF EXISTS `groups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `groups` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `group_name` varchar(255) NOT NULL,
  `created_by` int(11) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `created_by` (`created_by`),
  CONSTRAINT `groups_ibfk_1` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `groups`
--

LOCK TABLES `groups` WRITE;
/*!40000 ALTER TABLE `groups` DISABLE KEYS */;
INSERT INTO `groups` VALUES (1,'Dukes Lair',2,'2026-09-02 12:47:21'),(2,'Dukes Bar',2,'2026-09-02 14:22:53'),(3,'Shit',2,'2026-09-02 21:22:22'),(4,'TestGroup1',4,'2026-09-03 13:48:41'),(5,'TestGroup2',2,'2026-09-09 20:49:50'),(6,'test3',2,'2026-09-10 10:45:41'),(7,'test4',2,'2026-09-10 10:45:55'),(8,'test5',2,'2026-09-10 10:45:58'),(9,'test6',2,'2026-09-10 10:46:03'),(10,'test7',2,'2026-09-10 10:46:07'),(11,'test8',2,'2026-09-10 10:46:31'),(12,'test9',2,'2026-09-10 10:46:51'),(13,'test10',2,'2026-09-10 10:46:55'),(14,'Funnygroup',5,'2026-09-10 15:53:11'),(15,'as grupp',7,'2026-09-10 19:15:43');
/*!40000 ALTER TABLE `groups` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `posts`
--

DROP TABLE IF EXISTS `posts`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `posts` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `discussion_id` int(11) NOT NULL,
  `user_id` int(11) NOT NULL,
  `content` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `discussion_id` (`discussion_id`),
  KEY `user_id` (`user_id`),
  CONSTRAINT `posts_ibfk_1` FOREIGN KEY (`discussion_id`) REFERENCES `discussions` (`id`),
  CONSTRAINT `posts_ibfk_2` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=18 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `posts`
--

LOCK TABLES `posts` WRITE;
/*!40000 ALTER TABLE `posts` DISABLE KEYS */;
INSERT INTO `posts` VALUES (1,1,4,'Yeah, that is what i think.','2026-09-04 01:09:21'),(2,2,4,'Yeah, that is what i think.','2026-09-04 01:11:21'),(3,3,4,'Yes, its true.','2026-09-04 01:17:03'),(4,4,2,'Yes, it is.','2026-09-09 19:32:13'),(5,5,2,'Hope so!','2026-09-09 19:39:11'),(6,1,4,'qwwdq','2026-09-09 23:17:04'),(7,1,4,'Test från tc','2026-09-09 23:58:36'),(8,3,4,'Test från tc','2026-09-10 00:00:06'),(9,6,2,'eqfqef  qeqefeqeffe','2026-09-10 11:28:52'),(10,6,2,'sdfgqwe','2026-09-10 11:29:13'),(11,7,5,'Weather','2026-09-10 15:53:29'),(12,8,5,'earthetrhr','2026-09-10 16:34:30'),(13,9,2,'erteataethaeth','2026-09-10 17:53:35'),(14,9,2,'Hmmm..','2026-09-10 18:05:39'),(15,10,7,'Det stämmer!','2026-09-10 19:16:24'),(16,10,7,'Jag håller med =)','2026-09-10 19:16:48'),(17,4,2,'Still is..\r\n','2026-09-10 19:23:53');
/*!40000 ALTER TABLE `posts` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `first_name` varchar(100) NOT NULL,
  `last_name` varchar(100) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `email` (`email`),
  UNIQUE KEY `username` (`username`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES (1,'WEWEFEW','WEFWEFEW','WEWFWE','QWEEF@GMAIL.COM','$2y$12$0xf3xWARO79SkYuA/4DB0u0ybMw7VyAf7QM74YfGWm6DBVoLijup2','2026-09-02 01:24:01'),(2,'DukeNukem','Duke','Nukem','comegetsum@gmail.com','$2y$12$F1Tkf.iXCJlIUI6RltWLZuLPSy88DlAdDHnVrvzkSCVc1EJIMT.Qm','2026-09-02 01:24:39'),(3,'Chris','Chris','Hill','breaker89@gmail.com','$2y$12$tSyrgncono.A9W8SRVhu/.hU9k/6RLKW6gUcK9GZB7Ku2rIypjUEG','2026-09-02 21:24:39'),(4,'Test1','Test1','Test1','test1@gmail.com','$2y$12$C8oQK3y/b5GplAP0lXJ7Quiy0Hjg9vDIKx59C9PD0LogqXGonz9oS','2026-09-02 21:28:03'),(5,'ChrisHill','Chris','Hill','chrisgainz@gmail.com','$2y$12$tTVWmPPoloKPYfooRorKK.DwimY3CwenH7Gx1hYkoNaEZ49qtgQ/G','2026-09-10 15:51:12'),(6,'a','a','a','a@gmail.com','$2y$12$RAnA1olR/GJ0WBkEcvASVuBH7QAemyyA9Q6GFiyhn2s/BZ8j8iajC','2026-09-10 19:12:43'),(7,'christoffer','christoffer','hilleberg','christoffer@gmail.com','$2y$12$Iq.4rIxQ7slDk18Efk7jleYxs5g67cehyvRVLEWjWBd4cSAg.CDi2','2026-09-10 19:14:18');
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

-- Dump completed on 2026-09-10 19:40:48
