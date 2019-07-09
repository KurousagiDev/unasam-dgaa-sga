<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateFundadosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('fundados', function (Blueprint $table) {
            $table->increments('id');
            $table->string('alumno_id');
            $table->boolean('tiene_carta_compromiso')->default(true);
            $table->datetime('fecha_compromiso');
            $table->boolean('validado');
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
        Schema::drop('fundados');
    }
}
