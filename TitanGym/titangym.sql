-- --------------------------------------------------------
-- Host:                         127.0.0.1
-- Versión del servidor:         10.4.32-MariaDB - mariadb.org binary distribution
-- SO del servidor:              Win64
-- HeidiSQL Versión:             12.8.0.6908
-- --------------------------------------------------------

/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET NAMES utf8 */;
/*!50503 SET NAMES utf8mb4 */;
/*!40103 SET @OLD_TIME_ZONE=@@TIME_ZONE */;
/*!40103 SET TIME_ZONE='+00:00' */;
/*!40014 SET @OLD_FOREIGN_KEY_CHECKS=@@FOREIGN_KEY_CHECKS, FOREIGN_KEY_CHECKS=0 */;
/*!40101 SET @OLD_SQL_MODE=@@SQL_MODE, SQL_MODE='NO_AUTO_VALUE_ON_ZERO' */;
/*!40111 SET @OLD_SQL_NOTES=@@SQL_NOTES, SQL_NOTES=0 */;


-- Volcando estructura de base de datos para titangym
CREATE DATABASE IF NOT EXISTS `titangym` /*!40100 DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci */;
USE `titangym`;

-- Volcando estructura para tabla titangym.horario
CREATE TABLE IF NOT EXISTS `horario` (
  `id_horario` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `nombre_clase` varchar(80) NOT NULL,
  `dia_semana` enum('lunes','martes','miercoles','jueves','viernes','sabado','domingo') NOT NULL,
  `hora_inicio` time NOT NULL,
  `hora_fin` time NOT NULL,
  `cupo_maximo` smallint(5) unsigned NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_horario`),
  KEY `ix_horario_dia` (`dia_semana`),
  CONSTRAINT `ck_horario_horas` CHECK (`hora_fin` > `hora_inicio`),
  CONSTRAINT `ck_horario_cupo` CHECK (`cupo_maximo` > 0)
) ENGINE=InnoDB AUTO_INCREMENT=21 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla titangym.horario: ~20 rows (aproximadamente)
INSERT INTO `horario` (`id_horario`, `nombre_clase`, `dia_semana`, `hora_inicio`, `hora_fin`, `cupo_maximo`, `creado_en`, `actualizado_en`) VALUES
	(1, 'Funcional', 'lunes', '07:00:00', '08:00:00', 20, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(2, 'Yoga', 'lunes', '18:00:00', '19:00:00', 18, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(3, 'Spinning', 'lunes', '19:00:00', '20:00:00', 15, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(4, 'Cross Training', 'martes', '07:00:00', '08:00:00', 16, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(5, 'Funcional', 'martes', '18:00:00', '19:00:00', 20, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(6, 'Pilates', 'martes', '19:00:00', '20:00:00', 14, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(7, 'Musculación guiada', 'miercoles', '07:00:00', '08:00:00', 25, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(8, 'Yoga', 'miercoles', '18:00:00', '19:00:00', 18, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(9, 'HIIT', 'miercoles', '19:00:00', '20:00:00', 16, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(10, 'Spinning', 'jueves', '07:00:00', '08:00:00', 15, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(11, 'Boxeo fitness', 'jueves', '18:00:00', '19:00:00', 20, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(12, 'Spinning', 'jueves', '19:00:00', '20:00:00', 15, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(13, 'Funcional', 'viernes', '07:00:00', '08:00:00', 22, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(14, 'TRX', 'viernes', '18:00:00', '19:00:00', 14, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(15, 'Stretching', 'viernes', '19:00:00', '20:00:00', 18, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(16, 'Yoga', 'sabado', '09:00:00', '10:00:00', 20, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(17, 'Funcional', 'sabado', '10:00:00', '11:00:00', 25, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(18, 'Spinning', 'sabado', '11:00:00', '12:00:00', 15, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(19, 'Yoga', 'domingo', '10:00:00', '11:00:00', 18, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(20, 'Movilidad', 'domingo', '11:00:00', '12:00:00', 20, '2026-02-19 12:03:06', '2026-02-19 12:03:06');

-- Volcando estructura para tabla titangym.inscripcion_horario
CREATE TABLE IF NOT EXISTS `inscripcion_horario` (
  `id_socio` int(10) unsigned NOT NULL,
  `id_horario` int(10) unsigned NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_socio`,`id_horario`),
  KEY `ix_inscripcion_horario` (`id_horario`),
  CONSTRAINT `fk_inscripcion_horario` FOREIGN KEY (`id_horario`) REFERENCES `horario` (`id_horario`) ON UPDATE CASCADE,
  CONSTRAINT `fk_inscripcion_socio` FOREIGN KEY (`id_socio`) REFERENCES `socio` (`id_socio`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla titangym.inscripcion_horario: ~10 rows (aproximadamente)
INSERT INTO `inscripcion_horario` (`id_socio`, `id_horario`, `creado_en`, `actualizado_en`) VALUES
	(1, 2, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(1, 5, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(3, 1, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(3, 8, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(4, 5, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(4, 12, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(6, 7, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(6, 14, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(7, 16, '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(10, 3, '2026-02-19 12:03:06', '2026-02-19 12:03:06');

-- Volcando estructura para tabla titangym.membresia
CREATE TABLE IF NOT EXISTS `membresia` (
  `id_socio` int(10) unsigned NOT NULL,
  `tipo` enum('mensual','anual') NOT NULL,
  `fecha_inicio` date NOT NULL,
  `fecha_fin` date NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_socio`),
  CONSTRAINT `fk_membresia_socio` FOREIGN KEY (`id_socio`) REFERENCES `socio` (`id_socio`) ON UPDATE CASCADE,
  CONSTRAINT `ck_membresia_fechas` CHECK (`fecha_fin` >= `fecha_inicio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla titangym.membresia: ~10 rows (aproximadamente)
INSERT INTO `membresia` (`id_socio`, `tipo`, `fecha_inicio`, `fecha_fin`, `creado_en`, `actualizado_en`) VALUES
	(1, 'mensual', '2026-02-19', '2026-05-21', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(2, 'mensual', '2026-01-10', '2026-06-09', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(3, 'anual', '2026-02-09', '2027-03-09', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(4, 'mensual', '2026-02-14', '2026-06-16', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(5, 'mensual', '2026-01-18', '2026-05-17', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(6, 'anual', '2025-08-03', '2026-08-03', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(7, 'mensual', '2026-02-19', '2026-05-21', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(8, 'mensual', '2025-12-21', '2026-05-20', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(9, 'anual', '2025-02-14', '2026-04-14', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(10, 'mensual', '2026-02-18', '2026-05-20', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(11, 'anual', '2025-02-14', '2026-05-14', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(12, 'mensual', '2026-02-18', '2026-07-20', '2026-02-19 12:03:06', '2026-02-19 12:03:06');

-- Volcando estructura para tabla titangym.sesion
CREATE TABLE IF NOT EXISTS `sesion` (
  `id_sesion` bigint(20) unsigned NOT NULL AUTO_INCREMENT,
  `id_socio` int(10) unsigned NOT NULL,
  `token_hash` char(64) NOT NULL,
  `expira_en` datetime NOT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  `revocado_en` datetime DEFAULT NULL,
  PRIMARY KEY (`id_sesion`),
  UNIQUE KEY `uq_sesion_token_hash` (`token_hash`),
  KEY `ix_sesion_socio_expira` (`id_socio`,`expira_en`),
  CONSTRAINT `fk_sesion_socio` FOREIGN KEY (`id_socio`) REFERENCES `socio` (`id_socio`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla titangym.sesion: ~9 rows (aproximadamente)
INSERT INTO `sesion` (`id_sesion`, `id_socio`, `token_hash`, `expira_en`, `creado_en`, `actualizado_en`, `revocado_en`) VALUES
	(1, 2, '414b8a9e845711f48b26867d423cad70829c293e391f2cf24c3bd26ed647ed89', '2026-02-19 19:51:15', '2026-02-19 12:51:15', '2026-02-19 12:51:15', NULL),
	(2, 2, '1e7d20681196aa57575f62b1f6f716a33212f59511ed62e00e1e73b411bb6300', '2026-02-19 19:51:24', '2026-02-19 12:51:24', '2026-02-19 12:51:24', NULL),
	(3, 2, '0bc844c341cdf18055701eb134fc206df5255fb169c4f10f612c0fc8dfe44bc4', '2026-02-19 19:51:33', '2026-02-19 12:51:33', '2026-02-19 12:51:33', NULL),
	(4, 2, 'd779a5658b0a342d239c23e9ffee8a063fb48b29e3c176b9c0d6681dec93d08d', '2026-02-19 20:02:23', '2026-02-19 13:02:23', '2026-02-19 13:02:23', NULL),
	(5, 2, '1feae31145f4e078fea954b3566ed6fadca73a31103a4df20ccadf4d14b6d297', '2026-02-19 20:06:51', '2026-02-19 13:06:51', '2026-02-19 13:06:51', NULL),
	(6, 2, '1f77c8056f5d2d15e023e496a4b24ce0c84369887fd9d3b76f75bb31af8fb863', '2026-02-19 20:07:17', '2026-02-19 13:07:17', '2026-02-19 13:07:17', NULL),
	(7, 2, '0bf0b8e64b1520f89fb86bea1d9cc7bc03e0360bcaafdaa5625b8ed000e8dfdc', '2026-02-19 20:28:21', '2026-02-19 13:28:21', '2026-02-19 13:44:26', '2026-02-19 13:44:26'),
	(8, 2, '54df1934e84d652d946ce4a73790f2bbc6e99e4a39e3fa40c904f6a378784cd4', '2026-02-19 21:27:03', '2026-02-19 14:27:03', '2026-02-19 14:27:03', NULL),
	(9, 11, 'ace9f58e607402a250f137f6ee8a59399968efc3ab8b7aa28abd79989fa0db6a', '2026-02-19 21:46:51', '2026-02-19 14:46:51', '2026-02-19 14:46:51', NULL);

-- Volcando estructura para tabla titangym.socio
CREATE TABLE IF NOT EXISTS `socio` (
  `id_socio` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `dni` varchar(20) NOT NULL,
  `contrasena_hash` varchar(255) NOT NULL,
  `nombres` varchar(80) NOT NULL,
  `apellidos` varchar(80) NOT NULL,
  `telefono` varchar(30) DEFAULT NULL,
  `email` varchar(120) DEFAULT NULL,
  `creado_en` datetime NOT NULL DEFAULT current_timestamp(),
  `actualizado_en` datetime NOT NULL DEFAULT current_timestamp() ON UPDATE current_timestamp(),
  PRIMARY KEY (`id_socio`),
  UNIQUE KEY `uq_socio_dni` (`dni`),
  UNIQUE KEY `uq_socio_email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Volcando datos para la tabla titangym.socio: ~12 rows (aproximadamente)
INSERT INTO `socio` (`id_socio`, `dni`, `contrasena_hash`, `nombres`, `apellidos`, `telefono`, `email`, `creado_en`, `actualizado_en`) VALUES
	(1, '12345678', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Ana', 'Pérez', '1122334455', 'ana@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(2, '87654321', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Bruno', 'Gómez', '1199887766', 'bruno@demo.com', '2026-02-19 12:03:06', '2026-02-19 14:45:42'),
	(3, '11223344', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Camila', 'Rojas', '1100110011', 'camila@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(4, '22334455', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Diego', 'Silva', '1133445566', 'diego@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(5, '33445566', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Elena', 'Molina', '1144556677', 'elena@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(6, '44556677', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Federico', 'Paz', '1155667788', 'fede@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(7, '55667788', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Gina', 'Luna', '1166778899', 'gina@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(8, '66778899', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Hugo', 'Vega', '1177889900', 'hugo@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(9, '77889900', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Iris', 'Soto', '1188990011', 'iris@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(10, '88990011', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Julián', 'Navarro', '1199001122', 'julian@demo.com', '2026-02-19 12:03:06', '2026-02-19 12:03:06'),
	(11, '72785472', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Joaquin', 'Jordan', '1199421421', 'joaquin@demo.com', '2026-02-19 12:03:06', '2026-02-19 14:46:16'),
	(12, '43243243', '$2b$12$dQrzTgXPFL.TjXxXyY840eOJrCqjJRQlGKPkCCiHl9PmClH9nYfBC', 'Ekkard', 'Jordan', '1192343243', 'ekkard@demo.com', '2026-02-19 12:03:06', '2026-02-19 14:47:36');

/*!40103 SET TIME_ZONE=IFNULL(@OLD_TIME_ZONE, 'system') */;
/*!40101 SET SQL_MODE=IFNULL(@OLD_SQL_MODE, '') */;
/*!40014 SET FOREIGN_KEY_CHECKS=IFNULL(@OLD_FOREIGN_KEY_CHECKS, 1) */;
/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40111 SET SQL_NOTES=IFNULL(@OLD_SQL_NOTES, 1) */;
