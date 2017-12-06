<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMatricula2sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.matriculas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->boolean('validado');
            $table->string('validador_id');
            $table->string('validador_type');
            $table->dateTime('fecha_validacion');
            $table->boolean('verificado');
            $table->string('verificador_id');
            $table->string('verificador_type');
            $table->dateTime('fecha_verificacion');
            $table->string('semestre');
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
        Schema::connection('sqlsrv')->drop('sga.matriculas');
    }
}
