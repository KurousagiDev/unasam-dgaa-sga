<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMatriculasTable extends Migration
{
    /**
     * Run the migrations.
     * Prematriculas -> Nombre cambiado
     * @return void
     */
    public function up()
    {
        Schema::create('matriculas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Alumno');
            $table->string('Escuela');
            $table->string('Semestre');
            $table->boolean('aviso');
            $table->timestamps();
        });
        Schema::create('detalle_matriculas', function (Blueprint $table) {
            $table->increments('id');
            $table->string('Alumno');
            $table->string('Semestre');
            $table->string('Curso');
            $table->string('Curricula');
            $table->string('Escuela');
            $table->string('Nombre');
            $table->string('NumeroCreditos');
            $table->string('TipoCurso');
            $table->string('veces');
            $table->string('seleccionado');
            $table->string('bloqueado');
            $table->string('Ciclo');
            $table->integer('valor');
            $table->enum('tipo', ['Pendiente', 'Actual']);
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
        Schema::drop('detalle_matriculas');
        Schema::drop('matriculas');
    }
}
