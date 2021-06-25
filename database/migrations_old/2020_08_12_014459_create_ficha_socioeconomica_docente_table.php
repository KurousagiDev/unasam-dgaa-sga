<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFichaSocioeconomicaDocenteTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.fichas_docentes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('departamento')->nullable();
            $table->string('provincia')->nullable();
            $table->string('distrito')->nullable();
            $table->string('titulo');
            $table->string('estado_civil');
            $table->string('nombre_familiar');
            $table->string('telefono_familiar')->nullable();

            $table->integer('tiempo_servicio')->default(1);
            $table->string('sistema_previsional')->nullable();
            $table->string('clasificacion_socioeconomica')->nullable();
            $table->string('aspecto_salud')->nullable();
            $table->boolean('discapacidad')->default(false);
            $table->boolean('conadis')->default(false);

            $table->boolean('pc')->default(false);
            $table->boolean('laptop')->default(false);
            $table->boolean('internet')->default(false);
            $table->boolean('smartphone')->default(false);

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
        Schema::connection('sqlsrv')->drop('evaluaciones.fichas_docentes');
    }
}
