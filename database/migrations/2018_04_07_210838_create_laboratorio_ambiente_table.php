<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLaboratorioAmbienteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.ambiente_laboratorio', function (Blueprint $table) {
            $table->increments('id');
            $table->string('ambiente_id');
            $table->integer('laboratorio_id')->unsigned();
            $table->foreign('laboratorio_id', 'fk_ambiente_laboratorio_laboratorio')->references('id')->on('sga.laboratorios');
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
        Schema::connection('sqlsrv')->drop('sga.ambiente_laboratorio');
    }
}
