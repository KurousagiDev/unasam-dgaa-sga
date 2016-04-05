<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSilabosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('silabos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('semestre', 6);
            $table->string('curso', 6);
            $table->string('curricula', 2);
            $table->string('nombre');
            $table->string('slug')->unique();
            $table->integer('escuela_id')->unsigned();
            $table->foreign('escuela_id')->references('id')->on('escuelas');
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
        Schema::drop('silabos');

    }
}
