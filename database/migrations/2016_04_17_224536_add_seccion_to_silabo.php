<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddSeccionToSilabo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('silabos', function (Blueprint $table) {
            $table->smallInteger('seccion')->after('curso');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('silabos', function(Blueprint $table)
        {
            $table->dropColumn('seccion');
        });
    }
}
