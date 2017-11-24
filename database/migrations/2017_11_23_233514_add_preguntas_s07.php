<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddPreguntasS07 extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('supervisiones.formatos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('descripcion');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('supervisiones.categorias', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('orden');
            $table->integer('grupo');
            $table->string('descripcion');
            $table->boolean('activo')->default(true);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('supervisiones.preguntas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('formato_id')->unsigned();
            $table->integer('categoria_id')->unsigned();
            $table->integer('numero')->unsigned();
            $table->text('descripcion');
            $table->integer('valor')->default(1);
            $table->integer('respuestas')->default(1);
            $table->string('tipo')->default('multiple');
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('supervisiones.alternativas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('pregunta_id')->unsigned();
            $table->string('letra')->nullable();
            $table->string('descripcion');
            $table->boolean('correcta')->default(0);
            $table->integer('valor')->default(1);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->create('supervisiones.respuestas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('formato_id')->unsigned();
            $table->string('formato_type');
            $table->integer('pregunta_id')->unsigned();
            $table->integer('alternativa_id')->unsigned();
            $table->integer('cantidad')->unsigned();
            $table->integer('memos_emitidos')->unsigned()->default(0);
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::connection('sqlsrv')->table('supervisiones.preguntas', function (Blueprint $table) {
            $table->foreign('formato_id', 'fk_formato_pregunta')->references('id')->on('supervisiones.formatos');
            $table->foreign('categoria_id', 'fk_categoria_pregunta')->references('id')->on('supervisiones.categorias');
        });
        Schema::connection('sqlsrv')->table('supervisiones.alternativas', function (Blueprint $table) {
            $table->foreign('pregunta_id', 'fk_pregunta_alternativa')->references('id')->on('supervisiones.preguntas');
        });
        Schema::connection('sqlsrv')->table('supervisiones.respuestas', function (Blueprint $table) {
            $table->foreign('pregunta_id', 'fk_pregunta_respuesta')->references('id')->on('supervisiones.preguntas');
            $table->foreign('alternativa_id', 'fk_alternativa_respuesta')->references('id')->on('supervisiones.alternativas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('supervisiones.respuestas');
        Schema::connection('sqlsrv')->drop('supervisiones.alternativas');
        Schema::connection('sqlsrv')->drop('supervisiones.preguntas');
        Schema::connection('sqlsrv')->drop('supervisiones.categorias');
        Schema::connection('sqlsrv')->drop('supervisiones.formatos');
    }
}
