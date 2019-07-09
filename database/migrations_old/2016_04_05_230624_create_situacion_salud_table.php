<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSituacionSaludTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('situacion_salud', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('enfermedades')->nullable();
			$table->string('accidentes')->nullable();
			$table->string('observaciones');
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
		Schema::drop('situacion_salud');
	}

}
