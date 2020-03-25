<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIndicadoresCampusUsoDiarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('indicadores.campus_uso_diario', function (Blueprint $table) {
            $table->increments('id');
            $table->date('dia');
            $table->integer('alumnos');
            $table->integer('docentes');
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
        Schema::connection('sqlsrv')->drop('indicadores.campus_uso_diario');
    }
}
