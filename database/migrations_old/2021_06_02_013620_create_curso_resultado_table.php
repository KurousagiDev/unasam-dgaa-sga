<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCursoResultadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.curso_resultado', function (Blueprint $table) {
            $table->integer('resultado_id');
            $table->integer('curso_id');
            $table->foreign('resultado_id')->references('id')->on('calidad.resultados');
            $table->primary(['resultado_id', 'curso_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.curso_resultado');
    }
}
