-- Script para poblar datos de población objetivo para ofertas
-- Sistema de Gestión Poblacional

-- Crear tabla si no existe
CREATE TABLE IF NOT EXISTS `gup_o_poblacion_objetivo` (
  `id` int NOT NULL AUTO_INCREMENT,
  `name` varchar(100) COLLATE utf8mb4_unicode_ci NOT NULL,
  `descripcion` text COLLATE utf8mb4_unicode_ci,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertar datos de población objetivo
INSERT INTO `gup_o_poblacion_objetivo` (`id`, `name`, `descripcion`) VALUES
(1, 'Adultos Mayores', 'Personas de 60 años en adelante que requieren atención y servicios especializados'),
(2, 'Primera Infancia', 'Niños y niñas entre 0 y 5 años en situación de vulnerabilidad'),
(3, 'Madres Cabeza de Familia', 'Mujeres que son el principal sustento económico de su hogar'),
(4, 'Población en Situación de Discapacidad', 'Personas con discapacidad física, sensorial, cognitiva o psicosocial'),
(5, 'Víctimas del Conflicto Armado', 'Población afectada por el conflicto armado interno'),
(6, 'Población LGBTI', 'Personas lesbianas, gays, bisexuales, transgénero e intersexuales'),
(7, 'Comunidades Étnicas', 'Comunidades afrodescendientes, indígenas, rom y raizales'),
(8, 'Jóvenes en Riesgo', 'Población joven entre 14 y 28 años en situación de vulnerabilidad'),
(9, 'Mujeres Gestantes', 'Mujeres en estado de embarazo que requieren atención integral'),
(10, 'Población en Condición de Calle', 'Personas que habitan en espacios públicos de manera permanente'),
(11, 'Familias en Extrema Pobreza', 'Hogares con ingresos inferiores a la línea de indigencia'),
(12, 'Población Rural', 'Habitantes de áreas rurales y veredas del municipio'),
(13, 'Migrantes y Refugiados', 'Población migrante venezolana y de otros países'),
(14, 'Trabajadores Informales', 'Personas que desarrollan actividades económicas informales'),
(15, 'Población Reclusa', 'Personas privadas de la libertad y sus familias'),
(16, 'Estudiantes de Bajos Recursos', 'Población estudiantil en situación de vulnerabilidad económica'),
(17, 'Microempresarios', 'Pequeños empresarios y emprendedores locales'),
(18, 'Población General', 'Ciudadanos en general sin restricciones específicas'),
(19, 'Artistas y Gestores Culturales', 'Población dedicada a actividades artísticas y culturales'),
(20, 'Deportistas', 'Población dedicada a actividades deportivas y recreativas');

-- Verificar inserción
SELECT COUNT(*) as 'Total poblaciones objetivo' FROM `gup_o_poblacion_objetivo`;