<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddForeignKeysToEvaluaciones extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('evaluaciones.preguntas', function (Blueprint $table) {
            $table->foreign('evaluacion_id','fk_evaluacion_pregunta')->references('id')->on('evaluaciones.evaluaciones');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.alternativas', function (Blueprint $table) {
            $table->foreign('pregunta_id','fk_pregunta_alternativa')->references('id')->on('evaluaciones.preguntas');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.respuestas', function (Blueprint $table) {
            $table->foreign('pregunta_id','fk_pregunta_respuesta')->references('id')->on('evaluaciones.preguntas');
            $table->foreign('alternativa_id','fk_alternativa_respuesta')->references('id')->on('evaluaciones.alternativas');
            $table->foreign('progreso_id','fk_progreso_respuesta')->references('id')->on('evaluaciones.progresos');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.progresos', function (Blueprint $table) {
            $table->foreign('evaluacion_id','fk_evaluacion_progreso')->references('id')->on('evaluaciones.evaluaciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('evaluaciones.preguntas', function (Blueprint $table) {
            $table->dropForeign('fk_evaluacion_pregunta');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.alternativas', function (Blueprint $table) {
            $table->dropForeign('fk_pregunta_alternativa');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.respuestas', function (Blueprint $table) {
            $table->dropForeign('fk_pregunta_respuesta');
            $table->dropForeign('fk_alternativa_respuesta');
            $table->dropForeign('fk_progreso_respuesta');
        });
        Schema::connection('sqlsrv')->table('evaluaciones.progresos', function (Blueprint $table) {
            $table->dropForeign('fk_evaluacion_progreso');
        });
    }
}
