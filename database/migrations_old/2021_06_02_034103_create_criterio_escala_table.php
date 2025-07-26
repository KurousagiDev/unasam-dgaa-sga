<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCriterioEscalaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.criterio_escala', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('criterio_id');
            $table->integer('escala_id');
            $table->string('descripcion', 1000);
            $table->foreign('criterio_id')->references('id')->on('calidad.criterios');
            $table->foreign('escala_id')->references('id')->on('calidad.escalas');
            $table->unique(['criterio_id', 'escala_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.criterio_escala');
    }
}
