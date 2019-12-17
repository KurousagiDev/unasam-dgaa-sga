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
                                   :class="{'active' : capacidad.seleccionado}"
                                   v-for="(capacidad, index) in capacidades" @click="seleccionar(capacidad, index+1)">
                                    <h5 class="list-group-item-heading">Unidad didáctica @{{ index + 1 }}</h5>
                                    <p>@{{ capacidad.nombre }}</p>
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
                    <h3 class="panel-title">Indicadores de logro</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12" v-if="capacidad.indicadores.length > 0">
                            <div class="list-group">
                                <div class="list-group-item" v-for="(indi, index) in capacidad.indicadores">
                                    @{{ indi.nombre }}
                                    <div class="pull-right">
                                        <button class="btn btn-xs btn-bordered-danger btn-hover-danger btn-icon fa fa-remove"
                                        @click="eliminarIndicador(index, indi)"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" v-else>
                            <div class="alert alert-info">
                                <strong>¡Atención!</strong> Aún no ha registrado ningún indicador.
                            </div>
                        </div>
                    </div>

                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="indicador" class="control-label">Agregar indicador: </label>

                            <div class="input-group">
                                <input type="text" class="form-control" id="indicador" name="indicador" required
                                       placeholder="Indicador" v-model="indicador.nombre">
                                <div class="input-group-btn">
                                    <button class="btn btn-mint" type="button"  @click="agregarIndicador">Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4" v-if="capacidad.id !== 0">
            <div class="panel panel-bordered-default" data-match-height="paneles">
                <div class="panel-heading">
                    <h3 class="panel-title">Niveles</h3>
                </div>
                <div class="panel-body">
                    <div class="row">
                        <div class="col-md-12" v-if="capacidad.niveles.length > 0">
                            <div class="list-group">
                                <div class="list-group-item" v-for="(niv, index) in capacidad.niveles">
                                    @{{ niv.nombre }}
                                    <div class="pull-right">
                                        <button class="btn btn-xs btn-bordered-danger btn-hover-danger btn-icon fa fa-remove"
                                                @click="eliminarNivel(index, niv)"></button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-12" v-else>
                            <div class="alert alert-info">
                                <strong>¡Atención!</strong> Aún no ha registrado ningún nivel.
                            </div>
                        </div>
                    </div>

                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12">
                            <label for="nivel" class="control-label">Agregar nivel: </label>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="peso" name="peso" required
                                   placeholder="Desde" v-model="nivel.peso">
                        </div>
                        <div class="col-md-6">
                            <input type="text" class="form-control" id="valor" name="valor" required
                                   placeholder="Hasta" v-model="nivel.valor">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-12">
                            <div class="input-group mar-top">
                                <input type="text" class="form-control" id="nivel" name="nivel" required
                                       placeholder="Nivel" v-model="nivel.nombre">
                                <div class="input-group-btn">
                                    <button class="btn btn-mint" type="button" @click="agregarNivel">Agregar</button>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        <div class="col-md-8" v-if="capacidad.id === 0">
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
                    nombre: ''
                },
                nivel: {
                    nombre: '',
                    peso: 0,
                    valor: 5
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
                        $.niftyNoty({ type: 'success', container: "floating", title: 'Completado', message: 'Datos guardados', closeBtn: true, timer: 500});
                        this.indicador = { nombre: ''};
                    });
                },
                eliminarIndicador: function(index, indicador){
                    this.$http.delete('/api/evaluacion_competencias/indicadores/'+ indicador.id).then(function (response) {
                        this.capacidad.indicadores.splice(index, 1);
                        $.niftyNoty({ type: 'success', container: "floating", title: 'Completado', message: 'Eliminado', closeBtn: true, timer: 500});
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
                        $.niftyNoty({ type: 'success', container: "floating", title: 'Completado', message: 'Datos guardados', closeBtn: true, timer: 500});
                        this.nivel = { nombre: '', peso: 1, valor: 1};
                    });
                },
                eliminarNivel: function(index, nivel){
                    this.$http.delete('/api/evaluacion_competencias/niveles/'+ nivel.id).then(function (response) {
                        this.capacidad.niveles.splice(index, 1);
                        $.niftyNoty({ type: 'success', container: "floating", title: 'Completado', message: 'Eliminado', closeBtn: true, timer: 500});
                    });
                },
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
