<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateNecesidadCapacitacionsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.necesidades_capacitacion', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('conocimiento')->default(0);
            $table->integer('calidad')->default(0);
            $table->integer('motivacion')->default(0);
            $table->integer('orientacion')->default(0);
            $table->integer('establecimiento')->default(0);
            $table->integer('trabajo')->default(0);
            $table->integer('pensamiento')->default(0);
            $table->integer('personas')->default(0);
            $table->integer('decisiones')->default(0);
            $table->integer('responsabilidades')->default(0);
            $table->string('comentarios')->nullable();
            $table->string('usuario_id');
            $table->string('usuario_type');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('evaluaciones.necesidades_capacitacion_funciones', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('necesidad_id');
            $table->string('nombre');
            $table->foreign('necesidad_id')->references('id')->on('evaluaciones.necesidades_capacitacion');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('evaluaciones.necesidades_capacitacion_cursos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('necesidad_id');
            $table->string('nombre');
            $table->string('justificacion', 1000);
            $table->integer('prioridad')->default(1);
            $table->foreign('necesidad_id')->references('id')->on('evaluaciones.necesidades_capacitacion');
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
        Schema::connection('sqlsrv')->drop('evaluaciones.necesidades_capacitacion_cursos');
        Schema::connection('sqlsrv')->drop('evaluaciones.necesidades_capacitacion_funciones');
        Schema::connection('sqlsrv')->drop('evaluaciones.necesidades_capacitacion');
    }
}
