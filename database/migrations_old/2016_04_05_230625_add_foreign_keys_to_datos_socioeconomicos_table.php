<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDatosSocioeconomicosTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('datos_socioeconomicos', function(Blueprint $table)
		{
			$table->foreign('distrito_id', 'fk_distrito_ficha')->references('id')->on('distritos')->onUpdate('NO ACTION')->onDelete('NO ACTION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('datos_socioeconomicos', function(Blueprint $table)
		{
			$table->dropForeign('fk_distrito_ficha');
		});
	}

}
