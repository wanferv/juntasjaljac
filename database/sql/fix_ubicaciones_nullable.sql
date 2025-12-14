-- =====================================================
-- SOLUCIÓN RÁPIDA: Hacer campos geográficos NULLABLE
-- Tabla: gup_o_ubicaciones_oferta
-- =====================================================

-- Hacer que los campos de ubicación geográfica sean opcionales
ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_departamento` INT(11) NULL COMMENT 'ID del departamento (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_cidudad` INT(11) NULL COMMENT 'ID de la ciudad (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_zona` INT(11) NULL COMMENT 'ID de la zona (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_comuna` INT(11) NULL COMMENT 'ID de la comuna (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_corregimiento` INT(11) NULL COMMENT 'ID del corregimiento (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_veredad` INT(11) NULL COMMENT 'ID de la vereda (opcional)';

ALTER TABLE `gup_o_ubicaciones_oferta` 
MODIFY COLUMN `id_barrio` INT(11) NULL COMMENT 'ID del barrio (opcional)';

-- Verificar los cambios
DESCRIBE `gup_o_ubicaciones_oferta`;
