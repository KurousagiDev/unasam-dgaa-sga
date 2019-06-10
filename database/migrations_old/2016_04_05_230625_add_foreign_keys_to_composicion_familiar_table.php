<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToComposicionFamiliarTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('composicion_familiar', function(Blueprint $table)
		{
			$table->foreign('ficha_id', 'fk_ficha_composicion')->references('id')->on('fichas')->onUpdate('NO ACTION')->onDelete('NO ACTION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('composicion_familiar', function(Blueprint $table)
		{
			$table->dropForeign('fk_ficha_composicion');
		});
	}

}
