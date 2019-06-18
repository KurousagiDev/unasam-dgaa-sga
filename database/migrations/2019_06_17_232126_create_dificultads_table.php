<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDificultadsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.dificultades', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tutorado_id');
            $table->integer('numero_sesion');
            $table->string('problemas_academicos', 1000);
            $table->string('problemas_personales', 1000);
            $table->string('soluciones_academicos', 1000);
            $table->string('soluciones_personales', 1000);
            $table->string('observaciones_academicos', 1000);
            $table->string('observaciones_personales', 1000);
            $table->boolean('derivado_bienestar')->default(false);
            $table->boolean('derivado_director_escuela')->default(false);
            $table->timestamps();
            $table->foreign('tutorado_id')->references('id')->on('tutoria.tutorados');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.dificultades');
    }
}
