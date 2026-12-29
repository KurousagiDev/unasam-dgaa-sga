-- =============================================================================
-- Script manual MySQL: autorización de validación de preacta por curso
-- NO ejecutar automáticamente. Aplicar en la BD MySQL del SGA cuando corresponda.
-- Permite que el docente valide una preacta aunque actas_validables esté en false.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `acta_validacion_autorizaciones` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `escuela_id` int(10) unsigned NOT NULL,
  `curso_programado_id` int(10) unsigned NOT NULL,
  `semestre` varchar(20) NOT NULL,
  `user_id` int(10) unsigned NOT NULL,
  `justificacion` text NOT NULL,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `acta_validacion_autorizaciones_escuela_id_index` (`escuela_id`),
  KEY `acta_validacion_autorizaciones_curso_programado_id_index` (`curso_programado_id`),
  KEY `acta_validacion_autorizaciones_semestre_index` (`semestre`),
  KEY `acta_validacion_autorizaciones_user_id_index` (`user_id`),
  KEY `acta_val_aut_curso_semestre_idx` (`curso_programado_id`, `semestre`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
