<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateConfiguracionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.configuraciones', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->integer('encuesta_satisfaccion_id');
            $table->boolean('activo')->default(false);
            $table->timestamps();
            $table->foreign('encuesta_satisfaccion_id')->references('id')->on('tutoria.encuestas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.configuraciones');
    }
}
