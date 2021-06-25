@extends('layouts.evaluacion_competencias.app')
@section('title')
    <h1 class="page-header text-overflow">Registro de indicadores de logro</h1>
@endsection
@section('breadcrumb')
    <li>{{$carga->trabajadorteoria->NombreCompleto}}</li>
    <li>{{$carga->datoscurso->Nombre}}</li>
    <li class="active">Seccion: {{$carga->Seccion}}</li>
@endsection
@section('content')
    <div class="row">
        <div class="col-md-4">
            <div class="panel panel-bordered-default">
                <div class="panel-heading">
                    <h3 class="panel-title">Capacidades</h3>
                </div>
                <div class="panel-body" data-match-height="paneles">
                    <div class="row">
                        <div class="col-md-12">
                            <div class="list-group">
                                <a href="#" class="list-group-item"
                                   :class="{'list-group-item-primary' : capacidad.seleccionado}"
                                   style="font-size: 14px"
                                   v-for="(capacidad, index) in capacidades" @click="seleccionar(capacidad)">
                                    Unidad didáctica @{{ index + 1 }}
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" v-if="capacidad.id !== 0">
            <div class="panel panel-bordered-default" data-match-height="paneles">
                <div class="panel-heading">
                    <h3 class="panel-title">Detalles de la capacidad</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12">
                            <p><b>Nombre la capacidad:</b></p>
                            <p>@{{ capacidad.nombre }}</p>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <p><b>Indicadores: </b>@{{ capacidad.indicadores.length }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><b>Niveles: </b>@{{ capacidad.niveles.length }}</p>
                        </div>
                    </div>

                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="indicador" class="control-label">Modificar peso de la capacidad: </label>
                            <div class="input-group">
                                <input type="text" class="form-control" id="indicador" name="indicador" required
                                       placeholder="Indicador" v-model="indicador.nombre">
                                <div class="input-group-btn">
                                    <button class="btn btn-mint" type="button" @click="agregarIndicador">Guardar
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-8" v-else>
            <div class="alert alert-info">
                Seleccione una capacidad
            </div>
        </div>
    </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                loading: false,
                capacidades: [],
                capacidad: {
                    id: 0,
                    indicadores: [],
                    niveles: [],
                },
                indicador: {
                    nombre: 1
                },
                nivel: {
                    nombre: '',
                    peso: 1,
                    valor: 1
                }
            },
            created: function () {
                this.obtenerDatos();
                $("#evaluacion_competencias_cursos_index").addClass('active-sub active')
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/evaluacion_competencias/carga/' + '{{$carga->CursoProgramado}}' + '/indicadores').then(function (response) {
                        this.capacidades = response.data.capacidades;
                    });
                },
                seleccionar: function (capacidad) {
                    for (let i in this.capacidades) {
                        this.capacidades[i].seleccionado = false;
                    }
                    capacidad.seleccionado = true;
                    this.capacidad = capacidad;

                },
                agregarIndicador: function () {
                    this.loading = true;
                    let self = this;
                    this.$http.post('/api/evaluacion_competencias/indicadores', {
                        carga_id: '{{$carga->CursoProgramado}}',
                        capacidad_id: this.capacidad.id,
                        indicador: this.indicador
                    }).then(function (response) {
                        this.capacidad.indicadores.push(response.data);
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                        this.indicador = {nombre: ''};
                    });
                },
                eliminarIndicador: function (index, indicador) {
                    this.$http.delete('/api/evaluacion_competencias/indicadores/' + indicador.id).then(function (response) {
                        this.capacidad.indicadores.splice(index, 1);
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Eliminado',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                },
                agregarNivel: function () {
                    this.loading = true;
                    let self = this;
                    this.$http.post('/api/evaluacion_competencias/niveles', {
                        carga_id: '{{$carga->CursoProgramado}}',
                        capacidad_id: this.capacidad.id,
                        nivel: this.nivel
                    }).then(function (response) {
                        this.capacidad.niveles.push(response.data);
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Datos guardados',
                            closeBtn: true,
                            timer: 500
                        });
                        this.nivel = {nombre: '', peso: 1, valor: 1};
                    });
                },
                eliminarNivel: function (index, nivel) {
                    this.$http.delete('/api/evaluacion_competencias/niveles/' + nivel.id).then(function (response) {
                        this.capacidad.niveles.splice(index, 1);
                        $.niftyNoty({
                            type: 'success',
                            container: "floating",
                            title: 'Completado',
                            message: 'Eliminado',
                            closeBtn: true,
                            timer: 500
                        });
                    });
                },
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
