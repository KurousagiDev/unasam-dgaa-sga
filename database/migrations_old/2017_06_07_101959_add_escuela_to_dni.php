<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEscuelaToDni extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('dnis', function (Blueprint $table) {
            $table->integer('escuela_id')->unsigned();
            $table->boolean('revisado');
            $table->boolean('validado');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('dnis', function (Blueprint $table) {
            $table->dropColumn('escuela_id');
            $table->dropColumn('revisado');
            $table->dropColumn('validado');
        });
    }
}
