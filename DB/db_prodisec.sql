-- MySQL dump 10.13  Distrib 8.0.19, for Win64 (x86_64)
--
-- Host: localhost    Database: db_prodisec
-- ------------------------------------------------------
-- Server version	9.6.0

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

CREATE DATABASE /*!32312 IF NOT EXISTS*/`db_prodisec` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_spanish_ci */;

USE `db_prodisec`;

--
-- Table structure for table `categorias`
--

DROP TABLE IF EXISTS `categorias`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `categorias` (
  `cat_id` int NOT NULL AUTO_INCREMENT,
  `cat_nombre` varchar(30) COLLATE utf8mb4_spanish_ci NOT NULL,
  `cat_descripcion` text COLLATE utf8mb4_spanish_ci,
  PRIMARY KEY (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `categorias`
--

LOCK TABLES `categorias` WRITE;
/*!40000 ALTER TABLE `categorias` DISABLE KEYS */;
INSERT INTO `categorias` VALUES (6,'Bebidas','Refrescos, jugos, aguas y bebidas energizantes'),(7,'Snacks y Dulces','Papas fritas, galletas, chocolates y golosinas'),(8,'Lácteos y Huevos','Leche, quesos, yogures y huevos frescos'),(9,'Abarrotes','Arroz, fideos, aceites, enlatados y productos secos'),(10,'Cuidado Personal','Champú, jabones, desodorantes y pasta dental');
/*!40000 ALTER TABLE `categorias` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `marcas`
--

DROP TABLE IF EXISTS `marcas`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `marcas` (
  `mar_id` int NOT NULL AUTO_INCREMENT,
  `mar_nombre` varchar(30) COLLATE utf8mb4_spanish_ci NOT NULL,
  PRIMARY KEY (`mar_id`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `marcas`
--

LOCK TABLES `marcas` WRITE;
/*!40000 ALTER TABLE `marcas` DISABLE KEYS */;
INSERT INTO `marcas` VALUES (8,'Coca-Cola Co.'),(9,'Nestlé'),(10,'Frito-Lay'),(11,'La Fabril'),(12,'Colgate-Palmolive'),(13,'Toni'),(14,'Real');
/*!40000 ALTER TABLE `marcas` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Table structure for table `productos`
--

DROP TABLE IF EXISTS `productos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!50503 SET character_set_client = utf8mb4 */;
CREATE TABLE `productos` (
  `pro_id` int NOT NULL AUTO_INCREMENT,
  `pro_descripcion` varchar(100) COLLATE utf8mb4_spanish_ci NOT NULL,
  `pro_umedida` varchar(20) COLLATE utf8mb4_spanish_ci DEFAULT 'Unidad',
  `pro_stock` int NOT NULL DEFAULT '0',
  `pro_stock_min` int DEFAULT '5',
  `pro_precio_c` decimal(10,2) NOT NULL,
  `pro_precio_v` decimal(10,2) NOT NULL,
  `pro_precio_p` decimal(10,2) DEFAULT NULL COMMENT 'precio de promocion',
  `pro_fecha_elab` date DEFAULT NULL,
  `pro_paga_iva` tinyint(1) DEFAULT '0',
  `pro_nivel_azucar` enum('Alto','Medio','Bajo') COLLATE utf8mb4_spanish_ci DEFAULT NULL,
  `pro_especificaciones` text COLLATE utf8mb4_spanish_ci,
  `pro_imagen` varchar(100) COLLATE utf8mb4_spanish_ci DEFAULT 'default.png',
  `mar_id` int NOT NULL,
  `cat_id` int NOT NULL,
  PRIMARY KEY (`pro_id`),
  KEY `mar_id` (`mar_id`),
  KEY `cat_id` (`cat_id`),
  CONSTRAINT `productos_ibfk_1` FOREIGN KEY (`mar_id`) REFERENCES `marcas` (`mar_id`),
  CONSTRAINT `productos_ibfk_2` FOREIGN KEY (`cat_id`) REFERENCES `categorias` (`cat_id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_spanish_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Dumping data for table `productos`
--

LOCK TABLES `productos` WRITE;
/*!40000 ALTER TABLE `productos` DISABLE KEYS */;
INSERT INTO `productos` VALUES (21,'Coca-Cola Sabor Original 3L','Botella',50,10,2.10,2.80,2.60,'2026-01-15',1,'Alto','Refresco de cola familiar','cocacola_3l.jpg',8,6),(22,'Agua Mineral Dasani 600ml','Botella',80,15,0.30,0.50,NULL,'2026-02-10',1,'Bajo','Agua mineralizada sin gas','dasani_600.jpg',8,6),(23,'Jugo de Naranja Frugos 1L','Caja',40,8,0.85,1.20,1.10,'2026-03-01',0,'Medio','Jugo de fruta pasteurizado','frugos_1l.jpg',8,6),(24,'Nescafé Clásico 200g','Frasco',30,5,3.50,4.80,NULL,'2025-11-20',1,NULL,'Café soluble instantáneo','nescafe_200g.jpg',9,6),(25,'Papas Fritas Lay\'s Clásicas 160g','Funda',45,10,1.20,1.75,1.60,'2026-04-01',1,NULL,'Papas con sal crujientes','lays_160g.jpg',10,7),(26,'Doritos Mega Queso 150g','Funda',40,10,1.30,1.90,NULL,'2026-03-25',1,NULL,'Tortillas de maíz sabor queso','doritos_150g.jpg',10,7),(27,'Chocolatina Galak 100g','Unidad',60,12,0.70,1.00,0.90,'2026-01-10',1,'Alto','Chocolate blanco premium','galak_100g.jpg',9,7),(28,'Galletas Amor Fresa Pack x6','Paquete',35,8,0.90,1.35,NULL,'2026-02-18',1,'Alto','Galletas wafer rellenas','galletas_amor.jpg',9,7),(29,'Leche Entera Toni 1L','Funda',100,20,0.75,0.95,NULL,'2026-05-20',0,'Bajo','Leche fluida pasteurizada','leche_toni.jpg',13,8),(30,'Yogurt Toni de Fresa 1L','Botella',25,6,1.60,2.20,2.00,'2026-05-15',0,'Medio','Yogurt entero con probióticos','yogurt_fresa.jpg',13,8),(31,'Queso Crema Toni 200g','Tarrina',20,5,1.40,1.95,NULL,'2026-05-01',0,NULL,'Queso untable suave','quesocrema_toni.jpg',13,8),(32,'Aceite de Girasol Favorito 1L','Botella',35,8,2.20,3.10,2.90,'2026-02-05',0,NULL,'Aceite vegetal comestible','aceite_girasol.jpg',11,9),(33,'Atún Real en Aceite 160g','Lata',70,15,0.95,1.40,1.30,'2025-08-12',0,NULL,'Lomitos de atún en conserva','atun_real.jpg',14,9),(34,'Arroz Súper Extra 1kg','Funda',120,25,0.80,1.15,NULL,'2026-04-10',0,NULL,'Arroz blanco grano largo','arroz_1kg.jpg',11,9),(35,'Fideos Tallarín Favorito 400g','Funda',80,15,0.45,0.65,NULL,'2026-03-02',0,NULL,'Pasta de sémola de trigo','tallarin_400g.jpg',11,9),(36,'Salsa de Tomate Maggi 400g','Doypack',50,10,1.05,1.50,1.40,'2026-01-30',1,'Medio','Salsa de tomate para aderezar','salsa_maggi.jpg',9,9),(37,'Crema Dental Colgate Triple Acción 150ml','Unidad',40,8,1.30,1.95,NULL,'2025-10-05',1,NULL,'Protección anticaries y blancura','colgate_triple.jpg',12,10),(38,'Champú Palmolive Naturals 400ml','Botella',25,5,2.80,3.90,3.60,'2025-12-12',1,NULL,'Champú hidratación profunda','shampoo_palmolive.jpg',12,10),(39,'Jabón de Tocador Palmolive Neutro 120g','Unidad',60,12,0.55,0.85,NULL,'2026-02-22',1,NULL,'Jabón corporal limpieza suave','jabon_palmolive.jpg',12,10),(40,'Desodorante Speed Stick Speed 50g','Unidad',30,5,2.10,3.00,2.80,'2025-11-18',1,NULL,'Desodorante antitranspirante barra','speed_stick.jpg',12,10);
/*!40000 ALTER TABLE `productos` ENABLE KEYS */;
UNLOCK TABLES;

--
-- Dumping routines for database 'db_tienda'
--
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*!40111 SET SQL_NOTES=@OLD_SQL_NOTES */;

-- Dump completed on 2026-06-16 19:03:34
