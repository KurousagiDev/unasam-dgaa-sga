<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddForeignKeyToNota extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('notas', function (Blueprint $table) {
            $table->dropColumn('variable');
            $table->dropColumn('rendimiento_id');
            $table->string('alumno');
            $table->integer('formula_id')->unsigned();
            $table->foreign('formula_id', 'fk_formula_nota')->references('id')->on('formulas');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('notas', function (Blueprint $table) {
            $table->dropForeign('fk_formula_nota');
            $table->dropColumn('formula_id');
            $table->dropColumn('alumno');
            $table->string('variable');
            $table->integer('rendimiento_id');
        });
    }
}
