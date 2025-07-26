<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateValidacionesCursoSemestreTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.validaciones_curso_semestre', function (Blueprint $table) {
            $table->increments('id');
            $table->string('semestre_id');
            $table->integer('escuela_id');
            $table->string('usuario_id');
            $table->string('usuario_type');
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
        Schema::connection('sqlsrv')->drop('sga.validaciones_curso_semestre');
    }
}
