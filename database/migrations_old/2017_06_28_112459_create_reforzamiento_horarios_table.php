<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateReforzamientoHorariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('reforzamiento_horarios', function (Blueprint $table) {
            $table->increments('id');
            $table->string('trabajador_id');
            $table->integer('horario_id');
            $table->string('curso');
            $table->string('aula');
            $table->string('color');
            $table->string('documento');
            $table->string('semestre');
            $table->string('batch');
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
        Schema::drop('reforzamiento_horarios');
    }
}
