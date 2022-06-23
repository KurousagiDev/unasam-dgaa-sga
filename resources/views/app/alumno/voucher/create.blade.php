@extends('layouts.addons.tesoreria.app')
@section('pagetitle', 'Subir váucher de matrícula')

@section('title')
	<h1 class="page-header text-overflow">Váucher de matrícula</h1>
@endsection
@section('breadcrumb')
	<li>{{$alumno->NombreCompleto}}</li>
	<li class="active">{{$semestre->Semestre}}</li>
@endsection

{{--Contenido--}}
@section('content')
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-bordered-primary">
				<div class="panel-heading">
					<h3 class="panel-title">Subir váucher de matrícula</h3>
				</div>
				<div class="panel-body">
					<form action="/alumno/{{$alumno->alumno}}/voucher/{{$semestre->Semestre}}" method="POST"
						  enctype="multipart/form-data">
						{{csrf_field()}}
						<div class="row">
							<div class="col-xs-6">
								<div class="form-group">
									<label for="numero" class="control-label">Número: <span
														class="text-danger">*</span></label>
									<input type="text" class="form-control" id="numero" name="numero" v-model="numero"
										   required>
								</div>
							</div>
							<div class="col-xs-6">
								<div class="form-group">
									<label for="fecha" class="control-label">Fecha: <span class="text-danger">*</span>
									</label>
									<input type="date" class="form-control" id="fecha" name="fecha" v-model="fecha"
										   required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-xs-6">
								<div class="form-group">
									<label for="tipo" class="control-label">Tipo: <span class="text-danger">*</span></label>
									<select class="form-control" id="tipo" name="tipo" v-model="tipo" required>
										<option value="tesoreria">Tesorería de la UNASAM</option>
										<option value="agente_bn">Agente del Banco de la Nación</option>
										<option value="ventanilla_bn">Ventanilla del Banco de la Nación</option>
										<option value="pago_electronico">Pago Electrónico</option>
										<option value="exonerado">Exonerado</option>
										<option value="hermanos">Hermanos</option>
									</select>
								</div>
							</div>
							<div class="col-xs-6">
								<div class="form-group">
									<label for="motivo" class="control-label">Motivo: <span
														class="text-danger">*</span></label>
									<select class="form-control" id="motivo" name="motivo" v-model="tipo" required>
										<option value="matricula">Matrícula</option>
										<option value="creditos">Créditos</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-xs-6">
								<div class="form-group">
									<label for="monto" class="control-label">Monto: (S/.)<span
														class="text-danger">*</span></label>
									<input type="number" class="form-control" id="monto" name="monto" v-model="monto" step="0.1"
										   required>
								</div>
							</div>
							<div class="col-xs-6">
								<div class="form-group">
									<label for="archivo" class="control-label">Archivo: <span
														class="text-danger">*</span></label>
									<input type="file" class="form-control" id="archivo" name="archivo"
										   v-model="archivo" accept=".jpeg,.jpg,.bmp,.png,.pdf" required>
									<b>Peso máximo 1.5Mb</b>
								</div>
							</div>
						</div>
						@if (count($errors) > 0)
							<div class="row">
								<div class="col-xs-12 col-sm-6 col-md-4 col-sm-offset-6 col-md-offset-4">
									<div class="alert alert-danger">
										<ul>
											@foreach ($errors->all() as $error)
												<li>{{ $error }}</li>
											@endforeach
										</ul>
									</div>
								</div>
							</div>
						@endif
						<div class="row">
							<div class="col-xs-12 col-md-4 col-md-offset-4 text-center">
								<button class="btn btn-primary btn-block">Subir váucher</button>
							</div>
						</div>
					</form>
					@if($vouchers->count() > 0)
						<hr>
						<div class="row">
							<div class="col-xs-12">
								<h4>Váuchers subidos</h4>
							</div>
						</div>
						<div class="row">
							<div class="col-xs-12">
								<table class="table table-bordered">
									<thead>
									<tr>
										<th>Número</th>
										<th>Fecha</th>
										<th>Motivo</th>
										<th>Monto</th>
										<th>Váucher</th>
										<th>Estado</th>
										<th>Acciones</th>
									</tr>
									</thead>
									<tbody>
									@foreach($vouchers as $voucher)
										<tr>
											<td class="text-center">{{$voucher->numero}}</td>
											<td class="text-center">{{$voucher->fecha}}</td>
											<td class="text-center">{{$voucher->motivo}}</td>
											<td class="text-center">S/ {{$voucher->monto}}</td>
											<td class="text-center">
												<a href="/res/vouchers/{{$voucher->archivo}}"
												   data-fancybox="Voucher"
												   data-caption="Imágenes">
													@if(substr($voucher->archivo, -3) =='pdf')
														<div>
															<iframe src="/res/vouchers/{{$voucher->archivo}}" data-fancybox="Voucher/{{$voucher->archivo}}" width="200"
																	height="200"></iframe>

														</div>
														Ampliar
													@else
														<img src="/res/vouchers/{{$voucher->archivo}}" width="150" height="150">
													@endif
												</a>
											</td>
											<td class="text-center">
												@if($voucher->revisado)
													<div class="label label-success">Revisado</div>
													@if($voucher->valido)
														<div class="label label-success">Válido</div>
													@else
														<div class="label label-danger">No válido</div>
													@endif
												@else
													<div class="label label-danger">No revisado</div>
												@endif
											</td>
											<td class="text-center">
												<form action="/vouchers/{{$voucher->id}}" onSubmit="if(!confirm('Eliminar voucher?')){return false;}" method="POST">
													{{csrf_field()}}
													{{method_field('DELETE')}}
													@if(!$voucher->valido)
														<button type="submit" class="btn btn-danger btn-sm">Eliminar</button>
													@endif
												</form>
											</td>
										</tr>
									@endforeach
									</tbody>
									<tfooter>
										<tr>
											<th colspan="3" class="text-right">Total</th>
											<th class="text-center">S/. {{$vouchers->sum('monto')}}</th>
											<th></th>
											<th></th>
										</tr>
									</tfooter>
								</table>
							</div>
						</div>
					@endif
				</div>
			</div>
		</div>
	</div>
@endsection
{{--Custom Imports--}}
@section('css')

	<link rel="stylesheet" href="{{asset('css/plugins/dropzone.css')}}">
	<link rel="stylesheet" href="{{asset('css/plugins/jquery.fancybox.css')}}">
	<style>
        td, th {
            vertical-align: middle !important;
        }
	</style>
@endsection
@section('js')
	<script src="{{asset('js/plugins/lodash.js')}}"></script>
	<script src="{{asset('js/plugins/dropzone.js')}}"></script>
	<script src="{{asset('js/plugins/jquery.fancybox.js')}}"></script>
	<script>
        var uploadField = document.getElementById("archivo");

        uploadField.onchange = function() {
            if(this.files[0].size > 2097152){
                alert("El archivo es demasiado grande");
                this.value = "";
            };
        };

        new Vue({
            el: "#app",
            data: {
                filtro: '',
                alumno: '',
                semestres: [],
                matricula: {
                    cursos: [],
                    estado: {},
                    semestre: '',
                    escuela: ''
                },
            },
            created: function () {
                this.alumno = $("#alumno").val();
                $("#alumno_voucher_create").addClass('active-link');
            },
            ready: function () {
                $("#list_matriculas").niftyOverlay();

                $("#list_matriculas").niftyOverlay('show');
                this.$http.get('/api/alumno/' + this.alumno + '/verificacion').then(function (response) {
                    this.semestres = response.data.semestres;
                    Vue.nextTick(function () {
                        $('[data-toggle="tooltip"]').tooltip();
                    });
                    $("#list_matriculas").niftyOverlay('hide');
                }).catch(function (response) {
                    swal('Error', response.data, 'error');
                    $("#list_matriculas").niftyOverlay('hide');
                });
            },
            methods: {
                seleccionarSemestre: function (semestre) {

                    _.forEach(this.semestres, function (escuela) {
                        _.forEach(escuela, function (semestre) {
                            semestre.seleccionado = false;
                        });
                    });

                    $("#list_matriculas").niftyOverlay('show');
                    this.$http.get('/api/alumno/' + this.alumno + '/verificacion/' + semestre.semestre).then(function (response) {
                        console.log(semestre);
                        $("#list_matriculas").niftyOverlay('hide');
                        this.matricula.estado = semestre.estado;
                        this.matricula.semestre = semestre.semestre;
                        this.matricula.escuela = semestre.escuela;
                        this.matricula.cursos = response.data.cursos;
                        semestre.seleccionado = true;
                    }).catch(function (response) {
                        swal('Error', response.data, 'error');
                        $("#list_matriculas").niftyOverlay('hide');
                    });
                }
            }
        });
	</script>
@endsection
