<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEntregaDatosMovilesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.entrega_datos_moviles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('departamento_id');
            $table->integer('provincia_id');
            $table->integer('distrito_id');
            $table->string('localidad')->nullable();
            $table->string('direccion')->nullable();
            $table->boolean('claro')->default(false);
            $table->boolean('movistar')->default(false);
            $table->boolean('bitel')->default(false);
            $table->boolean('entel')->default(false);
            $table->string('cobertura');
            $table->string('usuario_id');
            $table->string('usuario_type');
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
        Schema::connection('sqlsrv')->drop('evaluaciones.entrega_datos_moviles');
    }
}
