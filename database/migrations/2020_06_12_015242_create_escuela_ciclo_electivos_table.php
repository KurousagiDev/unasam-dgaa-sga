<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEscuelaCicloElectivosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.escuela_ciclo_creditos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('escuela_id');
            $table->integer('ciclo_id');
            $table->integer('obligatorios');
            $table->integer('electivos');
            $table->integer('desde');
            $table->integer('hasta');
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
        Schema::connection('sqlsrv')->drop('sga.escuela_ciclo_creditos');
    }
}
