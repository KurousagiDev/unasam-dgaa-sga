<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateTecnologiasDigitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.tecnologias_digitales', function (Blueprint $table) {
            $table->increments('id');
            $table->boolean('pc')->default(false);
            $table->boolean('laptop')->default(false);
            $table->boolean('internet')->default(false);
            $table->boolean('smartphone')->default(false);
            $table->integer('nivel')->default(1);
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
        Schema::connection('sqlsrv')->drop('evaluaciones.tecnologias_digitales');
    }
}
