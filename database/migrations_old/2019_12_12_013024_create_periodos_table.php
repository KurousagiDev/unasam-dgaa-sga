<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePeriodosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.periodos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('indicador_id');
            $table->integer('orden')->default(1);
            $table->string('nombre');
            $table->timestamps();
            $table->foreign('indicador_id')->references('id')->on('calidad.indicadores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.periodos');
    }
}
