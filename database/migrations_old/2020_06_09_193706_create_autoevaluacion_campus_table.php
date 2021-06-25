<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAutoevaluacionCampusTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.autoevaluacion_campus_preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('numero');
            $table->string('nombre');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('evaluaciones.autoevaluaciones_campus', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pregunta_id');
            $table->foreign('pregunta_id')->references('id')->on('evaluaciones.autoevaluacion_campus_preguntas');
            $table->integer('valoracion')->default(0);
            $table->string('usuario_id');
            $table->string('usuario_type');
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
        Schema::connection('sqlsrv')->drop('evaluaciones.autoevaluaciones_campus');
        Schema::connection('sqlsrv')->drop('evaluaciones.autoevaluacion_campus_preguntas');
    }
}
