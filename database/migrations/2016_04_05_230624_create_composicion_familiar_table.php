<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateComposicionFamiliarTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('composicion_familiar', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('ficha_id')->unsigned()->index('fk_ficha_composicion');
			$table->string('nombre_completo')->nullable();
			$table->enum('parentesco', array('Hermana','Hija','Hijo','Esposa','Hermano','Madre','Padre'))->nullable();
			$table->string('lugar_nacimiento')->nullable();
			$table->boolean('edad')->nullable();
			$table->enum('estado_civil', array('Divorciado','Viudo','Casado','Soltero'))->nullable();
			$table->string('grado_instruccion')->nullable();
			$table->string('ocupacion')->nullable();
			$table->string('centro_trabajo')->nullable();
			$table->float('ingresos', 255, 0)->nullable();
			$table->timestamps();
			$table->boolean('tipo')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('composicion_familiar');
	}

}
