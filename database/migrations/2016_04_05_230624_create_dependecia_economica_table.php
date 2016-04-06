<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDependeciaEconomicaTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('dependecia_economica', function(Blueprint $table)
		{
			$table->increments('id');
			$table->integer('ficha_id')->unsigned()->index('fk_ficha_dependencia');
			$table->string('parentesco')->nullable();
			$table->string('ocupacion')->nullable();
			$table->float('ingreso', 11, 4)->nullable();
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
		Schema::drop('dependecia_economica');
	}

}
