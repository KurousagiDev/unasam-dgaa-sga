<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateComposicionFamiliarTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('users', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ficha_id')->unsigned();
            $table->string('nombre_completo');
            $table->enum(['Hermana','Hija','Hijo','Esposa','Hermano','Madre','Padre']);
            $table->string('lugar_nacimiento');
            $table->tinyInteger('edad');
            $table->enum(['Divorciado','Viudo','Casado','Soltero']);
            $table->string('grado_instruccion');
            $table->string('ocupacion');
            $table->string('centro_trabajo');
            $table->float('ingresos');
            $table->tinyInteger('tipo');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        //
    }
}
