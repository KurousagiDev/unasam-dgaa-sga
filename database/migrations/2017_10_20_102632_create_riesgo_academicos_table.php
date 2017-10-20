<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRiesgoAcademicosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('riesgo_academicos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->boolean('riesgo_academico');
            $table->string('estado');
            $table->integer('cursos');
            $table->string('semestre_riesgo');
            $table->boolean('reconsiderado');
            $table->string('semestre_reincorporacion_planeada');
            $table->string('semestre_reincorporacion_ejecutada');
            $table->string('motivo_reincorporacion');
            $table->string('observacion');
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
        Schema::drop('riesgo_academicos');
    }
}
