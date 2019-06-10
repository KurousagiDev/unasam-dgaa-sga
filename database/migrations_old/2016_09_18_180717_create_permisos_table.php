<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePermisosTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('permisos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('nombre')->unique();
            $table->string('descripcion');
            $table->boolean('permitido')->default(false);
            $table->timestamps();
        });

        Schema::create('permiso_role', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('permiso_id')->unsigned();
            $table->integer('role_id')->unsigned();
            $table->boolean('permitido')->default(false);
            $table->unique(['permiso_id', 'role_id']);
            $table->foreign('permiso_id', 'fk_permiso_permiso_rol')->references('id')->on('permisos');
            $table->foreign('role_id', 'fk_rol_permiso_rol')->references('id')->on('roles');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('permiso_role');
        Schema::drop('permisos');
    }
}
