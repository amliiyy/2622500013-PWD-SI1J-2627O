-- MySQL dump 10.13  Distrib 8.0.30, for Win64 (x86_64)
--
-- Host: localhost    Database: db_pwd_2622500013
-- ------------------------------------------------------
-- Server version	8.0.30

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
-- Table structure for table `tbl_kontak_2622500013`
--

DROP TABLE IF EXISTS `tbl_kontak_2622500013`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `tbl_kontak_2622500013` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nama` varchar(50) NOT NULL,
  `email` varchar(255) NOT NULL,
  `semester` tinyint NOT NULL,
  `tanggal` date NOT NULL,
  `jenis_pesan` varchar(20) NOT NULL,
  `minat` varchar(50) NOT NULL,
  `prodi` varchar(2) NOT NULL,
  `pesan` varchar(300) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `tbl_kontak_2622500013`
--

LOCK TABLES `tbl_kontak_2622500013` WRITE;
/*!40000 ALTER TABLE `tbl_kontak_2622500013` DISABLE KEYS */;
INSERT INTO `tbl_kontak_2622500013` VALUES (1,'amliiyy','2622500013@mahasiswa.atmaluhur.ac.id\r\n',1,'2026-11-04','saran','HTML','SI','BERHASIL'),(2,'amalia h','2622500013@mahasiswa.atmaluhur.ac.id',1,'2026-11-04','saran','HTML','SI','BERHASIL'),(3,'halwa','2622500013@mahasiswa.atmaluhur.ac.id',1,'2026-11-04','saran','HTML','SI','BERHASIL'),(4,'yaya','2622500013@mahasiswa.atmaluhur.ac.id',1,'2026-11-04','saran','HTML','SI','BERHASIL'),(5,'amly','2622500013@mahasiswa.atmaluhur.ac.id',1,'2026-11-04','saran','HTML','SI','BERHASIL'),(6,'Amalia Halwa','2622500013@mahasiswa.atmaluhur.ac.id',2,'2026-12-27','pertanyaan','HTML','SI','percobaan tugas pwd'),(7,'Amalia Halwa ','2622500013@mahasiswa.atmaluhur.ac.id',2,'2026-12-27','pertanyaan','HTML','SI','pesan percobaan tugas pwd'),(8,'Amalia Halwa','2622500013@mahasiswa.atmaluhur.ac.id',2,'2026-12-27','pertanyaan','HTML','SI','pesan percobaan tugas pwd'),(11,'UjiP15Edit','uji@p15.com',1,'2026-12-28','saran','HTML','SI','data uji');
/*!40000 ALTER TABLE `tbl_kontak_2622500013` ENABLE KEYS */;
UNLOCK TABLES;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-12-28 17:13:42
