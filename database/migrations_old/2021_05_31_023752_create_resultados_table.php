<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateResultadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.resultados', function (Blueprint $table) {
            $table->increments('id');
            $table->string('codigo');
            $table->string('nombre');
            $table->string('descripcion', 1000);
            $table->integer('meta');
            $table->timestamps();
        });
        Schema::connection('sqlsrv')->create('calidad.escuela_resultado', function (Blueprint $table) {
            $table->integer('resultado_id');
            $table->integer('escuela_id');
            $table->foreign('resultado_id')->references('id')->on('calidad.resultados');
            $table->primary(['resultado_id', 'escuela_id']);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.escuela_resultado');
        Schema::connection('sqlsrv')->drop('calidad.resultados');
    }
}
