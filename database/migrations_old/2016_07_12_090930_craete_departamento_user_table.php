<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CraeteDepartamentoUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('departamento_academico_user', function (Blueprint $table) {
            $table->integer('departamento_academico_id')->unsigned()->index('fk_departamento_user_dep');
            $table->integer('user_id')->unsigned()->index('fk_departamento_user_user');
            $table->primary(['user_id','departamento_academico_id'])->index('pk_depuser');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('departamento_academico_user');
    }
}
