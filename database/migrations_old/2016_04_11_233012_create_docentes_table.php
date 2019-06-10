<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDocentesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docentes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->string('nombres');
            $table->enum('estado_civil', ['Divorciado', 'Soltero', 'Casado', 'Viudo']);
            $table->string('dni', 8);
            $table->smallInteger('edad');
            $table->string('email');
            $table->string('telefono');
            $table->string('celular');
            $table->string('nacionalidad');
            $table->string('num_resolucion_ingreso');
            $table->date('fecha_resolucion_ingreso');
            $table->date('fecha_ingreso_unasam');
            $table->enum('dedicacion', ['Dedicación exclusiva', 'Tiempo completo', 'Tiempo parcial']);
            $table->enum('categoria', ['Auxiliar', 'Asociado', 'Principal']);
            $table->boolean('docencia_pregrado');
            $table->boolean('docencia_postgrado_maestria');
            $table->boolean('docencia_postgrado_doctorado');
            $table->string('bachiller');
            $table->string('titulo_profesional');
            $table->string('universidad_titulo');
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
        Schema::drop('docentes');
    }
}
