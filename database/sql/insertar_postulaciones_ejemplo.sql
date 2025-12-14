-- =====================================================
-- SCRIPT DE INSERCIÓN DE EJEMPLOS
-- Postulaciones de Ciudadanos a Ofertas
-- Tablas: gup_o_postulacion_ofertas y gup_o_postulacion_requerimientos
-- =====================================================
-- 
-- Este script genera postulaciones realistas basadas en los datos 
-- existentes de ciudadanos y ofertas en la base de datos.
--
-- IMPORTANTE: Ajustar los IDs según los datos reales de tu base de datos
-- =====================================================

USE grupos_poblacionales;

-- =====================================================
-- 1. POSTULACIONES DE CIUDADANOS A OFERTAS
-- =====================================================
-- Estados de postulación:
-- 1 = En Revisión / Postulado
-- 2 = Rechazado
-- 3 = Aceptado
-- 4 = Cancelado por el usuario
--
-- Tipos de postulante:
-- 1 = Ciudadano
-- 2 = Comunidad
-- =====================================================

-- Limpieza previa (opcional - descomentar si deseas eliminar datos de prueba)
-- DELETE FROM gup_o_postulacion_requerimientos WHERE id_postulacion IN (SELECT id FROM gup_o_postulacion_ofertas WHERE observaciones LIKE '%EJEMPLO%');
-- DELETE FROM gup_o_postulacion_ofertas WHERE observaciones LIKE '%EJEMPLO%';

-- =====================================================
-- POSTULACIÓN 1: Ciudadano a oferta de subsidio de vivienda
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    1, -- ID de oferta (ajustar según tu BD - ejemplo: Subsidio de Vivienda)
    1, -- Tipo: Ciudadano
    1, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-15 10:30:00',
    1, -- Estado: En Revisión
    'Postulación inicial para subsidio de vivienda - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_1 = LAST_INSERT_ID();

-- Requerimientos para la postulación 1
-- Ajustar los id_requerimiento según los requerimientos reales de la oferta en tu BD
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Copia de cédula
(@postulacion_1, 1, 1, 'postulaciones/documentos/cedula_ciudadano1_2025.pdf', 'Documento verificado y aceptado', 1, '2025-01-16 09:00:00', NULL, NOW(), NOW()),
-- Requerimiento: Certificado de ingresos
(@postulacion_1, 2, 1, 'postulaciones/documentos/ingresos_ciudadano1_2025.pdf', 'Ingresos válidos', 1, '2025-01-16 09:15:00', NULL, NOW(), NOW()),
-- Requerimiento: Certificado de tradición y libertad
(@postulacion_1, 3, NULL, NULL, 'Pendiente de entrega', NULL, NULL, NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 2: Ciudadano a oferta educativa (ACEPTADA)
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    2, -- ID de oferta (ajustar - ejemplo: Beca educativa)
    1, -- Tipo: Ciudadano
    2, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-10 14:20:00',
    3, -- Estado: Aceptado
    'Postulación aprobada para beca educativa - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_2 = LAST_INSERT_ID();

-- Requerimientos para la postulación 2 (todos cumplidos)
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Certificado de bachiller
(@postulacion_2, 4, 1, 'postulaciones/documentos/bachiller_ciudadano2_2025.pdf', 'Documento válido', 1, '2025-01-11 10:00:00', NULL, NOW(), NOW()),
-- Requerimiento: Certificado de notas
(@postulacion_2, 5, 1, 'postulaciones/documentos/notas_ciudadano2_2025.pdf', 'Promedio superior a 4.0', 1, '2025-01-11 10:30:00', NULL, NOW(), NOW()),
-- Requerimiento: Carta de motivación
(@postulacion_2, 6, 1, 'postulaciones/documentos/motivacion_ciudadano2_2025.pdf', 'Excelente carta de motivación', 1, '2025-01-11 11:00:00', NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 3: Ciudadano a oferta de empleo (RECHAZADA)
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    3, -- ID de oferta (ajustar - ejemplo: Programa de empleo)
    1, -- Tipo: Ciudadano
    3, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-05 11:45:00',
    2, -- Estado: Rechazado
    'No cumple con los requisitos de experiencia laboral - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_3 = LAST_INSERT_ID();

-- Requerimientos para la postulación 3 (algunos incumplidos)
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Hoja de vida
(@postulacion_3, 7, 1, 'postulaciones/documentos/hv_ciudadano3_2025.pdf', 'Hoja de vida completa', 1, '2025-01-06 08:00:00', NULL, NOW(), NOW()),
-- Requerimiento: Certificados laborales
(@postulacion_3, 8, 0, NULL, 'No presenta certificados laborales válidos', 1, '2025-01-06 08:30:00', 'Falta experiencia laboral mínima de 2 años', NOW(), NOW()),
-- Requerimiento: Referencias personales
(@postulacion_3, 9, 1, 'postulaciones/documentos/referencias_ciudadano3_2025.pdf', 'Referencias válidas', 1, '2025-01-06 09:00:00', NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 4: Ciudadano a oferta de salud (EN REVISIÓN)
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    4, -- ID de oferta (ajustar - ejemplo: Programa de salud)
    1, -- Tipo: Ciudadano
    4, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-20 16:00:00',
    1, -- Estado: En Revisión
    'Postulación reciente, pendiente de validación de documentos - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_4 = LAST_INSERT_ID();

-- Requerimientos para la postulación 4 (pendientes de validar)
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Carnet de salud
(@postulacion_4, 10, NULL, 'postulaciones/documentos/carnet_ciudadano4_2025.pdf', 'Documento en revisión', NULL, NULL, NULL, NOW(), NOW()),
-- Requerimiento: Certificado de discapacidad
(@postulacion_4, 11, NULL, 'postulaciones/documentos/discapacidad_ciudadano4_2025.pdf', 'Documento en revisión', NULL, NULL, NULL, NOW(), NOW()),
-- Requerimiento: Sisben
(@postulacion_4, 12, NULL, 'postulaciones/documentos/sisben_ciudadano4_2025.pdf', 'Documento en revisión', NULL, NULL, NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 5: Comunidad a oferta comunitaria (ACEPTADA)
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    5, -- ID de oferta (ajustar - ejemplo: Proyecto comunitario)
    2, -- Tipo: Comunidad
    NULL,
    1, -- ID de la comunidad (ajustar según tu BD)
    '2025-01-12 13:30:00',
    3, -- Estado: Aceptado
    'Proyecto aprobado para mejoramiento de infraestructura comunitaria - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_5 = LAST_INSERT_ID();

-- Requerimientos para la postulación 5 (comunidad)
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Acta de constitución de la comunidad
(@postulacion_5, 13, 1, 'postulaciones/documentos/acta_comunidad1_2025.pdf', 'Acta válida y vigente', 1, '2025-01-13 10:00:00', NULL, NOW(), NOW()),
-- Requerimiento: Listado de miembros
(@postulacion_5, 14, 1, 'postulaciones/documentos/miembros_comunidad1_2025.pdf', 'Listado completo verificado', 1, '2025-01-13 10:30:00', NULL, NOW(), NOW()),
-- Requerimiento: Proyecto comunitario
(@postulacion_5, 15, 1, 'postulaciones/documentos/proyecto_comunidad1_2025.pdf', 'Proyecto bien estructurado', 1, '2025-01-13 11:00:00', NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 6: Ciudadano mayor de edad a programa social
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    6, -- ID de oferta (ajustar - ejemplo: Programa para adultos mayores)
    1, -- Tipo: Ciudadano
    5, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-18 09:15:00',
    1, -- Estado: En Revisión
    'Adulto mayor postulando a programa de asistencia social - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_6 = LAST_INSERT_ID();

-- Requerimientos para la postulación 6
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Documento de identidad
(@postulacion_6, 1, NULL, 'postulaciones/documentos/cedula_ciudadano5_2025.pdf', 'En proceso de verificación', NULL, NULL, NULL, NOW(), NOW()),
-- Requerimiento: Certificado de pensión
(@postulacion_6, 16, NULL, 'postulaciones/documentos/pension_ciudadano5_2025.pdf', 'Documento cargado', NULL, NULL, NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 7: Ciudadano joven a programa de emprendimiento
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    7, -- ID de oferta (ajustar - ejemplo: Fondo de emprendimiento)
    1, -- Tipo: Ciudadano
    6, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-22 14:45:00',
    3, -- Estado: Aceptado
    'Proyecto de emprendimiento aprobado - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_7 = LAST_INSERT_ID();

-- Requerimientos para la postulación 7
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
-- Requerimiento: Plan de negocio
(@postulacion_7, 17, 1, 'postulaciones/documentos/plan_negocio_ciudadano6_2025.pdf', 'Plan de negocio innovador y viable', 1, '2025-01-23 10:00:00', NULL, NOW(), NOW()),
-- Requerimiento: Cámara de comercio
(@postulacion_7, 18, 1, 'postulaciones/documentos/camara_comercio_ciudadano6_2025.pdf', 'Empresa legalmente constituida', 1, '2025-01-23 10:30:00', NULL, NOW(), NOW()),
-- Requerimiento: Estados financieros
(@postulacion_7, 19, 1, 'postulaciones/documentos/financiero_ciudadano6_2025.pdf', 'Estados financieros en orden', 1, '2025-01-23 11:00:00', NULL, NOW(), NOW());

-- =====================================================
-- POSTULACIÓN 8: Ciudadano cancelada por el usuario
-- =====================================================
INSERT INTO gup_o_postulacion_ofertas (
    id_oferta,
    id_tipo_postulante,
    id_ciudadano,
    id_comunidad,
    fecha_postulacion,
    id_estado,
    observaciones,
    created_at,
    updated_at
) VALUES (
    8, -- ID de oferta (ajustar)
    1, -- Tipo: Ciudadano
    7, -- ID del ciudadano (ajustar según tu BD)
    NULL,
    '2025-01-08 10:00:00',
    4, -- Estado: Cancelado por el usuario
    'Usuario decidió cancelar su postulación - EJEMPLO',
    NOW(),
    NOW()
);

SET @postulacion_8 = LAST_INSERT_ID();

-- Requerimientos para la postulación 8 (cancelada)
INSERT INTO gup_o_postulacion_requerimientos (
    id_postulacion,
    id_requerimiento,
    cumple,
    archivo_adjunto,
    observaciones,
    verificado_por,
    fecha_verificacion,
    motivo_rechazo,
    created_at,
    updated_at
) VALUES
(@postulacion_8, 1, NULL, NULL, 'Postulación cancelada antes de completar documentación', NULL, NULL, 'Postulación cancelada por el usuario', NOW(), NOW());

-- =====================================================
-- FIN DEL SCRIPT
-- =====================================================

-- Verificación de inserciones
SELECT 
    'POSTULACIONES INSERTADAS' as resultado,
    COUNT(*) as total
FROM gup_o_postulacion_ofertas
WHERE observaciones LIKE '%EJEMPLO%';

SELECT 
    'REQUERIMIENTOS INSERTADOS' as resultado,
    COUNT(*) as total
FROM gup_o_postulacion_requerimientos
WHERE id_postulacion IN (
    SELECT id FROM gup_o_postulacion_ofertas WHERE observaciones LIKE '%EJEMPLO%'
);

-- Consulta para ver el resumen de las postulaciones de ejemplo
SELECT 
    po.id,
    po.id_oferta,
    CASE 
        WHEN po.id_tipo_postulante = 1 THEN CONCAT(c.nombre1, ' ', c.apellido1)
        WHEN po.id_tipo_postulante = 2 THEN com.nombre
        ELSE 'Sin definir'
    END as postulante,
    po.fecha_postulacion,
    CASE po.id_estado
        WHEN 1 THEN 'En Revisión'
        WHEN 2 THEN 'Rechazado'
        WHEN 3 THEN 'Aceptado'
        WHEN 4 THEN 'Cancelado'
        ELSE 'Desconocido'
    END as estado,
    (SELECT COUNT(*) FROM gup_o_postulacion_requerimientos WHERE id_postulacion = po.id) as total_requerimientos,
    (SELECT COUNT(*) FROM gup_o_postulacion_requerimientos WHERE id_postulacion = po.id AND cumple = 1) as requerimientos_cumplidos,
    po.observaciones
FROM gup_o_postulacion_ofertas po
LEFT JOIN gup_ciudadanos c ON po.id_ciudadano = c.id
LEFT JOIN gup_comunidades com ON po.id_comunidad = com.id
WHERE po.observaciones LIKE '%EJEMPLO%'
ORDER BY po.fecha_postulacion DESC;

-- =====================================================
-- NOTAS IMPORTANTES PARA USAR ESTE SCRIPT:
-- =====================================================
-- 
-- 1. AJUSTAR IDs: Debes reemplazar los IDs de ofertas (id_oferta), 
--    ciudadanos (id_ciudadano), comunidades (id_comunidad) y 
--    requerimientos (id_requerimiento) según los datos reales de tu BD.
--
-- 2. VERIFICAR ESTADOS: Los estados usados son:
--    - id_estado: 1=En Revisión, 2=Rechazado, 3=Aceptado, 4=Cancelado
--    Verifica que estos IDs coincidan con tu tabla de estados.
--
-- 3. ARCHIVOS ADJUNTOS: Los paths de archivos son ejemplos. 
--    En producción, estos archivos deben existir en el sistema de archivos
--    en la ruta storage/app/public/postulaciones/documentos/
--
-- 4. REQUERIMIENTOS: Los id_requerimiento deben corresponder a los
--    requerimientos reales configurados para cada oferta en la tabla
--    gup_o_oferta_requerimientos.
--
-- 5. VALIDACIÓN AUTOMÁTICA: El campo 'cumple' puede ser:
--    - NULL: No verificado / pendiente
--    - 0: No cumple
--    - 1: Cumple
--
-- 6. Para obtener los IDs reales de tu base de datos, ejecuta:
--
--    SELECT id, nombre FROM gup_o_ofertas WHERE id_estado = 3 LIMIT 10;
--    SELECT id, nombre1, apellido1 FROM gup_ciudadanos LIMIT 10;
--    SELECT id, nombre FROM gup_comunidades LIMIT 5;
--    SELECT id, nombre FROM gup_o_tipo_requerimiento;
--
-- =====================================================
