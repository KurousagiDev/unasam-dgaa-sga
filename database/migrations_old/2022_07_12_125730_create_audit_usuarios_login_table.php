<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAuditUsuariosLoginTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::connection('sqlsrv')->create('audit.usuario_ingresos', function (Blueprint $table) {
            $table->increments('id');
            $table->string('usuario_id');
            $table->string('usuario_type');
            $table->string('ip');
            $table->string('cookie');
            $table->string('nombre_usuario');
            $table->string('cliente');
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
        Schema::connection('sqlsrv')->drop('audit.usuario_ingresos');
    }
}
