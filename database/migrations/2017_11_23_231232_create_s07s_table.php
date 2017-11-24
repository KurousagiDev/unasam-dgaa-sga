<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateS07sTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('supervisiones.s07s', function (Blueprint $table) {
            $table->increments('id');
            $table->string('user_id');
            $table->string('user_type');
            $table->string('semestre');
            $table->integer('numero');
            $table->integer('semana_lectiva');
            $table->integer('integrados');
            $table->integer('dirigidos');
            $table->integer('asignaturas_supervisadas');
            $table->integer('asignaturas_programadas');
            $table->integer('semana_supervision');
            $table->date('fecha_inicio');
            $table->date('fecha_fin');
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
        Schema::connection('sqlsrv')->drop('supervisiones.s07s');
    }
}
