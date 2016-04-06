<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSaludFamiliarTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('salud_familiar', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('ficha_id')->unsigned()->nullable()->index('fk_ficha_salud');
			$table->string('parentesco')->nullable();
			$table->string('enfermedad')->nullable();
			$table->string('lugar_atencion')->nullable();
			$table->string('gastos_tratamiento')->nullable();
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
		Schema::drop('salud_familiar');
	}

}
