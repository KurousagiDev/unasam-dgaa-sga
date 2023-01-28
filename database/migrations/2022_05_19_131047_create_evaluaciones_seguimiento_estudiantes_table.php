<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvaluacionesSeguimientoEstudiantesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.seguimiento_estudiantes', function (Blueprint $table) {
            $table->increments('id');
            
            $table->string('encuestado_id');
            $table->string('encuestado_type');
            $table->string('descripcion_docentes');
            $table->string('relacion_companieros');
            $table->boolean('futbol')->default(false);
            $table->boolean('voley')->default(false);
            $table->boolean('caminatas')->default(false);
            $table->boolean('deportes_extremos')->default(false);
            $table->boolean('baile')->default(false);
            $table->boolean('gimnasio')->default(false);
            $table->boolean('ajedrez')->default(false);
            $table->string('actividad_recreativa');
            $table->string('horas_aprendizaje');
            $table->boolean('carrera_ideal')->default(false);
            $table->string('financia_gastos');
            $table->boolean('trabaja')->default(false);
            $table->boolean('vive_solo')->default(false);
            $table->string('salud_emocional');
            $table->string('dificultad_emocional');
            $table->boolean('problemas_familiares')->default(false);
            $table->boolean('problemas_economicos')->default(false);
            $table->boolean('deficit_aprendizaje')->default(false);
            $table->boolean('desempenio_docente')->default(false);
            $table->boolean('falta_vocacion')->default(false);
            $table->string('tiene_estres');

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
        Schema::connection('sqlsrv')->drop('evaluaciones.seguimiento_estudiantes');
    }
}
