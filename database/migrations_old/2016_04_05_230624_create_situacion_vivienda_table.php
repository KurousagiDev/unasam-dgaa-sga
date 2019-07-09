<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateSituacionViviendaTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('situacion_vivienda', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('tipo_vivienda_familiar')->nullable();
			$table->string('tenencia')->nullable();
			$table->string('material')->nullable();
			$table->enum('ubicacion', array('Urbanizacion','Zona Rural','PPJJ','Centrica'))->nullable();
			$table->string('ubicacion_ref')->nullable();
			$table->boolean('piezas_dormitorio')->nullable();
			$table->boolean('piezas_sala')->nullable();
			$table->boolean('piezas_comedor')->nullable();
			$table->boolean('piezas_bano')->nullable();
			$table->boolean('piezas_cocina')->nullable();
			$table->boolean('pisos')->nullable();
			$table->boolean('habitantes')->nullable();
			$table->string('agua')->nullable();
			$table->string('desague')->nullable();
			$table->string('alumbrado')->nullable();
			$table->string('forma_ocupacion')->nullable();
			$table->string('tipo_vivienda_estudiante')->nullable();
			$table->string('observaciones')->nullable();
			$table->timestamps();
			$table->boolean('piezas_otros')->nullable();
			$table->string('lugar_vivienda')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('situacion_vivienda');
	}

}
