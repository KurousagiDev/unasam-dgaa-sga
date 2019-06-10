<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAmbienteMaterialTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {

        Schema::create('materiales', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre');
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ambiente_material', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('ambiente_id')->unsigned();
            $table->integer('material_id')->unsigned();
            $table->integer('cantidad')->unsigned();
            $table->boolean('estado')->default(true);
            $table->foreign('ambiente_id')->references('id')->on('ambientes');
            $table->foreign('material_id')->references('id')->on('materiales');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('materiales');
        Schema::drop('ambiente_material');
    }
}
