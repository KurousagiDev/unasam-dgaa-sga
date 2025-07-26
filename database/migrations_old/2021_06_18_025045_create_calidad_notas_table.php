<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalidadNotasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.notas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('criterio_id');
            $table->integer('alumno_id');
            $table->integer('escala_id');
            $table->integer('valor');
            $table->timestamps();
            $table->foreign('criterio_id')->references('id')->on('calidad.criterios');
            $table->foreign('escala_id')->references('id')->on('calidad.escalas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.notas');
    }
}
