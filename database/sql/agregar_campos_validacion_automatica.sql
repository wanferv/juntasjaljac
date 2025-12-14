-- =====================================================
-- AGREGAR CAMPOS DE VALIDACIÓN AUTOMÁTICA
-- A LA TABLA gup_o_tipos_requerimientos
-- =====================================================
-- Fecha: 10 de Noviembre de 2025
-- Descripción: Agrega los campos necesarios para el sistema
--              de validación automática de requerimientos

-- -----------------------------------------------------
-- 1. AGREGAR COLUMNAS A gup_o_tipos_requerimientos
-- -----------------------------------------------------

-- Verificar si las columnas ya existen antes de agregarlas
SET @dbname = DATABASE();
SET @tablename = 'gup_o_tipos_requerimientos';

-- Columna: es_automatizable
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'es_automatizable'
);

SET @sql_add_es_automatizable = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `es_automatizable` TINYINT(1) DEFAULT 0 COMMENT ''Indica si el requerimiento puede validarse automáticamente'' AFTER `activo`;'),
    'SELECT ''Columna es_automatizable ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_es_automatizable;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna: campo_validar
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'campo_validar'
);

SET @sql_add_campo_validar = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `campo_validar` VARCHAR(50) NULL COMMENT ''Campo del ciudadano a validar (edad, genero, ciudad, etc.)'' AFTER `es_automatizable`;'),
    'SELECT ''Columna campo_validar ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_campo_validar;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna: operador_validacion
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'operador_validacion'
);

SET @sql_add_operador_validacion = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `operador_validacion` VARCHAR(20) NULL COMMENT ''Operador de comparación (BETWEEN, IN, =, >=, <=, etc.)'' AFTER `campo_validar`;'),
    'SELECT ''Columna operador_validacion ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_operador_validacion;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna: valor_esperado
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'valor_esperado'
);

SET @sql_add_valor_esperado = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `valor_esperado` TEXT NULL COMMENT ''Valor esperado para operadores =, IN, >=, <= (puede ser JSON)'' AFTER `operador_validacion`;'),
    'SELECT ''Columna valor_esperado ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_valor_esperado;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna: valor_minimo
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'valor_minimo'
);

SET @sql_add_valor_minimo = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `valor_minimo` VARCHAR(50) NULL COMMENT ''Valor mínimo para operador BETWEEN'' AFTER `valor_esperado`;'),
    'SELECT ''Columna valor_minimo ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_valor_minimo;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Columna: valor_maximo
SET @col_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.COLUMNS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND COLUMN_NAME = 'valor_maximo'
);

SET @sql_add_valor_maximo = IF(
    @col_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD COLUMN `valor_maximo` VARCHAR(50) NULL COMMENT ''Valor máximo para operador BETWEEN'' AFTER `valor_minimo`;'),
    'SELECT ''Columna valor_maximo ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_valor_maximo;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- -----------------------------------------------------
-- 2. CREAR ÍNDICES PARA MEJORAR PERFORMANCE
-- -----------------------------------------------------

-- Índice para filtrar requerimientos automatizables
SET @index_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND INDEX_NAME = 'idx_es_automatizable'
);

SET @sql_add_index = IF(
    @index_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD INDEX `idx_es_automatizable` (`es_automatizable`, `activo`);'),
    'SELECT ''Índice idx_es_automatizable ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_index;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Índice para búsqueda por campo_validar
SET @index_exists = (
    SELECT COUNT(*) 
    FROM INFORMATION_SCHEMA.STATISTICS 
    WHERE TABLE_SCHEMA = @dbname 
    AND TABLE_NAME = @tablename 
    AND INDEX_NAME = 'idx_campo_validar'
);

SET @sql_add_index = IF(
    @index_exists = 0,
    CONCAT('ALTER TABLE `', @tablename, '` ADD INDEX `idx_campo_validar` (`campo_validar`);'),
    'SELECT ''Índice idx_campo_validar ya existe'' AS message;'
);

PREPARE stmt FROM @sql_add_index;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- -----------------------------------------------------
-- 3. ACTUALIZAR TIPOS DE REQUERIMIENTOS EXISTENTES
-- -----------------------------------------------------

-- Actualizar requerimientos que ya deberían ser automatizables
-- NOTA: Ajustar los valores según tus IDs y necesidades

-- Ejemplo: Marcar "Edad" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'edad',
    `operador_validacion` = 'BETWEEN'
WHERE `name` LIKE '%edad%' 
  OR `name` LIKE '%age%'
  OR `name` LIKE '%años%';

-- Ejemplo: Marcar "Género" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'genero',
    `operador_validacion` = 'IN'
WHERE `name` LIKE '%género%' 
  OR `name` LIKE '%genero%'
  OR `name` LIKE '%sexo%'
  OR `name` LIKE '%gender%';

-- Ejemplo: Marcar "Ciudad" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'ciudad',
    `operador_validacion` = 'IN'
WHERE `name` LIKE '%ciudad%' 
  OR `name` LIKE '%municipio%'
  OR `name` LIKE '%residencia%'
  OR `name` LIKE '%domicilio%';

-- Ejemplo: Marcar "Estrato" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'estrato',
    `operador_validacion` = 'BETWEEN'
WHERE `name` LIKE '%estrato%'
  OR `name` LIKE '%socioeconómico%'
  OR `name` LIKE '%socioeconomico%';

-- Ejemplo: Marcar "Discapacidad" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'discapacidad',
    `operador_validacion` = '='
WHERE `name` LIKE '%discapacidad%'
  OR `name` LIKE '%discapacitado%'
  OR `name` LIKE '%disability%';

-- Ejemplo: Marcar "Nivel Educativo" como automatizable
UPDATE `gup_o_tipos_requerimientos`
SET 
    `es_automatizable` = 1,
    `campo_validar` = 'nivel_educativo',
    `operador_validacion` = '>='
WHERE `name` LIKE '%educativ%'
  OR `name` LIKE '%escolar%'
  OR `name` LIKE '%estudio%'
  OR `name` LIKE '%formación%'
  OR `name` LIKE '%formacion%'
  OR `name` LIKE '%académico%'
  OR `name` LIKE '%academico%';

-- -----------------------------------------------------
-- 4. VERIFICACIÓN DE CAMBIOS
-- -----------------------------------------------------

-- Mostrar estructura de la tabla actualizada
DESCRIBE `gup_o_tipos_requerimientos`;

-- Mostrar requerimientos automatizables
SELECT 
    id,
    name,
    es_automatizable,
    campo_validar,
    operador_validacion,
    valor_esperado,
    valor_minimo,
    valor_maximo
FROM `gup_o_tipos_requerimientos`
WHERE `es_automatizable` = 1
ORDER BY `id`;

-- Contar requerimientos por tipo
SELECT 
    CASE 
        WHEN es_automatizable = 1 THEN 'Automatizable'
        ELSE 'Manual'
    END AS tipo_validacion,
    COUNT(*) AS total
FROM `gup_o_tipos_requerimientos`
WHERE `activo` = 1
GROUP BY es_automatizable;

-- -----------------------------------------------------
-- 5. DATOS DE EJEMPLO (OPCIONAL)
-- -----------------------------------------------------

-- Insertar ejemplos de requerimientos automatizables
INSERT INTO `gup_o_tipos_requerimientos` 
(`categoria_id`, `name`, `descripcion`, `obligatorio_default`, `permite_archivo`, `formato_aceptado`, `activo`, `es_automatizable`, `campo_validar`, `operador_validacion`) 
VALUES
(1, 'Edad Mínima 18 Años', 'El ciudadano debe ser mayor de edad', 1, 0, NULL, 1, 1, 'edad', '>='),
(1, 'Solo Mujeres', 'Programa exclusivo para género femenino', 1, 0, NULL, 1, 1, 'genero', 'IN'),
(2, 'Estratos 1-2-3', 'Población de estratos socioeconómicos bajos', 1, 0, NULL, 1, 1, 'estrato', 'IN'),
(1, 'Residentes de Popayán', 'Solo para residentes de la ciudad de Popayán', 1, 0, NULL, 1, 1, 'ciudad', 'IN')
ON DUPLICATE KEY UPDATE 
    `es_automatizable` = VALUES(`es_automatizable`),
    `campo_validar` = VALUES(`campo_validar`),
    `operador_validacion` = VALUES(`operador_validacion`);

-- =====================================================
-- NOTAS IMPORTANTES:
-- =====================================================

/*
1. CAMPOS AGREGADOS:
   - es_automatizable (TINYINT): 0 = Manual, 1 = Automático
   - campo_validar (VARCHAR): edad, genero, ciudad, estrato, discapacidad, nivel_educativo
   - operador_validacion (VARCHAR): BETWEEN, IN, =, >=, <=, >, <
   - valor_esperado (TEXT): Valor para operadores =, IN, >=, <= (puede ser JSON array)
   - valor_minimo (VARCHAR): Valor mínimo para BETWEEN
   - valor_maximo (VARCHAR): Valor máximo para BETWEEN

2. OPERADORES POR CAMPO:
   - edad: BETWEEN, >=, <=, =
   - genero: IN
   - ciudad: IN
   - estrato: BETWEEN, =, >=, <=
   - discapacidad: =
   - nivel_educativo: >=, <=, =

3. EJEMPLOS DE VALORES:
   - BETWEEN: valor_minimo='18', valor_maximo='65'
   - IN: valor_esperado='[1,2,3]' (JSON array de IDs)
   - =: valor_esperado='true' o valor_esperado='1'
   - >=: valor_esperado='5' (ID de nivel educativo)

4. VALIDACIÓN EN BACKEND:
   Los campos se validan en:
   - TipoRequerimientoController (store/update)
   - ElegibilidadService (validación automática)

5. COMPATIBILIDAD:
   Este script es compatible con MySQL 5.7+ y MariaDB 10.2+
   Usa prepared statements dinámicos para evitar errores si las columnas ya existen
*/
