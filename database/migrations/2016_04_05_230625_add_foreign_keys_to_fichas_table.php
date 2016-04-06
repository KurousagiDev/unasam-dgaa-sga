<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToFichasTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('fichas', function(Blueprint $table)
		{
			$table->foreign('datos_socioenomonicos_id', 'fk_datos_ficha')->references('id')->on('datos_socioeconomicos')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('situacion_salud_id', 'fk_saludfamiliar_ficha')->references('id')->on('situacion_salud')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('situacion_economica_id', 'fk_siteconomica_ficha')->references('id')->on('situacion_economica')->onUpdate('CASCADE')->onDelete('CASCADE');
			$table->foreign('situacion_vivienda_id', 'fk_situacionvivienda_ficha')->references('id')->on('situacion_vivienda')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('fichas', function(Blueprint $table)
		{
			$table->dropForeign('fk_datos_ficha');
			$table->dropForeign('fk_saludfamiliar_ficha');
			$table->dropForeign('fk_siteconomica_ficha');
			$table->dropForeign('fk_situacionvivienda_ficha');
		});
	}

}
