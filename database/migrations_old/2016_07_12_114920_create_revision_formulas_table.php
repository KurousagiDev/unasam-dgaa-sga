<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateRevisionFormulasTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('revision_formulas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('curso_programado_id')->unsigned();
            $table->boolean('revisado')->default(false);
            $table->boolean('completado')->default(false);
            $table->string('user');
            $table->string('trabajador');
            $table->string('comentario');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('revision_formulas');
    }
}
