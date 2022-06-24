<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSeguimientoIngresantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.seguimiento_ingresantes', function (Blueprint $table) {
            $table->increments('id');
            
            $table->string('encuestado_id');
            $table->string('encuestado_type');

            // Pregunta 1
            $table->integer('trabaja');
            // Pregunta 2
            $table->boolean('recibe_pago')->default(false);
            $table->boolean('empleo_formal')->default(false);
            $table->integer('horas_trabajo_semana');
            // Pregunta 3
            $table->boolean('tiene_personas_cargo')->default(false);
            // Pregunta 4
            $table->integer('hijos')->default(0);
            $table->integer('padres')->default(0);
            $table->integer('abuelos')->default(0);
            $table->integer('hermanos')->default(0);
            $table->integer('otros')->default(0);
            // Pregunta 5
            $table->boolean('carrera_ideal')->default(false);
            // Pregunta 6
            $table->string('motivos_carrera')->nullable();
            // Pregunta 7
            $table->string('motivos_universidad')->nullable();
            // Pregunta 8
            $table->string('aspectos_apoyo')->nullable();
            // Pregunta 9
            $table->string('responsable');
            $table->string('emprendedor');
            $table->string('lider');
            $table->string('analitico');
            $table->string('cooperante');
            $table->string('original');
            $table->string('adaptativo');
            $table->string('organizado');
            // Pregunta 10
            $table->string('metodos_adecuados_estudio');
            $table->string('expresion_oral');
            $table->string('expresion_escrita');
            $table->string('resolver_problemas');
            $table->string('facilidad_razonamiento');
            $table->string('manejo_emociones');
            // Pregunta 11
            $table->string('actitudes')->nullable();
            // Pregunta 12
            $table->integer('horas_trabajo_global');
            // Pregunta 13
            $table->string('lectura');
            $table->string('culturales');
            $table->string('deportivas');
            $table->string('medio_ambiente');
            $table->string('artisticas');
            // Pregunta 14
            $table->integer('actividades_ocio');
            // Pregunta 15
            $table->integer('actividve_futuroades_ocio');
            // Pregunta 16
            $table->integer('tiene_internet');
            // Pregunta 17
            $table->string('word');
            $table->string('excel');
            $table->string('power_point');
            $table->string('edicion_audio');
            $table->string('edicion_video');
            // Pregunta 18
            $table->integer('dispositivo_electronico');
            // Pregunta 19
            $table->string('moodle_sva');
            $table->string('microsoft_teams');
            // Pregunta 20
            $table->integer('financia_gastos');
            // Pregunta 21
            $table->integer('salud_emocional');
            // Pregunta 22
            $table->integer('dificultad_emocional');
            // Pregunta 23
            $table->integer('motivos_abandono');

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
        Schema::connection('sqlsrv')->drop('evaluaciones.seguimiento_ingresantes');
    }
}
