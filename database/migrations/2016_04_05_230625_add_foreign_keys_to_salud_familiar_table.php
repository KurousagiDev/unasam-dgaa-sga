<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToSaludFamiliarTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('salud_familiar', function(Blueprint $table)
		{
			$table->foreign('ficha_id', 'fk_ficha_salud')->references('id')->on('fichas')->onUpdate('CASCADE')->onDelete('CASCADE');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('salud_familiar', function(Blueprint $table)
		{
			$table->dropForeign('	fk_ficha_salud');
		});
	}

}
