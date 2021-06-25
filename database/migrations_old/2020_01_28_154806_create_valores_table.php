<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateValoresTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.valores', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('periodo_id');
            $table->integer('variable_id');
            $table->float('valor');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('periodo_id')->references('id')->on('calidad.periodos');
            $table->foreign('variable_id')->references('id')->on('calidad.variables');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.indicadores');
    }
}
