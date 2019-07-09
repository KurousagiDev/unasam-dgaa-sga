<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateProgresosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.progresos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('evaluacion_id')->unsigned();
            $table->string('usuario_id');
            $table->string('usuario_type');
            $table->string('preguntas_pendientes');
            $table->string('preguntas_respondidas');
            $table->string('estado');
            $table->boolean('terminado');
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
        Schema::connection('sqlsrv')->drop('evaluaciones.progresos');
    }
}
