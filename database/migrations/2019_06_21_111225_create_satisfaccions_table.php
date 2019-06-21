<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSatisfaccionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.satisfacciones', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tutorado_id');
            $table->integer('encuesta_id');
            $table->timestamps();
            $table->foreign('tutorado_id')->references('id')->on('tutoria.tutorados');
            $table->foreign('encuesta_id')->references('id')->on('tutoria.encuestas');
        });

        Schema::connection('sqlsrv')->create('tutoria.satisfaccion_respuestas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('satisfaccion_id');
            $table->integer('pregunta_id');
            $table->integer('valoracion_id');
            $table->timestamps();
            $table->foreign('satisfaccion_id')->references('id')->on('tutoria.satisfacciones');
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
        Schema::connection('sqlsrv')->drop('tutoria.satisfaccion_respuestas');

        Schema::connection('sqlsrv')->drop('tutoria.satisfacciones');
    }
}
