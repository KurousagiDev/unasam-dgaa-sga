<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;

class CreateDatosSocioeconomicosTable extends Migration {

	/**
	 * Run the migrations.
	 *
	 * @return void
	 */
	public function up()
	{
		Schema::create('datos_socioeconomicos', function(Blueprint $table)
		{
			$table->increments('id');
			$table->string('colegio_procedencia')->nullable();
			$table->date('egreso_secundaria')->nullable();
			$table->string('ubicacion_colegio')->nullable();
			$table->dateTime('fecha_ingreso_universidad')->nullable();
			$table->integer('modalidad_id')->nullable();
			$table->dateTime('fecha_ingreso_comedor')->nullable();
			$table->enum('estado_civil', array('Divorciado','Viudo','Casado','Soltero'))->nullable();
			$table->string('otros_estudios')->nullable();
			$table->string('observacion')->nullable();
			$table->string('problemas_hogar')->nullable();
			$table->integer('hermanos_dependientes')->nullable();
			$table->integer('hermanos_independientes')->nullable();
			$table->integer('hermanos_unasam')->nullable();
			$table->string('observaciones_familia')->nullable();
			$table->string('domicilio_origen');
			$table->string('referencia_origen');
			$table->string('telefono_origen');
			$table->string('domicilio_huaraz')->nullable();
			$table->string('referencia_huaraz')->nullable();
			$table->string('telefono_huaraz')->nullable();
			$table->string('domicilio_padres')->nullable();
			$table->string('referencia_padres')->nullable();
			$table->string('telefono_padres')->nullable();
			$table->timestamps();
			$table->string('lugar_nacimiento_caserio')->nullable();
			$table->integer('distrito_id')->nullable()->index('fk_distrito_ficha');
			$table->integer('departamento_id')->nullable();
		});
	}


	/**
	 * Reverse the migrations.
	 *
	 * @return void
	 */
	public function down()
	{
		Schema::drop('datos_socioeconomicos');
	}

}
