<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEvaluacionesFeunasamTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('evaluaciones.fe_retorno_clases', function (Blueprint $table) {
            $table->increments('id');
            $table->string('encuestado_id');
            $table->string('encuestado_type');
            $table->string('tipo_clases');
            $table->boolean('gimnasio')->default(false);
            $table->boolean('biblioteca_facultades')->default(false);
            $table->boolean('biblioteca_central')->default(false);
            $table->boolean('comedor_universitario')->default(false);
            $table->string('sugerencia');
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
        Schema::connection('sqlsrv')->drop('evaluaciones.fe_retorno_clases');
    }
}
