@extends('print.layout')
@section('title', 'CONSTANCIA DE ESTUDIOS -'.$resultado->nombre_completo)

{{--Content--}}
@section('content')
	<div class="container">

		<div class="row mar-top">

			<div class="col-md-12">
				<div class="row mar-top">
					<div class="col-xs-6">
						<img src="{{ public_path() .'/images/logo_frase_md.png'}}"
							 style="float: left;"
							 width="350px" height="90px" alt="Unasam">
					</div>
					<div class="col-xs-6">
						<img src="{{ public_path() .'/images/logo_ogevl_md.png'}}"
							 style="float: right;"
							 width="280px" height="90px">
					</div>
				</div>
				<br>
				<br>
				<h1 class="panel-title text-center text-bold" style="font-size: 40px">CONSTANCIA DE ESTUDIOS</h1>
				<br>
				<br>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-12">
				<h2 class="text-bold text-center">
					La directora de la Oficina General de Estudios, <br>
					deja constancia de la condición académica del estudiante, según el siguiente detalle:
				</h2>
			</div>
		</div>
		<hr>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Apellidos y Nombres:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->nombre_completo}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">DNI:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->dni}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Código de Estudiante:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->codigo}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Escuela Profesional:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->escuela}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Sede:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->sede}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Ciclo académico matriculado en el semestre 2021-1:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->ciclo_actual}}° ciclo </h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Total de ciclos académicos de la carrera:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->total_ciclos}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Rendimiento académico acumulado al 2021-1:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->ponderado}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-6">
				<h3 class="text-bold text-right">Orden de mérito en el 2021-1:</h3>
			</div>
			<div class="col-xs-6">
				<h3 class="text-left">{{$resultado->puesto}}</h3>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-12 text-center">
				<h1>{{$resultado->orden_merito}}</h1>
			</div>
		</div>
		<hr>
		<div class="row mar-top">
			<div class="col-xs-12">
				<h2 class="text-bold text-center">
					La mencionada constancia es válida para el <br> “Concurso de Beca Continuidad de Estudios Educación Superior - Convocatoria 2022”
				</h2>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12 text-right text-muted">
				<ul class="list-group">
					<li><h4>Resolución Directoral Ejecutiva Nº 054-2022-MINEDU-VMGI-PRONABEC</h4></li>
				</ul>
			</div>
		</div>
		<div class="row">
			<div class="col-xs-12 text-right text-muted">
				<ul class="list-group">
					<li>Programa Nacional de Becas y Crédito Educativo</li>
					<li>Resolución Directoral Ejecutiva N° 054-2022-MINEDU-VMGI-PRONABEC</li>
					<li>Expediente Técnico y Bases del Concurso Beca de Continuidad de Estudios de Educación Superior- Convocatoria 2022</li>
				</ul>
			</div>
		</div>
		<hr>
		<div class="row mar-top" style="margin-top: 100px; margin-bottom: 30px">
			<div class="col-xs-4 text-left">
				{!! QrCode::errorCorrection('M')->margin(0)->size(150)->generate(config('app.url').'/constancias/verificar/'.$constancia->uuid) !!}
			</div>
			<div class="col-xs-8 text-center">
				<img src="{{ public_path() .'/images/firma_oge_sm.png'}}"
					 width="400px" height="185px">
			</div>
		</div>
		<div class="row" style="margin-bottom: 80px">
			<div class="col-xs-12">
				<p class="text-muted"><b> Puede verificar la validez de esta constancia en la siguiente url: </b><span class="text-muted">{{config('app.url').'/constancias/verificar/'.$constancia->uuid}}</span></p>
			</div>
		</div>
		<div class="row mar-top">
			<div class="col-xs-12">
				<h4 class="text-left">
					NOTA: Este documento es válido solo para su presentación, si usted es acreedor a la beca de permanencia, deberá imprimir y visar el documento para su trámite
					respectivo.
				</h4>
			</div>
		</div>
	</div>
@endsection
@section('css')
	<style>
        td {
            vertical-align: middle !important;
        }

        h3 {
            font-size: 21px !important;
        }
	</style>
@endsection