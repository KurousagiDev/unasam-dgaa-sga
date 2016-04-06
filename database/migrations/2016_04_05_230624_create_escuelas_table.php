<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateEscuelasTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('escuelas', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('nombre', 100);
			$table->integer('facultad_id')->unsigned()->default(1)->index('fk_escuela_facultad');
			$table->string('abreviatura', 18)->default('');
			$table->dateTime('fecha_creacion')->default('1900-01-01 00:00:00');
			$table->dateTime('fecha_funcionamiento')->default('1900-01-01 00:00:00');
			$table->string('dispositivo_funcionamiento', 100)->default('');
			$table->boolean('duracion_anios')->default(5);
			$table->boolean('duracion_semestres')->default(5);
			$table->smallInteger('creditos')->default(0);
			$table->char('nivel_grado', 2)->default(01);
			$table->string('nombre_grado', 100)->default('');
			$table->string('nombre_titulo_varon', 100)->default('');
			$table->string('nombre_titulo_dama', 100)->default('');
			$table->boolean('considerar_grados')->default(1);
			$table->boolean('activo');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('escuelas');
	}

}
