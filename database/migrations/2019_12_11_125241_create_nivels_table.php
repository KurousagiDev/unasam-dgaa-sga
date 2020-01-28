<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNivelsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.niveles_competencias', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_programado_id');
            $table->integer('capacidad_id');
            $table->string('nombre');
            $table->integer('desde');
            $table->integer('hasta');
            $table->string('color');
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
        Schema::connection('sqlsrv')->drop('sga.niveles_competencias');
    }
}
