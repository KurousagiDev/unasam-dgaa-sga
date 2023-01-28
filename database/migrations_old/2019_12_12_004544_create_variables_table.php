<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVariablesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.variables', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('indicador_id');
            $table->string('nombre');
            $table->boolean('numerador')->default(true);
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
        Schema::connection('sqlsrv')->drop('calidad.variables');
    }
}
