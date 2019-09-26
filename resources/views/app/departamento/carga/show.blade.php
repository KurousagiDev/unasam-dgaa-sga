@extends('layout.principal')
{{--Titulo--}}
{{--Contenido--}}
@section('content')
    <div class="row" id="app">
        <div class="col-md-10 col-md-offset-1">
            <div class="panel panel-bordered-primary" id="panel_docentes">
                <div class="panel-heading">
                    <div class="panel-control">
                        <a href="/carga/{{$departamento->id}}?semestre={{$semestre}}&pdf=true&filtro={{$filtro}}"
                           class="btn btn-labeled btn-primary fa fa-print">Imprimir
                        </a>
                    </div>
                    <h3 class="panel-title">Carga académica - {{$departamento->nombre}} - {{$semestre}}</h3>
                </div>
                <div class="panel-body">
                    @foreach($docentes as $key=>$cursos)
                        {{-- */ $docente = $cursos->first()->first(); /*--}}
                        <div class="row">
                            <div class="col-md-12">
                                <h4>Carga académica</h4>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Docente: </b>{{utf8_encode($docente->nombretrabajador)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Código: </b>{{utf8_encode($docente->trabajador)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Semestre: </b>{{utf8_encode($docente->semestre)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <p><b>Departamento académico: </b>{{utf8_encode($docente->departamento)}}</p>
                            </div>
                            <div class="col-md-6">
                                <p><b>Cargo: </b>{{utf8_encode($docente->cargo)}}</p>
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-3">
                                <p><b>Condición: </b>{{utf8_encode($docente->condicion)}}</p>
                            </div>
                            <div class="col-md-3">
                                <p><b>Categoría: </b>{{utf8_encode($docente->categoria)}}</p>
                            </div>
                            <div class="col-md-6">
                                <p><b>Dedicación: </b>{{utf8_encode($docente->dedicacion)}}</p>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-12">
                                <table class="table table-condensed table-bordered" style="font-size: 11px">
                                    <tbody>
                                    <tr>
                                        <th colspan="10">Carga académica <span
                                                    class="text-right pull-right">AÑO Y SEMESTRE ACADEMICO: {{$docente->semestre}}</span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th width="10%">Codigo</th>
                                        <th>Cursos</th>
                                        <th width="5%">Cred.</th>
                                        <th width="5%">Ciclo</th>
                                        <th>Escuela</th>
                                        <th width="5%">Matri</th>
                                        <th width="5%">Sec.</th>
                                        <th width="5%">Grup.</th>
                                        <th width="4%">HT</th>
                                        <th width="4%">HP</th>
                                        <th width="4%">Total</th>
                                    </tr>
                                    @foreach($cursos as $curso)
                                        @foreach($curso as $key=>$hora)
                                            <tr>
                                                @if($key == 0)
                                                    <td>{{$hora->codigo}}</td>
                                                    <td>{{utf8_encode($hora->nombre)}}</td>
                                                    <td class="text-center">{{$hora->numerocreditos}}</td>
                                                    <td class="text-center">{{$hora->ciclo}}</td>
                                                    <td>{{utf8_encode($hora->escuelita) }}</td>
                                                    <td class="text-center">{{$hora->matriculados?:'--'}}</td>
                                                @else
                                                    <td colspan="6"></td>
                                                @endif
                                                <td class="text-center">{{$hora->seccion?:'--'}}</td>
                                                <td class="text-center">{{$hora->grupo?:'--'}}</td>
                                                <td class="text-center">{{$hora->horasteoria?:'--'}}</td>
                                                <td class="text-center" style="white-space: nowrap">{{$hora->horaspractica?:'--'}} ({{$hora->horasreales?:'--'}})</td>
                                                <td class="text-center">{{$hora->horasteoria + $hora->horasreales}}</td>                                            </tr>
                                        @endforeach
                                    @endforeach

                                    <tr>
                                        <td colspan="8" class="text-right text-bold"></td>
                                        <td class="text-center">{{$cursos->flatten()->sum('horasteoria')}}</td>
                                        <td class="text-center">({{$cursos->flatten()->sum('horaspractica')}}){{$cursos->flatten()->sum('horasreales')}}</td>
                                        <td></td>
                                    </tr>
                                    <tr>
                                        <td colspan="8" class="text-right text-bold">Total de horas asignadas:</td>
                                        <td colspan="2" class="text-center">
                                            {{$cursos->flatten()->sum('horasteoria') + $cursos->flatten()->sum('horasreales')}}
                                        </td>
                                        <td></td>
                                    </tr>
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
{{--Custom Imports--}}
@section('css')
    <style>
        #page-title, .breadcrumb {
            padding: 0;
            margin: 0;
        }

        .text-center {
            vertical-align: middle !important;
            font-weight: bold;
        }
    </style>
    <link rel="stylesheet" href="{{asset('css/plugins/select2.css')}}">
@endsection
@section('js')
    <script src="{{asset('js/plugins/lodash.js')}}"></script>
    <script src="{{asset('js/plugins/select2.js')}}"></script>
    <script>
        new Vue({
            el: "#app",
            data: {
                docentes: [],
                departamento: 0,
                semestre: '2017-1'
            },
            ready: function () {
                $('#btn_seleccionar').niftyOverlay({
                    title: 'Cargando...',
                    desc: 'Por favor espere un momento.'
                });
                $('#btn_seleccionar').niftyOverlay('hide');
                $('#btn_seleccionar').niftyOverlay('hide');

            },
            methods: {
                fetchDocentes: function () {
                    $('#btn_seleccionar').niftyOverlay('show');

                    this.$http.get('/api/carga', {
                        departamento: this.departamento,
                        semestre: this.semestre
                    }).then(function (response) {
                        this.docentes = response.data;
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                    }).catch(function (response) {
                        $('#btn_seleccionar').niftyOverlay('hide');
                        $('#btn_seleccionar').niftyOverlay('hide');
                        swal('Error', 'No se pudo cargar', 'error');
                    });
                }
            },
            computed: {
                docentes_nombrados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '01';
                    }).true;
                },
                docentes_contratados: function () {
                    return _.countBy(this.docentes, function (docente) {
                        return docente.condicion == '02';
                    }).true;
                }
            }
        });
    </script>
@endsection
