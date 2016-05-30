<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEscuelaUserTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('escuela_user', function(Blueprint $table)
        {
            $table->integer('escuela_id')->unsigned();
            $table->integer('user_id')->unsigned()->index('fk_user_user_escuela');
            $table->primary(['escuela_id','user_id']);
          //  $table->foreign('escuela_id')->references('id')->on('escuela');
         //   $table->foreign('user_id')->references('id')->on('user');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('escuela_user');
    }
}
