<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTutoradosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.tutorados', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('alumno_id');
            $table->integer('tutor_id');
            $table->timestamps();
            $table->foreign('alumno_id')->references('id')->on('Alumno');
            $table->foreign('tutor_id')->references('id')->on('tutoria.tutores');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.tutorados');
    }
}
