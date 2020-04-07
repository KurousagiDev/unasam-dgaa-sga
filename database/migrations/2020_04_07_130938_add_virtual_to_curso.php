<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddVirtualToCurso extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('Curso', function (Blueprint $table) {
            $table->tinyInteger('virtual')->default(false);
            $table->string('formato_virtual')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('Curso', function (Blueprint $table) {
            $table->dropColumn('virtual');
            $table->dropColumn('formato_virtual');
        });
    }
}
