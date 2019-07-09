<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEncuestaPreguntasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.encuestas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo');
            $table->string('nombre');
            $table->timestamps();
        });
        Schema::connection('sqlsrv')->create('tutoria.preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('numero_orden');
            $table->string('nombre');
            $table->timestamps();
        });
        Schema::connection('sqlsrv')->create('tutoria.valoraciones', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->integer('puntaje');
            $table->timestamps();
        });
        Schema::connection('sqlsrv')->create('tutoria.encuesta_pregunta', function (Blueprint $table) {
            $table->integer('encuesta_id');
            $table->integer('pregunta_id');
            $table->foreign('encuesta_id')->references('id')->on('tutoria.encuestas');
            $table->foreign('pregunta_id')->references('id')->on('tutoria.preguntas');
        });
        Schema::connection('sqlsrv')->create('tutoria.pregunta_valoracion', function (Blueprint $table) {
            $table->integer('pregunta_id');
            $table->integer('valoracion_id');
            $table->foreign('pregunta_id')->references('id')->on('tutoria.preguntas');
            $table->foreign('valoracion_id')->references('id')->on('tutoria.valoraciones');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.pregunta_valoracion');
        Schema::connection('sqlsrv')->drop('tutoria.encuesta_pregunta');
        Schema::connection('sqlsrv')->drop('tutoria.valoraciones');
        Schema::connection('sqlsrv')->drop('tutoria.preguntas');
        Schema::connection('sqlsrv')->drop('tutoria.encuestas');
    }
}
