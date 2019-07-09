<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddEscuelaidToEscuela extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('escuelas', function (Blueprint $table) {
            $table->string('escuela_id');
            $table->timestamps();
        });
        foreach (\App\Escuela::all() as $escuela){
            $escuela->escuela_id = sprintf('%02d', $escuela->id);
            $escuela->save();
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('escuelas', function (Blueprint $table) {
            $table->dropColumn('escuela_id');
            $table->dropTimestamps();
        });
    }
}
