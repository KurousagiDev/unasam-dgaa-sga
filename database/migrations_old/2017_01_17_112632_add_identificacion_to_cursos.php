<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddIdentificacionToCursos extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('Curso', function (Blueprint $table) {
            $table->boolean('requiere_laboratorio')->nullable();
            $table->boolean('requiere_equipo_especializado')->nullable();
            $table->integer('cantidad_equipo_especializado')->unsigned()->nullable();
            $table->integer('estudiantes_equipo_especializado')->unsigned()->nullable();
            $table->string('nombre_equipo_especializado')->nullable();
            $table->boolean('requiere_turno_especial')->nullable();
            $table->string('motivo_turno_especial')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('Curso', function (Blueprint $table) {
            $table->dropColumn('requiere_laboratorio');
            $table->dropColumn('requiere_equipo_especializado');
            $table->dropColumn('cantidad_equipo_especializado');
            $table->dropColumn('estudiantes_equipo_especializado');
            $table->dropColumn('nombre_equipo_especializado');
            $table->dropColumn('requiere_turno_especial');
            $table->dropColumn('motivo_turno_especial');
        });
    }
}
