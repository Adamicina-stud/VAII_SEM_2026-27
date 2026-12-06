/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.20-13.0.2-MariaDB, for debian-linux-gnu (x86_64)
--
-- Host: localhost    Database: vaiicko_db
-- ------------------------------------------------------
-- Server version	13.0.2-MariaDB-ubu2604

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_UNIQUE_CHECKS=@@UNIQUE_CHECKS, UNIQUE_CHECKS=0 */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*M!100616 SET @OLD_NOTE_VERBOSITY=@@NOTE_VERBOSITY, NOTE_VERBOSITY=0 */;

--
-- Table structure for table `ratings`
--

DROP TABLE IF EXISTS `ratings`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `ratings` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `story_id` int(11) NOT NULL,
  `user_id` int(11) DEFAULT NULL,
  `score` tinyint(3) unsigned NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_rating_story_user` (`story_id`,`user_id`),
  KEY `idx_ratings_story_id` (`story_id`),
  KEY `fk_ratings_user` (`user_id`),
  CONSTRAINT `fk_ratings_story` FOREIGN KEY (`story_id`) REFERENCES `stories` (`id`) ON DELETE CASCADE,
  CONSTRAINT `fk_ratings_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`) ON DELETE CASCADE,
  CONSTRAINT `chk_ratings_score` CHECK (`score` between 1 and 10)
) ENGINE=InnoDB AUTO_INCREMENT=29 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `ratings`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `ratings` WRITE;
/*!40000 ALTER TABLE `ratings` DISABLE KEYS */;
INSERT INTO `ratings` VALUES
(1,1,7,7),
(2,1,8,4),
(3,2,1,10),
(4,2,2,7),
(5,2,3,8),
(6,2,4,8),
(7,2,6,8),
(8,2,8,8),
(9,2,9,6),
(10,2,10,9),
(11,2,11,5),
(12,6,6,5),
(13,6,7,9),
(14,1,9,5),
(15,1,10,1),
(16,1,11,6),
(17,5,5,5),
(19,2,5,1),
(21,13,5,1),
(25,13,1,10),
(26,6,5,5),
(27,18,3,8),
(28,20,4,7);
/*!40000 ALTER TABLE `ratings` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `stories`
--

DROP TABLE IF EXISTS `stories`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `stories` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `user_id` int(11) DEFAULT NULL,
  `title` varchar(120) NOT NULL,
  `author` varchar(100) NOT NULL,
  `content` text NOT NULL,
  `status` enum('draft','pending','published','rejected') NOT NULL DEFAULT 'draft',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `fk_stories_user` (`user_id`),
  CONSTRAINT `fk_stories_user` FOREIGN KEY (`user_id`) REFERENCES `users` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=26 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `stories`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `stories` WRITE;
/*!40000 ALTER TABLE `stories` DISABLE KEYS */;
INSERT INTO `stories` VALUES
(1,6,'Šepot v lese','Noctis','Keď sa zotmie, les začne odpovedať na otázky, ktoré nikto nevyslovil.','published','2026-10-18 20:00:00'),
(2,7,'Izba číslo 13','Luna','Hotelová izba, ktorá na pláne budovy nikdy neexistovala.','published','2026-10-17 20:00:00'),
(3,8,'Posledný hovor','Erik','Telefón zazvonil o tretej ráno. Na displeji bolo jeho vlastné číslo.','published','2026-10-15 20:00:00'),
(4,9,'Niečo pod posteľou','DarkFox','Každú noc počúvala, ako niekto dýcha pod jej posteľou.','published','2026-09-28 20:00:00'),
(5,10,'Na druhej strane zrkadla','Raven','Odraz sa usmial o sekundu neskôr ako ona.','published','2026-09-12 20:00:00'),
(6,11,'Vlak bez konečnej','Vlk','Nastúpil na posledný spoj. Žiadna stanica už neprichádzala.','published','2026-08-30 20:00:00'),
(12,12,'Katastrofa','Paľo Koľačovský','## Palo bol na *Ai Jame* a jeho týmmate pokazil arénu.\r\n> **Jeho Kamarát(nie ten čo pokazil arénu)**\r\n[odkaz](https://example.com)','rejected','2026-11-29 19:44:28'),
(13,5,'Frekvencia 66.6','Fenrir','Staré rádio na povale sa každú noc zapínalo samo. Na frekvencii 66.6 bolo počuť hlas, ktorý opisoval udalosti nasledujúceho dňa.','published','2026-12-05 14:35:11'),
(15,4,'Čierne slnko','autor2','Jedného rána slnko vyšlo, no neprinieslo žiadne svetlo. Obyvatelia mesta si postupne začali všímať, že ich tiene sa pohybujú nezávisle od nich.','rejected','2026-12-06 10:16:28'),
(16,4,'Kroky nad hlavou','autor2','Každú noc počujem kroky z poschodia nad mojím bytom. Bývam však na najvyššom poschodí.','draft','2026-12-06 11:26:22'),
(17,3,'Záznam číslo 47','autor1','Našiel som starú videokazetu označenú číslom 47. Záznam zachytával môj byt presne týždeň predtým, ako som sa doň nasťahoval.','pending','2026-12-06 11:26:22'),
(18,4,'Dom na konci ulice','autor2','Dom na konci našej ulice bol opustený celé desaťročia. Každý večer sa však v jednom z jeho okien rozsvietilo svetlo.','published','2026-12-06 11:26:22'),
(19,3,'Tiene na chodbe','autor1','Každú noc sa na chodbe objavoval tieň postavy, hoci všetky dvere boli zamknuté.','draft','2026-12-06 11:29:49'),
(20,3,'Mesto bez obyvateľov','autor1','Domy boli osvetlené, autá stáli na uliciach a jedlo bolo stále teplé. V celom meste však nebolo jediného človeka.','published','2026-12-06 11:29:55'),
(21,4,'Dvere do nikam','autor2','V pivnici sa objavili dvere, ktoré tam predchádzajúci deň neboli. Za nimi sa nachádzala chodba bez viditeľného konca.','pending','2026-12-06 11:30:07'),
(22,3,'Posledné vysielanie','autor1','Televízna stanica ukončila svoje vysielanie pred dvadsiatimi rokmi. Napriek tomu sa každú noc presne o polnoci objavuje nový prenos.','pending','2026-12-06 11:30:07'),
(23,4,'Pasažier číslo sedem','autor2','Vodič nočného autobusu napočítal šesť cestujúcich. Bezpečnostná kamera však zaznamenala siedmeho.','pending','2026-12-06 11:30:07'),
(24,5,'Archív zmiznutých','Fenrir','V opustenom archíve sa nachádzali záznamy o ľuďoch, ktorí ešte len mali zmiznúť. Medzi poslednými dokumentmi bolo aj moje meno.','pending','2026-12-06 11:30:08'),
(25,3,'Hlas zo studne','autor1','Zo starej studne za domom sa každú noc ozýval hlas. Včera ma prvýkrát oslovil mojím menom.','rejected','2026-12-06 11:32:16');
/*!40000 ALTER TABLE `stories` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;

--
-- Table structure for table `users`
--

DROP TABLE IF EXISTS `users`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `users` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `username` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `password` varchar(255) NOT NULL,
  `role` enum('user','moderator','admin') NOT NULL DEFAULT 'user',
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_uca1400_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `users`
--

SET @OLD_AUTOCOMMIT=@@AUTOCOMMIT, @@AUTOCOMMIT=0;
LOCK TABLES `users` WRITE;
/*!40000 ALTER TABLE `users` DISABLE KEYS */;
INSERT INTO `users` VALUES
(1,'admin','admin@example.com','$2y$12$J6dE0EQPY1eczj21GwnnuOUELR8tGnwja2qx1/YcPD9QbumXCuBNK','admin','2026-12-05 12:14:53'),
(2,'moderator','moderator@example.com','$2y$12$pRtmgS9jBLYhoCjQ.L2zLuSNxIAflA.TgcJ44Ewgnype4FvINHM/.','moderator','2026-12-05 12:14:53'),
(3,'autor1','autor1@example.com','$2y$12$unP5dcgzGojBNvsN0tp3ve3gfA39XH0Or.yVHpTOT.s2U4rZOcwKW','user','2026-12-05 12:14:53'),
(4,'autor2','autor2@example.com','$2y$12$ALBo6rHfBhP.KWfP0dAgyuNfDN/esm0NaqIRKhW7AzVHunii.VWJC','user','2026-12-05 12:14:53'),
(5,'Fenrir','fenrir@example.com','$2y$12$wxfioq9QE9ufxDxiy/8.QecooaJ8encTc6JQb6/qmFcJF5E1DCSP.','user','2026-12-05 14:03:30'),
(6,'Noctis','noctis@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(7,'Luna','luna@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(8,'Erik','erik@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(9,'DarkFox','darkfox@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(10,'Raven','raven@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(11,'Vlk','vlk@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19'),
(12,'Paľo Koľačovský','palo@example.com','$2y$12$EG9AGh3KPlvTB1q65EOgAOHPfJjSfbdeD3g6F3n0w/qRyrVGF3W02','user','2026-12-06 11:24:19');
/*!40000 ALTER TABLE `users` ENABLE KEYS */;
UNLOCK TABLES;
COMMIT;
SET AUTOCOMMIT=@OLD_AUTOCOMMIT;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-12-06 11:49:41
