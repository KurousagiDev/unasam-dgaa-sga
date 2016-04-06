<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSituacionEconomicaTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('situacion_economica', function(Blueprint $table)
		{
			$table->increments('id');
			$table->text('observaciones', 65535)->nullable();
			$table->boolean('trabajo_estable')->nullable();
			$table->boolean('trabajo_eventual')->nullable();
			$table->string('trabajo')->nullable();
			$table->string('lugar_trabajo')->nullable();
			$table->float('ingreso', 11, 4)->nullable();
			$table->string('observacion_trabajo')->nullable();
			$table->string('lugar_alimentos')->nullable();
			$table->float('pension', 11, 4)->nullable();
			$table->float('gasto_alquiler', 11, 4)->nullable();
			$table->float('gasto_alimentacion', 11, 4)->nullable();
			$table->float('gasto_agua_luz', 11, 4)->nullable();
			$table->float('gasto_pasajes', 11, 4)->nullable();
			$table->float('gasto_estudio', 11, 4)->nullable();
			$table->float('gasto_otro', 11, 4)->nullable();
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
		Schema::drop('situacion_economica');
	}

}
