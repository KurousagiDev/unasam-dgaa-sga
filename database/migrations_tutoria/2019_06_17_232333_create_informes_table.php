<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInformesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('tutoria.informes', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('tutorado_id');
            $table->string('otros', 500)->nullable();
            $table->string('recomendaciones', 500)->nullable();
            $table->timestamps();
            $table->foreign('tutorado_id')->references('id')->on('tutoria.tutorados');
        });

        Schema::connection('sqlsrv')->create('tutoria.informe_dificultad', function (Blueprint $table) {
            $table->integer('informe_id');
            $table->integer('dificultad_id');
            $table->foreign('informe_id')->references('id')->on('tutoria.informes');
            $table->foreign('dificultad_id')->references('id')->on('tutoria.dificultades');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('tutoria.informe_dificultad');
        Schema::connection('sqlsrv')->drop('tutoria.informes');
    }
}
