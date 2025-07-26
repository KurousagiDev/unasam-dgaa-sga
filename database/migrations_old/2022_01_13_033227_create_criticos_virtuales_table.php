<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCriticosVirtualesTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.criticos_virtuales_tipos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre', 1000);
            $table->string('descripcion', 1000);
            $table->timestamps();
            $table->softDeletes();
        });
    
        Schema::connection('sqlsrv')->create('sga.criticos_virtuales', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_id');
            $table->string('semestre_id');
            $table->boolean('solicitado')->default(false);
            $table->integer('tipo_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::connection('sqlsrv')->create('sga.critico_virtual_tipo', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('critico_virtual_id');
            $table->integer('tipo_id');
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
        Schema::connection('sqlsrv')->drop('sga.critico_virtual_tipo');
        Schema::connection('sqlsrv')->drop('sga.criticos_virtuales');
        Schema::connection('sqlsrv')->drop('sga.criticos_virtuales_tipos');

    }
}
