/*M!999999\- enable the sandbox mode */ 
-- MariaDB dump 10.19-12.3.2-MariaDB, for Linux (x86_64)
--
-- Host: 127.0.0.1    Database: epgylzqu_elliot_cat_test
-- ------------------------------------------------------
-- Server version	12.3.2-MariaDB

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
-- Table structure for table `aux_historia_ideologies_politiques`
--

DROP TABLE IF EXISTS `aux_historia_ideologies_politiques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aux_historia_ideologies_politiques` (
  `id` binary(16) NOT NULL,
  `ideologia` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aux_idiomes`
--

DROP TABLE IF EXISTS `aux_idiomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aux_idiomes` (
  `id` binary(16) NOT NULL,
  `idioma` varchar(100) NOT NULL,
  `codi` varchar(5) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aux_professions`
--

DROP TABLE IF EXISTS `aux_professions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aux_professions` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `professio` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aux_sub_temes`
--

DROP TABLE IF EXISTS `aux_sub_temes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aux_sub_temes` (
  `id` binary(16) NOT NULL,
  `sub_tema` text NOT NULL,
  `tema_id` binary(16) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `tema_id` (`tema_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `aux_temes`
--

DROP TABLE IF EXISTS `aux_temes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `aux_temes` (
  `id` binary(16) NOT NULL,
  `tema` varchar(25) NOT NULL,
  `ordre` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `control_registre_audit`
--

DROP TABLE IF EXISTS `control_registre_audit`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `control_registre_audit` (
  `id` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `idUser` binary(16) NOT NULL,
  `operacio` varchar(32) NOT NULL,
  `detalls` mediumtext DEFAULT NULL,
  `taula_afectada` varchar(128) NOT NULL,
  `registre_id` bigint(20) unsigned DEFAULT NULL,
  `dataHora` datetime(6) NOT NULL DEFAULT current_timestamp(6),
  `user_agent` varchar(512) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=804 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_agenda_esdeveniments`
--

DROP TABLE IF EXISTS `db_agenda_esdeveniments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_agenda_esdeveniments` (
  `id` binary(16) NOT NULL,
  `titol` varchar(255) NOT NULL,
  `descripcio` text DEFAULT NULL,
  `tipus` enum('reunio','visita_medica','videotrucada','altre','viatge') NOT NULL DEFAULT 'altre',
  `lloc` varchar(255) DEFAULT NULL,
  `ciutat_id` binary(16) NOT NULL,
  `data_inici` datetime NOT NULL,
  `data_fi` datetime NOT NULL,
  `tot_el_dia` tinyint(1) NOT NULL DEFAULT 0,
  `estat` enum('pendent','confirmat','cancel·lat') NOT NULL DEFAULT 'pendent',
  `creat_el` datetime NOT NULL DEFAULT current_timestamp(),
  `actualitzat_el` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_usuari_data` (`data_inici`),
  KEY `id` (`id`),
  KEY `ciutat_id` (`ciutat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_blog`
--

DROP TABLE IF EXISTS `db_blog`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_blog` (
  `id` binary(16) NOT NULL,
  `post_type` varchar(20) NOT NULL DEFAULT '''post''',
  `post_title` text NOT NULL,
  `post_content` longtext NOT NULL,
  `post_excerpt` text DEFAULT NULL,
  `idioma_id` binary(16) NOT NULL,
  `post_status` varchar(20) NOT NULL DEFAULT '''publicat',
  `slug` varchar(200) NOT NULL,
  `categoria_id` binary(16) NOT NULL,
  `visibilitat` varchar(20) NOT NULL DEFAULT 'public',
  `post_date` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  `post_modified` datetime NOT NULL DEFAULT '0000-00-00 00:00:00',
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_slug_posttype_lang` (`slug`,`post_type`,`idioma_id`),
  UNIQUE KEY `slug_2` (`slug`),
  UNIQUE KEY `id` (`id`),
  KEY `slug` (`slug`),
  KEY `idx_blog_post_date` (`post_date`),
  KEY `idx_blog_categoria` (`categoria_id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_cinema_generes`
--

DROP TABLE IF EXISTS `db_cinema_generes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_cinema_generes` (
  `id` binary(16) NOT NULL,
  `genere` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_cinema_pelicules`
--

DROP TABLE IF EXISTS `db_cinema_pelicules`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_cinema_pelicules` (
  `id` binary(16) NOT NULL,
  `pelicula` mediumtext NOT NULL,
  `pelicula_ca` mediumtext DEFAULT NULL,
  `slug` text NOT NULL,
  `director_id` binary(16) NOT NULL,
  `genere_id` binary(16) NOT NULL,
  `pais_id` binary(16) NOT NULL,
  `idioma_id` binary(16) NOT NULL,
  `imatge_id` binary(16) NOT NULL,
  `any` year(4) NOT NULL,
  `descripcio` longtext NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `director_id` (`director_id`),
  KEY `genere_id` (`genere_id`),
  KEY `idioma_id` (`idioma_id`),
  KEY `pais_id` (`pais_id`),
  KEY `imatge_id` (`imatge_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_cinema_pelicules_actors`
--

DROP TABLE IF EXISTS `db_cinema_pelicules_actors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_cinema_pelicules_actors` (
  `id` binary(16) NOT NULL,
  `pelicula_id` binary(16) NOT NULL,
  `actor_id` binary(16) NOT NULL,
  `role` varchar(25) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idActor2` (`actor_id`),
  KEY `id` (`id`),
  KEY `pelicula_id` (`pelicula_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_cinema_seriestv`
--

DROP TABLE IF EXISTS `db_cinema_seriestv`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_cinema_seriestv` (
  `id` binary(16) NOT NULL,
  `name` mediumtext NOT NULL,
  `slug` text NOT NULL,
  `startYear` int(2) NOT NULL,
  `endYear` int(2) DEFAULT NULL,
  `season` int(1) NOT NULL,
  `chapter` int(2) NOT NULL,
  `director_id` binary(16) NOT NULL,
  `idioma_id` binary(16) NOT NULL,
  `genere_id` binary(16) NOT NULL,
  `pais_id` binary(16) NOT NULL,
  `img_id` binary(16) DEFAULT NULL,
  `descripcio` longtext NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `director_id` (`director_id`),
  KEY `idioma_id` (`idioma_id`),
  KEY `pais_id` (`pais_id`),
  KEY `img_id` (`img_id`),
  KEY `genere_id` (`genere_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_cinema_seriestv_actors`
--

DROP TABLE IF EXISTS `db_cinema_seriestv_actors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_cinema_seriestv_actors` (
  `id` binary(16) NOT NULL,
  `serie_id` binary(16) NOT NULL,
  `actor_id` binary(16) NOT NULL,
  `role` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `serie_id` (`serie_id`),
  KEY `actor_id` (`actor_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_cataleg_productes`
--

DROP TABLE IF EXISTS `db_comptabilitat_cataleg_productes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_cataleg_productes` (
  `id` binary(16) NOT NULL,
  `producte` text NOT NULL,
  `descripcio` text DEFAULT NULL,
  `unitat` varchar(50) DEFAULT NULL,
  `preu_recomanat` decimal(10,2) DEFAULT NULL,
  `actiu` tinyint(1) DEFAULT 1,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_2` (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_categories_despesa`
--

DROP TABLE IF EXISTS `db_comptabilitat_categories_despesa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_categories_despesa` (
  `id` binary(16) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `tipus_iva` decimal(5,2) DEFAULT 21.00,
  `deduible` tinyint(1) DEFAULT 1,
  `ordre` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_nom` (`nom`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_clients`
--

DROP TABLE IF EXISTS `db_comptabilitat_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_clients` (
  `id` binary(16) NOT NULL,
  `contacte_id` binary(16) NOT NULL,
  `estat_id` binary(16) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_client_contacte` (`contacte_id`),
  KEY `estat_id` (`estat_id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_clients_estat`
--

DROP TABLE IF EXISTS `db_comptabilitat_clients_estat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_clients_estat` (
  `id` binary(16) NOT NULL,
  `estat` mediumtext NOT NULL,
  `num` tinyint(2) NOT NULL,
  `ordre` varchar(2) NOT NULL,
  `descripcio` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_despeses`
--

DROP TABLE IF EXISTS `db_comptabilitat_despeses`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_despeses` (
  `id` binary(16) NOT NULL,
  `data` date NOT NULL,
  `data_pagament` date DEFAULT NULL,
  `concepte` varchar(255) NOT NULL,
  `proveidor_id` binary(16) NOT NULL,
  `receptor_id` binary(16) NOT NULL,
  `base_imposable` decimal(10,2) NOT NULL,
  `tipus_iva` decimal(5,2) NOT NULL,
  `import_iva` decimal(10,2) NOT NULL,
  `total` decimal(10,2) NOT NULL,
  `metode_pagament` enum('transferencia','targeta','efectiu','domiciliacio','altres') DEFAULT 'transferencia',
  `pagat` tinyint(1) DEFAULT 0,
  `categoria_id` binary(16) NOT NULL,
  `subcategoria_id` binary(16) NOT NULL,
  `tipus_despesa` enum('professional','personal') NOT NULL DEFAULT 'professional',
  `arxiu_url` varchar(500) DEFAULT NULL,
  `deduible` tinyint(1) DEFAULT 1,
  `recurrent` tinyint(1) DEFAULT 0,
  `frequencia` enum('mensual','trimestral','anual') DEFAULT NULL,
  `notes` mediumtext DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `data` (`data`),
  KEY `data_pagament` (`data_pagament`),
  KEY `proveidor_id` (`proveidor_id`),
  KEY `receptor_id` (`receptor_id`),
  KEY `categoria_id` (`categoria_id`),
  KEY `subcategoria_id` (`subcategoria_id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_emissors`
--

DROP TABLE IF EXISTS `db_comptabilitat_emissors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_emissors` (
  `id` binary(16) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `nif` varchar(20) NOT NULL,
  `numero_iva` varchar(55) DEFAULT NULL,
  `pais_id` binary(16) NOT NULL,
  `adreca` varchar(255) DEFAULT NULL,
  `telefon` varchar(30) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `dataInici` date NOT NULL,
  `dataFi` date NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `pais_id` (`pais_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_facturacio_clients`
--

DROP TABLE IF EXISTS `db_comptabilitat_facturacio_clients`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_facturacio_clients` (
  `id` binary(16) NOT NULL,
  `numero_factura` varchar(20) NOT NULL,
  `emissor_id` binary(16) NOT NULL,
  `client_id` binary(16) NOT NULL,
  `concepte` mediumtext NOT NULL,
  `data_factura` date NOT NULL,
  `data_venciment` date NOT NULL,
  `base_imposable` double(18,2) NOT NULL,
  `despeses_extra` double(18,2) DEFAULT NULL,
  `total_factura` double(18,2) NOT NULL,
  `import_iva` double(18,2) NOT NULL,
  `tipus_iva` int(1) NOT NULL,
  `estat` int(1) NOT NULL,
  `metode_pagament` int(1) NOT NULL,
  `notes` mediumtext DEFAULT NULL,
  `projecte_id` int(11) DEFAULT NULL,
  `arxiu_url` varchar(500) DEFAULT NULL,
  `recurrent` tinyint(1) DEFAULT 0,
  `frequencia` enum('mensual','trimestral','anual') DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_factura` (`numero_factura`),
  UNIQUE KEY `id` (`id`),
  KEY `emissor_id` (`emissor_id`),
  KEY `id_2` (`id`),
  KEY `client_id` (`client_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_facturacio_clients_productes`
--

DROP TABLE IF EXISTS `db_comptabilitat_facturacio_clients_productes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_facturacio_clients_productes` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `factura_id` binary(16) NOT NULL,
  `producte_id` binary(16) NOT NULL,
  `descripcio` varchar(255) NOT NULL,
  `preu` double(18,2) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `factura_id` (`factura_id`)
) ENGINE=InnoDB AUTO_INCREMENT=213 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_facturacio_estat`
--

DROP TABLE IF EXISTS `db_comptabilitat_facturacio_estat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_facturacio_estat` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `estat` mediumtext NOT NULL,
  `ordre` smallint(6) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_facturacio_tipus_iva`
--

DROP TABLE IF EXISTS `db_comptabilitat_facturacio_tipus_iva`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_facturacio_tipus_iva` (
  `id` int(2) NOT NULL AUTO_INCREMENT,
  `ivaPercen` int(2) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_facturacio_tipus_pagament`
--

DROP TABLE IF EXISTS `db_comptabilitat_facturacio_tipus_pagament`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_facturacio_tipus_pagament` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `tipus` varchar(255) NOT NULL,
  `notes` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_pressupostos`
--

DROP TABLE IF EXISTS `db_comptabilitat_pressupostos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_pressupostos` (
  `id` binary(16) NOT NULL,
  `concepte` varchar(255) NOT NULL,
  `client_id` binary(16) NOT NULL,
  `servei_id` binary(16) NOT NULL,
  `estat_id` binary(16) NOT NULL,
  `import` double NOT NULL,
  `data` date NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `modified_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `client_id` (`client_id`),
  KEY `servei_id` (`servei_id`),
  KEY `estat_id` (`estat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_proveidors`
--

DROP TABLE IF EXISTS `db_comptabilitat_proveidors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_proveidors` (
  `id` binary(16) NOT NULL,
  `contacte_id` binary(16) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_proveidor_contacte` (`contacte_id`),
  KEY `id` (`id`),
  KEY `contacte_id` (`contacte_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_comptabilitat_subcategories_despesa`
--

DROP TABLE IF EXISTS `db_comptabilitat_subcategories_despesa`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_comptabilitat_subcategories_despesa` (
  `id` binary(16) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `categoria_id` binary(16) NOT NULL,
  `tipus_iva` decimal(5,2) DEFAULT 21.00,
  `deduible` tinyint(1) DEFAULT 1,
  `ordre` int(11) DEFAULT 0,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `categoria_id` (`categoria_id`),
  KEY `nom` (`nom`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_contactes`
--

DROP TABLE IF EXISTS `db_contactes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_contactes` (
  `id` binary(16) NOT NULL,
  `tipus_persona` enum('FAMILIA','AMICS','EMPRESA','ALTRES') DEFAULT NULL,
  `nom` text NOT NULL,
  `cognoms` text DEFAULT NULL,
  `empresa` text DEFAULT NULL,
  `nif` varchar(20) DEFAULT NULL,
  `email` text DEFAULT NULL,
  `tel_1` text DEFAULT NULL,
  `tel_2` text DEFAULT NULL,
  `data_naixement` date DEFAULT NULL,
  `adreca` text DEFAULT NULL,
  `cp` varchar(20) DEFAULT NULL,
  `ciutat_id` binary(16) DEFAULT NULL,
  `provincia_id` binary(16) DEFAULT NULL,
  `pais_id` binary(16) DEFAULT NULL,
  `web` text DEFAULT NULL,
  `actiu` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` datetime DEFAULT current_timestamp(),
  `updated_at` datetime DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `idx_contactes_data_naixement` (`data_naixement`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_educacio`
--

DROP TABLE IF EXISTS `db_curriculum_educacio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_educacio` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `institucio` varchar(190) NOT NULL,
  `institucio_url` varchar(255) DEFAULT NULL,
  `institucio_localitzacio` binary(16) DEFAULT NULL,
  `data_inici` date DEFAULT NULL,
  `data_fi` date DEFAULT NULL,
  `logo_id` binary(16) DEFAULT NULL,
  `posicio` int(11) NOT NULL DEFAULT 0,
  `visible` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_educacio_i18n`
--

DROP TABLE IF EXISTS `db_curriculum_educacio_i18n`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_educacio_i18n` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `educacio_id` int(10) unsigned NOT NULL,
  `locale` binary(16) NOT NULL,
  `grau` varchar(190) NOT NULL,
  `notes` mediumtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_experiencia_professional`
--

DROP TABLE IF EXISTS `db_curriculum_experiencia_professional`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_experiencia_professional` (
  `id` int(10) NOT NULL AUTO_INCREMENT,
  `empresa` varchar(190) NOT NULL,
  `empresa_url` varchar(255) DEFAULT NULL,
  `empresa_localitzacio` binary(16) NOT NULL,
  `data_inici` date NOT NULL,
  `data_fi` date DEFAULT NULL,
  `is_current` tinyint(1) NOT NULL DEFAULT 0,
  `logo_empresa` binary(16) DEFAULT NULL,
  `posicio` int(11) NOT NULL DEFAULT 0,
  `visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_experiencia_professional_i18n`
--

DROP TABLE IF EXISTS `db_curriculum_experiencia_professional_i18n`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_experiencia_professional_i18n` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `experiencia_id` bigint(20) unsigned NOT NULL,
  `locale` binary(16) NOT NULL,
  `rol_titol` varchar(190) NOT NULL,
  `sumari` mediumtext DEFAULT NULL,
  `fites` mediumtext DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=33 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_habilitats`
--

DROP TABLE IF EXISTS `db_curriculum_habilitats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_habilitats` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `nom` varchar(100) NOT NULL,
  `imatge_id` binary(16) NOT NULL,
  `posicio` tinyint(1) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_idiomes`
--

DROP TABLE IF EXISTS `db_curriculum_idiomes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_idiomes` (
  `id` smallint(5) unsigned NOT NULL AUTO_INCREMENT,
  `idioma_id` int(1) DEFAULT NULL,
  `nivell` varchar(190) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_links`
--

DROP TABLE IF EXISTS `db_curriculum_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `perfil_id` tinyint(1) NOT NULL,
  `label` varchar(120) DEFAULT NULL,
  `url` varchar(512) NOT NULL,
  `icon_id` int(9) NOT NULL,
  `posicio` int(11) NOT NULL DEFAULT 0,
  `visible` tinyint(1) NOT NULL DEFAULT 1,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_perfil`
--

DROP TABLE IF EXISTS `db_curriculum_perfil`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_perfil` (
  `id` tinyint(3) unsigned NOT NULL AUTO_INCREMENT,
  `nom_complet` varchar(160) NOT NULL,
  `email` varchar(190) NOT NULL,
  `tel` varchar(50) DEFAULT NULL,
  `web` varchar(190) DEFAULT NULL,
  `adreca` varchar(255) NOT NULL,
  `localitzacio_ciutat` binary(16) DEFAULT NULL,
  `img_perfil` binary(16) NOT NULL,
  `disponibilitat` int(11) DEFAULT NULL,
  `visibilitat` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_perfil_i18n`
--

DROP TABLE IF EXISTS `db_curriculum_perfil_i18n`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_perfil_i18n` (
  `id` tinyint(3) NOT NULL AUTO_INCREMENT,
  `perfil_id` tinyint(3) unsigned NOT NULL,
  `locale` binary(16) NOT NULL,
  `titular` varchar(200) DEFAULT NULL,
  `sumari` mediumtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `perfil_id` (`perfil_id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_projectes`
--

DROP TABLE IF EXISTS `db_curriculum_projectes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_projectes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `data_inici` date DEFAULT NULL,
  `data_fi` date DEFAULT NULL,
  `url` varchar(255) DEFAULT NULL,
  `repo_url` varchar(255) DEFAULT NULL,
  `media_id` int(10) unsigned DEFAULT NULL,
  `posicio` int(11) NOT NULL DEFAULT 0,
  `visible` tinyint(1) NOT NULL DEFAULT 1,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_projectes_i18n`
--

DROP TABLE IF EXISTS `db_curriculum_projectes_i18n`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_projectes_i18n` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `projecte_id` bigint(20) unsigned NOT NULL,
  `locale` varchar(5) NOT NULL,
  `nom` varchar(190) NOT NULL,
  `tagline` varchar(240) DEFAULT NULL,
  `descripcio_md` mediumtext DEFAULT NULL,
  `rol` varchar(190) DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_curriculum_projectes_links`
--

DROP TABLE IF EXISTS `db_curriculum_projectes_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_curriculum_projectes_links` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `projecte_id` int(10) unsigned NOT NULL,
  `label` varchar(120) NOT NULL,
  `url` varchar(512) NOT NULL,
  `posicio` int(11) NOT NULL DEFAULT 0,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_elections_spain_counties`
--

DROP TABLE IF EXISTS `db_elections_spain_counties`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_elections_spain_counties` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `nomDistricte` mediumtext NOT NULL,
  `idProvincia` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_districtes1` (`idProvincia`),
  CONSTRAINT `fk_districtes1` FOREIGN KEY (`idProvincia`) REFERENCES `db_elections_spain_states` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_elections_spain_states`
--

DROP TABLE IF EXISTS `db_elections_spain_states`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_elections_spain_states` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `nomProvincia` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_elections_spain_type`
--

DROP TABLE IF EXISTS `db_elections_spain_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_elections_spain_type` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `nomTipus` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_geo_ciutats`
--

DROP TABLE IF EXISTS `db_geo_ciutats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_geo_ciutats` (
  `id` binary(16) NOT NULL,
  `ciutat` varchar(155) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
  `descripcio` text DEFAULT NULL,
  `pais_id` binary(16) NOT NULL,
  `created_at` datetime NOT NULL,
  `updated_at` datetime NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `pais_id` (`pais_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_geo_paisos`
--

DROP TABLE IF EXISTS `db_geo_paisos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_geo_paisos` (
  `id` binary(16) NOT NULL,
  `pais` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `UNIQ_db_paisos_uuid` (`id`),
  KEY `uuid` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_geo_provincies`
--

DROP TABLE IF EXISTS `db_geo_provincies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_geo_provincies` (
  `id` binary(16) NOT NULL,
  `provincia` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_esdeveniment_organitzacio`
--

DROP TABLE IF EXISTS `db_historia_esdeveniment_organitzacio`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_esdeveniment_organitzacio` (
  `id` binary(16) NOT NULL,
  `esdeveniment_id` binary(16) NOT NULL,
  `organitzacio_id` binary(16) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_esdeveniment_persones`
--

DROP TABLE IF EXISTS `db_historia_esdeveniment_persones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_esdeveniment_persones` (
  `id` binary(16) NOT NULL,
  `esdeveniment_id` binary(16) NOT NULL,
  `persona_id` binary(16) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_esdeveniments`
--

DROP TABLE IF EXISTS `db_historia_esdeveniments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_esdeveniments` (
  `id` binary(16) NOT NULL,
  `esdeNom` mediumtext NOT NULL,
  `slug` varchar(255) NOT NULL,
  `imatge_id` binary(16) NOT NULL,
  `esdeDataIDia` int(2) DEFAULT NULL,
  `esdeDataIMes` int(2) DEFAULT NULL,
  `esdeDataIAny` int(6) NOT NULL,
  `esdeDataFDia` int(2) DEFAULT NULL,
  `esdeDataFMes` int(2) DEFAULT NULL,
  `esdeDataFAny` int(6) DEFAULT NULL,
  `sub_etapa_id` binary(16) DEFAULT NULL,
  `ciutat_id` binary(16) DEFAULT NULL,
  `descripcio` text NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `id` (`id`),
  KEY `idx_esde_data` (`esdeDataIAny`,`esdeDataIMes`,`esdeDataIDia`),
  KEY `sub_etapa_id` (`sub_etapa_id`),
  KEY `esdeCiutat` (`ciutat_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_oberta_articles`
--

DROP TABLE IF EXISTS `db_historia_oberta_articles`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_oberta_articles` (
  `id` binary(16) NOT NULL,
  `article_ca_id` binary(16) NOT NULL,
  `article_es_id` binary(16) DEFAULT NULL,
  `article_en_id` binary(16) DEFAULT NULL,
  `article_it_id` binary(16) DEFAULT NULL,
  `article_fr_id` binary(16) DEFAULT NULL,
  `curs_id` binary(16) NOT NULL,
  `ordre` int(3) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `curs_id` (`curs_id`),
  KEY `article_ca_id` (`article_ca_id`),
  KEY `article_es_id` (`article_es_id`),
  KEY `article_en_id` (`article_en_id`),
  KEY `article_it_id` (`article_it_id`),
  KEY `curs_id_2` (`curs_id`),
  KEY `article_fr_id` (`article_fr_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_oberta_cursos`
--

DROP TABLE IF EXISTS `db_historia_oberta_cursos`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_oberta_cursos` (
  `id` binary(16) NOT NULL,
  `curs` mediumtext NOT NULL,
  `resum` mediumtext NOT NULL,
  `descripcio` mediumtext DEFAULT NULL,
  `slug` mediumtext NOT NULL,
  `tipus` enum('curs','banc_dades','cronologia','mapa','recurs_digital') NOT NULL DEFAULT 'curs',
  `img_id` binary(16) NOT NULL,
  `ordre` int(1) DEFAULT NULL,
  `lastModified` datetime NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_oberta_seo`
--

DROP TABLE IF EXISTS `db_historia_oberta_seo`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_oberta_seo` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `idArt` int(2) NOT NULL,
  `imgThumb` int(3) DEFAULT NULL,
  `focusKw` mediumtext NOT NULL,
  `focusKwEng` mediumtext NOT NULL,
  `focusKwCast` mediumtext NOT NULL,
  `focusKwIt` mediumtext NOT NULL,
  `metaDesc` mediumtext NOT NULL,
  `metaDescEng` mediumtext NOT NULL,
  `metaDescCast` mediumtext NOT NULL,
  `metaDescIt` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `idCat` (`imgThumb`)
) ENGINE=InnoDB AUTO_INCREMENT=142 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_organitzacions`
--

DROP TABLE IF EXISTS `db_historia_organitzacions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_organitzacions` (
  `id` binary(16) NOT NULL,
  `organitzacio` varchar(255) NOT NULL,
  `slug` text NOT NULL,
  `sigla` varchar(10) NOT NULL,
  `any_fundacio` smallint(6) DEFAULT NULL,
  `any_dissolucio` smallint(6) DEFAULT NULL,
  `pais_id` binary(16) NOT NULL,
  `ciutat_id` binary(16) NOT NULL,
  `sub_etapa_id` binary(16) NOT NULL,
  `tipus` enum('militar','politica','social','cultural','religiosa') NOT NULL,
  `ideologia_id` binary(16) NOT NULL,
  `imatge_id` binary(16) NOT NULL,
  `dateCreated` datetime NOT NULL,
  `dateModified` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_periode_historic`
--

DROP TABLE IF EXISTS `db_historia_periode_historic`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_periode_historic` (
  `id` binary(16) NOT NULL,
  `etapaNom` mediumtext NOT NULL,
  `etapaAnyInici` int(6) NOT NULL,
  `etapaAnyFi` int(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_historia_sub_periode`
--

DROP TABLE IF EXISTS `db_historia_sub_periode`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_historia_sub_periode` (
  `id` binary(16) NOT NULL,
  `nomSubEtapa` mediumtext NOT NULL,
  `etapa_id` binary(16) NOT NULL,
  `anyInici` int(6) NOT NULL,
  `anyFi` int(6) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_img`
--

DROP TABLE IF EXISTS `db_img`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_img` (
  `id` binary(16) NOT NULL,
  `nameImg` mediumtext NOT NULL,
  `extension` varchar(10) NOT NULL,
  `typeImg` int(1) NOT NULL,
  `nom` text NOT NULL,
  `alt` mediumtext DEFAULT NULL,
  `dateCreated` date DEFAULT NULL,
  `dataImatge` datetime DEFAULT NULL,
  `any` smallint(6) DEFAULT NULL,
  `dateModified` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_3` (`id`),
  KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_img_galeries`
--

DROP TABLE IF EXISTS `db_img_galeries`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_img_galeries` (
  `id` binary(16) NOT NULL,
  `nom` text NOT NULL,
  `slug` varchar(100) NOT NULL,
  `directori` varchar(255) NOT NULL,
  `alt` mediumtext DEFAULT NULL,
  `publica` tinyint(1) NOT NULL DEFAULT 0,
  `dateCreated` date DEFAULT NULL,
  `dateModified` date DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_db_img_galeries_directori` (`directori`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_img_galeries_img`
--

DROP TABLE IF EXISTS `db_img_galeries_img`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_img_galeries_img` (
  `id` binary(16) NOT NULL,
  `galeria_id` binary(16) NOT NULL,
  `imatge_id` binary(16) NOT NULL,
  `ordre` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `uq_galeria_imatge` (`galeria_id`,`imatge_id`),
  KEY `idx_galeria_id` (`galeria_id`),
  KEY `idx_imatge_id` (`imatge_id`),
  KEY `idx_ordre` (`galeria_id`,`ordre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_img_type`
--

DROP TABLE IF EXISTS `db_img_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_img_type` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `name` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_links`
--

DROP TABLE IF EXISTS `db_links`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_links` (
  `id` binary(16) NOT NULL,
  `nom` mediumtext NOT NULL,
  `web` longtext NOT NULL,
  `sub_tema_id` binary(16) NOT NULL,
  `idioma_id` binary(16) NOT NULL,
  `tipus` int(2) NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `web` (`web`) USING HASH,
  KEY `id` (`id`),
  KEY `sub_tema_id` (`sub_tema_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_links_tipus`
--

DROP TABLE IF EXISTS `db_links_tipus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_links_tipus` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `tipus` mediumtext NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres`
--

DROP TABLE IF EXISTS `db_llibres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres` (
  `id` binary(16) NOT NULL,
  `titol_original` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `titol_catala` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
  `slug` mediumtext NOT NULL,
  `any` int(2) DEFAULT NULL,
  `tipus_id` binary(16) NOT NULL,
  `editorial_id` binary(16) NOT NULL,
  `sub_tema_id` binary(16) NOT NULL,
  `idioma_id` binary(16) NOT NULL,
  `img_id` binary(16) DEFAULT NULL,
  `estat_id` binary(16) NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date DEFAULT NULL,
  UNIQUE KEY `id` (`id`),
  KEY `id2` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_autors`
--

DROP TABLE IF EXISTS `db_llibres_autors`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_autors` (
  `id` int(3) NOT NULL AUTO_INCREMENT,
  `autor_id` binary(16) NOT NULL,
  `llibre_id` binary(16) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `uniq_llibre_autor` (`llibre_id`,`autor_id`),
  KEY `idx_llibre` (`llibre_id`),
  KEY `idx_autor` (`autor_id`)
) ENGINE=InnoDB AUTO_INCREMENT=125 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_editorials`
--

DROP TABLE IF EXISTS `db_llibres_editorials`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_editorials` (
  `id` binary(16) NOT NULL,
  `editorial` varchar(100) NOT NULL,
  `pais_id` binary(16) NOT NULL,
  `web` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_estats`
--

DROP TABLE IF EXISTS `db_llibres_estats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_estats` (
  `id` binary(16) NOT NULL,
  `estat` text NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id2` (`id`),
  KEY `id2_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_etiquetes`
--

DROP TABLE IF EXISTS `db_llibres_etiquetes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_etiquetes` (
  `id` binary(16) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `slug` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nom` (`nom`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_etiquetes_llibres`
--

DROP TABLE IF EXISTS `db_llibres_etiquetes_llibres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_etiquetes_llibres` (
  `llibre_id` binary(16) NOT NULL,
  `etiqueta_id` binary(16) NOT NULL,
  PRIMARY KEY (`llibre_id`,`etiqueta_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_grup`
--

DROP TABLE IF EXISTS `db_llibres_grup`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_grup` (
  `id` binary(16) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `slug` varchar(100) NOT NULL,
  `parent_id` binary(16) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id` (`id`),
  KEY `id_2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_grup_llibres`
--

DROP TABLE IF EXISTS `db_llibres_grup_llibres`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_grup_llibres` (
  `llibre_id` binary(16) NOT NULL,
  `grup_id` binary(16) NOT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`llibre_id`,`grup_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_llibres_tipus`
--

DROP TABLE IF EXISTS `db_llibres_tipus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_llibres_tipus` (
  `id` binary(16) NOT NULL,
  `nomTipus` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_music_bands`
--

DROP TABLE IF EXISTS `db_music_bands`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_music_bands` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `bandName` mediumtext NOT NULL,
  `bandStartYear` int(2) NOT NULL,
  `bandEndYear` int(2) DEFAULT NULL,
  `bandCountry` int(1) NOT NULL,
  `bandGenre` int(1) NOT NULL,
  `bandWeb` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_musicbands1` (`bandGenre`),
  KEY `fk_musicbands2` (`bandCountry`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_music_bands_albums`
--

DROP TABLE IF EXISTS `db_music_bands_albums`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_music_bands_albums` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `albumTitle` mediumtext NOT NULL,
  `albumYear` int(2) NOT NULL,
  `albumBand` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_musicbandsalbums1` (`albumBand`),
  CONSTRAINT `fk_musicbandsalbums1` FOREIGN KEY (`albumBand`) REFERENCES `db_music_bands` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_music_bands_albums_songs`
--

DROP TABLE IF EXISTS `db_music_bands_albums_songs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_music_bands_albums_songs` (
  `id` int(11) NOT NULL AUTO_INCREMENT,
  `songTitle` mediumtext NOT NULL,
  `songAlbum` int(1) NOT NULL,
  `songVideoclip` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `fk_musicsong1` (`songAlbum`),
  CONSTRAINT `fk_musicsong1` FOREIGN KEY (`songAlbum`) REFERENCES `db_music_bands_albums` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_openhistory_articles_topics`
--

DROP TABLE IF EXISTS `db_openhistory_articles_topics`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_openhistory_articles_topics` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `topicId` int(1) NOT NULL,
  `relacioId` int(1) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `topicId` (`topicId`),
  KEY `relacioId` (`relacioId`),
  KEY `id` (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_persones`
--

DROP TABLE IF EXISTS `db_persones`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_persones` (
  `id` binary(16) DEFAULT NULL,
  `nom` varchar(255) DEFAULT NULL,
  `cognoms` varchar(255) DEFAULT NULL,
  `slug` varchar(255) DEFAULT NULL,
  `sexe_id` smallint(5) unsigned DEFAULT NULL,
  `any_naixement` int(2) DEFAULT NULL,
  `mes_naixement` int(1) DEFAULT NULL,
  `dia_naixement` int(1) DEFAULT NULL,
  `any_defuncio` int(2) DEFAULT NULL,
  `mes_defuncio` int(1) DEFAULT NULL,
  `dia_defuncio` int(1) DEFAULT NULL,
  `pais_autor_id` binary(16) DEFAULT NULL,
  `img_id` binary(16) NOT NULL,
  `ciutat_naixement_id` binary(16) DEFAULT NULL,
  `ciutat_defuncio_id` binary(16) DEFAULT NULL,
  `web` varchar(255) DEFAULT NULL,
  `descripcio` text DEFAULT NULL,
  `created_at` datetime(6) DEFAULT NULL,
  `updated_at` datetime(6) DEFAULT NULL,
  UNIQUE KEY `id2_2` (`id`),
  UNIQUE KEY `id2_3` (`id`),
  UNIQUE KEY `slug_2` (`slug`),
  KEY `slug` (`slug`),
  KEY `id2` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_persones_carrecs`
--

DROP TABLE IF EXISTS `db_persones_carrecs`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_persones_carrecs` (
  `id` binary(16) NOT NULL,
  `persona_id` binary(16) NOT NULL,
  `carrecNom` varchar(155) NOT NULL,
  `carrecInici` int(11) DEFAULT NULL,
  `carrecFi` int(11) DEFAULT NULL,
  `organitzacio_id` binary(16) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `persona_id` (`persona_id`),
  KEY `organitzacio_id` (`organitzacio_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_persones_grups`
--

DROP TABLE IF EXISTS `db_persones_grups`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_persones_grups` (
  `id` binary(16) NOT NULL,
  `grup_ca` text NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_persones_grups_relacions`
--

DROP TABLE IF EXISTS `db_persones_grups_relacions`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_persones_grups_relacions` (
  `id` binary(16) NOT NULL,
  `persona_id` binary(16) NOT NULL,
  `grup_id` binary(16) NOT NULL,
  PRIMARY KEY (`persona_id`,`grup_id`),
  UNIQUE KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_persones_moviments`
--

DROP TABLE IF EXISTS `db_persones_moviments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_persones_moviments` (
  `id` binary(16) NOT NULL,
  `moviment` varchar(255) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_projectes`
--

DROP TABLE IF EXISTS `db_projectes`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_projectes` (
  `id` binary(16) NOT NULL,
  `projecte` varchar(160) NOT NULL,
  `descripcio` text DEFAULT NULL,
  `categoria` enum('professional','personal') NOT NULL,
  `estat` enum('pendent','en_curs','finalitzat','arxivat') NOT NULL,
  `prioritat` enum('baixa','normal','alta','urgent') NOT NULL,
  `data_inici` date DEFAULT NULL,
  `data_fi` date DEFAULT NULL,
  `client_id` binary(16) DEFAULT NULL,
  `pressupost_id` binary(16) DEFAULT NULL,
  `factura_id` binary(16) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_2` (`id`),
  KEY `idx_client` (`client_id`),
  KEY `idx_updated` (`updated_at`),
  KEY `factura_id` (`factura_id`),
  KEY `pressupost_id` (`pressupost_id`),
  KEY `client_id` (`client_id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_projectes_tasques`
--

DROP TABLE IF EXISTS `db_projectes_tasques`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_projectes_tasques` (
  `id` binary(16) NOT NULL,
  `projecte_id` binary(16) NOT NULL,
  `title` varchar(220) NOT NULL,
  `subject` varchar(220) DEFAULT NULL,
  `estat` enum('pendent','en_curs','finalitzat','arxivat') NOT NULL,
  `prioritat` enum('baixa','normal','alta','urgent') NOT NULL,
  `notes` text DEFAULT NULL,
  `planned_date` date DEFAULT NULL,
  `is_next` tinyint(1) NOT NULL DEFAULT 0,
  `blocked_reason` varchar(255) DEFAULT NULL,
  `estimated_hours` decimal(6,2) DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT current_timestamp(),
  `updated_at` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `done_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_planned` (`planned_date`),
  KEY `idx_is_next` (`is_next`),
  KEY `idx_tasks_user_planned_status` (`planned_date`),
  KEY `idx_tasks_project_next` (`is_next`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_rss_feeds`
--

DROP TABLE IF EXISTS `db_rss_feeds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_rss_feeds` (
  `id` binary(16) NOT NULL,
  `nom` varchar(150) NOT NULL,
  `web` text NOT NULL,
  `feed` text NOT NULL,
  `tipus` enum('blog','mitja') NOT NULL,
  `sub_tema_id` binary(16) NOT NULL,
  `ordre` int(11) NOT NULL DEFAULT 0,
  `actiu` tinyint(1) NOT NULL DEFAULT 1,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`),
  KEY `sub_tema_id` (`sub_tema_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_salut_facultatius`
--

DROP TABLE IF EXISTS `db_salut_facultatius`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_salut_facultatius` (
  `id` binary(16) NOT NULL,
  `nom` varchar(255) NOT NULL,
  `direccio` varchar(255) DEFAULT NULL,
  `ciutat_id` binary(16) DEFAULT NULL,
  `especialitat` varchar(100) NOT NULL,
  `genere` enum('m','f') NOT NULL DEFAULT 'm',
  `email` varchar(255) DEFAULT NULL,
  `telefon` varchar(50) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_salut_medicaments`
--

DROP TABLE IF EXISTS `db_salut_medicaments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_salut_medicaments` (
  `id` binary(16) NOT NULL,
  `medicament` varchar(255) NOT NULL,
  `dosis` varchar(100) DEFAULT NULL,
  `necessita_recepta` tinyint(1) NOT NULL DEFAULT 1,
  `quantitat_defecte` varchar(50) DEFAULT NULL,
  `facultatiu_id` binary(16) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_salut_patologia_medicaments`
--

DROP TABLE IF EXISTS `db_salut_patologia_medicaments`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_salut_patologia_medicaments` (
  `patologia_id` binary(16) NOT NULL,
  `medicament_id` binary(16) NOT NULL,
  PRIMARY KEY (`patologia_id`,`medicament_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_salut_patologies`
--

DROP TABLE IF EXISTS `db_salut_patologies`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_salut_patologies` (
  `id` binary(16) NOT NULL,
  `patologia` varchar(255) NOT NULL,
  `genere` enum('f','m') NOT NULL DEFAULT 'f',
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_salut_receptes_sollicituds`
--

DROP TABLE IF EXISTS `db_salut_receptes_sollicituds`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_salut_receptes_sollicituds` (
  `id` binary(16) NOT NULL,
  `medicament_id` binary(16) NOT NULL,
  `quantitat` varchar(50) DEFAULT NULL,
  `estat` enum('enviada','error') NOT NULL DEFAULT 'enviada',
  `error_missatge` varchar(500) DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_usuaris`
--

DROP TABLE IF EXISTS `db_usuaris`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_usuaris` (
  `id` binary(16) NOT NULL,
  `email` varchar(180) NOT NULL,
  `password` varchar(255) NOT NULL,
  `nom` varchar(100) NOT NULL,
  `cognom` varchar(150) NOT NULL,
  `role` varchar(30) NOT NULL DEFAULT 'user',
  `usuari_img_id` binary(16) DEFAULT NULL,
  `dateCreated` datetime NOT NULL DEFAULT current_timestamp(),
  `isActive` tinyint(1) NOT NULL DEFAULT 1,
  `lastLoginAt` datetime DEFAULT NULL,
  `updatedAt` datetime DEFAULT NULL,
  `deletedAt` datetime DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_2` (`id`),
  UNIQUE KEY `email` (`email`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_vault`
--

DROP TABLE IF EXISTS `db_vault`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_vault` (
  `id` binary(16) NOT NULL,
  `servei` text NOT NULL,
  `usuari` text NOT NULL,
  `password` mediumtext NOT NULL,
  `iv` mediumtext NOT NULL,
  `clau2f` text DEFAULT NULL,
  `iv2f` text DEFAULT NULL,
  `tipus_id` binary(16) NOT NULL,
  `web` text NOT NULL,
  `notes` mediumtext DEFAULT NULL,
  `dateCreated` date NOT NULL DEFAULT current_timestamp(),
  `dateModified` date NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_2` (`id`),
  KEY `serveiType` (`tipus_id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_vault_type`
--

DROP TABLE IF EXISTS `db_vault_type`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_vault_type` (
  `id` binary(16) NOT NULL,
  `tipus` mediumtext NOT NULL,
  PRIMARY KEY (`id`),
  KEY `vaultTypeId` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_viatges_espais`
--

DROP TABLE IF EXISTS `db_viatges_espais`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_viatges_espais` (
  `id` binary(16) NOT NULL,
  `nom` mediumtext NOT NULL,
  `slug` text NOT NULL,
  `any_fundacio` varchar(4) DEFAULT NULL,
  `descripcio` text NOT NULL,
  `tipus_id` int(1) NOT NULL,
  `web` longtext NOT NULL,
  `ciutat_id` binary(16) NOT NULL,
  `img_id` binary(16) NOT NULL,
  `coordinades_latitud` decimal(10,7) NOT NULL,
  `coordinades_longitud` decimal(10,7) NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `slug` (`slug`(768)),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_viatges_espais_tipus`
--

DROP TABLE IF EXISTS `db_viatges_espais_tipus`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_viatges_espais_tipus` (
  `id` int(1) NOT NULL AUTO_INCREMENT,
  `tipus` varchar(55) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=14 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_viatges_espais_visitats`
--

DROP TABLE IF EXISTS `db_viatges_espais_visitats`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_viatges_espais_visitats` (
  `id` binary(16) NOT NULL,
  `espai_id` binary(16) NOT NULL,
  `viatge_id` binary(16) NOT NULL,
  `dataVisita` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;

--
-- Table structure for table `db_viatges_llistat`
--

DROP TABLE IF EXISTS `db_viatges_llistat`;
/*!40101 SET @saved_cs_client     = @@character_set_client */;
/*!40101 SET character_set_client = utf8mb4 */;
CREATE TABLE `db_viatges_llistat` (
  `id` binary(16) NOT NULL,
  `viatge` text NOT NULL,
  `slug` text NOT NULL,
  `descripcio` text NOT NULL,
  `pais_id` binary(16) NOT NULL,
  `dataInici` date NOT NULL,
  `dataFi` date NOT NULL,
  `img_id` binary(16) NOT NULL,
  `dateCreated` date NOT NULL,
  `dateModified` date NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id` (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf32 COLLATE=utf32_general_ci;
/*!40101 SET character_set_client = @saved_cs_client */;
/*!40103 SET TIME_ZONE=@OLD_TIME_ZONE */;

/*!40101 SET SQL_MODE=@OLD_SQL_MODE */;
/*!40014 SET FOREIGN_KEY_CHECKS=@OLD_FOREIGN_KEY_CHECKS */;
/*!40014 SET UNIQUE_CHECKS=@OLD_UNIQUE_CHECKS */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
/*M!100616 SET NOTE_VERBOSITY=@OLD_NOTE_VERBOSITY */;

-- Dump completed on 2026-11-24 10:27:56
