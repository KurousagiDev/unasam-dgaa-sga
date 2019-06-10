<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class ChangeMatriculaName extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::rename('matriculas', 'prematriculas');
        Schema::rename('detalle_matriculas', 'detalle_prematriculas');
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::rename('prematriculas', 'matriculas');
        Schema::rename('detalle_prematriculas', 'detalle_matriculas');
    }
}
