<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIndicadorsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.indicadores_competencias', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_programado_id');
            $table->integer('capacidad_id');
            $table->integer('numero');
            $table->string('nombre');
            $table->timestamps();
            $table->foreign('capacidad_id')->references('id')->on('plan_curricular.plan_capacidades');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('sga.indicadores_competencias');
    }
}
