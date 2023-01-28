<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNotasCompetenciasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.notas_competencias', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('indicador_id');
            $table->integer('alumno_id');
            $table->float('valor');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('indicador_id')->references('id')->on('sga.indicadores_competencias');
            $table->foreign('alumno_id')->references('id')->on('Alumno');
           // $table->foreign('curso_programado_id')->references('CursoProgramado')->on('CursoProgramado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('sga.notas_competencias');
    }
}
