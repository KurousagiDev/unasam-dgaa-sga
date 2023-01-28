<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFichaSaludTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.fichas_salud', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('docente_id');
            $table->string('semestre');
            $table->tinyInteger('hipertension_arterial')->default(0);
            $table->tinyInteger('diabetes_mellitus')->default(0);
            $table->tinyInteger('ertc')->default(0);
            $table->string('enfermedad_inmunologica')->nullable();
            $table->tinyInteger('ertc')->default(0);
            $table->tinyInteger('gestante')->default(0);
            $table->tinyInteger('mayor_de_sesenta')->default(0);
            $table->string('otros')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('docente_id')->references('id')->on('Trabajador');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('sga.fichas_salud');
    }
}
