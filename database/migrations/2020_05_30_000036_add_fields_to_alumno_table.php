<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsToAlumnoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.actualizaciones_datos', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('distrito_id');
            $table->string('cacerio')->nullable();
            $table->string('direccion')->nullable();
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
        Schema::connection('sqlsrv')->drop('evaluaciones.actualizaciones_datos');
    }
}
