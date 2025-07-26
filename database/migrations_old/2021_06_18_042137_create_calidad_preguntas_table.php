<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalidadPreguntasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('criterio_id');
            $table->string('codigo');
            $table->string('nombre', 1000);
            $table->string('descripcion', 1000)->nullable();
            $table->timestamps();
            $table->foreign('criterio_id')->references('id')->on('calidad.criterios');
        });
        Schema::connection('sqlsrv')->create('calidad.valoraciones', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pregunta_id');
            $table->integer('alumno_id');
            $table->integer('valor');
            $table->timestamps();
            $table->foreign('pregunta_id')->references('id')->on('calidad.preguntas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.valoraciones');
        Schema::connection('sqlsrv')->drop('calidad.preguntas');
    }
}
