@extends('layout.principal')
{{--Titulo--}}
@section('title')
	<h2 class="page-header text-overflow">Encuesta</h2>
	<p class="text-light">ENCUESTA A LOS ESTUDIANTES PARA LA RENOVACIÓN DE DATOS MÓVILES</p>
@endsection
{{--Contenido--}}
@section('content')
	<div class="row" id="app">
		<div class="col-md-10 col-md-offset-1">
			<div class="panel panel-bordered-primary">
				<div class="panel-heading">
					<h3 class="panel-title">ENCUESTA A LOS ESTUDIANTES PARA LA RENOVACIÓN DE DATOS MÓVILES</h3>
				</div>
				<form action="{{route('evaluaciones.renovacion_datos_moviles.store')}}" method="POST">
					{{csrf_field()}}
					<div class="panel-body" id="panel" data-target="#panel">
						<div class="row">
							<div class="col-md-12">
								<p class="text-thin text-lg">
									INSTRUCCIONES
								</p>
								<p>
									Ingrese en los siguientes campos la ubicación en la que se encuentra ACTUALMENTE, use datos precisos y reales. Gracias.
								</p>
							</div>
						</div>
						<div class="row">
							<div class="col-md-12">
								<h5>Datos de ubigeo</h5>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="departamento_id" class="control-label">Departamento: </label>
									<select class="form-control" id="departamento_id" v-model="departamento" :disabled="loading.departamento">
										<option :value="departamento.departamento" v-for="departamento in departamentos">
											@{{ departamento.departamento }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="provincia" class="control-label">Provincia: </label>
									<select class="form-control" id="provincia_id" v-model="provincia" :disabled="loading.provincia">
										<option :value="provincia.provincia" v-for="provincia in provincias">
											@{{ provincia.provincia }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="distrito_id" class="control-label">Distrito: <span class="text-danger">*</span></label>
									<select class="form-control" id="distrito_id" name="distrito_id" v-model="distrito" :disabled="loading.provincia">
										<option :value="distrito.distrito" v-for="distrito in distritos">
											@{{ distrito.distrito }}
										</option>
									</select>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="localidad_id" class="control-label">Localidad: <span class="text-danger">*</span></label>
									<select class="form-control" id="localidad_id" name="ubigeo_id" v-model="form.ubigeo_id" required :disabled="loading.localidad">
										<option :value="localidad.id" v-for="localidad in localidades">
											@{{ localidad.localidad }}
										</option>
									</select>
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="direccion" class="control-label">Dirección: <span
														class="text-danger">*</span></label>
									<input type="text" class="form-control" id="direccion" name="direccion"
										   value="{{utf8_encode($entrega->direccion)}}" required>
								</div>
							</div>
						</div>
						<div class="row">
							<div class="col-md-4">
								<div class="form-group">
									<label for="centro_poblado" class="control-label">Centro poblado: </label>
									<input type="text" class="form-control" id="centro_poblado" name="centro_poblado" value="{{utf8_encode($entrega->centro_poblado)}}">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="cacerio" class="control-label">Cacerio: </label>
									<input type="text" class="form-control" id="cacerio" name="cacerio" value="{{utf8_encode($entrega->cacerio)}}">
								</div>
							</div>
							<div class="col-md-4">
								<div class="form-group">
									<label for="aahh" class="control-label">AA HH: </label>
									<input type="text" class="form-control" id="aahh" name="aahh" value="{{utf8_encode($entrega->aahh)}}">
								</div>
							</div>
						</div>
						<div class="row">
							<div class="text-center col-md-3 col-xs-6">
								<input type="checkbox" class="form-control labelauty" id="claro" name="claro"
									   data-labelauty="Claro" value="1" {{$entrega->claro?'checked':''}}>
							</div>
							<div class="text-center col-md-3 col-xs-6">
								<input type="checkbox" class="form-control labelauty" id="movistar" name="movistar"
									   data-labelauty="Movistar" value="1" {{$entrega->movistar?'checked':''}}>
							</div>
							<div class="text-center col-md-3 col-xs-6">
								<input type="checkbox" class="form-control labelauty" id="bitel" name="bitel"
									   data-labelauty="Bitel" value="1" {{$entrega->bitel?'checked':''}}>
							</div>
							<div class="text-center col-md-3 col-xs-6">
								<input type="checkbox" class="form-control labelauty" id="entel" name="entel"
									   data-labelauty="Entel" value="1" {{$entrega->entel?'checked':''}}>
							</div>
						</div>
						<div class="row">
							<div class="col-md-6">
								<div class="form-group">
									<label for="cobertura">Tipo de cobertura del operador</label>
									<select name="cobertura" id="cobertura" required
											class="form-control">
										<option value="2g" {{$entrega->cobertura === '2g'?'selected':''}}>2G</option>
										<option value="3g" {{$entrega->cobertura === '3g'?'selected':''}}>3G</option>
										<option value="4g" {{$entrega->cobertura === '4g'?'selected':''}}>4G</option>
									</select>
								</div>
							</div>
							<div class="col-md-6">
								<div class="form-group">
									<label for="nivel_satisfacion">Nivel de satisfacción del servicio de los Datos Móviles</label>
									<select name="nivel_satisfacion" id="nivel_satisfacion" required
											class="form-control">
										<option value="optimo" {{$entrega->nivel_satisfacion === 'optimo'?'selected':''}}>Óptimo</option>
										<option value="regular" {{$entrega->nivel_satisfacion === 'regular'?'selected':''}}>Regular</option>
										<option value="deficiente" {{$entrega->nivel_satisfacion === 'deficiente'?'selected':''}}>Deficiente</option>
									</select>
								</div>
							</div>
						</div>
					</div>
					<div class="panel-footer">
						<div class="row">
							<div class="col-md-12">
								<button type="submit"
										class="btn btn-bordered-primary btn-hover-primary pull-right">
									<i class="ti-save"></i> Guardar mi respuesta
								</button>
							</div>
						</div>
					</div>
				</form>
			</div>
		</div>

	</div>
@endsection
{{--Custom Imports--}}
@section('css')
	<style>
        td, th {
            vertical-align: middle !important;
        }

        .breadcrumb {
            padding: 0;
            margin: 0;
        }

        input.labelauty + label {
            display: block !important;
        }
	</style>
@endsection
@section('js')
	<script>
        new Vue({
            el: "#app",
            created: function () {
                this.obtenerDepartamentos();
				@if(!$entrega->ubigeo)
                    this.loadedAll(true);
				@endif
            },
            data: {
                departamentos: [],
                provincias: [],
                distritos: [],
                localidades: [],
                departamento: '',
                provincia: '',
                distrito: '',
                localidad: '',
                form: {
                    ubigeo_id: ''
                },
                loading: {
                    departamento: false,
                    provincia: false,
                    distrito: false,
                    localidad: false,
                },
                loaded: {
                    departamento: false,
                    provincia: false,
                    distrito: false,
                    localidad: false,
                },
            },
            methods: {
                obtenerDepartamentos: function () {
                    this.loadAll(true);
                    this.$http.get('/evaluaciones/ubigeo/departamentos').then(function (response) {
                        this.departamentos = response.data;
                        if (!this.loaded.departamento) {
							@if($entrega->ubigeo)
                                this.departamento = '{{utf8_encode($entrega->ubigeo->departamento)}}';
							@endif
                        } else {
                            this.departamento = response.data.length > 0 ? response.data[0].departamento : '';
                        }
                        this.loaded.departamento = true;
                        this.loadAll(false);
                    });


                },
                obtenerProvincias: function (departamento) {
                    this.loadAll(true);
                    this.$http.get('/evaluaciones/ubigeo/provincias/' + departamento).then(function (response) {
                        this.provincias = response.data;
                        if (!this.loaded.provincia) {
							@if($entrega->ubigeo)
                                this.provincia = '{{utf8_encode($entrega->ubigeo->provincia)}}';
							@endif
                        } else {
                            this.provincia = response.data.length > 0 ? response.data[0].provincia : '';
                        }
                        this.loaded.provincia = true;
                        this.loadAll(false);
                    });


                },
                obtenerDistritos: function (provincia) {
                    this.loadAll(true);
                    this.$http.get('/evaluaciones/ubigeo/distritos/' + provincia).then(function (response) {
                        this.distritos = response.data;
                        if (!this.loaded.distrito) {
							@if($entrega->ubigeo)
                                this.distrito = '{{utf8_encode($entrega->ubigeo->distrito)}}';
							@endif
                        } else {
                            this.distrito = response.data.length > 0 ? response.data[0].distrito : '';
                        }
                        this.loaded.distrito = true;
                        this.loadAll(false);
                    });
                },
                obtenerLocalidades: function (distrito) {
                    this.loadAll(true);
                    this.$http.get('/evaluaciones/ubigeo/localidades/' + distrito).then(function (response) {
                        this.localidades = response.data;
                        if (!this.loaded.localidad) {
							@if($entrega->ubigeo)
                                this.form.ubigeo_id = '{{$entrega->ubigeo->id}}';
							@endif
                        } else {
                            this.form.ubigeo_id = response.data.length > 0 ? response.data[0].id : '';
                        }
                        this.loaded.localidad = true;
                        this.loadAll(false);

                    });


                },
                loadAll: function (state) {
                    for (let i in this.loading) {
                        this.loading[i] = state;
                    }
                },
                loadedAll: function (state) {
                    for (let i in this.loaded) {
                        this.loaded[i] = state;
                    }
                }
            },
            watch: {
                departamento: function (e) {
                    this.obtenerProvincias(e);
                },
                provincia: function (e) {
                    this.obtenerDistritos(e);
                },
                distrito: function (e) {
                    this.obtenerLocalidades(e);
                },
            }
        });
	</script>
@endsection
