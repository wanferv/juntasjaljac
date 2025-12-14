-- =====================================================
-- SCRIPT DE INSERCIÓN DE 20 POSTULACIONES APROBADAS
-- Basado en datos reales de ciudadanos y ofertas
-- =====================================================

USE grupos_poblacionales;

-- =====================================================
-- POSTULACIONES APROBADAS (Estado 3 = Aceptado)
-- =====================================================

-- POSTULACIÓN 1: ALEXANDER GAMBOA a Alfabetización Digital
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (3, 1, 1, NULL, '2025-01-10 08:30:00', 3, 'Postulación aprobada - Cumple todos los requisitos', NOW(), NOW());

-- POSTULACIÓN 2: VIRGINIA VALVERDE a Formación en Gastronomía
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (5, 1, 2, NULL, '2025-01-12 10:15:00', 3, 'Aprobada - Excelente perfil para el programa', NOW(), NOW());

-- POSTULACIÓN 3: RUTH PATIÑO a Subsidio de Mejoramiento de Vivienda
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (7, 1, 3, NULL, '2025-01-15 09:45:00', 3, 'Aprobada - Vivienda cumple criterios de vulnerabilidad', NOW(), NOW());

-- POSTULACIÓN 4: pepito gomez a Programa de Reasentamiento
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (8, 1, 4, NULL, '2025-01-18 11:20:00', 3, 'Aprobada - Familia en zona de riesgo por deslizamiento', NOW(), NOW());

-- POSTULACIÓN 5: juliana2 alvarez a Escuelas Deportivas
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (9, 1, 5, NULL, '2025-01-20 14:00:00', 3, 'Aprobada - Hijos menores cumple rango de edad', NOW(), NOW());

-- POSTULACIÓN 6: laura sanchez a Comedores Comunitarios
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (11, 1, 6, NULL, '2025-01-22 08:15:00', 3, 'Aprobada - Familia clasificada en vulnerabilidad alta', NOW(), NOW());

-- POSTULACIÓN 7: JORGE SOTO a Huertas Urbanas
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (12, 1, 7, NULL, '2025-01-25 10:30:00', 3, 'Aprobada - Espacio adecuado para huerta familiar', NOW(), NOW());

-- POSTULACIÓN 8: MARTHA RODRIGUEZ a Atención Víctimas del Conflicto
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (13, 1, 8, NULL, '2025-01-28 09:00:00', 3, 'Aprobada - Registro en RUV validado exitosamente', NOW(), NOW());

-- POSTULACIÓN 9: SIMON MORALES a Programa de Inclusión Discapacidad
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (14, 1, 107, NULL, '2025-02-01 11:45:00', 3, 'Aprobada - Certificado de discapacidad vigente', NOW(), NOW());

-- POSTULACIÓN 10: VALERIA ROJAS a Guardianes Ambientales
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (15, 1, 108, NULL, '2025-02-03 13:20:00', 3, 'Aprobada - Perfil de liderazgo comunitario confirmado', NOW(), NOW());

-- POSTULACIÓN 11: ALEXANDER GAMBOA a Talleres de Arte y Cultura
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (16, 1, 1, NULL, '2025-02-05 15:00:00', 3, 'Aprobada - Interés en desarrollo artístico comunitario', NOW(), NOW());

-- POSTULACIÓN 12: VIRGINIA VALVERDE a prueba editaata (oferta 17)
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (17, 1, 2, NULL, '2025-02-08 08:45:00', 3, 'Aprobada - Documentación completa y verificada', NOW(), NOW());

-- POSTULACIÓN 13: RUTH PATIÑO a Programa de futbol joven
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (20, 1, 3, NULL, '2025-02-10 10:15:00', 3, 'Aprobada - Hijos en rango de edad para programa deportivo', NOW(), NOW());

-- POSTULACIÓN 14: pepito gomez a Comedores Comunitarios
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (11, 1, 4, NULL, '2025-02-12 12:30:00', 3, 'Aprobada - Sisben categoría A validado', NOW(), NOW());

-- POSTULACIÓN 15: juliana2 alvarez a Subsidio de Mejoramiento de Vivienda
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (7, 1, 5, NULL, '2025-02-15 14:00:00', 3, 'Aprobada - Vivienda requiere mejoras prioritarias', NOW(), NOW());

-- POSTULACIÓN 16: laura sanchez a Escuelas Deportivas
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (9, 1, 6, NULL, '2025-02-18 09:30:00', 3, 'Aprobada - Menores inscritos exitosamente', NOW(), NOW());

-- POSTULACIÓN 17: JORGE SOTO a Atención Víctimas del Conflicto
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (13, 1, 7, NULL, '2025-02-20 11:00:00', 3, 'Aprobada - Proceso de reparación en curso', NOW(), NOW());

-- POSTULACIÓN 18: MARTHA RODRIGUEZ a Guardianes Ambientales
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (15, 1, 8, NULL, '2025-02-22 13:45:00', 3, 'Aprobada - Compromiso ambiental demostrado', NOW(), NOW());

-- POSTULACIÓN 19: SIMON MORALES a Huertas Urbanas
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (12, 1, 107, NULL, '2025-02-25 15:20:00', 3, 'Aprobada - Terraza disponible para cultivo urbano', NOW(), NOW());

-- POSTULACIÓN 20: VALERIA ROJAS a Formación en Gastronomía
INSERT INTO gup_o_postulacion_ofertas (id_oferta, id_tipo_postulante, id_ciudadano, id_comunidad, fecha_postulacion, id_estado, observaciones, created_at, updated_at)
VALUES (5, 1, 108, NULL, '2025-02-28 08:00:00', 3, 'Aprobada - Interés en formación técnica certificada', NOW(), NOW());

-- =====================================================
-- VERIFICACIÓN DE INSERCIONES
-- =====================================================

SELECT 
    'TOTAL POSTULACIONES APROBADAS INSERTADAS' as Resultado,
    COUNT(*) as Total
FROM gup_o_postulacion_ofertas
WHERE id_estado = 3 
  AND observaciones LIKE '%Aprobada%'
  AND created_at >= CURDATE();

-- =====================================================
-- RESUMEN DETALLADO DE LAS POSTULACIONES
-- =====================================================

SELECT 
    po.id AS ID_Postulacion,
    CONCAT(c.`1er_nombre`, ' ', c.`1er_apellido`) AS Ciudadano,
    c.numero_identificacion AS Documento,
    o.nombre_servicio AS Oferta,
    po.fecha_postulacion AS Fecha_Postulacion,
    CASE po.id_estado
        WHEN 1 THEN 'En Revisión'
        WHEN 2 THEN 'Rechazado'
        WHEN 3 THEN 'Aceptado'
        WHEN 4 THEN 'Cancelado'
        ELSE 'Desconocido'
    END AS Estado,
    po.observaciones AS Observaciones
FROM gup_o_postulacion_ofertas po
INNER JOIN gup_ciudadanos c ON po.id_ciudadano = c.id
INNER JOIN gup_o_ofertas o ON po.id_oferta = o.id
WHERE po.id_estado = 3 
  AND po.observaciones LIKE '%Aprobada%'
  AND po.created_at >= CURDATE()
ORDER BY po.fecha_postulacion ASC;

-- =====================================================
-- ESTADÍSTICAS POR OFERTA
-- =====================================================

SELECT 
    o.id AS ID_Oferta,
    o.nombre_servicio AS Oferta,
    o.cupos AS Cupos_Totales,
    COUNT(po.id) AS Postulaciones_Aprobadas,
    (o.cupos - COUNT(po.id)) AS Cupos_Disponibles
FROM gup_o_ofertas o
LEFT JOIN gup_o_postulacion_ofertas po ON o.id = po.id_oferta AND po.id_estado = 3
WHERE o.id_estado = 3
GROUP BY o.id, o.nombre_servicio, o.cupos
HAVING COUNT(po.id) > 0
ORDER BY Postulaciones_Aprobadas DESC;

-- =====================================================
-- NOTAS IMPORTANTES:
-- =====================================================
-- 
-- 1. Todas las postulaciones están en estado APROBADO (id_estado = 3)
-- 2. Los ciudadanos son reales según los datos proporcionados
-- 3. Las ofertas son activas (id_estado = 3) según el listado
-- 4. Las fechas de postulación están distribuidas entre enero y febrero 2025
-- 5. Cada ciudadano puede tener múltiples postulaciones a diferentes ofertas
-- 6. Las observaciones indican el motivo de aprobación
-- 
-- =====================================================
