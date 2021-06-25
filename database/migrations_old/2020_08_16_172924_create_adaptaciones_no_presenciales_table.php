<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdaptacionesNoPresencialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.adaptaciones_no_presenciales', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_id');
            $table->boolean('laboratorio')->default(false);
            $table->boolean('taller')->default(false);
            $table->boolean('centro_computo')->default(false);
            $table->boolean('sistemas_tic')->default(false);
            $table->boolean('no_sistemas_tic')->default(false);
            $table->boolean('trabajo_campo')->default(false);
            $table->boolean('virtualizable')->default(false);
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('curso_id')->references('id')->on('Curso');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('sga.adaptaciones_no_presenciales');
    }
}
