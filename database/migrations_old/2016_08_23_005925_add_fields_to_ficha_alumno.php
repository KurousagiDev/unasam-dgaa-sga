<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddFieldsToFichaAlumno extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('situacion_salud', function (Blueprint $table) {
            $table->text('enfermedades')->change();
            $table->text('accidentes')->change();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('situacion_salud', function (Blueprint $table) {
            $table->string('enfermedades')->change();
            $table->string('accidentes')->change();
        });
    }
}
