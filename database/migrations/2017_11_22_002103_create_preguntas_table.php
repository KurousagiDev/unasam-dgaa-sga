<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreguntasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('evaluacion_id')->unsigned();
            $table->integer('numero')->unsigned();
            $table->text('descripcion');
            $table->float('valor', 8, 2);
            $table->integer('respuestas');
            $table->string('tipo')->default('multiple');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('evaluaciones.preguntas');
    }
}
