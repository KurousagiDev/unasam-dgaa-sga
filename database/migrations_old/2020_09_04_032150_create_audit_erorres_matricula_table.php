<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditErorresMatriculaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('audit.errores_matricula', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->string('semestre');
            $table->string('tipo');
            $table->text('detalle');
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
        Schema::connection('sqlsrv')->drop('audit.errores_matricula');
    }
}
