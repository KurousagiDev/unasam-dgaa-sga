<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class AddNoPresencialToCursoProgramado extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->table('CursoProgramado', function (Blueprint $table) {
            $table->tinyInteger('no_presencial')->default(0);
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::connection('sqlsrv')->table('CursoProgramado', function (Blueprint $table) {
            $table->dropColumn('no_presencial');
        });
    }
}
