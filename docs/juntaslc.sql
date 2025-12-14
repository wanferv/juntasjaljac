-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 19-11-2025 a las 17:55:06
-- Versión del servidor: 8.3.0
-- Versión de PHP: 8.2.18

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Base de datos: `juntaslc`
--

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_estado_juntas`
--

DROP TABLE IF EXISTS `gj_ju_estado_juntas`;
CREATE TABLE IF NOT EXISTS `gj_ju_estado_juntas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_estado_juntas`
--

INSERT INTO `gj_ju_estado_juntas` (`id`, `name`) VALUES
(1, 'Activa'),
(2, 'Inactiva');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_juntas`
--

DROP TABLE IF EXISTS `gj_ju_juntas`;
CREATE TABLE IF NOT EXISTS `gj_ju_juntas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_tipo_junta` int NOT NULL,
  `direccion` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_ciudad` int NOT NULL,
  `id_comuna` int DEFAULT NULL,
  `id_barrio` int DEFAULT NULL,
  `id_vereda` int DEFAULT NULL,
  `id_corregimiento` int DEFAULT NULL,
  `id_zona` int DEFAULT NULL,
  `id_localidad` int DEFAULT NULL,
  `id_estado_junta` int NOT NULL,
  `lat` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `log` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tipo_junta` (`id_tipo_junta`),
  KEY `id_ciudad` (`id_ciudad`),
  KEY `id_comuna` (`id_comuna`),
  KEY `id_barrio` (`id_barrio`),
  KEY `id_vereda` (`id_vereda`),
  KEY `id_corregimiento` (`id_corregimiento`),
  KEY `id_zona` (`id_zona`),
  KEY `id_localidad` (`id_localidad`),
  KEY `id_estado_junta` (`id_estado_junta`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_localidades`
--

DROP TABLE IF EXISTS `gj_ju_localidades`;
CREATE TABLE IF NOT EXISTS `gj_ju_localidades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_ciudad` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_ciudad` (`id_ciudad`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_localidades`
--

INSERT INTO `gj_ju_localidades` (`id`, `name`, `id_ciudad`) VALUES
(1, 'Localidad 1', 890),
(2, 'Localidad 2', 890);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_tipos_juntas`
--

DROP TABLE IF EXISTS `gj_ju_tipos_juntas`;
CREATE TABLE IF NOT EXISTS `gj_ju_tipos_juntas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_tipos_juntas`
--

INSERT INTO `gj_ju_tipos_juntas` (`id`, `name`) VALUES
(2, 'Jac'),
(1, 'JAL');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `gj_ju_juntas`
--
ALTER TABLE `gj_ju_juntas`
  ADD CONSTRAINT `gj_ju_juntas_ibfk_1` FOREIGN KEY (`id_tipo_junta`) REFERENCES `gj_ju_tipos_juntas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_juntas_ibfk_2` FOREIGN KEY (`id_localidad`) REFERENCES `gj_ju_localidades` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_juntas_ibfk_3` FOREIGN KEY (`id_estado_junta`) REFERENCES `gj_ju_estado_juntas` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gj_ju_localidades`
--
ALTER TABLE `gj_ju_localidades`
  ADD CONSTRAINT `gj_ju_localidades_ibfk_1` FOREIGN KEY (`id_ciudad`) REFERENCES `gen_ciudades` (`id_ciudad`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
