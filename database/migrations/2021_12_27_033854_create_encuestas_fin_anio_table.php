<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEncuestasFinAnioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.apreciacion_servicio_educativo_alumnos_opciones', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('grupo');
            $table->string('nombre', 1000);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('evaluaciones.apreciacion_servicio_educativo_alumnos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->string('frecuencia_comunicacion_docente');
            $table->string('materiales_no_presenciales'); //3
            $table->string('dificultades'); //4
            $table->integer('satisfaccion_modalidad_no_presencial')->default(0); //5
            $table->string('modalidad_clases_preferida'); //6
            $table->string('mejor_momento_retomar_clases'); // 7
            $table->string('principales_preocupaciones'); // 8
            $table->string('medidas_retorno'); // 9

            $table->integer('nivel_cumplimiento_protocolos')->default(0); // 10


            $table->timestamps();
            $table->softDeletes();
        });

      /*  Schema::connection('sqlsrv')->create('evaluaciones.apreciacion_servicio_educativo_docentes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('docente_id');
            $table->boolean('tiene_enfermedad')->default(false);
            $table->integer('evaluacion_respuesta_estudiantes')->default(0);
            $table->integer('acceso_internet')->default(0);
            $table->integer('conectividad')->default(0);
            $table->integer('retroalimentacion')->default(0);
            $table->integer('relaciones_interpersonales')->default(0);
            $table->integer('ansiedad_otros')->default(0);
            $table->integer('computadora_otros')->default(0);
            $table->integer('computadora_otros')->default(0);
            $table->integer('comunicacion')->default(0);
            $table->integer('concentracion')->default(0);
            $table->integer('logro_capacidades')->default(0);
            $table->integer('proceso_evaluacion')->default(0);
            $table->integer('satisfaccion_modalidad_no_presencial')->default(0);

            $table->string('mejor_momento_retomar_clases')->nullable();

            $table->boolean('riesgo_contagio')->default(false);
            $table->boolean('ausencia_medidas_sanitarias')->default(false);
            $table->boolean('aglomeracion_transporte')->default(false);
            $table->boolean('dificultad_desarrollar_cursos_tecnologia')->default(false);
            $table->boolean('aglomeracion_laboratorios')->default(false);
            $table->boolean('dificultad_desarrollar_cursos_pedagogia')->default(false);

            $table->boolean('reduccion_alumnos')->default(false);
            $table->boolean('generacion_turnos')->default(false);
            $table->boolean('ingreso_clases')->default(false);
            $table->boolean('desinfeccion_periodica')->default(false);
            $table->boolean('responsabilidad_comunidad')->default(false);
            $table->boolean('distribucion_tareas')->default(false);
            $table->boolean('modalidad_semipresencial')->default(false);
            $table->boolean('monitoreo_condiciones')->default(false);
            $table->boolean('acondicionamiento_ambientes')->default(false);
            $table->boolean('recursos_tecnologicos')->default(false);

            $table->integer('confianza_cumplir_protocolos_seguridad')->default(0);

            $table->string('comentarios', 1000)->nullable();

            $table->timestamps();
        });*/
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('evaluaciones.apreciacion_servicio_educativo_alumnos_opciones');
        Schema::connection('sqlsrv')->drop('evaluaciones.apreciacion_servicio_educativo_alumnos');
    }
}
