-- =====================================================
-- Tabla: gup_o_ubicaciones_oferta
-- Descripción: Almacena ubicaciones geográficas de ofertas
--              Soporta tanto puntos únicos como áreas (círculos, polígonos, rectángulos)
-- =====================================================

CREATE TABLE IF NOT EXISTS `gup_o_ubicaciones_oferta` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `oferta_id` BIGINT UNSIGNED NOT NULL COMMENT 'FK a la tabla gup_o_ofertas',
  
  -- Tipo de ubicación
  `tipo_ubicacion` ENUM('punto', 'area') NOT NULL DEFAULT 'punto' COMMENT 'Tipo: punto único o área geográfica',
  
  -- Para puntos (compatibilidad con sistema actual)
  `latitud` DECIMAL(10, 8) NULL COMMENT 'Latitud del punto (-90 a 90)',
  `longitud` DECIMAL(11, 8) NULL COMMENT 'Longitud del punto (-180 a 180)',
  
  -- Para áreas
  `tipo_area` ENUM('circulo', 'poligono', 'rectangulo') NULL COMMENT 'Tipo de área geográfica',
  
  -- Metadatos del área
  `radio_metros` INT NULL COMMENT 'Radio en metros (solo para círculos)',
  `area_m2` DECIMAL(15, 2) NULL COMMENT 'Área calculada en metros cuadrados',
  `num_vertices` INT NULL COMMENT 'Número de vértices (para polígonos)',
  
  -- Centro del área (para búsquedas rápidas)
  `centro_lat` DECIMAL(10, 8) NULL COMMENT 'Latitud del centro del área',
  `centro_lng` DECIMAL(11, 8) NULL COMMENT 'Longitud del centro del área',
  
  -- Información descriptiva
  `nombre` VARCHAR(255) NULL COMMENT 'Nombre descriptivo del área',
  `descripcion` TEXT NULL COMMENT 'Descripción detallada del área',
  
  -- Geometría espacial (columna principal para consultas espaciales)
  `geometry` GEOMETRY NOT NULL COMMENT 'Geometría espacial MySQL (Point, Polygon, etc.)',
  
  -- GeoJSON como respaldo
  `geojson` JSON NULL COMMENT 'GeoJSON original de Leaflet.draw',
  
  -- Auditoría
  `created_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` TIMESTAMP NULL DEFAULT NULL,
  
  PRIMARY KEY (`id`),
  
  -- Índices
  INDEX `idx_oferta_id` (`oferta_id`),
  INDEX `idx_tipo_ubicacion` (`tipo_ubicacion`),
  INDEX `idx_tipo_area` (`tipo_area`),
  INDEX `idx_centro` (`centro_lat`, `centro_lng`),
  SPATIAL INDEX `idx_geometry` (`geometry`),
  
  -- Foreign key
  CONSTRAINT `fk_ubicacion_oferta` 
    FOREIGN KEY (`oferta_id`) 
    REFERENCES `gup_o_ofertas` (`id`) 
    ON DELETE CASCADE 
    ON UPDATE CASCADE
    
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci 
COMMENT='Ubicaciones geográficas de ofertas (puntos y áreas)';

-- =====================================================
-- Ejemplos de Inserción
-- =====================================================

-- Ejemplo 1: Insertar un PUNTO
INSERT INTO gup_o_ubicaciones_oferta 
(oferta_id, tipo_ubicacion, latitud, longitud, nombre, geometry) 
VALUES 
(1, 'punto', 3.4516, -76.5320, 'Sede Principal', 
 ST_GeomFromText('POINT(-76.5320 3.4516)'));

-- Ejemplo 2: Insertar un CÍRCULO (como polígono)
INSERT INTO gup_o_ubicaciones_oferta 
(oferta_id, tipo_ubicacion, tipo_area, radio_metros, area_m2, centro_lat, centro_lng, nombre, geometry) 
VALUES 
(2, 'area', 'circulo', 500, 785398.16, 3.4516, -76.5320, 'Zona Norte',
 ST_GeomFromText('POLYGON((-76.5320 3.4516, -76.5315 3.4520, -76.5310 3.4516, -76.5315 3.4512, -76.5320 3.4516))'));

-- Ejemplo 3: Insertar un POLÍGONO
INSERT INTO gup_o_ubicaciones_oferta 
(oferta_id, tipo_ubicacion, tipo_area, num_vertices, area_m2, centro_lat, centro_lng, nombre, geometry) 
VALUES 
(3, 'area', 'poligono', 5, 250000.00, 3.4516, -76.5320, 'Comuna 1',
 ST_GeomFromText('POLYGON((-76.5320 3.4516, -76.5310 3.4520, -76.5300 3.4510, -76.5315 3.4505, -76.5320 3.4516))'));

-- =====================================================
-- Consultas Espaciales Útiles
-- =====================================================

-- 1. ¿Este punto está dentro de algún área?
SELECT o.nombre_servicio, u.nombre
FROM gup_o_ubicaciones_oferta u
INNER JOIN gup_o_ofertas o ON o.id = u.oferta_id
WHERE ST_Contains(u.geometry, ST_GeomFromText('POINT(-76.5315 3.4518)'));

-- 2. Distancia desde un punto a una ubicación
SELECT 
    o.nombre_servicio,
    u.nombre,
    ROUND(ST_Distance_Sphere(u.geometry, ST_GeomFromText('POINT(-76.5315 3.4518)'))) as distancia_metros
FROM gup_o_ubicaciones_oferta u
INNER JOIN gup_o_ofertas o ON o.id = u.oferta_id
WHERE u.id = 1;

-- 3. Ofertas en un radio de 5km desde un punto
SELECT 
    o.id,
    o.nombre_servicio,
    u.nombre as ubicacion,
    ROUND(ST_Distance_Sphere(u.geometry, ST_GeomFromText('POINT(-76.5320 3.4516)'))) as distancia_metros
FROM gup_o_ofertas o
INNER JOIN gup_o_ubicaciones_oferta u ON u.oferta_id = o.id
WHERE ST_Distance_Sphere(u.geometry, ST_GeomFromText('POINT(-76.5320 3.4516)')) <= 5000
ORDER BY distancia_metros;

-- 4. Obtener GeoJSON de una geometría
SELECT 
    id,
    nombre,
    tipo_ubicacion,
    tipo_area,
    ST_AsGeoJSON(geometry) as geojson,
    ST_AsText(geometry) as wkt
FROM gup_o_ubicaciones_oferta
WHERE id = 1;

-- 5. Calcular el centro de un área
SELECT 
    id,
    nombre,
    ST_X(ST_Centroid(geometry)) as centro_lng,
    ST_Y(ST_Centroid(geometry)) as centro_lat
FROM gup_o_ubicaciones_oferta
WHERE tipo_ubicacion = 'area';

-- 6. Áreas que se intersectan con otra área
SELECT 
    u2.id,
    u2.nombre,
    ST_Intersects(u1.geometry, u2.geometry) as se_intersectan
FROM gup_o_ubicaciones_oferta u1
CROSS JOIN gup_o_ubicaciones_oferta u2
WHERE u1.id = 1 AND u2.id != 1
  AND ST_Intersects(u1.geometry, u2.geometry) = 1;

-- 7. Obtener todas las ubicaciones con sus datos formateados
SELECT 
    u.id,
    u.oferta_id,
    o.nombre_servicio,
    u.tipo_ubicacion,
    u.tipo_area,
    CASE 
        WHEN u.tipo_ubicacion = 'punto' THEN CONCAT(u.latitud, ', ', u.longitud)
        WHEN u.tipo_area = 'circulo' THEN CONCAT('Radio: ', u.radio_metros, 'm')
        ELSE CONCAT('Vértices: ', u.num_vertices)
    END as info_geometria,
    CASE 
        WHEN u.area_m2 < 10000 THEN CONCAT(ROUND(u.area_m2), ' m²')
        WHEN u.area_m2 < 1000000 THEN CONCAT(ROUND(u.area_m2/10000, 2), ' hectáreas')
        ELSE CONCAT(ROUND(u.area_m2/1000000, 2), ' km²')
    END as area_formateada,
    u.nombre,
    u.created_at
FROM gup_o_ubicaciones_oferta u
INNER JOIN gup_o_ofertas o ON o.id = u.oferta_id
WHERE u.deleted_at IS NULL
ORDER BY u.created_at DESC;

-- =====================================================
-- Mantenimiento y Verificación
-- =====================================================

-- Verificar el índice espacial está activo
SHOW INDEX FROM gup_o_ubicaciones_oferta WHERE Key_name = 'idx_geometry';

-- Estadísticas de la tabla
SELECT 
    COUNT(*) as total_ubicaciones,
    SUM(CASE WHEN tipo_ubicacion = 'punto' THEN 1 ELSE 0 END) as total_puntos,
    SUM(CASE WHEN tipo_ubicacion = 'area' THEN 1 ELSE 0 END) as total_areas,
    SUM(CASE WHEN tipo_area = 'circulo' THEN 1 ELSE 0 END) as total_circulos,
    SUM(CASE WHEN tipo_area = 'poligono' THEN 1 ELSE 0 END) as total_poligonos,
    SUM(CASE WHEN tipo_area = 'rectangulo' THEN 1 ELSE 0 END) as total_rectangulos,
    ROUND(AVG(area_m2), 2) as area_promedio_m2
FROM gup_o_ubicaciones_oferta
WHERE deleted_at IS NULL;

-- Limpiar tabla (cuidado!)
-- TRUNCATE TABLE gup_o_ubicaciones_oferta;

-- Eliminar tabla (cuidado!)
-- DROP TABLE IF EXISTS gup_o_ubicaciones_oferta;
