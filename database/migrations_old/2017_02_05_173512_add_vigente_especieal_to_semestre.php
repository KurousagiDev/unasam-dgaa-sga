<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVigenteEspeciealToSemestre extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('Semestre', function (Blueprint $table) {
      //     $table->boolean('vigente')->default(false);
       //    $table->boolean('especial')->default(false);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('Semestre', function (Blueprint $table) {
        //    $table->dropColumn('vigente');
        //    $table->dropColumn('especial');
        });
    }
}
