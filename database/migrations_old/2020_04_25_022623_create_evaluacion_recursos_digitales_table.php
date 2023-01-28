<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvaluacionRecursosDigitalesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.evaluacion_recursos_digitales', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('descripcion_didactica');
            $table->integer('calidad_contenidos');
            $table->integer('interactividad');
            $table->integer('motivacion');
            $table->integer('capacidad_aprendizaje');
            $table->integer('formato');
            $table->string('usuario_id');
            $table->string('usuario_type');
            $table->integer('curso_programado_id');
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
        Schema::connection('sqlsrv')->drop('sga.evaluacion_recursos_digitales');
    }
}
