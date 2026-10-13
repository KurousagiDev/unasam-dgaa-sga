<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFormulaHabilitacionesTable extends Migration
{
    /**
     * Run the migrations.
     * Nota: no ejecutar automáticamente; usar database/scripts/formula_habilitaciones.sql
     *
     * @return void
     */
    public function up()
    {
        Schema::create('formula_habilitaciones', function (Blueprint $table) {
            $table->increments('id');
            $table->unsignedInteger('escuela_id')->index();
            $table->unsignedInteger('curso_programado_id')->index();
            $table->string('semestre', 20)->index();
            $table->unsignedInteger('user_id')->index();
            $table->text('justificacion');
            $table->string('documento_path')->nullable();
            $table->date('habilitado_desde');
            $table->date('habilitado_hasta');
            $table->text('formulas_afectadas')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['curso_programado_id', 'semestre'], 'formula_hab_curso_semestre_idx');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('formula_habilitaciones');
    }
}
