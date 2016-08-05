<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePreActasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('pre_actas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_programado_id')->unsigned();
            $table->boolean('completado');
            $table->boolean('aprobado_docente');
            $table->boolean('aprobado_autoridad');
            $table->boolean('mensaje_autoridad');
            $table->string('usuario_aprueba');
            $table->string('codigo');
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
        Schema::drop('pre_actas');
    }
}
