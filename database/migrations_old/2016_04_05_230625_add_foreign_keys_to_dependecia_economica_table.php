<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class AddForeignKeysToDependeciaEconomicaTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::table('dependecia_economica', function(Blueprint $table)
		{
			$table->foreign('ficha_id', 'fk_ficha_dependencia')->references('id')->on('fichas')->onUpdate('NO ACTION')->onDelete('NO ACTION');
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::table('dependecia_economica', function(Blueprint $table)
		{
			$table->dropForeign('fk_ficha_dependencia');
		});
	}

}
