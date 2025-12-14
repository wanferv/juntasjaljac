-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Servidor: 127.0.0.1:3306
-- Tiempo de generación: 25-11-2025 a las 13:05:15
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
-- Estructura de tabla para la tabla `audit_logs`
--

DROP TABLE IF EXISTS `audit_logs`;
CREATE TABLE IF NOT EXISTS `audit_logs` (
  `id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `correlation_id` char(36) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `subject_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `subject_id` bigint UNSIGNED DEFAULT NULL,
  `channel` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'soap',
  `service` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `operation` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `action` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `route` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `method` varchar(10) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `username` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `roles` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `client_ip` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_headers` json DEFAULT NULL,
  `request_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `request_size` int DEFAULT NULL,
  `changes` json DEFAULT NULL,
  `success` tinyint(1) NOT NULL DEFAULT '1',
  `status_code` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `duration_ms` int DEFAULT NULL,
  `error` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `prev_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `row_hash` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `audit_logs_subject_type_subject_id_index` (`subject_type`,`subject_id`),
  KEY `audit_logs_channel_service_operation_index` (`channel`,`service`,`operation`),
  KEY `audit_logs_user_id_created_at_index` (`user_id`,`created_at`),
  KEY `audit_logs_correlation_id_index` (`correlation_id`),
  KEY `audit_logs_row_hash_index` (`row_hash`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `audit_logs`
--

INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('00863bb8-8126-4c64-90e5-f0d7ea6a4db6', '3395a76f-116e-4083-8bc7-f3f7bcc0257e', 'App\\Models\\UbicacionOferta', 16, 'db', 'UbicacionOferta', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"potencial\": 3, \"updated_at\": \"2025-11-02 15:11:30\"}, \"original\": {\"id\": 16, \"nombre\": \"Ubicación administrativa\", \"area_m2\": null, \"geojson\": null, \"id_zona\": null, \"latitud\": null, \"geometry\": null, \"longitud\": null, \"direccion\": null, \"id_barrio\": null, \"id_comuna\": 8, \"id_oferta\": 1, \"potencial\": null, \"tipo_area\": null, \"centro_lat\": null, \"centro_lng\": null, \"created_at\": \"2025-11-02T20:08:47.000000Z\", \"id_cidudad\": 886, \"id_veredad\": null, \"updated_at\": \"2025-11-02T20:08:47.000000Z\", \"descripcion\": null, \"num_vertices\": null, \"radio_metros\": null, \"tipo_ubicacion\": \"punto\", \"id_departamento\": 31, \"id_corregimiento\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 20:11:30', '2025-11-02 20:11:30'),
('008de0ea-8b37-4eb2-8d29-5b5cc7b8b7e8', '0787b887-9fba-4c2c-b85b-8e2a963e44d9', 'App\\Models\\Ciudadano', 1, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"email\": \"alexandergamboa00@gmail.com\", \"id_zona\": \"2\", \"direccion\": null, \"genero_id\": \"2\", \"id_barrio\": \"96\", \"id_comuna\": \"1\", \"1er_nombre\": \"ALEXANDER\", \"2do_nombre\": null, \"created_at\": \"2025-09-29 09:43:22\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-29 09:43:22\", \"1er_apellido\": \"GAMBOA\", \"2do_apellido\": \"PATIÑO\", \"ocupacion_id\": \"1\", \"id_departamento\": 31, \"numero_contacto\": \"3167631720\", \"fecha_nacimiento\": \"1983-07-30 00:00:00\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"94073365\", \"tipo_identificacion_id\": \"1\", \"id_comunidades_asociacion\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-29 14:43:22', '2025-09-29 14:43:22'),
('01998c88-f3cb-7119-a75c-4db30b12a82e', '74499a5b-3c84-40eb-b719-20a1a1ad890f', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"ciudadanos_view\", \"permission_id\": 30}', 1, NULL, NULL, NULL, NULL, NULL, '2025-09-27 18:56:49', '2025-09-27 18:56:49'),
('01998c89-2ba5-7144-8773-4f2d6ee3b221', '6d894b73-5f3d-42c5-b4a9-a7647aa0f2fe', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-09-27 18:57:03', '2025-09-27 18:57:03'),
('01999aac-c36c-72b9-baf8-b55d9cd9ef45', '2f989fbb-64f6-4205-943e-fdf9664f3fd7', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_estado_civil\": {\"new\": null, \"old\": 3}, \"id_grupo_etnico\": {\"new\": null, \"old\": 1}, \"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}, \"id_nivel_educativo\": {\"new\": null, \"old\": 1}, \"id_estado_ciudadano\": {\"new\": 1, \"old\": 2}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-09-30 12:50:37', '2025-09-30 12:50:37'),
('01999ab9-cb66-72fb-876f-af0ecb6ed879', 'bbb902a8-a59c-43ce-93b5-eb61a08f6e67', NULL, NULL, 'admin', 'Ciudadano', 'store', 'create', 'api/v1/ciudadanos', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"ciudadano_id\": 3, \"numero_identificacion\": \"31381733\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-09-30 13:04:51', '2025-09-30 13:04:51'),
('01999d79-5d1e-7112-a3e1-fb754d86553d', '0a41e698-b8dd-45e6-bd76-7f0db9f9d62f', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/3', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"direccion\": {\"new\": \"xxxx\", \"old\": null}, \"id_comuna\": {\"new\": \"1\", \"old\": null}, \"id_pension\": {\"new\": \"1\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1963-08-17T05:00:00.000000Z\", \"old\": \"1963-08-17\"}, \"id_corregimiento\": {\"new\": \"3\", \"old\": null}, \"id_regimen_salud\": {\"new\": \"1\", \"old\": null}, \"id_nivel_ingresos\": {\"new\": \"2\", \"old\": null}, \"id_nivel_educativo\": {\"new\": \"1\", \"old\": null}, \"id_situacion_laboral\": {\"new\": \"1\", \"old\": null}, \"id_comunidades_asociacion\": {\"new\": \"1\", \"old\": null}}, \"ciudadano_id\": 3}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-01 01:53:20', '2025-10-01 01:53:20'),
('01999fd5-24e6-7094-b22f-9d26c7f41049', '97939e50-3a1b-4e02-b1b6-ebaa05fedb46', NULL, NULL, 'admin', 'Ciudadano', 'store', 'create', 'api/v1/ciudadanos', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"ciudadano_id\": 4, \"numero_identificacion\": \"29\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-01 12:52:50', '2025-10-01 12:52:50'),
('0199a0af-cb35-7025-90b8-12c4f29d79d4', 'be6c849b-e787-436b-8ee2-9608d13de996', NULL, NULL, 'admin', 'User', 'update', 'update', 'api/users/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"roles\": [\"admin\"], \"estado\": \"activo\", \"permissions\": [\"ver_dashboard\"]}, \"user_id\": \"5\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-01 16:51:39', '2025-10-01 16:51:39'),
('0199ce98-c80e-7169-89de-48441797edfa', 'ab64ef47-d82b-472b-a3fa-9114ba5bc34e', NULL, NULL, 'admin', 'Ciudadano', 'store', 'create', 'api/v1/ciudadanos', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"ciudadano_id\": 5, \"numero_identificacion\": \"94\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 14:49:03', '2025-10-10 14:49:03'),
('0199cf17-2ae9-734a-8864-d97226e93a1f', '3a1fa907-866e-45d1-9df2-c64efbf0d989', NULL, NULL, 'admin', 'Ciudadano', 'store', 'create', 'api/v1/ciudadanos', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"ciudadano_id\": 6, \"numero_identificacion\": \"11122234234\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 17:07:06', '2025-10-10 17:07:06'),
('0199d00e-d57b-709c-8dfe-4e1e9f7523ee', '8d322d22-04e5-41f9-b0ee-938cbee8a5be', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"estrato\": {\"new\": \"1\", \"old\": 0}, \"id_pension\": {\"new\": \"1\", \"old\": null}, \"id_discapacidad\": {\"new\": \"2\", \"old\": 0}, \"id_estado_civil\": {\"new\": \"1\", \"old\": null}, \"id_grupo_etnico\": {\"new\": \"1\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1983-07-30T05:00:00.000000Z\", \"old\": \"1983-07-30\"}, \"id_regimen_salud\": {\"new\": \"1\", \"old\": null}, \"id_nivel_ingresos\": {\"new\": \"2\", \"old\": null}, \"id_nivel_educativo\": {\"new\": \"1\", \"old\": null}, \"id_situacion_laboral\": {\"new\": \"1\", \"old\": null}, \"id_comunidades_asociacion\": {\"new\": \"1\", \"old\": null}}, \"ciudadano_id\": 1}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 21:37:37', '2025-10-10 21:37:37'),
('0199d011-8e48-721a-8fd6-b3014473e407', '8443e234-8e73-4be4-85b8-03ba443b442e', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_estado_civil\": {\"new\": null, \"old\": 2}, \"id_grupo_etnico\": {\"new\": null, \"old\": 2}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_nivel_educativo\": {\"new\": null, \"old\": 7}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 21:40:35', '2025-10-10 21:40:35'),
('0199d012-24b6-73a3-9a39-de5a6d22eda5', '410c2007-62ce-4b96-9047-708734564299', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"1er_nombre\": {\"new\": \"juliana2\", \"old\": \"juliana\"}, \"id_estado_civil\": {\"new\": \"2\", \"old\": null}, \"id_grupo_etnico\": {\"new\": \"1\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_nivel_educativo\": {\"new\": \"1\", \"old\": null}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 21:41:14', '2025-10-10 21:41:14'),
('0199d016-3f34-70ad-87ba-91530f5a0271', '697e82cd-c9f7-4cc2-a4d8-f9eedb3fa228', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_estado_civil\": {\"new\": \"1\", \"old\": 2}, \"id_grupo_etnico\": {\"new\": \"2\", \"old\": 1}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_nivel_educativo\": {\"new\": \"2\", \"old\": 1}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 21:45:42', '2025-10-10 21:45:42'),
('0199d016-e1e2-71d3-8ce5-53e89ef62d2e', '8c08ff5c-eb0d-457e-b269-cbaa3299ec73', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_grupo_etnico\": {\"new\": \"1\", \"old\": 2}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_nivel_educativo\": {\"new\": null, \"old\": 2}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 21:46:24', '2025-10-10 21:46:24'),
('0199d023-bbd5-73ac-99fc-37ffb2491a09', '8c7b4e85-8ed4-470a-99ed-0117b40dfc3c', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:00:26', '2025-10-10 22:00:26'),
('0199d025-57ce-735c-ba75-8e23fbb1d745', 'e3fb1255-1ede-4167-9ef7-8ad1a9350b7b', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1983-07-30T05:00:00.000000Z\", \"old\": \"1983-07-30\"}}, \"ciudadano_id\": 1}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:02:12', '2025-10-10 22:02:12'),
('0199d02a-6cfb-73f4-bedf-1790186eb0e0', 'b62a4714-8a1f-46fe-9209-20de7b29661c', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1983-07-30T05:00:00.000000Z\", \"old\": \"1983-07-30\"}}, \"ciudadano_id\": 1}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:07:45', '2025-10-10 22:07:45'),
('0199d02f-b36f-718b-b2b7-e8c0db232595', 'ce24832a-ba84-4b84-aa9f-bc08fabfce87', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1983-07-30T05:00:00.000000Z\", \"old\": \"1983-07-30\"}}, \"ciudadano_id\": 1}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:13:31', '2025-10-10 22:13:31'),
('0199d031-45aa-71cd-bf1f-778da05a5407', '81bb3bf5-5cad-42de-bce0-43816c181dc0', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"ocupacion_id\": {\"new\": \"2\", \"old\": 1}, \"id_discapacidad\": {\"new\": \"7\", \"old\": 2}, \"fecha_nacimiento\": {\"new\": \"1983-07-30T05:00:00.000000Z\", \"old\": \"1983-07-30\"}, \"id_regimen_salud\": {\"new\": \"2\", \"old\": 1}, \"id_nivel_ingresos\": {\"new\": \"3\", \"old\": 2}, \"id_situacion_laboral\": {\"new\": \"2\", \"old\": 1}, \"id_comunidades_asociacion\": {\"new\": \"2\", \"old\": 1}}, \"ciudadano_id\": 1}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:15:14', '2025-10-10 22:15:14'),
('0199d034-5419-7301-aa2c-18d6cba9d061', '7d394380-80a8-4ff2-9ee2-5a2a4ab444f3', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"estrato\": {\"new\": \"1\", \"old\": 0}, \"id_discapacidad\": {\"new\": \"2\", \"old\": 0}, \"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:18:34', '2025-10-10 22:18:34'),
('0199d034-9a3b-72f6-83d3-60e5350f104a', '13622e66-3c58-465e-8bf8-0df52df5edfa', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:18:52', '2025-10-10 22:18:52'),
('0199d034-dcd7-70ca-adcf-d2684541945e', '9eb56d97-7f75-4277-8a0e-42d548602e8e', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:19:09', '2025-10-10 22:19:09'),
('0199d035-2fb5-72b3-b792-521482c5b850', '159f82fb-fe70-47ef-a6dc-701e7954df82', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:19:30', '2025-10-10 22:19:30'),
('0199d03a-633a-73fc-bbe2-846832ad6fab', 'af7a0145-31d0-47da-9780-b98c5abc19d7', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:25:11', '2025-10-10 22:25:11'),
('0199d03c-0628-7100-a534-88ec72cf22fc', '4ca67e44-fbe1-4106-86e4-0b62ebfe752e', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:26:58', '2025-10-10 22:26:58'),
('0199d041-24bf-71d6-a747-7b965931a8ae', '21caab91-32c3-420f-8427-ab8b03b641ae', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:32:34', '2025-10-10 22:32:34'),
('0199d045-3f34-73ac-94c3-73653b443ada', 'd7a31e8e-c15c-4784-a8fb-43ddaf8d69b8', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:37:03', '2025-10-10 22:37:03'),
('0199d045-b7e7-71ad-9fa0-761b0845f9b5', '60548b11-b7bf-4b47-9b88-b7ac0d35a210', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:37:34', '2025-10-10 22:37:34'),
('0199d04a-a89c-7207-8abb-2c2d948fb56e', 'ce29710a-5e81-4301-ae53-1e7994817884', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:42:57', '2025-10-10 22:42:57'),
('0199d04b-28e0-72d3-b757-89488052239d', '69173875-f917-4e20-90c0-86b07a745dea', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:43:30', '2025-10-10 22:43:30'),
('0199d050-3091-719b-8bc5-864759adaf23', '57276e43-1fa3-4376-b3dc-8995cedd2f4c', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_estado_civil\": {\"new\": \"3\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:49:00', '2025-10-10 22:49:00'),
('0199d050-c943-71f6-9b50-e2cdab1f27a4', '4b9759bf-6973-4906-9677-2bf3a668c193', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_grupo_etnico\": {\"new\": \"2\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}, \"id_nivel_educativo\": {\"new\": \"11\", \"old\": null}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-10 22:49:39', '2025-10-10 22:49:39'),
('0199d112-dc79-7074-90c9-3d147ea9993e', '059c1596-7386-4137-9408-f0d208567d2c', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/6', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"1er_nombre\": {\"new\": \"laura\", \"old\": \"carmen\"}, \"fecha_nacimiento\": {\"new\": \"2020-10-10T05:00:00.000000Z\", \"old\": \"2020-10-10\"}, \"id_nivel_educativo\": {\"new\": \"5\", \"old\": 2}}, \"ciudadano_id\": 6}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 02:21:38', '2025-10-11 02:21:38'),
('0199d116-7d1d-706b-b972-e84bbfc14c2d', '8bdc6aed-1c85-4810-8d5c-10758fad64bd', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/6', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"2020-10-10T05:00:00.000000Z\", \"old\": \"2020-10-10\"}, \"id_nivel_educativo\": {\"new\": \"9\", \"old\": 5}}, \"ciudadano_id\": 6}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 02:25:36', '2025-10-11 02:25:36'),
('0199d188-39d8-728c-8482-39b428988939', 'be179f2a-4538-425e-980d-6cb054e3e632', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/2', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1981-08-14T05:00:00.000000Z\", \"old\": \"1981-08-14\"}, \"id_comunidades_asociacion\": {\"new\": \"7\", \"old\": 1}}, \"ciudadano_id\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 04:29:49', '2025-10-11 04:29:49'),
('0199d192-53e7-7204-8679-d205cfd56201', 'ea89e7ad-82d0-4aae-b35b-ae2c46a656c1', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_ciudad_reside\": {\"new\": \"890\", \"old\": null}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-11 04:40:51', '2025-10-11 04:40:51'),
('0199d94d-6eb3-727c-a419-f51e9bbda123', '6cc3f256-5846-45e6-b586-430b263ecb79', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"comunidades_view\", \"permission_id\": 31}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-12 16:42:34', '2025-10-12 16:42:34'),
('0199d94d-a058-72d7-8c97-b10b4f505b50', 'e8854af6-4fde-4159-a1ab-716ef8fb1469', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-12 16:42:47', '2025-10-12 16:42:47'),
('0199d9fd-f5cd-7223-8242-9480a521d26b', 'e2baa537-50ea-4f22-a098-f67b4845aca2', NULL, NULL, 'admin', 'Comunidad', 'update', 'update', 'api/v1/comunidades/10', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"after\": {\"id\": 10, \"name\": \"Fundación Santamaría - Comunidad LGBTIQ+ Cali\", \"latitud\": \"3.4481\", \"longitud\": \"-76.5374\", \"created_at\": null, \"updated_at\": \"2025-10-12T19:55:23.000000Z\", \"representante\": \"Alejandro Sánchez Ríos\", \"direccion_sede\": \"Calle 5 # 38-71, Barrio San Antonio, Cali\", \"lengua_materna\": \"Español\", \"tipo_comunidad\": {\"id\": 6, \"name\": \"Cabildo Indígena\", \"descripcion\": \"Entidad pública especial de representación de comunidades indígenas\"}, \"correo_contacto\": \"santamaria.lgbtiq@gmail.com\", \"fecha_fundacion\": \"2005-06-28T05:00:00.000000Z\", \"id_tipo_comunidad\": 6, \"nit_identificacion\": \"900012345-0\", \"tradiciones_culturales\": \"Marcha del orgullo, festivales de diversidad, espacios de arte drag, talleres de diversidad\", \"sitios_interes_cultural\": \"Centro cultural LGBTIQ+, Biblioteca diversa, Espacios seguros\", \"tiene_personeria_juridica\": true}, \"before\": {\"id\": 10, \"name\": \"Fundación Santamaría - Comunidad LGBTIQ+ Cali\", \"latitud\": \"3.4481\", \"longitud\": \"-76.5374\", \"created_at\": null, \"updated_at\": null, \"representante\": \"Alejandro Sánchez Ríos\", \"direccion_sede\": \"Calle 5 # 38-71, Barrio San Antonio, Cali\", \"lengua_materna\": \"Español\", \"tipo_comunidad\": {\"id\": 5, \"name\": \"Asociación Juvenil\", \"descripcion\": \"Colectivos y grupos juveniles organizados\"}, \"correo_contacto\": \"santamaria.lgbtiq@gmail.com\", \"fecha_fundacion\": \"2005-06-28T05:00:00.000000Z\", \"id_tipo_comunidad\": 5, \"nit_identificacion\": \"900012345-0\", \"tradiciones_culturales\": \"Marcha del orgullo, festivales de diversidad, espacios de arte drag, talleres de diversidad\", \"sitios_interes_cultural\": \"Centro cultural LGBTIQ+, Biblioteca diversa, Espacios seguros\", \"tiene_personeria_juridica\": true}, \"comunidad_id\": 10}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-12 19:55:23', '2025-10-12 19:55:23'),
('0199da06-f9c5-70a3-b18f-8034955f18ed', '22d61c8c-be35-4c17-8ce8-c7892517503d', NULL, NULL, 'admin', 'Comunidad', 'store', 'create', 'api/v1/comunidades', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"data\": {\"id\": 11, \"name\": \"comunidad prueba\", \"latitud\": \"3.43852117\", \"longitud\": \"-76.52837501\", \"created_at\": \"2025-10-12T20:05:14.000000Z\", \"updated_at\": \"2025-10-12T20:05:14.000000Z\", \"representante\": \"javier hernandez pinillo\", \"direccion_sede\": \"cra 3\", \"lengua_materna\": \"español\", \"correo_contacto\": \"a@dfda.com\", \"fecha_fundacion\": \"1990-10-01T05:00:00.000000Z\", \"id_tipo_comunidad\": \"14\", \"nit_identificacion\": \"11111\", \"tradiciones_culturales\": \"futbol\", \"sitios_interes_cultural\": null, \"tiene_personeria_juridica\": false}, \"name\": \"comunidad prueba\", \"comunidad_id\": 11}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-12 20:05:14', '2025-10-12 20:05:14'),
('0199dbb5-ed10-736a-aaa5-559642ffa185', 'a62ff341-e97b-4f04-92ac-70053ecb1f68', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 03:55:57', '2025-10-13 03:55:57'),
('0199dbbd-e1a1-7221-8e66-a6098d16cc37', '0c1c6290-95d0-400a-a7c8-9cc2320815bf', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:04:38', '2025-10-13 04:04:38'),
('0199dbc6-9fa7-71f0-b30f-1eea3c4811fc', '85adc4a8-6f7c-4d5f-822f-edda15706ac1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:14:11', '2025-10-13 04:14:11'),
('0199dbc8-2e2a-7061-8ac9-e0a555ede726', '5e04cccb-4b7d-42ea-ab38-cbd840c3d6d2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:15:53', '2025-10-13 04:15:53'),
('0199dbc8-992c-73e1-bbc9-9db304b5ea0c', '60c086da-0b35-4fc0-b51a-9619de9efec0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:16:20', '2025-10-13 04:16:20'),
('0199dbcd-ff40-7392-9d16-e7daa729d3b4', '166cad4c-e0a9-41f9-ac52-59a97a07d135', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:22:14', '2025-10-13 04:22:14'),
('0199dbd6-b167-725d-966c-97e0719fdfd3', 'b76a0156-f0f8-4958-9271-faa849659174', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:31:44', '2025-10-13 04:31:44'),
('0199dbe3-bb8f-735d-89a9-9d594699e081', '39fa7144-a14b-45eb-995d-accf7bd1293b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:45:59', '2025-10-13 04:45:59'),
('0199dbe4-1cae-7239-8d59-a73b99646186', '4b313c01-d10c-493e-b943-ad91a7b2f46c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:46:23', '2025-10-13 04:46:23'),
('0199dbe4-5a04-70f0-86e4-89513da7eb02', '8ee10af0-71fc-4243-9ea0-991b6b762c59', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:46:39', '2025-10-13 04:46:39'),
('0199dbef-1323-7179-b42b-0fad3890c225', 'b2e4cdf1-2d43-4927-8580-33d869347308', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 04:58:22', '2025-10-13 04:58:22'),
('0199dbfd-75fe-7292-b1f3-d41b72dc6406', 'e963d983-beb3-468b-99c9-cb4dc23bb696', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 05:14:05', '2025-10-13 05:14:05'),
('0199dded-5792-7125-9fa1-1a524637f0a8', '82a16194-f358-4bbb-9d62-4ea5d1b8577d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:15:43', '2025-10-13 14:15:43'),
('0199de00-0983-70c2-92bb-e7a43041ae3e', 'fdb2e92c-5670-4cf1-a423-27c869745d1f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:36:08', '2025-10-13 14:36:08'),
('0199de00-b6ff-7363-a233-573314ea5d52', '61decbef-896a-43b1-a4ba-35ae6fd7f932', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:36:52', '2025-10-13 14:36:52'),
('0199de08-789e-7210-bf5e-2c063fe2dfa0', '3ac98167-ab89-4494-a918-0ae02e589e59', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:45:21', '2025-10-13 14:45:21'),
('0199de0d-d4c2-7267-b33c-bdd0fed14813', '2277ee87-4b1e-4c90-8506-611600973c2c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:51:12', '2025-10-13 14:51:12'),
('0199de0e-320e-726d-bb54-4219729670e0', 'b7437ab3-ab72-414d-80ad-289641cf57b0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.store', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"crear_hogar\\\",\\\"error\\\":\\\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'updated_at\' in \'field list\' (Connection: mysql, SQL: insert into `gup_h_hogares` (`id_cabeza_hogar`, `updated_at`, `created_at`) values (1, 2025-10-13 09:51:36, 2025-10-13 09:51:36))\\\",\\\"datos\\\":{\\\"id_cabeza_hogar\\\":1,\\\"miembros\\\":[{\\\"id_ciudadano\\\":2,\\\"id_tipo_miembro\\\":\\\"2\\\"}]}}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:51:36', '2025-10-13 14:51:36'),
('0199de0f-0b81-72d3-a775-304bc7bd2afd', '4528483d-bda9-4d75-afa0-443dd5f78831', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:52:32', '2025-10-13 14:52:32'),
('0199de0f-4d3c-73d9-a3ee-7997e73a6a45', '9d7c74f1-d266-48ea-a838-bbef75c08202', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.store', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"crear_hogar\\\",\\\"error\\\":\\\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'updated_at\' in \'field list\' (Connection: mysql, SQL: insert into `gup_h_hogares` (`id_cabeza_hogar`, `updated_at`, `created_at`) values (1, 2025-10-13 09:52:48, 2025-10-13 09:52:48))\\\",\\\"datos\\\":{\\\"id_cabeza_hogar\\\":1,\\\"miembros\\\":[{\\\"id_ciudadano\\\":2,\\\"id_tipo_miembro\\\":\\\"2\\\"}]}}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:52:48', '2025-10-13 14:52:48'),
('0199de12-eadf-70dd-aa7b-49f6f28fcfe4', 'e1363fd7-845d-4cd0-95f7-3340847e0ac7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.store', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"crear_hogar\\\",\\\"hogar_id\\\":1,\\\"cabeza_hogar_id\\\":1,\\\"miembros_agregados\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 14:56:45', '2025-10-13 14:56:45'),
('0199de1e-19fb-7271-817f-8260093c065c', '9cf66ee8-94c8-40bf-9be1-5911e42c35e1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:08:58', '2025-10-13 15:08:58'),
('0199de1e-fd8b-73c7-8433-137e72b6c9ec', 'fbd6df39-baa1-48af-bac6-eb9395c36706', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:09:57', '2025-10-13 15:09:57'),
('0199de23-91f2-71dc-9c38-7e4553fc40d4', '46ab118b-1e8a-4c76-b28f-535aa333c7ce', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:14:57', '2025-10-13 15:14:57'),
('0199de24-dbcf-7109-bf44-046dc640379a', '52508471-c302-4f18-947d-493d7d823f21', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:16:21', '2025-10-13 15:16:21'),
('0199de29-863e-708a-a30d-615aae14a5e6', '42f3095e-2944-4535-8c5b-934c5ce326c6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:21:27', '2025-10-13 15:21:27'),
('0199de2b-d643-703e-b735-14c48c6ab668', '86af07b5-e1bb-4c92-8154-ea3a6c3d879e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:23:58', '2025-10-13 15:23:58'),
('0199de44-4781-706f-af05-4fd4bf19e81d', '7a768b89-324c-400e-8295-a4f9365ede4e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:50:40', '2025-10-13 15:50:40'),
('0199de44-6024-737d-b385-42527691ccf4', 'c30170c2-107b-4a37-94d0-11ad219a8417', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:50:47', '2025-10-13 15:50:47'),
('0199de44-98cd-71d1-a5e7-3f55c8d4478e', 'd659749e-3886-4620-b302-162e4c2e4a2f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 15:51:01', '2025-10-13 15:51:01'),
('0199de4f-1267-7323-bb7c-898535e8fe2d', 'cddc5b8d-f500-495c-bb08-59dc00d71ca9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:02:28', '2025-10-13 16:02:28'),
('0199de4f-4788-7327-aab8-3f0250a49eca', '99360f48-b534-47f6-8cf3-5b542402022c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:02:41', '2025-10-13 16:02:41'),
('0199de50-3f06-7061-96e5-dcf0baa0d4d6', 'd921f082-fb03-4dd6-afec-2784f7ff102f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.agregar-miembro', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"agregar_miembro_hogar\\\",\\\"hogar_id\\\":1,\\\"ciudadano_id\\\":3,\\\"tipo_miembro_id\\\":\\\"6\\\"}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:03:45', '2025-10-13 16:03:45'),
('0199de50-3fbe-73aa-afb9-67c0177b3a3b', 'fd9f39d2-a633-4529-af27-73ee15a50c1a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:03:45', '2025-10-13 16:03:45'),
('0199de52-e35e-7291-a43d-128ef9767a4a', '46a9edd3-a178-4f93-8397-e7134040c42b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:06:38', '2025-10-13 16:06:38'),
('0199de5b-5ccd-727b-bdad-5126893f7b94', 'e61f3c19-006a-461c-a31a-b3039b5a5876', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:15:53', '2025-10-13 16:15:53'),
('0199de5b-8c81-7094-b8f6-c963f0610294', '4d3f598a-2169-47da-9fdd-78af316329b8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:16:05', '2025-10-13 16:16:05'),
('0199de60-7bc4-72f5-a4e2-5b417936a9ff', 'fbeb68d0-9966-4a24-ade8-f4f66a50dce9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:21:29', '2025-10-13 16:21:29'),
('0199de60-ca99-7184-9b92-0a06cbbe263e', '8e299da5-687a-4ce5-a818-c320621a10a1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.agregar-miembro', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"agregar_miembro_hogar\\\",\\\"hogar_id\\\":1,\\\"ciudadano_id\\\":5,\\\"tipo_miembro_id\\\":\\\"6\\\"}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:21:49', '2025-10-13 16:21:49'),
('0199de60-cb79-719f-a8e0-2844b31e5d7c', 'bfb0418f-a9e3-4224-9fdb-bc20e506aa32', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:21:49', '2025-10-13 16:21:49'),
('0199de61-7e97-71ca-80d6-0b6880771d26', 'd5044c47-b798-47db-8c3d-155e09bf47e5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.remover-miembro', 'DELETE', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"remover_miembro_hogar\\\",\\\"hogar_id\\\":1,\\\"ciudadano_id\\\":5}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:22:35', '2025-10-13 16:22:35'),
('0199de66-5575-7101-8e6c-e0a30f66385d', '161f1aac-98fd-4c09-a01f-4da77b050266', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:27:52', '2025-10-13 16:27:52'),
('0199de67-b060-7363-9885-cef110414d68', 'f91422e1-5251-4395-a199-be599e40a22a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:29:21', '2025-10-13 16:29:21'),
('0199de67-f15e-71f2-a4fa-89b2a01059be', 'ac551dd2-90cd-4b0c-849a-c554dc3b4b33', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:29:38', '2025-10-13 16:29:38'),
('0199de68-4f8f-7143-b537-c9dbb5338237', 'b6f3ca22-955e-4dc0-b8eb-3d930bdc0f4e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 16:30:02', '2025-10-13 16:30:02'),
('0199de92-aac2-70f4-a413-33f98484fac1', '71484450-bd10-4187-9160-87997b8beb72', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 17:16:17', '2025-10-13 17:16:17'),
('0199de9d-1b50-7240-993e-c863de17a87d', '2d5c7b35-63de-4d46-b43b-98dfda38aef0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 17:27:42', '2025-10-13 17:27:42'),
('0199deed-fcdb-73ef-84fc-edff198dc058', '817336db-8029-4d96-89da-a941992acf3d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"error\\\":\\\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'telefono\' in \'field list\' (Connection: mysql, SQL: select `id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `numero_identificacion`, `telefono` from `gup_ciudadanos` where `gup_ciudadanos`.`id` in (1))\\\"}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-10-13 18:56:02', '2025-10-13 18:56:02'),
('0199deed-fd98-7072-b8f3-b180eb940fc0', '42fed9f7-16a9-40e5-ab8c-e1dbf4c6d97d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"error\\\":\\\"SQLSTATE[42S22]: Column not found: 1054 Unknown column \'telefono\' in \'field list\' (Connection: mysql, SQL: select `id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `numero_identificacion`, `telefono` from `gup_ciudadanos` where `gup_ciudadanos`.`id` in (1))\\\"}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-10-13 18:56:02', '2025-10-13 18:56:02'),
('0199def7-5ea0-71a4-8d76-e9dca6b5a3d0', 'e86881e0-bcbe-4c72-a5da-b852377c1ef5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:06:17', '2025-10-13 19:06:17'),
('0199def7-5fec-705a-8efc-d516516cc244', 'bccf5a55-e0d6-4182-882d-42d9f8b18fcc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:06:17', '2025-10-13 19:06:17'),
('0199defe-2463-722e-8472-0ec31efc14da', '94205c46-3100-4ac4-8495-ae902b99b34f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:13:41', '2025-10-13 19:13:41'),
('0199defe-258f-734a-81c5-183c333ccf29', '6f24f011-cc35-47c8-88f6-3eb2af58b605', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:13:41', '2025-10-13 19:13:41'),
('0199deff-efca-71a6-904b-d3b2634bc661', '272729c4-97ea-4b5b-b032-1f0ff44a8b4b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:15:39', '2025-10-13 19:15:39'),
('0199deff-f063-7221-ad02-023e838fdff8', 'ac0770e9-ec1e-4904-9d27-6ef01d7c58b7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:15:39', '2025-10-13 19:15:39');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('0199df04-c3fe-7025-b942-c097acb8d44e', 'cf90a898-b841-4a48-8fe7-3142ff415a64', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:20:55', '2025-10-13 19:20:55'),
('0199df04-c4b2-7323-b0e7-9df8733bf86f', 'd92eb26a-b080-49bc-b459-81716ce24fd6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:20:55', '2025-10-13 19:20:55'),
('0199df04-e877-7197-8797-e95e1e0be31a', 'b2b8900d-9381-48fb-b7bc-a141ca819e62', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":122,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:21:04', '2025-10-13 19:21:04'),
('0199df05-6e0a-7230-a0d5-8b8fe5aa654e', 'b7dd8856-7c62-4131-a27a-959335f9e596', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:21:39', '2025-10-13 19:21:39'),
('0199df0d-9156-7024-9753-b40a5993c1dd', '9a6ace94-9e3f-4afd-aa7c-890dda5e820c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:30:32', '2025-10-13 19:30:32'),
('0199df0d-91f5-72c2-9cf6-bccaf2a57659', '566855c8-2e74-4e49-90a4-4f98e7240f63', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:30:32', '2025-10-13 19:30:32'),
('0199df0e-b4dd-71dd-9838-501aefd76807', 'dcfe5b35-0847-4561-8c81-f49d66fef576', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:31:47', '2025-10-13 19:31:47'),
('0199df0e-b617-70cc-9239-9e478a6bbe96', '0eb463ba-e5d2-4268-adf8-6853dea47c10', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:31:47', '2025-10-13 19:31:47'),
('0199df14-67b9-7371-88f1-51b13488ef80', '6698cb89-38a0-489a-9646-32c25ca54aa1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:38:00', '2025-10-13 19:38:00'),
('0199df14-686d-72d6-8218-1af0e7a6c27b', '3e6e47a4-8900-469e-8632-69c610c8a55a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:38:00', '2025-10-13 19:38:00'),
('0199df15-9d55-7218-93c6-5fb4d5f33222', '24e34e90-1f63-4b05-a6b8-972c8656bdb4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:39:19', '2025-10-13 19:39:19'),
('0199df15-9e0b-72da-8114-3e44294515a3', '38882978-9a20-4463-846b-ab036649cf3b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:39:19', '2025-10-13 19:39:19'),
('0199df18-7396-7196-a514-f884523a17de', 'e377bf4d-e8e9-49f8-959a-c1b5b6510579', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:42:25', '2025-10-13 19:42:25'),
('0199df18-74b7-70c9-aa10-3ec2129d5d3d', '66b3f629-e68e-4ea0-8ae8-33adb32a68ba', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:42:25', '2025-10-13 19:42:25'),
('0199df1b-4325-7209-b7fe-28cfc07954cb', 'f0cabad1-afef-4e33-b634-46a61d5196c2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:45:29', '2025-10-13 19:45:29'),
('0199df1b-446f-7137-af2b-9011aaf50714', '746ee005-4551-49f7-a788-61efa77e6fd9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:45:30', '2025-10-13 19:45:30'),
('0199df1e-c2b1-7332-a730-70cc89336296', '3e824f61-d936-4872-b13f-1873b74d80c2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:49:19', '2025-10-13 19:49:19'),
('0199df1f-3099-70b7-ad0a-5e5ebd784b77', '97b2ab1d-700d-4bfc-bcf7-c2dc53cc097a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.store', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"crear_hogar\\\",\\\"hogar_id\\\":2,\\\"cabeza_hogar_id\\\":128,\\\"miembros_agregados\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:49:47', '2025-10-13 19:49:47'),
('0199df1f-3177-734c-8b74-3fe0f7ff922d', '6dd73037-41cb-4744-96eb-5d0a6afdfe11', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:49:47', '2025-10-13 19:49:47'),
('0199df1f-582f-723f-b942-f2cb563513c7', '8e793b8f-4f6b-4b27-bcdc-efb85ef58c64', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:49:57', '2025-10-13 19:49:57'),
('0199df1f-598d-70c4-a0a8-d7ec14659ad4', 'dc701098-26fa-4e10-ac4f-b156543dab72', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:49:57', '2025-10-13 19:49:57'),
('0199df20-da3e-72f6-9d0f-9590015fdf21', 'b3732b2d-4ea9-4d5f-9e3e-6a258af26ccd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:51:36', '2025-10-13 19:51:36'),
('0199df20-db79-7252-949c-b896e31f39b4', '3871600a-5144-4a20-ae17-f89605e8e99c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:51:36', '2025-10-13 19:51:36'),
('0199df21-319c-715c-9b1d-6157b724f295', 'c3445925-16eb-4ed7-9a45-2e48e044a27c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:51:58', '2025-10-13 19:51:58'),
('0199df21-3272-70eb-91b2-fe12e7ab5e2a', '6bc044af-9695-49b4-85c9-34621808caff', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:51:58', '2025-10-13 19:51:58'),
('0199df21-9d0a-734f-bf5b-9ac31aee3d19', 'a4c8ab2e-778c-4db9-87e0-6a3625e47c4e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:52:26', '2025-10-13 19:52:26'),
('0199df21-9e96-72ec-9d59-7a27f8ee0008', '0f4fc5c1-f16d-4fb9-89eb-a03cb1f89cc5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:52:26', '2025-10-13 19:52:26'),
('0199df24-8ab2-7167-aca5-dc0861062e5a', 'dc724414-2a50-4a0e-8486-2c4cf9081ce0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:38', '2025-10-13 19:55:38'),
('0199df24-8c54-703a-bb8a-4ea8e2db1693', '277c3f69-76ed-41d9-bd63-4b1180793271', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:38', '2025-10-13 19:55:38'),
('0199df24-9bcc-72c4-a545-fd1080f5d0f5', '3021137b-65db-4127-8e98-fdc0a932b611', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:42', '2025-10-13 19:55:42'),
('0199df24-9de9-70c6-bade-43506b43612f', 'c318dc67-4640-45f3-a990-21e0ea9e9bbd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:42', '2025-10-13 19:55:42'),
('0199df24-a56f-7251-8654-91dd4a5e5333', '95bcfbcd-abfc-4891-8b82-73c153541baf', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:44', '2025-10-13 19:55:44'),
('0199df24-a6be-738a-8820-ea41d8af1533', '9ff2b40a-dc6f-4155-ba8d-2e34076c08b2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:45', '2025-10-13 19:55:45'),
('0199df24-b003-72df-9acf-3c0de2e0a058', '992e7e11-78f1-43ff-a79b-812f96170296', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:47', '2025-10-13 19:55:47'),
('0199df24-b254-7234-9e8f-65204a694367', 'c9f7df66-f8bb-4ebb-aba1-3f5caf5db9fd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:48', '2025-10-13 19:55:48'),
('0199df24-b9bc-70aa-9c22-976763b83dc4', '3c8e35ba-1655-47ee-9f6f-ac244c2d9ff0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:50', '2025-10-13 19:55:50'),
('0199df24-bb28-70b5-81fa-0f3c5310c353', '521a76e6-e77b-49ba-830a-1ca5545ed5f6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 19:55:50', '2025-10-13 19:55:50'),
('0199df35-4e1c-7041-aec5-cbfababd2323', 'ec6d36dd-79fa-4a78-a6c4-e4ef26892739', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 20:13:56', '2025-10-13 20:13:56'),
('0199df35-4fc9-72b1-b2b8-1e3167efb079', 'd13620ad-01f1-4b23-8510-2cb3fd6d9de0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 20:13:57', '2025-10-13 20:13:57'),
('0199df35-8910-728e-b32d-0f02e21927b1', '2909e976-f670-4a47-882b-02387f5ba193', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 20:14:11', '2025-10-13 20:14:11'),
('0199df35-8a49-70d4-a7dd-de6de155c256', '4177dd45-8163-4ffd-808e-15baeefddf3e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 20:14:12', '2025-10-13 20:14:12'),
('0199df62-2ea5-7103-b47a-bfb6051ec3b7', '2464497a-b5c5-4d51-baa0-4acbc2a505c5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:02:57', '2025-10-13 21:02:57'),
('0199df62-2fd5-7229-a21b-572f2520564a', '7611627a-cec4-4da2-970a-3fe33e555d80', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:02:58', '2025-10-13 21:02:58'),
('0199df63-94dc-73a8-b0b7-2aa672cd000c', '1ac10585-6bfa-4029-8fce-cddb4cda6d12', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"ofertas_view\", \"permission_id\": 32}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:04:29', '2025-10-13 21:04:29'),
('0199df63-b2e7-71c4-8a4c-ecabbbc609b9', '3083166c-b73a-45a1-8776-1e841b7fd591', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"entidades_ofertas_view\", \"permission_id\": 33}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:04:37', '2025-10-13 21:04:37'),
('0199df63-d09c-7051-8c86-ac9047e9257d', '45229517-e595-4452-bbd5-371740742500', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"postulaciones_view\", \"permission_id\": 34}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:04:44', '2025-10-13 21:04:44'),
('0199df63-edb9-72ce-aeba-a934c1dc119a', 'b0b921e2-65a1-4157-8edb-eb6572e7214c', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"dashboard_ofertas_view\", \"permission_id\": 35}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:04:52', '2025-10-13 21:04:52'),
('0199df64-2637-706b-8ba6-1809eaf34071', '513a1edd-7b9e-459f-b40b-fc2c26f6dfc8', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:05:06', '2025-10-13 21:05:06'),
('0199df69-7005-7248-ba9d-70ff04709aee', '24605fb6-b906-4c5b-9c34-025d66305ca4', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:10:53', '2025-10-13 21:10:53'),
('0199df69-a971-72b8-8cff-53aa00cbb4aa', '15a072f0-4dd9-4cd5-9a04-b0607512d2af', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:11:07', '2025-10-13 21:11:07'),
('0199df8d-e477-70ac-931b-7cb545ca7e68', 'ff743911-621f-42c5-885b-8039de96baf4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:50:42', '2025-10-13 21:50:42'),
('0199df8d-e58c-71f0-a693-e404e917eedb', 'a876edf8-7567-4be5-a5c2-bbcbe109fc69', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:50:42', '2025-10-13 21:50:42'),
('0199df8e-001e-7140-b1fc-27cb52a68b55', '6ab6bc43-5642-4dfb-bfce-ec52970e09ef', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 21:50:49', '2025-10-13 21:50:49'),
('0199dfe9-6680-73e0-95b7-77b05688dbea', '1426561c-d142-4473-927c-1e88e4f73882', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 23:30:39', '2025-10-13 23:30:39'),
('0199dfe9-67bb-7107-8efb-4cf33c7bdbe5', 'fed6d34e-db60-4cbe-998b-1bf2039d4fbe', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-13 23:30:39', '2025-10-13 23:30:39'),
('0199e029-a191-7013-b2de-7c97bbd8b9c2', '1e35cca5-74a6-4e32-91ed-98ce10b1eb43', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-14 00:40:48', '2025-10-14 00:40:48'),
('0199e0b2-821f-72b4-9416-d80bc0713adc', '783f5fa0-2046-416f-a985-1c559bdd11c4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-14 03:10:19', '2025-10-14 03:10:19'),
('0199e0b2-83ae-70e8-b42e-96b831af2db0', '746c1cf2-c9be-4307-b7bc-f31b5014076f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-14 03:10:19', '2025-10-14 03:10:19'),
('0199e0b2-8f76-714c-ba05-1097db1b7d6a', '61de9e86-8e6f-4101-b4ab-c600bfd90f0b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-14 03:10:22', '2025-10-14 03:10:22'),
('019a18dc-df65-7150-b19c-17feed8e2eb6', '2b4c1d18-76a9-4384-9d8e-42e7f3481bf6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-25 00:55:19', '2025-10-25 00:55:19'),
('019a18dc-e0a1-72ab-b47a-0dca543ccbad', 'e336c593-b938-4df2-b7a0-3f54800a09d9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-25 00:55:19', '2025-10-25 00:55:19'),
('019a18dd-6ec3-7013-876d-cb2d8897c2a3', 'e8a7142a-5f93-45b6-8042-566fdb7bc6e2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":116,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-10-25 00:55:56', '2025-10-25 00:55:56'),
('019a3f6c-6156-7024-9b85-8973488333ac', '8427745a-168b-4bb7-9afc-e38208eaae86', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-01 12:37:38', '2025-11-01 12:37:38'),
('019a3f6c-62cb-70c1-b693-9a67e8c6c4f8', 'b4112c25-7825-4a42-bed6-51a17113d4bb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-01 12:37:39', '2025-11-01 12:37:39'),
('019a45f8-e7b6-73c0-9f81-eb1069db14e0', 'c95bc950-6375-4dfa-bc7e-35de275b4222', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-02 19:08:51', '2025-11-02 19:08:51'),
('019a45f8-e912-7156-9068-6923bea41199', 'ed75d49f-6ed7-41d1-b70a-c3932553dd0f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-02 19:08:51', '2025-11-02 19:08:51'),
('019a45f9-bd89-70e8-82aa-cffe9b4690b6', '178f62a9-9dca-4393-8be6-2183059ad267', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/128', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_barrio\": {\"new\": \"6\", \"old\": 615}, \"id_comuna\": {\"new\": \"11\", \"old\": 2}, \"id_veredad\": {\"new\": null, \"old\": 1}, \"fecha_nacimiento\": {\"new\": \"1970-07-27T05:00:00.000000Z\", \"old\": \"1970-07-27\"}, \"id_corregimiento\": {\"new\": null, \"old\": 3}}, \"ciudadano_id\": 128}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-02 19:09:46', '2025-11-02 19:09:46'),
('019a45fa-aa36-713e-a9eb-0fa8fd997325', '41138e87-b2e5-4039-a780-51dd87a13a50', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_comuna\": {\"new\": \"11\", \"old\": 15}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}, \"id_ciudad_reside\": {\"new\": \"886\", \"old\": 890}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-02 19:10:46', '2025-11-02 19:10:46'),
('019a45fb-3fb6-7206-8dc9-73212a8a5d25', '2dc20839-5479-40ea-8888-a60e7c988814', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/5', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_comuna\": {\"new\": \"8\", \"old\": 11}, \"fecha_nacimiento\": {\"new\": \"1980-10-10T05:00:00.000000Z\", \"old\": \"1980-10-10\"}}, \"ciudadano_id\": 5}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-02 19:11:25', '2025-11-02 19:11:25'),
('019a49f6-49bc-7191-8872-642ea38367a3', 'f15f60b4-200b-4501-9b25-79832fbd71de', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:28', '2025-11-03 13:44:28'),
('019a49f6-4b3d-732f-856d-e9b3c09394fe', '2ed6ef9d-9562-4e64-b3e6-5400141a7356', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:29', '2025-11-03 13:44:29'),
('019a49f6-5821-7027-909e-2a96ef3846c5', '7d033c67-489d-4467-98b3-5be27323b28b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:32', '2025-11-03 13:44:32'),
('019a49f6-595b-7257-8380-67d01305ec77', '6f2652c1-5b95-41b5-9d57-72ea56392ad4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:32', '2025-11-03 13:44:32'),
('019a49f6-6cc6-713d-bd6e-87b3b4c77a5d', '2fbcfa22-dde6-489b-9d42-125e2df6e46f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:37', '2025-11-03 13:44:37'),
('019a49f6-6e91-7246-aa39-c104aa18fc07', '5b47ffc7-1181-4c71-9506-1c03ec6e2327', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:38', '2025-11-03 13:44:38'),
('019a49f6-84aa-7142-b455-afb9033e6e21', 'f18c06e2-a7ed-4ef2-baaf-8f53754ef8a6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:43', '2025-11-03 13:44:43'),
('019a49f6-85f9-7333-aa44-512ac8a074f2', '5ff3a19f-e953-4185-827b-ba220f906e8b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 13:44:44', '2025-11-03 13:44:44'),
('019a4a47-29d1-7204-8d01-a52f5b7570b7', '891890ed-5cfa-4f22-a048-9841ea45ab12', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 15:12:49', '2025-11-03 15:12:49'),
('019a4a47-2b1e-736c-920a-cbde3b659ddf', '98dcb863-41b4-4ae2-91c9-69f142fc8710', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-03 15:12:49', '2025-11-03 15:12:49'),
('019a4c6e-ab4a-7212-b36c-5928e9701384', 'ab7c796f-9fb6-49e9-85e8-702462c91bf8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:12', '2025-11-04 01:15:12'),
('019a4c6e-ad1d-7052-91b8-03a49e170355', '331455e6-2e89-4792-b315-fb852d02a11a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:13', '2025-11-04 01:15:13'),
('019a4c6e-c88c-729e-a278-0b4207ae1cc5', '38481dd8-5edb-4cfd-ac3f-de89befeb63d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:20', '2025-11-04 01:15:20'),
('019a4c6e-cb62-7354-9707-a392ab58d8c1', '88f8f4b6-7d06-4406-ad75-b8a21d4e5252', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:20', '2025-11-04 01:15:20'),
('019a4c6e-d2f6-7170-b09a-c8a402fa4c8f', '572b30a3-d496-46da-8a76-6b153c34a45d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:22', '2025-11-04 01:15:22'),
('019a4c6e-d47a-73b8-9c59-f16843231646', '13e6a743-b439-489f-8a89-619b92ddac29', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:15:23', '2025-11-04 01:15:23'),
('019a4c70-7012-72ae-b2e9-378a26e6b80b', '47a2f991-56b3-42c5-9a90-ee71e382d326', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:17:08', '2025-11-04 01:17:08'),
('019a4c70-7201-739d-b048-e97b9a8c7855', '621edb8c-aa26-4ae8-bb38-4aea16305e33', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:17:08', '2025-11-04 01:17:08'),
('019a4c87-026f-70f2-aafe-bcba8f50ecaf', '5062f7b7-1769-4d3e-8da7-28e2b50a104b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:41:47', '2025-11-04 01:41:47'),
('019a4c87-040b-70e9-b9c5-936bc892053f', '563c8413-d117-46ce-bcd0-a1550f1112be', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 01:41:48', '2025-11-04 01:41:48'),
('019a4c97-c818-726f-a567-7c61946b00c5', '77f3d81e-3171-4ee4-adb6-7787a89484fe', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:00:06', '2025-11-04 02:00:06'),
('019a4c97-c9bd-71b5-a5f2-7287d71bfaab', 'd8becb4d-2fc3-4de3-a4a1-38242103bcce', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:00:07', '2025-11-04 02:00:07'),
('019a4c97-fd76-7242-8f03-c6e4e17f6d42', 'e176a3b7-afdd-4be1-8f2f-1397952f570c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:00:20', '2025-11-04 02:00:20'),
('019a4c98-22c4-7092-a63d-a026950226e0', '81fac476-5f3e-47b9-8f22-409428354306', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:00:30', '2025-11-04 02:00:30'),
('019a4c98-5800-70e4-b240-303382c4d197', '181efc31-4b3e-4077-8302-d6df9bd80e18', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:00:43', '2025-11-04 02:00:43'),
('019a4c98-b46a-711b-9232-d7e18cbbf1ad', '995c4898-b710-4151-838c-3ecb6a26142c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:01:07', '2025-11-04 02:01:07'),
('019a4ca5-e6a1-7351-91c7-69d8620d8df1', '375d7022-0479-43b4-9c3e-f66c9e2cd73f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:15:32', '2025-11-04 02:15:32'),
('019a4ca5-e808-7310-9a75-a065e9234e94', '06b3bd73-eb29-4a20-9071-44752c198cb6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:15:32', '2025-11-04 02:15:32'),
('019a4ca5-f2c3-73b4-989b-039ebe482d2f', 'cf7730f9-294f-4e8a-86ed-d88502929772', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:15:35', '2025-11-04 02:15:35'),
('019a4cc1-6f08-714a-b5fb-a7b612e03a55', '474e4fd0-0132-47ca-b72f-26ec88787596', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:45:36', '2025-11-04 02:45:36'),
('019a4cc1-7089-73e8-84d0-b107da6462b5', 'f68514ff-fef0-4f01-ac30-d0fe80b69168', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:45:37', '2025-11-04 02:45:37'),
('019a4cc1-7d34-72c2-a8f2-b03870ac003c', 'bd2a2ead-3425-4e1a-bffc-ae0a9291f473', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 02:45:40', '2025-11-04 02:45:40'),
('019a4eec-f34d-724c-9d2e-b90e053ae9d0', '36b94628-899e-4f25-8915-ce69d6aa9480', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 12:52:22', '2025-11-04 12:52:22');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('019a4eec-f4d9-73c3-bb45-71cc9cb3e993', '48100445-a143-4aff-aef9-4de724c8068f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 12:52:23', '2025-11-04 12:52:23'),
('019a4eed-0848-7024-8794-a3262aac274d', '5d88ecbb-169c-454f-b510-9fe1c36f6ac1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 12:52:28', '2025-11-04 12:52:28'),
('019a4f5e-a4fe-727f-a502-4382a35e1fe0', '8aae408e-90a1-4faf-b107-64575fa49f1a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 14:56:34', '2025-11-04 14:56:34'),
('019a4f5e-a645-7140-add0-3d65a710d846', 'a3b9c127-b036-444a-88ca-d2cde2407bb1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 14:56:34', '2025-11-04 14:56:34'),
('019a5087-4792-71e7-9070-c4e2fdc7f856', '6c20cfcf-6d10-4bec-8c5b-39cee43c5cef', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 20:20:34', '2025-11-04 20:20:34'),
('019a5087-49e6-7229-b283-cd2e0e268fa4', 'aa82f2c2-1425-4384-8f3c-a35e02754be6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-04 20:20:34', '2025-11-04 20:20:34'),
('019a55ed-d1a8-731d-bb93-855f019238fb', '89e1ab6e-aa58-41dc-b9c5-253fdf21735a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-05 21:30:40', '2025-11-05 21:30:40'),
('019a55ed-d30c-7046-89fb-3539b46be857', '0c3a0b16-ff89-4acf-8fb5-0e6000001e7f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-05 21:30:40', '2025-11-05 21:30:40'),
('019a5726-e6c6-7335-bd52-06b7379d344e', 'e33d9724-961a-4a99-a62c-de9cd67cbe09', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 03:12:38', '2025-11-06 03:12:38'),
('019a5726-e81d-706e-b969-bdc0e64fb713', '00c1af4d-d44f-4b73-810f-a74310a523f0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 03:12:38', '2025-11-06 03:12:38'),
('019a5727-0447-70d6-b0ca-490c9b94b379', '7624fabe-0c9b-4e27-afcb-1aba2fe31017', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 03:12:46', '2025-11-06 03:12:46'),
('019a5999-aaf9-7263-b4a0-3154a5c7efd3', '63628bc5-33ba-44dc-b904-0be7442cfb11', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:37:14', '2025-11-06 14:37:14'),
('019a5999-ac55-72b2-a536-7e1bef2d2e05', 'bdc6e32e-e6cf-4300-a5f0-5a0ba11cf8f4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:37:14', '2025-11-06 14:37:14'),
('019a599a-7e13-70d2-a4fd-76242a3dba49', 'effeab57-4857-468c-b047-f0a683a8812a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:38:08', '2025-11-06 14:38:08'),
('019a599a-7f72-7271-a75f-2e05dcfaa9c1', 'f6e7b5c3-3184-4df2-8181-ef050e834096', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:38:08', '2025-11-06 14:38:08'),
('019a59ab-b01a-711a-9fdd-7b3bf04bebaf', 'be2cfc51-12a1-441f-a4cf-270f5973b893', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:56:55', '2025-11-06 14:56:55'),
('019a59ab-b193-7321-83f6-db0d2e9a4207', '21fa48c1-14f2-49f5-84b5-a6e2749afefc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 14:56:55', '2025-11-06 14:56:55'),
('019a59dc-793d-7280-8fa1-c07eb7b1cfd8', '4fd97b30-9dc6-4e2a-b28e-077b4d54b977', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 15:50:12', '2025-11-06 15:50:12'),
('019a59dc-7aa5-70e2-8c1b-be2b01fd1f72', '0427dcea-5a32-481f-ae95-fb12be962af4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 15:50:12', '2025-11-06 15:50:12'),
('019a5b30-5d35-703a-abfd-2bca6f6cbddf', 'febf0518-fe53-4037-9268-dd414070b885', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 22:01:27', '2025-11-06 22:01:27'),
('019a5b30-5f9a-721e-984a-20b6f2555500', '7709039e-abed-4e3e-bdf7-18a9c003e49d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 22:01:28', '2025-11-06 22:01:28'),
('019a5b31-5188-710b-9e89-4992626091c0', 'c9b28e7a-ae3d-4ec7-bcf5-d59d54ce08f1', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"asignaciones_view\", \"permission_id\": 36}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 22:02:30', '2025-11-06 22:02:30'),
('019a5b31-7bb7-726f-acac-0416ec895efa', '96e5c7bd-c214-4b0d-b658-61e1cd154a71', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-06 22:02:40', '2025-11-06 22:02:40'),
('019a6a9e-e995-732e-ac2f-9e7baa932ca6', 'e497a7fd-4292-45dd-97fd-5fb97b111eaa', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"eliminar_seguimiento\", \"permission_id\": 37}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 21:56:30', '2025-11-09 21:56:30'),
('019a6a9f-235f-7116-9589-6cf8fe672b61', '581b6cfe-60f2-445e-89ea-77f50403ce45', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 21:56:45', '2025-11-09 21:56:45'),
('019a6b06-0cd2-7356-9cda-62889549bc59', '427e9e73-588d-429e-9ee4-5d594804a6cc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 23:49:09', '2025-11-09 23:49:09'),
('019a6b06-0e9a-7234-9ee3-e837a1635089', '4bb9b8ee-45b5-4fec-bbbe-2820af3905a5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 23:49:10', '2025-11-09 23:49:10'),
('019a6b0e-c8a4-7148-abf8-dae1cc586dc0', '6018f132-55e3-45b1-a413-bd5b2549efd3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 23:58:42', '2025-11-09 23:58:42'),
('019a6b0e-ca2b-71cb-af0a-1be68abe9b3b', '83da59a5-f005-4bcf-8792-888ed8c27bca', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-09 23:58:42', '2025-11-09 23:58:42'),
('019a6b1c-c705-7098-8db0-91fcac1e6187', '8d06d87e-5913-4992-8bbf-a2c7ed1e6ef4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:13:59', '2025-11-10 00:13:59'),
('019a6b1c-c7c5-7128-9808-dec19d32e049', '29daccbf-6f18-4453-9963-e1dd4ab188c1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:13:59', '2025-11-10 00:13:59'),
('019a6b1c-f2d5-73de-bcc1-48e657849791', '97a0e15a-46d7-4415-a1dd-4c80d6ba3844', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:14:10', '2025-11-10 00:14:10'),
('019a6b1c-f449-72ef-8b66-8821d9a113d8', 'c4e4a21f-5ef6-4df8-a9be-da09c8d1073c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:14:11', '2025-11-10 00:14:11'),
('019a6b3a-955d-71f4-bd8a-2afcadc13203', '7da0da52-3445-4c36-906b-7171cfd65f98', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:46:32', '2025-11-10 00:46:32'),
('019a6b3a-973c-7270-841c-536fd8ab983e', 'd8ddbd66-ae10-4f83-9c57-6caa3af5c6df', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:46:33', '2025-11-10 00:46:33'),
('019a6b3b-0aca-7021-9c1e-fff885366229', 'fcf38684-8e23-46db-a696-926efb42a7d0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:47:02', '2025-11-10 00:47:02'),
('019a6b3b-0cea-728b-94f8-0ce4c50dffc0', '49c6ff48-4a05-4de0-95de-82b722cbe22b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:47:03', '2025-11-10 00:47:03'),
('019a6b3b-79b1-7365-8d28-c71bb459bd2d', '824c2908-3733-4846-b44f-c0d0c6a7a939', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:47:31', '2025-11-10 00:47:31'),
('019a6b3b-7b53-7032-b2fc-416a1f1fa4fa', '1ee4a02b-b3ab-46df-b82f-4674501302d0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:47:31', '2025-11-10 00:47:31'),
('019a6b45-88bc-7132-aa03-908d0c680eed', '8242d029-4531-451d-9dd9-dc5708636dad', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:58:30', '2025-11-10 00:58:30'),
('019a6b45-8a88-70df-a500-9d8ffdd7b013', '646d987b-97c1-4a82-86ee-f0deaa40de22', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 00:58:30', '2025-11-10 00:58:30'),
('019a6b4f-638e-7204-9a59-01e72e1de662', 'be63b060-dbbb-49e2-80f9-09e3a6e4ccc1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 01:09:16', '2025-11-10 01:09:16'),
('019a6b96-b930-721f-8838-e4fe04beb57a', '970a0be5-4fc5-48a2-9a5f-5ffc2a5817c5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:27:11', '2025-11-10 02:27:11'),
('019a6b96-baee-721b-a2a4-73d4f96b99f7', '29fe55cc-b7d3-4d1f-84fe-6591d046ebf7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:27:11', '2025-11-10 02:27:11'),
('019a6ba2-734b-709d-b3c3-7cd2cea7b341', '96728a63-cb02-4756-9da6-d162dc917a22', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:39:59', '2025-11-10 02:39:59'),
('019a6ba2-750b-7357-bcf1-04a2ada990e4', '46ff2c5e-cc5b-4c37-9289-63e5663045b8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:00', '2025-11-10 02:40:00'),
('019a6ba2-837f-73c3-97e0-aed8abb999ae', '52058bff-2dff-46fd-b0d6-97d430bd0075', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:03', '2025-11-10 02:40:03'),
('019a6ba2-856e-7033-bf15-d121948321d4', 'c91c01d9-15d6-4a99-9f11-5a9c686e35e0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:04', '2025-11-10 02:40:04'),
('019a6ba2-ac0c-736c-96f6-4f171421e4ab', 'd3327011-7e15-4326-800b-e2466199c29e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:14', '2025-11-10 02:40:14'),
('019a6ba2-ad7d-7344-9f60-90dba07120a3', '2eb2992f-aff7-4ae9-8cfd-7f0946184a53', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:14', '2025-11-10 02:40:14'),
('019a6ba2-d0a8-707e-8393-461218c7f2d7', '85f134b2-dce3-481f-ab86-fb3f2ebd0bee', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:23', '2025-11-10 02:40:23'),
('019a6ba2-d2f6-7216-96f7-738fe0242c95', '16359ffa-98f6-4eca-b767-62611542731b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:24', '2025-11-10 02:40:24'),
('019a6ba2-db4e-70f1-a144-7f2224b6e671', '71139c7b-22bd-463e-b8e1-4c6569bcdc3f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:26', '2025-11-10 02:40:26'),
('019a6ba2-dce1-7112-99fa-ac093b7e8fd5', 'a9629494-d16d-4b1f-95bf-3422bdd46226', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:26', '2025-11-10 02:40:26'),
('019a6ba2-fd1b-7353-8b4b-023895612ca1', '9233827a-f987-41f6-9f16-46083f4ddd73', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:40:35', '2025-11-10 02:40:35'),
('019a6ba3-c91a-7098-a60f-5037f99a1ed7', 'a12747c4-eddb-4a17-b936-0f1727757fc6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:41:27', '2025-11-10 02:41:27'),
('019a6bab-05fe-70ce-bb7d-c12fecfdf642', 'c5504479-c7f7-429c-a692-af691cacffb2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:21', '2025-11-10 02:49:21'),
('019a6bab-07a9-73e8-bfc0-ce51848b4226', 'aa9ab3c8-074f-48e2-a3b7-c9815c646bab', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:22', '2025-11-10 02:49:22'),
('019a6bab-225d-72d2-8921-10840adc319a', 'eddcb80e-2a87-4c48-ac9f-190c2f51bdd8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:28', '2025-11-10 02:49:28'),
('019a6bab-493c-7383-80ca-81b1eda9b3d2', '05140608-e9b1-45e6-a0cd-0b12ae6113fc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:38', '2025-11-10 02:49:38'),
('019a6bab-4aed-73fd-9c98-0fcaf23a2e2b', '2ab3154d-9a81-4084-a1a5-9ca2f1aba0aa', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:39', '2025-11-10 02:49:39'),
('019a6bab-54cb-7211-9834-94714265ee45', 'e3cc2d0f-9841-4ce1-9e39-2be03f746143', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:41', '2025-11-10 02:49:41'),
('019a6bab-5741-733e-aff2-116978bb240e', '4f769ad3-b35f-4ac3-a835-40186aabbaa7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:42', '2025-11-10 02:49:42'),
('019a6bab-5df6-731f-9a75-af4dc38135d6', '12cd0d54-5fce-4ce0-b3c9-3514270c8246', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:44', '2025-11-10 02:49:44'),
('019a6bab-5f67-7301-b0d3-3c58a65c4011', '126e80f4-9110-4076-8639-923881eb58fa', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:49:44', '2025-11-10 02:49:44'),
('019a6bae-3142-7294-8ee1-765eb8078291', '7e0d5e11-6473-4e4a-904c-1f90a2ae7dbc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:52:49', '2025-11-10 02:52:49'),
('019a6bae-3285-7139-ad33-0236f83e29ca', '196bf630-3734-472d-9a67-cd996d55eade', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:52:49', '2025-11-10 02:52:49'),
('019a6bae-9cfc-708d-a56a-fb64755664fa', '6345187f-4e2f-4742-8fce-8bcc8d0c64d8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:16', '2025-11-10 02:53:16'),
('019a6bae-9f56-70b2-8d7e-77a6095c1bcc', '9873b44b-9803-4df5-b6bd-b5797713fb3b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:17', '2025-11-10 02:53:17'),
('019a6bae-a5f5-7152-970d-024540bbee97', '6e28e859-be21-4fc3-9ce3-5331d69365fb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:19', '2025-11-10 02:53:19'),
('019a6bae-a817-72fe-8c52-5915fea0cb4f', '27c7707e-5594-400d-89d8-6cdd56d15a1b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:19', '2025-11-10 02:53:19'),
('019a6bae-afd2-72e3-baef-d736f144b29e', '44c09af5-2651-4476-82da-7390a3f91ce7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:21', '2025-11-10 02:53:21'),
('019a6bae-b167-72f4-9d42-8a0263aab2f5', '866c48d9-df95-4695-a68d-f7f6630a5e56', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:22', '2025-11-10 02:53:22'),
('019a6bae-bc05-720b-a258-8017485feeb3', '06c67e56-5b36-4fb6-a760-e897869d18b4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:24', '2025-11-10 02:53:24'),
('019a6bae-e0eb-70ea-8367-d401f1e4cae8', 'a39106b0-2e46-472f-9ebb-83554fb139a5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:34', '2025-11-10 02:53:34'),
('019a6bae-e294-7238-92d9-b66d435b94bc', 'c411e7e3-c5f4-48f5-bf7c-837f2b314e13', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:34', '2025-11-10 02:53:34'),
('019a6bae-ed9e-701c-b34e-2708651cc0fd', '0fdabf90-3451-4123-8072-110f99b0a4e3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:37', '2025-11-10 02:53:37'),
('019a6bae-ef07-70e8-a6dd-084b7b154d8b', 'f876f224-1ec5-4d72-8f57-8b0ffa4351a5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:37', '2025-11-10 02:53:37'),
('019a6bae-f962-730f-b6ec-6215ef96fbea', '22c19752-5584-4584-ac09-b9b871b76c25', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:40', '2025-11-10 02:53:40'),
('019a6baf-02c6-724e-a297-62e665d21d42', 'f87ade23-5f48-41bf-8fa9-e45b85de77e2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:42', '2025-11-10 02:53:42'),
('019a6baf-0b07-70af-ae3d-1c35dcb76ae0', '77356738-5eb4-46df-9bc2-d10805767617', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:45', '2025-11-10 02:53:45'),
('019a6baf-0bd7-71ad-9df5-50ce27be5331', 'a42afc28-1306-4c42-8ce2-c3fba53ee492', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 02:53:45', '2025-11-10 02:53:45'),
('019a6bb4-e849-70b6-85a7-9dff28346dff', '11f66702-045f-4d07-8a25-135f157c55d3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:00:09', '2025-11-10 03:00:09'),
('019a6bb4-e9db-7046-9ffb-e2b7807cc51f', '65b29199-1df6-4394-acf4-048bf6b885c8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:00:09', '2025-11-10 03:00:09'),
('019a6bb5-7257-7195-9c4d-3c9c4eda3269', 'abed2ebe-b2e2-4feb-8be9-da0b0b59abca', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:00:44', '2025-11-10 03:00:44'),
('019a6bb5-73be-71c9-b734-d016210c280b', '57dd064d-d039-45e5-87df-a98e2a79989a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:00:45', '2025-11-10 03:00:45'),
('019a6bb5-997f-7336-a1f2-1adba65e67f4', 'bdbafc0e-d449-45d2-9751-bca51fc21e34', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:00:54', '2025-11-10 03:00:54'),
('019a6bb5-b3d8-737d-850b-78a488cb3692', '32d8e676-4523-4bcd-bcd9-cd0b2b89e788', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:01', '2025-11-10 03:01:01'),
('019a6bb5-b53d-7267-ae20-232ae1290dee', '09abd2dc-f57a-4f32-b901-4c1aab3e98b0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:01', '2025-11-10 03:01:01'),
('019a6bb5-c08e-73a2-8f39-c297d1b60438', '2e4c62b7-5383-49bd-8be2-d6cb76ebfada', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:04', '2025-11-10 03:01:04'),
('019a6bb5-c1fc-7265-9486-18a376a0c9da', '5db0efdb-7792-445b-87a7-c0d2c17e47e1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:05', '2025-11-10 03:01:05'),
('019a6bb5-ec83-7365-83b2-0c6066852c35', '07628bbc-ae81-4d2e-a6f6-28fe535d4f77', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:16', '2025-11-10 03:01:16'),
('019a6bb5-ede4-7146-9270-3b4b5e878bd8', 'c9b902e1-e69d-48e1-8a4a-ec506b891e5d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:01:16', '2025-11-10 03:01:16'),
('019a6bba-2282-733a-bf36-3addb19b7604', '652a470f-9f5d-4bd3-8f66-44528ffca4c9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:05:52', '2025-11-10 03:05:52'),
('019a6bba-2423-726b-852f-d31e9b1c06da', '2af4d8f8-df2c-4feb-b7df-5d1b8fe7c0fc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:05:52', '2025-11-10 03:05:52'),
('019a6bbf-da0b-713b-bc62-d13ef19600d6', 'fe2817a3-72bf-4abf-bfd0-d28423c1be6b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:12:06', '2025-11-10 03:12:06'),
('019a6bbf-dc4c-7134-87da-acf5fd82e321', '182132d4-5118-4f2e-b736-2627ce9959dc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:12:07', '2025-11-10 03:12:07'),
('019a6bc1-9b05-731a-9d1f-4afb96a1c23a', '017281e6-0998-4d63-945b-e340eaf1ee17', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:14:01', '2025-11-10 03:14:01'),
('019a6bc1-9ce4-73e8-af81-73b5cadb3f7e', 'fc1fe81c-fcfc-44b4-822b-b53d930c1571', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:14:02', '2025-11-10 03:14:02');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('019a6bc1-b568-7159-85f1-e6bbdbc956be', 'a7b6d958-f8d0-4afd-88ab-9546f906424e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:14:08', '2025-11-10 03:14:08'),
('019a6bc1-b746-72b3-8ed8-6c02fa6ea785', 'ebeacbfc-9e27-43b1-a8e7-41767bfe7284', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:14:08', '2025-11-10 03:14:08'),
('019a6bc7-4cb5-729f-b967-ee1259937e7b', '0c65e391-2eab-4574-ac16-f2afda0fde1a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:20:14', '2025-11-10 03:20:14'),
('019a6bc7-6233-70a5-aa57-2d8e95a2d966', '4a0d7898-c43e-4524-982b-31a6d5f127ca', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:20:20', '2025-11-10 03:20:20'),
('019a6bc7-74a5-7348-a3f5-064c1fbdba77', '05dfed7e-63e7-4b10-9aa6-0270f27fced4', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:20:24', '2025-11-10 03:20:24'),
('019a6bcb-4b60-71e0-bbe0-bab6449ac611', 'be0c7983-4006-4d0e-9c19-331394255e7b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:24:36', '2025-11-10 03:24:36'),
('019a6bce-e4db-7213-9d6b-71352c0fcfa7', 'd5953961-9b14-4a57-9964-c0e89fc83cbd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:28:32', '2025-11-10 03:28:32'),
('019a6bd0-c05b-706f-8ec3-b27cbfff02fd', '3a5be732-499f-4853-96e5-fbdf1d8d68ba', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:30:34', '2025-11-10 03:30:34'),
('019a6bd1-ea6d-70ed-b49e-89f144e6aa3d', '63ffae17-8722-4408-8d04-f06474e7fea8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:31:50', '2025-11-10 03:31:50'),
('019a6bd2-076e-7338-9525-ebcc34760d66', '8189418f-fd27-4b4e-a72e-4f8c4a563ca7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:31:57', '2025-11-10 03:31:57'),
('019a6bd2-925d-70a7-bbab-2fda636782bb', 'c8969fdf-d1ca-4400-9e9b-3be2d5a28a57', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:32:33', '2025-11-10 03:32:33'),
('019a6bd6-9a2b-7072-a2d4-0c3f9a993231', '1121499d-8f32-432b-a2f9-6bb211c09293', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:36:57', '2025-11-10 03:36:57'),
('019a6bd7-3818-72b1-be04-4b7490f1344c', '0306c1ff-cec1-4de0-83fe-58718f2e0927', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:37:38', '2025-11-10 03:37:38'),
('019a6bda-12b5-705e-948a-cf64457d0d6d', '7e7277f9-0348-4c14-9caa-57342fa7a62c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:40:45', '2025-11-10 03:40:45'),
('019a6bdb-018f-71c7-85a0-001993fde5f7', '5cced7ab-9dad-429d-b4fe-867356943a92', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:41:46', '2025-11-10 03:41:46'),
('019a6bdb-0bf2-7051-b424-ed3a3503c217', 'c89d2fbf-8c65-4f57-bbde-3251f03f33ab', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:41:48', '2025-11-10 03:41:48'),
('019a6bdb-14e3-713b-aee9-04a05b4a4ae0', '46224570-4dce-4940-a0df-d697329c4496', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:41:51', '2025-11-10 03:41:51'),
('019a6bdb-1e53-706a-8d70-50c931bf4919', '890e6b9d-7f37-46cd-9ffc-fd26240f72e8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:41:53', '2025-11-10 03:41:53'),
('019a6bdb-2b0d-738d-86ba-dd3c3d6cdc59', 'aa4681a4-aa58-4b6c-9a25-c504dcf6a378', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:41:56', '2025-11-10 03:41:56'),
('019a6bdb-40b2-7215-a819-8bd12c9e24f4', '33f34ee7-371c-4b4a-a317-bf985e8a0e70', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:42:02', '2025-11-10 03:42:02'),
('019a6bdb-56c1-7001-a73e-963cc1ca1685', 'f317979b-39a1-4b99-a354-5e22c5dab263', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:42:08', '2025-11-10 03:42:08'),
('019a6bdb-69d4-7096-b72e-da11c4b431fe', 'a851bcd0-eae1-429e-a73c-e90852c7ab7b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:42:12', '2025-11-10 03:42:12'),
('019a6bdb-954c-7225-b837-87e06d65edbb', '6a2300ec-cf5a-4378-827f-c3f903ba9bb5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:42:24', '2025-11-10 03:42:24'),
('019a6bde-15c9-7370-9404-42cc61c51943', '5e02f31d-43c8-4076-890e-6d031060cf5f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:08', '2025-11-10 03:45:08'),
('019a6bde-1e6d-713e-a7c3-cc8cb33e5f23', 'ad4b96fe-e442-449d-9d85-95bc4f3c9a2c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:10', '2025-11-10 03:45:10'),
('019a6bde-26a7-722d-9ca7-95d145cbd0f4', '72973587-a5dc-4dba-91c0-a7a394bd4d1a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:12', '2025-11-10 03:45:12'),
('019a6bde-78de-71be-9d51-71257de6dde0', '1bdccbc8-71cc-43c7-89a6-0ba87c6ca1d6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:33', '2025-11-10 03:45:33'),
('019a6bde-83e2-718d-821c-1b900ead685d', '980ac64a-42c1-4f66-b260-47e39f55c3f6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:36', '2025-11-10 03:45:36'),
('019a6bde-8c49-7114-b42b-847188332f95', '4bba4d8b-49f2-4725-a9c5-24cf5830fa92', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:38', '2025-11-10 03:45:38'),
('019a6bde-a51a-7317-9229-9cddac36f148', 'c9f6f47a-0cc6-4244-b17f-abcae2f98564', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:45:44', '2025-11-10 03:45:44'),
('019a6bdf-2ff8-7282-9729-ab0499de5e3e', '3690687d-a087-4fa5-85f0-d772f985d3eb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:46:20', '2025-11-10 03:46:20'),
('019a6bdf-8070-7380-9789-9cd67fe5a693', '54bf522b-53b0-4ada-aa49-28461097b416', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:46:40', '2025-11-10 03:46:40'),
('019a6be3-fd0c-736f-942f-edeff66b5e58', 'dfdbf4d7-c350-44e3-ad71-19133b9bb4fd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:51:34', '2025-11-10 03:51:34'),
('019a6be3-ffe9-7325-875e-2ca4487cada5', 'ba16e16c-a001-4162-b0b6-f60956485dda', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 03:51:35', '2025-11-10 03:51:35'),
('019a6bec-86f1-72aa-9b47-266f49e03d1b', '2d37bc73-5bf1-462e-8a73-3c7e603d3922', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:00:54', '2025-11-10 04:00:54'),
('019a6bee-2f97-7071-8fbe-527af20d5d62', 'f1355f44-7896-46fa-848d-b6007ba218cf', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:02:43', '2025-11-10 04:02:43'),
('019a6bf1-0ec5-72f0-9a35-8b62b9024f40', 'b62f7145-008b-4d4d-a20d-f530a4fc8067', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:05:51', '2025-11-10 04:05:51'),
('019a6bf1-3f55-71ed-adf8-0361476e2e3f', 'abecbebe-243f-4370-b56b-1dab52fbfd0c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:06:03', '2025-11-10 04:06:03'),
('019a6bf8-ea0b-7395-ada7-1569302a1eea', 'd3c0c729-9b13-4eac-88d7-91653ef43a8d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:14:26', '2025-11-10 04:14:26'),
('019a6bf9-0cea-71ff-b640-f72d5fdbc664', '3c39adba-9264-483f-a86b-1e92ccd8c8d6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:14:35', '2025-11-10 04:14:35'),
('019a6c00-2639-7359-8189-96f133390769', 'b2cdbb72-d029-4ea4-bd33-12dc7e7796b9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:22:20', '2025-11-10 04:22:20'),
('019a6c02-7f47-70d4-afcc-dbe3722c7f37', 'da28fd55-9558-4db7-9190-8847a4583574', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:24:54', '2025-11-10 04:24:54'),
('019a6c06-ded6-7367-a0fc-de8fb9053c3c', '3f69d35b-2771-4467-8822-2b13f04bd2a3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:29:40', '2025-11-10 04:29:40'),
('019a6c0a-9d8d-718f-9693-e61f04e44c1c', '07fe6525-8977-4188-aae3-a27119b5d08f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:33:46', '2025-11-10 04:33:46'),
('019a6c0f-239c-7370-ab2c-a0a823f570c3', 'e0ff1fe8-6924-4d77-b93a-686799408fa7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:38:42', '2025-11-10 04:38:42'),
('019a6c17-ded7-7038-bb3e-4a427a325813', '461fa852-fa5f-40dc-bcb7-08c69fabb7f2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 04:48:15', '2025-11-10 04:48:15'),
('019a6f9b-6665-731d-b452-be0e650fb7b8', 'eabeaf30-65ea-4157-afa1-3b3542aeaee1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 21:10:46', '2025-11-10 21:10:46'),
('019a6f9b-6fc8-732b-bf4e-23fcd7adaaa2', 'db585605-2a1d-4c6c-8405-4d9ef9dfa4aa', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":116,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 21:10:49', '2025-11-10 21:10:49'),
('019a6fa0-abd4-7053-97d7-b653b5e7f43d', 'adba74fd-164f-4e68-a871-9b099705c46e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 21:16:32', '2025-11-10 21:16:32'),
('019a6fa0-d9f8-70e3-ae43-d3c08e568d3b', '156ec8d3-66f9-4908-a667-a9b4e70f71b5', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":116,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 21:16:43', '2025-11-10 21:16:43'),
('019a6fb7-5dfc-7083-a9ce-77d37994c51b', '9e93b560-fa0a-429a-9bb5-25505e107d19', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 21:41:19', '2025-11-10 21:41:19'),
('019a6fca-1f91-73c8-bfba-623b70b34c45', 'd91e6ce9-cf17-40e3-bd0f-aa33c4b6531e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:01:48', '2025-11-10 22:01:48'),
('019a6fca-58c7-7006-9abd-9fa83881aab2', 'baca2be0-940f-42f6-8e5b-999d2e8897f0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:02:03', '2025-11-10 22:02:03'),
('019a6fca-6e6d-7319-80b4-0a68e26ca9fb', 'eb8af53e-ceca-4cb7-985f-c844889f0c36', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:02:08', '2025-11-10 22:02:08'),
('019a6fcb-c8e8-70b1-9813-ce8a5bc0e318', '2df3d8cc-2d02-4163-b0d5-2afbb2656f00', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:03:37', '2025-11-10 22:03:37'),
('019a6fd1-64f9-7012-99c1-971930d80144', 'e8a4a460-d198-4aba-97e3-64f4b2fcc13c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:09:45', '2025-11-10 22:09:45'),
('019a6fd1-7e12-70ae-a991-58d8c86da634', 'f23f6eaf-b4f2-4dc6-9e20-bda71ac777a1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:09:51', '2025-11-10 22:09:51'),
('019a6fdb-6b65-7344-b9ee-903ad0d7d6ef', 'a1f2ec33-4772-411d-b560-f0566b5fe983', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"delete_postulacion\", \"permission_id\": 38}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:20:42', '2025-11-10 22:20:42'),
('019a6fdb-9445-7304-8aaa-0f2b3fea6749', 'eed96ef1-79d3-4f36-99ed-f75b5ab97568', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:20:52', '2025-11-10 22:20:52'),
('019a6fe7-8a2c-705a-86ba-efba466b0735', '93c19c92-0497-4608-9c95-9f50e9d53997', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 22:33:56', '2025-11-10 22:33:56'),
('019a7002-ee08-723d-90da-f12a8b6da953', '8d9cbefe-4fb9-4edb-865f-430be93c7992', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"monitoreo_view\", \"permission_id\": 39}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 23:03:51', '2025-11-10 23:03:51'),
('019a7003-1da8-7107-aeac-7f33c9e5ecb2', 'aedd0856-f9a1-4c23-bce1-0da3f82c226a', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-10 23:04:03', '2025-11-10 23:04:03'),
('019a70d9-10ca-7297-b0cf-2240979411f0', 'badccbfa-451a-48d2-97c5-1c05d6195288', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 02:57:45', '2025-11-11 02:57:45'),
('019a70dc-5727-7224-84a1-f62f7ac13d7d', '233cc9f0-43ae-47f7-8e93-57445a6a5dbe', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:01:19', '2025-11-11 03:01:19'),
('019a70de-3711-7246-a2e3-fac06174cca2', 'af515a6b-2dc7-4940-8422-78c430576cb7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:03:22', '2025-11-11 03:03:22'),
('019a70ec-6205-7309-99fd-db240727bc0d', '073b06f7-bf34-4349-a71e-0dbb91c7f5d1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:18:51', '2025-11-11 03:18:51'),
('019a70ec-80b7-735c-8efa-be856aab434e', '035cb609-7a01-44d0-b947-e0046aa4fb54', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:18:58', '2025-11-11 03:18:58'),
('019a70ec-8cd5-734f-9bb8-8e9addc9a37c', '727f0f69-8eee-4332-bd98-ba6933632807', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:19:02', '2025-11-11 03:19:02'),
('019a70ec-9a79-7375-80a7-719d2cacb694', '5379d014-e398-4ea4-83cc-adcea59c022e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:19:05', '2025-11-11 03:19:05'),
('019a70ed-1130-7388-8a08-4d72d986f3f9', 'f1164f9c-6bf4-475d-b2e7-29ea2da133aa', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:19:35', '2025-11-11 03:19:35'),
('019a7101-0cc6-72a8-a2c0-40fecd089a9a', '95437c58-3fcf-4081-b93a-e13118dd0f26', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:41:25', '2025-11-11 03:41:25'),
('019a7105-c35b-7240-838f-49089e382d39', '7e6b1d1b-1646-4d7c-9379-2d5132cfa142', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:46:34', '2025-11-11 03:46:34'),
('019a7105-d2cd-73d5-bf1a-4f57ee31569c', '7eafd446-2450-411c-af63-1024436add54', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 03:46:38', '2025-11-11 03:46:38'),
('019a7346-9b6f-7006-b2c5-1a61e5c07eef', 'b996d29a-7c65-40ba-879b-4e4f92e7fe3a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:16:38', '2025-11-11 14:16:38'),
('019a734d-4638-7176-8096-5aea3f6276ea', 'b50eaa71-57fd-43ed-aba8-3bedc364d79d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:23:55', '2025-11-11 14:23:55'),
('019a734f-5dc2-711e-b604-4f6e9a6f61b6', 'c263c98a-5947-4a1c-819d-e48d8f54edd9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:26:12', '2025-11-11 14:26:12'),
('019a734f-c09d-7068-8e7b-159464f94812', '3d8b3909-a6ed-4d13-91c6-e3bc8dcaa48e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:26:37', '2025-11-11 14:26:37'),
('019a7350-02e2-707b-a59d-806edc759587', 'b436a2bf-514e-4067-a9b3-5b05bf08e9fd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:26:54', '2025-11-11 14:26:54'),
('019a7350-34ac-7332-a84e-2c4c39086277', '91c7c103-9bad-451f-bde2-cd89ef5ada53', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:27:07', '2025-11-11 14:27:07'),
('019a7350-4e30-737b-a93b-e01757b5ca3d', '2d2d4860-1d28-466f-818a-b765e8f17c94', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:27:14', '2025-11-11 14:27:14'),
('019a7350-75ea-7143-a8f2-5f49f2eaac15', '53ff61de-a554-419d-a71c-a3b712f0c1f8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 14:27:24', '2025-11-11 14:27:24'),
('019a7370-b5e5-7113-b7db-79ffb147b802', '4f7fc731-8012-495b-9987-cff3a548b15a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 15:02:37', '2025-11-11 15:02:37'),
('019a7452-215c-7254-8ad9-36c1faaf253d', '61daa22e-8264-4331-879f-d9522875242c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 19:08:50', '2025-11-11 19:08:50'),
('019a7456-27d1-7303-8427-8efdfaf927c6', 'e18612d2-95b7-4e44-b891-752411a4e7d1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 19:13:14', '2025-11-11 19:13:14'),
('019a7476-5b76-7302-90ca-4dd94dd57ba5', '994e72ce-77e5-444b-9fb3-4fa41a63b169', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 19:48:25', '2025-11-11 19:48:25'),
('019a74df-1a55-7066-9ccf-b7525e0dbf0e', 'be641049-7072-4d0d-9b5c-88b0faf2ec61', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 21:42:49', '2025-11-11 21:42:49'),
('019a7509-c72e-7003-b8da-a55c0acce8a7', 'fa54a02f-bc17-4539-a94e-96cd44b52e5b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 22:29:26', '2025-11-11 22:29:26'),
('019a750f-4e03-70ff-a06a-d52008c05558', 'bb135133-bcf1-43f9-835f-b660e582c5c9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 22:35:28', '2025-11-11 22:35:28'),
('019a750f-dfc9-7021-b5e1-411b97b09dca', '0d62989d-357c-46d5-8eff-bbd3781ea177', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-11 22:36:05', '2025-11-11 22:36:05'),
('019a75b4-96f1-7000-931c-c0683d7e47b3', 'aa05c4c7-b676-452e-bbe4-5b721a8e003e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:36:00', '2025-11-12 01:36:00'),
('019a75b4-b8f7-725a-8855-7a1b7b528780', '419a4b5c-fda8-44f1-8502-3eafe2e2598e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:36:09', '2025-11-12 01:36:09'),
('019a75b4-dda8-73e0-ba2f-d017df0c72f5', 'd5a2a401-77ee-44da-b2a0-cca390fdb245', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":1,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:36:18', '2025-11-12 01:36:18'),
('019a75b5-357f-72f4-a7f0-abd90b09eafc', 'db3a32bb-dcdc-4355-b84f-195f35fd3acb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:36:41', '2025-11-12 01:36:41'),
('019a75b5-5a09-7050-ae0a-6a6fa4b91cae', '5c0f6560-ab3a-4224-a1b3-d0529b870d01', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:36:50', '2025-11-12 01:36:50'),
('019a75b6-0da4-72ec-b28b-7b99a5d9bc93', 'ff897415-af6d-476c-8874-c717423886fd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:37:36', '2025-11-12 01:37:36'),
('019a75b7-24bc-714f-a511-ba6a6ac0e08a', '2f6705e6-c8f0-488e-a101-d7d2fc417175', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:38:48', '2025-11-12 01:38:48'),
('019a75bb-a99b-73fe-b2fb-b7409f0b4ac3', 'ecac962e-c4f5-4312-856e-65f7b601fc98', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 01:43:44', '2025-11-12 01:43:44'),
('019a75cc-b8e4-734a-a734-246323764fb8', '66fdb1f7-8142-40da-a4e7-a3dc693231ee', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:02:22', '2025-11-12 02:02:22'),
('019a75cc-f7c9-72fc-884d-5ac932c36758', 'ecc6ec8b-0cc1-460e-b349-8c386b12fb02', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:02:38', '2025-11-12 02:02:38'),
('019a75d5-9c54-70e6-b0d0-84575e73bb50', '12767228-fe34-4dd9-946a-38878a3b110a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:12:04', '2025-11-12 02:12:04'),
('019a75d6-63a8-7269-acb8-462f304db0ff', '490f38b5-1d17-4643-9d8b-21a699d439a9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:12:55', '2025-11-12 02:12:55');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('019a75de-8d37-736d-8fe6-697458a7482a', '161d8a18-a498-43b4-ac1e-8203a1de93b9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:21:50', '2025-11-12 02:21:50'),
('019a75e1-109c-72ca-a17b-fc748af06e08', '5916f7c2-7d08-45f0-8a78-5ed3562e3353', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:24:35', '2025-11-12 02:24:35'),
('019a75e4-4f4b-73ba-8909-f9e944903a9e', 'f963f4ed-fa56-4fed-93ef-f777979e70c0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:28:08', '2025-11-12 02:28:08'),
('019a75e6-94b6-73dd-a9c7-5d780927aef4', '26eeea19-21a8-4084-9973-6393af863866', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:30:36', '2025-11-12 02:30:36'),
('019a75e8-75d1-7273-b192-aed4e05a37ae', 'd454b3ad-67ff-4138-adc7-42999a5a8086', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:32:40', '2025-11-12 02:32:40'),
('019a75ec-1f0b-708c-af64-c4152a0c06bd', 'b7dd16ff-78cb-4071-962e-282b38715916', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:36:40', '2025-11-12 02:36:40'),
('019a75ef-3fdf-723f-a5b1-79a02c0fee41', '29caa44c-0b10-4968-b145-25b3db0248df', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:40:05', '2025-11-12 02:40:05'),
('019a75f7-1b95-736c-b878-fc7fa17ca500', 'c7efa085-f3e3-4c97-8c61-39370626b158', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:48:40', '2025-11-12 02:48:40'),
('019a75f9-05f9-73e2-9fef-1ead16892fc8', '92283920-0945-4dd9-99f2-c5bc3cadb98c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:50:45', '2025-11-12 02:50:45'),
('019a75f9-73f4-72bd-a20d-2cd5c2bc30b8', 'b761c0e7-51b5-46e3-aa18-14c7f0ff407d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:51:13', '2025-11-12 02:51:13'),
('019a75fc-6246-7136-829a-90bac802f025', 'bb11a60a-18bb-4f0b-8927-a347a05f2f7f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:54:25', '2025-11-12 02:54:25'),
('019a75fc-d6e8-7322-9162-b18258d67ded', '2c1aa2de-6809-4465-b39a-ed58fa971017', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:54:55', '2025-11-12 02:54:55'),
('019a75fe-a67a-71c8-8baa-233f3fc6c305', '2a00b24e-7fda-4f22-b77f-fdd91470f729', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:56:54', '2025-11-12 02:56:54'),
('019a75fe-d22b-731a-96f5-a56b3798ec6f', '2fcf0291-0bc4-4de5-b1a5-0ad23ded5832', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:57:05', '2025-11-12 02:57:05'),
('019a75ff-2d39-7384-b2d3-1f53bcf4e351', 'a0b8cfc6-846e-4d67-86f7-0f79e26bc5a0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:57:28', '2025-11-12 02:57:28'),
('019a75ff-5fe1-73c9-a4e7-9d89035a05f8', '5e3a0fa5-2930-4d76-a446-7d9b6ff9a776', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:57:41', '2025-11-12 02:57:41'),
('019a75ff-8bcb-724f-a45e-4625e59311e2', '9728e14e-94f7-40f5-b63a-b177b7f7d339', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:57:53', '2025-11-12 02:57:53'),
('019a75ff-a01e-73e0-aa70-65f377ee73a9', '1364293e-fe1d-4c15-84e2-1a985d2dc2d7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:57:58', '2025-11-12 02:57:58'),
('019a7601-0029-71b1-86d3-848d2a0c3995', '31b03362-7ad1-40f0-8b65-0d5ade4b8f11', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 02:59:28', '2025-11-12 02:59:28'),
('019a760a-4dbc-7033-8c55-8543196657c4', 'abbf4c0e-d77a-45ef-8f54-5ca58266b3bd', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:09:38', '2025-11-12 03:09:38'),
('019a7615-1bd6-7015-b27f-3a1158b8df2e', 'ce0f6e33-4bd2-4a46-8434-d53705cfd5ca', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:21:26', '2025-11-12 03:21:26'),
('019a7615-87d6-7217-a360-c3f16baae411', '2e9fab09-e181-4063-a7fd-7a7b5f864173', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:21:53', '2025-11-12 03:21:53'),
('019a7616-32dd-737f-b02d-850abbd11ab2', 'b97fbbb0-bcf4-4a51-a6d1-55960580dc27', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:22:37', '2025-11-12 03:22:37'),
('019a7616-aab0-72eb-89e0-50ea79cd4b5a', '9c10e696-ffa8-4ab2-bccd-dcb27a055ff6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:23:08', '2025-11-12 03:23:08'),
('019a761a-d088-73ed-854a-04193008a3f8', '7da9650f-bb36-4885-b788-b31a5b6bc0f6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:27:40', '2025-11-12 03:27:40'),
('019a761c-a653-737d-9411-8189f18a1e98', '945c8114-0921-458c-8021-26bf3f18e15d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:29:40', '2025-11-12 03:29:40'),
('019a761d-0532-7028-b079-873a0e19ec2d', '5867acb5-cec6-422e-bdf8-4a9eed1b2abc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:30:04', '2025-11-12 03:30:04'),
('019a761e-cfea-7315-9d69-4fda5e96ffa4', '45264cdf-2190-486e-b655-537669194b60', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:32:02', '2025-11-12 03:32:02'),
('019a7622-a799-718e-a720-80bef7f7cb3f', '7f3c6c11-96ce-4d88-aabb-3e6ef74b65e8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:36:13', '2025-11-12 03:36:13'),
('019a7623-7b1d-70f4-8549-265f6850c992', '5021c932-6b94-4757-938b-efa5da943666', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:37:08', '2025-11-12 03:37:08'),
('019a7623-8ba6-72a7-8406-e5b056d93ecb', '903efb1e-0861-41c7-90ea-449b3ccba0f3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:37:12', '2025-11-12 03:37:12'),
('019a7624-405e-710b-b2b7-cbe37063a85d', '4e14c08a-c1db-4a11-8ff6-474234ebc1be', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:37:58', '2025-11-12 03:37:58'),
('019a7624-88ee-7062-b911-e999f04d0a7b', 'cdf9aa79-493e-4d6f-8f48-7eee61a15c72', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:38:17', '2025-11-12 03:38:17'),
('019a7624-f2e0-717b-b415-04dc1f4ac6db', 'eca737bc-c145-400a-ae9c-e019c543ddec', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:38:44', '2025-11-12 03:38:44'),
('019a7625-46ac-7350-8d03-37f864b3d184', 'd83dbd48-121f-458d-8969-1267849ffbf0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:39:05', '2025-11-12 03:39:05'),
('019a7629-73a6-73f1-86d2-8dae4cf073e7', 'a99b1c4a-d8fc-4954-bff0-bf1cb1396cc3', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:43:39', '2025-11-12 03:43:39'),
('019a7629-ab10-7258-a399-02215391caa0', 'e2eff02f-1ad7-4203-994c-e963dc662e38', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:43:53', '2025-11-12 03:43:53'),
('019a762a-2972-73c2-8d0f-383d72493055', 'e09b2709-723d-4325-946b-2d8e728136cb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:44:25', '2025-11-12 03:44:25'),
('019a762a-4408-703b-a404-62b4c1b50632', '1e656ee0-1515-41b6-b227-d2b5f44d5b07', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:44:32', '2025-11-12 03:44:32'),
('019a762b-34d5-7238-8350-9d248830f65f', 'ed8a4bd2-7a77-45ee-9d33-9c4d4045df65', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:45:34', '2025-11-12 03:45:34'),
('019a762b-4744-71a7-929c-a1fab54d1bc3', '9924d159-51d4-43f6-8a6c-3c04a61ce99b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:45:39', '2025-11-12 03:45:39'),
('019a762b-6287-70de-9097-1246e74906a8', '03a798a9-763e-4d1a-8d7a-989e1e236904', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:45:46', '2025-11-12 03:45:46'),
('019a762c-b4c8-72f8-8082-57fce15eee7f', 'ec662a13-6ea5-4ef4-9461-de5b36d53823', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:47:12', '2025-11-12 03:47:12'),
('019a762d-368a-71ca-9d53-67e1dbf2eb3c', '94b2a012-24f5-4643-9c0c-9b7ac9b62658', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:47:45', '2025-11-12 03:47:45'),
('019a7635-1eb4-73ac-bbb6-7ab66ea5e27d', 'a0a993b9-98ce-4115-86a1-7e01bb1c1f15', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:56:24', '2025-11-12 03:56:24'),
('019a7635-61e0-735a-9d3a-76c3f098bfc5', '80fb86d2-20a4-49f5-874f-62f31665adf6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:56:41', '2025-11-12 03:56:41'),
('019a7636-7c43-7267-bcf9-48c7fa0a30cb', '8ca9d18e-de72-46f2-9c69-339a711d5279', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:57:53', '2025-11-12 03:57:53'),
('019a7636-d1ae-7353-b2ca-a90b093273a3', '6a82421f-6983-4497-ada3-109a99e41a5a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:58:15', '2025-11-12 03:58:15'),
('019a7637-13cb-70b2-8ff8-f740e36bac7e', '5f4408f4-be01-45f4-a3ac-d8bc064dcf29', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:58:32', '2025-11-12 03:58:32'),
('019a7637-2912-73ef-85ac-94bb1422081a', '1107d917-aa61-4ca6-9365-58401e2af238', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:58:37', '2025-11-12 03:58:37'),
('019a7637-4ea3-73ec-bc37-a5ba3c1d9e8f', 'ed6e2c8e-8628-4871-a149-35cfc1f5807c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:58:47', '2025-11-12 03:58:47'),
('019a7637-5ddb-724d-885b-a57e875836ea', '04cdc926-0829-4f5e-9b37-453a51ae0d0e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:58:51', '2025-11-12 03:58:51'),
('019a7637-ae05-7018-bb19-014edacee2a8', '623e5898-3bf0-4d00-b75a-972ed77a3ebb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:59:11', '2025-11-12 03:59:11'),
('019a7638-02c7-7319-82ed-f1551a84c2a0', 'edbc372b-e6ad-4d2b-81ff-839606eb3234', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:59:33', '2025-11-12 03:59:33'),
('019a7638-13ec-720b-95e5-bdcfaa68781a', 'cec57c7b-0071-4b8c-9ca4-e0b539e2c7b2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 03:59:37', '2025-11-12 03:59:37'),
('019a7638-edca-72db-b118-4eff9f619cb5', '1b7d5f37-9ae6-4fb4-a878-d7c80119056e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:00:33', '2025-11-12 04:00:33'),
('019a7638-feef-73de-a74d-1c750da8d886', 'd42ca8fd-bb45-47da-a088-a5ecbdc5809b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:00:38', '2025-11-12 04:00:38'),
('019a7639-3bfd-7202-b05a-771d2a14c756', '396ac0d4-1be8-4d87-a577-d067a969e91c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:00:53', '2025-11-12 04:00:53'),
('019a7639-4d9e-72eb-885b-116069c70fc8', '0bc1f818-2b0d-4f31-81c2-277f25735e27', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:00:58', '2025-11-12 04:00:58'),
('019a7639-ea44-71bd-bc5d-6c1d5fe523b5', '8ec0cfbf-ebd8-4ccb-b25c-6bcbb86a263c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:01:38', '2025-11-12 04:01:38'),
('019a7639-fd1e-726f-a74c-7414a19dd5e7', 'bb4e93b2-51e6-45af-bf30-b6c25ff3e64a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:01:43', '2025-11-12 04:01:43'),
('019a763a-c68d-726b-8bd1-d1debff168bd', '3e425c8d-8db5-4a1a-a888-4fc126d1e04d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:02:34', '2025-11-12 04:02:34'),
('019a763a-d437-70a0-a92f-8165203081ef', '07bb4d48-3fc1-40d1-be18-7a311a516114', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:02:38', '2025-11-12 04:02:38'),
('019a763b-3068-737b-8392-456b43fd5055', '619c721b-5e11-4156-9989-58ba7066ce8d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:03:01', '2025-11-12 04:03:01'),
('019a763b-458c-73db-8c74-6a0c9791a3ac', '52af5119-e50c-4db6-b99a-d8a2dabb6ae8', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:03:07', '2025-11-12 04:03:07'),
('019a763b-b4df-71c1-a5b1-9b81599fd67e', '0db28287-16c3-41f0-a090-a2a54a8ce728', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:03:35', '2025-11-12 04:03:35'),
('019a763b-d6d7-723d-aa95-fff59dc69064', 'a8b89cde-672e-444c-8e20-233a637e39be', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:03:44', '2025-11-12 04:03:44'),
('019a763b-f284-706b-9d16-6e327edcb344', '1a79ae89-b866-47b1-b6e4-c1dd581ac76c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:03:51', '2025-11-12 04:03:51'),
('019a763c-c659-723f-89fc-acd95ebd273d', 'fc7dec4a-7974-4629-9101-3b1df4f514c2', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 04:04:45', '2025-11-12 04:04:45'),
('019a782c-bda7-70ff-9917-9fe02697989b', '1747fb64-e009-40df-afca-e6cad8ac4359', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:06:29', '2025-11-12 13:06:29'),
('019a7831-28c8-718d-bfc9-f28fcbefd0cd', '7c70e4bd-7d77-4669-9e45-cb0e862b930b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:11:18', '2025-11-12 13:11:18'),
('019a7831-a370-735f-a52a-631ca155b994', 'ae8de3f6-af28-401b-bda6-a9edf6b943dc', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:11:50', '2025-11-12 13:11:50'),
('019a7831-d081-72a2-a963-5c78d2528d12', '0b0c91d9-36eb-4e70-b99b-9bc944d6e019', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:12:01', '2025-11-12 13:12:01'),
('019a7833-dba2-7086-b07b-a95baa5232ff', '90a8c95d-c01a-4817-95c8-76d596e5b7bb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:14:15', '2025-11-12 13:14:15'),
('019a7835-bbfe-7282-a661-547e3f4bd47e', '9abec872-2bb2-42e0-8705-e5c4130e1c2d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:16:18', '2025-11-12 13:16:18'),
('019a7838-10c0-7024-8d5f-b10147f306a1', 'fe83ca37-d32b-419e-9d5b-4146e6dc4253', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:18:51', '2025-11-12 13:18:51'),
('019a7838-8e98-7278-add6-b989005cf39f', 'f1281e11-7e65-460c-8673-dc2865fb317d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":5,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:19:23', '2025-11-12 13:19:23'),
('019a7839-5def-7025-8c24-c1cc60f0c8d8', 'de55e9ec-e111-4061-879c-619bbb40d7d9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:20:16', '2025-11-12 13:20:16'),
('019a783b-36a7-73d1-8166-b808f5ab81b7', 'e13ee7e4-d2d1-41c9-b542-f672bc31f256', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:22:17', '2025-11-12 13:22:17'),
('019a7847-4457-724f-a494-6bd73da01ed2', 'd91825db-5356-4d07-b464-e520c8baf489', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:35:27', '2025-11-12 13:35:27'),
('019a7847-8d12-70e2-ba78-cc8a00e15a79', '0a683ae8-2fb0-4554-a741-5abbeb718b50', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:35:46', '2025-11-12 13:35:46'),
('019a784c-2e93-7054-a44d-bf2886aafdbf', '8def4a16-d908-4487-a205-5f0da7f2f6e6', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:40:49', '2025-11-12 13:40:49'),
('019a784c-4fbe-7262-aca5-66d35c0b886e', '2cb9ae4b-e688-40ec-b756-9709a030becf', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 13:40:58', '2025-11-12 13:40:58'),
('019a787a-300e-7396-bd0d-5a5047906399', '088b25a9-30f6-4285-b32d-14fb73532397', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 14:31:04', '2025-11-12 14:31:04'),
('019a7a0c-2bd1-7079-9296-dde6f40bb005', '5501536a-b798-44a1-a456-0f7fa0b17a3a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 21:50:09', '2025-11-12 21:50:09'),
('019a7a0e-f7e4-7003-8ec2-0723d4a9dbb9', '7e7f549f-75ff-47f0-a8cd-d6704da7776d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 21:53:12', '2025-11-12 21:53:12'),
('019a7a0f-4321-7398-9813-2dc7215ebc1d', 'dac202d8-1ca8-4ea9-91f1-60ca73f258af', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":128,\\\"total_hogares\\\":1}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 21:53:31', '2025-11-12 21:53:31'),
('019a7a22-00a3-7319-9b46-7fa1f381ac7d', 'db834d87-34a1-41f2-9c96-1c70039f375c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 22:14:00', '2025-11-12 22:14:00'),
('019a7a2b-9b25-701d-b94f-ba1c7fd19f3d', '14111560-ef0a-433c-bd04-53637d140744', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 22:24:29', '2025-11-12 22:24:29'),
('019a7a5d-1994-734e-8b5c-caf198d530f7', 'b8d08caf-bcdd-484f-a5ff-490a6e11439f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 23:18:33', '2025-11-12 23:18:33'),
('019a7a62-d07a-71e7-b9f0-22258f85471a', 'b1c0221a-c03f-48a6-b4cb-c436f3038f14', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-12 23:24:47', '2025-11-12 23:24:47'),
('019a7aaf-0271-7239-a1ee-3f67e7717283', '9cec6efb-9b26-4a02-b27e-b3ced8d6690e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 00:48:01', '2025-11-13 00:48:01'),
('019a7acc-0a2f-7152-b833-653a2732b8da', '8e8f9bf1-b23f-4a7f-9cbd-2e6cfb5b8877', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 01:19:43', '2025-11-13 01:19:43'),
('019a7acc-6e9a-70a4-bd13-9179b7906e64', 'c3fe9f54-1452-41ba-929e-a122e07388ff', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.ciudadano', 'GET', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"consulta_hogares_ciudadano\\\",\\\"ciudadano_id\\\":4,\\\"total_hogares\\\":0}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 01:20:09', '2025-11-13 01:20:09'),
('019a7acd-5184-707f-9a0f-4bb62bbb717e', '0f5e347c-b62c-46f5-8794-0fc695d5fc5b', NULL, NULL, 'admin', 'Ciudadano', 'update', 'update', 'api/v1/ciudadanos/4', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"diff\": {\"id_comuna\": {\"new\": \"6\", \"old\": null}, \"id_estado_civil\": {\"new\": \"3\", \"old\": null}, \"fecha_nacimiento\": {\"new\": \"1990-12-01T05:00:00.000000Z\", \"old\": \"1990-12-01\"}}, \"ciudadano_id\": 4}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 01:21:07', '2025-11-13 01:21:07'),
('019a7b5e-35d0-7273-9d3d-7339cbf0cad4', 'c3c2e28c-8fc1-477c-a203-f617e9901e0b', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"mapa_pobreza_view\", \"permission_id\": 40}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 03:59:23', '2025-11-13 03:59:23'),
('019a7b5e-661e-72f1-b26e-45b012377c1e', '69ff631b-ae52-4674-9ab3-f178bd4e6f70', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-13 03:59:35', '2025-11-13 03:59:35'),
('019a8307-154c-710f-b55d-c195dc5b253f', '2a2b63c5-ae99-4e7d-b6fd-8e35086bcc58', NULL, NULL, 'admin', 'User', 'update', 'update', 'api/users/5', 'PUT', 5, 'Alexander Gamboa patiño', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"User test\", \"email\": \"alexander.gamboa@cali.gov.co\", \"roles\": [\"admin\"], \"estado\": \"activo\", \"permissions\": [\"ver_dashboard\"]}, \"user_id\": \"5\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-14 15:41:10', '2025-11-14 15:41:10');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('019a8307-171c-7036-a666-ceb73d035a98', '759855aa-6116-43a4-a2e6-0f0a50a573e4', NULL, NULL, 'admin', 'User', 'update', 'update', 'api/users/5', 'PUT', 5, 'User test', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"User test\", \"email\": \"alexander.gamboa@cali.gov.co\", \"roles\": [\"admin\"], \"estado\": \"activo\", \"permissions\": [\"ver_dashboard\"]}, \"user_id\": \"5\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-14 15:41:11', '2025-11-14 15:41:11'),
('019a830e-0695-7355-ad7a-0bd62017d830', 'b4886067-0d5a-4cb5-9648-7e13d37a35e2', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 5, 'User test', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"alertas_tempranas_view\", \"permission_id\": 41}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-14 15:48:45', '2025-11-14 15:48:45'),
('019a830e-2f5c-7116-856a-7ce571017e0a', 'add2aaf1-e352-4b4c-9f66-3881b76dcd7d', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 5, 'User test', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-14 15:48:56', '2025-11-14 15:48:56'),
('019a92bc-d2d1-7091-b564-be177717a608', '0975c1ad-9845-41fc-8850-b289f8e1e6ca', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 16:53:59', '2025-11-17 16:53:59'),
('019a92c7-6b31-7122-9545-8b02e6c23819', 'dfb978c6-2d50-4a55-bed0-5483ff17ec70', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 17:05:34', '2025-11-17 17:05:34'),
('019a9319-d596-727f-aa7a-4f06f3d6bacb', 'c7b1b959-c6ef-493c-bea3-bf670900a082', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 18:35:35', '2025-11-17 18:35:35'),
('019a9384-0890-72b5-9b5a-a71569e4ad50', '199d6880-6a26-4fd1-a1f2-ab3c914da54a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 20:31:35', '2025-11-17 20:31:35'),
('019a939c-8eee-710d-a972-72b2f2e4ce6e', '1de8003d-10d1-467c-81d6-b269ed4a5ad7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 20:58:22', '2025-11-17 20:58:22'),
('019a939e-517b-71be-8250-dfba0fb34e63', '36abc6ee-6afa-49aa-a757-04ed9af6895f', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-17 21:00:17', '2025-11-17 21:00:17'),
('019a9c6e-79ca-70a9-9afe-4940fc26255b', '5cc9e753-ddc1-4ca2-8ccb-f0a0b139a4af', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-19 14:04:37', '2025-11-19 14:04:37'),
('019a9d91-7872-713b-902a-e098ed3efc53', '77e0a352-afcf-4835-82a2-ba5d7bfc6a2e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"error\\\":\\\"SQLSTATE[42S02]: Base table or view not found: 1146 Table \'juntaslc.gup_ciudadanos\' doesn\'t exist (Connection: mysql, SQL: select `id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `numero_identificacion`, `numero_contacto` from `gup_ciudadanos` where `gup_ciudadanos`.`id` in (1, 128))\\\"}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-11-19 19:22:27', '2025-11-19 19:22:27'),
('019a9d93-c20d-7244-89c0-1e22d138f6d5', '3d5aecdb-0d8e-4a9d-9b18-3b9195dca35e', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-19 19:24:57', '2025-11-19 19:24:57'),
('019a9da6-6afc-73b9-9a4d-75d12c26c89d', '5d838690-4020-417f-b537-39963ca398a4', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-19 19:45:20', '2025-11-19 19:45:20'),
('019a9e82-b2af-73ac-a986-e641184e7eed', 'e03b8cd8-d0af-4ce7-b22a-4c4fa266da90', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-19 23:45:56', '2025-11-19 23:45:56'),
('019a9e83-51ff-7127-9939-3d7ff5b968e1', 'd724c1f4-8c86-42d0-8e96-da9d79c27a5d', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-19 23:46:37', '2025-11-19 23:46:37'),
('019a9eab-7c6f-72e3-97a7-858af90b01dd', '3d058ffd-4506-4e80-8cd6-23d04150e48a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"error\\\":\\\"SQLSTATE[42S02]: Base table or view not found: 1146 Table \'juntaslc.gup_ciudadanos\' doesn\'t exist (Connection: mysql, SQL: select `id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `numero_identificacion`, `numero_contacto` from `gup_ciudadanos` where `gup_ciudadanos`.`id` in (1, 128))\\\"}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:30:29', '2025-11-20 00:30:29'),
('019a9eae-9ff8-718a-a9e3-0f428289fb6c', '2ea56450-4082-48ed-af84-49c133590e09', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"error\\\":\\\"SQLSTATE[42S02]: Base table or view not found: 1146 Table \'juntaslc.gup_ciudadanos\' doesn\'t exist (Connection: mysql, SQL: select `id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `numero_identificacion`, `numero_contacto` from `gup_ciudadanos` where `gup_ciudadanos`.`id` in (1, 128))\\\"}\"', 0, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:33:55', '2025-11-20 00:33:55'),
('019a9eb1-eaf2-719a-ade6-ffab5907850b', '86245931-7e87-4695-a2e2-080380dc69c0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:37:31', '2025-11-20 00:37:31'),
('019a9eb2-6ad7-70ba-ac49-f15afed5c84f', 'f0c664f4-9d73-4982-a1d1-e74f793dbf85', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:38:04', '2025-11-20 00:38:04'),
('019a9eb7-2225-7278-9d97-5929eb9e2820', '4611fec7-c25d-4058-afbd-86ff30fbacbb', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:43:13', '2025-11-20 00:43:13'),
('019a9eb7-3bbe-73ac-8413-53d16477a463', '9ff5330b-2524-42ce-a57a-858383800561', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:43:19', '2025-11-20 00:43:19'),
('019a9ec1-ee5e-7048-9502-da90f710a27f', 'fe67c108-b524-4028-8b6a-69dee275efa9', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:55:00', '2025-11-20 00:55:00'),
('019a9ec5-242d-726b-9c49-7c9f8b6da2fd', 'b3d71b8f-b232-4d9a-a660-f2c3820c9ef0', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 00:58:31', '2025-11-20 00:58:31'),
('019a9efe-770d-71cb-9b5d-ff6341173bd6', 'cf9263ff-1b11-4b5d-b118-73bf8fc7765d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:01:08', '2025-11-20 02:01:08'),
('019a9eff-fccc-7227-ac72-d958d46b6098', '732475c8-3428-4daf-80fc-e0368d4fc62b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:02:47', '2025-11-20 02:02:47'),
('019a9f00-0dd5-707d-837b-5bc97b473cc9', 'f49b8ee4-b259-4902-b620-2273f3abc24e', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:02:52', '2025-11-20 02:02:52'),
('019a9f0e-cdcc-7269-a06e-0523a8b44ba4', 'c7a3b6cb-fb16-41c3-9126-0d0565e316d7', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:18:58', '2025-11-20 02:18:58'),
('019a9f21-fc95-71a4-9b25-2bd718839c31', '5711b3f1-432c-4eb7-88fb-19d379219c0d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:39:56', '2025-11-20 02:39:56'),
('019a9f22-910d-73db-8a19-2179ce1df493', '0b486455-b14e-4172-9d50-22ec59f15632', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 02:40:34', '2025-11-20 02:40:34'),
('019a9f39-fc22-711c-8506-db8a628690ed', '609cf093-8b15-4992-85fd-9939ec904728', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 03:06:08', '2025-11-20 03:06:08'),
('019a9f44-be97-73f5-954a-b098a4d225e7', '87e09b4a-3005-440b-88d7-3d3d5155921b', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 03:17:53', '2025-11-20 03:17:53'),
('019a9f56-8d9e-7201-80d8-41c5b0450db9', '213d825a-ce91-4795-ba62-ba9583690375', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 03:37:21', '2025-11-20 03:37:21'),
('019a9fa3-1eac-7052-bcf1-8a0270f6592a', '6338b9e4-41eb-422f-a8ec-cdf4e93b3d31', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 05:00:58', '2025-11-20 05:00:58'),
('019a9fa8-f9c0-70e2-95b8-c36c3715539c', '7bba7aa6-f03c-43b2-ae44-491b0cd48eec', NULL, NULL, 'api', 'Miembro', 'export', 'export', 'api/v1/miembros/exportar', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"filtros\": [], \"formato\": \"excel\", \"total_registros\": 2}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 05:07:22', '2025-11-20 05:07:22'),
('019a9fb0-c365-7192-9e3b-a5cab1e9b3a9', '74748224-1a0c-45d3-ad83-a854efbe6b12', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 05:15:53', '2025-11-20 05:15:53'),
('019aa1fc-4bad-737f-925f-f1d9827b7704', '0fb48788-b97b-4c7d-a961-9c6b4c169c1f', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"menu_juntas_1.view_all\", \"permission_id\": 52}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 15:57:37', '2025-11-20 15:57:37'),
('019aa1fc-7e0f-7189-9df8-6870cfa7d89d', '7fb9113d-add9-4894-aed1-5b3ca3167424', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"menu_juntas_2.view_all\", \"permission_id\": 53}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 15:57:50', '2025-11-20 15:57:50'),
('019aa1fc-c7fb-700c-a547-8a4b059fbc62', '13eb7055-db0c-4d05-9be2-56166e50aaf0', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 15:58:09', '2025-11-20 15:58:09'),
('019aa205-5344-7293-b5ce-0d408122748b', 'cca3aff3-8a0f-431a-a129-0265b0667085', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 16:07:29', '2025-11-20 16:07:29'),
('019aa205-b70a-7193-a070-6e08487b597c', '8759e135-6787-4778-86ad-9bd80a9b9143', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 16:07:54', '2025-11-20 16:07:54'),
('019aa252-4c7c-708e-9be6-bc75bfd9de3b', '57516b44-1fee-4b57-bdc2-56c22d1f6b4f', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 17:31:33', '2025-11-20 17:31:33'),
('019aa259-9411-7165-8c26-402b0c6d3175', 'cfdcb7dd-a72d-4265-aa58-fff8852c2cff', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 17:39:30', '2025-11-20 17:39:30'),
('019aa266-1cbc-723c-b76c-83a8f1bbb62f', '0dd4eb91-a27b-450e-99db-95b2c59b8021', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"miembros_exportar\", \"permission_id\": 54}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 17:53:12', '2025-11-20 17:53:12'),
('019aa266-bf78-71df-a74a-a3881eefd71b', '27bb1005-bc08-49b1-9409-8f7b06db6e22', NULL, NULL, 'api', 'Miembro', 'export', 'export', 'api/v1/miembros/exportar', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"filtros\": {\"junta_id\": \"5\"}, \"formato\": \"excel\", \"total_registros\": 4}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 17:53:54', '2025-11-20 17:53:54'),
('019aa285-d6a7-7029-b8e2-a9a11d83e24f', '217b5d77-ed9c-4d30-970d-10d146bfe0d5', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 18:27:51', '2025-11-20 18:27:51'),
('019aa295-ea49-72b4-8c26-a2bc2630cee9', '24c8ecf4-e695-4f5a-a566-2796a6be0b8d', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 18:45:25', '2025-11-20 18:45:25'),
('019aa2a1-0159-737c-ba79-ee36150a7a78', 'e7c302ca-46a4-47ea-8c57-dd62f8c4602e', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"miembro_crear_credencial\", \"permission_id\": 55}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 18:57:31', '2025-11-20 18:57:31'),
('019aa2a1-3827-70e1-b2b3-6ff8cc8d58df', 'b4f7667f-e7e5-4b75-b5ba-664e1c203a62', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 18:57:46', '2025-11-20 18:57:46'),
('019aa30b-cdec-7345-97be-bc49d2150404', 'a98e4a8a-a746-4f98-b29c-a9021d4757ad', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"documentos.ver\", \"permission_id\": 56}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 20:54:11', '2025-11-20 20:54:11'),
('019aa30b-f967-701c-b242-bf429c280735', 'f476569d-1269-4ad3-b04f-ba5c9cb8c647', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-20 20:54:22', '2025-11-20 20:54:22'),
('019aa3e2-6971-723f-a49d-f4672d35c29d', 'e88a7963-e105-43ae-b078-0e94b84b30ed', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 00:48:35', '2025-11-21 00:48:35'),
('019aa3fe-b5bd-72bb-8dea-fe73959f6eb5', '5a2e1f64-fbe7-4e21-a0f6-38a3d2bec9c3', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 01:19:30', '2025-11-21 01:19:30'),
('019aa43f-b712-70b7-a980-a51b4e927b61', '2af98764-3760-46c0-936d-9dc87acd1f06', NULL, NULL, 'admin', 'Permission', 'store', 'create', 'api/permissions', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"accesosjuntas.ver\", \"permission_id\": 59}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 02:30:30', '2025-11-21 02:30:30'),
('019aa440-5d44-7056-a16a-ce322e72fedb', '7b7dd9b4-e157-4e9e-bce7-62a88dd2502b', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 02:31:12', '2025-11-21 02:31:12'),
('019aa444-3052-70df-885c-6711b9a3168d', '5d141f58-09dc-4d8f-a95d-894d0cf34e08', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 02:35:23', '2025-11-21 02:35:23'),
('019aa477-03a2-7356-9dda-12e2e68bf123', 'c4328496-17ce-471c-847c-d6a82e37c586', NULL, NULL, 'admin', 'User', 'store', 'create', 'api/users', 'POST', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"name\": \"prueba3@agmail.com\", \"email\": \"prueba3@agmail.com\", \"user_id\": 16}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 03:30:54', '2025-11-21 03:30:54'),
('019aa4bb-1a79-73b0-aab7-1dc9c4afac5e', 'a39c96a1-ebb6-49bf-8d59-af324068ff8e', NULL, NULL, 'admin', 'User', 'update', 'update', 'api/users/3', 'PUT', 9, 'editado 12', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"roles\": [\"admin\", \"Rol dinami\"], \"estado\": \"activo\", \"permissions\": [\"alertas_tempranas_view\", \"alertas_tempranas_view\"]}, \"user_id\": \"3\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 04:45:16', '2025-11-21 04:45:16'),
('019aa4cd-33c9-73e5-8916-9fddd988b86b', 'd9b38ca2-a549-46a3-bc9f-7744846c12bb', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/3', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"usuario_externo\"}, \"role_id\": \"3\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 05:05:02', '2025-11-21 05:05:02'),
('019aa4cd-8a01-72cc-8d77-c1f5bd1b4da5', '697019de-f56c-4ff6-b49a-890e4d2bd811', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/3', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"usuario_externo\"}, \"role_id\": \"3\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 05:05:24', '2025-11-21 05:05:24'),
('019aa7e7-4afd-7306-bc7e-37e63f8a0309', 'd5ea7a11-8068-4caf-b748-4aab32531a54', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:32:24', '2025-11-21 19:32:24'),
('019aa7e7-f7d4-7001-b5d4-5a68aeef42ef', '9735ad4a-f207-4030-9ed5-ab67b906b526', NULL, NULL, 'admin', 'User', 'update', 'update', 'api/users/3', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"roles\": [\"admin\"], \"estado\": \"activo\", \"permissions\": [\"alertas_tempranas_view\", \"alertas_tempranas_view\"]}, \"user_id\": \"3\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:33:08', '2025-11-21 19:33:08'),
('019aa7e8-a5e2-7236-8859-5669bfd96455', '2bb648a5-229f-4c93-be87-c46edb9a6f7a', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:33:53', '2025-11-21 19:33:53'),
('019aa7ea-a5d0-70e1-b078-72d9cbb3a414', 'cb863ff3-0d02-40e9-9b4c-59826598a336', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:36:04', '2025-11-21 19:36:04'),
('019aa7eb-1460-7364-aba6-d95704e7c87d', 'b0959410-4859-434f-af79-c43dd7472151', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:36:32', '2025-11-21 19:36:32'),
('019aa7eb-e23b-7326-b5e6-c75ec5ea82dd', '05057b64-079e-4ba3-a174-3146356304dd', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:37:25', '2025-11-21 19:37:25'),
('019aa7ed-0250-729d-ae30-84a5690425cd', '43ef56d9-6f85-42ea-b212-d9557b07082c', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:38:39', '2025-11-21 19:38:39'),
('019aa7ee-9483-735e-bfe6-2fa6a788cfee', '96227bca-f023-4d4e-95cb-760c9f5ab7a1', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 19:40:22', '2025-11-21 19:40:22'),
('019aa803-9851-72b1-ac4a-f478333f16c3', 'c07b507e-730c-4802-a0f6-8ee489db1736', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-21 20:03:19', '2025-11-21 20:03:19'),
('019aabcf-e5cb-7006-84ea-6097d77078b6', '209e5de3-ff03-4d19-a0db-700c886754d3', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-22 13:45:20', '2025-11-22 13:45:20'),
('019aabd0-654f-700d-b1e7-be65343137c0', '2738b335-981d-4343-964f-9cb159be1a48', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/1', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"admin\"}, \"role_id\": \"1\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-22 13:45:52', '2025-11-22 13:45:52'),
('019aacd9-7590-7304-8626-494d2554aa46', '6960666d-e385-4f14-979b-b698c942e63a', NULL, NULL, 'admin', 'Hogar', NULL, NULL, 'api.v1.hogares.index', 'GET', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '\"{\\\"action\\\":\\\"listar_hogares\\\",\\\"filtros\\\":{\\\"id\\\":null,\\\"cabeza_hogar\\\":null,\\\"ciudad_id\\\":null,\\\"num_miembros\\\":null},\\\"busqueda\\\":\\\"\\\",\\\"total_hogares\\\":2}\"', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-22 18:35:23', '2025-11-22 18:35:23'),
('019ab7a0-adfc-730b-bce0-6ef8ddf0c9e7', '99ed2114-5701-4bab-8398-e5e2faae8073', NULL, NULL, 'admin', 'Role', 'update', 'update', 'api/roles/3', 'PUT', 3, 'yalex', NULL, '127.0.0.1', NULL, NULL, NULL, NULL, '{\"changes\": {\"name\": \"usuario_externo\"}, \"role_id\": \"3\"}', 1, NULL, NULL, NULL, NULL, NULL, '2025-11-24 20:49:12', '2025-11-24 20:49:12'),
('02aa373e-3cd0-4a0d-891c-6c2e41fc5d03', '9930626a-a3fc-450b-b85c-2acfe144f41d', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_comuna\": \"8\", \"updated_at\": \"2025-11-02 14:11:25\"}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 11, \"1er_nombre\": \"juliana2\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-11-02T19:10:46.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 1, \"id_grupo_etnico\": 1, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 19:11:25', '2025-11-02 19:11:25'),
('0438b249-5497-427e-82f9-5e7014c079b6', 'ccf3e6b0-ea14-4920-b264-ebef913a91c2', 'App\\Models\\Asignacion', 1, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"id_oferta\": \"17\", \"created_at\": \"2025-11-06 22:38:21\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-06 22:38:21\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"3\", \"id_comunidad\": null, \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"18\", \"monto_asignado\": null, \"fecha_asignacion\": \"2025-11-07 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-07 03:38:25', '2025-11-07 03:38:25'),
('0601745f-ba05-4e4d-9781-c2c886637715', 'ee86a961-a5eb-441c-b4a0-25e23504f21d', 'App\\Models\\PostulacionRequerimiento', 29, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-10 16:12:05\", \"observaciones\": \"Edad fuera de rango: 64 años (rango requerido: 18-28)\", \"motivo_rechazo\": \"Edad fuera de rango: 64 años (rango requerido: 18-28)\", \"fecha_verificacion\": \"2025-11-10 16:12:05\"}, \"original\": {\"id\": 29, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 29, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 16, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:12:05', '2025-11-10 21:12:05'),
('069c0e90-7a5d-4ceb-85ef-569abdb322a8', '57d1cd05-d1b2-49e7-89d0-10c65181fba9', 'App\\Models\\ProyectoComunitario', 4, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 4, \"estado\": \"planificacion\", \"titulo\": \"Mejoramiento de Vías Peatonales\", \"id_junta\": 1, \"objetivo\": \"Mejorar la infraestructura vial peatonal del barrio garantizando accesibilidad universal, seguridad y calidad en los desplazamientos de todos los habitantes, especialmente personas con discapacidad y adultos mayores.\", \"prioridad\": \"alta\", \"ubicacion\": \"Carreras 10 a 15, Calles 20 a 25, Barrio San José\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Proyecto de pavimentación y mejoramiento de las vías peatonales principales del barrio San José. Incluye la construcción de andenes, rampas para personas con movilidad reducida, señalización e iluminación. Las vías actuales presentan deterioro significativo que dificulta la movilidad de los residentes.\", \"fecha_inicio\": \"2025-02-01 00:00:00\", \"fecha_fin_estimada\": \"2025-08-31 00:00:00\", \"responsable_nombre\": \"Carlos Andrés Pérez Martínez\", \"presupuesto_estimado\": 120000000, \"responsable_contacto\": \"301-567-8901\", \"beneficiarios_estimados\": 800}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('07ce126f-e022-422a-a890-b536d02b3b2b', 'a5154378-361e-435f-8c83-9d07c0d35361', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:28:35\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:08:05.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"hmytWipa1xxqWX9A9KHHXPXWFXdGJuVhKtwTB6YFadiJ3DH9MQ1QzWsKmNWY\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:28:35', '2025-11-21 04:28:35'),
('07ea06ed-3093-456e-8486-5a371cbc32f6', 'e695c43a-ca8d-4247-86d3-ee65345e37eb', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:41:00\", \"updated_at\": \"2025-11-20 23:41:00\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:41:00', '2025-11-21 04:41:00'),
('094e0c57-01a7-447c-a054-006bce2ea6f8', 'b52b0b4b-f363-4973-91d5-695125bb998a', 'App\\Models\\PostulacionRequerimiento', 30, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-10 16:12:05\", \"observaciones\": \"Edad fuera de rango: 64 años (rango requerido: 0-0)\", \"motivo_rechazo\": \"Edad fuera de rango: 64 años (rango requerido: 0-0)\", \"fecha_verificacion\": \"2025-11-10 16:12:05\"}, \"original\": {\"id\": 30, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 29, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 17, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:12:05', '2025-11-10 21:12:05'),
('0b0db666-c3f8-4ef7-8af1-a10815f06aaf', 'bd34802b-703e-41d7-a91b-97d2d1dcb688', 'App\\Models\\PostulacionRequerimiento', 34, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-10 16:42:17\", \"observaciones\": \"Género no registrado\", \"motivo_rechazo\": \"No se puede validar sin información de género\", \"fecha_verificacion\": \"2025-11-10 16:42:17\"}, \"original\": {\"id\": 34, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 30, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 21, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:42:17', '2025-11-10 21:42:17'),
('0b41ed45-1aa0-49fe-8172-95e381fe27cb', 'e56fc2ed-8c89-48ea-99d0-e0a95aa390e6', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-17 11:47:01\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-10-31T18:05:30.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-17 16:47:04', '2025-11-17 16:47:04'),
('0dc12830-fe9f-4093-a3cf-8e9a5eeb3f43', '6038a22c-9691-4ccf-9ac0-eaecf5474a45', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:26:39\", \"updated_at\": \"2025-11-20 23:26:39\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:26:39', '2025-11-21 04:26:39'),
('0edc5c74-8ead-4e6e-bddf-29c31df9e8c7', 'e1fae4bb-c85b-47bc-835a-6558239abe62', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": null, \"direccion\": null, \"genero_id\": \"1\", \"id_barrio\": \"3\", \"id_comuna\": null, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29 10:01:07\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-29 10:01:07\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"ocupacion_id\": \"2\", \"id_departamento\": 31, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1983-07-30 00:00:00\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": \"1\", \"id_comunidades_asociacion\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-29 15:01:07', '2025-09-29 15:01:07'),
('11f41033-063e-4eae-aa90-2b0e42acc1af', 'dd14f419-d811-4efb-988b-cd1899c010a9', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-09-30 07:50:37\", \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"fecha_nacimiento\": \"1981-08-14 05:00:00\", \"id_nivel_educativo\": null, \"id_estado_ciudadano\": 1}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": 1, \"id_comuna\": 1, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-09-30T12:41:30.000000Z\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"id_ocupacion\": null, \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_estado_civil\": 3, \"id_grupo_etnico\": 1, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 2, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": 1, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 2, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-30 12:50:37', '2025-09-30 12:50:37'),
('15579b5f-a86a-4cf5-8317-8c7339ddef07', '9cef5292-3889-4dc4-b57e-0667e0bcad9c', 'App\\Models\\PostulacionRequerimiento', 11, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:02:13\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:02:13\"}, \"original\": {\"id\": 11, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 18, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/img20251014-13543981_1762397398_690c0cd6432b2.png\", \"id_requerimiento\": 5, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:02:13', '2025-11-06 03:02:13'),
('159c69d2-8b9b-4b41-9c35-89a27ac7a5ae', '1e85339d-36c4-4d29-8835-e0d45fdee842', 'App\\Models\\PostulacionRequerimiento', 35, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-10 16:42:17\", \"observaciones\": \"Ciudad de residencia no registrada\", \"motivo_rechazo\": \"No se puede validar sin información de ciudad\", \"fecha_verificacion\": \"2025-11-10 16:42:17\"}, \"original\": {\"id\": 35, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 30, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 22, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:42:17', '2025-11-10 21:42:17'),
('160321f6-e980-4786-b158-feb658c8b732', 'b6531ff0-86db-4dd1-a319-60d1a36eaaf4', 'App\\Models\\Junta', 10, 'db', 'Junta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 10, \"lat\": \"3.429833\", \"log\": \"-76.500600\", \"name\": \"prueba\", \"id_zona\": null, \"direccion\": \"cra 39 a 22\", \"id_barrio\": null, \"id_ciudad\": \"886\", \"id_comuna\": \"12\", \"id_vereda\": null, \"created_at\": \"2025-11-19 22:49:57\", \"updated_at\": \"2025-11-19 22:49:57\", \"id_localidad\": null, \"id_tipo_junta\": \"2\", \"id_estado_junta\": \"1\", \"id_corregimiento\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 03:49:57', '2025-11-20 03:49:57'),
('1663af98-e77d-4afa-8ec4-f2869432e9bb', '640a8d0d-4456-436a-8c4c-11dadeb6d9c7', 'App\\Models\\PostulacionRequerimiento', 15, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-05 22:19:18\", \"motivo_rechazo\": \"ggg\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:19:18\"}, \"original\": {\"id\": 15, \"cumple\": true, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 20, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-2_1762398942_690c12de58844.png\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:19:18', '2025-11-06 03:19:18'),
('174c4eb9-69d8-4f3b-ab4a-41a0f6648f8c', '612d82e7-b9a3-4f45-85c8-4c9288695905', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 16:46:24\", \"id_grupo_etnico\": \"1\", \"id_nivel_educativo\": null}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana2\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T21:45:42.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 1, \"id_grupo_etnico\": 2, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": 2, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 21:46:24', '2025-10-10 21:46:24');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('1995e754-7971-468f-ab01-fb78ecdf64d2', '17670dd8-fd7f-4bf6-958e-a54adf26191b', 'App\\Models\\AccesoJunta', 6, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 6, \"id_user\": \"9\", \"id_junta\": \"5\", \"created_at\": \"2025-11-21 00:11:03\", \"expires_at\": null, \"updated_at\": \"2025-11-21 00:11:03\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:11:03', '2025-11-21 05:11:03'),
('1ccaf510-548b-4554-8bdb-948423e3497e', '983005c5-ceb7-4871-af6f-50719ed7826d', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"Js6vrvam26Vu6EEdY5jiScDWzuGwG8QSCfCOGmjuacS0XUTD0gokXCuvyO2I\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T04:35:19.000000Z\", \"updated_at\": \"2025-11-21T04:35:19.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:35:19', '2025-11-21 04:35:19'),
('1d23e5ff-b117-4984-9927-97d7606fe436', '4a8ccc7d-e692-4a99-a279-9a642cb998ab', 'App\\Models\\Ciudadano', 4, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 4, \"email\": \"pepito@gomez\", \"estrato\": \"1\", \"id_zona\": null, \"direccion\": null, \"genero_id\": \"2\", \"id_barrio\": null, \"id_comuna\": null, \"1er_nombre\": \"pepito\", \"2do_nombre\": \"juanito\", \"created_at\": \"2025-10-01 07:52:49\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-10-01 07:52:49\", \"1er_apellido\": \"gomez\", \"2do_apellido\": \"angulo\", \"ocupacion_id\": \"2\", \"id_departamento\": 31, \"id_discapacidad\": \"2\", \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"32334455\", \"fecha_nacimiento\": \"1990-12-01 00:00:00\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"29\", \"tipo_identificacion_id\": \"1\", \"id_comunidades_asociacion\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-01 12:52:50', '2025-10-01 12:52:50'),
('1d4f8696-7ba4-4c31-8937-e6f502b1dae6', '367e559e-5d33-4da6-9608-3ab0e73253d1', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"as1eUfITHiIAitSRPrS21hKqyy9EnuGgpMy44ynfux2RCt6McVo4KT3Z2qBd\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T04:00:22.000000Z\", \"updated_at\": \"2025-11-21T04:00:22.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:00:22', '2025-11-21 04:00:22'),
('1e0541dc-2ca1-4735-8cf5-73a4b8ea1a0f', '2f534806-e789-41e4-9c24-dd0985e03f46', 'App\\Models\\PostulacionRequerimiento', 41, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 16:52:19\", \"observaciones\": \"Edad válida: 55 años (mínimo: 0)\", \"fecha_verificacion\": \"2025-11-12 16:52:19\"}, \"original\": {\"id\": 41, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 53, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 18, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 21:52:19', '2025-11-12 21:52:19'),
('1f2541b2-e6f5-4411-a277-1112715a559a', '100e3b10-8712-4869-a69a-a854f60fd212', 'App\\Models\\Miembro', 9, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"id_junta\": \"5\", \"created_at\": \"2025-11-20 12:39:48\", \"updated_at\": \"2025-11-20 12:39:48\", \"id_ciudadano\": \"128\", \"id_tipo_miembro\": \"1\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-20 12:39:48\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 17:39:48', '2025-11-20 17:39:48'),
('1fdd3716-8d8b-4f09-8b94-de2036eeb2e8', 'b0559fed-6f4c-4be1-8251-5bd77689e3a7', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-19 14:19:49\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-17T19:46:40.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-19 19:19:49', '2025-11-19 19:19:49'),
('228f1c2d-253b-4caa-a06b-396face43b42', 'ed66dd03-3a6b-4618-a849-eed8d3cd00d3', 'App\\Models\\PostulacionRequerimiento', 31, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-10 16:12:05\", \"observaciones\": \"Edad válida: 64 años (mínimo: 0)\", \"fecha_verificacion\": \"2025-11-10 16:12:05\"}, \"original\": {\"id\": 31, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 29, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 18, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:12:05', '2025-11-10 21:12:05'),
('241ca8ce-1d39-406d-af3b-243cc377e476', '7e31647b-0949-4740-8ffe-656239cc9b00', 'App\\Models\\Asignacion', 6, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 6, \"id_oferta\": \"21\", \"created_at\": \"2025-11-12 09:39:20\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-12 09:39:20\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"1\", \"id_comunidad\": null, \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"52\", \"monto_asignado\": \"5000000\", \"fecha_asignacion\": \"2025-11-12 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:39:20', '2025-11-12 14:39:20'),
('24304f6a-8662-4f81-b1f5-0f5ba4333acd', 'a02a13d5-40a8-4b72-a923-4f20ad574120', 'App\\Models\\PoblacionObjetivo', 17, 'db', 'PoblacionObjetivo', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 17, \"name\": \"prueba poblacion\", \"descripcion\": \"descrip prueba\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 23:41:51', '2025-11-02 23:41:51'),
('249a2803-c79e-4331-89b6-2ced07947491', 'ed09fb0f-2503-4476-a159-eccef5d59f33', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-10-31 13:05:26\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-09-20T19:07:08.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-31 18:05:29', '2025-10-31 18:05:29'),
('24dca35c-ddc9-44cd-812b-64161e742609', 'e3130e44-7cc0-40ff-8a1f-06e3dd899d42', 'App\\Models\\Miembro', 1, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"id_junta\": \"5\", \"anexo_foto\": \"documentos/miembros/fotos/kN3Bfrm93aQtQt10YwfmRtTfRdPK8SwZfrYFNXQ8.jpg\", \"created_at\": \"2025-11-19 22:43:32\", \"updated_at\": \"2025-11-19 22:43:32\", \"id_ciudadano\": \"1\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-19 22:43:32\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 03:43:32', '2025-11-20 03:43:32'),
('2806931e-ca86-400d-8ae1-0deff01f7f3e', '8693f22c-00cf-4f2d-aeb3-faadfe76c5e0', 'App\\Models\\PostulacionRequerimiento', 9, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:01:31\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:01:31\"}, \"original\": {\"id\": 9, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 18, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-4_1762397398_690c0cd63f014.png\", \"id_requerimiento\": 3, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:01:31', '2025-11-06 03:01:31'),
('29b18b09-ebe3-47a7-9f43-ad19792863a8', '29683326-1d2e-494f-8db7-30cf93d5d765', 'App\\Models\\DatosCiudadano', 1, 'db', 'DatosCiudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"created_at\": \"2025-11-11 21:29:20\", \"updated_at\": \"2025-11-11 21:29:20\", \"id_ciudadano\": 116, \"id_tipo_dato\": \"16\", \"valor_opcion\": \"56\", \"file_evidencia\": \"\", \"id_estado_dato\": \"1\", \"id_origen_dato\": \"1\", \"id_categoria_dato\": \"3\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 02:29:20', '2025-11-12 02:29:20'),
('2c6995e5-a45b-4996-b16e-ad05daa1429f', '499688f6-bcd3-4267-8c1b-ec9e062500de', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_comuna\": \"11\", \"updated_at\": \"2025-11-02 14:10:46\", \"id_ciudad_reside\": \"886\"}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana2\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-11T04:40:51.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 1, \"id_grupo_etnico\": 1, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": 890, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 19:10:46', '2025-11-02 19:10:46'),
('2d0341ca-5087-4e65-812b-1c48156f9578', '3ac83743-65dd-457f-a052-bd30436edfc8', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"rqcsevJH8HWjAaM2sVzrn1Nnz9KipnLOLq5hyYe59DLyrwgCVrqu8FGh3rUq\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:00:22.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:00:22.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"as1eUfITHiIAitSRPrS21hKqyy9EnuGgpMy44ynfux2RCt6McVo4KT3Z2qBd\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:07:46', '2025-11-21 04:07:46'),
('309273e2-76c7-4d18-b9c1-249588695848', '5e44408a-550f-4f24-9b68-11843f92ebc3', 'App\\Models\\Asignacion', 4, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 4, \"id_oferta\": \"19\", \"created_at\": \"2025-11-09 16:40:50\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-09 16:40:50\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"111\", \"id_comunidad\": null, \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"23\", \"monto_asignado\": \"220000\", \"fecha_asignacion\": \"2025-11-09 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:40:50', '2025-11-09 21:40:50'),
('316e28fc-2e33-45e7-adc5-3dee3bdaf59c', '7dd88adb-861a-4d91-a813-ae04611d05ad', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"dqzfnJDl1DkpmwGTSW9EbP1oEyopjNc8o4LlxpJS8MML2mnPKgDVpqHcfJ8w\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:35:19.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:35:19.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"Js6vrvam26Vu6EEdY5jiScDWzuGwG8QSCfCOGmjuacS0XUTD0gokXCuvyO2I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:39:24', '2025-11-21 04:39:24'),
('325953c9-d32d-4653-af72-a54e21222da7', '7bf8690f-9681-4462-bdd3-83683a525b1d', 'App\\Models\\PostulacionRequerimiento', 22, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-09 16:39:18\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-09 16:39:18\"}, \"original\": {\"id\": 22, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 25, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-2_1762724310_691109d684621.png\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:39:18', '2025-11-09 21:39:18'),
('3269c4db-20fb-4331-9f50-814a94d1079c', '524bbe08-b712-4191-a5a5-f0d367344545', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"irTIy16VcYayzPoRjA2yO3DtE9wJlvLbfHoEjA0XIW0zUaLlXcEMP0N018un\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T04:41:00.000000Z\", \"updated_at\": \"2025-11-21T04:41:00.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:41:00', '2025-11-21 04:41:00'),
('33033f2f-9c0c-417c-bd8d-9cb7c503c797', 'b2e4cfa3-5007-4010-9d0d-091e241bbd3c', 'App\\Models\\PostulacionRequerimiento', 13, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-05 22:16:31\", \"motivo_rechazo\": \"No cumple docuemnto invalido\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:16:31\"}, \"original\": {\"id\": 13, \"cumple\": true, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 20, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-4_1762398942_690c12de54481.png\", \"id_requerimiento\": 3, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:16:31', '2025-11-06 03:16:31'),
('34d051c5-5b47-4227-a718-d2c68ad237ea', '8e1c4d62-9b53-446a-b3db-a5fc283be428', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:59:48\", \"updated_at\": \"2025-11-20 23:59:48\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:59:48', '2025-11-21 04:59:48'),
('34fa946b-c069-4b5c-8b31-d01c696ff426', 'cd379a20-c8b3-4b42-988a-20f0cb1a146d', 'App\\Models\\PostulacionRequerimiento', 47, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 19:49:32\", \"observaciones\": \"Edad válida: 43 años (mínimo: 0)\", \"fecha_verificacion\": \"2025-11-12 19:49:32\"}, \"original\": {\"id\": 47, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 58, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 18, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:49:32', '2025-11-13 00:49:32'),
('36f1b1c9-1f5d-44d9-8e91-dde7a8108d97', '99656075-5526-41f9-8b4c-25aa88db2670', 'App\\Models\\Ciudadano', 6, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 21:25:36\", \"id_nivel_educativo\": \"9\"}, \"original\": {\"id\": 6, \"email\": \"me@m.com\", \"estrato\": 5, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 2, \"1er_nombre\": \"laura\", \"2do_nombre\": \"ana\", \"created_at\": \"2025-10-10T17:07:06.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-11T02:21:38.000000Z\", \"observacion\": \"ninguna\", \"1er_apellido\": \"sanchez\", \"2do_apellido\": \"medina\", \"ocupacion_id\": 1, \"id_departamento\": 31, \"id_discapacidad\": 3, \"id_estado_civil\": 4, \"id_grupo_etnico\": 3, \"numero_contacto\": \"322093498\", \"fecha_nacimiento\": \"2020-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 2, \"id_nivel_educativo\": 5, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 2, \"numero_identificacion\": \"11122234234\", \"tipo_identificacion_id\": 5, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-11 02:25:36', '2025-10-11 02:25:36'),
('38ac304f-54e9-4fcb-b9dd-3fc74961ab9b', '04df4503-bbd2-44d9-a126-0043a1f213db', 'App\\Models\\PostulacionRequerimiento', 7, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:04:34\", \"motivo_rechazo\": null, \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:04:34\"}, \"original\": {\"id\": 7, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 17, \"motivo_rechazo\": \"\", \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/alimentacion_1762395488_690c0560f178b.pdf\", \"id_requerimiento\": 5, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:04:34', '2025-11-06 03:04:34'),
('398f8d7f-e857-48fa-90e2-554a360b0201', '17f5b3c4-0052-47b3-a842-04cf8e5c412b', 'App\\Models\\PostulacionRequerimiento', 27, 'db', 'PostulacionRequerimiento', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 27, \"cumple\": 1, \"created_at\": \"2025-11-10 16:01:25\", \"updated_at\": \"2025-11-10 16:01:25\", \"observaciones\": \"Edad válida: 62 años (mínimo: 0)\", \"id_postulacion\": 28, \"motivo_rechazo\": null, \"verificado_por\": null, \"id_requerimiento\": 18, \"fecha_verificacion\": \"2025-11-10 16:01:25\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:01:25', '2025-11-10 21:01:25'),
('3a2abbd3-515a-4b1e-88bf-6b6677e2bc22', '19a139bb-39b6-455e-a918-2051daa01905', 'App\\Models\\PostulacionRequerimiento', 34, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 09:10:03\", \"motivo_rechazo\": null, \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 09:10:03\"}, \"original\": {\"id\": 34, \"cumple\": 0, \"created_at\": null, \"updated_at\": \"2025-11-10T21:42:17.000000Z\", \"observaciones\": \"Género no registrado\", \"id_postulacion\": 30, \"motivo_rechazo\": \"No se puede validar sin información de género\", \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 21, \"fecha_verificacion\": \"2025-11-10T21:42:17.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:10:03', '2025-11-12 14:10:03'),
('3ab83aa2-b0da-43b8-8b0a-73c369d4faf6', 'd3b6712a-9f0e-4f1e-b7ca-c7bf5d743966', 'App\\Models\\PostulacionRequerimiento', 6, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:04:29\", \"motivo_rechazo\": null, \"fecha_verificacion\": \"2025-11-05 22:04:29\"}, \"original\": {\"id\": 6, \"cumple\": false, \"created_at\": null, \"updated_at\": null, \"observaciones\": \"no cumple\", \"id_postulacion\": 17, \"motivo_rechazo\": \"\", \"verificado_por\": 5, \"archivo_adjunto\": \"postulaciones/documentos/img20250922-09295973_1762395488_690c0560eead5.pdf\", \"id_requerimiento\": 3, \"fecha_verificacion\": \"2025-11-06T02:20:46.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:04:29', '2025-11-06 03:04:29'),
('3e3dae62-40bb-4582-8766-d320778141aa', '34a424c1-70d6-4d07-9af5-48f1e445f8e4', 'App\\Models\\TipoRequerimiento', 61, 'db', 'TipoRequerimiento', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"name\": \"prueba 222\", \"updated_at\": \"2025-11-03 09:06:26\"}, \"original\": {\"id\": 61, \"name\": \"prueba 2\", \"activo\": true, \"categoria\": \"documental\", \"created_at\": \"2025-11-03T14:06:12.000000Z\", \"updated_at\": \"2025-11-03T14:06:12.000000Z\", \"descripcion\": \"prueba 2\", \"permite_archivo\": true, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-03 14:06:26', '2025-11-03 14:06:26'),
('3f03c3a3-093b-4c7d-8692-9bb5f8958fc3', 'aa52e890-e8c6-4280-9f98-25e6e432e3ea', 'App\\Models\\PostulacionRequerimiento', 45, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-12 19:49:32\", \"observaciones\": \"Edad fuera de rango: 43 años (rango requerido: 18-28)\", \"motivo_rechazo\": \"Edad fuera de rango: 43 años (rango requerido: 18-28)\", \"fecha_verificacion\": \"2025-11-12 19:49:32\"}, \"original\": {\"id\": 45, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 58, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 16, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:49:32', '2025-11-13 00:49:32'),
('3fc2ac70-70ad-430e-a8d9-6e575d42db8c', '0bae8b22-c75f-4ae8-b914-1dc66eaa2153', 'App\\Models\\AccesoJunta', 4, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 2, 'admin@ecoparques.local', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 4, \"id_user\": \"2\", \"id_junta\": \"5\", \"created_at\": \"2025-11-20 22:22:46\", \"expires_at\": null, \"updated_at\": \"2025-11-20 22:22:46\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:22:46', '2025-11-21 03:22:46'),
('4362de49-5679-4be5-b84b-7d9c7b22b363', '0f414e6c-9348-4e28-b902-a7ca57887c29', 'App\\Models\\PostulacionRequerimiento', 6, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"observaciones\": \"no cumple\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 21:20:46\"}, \"original\": {\"id\": 6, \"cumple\": true, \"observaciones\": null, \"id_postulacion\": 17, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/img20250922-09295973_1762395488_690c0560eead5.pdf\", \"id_requerimiento\": 3, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 02:20:46', '2025-11-06 02:20:46'),
('447ed752-e648-49d4-8b95-e0b6257f7910', '5448918d-7c90-41bf-8a66-d48746088406', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 16:40:35\", \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"id_nivel_educativo\": null}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T14:49:03.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 2, \"id_grupo_etnico\": 2, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": 7, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 21:40:35', '2025-10-10 21:40:35'),
('458db1a6-773a-4611-a718-0416e90f10fc', 'bdfc07ae-bf64-4d2f-802a-bb969fe59db2', 'App\\Models\\DatosCiudadano', 321, 'db', 'DatosCiudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 321, \"created_at\": \"2025-11-12 19:48:52\", \"updated_at\": \"2025-11-12 19:48:52\", \"id_ciudadano\": 107, \"id_tipo_dato\": \"16\", \"valor_opcion\": \"58\", \"file_evidencia\": \"\", \"id_estado_dato\": \"1\", \"id_origen_dato\": \"1\", \"id_categoria_dato\": \"3\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:48:52', '2025-11-13 00:48:52'),
('4632274a-61d0-40eb-87e9-d30481b1d9ab', '302ac65a-39f7-4a43-8510-eb5a0b48bdc6', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'usuario_externo', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"v9HETqkR1kY8PqmfvNkpuAz0PlOKn2uIcQjuY4TIqlvh6ptfMSjWOk74wZKw\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:59:48.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T05:10:15.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"XhoI2158wgakxzyz37kqyBBgnoCbzJg8Z3N0voYuLU5fK3BREo1K1u4qhdri\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 20:57:34', '2025-11-24 20:57:34'),
('46f527b7-fc77-4e15-826c-615985577a12', '848a2d86-a0a4-44b9-990f-1250cc84792d', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_zona\": \"1\", \"direccion\": \"carrera 47b # 6 sur 19\", \"id_barrio\": null, \"id_pension\": \"2\", \"updated_at\": \"2025-09-29 12:47:25\", \"id_departamento\": null, \"id_ciudad_reside\": null, \"id_regimen_salud\": \"1\", \"id_nivel_ingresos\": \"3\", \"id_situacion_laboral\": \"1\", \"id_comunidades_asociacion\": \"1\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": null, \"direccion\": null, \"genero_id\": 1, \"id_barrio\": 3, \"id_comuna\": null, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-29T15:01:07.000000Z\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"id_ocupacion\": null, \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-29 17:47:25', '2025-09-29 17:47:25'),
('47380309-405e-4a8d-88f4-bb61ce765966', '089c533c-6a74-4029-ab9a-35d4c5bcab3e', 'App\\Models\\Miembro', 8, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 8, \"id_junta\": \"4\", \"anexo_foto\": \"documentos/miembros/fotos/lb82Fg8xP0bzmGdWAJ22cBjZQKO9RjfULjTvNPZO.jpg\", \"created_at\": \"2025-11-20 10:12:57\", \"updated_at\": \"2025-11-20 10:12:57\", \"anexo_cedula\": \"documentos/miembros/cedulas/CAbsJcrMtb4gfH9POw40gpT77UZsNeLN9tvAkMsy.pdf\", \"id_ciudadano\": \"2\", \"id_tipo_miembro\": \"2\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-20 10:12:57\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 15:12:57', '2025-11-20 15:12:57'),
('47eb654c-e602-47c4-be84-3e7e7ad27256', '706cca32-59d6-4598-8b6c-66d506297108', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-10-31 13:05:30\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-10-31T18:05:26.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-31 18:05:30', '2025-10-31 18:05:30'),
('4941a194-73b6-4352-9966-106a202c7bd7', 'b9d15670-5c01-4681-b986-4a1d91a43955', 'App\\Models\\User', 2, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 20:12:23\"}, \"original\": {\"id\": 2, \"name\": \"Administrador General\", \"email\": \"admin@ecoparques.local\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-07T16:15:29.000000Z\", \"last_login\": null, \"updated_at\": \"2025-09-09T11:58:00.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"tir3iwJuIWR2iviOwN6vjkpIPiEN4CuiklRVZAbVi3gOt10sooAuMhlSw8np\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 01:12:23', '2025-11-21 01:12:23'),
('4deb4424-ee97-4032-ac92-2604e06e67dd', 'e67d6a64-06b6-45e7-8082-e72710c5b8bf', 'App\\Models\\User', 6, 'db', 'User', 'update', 'update', NULL, NULL, 6, 'dsfasamboa11@gmail.com', 'usuario_externo,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"p7kFbyb1pTdQkkHVrgKyZxCPxYCYQ0PKiJPxrRnla9tqX4CGM8ZqtJVhTSmw\"}, \"original\": {\"id\": 6, \"name\": \"Francisco gaitan\", \"email\": \"dsfasamboa11@gmail.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T03:49:25.000000Z\", \"updated_at\": \"2025-11-21T03:49:25.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:49:25', '2025-11-21 03:49:25'),
('4f9a8ff9-9200-42d6-9fe9-3edb3e2b0213', 'cffc9f0f-dc4b-45d9-a2af-f0d19a33ab6b', 'App\\Models\\TipoRequerimiento', 60, 'db', 'TipoRequerimiento', 'delete', 'delete', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 60, \"name\": \"prueba\", \"activo\": true, \"categoria\": \"documental\", \"created_at\": \"2025-11-03T14:05:41.000000Z\", \"updated_at\": \"2025-11-03T14:05:41.000000Z\", \"descripcion\": \"prueba descrip\", \"permite_archivo\": true, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-03 14:05:51', '2025-11-03 14:05:51'),
('50872892-77b4-495f-bddd-8d849c4ca5eb', '2a617f4b-0c66-4850-b328-b1b42df0c16c', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'usuario_externo', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"XhoI2158wgakxzyz37kqyBBgnoCbzJg8Z3N0voYuLU5fK3BREo1K1u4qhdri\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:59:48.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:59:48.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"FDTraavJiWapB9wecn1lxKyppigx6jvXdmsmbikERXWL0kj4MvHownILO1TK\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:00:24', '2025-11-21 05:00:24'),
('51dd8379-f5ce-4fe2-877d-4961512eec49', '5140588d-b366-4470-a2d2-79add29519be', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-21 00:10:33\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T05:00:44.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"y5BLMlJA8coIUP0rtln6LvgZ27tDlmGqBwllP1LSAEtbaKhv0h5S8b7JH2N8\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:10:33', '2025-11-21 05:10:33'),
('5248fb7e-3393-408f-9f9f-3991eaad1b8f', '22166cd3-fc19-4b89-9e07-088dab863b27', 'App\\Models\\User', 16, 'db', 'User', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 16, \"name\": \"prueba3@agmail.com\", \"email\": \"prueba3@agmail.com\", \"estado\": \"activo\", \"password\": \"***\", \"created_at\": \"2025-11-20 22:30:54\", \"updated_at\": \"2025-11-20 22:30:54\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:30:54', '2025-11-21 03:30:54'),
('5384725b-5641-43a7-a6ea-4db33a311722', 'e7b5db21-ecaa-4cef-88c2-7ea302b39926', 'App\\Models\\PostulacionRequerimiento', 18, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-06 20:37:54\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-06 20:37:54\"}, \"original\": {\"id\": 18, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 23, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/img20250922-09295973_1762444245_690cc3d54260c.pdf\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-07 01:37:54', '2025-11-07 01:37:54'),
('53b5e8f3-9487-494d-9683-74d291a9bb39', '5ced41bb-3076-400f-9548-e0616712d483', 'App\\Models\\CategoriaOferta', 11, 'db', 'CategoriaOferta', 'delete', 'delete', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 11, \"name\": \"editado\", \"descripcion\": \"editado descrip\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 22:56:40', '2025-11-02 22:56:40'),
('547c70c0-fcce-4bc3-87cc-4ed6233180b3', '670e1cc3-ad34-4e1d-ac06-f38f19e4c5fd', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": \"3\", \"id_zona\": \"1\", \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": \"1\", \"id_barrio\": null, \"id_comuna\": \"15\", \"1er_nombre\": \"juliana\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10 09:49:03\", \"id_pension\": \"1\", \"id_veredad\": null, \"updated_at\": \"2025-10-10 09:49:03\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": \"2\", \"id_departamento\": \"31\", \"id_discapacidad\": \"6\", \"id_estado_civil\": \"2\", \"id_grupo_etnico\": \"2\", \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10 00:00:00\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": \"2\", \"id_nivel_ingresos\": \"3\", \"id_nivel_educativo\": \"7\", \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": \"3\", \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": \"1\", \"id_comunidades_asociacion\": \"2\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 14:49:03', '2025-10-10 14:49:03'),
('54a1c3e2-b6a5-4de1-bd43-07ceabb84786', '2184ab24-3557-4d2d-bf24-4993bc60d5bd', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_barrio\": \"1\", \"id_comuna\": \"1\", \"updated_at\": \"2025-09-30 07:41:30\", \"id_departamento\": \"31\", \"id_estado_civil\": \"3\", \"id_grupo_etnico\": \"1\", \"fecha_nacimiento\": \"1981-08-14 05:00:00\", \"id_ciudad_reside\": \"886\", \"id_corregimiento\": \"2\", \"id_nivel_educativo\": \"1\", \"id_estado_ciudadano\": 2}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": null, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-09-30T12:31:21.000000Z\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"id_ocupacion\": null, \"ocupacion_id\": 2, \"id_departamento\": null, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-30 12:41:30', '2025-09-30 12:41:30'),
('55c9bfe7-eebc-4b25-8579-0338517b4c85', '188cf16c-e17b-463a-92db-b4987747e3a3', 'App\\Models\\Miembro', 3, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 3, \"id_junta\": \"4\", \"created_at\": \"2025-11-19 23:33:14\", \"updated_at\": \"2025-11-19 23:33:14\", \"id_ciudadano\": \"5\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-19 23:33:14\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 04:33:14', '2025-11-20 04:33:14'),
('5609f529-86f6-4e03-951c-a3687dd6e929', '4283bbdd-69f8-499e-9ebd-e4ee22d19af0', 'App\\Models\\TipoRequerimiento', 62, 'db', 'TipoRequerimiento', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 62, \"name\": \"Edad\", \"activo\": true, \"created_at\": \"2025-11-10 08:55:21\", \"updated_at\": \"2025-11-10 08:55:21\", \"descripcion\": \"Rango de edad permitido para la oferta\", \"categoria_id\": 2, \"permite_archivo\": false, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 13:55:21', '2025-11-10 13:55:21'),
('56a2a5c7-fb6a-4194-94a5-3bf169aaad0b', '261cc941-b81e-4d97-b63f-389e017fa3e6', 'App\\Models\\Asignacion', 2, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 2, \"id_oferta\": \"19\", \"created_at\": \"2025-11-08 15:22:51\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-08 15:22:51\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": null, \"id_comunidad\": null, \"observaciones\": \"se le hace en trega de 4 millones en articulos de peluqueria\", \"unidad_medida\": null, \"id_postulacion\": null, \"monto_asignado\": null, \"fecha_asignacion\": \"2025-11-08 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-08 20:22:54', '2025-11-08 20:22:54');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('590e6816-dd1b-4353-98be-1261457d9bbc', '3c2f6ea3-967a-4164-9f2b-37bdafd433cc', 'App\\Models\\ProyectoComunitario', 12, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 12, \"estado\": \"aprobado\", \"titulo\": \"Escuela de Fútbol Infantil Comunitaria\", \"id_junta\": 7, \"objetivo\": \"Ofrecer un espacio deportivo y formativo que promueva valores, disciplina, trabajo en equipo y actividad física en niños del barrio, alejándolos de situaciones de riesgo y fortaleciendo su desarrollo integral.\", \"prioridad\": \"media\", \"ubicacion\": \"Cancha Comunal, Barrio Deportivo\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Creación de escuela de fútbol gratuita para niños y niñas de 6 a 14 años. Se realizarán entrenamientos 3 veces por semana en la cancha comunal. El proyecto incluye compra de uniformes, balones, conos, arcos portátiles y contratación de dos entrenadores certificados. Se priorizarán niños en situación de vulnerabilidad.\", \"fecha_inicio\": \"2025-02-01 00:00:00\", \"fecha_fin_estimada\": \"2025-12-31 00:00:00\", \"responsable_nombre\": \"Andrés Felipe Moreno Ortiz\", \"presupuesto_estimado\": 18000000, \"responsable_contacto\": \"309-345-6789\", \"beneficiarios_estimados\": 60}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('5954df1e-3ed2-4729-9d7f-f9030ef6d8ad', '8760ef50-f7b9-4117-96c2-58e6a86ee496', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"name\": \"User test\", \"updated_at\": \"2025-11-14 10:41:07\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-06T22:01:06.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-14 15:41:10', '2025-11-14 15:41:10'),
('5a8d4ad9-dcdd-4e4d-a274-74995679fafb', 'da121ce8-1e21-4711-aec9-6e7c9bb8c94a', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:28:21\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:26:39.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:26:39.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": null, \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:28:21', '2025-11-21 04:28:21'),
('5c6ea027-b9c7-4363-a8c4-c86c3581eb84', '4254a9e3-16d3-4e35-82b3-64c5f07ceadf', 'App\\Models\\Ciudadano', 6, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 6, \"email\": \"me@m.com\", \"estrato\": \"5\", \"id_zona\": \"1\", \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": \"1\", \"id_barrio\": null, \"id_comuna\": \"2\", \"1er_nombre\": \"carmen\", \"2do_nombre\": \"ana\", \"created_at\": \"2025-10-10 12:07:06\", \"id_pension\": \"1\", \"id_veredad\": null, \"updated_at\": \"2025-10-10 12:07:06\", \"observacion\": \"ninguna\", \"1er_apellido\": \"sanchez\", \"2do_apellido\": \"medina\", \"ocupacion_id\": \"1\", \"id_departamento\": \"31\", \"id_discapacidad\": \"3\", \"id_estado_civil\": \"4\", \"id_grupo_etnico\": \"3\", \"numero_contacto\": \"322093498\", \"fecha_nacimiento\": \"2020-10-10 00:00:00\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": \"2\", \"id_nivel_ingresos\": \"2\", \"id_nivel_educativo\": \"2\", \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": \"2\", \"numero_identificacion\": \"11122234234\", \"tipo_identificacion_id\": \"5\", \"id_comunidades_asociacion\": \"2\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 17:07:06', '2025-10-10 17:07:06'),
('5d2697b0-4da9-4dbb-ac66-39d3bff0ef19', '497e3fd3-bce6-4cce-99bb-0f1bacc75d5a', 'App\\Models\\Junta', 3, 'db', 'Junta', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"name\": \"JAC Barrio El Peñón - editado\", \"direccion\": \"Carrera 3 Oeste # 2-10 -edit\", \"updated_at\": \"2025-11-19 18:48:34\", \"id_localidad\": null}, \"original\": {\"id\": 3, \"lat\": \"3.4520\", \"log\": \"-76.5450\", \"name\": \"JAC Barrio El Peñón\", \"id_zona\": null, \"direccion\": \"Carrera 3 Oeste # 2-10\", \"id_barrio\": null, \"id_ciudad\": 886, \"id_comuna\": 3, \"id_vereda\": null, \"created_at\": \"2025-11-19T23:21:23.000000Z\", \"updated_at\": \"2025-11-19T23:21:23.000000Z\", \"id_localidad\": 1, \"id_tipo_junta\": 2, \"id_estado_junta\": 1, \"id_corregimiento\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-19 23:48:34', '2025-11-19 23:48:34'),
('6001f2bd-b8db-4703-9435-072d4ade796e', 'd7cf638b-cfb1-4fc5-b841-a696b70a4ed6', 'App\\Models\\PostulacionRequerimiento', 28, 'db', 'PostulacionRequerimiento', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 28, \"cumple\": null, \"created_at\": \"2025-11-10 16:01:25\", \"updated_at\": \"2025-11-10 16:01:25\", \"observaciones\": \"Pendiente de verificación manual\", \"id_postulacion\": 28, \"id_requerimiento\": 19}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:01:25', '2025-11-10 21:01:25'),
('61c9b2eb-47fe-4ca8-944f-e964bf774f1c', 'b1ba3c13-5152-476e-af1f-2563ca3b4f14', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'usuario_externo', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"FDTraavJiWapB9wecn1lxKyppigx6jvXdmsmbikERXWL0kj4MvHownILO1TK\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T04:59:48.000000Z\", \"updated_at\": \"2025-11-21T04:59:48.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:59:48', '2025-11-21 04:59:48'),
('6873d4ff-7218-4b51-ad9e-9e37c4f74a1d', '2cd2919e-6652-4cd1-a21e-91d37afcfd51', 'App\\Models\\UbicacionOferta', 17, 'db', 'UbicacionOferta', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"potencial\": 41, \"updated_at\": \"2025-11-02 16:20:54\"}, \"original\": {\"id\": 17, \"nombre\": \"Ubicación administrativa\", \"area_m2\": null, \"geojson\": null, \"id_zona\": null, \"latitud\": null, \"geometry\": null, \"longitud\": null, \"direccion\": null, \"id_barrio\": null, \"id_comuna\": null, \"id_oferta\": 18, \"potencial\": null, \"tipo_area\": null, \"centro_lat\": null, \"centro_lng\": null, \"created_at\": \"2025-11-02T21:20:30.000000Z\", \"id_cidudad\": 886, \"id_veredad\": null, \"updated_at\": \"2025-11-02T21:20:30.000000Z\", \"descripcion\": null, \"num_vertices\": null, \"radio_metros\": null, \"tipo_ubicacion\": \"punto\", \"id_departamento\": 31, \"id_corregimiento\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 21:20:54', '2025-11-02 21:20:54'),
('69393de4-2642-4cb1-9ae6-0992ac0ff075', 'cb6dadbf-0413-4b27-bf50-191370417566', 'App\\Models\\PostulacionRequerimiento', 36, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-12 09:26:30\", \"observaciones\": \"Género no registrado\", \"motivo_rechazo\": \"No se puede validar sin información de género\", \"fecha_verificacion\": \"2025-11-12 09:26:30\"}, \"original\": {\"id\": 36, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 36, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 23, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:26:30', '2025-11-12 14:26:30'),
('6a205ade-b5bf-42ac-93e0-c9bc41c20e88', '027a492c-e3f4-464b-8dc1-17d733a19572', 'App\\Models\\PostulacionRequerimiento', 38, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 09:32:13\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 09:32:13\"}, \"original\": {\"id\": 38, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 52, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 24, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:32:13', '2025-11-12 14:32:13'),
('6ad1d5d4-f76a-4d05-bca3-99347aa2b29e', '9bd4731e-c2bd-4bd3-a2ea-eaafeebd3522', 'App\\Models\\ProyectoComunitario', 7, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 7, \"estado\": \"aprobado\", \"titulo\": \"Huerta Comunitaria Urbana\", \"id_junta\": 1, \"objetivo\": \"Promover la seguridad alimentaria, el uso productivo de espacios urbanos y la cohesión comunitaria a través de la agricultura urbana sostenible, beneficiando a 30 familias del barrio con alimentos frescos y saludables.\", \"prioridad\": \"media\", \"ubicacion\": \"Calle 30 # 8-45, Barrio Verde\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Creación de una huerta comunitaria en lote baldío de 500 m². El proyecto incluye preparación del terreno, construcción de camas de cultivo elevadas, sistema de riego por goteo, herramientas y capacitación en agricultura urbana. Se cultivarán hortalizas, plantas aromáticas y medicinales para consumo de las familias participantes.\", \"fecha_inicio\": \"2025-02-15 00:00:00\", \"fecha_fin_estimada\": \"2025-05-31 00:00:00\", \"responsable_nombre\": \"Rosa Elena Díaz Moreno\", \"presupuesto_estimado\": 20000000, \"responsable_contacto\": \"304-890-1234\", \"beneficiarios_estimados\": 120}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('6ce6716f-3a7e-417c-95ba-cf68906e448a', '4f4c5c11-0fbf-4aef-a3cd-306b1b7c20f7', 'App\\Models\\Junta', 1, 'db', 'Junta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"lat\": \"3.453022\", \"log\": \"-76.539280\", \"name\": \"jac terrorn\", \"id_zona\": \"1\", \"direccion\": \"carre 1\", \"id_barrio\": null, \"id_ciudad\": \"886\", \"id_comuna\": \"1\", \"id_vereda\": null, \"created_at\": \"2025-11-19 17:45:37\", \"updated_at\": \"2025-11-19 17:45:37\", \"id_localidad\": null, \"id_tipo_junta\": \"2\", \"id_estado_junta\": \"1\", \"id_corregimiento\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-19 22:45:37', '2025-11-19 22:45:37'),
('73c9bff5-3277-461b-95d8-a1a70a23aa8d', '42fbd5e6-c2a1-4f05-904b-5e776b15ec8e', 'App\\Models\\Asignacion', 2, 'db', 'Asignacion', 'delete', 'delete', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 2, \"id_oferta\": 19, \"created_at\": \"2025-11-08T20:22:51.000000Z\", \"deleted_at\": \"2025-11-09T21:40:33.000000Z\", \"documentos\": [], \"updated_at\": \"2025-11-09T21:40:33.000000Z\", \"condiciones\": null, \"aprobado_por\": null, \"asignado_por\": 5, \"id_ciudadano\": null, \"id_comunidad\": null, \"observaciones\": \"se le hace en trega de 4 millones en articulos de peluqueria\", \"unidad_medida\": null, \"id_postulacion\": null, \"monto_asignado\": null, \"fecha_aprobacion\": null, \"fecha_asignacion\": \"2025-11-08T05:00:00.000000Z\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": 14}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:40:33', '2025-11-09 21:40:33'),
('75f957b6-8cdd-48be-85e6-da3bfcb3b0b1', '24be155c-0cab-46d2-a776-3e561b73461b', 'App\\Models\\AccesoJunta', 5, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 5, \"id_user\": \"9\", \"id_junta\": \"4\", \"created_at\": \"2025-11-21 00:07:18\", \"expires_at\": null, \"updated_at\": \"2025-11-21 00:07:18\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:07:18', '2025-11-21 05:07:18'),
('7650e329-d1c8-44ae-b266-843cc31a8061', 'fb6f5290-51f9-4f93-a6f8-722449340dec', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:08:05\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T03:45:27.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"gty0OfN28x67qJ2tkCAIFkEZ1PquMg0oAqEZfBJ0snv03PeRY68uGECVlvjl\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:08:05', '2025-11-21 04:08:05'),
('772deb59-00ae-4e27-9454-9ac8efffc66b', '74bcd7bd-b542-44de-b135-ce83470fcc37', 'App\\Models\\PostulacionRequerimiento', 20, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-09 16:39:04\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-09 16:39:04\"}, \"original\": {\"id\": 20, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 25, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-4_1762724309_691109d56a592.png\", \"id_requerimiento\": 3, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:39:07', '2025-11-09 21:39:07'),
('78dbbc80-fc31-4274-be1b-dc22550e27a5', '221b1a6a-24d7-4ec8-a105-c97fdf40f6a6', 'App\\Models\\User', 6, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 22:54:42\"}, \"original\": {\"id\": 6, \"name\": \"Francisco gaitan\", \"email\": \"dsfasamboa11@gmail.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T03:49:25.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T03:49:25.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"p7kFbyb1pTdQkkHVrgKyZxCPxYCYQ0PKiJPxrRnla9tqX4CGM8ZqtJVhTSmw\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:54:42', '2025-11-21 03:54:42'),
('7c82a304-fb14-4115-91ec-d6993f7f0bdb', 'a8555783-1db6-4bea-a99f-dc1634d84129', 'App\\Models\\TipoRequerimiento', 61, 'db', 'TipoRequerimiento', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 61, \"name\": \"prueba 2\", \"activo\": true, \"categoria\": \"documental\", \"created_at\": \"2025-11-03 09:06:12\", \"updated_at\": \"2025-11-03 09:06:12\", \"descripcion\": \"prueba 2\", \"permite_archivo\": true, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-03 14:06:12', '2025-11-03 14:06:12'),
('7cca468c-bcd7-4f61-82be-04964e5a7ea0', '76ea98e9-796e-4b79-bee3-892779500421', 'App\\Models\\TipoRequerimiento', 62, 'db', 'TipoRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"name\": \"Edad 18-28\", \"updated_at\": \"2025-11-10 11:56:14\", \"valor_maximo\": \"28\", \"valor_minimo\": \"18\"}, \"original\": {\"id\": 62, \"name\": \"Edad\", \"activo\": true, \"created_at\": \"2025-11-10T13:55:21.000000Z\", \"updated_at\": \"2025-11-10T16:53:51.000000Z\", \"descripcion\": \"Rango de edad permitido para la oferta\", \"categoria_id\": 2, \"valor_maximo\": null, \"valor_minimo\": null, \"campo_validar\": \"edad\", \"valor_esperado\": null, \"permite_archivo\": false, \"es_automatizable\": true, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true, \"operador_validacion\": \"BETWEEN\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 16:56:14', '2025-11-10 16:56:14'),
('7ef33a8c-4c1a-4d91-a761-38bca8ac1458', 'a47de69c-63fd-42f7-87e9-9734ae1011a7', 'App\\Models\\PostulacionRequerimiento', 26, 'db', 'PostulacionRequerimiento', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 26, \"cumple\": 0, \"created_at\": \"2025-11-10 16:01:25\", \"updated_at\": \"2025-11-10 16:01:25\", \"observaciones\": \"Edad fuera de rango: 62 años (rango requerido: 0-0)\", \"id_postulacion\": 28, \"motivo_rechazo\": \"Edad fuera de rango: 62 años (rango requerido: 0-0)\", \"verificado_por\": null, \"id_requerimiento\": 17, \"fecha_verificacion\": \"2025-11-10 16:01:25\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:01:25', '2025-11-10 21:01:25'),
('7f37dc50-05eb-40be-9638-15600befd29a', 'c6174884-e700-4910-bf81-fb30c17257c4', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', '', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"BpOnigGcfDO5PeKeH56jZSKAxsKlJlo5F14GRThpY9FKZnx02HFepQDHfG9L\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-21T04:46:55.000000Z\", \"updated_at\": \"2025-11-21T04:46:55.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:46:55', '2025-11-21 04:46:55'),
('7f9978f5-e5a7-4a9d-88af-61b5cfa26408', '2801b4a3-37ad-4c6a-bec1-aa8b876b1819', 'App\\Models\\ProyectoComunitario', 8, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 8, \"estado\": \"planificacion\", \"titulo\": \"Ampliación y Dotación del Salón Comunal\", \"id_junta\": 1, \"objetivo\": \"Mejorar la infraestructura comunitaria ampliando y dotando el salón comunal para ofrecer un espacio digno, cómodo y funcional que permita realizar eventos, reuniones, capacitaciones y actividades culturales de la comunidad.\", \"prioridad\": \"alta\", \"ubicacion\": \"Carrera 8 # 15-20, Barrio La Unión\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Proyecto de ampliación del salón comunal existente, aumentando su capacidad de 50 a 100 personas. Incluye construcción de baños accesibles, cocina comunitaria, sistema de sonido, aires acondicionados, sillas y mesas. El salón actual es insuficiente para las actividades y eventos de la comunidad.\", \"fecha_inicio\": \"2025-04-01 00:00:00\", \"fecha_fin_estimada\": \"2025-10-31 00:00:00\", \"responsable_nombre\": \"Pedro Antonio Gómez Silva\", \"presupuesto_estimado\": 95000000, \"responsable_contacto\": \"305-901-2345\", \"beneficiarios_estimados\": 1200}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('7fd87ca7-bce0-4d56-9e32-8dcd26e0d6d7', '031b3410-a138-489b-beb8-d197e1bdee65', 'App\\Models\\PostulacionRequerimiento', 46, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-12 19:49:32\", \"observaciones\": \"Edad fuera de rango: 43 años (rango requerido: 0-0)\", \"motivo_rechazo\": \"Edad fuera de rango: 43 años (rango requerido: 0-0)\", \"fecha_verificacion\": \"2025-11-12 19:49:32\"}, \"original\": {\"id\": 46, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 58, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 17, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:49:32', '2025-11-13 00:49:32'),
('8153c956-ba38-4e4a-8d3f-ba07f90f29c0', 'cb90cceb-e891-4f35-a7f8-c9f5d5297f50', 'App\\Models\\Asignacion', 8, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 8, \"id_oferta\": \"21\", \"created_at\": \"2025-11-12 09:40:25\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-12 09:40:25\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"142\", \"id_comunidad\": null, \"observaciones\": \"maquinas de peluqueria\", \"unidad_medida\": null, \"id_postulacion\": \"51\", \"monto_asignado\": \"2000000\", \"fecha_asignacion\": \"2025-11-12 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:40:25', '2025-11-12 14:40:25'),
('815a3fe4-af05-4f80-b869-e522581f6022', 'af3820e0-32e7-45e4-a2b5-4e81818e4c80', 'App\\Models\\Ciudadano', 3, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"direccion\": \"xxxx\", \"id_comuna\": \"1\", \"id_pension\": \"1\", \"updated_at\": \"2025-09-30 20:53:20\", \"id_corregimiento\": \"3\", \"id_regimen_salud\": \"1\", \"id_nivel_ingresos\": \"2\", \"id_nivel_educativo\": \"1\", \"id_situacion_laboral\": \"1\", \"id_comunidades_asociacion\": \"1\"}, \"original\": {\"id\": 3, \"email\": \"rucapa@gmail.com\", \"id_zona\": null, \"direccion\": null, \"genero_id\": 1, \"id_barrio\": 3, \"id_comuna\": null, \"1er_nombre\": \"RUTH\", \"2do_nombre\": null, \"created_at\": \"2025-09-30T13:04:51.000000Z\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-30T13:04:51.000000Z\", \"1er_apellido\": \"PATIÑO\", \"2do_apellido\": \"CAICEDO\", \"id_ocupacion\": null, \"ocupacion_id\": 5, \"id_departamento\": 31, \"id_estado_civil\": 2, \"id_grupo_etnico\": 1, \"numero_contacto\": \"3235481265\", \"fecha_nacimiento\": \"1963-08-17T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"31381733\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-01 01:53:20', '2025-10-01 01:53:20'),
('833a28b2-995e-4dd9-b984-d81e160a8d2c', 'b20055a0-ce34-42ae-b10e-576a52be4edb', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-06 17:01:06\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-05T13:27:53.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 22:01:06', '2025-11-06 22:01:06'),
('888043e9-120e-413e-af59-7322b2e21516', '01f67021-9f29-4b14-be53-0ecd5c0a8457', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-10-13 10:25:54\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"last_login\": null, \"updated_at\": \"2025-09-29T11:57:30.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-13 15:25:54', '2025-10-13 15:25:54'),
('8a44af5f-2b28-4ffd-85fe-c8ccfba55f46', 'ff8fe8bb-6c3a-49f5-97d9-72e3ed559beb', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-09-29 06:57:30\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"last_login\": null, \"updated_at\": \"2025-09-27T15:06:32.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-29 11:57:30', '2025-09-29 11:57:30'),
('8b22d040-d5e4-4fc9-9a36-c2d4492df8f4', '08acafd9-e715-41f0-868a-3edf5b22de26', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"hmytWipa1xxqWX9A9KHHXPXWFXdGJuVhKtwTB6YFadiJ3DH9MQ1QzWsKmNWY\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:08:05.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"gty0OfN28x67qJ2tkCAIFkEZ1PquMg0oAqEZfBJ0snv03PeRY68uGECVlvjl\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:08:45', '2025-11-21 04:08:45'),
('8c2ce468-256c-43d5-b5cb-51bf9073ab06', '82da9e3e-1df8-45f4-aecf-e71d4b35fe91', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-21 00:00:43\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:29:23.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"3st1GOCqrbhPhD2qjpnEiTSoYs96gq8uzH6V4Pkyp3lJMOgNyKKfj1xuAzhO\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:00:43', '2025-11-21 05:00:43'),
('8cdd597d-b042-4f5b-9277-b880532ed911', '6f5ea179-5256-436d-86fc-1f1e4168b548', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"1er_nombre\": \"juliana2\", \"updated_at\": \"2025-10-10 16:41:13\", \"id_estado_civil\": \"2\", \"id_grupo_etnico\": \"1\", \"id_nivel_educativo\": \"1\"}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T21:40:35.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 21:41:14', '2025-10-10 21:41:14'),
('8d4c101e-e994-4bf4-ac75-479a7b63bc55', 'cd5aa18c-027f-402c-b756-64c8b85d1a05', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-09-30 07:31:21\", \"fecha_nacimiento\": \"1981-08-14 05:00:00\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": null, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-09-30T12:29:50.000000Z\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"id_ocupacion\": null, \"ocupacion_id\": 2, \"id_departamento\": null, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-30 12:31:21', '2025-09-30 12:31:21'),
('8db38bf6-e48b-4bbe-be14-5370817ebcb3', '044ba9c4-8d0a-46a2-a399-4513b23962db', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 16:45:42\", \"id_estado_civil\": \"1\", \"id_grupo_etnico\": \"2\", \"id_nivel_educativo\": \"2\"}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana2\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T21:41:13.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 2, \"id_grupo_etnico\": 1, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": 1, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 21:45:42', '2025-10-10 21:45:42'),
('90154022-2426-4e3c-8e02-3ce811eb0f8b', '7811c50a-765f-4852-a16f-a3353bd6dc35', 'App\\Models\\Asignacion', 5, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 5, \"id_oferta\": \"19\", \"created_at\": \"2025-11-09 16:41:54\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-09 16:41:54\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": null, \"id_comunidad\": \"11\", \"observaciones\": \"dsfasfd sdfas  observa yal\", \"unidad_medida\": null, \"id_postulacion\": \"24\", \"monto_asignado\": \"1000000\", \"fecha_asignacion\": \"2025-11-09 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:41:54', '2025-11-09 21:41:54'),
('909e84d4-ac5e-45c0-9103-e1cc86605054', '2b8192e2-aa1b-4693-9ac0-1e9ee05006d0', 'App\\Models\\PostulacionRequerimiento', 21, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-09 16:39:35\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-09 16:39:35\"}, \"original\": {\"id\": 21, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 25, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-3_1762724310_691109d6824b7.png\", \"id_requerimiento\": 5, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:39:35', '2025-11-09 21:39:35'),
('90be27dd-9d26-4a62-87d4-d4e3d62680ae', 'a6486783-6c08-4b6a-8a12-d5627eb6c13b', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-21 00:10:15\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:59:48.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:59:48.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"XhoI2158wgakxzyz37kqyBBgnoCbzJg8Z3N0voYuLU5fK3BREo1K1u4qhdri\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:10:15', '2025-11-21 05:10:15'),
('94d96fd4-e701-4957-b195-71644231eec6', '137235fe-d1ee-404d-8197-8ae05b58e64d', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"4ti0H60qvXxLvPJpu8av58BLdns0ND1x9kKmfYeZMugPrEssP34psW3JfGXc\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T03:45:27.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:45:48', '2025-11-21 03:45:48'),
('9563142c-fc78-4957-8048-c283f10eb6af', '67bf07a5-7456-41a7-b7ce-1cb97e896c1d', 'App\\Models\\User', 5, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"password\": \"***\", \"created_at\": \"2025-09-27 10:06:32\", \"updated_at\": \"2025-09-27 10:06:32\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-27 15:06:32', '2025-09-27 15:06:32'),
('97965805-138d-4791-97a7-c325aa1cde4b', '66e6a979-09f3-42b1-b82f-794a80731f05', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-17 14:46:40\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-17T16:47:01.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-17 19:46:42', '2025-11-17 19:46:42'),
('9b468fa0-69c7-4160-8bd1-436591c68197', 'f31016ac-4942-4c86-8158-ff8b1cd64165', 'App\\Models\\PostulacionRequerimiento', 25, 'db', 'PostulacionRequerimiento', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 25, \"cumple\": 0, \"created_at\": \"2025-11-10 16:01:22\", \"updated_at\": \"2025-11-10 16:01:22\", \"observaciones\": \"Edad fuera de rango: 62 años (rango requerido: 18-28)\", \"id_postulacion\": 28, \"motivo_rechazo\": \"Edad fuera de rango: 62 años (rango requerido: 18-28)\", \"verificado_por\": null, \"id_requerimiento\": 16, \"fecha_verificacion\": \"2025-11-10 16:01:22\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:01:25', '2025-11-10 21:01:25'),
('9d6e6550-e725-4394-b0f8-2323703c21ce', 'f22f7c19-430f-4d81-b970-f131bf706f01', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-09-30 07:29:50\", \"fecha_nacimiento\": \"1981-08-14 05:00:00\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": null, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-09-29T17:47:25.000000Z\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"id_ocupacion\": null, \"ocupacion_id\": 2, \"id_departamento\": null, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-30 12:29:50', '2025-09-30 12:29:50'),
('9fd1abe2-c850-4f7f-ad73-8c3b20458222', '3d6088be-0d9b-4383-9ab9-700872ef5765', 'App\\Models\\PostulacionRequerimiento', 14, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-05 22:17:18\", \"motivo_rechazo\": \"no cumple\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:17:18\"}, \"original\": {\"id\": 14, \"cumple\": true, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 20, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-3_1762398942_690c12de56756.png\", \"id_requerimiento\": 5, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:17:18', '2025-11-06 03:17:18'),
('a0c19399-dafb-460a-a561-2720ea686ddf', '9ad71c8f-f355-45c4-96e6-344ac610a221', 'App\\Models\\Ciudadano', 4, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_comuna\": \"6\", \"updated_at\": \"2025-11-12 20:21:07\", \"observacion\": null, \"id_estado_civil\": \"3\"}, \"original\": {\"id\": 4, \"email\": \"pepito@gomez\", \"estrato\": 1, \"id_zona\": null, \"direccion\": null, \"genero_id\": 2, \"id_barrio\": null, \"id_comuna\": null, \"1er_nombre\": \"pepito\", \"2do_nombre\": \"juanito\", \"created_at\": \"2025-10-01T12:52:49.000000Z\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-10-01T12:52:49.000000Z\", \"observacion\": \"\", \"1er_apellido\": \"gomez\", \"2do_apellido\": \"angulo\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"32334455\", \"fecha_nacimiento\": \"1990-12-01T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"29\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 01:21:07', '2025-11-13 01:21:07'),
('a32c8526-8e1b-4f2b-ac4c-f9296c94c6ed', '37b7785a-ce2c-44d9-b9ba-f83cb11284d2', 'App\\Models\\DatosCiudadano', 322, 'db', 'DatosCiudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 322, \"created_at\": \"2025-11-12 21:31:57\", \"updated_at\": \"2025-11-12 21:31:57\", \"id_ciudadano\": 142, \"id_tipo_dato\": \"16\", \"valor_opcion\": \"58\", \"file_evidencia\": \"\", \"id_estado_dato\": \"1\", \"id_origen_dato\": \"3\", \"id_categoria_dato\": \"3\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 02:31:57', '2025-11-13 02:31:57'),
('a4a10340-7a4d-459a-9a66-714d8379149f', 'a5e6cd47-20f0-4e54-b8ed-3a79acfaa079', 'App\\Models\\Asignacion', 9, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"id_oferta\": \"4\", \"created_at\": \"2025-11-12 19:41:51\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-12 19:41:51\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"4\", \"id_comunidad\": null, \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"57\", \"monto_asignado\": \"1500000\", \"fecha_asignacion\": \"2025-11-13 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:41:51', '2025-11-13 00:41:51'),
('a56c9569-75af-49ae-812b-f21381c7f941', 'e6be2ec8-de01-4a6f-8231-37d7bb8730a0', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"gty0OfN28x67qJ2tkCAIFkEZ1PquMg0oAqEZfBJ0snv03PeRY68uGECVlvjl\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T03:45:27.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"4ti0H60qvXxLvPJpu8av58BLdns0ND1x9kKmfYeZMugPrEssP34psW3JfGXc\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:59:16', '2025-11-21 03:59:16');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('a629e7a8-d464-4289-96c7-747ad5805535', 'c06bc819-c1a7-4e56-b012-6df2c3b31d05', 'App\\Models\\Miembro', 2, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 2, \"id_junta\": \"4\", \"anexo_foto\": \"documentos/miembros/fotos/j6diWUioDGIhHOexyJiINc8mT7uE3nGNvnUfMqbC.jpg\", \"created_at\": \"2025-11-19 23:18:05\", \"updated_at\": \"2025-11-19 23:18:05\", \"id_ciudadano\": \"5\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-19 23:18:05\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 04:18:05', '2025-11-20 04:18:05'),
('ab7ab770-8fb5-4a06-a781-dfc9787ce9cf', '36897193-d8e3-426d-bcd1-968df2bdb1ab', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"y5BLMlJA8coIUP0rtln6LvgZ27tDlmGqBwllP1LSAEtbaKhv0h5S8b7JH2N8\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T05:00:44.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"3st1GOCqrbhPhD2qjpnEiTSoYs96gq8uzH6V4Pkyp3lJMOgNyKKfj1xuAzhO\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:09:22', '2025-11-21 05:09:22'),
('abf83a8a-d956-47c4-8240-9fa65b8ae98c', 'd55949be-a688-445c-868e-009cf9eeb7cc', 'App\\Models\\ProyectoComunitario', 9, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"estado\": \"en_ejecucion\", \"titulo\": \"Programa de Refuerzo Escolar para Niños\", \"id_junta\": 5, \"objetivo\": \"Mejorar el rendimiento académico de 40 niños en situación de vulnerabilidad educativa mediante un programa de refuerzo escolar personalizado que reduzca la deserción y promueva la permanencia en el sistema educativo.\", \"prioridad\": \"alta\", \"ubicacion\": \"Salón Comunal Barrio Esperanza\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Programa educativo de apoyo escolar para niños de primaria con dificultades académicas. Se ofrecerán clases de refuerzo en matemáticas, español, ciencias e inglés, 3 veces por semana. Incluye material didáctico, refrigerios y transporte para los niños. Docentes voluntarios y estudiantes universitarios serán los tutores.\", \"fecha_inicio\": \"2025-02-10 00:00:00\", \"fecha_fin_estimada\": \"2025-11-30 00:00:00\", \"responsable_nombre\": \"Liliana Patricia Herrera Soto\", \"presupuesto_estimado\": 12000000, \"responsable_contacto\": \"306-012-3456\", \"beneficiarios_estimados\": 40}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('acd927eb-71f4-47fb-bf75-25643e0f1594', '90ab5408-b3ff-4942-9c27-edbd50c482bb', 'App\\Models\\User', 2, 'db', 'User', 'update', 'update', NULL, NULL, 2, 'admin@ecoparques.local', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"OZculZhh1RDQCek92Tfk7UuYtaWug1Ul41S25yKIZ8IqtJX78aLQeSq3JIeH\"}, \"original\": {\"id\": 2, \"name\": \"Administrador General\", \"email\": \"admin@ecoparques.local\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-07T16:15:29.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T01:12:23.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"tir3iwJuIWR2iviOwN6vjkpIPiEN4CuiklRVZAbVi3gOt10sooAuMhlSw8np\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:44:23', '2025-11-21 03:44:23'),
('ad0579f7-efd3-46c6-ac5a-29952841d6d2', '6cfdcef8-d717-4e58-ade6-99f7332a83c1', 'App\\Models\\AccesoJunta', 2, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 2, \"id_user\": \"3\", \"id_junta\": \"4\", \"created_at\": \"2025-11-20 22:16:14\", \"expires_at\": \"2026-05-23 22:16:00\", \"updated_at\": \"2025-11-20 22:16:14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:16:14', '2025-11-21 03:16:14'),
('ad1c1f58-5d1c-4d48-8d32-15c15ec28774', '7867ce08-7757-437f-a18c-d112d2026d72', 'App\\Models\\PostulacionRequerimiento', 33, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-10 16:42:17\", \"observaciones\": \"Edad fuera de rango: 45 años (rango requerido: 18-28)\", \"motivo_rechazo\": \"Edad fuera de rango: 45 años (rango requerido: 18-28)\", \"fecha_verificacion\": \"2025-11-10 16:42:17\"}, \"original\": {\"id\": 33, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 30, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 20, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 21:42:17', '2025-11-10 21:42:17'),
('aeed1ec8-7237-44c6-95cf-3f7e80eec640', 'd156bb67-34de-4fe5-8652-55e52a70644b', 'App\\Models\\CategoriaOferta', 11, 'db', 'CategoriaOferta', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"name\": \"editado\", \"descripcion\": \"editado descrip\"}, \"original\": {\"id\": 11, \"name\": \"sdfsa\", \"descripcion\": \"asfdasf\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 22:56:34', '2025-11-02 22:56:34'),
('b144799f-04f6-4461-b44d-60eabad2f913', '0a1a11d3-a0f1-4535-9ef6-e5506eadb643', 'App\\Models\\Ciudadano', 6, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"1er_nombre\": \"laura\", \"updated_at\": \"2025-10-10 21:21:38\", \"id_nivel_educativo\": \"5\"}, \"original\": {\"id\": 6, \"email\": \"me@m.com\", \"estrato\": 5, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 2, \"1er_nombre\": \"carmen\", \"2do_nombre\": \"ana\", \"created_at\": \"2025-10-10T17:07:06.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T17:07:06.000000Z\", \"observacion\": \"ninguna\", \"1er_apellido\": \"sanchez\", \"2do_apellido\": \"medina\", \"ocupacion_id\": 1, \"id_departamento\": 31, \"id_discapacidad\": 3, \"id_estado_civil\": 4, \"id_grupo_etnico\": 3, \"numero_contacto\": \"322093498\", \"fecha_nacimiento\": \"2020-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 2, \"id_nivel_educativo\": 2, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 2, \"numero_identificacion\": \"11122234234\", \"tipo_identificacion_id\": 5, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-11 02:21:38', '2025-10-11 02:21:38'),
('b249f4d0-e65f-484f-838a-40c57da22d19', 'fbe0ef4c-b1b9-45f0-8073-b936b3923d37', 'App\\Models\\Ciudadano', 1, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 17:15:14\", \"ocupacion_id\": \"2\", \"id_discapacidad\": \"7\", \"id_regimen_salud\": \"2\", \"id_nivel_ingresos\": \"3\", \"id_situacion_laboral\": \"2\", \"id_comunidades_asociacion\": \"2\"}, \"original\": {\"id\": 1, \"email\": \"alexandergamboa00@gmail.com\", \"estrato\": 1, \"id_zona\": 2, \"direccion\": \"cra 47\", \"genero_id\": 2, \"id_barrio\": 96, \"id_comuna\": 1, \"1er_nombre\": \"ALEXANDER\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T14:43:22.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T21:37:37.000000Z\", \"observacion\": null, \"1er_apellido\": \"GAMBOA\", \"2do_apellido\": \"PATIÑO\", \"ocupacion_id\": 1, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": 1, \"id_grupo_etnico\": 1, \"numero_contacto\": \"3167631720\", \"fecha_nacimiento\": \"1983-07-30T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 2, \"id_nivel_educativo\": 1, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"94073365\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 22:15:14', '2025-10-10 22:15:14'),
('b25983c8-8a41-4f33-b087-7d04ee7b9bdb', '19923ab8-6c9b-4399-8aff-fe3bb14a4ed2', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:35:19\", \"updated_at\": \"2025-11-20 23:35:19\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:35:19', '2025-11-21 04:35:19'),
('b271c7c2-b2f5-4ea1-b4dd-4491b7fbb85e', 'fa53c507-d4fd-42ad-9dba-e57f33a6fe85', 'App\\Models\\ProyectoComunitario', 5, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 5, \"estado\": \"aprobado\", \"titulo\": \"Programa de Alfabetización Digital para Adultos Mayores\", \"id_junta\": 5, \"objetivo\": \"Capacitar a 50 adultos mayores en el uso de tecnologías digitales básicas, mejorando su calidad de vida, autonomía y conexión con sus familias a través de herramientas tecnológicas modernas.\", \"prioridad\": \"media\", \"ubicacion\": \"Salón Comunal, Barrio Centro\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Programa educativo dirigido a adultos mayores de 60 años para enseñar el uso básico de computadores, smartphones, internet y redes sociales. Se realizarán talleres semanales de 2 horas durante 6 meses en el salón comunal. El objetivo es reducir la brecha digital y promover la inclusión tecnológica.\", \"fecha_inicio\": \"2025-03-01 00:00:00\", \"fecha_fin_estimada\": \"2025-08-31 00:00:00\", \"responsable_nombre\": \"Ana María López Díaz\", \"presupuesto_estimado\": 15000000, \"responsable_contacto\": \"302-678-9012\", \"beneficiarios_estimados\": 50}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('b38beb82-16a1-40b0-8db3-8ed7cf326193', 'e3b9b181-f0c6-45b0-bfd1-e868f1b7cfda', 'App\\Models\\PostulacionRequerimiento', 37, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 09:35:35\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 09:35:35\"}, \"original\": {\"id\": 37, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 51, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 24, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:35:35', '2025-11-12 14:35:35'),
('b39c0cd1-8bbe-4448-a5ba-0e00b556647f', 'b6ed4380-331a-4444-8388-b5f3362c6819', 'App\\Models\\Ciudadano', 3, 'db', 'Ciudadano', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 3, \"email\": \"rucapa@gmail.com\", \"id_zona\": null, \"direccion\": null, \"genero_id\": \"1\", \"id_barrio\": \"3\", \"id_comuna\": null, \"1er_nombre\": \"RUTH\", \"2do_nombre\": null, \"created_at\": \"2025-09-30 08:04:51\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-30 08:04:51\", \"1er_apellido\": \"PATIÑO\", \"2do_apellido\": \"CAICEDO\", \"ocupacion_id\": \"5\", \"id_departamento\": 31, \"id_estado_civil\": \"2\", \"id_grupo_etnico\": \"1\", \"numero_contacto\": \"3235481265\", \"fecha_nacimiento\": \"1963-08-17 00:00:00\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"31381733\", \"tipo_identificacion_id\": \"1\", \"id_comunidades_asociacion\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-30 13:04:51', '2025-09-30 13:04:51'),
('b3e91d9f-9efa-4802-86e1-c9e80f973bd8', '9ffc49eb-a176-48b3-ad8b-0c07f0f70a30', 'App\\Models\\ProyectoComunitario', 2, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 2, \"estado\": \"aprobado\", \"titulo\": \"Construcción de Parque Infantil Comunitario\", \"id_junta\": 6, \"objetivo\": \"Construir un parque infantil comunitario que brinde un espacio seguro, inclusivo y sostenible para la recreación y el desarrollo integral de los niños y niñas del barrio, promoviendo la convivencia y la cohesión social.\", \"prioridad\": \"alta\", \"ubicacion\": \"Calle 45 Sur # 12-34, Barrio Las Flores\", \"created_at\": \"2025-11-24 14:28:19\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:28:19\", \"descripcion\": \"Proyecto para la construcción de un parque infantil moderno y seguro en el barrio Las Flores. El parque contará con juegos infantiles certificados, zonas verdes, bancas, iluminación LED y caminos peatonales accesibles. Actualmente el barrio no cuenta con espacios recreativos apropiados para la población infantil.\", \"fecha_inicio\": \"2025-01-15 00:00:00\", \"fecha_fin_estimada\": \"2025-06-30 00:00:00\", \"responsable_nombre\": \"María Fernanda Rodríguez Gómez\", \"presupuesto_estimado\": 85500000, \"responsable_contacto\": \"300-456-7890\", \"beneficiarios_estimados\": 450}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:28:21', '2025-11-24 19:28:21'),
('b3ee0e1d-77b2-4dab-a5a1-a0f892221e70', 'ac7abde0-7767-496a-8d1c-7167025ec9e2', 'App\\Models\\PoblacionObjetivo', 17, 'db', 'PoblacionObjetivo', 'delete', 'delete', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 17, \"name\": \"prueba poblacion\", \"descripcion\": \"descrip prueba\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 23:42:09', '2025-11-02 23:42:09'),
('b60a81fb-c62f-45c5-aeb6-871b4c9c3f27', '640faa14-f813-4a2d-8fe6-9a41d44ff94b', 'App\\Models\\AccesoJunta', 3, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 3, \"id_user\": \"3\", \"id_junta\": \"5\", \"created_at\": \"2025-11-20 22:19:08\", \"expires_at\": null, \"updated_at\": \"2025-11-20 22:19:08\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:19:08', '2025-11-21 03:19:08'),
('b71145c4-ee11-4dfd-a3f0-c62e0002792c', '9c1d1e4b-702b-4b4c-b4a5-454be3cf2e58', 'App\\Models\\PostulacionRequerimiento', 44, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 19:40:15\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 19:40:15\"}, \"original\": {\"id\": 44, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 57, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 27, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:40:15', '2025-11-13 00:40:15'),
('b9448c03-3a2c-46e8-8630-e6dd08ab08dc', '156e19d5-5f37-407a-b481-df9e786b6ea8', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:54:53\", \"updated_at\": \"2025-11-20 23:54:53\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:54:53', '2025-11-21 04:54:53'),
('b988641e-790d-4e94-95c9-963b32e4f790', 'b1d8f872-d726-4162-9295-814e55fccb40', 'App\\Models\\PostulacionRequerimiento', 39, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-12 16:52:19\", \"observaciones\": \"Edad fuera de rango: 55 años (rango requerido: 18-28)\", \"motivo_rechazo\": \"Edad fuera de rango: 55 años (rango requerido: 18-28)\", \"fecha_verificacion\": \"2025-11-12 16:52:19\"}, \"original\": {\"id\": 39, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 53, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 16, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 21:52:19', '2025-11-12 21:52:19'),
('bb7d515b-abe0-4124-836f-4a14d89269f7', 'bb6ca351-b8f5-4f54-930e-e56f568473d8', 'App\\Models\\ProyectoComunitario', 11, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 11, \"estado\": \"planificacion\", \"titulo\": \"Centro de Acopio y Reciclaje Comunitario\", \"id_junta\": 4, \"objetivo\": \"Promover la cultura del reciclaje en el barrio mediante un centro de acopio que permita la correcta disposición de residuos, generación de ingresos para la comunidad y contribución a la sostenibilidad ambiental del territorio.\", \"prioridad\": \"media\", \"ubicacion\": \"Lote comunal, Calle 50 # 20-10, Barrio Ecológico\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Implementación de centro de acopio para separación y clasificación de residuos reciclables (papel, cartón, plástico, vidrio, metal). El proyecto incluye construcción de bodega, compra de contenedores, báscula, capacitación en separación de residuos y creación de ruta de recolección selectiva. Los recursos generados se reinvertirán en proyectos comunitarios.\", \"fecha_inicio\": \"2025-05-01 00:00:00\", \"fecha_fin_estimada\": \"2025-09-30 00:00:00\", \"responsable_nombre\": \"Sandra Milena Torres Vargas\", \"presupuesto_estimado\": 28000000, \"responsable_contacto\": \"308-234-5678\", \"beneficiarios_estimados\": 700}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('bc35d5dc-d18b-4cc3-b842-914662387c17', '5f5889cb-faab-4bd7-969c-1ca37974226f', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:40:23\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:35:19.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:35:19.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"dqzfnJDl1DkpmwGTSW9EbP1oEyopjNc8o4LlxpJS8MML2mnPKgDVpqHcfJ8w\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:40:23', '2025-11-21 04:40:23'),
('bc77904f-1727-4da0-8b89-9b3b6be61382', '94bd00f0-85c3-4cf0-a285-cf1d8deccc95', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', '', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"PibHVLhx6gaPioVrjkRyPK64DlsQfVqyMDGeqTiImdmd6jN0rtgG9ZlULBPk\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:41:00.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:41:00.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"irTIy16VcYayzPoRjA2yO3DtE9wJlvLbfHoEjA0XIW0zUaLlXcEMP0N018un\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:46:36', '2025-11-21 04:46:36'),
('c49ce560-86f3-48b6-994c-f12a330d35a4', '0410f6d3-fe8a-4468-a9ab-19bc343b6a21', 'App\\Models\\ProyectoComunitario', 10, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 10, \"estado\": \"planificacion\", \"titulo\": \"Reforestación de Zona Verde Comunal\", \"id_junta\": 7, \"objetivo\": \"Recuperar y restaurar la zona verde comunal mediante la siembra de árboles nativos, generando un pulmón verde para el barrio, mejorando la calidad del aire y creando un espacio de esparcimiento y educación ambiental.\", \"prioridad\": \"media\", \"ubicacion\": \"Zona Verde Comunal, Barrio Los Pinos\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Proyecto de reforestación de zona verde comunal de 2 hectáreas actualmente degradada. Se plantarán 500 árboles nativos, se crearán senderos ecológicos, bancas con material reciclado y señalización educativa ambiental. Incluye jornadas de sensibilización ambiental con la comunidad.\", \"fecha_inicio\": \"2025-03-15 00:00:00\", \"fecha_fin_estimada\": \"2025-07-31 00:00:00\", \"responsable_nombre\": \"Diego Fernando Castro Ruiz\", \"presupuesto_estimado\": 35000000, \"responsable_contacto\": \"307-123-4567\", \"beneficiarios_estimados\": 950}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('cbf3e948-a477-4926-8770-7641f208f4b3', '107092ff-3eba-484c-b9c1-55b056798557', 'App\\Models\\Ciudadano', 1, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"estrato\": \"1\", \"id_pension\": \"1\", \"updated_at\": \"2025-10-10 16:37:37\", \"observacion\": null, \"id_discapacidad\": \"2\", \"id_estado_civil\": \"1\", \"id_grupo_etnico\": \"1\", \"id_regimen_salud\": \"1\", \"id_nivel_ingresos\": \"2\", \"id_nivel_educativo\": \"1\", \"id_situacion_laboral\": \"1\", \"id_comunidades_asociacion\": \"1\"}, \"original\": {\"id\": 1, \"email\": \"alexandergamboa00@gmail.com\", \"estrato\": 0, \"id_zona\": 2, \"direccion\": \"cra 47\", \"genero_id\": 2, \"id_barrio\": 96, \"id_comuna\": 1, \"1er_nombre\": \"ALEXANDER\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T14:43:22.000000Z\", \"id_pension\": null, \"id_veredad\": null, \"updated_at\": \"2025-09-29T14:43:22.000000Z\", \"observacion\": \"\", \"1er_apellido\": \"GAMBOA\", \"2do_apellido\": \"PATIÑO\", \"ocupacion_id\": 1, \"id_departamento\": 31, \"id_discapacidad\": 0, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3167631720\", \"fecha_nacimiento\": \"1983-07-30T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": null, \"id_regimen_salud\": null, \"id_nivel_ingresos\": null, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": null, \"numero_identificacion\": \"94073365\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 21:37:37', '2025-10-10 21:37:37'),
('ccf3295c-00ee-417b-b70a-c09ad8f85e1d', '8972cf3e-d236-4fba-9d20-f62f3fb9df56', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:10:22\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:00:22.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:00:22.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"rqcsevJH8HWjAaM2sVzrn1Nnz9KipnLOLq5hyYe59DLyrwgCVrqu8FGh3rUq\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:10:22', '2025-11-21 04:10:22'),
('cdcf9430-dc06-4c83-9882-9098217d1b6f', '0a53705b-9e5b-440d-84d5-d03a1e47a820', 'App\\Models\\Junta', 9, 'db', 'Junta', 'delete', 'delete', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 9, \"lat\": \"3.462475\", \"log\": \"-76.508490\", \"name\": \"prueba borrar\", \"id_zona\": 1, \"direccion\": \"Avenida 4 # 21 Norte – 35.\", \"id_barrio\": 135, \"id_ciudad\": 886, \"id_comuna\": 10, \"id_vereda\": null, \"created_at\": \"2025-11-19T23:44:03.000000Z\", \"updated_at\": \"2025-11-19T23:44:03.000000Z\", \"id_localidad\": null, \"id_tipo_junta\": 1, \"id_estado_junta\": 1, \"id_corregimiento\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-19 23:45:18', '2025-11-19 23:45:18'),
('d0052175-f4ae-4711-be5c-06a0b1fc4bf5', '527e16dd-7f9c-4f5e-babc-0bf44c67a0e0', 'App\\Models\\PostulacionRequerimiento', 35, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 09:39:57\", \"motivo_rechazo\": null, \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 09:39:57\"}, \"original\": {\"id\": 35, \"cumple\": 0, \"created_at\": null, \"updated_at\": \"2025-11-10T21:42:17.000000Z\", \"observaciones\": \"Ciudad de residencia no registrada\", \"id_postulacion\": 30, \"motivo_rechazo\": \"No se puede validar sin información de ciudad\", \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 22, \"fecha_verificacion\": \"2025-11-10T21:42:17.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:39:57', '2025-11-12 14:39:57'),
('d11c7fd7-38b9-4395-994d-bc8f4dc09cf1', '768a0be8-e9dd-4132-bb38-8518fc972872', 'App\\Models\\DatosCiudadano', 304, 'db', 'DatosCiudadano', 'delete', 'delete', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 304, \"created_at\": \"2025-11-12T13:11:08.000000Z\", \"updated_at\": \"2025-11-12T13:11:08.000000Z\", \"id_ciudadano\": 107, \"id_tipo_dato\": 16, \"valor_opcion\": 57, \"file_evidencia\": \"\", \"id_estado_dato\": 1, \"id_origen_dato\": 3, \"id_categoria_dato\": 3}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:48:25', '2025-11-13 00:48:25'),
('d14d010e-f220-4041-b48a-11daa185daf4', '87d12f07-6bdc-4e5e-a973-9897b7db5018', 'App\\Models\\PostulacionRequerimiento', 33, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 09:10:00\", \"motivo_rechazo\": null, \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 09:10:00\"}, \"original\": {\"id\": 33, \"cumple\": 0, \"created_at\": null, \"updated_at\": \"2025-11-10T21:42:17.000000Z\", \"observaciones\": \"Edad fuera de rango: 45 años (rango requerido: 18-28)\", \"id_postulacion\": 30, \"motivo_rechazo\": \"Edad fuera de rango: 45 años (rango requerido: 18-28)\", \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 20, \"fecha_verificacion\": \"2025-11-10T21:42:17.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:10:00', '2025-11-12 14:10:00'),
('d14ee3eb-c3c6-4c16-b8f2-4c5aeb00118a', 'e0c9c487-f358-49e4-85c0-0358e34704c8', 'App\\Models\\PostulacionRequerimiento', 40, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 0, \"updated_at\": \"2025-11-12 16:52:19\", \"observaciones\": \"Edad fuera de rango: 55 años (rango requerido: 0-0)\", \"motivo_rechazo\": \"Edad fuera de rango: 55 años (rango requerido: 0-0)\", \"fecha_verificacion\": \"2025-11-12 16:52:19\"}, \"original\": {\"id\": 40, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 53, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 17, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 21:52:19', '2025-11-12 21:52:19'),
('d31713e2-94a3-4203-bd70-4b38e5600f86', 'fe39a788-f47f-4bce-af71-a8935c95be28', 'App\\Models\\Asignacion', 3, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 3, \"id_oferta\": \"17\", \"created_at\": \"2025-11-09 16:40:17\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-09 16:40:17\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": null, \"id_comunidad\": \"2\", \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"25\", \"monto_asignado\": \"5000000\", \"fecha_asignacion\": \"2025-11-09 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:40:17', '2025-11-09 21:40:17'),
('d84f6dec-1500-4e90-9f0d-ded61fb983cb', '5081ddd5-e3f8-4f23-a20a-5131ef6cb01e', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 23:29:49\", \"id_comunidades_asociacion\": \"7\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"estrato\": 1, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": 1, \"id_comuna\": 1, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-10-10T22:49:39.000000Z\", \"observacion\": null, \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": 3, \"id_grupo_etnico\": 2, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 2, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": 11, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-11 04:29:49', '2025-10-11 04:29:49'),
('d8a7ab78-d42d-4e84-8aea-aee367f4a149', 'e420074e-62a4-441b-873d-305d931dd7fd', 'App\\Models\\PostulacionRequerimiento', 24, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-10 13:41:22\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-10 13:41:22\"}, \"original\": {\"id\": 24, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 28, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-4_1762800040_691231a889379.png\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-10 18:41:22', '2025-11-10 18:41:22'),
('d8bf2e8d-f790-4f79-813d-108d993166b5', '4cd879c9-5c32-43c9-ad6c-d9a86e80941f', 'App\\Models\\Junta', 9, 'db', 'Junta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"lat\": \"3.462475\", \"log\": \"-76.508490\", \"name\": \"prueba borrar\", \"id_zona\": \"1\", \"direccion\": \"Avenida 4 # 21 Norte – 35.\", \"id_barrio\": \"135\", \"id_ciudad\": \"886\", \"id_comuna\": \"10\", \"id_vereda\": null, \"created_at\": \"2025-11-19 18:44:03\", \"updated_at\": \"2025-11-19 18:44:03\", \"id_localidad\": null, \"id_tipo_junta\": \"1\", \"id_estado_junta\": \"1\", \"id_corregimiento\": null}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-19 23:44:03', '2025-11-19 23:44:03'),
('dbc83c07-7d80-433a-a018-0393a2b8e92a', '58431cee-5cb7-4cb1-9a0e-a6e9e811a67d', 'App\\Models\\PostulacionRequerimiento', 38, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-11-12 09:32:33\", \"fecha_verificacion\": \"2025-11-12 09:32:33\"}, \"original\": {\"id\": 38, \"cumple\": 1, \"created_at\": null, \"updated_at\": \"2025-11-12T14:32:13.000000Z\", \"observaciones\": null, \"id_postulacion\": 52, \"motivo_rechazo\": null, \"verificado_por\": 5, \"archivo_adjunto\": null, \"id_requerimiento\": 24, \"fecha_verificacion\": \"2025-11-12T14:32:13.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:32:33', '2025-11-12 14:32:33'),
('dc9d3d78-9ca4-4ecc-9ffa-d10fd83aa5cc', 'fd3f941c-3bc7-4d9e-937d-335586731217', 'App\\Models\\TipoRequerimiento', 60, 'db', 'TipoRequerimiento', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 60, \"name\": \"prueba\", \"activo\": true, \"categoria\": \"documental\", \"created_at\": \"2025-11-03 09:05:41\", \"updated_at\": \"2025-11-03 09:05:41\", \"descripcion\": \"prueba descrip\", \"permite_archivo\": true, \"formato_aceptado\": \"pdf,jpg,png,jpeg\", \"obligatorio_default\": true}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-03 14:05:41', '2025-11-03 14:05:41'),
('dddda00a-0b4c-40e5-9735-7922ce05ac1f', '046c05d1-aadd-49cd-8a10-e97f46ea8aaf', 'App\\Models\\ProyectoComunitario', 3, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 3, \"estado\": \"aprobado\", \"titulo\": \"Construcción de Parque Infantil Comunitario\", \"id_junta\": 7, \"objetivo\": \"Construir un parque infantil comunitario que brinde un espacio seguro, inclusivo y sostenible para la recreación y el desarrollo integral de los niños y niñas del barrio, promoviendo la convivencia y la cohesión social.\", \"prioridad\": \"alta\", \"ubicacion\": \"Calle 45 Sur # 12-34, Barrio Las Flores\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Proyecto para la construcción de un parque infantil moderno y seguro en el barrio Las Flores. El parque contará con juegos infantiles certificados, zonas verdes, bancas, iluminación LED y caminos peatonales accesibles. Actualmente el barrio no cuenta con espacios recreativos apropiados para la población infantil.\", \"fecha_inicio\": \"2025-01-15 00:00:00\", \"fecha_fin_estimada\": \"2025-06-30 00:00:00\", \"responsable_nombre\": \"María Fernanda Rodríguez Gómez\", \"presupuesto_estimado\": 85500000, \"responsable_contacto\": \"300-456-7890\", \"beneficiarios_estimados\": 450}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('dee17178-5040-40d7-8716-7ca55d0896b0', 'ce40399a-7a20-40b4-a83e-01ff57804b41', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:00:22\", \"updated_at\": \"2025-11-20 23:00:22\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:00:22', '2025-11-21 04:00:22'),
('df1493ec-71bb-4650-84d8-87e97bc4a5fb', '88429396-6485-4a60-93ae-381a9d4bfe5b', 'App\\Models\\Asignacion', 7, 'db', 'Asignacion', 'create', 'create', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 7, \"id_oferta\": \"21\", \"created_at\": \"2025-11-12 09:39:33\", \"documentos\": \"[]\", \"updated_at\": \"2025-11-12 09:39:33\", \"condiciones\": null, \"asignado_por\": 5, \"id_ciudadano\": \"142\", \"id_comunidad\": null, \"observaciones\": null, \"unidad_medida\": null, \"id_postulacion\": \"51\", \"monto_asignado\": \"5000000\", \"fecha_asignacion\": \"2025-11-12 00:00:00\", \"fecha_fin_entrega\": null, \"cantidad_beneficio\": null, \"fecha_inicio_entrega\": null, \"id_estado_asignacion\": \"14\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-12 14:39:33', '2025-11-12 14:39:33'),
('e0d2e233-9eae-47f6-86de-47c7eaca0660', '722cbc0b-21ea-44b5-9e0f-47813afd7012', 'App\\Models\\CategoriaOferta', 11, 'db', 'CategoriaOferta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 11, \"name\": \"sdfsa\", \"descripcion\": \"asfdasf\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 22:56:14', '2025-11-02 22:56:14'),
('e1d7632d-fa67-4a76-bfe1-c8a7b98e2d21', 'f47379ef-741a-4bc3-9890-20f43445eec6', 'App\\Models\\User', 9, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 23:46:55\", \"updated_at\": \"2025-11-20 23:46:55\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:46:55', '2025-11-21 04:46:55'),
('e1ede27b-e2fd-486e-bf7c-c60461012a0e', '4eee2623-73b5-470e-aa34-78af0c9134d7', 'App\\Models\\Miembro', 10, 'db', 'Miembro', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 10, \"id_junta\": \"5\", \"anexo_foto\": \"documentos/miembros/fotos/hwQB6qAd0tFXhkSGf9sDeFRqGtfD2Vo27w4kUeU0.png\", \"created_at\": \"2025-11-20 13:45:50\", \"updated_at\": \"2025-11-20 13:45:50\", \"id_ciudadano\": \"116\", \"id_tipo_miembro\": \"1\", \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-20 13:45:50\", \"id_estado_miembro\": \"1\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 18:45:50', '2025-11-20 18:45:50'),
('e2126ec4-5875-4132-82b0-42a6b051fb32', 'b4877f89-33d4-4bb4-adb0-1a5938709136', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 22:45:27\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-19T19:19:49.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"OzL4tmbVbSmOuZTP17VsZBVjdbtAoPrLCGn0ZOkUhIL668iY1yrtB4kvkK7I\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:45:27', '2025-11-21 03:45:27'),
('e26752af-7f8c-49af-be47-3a97a6f07bf6', 'dd0f5067-743b-4ebb-9138-82336c89861a', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-05 08:27:53\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"last_login\": null, \"updated_at\": \"2025-10-13T15:25:54.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-05 13:27:53', '2025-11-05 13:27:53'),
('e6c9fc59-f969-4c70-9cd3-3e8d9816202a', '781c64c2-5c38-4166-8d8d-f3706596c2d5', 'App\\Models\\User', 6, 'db', 'User', 'update', 'update', NULL, NULL, 6, 'dsfasamboa11@gmail.com', 'usuario_externo,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"Wm6CojinBq94cub9BQgAZjaguwsBS7Gof4wzyCDA57ty7jnq2PZ5vqsE9l45\"}, \"original\": {\"id\": 6, \"name\": \"Francisco gaitan\", \"email\": \"dsfasamboa11@gmail.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T03:49:25.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T03:54:42.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"p7kFbyb1pTdQkkHVrgKyZxCPxYCYQ0PKiJPxrRnla9tqX4CGM8ZqtJVhTSmw\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:07:25', '2025-11-21 05:07:25'),
('e83b2381-fcdc-4ead-828b-eb2bc4b59e28', '90812799-8f7e-49bb-ae05-60feefd008f7', 'App\\Models\\PostulacionRequerimiento', 8, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:30:08\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:30:08\"}, \"original\": {\"id\": 8, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 17, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/vinculacion-laboral_1762395488_690c0560f27ed.pdf\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:30:08', '2025-11-06 03:30:08'),
('e9dc1e3a-233b-4492-9f81-cb96d291d390', '7d973cce-e035-4c51-8de8-1cf90ab8b3a2', 'App\\Models\\PostulacionRequerimiento', 19, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-09 16:41:09\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-09 16:41:09\"}, \"original\": {\"id\": 19, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 24, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firmas-solicitud-clases-virtuales-respuestas-respuestas-de-formulario-1-1_1762444690_690cc5921ae50.pdf\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-09 21:41:09', '2025-11-09 21:41:09'),
('ec965eea-98dc-4c53-8769-a8815436f22f', '62aa7c97-70cf-4707-919b-8e29629c48b3', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-21 00:00:44\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T05:00:43.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"3st1GOCqrbhPhD2qjpnEiTSoYs96gq8uzH6V4Pkyp3lJMOgNyKKfj1xuAzhO\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 05:00:44', '2025-11-21 05:00:44');
INSERT INTO `audit_logs` (`id`, `correlation_id`, `subject_type`, `subject_id`, `channel`, `service`, `operation`, `action`, `route`, `method`, `user_id`, `username`, `roles`, `client_ip`, `user_agent`, `request_headers`, `request_hash`, `request_size`, `changes`, `success`, `status_code`, `duration_ms`, `error`, `prev_hash`, `row_hash`, `created_at`, `updated_at`) VALUES
('edef9918-9b55-426b-b7fb-3c7af159708d', '018be0b0-1cdf-4074-8a7c-c3e3a48fa46f', 'App\\Models\\PostulacionRequerimiento', 43, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-12 19:38:59\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-12 19:38:59\"}, \"original\": {\"id\": 43, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 56, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": null, \"id_requerimiento\": 27, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-13 00:38:59', '2025-11-13 00:38:59'),
('ef4b7bac-5994-4c22-8c57-2f98a243c122', '5a64946c-8988-484a-90d5-804e606f5364', 'App\\Models\\User', 6, 'db', 'User', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 6, \"name\": \"Francisco gaitan\", \"email\": \"dsfasamboa11@gmail.com\", \"password\": \"***\", \"created_at\": \"2025-11-20 22:49:25\", \"updated_at\": \"2025-11-20 22:49:25\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 03:49:25', '2025-11-21 03:49:25'),
('f1795d0d-7a39-4f76-b2d5-391c219af69e', 'c7735764-c4c4-4978-9989-a570c3f713c8', 'App\\Models\\Ciudadano', 5, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 23:40:51\", \"id_ciudad_reside\": \"890\"}, \"original\": {\"id\": 5, \"email\": \"a@casandra.com\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": null, \"id_comuna\": 15, \"1er_nombre\": \"juliana2\", \"2do_nombre\": \"casandra\", \"created_at\": \"2025-10-10T14:49:03.000000Z\", \"id_pension\": 1, \"id_veredad\": null, \"updated_at\": \"2025-10-10T21:46:24.000000Z\", \"observacion\": \"dsfafadfsa\", \"1er_apellido\": \"alvarez\", \"2do_apellido\": \"gonzales\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 6, \"id_estado_civil\": 1, \"id_grupo_etnico\": 1, \"numero_contacto\": \"349034309\", \"fecha_nacimiento\": \"1980-10-10T05:00:00.000000Z\", \"id_ciudad_reside\": null, \"id_corregimiento\": null, \"id_regimen_salud\": 2, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 3, \"numero_identificacion\": \"94\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 2}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-11 04:40:51', '2025-10-11 04:40:51'),
('f2f48fc7-e375-46a6-9145-8917481d2bcc', 'c1c43637-9b11-4c90-901b-aec7050263f6', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 17:49:00\", \"id_estado_civil\": \"3\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"estrato\": 1, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": 1, \"id_comuna\": 1, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-10-10T22:18:34.000000Z\", \"observacion\": null, \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 2, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 22:49:00', '2025-10-10 22:49:00'),
('f37a95c7-f788-4ee5-b6de-8d304335226f', '61d645b9-ae82-4aed-b8b2-56064e65d818', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"estrato\": \"1\", \"updated_at\": \"2025-10-10 17:18:34\", \"observacion\": null, \"id_discapacidad\": \"2\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"estrato\": 0, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": 1, \"id_comuna\": 1, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-09-30T12:50:37.000000Z\", \"observacion\": \"\", \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 0, \"id_estado_civil\": null, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 2, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 22:18:34', '2025-10-10 22:18:34'),
('f39af618-c569-464f-a5d9-e1f3686347c1', '64227a52-cee3-4213-82aa-581944e95eec', 'App\\Models\\Miembro', 3, 'db', 'Miembro', 'delete', 'delete', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": null, \"original\": {\"id\": 3, \"id_junta\": 4, \"anexo_foto\": null, \"created_at\": \"2025-11-20T04:33:14.000000Z\", \"updated_at\": \"2025-11-20T04:33:14.000000Z\", \"anexo_cedula\": null, \"id_ciudadano\": 5, \"id_user_registra\": 3, \"fecha_inscripcion\": \"2025-11-19T05:00:00.000000Z\", \"id_estado_miembro\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-20 04:33:43', '2025-11-20 04:33:43'),
('f5a50258-17c8-4587-a9f3-d7ef09a31e18', '13be0362-973a-40a3-85fc-019e05960bbc', 'App\\Models\\User', 5, 'db', 'User', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin,usuario_institucional,Rol dinami', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn\"}, \"original\": {\"id\": 5, \"name\": \"Alexander Gamboa patiño\", \"email\": \"alexander.gamboa@cali.gov.co\", \"password\": \"***\", \"created_at\": \"2025-09-27T15:06:32.000000Z\", \"updated_at\": \"2025-09-27T15:06:32.000000Z\"}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-09-27 15:06:32', '2025-09-27 15:06:32'),
('f75e9a0a-b967-470a-9ebd-29293f2f2013', '786dafe6-e8f1-4607-82bc-45c4c21e15f1', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"3st1GOCqrbhPhD2qjpnEiTSoYs96gq8uzH6V4Pkyp3lJMOgNyKKfj1xuAzhO\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:29:23.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"hmytWipa1xxqWX9A9KHHXPXWFXdGJuVhKtwTB6YFadiJ3DH9MQ1QzWsKmNWY\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:29:30', '2025-11-21 04:29:30'),
('f7b61709-8bdd-456e-b0f0-82b04fdc01bc', '5b19aee7-a123-41fe-9266-57e9b29e7068', 'App\\Models\\Ciudadano', 128, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id_barrio\": \"6\", \"id_comuna\": \"11\", \"id_veredad\": null, \"updated_at\": \"2025-11-02 14:09:46\", \"id_corregimiento\": null}, \"original\": {\"id\": 128, \"email\": \"isabela.a@mipueblo.org\", \"estrato\": 3, \"id_zona\": 1, \"direccion\": \"Avenida Las Américas # 13-34\", \"genero_id\": 1, \"id_barrio\": 615, \"id_comuna\": 2, \"1er_nombre\": \"ISABELA\", \"2do_nombre\": \"CRISTINA\", \"created_at\": \"2025-10-12T05:05:10.000000Z\", \"id_pension\": 1, \"id_veredad\": 1, \"updated_at\": \"2025-10-12T05:05:10.000000Z\", \"observacion\": \"OK\", \"1er_apellido\": \"ACOSTA\", \"2do_apellido\": \"MEJIA\", \"ocupacion_id\": 5, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": 4, \"id_grupo_etnico\": 3, \"numero_contacto\": \"3164445566\", \"fecha_nacimiento\": \"1970-07-27T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 3, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 4, \"id_nivel_educativo\": 11, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 2, \"numero_identificacion\": \"1230000021\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 7}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-02 19:09:46', '2025-11-02 19:09:46'),
('f93f89f9-6d38-46bb-8066-311c99feda17', '1d3c50c0-2034-4861-84f2-b9d7376b5a34', 'App\\Models\\AccesoJunta', 1, 'db', 'AccesoJunta', 'create', 'create', NULL, NULL, 3, 'alexandergamboa00@gmail.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"id\": 1, \"id_user\": \"2\", \"id_junta\": \"3\", \"created_at\": \"2025-11-20 21:33:38\", \"expires_at\": \"2025-12-04 21:33:00\", \"updated_at\": \"2025-11-20 21:33:38\"}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 02:33:38', '2025-11-21 02:33:38'),
('f984dc36-51a2-427f-a20f-a8b88601dda0', 'e9f8af66-f241-4079-a9da-6f59f4be265b', 'App\\Models\\User', 9, 'db', 'User', 'update', 'update', NULL, NULL, 9, '12editado@ff.com', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"remember_token\": \"cO115CUpWeIN9l3g1yGEmcPuFOsOCp0uAtV30aC9Oeqqn4AXgrkNDeaQR5ui\"}, \"original\": {\"id\": 9, \"name\": \"editado 12\", \"email\": \"12editado@ff.com\", \"avatar\": null, \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-11-21T04:00:22.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:10:22.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"rqcsevJH8HWjAaM2sVzrn1Nnz9KipnLOLq5hyYe59DLyrwgCVrqu8FGh3rUq\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:25:47', '2025-11-21 04:25:47'),
('fa51a45c-a163-4de6-968f-5d6191eeeec7', '45cac0c3-b3c8-4ded-a801-eb7066976281', 'App\\Models\\ProyectoComunitario', 6, 'db', 'ProyectoComunitario', 'create', 'create', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Symfony', NULL, NULL, NULL, '{\"new\": {\"id\": 6, \"estado\": \"en_ejecucion\", \"titulo\": \"Instalación de Cámaras de Seguridad Comunitaria\", \"id_junta\": 1, \"objetivo\": \"Reducir los índices de inseguridad en el barrio mediante un sistema de videovigilancia comunitario que permita monitoreo en tiempo real y apoyo a las autoridades en la prevención y esclarecimiento de delitos.\", \"prioridad\": \"critica\", \"ubicacion\": \"Barrio El Progreso - Puntos estratégicos\", \"created_at\": \"2025-11-24 14:29:31\", \"created_by\": 2, \"updated_at\": \"2025-11-24 14:29:31\", \"descripcion\": \"Proyecto de instalación de 20 cámaras de seguridad en puntos estratégicos del barrio El Progreso. El sistema incluirá cámaras con visión nocturna, grabación continua por 30 días y centro de monitoreo en la sede comunal. La comunidad reporta aumento de hurtos en los últimos 6 meses.\", \"fecha_inicio\": \"2025-01-20 00:00:00\", \"fecha_fin_estimada\": \"2025-03-31 00:00:00\", \"responsable_nombre\": \"Jorge Luis Ramírez Castro\", \"presupuesto_estimado\": 45000000, \"responsable_contacto\": \"303-789-0123\", \"beneficiarios_estimados\": 600}, \"original\": null}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31'),
('fc25b7c6-2413-4bf8-8704-672fcc0725ff', '787aefb5-986f-4956-a4fc-8be9329b1a9b', 'App\\Models\\User', 3, 'db', 'User', 'update', 'update', NULL, NULL, NULL, NULL, NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/142.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"password\": \"***\", \"updated_at\": \"2025-11-20 23:29:23\"}, \"original\": {\"id\": 3, \"name\": \"yalex\", \"email\": \"alexandergamboa00@gmail.com\", \"avatar\": \"/storage/avatars/avatar_3.jpg\", \"estado\": \"activo\", \"password\": \"***\", \"bloqueado\": false, \"created_at\": \"2025-08-27T11:53:02.000000Z\", \"last_login\": null, \"updated_at\": \"2025-11-21T04:28:35.000000Z\", \"employee_id\": null, \"organization\": null, \"employee_type\": null, \"federado_ldap\": false, \"remember_token\": \"hmytWipa1xxqWX9A9KHHXPXWFXdGJuVhKtwTB6YFadiJ3DH9MQ1QzWsKmNWY\", \"email_verified_at\": null, \"intentos_fallidos\": 0}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-21 04:29:23', '2025-11-21 04:29:23'),
('fc73f322-57e8-43d9-a450-9e5b36118fe2', 'bf6743b2-9b8f-4041-b5df-3b7ca1f2688f', 'App\\Models\\Ciudadano', 2, 'db', 'Ciudadano', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/140.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"updated_at\": \"2025-10-10 17:49:39\", \"id_grupo_etnico\": \"2\", \"id_nivel_educativo\": \"11\"}, \"original\": {\"id\": 2, \"email\": \"virval@gmail.com\", \"estrato\": 1, \"id_zona\": 1, \"direccion\": \"carrera 47b # 6 sur 19\", \"genero_id\": 1, \"id_barrio\": 1, \"id_comuna\": 1, \"1er_nombre\": \"VIRGINIA\", \"2do_nombre\": null, \"created_at\": \"2025-09-29T15:01:07.000000Z\", \"id_pension\": 2, \"id_veredad\": null, \"updated_at\": \"2025-10-10T22:49:00.000000Z\", \"observacion\": null, \"1er_apellido\": \"VALVERDE\", \"2do_apellido\": \"VALENCIA\", \"ocupacion_id\": 2, \"id_departamento\": 31, \"id_discapacidad\": 2, \"id_estado_civil\": 3, \"id_grupo_etnico\": null, \"numero_contacto\": \"3176440944\", \"fecha_nacimiento\": \"1981-08-14T05:00:00.000000Z\", \"id_ciudad_reside\": 886, \"id_corregimiento\": 2, \"id_regimen_salud\": 1, \"id_nivel_ingresos\": 3, \"id_nivel_educativo\": null, \"pais_residencia_id\": 9, \"id_estado_ciudadano\": 1, \"id_usuario_registro\": 5, \"id_situacion_laboral\": 1, \"numero_identificacion\": \"29228548\", \"tipo_identificacion_id\": 1, \"id_comunidades_asociacion\": 1}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-10-10 22:49:39', '2025-10-10 22:49:39'),
('fe16d121-0287-42ff-87d1-786209974d40', '36ee6ab7-1eba-4a14-9ae2-8ffef32b50eb', 'App\\Models\\PostulacionRequerimiento', 10, 'db', 'PostulacionRequerimiento', 'update', 'update', NULL, NULL, 5, 'alexander.gamboa@cali.gov.co', 'admin', '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/141.0.0.0 Safari/537.36', NULL, NULL, NULL, '{\"new\": {\"cumple\": 1, \"updated_at\": \"2025-11-05 22:01:40\", \"verificado_por\": 5, \"fecha_verificacion\": \"2025-11-05 22:01:40\"}, \"original\": {\"id\": 10, \"cumple\": null, \"created_at\": null, \"updated_at\": null, \"observaciones\": null, \"id_postulacion\": 18, \"motivo_rechazo\": null, \"verificado_por\": null, \"archivo_adjunto\": \"postulaciones/documentos/firma-2_1762397398_690c0cd641ac0.png\", \"id_requerimiento\": 6, \"fecha_verificacion\": null}}', 1, 'OK', NULL, NULL, NULL, NULL, '2025-11-06 03:01:40', '2025-11-06 03:01:40');

--
-- Disparadores `audit_logs`
--
DROP TRIGGER IF EXISTS `audit_logs_no_delete`;
DELIMITER $$
CREATE TRIGGER `audit_logs_no_delete` BEFORE DELETE ON `audit_logs` FOR EACH ROW BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'Prohibido eliminar en audit_logs';
            END
$$
DELIMITER ;
DROP TRIGGER IF EXISTS `audit_logs_no_update`;
DELIMITER $$
CREATE TRIGGER `audit_logs_no_update` BEFORE UPDATE ON `audit_logs` FOR EACH ROW BEGIN
                SIGNAL SQLSTATE '45000'
                SET MESSAGE_TEXT = 'audit_logs es inmutable (append-only)';
            END
$$
DELIMITER ;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache`
--

DROP TABLE IF EXISTS `cache`;
CREATE TABLE IF NOT EXISTS `cache` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `value` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `cache`
--

INSERT INTO `cache` (`key`, `value`, `expiration`) VALUES
('gestionjaljac-cache-spatie.permission.cache', 'a:3:{s:5:\"alias\";a:4:{s:1:\"a\";s:2:\"id\";s:1:\"b\";s:4:\"name\";s:1:\"c\";s:10:\"guard_name\";s:1:\"r\";s:5:\"roles\";}s:11:\"permissions\";a:92:{i:0;a:4:{s:1:\"a\";i:1;s:1:\"b\";s:13:\"ver_dashboard\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:5:{i:0;i:1;i:1;i:2;i:2;i:3;i:3;i:5;i:4;i:8;}}i:1;a:4:{s:1:\"a\";i:2;s:1:\"b\";s:18:\"gestionar usuarios\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:4:{i:0;i:1;i:1;i:2;i:2;i:7;i:3;i:8;}}i:2;a:4:{s:1:\"a\";i:3;s:1:\"b\";s:18:\"gestionar reservas\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:3;a:4:{s:1:\"a\";i:4;s:1:\"b\";s:12:\"ver reportes\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:3:{i:0;i:1;i:1;i:2;i:2;i:12;}}i:4;a:4:{s:1:\"a\";i:5;s:1:\"b\";s:20:\"editar configuracion\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:5;a:4:{s:1:\"a\";i:6;s:1:\"b\";s:15:\"permiso editado\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:6;a:4:{s:1:\"a\";i:8;s:1:\"b\";s:14:\"rolesypermisos\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:7;a:4:{s:1:\"a\";i:9;s:1:\"b\";s:13:\"ver_auditoria\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:8;a:4:{s:1:\"a\";i:10;s:1:\"b\";s:9:\"apps.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:9;a:4:{s:1:\"a\";i:11;s:1:\"b\";s:11:\"apps.create\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:10;a:4:{s:1:\"a\";i:12;s:1:\"b\";s:11:\"apps.update\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:11;a:4:{s:1:\"a\";i:13;s:1:\"b\";s:11:\"apps.delete\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:12;a:4:{s:1:\"a\";i:14;s:1:\"b\";s:22:\"gestionar_permisos_app\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:13;a:4:{s:1:\"a\";i:15;s:1:\"b\";s:13:\"ingresos.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:14;a:4:{s:1:\"a\";i:16;s:1:\"b\";s:13:\"reservas.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:15;a:4:{s:1:\"a\";i:17;s:1:\"b\";s:13:\"tiquetes.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:16;a:4:{s:1:\"a\";i:18;s:1:\"b\";s:7:\"qr.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:17;a:4:{s:1:\"a\";i:19;s:1:\"b\";s:10:\"pagos.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:18;a:4:{s:1:\"a\";i:20;s:1:\"b\";s:13:\"reportes.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:19;a:4:{s:1:\"a\";i:21;s:1:\"b\";s:14:\"seguridad.view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:20;a:4:{s:1:\"a\";i:22;s:1:\"b\";s:21:\"eco_dias_sin_servicio\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:21;a:4:{s:1:\"a\";i:23;s:1:\"b\";s:13:\"eco_lector_qr\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:22;a:4:{s:1:\"a\";i:24;s:1:\"b\";s:18:\"gestionar_personas\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:23;a:4:{s:1:\"a\";i:25;s:1:\"b\";s:12:\"ver_reservas\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:24;a:4:{s:1:\"a\";i:26;s:1:\"b\";s:12:\"ver_reportes\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:25;a:4:{s:1:\"a\";i:28;s:1:\"b\";s:31:\"ver_reporte_historico_ocupacion\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:26;a:4:{s:1:\"a\";i:29;s:1:\"b\";s:10:\"pagos_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:27;a:4:{s:1:\"a\";i:30;s:1:\"b\";s:15:\"ciudadanos_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:28;a:4:{s:1:\"a\";i:31;s:1:\"b\";s:16:\"comunidades_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:29;a:4:{s:1:\"a\";i:32;s:1:\"b\";s:12:\"ofertas_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:30;a:4:{s:1:\"a\";i:33;s:1:\"b\";s:22:\"entidades_ofertas_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:31;a:4:{s:1:\"a\";i:34;s:1:\"b\";s:18:\"postulaciones_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:32;a:4:{s:1:\"a\";i:35;s:1:\"b\";s:22:\"dashboard_ofertas_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:33;a:4:{s:1:\"a\";i:36;s:1:\"b\";s:17:\"asignaciones_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:34;a:4:{s:1:\"a\";i:37;s:1:\"b\";s:20:\"eliminar_seguimiento\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:35;a:4:{s:1:\"a\";i:38;s:1:\"b\";s:18:\"delete_postulacion\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:36;a:4:{s:1:\"a\";i:39;s:1:\"b\";s:14:\"monitoreo_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:37;a:4:{s:1:\"a\";i:40;s:1:\"b\";s:17:\"mapa_pobreza_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:38;a:4:{s:1:\"a\";i:41;s:1:\"b\";s:22:\"alertas_tempranas_view\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:39;a:3:{s:1:\"a\";i:42;s:1:\"b\";s:22:\"alertas_tempranas_view\";s:1:\"c\";s:3:\"web\";}i:40;a:3:{s:1:\"a\";i:43;s:1:\"b\";s:22:\"dashboard_ofertas_view\";s:1:\"c\";s:3:\"web\";}i:41;a:4:{s:1:\"a\";i:44;s:1:\"b\";s:10:\"juntas.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:14;}}i:42;a:4:{s:1:\"a\";i:45;s:1:\"b\";s:12:\"juntas.crear\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:14;}}i:43;a:4:{s:1:\"a\";i:46;s:1:\"b\";s:13:\"juntas.editar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:14;}}i:44;a:4:{s:1:\"a\";i:47;s:1:\"b\";s:15:\"juntas.eliminar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:45;a:4:{s:1:\"a\";i:48;s:1:\"b\";s:15:\"localidades.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:14;}}i:46;a:4:{s:1:\"a\";i:49;s:1:\"b\";s:17:\"localidades.crear\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:47;a:4:{s:1:\"a\";i:50;s:1:\"b\";s:18:\"localidades.editar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:48;a:4:{s:1:\"a\";i:51;s:1:\"b\";s:20:\"localidades.eliminar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:49;a:4:{s:1:\"a\";i:52;s:1:\"b\";s:22:\"menu_juntas_1.view_all\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:50;a:4:{s:1:\"a\";i:53;s:1:\"b\";s:22:\"menu_juntas_2.view_all\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:51;a:4:{s:1:\"a\";i:54;s:1:\"b\";s:17:\"miembros_exportar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:52;a:4:{s:1:\"a\";i:55;s:1:\"b\";s:24:\"miembro_crear_credencial\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:53;a:4:{s:1:\"a\";i:56;s:1:\"b\";s:14:\"documentos.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:54;a:4:{s:1:\"a\";i:57;s:1:\"b\";s:13:\"contratos.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:14;}}i:55;a:4:{s:1:\"a\";i:59;s:1:\"b\";s:17:\"accesosjuntas.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:56;a:4:{s:1:\"a\";i:62;s:1:\"b\";s:20:\"documentos.veranexos\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:15;}}i:57;a:4:{s:1:\"a\";i:64;s:1:\"b\";s:23:\"documentos.nuevaversion\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:58;a:4:{s:1:\"a\";i:65;s:1:\"b\";s:17:\"documentos.editar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:59;a:4:{s:1:\"a\";i:66;s:1:\"b\";s:20:\"documentos.veranexos\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:60;a:4:{s:1:\"a\";i:67;s:1:\"b\";s:17:\"documentos.firmar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:2;}}i:61;a:4:{s:1:\"a\";i:68;s:1:\"b\";s:16:\"documentos.crear\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:15;}}i:62;a:4:{s:1:\"a\";i:69;s:1:\"b\";s:14:\"votaciones.ver\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:16;}}i:63;a:3:{s:1:\"a\";i:70;s:1:\"b\";s:16:\"votaciones.crear\";s:1:\"c\";s:3:\"web\";}i:64;a:3:{s:1:\"a\";i:71;s:1:\"b\";s:17:\"votaciones.editar\";s:1:\"c\";s:3:\"web\";}i:65;a:3:{s:1:\"a\";i:72;s:1:\"b\";s:19:\"votaciones.eliminar\";s:1:\"c\";s:3:\"web\";}i:66;a:4:{s:1:\"a\";i:73;s:1:\"b\";s:16:\"votaciones.votar\";s:1:\"c\";s:3:\"web\";s:1:\"r\";a:1:{i:0;i:16;}}i:67;a:3:{s:1:\"a\";i:74;s:1:\"b\";s:25:\"votaciones.ver_resultados\";s:1:\"c\";s:3:\"web\";}i:68;a:4:{s:1:\"a\";i:75;s:1:\"b\";s:14:\"votaciones.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:69;a:4:{s:1:\"a\";i:76;s:1:\"b\";s:16:\"votaciones.crear\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:70;a:4:{s:1:\"a\";i:77;s:1:\"b\";s:17:\"votaciones.editar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:71;a:4:{s:1:\"a\";i:78;s:1:\"b\";s:19:\"votaciones.eliminar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:72;a:4:{s:1:\"a\";i:79;s:1:\"b\";s:16:\"votaciones.votar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:73;a:4:{s:1:\"a\";i:80;s:1:\"b\";s:25:\"votaciones.ver_resultados\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:74;a:3:{s:1:\"a\";i:81;s:1:\"b\";s:19:\"proyectos.gestionar\";s:1:\"c\";s:3:\"web\";}i:75;a:3:{s:1:\"a\";i:82;s:1:\"b\";s:13:\"proyectos.ver\";s:1:\"c\";s:3:\"web\";}i:76;a:3:{s:1:\"a\";i:83;s:1:\"b\";s:15:\"proyectos.crear\";s:1:\"c\";s:3:\"web\";}i:77;a:3:{s:1:\"a\";i:84;s:1:\"b\";s:16:\"proyectos.editar\";s:1:\"c\";s:3:\"web\";}i:78;a:3:{s:1:\"a\";i:85;s:1:\"b\";s:18:\"proyectos.eliminar\";s:1:\"c\";s:3:\"web\";}i:79;a:3:{s:1:\"a\";i:86;s:1:\"b\";s:24:\"proyectos.cambiar_estado\";s:1:\"c\";s:3:\"web\";}i:80;a:3:{s:1:\"a\";i:87;s:1:\"b\";s:26:\"proyectos.subir_documentos\";s:1:\"c\";s:3:\"web\";}i:81;a:3:{s:1:\"a\";i:88;s:1:\"b\";s:29:\"proyectos.moderar_comentarios\";s:1:\"c\";s:3:\"web\";}i:82;a:3:{s:1:\"a\";i:89;s:1:\"b\";s:26:\"proyectos.ver_estadisticas\";s:1:\"c\";s:3:\"web\";}i:83;a:4:{s:1:\"a\";i:90;s:1:\"b\";s:19:\"proyectos.gestionar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:2:{i:0;i:1;i:1;i:3;}}i:84;a:4:{s:1:\"a\";i:91;s:1:\"b\";s:13:\"proyectos.ver\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:85;a:4:{s:1:\"a\";i:92;s:1:\"b\";s:15:\"proyectos.crear\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:86;a:4:{s:1:\"a\";i:93;s:1:\"b\";s:16:\"proyectos.editar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:87;a:4:{s:1:\"a\";i:94;s:1:\"b\";s:18:\"proyectos.eliminar\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:88;a:4:{s:1:\"a\";i:95;s:1:\"b\";s:24:\"proyectos.cambiar_estado\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:89;a:4:{s:1:\"a\";i:96;s:1:\"b\";s:26:\"proyectos.subir_documentos\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:90;a:4:{s:1:\"a\";i:97;s:1:\"b\";s:29:\"proyectos.moderar_comentarios\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}i:91;a:4:{s:1:\"a\";i:98;s:1:\"b\";s:26:\"proyectos.ver_estadisticas\";s:1:\"c\";s:7:\"sanctum\";s:1:\"r\";a:1:{i:0;i:1;}}}s:5:\"roles\";a:10:{i:0;a:3:{s:1:\"a\";i:1;s:1:\"b\";s:5:\"admin\";s:1:\"c\";s:7:\"sanctum\";}i:1;a:3:{s:1:\"a\";i:2;s:1:\"b\";s:21:\"usuario_institucional\";s:1:\"c\";s:7:\"sanctum\";}i:2;a:3:{s:1:\"a\";i:3;s:1:\"b\";s:15:\"usuario_externo\";s:1:\"c\";s:7:\"sanctum\";}i:3;a:3:{s:1:\"a\";i:5;s:1:\"b\";s:18:\"prueba rol editado\";s:1:\"c\";s:7:\"sanctum\";}i:4;a:3:{s:1:\"a\";i:8;s:1:\"b\";s:20:\"rol nuevo 12 editado\";s:1:\"c\";s:7:\"sanctum\";}i:5;a:3:{s:1:\"a\";i:7;s:1:\"b\";s:10:\"Rol dinami\";s:1:\"c\";s:7:\"sanctum\";}i:6;a:3:{s:1:\"a\";i:12;s:1:\"b\";s:10:\"rol prueba\";s:1:\"c\";s:7:\"sanctum\";}i:7;a:3:{s:1:\"a\";i:14;s:1:\"b\";s:16:\"Gestor de Juntas\";s:1:\"c\";s:3:\"web\";}i:8;a:3:{s:1:\"a\";i:15;s:1:\"b\";s:20:\"Gestor de Documentos\";s:1:\"c\";s:3:\"web\";}i:9;a:3:{s:1:\"a\";i:16;s:1:\"b\";s:4:\"User\";s:1:\"c\";s:3:\"web\";}}}', 1764161301);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `cache_locks`
--

DROP TABLE IF EXISTS `cache_locks`;
CREATE TABLE IF NOT EXISTS `cache_locks` (
  `key` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `owner` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `expiration` int NOT NULL,
  PRIMARY KEY (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `failed_jobs`
--

DROP TABLE IF EXISTS `failed_jobs`;
CREATE TABLE IF NOT EXISTS `failed_jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `uuid` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `connection` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `queue` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `exception` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `failed_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  UNIQUE KEY `failed_jobs_uuid_unique` (`uuid`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_barrios`
--

DROP TABLE IF EXISTS `gen_barrios`;
CREATE TABLE IF NOT EXISTS `gen_barrios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_ciudad` int NOT NULL DEFAULT '886',
  `comuna_id` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `barrios_comuna_id_foreign` (`comuna_id`),
  KEY `id_ciudad` (`id_ciudad`)
) ENGINE=InnoDB AUTO_INCREMENT=185 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_barrios`
--

INSERT INTO `gen_barrios` (`id`, `nombre`, `id_ciudad`, `comuna_id`, `created_at`, `updated_at`) VALUES
(1, 'San Carlos', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(2, 'Maracaibo', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(3, 'La Independencia', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(4, 'La Esperanza', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(5, 'Urbanización Boyacá', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(6, 'El Jardín', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(7, 'La Fortaleza', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(8, 'El Recuerdo', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(9, 'Aguablanca', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(10, 'El Prado', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(11, '20 de Julio', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(12, 'Prados de Oriente', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(13, 'Los Sauces', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(14, 'Villa del Sur', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(15, 'José Holguín Garcés', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(16, 'León XIII', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(17, 'José María Cordoba', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(18, 'San Pedro Claver', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(19, 'Los Conquistadores', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(20, 'La Gran Colombia', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(21, 'San Benito', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(22, 'Primavera', 886, 11, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(23, 'Villanueva', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(24, 'Asturias', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(25, 'Eduardo Santos', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(26, 'Alfonso Barberena A.', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(27, 'El Paraiso', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(28, 'Fenalco Kennedy', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(29, 'Nueva Floresta', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(30, 'Julio Rincón', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(31, 'Doce de Octubre', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(32, 'El Rodeo', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(33, 'Sindical', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(34, 'Bello Horizonte', 886, 12, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(35, 'Ulpiano Lloreda', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(36, 'El Vergel', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(37, 'El Poblado I', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(38, 'El Poblado II', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(39, 'Los Comuneros Segunda Etapa', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(40, 'Ricardo Balcázar', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(41, 'Omar Torrijos', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(42, 'El Diamante', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(43, 'Lleras Restrepo', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(44, 'Villa del Lago', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(45, 'Los Robles', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(46, 'Rodrigo Lara Bonilla', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(47, 'Charco Azul', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(48, 'Villablanca', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(49, 'Calipso', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(50, 'Yira Castro', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(51, 'Lleras Restrepo II Etapa', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(52, 'Marroquín III', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(53, 'Los Lagos', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(54, 'Sector Laguna del Pondaje', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(55, 'El Pondaje', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(56, 'Sector Asprosocial-Diamante', 886, 13, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(57, 'Alfonso Bonilla Aragón', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(58, 'Alirio Mora Beltrán', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(59, 'Manuela Beltrán', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(60, 'Las Orquídeas', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(61, 'José Manuel Marroquín Segunda Etapa', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(62, 'José Manuel Marroquín Primera Etapa', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(63, 'Puerta del Sol', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(64, 'Los Naranjos I', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(65, 'Promociones Populares B', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(66, 'Los Naranjos II', 886, 14, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(67, 'El Retiro', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(68, 'Comuneros I', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(69, 'Laureano Gómez', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(70, 'El Vallado', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(71, 'Ciudad Cordoba', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(72, 'Mojica', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(73, 'El Morichal', 886, 15, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(74, 'Mariano Ramos', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(75, 'República de Israel', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(76, 'Unión de Vivienda Popular', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(77, 'Antonio Nariño', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(78, 'Brisas del Limonar', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(79, 'Vendimia', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(80, 'Ciudad 2000', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(81, 'La Alborada', 886, 16, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(82, 'La Playa', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(83, 'Primero de Mayo', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(84, 'Ciudadela Comfandi', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(85, 'Ciudad Universitaria', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(86, 'Caney', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(87, 'Lili', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(88, 'Santa Anita - La Selva', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(89, 'El Ingenio', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(90, 'Mayapan - Las Vegas', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(91, 'Las Quintas de Don Simón', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(92, 'Ciudad Capri', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(93, 'La Hacienda', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(94, 'Los Portales - Nuevo Rey', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(95, 'Cañaverales - Los Samanes', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(96, 'El Limonar', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(97, 'Bosques del Limonar', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(98, 'El Gran Limonar - Cataya', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(99, 'El Gran Limonar', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(100, 'Unicentro Cali', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(101, 'Ciudadela Pasoancho', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(102, 'Prados del Limonar', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(103, 'Urbanización San Joaquin', 886, 17, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(104, 'Buenos Aires', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(105, 'Barrio Caldas', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(106, 'Los Chorros', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(107, 'Meléndez', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(108, 'Los Farallones', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(109, 'Francisco Eladio Ramirez', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(110, 'Prados del Sur', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(111, 'Horizontes', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(112, 'Mario Correa Rengifo', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(113, 'Lourdes', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(114, 'Colinas del Sur', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(115, 'Alférez Real', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(116, 'Nápoles', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(117, 'El Jordán', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(118, 'Cuarteles Napoles', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(119, 'Sector Alto de Los Chorros', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(120, 'Polvorines', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(121, 'Sector Meléndez', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(122, 'Sector Alto Jordán', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(123, 'Alto Nápoles', 886, 18, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(124, 'El Refugio', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(125, 'La Cascada', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(126, 'El Lido', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(127, 'Urbanización Tequendama', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(128, 'Barrio Eucarístico', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(129, 'San Fernando Nuevo', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(130, 'Urbanización Nueva Granada', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(131, 'Santa Isabel', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(132, 'Bellavista', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(133, 'San Fernando Viejo', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(134, 'Miraflores', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(135, '3 de Julio', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(136, 'El Cedro', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(137, 'Champagñat', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(138, 'Urbanización Colseguros', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(139, 'Los Cambulos', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(140, 'El Mortiñal', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(141, 'Urbanización Militar', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(142, 'Cuarto de Legua - Guadalupe', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(143, 'Nueva Tequendama', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(144, 'Camino Real - Joaquín Borrero Sinisterra', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(145, 'Camino Real - Los Fundadores', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(146, 'Altos de Santa Isabel - La Morelia', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(147, 'Santa Barbara', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(148, 'Tejares - Cristales', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(149, 'Unidad Residencial Santiago de Cali', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(150, 'Unidad Residencial El Coliseo', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(151, 'Cañaveralejo - Seguros Patria', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(152, 'Cañaveral', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(153, 'Pampa Linda', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(154, 'Sector Cañaveralejo Guadalupe', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(155, 'U.D. Alberto Galindo - Plaza de Toros', 886, 19, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(156, 'El Cortijo', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(157, 'Belisario Caicedo', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(158, 'Siloé', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(159, 'Lleras Camargo', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(160, 'Belén', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(161, 'Brisas de Mayo', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(162, 'Tierra Blanca', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(163, 'Pueblo Joven', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(164, 'Venezuela - Urbanización Cañaveralejo', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(165, 'La Sultana', 886, 20, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(166, 'Pízamos I', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(167, 'Pízamos II', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(168, 'Calimio Desepaz', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(169, 'El Remanso', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(170, 'Los Líderes', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(171, 'Desepaz Invicali', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(172, 'Compartir', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(173, 'Ciudad Talanga', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(174, 'Villamercedes I - Villa Luz - Las Garzas', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(175, 'Pízamos III - Las Dalias', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(176, 'Potrero Grande', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(177, 'Ciudadela del Río', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(178, 'Valle Grande', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(179, 'Planta de Tratamiento', 886, 21, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(180, 'Urbanización Ciudad Jardín', 886, 22, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(181, 'Parcelaciones Pance', 886, 22, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(182, 'Urbanización Río Lili', 886, 22, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(183, 'Ciudad Campestre', 886, 22, '2024-08-13 00:51:47', '2024-08-13 00:51:47'),
(184, 'Club Campestre', 886, 22, '2024-08-13 00:51:47', '2024-08-13 00:51:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_ciudades`
--

DROP TABLE IF EXISTS `gen_ciudades`;
CREATE TABLE IF NOT EXISTS `gen_ciudades` (
  `id_ciudad` int NOT NULL,
  `nombre_ciudad` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci DEFAULT NULL,
  `id_departamento` int NOT NULL,
  `codigo_iso` varchar(50) CHARACTER SET latin1 COLLATE latin1_swedish_ci NOT NULL,
  `codigo_ciudad` double NOT NULL,
  `id_pais` int NOT NULL DEFAULT '9',
  PRIMARY KEY (`id_ciudad`),
  KEY `id_departamento` (`id_departamento`),
  KEY `nombre_ciudad` (`nombre_ciudad`),
  KEY `codigo-iso` (`codigo_iso`) USING BTREE,
  KEY `id_pais` (`id_pais`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;

--
-- Volcado de datos para la tabla `gen_ciudades`
--

INSERT INTO `gen_ciudades` (`id_ciudad`, `nombre_ciudad`, `id_departamento`, `codigo_iso`, `codigo_ciudad`, `id_pais`) VALUES
(1, 'MEDELLIN', 1, '', 1, 9),
(2, 'ABEJORRAL', 1, '', 4, 9),
(3, 'ABRIAQUI', 1, '', 7, 9),
(4, 'ALEJANDRIA', 1, '', 10, 9),
(5, 'AMAGA', 1, '', 13, 9),
(6, 'AMALFI', 1, '', 16, 9),
(7, 'ANDES', 1, '', 19, 9),
(8, 'ANGELOPOLIS', 1, '', 22, 9),
(9, 'ANGOSTURA', 1, '', 25, 9),
(10, 'ANORI', 1, '', 28, 9),
(11, 'ANTIOQUIA', 1, '', 31, 9),
(12, 'ANZA', 1, '', 34, 9),
(13, 'APARTADO', 1, '', 35, 9),
(14, 'ARBOLETES', 1, '', 37, 9),
(15, 'ARGELIA', 1, '', 39, 9),
(16, 'ARMENIA', 1, '', 40, 9),
(17, 'BARBOSA', 1, '', 43, 9),
(18, 'BELMIRA', 1, '', 46, 9),
(19, 'BELLO', 1, '', 49, 9),
(20, 'BETANIA', 1, '', 52, 9),
(21, 'BETULIA', 1, '', 55, 9),
(22, 'BOLIVAR', 1, '', 58, 9),
(23, 'BURITICA', 1, '', 61, 9),
(24, 'BRICEÑO', 1, '', 62, 9),
(25, 'CACERES', 1, '', 64, 9),
(26, 'CAICEDO', 1, '', 67, 9),
(27, 'CALDAS', 1, '', 70, 9),
(28, 'CAMPAMENTO', 1, '', 73, 9),
(29, 'CAÑASGORDAS', 1, '', 76, 9),
(30, 'CARACOLI', 1, '', 78, 9),
(31, 'CARAMANTA', 1, '', 79, 9),
(32, 'CAREPA', 1, '', 80, 9),
(33, 'CARMEN DE VIBORAL', 1, '', 82, 9),
(34, 'CAROLINA', 1, '', 85, 9),
(35, 'CAUCASIA', 1, '', 88, 9),
(36, 'CISNEROS', 1, '', 91, 9),
(37, 'COCORNA', 1, '', 94, 9),
(38, 'CONCEPCION', 1, '', 97, 9),
(39, 'CONCORDIA', 1, '', 100, 9),
(40, 'COPACABANA', 1, '', 103, 9),
(41, 'CHIGORODO', 1, '', 106, 9),
(42, 'DABEIBA', 1, '', 109, 9),
(43, 'DON MATIAS', 1, '', 112, 9),
(44, 'EBEJICO', 1, '', 115, 9),
(45, 'EL BAGRE', 1, '', 117, 9),
(46, 'ENTRERRIOS', 1, '', 118, 9),
(47, 'ENVIGADO', 1, '', 121, 9),
(48, 'FREDONIA', 1, '', 124, 9),
(49, 'FRONTINO', 1, '', 127, 9),
(50, 'GIRALDO', 1, '', 130, 9),
(51, 'GIRARDOTA', 1, '', 133, 9),
(52, 'GOMEZ PLATA', 1, '', 136, 9),
(53, 'GRANADA', 1, '', 139, 9),
(54, 'GUADALUPE', 1, '', 140, 9),
(55, 'GUARNE', 1, '', 142, 9),
(56, 'GUATAPE', 1, '', 145, 9),
(57, 'HELICONIA', 1, '', 148, 9),
(58, 'HISPANIA', 1, '', 150, 9),
(59, 'ITAGUI', 1, '', 151, 9),
(60, 'ITUANGO', 1, '', 154, 9),
(61, 'JARDIN', 1, '', 157, 9),
(62, 'JERICO', 1, '', 160, 9),
(63, 'LA CEJA', 1, '', 163, 9),
(64, 'LA ESTRELLA', 1, '', 166, 9),
(65, 'PUERTO NARE-LA MAGDALENA', 1, '', 168, 9),
(66, 'LA UNION', 1, '', 169, 9),
(67, 'LA PINTADA', 1, '', 170, 9),
(68, 'LIBORINA', 1, '', 172, 9),
(69, 'MACEO', 1, '', 175, 9),
(70, 'MARINILLA', 1, '', 178, 9),
(71, 'MONTEBELLO', 1, '', 181, 9),
(72, 'MURINDO', 1, '', 184, 9),
(73, 'MUTATA', 1, '', 187, 9),
(74, 'NARIÑO', 1, '', 190, 9),
(75, 'NECHI', 1, '', 191, 9),
(76, 'NECOCLI', 1, '', 192, 9),
(77, 'OLAYA', 1, '', 193, 9),
(78, 'PEÑOL', 1, '', 196, 9),
(79, 'PEQUE', 1, '', 199, 9),
(80, 'PUEBLORRICO', 1, '', 202, 9),
(81, 'PUERTO BERRIO', 1, '', 205, 9),
(82, 'PUERTO TRIUNFO', 1, '', 206, 9),
(83, 'REMEDIOS', 1, '', 208, 9),
(84, 'RETIRO', 1, '', 211, 9),
(85, 'RIONEGRO', 1, '', 214, 9),
(86, 'SABANALARGA', 1, '', 217, 9),
(87, 'SABANETA', 1, '', 218, 9),
(88, 'SALGAR', 1, '', 220, 9),
(89, 'SAN ANDRES', 1, '', 223, 9),
(90, 'SAN CARLOS', 1, '', 226, 9),
(91, 'SAN FRANCISCO', 1, '', 227, 9),
(92, 'SAN JERONIMO', 1, '', 229, 9),
(93, 'SAN JOSE DE LA MONTAÑA', 1, '', 230, 9),
(94, 'SAN JUAN DE URABA', 1, '', 231, 9),
(95, 'SAN LUIS', 1, '', 232, 9),
(96, 'SAN PEDRO', 1, '', 235, 9),
(97, 'SAN PEDRO DE URABA', 1, '', 237, 9),
(98, 'SAN RAFAEL', 1, '', 238, 9),
(99, 'SAN ROQUE', 1, '', 241, 9),
(100, 'SAN VICENTE', 1, '', 244, 9),
(101, 'SANTA BARBARA', 1, '', 247, 9),
(102, 'SANTA ROSA DE OSOS', 1, '', 250, 9),
(103, 'SANTO DOMINGO', 1, '', 253, 9),
(104, 'SANTUARIO', 1, '', 256, 9),
(105, 'SEGOVIA', 1, '', 259, 9),
(106, 'SONSON', 1, '', 262, 9),
(107, 'SOPETRAN', 1, '', 265, 9),
(108, 'TAMESIS', 1, '', 268, 9),
(109, 'TARAZA', 1, '', 270, 9),
(110, 'TARSO', 1, '', 271, 9),
(111, 'TITIRIBI', 1, '', 274, 9),
(112, 'TOLEDO', 1, '', 277, 9),
(113, 'TURBO', 1, '', 280, 9),
(114, 'URAMITA', 1, '', 282, 9),
(115, 'URRAO', 1, '', 283, 9),
(116, 'VALDIVIA', 1, '', 286, 9),
(117, 'VALPARAISO', 1, '', 289, 9),
(118, 'VEGACHI', 1, '', 290, 9),
(119, 'VIGIA DEL FUERTE', 1, '', 291, 9),
(120, 'VENECIA', 1, '', 292, 9),
(121, 'YALI', 1, '', 293, 9),
(122, 'YARUMAL', 1, '', 295, 9),
(123, 'YOLOMBO', 1, '', 298, 9),
(124, 'YONDO-CASABE', 1, '', 300, 9),
(125, 'ZARAGOZA', 1, '', 301, 9),
(126, 'BARRANQUILLA', 3, '', 1, 9),
(127, 'BARANOA', 3, '', 4, 9),
(128, 'CAMPO DE LA CRUZ', 3, '', 7, 9),
(129, 'CANDELARIA', 3, '', 10, 9),
(130, 'GALAPA', 3, '', 13, 9),
(131, 'JUAN DE ACOSTA', 3, '', 16, 9),
(132, 'LURUACO', 3, '', 19, 9),
(133, 'MALAMBO', 3, '', 22, 9),
(134, 'MANATI', 3, '', 25, 9),
(135, 'PALMAR DE VARELA', 3, '', 28, 9),
(136, 'PIOJO', 3, '', 31, 9),
(137, 'POLONUEVO', 3, '', 34, 9),
(138, 'PONEDERA', 3, '', 35, 9),
(139, 'PUERTO COLOMBIA', 3, '', 37, 9),
(140, 'REPELON', 3, '', 40, 9),
(141, 'SABANAGRANDE', 3, '', 43, 9),
(142, 'SANTA LUCIA', 3, '', 47, 9),
(143, 'SANTO TOMAS', 3, '', 49, 9),
(144, 'SOLEDAD', 3, '', 52, 9),
(145, 'SUAN', 3, '', 55, 9),
(146, 'TUBARA', 3, '', 58, 9),
(147, 'USIACURI', 3, '', 61, 9),
(148, 'CARTAGENA', 5, '', 1, 9),
(149, 'ACHI', 5, '', 4, 9),
(150, 'ARENAL', 5, '', 5, 9),
(151, 'ALTOS DEL ROSARIO', 5, '', 6, 9),
(152, 'ARJONA', 5, '', 7, 9),
(153, 'ARROYO HONDO', 5, '', 9, 9),
(154, 'BARRANCO DE LOBA', 5, '', 10, 9),
(155, 'CALAMAR', 5, '', 13, 9),
(156, 'CANTAGALLO', 5, '', 14, 9),
(157, 'CICUCO', 5, '', 15, 9),
(158, 'CORDOBA', 5, '', 16, 9),
(159, 'CLEMENCIA', 5, '', 18, 9),
(160, 'EL CARMEN DE BOLIVAR', 5, '', 22, 9),
(161, 'EL GUAMO', 5, '', 25, 9),
(162, 'HATILLO DE LOBA', 5, '', 26, 9),
(163, 'EL PEÑON', 5, '', 27, 9),
(164, 'MAGANGUE', 5, '', 28, 9),
(165, 'MAHATES', 5, '', 31, 9),
(166, 'MARGARITA', 5, '', 37, 9),
(167, 'MARIA LA BAJA', 5, '', 40, 9),
(168, 'MONTECRISTO', 5, '', 41, 9),
(169, 'MOMPOS', 5, '', 43, 9),
(170, 'MORALES', 5, '', 44, 9),
(171, 'NOROSI', 5, '', 50, 9),
(172, 'PINILLOS', 5, '', 59, 9),
(173, 'REGIDOR', 5, '', 63, 9),
(174, 'RIOVIEJO', 5, '', 65, 9),
(175, 'SAN ESTANISLAO', 5, '', 70, 9),
(176, 'SAN CRISTOBAL', 5, '', 72, 9),
(177, 'SAN FERNANDO', 5, '', 73, 9),
(178, 'SAN JACINTO', 5, '', 76, 9),
(179, 'SAN JACINTO DEL CAUCA', 5, '', 78, 9),
(180, 'SAN JUAN NEPOMUCENO', 5, '', 79, 9),
(181, 'SAN MARTIN DE LOBA', 5, '', 82, 9),
(182, 'SAN PABLO', 5, '', 84, 9),
(183, 'SANTA CATALINA', 5, '', 91, 9),
(184, 'SANTA ROSA', 5, '', 94, 9),
(185, 'SANTA ROSA DEL SUR', 5, '', 95, 9),
(186, 'SIMITI', 5, '', 97, 9),
(187, 'SOPLAVIENTO', 5, '', 106, 9),
(188, 'TALAIGUA NUEVO', 5, '', 110, 9),
(189, 'TIQUISIO (PTO. RICO)', 5, '', 113, 9),
(190, 'TURBACO', 5, '', 118, 9),
(191, 'TURBANA', 5, '', 121, 9),
(192, 'VILLANUEVA', 5, '', 124, 9),
(193, 'ZAMBRANO', 5, '', 127, 9),
(194, 'TUNJA', 7, '', 1, 9),
(195, 'ALMEIDA', 7, '', 7, 9),
(196, 'AQUITANIA (PUEBLOVIEJO)', 7, '', 8, 9),
(197, 'ARCABUCO', 7, '', 10, 9),
(198, 'BELEN', 7, '', 13, 9),
(199, 'BERBEO', 7, '', 16, 9),
(200, 'BETEITIVA', 7, '', 19, 9),
(201, 'BOAVITA', 7, '', 22, 9),
(202, 'BOYACA', 7, '', 25, 9),
(203, 'BUENAVISTA', 7, '', 31, 9),
(204, 'BUSBANZA', 7, '', 34, 9),
(205, 'CAMPOHERMOSO', 7, '', 40, 9),
(206, 'CERINZA', 7, '', 43, 9),
(207, 'CIENEGA', 7, '', 46, 9),
(208, 'COMBITA', 7, '', 49, 9),
(209, 'COPER', 7, '', 52, 9),
(210, 'CORRALES', 7, '', 55, 9),
(211, 'COVARACHIA', 7, '', 58, 9),
(212, 'CUBARA', 7, '', 59, 9),
(213, 'CUCAITA', 7, '', 60, 9),
(214, 'CUITIVA', 7, '', 61, 9),
(215, 'CHINAVITA', 7, '', 64, 9),
(216, 'CHIQUINQUIRA', 7, '', 67, 9),
(217, 'CHIQUIZA', 7, '', 68, 9),
(218, 'CHISCAS', 7, '', 70, 9),
(219, 'CHITA', 7, '', 73, 9),
(220, 'CHITARAQUE', 7, '', 76, 9),
(221, 'CHIVATA', 7, '', 77, 9),
(222, 'CHIVOR', 7, '', 78, 9),
(223, 'DUITAMA', 7, '', 79, 9),
(224, 'EL COCUY', 7, '', 82, 9),
(225, 'EL ESPINO', 7, '', 85, 9),
(226, 'FIRAVITOBA', 7, '', 88, 9),
(227, 'FLORESTA', 7, '', 91, 9),
(228, 'GACHANTIVA', 7, '', 94, 9),
(229, 'GAMEZA', 7, '', 97, 9),
(230, 'GARAGOA', 7, '', 100, 9),
(231, 'GUACAMAYAS', 7, '', 103, 9),
(232, 'GUATEQUE', 7, '', 106, 9),
(233, 'GUAYATA', 7, '', 109, 9),
(234, 'GUICAN', 7, '', 112, 9),
(235, 'IZA', 7, '', 118, 9),
(236, 'JENESANO', 7, '', 121, 9),
(237, 'LABRANZAGRANDE', 7, '', 127, 9),
(238, 'LA CAPILLA', 7, '', 130, 9),
(239, 'LA UVITA', 7, '', 136, 9),
(240, 'LA VICTORIA', 7, '', 137, 9),
(241, 'VILLA DE LEIVA', 7, '', 139, 9),
(242, 'MACANAL', 7, '', 142, 9),
(243, 'MARIPI', 7, '', 148, 9),
(244, 'MIRAFLORES', 7, '', 151, 9),
(245, 'MONGUA', 7, '', 154, 9),
(246, 'MONGUI', 7, '', 157, 9),
(247, 'MONIQUIRA', 7, '', 160, 9),
(248, 'MOTAVITA', 7, '', 161, 9),
(249, 'MUZO', 7, '', 163, 9),
(250, 'NOBSA', 7, '', 166, 9),
(251, 'NUEVO COLON', 7, '', 169, 9),
(252, 'OICATA', 7, '', 173, 9),
(253, 'OTANCHE', 7, '', 176, 9),
(254, 'PACHAVITA', 7, '', 178, 9),
(255, 'PAEZ', 7, '', 179, 9),
(256, 'PAIPA', 7, '', 181, 9),
(257, 'PAJARITO', 7, '', 184, 9),
(258, 'PANQUEBA', 7, '', 187, 9),
(259, 'PAUNA', 7, '', 190, 9),
(260, 'PAYA', 7, '', 193, 9),
(261, 'PAZ DE RIO', 7, '', 199, 9),
(262, 'PESCA', 7, '', 202, 9),
(263, 'PISBA', 7, '', 205, 9),
(264, 'PUERTO BOYACA', 7, '', 214, 9),
(265, 'QUIPAMA', 7, '', 215, 9),
(266, 'RAMIRIQUI', 7, '', 217, 9),
(267, 'RAQUIRA', 7, '', 220, 9),
(268, 'RONDON', 7, '', 223, 9),
(269, 'SABOYA', 7, '', 226, 9),
(270, 'SACHICA', 7, '', 232, 9),
(271, 'SAMACA', 7, '', 235, 9),
(272, 'SAN EDUARDO', 7, '', 237, 9),
(273, 'SAN JOSE DE PARE', 7, '', 238, 9),
(274, 'SAN LUIS DE GACENO', 7, '', 241, 9),
(275, 'SAN MATEO', 7, '', 247, 9),
(276, 'SAN MIGUEL DE SEMA', 7, '', 248, 9),
(277, 'SAN PABLO DE BORBUR', 7, '', 249, 9),
(278, 'SANTANA', 7, '', 250, 9),
(279, 'SANTA MARIA', 7, '', 251, 9),
(280, 'SANTA ROSA DE VITERBO', 7, '', 253, 9),
(281, 'SANTA SOFIA', 7, '', 256, 9),
(282, 'SATIVANORTE', 7, '', 259, 9),
(283, 'SATIVASUR', 7, '', 262, 9),
(284, 'SIACHOQUE', 7, '', 265, 9),
(285, 'SOATA', 7, '', 268, 9),
(286, 'SOCOTA', 7, '', 271, 9),
(287, 'SOCHA', 7, '', 274, 9),
(288, 'SOGAMOSO', 7, '', 277, 9),
(289, 'SOMONDOCO', 7, '', 280, 9),
(290, 'SORA', 7, '', 281, 9),
(291, 'SORACA', 7, '', 282, 9),
(292, 'SOTAQUIRA', 7, '', 283, 9),
(293, 'SUSACON', 7, '', 286, 9),
(294, 'SUTAMARCHAN', 7, '', 289, 9),
(295, 'SUTATENZA', 7, '', 292, 9),
(296, 'TASCO', 7, '', 298, 9),
(297, 'TENZA', 7, '', 301, 9),
(298, 'TIBANA', 7, '', 304, 9),
(299, 'TIBASOSA', 7, '', 307, 9),
(300, 'TINJACA', 7, '', 310, 9),
(301, 'TIPACOQUE', 7, '', 311, 9),
(302, 'TOCA', 7, '', 313, 9),
(303, 'TOGUI', 7, '', 316, 9),
(304, 'TOPAGA', 7, '', 319, 9),
(305, 'TOTA', 7, '', 322, 9),
(306, 'TUNUNGUA', 7, '', 324, 9),
(307, 'TURMEQUE', 7, '', 325, 9),
(308, 'TUTA', 7, '', 328, 9),
(309, 'TUTAZA', 7, '', 331, 9),
(310, 'UMBITA', 7, '', 334, 9),
(311, 'VENTAQUEMADA', 7, '', 337, 9),
(312, 'VIRACACHA', 7, '', 340, 9),
(313, 'ZETAQUIRA', 7, '', 346, 9),
(314, 'MANIZALES', 9, '', 1, 9),
(315, 'AGUADAS', 9, '', 4, 9),
(316, 'ANSERMA', 9, '', 7, 9),
(317, 'ARANZAZU', 9, '', 13, 9),
(318, 'BELALCAZAR', 9, '', 22, 9),
(319, 'CHINCHINA', 9, '', 34, 9),
(320, 'FILADELFIA', 9, '', 37, 9),
(321, 'LA DORADA', 9, '', 49, 9),
(322, 'LA MERCED', 9, '', 52, 9),
(323, 'MANZANARES', 9, '', 55, 9),
(324, 'MARMATO', 9, '', 58, 9),
(325, 'MARQUETALIA', 9, '', 61, 9),
(326, 'MARULANDA', 9, '', 67, 9),
(327, 'NEIRA', 9, '', 76, 9),
(328, 'NORCASIA', 9, '', 78, 9),
(329, 'PACORA', 9, '', 79, 9),
(330, 'PALESTINA', 9, '', 82, 9),
(331, 'PENSILVANIA', 9, '', 85, 9),
(332, 'RIOSUCIO', 9, '', 103, 9),
(333, 'RISARALDA', 9, '', 106, 9),
(334, 'SALAMINA', 9, '', 109, 9),
(335, 'SAMANA', 9, '', 115, 9),
(336, 'SAN JOSE', 9, '', 120, 9),
(337, 'SUPIA', 9, '', 124, 9),
(338, 'VICTORIA', 9, '', 127, 9),
(339, 'VILLAMARIA', 9, '', 130, 9),
(340, 'VITERBO', 9, '', 133, 9),
(341, 'POPAYAN', 11, '', 1, 9),
(342, 'ALMAGUER', 11, '', 4, 9),
(343, 'BALBOA', 11, '', 6, 9),
(344, 'BUENOS AIRES', 11, '', 10, 9),
(345, 'CAJIBIO', 11, '', 13, 9),
(346, 'CALDONO', 11, '', 16, 9),
(347, 'CALOTO', 11, '', 19, 9),
(348, 'CORINTO', 11, '', 22, 9),
(349, 'EL TAMBO', 11, '', 25, 9),
(350, 'FLORENCIA', 11, '', 27, 9),
(351, 'GUAPI', 11, '', 28, 9),
(352, 'GUACHENE', 11, '', 29, 9),
(353, 'INZA', 11, '', 31, 9),
(354, 'JAMBALO', 11, '', 34, 9),
(355, 'LA SIERRA', 11, '', 37, 9),
(356, 'LA VEGA', 11, '', 40, 9),
(357, 'LOPEZ (MICAY)', 11, '', 43, 9),
(358, 'MERCADERES', 11, '', 46, 9),
(359, 'MIRANDA', 11, '', 49, 9),
(360, 'PADILLA', 11, '', 53, 9),
(361, 'PAEZ (BELALCAZAR)', 11, '', 55, 9),
(362, 'PATIA (EL BORDO)', 11, '', 58, 9),
(363, 'PIAMONTE', 11, '', 60, 9),
(364, 'PIENDAMO', 11, '', 61, 9),
(365, 'PUERTO TEJADA', 11, '', 64, 9),
(366, 'PURACE (COCONUCO)', 11, '', 67, 9),
(367, 'ROSAS', 11, '', 70, 9),
(368, 'SAN SEBASTIAN', 11, '', 73, 9),
(369, 'SANTANDER DE QUILICHAO', 11, '', 76, 9),
(370, 'SILVIA', 11, '', 82, 9),
(371, 'SOTARA (PAISPAMBA)', 11, '', 85, 9),
(372, 'SUCRE', 11, '', 86, 9),
(373, 'SUAREZ', 11, '', 87, 9),
(374, 'TIMBIO', 11, '', 88, 9),
(375, 'TIMBIQUI', 11, '', 91, 9),
(376, 'TORIBIO', 11, '', 94, 9),
(377, 'TOTORO', 11, '', 97, 9),
(378, 'VILLA RICA', 11, '', 98, 9),
(379, 'VALLEDUPAR', 12, '', 1, 9),
(380, 'AGUACHICA', 12, '', 75, 9),
(381, 'AGUSTIN CODAZZI', 12, '', 150, 9),
(382, 'ASTREA', 12, '', 170, 9),
(383, 'BECERRIL', 12, '', 180, 9),
(384, 'BOSCONIA', 12, '', 200, 9),
(385, 'CURUMANI', 12, '', 225, 9),
(386, 'CHIMICHAGUA', 12, '', 300, 9),
(387, 'CHIRIGUANA', 12, '', 375, 9),
(388, 'EL COPEY', 12, '', 410, 9),
(389, 'EL PASO', 12, '', 415, 9),
(390, 'GAMARRA', 12, '', 450, 9),
(391, 'GONZALEZ', 12, '', 525, 9),
(392, 'LA GLORIA', 12, '', 600, 9),
(393, 'LA JAGUA DE IBIRICO', 12, '', 608, 9),
(394, 'MANAURE BALCON DEL CESAR (MANA', 12, '', 625, 9),
(395, 'PAILITAS', 12, '', 650, 9),
(396, 'PELAYA', 12, '', 700, 9),
(397, 'PUEBLO BELLO', 12, '', 720, 9),
(398, 'RIO DE ORO', 12, '', 750, 9),
(399, 'SAN ALBERTO', 12, '', 800, 9),
(400, 'LA PAZ', 12, '', 825, 9),
(401, 'SAN DIEGO', 12, '', 850, 9),
(402, 'SAN MARTIN', 12, '', 875, 9),
(403, 'TAMALAMEQUE', 12, '', 900, 9),
(404, 'MONTERIA', 13, '', 1, 9),
(405, 'AYAPEL', 13, '', 4, 9),
(406, 'CANALETE', 13, '', 9, 9),
(407, 'CERETE', 13, '', 10, 9),
(408, 'CIENAGA DE ORO', 13, '', 13, 9),
(409, 'COTORRA (BONGO)', 13, '', 14, 9),
(410, 'CHIMA', 13, '', 16, 9),
(411, 'CHINU', 13, '', 19, 9),
(412, 'LA APARTADA (FRONTERA)', 13, '', 20, 9),
(413, 'LORICA', 13, '', 22, 9),
(414, 'LOS CORDOBAS', 13, '', 23, 9),
(415, 'MOMIL', 13, '', 24, 9),
(416, 'MONTELIBANO', 13, '', 25, 9),
(417, 'MOÑITOS', 13, '', 27, 9),
(418, 'PLANETA RICA', 13, '', 28, 9),
(419, 'PUEBLO NUEVO', 13, '', 31, 9),
(420, 'PUERTO LIBERTADOR', 13, '', 32, 9),
(421, 'PUERTO ESCONDIDO', 13, '', 33, 9),
(422, 'PURISIMA', 13, '', 34, 9),
(423, 'SAHAGUN', 13, '', 37, 9),
(424, 'SAN ANDRES DE SOTAVENTO', 13, '', 40, 9),
(425, 'SAN ANTERO', 13, '', 43, 9),
(426, 'SAN BERNARDO DEL VIENTO', 13, '', 46, 9),
(427, 'SAN JOSE DE URE', 13, '', 52, 9),
(428, 'SAN PELAYO', 13, '', 55, 9),
(429, 'TIERRALTA', 13, '', 58, 9),
(430, 'TUCHIN', 13, '', 60, 9),
(431, 'VALENCIA', 13, '', 61, 9),
(432, 'AGUA DE DIOS', 15, '', 4, 9),
(433, 'ALBAN', 15, '', 7, 9),
(434, 'ANAPOIMA', 15, '', 10, 9),
(435, 'ANOLAIMA', 15, '', 13, 9),
(436, 'ARBELAEZ', 15, '', 16, 9),
(437, 'BELTRAN', 15, '', 19, 9),
(438, 'BITUIMA', 15, '', 22, 9),
(439, 'BOJACA', 15, '', 25, 9),
(440, 'CABRERA', 15, '', 29, 9),
(441, 'CACHIPAY', 15, '', 30, 9),
(442, 'CAJICA', 15, '', 31, 9),
(443, 'CAPARRAPI', 15, '', 34, 9),
(444, 'CAQUEZA', 15, '', 37, 9),
(445, 'CARMEN DE CARUPA', 15, '', 40, 9),
(446, 'COGUA', 15, '', 43, 9),
(447, 'COTA', 15, '', 46, 9),
(448, 'CUCUNUBA', 15, '', 49, 9),
(449, 'CHAGUANI', 15, '', 52, 9),
(450, 'CHIA', 15, '', 55, 9),
(451, 'CHIPAQUE', 15, '', 58, 9),
(452, 'CHOACHI', 15, '', 61, 9),
(453, 'CHOCONTA', 15, '', 64, 9),
(454, 'EL COLEGIO', 15, '', 67, 9),
(455, 'EL ROSAL', 15, '', 72, 9),
(456, 'FACATATIVA', 15, '', 76, 9),
(457, 'FOMEQUE', 15, '', 79, 9),
(458, 'FOSCA', 15, '', 85, 9),
(459, 'FUNZA', 15, '', 88, 9),
(460, 'FUQUENE', 15, '', 91, 9),
(461, 'FUSAGASUGA', 15, '', 94, 9),
(462, 'GACHALA', 15, '', 97, 9),
(463, 'GACHANCIPA', 15, '', 100, 9),
(464, 'GACHETA', 15, '', 103, 9),
(465, 'GAMA', 15, '', 106, 9),
(466, 'GIRARDOT', 15, '', 109, 9),
(467, 'GUACHETA', 15, '', 112, 9),
(468, 'GUADUAS', 15, '', 115, 9),
(469, 'GUASCA', 15, '', 118, 9),
(470, 'GUATAQUI', 15, '', 121, 9),
(471, 'GUATAVITA', 15, '', 124, 9),
(472, 'GUAYABAL DE SIQUIMA', 15, '', 127, 9),
(473, 'GUAYABETAL', 15, '', 128, 9),
(474, 'GUTIERREZ', 15, '', 130, 9),
(475, 'JERUSALEN', 15, '', 133, 9),
(476, 'JUNIN', 15, '', 136, 9),
(477, 'LA CALERA', 15, '', 139, 9),
(478, 'LA MESA', 15, '', 142, 9),
(479, 'LA PALMA', 15, '', 145, 9),
(480, 'LA PEÑA', 15, '', 148, 9),
(481, 'LENGUAZAQUE', 15, '', 154, 9),
(482, 'MACHETA', 15, '', 157, 9),
(483, 'MADRID', 15, '', 160, 9),
(484, 'MANTA', 15, '', 163, 9),
(485, 'MEDINA', 15, '', 166, 9),
(486, 'MOSQUERA', 15, '', 169, 9),
(487, 'NEMOCON', 15, '', 175, 9),
(488, 'NILO', 15, '', 178, 9),
(489, 'NIMAIMA', 15, '', 181, 9),
(490, 'NOCAIMA', 15, '', 184, 9),
(491, 'PACHO', 15, '', 190, 9),
(492, 'PAIME', 15, '', 193, 9),
(493, 'PANDI', 15, '', 196, 9),
(494, 'PARATEBUENO (LA NAGUAYA)', 15, '', 198, 9),
(495, 'PASCA', 15, '', 199, 9),
(496, 'PUERTO SALGAR', 15, '', 202, 9),
(497, 'PULI', 15, '', 205, 9),
(498, 'QUEBRADANEGRA', 15, '', 208, 9),
(499, 'QUETAME', 15, '', 211, 9),
(500, 'QUIPILE', 15, '', 214, 9),
(501, 'APULO', 15, '', 217, 9),
(502, 'RICAURTE', 15, '', 218, 9),
(503, 'SAN ANTONIO DEL TEQUENDAMA', 15, '', 220, 9),
(504, 'SAN BERNARDO', 15, '', 223, 9),
(505, 'SAN CAYETANO', 15, '', 226, 9),
(506, 'SAN JUAN DE RIOSECO', 15, '', 232, 9),
(507, 'SASAIMA', 15, '', 235, 9),
(508, 'SESQUILE', 15, '', 238, 9),
(509, 'SIBATE', 15, '', 239, 9),
(510, 'SILVANIA', 15, '', 241, 9),
(511, 'SIMIJACA', 15, '', 244, 9),
(512, 'SOACHA', 15, '', 247, 9),
(513, 'SOPO', 15, '', 250, 9),
(514, 'SUBACHOQUE', 15, '', 256, 9),
(515, 'SUESCA', 15, '', 259, 9),
(516, 'SUPATA', 15, '', 262, 9),
(517, 'SUSA', 15, '', 265, 9),
(518, 'SUTATAUSA', 15, '', 268, 9),
(519, 'TABIO', 15, '', 271, 9),
(520, 'TAUSA', 15, '', 274, 9),
(521, 'TENA', 15, '', 277, 9),
(522, 'TENJO', 15, '', 280, 9),
(523, 'TIBACUY', 15, '', 283, 9),
(524, 'TIBIRITA', 15, '', 286, 9),
(525, 'TOCAIMA', 15, '', 289, 9),
(526, 'TOCANCIPA', 15, '', 292, 9),
(527, 'TOPAIPI', 15, '', 295, 9),
(528, 'UBALA', 15, '', 298, 9),
(529, 'UBAQUE', 15, '', 301, 9),
(530, 'UBATE', 15, '', 304, 9),
(531, 'UNE', 15, '', 307, 9),
(532, 'UTICA', 15, '', 316, 9),
(533, 'VERGARA', 15, '', 319, 9),
(534, 'VIANI', 15, '', 322, 9),
(535, 'VILLAGOMEZ', 15, '', 323, 9),
(536, 'VILLAPINZON', 15, '', 325, 9),
(537, 'VILLETA', 15, '', 328, 9),
(538, 'VIOTA', 15, '', 331, 9),
(539, 'YACOPI', 15, '', 334, 9),
(540, 'ZIPACON', 15, '', 337, 9),
(541, 'ZIPAQUIRA', 15, '', 340, 9),
(542, 'BOGOTA. D.C.', 16, '', 1, 9),
(543, 'QUIBDO', 17, '', 1, 9),
(544, 'ATRATO (YUTO)', 17, '', 2, 9),
(545, 'ACANDI', 17, '', 4, 9),
(546, 'ALTO BAUDO (PIE DE PATO)', 17, '', 6, 9),
(547, 'BAGADO', 17, '', 7, 9),
(548, 'BAHIA SOLANO (MUTIS)', 17, '', 8, 9),
(549, 'BAJO BAUDO (PIZARRO)', 17, '', 10, 9),
(550, 'BOJAYA (BELLAVISTA)', 17, '', 11, 9),
(551, 'MEDIO ATRATO (BETE)', 17, '', 12, 9),
(552, 'CONDOTO', 17, '', 13, 9),
(553, 'CERTEGUI', 17, '', 14, 9),
(554, 'CARMEN DEL DARIEN', 17, '', 15, 9),
(555, 'EL CARMEN', 17, '', 16, 9),
(556, 'EL CANTON DEL SAN PABLO (MAN.', 17, '', 17, 9),
(557, 'ISTMINA', 17, '', 19, 9),
(558, 'JURADO', 17, '', 22, 9),
(559, 'LLORO', 17, '', 25, 9),
(560, 'MEDIO BAUDO (PUERTO MELUK)', 17, '', 26, 9),
(561, 'MEDIO SAN JUAN', 17, '', 27, 9),
(562, 'NOVITA', 17, '', 28, 9),
(563, 'NUQUI', 17, '', 31, 9),
(564, 'RIO IRO', 17, '', 32, 9),
(565, 'RIO QUITO (PAIMADO)', 17, '', 35, 9),
(566, 'SAN JOSE DEL PALMAR', 17, '', 37, 9),
(567, 'EL LITORAL DEL SAN JUAN', 17, '', 38, 9),
(568, 'SIPI', 17, '', 40, 9),
(569, 'TADO', 17, '', 43, 9),
(570, 'UNGUIA', 17, '', 48, 9),
(571, 'UNION PANAMERICANA (LAS ANIMAS', 17, '', 60, 9),
(572, 'NEIVA', 19, '', 1, 9),
(573, 'ACEVEDO', 19, '', 4, 9),
(574, 'AGRADO', 19, '', 7, 9),
(575, 'AIPE', 19, '', 10, 9),
(576, 'ALGECIRAS', 19, '', 13, 9),
(577, 'ALTAMIRA', 19, '', 16, 9),
(578, 'BARAYA', 19, '', 19, 9),
(579, 'CAMPOALEGRE', 19, '', 22, 9),
(580, 'TESALIA (CARNICERIAS)', 19, '', 25, 9),
(581, 'COLOMBIA', 19, '', 28, 9),
(582, 'ELIAS', 19, '', 31, 9),
(583, 'GARZON', 19, '', 34, 9),
(584, 'GIGANTE', 19, '', 37, 9),
(585, 'HOBO', 19, '', 43, 9),
(586, 'ISNOS', 19, '', 44, 9),
(587, 'IQUIRA', 19, '', 46, 9),
(588, 'LA ARGENTINA (PLATA VIEJA)', 19, '', 47, 9),
(589, 'LA PLATA', 19, '', 49, 9),
(590, 'NATAGA', 19, '', 50, 9),
(591, 'OPORAPA', 19, '', 51, 9),
(592, 'PAICOL', 19, '', 52, 9),
(593, 'PALERMO', 19, '', 55, 9),
(594, 'PITAL', 19, '', 58, 9),
(595, 'PITALITO', 19, '', 61, 9),
(596, 'RIVERA', 19, '', 64, 9),
(597, 'SALADOBLANCO', 19, '', 67, 9),
(598, 'SAN AGUSTIN', 19, '', 70, 9),
(599, 'SUAZA', 19, '', 76, 9),
(600, 'TARQUI', 19, '', 79, 9),
(601, 'TELLO', 19, '', 82, 9),
(602, 'TERUEL', 19, '', 85, 9),
(603, 'TIMANA', 19, '', 88, 9),
(604, 'VILLAVIEJA', 19, '', 91, 9),
(605, 'YAGUARA', 19, '', 94, 9),
(606, 'SANTA MARTA', 21, '', 1, 9),
(607, 'ALGARROBO', 21, '', 8, 9),
(608, 'ARACATACA', 21, '', 10, 9),
(609, 'ARIGUANI (EL DIFICIL)', 21, '', 12, 9),
(610, 'CERRO DE SAN ANTONIO', 21, '', 13, 9),
(611, 'CHIVOLO', 21, '', 15, 9),
(612, 'CIENAGA', 21, '', 16, 9),
(613, 'EL BANCO', 21, '', 25, 9),
(614, 'EL PIÑON', 21, '', 28, 9),
(615, 'EL RETEN', 21, '', 30, 9),
(616, 'FUNDACION', 21, '', 31, 9),
(617, 'GUAMAL', 21, '', 40, 9),
(618, 'NUEVA GRANADA', 21, '', 42, 9),
(619, 'PEDRAZA', 21, '', 46, 9),
(620, 'PIJIÑO DEL CARMEN', 21, '', 48, 9),
(621, 'PIVIJAY', 21, '', 49, 9),
(622, 'PLATO', 21, '', 52, 9),
(623, 'PUEBLOVIEJO', 21, '', 55, 9),
(624, 'REMOLINO', 21, '', 58, 9),
(625, 'SABANAS DE SAN ANGEL', 21, '', 60, 9),
(626, 'SAN SEBASTIAN DE BUENAVISTA', 21, '', 70, 9),
(627, 'SAN ZENON', 21, '', 73, 9),
(628, 'SANTA ANA', 21, '', 76, 9),
(629, 'SANTA BARBARA DE PINTO', 21, '', 78, 9),
(630, 'SITIONUEVO', 21, '', 79, 9),
(631, 'TENERIFE', 21, '', 85, 9),
(632, 'ZAPAYAN', 21, '', 90, 9),
(633, 'ZONA BANANERA (SEVILLA)', 21, '', 95, 9),
(634, 'PASTO', 23, '', 1, 9),
(635, 'ALBAN (SAN JOSE)', 23, '', 4, 9),
(636, 'ALDANA', 23, '', 7, 9),
(637, 'ANCUYA', 23, '', 10, 9),
(638, 'ARBOLEDA (BERRUECOS)', 23, '', 13, 9),
(639, 'BARBACOAS', 23, '', 16, 9),
(640, 'BUESACO', 23, '', 19, 9),
(641, 'COLON (GENOVA)', 23, '', 22, 9),
(642, 'CONSACA', 23, '', 25, 9),
(643, 'CONTADERO', 23, '', 28, 9),
(644, 'CUASPUD (CARLOSAMA)', 23, '', 34, 9),
(645, 'CUMBAL', 23, '', 37, 9),
(646, 'CHACHAGUI', 23, '', 38, 9),
(647, 'CUMBITARA', 23, '', 39, 9),
(648, 'EL ROSARIO', 23, '', 40, 9),
(649, 'EL CHARCO', 23, '', 41, 9),
(650, 'EL TABLON', 23, '', 43, 9),
(651, 'EL PEÑOL', 23, '', 44, 9),
(652, 'FRANCISCO PIZARRO (SALAHONDA)', 23, '', 47, 9),
(653, 'FUNES', 23, '', 49, 9),
(654, 'GUACHUCAL', 23, '', 52, 9),
(655, 'GUAITARILLA', 23, '', 55, 9),
(656, 'GUALMATAN', 23, '', 58, 9),
(657, 'ILES', 23, '', 61, 9),
(658, 'IMUES', 23, '', 64, 9),
(659, 'IPIALES', 23, '', 67, 9),
(660, 'LA CRUZ', 23, '', 73, 9),
(661, 'LA FLORIDA', 23, '', 76, 9),
(662, 'LA LLANADA', 23, '', 77, 9),
(663, 'LA TOLA', 23, '', 78, 9),
(664, 'LEIVA', 23, '', 80, 9),
(665, 'LINARES', 23, '', 82, 9),
(666, 'LOS ANDES (SOTOMAYOR)', 23, '', 85, 9),
(667, 'MAGUI (PAYAN)', 23, '', 88, 9),
(668, 'MALLAMA (PIEDRANCHA)', 23, '', 91, 9),
(669, 'OLAYA HERRERA', 23, '', 95, 9),
(670, 'OSPINA', 23, '', 97, 9),
(671, 'POLICARPA', 23, '', 98, 9),
(672, 'POTOSI', 23, '', 100, 9),
(673, 'PROVIDENCIA', 23, '', 101, 9),
(674, 'PUERRES', 23, '', 103, 9),
(675, 'PUPIALES', 23, '', 106, 9),
(676, 'ROBERTO PAYAN (SAN JOSE)', 23, '', 112, 9),
(677, 'SAMANIEGO', 23, '', 115, 9),
(678, 'SANDONA', 23, '', 118, 9),
(679, 'SAN LORENZO', 23, '', 121, 9),
(680, 'SAN PEDRO DE CARTAGO', 23, '', 123, 9),
(681, 'SANTA BARBARA (ISCUANDE)', 23, '', 125, 9),
(682, 'SANTACRUZ (GUACHAVES)', 23, '', 127, 9),
(683, 'SAPUYES', 23, '', 130, 9),
(684, 'TAMINANGO', 23, '', 133, 9),
(685, 'TANGUA', 23, '', 136, 9),
(686, 'TUMACO', 23, '', 139, 9),
(687, 'TUQUERRES', 23, '', 142, 9),
(688, 'YACUANQUER', 23, '', 145, 9),
(689, 'PEREIRA', 24, '', 1, 9),
(690, 'APIA', 24, '', 8, 9),
(691, 'BELEN DE UMBRIA', 24, '', 21, 9),
(692, 'DOSQUEBRADAS', 24, '', 25, 9),
(693, 'GUATICA', 24, '', 29, 9),
(694, 'LA CELIA', 24, '', 38, 9),
(695, 'LA VIRGINIA', 24, '', 46, 9),
(696, 'MARSELLA', 24, '', 54, 9),
(697, 'MISTRATO', 24, '', 62, 9),
(698, 'PUEBLO RICO', 24, '', 70, 9),
(699, 'QUINCHIA', 24, '', 78, 9),
(700, 'SANTA ROSA DE CABAL', 24, '', 86, 9),
(701, 'CUCUTA', 25, '', 1, 9),
(702, 'ABREGO', 25, '', 4, 9),
(703, 'ARBOLEDAS', 25, '', 7, 9),
(704, 'BOCHALEMA', 25, '', 10, 9),
(705, 'BUCARASICA', 25, '', 13, 9),
(706, 'CACOTA', 25, '', 16, 9),
(707, 'CACHIRA', 25, '', 19, 9),
(708, 'CONVENCION', 25, '', 22, 9),
(709, 'CUCUTILLA', 25, '', 25, 9),
(710, 'CHINACOTA', 25, '', 28, 9),
(711, 'CHITAGA', 25, '', 31, 9),
(712, 'DURANIA', 25, '', 34, 9),
(713, 'EL TARRA', 25, '', 36, 9),
(714, 'EL ZULIA', 25, '', 38, 9),
(715, 'GRAMALOTE', 25, '', 40, 9),
(716, 'HACARI', 25, '', 43, 9),
(717, 'HERRAN', 25, '', 46, 9),
(718, 'LABATECA', 25, '', 49, 9),
(719, 'LA ESPERANZA', 25, '', 51, 9),
(720, 'LA PLAYA', 25, '', 52, 9),
(721, 'LOS PATIOS', 25, '', 54, 9),
(722, 'LOURDES', 25, '', 55, 9),
(723, 'MUTISCUA', 25, '', 58, 9),
(724, 'OCAÑA', 25, '', 61, 9),
(725, 'PAMPLONA', 25, '', 64, 9),
(726, 'PAMPLONITA', 25, '', 67, 9),
(727, 'PUERTO SANTANDER', 25, '', 69, 9),
(728, 'RAGONVALIA', 25, '', 70, 9),
(729, 'SALAZAR', 25, '', 73, 9),
(730, 'SAN CALIXTO', 25, '', 76, 9),
(731, 'SANTIAGO', 25, '', 82, 9),
(732, 'SARDINATA', 25, '', 85, 9),
(733, 'SILOS', 25, '', 88, 9),
(734, 'TEORAMA', 25, '', 91, 9),
(735, 'TIBU', 25, '', 93, 9),
(736, 'VILLA CARO', 25, '', 97, 9),
(737, 'VILLA DEL ROSARIO', 25, '', 100, 9),
(738, 'CALARCA', 26, '', 10, 9),
(739, 'CIRCASIA', 26, '', 20, 9),
(740, 'FILANDIA', 26, '', 30, 9),
(741, 'GENOVA', 26, '', 40, 9),
(742, 'LA TEBAIDA', 26, '', 50, 9),
(743, 'MONTENEGRO', 26, '', 60, 9),
(744, 'PIJAO', 26, '', 70, 9),
(745, 'QUIMBAYA', 26, '', 80, 9),
(746, 'SALENTO', 26, '', 90, 9),
(747, 'BUCARAMANGA', 27, '', 1, 9),
(748, 'AGUADA', 27, '', 4, 9),
(749, 'ALBANIA', 27, '', 7, 9),
(750, 'ARATOCA', 27, '', 10, 9),
(751, 'BARICHARA', 27, '', 16, 9),
(752, 'BARRANCABERMEJA', 27, '', 19, 9),
(753, 'CALIFORNIA', 27, '', 31, 9),
(754, 'CAPITANEJO', 27, '', 34, 9),
(755, 'CARCASI', 27, '', 37, 9),
(756, 'CEPITA', 27, '', 40, 9),
(757, 'CERRITO', 27, '', 43, 9),
(758, 'CIMITARRA', 27, '', 45, 9),
(759, 'CONFINES', 27, '', 49, 9),
(760, 'CONTRATACION', 27, '', 52, 9),
(761, 'COROMORO', 27, '', 55, 9),
(762, 'CURITI', 27, '', 58, 9),
(763, 'CHARALA', 27, '', 61, 9),
(764, 'CHARTA', 27, '', 64, 9),
(765, 'CHIPATA', 27, '', 70, 9),
(766, 'EL GUACAMAYO', 27, '', 73, 9),
(767, 'EL PLAYON', 27, '', 74, 9),
(768, 'ENCINO', 27, '', 76, 9),
(769, 'ENCISO', 27, '', 79, 9),
(770, 'FLORIAN', 27, '', 80, 9),
(771, 'FLORIDABLANCA', 27, '', 82, 9),
(772, 'GALAN', 27, '', 85, 9),
(773, 'GAMBITA', 27, '', 88, 9),
(774, 'GIRON', 27, '', 91, 9),
(775, 'GUACA', 27, '', 94, 9),
(776, 'GUAPOTA', 27, '', 100, 9),
(777, 'GUAVATA', 27, '', 103, 9),
(778, 'GUEPSA', 27, '', 106, 9),
(779, 'HATO', 27, '', 109, 9),
(780, 'JESUS MARIA', 27, '', 112, 9),
(781, 'JORDAN', 27, '', 115, 9),
(782, 'LA BELLEZA', 27, '', 119, 9),
(783, 'LANDAZURI', 27, '', 120, 9),
(784, 'LEBRIJA', 27, '', 121, 9),
(785, 'LOS SANTOS', 27, '', 124, 9),
(786, 'MACARAVITA', 27, '', 127, 9),
(787, 'MALAGA', 27, '', 130, 9),
(788, 'MATANZA', 27, '', 133, 9),
(789, 'MOGOTES', 27, '', 136, 9),
(790, 'MOLAGAVITA', 27, '', 139, 9),
(791, 'OCAMONTE', 27, '', 142, 9),
(792, 'OIBA', 27, '', 145, 9),
(793, 'ONZAGA', 27, '', 148, 9),
(794, 'PALMAR', 27, '', 151, 9),
(795, 'PALMAS DEL SOCORRO', 27, '', 154, 9),
(796, 'PARAMO', 27, '', 157, 9),
(797, 'PIEDECUESTA', 27, '', 160, 9),
(798, 'PINCHOTE', 27, '', 163, 9),
(799, 'PUENTE NACIONAL', 27, '', 166, 9),
(800, 'PUERTO PARRA', 27, '', 167, 9),
(801, 'PUERTO WILCHES', 27, '', 169, 9),
(802, 'SABANA DE TORRES', 27, '', 174, 9),
(803, 'SAN BENITO', 27, '', 178, 9),
(804, 'SAN GIL', 27, '', 181, 9),
(805, 'SAN JOAQUIN', 27, '', 184, 9),
(806, 'SAN JOSE DE MIRANDA', 27, '', 187, 9),
(807, 'SAN MIGUEL', 27, '', 190, 9),
(808, 'SAN VICENTE DE CHUCURI', 27, '', 193, 9),
(809, 'SANTA HELENA DEL OPON', 27, '', 194, 9),
(810, 'SIMACOTA', 27, '', 196, 9),
(811, 'SOCORRO', 27, '', 199, 9),
(812, 'SUAITA', 27, '', 202, 9),
(813, 'SURATA', 27, '', 208, 9),
(814, 'TONA', 27, '', 211, 9),
(815, 'VALLE DE SAN JOSE', 27, '', 217, 9),
(816, 'VETAS', 27, '', 219, 9),
(817, 'VELEZ', 27, '', 220, 9),
(818, 'ZAPATOCA', 27, '', 223, 9),
(819, 'SINCELEJO', 28, '', 1, 9),
(820, 'CAIMITO', 28, '', 20, 9),
(821, 'COLOSO (RICAURTE)', 28, '', 30, 9),
(822, 'COROZAL', 28, '', 40, 9),
(823, 'COVEÑAS', 28, '', 41, 9),
(824, 'EL ROBLE', 28, '', 42, 9),
(825, 'CHALAN', 28, '', 45, 9),
(826, 'GALERAS (NUEVA GRANADA)', 28, '', 48, 9),
(827, 'GUARANDA', 28, '', 49, 9),
(828, 'LOS PALMITOS', 28, '', 55, 9),
(829, 'MAJAGUAL', 28, '', 60, 9),
(830, 'MORROA', 28, '', 80, 9),
(831, 'OVEJAS', 28, '', 100, 9),
(832, 'PALMITO', 28, '', 120, 9),
(833, 'SAMPUES', 28, '', 160, 9),
(834, 'SAN BENITO ABAD', 28, '', 180, 9),
(835, 'SAN JUAN DE BETULIA (BETULIA)', 28, '', 190, 9),
(836, 'SAN MARCOS', 28, '', 200, 9),
(837, 'SAN ONOFRE', 28, '', 220, 9),
(838, 'SINCE', 28, '', 260, 9),
(839, 'TOLU', 28, '', 300, 9),
(840, 'TOLUVIEJO', 28, '', 320, 9),
(841, 'IBAGUE', 29, '', 1, 9),
(842, 'ALPUJARRA', 29, '', 4, 9),
(843, 'ALVARADO', 29, '', 7, 9),
(844, 'AMBALEMA', 29, '', 10, 9),
(845, 'ANZOATEGUI', 29, '', 13, 9),
(846, 'ARMERO (GUAYABAL)', 29, '', 16, 9),
(847, 'ATACO', 29, '', 19, 9),
(848, 'CAJAMARCA', 29, '', 22, 9),
(849, 'CARMEN DE APICALA', 29, '', 25, 9),
(850, 'CASABIANCA', 29, '', 28, 9),
(851, 'COELLO', 29, '', 31, 9),
(852, 'COYAIMA', 29, '', 34, 9),
(853, 'CUNDAY', 29, '', 37, 9),
(854, 'CHAPARRAL', 29, '', 40, 9),
(855, 'DOLORES', 29, '', 43, 9),
(856, 'ESPINAL', 29, '', 46, 9),
(857, 'FALAN', 29, '', 49, 9),
(858, 'FLANDES', 29, '', 52, 9),
(859, 'FRESNO', 29, '', 55, 9),
(860, 'GUAMO', 29, '', 58, 9),
(861, 'HERVEO', 29, '', 61, 9),
(862, 'HONDA', 29, '', 64, 9),
(863, 'ICONONZO', 29, '', 67, 9),
(864, 'LERIDA', 29, '', 70, 9),
(865, 'LIBANO', 29, '', 73, 9),
(866, 'MARIQUITA', 29, '', 76, 9),
(867, 'MELGAR', 29, '', 79, 9),
(868, 'MURILLO', 29, '', 80, 9),
(869, 'NATAGAIMA', 29, '', 82, 9),
(870, 'ORTEGA', 29, '', 85, 9),
(871, 'PALOCABILDO', 29, '', 87, 9),
(872, 'PIEDRAS', 29, '', 88, 9),
(873, 'PLANADAS', 29, '', 89, 9),
(874, 'PRADO', 29, '', 91, 9),
(875, 'PURIFICACION', 29, '', 94, 9),
(876, 'RIOBLANCO', 29, '', 97, 9),
(877, 'RONCESVALLES', 29, '', 100, 9),
(878, 'ROVIRA', 29, '', 103, 9),
(879, 'SALDAÑA', 29, '', 105, 9),
(880, 'SAN ANTONIO', 29, '', 106, 9),
(881, 'SANTA ISABEL', 29, '', 112, 9),
(882, 'VALLE DE SAN JUAN', 29, '', 118, 9),
(883, 'VENADILLO', 29, '', 121, 9),
(884, 'VILLAHERMOSA', 29, '', 124, 9),
(885, 'VILLARRICA', 29, '', 127, 9),
(886, 'CALI', 31, 'calicomunas.kmz', 1, 9),
(887, 'ALCALA', 31, '', 4, 9),
(888, 'ANDALUCIA', 31, '', 7, 9),
(889, 'ANSERMANUEVO', 31, '', 10, 9),
(890, 'BUENAVENTURA', 31, 'buenaventura.kmz', 19, 9),
(891, 'BUGA', 31, '', 22, 9),
(892, 'BUGALAGRANDE', 31, '', 25, 9),
(893, 'CAICEDONIA', 31, '', 28, 9),
(894, 'CARTAGO', 31, '', 34, 9),
(895, 'DAGUA', 31, '', 37, 9),
(896, 'CALIMA (DARIEN)', 31, '', 40, 9),
(897, 'EL AGUILA', 31, '', 43, 9),
(898, 'EL CAIRO', 31, '', 46, 9),
(899, 'EL CERRITO', 31, '', 49, 9),
(900, 'EL DOVIO', 31, '', 52, 9),
(901, 'FLORIDA', 31, '', 55, 9),
(902, 'GINEBRA', 31, '', 58, 9),
(903, 'GUACARI', 31, '', 61, 9),
(904, 'JAMUNDI', 31, '', 64, 9),
(905, 'LA CUMBRE', 31, '', 67, 9),
(906, 'OBANDO', 31, '', 76, 9),
(907, 'PALMIRA', 31, '', 79, 9),
(908, 'PRADERA', 31, '', 82, 9),
(909, 'RESTREPO', 31, '', 85, 9),
(910, 'RIOFRIO', 31, '', 88, 9),
(911, 'ROLDANILLO', 31, '', 91, 9),
(912, 'SEVILLA', 31, '', 97, 9),
(913, 'TORO', 31, '', 100, 9),
(914, 'TRUJILLO', 31, '', 103, 9),
(915, 'TULUA', 31, '', 106, 9),
(916, 'ULLOA', 31, '', 109, 9),
(917, 'VERSALLES', 31, '', 112, 9),
(918, 'VIJES', 31, '', 115, 9),
(919, 'YOTOCO', 31, '', 118, 9),
(920, 'YUMBO', 31, '', 121, 9),
(921, 'ZARZAL', 31, '', 124, 9),
(922, 'ARAUCA', 40, '', 1, 9),
(923, 'TAME', 40, '', 5, 9),
(924, 'ARAUQUITA', 40, '', 10, 9),
(925, 'CRAVO NORTE', 40, '', 15, 9),
(926, 'FORTUL', 40, '', 17, 9),
(927, 'PUERTO RONDON', 40, '', 20, 9),
(928, 'SARAVENA', 40, '', 25, 9),
(929, 'CARTAGENA DEL CHAIRA', 44, '', 3, 9),
(930, 'BELEN DE LOS ANDAQUIES', 44, '', 4, 9),
(931, 'EL DONCELLO', 44, '', 5, 9),
(932, 'EL PAUJIL', 44, '', 6, 9),
(933, 'LA MONTAÑITA', 44, '', 7, 9),
(934, 'PUERTO RICO', 44, '', 9, 9),
(935, 'SAN VICENTE DEL CAGUAN', 44, '', 10, 9),
(936, 'CURILLO', 44, '', 12, 9),
(937, 'MILAN', 44, '', 16, 9),
(938, 'MORELIA', 44, '', 17, 9),
(939, 'SAN JOSE DEL FRAGUA', 44, '', 20, 9),
(940, 'SOLANO', 44, '', 22, 9),
(941, 'SOLITA', 44, '', 24, 9),
(942, 'YOPAL', 46, '', 1, 9),
(943, 'AGUAZUL', 46, '', 40, 9),
(944, 'CHAMEZA', 46, '', 120, 9),
(945, 'HATO COROZAL', 46, '', 320, 9),
(946, 'LA SALINA', 46, '', 480, 9),
(947, 'MANI', 46, '', 520, 9),
(948, 'MONTERREY', 46, '', 540, 9),
(949, 'NUNCHIA', 46, '', 560, 9),
(950, 'OROCUE', 46, '', 640, 9),
(951, 'PAZ DE ARIPORO (MORENO)', 46, '', 680, 9),
(952, 'PORE', 46, '', 700, 9),
(953, 'RECETOR', 46, '', 760, 9),
(954, 'SACAMA', 46, '', 815, 9),
(955, 'SAN LUIS DE PALENQUE', 46, '', 830, 9),
(956, 'TAMARA', 46, '', 840, 9),
(957, 'TAURAMENA', 46, '', 850, 9),
(958, 'TRINIDAD', 46, '', 865, 9),
(959, 'RIOHACHA', 48, '', 1, 9),
(960, 'BARRANCAS', 48, '', 4, 9),
(961, 'DIBULLA', 48, '', 5, 9),
(962, 'EL MOLINO', 48, '', 6, 9),
(963, 'FONSECA', 48, '', 7, 9),
(964, 'DISTRACCION', 48, '', 8, 9),
(965, 'HATONUEVO', 48, '', 9, 9),
(966, 'MAICAO', 48, '', 10, 9),
(967, 'MANAURE', 48, '', 11, 9),
(968, 'LA JAGUA DEL PILAR', 48, '', 12, 9),
(969, 'SAN JUAN DEL CESAR', 48, '', 13, 9),
(970, 'URIBIA', 48, '', 16, 9),
(971, 'URUMITA', 48, '', 18, 9),
(972, 'INIRIDA', 50, '', 1, 9),
(973, 'MAPIRIPANA', 50, '', 50, 9),
(974, 'BARRANCO MINAS', 50, '', 70, 9),
(975, 'CACAHUAL', 50, '', 73, 9),
(976, 'LA GUADALUPE', 50, '', 78, 9),
(977, 'MORICHAL (MORICHAL NUEVO)', 50, '', 83, 9),
(978, 'PANA PANA (CAMPO ALEGRE)', 50, '', 87, 9),
(979, 'SAN FELIPE', 50, '', 92, 9),
(980, 'VILLAVICENCIO', 52, '', 1, 9),
(981, 'ACACIAS', 52, '', 5, 9),
(982, 'BARRANCA DE UPIA', 52, '', 6, 9),
(983, 'CABUYARO', 52, '', 8, 9),
(984, 'CASTILLA LA NUEVA', 52, '', 10, 9),
(985, 'CUBARRAL', 52, '', 15, 9),
(986, 'CUMARAL', 52, '', 20, 9),
(987, 'EL CALVARIO', 52, '', 25, 9),
(988, 'EL CASTILLO', 52, '', 27, 9),
(989, 'EL DORADO', 52, '', 28, 9),
(990, 'FUENTE DE ORO', 52, '', 30, 9),
(991, 'LA MACARENA', 52, '', 41, 9),
(992, 'LEJANIAS', 52, '', 42, 9),
(993, 'PUERTO GAITAN', 52, '', 43, 9),
(994, 'MESETAS', 52, '', 44, 9),
(995, 'PUERTO LOPEZ', 52, '', 45, 9),
(996, 'MAPIRIPAN', 52, '', 46, 9),
(997, 'PUERTO CONCORDIA', 52, '', 47, 9),
(998, 'PUERTO LLERAS', 52, '', 48, 9),
(999, 'SAN CARLOS DE GUAROA', 52, '', 55, 9),
(1000, 'SAN JUAN DE ARAMA', 52, '', 58, 9),
(1001, 'SAN JUANITO', 52, '', 59, 9),
(1002, 'SAN MARTIN DE LOS LLANOS', 52, '', 60, 9),
(1003, 'URIBE', 52, '', 74, 9),
(1004, 'VISTA HERMOSA', 52, '', 80, 9),
(1005, 'SAN JOSE DEL GUAVIARE', 54, '', 1, 9),
(1006, 'EL RETORNO', 54, '', 7, 9),
(1007, 'LETICIA', 60, '', 1, 9),
(1008, 'PUERTO NARIÑO', 60, '', 7, 9),
(1009, 'EL ENCANTO', 60, '', 10, 9),
(1010, 'LA CHORRERA', 60, '', 13, 9),
(1011, 'LA PEDRERA', 60, '', 16, 9),
(1012, 'MIRITI PARANA', 60, '', 19, 9),
(1013, 'TARAPACA', 60, '', 22, 9),
(1014, 'PUERTO ALEGRIA', 60, '', 30, 9),
(1015, 'PUERTO ARICA', 60, '', 40, 9),
(1016, 'MOCOA', 64, '', 1, 9),
(1017, 'PUERTO ASIS', 64, '', 2, 9),
(1018, 'PUERTO LEGUIZAMO', 64, '', 4, 9),
(1019, 'COLON', 64, '', 7, 9),
(1020, 'SAN MIGUEL (LA DORADA)', 64, '', 18, 9),
(1021, 'SIBUNDOY', 64, '', 19, 9),
(1022, 'ORITO', 64, '', 23, 9),
(1023, 'PUERTO GUZMAN', 64, '', 25, 9),
(1024, 'PUERTO CAICEDO', 64, '', 26, 9),
(1025, 'VALLE DEL GUAMUEZ (LA HORMIGA)', 64, '', 28, 9),
(1026, 'VILLAGARZON', 64, '', 30, 9),
(1027, 'MITU', 68, '', 1, 9),
(1028, 'CARURU', 68, '', 4, 9),
(1029, 'MORICHAL (PAPUNAGUA)', 68, '', 10, 9),
(1030, 'BUENOS AIRES (PACOA)', 68, '', 13, 9),
(1031, 'TARAIRA', 68, '', 17, 9),
(1032, 'YAVARATE', 68, '', 22, 9),
(1033, 'PUERTO CARREÑO', 72, '', 1, 9),
(1034, 'SANTA ROSALIA', 72, '', 2, 9),
(1035, 'CUMARIBO', 72, '', 6, 9),
(1036, 'LA PRIMAVERA', 72, '', 8, 9);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_comunas`
--

DROP TABLE IF EXISTS `gen_comunas`;
CREATE TABLE IF NOT EXISTS `gen_comunas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=23 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_comunas`
--

INSERT INTO `gen_comunas` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Comuna 1', '2024-08-01 08:01:47', '2024-08-01 11:24:51'),
(2, 'Comuna 2', '2024-08-01 08:02:20', '2024-08-01 08:02:20'),
(3, 'Comuna 3', '2024-08-01 08:02:39', '2024-08-01 08:03:10'),
(4, 'Comuna 4', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(5, 'Comuna 5', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(6, 'Comuna 6', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(7, 'Comuna 7', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(8, 'Comuna 8', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(9, 'Comuna 9', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(10, 'Comuna 10', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(11, 'Comuna 11', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(12, 'Comuna 12', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(13, 'Comuna 13', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(14, 'Comuna 14', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(15, 'Comuna 15', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(16, 'Comuna 16', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(17, 'Comuna 17', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(18, 'Comuna 18', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(19, 'Comuna 19', '2024-08-01 03:29:01', '2024-08-01 03:29:01'),
(20, 'Comuna 16', '2024-08-01 11:27:01', '2024-08-01 11:27:01'),
(21, 'Comuna 21', '2024-08-13 00:46:01', '2024-08-13 00:46:01'),
(22, 'Comuna 22', '2024-08-13 00:46:44', '2024-08-13 00:46:44');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_corregimientos`
--

DROP TABLE IF EXISTS `gen_corregimientos`;
CREATE TABLE IF NOT EXISTS `gen_corregimientos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_ciudad` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `corregimiento_name` (`nombre`,`id_ciudad`),
  KEY `id_ciudad` (`id_ciudad`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_corregimientos`
--

INSERT INTO `gen_corregimientos` (`id`, `nombre`, `id_ciudad`) VALUES
(8, 'El Saladito', 886),
(9, 'Felidia', 886),
(5, 'Golondrinas', 886),
(15, 'Hormiguero', 886),
(1, 'La Buitrera', 886),
(6, 'La Castilla', 886),
(10, 'La Elvira', 886),
(7, 'La Leonera', 886),
(11, 'La Paz', 886),
(12, 'La Reforma', 886),
(4, 'Los Andes', 886),
(13, 'Montebello', 886),
(14, 'Navarro', 886),
(2, 'Pance', 886),
(3, 'Villacarmelo', 886);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_departamentos`
--

DROP TABLE IF EXISTS `gen_departamentos`;
CREATE TABLE IF NOT EXISTS `gen_departamentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(255) CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NOT NULL,
  `id_pais` int NOT NULL,
  `codigo-iso` varchar(50) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pais` (`id_pais`)
) ENGINE=InnoDB AUTO_INCREMENT=73 DEFAULT CHARSET=latin1;

--
-- Volcado de datos para la tabla `gen_departamentos`
--

INSERT INTO `gen_departamentos` (`id`, `nombre`, `id_pais`, `codigo-iso`) VALUES
(1, 'ANTIOQUIA', 9, 'CO-ANT'),
(3, 'ATLANTICO', 9, 'CO-ATL'),
(5, 'BOLIVAR', 9, 'CO-BOL'),
(7, 'BOYACA', 9, 'CO-BOY'),
(9, 'CALDAS', 9, 'CO-CAL'),
(11, 'CAUCA', 9, 'CO-CAU'),
(12, 'CESAR', 9, 'CO-CES'),
(13, 'CORDOBA', 9, 'CO-COR'),
(15, 'CUNDINAMARCA', 9, 'CO-CUN'),
(16, 'BOGOTA D.C.', 9, 'CO-BOG'),
(17, 'CHOCO', 9, 'CO-CHO'),
(19, 'HUILA', 9, 'CO-HUI'),
(21, 'MAGDALENA', 9, 'CO-MAG'),
(23, 'NARIÑO', 9, 'CO-NAR'),
(24, 'RISARALDA', 9, 'CO-RIS'),
(25, 'NORTE DE SAN', 9, 'CO-NOR'),
(26, 'QUINDIO', 9, 'CO-QUI'),
(27, 'SANTANDER', 9, 'CO-SAN'),
(28, 'SUCRE', 9, 'CO-SUC'),
(29, 'TOLIMA', 9, 'CO-TOL'),
(31, 'VALLE DEL CAUCA', 9, 'CO-VAL'),
(40, 'ARAUCA', 9, 'CO-ARA'),
(44, 'CAQUETA', 9, 'CO-CAQ'),
(46, 'CASANARE', 9, 'CO-CAS'),
(48, 'LA GUAJIRA', 9, 'CO-LA '),
(50, 'GUAINIA', 9, 'CO-GUA'),
(52, 'META', 9, 'CO-MET'),
(54, 'GUAVIARE', 9, 'CO-GUAV'),
(56, 'SAN ANDRES', 9, 'CO-SANA'),
(60, 'AMAZONAS', 9, 'CO-AMA'),
(64, 'PUTUMAYO', 9, 'CO-PUT'),
(68, 'VAUPES', 9, 'CO-VAU'),
(72, 'VICHADA', 9, 'CO-VIC');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_discapacidades`
--

DROP TABLE IF EXISTS `gen_discapacidades`;
CREATE TABLE IF NOT EXISTS `gen_discapacidades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=10 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_discapacidades`
--

INSERT INTO `gen_discapacidades` (`id`, `name`) VALUES
(7, 'del lenguaje y comunicación'),
(9, 'física/motora'),
(5, 'intelectual'),
(8, 'múltiple'),
(6, 'psicosocial o mental'),
(3, 'sensorial - auditiva'),
(4, 'sensorial - múltiple'),
(2, 'sensorial - visual');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_estados_ciudadanos`
--

DROP TABLE IF EXISTS `gen_estados_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gen_estados_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(150) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_estados_ciudadanos`
--

INSERT INTO `gen_estados_ciudadanos` (`id`, `name`, `descripcion`) VALUES
(1, 'Activo', 'El ciudadano está habilitado y con información vigente'),
(2, 'Inactivo', 'El ciudadano está registrado pero no participa actualmente en programas'),
(3, 'Suspendido', 'El ciudadano fue bloqueado temporalmente por validación o control'),
(4, 'Fallecido', 'El ciudadano fue reportado como fallecido'),
(5, 'Duplicado', 'Registro marcado como duplicado en la base de datos'),
(6, 'Pendiente validación', 'Registro creado pero aún sin validación de identidad');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_estados_civiles`
--

DROP TABLE IF EXISTS `gen_estados_civiles`;
CREATE TABLE IF NOT EXISTS `gen_estados_civiles` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `estado_civil` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_estados_civiles`
--

INSERT INTO `gen_estados_civiles` (`id`, `nombre`) VALUES
(2, 'Casado'),
(4, 'Divorsiado'),
(1, 'Soltero'),
(3, 'Unión Libre'),
(5, 'Viudo');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_etnias`
--

DROP TABLE IF EXISTS `gen_etnias`;
CREATE TABLE IF NOT EXISTS `gen_etnias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=59 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_etnias`
--

INSERT INTO `gen_etnias` (`id`, `nombre`) VALUES
(1, 'Afrocolombianos'),
(47, 'Amorúa'),
(28, 'Andoque'),
(6, 'Arhuaco'),
(18, 'Awá'),
(41, 'Bará'),
(53, 'Barí'),
(51, 'Carijona'),
(46, 'Chiricoa'),
(16, 'Coconuco'),
(34, 'Cubeo'),
(38, 'Curripaco'),
(39, 'Desano'),
(12, 'Embera Chamí'),
(13, 'Embera Dobidá'),
(11, 'Embera Katío'),
(45, 'Guayabero'),
(49, 'Hitnü'),
(19, 'Inga'),
(52, 'Jiw (Guayabero)'),
(55, 'Kamsá'),
(9, 'Kankuamo'),
(24, 'Kichwa'),
(20, 'Kofán'),
(7, 'Kogi'),
(36, 'Letuama'),
(50, 'Makaguaje'),
(30, 'Makuna'),
(32, 'Matapí'),
(15, 'Misak (Guambiano)'),
(27, 'Muina-Murui'),
(29, 'Muinane'),
(14, 'Nasa (Páez)'),
(3, 'Palenqueros'),
(56, 'Pastos'),
(22, 'Piapoco'),
(23, 'Pijao'),
(4, 'Pueblo Rom (Gitanos)'),
(44, 'Puinave'),
(57, 'Quillacinga'),
(2, 'Raizales'),
(48, 'Sikuani'),
(21, 'Siona'),
(40, 'Siriano'),
(35, 'Tanimuca'),
(25, 'Ticuna'),
(58, 'Totoró'),
(42, 'Tucano'),
(26, 'Uitoto'),
(54, 'Uwa'),
(43, 'Wanano'),
(5, 'Wayuu'),
(8, 'Wiwa'),
(33, 'Yagua'),
(17, 'Yanacona'),
(37, 'Yauna'),
(10, 'Yukpa'),
(31, 'Yukuna');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_generos`
--

DROP TABLE IF EXISTS `gen_generos`;
CREATE TABLE IF NOT EXISTS `gen_generos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_generos`
--

INSERT INTO `gen_generos` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Femenino', '2025-08-20 23:48:42', '2025-08-20 23:48:50'),
(2, 'Masculino', '2025-08-20 23:48:57', '2025-08-20 23:49:04'),
(3, 'Otro', '2025-08-20 23:49:15', '2025-08-20 23:49:15');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_niveles_educativos`
--

DROP TABLE IF EXISTS `gen_niveles_educativos`;
CREATE TABLE IF NOT EXISTS `gen_niveles_educativos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_niveles_educativos`
--

INSERT INTO `gen_niveles_educativos` (`id`, `name`) VALUES
(3, 'Básica Primaria (1° a 5°)'),
(4, 'Básica Secundaria (6° a 9°)'),
(13, 'Doctorado'),
(15, 'Educación informal'),
(14, 'Educación para el trabajo y desarrollo h'),
(11, 'Especialización'),
(12, 'Maestría'),
(5, 'Media Académica (10° y 11°)'),
(6, 'Media Técnica (10° y 11° con énfasis)'),
(16, 'Ninguno'),
(2, 'Preescolar'),
(1, 'Primera infancia'),
(7, 'Técnico laboral'),
(8, 'Técnico profesional'),
(9, 'Tecnológico'),
(10, 'Universitario (Pregrado)');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_nivel_ingresos`
--

DROP TABLE IF EXISTS `gen_nivel_ingresos`;
CREATE TABLE IF NOT EXISTS `gen_nivel_ingresos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=9 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_nivel_ingresos`
--

INSERT INTO `gen_nivel_ingresos` (`id`, `name`) VALUES
(3, 'Entre 1 y 2 SMMLV'),
(4, 'Entre 2 y 3 SMMLV'),
(5, 'Entre 3 y 5 SMMLV'),
(6, 'Entre 5 y 10 SMMLV'),
(7, 'Más de 10 SMMLV'),
(2, 'Menos de 1 SMMLV'),
(8, 'No informa'),
(1, 'Sin ingresos');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_ocupaciones`
--

DROP TABLE IF EXISTS `gen_ocupaciones`;
CREATE TABLE IF NOT EXISTS `gen_ocupaciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_ocupaciones`
--

INSERT INTO `gen_ocupaciones` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Estudiante', NULL, NULL),
(2, 'Trabajador Independiente', NULL, NULL),
(3, 'Empleado', NULL, NULL),
(4, 'Otro', NULL, NULL),
(5, 'Ama de Casa', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_paises`
--

DROP TABLE IF EXISTS `gen_paises`;
CREATE TABLE IF NOT EXISTS `gen_paises` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `nombre` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=80 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_paises`
--

INSERT INTO `gen_paises` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Argentina', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(2, 'Bahamas', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(3, 'Barbados', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(4, 'Belice', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(5, 'Bolivia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(6, 'Brasil', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(7, 'Canadá', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(8, 'Chile', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(9, 'Colombia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(10, 'Costa Rica', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(11, 'Cuba', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(12, 'Dominica', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(13, 'Ecuador', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(14, 'El Salvador', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(15, 'Estados Unidos', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(16, 'Granada', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(17, 'Guatemala', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(18, 'Guyana', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(19, 'Haití', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(20, 'Honduras', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(21, 'Jamaica', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(22, 'México', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(23, 'Nicaragua', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(24, 'Panamá', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(25, 'Paraguay', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(26, 'Perú', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(27, 'República Dominicana', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(28, 'San Cristóbal y Nieves', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(29, 'San Vicente y las Granadinas', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(30, 'Santa Lucía', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(31, 'Surinam', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(32, 'Trinidad y Tobago', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(33, 'Uruguay', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(34, 'Venezuela', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(35, 'Alemania', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(36, 'Andorra', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(37, 'Austria', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(38, 'Bélgica', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(39, 'Bielorrusia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(40, 'Bosnia y Herzegovina', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(41, 'Bulgaria', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(42, 'Chipre', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(43, 'Croacia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(44, 'Dinamarca', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(45, 'Eslovaquia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(46, 'Eslovenia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(47, 'España', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(48, 'Estonia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(49, 'Finlandia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(50, 'Francia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(51, 'Georgia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(52, 'Grecia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(53, 'Hungría', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(54, 'Irlanda', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(55, 'Islandia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(56, 'Italia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(57, 'Kosovo', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(58, 'Letonia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(59, 'Liechtenstein', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(60, 'Lituania', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(61, 'Luxemburgo', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(62, 'Malta', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(63, 'Moldavia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(64, 'Mónaco', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(65, 'Montenegro', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(66, 'Noruega', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(67, 'Países Bajos', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(68, 'Polonia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(69, 'Portugal', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(70, 'Reino Unido', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(71, 'República Checa', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(72, 'Rumania', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(73, 'Rusia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(74, 'San Marino', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(75, 'Serbia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(76, 'Suecia', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(77, 'Suiza', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(78, 'Ucrania', '2024-11-22 09:38:12', '2024-11-22 09:38:12'),
(79, 'Vaticano', '2024-11-22 09:38:12', '2024-11-22 09:38:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_pension`
--

DROP TABLE IF EXISTS `gen_pension`;
CREATE TABLE IF NOT EXISTS `gen_pension` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(40) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_pension`
--

INSERT INTO `gen_pension` (`id`, `name`) VALUES
(2, 'AFP	'),
(1, 'Colpensiones'),
(3, 'NO afiliado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_regimen_salud`
--

DROP TABLE IF EXISTS `gen_regimen_salud`;
CREATE TABLE IF NOT EXISTS `gen_regimen_salud` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(60) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_regimen_salud`
--

INSERT INTO `gen_regimen_salud` (`id`, `name`) VALUES
(1, 'Contributivo'),
(3, 'Especial'),
(4, 'Excepción'),
(7, 'No afiliado'),
(6, 'Particular / Prepago'),
(2, 'Subsidiado'),
(5, 'Vinculado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_situacion_laboral`
--

DROP TABLE IF EXISTS `gen_situacion_laboral`;
CREATE TABLE IF NOT EXISTS `gen_situacion_laboral` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_situacion_laboral`
--

INSERT INTO `gen_situacion_laboral` (`id`, `name`) VALUES
(11, 'Ama de casa'),
(10, 'Desempleado'),
(2, 'Empleado privado'),
(1, 'Empleado público'),
(9, 'Estudiante'),
(13, 'Incapacitado permanente'),
(3, 'Independiente'),
(8, 'Jornalero o peón'),
(14, 'Otro'),
(7, 'Patrón o empleador'),
(12, 'Pensionado o jubilado'),
(6, 'Trabajador doméstico'),
(5, 'Trabajador familiar sin remuneración'),
(4, 'Trabajador por cuenta propia');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_tipos_identificacion`
--

DROP TABLE IF EXISTS `gen_tipos_identificacion`;
CREATE TABLE IF NOT EXISTS `gen_tipos_identificacion` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_tipos_identificacion`
--

INSERT INTO `gen_tipos_identificacion` (`id`, `nombre`, `created_at`, `updated_at`) VALUES
(1, 'Cédula', NULL, NULL),
(2, 'Pasaporte', NULL, NULL),
(3, 'Tarjeta de Identidad', NULL, NULL),
(4, 'Cédula de Extranjería', NULL, NULL),
(5, 'Registro Civil', NULL, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_veredas`
--

DROP TABLE IF EXISTS `gen_veredas`;
CREATE TABLE IF NOT EXISTS `gen_veredas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_corregimiento` int NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `vereda_name` (`nombre`,`id_corregimiento`),
  KEY `id_corregimiento` (`id_corregimiento`)
) ENGINE=InnoDB AUTO_INCREMENT=41 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_veredas`
--

INSERT INTO `gen_veredas` (`id`, `nombre`, `id_corregimiento`) VALUES
(12, 'El Cabuyal', 4),
(18, 'El Carmen', 7),
(15, 'El Chocho', 5),
(28, 'El Danubio', 10),
(29, 'El Diamante', 10),
(16, 'El Jardín', 6),
(32, 'El Jordán', 11),
(31, 'El Limonar', 11),
(10, 'El Otoño', 3),
(40, 'El Palmar', 15),
(14, 'El Paujil', 5),
(5, 'El Peón', 2),
(23, 'El Plan', 8),
(4, 'El Porvenir', 1),
(30, 'El Rosario', 11),
(8, 'El Topacio', 2),
(20, 'La Campiña', 7),
(13, 'La Candelaria', 4),
(22, 'La Candelaria', 8),
(21, 'La Chorrera', 8),
(35, 'La Cumbre', 13),
(24, 'La Esperanza', 9),
(33, 'La Estrella', 12),
(9, 'La Fonda', 3),
(19, 'La Olga', 7),
(27, 'La Playa', 10),
(2, 'La Reforma', 1),
(26, 'La Rivera', 9),
(1, 'La Sirena', 1),
(6, 'La Vorágine', 2),
(3, 'Las Brisas', 1),
(36, 'Los Pinos', 13),
(7, 'Pance Alto', 2),
(17, 'Patio Bonito', 6),
(11, 'Peñas Blancas', 3),
(38, 'San Antonio', 14),
(39, 'San Francisco', 15),
(25, 'San Pablo', 9),
(37, 'Santa Elena', 14),
(34, 'Santa Rosa', 12);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gen_zonas`
--

DROP TABLE IF EXISTS `gen_zonas`;
CREATE TABLE IF NOT EXISTS `gen_zonas` (
  `id` int NOT NULL AUTO_INCREMENT,
  `nombre` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `zona` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gen_zonas`
--

INSERT INTO `gen_zonas` (`id`, `nombre`) VALUES
(2, 'Rural'),
(1, 'Urbano');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_blockchain`
--

DROP TABLE IF EXISTS `gj_doc_blockchain`;
CREATE TABLE IF NOT EXISTS `gj_doc_blockchain` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `index` bigint UNSIGNED NOT NULL,
  `timestamp` timestamp NOT NULL,
  `data` json NOT NULL,
  `previous_hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hash` varchar(64) COLLATE utf8mb4_unicode_ci NOT NULL,
  `nonce` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_doc_blockchain`
--

INSERT INTO `gj_doc_blockchain` (`id`, `index`, `timestamp`, `data`, `previous_hash`, `hash`, `nonce`, `created_at`, `updated_at`) VALUES
(1, 0, '2025-11-20 23:29:17', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"966fdd241dace776dbcf829c49f45b947a1f3677b555c4974e69ca4afce50d14\", \"documento_id\": 1}', '0', '98f0d44211d1a28f783838132237118e3d196bd50df25fdf93b6152ffb4de77e', 0, '2025-11-20 23:29:17', '2025-11-20 23:29:17'),
(2, 1, '2025-11-20 23:32:57', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"225cb13f9b96bd0eef0dceb19031700ee2e6dbdf4a0c4d9c06d128841a0adac8\", \"documento_id\": 2}', '98f0d44211d1a28f783838132237118e3d196bd50df25fdf93b6152ffb4de77e', 'f9513f1984a6bf19c94088b7b94c21b1b7ffe2fe08a8cf69a04904e7c5be5586', 0, '2025-11-20 23:32:57', '2025-11-20 23:32:57'),
(3, 2, '2025-11-20 23:51:32', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"db52bf940dffbc8d54002b40b97dad172378e533f441c1b786facd491131254f\", \"documento_id\": 3}', 'f9513f1984a6bf19c94088b7b94c21b1b7ffe2fe08a8cf69a04904e7c5be5586', '270aec10cc5373d423dc13f14b494a57a3a0b85c5619347a837b1bc4dfde8a54', 0, '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(4, 3, '2025-11-21 00:01:34', '{\"action\": \"DIGITAL_SIGNATURE\", \"user_id\": 3, \"file_hash\": \"db52bf940dffbc8d54002b40b97dad172378e533f441c1b786facd491131254f\", \"firma_hash\": \"6d788faa204504ea123878d44527649ea72b88c07027c1c9e57f73889bef5771\", \"documento_id\": \"3\"}', '270aec10cc5373d423dc13f14b494a57a3a0b85c5619347a837b1bc4dfde8a54', 'c9d6e4e75a6536e9927207e04f5f4e7bb0d1866efb684bf28eb71cc6cab1177e', 0, '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(5, 4, '2025-11-21 00:55:26', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"424b0b075c8d265679690719b7944d9d673d03c7375c74c55c271ba27007e697\", \"documento_id\": 4}', 'c9d6e4e75a6536e9927207e04f5f4e7bb0d1866efb684bf28eb71cc6cab1177e', '85a875517cf447aac80568b1503ebe326c9b07b05ed426fca397231023557a44', 0, '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(6, 5, '2025-11-21 01:08:07', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"b15ce015c0f42b80aa91cfee298cc77608b580349874baa4d2ff697eb9cf1ca4\", \"documento_id\": 5}', '85a875517cf447aac80568b1503ebe326c9b07b05ed426fca397231023557a44', '183e4cb26d047e2c9422a988ae1f938a3d3047054c8fab7adf165a0fcc75c5d6', 0, '2025-11-21 01:08:07', '2025-11-21 01:08:07'),
(7, 6, '2025-11-21 01:08:45', '{\"action\": \"DIGITAL_SIGNATURE\", \"user_id\": 3, \"file_hash\": \"b15ce015c0f42b80aa91cfee298cc77608b580349874baa4d2ff697eb9cf1ca4\", \"firma_hash\": \"901db73b9f71811c71e0034fd1684f597676d5dbf317accb8fb7aa6969fdd998\", \"documento_id\": \"5\"}', '183e4cb26d047e2c9422a988ae1f938a3d3047054c8fab7adf165a0fcc75c5d6', '5404fb89db2e04c7390db6fea7b360640d882f62f00df45f8405b3ac053a2c39', 0, '2025-11-21 01:08:45', '2025-11-21 01:08:45'),
(8, 7, '2025-11-21 01:12:59', '{\"action\": \"DIGITAL_SIGNATURE\", \"user_id\": 2, \"file_hash\": \"b15ce015c0f42b80aa91cfee298cc77608b580349874baa4d2ff697eb9cf1ca4\", \"firma_hash\": \"8711bba779808f43434ca677643ff88fb7613ca8c7f0876c5f702d89bc69755f\", \"documento_id\": \"5\"}', '5404fb89db2e04c7390db6fea7b360640d882f62f00df45f8405b3ac053a2c39', '8660aaf9cf6d8ce9e06763795ca7e4dfb26ff6999a0559ef90cb2ababe544683', 0, '2025-11-21 01:12:59', '2025-11-21 01:12:59'),
(9, 8, '2025-11-21 05:11:43', '{\"action\": \"DIGITAL_SIGNATURE\", \"user_id\": 9, \"file_hash\": \"b15ce015c0f42b80aa91cfee298cc77608b580349874baa4d2ff697eb9cf1ca4\", \"firma_hash\": \"880345e7cf3f50e62ed5263f737b1bd1c1a9de4290c6c73f27794641393a9d58\", \"documento_id\": \"5\"}', '8660aaf9cf6d8ce9e06763795ca7e4dfb26ff6999a0559ef90cb2ababe544683', '7d1355b94a830a064fd5649eb070586b7c04210c0c18a75daaf3a61bb3f5bb5a', 0, '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(10, 9, '2025-11-21 05:11:43', '{\"action\": \"CONTRACT_EXECUTION\", \"user_id\": 9, \"acciones\": [{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}], \"condiciones\": {\"min_firmas\": true}, \"contrato_id\": 1, \"documento_id\": 5}', '7d1355b94a830a064fd5649eb070586b7c04210c0c18a75daaf3a61bb3f5bb5a', '8dc998575e973e33959d244295e73900f9dfa2ac1d753ff71a1c6fb20b88ce22', 0, '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(11, 10, '2025-11-21 05:11:43', '{\"action\": \"CONTRACT_EXECUTION\", \"user_id\": 9, \"acciones\": [{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}], \"condiciones\": {\"min_firmas\": true}, \"contrato_id\": 1, \"documento_id\": 5}', '8dc998575e973e33959d244295e73900f9dfa2ac1d753ff71a1c6fb20b88ce22', '8ee38eca05330ad6c138f995ac801a20552b291cbad36597d9f4905bfa3fd8ef', 0, '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(12, 11, '2025-11-21 05:11:43', '{\"action\": \"CONTRACT_EXECUTION\", \"user_id\": 9, \"acciones\": [{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}], \"condiciones\": {\"min_firmas\": true}, \"contrato_id\": 1, \"documento_id\": 5}', '8ee38eca05330ad6c138f995ac801a20552b291cbad36597d9f4905bfa3fd8ef', '1de30613b025416a261f8197e4aaf69443ac6e72265e004aa5d6ffbf86856d7e', 0, '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(13, 12, '2025-11-21 18:07:56', '{\"action\": \"CREATE\", \"user_id\": 3, \"file_hash\": \"225cb13f9b96bd0eef0dceb19031700ee2e6dbdf4a0c4d9c06d128841a0adac8\", \"documento_id\": 6}', '1de30613b025416a261f8197e4aaf69443ac6e72265e004aa5d6ffbf86856d7e', '000d9ce6e10fc05dfd84cfce877fbf598f15a2ddc434f280e703611edc95bb58', 0, '2025-11-21 18:07:56', '2025-11-21 18:07:56'),
(14, 13, '2025-11-21 18:07:56', '{\"action\": \"CONTRACT_EXECUTION\", \"user_id\": 3, \"acciones\": [{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 13:07:56\"}, {\"accion\": \"generar_reporte\", \"resultado\": \"Reporte generado exitosamente\", \"timestamp\": \"2025-11-21 13:07:56\"}], \"condiciones\": {\"tipo_documento\": true}, \"contrato_id\": 3, \"documento_id\": 6}', '000d9ce6e10fc05dfd84cfce877fbf598f15a2ddc434f280e703611edc95bb58', 'fa55909103f24e419ba8a8a47310adad23c6061b8213cc194d4a96a735598e7f', 0, '2025-11-21 18:07:56', '2025-11-21 18:07:56'),
(15, 14, '2025-11-21 18:07:56', '{\"action\": \"CONTRACT_EXECUTION\", \"user_id\": 3, \"acciones\": [{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 13:07:56\"}, {\"accion\": \"generar_reporte\", \"resultado\": \"Reporte generado exitosamente\", \"timestamp\": \"2025-11-21 13:07:56\"}], \"condiciones\": {\"tipo_documento\": true}, \"contrato_id\": 3, \"documento_id\": 6}', 'fa55909103f24e419ba8a8a47310adad23c6061b8213cc194d4a96a735598e7f', '34636e8f65aee38f1d9e39d2291a8278cf0fdf35cb92899bc764f2685f811f24', 0, '2025-11-21 18:07:56', '2025-11-21 18:07:56'),
(16, 15, '2025-11-22 02:49:21', '{\"type\": \"VOTO\", \"hash_voto\": \"d8f41a4ed7a9d90e48d1fb4e019944350041c703233f3fd5e613360118b19aec\", \"opcion_id\": \"1\", \"votacion_id\": \"1\"}', '34636e8f65aee38f1d9e39d2291a8278cf0fdf35cb92899bc764f2685f811f24', '8130532f12e426b8a0b5d0a84f4e919f1c5a5074cf18219f30f7fbbba3e528cc', 0, '2025-11-22 02:49:21', '2025-11-22 02:49:21'),
(17, 16, '2025-11-22 02:49:58', '{\"type\": \"VOTO\", \"hash_voto\": \"0fada9c0627cff1df1f711091a9e263801a849274dc6ca44fac9722ad3c22d81\", \"opcion_id\": \"2\", \"votacion_id\": \"1\"}', '8130532f12e426b8a0b5d0a84f4e919f1c5a5074cf18219f30f7fbbba3e528cc', '2b9e4e1197d0cb56dc234f5424560127b2f938a4b2b958b6469d340b89f38ec1', 0, '2025-11-22 02:49:58', '2025-11-22 02:49:58'),
(18, 17, '2025-11-22 02:59:22', '{\"type\": \"VOTO\", \"hash_voto\": \"27ac87e6f15987fc9ac8f15b4bea418f931e090f2d182b82116a3befeca94370\", \"opcion_id\": \"2\", \"votacion_id\": \"1\"}', '2b9e4e1197d0cb56dc234f5424560127b2f938a4b2b958b6469d340b89f38ec1', '6d93d3c38356322dd5fce5bb3bde1b2bc381e6a22fb7c5a780103079313f4cfb', 0, '2025-11-22 02:59:22', '2025-11-22 02:59:22'),
(19, 18, '2025-11-22 03:02:20', '{\"type\": \"BOLETIN_PARCIAL\", \"titulo\": \"Elecciones de junta 2025-2027\", \"timestamp\": \"2025-11-21T22:02:20-05:00\", \"resultados\": [{\"id\": 1, \"votos\": 1, \"nombre\": \"Carlos matinez #1\"}, {\"id\": 2, \"votos\": 2, \"nombre\": \"Juan Martinez  #2\"}, {\"id\": 3, \"votos\": 0, \"nombre\": \"Julian Correa ##\"}], \"total_votos\": 3, \"votacion_id\": \"1\"}', '6d93d3c38356322dd5fce5bb3bde1b2bc381e6a22fb7c5a780103079313f4cfb', 'a34d7d4ba2d0b55ffc9f74fe29131dd87c08372fa707c9ea4c752e259d4b21db', 0, '2025-11-22 03:02:20', '2025-11-22 03:02:20'),
(20, 19, '2025-11-22 03:19:04', '{\"type\": \"BOLETIN_PARCIAL\", \"titulo\": \"Elecciones de junta 2025-2027\", \"timestamp\": \"2025-11-21T22:19:04-05:00\", \"resultados\": [{\"id\": 1, \"votos\": 1, \"nombre\": \"Carlos matinez #1\"}, {\"id\": 2, \"votos\": 2, \"nombre\": \"Juan Martinez  #2\"}, {\"id\": 3, \"votos\": 0, \"nombre\": \"Julian Correa ##\"}], \"total_votos\": 3, \"votacion_id\": \"1\"}', 'a34d7d4ba2d0b55ffc9f74fe29131dd87c08372fa707c9ea4c752e259d4b21db', '4e1792c795cb03d132d57ead4eb229be9d298c28218f3ba10ef6bc6f585d96d5', 0, '2025-11-22 03:19:04', '2025-11-22 03:19:04'),
(21, 20, '2025-11-22 04:06:14', '{\"type\": \"VOTO\", \"hash_voto\": \"42eb5550be937d61db33c0fb8111a222c1dda66dd28e1b4330ca354abf6e424a\", \"opcion_id\": \"4\", \"votacion_id\": \"2\"}', '4e1792c795cb03d132d57ead4eb229be9d298c28218f3ba10ef6bc6f585d96d5', 'dbd127f33f513cde35e077d1518bb161d0ae557bd1509f12fdd840f2fec792aa', 0, '2025-11-22 04:06:14', '2025-11-22 04:06:14'),
(22, 21, '2025-11-22 15:16:08', '{\"type\": \"BOLETIN_PARCIAL\", \"titulo\": \"Elecciones de junta 2025-2027\", \"timestamp\": \"2025-11-22T10:16:08-05:00\", \"resultados\": [{\"id\": 1, \"votos\": 1, \"nombre\": \"Carlos matinez #1\"}, {\"id\": 2, \"votos\": 2, \"nombre\": \"Juan Martinez  #2\"}, {\"id\": 3, \"votos\": 0, \"nombre\": \"Julian Correa ##\"}], \"total_votos\": 3, \"votacion_id\": \"1\"}', 'dbd127f33f513cde35e077d1518bb161d0ae557bd1509f12fdd840f2fec792aa', '38425a74536fdefdd8fc729056837af7a44ff1d94ca18f3f9fbf3c1c15c0462d', 0, '2025-11-22 15:16:08', '2025-11-22 15:16:08'),
(23, 22, '2025-11-22 15:17:20', '{\"type\": \"BOLETIN_PARCIAL\", \"titulo\": \"Elecciones de junta 2025-2027\", \"timestamp\": \"2025-11-22T10:17:20-05:00\", \"resultados\": [{\"id\": 1, \"votos\": 1, \"nombre\": \"Carlos matinez #1\"}, {\"id\": 2, \"votos\": 2, \"nombre\": \"Juan Martinez  #2\"}, {\"id\": 3, \"votos\": 0, \"nombre\": \"Julian Correa ##\"}], \"total_votos\": 3, \"votacion_id\": \"1\"}', '38425a74536fdefdd8fc729056837af7a44ff1d94ca18f3f9fbf3c1c15c0462d', 'ea9f52ed0ad6878d5769781dcfa4a9e38a27e1a6653072f5f0c1684960c03e18', 0, '2025-11-22 15:17:20', '2025-11-22 15:17:20'),
(24, 23, '2025-11-22 15:21:08', '{\"type\": \"BOLETIN_PARCIAL\", \"titulo\": \"Elecciones de junta 2025-2027\", \"timestamp\": \"2025-11-22T10:21:08-05:00\", \"resultados\": [{\"id\": 1, \"votos\": 1, \"nombre\": \"Carlos matinez #1\"}, {\"id\": 2, \"votos\": 2, \"nombre\": \"Juan Martinez  #2\"}, {\"id\": 3, \"votos\": 0, \"nombre\": \"Julian Correa ##\"}], \"total_votos\": 3, \"votacion_id\": \"1\"}', 'ea9f52ed0ad6878d5769781dcfa4a9e38a27e1a6653072f5f0c1684960c03e18', '1332b497330c2c1bf1cdaf082824622f28578357e9883a3fd24ba7fb6aec85ef', 0, '2025-11-22 15:21:08', '2025-11-22 15:21:08');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_contratos`
--

DROP TABLE IF EXISTS `gj_doc_contratos`;
CREATE TABLE IF NOT EXISTS `gj_doc_contratos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `id_tipo_contrato` bigint UNSIGNED NOT NULL,
  `condiciones` json NOT NULL,
  `acciones` json NOT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `prioridad` int NOT NULL DEFAULT '1',
  `id_user_creador` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gj_doc_contratos_id_tipo_contrato_foreign` (`id_tipo_contrato`),
  KEY `gj_doc_contratos_id_user_creador_foreign` (`id_user_creador`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_doc_contratos`
--

INSERT INTO `gj_doc_contratos` (`id`, `name`, `descripcion`, `id_tipo_contrato`, `condiciones`, `acciones`, `activo`, `prioridad`, `id_user_creador`, `created_at`, `updated_at`) VALUES
(1, 'Aprobación Automática - 3 Firmas', 'Cuando un documento reciba 3 firmas digitales, se aprueba automáticamente', 2, '[{\"tipo\": \"min_firmas\", \"valor\": 3, \"descripcion\": \"Mínimo 3 firmas digitales requeridas\"}]', '[{\"tipo\": \"cambiar_estado\", \"valor\": 4, \"descripcion\": \"Cambiar estado a Aprobado\"}, {\"tipo\": \"enviar_notificacion\", \"valor\": {\"mensaje\": \"Documento aprobado automáticamente por contrato inteligente\", \"usuarios\": [2]}, \"descripcion\": \"Notificar al administrador\"}]', 0, 1, 2, '2025-11-20 23:48:08', '2025-11-21 18:07:22'),
(2, 'Vencimiento Automático - 365 días', 'Marca documentos como vencidos después de 1 año de su creación', 3, '[{\"tipo\": \"dias_desde_creacion\", \"valor\": 365, \"descripcion\": \"Más de 365 días desde creación\"}]', '[{\"tipo\": \"marcar_vencido\", \"descripcion\": \"Marcar documento como vencido\"}, {\"tipo\": \"enviar_notificacion\", \"valor\": {\"mensaje\": \"Documento vencido automáticamente por contrato inteligente\", \"usuarios\": [2]}, \"descripcion\": \"Notificar vencimiento\"}]', 0, 2, 2, '2025-11-20 23:48:08', '2025-11-21 01:06:50'),
(3, 'Aprobación Inmediata - Documentos Tipo 1', 'Aprueba automáticamente documentos de tipo 1 al ser creados', 1, '[{\"tipo\": \"tipo_documento\", \"valor\": [1], \"descripcion\": \"Solo documentos tipo 1\"}]', '[{\"tipo\": \"cambiar_estado\", \"valor\": 4, \"descripcion\": \"Aprobar automáticamente\"}, {\"tipo\": \"generar_reporte\", \"descripcion\": \"Generar reporte de aprobación\"}]', 1, 3, 2, '2025-11-20 23:48:08', '2025-11-21 18:07:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_contratos_ejecuciones`
--

DROP TABLE IF EXISTS `gj_doc_contratos_ejecuciones`;
CREATE TABLE IF NOT EXISTS `gj_doc_contratos_ejecuciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_contrato` bigint UNSIGNED NOT NULL,
  `id_documento` int DEFAULT NULL,
  `evento_disparador` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `condiciones_evaluadas` json NOT NULL,
  `condiciones_cumplidas` tinyint(1) NOT NULL,
  `acciones_ejecutadas` json DEFAULT NULL,
  `resultado` text COLLATE utf8mb4_unicode_ci,
  `ejecutado_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gj_doc_contratos_ejecuciones_id_contrato_foreign` (`id_contrato`),
  KEY `gj_doc_contratos_ejecuciones_id_documento_foreign` (`id_documento`)
) ENGINE=InnoDB AUTO_INCREMENT=28 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_doc_contratos_ejecuciones`
--

INSERT INTO `gj_doc_contratos_ejecuciones` (`id`, `id_contrato`, `id_documento`, `evento_disparador`, `condiciones_evaluadas`, `condiciones_cumplidas`, `acciones_ejecutadas`, `resultado`, `ejecutado_at`, `created_at`, `updated_at`) VALUES
(1, 1, 3, 'created', 'false', 0, NULL, NULL, '2025-11-20 23:51:32', '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(2, 2, 3, 'created', 'false', 0, NULL, NULL, '2025-11-20 23:51:32', '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(3, 1, 3, 'created', 'false', 0, NULL, NULL, '2025-11-20 23:51:32', '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(4, 2, 3, 'created', 'false', 0, NULL, NULL, '2025-11-20 23:51:32', '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(5, 1, 3, 'updated', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(6, 2, 3, 'updated', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(7, 1, 3, 'updated', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(8, 2, 3, 'updated', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(9, 1, 3, 'firma_digital', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(10, 2, 3, 'firma_digital', 'false', 0, NULL, NULL, '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(11, 1, 4, 'created', 'false', 0, NULL, NULL, '2025-11-21 00:55:26', '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(12, 2, 4, 'created', 'false', 0, NULL, NULL, '2025-11-21 00:55:26', '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(13, 1, 4, 'created', 'false', 0, NULL, NULL, '2025-11-21 00:55:26', '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(14, 2, 4, 'created', 'false', 0, NULL, NULL, '2025-11-21 00:55:26', '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(15, 1, 5, 'created', 'false', 0, NULL, NULL, '2025-11-21 01:08:07', '2025-11-21 01:08:07', '2025-11-21 01:08:07'),
(16, 1, 5, 'created', 'false', 0, NULL, NULL, '2025-11-21 01:08:07', '2025-11-21 01:08:07', '2025-11-21 01:08:07'),
(17, 1, 5, 'updated', 'false', 0, NULL, NULL, '2025-11-21 01:08:45', '2025-11-21 01:08:45', '2025-11-21 01:08:45'),
(18, 1, 5, 'updated', 'false', 0, NULL, NULL, '2025-11-21 01:08:45', '2025-11-21 01:08:45', '2025-11-21 01:08:45'),
(19, 1, 5, 'firma_digital', 'false', 0, NULL, NULL, '2025-11-21 01:08:45', '2025-11-21 01:08:45', '2025-11-21 01:08:45'),
(20, 1, 5, 'updated', 'false', 0, NULL, NULL, '2025-11-21 01:12:59', '2025-11-21 01:12:59', '2025-11-21 01:12:59'),
(21, 1, 5, 'updated', 'false', 0, NULL, NULL, '2025-11-21 01:12:59', '2025-11-21 01:12:59', '2025-11-21 01:12:59'),
(22, 1, 5, 'firma_digital', 'false', 0, NULL, NULL, '2025-11-21 01:12:59', '2025-11-21 01:12:59', '2025-11-21 01:12:59'),
(23, 1, 5, 'updated', '{\"min_firmas\": true}', 1, '[{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}]', 'Contrato ejecutado exitosamente', '2025-11-21 05:11:43', '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(24, 1, 5, 'updated', '{\"min_firmas\": true}', 1, '[{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}]', 'Contrato ejecutado exitosamente', '2025-11-21 05:11:43', '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(25, 1, 5, 'firma_digital', '{\"min_firmas\": true}', 1, '[{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 00:11:43\"}, {\"accion\": \"enviar_notificacion\", \"resultado\": \"Notificación enviada a 1 usuario(s)\", \"timestamp\": \"2025-11-21 00:11:43\"}]', 'Contrato ejecutado exitosamente', '2025-11-21 05:11:43', '2025-11-21 05:11:43', '2025-11-21 05:11:43'),
(26, 3, 6, 'created', '{\"tipo_documento\": true}', 1, '[{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 13:07:56\"}, {\"accion\": \"generar_reporte\", \"resultado\": \"Reporte generado exitosamente\", \"timestamp\": \"2025-11-21 13:07:56\"}]', 'Contrato ejecutado exitosamente', '2025-11-21 18:07:56', '2025-11-21 18:07:56', '2025-11-21 18:07:56'),
(27, 3, 6, 'created', '{\"tipo_documento\": true}', 1, '[{\"accion\": \"cambiar_estado\", \"resultado\": \"Estado cambiado a: 4\", \"timestamp\": \"2025-11-21 13:07:56\"}, {\"accion\": \"generar_reporte\", \"resultado\": \"Reporte generado exitosamente\", \"timestamp\": \"2025-11-21 13:07:56\"}]', 'Contrato ejecutado exitosamente', '2025-11-21 18:07:56', '2025-11-21 18:07:56', '2025-11-21 18:07:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_documentos`
--

DROP TABLE IF EXISTS `gj_doc_documentos`;
CREATE TABLE IF NOT EXISTS `gj_doc_documentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `anexo_documento` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `hash` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_tipo_documento` int NOT NULL,
  `id_junta` int NOT NULL,
  `version` int NOT NULL,
  `fecha_creacion` datetime DEFAULT NULL,
  `id_user_registro` bigint UNSIGNED NOT NULL,
  `id_estado_documento` int NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `id_tipo_documento` (`id_tipo_documento`),
  KEY `id_junta` (`id_junta`),
  KEY `id_estado_documento` (`id_estado_documento`),
  KEY `id_user_registro` (`id_user_registro`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_doc_documentos`
--

INSERT INTO `gj_doc_documentos` (`id`, `name`, `anexo_documento`, `hash`, `id_tipo_documento`, `id_junta`, `version`, `fecha_creacion`, `id_user_registro`, `id_estado_documento`, `created_at`, `updated_at`) VALUES
(1, 'Estatutos', 'documentos/zykaHTjKmjgZMqu2RO5dmRxruvJ9MpSOusHkYZkk.pdf', '966fdd241dace776dbcf829c49f45b947a1f3677b555c4974e69ca4afce50d14', 1, 5, 1, NULL, 3, 1, '2025-11-20 23:29:17', '2025-11-20 23:29:17'),
(2, 'Acta de posesion de dignatarios', 'documentos/49UANrYZ0MA3UP8ZP27LhE0QLK2cZJXyBweout6E.pdf', '225cb13f9b96bd0eef0dceb19031700ee2e6dbdf4a0c4d9c06d128841a0adac8', 2, 5, 1, NULL, 3, 1, '2025-11-20 23:32:57', '2025-11-20 23:32:57'),
(3, 'acta reunion 2021119', 'documentos/AAoYUzMfaaLVQxZCgUlZciqlW9QKdj6s8pkgIBfb.pdf', 'db52bf940dffbc8d54002b40b97dad172378e533f441c1b786facd491131254f', 2, 5, 1, NULL, 3, 1, '2025-11-20 23:51:32', '2025-11-20 23:51:32'),
(4, 'acta reunion 2025111', 'documentos/c9PTB0jWkx47hK7sprNJ0nDRMvZgmxAqSoqZIxyB.pdf', '424b0b075c8d265679690719b7944d9d673d03c7375c74c55c271ba27007e697', 2, 5, 1, NULL, 3, 1, '2025-11-21 00:55:26', '2025-11-21 00:55:26'),
(5, 'ertificado de camara y comercio', 'documentos/pPK1eQ8Vj9q4lca3vuEZQyS7OBXs8IbjEXZexO8g.pdf', 'b15ce015c0f42b80aa91cfee298cc77608b580349874baa4d2ff697eb9cf1ca4', 3, 5, 1, NULL, 3, 4, '2025-11-21 01:08:07', '2025-11-21 05:11:43'),
(6, 'Actas viejas', 'documentos/ULeHdu8KhYxVCUjsHKDrgj1ICU3cvXHwyXSstRwP.pdf', '225cb13f9b96bd0eef0dceb19031700ee2e6dbdf4a0c4d9c06d128841a0adac8', 1, 5, 1, NULL, 3, 4, '2025-11-21 18:07:56', '2025-11-21 18:07:56');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_estados_documentos`
--

DROP TABLE IF EXISTS `gj_doc_estados_documentos`;
CREATE TABLE IF NOT EXISTS `gj_doc_estados_documentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(40) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_doc_estados_documentos`
--

INSERT INTO `gj_doc_estados_documentos` (`id`, `name`) VALUES
(4, 'Aprobado'),
(2, 'Descontinuado'),
(3, 'Pendiente Aprobación'),
(5, 'Rechazado'),
(1, 'Valido'),
(6, 'Vencido');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_firmas_digitales`
--

DROP TABLE IF EXISTS `gj_doc_firmas_digitales`;
CREATE TABLE IF NOT EXISTS `gj_doc_firmas_digitales` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_documento` int NOT NULL,
  `id_usuario_firmante` bigint UNSIGNED NOT NULL,
  `hash_firma` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `comentario` text COLLATE utf8mb4_unicode_ci,
  `firmado_at` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gj_doc_firmas_digitales_id_documento_id_usuario_firmante_unique` (`id_documento`,`id_usuario_firmante`),
  KEY `gj_doc_firmas_digitales_id_usuario_firmante_foreign` (`id_usuario_firmante`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_doc_firmas_digitales`
--

INSERT INTO `gj_doc_firmas_digitales` (`id`, `id_documento`, `id_usuario_firmante`, `hash_firma`, `comentario`, `firmado_at`, `created_at`, `updated_at`) VALUES
(1, 3, 3, '6d788faa204504ea123878d44527649ea72b88c07027c1c9e57f73889bef5771', 'apruebo contenido alexander gamboa', '2025-11-21 00:01:34', '2025-11-21 00:01:34', '2025-11-21 00:01:34'),
(3, 5, 3, '901db73b9f71811c71e0034fd1684f597676d5dbf317accb8fb7aa6969fdd998', 'firmado', '2025-11-21 01:08:45', '2025-11-21 01:08:45', '2025-11-21 01:08:45'),
(4, 5, 2, '8711bba779808f43434ca677643ff88fb7613ca8c7f0876c5f702d89bc69755f', NULL, '2025-11-21 01:12:59', '2025-11-21 01:12:59', '2025-11-21 01:12:59'),
(5, 5, 9, '880345e7cf3f50e62ed5263f737b1bd1c1a9de4290c6c73f27794641393a9d58', NULL, '2025-11-21 05:11:43', '2025-11-21 05:11:43', '2025-11-21 05:11:43');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_tipos_contrato`
--

DROP TABLE IF EXISTS `gj_doc_tipos_contrato`;
CREATE TABLE IF NOT EXISTS `gj_doc_tipos_contrato` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_doc_tipos_contrato`
--

INSERT INTO `gj_doc_tipos_contrato` (`id`, `name`, `descripcion`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Aprobación Automática', 'Aprueba documentos cuando se cumplen condiciones específicas', 1, '2025-11-20 23:46:29', '2025-11-20 23:46:29'),
(2, 'Validación Multi-Firma', 'Requiere múltiples firmas para validar el documento', 1, '2025-11-20 23:46:29', '2025-11-20 23:46:29'),
(3, 'Vencimiento Automático', 'Marca documentos como vencidos después de un período', 1, '2025-11-20 23:46:29', '2025-11-20 23:46:29'),
(4, 'Notificación en Cadena', 'Envía notificaciones automáticas según eventos', 1, '2025-11-20 23:46:29', '2025-11-20 23:46:29');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_doc_tipos_documento`
--

DROP TABLE IF EXISTS `gj_doc_tipos_documento`;
CREATE TABLE IF NOT EXISTS `gj_doc_tipos_documento` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_doc_tipos_documento`
--

INSERT INTO `gj_doc_tipos_documento` (`id`, `name`) VALUES
(2, 'Acta de reunión'),
(3, 'Certificado'),
(1, 'Estatuto de conformacion');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_acceso_ajuntas`
--

DROP TABLE IF EXISTS `gj_ju_acceso_ajuntas`;
CREATE TABLE IF NOT EXISTS `gj_ju_acceso_ajuntas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_junta` int NOT NULL,
  `id_user` bigint UNSIGNED NOT NULL,
  `expires_at` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `user_app_user_id_app_id_unique` (`id_junta`,`id_user`),
  KEY `user_app_app_id_foreign` (`id_user`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gj_ju_acceso_ajuntas`
--

INSERT INTO `gj_ju_acceso_ajuntas` (`id`, `id_junta`, `id_user`, `expires_at`, `created_at`, `updated_at`) VALUES
(1, 3, 2, '2025-12-04 21:33:00', '2025-11-21 02:33:38', '2025-11-21 02:33:38'),
(2, 4, 3, '2026-05-23 22:16:00', '2025-11-21 03:16:14', '2025-11-21 03:16:14'),
(3, 5, 3, NULL, '2025-11-21 03:19:08', '2025-11-21 03:19:08'),
(4, 5, 2, NULL, '2025-11-21 03:22:46', '2025-11-21 03:22:46'),
(5, 4, 9, NULL, '2025-11-21 05:07:18', '2025-11-21 05:07:18'),
(6, 5, 9, NULL, '2025-11-21 05:11:03', '2025-11-21 05:11:03');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_estados_miembro`
--

DROP TABLE IF EXISTS `gj_ju_estados_miembro`;
CREATE TABLE IF NOT EXISTS `gj_ju_estados_miembro` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_estados_miembro`
--

INSERT INTO `gj_ju_estados_miembro` (`id`, `name`) VALUES
(1, 'Activo'),
(2, 'Retirado');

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
  `direccion` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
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
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_juntas`
--

INSERT INTO `gj_ju_juntas` (`id`, `name`, `id_tipo_junta`, `direccion`, `id_ciudad`, `id_comuna`, `id_barrio`, `id_vereda`, `id_corregimiento`, `id_zona`, `id_localidad`, `id_estado_junta`, `lat`, `log`, `created_at`, `updated_at`) VALUES
(1, 'jac terrorn', 2, 'carre 1', 886, 1, NULL, NULL, NULL, 1, NULL, 1, '3.453022', '-76.539280', '2025-11-19 22:45:37', '2025-11-19 22:45:37'),
(2, 'JAC Barrio San Antonio', 2, 'Calle 2 # 4-56', 886, 3, NULL, NULL, NULL, NULL, 1, 1, '3.4500', '-76.5400', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(3, 'JAC Barrio El Peñón - editado', 2, 'Carrera 3 Oeste # 2-10 -edit', 886, 3, NULL, NULL, NULL, NULL, NULL, 1, '3.4520', '-76.5450', '2025-11-19 23:21:23', '2025-11-19 23:48:34'),
(4, 'JAL Comuna 19', 1, 'Calle 5 # 60-20', 886, 19, NULL, NULL, NULL, NULL, 2, 1, '3.4200', '-76.5500', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(5, 'JAC Barrio Granada', 2, 'Avenida 9 Norte # 15-30', 886, 2, NULL, NULL, NULL, NULL, 1, 1, '3.4600', '-76.5350', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(6, 'JAC Barrio Versalles', 2, 'Avenida 4 Norte # 20-10', 886, 2, NULL, NULL, NULL, NULL, 1, 2, '3.4650', '-76.5300', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(7, 'JAC Barrio Siloé', 2, 'Calle 1 # 50-10', 886, 20, NULL, NULL, NULL, NULL, 2, 1, '3.4300', '-76.5600', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(8, 'JAL Comuna 2', 1, 'Avenida 6 Norte # 25-10', 886, 2, NULL, NULL, NULL, NULL, 1, 1, '3.4700', '-76.5250', '2025-11-19 23:21:23', '2025-11-19 23:21:23'),
(10, 'prueba', 2, 'cra 39 a 22', 886, 12, NULL, NULL, NULL, NULL, NULL, 1, '3.429833', '-76.500600', '2025-11-20 03:49:57', '2025-11-20 03:49:57');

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
-- Estructura de tabla para la tabla `gj_ju_miembros`
--

DROP TABLE IF EXISTS `gj_ju_miembros`;
CREATE TABLE IF NOT EXISTS `gj_ju_miembros` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_ciudadano` bigint UNSIGNED NOT NULL,
  `id_junta` int NOT NULL,
  `id_tipo_miembro` int NOT NULL,
  `fecha_inscripcion` date NOT NULL,
  `anexo_cedula` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `anexo_foto` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `id_user_registra` bigint UNSIGNED NOT NULL,
  `id_estado_miembro` int NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_ciudadano_2` (`id_ciudadano`,`id_junta`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `id_junta` (`id_junta`),
  KEY `id_user_registra` (`id_user_registra`),
  KEY `id_estado_miembro` (`id_estado_miembro`),
  KEY `id_tipo_miembro` (`id_tipo_miembro`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_miembros`
--

INSERT INTO `gj_ju_miembros` (`id`, `id_ciudadano`, `id_junta`, `id_tipo_miembro`, `fecha_inscripcion`, `anexo_cedula`, `anexo_foto`, `id_user_registra`, `id_estado_miembro`, `created_at`, `updated_at`) VALUES
(1, 1, 5, 1, '2025-11-19', NULL, 'documentos/miembros/fotos/kN3Bfrm93aQtQt10YwfmRtTfRdPK8SwZfrYFNXQ8.jpg', 3, 1, '2025-11-20 03:43:32', '2025-11-20 03:43:32'),
(2, 5, 4, 1, '2025-11-19', NULL, 'documentos/miembros/fotos/j6diWUioDGIhHOexyJiINc8mT7uE3nGNvnUfMqbC.jpg', 3, 1, '2025-11-20 04:18:05', '2025-11-20 04:18:05'),
(8, 2, 4, 2, '2025-11-20', 'documentos/miembros/cedulas/CAbsJcrMtb4gfH9POw40gpT77UZsNeLN9tvAkMsy.pdf', 'documentos/miembros/fotos/lb82Fg8xP0bzmGdWAJ22cBjZQKO9RjfULjTvNPZO.jpg', 3, 1, '2025-11-20 15:12:57', '2025-11-20 15:12:57'),
(9, 128, 5, 1, '2025-11-20', NULL, NULL, 3, 1, '2025-11-20 17:39:48', '2025-11-20 17:39:48'),
(10, 116, 5, 1, '2025-11-20', NULL, 'documentos/miembros/fotos/hwQB6qAd0tFXhkSGf9sDeFRqGtfD2Vo27w4kUeU0.png', 3, 1, '2025-11-20 18:45:50', '2025-11-20 18:45:50');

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
(2, 'JAC'),
(1, 'JAL');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gj_ju_tipos_miembro`
--

DROP TABLE IF EXISTS `gj_ju_tipos_miembro`;
CREATE TABLE IF NOT EXISTS `gj_ju_tipos_miembro` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gj_ju_tipos_miembro`
--

INSERT INTO `gj_ju_tipos_miembro` (`id`, `name`) VALUES
(1, 'Afiliado JAC'),
(2, 'Edil/Edilesa JAL'),
(3, 'Funcionario JAL');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_alertas_tempranas`
--

DROP TABLE IF EXISTS `gup_alertas_tempranas`;
CREATE TABLE IF NOT EXISTS `gup_alertas_tempranas` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tipo_alerta` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Tipo de alerta: cobertura_salud, pobreza_multidimensional, etc.',
  `descripcion` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Descripción detallada de la alerta',
  `nivel_prioridad` enum('alta','media','baja') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'media' COMMENT 'Nivel de prioridad de la alerta',
  `estado` enum('activa','en_proceso','resuelta','descartada') CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activa' COMMENT 'Estado actual de la alerta',
  `datos_adicionales` json DEFAULT NULL COMMENT 'Datos extra en formato JSON',
  `fecha_deteccion` datetime DEFAULT NULL COMMENT 'Fecha en que se detectó la alerta',
  `fecha_resolucion` datetime DEFAULT NULL COMMENT 'Fecha en que se resolvió la alerta',
  `acciones_tomadas` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci COMMENT 'Descripción de las acciones tomadas',
  `id_ciudad` bigint UNSIGNED DEFAULT NULL COMMENT 'Ciudad afectada',
  `id_comunidad` bigint UNSIGNED DEFAULT NULL COMMENT 'Comunidad afectada',
  `usuario_reporta_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Usuario que reporta',
  `usuario_resuelve_id` bigint UNSIGNED DEFAULT NULL COMMENT 'Usuario que resuelve',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gup_alertas_tempranas_tipo_alerta_index` (`tipo_alerta`),
  KEY `gup_alertas_tempranas_nivel_prioridad_index` (`nivel_prioridad`),
  KEY `gup_alertas_tempranas_estado_index` (`estado`),
  KEY `gup_alertas_tempranas_fecha_deteccion_index` (`fecha_deteccion`),
  KEY `gup_alertas_tempranas_estado_nivel_prioridad_index` (`estado`,`nivel_prioridad`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_ciudadanos`
--

DROP TABLE IF EXISTS `gup_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_ciudadanos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `1er_nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `2do_nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `1er_apellido` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `2do_apellido` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tipo_identificacion_id` bigint UNSIGNED NOT NULL,
  `numero_identificacion` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_nacimiento` date DEFAULT NULL,
  `genero_id` bigint UNSIGNED NOT NULL,
  `pais_residencia_id` bigint UNSIGNED NOT NULL,
  `id_departamento` int DEFAULT NULL,
  `id_ciudad_reside` int DEFAULT NULL,
  `id_zona` int DEFAULT NULL,
  `id_comuna` int DEFAULT NULL,
  `id_corregimiento` int DEFAULT NULL,
  `id_veredad` int DEFAULT NULL,
  `id_barrio` int DEFAULT NULL,
  `direccion` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `numero_contacto` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ocupacion_id` bigint UNSIGNED NOT NULL,
  `id_estado_civil` int DEFAULT NULL,
  `id_grupo_etnico` int DEFAULT NULL,
  `id_comunidades_asociacion` int DEFAULT NULL,
  `id_nivel_educativo` int DEFAULT NULL,
  `id_nivel_ingresos` int DEFAULT NULL,
  `id_situacion_laboral` int DEFAULT NULL,
  `id_regimen_salud` int DEFAULT NULL,
  `id_pension` int DEFAULT NULL COMMENT 'colp, NO afiliado, AFP',
  `id_usuario_registro` bigint UNSIGNED NOT NULL,
  `id_estado_ciudadano` int NOT NULL,
  `id_discapacidad` int DEFAULT NULL,
  `estrato` int DEFAULT NULL,
  `observacion` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personas_numero_identificacion_unique` (`numero_identificacion`,`tipo_identificacion_id`) USING BTREE,
  KEY `personas_tipo_identificacion_id_foreign` (`tipo_identificacion_id`),
  KEY `personas_pais_residencia_id_foreign` (`pais_residencia_id`),
  KEY `personas_genero_id_foreign` (`genero_id`),
  KEY `personas_ocupacion_id_foreign` (`ocupacion_id`),
  KEY `id_cidudad_reside` (`id_ciudad_reside`),
  KEY `2do_nombre` (`2do_nombre`),
  KEY `1er_apellido` (`1er_apellido`),
  KEY `2do_apellido` (`2do_apellido`),
  KEY `id_departamento` (`id_departamento`),
  KEY `id_corregimiento` (`id_corregimiento`),
  KEY `id_veredad` (`id_veredad`),
  KEY `id_estado_civil` (`id_estado_civil`),
  KEY `id_grupo_etnico` (`id_grupo_etnico`),
  KEY `id_comunidades_asociacion` (`id_comunidades_asociacion`),
  KEY `id_nivel_educativo` (`id_nivel_educativo`),
  KEY `id_nivel_ingresos` (`id_nivel_ingresos`),
  KEY `id_situacion_laboral` (`id_situacion_laboral`),
  KEY `id_regimen_salud` (`id_regimen_salud`),
  KEY `id_pension` (`id_pension`),
  KEY `id_zona` (`id_zona`),
  KEY `id_usuario_registro` (`id_usuario_registro`),
  KEY `id_estado_ciudadano` (`id_estado_ciudadano`),
  KEY `id_discapacidad` (`id_discapacidad`)
) ENGINE=InnoDB AUTO_INCREMENT=157 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_ciudadanos`
--

INSERT INTO `gup_ciudadanos` (`id`, `1er_nombre`, `2do_nombre`, `1er_apellido`, `2do_apellido`, `tipo_identificacion_id`, `numero_identificacion`, `fecha_nacimiento`, `genero_id`, `pais_residencia_id`, `id_departamento`, `id_ciudad_reside`, `id_zona`, `id_comuna`, `id_corregimiento`, `id_veredad`, `id_barrio`, `direccion`, `numero_contacto`, `email`, `ocupacion_id`, `id_estado_civil`, `id_grupo_etnico`, `id_comunidades_asociacion`, `id_nivel_educativo`, `id_nivel_ingresos`, `id_situacion_laboral`, `id_regimen_salud`, `id_pension`, `id_usuario_registro`, `id_estado_ciudadano`, `id_discapacidad`, `estrato`, `observacion`, `created_at`, `updated_at`) VALUES
(1, 'ALEXANDER', NULL, 'GAMBOA', 'PATIÑO', 1, '94073365', '1983-07-30', 2, 9, 31, 886, 2, 1, NULL, NULL, 96, 'cra 47', '3167631720', 'alexandergamboa00@gmail.com', 2, 1, 1, 2, 1, 3, 2, 2, 1, 5, 1, 7, 1, NULL, '2025-09-29 14:43:22', '2025-10-10 22:15:14'),
(2, 'VIRGINIA', NULL, 'VALVERDE', 'VALENCIA', 1, '29228548', '1981-08-14', 1, 9, 31, 886, 1, 1, 2, NULL, 1, 'carrera 47b # 6 sur 19', '3176440944', 'virval@gmail.com', 2, 3, 2, 7, 11, 3, 1, 1, 2, 5, 1, 2, 1, NULL, '2025-09-29 15:01:07', '2025-10-11 04:29:49'),
(3, 'RUTH', NULL, 'PATIÑO', 'CAICEDO', 1, '31381733', '1963-08-17', 1, 9, 31, 886, NULL, 1, 3, NULL, 3, 'xxxx', '3235481265', 'rucapa@gmail.com', 5, 2, 1, 1, 1, 2, 1, 1, 1, 5, 1, 0, 0, '', '2025-09-30 13:04:51', '2025-10-01 01:53:20'),
(4, 'pepito', 'juanito', 'gomez', 'angulo', 1, '29', '1990-12-01', 2, 9, 31, 886, NULL, 6, NULL, NULL, NULL, NULL, '32334455', 'pepito@gomez', 2, 3, NULL, NULL, NULL, NULL, NULL, NULL, NULL, 5, 1, 2, 1, NULL, '2025-10-01 12:52:49', '2025-11-13 01:21:07'),
(5, 'juliana2', 'casandra', 'alvarez', 'gonzales', 1, '94', '1980-10-10', 1, 9, 31, 886, 1, 8, NULL, NULL, NULL, 'carrera 47b # 6 sur 19', '349034309', 'a@casandra.com', 2, 1, 1, 2, NULL, 3, 3, 2, 1, 5, 1, 6, 3, 'dsfafadfsa', '2025-10-10 14:49:03', '2025-11-02 19:11:25'),
(6, 'laura', 'ana', 'sanchez', 'medina', 5, '11122234234', '2020-10-10', 1, 9, 31, NULL, 1, 2, NULL, NULL, NULL, 'carrera 47b # 6 sur 19', '322093498', 'me@m.com', 1, 4, 3, 2, 9, 2, 2, 2, 1, 5, 1, 3, 5, 'ninguna', '2025-10-10 17:07:06', '2025-10-11 02:25:36'),
(7, 'JORGE', 'ENRIQUE', 'SOTO', 'LOPEZ', 1, '79845123', '1970-05-15', 2, 9, 31, 886, 2, 2, NULL, NULL, 10, 'Calle 10 # 5-45', '3105551234', 'jorge.soto@ejemplo.com', 3, 3, 1, 1, 11, 4, 1, 2, 1, 5, 1, 0, 3, 'Ninguna', '2025-10-11 09:45:00', '2025-10-11 09:45:00'),
(8, 'MARTHA', NULL, 'RODRIGUEZ', 'GUTIERREZ', 1, '42910765', '1985-11-20', 1, 9, 31, 886, 1, 3, NULL, NULL, 15, 'Av 3 Norte # 18N-21', '3209876543', 'martha.r@mail.co', 4, 1, 2, 7, 10, 3, 2, 1, 2, 5, 1, 2, 2, NULL, '2025-10-11 09:45:10', '2025-10-11 09:45:10'),
(107, 'SIMON', 'LUIS', 'MORALES', 'ZAPATA', 1, '1230000000', '1982-05-15', 2, 9, 31, 886, 2, 1, 1, NULL, 510, 'Calle 100 # 5-45', '3101112233', 'simon.morales@unidatos.co', 3, 3, 1, 1, 11, 4, 1, 2, 1, 5, 1, 0, 3, 'Ninguna', '2025-10-12 05:01:40', '2025-10-12 05:01:40'),
(108, 'VALERIA', NULL, 'ROJAS', 'CORTES', 1, '1230000001', '1995-11-20', 1, 9, 31, 886, 1, 3, NULL, NULL, 515, 'Av 3 Norte # 20N-21', '3202223344', 'valeria.r@ciudadania.net', 4, 1, 2, 7, 10, 3, 2, 1, 2, 5, 1, 2, 2, NULL, '2025-10-12 05:01:50', '2025-10-12 05:01:50'),
(109, 'FABIAN', 'ANDRES', 'MENDOZA', 'VEGA', 1, '1230000002', '1975-02-05', 2, 9, 31, 886, 2, 4, NULL, NULL, 520, 'Diagonal 25 # 11-05', '3003334455', 'fabian.mendoza@govdata.org', 2, 3, 3, 3, 8, 2, 1, 2, 1, 5, 1, 0, 4, 'Observación', '2025-10-12 05:02:00', '2025-10-12 05:02:00'),
(110, 'NOELIA', 'CRISTINA', 'ARANGO', 'URIBE', 1, '1230000003', '1968-09-12', 1, 9, 31, 886, 1, 5, 2, NULL, 525, 'Carrera 50 # 4-10', '3154445566', 'noelia.a@infocitizen.es', 5, 2, 1, 2, 11, 3, 1, 1, 1, 5, 1, 1, 1, NULL, '2025-10-12 05:02:10', '2025-10-12 05:02:10'),
(111, 'OSWALDO', NULL, 'CASTRO', 'SOTO', 1, '1230000004', '1979-01-28', 2, 9, 31, 890, 2, 15, NULL, NULL, 530, 'Calle 70 # 11A-10', '3185556677', 'oswaldo.castro@registro.net', 1, 4, 2, 7, 9, 5, 3, 2, 2, 5, 1, 0, 5, 'Sin novedad', '2025-10-12 05:02:20', '2025-10-12 05:02:20'),
(112, 'MAYA', 'SOFIA', 'LOPEZ', 'DIAZ', 1, '1230000005', '2000-07-03', 1, 9, 31, 890, 1, 16, NULL, NULL, 535, 'Transversal 12 # 5-50', '3146667788', 'maya.l@datospub.co', 2, 1, 1, 1, 10, 2, 2, 1, 1, 5, 1, 0, 3, NULL, '2025-10-12 05:02:30', '2025-10-12 05:02:30'),
(113, 'ERNESTO', NULL, 'VASQUEZ', 'RUIZ', 1, '1230000006', '1955-03-22', 2, 9, 31, 886, 2, 6, 3, 2, 540, 'Carrera 8 # 61-30', '3127778899', 'ernesto.vazquez@micomuna.org', 5, 3, 3, 3, 11, 4, 1, 2, 2, 5, 1, 3, 4, 'Requiere atención', '2025-10-12 05:02:40', '2025-10-12 05:02:40'),
(114, 'KARLA', 'IVONNE', 'GUTIERREZ', 'SERNA', 1, '1230000007', '1973-12-08', 1, 9, 31, 886, 1, 7, NULL, NULL, 545, 'Calle 20 # 16-20', '3178889900', 'karla.g@dataciudad.net', 4, 1, 1, 2, 8, 3, 2, 1, 1, 5, 1, 0, 2, NULL, '2025-10-12 05:02:50', '2025-10-12 05:02:50'),
(115, 'MAXIMILIANO', 'GABRIEL', 'PEREZ', 'GOMEZ', 1, '1230000008', '1998-06-19', 2, 9, 31, 890, 2, 17, NULL, NULL, 550, 'Avenida 6 # 3N-05', '3019990011', 'max.perez@usermail.com', 2, 1, 2, 7, 10, 2, 1, 2, 1, 5, 1, 0, 5, 'Sin observaciones', '2025-10-12 05:03:00', '2025-10-12 05:03:00'),
(116, 'SANDRA', NULL, 'ALVAREZ', 'PINZON', 1, '1230000009', '1961-04-01', 1, 9, 31, 886, 1, 8, 1, 1, 555, 'Carrera 15 # 6-55', '3131112233', 'sandra.a@gestionpub.co', 5, 2, 3, 1, 11, 4, 3, 1, 2, 5, 1, 4, 3, NULL, '2025-10-12 05:03:10', '2025-10-12 05:03:10'),
(117, 'RODRIGO', 'ANDRES', 'RAMIREZ', 'MURILLO', 1, '1230000010', '1975-10-25', 2, 9, 31, 886, 2, 9, NULL, NULL, 560, 'Calle 45 # 3-10', '3192223344', 'rodrigo.r@redciudad.net', 3, 3, 1, 2, 9, 3, 1, 2, 1, 5, 1, 0, 2, 'Datos verificados', '2025-10-12 05:03:20', '2025-10-12 05:03:20'),
(118, 'LUISA', 'FERNANDA', 'MORALES', 'TORRES', 1, '1230000011', '1988-08-14', 1, 9, 31, 890, 1, 18, NULL, NULL, 565, 'Avenida 4 # 11-50', '3163334455', 'luisa.m@miwebciudad.org', 4, 1, 2, 7, 10, 5, 2, 1, 2, 5, 1, 0, 5, NULL, '2025-10-12 05:03:30', '2025-10-12 05:03:30'),
(119, 'IGNACIO', NULL, 'VARGAS', 'DUQUE', 1, '1230000012', '1965-01-01', 2, 9, 31, 886, 2, 10, 2, NULL, 570, 'Calle 8 # 2-90', '3044445566', 'ignacio.vargas@mailsafe.es', 5, 2, 3, 3, 11, 4, 3, 2, 1, 5, 1, 5, 4, 'Pendiente actualizar', '2025-10-12 05:03:40', '2025-10-12 05:03:40'),
(120, 'VALENTINA', 'SOFIA', 'GUTIERREZ', 'SERNA', 1, '1230000013', '1992-03-17', 1, 9, 31, 886, 1, 11, NULL, NULL, 575, 'Carrera 30 # 3-15', '3115556677', 'val.gutierrez@datasocial.com', 2, 3, 1, 1, 8, 2, 1, 1, 1, 5, 1, 0, 1, NULL, '2025-10-12 05:03:50', '2025-10-12 05:03:50'),
(121, 'JAIME', 'DAVID', 'CASTILLO', 'MORALES', 1, '1230000014', '1980-06-21', 2, 9, 31, 890, 2, 15, NULL, NULL, 580, 'Calle 3 # 8N-30', '3176667788', 'jaime.castillo@unireg.co', 3, 1, 2, 2, 10, 3, 2, 2, 2, 5, 1, 0, 6, 'dsfafadfsa', '2025-10-12 05:04:00', '2025-10-12 05:04:00'),
(122, 'GLADYS', NULL, 'DIAZ', 'MONSALVE', 1, '1230000015', '1963-11-05', 1, 9, 31, 886, 1, 12, 3, 1, 585, 'Diagonal 70 # 2-40', '3207778899', 'gladys.d@inforedes.net', 4, 4, 3, 7, 11, 4, 1, 1, 1, 5, 1, 6, 2, 'ninguna', '2025-10-12 05:04:10', '2025-10-12 05:04:10'),
(123, 'SAUL', 'ANTONIO', 'PINEDA', 'RUIZ', 1, '1230000016', '1990-12-30', 2, 9, 31, 886, 2, 13, NULL, NULL, 590, 'Carrera 1 # 31-01', '3008889900', 'saul.pineda@webpublica.org', 2, 3, 1, 1, 8, 2, 2, 2, 1, 5, 1, 0, 3, NULL, '2025-10-12 05:04:20', '2025-10-12 05:04:20'),
(124, 'EUGENIA', 'PATRICIA', 'VARGAS', 'DUQUE', 1, '1230000017', '1977-02-10', 1, 9, 31, 890, 1, 19, NULL, NULL, 595, 'Calle 50 # 11-20', '3159990011', 'eugenia.v@datamunicipal.es', 5, 1, 2, 2, 10, 3, 1, 1, 2, 5, 1, 2, 5, 'Sin novedad', '2025-10-12 05:04:30', '2025-10-12 05:04:30'),
(125, 'CRISTOBAL', NULL, 'GARCIA', 'SUAREZ', 1, '1230000018', '1958-04-29', 2, 9, 31, 886, 2, 14, 1, 2, 600, 'Avenida 8 # 6-60', '3181112233', 'cristobal.g@ciudadsegura.com', 3, 2, 3, 7, 11, 5, 3, 2, 1, 5, 1, 0, 4, NULL, '2025-10-12 05:04:40', '2025-10-12 05:04:40'),
(126, 'NANCY', 'LILIANA', 'HERNANDEZ', 'MEJIA', 1, '1230000019', '1983-09-07', 1, 9, 31, 886, 1, 1, NULL, NULL, 605, 'Carrera 6 # 26-15', '3042223344', 'nancy.h@redsocialgov.co', 2, 3, 1, 1, 8, 2, 2, 1, 1, 5, 1, 7, 1, 'Datos incompletos', '2025-10-12 05:04:50', '2025-10-12 05:04:50'),
(127, 'TOMAS', NULL, 'MOLINA', 'ROJAS', 1, '1230000020', '1999-05-18', 2, 9, 31, 890, 2, 16, NULL, NULL, 610, 'Calle 100 # 2-80', '3113334455', 'tomas.m@infovital.net', 4, 1, 2, 2, 10, 3, 1, 2, 2, 5, 1, 0, 6, NULL, '2025-10-12 05:05:00', '2025-10-12 05:05:00'),
(128, 'ISABELA', 'CRISTINA', 'ACOSTA', 'MEJIA', 1, '1230000021', '1970-07-27', 1, 9, 31, 886, 1, 11, NULL, NULL, 6, 'Avenida Las Américas # 13-34', '3164445566', 'isabela.a@mipueblo.org', 5, 4, 3, 7, 11, 4, 2, 1, 1, 5, 1, 2, 3, 'OK', '2025-10-12 05:05:10', '2025-11-02 19:09:46'),
(129, 'ADRIAN', 'JOSE', 'OSPINA', 'RUIZ', 1, '1230000022', '1993-01-14', 2, 9, 31, 886, 2, 3, NULL, NULL, 620, 'Transversal 50 # 9-10', '3005556677', 'adrian.o@ejemplo-reg.es', 3, 3, 1, 1, 9, 2, 1, 2, 1, 5, 1, 0, 2, NULL, '2025-10-12 05:05:20', '2025-10-12 05:05:20'),
(130, 'PAULA', 'ANDREA', 'GIRALDO', 'SANCHEZ', 1, '1230000023', '1987-03-05', 1, 9, 31, 890, 1, 17, NULL, NULL, 625, 'Carrera 7 # 8-77', '3156667788', 'paula.giraldo@info-publica.com', 4, 1, 2, 2, 10, 5, 3, 1, 2, 5, 1, 3, 5, 'dsfafadfsa', '2025-10-12 05:05:30', '2025-10-12 05:05:30'),
(131, 'DARIO', 'FERNANDO', 'CALDERON', 'DUQUE', 1, '1230000024', '1960-10-09', 2, 9, 31, 886, 2, 4, 2, 2, 630, 'Calle 9 # 2-10', '3127778899', 'dario.calderon@govmail.co', 5, 4, 3, 7, 11, 4, 1, 2, 1, 5, 1, 0, 4, 'ninguna', '2025-10-12 05:05:40', '2025-10-12 05:05:40'),
(132, 'CLAUDIA', 'ALEJANDRA', 'SIERRA', 'GARCIA', 1, '1230000025', '1974-04-20', 1, 9, 31, 886, 1, 5, NULL, NULL, 635, 'Avenida 2 # 21-55', '3108889900', 'claudia.sierra@data-local.net', 2, 2, 1, 1, 8, 3, 2, 1, 1, 5, 1, 2, 2, NULL, '2025-10-12 05:05:50', '2025-10-12 05:05:50'),
(133, 'CAMILO', 'RAUL', 'MORA', 'NIETO', 1, '1230000026', '1989-08-01', 2, 9, 31, 890, 2, 18, NULL, NULL, 640, 'Carrera 10 # 6-05', '3149990011', 'camilo.mora@miorg.org', 3, 1, 2, 2, 10, 2, 1, 2, 2, 5, 1, 0, 5, 'Observación', '2025-10-12 05:06:00', '2025-10-12 05:06:00'),
(134, 'NATALIA', 'LIZETH', 'BLANCO', 'GUZMAN', 1, '1230000027', '1967-02-14', 1, 9, 31, 886, 1, 6, 3, 2, 645, 'Calle 60 # 4-25', '3171112233', 'nat.blanco@gestion-id.es', 5, 3, 3, 7, 11, 4, 3, 1, 1, 5, 1, 4, 4, NULL, '2025-10-12 05:06:10', '2025-10-12 05:06:10'),
(135, 'FELIX', 'CARLOS', 'CRUZ', 'PRIETO', 1, '1230000028', '1997-11-23', 2, 9, 31, 886, 2, 7, NULL, NULL, 650, 'Transversal 3 # 2-1', '3012223344', 'felix.cruz@info-citizen.com', 2, 1, 1, 1, 8, 2, 2, 2, 1, 5, 1, 0, 3, 'Sin observaciones', '2025-10-12 05:06:20', '2025-10-12 05:06:20'),
(136, 'MARIA', 'VALENTINA', 'JIMENEZ', 'PALACIOS', 1, '1230000029', '1984-05-19', 1, 9, 31, 890, 1, 19, NULL, NULL, 655, 'Carrera 5 # 11-10', '3133334455', 'maria.j@red-gov.co', 4, 4, 2, 2, 10, 5, 1, 1, 2, 5, 1, 6, 6, 'dsfafadfsa', '2025-10-12 05:06:30', '2025-10-12 05:06:30'),
(137, 'JORGE', 'JAVIER', 'VASQUEZ', 'ESCOBAR', 1, '1230000030', '1969-12-10', 2, 9, 31, 886, 2, 8, 1, 1, 660, 'Calle 7 # 2-50', '3004445566', 'jorge.v@citydata.net', 5, 2, 3, 7, 11, 4, 3, 2, 1, 5, 1, 0, 1, 'ninguna', '2025-10-12 05:06:40', '2025-10-12 05:06:40'),
(138, 'SARA', NULL, 'SUAREZ', 'MENDOZA', 1, '1230000031', '1976-06-25', 1, 9, 31, 886, 1, 9, NULL, NULL, 665, 'Avenida 6N # 3-30', '3115556677', 'sara.suarez@info.org', 2, 3, 1, 1, 9, 3, 2, 1, 1, 5, 1, 2, 3, 'OK', '2025-10-12 05:06:50', '2025-10-12 05:06:50'),
(139, 'ARMANDO', 'MIGUEL', 'GOMEZ', 'RIVERA', 1, '1230000032', '1996-03-09', 2, 9, 31, 890, 2, 15, NULL, NULL, 670, 'Carrera 10 # 71-10', '3136667788', 'armando.gomez@regnacional.es', 3, 1, 2, 2, 10, 2, 1, 2, 2, 5, 1, 0, 6, 'Datos verificados', '2025-10-12 05:07:00', '2025-10-12 05:07:00'),
(140, 'MARTHA', 'CAROLINA', 'SALAZAR', 'PINZON', 1, '1230000033', '1962-07-16', 1, 9, 31, 886, 1, 10, 3, 2, 675, 'Calle 34 # 5-50', '3207778899', 'martha.s@userdb.com', 4, 4, 3, 3, 11, 5, 3, 1, 1, 5, 1, 1, 2, NULL, '2025-10-12 05:07:10', '2025-10-12 05:07:10'),
(141, 'GONZALO', NULL, 'PALACIOS', 'VELEZ', 1, '1230000034', '1978-01-22', 2, 9, 31, 886, 2, 11, NULL, NULL, 680, 'Avenida 7 # 2-11', '3008889900', 'gonzalo.p@citymail.co', 5, 3, 1, 1, 9, 4, 1, 2, 1, 5, 1, 0, 4, 'Pendiente actualizar', '2025-10-12 05:07:20', '2025-10-12 05:07:20'),
(142, 'LEIDY', 'MARCELA', 'DUARTE', 'MORA', 1, '1230000035', '1981-04-03', 1, 9, 31, 890, 1, 16, NULL, NULL, 685, 'Carrera 50 # 16-20', '3159990011', 'leidy.d@dataregional.net', 2, 1, 2, 7, 10, 3, 2, 1, 2, 5, 1, 5, 5, 'Sin novedad', '2025-10-12 05:07:30', '2025-10-12 05:07:30'),
(143, 'JULIO', 'CESAR', 'PARDO', 'GUZMAN', 1, '1230000036', '1959-09-06', 2, 9, 31, 886, 2, 12, 2, NULL, 690, 'Calle 1 # 11-01', '3181112233', 'julio.pardo@regpublico.org', 3, 4, 3, 3, 11, 5, 3, 2, 1, 5, 1, 0, 1, 'dsfafadfsa', '2025-10-12 05:07:40', '2025-10-12 05:07:40'),
(144, 'SILVIA', NULL, 'MUÑOZ', 'RESTREPO', 1, '1230000037', '1972-11-28', 1, 9, 31, 886, 1, 13, NULL, NULL, 695, 'Avenida 10 # 4-30', '3042223344', 'silvia.m@datauser.es', 4, 2, 1, 1, 9, 2, 1, 1, 1, 5, 1, 3, 3, 'ninguna', '2025-10-12 05:07:50', '2025-10-12 05:07:50'),
(145, 'JUAN', 'PABLO', 'ESCOBAR', 'TORRES', 1, '1230000038', '1994-02-07', 2, 9, 31, 890, 2, 17, NULL, NULL, 700, 'Carrera 20 # 7-10', '3113334455', 'juan.p@infosocial.com', 2, 3, 2, 2, 8, 3, 2, 2, 2, 5, 1, 0, 6, NULL, '2025-10-12 05:08:00', '2025-10-12 05:08:00'),
(146, 'VERONICA', 'ANDREA', 'DIAZ', 'OSPINA', 1, '1230000039', '1986-08-04', 1, 9, 31, 886, 1, 14, 3, 1, 705, 'Calle 40 # 2-5', '3174445566', 'veronica.d@comunal.co', 5, 1, 3, 7, 10, 4, 1, 1, 1, 5, 1, 2, 2, 'Datos verificados', '2025-10-12 05:08:10', '2025-10-12 05:08:10'),
(147, 'MIGUEL', NULL, 'ROJAS', 'SILVA', 1, '1230000040', '1966-03-21', 2, 9, 31, 886, 2, 1, NULL, NULL, 710, 'Avenida 3 # 26-25', '3005556677', 'miguel.r@datanew.net', 3, 4, 1, 1, 11, 5, 3, 2, 1, 5, 1, 0, 4, NULL, '2025-10-12 05:08:20', '2025-10-12 05:08:20'),
(148, 'LAURA', 'MILENA', 'GUTIERREZ', 'PEREZ', 1, '1230000041', '1991-10-13', 1, 9, 31, 890, 1, 18, NULL, NULL, 715, 'Carrera 10 # 51-01', '3146667788', 'laura.g@userinfo.org', 4, 3, 2, 2, 9, 2, 2, 1, 2, 5, 1, 4, 5, 'Sin novedad', '2025-10-12 05:08:30', '2025-10-12 05:08:30'),
(149, 'OSCAR', NULL, 'LOZANO', 'HERRERA', 1, '1230000042', '1975-04-05', 2, 9, 31, 886, 2, 2, 1, 2, 720, 'Calle 2 # 9-30', '3187778899', 'oscar.l@gobdata.es', 5, 1, 3, 7, 11, 3, 1, 1, 1, 5, 1, 0, 1, 'dsfafadfsa', '2025-10-12 05:08:40', '2025-10-12 05:08:40'),
(150, 'GABRIELA', 'DEL PILAR', 'GOMEZ', 'ACOSTA', 1, '1230000043', '1982-07-29', 1, 9, 31, 886, 1, 3, NULL, NULL, 725, 'Avenida 4 # 11-10', '3048889900', 'gabriela.g@redlocal.com', 2, 4, 1, 1, 8, 4, 3, 2, 2, 5, 1, 6, 3, 'ninguna', '2025-10-12 05:08:50', '2025-10-12 05:08:50'),
(151, 'ALBERTO', NULL, 'DIAZ', 'MOLINA', 1, '1230000044', '1964-11-16', 2, 9, 31, 890, 2, 15, 3, 1, 730, 'Carrera 30 # 2-5', '3119990011', 'alberto.d@info-db.co', 3, 2, 2, 2, 11, 5, 1, 1, 1, 5, 1, 0, 6, NULL, '2025-10-12 05:09:00', '2025-10-12 05:09:00'),
(152, 'PATRICIA', 'LIZETH', 'MARTINEZ', 'TORRES', 1, '1230000045', '1971-02-02', 1, 9, 31, 886, 1, 4, NULL, NULL, 735, 'Calle 5 # 4-50', '3171112233', 'patricia.m@datashare.net', 4, 1, 3, 7, 10, 3, 2, 2, 1, 5, 1, 1, 2, 'Observación', '2025-10-12 05:09:10', '2025-10-12 05:09:10'),
(153, 'ESTEBAN', NULL, 'CASTAÑO', 'GOMEZ', 1, '1230000046', '1990-09-24', 2, 9, 31, 886, 2, 5, NULL, NULL, 740, 'Transversal 7 # 16-20', '3002223344', 'esteban.c@ciudadonline.org', 2, 3, 1, 1, 8, 2, 1, 1, 2, 5, 1, 0, 4, NULL, '2025-10-12 05:09:20', '2025-10-12 05:09:20'),
(154, 'MARCIA', 'EUGENIA', 'VASQUEZ', 'RODRIGUEZ', 1, '1230000047', '1956-12-07', 1, 9, 31, 890, 1, 19, 2, 2, 745, 'Carrera 25 # 2-1', '3153334455', 'marcia.v@govmail.es', 5, 4, 2, 2, 11, 4, 3, 2, 1, 5, 1, 3, 5, 'Sin observaciones', '2025-10-12 05:09:30', '2025-10-12 05:09:30'),
(155, 'JAVIER', 'SEBASTIAN', 'MONTOYA', 'SANCHEZ', 1, '1230000048', '1973-03-12', 2, 9, 31, 886, 2, 6, NULL, NULL, 750, 'Calle 10 # 7-60', '3124445566', 'javier.m@info-pais.com', 3, 1, 3, 7, 9, 3, 2, 1, 1, 5, 1, 0, 3, 'dsfafadfsa', '2025-10-12 05:09:40', '2025-10-12 05:09:40'),
(156, 'ROCIO', NULL, 'HERRERA', 'BLANCO', 1, '1230000049', '1980-10-02', 1, 9, 31, 886, 1, 7, 1, 1, 755, 'Avenida 5 # 31-10', '3175556677', 'rocio.h@dataindex.co', 4, 3, 1, 1, 10, 5, 1, 2, 2, 5, 1, 6, 1, 'ninguna', '2025-10-12 05:09:50', '2025-10-12 05:09:50');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_c_comunidades`
--

DROP TABLE IF EXISTS `gup_c_comunidades`;
CREATE TABLE IF NOT EXISTS `gup_c_comunidades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `nit_identificacion` varchar(30) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_fundacion` date DEFAULT NULL,
  `tiene_personeria_juridica` tinyint(1) DEFAULT NULL,
  `lengua_materna` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tradiciones_culturales` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `sitios_interes_cultural` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `direccion_sede` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `correo_contacto` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `representante` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_tipo_comunidad` int NOT NULL,
  `latitud` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `longitud` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  UNIQUE KEY `name` (`id`),
  UNIQUE KEY `name_2` (`name`),
  UNIQUE KEY `nit_identificacion` (`nit_identificacion`),
  KEY `id_tipo_comunidad` (`id_tipo_comunidad`),
  KEY `latitud` (`latitud`),
  KEY `longitud` (`longitud`)
) ENGINE=InnoDB AUTO_INCREMENT=12 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_c_comunidades`
--

INSERT INTO `gup_c_comunidades` (`id`, `name`, `nit_identificacion`, `fecha_fundacion`, `tiene_personeria_juridica`, `lengua_materna`, `tradiciones_culturales`, `sitios_interes_cultural`, `direccion_sede`, `correo_contacto`, `representante`, `id_tipo_comunidad`, `latitud`, `longitud`, `created_at`, `updated_at`) VALUES
(1, 'Resguardo Indígena Nasa Chambirá', '900123456-1', '1994-08-15', 1, 'Nasa Yuwe', 'Rituales ancestrales, medicina tradicional, tejidos artesanales, música autóctona con instrumentos como flautas y tambores', 'Tulpa ceremonial, Casa del cabildo, Sitios sagrados en la montaña, Áreas de cultivo tradicional', 'Vereda El Placer, Florida, Valle del Cauca', 'cabildo.chambira@gmail.com', 'José Antonio Velasco Güetio', 1, '3.3278', '-76.2364', NULL, NULL),
(2, 'Cabildo Indígena Emberá Chamí de Cali', '900234567-2', '1998-03-20', 1, 'Emberá', 'Artesanías en chaquira, cestería, danzas tradicionales, medicina ancestral con plantas sagradas', 'Centro cultural Emberá, Maloca comunitaria, Área de artesanías', 'Calle 70 # 3-00, Comuna 18, Cali', 'embera.cali@hotmail.com', 'María Domicó Chiripua', 1, '3.3951', '-76.5381', NULL, NULL),
(3, 'Resguardo Indígena Nasa de Canoas', '900345678-3', '1992-11-10', 1, 'Nasa Yuwe', 'Fiestas del maíz, rituales de siembra y cosecha, medicina tradicional, tejido en telar', 'Montaña sagrada de Canoas, Casa del Cabildo, Huertas comunitarias', 'Corregimiento de Canoas, Santander de Quilichao', 'cabildo.canoas@yahoo.com', 'Pedro Nel Yatacué', 1, '3.1167', '-76.5167', NULL, NULL),
(4, 'Consejo Comunitario de Buenaventura', '800456789-4', '1995-07-12', 1, 'Español', 'Currulao, marimba, chirimía, festivales de música del Pacífico, gastronomía con pescado y coco', 'Casa de la Cultura Afro, Muelle turístico, Playas tradicionales', 'Calle 2 # 1A-08, Barrio La Playita, Buenaventura', 'consejo.buenaventura@gmail.com', 'Luis Alberto Rentería Palacios', 2, '3.8803', '-77.0314', NULL, NULL),
(5, 'Comunidad Afro del Distrito de Aguablanca - Cali', '900567890-5', '2001-05-18', 1, 'Español', 'Festivales de salsa, música urbana, danzas afro, gastronomía del Pacífico, peluquería afro', 'Parque del Obrero, Plazoleta de las Américas, Centro cultural', 'Carrera 48 # 19-50, Comuna 13, Cali', 'afroaguablanca@hotmail.com', 'Sandra Milena Mina Córdoba', 2, '3.3924', '-76.4977', NULL, NULL),
(6, 'Junta de Acción Comunal Barrio San Fernando', '900678901-6', '1985-09-25', 1, 'Español', 'Festivales barriales, bazares, campeonatos deportivos, novenas navideñas', 'Salón comunal, Parque infantil, Cancha deportiva', 'Calle 23 # 8-45, Barrio San Fernando, Cali', 'jac.sanfernando@gmail.com', 'Roberto Carlos Martínez López', 3, '3.4270', '-76.5205', NULL, NULL),
(7, 'Junta de Acción Comunal Ciudad Jardín', '900789012-7', '1978-02-14', 1, 'Español', 'Ferias comunitarias, eventos culturales, grupos de adulto mayor, escuelas deportivas', 'Centro comunitario, Parque lineal, Biblioteca comunitaria', 'Avenida 4 Norte # 23N-30, Ciudad Jardín, Cali', 'jac.ciudadjardin@yahoo.com', 'Gloria Patricia Ramírez Sánchez', 3, '3.4672', '-76.5324', NULL, NULL),
(8, 'Asociación de Campesinos del Cauca - ACAMCAUCA', '900890123-8', '2003-06-08', 1, 'Español', 'Ferias agropecuarias, trueques comunitarios, mingas, fiestas de la cosecha', 'Mercado campesino, Áreas de producción orgánica, Centro de acopio', 'Km 3 Vía Palmira-Candelaria, Valle del Cauca', 'acamcauca@gmail.com', 'Diego Fernando Muñoz Castro', 4, '3.5394', '-76.3014', NULL, NULL),
(9, 'Asociación de Caficultores de Sevilla', '900901234-9', '1990-04-22', 1, 'Español', 'Festival del café, jornadas de catación, rutas turísticas cafeteras', 'Finca modelo, Beneficiadero comunitario, Museo del café', 'Vereda La Pradera, Sevilla, Valle del Cauca', 'cafesevilla@hotmail.com', 'Carlos Andrés Gómez Henao', 4, '4.2706', '-75.9367', NULL, NULL),
(10, 'Fundación Santamaría - Comunidad LGBTIQ+ Cali', '900012345-0', '2005-06-28', 1, 'Español', 'Marcha del orgullo, festivales de diversidad, espacios de arte drag, talleres de diversidad', 'Centro cultural LGBTIQ+, Biblioteca diversa, Espacios seguros', 'Calle 5 # 38-71, Barrio San Antonio, Cali', 'santamaria.lgbtiq@gmail.com', 'Alejandro Sánchez Ríos', 6, '3.4481', '-76.5374', NULL, '2025-10-12 19:55:23'),
(11, 'comunidad prueba 3', '11111', '1990-10-01', 0, 'español', 'futbol', NULL, 'cra 3', 'a@dfda.com', 'javier hernandez pinillo', 14, '3.43852117', '-76.52837501', '2025-10-12 20:05:14', '2025-10-12 20:05:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_c_tipos_comunidades`
--

DROP TABLE IF EXISTS `gup_c_tipos_comunidades`;
CREATE TABLE IF NOT EXISTS `gup_c_tipos_comunidades` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_c_tipos_comunidades`
--

INSERT INTO `gup_c_tipos_comunidades` (`id`, `name`, `descripcion`) VALUES
(1, 'Junta de Acción Comunal (JAC)', 'Organización cívica y comunitaria de base territorial'),
(2, 'Junta Administradora Local (JAL)', 'Corporación pública de elección popular en las comunas y corregimientos'),
(3, 'Asociación de Padres de Familia', 'Organización de apoyo a instituciones educativas'),
(4, 'Asociación de Mujeres', 'Organizaciones para el fortalecimiento de la participación femenina'),
(5, 'Asociación Juvenil', 'Colectivos y grupos juveniles organizados'),
(6, 'Cabildo Indígena', 'Entidad pública especial de representación de comunidades indígenas'),
(7, 'Consejo Comunitario', 'Organización de comunidades negras, afrocolombianas, raizales y palenqueras'),
(8, 'Asociación de Víctimas', 'Organizaciones de víctimas del conflicto armado'),
(9, 'Asociación de Personas con Discapacidad', 'Organizaciones de inclusión y defensa de derechos'),
(10, 'Fundación u ONG', 'Organización no gubernamental con fines sociales'),
(11, 'Cooperativa', 'Asociación solidaria de carácter económico y social'),
(12, 'Asociación Ambiental', 'Colectivos de protección y gestión del medio ambiente'),
(13, 'Asociación Cultural', 'Organizaciones de promoción cultural, artística y patrimonial'),
(14, 'Asociación Deportiva', 'Clubes o ligas deportivas de carácter comunitario');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_categorias_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_categorias_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_categorias_datos_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_categorias_datos_ciudadanos`
--

INSERT INTO `gup_dt_categorias_datos_ciudadanos` (`id`, `name`) VALUES
(1, 'Demografico'),
(3, 'Derecho Basico'),
(2, 'Socioeconomico');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_datos_ciudadanos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_ciudadano` bigint UNSIGNED NOT NULL,
  `id_categoria_dato` int NOT NULL,
  `id_tipo_dato` int NOT NULL,
  `id_origen_dato` int NOT NULL,
  `file_evidencia` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_estado_dato` int NOT NULL,
  `valor_opcion` int NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `id_ciudadano_2` (`id_ciudadano`,`id_categoria_dato`,`id_tipo_dato`,`id_origen_dato`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `id_categoria_dato` (`id_categoria_dato`),
  KEY `id_tipo_dato` (`id_tipo_dato`),
  KEY `id_origen_dato` (`id_origen_dato`),
  KEY `id_estado_dato` (`id_estado_dato`)
) ENGINE=InnoDB AUTO_INCREMENT=323 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_datos_ciudadanos`
--

INSERT INTO `gup_dt_datos_ciudadanos` (`id`, `id_ciudadano`, `id_categoria_dato`, `id_tipo_dato`, `id_origen_dato`, `file_evidencia`, `id_estado_dato`, `valor_opcion`, `created_at`, `updated_at`) VALUES
(161, 1, 2, 1, 3, '', 1, 10, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(162, 1, 2, 2, 3, '', 1, 18, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(163, 1, 2, 3, 3, '', 1, 20, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(164, 1, 2, 4, 3, '', 1, 24, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(165, 1, 2, 5, 3, '', 1, 28, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(166, 1, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(167, 1, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(168, 1, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(169, 1, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(170, 1, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(171, 1, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(172, 1, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(173, 1, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(174, 1, 3, 14, 3, '', 1, 51, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(175, 1, 3, 15, 3, '', 1, 54, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(176, 1, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(177, 2, 2, 1, 3, '', 1, 8, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(178, 2, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(179, 2, 2, 3, 3, '', 1, 21, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(180, 2, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(181, 2, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(182, 2, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(183, 2, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(184, 2, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(185, 2, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(186, 2, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(187, 2, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(188, 2, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(189, 2, 3, 13, 3, '', 1, 48, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(190, 2, 3, 14, 3, '', 1, 52, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(191, 2, 3, 15, 3, '', 1, 55, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(192, 2, 3, 16, 3, '', 1, 56, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(193, 3, 2, 1, 3, '', 1, 3, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(194, 3, 2, 2, 3, '', 1, 19, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(195, 3, 2, 3, 3, '', 1, 23, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(196, 3, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(197, 3, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(198, 3, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(199, 3, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(200, 3, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(201, 3, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(202, 3, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(203, 3, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(204, 3, 2, 12, 3, '', 1, 45, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(205, 3, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(206, 3, 3, 14, 3, '', 1, 50, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(207, 3, 3, 15, 3, '', 1, 55, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(208, 3, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(209, 4, 2, 1, 3, '', 1, 4, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(210, 4, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(211, 4, 2, 3, 3, '', 1, 22, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(212, 4, 2, 4, 3, '', 1, 26, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(213, 4, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(214, 4, 2, 6, 3, '', 1, 33, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(215, 4, 2, 7, 3, '', 1, 35, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(216, 4, 2, 8, 3, '', 1, 37, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(217, 4, 2, 9, 3, '', 1, 39, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(218, 4, 2, 10, 3, '', 1, 41, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(219, 4, 2, 11, 3, '', 1, 43, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(220, 4, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(221, 4, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(222, 4, 3, 14, 3, '', 1, 53, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(223, 4, 3, 15, 3, '', 1, 55, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(224, 4, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(225, 5, 2, 1, 3, '', 1, 11, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(226, 5, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(227, 5, 2, 3, 3, '', 1, 20, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(228, 5, 2, 4, 3, '', 1, 24, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(229, 5, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(230, 5, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(231, 5, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(232, 5, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(233, 5, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(234, 5, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(235, 5, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(236, 5, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(237, 5, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(238, 5, 3, 14, 3, '', 1, 52, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(239, 5, 3, 15, 3, '', 1, 54, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(240, 5, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(241, 6, 2, 1, 3, '', 1, 9, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(242, 6, 2, 2, 3, '', 1, 18, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(243, 6, 2, 3, 3, '', 1, 21, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(244, 6, 2, 4, 3, '', 1, 24, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(245, 6, 2, 5, 3, '', 1, 29, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(246, 6, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(247, 6, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(248, 6, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(249, 6, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(250, 6, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(251, 6, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(252, 6, 2, 12, 3, '', 1, 45, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(253, 6, 3, 13, 3, '', 1, 48, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(254, 6, 3, 14, 3, '', 1, 53, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(255, 6, 3, 15, 3, '', 1, 54, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(256, 6, 3, 16, 3, '', 1, 56, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(257, 7, 2, 1, 3, '', 1, 10, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(258, 7, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(259, 7, 2, 3, 3, '', 1, 20, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(260, 7, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(261, 7, 2, 5, 3, '', 1, 28, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(262, 7, 2, 6, 3, '', 1, 33, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(263, 7, 2, 7, 3, '', 1, 35, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(264, 7, 2, 8, 3, '', 1, 37, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(265, 7, 2, 9, 3, '', 1, 39, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(266, 7, 2, 10, 3, '', 1, 41, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(267, 7, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(268, 7, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(269, 7, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(270, 7, 3, 14, 3, '', 1, 52, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(271, 7, 3, 15, 3, '', 1, 55, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(272, 7, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(273, 8, 2, 1, 3, '', 1, 10, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(274, 8, 2, 2, 3, '', 1, 18, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(275, 8, 2, 3, 3, '', 1, 21, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(276, 8, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(277, 8, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(278, 8, 2, 6, 3, '', 1, 33, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(279, 8, 2, 7, 3, '', 1, 35, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(280, 8, 2, 8, 3, '', 1, 37, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(281, 8, 2, 9, 3, '', 1, 39, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(282, 8, 2, 10, 3, '', 1, 41, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(283, 8, 2, 11, 3, '', 1, 43, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(284, 8, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(285, 8, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(286, 8, 3, 14, 3, '', 1, 51, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(287, 8, 3, 15, 3, '', 1, 54, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(288, 8, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(289, 107, 2, 1, 3, '', 1, 10, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(290, 107, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(291, 107, 2, 3, 3, '', 1, 20, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(292, 107, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(293, 107, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(294, 107, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(295, 107, 2, 7, 3, '', 1, 34, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(296, 107, 2, 8, 3, '', 1, 36, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(297, 107, 2, 9, 3, '', 1, 38, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(298, 107, 2, 10, 3, '', 1, 40, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(299, 107, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(300, 107, 2, 12, 3, '', 1, 44, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(301, 107, 3, 13, 3, '', 1, 47, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(302, 107, 3, 14, 3, '', 1, 51, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(303, 107, 3, 15, 3, '', 1, 54, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(305, 108, 2, 1, 3, '', 1, 8, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(306, 108, 2, 2, 3, '', 1, 17, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(307, 108, 2, 3, 3, '', 1, 22, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(308, 108, 2, 4, 3, '', 1, 25, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(309, 108, 2, 5, 3, '', 1, 30, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(310, 108, 2, 6, 3, '', 1, 32, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(311, 108, 2, 7, 3, '', 1, 35, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(312, 108, 2, 8, 3, '', 1, 37, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(313, 108, 2, 9, 3, '', 1, 39, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(314, 108, 2, 10, 3, '', 1, 41, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(315, 108, 2, 11, 3, '', 1, 42, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(316, 108, 2, 12, 3, '', 1, 45, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(317, 108, 3, 13, 3, '', 1, 48, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(318, 108, 3, 14, 3, '', 1, 51, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(319, 108, 3, 15, 3, '', 1, 55, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(320, 108, 3, 16, 3, '', 1, 57, '2025-11-12 13:11:08', '2025-11-12 13:11:08'),
(321, 107, 3, 16, 1, '', 1, 58, '2025-11-13 00:48:52', '2025-11-13 00:48:52'),
(322, 142, 3, 16, 3, '', 1, 58, '2025-11-13 02:31:57', '2025-11-13 02:31:57');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_estado_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_estado_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_estado_datos_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(20) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_estado_datos_ciudadanos`
--

INSERT INTO `gup_dt_estado_datos_ciudadanos` (`id`, `name`) VALUES
(2, 'Sin validar'),
(1, 'Validado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_opciones_tipos_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_opciones_tipos_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_opciones_tipos_datos_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_tipo_dato_ciudadano` int NOT NULL,
  `name_opcion` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `ponderacion` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_tipo_dato_ciudadano` (`id_tipo_dato_ciudadano`)
) ENGINE=InnoDB AUTO_INCREMENT=60 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_opciones_tipos_datos_ciudadanos`
--

INSERT INTO `gup_dt_opciones_tipos_datos_ciudadanos` (`id`, `id_tipo_dato_ciudadano`, `name_opcion`, `ponderacion`) VALUES
(1, 1, 'Primera infancia', 4),
(2, 1, 'Preescolar', 4),
(3, 1, 'Básica Primaria (1° a 5°)', 4),
(4, 1, 'Básica Secundaria (6° a 9°)', 3),
(5, 1, 'Media Académica (10° y 11°)', 3),
(7, 1, 'Técnico laboral', 2),
(8, 1, 'Técnico profesional', 2),
(9, 1, 'Tecnológico', 1),
(10, 1, 'Universitario (Pregrado)', 1),
(11, 1, 'Especialización', 0),
(12, 1, 'Maestría', 0),
(13, 1, 'Doctorado', 0),
(14, 1, 'Educación para el trabajo y desarrollo ', 2),
(15, 1, 'Educación informal', 3),
(16, 1, 'Ninguno', 5),
(17, 2, 'Casa', 1),
(18, 2, 'Apartamento', 1),
(19, 2, 'Rancho', 2),
(20, 3, 'Propia', 1),
(21, 3, 'Arriendo', 2),
(22, 3, 'Familiar', 3),
(23, 3, 'Ocupante', 4),
(24, 4, 'Baldosa', 1),
(25, 4, 'Cemento', 3),
(26, 4, 'Tierra', 3),
(27, 5, 'Otro mayor', 5),
(28, 5, 'Ladrillo', 4),
(29, 5, 'Madera', 3),
(30, 5, 'Zinc', 2),
(31, 5, 'Otro menor', 1),
(32, 6, 'Si', 0),
(33, 6, 'No', 1),
(34, 7, 'Si', 0),
(35, 7, 'No', 1),
(36, 8, 'Si', 0),
(37, 8, 'No', 1),
(38, 9, 'Si', 0),
(39, 9, 'No', 1),
(40, 10, 'Si', 0),
(41, 10, 'No', 1),
(42, 11, 'Si', 0),
(43, 11, 'No', 1),
(44, 12, 'Formal', 0),
(45, 12, 'Informal', 1),
(46, 13, 'Particular / Prepago', 0),
(47, 13, 'Contributivo', 1),
(48, 13, 'Subsidiado', 2),
(49, 13, 'No afiliado', 3),
(50, 14, 'Grupo D', 0),
(51, 14, 'Grupo C', 1),
(52, 14, 'Grupo B', 2),
(53, 14, 'Grupo A', 3),
(54, 15, 'Si', 0),
(55, 15, 'No', 1),
(56, 16, 'Mas de 3 diarias', 0),
(57, 16, '3 Diarias', 1),
(58, 16, 'Menos de 3 ', 2),
(59, 16, 'No sabe', 3);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_origenes_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_origenes_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_origenes_datos_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `origen` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `origen` (`origen`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_origenes_datos_ciudadanos`
--

INSERT INTO `gup_dt_origenes_datos_ciudadanos` (`id`, `origen`) VALUES
(2, 'Api'),
(3, 'Encuesta'),
(1, 'Manual');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_dt_tipos_datos_ciudadanos`
--

DROP TABLE IF EXISTS `gup_dt_tipos_datos_ciudadanos`;
CREATE TABLE IF NOT EXISTS `gup_dt_tipos_datos_ciudadanos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `id_categoria` int NOT NULL DEFAULT '1',
  `aplica_todo_hogar` int NOT NULL COMMENT '1 aplica 0 no ',
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`),
  KEY `id_categoria` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_dt_tipos_datos_ciudadanos`
--

INSERT INTO `gup_dt_tipos_datos_ciudadanos` (`id`, `name`, `id_categoria`, `aplica_todo_hogar`) VALUES
(1, 'Educacion-Nivel Educativo', 2, 0),
(2, 'Vivienda-tipo', 2, 1),
(3, 'Vivienda-Tenencia', 2, 1),
(4, 'Vivienda-Material_piso', 2, 1),
(5, 'Vivienda-Material_Pared', 2, 1),
(6, 'Vivienda-Agua_potable', 2, 1),
(7, 'Vivienda-Electricidad', 2, 1),
(8, 'Vivienda-Gas', 2, 1),
(9, 'Vivienda-Internet', 2, 1),
(10, 'Vivienda-Alcantarillado', 2, 1),
(11, 'Empleo-tiene', 2, 0),
(12, 'Empleo-Tipo_empleo', 2, 0),
(13, 'Salud-regimen_salud', 3, 1),
(14, 'Salud_nivel_sisben', 3, 1),
(15, 'Alimentacion-Disponibilidad_alimentaria', 3, 1),
(16, 'Alimentacion-numero_comidas_diarias', 3, 1);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_historial_cambios_ciudadano`
--

DROP TABLE IF EXISTS `gup_historial_cambios_ciudadano`;
CREATE TABLE IF NOT EXISTS `gup_historial_cambios_ciudadano` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_ciudadano` bigint NOT NULL,
  `campo_modificado` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `valor_anterior` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `valor_nuevo` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `fecha_cambio` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `usuario_responsable` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `fecha_cambio` (`fecha_cambio`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_h_hogares`
--

DROP TABLE IF EXISTS `gup_h_hogares`;
CREATE TABLE IF NOT EXISTS `gup_h_hogares` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_cabeza_hogar` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NOT NULL,
  `updated_at` timestamp NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_cabeza_hogar` (`id_cabeza_hogar`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_h_hogares`
--

INSERT INTO `gup_h_hogares` (`id`, `id_cabeza_hogar`, `created_at`, `updated_at`) VALUES
(1, 1, '2025-10-13 14:56:45', '2025-10-13 14:56:45'),
(2, 128, '2025-10-13 19:49:47', '2025-10-13 19:49:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_h_miembros_hogar`
--

DROP TABLE IF EXISTS `gup_h_miembros_hogar`;
CREATE TABLE IF NOT EXISTS `gup_h_miembros_hogar` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_ciudadano` bigint UNSIGNED NOT NULL,
  `id_hogar` bigint UNSIGNED NOT NULL,
  `id_tipo_miembro` int NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `id_hogar` (`id_hogar`),
  KEY `id_tipo_miembro` (`id_tipo_miembro`)
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_h_miembros_hogar`
--

INSERT INTO `gup_h_miembros_hogar` (`id`, `id_ciudadano`, `id_hogar`, `id_tipo_miembro`, `created_at`, `updated_at`) VALUES
(1, 2, 1, 2, '2025-10-13 14:56:45', '2025-10-13 14:56:45'),
(2, 3, 1, 6, '2025-10-13 16:03:45', '2025-10-13 16:03:45'),
(4, 111, 2, 7, '2025-10-13 19:49:47', '2025-10-13 19:49:47'),
(5, 131, 2, 6, '2025-10-13 19:49:47', '2025-10-13 19:49:47');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_h_tipos_miembros`
--

DROP TABLE IF EXISTS `gup_h_tipos_miembros`;
CREATE TABLE IF NOT EXISTS `gup_h_tipos_miembros` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_miembro` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_h_tipos_miembros`
--

INSERT INTO `gup_h_tipos_miembros` (`id`, `name`) VALUES
(2, 'Cónyuge o compañero(a)'),
(12, 'Empleado(a) del hogar'),
(9, 'Hermano(a)'),
(4, 'Hijastro(a)'),
(3, 'Hijo(a)'),
(1, 'Jefe de hogar'),
(5, 'Nieto(a)'),
(15, 'Otro miembro'),
(11, 'Otro no pariente'),
(10, 'Otro pariente'),
(6, 'Padre o madre'),
(13, 'Pensionista'),
(7, 'Suegro(a)'),
(14, 'Trabajador(a) doméstico(a) interno(a)'),
(8, 'Yerno o nuera');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos`
--

DROP TABLE IF EXISTS `gup_proyectos`;
CREATE TABLE IF NOT EXISTS `gup_proyectos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_junta` int UNSIGNED NOT NULL COMMENT 'FK a gj_ju_juntas',
  `id_comunidad` bigint UNSIGNED DEFAULT NULL COMMENT 'FK a gup_comunidades',
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `objetivo` text COLLATE utf8mb4_unicode_ci,
  `ubicacion` text COLLATE utf8mb4_unicode_ci COMMENT 'Dirección o coordenadas del proyecto',
  `presupuesto_estimado` decimal(15,2) DEFAULT NULL,
  `presupuesto_ejecutado` decimal(15,2) NOT NULL DEFAULT '0.00',
  `fecha_inicio` date DEFAULT NULL,
  `fecha_fin_estimada` date DEFAULT NULL,
  `fecha_fin_real` date DEFAULT NULL,
  `porcentaje_avance` tinyint UNSIGNED NOT NULL DEFAULT '0' COMMENT '0-100%',
  `estado` enum('planificacion','aprobado','en_ejecucion','pausado','completado','cancelado') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'planificacion',
  `prioridad` enum('baja','media','alta','critica') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'media',
  `beneficiarios_estimados` int DEFAULT NULL,
  `responsable_nombre` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `responsable_contacto` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `visible_publico` tinyint(1) NOT NULL DEFAULT '1' COMMENT 'Visible para ciudadanos no autenticados',
  `created_by` bigint UNSIGNED DEFAULT NULL,
  `updated_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_proyecto_junta` (`id_junta`),
  KEY `idx_proyecto_comunidad` (`id_comunidad`),
  KEY `idx_proyecto_estado` (`estado`),
  KEY `idx_proyecto_visible` (`visible_publico`),
  KEY `gup_proyectos_created_by_foreign` (`created_by`),
  KEY `gup_proyectos_updated_by_foreign` (`updated_by`)
) ENGINE=InnoDB AUTO_INCREMENT=13 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_proyectos`
--

INSERT INTO `gup_proyectos` (`id`, `id_junta`, `id_comunidad`, `titulo`, `descripcion`, `objetivo`, `ubicacion`, `presupuesto_estimado`, `presupuesto_ejecutado`, `fecha_inicio`, `fecha_fin_estimada`, `fecha_fin_real`, `porcentaje_avance`, `estado`, `prioridad`, `beneficiarios_estimados`, `responsable_nombre`, `responsable_contacto`, `visible_publico`, `created_by`, `updated_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(2, 6, NULL, 'Construcción de Parque Infantil Comunitario', 'Proyecto para la construcción de un parque infantil moderno y seguro en el barrio Las Flores. El parque contará con juegos infantiles certificados, zonas verdes, bancas, iluminación LED y caminos peatonales accesibles. Actualmente el barrio no cuenta con espacios recreativos apropiados para la población infantil.', 'Construir un parque infantil comunitario que brinde un espacio seguro, inclusivo y sostenible para la recreación y el desarrollo integral de los niños y niñas del barrio, promoviendo la convivencia y la cohesión social.', 'Calle 45 Sur # 12-34, Barrio Las Flores', 85500000.00, 0.00, '2025-01-15', '2025-06-30', NULL, 0, 'aprobado', 'alta', 450, 'María Fernanda Rodríguez Gómez', '300-456-7890', 1, 2, NULL, '2025-11-24 19:28:19', '2025-11-24 19:28:19', NULL),
(3, 7, NULL, 'Construcción de Parque Infantil Comunitario', 'Proyecto para la construcción de un parque infantil moderno y seguro en el barrio Las Flores. El parque contará con juegos infantiles certificados, zonas verdes, bancas, iluminación LED y caminos peatonales accesibles. Actualmente el barrio no cuenta con espacios recreativos apropiados para la población infantil.', 'Construir un parque infantil comunitario que brinde un espacio seguro, inclusivo y sostenible para la recreación y el desarrollo integral de los niños y niñas del barrio, promoviendo la convivencia y la cohesión social.', 'Calle 45 Sur # 12-34, Barrio Las Flores', 85500000.00, 0.00, '2025-01-15', '2025-06-30', NULL, 0, 'aprobado', 'alta', 450, 'María Fernanda Rodríguez Gómez', '300-456-7890', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(4, 1, NULL, 'Mejoramiento de Vías Peatonales', 'Proyecto de pavimentación y mejoramiento de las vías peatonales principales del barrio San José. Incluye la construcción de andenes, rampas para personas con movilidad reducida, señalización e iluminación. Las vías actuales presentan deterioro significativo que dificulta la movilidad de los residentes.', 'Mejorar la infraestructura vial peatonal del barrio garantizando accesibilidad universal, seguridad y calidad en los desplazamientos de todos los habitantes, especialmente personas con discapacidad y adultos mayores.', 'Carreras 10 a 15, Calles 20 a 25, Barrio San José', 120000000.00, 0.00, '2025-02-01', '2025-08-31', NULL, 0, 'planificacion', 'alta', 800, 'Carlos Andrés Pérez Martínez', '301-567-8901', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(5, 5, NULL, 'Programa de Alfabetización Digital para Adultos Mayores', 'Programa educativo dirigido a adultos mayores de 60 años para enseñar el uso básico de computadores, smartphones, internet y redes sociales. Se realizarán talleres semanales de 2 horas durante 6 meses en el salón comunal. El objetivo es reducir la brecha digital y promover la inclusión tecnológica.', 'Capacitar a 50 adultos mayores en el uso de tecnologías digitales básicas, mejorando su calidad de vida, autonomía y conexión con sus familias a través de herramientas tecnológicas modernas.', 'Salón Comunal, Barrio Centro', 15000000.00, 0.00, '2025-03-01', '2025-08-31', NULL, 0, 'aprobado', 'media', 50, 'Ana María López Díaz', '302-678-9012', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(6, 1, NULL, 'Instalación de Cámaras de Seguridad Comunitaria', 'Proyecto de instalación de 20 cámaras de seguridad en puntos estratégicos del barrio El Progreso. El sistema incluirá cámaras con visión nocturna, grabación continua por 30 días y centro de monitoreo en la sede comunal. La comunidad reporta aumento de hurtos en los últimos 6 meses.', 'Reducir los índices de inseguridad en el barrio mediante un sistema de videovigilancia comunitario que permita monitoreo en tiempo real y apoyo a las autoridades en la prevención y esclarecimiento de delitos.', 'Barrio El Progreso - Puntos estratégicos', 45000000.00, 0.00, '2025-01-20', '2025-03-31', NULL, 0, 'en_ejecucion', 'critica', 600, 'Jorge Luis Ramírez Castro', '303-789-0123', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(7, 1, NULL, 'Huerta Comunitaria Urbana', 'Creación de una huerta comunitaria en lote baldío de 500 m². El proyecto incluye preparación del terreno, construcción de camas de cultivo elevadas, sistema de riego por goteo, herramientas y capacitación en agricultura urbana. Se cultivarán hortalizas, plantas aromáticas y medicinales para consumo de las familias participantes.', 'Promover la seguridad alimentaria, el uso productivo de espacios urbanos y la cohesión comunitaria a través de la agricultura urbana sostenible, beneficiando a 30 familias del barrio con alimentos frescos y saludables.', 'Calle 30 # 8-45, Barrio Verde', 20000000.00, 0.00, '2025-02-15', '2025-05-31', NULL, 0, 'aprobado', 'media', 120, 'Rosa Elena Díaz Moreno', '304-890-1234', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(8, 1, NULL, 'Ampliación y Dotación del Salón Comunal', 'Proyecto de ampliación del salón comunal existente, aumentando su capacidad de 50 a 100 personas. Incluye construcción de baños accesibles, cocina comunitaria, sistema de sonido, aires acondicionados, sillas y mesas. El salón actual es insuficiente para las actividades y eventos de la comunidad.', 'Mejorar la infraestructura comunitaria ampliando y dotando el salón comunal para ofrecer un espacio digno, cómodo y funcional que permita realizar eventos, reuniones, capacitaciones y actividades culturales de la comunidad.', 'Carrera 8 # 15-20, Barrio La Unión', 95000000.00, 0.00, '2025-04-01', '2025-10-31', NULL, 0, 'planificacion', 'alta', 1200, 'Pedro Antonio Gómez Silva', '305-901-2345', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(9, 5, NULL, 'Programa de Refuerzo Escolar para Niños', 'Programa educativo de apoyo escolar para niños de primaria con dificultades académicas. Se ofrecerán clases de refuerzo en matemáticas, español, ciencias e inglés, 3 veces por semana. Incluye material didáctico, refrigerios y transporte para los niños. Docentes voluntarios y estudiantes universitarios serán los tutores.', 'Mejorar el rendimiento académico de 40 niños en situación de vulnerabilidad educativa mediante un programa de refuerzo escolar personalizado que reduzca la deserción y promueva la permanencia en el sistema educativo.', 'Salón Comunal Barrio Esperanza', 12000000.00, 0.00, '2025-02-10', '2025-11-30', NULL, 0, 'en_ejecucion', 'alta', 40, 'Liliana Patricia Herrera Soto', '306-012-3456', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(10, 7, NULL, 'Reforestación de Zona Verde Comunal', 'Proyecto de reforestación de zona verde comunal de 2 hectáreas actualmente degradada. Se plantarán 500 árboles nativos, se crearán senderos ecológicos, bancas con material reciclado y señalización educativa ambiental. Incluye jornadas de sensibilización ambiental con la comunidad.', 'Recuperar y restaurar la zona verde comunal mediante la siembra de árboles nativos, generando un pulmón verde para el barrio, mejorando la calidad del aire y creando un espacio de esparcimiento y educación ambiental.', 'Zona Verde Comunal, Barrio Los Pinos', 35000000.00, 0.00, '2025-03-15', '2025-07-31', NULL, 0, 'planificacion', 'media', 950, 'Diego Fernando Castro Ruiz', '307-123-4567', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(11, 4, NULL, 'Centro de Acopio y Reciclaje Comunitario', 'Implementación de centro de acopio para separación y clasificación de residuos reciclables (papel, cartón, plástico, vidrio, metal). El proyecto incluye construcción de bodega, compra de contenedores, báscula, capacitación en separación de residuos y creación de ruta de recolección selectiva. Los recursos generados se reinvertirán en proyectos comunitarios.', 'Promover la cultura del reciclaje en el barrio mediante un centro de acopio que permita la correcta disposición de residuos, generación de ingresos para la comunidad y contribución a la sostenibilidad ambiental del territorio.', 'Lote comunal, Calle 50 # 20-10, Barrio Ecológico', 28000000.00, 0.00, '2025-05-01', '2025-09-30', NULL, 0, 'planificacion', 'media', 700, 'Sandra Milena Torres Vargas', '308-234-5678', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL),
(12, 7, NULL, 'Escuela de Fútbol Infantil Comunitaria', 'Creación de escuela de fútbol gratuita para niños y niñas de 6 a 14 años. Se realizarán entrenamientos 3 veces por semana en la cancha comunal. El proyecto incluye compra de uniformes, balones, conos, arcos portátiles y contratación de dos entrenadores certificados. Se priorizarán niños en situación de vulnerabilidad.', 'Ofrecer un espacio deportivo y formativo que promueva valores, disciplina, trabajo en equipo y actividad física en niños del barrio, alejándolos de situaciones de riesgo y fortaleciendo su desarrollo integral.', 'Cancha Comunal, Barrio Deportivo', 18000000.00, 0.00, '2025-02-01', '2025-12-31', NULL, 0, 'aprobado', 'media', 60, 'Andrés Felipe Moreno Ortiz', '309-345-6789', 1, 2, NULL, '2025-11-24 19:29:31', '2025-11-24 19:29:31', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_calificaciones`
--

DROP TABLE IF EXISTS `gup_proyectos_calificaciones`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_calificaciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `id_usuario` bigint UNSIGNED DEFAULT NULL,
  `id_ciudadano` bigint UNSIGNED DEFAULT NULL,
  `calificacion` tinyint NOT NULL COMMENT 'Rating de 1-5 estrellas',
  `comentario_breve` varchar(500) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ip_address` varchar(45) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Para prevenir duplicados anónimos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_voto_usuario` (`id_proyecto`,`id_usuario`),
  UNIQUE KEY `unique_voto_ciudadano` (`id_proyecto`,`id_ciudadano`),
  KEY `idx_calificacion_proyecto` (`id_proyecto`),
  KEY `idx_calificacion_usuario` (`id_usuario`),
  KEY `idx_calificacion_ciudadano` (`id_ciudadano`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_proyectos_calificaciones`
--

INSERT INTO `gup_proyectos_calificaciones` (`id`, `id_proyecto`, `id_usuario`, `id_ciudadano`, `calificacion`, `comentario_breve`, `ip_address`, `created_at`, `updated_at`) VALUES
(1, 3, 3, NULL, 4, 'Me parece muy pertienete e Proyecto, e importante para la comunidad en general', '127.0.0.1', '2025-11-24 19:31:30', '2025-11-24 19:31:30');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_categorias`
--

DROP TABLE IF EXISTS `gup_proyectos_categorias`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_categorias` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `icono` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Clase CSS o nombre de icono',
  `color` varchar(7) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Código hexadecimal',
  `activo` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gup_proyectos_categorias_nombre_unique` (`nombre`)
) ENGINE=InnoDB AUTO_INCREMENT=11 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_proyectos_categorias`
--

INSERT INTO `gup_proyectos_categorias` (`id`, `nombre`, `descripcion`, `icono`, `color`, `activo`, `created_at`, `updated_at`) VALUES
(1, 'Infraestructura', 'Proyectos relacionados con construcción y mejoramiento de infraestructura comunitaria', 'building', '#206bc4', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(2, 'Educación', 'Proyectos educativos y de formación comunitaria', 'school', '#4299e1', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(3, 'Salud', 'Proyectos de salud y bienestar comunitario', 'heart-plus', '#d63939', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(4, 'Medio Ambiente', 'Proyectos ambientales y de sostenibilidad', 'leaf', '#2fb344', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(5, 'Deporte y Recreación', 'Proyectos deportivos y recreativos', 'ball-football', '#f76707', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(6, 'Cultura', 'Proyectos culturales y artísticos', 'palette', '#ae3ec9', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(7, 'Seguridad', 'Proyectos de seguridad y convivencia ciudadana', 'shield-check', '#f59f00', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(8, 'Servicios Públicos', 'Proyectos relacionados con servicios públicos básicos', 'droplet', '#0054a6', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(9, 'Desarrollo Económico', 'Proyectos de emprendimiento y desarrollo económico local', 'chart-line', '#00b341', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07'),
(10, 'Tecnología', 'Proyectos de innovación y tecnología comunitaria', 'device-laptop', '#5c7cfa', 1, '2025-11-22 22:49:07', '2025-11-22 22:49:07');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_categorias_pivot`
--

DROP TABLE IF EXISTS `gup_proyectos_categorias_pivot`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_categorias_pivot` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `id_categoria` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `unique_proyecto_categoria` (`id_proyecto`,`id_categoria`),
  KEY `gup_proyectos_categorias_pivot_id_categoria_foreign` (`id_categoria`)
) ENGINE=InnoDB AUTO_INCREMENT=16 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_proyectos_categorias_pivot`
--

INSERT INTO `gup_proyectos_categorias_pivot` (`id`, `id_proyecto`, `id_categoria`, `created_at`) VALUES
(1, 3, 1, NULL),
(2, 3, 5, NULL),
(3, 4, 1, NULL),
(4, 5, 2, NULL),
(5, 5, 10, NULL),
(6, 6, 7, NULL),
(7, 6, 10, NULL),
(8, 7, 4, NULL),
(9, 8, 1, NULL),
(10, 9, 2, NULL),
(11, 10, 4, NULL),
(12, 10, 5, NULL),
(13, 11, 4, NULL),
(14, 11, 9, NULL),
(15, 12, 5, NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_comentarios`
--

DROP TABLE IF EXISTS `gup_proyectos_comentarios`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_comentarios` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `id_usuario` bigint UNSIGNED DEFAULT NULL COMMENT 'Usuario autenticado',
  `id_ciudadano` bigint UNSIGNED DEFAULT NULL COMMENT 'FK a gup_ciudadanos',
  `comentario` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `nombre_publico` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL COMMENT 'Nombre a mostrar si no es usuario registrado',
  `email` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `aprobado` tinyint(1) NOT NULL DEFAULT '0' COMMENT 'Moderación previa',
  `id_comentario_padre` bigint UNSIGNED DEFAULT NULL COMMENT 'Para respuestas/hilos',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_comentario_proyecto` (`id_proyecto`),
  KEY `idx_comentario_usuario` (`id_usuario`),
  KEY `idx_comentario_ciudadano` (`id_ciudadano`),
  KEY `idx_comentario_aprobado` (`aprobado`),
  KEY `idx_comentario_padre` (`id_comentario_padre`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_proyectos_comentarios`
--

INSERT INTO `gup_proyectos_comentarios` (`id`, `id_proyecto`, `id_usuario`, `id_ciudadano`, `comentario`, `nombre_publico`, `email`, `aprobado`, `id_comentario_padre`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 3, 3, NULL, 'Request URL\r\nhttp://127.0.0.1:8003/proyectos/3/comentar', 'yalex', 'alexandergamboa00@gmail.com', 1, NULL, '2025-11-24 19:44:43', '2025-11-24 19:44:43', NULL),
(2, 11, 9, NULL, 'prueba comentario 3', 'editado 12', '12editado@ff.com', 1, NULL, '2025-11-24 20:52:04', '2025-11-24 20:52:04', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_documentos`
--

DROP TABLE IF EXISTS `gup_proyectos_documentos`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_documentos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `nombre` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `tipo` enum('contrato','acta','presupuesto','plano','foto','informe','otro') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'otro',
  `ruta_archivo` varchar(500) COLLATE utf8mb4_unicode_ci NOT NULL COMMENT 'Path relativo en storage',
  `mime_type` varchar(100) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `tamanio` bigint DEFAULT NULL COMMENT 'Tamaño en bytes',
  `visible_publico` tinyint(1) NOT NULL DEFAULT '0',
  `uploaded_by` bigint UNSIGNED DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_documento_proyecto` (`id_proyecto`),
  KEY `idx_documento_tipo` (`tipo`),
  KEY `gup_proyectos_documentos_uploaded_by_foreign` (`uploaded_by`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_hitos`
--

DROP TABLE IF EXISTS `gup_proyectos_hitos`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_hitos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `titulo` varchar(255) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `fecha_prevista` date NOT NULL,
  `fecha_completada` date DEFAULT NULL,
  `porcentaje_peso` tinyint UNSIGNED NOT NULL DEFAULT '0' COMMENT 'Peso del hito en el proyecto (0-100)',
  `completado` tinyint(1) NOT NULL DEFAULT '0',
  `orden` int NOT NULL DEFAULT '0',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_hito_proyecto` (`id_proyecto`),
  KEY `idx_hito_completado` (`completado`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_proyectos_seguimiento`
--

DROP TABLE IF EXISTS `gup_proyectos_seguimiento`;
CREATE TABLE IF NOT EXISTS `gup_proyectos_seguimiento` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_proyecto` bigint UNSIGNED NOT NULL,
  `tipo_evento` enum('creacion','cambio_estado','actualizacion_avance','nuevo_documento','comentario_importante','finalizacion') COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci NOT NULL,
  `estado_anterior` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado_nuevo` varchar(50) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `avance_anterior` tinyint DEFAULT NULL,
  `avance_nuevo` tinyint DEFAULT NULL,
  `realizado_por` bigint UNSIGNED DEFAULT NULL,
  `datos_adicionales` json DEFAULT NULL COMMENT 'Metadata adicional del evento',
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_seguimiento_proyecto` (`id_proyecto`),
  KEY `idx_seguimiento_tipo` (`tipo_evento`),
  KEY `idx_seguimiento_fecha` (`created_at`),
  KEY `gup_proyectos_seguimiento_realizado_por_foreign` (`realizado_por`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_vot_boletines`
--

DROP TABLE IF EXISTS `gup_vot_boletines`;
CREATE TABLE IF NOT EXISTS `gup_vot_boletines` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `votacion_id` bigint UNSIGNED NOT NULL,
  `numero_boletin` int NOT NULL,
  `titulo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `archivo_pdf` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `datos_votacion` json NOT NULL,
  `resultados` json NOT NULL,
  `total_votos` int NOT NULL,
  `hash_blockchain` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_emision` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gup_vot_boletines_votacion_id_numero_boletin_unique` (`votacion_id`,`numero_boletin`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_vot_opciones`
--

DROP TABLE IF EXISTS `gup_vot_opciones`;
CREATE TABLE IF NOT EXISTS `gup_vot_opciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_votacion` bigint UNSIGNED NOT NULL,
  `nombre` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `imagen` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gup_vot_opciones_id_votacion_foreign` (`id_votacion`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_vot_opciones`
--

INSERT INTO `gup_vot_opciones` (`id`, `id_votacion`, `nombre`, `descripcion`, `imagen`, `created_at`, `updated_at`) VALUES
(1, 1, 'Carlos matinez #1', NULL, NULL, '2025-11-22 02:01:18', '2025-11-22 02:01:18'),
(2, 1, 'Juan Martinez  #2', NULL, NULL, '2025-11-22 02:01:18', '2025-11-22 02:01:18'),
(3, 1, 'Julian Correa ##', NULL, NULL, '2025-11-22 02:01:18', '2025-11-22 02:01:18'),
(4, 2, 'si', NULL, NULL, '2025-11-22 03:43:07', '2025-11-22 03:43:07'),
(5, 2, 'no', NULL, NULL, '2025-11-22 03:43:07', '2025-11-22 03:43:07'),
(6, 3, 'si', NULL, NULL, '2025-11-22 03:43:21', '2025-11-22 03:43:21'),
(7, 3, 'no', NULL, NULL, '2025-11-22 03:43:21', '2025-11-22 03:43:21');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_vot_participantes`
--

DROP TABLE IF EXISTS `gup_vot_participantes`;
CREATE TABLE IF NOT EXISTS `gup_vot_participantes` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_votacion` bigint UNSIGNED NOT NULL,
  `id_usuario` bigint UNSIGNED DEFAULT NULL,
  `token_acceso` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `email_externo` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `ha_votado` tinyint(1) NOT NULL DEFAULT '0',
  `fecha_voto` datetime DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `gup_vot_participantes_id_votacion_foreign` (`id_votacion`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_vot_participantes`
--

INSERT INTO `gup_vot_participantes` (`id`, `id_votacion`, `id_usuario`, `token_acceso`, `email_externo`, `ha_votado`, `fecha_voto`, `created_at`, `updated_at`) VALUES
(1, 1, 3, NULL, NULL, 1, '2025-11-21 21:59:22', '2025-11-22 02:49:21', '2025-11-22 02:59:22'),
(2, 2, 3, NULL, NULL, 1, '2025-11-21 23:06:14', '2025-11-22 04:06:14', '2025-11-22 04:06:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_vot_votaciones`
--

DROP TABLE IF EXISTS `gup_vot_votaciones`;
CREATE TABLE IF NOT EXISTS `gup_vot_votaciones` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `titulo` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  `tipo` enum('publica','privada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'publica',
  `fecha_inicio` datetime NOT NULL,
  `fecha_fin` datetime NOT NULL,
  `estado` enum('borrador','activa','cerrada','anulada') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'borrador',
  `id_junta` bigint UNSIGNED DEFAULT NULL,
  `created_by` bigint UNSIGNED NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=4 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_vot_votaciones`
--

INSERT INTO `gup_vot_votaciones` (`id`, `titulo`, `descripcion`, `tipo`, `fecha_inicio`, `fecha_fin`, `estado`, `id_junta`, `created_by`, `created_at`, `updated_at`, `deleted_at`) VALUES
(1, 'Elecciones de junta 2025-2027', 'Elecciones de dicnatarios junta comunal', 'publica', '2025-11-13 02:00:00', '2025-11-27 02:00:00', 'activa', 5, 3, '2025-11-22 02:01:18', '2025-11-22 02:49:08', NULL),
(2, 'prueba votacion', 'pruen des', 'privada', '2025-11-21 22:42:00', '2025-11-28 22:42:00', 'activa', 5, 3, '2025-11-22 03:43:07', '2025-11-22 04:06:08', NULL),
(3, 'prueba votacion', 'pruen des', 'privada', '2025-11-21 22:42:00', '2025-11-28 22:42:00', 'borrador', 5, 3, '2025-11-22 03:43:21', '2025-11-22 03:43:21', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_vot_votos`
--

DROP TABLE IF EXISTS `gup_vot_votos`;
CREATE TABLE IF NOT EXISTS `gup_vot_votos` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `id_votacion` bigint UNSIGNED NOT NULL,
  `id_opcion` bigint UNSIGNED NOT NULL,
  `hash_voto` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
  `fecha_voto` timestamp NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `gup_vot_votos_hash_voto_unique` (`hash_voto`),
  KEY `gup_vot_votos_id_votacion_foreign` (`id_votacion`),
  KEY `gup_vot_votos_id_opcion_foreign` (`id_opcion`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `gup_vot_votos`
--

INSERT INTO `gup_vot_votos` (`id`, `id_votacion`, `id_opcion`, `hash_voto`, `fecha_voto`, `created_at`, `updated_at`) VALUES
(1, 1, 1, 'd8f41a4ed7a9d90e48d1fb4e019944350041c703233f3fd5e613360118b19aec', '2025-11-22 02:49:21', '2025-11-22 02:49:21', '2025-11-22 02:49:21'),
(2, 1, 2, '0fada9c0627cff1df1f711091a9e263801a849274dc6ca44fac9722ad3c22d81', '2025-11-22 02:49:58', '2025-11-22 02:49:58', '2025-11-22 02:49:58'),
(3, 1, 2, '27ac87e6f15987fc9ac8f15b4bea418f931e090f2d182b82116a3befeca94370', '2025-11-22 02:59:22', '2025-11-22 02:59:22', '2025-11-22 02:59:22'),
(4, 2, 4, '42eb5550be937d61db33c0fb8111a222c1dda66dd28e1b4330ca354abf6e424a', '2025-11-22 04:06:14', '2025-11-22 04:06:14', '2025-11-22 04:06:14');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_v_tipos_documentos`
--

DROP TABLE IF EXISTS `gup_v_tipos_documentos`;
CREATE TABLE IF NOT EXISTS `gup_v_tipos_documentos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `tipo_documento` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_documento` (`tipo_documento`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_v_tipos_fuentes_validacion`
--

DROP TABLE IF EXISTS `gup_v_tipos_fuentes_validacion`;
CREATE TABLE IF NOT EXISTS `gup_v_tipos_fuentes_validacion` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=3 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

--
-- Volcado de datos para la tabla `gup_v_tipos_fuentes_validacion`
--

INSERT INTO `gup_v_tipos_fuentes_validacion` (`id`, `name`) VALUES
(1, 'API externa '),
(2, 'Documento anexado');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `gup_v_validador_documentos`
--

DROP TABLE IF EXISTS `gup_v_validador_documentos`;
CREATE TABLE IF NOT EXISTS `gup_v_validador_documentos` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_ciudadano` bigint UNSIGNED NOT NULL,
  `id_tipo_documento` int NOT NULL,
  `id_tipo_fuente_validacion` int DEFAULT NULL,
  `archivo_soporte` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `fecha_validacion` datetime DEFAULT CURRENT_TIMESTAMP,
  `fecha_expiracion` date NOT NULL,
  `usuario_validador` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `id_tipo_documento` (`id_tipo_documento`),
  KEY `id_tipo_fuente_validacion` (`id_tipo_fuente_validacion`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `jobs`
--

DROP TABLE IF EXISTS `jobs`;
CREATE TABLE IF NOT EXISTS `jobs` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `queue` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `attempts` tinyint UNSIGNED NOT NULL,
  `reserved_at` int UNSIGNED DEFAULT NULL,
  `available_at` int UNSIGNED NOT NULL,
  `created_at` int UNSIGNED NOT NULL,
  PRIMARY KEY (`id`),
  KEY `jobs_queue_index` (`queue`)
) ENGINE=InnoDB AUTO_INCREMENT=15 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `jobs`
--

INSERT INTO `jobs` (`id`, `queue`, `payload`, `attempts`, `reserved_at`, `available_at`, `created_at`) VALUES
(1, 'default', '{\"uuid\":\"b6056745-fe5f-4659-a9a5-191222727f18\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:26;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762796365,\"delay\":null}', 0, NULL, 1762796365, 1762796365),
(2, 'default', '{\"uuid\":\"a0dcdbfd-646f-42a3-b78a-17ff8ccee4a7\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:27;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762796625,\"delay\":null}', 0, NULL, 1762796625, 1762796625),
(3, 'default', '{\"uuid\":\"4725b164-727d-40f3-b424-4c3b5400db69\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:28;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762800040,\"delay\":null}', 0, NULL, 1762800040, 1762800040),
(4, 'default', '{\"uuid\":\"92d7a67a-8347-4fcb-8ea9-039f885f750a\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:29;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762809125,\"delay\":null}', 0, NULL, 1762809125, 1762809125),
(5, 'default', '{\"uuid\":\"10ef08aa-5994-437e-8fc6-79b9405b9eae\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:30;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762810937,\"delay\":null}', 0, NULL, 1762810937, 1762810937),
(6, 'default', '{\"uuid\":\"4e6cc4e9-8609-4640-8c86-f3d42c8cb00f\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:36;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762957590,\"delay\":null}', 0, NULL, 1762957590, 1762957590),
(7, 'default', '{\"uuid\":\"c5691cfc-8dd3-4183-8d73-4784fe909834\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:51;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762957878,\"delay\":null}', 0, NULL, 1762957878, 1762957878),
(8, 'default', '{\"uuid\":\"672f9c7c-c11d-4b40-8709-cfd9a5ce1723\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:52;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762957916,\"delay\":null}', 0, NULL, 1762957916, 1762957916),
(9, 'default', '{\"uuid\":\"cedc54d4-b6c3-4d79-ac2b-bee73415cc67\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:53;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762984339,\"delay\":null}', 0, NULL, 1762984339, 1762984339),
(10, 'default', '{\"uuid\":\"d8b9471c-f9d2-463a-b3b6-042e7f9a3b34\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:54;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762984540,\"delay\":null}', 0, NULL, 1762984540, 1762984540),
(11, 'default', '{\"uuid\":\"666f920c-8a3e-4182-adab-de176fc6527a\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:55;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762989901,\"delay\":null}', 0, NULL, 1762989901, 1762989901),
(12, 'default', '{\"uuid\":\"902fd3ae-dc3b-47cd-bc5b-7055c51ccb97\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:56;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762990100,\"delay\":null}', 0, NULL, 1762990100, 1762990100),
(13, 'default', '{\"uuid\":\"39554328-07fa-478c-91fe-6d218e587526\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:57;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762994404,\"delay\":null}', 0, NULL, 1762994404, 1762994404),
(14, 'default', '{\"uuid\":\"13a9aa5e-d8d7-4eb1-a4b0-6351bd0d9a3c\",\"displayName\":\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\",\"job\":\"Illuminate\\\\Queue\\\\CallQueuedHandler@call\",\"maxTries\":null,\"maxExceptions\":null,\"failOnTimeout\":false,\"backoff\":null,\"timeout\":null,\"retryUntil\":null,\"data\":{\"commandName\":\"Illuminate\\\\Events\\\\CallQueuedListener\",\"command\":\"O:36:\\\"Illuminate\\\\Events\\\\CallQueuedListener\\\":20:{s:5:\\\"class\\\";s:46:\\\"App\\\\Listeners\\\\ValidarRequerimientosAutomaticos\\\";s:6:\\\"method\\\";s:6:\\\"handle\\\";s:4:\\\"data\\\";a:1:{i:0;O:29:\\\"App\\\\Events\\\\PostulacionCreated\\\":1:{s:11:\\\"postulacion\\\";O:45:\\\"Illuminate\\\\Contracts\\\\Database\\\\ModelIdentifier\\\":5:{s:5:\\\"class\\\";s:28:\\\"App\\\\Models\\\\PostulacionOferta\\\";s:2:\\\"id\\\";i:58;s:9:\\\"relations\\\";a:0:{}s:10:\\\"connection\\\";s:5:\\\"mysql\\\";s:15:\\\"collectionClass\\\";N;}}}s:5:\\\"tries\\\";N;s:13:\\\"maxExceptions\\\";N;s:7:\\\"backoff\\\";N;s:10:\\\"retryUntil\\\";N;s:7:\\\"timeout\\\";N;s:13:\\\"failOnTimeout\\\";b:0;s:17:\\\"shouldBeEncrypted\\\";b:0;s:3:\\\"job\\\";N;s:10:\\\"connection\\\";N;s:5:\\\"queue\\\";N;s:5:\\\"delay\\\";N;s:11:\\\"afterCommit\\\";N;s:10:\\\"middleware\\\";a:0:{}s:7:\\\"chained\\\";a:0:{}s:15:\\\"chainConnection\\\";N;s:10:\\\"chainQueue\\\";N;s:19:\\\"chainCatchCallbacks\\\";N;}\"},\"createdAt\":1762994972,\"delay\":null}', 0, NULL, 1762994972, 1762994972);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `job_batches`
--

DROP TABLE IF EXISTS `job_batches`;
CREATE TABLE IF NOT EXISTS `job_batches` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `total_jobs` int NOT NULL,
  `pending_jobs` int NOT NULL,
  `failed_jobs` int NOT NULL,
  `failed_job_ids` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `options` mediumtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `cancelled_at` int DEFAULT NULL,
  `created_at` int NOT NULL,
  `finished_at` int DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `migrations`
--

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE IF NOT EXISTS `migrations` (
  `id` int UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `batch` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB AUTO_INCREMENT=24 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `migrations`
--

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
(1, '0001_01_01_000000_create_users_table', 1),
(2, '0001_01_01_000001_create_cache_table', 1),
(3, '0001_01_01_000002_create_jobs_table', 1),
(4, '2025_07_10_120434_create_permission_tables', 1),
(5, '2025_07_10_162552_create_personal_access_tokens_table', 2),
(6, '2025_08_09_093226_create_audit_logs_table', 3),
(7, '2025_08_09_093637_add_triggers_to_audit_logs', 3),
(8, '2025_08_11_011129_create_apps_table', 4),
(9, '2025_08_11_011145_create_app_roles_table', 4),
(10, '2025_08_11_011411_create_user_apps_table', 5),
(11, '2025_08_11_011146_create_app_roles_table', 6),
(12, '2025_08_27_170033_create_ecoparque_permissions_table', 7),
(13, '2025_11_06_000001_create_asignaciones_table', 8),
(14, '2025_11_10_175607_create_gup_alertas_tempranas_table', 9),
(15, '2025_11_20_000001_create_documentos_blockchain_tables', 10),
(16, '2025_11_20_000002_fix_fecha_creacion_column', 11),
(17, '2025_11_20_000003_fix_documentos_fecha_creacion', 12),
(18, '2025_11_20_000004_create_contratos_inteligentes_tables', 13),
(19, '2025_11_21_152615_create_votaciones_tables', 14),
(20, '2025_11_22_084748_create_gup_vot_boletines_table', 15),
(22, '2025_11_22_000001_create_proyectos_comunitarios_tables', 16),
(23, '2025_11_22_085110_create_gup_vot_boletines_table', 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_permissions`
--

DROP TABLE IF EXISTS `model_has_permissions`;
CREATE TABLE IF NOT EXISTS `model_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`model_id`,`model_type`),
  KEY `model_has_permissions_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `model_has_permissions`
--

INSERT INTO `model_has_permissions` (`permission_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(2, 'App\\Models\\User', 2),
(3, 'App\\Models\\User', 2),
(4, 'App\\Models\\User', 2),
(5, 'App\\Models\\User', 2),
(41, 'App\\Models\\User', 2),
(41, 'App\\Models\\User', 3),
(1, 'App\\Models\\User', 5),
(41, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 6),
(4, 'App\\Models\\User', 6),
(5, 'App\\Models\\User', 15);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `model_has_roles`
--

DROP TABLE IF EXISTS `model_has_roles`;
CREATE TABLE IF NOT EXISTS `model_has_roles` (
  `role_id` bigint UNSIGNED NOT NULL,
  `model_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `model_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`role_id`,`model_id`,`model_type`),
  KEY `model_has_roles_model_id_model_type_index` (`model_id`,`model_type`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `model_has_roles`
--

INSERT INTO `model_has_roles` (`role_id`, `model_type`, `model_id`) VALUES
(1, 'App\\Models\\User', 2),
(1, 'App\\Models\\User', 3),
(2, 'App\\Models\\User', 4),
(1, 'App\\Models\\User', 5),
(3, 'App\\Models\\User', 6),
(7, 'App\\Models\\User', 6),
(3, 'App\\Models\\User', 9),
(3, 'App\\Models\\User', 10),
(8, 'App\\Models\\User', 14),
(2, 'App\\Models\\User', 15),
(3, 'App\\Models\\User', 15),
(1, 'App\\Models\\User', 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `password_reset_tokens`
--

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE IF NOT EXISTS `password_reset_tokens` (
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `password_reset_tokens`
--

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('alexandergamboa00@gmail.com', '$2y$12$m8gAubqijRkfHVS.43supOtpmavT8VPZ6ExBtk2XsTTzx1dHmJ.b.', '2025-07-12 14:51:52'),
('prueba@externo.com', '$2y$12$jmVxVPjBPXAFWEpfLhqMKeiMS0Jh.79eUp3Xkl0nleb3vNgO9fVhy', '2025-07-12 14:49:16');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `permissions`
--

DROP TABLE IF EXISTS `permissions`;
CREATE TABLE IF NOT EXISTS `permissions` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `permissions_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=99 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `permissions`
--

INSERT INTO `permissions` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'ver_dashboard', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(2, 'gestionar usuarios', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(3, 'gestionar reservas', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(4, 'ver reportes', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(5, 'editar configuracion', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(6, 'permiso editado', 'sanctum', '2025-07-23 03:39:12', '2025-07-23 03:39:23'),
(8, 'rolesypermisos', 'sanctum', '2025-07-23 04:46:07', '2025-07-23 04:46:07'),
(9, 'ver_auditoria', 'sanctum', '2025-08-09 19:02:32', '2025-08-09 19:02:32'),
(10, 'apps.view', 'sanctum', '2025-08-11 07:01:52', '2025-08-11 07:01:52'),
(11, 'apps.create', 'sanctum', '2025-08-11 07:02:04', '2025-08-11 07:02:04'),
(12, 'apps.update', 'sanctum', '2025-08-11 07:02:14', '2025-08-11 07:02:14'),
(13, 'apps.delete', 'sanctum', '2025-08-11 07:02:22', '2025-08-11 07:02:22'),
(14, 'gestionar_permisos_app', 'sanctum', '2025-08-12 13:00:37', '2025-08-12 13:00:37'),
(15, 'ingresos.view', 'sanctum', '2025-08-21 01:22:25', '2025-08-21 01:22:25'),
(16, 'reservas.view', 'sanctum', '2025-08-21 01:22:38', '2025-08-21 01:22:38'),
(17, 'tiquetes.view', 'sanctum', '2025-08-21 01:22:51', '2025-08-21 01:22:51'),
(18, 'qr.view', 'sanctum', '2025-08-21 01:23:23', '2025-08-21 01:23:23'),
(19, 'pagos.view', 'sanctum', '2025-08-21 01:23:34', '2025-08-21 01:23:34'),
(20, 'reportes.view', 'sanctum', '2025-08-21 01:23:50', '2025-08-21 01:23:50'),
(21, 'seguridad.view', 'sanctum', '2025-08-21 01:24:07', '2025-08-21 01:24:07'),
(22, 'eco_dias_sin_servicio', 'sanctum', '2025-08-28 18:05:35', '2025-08-28 18:05:35'),
(23, 'eco_lector_qr', 'sanctum', '2025-09-07 19:55:34', '2025-09-07 19:55:34'),
(24, 'gestionar_personas', 'sanctum', '2025-09-07 21:00:14', '2025-09-07 21:00:14'),
(25, 'ver_reservas', 'sanctum', '2025-09-09 16:33:39', '2025-09-09 16:33:39'),
(26, 'ver_reportes', 'sanctum', '2025-09-11 05:09:37', '2025-09-11 05:09:37'),
(28, 'ver_reporte_historico_ocupacion', 'sanctum', '2025-09-18 03:45:26', '2025-09-18 03:45:26'),
(29, 'pagos_view', 'sanctum', '2025-09-22 01:39:44', '2025-09-22 01:39:44'),
(30, 'ciudadanos_view', 'sanctum', '2025-09-27 18:56:49', '2025-09-27 18:56:49'),
(31, 'comunidades_view', 'sanctum', '2025-10-12 16:42:34', '2025-10-12 16:42:34'),
(32, 'ofertas_view', 'sanctum', '2025-10-13 21:04:29', '2025-10-13 21:04:29'),
(33, 'entidades_ofertas_view', 'sanctum', '2025-10-13 21:04:37', '2025-10-13 21:04:37'),
(34, 'postulaciones_view', 'sanctum', '2025-10-13 21:04:44', '2025-10-13 21:04:44'),
(35, 'dashboard_ofertas_view', 'sanctum', '2025-10-13 21:04:52', '2025-10-13 21:04:52'),
(36, 'asignaciones_view', 'sanctum', '2025-11-06 22:02:30', '2025-11-06 22:02:30'),
(37, 'eliminar_seguimiento', 'sanctum', '2025-11-09 21:56:30', '2025-11-09 21:56:30'),
(38, 'delete_postulacion', 'sanctum', '2025-11-10 22:20:42', '2025-11-10 22:20:42'),
(39, 'monitoreo_view', 'sanctum', '2025-11-10 23:03:51', '2025-11-10 23:03:51'),
(40, 'mapa_pobreza_view', 'sanctum', '2025-11-13 03:59:23', '2025-11-13 03:59:23'),
(41, 'alertas_tempranas_view', 'sanctum', '2025-11-14 15:48:45', '2025-11-14 15:48:45'),
(42, 'alertas_tempranas_view', 'web', '2025-11-14 15:58:02', '2025-11-14 15:58:02'),
(43, 'dashboard_ofertas_view', 'web', '2025-11-17 17:12:33', '2025-11-17 17:12:33'),
(44, 'juntas.ver', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(45, 'juntas.crear', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(46, 'juntas.editar', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(47, 'juntas.eliminar', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(48, 'localidades.ver', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(49, 'localidades.crear', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(50, 'localidades.editar', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(51, 'localidades.eliminar', 'sanctum', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(52, 'menu_juntas_1.view_all', 'sanctum', '2025-11-20 15:57:37', '2025-11-20 15:57:37'),
(53, 'menu_juntas_2.view_all', 'sanctum', '2025-11-20 15:57:50', '2025-11-20 15:57:50'),
(54, 'miembros_exportar', 'sanctum', '2025-11-20 17:53:12', '2025-11-20 17:53:12'),
(55, 'miembro_crear_credencial', 'sanctum', '2025-11-20 18:57:31', '2025-11-20 18:57:31'),
(56, 'documentos.ver', 'sanctum', '2025-11-20 20:54:11', '2025-11-20 20:54:11'),
(57, 'contratos.ver', 'sanctum', '2025-11-21 00:29:51', '2025-11-21 00:29:51'),
(59, 'accesosjuntas.ver', 'sanctum', '2025-11-21 02:30:30', '2025-11-21 02:30:30'),
(62, 'documentos.veranexos', 'web', '2025-11-21 18:51:00', '2025-11-21 18:51:00'),
(64, 'documentos.nuevaversion', 'sanctum', '2025-11-21 18:51:57', '2025-11-21 18:51:57'),
(65, 'documentos.editar', 'sanctum', '2025-11-21 18:51:57', '2025-11-21 18:51:57'),
(66, 'documentos.veranexos', 'sanctum', '2025-11-21 18:51:57', '2025-11-21 18:51:57'),
(67, 'documentos.firmar', 'sanctum', '2025-11-21 18:51:57', '2025-11-21 18:51:57'),
(68, 'documentos.crear', 'sanctum', '2025-11-21 19:29:41', '2025-11-21 19:29:41'),
(69, 'votaciones.ver', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(70, 'votaciones.crear', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(71, 'votaciones.editar', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(72, 'votaciones.eliminar', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(73, 'votaciones.votar', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(74, 'votaciones.ver_resultados', 'web', '2025-11-21 20:37:57', '2025-11-21 20:37:57'),
(75, 'votaciones.ver', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(76, 'votaciones.crear', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(77, 'votaciones.editar', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(78, 'votaciones.eliminar', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(79, 'votaciones.votar', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(80, 'votaciones.ver_resultados', 'sanctum', '2025-11-21 20:38:31', '2025-11-21 20:38:31'),
(81, 'proyectos.gestionar', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(82, 'proyectos.ver', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(83, 'proyectos.crear', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(84, 'proyectos.editar', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(85, 'proyectos.eliminar', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(86, 'proyectos.cambiar_estado', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(87, 'proyectos.subir_documentos', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(88, 'proyectos.moderar_comentarios', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(89, 'proyectos.ver_estadisticas', 'web', '2025-11-23 03:25:21', '2025-11-23 03:25:21'),
(90, 'proyectos.gestionar', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(91, 'proyectos.ver', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(92, 'proyectos.crear', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(93, 'proyectos.editar', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(94, 'proyectos.eliminar', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(95, 'proyectos.cambiar_estado', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(96, 'proyectos.subir_documentos', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(97, 'proyectos.moderar_comentarios', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58'),
(98, 'proyectos.ver_estadisticas', 'sanctum', '2025-11-23 03:25:58', '2025-11-23 03:25:58');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `personal_access_tokens`
--

DROP TABLE IF EXISTS `personal_access_tokens`;
CREATE TABLE IF NOT EXISTS `personal_access_tokens` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `tokenable_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `tokenable_id` bigint UNSIGNED NOT NULL,
  `name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `token` varchar(64) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `abilities` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `last_used_at` timestamp NULL DEFAULT NULL,
  `expires_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `personal_access_tokens_token_unique` (`token`),
  KEY `personal_access_tokens_tokenable_type_tokenable_id_index` (`tokenable_type`,`tokenable_id`)
) ENGINE=InnoDB AUTO_INCREMENT=510 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `personal_access_tokens`
--

INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(40, 'App\\Models\\User', 2, 'API Token', '635d8186f8646f98393f11bd6cca9fd3a40d9e05a198b15ee0faabcdda1a12dd', '[\"*\"]', NULL, NULL, '2025-07-23 13:27:22', '2025-07-23 13:27:22'),
(44, 'App\\Models\\User', 6, 'API Token', '63425a44054b647409caa788599e22b43b87ea19887dcf21c1def4722dedfd2d', '[\"*\"]', NULL, NULL, '2025-07-23 16:40:14', '2025-07-23 16:40:14'),
(45, 'App\\Models\\User', 2, 'API Token', '125d52f7bd1055eebf64548cd6c9316899e0eeb1a478dfd1f8371e88dfd248dc', '[\"*\"]', NULL, NULL, '2025-07-23 16:48:44', '2025-07-23 16:48:44'),
(46, 'App\\Models\\User', 6, 'API Token', 'fba7709e88c7948ea61205936e8ce0ec0f6718048c15d556bdd79bda591d03ed', '[\"*\"]', NULL, NULL, '2025-07-23 16:49:20', '2025-07-23 16:49:20'),
(51, 'App\\Models\\User', 2, 'API Token', 'f2dcb13ea69ca874b063ac89013bab62400236bd1e2157eac08f8ea693b815dd', '[\"*\"]', NULL, NULL, '2025-07-24 02:39:26', '2025-07-24 02:39:26'),
(54, 'App\\Models\\User', 2, 'API Token', '45bae0cdddc22308672c43e681b41edd523af82b9948ca0c2d41d84d296bb96c', '[\"*\"]', '2025-07-24 15:40:32', NULL, '2025-07-24 02:53:24', '2025-07-24 15:40:32'),
(61, 'App\\Models\\User', 2, 'API Token', '87da6c516917fbc764ade476565a0407961965c3a9469faa280eacf9ac3a05a4', '[\"*\"]', '2025-07-25 12:09:27', NULL, '2025-07-24 17:02:06', '2025-07-25 12:09:27'),
(62, 'App\\Models\\User', 2, 'API Token', 'b41a74aa5014bfea050c52c303d89ca33a908598c9fa2b6fa1ab62934f10a12a', '[\"*\"]', '2025-07-25 12:09:50', NULL, '2025-07-25 12:09:48', '2025-07-25 12:09:50'),
(147, 'App\\Models\\User', 5, 'auth-token', '76d94862b4c326284c6164369400fd7e996c23c983bbb4e9a7676701e8c25433', '[\"*\"]', NULL, NULL, '2025-08-17 07:04:39', '2025-08-17 07:04:39'),
(148, 'App\\Models\\User', 5, 'auth-token', '6513c9bfe44f13529269a2ae3e33e9e387b7485a7bd164b1a781836aa771ea7b', '[\"*\"]', NULL, NULL, '2025-08-17 07:04:46', '2025-08-17 07:04:46'),
(149, 'App\\Models\\User', 5, 'API Token', 'd221f1d52311764b4be03a7e3d5f1477b8b6aad09e4b045c72a219a71d81fe64', '[\"*\"]', '2025-08-19 12:45:23', NULL, '2025-08-17 07:05:06', '2025-08-19 12:45:23'),
(150, 'App\\Models\\User', 5, 'auth-token', '6b15cfae1aca431c371dab276bd152223de4a3bae1b5172325b8778f73756eb4', '[\"*\"]', NULL, NULL, '2025-08-17 07:05:09', '2025-08-17 07:05:09'),
(151, 'App\\Models\\User', 5, 'API Token', '94ae7b9ed482336bbde51bdb8cfcfa94e4401c515d4173c427367361356af887', '[\"*\"]', '2025-08-19 12:56:02', NULL, '2025-08-19 12:45:31', '2025-08-19 12:56:02'),
(152, 'App\\Models\\User', 5, 'auth-token', '7115679084dca847030f2dd240713b45117822434a71f439656e6964068f2260', '[\"*\"]', NULL, NULL, '2025-08-19 12:45:35', '2025-08-19 12:45:35'),
(153, 'App\\Models\\User', 5, 'auth-token', 'c2423cec65daa0eed490acb640ebfd8d5268f12b280f8e1f1ce60917fa46011d', '[\"*\"]', NULL, NULL, '2025-08-19 12:46:54', '2025-08-19 12:46:54'),
(154, 'App\\Models\\User', 5, 'auth-token', 'bb8e32af2ab0db78472fb2ff780812f9939ddfda2cb8ff2ff348a3c786ef1511', '[\"*\"]', NULL, NULL, '2025-08-19 12:53:52', '2025-08-19 12:53:52'),
(155, 'App\\Models\\User', 5, 'auth-token', 'b203f6f1f1315f041f28b6e9a4988fe866367f6a080e578095ff48c5df60ba68', '[\"*\"]', NULL, NULL, '2025-08-19 12:54:12', '2025-08-19 12:54:12'),
(156, 'App\\Models\\User', 5, 'auth-token', 'ff1bd5331b3e90c99d88c15aba63024005158ef6a2a73805ca777f88c2bdc8e4', '[\"*\"]', NULL, NULL, '2025-08-19 12:55:54', '2025-08-19 12:55:54'),
(157, 'App\\Models\\User', 5, 'auth-token', '9718f9d310f4caf764b3da15311366ba7c1dc442839da53cbc9dc2b8cd3abe52', '[\"*\"]', NULL, NULL, '2025-08-19 12:56:03', '2025-08-19 12:56:03'),
(158, 'App\\Models\\User', 5, 'auth-token', 'f6d1641cef7e9593d8fbb674ee3ffa13e2cfd847cf03f69cd047acc6740c9606', '[\"*\"]', NULL, NULL, '2025-08-19 12:56:24', '2025-08-19 12:56:24'),
(159, 'App\\Models\\User', 5, 'auth-token', '586f507dd31b5ea2c56a216e7f4bcd6d7e9f0bbc16bcc4b1e3ecb62d34f2ece0', '[\"*\"]', NULL, NULL, '2025-08-19 12:57:09', '2025-08-19 12:57:09'),
(160, 'App\\Models\\User', 5, 'auth-token', '322616e8c4117aea70180bd911a3c323b4abae8d5f0cba32c924b60688ae96e0', '[\"*\"]', NULL, NULL, '2025-08-19 13:02:33', '2025-08-19 13:02:33'),
(161, 'App\\Models\\User', 5, 'auth-token', 'efb88ecb9a7c592e05ecd9629f641f9ddf2a0b4216823562bdff3e2488a34dfd', '[\"*\"]', NULL, NULL, '2025-08-19 13:02:45', '2025-08-19 13:02:45'),
(162, 'App\\Models\\User', 5, 'auth-token', '04db87d21799254763599c514d50d7688a67d1423a196157840dd199a9ec71e7', '[\"*\"]', NULL, NULL, '2025-08-19 13:04:12', '2025-08-19 13:04:12'),
(163, 'App\\Models\\User', 5, 'auth-token', 'dcddaa2f0d4bf2772c2663b20fa42b77aaf5a3d2331eb9cfbe3cab8f91985466', '[\"*\"]', NULL, NULL, '2025-08-19 13:04:48', '2025-08-19 13:04:48'),
(164, 'App\\Models\\User', 5, 'auth-token', 'ca0fca2d3495988344b70b823d60b5915bf04f1aac840d8253f55b358505a7e2', '[\"*\"]', NULL, NULL, '2025-08-19 13:09:20', '2025-08-19 13:09:20'),
(165, 'App\\Models\\User', 5, 'auth-token', '37660dd174275241ddfe0a5a5dea794e423789b69425b39d98cfd2a218f83229', '[\"*\"]', NULL, NULL, '2025-08-19 13:13:45', '2025-08-19 13:13:45'),
(166, 'App\\Models\\User', 5, 'auth-token', '0a71bc826c0c71656720ed52a4aba3abe845049fab59d3cd33300df361113260', '[\"*\"]', NULL, NULL, '2025-08-19 13:14:58', '2025-08-19 13:14:58'),
(167, 'App\\Models\\User', 5, 'auth-token', 'be831611f95bb0ab2026817791556be80ae47fd180651c302541076d441229e8', '[\"*\"]', NULL, NULL, '2025-08-19 13:15:02', '2025-08-19 13:15:02'),
(168, 'App\\Models\\User', 5, 'auth-token', '63e6c4fb1223bf731f12370d13f964efe8152f6cfbec9acb52ed1e474a7b5cd6', '[\"*\"]', NULL, NULL, '2025-08-19 13:15:28', '2025-08-19 13:15:28'),
(169, 'App\\Models\\User', 5, 'auth-token', '51aab8d806a188da69931811546199fbe3ef5a3bb73dbcbc9a4d0e3725c59fa7', '[\"*\"]', NULL, NULL, '2025-08-19 13:15:53', '2025-08-19 13:15:53'),
(170, 'App\\Models\\User', 5, 'API Token', '0eb69d078281d8c71892aa4e51d79a39488714318468647f8b12f6f45e94d577', '[\"*\"]', '2025-08-19 13:16:50', NULL, '2025-08-19 13:16:49', '2025-08-19 13:16:50'),
(171, 'App\\Models\\User', 5, 'auth-token', 'bdd1c14f4eca540023ffdbe60883a88f01fafc4b2f01081c82084e1209e30ad6', '[\"*\"]', NULL, NULL, '2025-08-19 13:18:04', '2025-08-19 13:18:04'),
(172, 'App\\Models\\User', 5, 'auth-token', 'b2704ae88916e62f7ef54981e60ae63fad2b3e48890acb5116a29fdb555b7735', '[\"*\"]', NULL, NULL, '2025-08-19 16:03:31', '2025-08-19 16:03:31'),
(173, 'App\\Models\\User', 5, 'auth-token', '288a645a6eaf8776b4d758dce51662230fec8d1973fc0ebb56a2124a6f363014', '[\"*\"]', NULL, NULL, '2025-08-19 16:08:01', '2025-08-19 16:08:01'),
(174, 'App\\Models\\User', 5, 'auth-token', '6b70897080f84daef411725a354038c74678192c580285e732c30eb3a0def776', '[\"*\"]', NULL, NULL, '2025-08-19 16:23:11', '2025-08-19 16:23:11'),
(175, 'App\\Models\\User', 5, 'auth-token', '4e75630a36f9cee3897690f8663dc24b58912cdaff771b9609fd9247b2b5a501', '[\"*\"]', NULL, NULL, '2025-08-19 16:36:39', '2025-08-19 16:36:39'),
(176, 'App\\Models\\User', 5, 'auth-token', '5e35d33bfeb62e2dcf8ed1eff19e85034687f855aa472155c2390838a238c6f6', '[\"*\"]', NULL, NULL, '2025-08-19 16:49:53', '2025-08-19 16:49:53'),
(177, 'App\\Models\\User', 5, 'auth-token', 'fa54c539cc9ce075d4ac6c85f404b660844d62ed59ccdc3cc9ea7aae362287df', '[\"*\"]', NULL, NULL, '2025-08-19 16:50:07', '2025-08-19 16:50:07'),
(178, 'App\\Models\\User', 5, 'auth-token', '3acc151a92f8c60b452bc0b4a36468adef3e6ee16b8f89c2af7e75b5afef0752', '[\"*\"]', NULL, NULL, '2025-08-19 16:52:00', '2025-08-19 16:52:00'),
(179, 'App\\Models\\User', 5, 'auth-token', 'f6b49b76e617f78f3df457698e3302c4b4341a95ffbe36040fb86efd5e4cf26f', '[\"*\"]', NULL, NULL, '2025-08-19 17:01:42', '2025-08-19 17:01:42'),
(180, 'App\\Models\\User', 5, 'auth-token', 'b25fa0e39f8a0a0ed43d74e14955ce0e70aab6b9589bc1d1ac6100969aabcd08', '[\"*\"]', NULL, NULL, '2025-08-19 17:44:57', '2025-08-19 17:44:57'),
(181, 'App\\Models\\User', 5, 'auth-token', 'd1745182d16e3df2e01ca393c469d0260495a533cf3f82c2255604b7d5528f64', '[\"*\"]', NULL, NULL, '2025-08-19 17:46:15', '2025-08-19 17:46:15'),
(182, 'App\\Models\\User', 5, 'auth-token', '2e9f1959d0b36738e65364a9334966dbfb5250ae00e8c33283890b685c0600f9', '[\"*\"]', NULL, NULL, '2025-08-19 18:44:01', '2025-08-19 18:44:01'),
(183, 'App\\Models\\User', 5, 'auth-token', 'c4dd87376ba9975b684a6a863754c513575f721a08eab09c418ab17caf898efd', '[\"*\"]', NULL, NULL, '2025-08-19 18:46:05', '2025-08-19 18:46:05'),
(184, 'App\\Models\\User', 5, 'auth-token', 'a10a4b9b231311eb669a480042b01343ae0f0a595981aaaef72703fc2f90760f', '[\"*\"]', NULL, NULL, '2025-08-19 18:46:58', '2025-08-19 18:46:58'),
(185, 'App\\Models\\User', 5, 'auth-token', 'f64dccf71ef502818be15ad485103e634fd734741f3bde90c5b01ced2c098dd2', '[\"*\"]', NULL, NULL, '2025-08-19 18:48:09', '2025-08-19 18:48:09'),
(186, 'App\\Models\\User', 5, 'auth-token', '6a33914bce93db225c1721d993eff7f09b381ff78e5c4150cdfa86081014d977', '[\"*\"]', NULL, NULL, '2025-08-19 18:48:24', '2025-08-19 18:48:24'),
(187, 'App\\Models\\User', 5, 'auth-token', 'c687ac96f5d39a8523d33fbf89b65e9711fae2d58098c5c094eed77426fd1950', '[\"*\"]', NULL, NULL, '2025-08-19 18:48:37', '2025-08-19 18:48:37'),
(188, 'App\\Models\\User', 5, 'auth-token', '2520f751b106991b92dff64739db39ef8a9d92d0619341de57068ceb1b9c389f', '[\"*\"]', NULL, NULL, '2025-08-19 18:49:38', '2025-08-19 18:49:38'),
(189, 'App\\Models\\User', 5, 'auth-token', '013400b7e4adc8c5ad2ae9fbb77032e728fcd5a590a2d6d8e589ef1bcbaaeff9', '[\"*\"]', NULL, NULL, '2025-08-19 18:50:16', '2025-08-19 18:50:16'),
(190, 'App\\Models\\User', 5, 'auth-token', 'f78372d67b90b464f65855ecfd038e74e374e7bc747946bfbea44ff13b57abd1', '[\"*\"]', NULL, NULL, '2025-08-19 18:51:21', '2025-08-19 18:51:21'),
(191, 'App\\Models\\User', 5, 'auth-token', '2e3946d2a82a970cf8ba1f8e5d0e1ebad3f90b42c3e0ff0c50ad80c3eda45b4c', '[\"*\"]', NULL, NULL, '2025-08-19 18:51:49', '2025-08-19 18:51:49'),
(192, 'App\\Models\\User', 5, 'auth-token', '6b5c6589967e7e425639a4ed07987d139689d69a6f9edd7c80bb6ba703a7672a', '[\"*\"]', NULL, NULL, '2025-08-19 18:52:12', '2025-08-19 18:52:12'),
(193, 'App\\Models\\User', 5, 'auth-token', 'b7184e4fc1f87f7711913cd9df51d5eb346c99a82361a0f7d757e89851c4d2fa', '[\"*\"]', NULL, NULL, '2025-08-19 18:53:29', '2025-08-19 18:53:29'),
(194, 'App\\Models\\User', 5, 'auth-token', 'f5499fc19058b25dd74a1fd1c8b57701f9e256a965ac4ed4ca0d0e624454b505', '[\"*\"]', NULL, NULL, '2025-08-19 18:54:06', '2025-08-19 18:54:06'),
(195, 'App\\Models\\User', 5, 'auth-token', 'c2ba7e6f519ac2aab2d642a7c3f29d3e277fc1aa5558e17e2d81fda9f6243e6d', '[\"*\"]', NULL, NULL, '2025-08-19 18:55:52', '2025-08-19 18:55:52'),
(196, 'App\\Models\\User', 5, 'auth-token', '9fcb446e0fbd5cdd027e617f49f2deb2c26c59ee8f68fa770df2b4186fd9783f', '[\"*\"]', NULL, NULL, '2025-08-19 18:56:03', '2025-08-19 18:56:03'),
(197, 'App\\Models\\User', 5, 'auth-token', '4c2b47034364162b77a1c3636445008c2cd2467e5825de61b1674abf93809847', '[\"*\"]', NULL, NULL, '2025-08-19 18:56:45', '2025-08-19 18:56:45'),
(198, 'App\\Models\\User', 5, 'auth-token', 'b6ba4de64e81ebafd3abcda81c18ff31b2eff2b6faa791639070538402d59853', '[\"*\"]', NULL, NULL, '2025-08-19 19:07:19', '2025-08-19 19:07:19'),
(199, 'App\\Models\\User', 5, 'auth-token', '9f293b59addf44c0c3f19b44d1927ada32bd593f248d94f07757739525741d09', '[\"*\"]', NULL, NULL, '2025-08-19 19:33:27', '2025-08-19 19:33:27'),
(200, 'App\\Models\\User', 5, 'auth-token', '744d170d1e45a69743a827ae3f2981f5b7f4a0173ad1a43e472d4e50e318a5dc', '[\"*\"]', NULL, NULL, '2025-08-19 19:36:27', '2025-08-19 19:36:27'),
(201, 'App\\Models\\User', 5, 'auth-token', '4c230d6d4ba28fea384a4d34def60fff0a4f045d264da3e0eb570b2fb5016590', '[\"*\"]', NULL, NULL, '2025-08-19 19:38:01', '2025-08-19 19:38:01'),
(202, 'App\\Models\\User', 5, 'auth-token', '6e6c80f3bd8c192132b1e39894598fe99fcdea9903f1788d242da3b631fc848f', '[\"*\"]', '2025-08-19 19:42:33', NULL, '2025-08-19 19:42:32', '2025-08-19 19:42:33'),
(203, 'App\\Models\\User', 5, 'auth-token', 'a3dfe9e531e4c9dbdebc846c74af4aff0939de8f46fac27d7c127ace3a06b09e', '[\"*\"]', '2025-08-19 19:45:59', NULL, '2025-08-19 19:45:58', '2025-08-19 19:45:59'),
(204, 'App\\Models\\User', 5, 'auth-token', '31d0819f45ab3f3bae489f49e7d6e8f66a5860bbe4da61944ccb00b6e59ae6a0', '[\"*\"]', '2025-08-19 19:46:12', NULL, '2025-08-19 19:46:11', '2025-08-19 19:46:12'),
(205, 'App\\Models\\User', 5, 'auth-token', 'e52800b3bd4e698174c0673adf789f31e5cee18652da66c24d06d779444e20f2', '[\"*\"]', '2025-08-19 19:46:35', NULL, '2025-08-19 19:46:22', '2025-08-19 19:46:35'),
(206, 'App\\Models\\User', 5, 'auth-token', '3afca5d15e660427b8ce409be08f2a3c33d40f4689b440768bac0f29f83c0622', '[\"*\"]', '2025-08-19 19:47:22', NULL, '2025-08-19 19:46:41', '2025-08-19 19:47:22'),
(207, 'App\\Models\\User', 5, 'auth-token', '8c5cf9062c83dbbf09b742ff3fa22ef2950fbb95738108676a75a7ecdbfb2500', '[\"*\"]', '2025-08-19 19:47:47', NULL, '2025-08-19 19:47:27', '2025-08-19 19:47:47'),
(208, 'App\\Models\\User', 5, 'auth-token', '0b98a8f51b54863c84e4c38a65e22fee7040dc68cb24e4792df8fef60099ac5e', '[\"*\"]', '2025-08-19 19:48:28', NULL, '2025-08-19 19:47:51', '2025-08-19 19:48:28'),
(209, 'App\\Models\\User', 5, 'auth-token', '9862cf62d4f0d01795019801e72d50ed287b6912b2ffab33e61cab63fc1ec8fb', '[\"*\"]', '2025-08-19 19:50:04', NULL, '2025-08-19 19:48:31', '2025-08-19 19:50:04'),
(210, 'App\\Models\\User', 5, 'auth-token', '38897e8f218ac74e305eeae25294044c4f5608c6132805354aef994049014190', '[\"*\"]', '2025-08-19 19:57:23', NULL, '2025-08-19 19:50:07', '2025-08-19 19:57:23'),
(211, 'App\\Models\\User', 5, 'auth-token', '2fe86010578f4c415837ccaf90ec7481b5bde46314dce0912491d67af7428511', '[\"*\"]', '2025-08-19 20:06:15', NULL, '2025-08-19 20:04:11', '2025-08-19 20:06:15'),
(212, 'App\\Models\\User', 5, 'auth-token', 'd95b4baf68870ccdd99f8a04670f05260c599929c07bc26fdb09702d802087ad', '[\"*\"]', '2025-08-19 20:09:25', NULL, '2025-08-19 20:09:25', '2025-08-19 20:09:25'),
(213, 'App\\Models\\User', 5, 'auth-token', '6b163f471af98816457d52709082b012377f7fed493db0631c0ac109a99a2031', '[\"*\"]', '2025-08-19 20:12:24', NULL, '2025-08-19 20:12:24', '2025-08-19 20:12:24'),
(214, 'App\\Models\\User', 5, 'auth-token', '1f1f70db43f44d7dd6a37f392b455aac5f96b7bfa1a8661692b0d0e071c01ecd', '[\"*\"]', '2025-08-19 20:13:29', NULL, '2025-08-19 20:13:28', '2025-08-19 20:13:29'),
(215, 'App\\Models\\User', 5, 'auth-token', '4ea6de164d89e08981a18109d5bee8198c6fa043e588c59527d47888af025509', '[\"*\"]', '2025-08-19 20:14:08', NULL, '2025-08-19 20:14:07', '2025-08-19 20:14:08'),
(216, 'App\\Models\\User', 5, 'auth-token', '7f5355229e55f3edb960fc32eb843cfe0a67a642a1e1753d269bf574e23616c5', '[\"*\"]', '2025-08-19 20:15:50', NULL, '2025-08-19 20:15:15', '2025-08-19 20:15:50'),
(217, 'App\\Models\\User', 5, 'auth-token', '1adc1e897e9d405c72e408b9f0063decb4829173dbc1f4e7d2ffa84ef2e88ce7', '[\"*\"]', '2025-08-19 20:19:52', NULL, '2025-08-19 20:19:36', '2025-08-19 20:19:52'),
(218, 'App\\Models\\User', 5, 'auth-token', 'c2779d01bac3dbebe297c7e8790d384bacc0f7172cc40922f7c2bdd0629409f2', '[\"*\"]', '2025-08-20 02:49:57', NULL, '2025-08-20 02:49:42', '2025-08-20 02:49:57'),
(219, 'App\\Models\\User', 5, 'auth-token', '0a86a1cbe2ca09b97cd19395fbc902d1b1ce0145b749309de462d4253522d327', '[\"*\"]', '2025-08-20 02:54:41', NULL, '2025-08-20 02:53:02', '2025-08-20 02:54:41'),
(220, 'App\\Models\\User', 5, 'auth-token', '3033537cdfbaff0e284efe2d22202b272dfd070379755fe815b807e9d53c7b70', '[\"*\"]', '2025-08-20 02:56:40', NULL, '2025-08-20 02:56:39', '2025-08-20 02:56:40'),
(221, 'App\\Models\\User', 5, 'auth-token', '6c2790993470329befec1e4e11a36fb040da7c857066d57b83d81c8fbf8d484f', '[\"*\"]', '2025-08-20 03:08:38', NULL, '2025-08-20 03:08:38', '2025-08-20 03:08:38'),
(222, 'App\\Models\\User', 5, 'auth-token', '28dedc5ed76967f067087712de5cc64a2aa578c0469ac75d4922c87f14b53861', '[\"*\"]', '2025-08-20 03:12:41', NULL, '2025-08-20 03:12:40', '2025-08-20 03:12:41'),
(223, 'App\\Models\\User', 5, 'auth-token', '59871805809b8f50ce3b454f4b3dfc473dec7da334796438e5db8ebb2cfbc022', '[\"*\"]', '2025-08-20 03:15:39', NULL, '2025-08-20 03:15:37', '2025-08-20 03:15:39'),
(224, 'App\\Models\\User', 5, 'auth-token', '3fa4376c3ccb0d66d4c812aac660909a1e7440d47733e331eb3e2460084d1d1f', '[\"*\"]', NULL, NULL, '2025-08-20 03:24:21', '2025-08-20 03:24:21'),
(225, 'App\\Models\\User', 5, 'auth-token', '5134efd78f596590bad3c9a95e7767e86cf681dbbaca9105e9d8383336f04479', '[\"*\"]', NULL, NULL, '2025-08-20 03:25:39', '2025-08-20 03:25:39'),
(226, 'App\\Models\\User', 5, 'auth-token', '4651b7472eea8666b524c3037a3755b660ee0e3022525e8d97f557ef4bc773df', '[\"*\"]', NULL, NULL, '2025-08-20 03:26:08', '2025-08-20 03:26:08'),
(227, 'App\\Models\\User', 5, 'auth-token', '01ce4a44c421436447d2b921ce65fac14a680c9d097073ace3a4cadf13f97029', '[\"*\"]', NULL, NULL, '2025-08-20 03:29:21', '2025-08-20 03:29:21'),
(228, 'App\\Models\\User', 5, 'auth-token', '9cbd5ea256103c514c3280de66908fecf174d67f9817d97bcbe46ce4c6f5e946', '[\"*\"]', NULL, NULL, '2025-08-20 03:29:58', '2025-08-20 03:29:58'),
(229, 'App\\Models\\User', 5, 'auth-token', '387c7ec396f990262deda5703187d08620e7016a20b0be5221720f7f154add01', '[\"*\"]', NULL, NULL, '2025-08-20 03:30:07', '2025-08-20 03:30:07'),
(230, 'App\\Models\\User', 5, 'auth-token', 'c50ad7cfe181aba4319958f8e74ebe30b5f57dff292cc9ceac8ae4c27dbfce6b', '[\"*\"]', NULL, NULL, '2025-08-20 03:30:31', '2025-08-20 03:30:31'),
(231, 'App\\Models\\User', 5, 'auth-token', '43e45b2ef779d562eaa30e96260e4b20e8b7c3d40553be2f86369eefdc8f80a3', '[\"*\"]', NULL, NULL, '2025-08-20 03:30:43', '2025-08-20 03:30:43'),
(232, 'App\\Models\\User', 5, 'auth-token', '9eea395aa6fade9afbabfd1f05e16326ab71350721d30d82ecd7a2ac0d34de2d', '[\"*\"]', NULL, NULL, '2025-08-20 03:30:45', '2025-08-20 03:30:45'),
(233, 'App\\Models\\User', 5, 'auth-token', '2f22dd5a565f2afe68e6b54c2d957e4e99667cbde144f0b6a1e717ec8bc64b88', '[\"*\"]', NULL, NULL, '2025-08-20 03:30:47', '2025-08-20 03:30:47'),
(234, 'App\\Models\\User', 5, 'auth-token', '40aacff3588b9fdc732cbce0ef7daa47442564ded0c6545b487763f99dc1839b', '[\"*\"]', '2025-08-20 03:38:48', NULL, '2025-08-20 03:38:46', '2025-08-20 03:38:48'),
(235, 'App\\Models\\User', 5, 'auth-token', '254775f5a5ca77d51544ceb4bc55c89afe59b3ffb56f0b06d4d3ba4963be0e9b', '[\"*\"]', NULL, NULL, '2025-08-20 03:45:10', '2025-08-20 03:45:10'),
(236, 'App\\Models\\User', 5, 'auth-token', '420ecfec294ed9790096fa05aedd94bef50c7c0b601a335a797826d1b72e95b3', '[\"*\"]', NULL, NULL, '2025-08-20 03:51:54', '2025-08-20 03:51:54'),
(237, 'App\\Models\\User', 5, 'auth-token', 'cd533f74457ef471fb0ab233d18ec16bb8ae57f56f3f30a9610687eb45ff622c', '[\"*\"]', '2025-08-20 03:59:01', NULL, '2025-08-20 03:52:09', '2025-08-20 03:59:01'),
(238, 'App\\Models\\User', 5, 'auth-token', 'f526780c8629b5a74daf63791b15de8855b9cb9e11a50ce23caad33fd4c9d78e', '[\"*\"]', '2025-08-20 04:00:47', NULL, '2025-08-20 03:59:01', '2025-08-20 04:00:47'),
(239, 'App\\Models\\User', 5, 'auth-token', '58e08a140624bdde0fb9daa071cc2d6aa7c8c905734fb792e07739987e85871d', '[\"*\"]', '2025-08-20 04:05:34', NULL, '2025-08-20 04:00:47', '2025-08-20 04:05:34'),
(240, 'App\\Models\\User', 5, 'auth-token', '82c62f9a76ea4d899f7b9a1551dd211cd8173b22341ad0e1aef3ed703da3a1ca', '[\"*\"]', NULL, NULL, '2025-08-20 04:05:34', '2025-08-20 04:05:34'),
(241, 'App\\Models\\User', 5, 'auth-token', '46942b6d3719026ab0d279d9664ab35ca915447e9a87692c0cea808605dad5eb', '[\"*\"]', '2025-08-20 04:26:32', NULL, '2025-08-20 04:26:01', '2025-08-20 04:26:32'),
(242, 'App\\Models\\User', 5, 'auth-token', '765d3319f4875af5fc2270a952824413c4a598c9ed7e94105f4bd0ef086e8004', '[\"*\"]', '2025-08-20 04:27:46', NULL, '2025-08-20 04:26:32', '2025-08-20 04:27:46'),
(243, 'App\\Models\\User', 5, 'auth-token', 'a66449e2e55c1f8f6109558f59d115e0645dc580c3acd23a556090d12251255c', '[\"*\"]', '2025-08-20 04:28:11', NULL, '2025-08-20 04:27:45', '2025-08-20 04:28:11'),
(244, 'App\\Models\\User', 5, 'auth-token', 'c335a3a89530483ecab2db95e2341f2d9798e20a362e8f913837b48f433ec839', '[\"*\"]', '2025-08-20 04:29:18', NULL, '2025-08-20 04:28:11', '2025-08-20 04:29:18'),
(245, 'App\\Models\\User', 5, 'auth-token', 'df618c27d8061072405c499e4f9a737c3fa1fb28ae82d9d5031fac9ca7519324', '[\"*\"]', NULL, NULL, '2025-08-20 04:29:18', '2025-08-20 04:29:18'),
(246, 'App\\Models\\User', 5, 'auth-token', '04d7de4458cc27f0d8242df411cf28cf7107e19099c75f461bd1474e0a1a907c', '[\"*\"]', '2025-08-20 04:33:43', NULL, '2025-08-20 04:33:27', '2025-08-20 04:33:43'),
(247, 'App\\Models\\User', 5, 'auth-token', 'f5d91c0a5243e71657601359a3fb811b6147eb14ea21526d8c0332e23a84334b', '[\"*\"]', '2025-08-20 04:33:55', NULL, '2025-08-20 04:33:43', '2025-08-20 04:33:55'),
(249, 'App\\Models\\User', 5, 'auth-token', 'e410928e8bd82781e296460f0a42aa6982e6f0fb47c4d898d01d9011c04ab35c', '[\"*\"]', '2025-08-20 04:34:52', NULL, '2025-08-20 04:34:46', '2025-08-20 04:34:52'),
(250, 'App\\Models\\User', 5, 'auth-token', '89c78d22b3cb9091f95317abed596157bb3f8c4f13caf3199defa1c91a7cff26', '[\"*\"]', '2025-08-20 04:34:58', NULL, '2025-08-20 04:34:52', '2025-08-20 04:34:58'),
(251, 'App\\Models\\User', 5, 'auth-token', 'ade60c7061f91d855f59d8e3b78182ce067973b83a4bcef9f6e44edd54cdf5f7', '[\"*\"]', '2025-08-20 04:41:08', NULL, '2025-08-20 04:34:58', '2025-08-20 04:41:08'),
(252, 'App\\Models\\User', 5, 'auth-token', 'c97ffb1a3ac5d207e13e4390d6fd170b554a3ef912c598190ec7dea79431f4f0', '[\"*\"]', '2025-08-20 04:56:35', NULL, '2025-08-20 04:41:07', '2025-08-20 04:56:35'),
(253, 'App\\Models\\User', 5, 'auth-token', '8b8c7adcd2e6d5b94a6e17613f7b89daae1eb1a3edd4ae9c661160bbb2e56033', '[\"*\"]', '2025-08-20 04:57:14', NULL, '2025-08-20 04:56:34', '2025-08-20 04:57:14'),
(254, 'App\\Models\\User', 5, 'auth-token', '20327744c4b0f10152688f5d604ed21aa612a2dc8ae5fe94f613a621aa959eff', '[\"*\"]', '2025-08-20 04:57:37', NULL, '2025-08-20 04:57:14', '2025-08-20 04:57:37'),
(255, 'App\\Models\\User', 5, 'auth-token', 'b20a53ea698788e1998865b95ecfbbaafc96db2d30052e1693abaf77f3ac53b4', '[\"*\"]', '2025-08-20 04:57:39', NULL, '2025-08-20 04:57:37', '2025-08-20 04:57:39'),
(256, 'App\\Models\\User', 5, 'auth-token', '696e7b7409a214fee0667dffe14969e6dff4321cb2ae9918d482201e2fb96bc3', '[\"*\"]', '2025-08-20 04:58:16', NULL, '2025-08-20 04:57:38', '2025-08-20 04:58:16'),
(257, 'App\\Models\\User', 5, 'auth-token', '31f4bc6f918be503ab083f4727908f74689615021d1562ae365ee52db364553c', '[\"*\"]', '2025-08-20 04:58:38', NULL, '2025-08-20 04:58:16', '2025-08-20 04:58:38'),
(258, 'App\\Models\\User', 5, 'auth-token', '4b44e4fdb8ecb58d1b6bbe5b3d014927937ce282bbe893fcaa7cf1e22dcb899c', '[\"*\"]', '2025-08-20 04:59:36', NULL, '2025-08-20 04:58:37', '2025-08-20 04:59:36'),
(259, 'App\\Models\\User', 5, 'auth-token', '7219b05b7e52cdfc5ec324d81ba473996ddbb58d0480d3b49783201c37b85b35', '[\"*\"]', '2025-08-20 05:00:06', NULL, '2025-08-20 04:59:36', '2025-08-20 05:00:06'),
(260, 'App\\Models\\User', 5, 'auth-token', '3de754791516ca3808f867767ed009b647fed1ab9a25f480a77b4a8fc1593b59', '[\"*\"]', '2025-08-20 11:59:27', NULL, '2025-08-20 05:00:06', '2025-08-20 11:59:27'),
(261, 'App\\Models\\User', 5, 'auth-token', '5c49d205600191f9e8a9124b524a7215870911b7097e7415b455abe7c10bc74d', '[\"*\"]', '2025-08-20 12:00:42', NULL, '2025-08-20 11:59:26', '2025-08-20 12:00:42'),
(263, 'App\\Models\\User', 5, 'auth-token', '33a9edd511967c45a49ebbe9075da169308240f2a30119f9e50ea1a6aa99601b', '[\"*\"]', '2025-08-20 12:02:58', NULL, '2025-08-20 12:02:46', '2025-08-20 12:02:58'),
(264, 'App\\Models\\User', 5, 'auth-token', '0038f3bebdf8fd7a1b58cceff7ef29e6718b7a401fd10c733d239400f351b526', '[\"*\"]', '2025-08-20 12:17:41', NULL, '2025-08-20 12:02:58', '2025-08-20 12:17:41'),
(265, 'App\\Models\\User', 5, 'auth-token', 'd557a36921c81c4da74bad9eeb620378a988d3f6a5dd7bebaea19c85a4959e8f', '[\"*\"]', '2025-08-20 12:26:52', NULL, '2025-08-20 12:17:41', '2025-08-20 12:26:52'),
(266, 'App\\Models\\User', 5, 'auth-token', 'ef70af6edf1fdf21d80be211bb912598952d389fb7491f07c2d84147c8a6980b', '[\"*\"]', '2025-08-20 12:29:24', NULL, '2025-08-20 12:26:52', '2025-08-20 12:29:24'),
(267, 'App\\Models\\User', 5, 'auth-token', '9a3187fc867069c3103856701234b9474fad318d6c2f72baa9820cf1eaf4e485', '[\"*\"]', '2025-08-20 12:31:30', NULL, '2025-08-20 12:29:24', '2025-08-20 12:31:30'),
(268, 'App\\Models\\User', 5, 'auth-token', '90b267b5a6fbf55959ac756bd14ea8aa4088710c2994a02512cb2d80b0a20b80', '[\"*\"]', '2025-08-20 12:31:33', NULL, '2025-08-20 12:31:30', '2025-08-20 12:31:33'),
(269, 'App\\Models\\User', 5, 'auth-token', 'b0037c88868a2ae538ed8cdeb1975dfe93f1ccd19f16ab84b2c5723ffcbf1403', '[\"*\"]', '2025-08-20 12:31:46', NULL, '2025-08-20 12:31:33', '2025-08-20 12:31:46'),
(270, 'App\\Models\\User', 5, 'auth-token', '11987e94de16b37aa95c5cbf0a854d4e1a0a904ea4f1a57ff2cb69d5dcd081cc', '[\"*\"]', '2025-08-20 12:31:47', NULL, '2025-08-20 12:31:46', '2025-08-20 12:31:47'),
(271, 'App\\Models\\User', 5, 'auth-token', '702d14b8bc9bd5684df376ac23b5bfdfa22d2115d9df514d4066080b0ff57790', '[\"*\"]', '2025-08-20 12:32:28', NULL, '2025-08-20 12:31:47', '2025-08-20 12:32:28'),
(272, 'App\\Models\\User', 5, 'auth-token', '281b2fdda0f77f46505285969ae3fd0af9e6875f9ac92b786236238f43757fdf', '[\"*\"]', '2025-08-20 12:33:12', NULL, '2025-08-20 12:32:28', '2025-08-20 12:33:12'),
(273, 'App\\Models\\User', 5, 'auth-token', '96793394abe7c79b81a4881fae7ca6fd2b58d22521469ef31c28fe0e57e09efe', '[\"*\"]', '2025-08-20 12:33:33', NULL, '2025-08-20 12:33:12', '2025-08-20 12:33:33'),
(274, 'App\\Models\\User', 5, 'auth-token', 'baa017bb69a92a5053ebff3787cc48a8f10616554c320fce3a535f0a8364adc8', '[\"*\"]', '2025-08-20 12:33:43', NULL, '2025-08-20 12:33:33', '2025-08-20 12:33:43'),
(275, 'App\\Models\\User', 5, 'auth-token', 'a0113ef3fe5a56fdff9857b16d1fac11052186bc8d50df6bed0183d727e160d7', '[\"*\"]', '2025-08-20 12:42:39', NULL, '2025-08-20 12:33:43', '2025-08-20 12:42:39'),
(276, 'App\\Models\\User', 5, 'auth-token', 'bb67070b5961bbe497ea4f6a2e5d7208e6ba19d2ea637c260d4cba04aa810183', '[\"*\"]', '2025-08-20 12:42:47', NULL, '2025-08-20 12:42:39', '2025-08-20 12:42:47'),
(277, 'App\\Models\\User', 5, 'auth-token', '714aa4d43c1bd8f60e8d27871006317f773a49f96b9ac9a68e4e5176eb2256b4', '[\"*\"]', '2025-08-20 12:57:34', NULL, '2025-08-20 12:42:47', '2025-08-20 12:57:34'),
(278, 'App\\Models\\User', 5, 'auth-token', '69cbd6aef048ae5f393bf9e6e89e25d14b486d15557606b0112145bc718fe969', '[\"*\"]', '2025-08-20 13:11:42', NULL, '2025-08-20 12:57:33', '2025-08-20 13:11:42'),
(279, 'App\\Models\\User', 5, 'auth-token', '4d377246607829a8a75139e06c79d1b94a88c1d141d6610e232b8b984fa19f8f', '[\"*\"]', '2025-08-20 13:12:56', NULL, '2025-08-20 13:11:42', '2025-08-20 13:12:56'),
(280, 'App\\Models\\User', 5, 'auth-token', 'efbde07c08603666a9c65ee0bf29fc1f578ae5972b698948b3b25b6bc6df71dc', '[\"*\"]', '2025-08-20 13:13:19', NULL, '2025-08-20 13:12:56', '2025-08-20 13:13:19'),
(281, 'App\\Models\\User', 5, 'auth-token', '52f797fdbfe2dc14cf3b11318aa0e18ae14331b0007be49e99c8ce620c4f5618', '[\"*\"]', '2025-08-20 13:13:43', NULL, '2025-08-20 13:13:19', '2025-08-20 13:13:43'),
(282, 'App\\Models\\User', 5, 'auth-token', '6572585aa4d94acf02289124c05158b5421f34aacebfa0af06b920b2b560a198', '[\"*\"]', '2025-08-20 13:13:55', NULL, '2025-08-20 13:13:43', '2025-08-20 13:13:55'),
(283, 'App\\Models\\User', 5, 'auth-token', '42dc41f4ac47eff368c9a4fa26b26796ce1945703350314aac9bea8c9b9179f0', '[\"*\"]', '2025-08-20 13:18:29', NULL, '2025-08-20 13:13:55', '2025-08-20 13:18:29'),
(284, 'App\\Models\\User', 5, 'auth-token', 'e95660966f1d7cdea54ee591f9b9a5a6f30bc2b8e20ffb82317f20e1ee46709d', '[\"*\"]', '2025-08-20 13:24:39', NULL, '2025-08-20 13:18:29', '2025-08-20 13:24:39'),
(285, 'App\\Models\\User', 5, 'auth-token', 'ea1d04eed3c497d85b487df63cd31e60afc434ffba8cd61509266263a2c8cd44', '[\"*\"]', '2025-08-20 13:24:57', NULL, '2025-08-20 13:24:39', '2025-08-20 13:24:57'),
(286, 'App\\Models\\User', 5, 'auth-token', 'c8c9db8cec435c992a85b1dd211ab77586f537c30d0bcaf35f9470f795885735', '[\"*\"]', '2025-08-20 13:28:18', NULL, '2025-08-20 13:24:57', '2025-08-20 13:28:18'),
(287, 'App\\Models\\User', 5, 'auth-token', '4cecff1e20caa9b9f4c41e1cf8c542456680a66649d09425a515c796021ee80e', '[\"*\"]', '2025-08-20 13:30:35', NULL, '2025-08-20 13:28:18', '2025-08-20 13:30:35'),
(288, 'App\\Models\\User', 5, 'auth-token', '691abea6316a6879391ecabcf8cf4a6e4c23854b9ccf69590e58003e0fbfebeb', '[\"*\"]', '2025-08-20 13:30:44', NULL, '2025-08-20 13:30:35', '2025-08-20 13:30:44'),
(289, 'App\\Models\\User', 5, 'auth-token', '197e79cf4ca6853c2fc86c8530307fb0207c5e84254ac844013b616b445cc6fa', '[\"*\"]', '2025-08-20 13:31:48', NULL, '2025-08-20 13:30:44', '2025-08-20 13:31:48'),
(290, 'App\\Models\\User', 5, 'auth-token', '4b99c4bebcdefbde7a5e4d22132e886cc6861808c6d17ba19d983efc60dcd7b6', '[\"*\"]', '2025-08-20 13:31:50', NULL, '2025-08-20 13:31:48', '2025-08-20 13:31:50'),
(291, 'App\\Models\\User', 5, 'auth-token', '7da0348b45371577f81eaff4380d5e081a279ecc4598aba38be82ef875063d55', '[\"*\"]', '2025-08-20 13:32:06', NULL, '2025-08-20 13:31:50', '2025-08-20 13:32:06'),
(292, 'App\\Models\\User', 5, 'auth-token', '4f7496bc2112a791b01517a5df98b6427d89dabfc89e13236e97549082eda9be', '[\"*\"]', '2025-08-20 13:32:15', NULL, '2025-08-20 13:32:05', '2025-08-20 13:32:15'),
(293, 'App\\Models\\User', 5, 'auth-token', '60f7ab4985fa9e7f9300bb9b1a7be4e092cbea8b83a366a89c54afca9ce89854', '[\"*\"]', '2025-08-20 13:32:16', NULL, '2025-08-20 13:32:14', '2025-08-20 13:32:16'),
(294, 'App\\Models\\User', 5, 'auth-token', '4297d610a914c632c18635b6bcfb469ce6cadc7e8237172047f31d3eb621e955', '[\"*\"]', '2025-08-20 13:33:30', NULL, '2025-08-20 13:32:16', '2025-08-20 13:33:30'),
(295, 'App\\Models\\User', 5, 'auth-token', '42e5a1d9b4ae6843ab6a020ef5163cc2f2fa140082ac69cb1c923b4a2bad31f8', '[\"*\"]', '2025-08-20 13:34:06', NULL, '2025-08-20 13:33:30', '2025-08-20 13:34:06'),
(296, 'App\\Models\\User', 5, 'auth-token', 'cdd026d885446da7565e353eda6d48754d3101272173c68dc2b78dc501642aed', '[\"*\"]', '2025-08-20 13:34:22', NULL, '2025-08-20 13:34:06', '2025-08-20 13:34:22'),
(297, 'App\\Models\\User', 5, 'auth-token', '619aa5b1ce445f25988d200c9eff6987c46175ab9b008b9d247594f9932277e2', '[\"*\"]', '2025-08-20 13:34:44', NULL, '2025-08-20 13:34:22', '2025-08-20 13:34:44'),
(298, 'App\\Models\\User', 5, 'auth-token', 'bd69b364ada3a94aac895effb3e8fb1fa05cc20be15e288ebee0fcbb526f4e4e', '[\"*\"]', '2025-08-20 13:36:26', NULL, '2025-08-20 13:34:44', '2025-08-20 13:36:26'),
(299, 'App\\Models\\User', 5, 'auth-token', 'a1e53d73c01def521f5f61939b44366ad348a36073cdb9030168ee87214a085c', '[\"*\"]', '2025-08-20 13:37:26', NULL, '2025-08-20 13:36:26', '2025-08-20 13:37:26'),
(300, 'App\\Models\\User', 5, 'auth-token', '78c46b2460b37dd1f411ea76e70c5e9e9fdcbe2a6c0e100479df94d7157bb658', '[\"*\"]', '2025-08-20 13:38:12', NULL, '2025-08-20 13:37:26', '2025-08-20 13:38:12'),
(301, 'App\\Models\\User', 5, 'auth-token', 'fbe9731aa74d11999f7b9bb0e3e2facdd543dfd0e96a4f6ecb20297b9c0cebfe', '[\"*\"]', '2025-08-20 13:38:59', NULL, '2025-08-20 13:38:12', '2025-08-20 13:38:59'),
(302, 'App\\Models\\User', 5, 'auth-token', 'c5811c4b31c38103af90c707be7ed9b30fa59a250ef5825d384538f5aeab0017', '[\"*\"]', '2025-08-20 13:39:18', NULL, '2025-08-20 13:38:59', '2025-08-20 13:39:18'),
(303, 'App\\Models\\User', 5, 'auth-token', 'd621b79830cc8cc5bc779fa817e344947a52a7afd32fb9df9f74ca08df261ea0', '[\"*\"]', '2025-08-20 13:39:38', NULL, '2025-08-20 13:39:18', '2025-08-20 13:39:38'),
(304, 'App\\Models\\User', 5, 'auth-token', '0c132fc5528608bebc9863901d2769069f0bc9d2e32c48f0c5fb8468b00d139c', '[\"*\"]', '2025-08-20 13:39:49', NULL, '2025-08-20 13:39:37', '2025-08-20 13:39:49'),
(305, 'App\\Models\\User', 5, 'auth-token', 'b59f0dded559d1a2f9cc28fdd9c5163b1c5d77d567cb95ad5850b264f70d4d90', '[\"*\"]', '2025-08-20 13:40:22', NULL, '2025-08-20 13:39:49', '2025-08-20 13:40:22'),
(306, 'App\\Models\\User', 5, 'auth-token', '66a281d378fb5600aba7f7b827c6449fac3922ec9543463395fa8eacaf18392a', '[\"*\"]', '2025-08-20 13:40:24', NULL, '2025-08-20 13:40:22', '2025-08-20 13:40:24'),
(307, 'App\\Models\\User', 5, 'auth-token', 'f31a0470a365a92a40208d5914975cfc6a5afc39343aaed867e02ec45c3b3816', '[\"*\"]', '2025-08-20 13:40:38', NULL, '2025-08-20 13:40:24', '2025-08-20 13:40:38'),
(308, 'App\\Models\\User', 5, 'auth-token', 'a2a1cc18e075a4a82ef0c5490da180b923bf48a9f9ddbb42cfc238bcdef715ec', '[\"*\"]', '2025-08-20 13:41:07', NULL, '2025-08-20 13:40:37', '2025-08-20 13:41:07'),
(309, 'App\\Models\\User', 5, 'auth-token', '8e92e0310b333763b734a2823bca8fc1ec9305663543aa0afc44713df6f0ddcb', '[\"*\"]', '2025-08-20 13:42:04', NULL, '2025-08-20 13:41:07', '2025-08-20 13:42:04'),
(310, 'App\\Models\\User', 5, 'auth-token', '49db3d72cf99e876d4a2a386feb3253970a3032dd1857d502d0e4b22261aa9dc', '[\"*\"]', '2025-08-20 13:42:51', NULL, '2025-08-20 13:42:04', '2025-08-20 13:42:51'),
(311, 'App\\Models\\User', 5, 'auth-token', '9bfe44b810fd523e86dedda24d934d35e4be68efaaaf3f6fc5b326db13c1cc4e', '[\"*\"]', '2025-08-20 13:43:04', NULL, '2025-08-20 13:42:51', '2025-08-20 13:43:04'),
(312, 'App\\Models\\User', 5, 'auth-token', 'd0ee22c51d170e5da67b8c0461be6a5e617cd1eaffba283c267f555459623b20', '[\"*\"]', '2025-08-20 13:43:14', NULL, '2025-08-20 13:43:04', '2025-08-20 13:43:14'),
(313, 'App\\Models\\User', 5, 'auth-token', 'a299e433f9aaf2be613238fc30d53094686899c7e9b1edbb2a875e158de8b4c8', '[\"*\"]', '2025-08-20 13:43:23', NULL, '2025-08-20 13:43:14', '2025-08-20 13:43:23'),
(314, 'App\\Models\\User', 5, 'auth-token', '5182997d3021cefd90e9505285713cdc8c02a4ff955bc686c457f058a0e89019', '[\"*\"]', '2025-08-20 13:44:11', NULL, '2025-08-20 13:43:23', '2025-08-20 13:44:11'),
(315, 'App\\Models\\User', 5, 'auth-token', '39dd6c78fe8f4933c5449e841573cd7c0b84bd75691f9cca7eee1becc54f9f28', '[\"*\"]', '2025-08-20 13:45:41', NULL, '2025-08-20 13:44:11', '2025-08-20 13:45:41'),
(316, 'App\\Models\\User', 5, 'auth-token', 'e5f98ef3c09d5187858c39c9a239b6f04a4110b82845e9421800b82f0215f2bf', '[\"*\"]', '2025-08-20 13:46:18', NULL, '2025-08-20 13:45:41', '2025-08-20 13:46:18'),
(317, 'App\\Models\\User', 5, 'auth-token', '9f9f4e31f944d86b683ea36a99982bf69b8fadf303d059e77d04c993033cdced', '[\"*\"]', '2025-08-20 13:46:29', NULL, '2025-08-20 13:46:18', '2025-08-20 13:46:29'),
(318, 'App\\Models\\User', 5, 'auth-token', 'c24f90b1d91e3c2f6bbcab7831aab6cd5b948f9e9b62e91c109b22f9d6d14fda', '[\"*\"]', '2025-08-20 13:46:54', NULL, '2025-08-20 13:46:29', '2025-08-20 13:46:54'),
(319, 'App\\Models\\User', 5, 'auth-token', '7030feabf9c3a5c708f97e282d41d3ce357d2527ac30ff857ebbfc846e311c2b', '[\"*\"]', '2025-08-20 13:53:16', NULL, '2025-08-20 13:46:54', '2025-08-20 13:53:16'),
(320, 'App\\Models\\User', 5, 'auth-token', '07427a5b9f3f3133f726606d7613b31c8806c5f74cf728fe2a8321229fef7bb2', '[\"*\"]', '2025-08-20 13:54:08', NULL, '2025-08-20 13:53:17', '2025-08-20 13:54:08'),
(321, 'App\\Models\\User', 5, 'auth-token', '5994e62d7c06b645d9edcad2a670f1ff1e4cecb6e265159360afd201ad78de9f', '[\"*\"]', '2025-08-20 14:01:21', NULL, '2025-08-20 13:54:09', '2025-08-20 14:01:21'),
(322, 'App\\Models\\User', 5, 'auth-token', '20fcf3dffc6313d08a89a279e78fdcecb72f95b597dde56ef246a2e49f08592f', '[\"*\"]', '2025-08-20 14:08:10', NULL, '2025-08-20 14:01:21', '2025-08-20 14:08:10'),
(323, 'App\\Models\\User', 5, 'auth-token', 'a49e72df0b2fb8f86f80cc4a4903c23c689152a7c3caf74d9db88895ba99c706', '[\"*\"]', '2025-08-20 14:16:25', NULL, '2025-08-20 14:08:10', '2025-08-20 14:16:25'),
(324, 'App\\Models\\User', 5, 'auth-token', 'e1894a76943f6cda5a1de25f670b3ea08f7eaefc882810f4c54f19a6077989e8', '[\"*\"]', '2025-08-20 14:52:00', NULL, '2025-08-20 14:16:25', '2025-08-20 14:52:00'),
(325, 'App\\Models\\User', 5, 'auth-token', '8f5c25dcff1c055c8bf1e115fa45fa785e518cdb32ea325dabfee2b0ab877901', '[\"*\"]', '2025-08-20 15:02:34', NULL, '2025-08-20 14:52:00', '2025-08-20 15:02:34'),
(326, 'App\\Models\\User', 5, 'auth-token', '1a893bbfaed16b4dcf2f84a1a3a09e1b0efd742d1f8631765c7b7c9d91b6ca86', '[\"*\"]', '2025-08-20 15:29:46', NULL, '2025-08-20 15:02:35', '2025-08-20 15:29:46'),
(327, 'App\\Models\\User', 5, 'auth-token', 'adab337eeaddfac4ad9144f6b7a717b17d7f8a96843413dfb2b10f8036cb98d4', '[\"*\"]', '2025-08-20 15:31:17', NULL, '2025-08-20 15:29:47', '2025-08-20 15:31:17'),
(328, 'App\\Models\\User', 5, 'auth-token', '264dbe32343e115be96e72d4e1c9aca9fdeab6caaa86745c8e28e018c1aaa5f1', '[\"*\"]', '2025-08-20 15:38:28', NULL, '2025-08-20 15:31:18', '2025-08-20 15:38:28'),
(329, 'App\\Models\\User', 5, 'auth-token', 'bc6d7c96f8586d59c0370c051d28347dd1d8042e31937e3dfc70e51a35d6de4a', '[\"*\"]', '2025-08-20 18:38:53', NULL, '2025-08-20 15:38:28', '2025-08-20 18:38:53'),
(330, 'App\\Models\\User', 5, 'auth-token', '842b1fcef00620be3149964be61d1b620455396f11aba8fce67d020cac80fc8e', '[\"*\"]', '2025-08-20 18:39:39', NULL, '2025-08-20 18:38:54', '2025-08-20 18:39:39'),
(331, 'App\\Models\\User', 5, 'auth-token', 'abe8443c11ea61fbfa7fbd06d1e75681443932f738776a091f6dadd455480a25', '[\"*\"]', '2025-08-20 18:40:02', NULL, '2025-08-20 18:39:39', '2025-08-20 18:40:02'),
(332, 'App\\Models\\User', 5, 'auth-token', '75908c1ec3bda2fd3fd8f8296dab962da6bbe9dfef7eb1ca078037a1445b0a05', '[\"*\"]', '2025-08-20 19:02:51', NULL, '2025-08-20 18:40:02', '2025-08-20 19:02:51'),
(333, 'App\\Models\\User', 5, 'auth-token', '405ebc5a5f6a90495529f0d28be62dd1bca70ab15d737144ce701eafe4c0a0b4', '[\"*\"]', '2025-08-20 19:03:10', NULL, '2025-08-20 19:02:52', '2025-08-20 19:03:10'),
(334, 'App\\Models\\User', 5, 'auth-token', '99ea08625c8e2479c31ce55f5a03b95522a5436b8c2b6f77c22b28f3777841b2', '[\"*\"]', NULL, NULL, '2025-08-20 19:03:02', '2025-08-20 19:03:02'),
(335, 'App\\Models\\User', 5, 'auth-token', '52dc60f487aabbd7de47bfaa0c9b86f307940cf4ac54e61766244f3957f49fba', '[\"*\"]', '2025-08-20 19:06:52', NULL, '2025-08-20 19:03:11', '2025-08-20 19:06:52'),
(336, 'App\\Models\\User', 5, 'auth-token', '63187f0e158a2dc862df3e345dd87235c7ea221a76b01007ad6e2c2117954300', '[\"*\"]', '2025-08-20 19:09:20', NULL, '2025-08-20 19:06:53', '2025-08-20 19:09:20'),
(337, 'App\\Models\\User', 5, 'auth-token', '3096edb987c5eaf1f32667b7b1b81b4cbe1be2bee17e8713e60fce2fa4c52f8d', '[\"*\"]', '2025-08-20 21:19:13', NULL, '2025-08-20 19:09:20', '2025-08-20 21:19:13'),
(338, 'App\\Models\\User', 5, 'auth-token', '558d7aeb1d5b96dcbb006f9671c2bff7d28b7abca93812ce0702497bfbdfcafa', '[\"*\"]', '2025-08-21 01:21:20', NULL, '2025-08-20 21:19:14', '2025-08-21 01:21:20'),
(350, 'App\\Models\\User', 5, 'auth-token', '276f96b1b444fa9e074d656ec73cedbbc207ac57687c6852081012bf3f982743', '[\"*\"]', '2025-08-21 22:25:03', NULL, '2025-08-21 19:51:18', '2025-08-21 22:25:03'),
(351, 'App\\Models\\User', 5, 'auth-token', 'b1b32908134d88a1ccb6940a961423ae8eee186d16ac0e9250c59a23316194e0', '[\"*\"]', '2025-08-22 12:11:21', NULL, '2025-08-21 22:25:03', '2025-08-22 12:11:21'),
(352, 'App\\Models\\User', 5, 'auth-token', '328ec80164ed6ea2b95efb6f01545d8623178a8292982d92ca737d0f55eada02', '[\"*\"]', '2025-08-22 15:38:20', NULL, '2025-08-22 12:11:21', '2025-08-22 15:38:20'),
(353, 'App\\Models\\User', 5, 'auth-token', '7d755735c2b400fde11db164b6b6bff618f0e2279c0dd235d94075eefcb851ec', '[\"*\"]', '2025-08-22 17:37:55', NULL, '2025-08-22 15:38:20', '2025-08-22 17:37:55'),
(393, 'App\\Models\\User', 2, 'auth-token', '52b11ac9012b42c2399678cdd8edf43cb6d579534719877eeb8ab918cf248ec4', '[\"*\"]', '2025-09-07 19:54:00', NULL, '2025-09-07 16:15:29', '2025-09-07 19:54:00'),
(395, 'App\\Models\\User', 2, 'auth-token', '0424cc87d44e63cccd1e6e4c7f3053373e90828c69a43a1e214b4f7d70f550c8', '[\"*\"]', '2025-09-09 15:18:53', NULL, '2025-09-09 11:58:03', '2025-09-09 15:18:53'),
(443, 'App\\Models\\User', 3, 'auth-token', '01a85f92692dafec8ef995267a35675376550cca274f3ea28caa6b7aadf90579', '[\"*\"]', '2025-09-22 01:40:11', NULL, '2025-09-20 19:07:08', '2025-09-22 01:40:11'),
(444, 'App\\Models\\User', 5, 'auth-token', 'cf2895e2b3e567310d357636510fb93e7c3a25177ee30b60d3894196fe299cc5', '[\"*\"]', '2025-09-28 18:37:56', NULL, '2025-09-27 15:06:32', '2025-09-28 18:37:56'),
(445, 'App\\Models\\User', 5, 'auth-token', '17051ea697379deac1f67edcf46d8ce05f268802f29eb90f5cd95d1d83c5005e', '[\"*\"]', '2025-10-01 02:00:09', NULL, '2025-09-29 11:57:30', '2025-10-01 02:00:09'),
(446, 'App\\Models\\User', 5, 'spa-token', '297ca32da9ed94cd2a10ce5ed3eaace480d1eede511a33c46d9107b344ca08b0', '[\"*\"]', '2025-10-01 12:37:48', NULL, '2025-10-01 12:37:43', '2025-10-01 12:37:48'),
(447, 'App\\Models\\User', 5, 'spa-token', 'de3b08b4e01eca30bfda7305571e1f5550b629c318de99db349f2df6f6868bbb', '[\"*\"]', '2025-10-09 20:09:23', NULL, '2025-10-01 12:37:43', '2025-10-09 20:09:23'),
(448, 'App\\Models\\User', 5, 'spa-token', '26f7201471608279494e2ab6385ce2ba6376b69abeefc8e6c03cebbe63cca260', '[\"*\"]', '2025-10-09 20:11:21', NULL, '2025-10-09 20:11:18', '2025-10-09 20:11:21'),
(449, 'App\\Models\\User', 5, 'spa-token', 'bbdaf2c5c5f3ced8433587d0199ea9233d538d9b7039641e297f5f61aafc271f', '[\"*\"]', '2025-10-09 20:11:35', NULL, '2025-10-09 20:11:18', '2025-10-09 20:11:35'),
(450, 'App\\Models\\User', 5, 'spa-token', 'cb3bf31873720820439a6b8efbb43bfe86f42ea2164db820df91a9ca6cf8ef87', '[\"*\"]', '2025-10-09 20:12:34', NULL, '2025-10-09 20:12:33', '2025-10-09 20:12:34'),
(451, 'App\\Models\\User', 5, 'spa-token', '47b96b52ed6424de07a06509b8039ae061c34b941b3fa07a16cabcd51f209759', '[\"*\"]', '2025-10-31 14:17:59', NULL, '2025-10-09 20:12:33', '2025-10-31 14:17:59'),
(452, 'App\\Models\\User', 5, 'spa-token', 'ef32a425dedd2b612f8a2344fbbdff9e20443b026586422fcce94239dedce043', '[\"*\"]', '2025-10-12 16:43:38', NULL, '2025-10-12 16:43:38', '2025-10-12 16:43:38'),
(453, 'App\\Models\\User', 5, 'spa-token', '322ef0b773c027e0b0a9a573391c9f7432277b995b00806bcf6bdee44da23a63', '[\"*\"]', '2025-11-14 15:50:31', NULL, '2025-10-12 16:43:38', '2025-11-14 15:50:31'),
(454, 'App\\Models\\User', 5, 'auth-token', 'a427b800821fde52bcd8527c48458fcee7d50d32b79bd7c5a157e0c8fd866b03', '[\"*\"]', '2025-10-13 15:31:45', NULL, '2025-10-13 15:25:54', '2025-10-13 15:31:45'),
(455, 'App\\Models\\User', 5, 'spa-token', 'f7b40be508ae3d17b381155906262fbe47816e740e4772ad66c6714ecaee1a18', '[\"*\"]', '2025-10-13 15:26:17', NULL, '2025-10-13 15:26:16', '2025-10-13 15:26:17'),
(456, 'App\\Models\\User', 5, 'spa-token', 'c8b7f9ea04637c4db112e3f75f720ea61d4e1c83e3bc43a66898272b47d0d4af', '[\"*\"]', '2025-10-13 15:26:18', NULL, '2025-10-13 15:26:16', '2025-10-13 15:26:18'),
(457, 'App\\Models\\User', 3, 'auth-token', '64f5edfe63138a53692ab407b1287325a65357f9622749a1730ab5dbfabf292f', '[\"*\"]', NULL, NULL, '2025-10-31 18:05:29', '2025-10-31 18:05:29'),
(458, 'App\\Models\\User', 3, 'auth-token', '32465c8df42e3e07d189e5a660a6b20fe7bbdb77b8746ab7b35670a4a3a3c0a4', '[\"*\"]', '2025-11-05 13:27:26', NULL, '2025-10-31 18:05:30', '2025-11-05 13:27:26'),
(459, 'App\\Models\\User', 5, 'auth-token', '2a70b2f599be386e243d7fd275434139df6e8472a554ad00571c10920d718084', '[\"*\"]', '2025-11-06 18:13:02', NULL, '2025-11-05 13:27:53', '2025-11-06 18:13:02'),
(460, 'App\\Models\\User', 5, 'auth-token', '05514c224d840ca3073336758af3693ee736ab4f3e50bf231a14031a28cb5201', '[\"*\"]', '2025-11-13 03:04:36', NULL, '2025-11-06 22:01:06', '2025-11-13 03:04:36'),
(461, 'App\\Models\\User', 5, 'mapa-pobreza-token', '37398c3441a79ba37c97e380bd7f9c96823f7c5e13fa3626c94abfdb8332f97e', '[\"*\"]', '2025-11-13 03:11:39', NULL, '2025-11-13 03:11:37', '2025-11-13 03:11:39'),
(462, 'App\\Models\\User', 5, 'mapa-pobreza-token', '889d56f130992455bb3226b94720cafabc4a293be6b734791bff267d23fe5fe9', '[\"*\"]', '2025-11-13 03:16:02', NULL, '2025-11-13 03:16:01', '2025-11-13 03:16:02'),
(463, 'App\\Models\\User', 5, 'mapa-pobreza-token', '04e2408a65b1a901d6427699f3786e5e0b54776d5cd57ffc06d7fb82bff04ce0', '[\"*\"]', '2025-11-13 03:17:38', NULL, '2025-11-13 03:17:37', '2025-11-13 03:17:38'),
(464, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'f0cccc3270144fab2e5215a5cd856cedad42f91fcc46087f7ccde9ad167cc504', '[\"*\"]', '2025-11-13 03:17:43', NULL, '2025-11-13 03:17:41', '2025-11-13 03:17:43'),
(465, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'ef472b35f9b932b93439889be4a6babe11a06d5c01ba61a1f6c5d6bf9fecef77', '[\"*\"]', '2025-11-13 03:17:54', NULL, '2025-11-13 03:17:52', '2025-11-13 03:17:54'),
(466, 'App\\Models\\User', 5, 'mapa-pobreza-token', '460a75d898340e90cbb81f61f793c1f6b6bc36409240e277db384e214177ab29', '[\"*\"]', '2025-11-13 03:22:27', NULL, '2025-11-13 03:22:25', '2025-11-13 03:22:27'),
(467, 'App\\Models\\User', 5, 'mapa-pobreza-token', '2f51888576b395d5a6259fa64218dd0eb9486153e0cfff0580c67e07c55504e8', '[\"*\"]', '2025-11-13 03:22:32', NULL, '2025-11-13 03:22:31', '2025-11-13 03:22:32'),
(468, 'App\\Models\\User', 5, 'mapa-pobreza-token', '370dc5c8fed8a852fa4709f4efcafb7b79635d98ac6a96d48d68d7a9a6d91eba', '[\"*\"]', '2025-11-13 03:22:51', NULL, '2025-11-13 03:22:48', '2025-11-13 03:22:51'),
(469, 'App\\Models\\User', 5, 'mapa-pobreza-token', '46dcc0cd0f3170c50ad01d2f3328c2e62251b80419f188ed0cb1883a23b1c802', '[\"*\"]', '2025-11-13 03:22:55', NULL, '2025-11-13 03:22:54', '2025-11-13 03:22:55'),
(470, 'App\\Models\\User', 5, 'mapa-pobreza-token', '9cf1a050a5da7e92a6da663853e8eb6201911e001cb24c321f1e5dc3c2d1ec13', '[\"*\"]', '2025-11-13 03:23:34', NULL, '2025-11-13 03:23:32', '2025-11-13 03:23:34'),
(471, 'App\\Models\\User', 5, 'mapa-pobreza-token', '17b5786c11e9f43ac79c80793b438d3c6c22e0a861ddfa8879c2a4aa3ee7cb8e', '[\"*\"]', '2025-11-13 03:23:48', NULL, '2025-11-13 03:23:46', '2025-11-13 03:23:48'),
(472, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'e6a125699e8930162973204c2327de2d45a59243fc196637d9f6e6fed1256068', '[\"*\"]', '2025-11-13 03:23:52', NULL, '2025-11-13 03:23:49', '2025-11-13 03:23:52'),
(473, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'e70ccd5e94350198987eef327495505e1312c52e383a5be830ade3958cf4ac2e', '[\"*\"]', '2025-11-13 03:25:15', NULL, '2025-11-13 03:25:13', '2025-11-13 03:25:15'),
(474, 'App\\Models\\User', 5, 'mapa-pobreza-token', '6d8128f0a259fa15a9afe461fc8d0a967571ef23cec9c96c6a20bb8d26dfbf89', '[\"*\"]', '2025-11-13 03:26:19', NULL, '2025-11-13 03:26:18', '2025-11-13 03:26:19'),
(475, 'App\\Models\\User', 5, 'mapa-pobreza-token', '846ef1549410a94948e30dcd387f11f7b47573c7f6ba0c2b632adcc058823851', '[\"*\"]', '2025-11-13 03:26:49', NULL, '2025-11-13 03:26:47', '2025-11-13 03:26:49'),
(476, 'App\\Models\\User', 5, 'mapa-pobreza-token', '149e0f8791cb2c34954b10c8d2a8c5424bac10e70fae3a7ad3685154c9625681', '[\"*\"]', '2025-11-13 03:34:47', NULL, '2025-11-13 03:34:44', '2025-11-13 03:34:47'),
(477, 'App\\Models\\User', 5, 'mapa-pobreza-token', '236789f6ba2188f52a734fa16b21b699f81cc5f9a88ed8b2a0d3f2de8e3bdc64', '[\"*\"]', '2025-11-13 03:34:51', NULL, '2025-11-13 03:34:50', '2025-11-13 03:34:51'),
(478, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'd45837d759b9d501e337f05a0cafc489e05fd4aa8cf97524188bda60f7106e4b', '[\"*\"]', '2025-11-13 03:36:14', NULL, '2025-11-13 03:36:13', '2025-11-13 03:36:14'),
(479, 'App\\Models\\User', 5, 'mapa-pobreza-token', '3b13f73c158aaec9282f69d583e668577ad97936f6a1f03cdabec483ac42f9ab', '[\"*\"]', '2025-11-13 03:37:05', NULL, '2025-11-13 03:37:03', '2025-11-13 03:37:05'),
(480, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'eaaa858af63e78fcad30c0ef4b231d0661ce54f327ac717837122b6bd17c018d', '[\"*\"]', '2025-11-13 03:41:02', NULL, '2025-11-13 03:40:59', '2025-11-13 03:41:02'),
(481, 'App\\Models\\User', 5, 'mapa-pobreza-token', '145422833e2ded38acb5f7014e3cf8f6953012cf5ef9fa8c609a60ed5d4fbfdf', '[\"*\"]', '2025-11-13 03:46:05', NULL, '2025-11-13 03:46:02', '2025-11-13 03:46:05'),
(482, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'a19ba3b994bd0c3f6f10cc729b61932bf1b9a04277a6dbf139e8c5047f47e068', '[\"*\"]', '2025-11-13 03:48:47', NULL, '2025-11-13 03:48:46', '2025-11-13 03:48:47'),
(483, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'fe8e8fbcd4beaaad1404c2c01730b8fe3f7f9baf2281e9357688049db11c471a', '[\"*\"]', '2025-11-13 04:00:57', NULL, '2025-11-13 03:53:39', '2025-11-13 04:00:57'),
(484, 'App\\Models\\User', 5, 'mapa-pobreza-token', 'e1ec05dc4562c08e74141d2d0af5f0952a4f72521149db23e5028a63f6182292', '[\"*\"]', '2025-11-13 04:01:08', NULL, '2025-11-13 04:01:07', '2025-11-13 04:01:08'),
(485, 'App\\Models\\User', 5, 'mapa-pobreza-token', '701c831460195ddecf250a59f091ea60e0bfad5a529f946f9e493432aaa149fe', '[\"*\"]', '2025-11-13 04:01:46', NULL, '2025-11-13 04:01:45', '2025-11-13 04:01:46'),
(486, 'App\\Models\\User', 5, 'mapa-pobreza-token', '663b9ac9ed9e5efe1957f188c2f1fa52c1c65bd562447a467548e0db340d024e', '[\"*\"]', '2025-11-14 16:06:57', NULL, '2025-11-13 04:01:53', '2025-11-14 16:06:57'),
(487, 'App\\Models\\User', 3, 'auth-token', '3fd97a5f270ec11cd650690ea9d4aee8be98c4a11a2c6080ccd7a5ab48b5f76e', '[\"*\"]', '2025-11-17 16:47:27', NULL, '2025-11-17 16:47:04', '2025-11-17 16:47:27'),
(488, 'App\\Models\\User', 3, 'mapa-pobreza-token', '0c8c41a170bf6a1cbf6852b77cd29969d0162b8f603f0bded6164a6019d926f1', '[\"*\"]', '2025-11-17 18:40:11', NULL, '2025-11-17 16:47:35', '2025-11-17 18:40:11'),
(489, 'App\\Models\\User', 3, 'auth-token', '06692ea1137effdc7757120bc409e7daed4ee65651af34153c7becf212385c4c', '[\"*\"]', '2025-11-19 14:04:38', NULL, '2025-11-17 19:46:42', '2025-11-19 14:04:38'),
(490, 'App\\Models\\User', 3, 'spa-token', 'cb615978714404f9de34094ec3531d732b1dfe48f0b85a0e3a7d3e1cae9ceaf9', '[\"*\"]', '2025-11-17 20:40:57', NULL, '2025-11-17 20:40:56', '2025-11-17 20:40:57'),
(491, 'App\\Models\\User', 3, 'spa-token', '1651a480effc48025eedfd9468324f12141005672b656fe4805d8844301852bd', '[\"*\"]', '2025-11-20 00:57:22', NULL, '2025-11-17 20:40:57', '2025-11-20 00:57:22'),
(492, 'App\\Models\\User', 3, 'auth-token', 'bdaf87b9da250f351ab4652b8b831e50a30f7e6e8b9520a1acc8c772260faf06', '[\"*\"]', '2025-11-21 03:40:15', NULL, '2025-11-19 19:19:49', '2025-11-21 03:40:15'),
(493, 'App\\Models\\User', 2, 'auth-token', '12901111f9037ef546a411fc937e52e009d3d5b29a0925be18056b542ec62fd7', '[\"*\"]', '2025-11-21 03:44:14', NULL, '2025-11-21 01:12:23', '2025-11-21 03:44:14'),
(494, 'App\\Models\\User', 3, 'auth-token', '28f1e5e580dbb2552f9ba73e884a68070cea861215fd02a9d7b1646f6f09171b', '[\"*\"]', '2025-11-21 03:45:42', NULL, '2025-11-21 03:45:27', '2025-11-21 03:45:42'),
(495, 'App\\Models\\User', 6, 'auth-token', 'd9f57480d786ba222e61334376dd47bb5f52eff3c4f406cdcb195011dbae3361', '[\"*\"]', '2025-11-21 03:49:51', NULL, '2025-11-21 03:49:25', '2025-11-21 03:49:51'),
(496, 'App\\Models\\User', 6, 'auth-token', '63da7d028da84013b18381be6a334593048fd0b49d8e5bee639651fc2b422097', '[\"*\"]', NULL, NULL, '2025-11-21 03:54:42', '2025-11-21 03:54:42');
INSERT INTO `personal_access_tokens` (`id`, `tokenable_type`, `tokenable_id`, `name`, `token`, `abilities`, `last_used_at`, `expires_at`, `created_at`, `updated_at`) VALUES
(497, 'App\\Models\\User', 9, 'auth-token', '8ba4fb60f79f59cf54c046305def57db38816be18b37d17a066d79bd6476c2ed', '[\"*\"]', '2025-11-21 04:01:25', NULL, '2025-11-21 04:00:22', '2025-11-21 04:01:25'),
(498, 'App\\Models\\User', 3, 'auth-token', '7b82315ee4e9a3ea8b6bfbd09d5115f9c7d28d78d09ef259efb87c5c4e1edfd7', '[\"*\"]', NULL, NULL, '2025-11-21 04:08:05', '2025-11-21 04:08:05'),
(499, 'App\\Models\\User', 9, 'auth-token', '5b3087fa02d94f2139bc78eb6d232b7e3d6b4133dd2750c79eb7833c74fadd09', '[\"*\"]', NULL, NULL, '2025-11-21 04:10:22', '2025-11-21 04:10:22'),
(500, 'App\\Models\\User', 3, 'auth-token', '81dbcb1b6499e48a2a0c68634b665205413f886c06fe7bac53ee7bae798a1f8a', '[\"*\"]', NULL, NULL, '2025-11-21 04:29:23', '2025-11-21 04:29:23'),
(501, 'App\\Models\\User', 9, 'auth-token', '889321bc515de0d1ca166238e959a658a9cbed697b0763ea0bd5cec7b091e2e2', '[\"*\"]', NULL, NULL, '2025-11-21 04:35:19', '2025-11-21 04:35:19'),
(502, 'App\\Models\\User', 9, 'auth-token', '53ea5d17a4821df4a3a7d6f151a4abf92ba2bac3faf926e182ecfdc426f5ea01', '[\"*\"]', NULL, NULL, '2025-11-21 04:40:23', '2025-11-21 04:40:23'),
(503, 'App\\Models\\User', 9, 'auth-token', '39e9f285083fac707119f1bd1f7ddaad9de272b7a20445701402d3b7805bd982', '[\"*\"]', '2025-11-21 04:45:16', NULL, '2025-11-21 04:41:00', '2025-11-21 04:45:16'),
(504, 'App\\Models\\User', 9, 'auth-token', '17db4a7289bd6a5e17a02301417610cef646a81d30427f9a5ae16a8c10bc7d36', '[\"*\"]', NULL, NULL, '2025-11-21 04:46:55', '2025-11-21 04:46:55'),
(505, 'App\\Models\\User', 9, 'auth-token', 'a407e9113c1f76234baf8f35e260dc2f1cdf7201f194b3501dbe10f797a9c3ec', '[\"*\"]', '2025-11-21 04:59:57', NULL, '2025-11-21 04:59:48', '2025-11-21 04:59:57'),
(506, 'App\\Models\\User', 3, 'auth-token', 'eb1a19ef9b0af0e7418e9609ed19a182943c7dff830b7907b7193c8bdd086c68', '[\"*\"]', NULL, NULL, '2025-11-21 05:00:43', '2025-11-21 05:00:43'),
(507, 'App\\Models\\User', 3, 'auth-token', '5425d0cb0b2f8ecd6c684c0482b1b833a02bd638cd252d3fbbf1dc8acc1071ef', '[\"*\"]', '2025-11-21 05:05:25', NULL, '2025-11-21 05:00:44', '2025-11-21 05:05:25'),
(508, 'App\\Models\\User', 9, 'auth-token', '5b4daa850f4dc97d3384f7bd65cf692a93d244c4420327e40c543d8738b18559', '[\"*\"]', NULL, NULL, '2025-11-21 05:10:15', '2025-11-21 05:10:15'),
(509, 'App\\Models\\User', 3, 'auth-token', 'c83420e61390050355947b12f45ff82e31b5aaae2114f62f1cd578464ed11386', '[\"*\"]', '2025-11-24 20:49:12', NULL, '2025-11-21 05:10:33', '2025-11-24 20:49:12');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqrs`
--

DROP TABLE IF EXISTS `pqrs`;
CREATE TABLE IF NOT EXISTS `pqrs` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `numero_radicado` varchar(30) NOT NULL,
  `id_ciudadano` bigint UNSIGNED NOT NULL,
  `id_tipo` int NOT NULL,
  `asunto` varchar(150) NOT NULL,
  `descripcion` text NOT NULL,
  `fecha_radicado` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_estado` int NOT NULL DEFAULT '1',
  `id_dependencia` int DEFAULT NULL,
  `fecha_limite_respuesta` date DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `numero_radicado` (`numero_radicado`),
  KEY `id_ciudadano` (`id_ciudadano`),
  KEY `id_tipo` (`id_tipo`),
  KEY `id_estado` (`id_estado`),
  KEY `id_dependencia` (`id_dependencia`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqrs_dependencias`
--

DROP TABLE IF EXISTS `pqrs_dependencias`;
CREATE TABLE IF NOT EXISTS `pqrs_dependencias` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) NOT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqrs_estados`
--

DROP TABLE IF EXISTS `pqrs_estados`;
CREATE TABLE IF NOT EXISTS `pqrs_estados` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=8 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `pqrs_estados`
--

INSERT INTO `pqrs_estados` (`id`, `name`, `descripcion`) VALUES
(1, 'Radicada', 'La solicitud fue registrada en el sistema'),
(2, 'En trámite', 'La solicitud está en proceso de análisis o gestión por la dependencia responsable'),
(3, 'Requiere información adicional', 'El ciudadano debe complementar la solicitud con más datos'),
(4, 'Respondida', 'Se emitió una respuesta formal a la solicitud'),
(5, 'Cerrada', 'El trámite concluyó y no requiere más gestión'),
(6, 'Archivada', 'La solicitud se cerró sin respuesta por causal normativa'),
(7, 'Reasignada', 'Fue trasladada a otra dependencia competente');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqrs_seguimiento`
--

DROP TABLE IF EXISTS `pqrs_seguimiento`;
CREATE TABLE IF NOT EXISTS `pqrs_seguimiento` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_pqrs` bigint NOT NULL,
  `fecha` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `id_usuario_responsable` bigint UNSIGNED NOT NULL,
  `observacion` text NOT NULL,
  `documento_respuesta` varchar(255) DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `id_pqrs` (`id_pqrs`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `pqrs_tipos`
--

DROP TABLE IF EXISTS `pqrs_tipos`;
CREATE TABLE IF NOT EXISTS `pqrs_tipos` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(50) NOT NULL,
  `descripcion` varchar(150) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `name` (`name`)
) ENGINE=InnoDB AUTO_INCREMENT=5 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

--
-- Volcado de datos para la tabla `pqrs_tipos`
--

INSERT INTO `pqrs_tipos` (`id`, `name`, `descripcion`) VALUES
(1, 'Petición', NULL),
(2, 'Queja', NULL),
(3, 'Reclamo', NULL),
(4, 'Sugerencia', NULL);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `roles`
--

DROP TABLE IF EXISTS `roles`;
CREATE TABLE IF NOT EXISTS `roles` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `guard_name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `roles_name_guard_name_unique` (`name`,`guard_name`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `roles`
--

INSERT INTO `roles` (`id`, `name`, `guard_name`, `created_at`, `updated_at`) VALUES
(1, 'admin', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(2, 'usuario_institucional', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(3, 'usuario_externo', 'sanctum', '2025-07-10 18:02:40', '2025-07-10 18:02:40'),
(5, 'prueba rol editado', 'sanctum', '2025-07-15 22:13:46', '2025-07-23 03:26:47'),
(7, 'Rol dinami', 'sanctum', '2025-07-23 02:54:17', '2025-08-12 16:26:58'),
(8, 'rol nuevo 12 editado', 'sanctum', '2025-07-23 03:09:21', '2025-07-23 03:09:38'),
(9, 'user_Amso', 'sanctum', '2025-08-12 16:25:13', '2025-08-12 16:25:13'),
(10, 'user_jac_jal', 'sanctum', '2025-08-12 16:25:32', '2025-08-12 16:25:32'),
(11, 'user_ecoparque', 'sanctum', '2025-08-12 16:25:52', '2025-08-12 16:25:52'),
(12, 'rol prueba', 'sanctum', '2025-08-27 19:55:32', '2025-08-27 19:55:32'),
(13, 'super_admin', 'sanctum', '2025-08-28 12:51:17', '2025-08-28 12:51:17'),
(14, 'Gestor de Juntas', 'web', '2025-11-19 19:19:13', '2025-11-19 19:19:13'),
(15, 'Gestor de Documentos', 'web', '2025-11-21 19:29:41', '2025-11-21 19:29:41'),
(16, 'User', 'web', '2025-11-21 20:38:31', '2025-11-21 20:38:31');

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `role_has_permissions`
--

DROP TABLE IF EXISTS `role_has_permissions`;
CREATE TABLE IF NOT EXISTS `role_has_permissions` (
  `permission_id` bigint UNSIGNED NOT NULL,
  `role_id` bigint UNSIGNED NOT NULL,
  PRIMARY KEY (`permission_id`,`role_id`),
  KEY `role_has_permissions_role_id_foreign` (`role_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `role_has_permissions`
--

INSERT INTO `role_has_permissions` (`permission_id`, `role_id`) VALUES
(1, 1),
(2, 1),
(3, 1),
(4, 1),
(5, 1),
(6, 1),
(8, 1),
(9, 1),
(10, 1),
(11, 1),
(12, 1),
(13, 1),
(14, 1),
(15, 1),
(16, 1),
(17, 1),
(18, 1),
(19, 1),
(20, 1),
(21, 1),
(22, 1),
(23, 1),
(24, 1),
(25, 1),
(26, 1),
(28, 1),
(29, 1),
(30, 1),
(31, 1),
(32, 1),
(33, 1),
(34, 1),
(35, 1),
(36, 1),
(37, 1),
(38, 1),
(39, 1),
(40, 1),
(41, 1),
(44, 1),
(45, 1),
(46, 1),
(47, 1),
(48, 1),
(49, 1),
(50, 1),
(51, 1),
(52, 1),
(53, 1),
(54, 1),
(55, 1),
(56, 1),
(57, 1),
(59, 1),
(64, 1),
(65, 1),
(66, 1),
(67, 1),
(68, 1),
(75, 1),
(76, 1),
(77, 1),
(78, 1),
(79, 1),
(80, 1),
(90, 1),
(91, 1),
(92, 1),
(93, 1),
(94, 1),
(95, 1),
(96, 1),
(97, 1),
(98, 1),
(1, 2),
(2, 2),
(3, 2),
(4, 2),
(5, 2),
(8, 2),
(64, 2),
(65, 2),
(66, 2),
(67, 2),
(1, 3),
(56, 3),
(90, 3),
(1, 5),
(2, 7),
(1, 8),
(2, 8),
(4, 12),
(44, 14),
(45, 14),
(46, 14),
(48, 14),
(57, 14),
(58, 14),
(58, 15),
(62, 15),
(63, 15),
(68, 15),
(69, 16),
(73, 16);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `sessions`
--

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE IF NOT EXISTS `sessions` (
  `id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `user_id` bigint UNSIGNED DEFAULT NULL,
  `ip_address` varchar(45) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `user_agent` text CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci,
  `payload` longtext CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `last_activity` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_user_id_index` (`user_id`),
  KEY `sessions_last_activity_index` (`last_activity`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `sessions`
--

INSERT INTO `sessions` (`id`, `user_id`, `ip_address`, `user_agent`, `payload`, `last_activity`) VALUES
('ACqrqzE86IISBHV8TcZD65LqFgPiqzrAY0u7tBnX', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoiQkplOUlSMjBPQXlqVnhLb0FacjI2Wk5LQ0N2SmduNTZTazNPRHhrciI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzA6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9hcGlsb2dpbiI7fXM6NjoiX2ZsYXNoIjthOjI6e3M6Mzoib2xkIjthOjA6e31zOjM6Im5ldyI7YTowOnt9fX0=', 1755896869),
('aqVWKAm9nT6p4itHTDg4rs1kIyMg3FCHCsruPGCb', NULL, '127.0.0.1', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/138.0.0.0 Safari/537.36', 'YTozOntzOjY6Il90b2tlbiI7czo0MDoic3V5RGhKMjE4MEVBNVpOU25FRWZOWlp2VTRsUkxNbmJFOVFrNm1CSiI7czo5OiJfcHJldmlvdXMiO2E6MTp7czozOiJ1cmwiO3M6MzI6Imh0dHA6Ly8xMjcuMC4wLjE6ODAwMS9lY29wYXJxdWVzIjt9czo2OiJfZmxhc2giO2E6Mjp7czozOiJvbGQiO2E6MDp7fXM6MzoibmV3IjthOjA6e319fQ==', 1755894884);

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `tipo_vinculacion`
--

DROP TABLE IF EXISTS `tipo_vinculacion`;
CREATE TABLE IF NOT EXISTS `tipo_vinculacion` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `nombre` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `tipo_vinculacion_nombre_unique` (`nombre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------

--
-- Estructura de tabla para la tabla `users`
--

DROP TABLE IF EXISTS `users`;
CREATE TABLE IF NOT EXISTS `users` (
  `id` bigint UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `email_verified_at` timestamp NULL DEFAULT NULL,
  `password` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL,
  `remember_token` varchar(100) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `bloqueado` tinyint(1) NOT NULL DEFAULT '0',
  `intentos_fallidos` int NOT NULL DEFAULT '0',
  `federado_ldap` tinyint(1) NOT NULL DEFAULT '0',
  `employee_id` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `employee_type` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `organization` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `estado` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'activo',
  `last_login` timestamp NULL DEFAULT NULL,
  `avatar` varchar(191) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=17 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci ROW_FORMAT=DYNAMIC;

--
-- Volcado de datos para la tabla `users`
--

INSERT INTO `users` (`id`, `name`, `email`, `email_verified_at`, `password`, `remember_token`, `bloqueado`, `intentos_fallidos`, `federado_ldap`, `employee_id`, `employee_type`, `organization`, `estado`, `last_login`, `avatar`, `created_at`, `updated_at`) VALUES
(2, 'Administrador General', 'admin@ecoparques.local', NULL, '$2y$12$bFjTCWXQxzfd.f0ZFVuAOuV7XloOhbIKHFSv3EXMmE4z2sjH0ti8C', 'OZculZhh1RDQCek92Tfk7UuYtaWug1Ul41S25yKIZ8IqtJX78aLQeSq3JIeH', 0, 0, 0, NULL, NULL, NULL, 'activo', NULL, NULL, '2025-09-07 16:15:29', '2025-11-21 01:12:23'),
(3, 'yalex', 'alexandergamboa00@gmail.com', NULL, '$2y$12$0ivwA7OZ11ouJTjATp4OluffWNkwGptkPLmFDC9C8VLO1nD9kaK6W', 'y5BLMlJA8coIUP0rtln6LvgZ27tDlmGqBwllP1LSAEtbaKhv0h5S8b7JH2N8', 0, 0, 0, NULL, NULL, NULL, 'activo', NULL, '/storage/avatars/avatar_3.jpg', '2025-08-27 11:53:02', '2025-11-21 05:10:33'),
(5, 'User test', 'alexander.gamboa@cali.gov.co', NULL, '$2y$12$VwxgFQ0mMLNIktvjZiQK..1IhHa8DFM/04IBuNq5SGWvpNXOUTKSy', 'TLuof9fqJe5Je37cbXO1IGwpEjpvG1tJ0s7OaR6pHQxr9P7EKaCQfouCYlJn', 0, 0, 0, NULL, NULL, NULL, 'activo', NULL, NULL, '2025-09-27 15:06:32', '2025-11-14 15:41:07'),
(6, 'Francisco gaitan', 'dsfasamboa11@gmail.com', NULL, '$2y$12$NgaxyLMySwsx9H9xHJuZAuZjxCOOfjhtSOSJ5MjXdaFmvtQSE1mnG', 'Wm6CojinBq94cub9BQgAZjaguwsBS7Gof4wzyCDA57ty7jnq2PZ5vqsE9l45', 0, 0, 0, NULL, NULL, NULL, 'activo', NULL, NULL, '2025-11-21 03:49:25', '2025-11-21 03:54:42'),
(9, 'editado 12', '12editado@ff.com', NULL, '$2y$12$O7BE2SmhVr/.O0rSVDB7dO45Fm334nC35jzfImXySI8D5ZqwQEc0W', 'v9HETqkR1kY8PqmfvNkpuAz0PlOKn2uIcQjuY4TIqlvh6ptfMSjWOk74wZKw', 0, 0, 0, NULL, NULL, NULL, 'activo', NULL, NULL, '2025-11-21 04:59:48', '2025-11-21 05:10:15');

--
-- Restricciones para tablas volcadas
--

--
-- Filtros para la tabla `gen_corregimientos`
--
ALTER TABLE `gen_corregimientos`
  ADD CONSTRAINT `gen_corregimientos_ibfk_1` FOREIGN KEY (`id_ciudad`) REFERENCES `gen_ciudades` (`id_ciudad`);

--
-- Filtros para la tabla `gj_doc_contratos`
--
ALTER TABLE `gj_doc_contratos`
  ADD CONSTRAINT `gj_doc_contratos_id_tipo_contrato_foreign` FOREIGN KEY (`id_tipo_contrato`) REFERENCES `gj_doc_tipos_contrato` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_doc_contratos_id_user_creador_foreign` FOREIGN KEY (`id_user_creador`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gj_doc_contratos_ejecuciones`
--
ALTER TABLE `gj_doc_contratos_ejecuciones`
  ADD CONSTRAINT `gj_doc_contratos_ejecuciones_id_contrato_foreign` FOREIGN KEY (`id_contrato`) REFERENCES `gj_doc_contratos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gj_doc_contratos_ejecuciones_id_documento_foreign` FOREIGN KEY (`id_documento`) REFERENCES `gj_doc_documentos` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gj_doc_documentos`
--
ALTER TABLE `gj_doc_documentos`
  ADD CONSTRAINT `gj_doc_documentos_ibfk_1` FOREIGN KEY (`id_estado_documento`) REFERENCES `gj_doc_estados_documentos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_doc_documentos_ibfk_2` FOREIGN KEY (`id_junta`) REFERENCES `gj_ju_juntas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_doc_documentos_ibfk_3` FOREIGN KEY (`id_tipo_documento`) REFERENCES `gj_doc_tipos_documento` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_doc_documentos_ibfk_4` FOREIGN KEY (`id_user_registro`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gj_doc_firmas_digitales`
--
ALTER TABLE `gj_doc_firmas_digitales`
  ADD CONSTRAINT `gj_doc_firmas_digitales_id_documento_foreign` FOREIGN KEY (`id_documento`) REFERENCES `gj_doc_documentos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gj_doc_firmas_digitales_id_usuario_firmante_foreign` FOREIGN KEY (`id_usuario_firmante`) REFERENCES `users` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gj_ju_acceso_ajuntas`
--
ALTER TABLE `gj_ju_acceso_ajuntas`
  ADD CONSTRAINT `gj_ju_acceso_ajuntas_ibfk_1` FOREIGN KEY (`id_junta`) REFERENCES `gj_ju_juntas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_acceso_ajuntas_ibfk_2` FOREIGN KEY (`id_user`) REFERENCES `users` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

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

--
-- Filtros para la tabla `gj_ju_miembros`
--
ALTER TABLE `gj_ju_miembros`
  ADD CONSTRAINT `gj_ju_miembros_ibfk_1` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_miembros_ibfk_2` FOREIGN KEY (`id_estado_miembro`) REFERENCES `gj_ju_estados_miembro` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_miembros_ibfk_3` FOREIGN KEY (`id_junta`) REFERENCES `gj_ju_juntas` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_miembros_ibfk_4` FOREIGN KEY (`id_user_registra`) REFERENCES `users` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gj_ju_miembros_ibfk_5` FOREIGN KEY (`id_tipo_miembro`) REFERENCES `gj_ju_tipos_miembro` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_c_comunidades`
--
ALTER TABLE `gup_c_comunidades`
  ADD CONSTRAINT `gup_c_comunidades_ibfk_1` FOREIGN KEY (`id_tipo_comunidad`) REFERENCES `gup_c_tipos_comunidades` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_dt_datos_ciudadanos`
--
ALTER TABLE `gup_dt_datos_ciudadanos`
  ADD CONSTRAINT `gup_dt_datos_ciudadanos_ibfk_1` FOREIGN KEY (`id_categoria_dato`) REFERENCES `gup_dt_categorias_datos_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_dt_datos_ciudadanos_ibfk_2` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_dt_datos_ciudadanos_ibfk_3` FOREIGN KEY (`id_estado_dato`) REFERENCES `gup_dt_estado_datos_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_dt_datos_ciudadanos_ibfk_4` FOREIGN KEY (`id_tipo_dato`) REFERENCES `gup_dt_tipos_datos_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_dt_datos_ciudadanos_ibfk_5` FOREIGN KEY (`id_origen_dato`) REFERENCES `gup_dt_origenes_datos_ciudadanos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_dt_opciones_tipos_datos_ciudadanos`
--
ALTER TABLE `gup_dt_opciones_tipos_datos_ciudadanos`
  ADD CONSTRAINT `gup_dt_opciones_tipos_datos_ciudadanos_ibfk_1` FOREIGN KEY (`id_tipo_dato_ciudadano`) REFERENCES `gup_dt_tipos_datos_ciudadanos` (`id`) ON DELETE CASCADE ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_dt_tipos_datos_ciudadanos`
--
ALTER TABLE `gup_dt_tipos_datos_ciudadanos`
  ADD CONSTRAINT `gup_dt_tipos_datos_ciudadanos_ibfk_1` FOREIGN KEY (`id_categoria`) REFERENCES `gup_dt_categorias_datos_ciudadanos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_h_hogares`
--
ALTER TABLE `gup_h_hogares`
  ADD CONSTRAINT `gup_h_hogares_ibfk_1` FOREIGN KEY (`id_cabeza_hogar`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_h_miembros_hogar`
--
ALTER TABLE `gup_h_miembros_hogar`
  ADD CONSTRAINT `gup_h_miembros_hogar_ibfk_1` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_h_miembros_hogar_ibfk_2` FOREIGN KEY (`id_hogar`) REFERENCES `gup_h_hogares` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_h_miembros_hogar_ibfk_3` FOREIGN KEY (`id_tipo_miembro`) REFERENCES `gup_h_tipos_miembros` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `gup_proyectos`
--
ALTER TABLE `gup_proyectos`
  ADD CONSTRAINT `gup_proyectos_created_by_foreign` FOREIGN KEY (`created_by`) REFERENCES `users` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gup_proyectos_updated_by_foreign` FOREIGN KEY (`updated_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gup_proyectos_calificaciones`
--
ALTER TABLE `gup_proyectos_calificaciones`
  ADD CONSTRAINT `gup_proyectos_calificaciones_id_ciudadano_foreign` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gup_proyectos_calificaciones_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_calificaciones_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gup_proyectos_categorias_pivot`
--
ALTER TABLE `gup_proyectos_categorias_pivot`
  ADD CONSTRAINT `gup_proyectos_categorias_pivot_id_categoria_foreign` FOREIGN KEY (`id_categoria`) REFERENCES `gup_proyectos_categorias` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_categorias_pivot_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_proyectos_comentarios`
--
ALTER TABLE `gup_proyectos_comentarios`
  ADD CONSTRAINT `gup_proyectos_comentarios_id_ciudadano_foreign` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON DELETE SET NULL,
  ADD CONSTRAINT `gup_proyectos_comentarios_id_comentario_padre_foreign` FOREIGN KEY (`id_comentario_padre`) REFERENCES `gup_proyectos_comentarios` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_comentarios_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_comentarios_id_usuario_foreign` FOREIGN KEY (`id_usuario`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gup_proyectos_documentos`
--
ALTER TABLE `gup_proyectos_documentos`
  ADD CONSTRAINT `gup_proyectos_documentos_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_documentos_uploaded_by_foreign` FOREIGN KEY (`uploaded_by`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gup_proyectos_hitos`
--
ALTER TABLE `gup_proyectos_hitos`
  ADD CONSTRAINT `gup_proyectos_hitos_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_proyectos_seguimiento`
--
ALTER TABLE `gup_proyectos_seguimiento`
  ADD CONSTRAINT `gup_proyectos_seguimiento_id_proyecto_foreign` FOREIGN KEY (`id_proyecto`) REFERENCES `gup_proyectos` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_proyectos_seguimiento_realizado_por_foreign` FOREIGN KEY (`realizado_por`) REFERENCES `users` (`id`) ON DELETE SET NULL;

--
-- Filtros para la tabla `gup_vot_boletines`
--
ALTER TABLE `gup_vot_boletines`
  ADD CONSTRAINT `gup_vot_boletines_votacion_id_foreign` FOREIGN KEY (`votacion_id`) REFERENCES `gup_vot_votaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_vot_opciones`
--
ALTER TABLE `gup_vot_opciones`
  ADD CONSTRAINT `gup_vot_opciones_id_votacion_foreign` FOREIGN KEY (`id_votacion`) REFERENCES `gup_vot_votaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_vot_participantes`
--
ALTER TABLE `gup_vot_participantes`
  ADD CONSTRAINT `gup_vot_participantes_id_votacion_foreign` FOREIGN KEY (`id_votacion`) REFERENCES `gup_vot_votaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_vot_votos`
--
ALTER TABLE `gup_vot_votos`
  ADD CONSTRAINT `gup_vot_votos_id_opcion_foreign` FOREIGN KEY (`id_opcion`) REFERENCES `gup_vot_opciones` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `gup_vot_votos_id_votacion_foreign` FOREIGN KEY (`id_votacion`) REFERENCES `gup_vot_votaciones` (`id`) ON DELETE CASCADE;

--
-- Filtros para la tabla `gup_v_validador_documentos`
--
ALTER TABLE `gup_v_validador_documentos`
  ADD CONSTRAINT `gup_v_validador_documentos_ibfk_1` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_v_validador_documentos_ibfk_2` FOREIGN KEY (`id_tipo_documento`) REFERENCES `gup_v_tipos_documentos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `gup_v_validador_documentos_ibfk_3` FOREIGN KEY (`id_tipo_fuente_validacion`) REFERENCES `gup_v_tipos_fuentes_validacion` (`id`) ON UPDATE CASCADE;

--
-- Filtros para la tabla `pqrs`
--
ALTER TABLE `pqrs`
  ADD CONSTRAINT `pqrs_ibfk_1` FOREIGN KEY (`id_ciudadano`) REFERENCES `gup_ciudadanos` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pqrs_ibfk_2` FOREIGN KEY (`id_estado`) REFERENCES `pqrs_estados` (`id`) ON UPDATE CASCADE,
  ADD CONSTRAINT `pqrs_ibfk_3` FOREIGN KEY (`id_tipo`) REFERENCES `pqrs_tipos` (`id`) ON UPDATE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
