-- ========================================================================
-- SCRIPT PARA INSERTAR OFERTAS DE EJEMPLO EN EL SISTEMA
-- ========================================================================
-- Este script inserta datos de ejemplo para el módulo de ofertas y beneficios
-- Incluye ofertas variadas por categoría, entidad y población objetivo
-- Fecha: Octubre 2025
-- ========================================================================

USE grupos_poblacionales;

-- ========================================================================
-- 1. INSERTAR CATEGORÍAS DE OFERTAS (Si no existen)
-- ========================================================================

INSERT INTO `gup_o_categorias_ofertas` (`id`, `name`, `descripcion`) VALUES
(1, 'Salud', 'Servicios de atención médica, psicosocial, prevención y promoción.'),
(2, 'Educación', 'Programas de formación, capacitación y alfabetización.'),
(3, 'Recreación y deporte', 'Actividades físicas, deportivas, artísticas y culturales.'),
(4, 'Alimentación y nutrición', 'Servicios de comedores, mercados, programas de nutrición.'),
(5, 'Vivienda', 'Subsidios, mejoramiento de vivienda y reasentamientos.'),
(6, 'Empleo y emprendimiento', 'Capacitación laboral, empleo formal y apoyo a emprendimientos.'),
(7, 'Protección social', 'Atención a población vulnerable, víctimas, personas mayores.'),
(8, 'Ambiente y sostenibilidad', 'Servicios ambientales, ecoturismo y educación ambiental.'),
(9, 'Cultura', 'Programas culturales, bibliotecas, talleres artísticos.'),
(10, 'Tecnología y conectividad', 'Acceso a TIC, zonas wifi, formación digital.')
ON DUPLICATE KEY UPDATE 
    `descripcion` = VALUES(`descripcion`);

-- ========================================================================
-- 2. CREAR TABLA PIVOT PARA OFERTAS-CATEGORÍAS (Si no existe)
-- ========================================================================

CREATE TABLE IF NOT EXISTS `gup_o_oferta_categorias` (
  `id` bigint NOT NULL AUTO_INCREMENT,
  `id_oferta` bigint NOT NULL,
  `id_categoria` int NOT NULL,
  PRIMARY KEY (`id`),
  KEY `id_oferta` (`id_oferta`),
  KEY `id_categoria` (`id_categoria`),
  FOREIGN KEY (`id_oferta`) REFERENCES `gup_o_ofertas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE,
  FOREIGN KEY (`id_categoria`) REFERENCES `gup_o_categorias_ofertas` (`id`) ON DELETE CASCADE ON UPDATE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- ========================================================================
-- 3. INSERTAR OFERTAS PRINCIPALES
-- ========================================================================

INSERT INTO `gup_o_ofertas` (
    `nombre_servicio`, 
    `descripcion`, 
    `ubicacion`, 
    `fecha_inicio`, 
    `fecha_fin`, 
    `cupos`, 
    `id_estado`, 
    `created_at`, 
    `updated_at`
) VALUES
-- OFERTAS DE SALUD
(
    'Programa de Atención Materno-Infantil',
    'Atención integral a madres gestantes y niños menores de 5 años, incluye controles prenatales, partos seguros, vacunación completa y seguimiento nutricional.',
    'Centros de Salud Comuna 1, 2 y 3',
    '2025-01-15',
    '2025-12-31',
    500,
    1,
    NOW(),
    NOW()
),
(
    'Jornadas de Salud Mental Comunitaria',
    'Atención psicosocial, talleres de bienestar emocional, grupos de apoyo y actividades de prevención del suicidio dirigidas a jóvenes y adultos.',
    'Casa de la Cultura - Comuna 4',
    '2025-02-01',
    '2025-11-30',
    200,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE EDUCACIÓN
(
    'Alfabetización Digital para Adultos Mayores',
    'Curso básico de manejo de computadores, internet y aplicaciones móviles dirigido a personas mayores de 60 años.',
    'Biblioteca Comunitaria Siloe',
    '2025-03-01',
    '2025-06-30',
    80,
    1,
    NOW(),
    NOW()
),
(
    'Programa de Bachillerato Acelerado',
    'Validación del bachillerato para jóvenes y adultos que no han terminado sus estudios de educación media.',
    'Colegio Técnico Industrial - Aguablanca',
    '2025-02-15',
    '2025-11-15',
    150,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE EMPLEO Y EMPRENDIMIENTO
(
    'Formación en Gastronomía y Servicios',
    'Curso técnico en cocina, panadería y atención al cliente con vinculación laboral garantizada al finalizar.',
    'SENA Regional Valle - Sede Cali',
    '2025-04-01',
    '2025-09-30',
    60,
    1,
    NOW(),
    NOW()
),
(
    'Fondo de Microcréditos para Mujeres Emprendedoras',
    'Acceso a créditos blandos y acompañamiento técnico para mujeres que deseen iniciar o fortalecer sus emprendimientos.',
    'Fundación Carvajal - Oficina Principal',
    '2025-01-01',
    '2025-12-31',
    300,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE VIVIENDA
(
    'Subsidio de Mejoramiento de Vivienda',
    'Apoyo económico para mejoras estructurales, instalaciones sanitarias y acceso a servicios públicos básicos.',
    'Laderas de Cali - Comunas 1, 18 y 20',
    '2025-03-15',
    '2025-10-31',
    400,
    1,
    NOW(),
    NOW()
),
(
    'Programa de Reasentamiento Familiar',
    'Reubicación de familias en situación de riesgo por deslizamiento o inundación a viviendas dignas.',
    'Proyecto Ciudadela del Río',
    '2025-05-01',
    '2025-12-31',
    100,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE RECREACIÓN Y DEPORTE
(
    'Escuelas Deportivas Comunitarias',
    'Formación deportiva en fútbol, baloncesto, voleibol y atletismo para niños, adolescentes y jóvenes.',
    'Polideportivos Comuna 6 y 7',
    '2025-01-20',
    '2025-11-30',
    800,
    1,
    NOW(),
    NOW()
),
(
    'Festival de Danzas Folclóricas',
    'Talleres de danza tradicional colombiana y montaje de espectáculo cultural comunitario.',
    'Teatro al Aire Libre Los Cristales',
    '2025-06-01',
    '2025-08-31',
    120,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE ALIMENTACIÓN
(
    'Comedores Comunitarios',
    'Servicio de alimentación balanceada para familias en condición de vulnerabilidad socioeconómica.',
    'Comedores Comunitarios - 15 sedes',
    '2025-01-01',
    '2025-12-31',
    2000,
    1,
    NOW(),
    NOW()
),
(
    'Huertas Urbanas Familiares',
    'Capacitación en agricultura urbana y entrega de kits de semillas para autoconsumo familiar.',
    'Barrios periféricos - Comuna 13 y 21',
    '2025-04-15',
    '2025-10-15',
    250,
    1,
    NOW(),
    NOW()
),

-- OFERTAS DE PROTECCIÓN SOCIAL
(
    'Atención Integral a Víctimas del Conflicto',
    'Acompañamiento psicosocial, asesoría jurídica y apoyo para reparación integral de víctimas.',
    'Unidad de Víctimas - Cali',
    '2025-01-01',
    '2025-12-31',
    1000,
    1,
    NOW(),
    NOW()
),
(
    'Programa de Inclusión para Personas con Discapacidad',
    'Servicios de rehabilitación, ayudas técnicas y capacitación laboral inclusiva.',
    'Centro de Rehabilitación Integral',
    '2025-02-01',
    '2025-11-30',
    150,
    1,
    NOW(),
    NOW()
),

-- OFERTAS AMBIENTALES
(
    'Guardianes Ambientales Comunitarios',
    'Formación en educación ambiental y liderazgo para la conservación de fuentes hídricas.',
    'Cerros Tutelares de Cali',
    '2025-03-01',
    '2025-09-30',
    100,
    1,
    NOW(),
    NOW()
),

-- OFERTAS CULTURALES
(
    'Talleres de Arte y Cultura Urbana',
    'Formación en grafiti, muralismo, música urbana y producción audiovisual para jóvenes.',
    'Casa Cultural Comuna 13',
    '2025-04-01',
    '2025-11-30',
    80,
    1,
    NOW(),
    NOW()
);

-- ========================================================================
-- 4. RELACIONAR OFERTAS CON CATEGORÍAS
-- ========================================================================

INSERT INTO `gup_o_oferta_categorias` (`id_oferta`, `id_categoria`) VALUES
-- Ofertas de Salud (Categoría 1)
(1, 1), (2, 1),
-- Ofertas de Educación (Categoría 2)  
(3, 2), (4, 2),
-- Ofertas de Empleo (Categoría 6)
(5, 6), (6, 6),
-- Ofertas de Vivienda (Categoría 5)
(7, 5), (8, 5),
-- Ofertas de Recreación (Categoría 3)
(9, 3), (10, 3),
-- Ofertas de Alimentación (Categoría 4)
(11, 4), (12, 4),
-- Ofertas de Protección Social (Categoría 7)
(13, 7), (14, 7),
-- Ofertas Ambientales (Categoría 8)
(15, 8),
-- Ofertas Culturales (Categoría 9)
(16, 9);

-- ========================================================================
-- 5. RELACIONAR OFERTAS CON ENTIDADES OFERTANTES
-- ========================================================================

INSERT INTO `gup_o_entidades_ofertas` (`id_oferta`, `id_entidad`) VALUES
-- Ofertas de Alcaldía de Cali
(1, 1), (7, 1), (8, 1), (11, 1), (15, 1), (16, 1),
-- Ofertas de ICBF
(1, 2), (11, 2), (13, 2),
-- Ofertas de SENA
(3, 3), (4, 3), (5, 3),
-- Ofertas de Universidad del Valle
(2, 4), (3, 4), (10, 4),
-- Ofertas de Fundación Carvajal
(2, 5), (6, 5), (9, 5), (12, 5), (14, 5);

-- ========================================================================
-- 6. ASIGNAR POBLACIONES OBJETIVO A LAS OFERTAS
-- ========================================================================

INSERT INTO `gup_o_oferta_poblacion` (`id`, `id_oferta`, `id_poblacion`) VALUES
-- Oferta 1: Atención Materno-Infantil (Mujeres, Primera infancia)
(1, 1, 7), (2, 1, 1),
-- Oferta 2: Salud Mental (Juventud, Adultos)
(3, 2, 4), (4, 2, 5),
-- Oferta 3: Alfabetización Digital (Adultos mayores)
(5, 3, 6),
-- Oferta 4: Bachillerato Acelerado (Juventud, Adultos)
(6, 4, 4), (7, 4, 5),
-- Oferta 5: Gastronomía (Juventud, Adultos, Mujeres)
(8, 5, 4), (9, 5, 5), (10, 5, 7),
-- Oferta 6: Microcréditos (Mujeres)
(11, 6, 7),
-- Oferta 7: Mejoramiento Vivienda (Adultos)
(12, 7, 5),
-- Oferta 8: Reasentamiento (Adultos)
(13, 8, 5),
-- Oferta 9: Escuelas Deportivas (Infancia, Adolescencia, Juventud)
(14, 9, 2), (15, 9, 3), (16, 9, 4),
-- Oferta 10: Danzas Folclóricas (Infancia, Adolescencia, Juventud)
(17, 10, 2), (18, 10, 3), (19, 10, 4),
-- Oferta 11: Comedores (Primera infancia, Infancia, Adultos mayores)
(20, 11, 1), (21, 11, 2), (22, 11, 6),
-- Oferta 12: Huertas Urbanas (Adultos)
(23, 12, 5),
-- Oferta 13: Víctimas del Conflicto (Víctimas del conflicto armado)
(24, 13, 10),
-- Oferta 14: Inclusión Discapacidad (Personas con discapacidad)
(25, 14, 9),
-- Oferta 15: Guardianes Ambientales (Juventud, Adultos)
(26, 15, 4), (27, 15, 5),
-- Oferta 16: Arte y Cultura Urbana (Adolescencia, Juventud)
(28, 16, 3), (29, 16, 4);

-- ========================================================================
-- 7. INSERTAR UBICACIONES ESPECÍFICAS PARA ALGUNAS OFERTAS
-- ========================================================================

INSERT INTO `gup_o_ubicaciones_oferta` (
    `id_oferta`, 
    `id_departamento`, 
    `id_cidudad`, 
    `id_zona`, 
    `id_comuna`, 
    `direccion`, 
    `latitud`, 
    `longitud`
) VALUES
-- Ubicaciones principales (usando valores genéricos - ajustar según tu BD)
-- Nota: latitud como INT según tu estructura, longitud como VARCHAR
(1, 76, 76001, 1, 1, 'Carrera 15 #25-30', 3, '-76.5320'),
(2, 76, 76001, 1, 4, 'Calle 12 #18-45', 3, '-76.5150'),
(3, 76, 76001, 2, 20, 'Carrera 52 #8B-15', 3, '-76.5200'),
(5, 76, 76001, 1, 19, 'Carrera 44 #1-100', 3, '-76.5400'),
(7, 76, 76001, 2, 18, 'Calle 25C #68-30', 3, '-76.5600'),
(9, 76, 76001, 1, 6, 'Carrera 26 #6-20', 3, '-76.5250'),
(11, 76, 76001, 1, 13, 'Calle 13 #80-15', 3, '-76.5800'),
(13, 76, 76001, 1, 3, 'Carrera 10 #15-50', 3, '-76.5100'),
(15, 76, 76001, 2, 22, 'Vía a Los Farallones Km 5', 3, '-76.6000'),
(16, 76, 76001, 2, 13, 'Calle 30 #95-20', 3, '-76.5900');

-- ========================================================================
-- 8. INSERTAR ALGUNAS POSTULACIONES DE EJEMPLO
-- ========================================================================

INSERT INTO `gup_o_postulacion_ofertas` (
    `id_oferta`, 
    `id_tipo_postulante`, 
    `id_ciudadano`, 
    `id_comunidad`, 
    `fecha_postulacion`, 
    `id_estado`, 
    `observaciones`,
    `created_at`,
    `updated_at`
) VALUES
-- Postulaciones de ciudadanos (usar IDs reales de tu tabla ciudadanos)
(1, 1, 1, NULL, '2025-01-20 10:30:00', 3, 'Postulación aprobada para programa materno-infantil', NOW(), NOW()),
(2, 1, 2, NULL, '2025-02-05 14:15:00', 2, 'En proceso de evaluación psicológica', NOW(), NOW()),
(3, 1, 3, NULL, '2025-03-10 09:45:00', 1, 'Solicitud recibida correctamente', NOW(), NOW()),
(5, 1, 4, NULL, '2025-04-02 16:20:00', 3, 'Aprobado para curso de gastronomía', NOW(), NOW()),
(6, 1, 5, NULL, '2025-01-15 11:10:00', 3, 'Microcrédito aprobado por $2,000,000', NOW(), NOW()),

-- Postulaciones de comunidades (usar IDs reales de tu tabla comunidades)
(9, 2, NULL, 1, '2025-01-25 08:30:00', 3, 'Escuela deportiva aprobada para la comunidad', NOW(), NOW()),
(11, 2, NULL, 2, '2025-01-10 12:00:00', 3, 'Comedor comunitario en funcionamiento', NOW(), NOW()),
(12, 2, NULL, 3, '2025-04-20 15:45:00', 2, 'Evaluación técnica de suelos en proceso', NOW(), NOW()),
(13, 2, NULL, 4, '2025-01-05 10:00:00', 3, 'Programa de atención a víctimas activo', NOW(), NOW()),
(16, 2, NULL, 5, '2025-04-05 13:30:00', 1, 'Solicitud para talleres de arte urbano', NOW(), NOW());

-- ========================================================================
-- CONSULTAS DE VERIFICACIÓN
-- ========================================================================

-- Verificar ofertas creadas
SELECT 
    o.id,
    o.nombre_servicio,
    e.name as entidad,
    est.name as estado,
    o.cupos,
    o.fecha_inicio,
    o.fecha_fin
FROM gup_o_ofertas o
LEFT JOIN gup_o_entidades_ofertas eo ON o.id = eo.id_oferta
LEFT JOIN gup_o_entidades_ofertantes e ON eo.id_entidad = e.id
LEFT JOIN gup_o_estados_ofertas est ON o.id_estado = est.id
ORDER BY o.id;

-- Verificar postulaciones
SELECT 
    p.id,
    o.nombre_servicio,
    tp.name as tipo_postulante,
    ep.name as estado_postulacion,
    p.fecha_postulacion
FROM gup_o_postulacion_ofertas p
JOIN gup_o_ofertas o ON p.id_oferta = o.id
JOIN gup_o_tipo_postulante tp ON p.id_tipo_postulante = tp.id
JOIN gup_o_estados_postulacion ep ON p.id_estado = ep.id
ORDER BY p.fecha_postulacion DESC;

-- Verificar poblaciones objetivo por oferta
SELECT 
    o.nombre_servicio,
    GROUP_CONCAT(po.name SEPARATOR ', ') as poblaciones_objetivo
FROM gup_o_ofertas o
JOIN gup_o_oferta_poblacion op ON o.id = op.id_oferta
JOIN gup_o_poblacion_objetivo po ON op.id_poblacion = po.id
GROUP BY o.id, o.nombre_servicio
ORDER BY o.id;

-- Verificar categorías por oferta
SELECT 
    o.nombre_servicio,
    GROUP_CONCAT(c.name SEPARATOR ', ') as categorias
FROM gup_o_ofertas o
JOIN gup_o_oferta_categorias oc ON o.id = oc.id_oferta
JOIN gup_o_categorias_ofertas c ON oc.id_categoria = c.id
GROUP BY o.id, o.nombre_servicio
ORDER BY o.id;

-- ========================================================================
-- FIN DEL SCRIPT
-- ========================================================================

-- NOTAS IMPORTANTES:
-- 1. Ajusta los id_ciudadano e id_comunidad según los registros reales en tu BD
-- 2. Modifica las coordenadas de latitud/longitud según ubicaciones reales
-- 3. Verifica que los id_departamento, id_cidudad, id_zona correspondan a tu estructura territorial
-- 4. Puedes añadir más ofertas siguiendo el mismo patrón
-- 5. Asegúrate de que las fechas sean válidas para tu contexto actual