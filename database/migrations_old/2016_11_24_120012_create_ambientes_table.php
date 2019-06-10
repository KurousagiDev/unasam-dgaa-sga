<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAmbientesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('ambientes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('piso')->unsigned();
            $table->string('tamanio');
            $table->float('largo');
            $table->float('ancho');
            $table->boolean('tiene_pc')->default(false);
            $table->boolean('tiene_ecran')->default(false);
            $table->boolean('tiene_proyector')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('ambientes');
    }
}
