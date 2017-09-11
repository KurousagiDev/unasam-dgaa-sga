<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsToResolucion extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('resolucions', function (Blueprint $table) {
            $table->string('motivo');
            $table->datetime('fecha_resolucion');
            $table->datetime('fecha_ejecucion');
            $table->string('numero_resolucion');
            $table->text('descripcion');
            $table->text('alumnos');
            $table->boolean('ejecutado');
            $table->integer('user_id');
            $table->string('semestre');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('resolucions', function (Blueprint $table) {
            $table->dropColumn('motivo');
            $table->dropColumn('fecha_resolucion');
            $table->dropColumn('ejecutado');
            $table->dropColumn('fecha_ejecucion');
            $table->dropColumn('numero_resolucion');
            $table->dropColumn('descripcion');
            $table->dropColumn('alumnos');
            $table->dropColumn('semestre');
            $table->dropColumn('user_id');
        });
    }
}
