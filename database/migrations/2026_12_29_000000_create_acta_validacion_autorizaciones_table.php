<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateActaValidacionAutorizacionesTable extends Migration
{
    /**
     * Run the migrations.
     * Nota: no ejecutar automáticamente; usar database/scripts/acta_validacion_autorizaciones.sql
     *
     * @return void
     */
    public function up()
    {
        Schema::create('acta_validacion_autorizaciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('escuela_id')->index();
            $table->unsignedInteger('curso_programado_id')->index();
            $table->string('semestre', 20)->index();
            $table->unsignedInteger('user_id')->index();
            $table->text('justificacion');
            $table->timestamps();
            $table->softDeletes();

            $table->index(['curso_programado_id', 'semestre'], 'acta_val_aut_curso_semestre_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('acta_validacion_autorizaciones');
    }
}
