<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCalidadIndicadoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.indicadores', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('proceso_id');
            $table->integer('orden')->default(1);
            $table->string('nombre');
            $table->string('objetivo')->nullable();
            $table->integer('minimo')->default(50);
            $table->integer('satisfactorio')->default(70);
            $table->integer('sobresaliente')->default(90);
            $table->string('vista')->nullable();
            $table->boolean('calculable')->default(false);
            $table->timestamps();
            $table->foreign('proceso_id')->references('id')->on('calidad.procesos');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.indicadores');
    }
}
