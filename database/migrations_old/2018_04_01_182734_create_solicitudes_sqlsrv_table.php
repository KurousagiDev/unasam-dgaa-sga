<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSolicitudesSqlsrvTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::drop('solicitudes');

        Schema::connection('sqlsrv')->create('certificados.solicitudes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('solicitante_id');
            $table->string('solicitante_type');
            $table->string('semestre');
            $table->float('monto');
            $table->integer('cantidad')->unsigned();
            $table->timestamp('fecha')->useCurrent();
            $table->integer('estado');
            $table->integer('tipo_id')->unsigned();
            $table->integer('excepcionalidad_id')->unsigned();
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
        Schema::connection('sqlsrv')->drop('certificados.solicitudes');

        Schema::create('solicitudes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->string('semestre');
            $table->float('monto');
            $table->integer('cantidad')->unsigned();
            $table->datetime('fecha');
            $table->integer('estado');
            //$table->integer('tipo')->unsigned();
            $table->timestamps();
        });
    }
}
