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
        Schema::create('actas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_programado_id')->unsigned()->unique();
            $table->string('semestre');
            $table->boolean('aprobado')->default(false);
            $table->boolean('correcto')->default(false);
            $table->boolean('imprimir')->default(false);
            $table->string('usuario_aprueba')->nullable();
            $table->string('codigo')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('acta_detalles', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('acta_id')->unsigned();
            $table->integer('promedio_final')->default('21')->nullable();
            $table->integer('promedio_sustituido')->default('21')->nullable();
            $table->integer('aplazado')->default('21')->nullable();
            $table->integer('promedio_calculado_final')->default('21')->nullable();
            $table->integer('promedio_original_final')->default('21')->nullable();
            $table->string('alumno');
            $table->timestamps();
            $table->softDeletes();
            $table->foreign('acta_id', 'fk_acta_detalle')->references('id')->on('actas');
        });
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->boolean('actas')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('configuraciones', function (Blueprint $table) {
            $table->dropColumn('actas');
        });
        Schema::drop('acta_detalles');
        Schema::drop('actas');
    }
}
