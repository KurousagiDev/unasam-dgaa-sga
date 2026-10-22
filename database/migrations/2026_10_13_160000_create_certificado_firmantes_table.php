<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCertificadoFirmantesTable extends Migration
{
    /**
     * Run the migrations.
     * Nota: también existe database/scripts/certificado_firmantes.sql para aplicación manual.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('certificado_firmantes', function (Blueprint $table) {
            $table->increments('id');
            $table->string('clave', 20)->unique();
            $table->string('etiqueta', 100);
            $table->string('nombre', 150);
            $table->string('cargo', 255);
            $table->unsignedTinyInteger('orden')->default(1);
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
        Schema::dropIfExists('certificado_firmantes');
    }
}
