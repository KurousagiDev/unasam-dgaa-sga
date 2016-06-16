<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddDinaToDocente extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->boolean('tiene_proyecto');
            $table->string('fuente_financiamiento')->nullable();
            $table->string('titulo_proyecto')->nullable();
            $table->boolean('tiene_cargo_administrativo');
            $table->string('cargo')->nullable();
            $table->string('dependencia')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('docentes', function (Blueprint $table) {
            $table->dropColumn('tiene_proyecto');
            $table->dropColumn('fuente_financiamiento');
            $table->dropColumn('titulo_proyecto');
            $table->dropColumn('tiene_cargo_administrativo');
            $table->dropColumn('cargo');
            $table->dropColumn('dependencia');
        });
    }
}
