<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAnalisisNoPresencialesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.analisis_no_presenciales', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_id');
            $table->boolean('accesibilidad')->default(false);
            $table->boolean('adaptabilidad')->default(false);
            $table->boolean('calidad')->default(false);
            $table->boolean('disponibilidad')->default(false);
            $table->boolean('seguimiento')->default(false);
            $table->boolean('pertinencia')->default(false);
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
        Schema::connection('sqlsrv')->drop('sga.analisis_no_presenciales');
    }
}
