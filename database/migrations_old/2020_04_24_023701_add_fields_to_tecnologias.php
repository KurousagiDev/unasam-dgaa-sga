<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsToTecnologias extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('evaluaciones.tecnologias_digitales', function (Blueprint $table) {
            $table->string('clasificacion_socioeconomica')->nullable();
            $table->string('sis')->nullable();
            $table->string('departamento')->nullable();
            $table->string('provincia')->nullable();
            $table->string('distrito')->nullable();
            $table->string('caserio')->nullable();
            $table->string('ocupacion_padres')->nullable();
            $table->integer('familiares')->default(0);
            $table->string('promedio_ingresos_familiares')->nullable();
            $table->boolean('actualizado')->default(true);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('evaluaciones.tecnologias_digitales', function (Blueprint $table) {
            $table->dropColumn('clasificacion_socioeconomica');
            $table->dropColumn('sis');
            $table->dropColumn('departamento');
            $table->dropColumn('provincia');
            $table->dropColumn('distrito');
            $table->dropColumn('caserio');
            $table->dropColumn('ocupacion_padres');
            $table->dropColumn('familiares');
            $table->dropColumn('promedio_ingresos_familiares');
            $table->dropColumn('actualizado');
        });
    }
}
