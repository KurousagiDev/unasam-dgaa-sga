<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEncuestFinAnioDocenteTable extends Migration
{/**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
    Schema::connection('sqlsrv')->create('evaluaciones.apreciacion_servicio_educativo_docentes_opciones', function (Blueprint $table) {
        $table->increments('id');
        $table->integer('grupo');
        $table->string('nombre', 1000);
        $table->timestamps();
        $table->softDeletes();
    });

    Schema::connection('sqlsrv')->create('evaluaciones.apreciacion_servicio_educativo_docentes', function (Blueprint $table) {
        $table->increments('id');
        $table->string('trabajador_id');
        $table->boolean('tiene_enfermedad')->default(false);//2
        $table->integer('evaluacion_respuesta_estudiantes')->default(0); //3

        /* 4 */
        $table->integer('acceso_internet')->default(0);
        $table->integer('conectividad')->default(0);
        $table->integer('retroalimentacion')->default(0);
        $table->integer('relaciones_interpersonales')->default(0);
        $table->integer('ansiedad_otros')->default(0);
        $table->integer('computadora_otros')->default(0);
        $table->integer('comunicacion')->default(0);
        $table->integer('concentracion')->default(0);
        $table->integer('logro_capacidades')->default(0);
        $table->integer('proceso_evaluacion')->default(0);
        /** FIN 4 */

        $table->integer('satisfaccion_modalidad_no_presencial')->default(0); //5
        $table->string('mejor_momento_retomar_clases'); // 6
        $table->string('principales_preocupaciones'); // 7
        $table->string('medidas_retorno'); // 8
        $table->integer('nivel_cumplimiento_protocolos')->default(0); // 9

        $table->string('comentarios', 2000)->nullable(); // 10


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
    Schema::connection('sqlsrv')->drop('evaluaciones.apreciacion_servicio_educativo_docentes_opciones');
    Schema::connection('sqlsrv')->drop('evaluaciones.apreciacion_servicio_educativo_docentes');
}
}
