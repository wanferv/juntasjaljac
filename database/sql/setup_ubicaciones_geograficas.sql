-- =====================================================
-- SQL PARA AGREGAR CAMPOS DE ÁREAS GEOGRÁFICAS
-- Tabla: gup_o_ubicaciones_oferta
-- Sistema de Gestión Poblacional
-- =====================================================

-- IMPORTANTE: Ejecutar estos comandos EN ORDEN
-- Hacer backup antes: mysqldump -u root -p grupos_poblacionales gup_o_ubicaciones_oferta > backup_ubicaciones.sql

-- =====================================================
-- PASO 1: Corregir tipos de datos existentes
-- =====================================================

-- Cambiar latitud de INT a DECIMAL para soportar coordenadas precisas
ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `latitud` DECIMAL(10,8) NULL 
COMMENT 'Latitud en grados decimales (-90 a 90)';

-- Cambiar longitud de VARCHAR a DECIMAL
ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `longitud` DECIMAL(11,8) NULL 
COMMENT 'Longitud en grados decimales (-180 a 180)';

-- =====================================================
-- PASO 2: Agregar campos para tipo de ubicación
-- =====================================================

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `tipo_ubicacion` ENUM('punto', 'area') DEFAULT 'punto' 
COMMENT 'Tipo: punto único o área geográfica'
AFTER `longitud`;

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `tipo_area` ENUM('circulo', 'poligono', 'rectangulo') NULL 
COMMENT 'Tipo de área geográfica (solo si tipo_ubicacion=area)'
AFTER `tipo_ubicacion`;

-- =====================================================
-- PASO 3: Agregar columna GEOMETRY para datos espaciales
-- =====================================================

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `geometry` GEOMETRY NULL 
COMMENT 'Geometría espacial MySQL (POINT, POLYGON, etc.)'
AFTER `tipo_area`;

-- =====================================================
-- PASO 4: Agregar columna JSON para respaldo de GeoJSON
-- =====================================================

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `geojson` JSON NULL 
COMMENT 'Respaldo del GeoJSON original'
AFTER `geometry`;

-- =====================================================
-- PASO 5: Agregar campos de metadatos de área
-- =====================================================

-- Radio para círculos
ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `radio_metros` INT UNSIGNED NULL 
COMMENT 'Radio en metros (solo para círculos)'
AFTER `geojson`;

-- Área calculada en metros cuadrados
ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `area_m2` DECIMAL(15,2) NULL 
COMMENT 'Área en metros cuadrados'
AFTER `radio_metros`;

-- Número de vértices para polígonos
ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `num_vertices` INT UNSIGNED NULL 
COMMENT 'Número de vértices (polígonos/rectángulos)'
AFTER `area_m2`;

-- Centro geométrico del área
ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `centro_lat` DECIMAL(10,8) NULL 
COMMENT 'Latitud del centro del área'
AFTER `num_vertices`;

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `centro_lng` DECIMAL(11,8) NULL 
COMMENT 'Longitud del centro del área'
AFTER `centro_lat`;

-- =====================================================
-- PASO 6: Agregar campos descriptivos
-- =====================================================

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `nombre` VARCHAR(255) NULL 
COMMENT 'Nombre descriptivo de la ubicación'
AFTER `centro_lng`;

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `descripcion` TEXT NULL 
COMMENT 'Descripción adicional de la ubicación'
AFTER `nombre`;

-- =====================================================
-- PASO 7: Agregar campos de auditoría
-- =====================================================

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP
COMMENT 'Fecha de creación'
AFTER `descripcion`;

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
COMMENT 'Fecha de última actualización'
AFTER `created_at`;

ALTER TABLE `gup_o_ubicaciones_oferta` 
ADD COLUMN `deleted_at` TIMESTAMP NULL 
COMMENT 'Fecha de eliminación (soft delete)'
AFTER `updated_at`;

-- =====================================================
-- PASO 8: Crear índices para optimizar consultas
-- =====================================================

-- Índice para tipo de ubicación
CREATE INDEX `idx_tipo_ubicacion` ON `gup_o_ubicaciones_oferta` (`tipo_ubicacion`);

-- Índice para tipo de área
CREATE INDEX `idx_tipo_area` ON `gup_o_ubicaciones_oferta` (`tipo_area`);

-- Índice para centro de áreas
CREATE INDEX `idx_centro` ON `gup_o_ubicaciones_oferta` (`centro_lat`, `centro_lng`);

-- =====================================================
-- PASO 9: Crear índice espacial (CRITICAL para rendimiento)
-- =====================================================

-- Este índice acelera las consultas espaciales (ST_Contains, ST_Distance_Sphere, etc.)
CREATE SPATIAL INDEX `idx_geometry` ON `gup_o_ubicaciones_oferta` (`geometry`);

-- =====================================================
-- PASO 10: Migrar datos existentes
-- =====================================================

-- Convertir puntos existentes (latitud/longitud) a columna geometry
-- IMPORTANTE: Solo ejecutar si hay datos con latitud y longitud
UPDATE `gup_o_ubicaciones_oferta` 
SET `geometry` = ST_GeomFromText(
    CONCAT('POINT(', longitud, ' ', latitud, ')')
)
WHERE `latitud` IS NOT NULL 
  AND `longitud` IS NOT NULL 
  AND `geometry` IS NULL;

-- Establecer tipo_ubicacion='punto' para registros existentes
UPDATE `gup_o_ubicaciones_oferta` 
SET `tipo_ubicacion` = 'punto'
WHERE `latitud` IS NOT NULL 
  AND `longitud` IS NOT NULL
  AND `tipo_ubicacion` IS NULL;

-- =====================================================
-- VERIFICACIÓN
-- =====================================================

-- Ver estructura actualizada
DESCRIBE `gup_o_ubicaciones_oferta`;

-- Ver índices creados
SHOW INDEX FROM `gup_o_ubicaciones_oferta`;

-- Contar registros migrados
SELECT 
    COUNT(*) as total_ubicaciones,
    SUM(CASE WHEN tipo_ubicacion = 'punto' THEN 1 ELSE 0 END) as puntos,
    SUM(CASE WHEN tipo_ubicacion = 'area' THEN 1 ELSE 0 END) as areas,
    SUM(CASE WHEN geometry IS NOT NULL THEN 1 ELSE 0 END) as con_geometry
FROM `gup_o_ubicaciones_oferta`;

-- Ver primeros registros
SELECT 
    id, 
    id_oferta, 
    tipo_ubicacion, 
    tipo_area, 
    latitud, 
    longitud,
    ST_AsText(geometry) as geometry_wkt,
    nombre
FROM `gup_o_ubicaciones_oferta` 
LIMIT 5;

-- =====================================================
-- CONSULTAS DE PRUEBA (Spatial Queries)
-- =====================================================

-- 1. Verificar si un punto está dentro de un área
/*
SELECT 
    id, 
    nombre,
    ST_Contains(geometry, ST_GeomFromText('POINT(-76.5320 3.4516)')) as contiene_punto
FROM gup_o_ubicaciones_oferta 
WHERE tipo_ubicacion = 'area';
*/

-- 2. Calcular distancia desde un punto
/*
SELECT 
    id,
    nombre,
    ST_Distance_Sphere(geometry, ST_GeomFromText('POINT(-76.5320 3.4516)')) as distancia_metros
FROM gup_o_ubicaciones_oferta
ORDER BY distancia_metros ASC
LIMIT 10;
*/

-- 3. Buscar ubicaciones dentro de un radio (5km)
/*
SELECT 
    id,
    nombre,
    tipo_ubicacion,
    ST_Distance_Sphere(geometry, ST_GeomFromText('POINT(-76.5320 3.4516)')) as distancia_metros
FROM gup_o_ubicaciones_oferta
WHERE ST_Distance_Sphere(geometry, ST_GeomFromText('POINT(-76.5320 3.4516)')) <= 5000
ORDER BY distancia_metros;
*/

-- =====================================================
-- NOTAS IMPORTANTES
-- =====================================================
/*
1. El índice SPATIAL es CRÍTICO para el rendimiento de consultas geográficas
2. El tipo GEOMETRY permite usar funciones MySQL espaciales (ST_*)
3. GeoJSON se guarda como respaldo para compatibilidad con frontend
4. Los campos centro_lat/centro_lng se calculan automáticamente con ST_Centroid()
5. Para círculos, el GeoJSON guarda el centro y el radio
6. Para polígonos, el GeoJSON guarda el array de coordenadas

FORMATO DE COORDENADAS EN GEOMETRY:
- MySQL usa formato WKT: POINT(longitud latitud)
- Nota: El orden es LONGITUD PRIMERO, luego LATITUD (X Y)
- Esto es diferente al formato común lat/lng

FUNCIONES ESPACIALES DISPONIBLES:
- ST_GeomFromText(): Crear geometría desde WKT
- ST_AsGeoJSON(): Convertir geometría a GeoJSON
- ST_Contains(): Verificar si un punto está dentro de un área
- ST_Distance_Sphere(): Calcular distancia en metros
- ST_Centroid(): Calcular centro de una geometría
- ST_Area(): Calcular área de un polígono

DOCUMENTACIÓN:
- https://dev.mysql.com/doc/refman/8.0/en/spatial-types.html
- https://dev.mysql.com/doc/refman/8.0/en/spatial-function-reference.html
*/

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

-- Para restaurar desde backup en caso de error:
-- mysql -u root -p grupos_poblacionales < backup_ubicaciones.sql
