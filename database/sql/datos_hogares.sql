-- Script para insertar datos de ejemplo en las tablas de hogares
-- Ejecutar solo si las tablas están vacías

-- Verificar si ya existen tipos de miembros, si no, insertarlos
INSERT IGNORE INTO `gup_h_tipos_miembros` (`id`, `name`) VALUES
(1, 'Jefe de hogar'),
(2, 'Cónyuge o compañero(a)'),
(3, 'Hijo(a)'),
(4, 'Hijastro(a)'),
(5, 'Nieto(a)'),
(6, 'Padre o madre'),
(7, 'Suegro(a)'),
(8, 'Yerno o nuera'),
(9, 'Hermano(a)'),
(10, 'Otro pariente'),
(11, 'Otro no pariente'),
(12, 'Empleado(a) del hogar'),
(13, 'Pensionista'),
(14, 'Trabajador(a) doméstico(a) interno(a)'),
(15, 'Otro miembro');

-- Ejemplo de algunos hogares de prueba (solo si quieres datos de ejemplo)
-- Comentado para que no se ejecute automáticamente

/*
-- Hogar 1: Familia García
INSERT INTO `gup_h_hogares` (`id`, `id_cabeza_hogar`) VALUES (1, 1);
INSERT INTO `gup_h_miembros_hogar` (`id_ciudadano`, `id_hogar`, `id_tipo_miembro`) VALUES 
(2, 1, 2), -- Cónyuge
(3, 1, 3), -- Hijo
(4, 1, 3); -- Hija

-- Hogar 2: Familia López  
INSERT INTO `gup_h_hogares` (`id`, `id_cabeza_hogar`) VALUES (2, 5);
INSERT INTO `gup_h_miembros_hogar` (`id_ciudadano`, `id_hogar`, `id_tipo_miembro`) VALUES 
(6, 2, 2), -- Cónyuge
(7, 2, 5); -- Nieto
*/