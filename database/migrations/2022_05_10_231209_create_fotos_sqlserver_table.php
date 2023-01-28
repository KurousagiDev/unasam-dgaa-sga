<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFotosSqlserverTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('sga.fotos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->string('semestre');
            $table->boolean('notificar')->default(true);
            $table->boolean('foto_correcta')->default(false);
            $table->boolean('revisado')->default(false);
            $table->string('mensaje');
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
        Schema::connection('sqlsrv')->drop('sga.fotos');
    }
}
