<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditHorariosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('audit.horarios', function (Blueprint $table) {
            $table->increments('id');
            $table->string('usuario_id');
            $table->string('usuario_type');
            $table->string('accion');
            $table->date('fecha');
            $table->integer('escuela_id');
            $table->string('semestre');
            $table->string('horario');
            $table->string('curso');
            $table->integer('seccion');
            $table->string('grupo');
            $table->string('ambiente_id');
            $table->string('tipo_hora');
            $table->string('docente_id');
            $table->string('otros_datos');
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
        Schema::connection('sqlsrv')->drop('audit.horarios');
    }
}
