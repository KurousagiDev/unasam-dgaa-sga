@extends('layouts.evaluacion_competencias.app')
@section('title')
    <h1 class="page-header text-overflow">Cursos del docente</h1>
@endsection
@section('breadcrumb')
    <li>{{$trabajador->NombreCompleto}}</li>
@endsection
@section('content')
        <div class="row" v-for="grupo in cargas">
                <div class="col-md-4 col-xs-12 col-sm-6" v-for="carga in grupo">
                    <div class="panel panel-bordered-primary">
                        <div class="panel-heading">
                                <!--div class="panel-control">
                                    <span class="label label-success" v-if="clase"><i class="fa fa-check"></i> Supervisado</span>
                                </div-->
                            <h3 class="panel-title">@{{carga.escuela.nombre}}</h3>
                        </div>
                        <div class="panel-body" data-match-height="paneles">
                            <div class="row">
                                <div class="col-md-12">
                                    <h4 class="text-thin">@{{carga.nombre}}<br>
                                        <small>@{{carga.codigo}}</small>
                                    </h4>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-md-4">
                                    Seccion: @{{ carga.seccion }}
                                </div>
                                <div class="col-md-4 col-xs-6 text-center">
                                    <div class="label label-mint" v-if="carga.tipo_carga === 'P'">
                                       Integrado
                                    </div>
                                    <div class="label label-info" v-if="carga.tipo_carga === 'N'">
                                        No integrado
                                    </div>
                                </div>
                                <div class="col-md-4 col-xs-6 text-center">
                                    <div class="label label-success">
                                       Indicadores registrados
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel-footer">
                            <div class="row">
                                <div class="col-md-12 text-right">

                                    <a :href="'/evaluacion_competencias/trabajador/'+'{{$trabajador->Trabajador}}'+'/notas/' + carga.id + '/edit'"
                                       class="btn btn-flat-danger btn-hover-danger btn-labeled text-uppercase mar-top">
                                        <i class="btn-label pli-calculator-2"></i>Ingreso de notas</a><br>
                                    <a :href="'/evaluacion_competencias/trabajador/'+'{{$trabajador->Trabajador}}'+'/notas/' + carga.id"
                                       class="btn btn-flat-danger btn-hover-danger btn-labeled text-uppercase mar-top">
                                        <i class="btn-label pli-calculator-2"></i>Reporte de logros</a><br>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
        </div>
@endsection
@section('js')
    <script>
        new Vue({
            el: "#main_app",
            data: {
                cargas: [],
                semestre: '',
                carga: {}
            },
            created: function () {
                this.obtenerDatos();
                $("#evaluacion_competencias_cursos_notas").addClass('active-sub active')
            },
            methods: {
                obtenerDatos: function () {
                    this.$http.get('/api/evaluacion_competencias/trabajador/' + '{{$trabajador->Trabajador}}' + '/curso').then(function (response) {
                        this.cargas = response.data.cargas;
                        this.semestre = response.data.semestre;
                    });
                },
                seleccionar: function(carga){
                    for (let i in this.cargas) {
                        this.cargas[i].seleccionado = false;
                    }
                    carga.seleccionado = true;
                    this.carga = carga;
                },
                guardar: function () {
                    this.loading = true;
                    this.$http.post('/api/evaluacion_competencias/trabajador/' + '{{$trabajador->TrabajadorTeoria}}' + '/curso', this.plan)
                        .then(function (response) {
                            this.loading = false;
                            $.niftyNoty({
                                type: 'success',
                                container: "floating",
                                title: 'Completado',
                                message: 'Datos guardados',
                                closeBtn: true,
                                timer: 500
                            });
                        });
                }
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
