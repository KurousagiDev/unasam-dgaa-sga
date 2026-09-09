<?php

use Illuminate\Database\Migrations\Migration;

/**
 * NO EJECUTAR vía artisan migrate.
 * Aplicar manualmente el SQL comentado tras revisar reglas de la BD.
 *
 * Equivalente SQL Server:
 *
 * -- UP
 * IF COL_LENGTH('asistencia.clases', 'validacion_inicio_at') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD validacion_inicio_at DATETIME NULL;
 * END
 *
 * IF COL_LENGTH('asistencia.clases', 'validacion_inicio_en_ventana') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD validacion_inicio_en_ventana BIT NULL;
 * END
 *
 * IF COL_LENGTH('asistencia.clases', 'usuario_validador_inicio_id') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD usuario_validador_inicio_id VARCHAR(50) NULL;
 * END
 *
 * IF COL_LENGTH('asistencia.clases', 'validacion_fin_at') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD validacion_fin_at DATETIME NULL;
 * END
 *
 * IF COL_LENGTH('asistencia.clases', 'validacion_fin_en_ventana') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD validacion_fin_en_ventana BIT NULL;
 * END
 *
 * IF COL_LENGTH('asistencia.clases', 'usuario_validador_fin_id') IS NULL
 * BEGIN
 *     ALTER TABLE asistencia.clases ADD usuario_validador_fin_id VARCHAR(50) NULL;
 * END
 *
 * -- DOWN
 * IF COL_LENGTH('asistencia.clases', 'validacion_inicio_at') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN validacion_inicio_at;
 * IF COL_LENGTH('asistencia.clases', 'validacion_inicio_en_ventana') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN validacion_inicio_en_ventana;
 * IF COL_LENGTH('asistencia.clases', 'usuario_validador_inicio_id') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN usuario_validador_inicio_id;
 * IF COL_LENGTH('asistencia.clases', 'validacion_fin_at') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN validacion_fin_at;
 * IF COL_LENGTH('asistencia.clases', 'validacion_fin_en_ventana') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN validacion_fin_en_ventana;
 * IF COL_LENGTH('asistencia.clases', 'usuario_validador_fin_id') IS NOT NULL
 *     ALTER TABLE asistencia.clases DROP COLUMN usuario_validador_fin_id;
 */
class AddDobleValidacionToAsistenciaClasesTable extends Migration
{
    /**
     * Intentionalmente vacío: no se ejecuta automáticamente.
     *
     * @return void
     */
    public function up()
    {
        //
    }

    /**
     * Intentionalmente vacío: no se ejecuta automáticamente.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
