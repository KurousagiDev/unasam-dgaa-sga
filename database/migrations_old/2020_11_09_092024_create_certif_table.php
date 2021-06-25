<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCertifTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('certificados.certificados', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('alumno_id');
            $table->integer('numero');
            $table->integer('cursos');
            $table->string('tipo');
            $table->string('uuid');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('alumno_id')->references('id')->on('Alumno');
            // $table->foreign('curso_programado_id')->references('CursoProgramado')->on('CursoProgramado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('certificados.certificados');
    }
}
