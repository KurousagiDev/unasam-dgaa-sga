<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateUserProcesoCalidadTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('calidad.proceso_user', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('proceso_id');
            $table->integer('user_id');
            $table->timestamps();
            $table->foreign('proceso_id')->references('id')->on('calidad.procesos');

        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->drop('calidad.proceso_user');
    }
}
