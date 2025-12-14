-- Fix: Corregir constraint de clave foránea
-- La tabla real es gup_o_postulacion_ofertas (SINGULAR)

-- 1. Eliminar constraint incorrecta (que apunta a tabla plural)
ALTER TABLE `gup_o_postulacion_requerimientos`
  DROP FOREIGN KEY `fk_postulacion_req`;

-- 2. Agregar constraint correcta (apuntando a tabla singular)
ALTER TABLE `gup_o_postulacion_requerimientos`
  ADD CONSTRAINT `fk_postulacion_req` 
  FOREIGN KEY (`id_postulacion`) 
  REFERENCES `gup_o_postulacion_ofertas` (`id`) 
  ON DELETE CASCADE;

-- Verificar la estructura
SHOW CREATE TABLE `gup_o_postulacion_requerimientos`;
