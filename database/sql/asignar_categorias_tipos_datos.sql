-- Script para asignar categorías a los tipos de datos existentes
-- Ejecutar DESPUÉS de la migración 2025_11_11_000002

-- Suponiendo que las categorías son algo como:
-- ID 1: Datos Personales
-- ID 2: Datos Socioeconómicos  
-- ID 3: Datos de Vivienda y Servicios

-- IMPORTANTE: Ajustar los IDs según las categorías reales en tu base de datos
-- Consulta primero: SELECT * FROM gup_dt_categorias_datos_ciudadanos;

-- Ejemplo de actualización (AJUSTAR según tus datos reales):
-- UPDATE gup_dt_tipos_datos_ciudadanos SET id_categoria = 1 WHERE name LIKE '%Identificación%';
-- UPDATE gup_dt_tipos_datos_ciudadanos SET id_categoria = 2 WHERE name LIKE '%Ingresos%';
-- UPDATE gup_dt_tipos_datos_ciudadanos SET id_categoria = 3 WHERE name LIKE '%Vivienda%';

-- Por defecto, asignar todos a la primera categoría si existe
UPDATE gup_dt_tipos_datos_ciudadanos 
SET id_categoria = (SELECT MIN(id) FROM gup_dt_categorias_datos_ciudadanos)
WHERE id_categoria IS NULL;
