@extends('layouts.addons.tesoreria.app')
@section('pagetitle', 'Subir váuchers de matrícula')

@section('title')
	<h1 class="page-header text-overflow">Váuchers de matrícula</h1>
@endsection
@section('breadcrumb')
	<li class="active">{{$alumno->NombreCompleto}}</li>
@endsection

{{--Contenido--}}
@section('content')
	<div class="row">
		<div class="col-xs-12">
			<div class="panel panel-bordered-primary">
				<div class="panel-heading">
					<h3 class="panel-title">Váuchers de matrícula</h3>
				</div>
				<div class="panel-body">
					@if($vouchers->count() > 0)
						<div class="row">
							<div class="col-xs-12">
								<h4>Váuchers subidos</h4>
							</div>
						</div>
						<div class="row">
							<div class="col-xs-12 table-responsive">
								<table class="table table-bordered">
									<thead>
									<tr>
										<th>Semestre</th>
										<th>Número</th>
										<th>Fecha</th>
										<th>Tipo</th>
										<th>Monto</th>
										<th>Váucher</th>
										<th>Estado</th>
										<th>Acciones</th>
									</tr>
									</thead>
									<tbody>
									@foreach($vouchers as $voucher)
										<tr>
											<td class="text-center">{{$voucher->semestre}}</td>
											<td class="text-center">{{$voucher->numero}}</td>
											<td class="text-center"><b>Voucher: </b>{{\Carbon\Carbon::parse($voucher->fecha)->format('d/m/Y')}}
												{{--}} <br> <b>Subida: </b>{{\Carbon\Carbon::parse($voucher->created_at)->format('d/m/Y h:m a')}} --}} </td>
											<td class="text-center">
												<ul class="list-unstyled">
													@if($voucher->motivo)
													<li class="tag tag-sm">{{$voucher->motivo}}</li>
													@endif
													@if($voucher->tipo)
													<li class="tag tag-sm">{{$voucher->tipo}}</li>
													@endif
												</ul>
											</td>
											<td class="text-center">S/ {{ sprintf('%0.2f', $voucher->monto)  }}</td>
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
									<!--tfooter>
										<tr>
											<th colspan="4" class="text-right">Total</th>
											<th class="text-center">S/. {{$vouchers->sum('monto')}}</th>
											<th></th>
											<th></th>
										</tr>
									</tfooter-->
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
                $("#alumno_voucher_index").addClass('active-link');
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
