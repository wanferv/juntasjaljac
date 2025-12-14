-- =====================================================
-- SISTEMA DE VALIDACIÓN AUTOMÁTICA DE REQUERIMIENTOS
-- SQL Scripts para Base de Datos
-- =====================================================

-- -----------------------------------------------------
-- 1. Insertar Categorías de Requerimientos
-- -----------------------------------------------------
INSERT INTO `gup_o_categorias_requerimientos` (`id`, `name`) VALUES
(1, 'Criterios Demográficos'),
(2, 'Criterios Socioeconómicos'),
(3, 'Documentación')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- -----------------------------------------------------
-- 2. Insertar Tipos de Requerimientos Automatizables
-- -----------------------------------------------------
INSERT INTO `gup_o_tipos_requerimientos` 
(`id`, `categoria_id`, `name`, `descripcion`, `obligatorio_default`, `permite_archivo`, `formato_aceptado`, `activo`) 
VALUES
-- Criterios Demográficos (Automatizables)
(1, 1, 'Edad', 'Rango de edad permitido para la oferta', 1, 0, NULL, 1),
(2, 1, 'Género', 'Género(s) permitido(s) para la oferta', 1, 0, NULL, 1),
(3, 1, 'Ciudad de Residencia', 'Ciudad(es) de residencia permitida(s)', 1, 0, NULL, 1),
(5, 1, 'Discapacidad', 'Requiere o no discapacidad registrada', 0, 0, NULL, 1),

-- Criterios Socioeconómicos (Automatizables)
(4, 2, 'Estrato Socioeconómico', 'Estrato(s) socioeconómico(s) permitido(s)', 1, 0, NULL, 1),
(6, 2, 'Nivel Educativo', 'Nivel educativo mínimo requerido', 0, 0, NULL, 1),

-- Documentación (Requieren Validación Manual)
(7, 3, 'Certificado de Estudios', 'Documento que acredite nivel educativo', 0, 1, 'pdf,jpg,png', 1),
(8, 3, 'Documento de Identidad', 'Copia del documento de identidad', 1, 1, 'pdf,jpg,png', 1),
(9, 3, 'Certificado de Ingresos', 'Comprobante de ingresos económicos', 0, 1, 'pdf,jpg,png', 1),
(10, 3, 'Certificado SISBEN', 'Certificado de afiliación al SISBEN', 0, 1, 'pdf,jpg,png', 1)
ON DUPLICATE KEY UPDATE 
    `categoria_id` = VALUES(`categoria_id`),
    `name` = VALUES(`name`),
    `descripcion` = VALUES(`descripcion`),
    `obligatorio_default` = VALUES(`obligatorio_default`),
    `permite_archivo` = VALUES(`permite_archivo`),
    `formato_aceptado` = VALUES(`formato_aceptado`),
    `activo` = VALUES(`activo`);

-- -----------------------------------------------------
-- 3. Insertar Estados de Requerimientos
-- -----------------------------------------------------
INSERT INTO `gup_o_estados_requerimientos` (`id`, `name`) VALUES
(1, 'Pendiente'),
(2, 'Aprobado'),
(3, 'Rechazado'),
(4, 'En Revisión')
ON DUPLICATE KEY UPDATE `name` = VALUES(`name`);

-- =====================================================
-- EJEMPLO DE OFERTA CON REQUERIMIENTOS AUTOMATIZABLES
-- =====================================================

-- -----------------------------------------------------
-- 4. Crear Oferta de Ejemplo: "Beca Universitaria Mujeres STEM 2025"
-- -----------------------------------------------------
-- Nota: Ajustar los IDs según tu base de datos (id_tipo_oferta, id_estado_oferta)

INSERT INTO `gup_o_ofertas` 
(`nombre_servicio`, `descripcion`, `id_estado`, `fecha_inicio`, `fecha_fin`, `cupos`) 
VALUES
(
    'Beca Universitaria Mujeres STEM 2025',
    'Programa de becas para mujeres en carreras de ciencia, tecnología, ingeniería y matemáticas. Incluye matrícula completa, auxilio de transporte y materiales académicos.',
    1, -- Estado: Definir Población (ajustar según tu catálogo)
    '2025-01-15',
    '2025-12-31',
    50
);

-- Obtener el ID de la oferta recién creada
SET @id_oferta_ejemplo = LAST_INSERT_ID();

-- -----------------------------------------------------
-- 5. Agregar Requerimientos Automáticos a la Oferta
-- -----------------------------------------------------
-- IMPORTANTE: Ajustar los valores de `valor_esperado` según los IDs reales de tu base de datos

INSERT INTO `gup_o_oferta_requerimientos` 
(`id_oferta`, `id_tipo_requerimiento`, `obligatorio`, `valor_minimo`, `valor_maximo`, `valor_esperado`, `instrucciones`, `orden`, `activo`) 
VALUES
-- 1. Edad entre 16 y 25 años (OBLIGATORIO - AUTOMATIZABLE)
(
    @id_oferta_ejemplo, 
    1, -- Tipo: Edad
    1, -- Obligatorio
    '16', -- Edad mínima
    '25', -- Edad máxima
    NULL, 
    'Debes tener entre 16 y 25 años cumplidos para aplicar a esta beca', 
    1, 
    1
),

-- 2. Solo género Femenino (OBLIGATORIO - AUTOMATIZABLE)
-- NOTA: Cambiar [1] por el ID real del género Femenino en tu tabla gen_generos
(
    @id_oferta_ejemplo, 
    2, -- Tipo: Género
    1, -- Obligatorio
    NULL, 
    NULL, 
    '[1]', -- JSON array con IDs de géneros permitidos (1 = Femenino, ajustar según tu BD)
    'Esta beca está dirigida exclusivamente a mujeres', 
    2, 
    1
),

-- 3. Ciudades permitidas: Popayán, Cali, Pasto (OBLIGATORIO - AUTOMATIZABLE)
-- NOTA: Cambiar [5,76,52] por los IDs reales de ciudades en tu tabla gen_ciudades
(
    @id_oferta_ejemplo, 
    3, -- Tipo: Ciudad de Residencia
    1, -- Obligatorio
    NULL, 
    NULL, 
    '[5,76,52]', -- JSON array con IDs de ciudades (ajustar según tu BD)
    'Debes residir en las ciudades de Popayán, Cali o Pasto', 
    3, 
    1
),

-- 4. Estrato socioeconómico 1, 2 o 3 (OBLIGATORIO - AUTOMATIZABLE)
(
    @id_oferta_ejemplo, 
    4, -- Tipo: Estrato Socioeconómico
    1, -- Obligatorio
    '1', -- Estrato mínimo
    '3', -- Estrato máximo
    NULL, 
    'Tu estrato socioeconómico debe ser 1, 2 o 3', 
    4, 
    1
),

-- 5. Nivel educativo mínimo: Bachillerato completo (OBLIGATORIO - AUTOMATIZABLE)
-- NOTA: Cambiar '5' por el ID real del nivel Bachillerato en tu tabla gen_niveles_educativos
(
    @id_oferta_ejemplo, 
    6, -- Tipo: Nivel Educativo
    1, -- Obligatorio
    '5', -- ID del nivel educativo mínimo (ajustar según tu BD)
    NULL, 
    NULL, 
    'Debes haber completado como mínimo el bachillerato', 
    5, 
    1
),

-- 6. Certificado de estudios (OBLIGATORIO - VALIDACIÓN MANUAL)
(
    @id_oferta_ejemplo, 
    7, -- Tipo: Certificado de Estudios
    1, -- Obligatorio
    NULL, 
    NULL, 
    NULL, 
    'Adjunta tu certificado de notas de bachillerato o constancia de matrícula universitaria', 
    6, 
    1
),

-- 7. Documento de identidad (OBLIGATORIO - VALIDACIÓN MANUAL)
(
    @id_oferta_ejemplo, 
    8, -- Tipo: Documento de Identidad
    1, -- Obligatorio
    NULL, 
    NULL, 
    NULL, 
    'Adjunta copia legible de tu cédula de ciudadanía o tarjeta de identidad', 
    7, 
    1
),

-- 8. Certificado SISBEN (OPCIONAL - VALIDACIÓN MANUAL)
(
    @id_oferta_ejemplo, 
    10, -- Tipo: Certificado SISBEN
    0, -- No obligatorio
    NULL, 
    NULL, 
    NULL, 
    'Si tienes afiliación al SISBEN, adjunta el certificado para mayor puntaje', 
    8, 
    1
);

-- =====================================================
-- CONSULTAS ÚTILES PARA VALIDACIÓN
-- =====================================================

-- Verificar tipos de requerimientos creados
SELECT 
    tr.id,
    c.name AS categoria,
    tr.name AS tipo_requerimiento,
    tr.descripcion,
    tr.obligatorio_default,
    tr.permite_archivo,
    tr.activo,
    CASE 
        WHEN tr.name IN ('Edad', 'Género', 'Ciudad de Residencia', 'Estrato Socioeconómico', 'Discapacidad', 'Nivel Educativo') 
        THEN 'AUTOMATIZABLE'
        ELSE 'MANUAL'
    END AS tipo_validacion
FROM gup_o_tipos_requerimientos tr
LEFT JOIN gup_o_categorias_requerimientos c ON tr.categoria_id = c.id
WHERE tr.activo = 1
ORDER BY c.id, tr.id;

-- Verificar requerimientos de la oferta de ejemplo
SELECT 
    orq.id,
    orq.orden,
    tr.name AS tipo_requerimiento,
    orq.obligatorio,
    orq.valor_minimo,
    orq.valor_maximo,
    orq.valor_esperado,
    orq.instrucciones,
    CASE 
        WHEN tr.name IN ('Edad', 'Género', 'Ciudad de Residencia', 'Estrato Socioeconómico', 'Discapacidad', 'Nivel Educativo') 
        THEN 'AUTOMATIZABLE'
        ELSE 'MANUAL'
    END AS tipo_validacion
FROM gup_o_oferta_requerimientos orq
INNER JOIN gup_o_tipos_requerimientos tr ON orq.id_tipo_requerimiento = tr.id
WHERE orq.id_oferta = @id_oferta_ejemplo
ORDER BY orq.orden;

-- =====================================================
-- PRUEBA DE VALIDACIÓN AUTOMÁTICA
-- =====================================================

-- Ejemplo: Simular postulación de un ciudadano
-- NOTA: Reemplazar 456 por un ID real de ciudadano en tu BD
-- NOTA: Reemplazar @id_oferta_ejemplo por el ID de una oferta real si no usaste el ejemplo

/*
INSERT INTO `gup_o_postulacion_ofertas` 
(`id_ciudadano`, `id_oferta`, `id_estado`, `id_tipo_postulante`, `fecha_postulacion`) 
VALUES
(456, @id_oferta_ejemplo, 1, 1, NOW());

-- Al insertar la postulación, el evento PostulacionCreated se dispara automáticamente
-- El listener ValidarRequerimientosAutomaticos ejecutará la validación en segundo plano

-- Esperar unos segundos para que la cola procese el job, luego consultar resultados:
SELECT 
    pr.id,
    tr.name AS tipo_requerimiento,
    CASE 
        WHEN pr.cumple IS NULL THEN 'Pendiente'
        WHEN pr.cumple = 1 THEN 'Aprobado'
        WHEN pr.cumple = 0 THEN 'Rechazado'
    END AS estado,
    pr.observaciones,
    pr.motivo_rechazo,
    pr.fecha_verificacion,
    CASE 
        WHEN pr.verificado_por IS NULL THEN 'Sistema Automático'
        ELSE CONCAT('Usuario ID: ', pr.verificado_por)
    END AS verificado_por
FROM gup_o_postulacion_requerimientos pr
INNER JOIN gup_o_oferta_requerimientos orq ON pr.id_requerimiento = orq.id
INNER JOIN gup_o_tipos_requerimientos tr ON orq.id_tipo_requerimiento = tr.id
WHERE pr.id_postulacion = LAST_INSERT_ID()
ORDER BY orq.orden;
*/

-- =====================================================
-- NOTAS IMPORTANTES PARA AJUSTE DE IDS
-- =====================================================

/*
DEBES AJUSTAR ESTOS VALORES SEGÚN TU BASE DE DATOS:

1. GÉNEROS (tabla: gen_generos)
   - Consulta: SELECT id, nombre FROM gen_generos;
   - Reemplazar [1] en el requerimiento de Género con el ID correcto de 'Femenino'

2. CIUDADES (tabla: gen_ciudades)
   - Consulta: SELECT id_ciudad, nombre_ciudad FROM gen_ciudades WHERE nombre_ciudad IN ('Popayán', 'Cali', 'Pasto');
   - Reemplazar [5,76,52] con los IDs correctos

3. NIVEL EDUCATIVO (tabla: gen_niveles_educativos)
   - Consulta: SELECT id, name FROM gen_niveles_educativos WHERE name LIKE '%bachiller%';
   - Reemplazar '5' con el ID correcto de Bachillerato

4. ESTADO DE OFERTA (tabla: gup_o_estados_ofertas)
   - Consulta: SELECT id, name FROM gup_o_estados_ofertas;
   - Reemplazar el valor en id_estado de la oferta con el estado correcto

5. TIPO DE OFERTA (si tu tabla gup_o_ofertas tiene id_tipo_oferta)
   - Consulta: SELECT id, name FROM gup_o_tipos_ofertas;
   - Agregar el campo id_tipo_oferta al INSERT de la oferta
*/
