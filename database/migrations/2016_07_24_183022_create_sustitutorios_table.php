<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSustitutoriosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('sustitutorios', function (Blueprint $table) {
            $table->increments('id');
            $table->float('sustitutorio')->default(21);
            $table->float('aplazado')->default(21);
            $table->integer('nota_id')->unsigned();
            $table->foreign('nota_id', 'fk_nota_susti')->references('id')->on('notas');
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('sustitutorios');
    }
}
