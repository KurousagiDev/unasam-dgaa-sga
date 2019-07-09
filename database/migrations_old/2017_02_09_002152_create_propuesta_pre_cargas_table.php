<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePropuestaPreCargasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('propuesta_pre_cargas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('semestre');
            $table->string('trabajador_id');
            $table->integer('escuela_id');
            $table->string('curso');
            $table->string('curricula');
            $table->string('teoria');
            $table->string('practica');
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
        Schema::drop('propuesta_pre_cargas');
    }
}
