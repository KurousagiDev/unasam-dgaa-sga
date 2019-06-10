<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLaboratorioCursosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.curso_laboratorio', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_id')->unsigned();
            $table->integer('laboratorio_id')->unsigned();
            $table->foreign('laboratorio_id', 'fk_curso_laboratorio_laboratorio')->references('id')->on('sga.laboratorios');
            $table->foreign('curso_id', 'fk_curso_laboratorio_curso')->references('id')->on('dbo.Curso');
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
        Schema::connection('sqlsrv')->drop('sga.curso_laboratorio');
    }
}
