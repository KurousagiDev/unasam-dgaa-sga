@extends('layouts.evaluacion_competencias.app')
@section('title')
    <h1 class="page-header text-overflow">Reporte de niveles de logro por indicador</h1>
@endsection
@section('breadcrumb')
    <li>{{$trabajador->NombreCompleto}}</li>
    <li class="active">2019-2</li>
@endsection
@section('content')
    <div class="row" id="app">
        <div class="col-md-6">
            <div class="panel">
                <div class="panel-body text-center clearfix">
                    <div class="col-sm-6 pad-top">
                        <div class="text-lg">
                            <p class="text-4x text-thin text-main">2019-2</p>
                            <p class="text-sm text-bold text-uppercase">Semestre activo</p>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <a href="http://localhost:8000/departamento/52/requerimiento_materia/2019-2" class="btn btn-info mar-ver btn-block">
                            Ver reporte general
                        </a>
                        <p class="text-xs">
                            Estadísticas generales de los alumnos a su cargo durante este semestre.
                        </p>
                        <ul class="list-unstyled text-center bord-top pad-top mar-no row">
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">@{{ total_matriculados }}</span>
                                <p class="text-sm text-muted mar-no">Alumnos</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">@{{ aprobados }}</span>
                                <p class="text-sm text-muted mar-no">Aprobados</p>
                            </li>
                            <li class="col-xs-4">
                                <span class="text-lg text-semibold text-main">@{{ total_matriculados - aprobados }}</span>
                                <p class="text-sm text-muted mar-no">Desaprobados</p>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <h3>Por curso</h3>
        </div>
    </div>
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
                                @{{carga.matriculados}} matriculados
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <div class="row">
                        <div class="col-md-12 text-right">
                            <a :href="'/evaluacion_competencias/trabajador/'+'{{$trabajador->Trabajador}}'+'/reportes/notas/' + carga.id"
                               class="btn btn-flat-danger btn-hover-danger btn-labeled text-uppercase">
                                <i class="btn-label pli-calculator-2"></i>Reporte general</a><br>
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
                $("#evaluacion_competencias_reportes_notas").addClass('active-sub active')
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
                random: function(min, max){
                    return Math.floor(Math.random() * (max - min) + min);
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
            },
            computed: {
                total_matriculados: function () {
                    let total = 0;
                    for (let i in this.cargas) {
                        let grupo = this.cargas[i];
                        for (let j in grupo) {
                            total = total + parseInt(grupo[j].matriculados);
                        }
                    }
                    return total;
                },
                aprobados: function(){
                    return this.random(0, this.total_matriculados);
                }
            }
        });
    </script>
    <script src="{{asset('js/plugins/match-height.js')}}"></script>
@endsection
