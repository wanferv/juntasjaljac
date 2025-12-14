-- =====================================================
-- ALTER TABLE para agregar campos de áreas geográficas
-- a la tabla existente gup_o_ubicaciones_oferta
-- =====================================================

-- IMPORTANTE: Hacer backup antes de ejecutar
-- mysqldump -u root -p grupos_poblacionales gup_o_ubicaciones_oferta > backup_ubicaciones.sql

-- 1. Corregir tipo de datos de latitud y longitud (actualmente incorrectos)
ALTER TABLE `gup_o_ubicaciones_oferta` 
  MODIFY COLUMN `latitud` DECIMAL(10, 8) NULL COMMENT 'Latitud del punto (-90 a 90)',
  MODIFY COLUMN `longitud` DECIMAL(11, 8) NULL COMMENT 'Longitud del punto (-180 a 180)';

-- 2. Agregar campos para tipo de ubicación
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `tipo_ubicacion` ENUM('punto', 'area') NOT NULL DEFAULT 'punto' 
    COMMENT 'Tipo: punto único o área geográfica' AFTER `direccion`;

-- 3. Agregar campos para áreas
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `tipo_area` ENUM('circulo', 'poligono', 'rectangulo') NULL 
    COMMENT 'Tipo de área geográfica' AFTER `tipo_ubicacion`,
  ADD COLUMN `radio_metros` INT NULL 
    COMMENT 'Radio en metros (solo para círculos)' AFTER `tipo_area`,
  ADD COLUMN `area_m2` DECIMAL(15, 2) NULL 
    COMMENT 'Área calculada en metros cuadrados' AFTER `radio_metros`,
  ADD COLUMN `num_vertices` INT NULL 
    COMMENT 'Número de vértices (para polígonos)' AFTER `area_m2`;

-- 4. Agregar campos para centro del área (búsquedas rápidas)
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `centro_lat` DECIMAL(10, 8) NULL 
    COMMENT 'Latitud del centro del área' AFTER `num_vertices`,
  ADD COLUMN `centro_lng` DECIMAL(11, 8) NULL 
    COMMENT 'Longitud del centro del área' AFTER `centro_lat`;

-- 5. Agregar campos descriptivos
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `nombre` VARCHAR(255) NULL 
    COMMENT 'Nombre descriptivo del área' AFTER `centro_lng`,
  ADD COLUMN `descripcion` TEXT NULL 
    COMMENT 'Descripción detallada del área' AFTER `nombre`;

-- 6. Agregar columna GEOMETRY (la más importante)
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `geometry` GEOMETRY NULL 
    COMMENT 'Geometría espacial MySQL (Point, Polygon, etc.)' AFTER `descripcion`;

-- 7. Agregar columna GeoJSON como respaldo
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `geojson` JSON NULL 
    COMMENT 'GeoJSON original de Leaflet.draw' AFTER `geometry`;

-- 8. Agregar campos de auditoría (si no existen)
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD COLUMN `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP AFTER `geojson`,
  ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP AFTER `created_at`,
  ADD COLUMN `deleted_at` TIMESTAMP NULL DEFAULT NULL AFTER `updated_at`;

-- 9. Crear índices para los nuevos campos
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD INDEX `idx_tipo_ubicacion` (`tipo_ubicacion`),
  ADD INDEX `idx_tipo_area` (`tipo_area`),
  ADD INDEX `idx_centro` (`centro_lat`, `centro_lng`);

-- 10. Crear índice ESPACIAL para la columna geometry
-- IMPORTANTE: Solo funciona si la columna NO es NULL
-- Por eso primero migramos los datos existentes, luego creamos el índice

-- Si necesitas que geometry sea NOT NULL:
-- ALTER TABLE `gup_o_ubicaciones_oferta` MODIFY COLUMN `geometry` GEOMETRY NOT NULL;

-- Crear índice espacial
ALTER TABLE `gup_o_ubicaciones_oferta`
  ADD SPATIAL INDEX `idx_geometry` (`geometry`);

-- =====================================================
-- Migrar datos existentes (puntos) a geometry
-- =====================================================

-- Solo para registros que tienen latitud y longitud
UPDATE `gup_o_ubicaciones_oferta`
SET 
  `geometry` = ST_GeomFromText(CONCAT('POINT(', longitud, ' ', latitud, ')')),
  `tipo_ubicacion` = 'punto'
WHERE `latitud` IS NOT NULL 
  AND `longitud` IS NOT NULL 
  AND `geometry` IS NULL;

-- =====================================================
-- Verificar la estructura
-- =====================================================

DESCRIBE `gup_o_ubicaciones_oferta`;

-- Ver índices
SHOW INDEX FROM `gup_o_ubicaciones_oferta`;

-- Contar registros migrados
SELECT 
  COUNT(*) as total,
  SUM(CASE WHEN geometry IS NOT NULL THEN 1 ELSE 0 END) as con_geometry,
  SUM(CASE WHEN tipo_ubicacion = 'punto' THEN 1 ELSE 0 END) as puntos,
  SUM(CASE WHEN tipo_ubicacion = 'area' THEN 1 ELSE 0 END) as areas
FROM `gup_o_ubicaciones_oferta`;

-- =====================================================
-- Probar una consulta espacial
-- =====================================================

-- Ver geometrías como GeoJSON
SELECT 
  id,
  id_oferta,
  tipo_ubicacion,
  latitud,
  longitud,
  ST_AsText(geometry) as geometry_wkt,
  ST_AsGeoJSON(geometry) as geometry_geojson
FROM `gup_o_ubicaciones_oferta`
WHERE geometry IS NOT NULL
LIMIT 5;
