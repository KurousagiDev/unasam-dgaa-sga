-- =============================================================================
-- Script manual MySQL: firmantes de certificados (nombres y cargos)
-- Aplicar en la BD MySQL del SGA. Valores iniciales = los hardcodeados actuales.
-- =============================================================================

CREATE TABLE IF NOT EXISTS `certificado_firmantes` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `clave` varchar(20) NOT NULL,
  `etiqueta` varchar(100) NOT NULL,
  `nombre` varchar(150) NOT NULL,
  `cargo` varchar(255) NOT NULL,
  `orden` tinyint(3) unsigned NOT NULL DEFAULT 1,
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `certificado_firmantes_clave_unique` (`clave`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `certificado_firmantes` (`clave`, `etiqueta`, `nombre`, `cargo`, `orden`, `created_at`, `updated_at`)
SELECT * FROM (
  SELECT 'dgaa' AS `clave`,
         'Dirección General de Asuntos Académicos' AS `etiqueta`,
         'Mag. Walter Junior Medina López' AS `nombre`,
         'Director de la Dirección General de Asuntos Académicos' AS `cargo`,
         1 AS `orden`,
         NOW() AS `created_at`,
         NOW() AS `updated_at`
  UNION ALL
  SELECT 'drca',
         'Registro y Certificación Académica',
         'Mag. Victoria Miriam Garro Condezo',
         'Directora de Registro y Certificación Académica',
         2,
         NOW(),
         NOW()
  UNION ALL
  SELECT 'sg',
         'Secretaría General',
         'Mag. Yosselyn Angélica Flores Montalvo',
         'Secretaria General de la UNASAM',
         3,
         NOW(),
         NOW()
) AS seed
WHERE NOT EXISTS (SELECT 1 FROM `certificado_firmantes` LIMIT 1);
