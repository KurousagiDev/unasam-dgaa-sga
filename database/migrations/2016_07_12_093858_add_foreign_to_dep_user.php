<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddForeignToDepUser extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('departamento_academico_user', function(Blueprint $table)
        {
      //      $table->foreign('departamento_academico_id', 'fk_dep_user_dep')->references('id')->on('departamento_academico')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        //    $table->foreign('user_id', 'fk_dep_user_user')->references('id')->on('user')->onUpdate('NO ACTION')->onDelete('NO ACTION');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('departamento_academico_user', function(Blueprint $table)
        {
            $table->dropForeign('fk_dep_user_dep');
            $table->dropForeign('fk_dep_user_user');
        });
    }
}
