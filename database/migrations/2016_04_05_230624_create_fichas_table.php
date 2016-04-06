<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateFichasTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('fichas', function(Blueprint $table)
		{
			$table->increments('id');
			$table->char('alumno_id', 12)->index('fk_ficha_alumno');
			$table->integer('datos_socioenomonicos_id')->unsigned()->nullable()->index('fk_datos_ficha');
			$table->integer('situacion_economica_id')->unsigned()->nullable()->index('fk_siteconomica_ficha');
			$table->integer('situacion_salud_id')->unsigned()->nullable()->index('fk_saludfamiliar_ficha');
			$table->integer('situacion_vivienda_id')->unsigned()->nullable()->index('fk_situacionvivienda_ficha');
			$table->timestamps();
			$table->string('observaciones')->nullable();
			$table->enum('estado', array('Pendiente','Denegado','Aprobado'))->nullable()->default('Pendiente');
			$table->string('semestre', 6)->nullable()->default('2016-1');
			$table->string('situacion_orfandad')->nullable();
			$table->unique(['alumno_id','semestre'], 'uq_semestre_alumno');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('fichas');
	}

}
