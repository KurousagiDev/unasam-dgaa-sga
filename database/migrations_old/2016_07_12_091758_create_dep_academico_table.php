<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDepAcademicoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departamentos_academicos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->integer('facultad_id');
            $table->boolean('activo');
            $table->timestamps();
        });

        foreach (\App\DepartamentoAcademicoSQL::all() as $departamento) {
            \App\DepartamentoAcademico::create([
                'id' => $departamento->DepartamentoAcademico,
                'nombre' => $departamento->Descripcion,
                'facultad_id' => $departamento->Facultad,
                'activo' => $departamento->Activo
            ]);
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('departamentos_academicos');
    }
}
