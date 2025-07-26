<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateIndicadoresCalidadLegajosEscuelaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('indicadores.legajos_ingresados_departamento', function (Blueprint $table) {
            $table->increments('id');
            $table->string('semestre_id');
            $table->integer('departamento_id');
            $table->integer('cantidad');
            $table->timestamps();
        });
        Schema::connection('sqlsrv')->create('indicadores.legajos_ingresados_facultad', function (Blueprint $table) {
            $table->increments('id');
            $table->string('semestre_id');
            $table->integer('facultad_id');
            $table->integer('cantidad');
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
        Schema::connection('sqlsrv')->drop('indicadores.legajos_ingresados_facultad');
        Schema::connection('sqlsrv')->drop('indicadores.legajos_ingresados_departamento');
    }
}
