<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTutoriaDepartamentoTutoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.tutores', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('trabajador_id');
            $table->string('semestre');
            $table->timestamps();
            $table->foreign('trabajador_id')->references('id')->on('Trabajador');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.tutores');
    }
}
