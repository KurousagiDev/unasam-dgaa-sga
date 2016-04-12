<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTitulosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('docente_titulos', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('nivel', ['Maestría', 'Doctorado', 'PostDoctorado']);
            $table->boolean('estudios_concluidos');
            $table->boolean('graduado');
            $table->string('titulo');
            $table->string('mencion');
            $table->string('universidad_titulo');
            $table->string('pais_titulo')->default('Perú');
            $table->smallInteger('anio_graduacion');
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
        Schema::drop('docente_titulos');
    }
}
