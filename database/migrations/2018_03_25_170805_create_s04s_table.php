<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateS04sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('supervisiones.s04s', function (Blueprint $table) {
            $table->increments('id');
            $table->datetime('fecha');
            $table->integer('semana');
            $table->string('semestre');
            $table->integer('numero_supervision');
            $table->integer('curso_programado_id');
            $table->string('curso_programado_type');
            $table->string('ambiente_id');
            $table->integer('escuela_id');
            $table->string('trabajador_id');
            $table->string('tipo_clases_programadas');
            $table->integer('asistentes')->default(0);
            $table->string('tema');
            $table->boolean('tema_correcto')->default(true);
            $table->boolean('docente_ubicado')->default(true);
            $table->boolean('tiene_licencia')->nullable();
            $table->boolean('horario_modificado')->default(false);
            $table->boolean('docente_suplantado')->default(false);
            $table->boolean('otra_ocurrencia')->default(false);
            $table->integer('clases_desarrolladas')->deafult(0);
            $table->integer('inasistencias_docente')->default(0);
            $table->integer('clases_suspendidas')->default(0);
            $table->integer('clases_recuperadas')->default(0);
            $table->text('observaciones')->nullable();
            $table->string('supervisor_id');
            $table->string('supervisor_type');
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
        Schema::connection('sqlsrv')->drop('supervisiones.s04s');
    }
}
