-- =============================================================================
-- Script manual MySQL: fórmula habilitaciones (reapertura de notas vencidas)
-- NO ejecutar automáticamente. Aplicar en la BD MySQL del SGA cuando corresponda.
-- Habilitación por fórmula (formula_id).
-- =============================================================================

CREATE TABLE IF NOT EXISTS `formula_habilitaciones` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `escuela_id` int(10) unsigned NOT NULL,
  `curso_programado_id` int(10) unsigned NOT NULL,
  `formula_id` int(10) unsigned NOT NULL,
  `semestre` varchar(20) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `justificacion` text NOT NULL,
  `documento_path` varchar(255) DEFAULT NULL,
  `habilitado_desde` date NOT NULL,
  `habilitado_hasta` date NOT NULL,
  `formulas_afectadas` text DEFAULT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `formula_habilitaciones_escuela_id_index` (`escuela_id`),
  KEY `formula_habilitaciones_curso_programado_id_index` (`curso_programado_id`),
  KEY `formula_habilitaciones_formula_id_index` (`formula_id`),
  KEY `formula_habilitaciones_semestre_index` (`semestre`),
  KEY `formula_habilitaciones_user_id_index` (`user_id`),
  KEY `formula_hab_formula_semestre_idx` (`formula_id`, `semestre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Si la tabla ya existía sin formula_id (versión anterior por curso):
-- ALTER TABLE `formula_habilitaciones`
--   ADD COLUMN `formula_id` int(10) unsigned NULL AFTER `curso_programado_id`,
--   ADD KEY `formula_habilitaciones_formula_id_index` (`formula_id`),
--   ADD KEY `formula_hab_formula_semestre_idx` (`formula_id`, `semestre`);
-- Luego, si no hay filas útiles, o tras migrar datos:
-- ALTER TABLE `formula_habilitaciones` MODIFY `formula_id` int(10) unsigned NOT NULL;
