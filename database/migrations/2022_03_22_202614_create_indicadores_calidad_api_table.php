<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

class CreateIndicadoresCalidadApiTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('indicadores.calidad_api_grupos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->string('url');
            $table->string('abreviacion');
            $table->timestamps();
           // $table->softDeletes();
        });  
        Schema::connection('sqlsrv')->create('indicadores.calidad_api_requerimientos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('grupo_id');
            $table->integer('numero');
            $table->string('requerimiento');
            $table->boolean('implementado')->default(true);
            $table->string('entrada');
            $table->string('salida');
            $table->string('url');
            $table->timestamps();
            $table->foreign('grupo_id')->references('id')->on('indicadores.calidad_api_grupos');
         //   $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('indicadores.calidad_api_requerimientos');
        Schema::connection('sqlsrv')->drop('indicadores.calidad_api_grupos');
    }
}
