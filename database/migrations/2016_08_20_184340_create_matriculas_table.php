<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMatriculasTable extends Migration
{
    /**
     * Run the migrations.
     * Nueva tabla matriculas
     * @return void
     */
    public function up()
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno');
            $table->string('semestre');
            $table->datetime('fecha_creacion');
            $table->string('usuario_creacion');
            $table->string('usuario_modificacion')->nullable();
            $table->string('codigo');
            $table->float('monto_a_pagar')->nullable();
            $table->float('monto_pagado')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('matriculas');
    }
}
