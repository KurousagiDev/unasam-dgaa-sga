@extends('layouts.addons.tesoreria.app')
@section('content')
	<div class="row" id="app">
		<div class="panel">
			<div class="panel-heading">
				<h3 class="panel-title">Validación de váuchers</h3>
			</div>
			<div class="panel-body">
				<div class="row">
					<div class="col-md-3">
						<label>Revisados</label><br>
						<select class="form-control" name="revisados" id="revisados"
								v-model="revisados">
							<option value="1">Solo revisados</option>
							<option value="0">Solo pendientes</option>
							<option value="2">Todos</option>
						</select>
						<input type="hidden" id="revisados_value" value="{{ (int)request('revisados')?:0 }}">
					</div>
					<div class="col-md-3">
						<label>Validados</label><br>
						<select class="form-control" name="validos" id="validos"
								v-model="validados">
							<option value="1">Solo validos</option>
							<option value="0">Solo no validos</option>
							<option value="2">Todos</option>
						</select>
						<input type="hidden" id="validos_value" value="{{ (int)request('validos')?:0 }}">
					</div>
					<div class="col-md-3">
						<label>&nbsp;</label><br>
						<input type="checkbox" class="labelauty" data-labelauty="Solo exonerados" name="exonerados" :true-value="1" :false-value="0" v-model="exonerados">	
						<a :href="'/tesoreria/vouchers?semestre={{$semestre}}&validos='+validados+'&revisados='+revisados+'&exonerados='+exonerados"
						   class="btn btn-default">Seleccionar
						</a>
						
						<input type="hidden" id="exonerados_value" value="{{ (int)request('exonerados')?:0 }}">
					</div>
					<div class="col-md-2">
						
					</div>
					<div class="col-md-3"><label>Búsqueda</label><br>
						<div class="input-group mar-btm">
							<input class="form-control" id="busqueda" name="busqueda" v-model="busqueda" value="{{request('busqueda')?:''}}">
							<span class="input-group-btn">
								<a :href="'/tesoreria/vouchers?semestre={{$semestre}}&validos='+validados+'&revisados='+revisados+'&busqueda='+busqueda" class="btn btn-default">Buscar</a>
							</span>
						</div>
					</div>
				</div>
				<hr>
				<div class="row">
					<div class="col-xs-12 table-responsive">
						<table class="table table-bordered table-condensed table-hover">
							<thead>
							<tr>
								<th width="30%" rowspan="2">Alumno</th>
								<th rowspan="2">Total</th>
								<th colspan="3">Vouchers</th>
							</tr>
							<tr>
								<th>Datos</th>
								<th>Imagen</th>
								<th>Acciones</th>
							</tr>
							</thead>
							<tbody>
							@foreach($alumnos as $key=>$vouchers)
								@foreach($vouchers as $key2=>$voucher)
									<tr>
										@if($key2===0)
											<td rowspan="{{collect($vouchers)->count()}}">{{ $voucher->nombre_completo }} <br><small>{{ $voucher->codigo }}</small></td>
											<td rowspan="{{collect($vouchers)->count()}}" class="text-center">
												Registrado: <b>S/ {{ sprintf('%0.2f',collect($vouchers)->sum('monto')) }}</b>
												<hr>
												Debe pagar: <b>S/ {{ sprintf('%0.2f', $voucher->costo_total) }}</b><br>
												<a target="_blank" class="btn btn-primary" href="/alumno/{{$voucher->codigo}}/matricula/{{$semestre}}">Ver ficha</a>
											</td>
										@endif
										<td id="voucher{{$voucher->id}}" data-target="#voucher{{$voucher->id}}">
											@if(!$voucher->valido)
											<form action="/vouchers/{{$voucher->id}}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}" method="POST">
												{{csrf_field()}}
												{{method_field('DELETE')}}
												<button type="submit" class="btn btn-icon btn-flat-danger fa fa-remove" style="position: relative; float:  right"></button>
											</form>

											<button class="btn btn-icon fa fa-edit" @click="edit({{$voucher->id}})" style="position: relative; float:  right"></button>
											@endif
											<dl class="mar-no">
												<dt>Número</dt>
												<dd>{{$voucher->numero}}</dd>
												<dt>Fecha</dt>
												<dd>{{$voucher->fecha}}</dd>
												<dt>Monto</dt>
												<dd>S/ {{ sprintf('%0.2f', $voucher->monto) }}</dd>
												<dt>Tipo</dt>
												<dd>{{$voucher->tipo}}</dd>
											</dl>
												<br>
											{{$voucher->valido}}
										</td>
										<td class="text-center text-middle">
											<a href="/res/vouchers/{{$voucher->archivo}}"
											   data-fancybox="alumno{{--str_replace('.','-',$voucher->alumno_id)--}}"
											   data-caption="Imágenes" style="vertical-align: middle">
												@if(substr($voucher->archivo, -3) =='pdf')
													<div class="text-center">
														<embed src="/res/vouchers/{{$voucher->archivo}}"
															   width="200" height="200">

													</div>
													Ampliar
												@else
													<img src="/res/vouchers/{{$voucher->archivo}}"
														 width="150" height="150">
												@endif
											</a>
										</td>
										<td class="text-center">
											<div class="row">
												@if($voucher->revisado)
													<form action="/vouchers/{{$voucher->id}}"
														  method="POST">
														{{csrf_field()}}
														{{method_field('PATCH')}}
														<div class="form-group ">
															@if($voucher->valido)
																<button type="submit" name="valido" value="0"
																		class="btn btn-danger btn-labeled fa fa-remove">Quitar validación
																</button>
															@else
																<button type="submit" name="valido" value="1"
																		class="btn btn-success btn-labeled fa fa-check">Validar
																</button>
															@endif
														</div>
													</form>
												@else
													<form action="/vouchers/{{$voucher->id}}"
														  method="POST">
														{{csrf_field()}}
														{{method_field('PATCH')}}
														<div class="btn-group">
															<button type="submit" name="valido" value="1"
																	class="btn btn-success btn-labeled btn-rounded fa fa-check">Válido
															</button>
															<button type="submit" name="valido" value="0"
																	class="btn btn-danger btn-labeled  btn-rounded fa fa-remove">No válido
															</button>
														</div>
													</form>
												@endif
											</div>
											<hr>
											<div class="row">
												@if($voucher->revisado)
													<div class="badge badge-success">Revisado</div>
													@if($voucher->valido)
														<div class="badge badge-success">Válido</div>
													@else
														<div class="badge badge-danger">No válido</div>
													@endif
												@else
													<div class="badge badge-danger">No revisado</div>
												@endif

											</div>
										</td>
									</tr>
									</tr>
								@endforeach
							@endforeach
							</tbody>
						</table>
					</div>
				</div>
				<div class="row">
					<div class="col-xs-12">
						{{$alumnos->links()}}
					</div>
				</div>
			</div>
		</div>
		<div class="modal" tabindex="-1" role="dialog" id="modal_edit">
			<div class="modal-dialog" role="document">
				<div class="modal-content">
					<div class="modal-header">
						<h5 class="modal-title">Modificar voucher</h5>
						<button type="button" class="close" data-dismiss="modal" aria-label="Close">
							<span aria-hidden="true">&times;</span>
						</button>
					</div>
					<form :action="'/tesoreria/vouchers/'+voucher.id" method="POST"
						  enctype="multipart/form-data">
						<div class="modal-body">
							{{csrf_field()}}
							{{method_field('PATCH')}}
							<div class="row">
								<div class="col-xs-6">
									<div class="form-group">
										<label for="numero" class="control-label">Número: <span class="text-danger">*</span></label>
										<input type="text" class="form-control" id="numero" name="numero" v-model="voucher.numero" required>
									</div>
								</div>
								<div class="col-xs-6">
									<div class="form-group">
										<label for="fecha" class="control-label">Fecha: <span class="text-danger">*</span></label>
										<input type="date" class="form-control" id="fecha" name="fecha" v-model="voucher.fecha" required>
									</div>
								</div>
							</div>
							<div class="row">
								<div class="col-xs-6">
									<div class="form-group">
										<label for="tipo" class="control-label">Tipo: <span class="text-danger">*</span></label>
										<select class="form-control" id="tipo" name="tipo" v-model="voucher.tipo" required>
											<option value="tesoreria">Tesorería de la UNASAM</option>
											<option value="agente_bn">Agente del Banco de la Nación</option>
											<option value="ventanilla_bn">Ventanilla del Banco de la Nación</option>
											<option value="pago_electronico">Pago Electrónico</option>
										</select>
									</div>
								</div>
								<div class="col-xs-6">
									<div class="form-group">
										<label for="monto" class="control-label">Monto: (S/.)<span
															class="text-danger">*</span></label>
										<input type="number" class="form-control" id="monto" name="monto" v-model="voucher.monto" step="0.1" required>
									</div>
								</div>
							</div>
						</div>
						<div class="modal-footer">
							<button type="submit" class="btn btn-primary">Modificar váucher</button>
							<button type="button" class="btn btn-secondary" data-dismiss="modal">Cerrar</button>
						</div>
					</form>
				</div>
			</div>
		</div>
	</div>
@endsection
@section('css')
	<style>
        .text-center {
            vertical-align: middle !important;
        }

        .text-middle {
            vertical-align: middle !important;
        }

        td, th {
            vertical-align: middle !important;
        }

		input.labelauty + label {
            display: inline-block !important;
        }

	</style>
	<link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">
	<link rel="stylesheet" href="{{asset('css/plugins/labelauty.css')}}">

@endsection
@section('js')
	<script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
	<script src="{{asset('js/plugins/labelauty.js')}}"></script>
	<script src="/js/addons/tesoreria/vouchers/index.js?1234"></script>
	<script>
		$(document).ready(function(){
			$(".labelauty").labelauty(); 
		})
	</script>
@endsection