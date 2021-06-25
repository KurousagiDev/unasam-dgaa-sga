<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateJustificacionesMatriculaEspecialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.justificaciones_matricula_especial', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->string('semestre');
            $table->text('justificacion');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('sga.justificaciones_matricula_especial');
    }
}
